<?php
require 'config/database.php';
$user = $_SESSION['user'] ?? null;
$s = $pdo->query('SELECT k,v FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
$menu = $pdo->query('SELECT * FROM menu_items WHERE is_active=1 ORDER BY category,id')->fetchAll();
$news = $pdo->query('SELECT * FROM news ORDER BY published_at DESC LIMIT 3')->fetchAll();
$testi = $pdo->query('SELECT * FROM testimonials')->fetchAll();
$stores = $pdo->query('SELECT * FROM stores')->fetchAll();
$cats = ['Semua','Kopi','Non-Kopi','Makanan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>PojokCoffe - <?= e($s['tagline']) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="nav" id="nav">
  <a href="#home" class="logo">Pojok<span>Coffe</span></a>
  <nav id="menuLinks">
    <a href="#story">Tentang</a><a href="#menu">Menu</a><a href="#news">Berita</a><a href="#stores">Toko</a><a href="#contact">Kontak</a>
  </nav>
  <div class="auth-area" id="authArea"></div>
  <button class="cart-btn" id="cartBtn" aria-label="Keranjang">🛒<b id="cartCount">0</b></button>
  <a href="#app" class="btn btn-sm">Download App</a>
  <button class="burger" id="burger" aria-label="Menu"><i></i><i></i><i></i></button>
</header>

<section class="hero" id="home">
  <div class="slides" aria-hidden="true">
    <div class="slide s-bar on" data-theme="dark"></div>
    <div class="slide s-light" data-theme="light" style="--bgc:#f3f1ed"><img src="assets/img/hero-cup.jpg" alt=""></div>
    <div class="slide s-light s-tray" data-theme="light" style="--bgc:#d8ddd9"><img src="assets/img/app.jpg" alt=""></div>
  </div>
  <div class="hero-text">
    <p class="chip">☕ Kopi Indonesia pilihan</p>
    <h1 class="split"><?= e($s['tagline']) ?></h1>
    <p><?= e($s['subtitle']) ?></p>
    <div class="actions"><a href="#menu" class="btn">Lihat Menu</a><a href="#stores" class="btn btn-ghost">Cari Toko</a></div>
  </div>
  <button class="h-arrow h-prev" id="hPrev" aria-label="Sebelumnya"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M15 4l-8 8 8 8"/></svg></button>
  <button class="h-arrow h-next" id="hNext" aria-label="Berikutnya"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M9 4l8 8-8 8"/></svg></button>
  <div class="h-dots" id="hDots"></div>
</section>

<div class="marquee"><div><?php for($i=0;$i<2;$i++) echo str_repeat('<span>PojokCoffe ✦ Fresh Brewed ✦ Local Beans ✦ Grind The Essentials ✦</span>',3); ?></div></div>

<section class="story reveal" id="story">
  <div class="story-art"><img src="assets/img/story.jpg" alt="Suasana bar PojokCoffe" loading="lazy"><small>Since 2026</small></div>
  <div>
    <h2><?= e($s['story_title']) ?></h2>
    <p><?= e($s['story_text']) ?></p>
    <div class="stats">
      <div><b data-count="<?= count($stores) ?>">0</b><span>Outlet</span></div>
      <div><b data-count="<?= count($menu) ?>">0</b><span>Menu</span></div>
      <div><b data-count="5000">0</b><span>Pelanggan</span></div>
    </div>
  </div>
</section>

<section class="menu reveal" id="menu">
  <h2 class="center">Menu Kami</h2>
  <p class="sub">Klik menu favoritmu untuk memilih jumlah pesanan.</p>
  <div class="tabs"><?php foreach($cats as $i=>$c): ?><button class="tab<?= $i?'':' on' ?>" data-cat="<?= e($c) ?>"><?= e($c) ?></button><?php endforeach; ?></div>
  <div class="grid" id="menuGrid">
    <?php foreach($menu as $m): ?>
    <article class="card" data-cat="<?= e($m['category']) ?>" data-id="<?= $m['id'] ?>" data-name="<?= e($m['name']) ?>" data-price="<?= $m['price'] ?>" data-desc="<?= e($m['description']) ?>">
      <div class="thumb"><?= $m['image'] ? '<img src="assets/img/'.e($m['image']).'" alt="'.e($m['name']).'" loading="lazy">' : e($m['emoji']) ?></div>
      <h3><?= e($m['name']) ?></h3><p><?= e($m['description']) ?></p>
      <div class="row"><b><?= rupiah($m['price']) ?></b><button class="add" data-id="<?= $m['id'] ?>" data-name="<?= e($m['name']) ?>" data-price="<?= $m['price'] ?>" aria-label="Pilih jumlah">+</button></div>
    </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="news reveal" id="news">
  <h2 class="center">PojokNews</h2><p class="center sub">Dapatkan berita terbaru dan informasi menarik dari kami!</p>
  <div class="grid g3">
    <?php foreach($news as $n): $link = preg_match('#^https?://#', (string)$n['url']) ? $n['url'] : '#'; ?>
    <a class="card news-card" href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer">
      <div class="thumb"><?= $n['image'] ? '<img src="assets/img/'.e($n['image']).'" alt="'.e($n['title']).'" loading="lazy">' : e($n['emoji']) ?></div>
      <small><?= date('d M Y', strtotime($n['published_at'])) ?></small><h3><?= e($n['title']) ?></h3><p><?= e($n['excerpt']) ?></p>
      <span class="more">Baca selengkapnya <i>→</i></span>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="app reveal" id="app">
  <div><h2>Kopi hanya dalam satu ketukan!</h2><p>Cepat dan mudah dengan berbagai keuntungan ekstra. Nikmati promo dan poin setiap pembelian.</p>
    <?php
      $play = $s['playstore_url'] ?? 'https://play.google.com/store/apps/details?id=com.thecoffee.smartphone';
      $apple = $s['appstore_url'] ?? ''; ?>
    <div class="actions">
      <?php if ($play): ?><a href="<?= e($play) ?>" class="btn btn-light" target="_blank" rel="noopener noreferrer">▶ Google Play</a><?php endif; ?>
      <?php if ($apple): ?><a href="<?= e($apple) ?>" class="btn btn-ghost-light" target="_blank" rel="noopener noreferrer"> App Store</a><?php endif; ?>
    </div></div>
  <div class="phone"><div class="screen"><img src="assets/img/app.jpg" alt="Aplikasi PojokCoffe" loading="lazy"></div></div>
</section>

<section class="testi reveal">
  <h2 class="center">Kata Mereka</h2>
  <div class="grid g3">
    <?php foreach($testi as $t): ?>
    <blockquote class="card"><p>“<?= e($t['message']) ?>”</p><footer><span class="ava"><?= e(mb_substr($t['name'],0,1)) ?></span><div><b><?= e($t['name']) ?></b><small><?= e($t['role']) ?></small></div></footer></blockquote>
    <?php endforeach; ?>
  </div>
</section>

<section class="stores reveal" id="stores">
  <h2 class="center">Toko Kami</h2>
  <div class="grid g3">
    <?php foreach($stores as $st): $map = preg_match('#^https?://#', (string)$st['map_url']) ? $st['map_url'] : '#'; ?>
    <a class="card store-card" href="<?= e($map) ?>" target="_blank" rel="noopener noreferrer">
      <h3>📍 <?= e($st['name']) ?></h3><p><?= e($st['address']) ?></p><small>🕗 <?= e($st['hours']) ?></small>
      <span class="more">Buka di Google Maps <i>→</i></span>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<footer class="footer" id="contact">
  <div><a href="#home" class="logo light">Pojok<span>Coffe</span></a><p>Satu cangkir kebahagiaan hanya untuk kamu.</p></div>
  <div><h4>Customer Center</h4><p>📍 <?= e($s['address']) ?></p><p>📞 <a class="tel" href="tel:+62<?= e(ltrim(preg_replace('/\D/','',$s['whatsapp']),'0')) ?>"><?= e($s['whatsapp']) ?></a></p><p>📷 <?= e($s['instagram']) ?></p></div>
  <p class="copy">© <?= date('Y') ?> PojokCoffe. All rights reserved.</p>
</footer>
<div class="modal" id="itemModal" role="dialog" aria-modal="true" aria-labelledby="mName">
  <div class="modal-box">
    <button class="modal-x" id="mClose" aria-label="Tutup">✕</button>
    <div class="m-img" id="mImg"></div>
    <div class="m-info">
      <small id="mCat"></small><h3 id="mName"></h3><p id="mDesc"></p><b class="m-price" id="mPrice"></b>
      <div class="m-qty"><span>Jumlah pesanan (pcs)</span>
        <div class="qty"><button type="button" id="mMinus" aria-label="Kurangi">−</button><span id="mQty">1</span><button type="button" id="mPlus" aria-label="Tambah">+</button></div></div>
      <button class="btn" id="mAdd" type="button">Tambah ke Keranjang · <span id="mSub"></span></button>
    </div>
  </div>
</div>
<div class="modal" id="authModal" role="dialog" aria-modal="true" aria-labelledby="aTitle">
  <div class="modal-box auth-box">
    <button class="modal-x" id="aClose" aria-label="Tutup">✕</button>
    <div class="a-side">
      <span class="logo light">Pojok<span>Coffe</span></span>
      <h3>Satu cangkir kebahagiaan <em>untuk kamu.</em></h3>
      <ul><li>Pesan menu favoritmu dengan mudah</li><li>Pesananmu tercatat atas namamu</li><li>Gratis, daftar hanya semenit</li></ul>
    </div>
    <div class="a-form">
      <h3 class="a-title" id="aTitle">Selamat datang di PojokCoffe</h3>
      <div class="a-tabs"><button class="a-tab on" data-t="login" type="button">Masuk</button><button class="a-tab" data-t="register" type="button">Daftar</button></div>
      <p class="a-note" id="aNote"></p>
      <form class="a-fields" id="loginForm">
        <label>Email<input type="email" name="email" required autocomplete="email" placeholder="nama@email.com"></label>
        <label>Password<input type="password" name="password" required autocomplete="current-password" placeholder="Password kamu"></label>
        <button class="btn" type="submit">Masuk</button><p class="msg" id="loginMsg" role="status"></p>
      </form>
      <form class="a-fields" id="regForm" hidden>
        <label>Nama lengkap<input name="name" required minlength="2" maxlength="80" autocomplete="name" placeholder="Nama kamu"></label>
        <label>Nomor HP<input name="phone" required inputmode="tel" maxlength="20" autocomplete="tel" placeholder="08xx-xxxx-xxxx"></label>
        <label>Email<input type="email" name="email" required autocomplete="email" placeholder="nama@email.com"></label>
        <label>Password<input type="password" name="password" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="Minimal 8 karakter"></label>
        <button class="btn" type="submit">Buat Akun</button><p class="msg" id="regMsg" role="status"></p>
      </form>
    </div>
  </div>
</div>
<div class="toast" id="toast" role="status"></div>
<div class="overlay" id="overlay"></div>
<aside class="drawer" id="drawer" aria-label="Keranjang pesanan">
  <div class="d-head"><h3>Pesanan Kamu</h3><button id="closeCart" aria-label="Tutup">✕</button></div>
  <div class="d-body" id="cartItems"><p class="empty">Keranjang masih kosong. Pilih menu favoritmu!</p></div>
  <form class="d-form" id="orderForm">
    <input name="name" placeholder="Nama" required maxlength="100">
    <input name="phone" placeholder="Nomor HP" required inputmode="tel" maxlength="20">
    <div class="two"><select name="type" id="otype"><option>Dine In</option><option>Take Away</option></select><input name="table" id="tableNo" placeholder="No. meja" maxlength="10"></div>
    <input name="notes" placeholder="Catatan (opsional)" maxlength="255">
    <div class="total"><span>Total</span><b id="cartTotal">Rp0</b></div>
    <button class="btn" id="sendBtn" type="submit">Pesan Sekarang</button>
    <p class="msg" id="orderMsg" role="status"></p>
  </form>
</aside>
<script>window.PC_USER = <?= json_encode($user, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;</script>
<script src="assets/js/main.js"></script>
</body>
</html>
