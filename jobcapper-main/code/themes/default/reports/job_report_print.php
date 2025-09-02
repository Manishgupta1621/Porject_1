<?php
$report_from=DateTime::createFromFormat($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/', $report_from), '/')));
$report_to=DateTime::createFromFormat($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/', $report_to), '/')));
?>
<div class="print-view">
    <div style="text-align:center;"> 
		<img src="<?php echo base_url()?>/themes/default/assets/images/jobcap-report.jpg" />
        <h3>Jobs Report - <span class="companyname"><?php echo $company->Name;?>
		</span> - <?php echo date($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/'), '/')));?></h3> 
	</div>
    <div class="pv_head">
		<?php echo $report_from->format('F')." ".$report_from->format('Y')?> through <?php echo $report_to->format('F')." ".$report_to->format('Y')?>
	</div>
    <div class="pv-content">
       <div class="pv-table-outer">
            <table class="table print-table" cellpadding="0" cellspacing="0">
                <tbody><?php
					if(!empty($jobPrintData)){
						$i=0;
						foreach($jobPrintData as $jobPrint){
							
							//if($i>150){ break; } ?>
							<tr>
								<td width="180"><h6>Jobs#: <span><?php echo $jobPrint->JobPreset."-".$jobPrint->JobNumber?></span></h6></td>
								<td>
									<table cellpadding="0" cellspacing="0">
										<tr>
											<td style="width: 33%"><label>Client Name: </label><?php echo $jobPrint->ClientName?></td>
											<td style="width: 33%"><label>Sales Rep	: </label><?php echo $jobPrint->SalePersonName; ?></td>
											<td><label>Contract $: </label><?php echo numberFormat($jobPrint->ContractAmount);?></td>
										</tr>
										<tr>
											<td><label>Client Payments: </label><?php echo numberFormat($jobPrint->ClientPayment);?></td>
											<td><label>Expenses: </label><?php echo numberFormat($reportData->Expenses)?></td>
											<td><label>Job Status: </label><?php echo $print->jobStatusName?></td>
										</tr>
									</table>
								</td>
							</tr><?php
							$i++;
					}   }?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>