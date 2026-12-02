
<?php

header('Content-Type: application/json; charset=utf-8');

$supabaseUrl = getenv('SUPABASE_URL');
$supabaseKey = getenv('SUPABASE_SERVICE_ROLE_KEY');

if (!$supabaseUrl || !$supabaseKey) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Konfigurasi Supabase belum tersedia'
    ]);
    exit;
}

$url = rtrim($supabaseUrl, '/') .
    '/rest/v1/menu_items?select=name,category,price,image_url&is_available=eq.true&order=sort_order.asc';

$curl = curl_init($url);

curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'apikey: ' . $supabaseKey,
        'Authorization: Bearer ' . $supabaseKey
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

http_response_code($status);
echo $response;
