// JavaScript Document

function Login(){
	var username = $('#username').val();
	var password = $('#password').val()
	if(username=="" || password==""){
		MsgCustomDanger('<i class="fa fa-warning"></i>&nbsp; Required field(s) Empty !!!','#msg',3000);
	} else {
		$.ajax({
			type: 'post',
			url: 'Controllers/inc/loginValidation.php',
			data: {'username':username,'password':password},
			success: function(responseText) {
				if (responseText == 1) {
					MsgCustomSuccess('<i class="fa fa-globe fa-spin"></i>&nbsp; Redirecting to admin dashboard...','#msg',3000);
					$("#btn-login").html('<span class="fa fa-repeat fa-spin"></span> &nbsp; Signining...');
					setTimeout(function() {
						window.location = "pages/index.php";
					},4000);
				} else{
					MsgCustomDanger('<i class="fa fa-warning"></i>&nbsp; Invalid Username or Password!!!','#msg',3000);
				}
			}
				
		});
	}
}
/*
$(document).ready(function(){
	$("#btn-login").click(function(e) {
		var username = $("#username");
		var password = $("#password");
		Login(username,password);
		e.preventDefault();
	});
});
*/