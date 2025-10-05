<?php 
require_once('../classes/main_class.php');
session_start();
	$category = $main->clean(strtoupper($_POST['category']));
	$main = new main();
		$sql = "SELECT * FROM expenditure_categories WHERE `categories_item` ='".$category."'";
		$query = $main->query($sql);
		$num_rows = $main->num_rows($query);
		if($num_rows==1){
			echo 1;
		}else{
			echo 0;
			$sql = "INSERT INTO `expenditure_categories` (categories_item,added_by,date_time_added) VALUES('".$category."','admin',now())";
			$query = $main->query($sql);
		}
?>