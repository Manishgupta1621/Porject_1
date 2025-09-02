<!-- 
	@Developer: Ahan
	@Method: from browse_jobs_by_invoice_estimant.php
	@Params: 
	@Creation Date: 2/1/2018
	@Description: Create this view to list jobs according to invoice/estimant
-->

<div class="modal-dialog modal-lg">
<div class="modal-content">
   <div class="modal-header">
      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
      <h4 id="myModalLabel" class="modal-title">Jobs</h4>
   </div>
   <div class="modal-body">
      <div class="slider_content_row_2">
         <label class="col-md-100">Job Status:</label>
         <div class="col-md-30 col-sm-30 col-xs-30">
            <div class="slider_txtfield">
               <select class="form-control" name="job_status_modal" id="job_status_modal">
                  <option value="0" selected="selected">Job Status</option>
                  <?php    
                     foreach($JobStatus as $status) { 
                     	$selectedJobStatus = '';  
                     	if(isset($selectJobStatus) && $selectJobStatus == $status['JobStatusID'] ) {
                     		$selectedJobStatus = 'selected="selected"';  
                     	}  
                     ?>
                  <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>
                  <?php } ?>
               </select>
            </div>
         </div>
      </div>
      <div class="slider_content_row_2">
         <div class="clearfix col-md-60 col-sm-60 col-xs-60">
            <div class="slider_content_row_2">
               <div class="slider_txtfield">
                  <?php
                     $selectClientName = '' ;
                     if(isset($selectClientId) && $selectClientId!=''){
                     	$selectClientName = $JobRecords[0]['ClientName'];
                     }
                     ?>
                  <input type="text" class="form-control job_client_popup job_number ui-autocomplete-input" name="client_job" id="client_job" value="<?php echo $selectClientName ; ?>" placeholder="Search By Client, Job Number" autocomplete="off">
                  <input type="hidden" name="client_id" id="client_id" class="client_id" value="<?php echo $selectClientId; ?>">
               </div>
            </div>
         </div>
         <div class="col-md-35 col-sm-35 col-xs-35">
            <input type="button" class="btn redbtn btn-action" id="Search_popup" value="Search">
         </div>
      </div>
         <!-- 
         @Developer: Ahan
         @Creation Date: 27/05/2019
         @Description: add table-responsive class for table responsive
         -->
      <div class="table-responsive">
      <table class=" cstm_tbl2 jobpopup_modal">
         <thead>
            <tr class="modified_head_tbl">
               <th ></th>
               <th >Job</th>
               <th>Client Name  </th>
               <th >Sale Person</th>
               <th >Contract Amount  </th>
               <th >Paid </th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td >
                  <a href="<?php echo site_url('create-invoice/');?>">Select</a>
                  
               </td>
               <td>No Job</td>
               <td></td>
               <td></td>
               <td></td>
               <td></td>
            </tr>
            <?php if(isset($JobRecords) && count($JobRecords)>0 && is_array($JobRecords)){
               foreach($JobRecords as $record){ 
               //pr($record); die();
               ?>
            <tr>
               <td>  
				<?php if($form_type == $this->config->item("invoice")){ ?>
				<a href="<?php echo site_url('create-invoice/'.$record['JobBaseID']);?>" target="_blank">
                  Create Invoice
				</a>
				<?php } else{ ?>
					<a href="<?php echo site_url('create-invoice/'.$record['JobBaseID'].'?type=estimant');?>" target="_blank">
					  Create Estimant
					</a>
				<?php } ?>
               </td>
               <td>   <a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" target="_blank">
                  <?php echo $record['JobNumber'];?></a>
               </td>
               <td >   <a href="<?php echo site_url('view-client/'.$record['ClientID']);?>" target="_blank">
                  <?php echo $record['ClientName'];?></a>
               </td>
               <td >  
                  <?php echo $record['SalePersonName'];?>
               </td>
               <td ><a href="<?php echo site_url('view-job/'.$record['JobBaseID']);?>" target="_blank">
                  $<?php echo number_format($record['ContractAmount'],2);?></a>
               </td>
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
      </table>
    </div>

   </div>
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