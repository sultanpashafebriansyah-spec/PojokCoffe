USE pojokcoffee;
INSERT INTO settings (k,v) VALUES
('playstore_url','https://play.google.com/store/apps/details?id=com.thecoffee.smartphone'),
('appstore_url','')
ON DUPLICATE KEY UPDATE v=VALUES(v);
-- Isi appstore_url dengan tautan App Store jika sudah ada; kalau kosong, tombol App Store otomatis disembunyikan.
