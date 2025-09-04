<?php
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php';

if (!isset($_POST['id']) || !isset($_POST['filiere']) || !isset($_POST['niveau']) || !isset($_POST['groupe'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Données manquantes']);
    exit;
}

try {
    $sql = "UPDATE promotion SET fillierePM = ?, niveauPM = ?, groupePM = ? WHERE idPM = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['filiere'],
        $_POST['niveau'],
        $_POST['groupe'],
        $_POST['id']
    ]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Promotion modifiée avec succès']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Promotion non trouvée']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur lors de la modification: ' . $e->getMessage()]);
}
?> 