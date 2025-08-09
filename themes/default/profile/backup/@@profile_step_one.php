<?php include('profilejs.php'); 
$profileCustomLine = json_decode($UserDetail[0]['CustomLine']);
?>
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
<link href="<?php echo SITE_THEME;?>default/assets/lightbox/dist/ekko-lightbox.min.css" rel="stylesheet">
<div class="ProfileInnerWrapper">
  <div id="add_venderpage">
    <div class="table-responsive ProfileInnerWrapperRow">
      <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
      <hr>
      <?php
echo validation_errors('<p class="error">');
echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';
?>
      <div class="row">
        <div class="col-md-21 PofileInnerLeftSection">
          <div class="clearfix">
            <h3 class="title"><?php echo ucfirst($UserDetail[0]['Username']);?> User Profile</h3>
            <!--<div class="col-md-40"></div>-->
          </div>
          <div class="margin-top-9 clearfix">
            <div class="col-md-100">
              <?php
$profileImage = '';
$defaultProfileImage = true;
 foreach($UserProfilePics as $pics){
if($pics['ID'] == $UserDetail[0]['ProfileImage'] ) {
$defaultProfileImage = false;
$profileImage = $pics['Filepath'];
?>
              <div id="SetFeatureImage"> 
              	<img src="<?php echo base_url().'assets/UserProfiles/'.$pics['Filepath'];?> " class="imgmax95 zborder">
                <div class="EditFeaturedImage">
                	<a href="#"><img src="<?php echo SITE_THEME;?>default/assets/images/edit-image.png" /></a>
                </div> 
              </div>
              <?php }  } ?>
              <?php 
