<?php
require_once __DIR__ . '/CONNECTIONBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $fillierePM = $_POST['fillierePM'];
        $niveauPM = $_POST['niveauPM'];
        $groupePM = $_POST['groupePM'];
        
        // Vérifier si la promotion existe déjà
        $sql = "SELECT idPM FROM promotion WHERE fillierePM = ? AND niveauPM = ? AND groupePM = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$fillierePM, $niveauPM, $groupePM]);
        
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Cette promotion existe déjà']);
            exit;
        }
        
        // Insérer la nouvelle promotion
        $sql = "INSERT INTO promotion (fillierePM, niveauPM, groupePM) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$fillierePM, $niveauPM, $groupePM]);
        
        echo json_encode(['success' => true, 'message' => 'Promotion ajoutée avec succès']);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?> 