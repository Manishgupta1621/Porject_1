<script type="text/javascript" >
$(document).ready(function() {
	
  $('#submit_company_phone').click(function(){
  var company_id = $('#company_id').val();
			var phone_number = $('#company_phone_number').val();
			var phone_type = $('#company_phone_type').val();
			var phoneID = $('#company_phoneID').val();		
			
			 error = false;
			 if(phone_number == '') {
				 $('#company_phone_number').css('border-color','red');
				   error = true;			 
			 }
			 
		 
		 if( error == true) {			
			return false;
		}
		var result = phone_number.split('(');
			var area_code = '';
			var explode_area_code = result[1];
			
			var AllInfo = explode_area_code.replace(')', '');
			area_code = AllInfo.substr(0, 3);
			phone_number = phone_number.replace(')', '');
			phone_number = phone_number.replace('(', '');
			phone_number = phone_number.substr(4, 10);
        var message = $('#feedbackmessage').val();		
           var formvalues = {
            phone_number  : phone_number,
            phone_type  : phone_type, 
			phoneID  : phoneID, 		
			area_code:area_code,
			company_id:company_id
        };
        $.ajax({
            type: "POST",
            url:  "<?php echo site_url('profile/add_companyphone');?>",
            data: { FORMDATA: formvalues },
			dataType: 'json',
			 success: function(response) {
				if(response!="error") {
					jQuery(document).ajaxStart(function () {	  //show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {	  //hide ajax indicator
				ajaxindicatorstop();
			});
					if(phoneID == ''){
						
						$('#company_phone_number_list').append('<div id="company_phone_'+response.PhoneNumberID+'" class="clas_colrmd col-md-100 PhoneNumberOuter mb_null"><div class="mobilePhoneShow"><div class="text-left col-md-33 PhoneNumber col-xs-100"><span class="t-border">('+response.AreaCode+')</span>-<span class="t-border">'+response.Number+'</span></div><div class="text-left col-md-33 PhoneNumber col-xs-100"><span class="t-border">'+response.PhoneType+'</span></div></div><div class=" col-md-34 PhoneNumber text-right"><a class="fa fa-edit table_ico yellow_ico" id="edit_'+response.PhoneNumberID+'" href="javascript:void(0)" onclick="editCompanyPhone('+response.PhoneNumberID+')" ></a> <a id="delphone_'+response.PhoneNumberID+'"  href="javascript:void(0)" onclick="deleteCompanyPhone('+response.PhoneNumberID+')" class="fa fa-close table_ico red_ico"></a></div></div>');
					
					}else {
					
						$('#company_phone_'+response.PhoneNumberID).html('<div class="col-xs-35 text-left padding-0">(<span class="t-border">'+response.AreaCode+'</span>)-<span class="t-border">'+response.Number+'</span></div><div class="col-xs-40">'+response.PhoneType+'</div><div class=" col-md-25 PhoneNumber text-right"><a  id="edit_'+response.ID+'" href="javascript:void(0)" class="fa fa-edit table_ico yellow_ico" onclick="editCompanyPhone('+response.PhoneNumberID+')" ></a> <a id="delphone_'+response.PhoneNumberID+'"  href="javascript:void(0)" class="fa fa-close table_ico red_ico" onclick="deleteCompanyPhone('+response.PhoneNumberID+')"></a></div>');
					
					}
					$('#company_phone_number').val('');
					$('#company_phoneID').val('');
				}
            },
            error: function(error) {
                alert(error);
            }
        });
    });
$('#company_cancel_phone').click(function(){	
	
	  newCompanyphone();
  }); 
  $('#company_cancel_address').click(function(){	
	
	  newCompanyAddress();
  });
	$('#cancel_preset').click(function(){	
	
	  $("#presetID").val('');
	  $("#preset_name").val('');
	  
  });
  
  
	
	 $('#company_address_submit').click(function(){
		if($("#company_address_list").find(".PhoneNumberOuter ").length>0){
				alert('Multiple address are not allowed');
				return false;
		}
	 var company_id = $('#company_id').val();
        var address1 = $('#company_address_line1').val();
        var city = $('#company_city').val();
		 var state = $('#company_state').val();
		 var zip = $('#company_zip').val();
		 var address_type = $('#company_address_type').val();
		 var addressID = $('#company_addressID').val();
		 var error = false;
		 if(address1 == '') {			
			// style="border-color:red" 
			$('#company_address_line1').css('border-color','red');
			 error = true;
		 }
		  if(city == '') {
			  
			 $('#company_city').css('border-color','red');
			   error = true;
			 
		 }		  
		  if(zip == '') {			 
				$('#company_zip').css('border-color','red');
				 error = true;
			 }
		  
		if( error == true) {			
			return false;
		}
		 
			var dataTypeShow =  'json';			 
		
        
		
           var formvalues = {
            address1  : address1,
            city  : city, 
			state  : state, 
			zip  : zip, 	
			address_type  : address_type, 	
			addressID  : addressID, 
			company_id:company_id
        };
        $.ajax({
            type: "POST",
            url:  "<?php echo site_url('profile/company_address');?>",
            data: { FORMDATA: formvalues },
			dataType: dataTypeShow,
			 success: function(response) {				
				jQuery(document).ajaxStart(function () {	  //show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {	  //hide ajax indicator
				ajaxindicatorstop();
			});
					if(addressID == ''){
						
						$("#company_address_list").append('<div id="company_address_'+response.AddressID+'" class="clas_colrmd col-md-100 padding-0" style="padding-bottom:4px !important;"><div class="col-md-25">'+response.AddressLine1+'</div><div class=" col-md-20 ">'+response.City+'</div><div class="col-md-5">'+response.State+'</div><div class="col-md-50"><div class="col-md-20 ">'+response.Zip+'</div><div class="col-md-32">'+response.AddressType+'</div><div class="col-md-48"><a  id="edit_'+response.AddressID+'" href="javascript:void(0)" onclick="editCompanyAddress('+response.AddressID+')" ><i class="fa fa-edit table_ico yellow_ico" title="Edit""></i></a> <a id="deladdress_'+response.AddressID+'"  href="javascript:void(0)" onclick="deleteCompanyAddress('+response.AddressID+')"><i class="fa fa-close table_ico red_ico" title="Delete"></i></a></div></div></div>');
					
					
					}else {
						$("#company_address_"+response.AddressID).html('<div class="col-md-25">'+response.AddressLine1+'</div><div class=" col-md-20 ">'+response.City+'</div><div class="col-md-5">'+response.State+'</div><div class="col-md-50"><div class="col-md-20 ">'+response.Zip+'</div><div class="col-md-32">'+response.AddressType+'</div><div class="col-md-48"><a  id="edit_'+response.AddressID+'" href="javascript:void(0)" onclick="editCompanyAddress('+response.AddressID+')" ><i class="fa fa-edit table_ico yellow_ico" title="Edit""></i></a> <a id="deladdress_'+response.AddressID+'"  href="javascript:void(0)" onclick="deleteCompanyAddress('+response.AddressID+')"><i class="fa fa-close table_ico red_ico" title="Delete"></i></a></div></div>');
					
					}
                newCompanyAddress();
				
				
            },
            error: function(error) {
                alert(error);
            }
        });
    });
	
	 $('#company_submit_preset').click(function(){
	 var company_id = $('#company_id').val();
        var preset_name = $('#preset_name').val();
		 var presetID = $('#presetID').val();
        
		 var error = false;
		 if(preset_name == '') {			
			// style="border-color:red" 
			$('#preset_name').css('border-color','red');
			 error = true;
		 }
		 
		  
		if( error == true) {			
			return false;
		}
		 
			var dataTypeShow =  'json';			 
		
        
		
           var formvalues = {
            preset_name  : preset_name,
            presetID  : presetID, 
			company_id:company_id
        };
        $.ajax({
            type: "POST",
            url:  "<?php echo site_url('profile/company_preset');?>",
            data: { FORMDATA: formvalues },
			dataType: dataTypeShow,
			 success: function(response) {				
				jQuery(document).ajaxStart(function () {	  //show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {	  //hide ajax indicator
				ajaxindicatorstop();
			});
					if(presetID == ''){
						
						$("#preset_msg").append('<div id="preset_'+response.ID+'" class="clas_colrmd col-md-100 PhoneNumberOuter mb_null"><div class="text-left col-md-50 PhoneNumber"><span class="t-border">'+response.Preset+'</span></div><div class="text-right col-md-30 PhoneNumber "><a  href="javascript:void(0)" onclick="editPreset('+response.ID+')"><i class="fa fa-edit table_ico yellow_ico" title="Edit Preset""></i></a> <a id=""  href="javascript:void(0)" onclick="deletePreset('+response.ID+')"><i class="fa fa-close table_ico red_ico" title="Delete Preset"></i></a></a></div></div>');
					
					
					}else {
						$("#preset_"+response.ID).html('<div class="col-xs-40 text-left"><span class="t-border">'+response.Preset+'</span></div><div class="col-xs-60 text-right PhoneNumber  padding-0"><a  href="javascript:void(0)" onclick="editPreset('+response.ID+')"><i class="fa fa-edit table_ico yellow_ico" title="Edit Preset""></i></a> <a id=""  href="javascript:void(0)" onclick="deletePreset('+response.ID+')"><i class="fa fa-close table_ico red_ico" title="Delete Preset"></i></a></a></div>');
					
					}
					$("#presetID").val('');
					$("#preset_name").val('');
				
				
            },
            error: function(error) {
                alert(error);
            }
        });
    });
	
	
});

