
<?php
require_once __DIR__ . '/../api/session.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$username = htmlspecialchars($_SESSION['admin_username'] ?? 'Admin', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pengaturan Admin - Tatamu Cafe</title>
<style>
body{margin:0;background:#f5f5f5;font-family:Arial;color:#222}
header{background:#191919;color:white;padding:22px 30px}
main{max-width:650px;margin:35px auto;padding:25px;background:white;border-radius:10px}
a{color:#98732e;text-decoration:none}
input{display:block;width:100%;padding:12px;margin:10px 0 18px;border:1px solid #ddd;border-radius:6px;box-sizing:border-box}
button{background:#222;color:white;padding:12px 20px;border:0;border-radius:6px;cursor:pointer}
</style>
</head>
<body>
<header>
<strong>TATAMU CAFE & GELATO</strong>
</header>
<main>
<a href="dashboard.php">← Kembali ke Dashboard</a>
<h2>Pengaturan Admin</h2>
<p>Login sebagai: <?= $username ?></p>
<h3>Ganti Password</h3>
<form id="passwordForm">
<label>Password Lama</label>
<input type="password" name="old_password" required>
<label>Password Baru</label>
<input type="password" name="new_password" minlength="8" required>
<button type="submit">Simpan Password</button>
</form>
<p id="message"></p>
</main>
<script>
document.getElementById('passwordForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const data = Object.fromEntries(new FormData(this));
    data.action = 'change_password';

    const message = document.getElementById('message');

    try {
        const response = await fetch('../api/admin-auth.php', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            credentials: 'same-origin',
            body: JSON.stringify(data)
        });

        const result = await response.json();
        message.textContent = result.message;
        if(result.success) this.reset();
    } catch(error) {
        message.textContent = 'Gagal menghubungi server.';
    }
});
</script>
</body>
</html>
