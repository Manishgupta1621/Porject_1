<?php $styleforCheck = '';	
if($this->input->post('payment_type') == PAYMENT_TYPE_CHECK){
$styleforCheck = '';	
$styleforCheck = 'style="display:none;"';
}elseif($this->input->post('payment_type') != PAYMENT_TYPE_CHECK && $this->input->post('payment_type')!="") {
	$styleforCheck = 'style="display:none;"';
}
?>

<div class="slider_content_row slider_content_row_50" style="display:none;">
  <label>Payment Type:<span class="text-danger">*</span></label>
  <div class="slider_txtfield">
		<select class="form-control payment_type_sel" name="payment_type" id="payment_type"  onchange="change_payment_type(this.value)" style="display:block !important;">
		  <?php
							foreach($PaymentType as $type) {                                  
								$selectedPaymentType = '';                                 
							if(isset($_POST['payment_type']) && $_POST['payment_type']!="" && $_POST['payment_type']==$type['ID']) {                                
								$selectedPaymentType = 'selected="selected"';
							}
							echo '<option value="'.$type['ID'].'" '.$selectedPaymentType.'>'.$type['Name'].'</option>';
							} ?>
		</select>
   </div>
</div>
<div class="slider_content_row slider_content_row_50 right" id="payment_check_option" <?php //echo $styleforCheck;?> style="display:none;">
  <label>Check #:<span class="text-danger">*</span></label>
  <div class="slider_txtfield">
    <input type="text" class="form-control" name="check" id="check" maxlength="15" value="<?php echo @$_POST['check'] ?>" data-parsley-required data-parsley-error-message="The Check field is required">
    <?php echo form_error('check','<p class="error">','</p>');?> </div>
</div>
<?php if($this->input->get('param')==ROLE_CLIENT) { ?>

<!--<label class="control-label"><strong>Accounts Receivable</strong></label>-->
<?php } ?>
</div>

<div class="slider_content_row">
  
  <div class="slider_txtfield">
	<label>from account:<span class="text-danger">*</span> &nbsp;<i class="fa fa-plus"></i></label>
    <select class="form-control" name="Account_auto_id" id="Account_auto_id"  onchange="change_payment_account(this.value)" style="display:block !important;">
      <?php
						foreach($Accountautocomplete as $type) {                                  
								$selectedPaymentType = '';  
								$accountBalance = '$0.00';	
								if($type['Balance']!="" && $type['Balance']!=NULL){
									$accountBalance = '$'.number_format($type['Balance'],2);
								}
						echo '<option value="'.$type['AccountID'].'" '.$selectedPaymentType.'>'.$type['Name']." (".$accountBalance.")".'</option>';
						} ?>
    </select> </div>
    <?php //echo form_error('payment_type','<p class="error">','</p>');?>
    <p>Manage accounts on the <a href="<?php echo site_url('payments/accounts');?>">Financial Page</a></p>
 
</div>
<?php if($pageFrom==COMPANY_ROLE_SUBCONTRACTOR || $pageFrom == ROLE_VENDOR || $pageFrom == ROLE_MISCELLANEOUS || $pageFrom==COMPANY_ROLE_SALEPERSON){  ?>
            <div class="slider_content_row">
              
              
              <!--<input type="text" class="form-control expense_account" name="expense_account_id" placeholder="Select expense" data-parsley-required data-parsley-error-message="Expense account field is required">			
			<input type="hidden" class="form-control" name="Account_id" id="Account_id">-->
              <div class="slider_txtfield">
				<label>Expense Category<span class="text-danger">*</span></label>
                <select name="Account_id" class="form-control  select_dropdown">
                  <option value="">Select</option>
                  <?php foreach($expense_cat as $expense_key=>$expenseval){  ?>
                  <?php   if($pageFrom==ROLE_VENDOR)
					{?>
                  <option value="<?php echo $expenseval['EntityID'] ?>" <?php if($expenseval['Name']=='Materials and Supplies') { echo 'selected' ;} ?>><?php echo $expenseval['Name'] ?></option>
                  <?php } else { ?>
                  <option value="<?php echo $expenseval['EntityID'] ?>" <?php if($expenseval['Name']=='Contract Labor'){ echo 'selected' ;}  ?>><?php echo $expenseval['Name'] ?></option>
                  <?php } ?>
                  <?php } ?>
                </select>
              </div>
            </div>
            <?php } ?>
			

<script>

// function change_payment_type(payment_type_value){
	// $("#payment_check_option").hide();	
	// $('#check').attr('data-parsley-required', 'false');
	// if(payment_type_value == '<?php echo PAYMENT_TYPE_CHECK;?>'){	
		// $('#check').attr('data-parsley-required', 'true');
		// $("#payment_check_option").show();
	// }
// }
</script> 
