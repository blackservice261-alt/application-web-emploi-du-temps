<?php
require_once 'check_auth.php';
// Seuls les administrateurs et responsables peuvent accéder à cette page
requireRole(['admin', 'responsable']);
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php';

if (!isset($_POST['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'ID non fourni']);
    exit;
}

try {
    // Vérifier si la promotion est utilisée dans des disponibilités
    $check_sql = "SELECT COUNT(*) FROM disponibilite_es WHERE idPM = ?";
    $check_stmt = $pdo->prepare($check_sql);
    $check_stmt->execute([$_POST['id']]);
    
    if ($check_stmt->fetchColumn() > 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Impossible de supprimer cette promotion car elle est utilisée dans des disponibilités']);
        exit;
    }
    
    // Vérifier si la promotion a des étudiants
    $check_sql = "SELECT COUNT(*) FROM etudiant WHERE idPM = ?";
    $check_stmt = $pdo->prepare($check_sql);
    $check_stmt->execute([$_POST['id']]);
    
    if ($check_stmt->fetchColumn() > 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Impossible de supprimer cette promotion car elle a des étudiants']);
            exit;
        }
        
    $sql = "DELETE FROM promotion WHERE idPM = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['id']]);
        
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Promotion supprimée avec succès']);
        } else {
        http_response_code(404);
        echo json_encode(['error' => 'Promotion non trouvée']);
        }
    } catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur lors de la suppression: ' . $e->getMessage()]);
}
?> 