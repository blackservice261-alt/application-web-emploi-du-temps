<?php
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $courseName = $data['courseName'];
    $teacherId = $data['teacherId'];
    $roomId = $data['roomId'];
    $startDate = $data['startDate'];
    $endDate = $data['endDate'];
    $selectedDays = $data['selectedDays'];
    $selectedEquipment = $data['selectedEquipment'];

    // D'abord, vérifier si le cours existe déjà
    $stmt = $pdo->prepare("SELECT idCR FROM cours WHERE nomCR = :courseName");
    $stmt->execute([':courseName' => $courseName]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        // Si le cours n'existe pas, le créer
        $stmt = $pdo->prepare("INSERT INTO cours (nomCR, volumehrCR, creditsCR, typeCR) VALUES (:courseName, 0, 0, 'Cours')");
        $stmt->execute([':courseName' => $courseName]);
        $courseId = $pdo->lastInsertId();
    } else {
        $courseId = $course['idCR'];
    }

    // Enregistrer chaque séance
    foreach ($selectedDays as $day) {
        $stmt = $pdo->prepare("
            INSERT INTO seance (dateSeance, heureDebutSeance, heureFinSeance, statutSeance, idEPLTPS, idES, idPM, idCR, idSL)
            VALUES (:date, :startTime, :endTime, 'planifié', 0, :teacherId, 0, :courseId, :roomId)
        ");
        $stmt->execute([
            ':date' => $day['date'],
            ':startTime' => $day['startTime'],
            ':endTime' => $day['endTime'],
            ':teacherId' => $teacherId,
            ':courseId' => $courseId,
            ':roomId' => $roomId
        ]);

        $seanceId = $pdo->lastInsertId();

        // Enregistrer les équipements si nécessaire
        if (!empty($selectedEquipment)) {
            foreach ($selectedEquipment as $equipment) {
                // Ici, vous devriez avoir une logique pour mapper l'équipement à son ID
                // Ceci est un exemple simplifié
                $stmt = $pdo->prepare("
                    INSERT INTO seance_equipement (idSeance, idEQ, quantite)
                    VALUES (:seanceId, :equipmentId, 1)
                ");
                $stmt->execute([
                    ':seanceId' => $seanceId,
                    ':equipmentId' => 1 // À remplacer par l'ID réel de l'équipement
                ]);
            }
        }
    }

    echo json_encode(['success' => true, 'message' => 'Cours enregistré avec succès']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $e->getMessage()]);
}
?> 