<?php $admin=new adminClass();?>
<div class="row">
                    <div class="col-lg-12">
                    <div id="alert" class="bg-success" style="padding:20px; display:none"></div>
                        <h1 class="page-header text-info">
                           ACCOUNT MANAGEMENT SYSTEM<small>Daily Summary Overview</small>
                        </h1>
                        <ol class="breadcrumb">
                            <li class="active">
                                <i class="fa fa-dashboard"></i> Dashboard
                            </li>
                        </ol>
                    </div>
                </div>
				<div class="row">
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        <label for="month">Month</label>
                        <select id="month" class="form-control col-xs-4 col-sm-4 col-md-4 col-lg-4"><?php echo $admin->gen_month(); ?></select>
                    </div>
                	 <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                        <label for="year">Year</label>
                        <select id="year" class="form-control col-xs-4 col-sm-4 col-md-4 col-lg-4"><?php echo $admin->gen_year(); ?></select>
                    </div>
                     <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                     <br />
                     	<button class="btn btn-sm btn-primary" onclick="previewMonthlySummary()" style="margin-top:5px;"><i class="fa fa-eye"></i>&nbsp;&nbsp;Preview Summary</button>
                    </div>
                    <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                    	 <br />
                     	<button class="btn btn-sm btn-success" style="margin-top:5px;" onClick="printMonthlySummary()"><i class="fa fa-print"></i>&nbsp;&nbsp;Print Summary</button>
                    </div>
                </div>
                <br />
                <div id="msg" class="bg-danger col-sm-4 col-xs-4 col-md-4 col-lg-4" style="display:none"></div>
                <div class="row" style="margin:5px auto;">
                	<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                     <table class="table table-striped table-responsive table-hover" id="editTable">
                      <?php echo $admin->list_monthly_income(); ?>
                    </table><br/>
                    <hr/>
                    <br/>
                    <table class="table table-striped table-responsive table-hover" id="editTable1">
                      <?php echo $admin->list_monthly_expenditure(); ?>
                    </table>
                    </div>
                </div>
