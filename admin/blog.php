
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog & Artikel | Tatamu Admin</title>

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

    .topbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 15px;
      margin-bottom: 28px;
    }

    .topbar h1 { font-size: 25px; }

    .add-button {
      display: inline-block;
      background: #d8ad28;
      color: #171717;
      padding: 12px 18px;
      border-radius: 7px;
      text-decoration: none;
      font-size: 13px;
      font-weight: bold;
    }

    .panel {
      background: white;
      border: 1px solid #eee;
      border-radius: 10px;
      padding: 22px;
    }

    .toolbar {
      display: flex;
      gap: 12px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    input, select {
      padding: 11px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 13px;
    }

    input { flex: 1; min-width: 180px; }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }

    th, td {
      padding: 15px 10px;
      border-bottom: 1px solid #eee;
      font-size: 13px;
    }

    th { color: #777; font-weight: 600; }

    .status {
      display: inline-block;
      padding: 5px 9px;
      border-radius: 20px;
      font-size: 11px;
    }

    .published { background: #e4f4e7; color: #26743a; }
    .draft { background: #fff2d5; color: #946b12; }

    .action {
      border: none;
      background: none;
      cursor: pointer;
      font-size: 12px;
      margin-right: 9px;
      text-decoration: none;
    }

    .edit { color: #86650e; }
    .delete { color: #c0392b; }

    #message {
      margin-bottom: 15px;
      font-size: 13px;
      color: #555;
    }

    .table-wrap { overflow-x: auto; }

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
      .topbar { align-items: flex-start; flex-direction: column; }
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
      <a href="blog.php" class="active">Blog & Artikel</a>
      <a href="settings.php">Pengaturan Admin</a>
    </nav>

    <div class="bottom-nav">
      <a href="../index.php" target="_blank">↗ Lihat Website</a>
      <a href="#" id="logoutButton">↪ Logout</a>
    </div>
  </aside>

  <main class="main">
    <header class="topbar">
      <h1>Blog & Artikel</h1>
      <a href="editor.php" class="add-button">+ Tambah Artikel</a>
    </header>

    <section class="panel">
      <div class="toolbar">
        <input type="search" id="searchInput"
          placeholder="Cari judul artikel...">

        <select id="statusFilter">
          <option value="all">Semua Status</option>
          <option value="published">Dipublikasikan</option>
          <option value="draft">Draft</option>
        </select>
      </div>

      <p id="message">Memuat artikel...</p>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Judul Artikel</th>
              <th>Kategori</th>
              <th>Status</th>
              <th>Tanggal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="postList"></tbody>
        </table>
      </div>
    </section>
  </main>

  <script>
    const db = window.supabase.createClient(
      window.TATAMU_SUPABASE_URL,
      window.TATAMU_SUPABASE_ANON_KEY
    );

    let allPosts = [];

    async function checkAdmin() {
      const { data } = await db.auth.getSession();
      const user = data.session?.user;

      if (!user) {
        window.location.href = "login.php";
        return false;
      }

      const { data: profile, error } = await db
        .from("profiles")
        .select("role")
        .eq("id", user.id)
        .single();

      if (error || profile?.role !== "admin") {
        await db.auth.signOut();
        window.location.href = "login.php";
        return false;
      }

      return true;
    }

    async function loadPosts() {
      const message = document.getElementById("message");

      const { data, error } = await db
        .from("blog_posts")
        .select("id, title, category, status, created_at")
        .order("created_at", { ascending: false });

      if (error) {
        message.textContent = "Gagal memuat artikel.";
        return;
      }

      allPosts = data || [];
      renderPosts();
    }

    function renderPosts() {
      const list = document.getElementById("postList");
      const search = document.getElementById("searchInput")
        .value.toLowerCase();
      const status = document.getElementById("statusFilter").value;

      const filtered = allPosts.filter(post => {
        const matchTitle = post.title.toLowerCase().includes(search);
        const matchStatus = status === "all" || post.status === status;
        return matchTitle && matchStatus;
      });

      list.replaceChildren();

      document.getElementById("message").textContent =
        filtered.length + " artikel ditemukan.";

      if (!filtered.length) {
        const row = document.createElement("tr");
        const cell = document.createElement("td");
        cell.colSpan = 5;
        cell.textContent = "Belum ada artikel.";
        row.appendChild(cell);
        list.appendChild(row);
        return;
      }

      filtered.forEach(post => {
        const row = document.createElement("tr");

        const title = document.createElement("td");
        title.textContent = post.title;

        const category = document.createElement("td");
        category.textContent = post.category || "-";

        const statusCell = document.createElement("td");
        const badge = document.createElement("span");
        badge.className = "status " + post.status;
        badge.textContent = post.status === "published"
          ? "Dipublikasikan" : "Draft";
        statusCell.appendChild(badge);

        const date = document.createElement("td");
        date.textContent = new Date(post.created_at).toLocaleDateString("id-ID");

        const actions = document.createElement("td");

        const edit = document.createElement("a");
        edit.href = "editor.php?id=" + encodeURIComponent(post.id);
        edit.className = "action edit";
        edit.textContent = "Edit";

        const remove = document.createElement("button");
        remove.className = "action delete";
        remove.textContent = "Hapus";
        remove.addEventListener("click", () => deletePost(post.id));

        actions.append(edit, remove);
        row.append(title, category, statusCell, date, actions);
        list.appendChild(row);
      });
    }

    async function deletePost(id) {
      if (!confirm("Yakin ingin menghapus artikel ini?")) return;

      const { error } = await db
        .from("blog_posts")
        .delete()
        .eq("id", id);

      if (error) {
        alert("Artikel gagal dihapus.");
        return;
      }

      await loadPosts();
    }

    document.getElementById("searchInput")
      .addEventListener("input", renderPosts);

    document.getElementById("statusFilter")
      .addEventListener("change", renderPosts);

    document.getElementById("logoutButton")
      .addEventListener("click", async function(event) {
        event.preventDefault();
        await db.auth.signOut();
        window.location.href = "login.php";
      });

    (async function() {
      if (await checkAdmin()) await loadPosts();
    })();
  </script>
</body>
</html>
