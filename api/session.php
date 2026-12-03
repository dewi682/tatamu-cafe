<?php

class SupabaseSessionHandler implements
    SessionHandlerInterface,
    SessionUpdateTimestampHandlerInterface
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
        ?array $data = null,
        string $prefer = ''
    ): array {
        $headers = [
            'apikey: ' . $this->key,
            'Authorization: Bearer ' . $this->key,
            'Content-Type: application/json',
        ];

        if ($prefer !== '') {
            $headers[] = 'Prefer: ' . $prefer;
        }

        $options = [
            'http' => [
                'method' => $method,
                'header' => implode("\r\n", $headers),
                'ignore_errors' => true,
                'timeout' => 15,
            ],
        ];

        if ($data !== null) {
            $options['http']['content'] = json_encode($data);
        }

        $context = stream_context_create($options);
        $body = file_get_contents(
            $this->url . '/rest/v1/' . $endpoint,
            false,
            $context
        );

        $status = 0;

        foreach ($http_response_header ?? [] as $header) {
            if (preg_match('/^HTTP\/\S+\s+(\d+)/', $header, $matches)) {
                $status = (int) $matches[1];
            }
        }

        return [
            'status' => $status,
            'body' => $body,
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
        $result = $this->request(
            'GET',
            'admin_sessions?session_id=eq.' . rawurlencode($id)
            . '&select=session_data'
        );

        if ($result['status'] !== 200) {
            return false;
        }

        $rows = json_decode($result['body'] ?? '', true);

        if (!is_array($rows) || empty($rows)) {
            return '';
        }

        return $rows[0]['session_data'] ?? '';
    }

    public function write(string $id, string $data): bool
    {
        $result = $this->request(
            'POST',
            'admin_sessions?on_conflict=session_id',
            [
                'session_id' => $id,
                'session_data' => $data,
                'last_activity' => time(),
            ],
            'resolution=merge-duplicates,return=minimal'
        );

        return $result['status'] >= 200 && $result['status'] < 300;
    }

    public function destroy(string $id): bool
    {
        $result = $this->request(
            'DELETE',
            'admin_sessions?session_id=eq.' . rawurlencode($id)
        );

        return $result['status'] >= 200 && $result['status'] < 300;
    }

    public function gc(int $max_lifetime): int|false
    {
        $expired = time() - $max_lifetime;

        $result = $this->request(
            'DELETE',
            'admin_sessions?last_activity=lt.' . $expired
        );

        if ($result['status'] < 200 || $result['status'] >= 300) {
            return false;
        }

        return 0;
    }

    public function validateId(string $id): bool
    {
        $result = $this->request(
            'GET',
            'admin_sessions?session_id=eq.' . rawurlencode($id)
            . '&select=session_id'
        );

        if ($result['status'] !== 200) {
            return false;
        }

        $rows = json_decode($result['body'] ?? '', true);

        return is_array($rows) && !empty($rows);
    }

    public function updateTimestamp(string $id, string $data): bool
    {
        $result = $this->request(
            'PATCH',
            'admin_sessions?session_id=eq.' . rawurlencode($id),
            ['last_activity' => time()]
        );

        return $result['status'] >= 200 && $result['status'] < 300;
    }
}

$url = getenv('SUPABASE_URL');
$key = getenv('SUPABASE_SERVICE_ROLE_KEY');

if (!$url || !$key) {
    throw new RuntimeException('Konfigurasi Supabase belum lengkap.');
}

$handler = new SupabaseSessionHandler($url, $key);

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.use_trans_sid', '0');

$isHttps =
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
    (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

session_name('tatamu_admin_session');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_set_save_handler($handler, true);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
