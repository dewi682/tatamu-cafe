
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editor Artikel | Tatamu Admin</title>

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
      margin-bottom: 25px;
      gap: 15px;
    }

    .topbar h1 { font-size: 25px; }

    .back {
      color: #555;
      text-decoration: none;
      font-size: 13px;
    }

    .panel {
      background: white;
      border: 1px solid #eee;
      border-radius: 10px;
      padding: 25px;
      max-width: 900px;
    }

    .field { margin-bottom: 20px; }

    label {
      display: block;
      font-size: 13px;
      font-weight: bold;
      margin-bottom: 8px;
    }

    input, textarea, select {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font: inherit;
      font-size: 14px;
    }

    textarea {
      min-height: 260px;
      resize: vertical;
      line-height: 1.6;
    }

    .help {
      display: block;
      margin-top: 6px;
      color: #888;
      font-size: 11px;
    }

    .actions {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-top: 25px;
    }

    button {
      padding: 13px 20px;
      border: 0;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
    }

    #saveDraft {
      background: #eee;
      color: #222;
    }

    #publish {
      background: #d8ad28;
      color: #171717;
    }

    button:disabled {
      opacity: .6;
      cursor: not-allowed;
    }

    #message {
      font-size: 13px;
      margin-top: 15px;
      line-height: 1.5;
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
      <h1 id="pageTitle">Tambah Artikel</h1>
      <a href="blog.php" class="back">← Kembali ke Blog</a>
    </header>

    <section class="panel">
      <form id="articleForm">
        <div class="field">
          <label for="title">Judul Artikel</label>
          <input id="title" type="text" maxlength="200"
            placeholder="Masukkan judul artikel" required>
        </div>

        <div class="field">
          <label for="slug">Slug URL</label>
          <input id="slug" type="text" maxlength="220"
            placeholder="judul-artikel">
          <small class="help">Dibuat otomatis dari judul. Bisa diubah.</small>
        </div>

        <div class="field">
          <label for="category">Kategori</label>
          <input id="category" type="text" maxlength="100"
            placeholder="Contoh: Coffee, Tips, Berita">
        </div>

        <div class="field">
          <label for="excerpt">Ringkasan Artikel</label>
          <textarea id="excerpt" maxlength="500"
            style="min-height:100px"
            placeholder="Tuliskan ringkasan singkat artikel"></textarea>
        </div>

        <div class="field">
          <label for="image">URL Gambar Artikel</label>
          <input id="image" type="url"
            placeholder="https://contoh.com/gambar.jpg">
          <small class="help">Masukkan alamat gambar yang dapat diakses publik.</small>
        </div>

        <div class="field">
          <label for="content">Isi Artikel</label>
          <textarea id="content"
            placeholder="Tuliskan isi artikel di sini..." required></textarea>
        </div>

        <div class="actions">
          <button type="button" id="saveDraft">Simpan Draft</button>
          <button type="button" id="publish">Publikasikan</button>
        </div>

        <p id="message" role="status"></p>
      </form>
    </section>
  </main>

  <script>
    const db = window.supabase.createClient(
      window.TATAMU_SUPABASE_URL,
      window.TATAMU_SUPABASE_ANON_KEY
    );

    const params = new URLSearchParams(window.location.search);
    const postId = params.get("id");
    let currentUser = null;
    let isEditing = false;

    const fields = {
      title: document.getElementById("title"),
      slug: document.getElementById("slug"),
      category: document.getElementById("category"),
      excerpt: document.getElementById("excerpt"),
      image: document.getElementById("image"),
      content: document.getElementById("content")
    };

    const message = document.getElementById("message");
    const draftButton = document.getElementById("saveDraft");
    const publishButton = document.getElementById("publish");

    function makeSlug(value) {
      return value
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .replace(/[^a-z0-9]+/g, "-")
        .replace(/^-+|-+$/g, "");
    }

    fields.title.addEventListener("input", () => {
      if (!isEditing || !fields.slug.dataset.changed) {
        fields.slug.value = makeSlug(fields.title.value);
      }
    });

    fields.slug.addEventListener("input", () => {
      fields.slug.dataset.changed = "true";
      fields.slug.value = makeSlug(fields.slug.value);
    });

    async function checkAdmin() {
      const { data, error } = await db.auth.getSession();
      const user = data.session?.user;

      if (error || !user) {
        window.location.href = "login.php";
        return false;
      }

      const { data: profile, error: profileError } = await db
        .from("profiles")
        .select("role")
        .eq("id", user.id)
        .single();

      if (profileError || profile?.role !== "admin") {
        await db.auth.signOut();
        window.location.href = "login.php";
        return false;
      }

      currentUser = user;
      return true;
    }

    async function loadArticle() {
      if (!postId) return;

      const { data, error } = await db
        .from("blog_posts")
        .select("*")
        .eq("id", postId)
        .single();

      if (error || !data) {
        message.textContent = "Artikel tidak ditemukan atau tidak bisa diakses.";
        draftButton.disabled = true;
        publishButton.disabled = true;
        return;
      }

      isEditing = true;
      document.getElementById("pageTitle").textContent = "Edit Artikel";

      fields.title.value = data.title || "";
      fields.slug.value = data.slug || "";
      fields.slug.dataset.changed = "true";
      fields.category.value = data.category || "";
      fields.excerpt.value = data.excerpt || "";
      fields.image.value = data.image_url || "";
      fields.content.value = data.content || "";
    }

    async function saveArticle(status) {
      const title = fields.title.value.trim();
      const content = fields.content.value.trim();
      const slug = makeSlug(fields.slug.value || title);
      const imageUrl = fields.image.value.trim();

      if (!title || !content || !slug) {
        message.textContent = "Judul, slug, dan isi artikel wajib diisi.";
        return;
      }

      if (imageUrl) {
        try {
          const parsedUrl = new URL(imageUrl);
          if (!["http:", "https:"].includes(parsedUrl.protocol)) {
            throw new Error();
          }
        } catch {
          message.textContent = "URL gambar tidak valid.";
          return;
        }
      }

      draftButton.disabled = true;
      publishButton.disabled = true;
      message.textContent = "Menyimpan artikel...";

      const payload = {
        title,
        slug,
        category: fields.category.value.trim() || null,
        excerpt: fields.excerpt.value.trim() || null,
        image_url: imageUrl || null,
        content,
        status,
        published_at: status === "published"
          ? new Date().toISOString()
          : null,
        updated_at: new Date().toISOString()
      };

      let result;

      if (postId) {
        result = await db
          .from("blog_posts")
          .update(payload)
          .eq("id", postId);
      } else {
        result = await db
          .from("blog_posts")
          .insert(payload);
      }

      if (result.error) {
        message.textContent =
          result.error.code === "23505"
            ? "Slug sudah digunakan. Silakan ubah slug."
            : "Gagal menyimpan artikel: " + result.error.message;

        draftButton.disabled = false;
        publishButton.disabled = false;
        return;
      }

      message.textContent = status === "published"
        ? "Artikel berhasil dipublikasikan."
        : "Draft berhasil disimpan.";

      setTimeout(() => {
        window.location.href = "blog.php";
      }, 1000);
    }

    draftButton.addEventListener("click", () => saveArticle("draft"));
    publishButton.addEventListener("click", () => saveArticle("published"));

    document.getElementById("logoutButton").addEventListener("click", async event => {
      event.preventDefault();
      await db.auth.signOut();
      window.location.href = "login.php";
    });

    (async () => {
      if (await checkAdmin()) {
        await loadArticle();
      }
    })();
  </script>
</body>
</html>
