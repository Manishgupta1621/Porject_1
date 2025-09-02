<?php 
//pr($JobRecord); die;
   
   ?>

<?php include('jobJS.php');?>
<!--------- script for toggle --------->
				<script>
				$(document).ready(function(){
				$(".dropdown").hover(            
					function() {
						$('.dropdown-menu', this).not('.in .dropdown-menu').stop( true, true ).slideDown("fast");
						$(this).toggleClass('open');        
					},
					function() {
						$('.dropdown-menu', this).not('.in .dropdown-menu').stop( true, true ).slideUp("fast");
						$(this).toggleClass('open');       
					}
				);
			});
			</script>
	 <!--------- script for toggle end --------->

<script type='text/javascript'>
   $(function(){
    function openPrintWindow(url, name, specs) {   
      var printWindow = window.open(url, name, specs);   
      var printAndClose = function () {   
if (printWindow.document.readyState == 'complete') {   
  clearInterval(sched);   
  /*printWindow.print();   
  printWindow.close();   */
       }   
      }     
var sched = setInterval(printAndClose, 500);   
     };
   jQuery(document).ready(function ($) {   
     $(".test").on("click", function (e) {   
      var myUrl = $(this).attr('data-url');   
 e.preventDefault();   
      openPrintWindow(myUrl, "to_print", "scrollbars=yes,width=1600,height=1600,_blank");
        });   
   });  
   
   });
   
   
   function jobList(clientID){  
   
    $.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('jobs/clientJobList');?>",   
      data: {clientID : clientID},  
      success: function(resp){   
        $('#myModal_1').html(resp).modal();   
        $('.modal-dialog').css('width', '70%');   
      }   
    });   
   } 
 </script>
<div id="vendorpage" class="viewjob">
   <div class="maintopbg jobbg1">
      <div class="col-md-25 advance-search fright">
 <a class="btn blackbtn btn-action test"  data-url= "<?php echo site_url('jobs/viewjob/'.$JobRecord[0]['JobBaseID'].'?print=yes');?>">Print</a>
 

 <a class="btn redbtn btn-action btn-mngnno" href="<?php echo site_url('client/client_option?action=addjob');?>">Add Job</a>
      </div>
      <div class="ztitlesep bgblue col-md-23">
 <h2>View Job # <?php echo $JobRecord[0]['JobNumber']?> – <?php echo $JobRecord[0]['ClientName']?></h2>
      </div>
      <div class="clear invis"></div>
   </div>
  <div class="container">
     <div class="row margin-top-25">
      <div class="text-left zdisplaying col-md-7" ><a href="javascript:void(0)" onclick="jobList('<?php echo $JobRecord[0]['ClientID'];?>')"><?php echo $countClientJob;?> </a></div>
      <div class="text-left zdisplaying col-md-20" >
 Job Number : <?php echo $JobRecord[0]['JobNumber'];?>
      </div>
	  <div class="text-left zdisplaying col-md-10" >
 Claim # <?php if($JobRecord[0]['ClaimNumber']!="") { echo $JobRecord[0]['ClaimNumber']; } else { echo 'N/A';}?>
      </div>
	  
	  
      <div class="text-left zdisplaying col-md-50" >
 Job Address : <?php echo getClientAddress($JobRecord[0]['ClientID']);?>
      </div>
      <div class="clear"></div>
      
