<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
	echo json_encode(['success' => false, 'message' => 'Entrée JSON invalide']);
	exit;
}

$id = isset($data['id']) ? (int)$data['id'] : 0;
$code = isset($data['code']) ? trim($data['code']) : '';
$nom = isset($data['nom']) ? trim($data['nom']) : '';
$ufr = isset($data['ufr']) ? trim($data['ufr']) : '';
$chef = isset($data['chef']) ? trim($data['chef']) : '';
$contact = isset($data['contact']) ? trim($data['contact']) : '';
$email = isset($data['email']) ? trim($data['email']) : '';

if (!$id || $code === '' || $nom === '' || $ufr === '' || $chef === '' || $contact === '' || $email === '') {
	echo json_encode(['success' => false, 'message' => 'Champs requis manquants']);
	exit;
}

try {
	$stmt = $pdo->prepare('UPDATE departement SET codeDP = ?, nomDP = ?, ufrDP = ?, chefDP = ?, contactDP = ?, emailDP = ? WHERE idDP = ?');
	$ok = $stmt->execute([$code, $nom, $ufr, $chef, $contact, $email, $id]);
	echo json_encode(['success' => (bool)$ok]);
} catch (PDOException $e) {
	echo json_encode(['success' => false, 'message' => 'Erreur BD: ' . $e->getMessage()]);
} 