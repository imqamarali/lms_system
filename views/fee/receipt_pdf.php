<?php

use yii\helpers\Html;

// Include TCPDF library
require_once(Yii::getAlias('@vendor') . '/tecnickcom/tcpdf/tcpdf.php');

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('School Management System');
$pdf->SetAuthor($payment['school_name'] ?? 'School Management System');
$pdf->SetTitle('Fee Receipt - ' . $payment['receipt_number']);
$pdf->SetSubject('Fee Payment Receipt');

// Remove default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// Set margins to zero for full page print
$pdf->SetMargins(0, 0, 0);
$pdf->SetAutoPageBreak(TRUE, 0);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 10);

// Set left and top margins for content (internal padding)
$leftMargin = 15;
$topMargin = 15;

// Add watermark "PAID" at fixed center position
$pdf->SetAlpha(0.05);
$pdf->SetFont('helvetica', 'B', 100);
$pdf->SetTextColor(40, 167, 69); // Green
$pdf->StartTransform();
$pdf->Rotate(45, 105, 148.5);
$pdf->Text(20, 108.5, 'PAID', false, false, true, 0, 0, 'C');
$pdf->StopTransform();
$pdf->SetAlpha(1);

// Reset text color and position for content
$pdf->SetTextColor(0, 0, 0);
$pdf->SetXY($leftMargin, $topMargin);

// ===== HEADER SECTION =====
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', 'B', 20);
$pdf->SetTextColor(44, 90, 160); // Blue
$pdf->Cell(140, 10, strtoupper($payment['school_name']), 0, 0, 'L');

$pdf->SetFillColor(44, 90, 160);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(40, 10, 'RECEIPT', 0, 1, 'C', true);

// School details
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(180, 4, 'SCHOOL FEE MANAGEMENT SYSTEM', 0, 1, 'L');

// Contact info
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', '', 8);
$contactLine = '';
if (!empty($payment['school_address'])) {
    $contactLine .= 'Address: ' . $payment['school_address'];
}
if (!empty($payment['school_contact'])) {
    if ($contactLine) $contactLine .= ' | ';
    $contactLine .= 'Phone: ' . $payment['school_contact'];
}
if (!empty($payment['school_email'])) {
    if ($contactLine) $contactLine .= ' | ';
    $contactLine .= 'Email: ' . $payment['school_email'];
}
if ($contactLine) {
    $pdf->Cell(180, 4, $contactLine, 0, 1, 'L');
}

// Blue line separator
$pdf->SetX($leftMargin);
$pdf->SetDrawColor(44, 90, 160);
$pdf->SetLineWidth(0.8);
$pdf->Line($leftMargin, $pdf->GetY() + 2, 195, $pdf->GetY() + 2);
$pdf->Ln(5);

// Receipt Number Box
$pdf->SetX($leftMargin);
$pdf->SetFillColor(44, 90, 160);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(180, 7, 'FOR SCHOOL FEE', 0, 1, 'C', true);

$pdf->SetX($leftMargin);
$pdf->SetFillColor(230, 240, 250);
$pdf->SetTextColor(44, 90, 160);
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(180, 7, $payment['receipt_number'], 0, 1, 'C', true);

$pdf->Ln(3);

// ===== STUDENT INFORMATION TABLE =====
$pdf->SetX($leftMargin);
$pdf->SetFillColor(248, 249, 250);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'B', 8);
$pdf->SetDrawColor(221, 221, 221);
$pdf->SetLineWidth(0.2);

// Row 1
$pdf->Cell(45, 6, 'Admission No:', 1, 0, 'L', true);
$pdf->SetFont('helvetica', '', 8);
$pdf->Cell(45, 6, $payment['admission_no'], 1, 0, 'L');
$pdf->SetFont('helvetica', 'B', 8);
$pdf->Cell(45, 6, 'Date:', 1, 0, 'L', true);
$pdf->SetFont('helvetica', '', 8);
$pdf->Cell(45, 6, date('F d, Y', strtotime($payment['payment_date'])), 1, 1, 'L');

// Row 2
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', 'B', 8);
$pdf->Cell(45, 6, 'Student Name:', 1, 0, 'L', true);
$pdf->SetFont('helvetica', '', 8);
$pdf->Cell(135, 6, $payment['student_name'] ?? $payment['father_name'], 1, 1, 'L');

// Row 3 - Class and Section
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', 'B', 8);
$pdf->Cell(45, 6, 'Class:', 1, 0, 'L', true);
$pdf->SetFont('helvetica', '', 8);
$pdf->Cell(45, 6, $payment['class_name'], 1, 0, 'L');
$pdf->SetFont('helvetica', 'B', 8);
$pdf->Cell(45, 6, 'Section:', 1, 0, 'L', true);
$pdf->SetFont('helvetica', '', 8);
$pdf->Cell(45, 6, $payment['section_name'], 1, 1, 'L');

