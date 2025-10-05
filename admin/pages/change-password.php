<?php $main = new main;  ?>
<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header text-primary"><i class="fa fa-edit fa-primary"></i>&nbsp;&nbsp;
            Change <small>Password</small>
        </h1>
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> <a href="">Dashboard</a> &nbsp; ||&nbsp; <i class="fa fa-plus"></i>&nbsp;Change Password
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row">
    <div class="col-md-5">
    <div id="msg" class="bg bg-danger" style="display:none;"></div>
    <div id="succ" class="bg bg-success" style="display:none;"></div>
        <form>
            <div class="col-xs-12 col-sm-12 col-lg-12">
                <label for="username"><span class="text-danger">*</span>Username</label>
                <div class="form-group">
                    <input type="text" class="form-control" name="username" id="username"/>
                </div>    
            </div>
            
             <div class="col-xs-12 col-sm-12 col-lg-12">
                <label for="oldPassword"><span class="text-danger">*</span>Old Password</label>
                <div class="form-group">
                    <input type="password" class="form-control" name="oldPassword" id="oldPassword"/>
                </div>    
            </div>
            <div class="col-xs-12 col-sm-12 col-lg-12">
                <label for="newPassword"><span class="text-danger">*</span>New Password</label>
                <div class="form-group">
                    <input type="password" class="form-control" name="newPassword" id="newPassword"/>
                </div>    
            </div>
            <div class="row">
                <div class="col-xs-2 col-sm-2 col-lg-2">
                    <label for="showPassword">Show Password</label>
                    </div>
                    <div class="col-xs-4 col-sm-4 col-lg-4">
                        <input type="checkbox" class=" form-control" value="Show Password" name="showPassword" id="showPassword"/>
                    </div>    
            </div>
            
            
            <div class="col-xs-12 col-sm-12 col-lg-12">
                <button type="button" class="btn btn-info btn-block" id="change" onclick="changePassword()" name="add"><i class="fa fa-plus"></i>&nbsp; Add</button>    
            </div>
        </form>
    </div>
</div>