if($defaultProfileImage == true){ ?>
              <div id="SetFeatureImage"> 
              	<img src="<?php echo SITE_THEME;?>default/assets/images/user_img.jpg" class="imgmax95 zborder">
                <div class="EditFeaturedImage">
                	<a href="#"><img src="<?php echo SITE_THEME;?>default/assets/image/edit-image.png" /></a>
                </div> 
              </div>
              <?php } ?>
              <form name="form1" method="post" action="<?php //echo site_url('profile/update_profile_image');?>"  enctype="multipart/form-data" >
                <!--<input type="hidden" name="post">-->
               <!-- <input type="file" name="user_profile" id="user_profile">-->
               <!-- <button class="btn redbtn smallbtn nomar btn-action" type="submit" onclick="return checkvalid();">Update Profile Image</button>-->
              </form>
              <div class="ProfileJobCrapperId top-margin clearfix margin-top-15">
                <label class="col-md-100 col-md-offset-0">JobCapper ID: <b>#<?php echo $this->session->userdata('user_id');?></b></label>
              </div>
              <div class="ProfileJobCrapperId clearfix">
                <label class="col-md-100 col-md-offset-0">JobCapper Stars/Score/Rating: <b>5</b></label>
              </div>
            </div>
            <div class="col-md-100 SocialNetworkSection">
              <?php foreach($UserProfilePics as $pics){ ?>
              <?php 
if($pics['Filepath']!="" && file_exists(SITE_DOCUMENT_ROOT.'assets/UserProfiles/thumbs/'.$pics['Filepath']) && $pics['ID'] != $UserDetail[0]['ProfileImage']) { ?>
              <a href="<?php echo base_url().'assets/UserProfiles/'.$pics['Filepath'];?>" data-toggle="lightbox" data-gallery="multiimages" data-title="<button class='btn bluebtn btn-action' type='button' onclick='change_feature_img(<?php echo $pics['ID']?>);'>Select Featured Image</button>" > <img src="<?php echo base_url().'assets/UserProfiles/thumbs/'.$pics['Filepath'];?>" class="" height="50" width="50" style="padding-top:5px;"> </a>
              <?php /*?>
<a href="<?php echo base_url().'profile/options/'.$pics['ID'];?>" data-toggle="lightbox" data-gallery="multiimages" data-title="" >
<img src="<?php echo base_url().'assets/UserProfiles/thumbs/'.$pics['Filepath'];?>" class="" height="50" width="50" style="padding-top:5px;">
</a>					
<?php */?>
              <?php }  ?>
              <?php } ?>
              <!--<div class="top-margin clearfix">
                <label class="col-md-100 col-md-offset-0">*Tag one as profile pic<br />
                  *Mouse over view or click big</label>
              </div>-->
              <div class="col-md-100">
                <!--<h4 class="title margin-top-15">Social Pages</h4>-->
                <div class="col-md-50 FBIcons">
                  <a href="<?php echo $UserDetail[0]['Facebook'];?>">/jobcapper</a>
                </div>
                <div class="col-md-50 TwitterIcons">
                  <a href="<?php echo $UserDetail[0]['Twitter'];?>">/jobcapper</a>
                </div>
                <div class="col-md-100 GooglePlusIcon">
                	<a href="<?php echo $UserDetail[0]['Google'];?>">/jobcapper</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-77 col-md-offset-2 ProfileRightSection">
          <div class="userprofile_right greybg">
            <div class="clearfix">
              <div class="col-md-100 ProfileRightSectionHeading">
                <h3 class="title text-center"><?php echo ucfirst($UserDetail[0]['Username']);?>’s Business Card</h3>
              </div>
              <div class="businessCard"> <img src="http://ganga.impingesolutions.com:999/projects/web/Robert_Helper/jobcapper_new/JobCapper/Code/assets/UserProfiles/Jobcapper-Chrysanthemum.jpg">
                  <div class="inner-details-person">
                    <div class="company-name-holder">
                      <label id="Xactimate_lable">
                                              </label>
                      <span>S M</span> </div>
                    <label onclick="getUserPhoneNumbers('59','4')" style="display: inline;cursor:pointer;font-weight:normal;" id="user_business_card_phone" class="phone_number_edit">
                      121-121-1211                    </label>
                    <label><b style="display: inline" id="4" class="first_name_edit">Sam</b> <b style="display: inline" id="4" class="last_name_edit">Wiiiams</b></label>
                    <span onclick="getUserAddress('59','4')" style="display: inline;cursor:pointer;" id="user_business_card_address" class="address_edit">
                    Eastland,TX                    </span>
                    <p onclick="getProfileCategories('4')" style="display: inline;cursor:pointer;" id="business_profile_categories">
                      Manager,General ,Office,Sales,Production                    </p>
                    <p class="custom_line_edit" id="profile_custom_line">Click to edit</p>
                  </div>
                                  </div>
              <!--<div class="userprofile col-md-100">
                <div class="col-md-10"><img border="0" alt="" src="<?php //echo base_url()?>assets/UserProfiles/help.png"></div>
                <div class="col-md-40"> <a href="#" class="t-underline">Save <?php //echo ucfirst($UserDetail[0]['Username']);?> Card</a> <a href="#" class="t-underline">Send <?php //echo ucfirst($UserDetail[0]['Username']);?> Your Card</a> <a href="#" class="t-underline">Jack <?php //echo ucfirst($UserDetail[0]['Username']);?> 123 Card Holders</a> </div>
                <div class="col-md-50">
                  <h4><?php //echo ucfirst($UserDetail[0]['Username']);?> Work Categories</h4>
                  <ul>
                    <li>Sales Person</li>
                    <li>Sales Manager</li>
                    <li>General Managerm</li>
                  </ul>
                </div>
              </div>-->
              <!--<div class="userprofile col-md-100">
                <div class="col-md-10"><img border="0" alt="" src="<?php //echo base_url()?>assets/UserProfiles/help.png"></div>
                <div class="col-md-40">
                  <div class="col-md-100"> <a href="#" class="t-underline">Offer Jack Employment</a> <a href="#" class="t-underline">Hire/Unhire Jack</a></div>
                </div>
                <div class="col-md-50"> <?php //echo ucfirst($UserDetail[0]['Username']);?>’s Status: Available<br />
                  Geographic Areo: Texas<br />
                  Availability: 4/15/2015</div>
                <div class="col-md-100">
                  <div class="col-md-10"><img border="0" alt="" src="<?php //echo base_url()?>assets/UserProfiles/help.png"></div>
                  <a href="#" class="t-underline"><?php //echo ucfirst($UserDetail[0]['Username']);?>’s Internal Notes</a></div>
              </div>-->
            </div>
          </div>
          <!--start jack statuspart-->
          <!--<div class="col-md-100 mabottom45 margin-top-9">
            <div class="col-md-66">
              <div class="col-md-100">
                <div class="col-md-50"> Select <?php //echo ucfirst($UserDetail[0]['Username']);?>’s Status
                  <select class="form-control">
                    <option selected="" value="1"> Available</option>
                    <option value="3"> Unavailable</option>
                    <option value="2"> Committed</option>
                    <option value="4"> Unemployed</option>
                  </select>
                  <div class="clear invis"></div>
                </div>
                <div class="col-md-50"> Select Work Area
                  <select class="form-control">
                    <option selected="" value="0"> West Coast</option>
                    <option value="1"> North East</option>
                    <option value="1"> Texas</option>
                  </select>
                  <div class="clear invis"></div>
                </div>
              </div>
            </div>
            <div class="col-md-33"> Specify City
              <input type="text" value="" class="form-control" placeholder="Phoenix">
            </div>
            <div class="col-md-100">
              <div class="col-md-31"> &nbsp; </div>
              <div class="col-md-31 col-md-offset-2"> Radius in Miles
                <input type="text" value="" class="form-control" placeholder="100 Miles">
              </div>
              <div class="col-md-31 col-md-offset-2"> Disaster Area
                <select class="form-control">
                  <option selected="" value="0">San Fran</option>
                  <option value="1"> Dollas Starm</option>
                </select>
              </div>
              <div class="clear invis"></div>
            </div>
          </div>-->
        </div>
        <!--end jack statuspart--> 
      </div>
      <!--end row--> 
      <!-- Start Profile Category  Area-->
      <div  class="zprofile2">
        <div class="table-responsive">
          <div class="col-md-100 col-md-offset-0 col-sm-offset-2">
            <hr>
            <div class="form_userprofile">
              <div class="col-md-100">
                <h3 class="title">Employement Categories/Specialties</h3>
                <p>*Check all that apply</p>
              </div>
              <!--start first col-->
              <form name="profile_categories_form" id="profile_categories_form" action="post">
                <input type="hidden" name="UserProfileID"  id="UserProfileID" value="<?php echo $ProfileID?>">
                <?php 
