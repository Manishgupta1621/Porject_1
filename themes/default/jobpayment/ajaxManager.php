
<div class="form-group col-md-50" >
	<div class="col-md-100">
		<label class="control-label">Manager:<span class="text-danger">*</span></label>	
			<select class="form-control" name="recipient" id="recipient">
			<?php 
			if(!empty($manager)){
				foreach($manager as $key => $managers){					$selected = '';					if($JobManagerID == $managers['PersonID'] ){						$selected = 'selected="selected"';					}						
					echo '<option value="'.$managers['PersonID'].'" '.$selected.'>'.$managers['ManagerName'].'</option>';
				}
			}?>
			</select>
		
	</div>
</div>