<?php 
require_once('../classes/db_class.php');
require_once('../classes/main_class.php');
require_once('../classes/admin_class.php');

if(isset($_GET['action']) && $_GET['action']!== ""){
	switch($_GET['action']){
		/*case "Login":
			$username = $mainClass->clean($_POST['username']);
			$password = $mainClass->clean($_POST['password']);
			$LoginCheck  = $mainClass->AdminLogin($username,$password,'admin','cathan_admin');
			break;
		case "addvol_numb":
			$issn_num =  $mainClass->clean($_POST['issn_num']);
			$year_vol =  $mainClass->clean($_POST['year_vol']);
			$admin->addvol_numb($issn_num,$year_vol);
			break;
		case "updateNews":
			$title =$_POST['newsTitle'];
			$body = $_POST['newsBody'];
			$id = $_POST['id'];
			$admin->updateNews($title,$body,$id);
			break;*/
		case "delIncomeCategory":
			$delIncomeCategories = $main->clean($_POST['value']);
			$main->Deletedata($delIncomeCategories,'income_categories','id');
			break;
		case "getIncomeCategories":
			$admin->listIncomeCategories();
			break;
		case "delIncomeSubCategory":
			$delIncomeSubCategories = $main->clean($_POST['value']);
			$main->Deletedata($delIncomeSubCategories,'income_sub_categories','id');
			break;
		case "getIncomeSubCategories":
			$admin->listIncomeSubCategories();
			break;
		case "delExpenditureCategory":
			$delExpenditureCategories = $main->clean($_POST['value']);
			$main->Deletedata($delExpenditureCategories,'expenditure_categories','id');
			break;
		case "getExpenditureCategories":
			$admin->listExpenditureCategories();
			break;
		case "delExpenditureSubCategory":
			$delExpenditureSubCategories = $main->clean($_POST['value']);
			$main->Deletedata($delExpenditureSubCategories,'expenditure_sub_categories','id');
			break;
		case "getExpenditureSubCategories":
			$admin->listExpenditureSubCategories();
			break;
		case "delAdmin":
			$delAdmin = $main->clean($_POST['value']);
			$main->Deletedata($delAdmin,'admin','id');
			break;
		case "getAdmin":
			$admin->listAdmin();
			break;
		case "delUser":
			$delUser = $main->clean($_POST['value']);
			$main->Deletedata($delUser,'user','id');
			break;
		case "getUser":
			$admin->listUser();
			break;
		case "updateDailyIncome":
			$amount =$_POST['amount'];
			$id = $_POST['id'];
			$admin->updateDailyIncome($amount,$id);
			break;
		case "delDailyIncome":
			$delDailyIncome = $main->clean($_POST['value']);
			$main->Deletedata($delDailyIncome,'income_category_amount_entry','id');
			break;
		case "getDailyIncome":
			$admin->list_daily_income();
			break;
		case "updateDailyExpenditure":
			$amount =$_POST['amount'];
			$id = $_POST['id'];
			$admin->updateDailyExpenditure($amount,$id);
			break;
		case "delDailyExpenditure":
			$delDailyExpenditure = $main->clean($_POST['value']);
			$main->Deletedata($delDailyExpenditure,'expenditure_category_amount_entry','id');
			break;
		case "getDailyExpenditure":
			$admin->list_daily_expenditure();
			break;
		case "updateMonthlyIncome":
			$amount =$_POST['amount'];
			$id = $_POST['id'];
			$admin->updateMonthlyIncome($amount,$id);
			break;
		case "updateMonthlyExpenditure":
			$amount =$_POST['amount'];
			$id = $_POST['id'];
			$admin->updateMonthlyExpenditure($amount,$id);
			break;
	}
} else {
	return false;
}

?>