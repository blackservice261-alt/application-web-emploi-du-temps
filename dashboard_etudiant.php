<?php
require_once 'check_auth.php';
requireRole(['etudiant']); // Seuls les étudiants peuvent accéder
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'CONNECTIONBD.php';

// Récupérer l'ID de l'étudiant connecté
$stmt = $pdo->prepare("SELECT idETU, nom, prenom FROM utilisateur WHERE email = ? AND role = 'etudiant' LIMIT 1");
$stmt->execute([$_SESSION['user_email']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    die('Accès non autorisé');
}
$idETU = $user['idETU'];
$nom = $user['nom'];
$prenom = $user['prenom'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Tableau de bord étudiant</title>
    <link href="bootstrap-5.3.3-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" rel="stylesheet">
    <style>
      body {
        background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%) !important;
        min-height: 100vh;
      }
      .dashboard-welcome {
        background: linear-gradient(90deg, #3498db 0%, #6dd5fa 100%);
        color: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px #3498db22;
        padding: 2.2rem 2rem 1.2rem 2rem;
        margin-bottom: 2.5rem;
        text-align: center;
      }
      .dashboard-welcome h1 {
        font-size: 2.2rem;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 0.5rem;
      }
      .dashboard-welcome p {
        font-size: 1.15rem;
        opacity: 0.95;
      }
      .dashboard-cards {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 2.5rem;
      }
      .dashboard-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 4px 24px #3498db22;
        padding: 2rem 1.5rem 1.5rem 1.5rem;
        min-width: 260px;
        max-width: 340px;
        flex: 1 1 260px;
        text-align: center;
        transition: transform 0.15s, box-shadow 0.15s;
        position: relative;
      }
      .dashboard-card:hover {
        transform: translateY(-4px) scale(1.03);
        box-shadow: 0 8px 32px #3498db33;
      }
      .dashboard-card h5 {
        font-size: 1.2rem;
        font-weight: 700;
        color: #3498db;
        margin-bottom: 1rem;
      }
      .dashboard-card .card-text {
        font-size: 1.1rem;
        font-weight: 600;
        color: #222;
      }
      .wiki-hero-slider {
        position: relative;
        width: 100%;
        max-width: 1100px;
        margin: 0 auto 2.5rem auto;
        border-radius: 32px;
        overflow: hidden;
        box-shadow: 0 12px 48px #3498db33;
        background: #222;
        min-height: 540px;
      }
      .wiki-hero-slide-bg {
        position: absolute;
        inset: 0;
        width: 100%; height: 100%;
        object-fit: cover;
        filter: blur(10px) brightness(0.65);
        z-index: 1;
      }
      .wiki-hero-slide-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        height: 540px;
        padding: 0 3.5rem;
      }
      .wiki-hero-slide-left {
        flex: 1 1 420px;
        color: #fff;
        padding-right: 2.5rem;
      }
      .wiki-hero-slide-title {
        font-size: 2.7rem;
        font-weight: 900;
        margin-bottom: 1.2rem;
        text-shadow: 0 2px 16px #000a;
      }
      .wiki-hero-slide-text {
        font-size: 1.25rem;
        margin-bottom: 2rem;
        text-shadow: 0 2px 10px #0007;
        max-width: 90%;
      }
      .wiki-hero-slide-btn {
        background: #fff;
        color: #217dbb;
        font-weight: bold;
        border: none;
        border-radius: 10px;
        padding: 0.9rem 2.1rem;
        font-size: 1.25rem;
        box-shadow: 0 2px 12px #217dbb33;
        transition: background 0.2s, color 0.2s;
        text-decoration: none;
        display: inline-block;
      }
      .wiki-hero-slide-btn:hover {
        background: #3498db;
        color: #fff;
      }
      .wiki-hero-slide-right {
        display: flex;
        gap: 1.7rem;
      }
      .wiki-hero-thumb {
        width: 220px;
        height: 320px;
        object-fit: cover;
        border-radius: 22px;
        box-shadow: 0 2px 24px #0005;
        background: #f8f8f8;
      }
      .swiper-pagination-bullet {
        background: #b3d8f7;
        opacity: 1;
      }
      .swiper-pagination-bullet-active {
        background: #3498db !important;
      }
      .swiper-button-next, .swiper-button-prev {
        color: #fff !important;
        background: #217dbb;
        border-radius: 50%;
        width: 48px; height: 48px;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 2px 12px #217dbb33;
        transition: background 0.2s;
        font-size: 1.7rem;
      }
      .swiper-button-next:hover, .swiper-button-prev:hover {
        background: #3498db;
      }
      @media (max-width: 1200px) {
        .wiki-hero-slider { max-width: 98vw; }
        .wiki-hero-slide-content { padding: 1.2rem; }
        .wiki-hero-thumb { width: 120px; height: 170px; }
      }
      @media (max-width: 900px) {
        .wiki-hero-slide-content { flex-direction: column; height: auto; padding: 1.2rem; }
        .wiki-hero-slide-left { padding-right: 0; margin-bottom: 1.5rem; }
        .wiki-hero-slide-right { flex-direction: row; gap: 0.7rem; }
        .wiki-hero-thumb { width: 90px; height: 120px; }
        .wiki-hero-slide-title { font-size: 1.5rem; }
      }
    </style>
