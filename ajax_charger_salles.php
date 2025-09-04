<?php
require_once __DIR__ . '/CONNECTIONBD.php';
header('Content-Type: application/json');
if (isset($_POST['date'], $_POST['heureDebut'], $_POST['heureFin'])) {
    $date = $_POST['date'];
    $heureDebut = $_POST['heureDebut'];
    $heureFin = $_POST['heureFin'];
    $query = $pdo->prepare("
        SELECT s.idSL, s.nom_salle 
        FROM disponibilite_slt d
        JOIN salle s ON d.idSL = s.idSL
        WHERE d.dateDSPSLT = ?
        AND d.heureDebutDSPSLT <= ?
        AND d.heureFinDSPSLT >= ?
        AND d.statutDSPSLT = 'disponible'
    ");
    $query->execute([$date, $heureDebut, $heureFin]);
    $salles = $query->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($salles);
    exit;
}
echo json_encode([]); 