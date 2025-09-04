<?php
header('Content-Type: application/json');
require_once __DIR__ . '/CONNECTIONBD.php';

try {
    // Récupérer tous les emplois du temps étudiants (séances définitives)
    $stmt = $pdo->prepare('CALL visualiser_toutes_seances_definitives("1000-01-01", "9999-12-31")');
    $stmt->execute();
    $seancesEtudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer tous les emplois du temps enseignants
    $stmt = $pdo->prepare('CALL visualiser_emplois_enseignants_par_periode("1000-01-01", "9999-12-31")');
    $stmt->execute();
    $seancesEnseignants = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => [
            'etudiants' => $seancesEtudiants,
            'enseignants' => $seancesEnseignants
        ]
    ]);

} catch (PDOException $e) {
    error_log('API EMPLOIS TOUS: ERREUR SQL: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la récupération des emplois du temps : ' . $e->getMessage()
    ]);
}
?> 