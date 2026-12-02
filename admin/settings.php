
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengaturan Admin | Tatamu</title>

  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <script src="../config.js"></script>

  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      color: #222;
    }

    .sidebar {
      width: 245px;
      height: 100vh;
      position: fixed;
      background: #171717;
      color: white;
      padding: 28px 18px;
      display: flex;
      flex-direction: column;
    }

    .brand {
      font-size: 23px;
      font-weight: bold;
      letter-spacing: 2px;
      padding: 0 12px 30px;
    }

    .brand small {
      display: block;
      font-size: 11px;
      color: #aaa;
      margin-top: 6px;
      letter-spacing: 1px;
      font-weight: normal;
    }

    .nav a, .bottom-nav a {
      display: block;
      padding: 14px 12px;
      color: #ccc;
      text-decoration: none;
      border-radius: 7px;
      margin-bottom: 6px;
      font-size: 14px;
    }

    .nav a.active, .nav a:hover {
      background: #d8ad28;
      color: #171717;
    }

    .bottom-nav {
      margin-top: auto;
      border-top: 1px solid #444;
      padding-top: 15px;
    }

    .main {
      margin-left: 245px;
      padding: 35px;
    }

    h1 { font-size: 25px; margin-bottom: 25px; }

    .panel {
      background: white;
      border: 1px solid #eee;
      border-radius: 10px;
      padding: 25px;
      max-width: 750px;
      margin-bottom: 22px;
    }

    .panel h2 {
      font-size: 18px;
      margin-bottom: 20px;
    }

    .field { margin-bottom: 18px; }

    label {
      display: block;
      font-size: 13px;
      font-weight: bold;
      margin-bottom: 8px;
    }

    input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 14px;
    }

    button {
      padding: 12px 18px;
      background: #d8ad28;
      color: #171717;
      border: 0;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
    }

    button:disabled {
      opacity: .6;
      cursor: not-allowed;
    }

    .message {
      margin-top: 14px;
      font-size: 13px;
      line-height: 1.5;
    }

    .notice {
      color: #666;
      font-size: 13px;
      line-height: 1.6;
    }

    @media(max-width: 800px) {
      .sidebar { width: 190px; }
      .main { margin-left: 190px; padding: 22px; }
    }

    @media(max-width: 560px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }

      .brand { padding-bottom: 15px; }
      .nav { display: flex; flex-wrap: wrap; }
      .nav a { font-size: 12px; padding: 10px; }
      .bottom-nav { display: flex; margin-top: 10px; }
      .main { margin-left: 0; padding: 20px; }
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
      <a href="dashboard.php">Dashboard</a>
      <a href="blog.php">Blog & Artikel</a>
      <a href="settings.php" class="active">Pengaturan Admin</a>
    </nav>

    <div class="bottom-nav">
      <a href="../index.php" target="_blank">↗ Lihat Website</a>
      <a href="#" id="logoutButton">↪ Logout</a>
    </div>
  </aside>

  <main class="main">
    <h1>Pengaturan Admin</h1>

    <section class="panel">
      <h2>Profil Admin</h2>

      <div class="field">
        <label for="fullName">Nama Lengkap</label>
        <input id="fullName" type="text" placeholder="Nama lengkap">
      </div>

      <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" placeholder="Email admin">
      </div>

      <button id="saveProfile">Simpan Perubahan Profil</button>
      <p class="message" id="profileMessage" role="status"></p>
    </section>

    <section class="panel">
      <h2>Ganti Password</h2>

      <div class="field">
        <label for="password">Password Baru</label>
        <input id="password" type="password"
          placeholder="Minimal 8 karakter">
      </div>

      <div class="field">
        <label for="confirmPassword">Konfirmasi Password</label>
        <input id="confirmPassword" type="password"
          placeholder="Ulangi password baru">
      </div>

      <button id="changePassword">Ubah Password</button>
      <p class="message" id="passwordMessage" role="status"></p>
    </section>

    <section class="panel">
      <h2>Manajemen Admin</h2>
      <p class="notice">
        Fitur menambah admin, melihat daftar admin, dan menghapus akun admin
        akan dihubungkan melalui proses server yang aman pada tahap berikutnya.
        Password dan hak akses admin tidak boleh dikelola langsung dari halaman
        publik menggunakan kunci rahasia.
      </p>
    </section>
  </main>

  <script>
    const db = window.supabase.createClient(
      window.TATAMU_SUPABASE_URL,
      window.TATAMU_SUPABASE_ANON_KEY
    );

    let currentUser = null;

    async function initialize() {
      const { data, error } = await db.auth.getSession();
      const user = data.session?.user;

      if (error || !user) {
        window.location.href = "login.php";
        return;
      }

      const { data: profile, error: profileError } = await db
        .from("profiles")
        .select("full_name, role")
        .eq("id", user.id)
        .single();

      if (profileError || profile?.role !== "admin") {
        await db.auth.signOut();
        window.location.href = "login.php";
        return;
      }

      currentUser = user;
      document.getElementById("fullName").value = profile.full_name || "";
      document.getElementById("email").value = user.email || "";
    }

    document.getElementById("saveProfile").addEventListener("click", async () => {
      if (!currentUser) return;

      const name = document.getElementById("fullName").value.trim();
      const email = document.getElementById("email").value.trim();
      const output = document.getElementById("profileMessage");
      const button = document.getElementById("saveProfile");

      if (!name || !email) {
        output.textContent = "Nama dan email wajib diisi.";
        return;
      }

      button.disabled = true;
      output.textContent = "Menyimpan perubahan...";

      const { error: profileError } = await db
        .from("profiles")
        .update({ full_name: name })
        .eq("id", currentUser.id);

      if (profileError) {
        output.textContent = "Gagal menyimpan nama: " + profileError.message;
        button.disabled = false;
        return;
      }

      if (email !== currentUser.email) {
        const { error: emailError } = await db.auth.updateUser({ email });

        if (emailError) {
          output.textContent =
            "Nama tersimpan, tetapi perubahan email gagal: " + emailError.message;
          button.disabled = false;
          return;
        }

        output.textContent =
          "Nama tersimpan. Periksa email untuk konfirmasi perubahan alamat email.";
      } else {
        output.textContent = "Profil berhasil diperbarui.";
      }

      button.disabled = false;
    });

    document.getElementById("changePassword").addEventListener("click", async () => {
      const password = document.getElementById("password").value;
      const confirm = document.getElementById("confirmPassword").value;
      const output = document.getElementById("passwordMessage");
      const button = document.getElementById("changePassword");

      if (password.length < 8) {
        output.textContent = "Password minimal 8 karakter.";
        return;
      }

      if (password !== confirm) {
        output.textContent = "Konfirmasi password tidak sama.";
        return;
      }

      button.disabled = true;
      output.textContent = "Mengubah password...";

      const { error } = await db.auth.updateUser({ password });

      if (error) {
        output.textContent = "Gagal mengubah password: " + error.message;
      } else {
        output.textContent = "Password berhasil diperbarui.";
        document.getElementById("password").value = "";
        document.getElementById("confirmPassword").value = "";
      }

      button.disabled = false;
    });

    document.getElementById("logoutButton").addEventListener("click", async event => {
      event.preventDefault();
      await db.auth.signOut();
      window.location.href = "login.php";
    });

    initialize();
  </script>
</body>
</html>
