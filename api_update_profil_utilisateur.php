<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
require_once 'CONNECTIONBD.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non connecté']);
    exit;
}

$id = $_SESSION['user_id'];
$fields = [];
$params = [':id' => $id];

if (isset($_POST['nom'])) {
    $fields[] = 'nom = :nom';
    $params[':nom'] = $_POST['nom'];
    $_SESSION['user_nom'] = $_POST['nom'];
}
if (isset($_POST['prenom'])) {
    $fields[] = 'prenom = :prenom';
    $params[':prenom'] = $_POST['prenom'];
    $_SESSION['user_prenom'] = $_POST['prenom'];
}
if (isset($_POST['email'])) {
    $fields[] = 'email = :email';
    $params[':email'] = $_POST['email'];
    $_SESSION['user_email'] = $_POST['email'];
}
if (isset($_POST['telephone'])) {
    $fields[] = 'telephone = :telephone';
    $params[':telephone'] = $_POST['telephone'];
    $_SESSION['user_telephone'] = $_POST['telephone'];
}

// Après la gestion des champs utilisateur :
// Ajout gestion étudiant/enseignant
$role = null;
$idETU = null;
$idES = null;
$stmtRole = $pdo->prepare('SELECT role, idETU, idES FROM utilisateur WHERE idUtilisateur = ?');
$stmtRole->execute([$id]);
if ($row = $stmtRole->fetch(PDO::FETCH_ASSOC)) {
    $role = $row['role'];
    $idETU = $row['idETU'];
    $idES = $row['idES'];
}

$fieldsEtu = [];
$paramsEtu = [];
$fieldsEns = [];
$paramsEns = [];

if ($role === 'etudiant' && $idETU) {
    if (isset($_POST['matriculeETU'])) {
        $fieldsEtu[] = 'matriculeETU = :matriculeETU';
        $paramsEtu[':matriculeETU'] = $_POST['matriculeETU'];
    }
    if (isset($_POST['dateETU'])) {
        $fieldsEtu[] = 'dateETU = :dateETU';
        $paramsEtu[':dateETU'] = $_POST['dateETU'];
    }
    if (isset($_POST['adresseETU'])) {
        $fieldsEtu[] = 'adresseETU = :adresseETU';
        $paramsEtu[':adresseETU'] = $_POST['adresseETU'];
    }
    if (isset($_POST['sexeETU'])) {
        $fieldsEtu[] = 'sexeETU = :sexeETU';
        $paramsEtu[':sexeETU'] = $_POST['sexeETU'];
    }
    if (isset($_POST['emailETU'])) {
        $fieldsEtu[] = 'emailETU = :emailETU';
        $paramsEtu[':emailETU'] = $_POST['emailETU'];
    }
    if (isset($_POST['telETU'])) {
        $fieldsEtu[] = 'telETU = :telETU';
        $paramsEtu[':telETU'] = $_POST['telETU'];
    }
    // Gestion de la promotion (filierePM, niveauPM, groupePM)
    if (isset($_POST['fillierePM']) && isset($_POST['niveauPM']) && isset($_POST['groupePM'])) {
        $fillierePM = trim($_POST['fillierePM']);
        $niveauPM = trim($_POST['niveauPM']);
        $groupePM = trim($_POST['groupePM']);
        // Chercher une promotion existante
        $stmtPromo = $pdo->prepare('SELECT idPM FROM promotion WHERE fillierePM = ? AND niveauPM = ? AND groupePM = ? LIMIT 1');
        $stmtPromo->execute([$fillierePM, $niveauPM, $groupePM]);
        $promo = $stmtPromo->fetch(PDO::FETCH_ASSOC);
        if ($promo && $promo['idPM']) {
            $idPM = $promo['idPM'];
        } else {
            // Créer la promotion
            $stmtInsertPromo = $pdo->prepare('INSERT INTO promotion (fillierePM, niveauPM, groupePM, idEPLTPS, idDP) VALUES (?, ?, ?, 0, 0)');
            $stmtInsertPromo->execute([$fillierePM, $niveauPM, $groupePM]);
            $idPM = $pdo->lastInsertId();
        }
        // Mettre à jour l'étudiant avec le nouvel idPM
        $fieldsEtu[] = 'idPM = :idPM';
        $paramsEtu[':idPM'] = $idPM;
    }
}
if ($role === 'enseignant' && $idES) {
    if (isset($_POST['matriculeES'])) {
        $fieldsEns[] = 'matriculeES = :matriculeES';
        $paramsEns[':matriculeES'] = $_POST['matriculeES'];
    }
    if (isset($_POST['gradeES'])) {
        $fieldsEns[] = 'gradeES = :gradeES';
        $paramsEns[':gradeES'] = $_POST['gradeES'];
    }
    if (isset($_POST['emailES'])) {
        $fieldsEns[] = 'emailES = :emailES';
        $paramsEns[':emailES'] = $_POST['emailES'];
    }
    if (isset($_POST['telES'])) {
        $fieldsEns[] = 'telES = :telES';
        $paramsEns[':telES'] = $_POST['telES'];
    }
}

