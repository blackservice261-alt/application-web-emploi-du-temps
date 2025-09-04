<?php
// Traitement du formulaire d'inscription
require_once 'CONNECTIONBD.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = $_POST['prenom'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_repeat = $_POST['password_repeat'] ?? '';
    $role = $_POST['role'] ?? '';
    $roles_valides = ['etudiant', 'enseignant'];
    if (!in_array($role, $roles_valides)) {
        $message = "<div class='alert alert-danger text-center'>Rôle invalide.</div>";
    } elseif ($password !== $password_repeat) {
        $message = "<div class='alert alert-danger text-center'>Les mots de passe ne correspondent pas.</div>";
    } else {
        // Vérifier si l'email ou le téléphone existe déjà
        $check = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE email = :email OR telephone = :telephone");
        $check->bindParam(':email', $email);
        $check->bindParam(':telephone', $telephone);
        $check->execute();
        if ($check->fetchColumn() > 0) {
            $message = "<div class='alert alert-danger text-center'>Cet email ou ce numéro de téléphone est déjà utilisé. Veuillez en choisir un autre.</div>";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateur (prenom, nom, email, telephone, motDePasse, statut, role) VALUES (:prenom, :nom, :email, :telephone, :motDePasse, 'inactif', :role)");
            $stmt->bindParam(':prenom', $prenom);
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telephone', $telephone);
            $stmt->bindParam(':motDePasse', $hash);
            $stmt->bindParam(':role', $role);
            if ($stmt->execute()) {
                header("Location: bienvenue.php?pending=1");
                exit();
            } else {
                $message = "<div class='alert alert-danger text-center'>Erreur lors de la création du compte.</div>";
            }
        }
    }
}
?> 