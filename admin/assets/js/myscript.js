function updateNews(str) {
	var id = str;
	var newsTitle = $("#newsTitle-"+str).val();
	var newsBody = $("#newsBody-"+str).val();	
	
SendDataPost("inc/admin_inc.php?action=updateNews",{'newsTitle':newsTitle,'newsBody':newsBody,'id':id},"#updateNewsBtn-"+str,"Updating data, Please wait....").done(function(data){
		if(data == 1){
			setTimeout(function() {
				$("#updateNewsBtn-"+str).html('Update');
				//readRecords("inc/admin_inc.php?action=get_paid_user","#list_all_paid_users");
				window.location  = "./?p=listnews";
				$("#editmodal-"+str).modal('hide');
			},1500);
		} else {
			Msg("<strong><i class='fa fa-times-circle'></i>&nbsp; Update unsuccessful, Try again later.</strong>","alert-danger",1,"#msg",4000);
			$("#updateNewsBtn-"+str).html('Update');
		}
	
	});
}

function del_news(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("inc/admin_inc.php?action=delNews",id,"inc/admin_inc.php?action=get_news","#list_news");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}


function delPresentIssues(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("inc/admin_inc.php?action=del_present_issues",id,"inc/admin_inc.php?action=get_present_issues","#list_issues");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}
function delPastIssues(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("inc/admin_inc.php?action=del_past_issues",id,"inc/admin_inc.php?action=get_past_issues","#list_issues");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}

function addIncomeCategories(){
	var category = $('#category').val();
	var categoryValue = $('#categoryValue').val();
	if(category==""){
		err2('<i class="fa fa-warning"></i>&nbsp; Required field(s) Empty !!!',1500);
	} else {
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/addIncomeCategoriesValidate.php',
			data: {'category':category,'categoryValue':categoryValue},
			success: function(responseText) {
				if (responseText == 0) {
					success2('Category'+' '+category+' '+'Added Successfully...',1500);
					$("#adminBtn").html('<span class="fa fa-repeat fa-spin"></span> &nbsp; Posting...');
					setTimeout(function() {
						window.location = "index.php?p=add-categories";
					},4000);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; Category already exist!!!',3000);
				}
			}
				
		});
	}
}
function addIncomeSubCategories(){
	var dropDown = document.getElementById("incomeSubCategory");
    var incomeSubCategory = dropDown.options[dropDown.selectedIndex].value;
	//var incomeSubCategory = $('#incomeSubCategory').val();
	var categoryValue = $('#categoryValue').val();
	if(categoryValue==""){
		err2('<i class="fa fa-warning"></i>&nbsp; Required field(s) Empty !!!',1500);
	} else {
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/addIncomeSubCategoriesValidate.php',
			data: {'incomeSubCategory':incomeSubCategory,'categoryValue':categoryValue},
			success: function(responseText) {
				if (responseText == 0) {
					success2('Sub Category'+' '+categoryValue+' '+'Added Successfully...',1500);
					$("#adminBtn").html('<span class="fa fa-repeat fa-spin"></span> &nbsp; Posting...');
					setTimeout(function() {
						window.location = "index.php?p=add-sub-categories";
					},4000);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; Category already exist!!!',3000);
				}
			}
				
		});
	}
}

function addExpenditureCategories(){
	var category = $('#category').val();
	if(category==""){
		err2('<i class="fa fa-warning"></i>&nbsp; Required field(s) Empty !!!',1500);
	} else {
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/addExpenditureCategoriesValidate.php',
			data: {'category':category},
			success: function(responseText) {
				if (responseText == 0) {
					success2('Category'+' '+category+' '+'Added Successfully...',1500);
					$("#adminBtn").html('<span class="fa fa-repeat fa-spin"></span> &nbsp; Posting...');
					setTimeout(function() {
						window.location = "index.php?p=expediture-add-categories";
					},4000);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; Category already exist!!!',3000);
				}
			}
				
		});
	}
}

