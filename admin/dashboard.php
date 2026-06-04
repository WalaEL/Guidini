<?php
// admin/dashboard.php
require_once '../includes/session.php';
require_once '../includes/db.php';
requireAdmin();

$user = currentUser();

// Statistiques
$stats = [];
$stats['users']        = $pdo->query("SELECT COUNT(*) FROM users WHERE role='client'")->fetchColumn();
$stats['offres']       = $pdo->query("SELECT COUNT(*) FROM offres WHERE status='actif'")->fetchColumn();
$stats['reservations'] = $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
$stats['guides']       = $pdo->query("SELECT COUNT(*) FROM guides WHERE status='disponible'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin — Guidini</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css">
<style>
body{background:var(--gray);}
.admin-layout{display:flex;min-height:100vh;}
.sidebar{width:240px;background:var(--navy);flex-shrink:0;display:flex;flex-direction:column;}
.sidebar-logo{padding:24px 20px;border-bottom:1px solid rgba(255,255,255,.1);font-family:'Playfair Display',serif;font-size:20px;color:#fff;font-weight:900;}
.sidebar-logo em{color:var(--gold);font-style:normal;}
.sidebar-nav{padding:16px 0;flex:1;}
.nav-item{display:flex;align-items:center;gap:12px;padding:12px 20px;font-size:14px;font-weight:600;color:rgba(255,255,255,.65);cursor:pointer;transition:all .2s;border-left:3px solid transparent;}
.nav-item:hover,.nav-item.active{background:rgba(255,255,255,.1);color:#fff;border-left-color:var(--gold);}
.sidebar-footer{padding:16px 20px;border-top:1px solid rgba(255,255,255,.1);}
.sidebar-footer a{display:block;width:100%;padding:10px;border-radius:10px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);color:rgba(255,255,255,.7);font-size:13px;font-weight:600;text-align:center;text-decoration:none;transition:all .2s;}
.sidebar-footer a:hover{background:rgba(255,255,255,.15);color:#fff;}
.admin-content{flex:1;overflow:auto;}
.topbar{background:#fff;border-bottom:1px solid rgba(4,65,143,.1);padding:0 32px;height:60px;display:flex;align-items:center;justify-content:space-between;box-shadow:0 1px 8px rgba(4,65,143,.05);}
.topbar h2{font-family:'Playfair Display',serif;font-size:22px;color:var(--navy);}
.body{padding:28px 32px;}
.section{display:none;}.section.active{display:block;animation:fadeUp .3s ease;}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:18px;margin-bottom:32px;}
.stat-card{background:#fff;border-radius:18px;padding:22px;border:1px solid rgba(4,65,143,.08);}
.stat-card .s-val{font-family:'Playfair Display',serif;font-size:36px;font-weight:900;color:var(--navy);}
.stat-card .s-lbl{font-size:13px;color:var(--muted);margin-top:2px;}
.stat-card .s-icon{font-size:28px;margin-bottom:8px;}
.table-wrap{background:#fff;border-radius:18px;overflow:hidden;border:1px solid rgba(4,65,143,.08);}
.table-wrap table{width:100%;border-collapse:collapse;}
.table-wrap th{background:var(--gray);padding:12px 16px;text-align:left;font-size:11px;font-weight:700;color:var(--navy);text-transform:uppercase;letter-spacing:.5px;}
.table-wrap td{padding:13px 16px;border-bottom:1px solid rgba(4,65,143,.06);font-size:13px;}
.table-wrap tr:last-child td{border-bottom:none;}
.table-wrap tr:hover td{background:rgba(4,65,143,.02);}
.badge{display:inline-block;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700;}
.badge-success{background:#efe;color:#070;}
.badge-danger{background:#fee;color:#c00;}
.badge-warning{background:#fff3cd;color:#856404;}
.badge-info{background:#e8f4fd;color:var(--navy);}
.badge-gray{background:var(--light);color:var(--navy);}
.table-actions{display:flex;gap:6px;}
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:1000;display:none;align-items:center;justify-content:center;padding:20px;}
.modal-overlay.open{display:flex;}
.modal-box{background:#fff;border-radius:22px;padding:34px;width:100%;max-width:480px;max-height:90vh;overflow-y:auto;}
.modal-box h3{font-family:'Playfair Display',serif;font-size:22px;color:var(--navy);margin-bottom:22px;}
.modal-footer{display:flex;gap:10px;justify-content:flex-end;margin-top:22px;border-top:1px solid var(--light);padding-top:18px;}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
@media(max-width:768px){.sidebar{width:56px;}.nav-item span{display:none;}.sidebar-logo{font-size:0;}.body{padding:18px 14px;}.topbar{padding:0 16px;}}
</style>
</head>
<body>
<div class="admin-layout">

  <!-- ── SIDEBAR ── -->
  <aside class="sidebar">
    <div class="sidebar-logo">✦ Gui<em>dini</em> <small style="font-size:12px;opacity:.6;">Admin</small></div>
    <nav class="sidebar-nav">
      <div class="nav-item active" onclick="showSection('dashboard')"><span>📊</span><span>Dashboard</span></div>
      <div class="nav-item" onclick="showSection('offres')"><span>🏷</span><span>Offres</span></div>
      <div class="nav-item" onclick="showSection('users')"><span>👥</span><span>Utilisateurs</span></div>
      <div class="nav-item" onclick="showSection('guides')"><span>🧑‍🏫</span><span>Guides</span></div>
      <div class="nav-item" onclick="showSection('reservations')"><span>🚕</span><span>Réservations</span></div>
    </nav>
    <div class="sidebar-footer">
      <a href="../api/auth.php?action=logout" onclick="return confirm('Se déconnecter ?')">🚪 Déconnexion</a>
    </div>
  </aside>

  <!-- ── CONTENU ── -->
  <div class="admin-content">
    <div class="topbar">
      <h2 id="topbarTitle">Dashboard</h2>
      <div style="display:flex;align-items:center;gap:10px;">
        <span style="font-size:13px;color:var(--muted);"><?= htmlspecialchars($user['nom']) ?></span>
        <div style="width:34px;height:34px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;color:var(--navy);">
          <?= strtoupper(substr($user['nom'],0,1)) ?>
        </div>
      </div>
    </div>

    <div class="body">

      <!-- ═══ DASHBOARD ═══ -->
      <div class="section active" id="sec-dashboard">
        <div class="stats-grid">
          <div class="stat-card"><div class="s-icon">👥</div><div class="s-val"><?= $stats['users'] ?></div><div class="s-lbl">Clients inscrits</div></div>
          <div class="stat-card"><div class="s-icon">🏷</div><div class="s-val"><?= $stats['offres'] ?></div><div class="s-lbl">Offres actives</div></div>
          <div class="stat-card"><div class="s-icon">🚕</div><div class="s-val"><?= $stats['reservations'] ?></div><div class="s-lbl">Réservations</div></div>
          <div class="stat-card"><div class="s-icon">🧑‍🏫</div><div class="s-val"><?= $stats['guides'] ?></div><div class="s-lbl">Guides disponibles</div></div>
        </div>
        <div style="background:#fff;border-radius:18px;padding:28px;border:1px solid rgba(4,65,143,.08);">
          <h3 style="font-family:'Playfair Display',serif;font-size:20px;color:var(--navy);margin-bottom:4px;">Bienvenue, <?= htmlspecialchars($user['nom']) ?> 👋</h3>
          <p style="color:var(--muted);font-size:14px;">Utilisez la barre latérale pour gérer les offres, utilisateurs, guides et réservations.</p>
        </div>
      </div>

      <!-- ═══ OFFRES ═══ -->
      <div class="section" id="sec-offres">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
          <h3 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--navy);">Gestion des offres</h3>
          <button onclick="openModal('modal-offre','Ajouter une offre'); editingId=null;" class="btn btn-primary">+ Nouvelle offre</button>
        </div>
        <div class="table-wrap" id="offresTable"><p style="padding:20px;color:var(--muted);">Chargement...</p></div>
      </div>

      <!-- ═══ USERS ═══ -->
      <div class="section" id="sec-users">
        <div style="margin-bottom:20px;">
          <h3 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--navy);">Utilisateurs</h3>
        </div>
        <div class="table-wrap" id="usersTable"><p style="padding:20px;color:var(--muted);">Chargement...</p></div>
      </div>

      <!-- ═══ GUIDES ═══ -->
      <div class="section" id="sec-guides">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
          <h3 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--navy);">Guides touristiques</h3>
          <button onclick="openModal('modal-guide')" class="btn btn-primary">+ Nouveau guide</button>
        </div>
        <div class="table-wrap" id="guidesTable"><p style="padding:20px;color:var(--muted);">Chargement...</p></div>
      </div>

      <!-- ═══ RESERVATIONS ═══ -->
      <div class="section" id="sec-reservations">
        <div style="margin-bottom:20px;">
          <h3 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--navy);">Réservations Taxi/Guide</h3>
        </div>
        <div class="table-wrap" id="reservationsTable"><p style="padding:20px;color:var(--muted);">Chargement...</p></div>
      </div>

    </div><!-- /body -->
  </div><!-- /admin-content -->
</div><!-- /layout -->

<!-- ── MODAL OFFRE ── -->
<div class="modal-overlay" id="modal-offre">
  <div class="modal-box">
    <h3 id="modal-offre-title">Ajouter une offre</h3>
    <div class="form-group"><label>Nom de l'offre</label><input type="text" id="mo-name" placeholder="Hôtel El Mouradi..."></div>
    <div class="form-group"><label>Type</label>
      <select id="mo-type"><option value="hotel">Hôtel</option><option value="event">Événement</option><option value="activite">Activité</option></select>
    </div>
    <div class="form-group"><label>Région</label>
      <select id="mo-region"><option value="sousse">Sousse</option><option value="monastir">Monastir</option><option value="mahdia">Mahdia</option></select>
    </div>
    <div class="form-group"><label>Prix (DT)</label><input type="number" id="mo-price" placeholder="150"></div>
    <div class="form-group"><label>Unité</label>
      <select id="mo-unit"><option value="nuit">Par nuit</option><option value="pers">Par personne</option><option value="séance">Par séance</option><option value="heure">Par heure</option></select>
    </div>
    <div class="form-group"><label>Description</label><textarea id="mo-desc" rows="3"></textarea></div>
    <div class="form-group"><label>Badge (optionnel)</label><input type="text" id="mo-badge" placeholder="Top, Vue mer..."></div>
    <div class="form-group"><label>Emoji</label><input type="text" id="mo-emoji" placeholder="🏨" maxlength="4"></div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-offre')">Annuler</button>
      <button class="btn btn-primary" onclick="saveOffre()">Enregistrer</button>
    </div>
  </div>
</div>

<!-- ── MODAL GUIDE ── -->
<div class="modal-overlay" id="modal-guide">
  <div class="modal-box">
    <h3>Ajouter un guide</h3>
    <div class="form-group"><label>Nom</label><input type="text" id="mg-name" placeholder="Ali Trabelsi"></div>
    <div class="form-group"><label>Langue(s)</label><input type="text" id="mg-lang" placeholder="Français, Anglais, Arabe"></div>
    <div class="form-group"><label>Région</label>
      <select id="mg-region"><option>Sousse</option><option>Monastir</option><option>Mahdia</option><option>Tout le Sahel</option></select>
    </div>
    <div class="form-group"><label>Tarif (DT/jour)</label><input type="number" id="mg-tarif" placeholder="80"></div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-guide')">Annuler</button>
      <button class="btn btn-primary" onclick="saveGuide()">Enregistrer</button>
    </div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
let editingId = null;

// Navigation
function showSection(name) {
  document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('active'));
  document.getElementById('sec-'+name).classList.add('active');
  document.getElementById('topbarTitle').textContent = {
    dashboard:'Dashboard', offres:'Offres', users:'Utilisateurs', guides:'Guides', reservations:'Réservations'
  }[name];
  event.currentTarget.classList.add('active');

  // Lazy load
  if (name==='offres')       loadOffres();
  if (name==='users')        loadUsers();
  if (name==='guides')       loadGuides();
  if (name==='reservations') loadReservations();
}

// ── OFFRES ──
async function loadOffres() {
  const res  = await fetch('../api/offres.php?action=admin_list');
  const data = await res.json();
  const table = document.getElementById('offresTable');
  if (!data.data.length) { table.innerHTML='<p style="padding:20px;color:var(--muted);">Aucune offre.</p>'; return; }
  table.innerHTML = `<table>
    <thead><tr><th>Nom</th><th>Type</th><th>Région</th><th>Prix</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody>${data.data.map(o=>`
      <tr>
        <td><strong>${o.emoji} ${o.nom}</strong></td>
        <td>${o.type}</td>
        <td>${capitalize(o.region)}</td>
        <td><strong>${parseFloat(o.prix).toFixed(0)} DT/${o.unite}</strong></td>
        <td><span class="badge ${o.status==='actif'?'badge-success':'badge-danger'}">${o.status}</span></td>
        <td><div class="table-actions">
          <button class="btn btn-sm btn-outline" onclick="editOffre(${o.id},'${esc(o.nom)}','${o.type}','${o.region}',${o.prix},'${o.unite}','${esc(o.description||'')}','${esc(o.badge||'')}','${esc(o.emoji||'')}')">✏️</button>
          <button class="btn btn-sm btn-danger" onclick="deleteOffre(${o.id})">🗑</button>
        </div></td>
      </tr>`).join('')}
    </tbody></table>`;
}

function editOffre(id,nom,type,region,prix,unite,desc,badge,emoji) {
  editingId=id;
  document.getElementById('mo-name').value=nom; document.getElementById('mo-type').value=type;
  document.getElementById('mo-region').value=region; document.getElementById('mo-price').value=prix;
  document.getElementById('mo-unit').value=unite; document.getElementById('mo-desc').value=desc;
  document.getElementById('mo-badge').value=badge; document.getElementById('mo-emoji').value=emoji;
  document.getElementById('modal-offre-title').textContent='Modifier l\'offre';
  openModal('modal-offre');
}

async function saveOffre() {
  const fd = new FormData();
  fd.append('action', editingId ? 'edit' : 'add');
  if (editingId) fd.append('id', editingId);
  fd.append('nom',         document.getElementById('mo-name').value);
  fd.append('type',        document.getElementById('mo-type').value);
  fd.append('region',      document.getElementById('mo-region').value);
  fd.append('prix',        document.getElementById('mo-price').value);
  fd.append('unite',       document.getElementById('mo-unit').value);
  fd.append('description', document.getElementById('mo-desc').value);
  fd.append('badge',       document.getElementById('mo-badge').value);
  fd.append('emoji',       document.getElementById('mo-emoji').value || '🏷');
  const res  = await fetch('../api/offres.php', {method:'POST', body:fd});
  const data = await res.json();
  if (data.success) { closeModal('modal-offre'); loadOffres(); showToast('✓ Offre sauvegardée'); editingId=null; }
  else showToast('Erreur : ' + data.message, true);
}

async function deleteOffre(id) {
  if (!confirm('Supprimer cette offre ?')) return;
  const fd = new FormData(); fd.append('action','delete'); fd.append('id',id);
  await fetch('../api/offres.php', {method:'POST', body:fd});
  loadOffres(); showToast('Offre supprimée');
}

// ── USERS ──
async function loadUsers() {
  const res  = await fetch('../api/auth.php?action=list_users'); // à créer si besoin
  // Fallback : requête directe via un endpoint simplifié
  const r2   = await fetch('get_users.php');
  const data = await r2.json();
  const table = document.getElementById('usersTable');
  table.innerHTML = `<table>
    <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Type</th><th>Statut</th><th>Inscrit le</th></tr></thead>
    <tbody>${(data||[]).map(u=>`
      <tr>
        <td><strong>👤 ${u.nom}</strong></td>
        <td style="color:var(--muted)">${u.email}</td>
        <td><span class="badge ${u.role==='admin'?'badge-warning':'badge-info'}">${u.role}</span></td>
        <td>${u.type==='local'?'🇹🇳 Local':'✈️ Étranger'}</td>
        <td><span class="badge ${u.status==='actif'?'badge-success':'badge-danger'}">${u.status}</span></td>
        <td style="font-size:12px;color:var(--muted);">${u.created_at.split(' ')[0]}</td>
      </tr>`).join('')}
    </tbody></table>`;
}

// ── GUIDES ──
async function loadGuides() {
  const res  = await fetch('../api/taxi.php?action=guides');
  const data = await res.json();
  const table = document.getElementById('guidesTable');
  table.innerHTML = `<table>
    <thead><tr><th>Nom</th><th>Langues</th><th>Région</th><th>Tarif</th><th>Statut</th></tr></thead>
    <tbody>${data.data.map(g=>`
      <tr>
        <td><strong>🧑‍🏫 ${g.nom}</strong></td>
        <td>${g.langues}</td>
        <td>${g.region}</td>
        <td><strong>${g.tarif} DT/j</strong></td>
        <td><span class="badge ${g.status==='disponible'?'badge-success':'badge-danger'}">${g.status}</span></td>
      </tr>`).join('')}
    </tbody></table>`;
}

async function saveGuide() {
  const fd = new FormData();
  fd.append('action','add_guide');
  fd.append('nom',    document.getElementById('mg-name').value);
  fd.append('langues',document.getElementById('mg-lang').value);
  fd.append('region', document.getElementById('mg-region').value);
  fd.append('tarif',  document.getElementById('mg-tarif').value);
  // À implémenter dans api/taxi.php si besoin
  closeModal('modal-guide'); showToast('Guide ajouté (implémenter API)');
}

// ── RESERVATIONS ──
async function loadReservations() {
  const res  = await fetch('../api/taxi.php?action=admin_list');
  const data = await res.json();
  const table = document.getElementById('reservationsTable');
  table.innerHTML = `<table>
    <thead><tr><th>Client</th><th>Type</th><th>Trajet</th><th>Date</th><th>Statut</th></tr></thead>
    <tbody>${(data.data||[]).map(r=>`
      <tr>
        <td><strong>${r.client_nom}</strong><br><span style="font-size:11px;color:var(--muted)">${r.client_email}</span></td>
        <td>${r.type==='taxi'?'🚕 Taxi':'🧑‍🏫 Guide'}</td>
        <td>${r.depart} → ${r.destination}</td>
        <td>${r.date_dep} ${r.heure_dep}</td>
        <td><span class="badge ${r.status==='confirme'?'badge-success':r.status==='annule'?'badge-danger':'badge-warning'}">${r.status}</span></td>
      </tr>`).join('')}
    </tbody></table>`;
}

// ── UTILS ──
function openModal(id)  { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function capitalize(s)  { return s.charAt(0).toUpperCase()+s.slice(1); }
function esc(s)         { return (s||'').replace(/'/g,"\\'"); }

function showToast(msg, isErr=false) {
  const t = document.getElementById('toast');
  t.textContent = msg; t.style.background = isErr ? 'var(--danger)' : 'var(--navy)';
  t.classList.add('show'); setTimeout(()=>t.classList.remove('show'), 3200);
}

// Fermer modal au clic extérieur
document.querySelectorAll('.modal-overlay').forEach(o => {
  o.addEventListener('click', e => { if (e.target===o) closeModal(o.id); });
});
</script>
</body>
</html>