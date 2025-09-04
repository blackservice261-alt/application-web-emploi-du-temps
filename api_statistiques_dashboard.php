<?php
header('Content-Type: application/json');
require_once __DIR__ . '/CONNECTIONBD.php';

try {
    // Statistiques des étudiants
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM etudiant');
    $totalEtudiants = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Statistiques des enseignants
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM enseignant');
    $totalEnseignants = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Statistiques des salles
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM salle');
    $totalSalles = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Statistiques des équipements
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM equipement');
    $totalEquipements = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Statistiques des emplois du temps publiés (table emploi_du_temps)
    $stmt = $pdo->query('SELECT COUNT(*) as total FROM emploi_du_temps');
    $totalEmploisDuTemps = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    echo json_encode([
        'success' => true,
        'data' => [
            'etudiants' => $totalEtudiants,
            'enseignants' => $totalEnseignants,
            'salles' => $totalSalles,
            'equipements' => $totalEquipements,
            'emplois_du_temps' => $totalEmploisDuTemps
        ]
    ]);

} catch (PDOException $e) {
    error_log('API STATISTIQUES: ERREUR SQL: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la récupération des statistiques : ' . $e->getMessage()
    ]);
}
?> 