<div class="viewJobTopHeader">
 	<div class="groupSection-1">
    	<h3><a href="<?php echo site_url('view-client/'.$JobRecord[0]['ClientID']);?>">Client</a></h3>
        <div class="detls-grp">
			<div class="form-group">
				<label>Name</label>
				<span><?php if($JobRecord[0]['ClientName']){ echo $JobRecord[0]['ClientName']."<br>"; } else {   echo 'na<br>';     }?></span>
			</div>
			<div class="form-group">
				<label>Email</label>
				<?php if($JobRecord[0]['ClientEmail']){ ?>
						<a href="mailto:<?php echo $JobRecord[0]['ClientEmail'];?>" style="text-decoration:underline;"><?php  echo $JobRecord[0]['ClientEmail']."<br>";?></a>
				<?php } else { echo 'na<br>';}  ?>
			</div>
			<div class="form-group">
				<label>Home</label>				
				<?php $clientPhones = getClientAllPhoneNumbers($JobRecord[0]['ClientID']);?>
				 <span><?php $homePhoneCount = 0;
					 if(isset($clientPhones) ) {
					  foreach($clientPhones as $phone){      
						if($phone['PhoneType']==PHONE_HOME_VALUE){     
						  echo $phone['AreaCode']."-".$phone['Number'] ."<br>";     
						  $homePhoneCount++;
						}     
					  }     
					 } 
					 if($homePhoneCount == 0){		 
						 echo 'NA';
					 }
				?>
				</span>
			</div>
			<div class="form-group">
				<label>Cell</label>
				<span><?php $CellPhoneCount = 0;
				if(isset($clientPhones) ) {
					foreach($clientPhones as $phone){      
						if($phone['PhoneType']==PHONE_CELL_VALUE){     
							echo $phone['AreaCode']."-".$phone['Number'] ."<br>";     
							$CellPhoneCount++;
						}     
					}     
				} 
				if($CellPhoneCount == 0){		 
					echo 'NA';
				}
			?>
	 </span>
			</div>
        </div>
 	</div>
	
	<div class="groupSection-1">
    	<h3><a href="#<?php //echo site_url('view-people/'.$JobRecord[0]['SalePersonID']);?>">Sales Rep.</a></h3>
        <div class="detls-grp">
			<div class="form-group">
			
			<?php //pr($getAssignedPerson);
			
			foreach($getAssignedPerson as $assign) {
														if($assign['RoleID']== COMPANY_ROLE_SALEPERSON ) { ?>
		<div class="view-job-information-person-info dropdown">
					<div  class="dropdown-toggle  viewjob-person-heading " data-toggle="dropdown"><?php
					 if($assign['PersonName']){      
					  echo $assign['PersonName'];     
					 } else {     
					  echo 'NA	<br>';     
					 }     
					 ?></div>
					 <ul class="dropdown-menu" role="menu">
						<div class="col-md-100">
							<div class="user_detail_top">
							   <div class="user_details">            
								<a href="<?php echo site_url('view-people/'.$assign['PersonID']);?>" target="_blank"><?php echo $assign['PersonName'];?>
								  </a>         
								<?php if($assign['PersonEmail']!="" && $assign['PersonEmail']!= NULL && $assign['PersonEmail']!= 'NULL') { ?>
								<p><?php echo $assign['PersonEmail'];?></p> <?php } ?>
								<?php
								$SalePersonPhones = getPersonPhoneNumbers($assign['PersonID']);
								if(isset($SalePersonPhones) ) {
									foreach($SalePersonPhones as $phone){ 
										echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
									}     
								} 
								?>								
								</div>
								<div class="user_detail_pic">
									<img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" >
								</div>
								
							</div>
						</div>
					 </ul>     
					 
					 
				</div>
															
														<?php }														
														} ?>
			</div>			
        </div>
 	</div>
	
	<div class="groupSection-1">
    	<h3><a href="<?php //echo site_url('view-people/'.$JobRecord[0]['AdjustorPersonID']);?>">Ins.info </a></h3>
        <div class="detls-grp">
			<div class="form-group">			
			<?php 
			foreach($getAssignedPerson as $assign) {
				if($assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER ) { ?>
		<div class="view-job-information-person-info">
					<div  class="dropdown-toggle dropdown viewjob-person-heading " data-toggle="dropdown">
					<?php if($assign['InsuranceCompanyName']){ echo $assign['InsuranceCompanyName'];   } else {   echo 'NA	<br>'; }   ?>
					 <ul class="dropdown-menu" role="menu">
						<div class="col-md-100">
							<div class="user_detail_top">
							   <div class="user_details">            
								<h5><?php echo $assign['InsuranceCompanyName'];?></h5>            
							<?php if($assign['InsuranceCompanyEmail']!="" && $assign['InsuranceCompanyEmail']!=NULL) { ?><p><?php echo $assign['InsuranceCompanyEmail'];?></p> <?php } 
							$InsuranceCompanyPhone = getInsuranceCompanyPhoneNumbers($assign['InsurenceAdjustorID']);
							if(isset($InsuranceCompanyPhone) ) {
								foreach($InsuranceCompanyPhone as $phone){
									echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>"; 
								}     
							} 
				?>	</div>
						<div class="user_detail_pic"></div>								
							</div>
						</div>
					 </ul>     					 
					 </div>
				</div>	<?php }		} ?>
			</div>
			
        </div>
 	</div>
	
	<div class="groupSection-1">
    	<h3><a href="<?php //echo site_url('view-people/'.$JobRecord[0]['AdjustorPersonID']);?>">Adjustor</a></h3>
        <div class="detls-grp">
			<div class="form-group">
			<?php 
			foreach($getAssignedPerson as $assign) {
				if($assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER ) { ?>
		<div class="view-job-information-person-info dropdown">
					<div  class="dropdown-toggle  viewjob-person-heading " data-toggle="dropdown">
					<?php  if($assign['PersonName']){ echo $assign['PersonName'];  } else {   echo 'NA	<br>';   }   ?>
					 </div>
					 <ul class="dropdown-menu" role="menu">
						<div class="col-md-100">
							<div class="user_detail_top">
							   <div class="user_details">            
								<a href="<?php echo site_url('view-people/'.$assign['PersonID']);?>" target="_blank"><?php echo $assign['PersonName'];?>
								  </a>       
							<?php if($assign['PersonEmail']!="" && $assign['PersonEmail']!=NULL) { ?><p><?php echo $assign['PersonEmail'];?></p> <?php } ?>
								<?php
								$PersonPhones = getPersonPhoneNumbers($assign['PersonID']);
								 if(isset($PersonPhones) ) {
								  foreach($PersonPhones as $phone){ 
									  echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>"; 
								  }     
								 }?>
								</div>
								<div class="user_detail_pic">
									<img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" >
								</div>
							</div>
						</div>
					 </ul>
					
				</div>	<?php }			} ?>
			</div>			
        </div>
 	</div>	
 </div>
 

      <div class="col-md-50 viwCstmcls">
 <div class="col-md-100">
