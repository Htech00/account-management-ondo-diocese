<?php 
require_once('../fpdf/fpdf.php');
require_once('../Controllers/classes/db_class.php');
require_once('../Controllers/classes/main_class.php');
require_once('../Controllers/classes/result_class.php');

$main = new main();
$result_class = new Result();

$year = $_GET['p'];
$date = $main->clean($year);

// Queries
$sql = "SELECT * FROM `income_category_amount_entry` WHERE YEAR(date_added)='".$date."'";
$query = $main->query($sql);

$sqlSumCat = "SELECT SUM(amount) AS value_sum FROM `income_category_amount_entry` WHERE YEAR(date_added)='".$year."'";
$querySumCat = $main->query($sqlSumCat);
$rowSumCat = $main->fetch_array($querySumCat);
$sum = $rowSumCat['value_sum'] ?? 0;

$sqlSumCat1 = "SELECT SUM(amount) AS value_sum FROM `expenditure_category_amount_entry` WHERE YEAR(date_added)='".$year."'";
$querySumCat1 = $main->query($sqlSumCat1);
$rowSumCat1 = $main->fetch_array($querySumCat1);
$sum1 = $rowSumCat1['value_sum'] ?? 0;

$sqlSumCat2 = "SELECT SUM(amount) AS value_sum FROM `income_category_amount_entry` WHERE YEAR(date_added)='".($year - 1)."'";
$querySumCat2 = $main->query($sqlSumCat2);
$rowSumCat2 = $main->fetch_array($querySumCat2);
$sum2 = $rowSumCat2['value_sum'] ?? 0;

$sqlSumCat3 = "SELECT SUM(amount) AS value_sum FROM `expenditure_category_amount_entry` WHERE YEAR(date_added)='".($year - 1)."'";
$querySumCat3 = $main->query($sqlSumCat3);
$rowSumCat3 = $main->fetch_array($querySumCat3);
$sum3 = $rowSumCat3['value_sum'] ?? 0;

// Extend FPDF to handle watermark and auto page break
class PDF extends FPDF {
    function Header() {
        // Watermark image (visible on every page)
        $this->Image('../images/watermark.png', 25, 50, 160, 200);
        if($this->PageNo() == 1){
            // Logo and Header text only on first page
            $this->Image("../images/loggo.png",10,10,18,20);
            $this->SetFont('Arial','B',20);
            $this->SetY(15);
            $this->SetX(30);
            $this->Cell(17,1,"CATHOLIC DIOCESE OF ONDO",0,1);
            $this->Ln(6);
            $this->SetFont('Arial','B',12);
            $this->SetX(40);
            $this->Cell(17,1,"ACCOUNT MANAGEMENT SYSTEM",0,1);
            $this->Ln(5);
            $this->SetFont('Arial','B',12);
            $this->SetX(40);
            $this->Cell(17,1,"Mary Help of Christians Parish, Akure",0,1);
            $this->SetFont('Arial','B',16);
            $this->SetTextColor(123,127,193);
            $this->SetX(80);
            $this->Cell(0,15,"YEARLY SUMMARY",0,1,'L');
            $this->SetFont('Arial','I',10);
            $this->SetTextColor(0,0,0);
            $this->Ln(5);
        }
    }

    function Footer() {
        $this->SetY(-35);
        $this->SetTextColor(0,0,0);
        $this->SetFont('Arial',"B",'7');
        $this->Ln(3);
        $this->Cell(60,5,"Powered By: Salesian Centre for ICT","TR");
        $datePrinted = date("d-m-Y, H:i:s");
        $this->Cell(130,5,"Date Printed: $datePrinted","B",1,"R");
        $this->SetFont('Arial','I',9);
        $this->Cell(100,10,date('Y')." (c) Catholic Diocese of Ondo.",0,0,'L');
        $this->SetFont('Arial','',10);
        $this->Cell(90,10,"Page ".$this->PageNo(),0,0,"R");
    }
}

$mypdf = new PDF();
$mypdf->SetTopMargin(20);
$mypdf->SetAutoPageBreak(true, 40);
$mypdf->AddPage();
$mypdf->SetTitle("Yearly Summary Slip PDF", false);

// ===== Income Section =====
$mypdf->SetFont("Arial","B",14);
$mypdf->SetFillColor(255,255,255);
$mypdf->Cell(190,10,"PREVIOUS YEAR INCOME = #".$sum2,1,1,"C",TRUE);
$mypdf->Ln(5);

