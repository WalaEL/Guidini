<?php
// taxi.php — Réservation taxi et guide (connexion requise)
require_once 'includes/session.php';
requireLogin();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Taxi & Guide — Guidini</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
<style>
.taxi-section{padding:56px 40px;max-width:680px;margin:0 auto;}
.taxi-card{background:var(--white);border-radius:22px;padding:38px;box-shadow:0 16px 50px rgba(4,65,143,.1);}
.taxi-header{display:flex;align-items:center;gap:14px;margin-bottom:28px;}
.taxi-icon{width:56px;height:56px;background:var(--gold);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:26px;}
.taxi-header h2{font-family:'Playfair Display',serif;font-size:26px;color:var(--navy);}
.taxi-header p{font-size:13px;color:var(--muted);}
.guide-toggle{display:flex;align-items:center;gap:14px;padding:18px;background:var(--gray);border-radius:14px;border:2px solid transparent;cursor:pointer;transition:all .3s;margin-bottom:12px;}
.guide-toggle.selected{border-color:var(--navy);background:rgba(4,65,143,.05);}
.guide-toggle .gt-icon{font-size:28px;}
.guide-toggle h4{font-size:15px;font-weight:700;color:var(--navy);margin:0;}
.guide-toggle p{font-size:12px;color:var(--muted);margin:0;}
.guide-toggle .radio{width:18px;height:18px;border-radius:50%;border:2px solid var(--light);margin-left:auto;transition:all .3s;flex-shrink:0;}
.guide-toggle.selected .radio{background:var(--navy);border-color:var(--navy);}
.res-card{background:var(--gray);border-radius:12px;padding:14px 18px;margin-bottom:10px;border:1px solid rgba(4,65,143,.08);}
</style>
</head>
<body>

<nav class="navbar">
  <a href="menu.php" class="nav-logo" style="text-decoration:none;">
    <svg width="110" height="36" viewBox="0 0 110 36" xmlns="http://www.w3.org/2000/svg">
      <text x="2" y="28" font-family="'Playfair Display',serif" font-size="26" font-weight="900" fill="#04418F">Guidi</text>
      <text x="74" y="28" font-family="'Playfair Display',serif" font-size="26" font-weight="900" fill="#FEB831">n</text>
      <text x="89" y="28" font-family="'Playfair Display',serif" font-size="26" font-weight="900" fill="#04418F">i</text>
      <circle cx="102" cy="8" r="3.5" fill="#FEB831"/>
    </svg>
  </a>
  <div class="nav-links">
    <a href="menu.php">Accueil</a>
    <a href="menu.php#offres">Offres</a>
    <a href="taxi.php" class="active">Taxi</a>
  </div>
  <div class="nav-cta">
    <span style="font-size:13px;font-weight:600;color:var(--navy);">👤 <?= htmlspecialchars($user['nom']) ?></span>
    <a href="api/auth.php?action=logout" class="btn btn-primary btn-sm" onclick="return confirm('Se déconnecter ?')">Déconnexion</a>
  </div>
</nav>

<!-- Header -->
<div style="padding:36px 40px 20px;background:linear-gradient(135deg,#04418F,#3FAAD8);color:#fff;">
  <h1 style="font-family:'Playfair Display',serif;font-size:38px;font-weight:900;margin-bottom:6px;">Réserver un Taxi</h1>
  <p style="opacity:.75;">Transport confortable partout dans le Sahel</p>
</div>

<div class="taxi-section">
  <div class="taxi-card">
    <div class="taxi-header">
      <div class="taxi-icon">🚖</div>
      <div>
        <h2>Votre trajet</h2>
        <p>Remplissez les détails de votre réservation</p>
      </div>
    </div>

    <div class="form-group">
      <label>Départ</label>
      <select id="f-depart">
        <option value="Aéroport de Monastir">Aéroport de Monastir</option>
        <option value="Aéroport de Tunis-Carthage">Aéroport de Tunis-Carthage</option>
        <option value="Gare de Sousse">Gare de Sousse</option>
        <option value="Port de Mahdia">Port de Mahdia</option>
        <option value="Autre (préciser dans notes)">Autre (préciser dans notes)</option>
      </select>
    </div>
    <div class="form-group">
      <label>Destination</label>
      <select id="f-dest">
        <option value="Centre de Sousse">Centre de Sousse</option>
        <option value="Médina de Monastir">Médina de Monastir</option>
        <option value="Port de Mahdia">Port de Mahdia</option>
        <option value="Hôtel (indiquer dans notes)">Hôtel (indiquer dans notes)</option>
        <option value="Autre (préciser dans notes)">Autre (préciser dans notes)</option>
      </select>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
      <div class="form-group">
        <label>Date</label>
        <input type="date" id="f-date" min="<?= date('Y-m-d') ?>">
      </div>
      <div class="form-group">
        <label>Heure</label>
        <input type="time" id="f-heure" value="09:00">
      </div>
    </div>
    <div class="form-group">
      <label>Nombre de passagers</label>
      <select id="f-passagers">
        <option value="1">1</option><option value="2">2</option>
        <option value="3">3</option><option value="4">4</option>
        <option value="5">5+</option>
      </select>
    </div>

    <div class="form-group" style="margin-top:20px;">
      <label>Guide souhaité ?</label>
      <div class="guide-toggle selected" id="taxi-guide-yes" onclick="selectTaxiGuide('yes')">
        <div class="gt-icon">🧑‍🏫</div>
        <div><h4>Avec guide</h4><p>Guide accompagnateur pendant le trajet</p></div>
        <div class="radio"></div>
      </div>
      <div class="guide-toggle" id="taxi-guide-no" onclick="selectTaxiGuide('no')">
        <div class="gt-icon">🚗</div>
        <div><h4>Taxi seulement</h4><p>Transport sans guide</p></div>
        <div class="radio"></div>
      </div>
    </div>

    <!-- Choix du guide si avec guide -->
    <div id="guide-select-wrap" style="margin-top:4px;">
      <div class="form-group">
        <label>Choisir un guide</label>
        <select id="f-guide-id"><option value="">Chargement des guides...</option></select>
      </div>
    </div>

    <div class="form-group">
      <label>Notes / demandes spéciales</label>
      <textarea id="f-notes" rows="3" placeholder="Siège bébé, grand coffre, adresse exacte de l'hôtel..."></textarea>
    </div>

    <div id="res-alert" style="display:none;padding:12px 16px;border-radius:10px;font-size:13px;font-weight:600;margin-bottom:16px;"></div>

    <button onclick="reserverTaxi()" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:15px;border-radius:12px;margin-top:10px;">
      Confirmer la réservation
    </button>
  </div>

  <!-- Mes réservations -->
  <div style="margin-top:40px;">
    <h3 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--navy);margin-bottom:18px;">Mes réservations</h3>
    <div id="mes-reservations"><p style="color:var(--muted);font-size:13px;">⏳ Chargement...</p></div>
  </div>
