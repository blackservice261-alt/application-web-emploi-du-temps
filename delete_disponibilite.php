<?php
require_once 'CONNECTIONBD.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['idDSPSLT']) || !is_numeric($input['idDSPSLT'])) {
    echo json_encode(['success' => false, 'message' => 'ID manquant ou invalide']);
    exit;
}
$id = intval($input['idDSPSLT']);
try {
    $stmt = $pdo->prepare('DELETE FROM disponibilite_slt WHERE idDSPSLT = ?');
    $stmt->execute([$id]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucune disponibilité supprimée']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} 