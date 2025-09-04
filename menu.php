<?php
// Vérification de la session (session déjà démarrée dans le fichier principal)
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: bienvenue.php");
    exit();
}

$userRole = strtolower($_SESSION['user_role']);
$userName = trim((string)($_SESSION['user_prenom'] ?? '')) . ' ' . trim((string)($_SESSION['user_nom'] ?? ''));
?>
<?php
// Connexion DB et chargement des notifications depuis notification_disponibilite_es
if (!isset($pdo)) {
    if (file_exists(__DIR__ . '/CONNECTIONBD.php')) {
        include(__DIR__ . '/CONNECTIONBD.php');
    }
}

$notifDispos = [];
$notifHistSeances = [];

if (isset($pdo) && $pdo instanceof PDO) {
    try {
        // Filtrer les notifications selon le rôle
        if ($userRole === 'admin' || $userRole === 'responsable') {
            // Admin/Responsable voient toutes les notifications non lues
            $stmtNotif = $pdo->query("
                SELECT idNotif, message, dateNotif, type_action 
                FROM notification_disponibilite_es 
                WHERE lu = 'NON' OR lu IS NULL
                ORDER BY dateNotif DESC 
                LIMIT 5
            ");
        } else {
            // Autres rôles ne voient pas les notifications
            $stmtNotif = null;
        }
        $notifDispos = $stmtNotif ? $stmtNotif->fetchAll() : [];
        
        // Filtrer les messages selon le rôle
        if ($userRole === 'admin' || $userRole === 'responsable') {
            // Admin/Responsable voient tous les messages non lus
            $stmtHist = $pdo->query("
                SELECT hs.idHistSeance, hs.action, hs.dateAction, hs.auteur, hs.commentaire, 
                       p.fillierePM, p.niveauPM, p.groupePM
                FROM historique_seance hs
                LEFT JOIN seance s ON hs.idSeance = s.idSeance
                LEFT JOIN promotion p ON s.idPM = p.idPM
                WHERE hs.action = 'publication' AND (hs.lu = 'NON' OR hs.lu IS NULL)
                ORDER BY hs.dateAction DESC 
                LIMIT 5
            ");
        } elseif ($userRole === 'enseignant') {
            // Enseignants voient seulement leurs messages
            $stmtHist = $pdo->prepare("
                SELECT hs.idHistSeance, hs.action, hs.dateAction, hs.auteur, hs.commentaire, 
                       p.fillierePM, p.niveauPM, p.groupePM
                FROM historique_seance hs
                LEFT JOIN seance s ON hs.idSeance = s.idSeance
                LEFT JOIN promotion p ON s.idPM = p.idPM
                WHERE hs.action = 'publication' AND s.idES = ? AND (hs.lu = 'NON' OR hs.lu IS NULL)
                ORDER BY hs.dateAction DESC 
                LIMIT 5
            ");
            $stmtHist->execute([$_SESSION['user_id']]);
        } elseif ($userRole === 'etudiant') {
            // Étudiants voient seulement les messages de leur promotion
            $stmtHist = $pdo->prepare("
                SELECT hs.idHistSeance, hs.action, hs.dateAction, hs.auteur, hs.commentaire, 
                       p.fillierePM, p.niveauPM, p.groupePM
                FROM historique_seance hs
                LEFT JOIN seance s ON hs.idSeance = s.idSeance
                LEFT JOIN promotion p ON s.idPM = p.idPM
                LEFT JOIN etudiant e ON e.idPM = p.idPM
                WHERE hs.action = 'publication' AND e.idET = ? AND (hs.lu = 'NON' OR hs.lu IS NULL)
                ORDER BY hs.dateAction DESC 
                LIMIT 5
            ");
            $stmtHist->execute([$_SESSION['user_id']]);
        } else {
            $stmtHist = null;
        }
        $notifHistSeances = $stmtHist ? $stmtHist->fetchAll() : [];
    } catch (Exception $e) {
        $notifDispos = [];
        $notifHistSeances = [];
    }
}
?>

<!-- Sidebar -->
<style>
.sidebar {
    background: linear-gradient(135deg, #1a1a1a 0%, #2c3e50 100%) !important;
    position: fixed !important;
    top: 0;
    left: 0;
    height: 100vh !important;
    z-index: 1000;
    overflow-y: auto;
    scrollbar-width: thin;              /* Firefox */
    scrollbar-color: #4a4a4a transparent; /* Firefox */
    width: 250px !important;
    transition: all 0.3s ease;
    box-shadow: 2px 0 10px rgba(0, 0, 0, 0.3);
}

.sidebar-brand {
    background: rgba(44, 62, 80, 0.3) !important;
    border-radius: 8px;
    margin: 10px;
    padding: 15px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-logo {
    max-width: 40px;
    height: auto;
}

.sidebar .nav-item .nav-link {
    color: rgba(255, 255, 255, 0.7) !important;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.sidebar .nav-item .nav-link:hover {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.05);
    transform: translateX(5px);
    border-left: 3px solid #3498db;
}

.sidebar .nav-item.active .nav-link {
    background: rgba(52, 152, 219, 0.15);
    color: #3498db !important;
    font-weight: bold;
    border-left: 3px solid #3498db;
}

.collapse-inner {
    background: rgba(44, 62, 80, 0.3) !important;
    border-radius: 8px;
    margin: 0 10px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.collapse-item {
    color: rgba(255, 255, 255, 0.7) !important;
    transition: all 0.3s ease;
    border-left: 3px solid transparent;
}

.collapse-item:hover, .sidebar .nav-item .nav-link:hover {
    color: #fff !important;
    background: rgba(52, 152, 219, 0.2) !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    font-weight: bold;
    letter-spacing: 0.5px;
    border-left: 3px solid #3498db;
}

.sidebar-brand-text {
    font-size: 1.2rem;
    font-weight: 600;
    color: #fff !important;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
}

.sidebar-divider {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    margin: 15px 20px;
}

/* Styles pour les icônes */
.sidebar .nav-item .nav-link i,
.collapse-item i {
    width: 24px;
    text-align: center;
    margin-right: 10px;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    color: rgba(255, 255, 255, 0.7);
}

.sidebar .nav-item .nav-link:hover i,
.collapse-item:hover i {
    transform: scale(1.1);
    color: #3498db;
}

/* Scrollbar personnalisée */
.sidebar::-webkit-scrollbar {
    width: 6px;
}

.sidebar::-webkit-scrollbar-track {
    background: rgba(0, 0, 0, 0.2);
}

.sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 3px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.2);
}

/* Styles pour le mode mobile */
@media (max-width: 768px) {
    .sidebar {
        width: 250px !important;
        left: -250px;
        position: fixed !important;
        z-index: 1050 !important;
        height: 100vh !important;
        transition: all 0.3s ease !important;
        visibility: hidden !important;
    }
    
    .sidebar.toggled {
        left: 0 !important;
        visibility: visible !important;
        z-index: 1050 !important;
    }

    #sidebarToggleTop {
        background: #1a237e;
        color: white !important;
        border: none;
        border-radius: 50%;
        width: 45px;
        height: 45px;
        text-align: center;
        line-height: 45px;
        cursor: pointer;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }

    #sidebarToggleTop:hover {
        background: #0d47a1;
        transform: scale(1.05);
    }

    .sidebar-overlay {
        background: rgba(0,0,0,0.6);
        backdrop-filter: blur(4px);
    }

    #content-wrapper {
        margin-left: 0 !important;
        width: 100% !important;
        padding-top: 60px !important;
        position: relative !important;
        z-index: 1 !important; /* Ensure content is below sidebar */
    }

    .topbar {
        left: 0 !important;
        width: 100% !important;
        position: fixed !important;
        z-index: 1040 !important;
        height: 60px !important;
    }

    /* Ajustement du contenu principal */
    #content {
        padding-top: 10px !important;
    }

    /* Ajustement de la navbar */
    .navbar {
        position: fixed !important;
        width: 100% !important;
        top: 0;
        left: 0;
        z-index: 1040 !important;
    }

    /* Assurer que les sous-menus sont visibles */
    .sidebar .nav-item .collapse .collapse-inner {
        display: block; /* Assure que le contenu est affiché */
        background: rgba(52, 152, 219, 0.9) !important; /* Fond plus opaque */
        padding: 10px 0;
    }

    .sidebar .nav-item .collapse.show .collapse-inner {
        display: block; /* S'assure qu'il reste affiché quand Bootstrap le montre */
    }
    
    .sidebar .nav-item .collapse-item {
        color: #e0e0e0 !important; /* Couleur de texte plus claire pour le contraste */
        padding: 10px 15px; /* Plus de padding pour cliquer facilement */
    }

     .sidebar .nav-item .collapse-item:hover {
        color: #ffffff !important;
        background: rgba(255, 255, 255, 0.2) !important;
    }
}

/* S'assurer que la sidebar est cachée par défaut sur mobile */
@media (max-width: 768px) {
    .sidebar:not(.toggled) {
        left: -250px !important;
        visibility: hidden !important;
    }
}

/* Nouveaux styles pour la mise en page fixe */
.topbar {
    position: fixed !important;
    top: 0;
    right: 0;
    left: 250px; /* Largeur de la sidebar */
    z-index: 999;
    background: white;
    transition: all 0.3s ease;
}

#content-wrapper {
    margin-left: 250px; /* Largeur de la sidebar */
    margin-top: 70px; /* Hauteur de la topbar */
    min-height: calc(100vh - 70px);
    width: calc(100% - 250px);
    position: relative;
    transition: all 0.3s ease;
}

