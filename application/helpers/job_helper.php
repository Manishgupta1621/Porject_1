<?php

$totalPaymentAmount=0;

/*

@Method:-getClientPayment();

@Params:-$jobDetail

@Creation date:-27-June-2016

@Description:-This method is used for getting all client payments

*/

$ClientPayment=0;

function getClientPayment($jobDetail=''){

	$ci = get_instance();

	$ci->load->model('JobModel','JobModel');

	$jobEntityId=$jobDetail[0]['EntityID'];

	if($jobEntityId){

		$ClientPayment = $ci->JobModel->getClientPayment($jobEntityId);

	}

	if($ClientPayment){

		$ClientPayment=getTotalPaymentAmount($ClientPayment);

	}

	return $ClientPayment;

}



/*

@Method:-getVendorPayment();

@Params:-$jobDetail

@Creation date:-27-June-2016

@Description:-This method is used for getting all vendor payments

*/

$VendorPayment=0;

function getVendorPayment($jobDetail=''){

	$ci = get_instance();

	$ci->load->model('JobModel','JobModel');

	$jobEntityId=$jobDetail[0]['EntityID'];

	if($jobEntityId){

		$VendorPayment = $ci->JobModel->getVendorPayment($jobEntityId);

	}

	if($VendorPayment){

		$VendorPayment=getTotalPaymentAmount($VendorPayment);

	}

	return $VendorPayment;

}



/*

@Method:-getsubcontractorPayment();

@Params:-$jobDetail

@Creation date:-27-June-2016

@Description:-This method is used for getting all subcontractor payments

*/

$SubContractorPayment=0;

function getsubcontractorPayment($jobDetail=''){

	$ci = get_instance();

	$ci->load->model('JobModel','JobModel');

	$jobEntityId=$jobDetail[0]['EntityID'];

	if($jobEntityId){

		$SubContractorPayment = $ci->JobModel->getSubContractorPayment($jobEntityId);

	}

	$InsuranceAdjustorTotalPayment=0;

	if($SubContractorPayment){

		$SubContractorTotalPayment=getTotalPaymentAmount($SubContractorPayment);

		$InsuranceAdjustorTotalPayment=getInsuranceAdjustorPayment($jobDetail);

		$SubContractorPayment=$SubContractorTotalPayment+ $InsuranceAdjustorTotalPayment;

	}

	return $SubContractorPayment;

}



/*

@Method:-getsalesRepPayment();

@Params:-$jobDetail

@Creation date:-5-July-2016

@Description:-This method is used for getting all sales rep payments

*/

$salesRepPayment=0;

function getsalesRepPayment($jobDetail=''){

	$ci = get_instance();

	$ci->load->model('JobModel','JobModel');

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$jobEntityId=$jobDetail[0]['EntityID'];



	if($jobEntityId){

		$salesRepPayment = $ci->JobModel->getSalesRepPayment($jobEntityId);

	}


	if($salesRepPayment){

		$salesRepPayment=getTotalPaymentAmount($salesRepPayment);

	}

	return $salesRepPayment;

}



/*

@Method:-getMiscellaneousPayment();

@Params:-$jobDetail

@Creation date:-27-June-2016

@Description:-This method is used for getting all miscellaneous payments

*/

$MiscellaneousPayment=0;

function getMiscellaneousPayment($jobDetail='',$rec=''){

	$ci = get_instance();

	$ci->load->model('JobModel','JobModel');

	$jobEntityId=$jobDetail[0]['EntityID'];

	if($jobEntityId){

		$MiscellaneousPayment = $ci->JobModel->getMiscellaneousPayment($jobEntityId,$rec);

	}

	if($rec=='FF'){

	//pr($MiscellaneousPayment);

	}

	if($MiscellaneousPayment){

		$MiscellaneousPayment=getTotalPaymentAmount($MiscellaneousPayment);

	}

	return $MiscellaneousPayment;

}



/*

@Method:-getManagerPayment($JobRecord);();

@Params:-$jobDetail

@Creation date:-27-June-2016

@Description:-This method is used for getting all manager payments

*/

$ManagerPayment=0;

function getManagerPayment($jobDetail){

	$ci = get_instance();

	$ci->load->model('JobModel','JobModel');

	$jobEntityId=$jobDetail[0]['EntityID'];

	if($jobEntityId){

		$ManagerPayment = $ci->JobModel->getManagerPayment($jobEntityId);

	}

	if($ManagerPayment){

		$ManagerPayment=getTotalPaymentAmount($ManagerPayment);

	}

	return $ManagerPayment;

}



/*

@Method:-getInsuranceAdjustorPayment($JobRecord);();

@Params:-$jobDetail

@Creation date:-27-June-2016

@Description:-This method is used for getting all InsuranceAdjustor payments

*/

$InsuranceAdjustorPayment=0;

