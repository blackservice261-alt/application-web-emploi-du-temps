<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

$idDP = filter_input(INPUT_POST, 'idDP', FILTER_VALIDATE_INT);
if (!$idDP) {
    echo json_encode(['success' => false, 'message' => 'Paramètre id invalide']);
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM departement WHERE idDP = ?');
    $ok = $stmt->execute([$idDP]);
    echo json_encode(['success' => $ok]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur BD: ' . $e->getMessage()]);
}
?> 