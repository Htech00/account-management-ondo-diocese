 $("#vol_numb").click(function(e) {
	var issn_num = $("#issn_num").val();
	var year_vol = $("#year_vol").val();
	if(issn_num == "" || year_vol == ""){
		Msg('<i class="fa fa-warning"></i>&nbsp; <strong>Required Field(s) Empty!!!</strong>!!!','alert-danger',1,'#msg',4000);
	}else {
		 var myfile="";
            myfile=$('#file').val();
            var ext = myfile.split('.').pop();
            //var extension = myfile.substr( (myfile.lastIndexOf('.') +1) );
            if(ext=="pdf"){
                alert('good');
				var file_data = $('#file').prop('files')[0];
				var form_data = new FormData();
				form_data.append("file",file_data);
				alert(form_data);
				$.ajax({
					url:"inc/uploadValidate.php",
					dataType:"text",
					cache:false,
					contentType:"false",
					processData:false,
					data:form_data,
					type:'post',
					success: function(php_script_response){
					alert(php_script_response);
				}
			})
				//SendDataPost("inc/admin_inc.php?action=addvol_numb",{issn_num:issn_num,year_vol:year_vol},"#vol_numb","Saving, Please wait....").done(function(data){
			/*if(data == 1){
				setTimeout(function() {
					$("#vol_numb").html('<i class="fa fa-plus"></i>&nbsp; Add');
					window.location = "./?p=uploadissuessetupload";
				},1500);
			} else {
				MsgCustomDanger('<i class="fa fa-warning"></i>&nbsp; Unable to save data, please try again later','#msg',3000);
				$("#AddCategory").html('<i class="fa fa-plus"></i>&nbsp; Add');
			}*/
			/*alert(data);*/
				//});
            }
            else{
                alert('bad');
				$('#file').trigger('click');
            }

 }
});
function postNews(){
	var newsTitle = $("#newsTitle").val();
	var newsContent = CKEDITOR.instances.newsContent.getData();
	if(newsTitle == ""||
	newsContent == ""){
		$(".errorMsg").fadeIn(700);
		$(".errorMsg").css({'background-color':'#900','padding':'20px','color':'white','text-align':'center','font-weight':'bold','font-size':'18px'});
		$(".errorMsg").html('<i class="fa fa-warning"></i>&nbsp;&nbsp;Required field(s) empty');
		$(".errorMsg").fadeOut(4000);
	}else{
		 $.ajax({
            type: "POST",
            data:   {   'newsTitle':newsTitle, 
                        'newsContent':newsContent
                    },
            url: "inc/newsValidate.php",

            beforeSend: function(data) {
                $('#publish').html('<i class="fa fa-circle-o-notch fa-spin"></i>&nbsp;&nbsp;Posting Data...');
               // I have tried data.id, this.name, $(this).attr.("name");
			},

            success: function(result){
                // success (this works fine)
				if(result == 0){
					$(".errorMsg").fadeIn(700);
					$(".errorMsg").css({'background-color':'#900','padding':'20px','color':'white','text-align':'center','font-weight':'bold','font-size':'18px'});
					$(".errorMsg").html('<i class="fa fa-warning"></i>&nbsp;&nbsp;An error occured, you can\'t add more than 6 items');
					$(".errorMsg").fadeOut(4000);
					$("#newsTitle").val("")
					CKEDITOR.instances.newsContent.setData('');
					setInterval(function(){
					$('#publish').html('<i class="fa fa-send-o"></i>&nbsp;&nbsp;Publish');	
				},4000)
				}else if(result == 1){
					setInterval(function(){
					$('#publish').html('<i class="fa fa-send-o"></i>&nbsp;&nbsp;Publish');	
				},4000)
				$(".successMsg").fadeIn(700);
				$(".successMsg").css({'padding':'20px','text-align':'center','font-weight':'bold','font-size':'18px'});
				$(".successMsg").html('&nbsp;&nbsp;Added Successfully');
				$(".successMsg").fadeOut(8000);
				$("#newsTitle").val("")
				CKEDITOR.instances.newsContent.setData('');
				
			}else{
				alert(result)
				/*$(".errorMsg").fadeIn(700);
				$(".errorMsg").css({'background-color':'#900','padding':'20px','color':'white','text-align':'center','font-weight':'bold','font-size':'18px'});
				$(".errorMsg").html('<i class="fa fa-warning"></i>&nbsp;&nbsp;Error occured, please try again');
				$(".errorMsg").fadeOut(4000);*/
			}
			}
        });
	}

}


