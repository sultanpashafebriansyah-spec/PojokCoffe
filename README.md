# PojokCoffe (PHP + MySQL)

## Cara menjalankan (XAMPP)
1. Install XAMPP, nyalakan **Apache** dan **MySQL**.
2. Taruh folder `pojokcoffee` di `C:\xampp\htdocs\`.
3. Buka http://localhost/phpmyadmin → tab **Import** → pilih `database/pojokcoffee.sql` → Go.
4. Buka http://localhost/pojokcoffee/
5. Buka folder di VSCode (`File > Open Folder`).

## Cara mengubah
- Warna & font: `assets/css/style.css` (bagian `:root` paling atas).
- Teks hero/cerita/kontak: tabel `settings` di phpMyAdmin.
- Menu, berita, testimoni, toko: tabel `menu_items`, `news`, `testimonials`, `stores`.
- Foto menu: simpan di `assets/img/`, lalu isi kolom `image` (contoh: `aren-latte.jpg`).
- Koneksi database: `config/database.php`.

## Pesanan (masuk ke database)
- Pelanggan klik tombol **+** di menu → keranjang → isi nama & HP → **Pesan Sekarang**.
- Data tersimpan di tabel `orders` dan `order_items` (harga selalu diambil dari tabel `menu_items`).
- Lihat pesanan: http://localhost/pojokcoffee/admin/orders.php (login ada di `config/database.php`, **ganti password-nya**).
- Kalau database sudah pernah di-import sebelumnya, cukup import `database/update_orders.sql` (data menu tidak hilang).
- Foto latar hero: `assets/img/bar.jpg` (ganti file ini untuk mengubah foto).

## Foto menu
- Foto ada di `assets/img/menu/`. Kolom `image` di tabel `menu_items` berisi `menu/nama-file.jpg`.
- Kalau database sudah di-import: jalankan `database/update_menu_images.sql` di phpMyAdmin (tab SQL / Import).
- Untuk menambah foto menu lain (mis. Donat Gula): simpan file di `assets/img/menu/`, lalu isi kolom `image`.

## PojokNews
- Tabel `news`: kolom `image` (file di `assets/img/news/`) dan `url` (tautan artikel, dibuka di tab baru).
- Database lama: jalankan `database/update_news.sql` sekali saja (sudah termasuk foto Donat Gula).

## Link download aplikasi
- Tabel `settings`: `playstore_url` dan `appstore_url`. Jika kosong, tombolnya otomatis disembunyikan.
- Gambar di mockup HP: `assets/img/app.jpg`.
- Database lama: jalankan `database/update_app_links.sql`.

## Toko & telepon
- Tabel `stores`: kolom `map_url` berisi tautan Google Maps (kartu toko bisa diklik).
- Nomor telepon Customer Center: tabel `settings`, baris `whatsapp`.
- Database lama: jalankan `database/update_stores.sql` sekali saja.

## Slider hero, Our Story, pilih jumlah
- Slide hero ada di `index.php` (div `.slide`), foto di `assets/img/` (`bar.jpg`, `hero-cup.jpg`, `app.jpg`). Ganti file atau tambah div `.slide` untuk menambah slide. Jeda otomatis ganti slide: angka `6000` di `assets/js/main.js`.
- Foto Our Story: `assets/img/story.jpg`.
- Klik menu membuka pop-up pilih jumlah (maks 50 pcs); tidak perlu update database.

## Akun pelanggan (daftar & masuk)
- Pemesanan hanya bisa dilakukan setelah login. Data akun ada di tabel `users` (password disimpan ter-hash), pesanan tercatat dengan `orders.user_id`.
- **Database lama: wajib jalankan `database/update_users.sql` satu kali**, kalau tidak daftar dan pesan akan gagal.
- Endpoint: `auth.php` (register/login/logout), `order.php` (menolak jika belum login).
