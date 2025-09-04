<?php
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
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        // Si ce n'est pas du JSON, essayer avec $_POST
        $input = $_POST;
    }
    
    // Vérification des champs requis
    $required_fields = ['nom', 'batiment', 'capacite', 'type', 'idCP', 'id'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty(trim($input[$field]))) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => "Le champ '$field' est requis"]);
            exit;
        }
    }
    
    // Vérifier si la salle existe
    $stmt = $pdo->prepare("SELECT idSL FROM salle WHERE idSL = ?");
    $stmt->execute([$input['id']]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Salle non trouvée']);
        exit;
    }
    
    // Vérifier si le campus existe
    $stmt = $pdo->prepare("SELECT idCP FROM campus WHERE idCP = ?");
    $stmt->execute([$input['idCP']]);
    if (!$stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Campus non trouvé']);
        exit;
    }
    
    $stmt = $pdo->prepare("
        UPDATE salle 
        SET nomSL = ?, batimentSL = ?, capaciteSL = ?, typeSL = ?, idCP = ? 
        WHERE idSL = ?
    ");
    $result = $stmt->execute([
        trim($input['nom']),
        trim($input['batiment']),
        (int)$input['capacite'],
        trim($input['type']),
        (int)$input['idCP'],
        (int)$input['id']
    ]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Salle mise à jour avec succès']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Erreur lors de la mise à jour']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur de base de données: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur serveur: ' . $e->getMessage()]);
}
?> 