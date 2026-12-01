<?php

use yii\helpers\Html;

// Include TCPDF library
require_once(Yii::getAlias('@vendor') . '/tecnickcom/tcpdf/tcpdf.php');

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('School Management System');
$pdf->SetAuthor($school['school_name'] ?? 'School Management System');
$pdf->SetTitle('Payslip - ' . $payroll['staff_name']);
$pdf->SetSubject('Salary Slip');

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

// Set left margin for content (internal padding)
$leftMargin = 15;
$topMargin = 15;

// Month name
$monthName = $months[$payroll['month']] ?? '';

// Get watermark color based on status
$watermarkColors = [
    'Draft' => [255, 193, 7],
    'Pending Approval' => [33, 150, 243],
    'Approved' => [76, 175, 80],
    'Paid' => [0, 150, 136],
    'Rejected' => [244, 67, 54]
];
$watermarkColor = $watermarkColors[$payroll['status']] ?? [158, 158, 158];

// Add watermark at fixed center position (doesn't affect content flow)
$pdf->SetAlpha(0.08);
$pdf->SetFont('helvetica', 'B', 120);
$pdf->SetTextColor($watermarkColor[0], $watermarkColor[1], $watermarkColor[2]);
$pdf->StartTransform();
$pdf->Rotate(45, 105, 148.5);
$pdf->Text(20, 148.5, strtoupper($payroll['status']), false, false, true, 0, 0, 'C');
$pdf->StopTransform();
$pdf->SetAlpha(1);

// Reset text color and position for content
$pdf->SetTextColor(0, 0, 0);
$pdf->SetXY($leftMargin, $topMargin);

// ===== HEADER SECTION =====
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', 'B', 20);
$pdf->SetTextColor(46, 92, 138); // Dark blue
$pdf->Cell(110, 10, $school['school_name'] ?? 'School Management System', 0, 0, 'L');

$pdf->SetFont('helvetica', 'B', 24);
$pdf->Cell(70, 10, 'PAYSLIP', 0, 1, 'R');

// Company details
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(80, 80, 80);

if (!empty($school['address'])) {
    $pdf->Cell(180, 4, $school['address'], 0, 1, 'L');
    $pdf->SetX($leftMargin);
}
$contactLine = '';
if (!empty($school['phone'])) {
    $contactLine .= 'Phone: ' . $school['phone'];
}
if (!empty($school['email'])) {
    if ($contactLine) $contactLine .= ' | ';
    $contactLine .= 'Email: ' . $school['email'];
}
if ($contactLine) {
    $pdf->Cell(180, 4, $contactLine, 0, 1, 'L');
    $pdf->SetX($leftMargin);
}

$pdf->Ln(5);

// ===== EMPLOYEE INFORMATION =====
$pdf->SetX($leftMargin);
$pdf->SetFillColor(46, 92, 138); // Dark blue
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(180, 7, 'EMPLOYEE INFORMATION', 0, 1, 'L', true);

$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', '', 9);

$employeeInfo = [
    ['Full Name:', $payroll['staff_name']],
    ['Designation:', $payroll['designation_name'] ?? 'N/A'],
    ['Department:', $payroll['department_name'] ?? 'N/A'],
    ['Email:', $payroll['email'] ?? 'N/A'],
    ['Phone:', $payroll['phone'] ?? 'N/A']
];

foreach ($employeeInfo as $info) {
    $pdf->SetX($leftMargin);
    $pdf->SetFont('helvetica', 'B', 9);
    $pdf->Cell(45, 5, $info[0], 0, 0, 'L');
    $pdf->SetFont('helvetica', '', 9);
    $pdf->Cell(135, 5, $info[1], 0, 1, 'L');
}

$pdf->Ln(4);

// ===== PAYROLL DETAILS TABLE =====
$pdf->SetX($leftMargin);
$pdf->SetFillColor(227, 242, 253); // Light blue
$pdf->SetTextColor(46, 92, 138); // Dark blue
$pdf->SetFont('helvetica', 'B', 9);

// First row headers
$pdf->Cell(60, 6, 'PAY DATE', 1, 0, 'C', true);
$pdf->Cell(60, 6, 'PAY TYPE', 1, 0, 'C', true);
$pdf->Cell(60, 6, 'PERIOD', 1, 1, 'C', true);

