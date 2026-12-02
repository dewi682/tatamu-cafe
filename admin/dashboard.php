```php
<?php
declare(strict_types=1);

// Gunakan session khusus admin yang tersimpan di Supabase.
require_once __DIR__ . '/../api/session.php';

// Periksa apakah admin sudah login.
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Konfigurasi Supabase dari Environment Variables Vercel.
$supabaseUrl = rtrim(getenv('SUPABASE_URL') ?: '', '/');
$serviceKey = getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '';

$totalPosts = 0;
$publishedPosts = 0;
$draftPosts = 0;
$recentPosts = [];
$errorMessage = '';

/**
 * Mengambil data artikel dari Supabase.
 */
if ($supabaseUrl && $serviceKey) {
    $endpoint = $supabaseUrl .
        '/rest/v1/blog_posts?select=title,status,created_at' .
        '&order=created_at.desc';

    $options = [
        'http' => [
            'method' => 'GET',
            'header' => implode("\r\n", [
                'apikey: ' . $serviceKey,
                'Authorization: Bearer ' . $serviceKey,
                'Accept: application/json'
            ]),
            'ignore_errors' => true,
            'timeout' => 15
        ]
    ];

    $context = stream_context_create($options);
    $result = @file_get_contents($endpoint, false, $context);

    if ($result === false) {
        $errorMessage = 'Gagal menghubungkan ke database.';
    } else {
        $posts = json_decode($result, true);

        if (is_array($posts)) {
            $totalPosts = count($posts);

            foreach ($posts as $post) {
                if (($post['status'] ?? '') === 'published') {
                    $publishedPosts++;
                }

                if (($post['status'] ?? '') === 'draft') {
                    $draftPosts++;
                }
            }

            $recentPosts = array_slice($posts, 0, 5);
        } else {
            $errorMessage = 'Data artikel tidak dapat dibaca.';
        }
    }
} else {
    $errorMessage = 'Konfigurasi Supabase belum lengkap.';
}

$adminUsername = htmlspecialchars(
    (string)($_SESSION['admin_username'] ?? 'Admin'),
    ENT_QUOTES,
    'UTF-8'
);

function escapeHtml($value): string {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Tatamu Cafe</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #222;
        }

        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #171717;
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            padding: 0 12px 30px;
            letter-spacing: 2px;
        }

        .brand small {
            display: block;
            font-size: 11px;
            color: #aaa;
            letter-spacing: 1px;
            margin-top: 6px;
            font-weight: normal;
        }

        .nav a {
            display: block;
            padding: 14px 12px;
            color: #ccc;
            text-decoration: none;
            border-radius: 7px;
            margin-bottom: 6px;
            font-size: 14px;
            transition: .2s;
        }

        .nav a.active,
        .nav a:hover {
            background: #d8ad28;
            color: #171717;
        }

        .bottom-nav {
            margin-top: auto;
            border-top: 1px solid #444;
            padding-top: 15px;
        }

        .bottom-nav a {
            display: block;
            color: #ccc;
            text-decoration: none;
            padding: 13px 12px;
            font-size: 14px;
        }

        .bottom-nav a:hover {
            color: #e4bd45;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
        }

        .admin-name {
            color: #777;
            font-size: 13px;
        }

        .welcome {
            background: #202020;
            color: white;
            padding: 28px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 21px;
            margin-bottom: 9px;
        }

        .welcome p {
            color: #ccc;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            border: 1px solid #eee;
        }

        .stat-card p {
            color: #777;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat-card h3 {
            font-size: 29px;
        }

        .section {
            background: white;
            border-radius: 10px;
            padding: 23px;
            border: 1px solid #eee;
        }

        .section h2 {
            font-size: 17px;
            margin-bottom: 18px;
        }

        .post-row {
            padding: 15px 0;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            font-size: 14px;
        }

        .post-title {
            overflow-wrap: anywhere;
        }

        .status {
            font-size: 11px;
            padding: 5px 9px;
            border-radius: 20px;
            background: #eee;
            white-space: nowrap;
        }

        .status.published {
            background: #e4f4e7;
            color: #26743a;
        }

        .status.draft {
            background: #fff2d5;
            color: #946b12;
        }

        .error {
            background: #fff0f0;
            color: #b42318;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .empty {
            color: #888;
            font-size: 14px;
            padding: 15px 0;
        }

        @media(max-width: 800px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 22px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 560px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .brand {
                padding-bottom: 15px;
            }

            .nav {
                display: flex;
                flex-wrap: wrap;
            }

            .nav a {
                padding: 10px;
                font-size: 12px;
            }

            .bottom-nav {
                display: flex;
                margin-top: 10px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        TATAMU
        <small>ADMIN PANEL</small>
    </div>

    <nav class="nav">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="blog.php">Blog & Artikel</a>
        <a href="settings.php">Pengaturan Admin</a>
    </nav>

    <div class="bottom-nav">
        <a href="../index.php" target="_blank">↗ Lihat Website</a>
        <a href="#" id="logoutButton">↪ Logout</a>
    </div>

</aside>

<main class="main">

    <header class="topbar">
        <h1>Dashboard</h1>

        <div class="admin-name">
            Admin: <?= $adminUsername ?>
        </div>
    </header>

    <?php if ($errorMessage): ?>
        <div class="error">
            <?= escapeHtml($errorMessage) ?>
        </div>
    <?php endif; ?>

    <section class="welcome">
        <h2>Selamat Datang di Tatamu Admin</h2>
        <p>
            Kelola artikel dan informasi Tatamu Cafe & Gelato dari sini.
        </p>
    </section>

    <section class="stats">

        <div class="stat-card">
            <p>Total Artikel</p>
            <h3><?= $totalPosts ?></h3>
        </div>

        <div class="stat-card">
            <p>Dipublikasikan</p>
            <h3><?= $publishedPosts ?></h3>
        </div>

        <div class="stat-card">
            <p>Draft</p>
            <h3><?= $draftPosts ?></h3>
        </div>

    </section>

    <section class="section">

        <h2>Artikel Terbaru</h2>

        <?php if (empty($recentPosts)): ?>

            <div class="empty">
                Belum ada artikel.
            </div>

        <?php else: ?>

            <?php foreach ($recentPosts as $post): ?>

                <div class="post-row">

                    <span class="post-title">
                        <?= escapeHtml($post['title'] ?? 'Tanpa judul') ?>
                    </span>

                    <span class="status <?= escapeHtml($post['status'] ?? '') ?>">
                        <?= ($post['status'] ?? '') === 'published'
                            ? 'Dipublikasikan'
                            : 'Draft' ?>
                    </span>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

</main>

<script>
document.getElementById('logoutButton').addEventListener(
    'click',
    async function(event) {
        event.preventDefault();

        if (!confirm('Apakah kamu yakin ingin logout?')) {
            return;
        }

        try {
            const response = await fetch('/api/admin-auth.php', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'logout'
                })
            });

            const result = await response.json();

            if (response.ok && result.success) {
                window.location.href = 'login.php';
            } else {
                alert(result.message || 'Logout gagal.');
            }

        } catch (error) {
            alert('Tidak dapat menghubungi server.');
        }
    }
);
</script>

</body>
</html>
```
