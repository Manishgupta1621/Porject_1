<script type="text/javascript" >
jQuery(document).ready(function() {
  $('#cancel_phone').click(function() {
	  $('#phone_number').val('');
	  $('#area_code').val('');
	  $('#phone_number').css('border-color','');
	  $('#area_code').css('border-color','');
	  enable_save();
  });
    $('#cancel_address').click(function() {
	  $('#address_line1').val('');
	  $('#city').val('');
	  $('#zip').val('');
	 $('#address_line1').css('border-color',''); 
	 $('#city').css('border-color',''); 
	 $('#zip').css('border-color','');
	  enable_save();
  });
	
	//var first_name_edit=$('.first_name_edit').text().replace(/\"/g, '');
	//$('.first_name_edit').text(first_name_edit.replace(/\\/g, ''));
  
});

function remove_rec(num){
if (confirm("Are you sure you want to delete?")) {
	$("#phone_"+num).remove();
	$('#phone_number').val('');
	$('#area_code').val('');
	}
	return false;
} 



function temp_save(){

	var phone_number = $('#phone_number').val();
	var phone_type = $('#phone_type').val();
	var area_code = $('#area_code').val();
	var countnum = $('#countnum').val();
	
	if(area_code == ''){
		 $('#area_code').css('border-color','red');
		return false;
	}else{
	 $('#area_code').css('border-color','');
	}
	if(phone_number == ''){
		 $('#phone_number').css('border-color','red');
		return false;
	}else{
	 $('#phone_number').css('border-color','');
	}
	var result = phone_number.split('(');
	var explode_area_code = result[1];
	var AllInfo = explode_area_code.replace(')', '');
	area_code = AllInfo.substr(0, 3);
	phone_number = phone_number.replace(')', '');
	phone_number = phone_number.replace('(', '');
	phone_number = phone_number.substr(4, 10);
	$('#msg').append('<div id="phone_'+countnum+'" class=" clas_colrmd col-md-100 PhoneNumberOuter"><input type="hidden" id="phoneid'+countnum+'" name="phoneid['+countnum+']"><div class=" col-md-4 PhoneNumber first"> </div><div class="col-md-31 PhoneNumber"><input type="hidden" id="areacode'+countnum+'" name="areacode_new['+countnum+']" value="'+area_code+'">('+area_code+')-<input type="hidden" id="phonenumber'+countnum+'" name="phonenumber_new['+countnum+']" value="'+phone_number+'">'+phone_number+'</div><div class=" col-md-40 PhoneNumber"><input type="hidden" id="phonetype'+countnum+'" name="phonetype_new['+countnum+']" value="'+phone_type+'">'+phone_type+'</div><div class=" col-md-25 PhoneNumber last"><a class="fa fa-edit table_ico yellow_ico" id="edit_'+countnum+'" href="javascript:void(0)" onclick="edit_phone('+countnum+')" ></a> <a id="delphone_'+countnum+'" class="fa fa-close table_ico red_ico" href="javascript:void(0)" onclick="remove_rec('+countnum+')"></a></div></div>');
	countnum ++;
	$('#countnum').val(countnum);
	$('#phone_number').val('');
	$('#area_code').val('');
}

function edit_phone(pos) {
$(".AddNewPhoneDetail").show();
	var $area_code = jQuery('#area_code');
	var $phone_number = jQuery('#phone_number');
	var $phone_type = jQuery('#phone_type');
	var $edit_area_code = jQuery('#areacode'+pos);
	var $edit_phone_number = jQuery('#phonenumber'+pos);
	var $edit_phone_type = jQuery('#phonetype'+pos);
	$area_code.val($edit_area_code.val());
	$phone_number.val('('+$edit_area_code.val()+')-'+$edit_phone_number.val());
	$phone_type.val($edit_phone_type.val());
	enable_edit(pos);
}
function edit_temp_save(pos) {
	var area_code = jQuery('#area_code');
	var phone_number = jQuery('#phone_number');
	var phone_type = jQuery('#phone_type');
	var edit_area_code = jQuery('#areacode'+pos);
	var edit_phone_number = jQuery('#phonenumber'+pos);
	var edit_phone_type = jQuery('#phonetype'+pos);
	var phone_number_val = jQuery('#phone_number').val();
	var area_code_val = jQuery('#area_code').val();
	var result =  phone_number_val.split('(');
	var explode_area_code = result[1];
	var AllInfo = explode_area_code.replace(')', '');
	area_code_val = AllInfo.substr(0, 3);
	phone_number_val = phone_number_val.replace(')', '');
	phone_number_val = phone_number_val.replace('(', '');
	phone_number_val = phone_number_val.substr(4, 10);
	phone_number.val(phone_number_val);
	edit_area_code.parent().html('<input type="hidden" id="areacode'+pos+'" name="areacode['+pos+']" value="'+area_code_val+'"><input type="hidden" id="phonenumber'+pos+'" name="phonenumber['+pos+']" value="'+phone_number_val+'">('+area_code_val+')-'+phone_number_val+'');	
	edit_phone_type.parent().html('<input type="hidden" id="phonetype'+pos+'" name="phonetype['+pos+']" value="'+phone_type.val()+'">'+phone_type.val()+'');

	$('#phone_number').val('');
	$('#area_code').val('');
	enable_save(pos);
}


function enable_edit(pos){
	jQuery('#submit_phone').val('Update');
	$('#cancel_phone').hide();
	jQuery('#submit_phone').attr('onclick', "edit_temp_save('"+pos+"')");
}


