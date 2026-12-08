-- Migrasi Praktikum 11: jalankan SEKALI pada database latihan_oop yang SUDAH ada
-- (dari Praktikum 10). Jika database dibuat baru dari database.sql, file ini tidak perlu.
USE latihan_oop;

-- Opsi A: tabel users masih KOSONG
-- ALTER TABLE users
--   ADD COLUMN password_hash VARCHAR(255) NOT NULL,
--   ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Opsi B: tabel users SUDAH berisi data (migrasi bertahap)
ALTER TABLE users
  ADD COLUMN password_hash VARCHAR(255) NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Akun lama belum punya password. Hapus saja, atau minta pemiliknya registrasi ulang:
--   DELETE FROM users WHERE password_hash IS NULL;
-- Setelah semua baris punya hash, ubah menjadi NOT NULL:
--   ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- Email sudah UNIQUE sejak Praktikum 10. Cek dengan: SHOW INDEX FROM users;