function getInsuranceAdjustorPayment($jobDetail){

	$ci = get_instance();

	$ci->load->model('JobModel','JobModel');

	$jobEntityId=$jobDetail[0]['EntityID'];

	if($jobEntityId){

		$InsuranceAdjustorPayment = $ci->JobModel->getInsuranceAdjustorPayment($jobEntityId);

	}

	if($InsuranceAdjustorPayment){

		$InsuranceAdjustorPayment=getTotalPaymentAmount($InsuranceAdjustorPayment);

	}

	return $InsuranceAdjustorPayment;

}



/*

@Method:-getTotalPaymentAmount();

@Params:-$payments(array of client payments)

@Creation date:-27-June-2016

@Description:-this method will return total amount of any payments

*/

function getTotalPaymentAmount($payments=''){

	if(isset($payments) && $payments!="") {  

		foreach($payments as $payment) {  

			if($payment["TransactionTypeId"]==10){

				$totalPaymentAmount-=$payment['Amount'];

			}else{

			$totalPaymentAmount+=$payment['Amount'];

			}

			//$totalPaymentAmount+=$payment['Amount'];  

		}  

	}

	return $totalPaymentAmount;

}



/*

@Method:-getOfficeCost();

@Creation date:-27-June-2016

@params:-$jobDetail,$commissionType

@Description:-This method is used for calculating office cost

*/

$officeCost = 0;

function getOfficeCost($jobDetail,$commissionType){

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	$overheadCosts=$jobDetail[0]['OverheadCosts'];
    
    //$officeCost = ($clientTotalPayment * ($overheadCosts)/100);

	$officeCost=($clientTotalPayment * ($overheadCosts)/100) + $jobDetail[0]['FlatOverheadCosts'];
    

	return $officeCost;

}



/*

@Method:-getOfficeCostPercentage();

@Creation date:-27-June-2016

@params:-$jobDetail,$commissionType

@Description:-This method is used for calculating Office Cost Percentage

*/

$officeCostPercentage = 0;

function getOfficeCostPercentage($jobDetail,$commissionType){

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	$officeCost=getOfficeCost($jobDetail,$commissionType);

	

	if($clientTotalPayment!='0' && $officeCost!="0") { 

		$officeCostPercentage = ($officeCost/$clientTotalPayment)*100;

	}

	return $officeCostPercentage;

}



/*

@Method:-getTotalJobExpenses();

@Creation date:-27-June-2016

@params:-$jobDetail,$commissionType

@Description:-This method is used for calculating office cost

*/

$TotalJobExpensePayments=0;

function getTotalJobExpenses($jobDetail,$commissionType){

	$VendorTotalPayment=getVendorPayment($jobDetail);

	$SubContractorTotalPayment=getsubcontractorPayment($jobDetail);

	$MiscellaneousPaymentTotal=getMiscellaneousPayment($jobDetail);

	$SalesRepPaymentTotal=getSalesRepPayment($jobDetail);

	$officeCost=getOfficeCost($jobDetail,$commissionType);

	$TotalJobExpensePayments=$VendorTotalPayment + $SubContractorTotalPayment +  $MiscellaneousPaymentTotal + $officeCost;

	return $TotalJobExpensePayments;

}





/*

@Method:-getOnlyJobExpenses();

@Creation date:-27-June-2016

@params:-$jobDetail,$commissionType

@Description:-This method is used for calculating office cost

*/

$TotalOnlyJobExpenses=0;

function getOnlyJobExpenses($jobDetail){

	$ci = get_instance();

	$ci->load->model('JobModel','JobModel');

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$VendorTotalPayment=getVendorPayment($jobDetail);

	$SubContractorTotalPayment=getsubcontractorPayment($jobDetail);

	$MiscellaneousPaymentTotal=getMiscellaneousPayment($jobDetail);

	$SalesRepPaymentTotal=getSalesRepPayment($jobDetail);

	$ManagerPaymentTotal=getManagerPayment($jobDetail);

	$TotalOnlyJobExpenses=$VendorTotalPayment + $SubContractorTotalPayment +  $MiscellaneousPaymentTotal + $ManagerPaymentTotal;

	return $TotalOnlyJobExpenses;

}



/*

@Method:-getTotalJobExpensesPercentage();

@Creation date:-7-July-2016

@params:-$jobDetail,$commissionType

@Description:-This method is used for calculating TotalJobExpensesPercentage

*/

$TotalJobExpensesPercentage=0;

function getTotalJobExpensesPercentage($jobDetail,$commissionType){

	$TotalJobExpenses=getTotalJobExpenses($jobDetail,$commissionType);

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	if($clientTotalPayment!='0' && $TotalJobExpenses!="0") {  

		$TotalJobExpensesPercentage = ($TotalJobExpenses/$clientTotalPayment)*100; 

	}

	return $TotalJobExpensesPercentage;

}



/*

@Method:-getGrossJobProfit();

@Creation date:-27-June-2016

@params:-$clientTotalPayment(total amount of client),$TotalJobExpenses

@Description:-This method is used for calculating GrossJobProfit

*/

