USE pojokcoffee;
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
