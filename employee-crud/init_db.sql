-- Buat database dan tabel contoh (import ini jika mau, config.php juga dapat membuat user default)
CREATE DATABASE IF NOT EXISTS db_karyawan CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_karyawan;

CREATE TABLE IF NOT EXISTS karyawan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  jabatan VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  telepon VARCHAR(50) DEFAULT NULL,
  alamat TEXT DEFAULT NULL,
  foto VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
