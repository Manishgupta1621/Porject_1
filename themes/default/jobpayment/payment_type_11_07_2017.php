<?php $styleforCheck = '';	
if($this->input->post('payment_type') == PAYMENT_TYPE_CHECK){
$styleforCheck = '';	
$styleforCheck = 'style="display:none;"';
}elseif($this->input->post('payment_type') != PAYMENT_TYPE_CHECK && $this->input->post('payment_type')!="") {
	$styleforCheck = 'style="display:none;"';
}
?>
<?php if($tabtype!='splitcheck'){?>

<div class="slider_content_row">

<div class="row">

<div class="col-md-50 col-xs-50">

<div class="row">

<div class="col-md-30 cstm_offset2">

<label>Type:<span class="text-danger">*</span></label>

</div>

<div class="col-md-70">

        <div class="slider_txtfield">
        <select class="form-control payment_type_sel" name="payment_type" id="payment_type"  onchange="change_payment_type(this.value)" style="display:block !important;">
        <?php
                    foreach($PaymentType as $type) {                                  
                    
					$selectedPaymentType = ''; 
					if(isset($MainPaymentData[0]['PaymentTypeID']) && $MainPaymentData[0]['PaymentTypeID']==$type['ID']) {                                
						$selectedPaymentType = 'selected="selected"';
					} 
						
                    if(isset($_POST['payment_type']) && $_POST['payment_type']!="" && $_POST['payment_type']==$type['ID']) {                                
                       // $selectedPaymentType = 'selected="selected"';
                    }
                    echo '<option value="'.$type['ID'].'" '.$selectedPaymentType.'>'.$type['Name'].'</option>';
                    } ?>
        </select>
        </div>
    <?php if($tabtype!='splitcheck'){?>
   <div id="splitcheck_div">

	&nbsp; <span id="splitcheckoption1" style="display:none">
				<a class="btn greenbtn mrg_btn_top" href="#" id="jobCapperJoballchecknum">	Browse Split Chec</a></span>
   </div>
   <?php } ?>

</div>

</div>

</div>

<div class="col-md-50 col-xs-50">

<div class="row" id="payment_check_option">

<div class="col-md-30 cstm_offset2">

<label>Check #:<span class="text-danger">*</span></label>

</div>

<div class="col-md-70"  <?php //echo $styleforCheck;?>>

	<div class="slider_txtfield">
    <input type="text" class="form-control" name="check" id="check"  onkeyup="changechecknum()" maxlength="15" value="<?php echo $paymentData[0]['CheckNum'] ?>" data-parsley-required data-parsley-error-message="The Check field is required">
    <?php echo form_error('check','<p class="error">','</p>');?> </div>
	<div id="splitcheckoption"  style="display:none">
	<label>Select Split Check:</label>
	<?php
	//print_r($paymentData[0]);
	//pr();
	?>
	<select id="parentid" name="parentid"  onchange="setchecknum(this)">
	<option value="">Add New Split Check</option>
	 <?php 
		if($splitCheckNumAllListDROP){
		foreach($splitCheckNumAllListDROP as $splitdataArr1){
		//<th class="col-md-30">Paid to </th>
		//pr($splitpaymentlist);
		if($splitdataArr1){
		foreach($splitdataArr1 as $splitdata1){
		 /* <td class="col-md-30"><?php echo $splitdata1["Ename"]  ;?></td> */
		?>
		<option data-check="<?php echo $splitdata1["CheckNum"]; ?>" value="<?php echo $splitdata1["ParentID"]; ?>" <?php if(isset($splitpayment->SPLITID) && $splitdata1["ParentID"]==$splitpayment->SPLITID){echo 'selected="selected"';}?>>Split Check <?php echo $splitdata1["ParentID"]; ?> Check #<?php echo $splitdata1["CheckNum"]; ?></option>
		<?php }}}} ?>
		</select>
	</div>	

</div>

</div>

</div>

</div>

</div>

<div class="slider_content_row fromaccount_rec">
  <div class="slider_content_row slider_content_row_50">
  <div class="slider_txtfield">
	<label>
	<?php if($pageFrom == ROLE_CLIENT) { echo 'To';}else { echo 'from';}?>
	 account:<span class="text-danger">*</span> &nbsp;
	 <?php /*if($pageFrom == ROLE_CLIENT) { echo ' <a herf="'.site_url('payments/accounts').'"><i class="fa fa-plus"></i></a>';}else { echo ' <i class="fa fa-plus"></i>';}*/?>
	<a  tabindex="-1" href="<?php echo site_url('payments/accounts');?>"><i class="fa fa-plus"></i></a>
	 
	 </label>
	  <p style="font-size:13px;">Manage accounts on the <a  tabindex="-1" href="<?php echo site_url('payments/accounts');?>">Financial Page</a></p>
	 </div></div>
	 <div class=" slider_dropdown_field slider_content_row slider_content_row_50 slider_txtfield">
	 <?php
	// pr($paymentData[0]);
	 ?>
    <select class="form-control" name="Account_auto_id" id="Account_auto_id"  onchange="change_payment_account(this)">
      <?php
	 	
		foreach($Accountautocomplete as $type) {
		
				$selectedPaymentType = '';  
				$accountBalance = '$0.00';	
				if($type['Balance']!="" && $type['Balance']!=NULL){
					$accountBalance = '$'.number_format($type['Balance'],2);
				}
				$accountType=$type['Type'];
				$accountCategory=$type['Category'];
				// || $type['AccountID']==$paymentData[0]['Debit']
				
				if(($paymentData[0]["EntityType"]==PAYMENT_ENTITY_TYPE_CLIENT)?($type['AccountID']==$paymentData[0]['Debit']):($type['AccountID']==$paymentData[0]['Credit'])){
						$selectedPaymentType='selected=selected';
					}
					
			if(isset($_GET["AccountID"]) &&  $_GET["AccountID"]!=''){
				if($type['AccountID'] == $_GET["AccountID"] ){
				echo '<option class="jobcapperAccountJob" data-type="'.$accountType.'" data-category="'.$accountCategory.'" value="'.$type['AccountID'].'" '.$selectedPaymentType.'>'.$type['Name']." (".$accountBalance.")".'</option>';
				}
			}else{
				echo '<option class="jobcapperAccountJob" data-type="'.$accountType.'" data-category="'.$accountCategory.'" value="'.$type['AccountID'].'" '.$selectedPaymentType.'>'.$type['Name']." (".$accountBalance.")".'</option>';
			
			}
		
		} ?>
    </select> </div>
    
   
 
</div>
<?php } ?>

<script>

function change_payment_type(payment_type_value){
	
	
	$("#payment_check_option").hide();	
	$("#splitcheck").hide();	
	$('#check').attr('data-parsley-required', 'false');
	if(payment_type_value == '<?php echo PAYMENT_TYPE_CHECK;?>'){	
		$('#check').attr('data-parsley-required', 'true');
		$("#payment_check_option").show();
		$("#splitcheck").show();
	}
	
}





</script> 
