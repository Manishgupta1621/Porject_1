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
    history.pushState(null, null, 'skills_set');
   window.addEventListener('popstate', function(event) {
    history.pushState(null, null, 'skills_set');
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
  /*$(".first_name_edit").editable("<?php print site_url('signup/update_card_info');?>", { 
	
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
        <li class="done"><a href="#"> <span class="number">3</span>
          <div class="step_name"><span>Step three</span>complete profile</div>
          </a></li>
        <li class="active"><a href="#"><span class="number">4</span>
          <div class="step_name"><span>Step four</span>Skill Set</div>
          </a></li>
        <li><a href="#"><span class="number">5</span>
          <div class="step_name"><span>Step five</span>Plans & Payment</div>
          </a></li>
        <li><a href="#"><span class="number">6</span>
          <div class="step_name"><span>Step six</span>Confirmation</div>
          </a></li>
      </ul>
      <div class="col-md-94 col-md-offset-3 padding-top">
        <div class="padding-left-right">
          <h3 class="thin text-center main_title"> Set up a business card for your account </h3>
          
          <?php /*<p class="regular"><i>*Initially, the only thing on the card would be an anon image and the user’s name.  The other information appears on the 
            card as user completes their profile.</i></p>*/?>
        </div>
      </div>
      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message_success').'</p>'; ?></div>
      <form action="<?php //echo site_url('signup/plans');?>" method="post" enctype="multipart/form-data" class="full_width" onsubmit="return checkSkill();">
        <div class="col-md-100">
          <div class="businessCard">
            <?php if($ProfileImage['Filepath']!=""){ ?>
            <img src="<?php echo $ProfileImage['Filepath'];?>"/>
            <?php }else { ?>
            <img src="<?php echo SITE_THEME;?>default/assets/images/user_img.jpg"/>
            <?php } ?>
            <div class="inner-details-person">
              <div class="company-name-holder">
                <label id="Xactimate_lable">
                  <?php if($xcactivate==true){ echo 'Xcactivate';};?>
                  &nbsp;</label>
                <span>S M</span> </div>
              <label class="phone_number_edit" id="user_business_card_phone" style="display: inline;cursor:pointer;font-weight:normal;" onclick="getUserPhoneNumbers('<?php echo $profileInfo['PersonID'];?>','<?php echo $profileInfo['ProfileID'];?>')">
                <?php 
									   if(strlen(trim($cardRecord['Number'])) == 8) {
											echo "".$cardRecord['AreaCode']."-".$cardRecord['Number'];
									   }else {
										   if($cardRecord['Number']!=""){
												echo "".substr($cardRecord['Number'],0,3)."-".substr($cardRecord['Number'],3,10);
										   }else {
											echo "Add Phone Number";
										   }
									   }
									?>
              </label>
              <label><b class="first_name_edit" id="<?php echo $profileInfo['ProfileID'];?>" style="display: inline">
                <?php
										if($this->input->post('first_name')) { echo $this->input->post('first_name');}else {
										echo $this->session->userdata('UserFirstName'); }?>
                </b> <b class="last_name_edit" id="<?php echo $profileInfo['ProfileID'];?>" style="display: inline">
                <?php 
 	if($this->input->post('last_name')) { echo $this->input->post('last_name');}else {
	
 echo $this->session->userdata('UserLastName'); }?>
                </b></label>
              <label class="address_edit" id="user_business_card_address" style="display: inline;cursor:pointer;" onclick="getUserAddress('<?php echo $profileInfo['PersonID'];?>','<?php echo $cardRecord['ProfileID'];?>')">
              <?php if($cardAddress!=""){ 
										echo $cardAddress;
}else { echo 'ADD ADDRESS';}?>
              </label> </div>
            <div class="clear"></div>
            <div class="col-md-100 top-margin">
              <p class="business-card-profile-categories-custom"  style="display: inline;cursor:pointer;" <?php /*onclick="getProfileCategories('<?php echo $cardRecord['ProfileID'];?>')"*/?>>
                <?php
										if(isset($profile_category_name) && is_array($profile_category_name) && count($profile_category_name)>0){
										foreach($profile_category_name as $key=>$value){											
											if($key<=4){
												if($key==4){
													echo $value;
												}else {
													echo $value.",";
												}
											}
										} } else { echo "";}?>
              </p>
              <p id="<?php echo $profileInfo['ProfileID'];?>" class="custom_line_edit">
                <?php if(isset($profilePostCustomLine[0])){ echo $profilePostCustomLine[0];}?>
              </p>
            </div>
            <?php ?>
            <!-- <div class="permission-businees-card-action">
            <ul>
              <li><a href="#">keep card</a></li>
              <li><a href="#">send handshake</a></li>
              <li><a href="#">give key</a></li>
              <li><a href="#">more</a></li>
            </ul>
          </div>--> 
          </div>
        </div>
        <input type="hidden" value="<?php 
 	if($this->input->post('last_name')) { echo $this->input->post('last_name');}else {	
 echo $this->session->userdata('UserLastName'); }?>"  id="last_name" name="last_name" >
        <input type="hidden" value="<?php 
 	if($this->input->post('first_name')) { echo $this->input->post('first_name');}else {	
 echo $this->session->userdata('UserFirstName'); }?>"  id="first_name" name="first_name" >

        <div class='panel-container'>
          <div id="choose_password" class="common_lower_profile">
            <div class="col-md-90 col-md-offset-5 double_column_form">
              <h3 class="thin text-center main_title">Set Skills</h3>
              <div class="col-md-50 col-md-offset-25 custom_line_for">
				
			  
                <div class="clearfix">
                  <label class="col-md-100 text-left">Custom Line : <span class="text-danger">*</span></label>
                  <div class=" col-md-100">
                    <input type="text" value="<?php if(isset($profilePostCustomLine[0])){ echo $profilePostCustomLine[0];}?>" class="form-control" maxlength="100" id="CustomLine" name="CustomLine" onkeyup="autoUpdateDetails('CustomLine','custom_line_edit')">
                    <?php echo form_error('CustomLine','<p class="error">','</p>');?></div>
                </div>
				
              </div>
              <!--------------------skil set html--------------------------------------->
            
			   <div class="row">
				<div class="col-md-100"> <?php include 'skill-set-category.php';?> </div>
				</div>
			  
			 
              <div class="col-md-100 double_column_form">
                <div class="top-margin clearfix full_width">
                  <div class="col-md-100 text-center">
                    <button class="btn arrow_btn set-detail-password" type="submit" >Next</button>
                  </div>
                </div>
              </div>
			  
			  
              <!--------------------skil set html---------------------------------------> 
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
function checkSkill(){
	$('#CustomLine').css('border-color','');
	if($("#CustomLine").val()==''){
		//$('#CustomLine').css('border-color','red');
		//return false;
	}
	if($('#verticaltabs input:checked').length == '0') {
		alert("Please select atleast one profile category");
		return false;
		
	}
	return true;
	}
</script>
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
