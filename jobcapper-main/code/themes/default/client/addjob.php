<?php include('jobJS.php'); 

if($ClientInfo[0]['ClientID'] == ''){
	//redirect('client-management');
}
?>
<?php /* Script for Document Upload */ ?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>

<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css"/>

<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css"/>

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>
<link href="<?php echo SITE_THEME;?>default/assets/css/uploadfilemulti.css" rel="stylesheet">
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.fileuploadmulti.min.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<?php /* Script for Multiple seclect*/ ?>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/js/style.css" type="text/css" media="screen" charset="utf-8" />
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.fcbkcomplete.js" type="text/javascript" charset="utf-8"></script>

<script type="text/javascript">
function edit_client_address(AddressID){
  $.ajax({   
      type: "POST",   
      url:  "<?php echo site_url('ajaxdata/edit_client_address');?>",   
      data: {AddressID:AddressID},  
      success: function(resp){   
        $('#myModal_edit_client_address').html(resp).modal();   
        
      }   
    }); 

}

function setpresetforjob(job_preset_value){
$("#JobPreset").val(job_preset_value);
}

   $(function(){
		$('#jobCapperJobPhone').mask("(999)-999-9999");
		$('#QuickJobPresetSave').click( function() {
			//alert("dd");
			var job_preset_value = $("#JobPresetPop").val();
			var job_preset_jobnumber = $("#JobNumber").val();
			$("#JobPresetModel").html(job_preset_value+'-'+job_preset_jobnumber);
			$("#JobPreset").val(job_preset_value);
			$('#myModal_JobPreset').modal('hide');
      		//e.preventDefault();
		});	
		 useAddressCheck('#copy_address');
	   	 $('#copy_address').change(function () {
			 useAddressCheck(this);//common method
		});   //$("#demo2").maskMoney();
   $(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
   $(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: ' $'});
   $("#statustxt").val('');
   $("select#insurance").change();
   $( "#start_date" ).datepicker({changeYear: true});
	$( "#start_date" ).datepicker( "option", "dateFormat", "m/d/y" );
	$("#start_date").datepicker('setDate', new Date());
   });
   
   //useAddressCheck checkbox method
	function useAddressCheck(th){
		if($(th).is(':checked')){
				$('.jobcapperReadOnly').attr('disabled',true);
				$('#Jobstate').attr("disabled", true);
				$("#JobLabel").hide();
				$("#use_client_address").val('yes');
				$("#job_address_with_address").show();
				$('#Jobaddress1').val($('#address1').val());
				$('#Jobaddress2').val($('#address2').val());
				$('#Jobcity').val($('#city').val());
				var state = $('#state').val();
				$('#Jobstate option[value=' + state + ']').attr('selected','selected');
				$('#Jobzip').val($('#zip').val());
				$('#JobLabel').val($('#ClientAddress').val());
			}else {
				$('.jobcapperReadOnly').attr('disabled',false);
				$('#Jobstate').attr("disabled", false);
				$("#use_client_address").val('no');
				$("#job_address_with_address").show();
				//alert("Not checked");	
				$('#Jobaddress1').val('');
				$('#Jobaddress2').val('');
				$('#Jobcity').val('');
				$('#Jobstate').val('');
				$('#Jobzip').val('');
				$('#JobLabel').val('');
			}
	}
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
	getassignManager(SaleRepId)
		$.ajax({
			type: "POST",
		    url:  "<?php echo site_url('jobs/getSalesPayment');?>",
			data: {SaleRepId : SaleRepId},
			dataType: "json",
			success: function(resp){
			$.each(resp.SalePerson, function(d, v){
				
				if(v.CommissionOnProfit != null){	
					$("#CommissionOnProfit").val(v.CommissionOnProfit);
				}else{
					$("#CommissionOnProfit").val('<?php echo $PaymentSettingData->CommissionOnProfit?>'+'%');	
				}
				if(v.CommissionOnGross != null){	
					$("#CommissionOnGross").val(v.CommissionOnGross);
				}else{
					$("#CommissionOnGross").val('<?php echo $PaymentSettingData->CommissionOnGross?>'+'%');	
				}
				if(v.ManagementFee != null){	
					$("#ManagementFee").val(v.ManagementFee);
				}else{
					$("#ManagementFee").val('<?php echo $PaymentSettingData->ManagementFee?>'+'%');	
				}
				if(v.OverheadCosts != null){	
					$("#OverheadCosts").val(v.OverheadCosts);
				}else{
					$("#OverheadCosts").val('<?php echo $PaymentSettingData->OverheadCosts?>'+'%');	
				}
				if(v.DrawOnClientPayments != null){	
					$("#DrawOnClientPayments").val(v.DrawOnClientPayments);
				}else{
					$("#DrawOnClientPayments").val('<?php echo $PaymentSettingData->DrawOnClientPayments?>'+'%');	
				}
				
				if(v.DrawOnContractAmount != null){	
					$("#DrawOnContractAmount").val(v.DrawOnContractAmount);
				}else{
					$("#DrawOnContractAmount").val('<?php echo $PaymentSettingData->DrawOnContractAmount?>'+'%');	
				}
				
				// Flat Commission				
				if(v.FlatCommOnProfit != null && v.FlatCommOnProfit != ''){	
					$("#FlatCommOnProfit").val('$'+v.FlatCommOnProfit);
				}else{
					$("#FlatCommOnProfit").val('$<?php echo $PaymentSettingData->FlatCommOnProfit?>');	
				}
				
				if(v.FlatCommOnGross != null && v.FlatCommOnGross != ''){	
					$("#FlatCommOnGross").val('$'+v.FlatCommOnGross);
				}else{
					$("#FlatCommOnGross").val('$<?php echo $PaymentSettingData->FlatCommOnGross?>');	
				}
				
				if(v.FlatOverheadCosts != null && v.FlatOverheadCosts != ''){	
					$("#FlatOverheadCosts").val('$'+v.FlatOverheadCosts);
				}else{
					$("#FlatOverheadCosts").val('$<?php echo $PaymentSettingData->FlatOverheadCosts?>');	
				}
				
				if(v.FlatDrawOnClientPayments != null && v.FlatDrawOnClientPayments != ''){	
					$("#FlatDrawOnClientPayments").val('$'+v.FlatDrawOnClientPayments);
				}else{
					$("#FlatDrawOnClientPayments").val('$<?php echo $PaymentSettingData->FlatDrawOnClientPayments?>');	
				}
				
				if(v.FlatDrawOnContractAmount != null && v.FlatDrawOnContractAmount != ''){	
					$("#FlatDrawOnContractAmount").val('$'+v.FlatDrawOnContractAmount);
				}else{
					$("#FlatDrawOnContractAmount").val('$<?php echo $PaymentSettingData->FlatDrawOnContractAmount?>');	
				}
				
				
				
				
				
				
				/* $("#CommissionOnGross").val(v.CommissionOnGross);
				$("#ManagementFee").val(v.ManagementFee);
				$("#OverheadCosts").val(v.OverheadCosts); 
				$("#DrawOnClientPayments").val(v.DrawOnClientPayments); 
				$("#DrawOnContractAmount").val(v.DrawOnContractAmount);  */
		   });
		}
		});
   }
   
   function getassignManager(SaleRepId){
   
		$.ajax({
			type: "POST",
		    url:  "<?php echo site_url('jobs/getassignManager');?>",
			data: {SaleRepId : SaleRepId},
			dataType: "json",
			success: function(resp){
			$("#display_sales_manager").html("Unassinged");
			$("#display_sales_manager").val("Unassinged")
			$.each(resp.SalePerson, function(d, v){
				if(resp.SalePerson.PersonName !="") {
					$("#display_sales_manager").html(resp.SalePerson.PersonName)
					$("#display_sales_manager").val(resp.SalePerson.PersonName);
				}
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
   $(document).ready(function() {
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
    onSuccess:function(files,data,xhr){
    var obj = JSON.parse(data);
    var hidden = '<input type="hidden" name="move_document['+i+']" id="move_document'+i+'" value="'+obj.file+'">';
	$("#status").html("<font color='green'>Upload is success</font>");
    $("#statusHidden").append(hidden);
	i++;
	 },
       afterUploadAll:function(){
           //alert("all images uploaded!!");
       },
    deleteCallback: "<?php echo site_url('jobs/document_multiple_s/');?>",
    onError: function(files,status,errMsg){
    $("#status").html("<font color='red'>Upload is Failed</font>");
    }
   }
   $("#mulitplefileuploader").uploadFile(settings);
   });
   
</script>
<script>

$(document).ready(function(){
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
		
		$(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");
	});
	
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
		
		$(this).closest('.slider_content_row,.slider_content_row_2').removeClass("focused");
	});
});
</script>
<?php  
$i = 1;
$presetName = '';
foreach($JobPreset as $preset) {   

	if($UserData->CompanyPresetID==$preset['ID']){
	 $presetName = $preset['Preset'];
	}
	
	$i++;
} 

?>
<div class="container">
  <div class="responsive_space">
    <div id="add_venderpage">
      <div class="table-responsive small_row_release">
        <div class="row">
          <form name="UploadForm" id="UploadForm" method="post" action="<?php echo base_url();?>client/addjob" onsubmit="return job_form_submit()" class="small_fields">
            <input type="hidden" name="job" id="job" maxlength = "10" class="form-control col-md-30" value="<?php if($this->input->post('job')) { echo $this->input->post('job'); } else { echo $autoJobNumber;}?>" onkeyup="remove_error_msg('job')" >
			
            <input type="hidden" name="JobPreset" id="JobPreset" value="<?php if($this->input->post('JobPreset')) { echo $this->input->post('JobPreset'); } else { echo $presetName;}?>">
            <input type="hidden" name="client" id="client" value="<?php echo $ClientInfo[0]['ClientID'];?>">
            <div class="col-md-100 zfirstsection top-margin">
            <div class="col-md-49 top-margin">
              <h3 class="subtitleleft"><span>Add job</span>
                <div class="col-md-89 title_controls">&nbsp; 
				<?php
				//pr($UserData->CompanyPresetID);
				?>
			 <div class="col-md-40 title_controls">
              <select class="form-control" name="JobPresetPop" id="JobPresetPop" onchange="setpresetforjob(this.value)" >
                <?php      
				foreach($JobPreset as $preset) {    $selectedpreset = '';
					 if($UserData->CompanyPresetID==$preset['ID']) {
						 $selectedpreset = 'selected="selected"';  
						 } 
					 if($this->input->post('JobPreset') && $this->input->post('JobPreset')==$preset['Preset']) {
						 $selectedpreset = 'selected="selected"';  
						 }   
					?>
                <option value="<?php echo $preset['Preset'];?>" <?php echo $selectedpreset;?>><?php echo $preset['Preset'];?>-<?php echo $autoJobNumber; ?> </option>
                <?php } ?>
              </select>
			  </div>
			  
				<?php /* ?><a href="javascript:void(0)" data-id="JobPersetModel" data-toggle="modal" data-target="#myModal_JobPreset" id="JobPresetModel"> <?php echo $presetName;?>-<?php echo $autoJobNumber ?></a> <?php */ ?>
				
				<a class="fright" href="javascript:void(0)" data-id="ClientModel" data-toggle="modal" data-target="#myModal_Client" id="ClientModel"><?php echo $ClientInfo[0]['FirstName'].' '.  $ClientInfo[0]['LastName'] ?></a> </div>
                <?php /* Code Commented By Pran 
				<div class="col-md-30 title_controls">
                  <select name="JobPreset" class="form-control ">
                    <?php  
								 foreach($JobPreset as $preset) {   
								 $selectedpreset = '';
								 if($this->input->post('JobPreset') && $this->input->post('JobPreset')==$preset['Preset']) {
									 $selectedpreset = 'selected="selected"';
									 
									 }   ?>
                    <option value="<?php echo $preset['Preset'];?>" <?php echo $selectedpreset;?>><?php echo $preset['Preset'];?> </option>
                    <?php } ?>
                  </select>
                </div>
                <div class="col-md-20 title_controls">
                  <input type="text" name="job" id="job" maxlength = "10" class="form-control col-md-30" value="<?php if($this->input->post('job')) { echo $this->input->post('job'); } else { echo $autoJobNumber;}?>" onkeyup="remove_error_msg('job')" readonly="readonly" >
                  <?php echo form_error('job',' <p class="error">','</p>');?>
				  </div>*/ ?>
                <div class="clear"></div>
              </h3>
              <div class="col-md-25  top-margin">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Contract Amount:</label>
                  <div class=" col-md-100 ">
                    <div class="slider_txtfield">
                      <input type="text"  name="contract_amt" id="contract_amt" class="form-control curMask" value="<?php if($this->input->post('contract_amt')) { echo ''.$this->input->post('contract_amt');} else { echo ' $0.00'; }  ?>" onkeyup="remove_error_msg('contract_amt')" >
                    </div>
                    <?php echo form_error('contract_amt','<p class="error">','</p>');?> </div>
                </div>
              </div>
              <div class="col-md-25 top-margin">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Status:</label>
                  <div class=" col-md-100">
                    <div class="slider_txtfield">
                      <select class="form-control" name="JobStatus_ID" id="JobStatus_ID" >
                        <?php  foreach($JobStatus as $status) {
								 $selectedJobStatus = '';       
									if($this->input->post('JobStatus_ID') && $this->input->post('JobStatus_ID')==$status['JobStatusID']) 
									{
									$selectedJobStatus = 'selected="selected"';  
									}
								 ?>
                        <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>
                        <?php } ?>
                      </select>
                    </div>
                    <?php echo form_error('JobStatus_ID','
                                 <p class="error">','
                                 </p>');?> </div>
                </div>
              </div>
              <div class="col-md-25  top-margin">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Claim Number:</label>
                  <div class=" col-md-100" >
                    <div class="slider_txtfield">
                      <input type="text" name="ClaimNumber" id="ClaimNumber" maxlength = "100" class="form-control"   />
                    </div>
                  </div>
                </div>
              </div>
			  <div class="col-md-25  top-margin">
                <div class="slider_content_row_2">
                  <label class="col-md-100">Start Date:</label>
                  <div class=" col-md-100 ">
                    <div class="slider_txtfield">
                      <input type="text"  name="start_date" id="start_date" class="form-control" value="<?php if($this->input->post('start_date')) { echo ''.$this->input->post('start_date');} ?>" onkeyup="remove_error_msg('start_date')" >
                    </div>
                    <?php echo form_error('start_date','<p class="error">','</p>');?> </div>
                </div>
              </div>
              <div class="top-margin">&nbsp;</div>
              <div class="min-Height-Add-job small_row_release">
                <div class="row">
                  <div class="col-md-30 top-margin">
                    <div class="greybg ">
                      <h3 class="subtitleleft">Client Address</h3>
                      <div>
                        <div class="top-margin clearfix">
                        
                          <div class="slider_content_row_2">
                  <label class="col-md-100">phone number:</label>
                  <div class=" col-md-100 ">
                    <div class="slider_txtfield">
                      <input type="text" placeholder="" name="jobCapperJobPhone" id="jobCapperJobPhone" onkeypress="return isNumber(event)"/>
                    </div>
                     </div>
                </div>
                          <label class="col-md-100" id="client_address_display">
                          <?php 
							
							if($ClientInfo[0]['AddressLine1']) { ?>
                          <p > <?php echo $ClientInfo[0]['AddressLine1'];?></p>
                          <?php }?>
                          <?php if($ClientInfo[0]['AddressLine2']) { ?>
                          <p > <?php echo $ClientInfo[0]['AddressLine2'];?></p>
                          <?php }?>
                          <p >
                            <?php if($ClientInfo[0]['City']) { 
								  echo $ClientInfo[0]['City'].',';
							 }?>
                            <?php if($ClientInfo[0]['State']) { 
								  echo $ClientInfo[0]['State'].',';
							 }?>
                            <?php if($ClientInfo[0]['Zip']) { 
								  echo $ClientInfo[0]['Zip'];
							 }?>
                          </p>
                          <p> <a href="javascript:void(0)" onclick="edit_client_address(<?php echo $ClientInfo[0]['addressID'];?>)"> Edit Address</a> </p>
                          <input type="hidden" maxlength = "100" name="address1" id="address1" class="form-control" value="<?php echo $ClientInfo[0]['AddressLine1'] ?>" readonly>
                          <input type="hidden" maxlength = "100" name="address2" id="address2"class="form-control" value="<?php echo $ClientInfo[0]['AddressLine2'] ?>" readonly>
                          <input type="hidden" name="city" id="city" maxlength = "100" class="form-control" value="<?php echo $ClientInfo[0]['City'] ?>" readonly>
                          <input type="hidden" class="form-control" name="state" id="state" value="<?php echo $ClientInfo[0]['State'] ?>"  readonly >
                          <input type="hidden" class="form-control" name="zip" id="zip" maxlength = "5" value="<?php echo $ClientInfo[0]['Zip'] ?>"  readonly >
                          </label>
                          <div class="col-md-1"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-68 col-md-offset-2 top-margin">
                    <div class="greybg">
                      <h3 class="subtitleleft">Job Address
                        <p class="title_check">
                          <input type="checkbox" name="copy_address" id="copy_address">
                          Use Client Address</p>
                      </h3>
                      <div id="job_address_with_address" >
                        <div class="col-md-100 top-margin">
                          <div class="col-md-100">
                            <div class="slider_content_row_2">
                              <div class="slider_txtfield">
                                <input placeholder="Address Line 1" type="text" maxlength = "100" name="Jobaddress1" id="Jobaddress1" class="form-control jobcapperReadOnly" >
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-100 top-margin">
                          <div class="col-md-100">
                            <div class="slider_content_row_2">
                              <div class="slider_txtfield">
                                <input placeholder="Address Line 2" type="text" maxlength = "100" name="Jobaddress2" id="Jobaddress2" class="form-control jobcapperReadOnly">
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-36 top-margin">
                          <div class="col-md-100">
                            <div class="slider_content_row_2">
                              <div class="slider_txtfield">
                                <input placeholder="City" type="text" name="Jobcity" id="Jobcity" maxlength = "100" class="form-control jobcapperReadOnly">
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-36 top-margin col-md-offset-2">
                          <div class="col-md-100">
                            <div class="slider_content_row_2">
                              <div class="slider_txtfield">
                                <select class="form-control jobcapperReadOnly" name="Jobstate" id="Jobstate" data-id="administrative_area_level_1_short">
                                  <?php foreach($States as $state) { ?>
                                  <option value="<?php echo $state['state_code'];?>"><?php echo $state['state_name'];?></option>
                                  <?php } ?>
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-24 col-md-offset-2 top-margin">
                          <div class="col-md-100">
                            <div class="slider_content_row_2">
                              <div class="slider_txtfield">
                                <input placeholder="Zip" type="text" class="form-control jobcapperReadOnly" name="Jobzip" id="Jobzip" maxlength = "5" data-id="postal_code">
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-32 col-md-offset-2 top-margin">
                            <label class="col-md-100">&nbsp;</label>
                            <div class="col-md-100">
                              <div class="slider_txtfield">
                                <input type="hidden" name="use_client_address" id="use_client_address" value="no">
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-100">
                    <h3 class="subtitle">Notes</h3>
                    <div id="msgNote"></div>
                    <div class="clear"></div>
                    <a id="NotesModel" href="javascript:void(0)" class="jobs_add_btn text-center top-margin"  data-id="NotesModel" data-toggle="modal" data-target="#myModal_Notes">Add Notes</a> 
                    <!--<textarea class="form-control min-high" name="note" id="note"></textarea>
                  <div class=" col-md-100 top-margin clearfix text-right">
                    <input type="hidden" name="noteID" id="noteID">
                    <input type="hidden" name="countnum" id="countnum" value="1">
                    <input type="button" id="submit_note" class="btn btn-action custom_btn" value="Save Note" onclick="temp_save()" >
                    <input type="button" id="cancel_note" class="btn btn-action custom_btn blackbtn" value="Clear" >
                  </div>--> 
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-49 col-md-offset-2 small_row_release top-margin">
              <div class="row">
                <div class="min-Height-Insurance">
                  <div class="col-md-100">
                    <h3 class="subtitle">Insurance Company</h3>
                  </div>
                  <div class="col-md-49 top-margin">
                    <div class="slider_content_row_2">
                      <label class="col-md-100">Insurance Adjustor:</label>
                      <div class=" col-md-80">
                        <div class="slider_txtfield">
                          <select class="form-control" name="insurance[]" id="insurance" onchange="getInsuranceCompany(this.value)" >
                            <option value=""></option>
                            <?php foreach($InsuranceAdjustor as $record) { $selectedAdjustor='' ; 
													$ClassAdjustor='';
													foreach($getAssignedPerson as $assign) {
														if($assign['PersonID'] == $record['PersonID'] && $assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER ) {
																$selectedAdjustor='selected="selected"';
																$ClassAdjustor='selected';															
														}														
														}
												?>
                            <option value="<?php echo $record['PersonID'];?>" <?php echo $selectedAdjustor;?> class="<?php echo $ClassAdjustor;?>"><?php echo $record[ 'Name'];?></option>
                            <?php } ?>
                          </select>
                        </div>
                        <?php echo form_error( 'manager', '<p class="error">', '</p>');?></div>
                      <div class="col-md-20">
                        <?php if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
                        <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Insurance')" class="jobs_add_btn open-AddDialog" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add </a>
                        <?php }else{ ?>
                        <a id="row_modal_1" href="#" class="jobs_add_btn open-AddDialog" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Add </a>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-49 top-margin col-md-offset-2">
                    <div class="slider_content_row_2">
                      <label class="col-md-100">Insurance Company:</label>
                      <div class=" col-md-80" >
                        <div class="slider_txtfield">
                          <input type="text" class="form-control" name="insurance_company"  value="Insurance Company" readonly >
                        </div>
                        <?php /*?><span id="insurance_company"></span> <?php */?>
                      </div>
                    </div>
                    <?php /*?> <div class="col-md-20"> <a id="row_modal_1" href="#" class="jobs_add_btn" data-id="InsuranceCompanyModel" data-toggle="modal" data-target="#myModal_ins_company">Add </a></div> <?php */?>
                  </div>
                </div>
              </div>
              <div class="top-margin"></div>
              <div class="row">
                <div class="col-md-100">
                  <h3 class="subtitle">Commission Options - Default Company Commissions in Parenthesis</h3>
                </div>
                <div class="col-md-100">
                  <p class="top-margin text-left">Change Commissions to override sales commissions for this job only</p>
                </div>
              </div>
              <div class="row">
                <div class="col-md-49 top-margin">
                  <div class="slider_content_row_2">
                    <label class="col-md-100">Sales Rep:</label>
                    <div class=" col-md-80" >
                      <div class="slider_txtfield">
                        <select class="form-control" name="sales_person[]" id="sales_person" onchange="changeOverRideSettings(this.value)" >
                          <option value=""></option>
                          <?php									
foreach($Salesperson as $record) { 
   $selectedperson = '';
   $selectedpersonClass = '';
	if($this->session->userdata('PersonID')==$record['PersonID'] ) 
   {
	$selectedperson = 'selected="selected"';    
	 $selectedpersonClass = 'selected';
   }   
  
   if($this->input->post('sales_person') && $this->input->post('sales_person')==$record['PersonID'] ) 
   {
	$selectedperson = 'selected="selected"';    
	$selectedpersonClass = 'selected';
   }   ?>
                          <option value="<?php echo $record['PersonID'];?>" <?php echo $selectedperson;?> class="<?php echo $selectedpersonClass;?>"><?php echo $record['SalePersonName'];?> </option>
                          <?php } ?>
                        </select>
                      </div>
                      <?php echo form_error('sales_person','<p class="error">','</p>');?></div>
                    <div class="col-md-20" style="display:none;" id="displaySaleRepBrowse"> <a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="browse_Salesperson" data-toggle="modal" data-target="#myModal_browse_salesman"> Browse </a> </div>
                    <div class="col-md-20">
                      <?php if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>
                      <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Salesperson')" class="jobs_add_btn open-AddDialog" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add </a>
                      <?php }else{ ?>
                      <a id="row_modal_1" href="#" class="jobs_add_btn open-AddDialog" data-id="Salesperson" data-toggle="modal" data-target="#myModal_1">Add</a>
                      <?php } ?>
                    </div>
                  </div>
                </div>
                <div class="col-md-49 top-margin col-md-offset-2">
                  <div class="slider_content_row_2">
                    <label class="col-md-100">Sales Manager:</label>
                    <div class=" col-md-80" >
                      <div class="slider_txtfield">
                        <input type="text" name="display_sales_manager" id="display_sales_manager" class="form-control" readonly>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="clearfix"></div>
                <div class="flate_sep"></div>
              </div>
              <div class="row">
                <div class="col-md-47 top-margin">
                  <label class="fleft col-md-100 small_label full_label">Commission on Profit: </label>
                  <div class="col-md-100 small_row_release plus_sign">
                    <div class="row">
                      <div class="col-md-100 col-sm-100 col-xs-50">
                        <div class="slider_content_row_2">
                          <label class="fleft small_label"><strong>Percentage: </strong></label>
                          <div class="slider_txtfield mainCommRow">
                            <span class="comminputAddjob">
                            <input type="text" class="form-control perMask" name="CommissionOnProfit" value="0.00 %" id="CommissionOnProfit"></span> <span class="Addvals"> (<?php echo $companyPaymentSettings["CommissionOnProfit"];?>%)</span>
                          </div> 
                        </div>
                      </div>
                      <div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0" style="display:none">
                        <div class="slider_content_row_2">
                          <label class="fleft small_label">Flat: </label>
                          <div class="slider_txtfield mainCommRow">
                            <span class="comminputAddjob_flat">
                            <input type="text" class="form-control curMask" name="FlatCommOnProfit" value="$0.00" id="FlatCommOnProfit"></span> <span class="Addvals"> (<?php echo $companyPaymentSettings["FlatCommOnProfit"];?>%)</span>
                          </div>
                        </div>
                      </div>
                      <input type="hidden" class="form-control perMask" name="ManagementFee" value="0.00 %" id="ManagementFee">
                    </div>
                  </div>
                  <?php echo form_error( 'CommissionOnProfit', '<p class="error">', '</p>');?> </div>
                  <div class="col-md-6"></div>
                <div class="col-md-47 top-margin">
                  <label class="fleft col-md-100 small_label full_label">Commission on Gross:</label>
                  <div class="col-md-100 small_row_release">
                    <div class="row">
                      <div class="col-md-100 col-sm-100 col-xs-50">
                        <div class="slider_content_row_2">
                          <label class="fleft small_label"><strong>Percentage: </strong></label>
                          <div class="slider_txtfield mainCommRow">
                            <span class="comminputAddjob">
                            <input type="text" class="form-control perMask" name="CommissionOnGross" value="$0.00" id="CommissionOnGross"></span> <span class="Addvals"> (<?php echo $companyPaymentSettings["CommissionOnGross"];?>%)</span>
                          </div>
                        </div>
                      </div>
                     
                    </div>
                  </div>
                  <?php echo form_error('CommissionOnGross','<p class="error">','</p>');?> </div>
				  
				  </div>
				   <div class="row">
				  
				   <div class="col-md-100 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0 cstm_offset1">
                        <div class="slider_content_row_2 flate_sep">
                          <label class="fleft small_label">Flat: </label>
                          <div class="slider_txtfield mainCommRow">
                            <span class="comminputAddjob_flat">
                            <input type="text" class="form-control curMask" name="FlatCommOnGross" value="$0.00" id="FlatCommOnGross"></span> <span class="Addvals"> (<?php echo $companyPaymentSettings["FlatCommOnGross"];?>%)</span>
                          </div>
                          <p class="flate_txt">Flat amount added to base Comm.</p>
                        </div>
                      </div>
				  </div>
				 
				<div class="row">
                <div class="col-md-47 top-margin">
                  <label class="fleft col-md-100 small_label full_label">Draw on Client Payments:</label>
                  <div class="col-md-100 small_row_release plus_sign">
                    <div class="row">
                      <div class="col-md-100 col-sm-100 col-xs-49">
                        <div class="slider_content_row_2">
                          <label class="fleft small_label"><strong>Percentage: </strong></label>
                          <div class="slider_txtfield mainCommRow">
                            <span class="comminputAddjob">
                            <input type="text" class="form-control perMask" name="DrawOnClientPayments"  value="0.00 %" id="DrawOnClientPayments"></span> <span class="Addvals"> (<?php echo $companyPaymentSettings["DrawOnClientPayments"];?>%)</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0"  style="display:none">
                        <div class="slider_content_row_2">
                          <label class="fleft small_label">Flat: </label>
                          <div class="slider_txtfield mainCommRow">
                            <span class="comminputAddjob">
                            <input type="text" class="form-control curMask" name="FlatDrawOnClientPayments" value="$0.00" id="FlatDrawOnClientPayments"></span> <span class="Addvals"> (<?php echo $companyPaymentSettings["FlatDrawOnClientPayments"];?>%)</span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <?php echo form_error('DrawOnClientPayments','<p class="error">','</p>');?> </div>
                  <?php echo form_error('CommissionOnProfit','<p class="error">','</p>');?> </div>
                  <div class="col-md-6"></div>
                <div class="col-md-47 top-margin">
                  <input type="hidden" class="form-control perMask" name="ManagementFee" id="ManagementFee"  value="<?php echo $jobDetails[0]['ManagementFee'];?>">
                  <label class="fleft col-md-100 small_label full_label">Draw on Contract Amount :</label>
                  <div class="col-md-100 small_row_release">
                    <div class="row">
                      <div class="col-md-100 col-sm-100 col-xs-100">
                        <div class="slider_content_row_2">
                            
                          <label class="fleft small_label"><strong>Percentage: </strong></label>
                          <div class="slider_txtfield mainCommRow">
                            <span class="comminputAddjob">
                            <input type="text" class="form-control perMask" name="DrawOnContractAmount" value="0.00 %" id="DrawOnContractAmount"></span> <span class="Addvals"> (<?php echo $companyPaymentSettings["DrawOnContractAmount"];?>%)</span>
                          </div>
                        </div>
                      </div>
                     
                    </div>
                  </div>
                  <?php echo form_error('DrawOnContractAmount','<p class="error">','</p>');?> </div>
              </div>
			  
			  <div class="row">
			   <div class="col-md-100 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0 cstm_offset1">
                        <div class="slider_content_row_2 flate_sep">
                          <label class="fleft small_label">Flat: </label>
                          <div class="slider_txtfield mainCommRow">
                            <span class="comminputAddjob_flat">
                            <input type="text" class="form-control curMask" name="FlatDrawOnContractAmount" value="$0.00" id="FlatDrawOnContractAmount"></span> <span class="Addvals"> (<?php echo $companyPaymentSettings["FlatDrawOnContractAmount"];?>%)</span>
                          </div>
                          <p class="flate_txt">Flat amount added to base Draw.</p>
                        </div>
                      </div>
			    </div>
				
			   <div class="row">
				  
				  
                <div class="col-md-100 top-margin">
                  <label class="fleft col-md-100 small_label full_label">Company Overhead:</label>
                  <div class="col-md-100 small_row_release">
                    <div class="row">
                      <div class="col-md-100 col-sm-100 col-xs-100">
                        <div class="slider_content_row_2">
                          <label class="fleft small_label"><strong>Percentage: </strong></label>
                          <div class="slider_txtfield mainCommRow">
                            <span class="comminputAddjob_flat">
                            <input type="text" class="form-control perMask" name="OverheadCosts" value="0.00 %"  id="OverheadCosts"></span> <span class="Addvals"> (<?php echo $companyPaymentSettings["OverheadCosts"];?>%)</span>
                          </div>
                        </div>
                      </div>
					  </div>
					  <div class="row">
                      <div class="col-md-100 col-sm-100 col-xs-100 col-xs-offset-2 col-sm-offset-0">
                        <div class="slider_content_row_2 flate_sep">
                          <label class="fleft small_label">Flat: </label>
                          <div class="slider_txtfield mainCommRow">
                            <span class="comminputAddjob_flat">
                            <input type="text" class="form-control curMask" name="FlatOverheadCosts" value="$0.00" id="FlatOverheadCosts"></span> <span class="Addvals"> (<?php echo $companyPaymentSettings["FlatOverheadCosts"];?>%)</span>
                          </div>
                          <p class="flate_txt">Flat amount added to base Overhead.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php echo form_error('OverheadCosts','<p class="error">','</p>');?> </div>
                  
				</div>
				
			  
			  
			  <!--Comment out add File
              <div class="row top-margin">
                <div class="col-md-100 top-margin">
                  <h3 class="subtitle">File Attachments</h3>
                </div>
                <div class=" col-md-100 top-margin">
                  <div id="mulitplefileuploader">Upload</div>
                  <div id="status"></div>
                  <div id="statusHidden"></div>
                </div>
              </div>
              End File Attachment Comment Out-->
            </div>
            <!--end first section-->
            
            <div class="bottom_btn col-md-100">
              <button class="btn smallbtn greenbtn btn-action" type="submit" >Save</button>
              <button class="btn smallbtn redbtn btn-action backScreen" type="button" onclick="window.location.href='<?php echo base_url();?>client-management'">Cancel </button>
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
            <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
            <h4 id="myModalLabel" class="modal-title">Add - Person</h4>
          </div>
          <?php 
		
		  include(SITE_DOCUMENT_THEME_PATH.'/jobs/quick_add_person.php');
		  ?>
          <div class="modal-footer">
            <div class="slider_content_row_2">
              <input class="double_btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
              <input class="double_btn greenbtn QuickAddSaveClientAddress QuickPeopleAddSave" type="button" value="Save">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<?php include(SITE_DOCUMENT_THEME_PATH.'/jobs/quickadd.php');

include 'quickadd.php' ?>
<script>
   function getInsuranceCompany(AdjustorID){
    $.ajax({
    type: "POST",
    url:  "<?php echo site_url('jobs/getAjaxInsuranceCompany/');?>/"+AdjustorID,
    data: {AdjustorID : AdjustorID},
		success: function(resp){
			   $('#ins_com').show();
			   $('#insurance_company').html(resp);
		}
     });
    }
</script>
<?php /* Script for Multiple Select */ ?>
<script type="text/javascript">
            $(document).ready(function(){  
				$('#salePersonCheckBox').click(function () {
					if($('#salePersonCheckBox').prop('checked') == true) {
							$("#sales_person").fcbkcomplete({
							json_url: "<?php echo site_url('ajaxdata/getSaleperson');?>",
							addontab: true,                   
							maxitems: 10,
							input_min_size: 0,
							height: 10,
							 width: 320,
							cache: true,
							newel: false
						});						
						$('#displaySaleRepBrowse').css('display','block');
						///$("#sales_person").trigger("destroy");
					}else {
				
					var selectedSalePerson =  $( "#sales_person option:selected").val();
						$('#sales_person option[value!="0"]').remove();
						$.ajax({
							url:'<?php echo site_url('ajaxdata/getSaleperson');?>',
							type:'POST',
							data: 'q',
							dataType: 'json',
							success: function( json ) {
								$.each(json, function(i,value) {
									var selected = '';
									if(value.key == selectedSalePerson){
										selected = 'selected="selected"';
									}
									
								
									$('#sales_person').append($('<option ' +selected+'>').text(value.value).attr('value', value.key));
								});
							}
						});
						
						$("#sales_person").trigger("destroy");
						$("#sales_person").removeClass("hidden");
						$("#sales_person").prop("multiple", '');
						$('#displaySaleRepBrowse').css('display','none');
						//$('#sales_person_dropdown').attr('id','sales_person');
						
					}
				});
				
				$('#ManagerCheckBox').click(function () {
					if($('#ManagerCheckBox').prop('checked') == true) {
							$("#manager").fcbkcomplete({
								json_url: "<?php echo site_url('ajaxdata/getManager');?>",
								addontab: true,                   
								maxitems: 10,
								input_min_size: 0,
								height: 10,
								width: 320,
								cache: true,
								newel: false
							});				
						
						///$("#sales_person").trigger("destroy");
					}else {
						$.ajax({
							url:'<?php echo site_url('ajaxdata/getManager');?>',
							type:'POST',
							data: 'q',
							dataType: 'json',
							success: function( json ) {
								$.each(json, function(i,value) {
									$('#manager').append($('<option>').text(value.value).attr('value', value.key));
								});
							}
						});
						
						$("#manager").trigger("destroy");
						$("#manager").removeClass("hidden");
						$("#manager").prop("multiple", '');
						
						//$('#sales_person_dropdown').attr('id','sales_person');
						
					}
				});
				
				
				$('#InsuranceCheckBox').click(function () {
					if($('#InsuranceCheckBox').prop('checked') == true) {
						$("#insurance").fcbkcomplete({
							json_url: "<?php echo site_url('ajaxdata/getInsuranceAdjustor');?>",
							addontab: true,                   
							maxitems: 10,
							input_min_size: 0,
							height: 10,
							width: 320,
							cache: true,
							newel: false
						});		
						
						///$("#sales_person").trigger("destroy");
					}else {
						$.ajax({
							url:'<?php echo site_url('ajaxdata/getInsuranceAdjustor');?>',
							type:'POST',
							data: 'q',
							dataType: 'json',
							success: function( json ) {
								$.each(json, function(i,value) {
									$('#insurance').append($('<option>').text(value.value).attr('value', value.key));
								});
							}
						});
						
						$("#insurance").trigger("destroy");
						$("#insurance").removeClass("hidden");
						$("#insurance").prop("multiple", '');
						
						//$('#sales_person_dropdown').attr('id','sales_person');
						
					}
				});
				
				//edit client address section modal
	$('#QuickAddSaveClientAddress').click( function() {
		var AddressID = $("#AddressID").val();
		var AddressLine1 = $("#edit_address1").val();
		var AddressLine2 = $("#edit_address2").val();
		var City = $("#edit_city").val();
		var State = $("#edit_state").val();
		var Zip = $("#edit_zip").val();
		$('#edit_address1').css('border-color','');
		$('#edit_city').css('border-color','');
		$('#edit_state').css('border-color','');
		$('#edit_zip').css('border-color','');
		var errorcounter = 0;
		if(AddressLine1 == ''){
			$('#edit_address1').css('border-color','red');
			errorcounter++;
		}
		if(City == ''){
			$('#edit_city').css('border-color','red');
			errorcounter++;
		}
		if(State == ''){
			$('#edit_state').css('border-color','red');
			errorcounter++;
		}
		if(Zip == ''){
			$('#edit_zip').css('border-color','red');
			errorcounter++;
		}
		if(errorcounter > 0){
			return false;
		}
			$.ajax({    type: "POST",
				url:  jobCapperBaseUrl+"ajaxdata/save_client_address",
				data: {AddressID:AddressID,AddressLine1:AddressLine1,AddressLine2:AddressLine2,City:City,State:State,Zip:Zip},
				success: function(resp){
					$("#client_address_display").html(resp);
				}
			});			  
			$('#myModal_edit_client_address').modal('hide');			
	});
            });
        </script>
<?php include 'browse_salesman.php';?>
<?php /*<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
$(document).ready(function() {
$('#sales_person').multiselect({
							nonSelectedText: 'Un-Assigned'
						});
$('#manager').multiselect({
							nonSelectedText: 'Un-Assigned'
						});
$('#insurance').multiselect({
							nonSelectedText: 'Un-Assigned'
						});
});
</script> <?php */ ?>
<script src="//maps.googleapis.com/maps/api/js?sensor=false&amp;libraries=places"></script> 
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.geocomplete.js"></script> 
<script type="text/javascript">
	var KEYPRESSVALADD='';
	$(function(){	
	$('#Jobaddress1').keypress(function(){
		KEYPRESSVALADD=$(this).val();
		if(!$(this).attr('readonly')){
			$('#copy_address').attr('checked', false);
		}
		$("#use_client_address").val('no');
	});
	$("#Jobaddress1").geocomplete({ 
		details: "form",
        types: ["geocode", "establishment"]
	}).bind("geocode:result", function(event, result){	
		$('#Jobaddress1').val(result.name);
		$('#copy_address').attr('checked', false);
		
	});
	
	});
	</script>
<div class="modal fade" id="myModal_edit_client_address" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade" id="myModal_ins_company" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Insurance Company</h4>
      </div>
      <div class="modal-body">
        <form role="form" data-toggle="validator">
          <div class="row">
            <div class="form-group">
              <label>Functionality Coming Soon. </label>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="myModal_JobPreset" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Change JobPreset</h4>
      </div>
      <div class="modal-body">
        <form role="form" data-toggle="validator">
          <div class="row">
            <input type='hidden' name='JobNumber' id='JobNumber' value='<?php echo $autoJobNumber;?>'/>
            <div class="form-group" >
              <label>JobPreset:</label>
              <select class="form-control" name="JobPresetPop" id="JobPresetPop" >
                <?php      
				foreach($JobPreset as $preset) {    $selectedpreset = '';
					 if($jobDetails[0]['JobPreset']==$preset['Preset']) {
						 $selectedpreset = 'selected="selected"';  
						 } 
					 if($this->input->post('JobPreset') && $this->input->post('JobPreset')==$preset['Preset']) {
						 $selectedpreset = 'selected="selected"';  
						 }   
				 ?>
                <option value="<?php echo $preset['Preset'];?>" <?php echo $selectedpreset;?>><?php echo $preset['Preset'];?> </option>
                <?php } ?>
              </select>
              <div class="help-block with-errors"></div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickJobPresetSave">
      </div>
    </div>
  </div>
</div>
<!--Client Modal-->

<div class="modal fade" id="myModal_Client" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Client Information</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="top-margin clearfix">
            <label class="col-md-23">First Name:</label>
            <div class="col-md-40">
              <?php 
								if($ClientInfo[0]['FirstName']!=''){
									echo $ClientInfo[0]['FirstName'];
								}else{
									echo 'NA';
								}
							?>
            </div>
          </div>
          <div class="top-margin clearfix">
            <label class="col-md-23">Last Name:</label>
            <div class="col-md-40">
              <?php
								if($ClientInfo[0]['LastName']!=''){
									echo $ClientInfo[0]['LastName'];
								}else{
									echo 'NA';
								}
							?>
            </div>
          </div>
          <div class="top-margin clearfix">
            <label class="col-md-23">Email :</label>
            <div class="col-md-40">
              <?php 
							if($ClientInfo[0]['Email']!=''){
									echo $ClientInfo[0]['Email'];
								}else{
									echo 'NA';
								}
							?>
            </div>
          </div>
          <div class="top-margin clearfix">
            <label class="col-md-23">Phone Number:</label>
            <div class="col-md-40">
              <?php if($ClientInfo[0]['Number']!=''){
									echo $ClientInfo[0]['AreaCode'].'-'.$ClientInfo[0]['Number'];
								}else{
									echo 'NA';
								}
								?>
            </div>
          </div>
          <div class="top-margin clearfix">
            <label class="col-md-23">Address Line 1:</label>
            <div class="col-md-40">
              <?php if($ClientInfo[0]['AddressLine1']!=''){
									echo $ClientInfo[0]['AddressLine1'];
								}else{
									echo 'NA';
								}?>
            </div>
          </div>
          <div class="top-margin clearfix">
            <label class="col-md-23">Address Line 2:</label>
            <div class="col-md-40">
              <?php  if($ClientInfo[0]['AddressLine2']!=''){
									echo $ClientInfo[0]['AddressLine2'];
								}else{
									echo 'NA';
								}?>
            </div>
          </div>
          <div class="top-margin clearfix">
            <label class="col-md-23">City:</label>
            <div class="col-md-40">
              <?php  if($ClientInfo[0]['City']!=''){
									echo $ClientInfo[0]['City'];
								}else{
									echo 'NA';
								}
								?>
            </div>
          </div>
          <div class="top-margin clearfix">
            <label class="col-md-23">State:</label>
            <div class="col-md-40">
              <?php
						 if($ClientInfo[0]['State']!=''){
									echo $ClientInfo[0]['State'];
								}else{
									echo 'NA';
								}
						?>
            </div>
          </div>
          <div class="top-margin clearfix">
            <label class="col-md-23">Zip:</label>
            <div class="col-md-40">
              <?php 
						if($ClientInfo[0]['Zip']!=''){
									echo $ClientInfo[0]['Zip'];
								}else{
									echo 'NA';
								}
						?>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer"> </div>
    </div>
  </div>
</div>
<!--Notes Modal-->
<div class="modal fade" id="myModal_Notes" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title notes_title">Add Note</h4>
      </div>
      <div class="modal-body">
        <form role="form" data-toggle="validator">
          <div class="row">
            <div class="form-group">
              <div class="slider_content_row_2">
                <div class="slider_txtfield">
                  <textarea class="form-control min-high" name="note" id="note"></textarea>
                </div>
                <div class="help-block with-errors"></div>
              </div>
            </div>
          </div>
          <input type="hidden" name="noteID" id="noteID">
          <input type="hidden" name="countnum" id="countnum" value="1">
        </form>
      </div>
      <div class="modal-footer">
        <div class="slider_content_row_2">
          <input class="double_btn redbtn" type="button" id="cancel_note" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
          <input class="double_btn greenbtn" type="button" value="Save" onclick="temp_save()" id="submit_note">
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Free User Add Limit -->
<div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>