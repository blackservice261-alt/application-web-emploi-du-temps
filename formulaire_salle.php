<?php
require_once 'CONNECTIONBD.php';

// Récupérer la liste des campus pour le select
$stmt = $pdo->query("SELECT idCP, nomCP FROM campus");
$campus = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nomSL = $_POST['nomSL'];
        $batimentSL = $_POST['batimentSL'];
        $capaciteSL = $_POST['capaciteSL'];
        $typeSL = $_POST['typeSL'];
        $idCP = $_POST['idCP'];
        
        // Insérer la nouvelle salle
        $stmt = $pdo->prepare("INSERT INTO salle (nomSL, batimentSL, capaciteSL, typeSL, idCP) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nomSL, $batimentSL, $capaciteSL, $typeSL, $idCP]);
        
        header('Location: Listessalles2.php?success=1');
        exit;
        
    } catch (PDOException $e) {
        $error = "Erreur: " . $e->getMessage();
    }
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
    <meta charset="UTF-8">
    <title>Formulaire Salle</title>
    
    <!--LIENS-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styleformulaires/Salle.css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styleformulaires/formulaire_salle.css">
</head>
<body>
    <div id="wrapper">
        <!--LE MENU-->
        <?php include('menu.php'); ?>
        <div class="body1">
            <div class="container-fluid">
                <header>
                    <img src="styleformulaires\img_upci/logo_upci.png" alt="Logo établissement" class="logo">
                </header>

                <h1 class="title">Formulaire Salle</h1>

                <?php if (isset($success)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $success; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $error; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <div class="content">
                    <a href="Listessalles2.php" class="btn btn-primary btn-sm float-right"><i class="fas fa-arrow-left"></i> Retour</a>
                    <form action="" method="post" class="needs-validation" novalidate>
                        <div class="colone">
                            <label for="nomSL">Nom : <span class="text-danger">*</span></label>
                            <input type="text" id="nomSL" name="nomSL" class="form-control" required>
                        </div>
                        <div class="colone">
                            <label for="batimentSL">Bâtiment : <span class="text-danger">*</span></label>
                            <input type="text" id="batimentSL" name="batimentSL" class="form-control" required>
                        </div>
                        <div class="colone">
                            <label for="typeSL">Type : <span class="text-danger">*</span></label>
                            <select id="typeSL" name="typeSL" class="form-control" required>
                                <option value="">Sélectionnez un type</option>
                                <option value="Amphithéâtre">Amphithéâtre</option>
                                <option value="Salle de cours">Salle de cours</option>
                                <option value="Laboratoire">Laboratoire</option>
                                <option value="Salle informatique">Salle informatique</option>
                            </select>
                        </div>
                        <div class="colone">
                            <label for="idCP">Campus : <span class="text-danger">*</span></label>
                            <select id="idCP" name="idCP" class="form-control" required>
                                <option value="">Sélectionnez un campus</option>
                                <?php foreach ($campus as $c): ?>
                                    <option value="<?php echo $c['idCP']; ?>"><?php echo htmlspecialchars($c['nomCP'] ?? ''); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="colone">
                            <label for="capaciteSL">Capacité : <span class="text-danger">*</span></label>
                            <input type="number" id="capaciteSL" name="capaciteSL" class="form-control" required min="1">
                        </div>
                        <div class="colone text-center">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Réinitialiser
                            </button>
                        </div>
                    </form>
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