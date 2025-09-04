<?php
// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification de la session
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Non autorisé']);
    exit();
}

// Vérifier les paramètres POST
if (!isset($_POST['type']) || !isset($_POST['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Paramètres manquants']);
    exit();
}

$type = $_POST['type'];
$id = (int)$_POST['id'];

// Inclure la connexion à la base de données
include('CONNECTIONBD.php');

try {
    // Marquer comme lu selon le type
    if ($type === 'notification') {
        // Marquer comme lu dans notification_disponibilite_es
        $stmt = $pdo->prepare("UPDATE notification_disponibilite_es SET lu = 'OUI' WHERE idNotif = ?");
        $stmt->execute([$id]);
        
        // Log de marquage
        file_put_contents('/var/log/notifications.log', 
            date('Y-m-d H:i:s') . " - Notification marquée comme lue ID: {$id} par utilisateur: {$_SESSION['user_id']}\n", 
            FILE_APPEND);
            
    } elseif ($type === 'message') {
        // Marquer comme lu dans historique_seance
        $stmt = $pdo->prepare("UPDATE historique_seance SET lu = 'OUI' WHERE idHistSeance = ? AND action = 'publication'");
        $stmt->execute([$id]);
        
        // Log de marquage
        file_put_contents('/var/log/notifications.log', 
            date('Y-m-d H:i:s') . " - Message marqué comme lu ID: {$id} par utilisateur: {$_SESSION['user_id']}\n", 
            FILE_APPEND);
    }
    
    // Retourner succès
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
    
} catch (Exception $e) {
    // Log d'erreur
    file_put_contents('/var/log/notifications.log', 
        date('Y-m-d H:i:s') . " - Erreur suppression: " . $e->getMessage() . "\n", 
        FILE_APPEND);
    
    http_response_code(500);
    echo json_encode(['error' => 'Erreur lors de la suppression']);
}
?>
