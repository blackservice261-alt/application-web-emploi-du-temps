<?php
require_once 'check_auth.php';
// Accessible aux enseignants, responsables et administrateurs
requireRole(['admin', 'responsable', 'enseignant']);
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'CONNECTIONBD.php';

// Récupérer le rôle et l'idES de l'utilisateur connecté
$stmt = $pdo->prepare("SELECT idES, role FROM utilisateur WHERE email = ? LIMIT 1");
$stmt->execute([$_SESSION['user_email']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user['role'] === 'admin') {
    $idES = null; // admin : pas de filtrage
} else if ($user['role'] === 'enseignant' && $user['idES']) {
    $idES = $user['idES'];
} else {
    die('Accès non autorisé');
}
$estEnseignant = ($user['role'] === 'enseignant');
$nomPrenomEnseignant = '';
$idEnseignantConnecte = '';
if ($estEnseignant) {
    $idEnseignantConnecte = $user['idES'];
    // Récupérer le nom et prénom de l'enseignant connecté
    $stmtNom = $pdo->prepare('SELECT nomES, prenomES FROM enseignant WHERE idES = ?');
    $stmtNom->execute([$idEnseignantConnecte]);
    $ens = $stmtNom->fetch(PDO::FETCH_ASSOC);
    if ($ens) {
        $nomPrenomEnseignant = $ens['nomES'] . ' ' . $ens['prenomES'];
    }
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
    <title>Emploi du Temps Enseignant</title>
    <link href="bootstrap-5.3.3-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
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
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Emploi du Temps Enseignant</h1>
        </div>
        <?php
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['welcome_message'])) {
            echo $_SESSION['welcome_message'];
            unset($_SESSION['welcome_message']);
        }
        ?>
        <!-- Formulaire de recherche -->
        <div id="blocRechercheClassique" <?php if ($estEnseignant) echo 'style="display:none;"'; ?>>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recherche d'emploi du temps des enseignants</h6>
                </div>
                <div class="card-body">
                    <form id="formRechercheEmploiEnseignant" class="row g-3 align-items-end">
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
                    <button type="button" class="btn btn-info mt-2" onclick="afficherRechercheEnseignant()">Recherche par enseignant</button>
                </div>
            </div>
        </div>
        <div id="blocRechercheEnseignant" <?php if ($estEnseignant) echo 'style="display:block;"'; else echo 'style="display:none;"'; ?>>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recherche par enseignant</h6>
                </div>
                <div class="card-body">
                    <form id="formRechercheParEnseignant" class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label for="enseignantSelect" class="form-label">Enseignant</label>
                            <select id="enseignantSelect" name="idES" class="form-select" required <?php if ($estEnseignant) echo 'readonly disabled'; ?>>
                                <?php if ($estEnseignant): ?>
                                    <option value="<?php echo htmlspecialchars($idEnseignantConnecte); ?>" selected><?php echo htmlspecialchars($nomPrenomEnseignant); ?></option>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="rechDateDebutEns" class="form-label">Date début</label>
                            <input type="date" id="rechDateDebutEns" name="date_debut" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label for="rechDateFinEns" class="form-label">Date fin</label>
                            <input type="date" id="rechDateFinEns" name="date_fin" class="form-control" required>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="button" class="btn btn-primary w-100" onclick="rechercherParEnseignant()">Rechercher</button>
                        </div>
                        <?php if (!$estEnseignant): ?>
                        <div class="col-md-12 mt-2">
                            <button type="button" class="btn btn-secondary w-100" onclick="annulerRechercheEnseignant()">Annuler</button>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        <!-- Conteneur des emplois du temps -->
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
// Constantes globales pour l'affichage des tableaux
const couleursPastel = [
    '#e3f2fd', // bleu clair
    '#fce4ec', // rose clair
    '#e8f5e9', // vert clair
    '#fff3e0', // orange clair
    '#f3e5f5', // violet clair
    '#f9fbe7', // jaune clair
    '#ede7f6'  // lavande
];
const horaires = [
    '08h00–12h15',
    '13h15–17h00',
    '17h30–23h00'
];
const jours = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'];

