<!-- <?php include('peopleJS.php'); ?> -->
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
<?php } ?>
<?php	$installerChecked ='';	if(isset($PeopleDetails[0]['CompanyRoleID']) && $PeopleDetails[0]['CompanyRoleID']=="3")  {		?>
<script type="text/javascript"> $(function(){		$("#Installer").show(); });</script>
<?php } ?>
<div id="add_venderpage">
  <div class="container"> 
    <!--Add People-->
    <div class="col-md-100">
      <hr>
      <form name="editPeople" id="editPeople" method="post" action="<?php echo site_url('edit-people/'.$PeopleDetails[0]['PersonID']) ?>">
        <div class="row">
          <h3 class="title"> <?php echo $title; ?></h3>
          <p class="error help-hd">"* Be carful not to enter in the same People twice.  Use the dropdown list to avoid duplicates."</p>
          <div class="form-container"> 
            
            <!--first col-->
            <div class="col-md-50">
              <input type="hidden" name="addressID" value="<?php echo $PeopleDetails[0]['addressID'] ?>">
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">First Name: <span class="required">*</span></label>
                  <div class="slider_txtfield">
                    <input type="text" name="firstname" id="firstname" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['FirstName'] ?>">
                  </div>
                  <?php echo form_error('firstname','<p class="error">','</p>');?></div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">Last Name: <span class="required">*</span></label>
                  <div class="slider_txtfield">
                    <input type="text" name="lastname" id ="lastname" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['LastName'] ?>">
                  </div>
                  <?php echo form_error('lastname','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">Email Address: </label>
                  <div class="slider_txtfield">
                    <input type="text" name="emailaddress" id ="emailaddress" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['EmailAddress'] ?>">
                  </div>
                  <?php echo form_error('emailaddress','<p class="error">','</p>');?> </div>
              </div>
              <?php	$people_type = $PeopleDetails[0]['CompanyRoleID']; ?>
              <div class="col-md-100 small_row_release">
                <div class="row">
                  <div class="form-group col-md-50">
                    <div class="slider_content_row_2">
                      <label class="control-label">Address Line 1:</label>
                      <div class="slider_txtfield">
                        <input type="text" maxlength = "100" name="address1" id="address1" class="form-control" value="<?php echo $PeopleDetails[0]['AddressLine1'] ?>">
                      </div>
                      <?php echo form_error('address1','<p class="error">','</p>');?> </div>
                  </div>
                  <div class="form-group col-md-49">
                    <div class="slider_content_row_2">
                      <label class="control-label">Address Line 2:</label>
                      <div class="slider_txtfield">
                        <input type="text" maxlength = "100" name="address2" id="address2" class="form-control" value= "<?php echo $PeopleDetails[0]['AddressLine2'] ?>">
                      </div>
                      <?php echo form_error('address2','<p class="error">','</p>');?> </div>
                  </div>
                </div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">City:</label>
                  <div class="slider_txtfield">
                    <input type="text" name="city" id="city" maxlength = "100" class="form-control" value="<?php echo $PeopleDetails[0]['City'] ?>">
                  </div>
                  <?php echo form_error('city','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">State:</label>
                  <div class="slider_txtfield">
                    <select class="form-control" name="state">
                      <?php foreach($States as $state) { ?>
                      <!--<option>Texas</option>-->
                      <option value="<?php echo $state['state_code'];?>"<?php if($state['state_code'] == $PeopleDetails[0]['State']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">Zip:</label>
                  <div class="slider_txtfield">
                    <input type="text" class="form-control" name="zipcode" id="zipcode" maxlength = "5" value="<?php echo $PeopleDetails[0]['Zip'] ?>"  >
                  </div>
                  <?php echo form_error('zipcode','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-33 cstmSelctgroup">
                <div class="slider_content_row_2">
                  <label class="control-label">Type:<span class="required">*</span></label>
                  <div class="slider_txtfield">
                    <select class="form-control" name="people_type[]" id="people_type" onchange="show_commission(this.value);" multiple>
                 
                      <?php 
foreach($CompanyRole as $companyRole) {
	if($companyRole['ID']!=COMPANY_ROLE_OWNER) {
$selectedPeopleType = '';
foreach($get_person_role as $AssignPersonRole){	
	if($companyRole['ID']==$AssignPersonRole['CompanyRoleID']){
		$selectedPeopleType = 'selected="selected"';
	}
}
echo '<option value="'.$companyRole['ID'].'" '.$selectedPeopleType.'>'.$companyRole['Name'].'</option>';
}
}			
?>
                    </select>
                  </div>
                  <?php echo form_error('people_type','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-33" id="InsuranceCompany" style="display:none;">
                <div class="slider_content_row_2">
                  <label class="control-label">Insurance Company: </label>
                  <div class="slider_txtfield">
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
              </div>
              <div class="form-group col-md-33" id="Installer" style='display:none'>
                <label class="control-label"><b>Installer:</b> </label>
                <div class="col-md-100 text-left">
                  <input type='radio' class='radio-margin' name='installer' <?php if($PeopleDetails[0]['IsInstaller']=='yes') echo 'checked'; ?> value='yes'>
                  Yes
                  <input type='radio' class='radio-margin' name='installer' <?php if($PeopleDetails[0]['IsInstaller']=='no') echo 'checked'; ?> value='No'>
                  No </div>
              </div>
            </div>
            <!--end first col--> 
            <!--second col-->
            <div class="col-md-50"> 
              
              <!--Start Phone-->
              <div class="clearfix">
                <div class="greybg">
                  
                  <div id="err_ph" style="display:none;">Please enter Phone number</div>
                  <div class="form-group col-md-33">
                    <div class="slider_content_row_2">
                      <label class="control-label">Phone:</label>
                      <div class="slider_txtfield">
                        <input type="text" id="phone_number" name="phone_number" class="form-control">
                      </div>
                    </div>
                  </div>
                  <div class="form-group col-md-33">
                    <div class="slider_content_row_2">
                      <label class="control-label">Type:</label>
                      <div class="slider_txtfield">
                        <select name="phone_type" id="phone_type" class="form-control">
                          <?php foreach($PhoneTypes as $type) { ?>
                          <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>
                          <?php } ?>
                        </select>
                      </div>
                      <input type="hidden" id="countnum" name="countnum" value="<?php echo isset($countnum)?$countnum:1; ?>">
                    </div>
                  </div>
                  <div class="form-group col-md-33 call-btns">
                    <input type="hidden" name="phoneID" id="phoneID">
                    <input type="button" id="submit_phone" class="btn btn-action greenbtn" value="Save Phone" onclick="temp_save()" >
                    <input type="button" id="cancel_phone" class="btn btn-action redbtn" value="Cancel" >
                  </div>
                </div>
                <div id="msg">
                    
                    <?php
if(!empty($PeoplePhoneData[0]['phoneID'])){
$i=1;
$countnum=''; 
foreach($PeoplePhoneData as $phone_num){
?>
                    <div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100 PhoneNumberOuter text-left clearfix">
                      <input type="hidden" id="phoneid<?php echo $i ?>" name="phoneid[<?php echo $i ?>]" value="<?php echo $phone_num['phoneID'] ?>">
                      <div class=" col-md-50 PhoneNumber  ">
                        <input type="hidden" id="areacode<?php echo $i ?>" name="areacode[<?php echo $i ?>]" value="<?php echo $phone_num['AreaCode'] ?>">
                        <input type="hidden" id="phonenumber<?php echo $i ?>" name="phonenumber[<?php echo $i ?>]" value="<?php echo $phone_num['Number'] ?>">
                        (<?php echo $phone_num['AreaCode'] ?>)-<?php echo $phone_num['Number'] ?> </div>
                      <div class="col-md-30 PhoneNumber ">
                        <input type="hidden" id="phonetype<?php echo $i ?>" name="phonetype[<?php echo $i ?>]" value="<?php echo $phone_num['PhoneType'] ?>">
                        <?php echo $phone_num['PhoneType'] ?> </div>
                      <div class=" col-md-20 PhoneNumber "> <a class="fa fa-edit table_ico yellow_ico" href="javascript:void(0)" onclick="edit_phone(<?php echo $i ?>)"></a> <a id="delphone_<?php echo $i ?>" class="fa fa-close table_ico red_ico" href="javascript:void(0)" onclick="remove_rec(<?php echo $i ?>)"></a> </div>
                      <div class="clear"></div>
                    </div>
                    <?php
$countnum = $i;
$i++; } $countnum = $countnum+1; 
} ?>
                  </div>
              </div>
              <!--End Phone-->
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">Social Security Number: </label>
                  <div class="slider_txtfield">
                    <input type="text" name="social_security_num" id="social_security_num" class="form-control" value="<?php echo $PeopleDetails[0]['SocialSecurityNumber'] ?>">
                  </div>
                  <?php echo form_error('social_security_num','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-33">
                <div class="slider_content_row_2">
                  <label class="control-label">Driver’s License Number: </label>
                  <div class="slider_txtfield">
                    <input type="text" name="driver_license_num" id="driver_license_num" maxlength = "20" class="form-control" value="<?php echo $PeopleDetails[0]['DriverLicenseNumber'] ?>">
                  </div>
                  <?php echo form_error('driver_license_num','<p class="error">','</p>');?> </div>
              </div>
              <div class="form-group col-md-100">
                <div class="slider_content_row_2">
                  <label class="control-label">Note:</label>
                  <div class="slider_txtfield">
                    <textarea class="form-control resizeNone" name="note"><?php echo $PeopleDetails[0]['Note'] ?></textarea>
                  </div>
                </div>
              </div>
              
            </div>
            <!--end second col--> 
            <div class="row" id="commission_div">
                <?php 
  if(isset($get_person_role) && is_array($get_person_role) && count($get_person_role)>0) { 
    if(isset($get_person_role['0']) && $get_person_role['0']['CompanyRoleID']==1 ){
?>
                <div class="col-md-100 zsecondsection margin-top-40">
                  <h3 class="title">Company Details - Default Company Commissions in Parenthesis</h3>
                  <div class="assignRoleMain clearfix">
                    <div class="assignMrgnTop">
                      <?php 
    //pr($SelectedPersonRole);
    if(isset($get_person_role) && is_array($get_person_role) && count($get_person_role)>0) { 
    foreach($get_person_role as $person_role){
      
      if($person_role['CompanyRoleID']!="") {
        $person_role_key = $person_role['CompanyRoleID'];
        if($person_role_key==1){
    ?>
                      <h3><?php echo $person_role['CompanyRoleLabel'];?></h3>
					  
					  <div class="row">
					  <div class="col-md-47">
                        <label class="labelCommsion fleft">Commission on Profit </label>
                        <div class="dataCommsion fleft">
                          <div class="slider_content_row_2 plus_sign2">
                              <label class="fleft full_label small_label"><strong>Percentage: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="comminput"><input type="text" name="CommissionOnProfit[<?php echo $person_role_key;?>]" value="<?php if($person_role['CommissionOnProfit']!=""){ echo $person_role['CommissionOnProfit'];} else { echo $PeoplePaymentSettingData->CommissionOnProfit; } ?> %"  class="form-control perMask" /></span> <span  class="Addvals">(<?php echo $PeoplePaymentSettingData->CommissionOnProfit;?>%) </span>
                              </div>
                            </div>
                          <div class="col-md-100" style="display:none">
                            <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Flat: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="inputCommCellClient"><input type="text" name="FlatCommOnProfit[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatCommOnProfit']!=""){ echo $person_role['FlatCommOnProfit'];} else { echo $PeoplePaymentSettingData->FlatCommOnProfit; } ?>"  class="form-control curMask" /></span> <span  class="Addvals">($<?php echo $PeoplePaymentSettingData->FlatCommOnProfit;?>)</span>
                              </div>
                            </div>
                          </div>
                        </div>
						</div>
                      <div class="col-md-6"></div>
					  <div class="col-md-47">
						<label class="labelCommsion fleft"> Commission on Gross </label>
                        <div class="dataCommsion fleft">
                        <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Percentage: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="comminput"><input type="text" name="CommissionOnGross[<?php echo $person_role_key;?>]"value="<?php if($person_role['CommissionOnGross']!=""){ echo $person_role['CommissionOnGross'];} else { echo $PeoplePaymentSettingData->CommissionOnGross; } ?> %"  class="form-control  perMask" /></span> <span  class="Addvals">(<?php echo $PeoplePaymentSettingData->CommissionOnGross;?>%)</span>
                              </div>
                            </div>
						 </div>
						
						</div>
						
                      </div>
					  <div class="row">
                        <div class="col-md-100">
                          <div class="dataCommsion fleft">
                            <div class="slider_content_row_2 flate_sep">
                              <label class="fleft full_label small_label"><strong>Flat: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="inputCommCellClient"><input type="text" name="FlatCommOnGross[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatCommOnGross']!=""){ echo $person_role['FlatCommOnGross'];} else { echo $PeoplePaymentSettingData->FlatCommOnGross; } ?>"  class="form-control curMask" /></span> <span  class="Addvals">($<?php echo $PeoplePaymentSettingData->FlatCommOnGross;?>)</span>
                              </div>
                              <p class="flate_txt">Flat amount added to base Comm.</p>
                            </div>
                          </div>
                        </div>
					   </div>
					  <div class="row">
					   <div class="col-md-47">
                        <label class="labelCommsion fleft"> Draw on Client Payments </label>
                          <div class="dataCommsion fleft">
                            <div class="slider_content_row_2 plus_sign2">
                              <label class="fleft full_label small_label"><strong>Percentage: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="comminput"><input type="text" name="DrawOnClientPayments[<?php echo $person_role_key;?>]" value="<?php if($person_role['DrawOnClientPayments']!=""){ echo $person_role['DrawOnClientPayments'];} else { echo $PeoplePaymentSettingData->DrawOnClientPayments; } ?> %"  class="form-control perMask"></span> <span  class="Addvals">(<?php echo $PeoplePaymentSettingData->DrawOnClientPayments;?>%)</span>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-50" style="display:none">
                            <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Flat: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="inputCommCellClient"><input type="text" name="FlatDrawOnClientPayments[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatDrawOnClientPayments']!=""){ echo $person_role['FlatDrawOnClientPayments'];} else { echo $PeoplePaymentSettingData->FlatDrawOnClientPayments; } ?>"  class="form-control curMask" /></span> <span  class="Addvals">($<?php echo $PeoplePaymentSettingData->FlatDrawOnClientPayments;?>)</span>
                              </div>
                            </div>
                          </div>
					  </div>
                       <div class="col-md-6"></div>
					   <div class="col-md-47">
						<label class="labelCommsion fleft"> Draw on Contract Amount </label>
                          <div class="dataCommsion fleft">
                            <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Percentage: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="comminput"><input type="text" name="DrawOnContractAmount[<?php echo $person_role_key;?>]" value="<?php if($person_role['DrawOnContractAmount']!=""){ echo $person_role['DrawOnContractAmount'];} else { echo $PeoplePaymentSettingData->DrawOnContractAmount; } ?> %"  class="form-control perMask"></span> <span  class="Addvals">(<?php echo $PeoplePaymentSettingData->DrawOnContractAmount;?>%)</span>
                              </div>
                            </div>
                          </div>
					   </div>
					  </div>
					  <div class="row">
                      <div class="col-md-100">
                          <div class="dataCommsion fleft">
                            <div class="slider_content_row_2 flate_sep">
                              <label class="fleft full_label small_label"><strong>Flat: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="inputCommCellClient"><input type="text" name="FlatDrawOnContractAmount[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatDrawOnContractAmount']!=""){ echo $person_role['FlatDrawOnContractAmount'];} else { echo $PeoplePaymentSettingData->FlatDrawOnContractAmount; } ?>"  class="form-control curMask" /></span> <span  class="Addvals">($<?php echo $PeoplePaymentSettingData->FlatDrawOnContractAmount;?>)</span>
                              </div>
                              <p class="flate_txt">Flat amount added to base Draw.</p>
                            </div>
                          </div>
                        </div>
					  </div>
					  <div class="row">
                        <label class="labelCommsion fleft"> Company Overhead </label>
                        <div class="dataCommsion fleft">
                          <div class="col-md-100">
                            <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Percentage: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <span class="inputCommCellClient"><input type="text" name="OverheadCosts[<?php echo $person_role_key;?>]"value="<?php if($person_role['OverheadCosts']!=""){ echo $person_role['OverheadCosts'];} else { echo $PeoplePaymentSettingData->OverheadCosts; } ?> %"  class="form-control perMask"></span> <span  class="Addvals">(<?php echo $PeoplePaymentSettingData->OverheadCosts;?>%)</span>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-100">
                            <div class="slider_content_row_2">
                              <label class="fleft full_label small_label"><strong>Flat: </strong></label>
                              <div class="slider_txtfield mainCommRow">
                                <input type="hidden" name="ManagementFee[<?php echo $person_role_key;?>]" value="0.00" class="perMask">
                                <span  class="inputCommCellClient"><input type="text" name="FlatOverheadCosts[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatOverheadCosts']!=""){ echo $person_role['FlatOverheadCosts'];} else { echo $PeoplePaymentSettingData->FlatOverheadCosts; } ?>"  class="form-control curMask" /></span> <span  class="Addvals">($<?php echo $PeoplePaymentSettingData->FlatOverheadCosts;?>)</span>
                              </div>
                              <p class="flate_txt">Flat amount added to base Overhead.</p>
                            </div>
                          </div>
                        </div>
					  </div>
					  
					  
                      <?php } } } } ?>
                    </div>
                  </div>
                </div>
                <?php } } ?>
              </div>
          </div>
        </div>
        <hr>
        <div class="clearfix rowsep">&nbsp;</div>
        <div class="row">
          <div class="col-lg-100 text-center">
            <button class="btn smallbtn btn-action greenbtn" type="submit" onclick="return checkvalid();">Save Person</button>
			<!--  
				@Developer: Ahan
				@Method: from edit.php
				@Params: 
				@Creation Date: 10/30/2018
				@Description: remove inline onclick event
			-->
            <button class="btn smallbtn redbtn btn-action" type="button" >Cancel</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
</div>
<div class="container text-center"> </div>
</div>
<input type="hidden" name="person_role_delete" id="person_role_delete">
<!-- <script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script> -->


<script type="text/javascript">

   $(document).ready(function() {

     changesetting();

     function  changesetting(){

        if( $('#people_type :selected').length > 0){

      //build an array of selected values

      var selectedPersonRole = [];

      $('#people_type :selected').each(function(i, selected) {

        selectedPersonRole[$(selected).val()] = $(selected).text();

      });

      jQuery(document).ajaxStart(function () {

      //show ajax indicator

        ajaxindicatorstart('loading data.. please wait..');

      }).ajaxStop(function () {

      //hide ajax indicator

        ajaxindicatorstop();

      });

      //Loader End

      //post data to handler script. note the JSON.stringify call

      $.ajax({

        url: '<?php echo site_url('people/assign_person_role_commission');?>',

        data: {'PersonRole':selectedPersonRole},

        type: 'POST',

        success: function(data) {

          $("#commission_div").html(data);
          
          $(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
          $(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: '$'});

        }

      });

    }else {

      var nonselected = [];

        nonselected[0] = "0";

      $.ajax({

        url: '<?php echo site_url('people/assign_person_role_commission');?>',

        data: {'PersonRole':nonselected},

        type: 'POST',

        success: function(data) {
          
          $("#commission_div").html(data);
          $(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
          $(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: '$'});
          
        }

      });

    }

     }

     

    $('#people_type').multiselect({

    

    buttonText: function(options) {

    

    if (options.length == 0) {

          return 'None selected ';

        }

        else if (options.length > 1) {

          return options.length + ' selected ';

        }

        else {

          var selected = '';

          options.each(function() {

            selected += $(this).text() + ', ';

          });

          return selected.substr(0, selected.length -2) + ' ';

        }

      },  

  

    onChange: function(element, checked) {

      changesetting();

      }

    });

$('#people_type').trigger('change');

  });



</script> 
<script type="text/javascript" >
jQuery(document).ready(function() {
$('#cancel_phone').click(function() {   $('#phone_number').val('');
$('#area_code').val('');
$('#phone_number').css('border-color','');
$('#area_code').css('border-color','');
enable_save();
});

/*  
	@Developer: Ahan
	@Method: from edit.php
	@Params: 
	@Creation Date: 1/31/2019
	@Description: add autocomplete and mask plugin
*/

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

  });
  
  $("#phone_number").mask("(999)-999-9999");
});
function checkvalid(){
var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
var name = $('#firstname').val();
var lastname = $('#lastname').val();
var emailaddress = $('#emailaddress').val();
var people_type = $('#people_type').val();
var zip = $('#zipcode').val();
if(name == ''){
$('#firstname').css('border-color','red');
$( "#firstname" ).focus();
return false;
}else{
$('#firstname').css('border-color','');
}
if(lastname == ''){
$('#lastname').css('border-color','red');
$( "#lastname" ).focus();
return false;
}else{
$('#lastname').css('border-color','');
}


      
      

var people_type_error = true;
$('#people_type :selected').each(function(i, selected) {
    if($(selected).val()!=""){
      people_type_error = false;
      
    }
        
});
if(people_type_error == true){ 
$('#people_type_error_message').html('please select at least one person role');
$( "#people_type" ).focus();
return false;
}else{
  
$('#people_type').css('border-color','');
}


if(zip != '' && !$.isNumeric(zip)){
$('#zipcode').css('border-color','red');
$( "#zipcode" ).focus();
return $.isNumeric(zip);
}
if (emailaddress!='' && !filter.test(emailaddress)) {
$('#emailaddress').css('border-color','red');
$( "#emailaddress" ).focus();
return false;
}
}
function remove_rec(num){
if (confirm("Are you sure you want to delete?")) {
$("#phone_"+num).remove();
$('#area_code').val('');
$('#phone_number').val('');
enable_save();
}
return false;
}
function temp_save(){
var phone_number = $('#phone_number').val();
var phone_type = $('#phone_type').val();
var area_code = $('#area_code').val();
var countnum = $('#countnum').val();
if(area_code == ''){
$('#area_code').css('border-color','red');
return false;
}else{
$('#area_code').css('border-color','');
}
if(phone_number == ''){
$('#phone_number').css('border-color','red');
return false;
}else{
$('#phone_number').css('border-color','');
}
var result = phone_number.split('(');
var explode_area_code = result[1];
var AllInfo = explode_area_code.replace(')', '');
area_code = AllInfo.substr(0, 3);
phone_number = phone_number.replace(')', '');
phone_number = phone_number.replace('(', '');
phone_number = phone_number.substr(4, 10);
$('#msg').append('<div id="phone_'+countnum+'" class="clas_colrmd col-md-100 PhoneNumberOuter text-left"><div class=" col-md-50 PhoneNumber "><input type="hidden" id="areacode'+countnum+'" name="areacode_new['+countnum+']" value="'+area_code+'">('+area_code+')-<input type="hidden" id="phonenumber'+countnum+'" name="phonenumber_new['+countnum+']" value="'+phone_number+'">'+phone_number+'</div><div class=" col-md-30 PhoneNumber"><input type="hidden" id="phonetype'+countnum+'" name="phonetype_new['+countnum+']" value="'+phone_type+'">'+phone_type+'</div><div class=" col-md-20 PhoneNumber text-right"><a class="fa fa-edit table_ico yellow_ico" id="edit_'+countnum+'" href="javascript:void(0)" onclick="edit_phone('+countnum+')" ></a> <a class="fa fa-close table_ico red_ico" id="delphone_'+countnum+'" class="col-md-offset-5" href="javascript:void(0)" onclick="remove_rec('+countnum+')"></a></div></div>');
countnum ++;
$('#countnum').val(countnum);
$('#phone_number').val('');
$('#area_code').val('');
}
function edit_phone(pos) {
var $area_code = jQuery('#area_code');
var $phone_number = jQuery('#phone_number');
var $phone_type = jQuery('#phone_type');
var $edit_area_code = jQuery('#areacode'+pos);
var $edit_phone_number = jQuery('#phonenumber'+pos);
var $edit_phone_type = jQuery('#phonetype'+pos);
$area_code.val($edit_area_code.val());
$phone_number.val('('+$edit_area_code.val()+')-'+$edit_phone_number.val());
$phone_type.val($edit_phone_type.val());
enable_edit(pos);
}
function edit_temp_save(pos) {
var area_code = jQuery('#area_code');
var phone_number = jQuery('#phone_number');
var phone_type = jQuery('#phone_type');
var edit_area_code = jQuery('#areacode'+pos);
var edit_phone_number = jQuery('#phonenumber'+pos);
var edit_phone_type = jQuery('#phonetype'+pos);
var phone_number_val = jQuery('#phone_number').val();
var area_code_val = jQuery('#area_code').val();
var result =  phone_number_val.split('(');
var explode_area_code = result[1];
var AllInfo = explode_area_code.replace(')', '');
area_code_val = AllInfo.substr(0, 3);
phone_number_val = phone_number_val.replace(')', '');
phone_number_val = phone_number_val.replace('(', '');
phone_number_val = phone_number_val.substr(4, 10);
phone_number.val(phone_number_val);
edit_area_code.parent().html('<input type="hidden" id="areacode'+pos+'" name="areacode['+pos+']" value="'+area_code_val+'"><input type="hidden" id="phonenumber'+pos+'" name="phonenumber['+pos+']" value="'+phone_number_val+'">('+area_code_val+')-'+phone_number_val+'');
//edit_area_code.parent().html('<input type="hidden" id="areacode'+pos+'" name="areacode['+pos+']" value="'+area_code.val()+'">'+area_code.val()+'');
//edit_phone_number.parent().html('<input type="hidden" id="phonenumber'+pos+'" name="phonenumber['+pos+']" value="'+phone_number.val()+'">'+phone_number.val()+'');
edit_phone_type.parent().html('<input type="hidden" id="phonetype'+pos+'" name="phonetype['+pos+']" value="'+phone_type.val()+'">'+phone_type.val()+'');
$('#phone_number').val('');
$('#area_code').val('');
enable_save(pos);
}
function enable_edit(pos){
jQuery('#submit_phone').val('Update');
jQuery('#cancel_phone').hide();
jQuery('#submit_phone').attr('onclick', "edit_temp_save('"+pos+"')");
}
function enable_save(){
jQuery('#cancel_phone').show();
jQuery('#submit_phone').val('Save');
jQuery('#submit_phone').attr('onclick', "temp_save()");
}
function show_commission(type){
$('#commission_div').show();
$("#Installer").hide();
$("#InsuranceCompany").hide();
$('#people_type :selected').each(function(i, selected) {
        if($(selected).val() == '3' ){
          $("#Installer").show();
        }
        
        if($(selected).val() == '4' ){
          $("#InsuranceCompany").show();
        }
      });


}


function ajaxindicatorstart(text){
  if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){
    // jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');
    }
    jQuery('#resultLoading').css({
      'width':'100%',
      'height':'100%',
      'position':'fixed',
      'z-index':'10000000',
      'top':'0',
      'left':'0',
      'right':'0',
      'bottom':'0',
      'margin':'auto'
    }); 

    jQuery('#resultLoading .bg').css({
      'background':'#000000',
      'opacity':'0.7',
      'width':'100%',
      'height':'100%',
      'position':'absolute',
      'top':'0'
    });   

    jQuery('#resultLoading>div:first').css({
      'width': '250px',
      'height':'75px',
      'text-align': 'center',
      'position': 'fixed',
      'top':'0',
      'left':'0',
      'right':'0',
      'bottom':'0',
      'margin':'auto',
      'font-size':'16px',
      'z-index':'10',
      'color':'#ffffff'
    });
      jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeIn(300);
      jQuery('body').css('cursor', 'wait');
  }
  function ajaxindicatorstop(){
      jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeOut(300);
      jQuery('body').css('cursor', 'default');
  }
</script> 