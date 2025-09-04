<?php
require_once 'CONNECTIONBD.php';
session_start();
if (!isset($_SESSION['user_email'])) {
    header('Location: bienvenue.php');
    exit();
}
// Récupérer les infos actuelles
$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE emailETU = ? LIMIT 1");
$stmt->execute([$_SESSION['user_email']]);
$etudiant = $stmt->fetch(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = $_POST['matricule'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_SESSION['user_email'];
    $groupe = $_POST['groupe'] ?? '';
    $niveau = $_POST['niveau'] ?? '';
    $filiere = $_POST['filiere'] ?? '';
    $sexe = $_POST['sexe'] ?? '';
    $adresse = $_POST['adresse'] ?? '';
    $date = $_POST['date_naissance'] ?? '';
    $tel = '';
    if (!empty($etudiant['telETU'])) {
        $tel = $etudiant['telETU'];
    } else {
        // Récupérer le téléphone depuis utilisateur si vide
        $stmtTel = $pdo->prepare('SELECT telephone FROM utilisateur WHERE email = ? LIMIT 1');
        $stmtTel->execute([$_SESSION['user_email']]);
        $userTel = $stmtTel->fetchColumn();
        $tel = $userTel ?: '';
    }

    // Chercher ou créer la promotion
    $stmtPromo = $pdo->prepare("SELECT idPM FROM promotion WHERE fillierePM = ? AND niveauPM = ? AND groupePM = ? LIMIT 1");
    $stmtPromo->execute([$filiere, $niveau, $groupe]);
    $promotion = $stmtPromo->fetch(PDO::FETCH_ASSOC);
    if ($promotion) {
        $idPM = $promotion['idPM'];
    } else {
        $stmtInsertPromo = $pdo->prepare("INSERT INTO promotion (fillierePM, niveauPM, groupePM) VALUES (?, ?, ?)");
        $stmtInsertPromo->execute([$filiere, $niveau, $groupe]);
        $idPM = $pdo->lastInsertId();
    }

    if ($etudiant) {
        $stmt = $pdo->prepare("UPDATE etudiant SET matriculeETU = ?, nomETU = ?, prenomETU = ?, sexeETU = ?, adresseETU = ?, dateETU = ?, telETU = ?, idPM = ? WHERE emailETU = ?");
        $stmt->execute([$matricule, $nom, $prenom, $sexe, $adresse, $date, $tel, $idPM, $email]);
        $idETU = $etudiant['idETU'];
    } else {
        $stmt = $pdo->prepare("INSERT INTO etudiant (matriculeETU, nomETU, prenomETU, sexeETU, adresseETU, dateETU, telETU, emailETU, idPM) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$matricule, $nom, $prenom, $sexe, $adresse, $date, $tel, $email, $idPM]);
        $idETU = $pdo->lastInsertId();
    }
    // Mettre à jour la table utilisateur avec l'idETU
    $stmt = $pdo->prepare("UPDATE utilisateur SET idETU = ? WHERE email = ?");
    $stmt->execute([$idETU, $email]);
    $_SESSION['welcome_message'] = "<div class='alert alert-success alert-dismissible fade show' role='alert' style='font-size:1.2em; box-shadow:0 4px 16px rgba(40,167,69,0.15);'><i class='fas fa-check-circle'></i> <strong>Bienvenue !</strong> Vos informations ont bien été enregistrées. Profitez pleinement de votre espace étudiant.<button type='button' class='close' data-dismiss='alert' aria-label='Fermer'><span aria-hidden='true'>&times;</span></button></div>";
    header('Location: emploi_temps_etudiant.php');
    exit();
}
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
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h4>Complétez vos informations</h4>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="row">
                                <?php if (empty($etudiant['matriculeETU'])): ?>
                                <div class="col-md-6 mb-3">
                                    <label for="matricule">Matricule</label>
                                    <input type="text" class="form-control" id="matricule" name="matricule" value="" required>
                                </div>
                                <?php endif; ?>
                                <?php if (empty($etudiant['nomETU'])): ?>
                                <div class="col-md-6 mb-3">
                                    <label for="nom">Nom</label>
                                    <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($_SESSION['user_nom'] ?? '') ?>" required>
                                </div>
                                <?php endif; ?>
                                <?php if (empty($etudiant['prenomETU'])): ?>
                                <div class="col-md-6 mb-3">
                                    <label for="prenom">Prénom</label>
                                    <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($_SESSION['user_prenom'] ?? '') ?>" required>
                                </div>
                                <?php endif; ?>
                                <div class="col-md-6 mb-3">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($_SESSION['user_email']) ?>" readonly>
                                </div>
                                <?php if (empty($etudiant['groupe'])): ?>
                                <div class="col-md-6 mb-3">
                                    <label for="groupe">Groupe</label>
                                    <input type="text" class="form-control" id="groupe" name="groupe" list="groupeList" value="" required>
                                    <datalist id="groupeList">
                                        <option value="A">
                                        <option value="B">
                                        <option value="C">
                                        <option value="D">
                                    </datalist>
                                </div>
                                <?php endif; ?>
                                <?php if (empty($etudiant['niveau'])): ?>
                                <div class="col-md-6 mb-3">
                                    <label for="niveau">Niveau</label>
                                    <input type="text" class="form-control" id="niveau" name="niveau" list="niveauList" value="" required>
                                    <datalist id="niveauList">
                                        <option value="L1">
                                        <option value="L2">
                                        <option value="L3">
                                        <option value="M1">
                                        <option value="M2">
                                    </datalist>
                                </div>
                                <?php endif; ?>
                                <?php if (empty($etudiant['filiere'])): ?>
                                <div class="col-md-6 mb-3">
                                    <label for="filiere">Filière</label>
                                    <input type="text" class="form-control" id="filiere" name="filiere" list="filiereList" value="" required>
                                    <datalist id="filiereList">
                                        <option value="Informatique">
                                        <option value="Mathématiques">
                                        <option value="Physique">
                                        <option value="Chimie">
                                    </datalist>
                                </div>
                                <?php endif; ?>
                                <?php // DEBUG TEMPORAIRE
                                // echo '<pre>telETU: '; var_dump($etudiant['telETU']); echo '</pre>'; ?>
                                <?php if (empty($etudiant['adresseETU'])): ?>
                                <div class="col-md-6 mb-3">
                                    <label for="adresse">Adresse</label>
                                    <input type="text" class="form-control" id="adresse" name="adresse" value="" required>
                                </div>
                                <?php endif; ?>
                                <?php if (empty($etudiant['dateETU'])): ?>
                                <div class="col-md-6 mb-3">
                                    <label for="date_naissance">Date de naissance</label>
                                    <input type="date" class="form-control" id="date_naissance" name="date_naissance" value="" required>
                                </div>
                                <?php endif; ?>
                                <?php if (empty($etudiant['sexeETU'])): ?>
                                <div class="col-md-6 mb-3">
                                    <label for="sexe">Sexe</label>
                                    <select class="form-control" id="sexe" name="sexe" required>
                                        <option value="">-- Choisir --</option>
                                        <option value="Masculin">Masculin</option>
                                        <option value="Féminin">Féminin</option>
                                    </select>
                                </div>
                                <?php endif; ?>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Enregistrer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 