<?php
// Initialisation par défaut pour éviter les warnings
$info_annee = $info_annee ?? '';
$info_niveau = $info_niveau ?? '';
$info_datedebut = $info_datedebut ?? '';
$info_datefin = $info_datefin ?? '';
$jours = $jours ?? ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];

// Connexion à la base de données pour les statistiques
require_once 'CONNECTIONBD.php';

// Calcul des statistiques
try {
    // 1. Nombre de séances temporaires
    $stmt_temp = $pdo->query("SELECT COUNT(*) FROM seance_temporaire");
    $countSeancesTemporaires = $stmt_temp->fetchColumn();

    // 2. Nombre de séances définitives
    $stmt_def = $pdo->query("SELECT COUNT(*) FROM seance");
    $countSeancesDefinitives = $stmt_def->fetchColumn();

    // 3. Disponibilités enseignants "disponible"
    $stmt_dispo = $pdo->prepare("SELECT COUNT(*) FROM disponibilite_es WHERE statutDSPES = ?");
    $stmt_dispo->execute(['disponible']);
    $countDispoEnseignants = $stmt_dispo->fetchColumn();

    // 4. Disponibilités enseignants "indisponible"
    $stmt_indispo = $pdo->prepare("SELECT COUNT(*) FROM disponibilite_es WHERE statutDSPES = ?");
    $stmt_indispo->execute(['indisponible']);
    $countIndispoEnseignants = $stmt_indispo->fetchColumn();

} catch (PDOException $e) {
    // En cas d'erreur, initialiser les compteurs à 0
    $countSeancesTemporaires = 0;
    $countSeancesDefinitives = 0;
    $countDispoEnseignants = 0;
    $countIndispoEnseignants = 0;
    // Log l'erreur pour le débogage
    error_log("Erreur de BDD pour les stats : " . $e->getMessage());
}
?>
<?php
require_once 'check_auth.php';
// Seuls les administrateurs peuvent accéder à cette page
requireRole('admin');
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title> Admin </title>

        <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">


    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/dashboard-custom-cards.css" rel="stylesheet">
    <link href="css/emploi-du-temps.css" rel="stylesheet">
<style>
/* Palette accessible via variables */
:root {
	--bg: #F7F9FC;
	--surface: #FFFFFF;
	--text: #2C3E50;
	--text-muted: #7F8C8D;
	--border: #E6ECF2;
	--grid: #E0E6ED;
	--primary: #4A90E2;
	--primary-hover: #3B7BC3;
	--secondary: #50E3C2;
	--success: #3BB273;
	--warning: #F5A623;
	--error: #E94B35;
	/* Teintes claires pour fonds doux */
	--primary-100: #EAF3FE;
	--secondary-100: #E9FBF6;
}

