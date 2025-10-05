<?php $admin = new adminClass;?>
<!-- top tiles -->
<style>
.title {
	font-size:65px;
	text-align:center;
	font-family:rakkas;
}
.time {
	font-size:50px;
	text-align:center;
	font-family:rakkas;
}
.date {
	font-size:50px;
	text-align:center;
	font-family:rakkas;
}
.loggo {
	width:300px;
	height:300px;
	border-radius:300px;
}
</style>
        <div class="row tile_count">
          <div class="animated flipInY col-md-3 col-sm-12 col-xs-12 tile_stats_count">
            <div class="left"></div>
            <div class="right">
              <span class="count_top"><i class="fa fa-group"></i> Total Users</span>
              <div class="count text-primary"><?php echo $admin->getTotalUser(); ?></div>
            </div>
          </div>
          <div class="animated flipInY col-md-3 col-sm-12 col-xs-12 tile_stats_count">
            <div class="left"></div>
            <div class="right">
              <span class="count_top"><i class="fa fa-group"></i> Total Admin</span>
              <div class="count text-warning"><?php echo $admin->getTotalAdmin(); ?></div>
            </div>
          </div>
          <div class="animated flipInY col-md-3 col-sm-12 col-xs-12 tile_stats_count">
            <div class="left"></div>
            <div class="right">
              <span class="count_top"><i class="fa fa-user"></i> Total Income Category</span>
              <div class="count text-success"><?php echo $admin->getTotalIncomeCategory(); ?></div>
            </div>
          </div>
          <div class="animated flipInY col-md-3 col-sm-12 col-xs-12 tile_stats_count">
            <div class="left"></div>
            <div class="right">
              <span class="count_top"><i class="fa fa-user"></i> Total Expenditure Category</span>
              <div class="count text-danger"><?php echo $admin->getTotalExpenditureCategory(); ?></div>
            </div>
          </div>

        </div><hr />
        <!-- /top tiles -->
        <div class="row">
        	<div class="col-lg-3 col-md-3 col-xs-12 col-sm-12">
                	<img src="../images/loggo.png" class="loggo" />
            </div>
        	<div class="col-lg-9 col-md-9 col-xs-12 col-sm-12">
            	<div class="title text-primary">
                CATHOLIC DIOCES<br /> OF ONDO<br />
                MONTHLY RETURNS
                </div><br />
                <div class="time" id="time">
                
                </div>
            </div>
        </div>
        <script>
var today = new Date();
var dd = today.getDate();
var mm = today.getMonth()+1; //January is 0!
var yyyy = today.getFullYear();
if(dd<10) {
  dd='0'+dd
} 

if(mm<10) {
  mm='0'+mm
} 

var myVar=setInterval(function(){myTimer()},1000);

function myTimer() {
    var d = new Date();
    document.getElementById("time").innerHTML = d.toLocaleTimeString();
}
</script>