<label class="col-md-19 margin-bottom-11">Cap Date:</label>
<div class="col-md-30 margin-bottom-11">
<span id="capjobshow"><?php if( $JobRecord[0]['CapDate'] == null) { echo 'Not Capped';}else { echo  'Job Capped '.mdate($this->config->item('dateFormatString'),strtotime($JobRecord[0]['CapDate'])) ;}?></span>
 </div>
  <?php if(check_privileges('view-job-capped-job')==true){ ?>
<div class="col-md-19 margin-bottom-11">

<a href="#" class="nomar btn redbtn btn-primary btn-xs" onclick="updatejobCapbyView(<?php echo $JobRecord[0]['JobBaseID'] ?>);">Cap Now</a>
 </div>
  <?php } ?>
 </div>
 <?php if(check_privileges('job-status')==true){ ?>
 <div class="col-md-100">
<label class="col-md-19 margin-bottom-11">Job Status:</label>         
<span id="" class="col-md-30 margin-bottom-11">

   <select class="form-control " name="jobStatus_ID" id="jobStatus_ID">
  <?php foreach($JobStatus as $rec) {
     $seletedStatus = '';
     if($JobRecord[0]['JobStatus_ID']==$rec['JobStatusID']){              
      $seletedStatus = 'selected="selected"';
     }
     ?>
  <option value="<?php echo $rec['JobStatusID'];?>" <?php echo $seletedStatus;?>><?php echo $rec['JobStatusName'];?></option>
  <?php } ?>            
   </select>
   
   
</span>
<label class="col-md-19 margin-bottom-11"><input type="button" value="Update" onclick="updatejobstatus('<?php echo $JobRecord[0]['JobID'];?>
');" class="btn nomar blackbtn"></label>

 </div>
 
  <?php } else {  ?>
  
  
   <div class="col-md-100">
<label class="col-md-19 margin-bottom-11">Job Status:</label>         
<span id="" class="col-md-30 margin-bottom-11"><?php  echo  $JobRecord[0]['JobStatusName'];?></span>

 </div>
		
	<?php } ?>

 <div class="col-md-100">
