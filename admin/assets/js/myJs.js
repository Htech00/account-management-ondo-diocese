// JavaScript Document
// Error Msgs
function MsgCustomSuccess(msg,element,time){
        var show = "<div class='row'><div class='notice-success'>"+msg+"</div></div>";
    setTimeout(function() {
            $(element).html("");
    },time);
    $(element).html(show);
}

function MsgCustomDanger(msg,element,time){
        var show = "<div class='row'><div class='notice-danger'>"+msg+"</div></div>";
    setTimeout(function() {
            $(element).html("");
    },time);
    $(element).html(show);
}


function Msg(msg,color,dismiss,element,time) { 
    if (dismiss == 1) {
        var show = "<div class='row'><div class='col-lg-12'><div class='alert " + color + " alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>" + msg + "</div></div></div>";
    } else if(dismiss == 0) {
        var show = "<div class='row'><div class='col-lg-12'><div class='alert " + color + "'>" + msg + "</div></div></div>";
    }
    setTimeout(function() {
            $(element).html("");
    },time);
    $(element).html(show);
}

function Msg2(msg,color,dismiss,element) { 
    if (dismiss == 1) {
            var show = "<div class='row'><div class='col-lg-12'><div class='alert " + color + " alert-dismissable'><button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>" + msg + "</div></div></div>";
    } else if(dismiss == 0) {
            var show = "<div class='row'><div class='col-lg-12'><div class='alert " + color + "'>" + msg + "</div></div></div>";
    }
    $(element).html(show);
}

//  Messages Define
function err2(message,time){
    $('#msg').show();
    $('#msg').css({"color":"#a94442","padding":"10px","border-radius":"5px","font-size":"18px"});
    $('#msg').html(message);
	setTimeout(function() {
            $("#msg").hide();
    },time);
    $("#msg").html(message);
}

function success2(message,time){
    $('#succ').show();
    $('#succ').css({"color":"#3c763d","padding":"10px","border-radius":"5px","font-size":"18px"});
    $('#succ').html(message);
	setTimeout(function() {
            $("#msg").hide();
    },time);
    $("#msg").html(message);
}

// Function for message Slide Up and Down Starts Here
function err(message) {
	$("#alert").css("background","#a94442");
	$("#alert").slideDown(500);
	$("#alert p").html(message);
	$("#alert span").click(function(){
		$("#alert").slideUp(500);
	});
}

function success(message) {
	$("#alert").css("background","#3c763d");
	$("#alert").slideDown(500);
	$("#alert p").html(message);
	$("#alert span").click(function(){
		$("#alert").slideUp(500);
	});
}


function post_data(url,Case,value,action){
    $.post(url,{'action':Case},function(responseText){
        if(responseText == 1){
           	action;
        }
    });
}

function post_data2(url,value,action){
    $.post(url,{value:value},function(responseText){
        if(responseText == 1){
           	return true;
        }
    });
}

function post_data3(url,value){
	$.post(url,{value:value},function(data){
		alert(data);
	});
}


function readRecords2(url,element,value) {
    $.get(url, {'value':value}, function (data) {
        $(element).html(data);
    });
}


function readRecords(url,element) {
    $.get(url, {}, function (data, status) {
        $(element).html(data);
    });
}


function DU_fetch(url,value,url2,element){
	$.post(url,{value:value},function(data){
		readRecords(url2,element);
    });
}

function DU_fetch2(url,value,url2,element,msg1,msg2,msg3,element2){
	$.post(url,{value:value},function(data){
		if(data == 1){
			Msg(msg1,'alert-success',1,element2,3000);
		} else if(data == 2){
			Msg(msg2,'alert-success',1,element2,3000);
		} else if(data == 0){
			Msg(msg3,'alert-success',1,element2,3000);
		}
		readRecords(url2,element);
    });
}




function FormValidate(inputName,nearinput){
	$(inputName).addClass('border-danger');
	$(nearinput).addClass('adderrorClass');
	 $(".").html(message);
	$(inputName).keyup(function(e) {
        $(inputName).removeClass('border-danger');
		$(nearinput).removeClass('adderrorClass');
    });
}


/*'action':'card_check','serial':serial.val(),'pin':pin.val(),'email':email.val()*/
function SendDataPost(url,data,element,msgBtn){
	 return $.ajax({
		type:'post',
		url:url,
		data:data,
		beforeSend: function(){	
			$(element).html('<span class="fa fa-circle-o-notch fa-spin"></span> &nbsp; '+msgBtn+'');
		}
	 });
}