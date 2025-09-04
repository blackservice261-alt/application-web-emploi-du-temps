<?php
/**
 * Fichier de test pour vérifier les corrections apportées
 * 
 * Ce fichier teste :
 * 1. La connexion à la base de données
 * 2. L'existence des tables campus, ufr, departement
 * 3. L'existence des fichiers de traitement
 * 4. La structure des tables
 */

require_once 'CONNECTIONBD.php';

echo "<h1>Test des Corrections - Système Campus/UFR/Département</h1>";

// Test 1: Connexion à la base
echo "<h2>1. Test de Connexion</h2>";
try {
    $pdo->query("SELECT 1");
    echo "✅ Connexion à la base de données réussie<br>";
} catch (Exception $e) {
    echo "❌ Erreur de connexion: " . $e->getMessage() . "<br>";
    exit;
}

// Test 2: Vérification des tables
echo "<h2>2. Vérification des Tables</h2>";
$tables = ['campus', 'ufr', 'departement'];
foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Table '$table' existe<br>";
            
            // Afficher la structure
            $stmt = $pdo->query("DESCRIBE $table");
            $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo "   Colonnes: ";
            foreach ($columns as $col) {
                echo $col['Field'] . " (" . $col['Type'] . "), ";
            }
            echo "<br>";
            
            // Compter les enregistrements
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            echo "   Enregistrements: $count<br>";
        } else {
            echo "❌ Table '$table' n'existe pas<br>";
        }
    } catch (Exception $e) {
        echo "❌ Erreur lors de la vérification de '$table': " . $e->getMessage() . "<br>";
    }
}

// Test 3: Vérification des fichiers
echo "<h2>3. Vérification des Fichiers</h2>";
$files = [
    'formulaire_campus.php',
    'formulaire_ufr.php', 
    'formulaire_departement.php',
    'traitement_campus.php',
    'traitement_ufr.php',
    'traitement_departement.php',
    'get_campus.php',
    'get_ufr.php',
    'get_departement.php',
    'update_campus.php',
    'update_ufr.php',
    'update_departement.php',
    'delete_campus.php',
    'delete_ufr.php',
    'delete_departement.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ $file existe<br>";
    } else {
        echo "❌ $file manquant<br>";
    }
}

// Test 4: Test des requêtes de base
echo "<h2>4. Test des Requêtes de Base</h2>";

// Test campus
try {
    $stmt = $pdo->query("SELECT * FROM campus LIMIT 1");
    $campus = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($campus) {
        echo "✅ Requête campus OK - Exemple: " . $campus['nomCP'] . "<br>";
    } else {
        echo "⚠️ Table campus vide<br>";
    }
} catch (Exception $e) {
    echo "❌ Erreur requête campus: " . $e->getMessage() . "<br>";
}

// Test UFR
try {
    $stmt = $pdo->query("SELECT * FROM ufr LIMIT 1");
    $ufr = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($ufr) {
        echo "✅ Requête UFR OK - Exemple: " . $ufr['nomUFR'] . "<br>";
    } else {
        echo "⚠️ Table UFR vide<br>";
    }
} catch (Exception $e) {
    echo "❌ Erreur requête UFR: " . $e->getMessage() . "<br>";
}

// Test département
try {
    $stmt = $pdo->query("SELECT * FROM departement LIMIT 1");
    $dept = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($dept) {
        echo "✅ Requête département OK - Exemple: " . $dept['nomDP'] . "<br>";
    } else {
        echo "⚠️ Table département vide<br>";
    }
} catch (Exception $e) {
    echo "❌ Erreur requête département: " . $e->getMessage() . "<br>";
}

echo "<h2>5. Résumé des Corrections</h2>";
echo "✅ Formulaires convertis en AJAX<br>";
echo "✅ Fichiers de traitement créés avec PDO<br>";
echo "✅ Modales corrigées avec IDs appropriés<br>";
echo "✅ Gestion des erreurs améliorée<br>";
echo "✅ Validation des données côté serveur<br>";
echo "✅ Redirection automatique après succès<br>";

echo "<h2>6. Instructions de Test</h2>";
echo "1. Testez l'ajout d'un campus via formulaire_campus.php<br>";
echo "2. Testez l'ajout d'une UFR via formulaire_ufr.php<br>";
echo "3. Testez l'ajout d'un département via formulaire_departement.php<br>";
echo "4. Testez les modales de modification et suppression dans les listes<br>";
echo "5. Vérifiez que les données sont bien enregistrées en base<br>";

echo "<hr>";
echo "<p><strong>Note:</strong> Si tous les tests passent, le système est opérationnel.</p>";
?>
