<?php
require_once 'check_auth.php';
requireRole(['admin', 'responsable']);
require_once 'CONNECTIONBD.php';

header('Content-Type: application/json');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
	echo json_encode(['success' => false, 'message' => 'Paramètre id invalide']);
	exit;
}

try {
	$stmt = $pdo->prepare('SELECT idDP, codeDP, nomDP, ufrDP, chefDP, contactDP, emailDP FROM departement WHERE idDP = ?');
	$stmt->execute([$id]);
	$row = $stmt->fetch(PDO::FETCH_ASSOC);
	if (!$row) {
		echo json_encode(['success' => false, 'message' => 'Département introuvable']);
		exit;
	}
	echo json_encode([
		'success' => true,
		'id' => (int)$row['idDP'],
		'code' => $row['codeDP'],
		'nom' => $row['nomDP'],
		'ufr' => $row['ufrDP'],
		'chef' => $row['chefDP'],
		'contact' => $row['contactDP'],
		'email' => $row['emailDP']
	]);
} catch (PDOException $e) {
	echo json_encode(['success' => false, 'message' => 'Erreur BD: ' . $e->getMessage()]);
} 