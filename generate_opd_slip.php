<?php
session_start();
include 'config.php';
require_once('tcpdf/tcpdf.php'); // Adjust path

$appt_id = $_GET['id'] ?? 0;
$mode = $_GET['mode'] ?? 'view'; // 'view' or 'download'

// Get appointment details
$stmt = $pdo->prepare("
    SELECT a.*, u.name as patient_name, u.age, u.phone, 
           h.name as hospital_name, h.address, h.phone as hospital_phone, h.specialty as hospital_specialty
    FROM appointments a
    JOIN users u ON a.user_id = u.id
    JOIN hospitals h ON a.hospital_id = h.id
    WHERE a.id = ? AND a.user_id = ?
");
$stmt->execute([$appt_id, $_SESSION['user_id']]);
$data = $stmt->fetch();

if (!$data) { die("Invalid appointment"); }

// Create PDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator('MediCare+');
$pdf->SetAuthor('MediCare+ Hospital');
$pdf->SetTitle('OPD Slip - ' . $data['patient_name']);

// Remove default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

$pdf->AddPage();

// Header
$pdf->SetFont('helvetica', 'B', 24);
$pdf->SetTextColor(20, 184, 166); // Teal
$pdf->Cell(0, 15, $data['hospital_name'], 0, 1, '
