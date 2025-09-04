<?php
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php';

// Vérifier si l'ID est fourni
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'ID non fourni']);
    exit;
}

try {
    // Récupérer les informations de l'étudiant avec sa promotion
    $query = "SELECT e.*, p.fillierePM, p.niveauPM, p.groupePM 
              FROM etudiant e 
              LEFT JOIN promotion p ON e.idPM = p.idPM 
              WHERE e.idETU = :id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id' => $_GET['id']]);
    $etudiant = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($etudiant) {
        // Nettoyer les valeurs null et s'assurer que les champs sont correctement nommés
        $response = [
            'idETU' => $etudiant['idETU'],
            'matriculeETU' => $etudiant['matriculeETU'],
            'nomETU' => $etudiant['nomETU'],
            'prenomETU' => $etudiant['prenomETU'],
            'emailETU' => $etudiant['emailETU'],
            'telETU' => $etudiant['telETU'],
            'adresseETU' => $etudiant['adresseETU'],
            'niveauPM' => $etudiant['niveauPM'],
            'fillierePM' => $etudiant['fillierePM'],
            'groupePM' => $etudiant['groupePM']
        ];

        // Remplacer les valeurs null par des chaînes vides
        foreach ($response as $key => $value) {
            if ($value === null) {
                $response[$key] = '';
            }
        }

        echo json_encode($response);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Étudiant non trouvé']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur lors de la récupération des données: ' . $e->getMessage()]);
}
?>