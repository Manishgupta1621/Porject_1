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
				  $clientPhones = getClientAllPhoneNumbers($ClientID);
				  if(isset($clientPhones) ) {
					foreach($clientPhones as $phone){
						echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>";
					}     
				  }?>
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
                <?php /*
		if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= Free_User_Add_LIMIT ){ ?>
                <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Job')" class="btn greenbtn addAction btn-block top-margin" data-id="Add" data-toggle="modal" data-target="#myModal_Add"><i class="fa fa-plus"></i> &nbsp;Add</a>
                <?php }else{ ?>
                <a class="btn greenbtn addAction btn-block top-margin" data-toggle="tooltip" title="Add job" href="<?php echo site_url('client/client_option?action=addjob');?>"><i class="fa fa-plus"></i> &nbsp;Add</a>
                <?php } */?>
                <?php /*?><div class="user_details">
                  <h5><?php echo $assign['InsuranceCompanyName'];?></h5>
                  <?php if($assign['InsuranceCompanyEmail']!="" && $assign['InsuranceCompanyEmail']!=NULL) { ?>
                  <p><?php echo $assign['InsuranceCompanyEmail'];?></p>
                  <?php } 
							$InsuranceCompanyPhone = getInsuranceCompanyPhoneNumbers($assign['InsurenceAdjustorID']);
							if(isset($InsuranceCompanyPhone) ) {
								foreach($InsuranceCompanyPhone as $phone){
									echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>"; 
								}     
							} 
				?>
                </div><?php */?>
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
            <?php /*?><div class="view-job-page-groupSection-1">
              <h3 class="modified_head green"><a href="#">Adjustor</a>
                <div class="circle_icons"> <span title="Add People" class="circle_ico fa fa-plus"></span></div>
              </h3>
              <div class="user_detail_top">
                <div class="user_detail_pic"> <img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" > </div>
                <div class="user_details"> <a href="<?php echo site_url('view-people/'.$assignAdjustor['PersonID']);?>" target="_blank"><?php echo $assignAdjustor['PersonName'];?> </a>
                  <?php if($assignAdjustor['PersonEmail']!="" && $assignAdjustor['PersonEmail']!=NULL) { ?>
                  <p><?php echo $assignAdjustor['PersonEmail'];?></p>
                  <?php } ?>
                  <?php
								$PersonPhones = getPersonPhoneNumbers($assignAdjustor['PersonID']);
								 if(isset($PersonPhones) ) {
								  foreach($PersonPhones as $phone){ 
									  echo '<p>'.$phone['AreaCode']."-".$phone['Number'] ."(".$phone['PhoneType'].")</p>"; 
								  }     
								 }?>
                </div>
              </div>
              <div class="detls-grp">
                <div class="form-group">
                  <?php 
			foreach($getAssignedPerson as $assign) {
				if($assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER ) { ?>
                  <div class="view-job-information-person-info dropdown">
                    <div  class="dropdown-toggle  viewjob-person-heading " data-toggle="dropdown">
                      <?php  if($assign['PersonName']){ echo $assign['PersonName'];  } else {   echo 'NA	<br>';   }   ?>
                    </div>
                  </div>
                  <?php }			} ?>
                </div>
              </div>
            </div><?php */?>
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
                    <td class="col-md-15 col-sm-15 col-xs-15" align="right"><?php echo $JobRecord[0]['ManagementFee'];?> %</td>
                    <td class="col-md-35 col-sm-35 col-xs-35">Company OverHead</td>
                    <td class="col-md-15 col-sm-15 col-xs-15" align="right"><?php echo $JobRecord[0]['OverheadCosts'];?> %</td>
                  </tr>
                  <tr>
                    <td class="col-md-35 col-sm-35 col-xs-35">Rep Comm on Gross</td>
                    <td class="col-md-15 col-sm-15 col-xs-15" align="right"><?php echo $JobRecord[0]['CommissionOnGross'];?>%</td>
                    <td class="col-md-35 col-sm-35 col-xs-35">Rep Comm on Profit</td>
                    <td class="col-md-15 col-sm-15 col-xs-15" align="right"><?php echo $JobRecord[0]['CommissionOnProfit'];?>%</td>
                  </tr>
                </table>
                <font size=2 color='#1e9021'><i>*Percentages in Job Income section are percent of Contract Amount. All others are percent of Client Payments and all are rounded.</i></font> </div>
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
                          <div class="col-xs-25 text-right">$
                            <?php if($ContractAmount!=Null) {  echo number_format ( $ContractAmount,2); }?>
                          </div>
                          <div class="col-xs-25 text-right">100.00%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Client Payments:</div>
                          <div class="col-xs-25 text-right">$<?php echo number_format ($ClientTotalPayment,2);?></div>
                          <div class="col-xs-25 text-right">
                            <?php  echo number_format($Collected,2); ?>
                            %</div>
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
                      <th>Job Income</th>
                      <th align="right" class="text-right">$</th>
                      <th align="right" class="text-right">%</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr >
                      <td width="50%">Contract Amount:</td>
                      <td width="25%" align="right" class="text-right">$
                        <?php if($ContractAmount!=Null) {  echo number_format ( $ContractAmount,2); }?></td>
                      <td width="25%" align="right" class="text-right">100.00%</td>
                    </tr>
                    <tr >
                      <td width="50%">Client Payments:</td>
                      <td width="25%" align="right" class="text-right">$<?php echo number_format ($ClientTotalPayment,2);?></td>
                      <td width="25%" align="right" class="text-right"><?php  echo number_format($Collected,2); ?>
                        % </td>
                    </tr>
                    <tr >
                      <td width="50%">Contract Balance:</td>
                      <td width="25%" align="right" class="text-right">$<?php echo number_format ($ContractBalance, 2);?></td>
                      <td width="25%" align="right" class="text-right"><?php 
     if($ContractBalanceDifference>0){
      echo  round ($ContractBalanceDifference,2);
	 }else {
		 echo '0.00';
		 
	 }
     
     ?>
                        %</td>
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
                          <div class="col-xs-50">Labor From Detail</div>
                          <div class="col-xs-25 text-right">$<?php echo number_format ( $SubContractorTotalPayment,2); ?> </div>
                          <div class="col-xs-25 text-right">
                            <?php  echo number_format($LaborPercentage,2); ?>
                            %</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Material From Detail:</div>
                          <div class="col-xs-25 text-right">$
                            <?php if($VendorTotalPayment!="0") { echo number_format ($VendorTotalPayment,2);}else { echo '0.00';} ?>
                          </div>
                          <div class="col-xs-25 text-right">
                            <?php  
     echo number_format($MaterialPercentage,2);
     
     
     ?>
                            %</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Miscellaneous Payments:</div>
                          <div class="col-xs-25 text-right">$<?php echo  number_format($MiscellaneousPaymentTotal,2); ?> </div>
                          <div class="col-xs-25 text-right">
                            <?php  if($ClientTotalPayment!='0' && $MiscellaneousPaymentTotal!="0") { $PermitPercentage = ($MiscellaneousPaymentTotal/$ClientTotalPayment)*100; }
     echo number_format($PermitPercentage,2);
     
     
     ?>
                            %</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Expenses Subtotal:</div>
                          <div class="col-xs-25 text-right">$
                            <?php  echo number_format($SubTotalJobExpenses,2);?>
                          </div>
                          <div class="col-xs-25 text-right"><?php echo number_format($SubTotalJobExpensesPercentage,2);?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Company Overhead:</div>
                          <div class="col-xs-25 text-right">$
                            <?php  echo number_format($officeCost,2);?>
                          </div>
                          <div class="col-xs-25 text-right"><?php echo number_format($officeCostPercentage,2);?>%</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Total Job Expenses:</div>
                          <div class="col-xs-25 text-right">$
                            <?php  echo number_format($TotalJobExpenses,2);
     
     
     ?>
                          </div>
                          <div class="col-xs-25 text-right">
                            <?php  
     echo number_format($TotalJobExpensesPercentage,2);
     
     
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
                      <th>Job Expenses</th>
                      <th align="right" class="text-right">$</th>
                      <th align="right" class="text-right">%</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td width="50%" >Labor From Detail:</td>
                      <td width="25%" align="right" class="text-right">$<?php echo number_format ( $SubContractorTotalPayment,2); ?></td>
                      <td width="25%" align="right" class="text-right"><?php  echo number_format($LaborPercentage,2); ?>
                        %</td>
                    </tr>
                    <tr>
                      <td width="50%" >Material From Detail:</td>
                      <td width="25%" align="right" class="text-right">$
                        <?php if($VendorTotalPayment!="0") { echo number_format ($VendorTotalPayment,2);}else { echo '0.00';} ?></td>
                      <td width="25%" align="right" class="text-right"><?php  
     echo number_format($MaterialPercentage,2);
     
     
     ?>
                        % </td>
                    </tr>
                    <tr>
                      <td width="50%" >Miscellaneous Payments:</td>
                      <td width="25%" align="right" class="text-right">$<?php echo  number_format($MiscellaneousPaymentTotal,2); ?></td>
                      <td width="25%" align="right" class="text-right"><?php  if($ClientTotalPayment!='0' && $MiscellaneousPaymentTotal!="0") { $PermitPercentage = ($MiscellaneousPaymentTotal/$ClientTotalPayment)*100; }
     echo number_format($PermitPercentage,2);
     
     
     ?>
                        %</td>
                    </tr>
                    <tr>
                      <td width="50%" >Expenses Subtotal:</td>
                      <td width="25%" align="right" class="text-right">$
                        <?php  echo number_format($SubTotalJobExpenses,2);?></td>
                      <td width="25%" align="right" class="text-right"><?php echo number_format($SubTotalJobExpensesPercentage,2);?>%</td>
                    </tr>
                    <tr>
                      <td width="50%" >Company Overhead:</td>
                      <td width="25%" align="right" class="text-right">$
                        <?php  echo number_format($officeCost,2);?></td>
                      <td width="25%" align="right" class="text-right"><?php echo number_format($officeCostPercentage,2);?>%</td>
                    </tr>
                    <tr>
                      <td width="50%" >Total Job Expenses:</td>
                      <td width="25%" align="right" class="text-right">$
                        <?php  echo number_format($TotalJobExpenses,2);
     
     
     ?></td>
                      <td width="25%" align="right" class="text-right"><?php  
     echo number_format($TotalJobExpensesPercentage,2);
     
     
     ?>
                        %</td>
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
                          <div class="col-xs-25 text-right"><?php echo number_format($Collected,2); ?> %</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Gross Job Profit:</div>
                          <div class="col-xs-25 text-right">$
                            <?php 
      echo number_format ($GrossJobProfit,2);
     
     ?>
                          </div>
                          <div class="col-xs-25 text-right">
                            <?php   
     echo number_format($GrossJobProfitPercentage,2);
     
     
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
                      <th>Job Profits</th>
                      <th align="right" class="text-right">$</th>
                      <th align="right" class="text-right">%</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td width="50%">Client Payments:</td>
                      <td width="25%" align="right" class="text-right">$
                        <?php 
      echo number_format ($ClientTotalPayment,2);
     
     ?></td>
                      <td width="25%" align="right" class="text-right"><?php   
     echo number_format($Collected,2);
     
     
     ?>
                        %</td>
                    </tr>
                    <tr>
                      <td width="50%">Gross Job Profit:</td>
                      <td width="25%" align="right" class="text-right">$
                        <?php 
      echo number_format ($GrossJobProfit,2);
     
     ?></td>
                      <td width="25%" align="right" class="text-right"><?php   
     echo number_format($GrossJobProfitPercentage,2);
     
     
     ?>
                        %</td>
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
                            <?php   echo number_format($TotalCommissionPercentage,2); ?>
                            %</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Company Share of Profit:</div>
                          <div class="col-xs-25 text-right"><?php echo  "$". number_format($CompanyShareProfit,2); ?> </div>
                          <div class="col-xs-25 text-right"><?php echo  "$". number_format($TotalCompanyJobProfit,2);  ?> %</div>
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
                      <td width="50%">Company Overhead:</td>
                      <td width="25%" align="right" class="text-right"><?php echo "$". number_format($CompanyOverhead,2);?></td>
                      <td width="25%" align="right" class="text-right"><?php echo number_format($CompanyOverheadPercentage,2);?>%</td>
                    </tr>
                    <tr>
                      <td width="50%">Gross Job Profit:</td>
                      <td width="25%" align="right" class="text-right"><?php echo "$". number_format ($GrossJobProfit,2);     ?></td>
                      <td width="25%" align="right" class="text-right"><?php echo number_format($GrossJobProfitPercentage,2);?>%</td>
                    </tr>
                    <tr>
                      <td width="50%">Paid Job Commissions:</td>
                      <td width="25%" align="right" class="text-right"><?php echo  "$". number_format($TotalJobCommissions,2); ?></td>
                      <td width="25%" align="right" class="text-right"><?php   echo number_format($TotalCommissionPercentage,2); ?>
                        % </td>
                    </tr>
                    <tr>
                      <td width="50%">Company Share of Profit:</td>
                      <td width="25%" align="right" class="text-right"><?php echo  "$". number_format($CompanyShareProfit,2); ?></td>
                      <td width="25%" align="right" class="text-right"></td>
                    </tr>
                    <tr>
                      <td width="50%" >Total Company Job Profit:</td>
                      <td width="25%" align="right" class="text-right"><?php echo  "$". number_format($TotalCompanyJobProfit,2);  ?></td>
                      <td width="25%" align="right" class="text-right"></td>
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
                          <div class="col-xs-25 text-right">$
                            <?php   
