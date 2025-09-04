<?php
require_once 'check_auth.php';
// Seuls les administrateurs et responsables peuvent accéder à cette page
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

// Récupérer la liste des campus pour le select
try {
    $stmt = $pdo->query("SELECT idCP, nomCP FROM campus ORDER BY nomCP");
    $campus = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $campus = [];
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
    <title>Formulaire UFR</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styleformulaires/UFR.css">
</head>
<body>
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="body1">
            <div class="container-fluid">
                <header>
                    <img src="styleformulaires\img_upci/logo_upci.png" alt="Logo établissement" class="logo">
                </header>

                <h1 class="title">Formulaire UFR</h1>

                <div class="content">
                    <a href="Listesufr2.php" class="btn btn-primary btn-sm float-right"><i class="fas fa-arrow-left"></i> Retour</a>
                    <div id="message-ufr"></div>
                    <form id="form-ufr" action="traitement_ufr.php" method="post">
                        
                        <div class="colone">
                            <label for="nomUFR">Nom :</label>
                            <input type="text" id="nomUFR" name="nomUFR" class="form-control" required>
                        </div>
                        <div class="colone">
                            <label for="directeurUFR">Directeur :</label>
                            <input type="text" id="directeurUFR" name="directeurUFR" class="form-control" required>
                        </div>
                        <div class="colone">
                            <label for="idCP">Campus :</label>
                            <select id="idCP" name="idCP" class="form-control" required>
                                <option value="">Sélectionner un campus</option>
                                <?php foreach ($campus as $c): ?>
                                    <option value="<?php echo htmlspecialchars($c['idCP']); ?>"><?php echo htmlspecialchars($c['nomCP']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="colone">
                            <button type="submit" class="btn btn-success" style="width: 100%;">
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="js/demo/datatables-demo.js"></script>
    <script>
        // Script pour faire disparaître les messages d'alerte après 3 secondes
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert').fadeOut('slow', function() { $(this).remove(); });
            }, 3000);

            // Soumission AJAX du formulaire UFR
            $('#form-ufr').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: 'traitement_ufr.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'Listesufr2.php?success=1';
                        } else {
                            $('#message-ufr').html(
                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                response.message +
                                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                                '<span aria-hidden="true">&times;</span>' +
                                '</button></div>'
                            );
                        }
                    },
                    error: function() {
                        $('#message-ufr').html(
                            '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                            'Erreur lors de l\'envoi du formulaire.' +
                            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                            '<span aria-hidden="true">&times;</span>' +
                            '</button></div>'
                        );
                    }
                });
            });
        });
    </script>
</body>
</html>