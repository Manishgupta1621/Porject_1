<?php 

	
	if(!empty($getAssignedPerson)){
		foreach($getAssignedPerson as $assignedPerson){
			if($assignedPerson['RoleID']==COMPANY_ROLE_SALEPERSON){
				$assignSales=$assignedPerson;
			}else if($assignedPerson['RoleID']=COMPANY_ROLE_INSURANCEADJUSTER){
				$assignAdjustor=$assignedPerson;
			}
		}
	}
	

$ClientTotalPayment = 0;
$VendorTotalPayment = 0;
$SubContractorTotalPayment = 0;
$ManagerTotalPayment = 0;
$SalespersonTotalPayment = 0;
if(isset($ClientPayment) && $ClientPayment!="") {
	foreach($ClientPayment as $payment) {
		//$ClientTotalPayment+=$payment['Amount'];
		if($payment["TransactionTypeId"]==10){
			$ClientTotalPayment-=$payment['Amount'];
		}else{
			$ClientTotalPayment+=$payment['Amount'];
		}
	}
}
if(isset($VendorPayment) && $VendorPayment!="") {
	foreach($VendorPayment as $payment) {
		//$VendorTotalPayment+=$payment['Amount'];
		if($payment["TransactionTypeId"]==10){
			$VendorTotalPayment-=$payment['Amount'];
		}else{
			$VendorTotalPayment+=$payment['Amount'];
		}
	}
}
if(isset($SubContractorPayment) && $SubContractorPayment!="") {
	foreach($SubContractorPayment as $payment) {
		//$SubContractorTotalPayment+=$payment['Amount'];	
		if($payment["TransactionTypeId"]==10){
			$SubContractorTotalPayment-=$payment['Amount'];
		}else{
			$SubContractorTotalPayment+=$payment['Amount'];
		}
	}
}
if(isset($ManagerPayment) && $ManagerPayment!="") {
	foreach($ManagerPayment as $payment) {
		//$ManagerTotalPayment+=$payment['Amount'];
		if($payment["TransactionTypeId"]==10){
			$ManagerTotalPayment-=$payment['Amount'];
		}else{
			$ManagerTotalPayment+=$payment['Amount'];
		}
	}
}
if(isset($SalesRepPayment) && $SalesRepPayment!="") {
	foreach($SalesRepPayment as $payment) {
		//$SalespersonTotalPayment+=$payment['Amount'];
		if($payment["TransactionTypeId"]==10){
			$SalespersonTotalPayment-=$payment['Amount'];
		}else{
			$SalespersonTotalPayment+=$payment['Amount'];
		}
	}
}
$MaterialPercentage = 0;
$LaborPercentage = 0;
$PermitPercentage = 0;
$officeCostPercentage = 0;
$TotalJobExpensesPercentage = 0;
$GrossJobProfitPercentage = 0;
$ManagementCommissionPercentage = 0;
$TotalRepCommissionPercentage = 0;
$AvailableDrawAmountnPercentage = 0;
$CommissionBalanceDueRepPercentage = 0;
?>
<?php /*<link rel="stylesheet" href="http://code.jquery.com/ui/1.11.0/themes/smoothness/jquery-ui.css">*/ ?>
<style type="text/css"> @import url("../../themes/default/assets/css/jobprintview.css"); </style>
<?php include('jobJS.php');?>
<script type='text/javascript'>
function printJob(){
	window.print();
	//window.close();	
}
function CloseJob(){	
	window.close();	
}
  </script>
  <div class="no-print">
  	<div class="col-md-25"> <a class="redbtn widebtn btn btn-primary btn-xs pull-left marginbtomnone " onclick="printJob();" >Print</a></div>
<div class="col-md-25"> <a class="blackbtn widebtn btn btn-primary btn-xs pull-left marginbtomnone " onclick="CloseJob();" >Close!</a></div>
  </div>
<div class="jobprintview">
<div id="vendorpage" class="container">
	<div class="row">	
	  <div class="border-outer-table viewjobsales">
	   <div style="text-align:left;">
       
	   <?php 
	  // pr($LocationCompanyData);
	   if($CompanyData->Logo!="" && $CompanyData->Logo!=NULL && file_exists(SITE_DOCUMENT_ROOT."assets/Locations/".$CompanyData->ID."/".$CompanyData->Logo)){
		  $companyLogoPath = base_url().'assets/Locations/'.$CompanyData->ID."/".$CompanyData->Logo;
		}else {
		  $companyLogoPath =  '';//base_url().'themes/default/assets/images/jobcap-report.jpg';
		} ?>
						<div style=" width:100%; float:left;">
						<span style="float:left; vertical-align;top; width:auto">
						<?php if($companyLogoPath!=''){ ?>
                        <img  id="location_image_upload_preview" src="<?php echo $companyLogoPath;?>" style="float:left; margin-top:-30px;width:auto;height:90px;" />
						<?php }else{
						
						}?>
						</span>
						 <span style="float:left; vertical-align;top; width:auto" >
						<?php
						//pr($LocationCompanyData);
						  if(!empty($LocationCompanyData)){
                                 $j=1;
                                 $countnumadd='';

                                     foreach($LocationCompanyData as $comp_add){

                                 //echo '<pre>';print_r($comp_add);?>

                   
                      <br />

                      <span><?php echo $comp_add['AddressLine1'] ?></span><br />

                      <span><?php echo $comp_add['City'] ?></span>

                      <span><?php echo $comp_add['State'] ?></span>

                      <span><?php echo $comp_add['Zip'] ?></span>

                      <div class="clear"></div>

                    

                    <?php 
					$countnumadd = $j;
                                 $j++; } $countnumadd = $countnumadd+1; } 
								 ?></span></div>
						
