<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class FonnteGateway
{
    /**
     * @return array{success: bool, reason: ?string}
     */
    public function send(string $phone, string $message): array
    {
        $token = (string) config('services.fonnte.token');

        if (trim($token) === '') {
            return [
                'success' => false,
                'reason' => 'Token Fonnte belum dikonfigurasi di .env (FONNTE_TOKEN).',
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])
                ->asForm()
                ->connectTimeout(10)
                ->timeout(20)
                ->post((string) config('services.fonnte.url', 'https://api.fonnte.com/send'), [
                    'target' => $phone,
                    'message' => $message,
                ]);
        } catch (Throwable $exception) {
            return [
                'success' => false,
                'reason' => Str::limit('Gagal menghubungi gateway Fonnte: '.$exception->getMessage(), 490),
            ];
        }

        if (! $response->successful()) {
            return [
                'success' => false,
                'reason' => Str::limit('Gateway Fonnte merespons HTTP '.$response->status().'.', 490),
            ];
        }

        $json = $response->json();

        if (! is_array($json)) {
            $body = trim($response->body());

            return [
                'success' => false,
                'reason' => Str::limit($body !== '' ? 'Respons gateway tidak valid: '.$body : 'Respons gateway tidak valid.', 490),
            ];
        }

        $status = $json['status'] ?? null;
        $success = $status === true
            || $status === 1
            || $status === '1'
            || (is_string($status) && strtolower($status) === 'true');

        if ($success) {
            return ['success' => true, 'reason' => null];
        }

        $reason = $json['reason'] ?? $json['detail'] ?? $json['message'] ?? null;

        if (is_array($reason)) {
            $reason = json_encode($reason);
        }

        if (! filled($reason)) {
            $reason = 'Gateway Fonnte menolak pengiriman.';
        }

        return [
            'success' => false,
            'reason' => Str::limit(trim((string) $reason), 490),
        ];
    }
}
