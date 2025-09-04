<?php
// Fichier de test pour vérifier le fonctionnement
require_once 'CONNECTIONBD.php';

echo "<h1>Test de connexion et des tables</h1>";

// Test de connexion
if ($pdo) {
    echo "<p style='color: green;'>✓ Connexion à la base de données réussie</p>";
} else {
    echo "<p style='color: red;'>✗ Erreur de connexion à la base de données</p>";
    exit;
}

// Test des tables principales
$tables = ['promotion', 'cours', 'enseignant', 'salle', 'disponibilite_es', 'disponibilite_slt', 'seance', 'seance_temporaire'];

foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
        $count = $stmt->fetch()['count'];
        echo "<p style='color: green;'>✓ Table $table : $count enregistrements</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>✗ Erreur avec la table $table : " . $e->getMessage() . "</p>";
    }
}

// Test des procédures stockées
$procedures = ['generer_emplois_du_temps', 'publier_seances', 'rechercher_seances_promotion'];

foreach ($procedures as $proc) {
    try {
        $stmt = $pdo->query("SHOW PROCEDURE STATUS WHERE Name = '$proc'");
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✓ Procédure $proc existe</p>";
        } else {
            echo "<p style='color: orange;'>⚠ Procédure $proc n'existe pas</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>✗ Erreur lors de la vérification de la procédure $proc : " . $e->getMessage() . "</p>";
    }
}

echo "<h2>Test des API</h2>";

// Test de l'API de disponibilités - Test direct avec PDO
echo "<h3>Test get_disponibilites.php (test direct)</h3>";
try {
    // Simuler un appel à get_disponibilites.php
    $_GET['type'] = 'promotion';
    ob_start();
    include 'get_disponibilites.php';
    $content = ob_get_clean();
    
    if ($content && strpos($content, '<option') !== false) {
        echo "<p style='color: green;'>✓ get_disponibilites.php fonctionne</p>";
        echo "<pre>" . htmlspecialchars(substr($content, 0, 200)) . "...</pre>";
    } else {
        echo "<p style='color: red;'>✗ get_disponibilites.php ne retourne pas de données valides</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ get_disponibilites.php erreur : " . $e->getMessage() . "</p>";
}

echo "<h3>Test api_emploi.php</h3>";
try {
    // Simuler un appel POST à api_emploi.php
    $_POST['action'] = 'charger_promotions';
    $_POST['date_debut'] = '2024-01-01';
    $_POST['date_fin'] = '2024-12-31';
    $_POST['type_seance'] = 'tous';
    
    ob_start();
    include 'api_emploi.php';
    $content = ob_get_clean();
    
    if ($content) {
        $json = json_decode($content, true);
        if ($json !== null) {
            echo "<p style='color: green;'>✓ api_emploi.php fonctionne</p>";
            echo "<pre>" . htmlspecialchars(substr($content, 0, 200)) . "...</pre>";
        } else {
            echo "<p style='color: orange;'>⚠ api_emploi.php retourne du JSON invalide</p>";
            echo "<pre>" . htmlspecialchars($content) . "</pre>";
        }
    } else {
        echo "<p style='color: red;'>✗ api_emploi.php ne retourne rien</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ api_emploi.php erreur : " . $e->getMessage() . "</p>";
}

echo "<h3>Test api_disponibilites.php</h3>";
try {
    // Simuler un appel à api_disponibilites.php
    $_POST['action'] = 'get_disponibilites';
    $_POST['date'] = '2024-01-15';
    $_POST['heureDebut'] = '08:00';
    $_POST['heureFin'] = '09:00';
    $_POST['idPM'] = '1';
    
    ob_start();
    include 'api_disponibilites.php';
    $content = ob_get_clean();
    
    if ($content) {
        $json = json_decode($content, true);
        if ($json !== null && isset($json['success'])) {
            echo "<p style='color: green;'>✓ api_disponibilites.php fonctionne</p>";
            echo "<pre>" . htmlspecialchars(substr($content, 0, 200)) . "...</pre>";
        } else {
            echo "<p style='color: orange;'>⚠ api_disponibilites.php retourne du JSON invalide</p>";
            echo "<pre>" . htmlspecialchars($content) . "</pre>";
        }
    } else {
        echo "<p style='color: red;'>✗ api_disponibilites.php ne retourne rien</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ api_disponibilites.php erreur : " . $e->getMessage() . "</p>";
}

echo "<h2>Test des données de base</h2>";

// Test des données de base
try {
    // Test des promotions
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM promotion");
    $promoCount = $stmt->fetch()['count'];
    echo "<p style='color: green;'>✓ Promotions disponibles : $promoCount</p>";
    
    // Test des cours
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM cours");
    $coursCount = $stmt->fetch()['count'];
    echo "<p style='color: green;'>✓ Cours disponibles : $coursCount</p>";
    
    // Test des enseignants
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM enseignant");
    $ensCount = $stmt->fetch()['count'];
    echo "<p style='color: green;'>✓ Enseignants disponibles : $ensCount</p>";
    
    // Test des salles
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM salle");
    $salleCount = $stmt->fetch()['count'];
    echo "<p style='color: green;'>✓ Salles disponibles : $salleCount</p>";
    
    // Test des disponibilités enseignants
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM disponibilite_es WHERE statutDSPES = 'disponible'");
    $dispEnsCount = $stmt->fetch()['count'];
    echo "<p style='color: green;'>✓ Disponibilités enseignants : $dispEnsCount</p>";
    
    // Test des disponibilités salles
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM disponibilite_slt WHERE statutDSPSLT = 'disponible'");
    $dispSalleCount = $stmt->fetch()['count'];
    echo "<p style='color: green;'>✓ Disponibilités salles : $dispSalleCount</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Erreur lors du test des données : " . $e->getMessage() . "</p>";
}

echo "<h2>Instructions de test</h2>";
echo "<ol>";
echo "<li>Ouvrez emploi_de_temps.php dans votre navigateur</li>";
echo "<li>Cliquez sur 'Générer Emploi du Temps' - le modal doit s'ouvrir</li>";
echo "<li>Sélectionnez des dates - les promotions doivent se charger</li>";
echo "<li>Cliquez sur une cellule vide - le modal d'ajout doit s'ouvrir</li>";
echo "<li>Testez la recherche avec des dates et une promotion</li>";
echo "</ol>";

echo "<h2>URLs de test</h2>";
echo "<ul>";
echo "<li><a href='emploi_de_temps.php' target='_blank'>emploi_de_temps.php</a></li>";
echo "<li><a href='test_emploi.php' target='_blank'>test_emploi.php</a></li>";
echo "</ul>";
?> 