#content {
    padding: 20px;
}

/* Scrollbar sidebar discret */
.sidebar::-webkit-scrollbar {
    width: 6px;
    background: transparent;
}
.sidebar::-webkit-scrollbar-thumb {
    background: #3498db;
    border-radius: 6px;
    opacity: 0.3;
}
.sidebar::-webkit-scrollbar-thumb:hover {
    background: #2980b9;
}
</style>

<!-- Ajout de l'overlay pour mobile -->
<div class="sidebar-overlay"></div>

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="tableau_de_bord.php">
        <div class="sidebar-brand-icon">
            <img src="img/upci/upci2_icon.png" alt="Logo" class="sidebar-logo">
        </div>
        <div class="sidebar-brand-text mx-3">
            <?php 
            switch($userRole) {
                case 'admin':
                    echo 'Admin';
                    break;
                case 'enseignant':
                    echo 'Enseignant';
                    break;
                case 'responsable':
                    echo 'Responsable';
                    break;
                default:
                    echo 'Utilisateur';
            }
            ?>
        </div>
    </a>

    <hr class="sidebar-divider my-0">

    <?php if ($userRole === 'admin' || $userRole === 'responsable'): ?>
    <!-- Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="tableau_de_bord.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Tableau de bord</span>
        </a>
    </li>
