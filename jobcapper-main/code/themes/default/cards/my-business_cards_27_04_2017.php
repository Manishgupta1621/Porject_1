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
<?php 
function social_link($link){
	
	$var= strstr($link,"://");
	
	if($var){

		return $link;
	}else{
		
	//$link =str_replace('http://','',$link);	
	return "http://".$link;
	
	}
	
}

?>

<script type="text/javascript">
<?php $tabs= $_GET['tabs'];?>

   //$("#tabs" ).tabs( { active:<?php echo $tabs;?> } );  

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
    <div class="page-name-display">
      <h2>Business <strong>Cards</strong></h2>
    </div>
  </div>
</div>
<div class="card_list_container">
  <?php if($this->session->flashdata('message')){ ?>
  <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
  <?php } ?>
 
  <div class="custom-change-width small_row">
    <div class="add_deletepaging row col-md-100 postnRelatve">
      <?php //include 'searchform.php';?>
    </div>
  </div>
  
  <div class="custom-change-width cstmfilter_form_top small_row">
  <form  method="get" action="<?php echo site_url('cards/my_business_cards');?>">
    <div class=" row col-md-100 ">
																													
	<?php //print_r($CompanyRole);?>
	
												

	  
	  <div class="col-md-30 side_srch">
	  <label>Type:</label> 
	  <div class="sidesrch_select">
	  <select class="form-control" name="search_type">
	  <option value="">All</option>
	  <option value="user" <?php if($_GET['search_type']=='user') {
	  echo "selected"; }?>>User</option>
	  <option value="business" <?php if($_GET['search_type']=='business') {
	  echo "selected"; }?>>Business</option>
	  </select>
	  </div>
	  
	  </div>
	  
	  <div class="" id="BusinessSearchAppendArea">
		</div>	
	  <input type="hidden" name="tabs" value="<?php if($_GET['tabs'] !=''){echo $_GET['tabs'];}?>"/>
	 
	  
	  <div class="col-md-6 side_srch">
	  <input name="submit_business" value="Search" class="double_btn greenbtn btn " type="submit">
	  </div>
	  
	  	 <div class="col-md-30 side_srch">
      <label class="red">Filter By:</label>
	  <div class="sidesrch_select">
	  <select class="form-control" name="advance_business_filter" id="advance_business_filter">
		  <option value="">Add Filter</option>
		  <option value="first_name">First Name</option>
		  <option value="last_name">Last Name</option>
		  <option value="company">Company</option>
		  <option value="trade">Trade</option>
		 <option value="role">Role</option>
		  <option value="State">State</option>
		  <option value="City">City</option>
		 <option value="Zipcode">Zipcode</option>
	  </select>
	  </div>
	  </div>
	  </div>
	</form>
	
  </div>
  
  <!--tabs #all- #my_card #my_favorite-->
  <div id="tabs_business_card">
    <ul class="nav nav-tabs ProfileNavTabs">
      <li class="<?php if($_GET['tabs']=='1' || $_GET['tabs']==''){echo "active";}?>"><a href="<?php echo site_url('cards/my_business_cards?tabs=1');?>">All Business Cards</a></li>
      <li class="<?php if($_GET['tabs']=='2'){echo "active";}?>"><a href="<?php echo site_url('cards/my_business_cards?tabs=2');?>">My Cards</a></li>
      <li class=" <?php if($_GET['tabs']=='3'){echo "active";}?>"><a href="<?php echo site_url('cards/my_business_cards?tabs=3');?>">My Favorites</a></li>
    </ul>
  </div>
  <div class="tab-content">
    <div id="all" class="tab-pane  <?php if($_GET['tabs']=='1' || $_GET['tabs']==''){echo "active";}?>">
      <div>&nbsp;</div>
      <div class="mobile_only_table mobile_accordian top-margin">
        <div class="table_head_parent">
          <div class="table_row">
            <div class="table_head">Favorite</div>
            <div class="table_head">Name</div>
            <div class="table_head">Role</div>
            <div class="table_head">Skill Set</div>
            <div class="table_head">View</div>
            <div class="table_head">ACTION</div>
            <div class="table_head"></div>
          </div>
        </div>
        <div class="table_data_parent">
          <div class="accordion">
            <?php 
				if(check_privileges('business-cards')==true){ 
					//echo "<pre>";print_r($cardRecordsAll);die;
					if(isset($cardRecordsAll) && $cardRecordsAll!="") {
						$fi=0;
						foreach($cardRecordsAll as $record){
						?>
            <h3><span><?php echo $record['FirstName']." ".$record['LastName'] ;?></span></h3>
            <div class="table_row"> 
              <!--<div id="bussiness_<?php //echo $record['ProfileID']?>" class="table_data business_favorite_<?php //echo $fi?>" style="display:none;"><input type="checkbox" class="business_card_compare" id="business_favorite_<?php //echo $fi?>_check"/>
            <input type="hidden" class="profileOpenNextTab" value="<?php echo $record['BusinessCardUserID'];?>"/></div>-->
              <?php ($record['isFavorite']==0)?$isFavoriteImage='fav_filter.png':$isFavoriteImage='fav_active.png';
						($record['isFavorite']==0)?$isFavoriteImageTYpe='Un':$isFavoriteImageTYpe='fav';
					  ?>
              <div class="table_data" id="fav_td_<?php echo $record['ProfileID'];?>"><img onclick="setFavUnFavorite(this)" data-id="<?php echo $record['ProfileID'];?>" data-type="<?php echo $isFavoriteImageTYpe?>" src="<?php echo SITE_THEME;?>default/cards/images/<?php echo $isFavoriteImage?>" alt="" /></div>
              <div class="table_data business_card_common business_favorite_<?php echo $fi?>" id="bussiness_<?php echo $record['ProfileID']?>"><?php echo $record['FirstName']." ".$record['LastName'] ;?></div>
              <div class="table_data">
                <?php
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
                <?php }?>
              </div>
              <div class="table_data">
                <?php
						
							
							$BusinessIcon = $record['BusinessIcon'];
							$SkillName = '';
							$SkillName = $record['SkillName'];
							$SkillNameSet = explode(",",$SkillName);
							$SkillSet = explode(",",$BusinessIcon);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							$SkillID = $record['SkillID'];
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
											$skillSetCount++;
										?>
                <span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessPermanentTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
                <?php 
									}
									}
										if($skillSetCount>=5){
											if(in_array($Skills,$skillSetInArray)){
												$si++;
												continue;
											}else{
												if($skillSetCount==5){
													if($divadded==0){  $divadded=1; ?>
                <i class="hiddenTradeDiv">
                <?php } }
												array_push($skillSetInArray,$Skills);
											?>
                <span style="display:none;" data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessTemporaryTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
                <?php $skillSetCount++; }} 
									$si++;
								}
									?>
                </i>
                <?php }?>
              </div>
              
              <!-------------------one record pending------------>
              <div class="table_data business_card_commonpop" id="bussinesspop_<?php echo $record['ProfileID']?>">
                <button>pop</button>
              </div>
              <div class="table_data">
                <div class="btn-group pre-wrap-btn">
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
					if (in_array($this->session->userdata('CompanyID'), $companyIds) && $record['cardtype']=='user') {
					if($record['KeyStatus'] == KEY_STATUS_PENDING){ ?>
                    <li class="jobcapper-key-awaiting"><a href="javascript:void(0)" onclick="ShowWaitingMessage('<?php echo $record['BusinessCardUserID'];?>','key-request')"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="btn-small-black key-awaiting" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Key Awaiting</a></li>
                    <?php }elseif($record['KeyStatus'] == KEY_STATUS_APPROVE){
							if(check_privileges('business-card-change-key')==true){ ?>
                    <li class="jobcapper-change-key"><a href="javascript:void(0)" onclick="ChangeKey('<?php echo $record['BusinessCardUserID'];?>','<?php echo $record['CompanyKeyID'];?>')"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Change Key</a></li>
                    <?php } }elseif($record['KeyStatus'] == KEY_STATUS_REJECT){ ?>
                    <li class="jobcapper-rejected"><a href="javascript:void(0)"   id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Rejected</a></li>
                    <?php }else {
					if(check_privileges('business-card-give-key')==true && $record['cardtype']=='user' ){
					 ?>
                    <li class="jobcapper-give-key"><a href="javascript:void(0)" onclick="GiveKey(<?php echo $record['BusinessCardUserID'];?>)"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Give Key</a></li>
                    <?php } } 
						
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
                </div>
              </div>
              <div class="table_data iconcardtd">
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
              </div>
            </div>
            <?php 
				$fi++;
				} 
				} else { ?>
            <h3>No data found</h3>
            <div class="table_row no_data_found">
              <div class="table_data">No record found</b></div>
            </div>
            <?php } } ?>
          </div>
        </div>
      </div>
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
						
							
							$BusinessIcon = $record['BusinessIcon'];
							$SkillName = '';
							$SkillName = $record['SkillName'];
							$SkillNameSet = explode(",",$SkillName);
							$SkillSet = explode(",",$BusinessIcon);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							$SkillID = $record['SkillID'];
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
											$skillSetCount++;
										?>
            <span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessPermanentTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
            <?php 
									}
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
			<img src="<?php echo site_url('themes/default\assets\images\social_icons/FacebookIcon.png')?>"></a>
			</li>
			
			<li class="twitterFa" style="<?php if($record["Twitter"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["Twitter"]);?>" target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/TwitterIcon.png')?>"></a></li>
			
			<li class="globeFa" style="<?php if($record["Website"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["Website"]);?>" target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/globe.png')?>"></a></li>
			
			<li class="googlePlus" style="<?php if($record["GooglePlus"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["GooglePlus"]);?>"target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/GooglePlusIcon.png')?>"></a></li>
			
			<li class="linkSqure" style="<?php if($record["LinkedIn"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["LinkedIn"]);?>" target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/linkedin_ico.png')?>"></a></li>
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
                <li class="jobcapper-more"><a href="<?php echo site_url('profile/view/'.$record['BusinessCardUserID']);?>" class=""> View Profile</a></li>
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
	  
	  <div class="col-sm-50" style="text-align:left"><div class="pagination-custom"><?php echo $paginglinks_all;?> &nbsp; Total Number of Cards <?php echo $total_rows;?> </div></div>
	  
    </div>
    <div id="my_card" class="tab-pane <?php if($_GET['tabs']=='2'){echo "active";}?>">
      <div>&nbsp;</div>
      <div class="mobile_only_table mobile_accordian top-margin">
        <div class="table_head_parent">
          <div class="table_row">
            <div class="table_head">Favorite</div>
            <div class="table_head">Name</div>
            <div class="table_head">Role</div>
            <div class="table_head">Trade</div>
            <div class="table_head">View</div>
            <div class="table_head">Action</div>
            <div class="table_head"></div>
          </div>
        </div>
        <div class="table_data_parent">
          <div class="accordion">
            <?php 
			//echo "<pre>";print_r($cardRecords);die;
				if(check_privileges('business-cards')==true){

					//echo "<pre>";print_r($cardRecords);
				
					if(isset($cardRecords) && $cardRecords!="") {
						$bc=0;
						foreach($cardRecords as $record){ 
						?>
            <h3><span><?php echo $record['FirstName']." ".$record['LastName'] ;?></span></h3>
            <div class="table_row">
              <?php ($record['isFavorite']==0)?$isFavoriteImage='fav_filter.png':$isFavoriteImage='fav_active.png';
						($record['isFavorite']==0)?$isFavoriteImageTYpe='Un':$isFavoriteImageTYpe='fav';
					  ?>
              <div class="table_data" id="fav_td_<?php echo $record['ProfileID'];?>"><img onclick="setFavUnFavorite(this)" data-id="<?php echo $record['ProfileID'];?>" data-type="<?php echo $isFavoriteImageTYpe?>" src="<?php echo SITE_THEME;?>default/cards/images/<?php echo $isFavoriteImage?>" alt="" /></div>
              <div class="table_data business_card_common business_card_<?php echo $bc?>" id="bussiness_<?php echo $record['ProfileID']?>"><?php echo $record['FirstName']." ".$record['LastName'] ;?></div>
              <div class="table_data">
                <?php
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
										array_push($SkillNameArray,$Skills);
									}
									$si++;
								}?>
                <span data-original-title="<?php echo implode(",",$SkillNameArray)?>" data-toggle="tooltip" title=""> <?php echo $SkillSets;?> </span>
                <?php }?>
              </div>
              <div class="table_data business_card_common business_card_<?php echo $bc?>" id="bussiness_<?php echo $record['ProfileID']?>">
                <?php
						
							
							$BusinessIcon = $record['BusinessIcon'];
							$SkillName = '';
							$SkillName = $record['SkillName'];
							$SkillNameSet = explode(",",$SkillName);
							$SkillSet = explode(",",$BusinessIcon);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							$SkillID = $record['SkillID'];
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
											$skillSetCount++;
										?>
                <span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessPermanentTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
                <?php 
									}
									}
										if($skillSetCount>=5){
											if(in_array($Skills,$skillSetInArray)){
												$si++;
												continue;
											}else{
												if($skillSetCount==5){
													if($divadded==0){  $divadded=1; ?>
                <i class="hiddenTradeDiv">
                <?php } }
												array_push($skillSetInArray,$Skills);
											?>
                <span style="display:none;" data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessTemporaryTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
                <?php $skillSetCount++; }} 
									$si++;
								}
									?>
                </i>
                <?php }?>
              </div>
              <div class="table_data business_card_commonpop" id="bussinesspop_<?php echo $record['ProfileID']?>">
                <button>pop</button>
              </div>
              <div class="table_data">
                <div class="btn-group pre-wrap-btn">
                  <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown"> Action <span class="caret"></span> </button>
                  <ul class="dropdown-menu jobcapper-actions" role="menu">
                    <?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll  ) { ?>
                    <li class="jobcapper-discard"><a href="javascript:void(0)" id="<?php echo $record['ProfileID'];?>-my-discard" class='<?php echo $record['ProfileID'];?>-common-discard' onclick="DisCard('<?php echo $record['ProfileID'];?>');"  >Discard</a></li>
                    <?php }else { ?>
                    <li class="jobcapper-keep-card"><a href="javascript:void(0)" onclick="KeepCard('<?php echo $record['ProfileID'];?>');" id="<?php echo $record['ProfileID'];?>-my-keepcard" class='<?php echo $record['ProfileID'];?>-common-keepcard'>Keep Card</a></li>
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
                    <?php } } 
						}
						?>
                    <?php 
						if($checkFriend['Status']==FRIENDSHIP_APPROVE){ ?>
                    <li class="jobcapper-message"><a href="javascript:void(0)" onmousedown="FreiChat.create_chat_window_mesg('<?php echo $record['Username'];?>','<?php echo $record['BusinessCardUserID'];?>')" class="freichat_userlist" onmouseover="FreiChat.show_profilelink(<?php echo $record['BusinessCardUserID'];?>)" onmouseout="FreiChat.hide_profilelink(<?php echo $record['BusinessCardUserID'];?>)">Message</a></li>
                    <?php }  } 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll && $record['isFavorite']==BUSINESS_CARD_FAVORITE  ) { ?>
                    <li class="jobcapper-unfavorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-my-unfavorite" onclick="UnFavorite('<?php echo $record['ProfileID'];?>');" >Unfavorite</a></li>
                    <?php }else {?>
                    <li class="jobcapper-favorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-my-favorite" onclick="Favorite('<?php echo $record['ProfileID'];?>');" >Favorite</a></li>
                    <?php } ?>
                    <li class="jobcapper-more"><a href="<?php echo site_url('profile/view/'.$record['BusinessCardUserID']);?>" class=""> View Profile</a></li>
                  </ul>
                </div>
              </div>
              <div class="table_data iconcardtd">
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
              </div>
            </div>
            <?php 
				$bc++;
				} }else { ?>
            <h3>no data found</h3>
            <div class="table_row no_data_found">
              <div class="table_data">No record found</div>
            </div>
            <?php } } ?>
          </div>
        </div>
      </div>
     


	 <table id="myBusinessCards" class="business_card_views desktop_table innerBusineesCard" cellpadding="0" cellspacing="0" border="0" width="100%">
      
        

		<tbody>
		<tr>
   
	       <?php 
				if(check_privileges('business-cards')==true){ 
					if(isset($cardRecords) && $cardRecords!="") {
						$bc=0;
						foreach($cardRecords as $record){ 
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
			<?php } ?>
			  
		   <!--  <img class="" src="<?php echo base_url() ;?>assets/UserProfiles/<?php echo $userdatalist[0]['filename'] ?> ">-->
				   <?php
				   if($userdatalist[0]['filename']!="" && file_exists(FCPATH.'/assets/UserProfiles/'.$userdatalist[0]['filename'])  ) {  ?>
		  <img src="<?php echo base_url().'assets/UserProfiles/'.$userdatalist[0]['filename'];?> " class="">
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
						
							
							$BusinessIcon = $record['BusinessIcon'];
							$SkillName = '';
							$SkillName = $record['SkillName'];
							$SkillNameSet = explode(",",$SkillName);
							$SkillSet = explode(",",$BusinessIcon);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							$SkillID = $record['SkillID'];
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
											$skillSetCount++;
										?>
            <span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessPermanentTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
            <?php 
									}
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
			<img src="<?php echo site_url('themes/default\assets\images\social_icons/FacebookIcon.png')?>"></a>
			</li>
			
			<li class="twitterFa" style="<?php if($record["Twitter"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["Twitter"]);?>" target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/TwitterIcon.png')?>"></a></li>
			
			<li class="globeFa" style="<?php if($record["Website"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["Website"]);?>" target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/globe.png')?>"></a></li>
			
			<li class="googlePlus" style="<?php if($record["GooglePlus"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["GooglePlus"]);?>"target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/GooglePlusIcon.png')?>"></a></li>
			
			<li class="linkSqure" style="<?php if($record["LinkedIn"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["LinkedIn"]);?>" target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/linkedin_ico.png')?>"></a></li>
			</ul>
			</div>
			</td>
		  <td width="170">
		  
		  <ul class="option-menu jobcapper-actions" role="menu">
                <?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll  ) { ?>
                <li class="jobcapper-discard"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-discard-business" onclick="DisCard('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');"  >Discard</a></li>
                <?php }else { ?>
                <li class="jobcapper-keep-card"><a href="javascript:void(0)" class="" onclick="KeepCard('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');" id="<?php echo $record['ProfileID'];?>-keepcard-business" >Keep Card</a></li>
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
                <li class="jobcapper-unfavorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-unfavorite-bussiness" onclick="UnFavorite('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');" >Unfavorite</a></li>
                <?php }else {?>
                <li class="jobcapper-favorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-favorite-bussiness" onclick="Favorite('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');" >Favorite</a></li>
                <?php } ?>
                <li class="jobcapper-more"><a href="<?php echo site_url('profile/view/'.$record['BusinessCardUserID']);?>" class=""> View Profile</a></li>
              </ul>
		  
		</td>
		
          
          </tr>
       </table>
	   
	   </td>
        <?php 
		if(($bc+1)%2==0){
		echo '</tr><tr>';
		}
		
				$bc++;
				} 
				} } ?>
				</tr>
				</tbody>

	
      </table>
	   <div class="col-sm-50" style="text-align:left"><div class="pagination-custom"><?php echo $paginglinks;?> &nbsp; </div></div>
    </div>
    <div id="my_favorite" class="tab-pane <?php if($_GET['tabs']=='3'){echo "active";} ?>">
      <div>&nbsp;</div>
      <div class="mobile_only_table mobile_accordian top-margin">
        <div class="table_head_parent">
          <div class="table_row">
            <div class="table_head">Favorite</div>
            <div class="table_head">Name</div>
            <div class="table_head">Role</div>
            <div class="table_head">Trade</div>
            <div class="table_head">View</div>
            <div class="table_head">Action</div>
            <div class="table_head"></div>
          </div>
        </div>
        <div class="table_data_parent">
          <div class="accordion">
            <?php 
				if(check_privileges('business-cards')==true){ 
					if(isset($cardRecordsFavurite) && $cardRecordsFavurite!="") {
						$fi=0;
						foreach($cardRecordsFavurite as $record){ 
						?>
            <h3 class=""><span><?php echo $record['FirstName']." ".$record['LastName'] ;?></span></h3>
            <div class="table_row">
              <?php ($record['isFavorite']==0)?$isFavoriteImage='fav_filter.png':$isFavoriteImage='fav_active.png';
						($record['isFavorite']==0)?$isFavoriteImageTYpe='Un':$isFavoriteImageTYpe='fav';
					  ?>
              <div class="table_data" id="fav_td_<?php echo $record['ProfileID'];?>"><img onclick="setFavUnFavorite(this)" data-id="<?php echo $record['ProfileID'];?>" data-type="<?php echo $isFavoriteImageTYpe?>" src="<?php echo SITE_THEME;?>default/cards/images/<?php echo $isFavoriteImage?>" alt="" /></div>
              <div class="table_data business_card_common business_favorite_<?php echo $fi?>" id="bussiness_<?php echo $record['ProfileID']?>"><?php echo $record['FirstName']." ".$record['LastName'] ;?></div>
              <div class="table_Data">
                <?php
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
										array_push($SkillNameArray,$Skills);
									}
									$si++;
								}?>
                <span data-original-title="<?php echo implode(",",$SkillNameArray)?>" data-toggle="tooltip" title=""> <?php echo $SkillSets;?> </span>
                <?php }?>
              </div>
              <div class="table_data business_card_common business_favorite_<?php echo $fi?>" id="bussiness_<?php echo $record['ProfileID']?>">
                <?php
						
							
							$BusinessIcon = $record['BusinessIcon'];
							$SkillName = '';
							$SkillName = $record['SkillName'];
							$SkillNameSet = explode(",",$SkillName);
							$SkillSet = explode(",",$BusinessIcon);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							$SkillID = $record['SkillID'];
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
											$skillSetCount++;
										?>
                <span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessPermanentTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
                <?php 
									}
									}
										if($skillSetCount>=5){
											if(in_array($Skills,$skillSetInArray)){
												$si++;
												continue;
											}else{
												if($skillSetCount==5){
													if($divadded==0){  $divadded=1; ?>
                <i class="hiddenTradeDiv">
                <?php } }
												array_push($skillSetInArray,$Skills);
											?>
                <span style="display:none;" data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessTemporaryTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
                <?php $skillSetCount++; }} 
									$si++;
								}
									?>
                </i>
                <?php }?>
              </div>
              <div class="table_data business_card_commonpop" id="bussinesspop_<?php echo $record['ProfileID']?>">
                <button>pop</button>
              </div>
              <div class="table_data">
                <div class="btn-group pre-wrap-btn">
                  <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown"> Action <span class="caret"></span> </button>
                  <ul class="dropdown-menu jobcapper-actions" role="menu">
                    <?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll  ) { ?>
                    <li class="jobcapper-discard"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-myfav-discard" onclick="DisCard('<?php echo $record['ProfileID'];?>');"  >Discard</a></li>
                    <?php }else { ?>
                    <li class="jobcapper-keep-card"><a href="javascript:void(0)" class="" onclick="KeepCard('<?php echo $record['ProfileID'];?>');" id="<?php echo $record['ProfileID'];?>-myfav-keepcard" >Keep Card</a></li>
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
                    <?php } } 
						}
						?>
                    <?php 
						if($checkFriend['Status']==FRIENDSHIP_APPROVE){ ?>
                    <li class="jobcapper-message"><a href="javascript:void(0)" onmousedown="FreiChat.create_chat_window_mesg('<?php echo $record['Username'];?>','<?php echo $record['BusinessCardUserID'];?>')" class="freichat_userlist" onmouseover="FreiChat.show_profilelink(<?php echo $record['BusinessCardUserID'];?>)" onmouseout="FreiChat.hide_profilelink(<?php echo $record['BusinessCardUserID'];?>)">Message</a></li>
                    <?php }  } 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll && $record['isFavorite']==BUSINESS_CARD_FAVORITE  ) { ?>
                    <li class="jobcapper-unfavorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-myfav-unfavorite" onclick="UnFavorite('<?php echo $record['ProfileID'];?>');" >Unfavorite</a></li>
                    <?php }else {?>
                    <li class="jobcapper-favorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-myfav-favorite" onclick="Favorite('<?php echo $record['ProfileID'];?>');" >Favorite</a></li>
                    <?php } ?>
                    <li class="jobcapper-more"><a href="<?php echo site_url('profile/view/'.$record['BusinessCardUserID']);?>" class=""> View Profile</a></li>
                  </ul>
                </div>
              </div>
              <div class="table_data iconcardtd">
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
              </div>
            </div>
            <?php 
				$bc++;
				} }else { ?>
            <h3>no data found</h3>
            <div class="table_row no_data_found">
              <div class="table_data">No record found</div>
            </div>
            <?php } } ?>
          </div>
        </div>
      </div>
      <table id="myBusinessCardsFav" class="business_card_views desktop_table innerBusineesCard" cellpadding="0" cellspacing="0" border="0" width="100%">
    
		
        <tbody>
		<tr>
           <?php 
				if(check_privileges('business-cards')==true){ 
					if(isset($cardRecordsFavurite) && $cardRecordsFavurite!="") {
						$fi=0;
						foreach($cardRecordsFavurite as $record){ 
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
			<?php } ?>
			  
		   <!--  <img class="" src="<?php echo base_url() ;?>assets/UserProfiles/<?php echo $userdatalist[0]['filename'] ?> ">-->
				   <?php
				   if($userdatalist[0]['filename']!="" && file_exists(FCPATH.'/assets/UserProfiles/'.$userdatalist[0]['filename'])  ) {  ?>
		  <img src="<?php echo base_url().'assets/UserProfiles/'.$userdatalist[0]['filename'];?> " class="">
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
						
							
							$BusinessIcon = $record['BusinessIcon'];
							$SkillName = '';
							$SkillName = $record['SkillName'];
							$SkillNameSet = explode(",",$SkillName);
							$SkillSet = explode(",",$BusinessIcon);
							$SkillParentName = $record['SkillParentName'];
							$SkillParentSet = explode(",",$SkillParentName);
							$SkillID = $record['SkillID'];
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
											$skillSetCount++;
										?>
            <span data-original-title="<?php echo $SkillNameSet[$si]?>" data-toggle="tooltip" title="" class="businessPermanentTrade"> <?php echo $SkillSets="<img width='30' height='30' src='".base_url()."themes/default/assets/images/tradeimages/".$Skills."'>";?> </span>
            <?php 
									}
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
			<img src="<?php echo site_url('themes/default\assets\images\social_icons/FacebookIcon.png')?>"></a>
			</li>
			
			<li class="twitterFa" style="<?php if($record["Twitter"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["Twitter"]);?>" target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/TwitterIcon.png')?>"></a></li>
			
			<li class="globeFa" style="<?php if($record["Website"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["Website"]);?>" target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/globe.png')?>"></a></li>
			
			<li class="googlePlus" style="<?php if($record["GooglePlus"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["GooglePlus"]);?>"target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/GooglePlusIcon.png')?>"></a></li>
			
			<li class="linkSqure" style="<?php if($record["LinkedIn"]==''){ echo 'display:none'; } ?>"><a href="<?php echo social_link($record["LinkedIn"]);?>" target="_blank"><img src="<?php echo site_url('themes/default\assets\images\social_icons/linkedin_ico.png')?>"></a></li>
			</ul>
			</div>
			</td>
		  <td width="170">
		  
		  <ul class="option-menu jobcapper-actions" role="menu">
                <?php if($this->session->userdata('user_id')!=$record['BusinessCardUserID']){ 
							if($record['BusinessCardNetworkID']!='' && $record['BusinessCardNetworkID']!=NUll  ) { ?>
                <li class="jobcapper-discard"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-discard-business" onclick="DisCard('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');"  >Discard</a></li>
                <?php }else { ?>
                <li class="jobcapper-keep-card"><a href="javascript:void(0)" class="" onclick="KeepCard('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');" id="<?php echo $record['ProfileID'];?>-keepcard-business" >Keep Card</a></li>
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
                <li class="jobcapper-unfavorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-unfavorite-bussiness" onclick="UnFavorite('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');" >Unfavorite</a></li>
                <?php }else {?>
                <li class="jobcapper-favorite"><a href="javascript:void(0)" class="" id="<?php echo $record['ProfileID'];?>-favorite-bussiness" onclick="Favorite('<?php echo $record['ProfileID'];?>','<?php echo $record['cardtype'];?>');" >Favorite</a></li>
                <?php } ?>
                <li class="jobcapper-more"><a href="<?php echo site_url('profile/view/'.$record['BusinessCardUserID']);?>" class=""> View Profile</a></li>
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
  
		</tbody>
      </table>
	  
	   <div class="col-sm-50" style="text-align:left"><div class="pagination-custom"><?php echo $paginglinks_favorite;?> &nbsp; </div></div>
	   
    </div>
  </div>
</div>
<!-- trade pop up -->
<div id="example-content" class="trades_area modal fade" role="dialog">
  <div class="modal-dialog"> 
    
    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h3>select TRADE CATEGORIES</h3>
      </div>
      <div class="modal-body">
        <ul>
          <?php
			if(!empty($trades)){
				foreach($trades as $trade){?>
          <li class="tradepopupname" id="trade_<?php echo $trade->ID?>"> <a href="<?php echo current_url()?>?profile_skill=<?php echo $trade->ID?>"><img src="<?php echo SITE_THEME;?>/default/assets/images/tradeimages/<?php echo $trade->Label?>" alt="" /></a><span><?php echo $trade->Name?></span> </li>
          <?php } } ?>
        </ul>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="business_pop" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog"> 
    
    <!-- Modal content-->
    <div class="modal-content">
      <button data-dismiss="modal" class="close card_close_btn" type="button">×</button>
      <div class="modal-body" id="business_pop_body"> </div>
    </div>
  </div>
</div>
<script type="text/javascript">

var FirstNameHtml='<div class="dynamic_common_bussiness_filter SScommen_search" name="first_name"><div class="col-md-30 side_srch" ><label>First Name :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" vendor_name_auto form-control " name="first_name" onblur="setSiteFilter(\'first_name\')" value="<?php  echo $_GET['first_name'] ; ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedbussinessHtml(this);">X</a></div></div>';
var LastNameHtml='<div class="dynamic_common_bussiness_filter SScommen_search" name="last_name"><div class="col-md-30 side_srch"><label>Last Name :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" vendor_name_auto form-control " name="last_name" onblur="setSiteFilter(\'last_name\')" value="<?php echo $this->input->get('last_name'); ?>" ></div></div><div class="col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedbussinessHtml(this);">X</a></div></div>';
var CompanyNameHtml='<div class="dynamic_common_bussiness_filter SScommen_search" name="company"><div class=" col-md-30 side_srch" ><label>Company Name :</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" vendor_name_auto form-control " name="company" onblur="setSiteFilter(\'company\')" value="<?php echo $this->input->get('company'); ?>" ></div></div><div class="col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedbussinessHtml(this);">X</a></div></div>';

/* var TradeNameHtml='<div class="dynamic_common_bussiness_filter SScommen_search" name="trade"><div class=" col-md-20 side_srch" ><label class="col-md-40">Trade:</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" vendor_name_auto form-control " name="trade" onblur="setSiteFilter(\'trade\')" value="<?php echo $this->input->get('trade'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedbussinessHtml(this);">X</a></div></div>'; */
var TradeNameHtml='<div class="dynamic_common_bussiness_filter SScommen_search" name="trade"><div class=" col-md-30 side_srch" ><label>Trade:</label> <div class="sidesrch_select"><select name="profile_skill" class="form-control"><option> Select Trade</option><?php foreach($profileCategoriesData as $skill) { ?><option value="<?php echo $skill['ID']; ?>" <?php if ($_GET['profile_skill']==$skill['ID']){echo "selected";}?>> <?php echo $skill['Name']; ?></option><?php }?></select></div></div> <div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedbussinessHtml(this);">X</a></div> <div class="dynamic_common_bussiness_filter SScommen_search" name="trade"><div class=" col-md-10 side_srch upper_btns_cards_business " > <a href="#" data-target="#example-content" data-toggle="modal" id="selectTradeFilter">Select Trade</a>   </div></div></div>';
var TypeNameHtml='<div class="dynamic_common_bussiness_filter SScommen_search" name="type"><div class=" col-md-20 side_srch" ><label class="col-md-40">Type:</label> <div class="sidesrch_select"><input autocomplete="off" type="text" class=" vendor_name_auto form-control " name="type" onblur="setSiteFilter(\'type\')" value="<?php echo $this->input->get('type'); ?>" ></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedbussinessHtml(this);">X</a></div></div>';

var RoleNameHtml='<div class="dynamic_common_bussiness_filter SScommen_search" name="role"><div class=" col-md-30 side_srch" ><label>Role:</label> <div class="sidesrch_select"><select name="role" class="form-control"><option> Select Role</option><?php foreach($CompanyRole as $comRole) { ?><option value="<?php echo $comRole['ID']; ?>" <?php if ($_GET['role']==$comRole['ID']){echo "selected";}?>> <?php echo $comRole['Name']; ?></option><?php }?></select></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedbussinessHtml(this);">X</a></div></div>';

var StateNameHtml='<div class="dynamic_common_bussiness_filter SScommen_search" name="State"><div class=" col-md-30 side_srch" ><label>State:</label> <div class="sidesrch_select"><select name="state" class="form-control"><option> Select State</option><?php /* foreach($CompanyRole as $comRole) {  */?><option value="<?php //echo $comRole['ID']; ?>" <?php /* if ($_GET['role']==$comRole['ID']){echo "selected";} */?>> <?php // echo $comRole['Name']; ?></option><?php /* } */?></select></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedbussinessHtml(this);">X</a></div></div>';

var CityNameHtml='<div class="dynamic_common_bussiness_filter SScommen_search" name="City"><div class=" col-md-30 side_srch" ><label>City:</label> <div class="sidesrch_select"><input type="text" name="city" class=" vendor_name_auto form-control "/></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedbussinessHtml(this);">X</a></div></div>';

var ZipcodeNameHtml='<div class="dynamic_common_bussiness_filter SScommen_search" name="Zipcode"><div class=" col-md-30 side_srch" ><label>Zipcode:</label> <div class="sidesrch_select"><input type="text" name="zipcode" class=" vendor_name_auto form-control " /></div></div><div class=" col-md-4 side_srch"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedbussinessHtml(this);">X</a></div></div>';


function removeAppendedbussinessHtml(th){

	var dynamicElementRemoved=$(th).parents('.dynamic_common_bussiness_filter').attr('name');
	
	
	$(th).parents('.dynamic_common_bussiness_filter').remove();
	
	//var currentElement=$(th).parents('.dynamic_common_bussiness_filter').attr('data-id');
	$('#advance_business_filter option[value="'+dynamicElementRemoved+'"]').fadeIn();



}


<?php 
$allfieldssearch = array('first_name'=>'first_name', 'last_name'=>'last_name', 'company'=>'company', 'profile_skill'=>'trade', 'role'=>'role');
if(!empty($_GET)){
foreach($allfieldssearch as $getkey=>$getvalue){ 
if(isset($_GET[$getkey])){
if(($getkey=='entityid' || $getkey=='AccountID') && $_GET[$getkey]!=''){
?>

<?php
}
?>
morefilterBusiness_on_change('<?php echo $getvalue;?>');
<?php
}

?>

<?php }
}

?>



function morefilterBusiness_on_change(currentElement){

		 $('#advance_business_filter option[value="'+currentElement+'"]').fadeOut();
		$("#advance_business_filter").val($("#advance_business_filter option:first").val());  
		switch (currentElement) {

			case 'first_name':
				$('#BusinessSearchAppendArea').append(FirstNameHtml);
				
				
			break;
			
			case 'last_name':
				$('#BusinessSearchAppendArea').append(LastNameHtml);
				
			break;
			case 'company':
				$('#BusinessSearchAppendArea').append(CompanyNameHtml);
							
			break;
			case 'trade':
					$('#BusinessSearchAppendArea').append(TradeNameHtml);
											
			break;
			case 'type':
					$('#BusinessSearchAppendArea').append(TypeNameHtml);
											
			break;
			case 'role':
					$('#BusinessSearchAppendArea').append(RoleNameHtml);
											
			break;
			case 'State':
					$('#BusinessSearchAppendArea').append(StateNameHtml);
											
			break;
			case 'City':
					$('#BusinessSearchAppendArea').append(CityNameHtml);
											
			break;
			case 'Zipcode':
					$('#BusinessSearchAppendArea').append(ZipcodeNameHtml);
											
			break;
			
			}
				
				
}


$(document).ready(function(){
	
	$(document).on("change","#advance_business_filter",function(){
	
		if($(this).val()!=''){
			var currentElement=$(this).val();
		
			morefilterBusiness_on_change(currentElement);
			
		}
	});
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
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
						var hiddenTab='';
						var tabhtml='<div class="BusinessCardIconCommon"><strong>'+currenttabtxt+':</strong>';
						if($(html).find(currenttab+' h5').children('input').is(':checked')){
							found++;
							
							//tabhtml+=$(html).find(currenttab+' h5').children('span').text()+', ';
							tabhtml+="<i>"+$(currenttab+' h5').children('span').text()+"</i>";
						}
						$(html).find(currenttab+' li').each(function(){
							if(found<5){
								if($(this).children('input').is(':checked')){
									found++;
									//tabhtml+=$(this).children('span').text()+', ';
										tabhtml+="<span class='permanentPopTrade' title='' data-toggle='tooltip' data-original-title='"+$(this).children('span').text()+"'><img height='30' width='30' src='<?php echo base_url()?>themes/default/assets/images/tradeimages/"+$(this).children('b').text()+"'/></span>";
									
								}
							}else{
								hiddenTab+="<span class='hiddenTempPopTrade' style='display:none;' title='' data-toggle='tooltip' data-original-title='"+$(this).children('span').text()+"'><img height='30' width='30' src='<?php echo base_url()?>themes/default/assets/images/tradeimages/"+$(this).children('b').text()+"'/></span>";
							}
						});
						/* if(found>0){
							$this.children('input').val("yes");
							tabhtml = tabhtml.slice(0, -2);
							selectedDiv.find('.business-card-profile-categories-custom').append(tabhtml+hiddenTab+'<a href="javascript:void(0);" class="listMoreTradesPop"> +More</a></div>');
						}else{
							$this.children('input').val("no");
						} */
					  });
					  $('[data-toggle="tooltip"]').tooltip();
					  //end lower part of cards
					  //var first_name_edit=selectedDiv.find('.first_name_edit').text().replace(/\"/g, '');
						//selectedDiv.find('.first_name_edit').text(first_name_edit.replace(/\\/g, ''))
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
		 /* $('.business_card_common').click(function(){
			 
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
		});*/
		
		
			 //compare checkbox functionality
			/* $('.business_card_compare').mousedown(function(e){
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
				
			 });*/
			 
			 //business card click to open profile
			 $('.three_cards_block').click(function(){
				var currentId=$(this).attr('id');//current id
				//find class val related to currentId 
				var UserId=$('.'+currentId).find('.profileOpenNextTab').val();
				console.log('profileOpenNextTab'+UserId);
				window.open('<?php echo base_url()?>profile/view/'+UserId, '_blank');
			 });
			 
			 $('.business_card_commonpop').click(function(){
				/*var currentId=$(this).attr('id').split('_')[1];
				 var currentLastClass='';
				 var selectedDiv='';
				 compareAjax(currentId,currentLastClass,selectedDiv);*/
				   var currentId=$(this).attr('id').split('_')[1];
				   $.ajax({
					   
					       url: '<?php echo base_url()?>cards/getUserBusinessCard',
					       type:'POST',
					       data:{profileid:currentId},
					       success:function(response){
							   
							   
							    $('#business_pop').html(response).modal();
							    $('div.BusinessCard-Vendorskill span:gt(5)').hide();	
						   }
					   
					   
					   });
				 
				
			 });
			 
			 //add more link to each .hiddenTradeDiv
			 //$('.hiddenTradeDiv').after('<a class="listMoreTrades" href="javascript:void(0);"> +More</a>');
				
		});
		
		//listMoreTrade functionality to show more
		$(document).on("click",".listMoreTrades",function(){
			$(this).parents("td.business_card_common").find('.hiddenTradeDiv span').show();
			$(this).text(' -Less');
			$(this).addClass('listLessTrade');
			$(this).removeClass('listMoreTrades');
		});
		
		//listLessTrade functionality to show less
		/* $(document).on("click",".listLessTrade",function(){
			$(this).parents("td.business_card_common").find('.hiddenTradeDiv span').hide();
			$(this).text(' +More');
			$(this).addClass('listMoreTrades');
			$(this).removeClass('listLessTrade');
			
		}); */
		
		//listMoreTradesPop functionality to show more
		$(document).on("click",".listMoreTradesPop",function(){
			$(this).parent().find('.hiddenTempPopTrade').show();
			$(this).text(' -Less');
			$(this).addClass('listLessTradesPop');
			$(this).removeClass('listMoreTradesPop');
		});
		
		//listLessTradesPop functionality to show more
		/* $(document).on("click",".listLessTradesPop",function(){
			$(this).parent().find('.hiddenTempPopTrade').hide();
			$(this).text(' +More');
			$(this).addClass('listMoreTradesPop');
			$(this).removeClass('listLessTradesPop');
			  $('div.business_card_common span:gt(10)').hide();	
		}); */
		
    </script> 