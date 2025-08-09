<div class="modal-dialog modal-lg">
<div class="modal-content">
			<div class="modal-header">
				<button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
				<h4 id="myModalLabel" class="modal-title">Jobs</h4>
			</div>
 <div class="modal-body">
 
  <table class=" cstm_tbl2 jobpopup_modal"> 
  <thead>
    <tr class="modified_head_tbl">
		<th >Select Job</th>		
		<th >Job</th>		
		<th>Client Name  </th>
		<th >Sale Person</th>
		<th >Contract Amount  </th>
		<th >Paid </th>
    </tr>
    </thead>
    <tbody>
		<?php if(isset($JobRecords) && count($JobRecords)>0 && is_array($JobRecords)){
				foreach($JobRecords as $record){ 
				//pr($record); die();
				?>
			<tr>	          
	         
			  <td >   <a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" target="_blank"> Select Job</a></td> 
			  <td >   <a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" target="_blank">
			  <?php echo $record['JobPreset'].'-'.$record['JobNumber'];?></a></td> 
			  
			  <td >   <a href="<?php echo site_url('view-client/'.$record['ClientID']);?>" target="_blank">
			  <?php echo $record['ClientName'];?></a></td> 
	         <td >  
			  <?php echo $record['SalePersonName'];?></td> 
	          <td ><a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" target="_blank">
			  $<?php echo number_format($record['ContractAmount'],2);?></a></td> 
			    <td >  
			<?php if($record['ClientPayment']!="" && $record['ClientPayment']!=NULL && $record['ClientPayment']!="NULL") { ?>
				<a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" target="_blank">
			  $<?php echo number_format($record['ClientPayment'],2);?></a>
			<?php } ?>
			  </td> 
	        </tr>
			<?php } }else { ?>
				<tr class="no_data_found">
	          <td class="text-success" colspan="8" align="center" style="text-align:center">No Records found in database </td>
	        </tr>
			<?php } ?>
    </tbody>
</table></div>
<div id="orderModal" class="modal hide fade" role="dialog" aria-labelledby="orderModalLabel" aria-hidden="true">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
         <h3>Order</h3>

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