-- Langkah 13 Hands-On Lab Authentication:
-- akun dibuat melalui halaman registrasi, kemudian role diubah oleh pengelola database.
USE db_shopease;

UPDATE users SET role = 'admin' WHERE email = 'admin@shopease.com';
UPDATE users SET role = 'operator' WHERE email = 'operator@shopease.com';

SELECT id_user, name, email, role FROM users ORDER BY id_user;
