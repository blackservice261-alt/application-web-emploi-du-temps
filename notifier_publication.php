<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Inclure l'autoload de PHPMailer
require 'vendor/autoload.php';

// Inclure la connexion à la base de données
include('CONNECTIONBD.php');

// Configuration SMTP (exemple pour Gmail)
$mail = new PHPMailer(true);

try {
    // Paramètres SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'tonemail@gmail.com'; // Remplace par ton email
    $mail->Password = 'tonmotdepasse'; // Remplace par ton mot de passe
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom('noreply@ton-domaine.ci', 'Emploi du temps');

    // Récupérer les séances non notifiées
    $sql = "SELECT hs.idHistSeance, hs.idSeance, s.idPM, s.idES, p.fillierePM,
                   e.nomES, e.prenomES, e.emailES
            FROM historique_seance hs
            JOIN seance s ON hs.idSeance = s.idSeance
            JOIN promotion p ON s.idPM = p.idPM
            JOIN enseignant e ON s.idES = e.idES
            WHERE hs.action = 'publication' AND hs.mail_envoye = 0";
    
    $stmt = $pdo->query($sql);
    $seances = $stmt->fetchAll();

    foreach($seances as $row) {
        $idHist = $row['idHistSeance'];
        $promo = $row['fillierePM'];

        // 1. Mail pour l'enseignant
        $mail->clearAddresses();
        $mail->addAddress($row['emailES']);
        $mail->Subject = "Nouvelle séance publiée - " . $promo;
        $mail->Body = "Bonjour {$row['prenomES']} {$row['nomES']},\n\n" .
                     "Une séance a été publiée pour la promotion {$promo}.\n" .
                     "Veuillez consulter votre emploi du temps.";

        $mail->send();

        // 2. Mails pour les étudiants
        $sqlE = "SELECT nomET, prenomET, emailET FROM etudiant WHERE idPM = ?";
        $stmtE = $pdo->prepare($sqlE);
        $stmtE->execute([$row['idPM']]);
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

        // Marquer comme envoyé
        $updateStmt = $pdo->prepare("UPDATE historique_seance SET mail_envoye = 1 WHERE idHistSeance = ?");
        $updateStmt->execute([$idHist]);
        
        // Log de succès
        file_put_contents('/var/log/notifier_publication.log', 
            date('Y-m-d H:i:s') . " - Notification envoyée pour séance ID: {$idHist}\n", 
            FILE_APPEND);
    }
    
} catch (Exception $e) {
    // Log d'erreur
    file_put_contents('/var/log/mail_errors.log', 
        date('Y-m-d H:i:s') . " - Erreur: " . $mail->ErrorInfo . "\n", 
        FILE_APPEND);
}
?>
