<?php $profilePostCustomLine= $this->input->post('CustomLine');
$xcactivate = false;
$defaultProfileCat=array();
$user_profile_categories_post = array(); 
if($this->input->post('profileCategories')){
foreach($this->input->post('profileCategories') as $key=>$value ){

	if($key==1){
		$xcactivate = true;
	}
	if($value=='on'){
		$user_profile_categories_post[] =$key;
	}
}
}
//pr($user_profile_categories_post);

$user_profile_categories = $user_profile_categories_post;
asort($profileCategories);
?>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.8.0.min.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){
$("#phone_number").mask("(999)-999-9999");
$("#phone_number_profile").mask("(999)-999-9999");

});
</script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.jeditable.js" type="text/javascript"></script>
<script type = "text/javascript" >
    history.pushState(null, null, 'set-details');
   window.addEventListener('popstate', function(event) {
    history.pushState(null, null, 'set-details');
    });
    </script>
<script type="text/javascript" charset="utf-8">
function getUserPhoneNumbers(PersonID,ProfileID ){
	$.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('signup/add_phone_number');?>",   
      data: {PersonID:PersonID,ProfileID:ProfileID},  
      success: function(resp){  
		if(resp!="") {
			$('#myModal_1').html(resp).modal();   
		}
        
      }   
    });   
	
}
function getProfileCategories(ProfileID ){
	$.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('signup/get_profile_categories');?>",   
      data: {ProfileID:ProfileID},  
      success: function(resp){   
        $('#myModal_1').html(resp).modal();
		// $('#myModal_1').css('width', '750px');
      }   
    });   
	
}
function getUserAddress(PersonID,ProfileID ){
	$.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('signup/add_card_address');?>",   
      data: {PersonID:PersonID,ProfileID:ProfileID},  
      success: function(resp){   
        $('#myModal_1').html(resp).modal();   
        
      }   
    });   
	
}
function checkCategory(){
//var pp  =  array();
//var profile_cat =  [];
var  profile_cat = '';
var count = 1;
 $(".childCheckBoxUser:checked").each(function(){
	//pp[]=$(this).siblings('span').html();
	//profile_cat.push($(this).siblings('span').html());
	if($(this).siblings('span').html()!="xactimate Experience" && $(this).siblings('span').html()!="General" && $(this).siblings('span').html()!="Specialty"){
		if(count<=5){
			profile_cat+=$(this).siblings('span').html()+',';		
		}
		count++;
	}
});
	//alert(profile_cat);
	profile_cat = profile_cat.substring(0,(profile_cat.length-1));
	$("#business_profile_categories").html(profile_cat);
}
function autoUpdateDetails(FromId,Target){

var targetIDValue = $("#"+FromId).val();

$("."+Target).html(targetIDValue);
}



$(function() {
  $(".first_name_edit").editable("<?php print site_url('signup/update_card_info');?>", { 
	
      indicator : "<img src='<?php echo SITE_THEME;?>default/assets/img/indicator.gif'>",
      type   : 'text',
	  name : 'first_name',	
	  callback : function(value, settings) {
       $("#first_name").val(value); 
     },
	submitdata : function() {
      return {id : this.id};
    },
      submit : '',
      cancel : '',
	  onblur:'submit',
      cssclass : "editable"
  });
  $(".last_name_edit").editable("<?php print site_url('signup/update_card_info');?>", { 
	
      indicator : "<img src='<?php echo SITE_THEME;?>default/assets/img/indicator.gif'>",
      type   : 'text',
	  name : 'last_name',
	 callback : function(value, settings) {   
		$("#last_name").val(value); 
     },
		submitdata : function() {
			
      return {id : this.id};
    },
      submit : '',
      cancel : '',
	  onblur:'submit',
      cssclass : "editable"
  });
  
  $(".custom_line_edit").editable("<?php print site_url('signup/update_card_info');?>", { 
      indicator : "<img src='<?php echo SITE_THEME;?>default/assets/img/indicator.gif'>",
      type   : 'text',
	  name : 'custom_line',
	 callback : function(value, settings) {   
		$("#CustomLine").val(value); 
     },
		submitdata : function() {
			
      return {id : this.id};
    },
      submit : '',
      cancel : '',
	  onblur:'submit',
      cssclass : "editable"
  });
  $(".company_name_edit").editable("<?php print site_url('ajaxdata/update_card_info');?>", {
      indicator : "<img src='<?php echo SITE_THEME;?>default/assets/img/indicator.gif'>",
      type   : 'text',
	  name : 'company_name',
	  submitdata : function() {
      return {id : this.id};
		},
      submit : '',
      cancel : '',
	  onblur:'submit',
      cssclass : "editable"
  });
  });
