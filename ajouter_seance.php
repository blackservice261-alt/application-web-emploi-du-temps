<?php
require_once __DIR__ . '/CONNECTIONBD.php';

// Récupération des données pour modification si besoin
$idSeance = $_GET['id_seance'] ?? $_POST['id_seance'] ?? null;
$promotion = $_POST['promotion'] ?? $_GET['promotion'] ?? '';
$jour = $_POST['jour'] ?? $_GET['jour'] ?? '';
$horaire = $_POST['horaire'] ?? $_GET['horaire'] ?? '';
$nomCours = '';
$salle = '';
$enseignant = '';

if ($idSeance) {
    $stmt = $pdo->prepare("SELECT * FROM seance WHERE idSeance = ?");
    $stmt->execute([$idSeance]);
    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $promotion = $row['idPM'];
        $jour = $row['dateSeance'];
        $horaire = $row['heureDebutSeance'] . '-' . $row['heureFinSeance'];
        $nomCours = $row['idCR'];
        $salle = $row['idSL'];
        $enseignant = $row['idES'];
    }
}

$date = $_POST['date'] ?? $_GET['date'] ?? '';
list($heureDebut, $heureFin) = $horaire ? explode('-', $horaire) : ['', ''];

// Recherche des enseignants disponibles
$enseignants = [];
if ($jour && $heureDebut && $heureFin) {
    $sql = "SELECT e.idES, CONCAT(e.nomES, ' ', e.prenomES) AS nomComplet FROM enseignant e
            INNER JOIN disponibilite_es d ON d.idES = e.idES
            WHERE d.JOURDSPES = ? AND d.heureDebutDSPES <= ? AND d.heureFinDSPES >= ? AND d.statutDSPES = 'disponible'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$jour, $heureDebut, $heureFin]);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $enseignants[] = $row;
    }
}

// Recherche des salles disponibles
$salles = [];
if ($jour && $heureDebut && $heureFin) {
    $sql = "SELECT s.idSL, s.nomSL FROM salle s
            INNER JOIN disponibilite_slt d ON d.idSL = s.idSL
            WHERE d.jourDSPSLT = ? AND d.heureDebutDSPSLT <= ? AND d.heureFinDSPSLT >= ? AND d.statutDSPSLT = 'disponible'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$jour, $heureDebut, $heureFin]);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $salles[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer'])) {
    $promotion = $_POST['promotion'];
    $jour = $_POST['jour'];
    $horaire = $_POST['horaire'];
    $nomCours = $_POST['nom_cours'];
    $salle = $_POST['salle'];
    $enseignant = $_POST['enseignant'];
    list($heureDebut, $heureFin) = explode('-', $horaire);
    if ($idSeance) {
        // Modification
        $stmt = $pdo->prepare("UPDATE seance SET idCR=?, idSL=?, idES=?, dateSeance=?, heureDebutSeance=?, heureFinSeance=? WHERE idSeance=?");
        $stmt->execute([$nomCours, $salle, $enseignant, $jour, $heureDebut, $heureFin, $idSeance]);
    } else {
        // Ajout
        $stmt = $pdo->prepare("INSERT INTO seance (idPM, idCR, idSL, idES, dateSeance, heureDebutSeance, heureFinSeance) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$promotion, $nomCours, $salle, $enseignant, $jour, $heureDebut, $heureFin]);
    }
    header('Location: emploi_de_temps.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ajouter/Modifier Séance</title>
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h3><?php echo $idSeance ? 'Modifier' : 'Ajouter'; ?> une séance</h3>
        <form method="POST" action="">
            <input type="hidden" name="promotion" value="<?php echo htmlspecialchars($promotion); ?>">
            <input type="hidden" name="jour" value="<?php echo htmlspecialchars($jour); ?>">
            <input type="hidden" name="horaire" value="<?php echo htmlspecialchars($horaire); ?>">
            <?php if ($idSeance) echo '<input type="hidden" name="id_seance" value="'.htmlspecialchars($idSeance).'">'; ?>
            <div class="form-group">
                <label>Promotion</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($promotion); ?>" readonly>
            </div>
            <div class="form-group">
                <label>Jour</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($jour); ?>" readonly>
            </div>
            <div class="form-group">
                <label>Horaire</label>
                <input type="text" class="form-control" value="<?php echo htmlspecialchars($horaire); ?>" readonly>
            </div>
            <div class="form-group">
                <label>Nom du cours</label>
                <input type="text" name="nom_cours" class="form-control" value="<?php echo htmlspecialchars($nomCours); ?>" required>
            </div>
            <div class="form-group">
                <label>Salle</label>
                <?php if (empty($salles)) { ?>
                    <input type="text" class="form-control" value="Aucune salle disponible pour cette période" readonly>
                <?php } else { ?>
                    <select name="salle" class="form-control" required>
                        <option value="">Choisir une salle</option>
                        <?php foreach ($salles as $sl) {
                            $selected = ($sl['nomSL'] == $salle) ? 'selected' : '';
                            echo "<option value='".htmlspecialchars($sl['nomSL'])."' $selected>".htmlspecialchars($sl['nomSL'])."</option>";
                        } ?>
                    </select>
                <?php } ?>
            </div>
            <div class="form-group">
                <label>Enseignant</label>
                <?php if (empty($enseignants)) { ?>
                    <input type="text" class="form-control" value="Aucun enseignant disponible pour cette période" readonly>
                <?php } else { ?>
                    <select name="enseignant" class="form-control" required>
                        <option value="">Choisir un enseignant</option>
                        <?php foreach ($enseignants as $es) {
                            $selected = ($es['nomComplet'] == $enseignant) ? 'selected' : '';
                            echo "<option value='".htmlspecialchars($es['nomComplet'])."' $selected>".htmlspecialchars($es['nomComplet'])."</option>";
                        } ?>
                    </select>
                <?php } ?>
            </div>
            <button type="submit" name="enregistrer" class="btn btn-success" <?php if (empty($salles) || empty($enseignants)) echo 'disabled'; ?>>Enregistrer</button>
            <a href="emploi_de_temps.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html> 