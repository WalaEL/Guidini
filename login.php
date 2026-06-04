<?php
// login.php
require_once 'includes/session.php';

if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin/dashboard.php' : 'menu.php'));
    exit;
}

$mode     = $_GET['mode']     ?? 'client'; // 'client' ou 'admin'
$redirect = $_GET['redirect'] ?? 'menu.php';
$msg      = $_GET['msg']      ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion — Guidini</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
<style>
body{background:linear-gradient(135deg,#04418F,#3FAAD8);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
.login-wrap{width:100%;max-width:440px;}
.login-card{background:#fff;border-radius:26px;padding:44px;box-shadow:0 36px 72px rgba(0,0,0,.2);}
.back-link{display:inline-flex;align-items:center;gap:6px;color:rgba(255,255,255,.75);font-size:13px;font-weight:600;text-decoration:none;margin-bottom:18px;transition:color .2s;}
.back-link:hover{color:#fff;}
.login-logo{text-align:center;margin-bottom:24px;}
.login-logo h2{font-family:'Playfair Display',serif;font-size:26px;color:var(--navy);font-weight:900;}
.login-logo p{font-size:13px;color:var(--muted);margin-top:4px;}
.mode-tabs{display:flex;background:var(--gray);border-radius:12px;padding:4px;margin-bottom:24px;}
.mode-tab{flex:1;padding:9px;text-align:center;border-radius:9px;font-size:14px;font-weight:700;cursor:pointer;color:var(--muted);transition:all .2s;}
.mode-tab.active{background:var(--navy);color:#fff;}
.tab-panel{display:none;}
.tab-panel.active{display:block;animation:fadeUp .3s ease;}
.input-group{margin-bottom:16px;}
.input-group label{display:block;font-size:11px;font-weight:700;color:var(--navy);margin-bottom:5px;text-transform:uppercase;letter-spacing:.5px;}
.input-group input,.input-group select{width:100%;padding:13px 16px;border:1.5px solid var(--light);border-radius:12px;font-size:14px;font-family:'Nunito',sans-serif;outline:none;transition:border-color .2s;background:var(--gray);}
.input-group input:focus,.input-group select:focus{border-color:var(--navy);background:#fff;}
.btn-full{width:100%;padding:14px;border-radius:12px;font-size:15px;font-weight:800;border:none;cursor:pointer;transition:all .2s;margin-top:4px;}
.btn-navy{background:var(--navy);color:#fff;}
.btn-navy:hover{background:#033a7a;}
.btn-gold{background:var(--gold);color:var(--navy);}
.btn-gold:hover{background:#fcc94a;}
.divider{text-align:center;color:var(--muted);font-size:12px;margin:16px 0;position:relative;}
.divider::before,.divider::after{content:'';position:absolute;top:50%;width:42%;height:1px;background:var(--light);}
.divider::before{left:0;}.divider::after{right:0;}
.alert{padding:12px 16px;border-radius:10px;font-size:13px;font-weight:600;margin-bottom:16px;display:none;}
.alert-error{background:#fee;color:#c00;border:1px solid #fcc;}
.alert-success{background:#efe;color:#070;border:1px solid #cfc;}
.admin-badge{display:inline-flex;align-items:center;gap:8px;background:rgba(4,65,143,.07);color:var(--navy);border-radius:10px;padding:10px 16px;font-size:13px;font-weight:700;margin-bottom:20px;width:100%;}
.sub-link{font-size:12px;color:var(--muted);text-align:center;margin-top:14px;}
.sub-link a{color:var(--navy);font-weight:700;text-decoration:none;}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
</style>
</head>
<body>
<div class="login-wrap">
  <a href="index.php" class="back-link">← Retour à l'accueil</a>

  <div class="login-card">
    <div class="login-logo">
      <h2>✦ Guidini</h2>
      <p>Le Sahel Tunisien</p>
    </div>

    <!-- Onglets Client / Admin -->
    <div class="mode-tabs" id="modeTabs">
      <div class="mode-tab <?= $mode !== 'admin' ? 'active' : '' ?>" onclick="switchMode('client')">👤 Client</div>
      <div class="mode-tab <?= $mode === 'admin' ? 'active' : '' ?>" onclick="switchMode('admin')">⚙️ Admin</div>
    </div>

    <div id="alertBox" class="alert"></div>

    <?php if ($msg === 'admin_only'): ?>
    <div class="alert alert-error" style="display:block;">⛔ Accès réservé aux administrateurs.</div>
    <?php endif; ?>

    <!-- ══ PANEL CLIENT ══ -->
    <div class="tab-panel <?= $mode !== 'admin' ? 'active' : '' ?>" id="panel-client">

      <!-- Sous-onglets Connexion / Inscription -->
      <div class="mode-tabs" style="margin-bottom:20px;" id="authTabs">
        <div class="mode-tab active" id="tab-login" onclick="switchAuth('login')">Se connecter</div>
        <div class="mode-tab" id="tab-register" onclick="switchAuth('register')">Créer un compte</div>
      </div>

      <!-- Formulaire Connexion -->
      <div id="form-login" class="tab-panel active">
        <div class="input-group">
          <label>Email</label>
          <input type="email" id="l-email" placeholder="votre@email.com" autocomplete="email">
        </div>
        <div class="input-group">
          <label>Mot de passe</label>
          <input type="password" id="l-password" placeholder="••••••••" autocomplete="current-password">
        </div>
        <button class="btn-full btn-navy" onclick="doLogin()">Se connecter</button>
        <div class="sub-link">Pas encore de compte ? <a onclick="switchAuth('register')" style="cursor:pointer;">Créer un compte</a></div>
      </div>

      <!-- Formulaire Inscription -->
      <div id="form-register" class="tab-panel">
        <div class="input-group">
          <label>Nom complet</label>
          <input type="text" id="r-nom" placeholder="Ahmed Ben Ali">
        </div>
        <div class="input-group">
          <label>Email</label>
          <input type="email" id="r-email" placeholder="votre@email.com">
        </div>
        <div class="input-group">
          <label>Mot de passe (min. 6 caractères)</label>
          <input type="password" id="r-password" placeholder="••••••••">
        </div>
        <div class="input-group">
          <label>Type de visiteur</label>
          <select id="r-type">
            <option value="local">🇹🇳 Tunisien local</option>
            <option value="etranger">✈️ Visiteur étranger</option>
          </select>
        </div>
        <button class="btn-full btn-gold" onclick="doRegister()">Créer mon compte</button>
        <div class="sub-link">Déjà un compte ? <a onclick="switchAuth('login')" style="cursor:pointer;">Se connecter</a></div>
      </div>
    </div>

    <!-- ══ PANEL ADMIN ══ -->
    <div class="tab-panel <?= $mode === 'admin' ? 'active' : '' ?>" id="panel-admin">
      <div class="admin-badge">🔐 Accès Administrateur</div>
      <div class="input-group">
        <label>Email administrateur</label>
        <input type="email" id="a-email" placeholder="admin@guidini.tn" autocomplete="email">
      </div>
      <div class="input-group">
        <label>Mot de passe</label>
        <input type="password" id="a-password" placeholder="••••••••" autocomplete="current-password">
      </div>
      <button class="btn-full btn-navy" onclick="doAdminLogin()">Accéder au dashboard</button>
    </div>
  </div><!-- /login-card -->
</div><!-- /login-wrap -->

<script>
const REDIRECT = '<?= htmlspecialchars($redirect) ?>';

function switchMode(mode) {
  document.querySelectorAll('#modeTabs .mode-tab').forEach((t,i)=>t.classList.toggle('active', (mode==='admin'?i===1:i===0)));
  document.getElementById('panel-client').classList.toggle('active', mode!=='admin');
  document.getElementById('panel-admin').classList.toggle('active', mode==='admin');
  clearAlert();
}

function switchAuth(tab) {
  document.getElementById('tab-login').classList.toggle('active', tab==='login');
  document.getElementById('tab-register').classList.toggle('active', tab==='register');
  document.getElementById('form-login').classList.toggle('active', tab==='login');
  document.getElementById('form-register').classList.toggle('active', tab==='register');
  clearAlert();
}

function showAlert(msg, type='error') {
  const b = document.getElementById('alertBox');
  b.className = 'alert alert-'+type;
  b.textContent = msg;
  b.style.display = 'block';
}
function clearAlert() {
  document.getElementById('alertBox').style.display = 'none';
}

async function postForm(data) {
  const fd = new FormData();
  for (const [k,v] of Object.entries(data)) fd.append(k,v);
  const r = await fetch('api/auth.php', {method:'POST', body:fd});
  return r.json();
}

async function doLogin() {
  const email    = document.getElementById('l-email').value.trim();
  const password = document.getElementById('l-password').value;
  if (!email || !password) return showAlert('Veuillez remplir tous les champs.');
  const res = await postForm({action:'login', email, password});
  if (res.success) {
    showAlert('Connexion réussie ! Redirection...','success');
    setTimeout(()=>{ window.location.href = res.redirect; }, 800);
  } else {
    showAlert(res.message);
  }
}

async function doRegister() {
  const nom      = document.getElementById('r-nom').value.trim();
  const email    = document.getElementById('r-email').value.trim();
  const password = document.getElementById('r-password').value;
  const type     = document.getElementById('r-type').value;
  if (!nom||!email||!password) return showAlert('Veuillez remplir tous les champs.');
  const res = await postForm({action:'register', nom, email, password, type});
  if (res.success) {
    showAlert('Compte créé avec succès !','success');
    setTimeout(()=>{ window.location.href = res.redirect; }, 800);
  } else {
    showAlert(res.message);
  }
}

async function doAdminLogin() {
  const email    = document.getElementById('a-email').value.trim();
  const password = document.getElementById('a-password').value;
  if (!email || !password) return showAlert('Veuillez remplir tous les champs.');
  const res = await postForm({action:'login', email, password});
  if (res.success && res.role === 'admin') {
    showAlert('Connexion admin réussie !','success');
    setTimeout(()=>{ window.location.href = res.redirect; }, 800);
  } else if (res.success) {
    showAlert("Compte non administrateur. Accès refusé.");
  } else {
    showAlert(res.message);
  }
}

// Touche Entrée
document.addEventListener('keydown', e => {
  if (e.key !== 'Enter') return;
  if (document.getElementById('panel-admin').classList.contains('active')) doAdminLogin();
  else if (document.getElementById('form-register').classList.contains('active')) doRegister();
  else doLogin();
});
</script>
</body>
</html>