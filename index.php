<?php
// index.php — Page d'accueil / Splash
require_once 'includes/session.php';

// Si déjà connecté, rediriger directement
if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin/dashboard.php' : 'menu.php'));
    exit;
}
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
body{margin:0;padding:0;}
#splash{
  background:linear-gradient(160deg,#04418F 0%,#0a5cb5 45%,#3FAAD8 100%);
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  min-height:100vh;position:relative;overflow:hidden;
}
.fsh{position:absolute;border-radius:50%;opacity:.07;background:#FEB831;pointer-events:none;}
.fsh:nth-child(1){width:320px;height:320px;top:-100px;right:-80px;animation:float 8s ease-in-out infinite;}
.fsh:nth-child(2){width:200px;height:200px;bottom:60px;left:-50px;animation:float 11s ease-in-out infinite .5s;}
.fsh:nth-child(3){width:110px;height:110px;top:40%;right:8%;animation:float 7s ease-in-out infinite 1s;}
.splash-inner{position:relative;z-index:1;text-align:center;padding:20px;}
.splash-logo{font-family:'Playfair Display',serif;font-size:52px;font-weight:900;color:#fff;margin-bottom:8px;animation:fadeDown .8s ease both;}
.splash-logo em{color:#FEB831;font-style:normal;}
.splash-tagline{font-size:14px;color:rgba(255,255,255,.65);letter-spacing:4px;text-transform:uppercase;margin-bottom:52px;animation:fadeDown .9s ease .1s both;}
.cards{display:flex;gap:22px;flex-wrap:wrap;justify-content:center;animation:fadeUp .9s ease .2s both;}
.card{background:rgba(255,255,255,.11);backdrop-filter:blur(18px);border:1.5px solid rgba(255,255,255,.22);border-radius:24px;padding:38px 30px;text-align:center;width:220px;transition:all .3s;cursor:pointer;text-decoration:none;}
.card:hover{background:rgba(255,255,255,.2);transform:translateY(-8px);border-color:#FEB831;}
.card .icon{font-size:46px;margin-bottom:14px;}
.card h3{font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:#fff;margin-bottom:8px;}
.card p{font-size:13px;color:rgba(255,255,255,.65);line-height:1.6;margin-bottom:20px;}
.btn-card{display:inline-block;padding:10px 26px;border-radius:50px;font-size:14px;font-weight:700;transition:all .2s;text-decoration:none;}
.btn-guest{background:rgba(255,255,255,.13);color:#fff;border:1.5px solid rgba(255,255,255,.35);}
.btn-client{background:#FEB831;color:#04418F;border:none;}
.btn-admin-c{background:rgba(255,255,255,.08);color:rgba(255,255,255,.8);border:1.5px solid rgba(255,255,255,.2);}
.splash-footer{margin-top:44px;font-size:13px;color:rgba(255,255,255,.4);animation:fadeUp 1s ease .4s both;}
@keyframes float{0%,100%{transform:translateY(0);}50%{transform:translateY(-22px);}}
@keyframes fadeDown{from{opacity:0;transform:translateY(-20px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
</style>
</head>
<body>
<div id="splash">
  <div class="fsh"></div>
  <div class="fsh"></div>
  <div class="fsh"></div>

  <div class="splash-inner">
    <div class="splash-logo">✦ Gui<em>dini</em></div>
    <p class="splash-tagline">Découvrez le Sahel Tunisien</p>

    <div class="cards">
      <!-- Visiteur -->
      <a href="menu.php" class="card">
        <div class="icon">🌍</div>
        <h3>Visiteur</h3>
        <p>Explorez les offres sans compte. Créez-en un pour réserver.</p>
        <span class="btn-card btn-guest">Explorer</span>
      </a>

      <!-- Client -->
      <a href="login.php" class="card">
        <div class="icon">👤</div>
        <h3>Mon Compte</h3>
        <p>Connectez-vous ou créez un compte pour accéder à toutes les fonctionnalités.</p>
        <span class="btn-card btn-client">Connexion</span>
      </a>

      <!-- Admin -->
      <a href="login.php?mode=admin" class="card">
        <div class="icon">⚙️</div>
        <h3>Administration</h3>
        <p>Accès réservé aux administrateurs de la plateforme.</p>
        <span class="btn-card btn-admin-c">Admin</span>
      </a>
    </div>

    <p class="splash-footer">© 2025 Guidini · Sahel Tunisien</p>
  </div>
</div>
</body>
</html>