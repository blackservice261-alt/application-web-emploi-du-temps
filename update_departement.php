<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

// Supporte application/x-www-form-urlencoded et application/json
$contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';
$isJson = stripos($contentType, 'application/json') !== false;

if ($isJson) {
    $rawBody = file_get_contents('php://input');
    $body = json_decode($rawBody, true) ?: [];
    $idDP = isset($body['idDP']) ? (int)$body['idDP'] : 0;
    $nomDP = isset($body['nomDP']) ? trim($body['nomDP']) : '';
    $ufrDP = isset($body['ufrDP']) ? trim($body['ufrDP']) : '';
    $chefDP = isset($body['chefDP']) ? trim($body['chefDP']) : '';
    $contactDP = isset($body['contactDP']) ? trim($body['contactDP']) : '';
    $emailDP = isset($body['emailDP']) ? trim($body['emailDP']) : '';
} else {
    $idDP = filter_input(INPUT_POST, 'idDP', FILTER_VALIDATE_INT);
    $nomDP = isset($_POST['nomDP']) ? trim($_POST['nomDP']) : '';
    $ufrDP = isset($_POST['ufrDP']) ? trim($_POST['ufrDP']) : '';
    $chefDP = isset($_POST['chefDP']) ? trim($_POST['chefDP']) : '';
    $contactDP = isset($_POST['contactDP']) ? trim($_POST['contactDP']) : '';
    $emailDP = isset($_POST['emailDP']) ? trim($_POST['emailDP']) : '';
}

if (!$idDP || $nomDP === '' || $ufrDP === '' || $chefDP === '' || $contactDP === '' || $emailDP === '') {
    echo json_encode(['success' => false, 'message' => 'Champs requis manquants']);
    exit;
}

try {
    $stmt = $pdo->prepare('UPDATE departement SET nomDP = ?, idUFR = ?, chefDP = ?, telDP = ?, emailDP = ? WHERE idDP = ?');
    $ok = $stmt->execute([$nomDP, $ufrDP, $chefDP, $contactDP, $emailDP, $idDP]);
    echo json_encode(['success' => (bool)$ok]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur BD: ' . $e->getMessage()]);
}
?> 