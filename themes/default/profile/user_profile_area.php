<?php //echo FCPATH.'/assets/UserProfiles/'.$UserProfilePics['Filepath'];die;?>

<div class="clearfix">
  <h3 class="title">
    <?php 
	//echo ucfirst($UserDetail[0]['FirstName']);
	echo ucfirst($UserDetail[0]['FirstName']);
	?>
    's User Profile</h3>
</div>
<div class="margin-top-9 clearfix relative_position">
<div class="star_rating" ><a href="#" data-toggle="tooltip" title="User Rating - 5" class="star_rating1">&nbsp;</a></div>
<div class="col-md-100">
  <?php 
	if(file_exists(FCPATH.'/assets/UserProfiles/'.$UserProfilePics['Filepath']) && $UserProfilePics['Filepath']!="") { 
		$userProfileImage=base_url().'assets/UserProfiles/'.$UserProfilePics['Filepath'];
	?>
  <div id="SetFeatureImage" style="background:url(<?php echo $userProfileImage?>) center center no-repeat;">
    <?php }else{ ?>
    <div id="SetFeatureImage" style="background:url(<?php echo SITE_THEME?>/default/assets/images/user_img.jpg) center center no-repeat;">
      <?php } ?>
      <?php /* if(file_exists(FCPATH.'/assets/UserProfiles/'.$UserProfilePics['Filepath']) && $UserProfilePics['Filepath']!="") {  ?>
  <a href="<?php echo base_url().'assets/UserProfiles/'.$UserProfilePics['Filepath'];?>" data-toggle="lightbox" data-gallery="multiimages" data-title="" >
  <img src="<?php echo base_url().'assets/UserProfiles/'.$UserProfilePics['Filepath'];?> " class="imgmax95 zborder"></a>
  <?php } else { ?>
  <img src="<?php echo SITE_THEME;?>default/assets/images/user_img.jpg" class="imgmax95 zborder">
  <?php } */?>
      <form name="form-jc-update-profile" id="form-jc-update-profile"  method="post" action="<?php echo site_url('profile/update_profile_image');?>"  enctype="multipart/form-data"  >
        <input type="hidden" name="post">
        <input class="EditFeaturedImage" type="file" name="user_profile" id="user_profile" >
        <a class="btn custom_btn greenbtn" href="<?php echo site_url('profile/view/'.$this->session->userdata('user_id'));?>">Public Profile</a> 
        <!--   Code Commented By Pran <button class="btn custom_btn" type="button" onclick="update_profile_image();">Update Profile Image</button>!-->
      </form>
    </div>
    <?php /* Code Commented By Pran For Multiple Image of User : 29 Dec 2015
	<?php
$profileImage = '';
$defaultProfileImage = true;
 foreach($UserProfilePics as $pics){
if($pics['ID'] == $UserDetail[0]['ProfileImage'] ) {
$defaultProfileImage = false;
$profileImage = $pics['Filepath'];
?>
    <div id="SetFeatureImage"> <img src="<?php echo base_url().'assets/UserProfiles/'.$pics['Filepath'];?> " class="imgmax95 zborder">
      <form name="form1" method="post" action="<?php echo site_url('profile/update_profile_image');?>"  enctype="multipart/form-data" >
        <input type="hidden" name="post">
        <input class="EditFeaturedImage" type="file" name="user_profile" id="user_profile">
        <button class="btn custom_btn" type="submit" onclick="return checkvalid();">Update Profile Image</button>
      </form>
    </div>
    <?php }  } ?>
    <?php 
if($defaultProfileImage == true){ ?>
    <div id="SetFeatureImage"> <img src="<?php echo SITE_THEME;?>default/assets/images/user_img.jpg" class="imgmax95 zborder">
      <div class="EditFeaturedImage"> <a href="#"><img src="<?php echo SITE_THEME;?>default/assets/images/edit-image.png" /></a> </div>
    </div>
    <?php } ?> */ ?>
    <div class="ProfileJobCrapperId clearfix">
      <label class="col-md-100 col-md-offset-0">JobCapper ID: <b>#<?php echo $this->session->userdata('user_id');?></b></label>
    </div>
  </div>
  <?php if(check_privileges('profile-page-user-socialmedia')==true){ ?>    
      <div class="col-md-100 SocialNetworkSection">
        <div class="col-md-100">
          <div class="u_pics">
            <?php 
                  /* Code Commented By Pran For Multiple Image of Users 29 Dec 2015
                  foreach($UserProfilePics as $pics){ ?>
                      <?php 
              if($pics['Filepath']!="" && file_exists(SITE_DOCUMENT_ROOT.'assets/UserProfiles/thumbs/'.$pics['Filepath']) && $pics['ID'] != $UserDetail[0]['ProfileImage']) { ?>
                      <a href="<?php echo base_url().'assets/UserProfiles/'.$pics['Filepath'];?>" data-toggle="lightbox" data-gallery="multiimages" data-title="<button class='btn bluebtn btn-action' type='button' onclick='change_feature_img(<?php echo $pics['ID']?>);'>Select Featured Image</button>" > <img src="<?php echo base_url().'assets/UserProfiles/thumbs/'.$pics['Filepath'];?>" class="" height="50" width="50" style="padding-top:5px;"> </a>
                      <?php /*?>
                       
                      
              <a href="<?php echo base_url().'profile/options/'.$pics['ID'];?>" data-toggle="lightbox" data-gallery="multiimages" data-title="" >
              <img src="<?php echo base_url().'assets/UserProfiles/thumbs/'.$pics['Filepath'];?>" class="" height="50" width="50" style="padding-top:5px;">
              </a>					
              <?php ?>
                      <?php }  ?>
                      <?php }*/ ?>
          </div>
        </div>
        <form id="social_links_profile" name="social_links_profile" action="" method="post">
          <div class="col-md-100" id="display_social_links">
            <div class="col-md-100  FBIcons">
              <div class="col-md-15">
                <?php 
                    $facebook_link_http = strpos($UserDetail[0]['Facebook'], 'http');
                    $linkedin_link_http = strpos($UserDetail[0]['LinkedIn'], 'http');
                    $twitter_link_http = strpos($UserDetail[0]['Twitter'], 'http');
                    $google_plus_link_http = strpos($UserDetail[0]['GooglePlus'], 'http');
                    $faceBookLink = $UserDetail[0]['Facebook'];
                    $twitterLink = $UserDetail[0]['Twitter'];
                    $linkedinLink = $UserDetail[0]['LinkedIn'];
                    $googlePlusLink = $UserDetail[0]['GooglePlus'];
                    if ($facebook_link_http === false) {
                      $faceBookLink = 'https://'.$UserDetail[0]['Facebook'];
                    } 
                    if ($linkedin_link_http === false) {
                      $linkedinLink = 'https://'.$UserDetail[0]['LinkedIn'];
                    }
                    if ($twitter_link_http === false) {
                      $twitterLink = 'https://'.$UserDetail[0]['Twitter'];
                    }
                    if ($google_plus_link_http === false) {
                      $googlePlusLink = 'https://'.$UserDetail[0]['GooglePlus'];
                    }
                ?>
                <a href="<?php echo $faceBookLink;?>" target="_blank"> </a> </div>
              <div class="col-md-80">
                <div class="slider_content_row_2">
                  <div class="slider_txtfield"><input type="text" value="<?php echo $UserDetail[0]['Facebook'];?>" class="form-control" maxlength="100" id="Facebook" name="Facebook"></div>
                </div>
              </div>
            </div>
            <div class="col-md-100  TwitterIcons">
              <div class="col-md-15"> <a href="<?php echo $twitterLink;?>" target="_blank"> </a> </div>
              <div class="col-md-80"> <div class="slider_content_row_2">
              <div class="slider_txtfield"> <input type="text" value="<?php echo $UserDetail[0]['Twitter'];?>" class="form-control" maxlength="100" id="Twitter" name="Twitter"></div>
              </div></div>
            </div>
            <div class="col-md-100  GooglePlusIcon">
              <div class="col-md-15 "> <a href="<?php echo $googlePlusLink;?>" target="_blank"> </a> </div>
              <div class="col-md-80"> <div class="slider_content_row_2">
                <div class="slider_txtfield"><input type="text" value="<?php echo $UserDetail[0]['GooglePlus'];?>" class="form-control" maxlength="100" id="GooglePlus" name="GooglePlus"></div>
              </div></div>
            </div>
            <div class="col-md-100  LinkedInIcon ">
              <div class="col-md-15 "> <a href="<?php echo $linkedinLink;?>" target="_blank"> </a> </div>
              <div class="col-md-80"> <div class="slider_content_row_2">
              <div class="slider_txtfield"> <input type="text" value="<?php echo $UserDetail[0]['LinkedIn'];?>" class="form-control" maxlength="100" id="LinkedIn" name="LinkedIn"></div>
              </div></div>
            </div>
          </div>
          <div class="col-md-100 text-right bottom_btn">
            <button class="btn custom_btn greenbtn" type="button" onclick="update_social_links()">Update</button>
          </div>
        </form>
    </div>
  <?php } ?>
