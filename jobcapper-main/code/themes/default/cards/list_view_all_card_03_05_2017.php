<table id="allBusinessCards" class="card_views desktop_table" cellpadding="0" cellspacing="0" border="0" width="100%">
        <thead>
          <th style="width:0%;display:none;">compare</th>
          <th style="width:0%;">Favorite</th>
          <th style="width:15%;">Name</th>
          <th style="width:5%;">Role</th>
          <th style="width:40%;">Skill Set</th>
          <th style="width:5%;">View</th>
          <th style="width:10%;">ACTION</th>
          <th style="width:10%;"></th>
        </thead>
		<tbody>
        <?php 
				if(check_privileges('business-cards')==true){ 
					//echo "<pre>";print_r($cardRecordsAll);die;
					if(isset($cardRecordsAll) && $cardRecordsAll!="") {
						$fi=0;
						foreach($cardRecordsAll as $record){
						?>
		
        <tr>
          <td align="center" id="bussiness_<?php echo $record['ProfileID']?>" class="business_favorite_<?php echo $fi?>" style="display:none;"><input type="checkbox" class="business_card_compare" id="business_favorite_<?php echo $fi?>_check"/>
            <input type="hidden" class="profileOpenNextTab" value="<?php echo $record['BusinessCardUserID'];?>"/></td>
          <?php ($record['isFavorite']==0)?$isFavoriteImage='fav_filter.png':$isFavoriteImage='fav_active.png';
						($record['isFavorite']==0)?$isFavoriteImageTYpe='Un':$isFavoriteImageTYpe='fav';
					  ?>
          <td align="center" id="fav_td_<?php echo $record['ProfileID'];?>"><img onclick="setFavUnFavorite(this)" data-id="<?php echo $record['ProfileID'];?>" data-type="<?php echo $isFavoriteImageTYpe?>" src="<?php echo SITE_THEME;?>default/cards/images/<?php echo $isFavoriteImage?>" alt="" /></td>
          <td class="business_card_common business_favorite_<?php echo $fi?>" id="bussiness_<?php echo $record['ProfileID']?>"><?php echo $record['FirstName']." ".$record['LastName'] ;?></td>
          <td><?php
							$SkillName = $record['SkillName'];
							$SkillSet = explode(",",$SkillName);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							$SkillID = $record['SkillID'];
							$SkillIDs = explode(",",$SkillID);
							$skillSetInParentArray=array();
							if(!empty($SkillParentSet)){
								$pi=0;
								
								foreach($SkillIDs as $set){
									if($SkillIDs[$pi]==0){
										array_push($skillSetInParentArray,$set);
									}
									$pi++;
								}
								$SkillParentSet=$skillSetInParentArray;
							}
							
							if(isset($SkillSet)){
								$si=0;
								$SkillSets='';
								$SkillNameArray=array();
								$found=0;
								foreach($SkillSet as $Skills){ 
									if($SkillIDs[$si]==0){
										if($found==0 && ($Skills=='Manager' || $Skills=='Materials Vendor' || $Skills=='Sales Person' || $Skills=='Contractor' || $Skills=='Installer')){
											if($Skills=='Manager'){
												$SkillSets='<div class="cardsCheckboxFilterCommon">M</div>';
											}else if($Skills=='Materials Vendor'){
												$SkillSets='<div class="cardsCheckboxFilterCommon">V</div>';
											}else if($Skills=='Sales Person'){
												$SkillSets='<div class="cardsCheckboxFilterCommon">S</div>';
											}else if($Skills=='Contractor'){
												$SkillSets='<div class="cardsCheckboxFilterCommon">C</div>';
											}else if($Skills=='Installer'){
												$SkillSets='<div class="cardsCheckboxFilterCommon">I</div>';
											}
											$found=1;
										}
										if(($Skills=='Manager' || $Skills=='Materials Vendor' || $Skills=='Sales Person' || $Skills=='Contractor' || $Skills=='Installer')){
											array_push($SkillNameArray,$Skills);
										}
									}
									$si++;
								}?>
            <span data-original-title="<?php echo implode(",",$SkillNameArray)?>" data-toggle="tooltip" title=""> <?php echo $SkillSets;?> </span>
            <?php }?></td>
          <td class="text-success business_card_common business_favorite_<?php echo $fi?>" id="bussiness_<?php echo $record['ProfileID']?>"><?php
						
							if($record['cardtype'] !='business'){
							$BusinessIcon = $record['businesstrade'];
							}else{
							 $BusinessIcon = $record['BusinessIcon'];
							}
							//$BusinessIcon = $record['BusinessIcon'];
							$SkillName = '';
							$SkillName = $record['businessSkillName'];
							$SkillNameSet = explode(",",$SkillName);
							$SkillSet = explode(",",$BusinessIcon);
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
										if($SkillParentSet[$si]!=0){
											if($record['cardtype'] !='business'){ 
											$skillSetCount++;
										?>
            <span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessPermanentTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
            <?php 
										} }else{ ?>
										
									 <span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessPermanentTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>	
										
									<?php }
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
              <?php $skillSetCount++; }} 
									$si++;
								}
									?>
            </div>
            <?php }?></td>
          <td class="text-success business_card_commonpop" id="bussinesspop_<?php echo $record['ProfileID']?>"><button>pop</button></td>
          <td><div class="btn-group pre-wrap-btn">
              <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown"> Action <span class="caret"></span> </button>
              <ul class="dropdown-menu jobcapper-actions" role="menu">
                <?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll  ) { ?>
                <li class="jobcapper-discard"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-discard" onclick="DisCard('<?php echo $record['ProfileID'];?>',this);"  >Discard</a></li>
                <?php }else { ?>
                <li class="jobcapper-keep-card"><a href="javascript:void(0)" class="" onclick="KeepCard('<?php echo $record['ProfileID'];?>',this);" id="<?php echo $record['ProfileID'];?>-keepcard" >Keep Card</a></li>
                <?php }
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
					if (in_array($this->session->userdata('CompanyID'), $companyIds)) {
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
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll && $record['isFavorite']==BUSINESS_CARD_FAVORITE  ) { ?>
                <li class="jobcapper-unfavorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-unfavorite" onclick="UnFavorite('<?php echo $record['ProfileID'];?>');" >Unfavorite</a></li>
                <?php }else {?>
                <li class="jobcapper-favorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-favorite" onclick="Favorite('<?php echo $record['ProfileID'];?>');" >Favorite</a></li>
                <?php } ?>
                <li class="jobcapper-more"><a href="<?php echo site_url('profile/view/'.$record['BusinessCardUserID']);?>" class=""> View Profile</a></li>
              </ul>
            </div></td>
          <td class="iconcardtd"><?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll  ) { ?>
            <img class="iconcard_Keep_Card_<?php echo $record['ProfileID']?>" src="<?php echo base_url()?>themes/default/assets/images/Keep_Card.png" title="Keep Card"/>
            <?php }else { ?>
            <?php }
						$checkFriend = checkFriendList($record['BusinessCardUserID'],$this->session->userdata('user_id'));
						if($checkFriend['ID']!=""){
							if($checkFriend['Status']==FRIENDSHIP_APPROVE){ ?>
            <img class="iconcard_sent_handshake_<?php echo $record['ProfileID']?>" src="<?php echo base_url()?>themes/default/assets/images/sent_handshake.png" title="Sent Handshake"/>
            <?php }elseif($checkFriend['Status']==FRIENDSHIP_REJECT){ ?>
            <?php }else {		?>
            <?php } }else {?>
            <?php }
					if($record['KeyStatus'] == KEY_STATUS_PENDING){ ?>
            <?php }elseif($record['KeyStatus'] == KEY_STATUS_APPROVE){
							if(check_privileges('business-card-change-key')==true){ ?>
            <img class="iconcard_Give_Key_<?php echo $record['ProfileID']?>" src="<?php echo base_url()?>themes/default/assets/images/Give_Key.png" title="Give Key"/>
            <?php } }elseif($record['KeyStatus'] == KEY_STATUS_REJECT){ ?>
            <?php }else {
							if(check_privileges('business-card-give-key')==true){ ?>
            <?php if($AvailableKey==''){ ?>
            <?php }else { ?>
            <?php } } } ?>
            <?php 
						if($checkFriend['Status']==FRIENDSHIP_APPROVE){ ?>
            <?php }  } ?></td>
        </tr>
		
        <?php 
				$fi++;
				} 
				} } ?>
				</tbody>
      </table>