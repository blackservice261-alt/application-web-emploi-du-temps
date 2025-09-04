<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Paramètre id invalide']);
    exit;
}

try {
    // Utiliser les bonnes colonnes de la base et joindre avec ufr
    $stmt = $pdo->prepare('SELECT d.idDP, d.nomDP, d.chefDP, d.telDP, d.emailDP, d.idUFR, u.nomUFR FROM departement d LEFT JOIN ufr u ON d.idUFR = u.idUFR WHERE d.idDP = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'Département introuvable']);
        exit;
    }

    echo json_encode(['success' => true, 'data' => $row]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur BD: ' . $e->getMessage()]);
}
?> 