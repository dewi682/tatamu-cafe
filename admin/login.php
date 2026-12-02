```php
<?php
session_start();

if (!empty($_SESSION['admin_logged_in'])) {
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
            background: #f3f3f3;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            background: #fff;
            padding: 35px;
            border: 1px solid #e5e5e5;
            border-radius: 12px;
        }

        h1 {
            font-size: 24px;
            color: #222;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #333;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #222;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }

        button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        #message {
            margin-top: 16px;
            font-size: 14px;
            text-align: center;
            color: #c62828;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h1>Login Admin</h1>
    <p class="subtitle">Tatamu Cafe & Gelato</p>

    <form id="loginForm">
        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            placeholder="Masukkan username"
            autocomplete="username"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Masukkan password"
            autocomplete="current-password"
            required
        >

        <button type="submit" id="loginButton">Masuk</button>
        <p id="message"></p>
    </form>
</div>

<script>
const loginForm = document.getElementById('loginForm');
const loginButton = document.getElementById('loginButton');
const message = document.getElementById('message');

loginForm.addEventListener('submit', async function(event) {
    event.preventDefault();

    loginButton.disabled = true;
    loginButton.textContent = 'Memproses...';
    message.textContent = '';

    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;

    try {
        const response = await fetch('/api/admin-auth.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                action: 'login',
                username: username,
                password: password
            })
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Username atau password salah.');
        }

        window.location.href = 'dashboard.php';

    } catch (error) {
        message.textContent = error.message || 'Terjadi kesalahan saat login.';
        loginButton.disabled = false;
        loginButton.textContent = 'Masuk';
    }
});
</script>

</body>
</html>
```
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin | Tatamu Cafe</title>

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #f4f1e9;
      font-family: Arial, sans-serif;
      padding: 20px;
    }

    .login-card {
      width: 100%;
      max-width: 400px;
      background: #fff;
      padding: 38px;
      border-radius: 14px;
      box-shadow: 0 10px 35px rgba(0,0,0,.08);
    }

    .brand {
      text-align: center;
      margin-bottom: 30px;
    }

    .brand h1 {
      font-size: 25px;
      color: #171717;
    }

    .brand p {
      color: #888;
      margin-top: 8px;
      font-size: 13px;
    }

    label {
      display: block;
      margin: 18px 0 8px;
      font-size: 13px;
      font-weight: bold;
    }

    input {
      width: 100%;
      padding: 13px;
      border: 1px solid #ddd;
      border-radius: 7px;
      outline: none;
      font-size: 14px;
    }

    input:focus {
      border-color: #d8ad28;
    }

    button {
      width: 100%;
      margin-top: 25px;
      padding: 14px;
      background: #171717;
      color: white;
      border: none;
      border-radius: 7px;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background: #d8ad28;
      color: #171717;
    }

    button:disabled {
      opacity: .6;
      cursor: not-allowed;
    }

    #message {
      margin-top: 15px;
      font-size: 13px;
      text-align: center;
      color: #c0392b;
    }

    .back {
      display: block;
      text-align: center;
      margin-top: 22px;
      color: #777;
      font-size: 13px;
      text-decoration: none;
    }
  </style>
</head>

<body>
  <div class="login-card">
    <div class="brand">
      <h1>TATAMU</h1>
      <p>Cafe & Gelato · Admin Panel</p>
    </div>

    <form id="loginForm">
      <label for="email">Email Admin</label>
      <input
        type="email"
        id="email"
        placeholder="Masukkan email"
        required
      >

      <label for="password">Password</label>
      <input
        type="password"
        id="password"
        placeholder="Masukkan password"
        required
      >

      <button type="submit" id="loginButton">
        Login
      </button>

      <p id="message"></p>
    </form>

    <a href="../index.php" class="back">
      Kembali ke Website
    </a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <script src="../config.js"></script>

  <script>
    const message = document.getElementById("message");
    const loginButton = document.getElementById("loginButton");

    if (
      !window.TATAMU_SUPABASE_URL ||
      !window.TATAMU_SUPABASE_ANON_KEY
    ) {
      message.textContent = "Konfigurasi Supabase belum tersedia.";
      loginButton.disabled = true;
    } else {
      const client = window.supabase.createClient(
        window.TATAMU_SUPABASE_URL,
        window.TATAMU_SUPABASE_ANON_KEY
      );

      document.getElementById("loginForm").addEventListener("submit", async function(e) {
        e.preventDefault();

        message.textContent = "";
        loginButton.disabled = true;
        loginButton.textContent = "Memeriksa...";

        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value;

        try {
          const { data, error } = await client.auth.signInWithPassword({
            email,
            password
          });

          if (error) throw error;

          const { data: profile, error: profileError } = await client
            .from("profiles")
            .select("role")
            .eq("id", data.user.id)
            .single();

          if (profileError || profile?.role !== "admin") {
            await client.auth.signOut();
            throw new Error("Akun ini tidak memiliki akses Admin.");
          }

          window.location.href = "dashboard.php";

        } catch (error) {
          message.textContent = error.message || "Login gagal.";
          loginButton.disabled = false;
          loginButton.textContent = "Login";
        }
      });
    }
  </script>
</body>
</html>
