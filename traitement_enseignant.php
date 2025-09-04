<?php
require_once 'CONNECTIONBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nomES = $_POST['nomES'];
        $prenomES = $_POST['prenomES'];
        $gradeES = $_POST['gradeES'];
        $matriculeES = $_POST['matriculeES'];
        $emailES = $_POST['emailES'];
        $telES = $_POST['telES'];
        
        // Vérifier si un enseignant avec ce matricule existe déjà
        $checkQuery = "SELECT idES FROM enseignant WHERE matriculeES = ?";
        $checkStmt = $pdo->prepare($checkQuery);
        $checkStmt->execute([$matriculeES]);
        
        if ($checkStmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Un enseignant avec ce matricule existe déjà.']);
            exit;
        }

        // Insérer le nouvel enseignant
        $query = "INSERT INTO enseignant (matriculeES, nomES, prenomES, gradeES, emailES, telES) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$matriculeES, $nomES, $prenomES, $gradeES, $emailES, $telES]);
        
        echo json_encode(['success' => true, 'message' => 'Enseignant ajouté avec succès']);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?> 