// Row 4 - Payment Details Header and For Payment Of
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', 'B', 8);
$pdf->Cell(45, 6, 'FOR PAYMENT OF:', 1, 0, 'L', true);
$pdf->SetFont('helvetica', '', 8);
$pdf->SetTextColor(44, 90, 160);
$pdf->Cell(135, 6, $payment['fee_group_name'] ?? 'School Fee', 1, 1, 'L');

// Row 5 - Payment Methods with checkboxes
$pdf->SetX($leftMargin);
$pdf->SetFillColor(248, 249, 250);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'B', 8);
$pdf->Cell(45, 6, 'Payment Methods:', 1, 0, 'L', true);

// Payment mode checkboxes in one row
$currentMode = strtolower($payment['payment_mode']);
$modes = ['cash' => 'Cash', 'cheque' => 'Cheque', 'bank_transfer' => 'Bank', 'online' => 'Online', 'card' => 'Card'];

$checkboxCellX = $pdf->GetX();
$checkboxCellY = $pdf->GetY();

// Create empty cell for checkboxes
$pdf->Cell(135, 6, '', 1, 1, 'L');

// Now fill in the checkboxes
$pdf->SetXY($checkboxCellX + 2, $checkboxCellY + 1);
foreach ($modes as $key => $label) {
    // Checkbox
    $pdf->SetFont('zapfdingbats', '', 8);
    if ($currentMode == $key) {
        $pdf->SetTextColor(44, 90, 160);
        $pdf->Write(4, '4'); // Checkmark
    } else {
        $pdf->SetTextColor(180, 180, 180);
        $pdf->Write(4, 'o'); // Empty circle
    }

    // Label
    $pdf->SetFont('helvetica', '', 8);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Write(4, ' ' . $label . '  ');
}

$pdf->Ln(12);

// ===== FEE BREAKDOWN TABLE (Full Width) =====
$pdf->SetX($leftMargin);
$pdf->SetFillColor(44, 90, 160);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 9);
$pdf->SetDrawColor(44, 90, 160);

$pdf->Cell(14, 7, 'S.No', 1, 0, 'C', true);
$pdf->Cell(90, 7, 'Fee Type', 1, 0, 'L', true);
$pdf->Cell(36, 7, 'Code', 1, 0, 'C', true);
$pdf->Cell(40, 7, 'Amount (Rs.)', 1, 1, 'R', true);

$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetDrawColor(224, 224, 224);

$sno = 1;
$subtotal = 0;
foreach ($feeCodeBreakdown as $feeCode) {
    $subtotal += $feeCode['amount'];

    $pdf->SetX($leftMargin);
    // if ($sno % 2 == 0) {
    //     $pdf->SetFillColor(248, 249, 250);
    //     $fillRow = true;
    // } else {
    //     $fillRow = false;
    // }
    $fillRow = false;
    $pdf->Cell(14, 6, $sno++, 1, 0, 'C', $fillRow);
    $pdf->Cell(90, 6, $feeCode['fee_type_name'], 1, 0, 'L', $fillRow);

    // Fee code badge
    $codeX = $pdf->GetX() + 1;
    $codeY = $pdf->GetY() + 1;
    $pdf->Cell(36, 6, '', 1, 0, 'C', $fillRow);
    $pdf->SetXY($codeX, $codeY);
    $pdf->SetFillColor(44, 90, 160);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetFont('helvetica', 'B', 7);
    $codeWidth = $pdf->GetStringWidth($feeCode['fee_code']) + 4;
    $pdf->Cell($codeWidth, 4, $feeCode['fee_code'], 0, 0, 'C', true);
    $pdf->SetFont('helvetica', '', 9);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetXY($pdf->GetX() + 36 - $codeWidth - 1, $codeY - 1);

    $pdf->Cell(40, 6, number_format($feeCode['amount'], 2), 1, 1, 'R', $fillRow);
}

$pdf->Ln(3);

$pdf->Ln(3);

// ===== BOTTOM SECTION: TWO COLUMNS =====
$currentY = $pdf->GetY();

// Left Column - RECEIVED BY
$pdf->SetXY($leftMargin, $currentY);
$pdf->SetFont('helvetica', 'B', 9);
$pdf->SetTextColor(44, 90, 160);
$pdf->Cell(85, 6, 'RECEIVED BY', 0, 1, 'L');

$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', 'B', 9);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(85, 5, $payment['created_by'] ?? 'School Office', 0, 1, 'L');

$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', '', 8);
$pdf->Cell(85, 4, '(' . ($payment['created_by_role'] ?? 'Admin') . ')', 0, 1, 'L');

if (!empty($payment['created_by_phone'])) {
    $pdf->SetX($leftMargin);
    $pdf->Cell(85, 4, $payment['created_by_phone'], 0, 1, 'L');
}

