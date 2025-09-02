<?php
$miscellaneousPaymentAddPermission  = check_privileges('add-miscellaneous-payment');
$miscellaneousPaymentViewPermission  = check_privileges('view-miscellaneous-payment');
 ?>


<?php if($miscellaneousPaymentViewPermission==true){ 
	$MiscellaneousPaymentTotal=0.00;
	if(isset($MiscellaneousPayment) && $MiscellaneousPayment!="") {
		foreach($MiscellaneousPayment as $record) { 
			//$MiscellaneousPaymentTotal+=$record['Amount'];
			if($record["TransactionTypeId"]==10){
				$MiscellaneousPaymentTotal-=$record['Amount'];
			}else{
				$MiscellaneousPaymentTotal+=$record['Amount'];
			}
		}
	}
?>
<div class="block_for_view">
  <h2 class="modified_head"><span>Miscellaneous Expenses</span>
    <?php // if(isset($MiscellaneousPayment) && $MiscellaneousPayment!="") {  ?>
    <!-- <a href="<?php echo base_url('jobs/miscellaneous_export_payment/'.$JobRecord[0]['EntityID'].''); ?>" class="btn greenbtn export_client" style='float: left;margin: 0 0 0 5px;padding: 4px 12px;'>Export</a>-->
    <?php //} ?>
    <div class="circle_icons">
      <?php if($miscellaneousPaymentAddPermission==true){ ?>
      <a href="javascript:void(0);" title="Add Misc Expense" onclick="addClientPayment('<?php echo site_url('jobpayment/add/'.$JobRecord[0]['JobBaseID'].'?param='.ROLE_MISCELLANEOUS);?>','Add Misc Expense','miscellaneousPayment')" class="circle_ico fa fa-plus addAction"></a>
      <?php } ?>
    </div>
    <p class="payment_total_value">$<i class="view-job-payment-list-span"><?php if ($MiscellaneousPaymentTotal < 0) {  $MiscellaneousPaymentTotal = 0; }	 echo number_format($MiscellaneousPaymentTotal,2);?>
      </i> </p>
  </h2>
  <table class="common_table" cellpadding="0" cellspacing="0" width="100%" id="miscellaneousPayment">
    <thead>
      <tr class="header">
        <th class="col-md-20">Date</th>
        <th class="col-md-20"> Check </th>
        <th class="col-md-30">Paid to </th>
		<th class="col-md-10">Type</th>
        <th class="col-md-20" style="text-align:right;">Amount</th>
        <th class="col-md-10" style="min-width: 100px;">Action</th>
      </tr>
    </thead>
    <tbody id="miscPaymentBody">
      <?php
  		
  $MiscellaneousPaymentTotal = 0;
  if(isset($MiscellaneousPayment) && $MiscellaneousPayment!="") { 
  foreach($MiscellaneousPayment as $record) {   
  $MiscellaneousPaymentTotal+=$record['Amount'];  
  ?>
      <tr>
        <td><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></td>
        <td ><?php echo $record['CheckNum'];
	  if($record['CheckNum']){ ?>
          <input type="hidden" id="checknum_miscellaneousPayment_<?php echo $record['ID']?>" value="1"/>
          <?php }else{ ?>
          <input type="hidden" id="checknum_miscellaneousPayment_<?php echo $record['ID']?>" value="0"/>
          <?php } ?></td>
        <td><?php echo $record['Name'];if(strpos($record['Amount'], '-') !== false){	echo '(Refund)';}  ?></td>
        <td style="text-align:right;">$<?php echo number_format(str_replace('-','',$record['Amount']),2);?></td>
        <td><?php if(check_privileges('edit-miscellaneous-payment')==true){ ?>
          <a class='editAction' title="Edit payment" href="javascript:void(0);"onclick="editClientPayment('<?php echo site_url('jobpayment/edit/'.$record['ID'].'?from=viewjob&param='.ROLE_MISCELLANEOUS);?>','Edit Miscellaneous Payment','miscellaneousPayment','<?php echo $record['ID']?>',this);"><span class="fa fa-edit table_ico yellow_ico"></span></a>
          <input type="hidden" id="paidto_miscellaneousPayment_<?php echo $record['ID']?>" value="<?php echo $record['Name']?>"/>
          <input type="hidden" id="account_miscellaneousPayment_<?php echo $record['ID']?>" value="<?php echo $record['account_name']?>"/>
          <input type="hidden" id="account_type_miscellaneousPayment_<?php echo $record['ID']?>" value="<?php echo $record['AccountID']?>"/>
          <?php } 
    if(check_privileges('delete-miscellaneous-payment')==true){ ?>
          <a href="javascript:void(0);" title="Delete payment" class="deleteAction" onclick="deleteSlidePayment(this,'<?php echo site_url('jobpayment/delete/'.$record['ID'].'?from=viewjob&param='.ROLE_MISCELLANEOUS);?>');"><span class="fa fa-close table_ico red_ico"></span></a>
          <?php } ?></td>
      </tr>
      <?php } } else { ?>
      <tr class="empty_row_payment">
        <td colspan="5" class="text-center"> No Miscellaneous Payments Found</td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
  <?php } ?>
  <?php if($miscellaneousPaymentViewPermission==true || $miscellaneousPaymentAddPermission == true){ ?>
  <!--<div class="col-md-100 margin-top-7">
    <div class="row">
      <div class="lower_btns_job_view">
        <?php //if($miscellaneousPaymentViewPermission==true){ ?>
        <div class="paymnent_totals">
          <label class="nonemarging">Total Miscellaneous Payments:</label>
          <span class="view-job-payment-list-span">$
          <?php 	  //if ($MiscellaneousPaymentTotal < 0) {  $MiscellaneousPaymentTotal = 0; }	 echo number_format($MiscellaneousPaymentTotal,2);?>
          </span></div>
        <?php //} ?>
      </div>
      <?php //if($miscellaneousPaymentViewPermission==true){ ?>
      <?php //} ?>
    </div>
  </div>-->
  <?php } ?>
</div>

