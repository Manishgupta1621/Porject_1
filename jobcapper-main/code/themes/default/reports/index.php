<?php //echo "<pre>";print_r($ReportRecords);echo "</pre>"; ?>
<?php 
$showSearchForm = 0;
if(isset($_GET['submit']) && $_GET['submit']!=""){
$showSearchForm = true;
}
?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css">
<script type="text/javascript">	
$(document).ready(function() {
// Datepicker Popups calender to Choose date.
$(function() {
$("#start_date").datepicker();
$( "#start_date" ).datepicker( "option", "dateFormat", ($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/'), '/'))) );
$("#end_date").datepicker();
$( "#end_date" ).datepicker( "option", "dateFormat", ($this->config->item('sitedate'), strtotime(trim(str_replace('-', '/'), '/'))) );
});
$(function(){     
var showSearch = '<?php echo $showSearchForm;?>';
if(showSearch==1){
$( "#SearchFormArea" ).show();
$( ".advance-search" ).hide();
}else{
$( "#SearchFormArea" ).hide();	 
}
$( "#SearchFormShow, .shprc" ).click(function() {
$( "#SearchFormArea" ).slideToggle( "slow" );
$( ".advance-search" ).slideToggle("slow" );
});
$( "#SearchFormHide, .shprc" ).click(function() {
$( "#SearchFormArea" ).slideToggle( "slow" );
if(showSearch==0){
$( ".advance-search" ).slideToggle("slow" );
}else{
$( ".advance-search" ).slideDown();
}
});
});
});	
function deletePayment() {
if (confirm("Are you sure you want to delete this payment?")) {
return true;
}
return false;
}
</script>
<div id="vendorpage">
  <div class="maintopbg jobbg1">
    <div class="container text-center">
      <div class="page-name-display">
        <h2>Reports<strong>Management</strong></h2>
      </div>
      <div class="text-left page-name-btns">
        <input type="button" name="SearchFormShow" id="SearchFormShow" value="Advance Search" class="btn redbtn btn-action">
      </div>
    </div>
    <div class="clear invis"></div>
  </div>
  <div class="table-responsive"> 
    <!--Search Report-->
    
    <div class="container text-center">
      <div class="col-md-100 col-md-offset-0 col-sm-100">
        <div class="panel panel-default brdr_none_pnnel">
          <div id="SearchFormArea" class="panel-body"> <a href="javascript:void(0)" id="SearchFormHide"  class="SearchCancel search_close"> <span class="glyphicon glyphicon-remove-circle pull-right custm-close"></span> </a>
            <div class="advance_forms">
              <h3 class="thin text-center">Filter By:</h3>
              <form name="ReportForm" id="ReportForm" action="" method="get">
                <div class="top-margin clearfix col-xs-100">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Job Status:</label>
                  <div class=" col-md-100">
                  <div class="slider_txtfield">
                    <select class="form-control" name="job_status">
                      <option value="">All</option>
                      <option value="Open" <?php if($this->input->get('job_status')=='Open') { echo 'selected';} ?>>Open</option>
                      <option value="Capped" <?php if($this->input->get('Capped')=='Open') { echo 'selected';} ?>>Capped</option>
                    </select></div>
                  </div>
                  </div>
                </div>
                <div class="col-md-50 col-sm-50 col-xs-100">
                  <div class="top-margin clearfix small_row_release">
                  
                    <label class="col-md-100 full_label"><strong>Date:</strong></label>
                    <div class="row">
                      <div class="col-xs-49 small_row_release"><div class="slider_content_row_2">
                        <label class="col-md-100">Start:</label>
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" class="form-control" name="start_date" id="start_date" value="<?php echo $this->input->get('start_date')?>"></div>
                        </div></div>
                      </div>
                      <div class="col-xs-49 col-xs-offset-2 small_row_release"><div class="slider_content_row_2">
                        <label class="col-md-100">End:</label>
                        <div class="col-md-100">
                        <div class="slider_txtfield">  <input type="text" class="form-control " id="end_date" name="end_date" value="<?php echo $this->input->get('end_date')?>"></div>
                        </div></div>
                      </div>
                    </div>
                  </div>
                  <div class="top-margin clearfix"><div class="slider_content_row_2">
                    <label class="col-md-100">Sales Person:</label>
                    <div class=" col-md-100">
                     <div class="slider_txtfield"> <select class="form-control" name="sales_person">
                        <option value=""></option>
                        <?php foreach($Salesperson as $record) {
$selectedperson = '';
if($this->input->get('sales_person') && $this->input->get('sales_person')==$record['salespersonID']) {
$selectedperson = 'selected="selected"';
}
?>
                        <option value="<?php echo $record['salespersonID'];?>" <?php echo $selectedperson;?>><?php echo $record['SalePersonName'];?></option>
                        <?php } ?>
                      </select></div>
                    </div></div>
                  </div>
                </div>
                <div class="col-md-50 col-sm-50 col-xs-100">
                  <div class="top-margin clearfix small_row_release">
                    <label class="col-md-100 full_label"><strong>Contract Amount:</strong></label>
                    <div class="row">
                      <div class="col-xs-49 small_row_release"><div class="slider_content_row_2">
                        <label class="col-md-100">Start:</label>
                        <div class="col-md-100">
                        <div class="slider_txtfield">  <input type="text" class="form-control" name="start_amount" id="start_amount" placeholder="$" value="<?php echo $this->input->get('start_amount')?>"></div>
                        </div></div>
                      </div>
                      <div class="col-xs-49 col-xs-offset-2 small_row_release"><div class="slider_content_row_2">
                        <label class="col-md-100">End:</label>
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" class="form-control " id="end_amount" name="end_amount" placeholder="$" value="<?php echo $this->input->get('end_amount')?>"></div>
                        </div></div>
                      </div>
                    </div>
                  </div>
                  <div class="top-margin clearfix"><div class="slider_content_row_2">
                    <label class="col-md-100">Manager:</label>
                    <div class=" col-md-100">
                     <div class="slider_txtfield"> <select class="form-control" name="manager">
                        <option value=""></option>
                        <?php foreach($manager as $record) {
$selectedmanager = '';
if($this->input->get('manager') && $this->input->get('manager')==$record['ManagerID']) {	
$selectedmanager = 'selected="selected"';
}
?>
                        <option value="<?php echo $record['ManagerID'];?>" <?php echo $selectedmanager;?>><?php echo $record['ManagerName'];?></option>
                        <?php } ?>
                      </select></div>
                    </div></div>
                  </div>
                </div>
                <div class="clear"></div>
                <div class="col-lg-100 text-center top-margin">
                  <input  class="btn btn-action greenbtn smallbtn" type="submit" value="Get Report" name="submit">
                  <input type="button" name="SearchFormHide" id="SearchFormHide" value="Cancel" class="btn btn-action redbtn smallbtn">
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--Search Report END/--> 
  </div>
  <div class="container text-center" id="reportpage">
    <div class="text-left zdisplaying col-md-17" ><?php echo "Displaying $paging_result_start - $paging_result_end of $paging_result_total";?></div>
    <div class="table-responsive">
      <div class="mobile_only_table mobile_accordian">
        <div class="table_head_parent">
          <div class="table_row txtalighright">
            <div class="table_head"><a  class="jc_black_link" href="<?php echo site_url('reports/index'.$SearchPaging.'&sortfield=jobstatus&sortorder='.$sortOrderJob);?>" title="Click to Sort By Status" > Status
              <?php if($sortOrderJob=='asc' && $showCursor == 'on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderJob=='desc' && $showCursor == 'on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } else {}?>
              </a></div>
            <div class="table_head">Name</div>
            <div class="table_head">Rep</div>
            <div class="table_head">Contract Amount</div>
            <div class="table_head">Collected TO Date</div>
            <div class="table_head">Customer Balance</div>
            <div class="table_head">Company Overhead</div>
            <div class="table_head">Company Share of Job Profit</div>
            <div class="table_head">Overhead + Profit</div>
            <div class="table_head">O &amp; P % of Contract</div>
            <div class="table_head">Estimated Commission</div>
            <div class="table_head">Commission Paid to Date</div>
            <div class="table_head">Commission Balance</div>
            <div class="table_head">Draw Available</div>
            <div class="table_head">Commission as % of Gross</div>
          </div>
        </div>
        <div class="table_data_parent">
          <div class="accordion">
            <?php if(isset($ReportRecords) && $ReportRecords!="") { 

//pr($ReportRecords);
foreach($ReportRecords as $record){
	
$officeCost = 0; 
$GrossJobProfit = 0;
$ClientTotalPayment = $record['ClientPayment'];
$ContractAmount = $record['ContractAmount'];
$VendorTotalPayment = $record['VenodrTotalPayment'];
$SalespersonTotalPayment = $record['SalesTotalPayment'];
$SubContractorTotalPayment = $record['SubContractorTotalPayment'];
$Permit = $record['Permit'];	
$OverheadCost = $record['OverheadCosts'];	
$GrossLeadCostPercentage = $record['GrossLeadCostPercentage'];	
$FixedLeadCost = $record['FixedLeadCost'];	
if($ClientTotalPayment!="0") {
$officeCost = ($ClientTotalPayment * ($OverheadCost + $GrossLeadCostPercentage)/100) + $FixedLeadCost;	
}
$OverheadCosts = ($ClientTotalPayment * ($OverheadCost )/100) ;
$TotalJobExpenses =  $VendorTotalPayment + $SubContractorTotalPayment + $Permit + $officeCost;	
if($record['CapDate']!=null) { $jobStatus =  'Capped';} else { $jobStatus =  'Open';}
if($ClientTotalPayment!=0) { $GrossJobProfit =  $ClientTotalPayment-$TotalJobExpenses; } 
$ManagementCommission = 	$GrossJobProfit * $record['ManagementFee']/100;
$TotalRepCommission =  	($GrossJobProfit * $record['CommissionOnProfit'] + $ClientTotalPayment * $record['CommissionOnGross'])/100;
if($jobStatus!='Capped') { 
$CompanyShareJobProfit =  '0';
} else {
$CompanyShareJobProfit =  $GrossJobProfit-($TotalRepCommission+$ManagementCommission);
}
$overHeadNprofit = $CompanyShareJobProfit+$OverheadCosts;
$overHeadNprofitPercentage =  ($overHeadNprofit/$ContractAmount)/100;
$EstCommissionBalance = $TotalRepCommission - $SalespersonTotalPayment;
$CommisionGross = $EstCommissionBalance/$ContractAmount;	
if($SalespersonTotalPayment > ((($ClientTotalPayment * $record['DrawOnClientPayments']) + ($ContractAmount + $record['DrawOnContractAmount']))/100) ) {
$AvailableDrawAmount = '0';	
}else {	
$AvailableDrawAmount = $ClientTotalPayment + $record['DrawOnClientPayments'] + $ContractAmount + $record['DrawOnContractAmount'] - $SalespersonTotalPayment;
}	
?>
            <h3><i><?php echo  $record['Name']?></i><span><?php echo $jobStatus ?></span></h3>
            <div class="table_row">
              <div class="table_data"><?php echo $jobStatus ?></div>
              <div class="table_data"><?php echo  $record['Name']?></div>
              <div class="table_data"><?php echo  $record['SalePersonName']?></div>
              <div class="table_data">$<?php echo  number_format($ContractAmount,2)?></div>
              <div class="table_data">$<?php echo  number_format($ClientTotalPayment,2)?></div>
              <div class="table_data">$<?php echo number_format(($ContractAmount-$ClientTotalPayment),2);?></div>
              <div class="table_data">$<?php echo number_format($OverheadCosts,2);?></div>
              <div class="table_data">$<?php echo number_format($CompanyShareJobProfit,2);?></div>
              <div class="table_data">$<?php echo number_format($overHeadNprofit,2);?></div>
              <div class="table_data"><?php echo number_format($overHeadNprofitPercentage,2);?>%</div>
              <div class="table_data">$<?php echo number_format($TotalRepCommission,2)?></div>
              <div class="table_data">$<?php echo number_format($SalespersonTotalPayment,2)?></div>
              <div class="table_data">$<?php echo number_format($EstCommissionBalance,2)?></div>
              <div class="table_data"><?php echo number_format($AvailableDrawAmount,2)?></div>
              <div class="table_data"><?php echo number_format($CommisionGross,2);?>%</div>
            </div>
            <?php } 
}else { ?>
            <h3>No data found</h3>
            <div class="no_data_found table_row">
              <div class="table_data">No Records found in database </div>
            </div>
            <?php } ?>
            
            
          </div>
        </div>
        
      
              <div class="top-margin mobile_pagination"><?php echo $paginglinks;?></div>
            
        
      </div>
      <table class="table zredstyle noradius table-bordered table-striped mobiletable desktop_table">
        <thead>
          <tr class="txtalighright">
            <th class="faaro"><a  class="jc_black_link" href="<?php echo site_url('reports/index'.$SearchPaging.'&sortfield=jobstatus&sortorder='.$sortOrderJob);?>" title="Click to Sort By Status" > Status
              <?php if($sortOrderJob=='asc' && $showCursor == 'on') { ?>
              <i class="fa fa-sort-asc text-right"></i>
              <?php } elseif($sortOrderJob=='desc' && $showCursor == 'on') { ?>
              <i class="fa fa-caret-up"></i>
              <?php } else {}?>
              </a></th>
            <th>Name</th>
            <th>Rep</th>
            <th>Contract Amount</th>
            <th>Collected TO Date</th>
            <th>Customer Balance</th>
            <th>Company Overhead</th>
            <th>Company Share of Job Profit</th>
            <th>Overhead + Profit</th>
            <th>O &amp; P % of Contract</th>
            <th>Estimated Commission</th>
            <th>Commission Paid to Date</th>
            <th>Commission Balance</th>
            <th>Draw Available</th>
            <th>Commission as % of Gross</th>
          </tr>
        </thead>
        <tbody>
          <?php if(isset($ReportRecords) && $ReportRecords!="") { 

//pr($ReportRecords);
foreach($ReportRecords as $record){
	
$officeCost = 0; 
$GrossJobProfit = 0;
$ClientTotalPayment = $record['ClientPayment'];
$ContractAmount = $record['ContractAmount'];
$VendorTotalPayment = $record['VenodrTotalPayment'];
$SalespersonTotalPayment = $record['SalesTotalPayment'];
$SubContractorTotalPayment = $record['SubContractorTotalPayment'];
$Permit = $record['Permit'];	
$OverheadCost = $record['OverheadCosts'];	
$GrossLeadCostPercentage = $record['GrossLeadCostPercentage'];	
$FixedLeadCost = $record['FixedLeadCost'];	
if($ClientTotalPayment!="0") {
$officeCost = ($ClientTotalPayment * ($OverheadCost + $GrossLeadCostPercentage)/100) + $FixedLeadCost;	
}
$OverheadCosts = ($ClientTotalPayment * ($OverheadCost )/100) ;
$TotalJobExpenses =  $VendorTotalPayment + $SubContractorTotalPayment + $Permit + $officeCost;	
if($record['CapDate']!=null) { $jobStatus =  'Capped';} else { $jobStatus =  'Open';}
if($ClientTotalPayment!=0) { $GrossJobProfit =  $ClientTotalPayment-$TotalJobExpenses; } 
$ManagementCommission = 	$GrossJobProfit * $record['ManagementFee']/100;
$TotalRepCommission =  	($GrossJobProfit * $record['CommissionOnProfit'] + $ClientTotalPayment * $record['CommissionOnGross'])/100;
if($jobStatus!='Capped') { 
$CompanyShareJobProfit =  '0';
} else {
$CompanyShareJobProfit =  $GrossJobProfit-($TotalRepCommission+$ManagementCommission);
}
$overHeadNprofit = $CompanyShareJobProfit+$OverheadCosts;
$overHeadNprofitPercentage =  ($overHeadNprofit/$ContractAmount)/100;
$EstCommissionBalance = $TotalRepCommission - $SalespersonTotalPayment;
$CommisionGross = $EstCommissionBalance/$ContractAmount;	
if($SalespersonTotalPayment > ((($ClientTotalPayment * $record['DrawOnClientPayments']) + ($ContractAmount + $record['DrawOnContractAmount']))/100) ) {
$AvailableDrawAmount = '0';	
}else {	
$AvailableDrawAmount = $ClientTotalPayment + $record['DrawOnClientPayments'] + $ContractAmount + $record['DrawOnContractAmount'] - $SalespersonTotalPayment;
}	
?>
          <tr>
            <td><?php echo $jobStatus ?></td>
            <td><?php echo  $record['Name']?></td>
            <td><?php echo  $record['SalePersonName']?></td>
            <td>$<?php echo  number_format($ContractAmount,2)?></td>
            <td>$<?php echo  number_format($ClientTotalPayment,2)?></td>
            <td>$<?php echo number_format(($ContractAmount-$ClientTotalPayment),2);?></td>
            <td>$<?php echo number_format($OverheadCosts,2);?></td>
            <td>$<?php echo number_format($CompanyShareJobProfit,2);?></td>
            <td>$<?php echo number_format($overHeadNprofit,2);?></td>
            <td><?php echo number_format($overHeadNprofitPercentage,2);?>%</td>
            <td>$<?php echo number_format($TotalRepCommission,2)?></td>
            <td>$<?php echo number_format($SalespersonTotalPayment,2)?></td>
            <td>$<?php echo number_format($EstCommissionBalance,2)?></td>
            <td><?php echo number_format($AvailableDrawAmount,2)?></td>
            <td><?php echo number_format($CommisionGross,2);?>%</td>
          </tr>
          <?php } 
}else { ?>
          <tr class="no_data_found">
            <td class="text-success" colspan="15" align="center" style="text-align:center">No Records found in database </td>
          </tr>
          <?php } ?>
          <tr class="no_data_found">
            <td class="text-success" colspan="15" align="left" ><?php echo $paginglinks;?></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
