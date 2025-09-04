<?php
require_once 'CONNECTIONBD.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
if (!isset($input['idDSPSLT']) || !is_numeric($input['idDSPSLT']) || !isset($input['nouveauStatut'])) {
    echo json_encode(['success' => false, 'message' => 'ID ou statut manquant']);
    exit;
}
$id = intval($input['idDSPSLT']);
$statut = $input['nouveauStatut'];
$statuts_valides = ['disponible', 'indisponible', 'réservé', 'maintenance'];
if (!in_array($statut, $statuts_valides)) {
    echo json_encode(['success' => false, 'message' => 'Statut invalide']);
    exit;
}
try {
    $stmt = $pdo->prepare('UPDATE disponibilite_slt SET statutDSPSLT = ? WHERE idDSPSLT = ?');
    $stmt->execute([$statut, $id]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucune modification effectuée']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} 