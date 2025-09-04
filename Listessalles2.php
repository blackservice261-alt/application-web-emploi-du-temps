<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
require_once 'CONNECTIONBD.php';

// Récupérer toutes les salles avec leurs campus
$stmt = $pdo->query("
    SELECT s.*, c.nomCP as nomCampus 
    FROM salle s 
    LEFT JOIN campus c ON s.idCP = c.idCP 
    ORDER BY s.nomSL
");
$salles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer tous les campus pour le select de modification
$stmt = $pdo->query("SELECT idCP, nomCP FROM campus ORDER BY nomCP");
$campus = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Liste des Salles</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/listesetudiants-custom.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="css/modal-complete-fix.css" rel="stylesheet">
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
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid"> 
            <h3 class="h3 mb-2 font-weight-bold text-primary">Liste des Salles</h3>
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-end align-items-center">
                    <div>
                        <a href="formulaire_salle.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
                        <button class="btn btn-info btn-sm ml-2" onclick="voirToutesDisponibilites()">
                            <i class="fas fa-calendar-week"></i> Toutes les disponibilités
                        </button>
                        <button class="btn btn-success btn-sm ml-2" onclick="document.getElementById('importModal').style.display='block';"><i class="fas fa-file-import"></i> Importer</button>
                        <div class="dropdown d-inline-block ml-2">
                            <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-file-export"></i> Exporter
                            </button>
                            <div class="dropdown-menu" aria-labelledby="exportDropdown">
                                <a class="dropdown-item" href="#" onclick="exporterSalles('pdf')">
                                    <i class="fas fa-file-pdf text-danger"></i> PDF
                                </a>
                                <a class="dropdown-item" href="#" onclick="exporterSalles('excel')">
                                    <i class="fas fa-file-excel text-success"></i> Excel
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="search-container">
                        <div class="row align-items-end">
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="searchNom" class="small">Nom</label>
                                    <input type="text" class="form-control" id="searchNom" placeholder="Rechercher par nom">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="searchType" class="small">Type</label>
                                    <input type="text" class="form-control" id="searchType" placeholder="Rechercher par type">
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
                                    <th>Code</th>
                                    <th>Nom</th>
                                    <th>Bâtiment</th>
                                    <th>Capacité</th>
                                    <th>Type</th>
                                    <th>Campus</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($salles as $salle): ?>
                                <tr>
                                    <td>SAL<?php echo str_pad($salle['idSL'], 3, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($salle['nomSL'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($salle['batimentSL'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($salle['capaciteSL'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($salle['typeSL'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($salle['nomCampus'] ?? ''); ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn btn-info btn-sm" onclick="voirSalle(<?php echo $salle['idSL']; ?>)" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-success btn-sm" onclick="voirDisponibilites(<?php echo $salle['idSL']; ?>)" title="Voir les disponibilités">
                                                <i class="fas fa-calendar-alt"></i>
                                            </button>
                                            <button class="btn btn-warning btn-sm" onclick="modifierSalle(<?php echo $salle['idSL']; ?>)" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="confirmerSuppression(<?php echo $salle['idSL']; ?>)" title="Supprimer">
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
            <!-- Modal Voir Salle -->
            <div class="modal fade" id="voirSalleModal" tabindex="-1" role="dialog" aria-labelledby="voirSalleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="voirSalleModalLabel">Détails de la Salle</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Code</label>
                                        <p id="voir-code" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Nom</label>
                                        <p id="voir-nom" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Bâtiment</label>
                                        <p id="voir-batiment" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Capacité</label>
                                        <p id="voir-capacite" class="border-bottom pb-2"></p>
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
                                        <label class="font-weight-bold">Campus</label>
                                        <p id="voir-campus" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Fermer</button>
                            <button type="button" class="btn btn-warning btn-sm" onclick="modifierSalle(currentSalleId)">Modifier</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Modifier Salle -->
            <div class="modal fade" id="modifierSalleModal" tabindex="-1" role="dialog" aria-labelledby="modifierSalleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title" id="modifierSalleModalLabel">Modifier la Salle</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="modifierSalleForm" class="needs-validation" novalidate>
                                <input type="hidden" id="modifier-id" name="id">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-code">Code *</label>
                                            <input type="text" class="form-control form-control-sm" id="modifier-code" name="code" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-nom">Nom *</label>
                                            <input type="text" class="form-control form-control-sm" id="modifier-nom" name="nom" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-batiment">Bâtiment *</label>
                                            <input type="text" class="form-control form-control-sm" id="modifier-batiment" name="batiment" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-capacite">Capacité *</label>
                                            <input type="number" class="form-control form-control-sm" id="modifier-capacite" name="capacite" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-type">Type *</label>
                                            <select class="form-control form-control-sm" id="modifier-type" name="type" required>
                                                <option value="">Sélectionnez un type</option>
                                                <option value="Amphithéâtre">Amphithéâtre</option>
                                                <option value="Salle de cours">Salle de cours</option>
                                                <option value="Laboratoire">Laboratoire</option>
                                                <option value="Salle informatique">Salle informatique</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-campus">Campus *</label>
                                            <select class="form-control form-control-sm" id="modifier-campus" name="idCP" required>
                                                <option value="">Sélectionnez un campus</option>
                                                <?php foreach ($campus as $c): ?>
                                                    <option value="<?php echo $c['idCP']; ?>"><?php echo htmlspecialchars($c['nomCP'] ?? ''); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer py-2">
                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                                    <button type="button" class="btn btn-warning btn-sm" onclick="sauvegarderModifications()">Enregistrer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Confirmation Suppression -->
            <div class="modal fade" id="confirmationSuppressionModal" tabindex="-1" role="dialog" aria-labelledby="confirmationSuppressionModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="confirmationSuppressionModalLabel">Confirmer la suppression</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Êtes-vous sûr de vouloir supprimer cette salle ?</p>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Code</label>
                                        <p id="supprimer-code" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Nom</label>
                                        <p id="supprimer-nom" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Bâtiment</label>
                                        <p id="supprimer-batiment" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Capacité</label>
                                        <p id="supprimer-capacite" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Type</label>
                                        <p id="supprimer-type" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Campus</label>
                                        <p id="supprimer-campus" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="supprimerSalle()">Supprimer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Disponibilités Salle -->
            <div class="modal fade" id="disponibilitesSalleModal" tabindex="-1" role="dialog" aria-labelledby="disponibilitesSalleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title" id="disponibilitesSalleModalLabel">Disponibilités de la Salle</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Salle</label>
                                        <p id="disponibilites-nom-salle" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Campus</label>
                                        <p id="disponibilites-campus-salle" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <!-- AJOUT FILTRES -->
                            <div class="form-group row mb-3">
                                <div class="col-md-4">
                                    <label for="filterJourSalleModal">Filtrer par jour</label>
                                    <select class="form-control form-control-sm" id="filterJourSalleModal" onchange="filterDisponibilitesSalleModal()">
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
                                <div class="col-md-4">
                                    <label for="filterCreneauSalleModal">Filtrer par créneau</label>
                                    <select class="form-control form-control-sm" id="filterCreneauSalleModal" onchange="filterDisponibilitesSalleModal()">
                                        <option value="">Tous les créneaux</option>
                                        <option value="08:00-12:15">08:00 - 12:15</option>
                                        <option value="13:15-17:00">13:15 - 17:00</option>
                                        <option value="08:00-17:00">08:00 - 17:00</option>
                                        <option value="17:00-23:00">17:00 - 23:00</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="filterStatutSalleModal">Filtrer par statut</label>
                                    <select class="form-control form-control-sm" id="filterStatutSalleModal" onchange="filterDisponibilitesSalleModal()">
                                        <option value="">Tous les statuts</option>
                                        <option value="disponible">Disponible</option>
                                        <option value="indisponible">Indisponible</option>
                                    </select>
                                </div>
                            </div>
                            <!-- FIN AJOUT FILTRES -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm" id="disponibilitesTable">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Filière</th>
                                            <th>Jour</th>
                                            <th>Date</th>
                                            <th>Heure Début</th>
                                            <th>Heure Fin</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="disponibilitesTableBody">
                                        <!-- Les disponibilités seront chargées ici -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Import -->
            <div id="importModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.3);z-index:9999;align-items:center;justify-content:center;">
                <div style="background:#fff;padding:32px 24px;border-radius:12px;max-width:400px;margin:100px auto;position:relative;box-shadow:0 8px 32px rgba(30,41,59,0.15);">
                    <h5 class="mb-3"><i class="fas fa-file-import text-success mr-2"></i>Importer des salles</h5>
                    <form method="post" action="#" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="importFile" class="small">Fichier à importer</label>
                            <input type="file" class="form-control" id="importFile" name="import_file" accept=".csv,.xlsx,.xls" required>
                            <small class="form-text text-muted">Formats acceptés : CSV, Excel (XLSX, XLS)</small>
                        </div>
                        <div class="form-group">
                            <label class="small">Options d'import</label>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="skipHeader" checked>
                                <label class="custom-control-label" for="skipHeader">Ignorer la première ligne (en-têtes)</label>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-4">
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-upload mr-2"></i>Importer
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('importModal').style.display='none';">
                                <i class="fas fa-times mr-2"></i>Annuler
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Export -->
            <div id="exportModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.3);z-index:9999;align-items:center;justify-content:center;">
                <div style="background:#fff;padding:32px 24px;border-radius:12px;max-width:400px;margin:100px auto;position:relative;box-shadow:0 8px 32px rgba(30,41,59,0.15);">
                    <h5 class="mb-3"><i class="fas fa-file-pdf text-danger mr-2"></i>Exporter le tableau en PDF</h5>
                    <form method="post" action="#" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="exportOptions" class="small">Options d'export</label>
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" class="custom-control-input" id="landscape" checked>
                                <label class="custom-control-label" for="landscape">Format paysage (recommandé)</label>
                            </div>
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="includeFilters" checked>
                                <label class="custom-control-label" for="includeFilters">Inclure les filtres appliqués</label>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mt-4">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-file-pdf mr-2"></i>Exporter en PDF
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="document.getElementById('exportModal').style.display='none';">
                                <i class="fas fa-times mr-2"></i>Annuler
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Toutes les Disponibilités -->
            <div class="modal fade" id="toutesDisponibilitesModal" tabindex="-1" role="dialog" aria-labelledby="toutesDisponibilitesModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="toutesDisponibilitesModalLabel">Disponibilités de toutes les salles</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group row mb-3">
                                <div class="col-md-4">
                                    <label for="filterJour">Filtrer par jour</label>
                                    <select class="form-control form-control-sm" id="filterJour" onchange="filterToutesDisponibilites()">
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
                                <div class="col-md-4">
                                    <label for="filterCreneau">Filtrer par créneau</label>
                                    <select class="form-control form-control-sm" id="filterCreneau" onchange="filterToutesDisponibilites()">
                                        <option value="">Tous les créneaux</option>
                                        <option value="08:00-12:15">08:00 - 12:15</option>
                                        <option value="13:15-17:00">13:15 - 17:00</option>
                                        <option value="08:00-17:00">08:00 - 17:00</option>
                                        <option value="17:00-23:00">17:00 - 23:00</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="filterStatut">Filtrer par statut</label>
                                    <select class="form-control form-control-sm" id="filterStatut" onchange="filterToutesDisponibilites()">
                                        <option value="">Tous les statuts</option>
                                        <option value="disponible">Disponible</option>
                                        <option value="indisponible">Indisponible</option>
                                    </select>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm" id="toutesDisponibilitesTable">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Salle</th>
                                            <th>Campus</th>
                                            <th>Filière</th>
                                            <th>Jour</th>
                                            <th>Date</th>
                                            <th>Heure Début</th>
                                            <th>Heure Fin</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="toutesDisponibilitesTableBody">
                                        <!-- Les disponibilités seront chargées ici -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Fermer</button>
                        </div>
                    </div>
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
    <script src="js/modal-complete-fix.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script>
        $(document).ready(function() {
            // Initialisation de DataTable
            var table = $('#dataTable').DataTable({
                destroy: true,
                language: {
                    url: 'js/i18n/French.json'
                },
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Tous"]],
                dom: 'rtip', // Supprimer 'B' et 'f' pour ne pas afficher les boutons et la barre de recherche DataTables
                buttons: [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5],
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        },
                        title: 'Liste des Salles'
                    },
                    {
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5],
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        },
                        title: 'Liste des Salles'
                    }
                ]
            });

            // Gestion des messages d'alerte
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 5000);

            // Fonction de recherche personnalisée (définie globalement)
            window.rechercherSalles = function() {
                if (!table) return; // Vérifier si la table existe
                
                var nom = $('#searchNom').val().toLowerCase();
                var type = $('#searchType').val().toLowerCase();

                // Filtrage personnalisé
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    var rowNom = data[1].toLowerCase();
                    var rowType = data[4].toLowerCase();

                    var matchNom = nom === '' || rowNom.includes(nom);
                    var matchType = type === '' || rowType.includes(type);

                    return matchNom && matchType;
                });

                table.draw();

                // Suppression du filtre personnalisé après utilisation
                $.fn.dataTable.ext.search.pop();
            };

            // Appliquer la recherche automatiquement lors du changement des filtres
            $('.form-control').on('change keyup', function() {
                rechercherSalles();
            });
        });

        let currentSalleId = null;

        function voirSalle(id) {
            currentSalleId = id;
            $.ajax({
                url: 'get_salle.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        showAlert('danger', 'Erreur : ' + data.error);
                        return;
                    }
                    const salle = data.data;
                    $('#voir-code').text('SAL' + String(salle.idSL).padStart(3, '0'));
                    $('#voir-nom').text(salle.nomSL || '');
                    $('#voir-batiment').text(salle.batimentSL || '');
                    $('#voir-capacite').text(salle.capaciteSL || '');
                    $('#voir-type').text(salle.typeSL || '');
                    $('#voir-campus').text(salle.nomCampus || '');
                    $('#voirSalleModal').modal('show');
                },
                error: function() {
                    showAlert('danger', 'Erreur lors de la récupération des données');
                }
            });
        }

        function modifierSalle(id) {
            currentSalleId = id;
            $.ajax({
                url: 'get_salle.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        showAlert('danger', 'Erreur : ' + data.error);
                        return;
                    }
                    const salle = data.data;
                    // Remplir les champs du formulaire
                    $('#modifier-id').val(salle.idSL);
                    $('#modifier-code').val('SAL' + String(salle.idSL).padStart(3, '0'));
                    $('#modifier-nom').val(salle.nomSL || '');
                    $('#modifier-batiment').val(salle.batimentSL || '');
                    $('#modifier-capacite').val(salle.capaciteSL || '');
                    $('#modifier-type').val(salle.typeSL || '');
                    // Mise à jour du select de campus
                    if (salle.idCP) {
                        $('#modifier-campus').val(salle.idCP).trigger('change');
                    } else {
                        $('#modifier-campus').val('').trigger('change');
                    }
                    $('#modifierSalleModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', status, error);
                    showAlert('danger', 'Erreur lors de la récupération des données');
                }
            });
        }

        function confirmerSuppression(id) {
            currentSalleId = Number(id); // Force en nombre
            $.ajax({
                url: 'get_salle.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        showAlert('danger', 'Erreur : ' + data.error);
                        return;
                    }
                    const salle = data.data;
                    $('#supprimer-id').val(salle.idSL);
                    $('#supprimer-code').text('SAL' + String(salle.idSL).padStart(3, '0'));
                    $('#supprimer-nom').text(salle.nomSL || '');
                    $('#supprimer-batiment').text(salle.batimentSL || '');
                    $('#supprimer-capacite').text(salle.capaciteSL || '');
                    $('#supprimer-type').text(salle.typeSL || '');
                    $('#supprimer-campus').text(salle.nomCampus || '');
                    $('#confirmationSuppressionModal').modal('show');
                },
                error: function() {
                    showAlert('danger', 'Erreur lors de la récupération des données');
                }
            });
        }

        function sauvegarderModifications() {
            const form = document.getElementById('modifierSalleForm');
            if (form.checkValidity()) {
                const formData = new FormData();
                formData.append('id', currentSalleId);
                formData.append('nom', $('#modifier-nom').val());
                formData.append('batiment', $('#modifier-batiment').val());
                formData.append('capacite', $('#modifier-capacite').val());
                formData.append('type', $('#modifier-type').val());
                formData.append('idCP', $('#modifier-campus').val());
                
                $.ajax({
                    url: 'update_salle.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        try {
                            const data = (typeof response === 'string') ? JSON.parse(response) : response;
                            if (data.success) {
                                $('#modifierSalleModal').modal('hide');
                                showAlert('success', 'Salle modifiée avec succès !');
                                // Mettre à jour la ligne du tableau sans recharger
                                const row = $("#dataTable tbody tr").filter(function() {
                                    return $(this).find('td').eq(0).text() === $('#modifier-code').val();
                                });
                                if(row.length) {
                                    row.find('td').eq(1).text($('#modifier-nom').val());
                                    row.find('td').eq(2).text($('#modifier-batiment').val());
                                    row.find('td').eq(3).text($('#modifier-capacite').val());
                                    row.find('td').eq(4).text($('#modifier-type').val());
                                    row.find('td').eq(5).text($('#modifier-campus option:selected').text());
                                }
                            } else {
                                showAlert('danger', 'Erreur lors de la modification : ' + data.message);
                            }
                        } catch (e) {
                            showAlert('danger', 'Erreur lors du traitement de la réponse');
                        }
                    },
                    error: function() {
                        showAlert('danger', 'Erreur lors de l\'envoi des données');
                    }
                });
            } else {
                form.classList.add('was-validated');
            }
        }

        function supprimerSalle() {
            console.log('Suppression salle id:', currentSalleId, typeof currentSalleId); // Pour debug
            if (!currentSalleId || isNaN(currentSalleId)) {
                showAlert('danger', 'Erreur : ID de salle non défini');
                return;
            }
            $.ajax({
                url: 'delete_salle.php',
                type: 'POST',
                data: JSON.stringify({ id: currentSalleId }),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#confirmationSuppressionModal').modal('hide');
                        showAlert('success', 'Salle supprimée avec succès !');
                        $("#dataTable tbody tr").filter(function() {
                            return $(this).find('td').eq(0).text() === $('#supprimer-code').text();
                        }).remove();
                    } else {
                        showAlert('danger', 'Erreur lors de la suppression : ' + response.message);
                    }
                },
                error: function() {
                    showAlert('danger', 'Erreur lors de la suppression');
                }
            });
        }

        // Fonction pour afficher les alertes Bootstrap
        function showAlert(type, message) {
            var alertHtml = '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
                message +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span>' +
                '</button>' +
                '</div>';
            $('.container-fluid').prepend(alertHtml);
            setTimeout(function() {
                $('.alert').fadeOut('slow', function() { $(this).remove(); });
            }, 3000);
        }

        // Remplissage du tableau des disponibilités de la salle
        function voirDisponibilites(id) {
            currentSalleId = id;
            $.ajax({
                url: 'get_disponibilites.php',
                type: 'GET',
                data: { id_salle: id, type: 'disponibilite_salle' }, // Correction ici
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        showAlert('danger', 'Erreur : ' + data.error);
                        return;
                    }
                    $('#disponibilites-nom-salle').text(data.salle ? data.salle.nomSL : '');
                    $('#disponibilites-campus-salle').text(data.salle ? data.salle.nomCampus : '');
                    $('#disponibilitesTableBody').empty();
                    if (data.disponibilites && data.disponibilites.length > 0) {
                        data.disponibilites.forEach(function(d) {
                            const statut = d.statutDSPSLT || '';
                            let badgeClass = 'badge-secondary';
                            let statutLabel = 'Non défini';
                            let crayonBtn = '';
                            if (statut) {
                                if (statut === 'disponible') { badgeClass = 'badge-success'; }
                                else if (statut === 'indisponible') { badgeClass = 'badge-danger'; }
                                else if (statut === 'réservé') { badgeClass = 'badge-warning'; }
                                else if (statut === 'maintenance') { badgeClass = 'badge-info'; }
                                statutLabel = (statut ? statut : "-").charAt(0).toUpperCase() + (statut ? statut : "-").slice(1);
                                crayonBtn = `<button class="btn btn-link btn-sm p-0" onclick="ouvrirEditStatut(${d.idDSPSLT}, '${statut}', this)"><i class="fas fa-pen"></i></button>`;
                            }
                            const statutCell = `
                                <span class="badge ${badgeClass}">${statutLabel}</span>
                                ${crayonBtn}
                            `;
                            const row = `
                                <tr class="${badgeClass}">
                                    <td>${d.filiere || ''}</td>
                                    <td>${d.jourDSPSLT || ''}</td>
                                    <td>${d.dateDSPSLT || ''}</td>
                                    <td>${d.heureDebutDSPSLT || ''}</td>
                                    <td>${d.heureFinDSPSLT || ''}</td>
                                    <td>${statutCell}</td>
                                    <td>
                                        <button class="btn btn-danger btn-sm" onclick="supprimerDisponibilite(${d.idDSPSLT})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                            $('#disponibilitesTableBody').append(row);
                        });
                    } else {
                        $('#disponibilitesTableBody').append(`
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Aucune disponibilité enregistrée pour cette salle
                                </td>
                            </tr>
                        `);
                    }
                    $('#disponibilitesSalleModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', status, error);
                    showAlert('danger', 'Erreur lors de la récupération des disponibilités');
                }
            });
        }

        // Fonction pour exporter les salles
        function exporterSalles(format) {
            var table = $('#dataTable').DataTable();
            if (format === 'excel') {
                table.button('.buttons-excel').trigger();
            } else if (format === 'pdf') {
                table.button('.buttons-pdf').trigger();
            }
        }

        // Remplissage du tableau des disponibilités de toutes les salles
        function voirToutesDisponibilites() {
            $('#toutesDisponibilitesModal').modal('show');
            $('#toutesDisponibilitesTableBody').html('<tr><td colspan="9" class="text-center"><i class="fas fa-spinner fa-spin"></i> Chargement en cours...</td></tr>');
            $.ajax({
                url: 'get_all_disponibilites.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        $('#toutesDisponibilitesTableBody').html('<tr><td colspan="9" class="text-center text-danger">Erreur: ' + data.error + '</td></tr>');
                        return;
                    }
                    $('#toutesDisponibilitesTableBody').empty();
                    if (data.disponibilites && data.disponibilites.length > 0) {
                        data.disponibilites.forEach(function(d) {
                            const statut = d.statutDSPSLT || '';
                            let badgeClass = 'badge-secondary';
                            let statutLabel = 'Non défini';
                            let crayonBtn = '';
                            if (statut) {
                                if (statut === 'disponible') { badgeClass = 'badge-success'; }
                                else if (statut === 'indisponible') { badgeClass = 'badge-danger'; }
                                else if (statut === 'réservé') { badgeClass = 'badge-warning'; }
                                else if (statut === 'maintenance') { badgeClass = 'badge-info'; }
                                statutLabel = (statut ? statut : "-").charAt(0).toUpperCase() + (statut ? statut : "-").slice(1);
                                crayonBtn = `<button class="btn btn-link btn-sm p-0" onclick="ouvrirEditStatut(${d.idDSPSLT}, '${statut}', this)"><i class="fas fa-pen"></i></button>`;
                            }
                            const statutCell = `
                                <span class="badge ${badgeClass}">${statutLabel}</span>
                                ${crayonBtn}
                            `;
                            const row = `
                                <tr class="${badgeClass}">
                                    <td>${d.nomSL || ''}</td>
                                    <td>${d.nomCampus || ''}</td>
                                    <td>${d.filiere || ''}</td>
                                    <td>${d.jourDSPSLT || ''}</td>
                                    <td>${d.dateDSPSLT || ''}</td>
                                    <td>${d.heureDebutDSPSLT || ''}</td>
                                    <td>${d.heureFinDSPSLT || ''}</td>
                                    <td>${statutCell}</td>
                                    <td>
                                        <button class="btn btn-danger btn-sm" onclick="supprimerDisponibilite(${d.idDSPSLT})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            `;
                            $('#toutesDisponibilitesTableBody').append(row);
                        });
                    } else {
                        $('#toutesDisponibilitesTableBody').append(`
                            <tr>
                                <td colspan="9" class="text-center text-muted">
                                    Aucune disponibilité enregistrée
                                </td>
                            </tr>
                        `);
                    }
                },
                error: function(xhr, status, error) {
                    $('#toutesDisponibilitesTableBody').html('<tr><td colspan="9" class="text-center text-danger">Erreur lors du chargement des données</td></tr>');
                    console.error('Erreur AJAX:', status, error);
                }
            });
        }

        function normalizeStatut(str) {
            return (str || '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '') // retire les accents
                .replace(/\s+/g, ''); // retire les espaces
        }
        function padTime(str) {
            // Ajoute un zéro devant si besoin (ex: 8:00 => 08:00)
            str = (str || '').trim();
            if (/^\d:\d{2}$/.test(str)) return '0' + str;
            if (/^\d{2}:\d{2}$/.test(str)) return str;
            return str;
        }
        function normalizeCreneau(debut, fin) {
            return padTime(debut) + '-' + padTime(fin);
        }
        function filterDisponibilites() {
            const jour = $('#filterJourSalleModal').val();
            const creneau = $('#filterCreneauSalleModal').val();
            const statut = $('#filterStatutSalleModal').val();
            $('#disponibilitesTableBody tr').each(function() {
                const row = $(this);
                const rowJour = row.find('td:nth-child(1)').text().toLowerCase().trim();
                let rowHeureDebut = row.find('td:nth-child(3)').text().trim().slice(0,5);
                let rowHeureFin = row.find('td:nth-child(4)').text().trim().slice(0,5);
                const rowStatut = normalizeStatut(row.find('td:nth-child(5) span').text());
                let creneauMatch = true;
                if (creneau) {
                    const rowCreneau = normalizeCreneau(rowHeureDebut, rowHeureFin);
                    creneauMatch = (rowCreneau === creneau);
                }
                const jourMatch = !jour || rowJour === jour.toLowerCase();
                let statutMatch = true;
                if (statut) {
                    statutMatch = rowStatut === normalizeStatut(statut);
                }
                if (jourMatch && creneauMatch && statutMatch) {
                    row.show();
                } else {
                    row.hide();
                }
            });
        }

        function ouvrirEditStatut(id, statutActuel, btn) {
            const select = document.createElement('select');
            select.className = 'form-control form-control-sm d-inline w-auto';
            ['disponible', 'indisponible', 'réservé', 'maintenance'].forEach(function(val) {
                const opt = document.createElement('option');
                opt.value = val;
                opt.text = (val ? val : "-").charAt(0).toUpperCase() + (val ? val : "-").slice(1);
                if (val === statutActuel) opt.selected = true;
                select.appendChild(opt);
            });
            select.onchange = function() {
                changerStatutDisponibilite(id, this.value, select);
            };
            btn.parentNode.replaceChild(select, btn);
        }

        function changerStatutDisponibilite(id, nouveauStatut, selectElem) {
            $.ajax({
                url: 'update_disponibilite.php',
                type: 'POST',
                data: JSON.stringify({ idDSPSLT: id, nouveauStatut: nouveauStatut }),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const badge = document.createElement('span');
                        let badgeClass = 'badge ';
                        if (nouveauStatut === 'disponible') badgeClass += 'badge-success';
                        else if (nouveauStatut === 'indisponible') badgeClass += 'badge-danger';
                        else if (nouveauStatut === 'réservé') badgeClass += 'badge-warning';
                        else badgeClass += 'badge-info';
                        badge.className = badgeClass;
                        badge.innerText = (nouveauStatut ? nouveauStatut : "-").charAt(0).toUpperCase() + (nouveauStatut ? nouveauStatut : "-").slice(1);
                        const btn = document.createElement('button');
                        btn.className = 'btn btn-link btn-sm p-0';
                        btn.innerHTML = '<i class="fas fa-pen"></i>';
                        btn.onclick = function() { ouvrirEditStatut(id, nouveauStatut, btn); };
                        const td = selectElem.parentNode;
                        td.innerHTML = '';
                        td.appendChild(badge);
                        td.appendChild(btn);
                        showAlert('success', 'Statut mis à jour !');
                    } else {
                        showAlert('danger', 'Erreur lors de la mise à jour du statut : ' + response.message);
                    }
                },
                error: function() {
                    showAlert('danger', 'Erreur lors de la mise à jour du statut');
                }
            });
        }

        function supprimerDisponibilite(id) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cette disponibilité ?')) {
                return;
            }
            $.ajax({
                url: 'delete_disponibilite.php',
                type: 'POST',
                data: JSON.stringify({ idDSPSLT: id }),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showAlert('success', 'Disponibilité supprimée avec succès !');
                        // Supprimer la ligne dans toutes les tables concernées
                        // 1. Modale toutes les disponibilités
                        $('#toutesDisponibilitesTableBody tr').filter(function() {
                            // L'id est dans le bouton de la colonne Actions
                            return $(this).find('button.btn-danger').attr('onclick') && $(this).find('button.btn-danger').attr('onclick').includes('supprimerDisponibilite(' + id + ')');
                        }).remove();
                        if ($('#toutesDisponibilitesTableBody tr').length === 0) {
                            $('#toutesDisponibilitesTableBody').append('<tr><td colspan="9" class="text-center text-muted">Aucune disponibilité enregistrée</td></tr>');
                        }
                        // 2. Modale disponibilités d'une salle
                        $('#disponibilitesTableBody tr').filter(function() {
                            return $(this).find('button.btn-danger').attr('onclick') && $(this).find('button.btn-danger').attr('onclick').includes('supprimerDisponibilite(' + id + ')');
                        }).remove();
                        if ($('#disponibilitesTableBody tr').length === 0) {
                            $('#disponibilitesTableBody').append('<tr><td colspan="7" class="text-center text-muted">Aucune disponibilité enregistrée pour cette salle</td></tr>');
                        }
                    } else {
                        showAlert('danger', 'Erreur lors de la suppression de la disponibilité : ' + response.message);
                    }
                },
                error: function() {
                    showAlert('danger', 'Erreur lors de la suppression de la disponibilité');
                }
            });
        }

        // --- AJOUT : Filtre JS pour la modale Disponibilités de la Salle ---
        function filterDisponibilitesSalleModal() {
            const jour = $('#filterJourSalleModal').val();
            const creneau = $('#filterCreneauSalleModal').val();
            const statut = $('#filterStatutSalleModal').val();
            $('#disponibilitesTableBody tr').each(function() {
                const row = $(this);
                const rowJour = row.find('td').eq(1).text().toLowerCase().trim();
                let rowHeureDebut = row.find('td').eq(3).text().trim().slice(0,5);
                let rowHeureFin = row.find('td').eq(4).text().trim().slice(0,5);
                const rowStatut = normalizeStatut(row.find('td').eq(5).find('span').text());
                let creneauMatch = true;
                if (creneau) {
                    const rowCreneau = normalizeCreneau(rowHeureDebut, rowHeureFin);
                    creneauMatch = (rowCreneau === creneau);
                }
                const jourMatch = !jour || rowJour === jour.toLowerCase();
                let statutMatch = true;
                if (statut) {
                    statutMatch = rowStatut === normalizeStatut(statut);
                }
                if (jourMatch && creneauMatch && statutMatch) {
                    row.show();
                } else {
                    row.hide();
                }
            });
        }

        function filterToutesDisponibilites() {
            const jour = $('#filterJour').val();
            const creneau = $('#filterCreneau').val();
            const statut = $('#filterStatut').val();
            $('#toutesDisponibilitesTableBody tr').each(function() {
                const row = $(this);
                const rowJour = row.find('td').eq(3).text().toLowerCase().trim();
                let rowHeureDebut = row.find('td').eq(5).text().trim().slice(0,5);
                let rowHeureFin = row.find('td').eq(6).text().trim().slice(0,5);
                const rowStatut = normalizeStatut(row.find('td').eq(7).find('span').text());
                let creneauMatch = true;
                if (creneau) {
                    const rowCreneau = normalizeCreneau(rowHeureDebut, rowHeureFin);
                    creneauMatch = (rowCreneau === creneau);
                }
                const jourMatch = !jour || rowJour === jour.toLowerCase();
                let statutMatch = true;
                if (statut) {
                    statutMatch = rowStatut === normalizeStatut(statut);
                }
                if (jourMatch && creneauMatch && statutMatch) {
                    row.show();
                } else {
                    row.hide();
                }
            });
        }
    </script>
    <!-- Correction focus modal Bootstrap pour accessibilité (évite le warning aria-hidden) -->
    <script>
    $(document).on('hidden.bs.modal', '.modal', function () {
        if ($(document.activeElement).closest('.modal').length) {
            $('body').focus();
        }
    });
    </script>
</body>
</html> 