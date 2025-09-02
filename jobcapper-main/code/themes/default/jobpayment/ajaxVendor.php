
<div class="form-group col-md-50" >
  <div class="col-md-100">
    <label class="control-label">Vendor:<span class="text-danger">*</span></label>
    <select class="form-control" name="recipient" id="recipient">
      <?php 
			if(!empty($vendor)){
				foreach($vendor as $key => $vendors){
					echo '<option value="'.$vendors['VendorID'].'" >'.$vendors['Name'].'</option>';
				}
			}?>
    </select>
  </div>
</div>
