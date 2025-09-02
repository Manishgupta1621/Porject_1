<?php include('jobJS.php');?>
<style>
.ui-autocomplete {
	max-height: 230px;
	overflow-y: auto;
	overflow-x: hidden;
}
</style>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script type='text/javascript'>

function getJobforViewJob(){

$.ajax({
		url : '<?php echo site_url('jobs/FindJobByClient');?>',
		dataType: "json",
		method: 'post',
		data: $("#search").serialize(),
		 success: function( data ) {
			 if(data.action=='redirect'){
				location.href = '<?php echo site_url('view-job/');?>/'+data.jobbaseid;
			 }else if(data.action=='popup'){
			 $('#myModal_client_Jobs').html(data.jobcontent).modal();
			 }else{
			 alert('Record not found');
			 }
			 
		}
	});
}



$(document).ready(function(){

<!--Quick Search Client Name and Job# --> 
var isClicked = false;
$('.job_client_view_job').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('jobs/auto_complete_client');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   job_client: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {

					return {

						label: item.Name  ,

						value: item.Name ,

						data : item

					}

				}));
			isClicked = false;
			}



  		});



  	},

 	autoFocus: true, 

  	minLength: 0,

  	select: function( event, ui ) {	

		$('.job_client').val(ui.item.data.Name);	

		$('.client').val(ui.item.data.ClientID);		

	},


	change: function (event, ui) {

         if (ui.item === null) {              

              $('#client').val('');

         }

       }	



  }).click(function (request) {
		isClicked = true;
		$('.job_client_view_job').autocomplete('search').addClass('dropdown_arrow_client_search');
	});