<?php endif; ?>

<?php if ($userRole === 'etudiant'): ?>
    <li class="nav-item active">
        <a class="nav-link" href="dashboard_etudiant.php">
            <i class="fas fa-tachometer-alt"></i>
            <span>Mon Tableau de Bord</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="emploi_temps_etudiant.php">
            <i class="fas fa-calendar-week"></i>
            <span>Mon Emploi du Temps</span>
        </a>
    </li>
<?php endif; ?>


    <hr class="sidebar-divider">

<?php if ($userRole === 'admin' || $userRole === 'responsable'): ?>
<!-- ETUDIANTS -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseETUDIANTS"
        aria-expanded="true" aria-controls="collapseETUDIANTS">
        <i class="fas fa-user-graduate"></i>
        <span>ETUDIANTS</span>
    </a>

    <div id="collapseETUDIANTS" class="collapse" aria-labelledby="headingETUDIANTS" data-parent="#accordionSidebar">
        <div class="bg-primary collapse-inner collapse-inner-blue rounded">
            <a class="collapse-item" href="Listesetudiants2.php">
                <i class="fas fa-list-alt"></i> Listes
            </a>
            <a class="collapse-item" href="Listespromotion2.php">
                <i class="fas fa-users"></i> Promotions
            </a>
            <a class="collapse-item" href="emploi_temps_etudiant.php">
                <i class="fas fa-calendar-week"></i> Emploi du Temps
            </a>
            <a class="collapse-item" href="formulaire_etudiant.php">
                <i class="fas fa-user-plus"></i> Nouveau
            </a>
            <hr class="sidebar-divider">
            <!-- COURS -->
            <a class="collapse-item collapsed" href="#" data-toggle="collapse" data-target="#collapseCOURS"
                aria-expanded="true" aria-controls="collapseCOURS">
                <i class="fas fa-book"></i>
                <span>COURS</span>
            </a>
            <div id="collapseCOURS" class="collapse" aria-labelledby="headingCOURS">
                <div class="bg-primary collapse-inner collapse-inner-blue rounded">
                    <a class="collapse-item" href="Listescours2.php">
                        <i class="fas fa-list-alt"></i> Listes
                    </a>
                    <a class="collapse-item" href="formulaire_cours.php">
                        <i class="fas fa-plus-circle"></i> Nouveau
                    </a>
                </div>
            </div>
        </div>
    </div>
