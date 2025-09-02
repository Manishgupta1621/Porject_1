<!---- Add Document ------>
<form name="" action="<?php echo site_url('documents/upload_document/');?>" method="post" enctype="multipart/form-data">
<div class="modal fade" id="myModal_browse_salesman" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header"><button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
            <h4 id="myModalLabel" class="modal-title">Add Document</h4>
         </div>
         <div class="modal-body">
      
               <div class="row">
                  <div class="form-group" >
                     <label>Job </label> 
					 <select class="form-control" name="job_id" id="job_id" >
						<?php if(isset($jobsList) && is_array($jobsList) && count($jobsList)>0){
							foreach($jobsList as $record){ ?>
							<option value="<?php echo $record['JobID'];?>"><?php echo $record['JobPreset']."-".	$record['JobNumber'];?></option>
							<?php }
						} ?>
					</select>                     
                     <div class="help-block with-errors"></div>
                  </div>
               </div>
			   <div class="row">
                  <div class="form-group" >
                     <label>Upload Document </label> 
					 <input type="file" name="Jobdocument" id="Jobdocument">			
                     <div class="help-block with-errors"></div>
                  </div>
               </div>
               
         </div>
         <div class="modal-footer">
            <input class="btn btn-success mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
            <input class="btn btn-success mrg_btn_top" type="submit" value="Save" id="QuickDocumentSave">
		</div>
      </div>
   </div>
</div>
</form>
<!--ends Add Document Form-->	