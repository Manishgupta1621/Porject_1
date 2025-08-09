<?php

/*
@Developer:-Jasmaninder Singh
@Method:-commissionReportHeader
@Params:-
@Creation Date:-20-July-2016
@Description:-This method will generate commission report header html
*/
function commissionReportHeader(){
	return $reportHeaderhtml='<thead><tr><th>Job #</th><th width="10%">Client Name</th><th>Rep Commission Earned</th><th>Job Commission Paid</th><th>Commission Owed</th><th>Draw Available</th><th>Job Status</th><th>Action</th></tr></thead>';
}

/*
@Developer:-Jasmaninder Singh
@Method:-JobReportHeader
@Params:-
@Creation Date:-22-July-2016
@Description:-This method will generate job report header html
*/
function JobReportHeader(){
	return $reportHeaderhtml='<thead><tr><th>Job #</th><th width="10%">Client Name</th><th width="10%">Sales Rep</th><th>Contract $</th><th>Client Payments</th><th>Expenses</th><th>Job Status</th></tr></thead>';
}

/*
@Developer:-Jasmaninder Singh
@Method:-PrintReportHeaderOne
@Params:-
@Creation Date:-25-July-2016
@Description:-This method will generate print report header html
*/
function PrintReportHeaderOne(){
	return $reportHeaderhtml='<thead><tr><th width="10%">Sales Rep</th><th>Jobs #</th><th width="10%">Client Name</th><th>Draw Available</thead>';
}

/*
@Developer:-Jasmaninder Singh
@Method:-PrintReportHeaderTwo
@Params:-
@Creation Date:-25-July-2016
@Description:-This method will generate print report header html
*/
function PrintReportHeaderTwo(){
	return $reportHeaderhtml='<thead><tr><th>Total Job Commission Earned</th><th>Job Commission Paid</th><th>Commission Owed</th><th>Job Status</thead>';
}

/*
@Developer:-Jasmaninder Singh
@Method:-printReportBody
@Params:-
@Creation Date:-25-July-2016
@Description:-This method will generate print report body html
*/

function printReportBodyTwo($reportArray){
	$printreportBodyhtml='';
	if(!empty($reportArray)){ 
		foreach($reportArray as $reportData){
			$totalContract+=$reportData->ContractAmount;
			$totalClientPayments+=$reportData->ClientPayment;
			$totalExpenses+=$reportData->Expenses;
			if(($commissionOwed <= 1 && $commissionOwed >= -1) || ($jobCommissionPaid <= 1 && $jobCommissionPaid >= -1) || ($totalCommissionEarned <= 1 && $totalCommissionEarned >= -1) || ($totalCommissionPaid <= 1 && $totalCommissionPaid >= -1)) {
			    $printreportBodyhtml.='<tr><td>'.numberFormat(abs($reportData->totalJobCommissionEarned)).'</td><td>'.numberFormat(abs($reportData->jobCommissionPaid)).'</td><td>'.numberFormat(abs($commissionOwed)).'</td>td>'.numberFormat(abs($reportData->jobAvailableDrawAmount)).'</td><td class="text_orange">'.$reportData->jobStatusName.'</td></tr>';
			} else {
			    $printreportBodyhtml.='<tr><td>'.numberFormat($reportData->totalJobCommissionEarned).'</td><td>'.numberFormat($reportData->jobCommissionPaid).'</td><td>'.numberFormat($commissionOwed).'</td>td>'.numberFormat($reportData->jobAvailableDrawAmount).'</td><td class="text_orange">'.$reportData->jobStatusName.'</td></tr>';
			}
		}
		return $printreportBodyhtml;
	}
}

/*
@Developer:-Jasmaninder Singh
@Method:-printReportBody
@Params:-
@Creation Date:-25-July-2016
@Description:-This method will generate print report body html
*/