</div>

<div class="toast" id="toast"></div>

<script>
let taxiGuideChoice = 'yes';

function selectTaxiGuide(v) {
  taxiGuideChoice = v;
  document.getElementById('taxi-guide-yes').classList.toggle('selected', v==='yes');
  document.getElementById('taxi-guide-no').classList.toggle('selected',  v==='no');
  document.getElementById('taxi-guide-yes').querySelector('.radio').style.background = v==='yes' ? 'var(--navy)' : '';
  document.getElementById('taxi-guide-no').querySelector('.radio').style.background  = v==='no'  ? 'var(--navy)' : '';
  document.getElementById('guide-select-wrap').style.display = v==='yes' ? 'block' : 'none';
}
// Init radio visuel
document.getElementById('taxi-guide-yes').querySelector('.radio').style.background = 'var(--navy)';

async function loadGuides() {
  const res  = await fetch('api/taxi.php?action=guides');
  const data = await res.json();
  const sel  = document.getElementById('f-guide-id');
  if (!data.data || !data.data.length) { sel.innerHTML='<option>Aucun guide disponible</option>'; return; }
  sel.innerHTML = data.data.map(g => `<option value="${g.id}">${g.nom} — ${g.region} (${g.tarif} DT/jour)</option>`).join('');
}

async function reserverTaxi() {
  const depart = document.getElementById('f-depart').value;
  const dest   = document.getElementById('f-dest').value;
  const date   = document.getElementById('f-date').value;
  const heure  = document.getElementById('f-heure').value;
  const alertEl= document.getElementById('res-alert');

  if (!date || !heure) {
    alertEl.style.display='block'; alertEl.style.background='#fee'; alertEl.style.color='#c00';
    alertEl.textContent='⚠️ Choisissez une date et une heure.';
    return;
  }

  const fd = new FormData();
  fd.append('action',    'reserver');
  fd.append('type',      taxiGuideChoice==='yes' ? 'guide' : 'taxi');
  fd.append('depart',    depart);
  fd.append('destination', dest);
  fd.append('date',      date);
  fd.append('heure',     heure);
  fd.append('passagers', document.getElementById('f-passagers').value);
  fd.append('notes',     document.getElementById('f-notes').value);
  if (taxiGuideChoice==='yes') fd.append('guide_id', document.getElementById('f-guide-id').value);

  const res  = await fetch('api/taxi.php', {method:'POST', body:fd});
  const data = await res.json();
  alertEl.style.display = 'block';
  if (data.success) {
    alertEl.style.background='#efe'; alertEl.style.color='#070';
    alertEl.textContent = '✓ ' + data.message;
    document.getElementById('f-date').value  = '';
    document.getElementById('f-heure').value = '';
    document.getElementById('f-notes').value = '';
    loadReservations();
  } else {
    alertEl.style.background='#fee'; alertEl.style.color='#c00';
    alertEl.textContent = '⚠️ ' + data.message;
  }
}

async function loadReservations() {
  const res  = await fetch('api/taxi.php?action=mes_reservations');
  const data = await res.json();
  const el   = document.getElementById('mes-reservations');
  if (!data.data || !data.data.length) {
    el.innerHTML = '<p style="color:var(--muted);font-size:13px;">Aucune réservation pour le moment.</p>';
    return;
  }
  el.innerHTML = data.data.map(r => `
    <div class="res-card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
        <span style="font-weight:700;color:var(--navy);">${r.type==='taxi'?'🚕 Taxi':'🧑‍🏫 Guide'} · ${r.date_dep}</span>
        <span style="font-size:11px;padding:3px 10px;border-radius:50px;font-weight:700;background:${r.status==='confirme'?'#efe':r.status==='annule'?'#fee':'#fff3cd'};color:${r.status==='confirme'?'#070':r.status==='annule'?'#c00':'#856404'};">${r.status}</span>
      </div>
      <p style="font-size:13px;color:var(--muted);">📍 ${r.depart} → ${r.destination}${r.guide_nom?' · Guide : '+r.guide_nom:''}</p>
      ${r.notes?`<p style="font-size:12px;color:var(--muted);margin-top:4px;">📝 ${r.notes}</p>`:''}
    </div>`).join('');
}

function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg; t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3200);
}

loadGuides();
loadReservations();
</script>
</body>
</html>