<?php

namespace App\Jobs;

use App\Models\NotificationBatch;
use App\Models\NotificationBatchItem;
use App\Models\Notifikasi;
use App\Models\PaymentStatus;
use App\Services\FonnteGateway;
use App\Support\PhoneNumber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class SendNotificationItemJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public function __construct(public int $itemId) {}

    public function handle(FonnteGateway $gateway): void
    {
        $claimed = NotificationBatchItem::query()
            ->whereKey($this->itemId)
            ->where('status', NotificationBatchItem::STATUS_PENDING)
            ->update([
                'status' => NotificationBatchItem::STATUS_PROCESSING,
                'diproses_pada' => now(),
            ]);

        if ($claimed === 0) {
            return;
        }

        $item = NotificationBatchItem::query()->with('batch')->find($this->itemId);

        if (! $item || ! $item->batch) {
            return;
        }

        $phone = PhoneNumber::normalize($item->nomor_tujuan ?: $item->nomor_telepon);

        if ($phone === null) {
            $this->finalize($item, false, 'Nomor telepon kosong atau tidak valid.');

            return;
        }

        $result = $gateway->send($phone, (string) $item->pesan);

        $this->finalize($item, (bool) $result['success'], $result['reason']);
    }

    public function failed(?Throwable $exception): void
    {
        $item = NotificationBatchItem::query()->find($this->itemId);

        if (! $item || $item->isFinal()) {
            return;
        }

        $this->finalize(
            $item,
            false,
            'Job gagal diproses: '.($exception?->getMessage() ?: 'kesalahan tidak diketahui'),
        );
    }

    private function finalize(NotificationBatchItem $item, bool $success, ?string $reason): void
    {
        $reason = $success
            ? null
            : Str::limit(trim((string) $reason) ?: 'Gateway gagal mengirim pesan.', 490);

        DB::transaction(function () use ($item, $success, $reason): void {
            $item = NotificationBatchItem::query()
                ->with('batch')
                ->lockForUpdate()
                ->find($item->id);

            if (! $item || ! $item->batch) {
                return;
            }

            $paymentStatus = $item->payment_status;

            if ($paymentStatus !== null && ! PaymentStatus::query()->where('name', $paymentStatus)->exists()) {
                $paymentStatus = null;
            }

            $attributes = [
                'pelanggan_id' => $item->pelanggan_id,
                'payment_status' => $paymentStatus,
                'judul' => $item->batch->nama_template,
                'pesan' => (string) $item->pesan,
                'tipe' => $item->batch->tipe ?: 'pengingat_tagihan',
                'status' => $success ? Notifikasi::STATUS_TERKIRIM : Notifikasi::STATUS_GAGAL,
                'alasan_gagal' => $reason,
                'dikirim_pada' => $success ? now() : null,
                'dibaca_pada' => null,
            ];

            $notifikasi = $item->notifikasi_id
                ? Notifikasi::query()->find($item->notifikasi_id)
                : null;

            if ($notifikasi !== null) {
                $notifikasi->update($attributes);
            } else {
                $notifikasi = Notifikasi::query()->create($attributes);
            }

            $item->update([
                'status' => $success
                    ? NotificationBatchItem::STATUS_TERKIRIM
                    : NotificationBatchItem::STATUS_GAGAL,
                'alasan' => $reason,
                'notifikasi_id' => $notifikasi->id,
            ]);

            $this->syncBatch($item->batch_id);
        });
    }

    private function syncBatch(int $batchId): void
    {
        $counts = NotificationBatchItem::query()
            ->where('batch_id', $batchId)
            ->selectRaw(
                "count(*) as total,
                sum(case when status = 'terkirim' then 1 else 0 end) as berhasil,
                sum(case when status = 'gagal' then 1 else 0 end) as gagal,
                sum(case when status in ('terkirim', 'gagal') then 1 else 0 end) as processed"
            )
            ->first();

        $batch = NotificationBatch::query()->find($batchId);

        if (! $batch || $counts === null) {
            return;
        }

        $total = (int) $counts->total;
        $processed = (int) $counts->processed;

        $batch->update([
            'total' => $total,
            'processed' => $processed,
            'berhasil' => (int) $counts->berhasil,
            'gagal' => (int) $counts->gagal,
            'status' => $total > 0 && $processed >= $total
                ? NotificationBatch::STATUS_COMPLETED
                : NotificationBatch::STATUS_PROCESSING,
        ]);
    }
}
