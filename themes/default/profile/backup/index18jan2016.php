<?php include('profilejs.php'); 
//pr($UserDetail);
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

default_change_company_settings(<?php echo $this->session->userdata('CompanyID');?>);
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

if($this->input->get('phonetab')=='yes'){
	$phonenumberTabClass = 'active';
}elseif($this->input->get('addresstab')=='yes'){
	$addressTabClass = 'active';
}elseif($this->input->get('pagename')=='locationmanagement'){
	$location_managementTabClass = 'active';
}else{
	$profileTabClass = 'active';
} ?>

<div class="padding_start">
  <div class="container text-center">
  <div class="upgrade-my-account-subscription"><a href="<?php echo site_url('pricing');?>" class="btn">UPGRADE</a></div>
 
    <div id='tabs'>
      <ul class="nav nav-tabs ProfileNavTabs">
        <li class="<?php echo $profileTabClass;?>"><a href="#profile_step1" data-toggle="tab">Profile</a></li>
        <li class="<?php echo $phonenumberTabClass;?>"><a href="#profile_step2" data-toggle="tab">phone numbers</a></li>
        <li class="<?php echo $addressTabClass;?>"><a href="#profile_step3" data-toggle="tab">address</a></li>
        <li class=""><a href="#profile_step4" data-toggle="tab">business card</a></li>
        <?php if(check_privileges('company-settings-page')==true) { ?>
        <li class=""><a href="#profile_step5" data-toggle="tab">Location Settings</a></li>
        <?php } ?>
		<?php if(check_privileges('company-settings-page')==true) { ?>
        <li class="<?php echo $location_managementTabClass;?>"><a href="#profile_step6" data-toggle="tab">Location Management</a></li>
        <?php } ?>
      </ul>
	  
    </div>
  </div>
  <div class="tab-content">
    <div class="tab-pane <?php echo $profileTabClass;?>" id="profile_step1">
      <div class="ProfileInnerWrapper">
        <div class="col-lg-21 col-md-30 col-sm-40 col-xs-100 PofileInnerLeftSection">
          <?php include 'user_profile_area.php';?>
        </div>
        <div class="col-md-77 col-md-offset-2 ProfileRightSection">
          <div class="JobCrapperContactDetail">
            <h3 class="subtitle">Account Settings</h3>
            <div class="greybg ">
              <form name="account_settings" id="account_settings" method="post" action="<?php echo site_url('profile');?>" enctype="multipart/form-data">
                <?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?>
                <?php
