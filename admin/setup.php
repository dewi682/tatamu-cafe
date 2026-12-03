
<?php
// Halaman setup awal akun admin Tatamu Cafe.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Admin | Tatamu Cafe</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            background: #171717;
            font-family: Arial, sans-serif;
        }

        .card {
            width: 100%;
            max-width: 420px;
            padding: 32px;
            background: #fff;
            border-radius: 12px;
        }

        h1 {
            text-align: center;
            letter-spacing: 3px;
            margin-bottom: 5px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 12px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin: 17px 0 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 24px;
            border: none;
            border-radius: 6px;
            background: #d8ad28;
            font-weight: bold;
            cursor: pointer;
        }

        button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        #message {
            margin-top: 18px;
            font-size: 13px;
            line-height: 1.5;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .notice {
            color: #777;
            font-size: 12px;
            line-height: 1.5;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <main class="card">
        <h1>TATAMU</h1>
        <p class="subtitle">PEMBUATAN AKUN ADMIN PERTAMA</p>

        <form id="setupForm">
            <label for="username">Username Admin</label>
            <input
                id="username"
                type="text"
                value="admin"
                minlength="3"
                maxlength="30"
                autocomplete="username"
                required
            >

            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                minlength="8"
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                required
            >

            <label for="confirmPassword">Konfirmasi Password</label>
            <input
                id="confirmPassword"
                type="password"
                minlength="8"
                autocomplete="new-password"
                placeholder="Ulangi password"
                required
            >

            <label for="setupSecret">Kunci Setup</label>
            <input
                id="setupSecret"
                type="password"
                autocomplete="off"
                placeholder="Masukkan kunci setup Vercel"
                required
            >

            <button type="submit" id="submitButton">
                BUAT AKUN ADMIN
            </button>
        </form>

        <p id="message" role="status"></p>

        <p class="notice">
            Halaman ini hanya untuk pembuatan akun admin pertama.
            Jangan bagikan kunci setup kepada siapa pun.
        </p>
    </main>

    <script>
        const form = document.getElementById("setupForm");
        const button = document.getElementById("submitButton");
        const message = document.getElementById("message");

        form.addEventListener("submit", async function(event) {
            event.preventDefault();

            const username = document.getElementById("username").value.trim();
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirmPassword").value;
            const setupSecret = document.getElementById("setupSecret").value;

            if (password !== confirmPassword) {
                message.textContent = "Konfirmasi password tidak sama.";
                return;
            }

            button.disabled = true;
            message.textContent = "Sedang membuat akun admin...";

            try {
                const response = await fetch("/api/admin-auth.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        action: "setup",
                        username: username,
                        password: password,
                        setup_secret: setupSecret
                    })
                });

                const responseText = await response.text();

                let result;

                try {
                    result = JSON.parse(responseText);
                } catch {
                    console.error("Respons API:", responseText);
                    throw new Error(
                        "Server mengembalikan respons tidak valid. Periksa Vercel Runtime Logs."
                    );
                }

                if (!response.ok || !result.success) {
                    throw new Error(
                        result.message || "Gagal membuat akun admin."
                    );
                }

                form.reset();

                message.textContent =
                    "Akun admin berhasil dibuat! Silakan lanjut ke halaman login.";

            } catch (error) {
                console.error("Setup Admin:", error);
                message.textContent = error.message;

            } finally {
                button.disabled = false;
            }
        });
    </script>
</body>
</html>
