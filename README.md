# ORBITA Academic - PHP Native + MySQL

Aplikasi Sistem Informasi Akademik sederhana tanpa framework backend. Versi ini menggunakan navigasi horizontal, tema indigo-koral, dan workspace multi-role.

## Fitur
- Login Admin, Dosen, dan Mahasiswa
- Kelola periode, mata kuliah, mahasiswa, dosen, dan kelas pengampu
- Isi KRS maksimal 24 SKS
- Input nilai dan konversi huruf/bobot otomatis
- KHS, IPS, dan IPK
- PDO prepared statement, CSRF token, password hashing, output escaping, dan role guard

## Instalasi
1. Salin folder `orbita_siakad_mysql` ke `htdocs`.
2. Impor `database/orbita_akademik.sql` melalui phpMyAdmin.
3. Salin `.env.example` menjadi `.env`.
4. Buka `http://localhost/orbita_siakad_mysql`.

## Akun demo
Semua akun memakai password `Password123!`.
- Admin: `admin`
- Dosen: `dosen001`
- Mahasiswa: `mhs001`
