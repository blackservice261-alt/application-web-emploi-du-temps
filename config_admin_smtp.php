<?php
/**
 * Configuration SMTP pour les administrateurs
 * Chaque administrateur peut configurer ses propres paramètres
 */

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fonction pour récupérer la configuration SMTP de l'admin connecté
function getAdminSMTPConfig($pdo) {
    if (!isset($_SESSION['user_email'])) {
        return null;
    }
    
    // Récupérer les infos de l'admin connecté
    $stmt = $pdo->prepare("SELECT email, nom, prenom, smtp_password FROM utilisateur WHERE email = ? AND role = 'admin' LIMIT 1");
    $stmt->execute([$_SESSION['user_email']]);
    $admin = $stmt->fetch();
    
    if (!$admin) {
        return null;
    }
    
    // Configuration par défaut (à personnaliser selon vos besoins)
    return [
        'email' => $admin['email'],
        'nom' => $admin['nom'] . ' ' . $admin['prenom'],
        'smtp_host' => 'smtp.gmail.com',
        'smtp_port' => 587,
        'smtp_username' => $admin['email'],
        'smtp_password' => $admin['smtp_password'] ?? 'motdepasse_admin', // Mot de passe d'application Gmail
        'smtp_encryption' => 'tls',
        'from_name' => $admin['nom'] . ' ' . $admin['prenom'] . ' - Emploi du temps UPCI'
    ];
}

// Fonction pour configurer les paramètres SMTP d'un administrateur
function configurerSMTPAdmin($pdo, $email, $smtpPassword) {
    try {
        $stmt = $pdo->prepare("UPDATE utilisateur SET smtp_password = ? WHERE email = ? AND role = 'admin'");
        $stmt->execute([$smtpPassword, $email]);
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// Fonction pour ajouter la colonne smtp_password si elle n'existe pas
function ajouterColonneSMTPPassword($pdo) {
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM utilisateur LIKE 'smtp_password'");
        if ($stmt->rowCount() == 0) {
            $pdo->exec("ALTER TABLE utilisateur ADD COLUMN smtp_password VARCHAR(255) NULL AFTER email");
        }
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
