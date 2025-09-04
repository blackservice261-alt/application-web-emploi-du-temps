<?php
require_once 'CONNECTIONBD.php';

// Récupération des messages d'erreur ou de succès
$error = isset($_GET['error']) ? $_GET['error'] : '';
$success = isset($_GET['success']) ? $_GET['success'] : '';
?>
<?php
require_once 'check_auth.php';
// Seuls les administrateurs et responsables peuvent accéder à cette page
requireRole(['admin', 'responsable']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Formulaire d'inscription Étudiant</title>

    <!--LIENS-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,
        600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styleformulaires/Etudiant.css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>
<body id="page-top">
    <div id="wrapper">
        <!--LE MENU-->
        <?php include('menu.php'); ?>
    <div class="body1">
     <div class="container-fluid">
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                L'étudiant a été ajouté avec succès !
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <header>
            <img src="styleformulaires\img_upci/logo_upci.png" alt="Logo établissement" class="logo">
        </header>

            <div class="content">
                <h1 class="title">Formulaire étudiant</h1>
                <a href="Listesetudiants2.php" class="btn btn-primary btn-sm float-right"><i class="fas fa-plus"></i> Retour</a>
                <form action="etudiants.php" method="post">
                    
                    <div class="colone">
                        <label for="matricule">Matricule :</label>
                        <input type="text" id="matricule" name="matricule" required>
                    </div>

                    <div class="colone">
                        <label for="nom">Nom :</label>
                        <input type="text" id="nom" name="nom" required>
                    </div>

                    <div class="colone">
                        <label for="prenom">Prénom :</label>
                        <input type="text" id="prenom" name="prenom" required>
                    </div>

                    <div class="colone">
                        <label for="email">Email :</label>
                        <input type="email" placeholder="ou.....@gmail.com" id="email" name="email" required>
                    </div>

                    <div class="colone">
                        <label for="groupe">Groupe :</label>
                        <input type="text" id="groupe" name="groupe" list="groupeList" required>
                        <datalist id="groupeList">
                            <option value="A">
                            <option value="B">
                            <option value="C">
                            <option value="D">
                        </datalist>
                    </div>

                    <div class="colone">
                        <label for="niveau">Niveau :</label>
                        <input type="text" id="niveau" name="niveau" list="niveauList" required>
                        <datalist id="niveauList">
                            <option value="L1">
                            <option value="L2">
                            <option value="L3">
                            <option value="M1">
                            <option value="M2">
                        </datalist>
                    </div>

                    <div class="colone">
                        <label for="filiere">Filière :</label>
                        <input type="text" id="filiere" name="filiere" list="filiereList" required>
                        <datalist id="filiereList">
                            <option value="Informatique">
                            <option value="Mathématiques">
                            <option value="Physique">
                            <option value="Chimie">
                        </datalist>
                    </div>

                    <div class="colone">
                        <label for="telephone">Téléphone :</label>
                        <input type="text" placeholder="+225.......01" id="telephone" name="telephone" required>
                    </div>

                    <div class="colone">
                        <label for="adresse">Adresse :</label>
                        <input type="text" id="adresse" name="adresse" placeholder="Entrez votre adresse complète" required>
                    </div>

                    <div class="colone">
                        <label for="date_naissance">Date de naissance :</label>
                        <input type="date" id="date_naissance" name="date_naissance" required>
                    </div>

                    <div class="colone">
                        <label for="sexe">Sexe :</label>
                        <select id="sexe" name="sexe" required>
                            <option value="">-- Choisir --</option>
                            <option value="Masculin">Masculin</option>
                            <option value="Féminin">Féminin</option>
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
            });
        </script>

</body>
</html>
