<?php 
require_once('../classes/main_class.php');  
$main=new main;
$username = $_POST['username'];
$newPassword = md5($_POST['newPassword']);
$oldPassword = md5($_POST['oldPassword']);
		$sql ="Select * from admin where username = '".$username."' and password ='".$oldPassword."'";
		$sql_run = $main->query($sql);
		$num_rows = $main->num_rows($sql_run);
		if ($num_rows==1){
			echo "0";
			$update="UPDATE `admin` SET `password` ='".$newPassword."' WHERE username = '".$username."' LIMIT 1";
			$sql_run = $main->query($update);
		}else{
			echo "1";
			
}
		
?>