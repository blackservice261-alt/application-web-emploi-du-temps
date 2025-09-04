<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

echo "<h1>Test des Rôles et Droits d'Accès</h1>";

if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    echo "<p style='color: red;'>❌ Aucune session active. Veuillez vous connecter.</p>";
    echo "<a href='bienvenue.php'>Retour à la page de connexion</a>";
    exit();
}

echo "<h2>Informations de Session</h2>";
echo "<p><strong>ID Utilisateur:</strong> " . $_SESSION['user_id'] . "</p>";
echo "<p><strong>Email:</strong> " . $_SESSION['user_email'] . "</p>";
echo "<p><strong>Nom:</strong> " . $_SESSION['user_nom'] . "</p>";
echo "<p><strong>Prénom:</strong> " . $_SESSION['user_prenom'] . "</p>";
echo "<p><strong>Rôle:</strong> " . $_SESSION['user_role'] . "</p>";

echo "<h2>Test des Fonctions de Rôles</h2>";

require_once 'check_auth.php';

echo "<p><strong>isAdmin():</strong> " . (isAdmin() ? "✅ Oui" : "❌ Non") . "</p>";
echo "<p><strong>isResponsable():</strong> " . (isResponsable() ? "✅ Oui" : "❌ Non") . "</p>";
echo "<p><strong>isEnseignant():</strong> " . (isEnseignant() ? "✅ Oui" : "❌ Non") . "</p>";
echo "<p><strong>canAccessAdmin():</strong> " . (canAccessAdmin() ? "✅ Oui" : "❌ Non") . "</p>";

echo "<h2>Pages Accessibles</h2>";

$pages = [
    'tableau_de_bord.php' => ['admin', 'responsable', 'enseignant'],
    'ListeComptesActifs.php' => ['admin'],
    'formulaire_compte.php' => ['admin'],
    'Listesenseignants2.php' => ['admin', 'responsable'],
    'Listesdisponibilite2.php' => ['admin', 'responsable', 'enseignant'],
    'emploi_temps_enseignant.php' => ['admin', 'responsable', 'enseignant'],
    'Listesetudiants2.php' => ['admin', 'responsable'],
    'Listessalles2.php' => ['admin', 'responsable'],
    'Listescours2.php' => ['admin', 'responsable'],
    'Listespromotion2.php' => ['admin', 'responsable'],
    'Listescampus2.php' => ['admin', 'responsable'],
    'Listesufr2.php' => ['admin', 'responsable'],
    'Listesdepartement2.php' => ['admin', 'responsable'],
    'Listesequipement2.php' => ['admin', 'responsable'],
    'emploi_de_temps.php' => ['admin'],
    'emploi_temps_etudiant.php' => ['admin', 'responsable']
];

foreach ($pages as $page => $allowedRoles) {
    $canAccess = checkRole($allowedRoles);
    echo "<p><strong>$page:</strong> " . ($canAccess ? "✅ Accessible" : "❌ Non accessible") . " (Rôles: " . implode(', ', $allowedRoles) . ")</p>";
}

echo "<h2>Actions</h2>";
echo "<a href='tableau_de_bord.php'>Aller au Tableau de Bord</a><br>";
echo "<a href='logout.php'>Se Déconnecter</a><br>";
echo "<a href='bienvenue.php'>Retour à l'Accueil</a>";
?> 