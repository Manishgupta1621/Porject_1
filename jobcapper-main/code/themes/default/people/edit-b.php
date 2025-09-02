<?php include('peopleJS.php');?>
<script src="<?php echo SITE_THEME;?>default/assets/js/1.10.2jquery.min.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script><!-- just necessary for syntax highlight -->
<script type="text/javascript">
$(function(){
$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
$("#phone_number").mask("(999)-999-9999");
$("#people_type1").prop("disabled", true);
});
function checkAdjuster(){
if($("#adjuster").is(':checked')){
$("#insurance_company").val('Insurance Company 1');
$("#InsuranceCompany").show();
} else {
$("#insurance_company").val('');
$("#InsuranceCompany").hide();
}
}
</script>
<?php		
$adjusterChecked ='';
if(isset($PeopleDetails[0]['insuranceadjusterID']) && $PeopleDetails[0]['insuranceadjusterID']!="")  {
$adjusterChecked = 'checked="checked"';
?>	
<script type="text/javascript">
$(function(){
$("#InsuranceCompany").show();
});
</script>	
<?php } ?><?php	$installerChecked ='';	if(isset($PeopleDetails[0]['CompanyRoleID']) && $PeopleDetails[0]['CompanyRoleID']=="3")  {		?>	<script type="text/javascript"> $(function(){		$("#Installer").show(); });</script>	<?php } ?>
<div id="add_venderpage">
<div class="maintopbg vendorbg1">
<div class="zspacer mobile"></div>
<div class="ztitlesep bgred col-md-31">
<h2>People Management - <?php echo $title; ?></h2>
</div>
<div class="clear invis"></div>
</div>

<div class="table-responsive">
<!--Add People-->
<div class="col-md-100 col-md-offset-0 col-sm-8 col-sm-offset-2">
<hr>
<form name="editPeople" id="editPeople" method="post" action="<?php echo site_url('edit-people/'.$PeopleDetails[0]['PersonID']) ?>">
<div class="row">
<h3 class="title">People Management Details</h3>
<div class="col-md-100">
<!--first col-->
<div class="col-md-50">
<input type="hidden" name="addressID" value="<?php echo $PeopleDetails[0]['addressID'] ?>">
<div class="top-margin clearfix">
<label class="col-md-30 col-md-offset-10">First Name: <span class="text-danger">*</span></label>
<div class=" col-md-40">
<input type="text" name="firstname" id="firstname" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['FirstName'] ?>"><?php echo form_error('firstname','<p class="error">','</p>');?></div>	</div>
<div class="top-margin clearfix">
<label class="col-md-30 col-md-offset-10">Last Name: <span class="text-danger">*</span></label>
<div class=" col-md-40"><input type="text" name="lastname" id ="lastname" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['LastName'] ?>"><?php echo form_error('lastname','<p class="error">','</p>');?></div>
</div>
<div class="top-margin clearfix">
<label class="col-md-30 col-md-offset-10">Email Address: </label>				<div class=" col-md-40"><input type="text" name="emailaddress" id ="emailaddress" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['EmailAddress'] ?>"><?php echo form_error('emailaddress','<p class="error">','</p>');?></div>								
</div>
<?php	$people_type = $PeopleDetails[0]['CompanyRoleID']; ?>
<div class="top-margin clearfix">
<div class="col-md-100">
<label class="col-md-30 col-md-offset-10">Type:<span class="text-danger">*</span></label>
<div class=" col-md-40">
<input type="hidden" name="people_type" value="<?php echo $people_type;?>">
<select class="form-control" name="people_type1" id="people_type1" onchange="show_commission(this.value);">
<option value=""></option>

