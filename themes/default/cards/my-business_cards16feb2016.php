<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/skill-tab.css">
<script src="<?php echo SITE_THEME;?>default/assets/wizard-plugin/bootstrap/js/bootstrap.min.js"></script>

<?php include 'cardJS.php';?>

<?php 
$showSearchForm = 0;
if(isset($_GET['submit']) && $_GET['submit']!=""){
	$showSearchForm = true;
}
$showSearchFormBottom = 0;
if(isset($_GET['submitBottom']) && $_GET['submitBottom']!=""){
	$showSearchFormBottom = true;
}
?>	

<script type="text/javascript">
	$(function(){
		$('#myBussinessCard').hide();
		var showSearch = '<?php echo $showSearchForm;?>';
		if(showSearch==1){
			$( "#SearchFormArea" ).show();
			$( ".advance-search" ).hide();
		}else{
			$( "#SearchFormArea" ).hide(); 
		}
		$( "#SearchFormShow, .shprc" ).click(function() {
			$('#myBussinessCard').hide();
			$( "#SearchFormArea" ).slideToggle( "slow" );
				$( ".advance-search" ).slideToggle("slow" );
		});
		$( "#SearchFormHide, .shprc,.SearchCancel" ).click(function() {
			$( "#SearchFormArea" ).slideToggle( "slow" );
			if(showSearch==0){
				$( ".advance-search" ).slideToggle("slow" );
			}else{
				$( ".advance-search" ).slideDown();
			}		
		});
		
		//Bottom Search Form 
		
		var showSearchBottom = '<?php echo $showSearchFormBottom;?>';
		if(showSearchBottom==1){
			$( "#SearchFormAreaBottom" ).show();
			$( ".advance-search-bottom" ).hide();
		}else{
			$( "#SearchFormAreaBottom" ).hide(); 
		}
		
		$( "#SearchFormShowBottom" ).click(function() {
			
			$( "#SearchFormAreaBottom" ).slideToggle( "slow" );
				$( ".advance-search-bottom" ).slideToggle("slow" );
	$('html,body').animate({
						scrollTop: $("#SearchFormBottom").offset().top},
						'slow');
		});
		
		$( "#SearchFormHideBottom, .shprc,.SearchCancelBottom" ).click(function() {
			$( "#SearchFormAreaBottom" ).slideToggle( "slow" );	
			if(showSearchBottom==0){
				$( ".advance-search-bottom" ).slideToggle("slow" );				
			}else{
				$( ".advance-search-bottom" ).slideDown();
			}
		});
		//End Search Bottom Form
		
		//checkbox section
		$('#card_type_material_vendor').on('change', function(e){
			if($(this).prop('checked'))
			{
				$('#hidden_material_vendor').val(1);
				$("#CardsSearchForm").submit();
			} else {
				$('#hidden_material_vendor').val(0);
				$("#CardsSearchForm").submit();
			}
		});
		
		$('#card_type_sales_person').on('change', function(e){
			if($(this).prop('checked'))
			{
				$('#hidden_sales_person').val(1);
				$("#CardsSearchForm").submit();
			} else {
				$('#hidden_sales_person').val(0);
				$("#CardsSearchForm").submit();
			}
		});
		
		$('#card_type_manager').on('change', function(e){
			if($(this).prop('checked'))
			{
				$('#hidden_manager').val(1);
				$("#CardsSearchForm").submit();
			} else {
				$('#hidden_manager').val(0);
				$("#CardsSearchForm").submit();
			}
		});
		
		$('#card_type_contractor').on('change', function(e){
			if($(this).prop('checked'))
			{
				$('#hidden_contractor').val(1);
				$("#CardsSearchForm").submit();
			} else {
				$('#hidden_contractor').val(0);
				$("#CardsSearchForm").submit();
			}
		});
		
		$('#card_type_installer').on('change', function(e){
			if($(this).prop('checked'))
			{
				$('#hidden_installer').val(1);
				$("#CardsSearchForm").submit();
			} else {
				$('#hidden_installer').val(0);
				$("#CardsSearchForm").submit();
			}
		});
		
		
		var hidden_material_vendor='<?php echo $_GET['hidden_material_vendor']?>';
		if(hidden_material_vendor==0 && hidden_material_vendor!=''){
			$('#card_type_material_vendor').prop('checked',false);
			$('#hidden_material_vendor').val(hidden_material_vendor);
		}
		
		
		var hidden_sales_person='<?php echo $_GET['hidden_sales_person']?>';
		if(hidden_sales_person==0 && hidden_sales_person!=''){
			$('#card_type_sales_person').prop('checked',false);
			$('#hidden_sales_person').val(hidden_material_vendor);
		}
		
		
		var hidden_manager='<?php echo $_GET['hidden_manager']?>';
		if(hidden_manager==0 && hidden_manager!=''){
			$('#card_type_manager').prop('checked',false);
			$('#hidden_manager').val(hidden_manager);
		}
		
		var hidden_contractor='<?php echo $_GET['hidden_contractor']?>';
		if(hidden_contractor==0 && hidden_contractor!=''){
			$('#card_type_contractor').prop('checked',false);
			$('#hidden_contractor').val(hidden_contractor);
		}
		
		var hidden_installer='<?php echo $_GET['hidden_installer']?>';
		if(hidden_installer==0 && hidden_installer!=''){
			$('#card_type_installer').prop('checked',false);
			$('#hidden_installer').val(hidden_installer);
		}
		
		
		});
		
		
		 
	function deleteItem() {
		if (confirm("Are you sure you want to delete this business card?")) {
		return true;
		}
		return false;
	}	
	
	//setFavorite and unfavorite
	function setFavUnFavorite(th){
		var type=$(th).attr('data-type');
		if(type=='Un'){
			Favorite($(th).data('id'));
			
		}else{
			UnFavorite($(th).data('id'));
			
		}
	}

		</script>

