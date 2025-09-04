<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'CONNECTIONBD.php';

// Suppression du compte de l'utilisateur connecté
if (isset($_SESSION['user_id'])) {
    $id = $_SESSION['user_id'];
    $stmt = $pdo->prepare('DELETE FROM utilisateur WHERE idUtilisateur = ?');
    $stmt->execute([$id]);
}

// Détruire la session et rediriger
session_unset();
session_destroy();
header('Location: bienvenue.php');
exit();
?> 