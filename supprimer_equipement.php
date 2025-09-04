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
        echo json_encode(['success' => false, 'error' => 'ID de l\'équipement non fourni']);
        exit;
    }

    // Vérifier si l'équipement existe
    $stmt = $pdo->prepare("SELECT idEQ, nomEQ FROM equipement WHERE idEQ = ?");
    $stmt->execute([$data['id']]);
    $equipement = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$equipement) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Équipement non trouvé']);
        exit;
    }

    // Vérifier s'il y a des contraintes de clé étrangère
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM seance_equipement WHERE idEQ = ?");
    $stmt->execute([$data['id']]);
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Impossible de supprimer cet équipement car il est utilisé dans des séances']);
        exit;
    }

    // Supprimer l'équipement
    $stmt = $pdo->prepare("DELETE FROM equipement WHERE idEQ = ?");
    $result = $stmt->execute([$data['id']]);

    if ($result && $stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Équipement supprimé avec succès']);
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