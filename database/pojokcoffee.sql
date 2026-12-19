CREATE DATABASE IF NOT EXISTS pojokcoffee CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pojokcoffee;
DROP TABLE IF EXISTS order_items, orders, users, settings, menu_items, news, testimonials, stores;
CREATE TABLE settings (k VARCHAR(50) PRIMARY KEY, v TEXT NOT NULL);
CREATE TABLE menu_items (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), category ENUM('Kopi','Non-Kopi','Makanan') NOT NULL, description VARCHAR(255), price INT NOT NULL, emoji VARCHAR(10) DEFAULT '☕', image VARCHAR(255) NULL, is_active TINYINT(1) DEFAULT 1);
CREATE TABLE news (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(200), excerpt VARCHAR(255), emoji VARCHAR(10) DEFAULT '📰', published_at DATE);
CREATE TABLE testimonials (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80), role VARCHAR(80), message TEXT);
CREATE TABLE stores (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), address VARCHAR(255), hours VARCHAR(60));

INSERT INTO settings VALUES
('tagline','Grind The Essentials'),
('subtitle','Dibuat dari biji kopi Indonesia pilihan untuk pengalaman minum kopi terbaik setiap hari.'),
('story_title','Our Story'),
('story_text','Didirikan di sudut kota kecil, PojokCoffe bercita-cita menyajikan kopi terbaik untuk semua orang. Biji kopi diambil langsung dari petani pilihan, dipanggang sempurna, dan diseduh barista kami dengan satu tujuan: menyajikan satu cangkir kebahagiaan hanya untuk kamu.'),
('whatsapp','0831-1372-8165'),
('address','Jl. Raya Ketanggungan No. 1, Brebes, Jawa Tengah'),
('instagram','@pojokcoffe');

INSERT INTO menu_items (name,category,description,price,emoji) VALUES
('Aren Latte','Kopi','Espresso, susu segar dan gula aren asli.',22000,'🥤'),
('Americano','Kopi','Espresso dengan air, bersih dan tegas.',18000,'☕'),
('Cappuccino','Kopi','Espresso, susu steam dan foam tebal.',24000,'☕'),
('Caramel Macchiato','Kopi','Latte lembut dengan saus karamel.',27000,'🍮'),
('Matcha Strawberry','Non-Kopi','Matcha creamy dengan strawberry segar.',28000,'🍓'),
('Chocolate Hazelnut','Non-Kopi','Cokelat pekat dengan sirup hazelnut.',25000,'🍫'),
('Lemon Tea','Non-Kopi','Teh segar dengan perasan lemon.',16000,'🍋'),
('Croissant Butter','Makanan','Renyah di luar, lembut di dalam.',20000,'🥐'),
('Donat Gula','Makanan','Donat empuk dengan taburan gula halus.',12000,'🍩'),
('Roti Bakar Cokelat','Makanan','Roti tebal dengan cokelat leleh.',18000,'🍞');

INSERT INTO news (title,excerpt,emoji,published_at) VALUES
('PojokCoffe Hadirkan Menu Baru Musim Hujan','Tiga minuman hangat baru siap menemani harimu.','🌧️','2026-12-15'),
('Kopi Lokal, Petani Lokal','Kami bermitra dengan petani kopi Jawa Tengah.','🌱','2026-12-10'),
('Gelas Daur Ulang untuk Dekorasi Store','Komitmen kami mengurangi sampah sekali pakai.','♻️','2026-12-05');

INSERT INTO testimonials (name,role,message) VALUES
('Rani Putri','Mahasiswa','Tempatnya nyaman, kopinya enak, dan harganya bersahabat. Jadi tempat langganan ngerjain tugas!'),
('Budi Santoso','Freelancer','Aren Latte-nya juara. Pesanan cepat dan baristanya ramah banget.'),
('Dewi Lestari','Karyawan','Cocok buat ngopi sepulang kerja. Menu makanannya juga lengkap.');

