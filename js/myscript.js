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
 $(document).ready(function () {
 $("#showPassword").click(function () {
 if ($("#newPassword").attr("type")=="password") {
 $("#newPassword").attr("type", "text");
 }
 else{
 $("#newPassword").attr("type", "password");
 }
 
 });
 });


