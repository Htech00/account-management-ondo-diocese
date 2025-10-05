<style>
#vm{
	font-weight:bold;
	color:#1b6a13;
	font-family:calibri;
	text-shadow: 1px 1px 2px #666;
}
</style>
<?php $admin = new AdminClass();?>
<div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header text-info">
                         <i class="fa fa-list"></i>&nbsp;&nbsp;List Expenditure Sub Categories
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
                        <div class="alert alert-info alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <i class="fa fa-info-circle"></i>  <strong>Like SB Admin?</strong> Try out <a href="http://startbootstrap.com/template-overviews/sb-admin-2" class="alert-link">SB Admin 2</a> for additional features!
                        </div>
                    </div>
                </div>
                <!-- /.row -->
                <hr />
<div col-md-12>
   	<table class="table table-responsive table-bordered table-hover table-striped" id="list">
    <?php echo $admin->listExpenditureSubCategories() ?>
    </table>
</div>