function printReportBodyOne($reportArray){
	$printreportBodyhtml='';
	if(!empty($reportArray)){ 
		foreach($reportArray as $reportData){
			$totalContract+=$reportData->ContractAmount;
			$totalClientPayments+=$reportData->ClientPayment;
			$totalExpenses+=$reportData->Expenses;
			$printreportBodyhtml.='<tr><td><a href="'.base_url().'view-people/'.$reportData->PersonID.'">'.$reportData->SalePersonName.'</a></td><td><a href="'.base_url().'view-job/'.$reportData->JobBaseID.'">'.$reportData->JobPreset.'-'.$reportData->ID.'</a></td><td><a href="'.base_url().'view-people/'.$reportData->PersonID.'">'.$reportData->ClientName.'</a></td><td>'.numberFormat($reportData->jobAvailableDrawAmount).'</td></tr>';
		}
		return $printreportBodyhtml;
	}
}

/*
@Developer:-Jasmaninder Singh
@Method:-jobReportBody
@Params:-$reportArray(contain array of data),$jobStatus
@Creation Date:-22-July-2016
@Description:-This method will generate job report body html according to array
*/
function jobReportBody($reportArray,$jobStatus){
	/*intialization*/
	$totalContract=0;
	$totalClientPayments=0;
	$totalExpenses=0;
	$jobreportBodyhtml='';
	/*intialization*/

	if(!empty($reportArray)){ 
		foreach($reportArray as $reportData){
			$jobStatusHtml=getJobStatusHtml($reportData,$jobStatus);
			//getJobStatusHtml($reportData,$jobStatus);//generate job status html
			$totalContract+=$reportData->ContractAmount;
			$totalClientPayments+=$reportData->ClientPayment;
			$totalExpenses+=$reportData->Expenses;
			$jobreportBodyhtml.='<tr><td><a href="'.base_url().'view-job/'.$reportData->JobBaseID.'">'.$reportData->JobPreset.'-'.$reportData->ID.'</a></td><td><a href="'.base_url().'view-people/'.$reportData->PersonID.'">'.$reportData->ClientName.'</a></td><td><a href="'.base_url().'view-people/'.$reportData->PersonID.'">'.$reportData->SalePersonName.'</a></td><td>'.numberFormat($reportData->ContractAmount).'</td><td>'.numberFormat($reportData->ClientPayment).'</td><td>'.numberFormat($reportData->Expenses).'</td><td class="text_orange">'.$jobStatusHtml.'</td></tr>';
		}
		$jobreportBodyhtml.='<tr class="total_small"><td>Total</td><td>&nbsp;</td><td>&nbsp;</td><td>'.numberFormat($totalContract).'</td><td>'.numberFormat($totalClientPayments).'</td><td>'.numberFormat($totalExpenses).'</td><td>&nbsp;</td></tr>';
		
		return $jobreportBodyhtml;
	}
}