</li>
<?php endif; ?>

<hr class="sidebar-divider">

<?php if ($userRole === 'admin' || $userRole === 'responsable'): ?>
<!-- ENSEIGNANTS -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseENSEIGNANTS"
        aria-expanded="true" aria-controls="collapseENSEIGNANTS">
        <i class="fas fa-chalkboard-teacher"></i>
        <span>ENSEIGNANTS</span>
    </a>

    <div id="collapseENSEIGNANTS" class="collapse" aria-labelledby="headingENSEIGNANTS" data-parent="#accordionSidebar">
        <div class="bg-primary collapse-inner collapse-inner-blue rounded">
            <a class="collapse-item" href="Listesenseignants2.php">
                <i class="fas fa-list-alt"></i> Listes
            </a>
            <a class="collapse-item" href="Listesdisponibilite2.php">
                <i class="fas fa-clock"></i> Disponibilité
            </a>
            <a class="collapse-item" href="emploi_temps_enseignant.php">
                <i class="fas fa-calendar-week"></i> Emploi du Temps
            </a>
            <a class="collapse-item" href="formulaire_enseignant.php">
                <i class="fas fa-user-plus"></i> Nouveau
            </a>
        </div>
    </div>
</li>
<?php elseif ($userRole === 'enseignant'): ?>
<!-- MES DISPONIBILITES ET EMPLOI DU TEMPS -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseENSEIGNANTS"
        aria-expanded="true" aria-controls="collapseENSEIGNANTS">
        <i class="fas fa-chalkboard-teacher"></i>
        <span>MON ESPACE</span>
    </a>

    <div id="collapseENSEIGNANTS" class="collapse" aria-labelledby="headingENSEIGNANTS" data-parent="#accordionSidebar">
        <div class="bg-primary collapse-inner collapse-inner-blue rounded">
            <a class="collapse-item" href="dashboard_enseignant.php">
                <i class="fas fa-tachometer-alt"></i> Mon Tableau de Bord
            </a>
            <a class="collapse-item" href="Listesdisponibilite2.php">
                <i class="fas fa-clock"></i> Mes Disponibilités
            </a>
            <a class="collapse-item" href="emploi_temps_enseignant.php">
                <i class="fas fa-calendar-week"></i> Mon Emploi du Temps
            </a>
        </div>
    </div>
</li>
<?php endif; ?>

<hr class="sidebar-divider my-0">

<?php if ($userRole === 'admin' || $userRole === 'responsable'): ?>
<!-- SALLES -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSALLES"
        aria-expanded="true" aria-controls="collapseSALLES">
        <i class="fas fa-door-open"></i>
        <span>SALLES</span>
    </a>

    <div id="collapseSALLES" class="collapse" aria-labelledby="headingSALLES" data-parent="#accordionSidebar">
        <div class="bg-primary collapse-inner collapse-inner-blue rounded">
            <a class="collapse-item" href="Listessalles2.php">
                <i class="fas fa-list-alt"></i> Listes
            </a>
            <a class="collapse-item" href="Listesequipement2.php">
                <i class="fas fa-tools"></i> Équipements
            </a>
            <a class="collapse-item" href="formulaire_salle.php">
                <i class="fas fa-plus-circle"></i> Nouveau
            </a>
        </div>
    </div>
</li>
<?php endif; ?>

<hr class="sidebar-divider my-0">

