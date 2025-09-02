<script type="text/javascript" >
jQuery(document).ready(function() {
$('#cancel_phone').click(function() {	  $('#phone_number').val('');
$('#area_code').val('');
$('#phone_number').css('border-color','');
$('#area_code').css('border-color','');
enable_save();
});
});
function checkvalid(){
var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
var name = $('#firstname').val();
var lastname = $('#lastname').val();
var emailaddress = $('#emailaddress').val();
var people_type = $('#people_type').val();
var zip = $('#zipcode').val();
if(name == ''){
$('#firstname').css('border-color','red');
$( "#firstname" ).focus();
return false;
}else{
$('#firstname').css('border-color','');
}
if(lastname == ''){
$('#lastname').css('border-color','red');
$( "#lastname" ).focus();
return false;
}else{
$('#lastname').css('border-color','');
}
if(people_type == ''){
$('#people_type').css('border-color','red');
$( "#people_type" ).focus();
return false;
}else{
$('#people_type').css('border-color','');
}
if(zip != '' && !$.isNumeric(zip)){
$('#zipcode').css('border-color','red');
$( "#zipcode" ).focus();
return $.isNumeric(zip);
}
if (emailaddress!='' && !filter.test(emailaddress)) {
$('#emailaddress').css('border-color','red');
$( "#emailaddress" ).focus();
return false;
}
}
function remove_rec(num){
if (confirm("Are you sure you want to delete?")) {
$("#phone_"+num).remove();
$('#area_code').val('');
$('#phone_number').val('');
enable_save();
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
$('#msg').append('<div id="phone_'+countnum+'" class="clas_colrmd col-md-100 PhoneNumberOuter text-left"><div class="col-md-50 PhoneNumber"><input type="hidden" id="areacode'+countnum+'" name="areacode_new['+countnum+']" value="'+area_code+'">('+area_code+')-<input type="hidden" id="phonenumber'+countnum+'" name="phonenumber_new['+countnum+']" value="'+phone_number+'">'+phone_number+'</div><div class="col-md-30 PhoneNumber"><input type="hidden" id="phonetype'+countnum+'" name="phonetype_new['+countnum+']" value="'+phone_type+'">'+phone_type+'</div><div class="col-md-20 PhoneNumber text-right"><a class="fa fa-edit table_ico yellow_ico" id="edit_'+countnum+'" href="javascript:void(0)" onclick="edit_phone('+countnum+')" ></a> <a class="fa fa-close table_ico red_ico" id="delphone_'+countnum+'" href="javascript:void(0)" onclick="remove_rec('+countnum+')"></a></div></div>');
countnum ++;
$('#countnum').val(countnum);
$('#phone_number').val('');
$('#area_code').val('');
}
function edit_phone(pos) {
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
phone_number.val(phone_number_val)
edit_area_code.parent().html('<input type="hidden" id="areacode'+pos+'" name="areacode['+pos+']" value="'+area_code_val+'"><input type="hidden" id="phonenumber'+pos+'" name="phonenumber['+pos+']" value="'+phone_number_val+'">('+area_code_val+')-'+phone_number_val+'');
//edit_area_code.parent().html('<input type="hidden" id="areacode'+pos+'" name="areacode['+pos+']" value="'+area_code.val()+'">'+area_code.val()+'');
//edit_phone_number.parent().html('<input type="hidden" id="phonenumber'+pos+'" name="phonenumber['+pos+']" value="'+phone_number.val()+'">'+phone_number.val()+'');
edit_phone_type.parent().html('<input type="hidden" id="phonetype'+pos+'" name="phonetype['+pos+']" value="'+phone_type.val()+'">'+phone_type.val()+'');
$('#phone_number').val('');
$('#area_code').val('');
enable_save(pos);
}
function enable_edit(pos){
jQuery('#submit_phone').val('Update');
jQuery('#cancel_phone').hide();
jQuery('#submit_phone').attr('onclick', "edit_temp_save('"+pos+"')");
}
function enable_save(){
jQuery('#cancel_phone').show();
jQuery('#submit_phone').val('Save');
jQuery('#submit_phone').attr('onclick', "temp_save()");
}
function show_commission(type){
$('#commission_div').show();
/*if(type== 1){
$('#commission_div').show();
}else{
$('#commission_div').hide();
}*/
if(type == '3'){
$("#Installer").show();
} else {
$("#Installer").hide();
}
if(type == '4'){
// $("#insurance_company").val('Insurance Company 1');
$("#InsuranceCompany").show();
} else {
//$("#insurance_company").val('');
$("#InsuranceCompany").hide();
}
}
</script>  