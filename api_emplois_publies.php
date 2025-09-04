<?php
header('Content-Type: application/json');
require_once __DIR__ . '/CONNECTIONBD.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Endpoint direct pour la liste des promotions
if (isset($_GET['action']) && $_GET['action'] === 'promotions') {
    $stmt = $pdo->query("SELECT idPM, fillierePM, groupePM, niveauPM FROM promotion ORDER BY fillierePM, niveauPM, groupePM");
    $promos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($promos);
    exit;
}

$dateDebut = $_GET['date_debut'] ?? $_POST['date_debut'] ?? null;
$dateFin = $_GET['date_fin'] ?? $_POST['date_fin'] ?? null;

// Log pour debug
error_log('API EMPLOIS PUBLIES: dateDebut=' . $dateDebut . ', dateFin=' . $dateFin);

// Valeurs par défaut si non fournies (toute la période)
if (!$dateDebut) $dateDebut = '1000-01-01';
if (!$dateFin) $dateFin = '9999-12-31';

try {
    // Récupérer le rôle et l'email de l'utilisateur connecté
    $role = null;
    $email = $_SESSION['user_email'] ?? null;
    if ($email) {
        $stmt = $pdo->prepare("SELECT role FROM utilisateur WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $role = $user['role'] ?? null;
    }

    // Récupérer toutes les séances
    $stmt = $pdo->prepare('CALL visualiser_toutes_seances_definitives(:dateDebut, :dateFin)');
    $stmt->bindParam(':dateDebut', $dateDebut);
    $stmt->bindParam(':dateFin', $dateFin);
    $stmt->execute();
    $seances = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Si étudiant, filtrer par filière, groupe, niveau
    if ($role === 'etudiant' && $email) {
        $stmt2 = $pdo->prepare("SELECT filiere, groupe, niveau FROM etudiant WHERE emailETU = ? LIMIT 1");
        $stmt2->execute([$email]);
        $etu = $stmt2->fetch(PDO::FETCH_ASSOC);
        if ($etu) {
            $filiere = $etu['filiere'];
            $groupe = $etu['groupe'];
            $niveau = $etu['niveau'];
            $seances = array_filter($seances, function($s) use ($filiere, $groupe, $niveau) {
                return 
                    (isset($s['filiere']) && $s['filiere'] == $filiere) &&
                    (isset($s['groupe']) && $s['groupe'] == $groupe) &&
                    (isset($s['niveau']) && $s['niveau'] == $niveau);
            });
            $seances = array_values($seances); // Réindexer
        }
    }

    // Log le nombre de résultats
    error_log('API EMPLOIS PUBLIES: nb_seances=' . count($seances));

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
    error_log('API EMPLOIS PUBLIES: ERREUR SQL: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Erreur lors de la récupération des emplois du temps publiés : ' . $e->getMessage()
    ]);
} 