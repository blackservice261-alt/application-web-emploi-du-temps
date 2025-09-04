<?php
require_once 'check_auth.php';
// Accessible aux enseignants, responsables et administrateurs
requireRole(['admin', 'responsable', 'enseignant']);
?>
<!DOCTYPE html>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'CONNECTIONBD.php';

// Récupérer l'idES de l'utilisateur connecté
$stmt = $pdo->prepare("SELECT idES, role FROM utilisateur WHERE email = ? LIMIT 1");
$stmt->execute([$_SESSION['user_email']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Si enseignant, filtrer les disponibilités
$where = '';
$params = [];
if ($user && $user['role'] === 'enseignant' && $user['idES']) {
    $where = 'WHERE d.idES = :idES';
    $params[':idES'] = $user['idES'];
}

// Débogage de la connexion à la base de données
try {
    // Vérifier la connexion
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Récupérer les enseignants avec leurs détails
    $enseignants = $pdo->query("
        SELECT e.idES, e.nomES, e.prenomES, e.gradeES 
        FROM enseignant e 
        ORDER BY e.nomES, e.prenomES
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer les cours avec leurs types
    $cours = $pdo->query("
        SELECT c.idCR, c.nomCR, c.typeCR 
        FROM cours c 
        ORDER BY c.nomCR
    ")->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer les promotions avec leurs détails
    $promotions = $pdo->query("
        SELECT p.idPM, p.fillierePM, p.niveauPM, p.groupePM,
               CONCAT(p.fillierePM, ' - ', p.niveauPM, ' - ', p.groupePM) AS libelle 
        FROM promotion p 
        ORDER BY p.fillierePM, p.niveauPM
    ")->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Erreur de base de données : " . $e->getMessage());
    die("Erreur de connexion à la base de données");
}

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_disponibilite'])) {
    try {
        // Récupérer les données du formulaire
        $idES = $_POST['id_enseignant'];
        $dateDebut = $_POST['date_debut'];
        $dateFin = $_POST['date_fin'];
        $jours = $_POST['jours'] ?? [];
        $heuresDebut = $_POST['heure_debut'] ?? [];
        $heuresFin = $_POST['heure_fin'] ?? [];
        $idCR = $_POST['id_cours'];
        $idPM = $_POST['id_promotion'];
        
        // Gérer l'enseignant (existant ou nouveau)
        if (empty($idES)) {
            $enseignantText = trim($_POST['enseignant_text']);
            if (!empty($enseignantText)) {
                // Extraire nom et prénom (simple heuristique : dernier mot est nom)
                $parts = explode(' ', $enseignantText);
                $nomES = array_pop($parts);
                $prenomES = implode(' ', $parts);

                // Vérifier si l'enseignant existe déjà par nom/prénom
                $stmt = $pdo->prepare("SELECT idES FROM enseignant WHERE nomES = :nomES AND prenomES = :prenomES");
                $stmt->execute([':nomES' => $nomES, ':prenomES' => $prenomES]);
                $existingEnseignant = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existingEnseignant) {
                    $idES = $existingEnseignant['idES'];
                } else {
                    // Insérer le nouvel enseignant
                    $stmt = $pdo->prepare("INSERT INTO enseignant (nomES, prenomES) VALUES (:nomES, :prenomES)");
                    $stmt->execute([':nomES' => $nomES, ':prenomES' => $prenomES]);
                    $idES = $pdo->lastInsertId();
                }
            } else {
                throw new Exception("Le champ enseignant est requis.");
            }
        }

        // Gérer le cours (existant ou nouveau)
        if (empty($idCR)) {
            $coursText = trim($_POST['cours_text']);
            if (!empty($coursText)) {
                // Extraire nom et type (simple heuristique : tout avant la première '(' est le nom)
                $matches = [];
                if (preg_match('/^(.+?)\s*\(([^)]+)\)$/', $coursText, $matches)) {
                    $nomCR = trim($matches[1]);
                    $typeCR = trim($matches[2]);
                } else {
                    $nomCR = $coursText;
                    $typeCR = 'Non spécifié'; // Ou une valeur par défaut
                }

                // Vérifier si le cours existe déjà par nom et type
                $stmt = $pdo->prepare("SELECT idCR FROM cours WHERE nomCR = :nomCR AND typeCR = :typeCR");
                $stmt->execute([':nomCR' => $nomCR, ':typeCR' => $typeCR]);
                $existingCours = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existingCours) {
                    $idCR = $existingCours['idCR'];
                } else {
                    // Insérer le nouveau cours
                    $stmt = $pdo->prepare("INSERT INTO cours (nomCR, typeCR) VALUES (:nomCR, :typeCR)");
                    $stmt->execute([':nomCR' => $nomCR, ':typeCR' => $typeCR]);
                    $idCR = $pdo->lastInsertId();
                }
            } else {
                throw new Exception("Le champ cours est requis.");
            }
        }

        // Gérer la promotion (existant ou nouvelle)
        if (empty($idPM)) {
            $promotionText = trim($_POST['promotion_text']);
            if (!empty($promotionText)) {
                // Extraire filiere, niveau, groupe
                $parts = explode(' - ', $promotionText);
                $fillierePM = $parts[0] ?? '';
                $niveauPM = $parts[1] ?? '';
                $groupePM = $parts[2] ?? '';

                // Vérifier si la promotion existe déjà par filiere, niveau, groupe
                $stmt = $pdo->prepare("SELECT idPM FROM promotion WHERE fillierePM = :fillierePM AND niveauPM = :niveauPM AND groupePM = :groupePM");
                $stmt->execute([':fillierePM' => $fillierePM, ':niveauPM' => $niveauPM, ':groupePM' => $groupePM]);
                $existingPromotion = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existingPromotion) {
                    $idPM = $existingPromotion['idPM'];
                } else {
                    // Insérer la nouvelle promotion
                    $stmt = $pdo->prepare("INSERT INTO promotion (fillierePM, niveauPM, groupePM) VALUES (:fillierePM, :niveauPM, :groupePM)");
                    $stmt->execute([':fillierePM' => $fillierePM, ':niveauPM' => $niveauPM, ':groupePM' => $groupePM]);
                    $idPM = $pdo->lastInsertId();
                }
            } else {
                throw new Exception("Le champ filière est requis.");
            }
        }
        
        // Créer un tableau de jours de la semaine avec leurs index
        $joursSemaine = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        
        // Pour chaque jour sélectionné
        foreach ($jours as $index => $jour) {
            $heureDebut = $heuresDebut[$index];
            $heureFin = $heuresFin[$index];
            
            // Trouver l'index du jour dans la semaine (0 pour Lundi, 1 pour Mardi, etc.)
            $jourIndex = array_search($jour, $joursSemaine);
            
            // Calculer la date correspondante
            $date = new DateTime($dateDebut);
            while ($date <= new DateTime($dateFin)) {
                // Si le jour de la semaine correspond au jour sélectionné
                if ($date->format('N') - 1 == $jourIndex) {
                    $dateStr = $date->format('Y-m-d');
                    
                    // Insérer dans la base de données
                    $stmt = $pdo->prepare("
                        INSERT INTO disponibilite_es 
                        (idES, dateDSPES, JOURDSPES, heureDebutDSPES, heureFinDSPES, idCR, idPM) 
                        VALUES 
                        (:idES, :dateDSPES, :jourDSPES, :heureDebut, :heureFin, :idCR, :idPM)
                    ");
                    
                    $stmt->execute([
                        ':idES' => $idES,
                        ':dateDSPES' => $dateStr,
                        ':jourDSPES' => $jour,
                        ':heureDebut' => $heureDebut,
                        ':heureFin' => $heureFin,
                        ':idCR' => $idCR,
                        ':idPM' => $idPM
                    ]);
                }
                $date->modify('+1 day');
            }
        }
        
        // Redirection pour éviter la resoumission du formulaire
        header("Location: Listesdisponibilite2.php?success=1");
        exit();
    } catch (PDOException $e) {
        $error = "Erreur lors de l'ajout de la disponibilité: " . $e->getMessage();
    }
}

// Récupérer les disponibilités existantes
try {
    $query = "
        SELECT d.*, 
               e.nomES, e.prenomES,
               c.nomCR, c.typeCR,
               p.fillierePM, p.niveauPM, p.groupePM
        FROM disponibilite_es d
        JOIN enseignant e ON d.idES = e.idES
        JOIN cours c ON d.idCR = c.idCR
        JOIN promotion p ON d.idPM = p.idPM
        $where
        ORDER BY d.dateDSPES, d.heureDebutDSPES
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $disponibilites = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erreur lors de la récupération des disponibilités : " . $e->getMessage());
    $disponibilites = [];
}
?>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Nouvelle Liste Disponibilités</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/listesetudiants-custom.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="css/modal-complete-fix.css" rel="stylesheet">
    <style>
        .search-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .form-control {
            height: 35px;
            font-size: 0.9rem;
        }
        .form-group {
            margin-bottom: 0.5rem;
        }
        .search-btn {
            padding: 6px 20px;
            font-size: 0.9rem;
        }
        .action-btns {
            display: flex;
            gap: 5px;
        }
        .action-btns .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            line-height: 1.5;
            border-radius: 0.2rem;
        }
        .action-btns .btn i {
            font-size: 0.875rem;
        }
        .modal-lg {
            max-width: 1000px;
        }
        
        .modal-xl {
            max-width: 1200px;
        }
        
        .modal-fullscreen {
            max-width: 100%;
            width: 100%;
            height: 100%;
            margin: 0;
        }
        
        .modal-fullscreen .modal-content {
            height: 100vh;
            border-radius: 0;
        }
        
        .modal-fullscreen .modal-body {
            flex: 1;
            overflow-y: auto;
        }
        /* Masquer les boutons DataTables qui apparaissent au-dessus du tableau */
        .dt-buttons {
            display: none !important;
        }
        
        /* Correction pour les modales Bootstrap */
        .modal {
            z-index: 9999 !important;
        }
        .modal-backdrop {
            z-index: 9998 !important;
        }
        .modal-content {
            pointer-events: auto !important;
        }
        /* Styles for days of the week section */
        .days-container {
            background-color: #f8f9fc;
            border-radius: 8px;
            padding: 30px;
            margin-top: 15px;
            position: relative;
            min-height: 400px;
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
            margin-bottom: 100px;
        }

        .day-item input[type="checkbox"] {
            display: none;
        }

        .day-item label {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 15px;
            border: 2px solid #e3e6f0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: white;
            width: 100%;
            text-align: center;
            position: relative;
            z-index: 1;
            min-height: 120px;
            justify-content: center;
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
            display: none;
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            min-width: 200px;
        }

        .time-range.show {
            display: block !important;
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
                margin-bottom: 120px;
            }

            .time-range {
                width: 100%;
                min-width: 100%;
            }
            
            /* Modal responsive adjustments */
            .modal-lg {
                max-width: 95%;
                margin: 10px auto;
            }
            
            .modal-xl {
                max-width: 98%;
                margin: 5px auto;
            }
            
            #ajouterDisponibiliteModal > div {
                width: 98% !important;
                max-width: 98% !important;
                margin: 10px auto !important;
                padding: 20px 15px !important;
            }
            
            .days-container {
                padding: 15px;
            }
            
            .days-row {
                gap: 5px;
            }
            
            .day-item {
                flex: 0 0 calc(33.333% - 5px);
                margin-bottom: 80px;
            }
        }
        
        @media (max-width: 576px) {
            .day-item {
                flex: 0 0 calc(50% - 5px);
                margin-bottom: 100px;
            }
            
            .time-inputs {
                flex-direction: column;
            }
            
            .time-inputs .form-group {
                min-width: 100%;
            }
        }

        /* Styles pour les modals imbriqués */
        .modal-backdrop {
            z-index: 1040;
        }
        
        #toutesDisponibilitesEnseignantsModal {
            z-index: 1050 !important;
        }
        
        #confirmationSuppressionModal {
            z-index: 1060 !important;
        }
        
        /* S'assurer que le modal de confirmation s'affiche au-dessus */
        .modal.show {
            z-index: 1060 !important;
        }

        /* Responsive pour la modale des disponibilités enseignants */
        @media (max-width: 768px) {
            #toutesDisponibilitesEnseignantsModal .modal-dialog {
                max-width: 98% !important;
                margin: 0.5rem auto !important;
            }
            
            #toutesDisponibilitesEnseignantsModal .modal-body {
                max-height: 60vh !important;
                padding: 0.5rem !important;
            }
            
            #toutesDisponibilitesEnseignantsModal .form-group.row > div {
                margin-bottom: 0.5rem !important;
            }
            
            #toutesDisponibilitesEnseignantsTable {
                font-size: 0.8rem !important;
            }
            
            #toutesDisponibilitesEnseignantsTable th,
            #toutesDisponibilitesEnseignantsTable td {
                padding: 0.3rem 0.2rem !important;
                min-width: auto !important;
            }
        }
        
        @media (max-width: 576px) {
            #toutesDisponibilitesEnseignantsModal .modal-dialog {
                max-width: 100% !important;
                margin: 0 !important;
                height: 100vh !important;
            }
            
            #toutesDisponibilitesEnseignantsModal .modal-content {
                height: 100vh !important;
                border-radius: 0 !important;
            }
            
            #toutesDisponibilitesEnseignantsModal .modal-body {
                max-height: calc(100vh - 120px) !important;
            }
        }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid"> 
            <h3 class="h3 mb-2 font-weight-bold text-primary">Liste Disponibilités</h3>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert" id="successMessage">
                    Disponibilité ajoutée avec succès !
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <script>
                    setTimeout(function() {
                        $('#successMessage').fadeOut('slow', function() {
                            $(this).remove();
                        });
                    }, 2000); // Disparaît après 2 secondes
                </script>
            <?php endif; ?>

            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <button class="btn btn-primary btn-sm" onclick="document.getElementById('ajouterDisponibiliteModal').style.display='block';"><i class="fas fa-plus"></i> Ajouter</button>
                        <button class="btn btn-info btn-sm ml-2" onclick="voirToutesDisponibilitesEnseignants()">
                            <i class="fas fa-calendar-week"></i> Toutes les disponibilités enseignants
                        </button>
                        <!-- Le bouton 'Toutes les disponibilités salles' est supprimé ici -->
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-file-export"></i> Exporter
                        </button>
                        <div class="dropdown-menu" aria-labelledby="exportDropdown">
                            <a class="dropdown-item" href="#" onclick="exporterDisponibilites('pdf')">
                                <i class="fas fa-file-pdf text-danger"></i> PDF
                            </a>
                            <a class="dropdown-item" href="#" onclick="exporterDisponibilites('excel')">
                                <i class="fas fa-file-excel text-success"></i> Excel
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="search-container">
                        <div class="row align-items-end">
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="searchEnseignant" class="small">Enseignant</label>
                                    <input type="text" class="form-control" id="searchEnseignant" placeholder="Rechercher un enseignant">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="searchJour" class="small">Date</label>
                                    <input type="date" class="form-control" id="searchJour" placeholder="Sélectionner une date">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body my-table">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Enseignant</th>
                                    <th>Filière</th>
                                    <th>Cours</th>
                                    <th>Niveau</th>
                                    <th>Jour</th>
                                    <th>Date</th>
                                    <th>Heure début</th>
                                    <th>Heure fin</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($disponibilites as $dispo): ?>
                                <tr data-id="<?= $dispo['idDSPES'] ?>">
                                    <td><?= htmlspecialchars($dispo['prenomES'] . ' ' . $dispo['nomES']) ?></td>
                                    <td><?= htmlspecialchars($dispo['fillierePM']) ?></td>
                                    <td><?= htmlspecialchars($dispo['nomCR']) ?></td>
                                    <td><?= htmlspecialchars($dispo['niveauPM']) ?></td>
                                    <td><?= htmlspecialchars($dispo['JOURDSPES']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($dispo['dateDSPES'])) ?></td>
                                    <td><?= date('H:i', strtotime($dispo['heureDebutDSPES'])) ?></td>
                                    <td><?= date('H:i', strtotime($dispo['heureFinDSPES'])) ?></td>
                                    <td><?= htmlspecialchars($dispo['typeCR']) ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn btn-info btn-sm" onclick="voirDisponibilite(<?= $dispo['idDSPES'] ?>)" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-warning btn-sm" onclick="modifierDisponibilite(<?= $dispo['idDSPES'] ?>)" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="confirmerSuppression(<?= $dispo['idDSPES'] ?>)" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal Voir Disponibilité -->
            <div class="modal fade" id="voirDisponibiliteModal" tabindex="-1" role="dialog" aria-labelledby="voirDisponibiliteModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="voirDisponibiliteModalLabel">Détails de la Disponibilité</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Enseignant</label>
                                        <p id="voir-enseignant" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Filière</label>
                                        <p id="voir-specialite" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Cours</label>
                                        <p id="voir-cours" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Niveau</label>
                                        <p id="voir-niveau" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Type</label>
                                        <p id="voir-type" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Date</label>
                                        <p id="voir-date" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Heure début</label>
                                        <p id="voir-heure-debut" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Heure fin</label>
                                        <p id="voir-heure-fin" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Fermer</button>
                            <button type="button" class="btn btn-warning btn-sm" id="btn-modifier-from-view">Modifier</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Confirmation de Suppression -->
            <div class="modal fade" id="confirmationSuppressionModal" tabindex="-1" role="dialog" aria-labelledby="confirmationSuppressionModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false" style="z-index: 1060;">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white py-2">
                            <h5 class="modal-title" id="confirmationSuppressionModalLabel">Confirmation de suppression définitive</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body py-2">
                            <div class="alert alert-danger py-2 mb-2">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Attention !</strong> Cette action est irréversible. La disponibilité sera supprimée définitivement.
                            </div>
                            <div class="small">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">ID:</label>
                                    <p id="supprimer-id" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Enseignant:</label>
                                    <p id="supprimer-enseignant" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Date:</label>
                                    <p id="supprimer-date" class="mb-1"></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="supprimerDisponibilite()">Supprimer définitivement</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Ajouter Disponibilité -->
            <div id="ajouterDisponibiliteModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;overflow-y:auto;">
                <div style="background:#fff;padding:32px 24px;border-radius:12px;max-width:1200px;width:98%;margin:20px auto;position:relative;box-shadow:0 8px 32px rgba(30,41,59,0.15);max-height:95vh;overflow-y:auto;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0 text-primary"><i class="fas fa-plus-circle mr-2"></i>Ajouter une Disponibilité</h5>
                        <button type="button" class="btn btn-link text-dark p-0" onclick="document.getElementById('ajouterDisponibiliteModal').style.display='none';">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form id="ajouterDisponibiliteForm" method="post" class="needs-validation" novalidate>
                        <input type="hidden" name="ajouter_disponibilite" value="1">
                        
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h6 class="m-0 font-weight-bold text-primary">Informations de l'enseignant</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-12 col-lg-8">
                                        <div class="form-group">
                                            <label for="enseignant_input" class="font-weight-bold text-muted">Enseignant <span class="text-danger">*</span></label>
                                            <?php 
                                            $isEnseignant = ($user && $user['role'] === 'enseignant' && $user['idES']);
                                            $enseignantNomPrenom = '';
                                            if ($isEnseignant) {
                                                // Récupérer le nom/prénom de l'enseignant connecté
                                                $stmtEns = $pdo->prepare("SELECT nomES, prenomES FROM enseignant WHERE idES = ?");
                                                $stmtEns->execute([$user['idES']]);
                                                $ens = $stmtEns->fetch(PDO::FETCH_ASSOC);
                                                $enseignantNomPrenom = ($ens ? $ens['prenomES'] . ' ' . $ens['nomES'] : '');
                                            }
                                            ?>
                                            <?php if ($isEnseignant): ?>
                                                <input type="text" class="form-control" value="<?= htmlspecialchars($enseignantNomPrenom) ?>" readonly>
                                                <input type="hidden" name="id_enseignant" value="<?= htmlspecialchars($user['idES']) ?>">
                                            <?php else: ?>
                                                <input type="text" class="form-control form-control-sm border-primary" id="enseignant_input" name="enseignant_text" list="enseignantsList" placeholder="Sélectionner ou taper un enseignant" required>
                                                <datalist id="enseignantsList">
                                                    <?php foreach ($enseignants as $enseignant): ?>
                                                        <option value="<?= htmlspecialchars($enseignant['prenomES'] . ' ' . $enseignant['nomES'] . ' (' . $enseignant['gradeES'] . ')') ?>" data-id="<?= $enseignant['idES'] ?>">
                                                    <?php endforeach; ?>
                                                </datalist>
                                                <input type="hidden" id="id_enseignant" name="id_enseignant">
                                            <?php endif; ?>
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
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label for="promotion_input" class="font-weight-bold text-muted">Filière <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm border-primary" id="promotion_input" name="promotion_text" list="promotionsList" placeholder="Sélectionner ou taper une filière" required>
                                            <datalist id="promotionsList">
                                                <?php foreach ($promotions as $promotion): ?>
                                                    <option value="<?= htmlspecialchars($promotion['libelle']) ?>" data-id="<?= $promotion['idPM'] ?>">
                                                <?php endforeach; ?>
                                            </datalist>
                                            <input type="hidden" id="id_promotion" name="id_promotion">
                                            <div class="invalid-feedback">Veuillez sélectionner ou taper une filière</div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label for="cours_input" class="font-weight-bold text-muted">Cours <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control form-control-sm border-primary" id="cours_input" name="cours_text" list="coursList" placeholder="Sélectionner ou taper un cours" required>
                                            <datalist id="coursList">
                                                <?php foreach ($cours as $cour): ?>
                                                    <option value="<?= htmlspecialchars($cour['nomCR'] . ' (' . $cour['typeCR'] . ')') ?>" data-id="<?= $cour['idCR'] ?>">
                                                <?php endforeach; ?>
                                            </datalist>
                                            <input type="hidden" id="id_cours" name="id_cours">
                                            <div class="invalid-feedback">Veuillez sélectionner ou taper un cours</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h6 class="m-0 font-weight-bold text-primary">Période du cours</h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label for="date_debut" class="font-weight-bold text-muted">Date de début <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control form-control-sm border-primary" id="date_debut" name="date_debut" required>
                                            <div class="invalid-feedback">Veuillez sélectionner une date de début</div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <div class="form-group">
                                            <label for="date_fin" class="font-weight-bold text-muted">Date de fin <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control form-control-sm border-primary" id="date_fin" name="date_fin" required>
                                            <div class="invalid-feedback">Veuillez sélectionner une date de fin</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-light">
                                <h6 class="m-0 font-weight-bold text-primary">Jours de la semaine</h6>
                            </div>
                            <div class="card-body">
                                <div class="days-container">
                                    <div class="days-row">
                                        <div class="day-item">
                                            <input type="checkbox" class="custom-control-input" id="jour0" name="jours[]" value="Lundi" onchange="toggleTimeRange(this)">
                                            <label class="custom-control-label" for="jour0">
                                                <i class="fas fa-calendar-day"></i>
                                                <span>Lundi</span>
                                            </label>
                                            <div class="time-range" id="timeRange0">
                                                <div class="time-inputs">
                                                    <div class="form-group">
                                                        <label>Début</label>
                                                        <select class="form-control time-select" name="heure_debut[]">
                                                            <option value="08:00">08:00</option>
                                                            <option value="13:15">13:15</option>
                                                            <option value="17:00">17:00</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Fin</label>
                                                        <select class="form-control time-select" name="heure_fin[]">
                                                            <option value="12:15">12:15</option>
                                                            <option value="17:00">17:00</option>
                                                            <option value="23:00">23:00</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="day-item">
                                            <input type="checkbox" class="custom-control-input" id="jour1" name="jours[]" value="Mardi" onchange="toggleTimeRange(this)">
                                            <label class="custom-control-label" for="jour1">
                                                <i class="fas fa-calendar-day"></i>
                                                <span>Mardi</span>
                                            </label>
                                            <div class="time-range" id="timeRange1">
                                                <div class="time-inputs">
                                                    <div class="form-group">
                                                        <label>Début</label>
                                                        <select class="form-control time-select" name="heure_debut[]">
                                                            <option value="08:00">08:00</option>
                                                            <option value="13:15">13:15</option>
                                                            <option value="17:00">17:00</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Fin</label>
                                                        <select class="form-control time-select" name="heure_fin[]">
                                                            <option value="12:15">12:15</option>
                                                            <option value="17:00">17:00</option>
                                                            <option value="23:00">23:00</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="day-item">
                                            <input type="checkbox" class="custom-control-input" id="jour2" name="jours[]" value="Mercredi" onchange="toggleTimeRange(this)">
                                            <label class="custom-control-label" for="jour2">
                                                <i class="fas fa-calendar-day"></i>
                                                <span>Mercredi</span>
                                            </label>
                                            <div class="time-range" id="timeRange2">
                                                <div class="time-inputs">
                                                    <div class="form-group">
                                                        <label>Début</label>
                                                        <select class="form-control time-select" name="heure_debut[]">
                                                            <option value="08:00">08:00</option>
                                                            <option value="13:15">13:15</option>
                                                            <option value="17:00">17:00</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Fin</label>
                                                        <select class="form-control time-select" name="heure_fin[]">
                                                            <option value="12:15">12:15</option>
                                                            <option value="17:00">17:00</option>
                                                            <option value="23:00">23:00</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="days-row">
                                        <div class="day-item">
                                            <input type="checkbox" class="custom-control-input" id="jour3" name="jours[]" value="Jeudi" onchange="toggleTimeRange(this)">
                                            <label class="custom-control-label" for="jour3">
                                                <i class="fas fa-calendar-day"></i>
                                                <span>Jeudi</span>
                                            </label>
                                            <div class="time-range" id="timeRange3">
                                                <div class="time-inputs">
                                                    <div class="form-group">
                                                        <label>Début</label>
                                                        <select class="form-control time-select" name="heure_debut[]">
                                                            <option value="08:00">08:00</option>
                                                            <option value="13:15">13:15</option>
                                                            <option value="17:00">17:00</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Fin</label>
                                                        <select class="form-control time-select" name="heure_fin[]">
                                                            <option value="12:15">12:15</option>
                                                            <option value="17:00">17:00</option>
                                                            <option value="23:00">23:00</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="day-item">
                                            <input type="checkbox" class="custom-control-input" id="jour4" name="jours[]" value="Vendredi" onchange="toggleTimeRange(this)">
                                            <label class="custom-control-label" for="jour4">
                                                <i class="fas fa-calendar-day"></i>
                                                <span>Vendredi</span>
                                            </label>
                                            <div class="time-range" id="timeRange4">
                                                <div class="time-inputs">
                                                    <div class="form-group">
                                                        <label>Début</label>
                                                        <select class="form-control time-select" name="heure_debut[]">
                                                            <option value="08:00">08:00</option>
                                                            <option value="13:15">13:15</option>
                                                            <option value="17:00">17:00</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Fin</label>
                                                        <select class="form-control time-select" name="heure_fin[]">
                                                            <option value="12:15">12:15</option>
                                                            <option value="17:00">17:00</option>
                                                            <option value="23:00">23:00</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="day-item">
                                            <input type="checkbox" class="custom-control-input" id="jour5" name="jours[]" value="Samedi" onchange="toggleTimeRange(this)">
                                            <label class="custom-control-label" for="jour5">
                                                <i class="fas fa-calendar-day"></i>
                                                <span>Samedi</span>
                                            </label>
                                            <div class="time-range" id="timeRange5">
                                                <div class="time-inputs">
                                                    <div class="form-group">
                                                        <label>Début</label>
                                                        <select class="form-control time-select" name="heure_debut[]">
                                                            <option value="08:00">08:00</option>
                                                            <option value="13:15">13:15</option>
                                                            <option value="17:00">17:00</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Fin</label>
                                                        <select class="form-control time-select" name="heure_fin[]">
                                                            <option value="12:15">12:15</option>
                                                            <option value="17:00">17:00</option>
                                                            <option value="23:00">23:00</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="days-row">
                                        <div class="day-item">
                                            <input type="checkbox" class="custom-control-input" id="jour6" name="jours[]" value="Dimanche" onchange="toggleTimeRange(this)">
                                            <label class="custom-control-label" for="jour6">
                                                <i class="fas fa-calendar-day"></i>
                                                <span>Dimanche</span>
                                            </label>
                                            <div class="time-range" id="timeRange6">
                                                <div class="time-inputs">
                                                    <div class="form-group">
                                                        <label>Début</label>
                                                        <select class="form-control time-select" name="heure_debut[]">
                                                            <option value="08:00">08:00</option>
                                                            <option value="13:15">13:15</option>
                                                            <option value="17:00">17:00</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Fin</label>
                                                        <select class="form-control time-select" name="heure_fin[]">
                                                            <option value="12:15">12:15</option>
                                                            <option value="17:00">17:00</option>
                                                            <option value="23:00">23:00</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle mr-1"></i>Sélectionnez les jours et les horaires où ce cours sera programmé
                                </small>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12 d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary btn-sm px-4">
                                    <i class="fas fa-save mr-2"></i>Enregistrer
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm px-4" onclick="document.getElementById('ajouterDisponibiliteModal').style.display='none';">
                                    <i class="fas fa-times mr-2"></i>Annuler
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Toutes les Disponibilités Enseignants -->
            <div class="modal fade" id="toutesDisponibilitesEnseignantsModal" tabindex="-1" role="dialog" aria-labelledby="toutesDisponibilitesEnseignantsModalLabel" aria-hidden="true" style="z-index: 1050;">
                <div class="modal-dialog modal-xl" role="document" style="max-width: 95%; margin: 1rem auto;">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="toutesDisponibilitesEnseignantsModalLabel">
                                <i class="fas fa-chalkboard-teacher mr-2"></i>Disponibilités de tous les enseignants
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                            <div class="form-group row mb-3">
                                <div class="col-lg-3 col-md-6 mb-2">
                                    <label for="filterJourEns" class="font-weight-bold text-muted">Filtrer par jour</label>
                                    <select class="form-control form-control-sm" id="filterJourEns" onchange="filterDisponibilitesEnseignants()">
                                        <option value="">Tous les jours</option>
                                        <option value="Lundi">Lundi</option>
                                        <option value="Mardi">Mardi</option>
                                        <option value="Mercredi">Mercredi</option>
                                        <option value="Jeudi">Jeudi</option>
                                        <option value="Vendredi">Vendredi</option>
                                        <option value="Samedi">Samedi</option>
                                        <option value="Dimanche">Dimanche</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-2">
                                    <label for="filterCreneauEns" class="font-weight-bold text-muted">Filtrer par créneau</label>
                                    <select class="form-control form-control-sm" id="filterCreneauEns" onchange="filterDisponibilitesEnseignants()">
                                        <option value="">Tous les créneaux</option>
                                        <option value="08:00-12:15">08:00 - 12:15</option>
                                        <option value="12:15-17:00">12:15 - 17:00</option>
                                        <option value="08:00-17:00">08:00 - 17:00</option>
                                        <option value="17:00-23:00">17:00 - 23:00</option>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-2">
                                    <label for="filterDateEns" class="font-weight-bold text-muted">Filtrer par date</label>
                                    <input type="date" class="form-control form-control-sm" id="filterDateEns" onchange="filterDisponibilitesEnseignants()">
                                </div>
                                <div class="col-lg-3 col-md-6 mb-2">
                                    <label for="filterStatutEns" class="font-weight-bold text-muted">Filtrer par statut</label>
                                    <select class="form-control form-control-sm" id="filterStatutEns" onchange="filterDisponibilitesEnseignants()">
                                        <option value="">Tous les statuts</option>
                                        <option value="disponible">Disponible</option>
                                        <option value="indisponible">Indisponible</option>
                                        <option value="annulé">Annulé</option>
                                    </select>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-sm" id="toutesDisponibilitesEnseignantsTable" style="font-size: 0.9rem;">
                                    <thead class="thead-light" style="position: sticky; top: 0; z-index: 2; background: #f8f9fa;">
                                        <tr>
                                            <th style="min-width: 150px;">Enseignant</th>
                                            <th style="min-width: 120px;">Filière</th>
                                            <th style="min-width: 150px;">Cours</th>
                                            <th style="min-width: 80px;">Niveau</th>
                                            <th style="min-width: 100px;">Jour</th>
                                            <th style="min-width: 100px;">Date</th>
                                            <th style="min-width: 100px;">Heure Début</th>
                                            <th style="min-width: 100px;">Heure Fin</th>
                                            <th style="min-width: 120px;">Statut</th>
                                            <th style="min-width: 100px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="toutesDisponibilitesEnseignantsTableBody">
                                        <!-- Les disponibilités seront chargées ici -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                                <i class="fas fa-times mr-1"></i>Fermer
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; Your Website 2023</span>
                </div>
            </div>
        </footer>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>
    <script src="js/modal-complete-fix.js"></script>

    <script>
    // Fonction pour afficher/masquer les plages horaires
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

    // Ajouter un gestionnaire de clic global pour fermer les plages horaires
    document.addEventListener('click', function(event) {
        const timeRanges = document.querySelectorAll('.time-range');
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');
        
        let clickedOnTimeRange = false;
        let clickedOnCheckbox = false;
        
        // Vérifier si le clic est sur une plage horaire ou une case à cocher
        timeRanges.forEach(range => {
            if (range.contains(event.target)) {
                clickedOnTimeRange = true;
            }
        });
        
        checkboxes.forEach(checkbox => {
            if (checkbox.contains(event.target)) {
                clickedOnCheckbox = true;
            }
        });
        
        // Si le clic n'est ni sur une plage horaire ni sur une case à cocher, fermer uniquement les plages horaires
        if (!clickedOnTimeRange && !clickedOnCheckbox) {
            timeRanges.forEach(range => {
                range.classList.remove('show');
                setTimeout(() => {
                    range.style.display = 'none';
                }, 300);
            });
        }
    });

    // Fonction de recherche personnalisée
    window.rechercherDisponibilites = function() {
        if (!table) return;
        
        var enseignant = $('#searchEnseignant').val().toLowerCase();
        var date = $('#searchJour').val();

        // Filtrage personnalisé
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            var rowEnseignant = data[0].toLowerCase();
            var rowDate = data[5]; // Date au format dd/mm/yyyy

            var matchEnseignant = enseignant === '' || rowEnseignant.includes(enseignant);
            var matchDate = date === '' || rowDate === date;

            return matchEnseignant && matchDate;
        });

        table.draw();

        // Suppression du filtre personnalisé après utilisation
        $.fn.dataTable.ext.search.pop();
    };

    // Fonction pour voir les détails d'une disponibilité
    function voirDisponibilite(id) {
        const row = document.querySelector(`tr[data-id="${id}"]`);
        if (row) {
            document.getElementById('voir-enseignant').textContent = row.cells[0].textContent;
            document.getElementById('voir-specialite').textContent = row.cells[1].textContent;
            document.getElementById('voir-cours').textContent = row.cells[2].textContent;
            document.getElementById('voir-niveau').textContent = row.cells[3].textContent;
            document.getElementById('voir-date').textContent = row.cells[4].textContent;
            document.getElementById('voir-heure-debut').textContent = row.cells[5].textContent;
            document.getElementById('voir-heure-fin').textContent = row.cells[6].textContent;
            document.getElementById('voir-type').textContent = row.cells[7].textContent;
            
            $('#voirDisponibiliteModal').modal('show');
        }
    }

    // Fonction pour modifier une disponibilité
    function modifierDisponibilite(id) {
        // Charger les données via AJAX et afficher dans une modal
        fetch('modifier_disponibilite.php?id=' + id)
            .then(response => response.text())
            .then(html => {
                // Créer une modal dynamique
                const modal = document.createElement('div');
                modal.className = 'modal fade';
                modal.id = 'modifierDisponibiliteModal';
                modal.innerHTML = `
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            ${html}
                        </div>
                    </div>
                `;
                document.body.appendChild(modal);
                
                // Afficher la modal
                $(modal).modal('show');
                
                // Gérer la fermeture
                $(modal).on('hidden.bs.modal', function() {
                    document.body.removeChild(modal);
                });
            });
    }

    // Fonction pour confirmer la suppression
    function confirmerSuppression(id) {
        const row = document.querySelector(`tr[data-id="${id}"]`);
        if (row) {
            document.getElementById('supprimer-id').textContent = id;
            document.getElementById('supprimer-enseignant').textContent = row.cells[0].textContent;
            document.getElementById('supprimer-date').textContent = row.cells[4].textContent;
            
            // S'assurer que le modal de confirmation s'affiche au-dessus
            $('#confirmationSuppressionModal').modal({
                backdrop: 'static',
                keyboard: false,
                show: true
            });
        }
    }

    // Fonction pour supprimer définitivement une disponibilité
    function supprimerDisponibilite() {
        const id = document.getElementById('supprimer-id').textContent;
        fetch('supprimer_definitivement_disponibilite.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'id=' + id
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', 'Disponibilité supprimée définitivement !');
                // Retirer la ligne du tableau principal
                const row = document.querySelector(`tr[data-id="${id}"]`);
                if (row) row.remove();
                // Si le tableau principal est vide, afficher le message
                if (document.querySelectorAll('#dataTable tbody tr').length === 0) {
                    const tbody = document.querySelector('#dataTable tbody');
                    const tr = document.createElement('tr');
                    const td = document.createElement('td');
                    td.colSpan = 10;
                    td.className = 'text-center text-muted';
                    td.textContent = 'Aucune disponibilité enregistrée';
                    tr.appendChild(td);
                    tbody.appendChild(tr);
                }
                // Retirer la ligne dans la modale enseignants
                $('#toutesDisponibilitesEnseignantsTableBody tr').filter(function() {
                    return $(this).find('button.btn-danger').attr('onclick') && $(this).find('button.btn-danger').attr('onclick').includes('confirmerSuppression(' + id + ')');
                }).remove();
                if ($('#toutesDisponibilitesEnseignantsTableBody tr').length === 0) {
                    $('#toutesDisponibilitesEnseignantsTableBody').append('<tr><td colspan="9" class="text-center text-muted">Aucune disponibilité enregistrée</td></tr>');
                }
                $('#confirmationSuppressionModal').modal('hide');
            } else {
                showAlert('danger', 'Erreur lors de la suppression : ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            showAlert('danger', 'Une erreur est survenue lors de la suppression');
        });
    }

    // Gestionnaire pour s'assurer que les modals s'affichent correctement
    $(document).ready(function() {
        // Gestionnaire pour le modal de confirmation
        $('#confirmationSuppressionModal').on('shown.bs.modal', function () {
            $(this).css('z-index', '1060');
        });
        
        // Gestionnaire pour le modal des disponibilités
        $('#toutesDisponibilitesEnseignantsModal').on('shown.bs.modal', function () {
            $(this).css('z-index', '1050');
        });
    });

    // Fonction pour exporter les disponibilités
    function exporterDisponibilites(format) {
        var table = $('#dataTable').DataTable();
        if (format === 'excel') {
            table.button('.buttons-excel').trigger();
        } else if (format === 'pdf') {
            table.button('.buttons-pdf').trigger();
        }
    }

    let table; // Variable globale pour la table DataTable

    // Initialisation de DataTables
    $(document).ready(function() {
        table = $('#dataTable').DataTable({
            destroy: true,
            language: {
                url: 'js/i18n/French.json'
            },
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Tous"]],
            dom: 'rtip', // Supprimer 'f' pour ne pas afficher la barre de recherche DataTables
            buttons: [
                {
                    extend: 'excel',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    className: 'btn btn-success btn-sm',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7],
                        modifier: {
                            search: 'applied',
                            order: 'applied'
                        }
                    },
                    title: 'Liste des Disponibilités'
                },
                {
                    extend: 'pdf',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    className: 'btn btn-danger btn-sm',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7],
                        modifier: {
                            search: 'applied',
                            order: 'applied'
                        }
                    },
                    title: 'Liste des Disponibilités'
                }
            ]
        });

        // Appliquer la recherche automatiquement lors du changement des filtres
        $('.form-control').on('change keyup', function() {
            rechercherDisponibilites();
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
    });

    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show fixed-top m-3`;
        alertDiv.role = 'alert';
        alertDiv.innerHTML = `<i class=\"fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}\"></i> ${message}
            <button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-label=\"Close\">
                <span aria-hidden=\"true\">&times;</span>
            </button>`;
        document.body.appendChild(alertDiv);
        setTimeout(() => {
            $(alertDiv).alert('close');
        }, 3000);
    }

    function voirToutesDisponibilitesEnseignants() {
        $('#toutesDisponibilitesEnseignantsModal').modal('show');
        $('#toutesDisponibilitesEnseignantsTableBody').html('<tr><td colspan="9" class="text-center"><i class="fas fa-spinner fa-spin"></i> Chargement en cours...</td></tr>');
        $.ajax({
            url: 'get_all_disponibilites_enseignants.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.error) {
                    $('#toutesDisponibilitesEnseignantsTableBody').html('<tr><td colspan="9" class="text-center text-danger">Erreur: ' + data.error + '</td></tr>');
                    return;
                }
                $('#toutesDisponibilitesEnseignantsTableBody').empty();
                if (data.disponibilites && data.disponibilites.length > 0) {
                    data.disponibilites.forEach(function(dispo) {
                        // Déterminer la classe CSS et le badge selon le statut
                        let rowClass = '';
                        let badgeClass = '';
                        let statutText = '';
                        
                        switch(dispo.statut) {
                            case 'disponible':
                                rowClass = 'table-success';
                                badgeClass = 'badge-success';
                                statutText = 'Disponible';
                                break;
                            case 'indisponible':
                                rowClass = 'table-danger';
                                badgeClass = 'badge-danger';
                                statutText = 'Indisponible';
                                break;
                            case 'annulé':
                                rowClass = 'table-warning';
                                badgeClass = 'badge-warning';
                                statutText = 'Annulé';
                                break;
                            default:
                                rowClass = 'table-secondary';
                                badgeClass = 'badge-secondary';
                                statutText = dispo.statut || 'Inconnu';
                        }
                        
                        const row = `
                            <tr class="${rowClass}">
                                <td>${dispo.enseignant || ''}</td>
                                <td>${dispo.filiere || ''}</td>
                                <td>${dispo.cours || ''}</td>
                                <td>${dispo.niveau || ''}</td>
                                <td>${dispo.jour || ''}</td>
                                <td>${dispo.dateDSPES ? formatDateFr(dispo.dateDSPES) : ''}</td>
                                <td>${dispo.heure_debut || ''}</td>
                                <td>${dispo.heure_fin || ''}</td>
                                <td>
                                    <span class="badge ${badgeClass}">
                                        ${statutText}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button class="btn btn-danger btn-sm" onclick="confirmerSuppression(${dispo.idDSPES})" title="Supprimer définitivement">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                        $('#toutesDisponibilitesEnseignantsTableBody').append(row);
                    });
                } else {
                    $('#toutesDisponibilitesEnseignantsTableBody').append(`
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                Aucune disponibilité enregistrée
                            </td>
                        </tr>
                    `);
                }
            },
            error: function(xhr, status, error) {
                $('#toutesDisponibilitesEnseignantsTableBody').html('<tr><td colspan="9" class="text-center text-danger">Erreur lors du chargement des disponibilités</td></tr>');
            }
        });
    }

    // --- AJOUT : fonctions de normalisation commune ---
    function normalizeStatut(str) {
        return (str || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '') // retire les accents
            .replace(/\s+/g, ''); // retire les espaces
    }
    function padTime(str) {
        str = (str || '').trim();
        if (/^\d:\d{2}$/.test(str)) return '0' + str;
        if (/^\d{2}:\d{2}$/.test(str)) return str;
        return str;
    }
    function normalizeCreneau(debut, fin) {
        return padTime(debut) + '-' + padTime(fin);
    }
    // --- FIN AJOUT ---

    function filterDisponibilitesEnseignants() {
        const jour = $('#filterJourEns').val();
        const creneau = $('#filterCreneauEns').val();
        const statut = $('#filterStatutEns').val();
        const date = $('#filterDateEns').val();
        $('#toutesDisponibilitesEnseignantsTableBody tr').each(function() {
            const row = $(this);
            let show = true;
            // Filtre par jour
            if (jour && row.find('td').eq(4).text() !== jour) show = false;
            // Filtre par créneau
            if (creneau) {
                const debut = row.find('td').eq(6).text().trim().slice(0,5);
                const fin = row.find('td').eq(7).text().trim().slice(0,5);
                const rowCreneau = normalizeCreneau(debut, fin);
                if (rowCreneau !== creneau) show = false;
            }
            // Filtre par date
            if (date) {
                // La date dans le tableau est au format dd/mm/yyyy ou yyyy-mm-dd
                const rowDate = row.find('td').eq(5).text();
                // Essayer de matcher les deux formats
                const dateParts = date.split('-');
                const dateFr = dateParts[2] + '/' + dateParts[1] + '/' + dateParts[0];
                if (rowDate !== dateFr && rowDate !== date) show = false;
            }
            // Filtre par statut
            if (statut) {
                const badge = normalizeStatut(row.find('td').eq(8).find('span').text());
                const statutFilter = normalizeStatut(statut);
                if (badge !== statutFilter) show = false;
            }
            row.toggle(show);
        });
    }

    function filterDisponibilitesSalles() {
        const salle = $('#filterSalle').val().toLowerCase();
        const campus = $('#filterCampus').val().toLowerCase();
        const jour = $('#filterJourSalle').val();
        const creneau = $('#filterCreneauSalle').val();
        const statut = $('#filterStatutSalle').val();
        $('#toutesDisponibilitesSallesTableBody tr').each(function() {
            const row = $(this);
            let show = true;
            if (salle && !row.find('td').eq(0).text().toLowerCase().includes(salle)) show = false;
            if (campus && !row.find('td').eq(1).text().toLowerCase().includes(campus)) show = false;
            if (jour) {
                const jourCell = row.find('td').eq(3).text().toLowerCase();
                if (jourCell !== jour.toLowerCase()) show = false;
            }
            // Filtre créneau
            if (creneau) {
                let debut = row.find('td').eq(5).text().trim().slice(0,5);
                let fin = row.find('td').eq(6).text().trim().slice(0,5);
                const rowCreneau = normalizeCreneau(debut, fin);
                if (rowCreneau !== creneau) show = false;
            }
            if (statut) {
                const badge = normalizeStatut(row.find('td').eq(7).find('span').text());
                const statutFilter = normalizeStatut(statut);
                if (badge !== statutFilter) show = false;
            }
            row.toggle(show);
        });
    }

    function voirToutesDisponibilitesSalles() {
        $('#toutesDisponibilitesSallesModal').modal('show');
        $('#toutesDisponibilitesSallesTableBody').html('<tr><td colspan="8" class="text-center"><i class="fas fa-spinner fa-spin"></i> Chargement en cours...</td></tr>');
        $.ajax({
            url: 'get_all_disponibilites.php',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.error) {
                    $('#toutesDisponibilitesSallesTableBody').html('<tr><td colspan="8" class="text-center text-danger">Erreur: ' + data.error + '</td></tr>');
                    return;
                }
                $('#toutesDisponibilitesSallesTableBody').empty();
                if (data.disponibilites && data.disponibilites.length > 0) {
                    data.disponibilites.forEach(function(dispo) {
                        let rowClass = '';
                        let badgeClass = '';
                        let statutText = '';
                        switch((dispo.statutDSPSLT||'').toLowerCase()) {
                            case 'disponible':
                                rowClass = 'table-success'; badgeClass = 'badge-success'; statutText = 'Disponible'; break;
                            case 'indisponible':
                                rowClass = 'table-danger'; badgeClass = 'badge-danger'; statutText = 'Indisponible'; break;
                            case 'annulé':
                                rowClass = 'table-warning'; badgeClass = 'badge-warning'; statutText = 'Annulé'; break;
                            default:
                                rowClass = 'table-secondary'; badgeClass = 'badge-secondary'; statutText = dispo.statutDSPSLT || 'Inconnu';
                        }
                        const row = `
                            <tr class="${rowClass}">
                                <td>${dispo.nomSL || ''}</td>
                                <td>${dispo.nomCampus || ''}</td>
                                <td>${dispo.filiere || ''}</td>
                                <td>${dispo.jourDSPSLT || ''}</td>
                                <td>${dispo.dateDSPSLT || ''}</td>
                                <td>${dispo.heureDebutDSPSLT || ''}</td>
                                <td>${dispo.heureFinDSPSLT || ''}</td>
                                <td><span class="badge ${badgeClass}">${statutText}</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button class="btn btn-danger btn-sm" onclick="confirmerSuppressionSalle(${dispo.idDSPSLT})" title="Supprimer définitivement">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `;
                        $('#toutesDisponibilitesSallesTableBody').append(row);
                    });
                } else {
                    $('#toutesDisponibilitesSallesTableBody').append(`
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Aucune disponibilité enregistrée
                            </td>
                        </tr>
                    `);
                }
            },
            error: function(xhr, status, error) {
                $('#toutesDisponibilitesSallesTableBody').html('<tr><td colspan="8" class="text-center text-danger">Erreur lors du chargement des disponibilités</td></tr>');
            }
        });
    }

    function formatDateFr(dateStr) {
      if (!dateStr) return '';
      // Utilise la même logique que la liste principale : date('d/m/Y', strtotime(...))
      const d = new Date(dateStr);
      if (!isNaN(d.getTime())) {
        const day = ('0' + d.getDate()).slice(-2);
        const month = ('0' + (d.getMonth() + 1)).slice(-2);
        const year = d.getFullYear();
        return day + '/' + month + '/' + year;
      }
      // Fallback si le format n'est pas reconnu
      const parts = dateStr.split('-');
      if (parts.length === 3) return parts[2] + '/' + parts[1] + '/' + parts[0];
      return dateStr;
    }

    </script>
</body>
</html>