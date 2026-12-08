<?php

namespace App\Services\MockAdapter;

use App\Models\MockAdapterLog;
use App\Models\Organization;

class MockAdapterService
{
    /**
     * Available mock adapters and their descriptions (Persian).
     */
    public static function availableAdapters(): array
    {
        return [
            'police' => [
                'name' => 'پلیس',
                'description' => 'شبیه‌سازی جستجوی گزارش‌های اشیا مسروقه و مفقوده در پایگاه پلیس',
                'endpoints' => [
                    'search-incident' => 'جستجوی گزارش Incident بر اساس شماره گزارش',
                ],
            ],
            'central-bank' => [
                'name' => 'بانک مرکزی',
                'description' => 'شبیه‌سازی تایید کد ملی و شناسه پیگیری',
                'endpoints' => [
                    'verify-national-id' => 'تایید کد ملی',
                    'trace-payment' => 'پیگیری پرداخت',
                ],
            ],
            'gold-union' => [
                'name' => 'اصناف طلا و جواهر',
                'description' => 'شبیه‌سازی تایید شناسنامه کالا (Origin Certificate) و مالکیت',
                'endpoints' => [
                    'verify-certificate' => 'تایید شناسنامه کالا',
                    'check-ownership' => 'بررسی مالکیت',
                ],
            ],
        ];
    }

    /**
     * Simulate a call to an external mock adapter.
     *
     * @param string $adapter   police | central-bank | gold-union
     * @param string $endpoint
     * @param array  $payload
     * @param Organization|null $organization
     * @return array
     */
    public function call(string $adapter, string $endpoint, array $payload = [], ?Organization $organization = null): array
    {
        $method = $payload['_method'] ?? 'GET';
        unset($payload['_method']);

        $log = [
            'adapter_name' => $adapter,
            'endpoint' => $endpoint,
            'method' => $method,
            'request_payload' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'organization_id' => $organization?->id,
        ];

        try {
            $result = match ($adapter) {
                'police' => $this->handlePolice($endpoint, $payload),
                'central-bank' => $this->handleCentralBank($endpoint, $payload),
                'gold-union' => $this->handleGoldUnion($endpoint, $payload),
                default => throw new \InvalidArgumentException("Mock adapter '{$adapter}' not found."),
            };

            $log['response_payload'] = json_encode($result, JSON_UNESCAPED_UNICODE);
            $log['status'] = 'success';
            MockAdapterLog::create($log);

            return ['ok' => true, 'adapter' => $adapter, 'endpoint' => $endpoint, 'mock' => true, 'data' => $result];
        } catch (\Throwable $e) {
            $log['response_payload'] = json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
            $log['status'] = 'error';
            MockAdapterLog::create($log);

            return ['ok' => false, 'adapter' => $adapter, 'endpoint' => $endpoint, 'mock' => true, 'error' => $e->getMessage()];
        }
    }

    private function handlePolice(string $endpoint, array $payload): array
    {
        return match ($endpoint) {
            'search-incident' => [
                'found' => true,
                'incident_number' => $payload['incident_number'] ?? 'LST-2026-000001',
                'incident_type' => 'stolen',
                'status' => 'under_investigation',
                'reported_at' => now()->subDays(3)->toDateTimeString(),
                'location' => 'تهران، منطقه ۵',
                'description' => '[MOCK] برای debug فقط - داده واقعی نیست',
                'note' => 'این پاسخ Mock است و تا زمان فعال شدن API رسمی پلیس معتبر نیست.',
            ],
            default => throw new \InvalidArgumentException("Police endpoint '{$endpoint}' not supported in mock mode."),
        };
    }

    private function handleCentralBank(string $endpoint, array $payload): array
    {
        return match ($endpoint) {
            'verify-national-id' => [
                'national_id' => $payload['national_id'] ?? '',
                'valid' => true,
                'name' => '[MOCK] نام infer شده',
                'note' => 'این پاسخ Mock است و تا زمان فعال شدن API رسمی بانک مرکزی معتبر نیست.',
            ],
            'trace-payment' => [
                'tracking_code' => $payload['tracking_code'] ?? '',
                'status' => 'settled',
                'amount' => $payload['amount'] ?? 0,
                'note' => 'این پاسخ Mock است و تا زمان فعال شدن API رسمی بانک مرکزی معتبر نیست.',
            ],
            default => throw new \InvalidArgumentException("Central bank endpoint '{$endpoint}' not supported in mock mode."),
        };
    }

    private function handleGoldUnion(string $endpoint, array $payload): array
    {
        return match ($endpoint) {
            'verify-certificate' => [
                'certificate_id' => $payload['certificate_id'] ?? '',
                'origin_id' => $payload['origin_id'] ?? '',
                'valid' => true,
                'owner_name' => '[MOCK] مالک inferred',
                'status' => 'active',
                'note' => 'این پاسخ Mock است و تا زمان فعال شدن API رسمی اصناف معتبر نیست.',
            ],
            'check-ownership' => [
                'certificate_id' => $payload['certificate_id'] ?? '',
                'current_owner' => '[MOCK] مالک فعلی',
                'transferable' => true,
                'note' => 'این پاسخ Mock است و تا زمان فعال شدن API رسمی اصناف معتبر نیست.',
            ],
            default => throw new \InvalidArgumentException("Gold union endpoint '{$endpoint}' not supported in mock mode."),
        };
    }
}
