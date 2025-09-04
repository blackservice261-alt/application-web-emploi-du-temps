<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Liste Filières</title>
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
            <h3 class="h3 mb-2 font-weight-bold text-primary">Liste Filières</h3>
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Liste des Filières</h6>
                    <div class="search-box">
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="searchNom" class="small">Nom</label>
                                <input type="text" class="form-control" id="searchNom" list="nomList" placeholder="Sélectionner ou saisir un nom">
                                <datalist id="nomList">
                                    <option value="Informatique">
                                    <option value="Mathématiques">
                                    <option value="Physique">
                                    <option value="Chimie">
                                </datalist>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="searchDepartement" class="small">Département</label>
                                <input type="text" class="form-control" id="searchDepartement" list="departementList" placeholder="Sélectionner ou saisir un département">
                                <datalist id="departementList">
                                    <option value="Informatique">
                                    <option value="Mathématiques">
                                    <option value="Physique">
                                    <option value="Chimie">
                                </datalist>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label class="small">&nbsp;</label>
                                <button class="btn btn-primary btn-sm" onclick="rechercherFilieres()">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <a href="formulaire_filiere.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Ajouter
                    </a>
                    <button class="btn btn-success btn-sm ml-2" onclick="document.getElementById('importModal').style.display='block';"><i class="fas fa-file-import"></i> Importer</button>
                </div>
                <div class="card-body my-table">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead class="thead-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>FIL001</td>
                                    <td>Informatique</td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn btn-info btn-sm" onclick="voirFiliere(1)" title="Voir les détails">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-warning btn-sm" onclick="modifierFiliere(1)" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="confirmerSuppression(1)" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal Voir Filière -->
            <div class="modal fade" id="voirFiliereModal" tabindex="-1" role="dialog" aria-labelledby="voirFiliereModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="voirFiliereModalLabel">Détails de la Filière</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">ID</label>
                                        <p id="voir-id"></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Nom</label>
                                        <p id="voir-nom"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                            <button type="button" class="btn btn-warning" onclick="modifierFiliere(currentFiliereId)">Modifier</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Modifier Filière -->
            <div class="modal fade" id="modifierFiliereModal" tabindex="-1" role="dialog" aria-labelledby="modifierFiliereModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modifierFiliereModalLabel">Modifier la Filière</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="modifierFiliereForm" class="needs-validation" novalidate>
                                <input type="hidden" id="modifier-id" name="id">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="modifier-nom">Nom *</label>
                                            <input type="text" class="form-control" id="modifier-nom" name="nom" required>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-primary" onclick="sauvegarderModifications()">Enregistrer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de Confirmation de Suppression -->
            <div class="modal fade" id="confirmationSuppressionModal" tabindex="-1" role="dialog" aria-labelledby="confirmationSuppressionModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmationSuppressionModalLabel">Confirmation de suppression</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <p>Êtes-vous sûr de vouloir supprimer cette filière ?</p>
                            <p class="text-danger"><i class="fas fa-exclamation-triangle"></i> Cette action est irréversible.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                            <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Supprimer</a>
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
    <script>
        $(document).ready(function() {
            // Initialisation de DataTables
            var table = $('#dataTable').DataTable({
                destroy: true,
                language: {
                    url: 'js/i18n/French.json'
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
                            columns: [0, 1],
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        },
                        title: 'Liste des Filières'
                    },
                    {
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm',
                        exportOptions: {
                            columns: [0, 1],
                            modifier: {
                                search: 'applied',
                                order: 'applied'
                            }
                        },
                        title: 'Liste des Filières'
                    }
                ]
            });

            // Fonction de recherche personnalisée
            $("#searchInput").on("keyup", function() {
                table.search(this.value).draw();
            });

            // Fonction de recherche personnalisée (définie globalement)
            window.rechercherFilieres = function() {
                if (!table) return; // Vérifier si la table existe
                
                var nom = $('#searchNom').val().toLowerCase();
                var departement = $('#searchDepartement').val().toLowerCase();

                // Filtrage personnalisé
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    var rowNom = data[1].toLowerCase();
                    // Note: Pas de colonne département dans le tableau actuel, donc on filtre seulement par nom
                    var matchNom = nom === '' || rowNom.includes(nom);
                    var matchDepartement = departement === '' || true; // Toujours vrai car pas de colonne département

                    return matchNom && matchDepartement;
                });

                table.draw();

                // Suppression du filtre personnalisé après utilisation
                $.fn.dataTable.ext.search.pop();
            };

            // Appliquer la recherche automatiquement lors du changement des filtres
            $('.form-control').on('change keyup', function() {
                rechercherFilieres();
            });
        });

        let currentFiliereId = null;

        function voirFiliere(id) {
            currentFiliereId = id;
            // Simuler le chargement des données
            document.getElementById('voir-id').textContent = 'FIL001';
            document.getElementById('voir-nom').textContent = 'Informatique';
            
            $('#voirFiliereModal').modal('show');
        }

        function modifierFiliere(id) {
            currentFiliereId = id;
            // Simuler le chargement des données
            document.getElementById('modifier-id').value = id;
            document.getElementById('modifier-nom').value = 'Informatique';
            
            $('#modifierFiliereModal').modal('show');
        }

        function confirmerSuppression(id) {
            $('#confirmationSuppressionModal').modal('show');
            $('#confirmDeleteBtn').attr('href', 'supprimer_filiere.php?id=' + id);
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
            const form = document.getElementById('modifierFiliereForm');
            if (form.checkValidity()) {
                // Simuler la sauvegarde
                showAlert('success', 'Modifications enregistrées avec succès !');
                $('#modifierFiliereModal').modal('hide');
                // Mettre à jour dynamiquement la ligne du tableau sans recharger si possible
            } else {
                form.classList.add('was-validated');
            }
        }
    </script>
</body>
</html> 