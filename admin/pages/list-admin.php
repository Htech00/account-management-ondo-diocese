<?php
$admin = new AdminClass(); 
?>
<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header text-primary"><i class="fa fa-plus fa-primary"></i>&nbsp;&nbsp;
            List <small>Admin</small>
        </h1>
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> <a href="">Dashboard</a> &nbsp; ||&nbsp; <i class="fa fa-list"></i>&nbsp;List Admin
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row">
    <div class="col-sm-12 col-xs-12 col-md-5 col-lg-12">
       <table id="list" class="table table-bordered table-striped table-hover">
       	<?php echo $admin->listAdmin(); ?>
       </table>
    </div>
</div>