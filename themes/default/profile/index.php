
<?php 
$CI =& get_instance();
//pr($companyLocation);
if($UserDetail[0]['Gender']=='' || $UserDetail[0]['Gender']==NULL){

	$UserDetail[0]['Gender'] = 'male';
}
$profileCustomLine = json_decode($UserDetail[0]['CustomLine']);
$user_profile_categories = $UserDetail[0]['ProfileCategories'];
$user_profile_categories = explode(',',$user_profile_categories);
asort($profileCategories);
/* foreach ($profileCategories as $cat){
	$selectedparent = '';
		if(in_array($cat['ID'],$user_profile_categories)){
			if($cat['ID']!="1"){
				$profile_category_name[]=$cat['Label'];
			}else {
				$xactimate = true;
			}
		
		$selectedparent = 'checked="checked"';		
	}
 }  */
foreach ($profileCategories as $cat){
		foreach($cat['ChildCategories'] as $childcat){
			$selectedparent = '';
		if(in_array($childcat['ID'],$user_profile_categories)){
			if($childcat['ID']!="1"){
				$profile_category_name[$cat['Label']][]=$childcat['Label'];
			}else {
				$xactimate = true;
			}
		
		$selectedparent = 'checked="checked"';		
	}
		}
	
 }
 ?>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/skill-tab.css">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.8.0.min.js"></script>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<?php include('profilejs.php'); ?>
<script type="text/javascript">
$(function(){
//$("#demo2").maskMoney();
$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
$("#phone_number").mask("(999)-999-9999");
$("#phone_number_profile").mask("(999)-999-9999");
$("#statustxt").val('');
$("select#insurance").change();
});
</script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.jeditable.js" type="text/javascript"></script>
<script type="text/javascript" charset="utf-8">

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

function autoUpdateDetailsByClass(FromId,Target){
var targetIDValue = $("."+FromId).val();
$("."+Target).html(targetIDValue);
}
function getUserPhoneNumbers(PersonID,ProfileID ){
	$.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('ajaxdata/card_phone_number');?>",   
      data: {PersonID:PersonID,ProfileID:ProfileID},  
      success: function(resp){   
        $('#myModal_1').html(resp).modal();   
        
      }   
    });   
	}
function getProfileCategories(ProfileID ){
	$.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('ajaxdata/get_profile_categories');?>",   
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
      url:  "<?php echo site_url('ajaxdata/card_address');?>",   
      data: {PersonID:PersonID,ProfileID:ProfileID},  
      success: function(resp){   
        $('#myModal_1').html(resp).modal();   
        
      }   
    });   
	}