</script>
<script>
function deleteItem() {
if (confirm("Are you sure you want to delete this business card?")) {
return true;
}
return false;
} 
function change_feature_img(img_id){
var r = confirm("Do you want this image to set as profile image?");
if (r == true) {
$.ajax({
type: "POST",
url:  "<?php echo site_url('profile/set_feature_image/');?>",
data: {img_id : img_id},
async: false,
dataType: "html",
success: function(html){
$('#SetFeatureImage').html(html);
}
});
}
} 
function password_reset(){
$.ajax({
type: "POST",
url:  "<?php echo site_url('profile/reset_password/');?>",
data: {old_password : $('#old_password').val(),new_password : $('#new_password').val(),confirm_password : $('#confirm_password').val()},
async: false,
dataType: "json",
success: function(msg){
if(msg.success){
$('#error_msg').html("");
$('#notice_msg').html(msg.success);
$('#notice_msg').show();
}else if(msg.error){
$('#error_msg').html("");
$('#error_msg').html(msg.error);
$('#error_msg').show();
}else{
$('#error_msg').html("");
$('#error_msg').html(msg);	
$('#error_msg').show();
}
if($('#error_msg.error')) {
setTimeout("$('#error_msg.error').slideUp();", 4000);
}
if($('#notice_msg.succeess')) {
setTimeout("$('#notice_msg.succeess').slideUp();", 4000);
}			   
}
});
} 
</script>

