<?php

namespace Tests\Feature;

use App\Jobs\SendNotificationItemJob;
use App\Models\NotificationBatch;
use App\Models\NotificationBatchItem;
use App\Models\Notifikasi;
use App\Models\PaymentStatus;
use App\Models\Pelanggan;
use App\Models\TemplateNotifikasi;
use App\Models\User;
use App\Services\FonnteGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class NotifikasiKirimTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_page_shows_notification_button_and_modal(): void
    {
        PaymentStatus::firstOrCreate(['name' => 'Belum Bayar']);
        Pelanggan::factory()->create(['status_pembayaran' => 'Belum Bayar']);

        $template = $this->createTemplate(['nama' => 'Template Aktif Uji']);
        $this->createTemplate(['nama' => 'Template Nonaktif Uji', 'aktif' => false]);

        $this->actingAs(User::factory()->create())
            ->get(route('pelanggan.index'))
            ->assertOk()
            ->assertSee('Kirim Notifikasi')
            ->assertSee('data-notif-open', false)
            ->assertSee('data-notif-modal', false)
            ->assertSee('data-notif-retry', false)
            ->assertSee($template->nama)
            ->assertDontSee('Template Nonaktif Uji')
            ->assertSee('Akan dikirim ke 0 pelanggan');
    }

    public function test_user_can_start_batch_and_invalid_phone_is_skipped_and_reported(): void
    {
        Queue::fake();
        Http::fake();

        PaymentStatus::firstOrCreate(['name' => 'Belum Bayar']);

        $template = $this->createTemplate([
            'isi' => 'Halo {nama_pelanggan} ({id_pelanggan}) total {nominal_tagihan} status {status_pembayaran} periode {periode_bulan}',
            'link_url' => 'https://contoh.test/bayar',
        ]);

        $validSatu = Pelanggan::factory()->create([
            'nama' => 'Valid Satu',
            'nomor_telepon' => '0812-3456-7890',
            'status_pembayaran' => 'Belum Bayar',
            'total_tagihan' => 150000,
        ]);
        $validDua = Pelanggan::factory()->create([
            'nama' => 'Valid Dua',
            'nomor_telepon' => '081298765432',
            'status_pembayaran' => 'Belum Bayar',
            'total_tagihan' => 200000,
        ]);
        $invalid = Pelanggan::factory()->create([
            'nama' => 'Tanpa Nomor',
            'nomor_telepon' => 'bukan nomor',
            'status_pembayaran' => 'Belum Bayar',
            'total_tagihan' => 50000,
        ]);

        config(['services.fonnte.delay_seconds' => 5]);

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('notifikasi.kirim'), [
                'template_id' => $template->id,
                'status_pembayaran' => ['Belum Bayar'],
            ]);

        $response->assertCreated()
            ->assertJsonPath('batch.total', 3)
            ->assertJsonPath('batch.processed', 1)
            ->assertJsonPath('batch.gagal', 1)
            ->assertJsonPath('batch.is_complete', false);

        $batch = NotificationBatch::query()->firstOrFail();

        $this->assertDatabaseHas('notification_batches', [
            'id' => $batch->id,
            'total' => 3,
            'processed' => 1,
            'gagal' => 1,
            'status' => NotificationBatch::STATUS_PROCESSING,
        ]);

        $this->assertDatabaseHas('notification_batch_items', [
            'batch_id' => $batch->id,
            'pelanggan_id' => $invalid->id_pelanggan,
            'status' => NotificationBatchItem::STATUS_GAGAL,
            'alasan' => 'Nomor telepon kosong atau tidak valid.',
        ]);

        $validItemSatu = NotificationBatchItem::query()
            ->where('pelanggan_id', $validSatu->id_pelanggan)
            ->firstOrFail();

        $this->assertSame('6281234567890', $validItemSatu->nomor_tujuan);
        $this->assertStringContainsString('Valid Satu', $validItemSatu->pesan);
        $this->assertStringContainsString('Rp150.000', $validItemSatu->pesan);
        $this->assertStringContainsString('status Belum Bayar', $validItemSatu->pesan);
        $this->assertStringContainsString('periode ', $validItemSatu->pesan);
        $this->assertStringContainsString(now()->format('Y'), $validItemSatu->pesan);
        $this->assertStringContainsString('Link: https://contoh.test/bayar', $validItemSatu->pesan);
        $this->assertSame('Belum Bayar', $validItemSatu->payment_status);

        $this->assertDatabaseHas('notifikasis', [
            'pelanggan_id' => $invalid->id_pelanggan,
            'status' => Notifikasi::STATUS_GAGAL,
            'alasan_gagal' => 'Nomor telepon kosong atau tidak valid.',
        ]);

        Queue::assertPushed(SendNotificationItemJob::class, 2);
        Queue::assertPushed(
            SendNotificationItemJob::class,
            fn (SendNotificationItemJob $job): bool => $job->delay !== null,
        );
        Queue::assertPushed(
            SendNotificationItemJob::class,
            fn (SendNotificationItemJob $job): bool => $job->itemId === $validItemSatu->id
                || $job->itemId === NotificationBatchItem::query()
                    ->where('pelanggan_id', $validDua->id_pelanggan)
                    ->value('id'),
        );

        Http::assertNothingSent();
    }

    public function test_notification_job_sends_via_fonnte_and_saves_result(): void
    {
        config([
            'services.fonnte.token' => 'token-uji',
            'services.fonnte.url' => 'https://api.fonnte.test/send',
        ]);

        Http::fake([
            'api.fonnte.test/*' => Http::response([
                'status' => true,
                'detail' => 'success! message will be sent to 6281234567890',
            ]),
        ]);

        PaymentStatus::firstOrCreate(['name' => 'Belum Bayar']);
        Pelanggan::factory()->create([
            'id_pelanggan' => '221400009001',
            'nama' => 'Pelanggan Uji',
            'nomor_telepon' => '081234567890',
            'status_pembayaran' => 'Belum Bayar',
        ]);
        $template = $this->createTemplate();

        $batch = NotificationBatch::query()->create([
            'template_notifikasi_id' => $template->id,
            'nama_template' => $template->nama,
            'tipe' => 'pengingat_tagihan',
            'status' => NotificationBatch::STATUS_PROCESSING,
            'total' => 1,
            'processed' => 0,
            'berhasil' => 0,
            'gagal' => 0,
        ]);

        $item = NotificationBatchItem::query()->create([
            'batch_id' => $batch->id,
            'pelanggan_id' => '221400009001',
            'nama_pelanggan' => 'Pelanggan Uji',
            'payment_status' => 'Belum Bayar',
            'nomor_telepon' => '081234567890',
            'nomor_tujuan' => '6281234567890',
            'pesan' => 'Halo Pelanggan Uji',
            'status' => NotificationBatchItem::STATUS_PENDING,
        ]);

        (new SendNotificationItemJob($item->id))->handle(app(FonnteGateway::class));

        Http::assertSent(function (ClientRequest $request): bool {
            $data = $request->data();

            return $request->url() === 'https://api.fonnte.test/send'
                && $request->hasHeader('Authorization', 'token-uji')
                && ($data['target'] ?? null) === '6281234567890'
                && ($data['message'] ?? null) === 'Halo Pelanggan Uji';
        });

        $item->refresh();
        $batch->refresh();

        $this->assertSame(NotificationBatchItem::STATUS_TERKIRIM, $item->status);
        $this->assertNull($item->alasan);
        $this->assertSame(NotificationBatch::STATUS_COMPLETED, $batch->status);
        $this->assertSame(1, $batch->berhasil);
        $this->assertSame(0, $batch->gagal);
        $this->assertSame(1, $batch->processed);

        $this->assertDatabaseHas('notifikasis', [
            'id' => $item->notifikasi_id,
            'pelanggan_id' => '221400009001',
            'payment_status' => 'Belum Bayar',
            'judul' => $template->nama,
            'pesan' => 'Halo Pelanggan Uji',
            'tipe' => 'pengingat_tagihan',
            'status' => Notifikasi::STATUS_TERKIRIM,
            'alasan_gagal' => null,
        ]);
        $this->assertNotNull(Notifikasi::query()->find($item->notifikasi_id)?->dikirim_pada);
    }

    public function test_notification_job_marks_failed_and_stores_gateway_reason(): void
    {
        config([
            'services.fonnte.token' => 'token-uji',
            'services.fonnte.url' => 'https://api.fonnte.test/send',
        ]);

        Http::fake([
            'api.fonnte.test/*' => Http::response([
                'status' => false,
                'reason' => 'Nomor tidak terdaftar di WhatsApp',
            ]),
        ]);

        PaymentStatus::firstOrCreate(['name' => 'Belum Bayar']);
        Pelanggan::factory()->create([
            'id_pelanggan' => '221400009002',
            'nama' => 'Pelanggan Gagal',
            'nomor_telepon' => '081234567891',
            'status_pembayaran' => 'Belum Bayar',
        ]);
        $template = $this->createTemplate();

        $batch = NotificationBatch::query()->create([
            'template_notifikasi_id' => $template->id,
            'nama_template' => $template->nama,
            'tipe' => 'pengingat_tagihan',
            'status' => NotificationBatch::STATUS_PROCESSING,
            'total' => 1,
        ]);

        $item = NotificationBatchItem::query()->create([
            'batch_id' => $batch->id,
            'pelanggan_id' => '221400009002',
            'nama_pelanggan' => 'Pelanggan Gagal',
            'payment_status' => 'Belum Bayar',
            'nomor_telepon' => '081234567891',
            'nomor_tujuan' => '6281234567891',
            'pesan' => 'Halo Pelanggan Gagal',
            'status' => NotificationBatchItem::STATUS_PENDING,
        ]);

        (new SendNotificationItemJob($item->id))->handle(app(FonnteGateway::class));

        $item->refresh();
        $batch->refresh();

        $this->assertSame(NotificationBatchItem::STATUS_GAGAL, $item->status);
        $this->assertSame('Nomor tidak terdaftar di WhatsApp', $item->alasan);
        $this->assertSame(NotificationBatch::STATUS_COMPLETED, $batch->status);
        $this->assertSame(0, $batch->berhasil);
        $this->assertSame(1, $batch->gagal);

        $this->assertDatabaseHas('notifikasis', [
            'pelanggan_id' => '221400009002',
            'status' => Notifikasi::STATUS_GAGAL,
            'alasan_gagal' => 'Nomor tidak terdaftar di WhatsApp',
            'dikirim_pada' => null,
        ]);
    }

    public function test_notification_job_skips_invalid_phone_without_calling_gateway(): void
    {
        Http::fake();
        PaymentStatus::firstOrCreate(['name' => 'Belum Bayar']);
        Pelanggan::factory()->create([
            'id_pelanggan' => '221400009003',
            'nama' => 'Tanpa Nomor Valid',
            'nomor_telepon' => '12345',
            'status_pembayaran' => 'Belum Bayar',
        ]);
        $template = $this->createTemplate();

        $batch = NotificationBatch::query()->create([
            'template_notifikasi_id' => $template->id,
            'nama_template' => $template->nama,
            'tipe' => 'pengingat_tagihan',
            'status' => NotificationBatch::STATUS_PROCESSING,
            'total' => 1,
        ]);

        $item = NotificationBatchItem::query()->create([
            'batch_id' => $batch->id,
            'pelanggan_id' => '221400009003',
            'nama_pelanggan' => 'Tanpa Nomor Valid',
            'payment_status' => 'Belum Bayar',
            'nomor_telepon' => '12345',
            'nomor_tujuan' => null,
            'pesan' => 'Halo',
            'status' => NotificationBatchItem::STATUS_PENDING,
        ]);

        (new SendNotificationItemJob($item->id))->handle(app(FonnteGateway::class));

        Http::assertNothingSent();

        $item->refresh();
        $this->assertSame(NotificationBatchItem::STATUS_GAGAL, $item->status);
        $this->assertSame('Nomor telepon kosong atau tidak valid.', $item->alasan);
        $this->assertDatabaseHas('notifikasis', [
            'pelanggan_id' => '221400009003',
            'status' => Notifikasi::STATUS_GAGAL,
            'alasan_gagal' => 'Nomor telepon kosong atau tidak valid.',
        ]);
    }

    public function test_progress_endpoint_returns_counts_and_failure_reasons(): void
    {
        $batch = NotificationBatch::query()->create([
            'nama_template' => 'Pengingat Jatuh Tempo',
            'tipe' => 'pengingat_tagihan',
            'status' => NotificationBatch::STATUS_COMPLETED,
            'total' => 2,
            'processed' => 2,
            'berhasil' => 1,
            'gagal' => 1,
        ]);

        NotificationBatchItem::query()->create([
            'batch_id' => $batch->id,
            'pelanggan_id' => '221400009004',
            'nama_pelanggan' => 'Pelanggan Berhasil',
            'nomor_telepon' => '081234567892',
            'status' => NotificationBatchItem::STATUS_TERKIRIM,
        ]);
        NotificationBatchItem::query()->create([
            'batch_id' => $batch->id,
            'pelanggan_id' => '221400009005',
            'nama_pelanggan' => 'Pelanggan Gagal',
            'nomor_telepon' => '081234567893',
            'status' => NotificationBatchItem::STATUS_GAGAL,
            'alasan' => 'Nomor tidak terdaftar di WhatsApp',
        ]);

        $this->actingAs(User::factory()->create())
            ->getJson(route('notifikasi.kirim.progress', $batch))
            ->assertOk()
            ->assertJsonPath('batch.is_complete', true)
            ->assertJsonPath('batch.total', 2)
            ->assertJsonPath('batch.processed', 2)
            ->assertJsonPath('batch.berhasil', 1)
            ->assertJsonPath('batch.gagal', 1)
            ->assertJsonPath('batch.failures.0.pelanggan_id', '221400009005')
            ->assertJsonPath('batch.failures.0.nama', 'Pelanggan Gagal')
            ->assertJsonPath('batch.failures.0.alasan', 'Nomor tidak terdaftar di WhatsApp');
    }

    public function test_retry_failed_resends_only_failed_items(): void
    {
        Queue::fake();
        PaymentStatus::firstOrCreate(['name' => 'Belum Bayar']);
        $template = $this->createTemplate();

        $batch = NotificationBatch::query()->create([
            'template_notifikasi_id' => $template->id,
            'nama_template' => $template->nama,
            'tipe' => 'pengingat_tagihan',
            'status' => NotificationBatch::STATUS_COMPLETED,
            'total' => 2,
            'processed' => 2,
            'berhasil' => 1,
            'gagal' => 1,
        ]);

        $okItem = NotificationBatchItem::query()->create([
            'batch_id' => $batch->id,
            'pelanggan_id' => '221400009006',
            'nama_pelanggan' => 'Pelanggan OK',
            'nomor_telepon' => '081234567894',
            'nomor_tujuan' => '6281234567894',
            'pesan' => 'Halo OK',
            'status' => NotificationBatchItem::STATUS_TERKIRIM,
        ]);
        $failedItem = NotificationBatchItem::query()->create([
            'batch_id' => $batch->id,
            'pelanggan_id' => '221400009007',
            'nama_pelanggan' => 'Pelanggan Gagal',
            'nomor_telepon' => '081234567895',
            'nomor_tujuan' => '6281234567895',
            'pesan' => 'Halo Gagal',
            'status' => NotificationBatchItem::STATUS_GAGAL,
            'alasan' => 'Gateway timeout',
            'percobaan' => 1,
        ]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('notifikasi.kirim.retry', $batch))
            ->assertOk()
            ->assertJsonPath('batch.is_complete', false)
            ->assertJsonPath('batch.berhasil', 1)
            ->assertJsonPath('batch.gagal', 0)
            ->assertJsonPath('batch.processed', 1);

        $failedItem->refresh();
        $okItem->refresh();

        $this->assertSame(NotificationBatchItem::STATUS_PENDING, $failedItem->status);
        $this->assertNull($failedItem->alasan);
        $this->assertSame(2, $failedItem->percobaan);
        $this->assertSame(NotificationBatchItem::STATUS_TERKIRIM, $okItem->status);
        $this->assertDatabaseHas('notification_batches', [
            'id' => $batch->id,
            'status' => NotificationBatch::STATUS_PROCESSING,
        ]);

        Queue::assertPushed(SendNotificationItemJob::class, 1);
        Queue::assertPushed(
            SendNotificationItemJob::class,
            fn (SendNotificationItemJob $job): bool => $job->itemId === $failedItem->id,
        );
    }

    public function test_cannot_start_new_batch_while_another_batch_is_processing(): void
    {
        PaymentStatus::firstOrCreate(['name' => 'Belum Bayar']);
        $template = $this->createTemplate();
        Pelanggan::factory()->create(['status_pembayaran' => 'Belum Bayar']);

        NotificationBatch::query()->create([
            'template_notifikasi_id' => $template->id,
            'nama_template' => $template->nama,
            'tipe' => 'pengingat_tagihan',
            'status' => NotificationBatch::STATUS_PROCESSING,
            'total' => 1,
        ]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('notifikasi.kirim'), [
                'template_id' => $template->id,
                'status_pembayaran' => ['Belum Bayar'],
            ])
            ->assertStatus(409)
            ->assertJsonPath(
                'message',
                'Masih ada pengiriman notifikasi yang sedang berjalan. Tunggu hingga selesai sebelum memulai pengiriman baru.',
            );

        $this->assertSame(1, NotificationBatch::query()->count());
    }

    public function test_start_batch_validates_active_template_and_recipients(): void
    {
        PaymentStatus::firstOrCreate(['name' => 'Belum Bayar']);
        $inactiveTemplate = $this->createTemplate(['aktif' => false]);
        $activeTemplate = $this->createTemplate(['nama' => 'Template Aktif']);

        $this->actingAs(User::factory()->create())
            ->postJson(route('notifikasi.kirim'), [
                'template_id' => $inactiveTemplate->id,
                'status_pembayaran' => ['Belum Bayar'],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('template_id');

        $this->actingAs(User::factory()->create())
            ->postJson(route('notifikasi.kirim'), [
                'template_id' => $activeTemplate->id,
                'status_pembayaran' => ['Belum Bayar'],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('status_pembayaran');

        $this->assertSame(0, NotificationBatch::query()->count());
    }

    public function test_retry_rejects_when_there_are_no_failed_items(): void
    {
        $batch = NotificationBatch::query()->create([
            'nama_template' => 'Pengingat Jatuh Tempo',
            'tipe' => 'pengingat_tagihan',
            'status' => NotificationBatch::STATUS_COMPLETED,
            'total' => 1,
            'processed' => 1,
            'berhasil' => 1,
            'gagal' => 0,
        ]);

        NotificationBatchItem::query()->create([
            'batch_id' => $batch->id,
            'pelanggan_id' => '221400009008',
            'nama_pelanggan' => 'Pelanggan OK',
            'status' => NotificationBatchItem::STATUS_TERKIRIM,
        ]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('notifikasi.kirim.retry', $batch))
            ->assertStatus(422)
            ->assertJsonPath('message', 'Tidak ada notifikasi yang gagal untuk dikirim ulang.');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createTemplate(array $attributes = []): TemplateNotifikasi
    {
        return TemplateNotifikasi::query()->create([
            'nama' => 'Pengingat Jatuh Tempo',
            'jadwal' => 'Bulanan',
            'keterangan' => 'Template uji',
            'isi' => 'Halo {nama_pelanggan}, tagihan {nominal_tagihan}.',
            'urutan' => 1,
            'aktif' => true,
            ...$attributes,
        ]);
    }
}
