<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/CONNECTIONBD.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validation des données requises
    if (!$input) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Données JSON invalides']);
        exit;
    }
    
    $required_fields = ['nomEQ', 'typeEQ', 'etatEQ', 'nomSL', 'dateAQEQ'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty(trim($input[$field]))) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => "Le champ '$field' est requis"]);
            exit;
        }
    }
    
    // Récupérer l'ID de la salle à partir du nom
    $stmt = $pdo->prepare("SELECT idSL FROM salle WHERE nomSL = ?");
    $stmt->execute([trim($input['nomSL'])]);
    $salle = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$salle) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Salle non trouvée: ' . $input['nomSL']]);
        exit;
    }
    
    // Vérifier si l'équipement existe déjà (même nom et même salle)
    $stmt = $pdo->prepare("SELECT idEQ FROM equipement WHERE nomEQ = ? AND idSL = ?");
    $stmt->execute([trim($input['nomEQ']), $salle['idSL']]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Un équipement avec ce nom existe déjà dans cette salle']);
        exit;
    }
    
    // Insérer l'équipement
    $stmt = $pdo->prepare("
        INSERT INTO equipement (nomEQ, typeEQ, etatEQ, idSL, dateAQEQ) 
        VALUES (?, ?, ?, ?, ?)
    ");
    
    $result = $stmt->execute([
        trim($input['nomEQ']),
        trim($input['typeEQ']),
        trim($input['etatEQ']),
        $salle['idSL'],
        $input['dateAQEQ']
    ]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Équipement ajouté avec succès']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Erreur lors de l\'insertion en base de données']);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur de base de données: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur serveur: ' . $e->getMessage()]);
}
?> 