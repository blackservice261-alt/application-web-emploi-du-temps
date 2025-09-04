<?php
// Démarrer la session au tout début
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification de la session
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: bienvenue.php");
    exit();
}

// Inclure la connexion à la base de données
include('CONNECTIONBD.php');

try {
    // Récupérer les promotions avec les informations du département
    $sql = "SELECT p.*, d.nomDP 
            FROM promotion p 
            LEFT JOIN departement d ON p.idDP = d.idDP";
    $stmt = $pdo->query($sql);
    $promotions = $stmt->fetchAll();

    // Récupérer les filières uniques
    $sql_filieres = "SELECT DISTINCT fillierePM FROM promotion ORDER BY fillierePM";
    $stmt_filieres = $pdo->query($sql_filieres);
    $filieres = $stmt_filieres->fetchAll(PDO::FETCH_COLUMN);

    // Récupérer les niveaux uniques
    $sql_niveaux = "SELECT DISTINCT niveauPM FROM promotion ORDER BY niveauPM";
    $stmt_niveaux = $pdo->query($sql_niveaux);
    $niveaux = $stmt_niveaux->fetchAll(PDO::FETCH_COLUMN);

    // Récupérer les groupes uniques
    $sql_groupes = "SELECT DISTINCT groupePM FROM promotion ORDER BY groupePM";
    $stmt_groupes = $pdo->query($sql_groupes);
    $groupes = $stmt_groupes->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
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
    <title>Liste Promotions</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/listesetudiants-custom.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css">
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <style>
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
            max-width: 600px;
        }
        .modal-content {
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .modal-header {
            background-color: #4e73df;
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 1rem;
        }
        .modal-header .close {
            color: white;
            text-shadow: none;
            opacity: 0.8;
        }
        .modal-body {
            padding: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #e3e6f0;
            padding: 0.5rem 1rem;
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78,115,223,0.25);
        }
        .required-field::after {
            content: " *";
            color: #e74a3b;
        }
        .modal-footer {
            border-top: 1px solid #e3e6f0;
            padding: 1rem;
        }
        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
        }
        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2653d4;
        }
        .btn-secondary {
            background-color: #858796;
            border-color: #858796;
        }
        .btn-secondary:hover {
            background-color: #717384;
            border-color: #6b6d7d;
        }
        .floating-form {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1050;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .floating-form-content {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .floating-form-header {
            padding: 1rem;
            border-bottom: 1px solid #e3e6f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .floating-form-body {
            padding: 1.5rem;
        }

        .floating-form-footer {
            padding: 1rem;
            border-top: 1px solid #e3e6f0;
            text-align: right;
        }

        .floating-form-footer button {
            margin-left: 0.5rem;
        }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid"> 
            <h3 class="h3 mb-2 font-weight-bold text-primary">Liste Promotions</h3>
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <button class="btn btn-primary btn-sm" onclick="afficherFormulaireAjout()"><i class="fas fa-plus"></i> Ajouter</button>
                        <button class="btn btn-success btn-sm ml-2" onclick="document.getElementById('importModal').style.display='block';"><i class="fas fa-file-import"></i> Importer</button>
                        <div class="dropdown d-inline-block ml-2">
                            <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-file-export"></i> Exporter
                            </button>
                            <div class="dropdown-menu" aria-labelledby="exportDropdown">
                                <a class="dropdown-item" href="#" onclick="exporterPromotions('pdf')">
                                    <i class="fas fa-file-pdf text-danger"></i> PDF
                                </a>
                                <a class="dropdown-item" href="#" onclick="exporterPromotions('excel')">
                                    <i class="fas fa-file-excel text-success"></i> Excel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulaire flottant d'ajout -->
                <div id="formulaireAjout" class="floating-form" style="display: none;">
                    <div class="floating-form-content">
                        <div class="floating-form-header">
                            <h5 class="text-primary mb-0"><i class="fas fa-plus-circle mr-2"></i>Ajouter une Promotion</h5>
                            <button type="button" class="close" onclick="afficherFormulaireAjout()" title="Fermer" aria-label="Fermer le formulaire">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="floating-form-body">
                            <form id="ajouterPromotionForm" method="post" action="traitement_promotion.php">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ajouter-filiere" class="font-weight-bold text-primary required-field">Filière</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-graduation-cap"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="ajouter-filiere" name="filiere" list="filiereList" placeholder="Sélectionner ou saisir" required>
                                                <datalist id="filiereList">
                                                    <?php foreach ($filieres as $filiere): ?>
                                                        <option value="<?php echo htmlspecialchars($filiere); ?>">
                                                    <?php endforeach; ?>
                                                </datalist>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ajouter-niveau" class="font-weight-bold text-primary required-field">Niveau</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="ajouter-niveau" name="niveau" list="niveauList" placeholder="Sélectionner ou saisir" required>
                                                <datalist id="niveauList">
                                                    <?php foreach ($niveaux as $niveau): ?>
                                                        <option value="<?php echo htmlspecialchars($niveau); ?>">
                                                    <?php endforeach; ?>
                                                </datalist>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ajouter-groupe" class="font-weight-bold text-primary required-field">Groupe</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-users"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="ajouter-groupe" name="groupe" list="groupeList" placeholder="Sélectionner ou saisir" required>
                                                <datalist id="groupeList">
                                                    <?php foreach ($groupes as $groupe): ?>
                                                        <option value="<?php echo htmlspecialchars($groupe); ?>">
                                                    <?php endforeach; ?>
                                                </datalist>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="floating-form-footer">
                                    <button type="button" class="btn btn-secondary" onclick="afficherFormulaireAjout()">Annuler</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Enregistrer
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="search-container">
                        <div class="row align-items-end">
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="searchNom" class="small">Nom</label>
                                        <input type="text" class="form-control" id="searchNom" list="nomList" placeholder="Sélectionner ou saisir un nom">
                                    <datalist id="nomList">
                                        <option value="L1 Informatique">
                                        <option value="L2 Mathématiques">
                                        <option value="L3 Physique">
                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="searchDepartement" class="small">Département</label>
                                    <input type="text" class="form-control" id="searchDepartement" list="departementList" placeholder="Sélectionner ou saisir un département">
                                    <datalist id="departementList">
                                        <option value="Informatique">
                                        <option value="Mathématiques">
                                        <option value="Physique">
                                    </datalist>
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
                                    <th>ID</th>
                                    <th>Filière</th>
                                    <th>Niveau</th>
                                    <th>Groupe</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (count($promotions) > 0) {
                                    foreach ($promotions as $row) {
                                        echo "<tr>";
                                        echo "<td>" . $row['idPM'] . "</td>";
                                        echo "<td>" . $row['fillierePM'] . "</td>";
                                        echo "<td>" . $row['niveauPM'] . "</td>";
                                        echo "<td>" . $row['groupePM'] . "</td>";
                                        echo "<td>
                                            <div class='action-btns'>
                                                <button class='btn btn-info btn-sm' onclick='voirPromotion(" . $row['idPM'] . ")' title='Voir les détails'>
                                                    <i class='fas fa-eye'></i>
                                                </button>
                                                <button class='btn btn-warning btn-sm' onclick='modifierPromotion(" . $row['idPM'] . ")' title='Modifier'>
                                                    <i class='fas fa-edit'></i>
                                                </button>
                                                <button class='btn btn-danger btn-sm' onclick='confirmerSuppression(" . $row['idPM'] . ")' title='Supprimer'>
                                                    <i class='fas fa-trash'></i>
                                                </button>
                                            </div>
                                        </td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>Aucune promotion trouvée</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal Voir Promotion -->
            <div class="modal fade" id="voirPromotionModal" tabindex="-1" role="dialog" aria-labelledby="voirPromotionModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="voirPromotionModalLabel">Détails de la Promotion</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">ID</label>
                                        <p id="voir-id" class="border-bottom pb-2 bg-light p-2 rounded"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Filière</label>
                                        <p id="voir-filiere" class="border-bottom pb-2 bg-light p-2 rounded"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Niveau</label>
                                        <p id="voir-niveau" class="border-bottom pb-2 bg-light p-2 rounded"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Groupe</label>
                                        <p id="voir-groupe" class="border-bottom pb-2 bg-light p-2 rounded"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Fermer</button>
                            <button type="button" class="btn btn-warning btn-sm" onclick="modifierPromotion(currentPromotionId)">Modifier</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Modifier Promotion -->
            <div class="modal fade" id="modifierPromotionModal" tabindex="-1" role="dialog" aria-labelledby="modifierPromotionModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title" id="modifierPromotionModalLabel">Modifier la Promotion</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="modifierPromotionForm" class="needs-validation" novalidate>
                                <input type="hidden" id="modifier-id" name="id">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modifier-filiere" class="font-weight-bold text-primary required-field">Filière</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-graduation-cap"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="modifier-filiere" name="filiere" list="filiereList" required>
                                                <datalist id="filiereList">
                                                    <option value="Informatique">
                                                    <option value="Mathématiques">
                                                    <option value="Physique">
                                                    <option value="Chimie">
                                                </datalist>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modifier-niveau" class="font-weight-bold text-primary required-field">Niveau</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="modifier-niveau" name="niveau" list="niveauList" required>
                                                <datalist id="niveauList">
                                                    <option value="L1">
                                                    <option value="L2">
                                                    <option value="L3">
                                                    <option value="M1">
                                                    <option value="M2">
                                                </datalist>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modifier-groupe" class="font-weight-bold text-primary required-field">Groupe</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-users"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="modifier-groupe" name="groupe" list="groupeList" required>
                                                <datalist id="groupeList">
                                                    <option value="A">
                                                    <option value="B">
                                                    <option value="C">
                                                    <option value="D">
                                                </datalist>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-primary btn-sm" onclick="sauvegarderModifications()">Enregistrer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Confirmation de Suppression -->
            <div class="modal fade" id="confirmationSuppressionModal" tabindex="-1" role="dialog" aria-labelledby="confirmationSuppressionModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white py-2">
                            <h5 class="modal-title" id="confirmationSuppressionModalLabel">Confirmation de suppression</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body py-2">
                            <div class="alert alert-danger py-2 mb-2">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Attention !</strong> Cette action est irréversible.
                            </div>
                            <div class="small">
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">ID:</label>
                                    <p id="supprimer-id" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Filière:</label>
                                    <p id="supprimer-filiere" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Niveau:</label>
                                    <p id="supprimer-niveau" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Groupe:</label>
                                    <p id="supprimer-groupe" class="mb-1"></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="supprimerPromotion()">Supprimer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Import -->
            <div id="importModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.3);z-index:9999;align-items:center;justify-content:center;">
                <div style="background:#fff;padding:32px 24px;border-radius:12px;max-width:400px;margin:100px auto;position:relative;box-shadow:0 8px 32px rgba(30,41,59,0.15);">
                    <h5 class="mb-3">Importer un fichier de filières</h5>
                    <form method="post" action="#" enctype="multipart/form-data">
                        <input type="file" name="import_file" accept=".csv,.xlsx,.xls" class="form-control mb-3" required>
                        <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-upload"></i> Importer</button>
                        <button type="button" class="btn btn-secondary btn-sm float-right" onclick="document.getElementById('importModal').style.display='none';">Annuler</button>
                    </form>
                </div>
            </div>
        </div>
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>OUATTARAZANA261@gmail.com, 2025</span>
                </div>
            </div>
        </footer>
    </div>
    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="js/demo/datatables-demo.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script>
        $(document).ready(function() {
            // Initialiser DataTable
            var table = $('#dataTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json'
                },
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Tous"]],
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm',
                        exportOptions: {
                            columns: [0, 1, 2, 3]
                        },
                        title: 'Liste des Promotions'
                    },
                    {
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm',
                        exportOptions: {
                            columns: [0, 1, 2, 3]
                        },
                        title: 'Liste des Promotions'
                    }
                ]
            });

            // Gérer la soumission du formulaire d'ajout
            $('#ajouterPromotionForm').on('submit', function(e) {
                e.preventDefault();
                enregistrerPromotion();
            });
        });

        let currentPromotionId = null;

        function voirPromotion(id) {
            console.log('voirPromotion appelée avec ID:', id);
            currentPromotionId = id;
            
            // Vérifier si le modal existe
            if ($('#voirPromotionModal').length === 0) {
                console.error('Modal voirPromotionModal introuvable!');
                showAlert('danger', 'Erreur: Modal de visualisation introuvable');
                return;
            }
            
            // Faire une requête AJAX pour obtenir les détails de la promotion
            $.ajax({
                url: 'get_promotion.php',
                type: 'POST',
                data: {id: id},
                success: function(response) {
                    console.log('Réponse AJAX reçue:', response);
                    let data = response;
                    
                    // Si la réponse est une chaîne, la parser
                    if (typeof response === 'string') {
                        try {
                            data = JSON.parse(response);
                        } catch (e) {
                            console.error('Erreur JSON:', e);
                            showAlert('danger', 'Erreur lors de la lecture des données de la promotion');
                            return;
                        }
                    }
                    
                    if (data.error) {
                        console.error('Erreur serveur:', data.error);
                        showAlert('danger', 'Erreur: ' + data.error);
                        return;
                    }
                    
                    if (!data || !data.idPM) {
                        console.error('Données invalides:', data);
                        showAlert('danger', 'Promotion introuvable ou réponse invalide');
                        return;
                    }
                    
                    document.getElementById('voir-id').textContent = data.idPM;
                    document.getElementById('voir-filiere').textContent = data.fillierePM;
                    document.getElementById('voir-niveau').textContent = data.niveauPM;
                    document.getElementById('voir-groupe').textContent = data.groupePM;
                    
                    console.log('Ouverture du modal...');
                    $('#voirPromotionModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', {xhr: xhr, status: status, error: error});
                    showAlert('danger', 'Erreur AJAX lors de la récupération de la promotion: ' + error);
                }
            });
        }

        function modifierPromotion(id) {
            console.log('modifierPromotion appelée avec ID:', id);
            currentPromotionId = id;
            
            // Vérifier si le modal existe
            if ($('#modifierPromotionModal').length === 0) {
                console.error('Modal modifierPromotionModal introuvable!');
                showAlert('danger', 'Erreur: Modal de modification introuvable');
                return;
            }
            
            // Faire une requête AJAX pour obtenir les détails de la promotion
            $.ajax({
                url: 'get_promotion.php',
                type: 'POST',
                data: {id: id},
                success: function(response) {
                    console.log('Réponse AJAX reçue pour modification:', response);
                    let data = response;
                    
                    // Si la réponse est une chaîne, la parser
                    if (typeof response === 'string') {
                        try {
                            data = JSON.parse(response);
                        } catch (e) {
                            console.error('Erreur JSON modification:', e);
                            showAlert('danger', 'Erreur lors de la lecture des données de la promotion');
                            return;
                        }
                    }
                    
                    if (data.error) {
                        console.error('Erreur serveur modification:', data.error);
                        showAlert('danger', 'Erreur: ' + data.error);
                        return;
                    }
                    
                    if (!data || !data.idPM) {
                        console.error('Données invalides modification:', data);
                        showAlert('danger', 'Promotion introuvable ou réponse invalide');
                        return;
                    }
                    
                    document.getElementById('modifier-id').value = data.idPM;
                    document.getElementById('modifier-filiere').value = data.fillierePM;
                    document.getElementById('modifier-niveau').value = data.niveauPM;
                    document.getElementById('modifier-groupe').value = data.groupePM;
                    
                    console.log('Ouverture du modal de modification...');
                    $('#modifierPromotionModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX modification:', {xhr: xhr, status: status, error: error});
                    showAlert('danger', 'Erreur AJAX lors de la récupération de la promotion: ' + error);
                }
            });
        }

        function confirmerSuppression(id) {
            console.log('confirmerSuppression appelée avec ID:', id);
            currentPromotionId = id;
            
            // Vérifier si le modal existe
            if ($('#confirmationSuppressionModal').length === 0) {
                console.error('Modal confirmationSuppressionModal introuvable!');
                showAlert('danger', 'Erreur: Modal de suppression introuvable');
                return;
            }
            
            // Faire une requête AJAX pour obtenir les détails de la promotion
            $.ajax({
                url: 'get_promotion.php',
                type: 'POST',
                data: {id: id},
                success: function(response) {
                    console.log('Réponse AJAX reçue pour suppression:', response);
                    let data = response;
                    
                    // Si la réponse est une chaîne, la parser
                    if (typeof response === 'string') {
                        try {
                            data = JSON.parse(response);
                        } catch (e) {
                            console.error('Erreur JSON suppression:', e);
                            showAlert('danger', 'Erreur lors de la lecture des données de la promotion');
                            return;
                        }
                    }
                    
                    if (data.error) {
                        console.error('Erreur serveur suppression:', data.error);
                        showAlert('danger', 'Erreur: ' + data.error);
                        return;
                    }
                    
                    if (!data || !data.idPM) {
                        console.error('Données invalides suppression:', data);
                        showAlert('danger', 'Promotion introuvable ou réponse invalide');
                        return;
                    }
                    
                    document.getElementById('supprimer-id').textContent = data.idPM;
                    document.getElementById('supprimer-filiere').textContent = data.fillierePM;
                    document.getElementById('supprimer-niveau').textContent = data.niveauPM;
                    document.getElementById('supprimer-groupe').textContent = data.groupePM;
                    
                    console.log('Ouverture du modal de suppression...');
                    $('#confirmationSuppressionModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX suppression:', {xhr: xhr, status: status, error: error});
                    showAlert('danger', 'Erreur AJAX lors de la récupération de la promotion: ' + error);
                }
            });
        }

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

        function sauvegarderModifications() {
            const formData = {
                id: document.getElementById('modifier-id').value,
                filiere: document.getElementById('modifier-filiere').value,
                niveau: document.getElementById('modifier-niveau').value,
                groupe: document.getElementById('modifier-groupe').value
            };
            $.ajax({
                url: 'modifier_promotion.php',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    const result = response;
                    if (result.success) {
                        showAlert('success', 'Modification réussie !');
                        $('#modifierPromotionModal').modal('hide');
                        // Mettre à jour dynamiquement la ligne du tableau sans recharger
                        const row = $(`button[onclick='modifierPromotion(${formData.id})']`).closest('tr');
                        row.find('td').eq(1).text(formData.filiere);
                        row.find('td').eq(2).text(formData.niveau);
                        row.find('td').eq(3).text(formData.groupe);
                    } else {
                        showAlert('danger', 'Erreur lors de la modification : ' + result.message);
                    }
                }
            });
        }

        function supprimerPromotion() {
            $.ajax({
                url: 'supprimer_promotion.php',
                type: 'POST',
                data: {id: currentPromotionId},
                dataType: 'json',
                success: function(response) {
                    const result = response;
                    if (result.success) {
                        showAlert('success', 'Suppression réussie !');
                        $('#confirmationSuppressionModal').modal('hide');
                        $(`button[onclick='confirmerSuppression(${currentPromotionId})']`).closest('tr').remove();
                    } else {
                        showAlert('danger', 'Erreur lors de la suppression : ' + result.message);
                    }
                }
            });
        }

        function afficherFormulaireAjout() {
            const formulaire = document.getElementById('formulaireAjout');
            if (formulaire.style.display === 'none') {
                formulaire.style.display = 'flex';
                // Réinitialiser les champs
                document.getElementById('ajouter-filiere').value = '';
                document.getElementById('ajouter-niveau').value = '';
                document.getElementById('ajouter-groupe').value = '';
            } else {
                formulaire.style.display = 'none';
            }
        }

        function enregistrerPromotion() {
            const fillierePM = document.getElementById('ajouter-filiere').value;
            const niveauPM = document.getElementById('ajouter-niveau').value;
            const groupePM = document.getElementById('ajouter-groupe').value;

            // Valeurs par défaut pour les horaires et le jour
            const heureDebut = '08:00';
            const heureFin = '09:00';
            const jourSemaine = ['Lundi']; // À adapter selon l'UI plus tard

            if (!fillierePM || !niveauPM || !groupePM) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur!',
                    text: 'Veuillez remplir tous les champs obligatoires'
                });
                return;
            }

            const formData = new FormData();
            formData.append('fillierePM', fillierePM);
            formData.append('niveauPM', niveauPM);
            formData.append('groupePM', groupePM);
            formData.append('heureDebut', heureDebut);
            formData.append('heureFin', heureFin);
            jourSemaine.forEach(jour => formData.append('jourSemaine[]', jour));

            fetch('traitement_promotion.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur!',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur!',
                    text: 'Une erreur est survenue lors de l\'enregistrement de la promotion'
                });
            });
        }

        function exporterPromotions(format) {
            var table = $('#dataTable').DataTable();
            if (format === 'pdf') {
                table.button('.buttons-pdf').trigger();
            } else if (format === 'excel') {
                table.button('.buttons-excel').trigger();
            }
        }
    </script>
</body>
</html>