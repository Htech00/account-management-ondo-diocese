<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header text-primary"><i class="fa fa-plus fa-primary"></i>&nbsp;&nbsp;
            Add <small>Expenditure Category</small>
        </h1>
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> <a href="">Dashboard</a> &nbsp; ||&nbsp; <i class="fa fa-plus"></i>&nbsp;Add Expenditure Category
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row">
    <div class="col-md-5">
    	<div id="msg" class="bg bg-danger" style="display:none;"></div>
        <div id="succ" class="bg bg-success" style="display:none;"></div>
        <form id="incomeCategory" enctype="multipart/form-data" method="post">
            <div class="col-xs-12 col-sm-12 col-lg-12" id="msg"></div>
            <div class="col-xs-12 col-sm-12 col-lg-12">
                <label for="categories"><h2><span class="text-danger">*</span>Category Name:</h2></label>
                <div class="form-group">
                    <input type="text" placeholder="Enter Category name" class="form-control" name="category" id="category"/>
                </div>    
            </div>
            
            <div class="col-xs-12 col-sm-12 col-lg-12">
                <button type="button" class="btn btn-info btn-block" id="adminBtn" onclick="addExpenditureCategories()" name="add"><i class="fa fa-plus"></i>&nbsp; Add</button>    
            </div>
        </form>
    </div>
</div>