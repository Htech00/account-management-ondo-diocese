<?php 
session_start();
if (!(isset($_SESSION['username']))){
	header("location:../index.php");
}
$username=ucwords($_SESSION['username']);
require_once("../Controllers/classes/main_class.php"); 
require_once("../Controllers/classes/user_class.php"); 
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <!-- Meta, title, CSS, favicons, etc. -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Welcome to AMS</title>

  <!-- Bootstrap core CSS -->

  <link href="../css/bootstrap.min.css" rel="stylesheet">

  <link href="../css/font-awesome.min.css" rel="stylesheet">
  <link href="../css/animate.min.css" rel="stylesheet">

  <!-- Custom styling plus plugins -->
  <link href="../css/custom.css" rel="stylesheet">

  <link href="../css/icheck/flat/green.css" rel="stylesheet" />
  <link href="../css/floatexamples.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="../css/bootstrap-datepicker3.css">
  <link rel="shortcut icon" href="../images/loggo.png">



  <!--[if lt IE 9]>
        <script src="../assets/js/ie8-responsive-file-warning.js"></script>
        <![endif]-->

  <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
  <!--[if lt IE 9]>
          <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
          <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->

</head>


<body class="nav-md">
	
  <div class="container body">


    <div class="main_container">

      <div class="col-md-3 left_col">
        <div class="left_col scroll-view">

          <div class="navbar nav_title" style="border: 0;">
            <a href="index.php" class="site_title"><i class="fa fa-paw"></i> <span>A.M.S Program!</span></a>
          </div>
          <div class="clearfix"></div>

          <!-- menu prile quick info -->
          <div class="profile">
            <div class="profile_pic">
              <img src="../images/loggo.png" alt="..." class="img-circle profile_img">
            </div>
            <div class="profile_info">
              <span>Welcome,</span>
              <h2><?php echo $username ?></h2>
            </div>
          </div>
          <!-- /menu prile quick info -->

          <br />

          <!-- sidebar menu -->
          <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">

            <div class="menu_section">
              <h3>General</h3>
              <ul class="nav side-menu">
                <li><a><i class="fa fa-money text-primary"></i>Income<span class="fa fa-chevron-down"></span></a>
                	<ul class="nav child_menu" style="display: none">
                	<?php echo $user->listIncomeCategories(); ?>
                    </ul>
                 <!-- <ul class="nav child_menu" style="display: none">
                    <li><a href="index.php?p=add-categories"><i class="fa fa-plus text-primary"></i> Add Categories</a>
                    </li>
                    <li><a href="index.php?p=add-sub-categories"><i class="fa fa-plus text-warning"></i> Add Sub Categories</a>
                    </li>
                  </ul>-->
                </li>
               <li><a><i class="fa fa-recycle text-success"></i>Expenditure<span class="fa fa-chevron-down"></span></a>
               <ul class="nav child_menu" style="display: none">
               <?php echo $user->listExpenditureCategories(); ?>
               </ul>
                 <!-- <ul class="nav child_menu" style="display: none">
                    <li><a href="index.php?p=add-categories"><i class="fa fa-plus text-primary"></i> Add Categories</a>
                    </li>
                    <li><a href="index.php?p=add-sub-categories"><i class="fa fa-plus text-warning"></i> Add Sub Categories</a>
                    </li>
                  </ul>-->
                </li>
                <!--<li><a><i class="fa fa-pie-chart text-warning"></i>Income Summary<span class="fa fa-chevron-down"></span></a>
               		<ul class="nav child_menu" style="display: none">
                        <li><a target="new" href="list-daily-income.php"><i class="fa fa-eye text-primary"></i> Daily Income</a>
                        </li>
                        <li><a href="index.php?p=income-weekly-summary"><i class="fa fa-list-alt text-warning"></i> Weekly Income</a>
                        </li>
                        <li><a href="index.php?p=income-monthly-summary"><i class="fa fa-list-ul text-success"></i> Monthly Income</a>
                        </li>
                        <li><a href="index.php?p=income-yearly-summary"><i class="fa fa-outdent text-danger"></i> Yearly Income</a>
                        </li>
                    </ul>
                </li>-->
                <!--<li><a><i class="fa fa-money text-danger"></i>Expenditure Summary<span class="fa fa-chevron-down"></span></a>
               		<ul class="nav child_menu" style="display: none">
                        <li><a href="index.php?p=expenditure-daily-summary"><i class="fa fa-eye text-primary"></i> Daily Expenditure</a>
                        </li>
                        <li><a href="index.php?p=expenditure-weekly-summary"><i class="fa fa-list-alt text-warning"></i> Weekly Expenditure</a>
                        </li>
                        <li><a href="index.php?p=expenditure-monthly-summary"><i class="fa fa-list-ul text-success"></i> Monthly Expenditure</a>
                        </li>
                        <li><a href="index.php?p=expenditure-yearly-summary"><i class="fa fa-outdent text-danger"></i> Yearly Expenditure</a>
                        </li>
                    </ul>
                </li>-->
              </ul>
            </div> 	 	 	

          </div>
          <!-- /sidebar menu -->

          <!-- /menu footer buttons -->
          <div class="sidebar-footer hidden-small">
            <a data-toggle="tooltip" data-placement="top" title="Settings">
              <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
            </a>
            <a data-toggle="tooltip" data-placement="top" title="FullScreen">
              <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
            </a>
            <a data-toggle="tooltip" data-placement="top" title="Lock">
              <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
            </a>
            <a data-toggle="tooltip" href="../index.php?logout" data-placement="top" title="Logout">
              <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
            </a>
          </div>
          <!-- /menu footer buttons -->
        </div>
      </div>

      <!-- top navigation -->
      <div class="top_nav">

        <div class="nav_menu">
          <nav class="" role="navigation">
            <div class="nav toggle">
              <a id="menu_toggle"><i class="fa fa-bars"></i></a>
            </div>

            <ul class="nav navbar-nav navbar-right">
              <li class="">
                <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                  <img src="../images/loggo.png" alt=""><?php echo $username ?>
                  <span class=" fa fa-angle-down"></span>
                </a>
                <ul class="dropdown-menu dropdown-usermenu animated fadeInDown pull-right">
                  <li><a href="../index.php?logout"><i class="fa fa-sign-out pull-right"></i> Log Out</a>
                  </li>
                </ul>
              </li>
            </ul>
          </nav>
        </div>

      </div>
      <!-- /top navigation -->


      <!-- page content -->
      <div class="right_col" role="main">
      
			<div class="row">
                    <div class="col-lg-12">
                    <div id="alert" class="bg-success" style="padding:20px; display:none"></div>
                        <h1 class="page-header text-info">
                           
                        </h1>
                        <ol class="breadcrumb">
                            <li class="active">
                                <i class="fa fa-dashboard"></i> Dashboard
                            </li>
                        </ol>
                    </div>
                </div>
                <!-- /.row -->

                <div class="row">
                    <div class="col-lg-12">
                        <div class="alert alert-info alert-dismissable"id="incomeExpenditure">
                            <span style="font-family:'Arial Black', Gadget, sans-serif; font-size:36px"  >TOTAL INCOME FOR TODAY: #<?php echo $user->getTotalIncomeDaily(); ?>.00</span>
                        </div>
                        <div class="alert alert-warning alert-dismissable" id="expenditureTotal" >
                            <span style="font-family:'Arial Black', Gadget, sans-serif; font-size:36px;">TOTAL EXPENDITURE FOR TODAY: #<?php echo $user->getTotalExpenditureDaily(); ?>.00 </span>
                        </div>
                    </div>
                </div>
                <!-- /.row -->
                <hr />
                <div class="row" style="margin:5px auto;">

                	<div class="col-xs-8 col-sm-8 col-md-8 col-lg-8">
                     <table class="table table-striped table-responsive table-hover" id="resultTable">
                     	<div id="Emptycategory">
                        </div>
                    </table>
                    </div>
                </div>

        
        <!-- footer content -->

      <!-- /page content -->

    </div>
