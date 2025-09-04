<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'CONNECTIONBD.php';

try {
    if (!isset($_GET['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'ID du cours non spécifié']);
        exit;
    }

    $id = $_GET['id'];
    
    $query = "SELECT * FROM cours WHERE idCR = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id' => $id]);
    
    $cours = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($cours) {
        echo json_encode(['success' => true, 'data' => $cours]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Cours non trouvé']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur de base de données: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur serveur: ' . $e->getMessage()]);
}
?> 