function deleteCompanyPhone(phoneid) {
	
	var result = confirm("Are you sure Want to delete?");
if (result==true) {
    //Logic to delete the item
jQuery(document).ajaxStart(function () {	  //show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {	  //hide ajax indicator
				ajaxindicatorstop();
			});
	
	$.ajax({
            type: "POST",
            url:  "<?php echo site_url('profile/company_phone_delete/');?>",
            data: { phoneid: phoneid },
			 success: function(response) {
				//alert(response)				
				if(response!="error") {
					newCompanyphone();
					$("#"+response).hide();
					
				}
            },
            error: function(error) {
                alert(error);
            }
        });
	
	
	}
	
}

function deletePreset(PresetID) {
	
	var result = confirm("Are you sure Want to delete?");
if (result==true) {
    //Logic to delete the item
jQuery(document).ajaxStart(function () {	  //show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {	  //hide ajax indicator
				ajaxindicatorstop();
			});
	
	$.ajax({
            type: "POST",
            url:  "<?php echo site_url('profile/company_preset_delete/');?>",
            data: { PresetID: PresetID },
			 success: function(response) {
				//alert(response)				
				if(response!="error") {
					newCompanyphone();
					$("#"+response).hide();
					
				}
            },
            error: function(error) {
                alert(error);
            }
        });
	
	
	}
	
}


