<?php

namespace App\Services;

use App\Models\BookletNotice;
use App\Models\SecuritySetting;
use Illuminate\Support\Facades\Http;

class WhatsAppService
{
    public static function getConfig(): array
    {
        return [
            'enabled' => SecuritySetting::get('whatsapp_enabled', '0') === '1',
            'api_url' => rtrim((string)SecuritySetting::get('whatsapp_api_url', 'http://172.17.0.1:8081'), '/'),
            'api_key' => (string)SecuritySetting::get('whatsapp_api_key', 'customs_secret_key_2026'),
            'instance' => (string)SecuritySetting::get('whatsapp_instance_name', 'customs_bot'),
        ];
    }

    public static function isEnabled(): bool
    {
        $cfg = self::getConfig();
        return $cfg['enabled'] && !empty($cfg['api_url']) && !empty($cfg['instance']);
    }

    public static function getStatus(): array
    {
        $cfg = self::getConfig();
        if (empty($cfg['api_url']) || empty($cfg['instance'])) {
            return ['connected' => false, 'state' => 'unconfigured', 'error' => 'ڕێکخستنەکان تەواو نین'];
        }

        try {
            $res = Http::timeout(8)
                ->withHeaders(['apikey' => $cfg['api_key']])
                ->get("{$cfg['api_url']}/instance/connectionState/{$cfg['instance']}");

            if ($res->status() === 404) {
                return ['connected' => false, 'state' => 'not_found', 'error' => null];
            }

            if (!$res->successful()) {
                return ['connected' => false, 'state' => 'error', 'error' => 'HTTP ' . $res->status()];
            }

            $json = $res->json();
            $state = $json['instance']['state'] ?? $json['state'] ?? 'unknown';
            return [
                'connected' => ($state === 'open'),
                'state' => $state,
                'error' => null,
            ];
        } catch (\Throwable $e) {
            return ['connected' => false, 'state' => 'unreachable', 'error' => 'سێرڤەری WhatsApp نەکراوەتەوە (Docker)'];
        }
    }

    public static function getQrCode(): array
    {
        $cfg = self::getConfig();
        try {
            $headers = ['apikey' => $cfg['api_key']];
            $res = Http::timeout(12)
                ->withHeaders($headers)
                ->get("{$cfg['api_url']}/instance/connect/{$cfg['instance']}");

            if ($res->status() === 404) {
                // Create instance first
                $createRes = Http::timeout(15)
                    ->withHeaders($headers)
                    ->post("{$cfg['api_url']}/instance/create", [
                        'instanceName' => $cfg['instance'],
                        'integration' => 'WHATSAPP-BAILEYS',
                        'qrcode' => true,
                    ]);

                if (!$createRes->successful()) {
                    return ['success' => false, 'error' => 'نەتوانرا Instance دروست بکرێت: ' . $createRes->body()];
                }

                $cJson = $createRes->json();
                $base64 = $cJson['qrcode']['base64'] ?? $cJson['base64'] ?? null;
                return [
                    'success' => true,
                    'base64' => $base64,
                    'connected' => (($cJson['instance']['state'] ?? '') === 'open'),
                ];
            }

            if (!$res->successful()) {
                return ['success' => false, 'error' => 'هەڵە لە وەرگرتنی QR Code: HTTP ' . $res->status()];
            }

            $json = $res->json();
            $base64 = $json['base64'] ?? ($json['qrcode']['base64'] ?? null);
            $connected = (($json['instance']['state'] ?? '') === 'open');

            return [
                'success' => true,
                'base64' => $base64,
                'connected' => $connected,
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => 'نەتوانرا پەیوەندی بە Evolution API بکرێت: ' . $e->getMessage()];
        }
    }

    public static function logout(): array
    {
        $cfg = self::getConfig();
        try {
            $res = Http::timeout(10)
                ->withHeaders(['apikey' => $cfg['api_key']])
                ->delete("{$cfg['api_url']}/instance/logout/{$cfg['instance']}");

            return ['success' => $res->successful(), 'message' => $res->successful() ? 'پەیوەندی ژمارەکە پچڕێنرا؛ ئێستا دەتوانیت ژمارەی نوێ سکان بکەیت.' : 'هەڵە ڕوویدا لە پچڕاندن.'];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public static function checkNumberExists(?string $phone): array
    {
        $cfg = self::getConfig();
        if (!$cfg['enabled'] || empty($cfg['api_url']) || empty($cfg['instance'])) {
            return ['exists' => null, 'jid' => null, 'error' => null];
        }

        $normalized = BookletNotice::normalizePhoneNumber($phone);
        if (!$normalized) {
            return ['exists' => false, 'jid' => null, 'error' => 'ژمارە تەلەفۆن دروست نییە.'];
        }

        try {
            $res = Http::timeout(8)
                ->withHeaders(['apikey' => $cfg['api_key']])
                ->post("{$cfg['api_url']}/chat/whatsappNumbers/{$cfg['instance']}", [
                    'numbers' => [$normalized],
                ]);

            if ($res->successful()) {
                $data = $res->json();
                $first = is_array($data) ? ($data[0] ?? null) : null;
                if (is_array($first) && array_key_exists('exists', $first)) {
                    return [
                        'exists' => (bool)$first['exists'],
                        'jid' => $first['jid'] ?? null,
                        'error' => null,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Fall through and let sendText attempt directly
        }

        return ['exists' => null, 'jid' => null, 'error' => null];
    }

    public static function sendText(?string $phone, string $message): array
    {
        $cfg = self::getConfig();
        if (!$cfg['enabled']) {
            return ['success' => false, 'no_whatsapp' => false, 'error' => 'WhatsApp API چالاک نەکراوە لە ڕێکخستنەکاندا.'];
        }

        $normalized = BookletNotice::normalizePhoneNumber($phone);
        if (!$normalized) {
            return ['success' => false, 'no_whatsapp' => false, 'error' => 'ژمارە تەلەفۆن دروست نییە.'];
        }

        $check = self::checkNumberExists($phone);
        if ($check['exists'] === false) {
            return [
                'success' => false,
                'no_whatsapp' => true,
                'error' => 'ئەم ژمارەیە WhatsAppـی نییە (تۆمار نەکراوە).',
            ];
        }

        try {
            $res = Http::timeout(15)
                ->withHeaders(['apikey' => $cfg['api_key']])
                ->post("{$cfg['api_url']}/message/sendText/{$cfg['instance']}", [
                    'number' => $normalized,
                    'text' => $message,
                ]);

            if ($res->successful()) {
                return ['success' => true, 'no_whatsapp' => false, 'error' => null];
            }

            $body = $res->json();
            $detail = null;
            if (is_array($body)) {
                $msg = $body['response']['message'] ?? ($body['message'] ?? ($body['error'] ?? null));
                if (is_array($msg)) {
                    $detail = implode(', ', array_map(fn($v) => is_scalar($v) ? (string)$v : json_encode($v), $msg));
                } elseif (is_string($msg) && trim($msg) !== '') {
                    $detail = trim($msg);
                }
            }
            $errText = 'هەڵەی API: HTTP ' . $res->status() . ($detail ? " ({$detail})" : '');

            return ['success' => false, 'no_whatsapp' => false, 'error' => $errText];
        } catch (\Throwable $e) {
            return ['success' => false, 'no_whatsapp' => false, 'error' => 'پەیوەندی بە سێرڤەری WhatsApp سەرکەوتوو نەبوو: ' . $e->getMessage()];
        }
    }
}
