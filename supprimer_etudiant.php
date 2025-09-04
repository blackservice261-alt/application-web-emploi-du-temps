<?php
require_once 'check_auth.php';
// Seuls les administrateurs et responsables peuvent accéder à cette page
requireRole(['admin', 'responsable']);
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['id'])) {
            throw new Exception('ID de l\'étudiant non fourni');
        }

        // Supprimer l'étudiant
        $stmt = $pdo->prepare("DELETE FROM etudiant WHERE idETU = ?");
        $stmt->execute([$data['id']]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Étudiant supprimé avec succès']);
        } else {
            echo json_encode(['error' => 'Étudiant non trouvé']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Erreur lors de la suppression: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
}
?> 