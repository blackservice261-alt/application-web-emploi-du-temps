<?php
require_once __DIR__ . '/CONNECTIONBD.php';
header('Content-Type: application/json');
$type = $_POST['type'] ?? '';
$id = $_POST['id'] ?? '';
$date = $_POST['date'] ?? '';
$start = $_POST['start'] ?? '';
$end = $_POST['end'] ?? '';
$reason = $_POST['reason'] ?? '';

try {
    if ($type === 'teacher') {
        // Trouver l'idES à partir du nom si besoin
        $idES = null;
        if (is_numeric($id)) {
            $idES = intval($id);
        } else {
            $stmt = $pdo->prepare('SELECT idES FROM enseignant WHERE CONCAT(prenomES, " ", nomES) = ? LIMIT 1');
            $stmt->execute([$id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) $idES = $row['idES'];
        }
        if (!$idES) throw new Exception('Enseignant non trouvé');
        $stmt = $pdo->prepare('INSERT INTO disponibilite_es (idES, dateDSPES, heureDebutDSPES, heureFinDSPES, statutDSPES) VALUES (?, ?, ?, ?, "indisponible")');
        $stmt->execute([$idES, $date, $start, $end]);
    } else if ($type === 'room') {
        // Trouver l'idSL à partir du nom si besoin
        $idSL = null;
        if (is_numeric($id)) {
            $idSL = intval($id);
        } else {
            $stmt = $pdo->prepare('SELECT idSL FROM salle WHERE nomSL = ? LIMIT 1');
            $stmt->execute([$id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) $idSL = $row['idSL'];
        }
        if (!$idSL) throw new Exception('Salle non trouvée');
        $stmt = $pdo->prepare('INSERT INTO disponibilite_slt (idSL, dateDSPSLT, heureDebutDSPSLT, heureFinDSPSLT, statutDSPSLT) VALUES (?, ?, ?, ?, "indisponible")');
        $stmt->execute([$idSL, $date, $start, $end]);
    } else {
        throw new Exception('Type non reconnu');
    }
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} 