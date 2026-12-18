<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationBatchItem extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_TERKIRIM = 'terkirim';

    public const STATUS_GAGAL = 'gagal';

    protected $fillable = [
        'batch_id',
        'pelanggan_id',
        'nama_pelanggan',
        'payment_status',
        'nomor_telepon',
        'nomor_tujuan',
        'pesan',
        'status',
        'alasan',
        'percobaan',
        'diproses_pada',
        'notifikasi_id',
    ];

    protected function casts(): array
    {
        return [
            'percobaan' => 'integer',
            'diproses_pada' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(NotificationBatch::class, 'batch_id');
    }

    public function notifikasi(): BelongsTo
    {
        return $this->belongsTo(Notifikasi::class);
    }

    public function isFinal(): bool
    {
        return in_array($this->status, [self::STATUS_TERKIRIM, self::STATUS_GAGAL], true);
    }
}