$mypdf->SetTextColor(255,255,255);
$mypdf->SetFillColor(100,100,100);
$mypdf->Cell(190,8,"INCOME SUMMARY","",1,"C",TRUE);
$mypdf->SetTextColor(49,50,135);
$mypdf->SetFillColor(255,255,255);
$mypdf->SetFont("Arial","B",12);
$mypdf->Cell(10,8,"#",1,0,"C",TRUE);
$mypdf->Cell(80,8,"Category",1,0,"C",TRUE);
$mypdf->Cell(80,8,"Category Item",1,0,"C",TRUE);
$mypdf->Cell(20,8,"Amount",1,1,"C",TRUE);
$mypdf->SetFont("Arial","",10);

$no = 0;
while($fetch = $main->fetch_array($query)) {
    if($mypdf->GetY() > 250){ // overflow fix
        $mypdf->AddPage();
    }
    $no++;
    $mypdf->Cell(10,8,$no,1,0,"C");
    $mypdf->Cell(80,8,$fetch['categories_item'],1,0,"C");
    $mypdf->Cell(80,8,$fetch['sub_categories'],1,0,"C");
    $mypdf->Cell(20,8,$fetch['amount'],1,1,"C");
}

$mypdf->SetFillColor(100,100,100);
$mypdf->SetTextColor(255,255,255);
$mypdf->SetFont("Arial","B",12);
$mypdf->Cell(90,8,"","",0,"C",TRUE);
$mypdf->Cell(80,8,"Total Income For The YEAR","",0,"C",TRUE);
$mypdf->Cell(20,8,$sum,"",1,"C",TRUE);

// ===== Expenditure Section =====
$mypdf->Ln(10);
$mypdf->SetTextColor(255,255,255);
$mypdf->SetFillColor(100,100,100);
$mypdf->SetFont("Arial","B",14);
$mypdf->Cell(190,8,"EXPENDITURE SUMMARY","",1,"C",TRUE);
$mypdf->SetTextColor(49,50,135);
$mypdf->SetFillColor(255,255,255);
$mypdf->SetFont("Arial","B",12);
$mypdf->Cell(10,8,"#",1,0,"C",TRUE);
$mypdf->Cell(80,8,"Category",1,0,"C",TRUE);
$mypdf->Cell(80,8,"Category Item",1,0,"C",TRUE);
$mypdf->Cell(20,8,"Amount",1,1,"C",TRUE);

$sql1 = "SELECT * FROM `expenditure_category_amount_entry` WHERE YEAR(date_added)='".$date."'";
$query1 = $main->query($sql1);
$no1 = 0;
$mypdf->SetFont("Arial","",10);
while($fetch1 = $main->fetch_array($query1)) {
    if($mypdf->GetY() > 250){ // overflow fix
        $mypdf->AddPage();
    }
    $no1++;
    $mypdf->Cell(10,8,$no1,1,0,"C");
    $mypdf->Cell(80,8,$fetch1['categories_item'],1,0,"C");
    $mypdf->Cell(80,8,$fetch1['sub_categories'],1,0,"C");
    $mypdf->Cell(20,8,$fetch1['amount'],1,1,"C");
}

$mypdf->SetFillColor(100,100,100);
$mypdf->SetTextColor(255,255,255);
$mypdf->SetFont("Arial","B",12);
$mypdf->Cell(90,8,"","",0,"C",TRUE);
$mypdf->Cell(80,8,"Total Expenditure For The YEAR","",0,"C",TRUE);
$mypdf->Cell(20,8,$sum1,"",1,"C",TRUE);

// ===== Balance Section =====
$mypdf->Ln(15);
$totalBalance = "#".($sum - $sum1);
$totalBalance1 = "#".($sum2 - $sum3);

$mypdf->SetFont("Arial","B",14);
$mypdf->SetTextColor(3,1,0);
$mypdf->Cell(160,10,"BALANCE FOR THE YEAR",0,0,"L");
$mypdf->Cell(30,10,$totalBalance,0,1,"L");
$mypdf->Cell(160,10,"BALANCE PREVIOUS YEAR ENDING",0,0,"L");
$mypdf->Cell(30,10,$totalBalance1,0,1,"L");
$mypdf->Ln(15);
$mypdf->Cell(120,15,"Parish Priest Signature _________________","TL","L");
$mypdf->Cell(70,15,"Date___________________","TR","R");
$mypdf->Ln(10);
$mypdf->Cell(120,15,"Diocesan Financial Admin Signature ___________","L","L");
$mypdf->Cell(70,15,"Date___________________","R","R");

$mypdf->Output();
?>
