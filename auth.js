// ============================================================
//  auth.js  –  Cozy Crafts shared auth helper
//  Include this in EVERY page:  <script src="auth.js"></script>
//  Place the call to  initAuth()  at the END of each page's
//  DOMContentLoaded handler (or just before </body>).
// ============================================================

const AUTH_KEY   = 'cozyCrafts_auth_v1';
const LOGIN_KEY  = 'isLoggedIn';
const USER_KEY   = 'currentUsername';

const ADMIN_USER = 'admin';
const ADMIN_PASS = 'admin123';

// ── read state ───────────────────────────────────────────────
function isLoggedIn()  { return localStorage.getItem(LOGIN_KEY) === 'true'; }
function isAdmin()     { return localStorage.getItem(AUTH_KEY)  === 'admin'; }
function getUsername() { return localStorage.getItem(USER_KEY)  || ''; }

// ── write state ──────────────────────────────────────────────
function doLogin(emailOrUser, password) {
  if (!emailOrUser || !password) return { ok: false, msg: 'Please fill in all fields. 💕' };

  const username = emailOrUser.includes('@') ? emailOrUser.split('@')[0] : emailOrUser;

  if (emailOrUser === ADMIN_USER && password === ADMIN_PASS) {
    localStorage.setItem(LOGIN_KEY, 'true');
    localStorage.setItem(AUTH_KEY,  'admin');
    localStorage.setItem(USER_KEY,  username);
    return { ok: true, admin: true, username };
  }

  // any other credentials = regular user
  localStorage.setItem(LOGIN_KEY, 'true');
  localStorage.removeItem(AUTH_KEY);
  localStorage.setItem(USER_KEY, username);
  return { ok: true, admin: false, username };
}

function doLogout() {
  localStorage.removeItem(LOGIN_KEY);
  localStorage.removeItem(AUTH_KEY);
  localStorage.removeItem(USER_KEY);
}

// ── UI helper – call this on every page ──────────────────────
// Looks for an element with id="loginContainer" and renders
// either the login/signup links or the username + logout button.
function initAuth(opts = {}) {
  const container = document.getElementById('loginContainer');
  if (!container) return;

  if (isLoggedIn()) {
    const adminBadge = isAdmin() ? ' <span style="background:#db72b0;color:#fff;font-size:11px;padding:2px 7px;border-radius:20px;margin-left:4px;">ADMIN</span>' : '';
    container.innerHTML = `
      <span class="user-info">👤 ${getUsername()}${adminBadge}</span>
      <a href="#" class="logout-btn" onclick="handleLogout(event)">🚪 Logout</a>
    `;
  } else {
    container.innerHTML = `
      <a href="#" onclick="handleShowLogin(event)">🔐 Login</a>
      <a href="signup.html">📝 Sign Up</a>
    `;
  }

  // wire logout from nav (some pages have a separate logout btn)
  document.querySelectorAll('[data-logout]').forEach(el => {
    el.addEventListener('click', e => { e.preventDefault(); handleLogout(e); });
  });
}

// ── event handlers (global so inline onclick= works) ─────────
function handleLogout(e) {
  if (e) e.preventDefault();
  doLogout();
  alert('👋 You have been logged out. Come back soon!');
  // stay on same page, just refresh UI
  initAuth();
  // if products.html, hide products and show login wall
  const ps = document.getElementById('productsSection');
  const lr = document.getElementById('loginRequired');
  if (ps) ps.style.display = 'none';
  if (lr) lr.style.display = 'block';
  // hide admin bar
  const ab = document.getElementById('adminBar');
  if (ab) ab.style.display = 'none';
}

function handleShowLogin(e) {
  if (e) e.preventDefault();
  const modal = document.getElementById('loginModal');
  if (modal) modal.style.display = 'block';
}

function handleHideLogin() {
  const modal = document.getElementById('loginModal');
  if (modal) modal.style.display = 'none';
}

// called by the Login button inside the modal
function handleLoginSubmit() {
  const email    = (document.getElementById('loginEmail')    || {}).value || '';
  const password = (document.getElementById('loginPassword') || {}).value || '';

  const result = doLogin(email.trim(), password);
  if (!result.ok) { alert(result.msg); return; }

  alert(`✅ Welcome${result.admin ? ', Admin' : ' back'}, ${result.username}! 💖`);
  handleHideLogin();
  initAuth();

  // if on products page, show products
  const ps = document.getElementById('productsSection');
  const lr = document.getElementById('loginRequired');
  if (ps && lr) {
    ps.style.display = 'block';
    lr.style.display = 'none';
  }

  // refresh admin bar on products page
  if (typeof applyAdminState === 'function') applyAdminState();
  if (typeof renderProducts  === 'function') renderProducts();

  const form = document.getElementById('loginForm');
  if (form) form.reset();
}
