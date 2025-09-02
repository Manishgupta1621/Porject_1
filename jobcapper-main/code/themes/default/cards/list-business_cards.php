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
		<div id="vendorpage">
<div class="maintopbg jobbg1">	
<div class="container text-center">
<div class="page-name-display"><h2>Business <strong>Cards</strong></h2></div>
 <div class="text-left page-name-btns"><input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn btn-action"></div>
<div class="clear invis"></div>
</div>
</div>	
		<div class="custom-change-width">
		 <div class="add_deletepaging row col-md-100 postnRelatve">
		<?php include 'searchform.php';?>
    </div></div>
        <div class="container text-center">
	<div class="adminOuter">
		<?php if($this->session->flashdata('message')){ ?><div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div><?php } ?>
		<div class="clear invis">&nbsp;</div>
		<div class="col-md-100">
		<div class="table-responsive">	
		
	    	<table class="table zredstyle nomar table-bordered table-striped font-table" id="vendorpagetop">
	      	<thead>
	        <tr class="txtalighright">
			<th>Favorite</th>
			 <!--<th>Username</th>-->
			 
			 <th> Name</th>
			  <!--<th>Company Name</th>-->
			  <th>Skills</th>
			  <!--<th>Phone </th>
			  <th>Address </th>-->
			  <th style="min-width:170px;">Action</th>
			  <th style="min-width:170px;">Icon</th>
			  </tr>
	      </thead>
	      <tbody> 
			<?php 
			//pr($cardRecords);die;
		if(check_privileges('business-cards')==true){
			//echo "<pre>";print_r($cardRecords);die;
			if(isset($cardRecords) && $cardRecords!="") {
				foreach($cardRecords as $record){ ?>
				<tr >
				<?php ($record['isFavorite']==0)?$isFavoriteImage='fav_filter.png':$isFavoriteImage='fav_active.png';?>
					  <td align="center" id="fav_td_<?php echo $record['ProfileID'];?>">
						<img onclick="setFavUnFavorite(this)" data-id="<?php echo $record['ProfileID'];?>" data-type="<?php echo $isFavoriteImageTYpe?>" src="<?php echo SITE_THEME;?>default/cards/images/<?php echo $isFavoriteImage?>" alt="" />
					</td>
				 <!--<td class="text-success business_card_common" ><?php //echo $record['Username'];?></td>-->
				 
				 
				 <td class="text-success business_card_common" ><?php echo $record['FirstName']." ".$record['LastName'] ;?></td>
			  
			   <!--<td class="text-success business_card_common" ><?php //echo $record['CompanyName'];?></td>-->
			     <td class="text-success"  >
				 <span data-toggle="tooltip" title="<?php echo $record['SkillName'];?>">
				 <?php
				$SkillName = $record['SkillName'];
				$SkillSet = explode(",",$SkillName);
				if(isset($SkillSet[0])){
					echo $SkillSet[0];
				}
				?></span>
				</td>
			   <!--<td class="text-success" ><?php 
			   /*if(strlen(trim($record['Number'])) == 8) {				   
				    echo "(".$record['AreaCode'].")-".$record['Number'];
					}else {
				   if($record['Number']!=""){
					    echo "(".substr($record['Number'],0,3).")".substr($record['Number'],3,10);
						   }
*/
			   
			  ?></td>
			   <td class="text-success" ><?php //echo $record['AddressLine1'];?> <?php //echo $record['AddressLine2'];?><?php //echo $record['City'];?>, <?php //echo $record['State'];?> <?php //echo $record['Zip'];?> </td>-->
			   
			  
			<td class="text-success "  >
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
								<li class="jobcapper-handshake"><a href="javascript:void(0)" onclick="ShowWaitingMessage('<?php echo $record['BusinessCardUserID'];?>','handshake')"  id="<?php echo $record['BusinessCardUserID'];?>-send-handshake" class="" data-id="InsuranceAdjustor" data-target="#myModal_1">Handshake Sent</a></li>
						<?php }elseif($checkFriend['Status']==FRIENDSHIP_REJECT){ ?>
							<li class="jobcapper-rejected"><a href="javascript:void(0)" class=""  >Rejected</a></li>			 
					<?php }else {		?>
					<li class="jobcapper-break"><a href="javascript:void(0)" class="" id="<?php echo $record['BusinessCardUserID'];?>-breakHandshake" onclick="BreakHandshake('<?php echo $record['BusinessCardUserID'];?>');" >Break</a></li>
					<?php } }else {?> 
					<li class="jobcapper-send-handshake"><a href="javascript:void(0)" class="" id="<?php echo $record['BusinessCardUserID'];?>-SendHandshake" onclick="SendHandshake('<?php echo $record['BusinessCardUserID'];?>');">Send Handshake</a></li>
					<?php }
					if($record['KeyStatus'] == KEY_STATUS_PENDING){ ?>
						<li class="jobcapper-key-awaiting"><a href="javascript:void(0)" onclick="ShowWaitingMessage('<?php echo $record['BusinessCardUserID'];?>','key-request')"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="btn-small-black key-awaiting" data-id="InsuranceAdjustor" data-target="#myModal_1">Key Awaiting</a></li>
					<?php }elseif($record['KeyStatus'] == KEY_STATUS_APPROVE){
							if(check_privileges('business-card-change-key')==true){ ?>
							<li class="jobcapper-change-key"><a href="javascript:void(0)" onclick="ChangeKey('<?php echo $record['BusinessCardUserID'];?>','<?php echo $record['CompanyKeyID'];?>')"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-target="#myModal_1">Change Key</a></li>
					<?php } }elseif($record['KeyStatus'] == KEY_STATUS_REJECT){ ?>
						<li class="jobcapper-rejected"><a href="javascript:void(0)"   id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-target="#myModal_1">Rejected</a></li>
					<?php }else {
							if(check_privileges('business-card-give-key')==true){
								if($AvailableKey==''){ ?>
								<li class="jobcapper-give-key"><a href="javascript:void(0)" onclick="nokeys(<?php echo $record['BusinessCardUserID'];?>,'<?php echo $AvailableKey;?>')"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-target="#myModal_1">Give Key</a></li>
							<?php }else { ?>
								<li class="jobcapper-give-key"><a href="javascript:void(0)" onclick="GiveKey(<?php echo $record['BusinessCardUserID'];?>)"  id="<?php echo $record['BusinessCardUserID'];?>-key_permission" class="" data-id="InsuranceAdjustor" data-target="#myModal_1">Give Key</a></li>
						<?php } } } ?>	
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
						 </ul></div>
				 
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
			<?php } }else { ?>
				<tr>
	          <td    class="text-success" colspan="4" align="center" style="text-align:center">No Records found in database </td>
	        </tr>
			<?php } ?>
	        <tr>
	         <td    class="text-success" colspan="3" align="center" style="text-align:center"><?php echo $paginglinks;?> </td> 
			 <td style="text-align:right" ><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></td>
	        </tr>
		<?php } ?>
	      </tbody>
	    </table>
		 </div>
		</div>
		 <div class="col-md-100">&nbsp;</div>	
		
    </div>
    </div>
	<div class="modal fade" id="myModal_info" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
	<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>	
	
	 <script type="text/javascript">
		$(document).ready(function(){
		  $('[data-toggle="tooltip"]').tooltip();
		});
    </script>