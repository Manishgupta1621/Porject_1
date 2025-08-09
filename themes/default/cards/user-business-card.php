
         
            <div class="businessCard custom-business-card-jc"> 
			  
			<div title="Expand Card" class="expand-manager"><i class="fa fa-chevron-down"></i></div>
		   <p>Member ID:#<?php  echo $userdatalist[0]['UserID'] ?></p>
			  
		   <!--  <img class="" src="<?php echo base_url() ;?>assets/UserProfiles/<?php echo $userdatalist[0]['filename'] ?> ">-->
				   <?php
				   if($userdatalist[0]['filename']!="" && file_exists(FCPATH.'/assets/UserProfiles/'.$userdatalist[0]['filename'])  ) {  ?>
		  <img src="<?php echo base_url().'assets/UserProfiles/'.$userdatalist[0]['filename'];?> " class="">
		  <?php } else { ?>
		  <img src="<?php echo SITE_THEME;?>default/assets/images/user_img.jpg" class="imgmax95 zborder">
		  <?php } ?> 
		     
   
            <div class="inner-details-person">
              <div class="company-name-holder">
                <label class="software_experience_label">&nbsp;									
			<?php
				if($userdatalist[0]['Software_Exp'] ){
					if($userdatalist[0]['Software_Exp'] == 'Xactimate Experience'){ ?>
					 <img src="<?php echo SITE_THEME;?>default/assets/images/xactimate_ico.png" class=""> 
					 <?php echo $userdatalist[0]['Software_Exp'];?>
					<?php }else {
					echo $userdatalist[0]['Software_Exp'];
					}
					
				}?>
				 </label>
                <span></span> </div>
            
              <label>				  
				<b style="display: inline" id="<?php echo $userdatalist[0]['ID'];?>" class="first_name_edit">
				
				<?php 
				//echo $UserDetail[0]['BusinessName'];die;
				if($userdatalist[0]['IsName'] == 1){ 
					echo $userdatalist[0]['FirstName'];			
				}else { echo $userdatalist[0]['BusinessName'];} ?>
				</b>
				<b class="last_name_edit" id="<?php echo $userdatalist[0]['ID'];?>" >
				<?php if($userdatalist[0]['IsName'] == 1){ 
						echo $userdatalist[0]['LastName']; 
						}?>
				
				</b>
				</label>			
				
              <span id="user_business_card_address" class="address_edit">				  
				   <?php if($cardAddress!=""){ echo $cardAddress;} ?>
			  </span>
			  
              
                <label id="user_business_card_phone" class="phone_number_edit">
				<?php if(strlen(trim($cardRecord['Number'])) == 8)
				       {
			           echo "".$cardRecord['AreaCode']."-".$cardRecord['Number'];
			           }
			          else
			           {
					       if($cardRecord['Number']!=""){
						     echo "".substr($cardRecord['Number'],0,3)."-".substr($cardRecord['Number'],3,10); }
					      
			            }
									
				?>
		    </label>              
               </div>
            <div class="clear"></div>
            <div class="row">
              <div class="col-md-100 top-margin">
                <p class="business-card-profile-categories-custom" id="<?php echo $userdatalist[0]['ID'];?>"></p>
                   <div class="BusinessCard-Vendorskill">
				
				<?php   
				//  pr($user_profile_categories);
				    $cateNames=array(); 
				    $icon_skillset=array();
				    foreach($profileCategories as $cat_key=>$parent_cat)
				    {
						
					   if(in_array($parent_cat['ID'],$user_profile_categories))
					  {
						  
								 if($parent_cat['ID']=="2" || $parent_cat['ID']=="3" || $parent_cat['ID']=="5" || $parent_cat['ID']=="6")
								  { 
									
									$cateNames[] = $parent_cat['Label'];
									 
								  }
								  
						  //get categories icons
						  foreach($parent_cat['ChildCategories'] as $iconkey=>$childcategory)
						  {
							  
							     if(in_array($childcategory['ID'],$user_profile_categories)){
									 
									   $icon_skillset[] =$childcategory['business_icon']; 
								 }
							  
						  }
						  	  
								  
								  
					   }
					 
						
					}
				   $cateNames=implode(' ',$cateNames);
				  
				     
				?>   
			
                   <strong><?php echo $cateNames;  ?></strong>
                   <span data-original-title="Concrete" data-toggle="tooltip" title="">
				
				<?php 
			
				foreach($icon_skillset as $icon)
				{ 
						
				?>
                   <img width="30" height="30" src="<?php echo base_url()?>themes/default/assets/images/tradeimages/<?php echo $icon?>"></span><span data-original-title="Decks/Patios" data-toggle="tooltip" title="">
                  <?php } ?> 
                   </div>	
              <?php if($userdatalist[0]['CustomLine'] !=false || $userdatalist[0]['CustomLine'] !=''){ ?>
				<p class="business-card-custom-line"><?php echo @$userdatalist[0]['CustomLine'] ?></p>
				<?php } ?>

		   <div class="BusinessCardIconCommon-Manager" style="display: block;"><strong>Manager</strong><span data-original-title="Office" data-toggle="tooltip" title="">
            <img width="30" height="30" src="<?php echo base_url()?>themes/default/assets/images/tradeimages/ico_Office.png"></span><span data-original-title="Sales" data-toggle="tooltip" title="">
            <img width="30" height="30" src="<?php echo base_url()?>themes/default/assets/images/tradeimages/ico_Sales.png"></span><span data-original-title="Production" data-toggle="tooltip" title=""><img width="30" height="30" src="<?php echo base_url()?>themes/default/assets/images/tradeimages/ico_Production.png"></span><span data-original-title="Supplement" data-toggle="tooltip" title=""><img width="30" height="30" src="<?php echo base_url()?>themes/default/assets/images/tradeimages/ico_Supplement.png"></span><span data-original-title="Personnel" data-toggle="tooltip" title=""><img width="30" height="30" src="<?php echo base_url()?>themes/default/assets/images/tradeimages/ico_Personnel.png"></span></div>
                <p></p>
			
              </div>
            </div>
          </div>
      