<?php 
foreach($CompanyRole as $companyRole) { 
$selectedPeopleType = '';
if(isset($people_type) && $people_type!="" && $people_type == $companyRole['ID']) {
$selectedPeopleType = 'selected="selected"';}
echo '<option value="'.$key.'" '.$selectedPeopleType.'>'.$companyRole['Label'].'</option>';
}			
?>
<option value="4" <?php if($people_type==4){echo 'selected';}?>>Insurance Adjuster</option>
</select><?php echo form_error('people_type','<p class="error">','</p>');?>
</div>
</div>
</div>	
<?php /*<div class="top-margin clearfix">									<label class="col-md-30 col-md-offset-10">Adjuster: <span class="text-danger">*</span></label>									<div class=" col-md-40"><input type="checkbox" name="adjuster" id="adjuster" maxlength = "100" onclick="checkAdjuster()" <?php echo $adjusterChecked ;?>>&nbsp;Insurance Adjuster</div>								</div>								
<?php */ ?>
<div class="top-margin clearfix" id="InsuranceCompany" style="display:none;">
<label class="col-md-30 col-md-offset-10">Insurance Company: </label>
<div class=" col-md-40">
<select id="insurance_company" name="insurance_company" class="form-control">
<?php 
foreach($InsuranceCompanies as $company){
$selectedCompany = '';
if(isset($PeopleDetails[0]['InsuranceCompanyID']) &&$PeopleDetails[0]['InsuranceCompanyID'] && $PeopleDetails[0]['InsuranceCompanyID'] == $company['ID']) 
{
	$selectedCompany = 'selected="selected"';
}
echo '<option value="'.$company["ID"].'" '.$selectedCompany.' >'.$company["Name"].'</option>';				
} ?>		
</select>
</div>
</div>
<div class="top-margin clearfix" id="Installer" style='display:none'>									
<label class="col-md-30 col-md-offset-10">Installer: </label>									
<div class=" col-md-40">
<input type='radio' name='installer' <?php if($PeopleDetails[0]['IsInstaller']=='yes') echo 'checked'; ?> value='yes'>Yes									
<input type='radio' name='installer' <?php if($PeopleDetails[0]['IsInstaller']=='no') echo 'checked'; ?> value='No'>No									   </div>								 
</div>
<div class="top-margin clearfix">
<label class="col-md-30 col-md-offset-10">Address Line 1:</label>
<div class=" col-md-40">
<input type="text" maxlength = "100" name="address1" class="form-control" value="<?php echo $PeopleDetails[0]['AddressLine1'] ?>"><?php echo form_error('address1','<p class="error">','</p>');?>
</div>
</div>								
<div class="top-margin clearfix">									
<label class="col-md-30 col-md-offset-10">Address Line 2:</label>
<div class=" col-md-40"><input type="text" maxlength = "100" name="address2" class="form-control" value= "<?php echo $PeopleDetails[0]['AddressLine2'] ?>"><?php echo form_error('address2','<p class="error">','</p>');?>
</div>								
</div> 								
<div class="top-margin clearfix">
<div class="col-md-100">
<label class="col-md-30 col-md-offset-10">City:</label>
<div class=" col-md-40">
<input type="text" name="city" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['City'] ?>"><?php echo form_error('city','<p class="error">','</p>');?>
</div>
</div>
</div>  
<div class="top-margin clearfix">
<div class="col-md-100">
<label class="col-md-30 col-md-offset-10">State:</label>
<div class=" col-md-40">
<select class="form-control" name="state">
<?php foreach($States as $state) { ?>
<!--<option>Texas</option>-->																		
<option value="<?php echo $state['state_code'];?>"<?php if($state['state_code'] == $PeopleDetails[0]['State']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>
<?php } ?>	
</select>
</div> 
</div>
</div>  
</div> 
<!--end first col-->
<!--second col-->
<div class="col-md-50">
<div class="top-margin clearfix">
<label class="col-md-30 col-md-offset-10">Zip:</label>					
<div class=" col-md-40">
<input type="text" class="form-control" name="zipcode" id="zipcode" maxlength = "5" value="<?php echo $PeopleDetails[0]['Zip'] ?>"  ><?php echo form_error('zipcode','<p class="error">','</p>');?>
</div>	
</div>
<!--Start Phone-->
<div class="top-margin clearfix">
<div class="greybg">
<div id="msg">
<?php
if(!empty($PeoplePhoneData[0]['phoneID'])){
$i=1;
$countnum=''; 
foreach($PeoplePhoneData as $phone_num){
?>						
<div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100">
<input type="hidden" id="phoneid<?php echo $i ?>" name="phoneid[<?php echo $i ?>]" value="<?php echo $phone_num['phoneID'] ?>">
<div class=" col-md-50 ">
<input type="hidden" id="areacode<?php echo $i ?>" name="areacode[<?php echo $i ?>]" value="<?php echo $phone_num['AreaCode'] ?>">
<input type="hidden" id="phonenumber<?php echo $i ?>" name="phonenumber[<?php echo $i ?>]" value="<?php echo $phone_num['Number'] ?>">(<?php echo $phone_num['AreaCode'] ?>)-<?php echo $phone_num['Number'] ?>
</div>												
<div class="col-md-25">
<input type="hidden" id="phonetype<?php echo $i ?>" name="phonetype[<?php echo $i ?>]" value="<?php echo $phone_num['PhoneType'] ?>"><?php echo $phone_num['PhoneType'] ?>						
</div>												
<div class=" col-md-25">
<a class="btn btn-info btn-xs" href="javascript:void(0)" onclick="edit_phone(<?php echo $i ?>)">Edit</a>
<a id="delphone_<?php echo $i ?>"" class="btn btn-danger btn-xs" href="javascript:void(0)" onclick="remove_rec(<?php echo $i ?>)">Delete</a>		</div>
</div>																		<?php
$countnum = $i;
$i++; } $countnum = $countnum+1; 
} ?>
</div>

<div class="row">
<div id="err_ph" style="display:none;">Please enter Phone number</div>
 
<div class="top-margin clearfix">
<label class="col-md-20">Phone:</label>
<div class=" col-md-50"> 	
<input type="text" id="phone_number" name="phone_number" class="form-control">
</div> 
</div>									                                    
<div class="top-margin clearfix">
<label class="col-md-20">Type:</label>
<div class=" col-md-50"> 	
<select name="phone_type" id="phone_type" class="form-control">			
<?php foreach($PhoneTypes as $type) { ?>
<option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>
<?php } ?>
</select>
</div>									
<input type="hidden" id="countnum" name="countnum" value="<?php echo isset($countnum)?$countnum:1; ?>"> 
</div>																		 
<div class="clearfix">
<div class=" col-md-20"><label class="col-md-20">&nbsp;</label></div>                                    
<div class=" col-md-35">					
<input type="hidden" name="phoneID" id="phoneID">
<input type="button" id="submit_phone" class="btn btn-action redbtn" value="Save" onclick="temp_save()" > 
<input type="button" id="cancel_phone" class="btn btn-action blackbtn" value="Cancel" > 
</div>     
</div> 
</div>
</div>
</div>
<!--End Phone-->
<div class="top-margin clearfix">	
<label class="col-md-30 col-md-offset-10">Social Security Number: </label>									
<div class=" col-md-40">
<input type="text" name="social_security_num" id="social_security_num" class="form-control" value="<?php echo $PeopleDetails[0]['SocialSecurityNumber'] ?>"><?php echo form_error('social_security_num','<p class="error">','</p>');?></div>								
</div>	
<div class="top-margin clearfix">
<label class="col-md-30 col-md-offset-10">Driver’s License Number: </label>									
<div class=" col-md-40"><input type="text" name="driver_license_num" id="driver_license_num" maxlength = "20" class="form-control" value="<?php echo $PeopleDetails[0]['DriverLicenseNumber'] ?>"><?php echo form_error('driver_license_num','<p class="error">','</p>');?></div>	
</div>	
<div class="top-margin clearfix">	
<label class="col-md-30 col-md-offset-10">Note:</label>
<div class=" col-md-40">								
<textarea class="form-control" name="note"><?php echo $PeopleDetails[0]['Note'] ?></textarea>
</div> 
</div>
</div>
<!--end second col-->
</div>
</div>
<?php if(isset($PeopleDetails[0]['salespersonID']) && $PeopleDetails[0]['salespersonID'] != '' ){
$displaytype = "style='display:block;'";
}else{ 
$displaytype = "style='display:block;'";					                  
}	
?>	
<div class="row" id="commission_div" <?php echo $displaytype; ?>> 
<div class="col-md-100 zsecondsection margin-top-40">
<h3 class="title">Company Details</h3>
<div class="top-margin clearfix">
<div class="col-md-26" >
<label class="col-md-offset-5 fleft">Commission on Profit </label>										
<div class="col-md-offset-5 fleft">
<?php echo $PeoplePaymentSettingData->CommissionOnProfit;?>%
</div>	
</div>
<div class="col-md-48">
<label class="fleft">Override : 
<span class="text-danger">*
</span>
</label>
<div class="col-md-offset-5 fleft">
<input type="text" class="form-control perMask" name="CommissionOnProfit" value="<?php if($PeopleDetails[0]['CommissionOnProfit']) { echo $PeopleDetails[0]['CommissionOnProfit']; } else { echo '0.00';} ?> %" id="phone">
<?php echo form_error('CommissionOnProfit','<p class="error">','</p>');?>	
</div>
</div>	
</div>


<div class="top-margin clearfix">
<div class="col-md-26" >
<label class="col-md-offset-5 fleft">Commission on Gross </label>
<div class="col-md-offset-5 fleft"><?php echo $PeoplePaymentSettingData->CommissionOnGross;?>%</div>
</div>
<div class="col-md-48">
<label class="fleft">Override : 
<span class="text-danger">*
</span>
</label>
<div class="col-md-offset-5 fleft">
<input type="text" class="form-control perMask" name="CommissionOnGross"  value="<?php if($PeopleDetails[0]['CommissionOnGross']) { echo $PeopleDetails[0]['CommissionOnGross']; } else { echo '0.00';} ?> %"></div><?php echo form_error('CommissionOnGross','<p class="error">','</p>');?>	
</div>
</div>	
	
<div class="top-margin clearfix">	
<div class="col-md-26" >	
<label class="col-md-offset-5 fleft">Management Fee </label>										
<div class="col-md-offset-5 fleft"><?php echo $PeoplePaymentSettingData->ManagementFee;?>%</div>
</div>
<div class="col-md-48">
<label class="fleft">Override : 
<span class="text-danger">*
</span>
</label>
<div class="col-md-offset-5 fleft">
<input type="text" class="form-control perMask" name="ManagementFee"  value="<?php if($PeopleDetails[0]['ManagementFee']) { echo $PeopleDetails[0]['ManagementFee']; } else { echo '0.00';} ?> %">
</div>
<?php echo form_error('ManagementFee','<p class="error">','</p>');?>		
</div>
</div>

	
<div class="top-margin clearfix">	
<div class="col-md-26" >	
<label class="col-md-offset-5 fleft">Overhead Cost </label>										
<div class=" col-md-offset-5 fleft"><?php echo $PeoplePaymentSettingData->OverheadCosts;?>%</div>	
</div>		
<div class="col-md-48">
<label class="fleft">Override : 
<span class="text-danger">*
</span>
</label>
<div class="col-md-offset-5 fleft">
<input type="text" class="form-control perMask" name="OverheadCosts"   value="<?php if($PeopleDetails[0]['OverheadCosts']) { echo $PeopleDetails[0]['OverheadCosts']; } else { echo '0.00';} ?> %">
</div><?php echo form_error('OverheadCosts','<p class="error">','</p>');?>									
</div>
</div>


							
<div class="top-margin clearfix">	
<div class="col-md-26" >	
<label class="col-md-offset-5 fleft">Draw on Client Payments </label>
<div class=" col-md-offset-5 fleft"><?php echo $PeoplePaymentSettingData->DrawOnClientPayments;?>%</div>	
</div>									
<div class="col-md-48">
<label class="fleft">Override : 
<span class="text-danger">*
</span>
</label>
<div class="col-md-offset-5 fleft">
<input type="text" class="form-control perMask" name="DrawOnClientPayments"   value="<?php if($PeopleDetails[0]['DrawOnClientPayments']) { echo $PeopleDetails[0]['DrawOnClientPayments']; } else { echo '0.00';} ?> %">
</div><?php echo form_error('DrawOnClientPayments','<p class="error">','</p>');?>									
</div>
</div>		
	
<div class="top-margin clearfix">	
<div class="col-md-26" >	
<label class="col-md-offset-5 fleft">Draw on Contract Amount </label>										
<div class="col-md-offset-5 fleft"><?php echo $PeoplePaymentSettingData->DrawOnContractAmount;?>%</div>
</div>					
<div class="col-md-48">
<label class="fleft">Override : 
<span class="text-danger">*
</span>
</label>
<div class="col-md-offset-5 fleft">
<input type="text" class="form-control perMask" name="DrawOnContractAmount"  value="<?php if($PeopleDetails[0]['DrawOnContractAmount']) { echo $PeopleDetails[0]['DrawOnContractAmount']; } else { echo '0.00';} ?> %">
</div><?php echo form_error('DrawOnContractAmount','<p class="error">','</p>');?>						
</div>
</div>		

</div>	
</div>
<hr>		
<div class="clearfix rowsep">&nbsp;</div>
<div class="row">
<div class="col-lg-78 text-center">
<button class="btn smallbtn btn-action redbtn" type="submit" onclick="return checkvalid();">Save</button>	
<button class="btn smallbtn btn-action blackbtn" type="button" onclick="window.location.href='<?php echo base_url();?>people-management'">Cancel</button>
</div>	
</div>	
</form>	
</div>	
</div>	
</div>     
<!--Add People END/-->  
</div>      
<div class="container text-center">  
</div>   
</div>