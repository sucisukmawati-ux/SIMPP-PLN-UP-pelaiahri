<?php

namespace Tests\Feature;

use App\Models\Notifikasi;
use App\Models\Pelanggan;
use App\Models\TemplateNotifikasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NotifikasiPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_notifikasi_index(): void
    {
        $pelanggan = Pelanggan::factory()->create([
            'nama' => 'Pelanggan Uji Notifikasi',
        ]);

        Notifikasi::create([
            'pelanggan_id' => $pelanggan->id_pelanggan,
            'judul' => 'Pengingat Tagihan Uji',
            'pesan' => 'Mohon melakukan pembayaran tagihan listrik Anda.',
            'tipe' => 'pengingat_tagihan',
            'status' => Notifikasi::STATUS_TERKIRIM,
            'dikirim_pada' => now(),
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('notifikasi.index'))
            ->assertOk()
            ->assertSee('ID Pelanggan')
            ->assertSee('Nama Pelanggan')
            ->assertSee('Status Pengiriman')
            ->assertSee('Tanggal Pengiriman')
            ->assertSee('Pelanggan Uji Notifikasi')
            ->assertSee($pelanggan->id_pelanggan)
            ->assertSee('pengingat_tagihan')
            ->assertSee('Terkirim')
            ->assertSee(route('notifikasi.index'))
            ->assertSee(route('notifikasi.template'))
            ->assertSee('Template Pengiriman')
            ->assertDontSee('#notifikasi');
    }

    public function test_guest_is_redirected_from_notifikasi_index(): void
    {
        $this->get(route('notifikasi.index'))
            ->assertRedirect(route('login'));
    }

    public function test_template_page_lists_templates_with_add_button_and_actions(): void
    {
        TemplateNotifikasi::create([
            'nama' => 'Awal Pembayaran',
            'jadwal' => 'Bulanan',
            'keterangan' => 'Dikirim di awal periode tagihan.',
            'isi' => 'Assalamualaikum wr.wb kepada Yth. Bapak/Ibu {nama_pelanggan}',
            'link_url' => 'https://simpp.example.com/bayar-tagihan',
            'urutan' => 1,
            'aktif' => true,
        ]);
        TemplateNotifikasi::create([
            'nama' => 'Pengingat Tunggakan',
            'jadwal' => 'Bulanan',
            'keterangan' => 'Dikirim setelah jatuh tempo terlewati.',
            'isi' => 'Tagihan {nama_pelanggan} tercatat sebagai tunggakan.',
            'urutan' => 3,
            'aktif' => false,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('notifikasi.template'))
            ->assertOk()
            ->assertSee('Template Pengiriman')
            ->assertSee('Tambah Notifikasi')
            ->assertSee('Status Pengiriman')
            ->assertSee('Awal Pembayaran')
            ->assertSee('Pengingat Tunggakan')
            ->assertSee('Bulanan')
            ->assertSee('{nama_pelanggan}')
            ->assertSee('Detail')
            ->assertSee('Foto/Gambar')
            ->assertSee('Link / URL')
            ->assertSee('Belum ada link')
            ->assertSee('https:\/\/simpp.example.com\/bayar-tagihan', false)
            ->assertSee('detail-template-link', false)
            ->assertSee('detail-template-link-empty', false)
            ->assertSee('template-link-url', false)
            ->assertSee('Belum ada gambar')
            ->assertSee('detail-template-gambar-placeholder', false)
            ->assertSee('accept="image/*"', false)
            ->assertSee('template-gambar-file-preview', false)
            ->assertSee('Pratinjau Isi Pesan')
            ->assertDontSee('periode dan tanggal jatuh tempo mengikuti periode tagihan yang berjalan')
            ->assertSee('Edit')
            ->assertSee('Hapus')
            ->assertSee(route('notifikasi.template.store'));
    }

    public function test_user_can_create_update_and_delete_template(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('notifikasi.template.store'), [
                'nama' => 'Template Uji',
                'keterangan' => 'Keterangan uji',
                'isi' => 'Halo {nama_pelanggan}',
                'link_url' => 'https://simpp.example.com/bayar-tagihan',
            ])
            ->assertRedirect(route('notifikasi.template'))
            ->assertSessionHas('status', 'Template notifikasi berhasil ditambahkan.');

        $this->assertDatabaseHas('template_notifikasis', [
            'nama' => 'Template Uji',
            'jadwal' => 'Bulanan',
            'link_url' => 'https://simpp.example.com/bayar-tagihan',
            'urutan' => 1,
            'aktif' => true,
        ]);

        $template = TemplateNotifikasi::query()->where('nama', 'Template Uji')->firstOrFail();

        $this->actingAs($user)
            ->put(route('notifikasi.template.update', $template), [
                'nama' => 'Template Berubah',
                'keterangan' => 'Keterangan berubah',
                'isi' => 'Halo {nama_pelanggan}, tagihan Anda berubah.',
                'link_url' => 'https://simpp.example.com/bayar-baru',
            ])
            ->assertRedirect(route('notifikasi.template'))
            ->assertSessionHas('status', 'Template notifikasi berhasil diperbarui.');

        $this->assertDatabaseHas('template_notifikasis', [
            'id' => $template->id,
            'nama' => 'Template Berubah',
            'jadwal' => 'Bulanan',
            'link_url' => 'https://simpp.example.com/bayar-baru',
            'urutan' => 1,
            'aktif' => true,
        ]);

        $this->actingAs($user)
            ->put(route('notifikasi.template.update', $template), [
                'nama' => 'Template Berubah',
                'keterangan' => 'Keterangan berubah',
                'isi' => 'Halo {nama_pelanggan}, tagihan Anda berubah.',
                'link_url' => '',
            ])
            ->assertRedirect(route('notifikasi.template'));

        $this->assertNull($template->refresh()->link_url);

        $this->actingAs($user)
            ->delete(route('notifikasi.template.destroy', $template))
            ->assertRedirect(route('notifikasi.template'))
            ->assertSessionHas('status', 'Template notifikasi berhasil dihapus.');

        $this->assertDatabaseMissing('template_notifikasis', ['id' => $template->id]);
    }

    public function test_template_link_url_must_be_a_valid_url_when_filled(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('notifikasi.template.store'), [
                'nama' => 'Template Link Invalid',
                'keterangan' => 'Link tidak valid',
                'isi' => 'Halo {nama_pelanggan}',
                'link_url' => 'bukan url yang valid',
            ])
            ->assertSessionHasErrors('link_url');

        $this->assertDatabaseMissing('template_notifikasis', ['nama' => 'Template Link Invalid']);
    }

    public function test_status_pengiriman_search_filters_by_customer_name(): void
    {
        $pelangganSatu = Pelanggan::factory()->create(['nama' => 'Nama Yang Dicari']);
        $pelangganDua = Pelanggan::factory()->create(['nama' => 'Nama Lainnya']);

        foreach ([$pelangganSatu, $pelangganDua] as $pelanggan) {
            Notifikasi::create([
                'pelanggan_id' => $pelanggan->id_pelanggan,
                'judul' => 'Pengingat',
                'pesan' => 'Pesan',
                'tipe' => 'pengingat_tagihan',
                'status' => Notifikasi::STATUS_TERKIRIM,
                'dikirim_pada' => now(),
            ]);
        }

        $this->actingAs(User::factory()->create())
            ->get(route('notifikasi.index', ['search' => 'Dicari']))
            ->assertOk()
            ->assertSee('Nama Yang Dicari')
            ->assertDontSee('Nama Lainnya');
    }

    public function test_guest_is_redirected_from_notifikasi_template(): void
    {
        $this->get(route('notifikasi.template'))
            ->assertRedirect(route('login'));
    }

    public function test_user_can_upload_replace_and_remove_template_image(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('notifikasi.template.store'), [
                'nama' => 'Template Bergambar',
                'keterangan' => 'Dengan gambar',
                'isi' => 'Halo {nama_pelanggan}',
                'gambar' => UploadedFile::fake()->image('banner.jpg', 800, 600),
            ])
            ->assertRedirect(route('notifikasi.template'));

        $template = TemplateNotifikasi::query()->where('nama', 'Template Bergambar')->firstOrFail();
        $gambarPertama = $template->gambar;

        $this->assertNotNull($gambarPertama);
        Storage::disk('public')->assertExists($gambarPertama);

        $this->actingAs($user)
            ->get(route('notifikasi.template'))
            ->assertOk()
            ->assertSee('Template Bergambar')
            ->assertSee('detail-template-gambar');

        $this->actingAs($user)
            ->put(route('notifikasi.template.update', $template), [
                'nama' => 'Template Bergambar',
                'keterangan' => 'Dengan gambar',
                'isi' => 'Halo {nama_pelanggan}',
                'gambar' => UploadedFile::fake()->image('banner-baru.png', 800, 600),
            ])
            ->assertRedirect(route('notifikasi.template'));

        $template->refresh();
        Storage::disk('public')->assertMissing($gambarPertama);
        Storage::disk('public')->assertExists($template->gambar);

        $gambarKedua = $template->gambar;

        $this->actingAs($user)
            ->put(route('notifikasi.template.update', $template), [
                'nama' => 'Template Bergambar',
                'keterangan' => 'Dengan gambar',
                'isi' => 'Halo {nama_pelanggan}',
                'hapus_gambar' => '1',
            ])
            ->assertRedirect(route('notifikasi.template'));

        $this->assertNull($template->refresh()->gambar);
        Storage::disk('public')->assertMissing($gambarKedua);
    }
}
