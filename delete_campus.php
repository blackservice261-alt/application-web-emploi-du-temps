<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

$idCP = filter_input(INPUT_POST, 'idCP', FILTER_VALIDATE_INT);
if (!$idCP) {
    echo json_encode(['success' => false, 'message' => 'Paramètre id invalide']);
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM campus WHERE idCP = ?');
    $ok = $stmt->execute([$idCP]);
    echo json_encode(['success' => $ok]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur BD: ' . $e->getMessage()]);
} 