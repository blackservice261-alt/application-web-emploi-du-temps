<?php
require_once 'check_auth.php';
// Seuls les administrateurs peuvent accéder à cette page
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Ajouter un Compte</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container-fluid {
            padding: 2rem;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        
        .card-header {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            border: none;
            padding: 1.5rem;
        }
        
        .card-header h6 {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }
        
        .form-group label i {
            margin-right: 0.5rem;
            width: 20px;
            text-align: center;
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
            background: white;
        }
        
        .form-control.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
            background: #fff5f5;
        }
        
        .form-control.is-valid {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
            background: #f8fff9;
        }
        
        /* Style spécial pour les sélecteurs - garder l'apparence originale et la lisibilité */
        select.form-control,
        select.form-control option {
            color: #212529 !important;   /* Texte bien foncé */
            font-style: normal !important;
            font-weight: 500;
            background: #fff !important;
            opacity: 1 !important;
        }
        select.form-control option:first-child {
            color: #6c757d !important;   /* Gris pour l'option par défaut */
            font-style: italic !important;
            font-weight: 400;
        }
        
        select.form-control {
            min-height: 56px;
            font-size: 1.15rem;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }
        
        .btn {
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            box-shadow: 0 4px 15px rgba(78, 115, 223, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(78, 115, 223, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            color: #212529;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }
        
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }
        
        .field-error {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            font-weight: 500;
        }
        
        .field-error i {
            margin-right: 0.5rem;
        }
        
        .field-success {
            color: #28a745;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            font-weight: 500;
        }
        
        .field-success i {
            margin-right: 0.5rem;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }
        
        .h3 {
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            margin-bottom: 2rem;
        }
        
        .form-control::placeholder {
            color: #adb5bd;
            font-style: italic;
        }
        
        .input-group-text {
            background: #e9ecef;
            border: 2px solid #e9ecef;
            border-radius: 10px 0 0 10px;
            color: #6c757d;
        }
        
        .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }
        
        .btn-group {
            gap: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .container-fluid {
                padding: 1rem;
            }
            
            .card-body {
                padding: 1.5rem;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid">
            <h3 class="h3 mb-2 font-weight-bold text-primary">Ajouter un Compte</h3>
            <div class="card shadow mb-4">
                <div class="card-body">
                    <!-- Zone d'affichage des messages -->
                    <div id="message-container"></div>
                    
                    <form id="compteForm" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nom"><i class="fas fa-user"></i> Nom *</label>
                                    <input type="text" class="form-control" id="nom" name="nom" required 
                                           placeholder="Entrez le nom de l'utilisateur">
                                    <div class="invalid-feedback">
                                        Veuillez entrer le nom.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="prenom"><i class="fas fa-user-circle"></i> Prénom *</label>
                                    <input type="text" class="form-control" id="prenom" name="prenom" required 
                                           placeholder="Entrez le prénom de l'utilisateur">
                                    <div class="invalid-feedback">
                                        Veuillez entrer le prénom.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email"><i class="fas fa-envelope"></i> Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required 
                                           placeholder="exemple@domaine.com">
                                    <div class="invalid-feedback">
                                        Veuillez entrer une adresse email valide avec @.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contact"><i class="fas fa-address-book"></i> Contact</label>
                                    <input type="text" class="form-control" id="contact" name="contact" placeholder="Numéro ou email de contact">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="motDePasse"><i class="fas fa-lock"></i> Mot de passe *</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="motDePasse" name="motDePasse" required 
                                               placeholder="Min 6 caractères, 1 lettre, 1 caractère spécial">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="invalid-feedback">
                                        Le mot de passe doit contenir au moins 6 caractères, une lettre et un caractère spécial.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="confirm_motDePasse"><i class="fas fa-lock"></i> Confirmer le mot de passe *</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="confirm_motDePasse" name="confirm_motDePasse" required 
                                               placeholder="Répétez le mot de passe">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="toggleConfirmPassword" style="cursor: pointer;">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="invalid-feedback">
                                        Les mots de passe ne correspondent pas.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role"><i class="fas fa-user-tag"></i> Rôle *</label>
                                    <select class="form-control" id="role" name="role" required>
                                        <option value="">Sélectionner un rôle</option>
                                        <option value="admin">Administrateur</option>
                                        <option value="enseignant">Enseignant</option>
                                        <option value="etudiant">Étudiant</option>
                                        <option value="secretaire">Secrétaire</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Veuillez sélectionner un rôle.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="statut"><i class="fas fa-toggle-on"></i> Statut *</label>
                                    <select class="form-control" id="statut" name="statut" required>
                                        <option value="">Sélectionner un statut</option>
                                        <option value="actif">Actif</option>
                                        <option value="inactif">Inactif</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group text-right">
                            <button type="button" class="btn btn-warning" id="clearBtn">
                                <i class="fas fa-eraser"></i> Vider les champs
                            </button>
                            <a href="ListeComptesActifs.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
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
        $(document).ready(function() {
            // Variables pour suivre l'état de validation
            var formValid = false;
            var fieldStates = {};

        // Validation du formulaire
        (function() {
            'use strict';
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
        })();

            // Validation personnalisée du mot de passe
            function validatePassword(password) {
                // Au moins 6 caractères, une lettre et un caractère spécial
                var minLength = password.length >= 6;
                var hasLetter = /[a-zA-Z]/.test(password);
                var hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);
                
                return minLength && hasLetter && hasSpecial;
            }

            // Fonction pour valider un champ
            function validateField(fieldId, value, validationType) {
                var isValid = false;
                var errorMessage = '';
                
                switch(validationType) {
                    case 'required':
                        isValid = value.trim().length >= 2;
                        errorMessage = 'Ce champ est requis et doit contenir au moins 2 caractères.';
                        break;
                    case 'email':
                        isValid = value.includes('@') && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
                        errorMessage = 'L\'email doit contenir le symbole @ et être valide.';
                        break;
                    case 'password':
                        isValid = validatePassword(value);
                        errorMessage = 'Le mot de passe doit contenir au moins 6 caractères, une lettre et un caractère spécial.';
                        break;
                    case 'confirm_password':
                        var password = $('#motDePasse').val();
                        isValid = value === password && value.length > 0;
                        errorMessage = 'Les mots de passe ne correspondent pas.';
                        break;
                    case 'select':
                        isValid = value !== '';
                        errorMessage = 'Veuillez sélectionner une option.';
                        break;
                }
                
                return { isValid: isValid, errorMessage: errorMessage };
            }

            // Fonction pour mettre à jour l'apparence d'un champ
            function updateFieldAppearance(fieldId, isValid, errorMessage) {
                var $field = $('#' + fieldId);
                var $errorDiv = $field.siblings('.field-error');
                var $successDiv = $field.siblings('.field-success');
                
                // Supprimer les anciens messages
                $errorDiv.remove();
                $successDiv.remove();
                
                // Mettre à jour les classes CSS
                $field.removeClass('is-valid is-invalid');
                
                if (isValid) {
                    $field.addClass('is-valid');
                    if (errorMessage) {
                        $field.after('<div class="field-success"><i class="fas fa-check-circle"></i> Champ valide</div>');
                    }
            } else {
                    $field.addClass('is-invalid');
                    if (errorMessage) {
                        $field.after('<div class="field-error"><i class="fas fa-exclamation-circle"></i> ' + errorMessage + '</div>');
                    }
                }
                
                // Mettre à jour l'état du champ
                fieldStates[fieldId] = isValid;
                
                // Vérifier si tous les champs sont valides
                checkFormValidity();
            }

            // Fonction pour vérifier la validité globale du formulaire
            function checkFormValidity() {
                var requiredFields = ['nom', 'prenom', 'email', 'motDePasse', 'confirm_motDePasse', 'role', 'statut'];
                var allValid = true;
                
                for (var i = 0; i < requiredFields.length; i++) {
                    if (!fieldStates[requiredFields[i]]) {
                        allValid = false;
                        break;
                    }
                }
                
                formValid = allValid;
                $('#submitBtn').prop('disabled', !formValid);
            }

            // Validation en temps réel pour chaque champ
            $('#nom, #prenom').on('input', function() {
                var fieldId = $(this).attr('id');
                var value = $(this).val();
                var validation = validateField(fieldId, value, 'required');
                updateFieldAppearance(fieldId, validation.isValid, validation.errorMessage);
            });

            $('#email').on('input', function() {
                var fieldId = $(this).attr('id');
                var value = $(this).val();
                var validation = validateField(fieldId, value, 'email');
                updateFieldAppearance(fieldId, validation.isValid, validation.errorMessage);
            });

            $('#motDePasse').on('input', function() {
                var fieldId = $(this).attr('id');
                var value = $(this).val();
                var validation = validateField(fieldId, value, 'password');
                updateFieldAppearance(fieldId, validation.isValid, validation.errorMessage);
                
                // Re-valider la confirmation du mot de passe
                var confirmValue = $('#confirm_motDePasse').val();
                if (confirmValue) {
                    var confirmValidation = validateField('confirm_motDePasse', confirmValue, 'confirm_password');
                    updateFieldAppearance('confirm_motDePasse', confirmValidation.isValid, confirmValidation.errorMessage);
                }
            });

            $('#confirm_motDePasse').on('input', function() {
                var fieldId = $(this).attr('id');
                var value = $(this).val();
                var validation = validateField(fieldId, value, 'confirm_password');
                updateFieldAppearance(fieldId, validation.isValid, validation.errorMessage);
            });

            $('#role, #statut').on('change', function() {
                var fieldId = $(this).attr('id');
                var value = $(this).val();
                var validation = validateField(fieldId, value, 'select');
                updateFieldAppearance(fieldId, validation.isValid, validation.errorMessage);
            });

            // Fonctionnalité pour afficher/masquer les mots de passe
            $('#togglePassword').on('click', function() {
                var passwordField = $('#motDePasse');
                var icon = $(this).find('i');
                
                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
            
            $('#toggleConfirmPassword').on('click', function() {
                var passwordField = $('#confirm_motDePasse');
                var icon = $(this).find('i');
                
                if (passwordField.attr('type') === 'password') {
                    passwordField.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordField.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            // Bouton pour vider les champs
            $('#clearBtn').on('click', function() {
                $('#compteForm')[0].reset();
                $('#compteForm').removeClass('was-validated');
                
                // Réinitialiser l'apparence de tous les champs
                $('.form-control').removeClass('is-valid is-invalid');
                $('.field-error, .field-success').remove();
                
                // Réinitialiser les états
                fieldStates = {};
                formValid = false;
                $('#submitBtn').prop('disabled', true);
                
                // Effacer les messages
                $('#message-container').empty();
                
                // Réinitialiser les icônes des mots de passe
                $('#togglePassword i').removeClass('fa-eye-slash').addClass('fa-eye');
                $('#toggleConfirmPassword i').removeClass('fa-eye-slash').addClass('fa-eye');
                $('#motDePasse, #confirm_motDePasse').attr('type', 'password');
            });

            // Soumission AJAX du formulaire
            $('#compteForm').on('submit', function(e) {
                e.preventDefault();
                
                // Validation côté client
                if (!this.checkValidity() || !formValid) {
                    e.stopPropagation();
                    $(this).addClass('was-validated');
                    return;
                }

                // Désactiver le bouton de soumission
                $('#submitBtn').prop('disabled', true).text('Enregistrement...');

                // Récupération des données du formulaire
                var formData = new FormData(this);

                // Envoi AJAX
                $.ajax({
                    url: 'traitement_compte.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            showMessage('success', response.message);
                            setTimeout(function() {
                                window.location.href = response.redirect || 'ListeComptesActifs.php';
                            }, 1500);
                        } else {
                            showMessage('danger', response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        showMessage('danger', 'Erreur lors de la communication avec le serveur: ' + error);
                    },
                    complete: function() {
                        // Réactiver le bouton de soumission seulement si le formulaire est valide
                        $('#submitBtn').prop('disabled', !formValid).text('Enregistrer');
                    }
                });
            });

            // Fonction pour afficher les messages
            function showMessage(type, message) {
                var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
                var icon = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle';
                var html = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                          '<i class="' + icon + '" style="margin-right: 0.5rem;"></i>' +
                          message +
                          '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                          '<span aria-hidden="true">&times;</span>' +
                          '</button>' +
                          '</div>';
                
                $('#message-container').html(html);
                
                // Faire disparaître le message après 5 secondes
            setTimeout(function() {
                    $('.alert').fadeOut('slow', function() { 
                        $(this).remove(); 
                    });
                }, 5000);
            }
        });
    </script>
</body>
</html> 