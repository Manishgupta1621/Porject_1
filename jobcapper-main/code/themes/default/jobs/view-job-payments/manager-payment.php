<?php
$managerPaymentAddPermission  = check_privileges('add-manager-payment');
$managerPaymentViewPermission  = check_privileges('view-manager-payment');
 ?>


  <?php if($managerPaymentViewPermission==true){ 
	$ManagerPaymentTotal = 0;
	if(isset($ManagerPayment) && $ManagerPayment!="") {
		foreach($ManagerPayment as $record) {
			//$ManagerPaymentTotal+=$record['Amount'];
			if($record["TransactionTypeId"]==10){
				$ManagerPaymentTotal-=$record['Amount'];
			}else{
				$ManagerPaymentTotal+=$record['Amount'];
			}
		}
	}
  ?>
  <div class="block_for_view">
    <h2 class="modified_head"><span>Manager Expenses</span>
      <?php  // if(isset($ManagerPayment) && $ManagerPayment!="") { ?>
      <!--<a href="<?php echo base_url('jobs/manager_export_payment/'.$JobRecord[0]['EntityID'].''); ?>" class="btn greenbtn export_client" style='float: left;margin: 0 0 0 5px;padding: 4px 12px;'>Export</a>-->
      <?php //} ?>
      <div class="circle_icons">
        <?php if($managerPaymentAddPermission==true){ ?>
        <a href="javascript:void(0);" title="Add Manager Expense" onclick="addClientPayment('<?php echo site_url('jobpayment/add/'.$JobRecord[0]['JobBaseID'].'?param='.COMPANY_ROLE_MANAGER);?>','Add Manager Expense','managerpayment')" class="circle_ico fa fa-plus addAction"></a>
        <?php } ?>
      </div>
      <p class="payment_total_value"> $<i class="view-job-payment-list-span"><?php if ($ManagerPaymentTotal < 0) {  $ManagerPaymentTotal = 0; }	 echo number_format($ManagerPaymentTotal,2);?>
        </i> </p>
    </h2>
     <div class="" id="mobDisplayViewJob">
       <div class=" view_job_role_row row_bg_viewjob text-center">
		<div class="col-xs-33 col-md-17 mob_th_view text-left">Date</div>
		<div class="col-xs-33 col-md-17 mob_th_view text-left">Check</div>
		<div class="col-xs-33 col-md-19 mob_th_view text-left hidden-xs">Paid to</div>
		<div class="col-xs-33 col-md-9 mob_th_view text-left hidden-xs">Type</div>
		<div class="col-xs-33 col-md-20 mob_th_view text-center">Amount</div>
		<div class="col-xs-33 col-md-18 mob_th_view text-center hidden-xs">Action</div>
		</div> 
    
    <div id="managerPaymentBody">
        <?php 
  $ManagerPaymentTotal = 0;
  if(isset($ManagerPayment) && $ManagerPayment!="") {
  foreach($ManagerPayment as $record) {
    $ManagerPaymentTotal+=$record['Amount'];
  ?>
      <div class=" view_job_role_row row_bg_viewjob text-center">
        <div class="col-xs-33 col-md-17 mob_td_view text-left"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></div>
        <div class="col-xs-33 col-md-17 mob_td_view text-left"><?php echo $record['CheckNum'];
			if($record['CheckNum']){ ?>
            <input type="hidden" id="checknum_managerpayment_<?php echo $record['ID']?>" value="1"/>
            <?php }else{ ?>
            <input type="hidden" id="checknum_managerpayment_<?php echo $record['ID']?>" value="0"/>
            <?php } ?>
		</div>
        <div class="col-xs-33 col-md-14 mob_td_view text-left"><?php echo $record['Name'];if(strpos($record['Amount'], '-') !== false){	echo '(Refund)';}  ?></div>
        <div class="col-xs-33 col-md-14 mob_td_view text-left" style="text-align:right;">$<?php echo number_format(str_replace('-','',$record['Amount']),2);?></div>
		<div class="col-xs-33 col-md-20 mob_td_view text-left"><?php
			
			$parentrec = '';
				$paymenttype = '';
				if($record['ExpenseParentID']>0){
				$parentrec = ' <img alt="" title="Split Cheque" src="'.base_url().'themes/default/assets/images/checkbook-icon.jpg" width="25px">';
				$paymenttype = 'split check';
				}
				if($record['PayParentID']>0){
				$parentrec .= ' <i title="Deposit" class="fa fa-money green_text_ico table_ico" aria-hidden="true"></i>';
				$paymenttype = 'deposit';
				}
				
			echo $parentrec;  ?></div>
          <div class="col-xs-33 col-md-18 mob_td_view text-left"><?php 
    if(check_privileges('edit-manager-payment')==true){ ?>
            <a class='editAction' title="Edit payment" href="javascript:void(0);" onclick="editClientPayment('<?php echo site_url('jobpayment/edit/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_MANAGER);?>','Edit Manager Payment','managerpayment','<?php echo $record['ID']?>',this);"><span class="fa fa-edit table_ico yellow_ico"></span></a>
            <input type="hidden" id="paidto_managerpayment_<?php echo $record['ID']?>" value="<?php echo $record['Name']?>"/>
            <input type="hidden" id="account_managerpayment_<?php echo $record['ID']?>" value="<?php echo $record['account_name']?>"/>
            <input type="hidden" id="account_type_managerpayment_<?php echo $record['ID']?>" value="<?php echo $record['AccountID']?>"/>
            <?php }  if(check_privileges('delete-manager-payment')==true){ ?>
            <a href="javascript:void(0);" title="Delete payment" class="deleteAction" onclick="deleteSlidePayment(this,'<?php echo site_url('jobpayment/delete/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_MANAGER);?>');"><span class="fa fa-close table_ico red_ico"></span></a>
            <?php } ?></div>
        </div>
        <?php } } else {?>
        <div class="empty_row_payment">
          <div colspan="5" class="text-center"> No Manager Payments Found</div>
        </div>
        <?php } ?>
      </div>
      </div>
    <?php } ?>
    <?php if($managerPaymentViewPermission==true || $managerPaymentAddPermission==true ){ ?>
    <!--<div class="col-md-100 margin-top-7">
      <div class="row">
        <?php //if($managerPaymentViewPermission==true){ ?>
        <div class="paymnent_totals">
          <label class="nonemarging">Total Manager Payments:</label>
          <span class="view-job-payment-list-span">$
          <?php  //if ($ManagerPaymentTotal < 0) {  $ManagerPaymentTotal = 0; }	 echo number_format($ManagerPaymentTotal,2);?>
          </span></div>
        <?php //} ?>
        <?php //if($managerPaymentViewPermission==true){ ?>
        <?php //} ?>
      </div>
    </div>--> 
  </div>

  <?php } ?>