function addExpenditureSubCategories(){
	var dropDown = document.getElementById("expenditureSubCategory");
    var expenditureSubCategory = dropDown.options[dropDown.selectedIndex].value;
	var categoryValue = $('#categoryValue').val();
	if(categoryValue==""){
		err2('<i class="fa fa-warning"></i>&nbsp; Required field(s) Empty !!!',1500);
	} else {
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/addExpenditureSubCategoriesValidate.php',
			data: {'expenditureSubCategory':expenditureSubCategory,'categoryValue':categoryValue},
			success: function(responseText) {
				if (responseText == 0) {
					success2('Sub Category'+' '+categoryValue+' '+'Added Successfully...',1500);
					$("#adminBtn").html('<span class="fa fa-repeat fa-spin"></span> &nbsp; Posting...');
					setTimeout(function() {
						window.location = "index.php?p=expediture-add-sub-categories";
					},4000);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; Category already exist!!!',3000);
				}
			}
				
		});
	}
}

function addAdmin(){
	var username = $('#username').val();
	var password = $('#password').val();
	if(username=="" || password==""){
		err2('<i class="fa fa-warning"></i>&nbsp; Required field(s) Empty !!!',1500);
	} else {
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/addAdminValidate.php',
			data: {'username':username,'password':password},
			success: function(responseText) {
				if (responseText == 0) {
					success2('Admin'+' '+username+' '+'Added Successfully...',1500);
					$("#adminBtn").html('<span class="fa fa-repeat fa-spin"></span> &nbsp; Posting...');
					setTimeout(function() {
						window.location = "index.php?p=add-admin";
					},4000);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; username already exist!!!',3000);
				}
			}
				
		});
	}
}

function addUser(){
	var username = $('#username').val();
	var password = $('#password').val();
	if(username=="" || password==""){
		err2('<i class="fa fa-warning"></i>&nbsp; Required field(s) Empty !!!',1500);
	} else {
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/addUserValidate.php',
			data: {'username':username,'password':password},
			success: function(responseText) {
				if (responseText == 0) {
					success2('User'+' '+username+' '+'Added Successfully...',1500);
					$("#adminBtn").html('<span class="fa fa-repeat fa-spin"></span> &nbsp; Posting...');
					setTimeout(function() {
						window.location = "index.php?p=add-user";
					},4000);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; User already exist!!!',3000);
				}
			}
				
		});
	}
}

function delIncomeCategories(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("../Controllers/inc/admin_inc.php?action=delIncomeCategory",id,"../Controllers/inc/admin_inc.php?action=getIncomeCategories","#list");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}

function delIncomeSubCategories(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("../Controllers/inc/admin_inc.php?action=delIncomeSubCategory",id,"../Controllers/inc/admin_inc.php?action=getIncomeSubCategories","#list");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}

function delExpenditureCategories(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("../Controllers/inc/admin_inc.php?action=delExpenditureCategory",id,"../Controllers/inc/admin_inc.php?action=getExpenditureCategories","#list");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}
function delExpenditureSubCategories(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("../Controllers/inc/admin_inc.php?action=delExpenditureSubCategory",id,"../Controllers/inc/admin_inc.php?action=getExpenditureSubCategories","#list");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}

function delAdmin(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("../Controllers/inc/admin_inc.php?action=delAdmin",id,"../Controllers/inc/admin_inc.php?action=getAdmin","#list");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}
function delUser(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("../Controllers/inc/admin_inc.php?action=delUser",id,"../Controllers/inc/admin_inc.php?action=getUser","#list");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}

function changePassword(){
	var username = $('#username').val();
	var oldPassword = $('#oldPassword').val()
	var newPassword = $('#newPassword').val()
	if(username=="" || oldPassword=="" || newPassword=="" ){
		err2('<i class="fa fa-warning"></i>&nbsp; Required field(s) Empty !!!',3000);
	} else {
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/changePasswordValidate.php',
			data: {'username':username,'oldPassword':oldPassword,'newPassword':newPassword},
			success: function(result) {
				if (result == 0) {
					success2('Password'+' '+oldPassword+' '+'Changed Successfully...',1500);
					$("#change").html('<span class="fa fa-repeat fa-spin"></span> &nbsp; Changing...');
					setTimeout(function() {
						window.location = ".";
					},4000);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; Username or Old Password does not exist!!!',3000);
				}
			}
				
		});
	}
}


