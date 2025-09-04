<?php
require_once 'CONNECTIONBD.php';

echo "<h1>Test des procédures stockées</h1>";

// Test 1: Vérifier les données avant génération
echo "<h2>1. État avant génération</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM seance_temporaire");
    $countTemp = $stmt->fetch()['count'];
    echo "<p>Séances temporaires avant génération : $countTemp</p>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM seance");
    $countDef = $stmt->fetch()['count'];
    echo "<p>Séances définitives avant génération : $countDef</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
}

// Test 2: Test de la procédure de génération
echo "<h2>2. Test de la procédure generer_emplois_du_temps</h2>";
try {
    $promotionId = 1; // Première promotion
    $dateDebut = '2024-01-15';
    $dateFin = '2024-01-19';
    
    echo "<p>Génération pour promotion ID=$promotionId du $dateDebut au $dateFin</p>";
    
    $stmt = $pdo->prepare('CALL generer_emplois_du_temps(?, ?, ?)');
    $stmt->execute([$promotionId, $dateDebut, $dateFin]);
    
    echo "<p style='color: green;'>✓ Procédure de génération exécutée avec succès</p>";
    
    // Vérifier les séances générées
    $sql = "SELECT COUNT(*) as count FROM seance_temporaire WHERE idPM = ? AND dateSeance BETWEEN ? AND ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$promotionId, $dateDebut, $dateFin]);
    $countGenere = $stmt->fetch()['count'];
    
    echo "<p>Séances temporaires générées : $countGenere</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur lors de la génération : " . $e->getMessage() . "</p>";
}

// Test 3: Test de la procédure de publication
echo "<h2>3. Test de la procédure publier_seances</h2>";
try {
    $promotionId = 1;
    
    echo "<p>Publication des séances temporaires pour promotion ID=$promotionId</p>";
    
    $stmt = $pdo->prepare('CALL publier_seances(?)');
    $stmt->execute([$promotionId]);
    
    echo "<p style='color: green;'>✓ Procédure de publication exécutée avec succès</p>";
    
    // Vérifier les séances publiées
    $sql = "SELECT COUNT(*) as count FROM seance WHERE idPM = ? AND dateSeance BETWEEN ? AND ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$promotionId, $dateDebut, $dateFin]);
    $countPublie = $stmt->fetch()['count'];
    
    echo "<p>Séances définitives publiées : $countPublie</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur lors de la publication : " . $e->getMessage() . "</p>";
}

echo "<h2>Instructions de test</h2>";
echo "<ol>";
echo "<li>Ouvrez emploi_de_temps.php</li>";
echo "<li>Générez un emploi du temps - les séances doivent apparaître dans le tableau</li>";
echo "<li>Publiez l'emploi du temps - les séances doivent changer de couleur</li>";
echo "<li>Utilisez la recherche pour voir les séances publiées</li>";
echo "</ol>";
?> 