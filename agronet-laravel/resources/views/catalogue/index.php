<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AgroNet - Acceuil</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="icon" href="agronet-laravel/img/fleur.png" type="image/x-icon">
<style>
/* ═══════════ TOKENS ═══════════ */
:root {
  --g1:  #2D7A2D;   /* vert foncé principal */
  --g2:  #4CAF50;   /* vert moyen */
  --g3:  #8BC34A;   /* vert clair */
  --g4:  #C8E6C9;   /* vert très clair */
  --g5:  #F1F8F1;   /* fond vert pâle */
  --olive:#6B8E23;  /* vert olive accent */
  --white:#FFFFFF;
  --gray: #F5F5F5;
  --text: #1A1A1A;
  --muted:#666666;
  --border:#DDE8DD;
  --shadow:0 4px 20px rgba(45,122,45,.12);
  --shadow-lg:0 12px 40px rgba(45,122,45,.18);
  --r:12px;
  --r-lg:20px;
}

*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
html{font-size:15px;scroll-behavior:smooth;}
body{font-family:'Poppins',sans-serif;background:var(--white);color:var(--text);line-height:1.6;overflow-x:hidden;}
a{text-decoration:none;color:inherit;}
img{max-width:100%;display:block;}

/* ═══════════ ANIMATIONS ═══════════ */
@keyframes fadeUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
@keyframes leafSway{0%,100%{transform:rotate(-3deg)}50%{transform:rotate(3deg)}}
@keyframes pulse{0%,100%{transform:scale(1)}50%{transform:scale(1.04)}}
@keyframes slideRight{from{transform:translateX(-100%);opacity:0}to{transform:translateX(0);opacity:1}}
@keyframes countUp{from{opacity:0;transform:scale(.85)}to{opacity:1;transform:scale(1)}}

.anim-1{animation:fadeUp .6s ease both;}
.anim-2{animation:fadeUp .6s .1s ease both;}
.anim-3{animation:fadeUp .6s .2s ease both;}
.anim-4{animation:fadeUp .6s .3s ease both;}
.anim-5{animation:fadeUp .6s .4s ease both;}

