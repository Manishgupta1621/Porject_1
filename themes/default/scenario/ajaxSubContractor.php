<div class="form-group">
	<label>Subcontractor :</label>
			<select class="form-control" name="recipient" id="recipient">
			<?php 
			if(!empty($subcontractor)){
				foreach($subcontractor as $key => $subcontractors){
					echo '<option value="'.$subcontractors['EntityID'].'" >'.$subcontractors['SubcontractorName'].'</option>';
				}
			}?>
			</select>
		</div>
	