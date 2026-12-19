<?php
require 'config/database.php';
header('Content-Type: application/json; charset=utf-8');
$in = json_decode(file_get_contents('php://input'), true) ?: [];
if (empty($_SESSION['user'])) { http_response_code(401); echo json_encode(['ok'=>false,'message'=>'Silakan masuk atau daftar dulu untuk memesan.']); exit; }
$uid = (int)$_SESSION['user']['id'];
$name = trim($in['name'] ?? ''); $phone = trim($in['phone'] ?? '');
$type = ($in['type'] ?? '') === 'Take Away' ? 'Take Away' : 'Dine In';
$table = substr(trim($in['table'] ?? ''), 0, 10); $notes = substr(trim($in['notes'] ?? ''), 0, 255);
$cart = $in['items'] ?? [];
if ($name === '' || !preg_match('/^[0-9+\-\s]{8,20}$/', $phone) || !$cart) {
  http_response_code(422); echo json_encode(['ok'=>false,'message'=>'Nama, nomor HP yang valid, dan minimal 1 menu wajib diisi.']); exit;
}
try {
  // pastikan akun di sesi masih ada di database
  $chk = $pdo->prepare('SELECT id FROM users WHERE id=?'); $chk->execute([$uid]);
  if (!$chk->fetch()) { $_SESSION = []; http_response_code(401); echo json_encode(['ok'=>false,'message'=>'Sesi tidak valid. Silakan masuk lagi.']); exit; }
  $pdo->beginTransaction();
  $find = $pdo->prepare('SELECT id,name,price FROM menu_items WHERE id=? AND is_active=1');
  $rows = []; $total = 0;
  foreach ($cart as $c) {
    $qty = max(1, min(50, (int)($c['qty'] ?? 0)));
    $find->execute([(int)($c['id'] ?? 0)]); $m = $find->fetch();  // harga selalu diambil dari database
    if (!$m) continue;
    $rows[] = [$m, $qty]; $total += $m['price'] * $qty;
  }
  if (!$rows) throw new Exception('Menu tidak ditemukan.');
  $pdo->prepare('INSERT INTO orders (user_id,customer_name,phone,order_type,table_no,notes,total) VALUES (?,?,?,?,?,?,?)')
      ->execute([$uid,$name,$phone,$type,$table ?: null,$notes ?: null,$total]);
  $oid = $pdo->lastInsertId();
  $ins = $pdo->prepare('INSERT INTO order_items (order_id,menu_id,item_name,price,qty) VALUES (?,?,?,?,?)');
  foreach ($rows as [$m,$q]) $ins->execute([$oid,$m['id'],$m['name'],$m['price'],$q]);
  $pdo->commit();
  echo json_encode(['ok'=>true,'order_id'=>(int)$oid,'total'=>$total]);
} catch (Exception $ex) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  error_log('PojokCoffe order error: ' . $ex->getMessage());
  $m = 'Pesanan gagal disimpan. Coba lagi.' . (defined('APP_DEBUG') && APP_DEBUG ? ' [' . $ex->getMessage() . ']' : '');
  http_response_code(500); echo json_encode(['ok'=>false,'message'=>$m]);
}
