<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_name',
        'action',
        'description',
        'operating_system',
        'ip_address',
    ];

    public static function detectOperatingSystem(?string $userAgent): string
    {
        $userAgent = strtolower((string) $userAgent);

        if (str_contains($userAgent, 'android')) {
            return 'Android';
        }
        if (str_contains($userAgent, 'iphone') || str_contains($userAgent, 'ipad') || str_contains($userAgent, 'ipod')) {
            return 'iOS';
        }
        if (str_contains($userAgent, 'windows phone')) {
            return 'Windows Phone';
        }
        if (str_contains($userAgent, 'windows')) {
            return 'Windows';
        }
        if (str_contains($userAgent, 'mac os') || str_contains($userAgent, 'macos')) {
            return 'macOS';
        }
        if (str_contains($userAgent, 'linux')) {
            return 'Linux';
        }

        return 'Tidak diketahui';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