INSERT INTO stores (name,address,hours) VALUES
('PojokCoffe Ketanggungan','Jl. Raya Ketanggungan No. 1, Brebes','08.00 - 22.00'),
('PojokCoffe Brebes Kota','Jl. Jend. Sudirman No. 10, Brebes','09.00 - 23.00'),
('PojokCoffe Tegal','Jl. Ahmad Yani No. 5, Tegal','09.00 - 22.00');
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  order_type ENUM('Dine In','Take Away') DEFAULT 'Dine In',
  table_no VARCHAR(10) NULL,
  notes VARCHAR(255) NULL,
  total INT NOT NULL,
  status ENUM('Baru','Diproses','Selesai','Dibatalkan') DEFAULT 'Baru',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  menu_id INT NOT NULL,
  item_name VARCHAR(100) NOT NULL,
  price INT NOT NULL,
  qty INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
UPDATE menu_items SET image='menu/aren-latte.jpg'          WHERE name='Aren Latte';
UPDATE menu_items SET image='menu/americano.jpg'           WHERE name='Americano';
UPDATE menu_items SET image='menu/cappuccino.jpg'          WHERE name='Cappuccino';
UPDATE menu_items SET image='menu/caramel-macchiato.jpg'   WHERE name='Caramel Macchiato';
UPDATE menu_items SET image='menu/matcha-strawberry.jpg'   WHERE name='Matcha Strawberry';
UPDATE menu_items SET image='menu/chocolate-hazelnut.jpg'  WHERE name='Chocolate Hazelnut';
UPDATE menu_items SET image='menu/lemon-tea.jpg'           WHERE name='Lemon Tea';
UPDATE menu_items SET image='menu/croissant-butter.jpg'    WHERE name='Croissant Butter';
UPDATE menu_items SET image='menu/roti-bakar-cokelat.jpg'  WHERE name='Roti Bakar Cokelat';
-- Donat Gula belum punya foto: tetap memakai emoji
-- Kolom baru untuk foto & tautan artikel (jalankan sekali saja)
ALTER TABLE news ADD COLUMN image VARCHAR(255) NULL, ADD COLUMN url VARCHAR(500) NULL;

UPDATE news SET image='news/menu-musim-hujan.jpg',
  url='https://www.fimela.com/food/read/4699387/sambut-musim-liburan-dengan-kreasi-kopi-peppermint-dan-kacang-yang-ikonik'
  WHERE title LIKE 'PojokCoffe Hadirkan Menu Baru%';
UPDATE news SET image='news/kopi-lokal-petani-lokal.jpg',
  url='https://www.cnnindonesia.com/ekonomi/20221022215948-92-864087/cerita-kedai-kopi-bantu-ratusan-petani-lokal-eksis/amp'
  WHERE title LIKE 'Kopi Lokal%';
UPDATE news SET image='news/gelas-daur-ulang.jpg',
  url='https://www.houseofhawthornes.com/pressed-glassware-makeover-a-thrift-store-diy/'
  WHERE title LIKE 'Gelas Daur Ulang%';

-- Foto Donat Gula
UPDATE menu_items SET image='menu/donat-gula.jpg' WHERE name='Donat Gula';
INSERT INTO settings (k,v) VALUES
('playstore_url','https://play.google.com/store/apps/details?id=com.thecoffee.smartphone'),
('appstore_url','')
ON DUPLICATE KEY UPDATE v=VALUES(v);
-- Isi appstore_url dengan tautan App Store jika sudah ada; kalau kosong, tombol App Store otomatis disembunyikan.
-- Kolom tautan Google Maps (jalankan sekali saja)
ALTER TABLE stores ADD COLUMN map_url VARCHAR(500) NULL;
UPDATE stores SET map_url='https://share.google/WVicxlKYOhJuB9CqI' WHERE name='PojokCoffe Ketanggungan';
UPDATE stores SET map_url='https://share.google/jmkhBGn1GGZHppSbr' WHERE name='PojokCoffe Brebes Kota';
UPDATE stores SET map_url='https://share.google/P0ziTNkPyboe5cdr9' WHERE name='PojokCoffe Tegal';
-- Nomor telepon Customer Center
UPDATE settings SET v='0831-1372-8165' WHERE k='whatsapp';

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(30) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
ALTER TABLE orders ADD COLUMN user_id INT NULL,
  ADD CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;
