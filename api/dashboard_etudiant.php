<?php
require_once '../check_auth.php';
requireRole(['etudiant']);
if (session_status() === PHP_SESSION_NONE) session_start();
require_once '../CONNECTIONBD.php';

header('Content-Type: application/json');

// Récupérer l'ID de l'étudiant connecté et sa promotion
$stmt = $pdo->prepare("SELECT e.idETU, e.idPM, u.nom, u.prenom FROM utilisateur u JOIN etudiant e ON u.email = e.emailETU WHERE u.email = ? AND u.role = 'etudiant' LIMIT 1");
$stmt->execute([$_SESSION['user_email']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    echo json_encode(['error' => 'Non connecté']);
    exit;
}
$idETU = $user['idETU'];
$idPM = $user['idPM'];

// Cours du jour
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT s.heureDebutSeance, s.heureFinSeance, c.nomCR, sl.nomSL FROM seance s JOIN cours c ON s.idCR = c.idCR JOIN salle sl ON s.idSL = sl.idSL WHERE s.idPM = ? AND s.dateSeance = ? AND s.statutSeance != 'annulée' ORDER BY s.heureDebutSeance ASC");
$stmt->execute([$idPM, $today]);
$coursJour = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total heures semaine
$monday = date('Y-m-d', strtotime('monday this week'));
$sunday = date('Y-m-d', strtotime('sunday this week'));
$stmt = $pdo->prepare("SELECT SUM(TIMESTAMPDIFF(MINUTE, s.heureDebutSeance, s.heureFinSeance)) as total_minutes FROM seance s WHERE s.idPM = ? AND s.dateSeance BETWEEN ? AND ? AND s.statutSeance != 'annulée'");
$stmt->execute([$idPM, $monday, $sunday]);
$totalMinutes = $stmt->fetchColumn();
$totalHeures = $totalMinutes ? round($totalMinutes / 60, 2) : 0;

// Prochain cours
$stmt = $pdo->prepare("SELECT s.dateSeance, s.heureDebutSeance, s.heureFinSeance, c.nomCR, sl.nomSL FROM seance s JOIN cours c ON s.idCR = c.idCR JOIN salle sl ON s.idSL = sl.idSL WHERE s.idPM = ? AND (s.dateSeance > ? OR (s.dateSeance = ? AND s.heureDebutSeance > ?)) AND s.statutSeance != 'annulée' ORDER BY s.dateSeance ASC, s.heureDebutSeance ASC LIMIT 1");
$stmt->execute([$idPM, $today, $today, date('H:i:s')]);
$prochainCours = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    'coursJour' => $coursJour,
    'totalHeures' => $totalHeures,
    'prochainCours' => $prochainCours
]); 