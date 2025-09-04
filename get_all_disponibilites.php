<?php
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query('SELECT d.idDSPSLT, d.jourDSPSLT, d.dateDSPSLT, d.heureDebutDSPSLT, d.heureFinDSPSLT, d.statutDSPSLT, d.idSL, s.nomSL, c.nomCP as nomCampus, CONCAT(p.fillierePM, " ", p.niveauPM, " ", p.groupePM) as filiere
FROM disponibilite_slt d
LEFT JOIN salle s ON d.idSL = s.idSL
LEFT JOIN campus c ON s.idCP = c.idCP
LEFT JOIN seance se ON d.idSeance = se.idSeance
LEFT JOIN promotion p ON se.idPM = p.idPM');
    $disponibilites = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // Remplacer les NULL par ''
    foreach ($disponibilites as &$d) {
        foreach ($d as $k => $v) {
            if (is_null($v)) $d[$k] = '';
        }
    }
    echo json_encode(['disponibilites' => $disponibilites]);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?> 