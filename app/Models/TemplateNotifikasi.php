<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TemplateNotifikasi extends Model
{
    public const JADWAL_BULANAN = 'Bulanan';

    public const JADWAL_TAHUNAN = 'Tahunan';

    /**
     * @return array<int, string>
     */
    public static function jadwalOptions(): array
    {
        return [self::JADWAL_BULANAN, self::JADWAL_TAHUNAN];
    }

    protected $fillable = [
        'nama',
        'jadwal',
        'keterangan',
        'isi',
        'gambar',
        'link_url',
        'urutan',
        'aktif',
    ];

    protected $appends = ['gambar_url'];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    protected function gambarUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->gambar !== null && $this->gambar !== ''
                ? asset('storage/'.$this->gambar)
                : null,
        );
    }

    protected static function booted(): void
    {
        static::deleted(function (self $template): void {
            if ($template->gambar !== null && $template->gambar !== '') {
                Storage::disk('public')->delete($template->gambar);
            }
        });
    }
}
