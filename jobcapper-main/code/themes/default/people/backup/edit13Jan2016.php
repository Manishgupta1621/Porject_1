<?php include('peopleJS.php');?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script><script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script><link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css"/><link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css"/><script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script><script type="text/javascript">$(function(){ 	$('#firstname').autocomplete({		source: function( request, response ) {  		$.ajax({  			url : '<?php echo site_url('people/autocomplete');?>',  			dataType: "json",  			method: 'post',			data: {			   peoplefirstname: request.term,			},			 success: function( data ) {				 response( $.map( data, function( item ) {									 return {						label: item.FirstName + ' '+item.LastName  ,						value: item.FirstName ,						data : item				}				}));			}  		});  	},  	autoFocus: true,   	minLength: 0,  	select: function( event, ui ) {		/*$('.job_client').val(ui.item.data.Name);		$('.client').val(ui.item.data.ClientID);	*/		//$('.client_first_name').val(ui.item.data.FirstName);		if(event.keyCode == 13) {			$("#lastname").val('');			}		var item = ui.item.data( "item.autocomplete" );		$("#lastname").focus();		}  });    $('#lastname').autocomplete({		source: function( request, response ) {  		$.ajax({  			url : '<?php echo site_url('people/autocomplete');?>',  			dataType: "json",  			method: 'post',			data: {			   peoplelastname: request.term,			},			 success: function( data ) {				 response( $.map( data, function( item ) {									 return {						label: item.LastName + ' '+item.FirstName  ,						value: item.LastName ,						data : item				}				}));			}  		});  	},  	autoFocus: true,   	minLength: 0,  	select: function( event, ui ) {		/*$('.job_client').val(ui.item.data.Name);		$('.client').val(ui.item.data.ClientID);	*/		//$('.client_first_name').val(ui.item.data.FirstName);		if(event.keyCode == 13) {			$("#lastname").val('');			}		var item = ui.item.data( "item.autocomplete" );		$("#lastname").focus();		}  });      $('#emailaddress').autocomplete({		source: function( request, response ) {  		$.ajax({  			url : '<?php echo site_url('people/autocomplete');?>',  			dataType: "json",  			method: 'post',			data: {			   people_email: request.term,			},			 success: function( data ) {				 response( $.map( data, function( item ) {									 return {						label: item.EmailAddress  ,						value: item.EmailAddress ,						data : item				}				}));			}  		});  	},  	autoFocus: true,   	minLength: 0,  	select: function( event, ui ) {				if(event.keyCode == 13) {			$("#emailaddress").val('');			}		var item = ui.item.data( "item.autocomplete" );		$("#emailaddress").focus();		}  });
  
  $('#address1').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('commoncontact/auto_complete_address');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   client_address1: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					

				 return {
						label: item.AddressLine1  ,
						value: item.AddressLine1 ,
						data : item
				}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {
		
		if(event.keyCode == 13) {
			$("#address1").val('');	
		}
		var item = ui.item.data( "item.autocomplete" );
		$("#address1").focus();	
	}
  });
  
  $('#address2').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('commoncontact/auto_complete_address');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   client_address2: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					

				 return {
						label: item.AddressLine2  ,
						value: item.AddressLine2 ,
						data : item
				}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {
		
		if(event.keyCode == 13) {
			$("#address2").val('');	
		}
		var item = ui.item.data( "item.autocomplete" );
		$("#address2").focus();	
	}
  });
  
  /* $('#city').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('commoncontact/auto_complete_address');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   client_city: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					

				 return {
						label: item.City  ,
						value: item.City ,
						data : item
				}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {
		
		if(event.keyCode == 13) {
			$("#city").val('');	
		}
		var item = ui.item.data( "item.autocomplete" );
		$("#city").focus();	
	}
  }); */
  
  $('#phone_number').autocomplete({
		source: function( request, response ) {
  		$.ajax({
  			url : '<?php echo site_url('commoncontact/auto_complete_phone_number');?>',
  			dataType: "json",
  			method: 'post',
			data: {
			   phonenumber: request.term,
			},
			 success: function( data ) {
				 response( $.map( data, function( item ) {					

				 return {
						label: item.PhoneNumber  ,
						value: item.PhoneNumber ,
						data : item
				}
				}));
			}
  		});
  	},
  	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {
		
		if(event.keyCode == 13) {
			$("#phone_number").val('');	
		}
		var item = ui.item.data( "item.autocomplete" );
		$("#phone_number").focus();	
	}
  });          });$(function(){$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});$("#phone_number").mask("(999)-999-9999");//$("#people_type1").prop("disabled", true);});function checkAdjuster(){if($("#adjuster").is(':checked')){$("#insurance_company").val('Insurance Company 1');$("#InsuranceCompany").show();} else {$("#insurance_company").val('');$("#InsuranceCompany").hide();}}</script><?php		$adjusterChecked ='';if(isset($PeopleDetails[0]['insuranceadjusterID']) && $PeopleDetails[0]['insuranceadjusterID']!="")  {$adjusterChecked = 'checked="checked"';?>	<script type="text/javascript">$(function(){$("#InsuranceCompany").show();});</script>	<?php } ?><?php	$installerChecked ='';	if(isset($PeopleDetails[0]['CompanyRoleID']) && $PeopleDetails[0]['CompanyRoleID']=="3")  {		?>	<script type="text/javascript"> $(function(){		$("#Installer").show(); });</script>	<?php } ?><div id="add_venderpage"><div class="container"><!--Add People--><div class="col-md-100 col-md-offset-0 col-sm-8 col-sm-offset-2"><hr><form name="editPeople" id="editPeople" method="post" action="<?php echo site_url('edit-people/'.$PeopleDetails[0]['PersonID']) ?>"><div class="row"><h3 class="title"> <?php echo $title; ?></h3>
