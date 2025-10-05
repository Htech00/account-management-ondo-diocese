<?php 
require_once('../fpdf/fpdf.php');
require_once('../Controllers/classes/db_class.php');
require_once('../Controllers/classes/main_class.php');
require_once('../Controllers/classes/result_class.php');
$main = new main();
$result_class = new Result();
//income summary query
$day=$_GET['p'];
$month=$_GET['m'];
$year=$_GET['y'];
$date = $main->clean($year."-".$month."-".$day);
$sql = "SELECT * FROM `income_category_amount_entry` WHERE DATE(date_added)='".$date."'";
$query = $main->query($sql);


$mypdf=new FPDF();

$mypdf->SetTopMargin(10);
$mypdf->AddPage();
$mypdf->SetTitle("Daily Summary"." Slip PDF",false);

$mypdf->SetFont('Arial','B',14);
		$mypdf->SetDrawColor(100,0,0); //Change the border color to red
		$mypdf->SetX(70);
		$mypdf->Cell(17,1,"ACCOUNT MANAGEMENT SYSTEM",0,1);
		$mypdf->SetFont('Arial','B',16);
		$mypdf->SetTextColor(123,127,193);
		$mypdf->SetX(80);
		$mypdf->Cell(0,15,"DAILY SUMMARY",0,1,'L');
		// Arial italic 10
		$mypdf->setfont('Arial','I',10);
		$mypdf->Cell(0,0.2,"","TB",1);
		$mypdf->SetTextColor(0,0,0);
		$mypdf->SetDrawColor(0,0,0); //Change the border color to red
		
		//Income Summary
		$mypdf->SetY(30);
		$mypdf->SetTextColor(255,255,255);
		$mypdf->SetFillColor(129,135,49);
		$mypdf->SetFont("","B",25);
		$mypdf->Cell(190,10,"INCOME SUMMARY","",0,"C",TRUE);
		$mypdf->SetFont("","B",14);
		$mypdf->SetY(50);
		$mypdf->SetTextColor(255,255,255);
		$mypdf->SetFillColor(49,50,135);
		$mypdf->Cell(10,10,"#",1,0,"C",TRUE);
		$mypdf->SetFont("","B",12);
		$mypdf->Cell(80,10,"Category",1,0,"C",TRUE);
		$mypdf->SetFont("","B",12);
		$mypdf->Cell(80,10,"Category Item",1,0,"C",TRUE);
		$mypdf->SetFont("","B",12);
		$mypdf->Cell(20,10,"Amount",1,0,"C",TRUE);
		$mypdf->Ln(5);
		
		$mypdf->SetFont("helvetica","",12); // Change the font style
		$no = 0;
		
		$fetches = array();
		while($fetch = $main->fetch_array($query)){
			$fetches[] = $fetch;
			$sql1 = 'SELECT * FROM `income_categories` WHERE `id`='.$fetch['categories_item'].'';
					$query1 = $main->query($sql1);
					$getCategoryItem = $main->fetch_array($query1);
					$category_item = $getCategoryItem['categories_item'];
			
			
		}
		foreach ($fetches as $fetch => $value){
			$no = $no+1;
			$mypdf->Ln(5);
			//$no = $no+1;
			$mypdf->SetTextColor(49,50,135);
			$mypdf->SetFont("","",10);
			$mypdf->Cell(10,5,$no,1,0,"C");
			$mypdf->SetFont("","",10);
			$mypdf->Cell(80,"5",$category_item,1,0,"CL");
			$mypdf->SetFont("","",10);
			$mypdf->Cell(80,5,$value['sub_categories'],1,0,"C");
			$mypdf->SetFont("","",10);
			$mypdf->Cell(20,5,$value['amount'],1,0,"C");
		}
				
		//Expenditure Summary
		$mypdf->SetY(100);
		$mypdf->SetTextColor(255,255,255);
		$mypdf->SetFillColor(49,50,135);
		$mypdf->SetFont("","B",25);
		$mypdf->Cell(190,10,"EXPENDITURE SUMMARY","",0,"C",TRUE);
		$mypdf->SetFont("","B",14);
		$mypdf->SetY(120);
		$mypdf->SetTextColor(255,255,255);
		$mypdf->SetFillColor(129,135,49);
		$mypdf->Cell(10,10,"#",1,0,"C",TRUE);
		$mypdf->SetFont("","B",12);
		$mypdf->Cell(80,10,"Category",1,0,"C",TRUE);
		$mypdf->SetFont("","B",12);
		$mypdf->Cell(80,10,"Category Item",1,0,"C",TRUE);
		$mypdf->SetFont("","B",12);
		$mypdf->Cell(20,10,"Amount",1,0,"C",TRUE);
		$mypdf->Ln(5);
		
		$mypdf->SetFont("helvetica","",12); // Change the font style
		$no1 = 0;
		//expenditure summary query
$sql1 = "SELECT * FROM `expenditure_category_amount_entry` WHERE DATE(date_added)='".$date."'";
$query1 = $main->query($sql1);
		
		$fetches1 = array();
		while($fetch1 = $main->fetch_array($query1)){
			$fetches1[] = $fetch1;
			$sql2 = 'SELECT * FROM `expenditure_categories` WHERE `id` ='.$fetch1['categories_item'].'';
					$query2 = $main->query($sql2);
					$getCategoryItem1 = $main->fetch_array($query2);
					$category_item1 = $getCategoryItem1[1];
			
			
		}
		foreach ($fetches1 as $fetch2 => $values){
			$no1 = $no1+1;
			$mypdf->Ln(5);
			$mypdf->SetTextColor(129,135,49);
			$mypdf->SetFont("","",10);
			$mypdf->Cell(10,5,$no1,1,0,"C");
			$mypdf->SetFont("","",10);
			$mypdf->Cell(80,"5",$category_item1,1,0,"CL");
			$mypdf->SetFont("","",10);
			$mypdf->Cell(80,5,$values['sub_categories'],1,0,"C");
			$mypdf->SetFont("","",10);
			$mypdf->Cell(20,5,$values['amount'],1,0,"C");
		}
		
		// Position at 1.5 cm from bottom
		$mypdf->SetTextColor(0,0,0);
		$mypdf->SetY(-40);
		$mypdf->SetDrawColor(180,0,0); //Change the border color to red
		// Set font
		$mypdf->SetFont('Arial',"B",'7');
		// Draw line with date printed
		$mypdf->Ln(3);
		$mypdf->Cell(60,5,"Powered By: N-TECH INFORMATION SYSTEMS","TR");
		$date = date("d-m-".date('Y').", H:m:s");
		$mypdf->Cell(130,5,"Date Printed: $date","B",1,"R");
		// Arial italic 8
		$mypdf->SetFont('Arial','I',9);
		// Footer informations
		$mypdf->Cell(100,10,date('Y')." (c) ACCOUNT MANAGEMENT SYSTEM.",0,0,'L');
		$mypdf->SetFont('Arial','',10);
		$mypdf->Cell(90,10,"Page ".$mypdf->PageNo(),0,0,"R");
		
			
$mypdf->Output();
?>
