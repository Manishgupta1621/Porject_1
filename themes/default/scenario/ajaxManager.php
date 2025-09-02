<div class="form-group">
	<label>Manager :</label>
			<select class="form-control" name="recipient" id="recipient">
			<?php 
			if(!empty($manager)){
				foreach($manager as $key => $managers){
					echo '<option value="'.$managers['EntityID'].'" >'.$managers['ManagerName'].'</option>';
				}
			}?>
			</select>
		</div>
	