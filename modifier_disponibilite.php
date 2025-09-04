<?php
require_once 'CONNECTIONBD.php';

// Récupérer l'ID de la disponibilité à modifier
$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID de disponibilité non spécifié");
}

try {
    // Récupérer les données de la disponibilité
    $stmt = $pdo->prepare("
        SELECT d.*, 
               e.nomES, e.prenomES, e.gradeES,
               c.nomCR, c.typeCR,
               p.fillierePM, p.niveauPM, p.groupePM, CONCAT(p.fillierePM, ' - ', p.niveauPM, ' - ', p.groupePM) AS libelle 
        FROM disponibilite_es d
        JOIN enseignant e ON d.idES = e.idES
        JOIN cours c ON d.idCR = c.idCR
        JOIN promotion p ON d.idPM = p.idPM
        WHERE d.idDSPES = ?
    ");
    $stmt->execute([$id]);
    $dispo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$dispo) {
        die("Disponibilité non trouvée");
    }

    // Récupérer les enseignants, cours et promotions pour les listes déroulantes
    $enseignants = $pdo->query("SELECT idES, nomES, prenomES, gradeES FROM enseignant ORDER BY nomES, prenomES")->fetchAll(PDO::FETCH_ASSOC);
    $cours = $pdo->query("SELECT idCR, nomCR, typeCR FROM cours ORDER BY nomCR")->fetchAll(PDO::FETCH_ASSOC);
    $promotions = $pdo->query("SELECT idPM, fillierePM, niveauPM, groupePM, CONCAT(fillierePM, ' - ', niveauPM, ' - ', groupePM) AS libelle FROM promotion ORDER BY fillierePM, niveauPM")->fetchAll(PDO::FETCH_ASSOC);

    // Pour pré-cocher les jours et les heures
    $dispoJour = $dispo['JOURDSPES'];
    $dispoHeureDebut = substr($dispo['heureDebutDSPES'], 0, 5);
    $dispoHeureFin = substr($dispo['heureFinDSPES'], 0, 5);

} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}
?>