<div class="maintopbg jobbg1">	
<div class="container text-center">
<div class="page-name-display"><h2>Business <strong>Cards</strong></h2></div>
</div>
</div>
		
<div class="card_list_container">
<?php if($this->session->flashdata('message')){ ?><div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div><?php } ?>
	<div class="upper_btns_cards">
	  <a href="javascript:void(0);" name="SearchFormShow" id="SearchFormShow">Advanced Search</a>
	</div>
	<div class="custom-change-width">
		 <div class="add_deletepaging row col-md-100 postnRelatve">
			<?php include 'searchform.php';?>
		</div>
	</div>
	
	<!--Business card checkboxes-->
	<div class="outerOfpgintn">
      <div class="check_filters">
        <form class="zpeopleform" method="get" action="" id="CardsSearchForm" name="CardsSearchForm">
              <div class="check_filter_sub">
          <input type="checkbox" class="check_people" checked="checked" id="card_type_material_vendor" name="card_type_material_vendor"><div class="cardsCheckboxFilterCommon">V</div>        
		  <input type="hidden" value="1" id="hidden_material_vendor" name="hidden_material_vendor"/>
          
          </div>
              <div class="check_filter_sub">
          <input type="checkbox" class="check_people" checked="checked" id="card_type_sales_person" name="card_type_sales_person">
          <div class="cardsCheckboxFilterCommon">S</div><input type="hidden" value="1" id="hidden_sales_person" name="hidden_sales_person">
          
          </div>
              <div class="check_filter_sub">
          <input type="checkbox" class="check_people" checked="checked" id="card_type_manager" name="card_type_manager">
          <div class="cardsCheckboxFilterCommon">M</div><input type="hidden" value="1" id="hidden_manager" name="hidden_manager">
          
          </div>
              <div class="check_filter_sub">
				<input type="checkbox" class="check_people" checked="checked" id="card_type_contractor" name="card_type_contractor">
				<div class="cardsCheckboxFilterCommon">C</div><input type="hidden" value="1" id="hidden_contractor" name="hidden_contractor">
          
          </div>
		  <div class="check_filter_sub">
				<input type="checkbox" class="check_people" checked="checked" id="card_type_installer" name="card_type_contractor">
				<div class="cardsCheckboxFilterCommon">I</div><input type="hidden" value="1" id="hidden_installer" name="hidden_installer">
          
          </div>
		  
              
                  </form>
      </div>
      
    </div>
	
	<!--tabs-->
	<div id="tabs">
		<ul class="nav nav-tabs ProfileNavTabs">
			<li class="active"><a data-toggle="tab" href="#all">Busness Card List</a></li>
			<li class=""><a data-toggle="tab" href="#my_card">My Cards</a></li>
			<li class=""><a data-toggle="tab" href="#my_favorite">My Favorites</a></li>
			
		</ul>
	</div>
	<div class="tab-content">
	 <div id="all" class="tab-pane active">
		  <table class="card_views" cellpadding="0" cellspacing="0" border="0" width="100%">
			<tr>
			   <th style="width:0%;display:none;">compare</th>