/*
@Developer:-Jasmaninder Singh
@Method:-commissionReportBody
@Params:-$reportArray(contain array of data)
@Creation Date:-20-July-2016
@Description:-This method will generate commission report body html accordsing to array
*/
function commissionReportBody($reportArray,$jobStatus){
	/*intialization*/
	$totalCommissionEarned=0;
	$totalCommissionPaid=0;
	$totalAvailableDrawAmount=0;
	$totalcommissionOwed=0;
	$lastSalesPerson='';
	$reportBodyhtml='';
	/*intialization*/

	if(!empty($reportArray)){ 
		foreach($reportArray as $reportData){
			$jobStatusHtml=getJobStatusHtml($reportData,$jobStatus);
			//getJobStatusHtml($reportData,$jobStatus);//generate job status html
			$totalCommissionEarned+=$reportData->totalJobCommissionEarned;
			$totalCommissionPaid+=$reportData->jobCommissionPaid;
			$totalAvailableDrawAmount+=$reportData->jobAvailableDrawAmount;
			    if(($commissionOwed <= 1 && $commissionOwed >= -1) || ($jobCommissionPaid <= 1 && $jobCommissionPaid >= -1) || ($totalCommissionEarned <= 1 && $totalCommissionEarned >= -1) || ($totalCommissionPaid <= 1 && $totalCommissionPaid >= -1)) {
			        $commissionOwed=abs($reportData->totalJobCommissionEarned)-abs($reportData->jobCommissionPaid);
			    } else {
			    $commissionOwed=$reportData->totalJobCommissionEarned-$reportData->jobCommissionPaid;
			    }
			    
			//if($commissionOwed<0){ $commissionOwed=0; }
			if(($commissionOwed <= 1 && $commissionOwed >= -1) || ($jobCommissionPaid <= 1 && $jobCommissionPaid >= -1) || ($totalCommissionEarned <= 1 && $totalCommissionEarned >= -1) || ($totalCommissionPaid <= 1 && $totalCommissionPaid >= -1)) {
			    $totalcommissionOwed+=abs($commissionOwed);
			} else {
			    $totalcommissionOwed+=$commissionOwed;
			}
			
			if(($commissionOwed <= 1 && $commissionOwed >= -1) || ($jobCommissionPaid <= 1 && $jobCommissionPaid >= -1) || ($totalCommissionEarned <= 1 && $totalCommissionEarned >= -1) || ($totalCommissionPaid <= 1 && $totalCommissionPaid >= -1)) {
			    $reportBodyhtml.='<tr><td><a target="_blank" href="'.base_url().'view-job/'.$reportData->JobBaseID.'">'.$reportData->JobPreset.'-'.$reportData->JobNumber.'</a></td><td><a href="'.base_url().'view-people/'.$reportData->PersonID.'">'.$reportData->ClientName.'</a></td><td>'.numberFormat(abs($reportData->totalJobCommissionEarned)).'</td><td>'.numberFormat(abs($reportData->jobCommissionPaid)).'</td><td>'.numberFormat(abs($commissionOwed)).'</td><td>'.numberFormat(abs($reportData->jobAvailableDrawAmount)).'</td><td class="text_orange">'.$jobStatusHtml.'</td><td><button type="button" class="pay_btn orange" onclick="addSalesRepPayment(`'.base_url().'jobpayment/add/'.$reportData->JobBaseID.'?param=1`,`Add Rep Payment`,`salespayment`,`'.$reportData->PersonID.'`,`'.$reportData->SalePersonName.'`);"><i class="fa fa-dollar"></i>&nbsp;Pay</button></td></tr>';
			} else {
			    $reportBodyhtml.='<tr><td><a target="_blank" href="'.base_url().'view-job/'.$reportData->JobBaseID.'">'.$reportData->JobPreset.'-'.$reportData->JobNumber.'</a></td><td><a href="'.base_url().'view-people/'.$reportData->PersonID.'">'.$reportData->ClientName.'</a></td><td>'.numberFormat($reportData->totalJobCommissionEarned).'</td><td>'.numberFormat($reportData->jobCommissionPaid).'</td><td>'.numberFormat($commissionOwed).'</td><td>'.numberFormat($reportData->jobAvailableDrawAmount).'</td><td class="text_orange">'.$jobStatusHtml.'</td><td><button type="button" class="pay_btn orange" onclick="addSalesRepPayment(`'.base_url().'jobpayment/add/'.$reportData->JobBaseID.'?param=1`,`Add Rep Payment`,`salespayment`,`'.$reportData->PersonID.'`,`'.$reportData->SalePersonName.'`);"><i class="fa fa-dollar"></i>&nbsp;Pay</button></td></tr>';
			}
			    
		}
		if(($commissionOwed <= 1 && $commissionOwed >= -1) || ($jobCommissionPaid <= 1 && $jobCommissionPaid >= -1) || ($totalCommissionEarned <= 1 && $totalCommissionEarned >= -1) || ($totalCommissionPaid <= 1 && $totalCommissionPaid >= -1)) {
		$reportBodyhtml.='<tr class="total_small"><td>Total</td><td>&nbsp;</td><td>'.numberFormat(abs($totalCommissionEarned)).'</td><td>'.numberFormat(abs($totalCommissionPaid)).'</td><td>'.numberFormat(abs($totalcommissionOwed)).'</td><td>'.numberFormat(abs($totalAvailableDrawAmount)).'</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
		} else {
		$reportBodyhtml.='<tr class="total_small"><td>Total</td><td>&nbsp;</td><td>'.numberFormat($totalCommissionEarned).'</td><td>'.numberFormat($totalCommissionPaid).'</td><td>'.numberFormat($totalcommissionOwed).'</td><td>'.numberFormat($totalAvailableDrawAmount).'</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
		}
		
		return $reportBodyhtml;
	}
}