function updateDailyIncome(str) {
	var id = str;
	var amount = $("#amount-"+str).val();
SendDataPost("../Controllers/inc/admin_inc.php?action=updateDailyIncome",{'amount':amount,id:id},"#updateDailyIncomeBtn-"+str,"Updating data, Please wait....").done(function(data){
		if(data == 1){
			setTimeout(function() {
				$("#updateDailyIncomeBtn-"+str).html('Update');
				//readRecords("inc/admin_inc.php?action=get_paid_user","#list_all_paid_users");
				window.location  = "index.php?p=list-daily-summary";
				$("#editmodal-"+str).modal('hide');
			},1500);
		} else {
			Msg("<strong><i class='fa fa-times-circle'></i>&nbsp; Update unsucessful, Try again later.</strong>","alert-danger",1,"#msg",4000);
			$("#updateDailyIncomeBtn-"+str).html('Update');
		}
	
	});
}
function delDailyIncome(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("../Controllers/inc/admin_inc.php?action=delDailyIncome",id,"../Controllers/inc/admin_inc.php?action=getDailyIncome","#editTable");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}
function updateDailyExpenditure(str) {
	var id = str;
	var amount = $("#amount-"+str).val();
SendDataPost("../Controllers/inc/admin_inc.php?action=updateDailyExpenditure",{'amount':amount,id:id},"#updateDailyExpenditureBtn-"+str,"Updating data, Please wait....").done(function(data){
		if(data == 1){
			setTimeout(function() {
				$("#updateDailyExpenditureBtn-"+str).html('Update');
				//readRecords("inc/admin_inc.php?action=get_paid_user","#list_all_paid_users");
				window.location  = "./list-daily-income.php";
				$("#editmodal-"+str).modal('hide');
			},1500);
		} else {
			Msg("<strong><i class='fa fa-times-circle'></i>&nbsp; Update unsucessful, Try again later.</strong>","alert-danger",1,"#msg",4000);
			$("#updateDailyExpenditureBtn-"+str).html('Update');
		}
	
	});
}
function delDailyExpenditure(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("../Controllers/inc/admin_inc.php?action=delDailyExpenditure",id,"../Controllers/inc/admin_inc.php?action=getDailyExpenditure","#editTable");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}

function updateMonthlyIncome(str) {
	var id = str;
	var amount = $("#amount-"+str).val();
SendDataPost("../Controllers/inc/admin_inc.php?action=updateMonthlyIncome",{'amount':amount,id:id},"#updateDailyIncomeBtn-"+str,"Updating data, Please wait....").done(function(data){
		if(data == 1){
			setTimeout(function() {
				$("#updateDailyIncomeBtn-"+str).html('Update');
				//readRecords("inc/admin_inc.php?action=get_paid_user","#list_all_paid_users");
				window.location  = "index.php?p=income-monthly-summary";
				$("#editmodal-"+str).modal('hide');
			},1500);
		} else {
			Msg("<strong><i class='fa fa-times-circle'></i>&nbsp; Update unsucessful, Try again later.</strong>","alert-danger",1,"#msg",4000);
			$("#updateDailyIncomeBtn-"+str).html('Update');
		}
	
	});
}

function updateMonthlyExpenditure(str) {
	var id = str;
	var amount = $("#amount-"+str).val();
SendDataPost("../Controllers/inc/admin_inc.php?action=updateMonthlyExpenditure",{'amount':amount,id:id},"#updateDailyExpenditureBtn-"+str,"Updating data, Please wait....").done(function(data){
		if(data == 1){
			setTimeout(function() {
				$("#updateDailyExpenditureBtn-"+str).html('Update');
				//readRecords("inc/admin_inc.php?action=get_paid_user","#list_all_paid_users");
				window.location  = "./income-monthly-summary.php";
				$("#editmodal-"+str).modal('hide');
			},1500);
		} else {
			Msg("<strong><i class='fa fa-times-circle'></i>&nbsp; Update unsucessful, Try again later.</strong>","alert-danger",1,"#msg",4000);
			$("#updateDailyExpenditureBtn-"+str).html('Update');
		}
	
	});
}

