<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$nomUFR = isset($_POST['nomUFR']) ? trim($_POST['nomUFR']) : '';
$directeurUFR = isset($_POST['directeurUFR']) ? trim($_POST['directeurUFR']) : '';
$idCP = filter_input(INPUT_POST, 'idCP', FILTER_VALIDATE_INT);

// Validation des champs requis
if ($nomUFR === '' || $directeurUFR === '' || !$idCP) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis']);
    exit;
}

try {
    // Insérer la nouvelle UFR selon le schéma (nomUFR, directeurUFR, idCP)
    $stmt = $pdo->prepare("INSERT INTO ufr (nomUFR, directeurUFR, idCP) VALUES (?, ?, ?)");
    $stmt->execute([$nomUFR, $directeurUFR, $idCP]);

    echo json_encode(['success' => true, 'message' => 'UFR ajoutée avec succès']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement : ' . $e->getMessage()]);
}
?>
