<?php
// config.php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_karyawan';

$mysqli = new mysqli($host, $user, $pass);
if ($mysqli->connect_errno) {
    die('Gagal koneksi MySQL: ' . $mysqli->connect_error);
}

// Create database if not exists
$mysqli->query("CREATE DATABASE IF NOT EXISTS `".$db."` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$mysqli->select_db($db);
$mysqli->set_charset('utf8mb4');

// Create karyawan table if not exists
$mysqli->query("CREATE TABLE IF NOT EXISTS karyawan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  jabatan VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  telepon VARCHAR(50) DEFAULT NULL,
  alamat TEXT DEFAULT NULL,
  foto VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Create users table and default admin if not exists
$mysqli->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// Insert default admin if table empty
$res = $mysqli->query("SELECT COUNT(*) as cnt FROM users");
$row = $res->fetch_assoc();
if ($row['cnt'] == 0) {
    // Default credentials: admin / admin123
    $pass_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $mysqli->prepare("INSERT INTO users (username,password) VALUES (?,?)");
    $usern = 'admin';
    $stmt->bind_param('ss', $usern, $pass_hash);
    $stmt->execute();
    $stmt->close();
}

// helper sederhana
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
