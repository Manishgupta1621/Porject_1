<div id="vendorpage" class="viewjob viewjobarea">

        <div class="container" style="margin-top:0;">
				<div class="table-responsive">
				<div class="clear"></div>
				<h3 class="subtitle">Select an Account</h3>
				</div>
				<div class="balanceSheetOuter">
				<ul class="nav nav-tabs navTabs">
				<li><a href="<?php echo site_url('payments/accounts');?>" >Balance Sheet</a></li>
				<li><a href="<?php echo site_url('payments/accounts?tab=charge_account');?>">Charge Accounts</a></li>
				<li class="active"><a href="<?php echo site_url('reports/profitLoss');?>">Profit & Loss</a></li>
				<li><a href="<?php echo site_url('payments/accounts?tab=ledger');?>">General Ledger</a></li>
				<li><a href="<?php echo site_url('payments/accounts?tab=journal');?>">General Journal</a></li>

				</ul>
				</div>
            <div class="pager_white">

                <?php if($_GET['debug']==1){ ?>

				<form method="post" id="profitloss_report_filter_form" action="<?php echo base_url()?>reports/profitLoss?debug=1">

				<?php }else{ ?>

					<form method="post" id="profitloss_report_filter_form" action="<?php echo base_url()?>reports/profitLoss">

				<?php } ?>

				<div class="centered_hd">

                    <h1>Profit & Loss</h1>

                   <h1 class="company_name"><?php echo $company->Name;?></h1>

					<h3 class="company_name">Prepared On:<?php echo date('m/d/Y');?></h3>

                    <h1>(Income Statement)</h1>

                </div>

                <div class="filters_outer">

                    <div class="row">

                        <div class="col-sm-35">

                            <div class="form-control-inline">

                                <!--Comments out Calendar Icon
                                    <div class="slider_content_row_2 datepicker_field">

                                    <div class="slider_txtfield">
										<!--										 
											@Developer: Ahan
											@Method: from profitLoss.php
											@Params: sitedatedbslash
											@Creation Date: 10/17/2018
											@Description: change date format of report_from variable before echo.									
										-->
                                        <!--<input type="text" class="datepicker_field_input" value="<?php //echo date($this->config->item('sitedatedbslash'), strtotime(trim(str_replace('-', '/', $report_from), '/')));?>" name="report_from"/>							
										

                                    </div>

                                </div>

                            </div>

                            <div class="form-control-inline">

                                <div class="slider_content_row_2 datepicker_field">

                                    <div class="slider_txtfield">										
										<!--										 
											@Developer: Ahan
											@Method: from profitLoss.php
											@Params: sitedatedbslash
											@Creation Date: 10/17/2018
											@Description: change date format of report_to variable before echo.									
										-->
										<!--Comment Out Profit Loss Date Range pt1 11/4/2018 Robert Jobcapper
										<input type="text" class="datepicker_field_input" value="<?php echo date($this->config->item('sitedatedbslash'), strtotime(trim(str_replace('-', '/', $report_to), '/')));?>" name="report_to"/>
										
                                        <input type="hidden" value="<?php echo $report_from;?>" id="postedDate" name="client"/>									
										

                                    </div>

                                </div>

                            </div>

                            <div class="form-control-inline">

                                <input type="submit" id="submitReport" class="btn redbtn btn-action" value="Search">

                            </div>

                        </div>

                        <div class="col-md-31">

                            <div class="statement_txt">

								<span>Report for:</span>
								<!--										 
									@Developer: Ahan
									@Method: from profitLoss.php
									@Params: 
									@Creation Date: 10/17/2018
									@Description: change date format of report_to and report_from variable before echo.									
								-->
							<!--Date Range Comment 11/4/2018 Robert JobCapper
							<span id="datepickerStartDate"><?php //echo date("F", strtotime(trim(str_replace('-', '/', $report_from), '/')));?> <?php //echo date("Y", strtotime(trim(str_replace('-', '/', $report_from), '/')));?></span> - <span id="datepickerEndDate"><?php //echo date("F", strtotime(trim(str_replace('-', '/', $report_to), '/')));?> <?php //echo date("Y", strtotime(trim(str_replace('-', '/', $report_to), '/')));?></span>
                                End Date Range Comment 11/4/2018 Robert JobCapper-->
							</div>

                        </div>

                    </div>
                    
                </div>

                <div class="clear"></div>

                <?php  echo $fullReportHtml;?>                

                <div class="clear"></div>

				</form>

            </div>

        </div>

    </div>
	<script>
	$( document ).ready(function(){
		$('div#export button.double_btn').click(function(e){
			e.preventDefault();
			<?php if($_GET['debug']==1){ ?>
				$('#profitloss_report_filter_form').prop('action', '<?php echo base_url()?>reports/profitLoss/export?debug=1');
				$('#profitloss_report_filter_form').submit();
				$('#profitloss_report_filter_form').prop('action', '<?php echo base_url()?>reports/profitLoss?debug=1');
			<?php }else{ ?>
				/* 
					@Developer: Ahan
					@Method: reports/profitLoss()
					@Params: 
					@Creation Date: 11/15/2018
					@Description: correct profit and loss filter
				*/
				$('#site_search_form').prop('action', '<?php echo base_url()?>reports/profitLoss/export');
				$('#site_search_form').submit();
				$('#site_search_form').prop('action', '<?php echo base_url()?>reports/profitLoss');
			<?php } ?>
		});
	});
	</script>

	<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/reports/report_common.js"></script>

	<script>

   $(document).ready(function() {

        $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {

            $(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");

        });

        $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {

            $(this).closest('.slider_content_row,.slider_content_row_2').removeClass("focused");

        });

    });

</script>