function enable_save(){

	jQuery('#submit_phone').val('Save');
	$('#cancel_phone').show();
	jQuery('#submit_phone').attr('onclick', "temp_save()");

}


  function remove_add(num){

if (confirm("Are you sure you want to delete?")) {
		$("#add_"+num).remove();
		$('#address_line1').val('');
		$('#city').val('');
		$('#zip').val('');
	}
	return false;
}

function address_save(){
	var address_line1 = $('#address_line1').val();
	var city = $('#city').val();
	var state = $('#state').val();
	var zip = $('#zip').val();
	var address_type = $('#address_type').val();
	var countnumadd = $('#countnumi').val();
	
	if(address_line1 == ''){
		 $('#address_line1').css('border-color','red');
		return false;
	}else{
	 $('#address_line1').css('border-color','');
	}
	if(city == ''){
		 $('#city').css('border-color','red');
		return false;
	}else{
	 $('#city').css('border-color','');
	}
	if(zip == ''){
		 $('#zip').css('border-color','red');
		return false;
	}else{
	 $('#zip').css('border-color','');
	}
	$('#address_msg').append('<div id="add_'+countnumadd+'" class="clas_colrmd col-md-100 PhoneNumberOuter"><div class=" col-md-20 PhoneNumber"><input type="hidden" id="addressline1'+countnumadd+'" name="addressline1_new['+countnumadd+']" value="'+address_line1+'">'+address_line1+'</div><div class=" col-md-20 PhoneNumber"><input type="hidden" id="cities'+countnumadd+'" name="cities_new['+countnumadd+']" value="'+city+'">'+city+'</div><div class=" col-md-10 PhoneNumber"><input type="hidden" id="states'+countnumadd+'" name="states_new['+countnumadd+']" value="'+state+'">'+state+'</div><div class=" col-md-45"><div class=" col-md-30 PhoneNumber"><input type="hidden" id="zipcode'+countnumadd+'" name="zipcode_new['+countnumadd+']" value="'+zip+'">'+zip+'</div><div class=" col-md-50 PhoneNumber"><input type="hidden" id="addresstype'+countnumadd+'" name="addresstype_new['+countnumadd+']" value="'+address_type+'">'+address_type+'</div><div class=" col-md-20 AddressListButtons PhoneNumber"><a class="fa fa-edit table_ico yellow_ico" id="edit_'+countnumadd+'" href="javascript:void(0)" onclick="edit_add('+countnumadd+')" ></a> <a id="deladdress_'+countnumadd+'" class="fa fa-close table_ico red_ico" href="javascript:void(0)" onclick="remove_add('+countnumadd+')"></a></div></div>');
	countnumadd++;
	$('#countnumadd').val(countnumadd);
	
	$('#countnumi').val(countnumadd);
	$('#address_line1').val('');
	$('#city').val('');
	$('#zip').val('');
}

function edit_add(pos) {
 $(".AddNewAddressDetail").show();
	var $address_line1 = jQuery('#address_line1');
	var $city = jQuery('#city');
    var $state = jQuery('#state');
    var $zip = jQuery('#zip');
	var $address_type = jQuery('#address_type');
	var $edit_address_line1 = jQuery('#addressline1'+pos);
	var $edit_city = jQuery('#cities'+pos);
	var $edit_state = jQuery('#states'+pos);
	var $edit_zip = jQuery('#zipcode'+pos);
	var $edit_address_type = jQuery('#addresstype'+pos);
	$address_line1.val($edit_address_line1.val());
	$city.val($edit_city.val());
	$state.val($edit_state.val());
	$zip.val($edit_zip.val());
	$address_type.val($edit_address_type.val());
	enable_add_edit(pos);

}

function edit_add_save(pos) {
	var $address_line1 = jQuery('#address_line1');
	var $city = jQuery('#city');
    var $state = jQuery('#state');
    var $zip = jQuery('#zip');
	var $address_type = jQuery('#address_type');
	var $edit_address_line1 = jQuery('#addressline1'+pos);
	var $edit_city = jQuery('#cities'+pos);
	var $edit_state = jQuery('#states'+pos);
	var $edit_zip = jQuery('#zipcode'+pos);
	var $edit_address_type = jQuery('#addresstype'+pos);
	$edit_address_line1.parent().html('<input type="hidden" id="addressline1'+pos+'" name="addressline1['+pos+']" value="'+$address_line1.val()+'">'+$address_line1.val()+'');
	$edit_city.parent().html('<input type="hidden" id="cities'+pos+'" name="cities['+pos+']" value="'+$city.val()+'">'+$city.val()+'');
	$edit_state.parent().html('<input type="hidden" id="states'+pos+'" name="states['+pos+']" value="'+$state.val()+'">'+$state.val()+'');
	$edit_zip.parent().html('<input type="hidden" id="zipcode'+pos+'" name="zipcode['+pos+']" value="'+$zip.val()+'">'+$zip.val()+'');
	$edit_address_type.parent().html('<input type="hidden" id="addresstype'+pos+'" name="addresstype['+pos+']" value="'+$address_type.val()+'">'+$address_type.val()+'');

	$('#address_line1').val('');
	$('#city').val('');
	$('#zip').val('');
	enable_add_save(pos);
}

function enable_add_edit(pos){

	jQuery('#address_submit').val('Update');
	jQuery('#cancel_address').hide();
	jQuery('#address_submit').attr('onclick', "edit_add_save('"+pos+"')");

}
function enable_add_save(){
	jQuery('#cancel_address').show();
	jQuery('#address_submit').val('Save');
	jQuery('#address_submit').attr('onclick', "address_save()");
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

function makePrimaryPhone(id){
	$.ajax({
		type:'post',
		url:'<?php echo base_url()?>profile/makePrimaryPhone/'+id,
		datatype:'text/html',
		success:function(response){
			if(response){
				location.reload();
			}
		}
	});
}
</script>