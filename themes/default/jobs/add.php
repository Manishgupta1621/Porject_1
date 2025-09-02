<?php include('jobJS.php');


$autoJobNumber =  getCompanyJobPreset($this->session->userdata('CompanyID'));


?>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.8.0.min.js"></script>
<link href="<?php echo SITE_THEME;?>default/assets/css/uploadfilemulti.css" rel="stylesheet">
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.8.0.min.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.fileuploadmulti.min.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){


	   


	   $('#copy_address').change(function () {


			if($(this).is(':checked')){	


			//alert("checked");			


				$('#JobLabel').val($('#JobAddress').val());


			}else {


				//alert("Not checked");	


				$('#JobLabel').val('');


			} 


	});




















   




















   $(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});




















   $(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});




















   $("#statustxt").val('');




















   $("select#insurance").change();




















   });




















</script>
<style type="text/css">
img {
	border-width: 0
}
* {
	font-family:'Lucida Grande', sans-serif;
}
</style>
<script>




















   function changeOverRideSettings(SaleRepId){




















    $.ajax({




















    type: "POST",




















    url:  "<?php echo site_url('jobs/getSalesPayment');?>",




















    data: {SaleRepId : SaleRepId},




















    dataType: "json",




















    success: function(resp){




















   $.each(resp.SalePerson, function(d, v){




















    $("#CommissionOnProfit").val(v.CommissionOnProfit);




















    $("#CommissionOnGross").val(v.CommissionOnGross);




















    $("#ManagementFee").val(v.ManagementFee);




















    $("#OverheadCosts").val(v.OverheadCosts);   




















    $("#DrawOnClientPayments").val(v.DrawOnClientPayments); 




















    $("#DrawOnContractAmount").val(v.DrawOnContractAmount); 




















   });




















    }




















   });




















     }




















	 




















	 function getClientInfo(ClientID){	 




















			 $.ajax({




















				type: "POST",




















				url:  "<?php echo site_url('jobs/getClientInfo');?>",




















				data: {ClientID : ClientID},




















				dataType: "json",




















				success: function(resp){




















				   $.each(resp.ClientInfo, function(d, v){




















							$("#JobAddress").val(v.AddressLine1 + ','+v.AddressLine2 + ','+v.City );




















							//$("#JobLabel").val(v.AddressLine1 + ','+v.AddressLine2 + ','+v.City );




















							




















				   });




















				}




















			}); 




















	 




















	 }




















   




















     




















   




















   




















   




















    function remove_doc(id){        




















   




















        if (confirm("Are you sure you want to delete?")) {




















   $.ajax({




















   type: "POST",




















   url:  "<?php echo site_url('jobs/remove_temp_document/');?>",




















   data: {document_name : $("#move_document"+id).val()  },




















   success: function(resp){




















    $("#move_document"+id).val('');




















   }




















   });




















        }




















        return false;




















    }




















   $(document).ready(function()




















   {




















   var timeJob =    (new Date().getTime());




















   var i = 1;




















   var settings = {




















    url: "<?php echo site_url('jobs/document_multiple/');?>"+"/"+timeJob,




















    currentTime : timeJob,




















    base_url: "<?php echo base_url('assets/jobstemp/');?>",




















    method: "POST",




















    allowedTypes: "pdf,jpg,bit,doc,docx,csv,xls",




















    fileName: "myfile",




















    maxFileSize:"15700000",




















    maxFileCount: "10",




















    multiple: true,




















    onSuccess:function(files,data,xhr)




















    {




















    var obj = JSON.parse(data);




















    var hidden = '<input type="hidden" name="move_document['+i+']" id="move_document'+i+'" value="'+obj.file+'">';




















        $("#status").html("<font color='green'>Upload is success</font>");




















        $("#statusHidden").append(hidden);




















         i++;




















    },




















       afterUploadAll:function()




















       {




















           //alert("all images uploaded!!");




















       },




















    deleteCallback: "<?php echo site_url('jobs/document_multiple/');?>",




















    onError: function(files,status,errMsg)




















    {       




















        $("#status").html("<font color='red'>Upload is Failed</font>");




















    }




















   }




















   $("#mulitplefileuploader").uploadFile(settings);




















   });




















   




















</script>

