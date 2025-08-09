<script>
	//close slide section
	$(".right_panel_close_trigger").click(function(){
		hideRightSlide();
	});
		
	//common showRightSlide
	// function showRightSlide(){
		// hideRightSlide();
		// $(".right_panel").addClass("show_right_panel");
		// $("body").addClass("push");
	// }
	
	//common hideRightSlide
	function hideRightSlide(){
		$("#addpayment_balance").hide();
		$('.payment_common_slide_hide').hide();
		$('.show_right_panel div.container').remove();
		$(".right_panel").removeClass("show_right_panel");
		$("body").removeClass("push");
		$('#loading-jobcapper-slide').css('display','block');
	}
	
	//common paymentAccountAdd show form
	function paymentAccountType(id,title){
		$('#loading-jobcapper-slide').fadeOut(1000);
		showRightSlide();
		$('.right_panel.show_right_panel h1.panel_title').text(title);
		$('#'+id).show();
		setTimeout(function(){
			if(id=='trasfer_fund_data_form'){
				$('#trasfer_fund_data_form select#from_account').val(GLOBALACCOUNTID);
				$('#trasfer_fund_data_form select#from_account').trigger("change");
			}
			
		},500);
	}

</script>