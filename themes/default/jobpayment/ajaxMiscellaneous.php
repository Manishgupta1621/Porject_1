
<div class="form-group col-md-50" >
  <label class="control-label">Miscellaneous:<span class="text-danger">*</span></label>
  <select class="form-control" name="recipient" id="recipient">
    <?php 			if(!empty($miscellaneous)){				foreach($miscellaneous as $key => $miscellaneous){					echo '<option value="'.$miscellaneous['MiscellaneousID'].'" >'.$miscellaneous['Name'].'</option>';				}			}?>
  </select>
</div>