$TotalGrossProfit = 0;

function getGrossJobProfit($jobDetail,$commissionType='Actual'){

	$clientTotalPayment=getClientPayment($jobDetail);

	$TotalJobExpenses=getTotalJobExpenses($jobDetail,$commissionType);

	$ContractAmount=$jobDetail[0]['ContractAmount'];

	$TotalGrossProfit=($commissionType=='Actual')?$clientTotalPayment-$TotalJobExpenses:$ContractAmount-$TotalJobExpenses;

	return $TotalGrossProfit;

	

}







/*

@Method:-getTotalRepCommission();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating TotalRepCommission

*/

$EstimatedJobProfit=0;

$TotalRepCommissionPayments=0;

function getTotalRepCommission($jobDetail,$commissionType){

return $TotalRepCommissionPayments=calculateTotalCommissionSalesRep($jobDetail,$commissionType);

	/*$clientTotalPayment=getClientPayment($jobDetail);

	$GrossJobProfit=getGrossJobProfit($jobDetail,$commissionType);

	$ContractAmount=$jobDetail[0]['ContractAmount'];

	$EstimateAmount=getEstimatedJobProfit($jobDetail);

	

	$CommissionOnProfitPercent=$jobDetail[0]['CommissionOnProfit'];

	$CommissionOnGrossPercent=$jobDetail[0]['CommissionOnGross'];

	$FlatCommOnGross=$jobDetail[0]['FlatCommOnGross'];

	if($EstimateAmount){

		$EstimatedJobProfit=$ContractAmount-$EstimateAmount;

	}

	if($commissionType=='Actual'){

		$CommissionOnGross=$clientTotalPayment*$CommissionOnGrossPercent;

		$CommissionOnProfit=$GrossJobProfit *$CommissionOnProfitPercent;

	}else if($commissionType=='Estimate'){

		$CommissionOnGross=$ContractAmount*$CommissionOnGrossPercent;

		if($EstimatedJobProfit==0){ $EstimatedJobProfit=$GrossJobProfit; }

		$CommissionOnProfit=$EstimatedJobProfit *$CommissionOnProfitPercent;

	}

	if($CommissionOnProfit<0){

		$CommissionOnProfit=0;

	}

	if($_GET['debug']==1){

		echo "getTotalRepCommission (". $commissionType . ")";

		echo "<br>";

		echo "clientTotalPayment:->".$clientTotalPayment;

		echo "<br>";

		echo "CommissionOnGrossPercent:->".$CommissionOnGrossPercent;

		echo "<br>";

		echo "GrossJobProfit:->".$GrossJobProfit;

		echo "<br>";

		echo "CommissionOnProfitPercent:->".$CommissionOnProfitPercent;

		echo "<br>";

		echo "EstimatedJobProfit:->".$EstimatedJobProfit;

		echo "<br>";

		

		if($commissionType=='Actual'){

			echo "CommissionOnGross:->".$CommissionOnGross.'='.$clientTotalPayment.'*'.$CommissionOnGrossPercent;

			echo "<br>";

			echo "CommissionOnProfit:->".$CommissionOnProfit.'='.$GrossJobProfit.'*'.$CommissionOnProfitPercent;

			echo "<br>";

		}else{

			echo "CommissionOnGross:->".$ContractAmount.'='.$clientTotalPayment.'*'.$CommissionOnGrossPercent;

			echo "<br>";

			echo "CommissionOnProfit:->".$CommissionOnProfit.'='.$EstimatedJobProfit.'*'.$CommissionOnProfitPercent;

			echo "<br>";

		}

		$TotalRepCommission =   (($CommissionOnProfit + $CommissionOnGross)/100) + ($FlatCommOnGross);

		if($_GET['debug']==1){

		echo "TotalRepCommission:->".$TotalRepCommission.'=(('.$CommissionOnProfit.'+'.$CommissionOnGross.')/100)+('.$FlatCommOnGross.')';

		echo "<br>";

		echo "<br>";

		}

	}

	return $TotalRepCommission =   (($CommissionOnProfit + $CommissionOnGross)/100) + ($FlatCommOnGross);*/

}



/*

@Method:-getEstimatedJobProfit();

@Creation date:-7-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating estimation according to job id from detail

*/

$EstimatedJobProfitPayments=0;

function getEstimatedJobProfit($jobDetail){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	if($jobDetail[0]['JOBID']){

			   $ci->db->select('Estimate');

		$query=$ci->db->get_where(TABLE_SLAM,array('JobID'=>$jobDetail[0]['JOBID']));

		if($query->num_rows()>0){

			$EstimatedJobProfitPayments=$query->row()->Estimate;

		}

	}

}



/*

@Method:-getJobCommissions();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating JobCommissions

*

function getJobCommissions($jobDetail,$commissionType='Actual'){

	

	return ($commissionType='Actual')?getsalesRepPayment($jobDetail):$jobDetail[0]['ContractAmount'];

}*/







