<?php
require_once 'CONNECTIONBD.php';
header('Content-Type: application/json');
if (session_status() === PHP_SESSION_NONE) session_start();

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

try {
    if ($role === 'enseignant' && $idES) {
        $stmt = $pdo->prepare("
            SELECT 
                d.idDSPES,
                d.dateDSPES,
                CONCAT(e.prenomES, ' ', e.nomES) AS enseignant,
                p.fillierePM AS filiere,
                c.nomCR AS cours,
                p.niveauPM AS niveau,
                d.JOURDSPES AS jour,
                SUBSTRING(d.heureDebutDSPES, 1, 5) AS heure_debut,
                SUBSTRING(d.heureFinDSPES, 1, 5) AS heure_fin,
                c.typeCR AS type_cours,
                d.statutDSPES AS statut
            FROM disponibilite_es d
            JOIN enseignant e ON d.idES = e.idES
            JOIN cours c ON d.idCR = c.idCR
            JOIN promotion p ON d.idPM = p.idPM
            WHERE d.idES = :idES
            ORDER BY e.nomES, d.JOURDSPES, d.heureDebutDSPES
        ");
        $stmt->execute([':idES' => $idES]);
    } else {
        // Admin/responsable : voir tout
        $stmt = $pdo->prepare("
            SELECT 
                d.idDSPES,
                d.dateDSPES,
                CONCAT(e.prenomES, ' ', e.nomES) AS enseignant,
                p.fillierePM AS filiere,
                c.nomCR AS cours,
                p.niveauPM AS niveau,
                d.JOURDSPES AS jour,
                SUBSTRING(d.heureDebutDSPES, 1, 5) AS heure_debut,
                SUBSTRING(d.heureFinDSPES, 1, 5) AS heure_fin,
                c.typeCR AS type_cours,
                d.statutDSPES AS statut
            FROM disponibilite_es d
            JOIN enseignant e ON d.idES = e.idES
            JOIN cours c ON d.idCR = c.idCR
            JOIN promotion p ON d.idPM = p.idPM
            ORDER BY e.nomES, d.JOURDSPES, d.heureDebutDSPES
        ");
        $stmt->execute();
    }
    $disponibilites = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $formattedData = array_map(function($item) {
        return [
            'idDSPES' => $item['idDSPES'],
            'enseignant' => $item['enseignant'],
            'filiere' => $item['filiere'],
            'cours' => $item['cours'],
            'niveau' => $item['niveau'],
            'jour' => $item['jour'],
            'dateDSPES' => $item['dateDSPES'],
            'heure_debut' => $item['heure_debut'],
            'heure_fin' => $item['heure_fin'],
            'statut' => $item['statut']
        ];
    }, $disponibilites);

    echo json_encode([
        'disponibilites' => $formattedData
    ]);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Erreur de base de données: ' . $e->getMessage()]);
} 