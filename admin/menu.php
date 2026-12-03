
<?php
require_once __DIR__ . '/session.php';

header('Content-Type: application/json; charset=utf-8');

function response($success, $message = '', $data = null, $status = 200) {
    http_response_code($status);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

if (empty($_SESSION['admin_id'])) {
    response(false, 'Silakan login kembali.', null, 401);
}

$url = rtrim(getenv('SUPABASE_URL') ?: '', '/');
$key = getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '';

if (!$url || !$key) {
    response(false, 'Konfigurasi Supabase belum tersedia.', null, 500);
}

function dbRequest($method, $path, $body = null, $prefer = '') {
    global $url, $key;

    $headers = [
        'apikey: ' . $key,
        'Authorization: Bearer ' . $key,
        'Content-Type: application/json',
        'Accept: application/json'
    ];

    if ($prefer) $headers[] = 'Prefer: ' . $prefer;

    $ch = curl_init($url . '/rest/v1/' . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers
    ]);

    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }

    $result = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($result ?: '[]', true);

    if ($status < 200 || $status >= 300) {
        throw new Exception($data['message'] ?? 'Gagal mengakses database.');
    }

    return $data;
}

function uploadMenuImage($file) {
    global $url, $key;

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload foto gagal.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('Ukuran foto maksimal 5 MB.');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new Exception('File upload tidak valid.');
    }

    $mime = mime_content_type($file['tmp_name']);
    $types = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($types[$mime])) {
        throw new Exception('Format foto harus JPG, PNG, atau WebP.');
    }

    $filename = 'menu/' . bin2hex(random_bytes(16)) . '.' . $types[$mime];
    $content = file_get_contents($file['tmp_name']);

    $ch = curl_init($url . '/storage/v1/object/blog-images/' . $filename);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $content,
        CURLOPT_HTTPHEADER => [
            'apikey: ' . $key,
            'Authorization: Bearer ' . $key,
            'Content-Type: ' . $mime,
            'x-upsert: false'
        ]
    ]);

    $result = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($status < 200 || $status >= 300) {
        throw new Exception('Gagal mengunggah foto ke Storage.');
    }

    return $url . '/storage/v1/object/public/blog-images/' . $filename;
}

function deleteMenuImage($imageUrl) {
    global $url, $key;

    $prefix = $url . '/storage/v1/object/public/blog-images/menu/';

    if (strpos($imageUrl, $prefix) !== 0) return;

    $path = substr($imageUrl, strlen($url . '/storage/v1/object/public/blog-images/'));

    $ch = curl_init($url . '/storage/v1/object/blog-images/' . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'DELETE',
        CURLOPT_HTTPHEADER => [
            'apikey: ' . $key,
            'Authorization: Bearer ' . $key
        ]
    ]);

    curl_exec($ch);
    curl_close($ch);
}

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        $rows = dbRequest(
            'GET',
            'menu_items?select=id,name,category,price,image_url,is_available,sort_order&order=sort_order.asc'
        );
        response(true, '', $rows);
    }

    if ($method !== 'POST') {
        response(false, 'Metode tidak diizinkan.', null, 405);
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'save') {
        $id = $_POST['id'] ?? '';
        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_INT);
        $available = ($_POST['is_available'] ?? 'true') === 'true';
        $sortOrder = filter_var($_POST['sort_order'] ?? 0, FILTER_VALIDATE_INT);

        if ($name === '' || $category === '' || $price === false || $price < 0) {
            response(false, 'Nama, kategori, dan harga harus diisi dengan benar.', null, 422);
        }

        $existing = null;
        if ($id !== '') {
            $found = dbRequest('GET', 'menu_items?id=eq.' . rawurlencode($id) . '&select=*');
            if (!$found) response(false, 'Menu tidak ditemukan.', null, 404);
            $existing = $found[0];
        }

        $imageUrl = $existing['image_url'] ?? null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $newImage = uploadMenuImage($_FILES['image']);
            $imageUrl = $newImage;
        }

        $payload = [
            'name' => $name,
            'category' => $category,
            'price' => $price,
            'image_url' => $imageUrl,
            'is_available' => $available,
            'sort_order' => $sortOrder
        ];

        if ($id !== '') {
            dbRequest('PATCH', 'menu_items?id=eq.' . rawurlencode($id), $payload);
            if ($imageUrl !== ($existing['image_url'] ?? null)) {
                deleteMenuImage($existing['image_url'] ?? '');
            }
            response(true, 'Menu berhasil diperbarui.');
        }

        dbRequest('POST', 'menu_items', $payload, 'return=representation');
        response(true, 'Menu berhasil ditambahkan.');
    }

    if ($action === 'delete') {
        $id = $_POST['id'] ?? '';
        if ($id === '') response(false, 'ID menu tidak valid.', null, 422);

        $found = dbRequest('GET', 'menu_items?id=eq.' . rawurlencode($id) . '&select=image_url');

        if (!$found) response(false, 'Menu tidak ditemukan.', null, 404);

        dbRequest('DELETE', 'menu_items?id=eq.' . rawurlencode($id));
        deleteMenuImage($found[0]['image_url'] ?? '');

        response(true, 'Menu berhasil dihapus.');
    }

    response(false, 'Aksi tidak dikenal.', null, 400);

} catch (Throwable $e) {
    response(false, $e->getMessage(), null, 500);
}
