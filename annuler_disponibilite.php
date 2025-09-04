<?php
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

// Vérifier si la requête est en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Récupérer l'ID de la disponibilité
$id = $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'ID de disponibilité manquant']);
    exit;
}

try {
    // Vérifier que la disponibilité existe
    $stmt = $pdo->prepare("SELECT idDSPES, statutDSPES FROM disponibilite_es WHERE idDSPES = ?");
    $stmt->execute([$id]);
    $disponibilite = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$disponibilite) {
        echo json_encode(['success' => false, 'message' => 'Disponibilité non trouvée']);
        exit;
    }

    // Vérifier si la disponibilité n'est pas déjà annulée
    if ($disponibilite['statutDSPES'] === 'annulé') {
        echo json_encode(['success' => false, 'message' => 'Cette disponibilité est déjà annulée']);
        exit;
    }

    // Mettre à jour le statut à 'annulé'
    $stmt = $pdo->prepare("UPDATE disponibilite_es SET statutDSPES = 'annulé' WHERE idDSPES = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Disponibilité annulée avec succès']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucune modification effectuée']);
    }

} catch (PDOException $e) {
    error_log("Erreur lors de l'annulation de la disponibilité : " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur de base de données']);
}
?> 