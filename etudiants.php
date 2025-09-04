<?php
require_once 'CONNECTIONBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        
        // Récupérer ou créer la promotion
        $stmt = $pdo->prepare("SELECT idPM FROM promotion WHERE fillierePM = ? AND niveauPM = ? AND groupePM = ?");
        $stmt->execute([$_POST['filiere'], $_POST['niveau'], $_POST['groupe']]);
        $promotion = $stmt->fetch();
        
        if (!$promotion) {
            // Créer la promotion si elle n'existe pas
            $stmt = $pdo->prepare("INSERT INTO promotion (fillierePM, niveauPM, groupePM) VALUES (?, ?, ?)");
            $stmt->execute([$_POST['filiere'], $_POST['niveau'], $_POST['groupe']]);
            $idPM = $pdo->lastInsertId();
        } else {
            $idPM = $promotion['idPM'];
        }
        
        // Insérer l'étudiant
        $stmt = $pdo->prepare("INSERT INTO etudiant (matriculeETU, nomETU, prenomETU, emailETU, telETU, sexeETU, dateETU, adresseETU, idPM)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['matricule'],
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['email'],
            $_POST['telephone'],
            $_POST['sexe'],
            $_POST['date_naissance'],
            $_POST['adresse'],
            $idPM
        ]);
        
        $pdo->commit();
        header('Location: Listesetudiants2.php?success=1');
        exit;
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?> 