<div class="border-outer-table greybg">
   <table class="table zredstyle">
  <tr>
  </tr>
  <tr>
     <td>Manager Commissions</td>
     <td  align="right"><?php echo $JobRecord[0]['ManagementFee'];?> %</td>
     <td>Company OverHead</td>
     <td align="right"><?php echo $JobRecord[0]['OverheadCosts'];?> %</td>
  </tr>
 
  <tr>
     <td>Rep Comm on Gross</td>
     <td align="right"><?php echo $JobRecord[0]['CommissionOnGross'];?>%</td>
     <td>Rep Comm on Profit</td>
     <td align="right"><?php echo $JobRecord[0]['CommissionOnProfit'];?>%</td>
  </tr>
  
  <?php 
  if(check_privileges('edit-job')==true){ ?>
  <tr>
     <td>
<a class="btn redbtn btn-primary btn-md btn-block" href="<?php echo site_url('edit-job/'.$JobRecord[0]['JobBaseID'].'/view');?>">Edit</a>
     </td>
          <td colspan="3">&nbsp;

     </td>
  </tr>
  <?php } ?>
   </table>
</div>
 </div>
 <div class="col-md-100">
<table class="table zredstyle">
   <tr>
  <font size=2 color='blue'><i>*Percentages in <U>Job Income</U> section are percent of <U>Contract Amount</U>. All others are percent of <U>Client Payments</U> and all are rounded.</i></font>
   </tr>
   <h2 class="title margin-top-25">Job Income</h2>
   <tr style="font-weight:bold;">
  <td width="50%">Contract Amount:</td>
  <td width="25%" align="right">$<?php if($JobRecord[0]['ContractAmount']!=Null) {  echo number_format ( $JobRecord[0]['ContractAmount'],2); }?></td>
  <td width="25%" align="right">100.00%</td>
   </tr>
   <tr style="font-weight:bold;">
  <td width="50%">Client Payments:</td>
  <td width="25%" align="right">$<?php echo number_format ($ClientTotalPayment,2);?></td>
  <td width="25%" align="right">
     <?php  echo number_format($Collected,2); ?>%
  </td>
   </tr>
   <tr style="font-weight:bold;">
  <td width="50%">Contract Balance:</td>
  <td width="25%" align="right">$<?php echo number_format ($ContractBalance, 2);?></td>
  <td width="25%" align="right">
  <?php 
     if($ContractBalanceDifference>0){
      echo  round ($diff,2);
	 }else {
		 echo '0.00';
		 
	 }
     
     ?>%</td>
   </tr>
</table>
 </div>
 <div class="col-md-100">
