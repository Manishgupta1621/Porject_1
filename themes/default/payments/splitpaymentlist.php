<?php 

$showBalanceCheck = true;

if(isset($_GET['client_job'])){

		$showBalanceCheck = false;

}

if(isset($_GET['submit'])){

		$showBalanceCheck = false;

}



?>
<style type="text/css">
	#accountPaymentHtml td:last-child{
		width: 100px;
		text-align: right;
	}
</style>



<div class="mobile_only_table mobile_accordian">

  <div class="table_head_parent">

    <div class="txtalighright table_row">

      <div class="table_head">

        <input type="checkbox" name="selecctAllRecord" id="selecctAllRecord">

      </div>

      <div class="table_head">Date</div>

      <!--<th>Account</th>-->

      <div class="table_head">Category</div>

      <div class="table_head">Payee</div>

      <div class="table_head">Check Num</div>

      <div class="table_head">Job#</div>

      <div class="table_head">Client Name</div>

      <?php /*<th>Debit</th>

      <th>Credit</th>*/?>

      <div class="table_head text_align_left">Amount</div>

      <?php if($showBalanceCheck == true){ ?>

      <div class="table_head text_align_left">Balance</div>

      <?php } ?>

      <div class="table_head text-align:left;">Action</div>

    </div>

  </div>

  <div class="table_data_parent">

    <div class="accordion"> 

      <!--<tr class="payment_diff_row">
      <td colspan="7"></td>
      <td    class="text-success text_align_right" ><strong id="top-balance"><?php //echo $totalBalanceAmount ; ?></strong></td>
      <td  colspan="1"  class="text-success"  align="center" style="text-align:center"></td>
      </tr>-->
      <?php 
	  //pr($paymentRecords);die;
		if(check_privileges('payments')==true){
		//echo "<pre>";print_r($paymentRecords);
		if(isset($paymentRecords) && $paymentRecords!="") { 
		$BalanceAmount = $totalBalanceAmount;
		$counterPayment = 1;
		foreach($paymentRecords as $record){
				/*if($record['Direction'] == 'Paid') {
					$BalanceAmount = $BalanceAmount-$record['Amount'];
				}elseif($record['Direction'] == 'Received'){
					$BalanceAmount = $BalanceAmount+$record['Amount'];
				}*/

				if($record['PeopleName']!=null){

					$FromNameLink = site_url('people/view')."/".$record['PersonID'];

					$FromName = $record['PeopleName'];	

				}elseif($record['VendorName']!=null){

					$FromNameLink = site_url('vendor/view')."/".$record['VendorID'];

					$FromName = $record['VendorName'];

				}elseif($record['ClientName']!=null){

					$FromNameLink = site_url('client/view')."/".$record['ClientID'];

					$FromName = $record['ClientName'];

				}elseif($record['miscellaneousName']!=null){

					$FromNameLink= '';

					$FromName = $record['miscellaneousName'];

				}else{

					$FromNameLink = '';

					$FromName = '';

				}				

			if($record['EntityType'] == PAYMENT_ENTITY_TYPE_SALESPERSON){

				$CompanyRole= COMPANY_ROLE_SALEPERSON;

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_SALESPERSON){

				$CompanyRole= COMPANY_ROLE_MANAGER;

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_SUBCONTRACTOR){

				$CompanyRole= COMPANY_ROLE_SUBCONTRACTOR;

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR){

				$CompanyRole= COMPANY_ROLE_INSURANCEADJUSTER;

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_VENDOR){

				$CompanyRole= ROLE_VENDOR;

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_MISCELLAENOUS){

				$CompanyRole= ROLE_MISCELLANEOUS;				

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_CLIENT){

				$CompanyRole= ROLE_CLIENT;

			}else {

				$CompanyRole = '';				

			}

			?>

      <h3> <i> <?php 

	  if($counterPayment == 1){

			if($BalanceAmount<0){

				echo "<strong>-$".str_replace("-","",number_format($BalanceAmount,2))."</strong>";

			}else{

				echo "<strong>$".number_format($BalanceAmount,2)."</strong>";

			}

			

	  }else {

			if($BalanceAmount<0){

				echo "-$".str_replace("-","",number_format($BalanceAmount,2));

			}else{

				echo "$".number_format($BalanceAmount,2);

			}

	  }

	  ?></i> 

      <span class=""><?php echo $FromName;?></span> </h3>
      <div class="table_row">
        <div class="table_data">
          <input type="checkbox" name="payment_data[]" class="checkboxInner" value="<?php echo $record['PaymentID'] ?>">
        </div>

        <div class="table_data text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>" >

          <?php  echo mdate($this->config->item('dateFormatString'),strtotime($record['Date'])); ?>

        </div>

        <!--<td class="text-success" onclick="selectRow('<?php //echo $record['PaymentID'] ?>')" id="<?php //echo $record['PaymentID'] ?>" ><?php //echo $record['AccountName'] ?></td>-->

        <div class="table_data" scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"><?php echo $record['PaymentCategoryName'] ?></div>

        <div class="table_data" scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"><?php echo $FromName;?></div>

        <div class="table_data" scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"><?php echo $record['CheckNum'] ?></div>

        <?php /*<td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">

	  <?php if($record['Credit']!="0.00" && $record['Credit']!="" && $record['Credit']!=NULL){ echo "$".number_format($record['Credit'],2);}else {}?></td>

      <td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"> <?php if($record['Debit']!="0.00" && $record['Debit']!="" && $record['Debit']!=NULL){echo "$".number_format($record['Debit'],2);}else {}?></td>*/?>

        <div class="table_data text-success" >

          <?php if($record['JobBaseID']!="" && $record['JobBaseID']!=NULL) { ?>

          <a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" target="_blank"> <?php echo $record['JobPreset']."-".$record['JobNumber'];?></a>

          <?php } ?>

        </div>

        <div class="table_data"><?php echo @$record['JobClientName']?></div>

        <div class="table_data text_align_right" scope="row jas" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">

          <?php 

	   //echo $record['Credit'];

	   if($record['Credit']!="0.00" && $record['Credit']!="" && $record['Credit']!=NULL){ echo "<font color='red'>$ ".number_format($record['Credit'],2)."</font>";}else {echo "$ ".number_format($record['Debit'],2)."";}?>

        </div>

        <?php if($showBalanceCheck == true){ ?>

        <div scope="row"  class="text_align_right table_data" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">

        <?php 

	  /*		  

	  if($counterPayment == 1){

			if($BalanceAmount<0){

				$BalanceAmount="$ ".number_format($BalanceAmount,2);

			}else{

				$BalanceAmount="$ ".number_format($BalanceAmount,2);

			}

			

	  }else {

			if($BalanceAmount<0){

				$BalanceAmount="$ ".number_format($BalanceAmount,2);

			}else{

				$BalanceAmount="$ ".number_format($BalanceAmount,2);

			}

	  }*/

	  echo "<strong>$".number_format($BalanceAmount,2)."</strong>";

	  ?>

      </div>

      <?php } ?>

      <div style="vertical-align: middle;text-align:right;" class="text-muted force_right table_data">

        <?php if($record['JobBaseID']!="" && $record['JobBaseID']!=NULL) { ?>

        <a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" class="" title="view job"><i class="table_ico fa fa-search green_ico" title="view job"></i></a>

        <?php } ?>

        <?php 

		 // echo $record['JobBaseEntityID'];

			/*if($record['JobBaseEntityID'] != NULL &&  $record['JobBaseEntityID'] != '') {  }else { */

			 if(check_privileges('edit-payment')==true){ ?>

        <a  href="#"  onclick="edit_payment_section('<?php echo $record['PaymentID'];?>')" id="row_modal_1"  class="open-AddDialog editAction" data-id="<?php echo $record['PaymentID'];?>" data-toggle="modal" data-target="#ajax_payment_form" title='Edit Payment '> <i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a>

        <?php /*<a href="<?php echo site_url('edit-payment/'.$record['PaymentID']."?type=".$CompanyRole);?>"><i class="glyphicon glyphicon-edit glyphiconEditCstm" title="Edit"></i> </a>*/?>

        <?php }  if(check_privileges('delete-payment')==true){ ?>

        <a class="deleteAction" href="<?php echo site_url('payments/delete/'.$record['PaymentID']);?>" onclick="return deletePayment();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>

        <?php }

		  // }

		   ?>

      </div>

    </div>

    <?php 

				

					$BalanceAmount = $BalanceAmount-$record['Amount'];

	

	$counterPayment++;

	} } else { ?>

    <h3>No data found</h3>

              <div class="no_data_found table_row">

      <div class="text-success table_data" style="text-align:center">No Records found in database </div>

    </div>

    <?php } } else { ?>

    <h3>No permission</h3>

              <div class="no_data_found table_row">

      <div class="text-success table_data" style="text-align:center">you have not permission of payment list. please contact to administrator. </div>

    </div>

    <?php } if(!isset($_GET['client_job']) || !isset($_GET['client'])) { ?>

    <!--<div id="lastPaymentSectionRow" class="payment_diff_row table_row">

      <td colspan="7"></td>

      <td class="text-success text_align_right"  align="center" style="text-align:left"><strong id="bottom_balance">$<?php //echo number_format($previousBalanceAmount,2);?></strong></td>

      <td colspan="2"></td>

    </div>-->

    <?php } ?>

  </div>

