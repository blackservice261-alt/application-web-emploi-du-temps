<?php
require_once 'CONNECTIONBD.php';
header('Content-Type: application/json; charset=utf-8');
$idSL = $_GET['idSL'] ?? $_POST['idSL'] ?? null;
$result = [];
if ($idSL) {
    try {
        $sql = "SELECT idEQ, nomEQ, etatEQ, typeEQ FROM equipement WHERE idSL = ? ORDER BY nomEQ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idSL]);
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = [
                'idEQ' => $row['idEQ'],
                'nomEQ' => $row['nomEQ'],
                'etatEQ' => $row['etatEQ'],
                'typeEQ' => $row['typeEQ']
            ];
        }
    } catch (Exception $e) {
        $result = [];
    }
}
echo json_encode($result);
?> 