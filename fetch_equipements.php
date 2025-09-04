<?php
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php';
$idSL = $_POST['idSL'] ?? '';
if (!$idSL) {
    echo json_encode(['equipements' => []]);
    exit;
}
$db = $conn ?? null;
$stmt = $db->prepare('SELECT idEQ, nomEQ FROM equipement WHERE idSL = ?');
$stmt->execute([$idSL]);
$equipements = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode(['equipements' => $equipements]);
exit; 