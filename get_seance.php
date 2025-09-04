<?php
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

$id = $_GET['id'] ?? $_POST['id'] ?? null;
$type = $_GET['type'] ?? $_POST['type'] ?? null;

if (!$id || !$type) {
    echo json_encode(['success' => false, 'message' => 'Paramètres manquants']);
    exit;
}

try {
    if ($type === 'temporaire') {
        $sql = "
            SELECT st.*, c.nomCR, CONCAT(es.nomES, ' ', es.prenomES) as nomEnseignant, sl.nomSL
            FROM seance_temporaire st
            LEFT JOIN cours c ON st.idCR = c.idCR
            LEFT JOIN enseignant es ON st.idES = es.idES
            LEFT JOIN salle sl ON st.idSL = sl.idSL
            WHERE st.idTempSeance = ?
        ";
    } else {
        $sql = "
            SELECT s.*, c.nomCR, CONCAT(es.nomES, ' ', es.prenomES) as nomEnseignant, sl.nomSL
            FROM seance s
            LEFT JOIN cours c ON s.idCR = c.idCR
            LEFT JOIN enseignant es ON s.idES = es.idES
            LEFT JOIN salle sl ON s.idSL = sl.idSL
            WHERE s.idSeance = ?
        ";
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $seance = $stmt->fetch();
    
    if ($seance) {
        echo json_encode(['success' => true, 'seance' => $seance]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Séance non trouvée']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
}
?> 