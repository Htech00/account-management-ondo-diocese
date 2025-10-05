<?php 
session_start();
if (isset($_GET['logout'])){
	session_destroy();
}
require_once("Controllers/classes/main_class.php"); 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>


	<!-- General meta information -->
	<title>Welcome to AMS</title>
	<meta name="keywords" content="" />
	<meta name="description" content="" />
	<meta name="robots" content="index, follow" />
	<meta charset="utf-8" />
	<!-- // General meta information -->
	
	
	

	<!-- Load stylesheets -->
	<link type="text/css" rel="stylesheet" href="css/style.css" media="screen" />
    <link type="text/css" rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link type="text/css" rel="stylesheet" href="assets/css/font-awesome.min.css" />
    <link rel="shortcut icon" href="images/loggo.png">
	<!-- // Load stylesheets -->
</head>
<body>
	<div class="row">
    	<div id="main-wrapper" class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                <form>
                    <div id="wrapper" class="col-sm-4 col-xs-4 col-md-4 col-lg-4">
                        <h2><i class="fa fa-lock"></i>&nbsp;&nbsp;LOGIN</h2>
                        <hr />
                        <div id="msg" class="col-xs-12 col-sm-12 col-md-12 col-lg-12"></div>
                        
                        <div id="wrappermiddle">
                        	<div class="row">
                            	<div class="col-sm-12 col-xs-12 col-md-12 col-lg-12 form-group">
     
                            		<input type="text" placeholder="Username" class="col-sm-12 col-xs-12 col-md-12 col-lg-12 form-control" id="username" />
                                    
                                </div>
                                
                                <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
                            		<input type="password" placeholder="Password" class="col-sm-12 col-xs-12 col-md-12 col-lg-12 form-control" id="password" />
                                </div>
                            </div>
                
                            <div id="submitBtn">
                                <button type="button" class="btn btn-lg btn-success" style="width:320px;" onclick="Login()" id="submit1"><i class="fa fa-sign-in"></i>&nbsp;&nbsp;Sign In</button>
                            </div>
                        </div>
                    </div>
              </form>
               <div id="page-title" class="col-sm-8 col-xs-8 col-md-8 col-lg-8">
                	<span class="text-primary">WELCOME TO</span><br />
                    <span class="text-success"><H1>CATHOLIC DIOCESE OF ONDO.</H1></span>
                    <span class="text-success"><H1>ACCOUNT MANAGEMENT SYSTEM</H1></span> <span class="text-primary"><small>(A.M.S)</small></span>
              </div>
              
        	</div>
        </div>
</body>
<!-- Load Javascript -->
	<script type="text/javascript" src="./js/jquery.js"></script>
    <script type="text/javascript" src="js/bootstrap.min.js"></script>
    <script type="text/javascript" src="assets/js/myJs.js"></script>
    <script type="text/javascript" src="assets/js/login.js"></script>
    <script type="text/javascript" src="assets/js/countdown.js"></script>
	<!-- // Load Javascipt -->
</html>