<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
require_once 'CONNECTIONBD.php';

// Récupérer tous les étudiants avec leurs promotions
$query = "SELECT e.*, p.fillierePM, p.niveauPM, p.groupePM 
          FROM etudiant e 
          LEFT JOIN promotion p ON e.idPM = p.idPM 
          ORDER BY e.nomETU, e.prenomETU";
$stmt = $pdo->prepare($query);
$stmt->execute();
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traitement de la suppression
if (isset($_GET['action']) && $_GET['action'] == 'supprimer' && isset($_GET['id'])) {
    try {
        $query = "DELETE FROM etudiant WHERE idETU = :id";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['id' => $_GET['id']]);
        header("Location: Listesetudiants2.php?success=1");
        exit();
    } catch (PDOException $e) {
        $error = "Erreur lors de la suppression : " . $e->getMessage();
    }
}

// Récupérer le message de succès s'il existe
$success = isset($_GET['success']) ? $_GET['success'] : null;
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
    <title>Nouvelle Liste Etudiants</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/listesetudiants-custom.css" rel="stylesheet">
    <link href="css/bootstrap5-compat.css" rel="stylesheet">
    <link href="css/modal-fix.css" rel="stylesheet">
    <link href="css/performance-optimizations.css" rel="stylesheet">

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
<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="font-size:1.2em; box-shadow:0 4px 16px rgba(40,167,69,0.15);">
        <i class="fas fa-check-circle"></i>
        <strong>Succès !</strong> L'étudiant a été ajouté avec brio à la liste.
        <button type="button" class="close" data-dismiss="alert" aria-label="Fermer">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid"> 
            <h3 class="h3 mb-2 font-weight-bold text-primary">Liste Etudiants</h3>
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <a href="formulaire_etudiant.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
                        <button class="btn btn-success btn-sm ml-2" onclick="document.getElementById('importModal').style.display='block';"><i class="fas fa-file-import"></i> Importer</button>
                        <div class="dropdown d-inline-block ml-2">
                            <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-file-export"></i> Exporter
                            </button>
                            <div class="dropdown-menu" aria-labelledby="exportDropdown">
                                <a class="dropdown-item" href="#" onclick="exporterEtudiants('excel')">
                                    <i class="fas fa-file-excel text-success"></i> Excel
                                </a>
                                <a class="dropdown-item" href="#" onclick="exporterEtudiants('pdf')">
                                    <i class="fas fa-file-pdf text-danger"></i> PDF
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
                                    <input type="text" class="form-control" id="searchNom" list="nomList" placeholder="Sélectionner ou saisir un nom">
                                    <datalist id="nomList">
                                        <option value="Konan">
                                        <option value="Kouame">
                                        <option value="Koffi">
                                    </datalist>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="searchPromotion" class="small">Promotion</label>
                                    <input type="text" class="form-control" id="searchPromotion" list="promotionList" placeholder="Sélectionner ou saisir une promotion">
                                    <datalist id="promotionList">
                                        <option value="L1">
                                        <option value="L2">
                                        <option value="L3">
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
                                <tr><th>Matricule</th><th>Nom</th><th>Prénom</th><th>Niveau</th><th>Filière</th><th>Groupe</th><th>Adresse</th><th>Contact</th><th>Email</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($etudiants as $etudiant): ?>
                                <tr data-idetu="<?php echo $etudiant['idETU']; ?>">
                                    <td><?php echo htmlspecialchars($etudiant['matriculeETU'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($etudiant['nomETU'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($etudiant['prenomETU'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($etudiant['niveauPM'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($etudiant['fillierePM'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($etudiant['groupePM'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($etudiant['adresseETU'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($etudiant['telETU'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($etudiant['emailETU'] ?? ''); ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn btn-info btn-sm" onclick="voirEtudiant(<?php echo $etudiant['idETU']; ?>)" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-warning btn-sm" onclick="modifierEtudiant(<?php echo $etudiant['idETU']; ?>)" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="confirmerSuppression(<?php echo $etudiant['idETU']; ?>)" title="Supprimer">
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

            <!-- Modal Voir Etudiant -->
            <div class="modal fade" id="voirEtudiantModal" tabindex="-1" role="dialog" aria-labelledby="voirEtudiantModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="voirEtudiantModalLabel">Détails de l'Étudiant</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Matricule</label>
                                        <p id="voir-matricule" class="border-bottom pb-2"></p>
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
                                        <label class="font-weight-bold">Prénom</label>
                                        <p id="voir-prenom" class="border-bottom pb-2"></p>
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
                                        <label class="font-weight-bold">Filière</label>
                                        <p id="voir-filiere" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Groupe</label>
                                        <p id="voir-groupe" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Adresse</label>
                                        <p id="voir-adresse" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Contact</label>
                                        <p id="voir-contact" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Email</label>
                                        <p id="voir-email" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Fermer</button>
                            <button type="button" class="btn btn-warning btn-sm" onclick="modifierEtudiant(currentEtudiantId)">Modifier</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Modifier Etudiant -->
            <div class="modal fade" id="modifierEtudiantModal" tabindex="-1" role="dialog" aria-labelledby="modifierEtudiantModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title" id="modifierEtudiantModalLabel">Modifier l'Étudiant</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="modifierEtudiantForm" class="needs-validation" novalidate>
                                <input type="hidden" id="modifier-id" name="id">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-matricule">Matricule *</label>
                                            <input type="text" class="form-control form-control-sm" id="modifier-matricule" name="matricule" required>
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
                                            <label for="modifier-prenom">Prénom *</label>
                                            <input type="text" class="form-control form-control-sm" id="modifier-prenom" name="prenom" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-niveau">Niveau *</label>
                                            <select class="form-control form-control-sm" id="modifier-niveau" name="niveau" required>
                                                <option value="">Sélectionner un niveau</option>
                                                <?php
                                                $query = "SELECT DISTINCT niveauPM FROM promotion ORDER BY niveauPM";
                                                $stmt = $pdo->prepare($query);
                                                $stmt->execute();
                                                $niveaux = $stmt->fetchAll(PDO::FETCH_COLUMN);
                                                foreach ($niveaux as $niveau) {
                                                    echo "<option value='" . htmlspecialchars($niveau) . "'>" . htmlspecialchars($niveau) . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-filiere">Filière *</label>
                                            <select class="form-control form-control-sm" id="modifier-filiere" name="filiere" required>
                                                <option value="">Sélectionner une filière</option>
                                                <?php
                                                $query = "SELECT DISTINCT fillierePM FROM promotion ORDER BY fillierePM";
                                                $stmt = $pdo->prepare($query);
                                                $stmt->execute();
                                                $filieres = $stmt->fetchAll(PDO::FETCH_COLUMN);
                                                foreach ($filieres as $filiere) {
                                                    echo "<option value='" . htmlspecialchars($filiere) . "'>" . htmlspecialchars($filiere) . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-groupe">Groupe *</label>
                                            <select class="form-control form-control-sm" id="modifier-groupe" name="groupe" required>
                                                <option value="">Sélectionner un groupe</option>
                                                <?php
                                                $query = "SELECT DISTINCT groupePM FROM promotion ORDER BY groupePM";
                                                $stmt = $pdo->prepare($query);
                                                $stmt->execute();
                                                $groupes = $stmt->fetchAll(PDO::FETCH_COLUMN);
                                                foreach ($groupes as $groupe) {
                                                    echo "<option value='" . htmlspecialchars($groupe) . "'>" . htmlspecialchars($groupe) . "</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-adresse">Adresse *</label>
                                            <input type="text" class="form-control form-control-sm" id="modifier-adresse" name="adresse" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-contact">Contact *</label>
                                            <input type="tel" class="form-control form-control-sm" id="modifier-contact" name="contact" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="modifier-email">Email *</label>
                                            <input type="email" class="form-control form-control-sm" id="modifier-email" name="email" required>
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
                                    <label class="font-weight-bold mb-0">Nom:</label>
                                    <p id="supprimer-nom" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Promotion:</label>
                                    <p id="supprimer-promotion" class="mb-1"></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="supprimerEtudiant()">Supprimer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Import -->
            <div id="importModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.3);z-index:9999;align-items:center;justify-content:center;">
                <div style="background:#fff;padding:32px 24px;border-radius:12px;max-width:400px;margin:100px auto;position:relative;box-shadow:0 8px 32px rgba(30,41,59,0.15);">
                    <h5 class="mb-3">Importer un fichier d'étudiants</h5>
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
    <script src="js/modal-performance.js"></script>
    <script src="js/demo/datatables-demo.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script>
        let table; // Variable globale pour la table DataTable
        let currentEtudiantId = null;

        // Fonction de recherche (définie globalement)
        window.rechercherEtudiants = function() {
            if (!table) return; // Vérifier si la table existe
            
            var nom = $('#searchNom').val().toLowerCase();
            var promotion = $('#searchPromotion').val().toLowerCase();

            // Filtrage personnalisé
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                var rowNom = data[1].toLowerCase();
                var rowPromotion = data[3].toLowerCase();

                var matchNom = nom === '' || rowNom.includes(nom);
                var matchPromotion = promotion === '' || rowPromotion.includes(promotion);

                return matchNom && matchPromotion;
            });

            table.draw();

            // Suppression du filtre personnalisé après utilisation
            $.fn.dataTable.ext.search.pop();
        };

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
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        },
                        title: 'Liste des Étudiants'
                    },
                    {
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8],
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        },
                        title: 'Liste des Étudiants'
                    }
                ]
            });

            // Appliquer la recherche automatiquement lors du changement des filtres
            $('.form-control').on('change keyup', function() {
                rechercherEtudiants();
            });
        });

        function voirEtudiant(id) {
            currentEtudiantId = id;
            console.log('Récupération des données pour l\'étudiant ID:', id);
            
            $.ajax({
                url: 'get_etudiant.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    console.log('Réponse reçue:', response);
                    
                    if (response.error) {
                        showAlert('danger', response.error);
                        return;
                    }

                    const displayValue = (value) => value || 'N/A';

                    $('#voir-matricule').text(displayValue(response.matriculeETU));
                    $('#voir-nom').text(displayValue(response.nomETU));
                    $('#voir-prenom').text(displayValue(response.prenomETU));
                    $('#voir-niveau').text(displayValue(response.niveauPM));
                    $('#voir-filiere').text(displayValue(response.fillierePM));
                    $('#voir-groupe').text(displayValue(response.groupePM));
                    $('#voir-adresse').text(displayValue(response.adresseETU));
                    $('#voir-contact').text(displayValue(response.telETU));
                    $('#voir-email').text(displayValue(response.emailETU));
                    
                    $('#voirEtudiantModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', {
                        status: status,
                        error: error,
                        response: xhr.responseText
                    });
                    showAlert('danger', 'Erreur lors de la récupération des données de l\'étudiant');
                }
            });
        }

        function modifierEtudiant(id) {
            currentEtudiantId = id;
            
            $.ajax({
                url: 'get_etudiant.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.error) {
                        showAlert('danger', response.error);
                        return;
                    }

                    // Remplir le formulaire avec les données de l'étudiant
                    $('#modifier-id').val(response.idETU);
                    $('#modifier-matricule').val(response.matriculeETU);
                    $('#modifier-nom').val(response.nomETU);
                    $('#modifier-prenom').val(response.prenomETU);
                    
                    // Sélectionner les valeurs dans les select
                    if (response.niveauPM) {
                        $('#modifier-niveau').val(response.niveauPM);
                    }
                    
                    if (response.fillierePM) {
                        $('#modifier-filiere').val(response.fillierePM);
                    }
                    
                    if (response.groupePM) {
                        $('#modifier-groupe').val(response.groupePM);
                    }
                    
                    $('#modifier-adresse').val(response.adresseETU);
                    $('#modifier-contact').val(response.telETU);
                    $('#modifier-email').val(response.emailETU);
                    
                    // Afficher le modal
                    $('#modifierEtudiantModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    showAlert('danger', 'Erreur lors de la récupération des données de l\'étudiant');
                }
            });
        }

        function confirmerSuppression(id) {
            currentEtudiantId = id;
            // Récupérer les informations de l'étudiant
            $.ajax({
                url: 'get_etudiant.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.error) {
                        showAlert('danger', response.error);
                        return;
                    }

                    // Afficher les informations dans le modal
                    $('#supprimer-id').text(response.idETU);
                    $('#supprimer-nom').text(response.nomETU + ' ' + response.prenomETU);
                    $('#supprimer-promotion').text(response.niveauPM + ' ' + response.fillierePM + ' Groupe ' + response.groupePM);
                    
                    // Afficher le modal
                    $('#confirmationSuppressionModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    showAlert('danger', 'Erreur lors de la récupération des données de l\'étudiant');
                }
            });
        }

        function supprimerEtudiant() {
            if (!currentEtudiantId) return;

            $.ajax({
                url: 'supprimer_etudiant.php',
                type: 'POST',
                data: JSON.stringify({ id: currentEtudiantId }),
                contentType: 'application/json',
                success: function(response) {
                    if (response.success) {
                        showAlert('success', response.message);
                        // Retirer la ligne du tableau sans recharger (par idETU)
                        $("#dataTable tbody tr[data-idetu='" + currentEtudiantId + "']").remove();
                    } else {
                        showAlert('danger', response.error || 'Erreur lors de la suppression');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    showAlert('danger', 'Erreur lors de la suppression de l\'étudiant');
                }
            });

            $('#confirmationSuppressionModal').modal('hide');
        }

        function sauvegarderModifications() {
            const form = document.getElementById('modifierEtudiantForm');
            if (form.checkValidity()) {
                const formData = {
                    idETU: $('#modifier-id').val(),
                    matriculeETU: $('#modifier-matricule').val().trim(),
                    nomETU: $('#modifier-nom').val().trim(),
                    prenomETU: $('#modifier-prenom').val().trim(),
                    niveauPM: $('#modifier-niveau').val(),
                    fillierePM: $('#modifier-filiere').val(),
                    groupePM: $('#modifier-groupe').val(),
                    adresseETU: $('#modifier-adresse').val().trim(),
                    telETU: $('#modifier-contact').val().trim(),
                    emailETU: $('#modifier-email').val().trim()
                };

                // Validation côté client
                if (!formData.nomETU || !formData.prenomETU || !formData.matriculeETU) {
                    showAlert('danger', 'Veuillez remplir tous les champs obligatoires');
                    return;
                }

                $.ajax({
                    url: 'modifier_etudiant.php',
                    type: 'POST',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            showAlert('success', response.message);
                            $('#modifierEtudiantModal').modal('hide');
                            // Mettre à jour la ligne du tableau sans recharger (par idETU)
                            const row = $("#dataTable tbody tr[data-idetu='" + formData.idETU + "']");
                            if(row.length) {
                                row.find('td').eq(0).text(formData.matriculeETU);
                                row.find('td').eq(1).text(formData.nomETU);
                                row.find('td').eq(2).text(formData.prenomETU);
                                row.find('td').eq(3).text(formData.niveauPM);
                                row.find('td').eq(4).text(formData.fillierePM);
                                row.find('td').eq(5).text(formData.groupePM);
                                row.find('td').eq(6).text(formData.adresseETU);
                                row.find('td').eq(7).text(formData.telETU);
                                row.find('td').eq(8).text(formData.emailETU);
                            }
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

        // Fonction pour afficher les alertes Bootstrap
        function showAlert(type, message) {
            var icon = '';
            var style = '';
            if(type === 'success') {
                icon = '<i class="fas fa-check-circle"></i> ';
                style = 'font-size:1.2em; box-shadow:0 4px 16px rgba(40,167,69,0.15);';
            } else if(type === 'danger') {
                icon = '<i class="fas fa-exclamation-triangle"></i> ';
                style = 'font-size:1.1em; box-shadow:0 4px 16px rgba(220,53,69,0.15);';
            }
            var alertHtml = '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert" style="' + style + '">' +
                icon + message +
                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                '<span aria-hidden="true">&times;</span>' +
                '</button>' +
                '</div>';
            $('.container-fluid').prepend(alertHtml);
            window.scrollTo({top: 0, behavior: 'smooth'});
            setTimeout(function() {
                $('.alert').fadeOut('slow', function() { $(this).remove(); });
            }, 3000);
        }

        // Fonction pour exporter les étudiants
        function exporterEtudiants(format) {
            var table = $('#dataTable').DataTable();
            if (format === 'excel') {
                table.button('.buttons-excel').trigger();
            } else if (format === 'pdf') {
                table.button('.buttons-pdf').trigger();
            }
        }
    </script>
</body>
</html> 