-- Praktikum 11: Autentikasi dan Manajemen Sesi
-- Migrasi tabel users pada database latihan_oop yang SUDAH ada (hasil Praktikum 10).
-- Instalasi baru tidak perlu file ini: gunakan database/latihan_oop.sql.
USE latihan_oop;

-- 1) Tambah kolom. password_hash dibuat NULL dulu karena tabel mungkin sudah berisi baris.
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL AFTER email,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- 2) Akun lama dari Praktikum 10 tidak punya password, jadi tidak bisa login.
--    Hapus akun uji lama (atau isi password_hash dengan hasil password_hash(), BUKAN teks biasa).
--    Aktifkan baris berikut bila akun lama memang tidak diperlukan:
-- DELETE FROM users WHERE password_hash IS NULL;

-- 3) Setelah tidak ada baris dengan password_hash NULL, jadikan NOT NULL.
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;

-- 4) Pastikan email unik (Praktikum 10 sudah membuatnya; jalankan hanya bila belum ada).
-- ALTER TABLE users ADD UNIQUE KEY uq_users_email (email);

-- 5) Role admin hanya diatur lewat database, bukan lewat form registrasi.
--    Daftar dulu lewat /auth/register, lalu:
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