<p class="error">"* Be carful not to enter in the same People twice.  Use the dropdown list to avoid duplicates."</p><div class="col-md-100"><!--first col--><div class="col-md-50"><input type="hidden" name="addressID" value="<?php echo $PeopleDetails[0]['addressID'] ?>"><div class="form-group col-md-33"><label class="control-label">First Name: <span class="text-danger">*</span></label><input type="text" name="firstname" id="firstname" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['FirstName'] ?>"><?php echo form_error('firstname','<p class="error">','</p>');?></div><div class="form-group col-md-33"><label class="control-label">Last Name: <span class="text-danger">*</span></label><input type="text" name="lastname" id ="lastname" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['LastName'] ?>"><?php echo form_error('lastname','<p class="error">','</p>');?></div><div class="form-group col-md-33"><label class="control-label">Email Address: </label>				<input type="text" name="emailaddress" id ="emailaddress" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['EmailAddress'] ?>"><?php echo form_error('emailaddress','<p class="error">','</p>');?>						</div><?php	$people_type = $PeopleDetails[0]['CompanyRoleID']; ?><div class="form-group col-md-33 cstmSelctgroup"><label class="control-label">Type:<span class="text-danger">*</span></label><select class="form-control" name="people_type[]" id="people_type" onchange="show_commission(this.value);" multiple><?php foreach($CompanyRole as $companyRole) { $selectedPeopleType = '';foreach($get_person_role as $AssignPersonRole){		if($companyRole['ID']==$AssignPersonRole['CompanyRoleID']){		$selectedPeopleType = 'selected="selected"';	}}echo '<option value="'.$companyRole['ID'].'" '.$selectedPeopleType.'>'.$companyRole['Label'].'</option>';}			?></select><?php echo form_error('people_type','<p class="error">','</p>');?></div>	<div class="form-group col-md-33" id="InsuranceCompany" style="display:none;"><label class="control-label">Insurance Company: </label><select id="insurance_company" name="insurance_company" class="form-control"><?php foreach($InsuranceCompanies as $company){$selectedCompany = '';if(isset($PeopleDetails[0]['InsuranceCompanyID']) &&$PeopleDetails[0]['InsuranceCompanyID'] && $PeopleDetails[0]['InsuranceCompanyID'] == $company['ID']) {	$selectedCompany = 'selected="selected"';}echo '<option value="'.$company["ID"].'" '.$selectedCompany.' >'.$company["Name"].'</option>';				} ?>		</select></div><div class="form-group col-md-33" id="Installer" style='display:none'>									<label class="control-label">Installer: </label>									<div class="col-md-100 text-left"><input type='radio' name='installer' <?php if($PeopleDetails[0]['IsInstaller']=='yes') echo 'checked'; ?> value='yes'>Yes									<input type='radio' name='installer' <?php if($PeopleDetails[0]['IsInstaller']=='no') echo 'checked'; ?> value='No'>No						
</div>									 </div><div class="form-group col-md-33"><label class="control-label">Address Line 1:</label><input type="text" maxlength = "100" name="address1" id="address1" class="form-control" value="<?php echo $PeopleDetails[0]['AddressLine1'] ?>"><?php echo form_error('address1','<p class="error">','</p>');?></div>								<div class="form-group col-md-33">									<label class="control-label">Address Line 2:</label><input type="text" maxlength = "100" name="address2" id="address2" class="form-control" value= "<?php echo $PeopleDetails[0]['AddressLine2'] ?>"><?php echo form_error('address2','<p class="error">','</p>');?>								</div> 								<div class="form-group col-md-33"><label class="control-label">City:</label><input type="text" name="city" id="city" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['City'] ?>"><?php echo form_error('city','<p class="error">','</p>');?></div>  <div class="form-group col-md-33"><label class="control-label">State:</label><select class="form-control" name="state"><?php foreach($States as $state) { ?><!--<option>Texas</option>-->																		<option value="<?php echo $state['state_code'];?>"<?php if($state['state_code'] == $PeopleDetails[0]['State']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option><?php } ?>	</select></div>  
<div class="form-group col-md-33">
<label class="control-label">Zip:</label>					

