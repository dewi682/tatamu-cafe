
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin | Tatamu Cafe</title>

  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <script src="../config.js"></script>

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
      gap: 15px;
      font-size: 14px;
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

    #error {
      color: #b42318;
      font-size: 13px;
      margin-bottom: 15px;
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
      <div class="admin-name" id="adminName">Memuat akun...</div>
    </header>

    <div id="error"></div>

    <section class="welcome">
      <h2>Selamat Datang di Tatamu Admin</h2>
      <p>Kelola artikel dan informasi Tatamu Cafe & Gelato dari sini.</p>
    </section>

    <section class="stats">
      <div class="stat-card">
        <p>Total Artikel</p>
        <h3 id="totalPosts">-</h3>
      </div>

      <div class="stat-card">
        <p>Dipublikasikan</p>
        <h3 id="publishedPosts">-</h3>
      </div>

      <div class="stat-card">
        <p>Draft</p>
        <h3 id="draftPosts">-</h3>
      </div>
    </section>

    <section class="section">
      <h2>Artikel Terbaru</h2>
      <div id="recentPosts">Memuat artikel...</div>
    </section>
  </main>

  <script>
    const supabaseClient = window.supabase.createClient(
      window.TATAMU_SUPABASE_URL,
      window.TATAMU_SUPABASE_ANON_KEY
    );

    async function initDashboard() {
      const { data: sessionData, error: sessionError } =
        await supabaseClient.auth.getSession();

      const user = sessionData.session?.user;

      if (sessionError || !user) {
        window.location.href = "login.php";
        return;
      }

      const { data: profile, error: profileError } =
        await supabaseClient
          .from("profiles")
          .select("role, full_name")
          .eq("id", user.id)
          .single();

      if (profileError || profile?.role !== "admin") {
        await supabaseClient.auth.signOut();
        window.location.href = "login.php";
        return;
      }

      document.getElementById("adminName").textContent =
        profile.full_name || user.email;

      await loadStatistics();
    }

    async function loadStatistics() {
      const errorBox = document.getElementById("error");

      const { count: total, error: totalError } =
        await supabaseClient
          .from("blog_posts")
          .select("*", { count: "exact", head: true });

      const { count: published, error: publishedError } =
        await supabaseClient
          .from("blog_posts")
          .select("*", { count: "exact", head: true })
          .eq("status", "published");

      const { count: drafts, error: draftsError } =
        await supabaseClient
          .from("blog_posts")
          .select("*", { count: "exact", head: true })
          .eq("status", "draft");

      if (totalError || publishedError || draftsError) {
        errorBox.textContent = "Gagal mengambil statistik artikel.";
        return;
      }

      document.getElementById("totalPosts").textContent = total ?? 0;
      document.getElementById("publishedPosts").textContent = published ?? 0;
      document.getElementById("draftPosts").textContent = drafts ?? 0;

      const { data: posts, error } = await supabaseClient
        .from("blog_posts")
        .select("title, status, created_at")
        .order("created_at", { ascending: false })
        .limit(5);

      if (error) {
        document.getElementById("recentPosts").textContent =
          "Gagal memuat artikel.";
        return;
      }

      const container = document.getElementById("recentPosts");

      if (!posts || posts.length === 0) {
        container.textContent = "Belum ada artikel.";
        return;
      }

      container.replaceChildren();

      posts.forEach(post => {
        const row = document.createElement("div");
        row.className = "post-row";

        const title = document.createElement("span");
        title.textContent = post.title;

        const status = document.createElement("span");
        status.className = "status " + post.status;
        status.textContent =
          post.status === "published" ? "Dipublikasikan" : "Draft";

        row.append(title, status);
        container.appendChild(row);
      });
    }

    document.getElementById("logoutButton").addEventListener("click", async function(e) {
      e.preventDefault();

      const { error } = await supabaseClient.auth.signOut();

      if (!error) {
        window.location.href = "login.php";
      } else {
        document.getElementById("error").textContent =
          "Logout gagal. Silakan coba lagi.";
      }
    });

    initDashboard();
  </script>

</body>
</html>
