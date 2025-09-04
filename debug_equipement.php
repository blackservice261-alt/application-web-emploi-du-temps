<?php
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php';

// Fonction pour tester la connexion à la base de données
function testConnection() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM equipement");
        $count = $stmt->fetchColumn();
        return ['success' => true, 'count' => $count];
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Fonction pour tester la récupération des salles
function testSalles() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT idSL, nomSL FROM salle");
        $salles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return ['success' => true, 'salles' => $salles];
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Fonction pour tester l'ajout d'un équipement
function testAjoutEquipement() {
    global $pdo;
    try {
        // Récupérer une salle existante
        $stmt = $pdo->query("SELECT idSL, nomSL FROM salle LIMIT 1");
        $salle = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$salle) {
            return ['success' => false, 'error' => 'Aucune salle trouvée pour le test'];
        }
        
        // Tester l'ajout
        $stmt = $pdo->prepare("INSERT INTO equipement (nomEQ, typeEQ, etatEQ, idSL, dateAQEQ) VALUES (?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            'Test Equipement ' . date('Y-m-d H:i:s'),
            'Test Type',
            'Bon',
            $salle['idSL'],
            date('Y-m-d')
        ]);
        
        if ($result) {
            $id = $pdo->lastInsertId();
            return ['success' => true, 'id' => $id, 'message' => 'Test d\'ajout réussi'];
        } else {
            return ['success' => false, 'error' => 'Échec de l\'ajout'];
        }
    } catch (Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Traitement des requêtes
$action = $_GET['action'] ?? 'test';

switch ($action) {
    case 'connection':
        echo json_encode(testConnection());
        break;
    case 'salles':
        echo json_encode(testSalles());
        break;
    case 'ajout':
        echo json_encode(testAjoutEquipement());
        break;
    default:
        echo json_encode([
            'message' => 'Debug des équipements',
            'actions_disponibles' => ['connection', 'salles', 'ajout'],
            'exemple_utilisation' => 'debug_equipement.php?action=connection'
        ]);
}
?> 