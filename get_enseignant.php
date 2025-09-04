<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'CONNECTIONBD.php';

if (!isset($_GET['id']) && !isset($_POST['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'ID non fourni']);
    exit;
}

try {
    $id = $_GET['id'] ?? $_POST['id'];
    
    $query = "SELECT * FROM enseignant WHERE idES = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id' => $id]);
    $enseignant = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($enseignant) {
        echo json_encode(['success' => true, 'data' => $enseignant]);
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Enseignant non trouvé']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur lors de la récupération des données: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur serveur: ' . $e->getMessage()]);
}
?> 