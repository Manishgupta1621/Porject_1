<div class="top-margin clearfix" >
	<div class="col-md-100">
		<label class="col-md-20 col-md-offset-10">Vendor:<span class="text-danger">*</span></label>
		<div class=" col-md-30" >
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
</div>