<?php if ($userRole === 'admin' || $userRole === 'responsable'): ?>
<!-- CAMPUS -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCAMPUS"
        aria-expanded="true" aria-controls="collapseCAMPUS">
        <i class="fas fa-university"></i>
        <span>CAMPUS</span>
    </a>

    <div id="collapseCAMPUS" class="collapse" aria-labelledby="headingCAMPUS" data-parent="#accordionSidebar">
        <div class="bg-primary collapse-inner collapse-inner-blue rounded">
            <a class="collapse-item" href="Listescampus2.php">
                <i class="fas fa-list-alt"></i> Listes
            </a>
            <a class="collapse-item" href="formulaire_campus.php">
                <i class="fas fa-plus-circle"></i> Nouveau
            </a>
            <hr class="sidebar-divider">
            <!-- UFR -->
            <a class="collapse-item collapsed" href="#" data-toggle="collapse" data-target="#collapseUFR"
                aria-expanded="true" aria-controls="collapseUFR">
                <i class="fas fa-landmark"></i>
                <span>UFR</span>
            </a>
            <div id="collapseUFR" class="collapse" aria-labelledby="headingUFR">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="Listesufr2.php">
                        <i class="fas fa-list-alt"></i> Liste UFR
                    </a>
                    <a class="collapse-item" href="formulaire_ufr.php">
                        <i class="fas fa-plus-circle"></i> Nouveau
                    </a>
                    <hr class="sidebar-divider">
                    <!-- DEPARTEMENTS -->
                    <a class="collapse-item collapsed" href="#" data-toggle="collapse" data-target="#collapseDEPARTEMENTS"
                        aria-expanded="true" aria-controls="collapseDEPARTEMENTS">
                        <i class="fas fa-building"></i>
                        <span>DEPARTEMENTS</span>
                    </a>
                    <div id="collapseDEPARTEMENTS" class="collapse" aria-labelledby="headingDEPARTEMENTS">
                        <div class="bg-primary collapse-inner collapse-inner-blue rounded">
                            <a class="collapse-item" href="Listesdepartement2.php">
                                <i class="fas fa-list-alt"></i> Listes
                            </a>
                            <a class="collapse-item" href="formulaire_departement.php">
                                <i class="fas fa-plus-circle"></i> Nouveau
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</li>
<?php endif; ?>

<hr class="sidebar-divider">

<?php if ($userRole === 'admin'): ?>
<!-- Paramètre -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseParametre"
        aria-expanded="true" aria-controls="collapseParametre">
        <i class="fas fa-cogs"></i>
        <span>Paramètre</span>
    </a>

    <div id="collapseParametre" class="collapse" aria-labelledby="headingParametre" data-parent="#accordionSidebar">
        <div class="bg-primary collapse-inner collapse-inner-blue rounded">
            <a class="collapse-item" href="ListeComptesActifs.php">
                <i class="fas fa-user-check"></i> Comptes Actifs
            </a>
            <a class="collapse-item" href="formulaire_compte.php">
                <i class="fas fa-user-plus"></i> Ajouter un Compte
            </a>
            <a class="collapse-item" href="emploi_de_temps.php">
                <i class="fas fa-calendar-alt"></i> Emploi du Temps
            </a>
        </div>
    </div>
</li>
<?php endif; ?>

<hr class="sidebar-divider">

<!-- Mon Profil -->
<li class="nav-item">
    <a class="nav-link" href="profil_complet.php">
        <i class="fas fa-user-circle"></i>
        <span>Mon Profil</span>
    </a>
</li>

</ul>
<!-- End of Sidebar -->

