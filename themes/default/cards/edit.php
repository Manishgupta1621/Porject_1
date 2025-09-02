<?php //pr($this->session->userdata);
$UserRoleID = $CardDetails['UserRoleID'];
$CategoryID = $CardDetails['CategoryID'];
include 'checkRole.php';
$CustomLines = getCustomLines($CardDetails['BusinessCardID']);?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>	


<script type="text/javascript">
 $(function(){
		 $("#phone_number").mask("999-999-9999");
		 });
		 function cardCreate(SectionID , SectionValue){	
					var USER_ROLE_FREE_USER = '<?php echo USER_ROLE_FREE_USER;?>';
					var USER_ROLE_PROFESSIONAL_USER= '<?php echo USER_ROLE_PROFESSIONAL_USER;?>';
					var USER_ROLE_BUSINESS_USER= '<?php echo USER_ROLE_BUSINESS_USER;?>';var USER_ROLE_INFORMATIONAL_USER = '<?php echo USER_ROLE_INFORMATIONAL_USER;?>';

					if(SectionID=='card_city'){

						$("#"+SectionID).html(SectionValue+',');
					}else if(SectionID=='card_state'){	
						$("#"+SectionID).html(SectionValue+',');
					}else if (SectionID=='card_address'){	
						if(SectionValue == 'Select Address'){
							$("#"+SectionID).html('');	
						}else{	
							$("#"+SectionID).html(SectionValue+',');
						}	
					}else if(SectionID=='user_type_id'){	
							var user_role = $("#user_role").val();

							var category = $("#category").val();
							var categoryText = $("#category option:selected").text();
							var categoryText = categoryText.substr(0, 1);
							$("#"+SectionID).removeClass('purple_clr');
							$("#"+SectionID).removeClass('orange_clr');
							$("#"+SectionID).removeClass('pink_clr');	
							$("#"+SectionID).removeClass('purple_clr');
						if(user_role==USER_ROLE_PROFESSIONAL_USER){
							$("#"+SectionID).html('P');	
						}else if(user_role==USER_ROLE_FREE_USER){	
						if(category!=""){		
							$("#"+SectionID).addClass('orange_clr');	
							$("#"+SectionID).html(categoryText);	
						}else{			
							$("#"+SectionID).addClass('orange_clr');	
							$("#"+SectionID).html('U');	
						}					
						}else if(user_role==USER_ROLE_BUSINESS_USER){	
						if(category!=""){	
								$("#"+SectionID).addClass('pink_clr');
								$("#"+SectionID).html(categoryText);
						}
						}else if(user_role==USER_ROLE_INFORMATIONAL_USER){
							if(category!=""){	
									$("#"+SectionID).addClass('purple_clr');	
									$("#"+SectionID).html(categoryText);	
							}else{		
									$("#"+SectionID).addClass('purple_clr');
									$("#"+SectionID).html('U');	
							}			
						}else {	
							$("#"+SectionID).addClass('purple_clr');
							$("#"+SectionID).html(categoryText);	
						}	
					//alert(user_role)		//alert(category)	
					//$("#"+SectionID).html(SectionValue+',');
					}else{	
						$("#"+SectionID).html(SectionValue);

					}	
		 }
						 </script>
						 
						 
						 
						 <form method="post" action="<?php echo site_url('cards/edit/'.$cardId)?>" id="CompanyForm" name="CompanyForm">
						 <div id="vendorpage_one">
						 <div id="vendorpage">
						 <div class="table-responsive">
						 <h2 class="thin"> Edit Business Card</h2>
						 </div>  
						 <div class="container text-center">
						 <div class="addbusinesscard">
						 <div class="row cold_row">
						 <div class="col-md-33 arrowrightleft"></div> 
						 <div class="col-md-35">  
						 <div class="col-md-100">
						 <div class="box 1" id="businessBoxId_1">	
						 <div class="row">			
						 <div class="col-md-100 left">
						 <div class="custm-crd">	
						 <label class="pround">	
						 <?php if(isset($CardRoleDetails) && $CardRoleDetails!=""){	
						 echo '<div>';	
						 foreach($CardRoleDetails as $cardrole){
							 if($cardrole['PersonRoleID']==COMPANY_ROLE_SALEPERSON){		
							 echo '<span class="span_aboground">S</span>';	
							 }elseif($cardrole['PersonRoleID']==COMPANY_ROLE_MANAGER){		
							 echo '<span class="span_aboground">M</span>';	
							 }elseif($cardrole['PersonRoleID']==COMPANY_ROLE_SUBCONTRACTOR){		
							 echo '<span class="span_aboground">C</span>';		
							 }elseif($cardrole['PersonRoleID']==COMPANY_ROLE_INSURANCEADJUSTER){	
							 echo '<span class="span_aboground">I</span>';	
							 }elseif($cardrole['PersonRoleID']==COMPANY_ROLE_OWNER){		
							 echo '<span class="span_aboground">O</span>';	
							 }							
							 }		
							 echo '</div>';	
							 }		

							 ?>		
							 <?php //echo $user_type_section;?>	
							 <img class="holderimg pull-left cutm-mrng" src="<?php echo SITE_THEME;?>default/assets/images/Author-icon1.png" alt="img">	

