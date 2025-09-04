<?php
require_once 'CONNECTIONBD.php';
include('config_admin_smtp.php');

session_start();

// Vérifier que l'utilisateur est connecté et est un administrateur
if (!isset($_SESSION['user_email']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: bienvenue.php');
    exit();
}

$message = '';
$error = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $smtpPassword = $_POST['smtp_password'] ?? '';
    
    if (empty($smtpPassword)) {
        $error = 'Le mot de passe SMTP est requis.';
    } else {
        // Ajouter la colonne si elle n'existe pas
        ajouterColonneSMTPPassword($pdo);
        
        // Configurer le mot de passe SMTP
        if (configurerSMTPAdmin($pdo, $_SESSION['user_email'], $smtpPassword)) {
            $message = 'Configuration SMTP mise à jour avec succès !';
        } else {
            $error = 'Erreur lors de la mise à jour de la configuration SMTP.';
        }
    }
}

// Récupérer la configuration actuelle
$smtpConfig = getAdminSMTPConfig($pdo);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuration SMTP - Administrateur</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include 'menu.php'; ?>
        
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Configuration SMTP</h1>
                        <a href="tableau_de_bord.php" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour au tableau de bord
                        </a>
                    </div>

                    <?php if ($message): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                            <button type="button" class="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                            <button type="button" class="close" data-dismiss="alert">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-envelope"></i> Configuration des paramètres SMTP
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <form method="POST">
                                        <div class="form-group">
                                            <label for="email">Email de l'administrateur</label>
                                            <input type="email" class="form-control" id="email" 
                                                   value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>" 
                                                   readonly>
                                            <small class="form-text text-muted">
                                                Cet email sera utilisé comme expéditeur pour les notifications.
                                            </small>
                                        </div>

                                        <div class="form-group">
                                            <label for="smtp_password">Mot de passe d'application Gmail</label>
                                            <input type="password" class="form-control" id="smtp_password" 
                                                   name="smtp_password" required 
                                                   value="<?php echo $smtpConfig ? htmlspecialchars($smtpConfig['smtp_password']) : ''; ?>">
                                            <small class="form-text text-muted">
                                                <strong>Important :</strong> Ce n'est pas votre mot de passe Gmail normal, 
                                                mais un mot de passe d'application spécifique.
                                            </small>
                                        </div>

                                        <div class="alert alert-info">
                                            <h6><i class="fas fa-info-circle"></i> Comment obtenir un mot de passe d'application Gmail :</h6>
                                            <ol>
                                                <li>Allez sur <a href="https://myaccount.google.com/" target="_blank">Mon compte Google</a></li>
                                                <li>Activez l'authentification à 2 facteurs si ce n'est pas déjà fait</li>
                                                <li>Allez dans "Sécurité" → "Mots de passe d'application"</li>
                                                <li>Générez un nouveau mot de passe d'application pour "Mail"</li>
                                                <li>Copiez ce mot de passe et collez-le dans le champ ci-dessus</li>
                                            </ol>
                                        </div>

                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Enregistrer la configuration
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-cog"></i> Paramètres actuels
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Serveur SMTP :</strong> smtp.gmail.com
                                    </div>
                                    <div class="mb-3">
                                        <strong>Port :</strong> 587
                                    </div>
                                    <div class="mb-3">
                                        <strong>Chiffrement :</strong> TLS
                                    </div>
                                    <div class="mb-3">
                                        <strong>Nom d'utilisateur :</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Expéditeur :</strong> <?php echo htmlspecialchars($_SESSION['user_nom'] . ' ' . $_SESSION['user_prenom']); ?>
                                    </div>
                                </div>
                            </div>

                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-warning">
                                        <i class="fas fa-exclamation-triangle"></i> Test de configuration
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <p>Pour tester votre configuration, publiez une nouvelle séance. 
                                    Un email de notification sera envoyé automatiquement.</p>
                                    <a href="ajouter_seance.php" class="btn btn-warning btn-sm">
                                        <i class="fas fa-plus"></i> Publier une séance de test
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
</body>
</html>
