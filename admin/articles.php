
<?php
require_once __DIR__ . '/../api/session.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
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
        $message = is_array($decoded)
            ? ($decoded['message'] ?? 'Permintaan database gagal.')
            : 'Permintaan database gagal.';

        throw new Exception($message);
    }

    return $decoded;
}

function uploadImage($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload foto gagal. Periksa ukuran file.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('Ukuran foto maksimal 5 MB.');
    }

    $imageInfo = getimagesize($file['tmp_name']);

    if (!$imageInfo) {
        throw new Exception('File harus berupa gambar.');
    }

    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $mime = $imageInfo['mime'];

    if (!isset($extensions[$mime])) {
        throw new Exception('Format foto harus JPG, PNG, atau WebP.');
    }

    $base = rtrim(getenv('SUPABASE_URL') ?: '', '/');
    $key = getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '';

    if (!$base || !$key) {
        throw new Exception('Konfigurasi Supabase belum lengkap.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];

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
    $error = curl_error($ch);
    curl_close($ch);

    if ($result === false || $status < 200 || $status >= 300) {
        throw new Exception('Gagal upload foto ke Supabase Storage.');
    }

    return $base . '/storage/v1/object/public/blog-images/' . $filename;
}

$message = '';
$error = '';
$editArticle = null;
$articles = [];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'save') {
            $id = trim($_POST['id'] ?? '');
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $status = $_POST['status'] ?? 'draft';

            if ($title === '' || $content === '') {
                throw new Exception('Judul dan isi artikel wajib diisi.');
            }

            if (!in_array($status, ['draft', 'published'], true)) {
                throw new Exception('Status artikel tidak valid.');
            }

            $slug = strtolower(
                trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-')
            );

            $data = [
                'title' => $title,
                'slug' => $slug,
                'content' => $content,
                'status' => $status
            ];

            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
            ) {
                $data['image_url'] = uploadImage($_FILES['image']);
            }

            if ($id !== '') {
                dbRequest(
                    'PATCH',
                    'blog_posts?id=eq.' . rawurlencode($id),
                    $data
                );

                $message = 'Artikel berhasil diperbarui.';
            } else {
                dbRequest('POST', 'blog_posts', $data);
                $message = 'Artikel berhasil dibuat.';
            }
        }

        if ($action === 'delete') {
            $id = trim($_POST['id'] ?? '');

            if ($id === '') {
                throw new Exception('ID artikel tidak valid.');
            }

            dbRequest(
                'DELETE',
                'blog_posts?id=eq.' . rawurlencode($id)
            );

            $message = 'Artikel berhasil dihapus.';
        }
    }

    if (isset($_GET['edit'])) {
        $items = dbRequest(
            'GET',
            'blog_posts?select=*&id=eq.' .
            rawurlencode($_GET['edit']) . '&limit=1'
        );

        if (!empty($items)) {
            $editArticle = $items[0];
        }
    }

    $articles = dbRequest(
        'GET',
        'blog_posts?select=*&order=created_at.desc'
    );

} catch (Throwable $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Blog & Artikel | Tatamu Cafe</title>

<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:#f5f5f5;color:#222}
.sidebar{position:fixed;inset:0 auto 0 0;width:245px;background:#191919;padding:25px 18px;color:white}
.brand{font-size:19px;font-weight:bold;color:#d6b36a;margin:5px 8px 40px}
.section{font-size:11px;color:#888;margin:25px 10px 12px}
.menu a{display:block;padding:14px 13px;margin:5px 0;color:#ccc;text-decoration:none;border-radius:7px;font-size:14px}
.menu a:hover,.menu a.active{background:#333;color:#e0bd75}
.main{margin-left:245px}
.topbar{height:72px;background:white;border-bottom:1px solid #eee;display:flex;align-items:center;justify-content:space-between;padding:0 30px}
.content{padding:30px}
h1{margin:0 0 8px;font-size:26px}
.subtitle{color:#888;margin-bottom:25px;font-size:14px}
.panel{background:white;padding:24px;border:1px solid #eee;border-radius:10px;margin-bottom:22px}
label{display:block;font-size:13px;font-weight:bold;margin:15px 0 8px}
input,textarea,select{width:100%;padding:12px;border:1px solid #ddd;border-radius:6px;font:inherit}
textarea{min-height:190px;resize:vertical}
button,.btn{display:inline-block;border:0;border-radius:6px;padding:11px 17px;background:#222;color:white;text-decoration:none;cursor:pointer;font-size:13px}
button:hover,.btn:hover{opacity:.8}
.btn-gold{background:#a17c3b}
.btn-red{background:#a33}
.actions{display:flex;gap:8px;align-items:center}
table{width:100%;border-collapse:collapse;font-size:13px}
th,td{text-align:left;padding:14px 10px;border-bottom:1px solid #eee;vertical-align:middle}
th{color:#888;font-weight:600}
.badge{padding:5px 9px;border-radius:20px;background:#eee;font-size:11px}
.success{padding:13px;background:#e7f5e9;color:#236b31;border-radius:6px;margin-bottom:18px}
.error{padding:13px;background:#fdeaea;color:#a22;border-radius:6px;margin-bottom:18px;overflow-wrap:anywhere}
.empty{color:#888;text-align:center;padding:25px}
.preview{width:140px;height:90px;object-fit:cover;border-radius:7px;margin-top:12px;border:1px solid #ddd}
.article-image{width:75px;height:55px;object-fit:cover;border-radius:6px}
.help{font-size:12px;color:#888;margin-top:7px}
@media(max-width:750px){
.sidebar{width:65px;padding:20px 7px}
.brand{font-size:0}
.brand:after{content:"T";font-size:22px}
.section{font-size:0}
.menu a{font-size:0;text-align:center}
.main{margin-left:65px}
.content{padding:15px}
.topbar{padding:0 15px}
.panel{padding:15px}
table{min-width:600px}
.table-wrap{overflow-x:auto}
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">TATAMU CAFE</div>

    <div class="section">MENU UTAMA</div>
    <nav class="menu">
        <a href="dashboard.php">▦ &nbsp; Dashboard</a>
        <a class="active" href="articles.php">▤ &nbsp; Blog & Artikel</a>
    </nav>

    <div class="section">PENGATURAN</div>
    <nav class="menu">
        <a href="settings.php">⚙ &nbsp; Pengaturan Admin</a>
        <a href="../">↗ &nbsp; Lihat Website</a>
        <a href="logout.php">⇥ &nbsp; Logout</a>
    </nav>
</aside>

<div class="main">

<header class="topbar">
    <strong>Blog & Artikel</strong>
    <span>Admin: <?= h($_SESSION['admin_username'] ?? 'Admin') ?></span>
</header>

<main class="content">

<h1>Blog & Artikel</h1>
<div class="subtitle">Kelola seluruh artikel Tatamu Cafe & Gelato.</div>

<?php if ($message): ?>
<div class="success"><?= h($message) ?></div>
<?php endif; ?>

<?php if ($error): ?>
<div class="error">Gagal: <?= h($error) ?></div>
<?php endif; ?>

<section class="panel">

<h3><?= $editArticle ? 'Edit Artikel' : 'Buat Artikel Baru' ?></h3>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="action" value="save">

<input type="hidden" name="id"
value="<?= h($editArticle['id'] ?? '') ?>">

<label>Judul Artikel</label>
<input
    type="text"
    name="title"
    required
    maxlength="200"
    value="<?= h($editArticle['title'] ?? '') ?>"
    placeholder="Masukkan judul artikel"
>

<label>Foto Artikel</label>
<input
    type="file"
    name="image"
    accept="image/jpeg,image/png,image/webp"
>

<div class="help">Format JPG, PNG, WebP. Maksimal 5 MB.</div>

<?php if (!empty($editArticle['image_url'])): ?>
    <p>Foto saat ini:</p>
    <img
        class="preview"
        src="<?= h($editArticle['image_url']) ?>"
        alt="Foto artikel saat ini"
    >
<?php endif; ?>

<label>Isi Artikel</label>
<textarea
    name="content"
    required
    placeholder="Tuliskan isi artikel..."
><?= h($editArticle['content'] ?? '') ?></textarea>

<label>Status Artikel</label>
<select name="status">
    <option value="draft"
        <?= ($editArticle['status'] ?? 'draft') === 'draft' ? 'selected' : '' ?>>
        Draft
    </option>

    <option value="published"
        <?= ($editArticle['status'] ?? '') === 'published' ? 'selected' : '' ?>>
        Published
    </option>
</select>

<br><br>

<button type="submit" class="btn-gold">
    <?= $editArticle ? 'Simpan Perubahan' : 'Simpan Artikel' ?>
</button>

<?php if ($editArticle): ?>
<a class="btn" href="articles.php">Batal Edit</a>
<?php endif; ?>

</form>
</section>

<section class="panel">

<h3>Daftar Artikel</h3>

<div class="table-wrap">
<table>

<thead>
<tr>
    <th>Foto</th>
    <th>Judul</th>
    <th>Status</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php if (empty($articles)): ?>

<tr>
    <td colspan="5" class="empty">Belum ada artikel.</td>
</tr>

<?php else: ?>

<?php foreach ($articles as $article): ?>

<tr>

<td>
<?php if (!empty($article['image_url'])): ?>
<img
    class="article-image"
    src="<?= h($article['image_url']) ?>"
    alt="Foto artikel"
>
<?php else: ?>
<span class="help">Belum ada foto</span>
<?php endif; ?>
</td>

<td><?= h($article['title'] ?? 'Tanpa judul') ?></td>

<td>
<span class="badge">
<?= h($article['status'] ?? '-') ?>
</span>
</td>

<td><?= h($article['created_at'] ?? '-') ?></td>

<td>
<div class="actions">

<a
    class="btn"
    href="articles.php?edit=<?= urlencode((string)($article['id'] ?? '')) ?>"
>
Edit
</a>

<form method="POST"
onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">

<input type="hidden" name="action" value="delete">

<input
    type="hidden"
    name="id"
    value="<?= h($article['id'] ?? '') ?>"
>

<button class="btn-red" type="submit">Hapus</button>

</form>

</div>
</td>

</tr>

<?php endforeach; ?>

<?php endif; ?>

</tbody>
</table>
</div>

</section>

</main>
</div>

</body>
</html>
