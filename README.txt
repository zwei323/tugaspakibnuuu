WEBSITE PPDB SMK PGRI 2 PONOROGO

Teknologi:
- PHP Native
- MySQL / MariaDB
- HTML, CSS, Bootstrap 5
- JavaScript

CARA MENJALANKAN:
1. Ekstrak folder PPDB_SMK_PGRI_2_PONOROGO ke:
   C:\xampp\htdocs\
2. Buka XAMPP Control Panel, jalankan Apache dan MySQL.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, lalu impor file:
   database/db_ppdb.sql
   (Atau buka file SQL dan jalankan melalui tab SQL.)
5. Pastikan pengaturan MySQL di config.php sesuai:
   host = localhost, user = root, password kosong (default XAMPP).
6. Buka:
   http://localhost/PPDB_SMK_PGRI_2_PONOROGO/

PENGUJIAN:
- Isi seluruh formulir lalu tekan Periksa & Konfirmasi.
- Periksa ringkasan pada modal.
- Klik Ya, Kirim Pendaftaran.
- Data tersimpan pada db_ppdb tabel pendaftaran.
- Coba kirim NISN yang sama; sistem akan menolak duplikasi.

CATATAN:
- Website menggunakan prepared statement pada proses SELECT NISN dan INSERT.
- Validasi dilakukan di JavaScript dan PHP.
- Untuk penggunaan Bootstrap, koneksi internet diperlukan agar CDN Bootstrap termuat.
