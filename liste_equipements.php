<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'CONNECTIONBD.php';

try {
    // Récupération des paramètres de filtrage
    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $type = isset($_POST['type']) ? trim($_POST['type']) : '';
    
    // Construction de la requête SQL avec filtres
    $sql = "SELECT e.*, s.nomSL 
            FROM equipement e 
            LEFT JOIN salle s ON e.idSL = s.idSL 
            WHERE 1=1";
    $params = [];
    
    if (!empty($nom)) {
        $sql .= " AND e.nomEQ LIKE :nom";
        $params[':nom'] = '%' . $nom . '%';
    }
    
    if (!empty($type)) {
        $sql .= " AND e.typeEQ LIKE :type";
        $params[':type'] = '%' . $type . '%';
    }
    
    $sql .= " ORDER BY e.idEQ DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $equipements = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Formatage des données pour DataTables
    $data = [];
    foreach ($equipements as $equipement) {
        $data[] = [
            'idEQ' => $equipement['idEQ'],
            'nomEQ' => $equipement['nomEQ'],
            'typeEQ' => $equipement['typeEQ'],
            'etatEQ' => $equipement['etatEQ'],
            'nomSL' => $equipement['nomSL'],
            'dateAQEQ' => $equipement['dateAQEQ']
        ];
    }
    
    echo json_encode([
        'data' => $data
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Erreur lors de la récupération des équipements: ' . $e->getMessage()
    ]);
}
?> 