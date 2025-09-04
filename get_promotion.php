<?php
include_once 'CONNECTIONBD.php';
header('Content-Type: application/json');

// Si un ID spécifique est demandé (pour voir/modifier/supprimer)
if (isset($_POST['id']) || isset($_GET['id'])) {
    $id = $_POST['id'] ?? $_GET['id'];
    
    try {
        $stmt = $pdo->prepare("SELECT idPM, fillierePM, niveauPM, groupePM FROM promotion WHERE idPM = ?");
        $stmt->execute([$id]);
        $promotion = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($promotion) {
            echo json_encode($promotion);
        } else {
            echo json_encode(['error' => 'Promotion non trouvée']);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Erreur base de données: ' . $e->getMessage()]);
    }
    exit;
}

$dateDebut = $_GET['dateDebut'] ?? $_POST['dateDebut'] ?? null;
$dateFin = $_GET['dateFin'] ?? $_POST['dateFin'] ?? null;

if (!$dateDebut || !$dateFin) {
    // Retourner toutes les promotions si pas de filtre
    $stmt = $pdo->query("SELECT idPM, fillierePM, niveauPM, groupePM FROM promotion");
    $promos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($promos);
    exit;
}
// Sélectionner les promotions qui n'ont pas de séances temporaires sur la période
$query = "
    SELECT p.idPM, p.fillierePM, p.niveauPM, p.groupePM
    FROM promotion p
    WHERE NOT EXISTS (
        SELECT 1 FROM seance_temporaire st
        WHERE st.idPM = p.idPM
        AND st.dateSeance BETWEEN :dateDebut AND :dateFin
    )
";
$stmt = $pdo->prepare($query);
$stmt->execute([
    ':dateDebut' => $dateDebut,
    ':dateFin' => $dateFin
]);
$promos = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($promos);
?> 