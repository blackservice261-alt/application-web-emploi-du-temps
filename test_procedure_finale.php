<?php
require_once 'CONNECTIONBD.php';

echo "<h1>Test de la procédure get_emploi_du_temps_promotion</h1>";

// Test de la procédure
echo "<h2>Test de la procédure</h2>";
try {
    $promotionId = 1;
    $dateDebut = '2024-01-15';
    $dateFin = '2024-01-19';
    
    echo "<p>Test avec promotion ID=$promotionId du $dateDebut au $dateFin</p>";
    
    $stmt = $pdo->prepare('CALL get_emploi_du_temps_promotion(?, ?, ?)');
    $stmt->execute([$promotionId, $dateDebut, $dateFin]);
    $seances = $stmt->fetchAll();
    
    echo "<p style='color: green;'>✓ Procédure exécutée avec succès</p>";
    echo "<p>Nombre de séances trouvées : " . count($seances) . "</p>";
    
    if (count($seances) > 0) {
        echo "<h3>Détails des séances :</h3>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f0f0f0;'>";
        echo "<th>Type</th><th>Date</th><th>Jour</th><th>Heure</th><th>Cours</th><th>Enseignant</th><th>Salle</th><th>Couleur</th>";
        echo "</tr>";
        
        foreach ($seances as $seance) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($seance['type_seance']) . "</td>";
            echo "<td>" . htmlspecialchars($seance['dateSeance']) . "</td>";
            echo "<td>" . htmlspecialchars($seance['jour']) . "</td>";
            echo "<td>" . htmlspecialchars($seance['heureDebut']) . "-" . htmlspecialchars($seance['heureFin']) . "</td>";
            echo "<td>" . htmlspecialchars($seance['nomCR']) . "</td>";
            echo "<td>" . htmlspecialchars($seance['nomES']) . "</td>";
            echo "<td>" . htmlspecialchars($seance['nomSL']) . "</td>";
            echo "<td style='background-color: " . htmlspecialchars($seance['couleur_fond']) . "'>" . htmlspecialchars($seance['couleur_fond']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Test JSON pour simuler l'API
        echo "<h3>Test JSON (simulation API) :</h3>";
        $jsonData = json_encode(['success' => true, 'data' => $seances], JSON_PRETTY_PRINT);
        echo "<pre>" . htmlspecialchars($jsonData) . "</pre>";
        
    } else {
        echo "<p style='color: orange;'>Aucune séance trouvée pour cette période</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
}

echo "<h2>Test de l'API</h2>";
try {
    // Simuler un appel à l'API
    $_POST['action'] = 'rechercher_seances_promotion';
    $_POST['idPM'] = 1;
    $_POST['date_debut'] = '2024-01-15';
    $_POST['date_fin'] = '2024-01-19';
    $_POST['type_seance'] = 'tous';
    
    ob_start();
    include 'api_emploi.php';
    $apiResponse = ob_get_clean();
    
    echo "<p>Réponse de l'API :</p>";
    echo "<pre>" . htmlspecialchars($apiResponse) . "</pre>";
    
    $jsonResponse = json_decode($apiResponse, true);
    if ($jsonResponse && isset($jsonResponse['success']) && $jsonResponse['success']) {
        echo "<p style='color: green;'>✓ API fonctionne correctement</p>";
        echo "<p>Nombre de séances retournées : " . count($jsonResponse['data']) . "</p>";
    } else {
        echo "<p style='color: red;'>✗ Erreur dans l'API</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur lors du test de l'API : " . $e->getMessage() . "</p>";
}

echo "<h2>Instructions de test</h2>";
echo "<ol>";
echo "<li>Ouvrez emploi_de_temps.php</li>";
echo "<li>Générez un emploi du temps pour voir les séances temporaires</li>";
echo "<li>Publiez pour voir les séances définitives</li>";
echo "<li>Utilisez la recherche pour filtrer par type</li>";
echo "</ol>";

echo "<h2>Correspondance des champs</h2>";
echo "<p>La procédure retourne les champs suivants :</p>";
echo "<ul>";
echo "<li><strong>jour</strong> : Jour de la semaine (Lundi, Mardi, etc.)</li>";
echo "<li><strong>heureDebut</strong> : Heure de début (format TIME)</li>";
echo "<li><strong>heureFin</strong> : Heure de fin (format TIME)</li>";
echo "<li><strong>nomCR</strong> : Nom du cours</li>";
echo "<li><strong>nomES</strong> : Nom complet de l'enseignant</li>";
echo "<li><strong>nomSL</strong> : Nom de la salle</li>";
echo "<li><strong>type_seance</strong> : 'temporaire' ou 'définitive'</li>";
echo "<li><strong>couleur_fond</strong> : Couleur de fond (#E6E6FA, #CCFFCC, etc.)</li>";
echo "<li><strong>idTempSeance</strong> : ID pour les séances temporaires</li>";
echo "<li><strong>idSeance</strong> : ID pour les séances définitives</li>";
echo "</ul>";
?> 