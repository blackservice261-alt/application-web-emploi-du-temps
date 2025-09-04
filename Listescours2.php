<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
require_once 'CONNECTIONBD.php';

// Récupérer tous les cours
try {
    $query = "SELECT * FROM cours ORDER BY nomCR";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $cours = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $cours = [];
    $error = "Erreur lors de la récupération des cours : " . $e->getMessage();
}

// Traitement de la suppression
if (isset($_GET['action']) && $_GET['action'] == 'supprimer' && isset($_GET['id'])) {
    try {
        $query = "DELETE FROM cours WHERE idCR = :id";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['id' => $_GET['id']]);
        header("Location: Listescours2.php?success=1");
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
    <title>Liste des Cours</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/listesetudiants-custom.css" rel="stylesheet">
    <link href="css/bootstrap5-compat.css" rel="stylesheet">
    <link href="css/modal-fix.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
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
            <h3 class="h3 mb-2 font-weight-bold text-primary">Liste des Cours</h3>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> Le cours a été ajouté avec succès.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <a href="formulaire_cours.php" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Ajouter
                        </a>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-file-export"></i> Exporter
                        </button>
                        <div class="dropdown-menu" aria-labelledby="exportDropdown">
                            <a class="dropdown-item" href="#" onclick="exporterCours('pdf')">
                                <i class="fas fa-file-pdf text-danger"></i> PDF
                            </a>
                            <a class="dropdown-item" href="#" onclick="exporterCours('excel')">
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
                                    <label for="searchNom" class="small">Nom du cours</label>
                                    <input type="text" class="form-control" id="searchNom" placeholder="Rechercher un cours">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="searchType" class="small">Type</label>
                                    <select class="form-control" id="searchType">
                                        <option value="">Tous les types</option>
                                        <option value="CM">CM</option>
                                        <option value="TD">TD</option>
                                        <option value="TP">TP</option>
                                    </select>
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
                                    <th>Nom</th>
                                    <th>Volume horaire</th>
                                    <th>Crédits</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cours as $c): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($c['nomCR']); ?></td>
                                    <td><?php echo htmlspecialchars($c['volumehrCR']); ?></td>
                                    <td><?php echo htmlspecialchars($c['creditsCR']); ?></td>
                                    <td><?php echo htmlspecialchars($c['typeCR']); ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn btn-info btn-sm" onclick="voirCours(<?php echo $c['idCR']; ?>)" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-warning btn-sm" onclick="modifierCours(<?php echo $c['idCR']; ?>)" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="confirmerSuppression(<?php echo $c['idCR']; ?>)" title="Supprimer">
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

            <!-- Modal Voir Cours -->
            <div class="modal fade" id="voirCoursModal" tabindex="-1" role="dialog" aria-labelledby="voirCoursModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="voirCoursModalLabel">Détails du Cours</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Nom</label>
                                        <p id="voir-nom" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Volume horaire</label>
                                        <p id="voir-volume" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Crédits</label>
                                        <p id="voir-credits" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Type</label>
                                        <p id="voir-type" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Fermer</button>
                            <button type="button" class="btn btn-warning btn-sm" onclick="modifierCours(currentCoursId)">Modifier</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Modifier Cours -->
            <div class="modal fade" id="modifierCoursModal" tabindex="-1" role="dialog" aria-labelledby="modifierCoursModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title" id="modifierCoursModalLabel">Modifier le Cours</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="modifierCoursForm" class="needs-validation" novalidate>
                                <input type="hidden" id="modifier-id" name="id">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-nom">Nom *</label>
                                            <input type="text" class="form-control form-control-sm" id="modifier-nom" name="nom" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-volume">Volume horaire *</label>
                                            <input type="number" class="form-control form-control-sm" id="modifier-volume" name="volume" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-credits">Crédits *</label>
                                            <input type="number" class="form-control form-control-sm" id="modifier-credits" name="credits" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-type">Type *</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control form-control-sm" id="modifier-type" name="type" list="modifierTypeList" required>
                                                <datalist id="modifierTypeList">
                                                    <?php
                                                    try {
                                                        $query = "SELECT DISTINCT typeCR FROM cours ORDER BY typeCR";
                                                        $stmt = $pdo->prepare($query);
                                                        $stmt->execute();
                                                        $types = $stmt->fetchAll(PDO::FETCH_COLUMN);
                                                        foreach ($types as $type) {
                                                            echo "<option value='" . htmlspecialchars($type) . "'>";
                                                        }
                                                    } catch (PDOException $e) {
                                                        // En cas d'erreur, on garde les options par défaut
                                                        echo "<option value='CM'>";
                                                        echo "<option value='TD'>";
                                                        echo "<option value='TP'>";
                                                    }
                                                    ?>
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
                                    <label class="font-weight-bold mb-0">Nom:</label>
                                    <p id="supprimer-nom" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Type:</label>
                                    <p id="supprimer-type" class="mb-1"></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="supprimerCours()">Supprimer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Ajouter Cours -->
            <div class="modal fade" id="ajouterCoursModal" tabindex="-1" role="dialog" aria-labelledby="ajouterCoursModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="ajouterCoursModalLabel">Ajouter un Cours</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="formAjouterCours">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="nom">Nom du cours</label>
                                    <input type="text" class="form-control" id="nom" name="nom" required>
                                </div>
                                <div class="form-group">
                                    <label for="volume">Volume horaire</label>
                                    <input type="number" class="form-control" id="volume" name="volume" required>
                                </div>
                                <div class="form-group">
                                    <label for="credits">Crédits</label>
                                    <input type="number" class="form-control" id="credits" name="credits" required>
                                </div>
                                <div class="form-group">
                                    <label for="type">Type</label>
                                    <select class="form-control" id="type" name="type" required>
                                        <option value="">Sélectionnez un type</option>
                                        <option value="CM">CM</option>
                                        <option value="TD">TD</option>
                                        <option value="TP">TP</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Ajouter</button>
                            </div>
                        </form>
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
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#dataTable').DataTable({
                destroy: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.24/i18n/French.json'
                },
                "pageLength": 10,
                "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Tous"]],
                dom: 'rtip', // Supprimer 'B' et 'f' pour ne pas afficher les boutons et la barre de recherche DataTables
                buttons: [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm',
                        exportOptions: {
                            columns: [0, 1, 2, 3],
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        },
                        title: 'Liste des Cours'
                    },
                    {
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm',
                        exportOptions: {
                            columns: [0, 1, 2, 3],
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        },
                        title: 'Liste des Cours'
                    }
                ]
            });

            // Fonction de recherche personnalisée
            $("#searchNom").on("keyup", function() {
                table.column(0).search(this.value).draw();
            });

            $("#searchType").on("change", function() {
                table.column(3).search(this.value).draw();
            });

            // Fonction de recherche personnalisée (définie globalement)
            window.rechercherCours = function() {
                if (!table) return; // Vérifier si la table existe
                
                var nom = $('#searchNom').val().toLowerCase();
                var type = $('#searchType').val().toLowerCase();

                // Filtrage personnalisé
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    var rowNom = data[0].toLowerCase();
                    var rowType = data[3].toLowerCase();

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
                rechercherCours();
            });

            // Supprimer la gestion du formulaire d'ajout
            // $('#formAjouterCours').on('submit', function(e) {
            //     e.preventDefault();
            //     
            //     $.ajax({
            //         url: 'traitement_cours.php',
            //         type: 'POST',
            //         data: $(this).serialize(),
            //         dataType: 'json',
            //         success: function(response) {
            //             if (response.success) {
            //                 alert(response.message);
            //                 $('#ajouterCoursModal').modal('hide');
            //                 location.reload(); // Recharger la page pour voir le nouveau cours
            //             } else {
            //                 alert(response.message);
            //             }
            //         },
            //         error: function() {
            //             alert('Une erreur est survenue lors de l\'ajout du cours');
            //         }
            //     });
            // });

            // // Réinitialiser le formulaire à l'ouverture du modal
            // $('#ajouterCoursModal').on('show.bs.modal', function() {
            //     $('#formAjouterCours')[0].reset();
            // });
        });

        let currentCoursId = null;

        function voirCours(id) {
            currentCoursId = id;
            $.ajax({
                url: 'get_cours.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.error) {
                        showAlert('danger', response.error);
                        return;
                    }

                    $('#voir-nom').text(response.data.nomCR);
                    $('#voir-volume').text(response.data.volumehrCR);
                    $('#voir-credits').text(response.data.creditsCR);
                    $('#voir-type').text(response.data.typeCR);
                    
                    $('#voirCoursModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    showAlert('danger', 'Erreur lors de la récupération des données du cours');
                }
            });
        }

        function modifierCours(id) {
            currentCoursId = id;
            $.ajax({
                url: 'get_cours.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.error) {
                        showAlert('danger', response.error);
                        return;
                    }

                    $('#modifier-id').val(response.data.idCR);
                    $('#modifier-nom').val(response.data.nomCR);
                    $('#modifier-volume').val(response.data.volumehrCR);
                    $('#modifier-credits').val(response.data.creditsCR);
                    $('#modifier-type').val(response.data.typeCR);
                    
                    $('#modifierCoursModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    showAlert('danger', 'Erreur lors de la récupération des données du cours');
                }
            });
        }

        function confirmerSuppression(id) {
            currentCoursId = id;
            $.ajax({
                url: 'get_cours.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.error) {
                        showAlert('danger', response.error);
                        return;
                    }

                    $('#supprimer-nom').text(response.data.nomCR);
                    $('#supprimer-type').text(response.data.typeCR);
                    
                    $('#confirmationSuppressionModal').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    showAlert('danger', 'Erreur lors de la récupération des données du cours');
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

        function sauvegarderModifications() {
            const form = document.getElementById('modifierCoursForm');
            if (form.checkValidity()) {
                const formData = {
                    idCR: $('#modifier-id').val(),
                    nomCR: $('#modifier-nom').val(),
                    volumehrCR: $('#modifier-volume').val(),
                    creditsCR: $('#modifier-credits').val(),
                    typeCR: $('#modifier-type').val()
                };
                $.ajax({
                    url: 'modifier_cours.php',
                    type: 'POST',
                    data: JSON.stringify(formData),
                    contentType: 'application/json',
                    success: function(response) {
                        if (response.success) {
                            showAlert('success', response.message);
                            // Mettre à jour dynamiquement la ligne du tableau sans recharger
                            const row = $(`button[onclick='modifierCours(${formData.idCR})']`).closest('tr');
                            row.find('td').eq(0).text(formData.nomCR);
                            row.find('td').eq(1).text(formData.volumehrCR);
                            row.find('td').eq(2).text(formData.creditsCR);
                            row.find('td').eq(3).text(formData.typeCR);
                        } else {
                            showAlert('danger', response.error || 'Erreur lors de la modification');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Erreur AJAX:', error);
                        showAlert('danger', 'Erreur lors de la modification du cours');
                    }
                });
                $('#modifierCoursModal').modal('hide');
            } else {
                form.classList.add('was-validated');
            }
        }

        function supprimerCours() {
            if (!currentCoursId) return;
            $.ajax({
                url: 'supprimer_cours.php',
                type: 'POST',
                data: JSON.stringify({ id: currentCoursId }),
                contentType: 'application/json',
                success: function(response) {
                    if (response.success) {
                        showAlert('success', response.message);
                        // Retirer dynamiquement la ligne du tableau sans recharger
                        $(`button[onclick='confirmerSuppression(${currentCoursId})']`).closest('tr').remove();
                    } else {
                        showAlert('danger', response.error || 'Erreur lors de la suppression');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    showAlert('danger', 'Erreur lors de la suppression du cours');
                }
            });
            $('#confirmationSuppressionModal').modal('hide');
        }

        function exporterCours(format) {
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