function deleteCompanyAddress(AddressId) {	
	var result = confirm("Are you sure Want to delete?");
	if (result==true) {
	$.ajax({
            type: "POST",
            url:  "<?php echo site_url('profile/company_address_delete/');?>",
            data: { AddressId: AddressId },
			 success: function(response) {
				

				//alert(response)
				if(response!="error") {
					 newCompanyAddress();
					$("#"+response).hide();
					
				}
				
                
				
				
            },
            error: function(error) {
                alert(error);
            }
        });
	
	
	}
	
}

function newCompanyphone(){
	
					$("#company_phone_number").val('');
					$("#company_phone_type").val('Home');
					$("#company_phoneID").val('')
	
}

function newCompanyAddress(){
					$("#company_address_line1").val('');
					$("#company_city").val('');
					$("#company_zip").val('');
					$("#company_state").val('AK');
					$("#company_address_type").val('');
					$("#company_addressID").val('');
}
function changeC(id){
	$('#'+id).css('border-color','');
	
}

function editCompanyPhone(phoneid) { 
	jQuery(document).ajaxStart(function () {	  //show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {	  //hide ajax indicator
				ajaxindicatorstop();
			});
	$.ajax({
            type: "POST",
            url:  "<?php echo site_url('company/phoneedit/');?>",
            data: { phoneid: phoneid },
			dataType: "json",
			 success: function(response) {
				//alert(response)
				if(response!="error") {
					phone =  '('+response.AreaCode+')-'+response.Number;
					$("#company_phone_number").val(phone);
					$("#company_phone_type").val(response.PhoneType);
					$("#company_phoneID").val(response.PhoneNumberID)
				}
            },
            error: function(error) {
                alert(error);
            }
        });
}
function editPreset(PresetId) { 
	jQuery(document).ajaxStart(function () {	  //show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {	  //hide ajax indicator
				ajaxindicatorstop();
			});
	$.ajax({
            type: "POST",
            url:  "<?php echo site_url('company/editPreset');?>",
            data: { PresetId: PresetId },
			dataType: "json",
			 success: function(response) {
				//alert(response)
				if(response!="error") {
					
				
					$("#presetID").val(response.ID);
					$("#preset_name").val(response.Preset)
				}
            },
            error: function(error) {
                alert(error);
            }
        });
}
function editCompanyAddress(addressId) { 
	$.ajax({
            type: "POST",
            url:  "<?php echo site_url('company/addressedit/');?>",
            data: { addressId: addressId },
			dataType: "json",
			 success: function(response) {
				

				//alert(response)
				if(response!="error") {
					//address_line1,city,state,zip,address_type,addressID
					$("#company_address_line1").val(response.AddressLine1);
					$("#company_city").val(response.City);
					$("#company_state").val(response.State);
					$("#company_zip").val(response.Zip);
					$("#company_address_type").val(response.AddressType);
					$("#company_addressID").val(response.AddressID);
				//	$("#"+response).hide();phone_number
				//  phoneID
					
				}
            },
            error: function(error) {
                alert(error);
            }
        });
}

function ajaxindicatorstart(text){
		if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){
		jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');		}
		jQuery('#resultLoading').css({
			'width':'100%',
			'height':'100%',
			'position':'fixed',
			'z-index':'10000000',
			'top':'0',
			'left':'0',
			'right':'0',			'bottom':'0',
			'margin':'auto'
		});
		jQuery('#resultLoading .bg').css({			'background':'#000000',
			'opacity':'0.7',
			'width':'100%',
			'height':'100%',
			'position':'absolute',
			'top':'0'
		});		
		jQuery('#resultLoading>div:first').css({
			'width': '250px',
			'height':'75px',
			'text-align': 'center',
			'position': 'fixed',
			'top':'0',
			'left':'0',
			'right':'0',
			'bottom':'0',
			'margin':'auto',
			'font-size':'16px',
			'z-index':'10',
			'color':'#ffffff'
		});
	    jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeIn(300);
	    jQuery('body').css('cursor', 'wait');
}
function ajaxindicatorstop(){
	    jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeOut(300);
	    jQuery('body').css('cursor', 'default');
}


</script>