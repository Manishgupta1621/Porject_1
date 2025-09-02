<?php $styleforCheck = '';	

if($this->input->post('payment_type') == PAYMENT_TYPE_CHECK){

$styleforCheck = '';	

$styleforCheck = 'style="display:none;"';

}elseif($this->input->post('payment_type') != PAYMENT_TYPE_CHECK && $this->input->post('payment_type')!="") {

	$styleforCheck = 'style="display:none;"';

}

?>

<link href="<?php echo SITE_THEME;?>default/assets/css/parsley.css"/>



<?php if($tabtype!='splitcheck'){?>

<div class="slider_content_row slider_content_row_50" >

  <label>Payment Type:<span class="text-danger">*</span></label>

  <div class="slider_txtfield">

		<select class="form-control payment_type_sel" name="payment_type" id="payment_type"  onchange="change_payment_type_balance(this.value)" style="display:block !important;">

		  <?php

		  

							foreach($PaymentType as $type) { 

							if($type['ID']==7){

							continue;

							}

								$selectedPaymentType = '';                                 

							if(isset($_POST['payment_type']) && $_POST['payment_type']!="" && $_POST['payment_type']==$type['ID']) {                                

								$selectedPaymentType = 'selected="selected"';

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

<div class="slider_content_row slider_content_row_50 right" id="payment_check_option" <?php //echo $styleforCheck;?> >

  <label>Check #:<span class="text-danger">*</span></label>

  <div class="slider_txtfield">

    <input type="text" class="form-control" name="check" id="check"  onkeyup="changechecknum()" maxlength="15" value="<?php echo @$_POST['check'] ?>" data-parsley-required data-parsley-error-message="The Check field is required">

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







<div class="slider_content_row fromaccount_rec">

  

  <div class="slider_txtfield">

	<label>

	<?php

	//pr($PaymentCategories);

	if($pageFrom == ROLE_CLIENT) { echo 'To';}else { echo 'from';}?>

	 account:<span class="text-danger">*</span> &nbsp;

	 <?php /*if($pageFrom == ROLE_CLIENT) { echo ' <a herf="'.site_url('payments/accounts').'"><i class="fa fa-plus"></i></a>';}else { echo ' <i class="fa fa-plus"></i>';}*/?>

	<a href="<?php echo site_url('payments/accounts');?>"><i class="fa fa-plus"></i></a>

	 

	 </label>

    <select class="form-control" name="account_payment_id" id="account_payment_id"  onchange="change_payment_account(this)">

      <?php

		/* foreach($Accountautocomplete as $type) {                                  

			$selectedPaymentType = '';  

			$accountBalance = '$0.00';	

			if($type['Balance']!="" && $type['Balance']!=NULL){

				$accountBalance = '$'.number_format($type['Balance'],2);

			}

			$accountType=$type['Type'];

			$accountCategory=$type['Category'];

		echo '<option class="jobcapperAccountJob" data-type="'.$accountType.'" data-category="'.$accountCategory.'" value="'.$type['AccountID'].'" '.$selectedPaymentType.'>'.$type['Name']." (".$accountBalance.")".'</option>';

		} */

		

		

		 foreach($PaymentCategories as $payment_category){

			$selectedCategory='';

			if($this->input->post('payment_category') == $payment_category['ID'] ){

				//$selectedCategory='selected="selected"';

				}

			if($paymentData[0]['CategoryID'] == $payment_category['ID'] ){

				//$selectedCategory='selected="selected"';

			}

			$accountBalance = '$0.00';	

			if($payment_category['Balance']!="" && $payment_category['Balance']!=NULL){

				$accountBalance = '$'.number_format($payment_category['Balance'],2);

			}

			$accountType=$payment_category['Type'];

			$accountCategory=$payment_category['Category'];

			echo '<option class=" jobcapperAccountJob payment_'.$payment_category['Type'].'" data-type="'.$accountType.'" data-category="'.$accountCategory.'" value="'.$payment_category['AccountID'].'" '.$selectedCategory.'>'.$payment_category['Name'].'('.$accountBalance.')</option>';

			//$payment_category['Number']."-".

			?>

			

         

        <?php } ?>

    </select> </div>

    <p>Manage accounts on the <a target="_blank" href="<?php echo site_url('payments/accounts');?>">Financial Page</a></p>

 

</div>

<?php } ?>



     <?php   /*  <div class="slider_content_row">

          <div class="slider_txtfield">

			<label>Expense Category<span class="text-danger">*</span></label>

			<select name="payment_category" id="payment_category" class="form-control  select_dropdown">

			  <option value="">Select</option>

			  <?php 

			  foreach($expense_cat as $expense_key=>$expenseval){   

					switch($this->input->get('entity')){

						case 'vendor' :

						echo '<option value="'.$expenseval['EntityID'].'" '.(($expenseval['Name']=='Materials(COGS)')?"selected":"").'>'.$expenseval['Name'].'</option>';

						break;

						case 'subcontract' :

						case 'sales':

						case 'manager':

						echo '<option value="'.$expenseval['EntityID'].'" '.(($expenseval['Name']=='Contract Labor(COGS)')?"selected":"").'>'.$expenseval['Name'].'</option>';

						break;

						default :

						echo '<option value="'.$expenseval['EntityID'].'" '.(($expenseval['Name']=='Miscellaneous(COGS)')?"selected":"").'>'.$expenseval['Name'].'</option>';

						break;

					}

				}?> 

			  

			</select>

		  </div>

		</div> */ ?>



