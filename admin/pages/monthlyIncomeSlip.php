<?php 
require_once('../fpdf/fpdf.php');
require_once('../Controllers/classes/db_class.php');
require_once('../Controllers/classes/main_class.php');
require_once('../Controllers/classes/result_class.php');

$main = new main();
$result_class = new Result();

$month = $_GET['m'];
$year  = $_GET['y'];
$date  = $main->clean($year . "-" . $month);

// QUERY FOR MONTHLY INCOME
$sql = "SELECT * FROM `monthly_income` 
        WHERE YEAR(date_added) = '$year' 
        AND MONTH(date_added) = '$month'";
$query = $main->query($sql);

// QUERY FOR MONTHLY EXPENDITURE
$sql1 = "SELECT * FROM `monthly_expenditure` 
         WHERE YEAR(date_added) = '$year' 
         AND MONTH(date_added) = '$month'";
$query1 = $main->query($sql1);

// SUM MONTHLY INCOME
$sqlSumCat = "SELECT SUM(amount) AS value_sum 
              FROM `monthly_income` 
              WHERE YEAR(date_added) = '$year' 
              AND MONTH(date_added) = '$month'";
$rowSumCat = $main->fetch_array($main->query($sqlSumCat));
$sum = $rowSumCat['value_sum'] ?? 0;

// SUM MONTHLY EXPENDITURE
$sqlSumCat1 = "SELECT SUM(amount) AS value_sum 
               FROM `monthly_expenditure` 
               WHERE YEAR(date_added) = '$year' 
               AND MONTH(date_added) = '$month'";
$rowSumCat1 = $main->fetch_array($main->query($sqlSumCat1));
$sum1 = $rowSumCat1['value_sum'] ?? 0;

// PREVIOUS MONTH INCOME
$prevMonth = $month - 1;
$prevYear = $year;
if ($prevMonth <= 0) {
  $prevMonth = 12;
  $prevYear = $year - 1;
}
$sqlSumCat2 = "SELECT SUM(amount) AS value_sum 
               FROM `monthly_income` 
               WHERE YEAR(date_added) = '$prevYear' 
               AND MONTH(date_added) = '$prevMonth'";
$rowSumCat2 = $main->fetch_array($main->query($sqlSumCat2));
$sum2 = $rowSumCat2['value_sum'] ?? 0;

// PREVIOUS MONTH EXPENDITURE
$sqlSumCat3 = "SELECT SUM(amount) AS value_sum 
               FROM `monthly_expenditure` 
               WHERE YEAR(date_added) = '$prevYear' 
               AND MONTH(date_added) = '$prevMonth'";
$rowSumCat3 = $main->fetch_array($main->query($sqlSumCat3));
$sum3 = $rowSumCat3['value_sum'] ?? 0;


// --- CUSTOM FPDF CLASS TO HANDLE WATERMARK + FOOTER ---
class PDF_Watermark extends FPDF {
    function Header() {
        // Watermark image (centered, light opacity)
        $this->Image('../images/watermark.png', 30, 60, 150);
        if ($this->PageNo() == 1) {
            $this->Image("../images/loggo.png", 10, 10, 18, 20);
            $this->SetFont('Arial','B',20);
            $this->Cell(0,10,"CATHOLIC DIOCESE OF ONDO",0,1,'C');
            $this->SetFont('Arial','B',12);
            $this->Cell(0,7,"ACCOUNT MANAGEMENT SYSTEM",0,1,'C');
            $this->Cell(0,7,"Mary Help of Christians Parish, Akure",0,1,'C');
            $this->Ln(5);
        }
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(100,5,date('Y')." (c) Catholic Diocese of Ondo.",0,0,'L');
        $this->Cell(0,5,"Page ".$this->PageNo(),0,0,'R');
    }
}

$mypdf = new PDF_Watermark('P', 'mm', 'A4');
$mypdf->SetMargins(10, 10, 10);
$mypdf->SetAutoPageBreak(true, 25);
$mypdf->AddPage();
$mypdf->SetTitle("Monthly Summary Slip PDF");

// --- TITLE ---
$mypdf->SetFont('Arial','B',16);
$mypdf->SetTextColor(49,50,135);
$mypdf->Cell(0,10,"MONTHLY SUMMARY - ".strtoupper(date("F", mktime(0,0,0,$month,1,$year)))." $year",0,1,'C');
$mypdf->SetTextColor(0,0,0);
$mypdf->Ln(5);


