<?php
require 'CONNECTIONBD.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="comptes_export.xlsx"');
header('Cache-Control: max-age=0');

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// En-têtes
$headers = ['Nom', 'Prénom', 'Email', 'Type de Compte', 'Statut', 'Date de Création', 'Dernière Connexion', 'Contact', 'Description'];
$sheet->fromArray($headers, NULL, 'A1');

// Récupérer les comptes
$sql = "SELECT nom, prenom, email, role, statut, date_creation, dernier_acces, telephone, description FROM utilisateur";
$result = $conn->query($sql);
$rowNum = 2;
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $sheet->setCellValue('A'.$rowNum, $row['nom']);
        $sheet->setCellValue('B'.$rowNum, $row['prenom']);
        $sheet->setCellValue('C'.$rowNum, $row['email']);
        $sheet->setCellValue('D'.$rowNum, ucfirst($row['role']));
        $sheet->setCellValue('E'.$rowNum, ucfirst($row['statut']));
        $sheet->setCellValue('F'.$rowNum, $row['date_creation']);
        $sheet->setCellValue('G'.$rowNum, $row['dernier_acces']);
        $sheet->setCellValue('H'.$rowNum, $row['telephone']);
        $sheet->setCellValue('I'.$rowNum, $row['description']);
        $rowNum++;
    }
}

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit; 