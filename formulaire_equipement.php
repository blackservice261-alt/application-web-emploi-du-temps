<?php
require_once 'CONNECTIONBD.php';

// Récupérer la liste des salles pour le select
$stmt = $pdo->query("SELECT idSL, nomSL FROM salle");
$salles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$mode = 'ajout';
$id = null;
$equipement = null;
$error = '';
$success = '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if (isset($_GET['action'])) {
        $mode = $_GET['action']; // 'voir', 'modifier', 'supprimer'
    } else {
        $mode = 'modifier';
    }
    // Charger les données de l'équipement
    try {
        $stmt = $pdo->prepare("SELECT * FROM equipement WHERE idEQ = ?");
        $stmt->execute([$id]);
        $equipement = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$equipement) {
            $error = "Équipement non trouvé";
        }
    } catch (PDOException $e) {
        $error = "Erreur lors du chargement : " . $e->getMessage();
    }
}

// Suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'supprimer') {
    try {
        $stmt = $pdo->prepare("DELETE FROM equipement WHERE idEQ = ?");
        $stmt->execute([$_POST['id']]);
        header('Location: Listesequipement2.php?success=suppression');
        exit;
    } catch (PDOException $e) {
        $error = "Erreur lors de la suppression : " . $e->getMessage();
    }
}

// Ajout ou modification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action'])) {
    try {
        if ($mode === 'modifier' && $id) {
            $stmt = $pdo->prepare("UPDATE equipement SET nomEQ = ?, typeEQ = ?, etatEQ = ?, idSL = ?, dateAQEQ = ? WHERE idEQ = ?");
            $stmt->execute([
                $_POST['nom'],
                $_POST['type'],
                $_POST['etat'],
                $_POST['salle'],
                $_POST['date'],
                $id
            ]);
            $success = "Équipement modifié avec succès";
        } else {
            $stmt = $pdo->prepare("INSERT INTO equipement (nomEQ, typeEQ, etatEQ, idSL, dateAQEQ) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $_POST['nom'],
                $_POST['type'],
                $_POST['etat'],
                $_POST['salle'],
                $_POST['date']
            ]);
            header("Location: Listesequipement2.php?success=ajout");
            exit();
        }
    } catch(PDOException $e) {
        $error = "Erreur lors de l'enregistrement : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo ucfirst($mode); ?> Équipement</title>
    
     <!--LIENS-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,
        600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styleformulaires/Equipement.css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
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

<h1 class="title"><?php echo ucfirst($mode); ?> Équipement</h1>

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
        <?php echo htmlspecialchars($success); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<div class="content">
    <a href="Listesequipement2.php" class="btn btn-primary btn-sm float-right"><i class="fas fa-arrow-left"></i> Retour</a>
    <?php if ($mode === 'supprimer' && $equipement): ?>
        <div class="alert alert-danger">
            <h5><i class="fas fa-exclamation-triangle"></i> Confirmation de suppression</h5>
            <p>Êtes-vous sûr de vouloir supprimer l'équipement suivant ?</p>
            <ul>
                <li><strong>Nom :</strong> <?php echo htmlspecialchars($equipement['nomEQ'] ?? ''); ?></li>
                <li><strong>Type :</strong> <?php echo htmlspecialchars($equipement['typeEQ'] ?? ''); ?></li>
                <li><strong>État :</strong> <?php echo htmlspecialchars($equipement['etatEQ'] ?? ''); ?></li>
                <li><strong>Salle :</strong> <?php echo htmlspecialchars($equipement['idSL'] ?? ''); ?></li>
                <li><strong>Date d'acquisition :</strong> <?php echo htmlspecialchars($equipement['dateAQEQ'] ?? ''); ?></li>
            </ul>
            <p class="text-danger"><strong>Cette action est irréversible !</strong></p>
        </div>
        <form method="post">
            <input type="hidden" name="action" value="supprimer">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Confirmer la suppression
            </button>
            <a href="Listesequipement2.php" class="btn btn-secondary">
                <i class="fas fa-times"></i> Annuler
            </a>
        </form>
    <?php else: ?>
    <form action="" method="post" class="needs-validation" novalidate>
            <?php if ($id): ?>
                <input type="hidden" name="id" value="<?php echo $id; ?>">
            <?php endif; ?>
            <div class="colone">
                <label for="nom">Nom : <span class="text-danger">*</span></label>
                <input type="text" id="nom" name="nom" class="form-control" value="<?php echo htmlspecialchars($equipement['nomEQ'] ?? ''); ?>" <?php echo $mode === 'voir' ? 'readonly' : ''; ?> required>
            </div>
            <div class="colone">
                <label for="type">Type : <span class="text-danger">*</span></label>
                <select id="type" name="type" class="form-control" <?php echo $mode === 'voir' ? 'disabled' : ''; ?> required>
                    <option value="">Sélectionnez un type</option>
                    <?php
                    $types = ["Projecteur", "Ordinateur", "Tableau", "Climatiseur", "Ventilateur", "Écran", "Imprimante", "Scanner", "Autre"];
                    foreach ($types as $type) {
                        $selected = ($equipement && $equipement['typeEQ'] === $type) ? 'selected' : '';
                        echo "<option value=\"$type\" $selected>$type</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="colone">
                <label for="etat">État : <span class="text-danger">*</span></label>
                <select id="etat" name="etat" class="form-control" <?php echo $mode === 'voir' ? 'disabled' : ''; ?> required>
                    <option value="">Sélectionnez un état</option>
                    <?php
                    $etats = ["Fonctionnel", "En panne", "En maintenance", "Hors service"];
                    foreach ($etats as $etat) {
                        $selected = ($equipement && $equipement['etatEQ'] === $etat) ? 'selected' : '';
                        echo "<option value=\"$etat\" $selected>$etat</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="colone">
                <label for="salle">Salle :</label>
                <select id="salle" name="salle" class="form-control" <?php echo $mode === 'voir' ? 'disabled' : ''; ?>>
                    <option value="">Sélectionnez une salle</option>
                    <?php foreach ($salles as $salle): ?>
                        <option value="<?php echo $salle['idSL']; ?>" <?php echo ($equipement && $equipement['idSL'] == $salle['idSL']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($salle['nomSL'] ?? ''); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="colone">
                <label for="date">Date d'acquisition : <span class="text-danger">*</span></label>
                <input type="date" id="date" name="date" class="form-control" value="<?php echo htmlspecialchars($equipement['dateAQEQ'] ?? ''); ?>" <?php echo $mode === 'voir' ? 'readonly' : ''; ?> required>
            </div>
            <div class="colone text-center">
                <?php if ($mode === 'voir'): ?>
                    <a href="?id=<?php echo $id; ?>&action=modifier" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="?id=<?php echo $id; ?>&action=supprimer" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Supprimer
                    </a>
                <?php else: ?>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> <?php echo $mode === 'modifier' ? 'Modifier' : 'Enregistrer'; ?>
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Réinitialiser
                    </button>
                <?php endif; ?>
            </div>
    </form>
    <?php endif; ?>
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