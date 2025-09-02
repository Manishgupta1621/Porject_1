$(window).scroll(function(){
if ($(this).scrollTop() > 510) {
       $('.ProfileInnerWrapperRow > .row').addClass('fixed-card');
    } else {
       $('.ProfileInnerWrapperRow > .row').removeClass('fixed-card');
    }
	if ($(this).scrollTop() > 520) {
       $('.AccountSettingNavTabs').addClass('fixed-card');
    } else {
       $('.AccountSettingNavTabs').removeClass('fixed-card');
    }
	});
$(document).ready(function(){
$("#UserProfileCategories ul li:nth-child(2n)").filter(function(){
     return $(this).css("display") != "none";
}).after("<div class='clear'></div>");
});

$(function(){
var appendthis =  ("<div class='modal-overlay js-modal-close'></div>");
$('a[data-modal-id]').click(function(e) {
		e.preventDefault();
    $("body").append(appendthis);
    $(".modal-overlay").fadeTo(500, 0.7);
    //$(".js-modalbox").fadeIn(500);
		var modalBox = $(this).attr('data-modal-id');
		$('#'+modalBox).fadeIn($(this).data());
	});  
  
  $(".js-modal-close, .modal-overlay").click(function() {
    $(".modal-box, .modal-overlay").fadeOut(500, function() {
        $(".modal-overlay").remove();
    });
 
});
 
$(window).resize(function() {
    $(".modal-box").css({
        top: ($(window).height() - $(".modal-box").outerHeight()) / 2,
        left: ($(window).width() - $(".modal-box").outerWidth()) / 2
    });
});
 
$(window).resize();
 
});






