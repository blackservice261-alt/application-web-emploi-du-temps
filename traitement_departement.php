<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$nomDP = isset($_POST['nomDP']) ? trim($_POST['nomDP']) : '';
$ufrDP = isset($_POST['ufrDP']) ? trim($_POST['ufrDP']) : '';
$chefDP = isset($_POST['chefDP']) ? trim($_POST['chefDP']) : '';
$contactDP = isset($_POST['contactDP']) ? trim($_POST['contactDP']) : '';
$emailDP = isset($_POST['emailDP']) ? trim($_POST['emailDP']) : '';

// Validation des champs requis
if (empty($nomDP) || empty($ufrDP) || empty($chefDP) || empty($contactDP) || empty($emailDP)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis']);
    exit;
}

try {
    // Insérer le nouveau département
    $stmt = $pdo->prepare("INSERT INTO departement (nomDP, idUFR, chefDP, telDP, emailDP) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nomDP, $ufrDP, $chefDP, $contactDP, $emailDP]);

    echo json_encode(['success' => true, 'message' => 'Département ajouté avec succès']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement : ' . $e->getMessage()]);
}
?>
