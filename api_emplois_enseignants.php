<?php
header('Content-Type: application/json');
require_once __DIR__ . '/CONNECTIONBD.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$dateDebut = $_GET['date_debut'] ?? $_POST['date_debut'] ?? null;
$dateFin = $_GET['date_fin'] ?? $_POST['date_fin'] ?? null;

// Récupérer l'idES et le rôle de l'utilisateur connecté
$idES = null;
$role = null;
if (isset($_SESSION['user_email'])) {
    $stmt = $pdo->prepare("SELECT idES, role FROM utilisateur WHERE email = ? LIMIT 1");
    $stmt->execute([$_SESSION['user_email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $idES = $user['idES'] ?? null;
        $role = $user['role'] ?? null;
    }
}

if (!$dateDebut) $dateDebut = '1000-01-01';
if (!$dateFin) $dateFin = '9999-12-31';

if (isset($_GET['action']) && $_GET['action'] === 'enseignants') {
    $enseignants = $pdo->query('SELECT idES, nomES, prenomES FROM enseignant ORDER BY nomES, prenomES')->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($enseignants);
    exit;
}

try {
    if ($role === 'enseignant' && $idES) {
        // Utiliser la nouvelle procédure get_emploi_enseignant pour l'enseignant connecté
        $stmt = $pdo->prepare('CALL get_emploi_enseignant(:idES, :dateDebut, :dateFin)');
        $stmt->bindParam(':idES', $idES, PDO::PARAM_INT);
        $stmt->bindParam(':dateDebut', $dateDebut);
        $stmt->bindParam(':dateFin', $dateFin);
        $stmt->execute();
        $seances = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor(); // Libérer le curseur
    } else {
        // Pour admin/responsable : récupérer tous les enseignants et appeler la procédure pour chacun
        $enseignants = $pdo->query('SELECT idES FROM enseignant')->fetchAll(PDO::FETCH_COLUMN);
        $seances = [];
        foreach ($enseignants as $idEns) {
            $stmt = $pdo->prepare('CALL get_emploi_enseignant(:idES, :dateDebut, :dateFin)');
            $stmt->bindParam(':idES', $idEns, PDO::PARAM_INT);
            $stmt->bindParam(':dateDebut', $dateDebut);
            $stmt->bindParam(':dateFin', $dateFin);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $stmt->closeCursor(); // Libérer le curseur
            if ($result) {
                // Ajouter le nom/prénom de l'enseignant à chaque séance pour l'affichage
                $info = $pdo->prepare('SELECT nomES, prenomES FROM enseignant WHERE idES = ?');
                $info->execute([$idEns]);
                $ens = $info->fetch(PDO::FETCH_ASSOC);
                foreach ($result as &$row) {
                    $row['enseignant_nom'] = $ens['nomES'] ?? '';
                    $row['enseignant_prenom'] = $ens['prenomES'] ?? '';
                }
                $seances = array_merge($seances, $result);
            }
        }
    }
    if (!$seances || count($seances) === 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Aucune séance trouvée pour cette période.'
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'data' => $seances
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la récupération des emplois du temps enseignants : ' . $e->getMessage()
    ]);
} 