echo validation_errors('<p class="error">');
echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';
?>
                <div class="row">
                  <div class="col-md-23">
                    <div class="clearfix top-margin">
                      <div class="row">
                        <label class="col-md-100 col-md-offset-10 capital_label">First Name:<span class="text-danger"></span></label>
                        <div class=" col-md-100">
                          <input type="text" value="<?php echo $UserDetail[0]['FirstName'];?>" class="form-control" maxlength="100" id="first_name" name="first_name" onkeyup="autoUpdateDetails('first_name','first_name_edit')">
                          <?php echo form_error('first_name','<p class="error">','</p>');?></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-23 col-md-offset-2">
                    <div class="clearfix top-margin">
                      <div class="row">
                        <label class="col-md-100 col-md-offset-10 capital_label">Email:<span class="text-danger"></span></label>
                        <div class=" col-md-100">
                          <input type="text" value="<?php echo $UserDetail[0]['UserEmail'];?>" class="form-control" maxlength="100" id="user_email" name="user_email">
                          <?php echo form_error('user_email','<p class="error">','</p>');?></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-24 col-md-offset-2">
                    <div class="clearfix top-margin">
                      <div class="row">
                        <label class="col-md-100 col-md-offset-10 capital_label">Website url <i>(www.sample.com)</i>:<span class="text-danger"></span></label>
                        <div class=" col-md-100">
                          <input type="text" value="<?php echo $UserDetail[0]['Website'];?>" class="form-control" maxlength="100" id="website" name="website">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-24 col-md-offset-2">
                    <div class="top-margin clearfix">
                      <div class="row">
                        <label class="col-md-100 col-md-offset-10 capital_label">Gender:</label>
                        <div class="col-md-100">
                          <div class="col-md-50">
                            <input type="radio" name="gender" value="male" <?php if(isset($UserDetail[0]['Gender']) && $UserDetail[0]['Gender']=='male') {echo 'checked';} ?>>
                            Male </div>
                          <div class="col-md-50">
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
                      <div class="row">
                        <label class="col-md-100 col-md-offset-10 capital_label">Last Name:<span class="text-danger"></span></label>
                        <div class=" col-md-100">
                          <input type="text" value="<?php echo $UserDetail[0]['LastName'];?>" class="form-control" maxlength="100" id="last_name" name="last_name" onkeyup="autoUpdateDetails('last_name','last_name_edit')">
                          <?php echo form_error('last_name','<p class="error">','</p>');?></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-23 col-md-offset-2">
                    <div class="clearfix top-margin">
                      <div class="row">
                        <label class="col-md-100 col-md-offset-10 capital_label">confirm email:<span class="text-danger"></span></label>
                        <div class=" col-md-100">
                          <input type="text" value="<?php echo $UserDetail[0]['confirm_email'];?>" class="form-control" maxlength="100" id="confirm_email" name="confirm_email">
						   <?php echo form_error('confirm_email','<p class="error">','</p>');?>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-24 col-md-offset-2">
                    <div class="clearfix top-margin">
                      <div class="row">
                        <label class="col-md-100 col-md-offset-10 capital_label">business name:<span class="text-danger"></span></label>
                        <div class=" col-md-100">
                          <input type="text" value="<?php echo $UserDetail[0]['BusinessName'];?>" class="form-control" maxlength="100" id="BusinessName" name="BusinessName">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-24 col-md-offset-2">
                    <div class="top-margin clearfix">
                      <div class="row">
                        <label class="col-md-100 capital_label">Upload Resume</label>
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
                  <div class="top-margin clearfix">
                    <div class="row">
                      <div class=" col-md-100">
                        <label class="col-md-100 capital_label">Biography</label>
                        <div class=" col-md-100">
                          <textarea class="form-control biography" name="Biography"><?php echo $UserDetail[0]['Biography'];?></textarea>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="tab-pane" id="change_pass">
                    <div class="ProfileInnerWrapper">
                      <h3 class="subtitle">Change password</h3>
                      <div id="error_msg" class="error top-margin"></div>
                      <div id="notice_msg" class="succeess top-margin"></div>
                      <div class="row">
                        <div class="col-md-23 top-margin">
                          <label class="col-md-100 col-md-offset-10 capital_label">username:<span class="text-danger"></span></label>
                          <div class=" col-md-100">
                            <input type="text" value="<?php echo $UserDetail[0]['Username'];?>" class="form-control" maxlength="100" id="" disabled="disabled" name="">
                          </div>
                        </div>
                        <div class="col-md-23 top-margin col-md-offset-2">
                          <label class="col-md-100 col-md-offset-10 capital_label">old password:<span class="text-danger"></span></label>
                          <div class=" col-md-100">
                            <input type="password" value="" class="form-control" maxlength="100" id="old_password" name="old_password">
                          </div>
                        </div>
                        <div class="col-md-24 top-margin col-md-offset-2">
                          <label class="col-md-100 col-md-offset-10 capital_label">new password:<span class="text-danger"></span></label>
                          <div class=" col-md-100">
                            <input type="password" value="" class="form-control" maxlength="100" id="new_password" name="new_password">
                          </div>
                        </div>
                        <div class="col-md-24 top-margin col-md-offset-2">
                          <label class="col-md-100 col-md-offset-10 capital_label">confirm password:<span class="text-danger"></span></label>
                          <div class=" col-md-100">
                            <input type="password" value="" class="form-control" maxlength="100" id="confirm_password" name="confirm_password">
                          </div>
                        </div>
                      </div>
                      <div class="col-md-100 top-margin text-right">
                        <button class="btn custom_btn" type="submit"  id="change_password">Change Password</button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-100 text-right bottom_btn">
                  <button class="btn custom_btn" type="submit">Update Info</button>
                </div>
                <div class="clear"></div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="tab-pane <?php echo $phonenumberTabClass;?>" id="profile_step2">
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
    <div class="tab-pane" id="profile_step4">
      <div class="ProfileInnerWrapper">
        <?php include 'business_card_area.php';?>
        <div class="ProfileRightSkillSection">
            <form name="profile_categories_form_user" id="profile_categories_form_user" action="post" class="">
            <h3 class="subtitle">Name on business card</h3>
            <div class="row">
              <div class="col-md-49 top-margin">
                <label class="col-md-100 text-left">
                  <input type="radio" name="IsName" <?php if($UserDetail[0]['IsName'] == '1') { echo 'checked';} ?> onclick="checkDisplayName('1')" value="1" />
                  first name, last name</label>
              </div>
              <div class="col-md-49 top-margin col-md-offset-2">
                <label class="col-md-100 text-left">
                  <input type="radio" name="IsName" <?php if($UserDetail[0]['IsName'] == '2') { echo 'checked';} ?>  onclick="checkDisplayName('2')" value="2"/>
                  business name</label>
              </div>
              <div class="col-md-49 top-margin" id="display_busines_first_name">
                <label class="col-md-30 text-right vertical_allign">first name:</label>
                <div class="col-md-70">
				
                  <input type="text" class="form-control" value="<?php echo $UserDetail[0]['FirstName'];?>"  name="business_card_first_name" id="business_card_first_name" onkeyup="autoUpdateDetails('business_card_first_name','first_name_edit')"/>
                </div>
              </div>
              <div class="col-md-49 top-margin col-md-offset-2" id="display_business_name">
                <label class="col-md-30 text-right vertical_allign">business name:</label>
                <div class="col-md-70">
                  <input type="text" class="form-control"  value="<?php echo $UserDetail[0]['BusinessName'];?>" id="business_card_business_name" name="business_card_business_name" onkeyup="autoUpdateDetails('business_card_business_name','first_name_edit')"/>
                </div>
              </div>
              <div class="col-md-49 top-margin"  id="display_busines_last_name">
                <label class="col-md-30 text-right vertical_allign">last name:</label>
                <div class="col-md-70">
                  <input type="text" class="form-control" value="<?php echo $UserDetail[0]['LastName'];?>" id="business_card_last_name" name="business_card_last_name" onkeyup="autoUpdateDetails('business_card_last_name','last_name_edit')"/>
                </div>
              </div>
			 
            </div>
			<h3 class="subtitle margin-top-10">Custom Line</h3>
            <div class="row">
              
              <div class="col-md-35 top-margin col-md-offset-2">
                <duv class="col-md-100 text-left">
               
                <div class="col-md-90">
                  <input placeholder="Custom Line" type="text" name="business_card_custom_line" class="form-control" id="business_card_custom_line" onkeyup="autoUpdateDetails('business_card_custom_line','business-card-custom-line')" value="<?php echo $profileCustomLine ;?>"/>
                </div>
              </div>
            </div>
          <h3 class="subtitle margin-top-10">Skill Set</h3>
            <div class="row">
              <div class="col-md-35 top-margin col-md-offset-14">
                <label class="col-md-100 text-left">
                <div class="col-md-10">
                  <input type="radio" name="Software_Exp" value="1" onclick="customSoftwareExperience('1')" <?php if($UserDetail[0]['Software_Exp'] == 'Xactimate Experience') { echo "checked";}?>/>
                </div>
					Xactimate experience
                </label>
              </div>
              <div class="col-md-35 top-margin col-md-offset-2">
                <duv class="col-md-100 text-left">
                <div class="col-md-10">
                  <input type="radio" name="Software_Exp" value="2" onclick="customSoftwareExperience('2')" <?php if($UserDetail[0]['Software_Exp'] != 'Xactimate Experience') { echo "checked";}?>/>
                </div>
                <div class="col-md-90">
                 <input placeholder="Custom skill name" type="text" name="custom_Software_Exp_line" class="form-control" id="custom_Software_Exp_line" onkeyup="autoUpdateDetails('custom_Software_Exp_line','software_experience_label')" value="<?php if($UserDetail[0]['Software_Exp'] != 'Xactimate Experience') { echo $UserDetail[0]['Software_Exp'];}?>"/>
                </div>
              </div>
            </div> 
        
             
            <div class="row">
              <div class="col-md-100"> <?php include 'skill_set.php';?> </div>
            </div>
			</form>
         
        </div>
      </div>
    </div>
    <div class="tab-pane" id="profile_step5">
      <div class="tab-pane" id="profile_step2">
        <div class="ProfileInnerWrapper">
          <div class="col-lg-21 col-md-30 col-sm-40 col-xs-100 PofileInnerLeftSection">
            <?php include 'user_profile_area.php';?>
          </div>
          <div class="col-md-77 col-md-offset-2 ProfileRightSection">
			<div class="outerHolderCompany">
			<label class="control-label col-md-100">Select Location</label>
            <select class="form-control col-md-100 contryWidth" id="company_location" name="company_location" onchange="change_company_settings(this.value)">
              <option value="">Select  Location</option>
              <?php if(isset($companyLocation) && is_array($companyLocation) && count($companyLocation)) { 
					foreach($companyLocation as $record) {
					$selectedCompanyLocation = '';
					if($this->session->userdata('CompanyID')==$record['ID']){
						$selectedCompanyLocation = 'selected="selected"';
					}
					
					?>
              <option value="<?php echo $record['ID'];?>" <?php echo $selectedCompanyLocation;?>><?php echo $record['Name'];?></option>
              <?php } }?>
            </select>
			</div>
            <div id="company_location_display"></div>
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
				url:  "<?php echo site_url('profile/change_company_settings');?>",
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

function default_change_company_settings(company_id){
	
			$.ajax({   	type: "POST",
				url:  "<?php echo site_url('profile/change_company_settings');?>",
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
}); 
	});
</script>
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<script type="text/javascript">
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
 function checkDisplayName(val){
	if(val == 1){
		$(".first_name_edit").html($("#business_card_first_name").val());
		$(".last_name_edit").html($("#business_card_last_name").val());
		$("#display_business_name").hide();
		$("#display_busines_first_name").show();
		$("#display_busines_last_name").show();
	}else {
		$(".first_name_edit").html($("#business_card_business_name").val());
		$(".last_name_edit").html('');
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
</script>