<table class="table zredstyle">
   <h2 class="title margin-top-25">Job Expenses</h2>
   <tr>
  <td width="50%" style="font-weight:bold;">Labor From Detail:</td>
  <td width="25%" align="right" style="font-weight:bold;">$<?php echo number_format ( $SubContractorTotalPayment,2); ?></td>
  <td width="25%" align="right" style="font-weight:bold;"><?php  echo number_format($LaborPercentage,2); ?>%</td>
   </tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Material From Detail:</td>
  <td width="25%" align="right" style="font-weight:bold;">$<?php if($VendorTotalPayment!="0") { echo number_format ($VendorTotalPayment,2);}else { echo '0.00';} ?></td>
  <td width="25%" align="right" style="font-weight:bold;"><?php  
     echo number_format($MaterialPercentage,2);
     
     
     ?>%
  </td>
   </tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Miscellaneous Payments:</td>
  <td width="25%" align="right" style="font-weight:bold;">$<?php echo  number_format($MiscellaneousPaymentTotal,2); ?></td>
  <td width="25%" align="right" style="font-weight:bold;"><?php  if($ClientTotalPayment!='0' && $MiscellaneousPaymentTotal!="0") { $PermitPercentage = ($MiscellaneousPaymentTotal/$ClientTotalPayment)*100; }
     echo number_format($PermitPercentage,2);
     
     
     ?>%</td>
   </tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Company Overhead:</td>
  <td width="25%" align="right" style="font-weight:bold;">$<?php  echo number_format($officeCost,2);?>
  </td>
  <td width="25%" align="right" style="font-weight:bold;"><?php echo number_format($officeCostPercentage,2);?>%</td>
   </tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Total Job Expenses:</td>
  <td width="25%" align="right" style="font-weight:bold;">$<?php  echo number_format($TotalJobExpenses,2);
     
     
     ?>  </td>
  <td width="25%" align="right" style="font-weight:bold;"><?php  
     echo number_format($TotalJobExpensesPercentage,2);
     
     
     ?>%</td>
   </tr>
</table>
 </div>
 <div class="col-md-100">
<table class="table zredstyle">
   <h2 class="title margin-top-25">Job Profits</h2>
   <tr>
  <td width="50%" style="font-weight:bold;">Gross Job Profit:</td>
  <td width="25%" align="right" style="font-weight:bold;">$<?php 
      echo number_format ($GrossJobProfit,2);
     
     ?></td>
  <td width="25%" align="right" style="font-weight:bold;"><?php   
     echo number_format($GrossJobProfitPercentage,2);
     
     
     ?>%</td>
   </tr>
