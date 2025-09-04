<?php
// Exemple d'intégration de la notification instantanée
// À ajouter dans ton code de publication de séance

// Inclure la fonction de notification
include('envoyer_notification_instant.php');

// Exemple de publication de séance
try {
    // 1. Insérer la séance
    $sqlSeance = "INSERT INTO seance (dateSeance, heureDebutSeance, heureFinSeance, idCR, idEPLTPS, idES, idPM, idSL, statutSeance) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active')";
    $stmtSeance = $pdo->prepare($sqlSeance);
    $stmtSeance->execute([$dateSeance, $heureDebut, $heureFin, $idCR, $idEPLTPS, $idES, $idPM, $idSL]);
    
    // 2. Insérer dans l'historique
    $sqlHist = "INSERT INTO historique_seance (idSeance, action, dateAction, auteur, commentaire) 
                VALUES (?, 'publication', NOW(), ?, ?)";
    $stmtHist = $pdo->prepare($sqlHist);
    $commentaire = "Séance publiée pour la promotion " . $promotion;
    $stmtHist->execute([$pdo->lastInsertId(), $_SESSION['user_name'], $commentaire]);
    
    // 3. ENVOYER LES NOTIFICATIONS INSTANTANÉMENT
    $idHistSeance = $pdo->lastInsertId();
    envoyerNotificationsPublication($idHistSeance);
    
    echo "Séance publiée et notifications envoyées !";
    
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
