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
    
    if (!$input || !isset($input['idETU'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Données manquantes']);
        exit;
    }
    
    // Validation des champs requis
    $required_fields = ['idETU', 'matriculeETU', 'nomETU', 'prenomETU', 'emailETU', 'telETU', 'adresseETU'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty(trim($input[$field]))) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => "Le champ '$field' est requis"]);
            exit;
        }
    }
    
    // Vérifier si l'étudiant existe
    $stmt = $pdo->prepare("SELECT idETU FROM etudiant WHERE idETU = ?");
    $stmt->execute([$input['idETU']]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Étudiant non trouvé']);
        exit;
    }
    
    // Récupérer l'ID de la promotion à partir des données
    $stmt = $pdo->prepare("SELECT idPM FROM promotion WHERE fillierePM = ? AND niveauPM = ? AND groupePM = ?");
    $stmt->execute([$input['fillierePM'], $input['niveauPM'], $input['groupePM']]);
    $promotion = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$promotion) {
        // Créer la promotion si elle n'existe pas
        $stmt = $pdo->prepare("INSERT INTO promotion (fillierePM, niveauPM, groupePM) VALUES (?, ?, ?)");
        $stmt->execute([$input['fillierePM'], $input['niveauPM'], $input['groupePM']]);
        $idPM = $pdo->lastInsertId();
    } else {
        $idPM = $promotion['idPM'];
    }
    
    // Mettre à jour l'étudiant (sans les champs manquants)
    $stmt = $pdo->prepare("UPDATE etudiant SET
        matriculeETU = ?, nomETU = ?, prenomETU = ?, emailETU = ?, 
        telETU = ?, adresseETU = ?, idPM = ? 
        WHERE idETU = ?");
    
    $result = $stmt->execute([
        trim($input['matriculeETU']),
        trim($input['nomETU']),
        trim($input['prenomETU']),
        trim($input['emailETU']),
        trim($input['telETU']),
        trim($input['adresseETU']),
        $idPM,
        $input['idETU']
    ]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Étudiant modifié avec succès']);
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