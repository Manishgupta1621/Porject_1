<div class="form-group">
	<label>Salesperson :</label>
		<select class="form-control" name="recipient" id="recipient">
			<?php 
			if(!empty($salesperson)){
				foreach($salesperson as $key => $saleperson){
					echo '<option value="'.$saleperson['EntityID'].'" >'.$saleperson['SalePersonName'].'</option>';
				}
			}?>
			</select>
		</div>
