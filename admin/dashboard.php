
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
<title>Admin Panel | Tatamu Cafe & Gelato</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:#f5f5f5;color:#222}
.sidebar{position:fixed;inset:0 auto 0 0;width:250px;background:#191919;color:#fff;padding:25px 18px}
.brand{font-size:19px;font-weight:bold;color:#d6b36a;margin:5px 8px 40px}
.section{font-size:11px;color:#888;margin:25px 10px 12px;letter-spacing:1px}
.menu a{display:flex;align-items:center;gap:12px;padding:14px 13px;margin:5px 0;color:#ccc;text-decoration:none;border-radius:7px;font-size:14px}
.menu a:hover,.menu a.active{background:#333;color:#e0bd75}
.main{margin-left:250px}
.topbar{height:75px;background:white;border-bottom:1px solid #eee;display:flex;align-items:center;justify-content:space-between;padding:0 30px}
.content{padding:30px}
h1{font-size:27px;margin:0 0 8px}
.subtitle{color:#888;font-size:14px;margin-bottom:28px}
.cards{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.card{background:white;border:1px solid #eee;border-radius:10px;padding:22px}
.card-label{font-size:13px;color:#888}
.card-number{font-size:30px;font-weight:bold;margin-top:12px}
.welcome{background:#fff;border:1px solid #eee;border-radius:10px;padding:25px;margin-top:22px}
.card-icon{font-size:22px;color:#b18b43;margin-bottom:15px}
@media(max-width:700px){
.sidebar{width:68px;padding:20px 8px}
.brand{font-size:0;margin:10px 0 35px}
.brand:after{content:"T";font-size:22px}
.menu a{font-size:0;justify-content:center}
.menu a span{display:none}
.main{margin-left:68px}
.content{padding:18px}
.cards{grid-template-columns:1fr}
.topbar{padding:0 15px}
}
</style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">TATAMU CAFE</div>

    <div class="section">MENU UTAMA</div>
    <nav class="menu">
        <a class="active" href="dashboard.php">▦ <span>Dashboard</span></a>
        <a href="articles.php">▤ <span>Blog & Artikel</span></a>
    </nav>

    <div class="section">PENGATURAN</div>
    <nav class="menu">
        <a href="settings.php">⚙ <span>Pengaturan Admin</span></a>
        <a href="../">↗ <span>Lihat Website</span></a>
        <a href="logout.php">⇥ <span>Logout</span></a>
    </nav>
</aside>

<div class="main">
    <header class="topbar">
        <strong>Dashboard</strong>
        <span>Admin: <?= $username ?></span>
    </header>

    <main class="content">
        <h1>Dashboard</h1>
        <div class="subtitle">Selamat datang di panel admin Tatamu Cafe & Gelato.</div>

        <div class="cards">
            <div class="card">
                <div class="card-icon">▤</div>
                <div class="card-label">Blog & Artikel</div>
                <div class="card-number">Kelola</div>
            </div>
            <div class="card">
                <div class="card-icon">⚙</div>
                <div class="card-label">Pengaturan Admin</div>
                <div class="card-number">Akun</div>
            </div>
            <div class="card">
                <div class="card-icon">↗</div>
                <div class="card-label">Website</div>
                <div class="card-number">Tatamu</div>
            </div>
        </div>

        <div class="welcome">
            <h3>Selamat datang, <?= $username ?>!</h3>
            <p>Kelola konten dan pengaturan website Tatamu Cafe & Gelato melalui panel admin ini.</p>
        </div>
    </main>
</div>

</body>
</html>