<input type="text" class="form-control" name="zipcode" id="zipcode" maxlength = "5" value="<?php echo $PeopleDetails[0]['Zip'] ?>"  ><?php echo form_error('zipcode','<p class="error">','</p>');?>

</div>

</div> <!--end first col--><!--second col--><div class="col-md-50"><!--Start Phone--><div class="clearfix"><div class="greybg"><div id="msg"><?phpif(!empty($PeoplePhoneData[0]['phoneID'])){$i=1;$countnum=''; foreach($PeoplePhoneData as $phone_num){?>						<div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100"><input type="hidden" id="phoneid<?php echo $i ?>" name="phoneid[<?php echo $i ?>]" value="<?php echo $phone_num['phoneID'] ?>"><div class=" col-md-50 "><input type="hidden" id="areacode<?php echo $i ?>" name="areacode[<?php echo $i ?>]" value="<?php echo $phone_num['AreaCode'] ?>"><input type="hidden" id="phonenumber<?php echo $i ?>" name="phonenumber[<?php echo $i ?>]" value="<?php echo $phone_num['Number'] ?>">(<?php echo $phone_num['AreaCode'] ?>)-<?php echo $phone_num['Number'] ?></div>												<div class="col-md-25"><input type="hidden" id="phonetype<?php echo $i ?>" name="phonetype[<?php echo $i ?>]" value="<?php echo $phone_num['PhoneType'] ?>"><?php echo $phone_num['PhoneType'] ?>						</div>												<div class=" col-md-25"><a class="btn btn-info btn-xs" href="javascript:void(0)" onclick="edit_phone(<?php echo $i ?>)">Edit</a><a id="delphone_<?php echo $i ?>"" class="btn btn-danger btn-xs" href="javascript:void(0)" onclick="remove_rec(<?php echo $i ?>)">Delete</a>		</div></div>																		<?php$countnum = $i;$i++; } $countnum = $countnum+1; } ?></div><div id="err_ph" style="display:none;">Please enter Phone number</div> <div class="form-group col-md-33"><label class="control-label">Phone:</label><input type="text" id="phone_number" name="phone_number" class="form-control"></div>									                                    <div class="form-group col-md-33"><label class="control-label">Type:</label>	<select name="phone_type" id="phone_type" class="form-control">			<?php foreach($PhoneTypes as $type) { ?><option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option><?php } ?></select>								<input type="hidden" id="countnum" name="countnum" value="<?php echo isset($countnum)?$countnum:1; ?>"> </div>																		 <div class="form-group col-md-33"><div class=" col-md-100"><label class="col-md-20">&nbsp;</label></div>                                    				<input type="hidden" name="phoneID" id="phoneID"><input type="button" id="submit_phone" class="btn btn-action redbtn" value="Save" onclick="temp_save()" > <input type="button" id="cancel_phone" class="btn btn-action blackbtn" value="Cancel" >    </div> </div></div><!--End Phone--><div class="form-group col-md-33">	<label class="control-label">Social Security Number: </label>									<input type="text" name="social_security_num" id="social_security_num" class="form-control" value="<?php echo $PeopleDetails[0]['SocialSecurityNumber'] ?>"><?php echo form_error('social_security_num','<p class="error">','</p>');?>								</div>	<div class="form-group col-md-33"><label class="control-label">Driver’s License Number: </label>									<input type="text" name="driver_license_num" id="driver_license_num" maxlength = "20" class="form-control" value="<?php echo $PeopleDetails[0]['DriverLicenseNumber'] ?>"><?php echo form_error('driver_license_num','<p class="error">','</p>');?></div>	<div class="form-group col-md-100">	<label class="control-label">Note:</label>							<textarea class="form-control resizeNone" name="note"><?php echo $PeopleDetails[0]['Note'] ?></textarea></div>
<div class="row" id="commission_div" > 
<?php 
	if(isset($get_person_role) && is_array($get_person_role) && count($get_person_role)>0) { 
		if(isset($get_person_role['0']) && $get_person_role['0']['CompanyRoleID']==1 ){
?>
<div class="col-md-100 zsecondsection margin-top-40">
<h3 class="title">Company Details</h3>
<div class="assignRoleMain clearfix">
<div class="col-md-20 col-sm-20 col-xs-100 assignMrgnTop">
	<div class="assignOuter">
		<label class="labelCommsion fleft">
		Commission on Profit
		</label>
		<div class="dataCommsion fleft">
		<?php echo $PeoplePaymentSettingData->CommissionOnProfit;?>%
	
		</div>
	</div>
	<div class="assignOuter">
		<label class="labelCommsion fleft">
		Commission on Gross
		</label>
		<div class="dataCommsion fleft">
		<?php echo $PeoplePaymentSettingData->CommissionOnGross;?>%
		</div>
	</div>
	<div class="assignOuter">
		<label class="labelCommsion fleft">
		Management Fee
		</label>
		<div class="dataCommsion fleft">
		<?php echo $PeoplePaymentSettingData->ManagementFee;?>%
		</div>
	</div>
	<div class="assignOuter">
		<label class="labelCommsion fleft">
		Draw on Client Payments
		</label>
		<div class="dataCommsion fleft">
		<?php echo $PeoplePaymentSettingData->DrawOnClientPayments;?>%
		</div>
	</div>
	<div class="assignOuter">
		<label class="labelCommsion fleft">
		Draw on Contract Amount
		</label>
		<div class="dataCommsion fleft">
		<?php echo $PeoplePaymentSettingData->DrawOnContractAmount;?>%
		</div>
	</div>
</div>
<div class="col-md-80 col-sm-80 col-xs-100">
	<div class="scrollableDiv">
		<div class="overideLabel">
			<div class="labelInner">
				<label>Override :
					<span class="text-danger">* </span>
				</label>
			</div>
			<div class="labelInner">
				<label>Override :
					<span class="text-danger">* </span>
				</label>
			</div>
			<div class="labelInner">
				<label>Override :
					<span class="text-danger">* </span>
				</label>
			</div>
			<div class="labelInner">
				<label>Override :
					<span class="text-danger">* </span>
				</label>
			</div>
			<div class="labelInner">
				<label>Override :
					<span class="text-danger">* </span>
				</label>
			</div>
		</div>
		
		
		<?php 
		//pr($SelectedPersonRole);
		if(isset($get_person_role) && is_array($get_person_role) && count($get_person_role)>0) { 
		foreach($get_person_role as $person_role){
			
			if($person_role['CompanyRoleID']!="") {
				$person_role_key = $person_role['CompanyRoleID'];
				if($person_role_key==1){
		?>
			
		<div class="inputOuter">
			<h3><?php echo $person_role['CompanyRoleLabel'];?></h3>
			<div class="inputInner">
				<input type="text" name="CommissionOnProfit[<?php echo $person_role_key;?>]" value="<?php if($person_role['CommissionOnProfit']!=""){ echo $person_role['CommissionOnProfit'];} else { echo $PeoplePaymentSettingData->CommissionOnProfit; } ?> %"  class="perMask" />
			</div>
			<div class="inputInner">
				<input type="text" name="CommissionOnGross[<?php echo $person_role_key;?>]"value="<?php if($person_role['CommissionOnGross']!=""){ echo $person_role['CommissionOnGross'];} else { echo $PeoplePaymentSettingData->CommissionOnGross; } ?> %"  class="perMask" />
			</div>
			<div class="inputInner">
				<input type="text" name="ManagementFee[<?php echo $person_role_key;?>]"value="<?php if($person_role['ManagementFee']!=""){ echo $person_role['ManagementFee'];} else { echo $PeoplePaymentSettingData->ManagementFee; } ?> %"  class="perMask">
			</div>
			<div class="inputInner">
				<input type="text" name="DrawOnClientPayments[<?php echo $person_role_key;?>]" value="<?php if($person_role['DrawOnClientPayments']!=""){ echo $person_role['DrawOnClientPayments'];} else { echo $PeoplePaymentSettingData->DrawOnClientPayments; } ?> %"  class="perMask">
			</div>
			<div class="inputInner">
				<input type="text" name="DrawOnContractAmount[<?php echo $person_role_key;?>]" value="<?php if($person_role['DrawOnContractAmount']!=""){ echo $person_role['DrawOnContractAmount'];} else { echo $PeoplePaymentSettingData->DrawOnContractAmount; } ?> %"  class="perMask">
			</div>
		</div>
			<?php } } } } ?>
		
		
	</div>
</div>
</div>

</div>
<?php } } ?>
</div></div><!--end second col--></div></div>

	<hr>		<div class="clearfix rowsep">&nbsp;</div><div class="row"><div class="col-lg-100 text-center"><button class="btn smallbtn btn-action redbtn" type="submit" onclick="return checkvalid();">Save</button>	<button class="btn smallbtn btn-action blackbtn" type="button" onclick="window.location.href='<?php echo base_url();?>people-management'">Cancel</button></div>	</div>	</form>	</div>	</div>	</div>     </div>      <div class="container text-center">  </div>   </div><input type="hidden" name="person_role_delete" id="person_role_delete"><script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script><link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css"><script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script><script type="text/javascript">   $(document).ready(function() {    $('#people_type').multiselect({			onChange: function(element, checked) {		  if( $('#people_type :selected').length > 0){			//build an array of selected values			var selectedPersonRole = [];			$('#people_type :selected').each(function(i, selected) {				selectedPersonRole[$(selected).val()] = $(selected).text();			});																					jQuery(document).ajaxStart(function () {			//show ajax indicator				ajaxindicatorstart('loading data.. please wait..');			}).ajaxStop(function () {			//hide ajax indicator				ajaxindicatorstop();			});			//Loader End			//post data to handler script. note the JSON.stringify call			$.ajax({				url: '<?php echo site_url('people/person_role_edit');?>',				data: {'PersonRole':selectedPersonRole,'PersonID':'<?php echo $PeopleDetails[0]['PersonID'];?>'},				type: 'POST',				success: function(data) {					$("#commission_div").html(data);				}			});		}else {						var nonselected = [];				nonselected[0] = "0";			$.ajax({				url: '<?php echo site_url('people/person_role_edit');?>',				data: {'PersonRole':nonselected,'PersonID':'<?php echo $PeopleDetails[0]['PersonID'];?>'},				type: 'POST',				success: function(data) {					$("#commission_div").html(data);				}			});		}      }    });  });</script>