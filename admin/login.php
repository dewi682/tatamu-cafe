
<?php
declare(strict_types=1);

require_once __DIR__ . '/../api/session.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Tatamu Cafe & Gelato</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: #f5f2eb;
            font-family: Arial, sans-serif;
        }
        .login-box {
            width: 100%;
            max-width: 460px;
            padding: 40px;
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 14px;
        }
        h1 { margin-bottom: 8px; color: #222; }
        .subtitle { color: #888; margin-bottom: 30px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 22px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
        }
        button {
            width: 100%;
            padding: 15px;
            background: #171717;
            color: white;
            border: 0;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        button:disabled { opacity: .6; }
        #message { margin-top: 16px; text-align: center; color: #c62828; }
    </style>
</head>
<body>
<div class="login-box">
    <h1>Login Admin</h1>
    <p class="subtitle">Tatamu Cafe & Gelato</p>

    <form id="loginForm">
        <label for="username">Username</label>
        <input id="username" type="text" autocomplete="username" required>

        <label for="password">Password</label>
        <input id="password" type="password" autocomplete="current-password" required>

        <button id="loginButton" type="submit">Masuk</button>
        <p id="message"></p>
    </form>
</div>

<script>
const form = document.getElementById('loginForm');
const button = document.getElementById('loginButton');
const message = document.getElementById('message');

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    button.disabled = true;
    button.textContent = 'Memproses...';
    message.textContent = '';

    try {
        const response = await fetch('/api/admin-auth.php', {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'login',
                username: document.getElementById('username').value.trim(),
                password: document.getElementById('password').value
            })
        });

        const raw = await response.text();
        let result;

        try {
            result = JSON.parse(raw);
        } catch {
            throw new Error('Server error HTTP ' + response.status + '. Respons bukan JSON.');
        }

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Login gagal.');
        }

        window.location.href = 'dashboard.php';
    } catch (error) {
        message.textContent = error.message;
        button.disabled = false;
        button.textContent = 'Masuk';
    }
});
</script>
</body>
</html>