$(function() {

default_change_company_settings(<?php echo $CI->session->userdata('CompanyID');?>);

function default_change_company_settings(company_id){
  
      $.ajax({    type: "POST",
        url:  "<?php echo site_url('Profile/change_company_settings');?>",
        data: {company_id:company_id},
        success: function(data){ 
        if(company_id!="") {
          $("#company_location_display").html(data);
        }else {
          $("#company_location_display").html("No record found.");
        }
        }
      });
}
  /* // Code Commented by Pran (Click able Function on Business Caard)
  $(".first_name_edit").editable("<?php print site_url('ajaxdata/update_card_info');?>", { 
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
  $(".last_name_edit").editable("<?php print site_url('ajaxdata/update_card_info');?>", { 
	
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
 $(".custom_line_edit").editable("<?php print site_url('ajaxdata/update_card_info');?>", { 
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
  $(".company_name_edit").editable("<?php print site_url('ajaxdata	/update_card_info');?>", {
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
  });*/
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
url:  "<?php echo site_url('Profile/set_feature_image/');?>",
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
url:  "<?php echo site_url('Profile/reset_password/');?>",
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
<script>
function deleteItem() {
if (confirm("Are you sure you want to delete this business card?")) {
return true;
}
return false;
}	
</script>
<?php 
$phonenumberTabClass = '';
$addressTabClass = '';
$profileTabClass = '';
$location_managementTabClass = '';
$location_settingsTabClass = '';

if($this->input->get('phonetab')=='yes'){
	$phonenumberTabClass = 'active';
}elseif($this->input->get('addresstab')=='yes'){
	$addressTabClass = 'active';
}elseif($this->input->get('pagename')=='locationsettings'){
	$location_settingsTabClass = 'active';
}elseif($this->input->get('pagename')=='locationmanagement' && $this->session->userdata('UserRoleID')!=USER_ROLE_FREE_USER){
	$location_managementTabClass = 'active';
}else{
	$profileTabClass = 'active';
} ?>

<div class="padding_start">
  <div class="container text-center">
    <div class="profile-tabs">
    
    <div class="margin-top-20"></div>
    <div class="customtabs" id="profileTabsNavigation">
    <div id='tabs'>
      <ul class="nav nav-tabs ProfileNavTabs">
        <li class="<?php echo $profileTabClass;?>"><a href="#profile_step1" data-toggle="tab">Profile</a></li>
        <?php /*<li class="<?php echo $phonenumberTabClass;?>"><a href="#profile_step2" data-toggle="tab">phone numbers</a></li>
        <li class="<?php echo $addressTabClass;?>"><a href="#profile_step3" data-toggle="tab">address</a></li>*/?>
        <li class=""><a href="#profile_step4" data-toggle="tab">Business Card</a></li>
        <?php if(check_privileges('company-settings-page')==true && $this->session->userdata('UserRoleID')!=USER_ROLE_FREE_USER) { ?>
        <li class="<?php echo $location_settingsTabClass;?>"><a href="#profile_step5" data-toggle="tab">Location Settings</a></li>
        <?php } ?>
        <?php /*if(check_privileges('company-settings-page')==true) { ?>
        <li class="<?php echo $location_managementTabClass;?>"><a href="#profile_step6" data-toggle="tab">Location Management</a></li>
        <?php }*/ ?>
       
      </ul>
    </div>
    </div>
    <div class="upgrade-my-account-subscription"><a href="<?php echo site_url('pricing');?>" class="btn job_green">Upgrade Plan</a></div>
    <div class="upgrade-my-account-subscription cancel-subscription"><a   href="<?php echo site_url('Profile/cancel_subscription');?>" onclick="return confirm('Are you sure you want to Cancel Subscription?');" class="btn">Cancel Plan</a></div>
    </div>
  </div>
  <div class="tab-content">
	
    <div class="tab-pane <?php echo $profileTabClass;?>" id="profile_step1">
      <div class="ProfileInnerWrapper">
        <div class="col-lg-21 col-md-30 col-sm-40 col-xs-100 PofileInnerLeftSection">
          <?php include 'user_profile_area.php';?>
        </div>
        <div class="col-md-77 col-md-offset-2 ProfileRightSection">
		<div class="errormsg"><?php echo $this->session->userdata('displayError');
		$this->session->set_userdata('displayError','');
		?> </div>
          <div class="JobCrapperContactDetail">
            <h3 class="subtitle">Account Settings</h3>
            <div class="greybg ">
              <form name="account_settings" id="account_settings" method="post" action="<?php echo site_url('Profile');?>" enctype="multipart/form-data">
			  <div class="accountSetting_mobile">
                <?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?>
                <?php
echo validation_errors('<p class="error">');
echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';
?>
                <div class="row">
                  <div class="col-md-23">
                    <div class="clearfix top-margin">
                      <div class="row">
                      <div class="slider_content_row_2">
                        <label class="col-md-100 col-md-offset-10 capital_label">First Name:<span class="text-danger"></span></label>
                        <div class=" col-md-100 col-xs-100">
                         <div class="slider_txtfield"> <input type="text" value="<?php echo htmlspecialchars($UserDetail[0]['FirstName'],ENT_QUOTES);?>" class="form-control" maxlength="100" id="first_name" name="first_name" onkeyup="autoUpdateDetails('first_name','first_name_edit')"></div>
                          <?php echo form_error('first_name','<p class="error">','</p>');?></div></div>
                      </div>
                    </div>
                  </div>
                  <?php if(check_privileges('profile-page-user-email')==true){ ?>
                    <div class="col-md-23 col-md-offset-2">
                      <div class="clearfix top-margin">
                        <div class="row"> <div class="slider_content_row_2">
                          <label class="col-md-100 col-md-offset-10 capital_label">Email:<span class="text-danger"></span></label>
                          <div class=" col-md-100 col-xs-100">
                            <div class="slider_txtfield"><input type="text" value="<?php echo $UserDetail[0]['UserEmail'];?>" class="form-control" maxlength="100" id="user_email" name="user_email"></div>
                            <?php echo form_error('user_email','<p class="error">','</p>');?></div>
                        </div></div>
                      </div>
                    </div>
                  <?php } 
                  
                   if(check_privileges('profile-page-user-website')==true){
                  ?>
                    <div class="col-md-24 col-md-offset-2">
                      <div class="clearfix top-margin">
                        <div class="row"> <div class="slider_content_row_2">
                          <label class="col-md-100 col-md-offset-10 capital_label">Website url <i></i>:<span class="text-danger"></span></label>
                          <div class=" col-md-100 col-xs-100">
                            <div class="slider_txtfield"><input type="text" value="<?php echo $UserDetail[0]['Website'];?>" class="form-control" maxlength="100" id="website" name="website" placeholder="www.sample.com"></div>
                          </div>
                        </div></div>
                      </div>
                    </div>
                  <?php } ?>
                  <div class="col-md-24 col-md-offset-2">
                    <div class="top-margin clearfix">
                      <div class="row">
                        <label class="col-md-100 capital_label"><b>Gender:</b></label>
                        <div class="col-md-100 chk-grp">
                          <div class="col-md-50 col-sm-50 col-xs-50">
                            <input type="radio" name="gender" value="male" <?php if(isset($UserDetail[0]['Gender']) && $UserDetail[0]['Gender']=='male') {echo 'checked';} ?>>
                            Male </div>
                          <div class="col-md-50 col-sm-50 col-xs-50">
                            <input type="radio"name="gender"  value="female" <?php if(isset($UserDetail[0]['Gender']) && $UserDetail[0]['Gender']=='female') {echo 'checked';} ?>>
                            Female</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-23">
                    <div class="clearfix top-margin">
                      <div class="row"> <div class="slider_content_row_2">
                        <label class="col-md-100 col-md-offset-10 capital_label">Last Name:<span class="text-danger"></span></label>
                        <div class=" col-md-100 col-xs-100">
                         <div class="slider_txtfield"> <input type="text" value="<?php echo htmlspecialchars($UserDetail[0]['LastName'],ENT_QUOTES);?>" class="form-control" maxlength="100" id="last_name" name="last_name" onkeyup="autoUpdateDetails('last_name','last_name_edit')"></div>
                          <?php echo form_error('last_name','<p class="error">','</p>');?></div>
                      </div></div>
                    </div>
                  </div>
                  <div class="col-md-23 col-md-offset-2">
                    <div class="clearfix top-margin">
                      <div class="row"> <div class="slider_content_row_2">
                        <label class="col-md-100 col-md-offset-10 capital_label">Confirm Email:<span class="text-danger"></span></label>
                        <div class=" col-md-100 col-xs-100">
                         <div class="slider_txtfield"> <input type="text" value="<?php echo $UserDetail[0]['confirm_email'];?>" class="form-control" maxlength="100" id="confirm_email" name="confirm_email"></div>
                          <?php echo form_error('confirm_email','<p class="error">','</p>');?> </div>
                      </div></div>
                    </div>
                  </div>
                  <div class="col-md-24 col-md-offset-2">
                    <div class="clearfix top-margin">
                      <div class="row"> <div class="slider_content_row_2">
                        <label class="col-md-100 col-md-offset-10 capital_label">Business Name:<span class="text-danger"></span></label>
                        <div class=" col-md-100 col-xs-100">
                          <div class="slider_txtfield"><input type="text" value="<?php echo htmlspecialchars($UserDetail[0]['BusinessName'],ENT_QUOTES);?>" class="form-control" maxlength="100" id="BusinessName" name="BusinessName"></div>
                        </div>
                      </div></div>
                    </div>
                  </div>
                  <div class="col-md-24 col-md-offset-2">
                    <div class="top-margin clearfix">
                      <div class="row">
                        <label class="col-md-100 capital_label"><b>Upload Resume</b></label>
                      </div>
                      <div class="upload col-md-100">
                        <input type="file" class="form-control" name="user_resume" id="user_resume" />
                      </div>
                      <label class=""><a href="<?php echo base_url();?>assets/UserProfiles/<?php echo $UserDetail[0]['Resume'];?>"><?php echo $UserDetail[0]['Resume'];?></a></label>
                      <input type="hidden" name="personID" value="<?php echo $personID?>">
                      <input type="hidden" name="ProfileID"  id="ProfileID" value="<?php echo $ProfileID?>">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="top-margin clearfix biography-profile-main">
                    <div class="row">
                      <div class=" col-md-100 col-xs-100"> <div class="slider_content_row_2">
                        <label class="col-md-100 capital_label">Biography<span class="text-danger"></span></label>
                        <div class=" col-md-100 col-xs-100">
                         <div class="slider_txtfield"> <textarea class="form-control biography" name="Biography"><?php echo $UserDetail[0]['Biography'];?></textarea></div>
                        </div>
                      </div></div>
                    </div>
                  </div>
                </div>
				</div>
                <?php if(check_privileges('profile-page-user-address')==true){ ?>    
                <div class="row">
                    <?php include 'address_list.php';?>
                  </div>
                <?php } if(check_privileges('profile-page-user-phonenumber')==true){ ?>
                  <div class="row">
                    <?php include 'phone_number.php';?>
                  </div>
                <?php } ?>
                <div class="row">
                  <div class="tab-pane" id="change_pass">
                    <div class="ProfileInnerWrapper">
                      <h3 class="subtitle">Change password</h3>
                      <div id="error_msg" class="error top-margin"></div>
                      <div id="notice_msg" class="succeess top-margin"></div>
                      <div class="row">
                        <div class="col-md-23 top-margin"> <div class="slider_content_row_2">
                          <label class="col-md-100 col-md-offset-10 capital_label">Username:<span class="text-danger"></span></label>
                          <div class=" col-md-100">
                           <div class="slider_txtfield"> <input type="text" value="<?php echo $UserDetail[0]['Username'];?>" class="form-control" maxlength="100" id="" disabled="disabled" name=""></div>
                          </div>
                        </div></div>
                        <div class="col-md-23 top-margin col-md-offset-2"> <div class="slider_content_row_2">
                          <label class="col-md-100 col-md-offset-10 capital_label">Old Password:<span class="text-danger"></span></label>
                          <div class=" col-md-100">
                            <div class="slider_txtfield"><input type="password" value="" class="form-control" maxlength="100" id="old_password" name="old_password"></div>
                          </div>
                        </div></div>
                        <div class="col-md-24 top-margin col-md-offset-2"> <div class="slider_content_row_2">
                          <label class="col-md-100 col-md-offset-10 capital_label">New Password:<span class="text-danger"></span></label>
                          <div class=" col-md-100">
                           <div class="slider_txtfield"> <input type="password" value="" class="form-control" maxlength="100" id="new_password" name="new_password"></div>
                          </div>
                        </div></div>
                        <div class="col-md-24 top-margin col-md-offset-2"> <div class="slider_content_row_2">
                          <label class="col-md-100 col-md-offset-10 capital_label">Confirm Password:<span class="text-danger"></span></label>
                          <div class=" col-md-100">
                           <div class="slider_txtfield"> <input type="password" value="" class="form-control" maxlength="100" id="confirm_password" name="confirm_password"></div>
                          </div>
                        </div></div>
                      </div>
                      <div class="col-md-100 top-margin text-right">
                        <button class="btn greenbtn" type="submit"  id="change_password">Change Password</button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-100 text-right bottom_btn">
                  <button class="btn custom_btn greenbtn" type="submit">Update Info</button>
                </div>
                <div class="clear"></div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php /*<div class="tab-pane <?php echo $phonenumberTabClass;?>
    " id="profile_step2">
    <div class="ProfileInnerWrapper">
      <?php include 'business_card_area.php';?>
      <div class="ProfileRightSkillSection">
        <?php include 'phone_number.php';?>
      </div>
    </div>
  </div>
  <div class="tab-pane <?php echo $addressTabClass;?>" id="profile_step3">
    <div class="ProfileInnerWrapper">
      <?php include 'business_card_area.php';?>
      <div class="ProfileRightSkillSection">
        <?php include 'address_list.php';?>
      </div>
    </div>
  </div>
  */
  //echo $UserDetail[0]['FirstName'];die;
  ?>
  <div class="tab-pane" id="profile_step4">
    <div class="ProfileInnerWrapper">
      <?php include 'business_card_area.php';?>
      <div class="ProfileRightSkillSection">
        <form name="profile_categories_form_user" id="profile_categories_form_user" action="post" class="">
          <h3 class="subtitle">Name on business card</h3>
          <div class="row">
            <div class="col-md-49 top-margin small_overflow_hidden">
              <label class="col-md-100 text-left">
                <input type="radio" name="IsName" <?php if($UserDetail[0]['IsName'] == '1') { echo 'checked';} ?> onclick="checkDisplayName('1')" value="1" />
                first name, last name</label>
            </div>
            <div class="col-md-49 top-margin col-md-offset-2 small_overflow_hidden">
              <label class="col-md-100 text-left">
                <input type="radio" name="IsName" <?php if($UserDetail[0]['IsName'] == '2') { echo 'checked';} ?>  onclick="checkDisplayName('2')" value="2"/>
                Business Name</label>
            </div>
            <div class="col-md-49 top-margin" id="display_busines_first_name">
            <div class="slider_content_row_2">
            
              <label class="col-md-30 vertical_allign">First Name:</label>
              <div class="col-md-70">
                <div class="slider_txtfield"><input type="text" class="form-control" value="<?php echo htmlspecialchars($UserDetail[0]['FirstName'],ENT_QUOTES);?>"  name="business_card_first_name" id="business_card_first_name" onkeyup="autoUpdateDetails('business_card_first_name','first_name_edit')"/></div>
              </div>
            </div></div>
            <div class="col-md-49 top-margin col-md-offset-2" id="display_business_name"><div class="slider_content_row_2">
              <label class="col-md-30 vertical_allign">Business Name:</label>
              <div class="col-md-70">
                <div class="slider_txtfield"><input type="text" class="form-control"  value="<?php echo htmlspecialchars($UserDetail[0]['BusinessName'],ENT_QUOTES);?>" id="business_card_business_name" name="business_card_business_name" onkeyup="autoUpdateDetails('business_card_business_name','first_name_edit')"/></div>
              </div>
            </div></div>
            <div class="col-md-49 top-margin"  id="display_busines_last_name"><div class="slider_content_row_2">
              <label class="col-md-30 vertical_allign">Last Name:</label>
              <div class="col-md-70">
               <div class="slider_txtfield"> <input type="text" class="form-control" value="<?php echo htmlspecialchars($UserDetail[0]['LastName'],ENT_QUOTES);?>" id="business_card_last_name" name="business_card_last_name" onkeyup="autoUpdateDetails('business_card_last_name','last_name_edit')"/></div>
              </div>
            </div></div>
          </div>
          <div class="row">
              <h3 class="subtitle margin-top-10">Custom Line</h3>
              <div class="col-md-35 top-margin col-md-offset-2">
              <div class="col-md-100 text-left">
              <div class="col-md-90">
              <div class="slider_content_row_2">
                <div class="slider_txtfield"> <input placeholder="Custom Line" type="text" name="business_card_custom_line" class="form-control" id="business_card_custom_line" onkeyup="autoUpdateDetails('business_card_custom_line','business-card-custom-line')" value="<?php echo htmlspecialchars($profileCustomLine,ENT_QUOTES) ;?>"/></div></div>
              </div>
            </div>
          </div>
          <div class="row">
            
          </div>
          <h3 class="subtitle margin-top-10">Skill Set</h3>
          <div class="row custom_skill_set_row">
            <div class="col-md-35 top-margin col-md-offset-14 col-xs-100  col-xs-offset-0">
              <label class="col-md-100 col-xs-100 text-left">
              <div class="col-md-10 col-xs-10 col-sm-10">
                <input type="radio" name="Software_Exp" value="1" onclick="customSoftwareExperience('1')" <?php if($UserDetail[0]['Software_Exp'] == 'Xactimate Experience') { echo "checked";}?>/>
              </div>
              Xactimate experience
              </label>
            </div>
            <div class="col-md-35 top-margin col-md-offset-2 ">
              <div class="col-md-100 text-left">
              <div class="col-md-10 col-sm-10 col-xs-10">
                <input type="radio" name="Software_Exp" value="2" onclick="customSoftwareExperience('2')" <?php if($UserDetail[0]['Software_Exp'] != 'Xactimate Experience') { echo "checked";}?>/>
              </div>
              <div class="col-md-90 col-sm-90 col-xs-90">
                <div class="slider_content_row_2">
                <div class="slider_txtfield"> <input placeholder="Custom skill name" type="text" name="custom_Software_Exp_line" class="form-control" id="custom_Software_Exp_line" onkeyup="autoUpdateDetails('custom_Software_Exp_line','software_experience_label')" value="<?php if($UserDetail[0]['Software_Exp'] != 'Xactimate Experience') { echo $UserDetail[0]['Software_Exp'];}?>"/></div></div>
              </div>
            </div>
          </div>
          <div class="row skillSetRowMob">
            <div class="col-md-100 col-xs-100">
              <?php include 'skill_set.php';?>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  
  
  </div>
  </div>
  
  <div class="tab-pane <?php echo $location_settingsTabClass;?>" id="profile_step5">
    <div class="tab-pane tabContainerLocation" id="profile_step2">
      <div class="ProfileI	nnerWrapper"> 
        <!--<div class="col-lg-21 col-md-30 col-sm-40 col-xs-100 PofileInnerLeftSection">
          <?php //include 'user_profile_area.php';?>
        </div>-->
        <div class="row ProfileRightSection ProfileRightSection2">
          <div class="col-md-100 col-xs-100">
            <div id="company_location_display"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <div class="tab-pane <?php echo $location_managementTabClass;?>" id="profile_step6">
    <div class="ProfileInnerWrapper">
      <div class="col-lg-21 col-md-30 col-sm-40 col-xs-100 PofileInnerLeftSection">
        <?php include 'user_profile_area.php';?>
      </div>
      <div  id='location_managment' class="col-md-77 col-md-offset-2">
        <?php include 'company_management.php';?>
      </div>
    </div>
  </div>
  
<!------Show User Privileges Section -->



<script type="text/javascript">

function select_default_company(companyid){
 	if (confirm("Are you sure you want to make this company default?")) {
		$(".rating-star").removeClass('rating-star-selected');
		$("#location_star_"+companyid).addClass('rating-star-selected');
		 $.ajax({    
				type: "POST",
				url:  "<?php echo site_url('Profile/company_set_default');?>",
				data: {locationid:companyid},
				success: function(data){ 
				}
			}); 
   	}
	return false;
}

function select_default_preset_comp(companypresetid){
 	if (confirm("Are you sure you want to make this preset default?")) {
		$(".rating-star").removeClass('rating-star-selected');
		$("#preset_star_"+companypresetid).addClass('rating-star-selected');
		 $.ajax({    
				type: "POST",
				url:  "<?php echo site_url('Profile/company_preset_set_default');?>",
				data: {compresetid:companypresetid},
				success: function(data){ 
				}
			}); 
   	}
	return false;
}



$(document).ready(function (){

	$('#ChangeCompany').click( function() { 
			var ChangeUserCompany = $("#ChangeUserCompany").val();
			var Company_user_id = $("#Company_user_id").val();
			var companyName =  $("#ChangeUserCompany option:selected").text();
			if(ChangeUserCompany == 0){
				$('#ChangeUserCompany').css('border-color','red');
				return false;
			}else{
				$('#ChangeUserCompany').css('border-color','');
			}			
      		 $.ajax({
          				type: "POST",
          				url:  "<?php echo site_url('Privileges/changecompany');?>",
          				data: {UserCompany : ChangeUserCompany,user_id : Company_user_id},
         				dataType: "json",					
          				success: function(data){ 
							if(data == true){




								var resp = companyName+"&lt;br&gt;&lt;span&gt;&lt;a href='#' id='row_modal_2' class='open-AddDialog' data-id='ChangeCompany' data-toggle='modal' data-target='#myModal_2' onclick='changeCompany("+Company_user_id+","+ChangeUserCompany+")'&gt;Change Company&lt;/a&gt;&lt;span&gt;"; 
							$("#company"+Company_user_id).html(resp);
							}
          				}
          		});




			$('#myModal_2').modal('hide');
      		e.preventDefault();
		});
});		




</script>		<div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="myModal_3" class="modal fade">

















	

















	<div class="modal-dialog">








		<div class="modal-content">








			<div class="modal-header">








				<button type="button" class="close close_custom" data-dismiss="modal" aria-hidden="true">×</button>








				<h4 class="modal-title" id="myModalLabel">Change - User Role</h4>








			</div>








			<div class="modal-body">








				 <form data-toggle="validator" role="form">








				  <div class="row">








						








						<div id="Modal_UserRole" class="form-group">








							<label>User Role<span class="color-red">*</span></label>








							<select id="ChangeUserRole" name="ChangeUserRole" class="form-control">








								<option value="0">Select User Role</option>








								







								<option value="3">Free Account</option>








									







								<option value="4">Professional User</option>








									







								<option value="5">Single User</option>








									







								<option value="6">Informational User</option>








									</select>








							<div class="help-block with-errors"></div>








						</div>








						</div>








						<input type="hidden" value="" name="type_user_id" id="type_user_id">








						<input type="hidden" value="user" name="privileges_type" id="privileges_type">








				</form>








			</div>








			<div class="modal-footer">








				<input type="button" style="margin-bottom: 0px;" data-dismiss="modal" value="Cancel" class="btn btn-success mrg_btn_top">








				<input type="button" id="ChangeUserRoleBtn" value="Save" class="btn btn-success mrg_btn_top">








			</div>








		  </div>








	</div>








</div>








<script type="text/javascript">








$(document).ready(function ()








{








	$('#ChangeUserRoleBtn').click( function() { 








			var ChangeUserRole = $("#ChangeUserRole").val();








			var type_user_id = $("#type_user_id").val();








			var TypeName =  $("#ChangeUserRole option:selected").text();








			if(ChangeUserRole == 0){








				$('#ChangeUserRole').css('border-color','red');








				return false;








			}else{








				$('#ChangeUserRole').css('border-color','');








			}








			








      		 $.ajax({








          				type: "POST",








          				url:  "https://jobcapper.com/beta/privileges/changetype",








          				data: {UserRole: ChangeUserRole,user_id : type_user_id},








          				dataType: "json",					








          				success: function(data){ 








						








						if(data == true){








							var resp = TypeName+"&lt;br&gt;&lt;span&gt;&lt;a href='#' id='row_modal_3' class='open-AddDialog' data-id='changetype' data-toggle='modal' data-target='#myModal_3' onclick='changetype("+type_user_id+","+ChangeUserRole+")'&gt;Change Type&lt;/a&gt;&lt;span&gt;"; 








							$("#usertype"+type_user_id).html(resp);						








          				}








          				}








          		});








			$('#myModal_3').modal('hide');








      		e.preventDefault();








		});








});		








</script>		
		
			
				</div>
	  
	  
    
  </div>
  

<!--------->

  
  
  
</div>
</div>

<script>

function change_company_settings(company_id){
	
	jQuery(document).ajaxStart(function () {	  //show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {	  //hide ajax indicator
				ajaxindicatorstop();
			});
			$.ajax({   	type: "POST",
				url:  "<?php echo site_url('Profile/change_company_settings');?>",
				data: {company_id:company_id},
				success: function(data){ 
				if(company_id!="") {
					$("#company_location_display").html(data);
					var locationName=$("select#company_location option[value='"+company_id+"']").text();
					$('.toggleCompanyLocation').text(locationName);
				}else {
					$("#company_location_display").html("No record found.");
				}
				}
			});
}



	$(document).ready(function(){
	
		$('.common-speciality-li').click(function(){
			if($(this).prop('checked')==true){
				$(this).parent().addClass('selected');
				$(this).parents('ul.sub_categories').next('.sub_cat_sub').show();
			}else{
				$(this).parent().removeClass('selected');
				$(this).parents('ul.sub_categories').next('.sub_cat_sub').hide();
			}
		});
		
		//change password
			$('#change_password').click(function(e){
		e.preventDefault();
		$.ajax({
		type: "POST",
		url:  "<?php echo site_url('Profile/reset_password/');?>",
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
}); 
	});
</script>
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>

<script type="text/javascript">
$(document).ready(function ($) {
//$('[data-toggle="tooltip"]').tooltip(); 
$('.star_rating1').tooltip({ placement: "bottom",container:false}); 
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
	$.replaceSpecial=function(input){
		//var input1=input.replace(/\"/g, '');
		return input1.replace(/\\/g, '');
	};
	
	/*var first_name=$('#first_name').val();
	var jobCapperProfileTitle=$('#jobCapperProfileTitle').text();
	$('#jobCapperProfileTitle').text($.replaceSpecial(jobCapperProfileTitle));
	var jobCapperProfileTitleCard=$('#jobCapperProfileTitleCard').text();
	$('#jobCapperProfileTitleCard').text($.replaceSpecial(jobCapperProfileTitleCard));
	var jobCapperProfileTitleCardView=$('#jobCapperProfileTitleCardView').text();
	$('#jobCapperProfileTitleCardView').text($.replaceSpecial(jobCapperProfileTitleCardView));
	$('#first_name').val($.replaceSpecial(first_name));*/
});
 function checkDisplayName(val){
 
	if(val == 1){
		var business_card_first_name=$("#business_card_first_name").val();
		//var business_card_first_name=business_card_first_name.replace(/\"/g, '');
		$(".first_name_edit").text(business_card_first_name);
		//$("#business_card_first_name").val(business_card_first_name.replace(/\\/g, ''));
		var business_card_last_name=$("#business_card_last_name").val();
		//var business_card_last_name=business_card_last_name.replace(/\"/g, '');
		$(".last_name_edit").text(business_card_last_name);
		//$("#business_card_last_name").val(business_card_last_name);
		$("#display_business_name").hide();
		$("#display_busines_first_name").show();
		$("#display_busines_last_name").show();
	}else {
		var business_card_business_name=$("#business_card_business_name").val();
		//var business_card_business_name=business_card_business_name.replace(/\"/g, '');
		$(".first_name_edit").text(business_card_business_name);
		//$("#business_card_business_name").val(business_card_business_name.replace(/\\/g, ''));
		$(".last_name_edit").text('');
		$("#display_business_name").show();
		$("#display_busines_first_name").hide();
		$("#display_busines_last_name").hide();
	}
 }
 
 function customSoftwareExperience(val){
 
	if(val == 1){
	//alert(val);
		$(".software_experience_label").html('Xactimate Experience');
	}else {
		$(".software_experience_label").html($("#custom_Software_Exp_line").val());
	}
 }
 
 checkDisplayName(<?php echo $UserDetail[0]['IsName'];?>);
 
 
 $(function(){
	 $('#user_privileges').click(function(){	
		 $('div.tab-pane .active').removeClass("active");
		 $('div#permission_step').addClass('active');
		   
	 });
	  
	 
 });
</script>
