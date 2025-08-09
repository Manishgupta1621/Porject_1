<div id="vendorpage" class="viewjob viewjobarea">
	<div class="container" style="margin-top:0;">
		<div class="pager_white">
			<form method="post" id="job_report_filter_form" action="<?php echo base_url()?>reports/jobs">
                <div class="centered_hd">
					<h1>Jobs</h1>
					<h1 class="company_name"><?php echo $company->Name;?></h1>
					<h3 class="company_name"><?php echo date($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/'), '/')));?></h3>
				</div>
				<div class="filters_outer">
					<div class="row">
						<div class="col-sm-65">
							<div class="form-control-inline">
								<div class="slider_content_row_2">
									<div class="slider_txtfield">
										<select name="sales_person">
											<option value="">Search by Sales Rep</option><?php
											if(!empty($salesPersonList)){
												foreach($salesPersonList as $salesPerson){ 
													$selected="";
													if($this->input->post('sales_person')==$salesPerson->PersonID){ $selected="selected=selected"; }									?>
													<option <?php echo $selected?> value="<?php echo $salesPerson->PersonID	?>">
														<?php echo $salesPerson->FirstName." ".$salesPerson->LastName?>
													</option><?php }

											} ?></select>
									</div>
								</div>
							</div>
							<div class="form-control-inline">
								<div class="slider_content_row_2">
									<div class="slider_txtfield">
										<input type="text" class="form-control job_client search_control" value="<?php echo $this->input->post('client_job');?>" placeholder="Search by Client name, Job etc." autocomplete="off"/>
										<input type="hidden" value="<?php echo $this->input->post('client');?>" class="client" id="client" name="client"/>

										<input type="hidden" value="<?php echo $this->input->post('client_job');?>" class="client_job" id="client_job" name="client_job"/>

                                    </div>
								</div>
							</div>
							<div class="form-control-inline">
								<input type="submit" id="submitReport" class="btn redbtn btn-action" value="Search"/>
								<?php if($_GET['debug']==1){ ?>
								<input type="button" class="btn redbtn btn-action printReport" value="Print"/>
								<?php } ?>
							</div>
						</div>
						<div class="col-sm-35">
							<div class="checkbox_group">
								<div class="checkbox">
									<label><input class="jobReportCheckbox" type="checkbox" name="cappedJobs" value="1" <?php echo (($this->input->post('cappedJobs')==1)?"checked=checked":"")?>>Only Capped Jobs</label>
								</div>                 
								<div class="checkbox">
									<label><input type="checkbox" class="jobReportCheckbox" name="activeJobs" value="1" <?php echo (($this->input->post('activeJobs')==1)?"checked=checked":"")?>>Only Active Jobs</label>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="clear"></div>
				<div class="content_section accountlist">
					<h3 class="modified_head red"><span>Commissions:</span><div class="datepicker_field">
					<input type="text" class="datepicker_field_input" value="<?php echo $this->input->post('report_from')?>" name="report_from"/></div><span>Through</span><div class="datepicker_field"><input type="text" class="datepicker_field_input" value="<?php echo $this->input->post('report_to')?>" name="report_to"/></div></h3>
					<input type="hidden" value="<?php echo $this->input->post('report_from');?>" id="postedDate" name="client"/>
                    <div class="table-responsive reports-table">
                         <?php  echo $fullReportHtml;?>
                    </div>
				</div>
				<div class="clear"></div>
			</form>
        </div>
	</div>
</div>
<script>
$( document ).ready(function(){
	$('div#export button.double_btn').click(function(e){
		e.preventDefault();
		$('#job_report_filter_form').prop('action', '<?php echo base_url()?>reports/jobs/export');
		$('#job_report_filter_form').submit();
		$('#job_report_filter_form').prop('action', '<?php echo base_url()?>reports/jobs');
	});
});
</script>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/reports/report_common.js"></script>