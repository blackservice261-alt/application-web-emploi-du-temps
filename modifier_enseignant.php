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
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['idES'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Données manquantes']);
        exit;
    }
    
    // Validation des champs requis
    $required_fields = ['idES', 'matriculeES', 'nomES', 'prenomES', 'gradeES', 'emailES', 'telES'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty(trim($input[$field]))) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => "Le champ '$field' est requis"]);
            exit;
        }
    }
    
    // Vérifier si le matricule existe déjà pour un autre enseignant
    $stmt = $pdo->prepare("SELECT idES FROM enseignant WHERE matriculeES = ? AND idES != ?");
    $stmt->execute([
        $input['matriculeES'],
        $input['idES']
    ]);
    if ($stmt->fetch()) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Matricule déjà utilisé par un autre enseignant']);
        exit;
    }
    
    // Vérifier si l'enseignant existe
    $stmt = $pdo->prepare("SELECT idES FROM enseignant WHERE idES = ?");
    $stmt->execute([$input['idES']]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Enseignant non trouvé']);
        exit;
    }
    
    $query = "UPDATE enseignant SET matriculeES = ?, nomES = ?, prenomES = ?, gradeES = ?, emailES = ?, telES = ? WHERE idES = ?";
    $stmt = $pdo->prepare($query);
    $result = $stmt->execute([
        trim($input['matriculeES']),
        trim($input['nomES']),
        trim($input['prenomES']),
        trim($input['gradeES']),
        trim($input['emailES']),
        trim($input['telES']),
        $input['idES']
    ]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Enseignant modifié avec succès']);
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