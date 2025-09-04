<?php
require_once 'CONNECTIONBD.php';
header('Content-Type: application/json');
$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'enseignants':
        // Récupérer les enseignants disponibles à la date, promo et créneau (depuis disponibilite_es)
        $date = $_GET['date'] ?? $_POST['date'] ?? '';
        $heure_debut = $_GET['heure_debut'] ?? $_POST['heure_debut'] ?? '';
        $heure_fin = $_GET['heure_fin'] ?? $_POST['heure_fin'] ?? '';
        $idPM = $_GET['idPM'] ?? $_POST['idPM'] ?? '';
        $result = [];
        if ($date && $heure_debut && $heure_fin && $idPM) {
            // Trouver le jour de la semaine en français (ex: LUNDI)
            $joursFr = [
                'Monday' => 'LUNDI', 'Tuesday' => 'MARDI', 'Wednesday' => 'MERCREDI',
                'Thursday' => 'JEUDI', 'Friday' => 'VENDREDI', 'Saturday' => 'SAMEDI', 'Sunday' => 'DIMANCHE'
            ];
            $jour = $joursFr[date('l', strtotime($date))] ?? date('l', strtotime($date));
            $sql = "SELECT DISTINCT e.idES, CONCAT(e.nomES, ' ', e.prenomES) AS nom
                    FROM enseignant e
                    JOIN disponibilite_es d ON d.idES = e.idES
                    WHERE d.dateDSPES = ?
                      AND d.JOURDSPES = ?
                      AND d.heureDebutDSPES <= ?
                      AND d.heureFinDSPES >= ?
                      AND d.idPM = ?
                      AND d.statutDSPES = 'disponible'
                    ORDER BY nom";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$date, $jour, $heure_debut, $heure_fin, $idPM]);
            $result = $stmt->fetchAll();
        }
        echo json_encode($result);
        break;
    case 'cours':
        // Récupérer les cours disponibles pour un enseignant, promo, date et créneau (depuis disponibilite_es)
        $idES = $_GET['idES'] ?? $_POST['idES'] ?? '';
        $idPM = $_GET['idPM'] ?? $_POST['idPM'] ?? '';
        $date = $_GET['date'] ?? $_POST['date'] ?? '';
        $heure_debut = $_GET['heure_debut'] ?? $_POST['heure_debut'] ?? '';
        $heure_fin = $_GET['heure_fin'] ?? $_POST['heure_fin'] ?? '';
        $result = [];
        if ($idES && $idPM && $date && $heure_debut && $heure_fin) {
            $joursFr = [
                'Monday' => 'LUNDI', 'Tuesday' => 'MARDI', 'Wednesday' => 'MERCREDI',
                'Thursday' => 'JEUDI', 'Friday' => 'VENDREDI', 'Saturday' => 'SAMEDI', 'Sunday' => 'DIMANCHE'
            ];
            $jour = $joursFr[date('l', strtotime($date))] ?? date('l', strtotime($date));
            $sql = "SELECT DISTINCT c.idCR, c.nomCR as nom
                    FROM cours c
                    JOIN disponibilite_es d ON d.idCR = c.idCR
                    WHERE d.idES = ?
                      AND d.idPM = ?
                      AND d.dateDSPES = ?
                      AND d.JOURDSPES = ?
                      AND d.heureDebutDSPES <= ?
                      AND d.heureFinDSPES >= ?
                      AND d.statutDSPES = 'disponible'";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idES, $idPM, $date, $jour, $heure_debut, $heure_fin]);
            $result = $stmt->fetchAll();
        }
        echo json_encode($result);
        break;
    case 'salles':
        // Récupérer les salles disponibles à la date et créneau (depuis disponibilite_slt)
        $date = $_GET['date'] ?? $_POST['date'] ?? '';
        $heure_debut = $_GET['heure_debut'] ?? $_POST['heure_debut'] ?? '';
        $heure_fin = $_GET['heure_fin'] ?? $_POST['heure_fin'] ?? '';
        $result = [];
        if ($date && $heure_debut && $heure_fin) {
            $joursFr = [
                'Monday' => 'LUNDI', 'Tuesday' => 'MARDI', 'Wednesday' => 'MERCREDI',
                'Thursday' => 'JEUDI', 'Friday' => 'VENDREDI', 'Saturday' => 'SAMEDI', 'Sunday' => 'DIMANCHE'
            ];
            $jour = $joursFr[date('l', strtotime($date))] ?? date('l', strtotime($date));
            $sql = "SELECT DISTINCT s.idSL, s.nomSL as nom
                    FROM salle s
                    JOIN disponibilite_slt d ON d.idSL = s.idSL
                    WHERE d.dateDSPSLT = ?
                      AND d.jourDSPSLT = ?
                      AND d.heureDebutDSPSLT <= ?
                      AND d.heureFinDSPSLT >= ?
                      AND d.statutDSPSLT = 'disponible'";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$date, $jour, $heure_debut, $heure_fin]);
            $result = $stmt->fetchAll();
        }
        echo json_encode($result);
        break;
    case 'equipements':
        // Récupérer tous les équipements d'une salle
        $idSL = $_GET['idSL'] ?? $_POST['idSL'] ?? '';
        $result = [];
        if ($idSL) {
            $sql = "SELECT e.idEQ, e.nomEQ FROM equipement e WHERE e.idSL = ? ORDER BY e.nomEQ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idSL]);
            $result = $stmt->fetchAll();
        }
        echo json_encode($result);
        break;
    default:
        echo json_encode([]);
        break;
} 