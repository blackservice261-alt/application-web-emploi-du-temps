<?php
require 'CONNECTIONBD.php';
require_once('vendor/autoload.php');
if (!class_exists('FPDF')) {
    require_once('vendor/setasign/fpdf/fpdf.php');
}

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10,'Export Comptes',0,1,'C');
        $this->Ln(2);
        $this->SetFont('Arial','B',10);
        $this->SetFillColor(220,220,220);
        $headers = ['Nom', 'Prénom', 'Email', 'Type', 'Statut', 'Création', 'Dernière Connexion', 'Contact', 'Description'];
        $widths = [22, 22, 38, 18, 15, 22, 28, 22, 35];
        for($i=0;$i<count($headers);$i++)
            $this->Cell($widths[$i],7,$headers[$i],1,0,'C',true);
        $this->Ln();
    }
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
    }
}

$pdf = new PDF('L','mm','A4');
$pdf->AddPage();
$pdf->SetFont('Arial','',9);

$sql = "SELECT nom, prenom, email, role, statut, date_creation, dernier_acces, telephone, description FROM utilisateur";
$result = $conn->query($sql);
$widths = [22, 22, 38, 18, 15, 22, 28, 22, 35];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell($widths[0],6,$row['nom'],1);
        $pdf->Cell($widths[1],6,$row['prenom'],1);
        $pdf->Cell($widths[2],6,$row['email'],1);
        $pdf->Cell($widths[3],6,ucfirst($row['role']),1);
        $pdf->Cell($widths[4],6,ucfirst($row['statut']),1);
        $pdf->Cell($widths[5],6,$row['date_creation'],1);
        $pdf->Cell($widths[6],6,$row['dernier_acces'],1);
        $pdf->Cell($widths[7],6,$row['telephone'],1);
        $pdf->Cell($widths[8],6,mb_substr($row['description'],0,30),1);
        $pdf->Ln();
    }
}
$pdf->Output('D', 'comptes_export.pdf');
exit; 