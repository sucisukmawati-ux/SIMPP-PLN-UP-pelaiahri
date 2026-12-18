<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NotificationBatch extends Model
{
    public const STATUS_PROCESSING = 'processing';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'template_notifikasi_id',
        'nama_template',
        'tipe',
        'status',
        'total',
        'processed',
        'berhasil',
        'gagal',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'integer',
            'processed' => 'integer',
            'berhasil' => 'integer',
            'gagal' => 'integer',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(TemplateNotifikasi::class, 'template_notifikasi_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(NotificationBatchItem::class, 'batch_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
