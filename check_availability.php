<?php
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $teacherId = $data['teacherId'];
    $roomId = $data['roomId'];
    $days = $data['days'];

    $conflicts = [];

    foreach ($days as $day) {
        // Vérifier disponibilité enseignant
        $stmt = $pdo->prepare("
            SELECT s.*, e.nomES, e.prenomES 
            FROM seance s
            JOIN enseignant e ON s.idES = e.idES
            WHERE s.idES = :teacherId 
            AND s.dateSeance = :date
            AND (
                (s.heureDebutSeance < :endTime AND s.heureFinSeance > :startTime)
            )
        ");
        $stmt->execute([
            ':teacherId' => $teacherId,
            ':date' => $day['date'],
            ':startTime' => $day['startTime'],
            ':endTime' => $day['endTime']
        ]);
        
        if ($teacherConflict = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $conflicts[] = [
                'type' => 'Enseignant',
                'name' => $teacherConflict['nomES'] . ' ' . $teacherConflict['prenomES'],
                'day' => $day['day'],
                'startTime' => $day['startTime'],
                'endTime' => $day['endTime']
            ];
        }

        // Vérifier disponibilité salle
        $stmt = $pdo->prepare("
            SELECT s.*, sl.nomSL 
            FROM seance s
            JOIN salle sl ON s.idSL = sl.idSL
            WHERE s.idSL = :roomId 
            AND s.dateSeance = :date
            AND (
                (s.heureDebutSeance < :endTime AND s.heureFinSeance > :startTime)
            )
        ");
        $stmt->execute([
            ':roomId' => $roomId,
            ':date' => $day['date'],
            ':startTime' => $day['startTime'],
            ':endTime' => $day['endTime']
        ]);
        
        if ($roomConflict = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $conflicts[] = [
                'type' => 'Salle',
                'name' => $roomConflict['nomSL'],
                'day' => $day['day'],
                'startTime' => $day['startTime'],
                'endTime' => $day['endTime']
            ];
        }
    }

    if (count($conflicts) > 0) {
        echo json_encode(['conflicts' => $conflicts]);
    } else {
        echo json_encode(['success' => true]);
    }
} catch (PDOException $e) {
    echo json_encode(['error' => 'Erreur de base de données: ' . $e->getMessage()]);
}
?> 