<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification de la session
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    header("Location: bienvenue.php");
    exit();
}

$userRole = strtolower($_SESSION['user_role']);

// Fonction pour vérifier si l'utilisateur a le rôle requis
function checkRole($requiredRoles) {
    global $userRole;
    if (is_string($requiredRoles)) {
        $requiredRoles = [$requiredRoles];
    }
    return in_array($userRole, $requiredRoles);
}

// Fonction pour rediriger si l'utilisateur n'a pas les droits
function requireRole($requiredRoles, $redirectUrl = 'bienvenue.php') {
    if (!checkRole($requiredRoles)) {
        header("Location: $redirectUrl");
        exit();
    }
}

// Fonction pour vérifier si l'utilisateur est admin
function isAdmin() {
    return checkRole('admin');
}

// Fonction pour vérifier si l'utilisateur est responsable
function isResponsable() {
    return checkRole('responsable');
}

// Fonction pour vérifier si l'utilisateur est enseignant
function isEnseignant() {
    return checkRole('enseignant');
}

// Fonction pour vérifier si l'utilisateur peut accéder aux fonctionnalités d'administration
function canAccessAdmin() {
    return checkRole(['admin', 'responsable']);
}
?> 