<h4 style="margin-bottom: 12px;"><?php echo $JobRecord[0]['ClientName'] ?> - Job #&nbsp;<?php echo $JobPreset.'-'.$JobNumber;?> - 
		<?php if(check_privileges('Job-Status')==true){ ?>
		Status: <?php echo $JobRecord[0]['JobStatusName'];?>
       
		<?php }
		//print_r($JobRecord);
        if( $JobRecord[0]['JobStatusName'] == 'Capped' ){ echo ' on '. mdate($this->config->item('dateFormatString'),strtotime($JobRecord[0]['CapDate'])) ;}?>
</h4></div>
<?php 
$totalrows = 3;
?>

<div class="col-md-99" style="border:1px solid #000">
<table class="table zredstyle job_info_tbl" style="border:1px solid #ccc">
  <tr>
  <th align="center" width="33%" style="padding:0; style:33%; border-right:1px solid #e0e0e0">Job Info</th> 
  <th align="center" style="padding:0; border-right:1px solid #e0e0e0">Rep Info</th>
  <th align="center" style="padding:0;">Insurance Info</th>  </tr>
  <tr>
  <td style="padding:0; border-right:1px solid #e0e0e0">
  <table style="width:100%"><tr><td ><?php 
  ///print_r($JobAddressData);
  $addline1 = $JobAddressData['AddressLine1']!=''?$JobAddressData['AddressLine1']:$clientData["AddressLine1"] ; 
  $addline1 .= $JobAddressData['AddressLine2']!=''?$JobAddressData['AddressLine2']:$clientData["AddressLine2"]; 
  if($addline1!=''){
  echo substr($addline1,0,25); 
  }else{
  echo '&nbsp;';
  }
  ?> </td></tr></table>
  <table style="width:100%"><tr><td >
  <?php  
  
  $jobcity = $JobAddressData['City']!=''?$JobAddressData['City']:$clientData["City"] ;
  echo substr($jobcity,0,13);
  if(strlen($jobcity)>13){
  echo '...';
  }
  
  if($jobcity!=''){
	echo  ', ';
  }else{ echo '&nbsp;'; }
  
  echo  ($JobAddressData['State']!=''?$JobAddressData['State']:$clientData["State"]) . ' ' . ($JobAddressData['Zip']!=''?$JobAddressData['Zip']:$clientData["Zip"]); ?>
  </td></tr></table>
 
   <?php
  //var_dump(getClientAllPhoneNumbers($JobRecord[0]['ClientID']));
