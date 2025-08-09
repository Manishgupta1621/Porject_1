<?php
$salesPaymentAddPermission  = check_privileges('add-sales-rep-payment');
$salesPaymentViewPermission  = check_privileges('view-sales-rep-payment');
 ?>


  <?php if($salesPaymentViewPermission==true){ 
	$SalesRepPaymentTotal = 0;
	if(isset($SalesRepPayment) && $SalesRepPayment!="") {
		foreach($SalesRepPayment as $record) {
		  //$SalesRepPaymentTotal+=$record['Amount'];
			if($record["TransactionTypeId"]==10){
				$SalesRepPaymentTotal-=$record['Amount'];
			}else{
				$SalesRepPaymentTotal+=$record['Amount'];
			}
		}
	}
  ?>
  <div class="block_for_view">
    <h2 class="modified_head"><span>Sales Rep Expenses</span>
      <?php //if(isset($SalesRepPayment) && $SalesRepPayment!="") { ?>
      <!--<a href="<?php //echo base_url('jobs/salesrep_export_payment/'.$JobRecord[0]['EntityID'].''); ?>" class="btn greenbtn export_client" style='float: left;margin: 0 0 0 5px;padding: 4px 12px;'>Export</a>-->
      <?php //} ?>
      <div class="circle_icons">
        <?php if($salesPaymentAddPermission==true ){ ?>
          <a href="javascript:void(0);" title="Add Sales Rep Expense" onclick="addClientPayment('<?php echo site_url('jobpayment/add/'.$JobRecord[0]['JobBaseID'].'?param='.COMPANY_ROLE_SALEPERSON);?>','Add Rep Expense','salespayment')" class="circle_ico fa fa-plus addAction"></a> 
        <?php } ?>
      </div>
      <p class="payment_total_value">$<i class="view-job-payment-list-span"><?php if ($SalesRepPaymentTotal < 0) {  $SalesRepPaymentTotal = 0; }	 echo number_format($SalesRepPaymentTotal,2);?>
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
    
    <div id="salesrepPaymentBody">
	<?php        
	  //pr($SalesRepPayment);die;
	  $SalesRepPaymentTotal = 0;
	if(isset($SalesRepPayment) && $SalesRepPayment!="") {
    foreach($SalesRepPayment as $record) {
      $SalesRepPaymentTotal+=$record['Amount'];
    ?>
        <div class=" view_job_role_row row_bg_viewjob text-center">
        <div class="col-xs-33 col-md-17 mob_td_view text-left"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></div>
        <div class="col-xs-33 col-md-17 mob_td_view text-left"><?php echo $record['CheckNum'];
	  if($record['CheckNum']){ ?>
            <input type="hidden" id="checknum_salespayment_<?php echo $record['ID']?>" value="1"/>
            <?php }else{ ?>
            <input type="hidden" id="checknum_salespayment_<?php echo $record['ID']?>" value="0"/>
            <?php } ?></div>
         <div class="col-xs-33 col-md-21 mob_td_view text-left"><?php echo $record['Name'];if(strpos($record['Amount'], '-') !== false){	echo '(Refund)';}  ?></div>
         <div class="col-xs-33 col-md-8 mob_td_view text-left" style="text-align:right;">$<?php echo number_format(str_replace('-','',$record['Amount']),2);?></div>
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
			
         <div class="col-xs-33 col-md-17 mob_td_view text-left"><?php 
    if(check_privileges('edit-sales-rep-payment')==true){ ?>
            <a class='editAction' title="Edit Expense" href="javascript:void(0);" onclick="editClientPayment('<?php echo site_url('jobpayment/edit/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_SALEPERSON);?>','Edit Rep Expense','salespayment','<?php echo $record['ID']?>',this);"><span class="fa fa-edit table_ico yellow_ico"></span></a>
            <input type="hidden" id="paidto_salespayment_<?php echo $record['ID']?>" value="<?php echo $record['Name']?>"/>
            <input type="hidden" id="account_salespayment_<?php echo $record['ID']?>" value="<?php echo $record['account_name']?>"/>
            <input type="hidden" id="account_type_salespayment_<?php echo $record['ID']?>" value="<?php echo $record['AccountID']?>"/>
            <?php }  
			if(check_privileges('delete-sales-rep-payment')==true){ ?>
            <a href="javascript:void(0);" title="Delete Expense" class="deleteAction" onclick="deleteSlidePayment(this,'<?php echo site_url('jobpayment/delete/'.$record['ID'].'?from=viewjob&param='.COMPANY_ROLE_SALEPERSON);?>');"><span class="fa fa-close table_ico red_ico"></span></a>
            <?php } ?></div>
        </div>
        <?php }
  } else { ?>
        <div class="empty_row_payment">
          <div colspan="5"> No Sales Rep Payments Found</div>
        </div>
        <?php } ?>
      </div>
     
    
   </div> 
   </div> 
<?php 
	}?>