<?php
require_once 'check_auth.php';
// Accessible aux enseignants, responsables et administrateurs
requireRole(['admin', 'responsable', 'enseignant']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Disponibilité</title>
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../css/listesetudiants-custom.css" rel="stylesheet"> <!-- Assurez-vous que ce fichier est accessible -->
    <style>
        .container {
            max-width: 800px;
            margin-top: 50px;
        }
        /* Styles for days of the week section (copied from Listesdisponibilite2.php) */
        .days-container {
            background-color: #f8f9fc;
            border-radius: 8px;
            padding: 20px;
            margin-top: 15px;
            position: relative;
            min-height: 300px; /* Adjust as needed */
        }

        .days-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            gap: 10px;
            position: relative;
        }

        .days-row:last-child {
            margin-bottom: 0;
        }

        .day-item {
            flex: 1;
            position: relative;
            margin-bottom: 100px; /* Space for time range */
        }

        .day-item input[type="checkbox"] {
            display: none;
        }

        .day-item label {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 12px;
            border: 2px solid #e3e6f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: white;
            width: 100%;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .day-item label:hover {
            background-color: #f8f9fc;
            border-color: #4e73df;
            transform: translateY(-2px);
        }

        .day-item input[type="checkbox"]:checked + label {
            background-color: #4e73df;
            border-color: #4e73df;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(78,115,223,0.2);
        }

        .day-item label i {
            font-size: 1.2em;
            margin-bottom: 8px;
        }

        .day-item label span {
            font-size: 0.9em;
            font-weight: 500;
        }

        .day-item input[type="checkbox"]:checked + label i,
        .day-item input[type="checkbox"]:checked + label span {
            color: white;
        }

        /* Style for time ranges */
        .time-range {
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            right: 0;
            z-index: 1000;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 15px;
            display: none; /* Hidden by default */
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            min-width: 200px; /* Ensure enough space */
        }

        .time-range.show {
            display: block !important; /* Override display:none */
            opacity: 1;
            transform: translateY(0);
        }

        .time-inputs {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .time-inputs .form-group {
            flex: 1;
            margin-bottom: 0;
            min-width: 120px;
        }

        .time-inputs label {
            font-size: 0.85em;
            color: #666;
            margin-bottom: 5px;
            font-weight: 500;
            display: block;
        }

        .time-select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #e3e6f0;
            border-radius: 6px;
            font-size: 0.9em;
            transition: all 0.3s ease;
            background-color: #f8f9fc;
        }

        .time-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78,115,223,0.25);
            background-color: white;
        }

        /* Responsive adjustments for smaller screens */
        @media (max-width: 768px) {
            .days-row {
                flex-wrap: wrap;
            }
            
            .day-item {
                flex: 0 0 calc(50% - 10px);
                margin-bottom: 120px; /* Adjust for smaller screens */
            }

            .time-range {
                width: 100%;
                min-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 text-primary"><i class="fas fa-edit mr-2"></i>Modifier une Disponibilité</h5>
            <button type="button" class="btn btn-link text-dark p-0" onclick="window.location.href='Listesdisponibilite2.php';">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form id="modifierDisponibiliteForm" method="post" action="traitement_modification.php" class="needs-validation" novalidate>
            <input type="hidden" name="id" value="<?= htmlspecialchars($dispo['idDSPES']) ?>">
            
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="m-0 font-weight-bold text-primary">Informations de l'enseignant</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="enseignant_input" class="font-weight-bold text-muted">Enseignant <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm border-primary" id="enseignant_input" name="enseignant_text" list="enseignantsList" placeholder="Sélectionner ou taper un enseignant" value="<?= htmlspecialchars($dispo['prenomES'] . ' ' . $dispo['nomES'] . ' (' . $dispo['gradeES'] . ')') ?>" required>
                                <datalist id="enseignantsList">
                                    <?php foreach ($enseignants as $enseignant): ?>
                                        <option value="<?= htmlspecialchars($enseignant['prenomES'] . ' ' . $enseignant['nomES'] . ' (' . $enseignant['gradeES'] . ')') ?>" data-id="<?= $enseignant['idES'] ?>">
                                    <?php endforeach; ?>
                                </datalist>
                                <input type="hidden" id="id_enseignant" name="id_enseignant" value="<?= htmlspecialchars($dispo['idES']) ?>">
                                <div class="invalid-feedback">Veuillez sélectionner ou taper un enseignant</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="m-0 font-weight-bold text-primary">Détails du cours</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="promotion_input" class="font-weight-bold text-muted">Filière <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm border-primary" id="promotion_input" name="promotion_text" list="promotionsList" placeholder="Sélectionner ou taper une filière" value="<?= htmlspecialchars($dispo['libelle']) ?>" required>
                                <datalist id="promotionsList">
                                    <?php foreach ($promotions as $promotion): ?>
                                        <option value="<?= htmlspecialchars($promotion['libelle']) ?>" data-id="<?= $promotion['idPM'] ?>">
                                    <?php endforeach; ?>
                                </datalist>
                                <input type="hidden" id="id_promotion" name="id_promotion" value="<?= htmlspecialchars($dispo['idPM']) ?>">
                                <div class="invalid-feedback">Veuillez sélectionner ou taper une filière</div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="cours_input" class="font-weight-bold text-muted">Cours <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm border-primary" id="cours_input" name="cours_text" list="coursList" placeholder="Sélectionner ou taper un cours" value="<?= htmlspecialchars($dispo['nomCR'] . ' (' . $dispo['typeCR'] . ')') ?>" required>
                                <datalist id="coursList">
                                    <?php foreach ($cours as $cour): ?>
                                        <option value="<?= htmlspecialchars($cour['nomCR'] . ' (' . $cour['typeCR'] . ')') ?>" data-id="<?= $cour['idCR'] ?>">
                                    <?php endforeach; ?>
                                </datalist>
                                <input type="hidden" id="id_cours" name="id_cours" value="<?= htmlspecialchars($dispo['idCR']) ?>">
                                <div class="invalid-feedback">Veuillez sélectionner ou taper un cours</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="m-0 font-weight-bold text-primary">Date et horaire</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="date_debut" class="font-weight-bold text-muted">Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="date_debut" name="date_debut" value="<?= htmlspecialchars($dispo['dateDSPES']) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="jour" class="font-weight-bold text-muted">Jour <span class="text-danger">*</span></label>
                                <select class="form-control" id="jour" name="jour" required>
                                    <option value="Lundi" <?= $dispo['JOURDSPES'] == 'Lundi' ? 'selected' : '' ?>>Lundi</option>
                                    <option value="Mardi" <?= $dispo['JOURDSPES'] == 'Mardi' ? 'selected' : '' ?>>Mardi</option>
                                    <option value="Mercredi" <?= $dispo['JOURDSPES'] == 'Mercredi' ? 'selected' : '' ?>>Mercredi</option>
                                    <option value="Jeudi" <?= $dispo['JOURDSPES'] == 'Jeudi' ? 'selected' : '' ?>>Jeudi</option>
                                    <option value="Vendredi" <?= $dispo['JOURDSPES'] == 'Vendredi' ? 'selected' : '' ?>>Vendredi</option>
                                    <option value="Samedi" <?= $dispo['JOURDSPES'] == 'Samedi' ? 'selected' : '' ?>>Samedi</option>
                                    <option value="Dimanche" <?= $dispo['JOURDSPES'] == 'Dimanche' ? 'selected' : '' ?>>Dimanche</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="heure_debut" class="font-weight-bold text-muted">Heure début <span class="text-danger">*</span></label>
                                <select class="form-control" id="heure_debut" name="heure_debut" required>
                                    <option value="08:00" <?= $dispoHeureDebut == '08:00' ? 'selected' : '' ?>>08:00</option>
                                    <option value="09:00" <?= $dispoHeureDebut == '09:00' ? 'selected' : '' ?>>09:00</option>
                                    <option value="10:15" <?= $dispoHeureDebut == '10:15' ? 'selected' : '' ?>>10:15</option>
                                    <option value="11:15" <?= $dispoHeureDebut == '11:15' ? 'selected' : '' ?>>11:15</option>
                                    <option value="12:15" <?= $dispoHeureDebut == '12:15' ? 'selected' : '' ?>>12:15</option>
                                    <option value="13:15" <?= $dispoHeureDebut == '13:15' ? 'selected' : '' ?>>13:15</option>
                                    <option value="14:15" <?= $dispoHeureDebut == '14:15' ? 'selected' : '' ?>>14:15</option>
                                    <option value="15:30" <?= $dispoHeureDebut == '15:30' ? 'selected' : '' ?>>15:30</option>
                                    <option value="16:30" <?= $dispoHeureDebut == '16:30' ? 'selected' : '' ?>>16:30</option>
                                    <option value="17:30" <?= $dispoHeureDebut == '17:30' ? 'selected' : '' ?>>17:30</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="heure_fin" class="font-weight-bold text-muted">Heure fin <span class="text-danger">*</span></label>
                                <select class="form-control" id="heure_fin" name="heure_fin" required>
                                    <option value="09:00" <?= $dispoHeureFin == '09:00' ? 'selected' : '' ?>>09:00</option>
                                    <option value="10:00" <?= $dispoHeureFin == '10:00' ? 'selected' : '' ?>>10:00</option>
                                    <option value="11:15" <?= $dispoHeureFin == '11:15' ? 'selected' : '' ?>>11:15</option>
                                    <option value="12:15" <?= $dispoHeureFin == '12:15' ? 'selected' : '' ?>>12:15</option>
                                    <option value="13:15" <?= $dispoHeureFin == '13:15' ? 'selected' : '' ?>>13:15</option>
                                    <option value="14:15" <?= $dispoHeureFin == '14:15' ? 'selected' : '' ?>>14:15</option>
                                    <option value="15:15" <?= $dispoHeureFin == '15:15' ? 'selected' : '' ?>>15:15</option>
                                    <option value="16:30" <?= $dispoHeureFin == '16:30' ? 'selected' : '' ?>>16:30</option>
                                    <option value="17:00" <?= $dispoHeureFin == '17:00' ? 'selected' : '' ?>>17:00</option>
                                    <option value="23:00" <?= $dispoHeureFin == '23:00' ? 'selected' : '' ?>>23:00</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4 mb-4">
                <div class="col-12 text-right">
                    <button type="submit" class="btn btn-primary btn-sm px-4 mr-2">
                        <i class="fas fa-save mr-2"></i>Enregistrer
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm px-4" onclick="window.location.href='Listesdisponibilite2.php';">
                        <i class="fas fa-times mr-2"></i>Annuler
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../js/sb-admin-2.min.js"></script>
    <script>
    // Fonction pour afficher/masquer les plages horaires (copied from Listesdisponibilite2.php)
    function toggleTimeRange(checkbox) {
        const timeRange = document.getElementById('timeRange' + checkbox.id.replace('jour', ''));
        if (checkbox.checked) {
            timeRange.style.display = 'block';
            setTimeout(() => {
                timeRange.classList.add('show');
            }, 10);
        } else {
            timeRange.classList.remove('show');
            setTimeout(() => {
                timeRange.style.display = 'none';
            }, 300);
        }
    }

    // Initialiser l'affichage des plages horaires au chargement
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.day-item input[type="checkbox"]').forEach(checkbox => {
            toggleTimeRange(checkbox);
        });
    });

    // JavaScript for handling datalist selections for Enseignant
    const enseignantInput = document.getElementById('enseignant_input');
    const idEnseignantHidden = document.getElementById('id_enseignant');
    const enseignantsList = document.getElementById('enseignantsList');

    enseignantInput.addEventListener('input', function() {
        const selectedOption = Array.from(enseignantsList.options).find(option => option.value === enseignantInput.value);
        if (selectedOption) {
            idEnseignantHidden.value = selectedOption.dataset.id;
        } else {
            idEnseignantHidden.value = ''; // Set to empty if no match, PHP will handle it
        }
    });

    // JavaScript for handling datalist selections for Filière
    const promotionInput = document.getElementById('promotion_input');
    const idPromotionHidden = document.getElementById('id_promotion');
    const promotionsList = document.getElementById('promotionsList');

    promotionInput.addEventListener('input', function() {
        const selectedOption = Array.from(promotionsList.options).find(option => option.value === promotionInput.value);
        if (selectedOption) {
            idPromotionHidden.value = selectedOption.dataset.id;
        } else {
            idPromotionHidden.value = '';
        }
    });

    // JavaScript for handling datalist selections for Cours
    const coursInput = document.getElementById('cours_input');
    const idCoursHidden = document.getElementById('id_cours');
    const coursList = document.getElementById('coursList');

    coursInput.addEventListener('input', function() {
        const selectedOption = Array.from(coursList.options).find(option => option.value === coursInput.value);
        if (selectedOption) {
            idCoursHidden.value = selectedOption.dataset.id;
        } else {
            idCoursHidden.value = '';
        }
    });
    </script>
</body>
</html> 