/* Overrides rapides */
body { background: var(--bg); color: var(--text); }
.card { border-radius: 18px; box-shadow: 0 4px 24px rgba(0,0,0,0.07); border: none; }
.card-stat { color: #2C3E50; }
.card-stat .text-xs { color: rgba(44,62,80,0.9) !important; }
.card-stat .h5 { color: #2C3E50; }
.card-temp { background: linear-gradient(135deg, #FFD3A5 0%, #FD6585 100%) !important; border-left-color: #FD6585 !important; }
.card-def { background: linear-gradient(135deg, #A1C4FD 0%, #C2E9FB 100%) !important; border-left-color: #7FB3FF !important; }
.card-dispo { background: linear-gradient(135deg, #B2F2BB 0%, #96E6A1 100%) !important; border-left-color: #7CD88C !important; }
.card-indispo { background: linear-gradient(135deg, #FBC2EB 0%, #A6C1EE 100%) !important; border-left-color: #B39DDB !important; }
.card-stat .text-gray-300 { color: rgba(44,62,80,0.5) !important; }
.card-stat .card-body { backdrop-filter: none; }
.card-header, .header-grey { background: #f3f6fa !important; color: #232b6c !important; border-radius: 18px 18px 0 0; padding: 1.2rem 2rem; font-size: 1.6rem; font-weight: 700; letter-spacing: 1px; margin-bottom: 0.5rem; }
.timetable-title { font-size: 1.5rem; font-weight: 700; letter-spacing: 1px; }
.btn { border-radius: 24px; font-weight: 600; transition: all 0.3s ease; background: #e3e8ef; color: #232b6c; border: none; padding: 0.75rem 1.5rem; }
.btn:hover { background: #d1d5db; color: #232b6c; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
.btn:focus { outline: 2px solid #232b6c; box-shadow: 0 0 0 3px rgba(35, 43, 108, 0.2); }
.btn-sm { padding: 0.5rem 1rem; font-size: 0.875rem; }
.form-control, .form-select, select {
    border-radius: 12px;
    border: 2px solid #e5e7eb;
    box-shadow: none;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    background: #fff;
    color: #232b6c;
    transition: border-color 0.2s, box-shadow 0.2s;
    appearance: none;
}
.form-control:focus, .form-select:focus, select:focus {
    border-color: #232b6c;
    box-shadow: 0 0 0 3px rgba(35, 43, 108, 0.1);
    background: #fff;
    color: #232b6c;
    outline: none;
}
.form-control-sm, .form-select-sm { padding: 0.5rem 0.75rem; font-size: 0.875rem; }
label { font-weight: 600; color: #232b6c; margin-bottom: 0.5rem; font-size: 0.95rem; }
.table { border-radius: 12px; overflow: hidden; background: #fff; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
.table thead th { background: linear-gradient(135deg, #e3e8ef 0%, #d1d5db 100%); color: #232b6c; border: none; font-size: 1.1em; font-weight: 700; padding: 1rem; }
.table-bordered td, .table-bordered th { border: 1.5px solid #e5e7eb; }
.timetable-cell { background: #f7f9fb; cursor: pointer; transition: all 0.3s ease; height: 120px; min-width: 100px; font-size: 1.15em; text-align: center; vertical-align: middle; padding: 0.75rem; }
.timetable-cell:hover { background: #e0e7ef; transform: scale(1.02); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.timetable-cell.has-course { background: linear-gradient(135deg, #e3e8ef 0%, #d1d5db 100%); color: #232b6c; font-weight: 600; }
.timetable-time-cell { background: linear-gradient(135deg, #e3e8ef 0%, #d1d5db 100%); color: #232b6c; font-weight: 700; text-align: center; vertical-align: middle; font-size: 1.1em; padding: 1rem; }
.timetable-header { background: linear-gradient(135deg, #e3e8f0 0%, #d1d5db 100%) !important; color: #232b6c !important; font-weight: 700; text-align: center; }
.timetable-subheader { background: linear-gradient(135deg, #f3f6fa 0%, #e3e8ef 100%) !important; color: #232b6c !important; text-align: center; }
.pause-dejeuner { background: var(--warning) !important; color: #fff !important; font-weight: bold; text-align: center; height: 40px !important; font-size: 1.1em; vertical-align: middle; }
.add-icon { color: #232b6c; font-size: 2rem; transition: all 0.3s ease; }
.add-icon:hover { color: #6b757e; transform: scale(1.1); }
.modal-content { border-radius: 18px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
.modal-header { background: linear-gradient(135deg, #e3e8ef 0%, #d1d5db 100%); color: #232b6c; border-radius: 18px 18px 0 0; border: none; padding: 1.5rem 2rem; }
.modal-title { font-weight: 700; font-size: 1.3rem; }
.modal-body { padding: 2rem; }
.modal-footer { border-radius: 0 0 18px 18px; border: none; padding: 1.5rem 2rem; background: #f8f9fa; }
.form-group { margin-bottom: 1.5rem; }
.form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #232b6c; }
.form-group .form-control, .form-group .form-select { width: 100%; }
input[type="date"]::-webkit-input-placeholder { color: #6c757d; }
input[type="date"]::-moz-placeholder { color: #6c757d; }
input[type="date"]:-ms-input-placeholder { color: #6c757d; }
input[type="date"]::placeholder { color: #6c757d; }
.header-grey {
  background: linear-gradient(135deg, #f3f6fa 0%, #e3e8ef 100%) !important;
  color: #232b6c !important;
  border-radius: 18px 18px 0 0;
  padding: 1.2rem 2rem;
  font-size: 1.6rem;
  font-weight: 700;
  letter-spacing: 1px;
  margin-bottom: 0.5rem;
}
.timetable-table.temporaire { background: var(--primary-100); }
.timetable-table.publie { background: var(--secondary-100); }
.timetable-table.tous { background: var(--surface); }

/* Alternance légère des fonds pour guider l'œil (cellules vides uniquement) */
.timetable-container tbody tr:nth-child(even) .timetable-cell:not(.has-course) { background: #FFFFFF; }
.timetable-container tbody tr:nth-child(odd) .timetable-cell:not(.has-course) { background: var(--bg); }

/* Harmonisation boutons/badges avec la palette */
.btn-primary { background: var(--primary) !important; border-color: var(--primary) !important; color: #fff !important; }
.btn-primary:hover { background: var(--primary-hover) !important; border-color: var(--primary-hover) !important; }
.btn-success { background: var(--success) !important; border-color: var(--success) !important; color: #fff !important; }
.btn-info { background: var(--primary) !important; border-color: var(--primary) !important; color: #fff !important; }
.btn-warning { background: var(--warning) !important; border-color: var(--warning) !important; color: #fff !important; }
.btn-danger { background: var(--error) !important; border-color: var(--error) !important; color: #fff !important; }

.badge-success { background: var(--success) !important; color: #fff !important; }
.badge-warning { background: var(--warning) !important; color: #fff !important; }
.badge-danger { background: var(--error) !important; color: #fff !important; }
.badge-info { background: var(--primary) !important; color: #fff !important; }

/* Style pour le modal de génération */
#generateModal .modal-content {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border-radius: 18px;
    border: none;
    box-shadow: 0 8px 32px rgba(102, 126, 234, 0.15);
}
#generateModal .modal-header,
#generateModal .modal-footer {
    background: rgba(255,255,255,0.08);
    border: none;
}
#generateModal label {
    color: #fff;
    font-weight: 600;
}
#generateModal .form-control {
    background: rgba(255,255,255,0.15);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.3);
}
#generateModal .form-control:focus {
    background: #fff;
    color: #667eea;
    border-color: #764ba2;
    box-shadow: 0 0 0 2px #667eea33;
}
#generateModal .btn-primary {
    background: #667eea;
    border: none;
    color: #fff;
}
#generateModal .btn-primary:hover {
    background: #764ba2;
    color: #fff;
}
#generateModal .btn-secondary {
    background: rgba(255,255,255,0.2);
    border: none;
    color: #fff;
}
#generateModal .btn-secondary:hover {
    background: rgba(255,255,255,0.3);
    color: #fff;
}



/* Système de notifications professionnel */
.notification-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    max-width: 400px;
}

.notification {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    margin-bottom: 15px;
    padding: 20px;
    border-left: 5px solid;
    transform: translateX(100%);
    transition: transform 0.3s ease-in-out;
    position: relative;
    overflow: hidden;
    max-height: 220px;
    overflow-y: auto;
    word-break: break-word;
    font-size: 1em;
}

.notification.show {
    transform: translateX(0);
}

.notification.success {
    border-left-color: #28a745;
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
}

.notification.error {
    border-left-color: #dc3545;
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
}

.notification.warning {
    border-left-color: #ffc107;
    background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
}

.notification.info {
    border-left-color: #17a2b8;
    background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
}

.notification-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
}

.notification-title {
    font-weight: 700;
    font-size: 1.1em;
    margin: 0;
    display: flex;
    align-items: center;
}

.notification-icon {
    margin-right: 10px;
    font-size: 1.2em;
}

.notification-close {
    background: none;
    border: none;
    font-size: 1.5em;
    cursor: pointer;
    color: #666;
    padding: 0;
    line-height: 1;
}

.notification-close:hover {
    color: #333;
}

.notification-message {
    margin: 0;
    line-height: 1.5;
    color: #333;
    max-height: 150px;
    overflow-y: auto;
    word-break: break-word;
}

.notification.success .notification-title,
.notification.success .notification-message {
    color: #155724;
}

.notification.error .notification-title,
.notification.error .notification-message {
    color: #721c24;
}

.notification.warning .notification-title,
.notification.warning .notification-message {
    color: #856404;
}

.notification.info .notification-title,
.notification.info .notification-message {
    color: #0c5460;
}

/* Responsive Design */
@media (max-width: 768px) {
    .card-header {
        padding: 1rem;
        font-size: 1.2rem;
    }
    
    .btn {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }
    
    .form-control, .form-select {
        font-size: 0.875rem;
        padding: 0.5rem 0.75rem;
    }
    
    .timetable-cell {
        height: 80px;
        min-width: 60px;
        font-size: 0.9em;
        padding: 0.5rem;
    }
    
    .timetable-time-cell {
        font-size: 0.9em;
        padding: 0.5rem;
    }
    
    .modal-dialog {
        margin: 1rem;
    }
    
    .modal-body {
        padding: 1rem;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .notification-container {
        max-width: 300px;
        right: 10px;
        left: 10px;
    }
}

@media (max-width: 576px) {
    .card-header {
        flex-direction: column;
        gap: 1rem;
    }
    
    .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .timetable-cell {
        height: 60px;
        font-size: 0.8em;
        padding: 0.25rem;
    }
    
    .course-info {
        font-size: 0.75em;
    }
    
    .modal-dialog {
        margin: 0.5rem;
    }
    
    .form-group {
        margin-bottom: 1rem;
    }
}

/* Amélioration de l'accessibilité */
.form-control:focus,
.form-select:focus,
.btn:focus {
    outline: 2px solid #232b6c;
    outline-offset: 2px;
}

/* Animation de chargement */
.spinner-border {
    width: 1rem;
    height: 1rem;
}

/* Style pour les informations de cours */
.course-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
    font-size: 0.9em;
    line-height: 1.3;
}

.course-info strong {
    color: #232b6c;
    font-weight: 700;
}

.course-info small {
    color: #6c757d;
    font-style: italic;
}

/* Badges et icônes */
.badge {
    font-size: 0.8em;
    padding: 0.5rem 0.75rem;
    border-radius: 20px;
    font-weight: 600;
}

.badge-light {
    background: rgba(255,255,255,0.9);
    color: #232b6c;
    border: 1px solid rgba(35, 43, 108, 0.2);
}

/* Amélioration des icônes */
.add-icon i {
    font-size: 2rem;
    color: #232b6c;
    transition: all 0.3s ease;
}

.add-icon:hover i {
    color: #6b757e;
    transform: scale(1.1);
}

/* Animation pour les cellules avec cours */
.timetable-cell.has-course {
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Amélioration de l'espacement */
.form-label {
    font-weight: 600;
    color: #232b6c;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

/* Style pour les boutons d'action */
.btn-group-actions {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.btn-group-actions .btn {
    flex: 1;
    min-width: 120px;
}

/* Amélioration de la lisibilité sur mobile */
@media (max-width: 576px) {
    .course-info {
        font-size: 0.8em;
    }
    
    .course-info strong {
        font-size: 0.9em;
    }
    
    .add-icon i {
        font-size: 1.5rem;
    }
    
    .timetable-header i,
    .timetable-time-cell i {
        display: none;
    }
}

/* STYLE AMÉLIORÉ POUR FORMULAIRES MODAUX */
#ajoutSeanceModal .modal-content,
#modifierSeanceModal .modal-content,
#choixSeanceModal .modal-content,
#supprimerSeanceModal .modal-content {
    background: #fff !important;
    color: #333 !important;
    border-radius: 15px;
    border: none;
    box-shadow: 0 15px 50px rgba(0,0,0,0.15);
}

#ajoutSeanceModal .modal-header,
#modifierSeanceModal .modal-header,
#choixSeanceModal .modal-header,
#supprimerSeanceModal .modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: #fff !important;
    border-radius: 15px 15px 0 0;
    border: none;
    padding: 1rem 1.5rem;
}

#ajoutSeanceModal .modal-body,
#modifierSeanceModal .modal-body,
#choixSeanceModal .modal-body,
#supprimerSeanceModal .modal-body {
    background: #fff !important;
    color: #333 !important;
    padding: 1.5rem;
}

#ajoutSeanceModal .modal-footer,
#modifierSeanceModal .modal-footer,
#choixSeanceModal .modal-footer,
#supprimerSeanceModal .modal-footer {
    background: #f8f9fa !important;
    border-radius: 0 0 15px 15px;
    border: none;
    padding: 1rem 1.5rem;
}

/* Style des labels avec icônes */
#ajoutSeanceModal label,
#modifierSeanceModal label {
    color: #333 !important;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

#ajoutSeanceModal label i,
#modifierSeanceModal label i {
    font-size: 1rem;
    color: #667eea;
    width: 16px;
    text-align: center;
}

/* Style des champs de formulaire réduits */
#ajoutSeanceModal .form-control,
#ajoutSeanceModal .form-select,
#modifierSeanceModal .form-control,
#modifierSeanceModal .form-select {
    background: #fff !important;
    color: #333 !important;
    border: 1.5px solid #e5e7eb !important;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.9rem;
    height: 45px;
    transition: all 0.3s ease;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
}

#ajoutSeanceModal .form-control:focus,
#ajoutSeanceModal .form-select:focus,
#modifierSeanceModal .form-control:focus,
#modifierSeanceModal .form-select:focus {
    background: #fff !important;
    color: #333 !important;
    border-color: #667eea !important;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
    transform: translateY(-1px);
}

/* Style pour les textarea */
#modifierSeanceModal textarea.form-control {
    height: auto;
    min-height: 60px;
    resize: vertical;
}

/* Style des groupes de formulaire */
#ajoutSeanceModal .form-group,
#modifierSeanceModal .form-group {
    margin-bottom: 1rem;
    position: relative;
}

/* Style des boutons */
#ajoutSeanceModal .btn,
#modifierSeanceModal .btn,
#choixSeanceModal .btn,
#supprimerSeanceModal .btn {
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    padding: 0.6rem 1.2rem;
    transition: all 0.3s ease;
    border: none;
    min-width: 100px;
}

#ajoutSeanceModal .btn-primary,
#modifierSeanceModal .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
}

#ajoutSeanceModal .btn-primary:hover,
#modifierSeanceModal .btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

#ajoutSeanceModal .btn-secondary,
#modifierSeanceModal .btn-secondary {
    background: #6c757d;
    color: #fff;
}

#ajoutSeanceModal .btn-secondary:hover,
#modifierSeanceModal .btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-1px);
}

#ajoutSeanceModal .btn-danger,
#modifierSeanceModal .btn-danger,
#choixSeanceModal .btn-danger,
#supprimerSeanceModal .btn-danger {
    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    color: #fff;
}

#ajoutSeanceModal .btn-danger:hover,
#modifierSeanceModal .btn-danger:hover,
#choixSeanceModal .btn-danger:hover,
#supprimerSeanceModal .btn-danger:hover {
    background: linear-gradient(135deg, #ff5252 0%, #d32f2f 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
}

/* Style pour le modal de choix */
#choixSeanceModal .seance-info-container {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1rem;
    border: 1px solid #e9ecef;
}

#choixSeanceModal .seance-info-container h6 {
    color: #333;
    font-weight: 600;
    font-size: 1rem;
    margin-bottom: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

#choixSeanceModal .seance-info-container p {
    color: #333;
    font-size: 0.9rem;
    margin-bottom: 0.4rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

#choixSeanceModal .seance-info-container strong {
    color: #333;
    font-weight: 600;
    min-width: 80px;
}

#choixSeanceModal .badge {
    font-size: 0.75rem;
    padding: 0.4rem 0.8rem;
    border-radius: 15px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

/* Style pour le modal de suppression */
#supprimerSeanceModal .seance-info-container {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1rem;
    border: 1px solid #e9ecef;
    margin-top: 1rem;
}

#supprimerSeanceModal .seance-info-container p {
    color: #333;
    font-size: 0.9rem;
    margin-bottom: 0.4rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

#supprimerSeanceModal .seance-info-container strong {
    color: #333;
    font-weight: 600;
    min-width: 80px;
}

/* Responsive design */
@media (max-width: 1200px) {
    #modifierSeanceModal .modal-dialog {
        max-width: 95%;
        margin: 1rem auto;
    }
}

@media (max-width: 768px) {
    #ajoutSeanceModal .modal-dialog,
    #modifierSeanceModal .modal-dialog,
    #choixSeanceModal .modal-dialog,
    #supprimerSeanceModal .modal-dialog {
        margin: 0.5rem;
        max-width: calc(100% - 1rem);
    }
    
    #ajoutSeanceModal .modal-body,
    #modifierSeanceModal .modal-body,
    #choixSeanceModal .modal-body,
    #supprimerSeanceModal .modal-body {
        padding: 1rem;
    }
    
    #ajoutSeanceModal .modal-header,
    #modifierSeanceModal .modal-header,
    #choixSeanceModal .modal-header,
    #supprimerSeanceModal .modal-header {
        padding: 0.75rem 1rem;
    }
    
    #ajoutSeanceModal .modal-footer,
    #modifierSeanceModal .modal-footer,
    #choixSeanceModal .modal-footer,
    #supprimerSeanceModal .modal-footer {
        padding: 0.75rem 1rem;
    }
    
    #ajoutSeanceModal .form-control,
    #ajoutSeanceModal .form-select,
    #modifierSeanceModal .form-control,
    #modifierSeanceModal .form-select {
        height: 42px;
        font-size: 0.85rem;
        padding: 0.6rem 0.8rem;
    }
    
    #ajoutSeanceModal label,
    #modifierSeanceModal label {
        font-size: 0.8rem;
        margin-bottom: 0.4rem;
    }
    
    #ajoutSeanceModal .btn,
    #modifierSeanceModal .btn,
    #choixSeanceModal .btn,
    #supprimerSeanceModal .btn {
        font-size: 0.75rem;
        padding: 0.5rem 1rem;
        min-width: 90px;
    }
    
    #choixSeanceModal .seance-info-container,
    #supprimerSeanceModal .seance-info-container {
        padding: 0.75rem;
    }
    
    #choixSeanceModal .seance-info-container p,
    #supprimerSeanceModal .seance-info-container p {
        font-size: 0.85rem;
        flex-direction: column;
        align-items: flex-start;
        gap: 0.2rem;
    }
    
    #choixSeanceModal .seance-info-container strong,
    #supprimerSeanceModal .seance-info-container strong {
        min-width: auto;
        display: block;
        margin-bottom: 0.2rem;
    }
}

@media (max-width: 576px) {
    #ajoutSeanceModal .modal-dialog,
    #modifierSeanceModal .modal-dialog,
    #choixSeanceModal .modal-dialog,
    #supprimerSeanceModal .modal-dialog {
        margin: 0.25rem;
        max-width: calc(100% - 0.5rem);
    }
    
    #ajoutSeanceModal .modal-body,
    #modifierSeanceModal .modal-body,
    #choixSeanceModal .modal-body,
    #supprimerSeanceModal .modal-body {
        padding: 0.75rem;
    }
    
    #ajoutSeanceModal .form-control,
    #ajoutSeanceModal .form-select,
    #modifierSeanceModal .form-control,
    #modifierSeanceModal .form-select {
        height: 40px;
        font-size: 0.8rem;
        padding: 0.5rem 0.7rem;
    }
    
    #ajoutSeanceModal label,
    #modifierSeanceModal label {
        font-size: 0.75rem;
    }
    
    #ajoutSeanceModal .btn,
    #modifierSeanceModal .btn,
    #choixSeanceModal .btn,
    #supprimerSeanceModal .btn {
        font-size: 0.7rem;
        padding: 0.4rem 0.8rem;
        min-width: 80px;
    }
    
    .row .col-md-6 {
        margin-bottom: 0.5rem;
    }
}

/* Correction visibilité du texte dans les selects */
.form-select, select, .form-control, .form-select option, select option {
    color: #232b6c !important;
    background: #fff !important;
    font-weight: 500;
}

.form-select:disabled, select:disabled, .form-control:disabled {
    color: #b0b0b0 !important;
    background: #f7f7f7 !important;
}

::placeholder, .form-select option[disabled], select option[disabled] {
    color: #888 !important;
    opacity: 1 !important;
}

/* STYLE MODERNE POUR LE MODAL DE GÉNÉRATION */
#generateModal .modal-content {
    background: #fff !important;
    color: #333 !important;
    border-radius: 15px;
    border: none;
    box-shadow: 0 15px 50px rgba(0,0,0,0.15);
}
#generateModal .modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: #fff !important;
    border-radius: 15px 15px 0 0;
    border: none;
    padding: 1rem 1.5rem;
}
#generateModal .modal-title {
    font-weight: 700;
    font-size: 1.1rem;
    letter-spacing: 0.5px;
}
#generateModal .modal-body {
    background: #fff !important;
    color: #333 !important;
    padding: 1.2rem 1.5rem;
}
#generateModal .modal-footer {
    background: #f8f9fa !important;
    border-radius: 0 0 15px 15px;
    border: none;
    padding: 1rem 1.5rem;
}
#generateModal label {
    color: #333 !important;
    font-weight: 600;
    font-size: 0.85rem;
    margin-bottom: 0.4rem;
    display: block;
}
#generateModal .form-control, #generateModal .form-select {
    background: #fff !important;
    color: #333 !important;
    border: 1.5px solid #e5e7eb !important;
    border-radius: 8px;
    padding: 0.7rem 1rem;
    font-size: 0.9rem;
    height: 42px;
    transition: all 0.3s ease;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
}
#generateModal .form-control:focus, #generateModal .form-select:focus {
    border-color: #667eea !important;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
}
#generateModal .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 0.6rem 1.2rem;
    border: none;
    min-width: 100px;
    transition: all 0.3s ease;
}
#generateModal .btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
}
#generateModal .btn-secondary {
    background: #6c757d;
    color: #fff;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 0.6rem 1.2rem;
    border: none;
    min-width: 100px;
    transition: all 0.3s ease;
}
#generateModal .btn-secondary:hover {
    background: #5a6268;
}
@media (max-width: 768px) {
    #generateModal .modal-dialog {
        margin: 0.5rem;
        max-width: calc(100% - 1rem);
    }
    #generateModal .modal-header, #generateModal .modal-footer {
        padding: 0.75rem 1rem;
    }
    #generateModal .modal-body {
        padding: 1rem;
    }
    #generateModal .form-control, #generateModal .form-select {
        height: 38px;
        font-size: 0.85rem;
        padding: 0.5rem 0.8rem;
    }
    #generateModal label {
        font-size: 0.8rem;
    }
    #generateModal .btn-primary, #generateModal .btn-secondary {
        font-size: 0.75rem;
        padding: 0.5rem 1rem;
        min-width: 90px;
    }
}
@media (max-width: 576px) {
    #generateModal .modal-dialog {
        margin: 0.25rem;
        max-width: calc(100% - 0.5rem);
    }
    #generateModal .modal-body {
        padding: 0.75rem;
    }
    #generateModal .form-control, #generateModal .form-select {
        height: 34px;
        font-size: 0.8rem;
        padding: 0.4rem 0.7rem;
    }
    #generateModal label {
        font-size: 0.75rem;
    }
    #generateModal .btn-primary, #generateModal .btn-secondary {
        font-size: 0.7rem;
        padding: 0.4rem 0.8rem;
        min-width: 80px;
    }
}

/* Agrandir les champs de recherche (filtres) dans les modales de disponibilités */
#toutesDisponibilitesEnseignantsModal .form-control,
#toutesDisponibilitesModal .form-control {
    min-width: 180px;
    min-height: 54px;
    font-size: 1.15rem;
    padding: 0.8rem 1.2rem;
}

/* Réduire la taille de la police des options dans les filtres */
#toutesDisponibilitesEnseignantsModal select option,
#toutesDisponibilitesModal select option {
    font-size: 0.9rem;
    padding: 0.2em 0.5em;
}

</style>

</head>