<span id="card_company"> <?php echo $CardDetails['CompanyName'];?>
</span>									

<span id="card_address">
<?php 
	foreach($company_address as $address) { 	
		if($CardDetails['CompanyLocationID']==$address['ID']){							
			echo $address['AddressLine1'].','.$address['AddressLine2'].' '.$address['City'].', '.$address['State'].', '.$address['Zip'];	
		}			
	}
	?>
</span>																																				

<span id="card_name_phone">																	

<span id="card_firstname"><?php echo $CardDetails['NickName'];?>
</span>									

<span id="card_phonenumber"><?php echo $CardDetails['Number'];?> 
</span>									
</span>																		

<span id="card_advertisement">									<?php if(isset($CustomLines) && is_array($CustomLines) && count($CustomLines)>0) { 									foreach($CustomLines as $line) {																		?>									

<p id="card_custom-line-<?php echo $line['LineOrder'];?>"><?php echo $line['Note'];?> </p>																			<?php } } else { ?>											

<p id="card_custom-line-1"></p>													

<p id="card_custom-line-2"></p>														

<p id="card_custom-line-3"></p>											<?php } ?>									
</span>									
</label>							
</div>						
</div>					
</div>				
</div>        
</div>            
</div>        

<div class="col-md-32 arrowrightright">
</div>            
</div>			
<br>            

<div class="col-md-100 col-md-offset-0 col-sm-98 col-sm-offset-2">  

<div class="panel panel-default">    

<div class="panel-body">              

<div class="row">          

<div class="col-md-100">            

<div class="top-margin clearfix">          

<div class="col-md-100">              

<div class="col-md-50 top-margin">          
<label class="col-md-30 text-left">Nick Name: 

<span class="text-danger">*
</span>
</label>          

