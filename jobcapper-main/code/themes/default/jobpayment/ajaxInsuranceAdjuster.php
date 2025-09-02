
<div class="form-group col-md-50"><label class="control-label">Insurance Adjuster:<span class="text-danger">*</span></label><select class="form-control" name="recipient" id="recipient">
			<?php 
			if(!empty($insurance_adjuster)){								
				foreach($insurance_adjuster as $key => $insurance_adjuster){					$selected = '';					if($JobInsuranceAdjusterPersonId == $insurance_adjuster['PersonID'] ){						$selected = 'selected="selected"';					}
					echo '<option value="'.$insurance_adjuster['PersonID'].'" '.$selected.'>'.$insurance_adjuster['InsuranceAdjusterName'].'</option>';
				}
			}?>
			</select></div>