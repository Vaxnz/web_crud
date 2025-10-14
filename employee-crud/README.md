# Manajemen Karyawan (PHP native + Bootstrap 5)

Cara pakai:
1. Pastikan PHP (dengan ekstensi GD), MySQL, dan webserver (Apache/Nginx) tersedia.
2. Copy folder proyek ke folder webserver (misal: htdocs untuk XAMPP) atau jalankan di server.
3. Sesuaikan credential DB di `config.php` bila perlu. File `config.php` akan membuat database `db_karyawan` dan tabel jika belum ada.
4. Buka `login.php`:
   - default user: admin
   - default password: admin123
5. Upload foto akan otomatis di-resize (maks 800x800). File tersimpan di folder `uploads/`.

Catatan keamanan:
- Ini demo sederhana. Untuk produksi, perlu tambahkan proteksi CSRF, validasi file lebih ketat, dan HTTPS.
