<?php
$laborPaymentAddPermission  = check_privileges('add-labor-payment');
$laborPaymentViewPermission  = check_privileges('view-labor-payment');
 ?>


  <?php if($laborPaymentViewPermission==true){ 
	$SubContractorPaymentTotal=0.00;
	if(isset($SubContractorPayment) && $SubContractorPayment!="") {
		foreach($SubContractorPayment as $record) { 
			//$SubContractorPaymentTotal+=$record['Amount'];
			if($record["TransactionTypeId"]==10){
				$SubContractorPaymentTotal-=$record['Amount'];
			}else{
				$SubContractorPaymentTotal+=$record['Amount'];
			}
		}
	}
  ?>
  <div class="block_for_view">
    <h2 class="modified_head"><span>Labor Expenses</span>
      <div class="circle_icons">
        <?php if($laborPaymentViewPermission==true){ ?>
        <a href="javascript:void(0);" title="Add Labor Expense" onclick="addClientPayment('<?php echo site_url('jobpayment/add/'.$JobRecord[0]['JobBaseID'].'?param='.COMPANY_ROLE_SUBCONTRACTOR);?>','Add Labor Expense','laborpayment')" class="circle_ico fa fa-plus addAction"></a>
        <?php } ?>
      </div>
      <p class="payment_total_value"> $<i class="view-job-payment-list-span"><?php if ($SubContractorPaymentTotal < 0) {  $SubContractorPaymentTotal = 0; }	 echo number_format($SubContractorPaymentTotal,2);?>
        </i> </p>
    </h2>
    <table class="common_table" cellpadding="0" cellspacing="0" width="100%" id="laborpayment">
      <thead>
        <tr class="header">
          <th class="col-md-20">Date</th>
          <th class="col-md-20">Check </th>
          <th class="col-md-30">Paid to </th>
		  <th class="col-md-10">Type</th>
          <th class="col-md-20" style="text-align:right;">Amount</th>
          <th class="col-md-10" style="min-width: 100px;">Action</th>
        </tr>
      </thead>
      <tbody id="laborPaymentBody">
        <?php 
  $SubContractorPaymentTotal = 0;
  if(isset($SubContractorPayment) && $SubContractorPayment!="") {
    foreach($SubContractorPayment as $record) { 
    $SubContractorPaymentTotal+=$record['Amount'];
		if($record['IsInstaller']=='yes'){
			 $installer = '(Installer)';
		}else{
			$installer ='(Subcontractor)';
		}
	?>
        <tr>
          <td><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></td>
          <td ><?php echo $record['CheckNum'];
	  if($record['CheckNum']){ ?>
            <input type="hidden" id="checknum_laborpayment_<?php echo $record['ID']?>" value="1"/>
            <?php }else{ ?>
            <input type="hidden" id="checknum_laborpayment_<?php echo $record['ID']?>" value="0"/>
            <?php } ?></td>
          <td><?php echo $record['Name'];if(strpos($record['Amount'], '-') !== false){	echo '(Refund)';}  ?> <?php echo $installer; ?></td>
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
          <td><?php if(check_privileges('edit-labor-payment')==true){ ?>
            <a class='editAction' title="Edit payment" href="javascript:void(0);" onclick="editClientPayment('<?php echo site_url('jobpayment/edit//'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_SUBCONTRACTOR);?>','Edit Labor Payment','laborpayment','<?php echo $record['ID']?>',this);"><span class="fa fa-edit table_ico yellow_ico"></span></a>
            <input type="hidden" id="paidto_laborpayment_<?php echo $record['ID']?>" value="<?php echo $record['Name']?>"/>
            <input type="hidden" id="account_laborpayment_<?php echo $record['ID']?>" value="<?php echo $record['account_name']?>"/>
            <input type="hidden" id="account_type_laborpayment_<?php echo $record['ID']?>" value="<?php echo $record['AccountID']?>"/>
            <?php }  if(check_privileges('delete-labor-payment')==true){ ?>
            <a href="javascript:void(0);" title="Delete payment" class="deleteAction" onclick="deleteSlidePayment(this,'<?php echo site_url('jobpayment/delete/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_SUBCONTRACTOR);?>');"><span class="fa fa-close table_ico red_ico"></span></a>
            <?php } ?></td>
        </tr>
        <?php }
       if(isset($InsuranceAdjustorPayment) && $InsuranceAdjustorPayment!="") { 
  foreach($InsuranceAdjustorPayment as $record) {   
  $SubContractorPaymentTotal+=$record['Amount'];  
  ?>
        <tr>
          <td><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></td>
          <td><?php echo $record['CheckNum'];?></td>
          <td><?php echo $record['Name'];?>(Adjustor)</td>
          <td>$<?php echo number_format($record['Amount'],2);?></td>
          <td><?php if(check_privileges('edit-labor-payment')==true){ ?>
            <a class='btn btn-info btn-xs' href="<?php echo site_url('jobpayment/edit/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_SUBCONTRACTOR);?>"><span class="glyphicon glyphicon-edit"></span> Edit</a>
            <?php } 
    if(check_privileges('delete-labor-payment')==true){ ?>
            <a href="<?php echo site_url('jobpayment/delete/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_SUBCONTRACTOR);?>" class="btn btn-danger btn-xs" onclick="return deletePaymentByID();"><span class="glyphicon glyphicon-remove"></span> Del</a>
            <?php } ?></td>
        </tr>
        <?php } } 
  } else { ?>
        <tr class="empty_row_payment">
          <td colspan="5" class="text-center"> No Labor/Sub Payments Found</td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
    <?php } ?>
    <?php if($laborPaymentViewPermission==true || $laborPaymentAddPermission==true ){ ?>
    <!--<div class="col-md-100 margin-top-7">
      <div class="row">
        <?php //if($laborPaymentViewPermission==true) { ?>
        <div class="paymnent_totals">
          <label class="nonemarging">Total Labor Payments:</label>
          <span class="view-job-payment-list-span">$
          <?php  //if ($SubContractorPaymentTotal < 0) {  $SubContractorPaymentTotal = 0; } 	 echo number_format($SubContractorPaymentTotal,2);?>
          </span></div>
        <?php //} ?>
        <?php //if($laborPaymentViewPermission==true) { ?>
        <?php //} ?>
      </div>
    </div>--> 
  </div>
  <?php } ?>

<?php // End Insurance Adjustor Payment ?>
