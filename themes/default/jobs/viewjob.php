<?php //include('jobJS.php');?>

<!--  
	@Developer: Ahan
	@Method: viewjob.php
	@Params: 
	@Creation Date: 1/28/2019
	@Description: Add new estimation tab and do its related changes.
-->
<style>
	.ui-autocomplete {
	max-height: 230px;
	overflow-y: auto;
	overflow-x: hidden;
	}
</style>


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
	
?>
<div id="vendorpage" class="viewjob viewjobarea">
	<div class="container" style="margin-top:0;">
		<div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
		<div class="">
			<div class="pager_white">
				<div class="col-md-50"> </div>
				
				
				
				
				<div class="clear"></div>
				<div class="viewJobRightHeader col-sm-100 col-xs-100 col-md-50" id="dynamicJobViewLeft">
					<div class="col-md-100 col-xs-100">
						<div class="view-job-page-groupSection-1 full">
							<div class="col-sm-50 col-xs-50">
							    <!-- Removed target="top" before div class-->
								<h3 class="modified_head modified_head_first green"><span>Job Number:&nbsp;</span><a href="javascript:void(0)"> <?php echo $JobPreset.'-'.$JobNumber;?></a>
									<a href="<?php echo site_url('edit-job/'.$JobBaseID.'/view');?>" > <div class="circle_icons hidden-xs"> <span title="Edit Job Details" class="circle_ico fa fa-pencil"></a></span></div>
									<!--<div <a href="<?php echo site_url('edit-job/'.$JobBaseID.'/view');?>" class="circle_icons hidden-xs" ><i class="circle_ico fa fa-pencil"></i>&nbsp; </a> </div>-->
								</h3></div>
								<div class="col-sm-50 col-xs-50 topSearch_row">
									<form name="search" id="search" method="get" action="">
										
										<div class="clearfix col-md-80 col-sm-60 col-xs-73">
											
											<div class="slider_content_row_2">
												
												<div class="slider_txtfield">
													
													<input type="text"  class="form-control job_client_view_job job_number" name="client_job" id="client_job" value="<?php echo $this->input->get('client_job');?>" placeholder ="Search By Client, Job Number" >
													
													<input type="hidden" name="client" id="client" class="client" value="<?php echo $this->input->get('client');?>">
													
												</div></div>
												
										</div>
										<div class="col-md-20 col-sm-35 col-xs-27">
											
											<button class="btnViewJobSearch" type="button" name="search_job" onclick="getJobforViewJob()" type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
										</div>
										
										<?php /*<div class=" col-md-30 fromMrgnBtom">
											
											<input type="text" class="form-control job_number" name="job_number" id="job_number"  value="<?php echo $this->input->get('job_number');?>" placeholder ="Search Job#">
											
										</div>*/?>
										<?php if($_GET['debug']==1){?>
											<div class="col-md-35 col-sm-35 col-xs-35">
												
												<input type="submit" class="btn redbtn btn-action" value="Search" >
												<input type="button" name="SearchFormShow" id="SearchFormShow" value="Advanced Search" class="btn redbtn smallbtn btn-action">
											</div>
										<?php } ?>
									</form>
								</div>
								
								
								
								<div class="user_detail_top user_detail_top_job_number">
									<div class="col-md-100 col-sm-100 col-xs-100 job_view_details text-left">
										
										<div class="col-md-50 col-xs-50" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>">
											<div class="people-list-row viewJobRowDetails">
											<div class="people_circle"> 
												<?php 
													$explodename = explode(' ',$ClientName);
												echo strtoupper(substr($explodename[0],0,1).substr($explodename[1],0,1));?></div>
												<div class="left_view_jobs"><a class="nameAnchor" href="<?php echo site_url('view-client/'.$ClientID);?>" target="_blank"><?php echo $ClientName;?></a>
												<span class="subnametitle"> 
											<?php
											  $record = $clientPhone[0];
											  //print_r($clientPhone);
				
											if($record['Number']!=""){
												if($record['AreaCode']!=""){
													echo '('.$record['AreaCode'].')-';
												}
												echo $record['Number']." (".$record['PhoneType'].")";
											}
											?>
													</span></div>
											</div>
										</div>
										
										<div class="col-md-16  user_details" style="margin-left:0; display:none;"> 
											<a href="<?php echo site_url('view-client/'.$ClientID);?>" target="_blank"><?php echo $ClientName;?></a>
											
										</div>
										<div class="col-md-50 col-xs-50">
											<div class="people-list-row address_email_row">
											<div class="midDetailsColumn">
												<a class="addressDisplaydtls" href="//maps.google.com/?q=<?php echo encodeURI($JobAddress); ?>" target="map" ><?php echo $JobAddress;
												?></a>
												<a href="mailto:<?php echo $ClientEmail;?>"><?php echo $ClientEmail;?></a>
											</div>
											</div>
										</div>
										
									
										<div class="col-md-100 col-xs-100 text-center">
											<?php 
												if(check_privileges('edit-job')==true){ ?>
												<!--<a class="btn greenbtn editAction top-margin" data-toggle="tooltip" title="Edit Job" href="<?php echo site_url('edit-job/'.$JobBaseID.'/view');?>"><i class="fa fa-pencil"></i>&nbsp; Edit Job</a>-->
											<?php } ?>
										<a href="javascript:void(0)" class="btn blackbtn top-margin mobile_only" id="jobCapperJobPrintOption" title="Print your financial data on the page as a report"><i class="fa fa-print"></i> &nbsp;Print Job</a></div>
									</div>
									
								</div>
						</div>
						
						<div class="view-job-page-groupSection-1 full">
							<h3 class="modified_head green"><a href="">Insurance Info </a>
								<span class="claimIdDisplay">Claim: #<?php if($ClaimNumber!="") { echo $ClaimNumber; } else { echo 'N/A';}?></span>
								<!-- 10/21/2018 Robert JobCapper - Button to add adjustor(person) to job
								<div class="circle_icons hidden-xs"> <span title="Add People" class="circle_ico fa fa-plus"></span></div>-->
							</h3>
							<div class="user_detail_top small_row_release">
								<div class="col-md-50 col-sm-32 col-xs-50 job_view_details text-center">
									<label>Company</label>
									<span class="nameAllNew"><?php 
										echo $assignAdjustor['InsuranceCompanyName'];
										if($assignAdjustor['InsuranceCompanyEmail']!="" && $assignAdjustor['InsuranceCompanyEmail']!=NULL) { ?></span>
										<p class="emailCommonSize"><?php echo $assignAdjustor['InsuranceCompanyEmail'];?></p><?php 
										}
									/* 	$InsuranceCompanyPhone = getInsuranceCompanyPhoneNumbers($assignAdjustor['InsuranceAdjustorID']);
										if(isset($InsuranceCompanyPhone) ) {
											foreach($InsuranceCompanyPhone as $phone){
												echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>"; 
											}     
										} */ ?>
								</div>
								<div class="col-md-50 col-md-offset-2 col-sm-32 col-sm-offset-2 col-xs-50 col-md-offset-0 job_view_details text-center">
									<label>Adjuster</label>
									
									<a class="nameAllNew" href="<?php echo site_url('view-people/'.$assignAdjustor['PersonID']);?>" target="_blank"><?php echo $assignAdjustor['PersonName'];?> </a>
									<?php if($assignAdjustor['PersonEmail']!="" && $assignAdjustor['PersonEmail']!=NULL) { ?>
										<p class="emailCommonSize"><?php echo $assignAdjustor['PersonEmail'];?></p>
										<?php } 
										$PersonPhones = getPersonPhoneNumbers($assignAdjustor['PersonID']);
										if(isset($PersonPhones) ) {
											foreach($PersonPhones as $phone){ 
												echo '<p class="phneDisplyNmbr">'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>"; 
											}     
										}?>
								</div>
							
								
							</div>
							<div class="detls-grp">
								<div class="form-group">
									<?php 
										foreach($getAssignedPerson as $assign) {
											if($assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER ) { ?>
											<div class="view-job-information-person-info">
												<div  class="dropdown-toggle dropdown viewjob-person-heading " data-toggle="dropdown">
													<?php if($assign['InsuranceCompanyName']){ echo $assign['InsuranceCompanyName'];   } else {   echo 'NA	<br>'; }   ?>
												</div>
											</div>
										<?php }		} ?>
								</div>
							</div>
						</div>
						<div class="view-job-page-groupSection-1 full">
							<h3 class="modified_head green"> <a href="#">Sales Rep.</a>
							<a class="topRightName" href="<?php echo site_url('view-people/'.$assignSales['PersonID']);?>" target="_blank"><?php echo $assignSales['PersonName'];?> </a>
							
							</h3>
							<div class="user_detail_top">
									<div class="col-md-50 col-xs-50 text-center salesPreOuter" onclick="selectRow('<?php echo $record['PersonID'] ?>')" id="<?php echo $record['PersonID'] ?>">
									<div class="people_circle"> 
									<?php 
									$explodename = explode(' ',$assignSales['PersonName']);
									echo strtoupper(substr($explodename[0],0,1).substr($explodename[1],0,1));?></div>
								
								
								<div class="user_details"> <a class="nameClientUser" href="<?php echo site_url('view-people/'.$assignSales['PersonID']);?>" target="_blank"><?php echo $assignSales['PersonName'];?> </a>
									
									<?php
										$SalePersonPhones = getPersonPhoneNumbers($assignSales['PersonID']);
										if(isset($SalePersonPhones) ) {
											foreach($SalePersonPhones as $phone){ 
												echo '<p class="phneDisplyNmbr">'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
											}     
										} 
									?>
								</div></div>
								
								
								<div class="col-md-50 col-xs-50 text-center">
								<span class="addressDisplaydtls_1"><?php
								$SalePersonaddress = getPersonAddress($assignSales['PersonID']);
								//pr($SalePersonaddress);
								if(!empty($SalePersonaddress[0])){
								$personaddress = $SalePersonaddress[0];
								$person_Address = (($personaddress['AddressLine1']!=''?$personaddress['AddressLine1'].', ':'').($personaddress['City']!=''?$personaddress['City'].', ':'').($personaddress['State']!=''?$personaddress['State'].', ':'').$personaddress['Zip']);
											if(strlen($person_Address)>20){
												echo substr($person_Address,0,20).'...';
												}else{
												echo $person_Address;
											}
								}
								
								 if($assignSales['PersonEmail']!="" && $assignSales['PersonEmail']!= NULL && $assignSales['PersonEmail']!= 'NULL') { ?></span>
										<p class="emailCommonSize email_row_limit"><?php echo $assignSales['PersonEmail'];?></p>
									<?php }
								?>
								</div>
							</div>
						</div>
						
					</div>
					<div class="viwCstmcls">
						<div class="col-md-50 col-sm-50 col-xs-50 margin-bottom-11 text-center">
							<label class="col-md-100 col-sm-100 col-xs-50 mobLabel">Cap Date:</label>
							<div class="col-md-70 col-sm-70 col-xs-50 titleShow"> <span id="capjobshow">
								<?php if( $CapDate == null) { echo 'Not Capped';}else { echo  '<span class="hidden-xs">Job Capped</span> '.mdate($this->config->item('dateFormatString'),strtotime($CapDate)) ;}?>
							</span> </div>
							<?php if(check_privileges('view-job-capped-job')==true){ ?>
								<div class="col-md-30 col-sm-30 col-xs-100 btnSalesRep"> <a href="javascript:void(0)" class="btn greenbtn" style="margin-left:0;" onclick="updatejobCapbyView(<?php echo $JobBaseID; ?>);">Cap Now</a> </div>
							<?php } ?>
						</div>
						<?php if(check_privileges('job-status')==true){ ?>
							<div id="capjob_div" class="success_jc_msg"></div>
							<div class="col-md-50 col-sm-50 col-xs-50 margin-bottom-11 text-center">
								<div class="slider_content_row_2">
									<label class="col-md-100 col-xs-50 mobLabel">Job Status:</label>
									<div class="col-md-70 col-sm-70 col-xs-50 titleShow">
										<div class="slider_txtfield">
											<select class="form-control " name="jobStatus_ID" id="jobStatus_ID">
												<?php foreach($JobStatus as $rec) {
													$seletedStatus = '';
													if($JobStatus_ID==$rec['JobStatusID']){              
														$seletedStatus = 'selected="selected"';
													}
												?>
												<option value="<?php echo $rec['JobStatusID'];?>" <?php echo $seletedStatus;?>><?php echo $rec['JobStatusName'];?></option>
												<?php } ?>
											</select>
										</div>
									</div>
									<div class="col-md-30 col-sm-30 col-xs-100 btnSalesRep">
										<input type="button" value="Update" onclick="updatejobstatus('<?php echo $JobRecord[0]['JobID'];?>
										');" class="btn nomar greenbtn">
									</div>
								</div>
							</div>
							<div class="clear"></div>
							<?php } else {  ?>
							<div class="col-md-100">
								<label class="col-md-19 margin-bottom-11">Job Status:</label>
								<span id="" class="col-md-30 margin-bottom-11">
									<?php  echo  $JobStatusName;?>
								</span> </div>
						<?php } ?>
						<div class="col-md-100 col-xs-100">
							<div class="block_for_view">
								<table class="table zredstyle smllto blk_table">
									<tr> </tr>
									<tr>
										<td class="col-md-50 col-sm-50 col-xs-50">Manager Commissions <span><?php echo $JobRecord[0]['ManagementFee'];?>%</span></td>
										<td class="col-md-50 col-sm-50 col-xs-50">Company OverHead <span><?php echo $JobRecord[0]['OverheadCosts'];?>%</span></td>
									
									</tr>
									<tr>
										<td class="col-md-50 col-sm-50 col-xs-50">Rep Comm on Gross<span><?php echo $JobRecord[0]['CommissionOnGross'];?>%</span></td>
										
										<td class="col-md-50 col-sm-50 col-xs-50">Rep Comm on Profit<span><?php echo $JobRecord[0]['CommissionOnProfit'];?>%</span></td>
										
									</tr>
								</table>
								<font class="perctnge_text"size=2 color='#1e9021'><i>*Percentages in Job Income section are percent of Contract Amount. All others are percent of Client Payments and all are rounded.</i></font> 
								<!-- Hid the Actual and Estiment buttons - 10/21/2018 - Robert JobCapper - Buttons for changing % on Client payments or % of Contract Amount
								<div class="col-md-100 col-xs-100 actual_estimate_Btn">
								<a href="<?php echo current_url()?>" class="btn greenbtn" style="margin-left:0;">Actual</a>&nbsp;&nbsp;&nbsp;<a href="<?php echo current_url()?>?cType=Estimate" class="btn greenbtn" style="margin-left:0;">Estimate</a>
								
								</div>-->
							</div>
						</div>
						<div class="col-md-100 col-xs-100">
							<div class="block_for_view">
								<table class="table zredstyle ">
									<thead>
										<tr>
											<th>Job Income</th>
											<th align="right" class="text-right">$</th>
											<th align="right" class="text-right">%</th>
										</tr>
									</thead>
									<tbody>
										<tr >
											<td width="50%">Contract Amount:</td>
											<td width="25%" align="right" class="text-right">$<?php if($ContractAmount!=Null) {  echo number_format ( $ContractAmount,2); }?></td>
											<td width="25%" align="right" class="text-right">100.00%</td>
										</tr>
										<tr >
											<td width="50%">Client Payments:</td>
											<td width="25%" align="right" class="text-right">$<?php echo number_format ($ClientTotalPayment,2);?></td>
											<td width="25%" align="right" class="text-right"><?php echo ($ContractAmount!=Null && $ContractAmount!=0)?number_format($Collected,2):'100.00'; ?>%</td>
										</tr>
										<tr class="topborderbold">
											<td width="50%">Contract Balance:</td>
										<?php if($ContractBalance <= 0.0001 && $ContractBalance >= -0.0001) { ?>
											<td width="25%" align="right" class="text-right">$<?php echo number_format (abs($ContractBalance), 2);?></td>
										<?php } else { ?>
										    <td width="25%" align="right" class="text-right">$<?php echo number_format ($ContractBalance, 2);?></td>
									    <?php } ?>
											<td width="25%" align="right" class="text-right"><?php 
												if($ContractBalanceDifference>0){
													echo  ($ContractAmount!=Null && $ContractAmount!=0)?round ($ContractBalanceDifference,2):'100.00';
													}else {
													echo ($ContractAmount!=Null && $ContractAmount!=0)?'0.00':'100.00';
													
												}
												
											?>%</td>
										</tr>
									</tbody>
								</table>
								<div class="clear"></div>
							</div>
						</div>
						<div class="col-md-100 col-xs-100">
							<div class="block_for_view">
								<table class="table zredstyle ">
									<thead>
										<tr>
											<th>Job Expenses</th>
											<th align="right" class="text-right">$</th>
											<th align="right" class="text-right">%</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td width="50%" >Labor Total:</td>
											<td width="25%" align="right" class="text-right">$<?php echo number_format ( $SubContractorTotalPayment,2); ?></td>
											<td width="25%" align="right" class="text-right"><?php  echo number_format($LaborPercentage,2); ?>%</td>
										</tr>
										<tr>
											<td width="50%" >Material Total:</td>
											<td width="25%" align="right" class="text-right">$<?php if($VendorTotalPayment!="0") { echo number_format ($VendorTotalPayment,2);}else { echo '0.00';} ?></td>
											<td width="25%" align="right" class="text-right"><?php  
												echo number_format($MaterialPercentage,2);
												
												
											?>%</td>
										</tr>
										<tr>
											<td width="50%" >Other Total:</td>
											<td width="25%" align="right" class="text-right">$<?php echo  number_format($MiscellaneousPaymentTotal,2); ?></td>
											<td width="25%" align="right" class="text-right"><?php  echo number_format($MiscellaneousPaymentPercentage,2);?>%</td>
										</tr>
										<tr>
											<td width="50%" >Subtotal:</td>
											<td width="25%" align="right" class="text-right">$<?php  echo number_format($SubTotalJobExpenses,2);?></td>
											<td width="25%" align="right" class="text-right"><?php echo number_format($SubTotalJobExpensesPercentage,2);?>%</td>
										</tr>
										<tr>
											<td width="50%" >Overhead:</td>
											<td width="25%" align="right" class="text-right">$<?php  echo number_format($officeCost,2);?></td>
											<td width="25%" align="right" class="text-right"><?php echo number_format($officeCostPercentage,2);?>%</td>
										</tr>
										<tr class="topborderbold">
											<td width="50%" >Total Job Cost:</td>
											<td width="25%" align="right" class="text-right">$<?php  
												/* $TotalJobExpenses =  $VendorTotalPayment + $SubContractorTotalPayment + $JobRecord[0]['Permit'] + $officeCost;*/
												$TotalJobExpenses =  $VendorTotalPayment + $SubContractorTotalPayment + $MiscellaneousPaymentTotal + $officeCost;
												echo number_format($TotalJobExpenses,2);
												
												
											?></td>
											<td width="25%" align="right" class="text-right"><?php  
												if($ClientTotalPayment!='0' && $TotalJobExpenses!="0") {  $TotalJobExpensesPercentage = ($TotalJobExpenses/$ClientTotalPayment)*100; }
												echo number_format($TotalJobExpensesPercentage,2);
												
												
											?>%</td>
										</tr>
									</tbody>
								</table>
								<div class="clear"></div>
							</div>
						</div>
						<div class="col-md-100 col-xs-100">
							<div class="block_for_view">
								<table class="table zredstyle ">
									<thead>
										<tr>
											<th>Job Profits</th>
											<th align="right" class="text-right">$</th>
											<th align="right" class="text-right">%</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td width="50%">Client Payments:</td>
											<td width="25%" align="right" class="text-right">$<?php 
												echo number_format ($ClientTotalPayment,2);
												
											?></td>
											<td width="25%" align="right" class="text-right"><?php if($ClientTotalPayment!="0") echo number_format((($ClientTotalPayment/$ClientTotalPayment)*100), 2); else echo '0.00'; ?>%</td>
										</tr>
										<tr>
											<td width="50%">- Job Expenses:</td>
											<td width="25%" align="right" class="text-right">$<?php echo number_format($JobExpenses = ($VendorTotalPayment + $SubContractorTotalPayment + $JobRecord[0]['Permit']),2); ?></td>
											<td width="25%" align="right" class="text-right"><?php if($JobExpenses!="0") echo number_format((($JobExpenses/$ClientTotalPayment)*100), 2); else echo '0.00'; ?>%</td>
										</tr>
										
										<tr>
											<td width="50%">- Overhead:</td>
											<td width="25%" align="right" class="text-right">$<?php  echo number_format($officeCost,2);?></td>
											<td width="25%" align="right" class="text-right"> <?php echo number_format($officeCostPercentage,2);?>%</td>
										</tr>
										
										<tr class="topborderbold">
											<td width="50%">- Gross Job Profit:</td>
											<!--Commented Out If Client Payment = 0 because would not show neg Gross Job Profit -->
											<td width="25%" align="right" class="text-right">$<?php  /*if($ClientTotalPayment!=0)*/  { $GrossJobProfit =  $ClientTotalPayment-$TotalJobExpenses;  echo number_format ($GrossJobProfit,2); } //else { echo '0.00';} ?></td>
											<td width="25%" align="right" class="text-right"> <?php  { $GrossJobProfitPercentage = ($GrossJobProfit/$ClientTotalPayment)*100; }
											echo number_format($GrossJobProfitPercentage,2);?>%</td>
										</tr>
									</tbody>
								</table>
								<div class="clear"></div>
							</div>
						</div>
						<?php if(check_privileges('Job-Owner-View')==true) { ?>
							<div class="col-md-100 col-xs-100">
								<div class="block_for_view">
									<table class="table zredstyle ">
										<thead>
											<tr>
												<th>Owner View</th>
												<th align="right" class="text-right">$</th>
												<th align="right" class="text-right">%</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td width="50%">Client Payments:</td>
												<td width="25%" align="right" class="text-right"><?php echo "$". number_format($ClientTotalPayment,2);?></td>
												<td width="25%" align="right" class="text-right"><?php if($ClientTotalPayment!='0') { $GrossJobProfitPercentage = ($GrossJobProfit/$ClientTotalPayment)*100; }
												echo number_format($Collected,2);?>%</td>
											</tr>
											<tr>
												<td width="50%">- Material Total:</td>
												<td width="25%" align="right" class="text-right"><?php echo "$". number_format ($VendorTotalPayment,2);     ?></td>
												<td width="25%" align="right" class="text-right"><?php  if($ClientTotalPayment!='0') { $CompanyShareProfitPercentage = ($CompanyShareProfit/$ClientTotalPayment)*100; }
												echo number_format($MaterialPercentage,2);?>%</td>
											</tr>
											<tr>
												<td width="50%">- Labor Total:</td>
												<td width="25%" align="right" class="text-right"><?php $officeCost = 0; 
													if($ClientTotalPayment!="0") {
														$CompanyOverhead = ($ClientTotalPayment * ($JobRecord[0]['OverheadCosts'] + $JobRecord[0]['GrossLeadCostPercentage'])/100) + $JobRecord[0]['FixedLeadCost'];
														echo "$". number_format($SubContractorTotalPayment,2);
														}else {
														echo '$0.00';
													} ?></td>
													<td width="25%" align="right" class="text-right"><?php $CompanyOverheadPercentage = '0.00';
														if($ClientTotalPayment!='0' && $CompanyOverhead!="0") { $CompanyOverheadPercentage = ($CompanyOverhead/$ClientTotalPayment)*100; }
													echo number_format($LaborPercentage,2); ?>%</td>
											</tr>
											<tr>
												<td width="50%">- Other Total:</td>
												<td width="25%" align="right" class="text-right"><?php echo  "$". number_format($MiscellaneousPaymentTotal,2); ?></td>
												<td width="25%" align="right" class="text-right"><?php echo  number_format($MiscellaneousPaymentPercentage,2);  ?>%</td>
											</tr>
											<tr>
												<td width="50%">- Comm. Paid:</td>
												<td width="25%" align="right" class="text-right"><?php  $CommissionPaid = 0;
													if($SalespersonTotalPayment!=0) {
														$CommissionPaid =  	($SalespersonTotalPayment);
														echo '$'.number_format($CommissionPaid,2);
														}else {
														echo '$0.00';
													}?></td>
													<td width="25%" align="right" class="text-right"><?php   
														if($ClientTotalPayment!='0') { $TotalRepCommissionPercentage = ($CommissionPaid/$ClientTotalPayment)*100; }
														
														echo number_format($TotalRepCommissionPercentage,2);
														
													?>%</td>
												<!--Commented out .Comm Paid with neg comm paid with code from paid from detail -->
												<!--<td width="25%" align="right" class="text-right"><?php 
													//$TotalRepCommissionJob = 0;
													//if($CommissionPaid!=0) {
														
														//$TotalRepCommissionJob = $CommissionPaid;
														//echo number_format($TotalRepCommission,2);
												//	} else { $TotalRepCommissionJob = '0.00'; }
												//	$TotalRepCommissionJob =  	($GrossJobProfit *$JobRecord[0]['CommissionOnProfit'] + $ClientTotalPayment * $JobRecord[0]['CommissionOnGross'])/100;
												//	$ManagementCommissionJob = 	$GrossJobProfit * $JobRecord[0]['ManagementFee']/100;	
												//	$TotalJobCommissions = $TotalRepCommissionJob + $ManagementCommissionJob;
												//	echo  "$". number_format($TotalJobCommissions,2);
												?></td>
												<td width="25%" align="right" class="text-right"><?php 
												//	if($ClientTotalPayment!='0') { 
												//		$TotalCommissionPercentage = ($TotalJobCommissions/$ClientTotalPayment)*100;
												//		echo number_format($TotalCommissionPercentage,2);
												//		}else{
												//		echo '0.00';
												//	}
												?>%</td>-->
											</tr>
											
											
											<tr class="topborderbold">
												<td width="50%" >Total Job Profit:</td>
												<td width="25%" align="right" class="text-right"><?php echo  "$". number_format($TotalCompanyJobProfit,2);  ?></td>
												<td width="25%" align="right" class="text-right"><?php if($ClientTotalPayment!='0') { $TotalCompanyJobProfitPercentage = ($TotalCompanyJobProfit/$ClientTotalPayment)*100; }
												echo number_format($TotalCompanyJobProfitPercentage,2); ?>%</td>
											</tr>
										</tbody>
									</table>
									<div class="clear"></div>
								</div>
							</div>
						<?php } ?>
						<?php if(check_privileges('view-rep-commission')==true) { ?>
							<div class="col-md-100 col-xs-100">
								<div class="block_for_view">
									<table class="table zredstyle ">
										<thead>
											<tr>
												<th>Rep Commissions</th>
												<th align="right" class="text-right">$</th>
												<th align="right" class="text-right">%</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td width="50%">Rep Comm. Earned:</td>
												<td width="25%" align="right" class="text-right">$<?php   
													if($ClientTotalPayment!=0) {
														//echo $GrossJobProfit .'*'.$JobRecord[0]['CommissionOnProfit'] .'+'. $ClientTotalPayment .'*'. $JobRecord[0]['CommissionOnGross'].'---';
														
														
														
														//$TotalRepCommission =  	($GrossJobProfit *$JobRecord[0]['CommissionOnProfit'] + $ClientTotalPayment * $JobRecord[0]['CommissionOnGross'])/100;
														//$TotalRepCommission =  	((($JobRecord[0]['CommissionOnProfit']+$JobRecord[0]['CommissionOnGross'] )*$GrossJobProfit /* $GrossJobProfit */ )/100)+$JobRecord[0]['FlatCommOnGross'];
														//$TotalRepCommission =  	((($JobRecord[0]['CommissionOnProfit'] * $GrossJobProfit)+($JobRecord[0]['CommissionOnGross'] * $ClientTotalPayment))/100)+$JobRecord[0]['FlatCommOnGross'];
														//$ClientTotalPayment
														//$GrossJobProfit
														echo number_format($TotalRepCommission,2);
														}else {
														echo '0.00';
													}?></td>
													<td width="25%" align="right" class="text-right"><?php     
														if($ClientTotalPayment!='0') { $TotalRepCommissionPercentage = ($TotalRepCommission/$ClientTotalPayment)*100; }
														echo number_format($TotalRepCommissionPercentage,2);
													?>%</td>
											</tr>
											<tr>
												<td width="50%">Payments From Detail:</td>
												<td width="25%" align="right" class="text-right"><?php  $CommissionPaid = 0;
													if($SalespersonTotalPayment!=0) {
														$CommissionPaid =  	($SalespersonTotalPayment);
														echo '$'.number_format($CommissionPaid,2);
														}else {
														echo '$0.00';
													}?></td>
													<td width="25%" align="right" class="text-right"><?php   
														if($ClientTotalPayment!='0') { $TotalRepCommissionPercentage = ($CommissionPaid/$ClientTotalPayment)*100; }
														
														echo number_format($TotalRepCommissionPercentage,2);
														
													?>%</td>
											</tr>
											<tr class="topborderbold">
												<td width="50%">Comm. Balance:</td>
												<td width="25%" align="right" class="text-right">$<?php 
													$CommissionBalanceDueRep =  round($TotalRepCommission-$SalespersonTotalPayment);
												echo number_format($CommissionBalanceDueRep,2);?></td>
												<td width="25%" align="right" class="text-right"><?php  
													
													if($ClientTotalPayment!='0') {  $CommissionBalanceDueRepPercentage = ($CommissionBalanceDueRep/$ClientTotalPayment)*100; }
													if($CommissionBalanceDueRepPercentage > 0) {
														echo number_format($CommissionBalanceDueRepPercentage,2);
													} else { echo '0.00';} ?>%</td>
											</tr>
											<tr>
												<td width="50%">Draw Available:</td>
												<td width="25%" align="right" class="text-right">$<?php
													echo  number_format ($AvailableDrawAmount,2);  
												?></td>
												<td width="25%" align="right" class="text-right"><?php   echo number_format($AvailableDrawAmountnPercentage,2);?>%</td>
											</tr>
										</tbody>
									</table>
									<div class="clear"></div>
								</div>
							</div>
						<?php } ?>
						<?php if(check_privileges('view-management-commission')==true) { ?>
							<div class="col-md-100 col-xs-100">
								<table class="table zredstyle ">
									<thead>
										<tr>
											<th class="hidden-xs">Management Commissions</th>
											<th class="hidden-md hidden-lg hidden-sm">Management Comm</th>
											<th align="right" class="text-right">$</th>
											<th align="right" class="text-right">%</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td width="50%" >Management Comm.:</td>
											<td width="25%" align="right" class="text-right">$<?php 
												echo number_format($ManagementCommission,2);
												
											?></td>
											<td width="25%" align="right" class="text-right"><?php 
												echo number_format($ManagementCommissionPercentage,2);
												
											?>%</td>
										</tr>
									</tbody>
								</table>
								<div class="col-md-82 margin-bottom-25"></div>
							</div>
						<?php } ?>
					</div>
				</div>
				<div class="col-sm-100 col-xs-100 col-md-50 viwCstmcls">
					<div class="col-md-100 margin-bottom-25">
						<div class="scrollable_tabs">
						
						
						<ul class="nav nav-tabs">
						<li class="nav-item  <?php if($_GET['tab']==''){ echo 'active';}?>">
						<a href="#home" class="nav-link" data-toggle="tab">Payments</a>
						</li>
						<li class="nav-item">
						<a href="#profile" class="nav-link" data-toggle="tab">Notes</a>
						</li>
						<?php  if(check_privileges('documents-page')==true) { ?>
							<li class="nav-item">
							<a href="#profile2" class="nav-link" data-toggle="tab">Documents</a>
							</li>
						<?php } 
						if(check_privileges('invoices-page')==true) { ?>
							<li class="nav-item <?php if($_GET['tab']=='invoicejob'){ echo 'active';}?>">
							<a href="#invoicejob" class="nav-link" data-toggle="tab">Invoices</a>
							</li>
						<?php } 
						if(check_privileges('estimates-page')==true) { ?>
							<li class="nav-item <?php if($_GET['tab']=='estimantesjob'){ echo 'active';}?>">
							<a href="#estimantsjob" class="nav-link" data-toggle="tab">Estimates</a>
							</li>
						<?php } ?>
						<a href="javascript:void(0)" class="btn blackbtn top-margin desktop_only printBtn" id="jobCapperJobPrintOption" title="Print your financial data on the page as a report"><i class="fa fa-print"></i> &nbsp;Print Job</a>
						</ul>
					

							<!--
							<ul class="rtabs rollable" role="tablist">
								<li role="presentation" class=""><a href="#home" aria-controls="home" role="tab" data-toggle="tab">Payments</a></li>
								<li role="presentation"><a href="#profile" aria-controls="profile" role="tab" data-toggle="tab">notes</a></li>
								<li role="presentation"><a href="#profile2" aria-controls="profile2" role="tab" data-toggle="tab">documents</a></li>
								<!--Robert JobCapper Comment out crew tab on JobView page 10.28.2018-->
								<!--<li role="presentation"><a href="#crewjob" aria-controls="crewjob" role="tab" data-toggle="tab">crew</a></li>-->
								<!--<li role="presentation"><a href="#invoicejob" aria-controls="invoicejob" role="tab" data-toggle="tab">Invoice</a></li>
								<li role="presentation"><a href="#estimantsjob" aria-controls="estimantsjob" role="tab" data-toggle="tab">Estimants</a></li>
								<a href="javascript:void(0)" class="btn blackbtn top-margin desktop_only printBtn" id="jobCapperJobPrintOption" title="Print your financial data on the page as a report"><i class="fa fa-print"></i> &nbsp;Print Job</a>
								
							</ul>-->
						</div>
						
						<!-- Tab panes -->
						<div class="tab-content">
							<div role="tabpanel" class="tab-pane <?php if($_GET['tab']==''){ echo 'active';}?>" id="home">
								<?php include 'view-job-payments/client-payment.php';?>
								<?php include 'view-job-payments/material-payment.php';?>
								<?php include 'view-job-payments/labor-sub-payment.php';?>
								<?php include 'view-job-payments/miscellaneous.php';?>
								<?php include 'view-job-payments/sales-rep-payment.php';?>
								<?php //Robert JobCapper - 10/29/2018 - Comment out Manager Commission Module On right side of Job View ?>
								<?php //include 'view-job-payments/manager-payment.php';?>
								<div class="clear"></div>
								
								
								
								
								
								<!-- <div id="piechart_3d" style="height:500px;"></div>
								<div id="columnChart" style="height: 400px;"></div> -->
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
									
									
									$pie3dChart = new gPie3DChart(400,120);
									$pie3dChart->addDataSet(array($jcChart[0]['data'],$jcChart[1]['data'],$jcChart[2]['data'],$jcChart[3]['data'],$jcChart[4]['data'],$jcChart[5]['data']));
									$pie3dChart->setLegend(array($jcChart[0]['legend'],$jcChart[1]['legend'],$jcChart[2]['legend'],$jcChart[3]['legend'],$jcChart[4]['legend'],$jcChart[5]['legend']));
									// $pie3dChart->setLabels(array($jcChart[0]['label'],$jcChart[1]['label'],$jcChart[2]['label'],$jcChart[3]['label'],$jcChart[4]['label'],$jcChart[5]['label'],));
									$pie3dChart->setColors(array($jcChart[0]['color'],$jcChart[1]['color'],$jcChart[2]['color'],$jcChart[3]['color'],$jcChart[4]['color'],$jcChart[5]['color']));
								?>
								<?php if(!empty($ClientTotalPayment) && $TotalCompanyJobProfit>0){ ?>
									<!-- <div style="text-align:center"><img src="<?php //print $pie3dChart->getUrl();  ?>" />

										<div style="font-weight:bold;color:#FFF;font-size:21px;position:relative;margin-top:-120
									px;margin-left:-100px;z-index:1000;margin-top: -129px;"><?php //echo '$' . number_format ($ClientTotalPayment, 2, '.', ',') ;?></div></div> -->
									
								<?php } ?>
							</div>
							<div role="tabpanel" class="tab-pane" id="profile">
								<div class="block_for_view">
									<div class="commmonNotesDocumentJOb">
										<h2 class="modified_head"><span>Notes</span>
											<div class="circle_icons"> <a title="Add Notes" class='circle_ico fa fa-plus addAction' href="javascript:void(0)"  onclick="new_note();"></a> </div>
										</h2>
										<table id="NoteTable" class="common_table">
											<thead>
												<tr class="header">
													<th>Note</th>
													<th>Date&nbsp;Added</th>
													<th>Time&nbsp;Added</th>
													<th>Uploaded&nbsp;By</th>
													<th style="width:110px;">Action</th>
												</tr>
											</thead>
											<tbody>
												<?php       if(isset($Notes) && $Notes!="") {
													foreach($Notes as $record) { ?>
													<tr id="Note_TR_<?php echo $record['noteID'];?>">
														<td><div id="Note_<?php echo $record['noteID'];?>"><?php echo $record['Note'];?>
															<input type="hidden" name="NoteValue_<?php echo $record['noteID'];?>" id="NoteValue_<?php echo $record['noteID'];?>" value="<?php echo $record['Note'];?>">
														</div></td>
														<td><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></td>
														<td><?php echo  mdate('%g:%i %A',strtotime($record['CreatedAt']));?></td>
														<td><?php echo $record['Username'];?></td>
														<td><a class='' title="Edit Note" href="javascript:void(0)" onclick="edit_job_note(<?php echo $record['noteID'];?>);"><span class="fa fa-edit table_ico yellow_ico"></span></a> <a title="Delete Note"  class="" href="javascript:void(0)" onclick="delete_job_note(<?php echo $record['noteID'];?>);"><span class="fa fa-close table_ico red_ico"></span></a></td>
													</tr>
												<?php } } else {?>
												<tr id="Note_TR_No_Notes" class="no_data_found">
													<td colspan="5" class="text-center"><a title="Add Notes" class='addAction' href="javascript:void(0)"  onclick="new_note();"> <i class="fa fa-plus addAction"></i> Add your first Note</a></td>
												</tr>
												<?php } ?>
											</tbody>
										</table>
										
										<!--<a class='btn btn-primary btn-xs redbtn' href="javascript:void(0)" onclick="new_notes();">Add Notes</a>--> 
										
									</div>
								</div>
							</div>
							<div role="tabpanel" class="tab-pane" id="profile2">
								<div class="block_for_view">
									<div class="commmonNotesDocumentJOb">
										<h2 class="modified_head"><span>Documents</span>
											<div class="circle_icons"> <a class='circle_ico fa fa-plus addAction' title="Add Document" href="javascript:void(0)" onclick="new_document();"></a> </div>
										</h2>
										<table id="DocumentTable" class="common_table">
											<thead>
												<tr class="header">
													<th>Name</th>
													<th>Date&nbsp;Added</th>
													<th>Time&nbsp;Added</th>
													<th>Uploaded&nbsp;By</th>
													<th style="width:110px;">Action</th>
												</tr>
											</thead>
											<tbody>
												<?php  if(check_privileges('document-list')==true) { 
													   	if(isset($Documents) && $Documents!="") {
															foreach($Documents as $record) {
														
													?>
													<tr id="Document_TR_<?php echo $record['DocumentID'];?>">
														<td width="35%"><a href="<?php echo base_url()."".$record['Filepath'];?>" target="blank"><?php echo $record['DocumentName'];?></a></td>
														<td width="15%"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></td>
														<td width="15%"><?php echo  mdate('%g:%i %A',strtotime($record['CreatedAt']));?></td>
														<td width="20%" style="word-break: break-all;"><?php echo $record['Username'];?></td>
														<td width="15%">
															<?php if(check_privileges('delete-document')==true) { ?>
																<a title="Delete Document" href="javascript:void(0)"  onclick="return delete_job_document(<?php echo $record['DocumentID'];?>);"><span class="fa fa-close table_ico red_ico"></span></a>
															<?php } ?>
														</td>
													</tr>
												<?php } } else {?>
												<tr id="Document_TR_No_Documents" class="no_data_found">
													<td colspan="5" class="text-center"><a class='addAction' title="Add Document" href="javascript:void(0)" onclick="new_document();"> <i class="fa fa-plus addAction"></i> Add your first Document</a></td>
												</tr>
												<?php } } ?>
											</tbody>
										</table>
									</div>
								</div>
							</div>
							
							<!--Crew Section Start-->
							<div role="tabpanel" class="tab-pane" id="crewjob">
								<div class="block_for_view">
									<div id="SuccessAddCrew" class="green"></div> 
									<div id="SuccessEditCrew" class="green"></div> 
									<div id="SuccessDeleteCrew" class="green"></div> 
									<div class="commmonNotesDocumentJOb">
										<h2 class="modified_head"><span>Job Crew</span>
											<div class="circle_icons"> 
												<a class='circle_ico fa fa-plus' title="Add Crew" href="javascript:void(0)" onclick="new_crew();"></a>
											</div>
										</h2>
										<div class="crew_job_outer" id="mobDisplayViewJob">
											<div class="row_bg_viewjob text-center">
												<div class="col-xs-33 col-md-28 mob_th_view text-left">Name</div>
												<div class="col-xs-33 col-md-22 mob_th_view text-left hidden-xs">Role</div>
												<div class="col-xs-33 col-md-27 mob_th_view text-left mobText">Job Hours</div>
												<div class="col-xs-33 col-md-23 mob_th_view text-center">Action</div>
											</div>
											
										</div>
										
												<?php 
													//id="crewListTableBody"
													//echo $jobCrewList?>
												
												<?php
													$ii = 0;
													
													//pr($getAllJobPaymentInfo);
													
													foreach($getAllJobPaymentInfo as $jobData) {
														if($jobData['PersonName']!= ''){
															$jobEntityAssingName = $jobData['PersonName'];
															if($jobData['CompanyRoleID']==COMPANY_ROLE_SALEPERSON){
																$jobEntityAssingType = 'Rep';
																}elseif($jobData['CompanyRoleID']==COMPANY_ROLE_MANAGER){
																$jobEntityAssingType = 'Manager';
																}elseif($jobData['CompanyRoleID']==COMPANY_ROLE_SUBCONTRACTOR){
																$jobEntityAssingType = 'SubContractor';
																}elseif($jobData['CompanyRoleID']==COMPANY_ROLE_INSURANCEADJUSTER){
																$jobEntityAssingType = 'InsuranceAdjustor';
																}else{
																$jobEntityAssingType = 'Person';
															}
															
															$JobHours = $jobData['PersonJobHours'];
															$EntityID = $jobData['PersonEntityID'];
															$table_name = TABLE_PERSON;
															
															}elseif($jobData['VendorName']!= ''){
															$jobEntityAssingName = $jobData['VendorName'];
															$jobEntityAssingType = 'Vendor';
															$table_name = TABLE_VENDOR;
															$JobHours = $jobData['VendorJobHours'];
															$EntityID = $jobData['VendorEntityID'];
															}elseif($jobData['ClientName']!= ''){
															
															$jobEntityAssingName = $jobData['ClientName'];
															$jobEntityAssingType = 'Client';
															$table_name = TABLE_CLIENT;
															$JobHours = $jobData['ClientJobHours'];
															$EntityID = $jobData['ClientEntityID'];
														}
														
														
														
														echo '<div class="view_job_role_row text-center"><div class="col-xs-33 col-md-28 mob_th_view text-left">'.$jobEntityAssingName.'</div><div class="col-xs-33 col-md-22 mob_th_view text-left hidden-xs">'.$jobEntityAssingType.'</div>
														<div class="col-xs-33 col-md-27 mob_th_view text-left mobText"><input type="test" style="font-size: 12px !important;" name="jobhour'.$ii.'" id="jobhour'.$ii.'" onblur="updateJobHours(\''.$table_name.'\','.$EntityID.',this.value, this)" onkeyup="updateJobHours(\''.$table_name.'\','.$EntityID.',this.value, this)" value="'.$JobHours.'" > </div>
														<div class="col-xs-33 col-md-23 mob_th_view text-center"> <a class="" title="Edit Crew" href="javascript:void(0)" onclick="edit_crew(`'.$jobData->ID.'`);"><span class="fa fa-edit table_ico yellow_ico"></span></a> <a title="Remove From Job"  class="" href="javascript:void(0)" onclick="delete_crew(`'.$jobData->ID.'`);"><span class="fa fa-close table_ico red_ico"></span></a> </div></div>';
														
														$ii++;
														
													} ?>
											
									</div>
								</div>
							</div>
							<!--Crew Section End-->
							
							
							<!-- Invoice Section Start -->
							
							<div role="tabpanel" class="tab-pane <?php if($_GET['tab']=='invoicejob'){ echo 'active';}?>" id="invoicejob">
								<div class="block_for_view">
									<div id="SuccessAddCrew" class="green"></div> 
									<div id="SuccessEditCrew" class="green"></div> 
									<div id="SuccessDeleteCrew" class="green"></div> 
									<div class="Invoices viewjobinvoice">
										<h2 class="modified_head"><span>INVOICES</span>
											<div class="circle_icons"> 
												<!-- <a class='circle_ico fa fa-plus' title="Add Invoice" href="javascript:void(0)" onclick="new_invoice('<?php //echo site_url('jobs/addinvoice/'.$JobRecord[0]['JobBaseID']);?>','Add Invoice','jobViewClientPayment');"></a> -->
												<?php if(check_privileges('add-invoice')==true){ ?>
												<a target="__blank" class='circle_ico fa fa-plus' title="Add Invoice" href="<?php echo site_url('create-invoice/'.$JobRecord[0]['JobBaseID']);?>"></a>
												<?php } ?>
											</div>
										</h2>
										<div class="view_job_role_row text-center job_view_details">
											<form id="search-invoice" >
												<div class="col-xs-66 col-md-50 mob_th_view text-left">
													<input type="text"  class="form-control" name="InvoiceNumber" id="invoice_number" placeholder ="Search By Invoice #" >

													<input type="hidden" value="<?php echo $JobRecord[0]['JobID']; ?>" name ="JobID">
												</div>
												<div class="col-xs-33 col-md-50 mob_th_view text-left"><button class="btnViewJobSearch" type="submit" name="search_job" type="submit"><i class="fa fa-search" aria-hidden="true"></i></button></div>
											</form>
										</div>
                                        <div class="viewjob_alignmet">
                                        <div class="viewjob_wrap">
										<div id="mobDisplayViewJob" class="invoice_job_outer">
											<div class="row_bg_viewjob text-center">
												<div class="col-xs-15 col-sm-15 col-md-15 mob_th_view text-left">Date</div>

												  <!-- ahan remove on 10-07-2019
										           	<div class="col-xs-15 col-sm-13 col-md-14 mob_th_view text-left hidden-xs">Billed To</div>
												     <div class="col-xs-51 col-sm-37 col-md-20 mob_th_view text-left mobText">Email</div>
                                                 -->
											

												<div class="col-xs-15 col-sm-15 col-md-15 mob_th_view text-center">Inv #</div>
												<div class="col-xs-20 col-sm-20 col-md-20 mob_th_view text-center inv_list_amt">Amount</div>
												<div class="col-xs-20 col-sm-20 col-md-20 mob_th_view text-center inv_list_amt">Due Amt</div>
												<div class="col-xs-30 col-sm-30 col-md-30 mob_th_view text-center actionicons">Action</div>
											</div>
										</div>
										<?php $loadPath =  base_url().'assets/small-loading.gif'; ?>
										<div id="loading_image_invoices" class="view_job_role_row text-center"  style="display: none;">
											<div class="col-md-100">
                                        		<img  style="height:40px;" src="<?php echo $loadPath;?>" />
											</div>
										</div>
										<div id="invoices_inner">
										<?php 
										if(check_privileges('invoices')==true){
										  if(!empty($Invoices)){										
											foreach($Invoices as $invoice) { 
											
												$invoiceStatusClass=null;
												$invoiceStatusStatus=null;
											
												if(!empty($invoice['DepositAmount'])){
													if($invoice['DepositAmount'] == ($invoice['Amount'] + $invoice['Tax'] - $invoice['Discount'])){
														$invoiceStatusClass = "bg-success";
														$invoiceStatusStatus="Paid";
													}else{
														$invoiceStatusClass = "bg-warning";
														$invoiceStatusStatus="Partially";
													}
												}
											
											?>
											
											    <!--Updated margins in columns to be on one line - Robert JobCapper - 12.8.2018 -->
												<div class="view_job_role_row text-center <?php echo $invoiceStatusClass; ?>">
													<div class="col-xs-15 col-sm-15 col-md-15 mob_th_view text-left"><?php echo date('m/d/y' , strtotime($invoice['Date'])); ?></div>
                                                    
                                                      <!-- ahan remove on 10-07-2019
													<div class="col-xs-15 col-sm-13 col-md-14 mob_th_view text-left hidden-xs">
													<?php //echo !empty($invoice['Name'])?$invoice['Name']:(!empty($invoice['ClientName'])?$invoice['ClientName']:$invoice['VendorName']); ?></div>
													<div class="col-xs-51 col-sm-37 col-md-20 mob_th_view text-left mobText"><?php //echo !empty($invoice['Email'])?$invoice['Email']:'-'; ?></div>
                                                     -->
													<div class="col-xs-15 col-sm-15 col-md-15 mob_th_view text-center">#<?php echo $invoice['InvoiceNumber']; ?></div>
													<div class="col-xs-20 col-sm-20 col-md-20 mob_th_view text-center inv_list_amt">$<?php echo number_format(($invoice['Amount'] + $invoice['Tax'] - $invoice['Discount']),2); ?> </div>
													
													<div class="col-xs-20 col-sm-20 col-md-20 mob_th_view text-center inv_list_amt">$<?php echo number_format(($invoice['Amount'] + $invoice['Tax'] - $invoice['Discount'])-$invoice['DepositAmount'],2); ?> </div>
													
													<div class="col-xs-20 col-sm-20 col-md-30 mob_th_view text-center actionicons">
													
														<!--<a target="_blank" class="" title="Make Pa" href="<?php echo site_url('edit-invoice/'.$JobRecord[0]['JobBaseID'].'/'.$invoice['ID']);?>" >
															<span class="fa fa-dollar table_ico green_ico"></span>
														</a>-->
														
														<?php if($invoiceStatusStatus != "Paid"){ ?>
														
														<a href="javascript:void(0);" title="Add Client Payment" onclick="setBuffInvoicePaymentReload(); addClientPayment('<?php echo site_url('jobpayment/add/'.$JobRecord[0]['JobBaseID'].'?param='.ROLE_CLIENT);?>','Add Client Payment','jobViewClientPayment', '<?php echo $invoice['InvoiceNumber']; ?>', '<?php echo $invoice['Amount']; ?>')" class="table_ico green_ico fa fa-dollar addAction"></a>					
														
														<?php if($invoiceStatusStatus != "Partially"){ 
														 if(check_privileges('edit-invoice')==true){ ?>
															<a target="_blank" class="" title="Edit Invoice" href="<?php echo site_url('edit-invoice/'.$JobRecord[0]['JobBaseID'].'/'.$invoice['ID']);?>" >
																<span class="fa fa-edit table_ico yellow_ico"></span>
															</a>
														<?php } } ?>
														<!--  
															@Developer: Ahan
															@Method: from viewjob.php
															@Params: 
															@Creation Date: 12/8/2018
															@Description: create delete button
														-->
														<?php if(check_privileges('delete-invoice')==true){ ?>
															<a class="" title="Delete Invoice" onclick="return confirm('Are you sure you want to delete this invoice.');" href="<?php echo site_url('delete-invoice/'.$JobRecord[0]['JobBaseID'].'/'.$invoice['ID']);?>" >
																<!--Changed fa fa-remove table_ico yellow_ico to fa fa-close table_ico red_ico red button for delete - 12.8.2018 - Robert JobCapper-->
																<span class="fa fa-close table_ico red_ico"></span>
															</a>
														<?php } }?>
													
														<a target="_blank" class="" title="Create Replica" href="<?php echo site_url('create-invoice/'.$JobRecord[0]['JobBaseID'].'/'.$invoice['ID']);?>" >
															<span class="fa fa-copy table_ico green_ico"></span>
														</a>
													</div>
												</div>
											<?php }
										}else{ ?>
											<div class="view_job_role_row text-center">
												<div class="col-xs-100 col-md-100">No Data Found!</div>
											</div>
										<?php } } ?>
									</div></div></div>
									</div>
								</div>
							</div>
							
							
							<!-- Invoice Section End -->
							
							<!-- Estimants Section Start -->
							
							<div role="tabpanel" class="tab-pane <?php if($_GET['tab']=='estimantesjob'){ echo 'active';}?>" id="estimantsjob">
								<div class="block_for_view">
									<div id="SuccessAddCrew" class="green"></div> 
									<div id="SuccessEditCrew" class="green"></div> 
									<div id="SuccessDeleteCrew" class="green"></div> 
									<div class="Invoices viewjobinvoice">
										<h2 class="modified_head"><span>Estimates</span>
											<div class="circle_icons"> 
												<!-- <a class='circle_ico fa fa-plus' title="Add Invoice" href="javascript:void(0)" onclick="new_invoice('<?php //echo site_url('jobs/addinvoice/'.$JobRecord[0]['JobBaseID']);?>','Add Invoice','jobViewClientPayment');"></a> -->
												<?php if(check_privileges('add-estimate')==true){ ?>
													<a target="__blank" class='circle_ico fa fa-plus' title="Add Estimant" href="<?php echo site_url('create-invoice/'.$JobRecord[0]['JobBaseID']."?type=estimant");?>"></a>
												<?php } ?>
											</div>
										</h2>
										<div class="view_job_role_row text-center job_view_details">
											<form id="search-invoice" >
												 
												<div class="col-xs-66 col-md-50 mob_th_view text-left">
													<input type="text"  class="form-control" name="InvoiceNumber" id="invoice_number" placeholder ="Search By Estimates #" >

													<input type="hidden" value="<?php echo $JobRecord[0]['JobID']; ?>" name ="JobID">
												</div>
												<div class="col-xs-33 col-md-50 mob_th_view text-left"><button class="btnViewJobSearch" type="submit" name="search_job" type="submit"><i class="fa fa-search" aria-hidden="true"></i></button></div>
											</form>
										</div>
                                        <div class="viewjob_alignmet">
                                        <div class="viewjob_wrap">
										<div id="mobDisplayViewJob" class="invoice_job_outer">
											<div class="row_bg_viewjob text-center">
												<div class="col-xs-25 col-sm-25 col-md-25 mob_th_view text-left">Date</div>

                                                 <!-- ahan remove on 10-07-2019
												<div class="col-xs-15 col-sm-13 col-md-16 mob_th_view text-left hidden-xs">Billed To</div>
												<div class="col-xs-51 col-sm-37 col-md-26 mob_th_view text-left mobText">Email</div>
                                                 -->

												<div class="col-xs-25 col-sm-25 col-md-25 mob_th_view text-center">EST #</div>
												<div class="col-xs-25 col-sm-25 col-md-25 mob_th_view text-center inv_list_amt">Amount</div>
												<div class="col-xs-25 col-sm-25 col-md-25 mob_th_view text-center actionicons">Action</div>
											</div>
										</div>
										<?php $loadPath =  base_url().'assets/small-loading.gif'; ?>
										<div id="loading_image_invoices" class="view_job_role_row text-center"  style="display: none;">
											<div class="col-md-100">
                                        		<img  style="height:40px;" src="<?php echo $loadPath;?>" />
											</div>
										</div>
										<div id="invoices_inner">
										<?php 
										if(check_privileges('estimates')==true){
										  if(!empty($Estimants)){										
											foreach($Estimants as $Estimant) { ?>
											
											    <!--Updated margins in columns to be on one line - Robert JobCapper - 12.8.2018 -->
												<div class="view_job_role_row text-center">
													<div class="col-xs-25 col-sm-25 col-md-25 mob_th_view text-left"><?php echo date('m/d/y' , strtotime($Estimant['Date'])); ?></div>
                                                    
                                                    <!--  ahan remove on 10-07-2019
													<div class="col-xs-15 col-sm-13 col-md-16 mob_th_view text-left hidden-xs">
													<?php //echo !empty($Estimant['Name'])?$Estimant['Name']:(!empty($Estimant['ClientName'])?$Estimant['ClientName']:$Estimant['VendorName']); ?></div>
													<div class="col-xs-51 col-sm-37 col-md-26 mob_th_view text-left mobText"><?php //echo !empty($Estimant['Email'])?$Estimant['Email']:'-'; ?></div>
                                                    -->

													<div class="col-xs-25 col-sm-25 col-md-25 mob_th_view text-center">#<?php echo $Estimant['InvoiceNumber']; ?></div>
													<div class="col-xs-25 col-sm-25 col-md-25 mob_th_view text-center inv_list_amt">$<?php echo number_format(($Estimant['Amount'] + $Estimant['Tax'] - $Estimant['Discount']),2); ?> </div>
													<div class="col-xs-25 col-sm-25 col-md-25 mob_th_view text-center actionicons">
													
														<!--<a target="_blank" class="" title="Make Pa" href="<?php //echo site_url('edit-invoice/'.$JobRecord[0]['JobBaseID'].'/'.$Estimant['ID']);?>" >
															<span class="fa fa-dollar table_ico green_ico"></span>
														</a>-->
														
													
														<?php  if(check_privileges('edit-estimate')==true){ ?>
															<a target="_blank" class="" title="Edit Estimate" href="<?php echo site_url('edit-invoice/'.$JobRecord[0]['JobBaseID'].'/'.$Estimant['ID']."?type=estimant");?>" >
																<span class="fa fa-edit table_ico yellow_ico"></span>
															</a>
														<?php } ?>
														<!--  
															@Developer: Ahan
															@Method: from viewjob.php
															@Params: 
															@Creation Date: 12/8/2018
															@Description: create delete button
														-->
														<?php  if(check_privileges('delete-estimate')==true){ ?>
															<a class="" title="Delete Estimant" onclick="return confirm('Are you sure you want to delete this estimant.');" href="<?php echo site_url('delete-invoice/'.$JobRecord[0]['JobBaseID'].'/'.$Estimant['ID']);?>" >
																<!--Changed fa fa-remove table_ico yellow_ico to fa fa-close table_ico red_ico red button for delete - 12.8.2018 - Robert JobCapper-->
																<span class="fa fa-close table_ico red_ico"></span>
															</a>
														<?php } ?>
														<a target="_blank" class="" title="Create Replica" href="<?php echo site_url('create-invoice/'.$JobRecord[0]['JobBaseID'].'/'.$Estimant['ID']."?type=estimant");?>" >
															<span class="fa fa-copy table_ico green_ico"></span>
														</a>
													</div>
												</div>
											<?php }
										}else{ ?>
											<div class="view_job_role_row text-center">
												<div class="col-xs-100 col-md-100">No Data Found!</div>
											</div>
										<?php } } ?>
									</div></div></div>
									</div>
								</div>
							</div>
							
							
							<!-- Estimants Section End -->
							
						</div>
						<div class="clear payment-page-break" style=""></div>
					</div>
				</div>
				<div class="clear"></div>
			</div>
			<div class="clear"></div>
		</div>
	</div>
	<div class="container">
		<div class="notmanagepayment small_row_release"> </div>
	</div>
