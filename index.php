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
</head>
<body>
  <header class="site-header">
    <a class="brand" href="#home" aria-label="Tatamu home">tatamu<span>.</span><small>CAFE & GELATO</small></a>
    <button class="menu-toggle" id="menuToggle" aria-label="Buka navigasi" aria-expanded="false">☰</button>
    <nav class="nav" id="nav">
      <a href="#home">Home</a><a href="#about">About</a><a href="#menu">Our Menu</a><a href="#gallery">Gallery</a><a href="#contact">Contact</a>
    </nav>
    <a class="header-cta" href="#menu">Discover Menu <span>↗</span></a>
  </header>

  <main>
    <section class="hero" id="home">
      <div class="hero-copy">
        <p class="eyebrow"><span></span> A PLACE TO SLOW DOWN</p>
        <h1>A little taste<br>of <em>happiness.</em></h1>
        <p class="hero-description">Good coffee, delightful gelato, and lovely moments. Temukan tempat nyaman untuk bertemu, menikmati, dan beristirahat sejenak.</p>
        <div class="hero-actions">
          <a class="button button-dark" href="#menu">Explore Our Menu <span>↗</span></a>
          <a class="text-link" href="#about">Get to know us <span>→</span></a>
        </div>
        <div class="hero-note"><span class="note-icon">✳</span><span>COFFEE · GELATO · GOOD MOMENTS</span></div>
      </div>
      <div class="hero-visual">
        <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=1100&q=85" alt="Aneka es krim dan gelato">
        <div class="floating-card"><span class="sparkle">✳</span><div><strong>Made for your</strong><br><em>happy moments</em></div></div>
        <div class="vertical-label">TATAMU CAFE & GELATO · PURWOREJO</div>
      </div>
    </section>

    <section class="intro-strip">
      <span>COME AS YOU ARE</span><span class="strip-flower">✳</span><span>STAY FOR THE GOODNESS</span><span class="strip-flower">✳</span><span>MAKE IT A MOMENT</span>
    </section>

    <section class="about section" id="about">
      <div class="section-kicker">01 — OUR STORY</div>
      <div class="about-grid">
        <div class="about-images">
          <img class="about-main" src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&w=900&q=85" alt="Suasana cafe yang nyaman">
          <img class="about-small" src="https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=600&q=85" alt="Secangkir kopi">
          <span class="round-stamp">A GOOD<br>PLACE TO<br>GATHER ✳</span>
        </div>
        <div class="about-copy">
          <p class="eyebrow">MORE THAN JUST A CAFE</p>
          <h2>Every visit,<br>a <em>little escape.</em></h2>
          <p>Tatamu adalah tempat untuk menikmati hal-hal sederhana: secangkir kopi, gelato favorit, makanan lezat, dan waktu bersama orang-orang tersayang.</p>
          <p>Datang untuk bertemu teman, menyelesaikan pekerjaan, atau sekadar menikmati waktu untuk diri sendiri. Make yourself at home.</p>
          <a class="text-link" href="#contact">Find your way to Tatamu <span>→</span></a>
        </div>
      </div>
    </section>

    <section class="menu-section section" id="menu">
      <div class="section-kicker">02 — SOMETHING DELICIOUS</div>
      <div class="section-heading">
        <div><p class="eyebrow">MADE TO BE ENJOYED</p><h2>Our <em>menu.</em></h2></div>
        <p>Temukan teman terbaik untuk setiap momenmu.<br>Menu lengkap dapat diperbarui melalui database.</p>
      </div>
      <div class="menu-filters" id="menuFilters">
        <button class="filter active" data-category="all">All</button>
        <button class="filter" data-category="gelato">Gelato</button>
        <button class="filter" data-category="coffee">Coffee</button>
        <button class="filter" data-category="drinks">Drinks</button>
        <button class="filter" data-category="food">Food & Treats</button>
      </div>
      <div class="menu-grid" id="menuGrid">
        <article class="menu-card"><div class="menu-card-image"><img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=700&q=80" alt="Gelato"></div><div class="menu-card-info"><div><span class="menu-category">GELATO</span><h3>Gelato Selection</h3></div><span class="menu-price">Ask us</span></div></article>
        <article class="menu-card"><div class="menu-card-image"><img src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=700&q=80" alt="Coffee"></div><div class="menu-card-info"><div><span class="menu-category">COFFEE</span><h3>Coffee Favourites</h3></div><span class="menu-price">Ask us</span></div></article>
        <article class="menu-card"><div class="menu-card-image"><img src="https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=700&q=80" alt="Minuman segar"></div><div class="menu-card-info"><div><span class="menu-category">DRINKS</span><h3>Refreshing Drinks</h3></div><span class="menu-price">Ask us</span></div></article>
        <article class="menu-card"><div class="menu-card-image"><img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=700&q=80" alt="Makanan"></div><div class="menu-card-info"><div><span class="menu-category">FOOD & TREATS</span><h3>Comfort Food</h3></div><span class="menu-price">Ask us</span></div></article>
      </div>
      <p class="menu-status" id="menuStatus">Menampilkan kategori pilihan. Hubungkan Supabase untuk menampilkan daftar menu dan harga resmi.</p>
    </section>

    <section class="quote-band">
      <span class="quote-mark">“</span>
      <p>Good things happen<br>over good <em>food & coffee.</em></p>
      <span class="quote-sub">YOUR TABLE IS WAITING</span>
    </section>

    <section class="gallery section" id="gallery">
      <div class="section-kicker">03 — LITTLE MOMENTS</div>
      <div class="section-heading"><div><p class="eyebrow">A GLIMPSE OF TATAMU</p><h2>Our <em>gallery.</em></h2></div><p>Potongan suasana, sajian, dan momen<br>yang ingin kamu ulangi lagi.</p></div>
      <div class="gallery-grid">
        <img class="gallery-tall" src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=900&q=85" alt="Interior cafe">
        <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=700&q=85" alt="Coffee">
        <img src="https://images.unsplash.com/photo-1560008581-09826d1de69e?auto=format&fit=crop&w=700&q=85" alt="Dessert">
        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=700&q=85" alt="Coffee on table">
        <img src="https://images.unsplash.com/photo-1551024506-0 ఎలా?auto=format&fit=crop&w=700&q=85" alt="Sweet treat">
      </div>
      <p class="image-note">Foto pada versi awal ini merupakan foto ilustrasi. Ganti dengan foto asli Tatamu sebelum website dipublikasikan.</p>
    </section>

    <section class="contact-section section" id="contact">
      <div class="section-kicker">04 — COME SAY HELLO</div>
      <div class="contact-grid">
        <div><p class="eyebrow">WE'D LOVE TO SEE YOU</p><h2>Meet you at<br><em>Tatamu.</em></h2><p class="contact-lead">Mampir, nikmati menu favoritmu, dan ciptakan momen menyenangkan bersama kami.</p>
          <div class="contact-details">
            <div><span>FIND US</span><p>Jl. Kemuning, Kepatihan,<br>Purworejo, Jawa Tengah 54151</p></div>
            <div><span>OPEN DAILY</span><p>10.00 – 23.00 WIB</p></div>
            <div><span>CALL / WHATSAPP</span><p>0821-3750-5030</p></div>
          </div>
          <div class="contact-actions"><a class="button button-dark" target="_blank" rel="noreferrer" href="https://maps.app.goo.gl/Vu6qVxcz3rU4at5N7">Get Directions ↗</a><a class="button button-outline" target="_blank" rel="noreferrer" href="https://wa.me/6282137505030">Chat on WhatsApp ↗</a></div>
        </div>
        <div class="contact-card">
          <div class="contact-card-top"><span>LEAVE US A MESSAGE</span><span>✳</span></div>
          <h3>Say hello.</h3>
          <form id="contactForm">
            <label for="name">Your name</label><input id="name" name="name" required placeholder="Nama kamu">
            <label for="email">Email address</label><input id="email" name="email" type="email" placeholder="nama@email.com">
            <label for="message">Your message</label><textarea id="message" name="message" required rows="4" placeholder="Tulis pesanmu di sini..."></textarea>
            <button class="button button-dark submit-button" type="submit">Send Message <span>↗</span></button>
            <p class="form-status" id="formStatus" aria-live="polite">Pesan akan disimpan ke Supabase setelah konfigurasi selesai.</p>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <a class="brand footer-brand" href="#home">tatamu<span>.</span><small>CAFE & GELATO</small></a>
    <p>A little taste of happiness.</p>
    <div><a href="#home">Home</a><a href="#about">About</a><a href="#menu">Our Menu</a><a href="#gallery">Gallery</a><a href="#contact">Contact</a></div>
    <small>© <span id="year"></span> Tatamu Cafe & Gelato. Made with care.</small>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <script src="config.js"></script>
  <script src="script.js"></script>
</body>
</html>