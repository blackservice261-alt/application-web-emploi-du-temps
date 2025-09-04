<?php
require_once 'CONNECTIONBD.php';

// Récupérer la liste des salles pour le select
$stmt = $pdo->query("SELECT idSL, nomSL FROM salle");
$salles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les noms d'équipements distincts pour la datalist
$stmt = $pdo->query("SELECT DISTINCT nomEQ FROM equipement");
$nomsEquipement = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Récupérer les types d'équipements distincts pour la datalist
$stmt = $pdo->query("SELECT DISTINCT typeEQ FROM equipement");
$typesEquipement = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Récupérer les états d'équipements distincts pour la datalist
$stmt = $pdo->query("SELECT DISTINCT etatEQ FROM equipement");
$etatsEquipement = $stmt->fetchAll(PDO::FETCH_COLUMN);

?>
<?php
require_once 'check_auth.php';
// Seuls les administrateurs et responsables peuvent accéder à cette page
requireRole(['admin', 'responsable']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Nouvelle Liste Équipements</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/listesetudiants-custom.css" rel="stylesheet">
    <link href="css/bootstrap5-compat.css" rel="stylesheet">
    <link href="css/modal-fix.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
            max-width: 900px;
        }
        .select2-container {
            width: 100% !important;
        }
        .select2-container .select2-selection--single {
            height: calc(1.5em + 0.5rem + 2px) !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 1.5 !important;
            padding-left: 0.5rem !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: calc(1.5em + 0.5rem + 2px) !important;
        }
        .search-box {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fc;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .input-group-text {
            background-color: #f8f9fc;
            border-right: none;
        }
        .form-control {
            border-left: none;
        }
        .form-control:focus {
            border-color: #ced4da;
            box-shadow: none;
        }
        .input-group:focus-within {
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: #80bdff;
        }
        .select2-container--default .select2-selection--single {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }
        .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid"> 

            <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Équipement ajouté avec succès !
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <script>
                    // Script pour faire disparaître le message d'alerte après 5 secondes
                    $(document).ready(function() {
                        setTimeout(function() {
                            $('.alert').fadeOut('slow');
                        }, 5000);
                    });
                </script>
            <?php endif; ?>

            <h3 class="h3 mb-2 font-weight-bold text-primary">Liste Équipements</h3>
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <a href="formulaire_equipement.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
                        <button class="btn btn-success btn-sm ml-2" onclick="document.getElementById('importModal').style.display='block';"><i class="fas fa-file-import"></i> Importer</button>
                        <button class="btn btn-info btn-sm ml-2" onclick="exporterEquipements()"><i class="fas fa-file-export"></i> Exporter</button>
                    </div>
                </div>
                <div class="card-body my-table">
                    <div class="search-container">
                        <div class="row align-items-end">
                            <div class="col-md-5">
                                <div class="form-group mb-0">
                                    <label for="searchNom" class="small">Nom</label>
                                    <input type="text" class="form-control" id="searchNom" list="nomList" placeholder="Sélectionner ou saisir un nom">
                                    <datalist id="nomList">
                                        <?php foreach ($nomsEquipement as $nom): ?>
                                            <option value="<?php echo htmlspecialchars($nom); ?>">
                                        <?php endforeach; ?>
                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group mb-0">
                                    <label for="searchType" class="small">Type</label>
                                    <input type="text" class="form-control" id="searchType" list="typeList" placeholder="Sélectionner ou saisir un type">
                                    <datalist id="typeList">
                                        <?php foreach ($typesEquipement as $type): ?>
                                            <option value="<?php echo htmlspecialchars($type); ?>">
                                        <?php endforeach; ?>
                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-2 text-right">
                                <button type="button" class="btn btn-link" id="clearSearch" title="Effacer la recherche">
                                    <i class="fas fa-times"></i>
                                </button>
                                <button type="button" class="btn btn-link" id="toggleSearch" title="Afficher/Masquer la recherche">
                                    <i class="fas fa-search fa-rotate-90"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="equipementsTable" width="100%" cellspacing="0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Code</th>
                                    <th>Nom</th>
                                    <th>Type</th>
                                    <th>État</th>
                                    <th>Salle</th>
                                    <th>Date d'acquisition</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Les données seront chargées par DataTables via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal Voir Équipement -->
            <div class="modal fade" id="voirEquipementModal" tabindex="-1" role="dialog" aria-labelledby="voirEquipementModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="voirEquipementModalLabel"><i class="fas fa-info-circle mr-2"></i>Détails de l'Équipement</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Code</label>
                                        <p id="voir-code" class="border-bottom pb-2 bg-light p-2 rounded"></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Nom</label>
                                        <p id="voir-nom" class="border-bottom pb-2 bg-light p-2 rounded"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Type</label>
                                        <p id="voir-type" class="border-bottom pb-2 bg-light p-2 rounded"></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">État</label>
                                        <p id="voir-etat" class="border-bottom pb-2 bg-light p-2 rounded"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Salle</label>
                                        <p id="voir-salle" class="border-bottom pb-2 bg-light p-2 rounded"></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Date d'acquisition</label>
                                        <p id="voir-date" class="border-bottom pb-2 bg-light p-2 rounded"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fas fa-times mr-1"></i>Fermer</button>
                            <button type="button" class="btn btn-warning btn-sm" onclick="modifierEquipement(currentEquipementId)"><i class="fas fa-edit mr-1"></i>Modifier</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Modifier Équipement -->
            <div class="modal fade" id="modifierEquipementModal" tabindex="-1" role="dialog" aria-labelledby="modifierEquipementModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title" id="modifierEquipementModalLabel"><i class="fas fa-edit mr-2"></i>Modifier l'Équipement</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="modifierEquipementForm" class="needs-validation" novalidate>
                                <input type="hidden" id="modifier-id" name="id">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modifier-code" class="font-weight-bold text-primary">Code *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="modifier-code" name="code" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modifier-nom" class="font-weight-bold text-primary">Nom *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="modifier-nom" name="nom" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modifier-type" class="font-weight-bold text-primary">Type *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-cube"></i></span>
                                                </div>
                                                <select class="form-control form-control-sm" id="modifier-type" name="type" required>
                                                    <option value="">Sélectionner un type</option>
                                                    <?php foreach ($typesEquipement as $type): ?>
                                                        <option value="<?php echo htmlspecialchars($type); ?>"><?php echo htmlspecialchars($type); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modifier-etat" class="font-weight-bold text-primary">État *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                                </div>
                                                <select class="form-control form-control-sm" id="modifier-etat" name="etat" required>
                                                    <option value="">Sélectionner un état</option>
                                                    <?php foreach ($etatsEquipement as $etat): ?>
                                                        <option value="<?php echo htmlspecialchars($etat); ?>"><?php echo htmlspecialchars($etat); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modifier-salle" class="font-weight-bold text-primary">Salle *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-door-open"></i></span>
                                                </div>
                                                <select class="form-control form-control-sm" id="modifier-salle" name="salle" required>
                                                    <option value="">Sélectionner une salle</option>
                                                    <?php foreach ($salles as $salle): ?>
                                                        <option value="<?php echo htmlspecialchars($salle['nomSL']); ?>"><?php echo htmlspecialchars($salle['nomSL']); ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modifier-date" class="font-weight-bold text-primary">Date d'acquisition *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                                </div>
                                                <input type="date" class="form-control form-control-sm" id="modifier-date" name="date_acquisition" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fas fa-times mr-1"></i>Annuler</button>
                            <button type="button" class="btn btn-primary btn-sm" onclick="sauvegarderModifications()"><i class="fas fa-save mr-1"></i>Enregistrer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Ajouter Équipement -->
            <div class="modal fade" id="ajouterEquipementModal" tabindex="-1" role="dialog" aria-labelledby="ajouterEquipementModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="ajouterEquipementModalLabel"><i class="fas fa-plus-circle mr-2"></i>Ajouter un Équipement</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="ajouterEquipementForm" class="needs-validation" novalidate>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ajouter-code" class="font-weight-bold text-primary">Code *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="ajouter-code" name="code" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ajouter-nom" class="font-weight-bold text-primary">Nom *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="ajouter-nom" name="nom" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ajouter-type" class="font-weight-bold text-primary">Type *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-cube"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="ajouter-type" name="type" list="typeListAjouter" required>
                                                <datalist id="typeListAjouter">
                                                    <?php foreach ($typesEquipement as $type): ?>
                                                        <option value="<?php echo htmlspecialchars($type); ?>">
                                                    <?php endforeach; ?>
                                                </datalist>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ajouter-etat" class="font-weight-bold text-primary">État *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="ajouter-etat" name="etat" list="etatListAjouter" required>
                                                <datalist id="etatListAjouter">
                                                    <?php foreach ($etatsEquipement as $etat): ?>
                                                        <option value="<?php echo htmlspecialchars($etat); ?>">
                                                    <?php endforeach; ?>
                                                </datalist>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ajouter-salle" class="font-weight-bold text-primary">Salle *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-door-open"></i></span>
                                                </div>
                                                <input type="text" class="form-control form-control-sm" id="ajouter-salle" name="salle" list="salleListAjouter" required>
                                                <datalist id="salleListAjouter">
                                                    <?php foreach ($salles as $salle): ?>
                                                        <option value="<?php echo htmlspecialchars($salle['nomSL']); ?>">
                                                    <?php endforeach; ?>
                                                </datalist>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ajouter-date" class="font-weight-bold text-primary">Date d'acquisition *</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                                </div>
                                                <input type="date" class="form-control form-control-sm" id="ajouter-date" name="date_acquisition" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><i class="fas fa-times mr-1"></i>Annuler</button>
                            <button type="button" class="btn btn-primary btn-sm" onclick="sauvegarderNouvelEquipement()"><i class="fas fa-save mr-1"></i>Enregistrer</button>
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
                                    <label class="font-weight-bold mb-0">Nom:</label>
                                    <p id="supprimer-nom" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Type:</label>
                                    <p id="supprimer-type" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Salle:</label>
                                    <p id="supprimer-salle" class="mb-1"></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="supprimerEquipement()">Supprimer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Import -->
            <div id="importModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.3);z-index:9999;align-items:center;justify-content:center;">
                <div style="background:#fff;padding:32px 24px;border-radius:12px;max-width:400px;margin:100px auto;position:relative;box-shadow:0 8px 32px rgba(30,41,59,0.15);">
                    <h5 class="mb-3">Importer un fichier d'équipements</h5>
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script>
    let currentEquipementId = null;

    $(document).ready(function() {
        // Gestion du bouton de rotation pour la recherche
        $('#toggleSearch').click(function() {
            $('.search-container .form-group').slideToggle();
            $(this).find('i').toggleClass('fa-rotate-90');
        });

        // Gestion du bouton d'effacement de la recherche
        $('#clearSearch').click(function() {
            $('#searchNom').val('');
            $('#searchType').val('');
            table.ajax.reload();
        });

        var table = $('#equipementsTable').DataTable({
            destroy: true,
            "processing": true,
            "serverSide": false,
            "ajax": {
                "url": "liste_equipements.php",
                "type": "POST",
                "data": function(d) {
                    d.nom = $('#searchNom').val();
                    d.type = $('#searchType').val();
                }
            },
            "columns": [
                { 
                    "data": "idEQ",
                    "render": function(data) {
                        return 'EQ' + String(data).padStart(3, '0');
                    }
                },
                { "data": "nomEQ" },
                { "data": "typeEQ" },
                { "data": "etatEQ" },
                { "data": "nomSL" },
                { 
                    "data": "dateAQEQ",
                    "render": function(data) {
                        return data ? new Date(data).toLocaleDateString('fr-FR') : 'N/A';
                    }
                },
                {
                    "data": null,
                    "render": function(data, type, row) {
                        return '<div class="action-btns">' +
                               '<button class="btn btn-info btn-sm" onclick="voirEquipement(' + row.idEQ + ')"><i class="fas fa-eye"></i></button>' +
                               '<button class="btn btn-warning btn-sm" onclick="modifierEquipement(' + row.idEQ + ')"><i class="fas fa-edit"></i></button>' +
                               '<button class="btn btn-danger btn-sm" onclick="confirmerSuppression(' + row.idEQ + ')"><i class="fas fa-trash"></i></button>' +
                               '</div>';
                    }
                }
            ],
            "language": {
                "url": "js/i18n/French.json"
            },
            "dom": 'rtip',
            "searching": false
        });

        // Recharger la table quand les filtres changent
        $('#searchNom, #searchType').on('keyup change', function() {
            table.ajax.reload();
        });
    });

    function voirEquipement(id) {
        currentEquipementId = id;
        $.ajax({
            url: 'get_equipement.php',
            type: 'GET',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.error) {
                    alert('Erreur: ' + response.error);
                    return;
                }
                
                $('#voir-code').text('EQ' + String(response.idEQ).padStart(3, '0'));
                $('#voir-nom').text(response.nomEQ || 'N/A');
                $('#voir-type').text(response.typeEQ || 'N/A');
                $('#voir-etat').text(response.etatEQ || 'N/A');
                $('#voir-salle').text(response.nomSL || 'N/A');
                $('#voir-date').text(response.dateAQEQ ? new Date(response.dateAQEQ).toLocaleDateString('fr-FR') : 'N/A');
                    $('#voirEquipementModal').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX:', error);
                alert('Erreur de communication avec le serveur');
            }
        });
    }

    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show fixed-top m-3`;
        alertDiv.role = 'alert';
        alertDiv.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>`;
        document.body.appendChild(alertDiv);
        setTimeout(() => {
            $(alertDiv).alert('close');
        }, 3000);
    }

    function modifierEquipement(id) {
        currentEquipementId = id;
        $.ajax({
            url: 'get_equipement.php',
            type: 'GET',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.error) {
                    showAlert('danger', 'Erreur: ' + response.error);
                    return;
                }
                
                $('#modifier-id').val(response.idEQ);
                $('#modifier-code').val('EQ' + String(response.idEQ).padStart(3, '0'));
                $('#modifier-nom').val(response.nomEQ);
                $('#modifier-type').val(response.typeEQ);
                $('#modifier-etat').val(response.etatEQ);
                $('#modifier-salle').val(response.nomSL);
                $('#modifier-date').val(response.dateAQEQ);
                    $('#modifierEquipementModal').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX:', error);
                showAlert('danger', 'Erreur de communication avec le serveur');
            }
        });
    }

    function confirmerSuppression(id) {
        currentEquipementId = id;
        $.ajax({
            url: 'get_equipement.php',
            type: 'GET',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.error) {
                    showAlert('danger', 'Erreur: ' + response.error);
                    return;
                }
                
                $('#supprimer-id').text('EQ' + String(response.idEQ).padStart(3, '0'));
                $('#supprimer-nom').text(response.nomEQ);
                $('#supprimer-type').text(response.typeEQ);
                $('#supprimer-salle').text(response.nomSL || 'N/A');
                    $('#confirmationSuppressionModal').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX:', error);
                showAlert('danger', 'Erreur de communication avec le serveur');
            }
        });
    }

    function supprimerEquipement() {
        $.ajax({
            url: 'supprimer_equipement.php',
            type: 'POST',
            data: JSON.stringify({ id: currentEquipementId }),
            contentType: 'application/json',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showAlert('success', response.message);
                    $('#confirmationSuppressionModal').modal('hide');
                    $(`button[onclick='confirmerSuppression(${currentEquipementId})']`).closest('tr').remove();
                    $('#equipementsTable').DataTable().ajax.reload();
                } else {
                    showAlert('danger', 'Erreur: ' + (response.error || 'Erreur lors de la suppression'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX:', error);
                showAlert('danger', 'Erreur de communication avec le serveur');
            }
        });
    }

    function sauvegarderModifications() {
        const form = document.getElementById('modifierEquipementForm');
        if (form.checkValidity()) {
            const formData = {
                idEQ: $('#modifier-id').val(),
                nomEQ: $('#modifier-nom').val().trim(),
                typeEQ: $('#modifier-type').val().trim(),
                etatEQ: $('#modifier-etat').val().trim(),
                nomSL: $('#modifier-salle').val().trim(),
                dateAQEQ: $('#modifier-date').val()
            };

            if (!formData.nomEQ || !formData.typeEQ || !formData.etatEQ || !formData.nomSL || !formData.dateAQEQ) {
                showAlert('danger', 'Veuillez remplir tous les champs obligatoires');
                return;
            }

            $.ajax({
                url: 'modifier_equipement.php',
                type: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showAlert('success', response.message);
                        $('#modifierEquipementModal').modal('hide');
                        $('#equipementsTable').DataTable().ajax.reload();
                    } else {
                        showAlert('danger', 'Erreur: ' + (response.error || 'Erreur lors de la modification'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    let errorMessage = 'Erreur de communication avec le serveur';
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.error) {
                            errorMessage = response.error;
                        }
                    } catch (e) {
                        errorMessage = 'Erreur serveur: ' + xhr.status + ' ' + xhr.statusText;
                    }
                    showAlert('danger', errorMessage);
                }
            });
        } else {
            form.classList.add('was-validated');
        }
    }

    function ajouterEquipement() {
        document.getElementById('ajouterEquipementForm').reset();
        document.getElementById('ajouterEquipementForm').classList.remove('was-validated');
        $('#ajouterEquipementModal').modal('show');
    }

    function sauvegarderNouvelEquipement() {
        const form = document.getElementById('ajouterEquipementForm');
        if (form.checkValidity()) {
            const formData = {
                nomEQ: document.getElementById('ajouter-nom').value.trim(),
                typeEQ: document.getElementById('ajouter-type').value.trim(),
                etatEQ: document.getElementById('ajouter-etat').value.trim(),
                nomSL: document.getElementById('ajouter-salle').value.trim(),
                dateAQEQ: document.getElementById('ajouter-date').value
            };

            if (!formData.nomEQ || !formData.typeEQ || !formData.etatEQ || !formData.nomSL || !formData.dateAQEQ) {
                showAlert('danger', 'Veuillez remplir tous les champs obligatoires');
                return;
            }

            $.ajax({
                url: 'ajouter_equipement.php',
                type: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showAlert('success', "Équipement ajouté avec succès !");
                        $('#ajouterEquipementModal').modal('hide');
                        $('#equipementsTable').DataTable().ajax.reload();
                    } else {
                        showAlert('danger', "Erreur lors de l'ajout de l'équipement : " + (response.error || 'Erreur inconnue'));
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    let errorMessage = 'Erreur de communication avec le serveur';
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.error) {
                            errorMessage = response.error;
                        }
                    } catch (e) {
                        errorMessage = 'Erreur serveur: ' + xhr.status + ' ' + xhr.statusText;
                    }
                    showAlert('danger', errorMessage);
                }
            });
        } else {
            form.classList.add('was-validated');
        }
    }
    </script>
</body>
</html> 