/*

@Method:-getCompanyShareProfit();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating company share profit

*/

$CompanyShareProfitPayments=0;

function getCompanyShareProfit($jobDetail,$commissionType){

	$GrossJobProfit=getGrossJobProfit($jobDetail,$commissionType);

	$TotalJobCommissions=getsalesRepPayment($jobDetail);
	

	$CompanyShareProfitPayments = $GrossJobProfit - $TotalJobCommissions;

	return $CompanyShareProfitPayments;

}



/*

@Method:-getCompanyOverhead();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating company overhead

*/

$CompanyOverheadPayments  = 0;

function getCompanyOverhead($jobDetail,$commissionType){

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	$OverheadCosts=$jobDetail[0]['OverheadCosts'];

	$FlatOverheadCosts=$jobDetail[0]['FlatOverheadCosts'];

	$CompanyOverheadPayments = ($clientTotalPayment * ($OverheadCosts)/100);

	$CompanyOverheadPayments+=$FlatOverheadCosts;

	return $CompanyOverheadPayments;

}



/*

@Method:-getTotalCompanyJobProfit();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating total company job profit

*/

$TotalCompanyJobProfitPayments=0;

function getTotalCompanyJobProfit($jobDetail,$commissionType){


	$CompanyShareProfit = getCompanyShareProfit($jobDetail,$commissionType);

	 $CompanyOverhead = getCompanyOverhead($jobDetail,$commissionType);

	 $TotalCompanyJobProfitPayments = $CompanyShareProfit;
	 
	//$TotalCompanyJobProfitPayments = $CompanyShareProfit + $CompanyOverhead;

	return $TotalCompanyJobProfitPayments;

}



/*

@Method:-getAvailableDrawAmount();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating total available draw amount

*/

$AvailableDrawAmountPayments=0;

function getAvailableDrawAmount($jobDetail,$commissionType){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	$SalespersonTotalPayment=getsalesRepPayment($jobDetail);

	$DrawOnClientPayments=$jobDetail[0]['DrawOnClientPayments'];

	$ContractAmount=$jobDetail[0]['ContractAmount'];

	$DrawOnContractAmount=$jobDetail[0]['DrawOnContractAmount'];

	$FlatDrawOnClientPayments=$jobDetail[0]['FlatDrawOnClientPayments'];

	$FlatDrawOnContractAmount=$jobDetail[0]['FlatDrawOnContractAmount'];

	

	if($AvailableDrawAmountPayments >= $CommissionBalanceDueRep) {

	    $AvailableDrawAmountPayments = $AvailableDrawAmountPayments = ((($clientTotalPayment * $DrawOnClientPayments) + ($ContractAmount * $DrawOnContractAmount) )/100) + ($FlatDrawOnClientPayments + $FlatDrawOnContractAmount) - $SalespersonTotalPayment;
	    //$CommissionBalanceDueRep;
	    //added check from else below
	    if($AvailableDrawAmountPayments <=0) { $AvailableDrawAmountPayments = '0.00';  }

	    return $AvailableDrawAmountPayments;

	} else {

    	$AvailableDrawAmountPayments = ((($clientTotalPayment * $DrawOnClientPayments) + ($ContractAmount * $DrawOnContractAmount) )/100) + ($FlatDrawOnClientPayments + $FlatDrawOnContractAmount) - $SalespersonTotalPayment;

    	if($AvailableDrawAmountPayments <=0) { $AvailableDrawAmountPayments = '0.00';  }

    	return $AvailableDrawAmountPayments;

	}

}



/*

@Method:-getAvailableDrawAmountPercentage();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating getAvailableDrawAmountPercentage

*/

$AvailableDrawAmountnPercentage=0;

function getAvailableDrawAmountPercentage($jobDetail,$commissionType){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$AvailableDrawAmount=getAvailableDrawAmount($jobDetail,$commissionType);

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	$AvailableDrawAmountnPercentage = ($AvailableDrawAmount/$clientTotalPayment)*100;

	return $AvailableDrawAmountnPercentage;

	

}



/*

@Method:-getManagementCommission();

@Creation date:-27-June-2016

@params:-$jobDetail

@Description:-This method is used for calculating ManagementCommission

*/

$TotalManagementCommission = 0;

function getManagementCommission($jobDetail,$commissionType){

	$GrossJobProfit=getGrossJobProfit($jobDetail,$commissionType);

	$managementFee=$jobDetail[0]['ManagementFee'];

	$TotalManagementCommission=$GrossJobProfit * $managementFee/100;

	return $TotalManagementCommission;

}



/*

@Method:-getManagementCommissionPercentage();

@Creation date:-27-June-2016

@params:-$jobDetail

@Description:-This method is used for calculating managment commission percentage

*/

$ManagementCommissionPercentage=0;

