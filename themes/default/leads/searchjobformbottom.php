<div class="col-md-100 col-md-offset-0 col-sm-98 col-sm-offset-2">
<div class="panel panel-default brdr_none_pnnel">
<div id="SearchFormAreaBottom" class="panel-body">

<h3 class="thin text-center">Filter By: <a href="javascript:void(0)" class="SearchCancelBottom"><span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span></a> </h3>
<form name="JobsSearchFormBottom" id="JobsSearchFormBottom" action="" method="get">
<input type="hidden" name="formtype" id="formtype" value="bottom">
<div class="row">
<div class="col-md-50">
<div class="top-margin clearfix"><label class="col-md-26">Client First Name:</label><div class=" col-md-71"><input type="text"  class="form-control client_first_name" name="client_first_name" id="client_first_name" value="<?php echo $this->input->get('client_first_name');?>" ><?php /*<input type="hidden" name="client" id="client" class="client" value="<?php echo $this->input->get('client');?>">*/?></div></div><div class="top-margin clearfix"><label class="col-md-26">Job #:</label><div class=" col-md-71"> <input type="text" class="form-control job_no"  name="job_no" id="job_no" value="<?php echo $this->input->get('job_no');?>"></div></div>
<div class="top-margin clearfix">
<label class="col-md-26" style="">Date:</label>
<div class="col-md-37">
<label style="font-size: 13px; text-align: right; margin-left:0px; padding-left:0px;" class="col-md-43">Start Date:</label>
<div class="col-md-57">
<input type="text" class="form-control" name="start_date" id="start_date"  value="<?php echo $this->input->get('start_date');?>">
</div> </div>
<div class="col-md-35">
<label class="col-md-38" style="font-size: 13px;">End Date:</label>
<div class="col-md-62">
<input type="text" class="form-control" name="end_date" id="end_date" value="<?php echo $this->input->get('end_date');?>">
</div>
</div>	
</div>
<div class="top-margin clearfix">
<label class="col-md-26">Sales Person :</label>
<div class=" col-md-71">
<select class="form-control" name="sales_person">	
<option value=""></option>
<?php foreach($Salesperson as $record) {
$selectedperson = '';
if($this->input->get('sales_person') && $this->input->get('sales_person')==$record['PersonID']) {
$selectedperson = 'selected="selected"';
}
?><option value="<?php echo $record['PersonID'];?>" <?php echo $selectedperson;?>><?php echo $record['SalePersonName'];?></option>
<?php } ?></select></div>
</div>		<div class="top-margin clearfix">
<div class="clearfix">
<label class="col-md-26">Notes:</label>
<div class=" col-md-71"><input type="text" class="form-control" name="notes" id="notes" value="<?php echo $this->input->get('notes');?>"></div>
</div>
</div>
<div class="top-margin clearfix">
<label class="col-md-26">Adjustor :</label>
<div class=" col-md-71">
<select class="form-control" name="adjustor">
<option value=""></option>
<?php foreach($InsuranceAdjustor as $record) {
$selectedperson = '';
if($this->input->get('adjustor') && $this->input->get('adjustor')==$record['insuranceadjusterID']) {
$selectedperson = 'selected="selected"';
}
?><option value="<?php echo $record['insuranceadjusterID'];?>" <?php echo $selectedperson;?>><?php echo $record['Name'];?></option>
<?php } ?></select></div>
</div>		<div class="top-margin clearfix">
<div class="clearfix">
<label class="col-md-26">Claim:</label>
<div class=" col-md-71"><input type="text" class="form-control" name="claim" id="claim" value="<?php echo $this->input->get('claim');?>"></div>
</div>
</div>
</div>
<div class="col-md-50">
<div class="top-margin clearfix"><label class="col-md-30">Client Last Name:</label><div class=" col-md-70"><input type="text"  class="form-control client_last_name" name="client_last_name" id="client_last_name" value="<?php echo $this->input->get('client_last_name');?>" ></div></div>
<div class="top-margin clearfix">
<label class="col-md-31" style="">Contract Amount:</label>
<div class="col-md-37" style="padding-left: 0px;">
<label style="font-size: 13px; text-align: right; padding-left:0px;" class="col-md-40">Min:</label>
<div class="col-md-60">
<input type="text" placeholder="$" class="form-control" name="amount_start" value="<?php echo $this->input->get('amount_start');?>">
</div>
</div>
<div class="col-md-32">
<label class="col-md-35" style="font-size: 13px; text-align: right;">Max:</label>
<div class="col-md-65" style="padding-right: 0px;">
<input type="text" placeholder="$" class="form-control" name="amount_end" value="<?php echo $this->input->get('amount_end');?>">
</div>
</div>	
</div>
<div class="top-margin clearfix">
<label class="col-md-30">Manager:</label>
<div class=" col-md-70"><select class="form-control" name="manager">
<option value=""></option>	

<?php foreach($manager as $record) {
$selectedmanager = '';
if($this->input->get('manager') && $this->input->get('manager')==$record['ManagerID']) {
$selectedmanager = 'selected="selected"';
}
?>
<option value="<?php echo $record['ManagerID'];?>" <?php echo $selectedmanager;?>><?php echo $record['ManagerName'];?></option>
<?php } ?></select></div>
</div>      <div class="top-margin clearfix">

<label class="col-md-30">Name:</label>
<div class=" col-md-70"><input type="text" class="form-control job_name"  name="name" id="job_name"  value="<?php echo $this->input->get('name');?>"></div>
</div>
<div class="top-margin clearfix">
<label class="col-md-30">Ins Company #:</label>
<div class=" col-md-70"> <input type="text" class="form-control"  name="ins_company" id="ins_company" value="<?php echo $this->input->get('ins_company');?>"></div>
</div><div class="top-margin clearfix"><label class="col-md-30">Job Status:</label><div class=" col-md-70"><select class="form-control" name="job_status_advance" id="job_status_advance" onchange="this.form.submit()"><option value="Filter Job Status"></option><?php      foreach($JobStatus as $status) { $selectedJobStatus = '';  if($this->input->get('job_status_advance') == $status['JobStatusID'] ) {$selectedJobStatus = 'selected="selected"';  }   ?>  <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?></option><?php } ?></select></div></div><div class="top-margin clearfix"><label class="col-md-30">Quick Search:</label><div class=" col-md-70"><input type="checkbox" name="quick_search_job" id="quick_search_job" <?php if($this->input->get('quick_search_job') && $this->input->get('quick_search_job')=='on') { echo 'checked="checked"';} ?> ></div></div>
</div>
</div>
<div class="row">
<div class="col-lg-100 text-center">	
</div>
</div>
<div class="row">
<div class="col-lg-100 text-center margin-top-15"><input type="hidden" name="pagelimit" value="<?php echo $pagelimit; ?>">
<input type="submit" name="submit" value="Search" class="btn btn-action redbtn smallbtn">
<input type="button" name="SearchFormHideBottom" id="SearchFormHideBottom" value="Cancel" class="btn btn-action blackbtn smallbtn">
</div>
</div>
</form>

</div>
</div>
</div>