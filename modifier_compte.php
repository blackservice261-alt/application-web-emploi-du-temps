<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Modifier un Compte</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid">
            <h3 class="h3 mb-2 font-weight-bold text-primary">Modifier un Compte</h3>
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Informations du Compte</h6>
                    <a href="ListeComptesActifs.php" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
                <div class="card-body">
                    <?php
                    // Ici, vous devrez ajouter la connexion à la base de données et récupérer les informations du compte
                    // Pour l'exemple, nous utilisons des données statiques
                    $compte = [
                        'id' => $_GET['id'],
                        'username' => 'admin.user',
                        'email' => 'admin@example.com',
                        'type_compte' => 'admin',
                        'statut' => 'actif',
                        'description' => 'Compte administrateur principal'
                    ];
                    ?>
                    <form action="traitement_modification_compte.php" method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="id" value="<?php echo $compte['id']; ?>">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username">Nom d'utilisateur *</label>
                                    <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($compte['username']); ?>" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer un nom d'utilisateur.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($compte['email']); ?>" required>
                                    <div class="invalid-feedback">
                                        Veuillez entrer une adresse email valide.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="type_compte">Type de compte *</label>
                                    <select class="form-control" id="type_compte" name="type_compte" required>
                                        <option value="">Sélectionner un type</option>
                                        <option value="admin" <?php echo $compte['type_compte'] == 'admin' ? 'selected' : ''; ?>>Administrateur</option>
                                        <option value="enseignant" <?php echo $compte['type_compte'] == 'enseignant' ? 'selected' : ''; ?>>Enseignant</option>
                                        <option value="etudiant" <?php echo $compte['type_compte'] == 'etudiant' ? 'selected' : ''; ?>>Étudiant</option>
                                        <option value="secretaire" <?php echo $compte['type_compte'] == 'secretaire' ? 'selected' : ''; ?>>Secrétaire</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Veuillez sélectionner un type de compte.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="statut">Statut *</label>
                                    <select class="form-control" id="statut" name="statut" required>
                                        <option value="actif" <?php echo $compte['statut'] == 'actif' ? 'selected' : ''; ?>>Actif</option>
                                        <option value="inactif" <?php echo $compte['statut'] == 'inactif' ? 'selected' : ''; ?>>Inactif</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($compte['description']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="change_password" name="change_password">
                                <label class="custom-control-label" for="change_password">Changer le mot de passe</label>
                            </div>
                        </div>

                        <div id="password_fields" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="new_password">Nouveau mot de passe</label>
                                        <input type="password" class="form-control" id="new_password" name="new_password">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="confirm_password">Confirmer le mot de passe</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group text-right">
                            <a href="ListeComptesActifs.php" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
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

        // Afficher/masquer les champs de mot de passe
        document.getElementById('change_password').addEventListener('change', function() {
            var passwordFields = document.getElementById('password_fields');
            passwordFields.style.display = this.checked ? 'block' : 'none';
            
            var newPassword = document.getElementById('new_password');
            var confirmPassword = document.getElementById('confirm_password');
            
            if (this.checked) {
                newPassword.setAttribute('required', '');
                confirmPassword.setAttribute('required', '');
            } else {
                newPassword.removeAttribute('required');
                confirmPassword.removeAttribute('required');
            }
        });

        // Vérification de la correspondance des mots de passe
        document.getElementById('confirm_password').addEventListener('input', function() {
            if (this.value !== document.getElementById('new_password').value) {
                this.setCustomValidity('Les mots de passe ne correspondent pas');
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
</body>
</html> 