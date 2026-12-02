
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            padding: 45px;
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 14px;
        }

        h1 { color: #222; font-size: 28px; margin-bottom: 8px; }
        .subtitle { color: #888; margin-bottom: 35px; }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 24px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus { outline: none; border-color: #333; }

        button {
            width: 100%;
            padding: 15px;
            background: #171717;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:disabled { opacity: .6; cursor: not-allowed; }

        #message {
            margin-top: 16px;
            text-align: center;
            font-size: 14px;
            color: #c62828;
        }

        @media (max-width: 480px) {
            .login-box { padding: 30px 24px; }
        }
    </style>
</head>
<body>

<div class="login-box">
    <h1>Login Admin</h1>
    <p class="subtitle">Tatamu Cafe & Gelato</p>

    <form id="loginForm">
        <label for="username">Username</label>
        <input type="text" id="username"
            placeholder="Masukkan username"
            autocomplete="username" required>

        <label for="password">Password</label>
        <input type="password" id="password"
            placeholder="Masukkan password"
            autocomplete="current-password" required>

        <button type="submit" id="loginButton">Masuk</button>
        <p id="message"></p>
    </form>
</div>

<script>
const form = document.getElementById('loginForm');
const button = document.getElementById('loginButton');
const message = document.getElementById('message');

form.addEventListener('submit', async function(event) {
    event.preventDefault();

    button.disabled = true;
    button.textContent = 'Memproses...';
    message.textContent = '';

    try {
        const response = await fetch('/api/admin-auth.php', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'login',
                username: document.getElementById('username').value.trim(),
                password: document.getElementById('password').value
            })
        });

        const text = await response.text();
        let result;

        try {
            result = JSON.parse(text);
        } catch {
            throw new Error(
                'Server mengirim respons tidak valid (HTTP ' +
                response.status + '). Periksa Runtime Logs Vercel.'
            );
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
