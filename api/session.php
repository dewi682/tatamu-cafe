
<?php
declare(strict_types=1);

/**
 * Penyimpanan PHP Session menggunakan Supabase PostgreSQL.
 * Membutuhkan SUPABASE_URL dan SUPABASE_SERVICE_ROLE_KEY
 * pada environment server.
 */

final class SupabaseSessionHandler implements SessionHandlerInterface
{
    private string $url;
    private string $key;

    public function __construct(string $url, string $key)
    {
        $this->url = rtrim($url, '/');
        $this->key = $key;
    }

    private function request(
        string $method,
        string $endpoint,
        ?array $body = null,
        array $extraHeaders = []
    ): array {
        $headers = array_merge([
            'apikey: ' . $this->key,
            'Authorization: Bearer ' . $this->key,
            'Content-Type: application/json',
            'Accept: application/json'
        ], $extraHeaders);

        $options = [
            'http' => [
                'method' => $method,
                'header' => implode("\r\n", $headers),
                'ignore_errors' => true,
                'timeout' => 10
            ]
        ];

        if ($body !== null) {
            $options['http']['content'] = json_encode($body);
        }

        $context = stream_context_create($options);

        $result = @file_get_contents(
            $this->url . '/rest/v1/' . $endpoint,
            false,
            $context
        );

        if ($result === false) {
            error_log('Supabase session request failed.');
            return ['status' => 0, 'data' => null];
        }

        $status = 0;

        foreach ($http_response_header ?? [] as $header) {
            if (preg_match('/^HTTP\/\S+\s+(\d+)/', $header, $matches)) {
                $status = (int) $matches[1];
            }
        }

        return [
            'status' => $status,
            'data' => json_decode($result, true)
        ];
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        $endpoint = 'admin_sessions?select=session_data'
            . '&session_id=eq.' . rawurlencode($id)
            . '&limit=1';

        $result = $this->request('GET', $endpoint);

        if ($result['status'] !== 200) {
            return false;
        }

        $row = $result['data'][0] ?? null;

        return is_array($row)
            ? (string) $row['session_data']
            : '';
    }

    public function write(string $id, string $data): bool
    {
        $result = $this->request(
            'POST',
            'admin_sessions?on_conflict=session_id',
            [
                'session_id' => $id,
                'session_data' => $data,
                'last_activity' => time()
            ],
            ['Prefer: resolution=merge-duplicates,return=minimal']
        );

        return $result['status'] >= 200
            && $result['status'] < 300;
    }

    public function destroy(string $id): bool
    {
        $result = $this->request(
            'DELETE',
            'admin_sessions?session_id=eq.' . rawurlencode($id)
        );

        return $result['status'] >= 200
            && $result['status'] < 300;
    }

    public function gc(int $max_lifetime): int|false
    {
        $cutoff = time() - $max_lifetime;

        $result = $this->request(
            'DELETE',
            'admin_sessions?last_activity=lt.' . $cutoff
        );

        return ($result['status'] >= 200 && $result['status'] < 300)
            ? 1
            : false;
    }
}

// Pastikan konfigurasi tersedia.
$url = getenv('SUPABASE_URL') ?: '';
$key = getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '';

if ($url === '' || $key === '') {
    error_log('Supabase session configuration is missing.');
    http_response_code(500);
    exit('Konfigurasi session server belum lengkap.');
}

// HTTPS wajib untuk cookie aman.
$isHttps = (
    !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
) || (
    ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
);

if (!$isHttps) {
    http_response_code(403);
    exit('Koneksi HTTPS diperlukan.');
}

// Konfigurasi session.
ini_set('session.use_strict_mode', '0');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_trans_sid', '0');
ini_set('session.gc_maxlifetime', '7200');

session_name('tatamu_admin_session');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);

$handler = new SupabaseSessionHandler($url, $key);

if (!session_set_save_handler($handler, true)) {
    http_response_code(500);
    exit('Gagal mengaktifkan penyimpanan session.');
}

if (!session_start()) {
    http_response_code(500);
    exit('Gagal memulai session.');
}