function getManagementCommissionPercentage($jobDetail,$commissionType){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	$ManagementCommission =getManagementCommission($jobDetail,$commissionType);

	$ManagementCommissionPercentage = ($ManagementCommission/$clientTotalPayment)*100;

	return $ManagementCommissionPercentage;

}



/*

@Method:-getCommissionBalanceDueRep();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating total commission balance due rep

*/

$CommissionBalanceDueRep = 0;

function getCommissionBalanceDueRep($jobDetail,$commissionType){

	$TotalRepCommission=getTotalRepCommission($jobDetail,$commissionType);

	$SalespersonTotalPayment=getsalesRepPayment($jobDetail);

	

	if($TotalRepCommission!='0') {     

		$CommissionBalanceDueRep =  $TotalRepCommission-$SalespersonTotalPayment;	  

		if( $CommissionBalanceDueRep > 0) { $CommissionBalanceDueRep =  $CommissionBalanceDueRep; }

		else { $CommissionBalanceDueRep =   '0.00';

		}     

	}else {	$CommissionBalanceDueRep =  '0.00';				 

	}

	return $CommissionBalanceDueRep;

}



/*

@Method:-CommissionBalanceDueRepPercentage();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating CommissionBalanceDueRepPercentage

*/

$CommissionBalanceDueRepPercentage = 0;

function getCommissionBalanceDueRepPercentage($jobDetail,$commissionType){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$CommissionBalanceDueRep=getCommissionBalanceDueRep($jobDetail,$commissionType);

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	return $CommissionBalanceDueRepPercentage = ($CommissionBalanceDueRep/$clientTotalPayment)*100;

}



/*

@Method:-getRepCommissionPercentage();

@Creation date:-5-july-2016

@params:-$jobDetail(all detail of job according to id)

@Description:-This method is used for calculating rep commission percentage

*/

$TotalRepCommissionPercentage=0;

function getRepCommissionPercentage($jobDetail,$commissionType){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$clientTotalPayment=getClientPayment($jobDetail);

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	$TotalRepCommission=getTotalRepCommission($jobDetail,$commissionType);

	return $TotalRepCommissionPercentage = ($TotalRepCommission/$clientTotalPayment)*100;

}



/*

@Method:-getTotalJobCommissionPercentage();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating JobCommissions

*/

$TotalJobCommissionPercentage=0;

function getTotalJobCommissionPercentage($jobDetail,$commissionType){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	$TotalJobCommissions=getSalesRepPayment($jobDetail);

	if($commissionType=='Actual'){

		$TotalJobCommissions+=getManagerPayment($jobDetail);

	}

	$TotalJobCommissionPercentage=($TotalJobCommissions/$clientTotalPayment)*100;

	return $TotalJobCommissionPercentage;

}



/*

@Method:-getTotalUserCommissionPercentage();

@Creation date:-14-july-2016

@params:-$jobAssigmentId

@Description:-This method is used for TotalUserCommissionPercentage()

*/

/* if($_GET['debug']==1){

	getTotalUserCommissionPercentage(1538);

} */

$TotalUserCommissionPercentage=0;

function getTotalUserCommissionPercentage($jobAssigmentId){

	$ci=get_instance();

	if($jobAssigmentId){

		$jobAssignmentDetail=$ci->JobModel->getSelectedJobAssignment($jobAssigmentId);

		$commissionType='Actual';

		if($jobAssignmentDetail->JobID){

			$jobDetail=$ci->JobModel->getJob($jobAssignmentDetail->JobID);

			$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

			$TotalJobCommissions=getSalesRepPayment($jobDetail);

			if($commissionType=='Actual'){

				$TotalJobCommissions+=getManagerPayment($jobDetail);

			}

			$TotalUserCommissionPercentage=($TotalJobCommissions/$clientTotalPayment)*100;

			return $TotalUserCommissionPercentage;

		}

	}

}





/*

@Method:-getTotalCompanyJobProfitPercentage();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating getTotalCompanyJobProfitPercentage

*/

$TotalCompanyJobProfitPercentage=0;

function getTotalCompanyJobProfitPercentage($jobDetail,$commissionType){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$TotalCompanyJobProfit=getTotalCompanyJobProfit($jobDetail,$commissionType);

	$ContractAmount=$jobDetail[0]['ContractAmount'];

	$TotalCompanyJobProfitPercentage=$TotalCompanyJobProfit / $ContractAmount* 100;

	return $TotalCompanyJobProfitPercentage;

}



/*

@Method:-getCompanyShareProfitPercentage();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating getCompanyShareProfitPercentage

*/

$CompanyShareProfitPercentage=0;

function getCompanyShareProfitPercentage($jobDetail,$commissionType){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$CompanyShareProfit=getCompanyShareProfit($jobDetail,$commissionType);

	$ContractAmount=$jobDetail[0]['ContractAmount'];

	$CompanyShareProfitPercentage=$CompanyShareProfit / $ContractAmount * 100;

	return $CompanyShareProfitPercentage;

}



