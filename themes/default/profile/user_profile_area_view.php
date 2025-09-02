

<div class="clearfix">
  <h3 class="title" id="jobCapperProfileTitle"><?php echo ucfirst($UserDetail[0]['FirstName']);?> User Profile</h3>
</div>
<div class="margin-top-9 clearfix relative_position">

<div class="star_rating">5</div>
  <div class="col-md-100">
  
  <div id="SetFeatureImage"> 
  <?php if($UserProfilePics['Filepath']!="" && file_exists(FCPATH.'/assets/UserProfiles/'.$UserProfilePics['Filepath'])  ) {  
	$userProfileImage=base_url().'assets/UserProfiles/'.$UserProfilePics['Filepath'];
  ?>
  <!--<img src="<?php //echo base_url().'assets/UserProfiles/'.$UserProfilePics['Filepath'];?> " class="imgmax95 zborder">-->
  <div id="SetFeatureImage" style="background:url(<?php echo $userProfileImage?>) center center no-repeat;"></div>
  <?php } else { ?>
  <!--<img src="<?php //echo SITE_THEME;?>default/assets/images/user_img.jpg" class="imgmax95 zborder">-->
  <div id="SetFeatureImage" style="background:url(<?php echo SITE_THEME ?>/default/assets/images/user_img.jpg) center center no-repeat;"></div>
  <?php } ?> 
      
    </div>
    <div class="ProfileJobCrapperId clearfix">
      <label class="col-md-100 col-md-offset-0">JobCapper ID: <b>#<?php echo $UserDetail[0]['userID'];?></b></label>
    </div>
  </div>
  <div class="col-md-100 SocialNetworkSection">
    <div class="col-md-100">
      <div class="u_pics">
	
	  
      </div>
    </div>
	 <?php 
	 //echo "<pre>";print_r($UserDetail);die;
	 if(check_privileges('profile-page-user-socialmedia')==true) { ?>
    <div class="col-md-100" id="display_social_links">
      <?php 
	  //echo "<pre>";print_r($UserDetail[0]);die;
	  if(!empty($UserDetail[0]['Facebook'])){ ?>
	  <div class="col-md-20  FBIcons">
		 <div class="col-md-15">
		<a href="<?php echo $UserDetail[0]['Facebook'];?>"> </a>
		</div>
		
	  </div>
	  <?php } ?>
	  <?php if(!empty($UserDetail[0]['Twitter'])){ ?>
	  <div class="col-md-20  TwitterIcons">
		 <div class="col-md-15">
		<a href="<?php echo $UserDetail[0]['Twitter'];?>"> </a>
		</div>
		 
	  </div>
	  <?php } ?>
	  <?php if(!empty($UserDetail[0]['GooglePlus'])){ ?>
	  <div class="col-md-20  GooglePlusIcon">
		 <div class="col-md-15 ">
		<a href="<?php echo $UserDetail[0]['GooglePlus'];?>"> </a>
		</div>
		 
	  </div>
	  <?php } ?>
	  <?php if(!empty($UserDetail[0]['LinkedIn'])){ ?>
	  <div class="col-md-20  LinkedInIcon ">
		 <div class="col-md-15 ">
		<a href="<?php echo $UserDetail[0]['LinkedIn'];?>"> </a>
		</div>
	  </div>
      <?php } ?>
    </div>
		<?php } ?>
	
  </div>
</div>