</div>

</div>
<div class="msgtext">
*<img alt="" src="<?php echo SITE_THEME;?>default/assets/images/arrow_icon.png" height="30px"> Click to show split check details</div>

<div class="vendor_table">

<table class="table zredstyle nomar table-bordered table-striped font-table paymentListTable mobiletable desktop_table" id="vendorpagetop">
  <thead>
    <tr class="txtalighright">

	 <th><input type="checkbox" name="selecctAllRecord" id="selecctAllRecord"></th>

      <th>Date</th>

      <!--<th>Account</th>-->

      <th>Category</th>

      <th>Payee</th>

	  <th>Check Num</th>

      <th>Job#</th>

	  <th>Client Name</th>

	  

      <?php /*<th>Debit</th>

      <th>Credit</th>*/?>

      <th class="text_align_left">Amount</th>
      <?php if($showBalanceCheck == true){ ?>
      <th class="text_align_left">Balance</th>
	  <?php } ?>
      <th >Authentication</th>
      <th style="text-align:center;">Action</th>

    </tr>

  </thead>

  <tbody id="accountPaymentHtml">

    <!--<tr class="payment_diff_row">

      <td colspan="7"></td>

      <td    class="text-success text_align_right" ><strong id="top-balance"><?php //echo $totalBalanceAmount ; ?></strong></td>

      <td  colspan="1"  class="text-success"  align="center" style="text-align:center"></td>

    </tr>-->

    <?php //pr($paymentRecords);die;

		if(check_privileges('payments')==true){

		//echo "<pre>";print_r($paymentRecords);

		if(isset($paymentRecords) && $paymentRecords!="") { 

		$BalanceAmount = $currentBalanceAmount;

		$counterPayment = 1;

			foreach($paymentRecords as $record){

				/*if($record['Direction'] == 'Paid') {

					$BalanceAmount = $BalanceAmount-$record['Amount'];

				}elseif($record['Direction'] == 'Received'){

					$BalanceAmount = $BalanceAmount+$record['Amount'];

				}*/

				if($record['PeopleName']!=null){

					$FromNameLink = site_url('people/view')."/".$record['PersonID'];

					$FromName = $record['PeopleName'];	

				}elseif($record['VendorName']!=null){

					$FromNameLink = site_url('vendor/view')."/".$record['VendorID'];

					$FromName = $record['VendorName'];

				}elseif($record['ClientName']!=null){

					$FromNameLink = site_url('client/view')."/".$record['ClientID'];

					$FromName = $record['ClientName'];

				}elseif($record['miscellaneousName']!=null){

					$FromNameLink= '';

					$FromName = $record['miscellaneousName'];

				}else{

					$FromNameLink = '';

					$FromName = '';

				}				

			if($record['EntityType'] == PAYMENT_ENTITY_TYPE_SALESPERSON){

				$CompanyRole= COMPANY_ROLE_SALEPERSON;

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_SALESPERSON){

				$CompanyRole= COMPANY_ROLE_MANAGER;

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_SUBCONTRACTOR){

				$CompanyRole= COMPANY_ROLE_SUBCONTRACTOR;

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR){

				$CompanyRole= COMPANY_ROLE_INSURANCEADJUSTER;

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_VENDOR){

				$CompanyRole= ROLE_VENDOR;

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_MISCELLAENOUS){

				$CompanyRole= ROLE_MISCELLANEOUS;				

			}elseif($record['EntityType'] == PAYMENT_ENTITY_TYPE_CLIENT){

				$CompanyRole= ROLE_CLIENT;

			}else {

				$CompanyRole = '';				

			}

			?>

		<tr>

		<td><input type="checkbox" name="payment_data[]" class="checkboxInner" value="<?php echo $record['PaymentID'] ?>"></td>

      <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>" ><?php  echo mdate($this->config->item('dateFormatString'),strtotime($record['Date'])); ?></td>

      <!--<td class="text-success" onclick="selectRow('<?php //echo $record['PaymentID'] ?>')" id="<?php //echo $record['PaymentID'] ?>" ><?php //echo $record['AccountName'] ?></td>-->

      <td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"><?php echo $record['PaymentCategoryName'] ?></td>

      <td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"><?php echo $FromName;?></td>

	  <td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"><?php echo $record['CheckNum'] ?></td>

      <?php /*<td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">

	  <?php if($record['Credit']!="0.00" && $record['Credit']!="" && $record['Credit']!=NULL){ echo "$".number_format($record['Credit'],2);}else {}?></td>

      <td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"> <?php if($record['Debit']!="0.00" && $record['Debit']!="" && $record['Debit']!=NULL){echo "$".number_format($record['Debit'],2);}else {}?></td>*/?>

      <td class="text-success" ><?php if($record['JobBaseID']!="" && $record['JobBaseID']!=NULL) { ?>

        <a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" target="_blank"> <?php echo $record['JobPreset']."-".$record['JobNumber'];?></a>

        <?php } ?></td>

		<td><?php echo @$record['JobClientName']?></td>

      <td scope="row jas" class="text_align_right" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>"><?php 	 

	   if($record['Credit']!="0.00" && $record['Credit']!="" && $record['Credit']!=NULL){ 

			echo "<font>$ ".number_format($record['Credit'],2)."</font>";

		}else if($record['Credit']<0){ 

			echo "<font>$ -".number_format($record['Credit'],2)."</font>";

		}

	   else {

			echo "$ ".number_format($record['Debit'],2)."";

		}?></td>

    

		<?php if($showBalanceCheck == true){ ?>

      <td scope="row"  class="text_align_right" onclick="selectRow('<?php echo $record['PaymentID'] ?>')" id="<?php echo $record['PaymentID'] ?>">

		

	  <?php

	/*		  

	  if($counterPayment == 1){

			if($BalanceAmount<0){

				$BalanceAmount="$ ".number_format($BalanceAmount,2);

			}else{

				$BalanceAmount="$ ".number_format($BalanceAmount,2);

			}

			

	  }else {

			if($BalanceAmount<0){

				$BalanceAmount="$ ".number_format($BalanceAmount,2);

			}else{

				$BalanceAmount="$ ".number_format($BalanceAmount,2);

			}

	  }*/

	  

	  echo "<strong>$".number_format($BalanceAmount,2)."</strong>";

	  ?></td>

	  <?php } ?>

		

      <td style="vertical-align: middle;text-align:right;" class="text-muted force_right jobCapperPayment_<?php echo $record['PaymentID']?>">

		<?php if($record['JobBaseID']!="" && $record['JobBaseID']!=NULL) { ?>

		<a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" class="" title="view job"><i class="table_ico fa fa-search green_ico" title="view job"></i></a>

		<?php } ?>

	  <?php 

		 // echo $record['JobBaseEntityID'];

			/*if($record['JobBaseEntityID'] != NULL &&  $record['JobBaseEntityID'] != '') {  }else { */

			 if(check_privileges('edit-payment')==true){ ?>

        <a  href="#"  onclick="edit_payment_section('<?php echo $record['PaymentID'];?>')" id="row_modal_1"  class="open-AddDialog editAction" data-id="<?php echo $record['PaymentID'];?>" data-toggle="modal" data-target="#ajax_payment_form" title='Edit Payment '> <i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a>

        <?php /*<a href="<?php echo site_url('edit-payment/'.$record['PaymentID']."?type=".$CompanyRole);?>"><i class="glyphicon glyphicon-edit glyphiconEditCstm" title="Edit"></i> </a>*/?>

        <?php }  if(check_privileges('delete-payment')==true){ ?>

        <a class="deleteAction" href="<?php echo site_url('payments/delete/'.$record['PaymentID']);?>" onclick="return deletePayment();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>

        <?php }

		  // }

		   ?></td>

    </tr>

    <?php 

				

				if($record['Credit']!="0.00" && $record['Credit']!="" && $record['Credit']!=NULL){ 

					$BalanceAmount = $BalanceAmount+$record['Credit'];

				}else {

					$BalanceAmount = $BalanceAmount-$record['Debit'];

				}

				?>

				<?php

	$counterPayment++;

	} } else { ?>

    <tr>

      <td    class="text-success" colspan="10" align="center" style="text-align:center">No Records found in database </td>

    </tr>

    <?php } } else { ?>

    <tr>

      <td    class="text-success" colspan="10" align="center" style="text-align:center">you have not permission of payment list. please contact to administrator. </td>

    </tr>

    <?php } if(!isset($_GET['client_job']) || !isset($_GET['client'])) { ?>

    <tr id="lastPaymentSectionRow" class="payment_diff_row">

      <td colspan="7"></td>

      <td class="text-success text_align_right"  align="center" style="text-align:left"><strong id="bottom_balance">$<?php echo number_format($previousBalanceAmount,2);?></strong></td>

      <td colspan="2"></td>

    </tr>

	<?php } ?>

  </tbody>

