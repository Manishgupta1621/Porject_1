
<div class="form-group col-md-50">
  <label class="control-label">Subcontractor:<span class="text-danger">*</span></label>
  <select class="form-control" name="recipient" id="recipient">
    <?php 
			if(!empty($subcontractor)){
				foreach($subcontractor as $key => $subcontractors){
					echo '<option value="'.$subcontractors['PersonID'].'" >'.$subcontractors['SubcontractorName'].'</option>';
				}
			}?>
  </select>
</div>