<!-- Notifications globales (supprimé - affichage uniquement dans dropdown) -->

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <!-- Bouton hamburger pour mobile -->
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fas fa-bars"></i>
            </button>

            <ul class="navbar-nav ml-auto">
                <!-- Alerts -->
                <li class="nav-item dropdown no-arrow mx-1">
                    <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown">
                        <i class="fas fa-bell fa-fw"></i>
                        <span class="badge badge-danger badge-counter"><?php echo (count($notifDispos) > 99) ? '99+' : count($notifDispos); ?></span>
                    </a>
                    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                        aria-labelledby="alertsDropdown">
                        <h6 class="dropdown-header">Notifications</h6>
                        <?php if (!empty($notifDispos)): ?>
                            <?php foreach ($notifDispos as $notif): ?>
                                <a class="dropdown-item d-flex align-items-center notif-item" href="#" data-id="<?php echo (int)$notif['idNotif']; ?>">
                                    <div class="mr-3">
                                        <div class="icon-circle <?php echo ($notif['type_action'] === 'ajout') ? 'bg-success' : 'bg-warning'; ?>">
                                            <i class="fas <?php echo ($notif['type_action'] === 'ajout') ? 'fa-plus' : 'fa-edit'; ?> text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500"><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($notif['dateNotif']))); ?></div>
                                        <span class="font-weight-bold"><?php echo htmlspecialchars($notif['message']); ?></span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="dropdown-item text-center small text-gray-500">Aucune notification</div>
                        <?php endif; ?>
                        <a class="dropdown-item text-center small text-gray-500" href="#">Voir toutes les notifications</a>
                    </div>
                </li>

              <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
                                <!-- Counter - Messages -->
                                <span class="badge badge-danger badge-counter"><?php echo (count($notifHistSeances) > 99) ? '99+' : count($notifHistSeances); ?></span>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">Messages - Séances publiées</h6>
                                <?php if (!empty($notifHistSeances)): ?>
                                    <?php foreach ($notifHistSeances as $hist): ?>
                                        <a class="dropdown-item d-flex align-items-center hist-item" href="#" data-id="<?php echo (int)$hist['idHistSeance']; ?>">
                                            <div class="dropdown-list-image mr-3">
                                                <img class="rounded-circle" src="img/undraw_profile_1.svg" alt="...">
                                                <div class="status-indicator bg-success"></div>
                                            </div>
                                            <div class="font-weight-bold">
                                                <div class="text-truncate"><?php echo htmlspecialchars($hist['commentaire']); ?></div>
                                                <div class="small text-gray-500">
                                                    <?php if ($hist['fillierePM'] && $hist['niveauPM'] && $hist['groupePM']): ?>
                                                        <?php echo htmlspecialchars($hist['fillierePM'] . ' ' . $hist['niveauPM'] . ' Groupe ' . $hist['groupePM']); ?> · 
                                                    <?php endif; ?>
                                                    <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($hist['dateAction']))); ?>
                                                </div>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="dropdown-item text-center small text-gray-500">Aucun message</div>
                                <?php endif; ?>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Voir tous les messages</a>
                            </div>
                        </li>

                <div class="topbar-divider d-none d-sm-block"></div>

                <!-- User Info -->
                <li class="nav-item dropdown no-arrow">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                        <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                            <?php echo htmlspecialchars($userName); ?>
                        </span>
                        <img class="img-profile rounded-circle" src="img/undraw_profile.svg" id="profilPhotoTrigger">
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                        aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="profil_complet.php"><i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>Profil</a>
                        <div class="dropdown-divider"></div>
<?php if (isset($_SESSION['user_role'])): ?>
    <div class="dropdown-item text-center small text-gray-500">Rôle : <?= htmlspecialchars($_SESSION['user_role']) ?></div>
<?php endif; ?>
                        <a class="dropdown-item" href="logout.php">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>Déconnexion
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- End of Topbar -->





<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// --- Sidebar Responsive Mobile ---
$('#sidebarToggleTop').on('click', function() {
    $('.sidebar').addClass('toggled');
    $('.sidebar-overlay').fadeIn(200);
});
$('.sidebar-overlay').on('click', function() {
    $('.sidebar').removeClass('toggled');
    $(this).fadeOut(200);
});
// Fermer la sidebar si on redimensionne en desktop
$(window).on('resize', function() {
    if(window.innerWidth > 768) {
        $('.sidebar').removeClass('toggled');
        $('.sidebar-overlay').hide();
    }
});

// --- Gestion des notifications dans les dropdowns uniquement ---
document.addEventListener('DOMContentLoaded', function() {
    // Clic sur une notification du dropdown: marquer comme lu
    $(document).on('click', '.notif-item', function(e) {
        e.preventDefault();
        var $item = $(this);
        var notifId = $item.data('id');
        
        // Marquer comme lu via AJAX
        $.post('mark_notification_read.php', {
            type: 'notification',
            id: notifId
        });
        
        $item.remove();
        var $badge = $('#alertsDropdown').find('.badge-counter');
        var current = parseInt($badge.text()) || 0;
        var next = Math.max(current - 1, 0);
        $badge.text(next > 99 ? '99+' : next);
    });
    
    // Clic sur un message d'historique: marquer comme lu
    $(document).on('click', '.hist-item', function(e) {
        e.preventDefault();
        var $item = $(this);
        var histId = $item.data('id');
        
        // Marquer comme lu via AJAX
        $.post('mark_notification_read.php', {
            type: 'message',
            id: histId
        });
        
        $item.remove();
        var $badge = $('#messagesDropdown').find('.badge-counter');
        var current = parseInt($badge.text()) || 0;
        var next = Math.max(current - 1, 0);
        $badge.text(next > 99 ? '99+' : next);
    });
});
</script>