<div class=" col-md-50"> 
<input type="text" name="nick_name" id="nick_name" value="<?php echo $CardDetails['NickName'];?>" class="form-control" onkeyup="cardCreate('card_firstname',this.value);" maxlength="25">		  <?php echo form_error('nick_name','

<p class="error">','</p>');?>		  
</div>        
</div>        

<div class="col-md-50 top-margin">           
<label class="col-md-30 text-left">Company : 

<span class="text-danger">*
</span>
</label>          

<div class=" col-md-50">                
<input type="text" name="company_name" id="company_name" value="<?php echo $CardDetails['CompanyName'];?>" class="form-control" onkeyup="cardCreate('card_company',this.value);">              
</div>        
</div>		

<div class="col-md-50 top-margin">          
<label class="col-md-30 text-left">Phone Number: 

<span class="text-danger">*
</span>
</label>          

<div class=" col-md-50">                
<input type="text" name="phone_number" id="phone_number" value="<?php echo $CardDetails['Number'];?>" class="form-control" onkeyup="cardCreate('card_phonenumber',this.value);" maxlength="15">				<?php echo form_error('phone_number','

<p class="error">','</p>');?>              
</div>        
</div>                
				 

<div class="col-md-50 top-margin">          
<label class="col-md-30 text-left">Address: 

<span class="text-danger">*
</span>
</label>          

<div class=" col-md-50">                
<select class="form-control" onchange="cardCreate('card_address',this.options[this.selectedIndex].text);" name="address">				

<option value="0">Select Address</option>				<?php 			
	if(isset($company_address) && $company_address!=""){
		foreach($company_address as $address) { 	
		$AddressSelected  = '';			
		if($CardDetails['CompanyLocationID']==$address['ID']){
			$AddressSelected = 'selected="selected"';	
			}			
			?>				

<option value="<?php echo $address['ID'];?>" <?php echo $AddressSelected;?>>
<?php echo $address['AddressLine1'].','.$address['AddressLine2'].' '.$address['City'].', '.$address['State'].', '.$address['Zip']?></option>			<?php }
 } ?>				
</select>              
</div>        
</div>				

<div class="col-md-100 top-margin">          
<label class="col-md-15 text-left">Company Role: 

<span class="text-danger">*
</span>
</label>          

<div class=" col-md-75 text-left" ><?php if(isset($company_roles) && $company_roles!=""){	
			$i=0;	
			foreach($company_roles as $company_role) {	
				$RoleSelected  = '';	
				foreach ($CardRoleDetails as $CardRoleDetail){	
					if($CardRoleDetail['PersonRoleID']==$company_role['ID']){
						$RoleSelected = 'checked="checked"';
					}		
				}	
				?>				
<input type='checkbox' name='role_id[]' id='role_id[]' value='<?php echo $company_role['ID'];?>' <?php echo $RoleSelected;?> ><?php echo $company_role['Name'];?>
<?php $i++; 
} 
} ?>			                              
</div>        
</div>		
						<?php if(isset($CustomLines) && is_array($CustomLines) &&  count($CustomLines) > 0) { 		foreach($CustomLines as $line) {
							?>		

<div class="col-md-100 top-margin">           
<label class="col-md-15 text-left">Custom Line <?php echo $line['LineOrder'];?>: 

<span class="text-danger">*
</span>
</label>          

<div class=" col-md-75">                
<input type="text" name="custom-line[<?php echo $line['LineOrder'];?>]" id="custom-line-<?php echo $line['LineOrder'];?>" value="<?php echo $line['Note'];?>" class="form-control" onkeyup="cardCreate('card_custom-line-<?php echo $line['LineOrder'];?>',this.value);" maxlength="47">          
</div>        
</div>		<?php } } else { ?>						

<div class="col-md-100 top-margin">           
<label class="col-md-15 text-left">Custom Line 1: 

<span class="text-danger">*
</span>
</label>          

<div class=" col-md-75">                
<input type="text" name="custom-line-one" id="custom-line-1"  class="form-control" onkeyup="cardCreate('card_custom-line-1',this.value);" maxlength="47">          
</div>        
</div>		

<div class="col-md-100 top-margin">           
<label class="col-md-15 text-left">Custom Line 2: 

<span class="text-danger">*
</span>
</label>          

<div class=" col-md-75">                
<input type="text" name="custom-line-two" id="custom-line-2" value="" class="form-control" onkeyup="cardCreate('card_custom-line-2',this.value);" maxlength="47">          
</div>        
</div>		

<div class="col-md-100 top-margin">           
<label class="col-md-15 text-left">Custom Line 3: 

<span class="text-danger">*
</span>
</label>          

<div class=" col-md-75">                
<input type="text" name="custom-line-three" id="custom-line-3" value="" class="form-control" onkeyup="cardCreate('card_custom-line-3',this.value);" maxlength="47">          
</div>        
</div>					<?php } ?>				
<input type="hidden" name="UserRoleID" value="<?php echo $UserRoleID ;?>">		
<input type="hidden" name="CategoryID" value="<?php echo $CategoryID ;?>">		
<input type="hidden" name="PhoneTableID" value="<?php echo $CardDetails['PhoneTableID'] ;?>">		<?php			foreach($CardRoleDetails as $key=>$value) {					if($key==0){						$BusinessCardRoleID = $value['PersonRoleID'];					}else{						$BusinessCardRoleID .= ','.$value['PersonRoleID'];					}				}		?>		
<input type="hidden" name="BusinessCardRoleID" value="<?php echo $BusinessCardRoleID?>">		
<input type="hidden" name="AddressTableID" value="<?php echo $CardDetails['AddressTableID'] ;?>">		           
</div>            
</div>                     
</div>          
</div>        
<hr>        
<hr>         
</div>  
</div>
</div>            

<div class="row">          

<div class="col-lg-100 text-center col-sm-offset-0">		    <button type="submit" class="btn btn-action create_card">Update Card</button>          
</div>        
</div>            
</div>    
</div>  
</div>
</div>	
							 
</form>