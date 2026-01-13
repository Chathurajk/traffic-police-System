<?php
// Start output buffering
ob_start();

require_once '../includes/config.php';
require_once '../includes/auth.php';
requireLogin();

// Include FPDF library
require_once('../fpdf/fpdf.php');

// Get fine ID from request
$fine_id = isset($_GET['fine_id']) ? (int)$_GET['fine_id'] : 0;
$user_id = $_SESSION['user_id'];

// Fetch fine and payment details
$query = "SELECT f.*, 
          DATE_FORMAT(f.created_at, '%M %d, %Y') as fine_date,
          DATE_FORMAT(f.due_date, '%M %d, %Y') as formatted_due_date,
          DATE_FORMAT(f.paid_at, '%M %d, %Y %h:%i %p') as payment_date,
          p.id as payment_id,
          u.username as user_name,
          u.email as user_email,
          u.license_number
          FROM fines f 
          JOIN users u ON f.user_id = u.id
          JOIN payments p ON f.id = p.fine_id
          WHERE f.id = ? AND f.user_id = ? AND f.status = 'paid'
          LIMIT 1";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $fine_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// Redirect if fine not found or not paid
if (!$data) {
    header("Location: dashboard.php");
    exit();
}

// Clear any output that might have been generated
ob_clean();

class PDF extends FPDF {
    // Page header
    function Header() {
        // Title
        $this->SetFont('Arial', 'B', 20);
        $this->Cell(0, 15, 'Fines Lanka', 0, 1, 'C');
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(0, 10, 'Payment Receipt', 0, 1, 'C');
        $this->Ln(10);
    }

    // Page footer
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }
}

// Create PDF instance
$pdf = new PDF();
$pdf->AddPage();
$pdf->SetMargins(15, 15, 15);

// Receipt number and date
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Receipt No: ' . str_pad($data['payment_id'], 8, '0', STR_PAD_LEFT), 0, 1);
$pdf->Cell(0, 10, 'Date: ' . $data['payment_date'], 0, 1);
$pdf->Ln(5);

// User details
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'User Information', 0, 1);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'Name:', 0);
$pdf->Cell(0, 10, $data['user_name'], 0, 1);
$pdf->Cell(40, 10, 'Email:', 0);
$pdf->Cell(0, 10, $data['user_email'], 0, 1);
$pdf->Cell(40, 10, 'License No:', 0);
$pdf->Cell(0, 10, $data['license_no'], 0, 1);
$pdf->Ln(5);

// Fine details
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Fine Details', 0, 1);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'Fine Date:', 0);
$pdf->Cell(0, 10, $data['fine_date'], 0, 1);
$pdf->Cell(40, 10, 'Vehicle No:', 0);
$pdf->Cell(0, 10, $data['vehicle_no'], 0, 1);
$pdf->Cell(40, 10, 'Violation:', 0);
$pdf->Cell(0, 10, $data['violation'], 0, 1);
$pdf->Ln(5);

// Payment details
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Payment Details', 0, 1);
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'Amount Paid:', 0);
$pdf->Cell(0, 10, 'Rs. ' . number_format($data['amount'], 2), 0, 1);
$pdf->Cell(40, 10, 'Status:', 0);
$pdf->Cell(0, 10, 'Paid', 0, 1);
$pdf->Cell(40, 10, 'Paid On:', 0);
$pdf->Cell(0, 10, $data['payment_date'], 0, 1);
$pdf->Ln(10);

// Add verification text
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 10, 'This is an electronically generated receipt.', 0, 1, 'C');
$pdf->Cell(0, 10, 'Receipt can be verified at fineslanka.com/verify', 0, 1, 'C');

// Output PDF
$filename = 'Receipt_' . str_pad($data['payment_id'], 8, '0', STR_PAD_LEFT) . '.pdf';

// Clean output buffer and send PDF
ob_end_clean();
$pdf->Output('D', $filename); 