</div>

</div>
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<!-- Free User Add Limit -->
<div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>
<!-- Print Option -->
<div class="modal fade" id="myModal_print_option" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>

<!-- Add Sales Rep -->
<div class="modal fade" id="jobViewAddSales" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
				<h4 id="myModalLabel" class="modal-title">Add -Salesperson</h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="form-group">
						<label>First Name <span class="color-red">*</span> </label>
						<input type="text" class="form-control" id="FirstName" placeholder="First Name" >
						<div class="help-block with-errors"></div>
					</div>
					<div class="form-group">
						<label>Last Name<span class="color-red">*</span></label>
						<input type="text" class="form-control" id="LastName"  placeholder="Last Name" >
						<div class="help-block with-errors"></div>
					</div>
					<div class="form-group">
						<label>Email Address</label>
						<input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
						<div class="help-block with-errors"></div>
					</div>
				</div>
				<input type="hidden" id="addtype" name="addtype" value="">
			</div>
			<div class="modal-footer">
				<input class="btn btn-success mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
				<input class="btn btn-success mrg_btn_top" type="button" value="Save" id="QuickAddSales">
			</div>
		</div>
	</div>
</div>
<!-- ends Add Sale Rep Form -->


<div class="modal fade" id="ajax_cap_date_form" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
				<h4 id="myModalLabel1" class="modal-title">Select Date</h4>
			</div>
			<div class="modal-body">
				<form name="job_cap_date_form"  action="" method="post" id="job_cap_date_form" data-toggle="validator">
					<input type="hidden" name="JobBaseID" id="jobid_forcap" >
					
					<div class="row">
						
						<div class="form-group col-md-100">
							<div class="slider_content_row_2">
								<label>Date<span class="color-red">*</span></label>
								<div class="slider_txtfield">
									<input type="text" name="date" id="cap_create_date" placeholder="" maxlength="15" class="form-control " value="">
								</div>
								<div class="help-block with-errors"></div>
							</div>
						</div>
						
						
					</div>
				</form>
			</div>
			<div class="modal-footer">
				<div class="slider_content_row_2">
					<input class="double_btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
					<input class="double_btn greenbtn" type="button" value="Save" id="capd" onclick="update_job_with_cap()">
				</div>
				
			</div>
		</div>
	</div>