// --- INCOME SUMMARY ---
$mypdf->SetFillColor(49,50,135);
$mypdf->SetTextColor(255,255,255);
$mypdf->SetFont("Arial","B",12);
$mypdf->Cell(0,8,"INCOME SUMMARY",1,1,"C",true);

$mypdf->SetFont("Arial","B",11);
$mypdf->SetFillColor(230,230,230);
$mypdf->SetTextColor(0,0,0);
$mypdf->Cell(10,8,"#",1,0,"C",true);
$mypdf->Cell(80,8,"Category",1,0,"C",true);
$mypdf->Cell(80,8,"Category Item",1,0,"C",true);
$mypdf->Cell(20,8,"Amount",1,1,"C",true);

$no = 0;
while($fetch = $main->fetch_array($query)){
    if ($mypdf->GetY() > 250) $mypdf->AddPage();
    $no++;
    $mypdf->SetFont("Arial","",10);
    $mypdf->Cell(10,7,$no,1,0,"C");
    $mypdf->Cell(80,7,$fetch['categories_item'],1,0,"L");
    $mypdf->Cell(80,7,$fetch['sub_categories'],1,0,"L");
    $mypdf->Cell(20,7,number_format($fetch['amount']),1,1,"R");
}
$mypdf->SetFont("Arial","B",11);
$mypdf->SetFillColor(49,50,135);
$mypdf->SetTextColor(255,255,255);
$mypdf->Cell(170,8,"Total Income For The Month",1,0,"R",true);
$mypdf->Cell(20,8,number_format($sum),1,1,"R",true);
$mypdf->Ln(10);


// --- EXPENDITURE SUMMARY ---
$mypdf->SetFillColor(200,0,0);
$mypdf->SetTextColor(255,255,255);
$mypdf->SetFont("Arial","B",12);
$mypdf->Cell(0,8,"EXPENDITURE SUMMARY",1,1,"C",true);

$mypdf->SetFont("Arial","B",11);
$mypdf->SetFillColor(230,230,230);
$mypdf->SetTextColor(0,0,0);
$mypdf->Cell(10,8,"#",1,0,"C",true);
$mypdf->Cell(80,8,"Category",1,0,"C",true);
$mypdf->Cell(80,8,"Category Item",1,0,"C",true);
$mypdf->Cell(20,8,"Amount",1,1,"C",true);

$no1 = 0;
while($fetch1 = $main->fetch_array($query1)){
    if ($mypdf->GetY() > 250) $mypdf->AddPage();
    $no1++;
    $mypdf->SetFont("Arial","",10);
    $mypdf->Cell(10,7,$no1,1,0,"C");
    $mypdf->Cell(80,7,$fetch1['categories_item'],1,0,"L");
    $mypdf->Cell(80,7,$fetch1['sub_categories'],1,0,"L");
    $mypdf->Cell(20,7,number_format($fetch1['amount']),1,1,"R");
}
$mypdf->SetFont("Arial","B",11);
$mypdf->SetFillColor(200,0,0);
$mypdf->SetTextColor(255,255,255);
$mypdf->Cell(170,8,"Total Expenditure For The Month",1,0,"R",true);
$mypdf->Cell(20,8,number_format($sum1),1,1,"R",true);
$mypdf->Ln(10);


// --- BALANCE SECTION ---
$totalBalance  = ($sum - $sum1);
$totalBalance1 = ($sum2 - $sum3);
$totalBalance2 = ($totalBalance + $totalBalance1);

$mypdf->SetTextColor(0,0,0);
$mypdf->SetFont("Arial","B",12);
$mypdf->Cell(0,10,"BALANCE SUMMARY",0,1,"C");
$mypdf->SetFont("Arial","",11);
$mypdf->Cell(95,8,"Credit Balance (Previous Month):",0,0,"L");
$mypdf->Cell(95,8,number_format($sum2),0,1,"R");
$mypdf->Cell(95,8,"Debit Balance (Previous Month):",0,0,"L");
$mypdf->Cell(95,8,number_format($sum3),0,1,"R");
$mypdf->Cell(95,8,"Balance for Current Month:",0,0,"L");
$mypdf->Cell(95,8,number_format($totalBalance2),0,1,"R");
$mypdf->Ln(15);


// --- SIGNATURE SECTION ---
$mypdf->Cell(100,10,"Parish Priest Signature: ____________________",0,0,"L");
$mypdf->Cell(90,10,"Date: ____________________",0,1,"L");
$mypdf->Cell(100,10,"Diocesan Financial Admin Signature: _________",0,0,"L");
$mypdf->Cell(90,10,"Date: ____________________",0,1,"L");


$mypdf->Output('I', 'Monthly_Summary.pdf');
?>
