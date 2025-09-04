<?php
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}
$step = $_POST['step'] ?? '';
$identifier = $_POST['identifier'] ?? '';
if ($step === 'verify') {
    if (!$identifier) {
        echo json_encode(['success' => false, 'message' => 'Identifiant requis.']);
        exit;
    }
    $stmt = $pdo->prepare('SELECT idUtilisateur FROM utilisateur WHERE email = :email OR telephone = :telephone LIMIT 1');
    $stmt->execute([':email' => $identifier, ':telephone' => $identifier]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Aucun utilisateur trouvé.']);
    }
    exit;
}
if ($step === 'reset') {
    $newPassword = $_POST['new_password'] ?? '';
    if (!$identifier || !$newPassword) {
        echo json_encode(['success' => false, 'message' => 'Champs manquants.']);
        exit;
    }
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE utilisateur SET motDePasse = :mdp WHERE email = :email OR telephone = :telephone');
    $stmt->execute([':mdp' => $hash, ':email' => $identifier, ':telephone' => $identifier]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Mot de passe réinitialisé avec succès.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour.']);
    }
    exit;
}
echo json_encode(['success' => false, 'message' => 'Requête invalide.']); 