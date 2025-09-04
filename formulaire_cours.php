<?php
require_once 'CONNECTIONBD.php';

$mode = 'ajout';
$id = null;
$cours = null;
$error = '';
$success = '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if (isset($_GET['action'])) {
        $mode = $_GET['action']; // 'voir', 'modifier', 'supprimer'
    } else {
        $mode = 'modifier';
    }
    // Charger les données du cours
    try {
        $stmt = $pdo->prepare("SELECT * FROM cours WHERE idCR = ?");
        $stmt->execute([$id]);
        $cours = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$cours) {
            $error = "Cours non trouvé";
        }
    } catch (PDOException $e) {
        $error = "Erreur lors du chargement : " . $e->getMessage();
    }
}

// Suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'supprimer') {
    try {
        $stmt = $pdo->prepare("DELETE FROM cours WHERE idCR = ?");
        $stmt->execute([$_POST['id']]);
        header('Location: Listescours2.php?success=suppression');
        exit;
    } catch (PDOException $e) {
        $error = "Erreur lors de la suppression : " . $e->getMessage();
    }
}

// Ajout ou modification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action'])) {
    try {
        if ($mode === 'modifier' && $id) {
            $stmt = $pdo->prepare("UPDATE cours SET nomCR = ?, volumehrCR = ?, creditsCR = ?, typeCR = ? WHERE idCR = ?");
            $stmt->execute([
                $_POST['nom'],
                $_POST['volume'],
                $_POST['credits'],
                $_POST['type'],
                $id
            ]);
            $success = "Cours modifié avec succès";
        } else {
            $stmt = $pdo->prepare("INSERT INTO cours (nomCR, volumehrCR, creditsCR, typeCR) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $_POST['nom'],
                $_POST['volume'],
                $_POST['credits'],
                $_POST['type']
            ]);
            header('Location: Listescours2.php?success=ajout');
            exit;
        }
    } catch (PDOException $e) {
        $error = "Erreur lors de l'enregistrement : " . $e->getMessage();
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
    <title><?php echo ucfirst($mode); ?> Cours</title>
    
     <!--LIENS-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,
        600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styleformulaires/Cour.css">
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
        select.form-control {
            height: 38px;
            padding-right: 30px;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }
        .required-field::after {
            content: " *";
            color: #e74a3b;
        }
        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
            font-size: 0.9em;
            padding: 6px 12px;
        }
        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2653d4;
        }
    </style>
    <link rel="stylesheet" href="styleformulaires/Cour.css">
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

<h1 class="title"><?php echo ucfirst($mode); ?> Cours</h1>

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
    <div class="top-buttons" style="display: flex; justify-content: flex-end; gap: 10px; margin-bottom: 20px;">
        <a href="Listescours2.php" class="btn btn-primary btn-sm"><i class="fas fa-arrow-left"></i> Retour</a>
    </div>
    <?php if ($mode === 'supprimer' && $cours): ?>
        <div class="alert alert-danger">
            <h5><i class="fas fa-exclamation-triangle"></i> Confirmation de suppression</h5>
            <p>Êtes-vous sûr de vouloir supprimer le cours suivant ?</p>
            <ul>
                <li><strong>Nom :</strong> <?php echo htmlspecialchars($cours['nomCR'] ?? ''); ?></li>
                <li><strong>Volume horaire :</strong> <?php echo htmlspecialchars($cours['volumehrCR'] ?? ''); ?></li>
                <li><strong>Crédits :</strong> <?php echo htmlspecialchars($cours['creditsCR'] ?? ''); ?></li>
                <li><strong>Type :</strong> <?php echo htmlspecialchars($cours['typeCR'] ?? ''); ?></li>
            </ul>
            <p class="text-danger"><strong>Cette action est irréversible !</strong></p>
        </div>
        <form method="post">
            <input type="hidden" name="action" value="supprimer">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Confirmer la suppression
            </button>
            <a href="Listescours2.php" class="btn btn-secondary">
                <i class="fas fa-times"></i> Annuler
            </a>
        </form>
    <?php else: ?>
    <form action="" method="post" class="needs-validation" novalidate>
        <?php if ($id): ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
        <?php endif; ?>
        <div class="colone">
            <label for="nom" class="required-field">Nom du cours</label>
            <input type="text" class="form-control" id="nom" name="nom" value="<?php echo htmlspecialchars($cours['nomCR'] ?? ''); ?>" <?php echo $mode === 'voir' ? 'readonly' : ''; ?> required>
        </div>
        <div class="colone">
            <label for="volume" class="required-field">Volume Horaire</label>
            <input type="number" class="form-control" id="volume" name="volume" value="<?php echo htmlspecialchars($cours['volumehrCR'] ?? ''); ?>" <?php echo $mode === 'voir' ? 'readonly' : ''; ?> required>
        </div>
        <div class="colone">
            <label for="credits" class="required-field">Crédits</label>
            <input type="number" class="form-control" id="credits" name="credits" value="<?php echo htmlspecialchars($cours['creditsCR'] ?? ''); ?>" <?php echo $mode === 'voir' ? 'readonly' : ''; ?> required>
        </div>
        <div class="colone">
            <label for="type" class="required-field">Type</label>
            <div class="input-group">
                <input type="text" class="form-control" id="type" name="type" list="typeList" value="<?php echo htmlspecialchars($cours['typeCR'] ?? ''); ?>" <?php echo $mode === 'voir' ? 'readonly' : ''; ?> required>
                <datalist id="typeList">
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

        <div class="colone button-container">
            <?php if ($mode === 'voir'): ?>
                <a href="?id=<?php echo $id; ?>&action=modifier" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Modifier
                </a>
                <a href="?id=<?php echo $id; ?>&action=supprimer" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Supprimer
                </a>
            <?php else: ?>
                <button type="submit" class="btn btn-success" style="width: 100%;">
                    <i class="fas fa-save"></i> <?php echo $mode === 'modifier' ? 'Modifier' : 'Enregistrer'; ?>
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
            // Validation du formulaire
            (function() {
                'use strict';
                window.addEventListener('load', function() {
                    var forms = document.getElementsByClassName('needs-validation');
                    var validation = Array.prototype.filter.call(forms, function(form) {
                        form.addEventListener('submit', function(event) {
                            if (form.checkValidity() === false) {
                                event.preventDefault();
                                event.stopPropagation();
                            }
                            form.classList.add('was-validated');
                        }, false);
                    });
                }, false);
            })();

            // Script pour faire disparaître les messages d'alerte après 3 secondes
            $(document).ready(function() {
                setTimeout(function() {
                    $('.alert').fadeOut('slow', function() { $(this).remove(); });
                }, 3000);
            });
        </script>
</body>
</html>