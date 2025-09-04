<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Démarrer la session pour accéder aux variables de session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclure l'autoload de PHPMailer
require 'vendor/autoload.php';

// Inclure la connexion à la base de données
include('CONNECTIONBD.php');

// Inclure la configuration SMTP des administrateurs
include('config_admin_smtp.php');

/**
 * Fonction pour envoyer les notifications instantanément lors de la publication
 * À appeler directement après l'insertion dans historique_seance
 */
function envoyerNotificationsPublication($idHistSeance) {
    global $pdo;
    
    try {
        // Récupérer la configuration SMTP de l'administrateur connecté
        $smtpConfig = getAdminSMTPConfig($pdo);
        
        if (!$smtpConfig) {
            // Configuration par défaut si aucun admin connecté
            $smtpConfig = [
                'email' => 'admin@upci.ci',
                'nom' => 'Administrateur',
                'smtp_host' => 'smtp.gmail.com',
                'smtp_port' => 587,
                'smtp_username' => 'admin@upci.ci',
                'smtp_password' => 'motdepasse_admin',
                'smtp_encryption' => 'tls',
                'from_name' => 'Administrateur - Emploi du temps UPCI'
            ];
        }
        
        // Configuration SMTP avec les paramètres de l'administrateur connecté
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $smtpConfig['smtp_host'];
        $mail->SMTPAuth = true;
        $mail->Username = $smtpConfig['smtp_username'];
        $mail->Password = $smtpConfig['smtp_password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $smtpConfig['smtp_port'];
        $mail->CharSet = 'UTF-8';
        $mail->setFrom($smtpConfig['email'], $smtpConfig['from_name']);

        // Récupérer les détails de la séance publiée
        $sql = "SELECT hs.idHistSeance, hs.idSeance, s.idPM, s.idES, p.fillierePM,
                       e.nomES, e.prenomES, e.emailES
                FROM historique_seance hs
                JOIN seance s ON hs.idSeance = s.idSeance
                JOIN promotion p ON s.idPM = p.idPM
                JOIN enseignant e ON s.idES = e.idES
                WHERE hs.idHistSeance = ? AND hs.action = 'publication'";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idHistSeance]);
        $seance = $stmt->fetch();

        if (!$seance) {
            return false; // Séance non trouvée
        }

        $promo = $seance['fillierePM'];

        // 1. Mail pour l'enseignant
        $mail->clearAddresses();
        $mail->addAddress($seance['emailES']);
        $mail->Subject = "Nouvelle séance publiée - " . $promo;
        $mail->Body = "Bonjour {$seance['prenomES']} {$seance['nomES']},\n\n" .
                     "Une séance a été publiée pour la promotion {$promo}.\n" .
                     "Veuillez consulter votre emploi du temps.";

        $mail->send();

        // 2. Mails pour les étudiants
        $sqlE = "SELECT nomET, prenomET, emailET FROM etudiant WHERE idPM = ?";
        $stmtE = $pdo->prepare($sqlE);
        $stmtE->execute([$seance['idPM']]);
        $etudiants = $stmtE->fetchAll();

        foreach($etudiants as $et) {
            $mail->clearAddresses();
            $mail->addAddress($et['emailET']);
            $mail->Subject = "Nouvelle séance - " . $promo;
            $mail->Body = "Bonjour {$et['prenomET']},\n\n" .
                         "Une nouvelle séance a été programmée pour votre promotion {$promo}.\n" .
                         "Consultez votre emploi du temps pour plus de détails.";

            $mail->send();
        }

        // Log de succès
        file_put_contents('/var/log/notifier_publication.log', 
            date('Y-m-d H:i:s') . " - Notification instantanée envoyée pour séance ID: {$idHistSeance}\n", 
            FILE_APPEND);

        return true;
        
    } catch (Exception $e) {
        // Log d'erreur
        file_put_contents('/var/log/mail_errors.log', 
            date('Y-m-d H:i:s') . " - Erreur notification instantanée: " . $mail->ErrorInfo . "\n", 
            FILE_APPEND);
        return false;
    }
}

/**
 * Exemple d'utilisation dans ton code de publication :
 * 
 * // Après avoir inséré dans historique_seance :
 * $lastId = $pdo->lastInsertId();
 * 
 * // Envoyer les notifications immédiatement
 * envoyerNotificationsPublication($lastId);
 */
?>