<div class="container">
  <div class="row table-responsive">
    <article class="col-xs-100 maincontent">
    <div class="col-md-100 col-md-offset-0 col-sm-100 col-sm-offset-0 signup_area">
      <div class="panel panel-default">
      <div class="panel-body">
      <ul class="top_steps">
        <li class="done"><a href="#"><span class="number">1</span>
          <div class="step_name"><span>Step one</span>Signup</div>
          </a></li>
        <li class="done"><a href="#"> <span class="number">2</span>
          <div class="step_name"><span>Step two</span>Verify</div>
          </a></li>
        <li class="active"><a href="#"> <span class="number">3</span>
          <div class="step_name"><span>Step three</span>complete profile</div>
          </a></li>
        <li><a href="#"><span class="number">4</span>
          <div class="step_name"><span>Step Four</span>Confirmation</div>
          </a></li>
        <?php /*<li><a href="#"><span class="number">4</span>
          <div class="step_name"><span>Step Four</span>Plans & Payment</div>
          </a></li>
       
        <li><a href="#"><span class="number">5</span>
          <div class="step_name"><span>Step Five</span>Confirmation</div>
          </a></li>*/?>
      </ul>
      <div class="col-md-94 col-md-offset-3 padding-top">
        <div class="padding-left-right">
          <h3 class="thin text-center main_title">Your email has been authenticated.  Please enter a password for your account. </h3>
          <?php /*<p class="regular"><i>*Initially, the only thing on the card would be an anon image and the user’s name.  The other information appears on the 
          card as user completes their profile.</i></p>*/?>
        </div>
      </div>
      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message_success').'</p>'; ?></div>
      <form id="set_detail_form" action="<?php //echo site_url('signup/skills_set');?>" method="post" class="full_width"  data-parsley-validate onsubmit="return checkcorrectPass()">
        <input type="hidden" value="<?php 
 	if($this->input->post('last_name')) { echo $this->input->post('last_name');}else {	
 echo $this->session->userdata('UserLastName'); }?>"  id="last_name" name="last_name" >
        <input type="hidden" value="<?php 
 	if($this->input->post('first_name')) { echo $this->input->post('first_name');}else {	
 echo $this->session->userdata('UserFirstName'); }?>"  id="first_name" name="first_name" >
 
     
	<div class='panel-container'>
		
          <div id="choose_password" class="common_lower_profile">
            <div class="col-md-80 col-md-offset-10 double_column_form">
			
				
				<div class="col-md-100 col-xs-100 double_column_form">
				<div class="top-margin clearfix custom_line_for">
                  <div class="slider_content_row_2">
                    <label class="col-md-100 text-left">Password: <span class="text-danger">*</span></label>
                    <div class=" col-md-100 col-xs-100">
                      <div class="set-details-password">
                        <div class="slider_txtfield">
                          <input type="password" name="password" id="password" maxlength = "100" class="form-control jc_customToolTip"  onkeyup="password_check(this.value)" onblur="password_check(this.value)" onclick="password_check(this.value)" data-parsley-required data-parsley-error-message="The password field is required">
                        </div>
                        <span id="show-password" onclick="showHidePassword('show-password','password');"><i class="fa fa-eye" ></i></span> </div>
                      <?php echo form_error('password','<p class="error">','</p>');?></div>
                    <!--<div class=" col-md-100">(Requires password to be at least 1 lowercase, 1 number, 1 symbal and a min of 8 chararacters)</div>--> 
                  </div>
                </div>
                <div class="top-margin clearfix custom_line_for">
                  <div class="slider_content_row_2">
                    <label class="col-md-100 col-xs-100 text-left">Confirm Password: <span class="text-danger">*</span></label>
                    <div class=" col-md-100 col-xs-100">
                      <div class="set-details-password">
                        <div class="slider_txtfield">
                          <input type="password" name="confirm_password" id="confirm_password" maxlength = "100" class="form-control jc_customToolTip"   onkeyup="confirm_password_check(this.value)" data-parsley-required data-parsley-error-message="The confirm password field is required and should match with password" data-parsley-equalto="#password">
                        </div>
                        <span id="show-password-confirm" onclick="showHidePassword('show-password-confirm','confirm_password')"><i class="fa fa-eye" ></i></span> </div>
                      <?php echo form_error('confirm_password','<p class="error">','</p>');?></div>
                  </div>
                </div>
				</div>
				<div class="col-md-100 col-xs-100 double_column_form">
                <div class="top-margin clearfix custom_line_for">
                  <div class="slider_content_row_2">
                    <label class="col-md-100 col-xs-100 text-left">Referral Number:(Optional)</label>
                    <div class="col-md-100 col-xs-100">
                      <div class="slider_txtfield">
                        <input type="text" name="ref_number" id="ref_number" maxlength = "100" class="form-control "  >
                      </div>
                      <?php echo form_error('ref_number','<p class="error">','</p>');?> </div>
                  </div>
                </div>
				
				<div class="top-margin clearfix custom_line_for">
                  <div class="slider_content_row_2">
                    <label class="col-md-100 col-xs-100 text-left">Promo Code:(Optional)</label>
                    <div class="col-md-100 col-xs-100">
                      <div class="slider_txtfield">
                        <input type="text" name="promo_code_number" id="promo_code_number" maxlength = "100" class="form-control "  >
                      </div>
                      <?php echo form_error('promo_code_number','<p class="error">','</p>');?> </div>
                  </div>
                </div>
				
				 </div>
				<div class="col-md-100 col-xs-100 double_column_form">
				<div class="top-margin clearfix custom_line_for" style="display:none">
                  <div class="slider_content_row_2">
                    <div class="col-md-100 col-xs-100">
                      <div class="slider_txtfield">
						<span class="textLabel ">Keys</span>
                        <input type="number" onkeyup="updateprice_bal()" name="num_keys" id="num_keys" maxlength = "100" class="first-left-input number_only " value="<?php echo $this->input->post('num_keys')!=''?$this->input->post('num_keys'):'0';?>" data-parsley-required data-parsley-error-message="The key field is required" >
                      </div>
                      <?php echo form_error('num_keys','<p class="error">','</p>');?> </div>
                  </div>
                </div>
				
				<div class="top-margin clearfix custom_line_for" style="display:none">
                  <div class="slider_content_row_2">
                    <div class="col-md-100 col-xs-100">
                      <div class="slider_txtfield">
					  <span class="textLabel ">Locations</span>
                        <input type="number"  onkeyup="updateprice_bal()" name="num_location" id="num_location" maxlength = "100" class="first-left-input number_only " value="<?php echo $this->input->post('num_location')!=''?$this->input->post('num_location'):'1';?>" data-parsley-required data-parsley-error-message="The location field is required " >
                      </div>
                      <?php echo form_error('num_location','<p class="error">','</p>');?> </div>
                  </div>
                </div>
				
				
				
                <?php /*<div class="top-margin clearfix custom_line_for">
                <label class="col-md-100 text-left">Gender:</label>
                <div class="col-md-100">
                  <div class="col-md-50 padding-12">
                    <input type="radio" name="gender" value="male" <?php if($this->input->post('gender') && $this->input->post('gender')=='male') {echo 'checked';} ?>>
                    Male </div>
                  <div class="col-md-50 padding-12">
                    <input type="radio"name="gender"  value="female" <?php if($this->input->post('gender') && $this->input->post('gender')=='female') {echo 'checked';} ?>>
                    Female</div>
					  <?php echo form_error('gender','<p class="error">','</p>');?>
                </div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-100 text-left">Website:<span class="text-danger"></span></label>
                <div class=" col-md-100">
                  <input type="text" value="<?php echo $this->input->post('website');?>" class="form-control" maxlength="100" id="website" name="website">
                </div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-100 text-left">Facebook:<span class="text-danger"></span></label>
                <div class=" col-md-100">
                  <input type="text" value="<?php echo $this->input->post('Facebook');?>" class="form-control" maxlength="100" id="Facebook" name="Facebook">
                </div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-100 text-left">Twitter:<span class="text-danger"></span></label>
                <div class=" col-md-100">
                  <input type="text" value="<?php echo $this->input->post('Twitter');?>" class="form-control" maxlength="100" id="Twitter" name="Twitter">
                </div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-100 text-left">LinkedIn:<span class="text-danger"></span></label>
                <div class=" col-md-100">
                  <input type="text" value="<?php echo $this->input->post('LinkedIn');?>" class="form-control" maxlength="100" id="LinkedIn" name="LinkedIn">
                </div>
              </div>
              <div class="top-margin clearfix full_width">
                <div class="col-md-100">
                  <label class="col-md-100 text-left">Biography</label>
                </div>
                <div class=" col-md-100">
                  <textarea class="form-control" name="Biography"><?php echo $this->input->post('Biography');?></textarea>
                </div>
              </div>*/?>
                <div class="top-margin clearfix full_width TopMargin30">
                  <div class="col-md-100 col-xs-100 text-center">
                    <button class="btn arrow_btn_green set-detail-password" type="submit">Next</button>
                    <!-- <a class="btn arrow_btn set-detail-password" href="skills_set.php">Next</a>--> 
                  </div>
                </div>
                <div class="top-margin clearfix full_width">
                  <div class="col-md-100 col-xs-100 TopMargin200 "></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        </div>
        <!-- End Profile Category   Area-->
        </div>
      </form>
    </div>
  </div>
