<?php include('profilejs.php'); 
$profileCustomLine = json_decode($UserDetail[0]['CustomLine']);
?>
<script type="text/javascript">
	$(document).ready(function(){
		$.replaceSpecial=function(input){
			var input1=input.replace(/\"/g, '');
			return input1.replace(/\\/g, '');
		};
		/*var jobCapperProfileTitleCardView=$('#jobCapperProfileTitleCardView').text();
		$('#jobCapperProfileTitleCardView').text($.replaceSpecial(jobCapperProfileTitleCardView));
		var jobCapperProfileTitle=$('#jobCapperProfileTitle').text();
		$('#jobCapperProfileTitle').text($.replaceSpecial(jobCapperProfileTitle));
		var profileViewName=$('#profileViewName').text();
		$('#profileViewName').text($.replaceSpecial(profileViewName));
		var profileViewBusinessName=$('#profileViewName').text();
		$('#profileViewBusinessName').text($.replaceSpecial(profileViewBusinessName));*/
	});
</script>

<div class="padding_start">
  <div class="container text-center">
    <div id='tabs'>
      <ul class="nav nav-tabs ProfileNavTabs">
        <li class="active"><a href="#profile_step1" data-toggle="tab">Profile</a></li>
		<?php /*
		<?php if(check_privileges('profile-page-user-phonenumber')==true) { ?>
	   <li class=""><a href="#profile_step2" data-toggle="tab">phone numbers</a></li>
	   <?php } ?>
	   <?php if(check_privileges('profile-page-user-address')==true) { ?>
        <li class=""><a href="#profile_step3" data-toggle="tab">address</a></li>
		<?php } ?>
        <li class=""><a href="#profile_step4" data-toggle="tab">business card</a></li>*/?>
        
      </ul>
    </div>
  </div>
  <div class="tab-content">
    <div class="tab-pane active" id="profile_step1">
      <div class="ProfileInnerWrapper">
        <div class="col-lg-21 col-md-30 col-sm-40 col-xs-100 PofileInnerLeftSection">
          <?php include 'user_profile_area_view.php';?>
        </div>
        <div class="col-md-77 col-md-offset-2 ProfileRightSection">
          <div class="JobCrapperContactDetail">
            
            <div class="greybg ">
              <form name="account_settings" id="account_settings" method="post" action="<?php echo site_url('profile');?>" enctype="multipart/form-data">
               
                
				<div class="row">
				<?php include 'profile_view_business_card.php';?>
				</div>
				<div class="row">
				<?php include 'profile_view_skill_set.php';?>
				</div>
				<h3 class="subtitle">Profile Info</h3>
               <div class="row">
                  <div class="col-md-23">
                    <div class="clearfix top-margin">
                      <div class="row">
                        <label class="col-md-100 capital_label">Name:<span class="text-danger"></span></label>
                        <div class=" col-md-100" id="profileViewName">
                         <?php echo stripslashes($UserDetail[0]['FirstName']. " ".$UserDetail[0]['LastName']) ;?></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-23 col-md-offset-2">
                    <div class="clearfix top-margin">
                      <div class="row">
                        <label class="col-md-100 capital_label">Email:<span class="text-danger"></span></label>
                        <div class=" col-md-100">
                        <?php echo $UserDetail[0]['UserEmail'];?></div>
                      </div>
                    </div>
                  </div>
				   <?php if(check_privileges('profile-page-user-website')==true) { ?>
                  <div class="col-md-24 col-md-offset-2">
                    <div class="clearfix top-margin">
                      <div class="row">
                        <label class="col-md-100 capital_label">Website url <i></i>:<span class="text-danger"></span></label>
                        <div class=" col-md-100">
                         <?php echo $UserDetail[0]['Website'];?>
                        </div>
                      </div>
                    </div>
                  </div>
				  <?php } ?>
				  <?php if(!empty($UserDetail[0]['Gender'])){ ?>
                  <div class="col-md-24 col-md-offset-2">
                    <div class="top-margin clearfix">
                      <div class="row">
                        <label class="col-md-100 capital_label">Gender:</label>
                        <div class="col-md-100">
                          <div class="col-md-50">
                            <?php if(isset($UserDetail[0]['Gender']) && $UserDetail[0]['Gender']=='male') {echo 'Male';}if(isset($UserDetail[0]['Gender']) && $UserDetail[0]['Gender']=='female') {echo 'Female';} ?> </div>
                          <div class="col-md-50">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
				  <?php } ?>
                </div>
                <div class="row">
                  
                  <?php if(!empty($UserDetail[0]['BusinessName'])){ ?>
                  <div class="col-md-24 ">
                    <div class="clearfix top-margin">
                      <div class="row">
                        <label class="col-md-100 capital_label">business name:<span class="text-danger"></span></label>
                        <div class=" col-md-100" id="profileViewBusinessName">
                         <?php echo stripslashes($UserDetail[0]['BusinessName']);?>
                        </div>
                      </div>
                    </div>
                  </div>
				  <?php } ?>
				  <?php if(!empty($UserDetail[0]['Resume'])){ ?>
                  <div class="col-md-24 col-md-offset-1">
                    <div class="top-margin clearfix">
                      <div class="row">
                        <label class="col-md-100 capital_label"> Resume</label>
                      </div>
                      
                      <label class=""><a href="<?php echo base_url();?>assets/UserProfiles/<?php echo $UserDetail[0]['Resume'];?>"><?php echo $UserDetail[0]['Resume'];?></a></label>
                   
                    </div>
                  </div>
				  <?php } ?>
                </div>
				<?php if(!empty($UserDetail[0]['Biography'])){ ?>
                <div class="row">
                  <div class="top-margin clearfix">
                    <div class="row">
                      <div class=" col-md-100">
                        <label class="col-md-100 capital_label">Biography</label>
                        <div class=" col-md-100">
                          <?php echo $UserDetail[0]['Biography'];?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <?php } ?>
                <div class="clear"></div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="tab-pane" id="profile_step2">
      <div class="ProfileInnerWrapper">
        <div class="col-lg-21 col-md-30 col-sm-40 col-xs-100 PofileInnerLeftSection">
          <?php include 'user_profile_area_view.php';?>
        </div>
        <div class="col-md-77 col-md-offset-2 ProfileRightSection">
          <?php include 'phone_number_view.php';?>
        </div>
      </div>
    </div>
    <div class="tab-pane" id="profile_step3">
      <div class="ProfileInnerWrapper">
        <div class="col-lg-21 col-md-30 col-sm-40 col-xs-100 PofileInnerLeftSection">
          <?php include 'user_profile_area_view.php';?>
        </div>
        <div class="col-md-77 col-md-offset-2 ProfileRightSection">
          <?php include 'address_list_view.php';?>
        </div>
      </div>
    </div>
    <div class="tab-pane" id="profile_step4">
   
    </div>

  </div>
</div>


