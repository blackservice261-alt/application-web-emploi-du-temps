<?php
require_once 'CONNECTIONBD.php';

// Récupérer tous les campus
$sql = "SELECT * FROM campus ORDER BY nomCP";
$stmt = $pdo->query($sql);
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
    <title>Liste des Campus</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/listesetudiants-custom.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <style>
        /* Styles pour les modales */
        .modal-content {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .modal-header {
            border-radius: 8px 8px 0 0;
            padding: 1rem;
        }

        .modal-header.bg-info {
            background-color: #17a2b8 !important;
        }

        .modal-header.bg-warning {
            background-color: #ffc107 !important;
        }

        .modal-header.bg-danger {
            background-color: #dc3545 !important;
        }

        .modal-title {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            padding: 1rem;
            border-top: 1px solid #dee2e6;
        }

        /* Styles pour les formulaires */
        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #495057;
        }

        .form-control {
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 0.375rem 0.75rem;
        }

        .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }

        /* Styles pour les boutons */
        .btn {
            padding: 0.375rem 0.75rem;
            font-weight: 500;
            border-radius: 4px;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .btn i {
            margin-right: 0.25rem;
        }

        /* Styles pour les alertes */
        .alert {
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        /* Styles pour les détails */
        .border-bottom {
            border-bottom: 1px solid #dee2e6;
        }

        .pb-2 {
            padding-bottom: 0.5rem;
        }

        /* Styles pour les actions */
        .action-btns {
            display: flex;
            gap: 0.5rem;
        }

        /* Styles pour les textes */
        .font-weight-bold {
            font-weight: 600 !important;
        }

        .small {
            font-size: 0.875rem;
        }

        /* Styles pour les espacements */
        .mt-4 {
            margin-top: 1.5rem;
        }

        .mb-2 {
            margin-bottom: 0.5rem;
        }

        .mb-1 {
            margin-bottom: 0.25rem;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }

        /* Style pour les boutons d'action */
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

        /* Style pour les modales */
        .modal-lg {
            max-width: 900px;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            font-weight: 600;
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }
        .form-control {
            border: 1px solid #d1d3e2;
            border-radius: 0.35rem;
            padding: 0.375rem 0.75rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        .modal-header {
            background-color: #4e73df;
            color: white;
            border-top-left-radius: 0.35rem;
            border-top-right-radius: 0.35rem;
        }
        .modal-title {
            font-weight: 600;
        }
        .modal-footer {
            border-top: 1px solid #e3e6f0;
            padding: 1rem;
        }
        .modal-footer .btn {
            margin: 0 0.25rem;
        }

        /* Style pour les tableaux */
        .table thead th {
            background-color: #4e73df;
            color: white;
            font-weight: 600;
            border: none;
        }
        .table td {
            vertical-align: middle;
        }
        .alert {
            margin-bottom: 1rem;
            border-radius: 0.35rem;
        }
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: none;
            border-radius: 0.35rem;
        }
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 1rem 1.25rem;
        }
        .card-header h6 {
            margin: 0;
            font-weight: 700;
            color: #4e73df;
        }
        .btn-group-sm > .btn, .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            line-height: 1.5;
            border-radius: 0.2rem;
        }
        .dropdown-menu {
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border-radius: 0.35rem;
        }
        .dropdown-item {
            padding: 0.5rem 1rem;
            color: #5a5c69;
        }
        .dropdown-item:hover {
            background-color: #f8f9fc;
            color: #4e73df;
        }
        .dropdown-item i {
            margin-right: 0.5rem;
        }
        .dt-buttons { display: none !important; }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid"> 
            <h3 class="h3 mb-2 font-weight-bold text-primary">Liste des Campus</h3>
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <a href="formulaire_campus.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Ajouter</a>
                        <button class="btn btn-success btn-sm" onclick="document.getElementById('importModal').style.display='block';"><i class="fas fa-file-import"></i> Importer</button>
                        <div class="dropdown d-inline-block ml-2">
                            <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-file-export"></i> Exporter
                            </button>
                            <div class="dropdown-menu" aria-labelledby="exportDropdown">
                                <a class="dropdown-item" href="#" onclick="exporterCampus('excel')">
                                    <i class="fas fa-file-excel text-success"></i> Excel
                                </a>
                                <a class="dropdown-item" href="#" onclick="exporterCampus('pdf')">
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
                                    <input type="text" class="form-control" id="searchNom" placeholder="Rechercher par nom">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="searchAdresse" class="small">Adresse</label>
                                    <input type="text" class="form-control" id="searchAdresse" placeholder="Rechercher par adresse">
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
                                    <th>Adresse Physique</th>
                                    <th>Adresse Maps</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($campus as $c): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($c['codeCP']); ?></td>
                                    <td><?php echo htmlspecialchars($c['nomCP']); ?></td>
                                    <td><?php echo htmlspecialchars($c['adressephyCP']); ?></td>
                                    <td><?php echo htmlspecialchars($c['adressemapCP']); ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <button type="button" class="btn btn-primary btn-sm" 
                                                    onclick="voirCampus(<?php echo $c['idCP']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-warning btn-sm" 
                                                    onclick="modifierCampus(<?php echo $c['idCP']; ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger btn-sm" 
                                                    onclick="confirmerSuppressionCampus(<?php echo $c['idCP']; ?>, '<?php echo htmlspecialchars($c['codeCP'] . ' - ' . $c['nomCP']); ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <button class="btn btn-primary btn-sm" onclick="voirCarteCampus(<?php echo $c['idCP']; ?>)" title="Voir sur la carte">
                                                <i class="fas fa-map-marker-alt"></i>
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

            <!-- Modal View -->
            <div class="modal fade" id="viewModal" tabindex="-1">
                <div class="modal-dialog modal-md">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title">Détails du Campus</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Code:</label>
                                        <p id="view-codeCP" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Nom:</label>
                                        <p id="view-nomCP" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Adresse:</label>
                                        <p id="view-adressephyCP" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Adresse Maps:</label>
                                        <p id="view-adressemapCP" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                                <i class="fas fa-times"></i> Fermer
                            </button>
                            <button type="button" class="btn btn-warning btn-sm" onclick="modifierCampus(currentCampusId)">
                                <i class="fas fa-edit"></i> Modifier
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Edit -->
            <div class="modal fade" id="editModal" tabindex="-1">
                <div class="modal-dialog modal-md">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title">Modifier le Campus</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="editForm" method="POST" action="update_campus.php" class="needs-validation" novalidate>
                                <input type="hidden" name="idCP" id="edit-idCP">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="edit-codeCP" class="font-weight-bold">Code *</label>
                                            <input type="text" class="form-control form-control-sm" id="edit-codeCP" name="codeCP" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="edit-nomCP" class="font-weight-bold">Nom *</label>
                                            <input type="text" class="form-control form-control-sm" id="edit-nomCP" name="nomCP" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="edit-adressephyCP" class="font-weight-bold">Adresse *</label>
                                            <input type="text" class="form-control form-control-sm" id="edit-adressephyCP" name="adressephyCP" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="edit-adressemapCP" class="font-weight-bold">Adresse Maps</label>
                                            <input type="text" class="form-control form-control-sm" id="edit-adressemapCP" name="adressemapCP">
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

            <!-- Modal Delete -->
            <div class="modal fade" id="deleteModal" tabindex="-1">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white py-2">
                            <h5 class="modal-title">Confirmation de suppression</h5>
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
                                    <p id="delete-code" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Nom:</label>
                                    <p id="delete-nom" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Adresse:</label>
                                    <p id="delete-adresse" class="mb-1"></p>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="delete-idCP">
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                                <i class="fas fa-times"></i> Annuler
                            </button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="supprimerCampus()">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Import -->
            <div id="importModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.3);z-index:9999;align-items:center;justify-content:center;">
                <div style="background:#fff;padding:32px 24px;border-radius:12px;max-width:400px;margin:100px auto;position:relative;box-shadow:0 8px 32px rgba(30,41,59,0.15);">
                    <h5 class="mb-3">Importer un fichier de campus</h5>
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
        // Variable globale pour l'ID courant
        let currentCampusId = null;

        // Fonction pour voir un campus
        function voirCampus(id) {
            currentCampusId = id;
            $.ajax({
                url: 'get_campus.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.success && resp.data) {
                        var data = resp.data;
                        $('#view-codeCP').text(data.codeCP);
                        $('#view-nomCP').text(data.nomCP);
                        $('#view-adressephyCP').text(data.adressephyCP);
                        $('#view-adressemapCP').text(data.adressemapCP || 'Non renseignée');
                        $('#viewModal').modal('show');
                    } else {
                        showAlert('danger', resp && resp.message ? resp.message : 'Erreur lors du chargement');
                    }
                },
                error: function() { 
                    showAlert('danger', 'Erreur lors de la récupération des données du campus'); 
                }
            });
        }

        // Fonction pour modifier un campus
        function modifierCampus(id) {
            currentCampusId = id;
            $.ajax({
                url: 'get_campus.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.success && resp.data) {
                        var data = resp.data;
                        $('#edit-idCP').val(data.idCP);
                        $('#edit-codeCP').val(data.codeCP);
                        $('#edit-nomCP').val(data.nomCP);
                        $('#edit-adressephyCP').val(data.adressephyCP);
                        $('#edit-adressemapCP').val(data.adressemapCP);
                        $('#editModal').modal('show');
                    } else {
                        showAlert('danger', resp && resp.message ? resp.message : 'Erreur lors du chargement');
                    }
                },
                error: function() { 
                    showAlert('danger', 'Erreur lors de la récupération des données du campus'); 
                }
            });
        }

        // Fonction pour confirmer la suppression
        function confirmerSuppressionCampus(id, codeNom) {
            currentCampusId = id;
            $('#delete-idCP').val(id);
            $('#delete-code').text(codeNom.split(' - ')[0]);
            $('#delete-nom').text(codeNom.split(' - ')[1]);
            
            $.ajax({
                url: 'get_campus.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.success && resp.data) {
                        var data = resp.data;
                        $('#delete-adresse').text(data.adressephyCP);
                        $('#deleteModal').modal('show');
                    } else {
                        showAlert('danger', resp && resp.message ? resp.message : 'Erreur lors du chargement');
                    }
                },
                error: function() { 
                    showAlert('danger', 'Erreur lors de la récupération des données du campus'); 
                }
            });
        }

        // Fonction d'alerte globale
        function showAlert(type, message) {
            var alertHtml = '<div class="alert alert-' + type + ' alert-dismissible fade show fixed-top m-3" role="alert">' +
                          '<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + '"></i> ' +
                          message +
                          '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                          '<span aria-hidden="true">&times;</span>' +
                          '</button>' +
                          '</div>';
            document.body.insertAdjacentHTML('afterbegin', alertHtml);
            setTimeout(function() { $('.alert').fadeOut('slow', function(){ $(this).remove(); }); }, 3000);
        }

        // Gestion de la soumission du formulaire d'édition
        $('#editForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                dataType: 'json',
                data: $(this).serialize(),
                success: function(response) {
                    if(response && response.success) {
                        $('#editModal').modal('hide');
                        showAlert('success', 'Campus modifié avec succès');
                        location.reload();
                    } else {
                        showAlert('danger', (response && response.message) ? response.message : 'Erreur lors de la modification du campus');
                    }
                },
                error: function() { 
                    showAlert('danger', 'Erreur lors de la modification du campus'); 
                }
            });
        });

        // Initialisation de DataTables
        $(document).ready(function() {
            var table = $('#dataTable').DataTable({
                destroy: true,
                language: { url: 'js/i18n/French.json' },
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Tous']],
                dom: 'Brtip',
                buttons: [
                    { extend: 'excel', text: '<i class="fas fa-file-excel"></i> Excel', className: 'btn btn-success btn-sm', exportOptions: { columns: [0,1,2,3], modifier: { search: 'applied', order: 'applied' } }, title: 'Liste des Campus' },
                    { extend: 'pdf', text: '<i class="fas fa-file-pdf"></i> PDF', className: 'btn btn-danger btn-sm', exportOptions: { columns: [0,1,2,3], modifier: { search: 'applied', order: 'applied' } }, title: 'Liste des Campus' }
                ]
            });

            // Gestion de la recherche personnalisée
            $('#searchNom, #searchAdresse').on('keyup', function() { 
                table.search(this.value).draw(); 
            });

            // Fonction de recherche personnalisée (définie globalement)
            window.rechercherCampus = function() {
                if (!table) return;
                var nom = $('#searchNom').val().toLowerCase();
                var adresse = $('#searchAdresse').val().toLowerCase();
                $.fn.dataTable.ext.search.push(function(settings, data) {
                    var rowNom = data[1].toLowerCase();
                    var rowAdresse = data[2].toLowerCase();
                    var matchNom = nom === '' || rowNom.includes(nom);
                    var matchAdresse = adresse === '' || rowAdresse.includes(adresse);
                    return matchNom && matchAdresse;
                });
                table.draw();
                $.fn.dataTable.ext.search.pop();
            };

            // Appliquer la recherche automatiquement lors du changement des filtres
            $('.form-control').on('change keyup', function() { 
                rechercherCampus(); 
            });

            // Exposer la fonction d'export
            window.exporterCampus = function(format) {
                var t = $('#dataTable').DataTable();
                if (format === 'excel') { t.button(0).trigger(); }
                else if (format === 'pdf') { t.button(1).trigger(); }
            };

            // Disparition automatique de tous les messages .alert
            setTimeout(function() {
                $('.alert').fadeOut('slow', function() { $(this).remove(); });
            }, 3000);
        });

        // Fonction pour voir la carte du campus
        function voirCarteCampus(id) {
            $.ajax({
                url: 'get_campus.php',
                type: 'GET',
                data: { id: id },
                dataType: 'json',
                success: function(resp) {
                    if (resp && resp.success && resp.data) {
                        var data = resp.data;
                        if(data.adressemapCP) {
                            window.open(data.adressemapCP, '_blank');
                        } else {
                            showAlert('warning', 'Aucune adresse de carte disponible pour ce campus');
                        }
                    } else {
                        showAlert('danger', resp && resp.message ? resp.message : 'Erreur lors de la récupération des données du campus');
                    }
                },
                error: function() { 
                    showAlert('danger', 'Erreur lors de la récupération des données du campus'); 
                }
            });
        }

        // Suppression du campus
        function supprimerCampus() {
            var id = $('#delete-idCP').val() || currentCampusId;
            if (!id) { 
                showAlert('danger', 'ID manquant'); 
                return; 
            }
            $.ajax({
                url: 'delete_campus.php',
                type: 'POST',
                dataType: 'json',
                data: { idCP: id },
                success: function(response) {
                    if (response && response.success) {
                        $('#deleteModal').modal('hide');
                        showAlert('success', 'Campus supprimé avec succès');
                        location.reload();
                    } else {
                        showAlert('danger', (response && response.message) ? response.message : 'Erreur lors de la suppression du campus');
                    }
                },
                error: function() { 
                    showAlert('danger', 'Erreur lors de la suppression du campus'); 
                }
            });
        }
    </script>
</body>
</html> 