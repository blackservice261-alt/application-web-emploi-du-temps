<?php
require_once 'check_auth.php';
// Seuls les administrateurs et responsables peuvent accéder à cette page
requireRole(['admin', 'responsable']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Formulaire Enseignant</title>

     <!--LIENS-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,
        600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styleformulaires/Enseignant.css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styleformulaires/formulaire_enseignant.css">
    <style>
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-group {
            flex: 1;
        }
        .form-group label {
            font-weight: 600;
            font-size: 0.9em;
            margin-bottom: 5px;
            display: block;
            color: #5a5c69;
        }
        .form-control {
            border-radius: 4px;
            border: 1px solid #d1d3e2;
            padding: 8px 12px;
            font-size: 0.9em;
            height: 38px;
            width: 100%;
            background-color: #f8f9fc;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .form-control:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
            background-color: #fff;
        }
        .btn-submit {
            width: 100%;
            padding: 8px 16px;
            font-size: 0.9em;
            font-weight: 600;
            margin-top: 20px;
            height: 38px;
            background-color: #4e73df;
            border-color: #4e73df;
        }
        .btn-submit:hover {
            background-color: #2e59d9;
            border-color: #2653d4;
        }
        .title {
            text-align: center;
            margin-bottom: 30px;
            color: #5a5c69;
            font-size: 1.5em;
            font-weight: bold;
        }
        .content {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 20px;
        }
        .required-field::after {
            content: " *";
            color: #e74a3b;
        }
    </style>
</head>
<body id="page-top">

    <div id="wrapper">
        <!--LE MENU-->
        <?php include('menu.php'); ?>
    <div class="body1">
        
     <div class="container-fluid">
            <header>
                <img src="styleformulaires\img_upci/logo_upci.png" alt="Logo établissement" class="logo">
            </header>

            <h1 class="title">Formulaire Enseignant</h1>

            <div class="content">
                <a href="Listesenseignants2.php" class="btn btn-primary btn-sm float-right"><i class="fas fa-arrow-left"></i> Retour</a>
                <div id="message-enseignant"></div>
                <form id="form-enseignant" action="traitement_enseignant.php" method="post">
                    <div class="colone">
                        <label for="matriculeES">Matricule :</label>
                        <input type="text" id="matriculeES" name="matriculeES" class="form-control" required>
                    </div>
                    <div class="colone">
                        <label for="nomES">Nom :</label>
                        <input type="text" id="nomES" name="nomES" class="form-control" required>
                    </div>
                    <div class="colone">
                        <label for="prenomES">Prénom :</label>
                        <input type="text" id="prenomES" name="prenomES" class="form-control" required>
                    </div>
                    <div class="colone">
                        <label for="gradeES">Grade :</label>
                        <input type="text" id="gradeES" name="gradeES" class="form-control" list="gradeList" required>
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
                    <div class="colone">
                        <label for="emailES">Email :</label>
                        <input type="email" id="emailES" name="emailES" class="form-control" required>
                    </div>
                    <div class="colone">
                        <label for="telES">Téléphone :</label>
                        <input type="tel" id="telES" name="telES" class="form-control" required>
                    </div>
                    <div class="colone">
                        <button type="submit" class="btn btn-success" style="width: 100%;">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </div>
                </form>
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
            // Script pour faire disparaître les messages d'alerte après 3 secondes
            $(document).ready(function() {
                setTimeout(function() {
                    $('.alert').fadeOut('slow', function() { $(this).remove(); });
                }, 3000);

                // Soumission AJAX du formulaire enseignant
                $('#form-enseignant').on('submit', function(e) {
                    e.preventDefault();
                    $.ajax({
                        url: 'traitement_enseignant.php',
                        type: 'POST',
                        data: $(this).serialize(),
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                window.location.href = 'Listesenseignants2.php?success=1';
                            } else {
                                $('#message-enseignant').html(
                                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                    response.message +
                                    '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                                    '<span aria-hidden="true">&times;</span>' +
                                    '</button></div>'
                                );
                            }
                        },
                        error: function() {
                            $('#message-enseignant').html(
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