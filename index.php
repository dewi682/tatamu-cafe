
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f5efe5">
  <meta name="description" content="Tatamu Cafe & Gelato — tempat menikmati kopi, gelato, makanan, dan waktu berkualitas di Purworejo.">
  <title>Tatamu Cafe & Gelato | A Little Taste of Happiness</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="style.css">

  <style>
    /* LOGO HEADER */
    .site-header .brand {
      display: flex;
      align-items: center;
    }

    .site-header .brand img {
      display: block;
      width: 130px;
      height: 60px;
      object-fit: contain;
      object-position: left center;
    }

    /* LOGO FOOTER */
    .footer-brand img {
      display: block;
      width: 200px;
      max-width: 100%;
      height: auto;
      object-fit: contain;
    }

    /* BLOG */
    .blog-section {
      background: #faf7f1;
    }

    .blog-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 28px;
      margin-top: 40px;
    }

    .blog-card {
      background: #fff;
      overflow: hidden;
      border-radius: 4px;
    }

    .blog-image {
      width: 100%;
      height: 230px;
      object-fit: cover;
      display: block;
    }

    .blog-card-info {
      padding: 24px;
    }

    .blog-date {
      color: #987e60;
      font-size: 12px;
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .blog-card-info h3 {
      font-family: 'Playfair Display', serif;
      font-size: 23px;
      margin: 12px 0;
      color: #30291f;
    }

    .blog-excerpt,
    .blog-full-content {
      color: #756d63;
      font-size: 14px;
      line-height: 1.8;
    }

    .blog-details {
      margin-top: 18px;
    }

    .blog-details summary {
      color: #8a6b49;
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
    }

    .blog-full-content {
      white-space: pre-line;
      margin-top: 14px;
    }

    .blog-status {
      color: #756d63;
      font-size: 14px;
      grid-column: 1 / -1;
    }

    @media (max-width: 768px) {
      .blog-grid {
        grid-template-columns: 1fr;
      }

      .site-header .brand img {
        width: 100px;
        height: 50px;
      }

      .footer-brand img {
        width: 160px;
      }
    }
  </style>
</head>

<body>

  <!-- HEADER -->
  <header class="site-header">

    <a class="brand" href="#home" aria-label="Tatamu home">
      <img src="tatamu-logo.png" alt="Tatamu Cafe & Gelato">
    </a>

    <button class="menu-toggle" id="menuToggle" aria-label="Buka navigasi" aria-expanded="false">
      ☰
    </button>

    <nav class="nav" id="nav">
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#menu">Our Menu</a>
      <a href="#gallery">Gallery</a>
      <a href="#blog">Blog</a>
      <a href="#contact">Contact</a>
    </nav>

    <a class="header-cta" href="#menu">
      Discover Menu <span>↗</span>
    </a>

  </header>

  <main>

    <!-- HOME -->
    <section class="hero" id="home">

      <div class="hero-copy">
        <p class="eyebrow"><span></span> A PLACE TO SLOW DOWN</p>

        <h1>A little taste<br>of <em>happiness.</em></h1>

        <p class="hero-description">
          Good coffee, delightful gelato, and lovely moments.
          Temukan tempat nyaman untuk bertemu, menikmati,
          dan beristirahat sejenak.
        </p>

        <div class="hero-actions">
          <a class="button button-dark" href="#menu">
            Explore Our Menu <span>↗</span>
          </a>

          <a class="text-link" href="#about">
            Get to know us <span>→</span>
          </a>
        </div>

        <div class="hero-note">
          <span class="note-icon">✳</span>
          <span>COFFEE · GELATO · GOOD MOMENTS</span>
        </div>
      </div>

      <div class="hero-visual">

        <img
          src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=1100&q=85"
          alt="Aneka es krim dan gelato"
        >

        <div class="floating-card">
          <span class="sparkle">✳</span>
          <div>
            <strong>Made for your</strong><br>
            <em>happy moments</em>
          </div>
        </div>

        <div class="vertical-label">
          TATAMU CAFE & GELATO · PURWOREJO
        </div>

      </div>
    </section>

    <!-- INTRO -->
    <section class="intro-strip">
      <span>COME AS YOU ARE</span>
      <span class="strip-flower">✳</span>
      <span>STAY FOR THE GOODNESS</span>
      <span class="strip-flower">✳</span>
      <span>MAKE IT A MOMENT</span>
    </section>

    <!-- ABOUT -->
    <section class="about section" id="about">

      <div class="section-kicker">01 — OUR STORY</div>

      <div class="about-grid">

        <div class="about-images">
          <img
            class="about-main"
            src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=85"
            alt="Suasana cafe yang nyaman"
          >

          <img
            class="about-small"
            src="https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=600&q=85"
            alt="Secangkir kopi"
          >

          <span class="round-stamp">
            A GOOD<br>PLACE TO<br>GATHER ✳
          </span>
        </div>

        <div class="about-copy">
          <p class="eyebrow">MORE THAN JUST A CAFE</p>

          <h2>Every visit,<br>a <em>little escape.</em></h2>

          <p>
            Tatamu adalah tempat untuk menikmati hal-hal sederhana:
            secangkir kopi, gelato favorit, makanan lezat,
            dan waktu bersama orang-orang tersayang.
          </p>

          <p>
            Datang untuk bertemu teman, menyelesaikan pekerjaan,
            atau sekadar menikmati waktu untuk diri sendiri.
            Make yourself at home.
          </p>

          <a class="text-link" href="#contact">
            Find your way to Tatamu <span>→</span>
          </a>
        </div>

      </div>
    </section>

    <!-- MENU -->
    <section class="menu-section section" id="menu">

      <div class="section-kicker">02 — SOMETHING DELICIOUS</div>

      <div class="section-heading">
        <div>
          <p class="eyebrow">MADE TO BE ENJOYED</p>
          <h2>Our <em>menu.</em></h2>
        </div>

        <p>
          Temukan teman terbaik untuk setiap momenmu.<br>
          Menu lengkap dapat diperbarui melalui database.
        </p>
      </div>

      <div class="menu-filters" id="menuFilters">
        <button class="filter active" data-category="all">All</button>
        <button class="filter" data-category="gelato">Gelato</button>
        <button class="filter" data-category="coffee">Coffee</button>
        <button class="filter" data-category="drinks">Drinks</button>
        <button class="filter" data-category="food">Food & Treats</button>
      </div>

      <div class="menu-grid" id="menuGrid">

        <article class="menu-card">
          <div class="menu-card-image">
            <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=700&q=80" alt="Gelato">
          </div>
          <div class="menu-card-info">
            <div>
              <span class="menu-category">GELATO</span>
              <h3>Gelato Selection</h3>
            </div>
            <span class="menu-price">Ask us</span>
          </div>
        </article>

        <article class="menu-card">
          <div class="menu-card-image">
            <img src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=700&q=80" alt="Coffee">
          </div>
          <div class="menu-card-info">
            <div>
              <span class="menu-category">COFFEE</span>
              <h3>Coffee Favourites</h3>
            </div>
            <span class="menu-price">Ask us</span>
          </div>
        </article>

        <article class="menu-card">
          <div class="menu-card-image">
            <img src="https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=700&q=80" alt="Minuman segar">
          </div>
          <div class="menu-card-info">
            <div>
              <span class="menu-category">DRINKS</span>
              <h3>Refreshing Drinks</h3>
            </div>
            <span class="menu-price">Ask us</span>
          </div>
        </article>

        <article class="menu-card">
          <div class="menu-card-image">
            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=700&q=80" alt="Makanan">
          </div>
          <div class="menu-card-info">
            <div>
              <span class="menu-category">FOOD & TREATS</span>
              <h3>Comfort Food</h3>
            </div>
            <span class="menu-price">Ask us</span>
          </div>
        </article>

      </div>

      <p class="menu-status" id="menuStatus">
        Menampilkan kategori pilihan. Hubungkan Supabase untuk menampilkan daftar menu dan harga resmi.
      </p>

    </section>

    <!-- QUOTE -->
    <section class="quote-band">
      <span class="quote-mark">“</span>
      <p>
        Good things happen<br>
        over good <em>food & coffee.</em>
      </p>
      <span class="quote-sub">YOUR TABLE IS WAITING</span>
    </section>

    <!-- GALLERY -->
    <section class="gallery section" id="gallery">

      <div class="section-kicker">03 — LITTLE MOMENTS</div>

      <div class="section-heading">
        <div>
          <p class="eyebrow">A GLIMPSE OF TATAMU</p>
          <h2>Our <em>gallery.</em></h2>
        </div>

        <p>
          Potongan suasana, sajian, dan momen<br>
          yang ingin kamu ulangi lagi.
        </p>
      </div>

      <div class="gallery-grid">

        <img
          class="gallery-tall"
          src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=900&q=85"
          alt="Interior cafe"
        >

        <img
          src="https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=700&q=85"
          alt="Coffee"
        >

        <img
          src="https://images.unsplash.com/photo-1560008581-09826d1de69e?auto=format&fit=crop&w=700&q=85"
          alt="Dessert"
        >

        <img
          src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=700&q=85"
          alt="Coffee on table"
        >

        <img
          src="https://images.unsplash.com/photo-1560008581-09826d1de69e?auto=format&fit=crop&w=700&q=85"
          alt="Sweet treat"
        >

      </div>

      <p class="image-note">
        Foto pada versi awal ini merupakan foto ilustrasi.
        Ganti dengan foto asli Tatamu sebelum website dipublikasikan.
      </p>

    </section>

    <!-- BLOG -->
    <section class="blog-section section" id="blog">

      <div class="section-kicker">04 — STORIES & UPDATES</div>

      <div class="section-heading">
        <div>
          <p class="eyebrow">FROM TATAMU</p>
          <h2>Our <em>journal.</em></h2>
        </div>

        <p>
          Cerita, informasi, dan kabar terbaru<br>
          dari Tatamu Cafe & Gelato.
        </p>
      </div>

      <div class="blog-grid" id="blogGrid">
        <p class="blog-status">Memuat artikel...</p>
      </div>

    </section>

    <!-- CONTACT -->
    <section class="contact-section section" id="contact">

      <div class="section-kicker">05 — COME SAY HELLO</div>

      <div class="contact-grid">

        <div>
          <p class="eyebrow">WE'D LOVE TO SEE YOU</p>

          <h2>Meet you at<br><em>Tatamu.</em></h2>

          <p class="contact-lead">
            Mampir, nikmati menu favoritmu,
            dan ciptakan momen menyenangkan bersama kami.
          </p>

          <div class="contact-details">

            <div>
              <span>FIND US</span>
              <p>
                Jl. Kemuning, Kepatihan,<br>
                Purworejo, Jawa Tengah 54151
              </p>
            </div>

            <div>
              <span>OPEN DAILY</span>
              <p>10.00 – 23.00 WIB</p>
            </div>

            <div>
              <span>CALL / WHATSAPP</span>
              <p>0821-3750-5030</p>
            </div>

          </div>

          <div class="contact-actions">
            <a
              class="button button-dark"
              target="_blank"
              rel="noreferrer"
              href="https://maps.app.goo.gl/Vu6qVxcz3rU4at5N7"
            >
              Get Directions ↗
            </a>

            <a
              class="button button-outline"
              target="_blank"
              rel="noreferrer"
              href="https://wa.me/6282137505030"
            >
              Chat on WhatsApp ↗
            </a>
          </div>

        </div>

        <div class="contact-card">

          <div class="contact-card-top">
            <span>LEAVE US A MESSAGE</span>
            <span>✳</span>
          </div>

          <h3>Say hello.</h3>

          <form id="contactForm">

            <label for="name">Your name</label>
            <input id="name" name="name" required placeholder="Nama kamu">

            <label for="email">Email address</label>
            <input id="email" name="email" type="email" placeholder="nama@email.com">

            <label for="message">Your message</label>
            <textarea id="message" name="message" required rows="4" placeholder="Tulis pesanmu di sini..."></textarea>

            <button class="button button-dark submit-button" type="submit">
              Send Message <span>↗</span>
            </button>

            <p class="form-status" id="formStatus" aria-live="polite">
              Pesan akan disimpan ke Supabase setelah konfigurasi selesai.
            </p>

          </form>
        </div>

      </div>
    </section>

  </main>

  <!-- FOOTER -->
  <footer class="footer">

    <a class="brand footer-brand" href="#home">
      <img src="tatamu-logo.png" alt="Tatamu Cafe & Gelato">
    </a>

    <p>A little taste of happiness.</p>

    <div>
      <a href="#home">Home</a>
      <a href="#about">About</a>
      <a href="#menu">Our Menu</a>
      <a href="#gallery">Gallery</a>
      <a href="#blog">Blog</a>
      <a href="#contact">Contact</a>
    </div>

    <small>
      © <span id="year"></span> Tatamu Cafe & Gelato. Made with care.
    </small>

  </footer>

  <!-- SCRIPT -->
  <script src="script.js"></script>

  <script>
    async function loadBlogPosts() {
      const blogGrid = document.getElementById('blogGrid');

      try {
        const response = await fetch('/api/blog.php');
        const result = await response.json();

        if (!response.ok || !result.success) {
          throw new Error('Gagal memuat artikel.');
        }

        const posts = result.data || [];

        if (posts.length === 0) {
          blogGrid.innerHTML =
            '<p class="blog-status">Belum ada artikel yang dipublikasikan.</p>';
          return;
        }

        blogGrid.innerHTML = '';

        posts.forEach(post => {
          const card = document.createElement('article');
          card.className = 'blog-card';

          if (post.image_url) {
            const image = document.createElement('img');
            image.className = 'blog-image';
            image.src = post.image_url;
            image.alt = post.title || 'Foto artikel';
            image.loading = 'lazy';
            card.appendChild(image);
          }

          const info = document.createElement('div');
          info.className = 'blog-card-info';

          const date = document.createElement('span');
          date.className = 'blog-date';

          date.textContent = post.created_at
            ? new Date(post.created_at).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
              })
            : '';

          const title = document.createElement('h3');
          title.textContent = post.title || 'Tanpa judul';

          const content = document.createElement('p');
          content.className = 'blog-excerpt';

          const fullContent = post.content || '';

          content.textContent = fullContent.length > 160
            ? fullContent.substring(0, 160) + '...'
            : fullContent;

          const details = document.createElement('details');
          details.className = 'blog-details';

          const summary = document.createElement('summary');
          summary.textContent = 'Read More →';

          const fullText = document.createElement('p');
          fullText.className = 'blog-full-content';
          fullText.textContent = fullContent;

          details.append(summary, fullText);
          info.append(date, title, content, details);

          card.appendChild(info);
          blogGrid.appendChild(card);
        });

      } catch (error) {
        blogGrid.innerHTML =
          '<p class="blog-status">Artikel belum dapat dimuat. Silakan coba lagi nanti.</p>';

        console.error('Blog error:', error);
      }
    }

    loadBlogPosts();
  </script>

</body>
</html>
