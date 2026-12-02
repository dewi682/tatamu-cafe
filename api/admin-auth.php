```php
<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function response(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

$supabaseUrl = rtrim(getenv('SUPABASE_URL') ?: '', '/');
$serviceKey = getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '';
$setupSecret = getenv('ADMIN_SETUP_SECRET') ?: '';

if (!$supabaseUrl || !$serviceKey) {
    response(500, [
        'success' => false,
        'message' => 'Konfigurasi database belum lengkap.'
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    response(405, [
        'success' => false,
        'message' => 'Method tidak diizinkan.'
    ]);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    response(400, [
        'success' => false,
        'message' => 'Data tidak valid.'
    ]);
}

$action = $input['action'] ?? '';

function supabaseRequest(
    string $method,
    string $endpoint,
    ?array $body = null
): array {
    global $supabaseUrl, $serviceKey;

    $headers = [
        'apikey: ' . $serviceKey,
        'Authorization: Bearer ' . $serviceKey,
        'Content-Type: application/json',
        'Accept: application/json'
    ];

    if (in_array($method, ['POST', 'PATCH'], true)) {
        $headers[] = 'Prefer: return=minimal';
    }

    $options = [
        'http' => [
            'method' => $method,
            'header' => implode("\r\n", $headers),
            'ignore_errors' => true,
            'timeout' => 15
        ]
    ];

    if ($body !== null) {
        $options['http']['content'] = json_encode($body);
    }

    $context = stream_context_create($options);

    $result = @file_get_contents(
        $supabaseUrl . '/rest/v1/' . $endpoint,
        false,
        $context
    );

    if ($result === false) {
        return [
            'ok' => false,
            'status' => 0,
            'data' => null
        ];
    }

    $status = 0;

    foreach ($http_response_header ?? [] as $header) {
        if (preg_match('/^HTTP\/\S+\s+(\d+)/', $header, $matches)) {
            $status = (int) $matches[1];
        }
    }

    return [
        'ok' => $status >= 200 && $status < 300,
        'status' => $status,
        'data' => json_decode($result, true)
    ];
}

/*
|--------------------------------------------------------------------------
| SETUP ADMIN PERTAMA
|--------------------------------------------------------------------------
*/

if ($action === 'setup') {
    if (!$setupSecret) {
        response(403, [
            'success' => false,
            'message' => 'Setup admin belum diaktifkan.'
        ]);
    }

    $providedSecret = (string)($input['setup_secret'] ?? '');

    if (!hash_equals($setupSecret, $providedSecret)) {
        response(403, [
            'success' => false,
            'message' => 'Kunci setup salah.'
        ]);
    }

    $username = trim((string)($input['username'] ?? ''));
    $password = (string)($input['password'] ?? '');

    if (!preg_match('/^[a-zA-Z0-9_-]{3,30}$/', $username)) {
        response(400, [
            'success' => false,
            'message' => 'Format username tidak valid.'
        ]);
    }

    if (strlen($password) < 8) {
        response(400, [
            'success' => false,
            'message' => 'Password minimal 8 karakter.'
        ]);
    }

    $existing = supabaseRequest(
        'GET',
        'admin_accounts?select=id&limit=1'
    );

    if (!$existing['ok']) {
        response(500, [
            'success' => false,
            'message' => 'Tidak dapat memeriksa akun admin.'
        ]);
    }

    if (!empty($existing['data'])) {
        response(409, [
            'success' => false,
            'message' => 'Akun admin sudah pernah dibuat.'
        ]);
    }

    $created = supabaseRequest('POST', 'admin_accounts', [
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT)
    ]);

    if (!$created['ok']) {
        response(500, [
            'success' => false,
            'message' => 'Gagal membuat akun admin.'
        ]);
    }

    response(200, [
        'success' => true,
        'message' => 'Akun admin berhasil dibuat.'
    ]);
}

/*
|--------------------------------------------------------------------------
| SESSION ADMIN
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/session.php';

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

if ($action === 'login') {
    $username = trim((string)($input['username'] ?? ''));
    $password = (string)($input['password'] ?? '');

    if ($username === '' || $password === '') {
        response(400, [
            'success' => false,
            'message' => 'Username dan password wajib diisi.'
        ]);
    }

    $result = supabaseRequest(
        'GET',
        'admin_accounts?select=id,username,password_hash&username=eq.'
        . rawurlencode($username) . '&limit=1'
    );

    if (!$result['ok'] || !is_array($result['data'])) {
        response(500, [
            'success' => false,
            'message' => 'Tidak dapat memeriksa akun admin.'
        ]);
    }

    $account = $result['data'][0] ?? null;

    if (!$account || !password_verify($password, $account['password_hash'])) {
        response(401, [
            'success' => false,
            'message' => 'Username atau password salah.'
        ]);
    }

    session_regenerate_id(true);

    $_SESSION['admin_id'] = $account['id'];
    $_SESSION['admin_username'] = $account['username'];

    response(200, [
        'success' => true,
        'message' => 'Login berhasil.',
        'username' => $account['username']
    ]);
}

/*
|--------------------------------------------------------------------------
| GANTI PASSWORD ADMIN
|--------------------------------------------------------------------------
*/

if ($action === 'change_password') {
    if (empty($_SESSION['admin_id'])) {
        response(401, [
            'success' => false,
            'message' => 'Silakan login terlebih dahulu.'
        ]);
    }

    $oldPassword = (string)($input['old_password'] ?? '');
    $newPassword = (string)($input['new_password'] ?? '');

    if ($oldPassword === '' || $newPassword === '') {
        response(400, [
            'success' => false,
            'message' => 'Semua kolom password wajib diisi.'
        ]);
    }

    if (strlen($newPassword) < 8) {
        response(400, [
            'success' => false,
            'message' => 'Password baru minimal 8 karakter.'
        ]);
    }

    $adminId = (string)$_SESSION['admin_id'];

    $result = supabaseRequest(
        'GET',
        'admin_accounts?select=id,password_hash&id=eq.'
        . rawurlencode($adminId) . '&limit=1'
    );

    if (!$result['ok'] || !is_array($result['data'])) {
        response(500, [
            'success' => false,
            'message' => 'Gagal memeriksa akun admin.'
        ]);
    }

    $account = $result['data'][0] ?? null;

    if (!$account || !password_verify($oldPassword, $account['password_hash'])) {
        response(401, [
            'success' => false,
            'message' => 'Password lama tidak sesuai.'
        ]);
    }

    $updated = supabaseRequest(
        'PATCH',
        'admin_accounts?id=eq.' . rawurlencode($adminId),
        [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]
    );

    if (!$updated['ok']) {
        response(500, [
            'success' => false,
            'message' => 'Gagal memperbarui password.'
        ]);
    }

    response(200, [
        'success' => true,
        'message' => 'Password berhasil diperbarui.'
    ]);
}

/*
|--------------------------------------------------------------------------
| CHECK SESSION
|--------------------------------------------------------------------------
*/

if ($action === 'check') {
    if (empty($_SESSION['admin_id'])) {
        response(401, [
            'success' => false,
            'authenticated' => false
        ]);
    }

    response(200, [
        'success' => true,
        'authenticated' => true,
        'username' => $_SESSION['admin_username'] ?? ''
    ]);
}

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

if ($action === 'logout') {
    $_SESSION = [];
    session_destroy();

    response(200, [
        'success' => true,
        'message' => 'Logout berhasil.'
    ]);
}

response(400, [
    'success' => false,
    'message' => 'Aksi tidak dikenal.'
]);
```
