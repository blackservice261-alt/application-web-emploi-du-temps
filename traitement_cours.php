<?php
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nomCR = $_POST['nomCR'];
        $typeCR = $_POST['typeCR'];
        
        // Vérifier si le cours existe déjà
        $checkQuery = "SELECT idCR FROM cours WHERE nomCR = ? AND typeCR = ?";
        $checkStmt = $pdo->prepare($checkQuery);
        $checkStmt->execute([$nomCR, $typeCR]);
        
        if ($checkStmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Ce cours existe déjà']);
            exit;
        }

        // Insérer le nouveau cours
        $query = "INSERT INTO cours (nomCR, typeCR) VALUES (?, ?)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$nomCR, $typeCR]);

        echo json_encode(['success' => true, 'message' => 'Cours ajouté avec succès']);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?> 