<body id="page-top">

    <!-- Conteneur de notifications professionnelles -->
    <div class="notification-container" id="notificationContainer"></div>

    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php include('menu.php'); ?>


                <!-- Section Emploi du temps -->
                <div class="container-fluid">
                            <!-- Ligne des statistiques -->
                            <div class="row mb-4">
                                <!-- Card Séances Temporaires -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-info shadow h-100 py-2 card-stat card-temp">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Séances Temporaires</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $countSeancesTemporaires ?></div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-history fa-2x text-gray-300 fa-pulse"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Séances Définitives -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-primary shadow h-100 py-2 card-stat card-def">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Séances Définitives</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $countSeancesDefinitives ?></div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Disponibilités Enseignants (Disponible) -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-success shadow h-100 py-2 card-stat card-dispo">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Enseignants Disponibles</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $countDispoEnseignants ?></div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-check-circle fa-2x text-gray-300 fa-bounce"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Disponibilités Enseignants (Indisponible) -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-danger shadow h-100 py-2 card-stat card-indispo">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Enseignants Indisponibles</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $countIndispoEnseignants ?></div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-times-circle fa-2x text-gray-300 fa-shake"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary timetable-title">Emploi du Temps</h6>
                            <div>
                                <button id="btnViderTableau" class="btn btn-warning mr-2">
                                    <i class="fas fa-eraser mr-2"></i>Vider le tableau
                                </button>
                                <!-- BOUTON GÉNÉRER (AJAX uniquement) -->
                                <button id="btnOpenGenerateModal" class="btn btn-info mr-2" title="Générer l'emploi du temps">
                                    <i class="fas fa-magic mr-2"></i>Générer Emploi du Temps
                                </button>
                                <!-- BOUTON PUBLIER (AJAX uniquement) -->
                                <button id="btnPublierEmploi" class="btn btn-success" title="Publier l'emploi du temps">
                                    <i class="fas fa-check-circle mr-2"></i>Publier
                                </button>

                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Section de recherche AJAX refondue -->
                            <div class="row mb-4">
                              <div class="col-12">
                                <form id="formRechercheEmploi" class="row g-3 align-items-end">
                                  <div class="col-lg-2 col-md-4 col-sm-6">
                                    <div class="form-group">
                                      <label for="rechDateDebut" class="form-label">Date début</label>
                                      <input type="date" class="form-control form-control-sm" name="date_debut" id="rechDateDebut" value="<?= htmlspecialchars($_GET['date_debut'] ?? '') ?>" required>
                                </div>
                                </div>
                                  <div class="col-lg-2 col-md-4 col-sm-6">
                                    <div class="form-group">
                                      <label for="rechDateFin" class="form-label">Date fin</label>
                                      <input type="date" class="form-control form-control-sm" name="date_fin" id="rechDateFin" value="<?= htmlspecialchars($_GET['date_fin'] ?? '') ?>" required>
                                    </div>
                                  </div>
                                  <div class="col-lg-2 col-md-4 col-sm-6">
                                    <div class="form-group">
                                      <label for="rechTypeSeance" class="form-label">Type de séance</label>
                                  <select class="form-select form-select-sm" name="type_seance" id="rechTypeSeance">
                                        <option value="tous" <?= ($_GET['type_seance'] ?? '') === 'tous' ? 'selected' : '' ?>>Tous</option>
                                        <option value="temporaire" <?= ($_GET['type_seance'] ?? '') === 'temporaire' ? 'selected' : '' ?>>Temporaire</option>
                                        <option value="definitive" <?= ($_GET['type_seance'] ?? '') === 'definitive' ? 'selected' : '' ?>>Définitive</option>
                                  </select>
                                </div>
                                  </div>
                                  <div class="col-lg-3 col-md-6 col-sm-6">
                                    <div class="form-group">
                                      <label for="rechPromotion" class="form-label">Promotion</label>
                                      <select class="form-select form-select-sm" name="idPM" id="rechPromotion">
                                    <option value="">-- Sélectionner une promotion --</option>
                                  </select>
                                </div>
                                  </div>
                                  <div class="col-lg-2 col-md-4 col-sm-6">
                                    <div class="form-group">
                                      <button class="btn btn-primary btn-sm w-100" type="submit">
                                        <i class="fas fa-search mr-2"></i>Rechercher
                                      </button>
                                    </div>
                                </div>
                              </form>
                            </div>
                            </div>
                            <!-- En-tête informatif responsive -->
                            <div class="table-responsive mb-3">
                              <table class="table table-bordered mb-0" style="border-radius: 12px 12px 0 0; overflow: hidden; box-shadow: 0 4px 16px rgba(0,0,0,0.08);">
                              <thead>
                                <tr>
                                    <th colspan="8" class="timetable-header">
                                      <div class="d-flex justify-content-between align-items-center">
                                        <span><i class="fas fa-calendar-alt mr-2"></i>Année Académique</span>
                                        <span id="info-annee" class="badge badge-light"><?= $info_annee ?></span>
                                      </div>
                                  </th>
                                </tr>
                                <tr>
                                    <th class="timetable-subheader">Niveau</th>
                                    <th colspan="7" class="timetable-subheader">
                                      <span id="info-niveau" class="badge badge-light"><?= $info_niveau ?></span>
                                    </th>
                                </tr>
                                <tr>
                                    <th class="timetable-subheader">Semaine du</th>
                                    <th class="timetable-subheader" id="info-datedebut"><?= $info_datedebut ?></th>
                                    <th class="timetable-subheader">au</th>
                                    <th class="timetable-subheader" id="info-datefin"><?= $info_datefin ?></th>
                                    <th colspan="4" class="timetable-subheader"></th>
                                </tr>
                              </thead>
                            </table>
                            </div>

                            <!-- Tableau principal de l'emploi du temps -->
                            <div class="table-responsive timetable-container">
                                <table class="table table-bordered timetable-table" id="timetableTable">
                                    <thead>
                                        <tr>
                                            <th class="timetable-time-cell">
                                                <i class="fas fa-clock mr-2"></i>Heure
                                            </th>
                                            <?php foreach ($jours as $jour): ?>
                                                <th class="timetable-header">
                                                    <i class="fas fa-calendar-day mr-2"></i><?= $jour ?>
                                                </th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (
                                            [
                                                ['08:00-12:15', '08h00–12h15'],
                                                ['13:15-17:00', '13h15–17h00'],
                                                ['17:30-23:00', '17h30–23h00']
                                            ] as $creneau) :
                                            $heure = $creneau[0];
                                            $label = $creneau[1];
                                        ?>
                                        <tr>
                                            <td class="timetable-time-cell"><?= $label ?></td>
                                            <?php foreach ($jours as $jour):
                                                $cell_id = 'cell-' . $jour . '-' . str_replace([':', '-'], '', $heure);
                                            ?>
                                                <?php if (isset($seances[$jour][$heure])): $s = $seances[$jour][$heure]; ?>
                                                    <td class="timetable-cell has-course"
                                                        data-jour="<?= $jour ?>"
                                                        data-heure="<?= $heure ?>"
                                                        id="<?= $cell_id ?>"
                                                        data-seance='<?= json_encode([
                                                            "idSeance" => $s["idSeance"] ?? null,
                                                            "idTempSeance" => $s["idTempSeance"] ?? null,
                                                            "dateSeance" => $s["dateSeance"] ?? null,
                                                            "heureDebutSeance" => $s["heureDebutSeance"] ?? null,
                                                            "heureFinSeance" => $s["heureFinSeance"] ?? null,
                                                            "idCR" => $s["idCR"] ?? null,
                                                            "idEPLTPS" => $s["idEPLTPS"] ?? null,
                                                            "idES" => $s["idES"] ?? null,
                                                            "idPM" => $s["idPM"] ?? null,
                                                            "idSL" => $s["idSL"] ?? null,
                                                            "statutSeance" => $s["statutSeance"] ?? null,
                                                            "etatEquipement" => $s["etatEquipement"] ?? null
                                                        ]) ?>'>
                                                        <div class="course-info">
                                                            <strong><?= htmlspecialchars($s['nomCR'] ?? '') ?></strong>
                                                            <div><?= htmlspecialchars($s['nomES'] ?? '') ?></div>
                                                            <div><?= htmlspecialchars($s['nomSL'] ?? '') ?></div>
                                                        </div>
                                                    </td>
                                                <?php else: ?>
                                                    <td class="timetable-cell" data-jour="<?= $jour ?>" data-heure="<?= $heure ?>" id="<?= $cell_id ?>">
                                                        <div class="add-icon" title="Ajouter une séance">
                                                            <i class="fas fa-plus-circle"></i>
                                                        </div>
                                                    </td>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </tr>
                                        <?php if ($heure === '08:00-12:15'): ?>
                                        <tr>
                                            <td colspan="8" class="pause-dejeuner text-center">
                                                <i class="fas fa-utensils mr-2"></i>PAUSE DÉJEUNER
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- SECTION VOIR LES DISPONIBILITÉS -->
                            <section class="section-disponibilites mt-5">
                              <div class="card shadow-sm border-0 mb-4">
                                <div class="card-header bg-gradient-primary text-white d-flex align-items-center justify-content-between" style="border-radius: 1rem 1rem 0 0;">
                                  <h5 class="mb-0" style="font-weight:700;letter-spacing:1px;"><i class="fas fa-eye mr-2"></i>Voir les disponibilités</h5>
                                </div>
                                <div class="card-body d-flex flex-wrap gap-3 justify-content-center align-items-center" style="background: #f7f9fb; border-radius: 0 0 1rem 1rem;">
                                  <button class="btn btn-lg btn-info shadow-sm rounded-pill px-4 py-2 mb-2" id="btnToutesDisposEnseignants" style="font-weight:600;font-size:1.1rem;">
                                    <i class="fas fa-chalkboard-teacher mr-2"></i> Toutes les disponibilités enseignants
                                  </button>
                                  <button class="btn btn-lg btn-success shadow-sm rounded-pill px-4 py-2 mb-2" id="btnToutesDisposSalles" style="font-weight:600;font-size:1.1rem;">
                                    <i class="fas fa-door-open mr-2"></i> Toutes les disponibilités salles
                                  </button>
                                  <!-- BOUTON EXÉCUTER PROCÉDURE DISPONIBILITÉS SALLES -->
                                  <button class="btn btn-lg btn-secondary shadow-sm rounded-pill px-4 py-2 mb-2" id="btnExecDispoSalles" style="font-weight:600;font-size:1.1rem;" title="Mettre à jour les disponibilités des salles (procédure)">
                                    <i class="fas fa-database mr-2"></i> MAJ dispo salles
                                  </button>
                                </div>
                              </div>
                            </section>
                        </div>
                    </div>
                </div>
                <!-- End Section Emploi du temps -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2021</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>



    <!-- Modal Ajout Séance -->
    <div class="modal fade" id="ajoutSeanceModal" tabindex="-1" role="dialog" aria-labelledby="ajoutSeanceModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="ajoutSeanceModalLabel">
              <i class="fas fa-plus-circle"></i> NOUVELLE SÉANCE
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="formAjoutSeance">
              <div class="row">
                <div class="form-group col-md-6">
                  <label for="ajoutDate"><i class="fas fa-calendar-alt"></i> DATE</label>
                  <input type="date" class="form-control" id="ajoutDate" name="dateSeance" required>
                </div>
                <div class="form-group col-md-6">
                  <label for="ajoutPlage"><i class="fas fa-clock"></i> CRÉNEAU</label>
                  <input type="text" class="form-control" id="ajoutPlage" name="plage_horaire" readonly required>
                </div>
              </div>
              <div class="row">
                <div class="form-group col-md-6">
                  <label for="ajoutPromotion"><i class="fas fa-users"></i> PROMOTION</label>
                  <select class="form-control" id="ajoutPromotion" name="idPM" required>
                    <option value="">Choisir promotion</option>
                  </select>
                </div>
                <div class="form-group col-md-6">
                  <label for="ajoutEnseignant"><i class="fas fa-chalkboard-teacher"></i> ENSEIGNANT</label>
                  <select class="form-control" id="ajoutEnseignant" name="idES" required>
                    <option value="">Choisir enseignant</option>
                  </select>
                </div>
              </div>
              <div class="row">
                <div class="form-group col-md-6">
                  <label for="ajoutCours"><i class="fas fa-book"></i> COURS</label>
                  <select class="form-control" id="ajoutCours" name="idCR" required>
                    <option value="">Choisir cours</option>
                  </select>
                </div>
                <div class="form-group col-md-6">
                  <label for="ajoutSalle"><i class="fas fa-door-open"></i> SALLE</label>
                  <select class="form-control" id="ajoutSalle" name="idSL" required>
                    <option value="">Choisir salle</option>
                  </select>
                </div>
              </div>
              <div class="row">
                <div class="form-group col-md-12">
                  <label for="ajoutEquipement"><i class="fas fa-plug"></i> ÉQUIPEMENTS</label>
                  <select class="form-control" id="ajoutEquipement" name="idEQ[]" multiple>
                    <option value="">Sélectionner équipements</option>
                  </select>
                </div>
              </div>
              <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-secondary" id="btnViderFormulaire">
                  <i class="fas fa-eraser"></i> VIDER
                </button>
                <button type="button" class="btn btn-danger" id="btnSupprimerSeance" style="display:none;">
                  <i class="fas fa-trash"></i> SUPPRIMER
                </button>
                <button type="submit" class="btn btn-primary">
                  <i class="fas fa-save"></i> ENREGISTRER
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Choix Séance (s'affiche quand on clique sur une séance existante) -->
    <div class="modal fade" id="choixSeanceModal" tabindex="-1" role="dialog" aria-labelledby="choixSeanceModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="choixSeanceModalLabel">
              <i class="fas fa-tasks"></i> OPTIONS SÉANCE
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="seance-info-container">
              <h6 class="font-weight-bold">
                <i class="fas fa-info-circle"></i> INFORMATIONS SÉANCE
              </h6>
              <div class="row">
                <div class="col-md-6">
                  <p><strong><i class="fas fa-calendar-alt"></i> DATE :</strong> <span id="choixDateSeance"></span></p>
                  <p><strong><i class="fas fa-calendar-day"></i> JOUR :</strong> <span id="choixJourSeance"></span></p>
                  <p><strong><i class="fas fa-clock"></i> HEURE :</strong> <span id="choixHeureSeance"></span></p>
                  <p><strong><i class="fas fa-users"></i> PROMOTION :</strong> <span id="choixPromotionSeance"></span></p>
                  <p><strong><i class="fas fa-info-circle"></i> STATUT :</strong> <span id="choixStatutSeance" class="badge"></span></p>
                  <p><strong><i class="fas fa-layer-group"></i> TYPE :</strong> <span id="choixTypeSeance" class="badge badge-info"></span></p>
                </div>
                <div class="col-md-6">
                  <p><strong><i class="fas fa-book"></i> COURS :</strong> <span id="choixCoursSeance"></span></p>
                  <p><strong><i class="fas fa-chalkboard-teacher"></i> ENSEIGNANT :</strong> <span id="choixEnseignantSeance"></span></p>
                  <p><strong><i class="fas fa-door-open"></i> SALLE :</strong> <span id="choixSalleSeance"></span></p>
                  <p><strong><i class="fas fa-plug"></i> ÉQUIPEMENT(S) :</strong> <span id="choixEquipementSeance"></span></p>
                </div>
              </div>
              <div id="choixAnnulationInfo" class="alert alert-warning mt-3" style="display:none;">
                <strong><i class="fas fa-exclamation-triangle"></i> RAISON D'ANNULATION :</strong> <span id="choixRaisonAnnulation"></span>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" id="btnSupprimerChoix">
              <i class="fas fa-trash-alt"></i> SUPPRIMER
            </button>
            <button type="button" class="btn btn-primary" id="btnModifierChoix">
              <i class="fas fa-edit"></i> MODIFIER
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Modification Séance (pré-rempli avec les données) -->
    <div class="modal fade" id="modifierSeanceModal" tabindex="-1" aria-labelledby="modifierSeanceModalLabel">
      <div class="modal-dialog modal-md" role="document" style="max-width:600px;">
        <div class="modal-content modifier-modal-content">
          <div class="modal-header modifier-modal-header">
            <h5 class="modal-title" id="modifierSeanceModalLabel">
              <i class="fas fa-edit"></i> MODIFIER SÉANCE
            </h5>
            <button type="button" class="btn btn-link p-0 ml-2" id="btnInfoModifSeance" title="Aide formulaire" style="font-size:1.2em; color:#232b6c;">
              <i class="fas fa-info-circle"></i>
            </button>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body modifier-modal-body">
            <form id="formModifierSeance">
              <input type="hidden" id="modifIdSeance" name="idSeance">
              <input type="hidden" id="modifIdEPLTPS" name="idEPLTPS">
              <input type="hidden" id="modifPromotion" name="idPM">
              <!-- Ligne compacte : Date, Créneau -->
              <div class="form-row mb-2">
                <div class="form-group col-6 mb-1">
                  <label for="modifDate" class="form-label-sm"><i class="fas fa-calendar-alt"></i> Date</label>
                  <input type="date" class="form-control form-control-sm" id="modifDate" name="dateSeance" required>
                </div>
                <div class="form-group col-6 mb-1">
                  <label for="modifCreneau" class="form-label-sm"><i class="fas fa-clock"></i> Créneau</label>
                  <select class="form-control form-control-sm" id="modifCreneau" name="plage_horaire" required>
                    <option value="">Choisir créneau</option>
                    <option value="08:00-12:15">08h00–12h15</option>
                    <option value="13:15-17:00">13h15–17h00</option>
                    <option value="17:30-23:00">17h30–23h00</option>
                  </select>
                  <!-- Champs cachés pour heure début/fin -->
                  <input type="hidden" id="modifHeureDebut" name="heureDebutSeance">
                  <input type="hidden" id="modifHeureFin" name="heureFinSeance">
                </div>
              </div>
              <!-- Promotion (lecture seule) -->
              <div class="form-group mb-2">
                <label for="modifPromotionAffichage" class="form-label-sm"><i class="fas fa-graduation-cap"></i> Promotion</label>
                <input type="text" class="form-control form-control-sm" id="modifPromotionAffichage" readonly>
                <div class="mt-1 small"><strong><i class="fas fa-plug"></i> Équipement :</strong> <span id="modifEquipementAffichage"></span></div>
              </div>
              <!-- Enseignant, Cours, Salle -->
              <div class="form-row mb-2">
                <div class="form-group col-4 mb-1">
                  <label for="modifEnseignant" class="form-label-sm"><i class="fas fa-chalkboard-teacher"></i> Enseignant</label>
                  <select class="form-control form-control-sm" id="modifEnseignant" name="idES" required>
                    <option value="">Choisir enseignant</option>
                  </select>
                </div>
                <div class="form-group col-4 mb-1">
                  <label for="modifCours" class="form-label-sm"><i class="fas fa-book"></i> Cours</label>
                  <select class="form-control form-control-sm" id="modifCours" name="idCR" required>
                    <option value="">Choisir cours</option>
                  </select>
                </div>
                <div class="form-group col-4 mb-1">
                  <label for="modifSalle" class="form-label-sm"><i class="fas fa-door-open"></i> Salle</label>
                  <select class="form-control form-control-sm" id="modifSalle" name="idSL" required>
                    <option value="">Choisir salle</option>
                  </select>
                </div>
              </div>
              <!-- Statut & Equipement -->
              <div class="form-row mb-2">
                <div class="form-group col-6 mb-1">
                  <label for="modifStatut" class="form-label-sm"><i class="fas fa-info-circle"></i> Statut</label>
                  <?php
                  $statutActuel = $seance['statutSeance'] ?? $seance['statut'] ?? '';
                  ?>
                  <select class="form-control form-control-sm" id="modifStatut" name="statutSeance" required>
                    <option value="prévue" <?= $statutActuel === 'prévue' ? 'selected' : '' ?>>Prévue</option>
                    <option value="annulee" <?= $statutActuel === 'annulee' ? 'selected' : '' ?>>Annulée</option>
                    <?php if ($statutActuel && $statutActuel !== 'prévue' && $statutActuel !== 'annulee'): ?>
                      <option value="<?= htmlspecialchars($statutActuel) ?>" selected><?= htmlspecialchars($statutActuel) ?> (non disponible)</option>
                    <?php endif; ?>
                  </select>
                </div>
                <div class="form-group col-6 mb-1">
                  <label for="modifEquipement" class="form-label-sm"><i class="fas fa-plug"></i> Équipement</label>
                  <select class="form-control form-control-sm" id="modifEquipement" name="idEQ"
                    data-eq-actuel="<?= htmlspecialchars($seance['idEQ'] ?? '') ?>">
                    <option value="">Sélectionner équipement</option>
                  </select>
                  <div id="modifEquipementInfo" class="mt-1 text-muted small"></div>
                </div>
              </div>
              <!-- Raison annulation (affiché seulement si statut = annulee) -->
              <div class="form-group mb-2" id="modifRaisonAnnulationGroup" style="display:none;">
                <label for="modifRaisonAnnulation" class="form-label-sm"><i class="fas fa-exclamation-triangle"></i> Raison d'annulation</label>
                <input type="text" class="form-control form-control-sm" id="modifRaisonAnnulation" name="raison_annulation" maxlength="255">
              </div>
              <div class="modal-footer modifier-modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                  <i class="fas fa-times"></i> Annuler
                </button>
                <button type="submit" class="btn btn-success btn-sm" id="btnSauvegarderModif">
                  <i class="fas fa-check"></i> Valider
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <!-- CSS spécifique pour le modal de modification compact -->
    <style>
    .modifier-modal-content { border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.10); border: none; }
    .modifier-modal-header { background: linear-gradient(135deg, #e3e8ef 0%, #d1d5db 100%); color: #232b6c; border-radius: 12px 12px 0 0; padding: 0.8rem 1.2rem; }
    .modifier-modal-body { padding: 1.2rem 1.2rem 0.5rem 1.2rem; }
    .modifier-modal-footer { border-radius: 0 0 12px 12px; border: none; padding: 0.7rem 1.2rem; background: #f8f9fa; }
    #modifierSeanceModal .form-label-sm { font-size: 0.85rem; font-weight: 600; color: #232b6c; margin-bottom: 0.2rem; }
    #modifierSeanceModal .form-control-sm, #modifierSeanceModal .form-select-sm { font-size: 0.9em; padding: 0.4rem 0.7rem; border-radius: 7px; }
    #modifierSeanceModal .form-group { margin-bottom: 0.5rem; }
    #modifierSeanceModal .btn-sm { padding: 0.4rem 1rem; font-size: 0.85em; border-radius: 7px; }
    @media (max-width: 600px) { .modifier-modal-body { padding: 0.7rem 0.4rem 0.3rem 0.4rem; } }
    </style>

    <!-- Modal Confirmation Suppression Séance -->
    <div class="modal fade" id="supprimerSeanceModal" tabindex="-1" role="dialog" aria-labelledby="supprimerSeanceModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="supprimerSeanceModalLabel">
              <i class="fas fa-exclamation-triangle"></i> CONFIRMER SUPPRESSION
            </h5>
            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="text-center mb-4">
              <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
              <h5 class="font-weight-bold">ÊTES-VOUS SÛR DE VOULOIR SUPPRIMER CETTE SÉANCE ?</h5>
              <p class="text-muted">Cette action est irréversible</p>
            </div>
            <div class="seance-info-container">
              <h6 class="font-weight-bold mb-3">
                <i class="fas fa-info-circle"></i> SÉANCE À SUPPRIMER
              </h6>
              <div class="row">
                <div class="col-md-6">
                  <p><strong><i class="fas fa-calendar-alt"></i> DATE :</strong> <span id="supprDateSeance"></span></p>
                  <p><strong><i class="fas fa-clock"></i> HEURE :</strong> <span id="supprHeureSeance"></span></p>
                  <p><strong><i class="fas fa-users"></i> PROMOTION :</strong> <span id="supprPromotionSeance"></span></p>
                  <p><strong><i class="fas fa-info-circle"></i> STATUT :</strong> <span id="supprStatutSeance"></span></p>
                  <p><strong><i class="fas fa-layer-group"></i> TYPE :</strong> <span id="supprTypeSeance"></span></p>
                  <p><strong><i class="fas fa-book"></i> COURS :</strong> <span id="supprCoursSeance"></span></p>
                  <p><strong><i class="fas fa-plug"></i> ÉQUIPEMENT :</strong> <span id="supprEquipementSeance"></span></p>
                </div>
                <div class="col-md-6">
                  <p><strong><i class="fas fa-chalkboard-teacher"></i> ENSEIGNANT :</strong> <span id="supprEnseignantSeance"></span></p>
                  <p><strong><i class="fas fa-door-open"></i> SALLE :</strong> <span id="supprSalleSeance"></span></p>
                </div>
              </div>
              <input type="hidden" id="supprIdSeance">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">
              <i class="fas fa-times"></i> ANNULER
            </button>
            <button type="button" class="btn btn-danger" id="btnConfirmerSuppression">
              <i class="fas fa-trash-alt"></i> CONFIRMER SUPPRESSION
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Génération Emploi du Temps -->
    <div class="modal fade" id="generateModal" tabindex="-1" role="dialog" aria-labelledby="generateModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="generateModalLabel">Générer un emploi du temps</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="formGenerateEmploi">
              <div class="form-group">
                <label for="genDateDebut">Date début</label>
                <input type="date" class="form-control" id="genDateDebut" name="date_debut" required 
                       placeholder="AAAA-MM-JJ" min="2020-01-01" max="2030-12-31">
              </div>
              <div class="form-group">
                <label for="genDateFin">Date fin</label>
                <input type="date" class="form-control" id="genDateFin" name="date_fin" required 
                       placeholder="AAAA-MM-JJ" min="2020-01-01" max="2030-12-31">
              </div>
              <div class="form-group">
                <label for="genPromotion">Promotion</label>
                <select class="form-control" id="genPromotion" name="idPM" required>
                  <option value="">Sélectionner une promotion</option>
                </select>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
            <button type="button" class="btn btn-primary" id="btnGenererEmploi">Générer</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="js/emploi_de_temps.js"></script>
    <script>
// Fonctions de notifications professionnelles
function showNotification(type, title, message, duration = 5000) {
    const container = document.getElementById('notificationContainer');
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    
    const iconMap = {
        'success': 'fas fa-check-circle',
        'error': 'fas fa-exclamation-circle',
        'warning': 'fas fa-exclamation-triangle',
        'info': 'fas fa-info-circle'
    };
    
    notification.innerHTML = `
        <div class="notification-header">
            <h6 class="notification-title">
                <i class="${iconMap[type]} notification-icon"></i>
                ${title}
            </h6>
            <button class="notification-close" onclick="this.parentElement.parentElement.remove()">&times;</button>
        </div>
        <p class="notification-message">${message}</p>
    `;
    
    container.appendChild(notification);
    
    // Animation d'entrée
    setTimeout(() => notification.classList.add('show'), 100);
    
    // Auto-suppression après durée
    if (duration > 0) {
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, duration);
    }
}

$(function() {
  // Gestion de l'attribut inert pour les modals (accessibilité)
  $('.modal').on('show.bs.modal', function() {
    $(this).removeAttr('inert');
  });
  
  $('.modal').on('hidden.bs.modal', function() {
    $(this).attr('inert', '');
  });
  
  // Fonction pour calculer la semaine (lundi à dimanche) à partir d'une date
  function getWeekDates(dateStr) {
    const date = new Date(dateStr);
    const dayOfWeek = date.getDay(); // 0 = dimanche, 1 = lundi, etc.
    
    // Calculer le lundi de la semaine
    const monday = new Date(date);
    const daysToMonday = dayOfWeek === 0 ? 6 : dayOfWeek - 1; // Si dimanche, aller au lundi précédent
    monday.setDate(date.getDate() - daysToMonday);
    
    // Calculer le dimanche de la semaine
    const sunday = new Date(monday);
    sunday.setDate(monday.getDate() + 6);
    
    return {
      debut: monday.toISOString().slice(0, 10), // Format YYYY-MM-DD
      fin: sunday.toISOString().slice(0, 10)
    };
  }
  
  // Si les champs de recherche sont pré-remplis (après redirection), lancer la recherche automatiquement
  if (
    $('#rechDateDebut').val() &&
    $('#rechDateFin').val() &&
    $('#rechPromotion').val()
  ) {
    setTimeout(function() {
      $('#formRechercheEmploi').submit();
    }, 1000);
  }
  
  // Si seulement une date est fournie dans l'URL, calculer la semaine complète
  if (
    $('#rechDateDebut').val() && 
    !$('#rechDateFin').val() && 
    $('#rechPromotion').val()
  ) {
    var weekDates = getWeekDates($('#rechDateDebut').val());
    $('#rechDateDebut').val(weekDates.debut);
    $('#rechDateFin').val(weekDates.fin);
    
    setTimeout(function() {
      $('#formRechercheEmploi').submit();
    }, 1000);
  }
  
  // Charger les promotions disponibles si les champs de recherche sont remplis
  if ($('#rechDateDebut').val() && $('#rechDateFin').val()) {
    $.ajax({
      url: 'api_emploi.php',
      type: 'POST',
      dataType: 'json',
      data: {
        action: 'charger_promotions',
        date_debut: $('#rechDateDebut').val(),
        date_fin: $('#rechDateFin').val(),
        type_seance: $('#rechTypeSeance').val() || 'tous'
      },
      success: function(response) {
        $('#rechPromotion').empty().append('<option value="">-- Sélectionner une promotion --</option>');
        if (response && response.length > 0) {
          response.forEach(p => {
            $('#rechPromotion').append(`<option value="${p.idPM}">${p.nom}</option>`);
          });
          // Si une promotion était déjà sélectionnée, la remettre
          var selectedPromotion = '<?= htmlspecialchars($_GET['idPM'] ?? '') ?>';
          if (selectedPromotion) {
            $('#rechPromotion').val(selectedPromotion);
          }
        }
      }
    });
  }
  
  function chargerPromotionsGenModal() {
    var dateDebut = $('#genDateDebut').val();
    var dateFin = $('#genDateFin').val();
    if (!dateDebut || !dateFin) {
      $('#genPromotion').html('<option value="">Sélectionner une promotion</option>');
      return;
    }
    $.ajax({
      url: 'get_disponibilites.php',
      type: 'GET',
      dataType: 'json',
      data: { type: 'promotion', dateDebut: dateDebut, dateFin: dateFin },
      success: function(data) {
        console.log('Réponse AJAX promotions:', data);
        var options = '<option value="">Sélectionner une promotion</option>';
        if (data && data.length > 0) {
          data.forEach(function(p) {
            options += `<option value="${p.idPM}">${p.nom}</option>`;
          });
        }
        $('#genPromotion').html(options);
        // Vérification HTML
        setTimeout(function() {
          console.log('HTML du select:', $('#genPromotion').html());
        }, 100);
      },
      error: function(xhr, status, error) {
        console.error('Erreur AJAX:', status, error, xhr.responseText);
      }
    });
  }
  $('#btnOpenGenerateModal').on('click', function() {
    $('#genDateDebut').val('');
    $('#genDateFin').val('');
    $('#genPromotion').html('<option value="">Sélectionner une promotion</option>');
    $('#generateModal').modal('show');
  });
  $('#genDateDebut, #genDateFin').on('change', chargerPromotionsGenModal);
  // Génération emploi du temps (AJAX)
  $('#btnGenererEmploi').on('click', function() {
    var dateDebut = $('#genDateDebut').val();
    var dateFin = $('#genDateFin').val();
    var idPM = $('#genPromotion').val();
    var dateRegex = /^\d{4}-\d{2}-\d{2}$/;
    // Debug: afficher les valeurs dans la console
    console.log('Debug dates:', { dateDebut: dateDebut, dateFin: dateFin, idPM: idPM });
    if (!dateDebut || !dateFin || !idPM) {
      return;
    }
    if (!dateRegex.test(dateDebut) || !dateRegex.test(dateFin)) {
      return;
    }
    // Animation du bouton
    var btn = $('#btnGenererEmploi');
    var originalText = btn.html();
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Génération...');
    // Debug: afficher les données qui vont être envoyées
    console.log('Données AJAX à envoyer:', {
      action: 'generer',
      promotionId: idPM,
      dateDebut: dateDebut,
      dateFin: dateFin
    });
    $.ajax({
      url: 'api_emploi.php',
      type: 'POST',
      dataType: 'json',
      data: {
        action: 'generer',
        promotionId: idPM,
        dateDebut: dateDebut,
        dateFin: dateFin
      },
      success: function(response) {
        btn.prop('disabled', false).html(originalText);
        console.log('Réponse API:', response);
        if (response.success) {
          showNotification('success', 'Génération réussie', 
            response.message + '\n' + (response.data ? response.data.length + ' séance(s) créée(s)' : ''));
          $('#generateModal').modal('hide');

          // Correction : calculer la semaine à partir de la date de début
          var weekDates = getWeekDates(dateDebut);
          $('#rechDateDebut').val(weekDates.debut);
          $('#rechDateFin').val(weekDates.fin);
          $('#rechTypeSeance').val('temporaire');

          // Fonction pour sélectionner la promotion et soumettre le formulaire
          function setPromotionAndSubmit() {
            $('#rechPromotion').val(idPM);
            // Vérification et debug
            if ($('#rechPromotion').val() == idPM) {
          $('#formRechercheEmploi').submit();
            } else {
              // Si la promotion n'est pas encore dans le select, attendre et réessayer
              setTimeout(setPromotionAndSubmit, 200);
            }
          }

          // Si le select est déjà rempli, on peut y aller tout de suite
          if ($('#rechPromotion option[value="' + idPM + '"]').length > 0) {
            setPromotionAndSubmit();
          } else {
            // Sinon, attendre que le select soit rempli par l'AJAX (charger_promotions)
            // On déclenche le changement de dates pour forcer le rechargement des promotions
            $('#rechDateDebut').trigger('change');
            setTimeout(setPromotionAndSubmit, 400);
          }
        } else {
          showNotification('error', 'Erreur de génération', response.message || 'Erreur inconnue');
        }
      },
      error: function(xhr, status, error) {
        btn.prop('disabled', false).html(originalText);
        console.error('Erreur AJAX:', { xhr: xhr, status: status, error: error });
        showNotification('error', 'Erreur de connexion', 'Erreur lors de la génération: ' + error);
      }
    });
  });

  $('#btnViderFormulaire').on('click', function() {
    $('#formAjoutSeance').trigger('reset');
    $('#formAjoutSeance select').val('');
    // Vider le tableau de l'emploi du temps
    $('.timetable-cell').each(function() {
      $(this).removeClass('has-course').css('background', '').html('<span class="add-icon"><i class="fas fa-plus"></i></span>');
    });
  });

  $('#btnViderTableau').on('click', function() {
    // Vider le tableau de l'emploi du temps
    $('.timetable-cell').each(function() {
      $(this).removeClass('has-course').css('background', '').html('<span class="add-icon"><i class="fas fa-plus"></i></span>');
    });
    // Vider les champs de recherche et d'infos
    $('#rechDateDebut').val('');
    $('#rechDateFin').val('');
    $('#rechPromotion').val('');
    $('#rechTypeSeance').val('tous');
    $('#info-annee').text('');
    $('#info-niveau').text('');
    $('#info-datedebut').text('');
    $('#info-datefin').text('');
  });

  // Publication des séances temporaires (AJAX)
  $('#btnPublierEmploi').on('click', function() {
    var idPM = $('#rechPromotion').val();
    var dateDebut = $('#rechDateDebut').val();
    var dateFin = $('#rechDateFin').val();
    if (!idPM) {
      showNotification('warning', 'Sélectionnez une promotion', 'Veuillez choisir une promotion à publier.');
      return;
    }
    // Animation du bouton
    var btn = $(this);
    var originalText = btn.html();
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Publication...');
    $.ajax({
      url: 'api_emploi.php',
      type: 'POST',
      dataType: 'json',
      data: {
        action: 'publier',
        promotionId: idPM
      },
      success: function(response) {
        btn.prop('disabled', false).html(originalText);
        if (response.success) {
          showNotification('success', 'Publication réussie', response.message || 'Séances publiées avec succès.');
          // Après publication, afficher la semaine courante et la promotion, en type definitive
          var weekDates = getWeekDates(dateDebut);
          $('#rechDateDebut').val(weekDates.debut);
          $('#rechDateFin').val(weekDates.fin);
          $('#rechTypeSeance').val('definitive');
          function setPromotionAndSubmit() {
            $('#rechPromotion').val(idPM);
            if ($('#rechPromotion').val() == idPM) {
              $('#formRechercheEmploi').submit();
            } else {
              setTimeout(setPromotionAndSubmit, 200);
            }
          }
          if ($('#rechPromotion option[value="' + idPM + '"]').length > 0) {
            setPromotionAndSubmit();
          } else {
            $('#rechDateDebut').trigger('change');
            setTimeout(setPromotionAndSubmit, 400);
          }
        } else {
          showNotification('error', 'Erreur de publication', response.message || 'Erreur inconnue');
        }
      },
      error: function(xhr, status, error) {
        btn.prop('disabled', false).html(originalText);
        showNotification('error', 'Erreur AJAX', 'Erreur lors de la publication : ' + error);
      }
    });
  });

  // Exécuter la procédure stockée: disponibilités des salles
  $('#btnExecDispoSalles').on('click', function() {
    var btn = $(this);
    var originalText = btn.html();
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Exécution...');
    $.ajax({
      url: 'api_emploi.php',
      type: 'POST',
      dataType: 'json',
      data: { action: 'executer_dispo_salles' },
      success: function(response) {
        if (response && response.success) {
          showNotification('success', 'Procédure exécutée', response.message || 'Mise à jour effectuée');
        } else {
          showNotification('error', 'Erreur', (response && response.message) || 'Une erreur est survenue');
        }
      },
      error: function(xhr, status, error) {
        showNotification('error', 'Erreur AJAX', 'Impossible d\'exécuter la procédure: ' + error);
      },
      complete: function() {
        btn.prop('disabled', false).html(originalText);
      }
    });
  });


});



    $('#formRechercheEmploi').off('submit').on('submit', function(e) {
        e.preventDefault();
        let dateDebut = $('#rechDateDebut').val();
        let dateFin = $('#rechDateFin').val();
        let idPM = $('#rechPromotion').val();
        let type = $('#rechTypeSeance').val();
        // Vérifier le format des dates
        if (!/^\d{4}-\d{2}-\d{2}$/.test(dateDebut) || !/^\d{4}-\d{2}-\d{2}$/.test(dateFin)) {
            showNotification('error', 'Format de date invalide', 'Utilisez le format AAAA-MM-JJ.');
            return;
        }
        if (!idPM) {
            showNotification('warning', 'Promotion manquante', 'Veuillez sélectionner une promotion.');
            return;
        }
        let formData = {
            action: 'rechercher_seances_promotion',
            idPM: idPM,
            date_debut: dateDebut,
            date_fin: dateFin,
            type_seance: type
        };
        console.log('Recherche envoyée :', formData);
        $.ajax({
            url: 'api_emploi.php',
            type: 'POST',
            dataType: 'json',
            data: formData,
            success: function(response) {
                console.log('Réponse recherche :', response);
                if (response.success && response.data.length > 0) {
                    remplirTableauStatique(response.data);
                    showNotification('success', 'Recherche terminée', response.data.length + ' séance(s) trouvée(s)');
                    // Harmonisation : forcer la sélection de la promotion recherchée et afficher dans Niveau
                    var idPM = formData.idPM;
                    $('#rechPromotion').val(idPM);
                    var promoText = $('#rechPromotion option:selected').text();
                    $('#info-niveau').text(promoText || '');
                    // Mettre à jour année académique
                    $('#info-annee').text(response.data[0].annee_academique || '');
                    // Correction : récupérer le niveau complet via details_emploi si idEPLTPS présent
                    var idEPLTPS = response.data[0].idEPLTPS || response.data[0].idEplTps || response.data[0].id_epltps;
                    if (idEPLTPS) updateNiveauFromDetails(idEPLTPS);
                } else {
                    showNotification('info', 'Aucun résultat', "Aucune séance trouvée pour cette période et cette promotion.");
                    $('.timetable-cell').each(function() {
                        $(this).removeClass('has-course').css('background', '').html('<span class=\"add-icon\"><i class=\"fas fa-plus\"></i></span>');
                    });
                    // Harmonisation : afficher la promotion comme pour les séances définitives
                    var promoText = $('#rechPromotion option:selected').text();
                    $('#info-niveau').text(promoText || '');
                    // Forçage affichage niveau après un délai pour éviter écrasement par d'autres scripts
                    setTimeout(function() {
                      var promoText2 = $('#rechPromotion option:selected').text();
                      console.log('Forçage affichage niveau :', promoText2);
                      $('#info-niveau').text(promoText2 || '');
                    }, 300);
                }
            },
            error: function(xhr, status, error) {
                showNotification('error', 'Erreur de recherche', "Erreur lors de la recherche. Détail : " + error);
            }
        });
    });

    // Après chaque recherche, récupérer le niveau complet via details_emploi si besoin
    function updateNiveauFromDetails(idEPLTPS) {
      if (!idEPLTPS) return;
      $.ajax({
        url: 'api_emploi.php',
        type: 'POST',
        dataType: 'json',
        data: { action: 'details_emploi', idEPLTPS: idEPLTPS },
        success: function(data) {
          if (data && data.success && data.details) {
            $('#info-annee').text(data.details.annee_academique || '');
            // Harmonisation : afficher la promotion sélectionnée dans le champ Niveau
            var promoText = $('#rechPromotion option:selected').text();
            $('#info-niveau').text(promoText || '');
          }
        }
      });
    }

    // Gestion du clic sur une cellule avec séance
    $(document).on('click', '.timetable-cell.has-course', function() {
      var cell = $(this);
      var seanceDataRaw = cell.data('seance') || {};
      var seanceData = normalizeSeanceData(seanceDataRaw);

      // Remplir les champs du modal de choix avec seanceData
      $('#choixDateSeance').text(seanceData.dateSeance);
      $('#choixJourSeance').text(seanceData.jourSemaine || cell.data('jour') || '');
      let heureTxt = '';
      if (seanceData.heureDebutSeance && seanceData.heureFinSeance) {
        heureTxt = seanceData.heureDebutSeance.slice(0,5) + '–' + seanceData.heureFinSeance.slice(0,5);
      } else {
        heureTxt = cell.data('heure') || '';
      }
      $('#choixHeureSeance').text(heureTxt);
      $('#choixPromotionSeance').text(seanceData.nomPromotion || $('#rechPromotion option:selected').text());
      // Statut
      let statutText = '';
      let statutClass = '';
      let statutVal = (seanceData.statut || '').toLowerCase();
      if (statutVal === 'prévue' || statutVal === 'prévu') {
        statutText = 'Prévue';
        statutClass = 'badge-primary';
      } else if (statutVal === 'annulee') {
        statutText = 'Annulée';
        statutClass = 'badge-danger';
      } else {
        statutText = 'Prévue';
        statutClass = 'badge-primary';
      }
      $('#choixStatutSeance').text(statutText).removeClass().addClass('badge ' + statutClass);
      // Type de séance
      let typeTxt = '';
      let typeVal = (seanceData.typeSeance || '').toLowerCase();
      if (typeVal === 'temporaire') typeTxt = 'Temporaire';
      else if (typeVal === 'definitive' || typeVal === 'définitive') typeTxt = 'Définitive';
      else typeTxt = '';
      $('#choixTypeSeance').text(typeTxt).removeClass().addClass('badge badge-info');
      $('#choixCoursSeance').text(seanceData.nomCR);
      $('#choixEnseignantSeance').text(seanceData.nomES);
      $('#choixSalleSeance').text(seanceData.nomSL);
      $('#choixEquipementSeance').text(seanceData.equipements);
      if (statutVal === 'annulee' && seanceData.raison_annulation) {
        $('#choixRaisonAnnulation').text(seanceData.raison_annulation);
        $('#choixAnnulationInfo').show();
      } else {
        $('#choixAnnulationInfo').hide();
      }
      $('#choixSeanceModal').data('idSeance', seanceData.idSeance);
      $('#choixSeanceModal').data('seanceData', seanceData);
      $('#choixSeanceModal').modal('show');
    });

    // Bouton Modifier dans le modal de choix
    $('#btnModifierChoix').on('click', function() {
      var seanceData = $('#choixSeanceModal').data('seanceData');
      // Remplir les champs du modal de modification
      $('#modifIdSeance').val(seanceData.idSeance);
      $('#modifPromotion').val(seanceData.idPM);
      $('#modifHeureDebut').val(seanceData.heureDebutSeance);
      $('#modifHeureFin').val(seanceData.heureFinSeance);
      $('#modifDate').val(seanceData.dateSeance);
      // Promotion affichage
      $('#modifPromotionAffichage').val(seanceData.nomPromotion || $('#rechPromotion option:selected').text());
      // Charger les sélecteurs avec les valeurs actuelles (enseignant, cours, salle, équipements)
      chargerSelecteursModification(seanceData);
      $('#modifStatut').val(seanceData.statut);
      if (seanceData.statut === 'annulee') {
        $('#modifRaisonAnnulation').val(seanceData.raison_annulation || '');
        $('#modifRaisonAnnulationGroup').show();
      } else {
        $('#modifRaisonAnnulationGroup').hide();
      }
      let eqModif = Array.isArray(seanceData.equipements) ? seanceData.equipements.join(', ') : seanceData.equipements;
      $('#modifEquipementAffichage').text(eqModif);
      $('#choixSeanceModal').modal('hide');
      $('#modifierSeanceModal').modal('show');
    });

    // Bouton Supprimer dans le modal de choix
    $('#btnSupprimerChoix').on('click', function() {
      var seanceData = $('#choixSeanceModal').data('seanceData');
      var idSeance = seanceData.idSeance || seanceData.idTempSeance || '';
      var typeSeance = seanceData.typeSeance || seanceData.type || '';
      if (!typeSeance) {
        if (seanceData.idTempSeance) typeSeance = 'temporaire';
        else typeSeance = 'definitive';
      }
      $('#supprIdSeance').val(idSeance);
      $('#supprTypeSeance').val(typeSeance); // Ajout champ caché
      // Afficher le statut et le type dans le modal de suppression
      var statutSeance = seanceData.statutSeance || seanceData.statut || '';
      var typeSeance = seanceData.typeSeance || seanceData.type || '';
      if (!typeSeance) {
        if (seanceData.idTempSeance) typeSeance = 'temporaire';
        else typeSeance = 'definitive';
      }
      $('#supprStatutSeance').text(statutSeance ? statutSeance.charAt(0).toUpperCase() + statutSeance.slice(1) : '');
      $('#supprTypeSeance').text(typeSeance ? typeSeance.charAt(0).toUpperCase() + typeSeance.slice(1) : '');
      // ... reste du code inchangé ...
      $('#supprDateSeance').text(seanceData.dateSeance);
      let heureSuppr = '';
      if (seanceData.heureDebutSeance && seanceData.heureFinSeance) {
        heureSuppr = seanceData.heureDebutSeance.slice(0,5) + '–' + seanceData.heureFinSeance.slice(0,5);
      } else {
        heureSuppr = seanceData.plage_horaire || '';
      }
      $('#supprHeureSeance').text(heureSuppr);
      $('#supprPromotionSeance').text(seanceData.nomPromotion || $('#rechPromotion option:selected').text());
      $('#supprCoursSeance').text(seanceData.nomCR);
      $('#supprEnseignantSeance').text(seanceData.nomES);
      $('#supprSalleSeance').text(seanceData.nomSL);
      let eqSuppr = Array.isArray(seanceData.equipements) ? seanceData.equipements.join(', ') : seanceData.equipements;
      $('#supprEquipementSeance').text(eqSuppr);
      $('#choixSeanceModal').modal('hide');
      $('#supprimerSeanceModal').modal('show');
    });

    // Fonction pour charger les sélecteurs dans le modal de modification
    function chargerSelecteursModification(seanceData) {
      // Charger les promotions
      $.ajax({
        url: 'api_emploi.php',
        type: 'POST',
        dataType: 'json',
        data: { action: 'charger_promotions' },
        success: function(response) {
          $('#modifPromotion').empty().append('<option value="">Sélectionner une promotion</option>');
          if (response && response.length > 0) {
            response.forEach(p => {
              $('#modifPromotion').append(`<option value="${p.idPM}" ${p.idPM == seanceData.idPM ? 'selected' : ''}>${p.nom}</option>`);
            });
          }
        }
      });
      
      // Charger les enseignants
      $.ajax({
        url: 'api_emploi.php',
        type: 'POST',
        dataType: 'json',
        data: { action: 'charger_enseignants' },
        success: function(response) {
          $('#modifEnseignant').empty().append('<option value="">Sélectionner un enseignant</option>');
          if (response && response.length > 0) {
            response.forEach(e => {
              $('#modifEnseignant').append(`<option value="${e.idES}" ${e.idES == seanceData.idES ? 'selected' : ''}>${e.nom}</option>`);
            });
          }
        }
      });
      
      // Charger les cours
      $.ajax({
        url: 'api_emploi.php',
        type: 'POST',
        dataType: 'json',
        data: { action: 'charger_cours' },
        success: function(response) {
          $('#modifCours').empty().append('<option value="">Sélectionner un cours</option>');
          if (response && response.length > 0) {
            response.forEach(c => {
              $('#modifCours').append(`<option value="${c.idCR}" ${c.idCR == seanceData.idCR ? 'selected' : ''}>${c.nom}</option>`);
            });
          }
        }
      });
      
      // Charger les salles
      $.ajax({
        url: 'api_emploi.php',
        type: 'POST',
        dataType: 'json',
        data: { action: 'charger_salles' },
        success: function(response) {
          $('#modifSalle').empty().append('<option value="">Sélectionner une salle</option>');
          if (response && response.length > 0) {
            response.forEach(s => {
              $('#modifSalle').append(`<option value="${s.idSL}" ${s.idSL == seanceData.idSL ? 'selected' : ''}>${s.nom}</option>`);
            });
          }
        }
      });
      
      // Charger les équipements
      $.ajax({
        url: 'api_emploi.php',
        type: 'POST',
        dataType: 'json',
        data: { action: 'charger_equipements' },
        success: function(response) {
          $('#modifEquipement').empty().append('<option value="">Sélectionner équipement</option>');
          let equipementsMap = {};
          if (response && response.length > 0) {
            response.forEach(e => {
              equipementsMap[e.idEQ] = e;
              let selected = '';
              if (
                (seanceData.idEQ && seanceData.idEQ == e.idEQ) ||
                (seanceData.nomEQ && seanceData.nomEQ == e.nom) ||
                (seanceData.equipements && seanceData.equipements == e.nom) ||
                (seanceData.etatEQ && seanceData.etatEQ == e.etat) ||
                (seanceData.typeEQ && seanceData.typeEQ == e.type)
              ) {
                selected = 'selected';
              }
              $('#modifEquipement').append(`<option value="${e.idEQ}" ${selected}>${e.nom}</option>`);
            });

          }
          // Stocker la map pour l'affichage dynamique
          $('#modifEquipement').data('equipementsMap', equipementsMap);
          // Afficher l'info si déjà sélectionné
          let selectedId = $('#modifEquipement').val();
          if (selectedId && equipementsMap[selectedId]) {
            $('#modifEquipementInfo').text(equipementsMap[selectedId].description || equipementsMap[selectedId].caracteristiques || '');
            $('#modifEquipementAffichage').text(equipementsMap[selectedId].nom || '');
          } else {
            $('#modifEquipementInfo').text('');
            $('#modifEquipementAffichage').text('');
          }
        }
      });
    }

    // Gestion du changement de statut dans le modal de modification
    $('#modifStatut').on('change', function() {
      if ($(this).val() === 'annulee') {
        $('#modifRaisonAnnulationGroup').show();
      } else {
        $('#modifRaisonAnnulationGroup').hide();
      }
    });

    // Confirmation de suppression
    $('#btnConfirmerSuppression').on('click', function() {
      var idSeance = $('#supprIdSeance').val();
      var typeSeance = $('#supprTypeSeance').val();
      var btn = $(this);
      var originalText = btn.html();
      btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Suppression...');
      $.ajax({
        url: 'api_emploi.php',
        type: 'POST',
        dataType: 'json',
        data: {
          action: 'supprimer_seance',
          idSeance: idSeance,
          typeSeance: typeSeance
        },
        success: function(response) {
          btn.prop('disabled', false).html(originalText);
          if (response.success) {
            showNotification('success', 'Suppression réussie', 'La séance a été supprimée avec succès.');
            $('#formRechercheEmploi').submit();
          } else {
            showNotification('error', 'Erreur de suppression', response.message || 'Erreur inconnue');
          }
          $('#supprimerSeanceModal').modal('hide');
        },
        error: function(xhr, status, error) {
          btn.prop('disabled', false).html(originalText);
          showNotification('error', 'Erreur AJAX', 'Erreur lors de la suppression : ' + error);
        }
      });
    });

    // Sauvegarde des modifications
    $('#btnSauvegarderModif').on('click', function() {
      // Injecte les champs hidden AVANT de sérialiser le formulaire
      const creneau = $('#modifCreneau').val();
      if (creneau) {
        const [debut, fin] = creneau.split('-');
        $('#modifHeureDebutHidden, #modifHeureFinHidden').remove();
        $('<input>').attr({type:'hidden',id:'modifHeureDebutHidden',name:'heureDebutSeance'}).val(debut).appendTo('#formModifierSeance');
        $('<input>').attr({type:'hidden',id:'modifHeureFinHidden',name:'heureFinSeance'}).val(fin).appendTo('#formModifierSeance');
      }
      var formData = $('#formModifierSeance').serialize();
      
      // Animation du bouton
      var btn = $(this);
      var originalText = btn.html();
      btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Enregistrement...');
      
      // Appel AJAX pour modifier
      $.ajax({
        url: 'api_emploi.php',
        type: 'POST',
        dataType: 'json',
        data: formData + '&action=modifier_seance',
        success: function(response) {
          btn.prop('disabled', false).html(originalText);
          if (response.success) {
            showNotification('success', 'Modification réussie', 'La séance a été modifiée avec succès.');
            // Recharger l'emploi du temps
            $('#formRechercheEmploi').submit();
          } else {
            showNotification('error', 'Erreur de modification', response.message || 'Erreur inconnue');
          }
          $('#modifierSeanceModal').modal('hide');
        },
        error: function(xhr, status, error) {
          btn.prop('disabled', false).html(originalText);
          showNotification('error', 'Erreur AJAX', 'Erreur lors de la modification : ' + error);
        }
      });
    });

    // Affichage dynamique des infos équipement
    $('#modifEquipement').off('change').on('change', function() {
      let equipementsMap = $(this).data('equipementsMap') || {};
      let selectedId = $(this).val();
      if (selectedId && equipementsMap[selectedId]) {
        $('#modifEquipementInfo').text(equipementsMap[selectedId].description || equipementsMap[selectedId].caracteristiques || '');
        $('#modifEquipementAffichage').text(equipementsMap[selectedId].nom || '');
      } else {
        $('#modifEquipementInfo').text('');
        $('#modifEquipementAffichage').text('');
      }
    });

</script>
<script>
$(function() {
  $('.modal').on('hide.bs.modal', function() {
    $(this).find(':focus').blur();
  });                                                                                                                                                                                                                      
});
</script>
<script>
$(document).ready(function() {
    function chargerSallesDisponibles() {
        const date = $('#date').val();
        const heure_debut = $('#heure_debut').val();
        const heure_fin = $('#heure_fin').val();
        const idSeance = $('#idSeance').val() || $('#id').val(); // champ caché id de la séance
        const type = $('#type').val(); // champ caché type
        const salleActuelle = $('#idSL').data('salle-actuelle') || $('#idSL').attr('data-salle-actuelle') || $('#idSL').val();

        if (date && heure_debut && heure_fin) {
            $.ajax({
                url: 'fetch_salles_disponibles.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    date: date,
                    heure_debut: heure_debut,
                    heure_fin: heure_fin,
                    idSeance: idSeance,
                    type: type
                },
                success: function(response) {
                    let options = '<option value="">Sélectionner une salle</option>';
                    let salleTrouvee = false;
                    if (response.salles && response.salles.length > 0) {
                        response.salles.forEach(function(s) {
                            if (s.idSL == salleActuelle) salleTrouvee = true;
                            options += `<option value="${s.idSL}"${s.idSL == salleActuelle ? ' selected' : ''}>${s.nomSL}</option>`;
                        });
                    }
                    // Si la salle actuelle n'est pas dispo, l'ajouter
                    if (salleActuelle && !salleTrouvee) {
                        options += `<option value="${salleActuelle}" selected>Salle initiale (non disponible)</option>`;
                    }
                    $('#idSL').html(options);
                    // Charger les équipements de la salle sélectionnée
                    chargerEquipements($('#idSL').val());
                }
            });
        }
    }

    // Déclencher le chargement quand la date/heure change
    $('#date, #heure_debut, #heure_fin').change(chargerSallesDisponibles);

    // Charger les salles au premier affichage
    chargerSallesDisponibles();

    // Afficher les équipements quand on change de salle
    $('#idSL').change(function() {
        chargerEquipements($(this).val());
    });

    function chargerEquipements(idSL) {
        // Récupère l'équipement initial de la séance
        const eqActuel = $('#idEQ').data('eq-actuel') || $('#eq_initial').val() || $('#idEQ').attr('data-eq-actuel') || $('#idEQ').val();
        if (!idSL) {
            $('#idEQ').html('<option value="">Sélectionner équipement</option>');
            $('#equipements_salle').html('');
            return;
        }
        $.ajax({
            url: 'fetch_equipements.php',
            type: 'POST',
            data: { idSL: idSL },
            dataType: 'json',
            success: function(response) {
                let options = '<option value="">Sélectionner équipement</option>';
                let eqTrouve = false;
                if (response.equipements && response.equipements.length > 0) {
                    response.equipements.forEach(function(e) {
                        if (e.idEQ == eqActuel) eqTrouve = true;
                        options += `<option value="${e.idEQ}"${e.idEQ == eqActuel ? ' selected' : ''}>${e.nomEQ}</option>`;
                    });
                }
                // Si l'équipement initial n'est pas dispo, l'ajouter
                if (eqActuel && !eqTrouve) {
                    options += `<option value="${eqActuel}" selected>Équipement initial (non disponible)</option>`;
                }
                $('#idEQ').html(options);
            }
        });
    }
});
</script>
<script>
// Fonction utilitaire pour harmoniser les noms de champs d'une séance
function normalizeSeanceData(data) {
  return {
    idSeance: data.idSeance || data.id_seance || '',
    typeSeance: data.typeSeance || data.type_seance || data.type || '',
    idCR: data.idCR || data.id_cr || '',
    nomCR: data.nomCR || data.nom_cours || '',
    idES: data.idES || data.id_enseignant || '',
    nomES: data.nomES || data.nom_enseignant || '',
    idPM: data.idPM || data.id_promotion || '',
    nomPromotion: data.nom_promotion || data.nomPromotion || '',
    idSL: data.idSL || data.id_salle || '',
    nomSL: data.nomSL || data.nom_salle || '',
    dateSeance: data.dateSeance || data.date_seance || '',
    heureDebutSeance: data.heureDebutSeance || data.heure_debut || '',
    heureFinSeance: data.heureFinSeance || data.heure_fin || '',
    statut: data.statutSeance || data.statut || data.statut_seance || '',
    equipements: data.equipements || data.nomEQ || data.nom_equipement || '',
    couleur_fond: data.couleur_fond || '',
    idEPLTPS: data.idEPLTPS || data.id_epltps || '',
    jourSemaine: data.jour_semaine || data.jourSemaine || '',
    plage_horaire: data.plage_horaire || '',
    raison_annulation: data.raison_annulation || '',
    // Ajoute d'autres champs si besoin
  };
}
</script>
<script>
// --- LOGIQUE DYNAMIQUE POUR LE FORMULAIRE DE MODIFICATION ---
function chargerEnseignantsDisponibles() {
  const date = $('#modifDate').val();
  const hDebut = $('#modifHeureDebut').val();
  const hFin = $('#modifHeureFin').val();
  const idPM = $('#modifPromotion').val() || $('#modifPromotion').data('idpm') || '';
  if (date && hDebut && hFin && idPM) {
    $.ajax({
      url: 'ajax_disponibilites_dynamiques.php',
      method: 'GET',
      data: { action: 'enseignants', date: date, heure_debut: hDebut, heure_fin: hFin, idPM: idPM },
      success: function (data) {
        let enseignants = [];
        try { enseignants = data; if (!Array.isArray(enseignants)) enseignants = JSON.parse(data); } catch(e) {}
        $('#modifEnseignant').empty();
        if (enseignants.length > 0) {
          $('#modifEnseignant').append('<option value="">Choisir enseignant</option>');
          enseignants.forEach(e => {
            $('#modifEnseignant').append(`<option value="${e.idES}">${e.nom}</option>`);
          });
        } else {
          $('#modifEnseignant').append('<option value="">Aucun enseignant disponible</option>');
        }
        const current = $('#modifEnseignant').data('current');
        if (current) $('#modifEnseignant').val(current);
      }
    });
  }
}
function chargerSallesDisponibles() {
  const date = $('#modifDate').val();
  const hDebut = $('#modifHeureDebut').val();
  const hFin = $('#modifHeureFin').val();
  if (date && hDebut && hFin) {
    $.ajax({
      url: 'ajax_disponibilites_dynamiques.php',
      method: 'GET',
      data: { action: 'salles', date: date, heure_debut: hDebut, heure_fin: hFin },
      success: function (data) {
        let salles = [];
        try { salles = data; if (!Array.isArray(salles)) salles = JSON.parse(data); } catch(e) {}
        $('#modifSalle').empty().append('<option value="">Choisir salle</option>');
        salles.forEach(s => {
          $('#modifSalle').append(`<option value="${s.idSL}">${s.nom}</option>`);
        });
        const current = $('#modifSalle').data('current');
        if (current) $('#modifSalle').val(current);
      }
    });
  }
}
function chargerCoursDisponibles() {
  const idES = $('#modifEnseignant').val();
  const date = $('#modifDate').val();
  const hDebut = $('#modifHeureDebut').val();
  const hFin = $('#modifHeureFin').val();
  const idPM = $('#modifPromotion').val() || $('#modifPromotion').data('idpm') || '';
  if (idES && date && hDebut && hFin && idPM) {
    $.ajax({
      url: 'ajax_disponibilites_dynamiques.php',
      method: 'GET',
      data: { action: 'cours', idES: idES, idPM: idPM, date: date, heure_debut: hDebut, heure_fin: hFin },
      success: function (data) {
        let cours = [];
        try { cours = data; if (!Array.isArray(cours)) cours = JSON.parse(data); } catch(e) {}
        $('#modifCours').empty();
        if (cours.length > 0) {
          $('#modifCours').append('<option value="">Choisir cours</option>');
          cours.forEach(c => {
            $('#modifCours').append(`<option value="${c.idCR}">${c.nom}</option>`);
          });
        } else {
          $('#modifCours').append('<option value="">Aucun cours disponible</option>');
        }
        const current = $('#modifCours').data('current');
        if (current) $('#modifCours').val(current);
      }
    });
  }
}
function chargerEquipementsSalle() {
  const idSL = $('#modifSalle').val();
  if (idSL) {
    $.ajax({
      url: 'ajax_disponibilites_dynamiques.php',
      method: 'GET',
      data: { action: 'equipements', idSL: idSL },
      success: function (data) {
        let eqs = [];
        try { eqs = data; if (!Array.isArray(eqs)) eqs = JSON.parse(data); } catch(e) {}
        $('#modifEquipement').empty().append('<option value="">Sélectionner équipement</option>');
        if (Array.isArray(eqs)) {
          eqs.forEach(e => {
            $('#modifEquipement').append(`<option value="${e.idEQ}">${e.nomEQ}</option>`);
          });
        } else if (typeof eqs === 'string') {
          $('#modifEquipement').append(`<option value="">${eqs}</option>`);
        }
        const current = $('#modifEquipement').data('current');
        if (current) $('#modifEquipement').val(current);
      },
      error: function () {
        $('#modifEquipement').empty().append('<option value="">Erreur de chargement</option>');
      }
    });
  } else {
    $('#modifEquipement').empty().append('<option value="">Sélectionner équipement</option>');
  }
}
// Déclencheurs dynamiques
$('#modifDate, #modifHeureDebut, #modifHeureFin').on('change', function() {
  chargerEnseignantsDisponibles();
  chargerSallesDisponibles();
  $('#modifEnseignant').val('');
  $('#modifCours').empty().append('<option value="">Choisir cours</option>');
  $('#modifSalle').val('');
  $('#modifEquipement').empty().append('<option value="">Sélectionner équipement</option>');
});
$('#modifEnseignant').on('change', function() {
  chargerCoursDisponibles();
  $('#modifCours').val('');
});
$('#modifSalle').on('change', function() {
  chargerEquipementsSalle();
  $('#modifEquipement').val('');
});
$('#modifierSeanceModal').on('show.bs.modal', function() {
  $('#modifEnseignant').data('current', $('#modifEnseignant').val());
  $('#modifCours').data('current', $('#modifCours').val());
  $('#modifSalle').data('current', $('#modifSalle').val());
  $('#modifEquipement').data('current', $('#modifEquipement').val());

  // Correction : récupérer la plage horaire depuis les données de la séance (data-seanceData du modal de choix)
  var seanceData = $('#choixSeanceModal').data('seanceData') || {};
  var heureDebut = seanceData.heureDebutSeance || '';
  var heureFin = seanceData.heureFinSeance || '';
  if (heureDebut && heureFin) {
    var creneauVal = heureDebut.slice(0,5) + '-' + heureFin.slice(0,5);
    $('#modifCreneau').val(creneauVal);
  } else {
    $('#modifCreneau').val('');
  }
});
</script>
<!-- MODAL D'AIDE POUR LE FORMULAIRE DE MODIFICATION -->
<div class="modal fade" id="aideModifSeanceModal" tabindex="-1" role="dialog" aria-labelledby="aideModifSeanceLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background:#e3e8ef; color:#232b6c; padding:0.7rem 1rem;">
        <h6 class="modal-title" id="aideModifSeanceLabel"><i class="fas fa-info-circle"></i> Aide</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body" style="font-size:0.95em; color:#232b6c;">
        <ul style="padding-left:1.1em;">
          <li><b>Promotion</b> : affichée, non modifiable.</li>
          <li><b>Date, Heure début/fin</b> : choisissez librement le créneau.</li>
          <li><b>Enseignant</b> : seuls les enseignants disponibles à ce créneau sont proposés.</li>
          <li><b>Cours</b> : après choix de l'enseignant, seuls ses cours disponibles à ce créneau sont proposés.</li>
          <li><b>Salle</b> : seules les salles libres à ce créneau sont proposées.</li>
          <li><b>Équipement</b> : après choix de la salle, seuls les équipements de cette salle sont proposés.</li>
        </ul>
        <div class="mt-2"><i class="fas fa-magic"></i> <b>Tout se met à jour automatiquement</b> selon vos choix pour éviter les conflits d'emploi du temps.</div>
      </div>
    </div>
  </div>
</div>
<script>
$('#btnInfoModifSeance').on('click', function(e) {
  e.preventDefault();
  $('#aideModifSeanceModal').modal('show');
});
</script>
<script>
// ... existing code ...
function chargerEquipementsSalle() {
  const idSL = $('#modifSalle').val();
  if (idSL) {
    $.ajax({
      url: 'ajax_disponibilites_dynamiques.php',
      method: 'GET',
      data: { action: 'equipements', idSL: idSL },
      success: function (data) {
        let eqs = [];
        try { eqs = data; if (!Array.isArray(eqs)) eqs = JSON.parse(data); } catch(e) {}
        $('#modifEquipement').empty().append('<option value="">Sélectionner équipement</option>');
        if (Array.isArray(eqs)) {
          eqs.forEach(e => {
            $('#modifEquipement').append(`<option value="${e.idEQ}">${e.nomEQ}</option>`);
          });
        } else if (typeof eqs === 'string') {
          $('#modifEquipement').append(`<option value="">${eqs}</option>`);
        }
        const current = $('#modifEquipement').data('current');
        if (current) $('#modifEquipement').val(current);
      },
      error: function () {
        $('#modifEquipement').empty().append('<option value="">Erreur de chargement</option>');
      }
    });
  } else {
    $('#modifEquipement').empty().append('<option value="">Sélectionner équipement</option>');
  }
}
// ... existing code ...
// Ajout : remplissage automatique des heures selon le créneau choisi
$('#modifCreneau').on('change', function() {
  const val = $(this).val();
  if (val) {
    const [debut, fin] = val.split('-');
    $('#modifHeureDebut').val(debut);
    $('#modifHeureFin').val(fin);
  } else {
    $('#modifHeureDebut').val('');
    $('#modifHeureFin').val('');
  }
});
// ... existing code ...
</script>
<script>
// ... existing code ...
// Ajout : lors de la soumission du formulaire de modification, extraire heure début/fin du créneau
$('#formModifierSeance').on('submit', function(e) {
  e.preventDefault(); // Empêche la soumission immédiate
  const creneau = $('#modifCreneau').val();
  if (creneau) {
    const [debut, fin] = creneau.split('-');
    // Supprime les anciens champs hidden s'ils existent
    $('#modifHeureDebutHidden, #modifHeureFinHidden').remove();
    // Ajoute les nouveaux champs hidden
    $('<input>').attr({type:'hidden',id:'modifHeureDebutHidden',name:'heureDebutSeance'}).val(debut).appendTo('#formModifierSeance');
    $('<input>').attr({type:'hidden',id:'modifHeureFinHidden',name:'heureFinSeance'}).val(fin).appendTo('#formModifierSeance');
  }
  // Soumet le formulaire après injection
  this.submit();
});
// ... existing code ...
</script>

<script>
// ... existing code ...
// Gestionnaires de clic pour les boutons
$('#btnToutesDisposEnseignants').on('click', function() {
  voirToutesDisponibilitesEnseignants();
});
$('#btnToutesDisposSalles').on('click', function() {
  voirToutesDisponibilites();
});
// Fonctions pour charger les disponibilités (copiées/adaptées)
function voirToutesDisponibilitesEnseignants() {
  $('#toutesDisponibilitesEnseignantsModal').modal('show');
  $('#toutesDisponibilitesEnseignantsTableBody').html('<tr><td colspan="9" class="text-center"><i class="fas fa-spinner fa-spin"></i> Chargement en cours...</td></tr>');
  $.ajax({
    url: 'get_all_disponibilites_enseignants.php',
    type: 'GET',
    dataType: 'json',
    success: function(data) {
      if (data.error) {
        $('#toutesDisponibilitesEnseignantsTableBody').html('<tr><td colspan="9" class="text-center text-danger">Erreur: ' + data.error + '</td></tr>');
        return;
      }
      $('#toutesDisponibilitesEnseignantsTableBody').empty();
      if (data.disponibilites && data.disponibilites.length > 0) {
        data.disponibilites.forEach(function(dispo) {
          let rowClass = '';
          let badgeClass = '';
          let statutText = '';
          switch(dispo.statut) {
            case 'disponible': rowClass = 'table-success'; badgeClass = 'badge-success'; statutText = 'Disponible'; break;
            case 'indisponible': rowClass = 'table-danger'; badgeClass = 'badge-danger'; statutText = 'Indisponible'; break;
            case 'annulé': rowClass = 'table-warning'; badgeClass = 'badge-warning'; statutText = 'Annulé'; break;
            default: rowClass = 'table-secondary'; badgeClass = 'badge-secondary'; statutText = dispo.statut || 'Inconnu';
          }
          const row = `
            <tr class="${rowClass}">
              <td>${dispo.enseignant || ''}</td>
              <td>${dispo.filiere || ''}</td>
              <td>${dispo.cours || ''}</td>
              <td>${dispo.niveau || ''}</td>
              <td>${dispo.jour || ''}</td>
              <td>${dispo.dateDSPES ? formatDateFr(dispo.dateDSPES) : ''}</td>
              <td>${dispo.heure_debut || ''}</td>
              <td>${dispo.heure_fin || ''}</td>
              <td><span class="badge ${badgeClass}">${statutText}</span></td>
            </tr>
          `;
          $('#toutesDisponibilitesEnseignantsTableBody').append(row);
        });
      } else {
        $('#toutesDisponibilitesEnseignantsTableBody').append('<tr><td colspan="9" class="text-center text-muted">Aucune disponibilité enregistrée</td></tr>');
      }
    },
    error: function(xhr, status, error) {
      $('#toutesDisponibilitesEnseignantsTableBody').html('<tr><td colspan="9" class="text-center text-danger">Erreur lors du chargement des disponibilités</td></tr>');
    }
  });
}
function voirToutesDisponibilites() {
  $('#toutesDisponibilitesModal').modal('show');
  $('#toutesDisponibilitesTableBody').html('<tr><td colspan="9" class="text-center"><i class="fas fa-spinner fa-spin"></i> Chargement en cours...</td></tr>');
  $.ajax({
    url: 'get_all_disponibilites.php',
    type: 'GET',
    dataType: 'json',
    success: function(data) {
      if (data.error) {
        $('#toutesDisponibilitesTableBody').html('<tr><td colspan="9" class="text-center text-danger">Erreur: ' + data.error + '</td></tr>');
        return;
      }
      $('#toutesDisponibilitesTableBody').empty();
      if (data.disponibilites && data.disponibilites.length > 0) {
        data.disponibilites.forEach(function(d) {
          const statut = d.statutDSPSLT || '';
          let badgeClass = 'badge-secondary';
          let statutLabel = 'Non défini';
          if (statut) {
            if (statut === 'disponible') { badgeClass = 'badge-success'; statutLabel = 'Disponible'; }
            else if (statut === 'indisponible') { badgeClass = 'badge-danger'; statutLabel = 'Indisponible'; }
            else if (statut === 'réservé') { badgeClass = 'badge-warning'; statutLabel = 'Réservé'; }
            else if (statut === 'maintenance') { badgeClass = 'badge-info'; statutLabel = 'Maintenance'; }
            else { badgeClass = 'badge-secondary'; statutLabel = statut.charAt(0).toUpperCase() + statut.slice(1); }
          }
          const row = `
            <tr class="${badgeClass}">
              <td>${d.nomSL || ''}</td>
              <td>${d.nomCampus || ''}</td>
              <td>${d.filiere || ''}</td>
              <td>${d.jourDSPSLT || ''}</td>
              <td>${d.dateDSPSLT || ''}</td>
              <td>${d.heureDebutDSPSLT || ''}</td>
              <td>${d.heureFinDSPSLT || ''}</td>
              <td><span class="badge ${badgeClass}">${statutLabel}</span></td>
            </tr>
          `;
          $('#toutesDisponibilitesTableBody').append(row);
        });
      } else {
        $('#toutesDisponibilitesTableBody').append('<tr><td colspan="9" class="text-center text-muted">Aucune disponibilité enregistrée</td></tr>');
      }
    },
    error: function(xhr, status, error) {
      $('#toutesDisponibilitesTableBody').html('<tr><td colspan="9" class="text-center text-danger">Erreur lors du chargement des données</td></tr>');
    }
  });
}
// Fonctions utilitaires pour les filtres (copiées)
function normalizeStatut(str) {
  return (str || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/\s+/g, '');
}
function padTime(str) {
  str = (str || '').trim();
  if (/^\d:\d{2}$/.test(str)) return '0' + str;
  if (/^\d{2}:\d{2}$/.test(str)) return str;
  return str;
}
function normalizeCreneau(debut, fin) {
  return padTime(debut) + '-' + padTime(fin);
}
function filterDisponibilitesEnseignants() {
  const jour = $('#filterJourEns').val();
  const creneau = $('#filterCreneauEns').val();
  const statut = $('#filterStatutEns').val();
  const date = $('#filterDateEns').val();
  $('#toutesDisponibilitesEnseignantsTableBody tr').each(function() {
    const row = $(this);
    let show = true;
    if (jour && row.find('td').eq(4).text() !== jour) show = false;
    if (creneau) {
      const debut = row.find('td').eq(6).text().trim().slice(0,5);
      const fin = row.find('td').eq(7).text().trim().slice(0,5);
      const rowCreneau = normalizeCreneau(debut, fin);
      if (rowCreneau !== creneau) show = false;
    }
    if (date) {
      const rowDate = row.find('td').eq(5).text();
      const dateParts = date.split('-');
      const dateFr = dateParts[2] + '/' + dateParts[1] + '/' + dateParts[0];
      if (rowDate !== dateFr && rowDate !== date) show = false;
    }
    if (statut) {
      const badge = normalizeStatut(row.find('td').eq(8).find('span').text());
      const statutFilter = normalizeStatut(statut);
      if (badge !== statutFilter) show = false;
    }
    row.toggle(show);
  });
}
function filterToutesDisponibilites() {
  const jour = $('#filterJour').val();
  const creneau = $('#filterCreneau').val();
  const statut = $('#filterStatut').val();
  const date = $('#filterDateSalle').val();
  $('#toutesDisponibilitesTableBody tr').each(function() {
    const row = $(this);
    const rowJour = row.find('td').eq(3).text().toLowerCase().trim();
    let rowHeureDebut = row.find('td').eq(5).text().trim().slice(0,5);
    let rowHeureFin = row.find('td').eq(6).text().trim().slice(0,5);
    const rowStatut = normalizeStatut(row.find('td').eq(7).find('span').text());
    let creneauMatch = true;
    if (creneau) {
      const rowCreneau = normalizeCreneau(rowHeureDebut, rowHeureFin);
      creneauMatch = (rowCreneau === creneau);
    }
    const jourMatch = !jour || rowJour === jour.toLowerCase();
    let statutMatch = true;
    if (statut) {
      statutMatch = rowStatut === normalizeStatut(statut);
    }
    let dateMatch = true;
    if (date) {
      const rowDate = row.find('td').eq(4).text();
      // Format YYYY-MM-DD ou DD/MM/YYYY
      const dateParts = date.split('-');
      const dateFr = dateParts[2] + '/' + dateParts[1] + '/' + dateParts[0];
      dateMatch = (rowDate === dateFr || rowDate === date);
    }
    if (jourMatch && creneauMatch && statutMatch && dateMatch) {
      row.show();
    } else {
      row.hide();
    }
  });
}
function formatDateFr(dateStr) {
  if (!dateStr) return '';
  const d = new Date(dateStr);
  if (!isNaN(d.getTime())) {
    const day = ('0' + d.getDate()).slice(-2);
    const month = ('0' + (d.getMonth() + 1)).slice(-2);
    const year = d.getFullYear();
    return day + '/' + month + '/' + year;
  }
  const parts = dateStr.split('-');
  if (parts.length === 3) return parts[2] + '/' + parts[1] + '/' + parts[0];
  return dateStr;
}
// ... existing code ...
</script>
<!-- MODALE TOUTES LES DISPONIBILITÉS ENSEIGNANTS (responsive, design pro, actions) -->
<div class="modal fade" id="toutesDisponibilitesEnseignantsModal" tabindex="-1" role="dialog" aria-labelledby="toutesDisponibilitesEnseignantsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered" role="document" style="max-width:98vw;">
    <div class="modal-content" style="border-radius:1.2rem;overflow:hidden;">
      <div class="modal-header bg-gradient-info text-white" style="padding:1.2rem 2rem;">
        <h5 class="modal-title" id="toutesDisponibilitesEnseignantsModalLabel"><i class="fas fa-chalkboard-teacher mr-2"></i>Disponibilités de tous les enseignants</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="font-size:2rem;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-3 p-md-4" style="background:#f7f9fb;">
        <div class="form-group row mb-3">
          <div class="col-md-3 mb-2">
            <label for="filterJourEns">Filtrer par jour</label>
            <select class="form-control form-control-sm rounded-pill" id="filterJourEns" onchange="filterDisponibilitesEnseignants()">
              <option value="">Tous les jours</option>
              <option value="Lundi">Lundi</option>
              <option value="Mardi">Mardi</option>
              <option value="Mercredi">Mercredi</option>
              <option value="Jeudi">Jeudi</option>
              <option value="Vendredi">Vendredi</option>
              <option value="Samedi">Samedi</option>
              <option value="Dimanche">Dimanche</option>
            </select>
          </div>
          <div class="col-md-3 mb-2">
            <label for="filterCreneauEns">Filtrer par créneau</label>
            <select class="form-control form-control-sm rounded-pill" id="filterCreneauEns" onchange="filterDisponibilitesEnseignants()">
              <option value="">Tous les créneaux</option>
              <option value="08:00-12:15">08:00 - 12:15</option>
              <option value="12:15-17:00">12:15 - 17:00</option>
              <option value="08:00-17:00">08:00 - 17:00</option>
              <option value="17:00-23:00">17:00 - 23:00</option>
            </select>
          </div>
          <div class="col-md-3 mb-2">
            <label for="filterDateEns">Filtrer par date</label>
            <input type="date" class="form-control form-control-sm rounded-pill" id="filterDateEns" onchange="filterDisponibilitesEnseignants()">
          </div>
          <div class="col-md-3 mb-2">
            <label for="filterStatutEns">Filtrer par statut</label>
            <select class="form-control form-control-sm rounded-pill" id="filterStatutEns" onchange="filterDisponibilitesEnseignants()">
              <option value="">Tous les statuts</option>
              <option value="disponible">Disponible</option>
              <option value="indisponible">Indisponible</option>
              <option value="annulé">Annulé</option>
            </select>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered table-hover table-sm bg-white" id="toutesDisponibilitesEnseignantsTable" style="border-radius:0.7rem;overflow:hidden;">
            <thead class="thead-light">
              <tr>
                <th>Enseignant</th>
                <th>Filière</th>
                <th>Cours</th>
                <th>Niveau</th>
                <th>Jour</th>
                <th>Date</th>
                <th>Heure Début</th>
                <th>Heure Fin</th>
                <th>Statut</th>
              </tr>
            </thead>
            <tbody id="toutesDisponibilitesEnseignantsTableBody">
              <!-- Les disponibilités seront chargées ici -->
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer bg-light" style="border-radius:0 0 1.2rem 1.2rem;">
        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>
<!-- MODALE TOUTES LES DISPONIBILITÉS SALLES (responsive, design pro, actions) -->
<div class="modal fade" id="toutesDisponibilitesModal" tabindex="-1" role="dialog" aria-labelledby="toutesDisponibilitesModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered" role="document" style="max-width:98vw;">
    <div class="modal-content" style="border-radius:1.2rem;overflow:hidden;">
      <div class="modal-header bg-gradient-success text-white" style="padding:1.2rem 2rem;">
        <h5 class="modal-title" id="toutesDisponibilitesModalLabel"><i class="fas fa-door-open mr-2"></i>Disponibilités de toutes les salles</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="font-size:2rem;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-3 p-md-4" style="background:#f7f9fb;">
        <div class="form-group row mb-3">
          <div class="col-md-3 mb-2">
            <label for="filterJour">Filtrer par jour</label>
            <select class="form-control form-control-sm rounded-pill" id="filterJour" onchange="filterToutesDisponibilites()">
              <option value="">Tous les jours</option>
              <option value="Lundi">Lundi</option>
              <option value="Mardi">Mardi</option>
              <option value="Mercredi">Mercredi</option>
              <option value="Jeudi">Jeudi</option>
              <option value="Vendredi">Vendredi</option>
              <option value="Samedi">Samedi</option>
              <option value="Dimanche">Dimanche</option>
            </select>
          </div>
          <div class="col-md-3 mb-2">
            <label for="filterCreneau">Filtrer par créneau</label>
            <select class="form-control form-control-sm rounded-pill" id="filterCreneau" onchange="filterToutesDisponibilites()">
              <option value="">Tous les créneaux</option>
              <option value="08:00-12:15">08:00 - 12:15</option>
              <option value="13:15-17:00">13:15 - 17:00</option>
              <option value="08:00-17:00">08:00 - 17:00</option>
              <option value="17:00-23:00">17:00 - 23:00</option>
            </select>
          </div>
          <div class="col-md-3 mb-2">
            <label for="filterDateSalle">Filtrer par date</label>
            <input type="date" class="form-control form-control-sm rounded-pill" id="filterDateSalle" onchange="filterToutesDisponibilites()">
          </div>
          <div class="col-md-3 mb-2">
            <label for="filterStatut">Filtrer par statut</label>
            <select class="form-control form-control-sm rounded-pill" id="filterStatut" onchange="filterToutesDisponibilites()">
              <option value="">Tous les statuts</option>
              <option value="disponible">Disponible</option>
              <option value="indisponible">Indisponible</option>
            </select>
          </div>
        </div>
        <div class="table-responsive">
          <table class="table table-bordered table-hover table-sm bg-white" id="toutesDisponibilitesTable" style="border-radius:0.7rem;overflow:hidden;">
            <thead class="thead-light">
              <tr>
                <th>Salle</th>
                <th>Campus</th>
                <th>Filière</th>
                <th>Jour</th>
                <th>Date</th>
                <th>Heure Début</th>
                <th>Heure Fin</th>
                <th>Statut</th>
              </tr>
            </thead>
            <tbody id="toutesDisponibilitesTableBody">
              <!-- Les disponibilités seront chargées ici -->
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer bg-light" style="border-radius:0 0 1.2rem 1.2rem;">
        <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>
// ... existing code ...
<script>
// ... existing code ...
// Gestionnaires de clic pour les boutons
$('#btnToutesDisposEnseignants').on('click', function() {
  voirToutesDisponibilitesEnseignants();
});
$('#btnToutesDisposSalles').on('click', function() {
  voirToutesDisponibilites();
});
// Fonctions pour charger les disponibilités (actions incluses)
function voirToutesDisponibilitesEnseignants() {
  $('#toutesDisponibilitesEnseignantsModal').modal('show');
  $('#toutesDisponibilitesEnseignantsTableBody').html('<tr><td colspan="10" class="text-center"><i class="fas fa-spinner fa-spin"></i> Chargement en cours...</td></tr>');
  $.ajax({
    url: 'get_all_disponibilites_enseignants.php',
    type: 'GET',
    dataType: 'json',
    success: function(data) {
      if (data.error) {
        $('#toutesDisponibilitesEnseignantsTableBody').html('<tr><td colspan="10" class="text-center text-danger">Erreur: ' + data.error + '</td></tr>');
        return;
      }
      $('#toutesDisponibilitesEnseignantsTableBody').empty();
      if (data.disponibilites && data.disponibilites.length > 0) {
        data.disponibilites.forEach(function(dispo) {
          let rowClass = '';
          let badgeClass = '';
          let statutText = '';
          switch(dispo.statut) {
            case 'disponible': rowClass = 'table-success'; badgeClass = 'badge-success'; statutText = 'Disponible'; break;
            case 'indisponible': rowClass = 'table-danger'; badgeClass = 'badge-danger'; statutText = 'Indisponible'; break;
            case 'annulé': rowClass = 'table-warning'; badgeClass = 'badge-warning'; statutText = 'Annulé'; break;
            default: rowClass = 'table-secondary'; badgeClass = 'badge-secondary'; statutText = dispo.statut || 'Inconnu';
          }
          const row = `
            <tr class="${rowClass}">
              <td>${dispo.enseignant || ''}</td>
              <td>${dispo.filiere || ''}</td>
              <td>${dispo.cours || ''}</td>
              <td>${dispo.niveau || ''}</td>
              <td>${dispo.jour || ''}</td>
              <td>${dispo.dateDSPES ? formatDateFr(dispo.dateDSPES) : ''}</td>
              <td>${dispo.heure_debut || ''}</td>
              <td>${dispo.heure_fin || ''}</td>
              <td><span class="badge ${badgeClass}">${statutText}</span></td>
          </tr>
          `;
          $('#toutesDisponibilitesEnseignantsTableBody').append(row);
        });
      } else {
        $('#toutesDisponibilitesEnseignantsTableBody').append('<tr><td colspan="10" class="text-center text-muted">Aucune disponibilité enregistrée</td></tr>');
      }
    },
    error: function(xhr, status, error) {
      $('#toutesDisponibilitesEnseignantsTableBody').html('<tr><td colspan="10" class="text-center text-danger">Erreur lors du chargement des disponibilités</td></tr>');
    }
  });
}
function voirToutesDisponibilites() {
  $('#toutesDisponibilitesModal').modal('show');
  $('#toutesDisponibilitesTableBody').html('<tr><td colspan="9" class="text-center"><i class="fas fa-spinner fa-spin"></i> Chargement en cours...</td></tr>');
  $.ajax({
    url: 'get_all_disponibilites.php',
    type: 'GET',
    dataType: 'json',
    success: function(data) {
      if (data.error) {
        $('#toutesDisponibilitesTableBody').html('<tr><td colspan="9" class="text-center text-danger">Erreur: ' + data.error + '</td></tr>');
        return;
      }
      $('#toutesDisponibilitesTableBody').empty();
      if (data.disponibilites && data.disponibilites.length > 0) {
        data.disponibilites.forEach(function(d) {
          const statut = d.statutDSPSLT || '';
          let badgeClass = 'badge-secondary';
          let statutLabel = 'Non défini';
          if (statut) {
            if (statut === 'disponible') { badgeClass = 'badge-success'; statutLabel = 'Disponible'; }
            else if (statut === 'indisponible') { badgeClass = 'badge-danger'; statutLabel = 'Indisponible'; }
            else if (statut === 'réservé') { badgeClass = 'badge-warning'; statutLabel = 'Réservé'; }
            else if (statut === 'maintenance') { badgeClass = 'badge-info'; statutLabel = 'Maintenance'; }
            else { badgeClass = 'badge-secondary'; statutLabel = statut.charAt(0).toUpperCase() + statut.slice(1); }
          }
          const row = `
            <tr class="${badgeClass}">
              <td>${d.nomSL || ''}</td>
              <td>${d.nomCampus || ''}</td>
              <td>${d.filiere || ''}</td>
              <td>${d.jourDSPSLT || ''}</td>
              <td>${d.dateDSPSLT || ''}</td>
              <td>${d.heureDebutDSPSLT || ''}</td>
              <td>${d.heureFinDSPSLT || ''}</td>
              <td><span class="badge ${badgeClass}">${statutLabel}</span></td>
            </tr>
          `;
          $('#toutesDisponibilitesTableBody').append(row);
        });
      } else {
        $('#toutesDisponibilitesTableBody').append('<tr><td colspan="9" class="text-center text-muted">Aucune disponibilité enregistrée</td></tr>');
      }
    },
    error: function(xhr, status, error) {
      $('#toutesDisponibilitesTableBody').html('<tr><td colspan="9" class="text-center text-danger">Erreur lors du chargement des données</td></tr>');
    }
  });
}

// ... existing code ...
</script>
// ... existing code ...
</body>

</html> 
</html> 
