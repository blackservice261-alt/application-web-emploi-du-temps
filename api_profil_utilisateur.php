<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

echo json_encode([
    'success' => true,
    'data' => [
        'nom' => $_SESSION['user_nom'] ?? '',
        'prenom' => $_SESSION['user_prenom'] ?? '',
        'email' => $_SESSION['user_email'] ?? '',
        'telephone' => $_SESSION['user_telephone'] ?? '',
        'role' => $_SESSION['user_role'] ?? '',
        // 'photo' => ... // Ajoute ici si tu as une photo en session ou en BDD
    ]
]); 