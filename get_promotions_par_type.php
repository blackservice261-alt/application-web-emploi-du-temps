<?php
require_once 'CONNECTIONBD.php';
header('Content-Type: text/html; charset=utf-8');

$dateDebut = isset($_GET['dateDebut']) ? $_GET['dateDebut'] : null;
$dateFin = isset($_GET['dateFin']) ? $_GET['dateFin'] : null;
$statut = isset($_GET['statut']) ? $_GET['statut'] : 'publie';

if (!$dateDebut || !$dateFin) {
    echo '<option value="">Sélectionner une promotion</option>';
    exit;
}

$table = ($statut === 'temporaire') ? 'seance_temporaire' : 'seance';

try {
    $sql = "SELECT DISTINCT p.idPM, p.nomPM
            FROM $table s
            JOIN promotion p ON s.idPM = p.idPM
            WHERE s.dateSeance BETWEEN :dateDebut AND :dateFin
            ORDER BY p.nomPM";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':dateDebut', $dateDebut);
    $stmt->bindParam(':dateFin', $dateFin);
    $stmt->execute();
    $promos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($promos) === 0) {
        echo '<option value="">Aucune promotion trouvée</option>';
    } else {
        echo '<option value="" disabled selected>Sélectionner une promotion</option>';
        foreach ($promos as $promo) {
            echo '<option value="' . htmlspecialchars($promo['idPM']) . '">' . htmlspecialchars($promo['nomPM']) . '</option>';
        }
    }
} catch (PDOException $e) {
    echo '<option value="">Erreur serveur</option>';
} 