/*
@Developer:-Jasmaninder Singh
@Method:-getJobStatusHtml
@Params:-
@Creation Date:-22-July-2016
@Description:-This method will generate job status html
*/
function getJobStatusHtml($reportData,$jobStatus){
	$jobStatusHtml='<div class="table_data text-success clearfix">';
	if(check_privileges('job-list-job-status')==true){
		$jobStatusHtml.='<div class="slider_content_row_2"><div class="slider_txtfield"> <select class="form-control custom_view" name="JobStatus_ID" id="JobStatus_ID" onchange="changeJobStatus(this.value,`'.$reportData->JobID.'`)">';
		foreach($jobStatus as $status) {
			$selectedJobStatus = '';
			if( $reportData->JobStatus_ID==$status->ID) { $selectedJobStatus = 'selected="selected"';   }
				$jobStatusHtml.='<option value="'.$status->ID.'" '.$selectedJobStatus.'>'.$status->Name.'</option>';
		}
		$jobStatusHtml.='</select></div></div>';
	}else{
		foreach($jobStatus as $status) {
			$selectedJobStatus = '';
			if( $reportData->JobStatus_ID==$status->ID) {
				$jobStatusHtml.=$status->Name;
			}
		}
	}
	return $jobStatusHtml;
}

/*
@Developer:-Jasmaninder Singh
@Method:-commissionReportHeader
@Params:-
@Creation Date:-20-July-2016
@Description:-This method will generate commission report header html
*/
function commissionReportJobHeader(){
	return $reportHeaderhtml='<thead><tr><th width="10%">Sales Rep</th><th width="10%">Client Name</th><th>Total Job Commission Earned</th><th>Job Commission Paid</th><th>Commission Owed</th><th>Draw Available</th><th>Job Status</th><th>Action</th></tr></thead>';
}

