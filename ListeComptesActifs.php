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
    <title>Gestion des Comptes Actifs</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/listesetudiants-custom.css" rel="stylesheet">
    <link href="css/bootstrap5-compat.css" rel="stylesheet">
    <link href="css/modal-fix.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <style>
        .action-btns {
            display: flex;
            gap: 5px;
        }
        #stats-comptes-row .card {
            min-height: 80px;
            background: linear-gradient(90deg, #f8fafc 0%, #f1f5f9 100%);
        }
        #stats-comptes-row .badge {
            font-size: 1.2rem;
            border-radius: 1rem;
        }
        @media (max-width: 767.98px) {
            #stats-comptes-row .card-body {
                padding: 0.7rem 0.2rem;
            }
        }
        .badge {
            padding: 8px 12px;
            border-radius: 4px;
        }
        .badge-success {
            background-color: #28a745;
        }
        .badge-warning {
            background-color: #ffc107;
        }
        .badge-danger {
            background-color: #dc3545;
        }
        .modal-lg {
            max-width: 900px;
        }
        .modal-content {
            border-radius: 1rem;
        }
        .modal-header {
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }
        .modal-footer {
            border-bottom-left-radius: 1rem;
            border-bottom-right-radius: 1rem;
        }
        .password-field {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
            z-index: 10;
            padding: 5px;
        }
        .password-field input {
            padding-right: 35px;
        }
        .password-strength {
            height: 4px;
            margin-top: 5px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }
        .password-strength.weak { background-color: #dc3545; width: 33%; }
        .password-strength.medium { background-color: #ffc107; width: 66%; }
        .password-strength.strong { background-color: #28a745; width: 100%; }
        .password-requirements {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 5px;
        }
        .password-requirements ul {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }
        .password-requirements li {
            margin-bottom: 2px;
        }
        .password-requirements li.valid {
            color: #28a745;
        }
        .password-requirements li.valid::before {
            content: "✓";
            margin-right: 5px;
        }
        .password-requirements li.invalid {
            color: #dc3545;
        }
        .password-requirements li.invalid::before {
            content: "×";
            margin-right: 5px;
        }
        @media (max-width: 767.98px) {
            .modal-lg {
                max-width: 98vw;
            }
            .modal-content {
                padding: 0.5rem;
            }
            .modal-body, .modal-footer, .modal-header {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            .form-group label {
                font-size: 1rem;
            }
            .form-control, .form-control-plaintext {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php include('menu.php'); ?>
        <div class="container-fluid"> 
            <h3 class="h3 mb-2 font-weight-bold text-primary">Gestion des Comptes</h3>
            <!-- Bloc Statistiques Comptes -->
            <div class="row mb-3" id="stats-comptes-row">
                <div class="col-12 col-md-4 mb-2 mb-md-0">
                    <div class="card shadow-sm border-0 rounded text-center">
                        <div class="card-body py-2">
                            <span class="h5 font-weight-bold">Actifs</span><br>
                            <span class="badge badge-success px-3 py-2" id="nb-actifs">0</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-2 mb-md-0">
                    <div class="card shadow-sm border-0 rounded text-center">
                        <div class="card-body py-2">
                            <span class="h5 font-weight-bold">Inactifs</span><br>
                            <span class="badge badge-danger px-3 py-2" id="nb-inactifs">0</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card shadow-sm border-0 rounded text-center">
                        <div class="card-body py-2">
                            <span class="h5 font-weight-bold">Total</span><br>
                            <span class="badge badge-primary px-3 py-2" id="nb-total">0</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <a href="formulaire_compte.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Crée Un Nouveau Compte</a>
                    </div>
                </div>
                <div class="card-body my-table">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered shadow rounded" id="dataTable" width="100%" cellspacing="0" style="background:#fff;">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Nom d'utilisateur</th>
                                    <th>Type de Compte</th>
                                    <th>Statut</th>
                                    <th>Date de Création</th>
                                    <th>Dernière Connexion</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Les données seront chargées dynamiquement via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal Voir Compte -->
            <div class="modal fade" id="voirCompteModal" tabindex="-1" role="dialog" aria-labelledby="voirCompteModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content shadow rounded">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="voirCompteModalLabel"><i class="fas fa-user-circle mr-2"></i>Détails du Compte</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold"><i class="fas fa-user mr-1"></i>Nom d'utilisateur</label>
                                        <div class="form-control-plaintext" id="voir-username"></div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold"><i class="fas fa-envelope mr-1"></i>Email</label>
                                        <div class="form-control-plaintext" id="voir-email"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold"><i class="fas fa-user-tag mr-1"></i>Type de compte</label>
                                        <div class="form-control-plaintext" id="voir-type"></div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold"><i class="fas fa-toggle-on mr-1"></i>Statut</label>
                                        <div class="form-control-plaintext" id="voir-statut"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold"><i class="fas fa-calendar-plus mr-1"></i>Date de création</label>
                                        <div class="form-control-plaintext" id="voir-date-creation"></div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold"><i class="fas fa-calendar-check mr-1"></i>Dernière connexion</label>
                                        <div class="form-control-plaintext" id="voir-derniere-connexion"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold"><i class="fas fa-phone mr-1"></i>Contact</label>
                                        <div class="form-control-plaintext" id="voir-contact"></div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold"><i class="fas fa-info-circle mr-1"></i>Description</label>
                                        <div class="form-control-plaintext" id="voir-description"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary rounded-pill" data-dismiss="modal"><i class="fas fa-times mr-1"></i>Fermer</button>
                            <button type="button" class="btn btn-warning rounded-pill" onclick="modifierCompte(currentCompteId)"><i class="fas fa-edit mr-1"></i>Modifier</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Modifier Compte -->
            <div class="modal fade" id="modifierCompteModal" tabindex="-1" role="dialog" aria-labelledby="modifierCompteModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content shadow rounded">
                        <div class="modal-header bg-warning text-dark">
                            <h5 class="modal-title" id="modifierCompteModalLabel"><i class="fas fa-edit mr-2"></i>Modifier le Compte</h5>
                            <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="modifierCompteForm" class="needs-validation" novalidate>
                                <input type="hidden" id="modifier-id" name="id">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="modifier-username"><i class="fas fa-user mr-1"></i>Nom d'utilisateur *</label>
                                            <input type="text" class="form-control rounded-pill" id="modifier-username" name="username" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="modifier-email"><i class="fas fa-envelope mr-1"></i>Email *</label>
                                            <input type="email" class="form-control rounded-pill" id="modifier-email" name="email" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="modifier-contact"><i class="fas fa-phone mr-1"></i>Contact</label>
                                            <input type="text" class="form-control rounded-pill" id="modifier-contact" name="contact" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="modifier-type"><i class="fas fa-user-tag mr-1"></i>Type de compte *</label>
                                            <select class="form-control rounded-pill" id="modifier-type" name="type_compte" required>
                                                <option value="admin">Administrateur</option>
                                                <option value="enseignant">Enseignant</option>
                                                <option value="etudiant">Étudiant</option>
                                                <option value="secretaire">Secrétaire</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-group">
                                            <label for="modifier-statut"><i class="fas fa-toggle-on mr-1"></i>Statut *</label>
                                            <select class="form-control rounded-pill" id="modifier-statut" name="statut" required>
                                                <option value="actif">Actif</option>
                                                <option value="inactif">Inactif</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary rounded-pill" data-dismiss="modal"><i class="fas fa-times mr-1"></i>Annuler</button>
                            <button type="button" class="btn btn-primary rounded-pill" onclick="sauvegarderModifications()"><i class="fas fa-save mr-1"></i>Enregistrer</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Confirmation Suppression -->
            <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content shadow rounded">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="confirmDeleteModalLabel"><i class="fas fa-exclamation-triangle mr-2"></i>Confirmation de suppression</h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body text-center">
                            <p class="mb-3"><i class="fas fa-trash fa-3x text-danger mb-2"></i></p>
                            <p id="deleteModalText">Êtes-vous sûr de vouloir supprimer ce compte ?<br><span class="text-danger font-weight-bold">Cette action est irréversible.</span></p>
                        </div>
                        <div class="modal-footer bg-light justify-content-center">
                            <button type="button" class="btn btn-secondary rounded-pill" data-dismiss="modal"><i class="fas fa-times mr-1"></i>Annuler</button>
                            <button type="button" class="btn btn-danger rounded-pill" id="confirmDeleteBtn"><i class="fas fa-trash mr-1"></i>Supprimer</button>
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
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script>
// Variables globales
let currentCompteId = null;

// Fonction pour afficher des notifications professionnelles
function showNotification(title, message, type) {
    var alertClass = 'alert-' + (type === 'success' ? 'success' : type === 'error' ? 'danger' : type === 'warning' ? 'warning' : 'info');
    var iconClass = type === 'success' ? 'fas fa-check-circle' : type === 'error' ? 'fas fa-exclamation-circle' : type === 'warning' ? 'fas fa-exclamation-triangle' : 'fas fa-info-circle';
    
    var notification = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">' +
        '<i class="' + iconClass + '"></i> ' +
        '<strong>' + title + '</strong><br>' + message +
        '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
        '<span aria-hidden="true">&times;</span>' +
        '</button>' +
        '</div>';
    
    $('.alert').remove();
    $('body').append(notification);
    
    setTimeout(function() {
        $('.alert').fadeOut();
    }, 5000);
}

// Initialisation DataTable (optimisée pour la performance)
function initDataTable() {
    if ($.fn.DataTable.isDataTable('#dataTable')) {
        $('#dataTable').DataTable().destroy();
    }
    
    $('#dataTable').DataTable({
        destroy: true,
        language: {
            "sProcessing": "Traitement en cours...",
            "sSearch": "Rechercher&nbsp;:",
            "sLengthMenu": "Afficher _MENU_ &eacute;l&eacute;ments",
            "sInfo": "Affichage de l'&eacute;l&eacute;ment _START_ &agrave; _END_ sur _TOTAL_ &eacute;l&eacute;ments",
            "sInfoEmpty": "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ment",
            "sInfoFiltered": "(filtr&eacute; de _MAX_ &eacute;l&eacute;ments au total)",
            "sInfoPostFix": "",
            "sLoadingRecords": "Chargement en cours...",
            "sZeroRecords": "Aucun &eacute;l&eacute;ment &agrave; afficher",
            "sEmptyTable": "Aucune donn&eacute;e disponible dans le tableau",
            "oPaginate": {
                "sFirst": "Premier",
                "sPrevious": "Pr&eacute;c&eacute;dent",
                "sNext": "Suivant",
                "sLast": "Dernier"
            },
            "oAria": {
                "sSortAscending": ": activer pour trier la colonne par ordre croissant",
                "sSortDescending": ": activer pour trier la colonne par ordre d&eacute;croissant"
            }
        },
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "Tous"]],
        "order": [[0, "asc"]],
        "columnDefs": [
            { "orderable": false, "targets": [6] }
        ],
        "dom": "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
               "<'row'<'col-sm-12'tr>>" +
               "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        "processing": false,
        "deferRender": true,
        "drawCallback": function() {
            // Pas besoin de réinitialiser les boutons car on utilise la délégation d'événements
        }
    });
}

// Initialisation des boutons d'action (optimisée)
function initActionButtons() {
    // Supprimer tous les événements existants pour éviter les doublons
    $(document).off('click', '.voir-btn, .modifier-btn, .supprimer-btn');
    
    // Utiliser la délégation d'événements pour les boutons qui peuvent être recréés par DataTables
    $(document).on('click', '.voir-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var id = $(this).data('id');
        
        // Afficher un indicateur de chargement
        var $btn = $(this);
        var originalText = $btn.html();
        $btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
        
        $.ajax({
            url: 'api_comptes.php',
            type: 'GET',
            data: { id: id },
            dataType: 'json',
            success: function(data) {
                if (data.success && data.comptes && data.comptes.length > 0) {
                    var compte = data.comptes[0];
                    
                    // Définir l'ID du compte actuel pour le bouton "Modifier" dans le modal
                    currentCompteId = compte.idUtilisateur;
                    
                    $('#voir-username').text(compte.nom + ' ' + compte.prenom);
                    $('#voir-email').text(compte.email);
                    $('#voir-type').text((compte.role ? compte.role : "-").charAt(0).toUpperCase() + (compte.role ? compte.role : "-").slice(1));
                    $('#voir-statut').html('<span class="badge ' + (compte.statut === 'actif' ? 'badge-success' : 'badge-danger') + '">' + (compte.statut ? compte.statut : "-").charAt(0).toUpperCase() + (compte.statut ? compte.statut : "-").slice(1) + '</span>');
                    $('#voir-date-creation').text(compte.date_creation ? new Date(compte.date_creation).toLocaleDateString('fr-FR') : '');
                    $('#voir-derniere-connexion').text(compte.dernier_acces ? new Date(compte.dernier_acces).toLocaleDateString('fr-FR') : '');
                    $('#voir-contact').text(compte.telephone || 'Non renseigné');
                    $('#voir-description').text(compte.description || 'Aucune description');
                    
                    $('#voirCompteModal').modal('show');
                    $btn.html(originalText).prop('disabled', false);
                } else {
                    showNotification('Compte introuvable', 'Le compte demandé n\'a pas été trouvé dans la base de données.', 'error');
                    $btn.html(originalText).prop('disabled', false);
                }
            },
            error: function(xhr, status, error) {
                showNotification('Erreur de chargement', 'Impossible de charger les détails du compte. Veuillez réessayer.', 'error');
                $btn.html(originalText).prop('disabled', false);
            }
        });
    });
    
    // Supprimer
    $(document).on('click', '.supprimer-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var id = $(this).data('id');
        var nom = $(this).closest('tr').find('td:eq(0)').text();
        var role = $(this).closest('tr').find('td:eq(1)').text();
        // Empêcher la suppression des administrateurs côté client aussi
        if (role.toLowerCase().includes('admin')) {
            showNotification('Suppression impossible', 'Les comptes administrateur ne peuvent pas être supprimés.', 'warning');
            return;
        }
        // Remplir le texte du modal
        $('#deleteModalText').html('Êtes-vous sûr de vouloir supprimer le compte de <span class="font-weight-bold">"' + nom + '"</span> ?<br><span class="text-danger font-weight-bold">Cette action est irréversible.</span>');
        // Stocker l'ID à supprimer sur le bouton de confirmation
        $('#confirmDeleteBtn').data('id', id);
        // Afficher le modal de confirmation
        $('#confirmDeleteModal').modal('show');
    });

    // Gestion du bouton de confirmation dans le modal
    $(document).off('click', '#confirmDeleteBtn').on('click', '#confirmDeleteBtn', function() {
        var id = $(this).data('id');
        var $btn = $(this);
        var originalText = $btn.html();
        $btn.html('<i class="fas fa-spinner fa-spin"></i> Suppression...').prop('disabled', true);
        $.ajax({
            url: 'api_comptes.php',
            type: 'DELETE',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showNotification('Suppression réussie', 'Le compte a été supprimé avec succès.', 'success');
                    $('#confirmDeleteModal').modal('hide');
                    chargerComptes();
                } else {
                    showNotification('Erreur de suppression', response.message || 'Une erreur est survenue lors de la suppression.', 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotification('Erreur de suppression', 'Impossible de supprimer le compte. Veuillez réessayer.', 'error');
            },
            complete: function() {
                $btn.html(originalText).prop('disabled', false);
            }
        });
    });
    
    // Modifier
    $(document).on('click', '.modifier-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var id = $(this).data('id');
        
        // Afficher un indicateur de chargement
        var $btn = $(this);
        var originalText = $btn.html();
        $btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
        
        $.ajax({
            url: 'api_comptes.php',
            type: 'GET',
            data: { id: id },
            dataType: 'json',
            success: function(data) {
                if (data.success && data.comptes && data.comptes.length > 0) {
                    var compte = data.comptes[0];
                    $('#modifier-id').val(compte.idUtilisateur);
                    $('#modifier-username').val(compte.nom + ' ' + compte.prenom);
                    $('#modifier-email').val(compte.email);
                    $('#modifier-contact').val(compte.telephone || '');
                    $('#modifier-type').val(compte.role);
                    $('#modifier-statut').val(compte.statut);
                    
                    $('#modifierCompteModal').modal('show');
                    $btn.html(originalText).prop('disabled', false);
                } else {
                    showNotification('Compte introuvable', 'Le compte demandé n\'a pas été trouvé dans la base de données.', 'error');
                    $btn.html(originalText).prop('disabled', false);
                }
            },
            error: function(xhr, status, error) {
                showNotification('Erreur de chargement', 'Impossible de charger les détails du compte. Veuillez réessayer.', 'error');
                $btn.html(originalText).prop('disabled', false);
            }
        });
    });
}

// Initialisation au chargement de la page
$(document).ready(function() {
    // Gestion des modals pour éviter les problèmes de focus
    $('#voirCompteModal, #modifierCompteModal, #confirmDeleteModal').on('show.bs.modal', function() {
        // Sauvegarder l'élément qui avait le focus
        $(this).data('previousFocus', document.activeElement);
    }).on('hidden.bs.modal', function() {
        // Restaurer le focus sur l'élément précédent
        var previousFocus = $(this).data('previousFocus');
        if (previousFocus && previousFocus.focus) {
            previousFocus.focus();
        }
    });
    
    // Initialiser les boutons d'action une seule fois au démarrage
    initActionButtons();
    
    // Soumission du formulaire de modification
    $('#modifierCompteForm').on('submit', function(e) {
        e.preventDefault();
        
        var id = $('#modifier-id').val();
        var nomPrenom = $('#modifier-username').val().split(' ');
        var nom = nomPrenom[0] || '';
        var prenom = nomPrenom.slice(1).join(' ') || '';
        var email = $('#modifier-email').val();
        var contact = $('#modifier-contact').val();
        var role = $('#modifier-type').val();
        var statut = $('#modifier-statut').val();
        
        var data = {
            id: id,
            nom: nom,
            prenom: prenom,
            email: email,
            contact: contact,
            role: role,
            statut: statut
        };
        

        
        // Afficher un indicateur de chargement
        var $submitBtn = $('#modifierCompteModal .btn-primary');
        var originalText = $submitBtn.text();
        $submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Enregistrement...').prop('disabled', true);
        
        $.ajax({
            url: 'api_comptes.php',
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showNotification('Modification réussie', 'Les informations du compte ont été mises à jour avec succès.', 'success');
                    $('#modifierCompteModal').modal('hide');
                    chargerComptes();
                } else {
                    showNotification('Erreur de modification', response.message || 'Une erreur est survenue lors de la modification du compte.', 'error');
                }
            },
            error: function(xhr, status, error) {
                showNotification('Erreur de modification', 'Impossible de modifier le compte. Veuillez vérifier vos données et réessayer.', 'error');
            },
            complete: function() {
                $submitBtn.text(originalText).prop('disabled', false);
            }
        });
    });

    // Charger et initialiser la table au chargement
    chargerComptes();
    
    // Auto-refresh toutes les 30 secondes
    setInterval(function() {
        if (!$('#voirCompteModal').hasClass('show') && !$('#modifierCompteModal').hasClass('show') && !$('#confirmDeleteModal').hasClass('show')) {
            chargerComptes();
        }
    }, 30000);
});



        // Suppression des anciennes fonctions qui entrent en conflit
        // Les nouvelles fonctions AJAX sont définies dans initActionButtons()
        
        function sauvegarderModifications() {
            const form = document.getElementById('modifierCompteForm');
            if (form.checkValidity()) {
                // Soumettre le formulaire
                $('#modifierCompteForm').submit();
            } else {
                form.classList.add('was-validated');
            }
        }

        // Fonction confirmerSuppression supprimée - remplacée par la gestion AJAX dans initActionButtons()
        
        // Fonction pour modifier un compte (appelée depuis le modal Voir)
        function modifierCompte(id) {
            if (id) {
                currentCompteId = id;
            }
            
            // Fermer le modal Voir
            $('#voirCompteModal').modal('hide');
            
            // Charger les données du compte pour le modal Modifier
            $.ajax({
                url: 'api_comptes.php',
                type: 'GET',
                data: { id: currentCompteId },
                dataType: 'json',
                success: function(data) {
                    if (data.success && data.comptes && data.comptes.length > 0) {
                        var compte = data.comptes[0];
                        $('#modifier-id').val(compte.idUtilisateur);
                        $('#modifier-username').val(compte.nom + ' ' + compte.prenom);
                        $('#modifier-email').val(compte.email);
                        $('#modifier-contact').val(compte.telephone || '');
                        $('#modifier-type').val(compte.role);
                        $('#modifier-statut').val(compte.statut);
                        
                        $('#modifierCompteModal').modal('show');
                    } else {
                        showNotification('Compte introuvable', 'Le compte demandé n\'a pas été trouvé dans la base de données.', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', xhr.responseText);
                    showNotification('Erreur de chargement', 'Impossible de charger les détails du compte. Veuillez réessayer.', 'error');
                }
            });
        }
        
        // Fonction de test des modals
        function testModals() {
            console.log('Test des modals...');
            
            // Test du modal Voir
            $('#voir-username').text('Test Utilisateur');
            $('#voir-email').text('test@example.com');
            $('#voir-type').text('Test');
            $('#voir-statut').html('<span class="badge badge-success">Actif</span>');
            $('#voir-date-creation').text('2024-01-01');
            $('#voir-derniere-connexion').text('2024-01-01');
            $('#voir-contact').text('Test Contact');
            $('#voir-description').text('Test Description');
            
            $('#voirCompteModal').modal('show');
            
            setTimeout(function() {
                $('#voirCompteModal').modal('hide');
                
                // Test du modal Modifier
                setTimeout(function() {
                    $('#modifier-id').val('999');
                    $('#modifier-username').val('Test Utilisateur');
                    $('#modifier-email').val('test@example.com');
                    $('#modifier-contact').val('Test Contact');
                    $('#modifier-type').val('admin');
                    $('#modifier-statut').val('actif');
                    
                    $('#modifierCompteModal').modal('show');
                    
                    setTimeout(function() {
                        $('#modifierCompteModal').modal('hide');
                        alert('✅ Test des modals terminé avec succès !');
                    }, 2000);
                }, 1000);
            }, 2000);
        }

        // Fonction globale pour charger les comptes (optimisée)
        function chargerComptes() {
            // Détruire DataTable s'il est déjà initialisé
            if ($.fn.DataTable.isDataTable('#dataTable')) {
                $('#dataTable').DataTable().destroy();
            }
            // Afficher un indicateur de chargement
            $('#dataTable tbody').html('<tr><td colspan="7" class="text-center"><i class="fas fa-spinner fa-spin"></i> Chargement des comptes...</td></tr>');
            
            $.ajax({
                url: 'api_comptes.php',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.comptes && response.comptes.length > 0) {
                        var comptes = response.comptes;
                        // Calculer les stats
                        var nbActifs = 0, nbInactifs = 0;
                        comptes.forEach(function(compte) {
                            if (compte.statut === 'actif') nbActifs++;
                            else nbInactifs++;
                        });
                        $('#nb-actifs').text(nbActifs);
                        $('#nb-inactifs').text(nbInactifs);
                        $('#nb-total').text(comptes.length);
                        var tbody = '';
                        comptes.forEach(function(compte) {
                            var roleDisplay = (compte.role ? compte.role : "-").charAt(0).toUpperCase() + (compte.role ? compte.role : "-").slice(1);
                            var statutClass = compte.statut === 'actif' ? 'badge-success' : 'badge-danger';
                            var statutDisplay = (compte.statut ? compte.statut : "-").charAt(0).toUpperCase() + (compte.statut ? compte.statut : "-").slice(1);
                            var dateCreation = compte.date_creation ? new Date(compte.date_creation).toLocaleDateString('fr-FR') : '';
                            var dernierAcces = compte.dernier_acces ? new Date(compte.dernier_acces).toLocaleDateString('fr-FR') : '';
                            
                            tbody += '<tr>' +
                                '<td>' + compte.nom + ' ' + compte.prenom + '</td>' +
                                '<td>' + roleDisplay + '</td>' +
                                '<td><span class="badge ' + statutClass + '">' + statutDisplay + '</span></td>' +
                                '<td>' + dateCreation + '</td>' +
                                '<td>' + dernierAcces + '</td>' +
                                '<td>' + compte.email + '</td>' +
                                '<td>' +
                                    '<div class="action-btns">' +
                                        '<button type="button" class="btn btn-info btn-sm voir-btn" data-id="' + compte.idUtilisateur + '" title="Voir les détails" style="cursor: pointer;"><i class="fas fa-eye"></i></button>' +
                                        '<button type="button" class="btn btn-warning btn-sm modifier-btn" data-id="' + compte.idUtilisateur + '" title="Modifier" style="cursor: pointer;"><i class="fas fa-edit"></i></button>' +
                                        '<button type="button" class="btn btn-danger btn-sm supprimer-btn" data-id="' + compte.idUtilisateur + '" title="Supprimer" style="cursor: pointer;"><i class="fas fa-trash"></i></button>' +
                                    '</div>' +
                                '</td>' +
                            '</tr>';
                        });
                        $('#dataTable tbody').html(tbody);
                        
                        // Réinitialiser DataTable après avoir injecté les nouvelles lignes
                        initDataTable();
                    } else {
                        // Zéro compte
                        $('#nb-actifs').text(0);
                        $('#nb-inactifs').text(0);
                        $('#nb-total').text(0);
                        $('#dataTable tbody').html('<tr><td colspan="7" class="text-center">Aucun compte trouvé.</td></tr>');
                        initDataTable();
                    }
                },
                error: function(xhr, status, error) {
                    showNotification('Erreur de chargement', 'Impossible de charger la liste des comptes. Veuillez rafraîchir la page.', 'error');
                    $('#dataTable tbody').html('<tr><td colspan="7" class="text-center text-danger"><i class="fas fa-exclamation-triangle"></i> Erreur lors du chargement des comptes.</td></tr>');
                    initDataTable();
                }
            });
        }
    </script>
    <!-- Ajout du téléchargement AJAX pour l'export Excel et PDF -->
    <script>
$(document).on('click', '#export-excel-btn', function(e) {
    e.preventDefault();
    downloadExport('excel');
});
$(document).on('click', '#export-pdf-btn', function(e) {
    e.preventDefault();
    downloadExport('pdf');
});

function downloadExport(type) {
    var url = 'exports/export_comptes.php?type=' + type;
    var fileName = type === 'excel' ? 'comptes_export.xlsx' : 'comptes_export.pdf';
    fetch(url, {
        method: 'GET',
        headers: {
            'Accept': type === 'excel' ? 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' : 'application/pdf'
        }
    })
    .then(response => {
        if (!response.ok) throw new Error('Erreur lors de l\'export.');
        return response.blob();
    })
    .then(blob => {
        var link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = fileName;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    })
    .catch(err => {
        showNotification('Erreur export', 'Impossible de générer le fichier export. ' + err.message, 'error');
    });
}
    </script>
</body>
</html> 