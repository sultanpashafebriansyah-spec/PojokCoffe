USE pojokcoffee;
-- Kolom tautan Google Maps (jalankan sekali saja)
ALTER TABLE stores ADD COLUMN map_url VARCHAR(500) NULL;
UPDATE stores SET map_url='https://share.google/WVicxlKYOhJuB9CqI' WHERE name='PojokCoffe Ketanggungan';
UPDATE stores SET map_url='https://share.google/jmkhBGn1GGZHppSbr' WHERE name='PojokCoffe Brebes Kota';
UPDATE stores SET map_url='https://share.google/P0ziTNkPyboe5cdr9' WHERE name='PojokCoffe Tegal';
-- Nomor telepon Customer Center
UPDATE settings SET v='0831-1372-8165' WHERE k='whatsapp';
