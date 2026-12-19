// Pecah judul hero jadi animasi per huruf
document.querySelectorAll('.split').forEach(el=>{
  el.innerHTML=el.textContent.split(' ').map((w,i)=>`<span style="animation-delay:${.3+i*.12}s">${w}</span>`).join(' ');
});
// Navbar berubah saat scroll + menu mobile
const nav=document.getElementById('nav');
addEventListener('scroll',()=>nav.classList.toggle('scrolled',scrollY>40));
const links=document.getElementById('menuLinks');
document.getElementById('burger').onclick=()=>links.classList.toggle('open');
links.querySelectorAll('a').forEach(a=>a.onclick=()=>links.classList.remove('open'));
// Animasi muncul saat di-scroll + counter angka
const io=new IntersectionObserver(es=>es.forEach(e=>{
  if(!e.isIntersecting)return;e.target.classList.add('in');
  e.target.querySelectorAll('[data-count]').forEach(c=>{
    const t=+c.dataset.count;let n=0;const step=Math.max(1,t/60);
    const id=setInterval(()=>{n+=step;if(n>=t){n=t;clearInterval(id)}c.textContent=Math.floor(n)+(t>=1000?'+':'')},25);
  });io.unobserve(e.target);
}),{threshold:.15});
document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
// Filter menu
document.querySelectorAll('.tab').forEach(t=>t.onclick=()=>{
  document.querySelectorAll('.tab').forEach(x=>x.classList.remove('on'));t.classList.add('on');
  document.querySelectorAll('#menuGrid .card').forEach((c,i)=>{
    const show=t.dataset.cat==='Semua'||c.dataset.cat===t.dataset.cat;
    c.classList.toggle('hide',!show);c.classList.remove('pop');
    if(show){void c.offsetWidth;c.style.animationDelay=i*.04+'s';c.classList.add('pop')}
  });
});

// ===== Keranjang & pesanan (disimpan ke database lewat order.php) =====
const cart={};const $=id=>document.getElementById(id);
const rp=n=>'Rp'+n.toLocaleString('id-ID');
const openCart=o=>{$('drawer').classList.toggle('open',o);$('overlay').classList.toggle('open',o)};
$('cartBtn').onclick=()=>openCart(true);$('closeCart').onclick=$('overlay').onclick=()=>openCart(false);
$('otype').onchange=e=>$('tableNo').style.display=e.target.value==='Dine In'?'':'none';
// Klik menu -> pilih jumlah dulu, baru masuk keranjang
let cur=null,mq=1,tt;const modal=$('itemModal');
const showQty=()=>{$('mQty').textContent=mq;$('mSub').textContent=rp(cur.price*mq)};
function toast(m){const t=$('toast');t.textContent=m;t.classList.add('show');clearTimeout(tt);tt=setTimeout(()=>t.classList.remove('show'),2600)}
function openItem(c){const d=c.dataset;cur={id:+d.id,name:d.name,price:+d.price};mq=1;
  $('mImg').innerHTML=c.querySelector('.thumb').innerHTML;$('mName').textContent=d.name;$('mDesc').textContent=d.desc;
  $('mCat').textContent=d.cat;$('mPrice').textContent=rp(cur.price);showQty();modal.classList.add('open');document.body.style.overflow='hidden'}
const closeItem=()=>{modal.classList.remove('open');document.body.style.overflow=''};
document.querySelectorAll('#menuGrid .card').forEach(c=>c.onclick=()=>requireLogin(()=>openItem(c)));
$('mMinus').onclick=()=>{if(mq>1){mq--;showQty()}};$('mPlus').onclick=()=>{if(mq<50){mq++;showQty()}};
$('mClose').onclick=closeItem;modal.onclick=e=>{if(e.target===modal)closeItem()};
addEventListener('keydown',e=>{if(e.key==='Escape'){closeItem();openCart(false)}});
$('mAdd').onclick=()=>{const k=cur.id;cart[k]=cart[k]||{...cur,qty:0};cart[k].qty=Math.min(50,cart[k].qty+mq);
  render();const c=$('cartCount');c.classList.remove('bump');void c.offsetWidth;c.classList.add('bump');
  toast(`✓ ${mq}x ${cur.name} masuk keranjang`);closeItem()};
function render(){
  const list=Object.values(cart);let total=0,count=0;
  $('cartItems').innerHTML=list.length?list.map(i=>{total+=i.price*i.qty;count+=i.qty;
    return `<div class="ci"><div><b>${i.name}</b><small>${rp(i.price)}</small></div>
    <div class="qty"><button data-d="-1" data-id="${i.id}">−</button><span>${i.qty}</span><button data-d="1" data-id="${i.id}">+</button></div></div>`}).join('')
    :'<p class="empty">Keranjang masih kosong. Pilih menu favoritmu!</p>';
  $('cartTotal').textContent=rp(total);$('cartCount').textContent=count;
  document.querySelectorAll('#cartItems .qty button').forEach(b=>b.onclick=()=>{
    const i=cart[b.dataset.id];i.qty+=+b.dataset.d;if(i.qty<=0)delete cart[b.dataset.id];render()});
}
$('orderForm').onsubmit=async e=>{
  e.preventDefault();if(!user){openCart(false);return requireLogin(()=>openCart(true),'Masuk dulu untuk mengirim pesanan.')}const f=new FormData(e.target),msg=$('orderMsg');
  if(!Object.keys(cart).length){msg.textContent='Pilih minimal satu menu dulu.';msg.className='msg err';return}
  $('sendBtn').disabled=true;msg.textContent='Mengirim pesanan...';msg.className='msg';
  try{
    const r=await fetch('order.php',{method:'POST',headers:{'Content-Type':'application/json'},
      body:JSON.stringify({...Object.fromEntries(f),items:Object.values(cart)})});
    const d=await r.json();
    if(r.status===401)setUser(null);if(!d.ok)throw new Error(d.message);
    msg.textContent=`Pesanan #${d.order_id} diterima. Total ${rp(d.total)}. Terima kasih!`;msg.className='msg ok';
    for(const k in cart)delete cart[k];render();e.target.reset();prefill();
  }catch(err){msg.textContent=err.message||'Gagal mengirim pesanan.';msg.className='msg err'}
  $('sendBtn').disabled=false;
};

