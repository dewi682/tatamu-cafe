
<?php

header('Content-Type: application/json; charset=utf-8');

function response($success, $message, $extra = [], $status = 200) {
    http_response_code($status);
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $extra));
    exit;
}

function supabaseRequest($method, $endpoint, $data = null) {
    $url = rtrim(getenv('SUPABASE_URL'), '/') . '/rest/v1/' . $endpoint;
    $key = getenv('SUPABASE_SERVICE_ROLE_KEY');

    if (!$key || !$url) {
        throw new Exception('Konfigurasi Supabase belum lengkap.');
    }

    $headers = [
        'apikey: ' . $key,
        'Authorization: Bearer ' . $key,
        'Content-Type: application/json',
        'Prefer: return=representation'
    ];

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 20
    ]);

    if ($data !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $result = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($result === false) {
        throw new Exception('Koneksi Supabase gagal: ' . $error);
    }

    $decoded = json_decode($result, true);

    if ($status < 200 || $status >= 300) {
        $message = is_array($decoded)
            ? ($decoded['message'] ?? $decoded['details'] ?? 'Permintaan Supabase gagal.')
            : 'Permintaan Supabase gagal.';
        throw new Exception($message);
    }

    return $decoded;
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        response(false, 'Gunakan metode POST.', [], 405);
    }

    $input = json_decode(file_get_contents('php://input'), true);

    if (!is_array($input)) {
        response(false, 'Format data tidak valid.', [], 400);
    }

    $action = $input['action'] ?? '';

    require_once __DIR__ . '/session.php';

    if ($action === 'setup') {
        $secret = getenv('ADMIN_SETUP_SECRET');

        if (!$secret || !hash_equals($secret, (string)($input['secret'] ?? ''))) {
            response(false, 'Setup secret tidak sesuai.', [], 403);
        }

        $username = trim($input['username'] ?? '');
        $password = $input['password'] ?? '';

        if ($username === '' || strlen($password) < 8) {
            response(false, 'Username wajib diisi dan password minimal 8 karakter.', [], 400);
        }

        $accounts = supabaseRequest('GET', 'admin_accounts?select=id&limit=1');

        if (!empty($accounts)) {
            response(false, 'Akun admin sudah dibuat sebelumnya.', [], 409);
        }

        supabaseRequest('POST', 'admin_accounts', [
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT)
        ]);

        response(true, 'Akun admin berhasil dibuat.');
    }

    if ($action === 'login') {
        $username = trim($input['username'] ?? '');
        $password = $input['password'] ?? '';

        if ($username === '' || $password === '') {
            response(false, 'Username dan password wajib diisi.', [], 400);
        }

        $accounts = supabaseRequest(
            'GET',
            'admin_accounts?select=id,username,password_hash&username=eq.' .
            rawurlencode($username) . '&limit=1'
        );

        if (empty($accounts) || !password_verify($password, $accounts[0]['password_hash'])) {
            response(false, 'Username atau password salah.', [], 401);
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = $accounts[0]['id'];
        $_SESSION['admin_username'] = $accounts[0]['username'];

        response(true, 'Login berhasil.', [
            'username' => $accounts[0]['username']
        ]);
    }

    if ($action === 'check') {
        $loggedIn = !empty($_SESSION['admin_id']);

        response(true, 'Status login diperiksa.', [
            'authenticated' => $loggedIn,
            'username' => $_SESSION['admin_username'] ?? null
        ]);
    }

    if ($action === 'change_password') {
        if (empty($_SESSION['admin_id'])) {
            response(false, 'Silakan login terlebih dahulu.', [], 401);
        }

        $oldPassword = $input['old_password'] ?? '';
        $newPassword = $input['new_password'] ?? '';

        if (strlen($newPassword) < 8) {
            response(false, 'Password baru minimal 8 karakter.', [], 400);
        }

        $accounts = supabaseRequest(
            'GET',
            'admin_accounts?select=id,password_hash&id=eq.' .
            rawurlencode((string)$_SESSION['admin_id']) . '&limit=1'
        );

        if (empty($accounts) || !password_verify($oldPassword, $accounts[0]['password_hash'])) {
            response(false, 'Password lama tidak sesuai.', [], 401);
        }

        supabaseRequest(
            'PATCH',
            'admin_accounts?id=eq.' . rawurlencode((string)$_SESSION['admin_id']),
            ['password_hash' => password_hash($newPassword, PASSWORD_DEFAULT)]
        );

        response(true, 'Password berhasil diganti.');
    }

    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();

        response(true, 'Logout berhasil.');
    }

    response(false, 'Action tidak dikenal.', [], 400);

} catch (Throwable $e) {
    error_log('ADMIN_AUTH_ERROR: ' . $e->getMessage());
    response(false, 'Terjadi kesalahan server: ' . $e->getMessage(), [], 500);
}