<div id="add_venderpage">
  <div class="maintopbg jobbg1">
    <div class="zspacer mobile"></div>
    <div class="ztitlesep bgblue col-md-31">
      <h2>Job Management - <?php echo $title; ?> </h2>
    </div>
    <div class="clear invis"></div>
  </div>
  <div class="table-responsive">
    <div class="col-md-100 col-md-offset-0 col-sm-offset-2">
      <hr>
      <form name="UploadForm" id="UploadForm" method="post" action="




















            <?php echo base_url();?>jobs/add" onsubmit="return job_form_submit()">
        <div class="row">
          <div class="col-md-100 zfirstsection">
            <h3 class="title">Personal Details</h3>
            <div class="col-md-50">
              <div class="top-margin clearfix">
                <div class="col-md-100">
                  <label class="col-md-30 col-md-offset-10">Job #: <span class="text-danger">* </span> </label>
                  <div class=" col-md-40">
                    <input type="text" name="job" id="job" maxlength = "10" class="form-control" value="<?php if($this->input->post('job')) { echo $this->input->post('job'); } else { echo $autoJobNumber;}?>" onkeyup="remove_error_msg('job')" readonly >
                    <?php echo form_error('job','




















                                 <p class="error">','




















                                 </p>');?>
                    <p id="job_number_error" class="error"></p>
                  </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-100">
                  <label class="col-md-30 col-md-offset-10">Name: <span class="text-danger">* </span> </label>
                  <div class=" col-md-40">
                    <input type="text" name="name" id="name" maxlength = "100" class="form-control" value="<?php echo @$_POST['name'] ?>" onkeyup="remove_error_msg('name')">
                    <?php echo form_error('name','




















                                 <p class="error">','




















                                 </p>');?> </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-100">
                  <label class="col-md-30 col-md-offset-10">Contract Amount: <span class="text-danger">* </span> </label>
                  <div class=" col-md-40">
                    <input type="text"  name="contract_amt" id="contract_amt" class="form-control curMask" value="<?php if($this->input->post('contract_amt')) { echo ''.$this->input->post('contract_amt');} else { echo ' $0.00'; }  ?>" onkeyup="remove_error_msg('contract_amt')" >
                    <?php echo form_error('contract_amt','




















                                 <p class="error">','




















                                 </p>');?> </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-100">
                  <label class="col-md-30 col-md-offset-10">Client: <span class="text-danger">* </span> </label>
                  <div class=" col-md-40">
                    <select class="form-control" name="client" id="client" onchange="getClientInfo(this.value)">
                      <option value=""></option>
                      <?php foreach($client as $record) {    $selectedclient = '';   if($this->input->post('client') && $this->input->post('client')==$record['ClientID']) {$selectedclient = 'selected="selected"'; }   ?>
                      <option value="<?php echo $record['ClientID'];?>" 




















                                    <?php echo $selectedclient;?>> <?php echo $record['ClientName'];?> </option>
                      <?php } ?>
                    </select>
                    <?php echo form_error('client','




















                                 <p class="error">','




















                                 </p>');?> </div>
                  <div class="col-md-20"> <a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="Client" data-toggle="modal" data-target="#myModal_1"> Quick Add </a> </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-100">
                  <label class="col-md-30 col-md-offset-10">Salesperson: <span class="text-danger">* </span> </label>
                  <div class="col-md-40">
                    <select class="form-control" name="sales_person" id="sales_person" onchange="changeOverRideSettings(this.value)">
                      <?php foreach($Salesperson as $record) {    $selectedperson = '';  if($record['salespersonID']==19) {$selectedperson = 'selected="selected"';  }   if($this->input->post('sales_person') && $this->input->post('sales_person')==$record['salespersonID']) {$selectedperson = 'selected="selected"';    }   ?>
                      <option value="<?php echo $record['salespersonID'];?>" <?php echo $selectedperson;?>><?php echo $record['SalePersonName'];?> </option>
                      <?php } ?>
                    </select>
                    <?php echo form_error('sales_person','




















                                 <p class="error">','




















                                 </p>');?> </div>
                  <div class="col-md-20"> <a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="Salesperson" data-toggle="modal" data-target="#myModal_1"> Quick Add </a> </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-30 col-md-offset-10">Address: <span class="text-danger">* </span> </label>
                <div class=" col-md-40">
                  <textarea class="form-control " name="JobAddress" id="JobAddress"><?php if($this->input->post('JobAddress')) { echo $this->input->post('JobAddress');}  ?>
</textarea>
                </div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-30 col-md-offset-10">Permit Cost: <span class="text-danger">* </span> </label>
                <div class=" col-md-40">
                  <input type="text" name="permit_cost" id="permit_cost"    class="form-control curMask" value="<?php if($this->input->post('permit_cost')) { echo '$'.$this->input->post('permit_cost');} else { echo ' $0.00'; }  ?>" onkeyup="remove_error_msg('permit_cost')">
                  <?php echo form_error('permit_cost','




















                              <p class="error">','




















                              </p>');?> </div>
              </div>
              <div class="top-margin clearfix">
                <label class="col-md-30 col-md-offset-10">Gross Lead Cost: <span class="text-danger">* </span> </label>
                <div class=" col-md-40">
                  <input type="text" name="gross_lead_cost" placeholder="$" id="gross_lead_cost" class="form-control curMask"  value="<?php if($this->input->post('gross_lead_cost')) { echo ' $'.$this->input->post('gross_lead_cost');} else { echo ' $0.00'; }  ?>" onkeyup="remove_error_msg('fixed_lead_cost')">
                  <?php echo form_error('gross_lead_cost','




















                              <p class="error">','




















                              </p>');?> </div>
              </div>
            </div>
            <div class="col-md-50">
              <div class="col-md-100">
                <div class="top-margin clearfix">
                  <div class="col-md-100">
                    <label class="col-md-30 col-md-offset-10">Manager: <span class="text-danger">* </span> </label>
                    <div class=" col-md-40">
                      <select class="form-control" name="manager" id="manager">
                        <?php foreach($manager as $record) {    $selectedmanager = '';  if($record['PersonID']==11) {$selectedmanager = 'selected="selected"'; }   if($this->input->post('manager') && $this->input->post('manager')==$record['PersonID']) {$selectedmanager = 'selected="selected"'; }   ?>
                        <option value="<?php echo $record['PersonID'];?>"<?php echo $selectedmanager;?>><?php echo $record['ManagerName'];?></option>
                        <?php } ?>
                      </select>
                      <?php echo form_error('manager','




















                                    <p class="error">','




















                                    </p>');?> </div>
                    <div class="col-md-20"> <a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="Manager" data-toggle="modal" data-target="#myModal_1"> Quick Add </a> </div>
                  </div>
                </div>
                <div class="top-margin clearfix">
                  <div class="col-md-100">
                    <label class="col-md-30 col-md-offset-10">Insurance Adjustor: <span class="text-danger">* </span> </label>
                    <div class=" col-md-40">
                      <select class="form-control" name="insurance" id="insurance" onchange="getInsuranceCompany(this.value)">
                        <?php       foreach($InsuranceAdjustor as $record) {    $selectedAdjustor = ''; if($record['insuranceadjusterID']==3) {$selectedAdjustor = 'selected="selected"';   }   if($this->input->post('insurance') && $this->input->post('insurance')==$record['insuranceadjusterID']) {$selectedAdjustor = 'selected="selected"';  }   ?>
                        <option value="<?php echo $record['insuranceadjusterID'];?>"<?php echo $selectedAdjustor;?>><?php echo $record['Name'];?> </option>
                        <?php } ?>
                      </select>
                      <?php echo form_error('manager','




















                                    <p class="error">','




















                                    </p>');?> </div>
                    <div class="col-md-20"> <a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Quick Add </a> </div>
                  </div>
                </div>
                <div class="top-margin clearfix" id="ins_com" style="display:none;">
                  <label class="col-md-30 col-md-offset-10">Insurance Company: <span class="text-danger">* </span> </label>
                  <div class=" col-md-40">
                    <input type="text" name="insurance_company" id="insurance_company" maxlength = "100" class="form-control" readonly  >
                  </div>
                </div>
                <div class="top-margin clearfix" id="ins_com" >
                  <label class="col-md-30 col-md-offset-10">Claim Number: <span class="text-danger">* </span> </label>
                  <div class=" col-md-40">
                    <input type="text" name="ClaimNumber" id="ClaimNumber" maxlength = "100" class="form-control"   >
                  </div>
                </div>
                <div class="top-margin clearfix" id="ins_com" >
                  <label class="col-md-30 col-md-offset-10">Job Status: <span class="text-danger">* </span> </label>
                  <div class=" col-md-40">
                    <select class="form-control" name="JobStatus_ID" id="JobStatus_ID" >
                      <?php      foreach($JobStatus as $status) {    $selectedJobStatus = '';        if($this->input->post('JobStatus_ID') && $this->input->post('JobStatus_ID')==$status['JobStatusID']) {$selectedJobStatus = 'selected="selected"';   }   ?>
                      <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>
                      <?php } ?>
                    </select>
                    <?php echo form_error('JobStatus_ID','




















                                 <p class="error">','




















                                 </p>');?> </div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-30 col-md-offset-10">Job Address: <span class="text-danger">* </span> </label>
                  <div class=" col-md-40">
                    <textarea class="form-control " name="JobLabel"  id="JobLabel"><?php if($this->input->post('JobLabel')) { echo $this->input->post('JobLabel');}  ?>
</textarea>
                    <p>
                      <input type="checkbox" name="copy_address" id="copy_address">
                      Same Job Address</p>
                  </div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-30 col-md-offset-10">Fixed Lead Cost: <span class="text-danger">* </span> </label>
                  <div class=" col-md-40">
                    <input type="text" name="fixed_lead_cost" placeholder="$" id="fixed_lead_cost" class="form-control curMask"  value="<?php if($this->input->post('fixed_lead_cost')) { echo ' $'.$this->input->post('fixed_lead_cost');} else { echo ' $0.00'; }  ?>" onkeyup="remove_error_msg('fixed_lead_cost')">
                    <?php echo form_error('fixed_lead_cost','




















                                 <p class="error">','




















                                 </p>');?> </div>
                </div>
              </div>
            </div>
          </div>
          
          <!--end first section--> 
          
        </div>
        <div class="row" id="commission_div">
          <div class="col-md-100 zsecondsection margin-top-40">
            <div class="col-md-60">
              <h3 class="title">Company Details</h3>
              <div class="top-margin clearfix">
                <div class="col-md-52">
                  <label class="col-md-offset-5 fleft">Commission on Profit: </label>
                  <div class="col-md-offset-5 fleft"> <?php echo $PaymentSettingData->CommissionOnProfit;?>% </div>
                </div>
                <div class="col-md-48">
                  <label class="fleft">Override : <span class="text-danger">* </span> </label>
                  <div class="col-md-offset-5 fleft">
                    <input type="text" class="form-control perMask" name="CommissionOnProfit" value="0.00%" id="CommissionOnProfit">
                  </div>
                  <?php echo form_error('CommissionOnProfit','




















                              <p class="error">','




















                              </p>');?> </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-52">
                  <label class="col-md-offset-5 fleft">Commission on Gross </label>
                  <div class="col-md-offset-5 fleft"> <?php echo $PaymentSettingData->CommissionOnGross;?>% </div>
                </div>
                <div class="col-md-48">
                  <label class="fleft">Override: <span class="text-danger">* </label>
                  <div class="col-md-offset-5 fleft">
                    <input type="text" class="form-control perMask" name="CommissionOnGross" value="0.00 %" id="CommissionOnGross">
                    <?php echo form_error('CommissionOnGross','




















                                 <p class="error">','




















                                 </p>');?> </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-52">
                  <label class="col-md-offset-5 fleft">Management Fee </label>
                  <div class="col-md-offset-5 fleft"> <?php echo $PaymentSettingData->ManagementFee;?>% </div>
                </div>
                <div class="col-md-48">
                  <label class="fleft">Override: <span class="text-danger">* </label>
                  <div class="col-md-offset-5 fleft">
                    <input type="text" class="form-control perMask" name="ManagementFee" value="0.00 %" id="ManagementFee">
                    <?php echo form_error('ManagementFee','




















                                 <p class="error">','




















                                 </p>');?> </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-52">
                  <label class="col-md-offset-5 fleft">Overhead Cost </label>
                  <div class="col-md-offset-5 fleft"> <?php echo $PaymentSettingData->OverheadCosts;?>% </div>
                </div>
                <div class="col-md-40">
                  <label class="fleft">Override: <span class="text-danger">* </label>
                  <div class="col-md-offset-5 fleft">
                    <input type="text" class="form-control perMask" name="OverheadCosts" value="0.00 %"  id="OverheadCosts">
                    <?php echo form_error('OverheadCosts','




















                                 <p class="error">','




















                                 </p>');?> </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-52">
                  <label class="col-md-offset-5 fleft">Draw on Client Payments </label>
                  <div class="col-md-offset-5 fleft"> <?php echo $PaymentSettingData->DrawOnClientPayments;?>% </div>
                </div>
                <div class="col-md-40">
                  <label class="fleft">Override: <span class="text-danger">* </label>
                  <div class="col-md-offset-5 fleft">
                    <input type="text" class="form-control perMask" name="DrawOnClientPayments"  value="0.00 %" id="DrawOnClientPayments">
                    <?php echo form_error('DrawOnClientPayments','




















                                 <p class="error">','




















                                 </p>');?> </div>
                </div>
              </div>
              <div class="top-margin clearfix">
                <div class="col-md-52">
                  <label class="col-md-offset-5 fleft">Draw on Contract Amount </label>
                  <div class="col-md-offset-5 fleft"> <?php echo $PaymentSettingData->DrawOnContractAmount;?>% </div>
                </div>
                <div class="col-md-40">
                  <label class="fleft">Override: <span class="text-danger">*</span> </label>
                  <div class="col-md-offset-5 fleft">
                    <input type="text" class="form-control perMask" name="DrawOnContractAmount" value="0.00 %" id="DrawOnContractAmount">
                    <?php echo form_error('DrawOnContractAmount','




















                                 <p class="error">','




















                                 </p>');?> </div>
                </div>
              </div>
            </div>
            <div class="col-md-40">
              <div class="greybg">
                <h3 class="title">Documents & Notes</h3>
                <div class="top-margin clearfix">
                  <label class="col-md-20">Document: </label>
                  <div class=" col-md-80">
                    <div id="mulitplefileuploader">Upload</div>
                    <div id="status"></div>
                    <div id="statusHidden"></div>
                  </div>
                </div>
                <div class="top-margin clearfix">
                  <label class="col-md-20">Notes: <span class="text-danger">* </span> </label>
                  <div id="msgNote"></div>
                  <div class=" col-md-80">
                    <textarea class="form-control" name="note" id="note">




















    <?php //echo @$_POST['note'] ?>




















</textarea>
                    <div class="col-md-80">
                      <input type="hidden" name="noteID" id="noteID">
                      <input type="hidden" name="countnum" id="countnum" value="1">
                      <input type="button" id="submit_note" class="btn btn-action bluebtn" value="Save Note" onclick="temp_save()" >
                      <input type="button" id="cancel_note" class="btn blackbtn btn-action" value="Clear" >
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- end second section--> 
          
        </div>
        <hr>
        <div class="clear rowsep"></div>
        <div class="col-md-100">
          <div class="clearfix">
            <label class="col-md-30 col-md-offset-10"> </label>
            <div class=" col-md-40">
              <button class="btn smallbtn redbtn btn-action" style="max-height: 38px;" type="submit" >Save </button>
              <button style="max-height: 38px;" class="btn smallbtn marleft blackbtn btn-action" type="button" onclick="window.location.href='




















                        <?php echo base_url();?>jobs/index'">Cancel </button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
  
  <!--Add JOb END/--> 
  
</div>

<!---- Quick Add ------>

<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">× </button>
        <!--Add form for Add Sales Rep and Insurance Adjustor popup(Need to ass conditional here for Sales Rep vs Insurance Adjustor) - Used to say Add Client - May change an add client form-->
        <h4 id="myModalLabel" class="modal-title">Add - Person</h4>
      </div>
      <div class="modal-body">
        <form role="form" data-toggle="validator">
          <div class="row">
            <div class="form-group col-md-50">
              <label>First Name <span class="color-red">* </span> </label>
              <input type="text" class="form-control" id="FirstName" placeholder="First Name" >
              <div class="help-block with-errors"></div>
            </div>
            <div class="form-group col-md-50">
              <label>Last Name <span class="color-red">* </span> </label>
              <input type="text" class="form-control" id="LastName"  placeholder="Last Name" >
              <div class="help-block with-errors"></div>
            </div>
            <div class="form-group col-md-50">
              <label>Email Address </label>
              <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
              <div class="help-block with-errors"></div>
            </div>
            <div class="form-group col-md-50" id="Modal_InsuranceCompany" style="display:none">
              <label>Insurance Company <span class="color-red">* </span> </label>
              <select class="form-control" name="InsuranceCompany" id="InsuranceCompany" >
                <?php foreach($InsuranceCompanies as $record) {    $selectedInsuranceCompanies = '';    if($record['ID']==3) {$selectedInsuranceCompanies = 'selected="selected"';  }    ?>
                <option value="




















                           <?php echo $record['ID'];?>" 




















                           <?php echo $selectedInsuranceCompanies ;?> > <?php echo $record['Name'];?> </option>
                <?php } ?>
              </select>
              <div class="help-block with-errors"></div>
            </div>
          </div>
          <input type="hidden" id="addtype" name="addtype" value="">
        </form>
      </div>
      <div class="modal-footer">
        <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn black btn mrg_btn_top" type="button" value="Save" id="QuickAddSave">
      </div>
    </div>
  </div>
</div>

<!--ends Quick Add Form-->

<div class="container text-center"></div>
</div>
<?php include 'quickadd.php' ?>
<script>




















   function getInsuranceCompany(AdjustorID){




















    $.ajax({




















    type: "POST",




















    url:  "<?php echo site_url('jobs/getAjaxInsuranceCompany/');?>/"+AdjustorID,




















    data: {AdjustorID : AdjustorID},




















    success: function(resp){




















   $('#ins_com').show();




















   $('#insurance_company').val(resp);




















    }




















     });




















    }




















   




















</script>