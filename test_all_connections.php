<?php
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php';

// Fonction pour tester la connexion à la base de données
function testConnection() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT 1");
        return ['success' => true, 'message' => 'Connexion à la base de données réussie'];
    } catch (Exception $e) {
        return ['success' => false, 'error' => 'Erreur de connexion: ' . $e->getMessage()];
    }
}

// Fonction pour tester les tables principales
function testTables() {
    global $pdo;
    $tables = ['equipement', 'etudiant', 'enseignant', 'cours', 'salle', 'campus', 'promotion'];
    $results = [];
    
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            $results[$table] = ['success' => true, 'count' => $count];
        } catch (Exception $e) {
            $results[$table] = ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    return $results;
}

// Traitement des requêtes
$action = $_GET['action'] ?? 'all';

try {
    switch ($action) {
        case 'connection':
            echo json_encode(testConnection());
            break;
        case 'tables':
            echo json_encode(testTables());
            break;
        case 'all':
        default:
            echo json_encode([
                'connection' => testConnection(),
                'tables' => testTables(),
                'message' => 'Test complet terminé'
            ]);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Erreur générale: ' . $e->getMessage()]);
}
?> 