</div>
</article>
<!-- /Article -->

</div>
</div>
<!-- /container --> 

<script src="<?php echo SITE_THEME;?>default/assets/lightbox/dist/ekko-lightbox.min.js"></script> 
<script type="text/javascript">

function updateprice_bal()
{

var location_val = $("#num_location").val().trim();
var key_val = $("#num_keys").val().trim();
var monthlyAmount=(key_val*10)+(location_val*25);
  // alert(monthlyAmount);
$("#subs_price_dy").html(monthlyAmount+'.00');

}

$(document).ready(function ($) {
// delegate calls to data-toggle="lightbox"
$(document).delegate('*[data-toggle="lightbox"]:not([data-gallery="navigateTo"])', 'click', function(event) {
event.preventDefault();
return $(this).ekkoLightbox({
onShown: function() {
if (window.console) {
return console.log('Checking our the events huh?');
}
},
onNavigate: function(direction, itemIndex) {
if (window.console) {
return console.log('Navigating '+direction+'. Current item: '+itemIndex);
}
}
});
});
});

 $(document).ready(

    function() {
	updateprice_bal();
	
	// $('#password').tooltip({'trigger':'focus', 'title': 'Password tooltip'});
	
	//<li id="capital" class="invalid">At least <strong>one uppercase letter</strong><i id="capitalIc" class="fa fa-times fa-cross-tick"></i></li>
	
	   $('#password').tooltip({show:true,'trigger':'focus',title: '<div id="pswd_info"><h4>Password must meet the following requirements:</h4><ul><li id="letter" class="invalid">At least <strong>one lowercase letter</strong><i id="letterIc" class="fa fa-times fa-cross-tick"></i></li><li id="number" class="invalid">At least <strong>one special symbol</strong><i id="numberIc"  class="fa fa-times fa-cross-tick"></i></li><li id="numberOne" class="invalid">At least <strong>one number</strong><i id="numberOneIc" class="fa fa-times fa-cross-tick"></i></li><li id="length" class="invalid">Be at least <strong>8 characters</strong><i id="lengthIc" class="fa fa-times fa-cross-tick"></i></li> </ul></div>', html: true, placement: "bottom",container:false}); 
	   
	   $('#confirm_password').tooltip({show:true,'trigger':'focus',title: '<div id="pswd_info"><h4>Confirm Password must meet the following requirements:</h4><ul><li id="password-match" class="invalid">Confirm password should be match with password <i id="password-matchIc" class="fa fa-times fa-cross-tick"></i></li></ul></div>', html: true, placement: "bottom",container:false}); 
	   
    //   $("[data-toggle='tooltip']").tooltip('show');
		
	   
        //Checking User 
		$(".childCheckBoxUser").click(
			function() {
			$(this).siblings('ul').find("input[type='checkbox']").prop('checked', this.checked);
				var that = $(this);
				
				
                var parentUL = that.parent().parent();
				var parentChk = parentUL.parent().find("input:first:not('#profile_cat_1')");
				
                var oneChecked = false;
					parentUL.find("input").each(function(e){
							oneChecked = oneChecked || this.checked;
						
					}
				
				);
				
                //console.log(oneChecked);
				//var childlength = $(this).siblings('ul').find("input[type='checkbox']").length;
				if($(this).attr('id')== 'profile_cat_1') {
					$("#Xactimate_lable").html("");
					if ($(this).prop('checked')==true){ 
						$("#Xactimate_lable").html("Xactimate");
					}
				 
				}else {
					parentChk.attr("checked", oneChecked);
				}
				checkCategory();
				
               
			}
		);

 }
);
function update_profile_categories(){
	  jQuery(document).ajaxStart(function () {	  //show ajax indicator
		ajaxindicatorstart('loading data.. please wait..');
  }).ajaxStop(function () {	  //hide ajax indicator
		ajaxindicatorstop();
  });
					$.ajax({   	type: "POST",
          				url:  "<?php echo site_url('profile/save_profile_categories');?>",
          				data: $("#profile_categories_form").serialize(),
          				dataType: "json",					
          				success: function(data){  						
								
          					  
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
	
	function password_check(password_val){	
		$("#letter").show();
        $("#capital").show();
		$("#number").show();
		$("#length").show();
		$("#numberOne").show();
		var errorPass = 0;
		re = /^\w+$/;       
		   
			  chkNumber = /[^a-zA-Z\d]/;			  
				if(password_val.length > 7){
						//$("#length").hide();	
						$("#lengthIc").removeClass('fa fa-times fa-cross-tick');	
						$("#lengthIc").addClass('fa fa-check fa-green-tick');	
				}else {
					$("#lengthIc").removeClass('fa fa-check fa-green-tick');	
					$("#lengthIc").addClass('fa fa-times fa-cross-tick');	
					errorPass = errorPass+1;
				}	
			
				if(/\d/.test(password_val)){
					//$("#numberOne").hide();
					$("#numberOneIc").removeClass('fa fa-times fa-cross-tick');	
					$("#numberOneIc").addClass('fa fa-check fa-green-tick');	
				
				}else {
						$("#numberOneIc").removeClass('fa fa-check fa-green-tick');	
						$("#numberOneIc").addClass('fa fa-times fa-cross-tick');
						errorPass = errorPass+1;
				}
			if(/[a-z]/.test(password_val)){
					//$("#letter").hide();	
						$("#letterIc").removeClass('fa fa-times fa-cross-tick');	
						$("#letterIc").addClass('fa fa-check fa-green-tick');					
			}else {	
					$("#letterIc").removeClass('fa fa-check fa-green-tick');	
					$("#letterIc").addClass('fa fa-times fa-cross-tick');
					errorPass = errorPass+1;
			}		
			
			/* if(/[A-Z]/.test(password_val)){
					//$("#capital").hide();
					$("#capitalIc").removeClass('fa fa-times fa-cross-tick');	
					$("#capitalIc").addClass('fa fa-check fa-green-tick');	
					
			}else {
					$("#capitalIc").removeClass('fa fa-check fa-green-tick');	
					$("#capitalIc").addClass('fa fa-times fa-cross-tick');
					errorPass = errorPass+1;
			} */
			
			// !"#$%&'()*+,-./:;<=> ?@[\]^_`{|}~

			 //var regExp = /[_\-!\"@#$%;,.:]/;
			 var regExp = /[\'.,:;*?~`!@#$%^&+=\\\-_)(<>{}]|\]|\[|\/|\\\|\"|\|/;
			 //var regExp = /!\"\/:;<=>?#$%&\'()*+,-.@[\]^_`{|}~/;
			 if(regExp.test(password_val)){
					//$("#number").hide();
						$("#numberIc").removeClass('fa fa-times fa-cross-tick');	
						$("#numberIc").addClass('fa fa-check fa-green-tick');	
					
			 }else {
					$("#numberIc").removeClass('fa fa-check fa-green-tick');	
					$("#numberIc").addClass('fa fa-times fa-cross-tick');	
					errorPass = errorPass+1;
				}
	
		//alert(errorPass)
		
			if(errorPass == 0){
				//$('#password').tooltip('hide');
			}
			
		if(errorPass == 0){
			return true;
		}else{
			
			return false;
		}
		
	}
	
	function checkcorrectPass(){
		var passval = $("#password").val();
		
		if(!password_check(passval)){
		
		$("#password").focus();
		password_check(passval);
		return false;
		}else{
		return true;
		}
		
	}
	
	function confirm_password_check(password_val){	
			$("#capital").show();
			error =  true;
			if(password_val == $("#password").val()){
				//$("#password-match").hide();
					$("#password-matchIc").removeClass('fa fa-times fa-cross-tick');	
						$("#password-matchIc").addClass('fa fa-check fa-green-tick');	
				
				error = false;
			}
			if(error == false){
				//$('#confirm_password').tooltip('hide');
			}
	}
function showHidePassword(targetID ,PasswordID){

	//$('#'+PasswordID).tooltip('show');
	//password_check($('#'+PasswordID).val());
	if($("#"+targetID).html() == '<i class="fa fa-eye"></i>'){
		$("#"+targetID).html('<i class="fa fa-eye-slash"></i>')
		$('#'+PasswordID).get(0).setAttribute('type', 'text');
	}else {
		$("#"+targetID).html('<i class="fa fa-eye"></i>')
		$('#'+PasswordID).get(0).setAttribute('type', 'password');
	}
	
}

jQuery(document).ready(function(){
	jQuery('#set_detail_form').parsley();
});

</script>
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