$clientPhones = getClientAllPhoneNumbers($JobRecord[0]['ClientID']);
                     if(isset($clientPhones) ) {
                      foreach($clientPhones as $phone){ 
						if(isset($phone['Number']) && $phone['Number']!=''){
							switch ($phone['PhoneType'])
								{
								case 'Home':  $clientPhone['home'] = "(".$phone['AreaCode'].") ".$phone['Number'] ; break;
								case 'Cell':  $clientPhone['cell'] = "(".$phone['AreaCode'].") ".$phone['Number'] ; break;                      		
								}
							}
                      	}  
                     }
                     
                     ?>

  <?php if(isset($clientPhone['home'])){  $totalrows--;?>
	 <table style="width:100%"><tr><td >Home: <?php echo (isset($clientPhone['home']) ? $clientPhone['home'] : ''); ?></td></tr></table>
	 <?php } ?>
  
  	<?php if(isset($clientPhone['cell'])){ $totalrows--;?>
	 <table style="width:100%"><tr><td >Cell: <?php echo (isset($clientPhone['cell']) ? $clientPhone['cell'] : '');?></td></tr></table>
	 <?php }?>
  
   <?php if($JobRecord[0]['ClientEmail']){ $totalrows--;?>
	 <table style="width:100%"><tr><td >Email: <a href="mailto:<?php echo $JobRecord[0]['ClientEmail'];?>" style="text-decoration:underline;"><?php  echo $JobRecord[0]['ClientEmail'];?></a></td></tr></table>
	<?php } 
	for($tr=1;$tr<=$totalrows;$tr++){
	echo '<table style="width:100%"><tr><td >&nbsp;</td></tr></table>';
	
	}
	$totalrows = 5;
	?>
  
  </td>
  
  <td style="padding:0; border-right:1px solid #e0e0e0">
  <?php if(isset($assignSales['PersonName']) && $assignSales['PersonName']!='' ){ $totalrows--;?>
   <table style="width:100%"><tr><td >Rep:<?php  echo substr($assignSales['PersonName'],0,16).''; //echo $JobRecord[0]['SalePersonName'];?></td></tr></table><?php } ?>
	<?php 
	if(isset($JobRecord[0]['OverheadCosts']) && $JobRecord[0]['OverheadCosts']>0){$totalrows--;
	?>
	<table style="width:100%"><tr><td >Overhead: <?php echo $JobRecord[0]['OverheadCosts'];?>%</td></tr></table><?php } ?>
	<?php 
	if(isset($JobRecord[0]['CommissionOnGross']) && $JobRecord[0]['CommissionOnGross']>0){$totalrows--;
	?>		
	<table style="width:100%"><tr><td >% of Gross: <?php echo $JobRecord[0]['CommissionOnGross'];?>%</td></tr></table><?php } ?>
	<?php 
	if(isset($JobRecord[0]['CommissionOnProfit']) && $JobRecord[0]['CommissionOnProfit']>0){$totalrows--;
	?>	
	<table style="width:100%"><tr><td >% of Profit: <?php echo $JobRecord[0]['CommissionOnProfit'];?>%</td></tr></table><?php } 
	
	for($tr=1;$tr<=$totalrows;$tr++){
	echo '<table style="width:100%"><tr><td >&nbsp;</td></tr></table>';
	}
	
	?>	
	
  </td>
   <td style="padding:0;">
   
   
<?php 
$totalrows=5;
 if($JobRecord[0]['ClaimNumber']!="") { $totalrows--;?>
<table style="width:100%"><tr><td >Claim #: <?php  echo $JobRecord[0]['ClaimNumber'];?></td></tr></table>
<?php } 
 if(!empty($getAssignedPerson)) { 
  //pr($getAssignedPerson);
	foreach($getAssignedPerson as $assign) {
		if($assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER && $assign["PersonName"]!='' ) {$totalrows--;
		echo '<table style="width:100%"><tr><td >Adjuster: '.$assign["PersonName"].'</td></tr></table>';
		}
	}
 } 
 if(!empty($getAssignedPerson)) { 
   foreach($getAssignedPerson as $assign) {
	if($assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER && $assign["InsuranceCompanyName"]!='' ) {$totalrows--;
		echo '<table style="width:100%"><tr><td >Carrier: '.$assign["InsuranceCompanyName"].'</td></tr></table>';
		}
	}
 } 

$AdjustorPhones = getPersonPhoneNumbers($JobRecord[0]['AdjustorPersonID']);
if(isset($AdjustorPhones) && !empty($AdjustorPhones)) { $totalrows--;
?>
<table style="width:100%"><tr><td >Phone: <?php
      $homeCount = 0;     
      foreach($AdjustorPhones as $phone){      
          echo $phone['AreaCode']."-".$phone['Number'] ."<br>";     
          $homeCount++;
      }
       if($homeCount==0){
        echo "<br>";     
      } ?></td></tr></table>
<?php }

for($tr=1;$tr<=$totalrows;$tr++){
	echo '<table style="width:100%"><tr><td >&nbsp;</td></tr></table>';
	}

 ?>
    </td>
   </tr>
  </table>
</div>	

 </div>
 
</div>

<div class="col-md-50">
<table class="table">
	 <tr>
   <th colspan="3" style="border-top:0!important; padding-top:0!important;">Job Income</th>
 </tr>
	<tr> 
<td width="50%">Contract Amount:</td>
<td width="25%" align="right">$<?php if($JobRecord[0]['ContractAmount']!=Null) {  echo number_format ( $JobRecord[0]['ContractAmount'],2); }?></td>
<td width="25%" align="right">100.00%</td>
	</tr>
	<tr>
<td width="50%">Client Payments:</td>
<td width="25%" align="right">$<?php echo number_format ($ClientTotalPayment,2);?></td>
<td width="25%" align="right">
<?php
$Collected = 0;
if($ClientTotalPayment!="0") {
 $Collected = ($ClientTotalPayment/$JobRecord[0]['ContractAmount'])*100;
	echo ($JobRecord[0]['ContractAmount']!=Null && $JobRecord[0]['ContractAmount']!=0)?number_format($Collected,2):'100.00';
}else {
	echo ($JobRecord[0]['ContractAmount']!=Null && $JobRecord[0]['ContractAmount']!=0)?'0.00':'100.00';;	
}?>%</td>
		</tr>
		<tr>
<td width="50%">Contract Balance:</td>
<td width="25%" align="right">$<?php 
  $ContractBalance = ($JobRecord[0]['ContractAmount'] - $ClientTotalPayment);
   if($ContractBalance <= 0.0001 && $ContractBalance >= -0.0001) {
       echo number_format (abs($ContractBalance), 2);
   } else {
       echo number_format ($ContractBalance, 2);
   }
 /*  if($ContractBalance>0){
  echo number_format ($ContractBalance, 2);
  } else {
	  echo '0.00';
  } */?></td>
  <td width="25%" align="right">
  <?php if($Collected!="0") {
		$diff = 100-$Collected;
		 if($diff>0){
		  echo  ($JobRecord[0]['ContractAmount']!=Null && $JobRecord[0]['ContractAmount']!=0)?round ($diff,2):'100.00';
		 }else {
			 echo ($JobRecord[0]['ContractAmount']!=Null && $JobRecord[0]['ContractAmount']!=0)?'0.00':'100.00';
		}
		}else{echo ($JobRecord[0]['ContractAmount']!=Null && $JobRecord[0]['ContractAmount']!=0)?'0.00':'100.00';}?>%</td>
		</tr>
	</table>
	<table class="table">
 <tr>
   <th colspan="3">Job Expenses</th>
 </tr> 
<tr>

<td width="50%">Labor Total:</span><br/>Material Total:</span><br/>Other Total:</span></td>
<td width="25%" align="right">
$<?php if($SubContractorTotalPayment!="0") { echo number_format ( $SubContractorTotalPayment,2);}else { echo '0.00';} ?><br/>
$<?php if($VendorTotalPayment!="0") { echo number_format ($VendorTotalPayment,2);}else { echo '0.00';} ?><br/>
$<?php if($MiscellaneousPaymentTotal!="0") { echo number_format ($MiscellaneousPaymentTotal,2);}else { echo '0.00';} ?>
</td>
<td width="25%" align="right"><?php   if($ClientTotalPayment!='0' && $SubContractorTotalPayment!="0") { $LaborPercentage = ($SubContractorTotalPayment/$ClientTotalPayment)*100; }
echo number_format($LaborPercentage,2); ?>%<br/>
<?php  if($ClientTotalPayment!='0' && $VendorTotalPayment!="0") {  $MaterialPercentage = ($VendorTotalPayment/$ClientTotalPayment)*100; }
echo number_format($MaterialPercentage,2); ?>% <br/>
<?php  if($ClientTotalPayment!='0' && $MiscellaneousPaymentTotal!="0") { $MiscPercentage = ($MiscellaneousPaymentTotal/$ClientTotalPayment)*100; }
echo number_format($MiscPercentage,2); ?>%
</td>
</tr>
		<tr>
<td width="50%"></td>
<td width="25%" align="right"></td>
<td width="25%" align="right"></td>
		</tr>
		<tr>
<td width="50%">Subtotal: <br/>Overhead:</span></td>
<td width="25%" align="right">
<?php 	$officeCost = 0; 
$TotalJobExpenses =  $VendorTotalPayment + $SubContractorTotalPayment + $JobRecord[0]['Permit'] ; echo '$'.number_format($TotalJobExpenses,2) . '<br/>';

		if($ClientTotalPayment!="0") { $officeCost = ($ClientTotalPayment * ($JobRecord[0]['OverheadCosts'] + $JobRecord[0]['GrossLeadCostPercentage'])/100) + $JobRecord[0]['FixedLeadCost']; echo '$'.number_format($officeCost,2); }else { echo '0.00'; }?>
</td>
<td width="25%" align="right">
<?php  if($ClientTotalPayment!='0' && $TotalJobExpenses!="0") {  $TotalJobExpensesPercentage = ($TotalJobExpenses/$ClientTotalPayment)*100; } echo number_format($TotalJobExpensesPercentage,2); ?>%<br/>
<?php if($ClientTotalPayment!='0' && $officeCost!="0") { $officeCostPercentage = ($officeCost/$ClientTotalPayment)*100; } echo number_format($officeCostPercentage,2); ?>%
</td>
		</tr>
		<tr class="strong_top_border">
<td width="50%">Total Job Cost:</td>
<td width="25%" align="right">$<?php 
 $TotalJobExpenses =  $VendorTotalPayment + $SubContractorTotalPayment + $JobRecord[0]['Permit'] + $officeCost;
echo number_format($TotalJobExpenses,2);
?>  </td>
<td width="25%" align="right"><?php  if($ClientTotalPayment!='0' && $TotalJobExpenses!="0") {  $TotalJobExpensesPercentage = ($TotalJobExpenses/$ClientTotalPayment)*100; }
echo number_format($TotalJobExpensesPercentage,2);
?>%</td>
</tr>
 <tr>
   <th colspan="3">Job Profits</th>
 </tr>
 <tr>
<td width="50%">
Client Payments:<br/>
- Job Expenses:<br/>
- Overhead:
</td>
<td width="25%" align="right">
$<?php echo number_format ($ClientTotalPayment,2);?><br/> 
$<?php echo number_format($JobExpenses = ($VendorTotalPayment + $SubContractorTotalPayment + $JobRecord[0]['Permit']),2); ?><br/>
$<?php echo number_format($officeCost,2); ?><br/>
</td>

<td width="25%" align="right">
<?php if($ClientTotalPayment!="0") echo number_format((($ClientTotalPayment/$ClientTotalPayment)*100), 2); else echo '0.00'; ?>%<br/>
<?php if($JobExpenses!="0") echo number_format((($JobExpenses/$ClientTotalPayment)*100), 2); else echo '0.00'; ?>%<br/>
<?php if($officeCost!="0") echo number_format((($officeCost/$ClientTotalPayment)*100), 2); else echo '0.00'; ?>%<br/>
</td>td>
</tr>

<tr class="strong_top_border">
<td width="50%" >Gross Job Profit:</td>
<td width="25%" align="right">$<?php 
$GrossJobProfit = 0;
if($ClientTotalPayment!=0)  { $GrossJobProfit =  $ClientTotalPayment-$TotalJobExpenses;  echo number_format ($GrossJobProfit,2); } else { echo '0.00';} ?></td>

<td width="25%" align="right">
	<?php   
		if($ClientTotalPayment!='0') { $GrossJobProfitPercentage = ($GrossJobProfit/$ClientTotalPayment)*100; }
		echo number_format($GrossJobProfitPercentage,2);
	?>%</td>
</tr>
</table>	
</div>
<div class="col-md-50">
<?php if(check_privileges('view-rep-commission')==true) { ?> 
	<table class="table " style="" >
	<tbody>
 <tr>
   <th colspan="3" style="border-top:0!important; padding-top:0!important;">Rep Commissions</th>
 </tr>
<tr>
<td width="49%" style="">Rep Comm. Earned:</td>
<td width="26%" align="right">$<?php   $TotalRepCommission = 0;
if($ClientTotalPayment!=0) {
//$TotalRepCommission =  	($GrossJobProfit *$JobRecord[0]['CommissionOnProfit'] + $ClientTotalPayment * $JobRecord[0]['CommissionOnGross'])/100;
//$TotalRepCommission =  ((($JobRecord[0]['CommissionOnProfit']+$JobRecord[0]['CommissionOnGross'] )*$GrossJobProfit  /* $GrossJobProfit*/)/100)+$JobRecord[0]['FlatCommOnGross'];
$TotalRepCommission =  	((($JobRecord[0]['CommissionOnProfit'] * $GrossJobProfit)+($JobRecord[0]['CommissionOnGross'] * $ClientTotalPayment))/100)+$JobRecord[0]['FlatCommOnGross'];
echo number_format($TotalRepCommission,2);
}else {
	echo '0.00';
}
?>
</td>
<td width="25%" align="right"><?php   if($ClientTotalPayment!='0') { $TotalRepCommissionPercentage = ($TotalRepCommission/$ClientTotalPayment)*100; }
	echo number_format($TotalRepCommissionPercentage,2);
	?>%</td>
		</tr>
		<tr>
		<td width="50%">Job Comm. Paid:</span></td>
<td width="25%" align="right">
<?php   $CommissionPaid = 0;
if($SalespersonTotalPayment!=0) {
$CommissionPaid =  	($SalespersonTotalPayment);
echo '$'.number_format($CommissionPaid,2);
}else {
	echo '$0.00';
}
?>
</td>
<td width="25%" align="right"><?php   if($ClientTotalPayment!='0') { $TotalRepCommissionPercentage = ($CommissionPaid/$ClientTotalPayment)*100; }

	echo number_format($TotalRepCommissionPercentage,2);

	?>%
</td>
		</tr>
		<tr class="strong_top_border">
<td width="50%">Comm. Balance:</td>
<td width="25%" align="right" >$<?php
     $CommissionBalanceDueRep = 0;
		  $CommissionBalanceDueRep =  $TotalRepCommission-$SalespersonTotalPayment;
		    if($ContractBalance <= 0.0001 && $ContractBalance >= -0.0001) {
			    echo number_format(abs($CommissionBalanceDueRep),2);
		    } else {
		        echo number_format($CommissionBalanceDueRep,2);
		    }

     ?> </td>
  <td width="25%" align="right" ><?php  
  if($ClientTotalPayment!='0') {  $CommissionBalanceDueRepPercentage = ($CommissionBalanceDueRep/$ClientTotalPayment)*100; }
  if($CommissionBalanceDueRepPercentage > 0) {
     echo number_format($CommissionBalanceDueRepPercentage,2);
  } else { echo '0.00';}
      ?>%</td>
		</tr>
	<tr>
<td width="50%">Draw Available:</td>
<td width="25%" align="right">$<?php if($SalespersonTotalPayment > ((($ClientTotalPayment * $JobRecord[0]['DrawOnClientPayments']) + ($JobRecord[0]['ContractAmount'] * $JobRecord[0]['DrawOnContractAmount']))/100)) {
	$AvailableDrawAmount = '';
	echo '0.00';
}else {
	//($JobRecord[0]['ContractAmount'] + 	$JobRecord[0]['DrawOnContractAmount']
	echo '';
	if($AvailableDrawAmount >= $CommissionBalanceDueRep) {
	   echo  number_format ($AvailableDrawAmount = $CommissionBalanceDueRep,2);
	} else {
	echo  number_format ($AvailableDrawAmount = ((($ClientTotalPayment * $JobRecord[0]['DrawOnClientPayments']) + ($JobRecord[0]['ContractAmount'] * $JobRecord[0]['DrawOnContractAmount']) )/100) - $SalespersonTotalPayment,2);		
	}
    
}  
?></td>
<td width="25%" align="right"><?php  if($ClientTotalPayment!='0') {  $AvailableDrawAmountnPercentage = ($AvailableDrawAmount/$ClientTotalPayment)*100; }
	echo number_format($AvailableDrawAmountnPercentage,2);
	?>%</td>
		</tr>
</table>
<?php } ?>
<?php if(check_privileges('job-owner-view')==true) { ?>
	<table class="table">
<tr><th colspan="3">Owner View</th></tr>

<tr>
<td width="50%">Client Payments:</td>
<td width="25%" align="right"><?php $GrossJobProfit = 0;
if($ClientTotalPayment!=0)  { $GrossJobProfit =  $ClientTotalPayment-$TotalJobExpenses; 
echo "$". number_format ($ClientTotalPayment,2); } else { echo '$0.00';}?>

</td>
<td width="25%" align="right"><?php   if($ClientTotalPayment!='0') { $GrossJobProfitPercentage = ($GrossJobProfit/$ClientTotalPayment)*100; }
echo number_format($Collected,2);?>%</td>
</tr>

<tr>
<td width="50%"></td>
<td width="25%" align="right">

</td>
<td width="25%" align="right">

</td>
</tr>
<tr>
<td width="50%"> - Material Total:</span><br/>- Labor Total:</td>
<td width="25%" align="right">
<?php 
//$CompanyShareProfit = $GrossJobProfit - $TotalJobCommissions;
echo  "$". number_format($VendorTotalPayment,2);		
?><br/><?php 	$officeCost = 0; 
if($ClientTotalPayment!="0") {
$CompanyOverhead = ($ClientTotalPayment * ($JobRecord[0]['OverheadCosts'] + $JobRecord[0]['GrossLeadCostPercentage'])/100) + $JobRecord[0]['FixedLeadCost'];
echo "$". number_format($SubContractorTotalPayment,2);
}else {
echo '$0.00';
}


?>
</td>
<td width="25%" align="right"><?php   if($ClientTotalPayment!='0') { $CompanyShareProfitPercentage = ($CompanyShareProfit/$ClientTotalPayment)*100; }
	echo number_format($MaterialPercentage,2);
	?>%
	<br/><?php
$CompanyOverheadPercentage = '0.00';
if($ClientTotalPayment!='0' && $CompanyOverhead!="0") { $CompanyOverheadPercentage = ($CompanyOverhead/$ClientTotalPayment)*100; }
	echo number_format($LaborPercentage,2);
	?>%
</td>
</tr>

<tr>
<td width="50%"> - Other total:</td>
<td width="25%" align="right"> $<?php echo number_format($MiscellaneousPaymentTotal,2)?></td>
<td width="25%" align="right"> <?php echo number_format($MiscellaneousPaymentPercentage,2)?>%</td>

</tr>

<tr>
<td width="50%">- Comm. Paid:</td>
<td width="25%" align="right">
<?php
$TotalRepCommissionJob = 0;
if($CommissionPaid!=0) {
	$TotalRepCommissionJob =  	($GrossJobProfit *$JobRecord[0]['CommissionOnProfit'] + $ClientTotalPayment * $JobRecord[0]['CommissionOnGross'])/100;
	$TotalRepCommissionJob = $CommissionPaid;
	//echo number_format($TotalRepCommission,2);
} else { $TotalRepCommissionJob = '0.00'; }
	$ManagementCommissionJob = 	$GrossJobProfit * $JobRecord[0]['ManagementFee']/100;	
	$TotalJobCommissions = $TotalRepCommissionJob + $ManagementCommissionJob;
	echo  "$". number_format($TotalJobCommissions,2);
	?>
</td>
<td width="25%" align="right"><?php 

if($ClientTotalPayment!='0') { 
	$TotalCommissionPercentage = ($TotalJobCommissions/$ClientTotalPayment)*100;
	echo number_format($TotalCommissionPercentage,2);
}else{
	echo '0.00';
}	
	?>%</td>
</tr>

<tr class="strong_top_border">
<td width="50%">Total Job Profit:</td>
<td width="25%" align="right">
<?php 
$TotalCompanyJobProfit = $CompanyShareProfit + $CompanyOverhead;
echo  "$". number_format($TotalCompanyJobProfit,2);		
?>
</td>
<td width="25%" align="right"><?php   if($ClientTotalPayment!='0') { $TotalCompanyJobProfitPercentage = ($TotalCompanyJobProfit/$ClientTotalPayment)*100; }
	echo number_format($TotalCompanyJobProfitPercentage,2);
	?>%</td>
		</tr>
</table>
<?php } ?>
<hr/><p style="color: blue;text-align:center"><i>*Percentages in <u>Job Income</u> section are percent of <u>Contract Amount</u>.  All others are percent of <u>Client Payments</u> and all are rounded.</i></p><hr/>
<?php
 require ('gChart.php');
 
$jcChart = array();
$jsChart = array_pad($jsChart, 6);


$data = array( 
		'data' => $VendorTotalPayment, 
		'legend' => 'Mat: ' . '$' . number_format ($VendorTotalPayment, 2, '.', ','), 
		'label' => number_format ( $MaterialPercentage, 2) . '%',
		'color' => "ff99aa");
if ($VendorTotalPayment || true) array_push($jcChart, $data);
		
$data = array( 
		'data' => $SubContractorTotalPayment, 
		'legend' => 'Labor: ' . '$' . number_format ($SubContractorTotalPayment, 2, '.', ','), 
		'label' => number_format( $LaborPercentage, 2) . '%' , 
		'color' => "ff3344"	);
if ($SubContractorTotalPayment || true) array_push($jcChart, $data);
	
$data = array( 
		'data' => $MiscellaneousPaymentTotal, 
		'legend' => 'Misc: ' . '$' .  number_format ($MiscellaneousPaymentTotal, 2, '.', ','), 
		'label' => number_format($MiscPercentage, 2) . '%',
		'color' => "ffff00");
if ($MiscellaneousPaymentTotal || true) array_push($jcChart, $data);
		
$data = array( 
		'data' => $CommissionPaid, 
		'legend' => 'Comm: ' . '$' . number_format ($CommissionPaid, 2, '.', ','), 
		'label' => number_format($TotalRepCommissionPercentage, 2) . '%',
		'color' => "cc00cc");
if ($CommissionPaid || true) array_push($jcChart, $data);

$data = array( 
		'data' => $TotalCompanyJobProfit, 
		'legend' => 'Profit: ' . '$' . number_format ($TotalCompanyJobProfit, 2, '.', ','), 
		'label' => number_format ($TotalCompanyJobProfitPercentage, 2) . '%',
		'color' => "00cc00"
	);
if ($TotalCompanyJobProfit || true) array_push($jcChart, $data);


$pie3dChart = new gPie3DChart(700,180);
$pie3dChart->addDataSet(array($jcChart[0]['data'],$jcChart[1]['data'],$jcChart[2]['data'],$jcChart[3]['data'],$jcChart[4]['data'],$jcChart[5]['data']));
$pie3dChart->setLegend(array($jcChart[0]['legend'],$jcChart[1]['legend'],$jcChart[2]['legend'],$jcChart[3]['legend'],$jcChart[4]['legend'],$jcChart[5]['legend'],));
$pie3dChart->setLabels(array($jcChart[0]['label'],$jcChart[1]['label'],$jcChart[2]['label'],$jcChart[3]['label'],$jcChart[4]['label'],$jcChart[5]['label'],));
$pie3dChart->setColors(array($jcChart[0]['color'],$jcChart[1]['color'],$jcChart[2]['color'],$jcChart[3]['color'],$jcChart[4]['color'],$jcChart[5]['color'],));

?>
</div>

   <script type="text/javascript">

      google.charts.setOnLoadCallback(drawPie);
	  
      function drawPie() {
        var data = google.visualization.arrayToDataTable([
          ['Task', 'Hours per Day'],
          ['Work',     11],
          ['Eat',      2],
          ['Commute',  2],
          ['Watch TV', 2],
          ['Sleep',    7]
        ]);

        var options = {
          title: 'My Daily Activities',
          is3D: true,
        };

        var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
        chart.draw(data, options);
      }
    </script>
 <div id="piechart_3d" ></div>   
<div style="text-align:center"><img src="<?php //print $pie3dChart->getUrl();  ?>" /><div style="font-weight:bold;color:#FFF;font-size:21px;position:relative;margin-top:-120
px;margin-left:-100px;z-index:1000"><?php echo '$' . number_format ($ClientTotalPayment, 2, '.', ',') ;?></div></div>
<div class="clear payment-page-break" style=""></div>
<div class="payments-columns">
<div class="payments-column" style="page-break-before: always">
<?php if(check_privileges('view-client-payment')==true) { displayPayment("Client", $ClientPayment); } ?>
<?php if(check_privileges('view-material-payment')==true) { displayPayment("Material", $VendorPayment); } ?>
<?php if(check_privileges('view-labor-payment')==true) { displayPayment("Labor/Sub", $SubContractorPayment); } ?>
<?php if(check_privileges('view-miscellaneous-payment')==true) { displayPayment('Miscellaneous', $MiscellaneousPayment); } ?>
<?php if(check_privileges('view-sales-rep-payment')==true) { displayPayment("Sales Rep", $SalesRepPayment); } ?>
<?php if(check_privileges('view-manager-payment')==true && false) { displayPayment("Manager", $ManagerPayment); } ?>
		</div>
		</div>
		 <div class="notmanagepayment ">
<div class="head_mrgn col-md-50 hidden">
		 <h4 class="subtitle red">Notes</h4>
<div class="tableraper">
  <table id="NoteTable" class="table hidden">
<tbody>
<thead>
  <tr class="header">
<th>Note</th>
<th>Date Added</th>
<th>Time Added</th>
<th>Uploaded By</th>
  </tr>
</thead>
 <?php 
	 //pr($Notes);
if(isset($Notes) && $Notes!="") {
	foreach($Notes as $record) {
	?>
<tr id="Note_TR_<?php echo $record['noteID'];?>">
<td width="25%"><div id="Note_<?php echo $record['noteID'];?>"><?php echo substr($record['Note'],0,10);?>...
<input type="hidden" name="NoteValue_<?php echo $record['noteID'];?>" id="NoteValue_<?php echo $record['noteID'];?>" value="<?php echo $record['Note'];?>">
</div></td>
<td width="16%"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></td> 
<td width="16%"><?php echo  mdate('%g:%i %A',strtotime($record['CreatedAt']));?></td>
<td width="17%"><?php echo $record['Username'];?></td>
</tr>
<?php } } else {?>
<tr id="Note_TR_No_Notes">
<td colspan="3"> No Notes Found</td>
</tr>
<?php } ?>
</tbody>
</table>
  </div>
</div>
 <div class="head_mrgn">
<div class="col-md-50 hidden">
		 <h4 class="subtitle red">Documents</h4>
	<div class="tableraper">
 <table id="DocumentTable" class="table hidden">
<tbody>
	<thead>
  <tr class="header">
<th>Note</th>
<th>Date Added</th>
<th>Time Added</th>
<th>Uploaded By</th>
  </tr>
</thead>
   <?php 
if(isset($Documents) && $Documents!="") {
	foreach($Documents as $record) {
	?>
<tr id="Document_TR_<?php echo $record['DocumentID'];?>">
<td width="35%"><a href="<?php echo base_url();?>assets/Jobs/<?php echo $JobRecord[0]['JobBaseID'];?>/<?php echo $record['DocumentName'];?>" target="blank"><?php echo $record['DocumentName'];?></a></td>
<td width="15%"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></td>
<td width="15%"><?php echo  mdate('%g:%i %A',strtotime($record['CreatedAt']));?></td>
<td width="20%"><?php echo $record['Username'];?></td>
</tr>
<?php } } else {?>
<tr id="Document_TR_No_Documents">
<td colspan="3"> No Documents Found</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
  </div>
  <?php include 'note.php';?>	
<?php include 'adddocument.php';?>
<div class="col-md-100">
	<div class="col-md-90">
&nbsp;
</div>
<div class="no-print">
<div class="col-md-25">&nbsp;</div>
<div class="col-md-25"> <a class="redbtn widebtn btn btn-primary btn-xs pull-left marginbtomnone " onclick="printJob();" >Print</a></div>
<div class="col-md-25"> <a class="blackbtn widebtn btn btn-primary btn-xs pull-left marginbtomnone " onclick="CloseJob();" >Close</a></div>
<div class="col-md-25">&nbsp;</div>
</div>
</div>
	</div>
	</div>
</div>
<h2><?php //var_dump($JobRecord) ?></h2>
<?php 
/*
<h4 class="subtitle red">$paymentName</h4>
<div class="col-md-25" style="float:left">Date</div>
<div class="col-md-25" style="float:left">Check</div>
<div class="col-md-50" style="float:left">Amount</div>
hr style="clear:both;margin:0" />
<?php
$ClientPaymentTotal =0;
if(isset($ClientPayment) && $ClientPayment!="") {
foreach($ClientPayment as $record) { 
$ClientPaymentTotal+=$record['Amount'];
?>
<div class="col-md-25 data-element" style="float:left"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['Date']));?></div>
<div class="col-md-25 data-element" style="float:left"><?php echo $record['CheckNum'];?></div>
<div class="col-md-50 data-element" style="float:left;">$<?php echo number_format($record['Amount'],2);?></div>
<hr style="clear:both;margin:0;" />
<?php } } else {  ?>
<div>No Client Payments Found</div>
<?php } ?>
<div class="ztotal" style="padding-left:43%;float:left;">Total: <span class="bold">$<?php echo number_format($ClientPaymentTotal,2);?></span></div>
</div>
<div style="clear:both" />
*/
