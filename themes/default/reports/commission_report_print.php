<?php
	$report_from=DateTime::createFromFormat($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/', $report_from), '/')));
	$report_to=DateTime::createFromFormat($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/', $report_to), '/')));
	if($_GET['debug']==1) 
		//pr($commissionPrintData);die; 
?>
<div class="print-view">
    <div style="text-align:center;"> 
		<img src="<?php echo base_url()?>/themes/default/assets/images/jobcap-report.jpg" />
		<h3>Commissions Report - <span class="companyname"><?php echo $company->Name;?></span></h3> 
	</div>
	<div class="pv_head">
		<?php echo $report_from->format('F')." ".$report_from->format('Y')?> through <?php echo $report_to->format('F')." ".$report_to->format('Y')?>
	</div>
        <!--<div class="pv-content"> <?php //echo $fullReportHtml;?> </div>-->
	<div class="pv-content">
        <div class="pv-table-outer"><?php 
		if(!empty($commissionPrintData)) { 
		 foreach($commissionPrintData as $key=>$val){ ?>
			<h5><?php echo $val[0]->SalePersonName ?></h5>
			<table class="table print-table" cellpadding="0" cellspacing="0">
                <tbody><?php 
					foreach($val as $print){ 
					$commissionOwed=$print->totalJobCommissionEarned-$print->jobCommissionPaid;
					if($commissionOwed<0){ $commissionOwed=0; }
					?>
						<tr>
							<td width="180"><h6>Jobs#: <span><?php echo $print->JobPreset."-".$print->JobNumber?></span></h6></td>
							<td>
								<table cellpadding="0" cellspacing="0">
									<tr>
										<td style="width: 33%"><label>Client Name: </label><?php echo $print->ClientName?></td>
										<td style="width: 33%"><label>Draw Available: </label><?php echo numberFormat($print->jobAvailableDrawAmount)?></td>
										<td><label>Total Job Commission Earned: </label><?php echo numberFormat($print->totalJobCommissionEarned)?></td>
									</tr>
									<tr>
										<td><label>Job Commission Paid: </label><?php echo numberFormat($print->jobCommissionPaid)?></td>
										<td><label>Commission Owed: </label><?php echo numberFormat($commissionOwed)?></td>
										<td><label>Job Status: </label><?php echo $print->jobStatusName?></td>
									</tr>
								</table>
							</td>
						</tr><?php 
					} ?>
                </tbody>
            </table><?php 
		} }else{ ?>
		<h4><center><b>No record found</b></center></h4>
		<?php } ?>
        </div>
    </div>
</div>
