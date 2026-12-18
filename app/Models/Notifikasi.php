<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    public const STATUS_BELUM_TERKIRIM = 'belum_terkirim';

    public const STATUS_TERKIRIM = 'terkirim';

    public const STATUS_GAGAL = 'gagal';

    protected $fillable = [
        'pelanggan_id',
        'payment_status',
        'judul',
        'pesan',
        'tipe',
        'status',
        'alasan_gagal',
        'dikirim_pada',
        'dibaca_pada',
    ];

    protected function casts(): array
    {
        return [
            'dikirim_pada' => 'datetime',
            'dibaca_pada' => 'datetime',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        // pelanggan_id menyimpan nilai pelanggan.id_pelanggan (kunci bisnis
        // string), bukan nilai primary key model Pelanggan (idpel).
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id', 'id_pelanggan');
    }

    public function paymentStatus(): BelongsTo
    {
        // payment_statuses adalah tabel lookup (name), bukan transaksi pembayaran.
        return $this->belongsTo(PaymentStatus::class, 'payment_status', 'name');
    }
}
