<?php
require 'config/database.php';
header('Content-Type: application/json; charset=utf-8');
function out($d, $c = 200) { http_response_code($c); echo json_encode($d); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') === false) out(['ok'=>false,'message'=>'Permintaan tidak valid.'], 400);
$in = json_decode(file_get_contents('php://input'), true) ?: [];
function startSession($u) {
  session_regenerate_id(true);
  $_SESSION['user'] = ['id'=>(int)$u['id'],'name'=>$u['name'],'email'=>$u['email'],'phone'=>$u['phone']];
  out(['ok'=>true,'user'=>$_SESSION['user']]);
}
try {
  switch ($in['action'] ?? '') {
    case 'register':
      $name = trim($in['name'] ?? ''); $email = strtolower(trim($in['email'] ?? '')); $phone = trim($in['phone'] ?? ''); $pass = (string)($in['password'] ?? '');
      if (mb_strlen($name) < 2 || mb_strlen($name) > 80) out(['ok'=>false,'message'=>'Nama harus 2-80 karakter.'], 422);
      if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) out(['ok'=>false,'message'=>'Format email tidak valid.'], 422);
      if (!preg_match('/^[0-9+\-\s]{8,20}$/', $phone)) out(['ok'=>false,'message'=>'Nomor HP tidak valid.'], 422);
      if (strlen($pass) < 8 || strlen($pass) > 72) out(['ok'=>false,'message'=>'Password minimal 8 karakter.'], 422);
      $q = $pdo->prepare('SELECT id FROM users WHERE email=?'); $q->execute([$email]);
      if ($q->fetch()) out(['ok'=>false,'message'=>'Email sudah terdaftar. Silakan masuk.'], 409);
      $pdo->prepare('INSERT INTO users (name,email,phone,password_hash) VALUES (?,?,?,?)')->execute([$name,$email,$phone,password_hash($pass, PASSWORD_DEFAULT)]);
      startSession(['id'=>$pdo->lastInsertId(),'name'=>$name,'email'=>$email,'phone'=>$phone]);
    case 'login':
      $email = strtolower(trim($in['email'] ?? '')); $pass = (string)($in['password'] ?? '');
      $q = $pdo->prepare('SELECT * FROM users WHERE email=?'); $q->execute([$email]); $u = $q->fetch();
      if (!$u || !password_verify($pass, $u['password_hash'])) out(['ok'=>false,'message'=>'Email atau password salah.'], 401);
      startSession($u);
    case 'logout':
      $_SESSION = []; session_destroy(); out(['ok'=>true]);
  }
  out(['ok'=>false,'message'=>'Aksi tidak dikenal.'], 400);
} catch (PDOException $ex) {
  out(['ok'=>false,'message'=>'Terjadi kesalahan server. Pastikan tabel users sudah dibuat (update_users.sql).'], 500);
}
