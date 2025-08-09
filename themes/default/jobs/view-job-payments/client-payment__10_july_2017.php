<?php $clientPaymentAddPermission  = check_privileges('add-client-payment');
      $clientPaymentViewPermission  = check_privileges('view-client-payment');    
 ?>
<?php if($clientPaymentViewPermission==true){ 
$ClientPaymentTotal=0.00;

if(isset($ClientPayment) && $ClientPayment!="") {
  foreach($ClientPayment as $record) { 
	if($record["TransactionTypeId"]==10){
		$ClientPaymentTotal-=$record['Amount'];
	}else{
		$ClientPaymentTotal+=$record['Amount'];
	}
	
	
  }
}
?>

<div class="block_for_view">
  <h2 class="modified_head"><span>Client Payments</span>
    <div class="circle_icons">
      <?php if($clientPaymentAddPermission==true){ ?>
      <a href="javascript:void(0);" title="Add Client Expense" onclick="addClientPayment('<?php echo site_url('jobpayment/add/'.$JobRecord[0]['JobBaseID'].'?param='.ROLE_CLIENT);?>','Add Client Expense','jobViewClientPayment')" class="circle_ico fa fa-plus addAction"></a>
      <?php } ?>
    </div>
    <p class="payment_total_value">$<i class="view-job-payment-list-span"><?php //echo number_format($ClientPaymentTotal,2);?></i></p>
    <?php  //if(isset($ClientPayment) && $ClientPayment!="") { ?>
    <!--<a href="<?php echo base_url('jobs/client_export_payment/'.$JobRecord[0]['EntityID'].''); ?>" class="btn greenbtn export_client" style='float: left;margin: 0 0 0 5px;padding: 4px 12px;'>Export</a>-->
    <?php //} ?>
    <!--<input type='file' name='import_payment_csv' value='' id='import_client_csv' style='display:none;' accept=".csv">
<a href="javascript:void(0);" class="btn greenbtn export_client" style='float: left;margin: 0 0 0 5px;padding: 4px 12px;' id='import_client' onclick="$('#import_client_csv').click();">Import</a>--> 
  </h2>
  <?php /*<div class="tbleScroll table-fixed">*/ ?>
  <?php /*<table class="table zredstyle nomar table-bordered">*/?>
  <table class="hidden-md hidden-lg hidden-sm" cellpadding="0" cellspacing="0" width="100%" id="jobViewClientPayment_0">
    <thead>
      <tr class="header <?php /*col-md-100*/?>" style="padding:0;">
        <th class="col-md-20">Date</th>
        <th class="col-md-20">Check</th>
        <th class="col-md-20">Notes</th>
        <th class="col-md-10">Type</th>
        <th class="col-md-20" style="text-align:right;">Amount</th>
        <th class="col-md-10" style="min-width: 100px;">Action</th>
      </tr>
    </thead>
    <tbody id="clientPaymentBody">
      <?php    


   $ClientPaymentTotal =0;
   //pr($ClientPayment);die;
  if(isset($ClientPayment) && $ClientPayment!="") {
  foreach($ClientPayment as $record) { 
  $ClientPaymentTotal+=$record['Amount'];
  ?>
      <tr >
        <td ><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></td>
        <td ><?php echo $record['CheckNum'];?>
          <input type="hidden" id="checknum_jobViewClientPayment_<?php echo $record['ID']?>" value="<?php echo $record['PaymentTypeID']?>"/></td>
		  
		  
        <td class="col-md-25" style="text-align:right;">$<?php echo number_format(str_replace('-','',$record['Amount']),2);    if(strpos($record['Amount'], '-') !== false){	echo '(Refund)';}  ?></td><td><?php
			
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
        <td class="text-success notesHtmlClone"><a class="nocolor" onclick="getPaymentNote('<?php echo $record['ID'];?>')" href="javascript:void(0);" data-toggle="tooltip" title="<?php if($record['Note']!=""){ echo '';}else { echo '1';};?>">
          <?php   
				  if(!empty($record['Note'])){
					  echo '<span class="counter_note"><label>'.count($Notes).'</label><img src="'.SITE_THEME.'default/assets/images/note_icon_job.png" width="23" height="23" /></span>';
				  }?>
          </a></td>
		
        <td ><?php if(check_privileges('edit-client-payment')==true){ ?>
          <a class='editAction'  title="Edit Expense" href="javascript:void(0);" onclick="editClientPayment('<?php echo site_url('jobpayment/edit/'.$record['ID'].'?from=viewjob&param='.ROLE_CLIENT);?>','Edit Client Expense','jobViewClientPayment','<?php echo $record['ID']?>',this);"><span class="fa fa-edit table_ico yellow_ico"></span></a>
          <input type="hidden" id="paidto_jobViewClientPayment_<?php echo $record['ID']?>" value="<?php echo $record['Name']?>"/>
          <input type="hidden" id="account_type_jobViewClientPayment_<?php echo $record['ID']?>" value="<?php echo $record['AccountID']?>"/>
          <?php } if(check_privileges('delete-client-payment')==true){ ?>
          <a href="javascript:void(0);" title="Delete payment" class="deleteAction" onclick="deleteSlidePayment(this,'<?php echo site_url('jobpayment/delete/'.$record['ID'].'?from=viewjob&param='.ROLE_CLIENT);?>');"><span class="fa fa-close table_ico red_ico"></span></a>
          <?php } ?></td>
      </tr>
      <?php } } else {  ?>
      <tr class="empty_row_payment">
        <td colspan="5" class="text-center"> No Client Payments Found</td>
      </tr>
      <?php }    if ($ClientPaymentTotal < 0) {  $ClientPaymentTotal = 0; }   ?>
    </tbody>
  </table>
  <?php /*</div>*/?>
  <?php } ?>
  
  <div class="common_table hidden-xs" id="mobDisplayViewJob">
	<div class="row view_job_role_row row_bg_viewjob text-center">
		<div class="col-xs-33 mob_th_view">Date</div>
		<div class="col-xs-33 mob_th_view">Check</div>
		<div class="col-xs-33 mob_th_view">Amount</div>
	</div>
	    <?php    


   $ClientPaymentTotal =0;
   //pr($ClientPayment);die;
  if(isset($ClientPayment) && $ClientPayment!="") {
  foreach($ClientPayment as $record) { 
  $ClientPaymentTotal+=$record['Amount'];
  ?>
	<div class="row view_job_role_row text-center">
		<div class="col-xs-33 mob_td_view"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></div>
		<div class="col-xs-33 mob_td_view"><?php echo $record['CheckNum'];?>
          <input type="hidden" id="checknum_jobViewClientPayment_<?php echo $record['ID']?>" value="<?php echo $record['PaymentTypeID']?>"/></div>
		<div class="col-xs-33 mob_td_action"><?php if(check_privileges('edit-client-payment')==true){ ?>
          <a class='editAction'  title="Edit Expense" href="javascript:void(0);" onclick="editClientPayment('<?php echo site_url('jobpayment/edit/'.$record['ID'].'?from=viewjob&param='.ROLE_CLIENT);?>','Edit Client Expense','jobViewClientPayment','<?php echo $record['ID']?>',this);"><span class="fa fa-edit table_ico yellow_ico"></span></a>
          <input type="hidden" id="paidto_jobViewClientPayment_<?php echo $record['ID']?>" value="<?php echo $record['Name']?>"/>
          <input type="hidden" id="account_type_jobViewClientPayment_<?php echo $record['ID']?>" value="<?php echo $record['AccountID']?>"/>
          <?php } if(check_privileges('delete-client-payment')==true){ ?>
          <a href="javascript:void(0);" title="Delete payment" class="deleteAction" onclick="deleteSlidePayment(this,'<?php echo site_url('jobpayment/delete/'.$record['ID'].'?from=viewjob&param='.ROLE_CLIENT);?>');"><span class="fa fa-close table_ico red_ico"></span></a>
          <?php } ?></div>
	</div>
  <?php }} ?>
	<div class="row view_job_role_row text-center">
		<div class="col-xs-33"></div>
		<div class="col-xs-67 mob_td_bold text-right">$<?php echo number_format(str_replace('-','',$record['Amount']),2);    if(strpos($record['Amount'], '-') !== false){	echo '(Refund)';}  ?></div>
		
	</div>
	
  </div>
  
</div>
<script>
$(document).on('change','#import_client_csv',function(){
	 
	   var file_data = $(this).prop("files")[0]; 
	   var form_data = new FormData(); 
	   form_data.append("import_payment_csv", file_data); 
	   $.ajax({
				url: "<?php echo base_url('jobs/import_payments/'.$JobRecord[0]['JobBaseID'].'');  ?>",							
				cache: false,
				contentType: false,
				processData: false,
				data: form_data,                     
				type: 'post',
				success:function(resp)
				{
				   $('#clientImportlist').html(resp).modal();	
				   $('.modal-dialog').css('width', '1220px');
				}
		});  
	
});

</script>
<div class="modal fade" id="clientImportlist"  tabindex="-1" role="dialog" aria-labelledby="clientImportlabel" aria-hidden="true" ></div>
