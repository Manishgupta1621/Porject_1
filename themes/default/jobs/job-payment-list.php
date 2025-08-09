<?php
$showDeleteJob = true;	
	if(isset($listpaymentJobByRole) && $listpaymentJobByRole!="") {		
				foreach($listpaymentJobByRole as $rolekey=>$roleValue){
 if(isset($listpaymentJobByRole[$rolekey]) && is_array($listpaymentJobByRole[$rolekey]) && count($listpaymentJobByRole[$rolekey])>0) {

				foreach($listpaymentJobByRole[$rolekey] as $record) {
					$showDeleteJob = false;	
}}

}}

 ?>


<div class="modal-dialog">
<div class="modal-content">
			<div class="modal-header">
				<button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
				<h4 id="myModalLabel" class="modal-title">Payment List (Job Number <a  href="<?php echo site_url('view-job/'.$JobBaseID);?>"> <?php echo $JobPreset."-".$JobNumber;?> </a>)</h4>
				<p id="response_msg_job_payment" class="success_jc_msg"></p>
				<p>				
				<?php if($showDeleteJob == true) { ?> <a href="<?php echo site_url('jobs/delete/'.$JobBaseID);?>" onclick="return deleteJob();"  title="Delete Job" class="fa fa-close table_ico red_ico deleteAction"></a> <?php }?>
				
				</p>
			
			</div>
    
	
	
<div class="table-responsive">
<table class="table table-striped" >
    <tbody id="viewPaymentList">
        
        
		
		<?php 
	
		if(isset($listpaymentJobByRole) && $listpaymentJobByRole!="") {		
				foreach($listpaymentJobByRole as $rolekey=>$roleValue){
				if($rolekey==PAYMENT_ENTITY_TYPE_CLIENT){
					$headingName = 'Client Payments';	
				}elseif($rolekey==PAYMENT_ENTITY_TYPE_SALESPERSON){
					$headingName = 'Sales Rep Payments';	
				}elseif($rolekey==PAYMENT_ENTITY_TYPE_SUBCONTRACTOR){
					$headingName = 'Labor/Sub Payments';	
				}elseif($rolekey==PAYMENT_ENTITY_TYPE_MISCELLAENOUS){
					$headingName = 'Miscellaneous Payments';	
				}elseif($rolekey==PAYMENT_ENTITY_TYPE_VENDOR){
					$headingName = 'Material Payments';	
				}elseif($rolekey==PAYMENT_ENTITY_TYPE_MANAGER){
					$headingName = 'Manager Payments';	
				}else {
					$headingName = 'Payments';	
				} ?>
				<tr >
				<td  ><strong><?php echo $headingName;?></strong></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td align="right" > <?php if(isset($listpaymentJobByRole[$rolekey]) && is_array($listpaymentJobByRole[$rolekey]) && count($listpaymentJobByRole[$rolekey])>0) { ?>
			<a href="javascript:void(0)"  onclick="return deletePaymentbyRole('<?php echo $rolekey;?>','<?php echo $JobBaseEntityID;;?>','<?php echo $headingName;?>','<?php echo $JobBaseID;?>');" title="Delete All" class="fa fa-close table_ico red_ico deleteAction"><?php /*Delete All*/?></a>
			<?php } ?></td>
				</tr>
				 <tr>
		<th >Direction</th>
		<th  >Client Name </th>
		<th  >From/To</th>
		<th  >Amount</th>
		<th  >Date</th>
		<th  >Action</th>
    </tr>
			<?php
			
			 if(isset($listpaymentJobByRole[$rolekey]) && is_array($listpaymentJobByRole[$rolekey]) && count($listpaymentJobByRole[$rolekey])>0) {
				foreach($listpaymentJobByRole[$rolekey] as $record) {
				//pr($record);
				
				
				
				
				$parentrec = '';
				$totalAmt = '';
				$paymenttype = '';
				if($record['ExpenseParentID']>0){
				$parentrec = ' <img alt="" title="Split Cheque" src="'.base_url().'themes/default/assets/images/checkbook-icon.jpg" width="25px">';
				$paymenttype = 'split_check';
				
				/* $totalamountArr = (array)$ci->UniversalModel->getRecords(TABLE_PAYMENT,array( 'ExpenseParentID'=> $record['ExpenseParentID']));
				
				foreach($totalamountArr as $totalamount){
				if($totalamount["EntityType"]=='ExpTotal'){
				continue;
				}
				$totalAmt += $totalamount["Amount"];
				} */
				
				}
				if($record['PayParentID']>0){
				$parentrec .= ' <i title="Deposited" class="fa fa-money green_text_ico table_ico" aria-hidden="true"></i>';
				$paymenttype = 'deposit';
				
				/* $totalamount = (array)$ci->UniversalModel->getRecord(TABLE_PAYMENT,array('ID' => $record['PayParentID']));
				$totalAmt = $totalamount["Amount"]; */
				
				}
				
		
			?>
			
			<tr  >	
		<tr>	
          <td scope="row" onclick="selectRow('<?php echo $record['PaymentID'] ?>')"><?php echo $record['Direction'];?></td>
		  <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')">
 <a href="<?php echo site_url('edit-client/'.$record['JobClientID']);?>">
		  <?php echo $record['JobClientName'];?></a></td>
          <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')"> <?php echo $record['FromToName']; if(strpos($record['Amount'], '-') !== false)
{
	echo '(Refund)';
}?> </td>
		    <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')">  $<?php echo number_format(str_replace('-','',$record['Amount']),2);?></td>
		   <td class="text-success" onclick="selectRow('<?php echo $record['PaymentID'] ?>')"><?php  echo mdate($this->config->item('dateFormatString'),strtotime($record['Date'])); ?></td>
		   <td style="vertical-align: middle;text-align:right;" class="text-muted">
		  <?php 
		  echo $parentrec;
			if(check_privileges('delete-payment')==true){ ?>
		  <a href="javascript:void(0)"  onclick="return deletePayment('<?php echo $record['PaymentID'];?>','<?php echo $record['JobBaseEntityID'];?>','<?php echo $JobBaseID;?>', '<?php echo $paymenttype;?>','<?php echo $record['Amount'];?>');"><i class="glyphicon glyphicon-trash glyphiconTrashCstm"  title="Delete"></i></a>
		   <?php }  ?>
		  </td>	  
	        </tr>
				 <?php }} else { ?>
					<tr>
	          <td    class="text-success" colspan="8" align="center" style="text-align:center">No Record(s) found </td>
	        </tr> 
					 
				<?php  } } }else { ?>
				<tr>
	          <td    class="text-success" colspan="8" align="center" style="text-align:center">No Record(s) found in database </td>
	        </tr>
			<tr>
	          <td     colspan="8" align="right" style="text-align:center"><a href="<?php echo site_url('jobs/delete/'.$JobBaseID);?>" onclick="return deleteJob();" title="Delete Job" class="fa fa-close table_ico red_ico deleteAction" ><?php /*Delete Job*/?></a></td>
	        </tr>
			<?php } ?>
			
			
			
			
			
    </tbody>