</div>



<div class="modal fade" id="myModal_client_Jobs" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>	



<div id="NotifyContentDiv" class=" modal fade" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-body" id="payment_record_for_delete">
		
	</div>
	<div class="modal-footer">
		<button type="button" data-dismiss="modal" class="btn btn-primary" id="delete">Delete</button>
		<button type="button" data-dismiss="modal" class="btn">Cancel</button>
	</div>
</div>

<div class="right_panel"> <span class="right_panel_close_trigger"></span>
	<div id="loading-jobcapper-slide" style="display: block;"><span class="right_panel_close_trigger"></span></div>
	<h1 class="panel_title"></h1>
	<?php include 'noteSlide.php';?>
	<?php include(SITE_DOCUMENT_THEME_PATH.'/payments/account_form.php');?>
</div>
<?php include 'print_option.php';?>
<?php //include 'paymentSlideJs.php';?>
<?php //include 'jobViewJs.php';?>

<div id="notesContentModal" class="trades_area modal fade" role="dialog">
	<div class="modal-dialog"> 
		
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" style="color:red;font-size:33px">&times;</button>
				<h3>Notes</h3>
			</div>
			<div class="modal-body">
				<table id="NoteTable" class="table zredstyle table-bordered nomar">
					<thead>
						<tr class="header">
							<th> Note </th>
							<th> Date Added </th>
							<th> Time Added </th>
							<th> Uploaded By </th>
						</tr>
					</thead>
					<tbody id="notesContentDiv">
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<div id="delContentModal" class="trades_area modal fade" role="dialog">
	<div class="modal-dialog"> 
		
		<!-- Modal content-->
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" style="color:red;font-size:33px">&times;</button>
				<h3>Payments</h3>
				<div id="alert_msg"> </div>
			</div>
			<div class="modal-body" >
				<table id="NoteTable" class="table zredstyle table-bordered nomar">
					<thead>
						<tr class="header">
							<th class="col-md-20">Date</th>
							<th class="col-md-20">Check</th>
							<th class="col-md-20" >Amount</th>
						</tr>
					</thead>
					<tbody id="delContentDiv" id="delContentDiv">
					</tbody>
				</table>
			</div>
			
			<div class="modal-footer">
				<button type="button" data-dismiss="modal" class="btn btn-primary" id="delete">Delete</button>
				<button type="button" data-dismiss="modal" class="btn">Cancel</button>
			</div>
			
		</div>
	</div>
</div>


<style>
	.btn.greenbtn.export_client {
	font-size: 14px;
	margin-bottom: 8px;
	padding: 3px 22px 9px;
	text-align: center;
	margin-left: 13px;
	}
</style>
