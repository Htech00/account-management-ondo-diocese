
				<div class="row">
                	<div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                	<label for="day">Day</label>
                    </div>
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                	<label for="day">Day</label>
                    </div>
                </div>
                <button class="btn btn-lg btn-success" onClick="window.location='dailyIncomeSlip.php'"><i class="fa fa-print"></i>&nbsp;&nbsp;Print Summary</button>
                <div class="row" style="margin:5px auto;">
                	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                     <table class="table table-striped table-responsive table-hover" id="editTable">
                      <?php echo $admin->list_daily_income(); ?>
                    </table><br/>
                    <hr/>
                    <br/>
                    <table class="table table-striped table-responsive table-hover" id="editTable">
                      <?php echo $admin->list_daily_expenditure(); ?>
                    </table>
                    </div>
                </div>