/* ═══════════ NAVBAR ═══════════ */
.navbar{
  background:var(--white);
  border-bottom:1px solid var(--border);
  height:64px;
  display:flex;align-items:center;justify-content:space-between;
  padding:0 2.5rem;
  position:sticky;top:0;z-index:999;
  box-shadow:0 2px 12px rgba(0,0,0,.06);
}
.nav-logo{
  display:flex;align-items:center;gap:.5rem;
  font-size:1.35rem;font-weight:700;color:var(--g1);
  cursor:pointer;
}
.nav-logo-leaf{
  width:36px;height:36px;
  background:linear-gradient(135deg,var(--g1),var(--g2));
  border-radius:50% 50% 50% 20%;
  display:flex;align-items:center;justify-content:center;
  color:white;font-size:1rem;
  animation:leafSway 3s ease infinite;
}
.nav-actions{display:flex;gap:.75rem;align-items:center;}
.btn-outline{
  background:none;border:1.5px solid var(--g1);
  color:var(--g1);border-radius:30px;
  padding:.45rem 1.4rem;font-size:.82rem;font-weight:600;
  cursor:pointer;transition:all .2s;
  font-family:'Poppins',sans-serif;
}
.btn-outline:hover{background:var(--g1);color:white;}
.btn-filled{
  background:var(--g1);color:white;
  border:1.5px solid var(--g1);
  border-radius:30px;padding:.45rem 1.4rem;
  font-size:.82rem;font-weight:600;
  cursor:pointer;transition:all .2s;
  font-family:'Poppins',sans-serif;
}
.btn-filled:hover{background:#256325;transform:translateY(-1px);box-shadow:var(--shadow);}

/* ═══════════ HERO ═══════════ */
.hero{
  background:#f0f4e6;
  padding:5rem 2.5rem 4rem;
  display:grid;grid-template-columns:1fr 1fr;
  gap:3rem;align-items:center;
  max-width:1200px;margin:0 auto;
}
.hero-eyebrow{
  display:inline-flex;align-items:center;gap:.35rem;
  background:var(--g4);color:var(--g1);
  font-size:.72rem;font-weight:600;
  padding:.28rem .85rem;border-radius:30px;
  margin-bottom:1rem;letter-spacing:.04em;
  text-transform:uppercase;
}
.hero h1{
  font-size:2.6rem;font-weight:800;
  color:var(--g1);line-height:1.15;
  margin-bottom:.85rem;
}
.hero h1 span{color:var(--g2);}
.hero-sub{
  font-size:.92rem;color:var(--muted);
  margin-bottom:2rem;max-width:420px;
  line-height:1.75;
}
.hero-btns{display:flex;gap:.85rem;flex-wrap:wrap;}
.btn-hero-main{
  background:var(--g1);color:white;
  border:none;border-radius:30px;
  padding:.75rem 2.2rem;
  font-size:.9rem;font-weight:700;
  cursor:pointer;transition:all .25s;
  font-family:'Poppins',sans-serif;
  box-shadow:0 4px 18px rgba(45,122,45,.35);
}
.btn-hero-main:hover{background:#256325;transform:translateY(-2px);box-shadow:0 8px 28px rgba(45,122,45,.45);}
.btn-hero-ghost{
  background:white;color:var(--g1);
  border:1.5px solid var(--g1);
  border-radius:30px;padding:.73rem 2rem;
  font-size:.9rem;font-weight:600;
  cursor:pointer;transition:all .25s;
  font-family:'Poppins',sans-serif;
}
.btn-hero-ghost:hover{background:var(--g5);}

/* Hero image area */
.hero-img-wrap{
  position:relative;
  border-radius:var(--r-lg);overflow:hidden;
  box-shadow:var(--shadow-lg);
  animation:float 4s ease infinite;
}

/* ═══════════ AMBITION ═══════════ */
.section-ambition{
  padding:5rem 2.5rem;
  max-width:1200px;margin:0 auto;
}
.ambition-title{
  font-size:2.6rem;font-weight:800;
  text-transform:uppercase;letter-spacing:.15em;
  color:var(--g2);margin-bottom:.5rem;
}
.ambition-grid{
  display:grid;grid-template-columns:1fr 1fr;
  gap:3rem;align-items:center;
  margin-top:2rem;
}
.ambition-img{
  height:340px;border-radius:var(--r-lg);overflow:hidden;
  background:linear-gradient(135deg,#2d6a2d,#4caf50);
  display:flex;align-items:center;justify-content:center;
  font-size:5rem;box-shadow:var(--shadow-lg);
}

.ambition-tag{
  font-size:.78rem;font-weight:700;color:var(--g1);
  margin-bottom:.5rem;
}
.ambition-content p{
  font-size:.88rem;color:var(--muted);
  margin-bottom:.85rem;line-height:1.8;
}

/* ═══════════ ESPACES B2C / B2B ═══════════ */
.section-espaces{
  background:#f0f4e6;
  padding:5rem 2.5rem;
}
.section-espaces-inner{
  max-width:1200px;margin:0 auto;
}
.espaces-grid{
  display:grid;grid-template-columns:1fr 1fr;
  gap:2rem;margin-top:3rem;
}
.espace-card{
  border-radius:var(--r-lg);
  padding:2rem;
  position:relative;overflow:hidden;
}
.espace-card.b2c{
  background:white;
  border:2px solid var(--border);
}
.espace-card.b2b{
  background:var(--g1);
}
.espace-icon{
  font-size:2.2rem;margin-bottom:1rem;
}
.espace-card h3{
  font-size:1.5rem;font-weight:800;
  margin-bottom:.85rem;
}
.espace-card.b2c h3{color:var(--g1);}
.espace-card.b2b h3{color:white;}
.espace-card p{
  font-size:.85rem;line-height:1.8;
  margin-bottom:1.25rem;
}
.espace-card.b2c p{color:var(--muted);}
.espace-card.b2b p{color:rgba(255,255,255,.8);}
.espace-list{
  list-style:none;
  display:flex;flex-direction:column;gap:.5rem;
  margin-bottom:1.5rem;
}
.espace-list li{
  display:flex;align-items:flex-start;gap:.5rem;
  font-size:.83rem;
}
.espace-card.b2c .espace-list li{color:var(--text);}
.espace-card.b2b .espace-list li{color:rgba(255,255,255,.9);}
.espace-list li::before{
  content:'✓';
  font-weight:700;font-size:.8rem;flex-shrink:0;margin-top:.12rem;
}
.espace-card.b2c .espace-list li::before{color:var(--g1);}
.espace-card.b2b .espace-list li::before{color:var(--g3);}
.espace-desc{
  font-size:.8rem;font-style:italic;
  padding-top:1rem;border-top:1px solid;
}
.espace-card.b2c .espace-desc{color:var(--muted);border-color:var(--border);}
.espace-card.b2b .espace-desc{color:rgba(255,255,255,.65);border-color:rgba(255,255,255,.2);}

/* Déco cercle B2B */
.espace-card.b2b::before{
  content:'';position:absolute;
  top:-60px;right:-60px;
  width:200px;height:200px;
  background:rgba(255,255,255,.06);
  border-radius:50%;
}
.espace-card.b2b::after{
  content:'';position:absolute;
  bottom:-40px;right:40px;
  width:130px;height:130px;
  background:rgba(255,255,255,.04);
  border-radius:50%;
}

/* ═══════════ AVANTAGES ═══════════ */
.section-avantages{
  padding:5rem 2.5rem;
  max-width:1200px;margin:0 auto;
  text-align:center;
}
.section-avantages h2{
  font-size:1.5rem;font-weight:800;
  color:var(--text);margin-bottom:.4rem;
}
.section-avantages .sub{
  font-size:.88rem;color:var(--muted);margin-bottom:3rem;
}
.avantages-bg{
  background-image: url(img/table.png);
  border-radius:var(--r-lg);
  padding:3rem 2rem;
  position:relative;overflow:hidden;
  height: 750px;
}

/* Background image simulation */
.avantages-grid{
  display:grid;grid-template-columns:repeat(3,1fr);
  gap:1.5rem;position:relative;z-index:1;
}
.avantage-card{
  background:rgba(255,255,255,.9);
  backdrop-filter:blur(8px);
  border-radius:var(--r);
  padding:2rem 1.5rem;
  box-shadow:var(--shadow);
  transition:all .25s;
  margin-top: 200px;
}
.avantage-card:hover{transform:translateY(-4px);box-shadow:var(--shadow-lg);}
.av-title{
  font-size:1rem;font-weight:700;
  color:var(--g1);margin-bottom:.55rem;
}
.av-desc{font-size:.82rem;color:var(--muted);line-height:1.7;}

/* ═══════════ CTA AVENTURE ═══════════ */
.section-cta{
  padding:5rem 2.5rem;
  max-width:1200px;margin:0 auto;
}
.cta-inner{
  border-radius:var(--r-lg);overflow:hidden;
  position:relative;
  background:linear-gradient(135deg,var(--g1),#3d9140);
  padding:4rem 3rem;
  text-align:center;
}
.cta-inner::before{
  content:'';position:absolute;inset:0;
  background:
    radial-gradient(circle at 20% 50%,rgba(255,255,255,.06),transparent 50%),
    radial-gradient(circle at 80% 20%,rgba(255,255,255,.04),transparent 40%);
}
.cta-tag{
  display:inline-block;
  background:rgba(255,255,255,.15);
  color:rgba(255,255,255,.9);
  font-size:.72rem;font-weight:600;
  letter-spacing:.08em;text-transform:uppercase;
  padding:.28rem .85rem;border-radius:30px;
  margin-bottom:1.25rem;
}
.cta-inner h2{
  font-size:2rem;font-weight:800;
  color:white;margin-bottom:.65rem;
  font-style: italic;
}
.cta-inner p{
  font-size:.9rem;color:rgba(255,255,255,.75);
  margin-bottom:2rem;max-width:500px;margin-left:auto;margin-right:auto;
}

/* Image simulée dans le CTA */
.cta-photo{
  width:100%;max-width:700px;height:280px;
  border-radius:var(--r);
  background:rgba(0,0,0,.25);
  display:flex;align-items:center;justify-content:center;
  font-size:4rem;letter-spacing:1rem;
  margin:0 auto 2rem;overflow:hidden;
  position:relative;z-index:1;
}

.btn-cta-big{
  background:white;color:var(--g1);
  border:none;border-radius:30px;
  padding:.9rem 3.5rem;
  font-size:1rem;font-weight:700;
  cursor:pointer;transition:all .25s;
  font-family:'Poppins',sans-serif;
  position:relative;z-index:1;
  box-shadow:0 4px 20px rgba(0,0,0,.2);
  display:inline-block;
}
.btn-cta-big:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(0,0,0,.3);}

/* ═══════════ FOOTER ═══════════ */
.footer{
  background:var(--g5);
  border-top:1px solid var(--border);
  padding:3rem 2.5rem 1.5rem;
}
.footer-inner{
  max-width:1200px;margin:0 auto;
}
.footer-top{
  display:grid;grid-template-columns:1fr 1fr 1fr;
  gap:2rem;margin-bottom:2rem;
}
.footer-col-title{
  font-size:.82rem;font-weight:700;
  color:var(--g1);text-transform:uppercase;
  letter-spacing:.08em;margin-bottom:.85rem;
}
.footer-contact p{
  font-size:.8rem;color:var(--muted);
  margin-bottom:.35rem;
  display:flex;align-items:center;gap:.4rem;
}
.footer-links{display:flex;flex-direction:column;gap:.4rem;}
.footer-link{
  font-size:.8rem;color:var(--muted);
  cursor:pointer;transition:color .2s;
}
.footer-link:hover{color:var(--g1);}
.footer-social{display:flex;gap:.75rem;flex-wrap:wrap;}
.social-btn{
  background:var(--g1);color:white;
  border:none;border-radius:8px;
  padding:.38rem .85rem;font-size:.75rem;font-weight:600;
  cursor:pointer;transition:all .2s;
  font-family:'Poppins',sans-serif;
}
.social-btn:hover{background:#256325;transform:translateY(-1px);}
.footer-bottom{
  border-top:1px solid var(--border);
  padding-top:1.25rem;
  display:flex;align-items:center;justify-content:space-between;
  flex-wrap:wrap;gap:.5rem;
}
.footer-copy{font-size:.75rem;color:var(--muted);}
.footer-copy strong{color:var(--g1);}

/* ═══════════ TOAST ═══════════ */
#toast-wrap{position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;display:flex;flex-direction:column;gap:.5rem;}
.toast{
  background:var(--g1);color:white;
  border-radius:10px;padding:.75rem 1.2rem;
  font-size:.82rem;font-weight:500;
  box-shadow:var(--shadow-lg);
  animation:fadeUp .35s cubic-bezier(.34,1.56,.64,1);
  display:flex;align-items:center;gap:.5rem;
  font-family:'Poppins',sans-serif;
}

/* ═══════════ RESPONSIVE ═══════════ */
@media(max-width:900px){
  .hero{grid-template-columns:1fr;padding:3rem 1.5rem;}
  .hero h1{font-size:2rem;}
  .hero-img-wrap{display:none;}
  .ambition-grid{grid-template-columns:1fr;}
  .espaces-grid{grid-template-columns:1fr;}
  .avantages-grid{grid-template-columns:1fr;}
  .footer-top{grid-template-columns:1fr;}
  .navbar{padding:0 1.25rem;}
  .section-ambition,.section-avantages,.section-cta{padding:3rem 1.5rem;}
  .section-espaces{padding:3rem 1.5rem;}
}
</style>
</head>
<body>

<div id="toast-wrap"></div>

<!-- ═══════════════════════════════════
     NAVBAR
═══════════════════════════════════ -->
<nav class="navbar">
  <div class="nav-logo">
    <img src="agronet-laravel/img/logo.png" alt="Logo AgroNet" style="width:156px;height:156px;">
  
  </div>
  <div class="nav-actions">
    <button class="btn-outline" <a href="connexion.php" >SE CONNECTER </a> </button> 
    <button class="btn-filled" >CRÉER UN COMPTE</button>
    <a href=""></a>
  </div>
</nav>

<!-- ═══════════════════════════════════
     HERO
═══════════════════════════════════ -->
<div style="background:#f0f4e6;">
<div class="hero">
  <div class="hero-text">
    <div class="hero-eyebrow anim-1">🌱 Agriculture durable</div>
    <h1 class="anim-2" style="font-style: italic;">Bienvenu sur<br><span>AgroNet</span></h1>
    <p class="hero-sub anim-3">Rejoignez-nous pour la promotion de l'agriculture locale et internationale des différents acteurs et entreprises qui sont dans ce secteur.</p>
  </div>

  <div class="hero-img">
    <img src="img/artagro.png" alt="Image d'agriculture" style="width:556px;height:356px;border-radius: 10px;
    animation:float 4s ease infinite;">
  </div>
</div>
</div>

<!-- ═══════════════════════════════════
     NOTRE AMBITION
═══════════════════════════════════ -->
<div class="section-ambition">
  <div class="ambition-title anim-1" style="font-style: italic;">NOTRE AMBITION</div>
  <div style="width:48px;height:3px;background:var(--g2);border-radius:2px;margin-bottom:1rem;"></div>

  <div class="ambition-grid">
    <!-- Image côté gauche -->
    <div class="ambition-img anim-2">
      <img src="img/poto.png" alt="Image d'ambition" style="width:100%;height:100%;object-fit:cover;">
    </div>

    <!-- Contenu côté droit -->
    <div class="ambition-content anim-3">
      <div class="ambition-tag" style="font-size:1.25rem;font-weight:700;">Soutenir des pratiques agricoles durables</div>
      <p>Chez Agronet, nous nous efforçons de connecter les producteurs et les consommateurs, en promouvant une agriculture durable. Notre mission est de soutenir les exploitations locales et internationales, d'encourager des pratiques respectueuses de l'environnement, bénéfiques à la fois pour la nature et pour la communauté.</p>
      <p>La plateforme fonctionne en deux volets : B2C (Business to Consumer), permettant aux consommateurs d'accéder directement aux produits agricoles, et B2B (Business to Business), facilitant les échanges entre professionnels du secteur.</p>
      <p>En fournissant des ressources et une plateforme de collaboration, nous visons à créer un réseau dynamique où chacun peut contribuer à un système alimentaire plus sain et profiter des avantages de produits frais et locaux.</p>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════
     ESPACES B2C & B2B
═══════════════════════════════════ -->
<div class="section-espaces">
  <div class="section-espaces-inner">
    <div style="text-align:center;margin-bottom:.5rem;">
      <span style="font-size:2.6rem;font-weight:700;text-transform:uppercase;letter-spacing:.15em;color:var(--g2);font-style: italic;">NOS ESPACES</span>
    </div>

    <div class="espaces-grid">

      <!-- B2C -->
      <div class="espace-card b2c anim-2">
        <h3>Espace B2C</h3>
        <p>L'espace B2C (Business to Consumer) d'Agronet est dédié aux particuliers. Il permet aux consommateurs d'acheter directement des produits agricoles auprès des producteurs locaux.</p>
        <p>Grâce à cet espace, les utilisateurs peuvent :</p>
        <ul class="espace-list">
          <li>Consulter les produits disponibles (fruits, légumes, etc.)</li>
          <li>Passer commande facilement</li>
          <li>Entrer en contact avec les producteurs</li>
        </ul>
        <div class="espace-desc">
          L'objectif est de faciliter l'accès à des produits frais, locaux et de qualité, tout en soutenant directement les agriculteurs.
        </div>
      </div>

      <!-- B2B -->
      <div class="espace-card b2b anim-3">
        <h3>Espace B2B</h3>
        <p>L'espace B2B (Business to Business) d'Agronet est destiné aux professionnels du secteur agricole et commercial. Il permet aux entreprises (agriculteurs, grossistes, restaurants, distributeurs, etc.) d'échanger et de faire des affaires entre elles.</p>
        <p style="color:rgba(255,255,255,.8);">Grâce à cet espace, les utilisateurs peuvent :</p>
        <ul class="espace-list">
          <li>Acheter et vendre en grande quantité</li>
          <li>Établir des partenariats commerciaux</li>
          <li>Négocier directement avec d'autres professionnels</li>
        </ul>
        <div class="espace-desc">
          L'objectif est de faciliter les échanges commerciaux, développer les opportunités d'affaires et structurer le marché agricole.
        </div>
      </div>

    </div>
  </div>
</div>

<!-- ═══════════════════════════════════
     AVANTAGES
═══════════════════════════════════ -->
<div class="section-avantages">
  <h2 class="anim-1">Les avantages d'être membre d'Agronet</h2>
  <p class="sub anim-2">Rejoignez une communauté engagée pour l'agriculture africaine</p>

  <div class="avantages-bg">
    <div class="avantages-grid">

      <div class="avantage-card anim-2">
        <img src="img/com.png" alt="Feuille" style="width:177px;height:148px;margin-bottom:1rem;margin-left:auto;margin-right:auto;
        border-radius: 50%;">
        <div class="av-title">Communauté</div>
        <div class="av-desc">Connecter directement agriculteurs, consommateurs et partenaires commerciaux dans un écosystème de confiance.</div>
      </div>

      <div class="avantage-card anim-3">
        <img src="img/op.png" alt="Feuille" style="width:177px;height:148px;margin-bottom:1rem;margin-left:auto;margin-right:auto;
        border-radius: 50%;">
        <div class="av-title">Opportunités</div>
        <div class="av-desc">Développer des partenariats solides et augmenter ses ventes grâce à une visibilité accrue sur la plateforme.</div>
      </div>

      <div class="avantage-card anim-4">
        <img src="img/eg.png" alt="Feuille" style="width:177px;height:148px;margin-bottom:1rem;margin-left:auto;margin-right:auto;
        border-radius: 50%;">
        <div class="av-title">Engagement</div>
        <div class="av-desc">Participer à une agriculture durable et responsable, respectueuse de l'environnement et des communautés locales.</div>
      </div>

    </div>
  </div>
</div>

<!-- ═══════════════════════════════════
     CTA COMMENCER L'AVENTURE
═══════════════════════════════════ -->
<div class="section-cta">
  <div class="cta-inner">
    <div class="cta-tag">🚀 Rejoignez-nous dès aujourd'hui</div>
    <h2>Commencer l'aventure</h2>
    <p>Des milliers d'agriculteurs et d'acheteurs vous attendent sur AgroNet. Créez votre compte gratuitement et accédez au marché agricole local.</p>

    <!-- Photo simulée avec des personnes -->
    <div class="cta-photo">
      <img src="img/rassemble.png" alt="Photo de personnes" style="width:100%;height:100%;object-fit:cover;">
    </div>

    <button class="btn-cta-big" link = >S'inscrire </button>
  </div>
</div>

<!-- ═══════════════════════════════════
     FOOTER
═══════════════════════════════════ -->
<footer class="footer">
  <div class="footer-inner">
    <div class="footer-top">

      <!-- Contact -->
      <div>
        <div class="footer-col-title">Contact</div>
        <div class="footer-contact">
          <p>📞 074 800 092</p>
          <p>💬 WhatsApp : +233 53429 0351</p>
          <p>✉️ khansougroupe@gmail.com</p>
          <p style="margin-top:.5rem;font-size:.75rem;color:var(--muted);">Réseaux sociaux :</p>
          <div class="footer-social" style="margin-top:.5rem;">
            <button class="social-btn">Facebook</button>
            <button class="social-btn">Instagram</button>
            <button class="social-btn">TikTok</button>
            <button class="social-btn">LinkedIn</button>
          </div>
        </div>
      </div>

      <!-- Liens légaux -->
      <div>
        <div class="footer-col-title">Légal</div>
        <div class="footer-links">
          <span class="footer-link" >Politique de confidentialité</span>
          <span class="footer-link" >Conditions générales d'utilisation</span>
          <span class="footer-link" >Politique de cookies</span>
          <span class="footer-link" >Mentions légales</span>
        </div>
      </div>

      <!-- Navigation rapide -->
      <div>
        <div class="footer-col-title">Navigation</div>
        <div class="footer-links">
          <span class="footer-link" > Accueil</span>
          <span class="footer-link" > Se connecter</span>
          <span class="footer-link" > Créer un compte</span>
        </div>
      </div>

    </div>

    <div class="footer-bottom">
      <span class="footer-copy">© 2026 AgroNet — Tous droits réservés par <strong>khansou group</strong></span>
      <div class="nav-logo" style="font-size:.9rem;">
        <img src="img/logo.png" alt="Logo AgroNet" style="width:110px;height:110px;">
      </div>
    </div>
  </div>
</footer>

<!-- ═══════════════════════════════════
     JS
═══════════════════════════════════ -->
<script>
function toast(msg) {
  const wrap = document.getElementById('toast-wrap');
  const t = document.createElement('div');
  t.className = 'toast';
  t.innerHTML = `<span>✓</span><span>${msg}</span>`;
  wrap.appendChild(t);
  setTimeout(() => {
    t.style.transition = 'all .3s';
    t.style.opacity = '0';
    t.style.transform = 'translateX(60px)';
    setTimeout(() => t.remove(), 300);
  }, 2800);
}

// Intersection observer pour animations
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.style.animationPlayState = 'running';
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.anim-1,.anim-2,.anim-3,.anim-4,.anim-5').forEach(el => {
  el.style.animationPlayState = 'paused';
  observer.observe(el);
});
</script>

</body>
</html>