$success = false;

if (count($fields) > 0) {
    $sql = "UPDATE utilisateur SET " . implode(', ', $fields) . " WHERE idUtilisateur = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $success = true;
}
if ($role === 'etudiant' && $idETU && count($fieldsEtu) > 0) {
    $sqlEtu = "UPDATE etudiant SET " . implode(', ', $fieldsEtu) . " WHERE idETU = :idETU";
    $paramsEtu[':idETU'] = $idETU;
    $stmtEtu = $pdo->prepare($sqlEtu);
    $stmtEtu->execute($paramsEtu);
    $success = true;
}
if ($role === 'enseignant' && $idES && count($fieldsEns) > 0) {
    $sqlEns = "UPDATE enseignant SET " . implode(', ', $fieldsEns) . " WHERE idES = :idES";
    $paramsEns[':idES'] = $idES;
    $stmtEns = $pdo->prepare($sqlEns);
    $stmtEns->execute($paramsEns);
    $success = true;
}

// Gestion upload photo de profil
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['photo'];
    $maxSize = 2 * 1024 * 1024; // 2 Mo
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($mimeType, $allowedTypes) || !in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
        echo json_encode(['success' => false, 'error' => "Veuillez sélectionner une image au format JPG, PNG, GIF ou WebP, de moins de 2 Mo."]);
        exit;
    }
    if ($file['size'] > $maxSize) {
        echo json_encode(['success' => false, 'error' => "L'image ne doit pas dépasser 2 Mo. Veuillez choisir une image plus légère."]);
        exit;
    }
    $imageData = file_get_contents($file['tmp_name']);
    if ($imageData === false) {
        error_log('Erreur file_get_contents sur upload photo');
        echo json_encode(['success' => false, 'error' => "Une erreur est survenue lors de la lecture de votre image. Veuillez réessayer."]);
        exit;
    }
    try {
        $sqlImg = "UPDATE utilisateur SET IMAGE = :img WHERE idUtilisateur = :id";
        $stmtImg = $pdo->prepare($sqlImg);
        $stmtImg->execute([':img' => $imageData, ':id' => $id]);
        $success = true;
    } catch (Exception $e) {
        error_log('Erreur SQL photo profil: ' . $e->getMessage());
        echo json_encode(['success' => false, 'error' => "Une erreur est survenue lors de l'enregistrement de votre photo. Veuillez réessayer plus tard."]);
        exit;
    }
}

// Gestion du changement de mot de passe
if (
    isset($_POST['ancien_mot_de_passe']) && !empty($_POST['ancien_mot_de_passe']) &&
    isset($_POST['nouveau_mot_de_passe']) && !empty($_POST['nouveau_mot_de_passe']) &&
    isset($_POST['confirmer_mot_de_passe']) && !empty($_POST['confirmer_mot_de_passe'])
) {
    if ($_POST['nouveau_mot_de_passe'] !== $_POST['confirmer_mot_de_passe']) {
        echo json_encode(['success' => false, 'error' => 'Les nouveaux mots de passe ne correspondent pas']);
        exit;
    }
    // Vérifier l'ancien mot de passe
    $stmtCheck = $pdo->prepare('SELECT motDePasse FROM utilisateur WHERE idUtilisateur = ?');
    $stmtCheck->execute([$id]);
    $user = $stmtCheck->fetch(PDO::FETCH_ASSOC);
    if (!$user || !password_verify($_POST['ancien_mot_de_passe'], $user['motDePasse'])) {
        echo json_encode(['success' => false, 'error' => "L'ancien mot de passe est incorrect"]);
        exit;
    }
    // Hasher et mettre à jour le nouveau mot de passe
    $nouveauHash = password_hash($_POST['nouveau_mot_de_passe'], PASSWORD_DEFAULT);
    $stmtUpdate = $pdo->prepare('UPDATE utilisateur SET motDePasse = :mdp WHERE idUtilisateur = :id');
    $stmtUpdate->execute([':mdp' => $nouveauHash, ':id' => $id]);
    echo json_encode(['success' => true]);
    exit;
}

if ($success) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Aucune donnée à mettre à jour']);
} 