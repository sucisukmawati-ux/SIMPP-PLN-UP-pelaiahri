<?php

namespace App\Models;

use Database\Factories\PelangganFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    /** @use HasFactory<PelangganFactory> */
    use HasFactory;

    protected $table = 'pelanggan';

    protected $primaryKey = 'idpel';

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
}
