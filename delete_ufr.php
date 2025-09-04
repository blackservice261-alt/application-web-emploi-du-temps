<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

// Support JSON payload { idUFR: N } or form-encoded idUFR
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
$idUFR = null;
if (is_array($data) && isset($data['idUFR'])) {
    $idUFR = filter_var($data['idUFR'], FILTER_VALIDATE_INT);
}
if (!$idUFR) {
    $idUFR = filter_input(INPUT_POST, 'idUFR', FILTER_VALIDATE_INT);
}
if (!$idUFR) {
    echo json_encode(['success' => false, 'message' => 'Paramètre id invalide']);
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM ufr WHERE idUFR = ?');
    $ok = $stmt->execute([$idUFR]);
    echo json_encode(['success' => $ok]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur BD: ' . $e->getMessage()]);
}
?>
