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
        <?php if($laborPaymentAddPermission==true){ ?>
        <a href="javascript:void(0);" title="Add Labor Expense" onclick="addClientPayment('<?php echo site_url('jobpayment/add/'.$JobRecord[0]['JobBaseID'].'?param='.COMPANY_ROLE_SUBCONTRACTOR);?>','Add Labor Expense','laborpayment')" class="circle_ico fa fa-plus addAction"></a>
        <?php } ?>
      </div>
      <p class="payment_total_value"> $<i class="view-job-payment-list-span"><?php if ($SubContractorPaymentTotal < 0) {  $SubContractorPaymentTotal = 0; }	 echo number_format($SubContractorPaymentTotal,2);?>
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
    
    <div id="laborPaymentBody">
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
        <div class=" view_job_role_row row_bg_viewjob text-center">
        <div class="col-xs-33 col-md-17 mob_td_view text-left"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></div>
        <div class="col-xs-33 col-md-17 mob_td_view text-left"><?php echo $record['CheckNum'];
	  if($record['CheckNum']){ ?>
            <input type="hidden" id="checknum_laborpayment_<?php echo $record['ID']?>" value="1"/>
            <?php }else{ ?>
            <input type="hidden" id="checknum_laborpayment_<?php echo $record['ID']?>" value="0"/>
            <?php } ?></div>
        <div class="col-xs-33 col-md-21 mob_td_view text-left"><?php echo $record['Name'];if(strpos($record['Amount'], '-') !== false){	echo '(Refund)';}  ?> <?php echo $installer; ?></div>
        <div class="col-xs-33 col-md-9 mob_td_view text-left" style="text-align:right;">$<?php echo number_format(str_replace('-','',$record['Amount']),2);?></div>
		<div class="col-xs-33 col-md-18 mob_td_view text-left"><?php
			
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
        <div class="col-xs-33 col-md-18 mob_td_view text-left"><?php if(check_privileges('edit-labor-payment')==true){ ?>
            <a class='editAction' title="Edit payment" href="javascript:void(0);" onclick="editClientPayment('<?php echo site_url('jobpayment/edit//'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_SUBCONTRACTOR);?>','Edit Labor Payment','laborpayment','<?php echo $record['ID']?>',this);"><span class="fa fa-edit table_ico yellow_ico"></span></a>
            <input type="hidden" id="paidto_laborpayment_<?php echo $record['ID']?>" value="<?php echo $record['Name']?>"/>
            <input type="hidden" id="account_laborpayment_<?php echo $record['ID']?>" value="<?php echo $record['account_name']?>"/>
            <input type="hidden" id="account_type_laborpayment_<?php echo $record['ID']?>" value="<?php echo $record['AccountID']?>"/>
            <?php }  if(check_privileges('delete-labor-payment')==true){ ?>
            <a href="javascript:void(0);" title="Delete payment" class="deleteAction" onclick="deleteSlidePayment(this,'<?php echo site_url('jobpayment/delete/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_SUBCONTRACTOR);?>');"><span class="fa fa-close table_ico red_ico"></span></a>
            <?php } ?></div>
        </div>
        <?php }
       if(isset($InsuranceAdjustorPayment) && $InsuranceAdjustorPayment!="") { 
  foreach($InsuranceAdjustorPayment as $record) {   
  $SubContractorPaymentTotal+=$record['Amount'];  
  ?>
        <div class=" view_job_role_row row_bg_viewjob text-center">
          <div><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></div>
          <div><?php echo $record['CheckNum'];?></div>
          <div><?php echo $record['Name'];?>(Adjustor)</div>
          <div>$<?php echo number_format($record['Amount'],2);?></div>
          <div><?php if(check_privileges('edit-labor-payment')==true){ ?>
            <a class='btn btn-info btn-xs' href="<?php echo site_url('jobpayment/edit/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_SUBCONTRACTOR);?>"><span class="glyphicon glyphicon-edit"></span> Edit</a>
            <?php } 
    if(check_privileges('delete-labor-payment')==true){ ?>
            <a href="<?php echo site_url('jobpayment/delete/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_SUBCONTRACTOR);?>" class="btn btn-danger btn-xs" onclick="return deletePaymentByID();"><span class="glyphicon glyphicon-remove"></span> Del</a>
            <?php } ?></div>
        </div>
        <?php } } 
  } else { ?>
        <div class="empty_row_payment">
          <div colspan="5" class="text-center"> No Labor/Sub Payments Found</div>
        </div>
        <?php } ?>
      </div>
   
   
 </div>
 </div>
  <?php } ?>