</div>
</div>
  <div id="custom_notifications" class="custom-notifications dsp_none">
    <ul class="list-unstyled notifications clearfix" data-tabbed_notifications="notif-group">
    </ul>
    <div class="clearfix"></div>
    <div id="notif-group" class="tabbed_notifications"></div>
  </div>
	<script src="../js/jquery.min.js"></script>

  <script src="../js/bootstrap.min.js"></script>
  <script type="text/javascript" src="../assets/js/myJs.js"></script>
  <script type="text/javascript" src="../assets/js/myscript.js"></script>
  <script src="../js/bootstrap-datepicker.js"></script>
    <script src="../js/bootstrap-datepicker.de.js"></script>
	
 
  <!-- bootstrap progress js -->
  <script src="../js/progressbar/bootstrap-progressbar.min.js"></script>
  <script src="../js/nicescroll/jquery.nicescroll.min.js"></script>
  <!-- icheck -->
  <script src="../js/icheck/icheck.min.js"></script>
  <!-- daterangepicker -->
  <script type="text/javascript" src="../js/moment/moment.min.js"></script>
  <script type="text/javascript" src="../js/datepicker/daterangepicker.js"></script>

  <!-- chart js -->


  <script src="../js/custom.js"></script>


 

  <!-- worldmap -->

  <!-- pace -->
  <script src="../js/pace/pace.min.js"></script>
 
  <!-- skycons -->
  <script src="../js/skycons/skycons.min.js"></script>
  <script>
    var icons = new Skycons({
        "color": "#73879C"
      }),
      list = [
        "clear-day", "clear-night", "partly-cloudy-day",
        "partly-cloudy-night", "cloudy", "rain", "sleet", "snow", "wind",
        "fog"
      ],
      i;

    for (i = list.length; i--;)
      icons.set(list[i], list[i]);

    icons.play();
  </script>

  <!-- dashbord linegraph -->
 
  <!-- /dashbord linegraph -->
  <!-- datepicker -->
  <script type="text/javascript">
    $(document).ready(function() {

      var cb = function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        //alert("Callback has fired: [" + start.format('MMMM D, YYYY') + " to " + end.format('MMMM D, YYYY') + ", label = " + label + "]");
      }

      var optionSet1 = {
        startDate: moment().subtract(29, 'days'),
        endDate: moment(),
        minDate: '01/01/2012',
        maxDate: '12/31/2015',
        dateLimit: {
          days: 60
        },
        showDropdowns: true,
        showWeekNumbers: true,
        timePicker: false,
        timePickerIncrement: 1,
        timePicker12Hour: true,
        ranges: {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        opens: 'left',
        buttonClasses: ['btn btn-default'],
        applyClass: 'btn-small btn-primary',
        cancelClass: 'btn-small',
        format: 'MM/DD/YYYY',
        separator: ' to ',
        locale: {
          applyLabel: 'Submit',
          cancelLabel: 'Clear',
          fromLabel: 'From',
          toLabel: 'To',
          customRangeLabel: 'Custom',
          daysOfWeek: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
          monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
          firstDay: 1
        }
      };
      $('#reportrange span').html(moment().subtract(29, 'days').format('MMMM D, YYYY') + ' - ' + moment().format('MMMM D, YYYY'));
      $('#reportrange').daterangepicker(optionSet1, cb);
      $('#reportrange').on('show.daterangepicker', function() {
        console.log("show event fired");
      });
      $('#reportrange').on('hide.daterangepicker', function() {
        console.log("hide event fired");
      });
      $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
        console.log("apply event fired, start/end dates are " + picker.startDate.format('MMMM D, YYYY') + " to " + picker.endDate.format('MMMM D, YYYY'));
      });
      $('#reportrange').on('cancel.daterangepicker', function(ev, picker) {
        console.log("cancel event fired");
      });
      $('#options1').click(function() {
        $('#reportrange').data('daterangepicker').setOptions(optionSet1, cb);
      });
      $('#options2').click(function() {
        $('#reportrange').data('daterangepicker').setOptions(optionSet2, cb);
      });
      $('#destroy').click(function() {
        $('#reportrange').data('daterangepicker').remove();
      });
    });
  </script>

  <!-- /datepicker -->
  <!-- /footer content -->
</body>

</html>
