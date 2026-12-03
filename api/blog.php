
<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=60');

$supabaseUrl = rtrim(getenv('SUPABASE_URL') ?: '', '/');
$serviceKey = getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '';

if (!$supabaseUrl || !$serviceKey) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Konfigurasi database belum tersedia.'
    ]);
    exit;
}

$url = $supabaseUrl . '/rest/v1/blog_posts'
     . '?select=id,title,slug,content,image_url,created_at'
     . '&status=eq.published'
     . '&order=created_at.desc';

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'apikey: ' . $serviceKey,
        'Authorization: Bearer ' . $serviceKey,
        'Accept: application/json'
    ],
    CURLOPT_TIMEOUT => 15
]);

$response = curl_exec($ch);
$statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($response === false || $statusCode < 200 || $statusCode >= 300) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Artikel belum dapat dimuat.'
    ]);
    exit;
}

$posts = json_decode($response, true);

if (!is_array($posts)) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Format data artikel tidak valid.'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'data' => $posts
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
