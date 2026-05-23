<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EventReservation</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
:root {
  --bg: #07070f;
  --surface: #10101a;
  --card: #161620;
  --border: #252535;
  --accent: #6c63ff;
  --accent-glow: rgba(108,99,255,.25);
  --red: #ff6b6b;
  --green: #4ade80;
  --yellow: #fbbf24;
  --text: #eeeeff;
  --muted: #5c5c7a;
  --r: 12px;
}
*{box-sizing:border-box;margin:0;padding:0}
body{background:var(--bg);color:var(--text);font-family:'DM Sans',sans-serif;min-height:100vh}

nav{
  position:sticky;top:0;z-index:200;
  background:rgba(7,7,15,.9);backdrop-filter:blur(20px);
  border-bottom:1px solid var(--border);
  padding:0 2rem;height:60px;
  display:flex;align-items:center;justify-content:space-between;
}
.logo{font-family:'Syne',sans-serif;font-weight:800;font-size:1.2rem;
  background:linear-gradient(135deg,#6c63ff,#a78bfa);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent}
.nav-right{display:flex;gap:.6rem;align-items:center}
.user-badge{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:.3rem .9rem;font-size:.8rem;color:var(--muted)}
.user-badge span{color:var(--accent);font-weight:600}
.logout-btn{background:transparent;border:1px solid var(--border);color:var(--muted);padding:.35rem .8rem;border-radius:6px;cursor:pointer;font-size:.8rem;transition:.2s}
.logout-btn:hover{border-color:var(--red);color:var(--red)}

/* AUTH */
#page-auth{min-height:calc(100vh - 60px);display:flex;align-items:center;justify-content:center}
#page-app{display:none}

.auth-box{background:var(--card);border:1px solid var(--border);border-radius:20px;padding:2.5rem;width:100%;max-width:420px;box-shadow:0 0 60px rgba(108,99,255,.08)}
.auth-tabs{display:flex;gap:0;margin-bottom:2rem;background:var(--surface);border-radius:8px;padding:4px}
.auth-tab{flex:1;padding:.6rem;border:none;background:transparent;color:var(--muted);cursor:pointer;border-radius:6px;font-family:'DM Sans',sans-serif;font-size:.9rem;transition:.2s}
.auth-tab.active{background:var(--accent);color:#fff;font-weight:500}

.form-group{margin-bottom:1rem}
.form-group label{display:block;font-size:.8rem;color:var(--muted);margin-bottom:.4rem;text-transform:uppercase;letter-spacing:.5px}
.form-group input,.form-group select{width:100%;padding:.75rem 1rem;background:var(--surface);border:1px solid var(--border);border-radius:8px;color:var(--text);font-family:'DM Sans',sans-serif;font-size:.95rem;transition:.2s;outline:none}
.form-group input:focus,.form-group select:focus{border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-glow)}
.form-group select option{background:var(--surface)}

.btn{width:100%;padding:.8rem;border:none;border-radius:8px;background:var(--accent);color:#fff;font-family:'Syne',sans-serif;font-size:.95rem;font-weight:700;cursor:pointer;transition:.2s;letter-spacing:.3px}
.btn:hover{background:#5a52e0;transform:translateY(-1px)}
.btn.btn-sm{width:auto;padding:.4rem .9rem;font-size:.8rem;border-radius:6px}
.btn.btn-danger{background:var(--red)}.btn.btn-danger:hover{background:#e05555}
.btn.btn-green{background:#16a34a}.btn.btn-green:hover{background:#15803d}
.btn.btn-outline{background:transparent;border:1px solid var(--border);color:var(--muted)}
.btn.btn-outline:hover{border-color:var(--accent);color:var(--accent)}

.msg{margin-top:.8rem;padding:.6rem .9rem;border-radius:8px;font-size:.85rem;text-align:center;min-height:36px}
.msg.error{background:rgba(255,107,107,.1);color:var(--red);border:1px solid rgba(255,107,107,.2)}
.msg.success{background:rgba(74,222,128,.1);color:var(--green);border:1px solid rgba(74,222,128,.2)}

/* APP */
.container{max-width:1100px;margin:0 auto;padding:2rem 1.5rem}
.main-tabs{display:flex;gap:.5rem;margin-bottom:1.5rem;flex-wrap:wrap}
.main-tab{padding:.5rem 1.2rem;border:1px solid var(--border);border-radius:20px;background:transparent;color:var(--muted);cursor:pointer;font-family:'DM Sans',sans-serif;font-size:.9rem;transition:.2s}
.main-tab.active{background:var(--accent);border-color:var(--accent);color:#fff}

/* SECTIONS */
.tab-section{display:none}.tab-section.active{display:block}

/* STATS */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:2rem}
.stat-card{background:var(--card);border:1px solid var(--border);border-radius:var(--r);padding:1.2rem;display:flex;flex-direction:column;gap:.4rem}
.stat-label{font-size:.75rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px}
.stat-value{font-family:'Syne',sans-serif;font-size:2rem;font-weight:700}
.c-accent{color:var(--accent)}.c-green{color:var(--green)}.c-red{color:var(--red)}.c-yellow{color:var(--yellow)}

/* TABLE */
.table-wrap{background:var(--card);border:1px solid var(--border);border-radius:var(--r);overflow:hidden}
.table-header{padding:1rem 1.2rem;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem}
.table-header h3{font-family:'Syne',sans-serif;font-size:1rem;font-weight:700}
table{width:100%;border-collapse:collapse}
th{padding:.7rem 1rem;text-align:left;font-size:.75rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid var(--border)}
td{padding:.75rem 1rem;font-size:.9rem;border-bottom:1px solid rgba(255,255,255,.04)}
tr:last-child td{border-bottom:none}
tr:hover td{background:rgba(108,99,255,.04)}

.badge{display:inline-block;padding:.25rem .65rem;border-radius:20px;font-size:.75rem;font-weight:600}
.badge.en_attente{background:rgba(251,191,36,.1);color:var(--yellow);border:1px solid rgba(251,191,36,.2)}
.badge.confirme{background:rgba(74,222,128,.1);color:var(--green);border:1px solid rgba(74,222,128,.2)}
.badge.annule{background:rgba(255,107,107,.1);color:var(--red);border:1px solid rgba(255,107,107,.2)}
.badge.organisateur{background:rgba(108,99,255,.1);color:var(--accent);border:1px solid rgba(108,99,255,.2)}
.badge.utilisateur{background:rgba(255,255,255,.05);color:var(--muted);border:1px solid var(--border)}

/* FORM CARD */
.form-card{background:var(--card);border:1px solid var(--border);border-radius:var(--r);padding:1.5rem;margin-bottom:1.5rem}
.form-card h3{font-family:'Syne',sans-serif;font-size:1rem;margin-bottom:1rem;color:var(--accent)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
@media(max-width:600px){.form-row{grid-template-columns:1fr}}
.btn-row{display:flex;gap:.5rem;justify-content:flex-end;margin-top:.8rem}

/* SORT */
.sort-bar{display:flex;gap:.5rem;align-items:center;flex-wrap:wrap}
.sort-bar select{padding:.35rem .7rem;background:var(--surface);border:1px solid var(--border);border-radius:6px;color:var(--text);font-size:.85rem;outline:none}

/* LOADER */
.loader{text-align:center;padding:3rem;color:var(--muted);font-size:.9rem}
.spinner{width:28px;height:28px;border:3px solid var(--border);border-top-color:var(--accent);border-radius:50%;animation:spin .7s linear infinite;margin:0 auto .8rem}
@keyframes spin{to{transform:rotate(360deg)}}

/* PAGINATION */
.pagination{display:flex;gap:.4rem;justify-content:center;margin-top:1rem;padding-bottom:1rem}
.page-btn{padding:.4rem .8rem;border:1px solid var(--border);border-radius:6px;background:transparent;color:var(--muted);cursor:pointer;font-size:.85rem;transition:.2s}
.page-btn:hover,.page-btn.active{background:var(--accent);border-color:var(--accent);color:#fff}

/* WELCOME BANNER */
.welcome-banner{
  background:linear-gradient(135deg,rgba(108,99,255,.15),rgba(167,139,250,.08));
  border:1px solid rgba(108,99,255,.2);border-radius:var(--r);
  padding:1.5rem 2rem;margin-bottom:1.5rem;
  display:flex;align-items:center;gap:1rem;flex-wrap:wrap
}
.welcome-banner h2{font-family:'Syne',sans-serif;font-size:1.3rem;font-weight:700}
.welcome-banner p{color:var(--muted);font-size:.9rem;margin-top:.2rem}
</style>
</head>
<body>

<nav>
  <div class="logo">Event<span style="background:linear-gradient(135deg,#a78bfa,#6c63ff);-webkit-background-clip:text;-webkit-text-fill-color:transparent">Resa</span></div>
  <div class="nav-right" id="nav-user" style="display:none">
    <div class="user-badge">👤 <span id="nav-nom"></span> &nbsp;|&nbsp; <span id="nav-role-badge"></span></div>
    <button class="logout-btn" onclick="logout()">Déconnexion</button>
  </div>
</nav>

<!-- ════════════ AUTH PAGE ════════════ -->
<div id="page-auth">
  <div class="auth-box">
    <div class="auth-tabs">
      <button class="auth-tab active" onclick="switchAuth('login')">Connexion</button>
      <button class="auth-tab" onclick="switchAuth('register')">Inscription</button>
    </div>
    <div id="login-form">
      <div class="form-group"><label>Email</label><input type="email" id="l-email" placeholder="email@exemple.com"></div>
      <div class="form-group"><label>Mot de passe</label><input type="password" id="l-pass" placeholder="••••••••"></div>
      <button class="btn" onclick="doLogin()">Se connecter</button>
      <div id="login-msg" class="msg"></div>
    </div>
    <div id="register-form" style="display:none">
      <div class="form-group"><label>Nom</label><input type="text" id="r-nom" placeholder="Votre nom"></div>
      <div class="form-group"><label>Email</label><input type="email" id="r-email" placeholder="email@exemple.com"></div>
      <div class="form-group"><label>Mot de passe</label><input type="password" id="r-pass" placeholder="••••••••"></div>
      <div class="form-group"><label>Rôle</label>
        <select id="r-role">
          <option value="utilisateur">Utilisateur</option>
          <option value="organisateur">Organisateur</option>
        </select>
      </div>
      <button class="btn" onclick="doRegister()">S'inscrire</button>
      <div id="register-msg" class="msg"></div>
    </div>
  </div>
</div>

<!-- ════════════ APP PAGE ════════════ -->
<div id="page-app">
  <div class="container">

    <!-- WELCOME -->
    <div class="welcome-banner">
      <div style="font-size:2.5rem">🎟️</div>
      <div>
        <h2>Bienvenue, <span id="welcome-nom" style="color:var(--accent)"></span> !</h2>
        <p id="welcome-desc"></p>
      </div>
    </div>

    <!-- TABS — communes -->
    <div class="main-tabs" id="main-tabs">
      <button class="main-tab active" onclick="showTab('dashboard')">📊 Dashboard</button>
      <button class="main-tab" onclick="showTab('evenements')">🎪 Événements</button>
      <button class="main-tab" onclick="showTab('reservations')">🎟️ Réservations</button>
      <button class="main-tab" onclick="showTab('mes-resa')">👤 Mes réservations</button>
      <!-- Tab organisateur uniquement -->
      <button class="main-tab" id="tab-gestion-btn" style="display:none" onclick="showTab('gestion')">⚙️ Gestion</button>
    </div>

    <!-- ── DASHBOARD ── -->
    <div id="tab-dashboard" class="tab-section active">
      <div class="stats-grid" id="stats-grid">
        <div class="loader"><div class="spinner"></div>Chargement...</div>
      </div>
    </div>

    <!-- ── ÉVÉNEMENTS ── -->
    <div id="tab-evenements" class="tab-section">
      <div class="table-wrap">
        <div class="table-header">
          <h3>🎪 Tous les événements</h3>
          <button class="btn btn-sm btn-outline" onclick="loadEvenements()">🔄 Actualiser</button>
        </div>
        <div id="evenements-body"><div class="loader"><div class="spinner"></div>Chargement...</div></div>
      </div>
    </div>

    <!-- ── RÉSERVATIONS ── -->
    <div id="tab-reservations" class="tab-section">
      <div class="form-card">
        <h3>➕ Nouvelle réservation</h3>
        <div class="form-row">
          <div class="form-group" style="margin:0"><label>Événement</label>
            <select id="resa-event-id"><option value="">— Choisir —</option></select>
          </div>
          <div class="form-group" style="margin:0"><label>Date de réservation</label>
            <input type="datetime-local" id="resa-date">
          </div>
        </div>
        <div class="btn-row"><button class="btn btn-sm" onclick="creerReservation()">Réserver maintenant</button></div>
        <div id="resa-msg" class="msg"></div>
      </div>
      <div class="table-wrap">
        <div class="table-header">
          <h3>🎟️ Toutes les réservations</h3>
          <div class="sort-bar">
            <select id="sort-field" onchange="loadReservations()">
              <option value="date_reservation">Trier par date</option>
              <option value="statut">Trier par statut</option>
            </select>
            <select id="sort-order" onchange="loadReservations()">
              <option value="asc">Croissant</option>
              <option value="desc">Décroissant</option>
            </select>
          </div>
        </div>
        <div id="reservations-body"><div class="loader"><div class="spinner"></div>Chargement...</div></div>
        <div class="pagination" id="resa-pagination"></div>
      </div>
    </div>

    <!-- ── MES RÉSERVATIONS ── -->
    <div id="tab-mes-resa" class="tab-section">
      <div class="table-wrap">
        <div class="table-header">
          <h3>👤 Mes réservations</h3>
          <button class="btn btn-sm btn-outline" onclick="loadMesReservations()">🔄 Actualiser</button>
        </div>
        <div id="mes-resa-body"><div class="loader"><div class="spinner"></div>Chargement...</div></div>
      </div>
    </div>

    <!-- ── GESTION (organisateur seulement) ── -->
    <div id="tab-gestion" class="tab-section">
      <div class="form-card">
        <h3>➕ Créer un nouvel événement</h3>
        <div class="form-row">
          <div class="form-group" style="margin:0"><label>Titre</label><input type="text" id="ev-titre" placeholder="Nom de l'événement"></div>
          <div class="form-group" style="margin:0"><label>Lieu</label><input type="text" id="ev-lieu" placeholder="Ville, salle..."></div>
        </div>
        <div class="form-row" style="margin-top:.8rem">
          <div class="form-group" style="margin:0"><label>Date</label><input type="datetime-local" id="ev-date"></div>
          <div class="form-group" style="margin:0"><label>Places disponibles</label><input type="number" id="ev-places" placeholder="100" min="1"></div>
        </div>
        <div class="btn-row"><button class="btn btn-sm" onclick="creerEvenement()">✅ Créer l'événement</button></div>
        <div id="ev-msg" class="msg"></div>
      </div>
      <div class="table-wrap">
        <div class="table-header">
          <h3>⚙️ Gérer les réservations</h3>
          <button class="btn btn-sm btn-outline" onclick="loadGestion()">🔄 Actualiser</button>
        </div>
        <div id="gestion-body"><div class="loader"><div class="spinner"></div>Chargement...</div></div>
      </div>
    </div>

  </div>
</div>

<script>
const API = '/api';
let token = localStorage.getItem('token');
let user  = JSON.parse(localStorage.getItem('user') || 'null');

// ── HELPERS ──────────────────────────────────────────────────
async function api(method, path, body = null) {
  const opts = { method, headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' } };
  if (token) opts.headers['Authorization'] = 'Bearer ' + token;
  if (body)  opts.body = JSON.stringify(body);
  const r = await fetch(API + path, opts);
  const data = await r.json().catch(() => ({}));
  return { ok: r.ok, status: r.status, data };
}

function showMsg(id, text, type = 'error') {
  const el = document.getElementById(id);
  if (!el) return;
  el.className = 'msg ' + type;
  el.textContent = text;
  setTimeout(() => { el.textContent = ''; el.className = 'msg'; }, 5000);
}

function badge(s) {
  const labels = { en_attente: '⏳ En attente', confirme: '✅ Confirmé', annule: '❌ Annulé' };
  return `<span class="badge ${s}">${labels[s] || s}</span>`;
}

function loader(id) {
  document.getElementById(id).innerHTML = '<div class="loader"><div class="spinner"></div>Chargement...</div>';
}

// ── AUTH ─────────────────────────────────────────────────────
function switchAuth(tab) {
  document.getElementById('login-form').style.display    = tab === 'login'    ? '' : 'none';
  document.getElementById('register-form').style.display = tab === 'register' ? '' : 'none';
  document.querySelectorAll('.auth-tab').forEach((b, i) => b.classList.toggle('active', i === (tab === 'login' ? 0 : 1)));
}

async function doLogin() {
  const email = document.getElementById('l-email').value.trim();
  const pass  = document.getElementById('l-pass').value;
  if (!email || !pass) return showMsg('login-msg', 'Veuillez remplir tous les champs');
  const { ok, data } = await api('POST', '/login', { email, mot_de_passe: pass });
  if (!ok) return showMsg('login-msg', data.message || 'Identifiants incorrects');
  saveSession(data.token, data.user);
}

async function doRegister() {
  const { ok, data } = await api('POST', '/register', {
    nom: document.getElementById('r-nom').value.trim(),
    email: document.getElementById('r-email').value.trim(),
    mot_de_passe: document.getElementById('r-pass').value,
    role: document.getElementById('r-role').value,
  });
  if (!ok) return showMsg('register-msg', data.message || 'Erreur lors de l\'inscription');
  saveSession(data.token, data.user);
}

function saveSession(t, u) {
  token = t; user = u;
  localStorage.setItem('token', t);
  localStorage.setItem('user', JSON.stringify(u));
  enterApp();
}

function logout() {
  api('POST', '/logout');
  token = null; user = null;
  localStorage.clear();
  // retour à la page auth
  document.getElementById('page-app').style.display  = 'none';
  document.getElementById('page-auth').style.display = 'flex';
  document.getElementById('nav-user').style.display  = 'none';
  // reset form
  document.getElementById('l-email').value = '';
  document.getElementById('l-pass').value  = '';
}

function enterApp() {
  // cacher auth, montrer app
  document.getElementById('page-auth').style.display = 'none';
  document.getElementById('page-app').style.display  = 'block';
  document.getElementById('nav-user').style.display  = '';

  // infos utilisateur
  document.getElementById('nav-nom').textContent         = user.nom;
  document.getElementById('nav-role-badge').innerHTML    = `<span class="badge ${user.role}">${user.role}</span>`;
  document.getElementById('welcome-nom').textContent     = user.nom;

  const isOrg = user.role === 'organisateur';

  if (isOrg) {
    document.getElementById('welcome-desc').textContent  = 'Vous êtes connecté en tant qu\'organisateur. Vous pouvez gérer les événements et les réservations.';
    document.getElementById('tab-gestion-btn').style.display = '';
  } else {
    document.getElementById('welcome-desc').textContent  = 'Bienvenue ! Réservez des places pour les événements disponibles.';
    document.getElementById('tab-gestion-btn').style.display = 'none';
  }

  showTab('dashboard');
  loadDashboard();
  loadEvenementOptions();
}

// ── TABS ─────────────────────────────────────────────────────
const tabNames = ['dashboard', 'evenements', 'reservations', 'mes-resa', 'gestion'];

function showTab(name) {
  // boutons
  document.querySelectorAll('.main-tab').forEach(b => {
    const fn = b.getAttribute('onclick') || '';
    b.classList.toggle('active', fn.includes(`'${name}'`));
  });
  // sections
  tabNames.forEach(t => {
    const el = document.getElementById('tab-' + t);
    if (el) el.classList.toggle('active', t === name);
  });
  // charger les données
  if (name === 'dashboard')    loadDashboard();
  if (name === 'evenements')   loadEvenements();
  if (name === 'reservations') loadReservations();
  if (name === 'mes-resa')     loadMesReservations();
  if (name === 'gestion')      loadGestion();
}

// ── DASHBOARD ────────────────────────────────────────────────
async function loadDashboard() {
  const { ok, data } = await api('GET', '/dashboard');
  if (!ok) return;
  document.getElementById('stats-grid').innerHTML = `
    <div class="stat-card"><div class="stat-label">Total réservations</div><div class="stat-value c-accent">${data.total_reservations}</div></div>
    <div class="stat-card"><div class="stat-label">Confirmées</div><div class="stat-value c-green">${data.reservations_confirmees}</div></div>
    <div class="stat-card"><div class="stat-label">Annulées</div><div class="stat-value c-red">${data.reservations_annulees}</div></div>
    <div class="stat-card"><div class="stat-label">En attente</div><div class="stat-value c-yellow">${data.reservations_en_attente}</div></div>
    <div class="stat-card"><div class="stat-label">Places disponibles</div><div class="stat-value">${data.places_disponibles}</div></div>
  `;
}

// ── ÉVÉNEMENTS ───────────────────────────────────────────────
async function loadEvenements() {
  loader('evenements-body');
  const { ok, data } = await api('GET', '/evenements');
  if (!ok) return;
  const rows = (data.data || []).map(e => `
    <tr>
      <td><strong>${e.titre}</strong></td>
      <td>${new Date(e.date).toLocaleDateString('fr-FR', {day:'2-digit',month:'short',year:'numeric'})}</td>
      <td>${e.lieu}</td>
      <td><span style="color:var(--green);font-weight:600">${e.places_disponibles} places</span></td>
      <td>${e.organisateur?.nom || '—'}</td>
    </tr>`).join('');
  document.getElementById('evenements-body').innerHTML = `
    <table>
      <thead><tr><th>Titre</th><th>Date</th><th>Lieu</th><th>Places</th><th>Organisateur</th></tr></thead>
      <tbody>${rows || '<tr><td colspan="5" style="text-align:center;color:var(--muted);padding:2rem">Aucun événement</td></tr>'}</tbody>
    </table>`;
}

async function loadEvenementOptions() {
  const { ok, data } = await api('GET', '/evenements');
  if (!ok) return;
  const sel = document.getElementById('resa-event-id');
  sel.innerHTML = '<option value="">— Choisir un événement —</option>' +
    (data.data || []).map(e => `<option value="${e.id}">${e.titre} — ${e.lieu}</option>`).join('');
}

// ── RÉSERVATIONS ─────────────────────────────────────────────
async function loadReservations(page = 1) {
  loader('reservations-body');
  const sort  = document.getElementById('sort-field').value;
  const order = document.getElementById('sort-order').value;
  const { ok, data } = await api('GET', `/reservations?sort=${sort}&order=${order}&page=${page}`);
  if (!ok) return;
  const rows = (data.data || []).map(r => `
    <tr>
      <td>#${r.id}</td>
      <td>${r.evenement?.titre || '—'}</td>
      <td>${new Date(r.date_reservation).toLocaleDateString('fr-FR')}</td>
      <td>${badge(r.statut)}</td>
    </tr>`).join('');
  document.getElementById('reservations-body').innerHTML = `
    <table>
      <thead><tr><th>ID</th><th>Événement</th><th>Date</th><th>Statut</th></tr></thead>
      <tbody>${rows || '<tr><td colspan="4" style="text-align:center;color:var(--muted);padding:2rem">Aucune réservation</td></tr>'}</tbody>
    </table>`;
  // pagination
  const last = data.last_page || 1;
  let pages = '';
  for (let i = 1; i <= last; i++) pages += `<button class="page-btn ${i===page?'active':''}" onclick="loadReservations(${i})">${i}</button>`;
  document.getElementById('resa-pagination').innerHTML = pages;
}

async function creerReservation() {
  const evId = document.getElementById('resa-event-id').value;
  const date = document.getElementById('resa-date').value;
  if (!evId) return showMsg('resa-msg', 'Veuillez choisir un événement');
  if (!date) return showMsg('resa-msg', 'Veuillez choisir une date');
  const { ok, data } = await api('POST', '/reservations', {
    evenement_id: parseInt(evId),
    date_reservation: date.replace('T', ' ') + ':00',
  });
  if (!ok) return showMsg('resa-msg', JSON.stringify(data.errors || data.message));
  showMsg('resa-msg', '✅ Réservation créée avec succès !', 'success');
  loadReservations();
  loadDashboard();
}

// ── MES RÉSERVATIONS ─────────────────────────────────────────
async function loadMesReservations() {
  loader('mes-resa-body');
  const { ok, data } = await api('GET', '/mes-reservations');
  if (!ok) return;
  const rows = (Array.isArray(data) ? data : []).map(r => `
    <tr>
      <td>#${r.id}</td>
      <td><strong>${r.evenement?.titre || '—'}</strong></td>
      <td>${r.evenement?.lieu || '—'}</td>
      <td>${r.evenement?.date ? new Date(r.evenement.date).toLocaleDateString('fr-FR') : '—'}</td>
      <td>${badge(r.statut)}</td>
    </tr>`).join('');
  document.getElementById('mes-resa-body').innerHTML = `
    <table>
      <thead><tr><th>ID</th><th>Événement</th><th>Lieu</th><th>Date</th><th>Statut</th></tr></thead>
      <tbody>${rows || '<tr><td colspan="5" style="text-align:center;color:var(--muted);padding:2rem">Aucune réservation pour le moment</td></tr>'}</tbody>
    </table>`;
}

// ── GESTION (organisateur) ────────────────────────────────────
async function loadGestion() {
  loader('gestion-body');
  const { ok, data } = await api('GET', '/reservations');
  if (!ok) return;
  const rows = (data.data || []).map(r => `
    <tr>
      <td>#${r.id}</td>
      <td>${r.evenement?.titre || '—'}</td>
      <td>${badge(r.statut)}</td>
      <td>
        <div style="display:flex;gap:.4rem;flex-wrap:wrap">
          <button class="btn btn-sm btn-green" onclick="changerStatut(${r.id},'confirme')">✅ Confirmer</button>
          <button class="btn btn-sm btn-danger" onclick="changerStatut(${r.id},'annule')">❌ Annuler</button>
        </div>
      </td>
    </tr>`).join('');
  document.getElementById('gestion-body').innerHTML = `
    <table>
      <thead><tr><th>ID</th><th>Événement</th><th>Statut actuel</th><th>Actions</th></tr></thead>
      <tbody>${rows || '<tr><td colspan="4" style="text-align:center;color:var(--muted);padding:2rem">Aucune réservation</td></tr>'}</tbody>
    </table>`;
}

async function changerStatut(id, statut) {
  const { ok } = await api('PUT', `/reservations/${id}/statut`, { statut });
  if (ok) { loadGestion(); loadDashboard(); }
}

async function creerEvenement() {
  const { ok, data } = await api('POST', '/evenements', {
    titre: document.getElementById('ev-titre').value.trim(),
    lieu:  document.getElementById('ev-lieu').value.trim(),
    date:  document.getElementById('ev-date').value.replace('T', ' ') + ':00',
    places_disponibles: parseInt(document.getElementById('ev-places').value),
  });
  if (!ok) return showMsg('ev-msg', JSON.stringify(data.errors || data.message));
  showMsg('ev-msg', '✅ Événement créé avec succès !', 'success');
  document.getElementById('ev-titre').value = '';
  document.getElementById('ev-lieu').value  = '';
  document.getElementById('ev-date').value  = '';
  document.getElementById('ev-places').value = '';
  loadEvenementOptions();
}

// ── INIT ─────────────────────────────────────────────────────
if (token && user) {
  enterApp();
}
</script>
</body>
</html>