/*
@Developer:-Jasmaninder Singh
@Method:-commissionReportJobBody
@Params:-$reportArray(contain array of data)
@Creation Date:-20-July-2016
@Description:-This method will generate commission report body html accordsing to array
*/
function commissionReportJobBody($reportArray,$jobStatus){
	/*intialization*/
	$totalCommissionEarned=0;
	$totalCommissionPaid=0;
	$totalAvailableDrawAmount=0;
	$totalcommissionOwed=0;
	$lastSalesPerson='';
	$reportBodyhtml='';
	/*intialization*/
	
	if(!empty($reportArray)){ 
		foreach($reportArray as $reportData){
			$jobStatusHtml=getJobStatusHtml($reportData,$jobStatus);
			$totalCommissionEarned+=$reportData->totalJobCommissionEarned;
			$totalCommissionPaid+=$reportData->jobCommissionPaid;
			$totalAvailableDrawAmount+=$reportData->jobAvailableDrawAmount;
			
			if(($commissionOwed <= 1 && $commissionOwed >= -1) || ($jobCommissionPaid <= 1 && $jobCommissionPaid >= -1) || ($totalCommissionEarned <= 1 && $totalCommissionEarned >= -1) || ($totalCommissionPaid <= 1 && $totalCommissionPaid >= -1)) {
			    $commissionOwed=abs($reportData->totalJobCommissionEarned)-abs($reportData->jobCommissionPaid);
			} else {
			    $commissionOwed=$reportData->totalJobCommissionEarned-$reportData->jobCommissionPaid;
			}
			
			//if($commissionOwed<0){ $commissionOwed=0; }
			if(($commissionOwed <= 1 && $commissionOwed >= -1) || ($jobCommissionPaid <= 1 && $jobCommissionPaid >= -1) || ($totalCommissionEarned <= 1 && $totalCommissionEarned >= -1) || ($totalCommissionPaid <= 1 && $totalCommissionPaid >= -1)) {
			    $totalcommissionOwed+=abs($commissionOwed);
			} else {
			    $totalcommissionOwed+=$commissionOwed;
			}
			
			if(($commissionOwed <= 1 && $commissionOwed >= -1) || ($jobCommissionPaid <= 1 && $jobCommissionPaid >= -1) || ($totalCommissionEarned <= 1 && $totalCommissionEarned >= -1) || ($totalCommissionPaid <= 1 && $totalCommissionPaid >= -1)) {
			$reportBodyhtml.='<tr><td><a href="'.base_url().'view-people/'.$reportData->PersonID.'">'.$reportData->SalePersonName.'</a></td><td><a href="'.base_url().'view-people/'.$reportData->PersonID.'">'.$reportData->ClientName.'</a></td><td>'.numberFormat(abs($reportData->totalJobCommissionEarned)).'</td><td>'.numberFormat(abs($reportData->jobCommissionPaid)).'</td><td>'.numberFormat(abs($commissionOwed)).'</td><td>'.numberFormat(abs($reportData->jobAvailableDrawAmount)).'</td><td class="text_orange">'.$jobStatusHtml.'</td><td><button type="button" class="pay_btn orange" onclick="addSalesRepPayment(`'.base_url().'jobpayment/add/'.$reportData->JobBaseID.'?param=1`,`Add Rep Payment`,`salespayment`,`'.$reportData->PersonID.'`,`'.$reportData->SalePersonName.'`);"><i class="fa fa-dollar"></i>&nbsp;Pay</button></td></tr>';
			} else {
			$reportBodyhtml.='<tr><td><a href="'.base_url().'view-people/'.$reportData->PersonID.'">'.$reportData->SalePersonName.'</a></td><td><a href="'.base_url().'view-people/'.$reportData->PersonID.'">'.$reportData->ClientName.'</a></td><td>'.numberFormat($reportData->totalJobCommissionEarned).'</td><td>'.numberFormat($reportData->jobCommissionPaid).'</td><td>'.numberFormat($commissionOwed).'</td><td>'.numberFormat($reportData->jobAvailableDrawAmount).'</td><td class="text_orange">'.$jobStatusHtml.'</td><td><button type="button" class="pay_btn orange" onclick="addSalesRepPayment(`'.base_url().'jobpayment/add/'.$reportData->JobBaseID.'?param=1`,`Add Rep Payment`,`salespayment`,`'.$reportData->PersonID.'`,`'.$reportData->SalePersonName.'`);"><i class="fa fa-dollar"></i>&nbsp;Pay</button></td></tr>';
			}
			
		}
		
		if(($commissionOwed <= 1 && $commissionOwed >= -1) || ($jobCommissionPaid <= 1 && $jobCommissionPaid >= -1) || ($totalCommissionEarned <= 1 && $totalCommissionEarned >= -1) || ($totalCommissionPaid <= 1 && $totalCommissionPaid >= -1)) {
		$reportBodyhtml.='<tr class="total_small"><td>Total</td><td>&nbsp;</td><td>'.numberFormat(abs($totalCommissionEarned)).'</td><td>'.numberFormat(abs($totalCommissionPaid)).'</td><td>'.numberFormat(abs($totalcommissionOwed)).'</td><td>'.numberFormat(abs($totalAvailableDrawAmount)).'</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
		} else {
		$reportBodyhtml.='<tr class="total_small"><td>Total</td><td>&nbsp;</td><td>'.numberFormat($totalCommissionEarned).'</td><td>'.numberFormat($totalCommissionPaid).'</td><td>'.numberFormat($totalcommissionOwed).'</td><td>'.numberFormat($totalAvailableDrawAmount).'</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
		}
		
		return $reportBodyhtml;
	}
}

/*
@Developer:-Jasmaninder Singh
@Method:-generateReportCommissionHtml
@Params:-$commissionReportData(contain array of data)
@Creation Date:-20-July-2016
@Description:-This method will generate commission report full html accordsing to commissionReportData(array)
*/
function generateReportSalesHtml($commissionReportData,$jobStatus=''){
	$fullReportHtml='';
	if(!empty($commissionReportData)){ 
		foreach($commissionReportData as $key=>$val){
			$fullReportHtml.='<h5><a href="'.base_url().'view-people/'.$val[0]->PersonID.'"><b>'.$val[0]->SalePersonName.'</b></h5><table class="table zredstyle desktop_table">';
			$fullReportHtml.=commissionReportHeader();
			$fullReportHtml.=commissionReportBody($val,$jobStatus);
			$fullReportHtml.='</table>';
		}
		return $fullReportHtml;
	}
}

