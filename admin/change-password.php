```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password Admin - Tatamu Cafe</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: #f5f2eb;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 100%;
            max-width: 460px;
            padding: 40px;
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 14px;
        }

        h1 {
            font-size: 25px;
            color: #222;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #888;
            margin-bottom: 30px;
            font-size: 14px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 22px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #333;
        }

        button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 7px;
            background: #171717;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        #message {
            margin-top: 18px;
            text-align: center;
            font-size: 14px;
        }

        .back {
            display: block;
            margin-top: 22px;
            text-align: center;
            color: #555;
            text-decoration: none;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Ganti Password</h1>
    <p class="subtitle">Tatamu Cafe & Gelato — Admin Panel</p>

    <form id="passwordForm">
        <label for="oldPassword">Password Lama</label>
        <input
            type="password"
            id="oldPassword"
            placeholder="Masukkan password lama"
            autocomplete="current-password"
            required
        >

        <label for="newPassword">Password Baru</label>
        <input
            type="password"
            id="newPassword"
            placeholder="Minimal 8 karakter"
            autocomplete="new-password"
            minlength="8"
            required
        >

        <label for="confirmPassword">Konfirmasi Password Baru</label>
        <input
            type="password"
            id="confirmPassword"
            placeholder="Ulangi password baru"
            autocomplete="new-password"
            minlength="8"
            required
        >

        <button type="submit" id="submitButton">
            Simpan Password Baru
        </button>

        <p id="message"></p>
    </form>

    <a href="dashboard.php" class="back">Kembali ke Dashboard</a>
</div>

<script>
const form = document.getElementById('passwordForm');
const button = document.getElementById('submitButton');
const message = document.getElementById('message');

async function checkLogin() {
    try {
        const response = await fetch('/api/admin-auth.php', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ action: 'check' })
        });

        const result = await response.json();

        if (!response.ok || !result.authenticated) {
            window.location.href = 'login.php';
        }
    } catch (error) {
        message.textContent = 'Tidak dapat memeriksa sesi login.';
        message.style.color = '#c62828';
        button.disabled = true;
    }
}

checkLogin();

form.addEventListener('submit', async function(event) {
    event.preventDefault();

    const oldPassword = document.getElementById('oldPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    if (newPassword.length < 8) {
        message.textContent = 'Password baru minimal 8 karakter.';
        message.style.color = '#c62828';
        return;
    }

    if (newPassword !== confirmPassword) {
        message.textContent = 'Konfirmasi password tidak sama.';
        message.style.color = '#c62828';
        return;
    }

    button.disabled = true;
    button.textContent = 'Menyimpan...';
    message.textContent = '';

    try {
        const response = await fetch('/api/admin-auth.php', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'change_password',
                old_password: oldPassword,
                new_password: newPassword
            })
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal mengganti password.');
        }

        message.textContent = 'Password berhasil diganti!';
        message.style.color = '#16803c';
        form.reset();

    } catch (error) {
        message.textContent = error.message;
        message.style.color = '#c62828';
    } finally {
        button.disabled = false;
        button.textContent = 'Simpan Password Baru';
    }
});
</script>

</body>
</html>
```
