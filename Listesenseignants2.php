<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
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
    <title>Liste des Enseignants</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/listesetudiants-custom.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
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
            max-width: 900px;
        }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid"> 
            <h3 class="h3 mb-2 font-weight-bold text-primary">Liste des Enseignants</h3>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> L'enseignant a été ajouté avec succès.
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
                <div class="card-header py-3 d-flex justify-content-end align-items-center">
                    <a href="formulaire_enseignant.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Ajouter
                    </a>
                    <button class="btn btn-success btn-sm ml-2" onclick="document.getElementById('importModal').style.display='block';"><i class="fas fa-file-import"></i> Importer</button>
                    <div class="dropdown d-inline-block ml-2">
                        <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-file-export"></i> Exporter
                        </button>
                        <div class="dropdown-menu" aria-labelledby="exportDropdown">
                            <a class="dropdown-item" href="#" onclick="exporterEnseignants('pdf')">
                                <i class="fas fa-file-pdf text-danger"></i> PDF
                            </a>
                            <a class="dropdown-item" href="#" onclick="exporterEnseignants('excel')">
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
                                    <label for="searchNom" class="small">Nom</label>
                                    <input type="text" class="form-control" id="searchNom" placeholder="Rechercher par nom">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="searchGrade" class="small">Grade</label>
                                    <input type="text" class="form-control" id="searchGrade" list="gradeList" placeholder="Sélectionner ou saisir un grade">
                                    <datalist id="gradeList">
                                        <?php
                                        require_once 'CONNECTIONBD.php';
                                        try {
                                            $query = "SELECT DISTINCT gradeES FROM enseignant ORDER BY gradeES";
                                            $stmt = $pdo->prepare($query);
                                            $stmt->execute();
                                            $grades = $stmt->fetchAll(PDO::FETCH_COLUMN);
                                            foreach ($grades as $grade) {
                                                echo "<option value='" . htmlspecialchars($grade) . "'>";
                                            }
                                        } catch (PDOException $e) {
                                            // En cas d'erreur, on garde quelques options par défaut
                                            echo "<option value='Professeur'>";
                                            echo "<option value='Maître de Conférences'>";
                                            echo "<option value='Maître Assistant'>";
                                            echo "<option value='Assistant'>";
                                        }
                                        ?>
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
                                    <th>Matricule</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Grade</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                require_once 'CONNECTIONBD.php';
                                try {
                                    // Vérifier si la table existe et la créer si nécessaire
                                    $checkTable = "SHOW TABLES LIKE 'enseignant'";
                                    $tableExists = $pdo->query($checkTable)->rowCount() > 0;

                                    if (!$tableExists) {
                                        $createTable = "CREATE TABLE enseignant (
                                            idES INT AUTO_INCREMENT PRIMARY KEY,
                                            matriculeES VARCHAR(20) NOT NULL UNIQUE,
                                            nomES VARCHAR(50) NOT NULL,
                                            prenomES VARCHAR(50) NOT NULL,
                                            gradeES VARCHAR(50) NOT NULL,
                                            emailES VARCHAR(100) NOT NULL UNIQUE,
                                            telES VARCHAR(20) NOT NULL
                                        )";
                                        $pdo->exec($createTable);
                                    }

                                    $query = "SELECT * FROM enseignant ORDER BY nomES";
                                    $stmt = $pdo->prepare($query);
                                    $stmt->execute();
                                    $enseignants = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                    
                                    if (count($enseignants) > 0) {
                                        foreach ($enseignants as $enseignant): ?>
                                            <tr data-id="<?php echo $enseignant['idES']; ?>">
                                                <td><?php echo htmlspecialchars($enseignant['matriculeES']); ?></td>
                                                <td><?php echo htmlspecialchars($enseignant['nomES']); ?></td>
                                                <td><?php echo htmlspecialchars($enseignant['prenomES']); ?></td>
                                                <td><?php echo htmlspecialchars($enseignant['gradeES']); ?></td>
                                                <td><?php echo htmlspecialchars($enseignant['emailES']); ?></td>
                                                <td><?php echo htmlspecialchars($enseignant['telES']); ?></td>
                                                <td>
                                                    <div class="action-btns">
                                                        <button class="btn btn-info btn-sm" onclick="voirEnseignant(<?php echo $enseignant['idES']; ?>)" title="Voir les détails">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button class="btn btn-warning btn-sm" onclick="modifierEnseignant(<?php echo $enseignant['idES']; ?>)" title="Modifier">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-danger btn-sm" onclick="confirmerSuppression(<?php echo $enseignant['idES']; ?>)" title="Supprimer">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach;
                                    } else {
                                        echo '<tr><td colspan="7" class="text-center">Aucun enseignant trouvé</td></tr>';
                                    }
                                } catch (PDOException $e) {
                                    echo '<tr><td colspan="7" class="text-center text-danger">Erreur lors de la récupération des données : ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal Voir Enseignant -->
            <div class="modal fade" id="voirEnseignantModal" tabindex="-1" role="dialog" aria-labelledby="voirEnseignantModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-info text-white">
                            <h5 class="modal-title" id="voirEnseignantModalLabel">Détails de l'Enseignant</h5>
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
                                        <label class="font-weight-bold">Grade</label>
                                        <p id="voir-grade" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Email</label>
                                        <p id="voir-email" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Téléphone</label>
                                        <p id="voir-telephone" class="border-bottom pb-2"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Fermer</button>
                            <button type="button" class="btn btn-warning btn-sm" onclick="modifierEnseignant(currentEnseignantId)">Modifier</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Modifier Enseignant -->
            <div class="modal fade" id="modifierEnseignantModal" tabindex="-1" role="dialog" aria-labelledby="modifierEnseignantModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-md" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-white">
                            <h5 class="modal-title" id="modifierEnseignantModalLabel">Modifier l'Enseignant</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="modifierEnseignantForm" class="needs-validation" novalidate>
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
                                            <label for="modifier-grade">Grade *</label>
                                            <input type="text" class="form-control form-control-sm" id="modifier-grade" name="grade" list="modifierGradeList" required>
                                            <datalist id="modifierGradeList">
                                                <?php
                                                require_once 'CONNECTIONBD.php';
                                                try {
                                                    $query = "SELECT DISTINCT gradeES FROM enseignant ORDER BY gradeES";
                                                    $stmt = $pdo->prepare($query);
                                                    $stmt->execute();
                                                    $grades = $stmt->fetchAll(PDO::FETCH_COLUMN);
                                                    foreach ($grades as $grade) {
                                                        echo "<option value='" . htmlspecialchars($grade) . "'>";
                                                    }
                                                } catch (PDOException $e) {
                                                    echo "<option value='Professeur'>";
                                                    echo "<option value='Maître de Conférences'>";
                                                    echo "<option value='Maître Assistant'>";
                                                    echo "<option value='Assistant'>";
                                                }
                                                ?>
                                            </datalist>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-email">Email *</label>
                                            <input type="email" class="form-control form-control-sm" id="modifier-email" name="email" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group">
                                            <label for="modifier-tel">Téléphone *</label>
                                            <input type="tel" class="form-control form-control-sm" id="modifier-tel" name="tel" required>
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
                                    <label class="font-weight-bold mb-0">Matricule:</label>
                                    <p id="supprimer-matricule" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Nom:</label>
                                    <p id="supprimer-nom" class="mb-1"></p>
                                </div>
                                <div class="form-group mb-2">
                                    <label class="font-weight-bold mb-0">Grade:</label>
                                    <p id="supprimer-grade" class="mb-1"></p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="supprimerEnseignant()">Supprimer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Import -->
            <div id="importModal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.3);z-index:9999;align-items:center;justify-content:center;">
                <div style="background:#fff;padding:32px 24px;border-radius:12px;max-width:400px;margin:100px auto;position:relative;box-shadow:0 8px 32px rgba(30,41,59,0.15);">
                    <h5 class="mb-3">Importer un fichier d'enseignants</h5>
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
        // Variable pour stocker l'ID de l'enseignant actuel
        let currentEnseignantId = null;

        // Fonction pour voir les détails d'un enseignant
        function voirEnseignant(id) {
            currentEnseignantId = id;
            $.ajax({
                url: 'get_enseignant.php',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        document.getElementById('voir-matricule').textContent = response.data.matriculeES;
                        document.getElementById('voir-nom').textContent = response.data.nomES;
                        document.getElementById('voir-prenom').textContent = response.data.prenomES;
                        document.getElementById('voir-grade').textContent = response.data.gradeES;
                        document.getElementById('voir-email').textContent = response.data.emailES;
                        document.getElementById('voir-telephone').textContent = response.data.telES;
                        $('#voirEnseignantModal').modal('show');
                    } else {
                        alert(response.error || 'Erreur lors de la récupération des données');
                    }
                },
                error: function() {
                    alert('Erreur lors de la récupération des données');
                }
            });
        }

        // Fonction pour modifier un enseignant
        function modifierEnseignant(id) {
            currentEnseignantId = id;
            $.ajax({
                url: 'get_enseignant.php',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        document.getElementById('modifier-id').value = id;
                        document.getElementById('modifier-matricule').value = response.data.matriculeES;
                        document.getElementById('modifier-nom').value = response.data.nomES;
                        document.getElementById('modifier-prenom').value = response.data.prenomES;
                        document.getElementById('modifier-grade').value = response.data.gradeES;
                        document.getElementById('modifier-email').value = response.data.emailES;
                        document.getElementById('modifier-tel').value = response.data.telES;
                        $('#modifierEnseignantModal').modal('show');
                    } else {
                        alert(response.error || 'Erreur lors de la récupération des données');
                    }
                },
                error: function() {
                    alert('Erreur lors de la récupération des données');
                }
            });
        }

        // Fonction pour sauvegarder les modifications
        function sauvegarderModifications() {
            const formData = {
                idES: document.getElementById('modifier-id').value,
                matriculeES: document.getElementById('modifier-matricule').value,
                nomES: document.getElementById('modifier-nom').value,
                prenomES: document.getElementById('modifier-prenom').value,
                gradeES: document.getElementById('modifier-grade').value,
                emailES: document.getElementById('modifier-email').value,
                telES: document.getElementById('modifier-tel').value
            };

            $.ajax({
                url: 'modifier_enseignant.php',
                type: 'POST',
                data: JSON.stringify(formData),
                contentType: 'application/json',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#modifierEnseignantModal').modal('hide');
                        showAlert('success', response.message || 'Modifications enregistrées avec succès !');
                        // Mettre à jour la ligne du tableau sans recharger
                        const row = $("#dataTable tbody tr[data-id='" + formData.idES + "']");
                        if(row.length) {
                            var table = $('#dataTable').DataTable();
                            var rowIndex = table.row(row).index();
                            table.row(rowIndex).data([
                                formData.matriculeES,
                                formData.nomES,
                                formData.prenomES,
                                formData.gradeES,
                                formData.emailES,
                                formData.telES,
                                row.find('td').eq(6).html() // actions (boutons)
                            ]).draw(false);
                        }
                    } else {
                        // Afficher l'erreur dans le modal
                        if ($('#modifierEnseignantModal .modal-body .alert').length === 0) {
                            $('#modifierEnseignantModal .modal-body').prepend(
                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                (response.error || 'Erreur lors de la modification') +
                                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                                '<span aria-hidden="true">&times;</span>' +
                                '</button></div>'
                            );
                        } else {
                            $('#modifierEnseignantModal .modal-body .alert').html(
                                (response.error || 'Erreur lors de la modification') +
                                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                                '<span aria-hidden="true">&times;</span>' +
                                '</button>'
                            );
                        }
                    }
                },
                error: function() {
                    if ($('#modifierEnseignantModal .modal-body .alert').length === 0) {
                        $('#modifierEnseignantModal .modal-body').prepend(
                            '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                            'Erreur lors de la sauvegarde des modifications' +
                            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                            '<span aria-hidden="true">&times;</span>' +
                            '</button></div>'
                        );
                    } else {
                        $('#modifierEnseignantModal .modal-body .alert').html(
                            'Erreur lors de la sauvegarde des modifications' +
                            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                            '<span aria-hidden="true">&times;</span>' +
                            '</button>'
                        );
                    }
                }
            });
        }

        // Fonction pour confirmer la suppression
        function confirmerSuppression(id) {
            currentEnseignantId = id;
            $.ajax({
                url: 'get_enseignant.php',
                type: 'POST',
                data: { id: id },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        document.getElementById('supprimer-matricule').textContent = response.data.matriculeES;
                        document.getElementById('supprimer-nom').textContent = response.data.nomES;
                        document.getElementById('supprimer-grade').textContent = response.data.gradeES;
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

        // Fonction pour supprimer l'enseignant
        function supprimerEnseignant() {
            $.ajax({
                url: 'supprimer_enseignant.php',
                type: 'POST',
                data: JSON.stringify({ id: currentEnseignantId }),
                contentType: 'application/json',
                success: function(response) {
                    $('#confirmationSuppressionModal').modal('hide');
                    showAlert('success', 'Enseignant supprimé avec succès !');
                    // Retirer la ligne du tableau sans recharger
                    $("#dataTable tbody tr").filter(function() {
                        return $(this).find('td').eq(0).text() === $("#supprimer-matricule").text();
                    }).remove();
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

        // Initialisation de DataTables
        $(document).ready(function() {
            $('#dataTable').DataTable({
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
                        title: 'Liste des Enseignants'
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
                        title: 'Liste des Enseignants'
                    }
                ]
            });

            // Fonction de recherche personnalisée
            window.rechercherEnseignants = function() {
                var nom = $('#searchNom').val().toLowerCase();
                var grade = $('#searchGrade').val().toLowerCase();

                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    var rowNom = data[1].toLowerCase();
                    var rowGrade = data[3].toLowerCase();

                    var matchNom = nom === '' || rowNom.includes(nom);
                    var matchGrade = grade === '' || rowGrade.includes(grade);

                    return matchNom && matchGrade;
                });

                var table = $('#dataTable').DataTable();
                table.draw();

                $.fn.dataTable.ext.search.pop();
            };

            // Appliquer la recherche automatiquement lors du changement des filtres
            $('.form-control').on('change keyup', function() {
                rechercherEnseignants();
            });

            // Disparition automatique de tous les messages .alert (y compris PHP)
            setTimeout(function() {
                $('.alert').fadeOut('slow', function() { $(this).remove(); });
            }, 3000);
        });

        // Fonction pour exporter les enseignants
        function exporterEnseignants(format) {
            var table = $('#dataTable').DataTable();
            if (format === 'excel') {
                table.button(0).trigger();
            } else if (format === 'pdf') {
                table.button(1).trigger();
            }
        }

        // Remettre le focus sur le bouton Ajouter après fermeture du modal de modification
        $('#modifierEnseignantModal').on('hidden.bs.modal', function () {
            $('.btn.btn-primary.btn-sm').first().focus();
        });
    </script>
</body>
</html> 