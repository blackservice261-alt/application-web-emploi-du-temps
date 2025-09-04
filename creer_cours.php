<?php
require_once 'CONNECTIONBD.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nomCR = $_POST['nomCR'];
        $typeCR = $_POST['typeCR'];
        
        // Vérifier si le cours existe déjà
        $stmt = $pdo->prepare("SELECT idCR FROM cours WHERE nomCR = ?");
        $stmt->execute([$nomCR]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Ce cours existe déjà']);
            exit;
        }
        
        // Insérer le nouveau cours
        $stmt = $pdo->prepare("INSERT INTO cours (nomCR, typeCR) VALUES (?, ?)");
        $stmt->execute([$nomCR, $typeCR]);
        
        $id = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'message' => 'Cours créé avec succès', 'id' => $id]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?> 