</head>
<body>
<?php include('menu.php'); ?>
<div class="container mt-4">
  <div class="dashboard-welcome">
    <h1>Bienvenue, <?php echo htmlspecialchars($prenom . ' ' . $nom); ?></h1>
    <p>Voici votre espace personnel étudiant : suivez vos cours, vos heures et l'actualité du jour !</p>
  </div>
  <div class="dashboard-cards">
    <div class="dashboard-card">
      <h5><i class="fas fa-calendar-day"></i> Cours du jour</h5>
      <p class="card-text" id="cours-jour">Chargement...</p>
    </div>
    <div class="dashboard-card">
      <h5><i class="fas fa-hourglass-half"></i> Total d'heures cette semaine</h5>
      <p class="card-text" id="heures-semaine">Chargement...</p>
    </div>
    <div class="dashboard-card">
      <h5><i class="fas fa-arrow-right"></i> Prochain cours</h5>
      <p class="card-text" id="prochain-cours">Chargement...</p>
    </div>
  </div>
  <h2 class="mb-3 text-center" style="color:#3498db; font-weight:800; letter-spacing:1px;">📰 Actualités du jour (Wikipédia)</h2>
  <div class="wiki-hero-slider swiper-container">
    <div class="swiper-wrapper" id="wiki-slider">
      <!-- Slides injectés ici -->
    </div>
    <div class="swiper-pagination"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
  </div>
