<?php
require_once 'check_auth.php';
requireRole(['enseignant']); // Seuls les enseignants peuvent accéder
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'CONNECTIONBD.php';

// Récupérer l'ID de l'enseignant connecté
$stmt = $pdo->prepare("SELECT idES, nom, prenom FROM utilisateur WHERE email = ? AND role = 'enseignant' LIMIT 1");
$stmt->execute([$_SESSION['user_email']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    die('Accès non autorisé');
}
$idES = $user['idES'];
$nom = $user['nom'];
$prenom = $user['prenom'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Tableau de bord enseignant</title>
    <link href="bootstrap-5.3.3-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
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
    </style>
</head>
<body>
<?php include('menu.php'); ?>
<div class="container mt-4">
  <div class="dashboard-welcome">
    <h1>Bienvenue, <?php echo htmlspecialchars($prenom . ' ' . $nom); ?></h1>
    <p>Voici votre espace personnel enseignant : suivez vos cours, vos heures et vos disponibilités !</p>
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
</div>
<script src="vendor/jquery/jquery.min.js"></script>
<script src="bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function() {
  $.get('api/dashboard_enseignant.php', function(data) {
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

