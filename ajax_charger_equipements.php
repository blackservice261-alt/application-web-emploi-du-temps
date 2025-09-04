<?php
require_once __DIR__ . '/CONNECTIONBD.php';
header('Content-Type: application/json');
if (isset($_POST['idSalle'])) {
    $idSalle = $_POST['idSalle'];
    $query = $pdo->prepare("SELECT nom_equipement, etat_equipement FROM equipement WHERE idSL = ?");
    $query->execute([$idSalle]);
    $equipements = $query->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($equipements);
    exit;
}
echo json_encode([]); 