<th style="width:0%;">Favorite</th>
<th style="width:15%;">Name</th>
<th style="width:5%;">Category</th>
<th style="width:40%;">Skill Set</th>
<th style="width:5%;">View</th>
<th style="width:10%;">ACTION</th>
<th style="width:10%;">ICON</th>
			</tr>
			<?php 
				if(check_privileges('business-cards')==true){ 
					if(isset($cardRecordsAll) && $cardRecordsAll!="") {
						$fi=0;
						foreach($cardRecordsAll as $record){ 
						?>
					<tr>
					  <td align="center" id="bussiness_<?php echo $record['ProfileID']?>" class="business_favorite_<?php echo $fi?>" style="display:none;">
					  <input type="checkbox" class="business_card_compare" id="business_favorite_<?php echo $fi?>_check"/>
					  <input type="hidden" class="profileOpenNextTab" value="<?php echo $record['BusinessCardUserID'];?>"/>
					  </td>
					  <?php ($record['isFavorite']==0)?$isFavoriteImage='fav_filter.png':$isFavoriteImage='fav_active.png';
						($record['isFavorite']==0)?$isFavoriteImageTYpe='Un':$isFavoriteImageTYpe='fav';
					  ?>
					  <td align="center" id="fav_td_<?php echo $record['ProfileID'];?>">
						<img onclick="setFavUnFavorite(this)" data-id="<?php echo $record['ProfileID'];?>" data-type="<?php echo $isFavoriteImageTYpe?>" src="<?php echo SITE_THEME;?>default/cards/images/<?php echo $isFavoriteImage?>" alt="" /></td>
					  <td class="business_card_common business_favorite_<?php echo $fi?>" id="bussiness_<?php echo $record['ProfileID']?>"><?php echo $record['FirstName']." ".$record['LastName'] ;?></td>
					   <td>
						
						<?php
							$SkillName = $record['SkillName'];
							$SkillSet = explode(",",$SkillName);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							if(isset($SkillSet)){
								$si=0;
								$SkillSets='';
								$SkillNameArray=array();
								$found=0;
								foreach($SkillSet as $Skills){ 
									if($SkillParentSet[$si]==0){
										if($found==0){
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
										array_push($SkillNameArray,$Skills);
									}
									$si++;
								}?>
							<span data-original-title="<?php echo implode(",",$SkillNameArray)?>" data-toggle="tooltip" title="">		<?php echo $SkillSets;?>
							</span>
							<?php }?>
							
					  </td>
					  <td class="text-success business_card_common business_favorite_<?php echo $fi?>" id="bussiness_<?php echo $record['ProfileID']?>">
						<?php
							$BusinessIcon = $record['BusinessIcon'];
							$SkillName = '';
							$SkillName = $record['SkillName'];
							$SkillNameSet = explode(",",$SkillName);
							$SkillSet = explode(",",$BusinessIcon);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							if(isset($SkillSet)){
								$si=0;
								$SkillSets='';
								foreach($SkillSet as $Skills){ 
									if($SkillParentSet[$si]!=0){ ?>
										<span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="">
										<?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?>
										</span>
									<?php }
									$si++;
								}?>
								
									
									
							<?php }?>
					  </td>
					  <td class="text-success business_card_commonpop" id="bussinesspop_<?php echo $record['ProfileID']?>">
						<button>pop</button>
					  </td>
					  <td>
						<div class="btn-group pre-wrap-btn">
						<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
							Action <span class="caret"></span>
						</button>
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
								<li class="jobcapper-handshake"><a href="javascript:void(0)" onclick="ShowWaitingMessage('<?php echo $record['BusinessCardUserID'];?>','handshake')"  id="<?php echo $record['BusinessCardUserID'];?>-send-handshake" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Handshake Sent</a></li>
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
								if($AvailableKey==''){ ?>
								<li class="jobcapper-give-key"><a href="javascript:void(0)" onclick="nokeys(<?php echo $record['BusinessCardUserID'];?>,'<?php echo $AvailableKey;?>')"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Give Key</a></li>
							<?php }else { ?>
								<li class="jobcapper-give-key"><a href="javascript:void(0)" onclick="GiveKey(<?php echo $record['BusinessCardUserID'];?>)"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Give Key</a></li>
						<?php } } }
							}
						
						?>	
						<?php 
						if($checkFriend['Status']==FRIENDSHIP_APPROVE){ ?>
							<li class="jobcapper-message"><a href="javascript:void(0)" class="" onmousedown="FreiChat.create_chat_window_mesg('<?php echo $record['Username'];?>','<?php echo $record['BusinessCardUserID'];?>')" class="freichat_userlist" onmouseover="FreiChat.show_profilelink(<?php echo $record['BusinessCardUserID'];?>)" onmouseout="FreiChat.hide_profilelink(<?php echo $record['BusinessCardUserID'];?>)">Message</a></li>
						<?php }  } 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll && $record['isFavorite']==BUSINESS_CARD_FAVORITE  ) { ?>
								<li class="jobcapper-unfavorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-favorite" onclick="UnFavorite('<?php echo $record['ProfileID'];?>');" >Unfavorite</a></li>
							<?php }else {?>
								<li class="jobcapper-favorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-favorite" onclick="Favorite('<?php echo $record['ProfileID'];?>');" >Favorite</a></li>	
							<?php } ?>
							<li class="jobcapper-more"><a href="<?php echo site_url('profile/view/'.$record['BusinessCardUserID']);?>" class=""> View Profile</a></li>
						 </ul>
						 </div>
					  </td>
					  <td class="iconcardtd">
						<?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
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
							
						<?php }  } ?>
							
						
				 </td>
					</tr>
				<?php 
				$fi++;
				} 
				} else { ?>
				<tr> <td colspan="4"><b>No record found</b></td></tr>
				<?php } } ?>
		  </table>
		</div>
	  <div id="my_card" class="tab-pane">
		  <table class="card_views" cellpadding="0" cellspacing="0" border="0" width="100%">
			<tr>
			   <th style="width:0%;display:none;">compare</th>
