<?php 
$styleforCheck = 'style="display:none;"';
if($this->input->post('payment_type') == PAYMENT_TYPE_CHECK){
$styleforCheck = '';	

}
?>
<div class="form-group col-md-50">
	<label class="control-label">Payment Type:<span class="text-danger">*</span></label>
		
			<select class="form-control" name="payment_type" id="payment_type"  onchange="change_payment_type(this.value)">
                    <option value=""></option>
						<?php
						foreach($PaymentType as $type) {                                  
							$selectedPaymentType = '';                                 
						if(isset($_POST['payment_type']) && $_POST['payment_type']!="" && $_POST['payment_type']==$type['ID']) {                                
							$selectedPaymentType = 'selected="selected"';
						}
						echo '<option value="'.$type['ID'].'" '.$selectedPaymentType.'>'.$type['Name'].'</option>';

						} ?>
			</select>	<?php echo form_error('payment_type','<p class="error">','</p>');?>								
		
</div>	
<div class="form-group col-md-50" id="payment_check_option" <?php echo $styleforCheck;?> >
<label class="control-label">Check #:<span class="text-danger">*</span></label>
<input type="text" class="form-control" name="check" id="check" maxlength="15" value="<?php echo @$_POST['check'] ?>"><?php echo form_error('check','<p class="error">','</p>');?>
</div>

<script>

// function change_payment_type(payment_type_value){
	// $("#payment_check_option").hide();	
	// if(payment_type_value == '<?php echo PAYMENT_TYPE_CHECK;?>'){		
		// $("#payment_check_option").show();
	// }
// }

</script>