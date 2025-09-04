<?php
require_once __DIR__ . '/CONNECTIONBD.php';
header('Content-Type: application/json');
if (isset($_POST['date'], $_POST['heureDebut'], $_POST['heureFin'])) {
    $date = $_POST['date'];
    $heureDebut = $_POST['heureDebut'];
    $heureFin = $_POST['heureFin'];
    // Cours disponibles
    $queryCours = $pdo->prepare("
        SELECT DISTINCT c.idCR, c.nom_cours 
        FROM disponibilite_es d
        JOIN cours c ON d.idCR = c.idCR
        WHERE d.dateDSPES = ? 
        AND d.heureDebutDSPES <= ? 
        AND d.heureFinDSPES >= ? 
        AND d.statutDSPES = 'disponible'
    ");
    $queryCours->execute([$date, $heureDebut, $heureFin]);
    $cours = $queryCours->fetchAll(PDO::FETCH_ASSOC);
    // Promotions disponibles
    $queryPromo = $pdo->prepare("
        SELECT DISTINCT p.idPM, CONCAT(p.fillierePM, ' - ', p.niveauPM) AS promotion
        FROM disponibilite_es d
        JOIN promotion p ON d.idPM = p.idPM
        WHERE d.dateDSPES = ? 
        AND d.heureDebutDSPES <= ? 
        AND d.heureFinDSPES >= ? 
        AND d.statutDSPES = 'disponible'
    ");
    $queryPromo->execute([$date, $heureDebut, $heureFin]);
    $promos = $queryPromo->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['cours' => $cours, 'promos' => $promos]);
    exit;
}
echo json_encode(['cours' => [], 'promos' => []]); 