function previewSummary(){
	var day = $('#day').val();
	var month = $('#month').val();
	var year = $('#year').val();
	if(month=="13"){
		err2('<i class="fa fa-warning"></i>&nbsp;Please Select the Month !!!',3000);
	} else {
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/previewSummary.php',
			data: {'day':day,'month':month,'year':year},
			success: function(result) {
				if (result) {
					$('#editTable').html(result);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; Username or Old Password does not exist!!!',3000);
				}
			}
				
		});
	}
	
	if(month=="13"){
		err2('<i class="fa fa-warning"></i>&nbsp;Please Select the Month !!!',3000);
	} else {
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/previewExpenditureSummary.php',
			data: {'day':day,'month':month,'year':year},
			success: function(result) {
				if (result) {
					$('#editTable1').html(result);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; Something went wrong!!!',3000);
				}
			}
				
		});
	}
}

function printSummary(){
	var day = $('#day').val();
	var month = $('#month').val();
	var year = $('#year').val();
	if(month=="13"){
			err2('<i class="fa fa-warning"></i>&nbsp;Please Select the Month !!!',3000);
	}/*else if($('#editTable').html('No Income Available.')){
		err2('<i class="fa fa-warning"></i>&nbsp;No Data to Print !!!',3000);
	}*/
	else{
		window.open('dailyIncomeSlip.php?p="+day+"&m="+month+"&y="+year+"', '_blank ');
	}
}

function previewYearlySummary(){
	var year = $('#year').val();
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/previewYearlySummary.php',
			data: {'year':year},
			success: function(result) {
				if (result) {
					$('#editTable').html(result);
				} else{
					alert(result);
				}
			}
				
		});

		$.ajax({
			type: 'post',
			url: '../Controllers/inc/previewYearlyExpenditureSummary.php',
			data: {'year':year},
			success: function(result) {
				if (result) {
					$('#editTable1').html(result);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; Something went wrong!!!',3000);
				}
			}
				
		});
}

function printYearlySummary(){
	var month = $('#month').val();
	var year = $('#year').val();
		window.open("yearlyIncomeSlip.php?p="+year+"",'_blank');

}

function previewMonthlySummary(){
	var month = $('#month').val();
	var year = $('#year').val();
	if(month=="13"){
		err2('<i class="fa fa-warning"></i>&nbsp;Please Select the Month !!!',3000);
	} else {
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/previewMonthlySummary.php',
			data: {'month':month,'year':year},
			success: function(result) {
				if (result) {
					$('#editTable').html(result);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; Something went wrong!!!',3000);
				}
			}
				
		});
	}
	
	if(month=="13"){
		err2('<i class="fa fa-warning"></i>&nbsp;Please Select the Month !!!',3000);
	} else {
		$.ajax({
			type: 'post',
			url: '../Controllers/inc/previewMonthlyExpenditureSummary.php',
			data: {'month':month,'year':year},
			success: function(result) {
				if (result) {
					$('#editTable1').html(result);
				} else{
					err2('<i class="fa fa-warning"></i>&nbsp; Something went wrong!!!',3000);
				}
			}
				
		});
	}
}

function printMonthlySummary(){
	var month = $('#month').val();
	var year = $('#year').val();
	if(month=="13"){
			err2('<i class="fa fa-warning"></i>&nbsp;Please Select the Month !!!',3000);
	}/*else if($('#editTable').html('No Income Available.')){
		err2('<i class="fa fa-warning"></i>&nbsp;No Data to Print !!!',3000);
	}*/
	else{
		window.open("monthlyIncomeSlip.php?m="+month+"&y="+year+"",'_blank');
	}
}


 $(document).ready(function () {
	 var day = $('#month').val("13");
 $("#showPassword").click(function () {
 if ($("#newPassword").attr("type")=="password") {
 $("#newPassword").attr("type", "text");
 }
 else{
 $("#newPassword").attr("type", "password");
 }
 
 });
 });
 
 /*$(document).ready(function(e) {
    $('#editTable').dataTable({
});
  $('#editTable1').dataTable({
});
 $('#list').dataTable({
});
});*/