<th style="width:0%;">Favorite</th>
<th style="width:15%;">Name</th>
<th style="width:5%;">Category</th>
<th style="width:40%;">Skill Set</th>
<th style="width:5%;">View</th>
<th style="width:10%;">ACTION</th>
<th style="width:10%;">ICON</th>
			</tr>
			<?php 
				if(check_privileges('business-cards')==true){ 
					if(isset($cardRecords) && $cardRecords!="") {
						$bc=0;
						foreach($cardRecords as $record){ 
						?>
					<tr>
					  <td align="center" id="bussiness_<?php echo $record['ProfileID']?>" class="business_card_<?php echo $bc?>" style="display:none;">
					  <input type="checkbox" class="business_card_compare" id="business_card_<?php echo $bc?>_check"/>
					  <input type="hidden" class="profileOpenNextTab" value="<?php echo $record['BusinessCardUserID'];?>"/>
					  </td>
					  <?php ($record['isFavorite']==0)?$isFavoriteImage='fav_filter.png':$isFavoriteImage='fav_active.png';
						($record['isFavorite']==0)?$isFavoriteImageTYpe='Un':$isFavoriteImageTYpe='fav';
					  ?>
					  <td align="center" id="fav_td_<?php echo $record['ProfileID'];?>">
						<img onclick="setFavUnFavorite(this)" data-id="<?php echo $record['ProfileID'];?>" data-type="<?php echo $isFavoriteImageTYpe?>" src="<?php echo SITE_THEME;?>default/cards/images/<?php echo $isFavoriteImage?>" alt="" /></td>
					  <td class="business_card_common business_card_<?php echo $bc?>" id="bussiness_<?php echo $record['ProfileID']?>"><?php echo $record['FirstName']." ".$record['LastName'] ;?></td>
					  <td>
						
						<?php
							$SkillName = $record['SkillName'];
							$SkillSet = explode(",",$SkillName);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							if(isset($SkillSet)){
								$si=0;
								$SkillSets='';
								$SkillNameArray=array();
								$found=0;
								foreach($SkillSet as $Skills){ 
									if($SkillParentSet[$si]==0){
										if($found==0){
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
										array_push($SkillNameArray,$Skills);
									}
									$si++;
								}?>
							<span data-original-title="<?php echo implode(",",$SkillNameArray)?>" data-toggle="tooltip" title="">		<?php echo $SkillSets;?>
							</span>
							<?php }?>
							
					  </td>
					  <td class="text-success business_card_common business_card_<?php echo $bc?>" id="bussiness_<?php echo $record['ProfileID']?>">
						<?php
							$BusinessIcon = $record['BusinessIcon'];
							$SkillName = '';
							$SkillName = $record['SkillName'];
							$SkillNameSet = explode(",",$SkillName);
							$SkillSet = explode(",",$BusinessIcon);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							if(isset($SkillSet)){
								$si=0;
								$SkillSets='';
								foreach($SkillSet as $Skills){ 
									if($SkillParentSet[$si]!=0){ ?>
										<span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="">
										<?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?>
										</span>
									<?php }
									$si++;
								}?>
								
									
									
							<?php }?>
							
					  </td>
					  <td class="text-success business_card_commonpop" id="bussinesspop_<?php echo $record['ProfileID']?>">
						<button>pop</button>
					  </td>
					  <td>
						<div class="btn-group pre-wrap-btn">
						<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
							Action <span class="caret"></span>
						</button>
						<ul class="dropdown-menu jobcapper-actions" role="menu">
						<?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll  ) { ?>
								<li class="jobcapper-discard"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-discard" class='<?php echo $record['ProfileID'];?>-common-discard' onclick="DisCard('<?php echo $record['ProfileID'];?>');"  >Discard</a></li>
						<?php }else { ?>			
								<li class="jobcapper-keep-card"><a href="javascript:void(0)" class="" onclick="KeepCard('<?php echo $record['ProfileID'];?>');" id="<?php echo $record['ProfileID'];?>-keepcard" class='<?php echo $record['ProfileID'];?>-common-keepcard'>Keep Card</a></li>
						<?php }
						$checkFriend = checkFriendList($record['BusinessCardUserID'],$this->session->userdata('user_id'));
						if($checkFriend['ID']!=""){
							if($checkFriend['Status']==FRIENDSHIP_PENDING){ ?>
								<li class="jobcapper-handshake"><a href="javascript:void(0)" onclick="ShowWaitingMessage('<?php echo $record['BusinessCardUserID'];?>','handshake')"  id="<?php echo $record['BusinessCardUserID'];?>-send-handshake" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Handshake Sent</a></li>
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
								if($AvailableKey==''){ ?>
								<li class="jobcapper-give-key"><a href="javascript:void(0)" onclick="nokeys(<?php echo $record['BusinessCardUserID'];?>,'<?php echo $AvailableKey;?>')"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Give Key</a></li>
							<?php }else { ?>
								<li class="jobcapper-give-key"><a href="javascript:void(0)" onclick="GiveKey(<?php echo $record['BusinessCardUserID'];?>)"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Give Key</a></li>
						<?php } } } 
						}
						
						?>	
						<?php 
						if($checkFriend['Status']==FRIENDSHIP_APPROVE){ ?>
							<li class="jobcapper-message"><a href="javascript:void(0)" class="" onmousedown="FreiChat.create_chat_window_mesg('<?php echo $record['Username'];?>','<?php echo $record['BusinessCardUserID'];?>')" class="freichat_userlist" onmouseover="FreiChat.show_profilelink(<?php echo $record['BusinessCardUserID'];?>)" onmouseout="FreiChat.hide_profilelink(<?php echo $record['BusinessCardUserID'];?>)">Message</a></li>
						<?php }  } 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll && $record['isFavorite']==BUSINESS_CARD_FAVORITE  ) { ?>
								<li class="jobcapper-unfavorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-favorite" onclick="UnFavorite('<?php echo $record['ProfileID'];?>');" >Unfavorite</a></li>
							<?php }else {?>
								<li class="jobcapper-favorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-favorite" onclick="Favorite('<?php echo $record['ProfileID'];?>');" >Favorite</a></li>	
							<?php } ?>
							<li class="jobcapper-more"><a href="<?php echo site_url('profile/view/'.$record['BusinessCardUserID']);?>" class=""> View Profile</a></li>
						 </ul>
						 </div>
					  </td>
					  <td class="iconcardtd">
						<?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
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
							
						<?php }  } ?>
							
						
				 </td>
					</tr>
				<?php 
				$bc++;
				} }else { ?>
				<tr> <td colspan="4"><b>No record found</b></td></tr>
				<?php } } ?>
		  </table>
		</div>
		
		<div id="my_favorite" class="tab-pane">
		  <table class="card_views" cellpadding="0" cellspacing="0" border="0" width="100%">
			<tr>
			   <th style="width:0%;display:none;">compare</th>
