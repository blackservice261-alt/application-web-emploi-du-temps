<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

$idUFR = filter_input(INPUT_POST, 'idUFR', FILTER_VALIDATE_INT);
$nomUFR = isset($_POST['nomUFR']) ? trim($_POST['nomUFR']) : '';
$directeurUFR = isset($_POST['directeurUFR']) ? trim($_POST['directeurUFR']) : '';
$idCP = filter_input(INPUT_POST, 'idCP', FILTER_VALIDATE_INT);

if (!$idUFR || $nomUFR === '' || $directeurUFR === '' || !$idCP) {
    echo json_encode(['success' => false, 'message' => 'Champs requis manquants']);
    exit;
}

try {
    $stmt = $pdo->prepare('UPDATE ufr SET nomUFR = ?, directeurUFR = ?, idCP = ? WHERE idUFR = ?');
    $ok = $stmt->execute([$nomUFR, $directeurUFR, $idCP, $idUFR]);
    echo json_encode(['success' => $ok]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur BD: ' . $e->getMessage()]);
}
?>
