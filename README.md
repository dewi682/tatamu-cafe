# Tatamu Cafe & Gelato — Landing Page

Landing page statis (HTML, CSS, JavaScript) yang bisa di-host di Vercel. Supabase dipakai untuk menyimpan daftar menu dan pesan dari formulir kontak.

## Isi folder
- `index.html` — struktur halaman Home, About, Our Menu, Gallery, Contact
- `style.css` — tampilan responsif
- `script.js` — navigasi, filter menu, koneksi database, formulir kontak
- `config.js` — tempat mengisi URL dan anon/public key Supabase
- `supabase/schema.sql` — tabel dan kebijakan keamanan dasar

## 1. Siapkan Supabase
1. Buka project Supabase yang akan digunakan (atau buat project baru).
2. Buka **SQL Editor** lalu jalankan isi `supabase/schema.sql`.
3. Buka **Project Settings → API** (atau bagian Data API/API Keys sesuai tampilan dashboard).
4. Salin **Project URL** dan **anon/public key**.
5. Tempel keduanya ke `config.js`.
   - Jangan pernah menaruh `service_role` key di file frontend.
6. Isi tabel `menu_items` dengan menu dan harga resmi melalui Table Editor. Kategori yang diterima: `gelato`, `coffee`, `drinks`, `food`.

## 2. Tes lokal
- Buka folder dengan editor kode.
- Jalankan lewat local web server (contoh ekstensi Live Server) atau `python -m http.server 5500`.
- Buka `http://localhost:5500`.
- Tes filter menu dan formulir kontak setelah Supabase dikonfigurasi.

## 3. Deploy ke Vercel
1. Upload seluruh isi folder ini ke repository GitHub baru.
2. Login ke Vercel, pilih **Add New → Project**, lalu import repository tersebut.
3. Framework Preset: **Other**. Build Command dan Output Directory boleh dikosongkan untuk static site.
4. Klik Deploy.
5. Setelah berhasil, buka domain Vercel untuk mengecek website.

## Catatan penting sebelum publikasi
- Foto saat ini adalah foto ilustrasi dari Unsplash, bukan dokumentasi asli Tatamu. Ganti dengan foto asli yang diizinkan pemilik.
- Nama menu dan harga resmi belum tersedia di project ini. Isi melalui Supabase Table Editor; jangan publikasikan harga contoh.
- Nomor telepon, alamat, jam operasional, dan akun sosial perlu dikonfirmasi langsung dengan pemilik.
- Formulir kontak menyimpan pesan ke Supabase. Jangan membuat policy SELECT publik untuk `contact_messages`.
