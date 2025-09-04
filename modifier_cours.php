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
    
    if (!$input || !isset($input['idCR'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Données manquantes']);
        exit;
    }
    
    // Validation des champs requis
    $required_fields = ['idCR', 'nomCR', 'volumehrCR', 'creditsCR', 'typeCR'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty(trim($input[$field]))) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => "Le champ '$field' est requis"]);
            exit;
        }
    }
    
    // Vérifier si le cours existe
    $stmt = $pdo->prepare("SELECT idCR FROM cours WHERE idCR = ?");
    $stmt->execute([$input['idCR']]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Cours non trouvé']);
        exit;
    }
    
    $query = "UPDATE cours SET nomCR = ?, volumehrCR = ?, creditsCR = ?, typeCR = ? WHERE idCR = ?";
    $stmt = $pdo->prepare($query);
    $result = $stmt->execute([
        trim($input['nomCR']),
        trim($input['volumehrCR']),
        trim($input['creditsCR']),
        trim($input['typeCR']),
        $input['idCR']
    ]);

    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Cours modifié avec succès']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Erreur lors de la modification']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur de base de données: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur serveur: ' . $e->getMessage()]);
}
?> 