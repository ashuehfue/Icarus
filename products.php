<?php
session_start();

// ── Phase 1: Admin session guard ──────────────────────────────
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$isAdmin  = ($_SESSION['role'] === 'admin');
$username = $_SESSION['username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Cozy Crafts – Products</title>
<link rel="stylesheet" href="css/products.css">
<style>
  /* ── User dropdown in header ── */
  .user-dropdown {
    position: relative;
    display: inline-block;
  }
  .user-dropdown-btn {
    background: var(--pink, #db72b0);
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
    user-select: none;
  }
  .user-dropdown-btn:hover { opacity: 0.9; }
  .user-dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    top: calc(100% + 8px);
    background: #fff;
    border: 1px solid #f0c0e0;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    min-width: 180px;
    z-index: 9999;
    overflow: hidden;
  }
  .user-dropdown-menu.open { display: block; }
  .user-dropdown-menu a,
  .user-dropdown-menu button {
    display: block;
    width: 100%;
    padding: 11px 18px;
    text-align: left;
    background: none;
    border: none;
    font-size: 14px;
    color: #333;
    cursor: pointer;
    text-decoration: none;
    border-bottom: 1px solid #fce4f3;
    box-sizing: border-box;
  }
  .user-dropdown-menu a:last-child,
  .user-dropdown-menu button:last-child { border-bottom: none; }
  .user-dropdown-menu a:hover,
  .user-dropdown-menu button:hover { background: #fce4f3; color: #db72b0; }
  .user-dropdown-menu .menu-logout { color: #e53e3e !important; }
  .user-dropdown-menu .menu-logout:hover { background: #fff5f5 !important; }
  .user-dropdown-menu .menu-header {
    padding: 10px 18px 6px;
    font-size: 12px;
    color: #aaa;
    border-bottom: 1px solid #fce4f3;
    cursor: default;
    display: block;
  }
  .user-dropdown-menu .menu-header:hover { background: none; color: #aaa; }

  /* header flex layout */
  header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
  .header-left { flex: 1; }
  #loginContainer { flex-shrink: 0; }
</style>
</head>
<body>
  <div class="top-admin-bar" id="adminBar" style="display:none;">
    <button class="toolbar-btn secondary" onclick="toggleTheme()">🌓 Dark Mode</button>
    <button class="toolbar-btn secondary" onclick="logoutAdmin()">Logout Admin</button>
    <button class="toolbar-btn" onclick="toggleEditMode()">✏️ Edit Mode</button>
    <button class="toolbar-btn" onclick="addProductPrompt()">＋ Add Product</button>
    <a href="admin/orders.php" class="toolbar-btn" style="text-decoration:none;">📋 View Orders</a>
  </div>

  <div class="notice" id="adminNotice" style="display:none">Admin mode enabled. You can edit products directly on this page. Changes are saved in LocalStorage.</div>

  <div class="cart-count" id="cartCount" onclick="toggleCart()">🛒 Cart: <span id="itemCount">0</span> items</div>

  <header>
    <div class="header-left">
      <h1 id="pageTitle" class="inline-edit" contenteditable="false">Cozy Crafts – Handmade Product List</h1>
      <p id="pageSub" class="inline-edit" contenteditable="false">Shop our most popular handmade items!</p>
      <span class="admin-badge" id="adminBadge" style="display:none;">ADMIN</span>
    </div>

    <!-- User dropdown (filled by renderUserDropdown()) -->
    <div id="loginContainer"></div>
  </header>

  <nav>
    <ul>
      <li><a href="home.php">Home</a></li>
      <li class="dropdown">
        <a href="products.php">Products ▼</a>
        <div class="dropdown-content">
          <a href="products.php">All Products</a>
          <a href="#">Flower Bouquets</a>
          <a href="#">Crocheted Items</a>
          <a href="#">All products</a>
        </div>
      </li>
      <li><a href="about.php">About</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
  </nav>

  <div class="main-container">
    <div id="productsSection" class="products" style="display:none">
      <div class="table-toolbar">
        <div style="display:flex;gap:10px;flex-wrap:wrap">
          <input id="searchInput" class="search-box" placeholder="Search products..." oninput="renderProducts()" />
          <select id="sortSelect" class="filter-box" onchange="renderProducts()">
            <option value="default">Sort: Default</option>
            <option value="name">Name</option>
            <option value="priceAsc">Price: Low to High</option>
            <option value="priceDesc">Price: High to Low</option>
          </select>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
          <button class="toolbar-btn secondary" onclick="toggleEditMode()" id="editToggleBtn">✏️ Edit Mode</button>
          <button class="toolbar-btn" onclick="viewCart()">🛒 View Cart</button>
        </div>
      </div>
      <h2 id="productsHeading" class="inline-edit" contenteditable="false">Most Popular Items (10 Products)</h2>
      <div class="table-container">
        <table>
          <thead>
            <tr>
              <th>Product</th><th>Price</th><th>Qty</th><th>Preview</th><th id="adminCol" class="hidden">Admin</th>
            </tr>
          </thead>
          <tbody id="productRows"></tbody>
        </table>
      </div>
      <button class="buy-now" onclick="viewCart()" style="width:100%;margin-top:20px">🛒 View Cart</button>
    </div>

    <div id="loginRequired" style="display:block;text-align:center;flex:2;background:var(--card);padding:26px;border-radius:22px;box-shadow:var(--shadow);border:1px solid var(--line)">
      <h2>🔐 Login Required</h2>
      <p>You need to login to view products</p>
      <a href="home.html" style="color:var(--pink);font-size:18px;font-weight:700">👉 Go to Login</a>
      <div style="margin-top:18px;color:var(--muted)">Admin login: <strong>admin</strong> / <strong>admin123</strong></div>
    </div>
  </div>

  <footer>
    <p id="footerText" class="inline-edit" contenteditable="false">&copy; INF244 | Guevarra, Rica M.</p>
  </footer>

  <div id="cartModal" class="cart-modal">
    <div class="cart-content">
      <span class="close-cart" onclick="toggleCart()">&times;</span>
      <h2>🛒 Shopping Cart</h2>
      <div id="cartItems"></div>
      <div id="billingSummary"></div>
      <button
        id="checkoutBtn"
        onclick="checkoutCart()"
        style="margin-top:16px;width:100%;padding:13px;background:var(--pink,#db72b0);color:#fff;border:none;border-radius:12px;font-size:16px;font-weight:700;cursor:pointer;letter-spacing:.4px;">
        ✅ Checkout & Save Order
      </button>
      <div id="checkoutMsg" style="margin-top:10px;font-size:14px;text-align:center;"></div>
    </div>
  </div>

  <div id="editModal" class="edit-modal">
    <div class="modal-content">
      <span class="close-modal" onclick="closeEditModal()">&times;</span>
      <h2 id="editModalTitle">Edit Product</h2>
      <form id="editForm" onsubmit="saveProductEdit(event)">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <input id="editName" placeholder="Product name" required>
          <input id="editPrice" type="number" step="0.01" placeholder="Price" required>
          <input id="editImage" placeholder="Image URL" required style="grid-column:1/-1">
          <input id="editQty" type="number" min="1" max="10" placeholder="Default qty" required>
          <div style="grid-column:1/-1;display:flex;gap:10px;justify-content:flex-end">
            <button type="button" class="mini-btn mini-cancel" onclick="closeEditModal()">Cancel</button>
            <button type="submit" class="mini-btn mini-save">Save</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div id="confirmModal" class="confirm-modal">
    <div class="modal-content" style="max-width:420px">
      <h2>Confirm Delete</h2>
      <p id="confirmText">Are you sure?</p>
      <div style="display:flex;gap:10px;justify-content:flex-end">
        <button class="mini-btn mini-cancel" onclick="closeConfirmModal()">Cancel</button>
        <button class="mini-btn mini-del" onclick="confirmDelete()">Delete</button>
      </div>
    </div>
  </div>

  <div class="toast" id="toast"></div>

<script>
// ── Auth helpers ──────────────────────────────────────────────
const LS_LOGIN    = 'isLoggedIn';
const LS_AUTH     = 'cozyCrafts_auth_v1';
const LS_USER     = 'currentUsername';
const LS_PRODUCTS = 'cozyCrafts_products_admin_v1';

function _isAdmin()    { return localStorage.getItem(LS_AUTH)  === 'admin'; }
function _isLoggedIn() { return localStorage.getItem(LS_LOGIN) === 'true'; }
function _getUsername(){ return localStorage.getItem(LS_USER)  || 'User'; }
function _signOut()    {
  localStorage.removeItem(LS_LOGIN);
  localStorage.removeItem(LS_AUTH);
  localStorage.removeItem(LS_USER);
  window.location.href = 'home.html';
}

// ── Data ──────────────────────────────────────────────────────
let data = JSON.parse(localStorage.getItem(LS_PRODUCTS) || 'null') || {
  page:{ title:'Cozy Crafts – Handmade Product List', sub:'Shop our most popular handmade items! (Scroll to see all 10 products)', heading:'Most Popular Items (10 Products)', footer:'&copy; INF244 | Guevarra, Rica M.' },
  products:[
    {id:1, name:'Handmade Flower Bouquet',      price:19.99, qty:1, image:'https://i1-e.pinimg.com/736x/2a/52/dc/2a52dc729e96c75878ba3a7f101dde71.jpg'},
    {id:2, name:'Crocheted Coaster Set',         price:6.99,  qty:1, image:'https://i1-e.pinimg.com/1200x/39/79/04/3979045412fe14c7dd2aef75355d6fed.jpg'},
    {id:3, name:'Beaded Bracelet',               price:12.99, qty:1, image:'https://i1-e.pinimg.com/1200x/23/db/15/23db159d0faa83300b609155b6a0da44.jpg'},
    {id:4, name:'Painted Ceramic Pot',           price:15.50, qty:1, image:'https://i1-e.pinimg.com/1200x/5c/d2/a2/5cd2a23636f03742a103e965a8c3464a.jpg'},
    {id:5, name:'Handcrafted Wood Keychain',      price:8.00,  qty:1, image:'https://i.pinimg.com/736x/eb/1e/2f/eb1e2faea2b392eec45a813f341f4753.jpg'},
    {id:6, name:'Bookmark',                      price:29.99, qty:1, image:'https://i.pinimg.com/736x/5f/ab/2a/5fab2a08c53cffdbbbfffe4343bfc489.jpg'},
    {id:7, name:'Mr Bean Teddy Bear Couple',      price:45.00, qty:1, image:'https://i.pinimg.com/736x/ae/8f/d9/ae8fd9e0db1ebf9e6f79929d74d8b415.jpg'},
    {id:8, name:'Crocheted Teddy Bear',          price:45.00, qty:1, image:'https://i1-e.pinimg.com/736x/80/5c/b5/805cb5638847e419d09149abeeb4a519.jpg'},
    {id:9, name:'Handmade Mermaid Earring Set',  price:9.99,  qty:1, image:'https://i1-e.pinimg.com/1200x/5e/93/c9/5e93c94e8f0a9a4f2818e3f977f7e0bd.jpg'},
    {id:10,name:'Photo Frame',                   price:22.50, qty:1, image:'https://i.pinimg.com/736x/26/1f/90/261f904085aedc882581d7200e3e0595.jpg'},
    {id:11,name:'Mini Calendar',                 price:18.75, qty:1, image:'https://i.pinimg.com/736x/cf/3b/52/cf3b52fe1b1b32ff521e1fb17cb0001b.jpg'}
  ]
};

let cart      = JSON.parse(localStorage.getItem('cozyCart')) || [];
let editMode  = false;
let editingId = null;
let deleteId  = null;

const $ = id => document.getElementById(id);
function saveAll(){ localStorage.setItem(LS_PRODUCTS, JSON.stringify(data)); localStorage.setItem('cozyCart', JSON.stringify(cart)); }
function toast(msg){ const t=$('toast'); t.textContent=msg; t.className='toast show'; setTimeout(()=>t.className='toast',1800); }
function toggleTheme(){ document.documentElement.setAttribute('data-theme', document.documentElement.getAttribute('data-theme')==='dark'?'light':'dark'); toast('Theme toggled'); }

// ── User dropdown (click-toggle) ──────────────────────────────
function toggleDropdown(e) {
  e.stopPropagation();
  const menu = document.querySelector('.user-dropdown-menu');
  if (!menu) return;
  menu.classList.toggle('open');
}

document.addEventListener('click', function(e) {
  const dropdown = document.querySelector('.user-dropdown');
  if (dropdown && !dropdown.contains(e.target)) {
    const menu = dropdown.querySelector('.user-dropdown-menu');
    if (menu) menu.classList.remove('open');
  }
});

function renderUserDropdown(){
  const container = $('loginContainer');
  if(!container) return;
  const u = '<?= htmlspecialchars($username) ?>';
  const a = PHP_IS_ADMIN;
  container.innerHTML = `
    <div class="user-dropdown">
      <button class="user-dropdown-btn" onclick="toggleDropdown(event)" aria-haspopup="true" aria-expanded="false">
        👤 ${u}${a ? ' <span style="background:#fff;color:#db72b0;font-size:10px;padding:1px 6px;border-radius:10px;">ADMIN</span>' : ''} ▾
      </button>
      <div class="user-dropdown-menu">
        <div class="menu-header">Signed in as ${u}</div>
        <a href="home.php">🏠 Home</a>
        ${a ? '<a href="#" onclick="toggleEditMode();closeDropdown();return false;">✏️ Toggle Edit Mode</a>' : ''}
        ${a ? '<a href="admin/orders.php">📋 View Orders</a>' : ''}
        <a href="#" onclick="toggleCart();closeDropdown();return false;">🛒 My Cart</a>
        <a href="logout.php" class="menu-logout">🚪 Sign Out</a>
      </div>
    </div>`;
}

function closeDropdown() {
  const menu = document.querySelector('.user-dropdown-menu');
  if (menu) menu.classList.remove('open');
}

// ── Admin bar ─────────────────────────────────────────────────
// PHP session sets this — always admin if they reached this page
const PHP_IS_ADMIN = <?= $isAdmin ? 'true' : 'false' ?>;

function logoutAdmin(){ window.location.href = 'logout.php'; }

function applyAdminState(){
  const a = PHP_IS_ADMIN;
  $('adminBar').style.display    = a ? 'flex'        : 'none';
  $('adminNotice').style.display = a ? 'block'       : 'none';
  $('adminBadge').style.display  = a ? 'inline-flex' : 'none';
  $('adminCol').classList.toggle('hidden', !a);
}

// ── Cart ──────────────────────────────────────────────────────
function updateCartCount(){
  const totalQty   = cart.reduce((s,i)=>s+i.qty,0);
  const totalPrice = cart.reduce((s,i)=>s+i.subtotal,0);
  $('itemCount').textContent = totalQty;
  $('billingSummary').innerHTML = `
    <div class="billing-summary">
      <div class="billing-row"><span>Total Items:</span><span>${totalQty}</span></div>
      <div class="billing-row"><span>Total Price:</span><span>$${totalPrice.toFixed(2)}</span></div>
    </div>`;
}
function toggleCart(){ const m=$('cartModal'); m.classList.toggle('active'); if(m.classList.contains('active')) displayCart(); }
function displayCart(){
  if(cart.length===0){ $('cartItems').innerHTML='<p>Cart is empty 🛒</p>'; return; }
  $('cartItems').innerHTML = cart.map((item,i)=>`
    <div class="cart-item" draggable="true" data-index="${i}">
      <span>${item.qty}x ${item.name} = $${item.subtotal.toFixed(2)}</span>
      <button onclick="removeFromCart(${i})" style="background:var(--pink);color:#fff;border:none;padding:4px 8px;border-radius:6px;cursor:pointer">✕</button>
    </div>`).join('');
  document.querySelectorAll('.cart-item').forEach(item=>{
    item.addEventListener('dragstart',e=>{
      const idx = item.getAttribute('data-index');
      e.dataTransfer.setData('text/plain', JSON.stringify({...cart[idx], action:'remove'}));
      e.dataTransfer.effectAllowed='move';
    });
  });
}
function removeFromCart(i){ cart.splice(i,1); saveAll(); updateCartCount(); displayCart(); toast('Removed from cart'); }
function addToCartFromOverlay(name,price,btn){
  const row=btn.closest('tr');
  const qty=parseInt(row.querySelector('.qty-input').value)||1;
  const subtotal=price*qty;
  const existing=cart.find(i=>i.name===name&&i.price===price);
  if(existing){ existing.qty+=qty; existing.subtotal=existing.price*existing.qty; }
  else cart.push({name,price,qty,subtotal});
  saveAll(); updateCartCount(); displayCart(); toast('Added to cart ✅');
}
function viewCart(){ toggleCart(); }

// ── Checkout → save_order.php ─────────────────────────────────
async function checkoutCart(){
  if(cart.length === 0){ toast('🛒 Cart is empty!'); return; }

  const btn = $('checkoutBtn');
  const msg = $('checkoutMsg');
  btn.disabled = true;
  btn.textContent = '⏳ Saving order...';
  msg.textContent = '';

  try {
    const res  = await fetch('save_order.php', {
      method:  'POST',
      headers: { 'Content-Type': 'application/json' },
      body:    JSON.stringify({ cart })
    });
    const data = await res.json();

    if(data.success){
      msg.style.color = '#38a169';
      msg.textContent = data.message;
      toast('✅ Order saved to database!');
      cart = [];
      saveAll();
      updateCartCount();
      displayCart();
      // Link to orders page for admin
      msg.innerHTML = `${data.message} &nbsp;<a href="admin/orders.php" style="color:#db72b0;font-weight:700;">View Orders →</a>`;
    } else {
      msg.style.color = '#e53e3e';
      msg.textContent = data.message || '❌ Failed to save order.';
      toast('❌ Order save failed');
    }
  } catch(err){
    msg.style.color = '#e53e3e';
    msg.textContent = '❌ Network error. Is XAMPP running?';
    toast('❌ Network error');
  }

  btn.disabled = false;
  btn.textContent = '✅ Checkout & Save Order';
}

// ── Products table ────────────────────────────────────────────
function renderProducts(){
  const q    = $('searchInput').value.toLowerCase().trim();
  const sort = $('sortSelect').value;
  let list   = [...data.products].filter(p=>[p.name,p.price,p.qty].join(' ').toLowerCase().includes(q));
  if(sort==='name')      list.sort((a,b)=>a.name.localeCompare(b.name));
  if(sort==='priceAsc')  list.sort((a,b)=>a.price-b.price);
  if(sort==='priceDesc') list.sort((a,b)=>b.price-a.price);

  const admin   = PHP_IS_ADMIN;
  const canEdit = admin && editMode;

  $('productRows').innerHTML = list.map(p=>`
    <tr draggable="true" data-id="${p.id}">
      <td>
        <div class="inline-edit" contenteditable="${canEdit}"
          ${canEdit?`onblur="saveInlineName(${p.id},this.textContent)"`:''}
          style="${canEdit?'outline:2px dashed #db72b0;border-radius:4px;padding:2px 6px;min-width:60px;':''}"
        >${p.name}</div>
      </td>
      <td>
        ${canEdit
          ? `<input type="number" step="0.01" min="0" class="price-edit-input"
               value="${p.price.toFixed(2)}"
               onchange="saveInlinePrice(${p.id},this.value)"
               style="width:80px;padding:4px 6px;border:2px solid #db72b0;border-radius:6px;font-size:14px;text-align:right;">`
          : `<span>$${p.price.toFixed(2)}</span>`
        }
      </td>
      <td><input type="number" class="qty-input" value="${p.qty}" min="1" max="10"
            ${canEdit?`onchange="saveInlineQty(${p.id},this.value)"`:''} /></td>
      <td><div class="image-container">
        <img src="${p.image}" alt="${p.name}" class="product-thumb">
        <button class="add-overlay-btn" onclick="addProductToCart(${p.id},this)">🛒 Add</button>
      </div></td>
      ${admin?`<td><div class="edit-actions">
        <button class="mini-btn mini-edit" onclick="openEditModal(${p.id})">✏️ Edit</button>
        <button class="mini-btn mini-del"  onclick="askDelete(${p.id})">🗑️ Del</button>
      </div></td>`:'<td></td>'}
    </tr>`).join('');
  attachDrag();
}

function attachDrag(){
  document.querySelectorAll('tr[draggable="true"]').forEach(row=>{
    row.addEventListener('dragstart',e=>{
      const id   = parseInt(row.dataset.id||'0');
      const prod = data.products.find(x=>x.id===id);
      if(!prod) return;
      e.dataTransfer.setData('text/plain', JSON.stringify({name:prod.name,price:prod.price,qty:prod.qty,subtotal:prod.price*prod.qty}));
      e.dataTransfer.effectAllowed='copy';
    });
  });
}

function addProductToCart(id,btn){ const p=data.products.find(x=>x.id===id); addToCartFromOverlay(p.name,p.price,btn); }

function addProductPrompt(){
  const name  = prompt('Product name?'); if(!name) return;
  const price = parseFloat(prompt('Price (e.g. 9.99)?')||'0');
  const image = prompt('Image URL?')||'';
  const qty   = parseInt(prompt('Default qty?','1')||'1');
  data.products.unshift({id:Date.now(), name, price:isNaN(price)?0:price, qty:isNaN(qty)?1:qty, image});
  saveAll(); renderProducts(); toast('Product added ✅');
}

function openEditModal(id){
  const p=data.products.find(x=>x.id===id); if(!p) return;
  editingId=id;
  $('editName').value=p.name; $('editPrice').value=p.price;
  $('editImage').value=p.image; $('editQty').value=p.qty;
  $('editModal').classList.add('active');
}
function closeEditModal(){ $('editModal').classList.remove('active'); editingId=null; }
function saveProductEdit(e){
  e.preventDefault();
  const p=data.products.find(x=>x.id===editingId); if(!p) return;
  p.name=$('editName').value.trim();
  p.price=parseFloat($('editPrice').value)||0;
  p.image=$('editImage').value.trim();
  p.qty=parseInt($('editQty').value)||1;
  saveAll(); closeEditModal(); renderProducts(); toast('Product saved ✅');
}

function saveInlineName(id,val){
  const p=data.products.find(x=>x.id===id); if(!p)return;
  p.name=val.trim(); saveAll(); toast('Name saved ✅');
}
function saveInlinePrice(id,val){
  const p=data.products.find(x=>x.id===id); if(!p)return;
  const price=parseFloat(val);
  if(isNaN(price)||price<0){ toast('Invalid price ❌'); return; }
  p.price=price; saveAll(); toast('Price updated to $'+price.toFixed(2)+' ✅');
}
function saveInlineQty(id,val){
  const p=data.products.find(x=>x.id===id); if(!p)return;
  p.qty=parseInt(val)||1; saveAll(); toast('Qty saved ✅');
}

// ── Edit Mode toggle ──────────────────────────────────────────
function toggleEditMode(){
  if(!PHP_IS_ADMIN){ toast('⚠️ Admin login required'); return; }
  editMode = !editMode;
  const onLabel  = '✅ Edit Mode ON';
  const offLabel = '✏️ Edit Mode';
  if($('editToggleBtn')) $('editToggleBtn').textContent = editMode ? onLabel : offLabel;
  renderProducts();
  toast(editMode ? '✏️ Edit mode ON — change prices, names, qty directly!' : '👁️ Edit mode OFF');
}

function askDelete(id){ deleteId=id; $('confirmText').textContent='Delete this product permanently?'; $('confirmModal').classList.add('active'); }
function closeConfirmModal(){ $('confirmModal').classList.remove('active'); deleteId=null; }
function confirmDelete(){ data.products=data.products.filter(p=>p.id!==deleteId); saveAll(); renderProducts(); closeConfirmModal(); toast('Product deleted'); }

// ── Drag-to-cart drops ────────────────────────────────────────
function wireDrops(){
  [$('cartCount'),$('cartModal'),document.querySelector('.table-container')].forEach(el=>{
    if(!el) return;
    el.addEventListener('dragover',e=>{ e.preventDefault(); e.dataTransfer.dropEffect='copy'; });
    el.addEventListener('drop',e=>{
      e.preventDefault();
      const json=e.dataTransfer.getData('text/plain'); if(!json)return;
      try{
        const d=JSON.parse(json);
        if(d.action==='remove'){
          const i=cart.findIndex(x=>x.name===d.name&&x.price===d.price);
          if(i!==-1){ cart.splice(i,1); saveAll(); updateCartCount(); displayCart(); toast('Removed by drag'); }
        } else {
          const ex=cart.find(x=>x.name===d.name&&x.price===d.price);
          if(ex){ ex.qty+=d.qty; ex.subtotal=ex.price*ex.qty; } else cart.push(d);
          saveAll(); updateCartCount(); displayCart(); toast('Drag added ✅');
        }
      }catch(err){}
    });
  });
}

// ── Init ──────────────────────────────────────────────────────
function init(){
  // PHP session already guards this page — always show products
  $('productsSection').style.display='block';
  $('loginRequired').style.display='none';

  $('pageTitle').textContent       = data.page.title;
  $('pageSub').textContent         = data.page.sub;
  $('productsHeading').textContent = data.page.heading;
  $('footerText').innerHTML        = data.page.footer;

  renderUserDropdown();
  applyAdminState();
  renderProducts();
  updateCartCount();
  wireDrops();
}

window.addEventListener('click',e=>{
  if(e.target.classList.contains('cart-modal'))    $('cartModal').classList.remove('active');
  if(e.target.classList.contains('edit-modal'))    closeEditModal();
  if(e.target.classList.contains('confirm-modal')) closeConfirmModal();
});

init();

// ── Wallpaper slideshow with fade ─────────────────────────────
const wallpapers = [
  'https://i.pinimg.com/736x/df/92/41/df92419cbd099edd261fcf37688633bc.jpg',
  'https://i.pinimg.com/736x/a7/48/62/a7486203a0b11b00c56cb61787c9085b.jpg',
  'https://i.pinimg.com/1200x/ac/c1/49/acc149785c2532c30c06a2bdb0a2129a.jpg',
  'https://i.pinimg.com/736x/df/92/41/df92419cbd099edd261fcf37688633bc.jpg',
  'https://i.pinimg.com/736x/c4/3c/48/c43c487ac1c5a3fa2c0eccbb7e902b8e.jpg'
];
let wallpaperIndex = 0;

const bg = document.createElement('div');
bg.style.cssText = `
  position: fixed;
  inset: 0;
  z-index: -1;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  transition: opacity 0.8s ease-in-out;
`;
document.body.appendChild(bg);

function changeWallpaper() {
  wallpaperIndex = (wallpaperIndex + 1) % wallpapers.length;
  bg.style.opacity = '0';
  setTimeout(() => {
    bg.style.backgroundImage = `url('${wallpapers[wallpaperIndex]}')`;
    bg.style.opacity = '1';
  }, 800);
}

bg.style.backgroundImage = `url('${wallpapers[0]}')`;
bg.style.opacity = '1';
setInterval(changeWallpaper, 3000);
</script>
</body>
</html>
