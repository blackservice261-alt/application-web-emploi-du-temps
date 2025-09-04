<?php
require_once 'check_auth.php';
// Seuls les administrateurs et responsables peuvent accéder à cette page
requireRole(['admin', 'responsable', 'etudiant']);
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'CONNECTIONBD.php';

// Récupérer le rôle et l'idETU de l'utilisateur connecté
$stmt = $pdo->prepare("SELECT idETU, role FROM utilisateur WHERE email = ? LIMIT 1");
$stmt->execute([$_SESSION['user_email']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Ajout : récupération de la promotion de l'étudiant connecté
$idPM = null;
$libellePromo = '';
$isAdmin = ($user['role'] === 'admin');
$isEtudiant = ($user['role'] === 'etudiant');
if ($user['role'] === 'etudiant' && $user['idETU']) {
    $stmtPromo = $pdo->prepare("SELECT p.idPM, CONCAT(p.fillierePM, ' - ', p.niveauPM, ' - ', p.groupePM) as libelle FROM etudiant e JOIN promotion p ON e.idPM = p.idPM WHERE e.idETU = ?");
    $stmtPromo->execute([$user['idETU']]);
    $promo = $stmtPromo->fetch(PDO::FETCH_ASSOC);
    if ($promo) {
        $idPM = $promo['idPM'];
        $libellePromo = $promo['libelle'];
    }
}

if ($user['role'] === 'admin') {
    $idETU = null; // admin : pas de filtrage
} else if ($user['role'] === 'etudiant' && $user['idETU']) {
    $idETU = $user['idETU'];
} else {
    die('Accès non autorisé');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Emploi du Temps Étudiant</title>
    <link href="bootstrap-5.3.3-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/dashboard-custom-cards.css" rel="stylesheet">
    <link href="css/emploi-du-temps.css" rel="stylesheet">
    <!-- Animation CSS pour les boutons PNG et Recherche -->
    <style>
    @media print, .html2pdf__container {
      .timetable-bloc-export {
        width: 1000px !important;
        min-width: 1000px !important;
        max-width: 1000px !important;
        font-size: 12px !important;
        background: white !important;
      }
      .timetable-table th, .timetable-table td {
        padding: 4px !important;
        font-size: 11px !important;
        white-space: normal !important;
      }
      .table-responsive {
        overflow: visible !important;
      }
    }
    .export-capture-force {
      width: max-content !important;
      min-width: 100% !important;
      overflow: visible !important;
      display: block !important;
    }
    /* Animation CSS pour le bouton PNG */
    .export-png-btn {
      transition: transform 0.15s, box-shadow 0.15s;
    }
    .export-png-btn:hover {
      transform: translateY(-2px) scale(1.04);
      box-shadow: 0 4px 16px rgba(40,167,69,0.15);
    }
    .export-png-btn, .btn-recherche {
      transition: transform 0.15s, box-shadow 0.15s;
    }
    .export-png-btn:hover, .btn-recherche:hover {
      transform: translateY(-2px) scale(1.04);
      box-shadow: 0 4px 16px rgba(40,167,69,0.15);
    }
    </style>
</head>
<body id="page-top">
<div id="wrapper">
    <?php include('menu.php'); ?>
    <div class="container-fluid">
        <?php
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['welcome_message'])) {
            echo $_SESSION['welcome_message'];
            unset($_SESSION['welcome_message']);
        }
        ?>
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Emploi du Temps Étudiant</h1>
        </div>
        <!-- Formulaire de recherche classique -->
        <?php if (!$isEtudiant): ?>
        <div id="blocRechercheClassique">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recherche d'un emploi du temps publié</h6>
                </div>
                <div class="card-body">
                    <form id="formRechercheEmploiEtudiant" class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label for="rechDateDebut" class="form-label">Date début</label>
                            <input type="date" id="rechDateDebut" name="date_debut" class="form-control" required>
                        </div>
                        <div class="col-md-5">
                            <label for="rechDateFin" class="form-label">Date fin</label>
                            <input type="date" id="rechDateFin" name="date_fin" class="form-control" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-recherche w-100"><i class="fas fa-search mr-2"></i>Rechercher</button>
                        </div>
                    </form>
                </div>
            </div>
            <button type="button" class="btn btn-info mt-2" onclick="afficherRecherchePromotion()">Recherche par promotion</button>
        </div>
        <?php endif; ?>
        <!-- Formulaire de recherche par promotion (caché par défaut) -->
        <div id="blocRecherchePromotion" style="display:none;">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="promotionSelect" class="form-label">Promotion</label>
                    <?php if ($isAdmin): ?>
                        <select class="form-control" id="promotionSelect"></select>
                    <?php else: ?>
                        <select class="form-control" id="promotionSelect" disabled>
                            <?php if ($idPM): ?>
                                <option value="<?= htmlspecialchars($idPM) ?>" selected><?= htmlspecialchars($libellePromo) ?></option>
                            <?php else: ?>
                                <option value="">Aucune promotion trouvée</option>
                            <?php endif; ?>
                        </select>
                        <input type="hidden" id="promotionSelectHidden" value="<?= htmlspecialchars($idPM) ?>">
                    <?php endif; ?>
                </div>
                <div class="col-md-3">
                    <label for="dateDebutPromo" class="form-label">Date début</label>
                    <input type="date" class="form-control" id="dateDebutPromo">
                </div>
                <div class="col-md-3">
                    <label for="dateFinPromo" class="form-label">Date fin</label>
                    <input type="date" class="form-control" id="dateFinPromo">
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="button" class="btn btn-primary w-100" onclick="rechercherParPromotion()" <?php if (!$isAdmin && !$idPM): ?>disabled<?php endif; ?>>Rechercher</button>
                    <button type="button" class="btn btn-secondary w-100" onclick="annulerRecherchePromotion()">Annuler</button>
                </div>
            </div>
        </div>
        <!-- Tableau emploi du temps -->
        <div id="emploisDuTempsContainer"></div>
        <div id="noResultMsg" class="alert alert-info mt-3" style="display:none;">Aucun emploi du temps trouvé pour cette période.</div>
    </div>
</div>
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>
<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>
<!-- Suppression de toute inclusion html2pdf et des boutons PDF -->
<!-- On ne garde que le bouton PNG et le script html2canvas -->
<script>
$(document).ready(function() {
    // Créneaux horaires simplifiés comme sur la maquette/photo
    const horaires = [
        '08h00–12h15',
        '13h15–17h00',
        '17h30–23h00'
    ];
    const horairesMatch = [
        {debut: '08:00', fin: '12:15', label: '08h00–12h15'},
        {debut: '13:15', fin: '17:00', label: '13h15–17h00'},
        {debut: '17:30', fin: '23:00', label: '17h30–23h00'}
    ];
    const jours = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'];
    const couleursPastel = [
        '#e3f2fd', // bleu clair
        '#fce4ec', // rose clair
        '#e8f5e9', // vert clair
        '#fff3e0', // orange clair
        '#f3e5f5', // violet clair
        '#f9fbe7', // jaune clair
        '#ede7f6'  // lavande
    ];

    function genererTableau(promotion, niveau, seances, annee, semaineDebut, semaineFin, idxCouleur) {
        let idBloc = 'bloc-timetable-' + (promotion || '').replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_]/g, '') + '-' + (niveau || '').replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_]/g, '') + '-' + idxCouleur;
        let couleurFond = couleursPastel[idxCouleur % couleursPastel.length];
        let html = '';
        html += '<div class="card shadow mb-4" style="background:' + couleurFond + '">';
        html += '<div class="card-header py-3 d-flex flex-column align-items-start">';
        html += '<button class="btn btn-primary mt-3 export-png-btn align-self-end" data-bloc="'+idBloc+'"><i class="fas fa-image mr-2"></i>Exporter en PNG</button>';
        html += '</div>';
        html += '<div class="card-body">';
        html += '<div class="timetable-bloc-export" id="'+idBloc+'">';
        html += '<div class="font-weight-bold text-primary" style="font-size:1.2em;">' + promotion + (niveau ? ' - ' + niveau : '') + '</div>';
        html += '<div class="row w-100 mt-2">';
        html += '<div class="col"><b>Année Académique</b><br>' + (annee || '') + '</div>';
        html += '<div class="col"><b>Niveau</b><br>' + (niveau || '') + '</div>';
        html += '<div class="col"><b>Semaine du</b><br>' + (semaineDebut || '') + ' au ' + (semaineFin || '') + '</div>';
        html += '</div>';
        html += '<div class="table-responsive timetable-container">';
        html += '<table class="table table-bordered timetable-table" width="100%" cellspacing="0">';
        html += '<thead><tr>';
        html += '<th class="timetable-header">Heure</th>';
        jours.forEach(function(jour) { html += '<th class="timetable-header">' + jour + '</th>'; });
        html += '</tr></thead><tbody>';
        horaires.forEach(function(h, idx) {
            if (idx === 1) {
                html += '<tr><td colspan="8" class="timetable-cell bg-danger text-white text-center">🍴 PAUSE DÉJEUNER</td></tr>';
            }
            html += '<tr>';
            html += '<td class="timetable-time-cell">' + h + '</td>';
            jours.forEach(function(jour) {
                // Chercher la séance correspondante pour ce créneau
                let seance = seances.find(s => {
                    let jourS = s.jour || s.jour_semaine;
                    let heureDebut = (s.heureDebut || s.heure_debut || '').substring(0,5);
                    let heureFin = (s.heureFin || s.heure_fin || '').substring(0,5);
                    let match = false;
                    if (h === '08h00–12h15') match = (heureDebut === '08:00' && heureFin === '12:15');
                    if (h === '13h15–17h00') match = (heureDebut === '13:15' && heureFin === '17:00');
                    if (h === '17h30–23h00') match = (heureDebut === '17:30' && heureFin === '23:00');
                    return jourS === jour && match;
                });
                if (seance) {
                    html += '<td class="timetable-cell has-course" style="background:#CCFFCC">';
                    html += '<div class="course-info">';
                    html += '<strong>' + (seance.cours || seance.nomCR || '') + '</strong><br>';
                    html += ((seance.enseignant || seance.enseignant_nom || '') + ' ' + (seance.enseignant_prenom || '')) + '<br>';
                    html += (seance.salle || seance.nomSL || '') + '<br>';
                    if (seance.etatEquipement) html += '<small style="color: #666; font-size: 0.9em;">' + seance.etatEquipement + '</small>';
                    html += '</div></td>';
                } else {
                    html += '<td class="timetable-cell"></td>';
                }
            });
            html += '</tr>';
        });
        html += '</tbody></table></div></div></div></div>';
        return html;
    }

    // Regrouper les séances par promotion
    function regrouperParPromotion(seances) {
        let groupes = {};
        seances.forEach(function(s) {
            let promo = (s.promotion || s.filiere || 'Promotion inconnue');
            let niveau = s.niveau || '';
            let annee = s.anneeEmploi || '';
            let semaineDebut = s.dateDebutEmploi || '';
            let semaineFin = s.dateFinEmploi || '';
            let key = promo + '|' + niveau + '|' + annee + '|' + semaineDebut + '|' + semaineFin;
            if (!groupes[key]) groupes[key] = { promotion: promo, niveau: niveau, annee: annee, semaineDebut: semaineDebut, semaineFin: semaineFin, seances: [] };
            groupes[key].seances.push(s);
        });
        return Object.values(groupes);
    }

    // Afficher tous les tableaux d'emploi du temps
    function afficherTousLesTableaux(seances) {
        let groupes = regrouperParPromotion(seances);
        let html = '';
        groupes.forEach(function(g, idx) {
            html += genererTableau(g.promotion, g.niveau, g.seances, g.annee, g.semaineDebut, g.semaineFin, idx);
        });
        $('#emploisDuTempsContainer').html(html);
    }

  
    $('#formRechercheEmploiEtudiant').on('submit', function(e) {
        e.preventDefault();
        let dateDebut = $('#rechDateDebut').val();
        let dateFin = $('#rechDateFin').val();
        if (!dateDebut || !dateFin) {
            alert('Veuillez choisir une plage de dates.');
            return;
        }
        let params = { date_debut: dateDebut, date_fin: dateFin };
        $('#emploisDuTempsContainer').empty();
        $('#noResultMsg').hide();
        $.get('api_emplois_publies.php', params, function(data) {
            console.log('Réponse API:', data); // Pour debug
            if (data.success && data.data && data.data.length > 0) {
                afficherTousLesTableaux(data.data);
                $('#noResultMsg').hide();
            } else {
                $('#emploisDuTempsContainer').empty();
                $('#noResultMsg').show();
            }
        }, 'json');
    });
});
  // Fonction d'affichage pour la recherche par promotion
    function afficherTableauPromotion(seances) {
      if (!seances || !seances.length) {
        $('#emploisDuTempsContainer').html('<div class="alert alert-info mt-3">Aucune séance trouvée pour cette promotion.</div>');
        return;
      }
      // Récupérer les infos de la promotion depuis la première séance ou le select
      let promoLabel = '';
      let niveau = '';
      let annee = '';
      let semaineDebut = '';
      let semaineFin = '';
      let select = document.getElementById('promotionSelect');
      if (select) {
          promoLabel = select.options[select.selectedIndex]?.text || '';
      }
      if (seances[0]) {
          niveau = seances[0].niveau || '';
          annee = seances[0].anneeEmploi || '';
          semaineDebut = seances[0].dateDebutEmploi || '';
          semaineFin = seances[0].dateFinEmploi || '';
      }
      let html = genererTableauPromotion(promoLabel, niveau, seances, annee, semaineDebut, semaineFin);
      $('#emploisDuTempsContainer').html(html);
    }

