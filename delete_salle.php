<?php
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $data = json_decode(file_get_contents('php://input'), true);

        if (!isset($data['id'])) {
            throw new Exception('ID de la salle non fourni');
        }

        // Supprimer la salle
        $stmt = $pdo->prepare("DELETE FROM salle WHERE idSL = ?");
        $stmt->execute([$data['id']]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Salle supprimée avec succès']);
        } else {
            echo json_encode(['error' => 'Salle non trouvée']);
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