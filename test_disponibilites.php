<?php
require_once 'CONNECTIONBD.php';

echo "<h1>Test de la logique de disponibilités simplifiée</h1>";

// Test 1: Promotions avec enseignants disponibles
echo "<h2>1. Test des promotions avec enseignants disponibles</h2>";
try {
    $sql = "
        SELECT DISTINCT p.idPM, CONCAT(p.fillierePM, ' ', p.niveauPM, ' ', p.groupePM) as nom
        FROM promotion p
        JOIN disponibilite_es d ON d.idPM = p.idPM
        WHERE d.dateDSPES BETWEEN '2024-01-15' AND '2024-01-19'
        AND d.statutDSPES = 'disponible'
        ORDER BY nom
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $promotions = $stmt->fetchAll();
    
    echo "<p>Promotions avec enseignants disponibles du 15 au 19 janvier 2024 :</p>";
    if (count($promotions) > 0) {
        echo "<ul>";
        foreach ($promotions as $promo) {
            echo "<li>{$promo['nom']} (ID: {$promo['idPM']})</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>Aucune promotion avec enseignants disponibles sur cette période</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
}

// Test 2: Enseignants disponibles pour une promotion spécifique
echo "<h2>2. Test des enseignants disponibles</h2>";
try {
    $sql = "
        SELECT DISTINCT e.idES, CONCAT(e.nomES, ' ', e.prenomES) AS nomComplet
        FROM enseignant e
        JOIN disponibilite_es d ON d.idES = e.idES
        WHERE d.dateDSPES = '2024-01-15'
        AND d.JOURDSPES = 'LUNDI'
        AND d.heureDebutDSPES <= '08:00'
        AND d.heureFinDSPES >= '09:00'
        AND d.idPM = 1
        AND d.statutDSPES = 'disponible'
        ORDER BY nomComplet
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $enseignants = $stmt->fetchAll();
    
    echo "<p>Enseignants disponibles pour promotion ID=1, Lundi 15 janvier 2024, 08:00-09:00 :</p>";
    if (count($enseignants) > 0) {
        echo "<ul>";
        foreach ($enseignants as $ens) {
            echo "<li>{$ens['nomComplet']} (ID: {$ens['idES']})</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>Aucun enseignant disponible pour ces critères</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
}

// Test 3: Cours d'un enseignant pour une promotion
echo "<h2>3. Test des cours par enseignant</h2>";
try {
    $sql = "
        SELECT DISTINCT c.idCR, c.nomCR
        FROM cours c
        JOIN enseignement e ON c.idCR = e.idCR
        WHERE e.idES = 1
        AND e.idPM = 1
        ORDER BY c.nomCR
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $cours = $stmt->fetchAll();
    
    echo "<p>Cours que l'enseignant ID=1 peut donner pour la promotion ID=1 :</p>";
    if (count($cours) > 0) {
        echo "<ul>";
        foreach ($cours as $c) {
            echo "<li>{$c['nomCR']} (ID: {$c['idCR']})</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>Aucun cours trouvé pour cet enseignant et cette promotion</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>";
}

echo "<h2>Instructions de test</h2>";
echo "<ol>";
echo "<li>Ouvrez emploi_de_temps.php</li>";
echo "<li>Pour la génération : sélectionnez des dates et vérifiez que seules les promotions avec enseignants disponibles apparaissent</li>";
echo "<li>Pour l'ajout : sélectionnez date/plage/promotion, puis choisissez un enseignant, puis ses cours</li>";
echo "</ol>";

echo "<h2>Note importante</h2>";
echo "<p style='color: blue;'>La logique de vérification des contraintes est gérée par vos procédures stockées dans la base de données.</p>";
echo "<p>Le système PHP se contente d'afficher les données disponibles sans ajouter de vérifications supplémentaires.</p>";
?> 