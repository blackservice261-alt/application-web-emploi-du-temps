<?php
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'get_disponibilites':
        $date = $_POST['date'] ?? $_GET['date'] ?? null;
        $heureDebut = $_POST['heureDebut'] ?? $_GET['heureDebut'] ?? null;
        $heureFin = $_POST['heureFin'] ?? $_GET['heureFin'] ?? null;
        $idPM = $_POST['idPM'] ?? $_GET['idPM'] ?? null;
        
        if ($date && $heureDebut && $heureFin && $idPM) {
            try {
                // Récupérer le jour de la semaine
                $jour = date('l', strtotime($date));
                $joursFr = [
                    'Monday' => 'LUNDI',
                    'Tuesday' => 'MARDI', 
                    'Wednesday' => 'MERCREDI',
                    'Thursday' => 'JEUDI',
                    'Friday' => 'VENDREDI',
                    'Saturday' => 'SAMEDI',
                    'Sunday' => 'DIMANCHE'
                ];
                $jourFr = $joursFr[$jour] ?? $jour;
                
                // Enseignants disponibles
                $sql_enseignants = "
                    SELECT DISTINCT e.idES, CONCAT(e.nomES, ' ', e.prenomES) as nomComplet
                    FROM enseignant e
                    JOIN disponibilite_es d ON e.idES = d.idES
                    WHERE d.dateDSPES = ? 
                    AND d.JOURDSPES = ?
                    AND d.heureDebutDSPES <= ?
                    AND d.heureFinDSPES >= ?
                    AND d.idPM = ?
                    AND d.statutDSPES = 'disponible'
                    ORDER BY nomComplet
                ";
                $stmt = $pdo->prepare($sql_enseignants);
                $stmt->execute([$date, $jourFr, $heureDebut, $heureFin, $idPM]);
                $enseignants = $stmt->fetchAll();
                
                // Salles disponibles
                $sql_salles = "
                    SELECT DISTINCT s.idSL, s.nomSL
                    FROM salle s
                    JOIN disponibilite_slt d ON s.idSL = d.idSL
                    WHERE d.dateDSPSLT = ?
                    AND d.jourDSPSLT = ?
                    AND d.heureDebutDSPSLT <= ?
                    AND d.heureFinDSPSLT >= ?
                    AND d.statutDSPSLT = 'disponible'
                    AND NOT EXISTS (
                        SELECT 1 FROM seance se 
                        WHERE se.idSL = s.idSL 
                        AND se.dateSeance = ?
                        AND se.heureDebutSeance < ?
                        AND se.heureFinSeance > ?
                        AND se.statutSeance != 'annulée'
                    )
                    AND NOT EXISTS (
                        SELECT 1 FROM seance_temporaire st 
                        WHERE st.idSL = s.idSL 
                        AND st.dateSeance = ?
                        AND st.heureDebutSeance < ?
                        AND st.heureFinSeance > ?
                        AND st.statutSeance != 'annulée'
                    )
                    ORDER BY s.nomSL
                ";
                $stmt = $pdo->prepare($sql_salles);
                $stmt->execute([$date, $jourFr, $heureDebut, $heureFin, $date, $heureFin, $heureDebut, $date, $heureFin, $heureDebut]);
                $salles = $stmt->fetchAll();
                
                // Cours disponibles pour cette promotion
                $sql_cours = "
                    SELECT DISTINCT c.idCR, c.nomCR
                    FROM cours c
                    JOIN enseignement e ON c.idCR = e.idCR
                    WHERE e.idPM = ?
                    ORDER BY c.nomCR
                ";
                $stmt = $pdo->prepare($sql_cours);
                $stmt->execute([$idPM]);
                $cours = $stmt->fetchAll();
                
                echo json_encode([
                    'success' => true,
                    'enseignants' => $enseignants,
                    'salles' => $salles,
                    'cours' => $cours
                ]);
                
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Paramètres manquants']);
        }
        break;
        
    case 'get_equipements_salle':
        $idSL = $_POST['idSL'] ?? $_GET['idSL'] ?? null;
        
        if ($idSL) {
            try {
                $sql = "SELECT idEQ, nomEQ, etatEQ, typeEQ FROM equipement WHERE idSL = ? ORDER BY nomEQ";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$idSL]);
                $equipements = $stmt->fetchAll();
                
                echo json_encode(['success' => true, 'equipements' => $equipements]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'ID de salle manquant']);
        }
        break;
        
    case 'get_seance_info':
        $id = $_POST['id'] ?? $_GET['id'] ?? null;
        $type = $_POST['type'] ?? $_GET['type'] ?? null;
        
        if ($id && $type) {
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
                
                echo json_encode(['success' => true, 'seance' => $seance]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Paramètres manquants']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Action non reconnue']);
        break;
}
?> 