/*

@Method:-getGrossJobProfitPercentage();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating getGrossJobProfitPercentage

*/

$GrossJobProfitPercentage=0;

function getGrossJobProfitPercentage($jobDetail,$commissionType){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$GrossJobProfit=getGrossJobProfit($jobDetail,$commissionType);

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	return $GrossJobProfitPercentage = ($GrossJobProfit/$clientTotalPayment)*100;

}



/*

@Method:-getCompanyOverheadPercentage();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating getCompanyOverheadPercentage

*/

$CompanyOverheadPercentage = 0;

function getCompanyOverheadPercentage($jobDetail,$commissionType){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$CompanyOverhead =getCompanyOverhead($jobDetail,$commissionType);

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	if($CompanyOverhead!="0") {

		$CompanyOverheadPercentage = ($CompanyOverhead/$clientTotalPayment)*100;

	}

	return $CompanyOverheadPercentage;

}



/*

@Method:-getClientPaymentPercentage();

@Creation date:-5-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating getClientPaymentPercentage

*/

$CollectedClientPayments = 0;

function getClientPaymentPercentage($jobDetail){

	$clientTotalPayment=getClientPayment($jobDetail);

	$ContractAmount=$jobDetail[0]['ContractAmount'];

	if($ClientTotalPayment!="0") {

		$CollectedClientPayments = ($clientTotalPayment/$ContractAmount)*100;

	}

	return $CollectedClientPayments;

}



/*

@Method:-getSubTotalJobExpenses();

@Creation date:-7-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating SubTotalJobExpenses

*/

$SubTotalJobExpensesPayments=0;

function getSubTotalJobExpenses($jobDetail){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$VendorTotalPayment=getVendorPayment($jobDetail);

	$SubContractorTotalPayment=getsubcontractorPayment($jobDetail);

	//$Permit=$jobDetail[0]['Permit'];

	$Permit=0;

	$totalMiscellaneousPayment = getMiscellaneousPayment($jobDetail,'FF');

	$SubTotalJobExpensesPayments=$VendorTotalPayment + $SubContractorTotalPayment + $Permit +$totalMiscellaneousPayment ;

	return $SubTotalJobExpensesPayments;

}





/*

@Method:-getSubTotalJobExpensesPercentage();

@Creation date:-7-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating SubTotalJobExpensesPercentage

*/

$SubTotalJobExpensesPercentage=0;

function getSubTotalJobExpensesPercentage($jobDetail,$commissionType){

	$ci=get_instance();

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	$SubTotalJobExpenses=getSubTotalJobExpenses($jobDetail);

	if($clientTotalPayment!="0") { 

		$SubTotalJobExpensesPercentage = ($SubTotalJobExpenses/$clientTotalPayment)*100;

	}

	return $SubTotalJobExpensesPercentage;

}



/*

@Method:-getMiscellaneousPaymentPercentage();

@Creation date:-7-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating MiscellaneousPaymentPercentage

*/

$MiscellaneousPaymentPercentage=0;

function getMiscellaneousPaymentPercentage($jobDetail,$commissionType){

	$MiscellaneousPaymentTotal=getMiscellaneousPayment($jobDetail);

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	if($clientTotalPayment!='0' && $MiscellaneousPaymentTotal!="0") { 

		$MiscellaneousPaymentPercentage=($MiscellaneousPaymentTotal/$clientTotalPayment)*100; 

	}

	return $MiscellaneousPaymentPercentage;

}



/*

@Method:-getMaterialPercentage();

@Creation date:-7-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating MaterialPercentage

*/

$MaterialPercentage=0;

function getMaterialPercentage($jobDetail,$commissionType){

	$VendorTotalPayment=getVendorPayment($jobDetail);

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	if($clientTotalPayment!='0' && $VendorTotalPayment!="0") { 

		$MaterialPercentage=($VendorTotalPayment/$clientTotalPayment)*100; 

	}

	return $MaterialPercentage;

}



/*

@Method:-getLaborPercentage();

@Creation date:-7-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating LaborPercentage

*/

$LaborPercentage=0;

function getLaborPercentage($jobDetail,$commissionType){

	$SubContractorTotalPayment=getsubcontractorPayment($jobDetail);

	$clientTotalPayment=($commissionType=='Actual')?getClientPayment($jobDetail):$jobDetail[0]['ContractAmount'];

	if($clientTotalPayment!='0' && $SubContractorTotalPayment!="0") { 

		$LaborPercentage=($SubContractorTotalPayment/$clientTotalPayment)*100; 

	}

	return $LaborPercentage;

}



/*

@Method:-getContractBalance();

@Creation date:-7-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating ContractBalance

*/

$ContractBalancePayments=0;

