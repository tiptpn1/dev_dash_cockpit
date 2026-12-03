<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class TaporaController extends Controller
{
    private const TOKEN_FILE = 'tapora_token.json';
    private const DEFAULT_BASE_URL = 'https://tapora.online/api';

    public function index()
    {
        $hasToken = !empty($this->getToken());

        return view('pages.tapora', [
            'hasToken' => $hasToken,
            'baseUrl' => $this->getBaseUrl(),
            'canManageToken' => $this->canManageToken(),
        ]);
    }

    public function saveToken(Request $request)
    {
        if (!$this->canManageToken()) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya admin/superadmin yang dapat memperbarui token API Tapora.',
            ], 403);
        }

        $request->validate([
            'access_token' => 'required|string|min:10',
        ]);

        $token = trim($request->input('access_token'));
        $token = preg_replace('/^Bearer\s+/i', '', $token);
        $token = trim($token, " \t\n\r\0\x0B\"'");

        if (!str_starts_with($token, 'eyJ') || count(explode('.', $token)) !== 3) {
            return response()->json([
                'success' => false,
                'message' => 'Format token tidak valid (panjang ' . strlen($token) . ' karakter). Pastikan yang disalin adalah nilai "access_token" yang panjang dan diawali "eyJ..." dari Response Body POST /token (bukan X-CSRF-TOKEN).',
            ], 422);
        }

        $this->storeToken($token);

        return response()->json([
            'success' => true,
            'message' => 'Token API Tapora berhasil disimpan.',
        ]);
    }

    public function devices(Request $request)
    {
        $token = $this->getToken();
        if (empty($token)) {
            return response()->json([
                'success' => true,
                'is_demo' => true,
                'data' => $this->getMockDevices(),
            ]);
        }

        $query = [];
        if ($request->filled('city_id')) {
            $query['city_id'] = $request->input('city_id');
        }

        $result = $this->callTaporaApi('/v1/devices', $query);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
                'status' => $result['status'] ?? 500,
            ], $result['status'] ?? 500);
        }

        $payload = $result['body'];
        $devices = $payload['data'] ?? $payload;

        return response()->json([
            'success' => true,
            'is_demo' => false,
            'data' => is_array($devices) ? $devices : [],
        ]);
    }

    public function dailyWeather(Request $request)
    {
        $deviceId = $request->input('device_id', 1);
        $startDate = $request->input('start_date', now()->subDays(13)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        $search = $request->input('search');

        $token = $this->getToken();
        if (empty($token)) {
            return response()->json([
                'success' => true,
                'is_demo' => true,
                'data' => $this->getMockDailyWeather((int) $deviceId, $startDate, $endDate, $search),
            ]);
        }

        $query = array_filter([
            'device_id' => $deviceId,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'search' => $search,
        ], fn ($v) => $v !== null && $v !== '');

        $result = $this->callTaporaApi('/v1/weather/daily', $query);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
                'status' => $result['status'] ?? 500,
            ], $result['status'] ?? 500);
        }

        $payload = $result['body'];
        $records = $payload['data'] ?? $payload;

        return response()->json([
            'success' => true,
            'is_demo' => false,
            'data' => is_array($records) ? $records : [],
        ]);
    }

    public function hourlyWeather(Request $request)
    {
        $deviceId = $request->input('device_id', 1);
        $date = $request->input('date', now()->format('Y-m-d'));

        $token = $this->getToken();
        if (empty($token)) {
            return response()->json([
                'success' => true,
                'is_demo' => true,
                'data' => $this->getMockHourlyWeather((int) $deviceId, $date),
            ]);
        }

        $result = $this->callTaporaApi('/v1/weather/hourly', [
            'device_id' => $deviceId,
            'date' => $date,
        ]);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
                'status' => $result['status'] ?? 500,
            ], $result['status'] ?? 500);
        }

        $payload = $result['body'];
        $records = $payload['data'] ?? $payload;

        return response()->json([
            'success' => true,
            'is_demo' => false,
            'data' => is_array($records) ? $records : [],
        ]);
    }

    private function canManageToken(): bool
    {
        $user = Auth::guard('custom')->user() ?? auth()->user();
        if (!$user) {
            return false;
        }

        $username = strtolower((string) ($user->username ?? ''));
        $role = strtolower((string) ($user->role ?? ''));

        return in_array($username, ['superadmin', 'admin'], true)
            || in_array($role, ['superadmin', 'admin'], true);
    }

    private function getBaseUrl(): string
    {
        return rtrim(config('services.tapora.base_url', env('TAPORA_API_BASE_URL', self::DEFAULT_BASE_URL)), '/');
    }

    private function getToken(): ?string
    {
        if (Storage::disk('local')->exists(self::TOKEN_FILE)) {
            $json = json_decode(Storage::disk('local')->get(self::TOKEN_FILE), true);
            if (!empty($json['access_token'])) {
                return $json['access_token'];
            }
        }

        $envToken = env('TAPORA_API_TOKEN');
        return !empty($envToken) ? trim($envToken) : null;
    }

    private function storeToken(string $token): void
    {
        Storage::disk('local')->put(self::TOKEN_FILE, json_encode([
            'access_token' => $token,
            'updated_at' => now()->toIso8601String(),
        ], JSON_PRETTY_PRINT));
    }

    /**
     * Panggil Tapora API dengan auto-refresh token (dengan lock agar aman dari race condition).
     */
    private function callTaporaApi(string $path, array $query = []): array
    {
        $baseUrl = $this->getBaseUrl();
        $token = $this->getToken();

        if (empty($token)) {
            return [
                'success' => false,
                'status' => 401,
                'message' => 'Token API Tapora belum dikonfigurasi.',
            ];
        }

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(20)
                ->get($baseUrl . $path, $query);

            if ($response->status() === 401) {
                $refreshResult = $this->refreshAccessToken($token);
                if (!empty($refreshResult['token'])) {
                    $response = Http::withToken($refreshResult['token'])
                        ->acceptJson()
                        ->timeout(20)
                        ->get($baseUrl . $path, $query);
                } else {
                    $detail = $refreshResult['error'] ?? 'Unknown error';
                    return [
                        'success' => false,
                        'status' => 401,
                        'message' => "Token Tapora kedaluwarsa dan gagal di-refresh ({$detail}). Pastikan token belum ter-refresh di tempat lain dan minta token baru ke admin Tapora.",
                    ];
                }
            }

            if ($response->status() === 429) {
                return [
                    'success' => false,
                    'status' => 429,
                    'message' => 'Batas request API Tapora tercapai (maks 60 request/menit). Silakan coba sesaat lagi.',
                ];
            }

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'status' => $response->status(),
                    'message' => 'Gagal mengambil data dari API Tapora (HTTP ' . $response->status() . ').',
                ];
            }

            return [
                'success' => true,
                'status' => 200,
                'body' => $response->json(),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'status' => 502,
                'message' => 'Koneksi ke server Tapora gagal: ' . $e->getMessage(),
            ];
        }
    }

    private function refreshAccessToken(string $failedToken): array
    {
        $lock = Cache::lock('tapora_token_refresh_lock', 15);

        try {
            $lock->block(10);

            // Cek ulang apakah proses lain baru saja me-refresh token
            $latestToken = $this->getToken();
            if (!empty($latestToken) && $latestToken !== $failedToken) {
                return ['token' => $latestToken];
            }

            $res = Http::withToken($failedToken)
                ->acceptJson()
                ->timeout(15)
                ->post($this->getBaseUrl() . '/refresh');

            if ($res->successful()) {
                $newToken = $res->json('access_token');
                if (!empty($newToken)) {
                    $this->storeToken($newToken);
                    return ['token' => $newToken];
                }
            }

            $errMsg = $res->json('message') ?? ('HTTP ' . $res->status());
            return ['token' => null, 'error' => $errMsg];
        } catch (\Throwable $e) {
            return ['token' => null, 'error' => $e->getMessage()];
        } finally {
            optional($lock)->release();
        }
    }

    private function getMockDevices(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Stasiun Cuaca Kebun Malabar (Demo)',
                'location' => 'Regional 2 — Bandung',
                'current_weather' => [
                    'temperature' => 30.3,
                    'humidity' => 74,
                    'pressure' => 970.5,
                    'wind_direction' => 279.9,
                    'wind_direction_code' => 'W',
                    'wind_speed' => 0.0,
                    'battery_soc' => 99.0,
                    'rainfall' => 0.0,
                    'rain_status' => 'No Rainfall Detected',
                    'updated_at' => now()->format('Y-m-d H:i') . ' WIB',
                ],
            ],
            [
                'id' => 2,
                'name' => 'Stasiun Cuaca Kebun Rancabali (Demo)',
                'location' => 'Regional 2 — Ciwidey',
                'current_weather' => [
                    'temperature' => 22.8,
                    'humidity' => 86,
                    'pressure' => 968.2,
                    'wind_direction' => 158.0,
                    'wind_direction_code' => 'SSE',
                    'wind_speed' => 1.4,
                    'battery_soc' => 94.5,
                    'rainfall' => 2.4,
                    'rain_status' => 'Light Rain',
                    'updated_at' => now()->format('Y-m-d H:i') . ' WIB',
                ],
            ],
            [
                'id' => 3,
                'name' => 'Stasiun Cuaca Kebun Kaligua (Demo)',
                'location' => 'Regional 3 — Brebes',
                'current_weather' => [
                    'temperature' => 24.1,
                    'humidity' => 81,
                    'pressure' => 971.0,
                    'wind_direction' => 135.4,
                    'wind_direction_code' => 'SE',
                    'wind_speed' => 0.9,
                    'battery_soc' => 96.2,
                    'rainfall' => 0.0,
                    'rain_status' => 'No Rainfall Detected',
                    'updated_at' => now()->format('Y-m-d H:i') . ' WIB',
                ],
            ],
        ];
    }

    private function getMockHourlyWeather(int $deviceId, string $date): array
    {
        $maxHour = ($date === now()->format('Y-m-d')) ? (int) now()->format('G') : 23;
        $rows = [];
        for ($h = 0; $h <= $maxHour; $h++) {
            $seed = $h + ($deviceId * 5);
            $rain = ($deviceId === 2 && $h >= 6 && $h <= 8) ? round(($seed % 4) * 0.6, 1) : 0.0;
            $rows[] = [
                'hour' => sprintf('%02d:00', $h),
                'total_rainfall' => $rain,
                'avg_temp' => round(20.5 + ($h * 0.45) + (($seed % 3) * 0.2), 1),
                'avg_humidity' => round(88 - ($h * 0.7), 0),
                'avg_pressure' => 970.5,
                'avg_wind_speed' => round(($seed % 4) * 0.3, 1),
            ];
        }
        return $rows;
    }

    private function getMockDailyWeather(int $deviceId, string $startDate, string $endDate, ?string $search): array
    {
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);
        if ($start->gt($end)) {
            [$start, $end] = [$end, $start];
        }

        $directions = [
            ['code' => 'SSE', 'label' => 'Selatan-Tenggara', 'deg' => 158.54],
            ['code' => 'SE', 'label' => 'Tenggara', 'deg' => 135.20],
            ['code' => 'S', 'label' => 'Selatan', 'deg' => 180.10],
            ['code' => 'SW', 'label' => 'Barat Daya', 'deg' => 224.80],
            ['code' => 'E', 'label' => 'Timur', 'deg' => 92.40],
        ];

        $rows = [];
        $cursor = $end->copy();
        $limit = 0;

        while ($cursor->gte($start) && $limit < 60) {
            $seed = ($cursor->dayOfYear + $deviceId * 7);
            $rain = ($seed % 4 === 0) ? 0 : (($seed % 3 === 0) ? 37.0 : round(($seed * 3.7) % 45, 1));
            $cat = $rain == 0 ? 'Dry' : ($rain < 10 ? 'Light' : ($rain < 30 ? 'Moderate' : 'Heavy'));
            $dir = $directions[$seed % count($directions)];

            $row = [
                'obs_date' => $cursor->format('Y-m-d'),
                'day_name' => $cursor->format('l'),
                'month_name' => $cursor->format('M'),
                'year_name' => $cursor->format('y'),
                'total_rainfall' => $rain,
                'avg_temp' => round(24.5 + (($seed % 9) * 0.42), 2),
                'avg_humidity' => round(78.0 + (($seed % 11) * 1.15), 2),
                'avg_pressure' => round(969.5 + (($seed % 7) * 0.6), 1),
                'avg_wind_speed' => round(0.65 + (($seed % 8) * 0.14), 2),
                'avg_wind_direction' => $dir['deg'],
                'wind_direction_code' => $dir['code'],
                'wind_direction_label' => $dir['label'],
                'avg_batt_voltage' => round(13.35 + (($seed % 5) * 0.05), 2),
                'min_batt_voltage' => round(13.10 + (($seed % 4) * 0.04), 2),
                'avg_battery_soc' => round(84.0 + ($seed % 12), 1),
                'min_battery_soc' => 78 + ($seed % 9),
                'rain_category' => $cat,
            ];

            if (!empty($search)) {
                $s = strtolower($search);
                $haystack = strtolower($row['obs_date'] . ' ' . $row['day_name'] . ' ' . $row['rain_category'] . ' ' . $row['wind_direction_label']);
                if (str_contains($haystack, $s)) {
                    $rows[] = $row;
                }
            } else {
                $rows[] = $row;
            }

            $cursor->subDay();
            $limit++;
        }

        return $rows;
    }
}

