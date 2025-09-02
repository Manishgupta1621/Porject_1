<div class="slider_content_row">
	<label class="control-label">Insurance Adjuster:<span class="text-danger">*</span></label>
	<div class="slider_txtfield">
	<select class="form-control" name="recipient" id="recipient"><?php 
		if(!empty($insurance_adjuster)){					
			foreach($insurance_adjuster as $key => $insurance_adjuster){					
				$selected = '';					
				if($JobInsuranceAdjusterPersonId == $insurance_adjuster['PersonID'] ){						$selected = 'selected="selected"';					}
				
				if($this->input->get('entityid')!=''){
				
				if($this->input->get('entityid')==$insurance_adjuster['EntityID']){
				echo '<option value="'.$insurance_adjuster['EntityID'].'" '.$selected.'>'.$insurance_adjuster['InsuranceAdjusterName'].'</option>';
				}
				
				}else{
				echo '<option value="'.$insurance_adjuster['PersonID'].'" '.$selected.'>'.$insurance_adjuster['InsuranceAdjusterName'].'</option>';
				}
				
				
				
			}
		}?>
	</select>
	</div>
</div>
