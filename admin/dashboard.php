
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
    <title>Dashboard Admin - Tatamu Cafe</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #222;
        }
        header {
            background: #171717;
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        main { padding: 30px; }
        .panel {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 700px;
        }
        a {
            display: inline-block;
            background: #222;
            color: white;
            padding: 11px 18px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <header>
        <strong>TATAMU CAFE & GELATO</strong>
        <span>Admin: <?= $username ?></span>
    </header>

    <main>
        <div class="panel">
            <h2>Dashboard</h2>
            <p>Selamat datang di panel admin Tatamu Cafe & Gelato.</p>
            <p>Login berhasil dan session admin aktif.</p>
            <a href="../">Lihat Website</a>
            <a href="logout.php">Logout</a>
        </div>
    </main>
</body>
</html>