</table>
 </div>
 <?php if(check_privileges('Job-Owner-View')==true) { ?>
 <div class="col-md-100 greybg border-outer-table">
<table class="table zredstyle">
   <h2 style="text-align:center">Owner View</h2>
   <tr>
  <td width="50%" style="font-weight:bold;">Company Overhead:</td>
  <td width="25%" align="right" style="font-weight:bold;">
     <?php echo "$". number_format($CompanyOverhead,2);?>
  </td>
  <td width="25%" align="right" style="font-weight:bold;"><?php echo number_format($CompanyOverheadPercentage,2);?>%</td>
   </tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Gross Job Profit:</td>
  <td width="25%" align="right" style="font-weight:bold;"><?php echo "$". number_format ($GrossJobProfit,2);     ?></td>
  <td width="25%" align="right" style="font-weight:bold;"><?php echo number_format($GrossJobProfitPercentage,2);?>%</td>
   </tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Total Job Commissions:</td>
  <td width="25%" align="right" style="font-weight:bold;">
     <?php echo  "$". number_format($TotalJobCommissions,2); ?>
  </td>
  <td width="25%" align="right" style="font-weight:bold;">
     <?php   echo number_format($TotalCommissionPercentage,2); ?>%
  </td>
   </tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Company Share of Profit:</td>
  <td width="25%" align="right" style="font-weight:bold;">
     <?php echo  "$". number_format($CompanyShareProfit,2); ?>
  </td>
  <td width="25%" align="right" style="font-weight:bold;"></td>
   </tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Total Company Job Profit:</td>
  <td width="25%" align="right" style="font-weight:bold;">
     <?php echo  "$". number_format($TotalCompanyJobProfit,2);  ?>
  </td>
  <td width="25%" align="right" style="font-weight:bold;"></td>
   </tr>
</table>
 </div>
 <?php } ?>
 
 <?php if(check_privileges('view-rep-commission')==true) { ?> 
 <div class="col-md-100">
<table class="table zredstyle">
   <h2 class="title margin-top-25">Rep Commissions</h2>
   <tr></tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Total Job Commission Earned:</td>
  <td width="25%" align="right" style="font-weight:bold;">$<?php   

echo number_format($TotalRepCommission,2);



?>
  </td>
  <td width="25%" align="right" style="font-weight:bold;"><?php   
     echo number_format($TotalRepCommissionPercentage,2);
     
     ?>%</td>
   </tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Payments From Detail:</td>
  <td width="25%" align="right" style="font-weight:bold;">
     <?php   
		echo '$'.number_format($CommissionPaid,2);
		?>
  </td>
   </tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Commission Balance:</td>
  <td width="25%" align="right" style="font-weight:bold;">$<?php echo number_format($CommissionBalanceDueRep,2);?> </td>
  <td width="25%" align="right" style="font-weight:bold;"><?php  
 
  
  if($CommissionBalanceDueRepPercentage > 0) {
     echo number_format($CommissionBalanceDueRepPercentage,2);
  } else { echo '0.00';}
     
     ?>%</td>
   </tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Draw Available:</td>
  <td width="25%" align="right" style="font-weight:bold;">$<?php 
     
     echo  number_format ($AvailableDrawAmount,2);  
     
     ?>           </td>
  <td width="25%" align="right" style="font-weight:bold;"><?php  
     echo number_format($AvailableDrawAmountnPercentage,2);
     
     ?>%</td>
   </tr>
</table>
 </div>
 <?php } ?>
 
 <?php if(check_privileges('view-management-commission')==true) { ?>
 <div class="col-md-100">
<table class="table zredstyle">
   <h2 class="title margin-top-25">Management Commissions</h2>
   <tr></tr>
   <tr>
  <td width="50%" style="font-weight:bold;">Management Commission:</td>
  <td width="25%" align="right" style="font-weight:bold;"><?php 
     echo number_format($ManagementCommission,2);
     
     ?> </td>
  <td width="25%" align="right" style="font-weight:bold;"><?php 
     echo number_format($ManagementCommissionPercentage,2);
     
     ?>%</td>
   </tr>
</table>
<div class="col-md-82 margin-bottom-25">
   <!--<a class="btn btn-primary btn-md btn-block" href="#">Create scenario from this job</a> THIS NEEDS TO BE IMPLEMENTED PHASE II, DW-->
</div>
 </div>
 <?php } ?>
      </div>
      <div class="col-md-50 head_mrgn viwCstmcls">
 <div class="col-md-100 margin-bottom-25">
 
<?php include 'view-job-payments/client-payment.php';?>
<?php include 'view-job-payments/material-payment.php';?>
<?php include 'view-job-payments/labor-sub-payment.php';?>
<?php include 'view-job-payments/miscellaneous.php';?>
<?php include 'view-job-payments/sales-rep-payment.php';?>

<?php include 'view-job-payments/manager-payment.php';?>
 
      </div>
   </div>
   <div class="notmanagepayment">
      <div class="col-md-50 margin-bottom-25">
 <h2 class="col-md-100 text-center"><strong>Notes:</strong></h2>
  <table id="NoteTable" class="table zredstyle table-bordered nomar">
     <thead>
<tr class="header">
   <th>  Note   </th>
   <th>  Date Added   </th>
   <th>  Time Added   </th>
   <th>  Uploaded By   </th>
   <th>  Action   </th>
</tr>
     </thead>
     <tbody>
<?php       if(isset($Notes) && $Notes!="") {
   foreach($Notes as $record) { ?>
<tr id="Note_TR_<?php echo $record['noteID'];?>">
   <td width="25%">
  <div id="Note_<?php echo $record['noteID'];?>"><?php echo $record['Note'];?>
 <input type="hidden" name="NoteValue_<?php echo $record['noteID'];?>" id="NoteValue_<?php echo $record['noteID'];?>" value="<?php echo $record['Note'];?>">
  </div>
   </td>
   <td width="16%"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></td>
   <td width="16%"><?php echo  mdate('%g:%i %A',strtotime($record['CreatedAt']));?></td>
   <td width="17%"><?php echo $record['Username'];?></td>
   <td width="26%"><a class='' href="javascript:void(0)" onclick="edit_job_note(<?php echo $record['noteID'];?>);"><span class="glyphicon glyphicon-edit glyphiconEditCstm"></span></a> <a  class="" href="javascript:void(0)" onclick="delete_job_note(<?php echo $record['noteID'];?>);"><span class="glyphicon glyphicon-trash glyphiconTrashCstm"></span></a></td>
</tr>
<?php } } else {?>
<tr id="Note_TR_No_Notes">
   <td colspan="5"> No Notes Found</td>
</tr>
<?php } ?>
     </tbody>
  </table>

 <div class="col-md-100 margin-top-7"></div>
 <div class="col-md-100 margin-top-4">