</table>
</div>
<p>Deleting the job does not delete the Client.</p>
<div id="orderModal" class="modal hide fade" role="dialog" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
         

    </div>
    <div id="orderDetails" class="modal-body"></div>
    <div id="orderItems" class="modal-body"></div>
    <div class="modal-footer">
        <button class="btn" data-dismiss="modal" aria-hidden="true">Close</button>
    </div>
</div>

	<div class="modal-footer">
		</div>
	</div>
	
<script>
function deletePayment(payment_id,job_base_entity_id,JobBaseID,type,amt){

		$('#delContentDiv').empty();
		$('#delContentModal').modal('hide');
				
		var message = "Are you sure you want to delete this payment?";
			
		if(type!=''){
		
			$.ajax({
				type:'get',
				url:'<?php echo base_url()?>jobs/split_dep_payment_finance/'+payment_id+'/'+type,dataType:'json',
				success:function(response){		
				
					$('#alert_msg').html(response.message);
					$('#delContentDiv').html(response.content);
					//$('#delContentModal').modal('show');
					$('#delContentModal').modal({
					  backdrop: 'static',
					  keyboard: false
					})
					.one('click', '#delete', function(e) {
					 deleteWithConfirm(payment_id,job_base_entity_id,JobBaseID);
					 
					});
					
				}
			});
		
		}else{
		
			if(confirm(message)){
				deleteWithConfirm(payment_id,job_base_entity_id,JobBaseID);
			}
		
		}
		
	
}


function deleteWithConfirm(payment_id,job_base_entity_id,JobBaseID){

$.ajax({
	type: "POST",
	url:  "<?php echo site_url('jobs/delete_payment');?>",
	data: {payment_id : payment_id,job_base_entity_id:job_base_entity_id,JobBaseID:JobBaseID},	

	success: function(resp){
		
		$('#viewPaymentList').html(resp);
		$("#response_msg_job_payment").html("Payment record(s) deleted sucessfully");
		
		
	}
});

}




function deletePaymentbyRole(entity_type,job_base_entity_id , msgTitle,JobBaseID){
	
			$.ajax({
				type: "POST",
				url:  "<?php echo site_url('jobs/checksplitDeposit');?>",
				data: {entity_type : entity_type,job_base_entity_id:job_base_entity_id,JobBaseID:JobBaseID},	
			
				success: function(resp){
					if(resp=='confirm'){
					
						if (confirm("Are you sure you want to delete "+ msgTitle)) {
						$.ajax({
								type: "POST",
								url:  "<?php echo site_url('jobs/deleteJobPaymentByRole1');?>",
								data: {entity_type : entity_type,job_base_entity_id:job_base_entity_id,JobBaseID:JobBaseID},	
								success: function(resp){
									$('#viewPaymentList').html(resp);
									$("#response_msg_job_payment").html("Payment record(s) deleted sucessfully");
								}
							});
						}
					
					}else{
						alert(resp);
					}
					
				
				}
			});
				
				
return false;

	
		return false;
}
</script>	