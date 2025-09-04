<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Détails du Compte</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid">
            <h3 class="h3 mb-2 font-weight-bold text-primary">Détails du Compte</h3>
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du Compte</h6>
                    <div>
                        <a href="modifier_compte.php?id=<?php echo $_GET['id']; ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="ListeComptesActifs.php" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php
                    // Ici, vous devrez ajouter la connexion à la base de données et récupérer les informations du compte
                    // Pour l'exemple, nous utilisons des données statiques
                    $compte = [
                        'id' => $_GET['id'],
                        'username' => 'admin.user',
                        'email' => 'admin@example.com',
                        'type_compte' => 'Administrateur',
                        'statut' => 'Actif',
                        'date_creation' => '2024-03-20',
                        'derniere_connexion' => '2024-03-21 14:30',
                        'description' => 'Compte administrateur principal'
                    ];
                    ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Nom d'utilisateur</label>
                                <p><?php echo htmlspecialchars($compte['username']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Email</label>
                                <p><?php echo htmlspecialchars($compte['email']); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Type de compte</label>
                                <p><?php echo htmlspecialchars($compte['type_compte']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Statut</label>
                                <p>
                                    <span class="badge badge-<?php echo $compte['statut'] == 'Actif' ? 'success' : 'danger'; ?>">
                                        <?php echo htmlspecialchars($compte['statut']); ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Date de création</label>
                                <p><?php echo htmlspecialchars($compte['date_creation']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Dernière connexion</label>
                                <p><?php echo htmlspecialchars($compte['derniere_connexion']); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Description</label>
                        <p><?php echo nl2br(htmlspecialchars($compte['description'])); ?></p>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Actions</label>
                        <div class="mt-2">
                            <button class="btn btn-info btn-sm" onclick="resetPassword(<?php echo $compte['id']; ?>)">
                                <i class="fas fa-key"></i> Réinitialiser le mot de passe
                            </button>
                            <button class="btn btn-warning btn-sm" onclick="toggleStatus(<?php echo $compte['id']; ?>)">
                                <i class="fas fa-power-off"></i> Changer le statut
                            </button>
                            <a href="supprimer_compte.php?id=<?php echo $compte['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce compte ?');">
                                <i class="fas fa-trash"></i> Supprimer
                            </a>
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
    <script>
        function resetPassword(id) {
            if(confirm('Voulez-vous réinitialiser le mot de passe de ce compte ?')) {
                // Ajoutez ici la logique de réinitialisation du mot de passe
                alert('Mot de passe réinitialisé avec succès !');
            }
        }

        function toggleStatus(id) {
            if(confirm('Voulez-vous changer le statut de ce compte ?')) {
                // Ajoutez ici la logique de changement de statut
                alert('Statut modifié avec succès !');
            }
        }
    </script>
</body>
</html> 