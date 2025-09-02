
<div class="form-group col-md-50" >
  <label class="control-label">Salesperson:<span class="text-danger">*</span></label>
  <select class="form-control" name="recipient" id="recipient">
    <?php 
			if(!empty($salesperson)){
				foreach($salesperson as $key => $saleperson){					$selected = '';					if($JobSalesPersonId == $saleperson['PersonID'] ){						$selected = 'selected="selected"';					}					
					echo '<option value="'.$saleperson['PersonID'].'" '.$selected.'>'.$saleperson['SalePersonName'].'</option>';
				}
			}?>
  </select>
</div>
