<?php

namespace App\Http\Controllers;

use App\Jobs\SendNotificationItemJob;
use App\Models\NotificationBatch;
use App\Models\NotificationBatchItem;
use App\Models\Notifikasi;
use App\Models\PaymentStatus;
use App\Models\Pelanggan;
use App\Models\TemplateNotifikasi;
use App\Services\PesanPengingatTagihan;
use App\Support\PhoneNumber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class NotifikasiKirimController extends Controller
{
    private const LOCK_KEY = 'notifikasi-kirim-batch';

    public function store(Request $request, PesanPengingatTagihan $messageService): JsonResponse
    {
        $validated = $request->validate([
            'template_id' => ['required', 'integer'],
            'status_pembayaran' => ['required', 'array', 'min:1'],
            'status_pembayaran.*' => ['string', Rule::exists('payment_statuses', 'name')],
        ], [
            'template_id.required' => 'Pilih template notifikasi terlebih dahulu.',
            'template_id.integer' => 'Template notifikasi tidak valid.',
            'status_pembayaran.required' => 'Pilih minimal satu status pelanggan.',
            'status_pembayaran.array' => 'Status pelanggan tidak valid.',
            'status_pembayaran.min' => 'Pilih minimal satu status pelanggan.',
            'status_pembayaran.*.exists' => 'Status pembayaran tidak terdaftar.',
        ]);

        $template = TemplateNotifikasi::query()
            ->where('aktif', true)
            ->find($validated['template_id']);

        if (! $template) {
            throw ValidationException::withMessages([
                'template_id' => 'Template notifikasi tidak aktif atau tidak ditemukan.',
            ]);
        }

        $statuses = array_values(array_unique($validated['status_pembayaran']));

        $recipients = Pelanggan::query()
            ->whereIn('status_pembayaran', $statuses)
            ->orderBy('nama')
            ->orderBy('id_pelanggan')
            ->get();

        if ($recipients->isEmpty()) {
            throw ValidationException::withMessages([
                'status_pembayaran' => 'Tidak ada pelanggan dengan status pembayaran yang dipilih.',
            ]);
        }

        $lock = Cache::lock(self::LOCK_KEY, 10);

        if (! $lock->get()) {
            return response()->json([
                'message' => 'Pengiriman lain sedang diproses. Tunggu hingga selesai lalu coba kembali.',
            ], 409);
        }

        try {
            if (NotificationBatch::query()->where('status', NotificationBatch::STATUS_PROCESSING)->exists()) {
                return response()->json([
                    'message' => 'Masih ada pengiriman notifikasi yang sedang berjalan. Tunggu hingga selesai sebelum memulai pengiriman baru.',
                ], 409);
            }

            $pendingItemIds = [];

            $batch = DB::transaction(function () use ($request, $recipients, $template, $messageService, &$pendingItemIds): NotificationBatch {
                $batch = NotificationBatch::query()->create([
                    'template_notifikasi_id' => $template->id,
                    'nama_template' => $template->nama,
                    'tipe' => 'pengingat_tagihan',
                    'status' => NotificationBatch::STATUS_PROCESSING,
                    'total' => $recipients->count(),
                    'processed' => 0,
                    'berhasil' => 0,
                    'gagal' => 0,
                    'user_id' => $request->user()?->id,
                ]);

                $invalidCount = 0;
                $periode = now();

                foreach ($recipients as $pelanggan) {
                    $pesan = $messageService->renderTemplate($template->isi, $pelanggan, $periode);
                    $pesan = $messageService->denganLink($messageService->denganGambar($pesan, $template), $template);
                    $phone = PhoneNumber::normalize($pelanggan->nomor_telepon);
                    $paymentStatus = $this->resolvePaymentStatus($pelanggan->status_pembayaran);

                    $itemAttributes = [
                        'batch_id' => $batch->id,
                        'pelanggan_id' => $pelanggan->id_pelanggan,
                        'nama_pelanggan' => $pelanggan->nama,
                        'payment_status' => $paymentStatus,
                        'nomor_telepon' => $pelanggan->nomor_telepon,
                        'nomor_tujuan' => $phone,
                        'pesan' => $pesan,
                    ];

                    if ($phone === null) {
                        $invalidCount++;
                        $alasan = 'Nomor telepon kosong atau tidak valid.';

                        $notifikasi = Notifikasi::query()->create([
                            'pelanggan_id' => $pelanggan->id_pelanggan,
                            'payment_status' => $paymentStatus,
                            'judul' => $template->nama,
                            'pesan' => $pesan,
                            'tipe' => 'pengingat_tagihan',
                            'status' => Notifikasi::STATUS_GAGAL,
                            'alasan_gagal' => $alasan,
                            'dikirim_pada' => null,
                            'dibaca_pada' => null,
                        ]);

                        NotificationBatchItem::query()->create([
                            ...$itemAttributes,
                            'status' => NotificationBatchItem::STATUS_GAGAL,
                            'alasan' => $alasan,
                            'notifikasi_id' => $notifikasi->id,
                        ]);

                        continue;
                    }

                    $item = NotificationBatchItem::query()->create([
                        ...$itemAttributes,
                        'status' => NotificationBatchItem::STATUS_PENDING,
                    ]);

                    $pendingItemIds[] = $item->id;
                }

                $batch->update([
                    'processed' => $invalidCount,
                    'gagal' => $invalidCount,
                    'status' => $recipients->count() > 0 && $invalidCount >= $recipients->count()
                        ? NotificationBatch::STATUS_COMPLETED
                        : NotificationBatch::STATUS_PROCESSING,
                ]);

                return $batch;
            });

            $this->dispatchItems($pendingItemIds);

            return response()->json([
                'message' => 'Pengiriman notifikasi dimulai.',
                'batch' => $this->progressData($batch->fresh()),
            ], 201);
        } finally {
            $lock->release();
        }
    }

    public function progress(NotificationBatch $batch): JsonResponse
    {
        return response()->json([
            'batch' => $this->progressData($batch),
        ]);
    }

    public function retryFailed(Request $request, NotificationBatch $batch): JsonResponse
    {
        $lock = Cache::lock(self::LOCK_KEY, 10);

        if (! $lock->get()) {
            return response()->json([
                'message' => 'Pengiriman lain sedang diproses. Tunggu hingga selesai lalu coba kembali.',
            ], 409);
        }

        try {
            if ($batch->fresh()?->status === NotificationBatch::STATUS_PROCESSING) {
                return response()->json([
                    'message' => 'Pengiriman batch ini masih berjalan. Tunggu hingga selesai.',
                ], 409);
            }

            if (NotificationBatch::query()
                ->where('status', NotificationBatch::STATUS_PROCESSING)
                ->where('id', '!=', $batch->id)
                ->exists()) {
                return response()->json([
                    'message' => 'Masih ada pengiriman notifikasi lain yang sedang berjalan. Tunggu hingga selesai.',
                ], 409);
            }

            $failedIds = $batch->items()
                ->where('status', NotificationBatchItem::STATUS_GAGAL)
                ->pluck('id');

            if ($failedIds->isEmpty()) {
                return response()->json([
                    'message' => 'Tidak ada notifikasi yang gagal untuk dikirim ulang.',
                ], 422);
            }

            DB::transaction(function () use ($batch, $failedIds): void {
                NotificationBatchItem::query()
                    ->whereIn('id', $failedIds)
                    ->update([
                        'status' => NotificationBatchItem::STATUS_PENDING,
                        'alasan' => null,
                        'diproses_pada' => null,
                        'percobaan' => DB::raw('percobaan + 1'),
                    ]);

                $batch->update([
                    'status' => NotificationBatch::STATUS_PROCESSING,
                ]);

                $counts = $this->liveCounts($batch);

                $batch->update([
                    'total' => $counts['total'],
                    'processed' => $counts['processed'],
                    'berhasil' => $counts['berhasil'],
                    'gagal' => $counts['gagal'],
                ]);
            });

            $this->dispatchItems($failedIds->all());

            return response()->json([
                'message' => 'Mengirim ulang notifikasi yang gagal.',
                'batch' => $this->progressData($batch->fresh()),
            ]);
        } finally {
            $lock->release();
        }
    }

    /**
     * @param  array<int, int>  $itemIds
     */
    private function dispatchItems(array $itemIds): void
    {
        $delaySeconds = max(0, (int) config('services.fonnte.delay_seconds', 5));

        foreach (array_values($itemIds) as $index => $itemId) {
            $job = new SendNotificationItemJob($itemId);

            if ($delaySeconds > 0 && $index > 0) {
                $job->delay(now()->addSeconds($index * $delaySeconds));
            }

            dispatch($job);
        }
    }

    private function resolvePaymentStatus(?string $status): ?string
    {
        if (! filled($status)) {
            return null;
        }

        return PaymentStatus::query()->where('name', $status)->exists() ? $status : null;
    }

    /**
     * @return array{total: int, processed: int, berhasil: int, gagal: int}
     */
    private function liveCounts(NotificationBatch $batch): array
    {
        $counts = $batch->items()
            ->selectRaw(
                "count(*) as total,
                sum(case when status = 'terkirim' then 1 else 0 end) as berhasil,
                sum(case when status = 'gagal' then 1 else 0 end) as gagal,
                sum(case when status in ('terkirim', 'gagal') then 1 else 0 end) as processed"
            )
            ->first();

        return [
            'total' => (int) ($counts->total ?? 0),
            'processed' => (int) ($counts->processed ?? 0),
            'berhasil' => (int) ($counts->berhasil ?? 0),
            'gagal' => (int) ($counts->gagal ?? 0),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function progressData(NotificationBatch $batch): array
    {
        $counts = $this->liveCounts($batch);

        $failures = $batch->items()
            ->where('status', NotificationBatchItem::STATUS_GAGAL)
            ->orderBy('id')
            ->get(['pelanggan_id', 'nama_pelanggan', 'nomor_telepon', 'alasan'])
            ->map(fn (NotificationBatchItem $item): array => [
                'pelanggan_id' => $item->pelanggan_id,
                'nama' => $item->nama_pelanggan,
                'nomor_telepon' => $item->nomor_telepon,
                'alasan' => $item->alasan ?: 'Gateway gagal mengirim pesan.',
            ])
            ->all();

        $isComplete = $counts['total'] > 0 && $counts['processed'] >= $counts['total'];

        return [
            'id' => $batch->id,
            'status' => $isComplete ? NotificationBatch::STATUS_COMPLETED : NotificationBatch::STATUS_PROCESSING,
            'total' => $counts['total'],
            'processed' => $counts['processed'],
            'berhasil' => $counts['berhasil'],
            'gagal' => $counts['gagal'],
            'is_complete' => $isComplete,
            'failures' => $failures,
        ];
    }
}