// First row values
$pdf->SetX($leftMargin);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', '', 9);
$pdf->Cell(60, 6, date('d/m/Y', strtotime($payroll['created_at'] ?? 'now')), 1, 0, 'C');
$pdf->Cell(60, 6, 'Monthly', 1, 0, 'C');
$pdf->Cell(60, 6, $monthName . ' ' . $payroll['year'], 1, 1, 'C');

// Second row headers
$pdf->SetX($leftMargin);
$pdf->SetFillColor(227, 242, 253);
$pdf->SetTextColor(46, 92, 138);
$pdf->SetFont('helvetica', 'B', 9);
$pdf->Cell(60, 6, 'PAYROLL #', 1, 0, 'C', true);
$pdf->Cell(60, 6, 'STAFF ID', 1, 0, 'C', true);
$pdf->Cell(60, 6, 'STATUS', 1, 1, 'C', true);

// Second row values
$pdf->SetX($leftMargin);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('helvetica', '', 9);
$pdf->Cell(60, 6, str_pad($payroll['payroll_id'], 7, '0', STR_PAD_LEFT), 1, 0, 'C');
$pdf->Cell(60, 6, 'S-' . str_pad($payroll['staff_id'], 4, '0', STR_PAD_LEFT), 1, 0, 'C');
$pdf->Cell(60, 6, strtoupper($payroll['status']), 1, 1, 'C');

$pdf->Ln(3);

// Payment Method
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(180, 5, 'Payment Method: Bank Transfer', 0, 1, 'L');

$pdf->Ln(3);

// ===== EARNINGS TABLE =====
$pdf->SetX($leftMargin);
$pdf->SetFillColor(245, 245, 245); // Grey header
$pdf->SetTextColor(66, 66, 66); // Dark grey
$pdf->SetFont('helvetica', 'B', 9);

$pdf->Cell(70, 7, 'EARNINGS', 1, 0, 'L', true);
$pdf->Cell(25, 7, 'HOURS', 1, 0, 'C', true);
$pdf->Cell(30, 7, 'RATE', 1, 0, 'R', true);
$pdf->Cell(27.5, 7, 'CURRENT', 1, 0, 'R', true);
$pdf->Cell(27.5, 7, 'YTD', 1, 1, 'R', true);

$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(0, 0, 0);

// Calculate YTD (for now same as current, can be enhanced later)
$ytdBasic = $payroll['basic_salary'];
$ytdAllowances = $payroll['total_allowance'];

// Basic Salary
$pdf->SetX($leftMargin);
$pdf->Cell(70, 6, 'Basic Salary', 1, 0, 'L');
$pdf->Cell(25, 6, '-', 1, 0, 'C');
$pdf->Cell(30, 6, '-', 1, 0, 'R');
$pdf->Cell(27.5, 6, number_format($payroll['basic_salary'], 2), 1, 0, 'R');
$pdf->Cell(27.5, 6, number_format($ytdBasic, 2), 1, 1, 'R');

// Allowances
if (!empty($allowances)) {
    foreach ($allowances as $allowance) {
        $pdf->SetX($leftMargin);
        $pdf->Cell(70, 6, $allowance['type'], 1, 0, 'L');
        $pdf->Cell(25, 6, '-', 1, 0, 'C');
        $pdf->Cell(30, 6, '-', 1, 0, 'R');
        $pdf->Cell(27.5, 6, number_format($allowance['amount'], 2), 1, 0, 'R');
        $pdf->Cell(27.5, 6, number_format($allowance['amount'], 2), 1, 1, 'R');
    }
}

// Add empty rows to maintain consistent table height
$totalEarningsRows = 1 + count($allowances);
for ($i = $totalEarningsRows; $i < 5; $i++) {
    $pdf->SetX($leftMargin);
    $pdf->Cell(70, 6, '-', 1, 0, 'L');
    $pdf->Cell(25, 6, '-', 1, 0, 'C');
    $pdf->Cell(30, 6, '-', 1, 0, 'R');
    $pdf->Cell(27.5, 6, '-', 1, 0, 'R');
    $pdf->Cell(27.5, 6, '-', 1, 1, 'R');
}

// GROSS PAY
$pdf->SetX($leftMargin);
$pdf->SetFillColor(245, 245, 245);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(125, 7, 'GROSS PAY', 1, 0, 'L', true);
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(27.5, 7,  number_format($payroll['gross_salary'], 2), 1, 0, 'R', true);
$pdf->Cell(27.5, 7,  number_format($payroll['gross_salary'], 2), 1, 1, 'R', true);

