
<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
// Le tableau de bord est accessible à tous les rôles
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
    
    <!-- CSS pour les animations et la visibilité des accès rapides -->
    <style>
        /* Variables CSS pour la charte colorée - Couleurs simples */
        :root {
            --primary-color: #4A90E2;
            --secondary-color: #50E3C2;
            --danger-color: #E74C3C;
            --warning-color: #F39C12;
            --success-color: #27AE60;
            --info-color: #3498DB;
            --text-primary: #000000;
            --text-secondary: #000000;
            --bg-light: #F8F9FA;
            --bg-white: #FFFFFF;
            --border-color: #DEE2E6;
        }

        /* Fond général de la page */
        body {
            background-color: var(--bg-light);
            color: var(--text-primary);
        }

        /* Couleurs personnalisées pour les cartes du dashboard */
        .card.border-left-primary {
            background: linear-gradient(135deg,rgb(41, 46, 46) 0%,rgb(85, 87, 87) 100%);
            color: #fff;
            border-left: .25rem solid rgba(247, 247, 247, 0.18) !important;
        }
        .card.border-left-success {
            background: linear-gradient(135deg,rgb(41, 46, 46) 0%,rgb(85, 87, 87) 100%);
            color: #fff;
            border-left: .25rem solid rgba(247, 247, 247, 0.18)  !important;
        }
        .card.border-left-info {
            background: linear-gradient(135deg,rgb(41, 46, 46) 0%,rgb(85, 87, 87) 100%);
            color: #fff;
            border-left: .25rem solid rgba(247, 247, 247, 0.18)  !important;
        }
        .card.border-left-warning {
            background: linear-gradient(135deg,rgb(41, 46, 46) 0%,rgb(85, 87, 87) 100%);
            color: #fff;
            border-left: .25rem solid rgba(247, 247, 247, 0.18)  !important;
        }
        .card .text-xs, .card .h5, .card .text-uppercase, .card .fa-2x {
            color: #fff !important;
        } 

        /* Accès rapides avec couleurs harmonieuses */
        .quick-access-card {
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            min-height: 170px;
            background-color: var(--bg-white);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-color);
        }

        .quick-access-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .quick-access-content {
            width: 100%;
            text-align: center;
        }

        .quick-access-title {
            font-size: 1.25rem;
            font-weight: 900;
            color:rgb(240, 232, 232);
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }
        .quick-access-titles {
            font-size: 1.25rem;
            font-weight: 900;
            color:rgb(10, 10, 10);
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }

        .quick-access-desc {
            font-size: 1.1rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.5rem;
        }

        .quick-access-icon {
            font-size: 2.7rem !important;
            margin-bottom: 0.5rem;
            color: var(--primary-color) !important;
            display: block;
            margin-left: auto;
            margin-right: auto;
            animation: quick-bounce 1.8s infinite cubic-bezier(.4,2,.3,1);
        }

        /* Animation continue (rebond) */
        @keyframes quick-bounce {
            0%, 100% { transform: translateY(0) scale(1); }
            20% { transform: translateY(-8px) scale(1.08); }
            40% { transform: translateY(0) scale(1); }
            60% { transform: translateY(4px) scale(0.98); }
            80% { transform: translateY(0) scale(1.02); }
        }

        /* Amélioration responsive */
        @media (max-width: 768px) {
            .quick-access-title { font-size: 1.1rem; }
            .quick-access-desc { font-size: 1rem; }
            .quick-access-icon { font-size: 2rem !important; }
        }

        .emploi-anim-icon {
            animation: emploi-pulse 1.5s infinite cubic-bezier(.4,2,.3,1);
            filter: drop-shadow(0 2px 8px rgba(233, 75, 53, 0.2));
        }

        @keyframes emploi-pulse {
            0%, 100% { transform: scale(1) rotate(0deg); }
            20% { transform: scale(1.12) rotate(-5deg); }
            40% { transform: scale(1) rotate(0deg); }
            60% { transform: scale(1.08) rotate(5deg); }
            80% { transform: scale(1) rotate(0deg); }
        }

        /* Boutons avec couleurs simples */
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background-color: #357ABD;
            color: white;
        }

        .btn-success {
            background-color: var(--success-color);
            border: none;
            color: white;
        }

        .btn-success:hover {
            background-color: #229954;
            color: white;
        }

        .btn-danger {
            background-color: var(--danger-color);
            border: none;
            color: white;
        }

        .btn-danger:hover {
            background-color: #C0392B;
            color: white;
        }

        /* Tableaux avec couleurs harmonieuses */
        .table {
            background-color: var(--bg-white);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .table thead th {
            background-color: var(--primary-color);
            color: white;
            border: none;
            font-weight: 600;
        }

        .table tbody tr:nth-child(even) {
            background-color: var(--bg-light);
        }

        .table tbody tr:nth-child(odd) {
            background-color: var(--bg-white);
        }

        .table-bordered td, .table-bordered th {
            border-color: var(--border-color);
        }

        /* Cartes avec ombres douces */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }

        .card-header {
            background-color: var(--bg-light);
            border-bottom: 1px solid var(--border-color);
            border-radius: 12px 12px 0 0 !important;
        }

        /* Emploi du temps avec couleurs douces */
        .timetable-table {
            background-color: var(--bg-white);
        }

        .timetable-header {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            border: none;
        }

        .timetable-cell {
            background-color: var(--bg-white);
            border-color: var(--border-color);
        }

        .timetable-cell.has-course {
            background-color: var(--success-color) !important;
            border: 1px solid var(--success-color);
            color: white;
        }

        .bg-danger {
            background-color: var(--warning-color) !important;
            color: white !important;
        }

        /* Progress bar harmonisée */
        .progress {
            background-color: var(--bg-light);
            border-radius: 8px;
            height: 8px;
        }

        .progress-bar.bg-info {
            background-color: var(--info-color) !important;
        }

        /* Textes en noir */
        .text-primary {
            color: #000000 !important;
        }

        .text-success {
            color: #000000 !important;
        }

        .text-danger {
            color: #000000 !important;
        }

        .text-warning {
            color: #000000 !important;
        }

        .text-info {
            color: #000000 !important;
        }

        /* Icônes avec couleurs harmonieuses */
        .fa-user-graduate {
            color: var(--primary-color) !important;
        }

        .fa-chalkboard-teacher {
            color: var(--success-color) !important;
        }

        .fa-school {
            color: var(--info-color) !important;
        }

        .fa-cogs {
            color: var(--warning-color) !important;
        }

        .fa-calendar-alt {
            color: var(--danger-color) !important;
        }
    </style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php include('menu.php'); ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Tableau de bord</h1>
                    </div>

                    <!-- la bare d'info globale   -->
                    <div class="row">

                        <!-- nombres ETUDIANT  -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #000000;">
                                                ETUDIANTS</div>
                                            <div class="h5 mb-0 font-weight-bold" id="totalEtudiants" style="color: #000000;">...</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- nombres ENSEIGNANTS  -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #000000;">
                                                ENSEIGNANTS</div>
                                            <div class="h5 mb-0 font-weight-bold" id="totalEnseignants" style="color: #000000;">...</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- nombres SALLES  -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #000000;">SALLES
                                            </div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold" id="totalSalles" style="color: #000000;">...</div>
                                                </div>
                                                <div class="col">
                                                    <div class="progress progress-sm mr-2">
                                                        <div class="progress-bar bg-info" role="progressbar"
                                                            style="width: 0%" id="progressSalles" aria-valuenow="0" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-school fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- nombres ÉQUIPEMENTS  -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #000000;">
                                                ÉQUIPEMENTS</div>
                                            <div class="h5 mb-0 font-weight-bold" id="totalEquipements" style="color: #000000;">...</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-cogs fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- nombres EMPLOIS DU TEMPS PUBLIÉS  -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-danger shadow h-100 py-2" style="background: linear-gradient(135deg,rgb(245, 122, 122) 100%, #fff 100%);">
                                <div class="card-body text-center">
                                    <div class="row align-items-center justify-content-center">
                                        <div class="col-12">
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1" style="font-size:1.2rem;letter-spacing:1px;">
                                                EMPLOIS DU TEMPS PUBLIÉS
                                            </div>
                                            <div class="display-3 font-weight-bold mb-2" id="totalEmploisDuTemps" style="font-size:3.2rem;line-height:1.1;color:white;">...</div>
                                        </div>
                                        <div class="col-12 mt-2">
                                            <i class="fas fa-calendar-alt fa-3x text-danger emploi-anim-icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

                <!-- Section Emploi du temps Étudiants -->
                <div class="container-fluid">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold" style="color: #000000;">Tous les Emplois du Temps Étudiants Publiés</h6>
                            <div>
                                <button class="btn btn-success mr-2" onclick="window.location.href='emploi_temps_etudiant.php'">
                                    <i class="fas fa-eye mr-2"></i>Voir tous
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="emploisEtudiantsTous"></div>
                            <div id="noEmploisEtudiants" class="alert alert-info" style="display:none;">
                                Aucun emploi du temps étudiant publié.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Emploi du temps Enseignants -->
                <div class="container-fluid">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold" style="color: #000000;">Tous les Emplois du Temps Enseignants Publiés</h6>
                            <div>
                                <button class="btn btn-success mr-2" onclick="window.location.href='emploi_temps_enseignant.php'">
                                    <i class="fas fa-eye mr-2"></i>Voir tous
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="emploisEnseignantsTous"></div>
                            <div id="noEmploisEnseignants" class="alert alert-info" style="display:none;">
                                Aucun emploi du temps enseignant publié.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Accès Rapide -->
                <div class="container-fluid">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold" style="color: #000000;">Accès Rapide aux Pages</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <!-- Gestion des Étudiants -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-primary shadow h-100 py-2 quick-access-card" onclick="window.location.href='Listesetudiants2.php'">
                                        <div class="card-body quick-access-content">
                                            <i class="fas fa-user-graduate quick-access-icon" style="color: white !important;"></i>
                                            <div class="quick-access-title">Gestion Étudiants</div>
                                            <div class="quick-access-desc" style="color:rgb(236, 234, 234);">Liste & Ajout</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gestion des Enseignants -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-success shadow h-100 py-2 quick-access-card" onclick="window.location.href='Listesenseignants2.php'">
                                        <div class="card-body quick-access-content">
                                            <i class="fas fa-chalkboard-teacher quick-access-icon" style="color: var(--success-color) !important;"></i>
                                            <div class="quick-access-title">Gestion Enseignants</div>
                                            <div class="quick-access-desc" style="color:rgb(253, 251, 251);">Liste & Ajout</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gestion des Salles -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-info shadow h-100 py-2 quick-access-card" onclick="window.location.href='Listessalles2.php'">
                                        <div class="card-body quick-access-content">
                                            <i class="fas fa-school quick-access-icon" style="color: var(--info-color) !important;"></i>
                                            <div class="quick-access-title ">Gestion Salles</div>
                                            <div class="quick-access-desc" style="color: #000000;">Liste & Ajout</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gestion des Équipements -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-warning shadow h-100 py-2 quick-access-card" onclick="window.location.href='Listesequipement2.php'">
                                        <div class="card-body quick-access-content">
                                            <i class="fas fa-cogs quick-access-icon" style="color: var(--warning-color) !important;"></i>
                                            <div class="quick-access-title">Gestion Équipements</div>
                                            <div class="quick-access-desc" style="color: #000000;">Liste & Ajout</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gestion des Cours -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-secondary shadow h-100 py-2 quick-access-card" onclick="window.location.href='Listescours2.php'">
                                        <div class="card-body quick-access-content">
                                            <i class="fas fa-book quick-access-icon" style="color: var(--success-color) !important;"></i>
                                            <div class="quick-access-titles">Gestion Cours</div>
                                            <div class="quick-access-desc" style="color: #000000;">Liste & Ajout</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gestion des Promotions -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-danger shadow h-100 py-2 quick-access-card" onclick="window.location.href='Listespromotion2.php'">
                                        <div class="card-body quick-access-content">
                                            <i class="fas fa-users quick-access-icon" style="color: var(--danger-color) !important;"></i>
                                            <div class="quick-access-titles">Gestion Promotions</div>
                                            <div class="quick-access-desc" style="color: #000000;">Liste & Ajout</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gestion des Disponibilités -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-dark shadow h-100 py-2 quick-access-card" onclick="window.location.href='Listesdisponibilite2.php'">
                                        <div class="card-body quick-access-content">
                                            <i class="fas fa-clock quick-access-icon" style="color: var(--info-color) !important;"></i>
                                            <div class="quick-access-titles">Gestion Disponibilités</div>
                                            <div class="quick-access-desc" style="color: #000000;">Liste & Ajout</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gestion des Comptes -->
                                <div class="col-xl-3 col-md-6 mb-4">
                                    <div class="card border-left-light shadow h-100 py-2 quick-access-card" onclick="window.location.href='ListeComptesActifs.php'">
                                        <div class="card-body quick-access-content">
                                            <i class="fas fa-user-cog quick-access-icon" style="color: var(--text-secondary) !important;"></i>
                                            <div class="quick-access-titles">Gestion Comptes</div>
                                            <div class="quick-access-desc" style="color: #000000;">Liste & Ajout</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Graphe des disponibilités enseignants -->
                <div class="container-fluid">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold" style="color: #000000;">Statistiques des disponibilités enseignants</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="dispoEnseignantsChart" height="80"></canvas>
                        </div>
                    </div>
                </div>

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>OUATTARAZANA261@gmail.com, 2025</span>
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

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Script pour le dashboard dynamique -->
    <script>
        $(document).ready(function() {
            // Charger les statistiques
            chargerStatistiques();
            
            // Charger tous les emplois du temps
            chargerTousEmploisDuTemps();

            // Fonction pour charger les statistiques
            function chargerStatistiques() {
                $.get('api_statistiques_dashboard.php', function(data) {
                    if (data.success) {
                        $('#totalEtudiants').text(data.data.etudiants);
                        $('#totalEnseignants').text(data.data.enseignants);
                        $('#totalSalles').text(data.data.salles);
                        $('#totalEquipements').text(data.data.equipements);
                        $('#totalEmploisDuTemps').text(data.data.emplois_du_temps);
                        
                        // Mettre à jour la barre de progression des salles
                        const pourcentage = Math.min((data.data.salles / 100) * 100, 100);
                        $('#progressSalles').css('width', pourcentage + '%').attr('aria-valuenow', pourcentage);
                    }
                }, 'json');
            }

            // Fonction pour charger tous les emplois du temps
            function chargerTousEmploisDuTemps() {
                $.get('api_emplois_tous.php', function(data) {
                    if (data.success) {
                        // Afficher tous les emplois du temps étudiants
                        afficherEmploisEtudiants(data.data.etudiants, 'emploisEtudiantsTous', 'noEmploisEtudiants');
                        
                        // Afficher tous les emplois du temps enseignants
                        afficherEmploisEnseignants(data.data.enseignants, 'emploisEnseignantsTous', 'noEmploisEnseignants');
                    }
                }, 'json');
            }

            // Fonction pour afficher les emplois du temps étudiants
            function afficherEmploisEtudiants(seances, containerId, noResultId) {
                if (!seances || seances.length === 0) {
                    $('#' + containerId).empty();
                    $('#' + noResultId).show();
                    return;
                }

                $('#' + noResultId).hide();
                
                // Regrouper par promotion
                const groupes = regrouperParPromotion(seances);
                let html = '';
                
                groupes.forEach(function(groupe, index) {
                    html += genererTableauEtudiant(groupe, index);
                });
                
                $('#' + containerId).html(html);
            }

            // Fonction pour afficher les emplois du temps enseignants
            function afficherEmploisEnseignants(seances, containerId, noResultId) {
                if (!seances || seances.length === 0) {
                    $('#' + containerId).empty();
                    $('#' + noResultId).show();
                    return;
                }

                $('#' + noResultId).hide();
                
                // Regrouper par enseignant
                const groupes = regrouperParEnseignant(seances);
                let html = '';
                
                groupes.forEach(function(groupe, index) {
                    html += genererTableauEnseignant(groupe, index);
                });
                
                $('#' + containerId).html(html);
            }

            // Fonction pour regrouper les séances par promotion
            function regrouperParPromotion(seances) {
                const groupes = {};
                seances.forEach(function(seance) {
                    const promo = seance.promotion || seance.filiere || 'Promotion inconnue';
                    const niveau = seance.niveau || '';
                    const key = promo + '|' + niveau;
                    
                    if (!groupes[key]) {
                        groupes[key] = {
                            promotion: promo,
                            niveau: niveau,
                            seances: []
                        };
                    }
                    groupes[key].seances.push(seance);
                });
                return Object.values(groupes);
            }

            // Fonction pour regrouper les séances par enseignant
            function regrouperParEnseignant(seances) {
                const groupes = {};
                seances.forEach(function(seance) {
                    const enseignant = (seance.enseignant_nom || seance.nomES || '') + ' ' + (seance.enseignant_prenom || seance.prenomES || '');
                    const key = enseignant;
                    
                    if (!groupes[key]) {
                        groupes[key] = {
                            enseignant: enseignant,
                            seances: []
                        };
                    }
                    groupes[key].seances.push(seance);
                });
                return Object.values(groupes);
            }

            // Fonction pour générer un tableau étudiant
            function genererTableauEtudiant(groupe, index) {
                const couleursPastel = ['#e3f2fd', '#fce4ec', '#e8f5e9', '#fff3e0', '#f3e5f5', '#f9fbe7', '#ede7f6'];
                const couleur = couleursPastel[index % couleursPastel.length];
                const idBloc = 'bloc-etudiant-' + index;
                
                let html = `<div class="card shadow mb-4" style="background:${couleur}">`;
                html += '<div class="card-header py-3">';
                html += `<h6 class="m-0 font-weight-bold" style="color: #000000;">${groupe.promotion} ${groupe.niveau}</h6>`;
                html += '</div>';
                html += '<div class="card-body">';
                html += `<div class="timetable-bloc-export" id="${idBloc}">`;
                html += genererTableauHTML(groupe.seances, 'etudiant');
                html += '</div></div></div>';
                
                return html;
            }

            // Fonction pour générer un tableau enseignant
            function genererTableauEnseignant(groupe, index) {
                const couleursPastel = ['#e3f2fd', '#fce4ec', '#e8f5e9', '#fff3e0', '#f3e5f5', '#f9fbe7', '#ede7f6'];
                const couleur = couleursPastel[index % couleursPastel.length];
                const idBloc = 'bloc-enseignant-' + index;
                
                let html = `<div class="card shadow mb-4" style="background:${couleur}">`;
                html += '<div class="card-header py-3">';
                html += `<h6 class="m-0 font-weight-bold" style="color: #000000;">${groupe.enseignant}</h6>`;
                html += '</div>';
                html += '<div class="card-body">';
                html += `<div class="timetable-bloc-export" id="${idBloc}">`;
                html += genererTableauHTML(groupe.seances, 'enseignant');
                html += '</div></div></div>';
                
                return html;
            }

            // Fonction pour générer le HTML du tableau
            function genererTableauHTML(seances, type) {
                const horaires = ['08h00–12h15', '13h15–17h00', '17h30–23h00'];
                const jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
                
                let html = '<div class="table-responsive timetable-container">';
                html += '<table class="table table-bordered timetable-table" width="100%" cellspacing="0">';
                html += '<thead><tr>';
                html += '<th class="timetable-header">Heure</th>';
                jours.forEach(function(jour) {
                    html += '<th class="timetable-header">' + jour + '</th>';
                });
                html += '</tr></thead><tbody>';
                
                horaires.forEach(function(horaire, idx) {
                    if (idx === 1) {
                        html += '<tr><td colspan="8" class="timetable-cell bg-danger text-white text-center">🍴 PAUSE DÉJEUNER</td></tr>';
                    }
                    html += '<tr>';
                    html += '<td class="timetable-time-cell">' + horaire + '</td>';
                    
                    jours.forEach(function(jour) {
                        // Pour tous les emplois du temps, on cherche les séances qui correspondent
                        const seancesDuJour = seances.filter(s => {
                            const jourS = s.jour || s.jour_semaine;
                            const heureDebut = (s.heureDebut || s.heure_debut || s.heureDebutSeance || '').substring(0, 5);
                            const heureFin = (s.heureFin || s.heure_fin || s.heureFinSeance || '').substring(0, 5);
                            
                            let match = false;
                            if (horaire === '08h00–12h15') match = (heureDebut === '08:00' && heureFin === '12:15');
                            if (horaire === '13h15–17h00') match = (heureDebut === '13:15' && heureFin === '17:00');
                            if (horaire === '17h30–23h00') match = (heureDebut === '17:30' && heureFin === '23:00');
                            
                            return jourS === jour && match;
                        });
                        
                        if (seancesDuJour.length > 0) {
                            html += '<td class="timetable-cell has-course" style="background:#CCFFCC">';
                            html += '<div class="course-info">';
                            
                            // Afficher toutes les séances du créneau
                            seancesDuJour.forEach(function(seance, index) {
                                if (index > 0) html += '<hr style="margin: 2px 0; border-color: #ddd;">';
                                html += '<strong>' + (seance.cours || seance.nomCR || '') + '</strong><br>';
                                
                                if (type === 'etudiant') {
                                    html += (seance.enseignant || seance.enseignant_nom || '') + ' ' + (seance.enseignant_prenom || '') + '<br>';
                                } else {
                                    html += (seance.filiere || '') + ' ' + (seance.niveau || '') + '<br>';
                                }
                                
                                html += (seance.salle || seance.nomSL || '') + '<br>';
                                if (seance.etatEquipement) {
                                    html += '<small style="color: #000000; font-size: 0.9em;">' + seance.etatEquipement + '</small>';
                                }
                            });
                            
                            html += '</div></td>';
                        } else {
                            html += '<td class="timetable-cell"></td>';
                        }
                    });
                    html += '</tr>';
                });
                
                html += '</tbody></table></div>';
                return html;
            }
        });
    </script>

    <!-- Graphe des disponibilités enseignants -->
    <script>
$(document).ready(function() {
    // Graphe des disponibilités enseignants
    $.get('api_stats_disponibilites_enseignants.php', function(res) {
        if(res.success && res.data && res.data.length > 0) {
            const labels = res.data.map(e => e.nomES + ' ' + e.prenomES);
            const data = res.data.map(e => parseInt(e.total));
            const ctx = document.getElementById('dispoEnseignantsChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Disponibilités',
                        data: data,
                        backgroundColor: 'rgba(78, 115, 223, 0.7)',
                        borderColor: 'rgba(78, 115, 223, 1)',
                        borderWidth: 2,
                        borderRadius: 8,
                        hoverBackgroundColor: 'rgba(54, 185, 204, 0.8)'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        title: { display: false }
                    },
                    scales: {
                        x: {
                            ticks: { color: '#000000', font: { weight: 'bold' } },
                            grid: { display: false }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#000000', font: { weight: 'bold' } },
                            grid: { color: '#e3e9f7' }
                        }
                    }
                }
            });
        } else {
            $('#dispoEnseignantsChart').replaceWith('<div class="alert alert-info">Aucune donnée de disponibilité trouvée.</div>');
        }
    }, 'json');
});
</script>

</body>

</html>