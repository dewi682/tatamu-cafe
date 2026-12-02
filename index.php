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
