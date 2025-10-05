<?php
require_once('../fpdf/fpdf.php');
require_once('../Controllers/classes/db_class.php');
require_once('../Controllers/classes/main_class.php');
require_once('../Controllers/classes/result_class.php');

$main = new main();
$result_class = new Result();

// === PARAMETERS ===
$day = $_GET['p'];
$month = $_GET['m'];
$year = $_GET['y'];
$date = $main->clean("$year-$month-$day");

// === SAFE HELPER FUNCTION FOR SUMS ===
function sumQuery($main, $table, $date) {
    $sql = "SELECT SUM(amount) AS total FROM `$table` WHERE DATE(date_added) = DATE('$date')";
    $result = $main->fetch_array($main->query($sql));
    return $result['total'] ?? 0;
}

// === TODAY'S SUMMARIES ===
$sumIncomeToday = sumQuery($main, 'income_category_amount_entry', $date);
$sumExpenseToday = sumQuery($main, 'expenditure_category_amount_entry', $date);

// === PREVIOUS DAY'S SUMMARIES ===
$yesterday = date('Y-m-d', strtotime("$date -1 day"));
$sumIncomePrev = sumQuery($main, 'income_category_amount_entry', $yesterday);
$sumExpensePrev = sumQuery($main, 'expenditure_category_amount_entry', $yesterday);

// === EXTEND FPDF TO ADD WATERMARK AND FOOTER ===
class PDF_Watermark extends FPDF {
    protected $watermark;

    function SetWatermark($imagePath) {
        if (file_exists($imagePath)) {
            $this->watermark = $imagePath;
        }
    }

    // --- HEADER (with watermark) ---
    function Header() {
        // watermark on every page
        if ($this->watermark) {
            $this->Image($this->watermark, 35, 80, 140);
        }
    }

    // --- FOOTER ---
    function Footer() {
        $this->SetY(-20);
        $this->SetFont('Arial', 'I', 9);
        $this->Cell(100, 6, "Powered By: Salesian Centre for ICT", 0, 0, 'L');
        $this->Cell(90, 6, "Printed: " . date("d-m-Y H:i:s"), 0, 1, 'R');
        $this->Cell(100, 6, date('Y') . " © Catholic Diocese of Ondo", 0, 0, 'L');
        $this->Cell(90, 6, "Page " . $this->PageNo(), 0, 0, 'R');
    }
}

// === START PDF ===
$pdf = new PDF_Watermark();
$pdf->SetAutoPageBreak(true, 25);
$pdf->SetTopMargin(15);
$pdf->SetTitle("Daily Summary Slip", false);
$pdf->SetWatermark("../images/watermark.png");
$pdf->AddPage();

// === HEADER CONTENT ===
$pdf->Image("../images/loggo.png", 10, 10, 18);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 8, "CATHOLIC DIOCESE OF ONDO", 0, 1, 'C');
$pdf->SetFont('Arial', '', 11);
$pdf->Cell(0, 6, "ACCOUNT MANAGEMENT SYSTEM", 0, 1, 'C');
$pdf->Cell(0, 6, "Mary Help of Christians Parish, Akure", 0, 1, 'C');
$pdf->Ln(6);
$pdf->SetFont('Arial', 'B', 12);
$pdf->SetTextColor(49, 50, 135);
$pdf->Cell(0, 8, "DAILY SUMMARY REPORT", 0, 1, 'C');
$pdf->SetTextColor(0);
$pdf->Ln(5);

// === PREVIOUS DAY INCOME ===
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, "Previous Day Income: "  . number_format($sumIncomePrev, 2), 0, 1, 'C');
$pdf->Ln(3);

// === INCOME SUMMARY ===
$pdf->SetFillColor(60, 60, 60);
$pdf->SetTextColor(255);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, "INCOME SUMMARY", 1, 1, 'C', true);

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(0);
$pdf->SetFillColor(230);
$pdf->Cell(10, 8, "#", 1, 0, 'C', true);
$pdf->Cell(80, 8, "Category", 1, 0, 'C', true);
$pdf->Cell(80, 8, "Category Item", 1, 0, 'C', true);
$pdf->Cell(20, 8, "Amount", 1, 1, 'C', true);

$no = 1;
$query = $main->query("SELECT * FROM `income_category_amount_entry` WHERE DATE(date_added)=DATE('$date')");
while ($row = $main->fetch_array($query)) {
    if ($pdf->GetY() > 260) $pdf->AddPage();
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(10, 8, $no++, 1, 0, 'C');
    $pdf->Cell(80, 8, $row['categories_item'], 1, 0, 'C');
    $pdf->Cell(80, 8, $row['sub_categories'], 1, 0, 'C');
    $pdf->Cell(20, 8, number_format($row['amount'], 2), 1, 1, 'C');
}

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(60, 60, 60);
$pdf->SetTextColor(255);
$pdf->Cell(170, 8, "Total Income for the Day", 1, 0, 'C', true);
$pdf->Cell(20, 8, number_format($sumIncomeToday, 2), 1, 1, 'C', true);
$pdf->Ln(6);

// === EXPENDITURE SUMMARY ===
$pdf->SetFillColor(60, 60, 60);
$pdf->SetTextColor(255);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, "EXPENDITURE SUMMARY", 1, 1, 'C', true);

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(0);
$pdf->SetFillColor(230);
$pdf->Cell(10, 8, "#", 1, 0, 'C', true);
$pdf->Cell(80, 8, "Category", 1, 0, 'C', true);
$pdf->Cell(80, 8, "Category Item", 1, 0, 'C', true);
$pdf->Cell(20, 8, "Amount", 1, 1, 'C', true);

$no = 1;
$queryExp = $main->query("SELECT * FROM `expenditure_category_amount_entry` WHERE DATE(date_added)=DATE('$date')");
while ($row = $main->fetch_array($queryExp)) {
    if ($pdf->GetY() > 260) $pdf->AddPage();
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(10, 8, $no++, 1, 0, 'C');
    $pdf->Cell(80, 8, $row['categories_item'], 1, 0, 'C');
    $pdf->Cell(80, 8, $row['sub_categories'], 1, 0, 'C');
    $pdf->Cell(20, 8, number_format($row['amount'], 2), 1, 1, 'C');
}

$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(60, 60, 60);
$pdf->SetTextColor(255);
$pdf->Cell(170, 8, "Total Expenditure for the Day", 1, 0, 'C', true);
$pdf->Cell(20, 8, number_format($sumExpenseToday, 2), 1, 1, 'C', true);
$pdf->Ln(8);

// === BALANCE SUMMARY ===
$balanceToday = $sumIncomeToday - $sumExpenseToday;
$balancePrev = $sumIncomePrev - $sumExpensePrev;

$pdf->SetTextColor(0);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(160, 8, "Balance for the Day:", 0, 0, 'L');
$pdf->Cell(30, 8, number_format($balanceToday, 2), 0, 1, 'R');
$pdf->Cell(160, 8, "Previous Day Closing Balance:", 0, 0, 'L');
$pdf->Cell(30, 8, number_format($balancePrev, 2), 0, 1, 'R');
$pdf->Ln(10);

// === SIGNATURES ===
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(120, 10, "Parish Priest Signature __________________", 0, 0, 'L');
$pdf->Cell(70, 10, "Date __________________", 0, 1, 'R');
$pdf->Cell(120, 10, "Financial Admin Signature _______________", 0, 0, 'L');
$pdf->Cell(70, 10, "Date __________________", 0, 1, 'R');

$pdf->Output();
?>
