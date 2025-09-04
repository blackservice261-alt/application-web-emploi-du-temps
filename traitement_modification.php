<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'CONNECTIONBD.php';
header('Content-Type: application/json');

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $idDSPES = $_POST['id'];
        $idES = $_POST['id_enseignant'];
        $idCR = $_POST['id_cours'];
        $idPM = $_POST['id_promotion'];
        $date = $_POST['date_debut'];
        $jour = $_POST['jour'];
        $heureDebut = $_POST['heure_debut'];
        $heureFin = $_POST['heure_fin'];

        // Gérer l'enseignant (existant ou nouveau)
        if (empty($idES)) {
            $enseignantText = trim($_POST['enseignant_text']);
            if (!empty($enseignantText)) {
                $parts = explode(' ', $enseignantText);
                $nomES = array_pop($parts);
                $prenomES = implode(' ', $parts);

                $stmt = $pdo->prepare("SELECT idES FROM enseignant WHERE nomES = :nomES AND prenomES = :prenomES");
                $stmt->execute(['nomES' => $nomES, 'prenomES' => $prenomES]);
                $existingEnseignant = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existingEnseignant) {
                    $idES = $existingEnseignant['idES'];
                } else {
                    $stmt = $pdo->prepare("INSERT INTO enseignant (nomES, prenomES) VALUES (:nomES, :prenomES)");
                    $stmt->execute(['nomES' => $nomES, 'prenomES' => $prenomES]);
                    $idES = $pdo->lastInsertId();
                }
            } else {
                throw new Exception("Le champ enseignant est requis.");
            }
        }

        // Gérer le cours (existant ou nouveau)
        if (empty($idCR)) {
            $coursText = trim($_POST['cours_text']);
            if (!empty($coursText)) {
                $matches = [];
                if (preg_match('/^(.+?)\s*\(([^)]+)\)$/', $coursText, $matches)) {
                    $nomCR = trim($matches[1]);
                    $typeCR = trim($matches[2]);
                } else {
                    $nomCR = $coursText;
                    $typeCR = 'Non spécifié';
                }

                $stmt = $pdo->prepare("SELECT idCR FROM cours WHERE nomCR = :nomCR AND typeCR = :typeCR");
                $stmt->execute(['nomCR' => $nomCR, 'typeCR' => $typeCR]);
                $existingCours = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existingCours) {
                    $idCR = $existingCours['idCR'];
                } else {
                    $stmt = $pdo->prepare("INSERT INTO cours (nomCR, typeCR) VALUES (:nomCR, :typeCR)");
                    $stmt->execute(['nomCR' => $nomCR, 'typeCR' => $typeCR]);
                    $idCR = $pdo->lastInsertId();
                }
            } else {
                throw new Exception("Le champ cours est requis.");
            }
        }

        // Gérer la promotion (existant ou nouvelle)
        if (empty($idPM)) {
            $promotionText = trim($_POST['promotion_text']);
            if (!empty($promotionText)) {
                $parts = explode(' - ', $promotionText);
                $fillierePM = $parts[0] ?? '';
                $niveauPM = $parts[1] ?? '';
                $groupePM = $parts[2] ?? '';

                $stmt = $pdo->prepare("SELECT idPM FROM promotion WHERE fillierePM = :fillierePM AND niveauPM = :niveauPM AND groupePM = :groupePM");
                $stmt->execute(['fillierePM' => $fillierePM, 'niveauPM' => $niveauPM, 'groupePM' => $groupePM]);
                $existingPromotion = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existingPromotion) {
                    $idPM = $existingPromotion['idPM'];
                } else {
                    $stmt = $pdo->prepare("INSERT INTO promotion (fillierePM, niveauPM, groupePM) VALUES (:fillierePM, :niveauPM, :groupePM)");
                    $stmt->execute(['fillierePM' => $fillierePM, 'niveauPM' => $niveauPM, 'groupePM' => $groupePM]);
                    $idPM = $pdo->lastInsertId();
                }
            } else {
                throw new Exception("Le champ filière est requis.");
            }
        }

        // Mettre à jour la disponibilité
        $stmt = $pdo->prepare("
            UPDATE disponibilite_es 
            SET idES = :idES,
                idCR = :idCR,
                idPM = :idPM,
                dateDSPES = :date,
                JOURDSPES = :jour,
                heureDebutDSPES = :heureDebut,
                heureFinDSPES = :heureFin
            WHERE idDSPES = :idDSPES
        ");

        $stmt->execute([
            ':idES' => $idES,
            ':idCR' => $idCR,
            ':idPM' => $idPM,
            ':date' => $date,
            ':jour' => $jour,
            ':heureDebut' => $heureDebut,
            ':heureFin' => $heureFin,
            ':idDSPES' => $idDSPES
        ]);

        // Rediriger vers la page principale avec un message de succès
        header("Location: Listesdisponibilite2.php?success=1");
        exit();

    } catch (PDOException $e) {
        // En cas d'erreur, rediriger avec un message d'erreur
        header("Location: Listesdisponibilite2.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    // Si la méthode n'est pas POST, rediriger vers la page principale
    header("Location: Listesdisponibilite2.php");
    exit();
}
?> 