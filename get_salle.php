<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'CONNECTIONBD.php';

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'ID non fourni']);
    exit;
}

try {
    $id = (int)$_GET['id'];
    
    $stmt = $pdo->prepare("
        SELECT s.*, c.nomCP as nomCampus, c.idCP 
        FROM salle s 
        LEFT JOIN campus c ON s.idCP = c.idCP 
        WHERE s.idSL = ?
    ");
    $stmt->execute([$id]);
    $salle = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($salle) {
        echo json_encode(['success' => true, 'data' => $salle]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Salle non trouvée']);
    }
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur de base de données: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur serveur: ' . $e->getMessage()]);
}
?> 