echo number_format($TotalRepCommission,2);?>
                          </div>
                          <div class="col-xs-25 text-right">
                            <?php     echo number_format($TotalRepCommissionPercentage,2);?>
                            %</div>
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
  } else { echo '0.00';} ?>
                            %</div>
                        </div>
                        <div class="single_row clearfix">
                          <div class="col-xs-50">Draw Available:</div>
                          <div class="col-xs-25 text-right">$
                            <?php
     echo  number_format ($AvailableDrawAmount,2);  
     ?>
                          </div>
                          <div class="col-xs-25 text-right">
                            <?php   echo number_format($AvailableDrawAmountnPercentage,2);?>
                            %</div>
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
                      <td width="50%">Total Job Commission Earned:</td>
                      <td width="25%" align="right" class="text-right">$
                        <?php   
echo number_format($TotalRepCommission,2);?></td>
                      <td width="25%" align="right" class="text-right"><?php     echo number_format($TotalRepCommissionPercentage,2);?>
                        %</td>
                    </tr>
                    <tr>
                      <td width="50%">Paid Job Commissions:</td>
                      <td width="25%" align="right" class="text-right"><?php  echo '$'.number_format($CommissionPaid,2);?></td>
                      <td width="25%" align="right" class="text-right"><?php   echo number_format($TotalCommissionPercentage,2); ?></td>
                    </tr>
                    <tr>
                      <td width="50%">Commission Balance:</td>
                      <td width="25%" align="right" class="text-right">$<?php echo number_format($CommissionBalanceDueRep,2);?></td>
                      <td width="25%" align="right" class="text-right"><?php  
  if($CommissionBalanceDueRepPercentage > 0) {
     echo number_format($CommissionBalanceDueRepPercentage,2);
  } else { echo '0.00';} ?>
                        %</td>
                    </tr>
                    <tr>
                      <td width="50%">Draw Available:</td>
                      <td width="25%" align="right" class="text-right">$
                        <?php
     echo  number_format ($AvailableDrawAmount,2);  
     ?></td>
                      <td width="25%" align="right" class="text-right"><?php   echo number_format($AvailableDrawAmountnPercentage,2);?>
                        %</td>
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
                        <div class="col-xs-25 text-right">
                          <?php 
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
                    <td width="50%" >Management Commission:</td>
                    <td width="25%" align="right" class="text-right"><?php 
     echo number_format($ManagementCommission,2);
     
     ?></td>
                    <td width="25%" align="right" class="text-right"><?php 
     echo number_format($ManagementCommissionPercentage,2);
     
     ?>
                      %</td>
                  </tr>
                </tbody>
              </table>
              <div class="col-md-82 margin-bottom-25"></div>
            </div>
            <?php } ?>
          </div>