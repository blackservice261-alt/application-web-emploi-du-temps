<?php
header('Content-Type: application/json');
require_once __DIR__ . '/CONNECTIONBD.php';

try {
    // On suppose que la table des disponibilités est 'disponibilite_es' et la table des enseignants 'enseignant'
    $sql = "SELECT e.nomES, e.prenomES, COUNT(d.idDSPES) as total
            FROM disponibilite_es d
            JOIN enseignant e ON d.idES = e.idES
            GROUP BY d.idES, e.nomES, e.prenomES
            ORDER BY total DESC, e.nomES ASC";
    $stmt = $pdo->query($sql);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode([
        'success' => true,
        'data' => $result
    ]);
} catch (PDOException $e) {
    error_log('API STATS DISPONIBILITES ENSEIGNANTS: ERREUR SQL: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la récupération des stats : ' . $e->getMessage()
    ]);
} 