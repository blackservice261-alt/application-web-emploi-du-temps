<?php
require_once __DIR__ . '/CONNECTIONBD.php';

// Vérification des champs obligatoires
if (!isset($_POST['cours'], $_POST['enseignant'], $_POST['salle'], $_POST['jour'], $_POST['heure'])) {
    http_response_code(400);
    echo 'Paramètres manquants.';
    exit;
}

$cours = $_POST['cours'];
$enseignant = $_POST['enseignant'];
$salle = $_POST['salle'];
$equipements = isset($_POST['equipements']) ? $_POST['equipements'] : [];
$jour = $_POST['jour'];
$heure = $_POST['heure'];

try {
    // Récupérer les IDs nécessaires
    $idCR = $pdo->prepare("SELECT idCR FROM cours WHERE nom_cours = ? LIMIT 1");
    $idCR->execute([$cours]);
    $idCR = $idCR->fetchColumn();
    $idES = $pdo->prepare("SELECT idES FROM enseignant WHERE nom_enseignant = ? LIMIT 1");
    $idES->execute([$enseignant]);
    $idES = $idES->fetchColumn();
    $idSL = $pdo->prepare("SELECT idSL FROM salle WHERE nom_salle = ? LIMIT 1");
    $idSL->execute([$salle]);
    $idSL = $idSL->fetchColumn();
    if (!$idCR || !$idES || !$idSL) {
        echo 'Erreur : cours, enseignant ou salle introuvable.';
        exit;
    }
    // Calculer la date de la prochaine occurrence du jour sélectionné
    $jours = ['Lundi'=>1,'Mardi'=>2,'Mercredi'=>3,'Jeudi'=>4,'Vendredi'=>5,'Samedi'=>6,'Dimanche'=>7];
    $today = date('N');
    $target = $jours[$jour];
    $daysToAdd = ($target - $today + 7) % 7;
    $dateSeance = date('Y-m-d', strtotime("+{$daysToAdd} days"));
    // Découper l'heure
    $heures = explode('-', $heure);
    $heureDebut = $heures[0];
    $heureFin = $heures[1];
    // Insérer la séance temporaire
    $stmt = $pdo->prepare("INSERT INTO seance_temporaire (idCR, idES, idSL, dateSeance, heureDebutSeance, heureFinSeance, idPM) VALUES (?, ?, ?, ?, ?, ?, 1)");
    $stmt->execute([$idCR, $idES, $idSL, $dateSeance, $heureDebut, $heureFin]);
    // Gérer les équipements (à adapter selon la structure de la table de liaison)
    // ...
    echo 'Séance temporaire ajoutée !';
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Erreur : ' . $e->getMessage();
} 