<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

$idCP = filter_input(INPUT_POST, 'idCP', FILTER_VALIDATE_INT);
$codeCP = isset($_POST['codeCP']) ? trim($_POST['codeCP']) : '';
$nomCP = isset($_POST['nomCP']) ? trim($_POST['nomCP']) : '';
$adressephyCP = isset($_POST['adressephyCP']) ? trim($_POST['adressephyCP']) : '';
$adressemapCP = isset($_POST['adressemapCP']) ? trim($_POST['adressemapCP']) : '';

if (!$idCP || $codeCP === '' || $nomCP === '' || $adressephyCP === '') {
    echo json_encode(['success' => false, 'message' => 'Champs requis manquants']);
    exit;
}

try {
    $stmt = $pdo->prepare('UPDATE campus SET codeCP = ?, nomCP = ?, adressephyCP = ?, adressemapCP = ? WHERE idCP = ?');
    $ok = $stmt->execute([$codeCP, $nomCP, $adressephyCP, $adressemapCP, $idCP]);
    echo json_encode(['success' => $ok]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur BD: ' . $e->getMessage()]);
} 