<?php
require_once 'CONNECTIONBD.php';

function getDatesBetween($start, $end) {
    $dates = [];
    $current = strtotime($start);
    $end = strtotime($end);
    while ($current <= $end) {
        $dates[] = date('Y-m-d', $current);
        $current = strtotime('+1 day', $current);
    }
    return $dates;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $courseName = $_POST['courseName'] ?? '';
        $teacherName = $_POST['teacherName'] ?? '';
        $startDate = $_POST['startDate'] ?? '';
        $endDate = $_POST['endDate'] ?? '';
        $days = $_POST['days'] ?? [];
        $startHours = $_POST['startHour'] ?? [];
        $endHours = $_POST['endHour'] ?? [];

        // 1. Récupérer les IDs nécessaires (cours, enseignant)
        $idCR = null;
        $stmt = $pdo->prepare("SELECT idCR FROM cours WHERE nomCR=?");
        $stmt->execute([$courseName]);
        $row = $stmt->fetch();
        if ($row) { $idCR = $row['idCR']; }
        else {
            $pdo->prepare("INSERT INTO cours (nomCR) VALUES (?)")->execute([$courseName]);
            $idCR = $pdo->lastInsertId();
        }

        $idES = null;
        $stmt = $pdo->prepare("SELECT idES FROM enseignant WHERE nomES=?");
        $stmt->execute([$teacherName]);
        $row = $stmt->fetch();
        if ($row) { $idES = $row['idES']; }
        else {
            $pdo->prepare("INSERT INTO enseignant (nomES) VALUES (?)")->execute([$teacherName]);
            $idES = $pdo->lastInsertId();
        }

        // 2. Générer toutes les dates de la plage
        $dates = getDatesBetween($startDate, $endDate);
        $inserted = 0;
        foreach ($dates as $date) {
            $jour = ucfirst(strtolower(date('l', strtotime($date))));
            foreach ($days as $day) {
                // Vérifier si le jour correspond
                if (strtolower($day) == strtolower($jour)) {
                    $heureDebut = $startHours[$day] ?? null;
                    $heureFin = $endHours[$day] ?? null;
                    if (!$heureDebut || !$heureFin) continue;
                    // Vérifier conflits (enseignant)
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM seance WHERE dateSeance=? AND ((heureDebutSeance < ? AND heureFinSeance > ?) OR (heureDebutSeance < ? AND heureFinSeance > ?)) AND idES=?");
                    $stmt->execute([$date, $heureFin, $heureDebut, $heureFin, $heureDebut, $idES]);
                    if ($stmt->fetchColumn() > 0) continue; // Conflit, on saute
                    // Insertion séance
                    $stmt = $pdo->prepare("INSERT INTO seance (idCR, idES, dateSeance, heureDebutSeance, heureFinSeance) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$idCR, $idES, $date, $heureDebut, $heureFin]);
                    $idSeance = $pdo->lastInsertId();
                    $inserted++;
                }
            }
        }
        if ($inserted > 0) {
            header('Location: emploi_de_temps.php?success=1');
        } else {
            header('Location: emploi_de_temps.php?error=conflit');
        }
    } catch (Exception $e) {
        header('Location: emploi_de_temps.php?error=' . urlencode($e->getMessage()));
    }
} 