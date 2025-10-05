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

function addAdmin(){
	var username = $('#username').val();
	var password = $('#password').val()
	if(username=="" || password==""){
		MsgCustomDanger('<i class="fa fa-warning"></i>&nbsp; Required field(s) Empty !!!','#msg',3000);
	} else {
		$.ajax({
			type: 'post',
			url: 'inc/addAdminValidate.php',
			data: {'username':username,'password':password},
			success: function(responseText) {
				if (responseText == 0) {
					MsgCustomSuccess('Admin'+' '+username+' '+'Added Successfully...','#msg',3000);
					$("#adminBtn").html('<span class="fa fa-repeat fa-spin"></span> &nbsp; Posting...');
					setTimeout(function() {
						window.location = ".";
					},4000);
				} else{
					MsgCustomDanger('<i class="fa fa-warning"></i>&nbsp; Username already exist!!!','#msg',3000);
				}
			}
				
		});
	}
}

function delAdmin(id){
	$("#deleteITEM").click(function(e) {
		DU_fetch("inc/admin_inc.php?action=delAdmin",id,"inc/admin_inc.php?action=getAdmin","#list");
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
		MsgCustomDanger('<i class="fa fa-warning"></i>&nbsp; Required field(s) Empty !!!','#msg',3000);
	} else {
		$.ajax({
			type: 'post',
			url: 'inc/changePasswordValidate.php',
			data: {'username':username,'oldPassword':oldPassword,'newPassword':newPassword},
			success: function(result) {
				if (result == 0) {
					MsgCustomSuccess('Done...','#msg',3000);
					$("#change").html('<span class="fa fa-repeat fa-spin"></span> &nbsp; Changing...');
					setTimeout(function() {
						window.location = ".";
					},4000);
				} else{
					MsgCustomDanger('<i class="fa fa-warning"></i>&nbsp; Username or Old Password does not exist!!!','#msg',3000);
				}
			}
				
		});
	}
}

function sendData(id){
		$.post('../Controllers/inc/category-details.php',{'id':id},function(responseText){
			$('#resultTable').html(responseText);
			$('#incomeExpenditure').show('');
			$('#expenditureTotal').hide();
			$('#Emptycategory').hide('');
			$('.page-header').html('Account Management System <small>Income Entry</small>');
			
		});
	};
	function sendData2(id){
		$.post('../Controllers/inc/expenditure-category-details.php',{'id':id},function(responseText){
			$('#resultTable').html(responseText);
			$('#incomeExpenditure').hide('');
			$('#Emptycategory').hide('');
			$('#expenditureTotal').show()
			$('.page-header').html('<span class="text-warning">Account Management System</span> <small>Expenditure Entry</small>');
			 
			
		});
	};

 $(document).ready(function () {
	 $('#Emptycategory').css({"text-shadow":"#006 2px 2px 2px","color":"#060","font-weight":"bold"});
	 $('#Emptycategory').html('<h1><i class="fa fa-arrow-left text-danger"></i>&nbsp;&nbsp;Select Category from the sidebar</font></h1>');
	 $('.page-header').html('Account Management System <small>Statistic Overview</small>');
	 $("#showPassword").click(function () {
		 if ($("#newPassword").attr("type")=="password") {
			 $("#newPassword").attr("type", "text");
			 }
		 else{
		 	$("#newPassword").attr("type", "password");
		 }
	 
	 });
 });
 
 function submitResult () {
	var rowCount = $(".tbl_row").length;
	var totalResult = '';
	var perRow = '';
	var date = $('.date').val();
	if(date==""){
		alert('Income Date is Empty');
	}else{
	$(".tbl_row").each(function() {
		var td = $(this).find("td");
		var input = $(this).find("input");
		var input1= $('.cal').find("input");
		for (var i=0; i<input.length; i++) {
			if (i == 0) 
				perRow += td.eq(0).text();
			perRow += ","+input.eq(i).val();
			perRow += ","+input1.eq(i).val()
		}
		totalResult += (totalResult == "")?perRow:"|"+perRow;
		perRow = "";
		
		if (!--rowCount) {
			$.post('../Controllers/inc/categoryEntry.php',{'data':totalResult},function(result){
							alert('Succesfully Added');
							window.location=".";
				
					});
		}else{
			alert ('something went wrong');
		}
	});
	}
}
function submitResult2 () {
	var rowCount = $(".tbl_row").length;
	var totalResult = '';
	var perRow = '';
	var date = $('.date').val();
	if(date==""){
		alert('Expenditure Date is Empty');
	}else{
	$(".tbl_row").each(function() {
		var td = $(this).find("td");
		var input = $(this).find("input");
		var input1= $('.cal').find("input");
		for (var i=0; i<input.length; i++) {
			if (i == 0) 
				perRow += td.eq(0).text();
			perRow += ","+input.eq(i).val();
			perRow += ","+input1.eq(i).val()
		}
		totalResult += (totalResult == "")?perRow:"|"+perRow;
		perRow = "";
		
		if (!--rowCount) {
			$.post('../Controllers/inc/ExpenditureCategoryEntry.php',{'data':totalResult},function(result){
							alert('Successfully added');
							window.location=".";
				
					});
		}
	});
	}
}

function updateDailyIncome(str) {
	var id = str;
	var amount = $("#amount-"+str).val();
SendDataPost("../Controllers/classes/admin_inc.php?action=updateDailyIncome",{'amount':amount,id:id},"#updateDailyIncomeBtn-"+str,"Updating data, Please wait....").done(function(data){
		if(data == 1){
			setTimeout(function() {
				$("#updateDailyIncomeBtn-"+str).html('Update');
				//readRecords("inc/admin_inc.php?action=get_paid_user","#list_all_paid_users");
				window.location  = "./list-daily-income.php";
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
		DU_fetch("../Controllers/classes/admin_inc.php?action=delDailyIncome",id,"../Controllers/classes/admin_inc.php?action=getDailyIncome","#editTable");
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
SendDataPost("../Controllers/classes/admin_inc.php?action=updateDailyExpenditure",{'amount':amount,id:id},"#updateDailyExpenditureBtn-"+str,"Updating data, Please wait....").done(function(data){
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
		DU_fetch("../Controllers/classes/admin_inc.php?action=delDailyExpenditure",id,"../Controllers/classes/admin_inc.php?action=getDailyExpenditure","#editTable");
		 $("#delmodal").modal("hide");
    });
	
	$("#cancel").click(function(e) {
        id = 0;
		$("#delmodal").modal("hide");
     });
}
