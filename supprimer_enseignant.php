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
        echo json_encode(['success' => false, 'error' => 'ID de l\'enseignant non fourni']);
        exit;
    }
    
    // Vérifier si l'enseignant existe
    $stmt = $pdo->prepare("SELECT idES, nomES FROM enseignant WHERE idES = ?");
    $stmt->execute([$data['id']]);
    $enseignant = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$enseignant) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Enseignant non trouvé']);
        exit;
    }
    
    // Vérifier s'il y a des contraintes de clé étrangère
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM disponibilite_es WHERE idES = ?");
    $stmt->execute([$data['id']]);
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Impossible de supprimer cet enseignant car il a des disponibilités']);
        exit;
    }
    
    // Supprimer l'enseignant
    $stmt = $pdo->prepare("DELETE FROM enseignant WHERE idES = ?");
    $result = $stmt->execute([$data['id']]);
    
    if ($result && $stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Enseignant supprimé avec succès']);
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