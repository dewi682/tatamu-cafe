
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
