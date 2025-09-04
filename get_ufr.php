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
    $stmt = $pdo->prepare('SELECT u.idUFR, u.nomUFR, u.directeurUFR, u.idCP, c.nomCP FROM ufr u LEFT JOIN campus c ON u.idCP = c.idCP WHERE u.idUFR = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'UFR introuvable']);
        exit;
    }

    echo json_encode(['success' => true, 'data' => $row]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur BD: ' . $e->getMessage()]);
}
?>
