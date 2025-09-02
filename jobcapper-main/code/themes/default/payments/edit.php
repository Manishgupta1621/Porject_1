<?php include 'paymentJS.php';
$pageFrom = '';
//pr($paymentData);die;
$pageFrom = $this->input->get('from');
if(isset($pageFrom) && $pageFrom!="") {
$actionUrl = site_url('edit-payment/'.$payment_id.'?from=view');
}else {
	$actionUrl = site_url('edit-payment/'.$payment_id);
}
if($paymentData[0]['Direction'] == 'Received'){  ?>
<script type="text/javascript">	
$(function() {
validateDirection('Received');
});	
</script>
<?php } ?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){
/* $("#demo2").maskMoney(); */

$("#jobtype").prop('disabled', true);
$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
$("#statustxt").val('');	
});
</script>

<div id="add_venderpage">
  <div class=" container">
    <div class="col-md-100 col-md-offset-0  col-sm-offset-2">
      <hr>
      <form name="editpayment" id="editpayment" method="post" action="<?php echo $actionUrl; ?>">
        <div class="row">
          <div class="heading-type-main">
            <h3 class="title"><?php echo $title;?>
              <?php if(isset($paymentData[0]['JobBaseEntityID']) && $paymentData[0]['JobBaseEntityID']!="") { ?>
              <div class="form-group col-md-20"> Job Number : <?php echo $paymentData[0]['JobPreset']."-".$paymentData[0]['JobNumber'];?>
                <?php /*<select class="form-control" name="jobtype_" id="jobtype" >
<?php foreach($jobs as $job){ ?>
<option value="<?php echo $job['EntityID'];?>"<?php if($paymentData[0]['JobBaseEntityID'] == $job['EntityID']){ echo 'selected';} ?>><?php echo $job['JobNumber'];?></option>
<?php } ?>
</select>*/?>
                <?php //echo form_error('jobtype','<p class="error">','</p>');?>
              </div>
              <?php } ?>
            </h3>
          </div>
          <div class="col-md-100"> 
            <!--first col-->
            
            <input type="hidden" name="jobtype" value="<?php if(isset($paymentData[0]['JobBaseEntityID']) && $paymentData[0]['JobBaseEntityID']!="") { echo $paymentData[0]['JobBaseEntityID']; }?>">
            <div class="form-group col-md-20">
              <label class="control-label">Payment Category:<span class="text-danger">*</span></label>
              <select class="form-control" name="payment_category" id="payment_category">
                <option value=""></option>
                <?php foreach($PaymentCategories as $payment_category){
									$selectedCategory='';
									if($this->input->post('payment_category') == $payment_category['ID'] ){
										$selectedCategory='selected="selected"';
										
										}
										if($paymentData[0]['CategoryID'] == $payment_category['ID'] ){
										$selectedCategory='selected="selected"';
										
										}

										?>
                <option value="<?php echo $payment_category['ID'];?>"
							  <?php echo $selectedCategory;?>><?php echo $payment_category['Number']."-".$payment_category['Category'];?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group col-md-20">
              <label class="control-label">Date:<span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="payment_date" id="payment_date_edit"  value="<?php echo mdate($this->config->item('dateFormatString'),strtotime($paymentData[0]['Date']));?>">
              <?php echo form_error('payment_date','<p class="error">','</p>');?> </div>
            <div class="form-group col-md-20">
              <label class="control-label">Amount:<span class="text-danger">*</span></label>
              <input type="text" name="amount" id="amount" placeholder="$" maxlength="15" class="form-control curMask" value=" $<?php echo $paymentData[0]['Amount'];?>">
              <?php echo form_error('amount','<p class="error">','</p>');?> </div>
            <div class="form-group col-md-20">
              <label class="control-label">Return Amount:<span class="text-danger">*</span></label>
              <span class="textSpanereturn">
              <input type="checkbox" name="return_amount"  <?php if(strpos($paymentData[0]['Amount'], '-') !== false){ 	echo 'checked="checked"';}?> >
              (Check if this is a return or refund)</span> </div>
            <?php /*<div class="form-group col-md-20">
                        <label class="control-label">Check:<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="check" id="check" maxlength="15" value="<?php echo $paymentData[0]['CheckNum'] ?>"><?php echo form_error('check','<p class="error">','</p>');?>
</div>*/?>
            <div class="form-group col-md-20">
              <label class="control-label">Payment Type:<span class="text-danger">*</span></label>
              <select class="form-control" name="payment_type" id="payment_type"  onchange="change_payment_type(this.value)">
                <option value=""></option>
                <?php
						foreach($PaymentType as $type) {
							$selectedPaymentType = '';   
						if($paymentData[0]['PaymentTypeID']=$type['ID']) {                                
							$selectedPaymentType = 'selected="selected"';
						} 							
						if(isset($_POST['payment_type']) && $_POST['payment_type']!="" && $_POST['payment_type']==$type['ID']) {                                
							$selectedPaymentType = 'selected="selected"';
						}
						echo '<option value="'.$type['ID'].'" '.$selectedPaymentType.'>'.$type['Name'].'</option>';

						} ?>
              </select>
              <?php echo form_error('payment_type','<p class="error">','</p>');?> </div>
            <div class="form-group col-md-20" id="payment_check_option" <?php echo $styleforCheck;?> >
              <label class="control-label">Check #:<span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="check" id="check" maxlength="15" value="<?php echo $paymentData[0]['CheckNum'] ?>">
              <?php echo form_error('check','<p class="error">','</p>');?> </div>
            <div class="form-group col-md-20">
              <label class="control-label">Direction:<span class="text-danger">*</span></label>
              <select class="form-control disable_select" disabled="disabled" name="direction" id="direction" onchange="validateDirection(this.value)">
                <option value=""></option>
                <?php 
$DirectionType = $this->config->item('DirectionType');
foreach($DirectionType as $key=>$value) { 
$selectedDirectionType = '';
if(isset($paymentData[0]['Direction']) && $paymentData[0]['Direction']!="" && $paymentData[0]['Direction']==$key) {
$selectedDirectionType = 'selected="selected"';
}
echo '<option value="'.$key.'" '.$selectedDirectionType.'>'.$value.'</option>';
}
?>
              </select>
              <?php echo form_error('direction','<p class="error">','</p>');?> </div>
            <?php if(isset($paymentData[0]['JobBaseEntityID']) && $paymentData[0]['JobBaseEntityID']!="") { ?>
            <div class="form-group col-md-20">
              <label class="control-label">Recipient Type:<span class="text-danger">*</span></label>
              <select class="form-control"  name="recipient_type" id="recipient_type" 
onchange="getEmpType(this.value);">
                <option value=""></option>
                <?php 			
foreach($CompanyRole as $companyRole) { 
if($companyRole['ID']!=COMPANY_ROLE_OWNER &&  $companyRole['ID']!=COMPANY_ROLE_PAID_USER) {			
$selectedPeopleType = '';		
if(isset($_POST['recipient_type']) && $_POST['recipient_type']!="" && $_POST['recipient_type']==$companyRole['ID'] ||   $companyRole['ID']==$paymentData[0]['CompanyRoleID']) {
$selectedPeopleType = 'selected="selected"';										 
}										 
echo '<option value="'.$companyRole['ID'].'" '.$selectedPeopleType.'>'.$companyRole['Name'].'</option>';									 } }									
$selectedVendor = '';                                    
$selectedMiscellaneous = '';
if(isset($_POST['recipient_type']) && $_POST['recipient_type']!="" && $_POST['recipient_type']==ROLE_VENDOR || $paymentData[0]['paymentVendorID']!=null) {
$selectedVendor = 'selected="selected"';
} 
if(isset($_POST['recipient_type']) && $_POST['recipient_type']!="" && $_POST['recipient_type']==ROLE_MISCELLANEOUS || $paymentData[0]['paymentMiscellaneousID']!=null) {
$selectedMiscellaneous = 'selected="selected"';
}
?>
                <option value="<?php echo ROLE_VENDOR;?>" <?php echo $selectedVendor;?>>Vendor</option>
                <option value="<?php echo ROLE_MISCELLANEOUS;?>" <?php echo $selectedMiscellaneous;?>>Miscellaneous </option>
              </select>
              <?php echo form_error('recipient_type','<p class="error">','</p>');?> </div>
            <div id="People_div">
              <?php if($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_SALEPERSON && $paymentData[0]['EntityType'] == PAYMENT_ENTITY_TYPE_SALESPERSON) { ?>
              <div class="form-group col-md-20">
                <label class="control-label">Sales Person:<span class="text-danger">*</span></label>
                <select class="form-control" name="recipient" id="recipient">
                  <option value=""></option>
                  <?php 
if(!empty($salesperson)){
foreach($salesperson as $key => $value){
$selectedValue = '';
if($value['PersonID']==$paymentData[0]['paymentPersonID'] && $paymentData[0]['paymentSalePersonID']) {
$selectedValue = 'selected="selected"';
}
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['SalePersonName'].'</option>';
}
}?>
                </select>
                <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
              <?php } elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_MANAGER){ ?>
              <div class="form-group col-md-20">
                <label class="control-label">Manager:<span class="text-danger">*</span></label>
                <select class="form-control" name="recipient" id="recipient">
                  <option>Please select</option>
                  <?php 
if(!empty($manager)){
foreach($manager as $key => $value){
$selectedValue = '';
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['ManagerName'].'</option>';
}

}?>
                </select>
              </div>
              <?php echo form_error('recipient','<p class="error">','</p>');?>
              <?php }elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_SUBCONTRACTOR){ ?>
              <div class="form-group col-md-20">
                <label class="control-label">Sub Contractor:<span class="text-danger">*</span></label>
                <select class="form-control" name="recipient" id="recipient">
                  <option>Please select</option>
                  <?php 
if(!empty($subcontractor)){
foreach($subcontractor as $key => $value){
$selectedValue = '';
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['SubcontractorName'].'</option>';
}
}
?>
                  <?php echo form_error('recipient','<p class="error">','</p>');?>
                </select>
              </div>
              <?php }elseif($paymentData[0]['CompanyRoleID']==COMPANY_ROLE_INSURANCEADJUSTER){ ?>
              <div class="form-group col-md-20">
                <label class="control-label">Recipient Type:<span class="text-danger">*</span></label>
                <select class="form-control" name="recipient" id="recipient">
                  <option>Please select</option>
                  <?php 											
if(!empty($insurenceadjuster)){													
foreach($insurenceadjuster as $key => $value){
$selectedValue = '';								
if($value['PersonID']==$paymentData[0]['paymentPersonID'] ) {
$selectedValue = 'selected="selected"';
}													
echo '<option value="'.$value['PersonID'].'" '.$selectedValue.' >'.$value['InsuranceAdjusterName'].'</option>';
}											
}										
?>
                </select>
                <?php echo form_error('recipient','<p class="error">','</p>');?></div>
              <?php }elseif($paymentData[0]['paymentVendorID']){ ?>
              <div class="form-group col-md-20">
                <label class="control-label">Vendor:<span class="text-danger">*</span></label>
                <select class="form-control" name="recipient" id="recipient">
                  <option>Please select</option>
                  <?php 
if(!empty($vendor)){
foreach($vendor as $key => $value){
$selectedValue = '';
if($value['VendorID']==$paymentData[0]['paymentVendorID']) {
$selectedValue = 'selected="selected"';

}
echo '<option value="'.$value['VendorID'].'" '.$selectedValue.'>'.$value['Name'].'</option>';
}

}						
?>
                </select>
                <?php echo form_error('recipient','<p class="error">','</p>');?></div>
              <?php }elseif($paymentData[0]['paymentMiscellaneousID']!=""){ ?>
              <div class="form-group col-md-20">
                <label class="control-label">Miscellaneous:<span class="text-danger">*</span></label>
                <select class="form-control" name="recipient" id="recipient">
                  <option>Please select</option>
                  <?php 									
if(!empty($miscellaneous)){	
foreach($miscellaneous as $key => $value){			
$selectedValue = '';												
if($value['MiscellaneousID']==$paymentData[0]['paymentMiscellaneousID']) {												
$selectedValue = 'selected="selected"';											
}										
echo '<option value="'.$value['MiscellaneousID'].'" '.$selectedValue.'>'.$value['Name'].'</option>';											
}										
}								
?>
                </select>
                <?php echo form_error('recipient','<p class="error">','</p>');?> </div>
              <?php }else { ?>
              <?php } ?>
            </div>
            <?php } ?>
            <div class="form-group col-md-40">
              <label class="control-label">Note:</label>
              <textarea class="form-control" name="note" id="note"><?php echo $paymentData[0]['Note'] ?></textarea>
            </div>
            
            <!--End Second col--> 
          </div>
        </div>
        <div class="clear rowsep"></div>
        <hr>
        <div class="row">
          <div class="col-lg-78 text-center col-sm-offset-3">
            <button class="btn btn-action smallbtn redbtn" type="submit">Update Payment</button>
            <button class="btn btn-action smallbtn marleft blackbtn" type="button" onclick="window.location.href='<?php echo base_url();?>payments/index'">Cancel</button>
          </div>
        </div>
      </form>
    </div>
  </div>
  <div class="container text-center"></div>
</div>
<script>

// function change_payment_type(payment_type_value){
	// $("#payment_check_option").hide();	
	// if(payment_type_value == '<?php echo PAYMENT_TYPE_CHECK;?>'){		
		// $("#payment_check_option").show();
	// }
// }
	function getEmpType(empid){
  			$.ajax({
		type: "POST",
		url:  "<?php echo site_url('payments/getRecipient/');?>/"+empid,
		data: {emptype : empid},
		/* dataType: "json", */		
		success: function(resp){
		$('#People_div').html(resp);
		
		}





		 });  }
		 </script>