
<?php

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);
    exit;
}

$supabaseUrl = getenv('SUPABASE_URL');
$supabaseKey = getenv('SUPABASE_ANON_KEY');

if (!$supabaseUrl || !$supabaseKey) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Konfigurasi Supabase belum tersedia'
    ]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$message = trim($data['message'] ?? '');

if ($name === '' || $message === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Nama dan pesan wajib diisi'
    ]);
    exit;
}

if (strlen($name) > 100 || strlen($message) > 3000 ||
    strlen($email) > 254 ||
    ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Data yang dikirim tidak valid'
    ]);
    exit;
}

$payload = [
    'name' => $name,
    'email' => $email !== '' ? $email : null,
    'message' => $message
];

$url = rtrim($supabaseUrl, '/') .
    '/rest/v1/contact_messages';

$curl = curl_init($url);

curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'apikey: ' . $supabaseKey,
        'Authorization: Bearer ' . $supabaseKey,
        'Prefer: return=minimal'
    ],
    CURLOPT_TIMEOUT => 15
]);

$response = curl_exec($curl);
$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

if ($response === false) {
    http_response_code(502);
    echo json_encode([
        'success' => false,
        'message' => 'Gagal menghubungi Supabase'
    ]);
    curl_close($curl);
    exit;
}

curl_close($curl);

if ($status < 200 || $status >= 300) {
    http_response_code($status ?: 502);
    echo json_encode([
        'success' => false,
        'message' => 'Pesan gagal disimpan'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Pesan berhasil disimpan'
]);
