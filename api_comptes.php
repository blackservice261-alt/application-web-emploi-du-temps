<?php
require_once 'CONNECTIONBD.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Gérer les requêtes OPTIONS (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Activer l'affichage des erreurs pour le débogage
error_reporting(E_ALL);
ini_set('display_errors', 1);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    try {
        // Si un ID est fourni, récupérer un compte spécifique
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $stmt = $pdo->prepare("SELECT idUtilisateur, nom, prenom, email, telephone, role, statut, date_creation, dernier_acces FROM utilisateur WHERE idUtilisateur = ?");
            $stmt->execute([$id]);
            $compte = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($compte) {
                echo json_encode(['success' => true, 'comptes' => [$compte]]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Compte non trouvé.']);
            }
        } else {
            // Liste de tous les comptes
            $stmt = $pdo->query("SELECT idUtilisateur, nom, prenom, email, telephone, role, statut, date_creation, dernier_acces FROM utilisateur ORDER BY date_creation DESC");
            $comptes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'comptes' => $comptes]);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $e->getMessage()]);
    }
    exit;
}

if ($method === 'DELETE') {
    // Suppression d'un compte
    $input = file_get_contents('php://input');
    parse_str($input, $_DELETE);
    
    // Log pour débogage
    error_log("DELETE request - Input: " . $input);
    error_log("DELETE request - Parsed: " . print_r($_DELETE, true));
    
    $id = isset($_DELETE['id']) ? intval($_DELETE['id']) : 0;
    
    if ($id > 0) {
        try {
            // Vérifier si le compte existe
            $checkStmt = $pdo->prepare('SELECT role, nom, prenom FROM utilisateur WHERE idUtilisateur = ?');
            $checkStmt->execute([$id]);
            $compte = $checkStmt->fetch();
            
            if (!$compte) {
                echo json_encode(['success' => false, 'message' => 'Compte non trouvé.']);
                exit;
            }
            
            // Empêcher la suppression des administrateurs
            if ($compte['role'] === 'admin') {
                echo json_encode(['success' => false, 'message' => 'Impossible de supprimer un compte administrateur.']);
                exit;
            }
            
            $stmt = $pdo->prepare('DELETE FROM utilisateur WHERE idUtilisateur = ?');
            $stmt->execute([$id]);
            
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Compte de ' . $compte['prenom'] . ' ' . $compte['nom'] . ' supprimé avec succès.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression.']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'ID manquant ou invalide.']);
    }
    exit;
}

if ($method === 'POST') {
    // Modification d'un compte
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    // Log pour débogage
    error_log("POST request - Data: " . print_r($_POST, true));
    
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID manquant ou invalide.']);
        exit;
    }
    
    try {
        // Vérifier si le compte existe
        $checkStmt = $pdo->prepare('SELECT role, nom, prenom FROM utilisateur WHERE idUtilisateur = ?');
        $checkStmt->execute([$id]);
        $compte = $checkStmt->fetch();
        
        if (!$compte) {
            echo json_encode(['success' => false, 'message' => 'Compte non trouvé.']);
            exit;
        }
        
        $updates = [];
        $params = [];
        
        // Champs de base
        $fields = ['nom', 'prenom', 'email', 'role', 'statut'];
        foreach ($fields as $field) {
            if (isset($_POST[$field]) && $_POST[$field] !== '') {
                $updates[] = "$field = ?";
                $params[] = $_POST[$field];
            }
        }
        
        // Gérer le champ contact (téléphone)
        if (isset($_POST['contact'])) {
            $updates[] = "telephone = ?";
            $params[] = $_POST['contact'];
        }
        
        // Gérer le changement de mot de passe
        if (isset($_POST['new_password']) && !empty($_POST['new_password'])) {
            // Vérifier que la confirmation correspond
            if (!isset($_POST['confirm_password']) || $_POST['new_password'] !== $_POST['confirm_password']) {
                echo json_encode(['success' => false, 'message' => 'Les mots de passe ne correspondent pas.']);
                exit;
            }
            
            // Vérifier la force du mot de passe
            $password = $_POST['new_password'];
            if (strlen($password) < 6 || !preg_match('/[a-zA-Z]/', $password) || !preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
                echo json_encode(['success' => false, 'message' => 'Le mot de passe doit contenir au moins 6 caractères, une lettre et un caractère spécial.']);
                exit;
            }
            
            $updates[] = "motDePasse = ?";
            $params[] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        if (count($updates) > 0) {
            $params[] = $id;
            $sql = "UPDATE utilisateur SET " . implode(', ', $updates) . " WHERE idUtilisateur = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            
            echo json_encode(['success' => true, 'message' => 'Compte de ' . $compte['prenom'] . ' ' . $compte['nom'] . ' modifié avec succès.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Aucune modification à apporter.']);
        }
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur de base de données: ' . $e->getMessage()]);
    }
    exit;
}

// Méthode non supportée
http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']); 