<th style="width:0%;">Favorite</th>
<th style="width:15%;">Name</th>
<th style="width:5%;">Category</th>
<th style="width:40%;">Skill Set</th>
<th style="width:5%;">View</th>
<th style="width:10%;">ACTION</th>
<th style="width:10%;">ICON</th>
			</tr>
			<?php 
				if(check_privileges('business-cards')==true){ 
					if(isset($cardRecordsFavurite) && $cardRecordsFavurite!="") {
						$fi=0;
						foreach($cardRecordsFavurite as $record){ 
						?>
					<tr>
					  <td align="center" id="bussiness_<?php echo $record['ProfileID']?>" class="business_favorite_<?php echo $fi?>" style="display:none;">
					  <input type="checkbox" class="business_card_compare" id="business_favorite_<?php echo $fi?>_check"/>
					  <input type="hidden" class="profileOpenNextTab" value="<?php echo $record['BusinessCardUserID'];?>"/>
					  </td>
					  <?php ($record['isFavorite']==0)?$isFavoriteImage='fav_filter.png':$isFavoriteImage='fav_active.png';
						($record['isFavorite']==0)?$isFavoriteImageTYpe='Un':$isFavoriteImageTYpe='fav';
					  ?>
					  <td align="center" id="fav_td_<?php echo $record['ProfileID'];?>">
						<img onclick="setFavUnFavorite(this)" data-id="<?php echo $record['ProfileID'];?>" data-type="<?php echo $isFavoriteImageTYpe?>" src="<?php echo SITE_THEME;?>default/cards/images/<?php echo $isFavoriteImage?>" alt="" /></td>
					  <td class="business_card_common business_favorite_<?php echo $fi?>" id="bussiness_<?php echo $record['ProfileID']?>"><?php echo $record['FirstName']." ".$record['LastName'] ;?></td>
					  <td>
						
						<?php
							$SkillName = $record['SkillName'];
							$SkillSet = explode(",",$SkillName);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							if(isset($SkillSet)){
								$si=0;
								$SkillSets='';
								$SkillNameArray=array();
								$found=0;
								foreach($SkillSet as $Skills){ 
									if($SkillParentSet[$si]==0){
										if($found==0){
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
										array_push($SkillNameArray,$Skills);
									}
									$si++;
								}?>
							<span data-original-title="<?php echo implode(",",$SkillNameArray)?>" data-toggle="tooltip" title="">		<?php echo $SkillSets;?>
							</span>
							<?php }?>
							
					  </td>
					  <td class="text-success business_card_common business_favorite_<?php echo $fi?>" id="bussiness_<?php echo $record['ProfileID']?>">
						<?php
							$BusinessIcon = $record['BusinessIcon'];
							$SkillName = '';
							$SkillName = $record['SkillName'];
							$SkillNameSet = explode(",",$SkillName);
							$SkillSet = explode(",",$BusinessIcon);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							if(isset($SkillSet)){
								$si=0;
								$SkillSets='';
								foreach($SkillSet as $Skills){ 
									if($SkillParentSet[$si]!=0){ ?>
										<span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="">
										<?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?>
										</span>
									<?php }
									$si++;
								}?>
								
									
									
							<?php }?>
					  </td>
					  <td class="text-success business_card_commonpop" id="bussinesspop_<?php echo $record['ProfileID']?>">
						<button>pop</button>
					  </td>
					  <td>
						<div class="btn-group pre-wrap-btn">
						<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
							Action <span class="caret"></span>
						</button>
						<ul class="dropdown-menu jobcapper-actions" role="menu">
						<?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll  ) { ?>
								<li class="jobcapper-discard"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-discard" onclick="DisCard('<?php echo $record['ProfileID'];?>');"  >Discard</a></li>
						<?php }else { ?>			
								<li class="jobcapper-keep-card"><a href="javascript:void(0)" class="" onclick="KeepCard('<?php echo $record['ProfileID'];?>');" id="<?php echo $record['ProfileID'];?>-keepcard" >Keep Card</a></li>
						<?php }
						$checkFriend = checkFriendList($record['BusinessCardUserID'],$this->session->userdata('user_id'));
						if($checkFriend['ID']!=""){
							if($checkFriend['Status']==FRIENDSHIP_PENDING){ ?>
								<li class="jobcapper-handshake"><a href="javascript:void(0)" onclick="ShowWaitingMessage('<?php echo $record['BusinessCardUserID'];?>','handshake')"  id="<?php echo $record['BusinessCardUserID'];?>-send-handshake" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Handshake Sent</a></li>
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
								if($AvailableKey==''){ ?>
								<li class="jobcapper-give-key"><a href="javascript:void(0)" onclick="nokeys(<?php echo $record['BusinessCardUserID'];?>,'<?php echo $AvailableKey;?>')"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Give Key</a></li>
							<?php }else { ?>
								<li class="jobcapper-give-key"><a href="javascript:void(0)" onclick="GiveKey(<?php echo $record['BusinessCardUserID'];?>)"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Give Key</a></li>
						<?php } } } 
						}
						?>	
						<?php 
						if($checkFriend['Status']==FRIENDSHIP_APPROVE){ ?>
							<li class="jobcapper-message"><a href="javascript:void(0)" class="" onmousedown="FreiChat.create_chat_window_mesg('<?php echo $record['Username'];?>','<?php echo $record['BusinessCardUserID'];?>')" class="freichat_userlist" onmouseover="FreiChat.show_profilelink(<?php echo $record['BusinessCardUserID'];?>)" onmouseout="FreiChat.hide_profilelink(<?php echo $record['BusinessCardUserID'];?>)">Message</a></li>
						<?php }  } 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll && $record['isFavorite']==BUSINESS_CARD_FAVORITE  ) { ?>
								<li class="jobcapper-unfavorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-favorite" onclick="UnFavorite('<?php echo $record['ProfileID'];?>');" >Unfavorite</a></li>
							<?php }else {?>
								<li class="jobcapper-favorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-favorite" onclick="Favorite('<?php echo $record['ProfileID'];?>');" >Favorite</a></li>	
							<?php } ?>
							<li class="jobcapper-more"><a href="<?php echo site_url('profile/view/'.$record['BusinessCardUserID']);?>" class=""> View Profile</a></li>
						 </ul>
						 </div>
					  </td>
					  <td class="iconcardtd">
						<?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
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
							
						<?php }  } ?>
							
						
				 </td>
					</tr>
				<?php 
				$fi++;
				} 
				} else { ?>
				<tr> <td colspan="4"><b>No record found</b></td></tr>
				<?php } } ?>
		  </table>
		</div>
	</div>
