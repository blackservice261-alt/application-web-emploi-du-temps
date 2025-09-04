<?php
require_once __DIR__ . '/CONNECTIONBD.php';

if (!isset($_POST['promotion'], $_POST['date_debut'], $_POST['date_fin'])) {
    http_response_code(400);
    echo 'Paramètres manquants.';
    exit;
}

$idPM = $_POST['promotion'];
$dateDebut = $_POST['date_debut'];
$dateFin = $_POST['date_fin'];

try {
    $stmt = $pdo->prepare('CALL generer_emplois_du_temps(:idPM, :dateDebut, :dateFin)');
    $stmt->bindParam(':idPM', $idPM, PDO::PARAM_INT);
    $stmt->bindParam(':dateDebut', $dateDebut);
    $stmt->bindParam(':dateFin', $dateFin);
    $stmt->execute();
    echo 'Génération réussie !';
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Erreur : ' . $e->getMessage();
} 