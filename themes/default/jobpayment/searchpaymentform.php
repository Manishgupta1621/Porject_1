<div class='container text-center'><div class="col-md-100 col-md-offset-0 col-sm-98 col-sm-offset-2">
<div class="panel panel-default brdr_none_pnnel">
<div id="SearchFormArea" class="panel-body"><h3 class="thin text-center">Filter By: 
	<a href="javascript:void(0)"  class="SearchCancel"><span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span></a>
</h3>
	<form name="JobsSearchForm" id="JobsSearchForm" action="" method="get">
	<div class="row">
		<div class="col-md-50">
		<div class="top-margin clearfix">
			<label class="col-md-17"style="font-size: 13px;">Name:</label>
			<div class=" col-md-79"><input type="text" class="form-control job_name" name="name" id="name"  value="<?php echo $this->input->get('name');?>"></div>
		</div>
		<div class="top-margin clearfix">
			<label class="col-md-17"style="font-size: 13px;">Date:</label>
			<div class="col-md-45">
				<label style="font-size: 13px;" class="col-md-47">Between:</label>
				<div class="col-md-50">
				<input type="text" id="start_date" name="start_date" class="form-control" value="<?php echo $this->input->get('start_date');?>" >
				</div>
			 </div>
			 <div class="col-md-38">
				<label class="col-md-28" style="font-size: 13px;">And:</label>
				<div class="col-md-65">
				<input type="text" name="end_date" id="end_date" class="form-control" value="<?php echo $this->input->get('end_date');?>">				</div>			 </div>	
		</div>	
		</div>
		<div class="col-md-50">
	  <div class="top-margin clearfix">
			<label class="col-md-13"style="font-size: 13px;">Job #:</label>
			<div class=" col-md-36"> <input type="text"  id="job_no" name="job_no" class="form-control" value="<?php echo $this->input->get('job_no');?>"></div>
			<label class="col-md-15"style="font-size: 13px;">Check #:</label>
			<div class=" col-md-30"> <input type="text"  id="check_no" name="check_no" class="form-control"  value="<?php echo $this->input->get('check_no');?>"></div>
		</div>
		<div class="top-margin clearfix">
			<label class="col-md-30"style="font-size: 13px;">Payment Amount:</label>
			<div class="col-md-35">
				<label class="col-md-51"style="font-size: 13px;">Between:</label>
				<div class="col-md-47">
				<input type="text" placeholder="$" class="form-control" name="amount_start" value="<?php echo $this->input->get('amount_start');?>">
				</div>
			 </div>
			 <div class="col-md-35">
				<label class="col-md-38 " style="text-align:right;font-size: 13px;">And:</label>
				<div class="col-md-47">
				<input type="text" placeholder="$" class="form-control" name="amount_end" value="<?php echo $this->input->get('amount_end');?>">
				</div>
			 </div>
		</div>
				</div>
		<div class="col-md-100 top-margin">
			<label class="col-md-7" style="font-size: 13px;">Direction:</label>
			<div class=" col-md-14">
			<select name="direction" class="form-control">
				<option value=""></option>
				<?php
				$DirectionType = $this->config->item('DirectionType');
				foreach($DirectionType as $key=>$value) { 
					$selectedDirection = '';
					if(isset($_GET['direction']) && $_GET['direction']!="" && $_GET['direction']==$key) {
						$selectedDirection = 'selected="selected"';					}
					echo '<option value="'.$key.'" '.$selectedDirection.'>'.$value.'</option>';
				}
				?></select>
			</div>			<label class="col-md-5" style="font-size: 13px; text-align: right;">Type:</label>
			<div class="col-md-22">
				<select class="form-control" name="type">
				<option value=""></option>
					<?php									foreach($CompanyRole as $companyRole) { 										 $selectedPeopleType = '';										 if(isset($_GET['type']) && $_GET['type']!="" && $_GET['type']==$companyRole['ID']) {											 $selectedPeopleType = 'selected="selected"';										 }										 echo '<option value="'.$companyRole['ID'].'" '.$selectedPeopleType.'>'.$companyRole['Name'].'</option>';									 }																	  								  $selectedVendor = '';                                                                  $selectedMiscellaneous = '';                                                                   if(isset($_GET['type']) && $_GET['type']!="" && $_GET['type']==5) {                                                                       $selectedVendor = 'selected="selected"';                                                                   }                                                                   if(isset($_GET['type']) && $_GET['type']!="" && $_GET['type']==6) {                                  $selectedMiscellaneous = 'selected="selected"';                                                                   }										
?>	
  <option value="5" <?php echo $selectedVendor;?>>Vendor</option>							  <option value="6" <?php echo $selectedMiscellaneous;?>>Miscellaneous </option>
				</select>
			</div>
			<label class="col-md-9" style="font-size: 13px; text-align: right;">Recipient:</label>
			<div class="col-md-27">
				<input id="notes" class="form-control reciepent" type="text" name="recipent_name" value="<?php echo $this->input->get('recipent_name');?>">
			</div>
		</div>
		</div><div class="row">
			<div class="col-lg-100 text-center">
				<input type="submit" name="submit" value="Search" class="btn btn-action redbtn smallbtn">					<input type="button" name="SearchFormHide" id="SearchFormHide" value="Cancel" class="btn btn-action blackbtn smallbtn">
			</div>
		</div>	</form>
							
						</div>
					</div>
			</div>			</div>	