// ===== Slider hero =====
(()=>{const hero=$('home'),sl=[...hero.querySelectorAll('.slide')],dots=$('hDots');let i=0,timer;
 dots.innerHTML=sl.map((_,k)=>`<button aria-label="Slide ${k+1}"></button>`).join('');const ds=[...dots.children];
 function go(n){i=(n+sl.length)%sl.length;sl.forEach((s,k)=>s.classList.toggle('on',k===i));ds.forEach((d,k)=>d.classList.toggle('on',k===i));
  const light=sl[i].dataset.theme==='light';hero.classList.toggle('light',light);document.body.classList.toggle('hero-light',light)}
 const play=()=>{clearInterval(timer);if(!matchMedia('(prefers-reduced-motion:reduce)').matches)timer=setInterval(()=>go(i+1),6000)};
 $('hPrev').onclick=()=>{go(i-1);play()};$('hNext').onclick=()=>{go(i+1);play()};ds.forEach((d,k)=>d.onclick=()=>{go(k);play()});
 hero.onmouseenter=()=>clearInterval(timer);hero.onmouseleave=play;
 let x0=0;hero.addEventListener('touchstart',e=>x0=e.touches[0].clientX,{passive:true});
 hero.addEventListener('touchend',e=>{const dx=e.changedTouches[0].clientX-x0;if(Math.abs(dx)>50){go(i+(dx<0?1:-1));play()}});
 go(0);play()})();

// ===== Akun: daftar & masuk =====
let user=window.PC_USER||null,pending=null;const aModal=$('authModal');
const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
function prefill(){const f=$('orderForm');if(user){f.elements['name'].value=user.name;f.elements['phone'].value=user.phone}}
function renderAuth(){
  $('authArea').innerHTML=user?`<span class="u-chip"><span class="ava">${esc(user.name.charAt(0).toUpperCase())}</span><b>${esc(user.name.split(' ')[0])}</b></span><button class="auth-link" id="logoutBtn">Keluar</button>`
   :'<button class="auth-link" id="loginBtn">Masuk</button><button class="auth-link solid" id="regBtn">Daftar</button>';
  if(user)$('logoutBtn').onclick=logout;else{$('loginBtn').onclick=()=>openAuth('login');$('regBtn').onclick=()=>openAuth('register')}
}
function setUser(u){user=u;renderAuth();prefill()}
function switchTab(t){document.querySelectorAll('.a-tab').forEach(b=>b.classList.toggle('on',b.dataset.t===t));$('loginForm').hidden=t!=='login';$('regForm').hidden=t!=='register'}
function openAuth(tab,note){switchTab(tab||'login');$('aNote').textContent=note||'';$('loginMsg').textContent=$('regMsg').textContent='';aModal.classList.add('open');document.body.style.overflow='hidden'}
function closeAuth(){aModal.classList.remove('open');document.body.style.overflow='';pending=null}
function requireLogin(cb,note){if(user)return cb();pending=cb;openAuth('login',note||'Masuk dulu untuk memesan menu favoritmu.')}
document.querySelectorAll('.a-tab').forEach(b=>b.onclick=()=>switchTab(b.dataset.t));
$('aClose').onclick=closeAuth;aModal.onclick=e=>{if(e.target===aModal)closeAuth()};
addEventListener('keydown',e=>{if(e.key==='Escape')closeAuth()});
async function authPost(action,form,msgEl){
  const btn=form.querySelector('.btn');msgEl.textContent='Memproses...';msgEl.className='msg';btn.disabled=true;
  try{const r=await fetch('auth.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({...Object.fromEntries(new FormData(form)),action})});
    const d=await r.json();if(!d.ok)throw new Error(d.message);
    const f=pending,n=d.user.name.split(' ')[0];setUser(d.user);closeAuth();form.reset();
    toast(action==='register'?`Akun dibuat. Selamat datang, ${n}!`:`Halo lagi, ${n}!`);if(f)f();
  }catch(err){msgEl.textContent=err.message||'Terjadi kesalahan.';msgEl.className='msg err'}
  btn.disabled=false}
$('loginForm').onsubmit=e=>{e.preventDefault();authPost('login',e.target,$('loginMsg'))};
$('regForm').onsubmit=e=>{e.preventDefault();authPost('register',e.target,$('regMsg'))};
async function logout(){try{await fetch('auth.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action:'logout'})})}catch(_){}
  setUser(null);Object.keys(cart).forEach(k=>delete cart[k]);render();$('orderForm').reset();openCart(false);toast('Kamu sudah keluar.')}
renderAuth();prefill();
