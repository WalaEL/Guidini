<?php
// menu.php — Page principale complète
require_once 'includes/session.php';
$user   = currentUser();
$logged = isLoggedIn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Guidini — Le Sahel Tunisien</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
<style>
.hero{background:linear-gradient(135deg,#04418F 0%,#0d5cc7 55%,#3FAAD8 100%);padding:72px 40px 0;text-align:center;position:relative;overflow:hidden;}
.hero-badge{display:inline-block;background:rgba(254,184,49,.18);color:var(--gold);border:1px solid rgba(254,184,49,.4);border-radius:50px;padding:5px 18px;font-size:12px;font-weight:700;letter-spacing:1px;margin-bottom:18px;text-transform:uppercase;}
.hero h1{font-family:'Playfair Display',serif;font-size:clamp(34px,5vw,62px);font-weight:900;color:#fff;line-height:1.13;margin-bottom:18px;}
.hero h1 em{color:var(--gold);font-style:normal;}
.hero p{font-size:17px;color:rgba(255,255,255,.78);max-width:520px;margin:0 auto 32px;line-height:1.7;}
.hero-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-bottom:44px;}
.hero-stats{display:flex;gap:36px;justify-content:center;flex-wrap:wrap;padding:20px 0;border-top:1px solid rgba(255,255,255,.13);}
.hero-stat .num{font-family:'Playfair Display',serif;font-size:30px;font-weight:900;color:var(--gold);}
.hero-stat .label{font-size:12px;color:rgba(255,255,255,.65);}
.hero-wave{display:block;width:100%;margin-bottom:-4px;}
.profile-section{background:linear-gradient(135deg,#edf5ff,#e4f1f8);padding:72px 40px;text-align:center;}
.profile-card{max-width:660px;margin:0 auto;background:var(--white);border-radius:28px;padding:44px;box-shadow:0 16px 50px rgba(4,65,143,.1);}
.step-indicator{display:flex;justify-content:center;gap:7px;margin-bottom:32px;}
.step-dot{width:9px;height:9px;border-radius:50%;background:var(--light);transition:all .3s;}
.step-dot.active{background:var(--navy);width:26px;border-radius:5px;}
.step-dot.done{background:var(--blue);}
.form-step{display:none;}
.form-step.active{display:block;animation:fadeUp .35s ease;}
.form-step h3{font-family:'Playfair Display',serif;font-size:24px;color:var(--navy);margin-bottom:6px;}
.form-step p{color:var(--muted);font-size:14px;margin-bottom:24px;}
.choice-pills{display:flex;gap:9px;flex-wrap:wrap;}
.choice-pill{padding:9px 18px;border-radius:50px;border:1.5px solid var(--light);font-size:13px;font-weight:600;cursor:pointer;color:var(--muted);transition:all .2s;}
.choice-pill.selected,.choice-pill:hover{background:var(--navy);color:#fff;border-color:var(--navy);}
.form-nav{display:flex;gap:10px;justify-content:flex-end;margin-top:24px;}
.prog-day{display:flex;margin-bottom:16px;background:var(--white);border-radius:18px;overflow:hidden;border:1px solid rgba(4,65,143,.08);transition:all .3s;}
.prog-day:hover{box-shadow:0 8px 36px rgba(4,65,143,.1);}
.prog-day-num{background:var(--navy);color:#fff;min-width:68px;display:flex;flex-direction:column;align-items:center;justify-content:center;font-family:'Playfair Display',serif;}
.prog-day-num .day-n{font-size:26px;font-weight:900;}
.prog-day-num .day-lbl{font-size:10px;opacity:.65;text-transform:uppercase;}
.prog-day-body{padding:18px;flex:1;}
.prog-day-body h4{font-family:'Playfair Display',serif;font-size:17px;color:var(--navy);margin-bottom:8px;}
.acts{display:flex;gap:8px;flex-wrap:wrap;margin-top:8px;}
.act-tag{padding:4px 12px;background:var(--light);color:var(--navy);border-radius:50px;font-size:11px;font-weight:700;}
.avis-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:18px;}
.avis-card{background:var(--white);border-radius:18px;padding:22px;border:1px solid rgba(4,65,143,.08);}
.reviewer{display:flex;align-items:center;gap:10px;margin-bottom:12px;}
.reviewer-avatar{width:40px;height:40px;border-radius:50%;background:linear-gradient(135deg,var(--navy),var(--sky));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:15px;}
.reviewer-name{font-weight:700;font-size:14px;color:var(--navy);}
.reviewer-meta{font-size:11px;color:var(--muted);}
.avis-text{font-size:13px;color:var(--text);line-height:1.6;}
.guide-toggle{display:flex;align-items:center;gap:14px;padding:18px;background:var(--gray);border-radius:14px;border:2px solid transparent;cursor:pointer;transition:all .3s;margin-bottom:12px;}
.guide-toggle.selected{border-color:var(--navy);background:rgba(4,65,143,.05);}
.guide-toggle .gt-icon{font-size:28px;}
.guide-toggle h4{font-size:15px;font-weight:700;color:var(--navy);margin:0;}
.guide-toggle p{font-size:12px;color:var(--muted);margin:0;}
.guide-toggle .radio{width:18px;height:18px;border-radius:50%;border:2px solid var(--light);margin-left:auto;transition:all .3s;flex-shrink:0;}
.guide-toggle.selected .radio{background:var(--navy);border-color:var(--navy);}
.sec{display:none;}.sec.active{display:block;}
.sec-header{padding:36px 40px 20px;background:linear-gradient(135deg,#04418F,#3FAAD8);color:#fff;}
.sec-header h1{font-family:'Playfair Display',serif;font-size:38px;font-weight:900;margin-bottom:6px;}
.sec-header p{opacity:.75;}
.cart-item{display:flex;gap:14px;align-items:center;background:var(--white);border-radius:16px;padding:18px;margin-bottom:12px;border:1px solid rgba(4,65,143,.08);}
.cart-item-img{width:72px;height:72px;border-radius:12px;background:linear-gradient(135deg,var(--sky),var(--blue));display:flex;align-items:center;justify-content:center;font-size:28px;flex-shrink:0;}
.cart-item-info{flex:1;}
.cart-item-info h4{font-family:'Playfair Display',serif;font-size:16px;color:var(--navy);}
.cart-item-info p{font-size:12px;color:var(--muted);}
.cart-item-price{font-family:'Playfair Display',serif;font-size:18px;font-weight:900;color:var(--navy);}
.remove-btn{background:none;border:none;cursor:pointer;color:var(--muted);font-size:18px;padding:4px 8px;border-radius:8px;transition:all .2s;}
.remove-btn:hover{background:#fee;color:#c00;}
.cart-summary{background:var(--navy);border-radius:18px;padding:26px;color:#fff;margin-top:18px;}
.cart-summary h3{font-family:'Playfair Display',serif;font-size:22px;margin-bottom:14px;}
.cart-row{display:flex;justify-content:space-between;margin-bottom:9px;font-size:14px;}
.cart-row.total{font-weight:800;font-size:17px;border-top:1px solid rgba(255,255,255,.18);padding-top:12px;margin-top:12px;}
footer{background:var(--navy);color:#fff;padding:52px 40px 26px;}
.footer-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:36px;margin-bottom:36px;}
.footer-brand h3{font-family:'Playfair Display',serif;font-size:26px;font-weight:900;margin-bottom:10px;}
.footer-brand h3 em{color:var(--gold);font-style:normal;}
.footer-brand p{font-size:13px;color:rgba(255,255,255,.55);line-height:1.7;}
.footer-col h4{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.45);margin-bottom:14px;}
.footer-col a{display:block;font-size:13px;color:rgba(255,255,255,.7);text-decoration:none;margin-bottom:9px;cursor:pointer;transition:color .2s;}
.footer-col a:hover{color:var(--gold);}
.footer-bottom{border-top:1px solid rgba(255,255,255,.09);padding-top:20px;text-align:center;font-size:12px;color:rgba(255,255,255,.35);}
.guest-banner{background:linear-gradient(135deg,var(--navy),var(--blue));color:#fff;padding:14px 20px;border-radius:14px;margin-bottom:22px;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;}
.guest-banner p{font-size:13px;opacity:.9;}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-logo" onclick="showSec('home')" style="cursor:pointer;">
    <svg width="110" height="36" viewBox="0 0 110 36" xmlns="http://www.w3.org/2000/svg">
      <text x="2" y="28" font-family="'Playfair Display',serif" font-size="26" font-weight="900" fill="#04418F">Guidi</text>
      <text x="74" y="28" font-family="'Playfair Display',serif" font-size="26" font-weight="900" fill="#FEB831">n</text>
      <text x="89" y="28" font-family="'Playfair Display',serif" font-size="26" font-weight="900" fill="#04418F">i</text>
      <circle cx="102" cy="8" r="3.5" fill="#FEB831"/>
    </svg>
  </div>
  <div class="nav-links">
    <a onclick="showSec('home')"      id="nav-home"      class="active">Accueil</a>
    <a onclick="showSec('offres')"    id="nav-offres">Offres</a>
    <a onclick="showSec('programme')" id="nav-programme">Programme</a>
    <a href="taxi.php"                id="nav-taxi">Taxi</a>
    <a onclick="showSec('avis')"      id="nav-avis">Avis</a>
  </div>
  <div class="nav-cta">
    <?php if ($logged): ?>
      <button class="btn btn-outline cart-btn" onclick="showSec('panier')">
        🛒 Panier <span class="cart-count" id="cart-count">0</span>
      </button>
      <span style="font-size:13px;font-weight:600;color:var(--navy);">👤 <?= htmlspecialchars($user['nom']) ?></span>
      <a href="api/auth.php?action=logout" class="btn btn-primary btn-sm" onclick="return confirm('Se déconnecter ?')">Déconnexion</a>
    <?php else: ?>
      <span id="user-label" style="font-size:13px;font-weight:600;color:var(--navy);">👤 Invité</span>
      <a href="login.php" class="btn btn-outline btn-sm">Connexion</a>
      <a href="login.php" class="btn btn-gold btn-sm">Créer un compte</a>
    <?php endif; ?>
  </div>
</nav>

<div class="toast" id="toast"></div>

<!-- ══ SEC HOME ══ -->
<div class="sec active" id="sec-home">
  <div class="hero">
    <span class="hero-badge">✦ Tourisme Sahel Tunisien</span>
    <h1>Découvrez le <em>Sahel</em><br>à votre rythme</h1>
    <p>Hôtels, événements et activités à Sousse, Monastir et Mahdia — personnalisés pour vous.</p>
    <div class="hero-btns">
      <button class="btn btn-gold" onclick="showSec('offres')">Voir les offres</button>
      <button class="btn" style="background:rgba(255,255,255,.15);color:#fff;border:1.5px solid rgba(255,255,255,.35);" onclick="showSec('programme')">Mon programme</button>
    </div>
    <div class="hero-stats">
      <div class="hero-stat"><div class="num">150+</div><div class="label">Offres disponibles</div></div>
      <div class="hero-stat"><div class="num">3</div><div class="label">Régions couvertes</div></div>
      <div class="hero-stat"><div class="num">98%</div><div class="label">Clients satisfaits</div></div>
      <div class="hero-stat"><div class="num">24/7</div><div class="label">Assistance</div></div>
    </div>
    <svg class="hero-wave" viewBox="0 0 1440 70" preserveAspectRatio="none" style="margin-top:20px;">
      <path d="M0,35 C360,70 1080,0 1440,35 L1440,70 L0,70 Z" fill="#f4f8fc"/>
    </svg>
  </div>

  <div class="region-bar">
    <div class="region-pill active" onclick="filterRegion('all',this)">Tout le Sahel</div>
    <div class="region-pill" onclick="filterRegion('sousse',this)">🏖 Sousse</div>
    <div class="region-pill" onclick="filterRegion('monastir',this)">🕌 Monastir</div>
    <div class="region-pill" onclick="filterRegion('mahdia',this)">⛵ Mahdia</div>
  </div>

  <section class="section" style="background:var(--gray);padding-top:16px;">
    <p class="section-sub">Nos meilleures offres cette semaine</p>
    <h2 class="section-title">Offres à la Une</h2>
    <div class="filter-tabs" id="home-tabs">
      <div class="filter-tab active" onclick="filterType('all',this,'home')">Tout</div>
      <div class="filter-tab" onclick="filterType('hotel',this,'home')">🏨 Hôtels</div>
      <div class="filter-tab" onclick="filterType('event',this,'home')">🎉 Événements</div>
      <div class="filter-tab" onclick="filterType('activite',this,'home')">🏄 Activités</div>
    </div>
    <div class="offers-grid" id="home-offers"><div style="color:var(--muted);padding:40px;">⏳ Chargement...</div></div>
  </section>

  <!-- Formulaire profilage -->
  <div class="profile-section" id="profil-section">
    <p class="section-sub">Votre expérience personnalisée</p>
    <h2 class="section-title" style="color:var(--navy);text-align:center;">Créez votre programme</h2>
    <p style="color:var(--muted);margin-bottom:36px;text-align:center;">Répondez à quelques questions et nous construirons votre séjour idéal.</p>
    <div class="profile-card">
      <div class="step-indicator" id="step-ind">
        <div class="step-dot active"></div><div class="step-dot"></div><div class="step-dot"></div><div class="step-dot"></div>
      </div>
      <div class="form-step active" id="step1">
        <h3>Qui êtes-vous ?</h3><p>Aidez-nous à personnaliser votre expérience</p>
        <div class="form-group">
          <label>Type de voyageur</label>
          <div class="choice-pills">
            <div class="choice-pill" onclick="selectPill(this,'type')">🇹🇳 Local</div>
            <div class="choice-pill" onclick="selectPill(this,'type')">✈️ Étranger</div>
          </div>
        </div>
        <div class="form-group">
          <label>Durée du séjour</label>
          <select id="pf-duree"><option value="">Sélectionner...</option><option>1 jour</option><option>2-3 jours</option><option>1 semaine</option><option>2 semaines</option></select>
        </div>
        <div class="form-nav"><button class="btn btn-primary" onclick="nextStep()">Suivant →</button></div>
      </div>
      <div class="form-step" id="step2">
        <h3>Vos intérêts</h3><p>Sélectionnez tout ce qui vous attire</p>
        <div class="choice-pills" style="gap:10px;">
          <div class="choice-pill" onclick="togglePill(this)">🏖 Plage</div>
          <div class="choice-pill" onclick="togglePill(this)">🕌 Culture</div>
          <div class="choice-pill" onclick="togglePill(this)">🍽 Gastronomie</div>
          <div class="choice-pill" onclick="togglePill(this)">🏄 Sports</div>
          <div class="choice-pill" onclick="togglePill(this)">🎭 Événements</div>
          <div class="choice-pill" onclick="togglePill(this)">🛍 Shopping</div>
          <div class="choice-pill" onclick="togglePill(this)">🌿 Nature</div>
          <div class="choice-pill" onclick="togglePill(this)">🎶 Musique</div>
        </div>
        <div class="form-nav">
          <button class="btn btn-outline" onclick="prevStep()">← Retour</button>
          <button class="btn btn-primary" onclick="nextStep()">Suivant →</button>
        </div>
      </div>
      <div class="form-step" id="step3">
        <h3>Budget & Région</h3><p>Pour des recommandations adaptées</p>
        <div class="form-group">
          <label>Budget par personne (DT)</label>
          <select id="pf-budget"><option value="">Sélectionner...</option><option>Moins de 200 DT</option><option>200 – 500 DT</option><option>500 – 1000 DT</option><option>Plus de 1000 DT</option></select>
        </div>
        <div class="form-group">
          <label>Région préférée</label>
          <div class="choice-pills">
            <div class="choice-pill" onclick="selectPill(this,'region')">Sousse</div>
            <div class="choice-pill" onclick="selectPill(this,'region')">Monastir</div>
            <div class="choice-pill" onclick="selectPill(this,'region')">Mahdia</div>
            <div class="choice-pill" onclick="selectPill(this,'region')">Tout</div>
          </div>
        </div>
        <div class="form-nav">
          <button class="btn btn-outline" onclick="prevStep()">← Retour</button>
          <button class="btn btn-primary" onclick="nextStep()">Suivant →</button>
        </div>
      </div>
      <div class="form-step" id="step4">
        <h3>Guide touristique</h3><p>Souhaitez-vous un guide pour votre séjour ?</p>
        <div class="guide-toggle selected" id="guide-yes" onclick="selectGuide('yes')">
          <div class="gt-icon">🧑‍🏫</div>
          <div><h4>Avec un guide</h4><p>Un expert local vous accompagne</p></div>
          <div class="radio"></div>
        </div>
        <div class="guide-toggle" id="guide-no" onclick="selectGuide('no')">
          <div class="gt-icon">🗺</div>
          <div><h4>En autonomie</h4><p>Explorez avec notre plan interactif</p></div>
          <div class="radio"></div>
        </div>
        <div class="form-nav">
          <button class="btn btn-outline" onclick="prevStep()">← Retour</button>
          <button class="btn btn-gold" onclick="genProgramme()">Générer mon programme ✦</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Avis home -->
  <section class="section">
    <p class="section-sub">Ce que disent nos voyageurs</p>
    <h2 class="section-title">Avis & Témoignages</h2>
    <div class="avis-grid" id="home-avis"><div style="color:var(--muted);">⏳ Chargement...</div></div>
  </section>

  <footer>
    <div class="footer-grid">
      <div class="footer-brand"><h3>Guidi<em>n</em>i</h3><p>La plateforme de tourisme du Sahel Tunisien. Réservez des hôtels, activités et événements à Sousse, Monastir et Mahdia.</p></div>
      <div class="footer-col"><h4>Explorer</h4><a onclick="showSec('offres')">Hôtels</a><a onclick="showSec('offres')">Événements</a><a onclick="showSec('offres')">Activités</a></div>
      <div class="footer-col"><h4>Services</h4><a onclick="showSec('programme')">Programme personnalisé</a><a href="taxi.php">Réservation Taxi</a><a>Guides touristiques</a></div>
      <div class="footer-col"><h4>Contact</h4><a>info@guidini.tn</a><a>+216 73 000 000</a><a>Sousse, Tunisie</a></div>
    </div>
    <div class="footer-bottom">© 2025 Guidini — Tous droits réservés · Sahel Tunisien</div>
  </footer>
</div>

<!-- ══ SEC OFFRES ══ -->
<div class="sec" id="sec-offres">
  <div class="sec-header"><h1>Toutes les Offres</h1><p>Hôtels · Événements · Activités dans le Sahel</p></div>
  <section class="section" style="background:var(--gray);">
    <?php if (!$logged): ?>
    <div class="guest-banner">
      <p>🔒 Connectez-vous pour ajouter des offres au panier.</p>
      <a href="login.php" class="btn btn-gold btn-sm">Se connecter</a>
    </div>
    <?php endif; ?>
    <div class="filter-tabs" id="offres-tabs">
      <div class="filter-tab active" onclick="filterType('all',this,'offres')">Tout</div>
      <div class="filter-tab" onclick="filterType('hotel',this,'offres')">🏨 Hôtels</div>
      <div class="filter-tab" onclick="filterType('event',this,'offres')">🎉 Événements</div>
      <div class="filter-tab" onclick="filterType('activite',this,'offres')">🏄 Activités</div>
    </div>
    <div class="region-bar" style="padding:0 0 18px;">
      <div class="region-pill active" onclick="filterRegionO('all',this)">Tout</div>
      <div class="region-pill" onclick="filterRegionO('sousse',this)">Sousse</div>
      <div class="region-pill" onclick="filterRegionO('monastir',this)">Monastir</div>
      <div class="region-pill" onclick="filterRegionO('mahdia',this)">Mahdia</div>
    </div>
    <div class="offers-grid" id="all-offers"><div style="color:var(--muted);padding:40px;">⏳ Chargement...</div></div>
  </section>
</div>

<!-- ══ SEC PROGRAMME ══ -->
<div class="sec" id="sec-programme">
  <div class="sec-header"><h1>Mon Programme</h1><p>Votre itinéraire personnalisé au Sahel</p></div>
  <div style="padding:40px;max-width:780px;margin:0 auto;" id="prog-content">
    <div style="text-align:center;padding:56px 20px;color:var(--muted);">
      <div style="font-size:56px;margin-bottom:14px;">🗺</div>
      <h3 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--navy);margin-bottom:6px;">Aucun programme encore</h3>
      <p>Remplissez le formulaire sur la page d'accueil pour générer votre programme.</p>
      <button class="btn btn-primary" style="margin-top:18px;" onclick="showSec('home');setTimeout(()=>document.getElementById('profil-section').scrollIntoView({behavior:'smooth'}),300)">Créer mon programme</button>
    </div>
  </div>
</div>

<!-- ══ SEC PANIER ══ -->
<div class="sec" id="sec-panier">
  <div class="sec-header"><h1>Mon Panier</h1><p>Vos offres sélectionnées</p></div>
  <div style="max-width:880px;margin:0 auto;padding:40px 24px;">
    <div id="cart-items"></div>
    <div id="cart-empty" style="text-align:center;padding:56px 0;display:none;">
      <div style="font-size:56px;margin-bottom:14px;">🛒</div>
      <h3 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--navy);margin-bottom:6px;">Panier vide</h3>
      <p style="color:var(--muted);">Ajoutez des offres pour commencer votre réservation.</p>
      <button class="btn btn-primary" style="margin-top:18px;" onclick="showSec('offres')">Voir les offres</button>
    </div>
    <div id="cart-summary-block"></div>
  </div>
</div>

<!-- ══ SEC AVIS ══ -->
<div class="sec" id="sec-avis">
  <div class="sec-header"><h1>Avis & Témoignages</h1><p>Ce que disent nos voyageurs</p></div>
  <section class="section">
    <div class="avis-grid" id="all-avis"><div style="color:var(--muted);">⏳ Chargement...</div></div>
    <div style="max-width:580px;margin:44px auto 0;background:var(--gray);border-radius:22px;padding:32px;">
      <h3 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--navy);margin-bottom:6px;">Laisser un avis</h3>
      <p style="color:var(--muted);font-size:13px;margin-bottom:18px;">Partagez votre expérience</p>
      <div class="form-group"><label>Votre nom</label><input type="text" id="avis-nom" placeholder="Ahmed Ben Ali" value="<?= $logged ? htmlspecialchars($user['nom']) : '' ?>"></div>
      <div class="form-group"><label>Pays</label><input type="text" id="avis-pays" placeholder="Tunisie 🇹🇳" value="Tunisie 🇹🇳"></div>
      <div class="form-group"><label>Note</label>
        <select id="avis-note">
          <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
          <option value="4">⭐⭐⭐⭐ Très bien</option>
          <option value="3">⭐⭐⭐ Bien</option>
          <option value="2">⭐⭐ Moyen</option>
        </select>
      </div>
      <div class="form-group"><label>Commentaire</label><textarea id="avis-text" rows="3" placeholder="Décrivez votre expérience..."></textarea></div>
      <button class="btn btn-primary" onclick="submitAvis()">Publier mon avis</button>
    </div>
  </section>
</div>

<!-- ══════════ JAVASCRIPT ══════════ -->
<script>
const LOGGED = <?= $logged ? 'true' : 'false' ?>;
let allOffers = [];
let currentFilter='all', currentRegion='all';
let currentFilterO='all', currentRegionO='all';
let currentStep=1, guideChoice='yes';

// Navigation
function showSec(id){
  document.querySelectorAll('.sec').forEach(s=>s.classList.remove('active'));
  document.getElementById('sec-'+id).classList.add('active');
  document.querySelectorAll('.nav-links a').forEach(a=>a.classList.remove('active'));
  const nav=document.getElementById('nav-'+id); if(nav) nav.classList.add('active');
  window.scrollTo(0,0);
  if(id==='offres')  renderAllOffers();
  if(id==='panier')  renderCart();
  if(id==='avis')    loadAvis('all-avis');
}

// ── OFFRES ──
async function loadOffers(){
  const res=await fetch('api/offres.php?action=list');
  const data=await res.json();
  allOffers=data.data||[];
  renderHomeOffers();
  loadAvis('home-avis');
}
function renderOffers(list,cid){
  const el=document.getElementById(cid);
  if(!list.length){el.innerHTML='<p style="color:var(--muted);padding:20px;">Aucune offre pour ce filtre.</p>';return;}
  el.innerHTML=list.map(o=>`
    <div class="offer-card">
      <div class="offer-img">
        ${o.badge?`<span class="offer-badge-pill">${o.badge}</span>`:''}
        ${o.image
          ? `<img src="${o.image}" alt="${o.nom}"
               style="width:100%;height:100%;object-fit:cover;display:block;"
               onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
             <div style="display:none;width:100%;height:100%;background:linear-gradient(135deg,var(--sky),var(--blue));align-items:center;justify-content:center;font-size:56px;">${o.emoji}</div>`
          : `<div style="width:100%;height:100%;background:linear-gradient(135deg,var(--sky),var(--blue));display:flex;align-items:center;justify-content:center;font-size:56px;">${o.emoji}</div>`
        }
      </div>
      <div class="offer-body">
        <div class="offer-type">${o.type==='hotel'?'🏨 Hôtel':o.type==='event'?'🎉 Événement':'🏄 Activité'}</div>
        <div class="offer-name">${o.nom}</div>
        <div class="offer-loc">📍 ${cap(o.region)}</div>
        <div class="stars">${'⭐'.repeat(parseInt(o.stars))}</div>
        <p style="font-size:12px;color:var(--muted);margin-top:7px;line-height:1.5;">${o.description||''}</p>
        <div class="offer-footer">
          <div class="offer-price">${parseFloat(o.prix).toFixed(0)} DT<span> / ${o.unite}</span></div>
          <button class="btn-add" onclick="addToCart(${o.id},'${esc(o.nom)}')">+ Panier</button>
        </div>
      </div>
    </div>`).join('');
}
function renderHomeOffers(){let l=allOffers;if(currentFilter!=='all')l=l.filter(o=>o.type===currentFilter);if(currentRegion!=='all')l=l.filter(o=>o.region===currentRegion);renderOffers(l,'home-offers');}
function renderAllOffers(){if(!allOffers.length){loadOffers();return;}let l=allOffers;if(currentFilterO!=='all')l=l.filter(o=>o.type===currentFilterO);if(currentRegionO!=='all')l=l.filter(o=>o.region===currentRegionO);renderOffers(l,'all-offers');}
function filterType(t,el,ctx){if(ctx==='home'){currentFilter=t;document.querySelectorAll('#home-tabs .filter-tab').forEach(x=>x.classList.remove('active'));el.classList.add('active');renderHomeOffers();}else{currentFilterO=t;document.querySelectorAll('#offres-tabs .filter-tab').forEach(x=>x.classList.remove('active'));el.classList.add('active');renderAllOffers();}}
function filterRegion(r,el){currentRegion=r;document.querySelectorAll('.region-bar .region-pill').forEach(p=>p.classList.remove('active'));el.classList.add('active');renderHomeOffers();}
function filterRegionO(r,el){currentRegionO=r;document.querySelectorAll('#sec-offres .region-pill').forEach(p=>p.classList.remove('active'));el.classList.add('active');renderAllOffers();}

// ── PANIER ──
async function addToCart(id,nom){
  if(!LOGGED){if(confirm(`Connectez-vous pour ajouter "${nom}" au panier.\nVoulez-vous vous connecter ?`))window.location.href='login.php?redirect=menu.php';return;}
  const fd=new FormData();fd.append('action','add');fd.append('offre_id',id);
  const res=await fetch('api/panier.php',{method:'POST',body:fd});
  const data=await res.json();
  if(data.success){showToast('✓ Ajouté au panier');document.getElementById('cart-count').textContent=data.count;}
  else showToast('Erreur : '+data.message,true);
}
async function renderCart(){
  if(!LOGGED){document.getElementById('cart-items').innerHTML='';document.getElementById('cart-empty').style.display='block';document.getElementById('cart-summary-block').innerHTML='';return;}
  const res=await fetch('api/panier.php?action=get');
  const data=await res.json();
  const items=data.data||[],total=data.total||0;
  const el=document.getElementById('cart-items'),emp=document.getElementById('cart-empty'),sum=document.getElementById('cart-summary-block');
  if(!items.length){el.innerHTML='';emp.style.display='block';sum.innerHTML='';return;}
  emp.style.display='none';
  el.innerHTML=items.map(i=>`<div class="cart-item"><div class="cart-item-img">${i.emoji}</div><div class="cart-item-info"><h4>${i.nom}</h4><p>📍 ${cap(i.region)} · Qté : ${i.quantite}</p></div><div class="cart-item-price">${(parseFloat(i.prix)*i.quantite).toFixed(0)} DT<span style="font-size:11px;font-weight:400;color:var(--muted);"> / ${i.unite}</span></div><button class="remove-btn" onclick="removeFromCart(${i.id})">✕</button></div>`).join('');
  sum.innerHTML=`<div class="cart-summary"><h3>Récapitulatif</h3><div class="cart-row"><span>${items.length} offre(s)</span><span>${parseFloat(total).toFixed(0)} DT</span></div><div class="cart-row"><span>Frais de service</span><span>Gratuit</span></div><div class="cart-row total"><span>Total</span><span>${parseFloat(total).toFixed(0)} DT</span></div><button class="btn btn-gold" style="width:100%;justify-content:center;padding:14px;font-size:15px;border-radius:12px;margin-top:8px;" onclick="checkout()">Confirmer et payer</button></div>`;
  document.getElementById('cart-count').textContent=items.length;
}
async function removeFromCart(id){const fd=new FormData();fd.append('action','remove');fd.append('id',id);await fetch('api/panier.php',{method:'POST',body:fd});showToast('Offre retirée');renderCart();}
async function checkout(){showToast('✓ Réservation confirmée !');const fd=new FormData();fd.append('action','clear');setTimeout(async()=>{await fetch('api/panier.php',{method:'POST',body:fd});renderCart();},1500);}

// ── FORMULAIRE PROFILAGE ──
function nextStep(){if(currentStep<4){document.getElementById('step'+currentStep).classList.remove('active');currentStep++;document.getElementById('step'+currentStep).classList.add('active');updateStepInd();}}
function prevStep(){if(currentStep>1){document.getElementById('step'+currentStep).classList.remove('active');currentStep--;document.getElementById('step'+currentStep).classList.add('active');updateStepInd();}}
function updateStepInd(){document.querySelectorAll('.step-dot').forEach((d,i)=>{d.classList.remove('active','done');if(i+1===currentStep)d.classList.add('active');else if(i+1<currentStep)d.classList.add('done');});}
function selectPill(el,g){el.closest('.choice-pills').querySelectorAll('.choice-pill').forEach(p=>p.classList.remove('selected'));el.classList.add('selected');}
function togglePill(el){el.classList.toggle('selected');}
function selectGuide(v){guideChoice=v;document.getElementById('guide-yes').classList.toggle('selected',v==='yes');document.getElementById('guide-no').classList.toggle('selected',v==='no');document.getElementById('guide-yes').querySelector('.radio').style.background=v==='yes'?'var(--navy)':'';document.getElementById('guide-no').querySelector('.radio').style.background=v==='no'?'var(--navy)':'';}

async function genProgramme(){
  if(!LOGGED){showToast('⚠️ Connectez-vous pour créer un programme');return;}
  const typeVoyageur=document.querySelector('#step1 .choice-pill.selected')?.textContent||'';
  const duree=document.getElementById('pf-duree').value;
  const interets=[...document.querySelectorAll('#step2 .choice-pill.selected')].map(e=>e.textContent).join(', ');
  const budget=document.getElementById('pf-budget').value;
  const regionPref=document.querySelector('#step3 .choice-pill.selected')?.textContent||'Tout';
  const fd=new FormData();
  fd.append('action','save');fd.append('type_voyageur',typeVoyageur);fd.append('duree',duree);fd.append('interets',interets);fd.append('budget',budget);fd.append('region_pref',regionPref);fd.append('avec_guide',guideChoice==='yes'?1:0);
  fetch('api/programme.php',{method:'POST',body:fd});
  const jours=[
    {j:1,t:'Arrivée & Découverte',l:'Sousse',a:["Accueil à l'aéroport","Check-in hôtel","Promenade en médina","Dîner traditionnel"]},
    {j:2,t:'Plage & Culture',l:'Sousse',a:['Matinée plage','Musée archéologique','Tour de la Kasbah','Coucher de soleil']},
    {j:3,t:'Excursion Monastir',l:'Monastir',a:['Visite du Ribat','Mausolée Bourguiba','Plongée côtière','Shopping médina']},
    {j:4,t:'Perle du Sahel',l:'Mahdia',a:['Balade en calèche','Vieille ville & port','Poissons frais','Nuit de la Médina']},
  ];
  document.getElementById('prog-content').innerHTML=
    `<h2 style="font-family:'Playfair Display',serif;font-size:26px;color:var(--navy);margin-bottom:22px;">Votre programme ${guideChoice==='yes'?'avec guide 🧑‍🏫':'en autonomie 🗺'}</h2>`+
    jours.map(j=>`<div class="prog-day"><div class="prog-day-num"><div class="day-n">${j.j}</div><div class="day-lbl">Jour</div></div><div class="prog-day-body"><h4>${j.t} — ${j.l}</h4><div class="acts">${j.a.map(a=>`<span class="act-tag">${a}</span>`).join('')}</div></div></div>`).join('')+
    `<div style="text-align:center;margin-top:22px;"><button class="btn btn-gold" onclick="showSec('offres')">Ajouter des offres au panier</button></div>`;
  showSec('programme');showToast('✓ Programme généré !');
}

// ── AVIS ──
async function loadAvis(cid){
  const el=document.getElementById(cid);if(!el)return;
  const res=await fetch('avis.php?action=list');
  const data=await res.json();
  renderAvis(data.data||[],cid);
}
function renderAvis(list,cid){
  const el=document.getElementById(cid);if(!el)return;
  if(!list.length){el.innerHTML='<p style="color:var(--muted);">Aucun avis encore.</p>';return;}
  el.innerHTML=list.map(a=>`<div class="avis-card"><div class="reviewer"><div class="reviewer-avatar">${(a.nom||'?')[0].toUpperCase()}</div><div><div class="reviewer-name">${a.nom}</div><div class="reviewer-meta">${a.pays||'Tunisie 🇹🇳'} · ${'⭐'.repeat(parseInt(a.note))}</div></div></div><p class="avis-text">"${a.commentaire}"</p></div>`).join('');
}
async function submitAvis(){
  const nom=document.getElementById('avis-nom').value.trim();
  const texte=document.getElementById('avis-text').value.trim();
  const note=document.getElementById('avis-note').value;
  const pays=document.getElementById('avis-pays').value.trim()||'Tunisie 🇹🇳';
  if(!nom||!texte){showToast('⚠️ Remplissez tous les champs');return;}
  const fd=new FormData();fd.append('action','submit');fd.append('nom',nom);fd.append('texte',texte);fd.append('note',note);fd.append('pays',pays);
  const res=await fetch('avis.php',{method:'POST',body:fd});
  const data=await res.json();
  if(data.success){document.getElementById('avis-nom').value='';document.getElementById('avis-text').value='';loadAvis('all-avis');showToast('✓ Avis publié !');}
  else showToast('Erreur : '+data.message,true);
}

// ── UTILS ──
function cap(s){return s?s.charAt(0).toUpperCase()+s.slice(1):'';}
function esc(s){return(s||'').replace(/'/g,"\\'")}
function showToast(msg,isErr=false){const t=document.getElementById('toast');t.textContent=msg;t.style.background=isErr?'var(--danger)':'var(--navy)';t.classList.add('show');setTimeout(()=>t.classList.remove('show'),3200);}
async function initCartCount(){if(!LOGGED)return;const res=await fetch('api/panier.php?action=get');const data=await res.json();if(data.success&&data.count)document.getElementById('cart-count').textContent=data.count;}

loadOffers();
initCartCount();
</script>
</body>
</html>