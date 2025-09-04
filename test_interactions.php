<?php
require_once 'CONNECTIONBD.php';

echo "<h1>Test des interactions avec les cellules</h1>";

echo "<h2>1. Test de la fonction get_disponibilites.php</h2>";

// Test des promotions
echo "<h3>Test des promotions :</h3>";
try {
    $stmt = $pdo->prepare("SELECT idPM, CONCAT(fillierePM, ' ', niveauPM, ' ', groupePM) as nom FROM promotion LIMIT 5");
    $stmt->execute();
    $promotions = $stmt->fetchAll();
    
    echo "<p style='color: green;'>✓ Promotions récupérées : " . count($promotions) . "</p>";
    foreach ($promotions as $promo) {
        echo "- " . $promo['nom'] . " (ID: " . $promo['idPM'] . ")<br>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Erreur : " . $e->getMessage() . "</p>";
}

// Test des enseignants disponibles
echo "<h3>Test des enseignants disponibles :</h3>";
try {
    $date = '2024-01-15';
    $plage = '08:00-09:00';
    $promotion = 1;
    
    $sql = "
        SELECT DISTINCT e.idES, CONCAT(e.nomES, ' ', e.prenomES) as nomComplet
        FROM enseignant e
        JOIN disponibilite_es d ON e.idES = d.idES
        WHERE d.dateDSPES = ? 
        AND d.heureDebutDSPES <= ? 
        AND d.heureFinDSPES >= ?
        AND d.idPM = ?
        AND d.statutDSPES = 'disponible'
        LIMIT 5
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$date, '08:00', '09:00', $promotion]);
    $enseignants = $stmt->fetchAll();
    
    echo "<p style='color: green;'>✓ Enseignants disponibles : " . count($enseignants) . "</p>";
    foreach ($enseignants as $ens) {
        echo "- " . $ens['nomComplet'] . " (ID: " . $ens['idES'] . ")<br>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Erreur : " . $e->getMessage() . "</p>";
}

// Test des salles disponibles
echo "<h3>Test des salles disponibles :</h3>";
try {
    $sql = "
        SELECT DISTINCT s.idSL, s.nomSL
        FROM salle s
        LEFT JOIN seance_temporaire st ON s.idSL = st.idSL 
            AND st.dateSeance = ? 
            AND st.heureDebutSeance <= ? 
            AND st.heureFinSeance >= ?
        LEFT JOIN seance se ON s.idSL = se.idSL 
            AND se.dateSeance = ? 
            AND se.heureDebutSeance <= ? 
            AND se.heureFinSeance >= ?
        WHERE st.idTempSeance IS NULL AND se.idSeance IS NULL
        LIMIT 5
    ";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$date, '08:00', '09:00', $date, '08:00', '09:00']);
    $salles = $stmt->fetchAll();
    
    echo "<p style='color: green;'>✓ Salles disponibles : " . count($salles) . "</p>";
    foreach ($salles as $salle) {
        echo "- " . $salle['nomSL'] . " (ID: " . $salle['idSL'] . ")<br>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Erreur : " . $e->getMessage() . "</p>";
}

echo "<h2>2. Test de la fonction get_seance.php</h2>";

// Test de récupération d'une séance
echo "<h3>Test de récupération d'une séance :</h3>";
try {
    // Chercher une séance temporaire existante
    $stmt = $pdo->prepare("SELECT idTempSeance FROM seance_temporaire LIMIT 1");
    $stmt->execute();
    $seance = $stmt->fetch();
    
    if ($seance) {
        echo "<p>Test avec séance temporaire ID: " . $seance['idTempSeance'] . "</p>";
        
        // Simuler l'appel à get_seance.php
        $_GET['id'] = $seance['idTempSeance'];
        $_GET['type'] = 'temporaire';
        
        ob_start();
        include 'get_seance.php';
        $response = ob_get_clean();
        
        echo "<p>Réponse de get_seance.php :</p>";
        echo "<pre>" . htmlspecialchars($response) . "</pre>";
        
        $jsonResponse = json_decode($response, true);
        if ($jsonResponse && isset($jsonResponse['success']) && $jsonResponse['success']) {
            echo "<p style='color: green;'>✓ Séance récupérée avec succès</p>";
        } else {
            echo "<p style='color: red;'>✗ Erreur lors de la récupération</p>";
        }
    } else {
        echo "<p style='color: orange;'>Aucune séance temporaire trouvée pour le test</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Erreur : " . $e->getMessage() . "</p>";
}

echo "<h2>3. Instructions de test</h2>";
echo "<ol>";
echo "<li><strong>Test cellule vide :</strong> Cliquez sur une cellule vide du tableau → Le modal d'ajout doit s'ouvrir</li>";
echo "<li><strong>Test cellule remplie :</strong> Cliquez sur une cellule avec une séance → Le modal de choix (Modifier/Supprimer) doit s'ouvrir</li>";
echo "<li><strong>Test ajout :</strong> Remplissez le formulaire d'ajout et validez → La séance doit apparaître dans le tableau</li>";
echo "<li><strong>Test modification :</strong> Cliquez sur Modifier, changez les valeurs et validez → La séance doit être mise à jour</li>";
echo "<li><strong>Test suppression :</strong> Cliquez sur Supprimer et confirmez → La séance doit disparaître du tableau</li>";
echo "</ol>";

echo "<h2>4. Points de vérification</h2>";
echo "<ul>";
echo "<li>✓ Les cellules vides sont cliquables et ouvrent le formulaire d'ajout</li>";
echo "<li>✓ Les cellules remplies sont cliquables et ouvrent le modal de choix</li>";
echo "<li>✓ Le formulaire se pré-remplit correctement lors de la modification</li>";
echo "<li>✓ Les listes se chargent dynamiquement selon les sélections</li>";
echo "<li>✓ Les actions (ajout/modification/suppression) fonctionnent</li>";
echo "<li>✓ Le tableau se rafraîchit après chaque action</li>";
echo "</ul>";

echo "<h2>5. Accès à la page principale</h2>";
echo "<p><a href='emploi_de_temps.php' target='_blank'>Ouvrir emploi_de_temps.php</a></p>";
?> 