<?php 
if(isset($Jobdata[0]['JobBaseID']) && $Jobdata[0]['JobBaseID']!="") { ?>
<script type="text/javascript">	
$(function() {
getJobDetail('<?php echo $Jobdata[0]['JobBaseID'];?>');
});	
</script>
<?php } ?>
<?php 
$AllPeopleDropDown = '';
if(isset($AllPeople) && $AllPeople!="") {
foreach($AllPeople as $record){
$AllPeopleDropDown.='<option value="'.$record['EntityID'].'"> '.$record['FirstName'].'</option>';	
}	
}
$AllClientsDropDown = '';
if(isset($Clients) && $Clients!="") {
foreach($Clients as $record){
$AllClientsDropDown.='<option value="'.$record['EntityID'].'"> '.$record['Name'].'</option>';
}
}
?>
<script type="text/javascript" >
function UpdateScenario(){
if($("#sales_person").val()==""){
$('#sales_person').css('border-color','red');
return false;
}else{
$('#sales_person').css('border-color','');
}
if($("#JobNumber").val()==""){
$('#JobNumber').css('border-color','red');
return false;
}else{
$('#JobNumber').css('border-color','');
}
document.ScenarioForm.action = '<?php echo site_url('edit-scenario/'.$scenarioid);?>';
document.ScenarioForm.submit();
}function SalesRepBox(SaleRepId){
var job_id = $("#job_id").val();
var sales_person_name = $( "#sales_person option:selected" ).text();
if (confirm("Are you sure you want to apply the payment settings from "+sales_person_name+"?")) {
$.ajax({
type: "POST",
url:  "<?php echo site_url('scenarios/getSalePaymentSetting');?>",
data: {SaleRepId : SaleRepId,job_id:job_id},
dataType: "json",
success: function(resp){
$.each(resp.SalePerson, function(d, v){
$("#commission_on_profit").val(v.CommissionOnProfit);
$("#management_fee").val(v.ManagementFee);
$("#over_head_costs").val(v.OverheadCosts);
$("#commission_on_gross").val(v.CommissionOnGross);
});
}
});
}
}function getJobDetail(jobId){
var job_type = $( "#job_id").val();	
if(job_type == ''){
$('#scenario_btn').attr('disabled', '');
$('#scenario_job_btn').attr('disabled', '');
}else{
$('#scenario_btn').attr('disabled', false);
$('#scenario_job_btn').attr('disabled', false);
}$('#laborPaymentTable').html('<tr><th>Trade</th><th>To</th><th>Amount</th></tr>');
$('#MaterialpaymentTable').html('<tr class="txtalighright"><th width="25%">Description</th><th width="25%">Qty</th><th width="25%">Each</th><th width="25%">Cost</th></tr>');	
$.ajax({
type: "POST",
url:  "<?php echo site_url('scenarios/jobdetail/');?>"+"/"+jobId,
dataType: "json",
success: function(resp){
var OverheadCosts = 0;	
var FixedLeadCost = 0;	
var GrossLeadCostPercentage = 0;	
var CommissionOnProfit = 0;
var CommissionOnGross = 0;
var Permit = 0;
var job_name = '';
$.each(resp.JobDetails, function(d, v){
$("#JobNumber").val(v.JobNumber);
$("#job_id").val(v.JobBaseID);
$("#JoBName").val(v.Name);
$("#management_fee").val(v.ManagementFee);
$("#over_head_costs").val(v.OverheadCosts);
OverheadCosts = v.OverheadCosts;
FixedLeadCost = v.FixedLeadCost;
Permit = v.Permit;
GrossLeadCostPercentage = v.GrossLeadCostPercentage;
CommissionOnProfit = v.CommissionOnProfit;
CommissionOnGross = v.CommissionOnGross;
$("#fixed_lead_cost").val(v.FixedLeadCost);
$("#gross_lead_cost").val(v.GrossLeadCostPercentage);
$("#commission_on_profit").val(v.CommissionOnProfit);
$("#commission_on_gross").val(v.CommissionOnGross);
$("#contract_amount").val(v.ContractAmount);
$("#sales_person").val(v.SalespersonID);
$("#SalePersonText").html("Fill ("+v.SalePersonName+")'s payment setting below");
$("#Note").val(v.Note);
$("#permit").val(v.Permit);
});
var ClientAmount = 0;
var VendorAmount = 0;
var SubcontractAmount = 0;
var ManagerAmount = 0;
var SaleRepAmount = 0;
var officecost = 0;
var TotalJobExpenses = 0;
var GrossJobProfit = 0;
var AllPeopleDropDown = '<?php echo $AllPeopleDropDown;?>';
var AllClientDropDown = '<?php echo $AllClientsDropDown;?>';
// $("#job_name") = $( "#job_id option:selected" ).text();
//alert(job_name);
countnum = 1;
countnumnew = 1;
$.each(resp.ClientPayment, function(d, v){
//alert(v.Amount)	
ClientAmount = 	ClientAmount + parseFloat(v.Amount);
var appneHiddenField= '<input type="hidden" id="PaymentID'+countnum+'" name="PaymentID['+countnum+']" value="'+v.ID+'"><input type="hidden" id="PaymentDate'+countnum+'" name="PaymentDate['+countnum+']" value="'+v.Date+'"><input type="hidden" id="PaymentNote'+countnum+'" name="PaymentNote['+countnum+']" value="'+v.Note+'"><input type="hidden" id="PersonID'+countnum+'" name="PersonID['+countnum+']" value="'+v.EntityID+'"><input type="hidden" id="PaymentDirection'+countnum+'" name="PaymentDirection['+countnum+']" value="'+v.Direction+'"><input type="hidden" id="PaymentChecknum'+countnum+'" name="PaymentChecknum['+countnum+']" value="'+v.CheckNum+'" >';
$('#laborPaymentTable').append('<tr><td>'+appneHiddenField+''+v.Direction+'</td><td><select class="form-control" id="PaymentPeople_'+countnum+'" name="PaymentPeople['+countnum+']">'+AllClientDropDown+'</select></td><td><input type="text" id="PaymentAmount'+countnum+'" name="PaymentAmount['+countnum+']" value="'+v.Amount+'" onblur="changeClientPayment();" class="clientSumTotalClass maskMoneyformat"></td></tr>');
//alert($("#PaymentPeople_"+v.ID).length);
$("#PaymentPeople_"+countnum).val(v.EntityID);
countnum++;
});
$("#Collected").html("$"+ClientAmount.toFixed(2));
$.each(resp.SubContractorPayment, function(d, v){
//laborPaymentTable
var appneHiddenField = '<input type="hidden" id="PaymentID'+countnum+'" name="PaymentID['+countnum+']" value="'+v.ID+'"><input type="hidden" id="PaymentDate'+countnum+'" name="PaymentDate['+countnum+']" value="'+v.Date+'"><input type="hidden" id="PaymentNote'+countnum+'" name="PaymentNote['+countnum+']" value="'+v.Note+'"><input type="hidden" id="PersonID'+countnum+'" name="PersonID['+countnum+']" value="'+v.EntityID+'"><input type="hidden" id="PaymentDirection'+countnum+'" name="PaymentDirection['+countnum+']" value="'+v.Direction+'"><input type="hidden" id="PaymentChecknum'+countnum+'" name="PaymentChecknum['+countnum+']" value="'+v.CheckNum+'"><input type="hidden" id="PaymentAmount'+countnum+'" name="PaymentAmount['+countnum+']" value="'+v.Amount+'">';$('#laborPaymentTable').append('<tr><td>'+appneHiddenField+''+v.Direction+'</td><td><select class="form-control" id="PaymentPeople_'+countnum+'" name="PaymentPeople['+countnum+']">'+AllPeopleDropDown+'</select></td><td><input type="text" id="PaymentAmount'+countnum+'" name="PaymentAmount['+countnum+']" value="'+v.Amount+'" onblur="changeSubContractPayment();" class="SubTotalContractPayments maskMoneyformat"></td></tr>');
$("#PaymentPeople_"+countnum).val(v.EntityID);
SubcontractAmount = 	SubcontractAmount + parseFloat(v.Amount);
countnum++;
});
$.each(resp.VendorPayment, function(d, v){
VendorAmount = 	VendorAmount + parseFloat(v.Amount);
var VendorHiddenField = '<input type="hidden" id="VendorPaymentID'+countnumnew+'" name="VendorPaymentID['+countnumnew+']" value="'+v.ID+'"><input type="hidden" id="VendorPaymentDate'+countnumnew+'" name="VendorPaymentDate['+countnumnew+']" value="'+v.Date+'"><input type="hidden" id="VendorNote'+countnumnew+'" name="VendorNote['+countnumnew+']" value="'+v.Note+'"><input type="hidden" id="VendorCheckNum'+countnumnew+'" name="VendorCheckNum['+countnumnew+']" value="'+v.CheckNum+'"><input type="hidden" id="quantity'+countnumnew+'" name="quantity['+countnumnew+']" value="'+v.Quantity+'"><input type="hidden" id="each'+countnumnew+'" name="each['+countnumnew+']" value="'+v.Each+'"><input type="hidden" id="VendorEntityID'+countnumnew+'" name="VendorEntityID['+countnumnew+']" value="'+v.EntityID+'">';
$('#MaterialpaymentTable').append('<tr><td>'+VendorHiddenField+v.Note+'</td><td>'+v.Quantity+'</td><td>'+v.Each+'</td><td><input type="text" id="VendorJobAmount'+countnumnew+'" name="VendorJobAmount['+countnumnew+']" value="'+v.Amount+'" class="SubTotalVendorPayments" onblur="changeVendorPayment()"></td></tr>');
countnumnew++;		
});
$.each(resp.ManagerPayment, function(d, v){
ManagerAmount = 	ManagerAmount + parseFloat(v.Amount);
var appneHiddenField = '<input type="hidden" id="PaymentID'+countnum+'" name="PaymentID['+countnum+']" value="'+v.ID+'"><input type="hidden" id="PaymentDate'+countnum+'" name="PaymentDate['+countnum+']" value="'+v.Date+'"><input type="hidden" id="PaymentNote'+countnum+'" name="PaymentNote['+countnum+']" value="'+v.Note+'"><input type="hidden" id="PersonID'+countnum+'" name="PersonID['+countnum+']" value="'+v.EntityID+'"><input type="hidden" id="PaymentDirection'+countnum+'" name="PaymentDirection['+countnum+']" value="'+v.Direction+'"><input type="hidden" id="PaymentChecknum'+countnum+'" name="PaymentChecknum['+countnum+']" value="'+v.CheckNum+'">';$('#laborPaymentTable').append('<tr><td>'+appneHiddenField+''+v.Direction+'</td><td><select id="PaymentPeople_'+countnum+'" name="PaymentPeople['+countnum+']">'+AllPeopleDropDown+'</select></td><td><input type="text" id="PaymentAmount'+countnum+'" name="PaymentAmount['+countnum+']" value="'+v.Amount+'" class="ManagerSumTotalClass" onblur="changeCalcultion()"></td></tr>');$("#PaymentPeople_"+countnum).val(v.EntityID);
//SubcontractAmount = 	SubcontractAmount + parseFloat(v.Amount);
countnum++;
});
$.each(resp.SalesRepPayment, function(d, v){
SaleRepAmount = 	SaleRepAmount + parseFloat(v.Amount);
var appneHiddenField = '<input type="hidden" id="PaymentID'+countnum+'" name="PaymentID['+countnum+']" value="'+v.ID+'"><input type="hidden" id="PaymentDate'+countnum+'" name="PaymentDate['+countnum+']" value="'+v.Date+'"><input type="hidden" id="PaymentNote'+countnum+'" name="PaymentNote['+countnum+']" value="'+v.Note+'"><input type="hidden" id="PersonID'+countnum+'" name="PersonID['+countnum+']" value="'+v.EntityID+'"><input type="hidden" id="PaymentDirection'+countnum+'" name="PaymentDirection['+countnum+']" value="'+v.Direction+'"><input type="hidden" id="PaymentChecknum'+countnum+'" name="PaymentChecknum['+countnum+']" value="'+v.CheckNum+'">';
$('#laborPaymentTable').append('<tr><td>'+appneHiddenField+''+v.Direction+'</td><td><select id="PaymentPeople_'+countnum+'" name="PaymentPeople['+countnum+']" class="form-control">'+AllPeopleDropDown+'</select></td><td><input type="text" id="PaymentAmount'+countnum+'" name="PaymentAmount['+countnum+']" value="'+v.Amount+'" class="SaleRepSumTotalClass" onblur="changeCalcultion()"></td></tr>');
$("#PaymentPeople_"+countnum).val(v.EntityID);countnum++;
});				var job_name = $( "#job_id option:selected" ).text();
var tot_mat_cost = VendorAmount.toFixed(2);
$("#tot_mat_cost").val(tot_mat_cost);//alert(tot_mat_cost)
var job_name = $( "#JoBName" ).val();
$('#JoBName').val(job_name);
$("#LaborTotalAmount").val(SubcontractAmount.toFixed(2));
$("#VendorMaterialTotalAmount").val(VendorAmount.toFixed(2));
$("#ClientPaymentSum").val(ClientAmount.toFixed(2));
$("#job_name").html(job_name);
$("#job_name1").html(job_name);
$("#countnum").val(countnum);
$("#countnumnew").val(countnumnew);
$("#row_modal_1").show();
$("#row_modal_2").show();
$("#MaterialDiv").html("$"+VendorAmount.toFixed(2));
$("#TotalDetailLabor").html("$"+SubcontractAmount.toFixed(2));
var TotalDetailLaborShowDiv = parseFloat(SubcontractAmount) + parseFloat(ClientAmount) + parseFloat(ManagerAmount) + parseFloat(SaleRepAmount);
//alert(TotalDetailLaborShowDiv)
$("#TotalDetailLabor").html("$"+TotalDetailLaborShowDiv.toFixed(2));
$("#TotalMaterial").html("$"+VendorAmount.toFixed(2));
$("#LaborDiv").html("$"+SubcontractAmount.toFixed(2));					officecost = (parseFloat(ClientAmount) * (parseFloat(OverheadCosts) + parseFloat(GrossLeadCostPercentage))/100) + parseFloat(FixedLeadCost);
$("#OfficeCostDiv").html("$"+officecost.toFixed(2));
TotalJobExpenses =  parseFloat(VendorAmount) + parseFloat(SubcontractAmount) + parseFloat(Permit) + parseFloat(officecost);
$("#TotalJobExpenses").html("$"+TotalJobExpenses.toFixed(2));
GrossJobProfit = parseFloat(ClientAmount) - TotalJobExpenses;
$("#GrossJobProfit").html("$"+GrossJobProfit.toFixed(2));
TotalRepCommission = (parseFloat(GrossJobProfit) * parseFloat(CommissionOnProfit) + parseFloat(ClientAmount) * parseFloat(CommissionOnGross))/100;
$("#TotalRepCommission").html("$"+TotalRepCommission.toFixed(2));	
}});}</script>
<form name="ScenarioForm" name="ScenarioForm" action="" method="post">
<input type="hidden" name= "PaymentsettingID" id="PaymentsettingID" value="<?php echo $Jobdata[0]['PaymentSettingsID']; ?>">
<input type="hidden" name= "JobBaseID" id="JobBaseID" value="<?php echo $Jobdata[0]['JobBaseID']; ?>">
<input type="hidden" name= "CompanyID" id="CompanyID" value="<?php echo $Jobdata[0]['CompanyID']; ?>">
<input type="hidden" name= "EntityID" id="EntityID" value="<?php echo $Jobdata[0]['EntityID']; ?>">
<input type="hidden" name= "JobID" id="JobID" value="<?php echo $Jobdata[0]['JobID']; ?>"><input type="hidden" name= "scenariotype" id="scenariotype" value="">
<input type="hidden" name="LaborTotalAmount" value="" id="LaborTotalAmount">
<input type="hidden" name="VendorMaterialTotalAmount" value="" id="VendorMaterialTotalAmount"><input type="hidden" name="ClientPaymentSum" value="" id="ClientPaymentSum">
<input type="hidden" name="JoBName" value="" id="JoBName">
<input type="hidden" name="job_id" value="" id="job_id">
<?phpecho validation_errors('<p class="error">');
echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';
?>
<div class="col-md-100 margin-top-media">
<label class="col-md-23 label-scenario-page">Edit Scenario </label>
<label class="col-md-8 label-scenario-page">For Job</label>
<div class="col-md-32 label-scenario-page" >
<?php echo $Jobdata[0]['Name'];?>
</div>
<label class="col-md-20 label-scenario-page" style="text-align: right;">Job #</label>
<div class=" col-md-14"><input type="text" class="form-control" id="JobNumber" name="JobNumber" value="<?php echo $Jobdata[0]['JobNumber'] ?>"></div>
</div>
<div id="vendorpage" class="container">
<div class="row">	
<div class="col-md-50">
<div class="col-md-100 top-margin clearfix">
<label style="font-size: 16px; font-weight: normal;" class="col-md-29">Sales Rep.</label>
<div style="padding-right: 0px;" class="col-md-71">
<select name="sales_person" id="sales_person" class="form-control" onchange="SalesRepBox(this.value)">
<option value="" ></option>
<?php if($getSalesperson && $getSalesperson!="") {
foreach($getSalesperson as $sales_person) { ?>
<option value="<?php echo $sales_person['salespersonID'];?>"  <?php if($sales_person['salespersonID'] == $Jobdata[0]['SalespersonID']){ echo 'selected'; } ?> ><?php echo $sales_person['SalePersonName'];?></option>
<?php 	} } 	?>
</select>
</div>
</div>
<div id="SalePersonBox">
<div class="col-md-100 top-margin clearfix">
<a class="btn btn-primary btn-md btn-block" href="#" id="SalePersonText">Fill (Sale Person)'s payment setting below</a>
</div>
<div class="col-md-100">
<?php //echo '<pre>';print_r($PaymentSettingsData); ?>
<div class="border-outer-table top-margin" >
<table class="table">
<tr>
</tr>
<tr>
<td>Manager</td>
<td> <input type="text" name="management_fee" id="management_fee" value="<?php echo $PaymentSettingsData->ManagementFee; ?>"  onblur="changeCalcultion()"></td>
</tr>
<tr>
<td>OverHead</td>
<td> <input type="text" name="over_head_costs" id="over_head_costs" value="<?php echo $PaymentSettingsData->OverheadCosts; ?>"  onblur="changeCalcultion()"></td>
</tr>
<tr>
<td>Fixed Lead Cost</td>
<td> <input type="text" name="fixed_lead_cost" id="fixed_lead_cost" value="<?php echo $Jobdata[0]['FixedLeadCost']; ?>" onblur="changeCalcultion()" ></td>
</tr>
<tr>
<td>% Gross Lead Cost</td>
<td> <input type="text" name="gross_lead_cost" id="gross_lead_cost" value="<?php echo $Jobdata[0]['GrossLeadCostPercentage']; ?>"  onblur="changeCalcultion()"></td>
</tr>
<tr>
<td>Rep. Commission on Profit</td>	
<td> <input type="text" name="commission_on_profit" id="commission_on_profit" value="<?php echo $PaymentSettingsData->CommissionOnProfit; ?>"  onblur="changeCalcultion()"></td>
</tr><tr>
<td>Rep. Commission on Gross</td>
<td> <input type="text" name="commission_on_gross" id="commission_on_gross" value="<?php echo $PaymentSettingsData->CommissionOnGross; ?>"  onblur="changeCalcultion()"></td>
</tr>
</table>
</div>
</div>	
</div>
<div class="col-md-100">
<table class="table margin-bottom-0">
<h2>Income</h2>
<tr>
</tr>
<tr>
<td width="50%">Contract Amount</td>				<td width="25%"align="right"><input type="text" name="contract_amount" id="contract_amount" value="<?php echo $Jobdata[0]['ContractAmount']; ?>"></td></tr><tr><td width="50%">Collected</td><td width="25%"align="right"><span id="Collected">$0.00</span></td></tr></table></div><div class="col-md-100" id="calculation_box"><table class="table" id="table-padding-6"><h2>Expenses</h2><tr></tr><tr><td width="50%">Material from Details :</td><td width="25%" align="right"><span id="MaterialDiv">$0.00</span></td></tr><tr><td width="50%">Labor from details :</td><td width="25%"align="right"><span id="LaborDiv">$0.00</span></td></tr><tr><td width="50%">Permit</td><td width="25%"align="right"><input type="text" name="permit" id="permit"></td></tr><tr><td colspan="2">&nbsp;</td></tr><tr><td width="50%" style="font-weight:bold;">Office Cost:</td><td width="25%"align="right" style="font-weight:bold;"><span id="OfficeCostDiv">$0.00</span></td></tr><tr><td width="50%" style="font-weight:bold;">Estimated Job Expenses:</td><td width="25%"align="right" style="font-weight:bold;"><span id="TotalJobExpenses">$0.00</span></td></tr><tr><td width="50%" style="font-weight:bold;">Estimated Job Profit:</td><td width="25%"align="right" style="font-weight:bold;"><span id="GrossJobProfit">$0.00</span></td></tr><tr><td width="50%" style="font-weight:bold;">Estimated Rep.Commission:</td><td width="25%"align="right" style="font-weight:bold;"><span id="TotalRepCommission">$0.00</span></td></tr></table></div></div><div class="col-md-50 head_mrgn"><div class="col-md-100 top-margin clearfix"><a  href="javascript:void(0);" class="btn btn-primary btn-md btn-block" onclick="UpdateScenario();">Update</a></div><div class="col-md-100 margin-bottom-25"><div class="col-md-100 top-margin clearfix margin-bottom-80 margin-top-75"><label class="col-md-20">Notes</label><div class="col-md-80"><textarea rows="8" style="resize:none;" id="Note" name="Note" class="form-control" placeholder="Type your text here"></textarea></div></div><h2 class="col-md-100 text-center">Labor & Sub Payments</h2><div id="ClientPaymentTable"></div><div class="fixed-table-scenario border-outer-table "><table class="table table-striped custab tble_pdding" id="laborPaymentTable"><thead><tr><th>Trade</th><th>To</th><th>Amount</th></tr></thead><tbody></tbody></table></div><div class="col-md-100 margin-top-9"><a id="row_modal_1" style="display:none;" href="#" class="btn btn-primary btn-xs pull-left" data-toggle="modal" data-target="#myModal_1">Add Row</a><div class="pull-right col-md-50"><label class="col-md-65 margin-bottom-11">Total Details Labor:</label><span id="TotalDetailLabor">$0.00</span></div></div></div></div><div class="col-md-100"><div class="col-md-100 margin-bottom-25"><label class="col-md-94">Estimated Material Required</label><!--<a href="#" class="btn btn-primary btn-xs pull-right">Add Row</a>--><a id="row_modal_2" style="display:none;" href="#" class="btn btn-primary btn-xs pull-right" data-toggle="modal" data-target="#myModal_2">Add Row</a></div><div class="table-responsive table-custom-width"><table class="table table-bordered table-striped" id="MaterialpaymentTable"><thead><tr class="txtalighright"><th width="25%">Description</th><th width="25%">Qty</th><th width="25%">Each</th><th width="25%">Cost</th></tr></thead><tbody></tbody></table><input type= "hidden" id="tot_mat_cost" value =""></div><div class="pull-right col-md-23"><label class="col-md-65 margin-bottom-11">Total Material:</label><span id="TotalMaterial">$0.00</span></div></div></div></div></form><!---- Add Sub Contract Payment------><div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button><h4 id="myModalLabel" class="modal-title">Add - Labor & Sub Payments</h4></div><div class="modal-body"><form role="form" data-toggle="validator"><div class="row"><div class="form-group"><label for="inputEmail" class="control-label" >Job :</label><span id="job_name" ></span><div class="help-block with-errors"></div></div><div class="form-group"><label>Date <span class="color-red">*</span></label><input type="text" class="form-control" id="PaymentDate" placeholder="Date" ></div><div class="form-group"><label>Amount<span class="color-red">*</span></label><input type="text" class="form-control" id="JobAmount"  placeholder="Amount" ><div class="help-block with-errors"></div></div><div class="form-group"><label>Check<span class="color-red">*</span></label><input type="type" class="form-control" id="checkNum" placeholder="Check Number" ><div class="help-block with-errors"></div></div><div class="form-group"><label>Direction :</label><select class="form-control" name="direction" id="direction"  onchange="validateDirection(this.value)"><?php $DirectionType = $this->config->item('DirectionType');foreach($DirectionType as $key=>$value) { $selectedDirectionType = '';if(isset($_POST['direction']) && $_POST['direction']!="" && $_POST['direction']==$key) {$selectedDirectionType = 'selected="selected"';}echo '<option value="'.$key.'" '.$selectedDirectionType.'>'.$value.'</option>';}?></select><div class="help-block with-errors"></div></div><div class="form-group"><label>Recipient Type :</label><select class="form-control"  name="recipient_type" id="recipient_type" onchange="getEmpType(this.value);"><!--<option value="">Select Type</option>--><?php $PeopleType = $this->config->item('PeopleType');foreach($PeopleType as $key=>$value) { $selectedPeopleType = '';if(isset($_POST['recipient_type']) && $_POST['recipient_type']!="" && $_POST['recipient_type']==$key) {$selectedPeopleType = 'selected="selected"';}echo '<option value="'.$key.'" '.$selectedPeopleType.'>'.$value.'</option>';}$selectedPeopleType = '';if(isset($_POST['recipient_type']) && $_POST['recipient_type']!="" && $_POST['recipient_type']==4) {$selectedPeopleType = 'selected="selected"';}?></select><div class="help-block with-errors"></div></div><div id="People_div"><div class="form-group"><label>Salesperson :<span class="color-red">*</span></label><select class="form-control" name="recipient" id="recipient"><option></option></select><div class="help-block with-errors"></div></div></div><div class="form-group"><label>Note<span class="color-red">*</span></label><textarea class="form-control" id="Notes" ></textarea><div class="help-block with-errors"></div></div></div><input type="hidden" id="countnum" name="countnum" value=""></form></div><div class="modal-footer"><button data-dismiss="modal" class="btn btn-success mrg_btn_top" type="button">Cancel</button><input class="btn btn-success mrg_btn_top" type="button" value="Save" id="SubContractSave"></div></div></div></div><!----ends Sub Contract Payment-----><!---- Add Material Payment------><div class="modal fade" id="myModal_2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button><h4 id="myModalLabel" class="modal-title">Add - Estimated Material</h4></div><div class="modal-body"><form role="form1" ><div class="row"><div class="form-group"><label for="inputEmail" class="control-label" >Job</label><span id="job_name1"></span><div class="help-block with-errors"></div></div><div class="form-group"><label>Date <span class="color-red">*</span></label><input type="text" class="form-control" id="VendorPaymentDate"  placeholder="Date" ></div><div class="form-group"><label>Quantity<span class="color-red">*</span></label><input type="type" class="form-control" id="quantity" ><div class="help-block with-errors"></div></div><div class="form-group"><label>Each<span class="color-red">*</span></label><input type="type" class="form-control" id="each" placeholder="Each" ><div class="help-block with-errors"></div></div><div class="form-group"><label>Amount<span class="color-red">*</span></label><input type="text" class="form-control" id="VendorJobAmount" placeholder="Amount" ><div class="help-block with-errors"></div></div><div class="form-group"><label>Check<span class="color-red">*</span></label><input type="type" class="form-control" id="VendorCheckNum" placeholder="Check Number" ><div class="help-block with-errors"></div></div><?php //echo '<pre>';print_r($AllVendor); ?><div class="form-group"><label>Vendor<span class="color-red">*</span></label><select name="vendor" id="vendor" class="form-control"><?phpif(isset($AllVendor) && $AllVendor!="") {		foreach($AllVendor as  $record){echo '<option value="'.$record['EntityID'].'">'.$record['Name'].'</option>'; }	}?></select><div class="help-block with-errors"></div></div><div class="form-group"><label>Note<span class="color-red">*</span></label><textarea class="form-control" id="VendorNote" ></textarea><div class="help-block with-errors"></div></div></div><input type="hidden" id="countnumnew" name="countnumnew" value="1"><input type="hidden" id="countnum_new" name="countnum_new" value="1"><input type="hidden" id="count_num" name="count_num" value="1"></form></div><div class="modal-footer"><button data-dismiss="modal" class="btn btn-success mrg_btn_top" type="button">Cancel</button><input class="btn btn-success mrg_btn_top" type="button" value="Save" id="materialSubContractSave"></div></div></div></div><!----ends Material Payment----->
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css">
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){
//$("#demo2").maskMoney();   gross_lead_cost 
$("#PaymentDate").datepicker();
$( "#PaymentDate" ).datepicker( "option", "dateFormat", "yy-mm-dd" );
$("#VendorPaymentDate").datepicker();
$( "#VendorPaymentDate" ).datepicker( "option", "dateFormat", "yy-mm-dd" );
$("#management_fee").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: '%'});
$("#over_head_costs").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: '%'});
$("#fixed_lead_cost").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: '$'});
$("#gross_lead_cost").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: '%'});
$("#commission_on_profit").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: '%'});
$("#commission_on_gross").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: '%'});
$("#contract_amount").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: '$'});
$("#permit").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: '$'});
});
$('input#SubContractSave').click( function() {
//alert($('#countnum').val());ClientAmount = 	$("#ClientPaymentSum").val();OverheadCosts = $("#over_head_costs").val();OverheadCosts = OverheadCosts.replace("%", "");				FixedLeadCost = $("#fixed_lead_cost").val();FixedLeadCost = FixedLeadCost.replace("$", "");GrossLeadCostPercentage = $("#gross_lead_cost").val();GrossLeadCostPercentage = GrossLeadCostPercentage.replace("%", "");				CommissionOnProfit = $("#commission_on_profit").val();CommissionOnProfit = CommissionOnProfit.replace("%", "");				CommissionOnGross = $("#commission_on_gross").val();CommissionOnGross = CommissionOnGross.replace("%", "");Permit = $("#permit").val();Permit = Permit.replace("$", "");var AllPeopleDropDown = '<?php echo $AllPeopleDropDown;?>';var AllClientDropDown = '<?php echo $AllClientsDropDown;?>';var checkNum = $("#checkNum").val();var job_amt = $("#JobAmount").val();var jobamt = parseFloat(job_amt);//var sub_contract_val = $("#subcontract").val();//var sub_contract = $( "#subcontract option:selected" ).text();var recipient_type = $("#recipient_type").val();var recipient = $( "#recipient").val();var recipient_name = $( "#recipient option:selected" ).text();var PaymentDate = $("#PaymentDate").val();var PaymentDirection = $("#direction").val();var Note = $("#Notes").val();var countnum_new = $('#countnum_new').val();if(PaymentDate == ''){$('#PaymentDate').css('border-color','red');return false;}else{$('#PaymentDate').css('border-color','');}if(job_amt == ''){$('#JobAmount').css('border-color','red');return false;}else{$('#JobAmount').css('border-color','');}if(checkNum == ''){$('#checkNum').css('border-color','red');return false;}else{$('#checkNum').css('border-color','');}if(Note == ''){$('#Notes').css('border-color','red');return false;}else{$('#Notes').css('border-color','');}if(PaymentDirection!='Received') {if(recipient_type == ''){$('#recipient_type').css('border-color','red');return false;}else{$('#recipient_type').css('border-color','');}if(recipient == ''){$('#recipient').css('border-color','red');return false;}else{$('#recipient').css('border-color','');}}	if($("#direction").val()=='Received') { $('#laborPaymentTable').append('<tr><td><input type="hidden" id="PaymentDate_new'+countnum_new+'" name="PaymentDate_new['+countnum_new+']" value="'+PaymentDate+'"><input type="hidden" id="PaymentNote_new'+countnum_new+'" name="PaymentNote_new['+countnum_new+']" value="'+Note+'"><input type="hidden" id="PersonID_new'+countnum_new+'" name="PersonID_new['+countnum_new+']" value="'+recipient+'"><input type="hidden" id="PaymentChecknum_new'+countnum_new+'" name="PaymentChecknum_new['+countnum_new+']" value="'+checkNum+'"><input type="hidden" id="PaymentDirection_new'+countnum_new+'" name="PaymentDirection_new['+countnum_new+']" value="'+PaymentDirection+'">'+PaymentDirection+'</td><td><input type="hidden" id="PeopleId_new'+countnum_new+'" name="PeopleId_new['+countnum_new+']" value="'+recipient+'"><select id="PaymentPeople_new'+countnum_new+'" class="form-control" name="PaymentPeople_new['+countnum_new+']">'+AllClientDropDown+'</select></td><td><input type="text" id="PaymentAmount_new'+countnum_new+'" name="PaymentAmount_new['+countnum_new+']" value="'+jobamt.toFixed(2)+'" class="clientSumTotalClass maskMoneyformat" onblur="changeClientPayment()"></td></tr>');changeClientPayment();}else {$('#laborPaymentTable').append('<tr><td><input type="hidden" id="PaymentDate_new'+countnum_new+'" name="PaymentDate_new['+countnum_new+']" value="'+PaymentDate+'"><input type="hidden" id="PaymentNote_new'+countnum_new+'" name="PaymentNote_new['+countnum_new+']" value="'+Note+'"><input type="hidden" id="PersonID_new'+countnum_new+'" name="PersonID_new['+countnum_new+']" value="'+recipient+'"><input type="hidden" id="PaymentChecknum_new'+countnum_new+'" name="PaymentChecknum_new['+countnum_new+']" value="'+checkNum+'"><input type="hidden" id="PaymentDirection_new'+countnum_new+'" name="PaymentDirection_new['+countnum_new+']" value="'+PaymentDirection+'">'+PaymentDirection+'</td><td><input type="hidden" id="PeopleId_new'+countnum_new+'" name="PeopleId_new['+countnum_new+']" value="'+recipient+'"><select id="PaymentPeople_new'+countnum_new+'" class="form-control" name="PaymentPeople_new['+countnum_new+']">'+AllPeopleDropDown+'</select></td><td><input type="text" id="PaymentAmount_new'+countnum_new+'" name="PaymentAmount_new['+countnum_new+']" value="'+jobamt.toFixed(2)+'" class=""  onblur="changeSubContractPayment();"></td></tr>');if($("#recipient_type").val()=='1'){$('#PaymentAmount_new'+countnum).addClass('SaleRepSumTotalClass');	}if($("#recipient_type").val()=='2'){$('#PaymentAmount_new'+countnum).addClass('ManagerSumTotalClass');	}if($("#recipient_type").val()=='3') { $('#PaymentAmount_new'+countnum).addClass('SubTotalContractPayments');						}$("#PaymentPeople_new"+countnum_new).val(recipient);}LaborTotalAmount = $("#LaborTotalAmount").val();LaborTotalAmount = parseFloat(LaborTotalAmount);if($("#recipient_type").val()=='3') {				LaborTotalAmount = 	parseFloat(LaborTotalAmount) + parseFloat(jobamt.toFixed(2));$("#LaborTotalAmount").val(LaborTotalAmount);$("#LaborDiv").html("$"+LaborTotalAmount.toFixed(2));}SubcontractAmount = LaborTotalAmount.toFixed(2);VendorAmount = $("#VendorMaterialTotalAmount").val();officecost = (parseFloat(ClientAmount) * (parseFloat(OverheadCosts) + parseFloat(GrossLeadCostPercentage))/100) + parseFloat(FixedLeadCost);//alert(parseFloat(ClientAmount) )//alert(parseFloat(OverheadCosts))//alert(parseFloat(GrossLeadCostPercentage))//alert(parseFloat(FixedLeadCost))//alert("Office Cost "+ officecost)$("#OfficeCostDiv").html("$"+officecost.toFixed(2));TotalJobExpenses =  parseFloat(VendorAmount) + parseFloat(SubcontractAmount) + parseFloat(Permit) + parseFloat(officecost);$("#TotalJobExpenses").html("$"+TotalJobExpenses.toFixed(2));GrossJobProfit = parseFloat(ClientAmount) - TotalJobExpenses;$("#GrossJobProfit").html("$"+GrossJobProfit.toFixed(2));	TotalRepCommission = (parseFloat(GrossJobProfit) * parseFloat(CommissionOnProfit) + parseFloat(ClientAmount) * parseFloat(CommissionOnGross))/100;					$("#TotalRepCommission").html("$"+TotalRepCommission.toFixed(2));countnum_new++;$('#countnum_new').val(countnum_new);$('#myModal_1').modal('hide');//false;});$('input#materialSubContractSave').click( function() {//alert('hi');ClientAmount = 	$("#ClientPaymentSum").val();OverheadCosts = $("#over_head_costs").val();OverheadCosts = OverheadCosts.replace("%", "");				FixedLeadCost = $("#fixed_lead_cost").val();FixedLeadCost = FixedLeadCost.replace("$", "");GrossLeadCostPercentage = $("#gross_lead_cost").val();GrossLeadCostPercentage = GrossLeadCostPercentage.replace("%", "");				CommissionOnProfit = $("#commission_on_profit").val();CommissionOnProfit = CommissionOnProfit.replace("%", "");				CommissionOnGross = $("#commission_on_gross").val();CommissionOnGross = CommissionOnGross.replace("%", "");Permit = $("#permit").val();Permit = Permit.replace("$", "");var LaborTotalAmount = '';var checkNum = $("#VendorCheckNum").val();var job_amt = $("#VendorJobAmount").val();var jobamt = parseFloat(job_amt);var PaymentDate	 = $("#VendorPaymentDate").val();var VendorEntityID = $("#vendor").val();var Note = $("#VendorNote").val();var count_num = $('#count_num').val();var quantity = $('#quantity').val();var each = $('#each').val();var VendorEach = parseFloat(each);if(PaymentDate == ''){$('#VendorPaymentDate').css('border-color','red');return false;}else{$('#VendorPaymentDate').css('border-color','');}if(job_amt == ''){$('#VendorJobAmount').css('border-color','red');return false;}else{$('#VendorJobAmount').css('border-color','');}if(checkNum == ''){$('#VendorCheckNum').css('border-color','red');return false;}else{$('#VendorCheckNum').css('border-color','');}if(Note == ''){$('#VendorNote').css('border-color','red');return false;}else{$('#VendorNote').css('border-color','');}if(quantity == ''){$('#quantity').css('border-color','red');return false;}else{$('#quantity').css('border-color','');}if(each == ''){$('#each').css('border-color','red');return false;}else{$('#each').css('border-color','');}//alert(countnumnew);$('#MaterialpaymentTable').append('<tr><td>'+Note+'</td><td><input type="hidden" id="VendorPaymentDate_new'+count_num+'" name="VendorPaymentDate_new['+count_num+']" value="'+PaymentDate+'"><input type="hidden" id="VendorNote_new'+count_num+'" name="VendorNote_new['+count_num+']" value="'+Note+'"><input type="hidden" id="VendorCheckNum_new'+count_num+'" name="VendorCheckNum_new['+count_num+']" value="'+checkNum+'"><input type="hidden" id="VendorEntityID_new'+count_num+'" name="VendorEntityID_new['+count_num+']" value="'+VendorEntityID+'"><input type="hidden" id="quantity_new'+count_num+'" name="quantity_new['+count_num+']" value="'+quantity+'">'+quantity+'</td><td><input type="hidden" id="each_new'+count_num+'" name="each_new['+count_num+']" value="'+VendorEach.toFixed(2)+'">'+VendorEach.toFixed(2)+'</td><td><input type="text" id="VendorJobAmount_new'+count_num+'" name="VendorJobAmount_new['+count_num+']" value="'+jobamt+'" class="SubTotalVendorPayments" onblur="changeVendorPayment()"></td></tr>');//$("#TotalMaterial").html("$"+VendorAmount.toFixed(2));//$totmaterial = $("#TotalMaterial").val();//$totmaterial = $totmaterial + jobamt ;/*var a = $("#tot_mat_cost").val();var b = jobamt;alert(a);alert(b);var total = parseFloat(a) + parseFloat(b);alert($total);$('#TotalMaterial').html(total.toFixed(2));*/var LaborTotalAmount = $("#LaborTotalAmount").val();VendorAmount = $("#VendorMaterialTotalAmount").val();LaborTotalAmount = parseFloat(LaborTotalAmount);VendorAmount = 	parseFloat(VendorAmount) + parseFloat(jobamt.toFixed(2));$("#VendorMaterialTotalAmount").val(VendorAmount);$("#MaterialDiv").html("$"+VendorAmount.toFixed(2));$("#TotalMaterial").html("$"+VendorAmount.toFixed(2));SubcontractAmount = LaborTotalAmount.toFixed(2);officecost = (parseFloat(ClientAmount) * (parseFloat(OverheadCosts) + parseFloat(GrossLeadCostPercentage))/100) + parseFloat(FixedLeadCost);//alert(parseFloat(ClientAmount) )//alert(parseFloat(OverheadCosts))//alert(parseFloat(GrossLeadCostPercentage))//alert(parseFloat(FixedLeadCost))//alert("Office Cost "+ officecost)$("#OfficeCostDiv").html("$"+officecost.toFixed(2));TotalJobExpenses =  parseFloat(VendorAmount) + parseFloat(SubcontractAmount) + parseFloat(Permit) + parseFloat(officecost);$("#TotalJobExpenses").html("$"+TotalJobExpenses.toFixed(2));GrossJobProfit = parseFloat(ClientAmount) - TotalJobExpenses;$("#GrossJobProfit").html("$"+GrossJobProfit.toFixed(2));	TotalRepCommission = (parseFloat(GrossJobProfit) * parseFloat(CommissionOnProfit) + parseFloat(ClientAmount) * parseFloat(CommissionOnGross))/100;					$("#TotalRepCommission").html("$"+TotalRepCommission.toFixed(2));changeVendorPayment();count_num++;$('#count_num').val(count_num);$('#myModal_2').modal('hide');//false;});function getEmpType(empid){
$.ajax({
type: "POST",
url:  "<?php echo site_url('scenarios/getRecipient/');?>/"+empid,
data: {emptype : empid},
//dataType: "json",
success: function(resp){
$('#People_div').html(resp);
}               });}function validateDirection(directionId){
if(directionId=='Received'){
$("#recipient_type").attr('disabled', true);
$("#recipient").attr('disabled', true);
}else {$("#recipient_type").attr('disabled', false);
$("#recipient").attr('disabled', false);
}
}function changeCalcultion(){
ClientAmount = 	$("#ClientPaymentSum").val();
OverheadCosts = $("#over_head_costs").val();
OverheadCosts = OverheadCosts.replace("%", "");
FixedLeadCost = $("#fixed_lead_cost").val();
FixedLeadCost = FixedLeadCost.replace("$", "");
GrossLeadCostPercentage = $("#gross_lead_cost").val();
GrossLeadCostPercentage = GrossLeadCostPercentage.replace("%", "");
CommissionOnProfit = $("#commission_on_profit").val();
CommissionOnProfit = CommissionOnProfit.replace("%", "");	
CommissionOnGross = $("#commission_on_gross").val();
CommissionOnGross = CommissionOnGross.replace("%", "");
Permit = $("#permit").val();
Permit = Permit.replace("$", "");			
var LaborTotalAmount = $("#LaborTotalAmount").val();
var VendorAmount = $("#VendorMaterialTotalAmount").val();
LaborTotalAmount = parseFloat(LaborTotalAmount);
VendorAmount = parseFloat(VendorAmount);
SubcontractAmount = LaborTotalAmount.toFixed(2);
officecost = (parseFloat(ClientAmount) * (parseFloat(OverheadCosts) + parseFloat(GrossLeadCostPercentage))/100) + parseFloat(FixedLeadCost);$("#OfficeCostDiv").html("$"+officecost.toFixed(2));
TotalJobExpenses =  parseFloat(VendorAmount) + parseFloat(SubcontractAmount) + parseFloat(Permit) + parseFloat(officecost);
$("#TotalJobExpenses").html("$"+TotalJobExpenses.toFixed(2));
GrossJobProfit = parseFloat(ClientAmount) - TotalJobExpenses;
$("#GrossJobProfit").html("$"+GrossJobProfit.toFixed(2));
TotalRepCommission = (parseFloat(GrossJobProfit) * parseFloat(CommissionOnProfit) + parseFloat(ClientAmount) * parseFloat(CommissionOnGross))/100;
$("#TotalRepCommission").html("$"+TotalRepCommission.toFixed(2));
var sumClient = 0;
$('.clientSumTotalClass').each(function(){
sumClient += parseFloat($(this).val());  //Or this.innerHTML, this.innerText
});
var sumManager = 0;
$('.ManagerSumTotalClass').each(function(){
sumManager += parseFloat($(this).val());  //Or this.innerHTML, this.innerText
});
var sumSaleRep = 0;
$('.SaleRepSumTotalClass').each(function(){
sumSaleRep += parseFloat($(this).val());  //Or this.innerHTML, this.innerText});
var sumContract = 0;
$('.SubTotalContractPayments').each(function(){
sumContract += parseFloat($(this).val());  //Or this.innerHTML, this.innerText});
var TotalDetailLaborShowDiv = parseFloat(sumClient) + parseFloat(sumManager) + parseFloat(sumSaleRep) + parseFloat(sumContract);	
$("#TotalDetailLabor").html("$"+TotalDetailLaborShowDiv.toFixed(2));
}function changeClientPayment() {
var sum = 0;
$('.clientSumTotalClass').each(function(){
sum += parseFloat($(this).val());  //Or this.innerHTML, this.innerText
});		
$("#Collected").html("$" +sum);
$("#ClientPaymentSum").val(sum);
changeCalcultion();
}function changeSubContractPayment() {var sumContract = 0;
$('.SubTotalContractPayments').each(function(){
sumContract += parseFloat($(this).val());  //Or this.innerHTML, this.innerText});
$("#LaborTotalAmount").val(sumContract);
$("#LaborDiv").html("$" +sumContract);
changeCalcultion();
}
function changeVendorPayment() {
var sum = 0;
$('.SubTotalVendorPayments').each(function(){
sum += parseFloat($(this).val());  //Or this.innerHTML, this.innerText});	
$("#VendorMaterialTotalAmount").val(sum);
$("#TotalMaterial").html("$" +sum);
$("#MaterialDiv").html("$" +sum);
changeCalcultion();
}
</script>