<?php
if(isset($_GET["action"]) && $_GET["action"]=='editpayment'){

		if($_GET["paymenttype"]=='CLT') {
			$type = ROLE_CLIENT ;
			$type1 = 'Client' ;
			$type2 = 'jobViewClientPayment' ;
		}
		if($_GET["paymenttype"]=='SLR') {
			$type = COMPANY_ROLE_SALEPERSON ;
			$type1 = 'Salesrep' ;
			$type2 = 'salespayment' ;
		}
		if($_GET["paymenttype"]=='MGR') {
			$type = COMPANY_ROLE_MANAGER ;
			$type1 = 'Manager' ;
			$type2 = 'managerpayment' ;
		}
		if($_GET["paymenttype"]=='CON') {
			$type = COMPANY_ROLE_SUBCONTRACTOR ;
			$type1 = 'Labor' ;
			$type2 = 'laborpayment' ;
		}
		if($_GET["paymenttype"]=='MIS') {
			$type = ROLE_MISCELLANEOUS ;
			$type1 = 'Misc' ;
			$type2 = 'miscellaneousPayment' ;
		}
		if($_GET["paymenttype"]=='VDR') {
			$type = ROLE_VENDOR ;
			$type1 = 'Material' ;
			$type2 = 'materialpayment' ;
		}

?>

editClientPayment('<?php echo site_url('jobpayment/edit/'.$_GET["paymentid"].'?from=viewjob&param='.$type);?>','<?php echo $type1;?>','<?php echo $type2;?>','<?php echo $_GET["paymentid"];?>',this);

<?php
}
?>
				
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
   
   $(document).on("click","#jobCapperJobPrintOption",function(){
  $("#myModal_Print_Option").modal('show');
   }); 
    
   
 </script>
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
    <div class="">
      <div class="pager_white">
        <div class="col-md-50"> </div>
		
		
		<div class="col-sm-50">
        	<form name="search" id="search" method="get" action="">

                <div class="clearfix col-md-60 col-sm-60 col-xs-60">

                 <div class="slider_content_row_2">

              <div class="slider_txtfield">

                  <input type="text"  class="form-control job_client_view_job job_number" name="client_job" id="client_job" value="<?php echo $this->input->get('client_job');?>" placeholder ="Search By Client, Job Number" >

                  <input type="hidden" name="client" id="client" class="client" value="<?php echo $this->input->get('client');?>">

                  </div></div>

                </div>
				<div class="col-md-35 col-sm-35 col-xs-35">

                  <input type="button" name="search_job" onclick="getJobforViewJob()" class="btn redbtn btn-action" value="Search" >
               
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
		
		
        <div class="clear"></div>
        <div class="viewJobRightHeader col-sm-100 col-xs-100 col-md-50" id="dynamicJobViewLeft">
          <div class="col-md-100">
            <div class="view-job-page-groupSection-1 full">
              <h3 class="modified_head green"><span>Job Number:&nbsp;</span><a href="#"> <?php echo $JobPreset.'-'.$JobNumber;?></a>
                <div class="circle_icons"> <span title="Add People" class="circle_ico fa fa-pencil"></span></div>
              </h3>
              <div class="user_detail_top">
                <div class="col-md-100 col-sm-100 col-xs-100 job_view_details text-left">
                  <div class="user_details" style="margin-left:0"> <a href="<?php echo site_url('view-client/'.$ClientID);?>" target="_blank"><?php echo $ClientName;?></a></div>
                  <div class="clear"></div>
                  <a class="top-margin" href="//maps.google.com/?q=<?php echo encodeURI($JobAddress); ?>" target="map" ><?php echo $JobAddress;
 ?></a>
                  <div class="clear"></div>
				  <?php
				  echo $clientData["Email"];
				  //pr($clientData);
				  $clientPhones = getClientAllPhoneNumbers($ClientID);
				  if(isset($clientPhones) ) {
					foreach($clientPhones as $phone){
						if($phone['Number']!='' && $phone['PhoneType']!=''){
						echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].") </p>";
						}
					}     
				  }
				  
				  
				  
				  ?>
				  
				  
                  <div class="text-right pull-right">
                    <?php 
					if(check_privileges('edit-job')==true){ ?>
                    <a class="btn greenbtn editAction top-margin" data-toggle="tooltip" title="Edit Job" href="<?php echo site_url('edit-job/'.$JobBaseID.'/view');?>"><i class="fa fa-pencil"></i>&nbsp; Settings</a>
                    <?php } ?>
                   <a href="javascript:void(0)" class="btn blackbtn top-margin mobile_only" id="jobCapperJobPrintOption" title="Print your financial data on the page as a report"><i class="fa fa-print"></i> &nbsp;Print Job</a></div>
                </div>
           
              </div>
            </div>
            
            <div class="view-job-page-groupSection-1 full">
              <h3 class="modified_head green"><a href="">Insurance Info </a>
                <div class="circle_icons"> <span title="Add People" class="circle_ico fa fa-plus"></span></div>
              </h3>
              <div class="user_detail_top small_row_release">
                <div class="col-md-32 col-sm-32 col-xs-100 job_view_details text-left">
                  <label>Company</label>
                  <div class="clear"></div><?php 
					echo $assignAdjustor['InsuranceCompanyName'];
					if($assignAdjustor['InsuranceCompanyEmail']!="" && $assignAdjustor['InsuranceCompanyEmail']!=NULL) { ?>
						<p><?php echo $assignAdjustor['InsuranceCompanyEmail'];?></p><?php 
					}
					$InsuranceCompanyPhone = getInsuranceCompanyPhoneNumbers($assignAdjustor['InsuranceAdjustorID']);
					if(isset($InsuranceCompanyPhone) ) {
						foreach($InsuranceCompanyPhone as $phone){
							echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>"; 
						}     
					} ?>
                </div>
                <div class="col-md-32 col-md-offset-2 col-sm-32 col-sm-offset-2 col-xs-100 col-md-offset-0 job_view_details text-left">
                  <label>Adjuster</label>
                  <div class="clear"></div>
                  <a href="<?php echo site_url('view-people/'.$assignAdjustor['PersonID']);?>" target="_blank"><?php echo $assignAdjustor['PersonName'];?> </a>
                  <?php if($assignAdjustor['PersonEmail']!="" && $assignAdjustor['PersonEmail']!=NULL) { ?>
                  <p><?php echo $assignAdjustor['PersonEmail'];?></p>
                  <?php } 
				  $PersonPhones = getPersonPhoneNumbers($assignAdjustor['PersonID']);
				  if(isset($PersonPhones) ) {
					foreach($PersonPhones as $phone){ 
						echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>"; 
					}     
				  }?>
                </div>
                <div class="col-md-32 col-md-offset-2 col-sm-32 col-sm-offset-2 col-xs-100 col-md-offset-0 job_view_details text-left">
                  <label>Claim: #<?php if($ClaimNumber!="") { echo $ClaimNumber; } else { echo 'N/A';}?></label>
                  <div class="clear"></div>
                  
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
                <div class="circle_icons"> <span title="Add People" class="circle_ico fa fa-plus"></span></div>
              </h3>
              <div class="user_detail_top">
                <div class="user_detail_pic"> <img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" > </div>
                <div class="user_details"> <a href="<?php echo site_url('view-people/'.$assignSales['PersonID']);?>" target="_blank"><?php echo $assignSales['PersonName'];?> </a>
                  <?php if($assignSales['PersonEmail']!="" && $assignSales['PersonEmail']!= NULL && $assignSales['PersonEmail']!= 'NULL') { ?>
                  <p><?php echo $assignSales['PersonEmail'];?></p>
                  <?php } ?>
                  <?php
								$SalePersonPhones = getPersonPhoneNumbers($assignSales['PersonID']);
								if(isset($SalePersonPhones) ) {
									foreach($SalePersonPhones as $phone){ 
										echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
									}     
								} 
								?>
                </div>
              </div>
            </div>
            
          </div>
          <div class="viwCstmcls">
            <div class="col-md-50 col-sm-50 col-xs-100 margin-bottom-11">
              <label class="col-md-100 col-sm-100 col-xs-100">Cap Date:</label>
              <div class="col-md-70 col-sm-70 col-xs-70"> <span id="capjobshow">
                <?php if( $CapDate == null) { echo 'Not Capped';}else { echo  'Job Capped '.mdate($this->config->item('dateFormatString'),strtotime($CapDate)) ;}?>
                </span> </div>
              <?php if(check_privileges('view-job-capped-job')==true){ ?>
              <div class="col-md-30 col-sm-30 col-xs-30"> <a href="javascript:void(0)" class="btn greenbtn" style="margin-left:0;" onclick="updatejobCapbyView(<?php echo $JobBaseID; ?>);">Cap Now</a> </div>
              <?php } ?>
            </div>
            <?php if(check_privileges('job-status')==true){ ?>
            <div id="capjob_div" class="success_jc_msg"></div>
            <div class="col-md-50 col-sm-50 col-xs-100 margin-bottom-11">
              <div class="slider_content_row_2">
                <label class="col-md-100">Job Status:</label>
                <div class="col-md-70 col-sm-70 col-xs-70">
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
                <div class="col-md-30 col-sm-30 col-xs-30">
                  <input type="button" value="Update" onclick="updatejobstatus('<?php echo $JobRecord[0]['JobID'];?>
');" class="btn nomar blackbtn">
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
            <div class="col-md-100">
              <div class="block_for_view">
                <table class="table zredstyle smllto blk_table">
                  <tr> </tr>
                  <tr>
                    <td class="col-md-35 col-sm-35 col-xs-35">Manager Commissions</td>
                    <td class="col-md-15 col-sm-15 col-xs-15" align="right"><?php echo $JobRecord[0]['ManagementFee'];?>%</td>
                    <td class="col-md-35 col-sm-35 col-xs-35">Company OverHead</td>
                    <td class="col-md-15 col-sm-15 col-xs-15" align="right"><?php echo $JobRecord[0]['OverheadCosts'];?>%</td>
                  </tr>
                  <tr>
                    <td class="col-md-35 col-sm-35 col-xs-35">Rep Comm on Gross</td>
                    <td class="col-md-15 col-sm-15 col-xs-15" align="right"><?php echo $JobRecord[0]['CommissionOnGross'];?>%</td>
                    <td class="col-md-35 col-sm-35 col-xs-35">Rep Comm on Profit</td>
                    <td class="col-md-15 col-sm-15 col-xs-15" align="right"><?php echo $JobRecord[0]['CommissionOnProfit'];?>%</td>
                  </tr>
                </table>
                <font size=2 color='#1e9021'><i>*Percentages in Job Income section are percent of Contract Amount. All others are percent of Client Payments and all are rounded.</i></font> 
					<a href="<?php echo current_url()?>" class="btn greenbtn" style="margin-left:0;">Actual</a>&nbsp;&nbsp;&nbsp;<a href="<?php echo current_url()?>?cType=Estimate" class="btn greenbtn" style="margin-left:0;">Estimate</a>
				</div>
            </div>
            <div class="col-md-100">
              <div class="block_for_view">
                <div class="mobile_only_table mobile_accordian">
                  <div class="table_data_parent">
                    <div class="accordion">
                      <h3 class="no_actions"><span>Job Income</span><i></i></h3>
                      <div class="table_row">
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Contract Amount:</div>
                          <div class="col-xs-25 text-right">$<?php if($ContractAmount!=Null) {  echo number_format ( $ContractAmount,2); }?>
                          </div>
                          <div class="col-xs-25 text-right">100.00%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Client Payments:</div>
                          <div class="col-xs-25 text-right">$<?php echo number_format ($ClientTotalPayment,2);?></div>
                          <div class="col-xs-25 text-right">
                            <?php  //echo number_format($Collected,2); ?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Contract Balance:</div>
                          <div class="col-xs-25 text-right">$<?php echo number_format ($ContractBalance, 2);?></div>
                          <div class="col-xs-25 text-right">
                            <?php 
     if($ContractBalanceDifference>0){
      echo  round ($ContractBalanceDifference,2);
	 }else {
		 echo '0.00';
		 
	 }
     
     ?>%</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <table class="table zredstyle desktop_table">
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
                      <td width="25%" align="right" class="text-right">$<?php echo number_format ($ContractBalance, 2);?></td>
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
            <div class="col-md-100">
              <div class="block_for_view">
                <div class="mobile_only_table mobile_accordian">
                  <div class="table_data_parent">
                    <div class="accordion">
                      <h3 class="no_actions"><span>Job Expenses</span><i></i></h3>
                      <div class="table_row">
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Labor Total</div>
                          <div class="col-xs-25 text-right">$<?php echo number_format ( $SubContractorTotalPayment,2); ?> </div>
                          <div class="col-xs-25 text-right">
                            <?php  echo number_format($LaborPercentage,2); ?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Material Total:</div>
                          <div class="col-xs-25 text-right">$<?php if($VendorTotalPayment!="0") { echo number_format ($VendorTotalPayment,2);}else { echo '0.00';} ?>
                          </div>
                          <div class="col-xs-25 text-right">
                            <?php  
     echo number_format($MaterialPercentage,2);
     
     
     ?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Other Total:</div>
                          <div class="col-xs-25 text-right">$<?php echo  number_format($MiscellaneousPaymentTotal,2); ?> </div>
                          <div class="col-xs-25 text-right">
                            <?php  number_format($MiscellaneousPaymentPercentage,2)?>%</div>
                        </div>
                        <div class="single_row clearfix ">
                          <div class="col-xs-50">Subtotal:</div>
                          <div class="col-xs-25 text-right">$<?php  echo number_format($SubTotalJobExpenses,2);?>
                          </div>
                          <div class="col-xs-25 text-right"><?php echo number_format($SubTotalJobExpensesPercentage,2);?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Overhead:</div>
                          <div class="col-xs-25 text-right">$<?php  echo number_format($officeCost,2);?>
                          </div>
                          <div class="col-xs-25 text-right"><?php echo number_format($officeCostPercentage,2);?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Total Job Cost:</div>
                          <div class="col-xs-25 text-right">$<?php  echo number_format($TotalJobExpenses,2);
     
     
     ?>
                          </div>
                          <div class="col-xs-25 text-right">
                            <?php  
     echo number_format($TotalJobExpensesPercentage,2);
     
     
     ?>%</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <table class="table zredstyle desktop_table">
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
            <div class="col-md-100">
              <div class="block_for_view">
                <div class="mobile_only_table mobile_accordian">
                  <div class="table_data_parent">
                    <div class="accordion">
                      <h3 class="no_actions"><span>Job Profits</span><i></i></h3>
                      <div class="table_row">
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Client Payments:</div>
                          <div class="col-xs-25 text-right">$ <?php echo number_format ($ClientTotalPayment,2); ?> </div>
                          <div class="col-xs-25 text-right"><?php echo number_format($Collected,2); ?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">- Job Expenses:</div>
                          <div class="col-xs-25 text-right">$<?php 
      echo number_format ($GrossJobProfit,2);
     
     ?>
                          </div>
                          <div class="col-xs-25 text-right">
                            <?php   
     echo number_format($GrossJobProfitPercentage,2);
     
     
     ?>%</div>
                        </div>
						
						<div class="single_row clearfix">
                          <div class="col-xs-50">- Overhead:</div>
                          <div class="col-xs-25 text-right">$<?php  echo number_format($officeCost,2);?></div>
                          <div class="col-xs-25 text-right">
                            <?php echo number_format($officeCostPercentage,2);?>%</div>
                        </div>
						
						
                      </div>
                    </div>
                  </div>
                </div>
                <table class="table zredstyle desktop_table">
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
                      <td width="25%" align="right" class="text-right">$<?php  if($ClientTotalPayment!=0)  { $GrossJobProfit =  $ClientTotalPayment-$TotalJobExpenses;  echo number_format ($GrossJobProfit,2); } else { echo '0.00';} ?></td>
                      <td width="25%" align="right" class="text-right"> <?php if($ClientTotalPayment!='0') { $GrossJobProfitPercentage = ($GrossJobProfit/$ClientTotalPayment)*100; }
		echo number_format($GrossJobProfitPercentage,2);?>%</td>
                    </tr>
                  </tbody>
                </table>
                <div class="clear"></div>
              </div>
            </div>
            <?php if(check_privileges('Job-Owner-View')==true) { ?>
            <div class="col-md-100">
              <div class="block_for_view">
                <div class="mobile_only_table mobile_accordian">
                  <div class="table_data_parent">
                    <div class="accordion">
                      <h3 class="no_actions"><span>Owner View</span><i></i></h3>
                      <div class="table_row">
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Company Overhead</div>
                          <div class="col-xs-25 text-right"><?php echo "$". number_format($CompanyOverhead,2);?> </div>
                          <div class="col-xs-25 text-right"><?php echo number_format($CompanyOverheadPercentage,2);?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Gross Job Profit:</div>
                          <div class="col-xs-25 text-right"><?php echo "$". number_format ($GrossJobProfit,2);     ?> </div>
                          <div class="col-xs-25 text-right"><?php echo number_format($GrossJobProfitPercentage,2);?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Paid Job Commissions:</div>
                          <div class="col-xs-25 text-right"><?php echo  "$". number_format($TotalJobCommissions,2); ?> </div>
                          <div class="col-xs-25 text-right">
                            <?php   echo number_format($TotalCommissionPercentage,2); ?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Company Share of Profit:</div>
                          <div class="col-xs-25 text-right"><?php echo  "$". number_format($CompanyShareProfit,2); ?> </div>
                          <div class="col-xs-25 text-right"><?php echo  "$". number_format($TotalCompanyJobProfit,2);  ?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Total Company Job Profit:</div>
                          <div class="col-xs-25 text-right"><?php echo  "$". number_format($TotalCompanyJobProfit,2);  ?> </div>
                          <div class="col-xs-25 text-right"> </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <table class="table zredstyle desktop_table">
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
                      <td width="25%" align="right" class="text-right"><?php 
					  $TotalRepCommissionJob = 0;
					if($CommissionPaid!=0) {
						$TotalRepCommissionJob =  	($GrossJobProfit *$JobRecord[0]['CommissionOnProfit'] + $ClientTotalPayment * $JobRecord[0]['CommissionOnGross'])/100;
						$TotalRepCommissionJob = $CommissionPaid;
						//echo number_format($TotalRepCommission,2);
					} else { $TotalRepCommissionJob = '0.00'; }
						$ManagementCommissionJob = 	$GrossJobProfit * $JobRecord[0]['ManagementFee']/100;	
						$TotalJobCommissions = $TotalRepCommissionJob + $ManagementCommissionJob;
						echo  "$". number_format($TotalJobCommissions,2);
					?></td>
                      <td width="25%" align="right" class="text-right"><?php 
					if($ClientTotalPayment!='0') { 
					$TotalCommissionPercentage = ($TotalJobCommissions/$ClientTotalPayment)*100;
					echo number_format($TotalCommissionPercentage,2);
				}else{
					echo '0.00';
				}
					  ?>%</td>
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
            <div class="col-md-100">
              <div class="block_for_view">
                <div class="mobile_only_table mobile_accordian">
                  <div class="table_data_parent">
                    <div class="accordion">
                      <h3 class="no_actions"><span>Rep Commissions</span><i></i></h3>
                      <div class="table_row">
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Total Job Commission Earned:</div>
                          <div class="col-xs-25 text-right">$<?php   
echo number_format($TotalRepCommission,2);?>
                          </div>
                          <div class="col-xs-25 text-right">
                            <?php     echo number_format($TotalRepCommissionPercentage,2);?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Paid Job Commissions:</div>
                          <div class="col-xs-25 text-right">
                            <?php  echo '$'.number_format($CommissionPaid,2);?>
                          </div>
                          <div class="col-xs-25 text-right"><?php   echo number_format($TotalCommissionPercentage,2); ?></div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Commission Balance:</div>
                          <div class="col-xs-25 text-right">$<?php echo number_format($CommissionBalanceDueRep,2);?> </div>
                          <div class="col-xs-25 text-right">
                            <?php  
  if($CommissionBalanceDueRepPercentage > 0) {
     echo number_format($CommissionBalanceDueRepPercentage,2);
  } else { echo '0.00';} ?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Draw Available:</div>
                          <div class="col-xs-25 text-right">$<?php
     echo  number_format ($AvailableDrawAmount,2);  
     ?>
                          </div>
                          <div class="col-xs-25 text-right">
                            <?php   echo number_format($AvailableDrawAmountnPercentage,2);?>%</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <table class="table zredstyle desktop_table">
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
					  $CommissionBalanceDueRep =  $TotalRepCommission-$SalespersonTotalPayment;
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
            <div class="col-md-100">
              <div class="mobile_only_table mobile_accordian">
                <div class="table_data_parent">
                  <div class="accordion">
                    <h3 class="no_actions"><span>Rep Commissions</span><i></i></h3>
                    <div class="table_row">
                      <div class="single_row clearfix">
                        <div class="col-xs-50">Management Commission</div>
                        <div class="col-xs-25 text-right">$<?php 
     echo number_format($ManagementCommission,2);
     
     ?>
                        </div>
                        <div class="col-xs-25 text-right">
                          <?php 
     echo number_format($ManagementCommissionPercentage,2);
     
     ?>
                          %</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <table class="table zredstyle desktop_table">
                <thead>
                  <tr>
                    <th>Management Commissions</th>
                    <th align="right" class="text-right">%</th>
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
            <ul class="rtabs rollable" role="tablist">
              <li role="presentation" class="active"><a href="#home" aria-controls="home" role="tab" data-toggle="tab">Payments</a></li>
              <li role="presentation"><a href="#profile" aria-controls="profile" role="tab" data-toggle="tab">notes</a></li>
              <li role="presentation"><a href="#profile2" aria-controls="profile2" role="tab" data-toggle="tab">documents</a></li>
			  <li role="presentation"><a href="#crewjob" aria-controls="crewjob" role="tab" data-toggle="tab">crew</a></li>
			  <li role="presentation"><a href="#invoicejob" aria-controls="invoicejob" role="tab" data-toggle="tab">Invoice</a></li>
              <a href="javascript:void(0)" class="btn blackbtn top-margin desktop_only" id="jobCapperJobPrintOption" title="Print your financial data on the page as a report"><i class="fa fa-print"></i> &nbsp;Print Job</a>
              
            </ul>
            </div>
            
            <!-- Tab panes -->
            <div class="tab-content">
              <div role="tabpanel" class="tab-pane active" id="home">
                <?php include 'view-job-payments/client-payment.php';?>
                <?php include 'view-job-payments/material-payment.php';?>
                <?php include 'view-job-payments/labor-sub-payment.php';?>
                <?php include 'view-job-payments/miscellaneous.php';?>
                <?php include 'view-job-payments/sales-rep-payment.php';?>
                <?php include 'view-job-payments/manager-payment.php';?>
                <div class="clear"></div>
                

    
    
       <script type="text/javascript">

      google.charts.setOnLoadCallback(drawPie);
	  
      function drawPie() {
		  
		  
		  
        var data = google.visualization.arrayToDataTable([
          ['Category', 'Cost', { role: "style" }],
		  
		  <?php echo ($CompanyOverhead >= 0 ? "['Overhead'," . $CompanyOverhead . ", '']," : '') ?>
		  <?php echo ($VendorTotalPayment >= 0 ? "['Materials'," . $VendorTotalPayment . ", '']," : '') ?>
		  <?php echo ($SubContractorTotalPayment >= 0 ? "['Labor'," . $SubContractorTotalPayment . ", '']," : '') ?>
		  <?php echo ($MiscellaneousPaymentTotal >= 0 ? "['Misc.'," . $MiscellaneousPaymentTotal . ", '']," : '') ?>
		  <?php echo ($TotalRepCommission >= 0 ? "['Sales'," . $TotalRepCommission . ", '']," : '') ?>
		  <?php echo ($CompanyShareProfit >= 0 ? "['Profit'," . $CompanyShareProfit . ", '']," : '') ?>
        ]);

        var options = {
          title: 'Expenses to Date',
          is3D: true,
        };
		//The below line actives the pie chart instead of columns.
	    //var chart = new google.visualization.PieChart(document.getElementById('piechart_3d'));
		//chart.draw(data, options);
      
	  }
	  
	  /* Stacked Column Chart */
	  google.charts.setOnLoadCallback(drawStacked);
	  
      function drawStacked() {
		  
	  
    var data = google.visualization.arrayToDataTable([
        ['Expenses', 'Overhead', 'Materials', 'Labor', 'Misc.', 'Sales',
         'Profit', { role: 'annotation' } ],
        ['Job Costs', 
		<?php echo ($CompanyOverhead == '' ? '0' : $CompanyOverhead ) ?>,
		<?php echo ($VendorTotalPayment == '' ? '0' : $VendorTotalPayment )?>,
		<?php echo ($SubContractorTotalPayment == '' ? '0' : $SubContractorTotalPayment )?>,
		<?php echo ($MiscellaneousPaymentTotal == '' ? '0' : $MiscellaneousPaymentTotal )?>,
		<?php echo ($TotalRepCommission == '' ? '0' : $TotalRepCommission )?>,
		<?php echo ($CompanyShareProfit == '' ? '0' : $CompanyShareProfit )?>,
			  ''],
      ]);

	 var view = new google.visualization.DataView(data);
      view.setColumns([0, 1, 2, 3, 4, 5, 6]);


      var options = {
        width: 600,
        height: 400,
        legend: { position: 'top', maxLines: 5 },
        bar: { groupWidth: '75%' },
        isStacked: false,
		 pieSliceText: 'label',
      };
	  
	 /*  var chart = new google.visualization.ColumnChart(document.getElementById("columnChart"));
      chart.draw(view, options); */
	  
	  }
    </script>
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


$pie3dChart = new gPie3DChart(700,300);
$pie3dChart->addDataSet(array($jcChart[0]['data'],$jcChart[1]['data'],$jcChart[2]['data'],$jcChart[3]['data'],$jcChart[4]['data'],$jcChart[5]['data']));
$pie3dChart->setLegend(array($jcChart[0]['legend'],$jcChart[1]['legend'],$jcChart[2]['legend'],$jcChart[3]['legend'],$jcChart[4]['legend'],$jcChart[5]['legend'],));
$pie3dChart->setLabels(array($jcChart[0]['label'],$jcChart[1]['label'],$jcChart[2]['label'],$jcChart[3]['label'],$jcChart[4]['label'],$jcChart[5]['label'],));
$pie3dChart->setColors(array($jcChart[0]['color'],$jcChart[1]['color'],$jcChart[2]['color'],$jcChart[3]['color'],$jcChart[4]['color'],$jcChart[5]['color'],));
 ?>
 <?php if(!empty($ClientTotalPayment) && $TotalCompanyJobProfit>0){ ?>
<div style="text-align:center"><img src="<?php print $pie3dChart->getUrl();  ?>" /><div style="font-weight:bold;color:#FFF;font-size:21px;position:relative;margin-top:-120
px;margin-left:-100px;z-index:1000;margin-top: -129px;"><?php echo '$' . number_format ($ClientTotalPayment, 2, '.', ',') ;?></div></div>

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
                        <?php       if(isset($Documents) && $Documents!="") {
   foreach($Documents as $record) {
   
   ?>
                        <tr id="Document_TR_<?php echo $record['DocumentID'];?>">
                          <td width="35%"><a href="<?php echo base_url()."".$record['Filepath'];?>" target="blank"><?php echo $record['DocumentName'];?></a></td>
                          <td width="15%"><?php echo  mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></td>
                          <td width="15%"><?php echo  mdate('%g:%i %A',strtotime($record['CreatedAt']));?></td>
                          <td width="20%"><?php echo $record['Username'];?></td>
                          <td width="15%"><a title="Delete Document" href="javascript:void(0)"  onclick="return delete_job_document(<?php echo $record['DocumentID'];?>);"><span class="fa fa-close table_ico red_ico"></span></a></td>
                        </tr>
                        <?php } } else {?>
                        <tr id="Document_TR_No_Documents" class="no_data_found">
                          <td colspan="5" class="text-center"><a class='addAction' title="Add Document" href="javascript:void(0)" onclick="new_document();"> <i class="fa fa-plus addAction"></i> Add your first Document</a></td>
                        </tr>
                        <?php } ?>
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
                    <table id="CrewTable" class="common_table">
						<thead>
							<tr class="header">
								<th>Name</th>
								<th>Role</th>
								<th>Job Hours</th>
								<th style="width:110px;">Action</th>
							</tr>
						</thead>
						<tbody id="crewListTableBody">
							<?php echo $jobCrewList?>
							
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
									
									
									
								echo '<tr><td>'.$jobEntityAssingName.'</td><td>'.$jobEntityAssingType.'</td>
								<td><input type="test" style="font-size: 12px !important;" name="jobhour'.$ii.'" id="jobhour'.$ii.'" onblur="updateJobHours(\''.$table_name.'\','.$EntityID.',this.value, this)" onkeyup="updateJobHours(\''.$table_name.'\','.$EntityID.',this.value, this)" value="'.$JobHours.'" > </td>
								<td>&nbsp;</td></tr>';
							
							$ii++;
							
							} ?>
                        </tbody>
                    </table>
                  </div>
                </div>
              </div>
			  <!--Crew Section End-->
            
			
			<!-- Invoice Section Start -->
			
			<div role="tabpanel" class="tab-pane" id="invoicejob">
                <div class="block_for_view">
                  <div id="SuccessAddCrew" class="green"></div> 
                  <div id="SuccessEditCrew" class="green"></div> 
                  <div id="SuccessDeleteCrew" class="green"></div> 
				  <div class="commmonNotesDocumentJOb">
                    <h2 class="modified_head"><span>INVOICES</span>
                      <div class="circle_icons"> 
						<a class='circle_ico fa fa-plus' title="Add Invoice" href="javascript:void(0)" onclick="new_invoice('<?php echo site_url('jobs/addinvoice/'.$JobRecord[0]['JobBaseID']);?>','Add Invoice','jobViewClientPayment');"></a>
					  </div>
                    </h2>
                    <table id="CrewTable" class="common_table">
						<thead>
							<tr class="header">
								<th>Date</th>
								<th>Billed To</th>
								<th>Email</th>
								<th>Invoice #</th>
								<th>Amount Due</th>
								<th style="width:110px;">Action</th>
							</tr>
						</thead>
						<tbody id="invoicePaymentBody">
						<!--<tr id="Note_TR_<?php echo $record['noteID'];?>">
							<td>06/23/16</td>
							<td>John Snow</td>
							<td>JohnK@gmail.com</td>
							<td>1001</td>
							<td>$ 3516.14</td>
							<td> 
							<a class='addAction' title="Add Document" href="javascript:void(0)" onclick="new_document();"> <i class="fa fa-edit table_ico yellow_ico"></i> </a> 
							<a class='addAction' title="Add Document" href="javascript:void(0)" onclick="new_document();"> <i class="fa fa-close table_ico red_ico"></i> </a> 
							<a class='addAction' title="Add Document" href="javascript:void(0)" onclick="new_document();"> <i class="fa fa-print "></i> </a> 
							</td>
							</tr>-->
							
                        </tbody>
                    </table>
                  </div>
                </div>
              </div>
			 
			
			<!-- Invoice Section End -->
			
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
<?php include 'paymentSlideJs.php';?>
<?php include 'jobViewJs.php';?>
<link href="<?php echo SITE_THEME;?>default/assets/css/parsley.css"/>
<script src="<?php echo SITE_THEME;?>default/assets/js/parsley.min.js" type="text/javascript"></script>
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
