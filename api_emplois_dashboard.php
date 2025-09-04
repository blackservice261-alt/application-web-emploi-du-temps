<?php
header('Content-Type: application/json');
require_once __DIR__ . '/CONNECTIONBD.php';

try {
    // Calculer les dates de la semaine actuelle (lundi au dimanche)
    $aujourdhui = new DateTime();
    $jourSemaine = $aujourdhui->format('N'); // 1 (lundi) à 7 (dimanche)
    $debutSemaineActuelle = clone $aujourdhui;
    $debutSemaineActuelle->modify('-' . ($jourSemaine - 1) . ' days');
    $finSemaineActuelle = clone $debutSemaineActuelle;
    $finSemaineActuelle->modify('+6 days');

    // Calculer les dates de la semaine prochaine
    $debutSemaineProchaine = clone $debutSemaineActuelle;
    $debutSemaineProchaine->modify('+7 days');
    $finSemaineProchaine = clone $debutSemaineProchaine;
    $finSemaineProchaine->modify('+6 days');

    // Récupérer les emplois du temps étudiants pour la semaine actuelle
    $stmt = $pdo->prepare('CALL visualiser_toutes_seances_definitives(:dateDebut, :dateFin)');
    $stmt->bindParam(':dateDebut', $debutSemaineActuelle->format('Y-m-d'));
    $stmt->bindParam(':dateFin', $finSemaineActuelle->format('Y-m-d'));
    $stmt->execute();
    $seancesEtudiantsSemaineActuelle = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les emplois du temps étudiants pour la semaine prochaine
    $stmt->bindParam(':dateDebut', $debutSemaineProchaine->format('Y-m-d'));
    $stmt->bindParam(':dateFin', $finSemaineProchaine->format('Y-m-d'));
    $stmt->execute();
    $seancesEtudiantsSemaineProchaine = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les emplois du temps enseignants pour la semaine actuelle
    $stmt = $pdo->prepare('CALL visualiser_emplois_enseignants_par_periode(:dateDebut, :dateFin)');
    $stmt->bindParam(':dateDebut', $debutSemaineActuelle->format('Y-m-d'));
    $stmt->bindParam(':dateFin', $finSemaineActuelle->format('Y-m-d'));
    $stmt->execute();
    $seancesEnseignantsSemaineActuelle = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer les emplois du temps enseignants pour la semaine prochaine
    $stmt->bindParam(':dateDebut', $debutSemaineProchaine->format('Y-m-d'));
    $stmt->bindParam(':dateFin', $finSemaineProchaine->format('Y-m-d'));
    $stmt->execute();
    $seancesEnseignantsSemaineProchaine = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => [
            'semaine_actuelle' => [
                'debut' => $debutSemaineActuelle->format('Y-m-d'),
                'fin' => $finSemaineActuelle->format('Y-m-d'),
                'etudiants' => $seancesEtudiantsSemaineActuelle,
                'enseignants' => $seancesEnseignantsSemaineActuelle
            ],
            'semaine_prochaine' => [
                'debut' => $debutSemaineProchaine->format('Y-m-d'),
                'fin' => $finSemaineProchaine->format('Y-m-d'),
                'etudiants' => $seancesEtudiantsSemaineProchaine,
                'enseignants' => $seancesEnseignantsSemaineProchaine
            ]
        ]
    ]);

} catch (PDOException $e) {
    error_log('API EMPLOIS DASHBOARD: ERREUR SQL: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la récupération des emplois du temps : ' . $e->getMessage()
    ]);
}
?> 