</div>
<script >

$(function(){
$('#user_profile').change(function() {
  $('#form-jc-update-profile').submit();
});
})


function update_social_links(){
			jQuery(document).ajaxStart(function () {	  //show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {	  //hide ajax indicator
				ajaxindicatorstop();
			});
			$.ajax({   	type: "POST",
				url:  "<?php echo site_url('profile/update_social_links/'.$ProfileID);?>",
				data: $("#social_links_profile").serialize(),
						
				success: function(data){  
					$("#display_social_links").html(data);
					
				}
			});
	}
function update_profile_image(){
			jQuery(document).ajaxStart(function () {	  //show ajax indicator
				ajaxindicatorstart('loading data.. please wait..');
			}).ajaxStop(function () {	  //hide ajax indicator
				ajaxindicatorstop();
			});
			$.ajax({   	type: "POST",
				url:  "<?php echo site_url('ajaxdata/edit_profile_image');?>",
				data: {},						
				success: function(resp){ 
				//$('#myModal_1').html(resp).modal();
				$('#myModal_1').html(resp).modal();      				
					//$("#display_social_links").html(data);
					//window.location.reload();	
				}
			});
	}
</script> 
<script src="<?php echo SITE_THEME;?>default/assets/lightbox/dist/ekko-lightbox.min.js"></script> 
