<table id="allBusinessCards" class="business_card_views desktop_table innerBusineesCard" cellpadding="0" cellspacing="0" border="0" width="100%">
        
		<tbody>
		<tr>
        <?php 
		if(check_privileges('business-cards')==true){ 
			//echo "<pre>";print_r($cardRecordsAll);die;
			if(isset($cardRecordsAll) && $cardRecordsAll!="") {
				$fi=0;
				foreach($cardRecordsAll as $record){
		?>
         <td align="left" id="bussiness_<?php echo $record['ProfileID']?>"  class=" simpleBusinessCard business_favorite_<?php echo $fi?>" >
            <input type="hidden" class="profileOpenNextTab" value="<?php echo $record['BusinessCardUserID'];?>"/>
			<table>
			<tr>
          <?php 
		  ($record['isFavorite']==0)?$isFavoriteImage='fav_filter.png':$isFavoriteImage='fav_active.png';
		  ($record['isFavorite']==0)?$isFavoriteImageTYpe='Un':$isFavoriteImageTYpe='fav';
		  ?>
        
          <td class="business_card_common business_favorite_<?php echo $fi?>" id="bussiness_<?php echo $record['ProfileID']?>" width="320px">
		 <div class="businessCard custom-business-card-jc"> 
			  
			<div title="Expand Card" class="expand-manager"><i class="fa fa-chevron-down"></i></div>
		   <?php if($record['UserID']!=''){?>
		    <p>Member ID:# <?php echo $record['UserID'] ;  ?></p>
			<?php } 
			//echo "<pre>";print_r($userdatalist);
		
			?>
			  
		   <!--  <img class="" src="<?php echo base_url() ;?>assets/UserProfiles/<?php echo $record['filename'] ?> ">-->
			<?php
			 if($record['filename']!="" && file_exists(FCPATH.'/assets/UserProfiles/'.$record['filename'])  ) {  ?>
		  <img src="<?php echo base_url().'assets/UserProfiles/'.$record['filename'];?> " class="">
		  <?php } else { ?>
		  <img src="<?php echo SITE_THEME;?>default/assets/images/user_img.jpg" class="imgmax95 zborder">
		  <?php } ?> 
		     
   
            <div class="inner-details-person">
              <div class="company-name-holder">
                <label class="software_experience_label"><strong>									
			<?php
				if($userdatalist[0]['Software_Exp'] ){
					if($userdatalist[0]['Software_Exp'] == 'Xactimate Experience'){ ?>
					 <img src="<?php echo SITE_THEME;?>default/assets/images/xactimate_ico.png" class=""> 
					 <?php echo $userdatalist[0]['Software_Exp'];?>
					<?php }else {
					echo $userdatalist[0]['Software_Exp'];
					}
					
				}
				if($record['cardtype']=='business'){
				if($record['CompanyName'] !=''){
						echo $record['CompanyName'];
				}else{
				echo $record['FirstName']." ".$record['LastName'];
				}
				} else{
				echo $record['FirstName']." ".$record['LastName'];
				}
				
				
				?>
				 </strong></label>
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
			  <?php //echo "<pre>"; print_r($record);?>
			  
			  <?php $address1=$record['AddressLine1'] !=''?$record['AddressLine1']:'';
					$address2=$record['AddressLine2'] !=''?$record['AddressLine2']:'';
					$City=$record['City'] !=''?$record['City']:'';
					$State=$record['State'] !=''?$record['State']:'';
					$ZIP=$record['ZIP'] !=''?$record['ZIP']:'';
			  
			  ?>
			  <span> <?php echo $address1.$address2?>, 
			    <?php echo $City;?> 
			    <?php echo $State;?> 
			    <?php echo $ZIP;?></span>
			   <label id="user_business_card_phone" class="phone_number_edit">
				<?php if(strlen(trim($record['Number'])) == 8)
				       {
			           echo "".$record['AreaCode']."-".$record['Number'];
			           }
			          else
			           {
					       if($record['Number']!=""){
						     echo "".substr($record['Number'],0,3)."-".substr($record['Number'],3,10); }
					      
			            }
									
				?>
		    </label>  

  <div class="row">
              <div class="col-md-100 top-margin">
                <p class="business-card-profile-categories-custom" id="<?php echo $userdatalist[0]['ID'];?>"></p>
                   <div class="BusinessCard-Vendorskill">
				
				<?php   
				//echo $record['ProfileCategories'];
				//pr($profileCategories);die();
					$userProfileCategories = explode(',',$record['ProfileCategories']);
				    $cateNames=array(); 
				    $icon_skillset=array();
				    foreach($profileCategories as $cat_key=>$parent_cat)
				    {
						
					   if(in_array($parent_cat['ID'],$userProfileCategories))
					  {
						  //pr($parent_cat);
						  //pr($parent_cat['ChildCategories']);

								 if($parent_cat['ID']=="2" || $parent_cat['ID']=="3" || $parent_cat['ID']=="5" || $parent_cat['ID']=="6")
								  { 
									
									$cateNames[] = $parent_cat['Label'];
									 
								  }
								  
						  //get categories icons
						  foreach($parent_cat['ChildCategories'] as $iconkey=>$childcategory)
						  {
							  //echo $childcategory['ID'];
							     if(in_array($childcategory['ID'],$userProfileCategories)){
									 
									   $icon_skillset[] =$childcategory['business_icon']; 
								 }
							  
						  }
						  	  
								  
								  
					   }
					 
						
					}
				   $cateNames=implode(' ',$cateNames);
				  
				     
				?>   
			
                   <div><?php echo $cateNames;  ?></div>
                   <span data-original-title="Concrete" data-toggle="tooltip" title="">
				
				<?php 
			
				foreach($icon_skillset as $icon)
				{ 
				if($icon!=''){
				?>
                   <img width="30" height="30" src="<?php echo base_url()?>themes/default/assets/images/tradeimages/<?php echo $icon?>"></span><span data-original-title="Decks/Patios" data-toggle="tooltip" title="">
                  <?php }
				  } ?> 
               </div>	
              <?php if($userdatalist[0]['CustomLine'] !=false || $userdatalist[0]['CustomLine'] !=''){ ?>
				<p class="business-card-custom-line"><?php echo @$userdatalist[0]['CustomLine'] ?></p>
				<?php } ?>

		   <div class="BusinessCardIconCommon-Manager" style="display: block;">
		   
		   
		   <?php   
				//  pr($profileCategories);
				    $cateNames=array(); 
				    $icon_skillset=array();
				    foreach($profileCategories as $cat_key=>$parent_cat)
				    {
						
					   if(in_array($parent_cat['ID'],$userProfileCategories))
					  {
						  
								 if($parent_cat['ID']=="2" || $parent_cat['ID']=="3" || $parent_cat['ID']=="5" || $parent_cat['ID']=="6")
								  { 
									
									$cateNames[] = $parent_cat['Label'];
									 
								  }
								  
						  //get categories icons
						  foreach($parent_cat['ChildCategories'] as $iconkey=>$childcategory)
						  {
							  
							     if(in_array($childcategory['ID'],$userProfileCategories)){
									 
									   $icon_skillset[] =$childcategory['business_icon']; 
								 }
							  
						  }
						  	  
								  
								  
					   }
					 
						
					}
				   $cateNames=implode(' ',$cateNames);
				  
				     
				?>   
			
                   <div><?php echo $cateNames;  ?></div>
		 		   
			<?php
						//echo "<pre>";print_r($record);
							if($record['cardtype'] !='business'){
							$BusinessIcon = $record['businesstrade'];
							}else{
							 $BusinessIcon = $record['BusinessIcon'];
							}
							 
							//echo $BusinessIcon;
							//echo $record['prcID'];
							//echo $record['ProfileCategories'];
							$SkillName = '';
							$SkillName = $record['businessSkillName'];
							$SkillNameSet = explode(",",$SkillName);
							$SkillSet = explode(",",$BusinessIcon);
							/* $SkillSet = array_chunk($SkillSet,5);
							$SkillSet = $SkillSet[0]; */
							//pr($SkillSet);
							
							
							$SkillParentName = $record['SkillParentName'];
							

							$SkillParentSet = explode(",",$SkillParentName);
							$SkillID = $record['businesstradeID'];
							$SkillIDs = explode(",",$SkillID);
							$skillSetInArray=array();
							$skillSetCount=0;
							$skillSetInParentArray=array();
							$divadded=0;
							if(!empty($SkillParentSet)){
								$pi=0;
								
								foreach($SkillIDs as $set){
									if($SkillIDs[$pi]!=0){
										array_push($skillSetInParentArray,$set);
									}
									$pi++;
								}
								$SkillParentSet=$skillSetInParentArray;
							}
							
							if(isset($SkillSet)){
								$si=0;
								$SkillSets='';
								foreach($SkillSet as $Skills){ 
									if(in_array($Skills,$skillSetInArray)){
											$si++;
											continue;
									}
									if($skillSetCount<=4){
										array_push($skillSetInArray,$Skills);
										if($record['cardtype'] !='business'){
										if($SkillParentSet[$si]!=0){
											$skillSetCount++;
										?>
            <span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessPermanentTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
            <?php 
									 } 
									}
									
									else{ ?>
										
									 <span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessPermanentTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>	
										
										
								<?php 	}
									
							 	} 
										if($skillSetCount>=5){
											if(in_array($Skills,$skillSetInArray)){
												$si++;
												continue;
											}else{
												if($skillSetCount==5){
													if($divadded==0){  $divadded=1; ?>
            <div class="hiddenTradeDiv">
              <?php } }
					array_push($skillSetInArray,$Skills);
											?>
              <span style="display:none;" data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessTemporaryTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
              <?php $skillSetCount++; 
				}} 
				$si++;
				}
				}?>
            </div>
			
		   
		   </div>
                <p></p>
			
              </div>
            </div>
          </div>
		   </div>
		
          </td>
		  <td class="tdSocialicon" width="60">	   
          <div class="socialTableOuter">
			<ul class="socialtd">
			<li class="faceBookSqure" style="<?php if($record["Facebook"]=='')
			{ echo 'display:none'; } ?>">
			<a href="<?php echo social_link($record["Facebook"]);?>" target="_blank">
			<img src="<?php echo site_url('themes/default/assets/images/FacebookIcon.png')?>"></a>
			</li>
			
			<li class="twitterFa" style="<?php if($record["Twitter"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["Twitter"]);?>" target="_blank"><img src="<?php echo site_url('themes/default/assets/images/TwitterIcon.png')?>"></a></li>
			
			<li class="globeFa" style="<?php if($record["Website"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["Website"]);?>" target="_blank"><img src="<?php echo site_url('themes/default/assets/images/globe.png')?>"></a></li>
			
			<li class="googlePlus" style="<?php if($record["GooglePlus"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["GooglePlus"]);?>"target="_blank"><img src="<?php echo site_url('themes/default/assets/images/GooglePlusIcon.png')?>"></a></li>
			
			<li class="linkSqure" style="<?php if($record["LinkedIn"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["LinkedIn"]);?>" target="_blank"><img src="<?php echo site_url('themes/default/assets/images/linkedin_ico.png')?>"></a></li>
			</ul>
			</div>
			</td>
		  <td width="170">
		  
		  <ul class="option-menu jobcapper-actions" role="menu">
                <?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll  ) { ?>
                <li class="jobcapper-discard"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-discard-business" onclick="DisCard('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');"  ><?php ///echo $record['BusinessCardNetworkID'];?>Discard</a></li>
                <?php }else { 
				//echo "<pre>";print_r($record);
				
				?>
                <li class="jobcapper-keep-card"><a href="javascript:void(0)" class="" onclick="KeepCard('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');" id="<?php echo $record['ProfileID'];?>-keepcard-business" >Keep Card</a></li>
                <?php }
				if( $record['cardtype']=='user'){
						$checkFriend = checkFriendList($record['BusinessCardUserID'],$this->session->userdata('user_id'));
						if($checkFriend['ID']!=""){
							if($checkFriend['Status']==FRIENDSHIP_PENDING){ ?>
                <li class="jobcapper-handshake"> 
                  <!--<a href="javascript:void(0)" onclick="ShowWaitingMessage('<?php //echo $record['BusinessCardUserID'];?>','handshake')"  id="<?php //echo $record['BusinessCardUserID'];?>-send-handshake" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Handshake Sent</a>--> 
                  <a href="javascript:void(0)">Handshake Sent</a> </li>
                <?php }elseif($checkFriend['Status']==FRIENDSHIP_REJECT){ ?>
                <li class="jobcapper-rejected"><a href="javascript:void(0)" class=""  >Rejected</a></li>
                <?php }else {		?>
                <li class="jobcapper-break"><a href="javascript:void(0)" class="" id="<?php echo $record['BusinessCardUserID'];?>-breakHandshake" onclick="BreakHandshake('<?php echo $record['BusinessCardUserID'];?>');" >Break</a></li>
                <?php } }else {?>
                <li class="jobcapper-send-handshake"><a href="javascript:void(0)" class="" id="<?php echo $record['BusinessCardUserID'];?>-SendHandshake" onclick="SendHandshake('<?php echo $record['BusinessCardUserID'];?>');">Send Handshake</a></li>
                <?php }
				}
					if (in_array($this->session->userdata('CompanyID'), $companyIds)  && $record['cardtype']=='user') {
					if($record['KeyStatus'] == KEY_STATUS_PENDING){ ?>
                <li class="jobcapper-key-awaiting"><a href="javascript:void(0)" onclick="ShowWaitingMessage('<?php echo $record['BusinessCardUserID'];?>','key-request')"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="btn-small-black key-awaiting" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Key Awaiting</a></li>
                <?php }elseif($record['KeyStatus'] == KEY_STATUS_APPROVE){
							if(check_privileges('business-card-change-key')==true){ ?>
                <li class="jobcapper-change-key"><a href="javascript:void(0)" onclick="ChangeKey('<?php echo $record['BusinessCardUserID'];?>','<?php echo $record['CompanyKeyID'];?>')"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Change Key</a></li>
                <?php } }elseif($record['KeyStatus'] == KEY_STATUS_REJECT){ ?>
                <li class="jobcapper-rejected"><a href="javascript:void(0)"   id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Rejected</a></li>
                <?php }else {
				if(check_privileges('business-card-give-key')==true){
								 ?>
                <li class="jobcapper-give-key"><a href="javascript:void(0)" onclick="GiveKey(<?php echo $record['BusinessCardUserID'];?>)"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Give Key</a></li>
                <?php }} 
						
						}?>
                <?php 
						if($checkFriend['Status']==FRIENDSHIP_APPROVE){ ?>
                <li class="jobcapper-message"><a href="javascript:void(0)" onmousedown="FreiChat.create_chat_window_mesg('<?php echo $record['Username'];?>','<?php echo $record['BusinessCardUserID'];?>')" class="freichat_userlist" onmouseover="FreiChat.show_profilelink(<?php echo $record['BusinessCardUserID'];?>)" onmouseout="FreiChat.hide_profilelink(<?php echo $record['BusinessCardUserID'];?>)">Message</a></li>
                <?php }  } 
							
						
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll && $record['isFavorite']==BUSINESS_CARD_FAVORITE  ) { 
							?>
                <li class="jobcapper-unfavorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-unfavorite-bussiness" onclick="UnFavorite('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');" >Unfavorite</a></li>
                <?php }else {?>
                <li class="jobcapper-favorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-favorite-bussiness" onclick="Favorite('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');" >Favorite</a></li>
                <?php } ?>
				<?php if($record['cardtype']=='user'){?>
                <li class="jobcapper-more"><a href="<?php echo site_url('profile/view/'.$record['BusinessCardUserID']);?>" class=""> View Profile</a></li>
				
				<?php } else {?>
				 <li class="jobcapper-more"><a href="<?php echo site_url('profile/lead/'.$record['BusinessCardUserID']);?>" class=""> View Profile</a></li>
				<?php } ?>
              </ul>
		  
		</td>
		
          
          </tr>
		  
       </table>
	   
	
  </td>
        <?php 
		if(($fi+1)%2==0){
		echo '</tr><tr>';
		}
		
				$fi++;
				} 
				} } ?>
				</tr>
				</tbody>
      </table>