/*
@Developer:-Jasmaninder Singh
@Method:-generateReportJobsHtml
@Params:-$commissionReportData(contain array of data)
@Creation Date:-20-July-2016
@Description:-This method will generate commission report full html accordsing to commissionReportData(array)
*/
function generateReportJobsHtml($commissionReportData,$jobStatus=''){
	$fullReportHtml='';
	if(!empty($commissionReportData)){ 
		foreach($commissionReportData as $key=>$val){
			$fullReportHtml.='<h5><a target="_blank"  href="'.base_url().'view-job/'.$val[0]->JobBaseID.'"><b>'.$val[0]->JobPreset.'-'.$val[0]->JobNumber.'</b></a></h5><table class="table zredstyle desktop_table">';
			$fullReportHtml.=commissionReportJobHeader();
			$fullReportHtml.=commissionReportJobBody($val,$jobStatus);
			$fullReportHtml.='</table>'; 
		}
		return $fullReportHtml;
	}
}

/*
@Developer:-Jasmaninder Singh
@Method:-generateJobsReportHtml
@Params:-$commissionReportData(contain array of data)
@Creation Date:-22-July-2016
@Description:-This method will generate job report full html according to commissionReportData(array)
*/
function generateJobsReportHtml($commissionReportData,$jobStatus=''){
	$fullReportHtml='';
	if(!empty($commissionReportData)){ 
			$fullReportHtml.='<table class="table zredstyle desktop_table">';
			$fullReportHtml.=JobReportHeader();
			$fullReportHtml.=JobReportBody($commissionReportData,$jobStatus);
			$fullReportHtml.='</table>'; 
		return $fullReportHtml;
	}
}

/*
@Developer:-Jasmaninder Singh
@Method:-incomeSalesReportHtml
@Params:-
@Creation Date:-25-July-2016
@Description:-This method will generate income and sales html
*/
$businessIncome=0;
$otherIncome=0;
function incomeSalesReportHtml($BusinessIncomeData,$OtherIncomeData){
	if($BusinessIncomeData){ $businessIncome=$BusinessIncomeData; }
	if($OtherIncomeData){ $otherIncome=$OtherIncomeData; }
	$totalIncome=$businessIncome+$otherIncome;
	$incomeSalesHtml='<div class="content_section"><h3 class="modified_head green"><span>Income / Sales</span></h3><table class="table zredstyle  "><tbody><tr><td>Business Income</td><td class="text-right">'.numberFormat($businessIncome).'</td></tr><tr><td>Other Income</td><td class="text-right">'.numberFormat($otherIncome).'</td></tr><tr class="total"><td>Total Income</td><td class="text-right">'.numberFormat($totalIncome).'</td></tr></tbody></table></div>';
	$incomeSalesArray['html']=$incomeSalesHtml;
	$incomeSalesArray['totalIncome']=$totalIncome;
	return $incomeSalesArray;
}

/*
@Developer:-Jasmaninder Singh
@Method:-profitSalesCogsHtml
@Params:-$cogsData
@Creation Date:-25-July-2016
@Description:-This method will generate cogs html for profit and loss report
*/
function profitSalesCogsHtml($cogsData,$totalIncome){
	$cogsHtml='<div class="content_section"><h3 class="modified_head red"><span>COGS</span></h3><table class="table zredstyle  "><tbody>';
	$totalCogsAmount=0;
	if($cogsData){
		foreach($cogsData as $data){
			$cogsHtml.='<tr><td><a href="'.base_url().'payments/index?AccountID='.$data['AccountID'].'">'.$data['Name'].'</a></td><td class="text-right">('.numberFormat($data['Balance']).')</td></tr>';
			$totalCogsAmount+=$data['Balance'];
		}
	}
	$grossProfit=$totalIncome-$totalCogsAmount;
	$cogsHtml.='<tr class="total_small"><td>Total COGS</td><td class="text-right">('.numberFormat($totalCogsAmount).')</td></tr><tr class="total"> <td>Gross Profit</td><td class="text-right">'.numberFormat($grossProfit).'</td></tr></tbody></table></div>';
	$cogsHtmlArray['html']=$cogsHtml;
	$cogsHtmlArray['grossProfit']=$grossProfit;
	return $cogsHtmlArray;
}