function afficherRecherchePromotion() {
  $('#blocRechercheClassique').hide();
  $('#blocRecherchePromotion').show();
  <?php if ($isAdmin): ?>
  // Charger dynamiquement les promotions depuis la table promotion pour l'admin
  $.get('api_emplois_publies.php?action=promotions', function(data) {
    let select = $('#promotionSelect');
    select.html('<option value="">Sélectionner une promotion</option>');
    if (data && data.length) {
      data.forEach(function(p) {
        let label = '';
        if (p.fillierePM || p.filierePM) label += (p.fillierePM || p.filierePM);
        if (p.niveauPM) label += (label ? ' - ' : '') + p.niveauPM;
        if (p.groupePM) label += (label ? ' - ' : '') + p.groupePM;
        if (!label) label = 'Promotion ' + p.idPM;
        select.append(`<option value="${p.idPM}">${label}</option>`);
      });
    }
  }, 'json');
  <?php endif; ?>
}
function annulerRecherchePromotion() {
  $('#blocRecherchePromotion').hide();
  $('#blocRechercheClassique').show();
}
function normaliserSeances(seances) {
  // Récupérer le label de la promotion sélectionnée
  let promoLabel = '';
  let select = document.getElementById('promotionSelect');
  if (select) {
    promoLabel = select.options[select.selectedIndex]?.text || '';
  }
  // Utiliser la plage de dates du formulaire de recherche
  let dateDebutEmploi = '';
  let dateFinEmploi = '';
  let dateDebutInput = document.getElementById('dateDebutPromo');
  let dateFinInput = document.getElementById('dateFinPromo');
  if (dateDebutInput && dateDebutInput.value) dateDebutEmploi = dateDebutInput.value;
  if (dateFinInput && dateFinInput.value) dateFinEmploi = dateFinInput.value;
  // Calcul année académique
  let anneeEmploi = '';
  if (dateDebutEmploi) {
    let d = dateDebutEmploi.split('-');
    if (d.length === 3) {
      let annee = parseInt(d[0], 10);
      let mois = parseInt(d[1], 10);
      if (!isNaN(annee) && !isNaN(mois)) {
        anneeEmploi = (mois >= 9) ? (annee + '-' + (annee + 1)) : ((annee - 1) + '-' + annee);
      }
    }
  }
  return seances.map(s => ({
    promotion: promoLabel,
    niveau: s.niveau || '',
    groupe: '',
    cours: s.cours || '',
    enseignant: s.enseignant || '',
    salle: s.salle || '',
    date: s.dateSeance || s.date || '',
    jour: s.jourSeance || s.jour || '',
    heure_debut: s.heureDebut || s.heure_debut || '',
    heure_fin: s.heureFin || s.heure_fin || '',
    anneeEmploi: anneeEmploi,
    dateDebutEmploi: dateDebutEmploi,
    dateFinEmploi: dateFinEmploi
  }));
}
function rechercherParPromotion() {
  <?php if ($isAdmin): ?>
  let idPM = $('#promotionSelect').val();
  <?php else: ?>
  let idPM = $('#promotionSelectHidden').val(); // Utilise la valeur cachée
  <?php endif; ?>
  let dateDebut = $('#dateDebutPromo').val();
  let dateFin = $('#dateFinPromo').val();
  if (!idPM) {
    alert('Sélectionnez une promotion');
    return;
  }
  $('#emploisDuTempsContainer').empty();
  $('#noResultMsg').hide();
  $.post('api_emploi.php', {
    action: 'visualiser_seances_promotion',
    idPM: idPM,
    dateDebut: dateDebut,
    dateFin: dateFin
  }, function(data) {
    if (data && data.length > 0) {
      afficherTableauPromotion(normaliserSeances(data));
      $('#noResultMsg').hide();
    } else {
      $('#emploisDuTempsContainer').empty();
      $('#noResultMsg').show();
    }
  }, 'json');
}
function genererTableauPromotion(promotion, niveau, seances, annee, semaineDebut, semaineFin) {
    const horaires = [
        '08h00–12h15',
        '13h15–17h00',
        '17h30–23h00'
    ];
    const jours = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'];
    let idBloc = 'bloc-timetable-promotion-' + (promotion || '').replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_]/g, '');
    let couleurFond = '#e3f2fd'; // bleu clair par défaut
    let html = '';
    // Calcul année académique à partir de la date de début de la période
    let anneeAcademique = '';
    if (semaineDebut) {
        let d = semaineDebut.split('-');
        if (d.length === 3) {
            let annee = parseInt(d[0], 10);
            let mois = parseInt(d[1], 10);
            if (!isNaN(annee) && !isNaN(mois)) {
                anneeAcademique = (mois >= 9) ? (annee + '-' + (annee + 1)) : ((annee - 1) + '-' + annee);
            }
        }
    }
    // Si niveau vide, essayer de l'extraire du label de la promotion
    let niveauAffiche = niveau;
    if (!niveauAffiche && promotion) {
        let match = promotion.match(/([1-9]+[A-Za-z]*)/);
        if (match) niveauAffiche = match[1];
    }
    html += '<div class="card shadow mb-4" style="background:' + couleurFond + '">';
    html += '<div class="card-header py-3 d-flex flex-column align-items-start">';
    html += '<button class="btn btn-primary mt-3 export-png-btn align-self-end" data-bloc="'+idBloc+'"><i class="fas fa-image mr-2"></i>Exporter en PNG</button>';
    html += '</div>';
    html += '<div class="card-body">';
    html += '<div class="timetable-bloc-export" id="'+idBloc+'">';
    html += '<div class="font-weight-bold text-primary" style="font-size:1.2em;">' + promotion + (niveauAffiche ? ' - ' + niveauAffiche : '') + '</div>';
    html += '<div class="row w-100 mt-2">';
    html += '<div class="col"><b>Année Académique</b><br>' + (anneeAcademique || annee || '') + '</div>';
    html += '<div class="col"><b>Niveau</b><br>' + (niveauAffiche || '') + '</div>';
    html += '<div class="col"><b>Semaine du</b><br>' + (semaineDebut || '') + ' au ' + (semaineFin || '') + '</div>';
    html += '</div>';
    html += '<div class="table-responsive timetable-container">';
    html += '<table class="table table-bordered timetable-table" width="100%" cellspacing="0">';
    html += '<thead><tr>';
    html += '<th class="timetable-header">Heure</th>';
    jours.forEach(function(jour) { html += '<th class="timetable-header">' + jour + '</th>'; });
    html += '</tr></thead><tbody>';
    horaires.forEach(function(h, idx) {
        if (idx === 1) {
            html += '<tr><td colspan="8" class="timetable-cell bg-danger text-white text-center">🍴 PAUSE DÉJEUNER</td></tr>';
        }
        html += '<tr>';
        html += '<td class="timetable-time-cell">' + h + '</td>';
        jours.forEach(function(jour) {
            // Chercher la séance correspondante pour ce créneau
            let seance = seances.find(s => {
                let jourS = s.jour || s.jour_semaine;
                let heureDebut = (s.heureDebut || s.heure_debut || '').substring(0,5);
                let heureFin = (s.heureFin || s.heure_fin || '').substring(0,5);
                let match = false;
                if (h === '08h00–12h15') match = (heureDebut === '08:00' && heureFin === '12:15');
                if (h === '13h15–17h00') match = (heureDebut === '13:15' && heureFin === '17:00');
                if (h === '17h30–23h00') match = (heureDebut === '17:30' && heureFin === '23:00');
                return jourS === jour && match;
            });
            if (seance) {
                html += '<td class="timetable-cell has-course" style="background:#CCFFCC">';
                html += '<div class="course-info">';
                html += '<strong>' + (seance.cours || seance.nomCR || '') + '</strong><br>';
                html += ((seance.enseignant || seance.enseignant_nom || '') + ' ' + (seance.enseignant_prenom || '')) + '<br>';
                html += (seance.salle || seance.nomSL || '') + '<br>';
                if (seance.etatEquipement) html += '<small style="color: #666; font-size: 0.9em;">' + seance.etatEquipement + '</small>';
                html += '</div></td>';
            } else {
                html += '<td class="timetable-cell"></td>';
            }
        });
        html += '</tr>';
    });
    html += '</tbody></table></div></div></div></div>';
    return html;
}
</script>
<?php if ($isEtudiant): ?>
<script>
$(document).ready(function() {
    // Afficher directement la recherche par promotion pour l'étudiant
    $('#blocRechercheClassique').hide();
    $('#blocRecherchePromotion').show();
});
</script>
<?php endif; ?>
<!-- Inclusion de html2canvas juste avant </body> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
// Délégation d'événement pour les boutons PNG générés dynamiquement
$(document).on('click', '.export-png-btn', function() {
  var tableId = $(this).attr('data-bloc');
  var table = document.getElementById(tableId);
  if (!table) {
    alert("Tableau introuvable !");
    return;
  }
  table.classList.add('export-capture-force');
  table.scrollIntoView({behavior: "auto", block: "center"});
  setTimeout(function() {
    html2canvas(table, {
      useCORS: true,
      backgroundColor: "#fff",
      scale: 2
    }).then(function(canvas) {
      table.classList.remove('export-capture-force');
      var link = document.createElement('a');
      link.download = tableId + '.png';
      link.href = canvas.toDataURL();
      link.click();
    });
  }, 300);
});
</script>
</body>
</html> 