<?php
require_once 'CONNECTIONBD.php';
session_start();
if (!isset($_SESSION['user_email'])) {
    header('Location: bienvenue.php');
    exit();
}
// Récupérer les infos actuelles
$stmt = $pdo->prepare("SELECT * FROM enseignant WHERE emailES = ? LIMIT 1");
$stmt->execute([$_SESSION['user_email']]);
$enseignant = $stmt->fetch(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = $_POST['matricule'] ?? '';
    $grade = $_POST['grade'] ?? '';
    $tel = '';
    if (!empty($enseignant['telES'])) {
        $tel = $enseignant['telES'];
    } else {
        // Récupérer le téléphone depuis utilisateur si vide
        $stmtTel = $pdo->prepare('SELECT telephone FROM utilisateur WHERE email = ? LIMIT 1');
        $stmtTel->execute([$_SESSION['user_email']]);
        $userTel = $stmtTel->fetchColumn();
        $tel = $userTel ?: '';
    }
    if ($enseignant) {
        $stmt = $pdo->prepare("UPDATE enseignant SET matriculeES = ?, gradeES = ?, telES = ? WHERE emailES = ?");
        $stmt->execute([$matricule, $grade, $tel, $_SESSION['user_email']]);
        $idES = $enseignant['idES'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO enseignant (matriculeES, gradeES, emailES, nomES, prenomES, telES) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $matricule,
            $grade,
            $_SESSION['user_email'],
            $_SESSION['user_nom'] ?? '',
            $_SESSION['user_prenom'] ?? '',
            $tel
        ]);
        $idES = $pdo->lastInsertId();
    }
    // Mettre à jour la table utilisateur avec l'idES
    $stmt = $pdo->prepare("UPDATE utilisateur SET idES = ? WHERE email = ?");
    $stmt->execute([$idES, $_SESSION['user_email']]);
    $_SESSION['welcome_message'] = "<div class='alert alert-success alert-dismissible fade show' role='alert' style='font-size:1.2em; box-shadow:0 4px 16px rgba(40,167,69,0.15);'><i class='fas fa-check-circle'></i> <strong>Bienvenue !</strong> Vos informations ont bien été enregistrées. Profitez pleinement de votre espace enseignant.<button type='button' class='close' data-dismiss='alert' aria-label='Fermer'><span aria-hidden='true'>&times;</span></button></div>";
    header('Location: emploi_temps_enseignant.php');
    exit();
}
$grades = [
    'Assistant',
    'Maître-Assistant',
    'Maître de Conférences',
    'Professeur',
    'Docteur',
    'Chargé de Cours',
    'Vacataire',
    'Autre'
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Compléter vos informations</title>
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h4>Complétez vos informations</h4>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <?php if (empty($enseignant['matriculeES'])): ?>
                            <div class="form-group mb-3">
                                <label for="matricule">Matricule</label>
                                <input type="text" class="form-control" id="matricule" name="matricule" value="" required>
                            </div>
                            <?php endif; ?>
                            <?php if (empty($enseignant['gradeES'])): ?>
                            <div class="form-group mb-3">
                                <label for="grade">Grade</label>
                                <select class="form-control" id="grade" name="grade" required>
                                    <option value="">-- Sélectionner --</option>
                                    <?php foreach ($grades as $g): ?>
                                        <option value="<?= htmlspecialchars($g) ?>"><?= htmlspecialchars($g) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php endif; ?>
                            <button type="submit" class="btn btn-success w-100">Enregistrer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 