function getContractBalance($jobDetail,$commissionType){

	$clientTotalPayment=getClientPayment($jobDetail);

	$ContractAmount=$jobDetail[0]['ContractAmount'];

	if($ContractBalance>0){

		$ContractBalance = $ContractBalance;

	} else {

		$ContractBalance =  '0.00';

	}

	$ContractBalancePayments=($ContractAmount - $clientTotalPayment);

	return $ContractBalancePayments;

}



/*

@Method:-getContractBalancePercentage();

@Creation date:-7-july-2016

@params:-$jobDetail

@Description:-This method is used for calculating ContractBalancePercentage

*/

$ContractBalanceDifference=0;

function getContractBalancePercentage($jobDetail){

	$Collected=getClientPaymentPercentage($jobDetail);

	if($Collected!="0") { 

		$ContractBalanceDifference = 100-$Collected;

	}

	return $ContractBalanceDifference;

}



/*

@Method:-SalesRepSettingsData();

@Creation date:-12-july-2016

@params:-$jobDetail

@Description:-This method is used for getting all sales payments settings

*/

$SalesRepSettingsDataPayments=0;

function SalesRepSettingsData($jobDetail){

	$ci=get_instance();

	$ci->load->model('jobmodel','JobModel');

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$JobBaseID=$jobDetail[0]['JobBaseID'];

	$SalesRepSettingsDataPayments=$ci->JobModel->getjobAssignedPersonList($JobBaseID);

	return $SalesRepSettingsDataPayments;

}



/*

@Method:-getPaymentSettingsalesRep();

@Creation date:-12-july-2016

@params:-$personId

@Description:-This method is used for getting payment settings for person id

*/

$PaymentSettingsalesRep=0;

function getPaymentSettingsalesRep($assignId,$personId){

	$ci=get_instance();

	$ci->load->model('jobmodel','JobModel');

	$PaymentSettingsalesRep=$ci->JobModel->getSalesRepPaymentSettings($assignId);

	if(!isset($PaymentSettingsalesRep->paymentSettingsID)){

		$PaymentSettingsalesRep=$ci->JobModel->getSalesRepPaymentSettingsPerson($personId);

	}

	return $PaymentSettingsalesRep;

}



/*

@Method:-calculateCommissionSalesRep();

@Creation date:-12-july-2016

@params:-$jobDetail,$commissionType,$paymentSettings

@Description:-This method is used for getting commission for single sales rep

*/

$calculateCommissionSalesRep=0;

