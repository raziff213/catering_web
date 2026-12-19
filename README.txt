CATERIN - WEBSITE REKOMENDASI PAKET CATERING

PERSIAPAN
1. Pastikan Laragon sudah terpasang.
2. Ekstrak folder catering_web ke C:\laragon\www\catering_web
3. Jalankan Laragon dengan tombol Start All.
4. Buka HeidiSQL, jalankan/import file database.sql.
5. Pastikan nama database adalah catering_db. Pengaturan koneksi ada di config/koneksi.php.

MEMBUAT AKUN ADMIN
1. Buka http://localhost/catering_web/auth/buat_admin.php
2. Akun admin: admin@caterin.test
3. Kata sandi: admin123
4. Setelah akun dibuat, HAPUS file auth/buat_admin.php.
5. Login melalui http://localhost/catering_web/auth/login.php

ALUR PENGGUNA
- Rekomendasi dan katalog dapat dibuka tanpa login.
- Untuk memesan, pengguna harus daftar atau login.
- User dapat melihat daftar pesanan di menu Pesanan Saya.
- Admin dapat mengelola paket dan status pesanan di dashboard.

CATATAN
- Tampilan user dibuat khusus dengan Bootstrap dan CSS sendiri.
- Dashboard admin memakai aset CSS/JS AdminLTE v4.10.1 yang disertakan pada folder assets/adminlte.
- Bootstrap dimuat dari CDN, jadi koneksi internet diperlukan untuk memuat Bootstrap dan gambar contoh.
- Proyek ini merupakan fondasi awal pembelajaran. Sebelum dipakai secara online, perlu ditambah validasi keamanan, CSRF token, pengelolaan foto upload, dan alur pembayaran.
