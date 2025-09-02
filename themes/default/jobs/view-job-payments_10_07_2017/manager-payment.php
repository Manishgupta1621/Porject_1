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
    <table class="common_table" cellpadding="0" cellspacing="0" width="100%" id="managerpayment">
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
      <tbody id="managerPaymentBody">
        <?php 
  $ManagerPaymentTotal = 0;
  if(isset($ManagerPayment) && $ManagerPayment!="") {
  foreach($ManagerPayment as $record) {
    $ManagerPaymentTotal+=$record['Amount'];
  ?>
        <tr>
          <td><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></td>
          <td ><?php echo $record['CheckNum'];
	  if($record['CheckNum']){ ?>
            <input type="hidden" id="checknum_managerpayment_<?php echo $record['ID']?>" value="1"/>
            <?php }else{ ?>
            <input type="hidden" id="checknum_managerpayment_<?php echo $record['ID']?>" value="0"/>
            <?php } ?></td>
          <td><?php echo $record['Name'];if(strpos($record['Amount'], '-') !== false){	echo '(Refund)';}  ?></td>
          <td style="text-align:right;">$<?php echo number_format(str_replace('-','',$record['Amount']),2);?></td>
		  <td><?php
			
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
				
			echo $parentrec;  ?></td>
          <td><?php 
    if(check_privileges('edit-manager-payment')==true){ ?>
            <a class='editAction' title="Edit payment" href="javascript:void(0);" onclick="editClientPayment('<?php echo site_url('jobpayment/edit/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_MANAGER);?>','Edit Manager Payment','managerpayment','<?php echo $record['ID']?>',this);"><span class="fa fa-edit table_ico yellow_ico"></span></a>
            <input type="hidden" id="paidto_managerpayment_<?php echo $record['ID']?>" value="<?php echo $record['Name']?>"/>
            <input type="hidden" id="account_managerpayment_<?php echo $record['ID']?>" value="<?php echo $record['account_name']?>"/>
            <input type="hidden" id="account_type_managerpayment_<?php echo $record['ID']?>" value="<?php echo $record['AccountID']?>"/>
            <?php }  if(check_privileges('delete-manager-payment')==true){ ?>
            <a href="javascript:void(0);" title="Delete payment" class="deleteAction" onclick="deleteSlidePayment(this,'<?php echo site_url('jobpayment/delete/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_MANAGER);?>');"><span class="fa fa-close table_ico red_ico"></span></a>
            <?php } ?></td>
        </tr>
        <?php } } else {?>
        <tr class="empty_row_payment">
          <td colspan="5" class="text-center"> No Manager Payments Found</td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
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
