<?php
// panier.php
require_once 'includes/session.php';
requireLogin(); // Doit être connecté
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mon Panier — Guidini</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="navbar">
  <a href="menu.php" class="nav-logo">✦ Gui<em>dini</em></a>
  <div class="nav-links">
    <a href="menu.php">Offres</a>
    <a href="taxi.php">Taxi &amp; Guide</a>
    <a href="panier.php" class="active">Panier</a>
  </div>
  <div class="nav-cta">
    <span style="font-size:13px;color:var(--muted);">👋 <?= htmlspecialchars($user['nom']) ?></span>
    <a href="api/auth.php?action=logout" class="btn btn-primary btn-sm" onclick="return confirm('Se déconnecter ?')">Déconnexion</a>
  </div>
</nav>

<div style="max-width:880px;margin:0 auto;padding:48px 24px;">
  <h1 style="font-family:'Playfair Display',serif;font-size:32px;color:var(--navy);margin-bottom:8px;">🛒 Mon Panier</h1>
  <p style="color:var(--muted);margin-bottom:32px;">Vérifiez vos sélections avant de confirmer.</p>
  <div id="cartContent"><div style="text-align:center;padding:60px;color:var(--muted);">⏳ Chargement...</div></div>
</div>

<div class="toast" id="toast"></div>

<script>
async function loadCart() {
  const res  = await fetch('api/panier.php?action=get');
  const data = await res.json();
  renderCart(data.data || [], data.total || 0);
}

function renderCart(items, total) {
  const el = document.getElementById('cartContent');
  if (!items.length) {
    el.innerHTML = `
      <div style="text-align:center;padding:80px 20px;">
        <div style="font-size:64px;margin-bottom:16px;">🛒</div>
        <h3 style="font-family:'Playfair Display',serif;color:var(--navy);margin-bottom:8px;">Votre panier est vide</h3>
        <p style="color:var(--muted);margin-bottom:24px;">Explorez nos offres et ajoutez-en au panier !</p>
        <a href="menu.php" class="btn btn-primary">Voir les offres</a>
      </div>`;
    return;
  }

  const rows = items.map(i => `
    <div style="display:flex;gap:14px;align-items:center;background:#fff;border-radius:16px;padding:18px;margin-bottom:12px;border:1px solid rgba(4,65,143,.08);">
      <div style="width:72px;height:72px;border-radius:12px;background:linear-gradient(135deg,var(--sky),var(--blue));display:flex;align-items:center;justify-content:center;font-size:30px;flex-shrink:0;">${i.emoji}</div>
      <div style="flex:1;">
        <h4 style="font-family:'Playfair Display',serif;font-size:16px;color:var(--navy);">${i.nom}</h4>
        <p style="font-size:12px;color:var(--muted);">📍 ${capitalize(i.region)} · Qté : ${i.quantite}</p>
      </div>
      <div style="font-family:'Playfair Display',serif;font-size:18px;font-weight:900;color:var(--navy);margin-right:8px;">
        ${(parseFloat(i.prix) * i.quantite).toFixed(2)} DT
      </div>
      <button onclick="removeItem(${i.id})" style="background:none;border:none;cursor:pointer;color:var(--muted);font-size:20px;padding:4px 8px;border-radius:8px;transition:all .2s;" onmouseover="this.style.color='#c00'" onmouseout="this.style.color='var(--muted)'">✕</button>
    </div>`).join('');

  const tva = (total * 0.19).toFixed(2);
  const ttc = (total * 1.19).toFixed(2);

  el.innerHTML = rows + `
    <div style="background:var(--navy);border-radius:18px;padding:28px;color:#fff;margin-top:18px;">
      <h3 style="font-family:'Playfair Display',serif;font-size:22px;margin-bottom:16px;">Récapitulatif</h3>
      <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:14px;"><span>Sous-total HT</span><span>${parseFloat(total).toFixed(2)} DT</span></div>
      <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:14px;"><span>TVA (19%)</span><span>${tva} DT</span></div>
      <div style="display:flex;justify-content:space-between;font-weight:800;font-size:17px;border-top:1px solid rgba(255,255,255,.18);padding-top:12px;margin-top:10px;">
        <span>Total TTC</span><span>${ttc} DT</span>
      </div>
      <div style="display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;">
        <button onclick="clearCart()" class="btn btn-outline" style="color:rgba(255,255,255,.7);border-color:rgba(255,255,255,.3);">Vider le panier</button>
        <button onclick="checkout()" class="btn btn-gold" style="flex:1;">✓ Confirmer la commande</button>
      </div>
    </div>`;
}

async function removeItem(id) {
  const fd = new FormData();
  fd.append('action', 'remove');
  fd.append('id', id);
  await fetch('api/panier.php', {method: 'POST', body: fd});
  showToast('Article retiré');
  loadCart();
}

async function clearCart() {
  if (!confirm('Vider le panier ?')) return;
  const fd = new FormData();
  fd.append('action', 'clear');
  await fetch('api/panier.php', {method: 'POST', body: fd});
  showToast('Panier vidé');
  loadCart();
}

function checkout() {
  showToast('✅ Commande confirmée ! Vous recevrez un email de confirmation.');
  setTimeout(clearCart, 2200);
}

function capitalize(s) { return s.charAt(0).toUpperCase() + s.slice(1); }

function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3200);
}

loadCart();
</script>
</body>
</html>