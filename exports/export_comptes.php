<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once dirname(__DIR__) . '/CONNECTIONBD.php';
require_once dirname(__DIR__) . '/vendor/autoload.php';

$type = isset($_GET['type']) ? strtolower($_GET['type']) : 'excel';

// Récupérer les comptes
$sql = "SELECT nom, prenom, email, role, statut, date_creation, dernier_acces, telephone, description FROM utilisateur";
$result = $conn->query($sql);
$comptes = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $comptes[] = $row;
    }
}

$headers = ['Nom', 'Prénom', 'Email', 'Type de Compte', 'Statut', 'Date de Création', 'Dernière Connexion', 'Contact', 'Description'];

if ($type === 'pdf') {
    // --- Export PDF ---
    if (!class_exists('FPDF')) {
        require_once(dirname(__DIR__) . '/vendor/setasign/fpdf/fpdf.php');
    }
    class PDF extends FPDF {
        public $headers;
        public $widths;
        function Header() {
            $this->SetFont('Arial','B',14);
            $this->Cell(0,10,'Export Comptes',0,1,'C');
            $this->Ln(2);
            $this->SetFont('Arial','B',10);
            $this->SetFillColor(220,220,220);
            for($i=0;$i<count($this->headers);$i++)
                $this->Cell($this->widths[$i],7,$this->headers[$i],1,0,'C',true);
            $this->Ln();
        }
        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Arial','I',8);
            $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
        }
    }
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="comptes_export.pdf"');
    header('Cache-Control: max-age=0');
    $pdf = new PDF('L','mm','A4');
    $pdf->headers = $headers;
    $pdf->widths = [22, 22, 38, 18, 15, 22, 28, 22, 35];
    $pdf->AddPage();
    $pdf->SetFont('Arial','',9);
    foreach ($comptes as $row) {
        $pdf->Cell($pdf->widths[0],6,$row['nom'],1);
        $pdf->Cell($pdf->widths[1],6,$row['prenom'],1);
        $pdf->Cell($pdf->widths[2],6,$row['email'],1);
        $pdf->Cell($pdf->widths[3],6,ucfirst($row['role']),1);
        $pdf->Cell($pdf->widths[4],6,ucfirst($row['statut']),1);
        $pdf->Cell($pdf->widths[5],6,$row['date_creation'],1);
        $pdf->Cell($pdf->widths[6],6,$row['dernier_acces'],1);
        $pdf->Cell($pdf->widths[7],6,$row['telephone'],1);
        $pdf->Cell($pdf->widths[8],6,mb_substr($row['description'],0,30),1);
        $pdf->Ln();
    }
    $pdf->Output('D', 'comptes_export.pdf');
    exit;
} else {
    // --- Export Excel ---
    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="comptes_export.xlsx"');
    header('Cache-Control: max-age=0');
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->fromArray($headers, NULL, 'A1');
    $rowNum = 2;
    foreach ($comptes as $row) {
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
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
} 