</table>
</div>
<div class="col-md-100 small_float top-margin">

  <div class="col-md-70 textAlignLeft" id="jobCapperDynamicPaymentLink"><div class="pagination-custom"><?php //echo $paginglinks;?></div></div>

  <div class="col-md-30 textAlignRight"> <?php //echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?> </div>

</div>



<input type="hidden" name="total_account_balance" id="total_account_balance" value="<?php  if($BalanceAmount!="" && $BalanceAmount!=NULL){echo $BalanceAmount;}else { echo "0.00";}?>">
<input type="hidden" name="total_account_balance_for_delete" id="total_account_balance_for_delete" value="<?php  if($total_account_balance_for_delete!="" && $total_account_balance_for_delete!=NULL){echo $total_account_balance_for_delete;}else { echo "0.00";}?>">

<script>



 $("#selecctAllRecord").change(function(){

      $(".checkboxInner").prop('checked', $(this).prop("checked"));

    });

	

	$('.doAction').on('change', function() {

			var recordIds = [];

			$(".checkboxInner").each(function () {

				if ($(this).is(":checked")) {

					recordIds.push($(this).val());

				}

			});

		 

			var action = this.value ;

			var count = $(".checkboxInner:checked").length;

			if(action!='' && count >0 ){

			

				if(action == 'TransferFund'){	

					hideID = $('.accountOptionID').val();

					$('#ajax_tranfer_payment_form').modal('show');	

					$("#trasfer_payment_account_id option").show();					

					$("#trasfer_payment_account_id option[value=" + hideID + "]").hide();

				}else if(action == 'DeletePayment'){

					

					if (confirm("Are you sure you want to delete selected payments?")) {

						$.ajax({ 

						url: '<?php echo site_url("payments/deleteSelectedPayment");?>',		

						method: 'post',

						data: {recordIds: recordIds},

						success: function(resp) {

							window.location.reload();

						}

						});

						return true;

					}else {

						$(".doAction").val('');

						return false;

					}

				}

				else if(action == 'addtodeposit'){				

					if(!$(this).hasClass('addDepositAlert')){

						$.ajax({ 

						url: '<?php echo site_url("payments/depositSelectedPayment");?>',		

						method: 'post',

						data: {recordIds: recordIds},

						success: function(resp) {

							window.location.href="<?php echo current_url()?>?AccountID=<?php echo $this->input->get('AccountID')?>";

						}

						});

						return true;

					}else{

						alert('Please add payment for deposit');

						return false;

					}

				}

				else if(action == 'addtopayout'){				

					

						$.ajax({ 

						url: '<?php echo site_url("payments/payoutSelectedPayment");?>',		

						method: 'post',

						data: {recordIds: recordIds},

						success: function(resp) {

							window.location.href="<?php echo current_url()?>?AccountID=<?php echo $this->input->get('AccountID')?>";

						}

						});

						return true;

					

				}

			}else{



				alert('Please select a payment to continue.');

				$(".doAction").val('');



			}



   });

</script> 

<style>

.btn.greenbtn.export_finance {

  font-size: 13px;

  margin-bottom: -1%;

  margin-left: 111%;

  margin-top: -23%;

  padding: 6px 14px 7px 17px;

  text-align: center;

}



</style>

