
<?php
require_once __DIR__ . '/session.php';

header('Content-Type: application/json; charset=utf-8');

function sendResponse($success, $message, $data = [], $status = 200) {
    http_response_code($status);
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $data));
    exit;
}

function dbRequest($method, $endpoint, $data = null) {
    $base = rtrim(getenv('SUPABASE_URL') ?: '', '/');
    $key = getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '';

    if (!$base || !$key) {
        throw new Exception('Konfigurasi Supabase belum lengkap.');
    }

    $ch = curl_init($base . '/rest/v1/' . $endpoint);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => [
            'apikey: ' . $key,
            'Authorization: Bearer ' . $key,
            'Content-Type: application/json',
            'Prefer: return=representation'
        ],
        CURLOPT_TIMEOUT => 30
    ]);

    if ($data !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $result = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($result === false) {
        throw new Exception('Koneksi database gagal: ' . $error);
    }

    $decoded = json_decode($result, true);

    if ($status < 200 || $status >= 300) {
        throw new Exception(
            is_array($decoded)
                ? ($decoded['message'] ?? 'Permintaan database gagal.')
                : 'Permintaan database gagal.'
        );
    }

    return $decoded;
}

function uploadGalleryImage($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload foto gagal.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('Ukuran foto maksimal 5 MB.');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new Exception('File upload tidak valid.');
    }

    $info = getimagesize($file['tmp_name']);
    $mime = $info['mime'] ?? '';

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!$info || !isset($extensions[$mime])) {
        throw new Exception('Format foto harus JPG, PNG, atau WebP.');
    }

    $base = rtrim(getenv('SUPABASE_URL') ?: '', '/');
    $key = getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '';

    if (!$base || !$key) {
        throw new Exception('Konfigurasi Supabase belum lengkap.');
    }

    $filename = 'gallery/' . bin2hex(random_bytes(16))
        . '.' . $extensions[$mime];

    $ch = curl_init(
        $base . '/storage/v1/object/blog-images/' . $filename
    );

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => file_get_contents($file['tmp_name']),
        CURLOPT_HTTPHEADER => [
            'apikey: ' . $key,
            'Authorization: Bearer ' . $key,
            'Content-Type: ' . $mime,
            'x-upsert: false'
        ],
        CURLOPT_TIMEOUT => 60
    ]);

    $result = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($result === false || $status < 200 || $status >= 300) {
        throw new Exception('Gagal mengunggah foto ke Supabase Storage.');
    }

    return [
        'url' => $base . '/storage/v1/object/public/blog-images/' . $filename,
        'path' => $filename
    ];
}

function deleteStorageImage($url) {
    $base = rtrim(getenv('SUPABASE_URL') ?: '', '/');
    $key = getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '';

    $prefix = $base . '/storage/v1/object/public/blog-images/';

    if (!$base || !$key || strpos($url, $prefix) !== 0) {
        return;
    }

    $path = substr($url, strlen($prefix));

    $ch = curl_init(
        $base . '/storage/v1/object/blog-images/' . $path
    );

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'DELETE',
        CURLOPT_HTTPHEADER => [
            'apikey: ' . $key,
            'Authorization: Bearer ' . $key
        ],
        CURLOPT_TIMEOUT => 30
    ]);

    curl_exec($ch);
    curl_close($ch);
}

try {
    if (empty($_SESSION['admin_id'])) {
        sendResponse(false, 'Silakan login terlebih dahulu.', [], 401);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $items = dbRequest(
            'GET',
            'gallery?select=id,image_url,caption,sort_order,created_at&order=sort_order.asc'
        );

        sendResponse(true, 'Data galeri berhasil diambil.', [
            'data' => $items
        ]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse(false, 'Metode tidak diizinkan.', [], 405);
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $caption = trim($_POST['caption'] ?? '');
        $order = (int)($_POST['sort_order'] ?? 0);

        if (
            !isset($_FILES['image']) ||
            $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            throw new Exception('Pilih foto terlebih dahulu.');
        }

        $image = uploadGalleryImage($_FILES['image']);

        try {
            $created = dbRequest('POST', 'gallery', [
                'image_url' => $image['url'],
                'caption' => $caption,
                'sort_order' => $order
            ]);
        } catch (Throwable $e) {
            deleteStorageImage($image['url']);
            throw $e;
        }

        sendResponse(true, 'Foto galeri berhasil ditambahkan.', [
            'data' => $created
        ]);
    }

    if ($action === 'update') {
        $id = trim($_POST['id'] ?? '');

        if ($id === '') {
            throw new Exception('ID foto tidak valid.');
        }

        $existing = dbRequest(
            'GET',
            'gallery?select=id,image_url&id=eq.' .
            rawurlencode($id) . '&limit=1'
        );

        if (empty($existing)) {
            throw new Exception('Foto galeri tidak ditemukan.');
        }

        $data = [
            'caption' => trim($_POST['caption'] ?? ''),
            'sort_order' => (int)($_POST['sort_order'] ?? 0)
        ];

        $newImageUrl = null;

        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $image = uploadGalleryImage($_FILES['image']);
            $data['image_url'] = $image['url'];
            $newImageUrl = $image['url'];
        }

        try {
            dbRequest(
                'PATCH',
                'gallery?id=eq.' . rawurlencode($id),
                $data
            );
        } catch (Throwable $e) {
            if ($newImageUrl) {
                deleteStorageImage($newImageUrl);
            }
            throw $e;
        }

        if ($newImageUrl) {
            deleteStorageImage($existing[0]['image_url']);
        }

        sendResponse(true, 'Foto galeri berhasil diperbarui.');
    }

    if ($action === 'delete') {
        $id = trim($_POST['id'] ?? '');

        if ($id === '') {
            throw new Exception('ID foto tidak valid.');
        }

        $existing = dbRequest(
            'GET',
            'gallery?select=id,image_url&id=eq.' .
            rawurlencode($id) . '&limit=1'
        );

        if (empty($existing)) {
            throw new Exception('Foto galeri tidak ditemukan.');
        }

        dbRequest(
            'DELETE',
            'gallery?id=eq.' . rawurlencode($id)
        );

        deleteStorageImage($existing[0]['image_url']);

        sendResponse(true, 'Foto galeri berhasil dihapus.');
    }

    sendResponse(false, 'Aksi tidak dikenal.', [], 400);

} catch (Throwable $e) {
    error_log('ADMIN_GALLERY_ERROR: ' . $e->getMessage());
    sendResponse(false, $e->getMessage(), [], 500);
}
