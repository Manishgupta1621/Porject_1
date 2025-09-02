<div class="col-md-34 text-right margin-bottom-11 "> 
<form name="search" id="search" method="get" action="">
<div class="clearfix col-md-60">
<input type="text"  class="form-control job_client" name="client_job" id="client_job" value="<?php echo $this->input->get('client_job');?>" placeholder ="Search By Client, Job Number" >
<input type="hidden" name="client" id="client" class="client" value="<?php echo $this->input->get('client');?>">
</div>
<?php /*<div class=" col-md-30">
<input type="text" class="form-control job_number" name="job_number" id="job_number"  value="<?php echo $this->input->get('job_number');?>" placeholder ="Search Job#">							
</div>*/?>
<div class=" col-md-30">
<input type="submit" class="btn redbtn btn-action" value="Search" >						
</div>
</form>	
</div>
<div class="col-md-56">
</div>
<div class="col-md-10 text-right margin-bottom-11 ">
<?php echo paginationDropdown();?>
</div>