$defaultProfileCat=array();
//pr($profileCategories);
$user_profile_categories = $UserDetail[0]['ProfileCategories'];
$user_profile_categories = explode(',',$user_profile_categories);
asort($profileCategories);
foreach($profileCategories as $record)
{
	if(in_array($record['ID'],$user_profile_categories)){
		$record['selected']=$selectedparent = 'checked="checked"';		
	}
	$defaultProfileCat[$record['ID']]=$record;
	}
$menuProfileCat = create_tree($defaultProfileCat);

//pr($d);die;
echo '<div class="multilive"><ul>';
echo tree_builder($menuProfileCat, '<li id="page_{id}"><input type="checkbox" name="profileCategories[{id}]" id="profile_cat_{id}" class="childCheckBoxUser" {sel} ><span>{title}</span>{children}</li>'); 
echo '</ul></div>';
$xactimate = false;
$profile_category_name = array();
foreach ($profileCategories as $cat){
	$selectedparent = '';
		if(in_array($cat['ID'],$user_profile_categories)){
			if($cat['ID']!="1"){
				$profile_category_name[]=$cat['Label'];
			}else {
				$xactimate = true;
			}
		
		$selectedparent = 'checked="checked"';		
	}
	


	?>
                <?php } ?>
                <input type ="button" value="Update Profile Categories" class="btn redbtn btn-action" onclick="update_profile_categories();">
              </form>
              <!--end first col-->
              <div class="clear rowsep"></div>
            </div>
          </div>
        </div>
      </div>
      <!-- End Profile Category   Area--> 
    </div>
    <!-- Start Business card  Area--> 
    <svg class="clouds" xmlns="http://www.w3.org/2000/svg" version="1.1" width="100%" height="100" viewBox="0 0 100 100" preserveAspectRatio="none">
    <path d="M-5 100 Q 0 20 5 100 Z