</div>

<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="business_pop" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-body" id="business_pop_body">
      </div>
    </div>

  </div>
</div>
	
	 <script type="text/javascript">
		$(document).ready(function(){
		  $('[data-toggle="tooltip"]').tooltip();
		  
		  //compare ajax method
		  function compareAjax(currentId,currentLastClass,selectedDiv){
			//ajax
			 $.ajax({
				url:'<?php echo site_url('/profile/index')?>?profileId='+currentId,
				datatype:'text/html',
				success:function(response){
					var html=$.parseHTML(response);
					if(html!='' || html!=null){
						if(selectedDiv=='' && currentLastClass==''){
							selectedDiv=$('#business_pop_body');
							selectedDiv.html('<div class="businessCard custom-business-card-jc">'+$(html).find('.businessCard').html()+'</div>');
						}else{
							selectedDiv.show().html($(html).find('.businessCard').html());
							selectedDiv.attr('id',currentLastClass);
							$('#'+currentLastClass+'_check').prop('checked',true);
						}
						
					}
					
					//lower part of cards
					$(html).find('.maintabs li').each(function(){
					
						var $this = $(this);
						var currenttab=$this.find('a').attr('href');
						var currenttabtxt=$this.find('a').html();
						var found=0;
						var tabhtml='<br/><strong>'+currenttabtxt+'</strong> : ';
						if($(html).find(currenttab+' h5').children('input').is(':checked')){
							found++;
							
							tabhtml+=$(html).find(currenttab+' h5').children('span').text()+', ';
						}
						$(html).find(currenttab+' li').each(function(){
							if(found<4){
								if($(this).children('input').is(':checked')){
									found++;
									//tabhtml+=$(this).children('span').text()+', ';
				tabhtml+="<span title='' data-toggle='tooltip' data-original-title='"+$(this).children('span').text()+"'><img height='30' width='30' src='<?php echo base_url()?>themes/default/assets/images/tradeimages/"+$(this).children('b').text()+"'/></span>";
								}
							}			
						});
						if(found>0){
							$this.children('input').val("yes");
							tabhtml = tabhtml.slice(0, -2);
							selectedDiv.find('.business-card-profile-categories-custom').append(tabhtml+'<br>');
						}else{
							$this.children('input').val("no");
						}
					  });
					  $('[data-toggle="tooltip"]').tooltip();
					  //end lower part of cards
					}
				});
				//end ajax
			}
			
			//get html element for add ajax result
			function getHtmlElementCard(selectedDiv){
				selectedDiv='';
				if($('.three_cards_block_one').is(':empty')){
					selectedDiv=$('.three_cards_block_one');
				}
				else if($('.three_cards_block_two').is(':empty')){
					selectedDiv=$('.three_cards_block_two');
				}
				else if($('.three_cards_block_three').is(':empty')){
					selectedDiv=$('.three_cards_block_three');
				}
				return selectedDiv;
			}
			var selectedDiv='';
		  //skills and username click functionality
		  $('.business_card_common').click(function(){
			 
			 if(!$(this).parents('tr').hasClass('compare-jobcapper')){
				$(this).parents('tr').addClass('compare-jobcapper');
			 $('#SearchFormShow').click();
			 $('#SearchFormArea').hide();
			 $('#myBussinessCard').show();
			 //get current selected id
			 var currentId=$(this).attr('id').split('_')[1];
			 var currentLastClass=$(this).attr('class').split(' ').pop();
			 
			 //selected div for adding html
			 selectedDiv=getHtmlElementCard(selectedDiv);
			
			//check empty selectedDiv
			if(selectedDiv==''){
				alert('Only three cards are allowed')
				return false;
			}else{
				compareAjax(currentId,currentLastClass,selectedDiv);
			}
		  }	
		});
		
		
			 //compare checkbox functionality
			 $('.business_card_compare').mousedown(function(e){
				if ($(this).is(':checked')) {
					var parentClass=$(this).parent().attr('class');
					$('#'+parentClass).empty();
					$('#'+parentClass).hide();
					$('#'+parentClass).attr('id','');
					//$(this).prop('checked',false);
					$(this).parents('tr').removeClass('compare-jobcapper');
					return false;
				}else{
					if(!$(this).parents('tr').hasClass('compare-jobcapper')){
						$(this).parents('tr').addClass('compare-jobcapper');
					$('#SearchFormShow').click();
					$('#SearchFormArea').hide();
					$('#myBussinessCard').show();
					var currentLastClass=$(this).parent().attr('class');
					var currentId=$(this).parent().attr('id').split('_')[1];
					//selected div for adding html
					selectedDiv=getHtmlElementCard(selectedDiv);
					//check empty selectedDiv
					if(selectedDiv==''){
						alert('Only three cards are allowed')
						return false;
					}else{
						compareAjax(currentId,currentLastClass,selectedDiv);
					}
				   }
				}
				
			 });
			 
			 //business card click to open profile
			 $('.three_cards_block').click(function(){
				var currentId=$(this).attr('id');//current id
				//find class val related to currentId 
				var UserId=$('.'+currentId).find('.profileOpenNextTab').val();
				console.log('profileOpenNextTab'+UserId);
				window.open('<?php echo base_url()?>profile/view/'+UserId, '_blank');
			 });
			 
			 $('.business_card_commonpop').click(function(){
				var currentId=$(this).attr('id').split('_')[1];
				 var currentLastClass='';
				 var selectedDiv='';
				 compareAjax(currentId,currentLastClass,selectedDiv);
				 $('#business_pop').modal('show');
			 });
			 
			 
		});
    </script>