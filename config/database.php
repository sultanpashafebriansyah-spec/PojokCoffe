<?php
if (session_status() === PHP_SESSION_NONE) {
  session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
  session_start();
}
// Ubah sesuai MySQL kamu (XAMPP default: root tanpa password)
$DB_HOST = 'localhost';
$DB_NAME = 'pojokcoffee';
$DB_USER = 'root';
$DB_PASS = '';

try {
  $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $e) {
  die('Koneksi database gagal. Pastikan MySQL aktif dan database sudah di-import. ' . htmlspecialchars($e->getMessage()));
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp' . number_format($n, 0, ',', '.'); }

// true = pesan error detail ditampilkan (untuk belajar/lokal). Ubah ke false saat website online.
const APP_DEBUG = true;

// Login halaman admin (admin/orders.php) - GANTI password ini!
const ADMIN_USER = 'admin';
const ADMIN_PASS = 'pojok123';