<div class="row margin-top-5">
   <div class="col-md-17">
  <a class='btn btn-primary btn-xs redbtn' href="javascript:void(0)" onclick="new_notes();">Add Notes</a>
   </div>
   <div><a href="#" class="btn btn-primary btn-xs blackbtn marginbtomnoneri ">Show all</a></div>
</div>
 </div>
      </div>
      <div class="col-md-50 margin-bottom-25">
 <h2 class="col-md-100 text-center"><strong>Documents:</strong></h2>
  <table id="DocumentTable" class="nomar table zredstyle table-bordered">
     <thead>
<tr class="header">
   <th>  Name   </th>
   <th>  Date Added   </th>
   <th>  Time Added   </th>
   <th>  Uploaded By   </th>
   <th>  Action   </th>
</tr>
     </thead>
     <tbody>
<?php       if(isset($Documents) && $Documents!="") {
   foreach($Documents as $record) {
   
   ?>
<tr id="Document_TR_<?php echo $record['DocumentID'];?>">
   <td width="35%"><a href="<?php echo base_url();?>assets/Jobs/<?php echo $JobRecord[0]['JobID'];?>/<?php echo $record['DocumentName'];?>" target="blank"><?php echo $record['DocumentName'];?></a></td>
   <td width="15%"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></td>
   <td width="15%"><?php echo  mdate('%g:%i %A',strtotime($record['CreatedAt']));?></td>
   <td width="20%"><?php echo $record['Username'];?></td>
   <td width="15%"><a  href="javascript:void(0)"  onclick="return delete_job_document(<?php echo $record['DocumentID'];?>);"><span class="glyphicon glyphicon-trash glyphiconTrashCstm"></span></a></td>
</tr>
<?php } } else {?>
<tr id="Document_TR_No_Documents">
   <td colspan="5"> No Documents Found</td>
</tr>
<?php } ?>
     </tbody>
  </table>

 <div class="col-md-100 margin-top-7">
<a class='btn btn-primary btn-xs redbtn' href="javascript:void(0)" onclick="new_document();"> Add Document</a> 
<a href="#" class="btn btn-primary btn-xs blackbtn marginbtomnoneri">Show all</a>
 </div>
      </div>
   </div>
   <?php include 'note.php';?>  
   <?php include 'adddocument.php';?>
</div>
</div><!--end vendor-->
<div class="container">
<?php if(check_privileges('View-Job-User-List')==true) { ?>
<div class="col-md-50 margin-bottom-25">
   <h2 class="col-md-100 text-center"><strong>Users:</strong></h2>
<table class="table zredstyle table-bordered">
   <thead>
  <tr class="header">
     <th>Name     </th>
     <th>Company     </th>
     <th>User Role     </th>
  </tr>
   </thead>
   <tbody>
  <?php       if(isset($JobUserList) && $JobUserList!="") {
     foreach($JobUserList as $record) {
     
     ?>
  <tr >
     <td><?php echo $record['Username'];?> </td>
     <td><?php echo $record['CompanyName'];?></td>
     <td><?php echo $record['UserRole'];?></td>
  </tr>
  <?php } } else {?>
  <tr >
     <td colspan="3"> No Users Found</td>
  </tr>
  <?php } ?>
   </tbody>
</table>

</div>
<?php } ?>


</div><!--end container-->
</div>
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