M0 100 Q 5 0 10 100
M5 100 Q 10 30 15 100
M10 100 Q 15 10 20 100
M15 100 Q 20 30 25 100
M20 100 Q 25 -10 30 100
M25 100 Q 30 10 35 100
M30 100 Q 35 30 40 100
M35 100 Q 40 10 45 100
M40 100 Q 45 50 50 100
M45 100 Q 50 20 55 100
M50 100 Q 55 40 60 100
M55 100 Q 60 60 65 100
M60 100 Q 65 50 70 100
M65 100 Q 70 20 75 100
M70 100 Q 75 45 80 100
M75 100 Q 80 30 85 100
M80 100 Q 85 20 90 100
M85 100 Q 90 50 95 100
M90 100 Q 95 25 100 100
M95 100 Q 100 15 105 100 Z"> </path>
    </svg>
    <div class="redgrbg zcardredbg">
      <div class="container text-center">
        <h2 class="text-center">Business Cards</h2>
        <div class="table-responsive">
          <div class="topaddbusinesscard">
            <?php   $i = 1; 
$user_id = $this->session->userdata('user_id');
if($profileImage!=""){
$profileImagePath = base_url().'assets/UserProfiles/'.$profileImage;
}else{
$profileImagePath = SITE_THEME.'default/assets/images/user_img.jpg';
}
?>
            <div class="row addbusinesscard">
              <div class="col-md-30 ">
                <div class="businessCard"> <img src="<?php echo $profileImagePath;?>"/>
                  <div class="inner-details-person">
                    <div class="company-name-holder">
                      <label id="Xactimate_lable">
                        <?php if($xactimate==true) { echo 'Xactimate'; } ?>
                      </label>
                      <span>S M</span> </div>
                    <label class="phone_number_edit" id="user_business_card_phone" style="display: inline;cursor:pointer;font-weight:normal;" onclick="getUserPhoneNumbers('<?php echo $personID;?>','<?php echo $cardRecord['ProfileID'];?>')">
                      <?php 
									   if(strlen(trim($cardRecord['Number'])) == 8) {
											echo "".$cardRecord['AreaCode']."-".$cardRecord['Number'];
									   }else {
										   if($cardRecord['Number']!=""){
												echo "".substr($cardRecord['Number'],0,3)."-".substr($cardRecord['Number'],3,10);
											   
										   }
									   }
			  ?>
                    </label>
                    <label><b class="first_name_edit" id="<?php echo $cardRecord['ProfileID'];?>" style="display: inline"><?php echo $cardRecord['FirstName'];?></b> <b class="last_name_edit" id="<?php echo $cardRecord['ProfileID'];?>" style="display: inline"><?php echo $cardRecord['LastName'];?></b></label>
                    <span class="address_edit" id="user_business_card_address" style="display: inline;cursor:pointer;" onclick="getUserAddress('<?php echo $personID;?>','<?php echo $cardRecord['ProfileID'];?>')">
                    <?php if($cardAddress!=""){ 
										echo $cardAddress;
}else { echo 'select adddress';}?>
                    </span>
                    <p id="business_profile_categories" style="display: inline;cursor:pointer;" onclick="getProfileCategories('<?php echo $cardRecord['ProfileID'];?>')">
                      <?php foreach($profile_category_name as $key=>$value){											
											if($key<=4){
												if($key==4){
													echo $value;
												}else {
													echo $value.",";
												}
											}
										};?>
                    </p>
                    <p id="profile_custom_line" class="custom_line_edit">
                      <?php if(isset($profileCustomLine[0])){ echo $profileCustomLine[0];} ?>
                    </p>
                  </div>
                  <?php /*<div class="permission-businees-card-action">
										<a href="">Keep Card</a>
										<a href="">Send Handshake</a>
										<a href="">Give Key</a>
									</div>*/?>
                </div>
              </div>
            </div>
            <?php /*<div class="row addbusinesscard"> 
<div class="col-md-50 padingbtmtop">
<div class="col-md-100">
<div class="box <?php if($i%2==0){echo '2';}else {echo '1';}?>" id="<?php echo 'businessBoxId_'.$i?>">
<div class="row">
<div class="col-md-100 left">
<div class="custm-crd edit-input-bcard" >
<label class="pround">

<img class="holderimg pull-left cutm-mrng" src="<?php echo SITE_THEME;?>default/assets/images/Author-icon1.png" alt="img" />
 <b class="first_name_edit" id="<?php echo $cardRecord['ProfileID'];?>" style="display: inline"><?php echo $cardRecord['FirstName'];?></b>
 <b class="last_name_edit" id="<?php echo $cardRecord['ProfileID'];?>" style="display: inline"><?php echo $cardRecord['LastName'];?></b>
 <br>
  <b class="company_name_edit" id="<?php echo $cardRecord['ProfileID'];?>" style="display: inline"><?php echo $cardRecord['CompanyName'];?></b>

 <br>
 <b class="phone_number_edit" id="user_business_card_address" style="display: inline;cursor:pointer;" onclick="getUserAddress('<?php echo $personID;?>','<?php echo $cardRecord['ProfileID'];?>')">
<?php if($cardAddress!=""){
	echo $cardAddress;
	
}else { echo 'select adddress';}?> </b><br>

<b class="phone_number_edit" id="user_business_card_phone" style="display: inline;cursor:pointer;" onclick="getUserPhoneNumbers('<?php echo $personID;?>','<?php echo $cardRecord['ProfileID'];?>')"><?php 
			   if(strlen(trim($cardRecord['Number'])) == 8) {
				   
				    echo "".$cardRecord['AreaCode']."-".$cardRecord['Number'];
			   }else {
				   if($cardRecord['Number']!=""){
					    echo "".substr($cardRecord['Number'],0,3)."-".substr($cardRecord['Number'],3,10);
					   
				   }
				   
			   }
			   
			  ?></b>
 <br>
<?php //include(SITE_DOCUMENT_THEME_PATH.'cards/advertisement.php');?>
</label>
</div>
</div>
</div>
</div>
</div>

</div>

</div> <?php */ ?>
          </div>
        </div>
      </div>
    </div>
    <svg class="cloudsbottom" xmlns="http://www.w3.org/2000/svg" version="1.1" fill="#f4f4f4" width="100%" height="60" viewBox="0 0 2.23333 0.1" preserveAspectRatio="none">
    <path class="fil0" d="M2.23281 0.0372047c0,0 -0.0261929,-0.000389764 -0.0423307,-0.00584252 0,0 -0.0356181,0.0278268 -0.0865354,0.0212205 0,0 -0.0347835,-0.00524803 -0.0579094,-0.0283701 0,0 -0.0334252,0.0112677 -0.0773425,-0.00116929 0,0 -0.0590787,0.0524724 -0.141472,0.000779528 0,0 -0.0288189,0.0189291 -0.0762362,0.0111535 -0.00458268,0.0141024 -0.0150945,0.040122 -0.0656811,0.0432598 -0.0505866,0.0031378 -0.076126,-0.0226614 -0.0808425,-0.0308228 -0.00806299,0.000854331 -0.0819961,0.0186969 -0.111488,-0.022815 -0.0076378,0.0114843 -0.059185,0.0252598 -0.083563,-0.000385827 -0.0295945,0.0508661 -0.111996,0.0664843 -0.153752,0.019 -0.0179843,0.00227559 -0.0571181,0.00573622 -0.0732795,-0.0152953 -0.027748,0.0419646 -0.110602,0.0366654 -0.138701,0.00688189 0,0 -0.0771732,0.0395709 -0.116598,-0.0147677 0,0 -0.0497598,0.02 -0.0773346,-0.00166929 0,0 -0.0479646,0.0302756 -0.0998937,0.00944094 0,0 -0.0252638,0.0107874 -0.0839488,0.00884646 0,0 -0.046252,0.000775591 -0.0734567,-0.0237087 0,0 -0.046252,0.0101024 -0.0769567,-0.00116929 0,0 -0.0450827,0.0314843 -0.118543,0.0108858 0,0 -0.0715118,0.0609803 -0.144579,0.00423228 0,0 -0.0385787,0.00770079 -0.0646299,0.000102362 0,0 -0.0387559,0.0432205 -0.125039,0.0206811 0,0 -0.0324409,0.0181024 -0.0621457,0.0111063l-3.93701e-005 0.0412205 2.2323 0 0 -0.0627953z"></path>
    </svg> 
    <!-- end Business card  Area-->
    <form name="account_settings" id="account_settings" method="post" action="<?php echo site_url('profile');?>" enctype="multipart/form-data">
      <div class="container">
        <h2 class="title text-center">Account Settings</h2>
        <div class="col-md-100"> 
          <!--start first col-->
          <div id="error_msg" class="error"></div>
          <div id="notice_msg" class="succeess"></div>
          <div class="col-md-50">
            <div class="greybg">
              <div class="top-margin clearfix">
                <label class="col-md-30 col-md-offset-10">Username:<span class="text-danger"></span></label>
                <div class=" col-md-40">
                  <input type="text" value="<?php echo $UserDetail[0]['Username'];?>" class="form-control" maxlength="100" id="username" name="username" readonly>
                </div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-30 col-md-offset-10">Old Password:</label>
                <div class="col-md-40">
                  <input type="password" id="old_password" name="old_password" class="form-control">
                </div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-30 col-md-offset-10">New Password:</label>
                <div class="col-md-40">
                  <input type="password" id="new_password" name="new_password" class="form-control">
                </div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-30 col-md-offset-10">Confirm Password:</label>
                <div class="col-md-40">
                  <input type="password" id="confirm_password" name="confirm_password" class="form-control">
                </div>
              </div>
              <div class="clearfix">
                <div class="col-md-30 col-md-offset-10">
                  <label class="col-md-20">&nbsp;</label>
                </div>
                <div class="col-md-40">
                  <input type="button" id="submit_confirm" class="btn btn-action redbtn" value="Change Password" onclick="password_reset()">
                </div>
              </div>
            </div>
            <div class="top-margin clearfix">
              <label class="col-md-30 col-md-offset-10">Email:<span class="text-danger"></span></label>
              <div class=" col-md-40">
                <input type="text" value="<?php echo $UserDetail[0]['UserEmail'];?>" class="form-control" maxlength="100" id="user_email" name="user_email">
                <?php echo form_error('user_email','<p class="error">','</p>');?></div>
            </div>
            <div class="top-margin clearfix">
              <label class="col-md-30 col-md-offset-10">Website:<span class="text-danger"></span></label>
              <div class=" col-md-40">
                <input type="text" value="<?php echo $UserDetail[0]['Website'];?>" class="form-control" maxlength="100" id="website" name="website">
              </div>
            </div>
            <div class="top-margin clearfix">
              <label class="col-md-30 col-md-offset-10">First Name:<span class="text-danger"></span></label>
              <div class=" col-md-40">
                <input type="text" value="<?php echo $UserDetail[0]['FirstName'];?>" class="form-control" maxlength="100" id="first_name" name="first_name" onkeyup="autoUpdateDetails('first_name','first_name_edit')">
                <?php echo form_error('first_name','<p class="error">','</p>');?></div>
            </div>
            <div class="top-margin clearfix">
              <label class="col-md-30 col-md-offset-10">Last Name:<span class="text-danger"></span></label>
              <div class=" col-md-40">
                <input type="text" value="<?php echo $UserDetail[0]['LastName'];?>" class="form-control" maxlength="100" id="last_name" name="last_name" onkeyup="autoUpdateDetails('last_name','last_name_edit')">
                <?php echo form_error('last_name','<p class="error">','</p>');?></div>
            </div>
            <div class="top-margin clearfix">
              <label class="col-md-30 col-md-offset-10">Custom Line:<span class="text-danger"></span></label>
              <div class=" col-md-40">
                <input type="text" value="<?php if(isset($profileCustomLine[0])){ echo $profileCustomLine[0];}?>" class="form-control" maxlength="100" id="CustomLine" name="CustomLine[]" onkeyup="autoUpdateDetails('CustomLine','custom_line_edit')">
              </div>
            </div>
            <div class="top-margin clearfix">
              <label class="col-md-30 col-md-offset-10">Gender:</label>
              <div class="col-md-40">
                <div class="col-md-50">
                  <input type="radio" name="gender" value="male" <?php if(isset($UserDetail[0]['Gender']) && $UserDetail[0]['Gender']=='male') {echo 'checked';} ?>>
                  Male </div>
                <div class="col-md-50">
                  <input type="radio"name="gender"  value="female" <?php if(isset($UserDetail[0]['Gender']) && $UserDetail[0]['Gender']=='female') {echo 'checked';} ?>>
                  Female</div>
              </div>
            </div>
            <div class="top-margin clearfix">
              <label class="col-md-30 col-md-offset-10">Facebook:<span class="text-danger"></span></label>
              <div class=" col-md-40">
                <input type="text" value="<?php echo $UserDetail[0]['Facebook'];?>" class="form-control" maxlength="100" id="Facebook" name="Facebook">
              </div>
            </div>
            <div class="top-margin clearfix">
              <label class="col-md-30 col-md-offset-10">Twitter:<span class="text-danger"></span></label>
              <div class=" col-md-40">
                <input type="text" value="<?php echo $UserDetail[0]['Twitter'];?>" class="form-control" maxlength="100" id="Twitter" name="Twitter">
              </div>
            </div>
            <div class="top-margin clearfix">
              <label class="col-md-30 col-md-offset-10">LinkedIn:<span class="text-danger"></span></label>
              <div class=" col-md-40">
                <input type="text" value="<?php echo $UserDetail[0]['LinkedIn'];?>" class="form-control" maxlength="100" id="LinkedIn" name="LinkedIn">
              </div>
            </div>
            <div class="top-margin clearfix">
              <div class="col-md-90 col-md-offset-10">
                <label class="col-md-100">Biography</label>
              </div>
              <div class=" col-md-70 col-md-offset-10">
                <textarea class="form-control" name="Biography"><?php echo $UserDetail[0]['Biography'];?></textarea>
                <div class="top-margin clearfix">
                  <label class="col-md-30">Upload Resume</label>
                  <div class=" col-md-70">
                    <input type="file"  name="user_resume">
                  </div>
                  <label><a href="<?php echo base_url();?>assets/UserProfiles/<?php echo $UserDetail[0]['Resume'];?>"><?php echo $UserDetail[0]['Resume'];?></a></label>
                  <input type="hidden" name="personID" value="<?php echo $personID?>">
                  <input type="hidden" name="ProfileID"  id="ProfileID" value="<?php echo $ProfileID?>">
                </div>
              </div>
              <!--end second col--> 
            </div>
          </div>
          <!--end first col--> 
          <!--start second col-->
          <div class="col-md-50">
            <?php include 'phone_number.php';?>
            <?php include 'address_list.php';?>
          </div>
        </div>
        <div class="clear rowsep"></div>
        <div class="row">
          <input type="hidden" name="check" value="yes">
          <div class="col-lg-90 text-center col-sm-offset-3">
            <button class="btn redbtn btn-action" type="submit"  >Update Profile</button>
            <button class="btn blackbtn btn-action" type="button" onclick="window.location.href='<?php echo base_url();?>profile'">Cancel</button>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <button class="btn bluebtn btn-action" type="button" onclick="window.location.href='<?php echo site_url('subscriptions');?>'">Select Plan</button>
            &nbsp;&nbsp;&nbsp; </div>
        </div>
      </div>
    </form>
  </div>
</div>
<script src="<?php echo SITE_THEME;?>default/assets/lightbox/dist/ekko-lightbox.min.js"></script> 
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

 $(document).ready(
    function() {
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
</script>
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
