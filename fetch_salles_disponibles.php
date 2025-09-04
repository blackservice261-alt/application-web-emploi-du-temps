<?php
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php'; // ou config.php selon ton projet

$date = $_POST['date'] ?? '';
$heure_debut = $_POST['heure_debut'] ?? '';
$heure_fin = $_POST['heure_fin'] ?? '';
$idSeance = $_POST['idSeance'] ?? '';
$type = $_POST['type'] ?? '';

if (!$date || !$heure_debut || !$heure_fin || !$type) {
    echo json_encode(['salles' => []]);
    exit;
}

$db = $conn ?? null; // Adapter selon ta variable de connexion

if ($type === 'definitive') {
    $query = "
        SELECT sl.idSL, sl.nomSL 
        FROM salle sl
        WHERE NOT EXISTS (
            SELECT 1 FROM seance s
            WHERE s.idSL = sl.idSL
            AND s.dateSeance = ?
            AND s.heureDebutSeance < ?
            AND s.heureFinSeance > ?
            AND s.idSeance != ?
        )
    ";
    $params = [$date, $heure_fin, $heure_debut, $idSeance];
} else {
    $query = "
        SELECT sl.idSL, sl.nomSL 
        FROM salle sl
        WHERE NOT EXISTS (
            SELECT 1 FROM seance_temporaire s
            WHERE s.idSL = sl.idSL
            AND s.dateSeance = ?
            AND s.heureDebutSeance < ?
            AND s.heureFinSeance > ?
            AND s.idTempSeance != ?
        )
    ";
    $params = [$date, $heure_fin, $heure_debut, $idSeance];
}

$stmt = $db->prepare($query);
$stmt->execute($params);
$salles = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode(['salles' => $salles]);
exit; 