$(window).load(function(){
    //Welcome Message (not for login page)
    function notify(message, type){
        $.growl({
            message: message
        },{
            type: type,
            allow_dismiss: false,
            label: 'Cancel',
            className: 'btn-xs btn-inverse',
            placement: {
                from: 'top',
                align: 'right'
            },
            delay: 2500,
            animate: {
                    enter: 'animated fadeIn',
                    exit: 'animated fadeOut'
            },
            offset: {
                x: 20,
                y: 85
            }
        });
    };
    
    /*if (!$('.login-content')[0]) {
        notify('Welcome back Mallinda Hollaway', 'inverse');
    } */
});


// This is used to submit a search for on listing pages
$.fn.searchSubmit = function(options) {
	var settings = $.extend({
		clickid : "",
		formname : ""
	}, options);
	
	$("#" + settings.clickid).bind("click", function(event) {
		$('.page-loader').show();
		$.ajax({
			data : $("#" + settings.formname).serialize(),
			dataType : "html",
			success : function(data, textStatus) {
				$("#content").html(data);
				$('.page-loader').hide();
			},
			type : "post",
			url : $("#" + settings.formname).attr('action')
		});
		return false;
	});
};


$.fn.viewLimitSubmit = function(options) {
	var settings = $.extend({
		clickid : "",
		formname : ""
	}, options);

	$("#" + settings.clickid).bind("change", function(event) {
		$('.page-loader').show();
		$.ajax({
			data : $("#" + settings.formname).serialize(),
			dataType : "html",
			success : function(data, textStatus) {
				$("#content").html(data);
				$('.page-loader').hide();
			},
			type : "post",
			url : $("#" + settings.formname).attr('action')
		});
		return false;
	});
	
};


// This is used to submit a bulk submit form on listing pages
$.fn.bulkSubmit = function(options) {
	var settings = $.extend({
		bulkclick : "",
		formname : "",
		bulktype : "",
		confirm : ""
	}, options);

	$("#" + settings.bulkclick).bind(
			"click",
			function(event) {
				$("#bulkType").val(parseInt(settings.bulktype));				
				var points = {
						'0' : {'title' : 'In-Activate ', 'type' : 'warning', 'buttontype' : 'btn-warning'},
					    '1' : {'title' : 'Activate ', 'type' : 'success', 'buttontype' : 'btn-success'},
						'2' : {'title' : 'Delete ', 'type' : 'error', 'buttontype' : 'btn-danger'},
						'3' : {'title' : 'Send Invitation ', 'type' : 'success', 'buttontype' : 'btn-success'}
					};
				
				swal({
			        title: points[parseInt(settings.bulktype)]['title'],
			        text: "Are you sure? want to " + settings.confirm + " ?",
			        type: points[parseInt(settings.bulktype)]['type'],
			        showCancelButton: true,
			        confirmButtonClass: points[parseInt(settings.bulktype)]['buttontype'],
			        confirmButtonText: "Yes!"
			    },function(isConfirm){
			    	if (isConfirm) {   		
			    	 $('.page-loader').show();
						$.ajax({
							data : $("#" + settings.formname).serialize(),
							dataType : "html",
							success : function(data, textStatus) {
								$("#content").html(data);
								$('.page-loader').hide();
							},
							type : "post",
							url : $("#" + settings.formname).attr('action')
						});
			    		return false;
			    	}
			    });				
				
		  return false;
		});
};

function fancyBoxPopUpAjax(title,text,type,confirmButtonClass,confirmButtonText,url,container,loader) {		
	swal({
        title: title,
        text: text,
        type: type,
        showCancelButton: true,
        confirmButtonClass: confirmButtonClass,
        confirmButtonText: confirmButtonText
    },function(isConfirm){
    	if (isConfirm) {
    		var actionUrl = url;
    		///window.location.href=actionUrl;
    		
    		$.ajax({
    			beforeSend:function (XMLHttpRequest) {$("."+loader).fadeIn();}, 
    			complete:function (XMLHttpRequest, textStatus) {$("."+loader).fadeOut();}, 
    			dataType:"html", 
    			success:function (data, textStatus) {$("#"+container).html(data);}, 
    			url:actionUrl
    		});
    		return false;
    	}
    });
};

function fancyBoxPopUp(title,text,type,confirmButtonClass,confirmButtonText,url) {		
	swal({
        title: title,
        text: text,
        type: type,
        showCancelButton: true,
        confirmButtonClass: confirmButtonClass,
        confirmButtonText: confirmButtonText
    },function(isConfirm){
    	if (isConfirm) {
    		var actionUrl = url;
    		window.location.href=actionUrl;
    	}
    });
};

$(document).ajaxStop(function() {	
	$('.mfpAjaxModal').magnificPopup({
		  type: 'ajax',
		  settings: null,
		  closeOnContentClick: false,
		  cursor: 'mfp-ajax-cur',
		  tError: '<a href="%url%">The content</a> could not be loaded.'
	});	
	$.closeMfp();
});

$(function() {	
	
	$('.mfpAjaxModal').magnificPopup({
		  type: 'ajax',
		  settings: null,
		  closeOnContentClick: false,
		  cursor: 'mfp-ajax-cur',
		  tError: '<a href="%url%">The content</a> could not be loaded.'
		  
	});	
	$.closeMfp();	

});

$.closeMfp = function() {
	$("#closeMfp").click(function() {
		$.magnificPopup.close();
	});
};

function loadUrlAjax(url,container,loader) {	
	var actionUrl = url;
	//window.location.href=actionUrl;	
	$.ajax({
		beforeSend:function (XMLHttpRequest) {
			$("#"+loader).fadeIn();
			//$("#loadanimation").fadeIn();
			//$("#preloader").fadeIn("slow");
		}, 
		complete:function (XMLHttpRequest, textStatus) {
			$("#"+loader).fadeOut();
			$('html,body').animate({ scrollTop: 0 }, 'slow');
			//$("#loadanimation").fadeOut();
			//$("#preloader").fadeOut("slow");
		}, 
		dataType:"html", 
		success:function (data, textStatus) {$("#"+container).html(data);}, 
		url:actionUrl
	});
	return false;
};