$pdf->Ln(3);

// ===== DEDUCTIONS TABLE =====
$pdf->SetX($leftMargin);
$pdf->SetFillColor(245, 245, 245);
$pdf->SetTextColor(66, 66, 66);
$pdf->SetFont('helvetica', 'B', 9);

$pdf->Cell(125, 7, 'DEDUCTIONS', 1, 0, 'L', true);
$pdf->Cell(27.5, 7, 'CURRENT', 1, 0, 'R', true);
$pdf->Cell(27.5, 7, 'YTD', 1, 1, 'R', true);

$pdf->SetFont('helvetica', '', 9);
$pdf->SetTextColor(0, 0, 0);

// Tax
if (!empty($payroll['tax']) && $payroll['tax'] > 0) {
    $pdf->SetX($leftMargin);
    $pdf->Cell(125, 6, 'Income Tax', 1, 0, 'L');
    $pdf->Cell(27.5, 6, number_format($payroll['tax'], 2), 1, 0, 'R');
    $pdf->Cell(27.5, 6, number_format($payroll['tax'], 2), 1, 1, 'R');
}

// Deductions
if (!empty($deductions)) {
    foreach ($deductions as $deduction) {
        $pdf->SetX($leftMargin);
        $pdf->Cell(125, 6, $deduction['type'], 1, 0, 'L');
        $pdf->Cell(27.5, 6, number_format($deduction['amount'], 2), 1, 0, 'R');
        $pdf->Cell(27.5, 6, number_format($deduction['amount'], 2), 1, 1, 'R');
    }
}

// Add empty rows to maintain consistent table height
$deductionCount = count($deductions) + (!empty($payroll['tax']) && $payroll['tax'] > 0 ? 1 : 0);
for ($i = $deductionCount; $i < 5; $i++) {
    $pdf->SetX($leftMargin);
    $pdf->Cell(125, 6, '-', 1, 0, 'L');
    $pdf->Cell(27.5, 6, '-', 1, 0, 'R');
    $pdf->Cell(27.5, 6, '-', 1, 1, 'R');
}

// TOTAL DEDUCTIONS
$pdf->SetX($leftMargin);
$pdf->SetFillColor(245, 245, 245);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(125, 7, 'TOTAL DEDUCTIONS', 1, 0, 'L', true);
$pdf->SetFont('helvetica', 'B', 11);
$pdf->Cell(27.5, 7, number_format($payroll['total_deduction'], 2), 1, 0, 'R', true);
$pdf->Cell(27.5, 7,  number_format($payroll['total_deduction'], 2), 1, 1, 'R', true);

$pdf->Ln(2);

// NET PAY (highlighted with light grey background like in image)
$pdf->SetX($leftMargin);
$pdf->SetFillColor(245, 245, 245);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(125, 9, 'NET PAY', 1, 0, 'L', true);
$pdf->SetFont('helvetica', 'B', 13);
$pdf->Cell(27.5, 9, number_format($payroll['net_salary'], 2), 1, 0, 'R', true);
$pdf->Cell(27.5, 9, number_format($payroll['net_salary'], 2), 1, 1, 'R', true);

$pdf->Ln(6);

// ===== FOOTER =====
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', 'I', 9);
$pdf->SetTextColor(100, 100, 100);
$footerText = 'If you have any questions about this payslip, please contact: HR Department';
if (!empty($school['phone'])) {
    $footerText = 'If you have any questions about this payslip, please contact: HR Department, ' . $school['phone'];
}
if (!empty($school['email'])) {
    $footerText .= ', ' . $school['email'];
}
$pdf->MultiCell(180, 5, $footerText, 0, 'C');

$pdf->Ln(3);

// Bottom footer
$pdf->SetX($leftMargin);
$pdf->SetFont('helvetica', '', 8);
$pdf->SetTextColor(150, 150, 150);
$pdf->Cell(180, 4, 'Generated on: ' . date('d/m/Y h:i A') . ' | Payslip © ' . date('Y') . ' by ' . ($school['school_name'] ?? 'School Management System'), 0, 1, 'C');

// Close and output PDF document
$pdfFileName = 'Payslip_' . str_replace(' ', '_', $payroll['staff_name']) . '_' . $monthName . '_' . $payroll['year'] . '.pdf';
$pdf->Output($pdfFileName, 'I');
exit;