function calculateCommissionSalesRep($jobDetail='',$commissionType='',$paymentSettings=''){

	$clientTotalPayment=getClientPayment($jobDetail);

	$GrossJobProfit=getGrossJobProfit($jobDetail,$commissionType);

	$ContractAmount=$jobDetail[0]['ContractAmount'];

	$EstimateAmount=getEstimatedJobProfit($jobDetail);

	

	if($paymentSettings->PersonID || $paymentSettings->ID){ 

	$jobDetailPayment=getPaymentSettingsalesRep($paymentSettings->ID,$paymentSettings->PersonID); 

	}

	$CommissionOnProfitPercent=$jobDetailPayment->CommissionOnProfit;

	$CommissionOnGrossPercent=$jobDetailPayment->CommissionOnGross;

	$FlatCommOnGross=$jobDetailPayment->FlatCommOnGross;

	

	if($EstimateAmount){

		$EstimatedJobProfit=$ContractAmount-$EstimateAmount;

	}

	if($commissionType=='Actual'){

		$CommissionOnGross=$clientTotalPayment*$CommissionOnGrossPercent;

		$CommissionOnProfit=$GrossJobProfit *$CommissionOnProfitPercent;

		

	}else if($commissionType=='Estimate'){

		$CommissionOnGross=$ContractAmount*$CommissionOnGrossPercent;

		if($EstimatedJobProfit==0){ $EstimatedJobProfit=$GrossJobProfit; }

		$CommissionOnProfit=$EstimatedJobProfit *$CommissionOnProfitPercent;

	}

	

	if($CommissionOnProfit<0){

		$CommissionOnProfit=0;

	}

	

	//$calculateCommissionSalesRep =  	((($jobDetailPayment->CommissionOnProfit+$jobDetailPayment->CommissionOnGross )* $GrossJobProfit)/100)+$jobDetailPayment->FlatCommOnGross;

	///$calculateCommissionSalesRep =  	((($jobDetailPayment->CommissionOnProfit+$jobDetailPayment->CommissionOnGross )* $clientTotalPayment)/100)+$jobDetailPayment->FlatCommOnGross;

	

	//pr($jobDetail);

/* if($jobDetail[0]["JobNumber"]=='122'){

echo getTotalJobExpenses($jobDetail,$commissionType);

	echo 'CommissionOnProfit='.$jobDetail[0]["CommissionOnProfit"].'<br />';

	echo '$GrossJobProfit='.$GrossJobProfit.'<br />';

	echo 'CommissionOnGross='.$jobDetail[0]["CommissionOnGross"].'<br />';

	echo '$clientTotalPayment='.$clientTotalPayment.'<br />';

	echo 'FlatCommOnGross='.$jobDetail[0]["FlatCommOnGross"].'<br />'; 

	echo '($jobDetail[0]["CommissionOnProfit"]*$GrossJobProfit)'.($jobDetail[0]["CommissionOnProfit"]*$GrossJobProfit).'<br /> <br />';

	echo '($jobDetail[0]["CommissionOnGross"] * $clientTotalPayment)'.($jobDetail[0]["CommissionOnGross"] * $clientTotalPayment).'<br /> <br />';

	

	echo $calculateCommissionSalesRep =  	((($jobDetail[0]["CommissionOnProfit"]*$GrossJobProfit)+($jobDetail[0]["CommissionOnGross"] * $clientTotalPayment))/100)+$jobDetail[0]["FlatCommOnGross"].'<br /> <br />';

	} */

	//$calculateCommissionSalesRep =  	((($jobDetailPayment->CommissionOnProfit*$GrossJobProfit)+($jobDetailPayment->CommissionOnGross * $clientTotalPayment))/100)+$jobDetailPayment->FlatCommOnGross;



	//echo '<br />';

	//$TotalRepCommission =  	((($JobRecord[0]['CommissionOnProfit'] * $GrossJobProfit)+($JobRecord[0]['CommissionOnGross'] * $ClientTotalPayment))/100)+$JobRecord[0]['FlatCommOnGross'];

	

	//$calculateCommissionSalesRep=(($CommissionOnProfit + $CommissionOnGross)/100) + ($FlatCommOnGross);

    /*Removed it on 09-01-2020*/

	//$calculateCommissionSalesRep =  	((($jobDetail[0]["CommissionOnProfit"]*$GrossJobProfit)+($jobDetail[0]["CommissionOnGross"] * $clientTotalPayment))/100)+$jobDetail[0]["FlatCommOnGross"];

    /*Added on 09-01-2020*/
	if($GrossJobProfit >= 0) {

		   $CommissionOnProfit = (($jobDetail[0]['CommissionOnProfit']*$GrossJobProfit)/100);
	}else{
		  $CommissionOnProfit = 0.00;
	}
		$CommissionOnGross = (($jobDetail[0]['CommissionOnGross']*$ContractAmount)/100);
		$FlatCommission = $jobDetail[0]['FlatCommOnGross'];


	    $calculateCommissionSalesRep = $CommissionOnProfit+$CommissionOnGross+$FlatCommission;	

	return $calculateCommissionSalesRep;

}



/*

@Method:-calculateTotalCommissionSalesRep();

@Creation date:-12-july-2016

@params:-$jobDetail,$commissionType

@Description:-This method is used for getting commission for single sales rep

*/

$TotalCommissionSalesRep=0;

function calculateTotalCommissionSalesRep($jobDetail,$commissionType){

	$ci=get_instance();

	$ci->load->model('jobmodel','JobModel');

	if(!is_array($jobDetail)){ $jobDetail=$ci->JobModel->getJob($jobDetail); }

	$allSalesRepPayments = SalesRepSettingsData($jobDetail);

	$TotalCommissionSalesRep += calculateCommissionSalesRep($jobDetail,$commissionType);

	/* if($allSalesRepPayments){

		

		foreach($allSalesRepPayments as $salesRep){

			$TotalCommissionSalesRep+=calculateCommissionSalesRep($jobDetail,$commissionType,$salesRep);

		}

	} */



	return $TotalCommissionSalesRep;

}

/*

@Method:-getjobAssignedPersonListHtml();

@Creation date:-11-july-2016

@params:-$jobCrewList

@Description:-This method is used for generating $crew list html

*/

function getjobAssignedPersonListHtml($jobCrewList){

	$jobCrewListHtml='';

	if(isset($jobCrewList) && $jobCrewList!="") {

		foreach($jobCrewList as $jobCrew) { 

			$jobCrewListHtml.='<tr><td width="15%">'.$jobCrew->PersonName.'</td><td width="15%">'.$jobCrew->companyRoleName.'</td><td width="15%"><a class="" title="Edit Crew" href="javascript:void(0)" onclick="edit_crew(`'.$jobCrew->ID.'`);"><span class="fa fa-edit table_ico yellow_ico"></span></a> <a title="Remove From Job"  class="" href="javascript:void(0)" onclick="delete_crew(`'.$jobCrew->ID.'`);"><span class="fa fa-close table_ico red_ico"></span></a></td><td></td></tr>';

		}

	} else {

		$jobCrewListHtml='<tr class="no_data_found"><td colspan="3" class="text-center"><a class="addAction" title="Add Crew" href="javascript:void(0)" onclick="new_crew(this);"> <i class="fa fa-plus addAction"></i> Add your first Crew</a></td><td></td></tr>';

	}

	return $jobCrewListHtml;

}

?>