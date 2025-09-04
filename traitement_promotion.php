<?php
// Activer l'affichage des erreurs
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'CONNECTIONBD.php';

// Activer les headers CORS pour le développement local
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

// Journaliser les données reçues
$log_file = 'debug_promotion.log';
file_put_contents($log_file, "Requête reçue à " . date('Y-m-d H:i:s') . "\n", FILE_APPEND);
file_put_contents($log_file, "POST data: " . print_r($_POST, true) . "\n", FILE_APPEND);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Récupération des données du formulaire
        $fillierePM = $_POST['fillierePM'];
        $niveauPM = $_POST['niveauPM'];
        $groupePM = $_POST['groupePM'];
        $heureDebut = $_POST['heureDebut'];
        $heureFin = $_POST['heureFin'];
        $jourSemaine = $_POST['jourSemaine'];
        
        // Vérifier si la promotion existe déjà
        $check_sql = "SELECT idPM FROM promotion WHERE fillierePM = ? AND niveauPM = ? AND groupePM = ?";
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->execute([$fillierePM, $niveauPM, $groupePM]);
        
        if ($check_stmt->rowCount() > 0) {
            echo json_encode(['success' => false, 'message' => 'Cette promotion existe déjà']);
            exit;
        }
        
        // Insérer la promotion
        $sql_promotion = "INSERT INTO promotion (fillierePM, niveauPM, groupePM) VALUES (?, ?, ?)";
        $stmt_promotion = $pdo->prepare($sql_promotion);
        $stmt_promotion->execute([$fillierePM, $niveauPM, $groupePM]);
        
        // Récupérer l'ID de la promotion insérée
        $idPM = $pdo->lastInsertId();
        
        echo json_encode(['success' => true, 'message' => 'Promotion ajoutée avec succès']);
        
    } catch (PDOException $e) {
        // En cas d'erreur, supprimer la promotion si elle a été créée
        if (isset($idPM)) {
            $pdo->exec("DELETE FROM promotion WHERE idPM = " . $idPM);
        }
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
}
?> 