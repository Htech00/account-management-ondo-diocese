<?php $admin=new adminClass();?>
<!-- Page Heading -->
<div class="row">
    <div class="col-lg-12">
        <h1 class="page-header text-primary"><i class="fa fa-plus fa-primary"></i>&nbsp;&nbsp;
            Add <small>Expenditure Sub Category</small>
        </h1>
        <ol class="breadcrumb">
            <li class="active">
                <i class="fa fa-dashboard"></i> <a href="">Dashboard</a> &nbsp; ||&nbsp; <i class="fa fa-plus"></i>&nbsp;Add Expenditure Sub Category
            </li>
        </ol>
    </div>
</div>
<!-- /.row -->

<div class="row">
    <div class="col-md-5">
    	<div id="msg" class="bg bg-danger" style="display:none;"></div>
        <div id="succ" class="bg bg-success" style="display:none;"></div>
        <form id="expenditureCategory" enctype="multipart/form-data" method="post">
            <div class="col-xs-12 col-sm-12 col-lg-12" id="msg"></div>
            <div class="col-xs-12 col-sm-12 col-lg-12">
                <label for="categories"><h2><span class="text-danger">*</span>Sub Category Name:</h2></label>
                <div class="form-group">
                	<select id="expenditureSubCategory" placeholder="Enter Category name" class="form-control" >
                    	<?php echo $admin->getExpenditureCategories(); ?>
                    </select>
                </div>    
            </div>
            
             <div class="col-xs-12 col-sm-12 col-lg-12">
                <label for="categoriesValue"><h2><span class="text-danger">*</span>Sub Category Value:</h2></label>
                <div class="form-group">
                    <input type="text" placeholder="Categories Value i.e amount" class="form-control" name="categoryValue" id="categoryValue"/>
                </div>    
            </div>
            
            <div class="col-xs-12 col-sm-12 col-lg-12">
                <button type="button" class="btn btn-info btn-block" id="adminBtn" onclick="addExpenditureSubCategories()" name="add"><i class="fa fa-plus"></i>&nbsp; Add</button>    
            </div>
        </form>
    </div>
</div>