</div>
<script src="vendor/jquery/jquery.min.js"></script>
<script src="bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<script>
const SCIENCE_KEYWORDS = [
  'science', 'scientifique', 'découverte', 'recherche', 'laboratoire', 'astronomie', 'biologie', 'chimie', 'physique', 'mathématique', 'technologie', 'médical', 'médecine', 'espace', 'satellite', 'prix Nobel'
];
const EDUCATION_KEYWORDS = [
  'université', 'école', 'éducation', 'enseignement', 'professeur', 'étudiant', 'académique', 'collège', 'institut', 'baccalauréat'
];
const COMMERCE_KEYWORDS = [
  'entreprise', 'société', 'commerce', 'économique', 'marché', 'industrie', 'business', 'commercial', 'banque', 'finance'
];
function isRelevantEvent(event) {
  const text = (event.text + ' ' + (event.pages[0]?.displaytitle || '')).toLowerCase();
  return SCIENCE_KEYWORDS.some(k => text.includes(k))
      || EDUCATION_KEYWORDS.some(k => text.includes(k))
      || COMMERCE_KEYWORDS.some(k => text.includes(k));
}
async function chargerActuWikipediaRecentes() {
  // Afficher un loader
  const container = document.getElementById('wiki-slider');
  container.innerHTML = '<div class="swiper-slide">Chargement des actualités...</div>';

  // Récupérer les 15 derniers jours + aujourd'hui
  const today = new Date();
  const dates = [];
  for (let i = 14; i >= 0; i--) {
    const d = new Date(today);
    d.setDate(today.getDate() - i);
    dates.push(new Date(d));
  }

  // Récupérer les événements en parallèle
  const fetches = dates.map(d => {
    const mois = String(d.getMonth() + 1).padStart(2, '0');
    const jour = String(d.getDate()).padStart(2, '0');
    const url = `https://fr.wikipedia.org/api/rest_v1/feed/onthisday/events/${mois}/${jour}`;
    return fetch(url).then(r => r.json()).catch(() => null);
  });

  let allEvents = [];
  const results = await Promise.all(fetches);
  results.forEach((data, idx) => {
    if (data && data.events && data.events.length) {
      const d = dates[idx];
      const mois = String(d.getMonth() + 1).padStart(2, '0');
      const jour = String(d.getDate()).padStart(2, '0');
      data.events.forEach(event => {
        event._date = `${jour}/${mois}`;
      });
      allEvents = allEvents.concat(data.events);
    }
  });

  // Trier par date puis année
  allEvents.sort((a, b) => {
    if (a._date === b._date) return a.year - b.year;
    return a._date.localeCompare(b._date);
  });
  allEvents = allEvents.slice(0, 100); // 100 slides max

  // Si une seule slide, dupliquer pour forcer le mouvement
  if (allEvents.length === 1) {
    allEvents.push({...allEvents[0]});
  }

  // Générer les slides
  container.innerHTML = '';
  if (allEvents.length === 0) {
    container.innerHTML = '<div class="swiper-slide">Aucune actualité trouvée.</div>';
  } else {
    allEvents.forEach(event => {
      const year = event.year;
      const text = event.text.replace(/<[^>]+>/g, '');
      const page = event.pages[0];
      const title = page.displaytitle.replace(/<[^>]+>/g, '');
      const link = page.content_urls.desktop.page;
      const dateLabel = event._date;
      let bgImg = (page && page.originalimage && page.originalimage.source) ? page.originalimage.source
                : (page && page.thumbnail && page.thumbnail.source) ? page.thumbnail.source : '';
      let thumbs = '';
      let thumbCount = 0;
      for (const p of event.pages) {
        if (p.thumbnail && p.thumbnail.source && thumbCount < 3) {
          thumbs += `<img src="${p.thumbnail.source}" alt="${p.displaytitle.replace(/<[^>]+>/g, '')}" class="wiki-hero-thumb">`;
          thumbCount++;
        }
      }
      if (!thumbs && bgImg) {
        thumbs = `<img src="${bgImg}" alt="${title}" class="wiki-hero-thumb">`;
      }
      const slide = document.createElement('div');
      slide.className = 'swiper-slide';
      slide.innerHTML = `
        ${bgImg ? `<img src="${bgImg}" class="wiki-hero-slide-bg" alt="">` : ''}
        <div class="wiki-hero-slide-content">
          <div class="wiki-hero-slide-left">
            <div class="wiki-hero-slide-date" style="margin-bottom:8px;">${dateLabel}</div>
            <div class="wiki-hero-slide-title">${year} - ${title}</div>
            <div class="wiki-hero-slide-text">${text}</div>
            <a href="${link}" target="_blank" class="wiki-hero-slide-btn">Voir plus <i class="fas fa-external-link-alt"></i></a>
          </div>
          <div class="wiki-hero-slide-right">
            ${thumbs}
          </div>
        </div>
      `;
      container.appendChild(slide);
    });
  }
  // Swiper config
  new Swiper('.wiki-hero-slider', {
    loop: true,
    autoplay: { delay: 3500, disableOnInteraction: false },
    effect: 'slide',
    pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    speed: 900
  });
}
window.onload = chargerActuWikipediaRecentes;
</script>
<script>
$(function() {
  $.get('api/dashboard_etudiant.php', function(data) {
    // Cours du jour
    if (data.coursJour && data.coursJour.length) {
      let html = data.coursJour.map(c =>
        `<b>${c.nomCR}</b> (${c.heureDebutSeance} - ${c.heureFinSeance})<br>Salle: ${c.nomSL}`
      ).join('<hr>');
      $('#cours-jour').html(html);
    } else {
      $('#cours-jour').text('Aucun cours aujourd\'hui');
    }
    
    // Total heures semaine
    $('#heures-semaine').text(data.totalHeures ? data.totalHeures + ' h' : '0 h');
    
    // Prochain cours
    if (data.prochainCours) {
      $('#prochain-cours').html(
        `<b>${data.prochainCours.nomCR}</b> le ${data.prochainCours.dateSeance} (${data.prochainCours.heureDebutSeance} - ${data.prochainCours.heureFinSeance})<br>Salle: ${data.prochainCours.nomSL}`
      );
    } else {
      $('#prochain-cours').text('Aucun cours à venir');
    }
  }, 'json');
});
</script>
</body>
</html> 