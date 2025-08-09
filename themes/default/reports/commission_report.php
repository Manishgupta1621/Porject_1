<div id="vendorpage" class="viewjob viewjobarea">

        <div class="container" style="margin-top:0;">

            <div class="pager_white">

                <form method="post" action="<?php echo base_url()?>reports/commission">

				  <div class="centered_hd">

                    <h1>Commissions</h1>

                    <h1 class="company_name"><?php echo $company->Name;?></h1>

					<h3 class="company_name"><?php echo date($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/', $report_from), '/')));?></h3>

                </div>

                <div class="filters_outer">

                    <div class="row">

                        

						  <div class="col-md-65">

                            

							<div class="form-control-inline">

                                <div class="slider_content_row_2">

                                    <div class="slider_txtfield">

                                        <select name="jobStatus">

                                            <option value="">Job Status</option><?php

                                            if(!empty($jobStatus)){

												foreach($jobStatus as $status){ 

													$selected="";

													if($this->input->post('jobStatus')==$status->ID){ $selected="selected=selected"; }						?>

													<option <?php echo $selected?> value="<?php echo $status->ID?>"><?php echo $status->Name?></option>

												<?php }

                                        }?></select>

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

								<div class="slider_content_row_2">

                                    <div class="slider_txtfield">

										<select id="commissionReportFilter" name="filterBy">

											<option value="">Filter By</option>

											<option <?php echo (($this->input->post('filterBy')=='sales' || $this->input->post('filterBy')=='')?'selected=selected':'')?> value="sales">Salesman</option>

											<option <?php echo (($this->input->post('filterBy')=='jobs')?'selected=selected':'')?> value="jobs">Jobs</option>

										</select>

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

                        <div class="col-md-35">

                            <div class="checkbox_group">

                               <div class="checkbox">
								
                                  <label><input class="commissionReportRightCheckbox" type="checkbox" name="cappedJobs" value="1" <?php echo (($this->input->get('cappedJobs')==1)?"checked=checked":"")?>>Include Capped Jobs</label>

                                </div>                 

                                <div class="checkbox">

                                  <label><input class="commissionReportRightCheckbox" type="checkbox" name="inactiveJobs" value="1" <?php echo (($this->input->get('inactiveJobs')==1)?"checked=checked":"")?>>Include Inactive Jobs</label>

                                </div>

								<div id="includeCheckedError" class="red"></div>

                            </div>

                        </div>

						

                    </div>

                </div>

                <div class="clear"></div>

               

                <div class="content_section accountlist">

					<?php

						//pr($this->input->post('report_from'));

					?>

                    <h3 class="modified_head red"><span>Commissions:</span>
						<div class="datepicker_field">
						
							<input type="text" class="datepicker_field_input" value="<?php echo date($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/', $report_from), '/')))?>" name="report_from"/>
							
						</div>
						<span>Through</span>
						<div class="datepicker_field">
							<input type="text" class="datepicker_field_input" value="<?php echo date($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/', $report_to), '/')))?>" name="report_to"/>
						</div>
					</h3>

					<input type="hidden" value="<?php echo $this->input->post('report_from');?>" id="postedDate" name="client"/>
					<input type="hidden" value="" name="print"/>

                    <div class="table-responsive reports-table">

                         <?php  echo $fullReportHtml;?>

                    </div>

                </div>         

                <div class="clear"></div>

				</form>

            </div>

        </div>

    </div>

	<div class="right_panel"> <span class="right_panel_close_trigger"></span>

		<div id="loading-jobcapper-slide" style="display: block;"><span class="right_panel_close_trigger"></span>
  <h1 class="panel_title"></h1></div>

		<h1 class="panel_title"></h1>

	</div>

	<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/reports/report_common.js"></script>

<script type="text/javascript">

var LOGGEDUSERID='<?php echo $this->session->userdata('user_id')?>';

var IsSubscriptionOver = '<?php echo $IsSubscriptionOver?>';

var UndepositedID = '<?php echo $UndepositedID;?>';

var PAYMENT_TYPE_CHECK = '<?php echo PAYMENT_TYPE_CHECK;?>';

var PAYMENT_TYPE_CREDIT_CARD = '<?php echo PAYMENT_TYPE_CREDIT_CARD;?>';

var PAYMENT_CATEGORY_ACCOUNT_PAYABLE_ID = '<?php echo PAYMENT_CATEGORY_ACCOUNT_PAYABLE_ID;?>';

var JobBaseID = '<?php echo $JobBaseID?>';

</script>