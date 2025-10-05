<?php 
require_once('../classes/main_class.php');
session_start();
	$category = $main->clean($_POST['incomeSubCategory']);
	$categoryValue = $main->clean(strtoupper($_POST['categoryValue']));
	$main = new main();
		$sql = "SELECT * FROM income_sub_categories WHERE `categories_item` ='".$category."' and  `sub_categories` ='".$categoryValue."'";
		$query = $main->query($sql);
		$num_rows = $main->num_rows($query);
		if($num_rows==1){
			echo 1;
		}else{
			echo 0;
			$sql = "INSERT INTO `income_sub_categories` (categories_item,sub_categories,added_by,date_time_added) VALUES('".$category."','".$categoryValue."','admin',now())";
			$query = $main->query($sql);
		}
?>