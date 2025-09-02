//autoUpdateDetails
function autoUpdateDetails(FromId,Target){
	var targetIDValue = $("#"+FromId).val();
	$("."+Target).html(targetIDValue);
}

//checkDisplayName
function checkDisplayName(val){
	if(val == 1){
		var business_card_first_name=$("#business_card_first_name").val();
		$(".first_name_edit").text(business_card_first_name);
		var business_card_last_name=$("#business_card_last_name").val();
		$(".last_name_edit").text(business_card_last_name);
		$("#display_business_name").hide();
		$("#display_busines_first_name").show();
		$("#display_busines_last_name").show();
	}else {
		var business_card_business_name=$("#business_card_business_name").val();
		$(".first_name_edit").text(business_card_business_name);
		$(".last_name_edit").text('');
		$("#display_business_name").show();
		$("#display_busines_first_name").hide();
		$("#display_busines_last_name").hide();
	}
}

//checkEmailExist
function checkEmailExist(email){
	if(email){
		$.ajax({ 
			type: "post",
          	url:  base_url+'home/checkEmailExist/',
          	data:{email:email},
			datatype: "text/html",								
          	success: function(datas){  						
				if(datas==1){
					console.log('ddd');
					$('#useremail').next('.error').text('Email already exist');
					$('#useremail').focus();
					return false;
				}else{
					return true;
				}
          	}
        });
	}
}

//signupFirstStep for business card
function signupFirstStep(th){
	var emailExist=0;
	var email=$(th).parents('.modal-content').find('#useremail');
	
	var phone_number=$(th).parents('.modal-content').find('#phone_number');
	if(email.val()==''){
		email.next('.error').text('Please enter email');
		return false;
	}
	
	if(checkEmailExist(email.val())!=''){
		console.log('checkEmailExist');
		if(phone_number.val()==''){
			phone_number.next('.error').text('Please enter phone number');
			return false;
		}
		submitFreeSignup(email,phone_number);
	}
	
}

//submitFreeSignup
function submitFreeSignup(email,phone_number){
	var fd=new FormData();
	fd.append('first_name',$('#business_card_first_name').val());
	fd.append('last_name',$('#business_card_last_name').val());
	fd.append('useremail',email.val());
	fd.append('conform-email',email.val());
	
	fd.append('phone_number',phone_number.val());
	fd.append('terms_conditions','1');
	fd.append('signup_type','free');
	$.ajax({
		url:base_url+"signup/index",
		data: fd,
		processData: false,
		contentType: false,
		type: 'POST',
		success: function(data){
			if(data){
				$('#UserProfileID').val(data);
				$.ajax({ 
						type: "post",
          				url:  base_url+'home/save_profile_categories',
          				data: $("#profile_categories_form_user").serialize(),
          				datatype: "json",								
          				success: function(data){  						
							if(data=='1'){
								$('#signupFree').modal('hide');
								$('#signupFreeConfirm').modal('show');
							}
          					  
          				}
          		});
			}
		}
	});
}
$(document).ready(function(){
	//terms conditions checkbox
	$('#terms_conditions').click(function(){
		$('#signupFree .greenbtn').hide();
		if($(this).is(':checked')){
			$('#signupFree .greenbtn').show();
		}
		
	});
	
	//freeaccountonchange
	$('.freeaccountonchange').blur(function(){
		if($(this).val()){
			$(this).next('.error').text('');
		}
	});	
	
	$('#signupFree').on('show.bs.modal', function (e) {
		var first_name=$('#business_card_first_name');
		var last_name=$('#business_card_last_name');
		if(first_name.val()==''){
			first_name.next('.error').text('Please enter first name');
			return false;
		}
		if(last_name.val()==''){
			last_name.next('.error').text('Please enter last name');
			return false;
		}
		return true;
	});	
	
	$('#signupFree').on('hidden.bs.modal', function (e) {
		$('#terms_conditions').prop('checked',false);
	});
	
});