// Fonctions utilitaires globales
function getSemaineFromDate(dateStr) {
    const date = new Date(dateStr);
    const dayOfWeek = date.getDay();
    const monday = new Date(date);
    const daysToMonday = dayOfWeek === 0 ? 6 : dayOfWeek - 1;
    monday.setDate(date.getDate() - daysToMonday);
    const sunday = new Date(monday);
    sunday.setDate(monday.getDate() + 6);
    return {
        debut: monday.toISOString().slice(0, 10),
        fin: sunday.toISOString().slice(0, 10)
    };
}
function formatDateFr(dateStr) {
    if (!dateStr) return '';
    const d = new Date(dateStr);
    return d.toLocaleDateString('fr-FR');
}

// Fonctions d'affichage globales
function genererTableau(enseignant, seances, annee, semaineDebut, semaineFin, idxCouleur) {
    // Si pas de semaine fournie, la calculer à partir de la première séance ou de la recherche
    if (!semaineDebut || !semaineFin) {
        let dateRef = seances.length > 0 ? seances[0].dateSeance : $('#rechDateDebut').val();
        const semaine = getSemaineFromDate(dateRef);
        semaineDebut = formatDateFr(semaine.debut);
        semaineFin = formatDateFr(semaine.fin);
    }
    let couleurFond = couleursPastel[idxCouleur % couleursPastel.length];
    let idTableau = 'timetable-' + enseignant.replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_]/g, '') + '-' + idxCouleur;
    let idBloc = 'bloc-timetable-' + enseignant.replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_]/g, '') + '-' + idxCouleur;
    let html = '';
    html += `<div class="card shadow mb-4" style="background:${couleurFond}">`;
    html += `<div class="card-header py-3 d-flex flex-column align-items-start">`;
    html += `<button class="btn btn-primary mt-3 export-png-btn align-self-end" data-bloc="${idBloc}"><i class="fas fa-image mr-2"></i>Exporter en PNG</button>`;
    html += `</div>`;
    html += `<div class="card-body">`;
    html += `<div class="timetable-bloc-export" id="${idBloc}">`;
    html += `<div class="font-weight-bold text-primary" style="font-size:1.2em;">${enseignant}</div>`;
    html += `<div class="row w-100 mt-2">`;
    html += `<div class="col"><b>Année Académique</b><br>${annee || ''}</div>`;
    html += `<div class="col"><b>Semaine du</b><br>${semaineDebut || ''} au ${semaineFin || ''}</div>`;
    html += `</div>`;
    html += `<div class="table-responsive timetable-container" id="${idTableau}">`;
    html += `<table class="table table-bordered timetable-table" width="100%" cellspacing="0">`;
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
                let jourS = s.jour || s.jour_semaine || new Date(s.dateSeance).toLocaleDateString('fr-FR', { weekday: 'long' });
                let heureDebut = (s.heureDebutSeance || s.heureDebut || s.heure_debut || '').substring(0,5);
                let heureFin = (s.heureFinSeance || s.heureFin || s.heure_fin || '').substring(0,5);
                let match = false;
                if (h === '08h00–12h15') match = (heureDebut === '08:00' && heureFin === '12:15');
                if (h === '13h15–17h00') match = (heureDebut === '13:15' && heureFin === '17:00');
                if (h === '17h30–23h00') match = (heureDebut === '17:30' && heureFin === '23:00');
                // Normaliser le jour pour éviter les soucis de casse
                return jourS.toLowerCase() === jour.toLowerCase() && match;
            });
            if (seance) {
                html += '<td class="timetable-cell has-course" style="background:#CCFFCC">';
                html += '<div class="course-info">';
                html += '<strong>' + (seance.cours || seance.nomCR || '') + '</strong><br>';
                html += (seance.promotion || '') + ' ' + (seance.niveau || '') + '<br>';
                html += (seance.salle || seance.nomSL || '') + '<br>';
                if (seance.statutSeance) html += '<span class="badge badge-info">' + seance.statutSeance + '</span><br>';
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

// Déplacer la fonction genererTableauEnseignant ici, avant $(document).ready
function genererTableauEnseignant(enseignant, seances, annee, semaineDebut, semaineFin) {
    const horaires = [
        '08h00–12h15',
        '13h15–17h00',
        '17h30–23h00'
    ];
    const jours = ['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche'];
    let couleurFond = '#e3f2fd';
    let idBloc = 'bloc-timetable-enseignant-' + (enseignant || '').replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_]/g, '');
    let html = '';
    html += `<div class="card shadow mb-4" style="background:${couleurFond}">`;
    html += `<div class="card-header py-3 d-flex flex-column align-items-start">`;
    html += `<button class="btn btn-primary mt-3 export-png-btn align-self-end" data-bloc="${idBloc}"><i class="fas fa-image mr-2"></i>Exporter en PNG</button>`;
    html += `</div>`;
    html += `<div class="card-body">`;
    html += `<div class="timetable-bloc-export" id="${idBloc}">`;
    html += `<div class="font-weight-bold text-primary" style="font-size:1.2em;">${enseignant}</div>`;
    html += `<div class="row w-100 mt-2">`;
    html += `<div class="col"><b>Année Académique</b><br>${annee || ''}</div>`;
    html += `<div class="col"><b>Semaine du</b><br>${semaineDebut || ''} au ${semaineFin || ''}</div>`;
    html += `</div>`;
    html += `<div class="table-responsive timetable-container">`;
    html += `<table class="table table-bordered timetable-table" width="100%" cellspacing="0">`;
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
            let seance = seances.find(s => {
                let jourS = s.jour || s.jour_semaine || new Date(s.dateSeance).toLocaleDateString('fr-FR', { weekday: 'long' });
                let heureDebut = (s.heureDebutSeance || s.heureDebut || s.heure_debut || '').substring(0,5);
                let heureFin = (s.heureFinSeance || s.heureFin || s.heure_fin || '').substring(0,5);
                let match = false;
                if (h === '08h00–12h15') match = (heureDebut === '08:00' && heureFin === '12:15');
                if (h === '13h15–17h00') match = (heureDebut === '13:15' && heureFin === '17:00');
                if (h === '17h30–23h00') match = (heureDebut === '17:30' && heureFin === '23:00');
                return jourS.toLowerCase() === jour.toLowerCase() && match;
            });
            if (seance) {
                html += '<td class="timetable-cell has-course" style="background:#CCFFCC">';
                html += '<div class="course-info">';
                html += '<strong>' + (seance.cours || seance.nomCR || '') + '</strong><br>';
                html += (seance.promotion || '') + ' ' + (seance.niveau || '') + '<br>';
                html += (seance.salle || seance.nomSL || '') + '<br>';
                if (seance.statutSeance) html += '<span class="badge badge-info">' + seance.statutSeance + '</span><br>';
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

// Regrouper les séances par enseignant
function regrouperParEnseignant(seances) {
    let groupes = {};
    seances.forEach(function(s) {
        let enseignant = (s.enseignant_nom || s.nomES || '') + ' ' + (s.enseignant_prenom || s.prenomES || '');
        let annee = '';
        let semaineDebut = '';
        let semaineFin = '';
        let key = enseignant;
        if (!groupes[key]) groupes[key] = { enseignant: enseignant, annee: annee, semaineDebut: semaineDebut, semaineFin: semaineFin, seances: [] };
        groupes[key].seances.push(s);
    });
    return Object.values(groupes);
}

function afficherTousLesTableaux(seances) {
    let groupes = regrouperParEnseignant(seances);
    let html = '';
    groupes.forEach(function(g, idx) {
        html += genererTableau(g.enseignant, g.seances, g.annee, g.semaineDebut, g.semaineFin, idx);
    });
    $('#emploisDuTempsContainer').html(html);
}

// Fonctions d'affichage et de gestion de la recherche par enseignant
function afficherRechercheEnseignant() {
    $('#blocRechercheClassique').hide();
    $('#blocRechercheEnseignant').show();
    // Charger la liste des enseignants
    $.get('api_emplois_enseignants.php?action=enseignants', function(data) {
        if (data && data.length > 0) {
            let options = '<option value="">Sélectionner un enseignant</option>';
            data.forEach(function(e) {
                options += `<option value="${e.idES}">${e.nomES} ${e.prenomES}</option>`;
            });
            $('#enseignantSelect').html(options);
        }
    }, 'json');
}
function annulerRechercheEnseignant() {
    $('#blocRechercheEnseignant').hide();
    $('#blocRechercheClassique').show();
    $('#emploisDuTempsContainer').empty();
    $('#noResultMsg').hide();
}
// Fonction dédiée à l'affichage d'un seul enseignant (recherche spécifique)
function afficherTableauEnseignantUnique(enseignant, seances) {
    // Optionnel : calculer la semaine à partir de la première séance
    let semaineDebut = '';
    let semaineFin = '';
    if (seances.length > 0) {
        let dateRef = seances[0].dateSeance;
        const semaine = getSemaineFromDate(dateRef);
        semaineDebut = formatDateFr(semaine.debut);
        semaineFin = formatDateFr(semaine.fin);
    }
    let html = genererTableauEnseignant(enseignant, seances, '', semaineDebut, semaineFin);
    $('#emploisDuTempsContainer').html(html);
}
function rechercherParEnseignant() {
    let idES = $('#enseignantSelect').val();
    let dateDebut = $('#rechDateDebutEns').val();
    let dateFin = $('#rechDateFinEns').val();
    if (!idES || !dateDebut || !dateFin) {
        alert('Veuillez remplir tous les champs.');
        return;
    }
    $('#emploisDuTempsContainer').empty();
    $('#noResultMsg').hide();
    $.get('api_emplois_enseignants.php', { idES: idES, date_debut: dateDebut, date_fin: dateFin }, function(data) {
        if (data.success && data.data && data.data.length > 0) {
            let enseignant = $('#enseignantSelect option:selected').text();
            afficherTableauEnseignantUnique(enseignant, data.data);
            $('#noResultMsg').hide();
        } else {
            $('#emploisDuTempsContainer').empty();
            $('#noResultMsg').show();
        }
    }, 'json');
}

// Initialisation et handlers
$(document).ready(function() {
    // Handler pour la recherche classique
    $('#formRechercheEmploiEnseignant').on('submit', function(e) {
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
        $.get('api_emplois_enseignants.php', params, function(data) {
            if (data.success && data.data && data.data.length > 0) {
                afficherTousLesTableaux(data.data);
                $('#noResultMsg').hide();
            } else {
                $('#emploisDuTempsContainer').empty();
                $('#noResultMsg').show();
            }
        }, 'json');
    });
    // S'assurer que html2canvas est bien inclus
    if (!window.html2canvas) {
      var s = document.createElement('script');
      s.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js';
      document.head.appendChild(s);
    }
    // Script export PNG avec alerte explicite
    $(document).on('click', '.export-png-btn', function() {
      var tableId = $(this).attr('data-bloc');
      var table = document.getElementById(tableId);
      if (!table) {
        alert("Tableau à exporter introuvable ! Vérifiez que le tableau est bien affiché.");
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
    // Au chargement, si enseignant, remplir automatiquement le select et désactiver la sélection
    <?php if ($estEnseignant): ?>
    // Pré-remplir le select enseignant avec l'enseignant connecté
    $('#enseignantSelect').html('<option value="<?php echo htmlspecialchars($idEnseignantConnecte); ?>" selected><?php echo htmlspecialchars($nomPrenomEnseignant); ?></option>');
    $('#enseignantSelect').prop('disabled', true);
    <?php endif; ?>
});
</script>
</body>
</html> 