/*
@Developer:-Jasmaninder Singh
@Method:-profitSalesExpensesHtml
@Params:-$cogsData
@Creation Date:-25-July-2016
@Description:-This method will generate Expenses html for profit and loss report
*/
function profitSalesExpensesHtml($expenseData,$grossProfit){
	$expensesHtml='<div class="content_section"><h3 class="modified_head red"><span>Expenses</span></h3><table class="table zredstyle  "><tbody>';
	$totalExpenseAmount=0;
	if($expenseData){
		foreach($expenseData as $data){
			$expensesHtml.='<tr><td><a href="'.base_url().'payments/index?AccountID='.$data['AccountID'].'">'.$data['Name'].'</a></td><td class="text-right">('.numberFormat($data['Balance']).')</td></tr>';
			$totalExpenseAmount+=$data['Balance'];
		}
	}
	$netIncome=$grossProfit-$totalExpenseAmount;
	$expensesHtml.='<tr class="total_small"><td>Total Expenses</td><td class="text-right">('.numberFormat($totalExpenseAmount).')</td></tr><tr class="total"> <td>Net Income</td><td class="text-right">'.numberFormat($netIncome).'</td></tr></tbody></table></div>';
	return $expensesHtml;
}


/*
@Developer:-Jasmaninder Singh
@Method:-generateProfitLossReportHtml
@Params:-$profitLossData(contain array of data)
@Creation Date:-25-July-2016
@Description:-This method will generate profit and loss report full html according to profitLossData(array)
*/
$totalIncome=0;
$grossProfit=0;
function generateProfitLossReportHtml($profitLossData){
	$fullReportHtml='';
	if(!empty($profitLossData)){
		$incomeSalesReport=incomeSalesReportHtml($profitLossData['BusinessIncome'],$profitLossData['OtherIncome']);
		$totalIncome=$incomeSalesReport['totalIncome'];
		$fullReportHtml.=$incomeSalesReport['html'];
		$profitSalesCogs=profitSalesCogsHtml($profitLossData['COGS'],$totalIncome);
		$grossProfit=$profitSalesCogs['grossProfit'];
		$fullReportHtml.=$profitSalesCogs['html'];
		$fullReportHtml.=profitSalesExpensesHtml($profitLossData['Expenses'],$grossProfit);
	}
	return $fullReportHtml;
}

/*
@Developer:-Jasmaninder Singh
@Method:-generateprintHtmlReport
@Params:-$commissionReportData(contain array of data)
@Creation Date:-25-July-2016
@Description:-This method will generate commission report print full html accordsing to commissionReportData(array)
*/
function generateprintHtmlReport($commissionReportData){
	$fullPrintReportHtml='';
	if(!empty($commissionReportData)){ 
			$fullPrintReportHtml.='<div style="margin-bottom: 20px"><table class="table print-table">';
			$fullPrintReportHtml.=PrintReportHeaderOne();
			$fullPrintReportHtml.=PrintReportBodyOne($commissionReportData);
			$fullPrintReportHtml.='</table></div>'; 
			$fullPrintReportHtml.='<div><table class="table print-table">';
			$fullPrintReportHtml.=PrintReportHeaderTwo();
			$fullPrintReportHtml.=PrintReportBodyTwo($commissionReportData);
			$fullPrintReportHtml.='</table></div>'; 
		return $fullPrintReportHtml;
	}
}

/*
@Developer:-Jasmaninder Singh
@Method:-numberFormat
@Params:-$numberFormat()
@Creation Date:-20-July-2016
@Description:-This method will generate number in proper format
*/
function numberFormat($number){
	if(($commissionOwed <= 1 && $commissionOwed >= -1) || ($totalcommissionOwed <= 1 && $totalcommissionOwed >= -1) || ($jobCommissionPaid <= 1 && $jobCommissionPaid >= -1) || ($totalCommissionEarned <= 1 && $totalCommissionEarned >= -1) || ($totalCommissionPaid <= 1 && $totalCommissionPaid >= -1)) {
	    return "$".number_format(abs($number),10,'.',',');
	} else {
	    return "$".number_format(round($number, 2),10,'.',',');
	}
	
}

?>