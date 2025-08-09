<div class="PofileInnerLeftCardSection">
          <h3 class="subtitle"><?php echo $this->session->userdata('user_name');?>'s business card</h3>
          <div class="businessCard"> 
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
					echo $UserDetail[0]['Software_Exp'];
				}?>
                 
                </label>
                <span>S M</span> </div>
              <label class="phone_number_edit" id="user_business_card_phone"  <?php /*onclick="getUserPhoneNumbers('<?php echo $profileInfo['PersonID'];?>','<?php echo $profileInfo['ProfileID'];?>')" */ ?>>
                <?php 
									   if(strlen(trim($cardRecord['Number'])) == 8) {
											echo "".$cardRecord['AreaCode']."-".$cardRecord['Number'];
									   }else {
										   if($cardRecord['Number']!=""){
												echo "".substr($cardRecord['Number'],0,3)."-".substr($cardRecord['Number'],3,10);
										   }else {
											echo "Phone Number";
										   }
									   }
									?>
              </label>
              <label>
			  
			  
				<b class="first_name_edit" id="<?php echo $profileInfo['ProfileID'];?>" style="display: inline"><?php echo $UserDetail[0]['FirstName'];?></b>
				<b class="last_name_edit" id="<?php echo $profileInfo['ProfileID'];?>" ><?php echo $UserDetail[0]['LastName'];?>
                </b>
				
				</label>
              <span class="address_edit" id="user_business_card_address" <?php /* onclick="getUserAddress('<?php echo $profileInfo['PersonID'];?>','<?php echo $cardRecord['ProfileID'];?>')" */ ?>>
              <?php if($cardAddress!=""){ 
										echo $cardAddress;
				}else { echo 'select adddress';}?>
              </span> </div>
            <div class="clear"></div>
            <div class="row">
              <div class="col-md-100 top-margin">
                <p id="business_profile_categories" <?php /* onclick="getProfileCategories('<?php echo $cardRecord['ProfileID'];?>')" */ ?>>
                  <?php
							
										if(isset($profile_category_name) && is_array($profile_category_name) && count($profile_category_name)>0){
											//echo "Choose Skills";
										foreach($profile_category_name as $key=>$value){	
											//echo '<div>';
											//echo '<strong>'.$key.' : </strong>';
											$i=0;
												
											foreach($value as $childkey=>$childvalue){
												if($i==3){
													break;
												}	
												if($i==0){
													$childcat_name = $childvalue;
									
												}else{
													$childcat_name .= ','.$childvalue;
												}
												$i++;
											}			
												//echo $childcat_name;
												//echo '</div>';
											/* if($key<=4){
												if($key==4){
													echo $value;
												}else {
													echo $value.",";
												}
											} */
										} } else { 
											//echo "Choose Skills"; 
											}
											?>
                </p>
                <p id="<?php echo $profileInfo['ProfileID'];?>" class="business-card-profile-categories-custom">
                  <?php if(isset($profilePostCustomLine[0])){ echo $profilePostCustomLine[0];}?>
                </p>
              </div>
            </div>
          </div>
        </div>