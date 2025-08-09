<div class="">
          <h3 class="subtitle"><?php echo ucfirst($UserDetail[0]['FirstName']);?>'s Business Card</h3>
          <div class="businessCard custom-business-card-jc"> 
			   <div class='expand-manager' title="Expand Card"><i class="fa fa-chevron-down"></i></div>
			  <p>Member ID: #<?php echo $this->session->userdata('user_id'); ?></p>
		   <?php
		   if($UserProfilePics['Filepath']!="" && file_exists(FCPATH.'/assets/UserProfiles/'.$UserProfilePics['Filepath'])  ) {  ?>
  <img src="<?php echo base_url().'assets/UserProfiles/'.$UserProfilePics['Filepath'];?> " class="">
  <?php } else { ?>
  <img src="<?php echo SITE_THEME;?>default/assets/images/user_img.jpg" class="imgmax95 zborder">
  <?php } ?> 
            <div class="inner-details-person">
              <div class="company-name-holder">
                <label class="software_experience_label">&nbsp;
				<?php
				if($UserDetail[0]['Software_Exp'] ){
					if($UserDetail[0]['Software_Exp'] == 'Xactimate Experience'){ ?>
					 <img src="<?php echo SITE_THEME;?>default/assets/images/xactimate_ico.png" class=""> 
					 <?php echo $UserDetail[0]['Software_Exp'];?>
					<?php }else {
					echo $UserDetail[0]['Software_Exp'];
					}
					
				}?>
                </label>
                <span></span> </div>
            
              <label>
				<b class="first_name_edit" id="<?php echo $profileInfo['ProfileID'];?>" style="display: inline">
				<?php 
				//echo $UserDetail[0]['BusinessName'];die;
				if($UserDetail[0]['IsName'] == 1){ 
					echo $UserDetail[0]['FirstName'];			
				}else { echo $UserDetail[0]['BusinessName'];} ?>
				</b>
				<b class="last_name_edit" id="<?php echo $profileInfo['ProfileID'];?>" >
				<?php if($UserDetail[0]['IsName'] == 1){ 
						echo $UserDetail[0]['LastName']; 
						}?>
                </b>		
				</label>
              <span class="address_edit" id="user_business_card_address" <?php /* onclick="getUserAddress('<?php echo $profileInfo['PersonID'];?>','<?php echo $cardRecord['ProfileID'];?>')" */ ?>>
              <?php if($cardAddress!=""){ 
										echo $cardAddress;
				}else {
					//echo 'select adddress';
				}?>
              </span>
              
                <label class="phone_number_edit" id="user_business_card_phone"  <?php /*onclick="getUserPhoneNumbers('<?php echo $profileInfo['PersonID'];?>','<?php echo $profileInfo['ProfileID'];?>')" */ ?>>
			  <?php if(strlen(trim($cardRecord['Number'])) == 8) {
			  echo "".$cardRecord['AreaCode']."-".$cardRecord['Number'];
			  }else {
					if($cardRecord['Number']!=""){
						echo "".substr($cardRecord['Number'],0,3)."-".substr($cardRecord['Number'],3,10); }
					else {
						//echo "Phone Number";
					}
			}
									?>
              </label>
               </div>
            <div class="clear"></div>
            <div class="row">
              <div class="col-md-100 top-margin">
                <p id="<?php echo $profileInfo['ProfileID'];?>" class="business-card-profile-categories-custom">
                
                   <div class="BusinessCard-Vendorskill">
					   
				   </div>
				   
				   	<p class="business-card-custom-line"><?php if(isset($profileCustomLine)){ /*echo $profileCustomLine;*/ }?></p>
				    <div class="BusinessCardIconCommon-Manager">
					   
				   </div>
                
                
                </p>
			
              </div>
            </div>
          </div>
        </div>
		<script type="text/javascript" >
$(document).ready(function() {
  
	//var first_name_edit=$('.first_name_edit').text().replace(/\"/g, '');
	//$('.first_name_edit').text(first_name_edit.replace(/\\/g, ''));
  
});


</script>
