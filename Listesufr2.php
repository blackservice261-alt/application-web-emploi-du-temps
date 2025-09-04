<?php
require_once 'check_auth.php';
// Seuls les administrateurs et responsables peuvent accéder à cette page
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

// Récupérer toutes les UFR avec libellé campus
$sql = "SELECT u.idUFR, u.nomUFR, u.directeurUFR, u.idCP, c.nomCP AS campusNom
        FROM ufr u
        LEFT JOIN campus c ON u.idCP = c.idCP
        ORDER BY u.nomUFR";
$stmt = $pdo->query($sql);
$ufrs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Liste des UFR</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/listesetudiants-custom.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <style>
        .action-btns {
            display: flex;
            gap: 5px;
            justify-content: center;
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
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid"> 
            <h3 class="h3 mb-2 font-weight-bold text-primary">Liste des UFR</h3>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> L'UFR a été ajoutée avec succès.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Liste des UFR</h6>
                    <div class="d-flex align-items-center gap-2">
                        <a href="formulaire_ufr.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
                        <button class="btn btn-success btn-sm" onclick="document.getElementById('importModal').style.display='block';"><i class="fas fa-file-import"></i> Importer</button>
                        <div class="dropdown">
                            <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-file-export"></i> Exporter
                            </button>
                            <div class="dropdown-menu" aria-labelledby="exportDropdown">
                                <a class="dropdown-item" href="#" onclick="exporterUfr('pdf')">
                                    <i class="fas fa-file-pdf text-danger"></i> PDF
                                </a>
                                <a class="dropdown-item" href="#" onclick="exporterUfr('excel')">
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
                                    <label for="searchCampus" class="small">Campus</label>
                                    <input type="text" class="form-control" id="searchCampus" placeholder="Rechercher par campus">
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
                                    <th>Directeur</th>
                                    <th>Campus</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($ufrs as $ufr): ?>
                                <tr data-id="<?php echo $ufr['idUFR']; ?>">
                                    <td><?php echo htmlspecialchars($ufr['nomUFR'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($ufr['directeurUFR'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($ufr['campusNom'] ?? ''); ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn btn-info btn-sm" onclick="voirUfr(<?php echo $ufr['idUFR']; ?>)" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-warning btn-sm" onclick="modifierUfr(<?php echo $ufr['idUFR']; ?>)" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="confirmerSuppressionUfr(<?php echo $ufr['idUFR']; ?>)" title="Supprimer">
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

            <!-- Modal Voir UFR -->
            <div class="modal fade" id="voirUfrModal" tabindex="-1" role="dialog" aria-labelledby="voirUfrModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="voirUfrModalLabel">Détails de l'UFR</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">ID</label>
                                        <p id="voir-idUFR" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Nom</label>
                                        <p id="voir-nomUFR" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Directeur</label>
                                        <p id="voir-directeurUFR" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Campus</label>
                                        <p id="voir-campusUFR" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Fermer</button>
                            <button type="button" class="btn btn-warning btn-sm" onclick="modifierUfr(currentUfrId)">Modifier</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Modifier UFR -->
            <div class="modal fade" id="modifierUfrModal" tabindex="-1" role="dialog" aria-labelledby="modifierUfrModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title" id="modifierUfrModalLabel">Modifier l'UFR</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="modifierUfrForm" method="POST" action="update_ufr.php" class="needs-validation" novalidate>
                                <input type="hidden" id="modifier-idUFR" name="idUFR">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-nomUFR">Nom *</label>
                                            <input type="text" class="form-control form-control-sm" id="modifier-nomUFR" name="nomUFR" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-directeurUFR">Directeur *</label>
                                            <input type="text" class="form-control form-control-sm" id="modifier-directeurUFR" name="directeurUFR" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-idCP">Campus *</label>
                                            <select class="form-control form-control-sm" id="modifier-idCP" name="idCP" required>
                                                <option value="">Sélectionner un campus</option>
                                                <?php
                                                try {
                                                    $stmt = $pdo->query("SELECT idCP, nomCP FROM campus ORDER BY nomCP");
                                                    $campus = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                                    foreach ($campus as $c) {
                                                        echo "<option value='" . htmlspecialchars($c['idCP']) . "'>" . htmlspecialchars($c['nomCP']) . "</option>";
                                                    }
                                                } catch (PDOException $e) {
                                                    echo "<option value=''>Aucun campus</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-save"></i> Enregistrer
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                                        <i class="fas fa-times"></i> Annuler
                                    </button>
                                </div>
                            </form>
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
                                    <label class="font-weight-bold mb-0">Code:</label>
                                    <p id="supprimer-code" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Nom:</label>
                                    <p id="supprimer-nom" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Directeur:</label>
                                    <p id="supprimer-directeur" class="mb-1"></p>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="supprimer-idUFR">
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="supprimerUfr()">Supprimer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Import -->
            <div id="importModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.3);z-index:9999;align-items:center;justify-content:center;">
                <div style="background:#fff;padding:32px 24px;border-radius:12px;max-width:400px;margin:100px auto;position:relative;box-shadow:0 8px 32px rgba(30,41,59,0.15);">
                    <h5 class="mb-3">Importer un fichier d'UFR</h5>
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
        // Variable pour stocker l'ID de l'UFR actuel
        let currentUfrId = null;

        // Fonction pour voir les détails d'une UFR
        function voirUfr(id) {
            currentUfrId = id;
            $.ajax({
                url: 'get_ufr.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        document.getElementById('voir-idUFR').textContent = response.data.idUFR;
                        document.getElementById('voir-nomUFR').textContent = response.data.nomUFR;
                        document.getElementById('voir-directeurUFR').textContent = response.data.directeurUFR;
                        document.getElementById('voir-campusUFR').textContent = response.data.nomCP || '';
                        $('#voirUfrModal').modal('show');
                    } else {
                        alert(response.error || 'Erreur lors de la récupération des données');
                    }
                },
                error: function() {
                    alert('Erreur lors de la récupération des données');
                }
            });
        }

        // Fonction pour modifier une UFR
        function modifierUfr(id) {
            currentUfrId = id;
            $.ajax({
                url: 'get_ufr.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        document.getElementById('modifier-idUFR').value = id;
                        document.getElementById('modifier-nomUFR').value = response.data.nomUFR;
                        document.getElementById('modifier-directeurUFR').value = response.data.directeurUFR;
                        document.getElementById('modifier-idCP').value = response.data.idCP;
                        $('#modifierUfrModal').modal('show');
                    } else {
                        alert(response.error || 'Erreur lors de la récupération des données');
                    }
                },
                error: function() {
                    alert('Erreur lors de la récupération des données');
                }
            });
        }

        // Fonction pour confirmer la suppression
        function confirmerSuppressionUfr(id) {
            currentUfrId = id;
            $.ajax({
                url: 'get_ufr.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        document.getElementById('supprimer-idUFR').value = id;
                        document.getElementById('supprimer-code').textContent = response.data.idUFR;
                        document.getElementById('supprimer-nom').textContent = response.data.nomUFR;
                        document.getElementById('supprimer-directeur').textContent = response.data.directeurUFR;
                        $('#confirmationSuppressionModal').modal('show');
                    } else {
                        alert(response.error || 'Erreur lors de la récupération des données');
                    }
                },
                error: function() {
                    alert('Erreur lors de la récupération des données');
                }
            });
        }

        // Fonction pour supprimer l'UFR
        function supprimerUfr() {
            $.ajax({
                url: 'delete_ufr.php',
                type: 'POST',
                data: JSON.stringify({ idUFR: currentUfrId }),
                contentType: 'application/json',
                success: function(response) {
                    $('#confirmationSuppressionModal').modal('hide');
                    showAlert('success', 'UFR supprimée avec succès !');
                    // Retirer la ligne du tableau sans recharger
                    $("#dataTable tbody tr[data-id='" + currentUfrId + "']").remove();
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

        // Gestion de la soumission du formulaire d'édition
        $('#modifierUfrForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                dataType: 'json',
                data: $(this).serialize(),
                success: function(response) {
                    if(response && response.success) {
                        $('#modifierUfrModal').modal('hide');
                        showAlert('success', 'UFR modifiée avec succès');
                        location.reload();
                    } else {
                        showAlert('danger', (response && response.message) ? response.message : 'Erreur lors de la modification de l\'UFR');
                    }
                },
                error: function() { 
                    showAlert('danger', 'Erreur lors de la modification de l\'UFR'); 
                }
            });
        });

        // Initialisation de DataTables
        $(document).ready(function() {
            $('#dataTable').DataTable({
                destroy: true,
                language: {
                    url: 'js/i18n/French.json'
                },
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Tous"]],
                dom: 'rtip',
                buttons: [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm',
                        exportOptions: {
                            columns: [0, 1, 2],
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        },
                        title: 'Liste des UFR'
                    },
                    {
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm',
                        exportOptions: {
                            columns: [0, 1, 2],
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        },
                        title: 'Liste des UFR'
                    }
                ]
            });

            // Fonction de recherche personnalisée
            window.rechercherUfr = function() {
                var nom = $('#searchNom').val().toLowerCase();
                var campus = $('#searchCampus').val().toLowerCase();

                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    var rowNom = data[0].toLowerCase();
                    var rowCampus = data[2].toLowerCase();

                    var matchNom = nom === '' || rowNom.includes(nom);
                    var matchCampus = campus === '' || rowCampus.includes(campus);

                    return matchNom && matchCampus;
                });

                var table = $('#dataTable').DataTable();
                table.draw();

                $.fn.dataTable.ext.search.pop();
            };

            // Appliquer la recherche automatiquement lors du changement des filtres
            $('.form-control').on('change keyup', function() {
                rechercherUfr();
            });

            // Disparition automatique de tous les messages .alert
            setTimeout(function() {
                $('.alert').fadeOut('slow', function() { $(this).remove(); });
            }, 3000);
        });

        // Fonction pour exporter les UFR
        function exporterUfr(format) {
            var table = $('#dataTable').DataTable();
            if (format === 'excel') {
                table.button(0).trigger();
            } else if (format === 'pdf') {
                table.button(1).trigger();
            }
        }
    </script>
</body>
</html> 