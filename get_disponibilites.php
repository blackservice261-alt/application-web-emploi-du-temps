                                                                                                                                                                                                                                                                                                                                                                                          <?php
require_once __DIR__ . '/CONNECTIONBD.php'; // Connexion PDO $pdo
if (!isset($pdo) || !$pdo) {
    file_put_contents(__DIR__ . '/debug_pdo.txt', "PDO non défini ou connexion échouée");
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Connexion à la base de données impossible']);
    exit;
}

function getJourFromDate($date) {
    $jours = ['Sunday'=>'DIMANCHE','Monday'=>'LUNDI','Tuesday'=>'MARDI','Wednesday'=>'MERCREDI','Thursday'=>'JEUDI','Friday'=>'VENDREDI','Saturday'=>'SAMEDI'];
    $d = new DateTime($date);
    return $jours[$d->format('l')] ?? '';
}

header('Content-Type: application/json; charset=utf-8');
$type = $_GET['type'] ?? $_POST['type'] ?? '';

if ($type === 'promotion') {
    $dateDebut = $_GET['dateDebut'] ?? null;
    $dateFin = $_GET['dateFin'] ?? null;
    $promos = [];
    if (isset($_GET['date']) && isset($_GET['plage'])) {
        $date = $_GET['date'] ?? null;
        $plage = $_GET['plage'] ?? null;
        if ($date && $plage) {
            list($heureDebut, $heureFin) = explode('-', $plage);
            $heureDebut = trim($heureDebut);
            $heureFin = trim($heureFin);
            $sql = "
                SELECT DISTINCT p.idPM, CONCAT(p.fillierePM, ' ', p.niveauPM, ' ', p.groupePM) AS nom
                FROM promotion p
                JOIN disponibilite_es d ON d.idPM = p.idPM
                WHERE d.dateDSPES = ?
                  AND d.heureDebutDSPES <= ?
                  AND d.heureFinDSPES >= ?
                  AND d.statutDSPES = 'disponible'
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$date, $heureDebut, $heureFin]);
            $promos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $promos = $pdo->query("SELECT idPM, CONCAT(fillierePM, ' ', niveauPM, ' ', groupePM) AS nom FROM promotion")->fetchAll(PDO::FETCH_ASSOC);
        }
    } else if ($dateDebut && $dateFin) {
        $sql = "SELECT idPM, CONCAT(fillierePM, ' ', niveauPM, ' ', groupePM) AS nom FROM promotion";
        $stmt = $pdo->query($sql);
        $promos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $promos = $pdo->query("SELECT idPM, CONCAT(fillierePM, ' ', niveauPM, ' ', groupePM) AS nom FROM promotion")->fetchAll(PDO::FETCH_ASSOC);
    }
    file_put_contents('debug_promos.txt', print_r($promos, true));
    echo json_encode($promos);
    exit;
}

