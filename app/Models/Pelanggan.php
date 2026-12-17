<?php

namespace App\Models;

use Database\Factories\PelangganFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    /** @use HasFactory<PelangganFactory> */
    use HasFactory;

    protected $table = 'pelanggan';

    // Primary key adalah id_pelanggan (kunci bisnis unik kanonis), bukan
    // idpel: idpel adalah alias legacy yang bisa null pada data impor lama,
    // sehingga route key, binding, dan query update berbasis PK gagal
    // untuk baris tersebut. Kolom idpel tetap disinkronkan di hook saving().
    protected $primaryKey = 'id_pelanggan';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id_pelanggan',
        'nama',
        'petugas',
        'unit',
        'nomor_telepon',
        'alamat',
        'nomor_kwh',
        'kddk',
        'tarif',
        'daya',
        'total_tagihan',
        'status_pembayaran',
        'latitude',
        'longitude',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'daya' => 'integer',
            'total_tagihan' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $pelanggan): void {
            $pelanggan->setAttribute('idpel', $pelanggan->getAttribute('id_pelanggan'));
            $pelanggan->setAttribute('no_hp', $pelanggan->getAttribute('nomor_telepon'));
        });
    }

    public function notifikasis(): HasMany
    {
        // notifikasis.pelanggan_id menyimpan nilai id_pelanggan, bukan idpel.
        return $this->hasMany(Notifikasi::class, 'pelanggan_id', 'id_pelanggan');
    }

    public function paymentStatus(): BelongsTo
    {
        return $this->belongsTo(PaymentStatus::class, 'status_pembayaran', 'name');
    }
}