// Signature line
$pdf->SetXY($leftMargin, $currentY + 35);
$pdf->SetDrawColor(0, 0, 0);
$pdf->SetLineWidth(0.5);
$pdf->Line($leftMargin, $pdf->GetY(), $leftMargin + 70, $pdf->GetY());
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', 'B', 8);
$pdf->Cell(70, 4, 'Authorized Signature', 0, 1, 'C');

$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', 'I', 7);
$pdf->SetTextColor(150, 150, 150);
$pdf->Cell(85, 4, 'Generated: ' . date('d-M-Y h:i A'), 0, 1, 'L');

// Right Column - FEE SUMMARY BOX
$pdf->SetXY($leftMargin + 95, $currentY);
$pdf->SetFillColor(44, 90, 160);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(85, 7, 'FEE SUMMARY', 1, 1, 'C', true);

$pdf->SetX($leftMargin + 95);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', 'B', 8);
$pdf->SetDrawColor(221, 221, 221);
$pdf->Cell(50, 5, 'Tuition Fee:', 1, 0, 'L');
$pdf->SetFont('helvetica', '', 8);
$pdf->Cell(35, 5, 'Rs. ' . number_format($subtotal, 2), 1, 1, 'R');

if ($payment['fine_applied'] > 0) {
    $pdf->SetX($leftMargin + 95);
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->Cell(50, 5, 'Fines:', 1, 0, 'L');
    $pdf->SetFont('helvetica', '', 8);
    $pdf->SetTextColor(220, 53, 69);
    $pdf->Cell(35, 5, 'Rs. ' . number_format($payment['fine_applied'], 2), 1, 1, 'R');
    $pdf->SetTextColor(0, 0, 0);
}

if ($payment['discount_applied'] > 0) {
    $pdf->SetX($leftMargin + 95);
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->Cell(50, 5, 'Discount:', 1, 0, 'L');
    $pdf->SetFont('helvetica', '', 8);
    $pdf->SetTextColor(40, 167, 69);
    $pdf->Cell(35, 5, '- Rs. ' . number_format($payment['discount_applied'], 2), 1, 1, 'R');
    $pdf->SetTextColor(0, 0, 0);
}

// Total line
$pdf->SetX($leftMargin + 95);
$pdf->SetFillColor(245, 245, 245);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetTextColor(44, 90, 160);
$pdf->SetDrawColor(44, 90, 160);
$pdf->SetLineWidth(0.5);
$pdf->Cell(50, 7, 'TOTAL PAID:', 1, 0, 'L', true);
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(35, 7, 'Rs. ' . number_format($payment['amount_paid'], 2), 1, 1, 'R', true);

// Payment Status Box
$pdf->SetX($leftMargin + 95);
$pdf->SetFillColor(232, 245, 233);
$pdf->SetTextColor(27, 94, 32);
$pdf->SetFont('helvetica', '', 7);
$pdf->Cell(85, 4, 'PAYMENT STATUS', 1, 1, 'C', true);

$pdf->SetX($leftMargin + 95);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(85, 6, 'FULLY PAID', 1, 1, 'C', true);

$pdf->SetTextColor(0, 0, 0);
$pdf->SetDrawColor(0, 0, 0);
$pdf->SetLineWidth(0.2);

// ===== FOOTER (Fixed at bottom of page) =====
$pdf->SetY(270); // Position footer at bottom (A4 height is ~297mm, leave 27mm from bottom)
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', 'I', 8);
$pdf->SetTextColor(100, 100, 100);
$pdf->SetFillColor(248, 249, 250);
$pdf->SetDrawColor(44, 90, 160);
$pdf->SetLineWidth(0.8);

// Draw top border for footer
$pdf->Line($leftMargin, $pdf->GetY(), 195, $pdf->GetY());
$pdf->Ln(2);

$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', 'B', 8);
$pdf->SetTextColor(44, 90, 160);
$pdf->Cell(180, 4, 'Important Notice', 0, 1, 'L');

$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', '', 8);
$pdf->SetTextColor(80, 80, 80);
$pdf->MultiCell(180, 4, 'This is a computer-generated receipt. Please keep it for your records. Fees once paid are non-refundable. For any queries, contact the school office.', 0, 'L');

$pdf->Ln(2);
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', '', 7);
$pdf->SetTextColor(150, 150, 150);
$pdf->Cell(180, 3, 'Receipt © ' . date('Y') . ' by ' . ($payment['school_name'] ?? 'School Management System') . ' | Printed on: ' . date('d/m/Y h:i A'), 0, 1, 'C');

// Close and output PDF document
$pdfFileName = 'Receipt_' . $payment['receipt_number'] . '_' . date('Ymd') . '.pdf';
$pdf->Output($pdfFileName, 'I');
exit;