switch ($type) {
    case 'enseignant':
        $date = $_GET['date'] ?? $_POST['date'] ?? null;
        $plage = $_GET['plage'] ?? $_POST['plage'] ?? null;
        $promotion = $_GET['promotion'] ?? $_POST['promotion'] ?? null;
        $result = [];
        if ($date && $plage && $promotion) {
            $jour = getJourFromDate($date);
            list($heureDebut, $heureFin) = explode('-', $plage);
            $sql = "
                SELECT DISTINCT e.idES, CONCAT(e.nomES, ' ', e.prenomES) AS nomComplet
                FROM enseignant e
                JOIN disponibilite_es d ON d.idES = e.idES
                WHERE d.dateDSPES = ?
                AND d.JOURDSPES = ?
                AND d.heureDebutDSPES <= ?
                AND d.heureFinDSPES >= ?
                AND d.idPM = ?
                AND d.statutDSPES = 'disponible'
                ORDER BY nomComplet
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$date, $jour, $heureDebut, $heureFin, $promotion]);
            while ($row = $stmt->fetch()) {
                $result[] = [ 'idES' => $row['idES'], 'nomComplet' => $row['nomComplet'] ];
            }
        } else {
            $sql = "SELECT idES, CONCAT(nomES, ' ', prenomES) AS nomComplet FROM enseignant ORDER BY nomComplet";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch()) {
                $result[] = [ 'idES' => $row['idES'], 'nomComplet' => $row['nomComplet'] ];
            }
        }
        echo json_encode($result);
        break;
    case 'cours_par_enseignant':
        $enseignant = $_GET['enseignant'] ?? $_POST['enseignant'] ?? null;
        $promotion = $_GET['promotion'] ?? $_POST['promotion'] ?? null;
        $date = $_GET['date'] ?? $_POST['date'] ?? null;
        $plage = $_GET['plage'] ?? $_POST['plage'] ?? null;
        $result = [];
        if ($enseignant && $promotion && $date && $plage) {
            list($heureDebut, $heureFin) = explode('-', $plage);
            $sql = "
                SELECT DISTINCT c.idCR, c.nomCR
                FROM cours c
                JOIN disponibilite_es d ON d.idCR = c.idCR
                WHERE d.idES = ?
                  AND d.idPM = ?
                  AND d.dateDSPES = ?
                  AND d.heureDebutDSPES <= ?
                  AND d.heureFinDSPES >= ?
                  AND d.statutDSPES = 'disponible'
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$enseignant, $promotion, $date, $heureDebut, $heureFin]);
            while ($row = $stmt->fetch()) {
                $result[] = [ 'idCR' => $row['idCR'], 'nomCR' => $row['nomCR'] ];
            }
        }
        echo json_encode($result);
        break;
    case 'salle':
        $date = $_GET['date'] ?? $_POST['date'] ?? null;
        $plage = $_GET['plage'] ?? $_POST['plage'] ?? null;
        $result = [];
        if ($date && $plage) {
            $jour = getJourFromDate($date);
            list($heureDebut, $heureFin) = explode('-', $plage);
            $sql = "
                SELECT DISTINCT s.idSL, s.nomSL
                FROM salle s
                JOIN disponibilite_slt d ON d.idSL = s.idSL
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
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$date, $jour, $heureDebut, $heureFin, $date, $heureFin, $heureDebut, $date, $heureFin, $heureDebut]);
            while ($row = $stmt->fetch()) {
                $result[] = [ 'idSL' => $row['idSL'], 'nomSL' => $row['nomSL'] ];
            }
        } else {
            $sql = "SELECT idSL, nomSL FROM salle ORDER BY nomSL";
            $stmt = $pdo->query($sql);
            while ($row = $stmt->fetch()) {
                $result[] = [ 'idSL' => $row['idSL'], 'nomSL' => $row['nomSL'] ];
            }
        }
        echo json_encode($result);
        break;
    case 'equipement':
        $idSL = $_GET['idSL'] ?? $_POST['idSL'] ?? null;
        $result = [];
        if ($idSL) {
            $sql = "SELECT idEQ, nomEQ, etatEQ, typeEQ FROM equipement WHERE idSL = ? ORDER BY nomEQ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idSL]);
            while ($row = $stmt->fetch()) {
                $result[] = [
                    'idEQ' => $row['idEQ'],
                    'nomEQ' => $row['nomEQ'],
                    'etatEQ' => $row['etatEQ'],
                    'typeEQ' => $row['typeEQ']
                ];
            }
        }
        echo json_encode($result);
        break;
    case 'disponibilite_salle':
        $id_salle = isset($_GET['id_salle']) ? intval($_GET['id_salle']) : 0;
        file_put_contents(__DIR__ . '/debug_ajout.txt', "\n---\n".date('Y-m-d H:i:s')."\nget_disponibilites.php appelé avec id_salle=".$id_salle."\n", FILE_APPEND);
        if (!$id_salle) {
            echo json_encode(['error' => 'ID salle manquant ou invalide']);
            exit;
        }
        try {
            $stmt = $pdo->prepare('SELECT d.idDSPSLT, d.jourDSPSLT, d.dateDSPSLT, d.heureDebutDSPSLT, d.heureFinDSPSLT, d.statutDSPSLT, d.idSL, d.idSeance, 
    CONCAT(p.fillierePM, " ", p.niveauPM, " ", p.groupePM) as filiere,
    s.nomSL, c.nomCP as nomCampus
FROM disponibilite_slt d
LEFT JOIN seance se ON d.idSeance = se.idSeance
LEFT JOIN promotion p ON se.idPM = p.idPM
LEFT JOIN salle s ON d.idSL = s.idSL
LEFT JOIN campus c ON s.idCP = c.idCP
WHERE d.idSL = ?');
            $stmt->execute([$id_salle]);
            $disponibilites = $stmt->fetchAll(PDO::FETCH_ASSOC);
            file_put_contents(__DIR__ . '/debug_ajout.txt', "Résultat SQL (".count($disponibilites)." lignes):\n".print_r($disponibilites, true), FILE_APPEND);
            // Remplacer les NULL par ''
            foreach ($disponibilites as &$d) {
                foreach ($d as $k => $v) {
                    if (is_null($v)) $d[$k] = '';
                }
            }
            // Récupérer le nom de la salle et du campus (première ligne si dispo)
            $nomSalle = '';
            $nomCampus = '';
            if (count($disponibilites) > 0) {
                $nomSalle = $disponibilites[0]['nomSL'] ?? '';
                $nomCampus = $disponibilites[0]['nomCampus'] ?? '';
            } else {
                // Si aucune dispo, récupérer quand même le nom de la salle et campus
                $stmt2 = $pdo->prepare('SELECT s.nomSL, c.nomCP as nomCampus FROM salle s LEFT JOIN campus c ON s.idCP = c.idCP WHERE s.idSL = ?');
                $stmt2->execute([$id_salle]);
                $row = $stmt2->fetch(PDO::FETCH_ASSOC);
                if ($row) {
                    $nomSalle = $row['nomSL'] ?? '';
                    $nomCampus = $row['nomCampus'] ?? '';
                }
            }
            echo json_encode([
                'disponibilites' => $disponibilites,
                'salle' => [
                    'nomSL' => $nomSalle,
                    'nomCampus' => $nomCampus
                ]
            ]);
            exit;
        } catch (Exception $e) {
            file_put_contents(__DIR__ . '/debug_ajout.txt', "Exception: ".$e->getMessage()."\n", FILE_APPEND);
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
    default:
        // Retourner toutes les promotions par défaut
        $result = [];
        $sql = "SELECT idPM, CONCAT(fillierePM, ' ', niveauPM, ' ', groupePM) AS nom FROM promotion ORDER BY nom";
        $stmt = $pdo->query($sql);
        while ($row = $stmt->fetch()) {
            $result[] = [ 'idPM' => $row['idPM'], 'nom' => $row['nom'] ];
        }
        echo json_encode($result);
        break;
}
file_put_contents('debug_ajout.txt', "\n---\n".date('Y-m-d H:i:s')."\nType: ".$type."\nParams: ".print_r($_GET + $_POST, true)."\nRéponse: ".print_r(isset($promos)?$promos:(isset($result)?$result:[]), true), FILE_APPEND);
?> 