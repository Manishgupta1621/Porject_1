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
  <div class="" id="mobDisplayViewJob">
       <div class=" view_job_role_row row_bg_viewjob text-center">
		<div class="col-xs-33 col-md-17 mob_th_view text-left">Date</div>
		<div class="col-xs-33 col-md-17 mob_th_view text-left">Check</div>
		<div class="col-xs-33 col-md-21 mob_th_view text-left hidden-xs">Paid to</div>
		<div class="col-xs-33 col-md-9 mob_th_view text-left hidden-xs">Type</div>
		<div class="col-xs-33 col-md-18 mob_th_view text-right">Amount</div>
		<div class="col-xs-33 col-md-18 mob_th_view text-center hidden-xs">Action</div>
		</div> 
    <div id="miscPaymentBody">
      <?php
  		
  $MiscellaneousPaymentTotal = 0;
  if(isset($MiscellaneousPayment) && $MiscellaneousPayment!="") { 
  foreach($MiscellaneousPayment as $record) {   
  $MiscellaneousPaymentTotal+=$record['Amount'];  
  ?>
    <div class=" view_job_role_row row_bg_viewjob text-center">
       <div class="col-xs-33 col-md-17 mob_td_view text-left"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></div>
       <div class="col-xs-33 col-md-17 mob_td_view text-left"><?php echo $record['CheckNum'];
	  if($record['CheckNum']){ ?>
          <input type="hidden" id="checknum_miscellaneousPayment_<?php echo $record['ID']?>" value="1"/>
          <?php }else{ ?>
          <input type="hidden" id="checknum_miscellaneousPayment_<?php echo $record['ID']?>" value="0"/>
          <?php } ?></div>
        <div class="col-xs-33 col-md-21 mob_td_view text-left"><?php echo $record['Name'];if(strpos($record['Amount'], '-') !== false){	echo '(Refund)';}  ?></div>
        <div class="col-xs-33 col-md-9 mob_td_view text-left" style="text-align:right;">$<?php echo number_format(str_replace('-','',$record['Amount']),2);?></div>
        <div class="col-xs-33 col-md-18 mob_td_view text-left"><?php if(check_privileges('edit-miscellaneous-payment')==true){ ?>
          <a class='editAction' title="Edit payment" href="javascript:void(0);"onclick="editClientPayment('<?php echo site_url('jobpayment/edit/'.$record['ID'].'?from=viewjob&param='.ROLE_MISCELLANEOUS);?>','Edit Miscellaneous Payment','miscellaneousPayment','<?php echo $record['ID']?>',this);"><span class="fa fa-edit table_ico yellow_ico"></span></a>
          <input type="hidden" id="paidto_miscellaneousPayment_<?php echo $record['ID']?>" value="<?php echo $record['Name']?>"/>
          <input type="hidden" id="account_miscellaneousPayment_<?php echo $record['ID']?>" value="<?php echo $record['account_name']?>"/>
          <input type="hidden" id="account_type_miscellaneousPayment_<?php echo $record['ID']?>" value="<?php echo $record['AccountID']?>"/>
          <?php }
		  
		  if(check_privileges('delete-miscellaneous-payment')==true){ ?>
          <a href="javascript:void(0);" title="Delete payment" class="deleteAction" onclick="deleteSlidePayment(this,'<?php echo site_url('jobpayment/delete/'.$record['ID'].'?from=viewjob&param='.ROLE_MISCELLANEOUS);?>');"><span class="fa fa-close table_ico red_ico"></span></a>
          <?php } ?></div>
      </div>
      <?php } } else { ?>
      <div class="empty_row_payment">
        <div colspan="5" class="text-center"> No Miscellaneous Payments Found</div>
      </div>
      <?php } ?>
    </div>
    </div>
</div>
<?php } ?>
