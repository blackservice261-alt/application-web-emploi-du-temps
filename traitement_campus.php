<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$codeCP = isset($_POST['codeCP']) ? trim($_POST['codeCP']) : '';
$nomCP = isset($_POST['nomCP']) ? trim($_POST['nomCP']) : '';
$adressephyCP = isset($_POST['adressephyCP']) ? trim($_POST['adressephyCP']) : '';
$adressemapCP = isset($_POST['adressemapCP']) ? trim($_POST['adressemapCP']) : '';

// Validation des champs requis
if (empty($codeCP) || empty($nomCP) || empty($adressephyCP)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis']);
    exit;
}

try {
    // Vérifier si le code campus existe déjà
    $stmt = $pdo->prepare("SELECT idCP FROM campus WHERE codeCP = ?");
    $stmt->execute([$codeCP]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'Ce code campus existe déjà']);
        exit;
    }

    // Insérer le nouveau campus
    $stmt = $pdo->prepare("INSERT INTO campus (codeCP, nomCP, adressephyCP, adressemapCP) VALUES (?, ?, ?, ?)");
    $stmt->execute([$codeCP, $nomCP, $adressephyCP, $adressemapCP]);

    echo json_encode(['success' => true, 'message' => 'Campus ajouté avec succès']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement : ' . $e->getMessage()]);
}
?>
