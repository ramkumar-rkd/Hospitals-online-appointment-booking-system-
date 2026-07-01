<?php
session_start();
require('fpdf/fpdf.php'); 
include 'db_connect.php';

if (isset($_GET['id'])) {
    $appointment_id = $_GET['id'];

    try {
        
        $sql = "SELECT * FROM appointments WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$appointment_id]);
        $app = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$app) { die("Appointment not found!"); }

        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->SetFont('Arial', '', 8);
        $pdf->SetTextColor(150, 150, 150);
        $booking_transaction_time = date("d/m/Y, h:i A", strtotime($app['created_at']));
        $pdf->Text(10, 10, $booking_transaction_time);
        $pdf->SetXY(140, 7);
        $pdf->Cell(60, 5, 'Receipt | RDV Hospitals Appointment Booking', 0, 0, 'R');
        $pdf->SetFillColor(40, 167, 69);
        $pdf->SetDrawColor(40, 167, 69);
        $pdf->Rect(102, 25, 8, 8, 'F');
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Text(104.5, 31, 'v'); 
        
        $pdf->Ln(25);

      
        $pdf->SetFont('Arial', 'B', 22);
        $pdf->SetTextColor(0, 86, 179);
        $pdf->Cell(0, 10, 'RDV Hospitals', 0, 1, 'C');
        
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetTextColor(85, 85, 85);
        $pdf->Cell(0, 7, 'Appointment Confirmation Receipt', 0, 1, 'C');
        
        $pdf->Ln(15);

        function addRow($pdf, $label, $value) {
            $pdf->SetFont('Arial', '', 11);
            $pdf->SetTextColor(80, 80, 80);
            $pdf->Cell(60, 12, $label, 0, 0);
            
            $pdf->SetFont('Arial', 'B', 11);
            $pdf->SetTextColor(0, 0, 0);
            $pdf->Cell(0, 12, $value, 0, 1);
            
            $pdf->SetDrawColor(240, 240, 240);
            $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
        }

        addRow($pdf, 'Patient ID:', $app['patient_id']);
        addRow($pdf, 'Patient Phone:', isset($app['patient_phone']) ? $app['patient_phone'] : '9150981372');
        addRow($pdf, 'Hospital:', $app['hospital_name']);
        addRow($pdf, 'Specialization:', $app['specialization']);
        addRow($pdf, 'Doctor Name:', 'Dr.' . $app['doctor_name']);
        addRow($pdf, 'Date:', date("d-m-Y", strtotime($app['appointment_date'])));
        addRow($pdf, 'Time:', $app['preferred_time']);


        $pdf->SetFont('Arial', '', 11);
        $pdf->SetTextColor(80, 80, 80);
        $pdf->Cell(60, 12, 'Status:', 0, 0);
        $pdf->SetFillColor(200, 230, 201); 
        $pdf->SetTextColor(37, 112, 42); 
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(30, 7, 'CONFIRMED', 0, 1, 'C', true);
        $pdf->Ln(20);
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor(120, 120, 120);
        $pdf->MultiCell(0, 5, "Please show the receipt at the hospital reception\n15 mins before your time slot.", 0, 'C');

        $pdf->Output('D', 'RDV_Receipt_' . $app['patient_id'] . '.pdf');

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>