<?php
require_once 'check_auth.php';
// Seuls les administrateurs et responsables peuvent accéder à cette page
requireRole(['admin', 'responsable']);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'CONNECTIONBD.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data || !isset($data['id']) || empty($data['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'ID non fourni']);
        exit;
    }
    
    // Vérifier si le cours existe
    $stmt = $pdo->prepare("SELECT idCR, nomCR FROM cours WHERE idCR = ?");
    $stmt->execute([$data['id']]);
    $cours = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cours) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Cours non trouvé']);
        exit;
    }
    
    // Vérifier si le cours est utilisé dans des disponibilités
    $checkQuery = "SELECT COUNT(*) FROM disponibilite_es WHERE idCR = ?";
    $checkStmt = $pdo->prepare($checkQuery);
    $checkStmt->execute([$data['id']]);
    
    if ($checkStmt->fetchColumn() > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Impossible de supprimer ce cours car il est utilisé dans des disponibilités']);
        exit;
    }
    
    // Supprimer le cours
    $query = "DELETE FROM cours WHERE idCR = ?";
    $stmt = $pdo->prepare($query);
    $result = $stmt->execute([$data['id']]);

    if ($result && $stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Cours supprimé avec succès']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Erreur lors de la suppression']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur de base de données: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur serveur: ' . $e->getMessage()]);
}
?> 