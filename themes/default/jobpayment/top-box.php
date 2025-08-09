<div class="">							
							<div class="viewJobTopHeader ">
							<div class="heading-type-main">
	<h3 class="title"><?php echo $title;?></h3>
	</div>
	<div class="groupSection-1">
    	<h3><a href="<?php echo site_url('view-client/'.$infoJobRecord[0]['ClientID']);?>">Client</a></h3>
        <div class="detls-grp">
			<div class="form-group">
		<div class="view-job-information-person-info dropdown">
					<?php /*<div  class="dropdown-toggle  viewjob-person-heading " data-toggle="dropdown"> <?php if($infoJobRecord[0]['ClientName']){ echo $infoJobRecord[0]['ClientName']."<br>"; } else {   echo 'na<br>';     }?></div>*/?>
					
						<div class="col-md-100">
							<div class="user_detail_top">
							<div class="user_detail_pic">
									<img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" >
								</div>
							   <div class="user_details">            
								<a href="<?php echo site_url('view-client/'.$infoJobRecord[0]['ClientID']);?>" target="_blank"><?php echo $infoJobRecord[0]['ClientName'];?></a> 
								
								
								<?php if($infoJobRecord[0]['ClientEmail']){ ?>
						<p><a href="mailto:<?php echo $infoJobRecord[0]['ClientEmail'];?>" style="text-decoration:underline;"><?php  echo $infoJobRecord[0]['ClientEmail']."<br>";?></a></p>
				<?php } 
				$clientPhones = getClientAllPhoneNumbers($infoJobRecord[0]['ClientID']);?>
				 <span><?php 
					 if(isset($clientPhones) ) {
					  foreach($clientPhones as $phone){
						  	echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
					  }     
					 } 
					 
				?>
				
										
								</div>
								
								
							</div>
						</div>
					   
					 
					
				</div>	
			</div>
        </div>
 	</div>
	
	<div class="groupSection-1">
    	<h3><a href="#<?php //echo site_url('view-people/'.$JobRecord[0]['SalePersonID']);?>">Sales Rep.</a></h3>
        <div class="detls-grp">
			<div class="form-group">
			<?php 
			foreach($getAssignedPerson as $assign) {
			if($assign['RoleID']== COMPANY_ROLE_SALEPERSON ) { ?>
		<div class="view-job-information-person-info dropdown">
					<?php /*<div  class="dropdown-toggle  viewjob-person-heading " data-toggle="dropdown"><?php
					 if($assign['PersonName']){      
					  echo $assign['PersonName'];     
					 } else {     
					  echo 'NA	<br>';     
					 }     
					 ?> </div>*/?>
					 
						<div class="col-md-100">
							<div class="user_detail_top">
							<div class="user_detail_pic">
									<img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" >
								</div>
								
							   <div class="user_details">            
								<a href="<?php echo site_url('view-people/'.$assign['PersonID']);?>" target="_blank"><?php echo $assign['PersonName'];?></a> 
								<?php if($assign['PersonEmail']!="" && $assign['PersonEmail']!= NULL && $assign['PersonEmail']!= 'NULL') { ?><p><?php echo $assign['PersonEmail'];?></p> <?php } ?>
								<?php	$SalePersonPhones = getPersonPhoneNumbers($assign['PersonID']);								
								if(isset($SalePersonPhones) ) {
									foreach($SalePersonPhones as $phone){ 
										echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
									}     
								} ?>		
								</div>
								
							</div>
						</div>
					
					 
					
				</div>	<?php }		} ?>
			</div>
        </div>
 	</div>
	<div class="groupSection-1">
    	<h3><a href="<?php //echo site_url('view-people/'.$JobRecord[0]['AdjustorPersonID']);?>">Ins.info </a></h3>
        <div class="detls-grp">
			<div class="form-group">
			<?php foreach($getAssignedPerson as $assign) {
				if($assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER ) { ?>
				<div class="view-job-information-person-info">
					
					
						<div class="col-md-100">
							<div class="user_detail_top">
							<div class="user_detail_pic">
							
									<img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" >
								
							</div>
							   <div class="user_details">            
							
							<a href="#" target="_blank"><?php
								 if($assign['InsuranceCompanyName']){      
								  echo $assign['InsuranceCompanyName'];     
								 } else {  echo 'NA	<br>';  }  ?>
								</a> 
								
								
							<?php if($assign['InsuranceCompanyEmail']!="" && $assign['InsuranceCompanyEmail']!=NULL) { ?><p><?php echo $assign['InsuranceCompanyEmail'];?></p> <?php } ?>
							<?php
							$InsuranceCompanyPhone = getInsuranceCompanyPhoneNumbers($assign['InsurenceAdjustorID']);
							if(isset($InsuranceCompanyPhone) ) {
								foreach($InsuranceCompanyPhone as $phone){
									echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
							}     
							} 
							?>
							</div>
								
							</div>
						</div>
					
					 
				</div>	
				
				


				<?php }		} ?>
			</div>
        </div>
 	</div>
	
	<div class="groupSection-1">
    	<h3><a href="<?php //echo site_url('view-people/'.$JobRecord[0]['AdjustorPersonID']);?>">Adjustor</a></h3>
        <div class="detls-grp">
			<div class="form-group">			
			<?php 
			foreach($getAssignedPerson as $assign) {
				if($assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER ) { ?>
				<div class="view-job-information-person-info dropdown">
					<?php /*<div  class="dropdown-toggle  viewjob-person-heading " data-toggle="dropdown">
					<?php if($assign['PersonName']){ echo $assign['PersonName'];  } else {  echo 'NA	<br>';   } ?> </div>*/?>
					
						<div class="col-md-100">
							<div class="user_detail_top">
							<div class="user_detail_pic">
									<img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" >
								</div>	
							   <div class="user_details">            
								<a href="<?php echo site_url('view-people/'.$assign['PersonID']);?>" target="_blank"><?php echo $assign['PersonName'];?></a> 
							<?php if($assign['PersonEmail']!="" && $assign['PersonEmail']!=NULL) { ?><p><?php echo $assign['PersonEmail'];?></p> <?php } 
								$PersonPhones = getPersonPhoneNumbers($assign['PersonID']);								
								 if(isset($PersonPhones) ) {
								  foreach($PersonPhones as $phone){ 
									  echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
								  }     
								 } 
					 				?>
								</div>
															
							</div>
						</div>
					
					 
				</div>		<?php }			} ?>
			</div>
        </div>
 	</div>
 	</div>
 </div>