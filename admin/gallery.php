
<?php
require_once __DIR__ . '/../api/session.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$username = htmlspecialchars(
    $_SESSION['admin_username'] ?? 'Admin',
    ENT_QUOTES,
    'UTF-8'
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Our Gallery | Tatamu Cafe</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f5f5f5;color:#222;font-family:Arial,sans-serif}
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
.panel{background:white;border:1px solid #eee;border-radius:10px;padding:24px;margin-bottom:22px}
label{display:block;font-size:13px;font-weight:bold;margin:15px 0 8px}
input{width:100%;padding:12px;border:1px solid #ddd;border-radius:6px;font:inherit}
button,.btn{display:inline-block;border:0;border-radius:6px;padding:11px 17px;background:#222;color:white;text-decoration:none;cursor:pointer;font-size:13px}
button:hover,.btn:hover{opacity:.8}
.gold{background:#a17c3b}
.red{background:#a33}
.help{font-size:12px;color:#888;margin-top:7px}
.message{padding:13px;border-radius:6px;margin-bottom:18px;display:none}
.success{background:#e7f5e9;color:#236b31}
.error{background:#fdeaea;color:#a22}
.gallery-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}
.gallery-card{border:1px solid #eee;border-radius:9px;overflow:hidden;background:#fff}
.gallery-card img{width:100%;height:190px;object-fit:cover;display:block;background:#eee}
.gallery-info{padding:15px}
.gallery-info p{font-size:13px;color:#777;min-height:18px}
.gallery-actions{display:flex;gap:7px;flex-wrap:wrap}
.gallery-actions button{flex:1}
.empty{text-align:center;padding:35px;color:#888}
@media(max-width:900px){.gallery-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:650px){
.sidebar{width:65px;padding:20px 7px}
.brand{font-size:0}
.brand:after{content:"T";font-size:22px}
.section{font-size:0}
.menu a{font-size:0;text-align:center}
.main{margin-left:65px}
.content{padding:15px}
.topbar{padding:0 15px}
.panel{padding:15px}
.gallery-grid{grid-template-columns:1fr}
}
</style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">TATAMU CAFE</div>
    <div class="section">MENU UTAMA</div>
    <nav class="menu">
        <a href="dashboard.php">▦ &nbsp; Dashboard</a>
        <a href="menu.php">☕ &nbsp; Data Menu</a>
        <a href="articles.php">▤ &nbsp; Blog & Artikel</a>
        <a class="active" href="gallery.php">▧ &nbsp; Our Gallery</a>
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
    <strong>Our Gallery</strong>
    <span>Admin: <?= $username ?></span>
</header>

<main class="content">
    <h1>Our Gallery</h1>
    <div class="subtitle">Kelola foto-foto Tatamu Cafe & Gelato.</div>

    <div id="message" class="message"></div>

    <section class="panel">
        <h3 id="formTitle">Tambah Foto Galeri</h3>

        <form id="galleryForm">
            <input type="hidden" name="id" id="imageId">

            <label>Foto</label>
            <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp">
            <div class="help">JPG, PNG, atau WebP. Maksimal 5 MB.</div>

            <img id="preview" alt="Preview foto" style="display:none;width:180px;height:120px;object-fit:cover;margin-top:12px;border-radius:7px">

            <label>Caption</label>
            <input type="text" name="caption" id="caption" maxlength="200" placeholder="Contoh: Suasana Tatamu Cafe">

            <label>Urutan Foto</label>
            <input type="number" name="sort_order" id="sortOrder" value="0">

            <br><br>
            <button type="submit" class="gold" id="saveButton">Simpan Foto</button>
            <button type="button" id="cancelButton" style="display:none">Batal Edit</button>
        </form>
    </section>

    <section class="panel">
        <h3>Daftar Foto Galeri</h3>
        <div id="galleryList" class="gallery-grid">
            <div class="empty">Memuat foto...</div>
        </div>
    </section>
</main>
</div>

<script>
const form = document.getElementById('galleryForm');
const list = document.getElementById('galleryList');
const message = document.getElementById('message');
const imageInput = document.getElementById('image');
const preview = document.getElementById('preview');

let galleryData = [];

function showMessage(text, type = 'success') {
    message.textContent = text;
    message.className = 'message ' + type;
    message.style.display = 'block';
    window.scrollTo({top: 0, behavior: 'smooth'});
}

async function requestGallery(options = {}) {
    const response = await fetch('../api/admin-gallery.php', {
        credentials: 'same-origin',
        ...options
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(result.message || 'Permintaan gagal.');
    }

    return result;
}

function renderGallery(items) {
    list.replaceChildren();

    if (!items.length) {
        const empty = document.createElement('div');
        empty.className = 'empty';
        empty.textContent = 'Belum ada foto galeri.';
        list.appendChild(empty);
        return;
    }

    items.forEach(item => {
        const card = document.createElement('article');
        card.className = 'gallery-card';

        const img = document.createElement('img');
        img.src = item.image_url;
        img.alt = item.caption || 'Foto Tatamu Cafe';

        const info = document.createElement('div');
        info.className = 'gallery-info';

        const caption = document.createElement('p');
        caption.textContent = item.caption || 'Tanpa caption';

        const order = document.createElement('p');
        order.textContent = 'Urutan: ' + item.sort_order;

        const actions = document.createElement('div');
        actions.className = 'gallery-actions';

        const edit = document.createElement('button');
        edit.textContent = 'Edit';
        edit.addEventListener('click', () => editImage(item.id));

        const remove = document.createElement('button');
        remove.textContent = 'Hapus';
        remove.className = 'red';
        remove.addEventListener('click', () => deleteImage(item.id));

        actions.append(edit, remove);
        info.append(caption, order, actions);
        card.append(img, info);
        list.appendChild(card);
    });
}

async function loadGallery() {
    try {
        const result = await requestGallery();
        galleryData = result.data || [];
        renderGallery(galleryData);
    } catch (error) {
        list.textContent = error.message;
        showMessage(error.message, 'error');
    }
}

function resetForm() {
    form.reset();
    document.getElementById('imageId').value = '';
    document.getElementById('sortOrder').value = 0;
    document.getElementById('formTitle').textContent = 'Tambah Foto Galeri';
    document.getElementById('saveButton').textContent = 'Simpan Foto';
    document.getElementById('cancelButton').style.display = 'none';
    preview.style.display = 'none';
    preview.src = '';
}

function editImage(id) {
    const item = galleryData.find(row => String(row.id) === String(id));
    if (!item) return;

    document.getElementById('imageId').value = item.id;
    document.getElementById('caption').value = item.caption || '';
    document.getElementById('sortOrder').value = item.sort_order ?? 0;
    document.getElementById('formTitle').textContent = 'Edit Foto Galeri';
    document.getElementById('saveButton').textContent = 'Simpan Perubahan';
    document.getElementById('cancelButton').style.display = 'inline-block';

    preview.src = item.image_url;
    preview.style.display = 'block';
    imageInput.value = '';

    window.scrollTo({top: 0, behavior: 'smooth'});
}

imageInput.addEventListener('change', () => {
    const file = imageInput.files[0];

    if (!file) return;

    if (file.size > 5 * 1024 * 1024) {
        imageInput.value = '';
        showMessage('Ukuran foto maksimal 5 MB.', 'error');
        return;
    }

    preview.src = URL.createObjectURL(file);
    preview.style.display = 'block';
});

form.addEventListener('submit', async event => {
    event.preventDefault();

    const id = document.getElementById('imageId').value;
    const file = imageInput.files[0];

    if (!id && !file) {
        showMessage('Pilih foto terlebih dahulu.', 'error');
        return;
    }

    if (file && file.size > 5 * 1024 * 1024) {
        showMessage('Ukuran foto maksimal 5 MB.', 'error');
        return;
    }

    const data = new FormData(form);
    data.append('action', id ? 'update' : 'create');

    const button = document.getElementById('saveButton');
    button.disabled = true;
    button.textContent = 'Menyimpan...';

    try {
        const result = await requestGallery({
            method: 'POST',
            body: data
        });

        showMessage(result.message);
        resetForm();
        await loadGallery();
    } catch (error) {
        showMessage(error.message, 'error');
    } finally {
        button.disabled = false;
        button.textContent = id ? 'Simpan Perubahan' : 'Simpan Foto';
    }
});

async function deleteImage(id) {
    if (!confirm('Yakin ingin menghapus foto ini?')) return;

    const data = new FormData();
    data.append('action', 'delete');
    data.append('id', id);

    try {
        const result = await requestGallery({
            method: 'POST',
            body: data
        });

        showMessage(result.message);
        await loadGallery();
    } catch (error) {
        showMessage(error.message, 'error');
    }
}

document.getElementById('cancelButton').addEventListener('click', resetForm);

loadGallery();
</script>
</body>
</html>
