<?php
require '../config/database.php';
if (!isset($_SERVER['PHP_AUTH_USER']) || $_SERVER['PHP_AUTH_USER'] !== ADMIN_USER || $_SERVER['PHP_AUTH_PW'] !== ADMIN_PASS) {
  header('WWW-Authenticate: Basic realm="PojokCoffe Admin"'); http_response_code(401); exit('Login diperlukan.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $st = in_array($_POST['status'], ['Baru','Diproses','Selesai','Dibatalkan']) ? $_POST['status'] : 'Baru';
  $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$st, (int)$_POST['id']]);
  header('Location: orders.php'); exit;
}
$orders = $pdo->query('SELECT * FROM orders ORDER BY id DESC LIMIT 100')->fetchAll();
$items = $pdo->prepare('SELECT item_name,qty FROM order_items WHERE order_id=?');
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pesanan - PojokCoffe</title><meta http-equiv="refresh" content="30">
<style>body{font-family:Poppins,Arial,sans-serif;background:#f7faf7;margin:0;padding:24px;color:#10231c}h1{color:#0b5d46}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.06)}
th,td{padding:12px;text-align:left;border-bottom:1px solid #e6efe9;vertical-align:top;font-size:.92rem}th{background:#0b5d46;color:#fff}
.s{padding:3px 12px;border-radius:50px;font-weight:600;font-size:.8rem;background:#c8f169}.s.Selesai{background:#bfe5d4}.s.Dibatalkan{background:#f5c6c6}.s.Diproses{background:#ffe9a8}
select,button{padding:6px;border-radius:8px;border:1px solid #0b5d46}button{background:#0b5d46;color:#fff;cursor:pointer}</style></head><body>
<h1>Pesanan Masuk</h1><p>Halaman refresh otomatis tiap 30 detik.</p>
<table><tr><th>#</th><th>Waktu</th><th>Pelanggan</th><th>Pesanan</th><th>Total</th><th>Status</th></tr>
<?php foreach ($orders as $o): $items->execute([$o['id']]); ?>
<tr><td><?= $o['id'] ?></td><td><?= e($o['created_at']) ?></td>
<td><b><?= e($o['customer_name']) ?></b><br><?= e($o['phone']) ?><br><?= e($o['order_type']) ?><?= $o['table_no'] ? ' - Meja '.e($o['table_no']) : '' ?></td>
<td><?php foreach ($items->fetchAll() as $i) echo e($i['qty']).'x '.e($i['item_name']).'<br>'; ?><?= $o['notes'] ? '<i>Catatan: '.e($o['notes']).'</i>' : '' ?></td>
<td><?= rupiah($o['total']) ?></td>
<td><span class="s <?= e($o['status']) ?>"><?= e($o['status']) ?></span>
<form method="post" style="margin-top:6px"><input type="hidden" name="id" value="<?= $o['id'] ?>"><select name="status">
<?php foreach (['Baru','Diproses','Selesai','Dibatalkan'] as $st) echo '<option'.($st===$o['status']?' selected':'').'>'.$st.'</option>'; ?></select> <button>Ubah</button></form></td></tr>
<?php endforeach; if (!$orders) echo '<tr><td colspan="6">Belum ada pesanan.</td></tr>'; ?></table></body></html>
