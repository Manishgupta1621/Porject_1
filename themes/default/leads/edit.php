<?php include( 'jobJS.php'); 
$job_address_with_address = 'no';
$styleJobAddress = "display:none";
$styleJobLabel = "";
$UseClientAddress = '';
$JobAddressID = '';
if($jobDetails[0]['JobAddress']!="" && $jobDetails[0]['JobAddress']!="0" && $jobDetails[0]['JobAddress']!=NULL){
	$styleJobAddress = '';
	$job_address_with_address = 'yes';
	$styleJobLabel = "display:none";
	$UseClientAddress = 'checked="checked"';
	$JobAddressID = $jobDetails[0]['JobAddress'];
	
	
}
//pr($jobDetails);die;
?>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/jquery-2.1.3.min.js"></script>
<link href="<?php echo SITE_THEME;?>default/assets/css/uploadfilemulti.css" rel="stylesheet">
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.fileuploadmulti.min.js"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
         $('#copy_address').change(function () {
			if($(this).is(':checked')){	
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
				$("#JobLabel").show();
				$("#use_client_address").val('no');
				$("#job_address_with_address").hide();
				//alert("Not checked");	
				$('#Jobaddress1').val('');
				$('#Jobaddress2').val('');
				$('#Jobcity').val('');
				$('#Jobstate').val('');
				$('#Jobzip').val('');
				$('#JobLabel').val('');

			} 
        });

        var jobAddline = '<?php echo $JobAddressData['AddressLine1 '];?>';
        if (jobAddline == '') {
            getClientInfo( <?php echo $jobDetails[0]['ClientID']; ?> );
        }
        $(".perMask").maskMoney({
            thousands: '',
            decimal: '.',
            allowZero: true,
            suffix: ' %'
        });
        $(".curMask").maskMoney({
            thousands: '',
            decimal: '.',
            allowZero: true,
            prefix: ' $'
        });
        $("#statustxt").val('');
    });
</script>
<style type="text/css">
    img {
        border-width: 0
    }
    * {
        font-family: 'Lucida Grande', sans-serif;
    }
</style>
 <?php /* Script for Multiple seclect*/ ?> 
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/js/style.css" type="text/css" media="screen" charset="utf-8" />
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.fcbkcomplete.js" type="text/javascript" charset="utf-8"></script>
<script>
    function changeOverRideSettings(SaleRepId) {
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('jobs/getSalesPayment');?>",
            data: {
                SaleRepId: SaleRepId
            },
            dataType: "json",
            success: function(resp) {
                $.each(resp.SalePerson, function(d, v) {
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

    function getClientInfo(ClientID) {
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('jobs/getClientInfo');?>",
            data: {
                ClientID: ClientID
            },
            dataType: "json",
            success: function(resp) {
                $.each(resp.ClientInfo, function(d, v) {
                    $("#JobAddress").val(v.AddressLine1 + ',' + v.AddressLine2 + ',' + v.City);

                });
            }
        });
    }

    function remove_doc(id) {
        if (confirm("Are you sure you want to delete?")) {
			
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('jobs/remove_temp_document/');?>",
                data: {
                    document_name: $("#move_document" + id).val()
                },
                success: function(resp) {
                    $("#move_document" + id).val('');
                }
            });
        }
        return false;
    }

    function delete_doc(id) {
        if (confirm("Are you sure you want to delete?")) {
            $("#delete_doc_" + id).val(id);
            $("#delete_document_show_" + id).hide();
        }
    }
    $(document).ready(function() {
        var i = 1;
        var timeJob = (new Date().getTime());
        var settings = {
            url: "<?php echo site_url('jobs/document_multiple/');?>" + "/" + timeJob,
            currentTime: timeJob,
            base_url: "<?php echo base_url('assets/jobstemp/');?>",
            method: "POST",
            allowedTypes: "pdf,jpg,bit,doc,docx,csv,xls",

            fileName: "myfile",
            maxFileSize: "15700000",
            maxFileCount: "10",
            multiple: true,
            onSuccess: function(files, data, xhr) {
                var obj = JSON.parse(data);
                var hidden = '<input type="hidden" name="move_document[' + i + ']" id="move_document' + i + '" value="' + obj.file + '">';
                $("#status").html("<font color='green'>Upload is success</font>");
                $("#statusHidden").append(hidden);
                i++;
            },
            afterUploadAll: function() {
                
            },
            deleteCallback: "<?php echo site_url('jobs/document_multiple/');?>",
            onError: function(files, status, errMsg) {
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
            <h2>Job Management - <?php echo $title; ?></h2> 
        </div>
        <div class="clear invis"></div>
    </div>
    <div class="table-responsive">
        <div class="col-md-100 col-md-offset-0 col-sm-offset-2">
            <hr>
            <form name="editjob" id="editjob" method="post" action="<?php echo site_url('edit-job/'.$jobDetails[0]['JobBaseID'].'/'.$pageFrom); ?>" onsubmit="return job_form_submit()">
                <input type="hidden" name="paymentsetting_id" value="<?php echo $jobDetails[0]['PaymentSettingsID']; ?>">
                <input type="hidden" name="jobID" id="jobID" value="<?php echo $jobDetails[0]['JOBID']; ?>">
				<input type="hidden" name="JobAddressID" id="JobAddressID" value="<?php echo $JobAddressID; ?>">
                <div class="row">
                    <div class="col-md-100 zfirstsection">
                        <h3 class="title">Personal Details</h3> 
                        <div class="col-md-50">
                            <div class="top-margin clearfix">
                                <div class="col-md-100">
                                    <label class="col-md-30 col-md-offset-10">Job #: <span class="text-danger">*</span> 
                                    </label>
									
                                    <div class=" col-md-40">
									<div class=" col-md-40">
										<select name="JobPreset" class="form-control " readonly>
								 <?php      foreach($JobPreset as $preset) {    $selectedpreset = '';
								 if($jobDetails[0]['JobPreset']==$preset['Preset']) {
									 $selectedpreset = 'selected="selected"';  
									 } 
								 if($this->input->post('JobPreset') && $this->input->post('JobPreset')==$preset['Preset']) {
									 $selectedpreset = 'selected="selected"';  
									 }   ?>  
                                 <option value="<?php echo $preset['Preset'];?>" <?php echo $selectedpreset;?>><?php echo $preset['Preset'];?>
                                 </option>
                                 <?php } ?>
								</select>
								</div>	
								<div class=" col-md-60">
                                        <input type="text" name="job" id="job" maxlength="10" class="form-control" value="<?php echo $jobDetails[0]['JobNumber'] ?>" readonly>
                                        <?php echo form_error( 'job', '<p class="error">', '</p>');?>
                                        <p id="job_number_error" class="error"></p>
										</div>
                                    </div>
                                </div>
                            </div>
                            <div class="top-margin clearfix">
                                <div class="col-md-100">
                                    <label class="col-md-30 col-md-offset-10">Client:<span class="text-danger">*</span> 
                                    </label>
                                    <div class=" col-md-40">
                                        <select class="form-control" name="client" onchange="getClientInfo(this.value)">
                                            <?php foreach($client as $record) { 
											$selectedclient='' ; 
											if($jobDetails[0][ 'ClientID'] && $jobDetails[0][ 'ClientID']==$record[ 'ClientID']) { $selectedclient='selected="selected"' ; } ?>
                                            <option value="<?php echo $record['ClientID'];?>" <?php echo $selectedclient;?>>
                                                <?php echo $record[ 'ClientName'];?>
                                            </option>
                                            <?php } ?>
                                        </select>
                                        <?php echo form_error( 'client', '<p class="error">', '</p>');?>
                                    </div>
                                </div>
                            </div>
                            <div class="top-margin clearfix">
                                <div class="col-md-100">
                                    <label class="col-md-30 col-md-offset-10">Contract Amount:<span class="text-danger">*</span> 
                                    </label>
                                    <div class=" col-md-40">
                                        <input type="text" name="contract_amt" id="contract_amt" maxlength="100" class="form-control curMask" value="$<?php echo $jobDetails[0]['ContractAmount'] ?>">
                                        <?php echo form_error( 'contract_amt', '<p class="error">', '</p>');?>
                                    </div>
                                </div>
                            </div>
                            <div class="top-margin clearfix" id="ins_com" style="display:none;">
                                    <div class="col-md-100">
                                        <label class="col-md-31 col-md-offset-10">Insurance Company: <span class="text-danger">*</span>
                                        </label>
                                        <div class=" col-md-40">
                                            <input type="text" name="insurance_company" id="insurance_company" maxlength="100" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>
                          
                             <div class="top-margin clearfix col-md-offset-10 col-md-70"  >
						<div class="greybg ">
							<h3 class="title">Client Address</h3>
							<div>
						 <div class="top-margin clearfix">
                        <label class="col-md-23">Address Line 1:</label>
							<div class="col-md-40"><input type="text" maxlength = "100" name="address1" id="address1" class="form-control" value="<?php echo $ClientInfo[0]['AddressLine1'] ?>" readonly></div>

						</div>
					  
						 <div class="top-margin clearfix">
                        <label class="col-md-23">Address Line 2:</label>
							<div class="col-md-40"><input type="text" maxlength = "100" name="address2" id="address2"class="form-control" value="<?php echo $ClientInfo[0]['AddressLine2'] ?>" readonly></div>

						</div>
					  
					   <div class="top-margin clearfix">
                        <label class="col-md-23">City:</label>
                        <div class="col-md-40">
                           <input type="text" name="city" id="city" maxlength = "100" class="form-control" value="<?php echo $ClientInfo[0]['City'] ?>" readonly>    
                        </div>
                     </div>
					<div class="top-margin clearfix">
                        <label class="col-md-23">State:</label>
                        <div class="col-md-40">
							<input type="text" class="form-control" name="state" id="state" value="<?php echo $ClientInfo[0]['State'] ?>"  readonly >

                        </div>
                     </div>
                     <div class="top-margin clearfix">
                        <label class="col-md-23">Zip:</label>
                        <div class="col-md-40"><input type="text" class="form-control" name="zip" id="zip" maxlength = "5" value="<?php echo $ClientInfo[0]['Zip'] ?>"  readonly ></div>
                     </div>
					<textarea style ="display:none" class="form-control " name="ClientAddress" id="ClientAddress"><?php if($this->input->post('ClientAddress')) { echo $this->input->post('ClientAddress');}else { echo $ClientAddress;}  ?></textarea> 
					 </div>
					</div>
					</div>
                           
                            
                        </div>
                        <div class="col-md-50">
                            <div class="col-md-100">
							  <div class="top-margin clearfix">
                                <div class="col-md-100">
                                    <label class="col-md-30 col-md-offset-10">Salesperson:<span class="text-danger">*</span> 
                                    </label>
                                    <div class=" col-md-50">
                                        <select class="form-control" name="sales_person[]" id="sales_person" onchange="changeOverRideSettings(this.value)"  >
                                            <?php foreach($Salesperson as $record) {
												$selectedperson='' ;
												$Classperson = '';
													foreach($getAssignedPerson as $assign) {
														if($assign['PersonID'] == $record['PersonID'] && $assign['RoleID']== COMPANY_ROLE_SALEPERSON ) {
															$selectedperson='selected="selected"';	
															$Classperson='selected';																	
														}														
														}
													 ?><option value="<?php echo $record['PersonID'];?>" <?php echo $selectedperson;?> class="<?php echo $Classperson;?>"><?php echo $record[ 'SalePersonName'];?></option>
                                            <?php } ?>
                                        </select>
                                        <?php echo form_error( 'sales_person', '<p class="error">', '</p>');?>
                                    </div>
                                </div>
                            </div>
                                <div class="top-margin clearfix">
								
                                    <div class="col-md-100">
                                        <label class="col-md-30 col-md-offset-10">Sales Manager:<span class="text-danger">*</span> 
                                        </label>
                                        <div class=" col-md-50">
                                            <select class="form-control" name="manager[]" id="manager" >
                                                <?php foreach($manager as $record) { $selectedmanager='' ;
												$Classmanager = '';
												foreach($getAssignedPerson as $assign) {
														if($assign['PersonID'] == $record['PersonID'] && $assign['RoleID']== COMPANY_ROLE_MANAGER ) {
															$selectedmanager='selected="selected"';	
															$Classmanager='selected';															
														}														
														}?><option value="<?php echo $record['PersonID'];?>" <?php echo $selectedmanager;?> class="<?php echo $Classmanager;?>"><?php echo $record[ 'ManagerName'];?></option>
                                                <?php } ?>
                                            </select>
                                            <?php echo form_error( 'manager', '<p class="error">', '</p>');?>
                                        </div>
                                    </div>
                                </div>
                                <div class="top-margin clearfix">
                                    <div class="col-md-100">
                                        <label class="col-md-30 col-md-offset-10">Insurance Adjustor:<span class="text-danger">*</span> 
                                        </label>
                                        <div class=" col-md-50">
                                            <select class="form-control" name="insurance[]" id="insurance" onchange="getInsuranceCompany(this.value)" >
                                                <?php foreach($InsuranceAdjustor as $record) { $selectedAdjustor='' ; 
													$ClassAdjustor='';
													foreach($getAssignedPerson as $assign) {
														if($assign['PersonID'] == $record['PersonID'] && $assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER ) {
																$selectedAdjustor='selected="selected"';
																$ClassAdjustor='selected';															
														}														
														}
												?><option value="<?php echo $record['PersonID'];?>" <?php echo $selectedAdjustor;?> class="<?php echo $ClassAdjustor;?>"><?php echo $record[ 'Name'];?></option>
                                                <?php } ?>
                                            </select>
                                            <?php echo form_error( 'manager', '<p class="error">', '</p>');?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="top-margin clearfix" id="ins_com">
                                    <label class="col-md-30 col-md-offset-10">Claim Number: <span class="text-danger">*</span>
                                    </label>
                                    <div class=" col-md-40">
                                        <input type="text" name="ClaimNumber" id="ClaimNumber" maxlength="100" class="form-control" value="<?php echo $jobDetails[0]['ClaimNumber'];?>">
                                    </div>
                                </div>
                                <div class="top-margin clearfix" id="ins_com">
                                    <label class="col-md-30 col-md-offset-10">Job Status: <span class="text-danger">*</span>
                                    </label>
                                    <div class=" col-md-40">
                                        <select class="form-control" name="JobStatus_ID" id="JobStatus_ID">
                                            <?php foreach($JobStatus as $status) { $selectedJobStatus='' ; if($this->input->post('JobStatus_ID') && $this->input->post('JobStatus_ID')==$status['JobStatusID']) { $selectedJobStatus = 'selected="selected"'; } if($jobDetails[0]['JobStatus_ID']==$status['JobStatusID']) { $selectedJobStatus
                                            = 'selected="selected"'; } ?>
                                            <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>>
                                                <?php echo $status[ 'JobStatusName'];?>
                                            </option>
                                            <?php } ?>
                                        </select>
                                        <?php echo form_error( 'JobStatus_ID', '<p class="error">', '</p>');?>
                                    </div>
                                </div>
                                <div class="top-margin clearfix col-md-offset-10 col-md-70">
						<div class="greybg">
							<h3 class="title">Job Address</h3>
						<div id="job_address_with_address" style="<?php echo $styleJobAddress;?>" >
					
						 <div class="top-margin clearfix">
							<label class="col-md-23">Address Line 1:</label>
							<div class="col-md-40"><input type="text" maxlength = "100" name="Jobaddress1" id="Jobaddress1" class="form-control" value ="<?php if($this->input->post('Jobaddress1')){ echo $this->input->post('Jobaddress1');} else { echo $jobDetails[0]['AddressLine1'];}?>" ></div>
						</div>
					  
						 <div class="top-margin clearfix">
                        <label class="col-md-23">Address Line 2:</label>
							<div class="col-md-40"><input type="text" maxlength = "100" name="Jobaddress2" id="Jobaddress2" class="form-control" value ="<?php if($this->input->post('Jobaddress2')){ echo $this->input->post('Jobaddress2');} else { echo $jobDetails[0]['AddressLine2'];}?>"></div>

						</div>
					  
					   <div class="top-margin clearfix">
                        <label class="col-md-23">City:</label>
                        <div class="col-md-40">
                           <input type="text" name="Jobcity" id="Jobcity" maxlength = "100" class="form-control" value ="<?php if($this->input->post('Jobcity')){ echo $this->input->post('Jobcity');} else { echo $jobDetails[0]['City'];}?>">    
                        </div>
                     </div>
					<div class="top-margin clearfix">
                        <label class="col-md-23">State:</label>
                        <div class="col-md-40">
						 <select class="form-control" name="Jobstate" id="Jobstate">
                              <?php foreach($States as $state) { 
							  $jobStateSelected  = '';
									if($jobDetails[0]['State']==$state['state_code']){
										$jobStateSelected =  'selected="selected"';
										}
							  ?>
                              <option value="<?php echo $state['state_code'];?>" <?php echo $jobStateSelected;?>><?php echo $state['state_code'];?></option>
                              <?php } ?>
                          </select>
                        </div>
                     </div>
                     <div class="top-margin clearfix">
                        <label class="col-md-23">Zip:</label>
                        <div class="col-md-40"><input type="text" class="form-control" name="Jobzip" id="Jobzip" maxlength = "5"  value ="<?php if($this->input->post('Jobzip')){ echo $this->input->post('Jobzip');} else { echo $jobDetails[0]['Zip'];}?>"></div>
                     </div>
						</div>
							<input type="hidden" name="use_client_address" id="use_client_address" value="<?php echo 
	$job_address_with_address;?>">

						 <textarea class="form-control " name="JobLabel" id="JobLabel" style="<?php echo $styleJobLabel;?>"> <?php echo $jobDetails[0]['JobLabel'];?> </textarea>
						
					 	<p><input type="checkbox" name="copy_address" id="copy_address" <?php echo $UseClientAddress;?>> Use Client Address</p>
			
					 
					</div>	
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
                                    <label class="col-md-offset-5 fleft">Commission on Profit:</label>
                                    <div class="col-md-offset-5 fleft">
                                        <?php echo $DefaultPaymentSettingData->CommissionOnProfit;?>%</div>
                                </div>
                                <div class="col-md-48">
                                    <label class="fleft">Override:<span class="text-danger">*</span> 
                                    </label>
                                    <div class="col-md-offset-5 fleft">
                                        <input type="text" class="form-control perMask" name="CommissionOnProfit" value="<?php echo $jobDetails[0]['CommissionOnProfit'];?>%" id="CommissionOnProfit">
                                    </div>
                                    <?php echo form_error( 'CommissionOnProfit', '<p class="error">', '</p>');?>
                                </div>
                            </div>
                            <div class="top-margin clearfix">
                                <div class="col-md-52">
                                    <label class="col-md-offset-5 fleft">Commission on Gross</label>
                                    <div class="col-md-offset-5 fleft">
                                        <?php echo $DefaultPaymentSettingData->CommissionOnGross;?>%</div>
                                </div>
                                <div class="col-md-48">
                                    <label class="fleft">Override:<span class="text-danger">*</label><div class="col-md-offset-5 fleft">									<input type="text" class="form-control perMask" name="CommissionOnGross"  value="<?php echo $jobDetails[0]['CommissionOnGross'];?> %" id="CommissionOnGross">									<?php echo form_error('CommissionOnGross','<p class="error">','</p>');?></div></div></div>																		<div class="top-margin clearfix">	<div class="col-md-52"><label class="col-md-offset-5 fleft">Management Fee</label><div class="col-md-offset-5 fleft"><?php echo $DefaultPaymentSettingData->ManagementFee;?>%</div></div><div class="col-md-48"><label class="fleft">Override:<span class="text-danger">*</label><div class="col-md-offset-5 fleft">																		<input type="text" class="form-control perMask" name="ManagementFee" id="ManagementFee"  value="<?php echo $jobDetails[0]['ManagementFee'];?> %">																		<?php echo form_error('ManagementFee','<p class="error">','</p>');?></div></div></div>																		<div class="top-margin clearfix"><div class="col-md-52"><label class="col-md-offset-5 fleft">Overhead Cost</label><div class="col-md-offset-5 fleft"><?php echo $DefaultPaymentSettingData->OverheadCosts;?>%</div></div><div class="col-md-40"><label class="fleft">Override:<span class="text-danger">*</label><div class="col-md-offset-5 fleft">																		<input type="text" class="form-control perMask" name="OverheadCosts" id="OverheadCosts"   value="<?php echo $jobDetails[0]['OverheadCosts'];?> %">																		<?php echo form_error('OverheadCosts','<p class="error">','</p>');?></div></div></div>																		<div class="top-margin clearfix"><div class="col-md-52"><label class="col-md-offset-5 fleft">Draw on Client Payments</label><div class="col-md-offset-5 fleft"><?php echo $DefaultPaymentSettingData->DrawOnClientPayments;?>%</div></div><div class="col-md-40"><label class="fleft">Override:<span class="text-danger">*</label><div class="col-md-offset-5 fleft">									<input type="text" class="form-control perMask" name="DrawOnClientPayments" id="DrawOnClientPayments"    value="<?php echo $jobDetails[0]['DrawOnClientPayments'];?> %">																		<?php echo form_error('DrawOnClientPayments','<p class="error">','</p>');?></div></div></div>																		<div class="top-margin clearfix"><div class="col-md-52"><label class="col-md-offset-5 fleft">Draw on Contract Amount</label><div class="col-md-offset-5 fleft"><?php echo $DefaultPaymentSettingData->DrawOnContractAmount;?>%</div></div><div class="col-md-40"><label class="fleft">Override:<span class="text-danger">*</label><div class="col-md-offset-5 fleft"><input type="text" class="form-control perMask" name="DrawOnContractAmount" id="DrawOnContractAmount" value="<?php echo $jobDetails[0]['DrawOnContractAmount'];?> %"><?php echo form_error('DrawOnContractAmount','<p class="error">','</p>');?></div></div>								</div></div>			<div class="col-md-40">			<h3 class="title">Documents & Notes</h3>				<div class="top-margin clearfix ">						<label class="col-md-20">Document:</label>											<div class=" col-md-80">											<div class="row">																						<div class=" col-md-100 clearfix">											<?php											foreach($DocumentDetails as $data){ ?>											<input type="hidden" name="delete_doc[]" id="delete_doc_<?php echo $data['DocumentID'];?>" value="">											<div id="upload">											<div class="upload-statusbar clas_colrmd" id="delete_document_show_<?php echo $data['DocumentID'];?>" style="width: 90%;">															<div class="" style="float:left;width:80%">											<a href="<?php echo base_url();?>assets/Jobs/<?php echo $jobDetails[0]['JOBID'];?>/<?php echo $data['DocumentName'];?>" target="blank"> <?php echo $data['DocumentName'];?></a>											</div>											<a class="upload-red" onclick="delete_doc(<?php echo $data['DocumentID'];?>)" href="javascript:void(0)">Delete</a>											</div>											</div>											<?php }	?>											<div class="clearfix">&nbsp;</div>																						<div class=" col-md-90"> 												<div id="mulitplefileuploader">Upload</div>													<div id="status"></div>													<div id="statusHidden"></div>												</div>											</div>											</div>											</div>									</div>																											<div class="top-margin clearfix">		<label class="col-md-20">Notes:<span class="text-danger">*</span>
                                    </label>
                                    <div class=" col-md-80">
                                        <div id="msgNote">
                                            <?php if(!empty($notesDetails[0][ 'noteID'])){ $i=1; $countnum='' ; foreach($notesDetails as $jobnote){?>
                                            <input type="hidden" name="delete_notes[]" id="delete_notes<?php echo $jobnote['noteID'];?>" value="">
                                            <div id="note_<?php echo $i ?>" class="clas_colrmd col-md-100">
                                                <input type="hidden" id="jobnoteid<?php echo $i ?>" name="jobnoteid[<?php echo $i ?>]" value="<?php echo $jobnote['noteID'] ?>">
                                                <div class=" col-md-50 ">
                                                    <input type="hidden" id="notes<?php echo $i ?>" name="notes[<?php echo $i ?>]" value="<?php echo $jobnote['Note'] ?>">
                                                    <?php echo $jobnote[ 'Note'] ?>
                                                </div>
                                                <div class=" col-md-30 ">
                                                    <input type="hidden" id="jobnote<?php echo $i ?>" name="jobnote[<?php echo $i ?>]" value="<?php echo $jobnote['Note'] ?>">
                                                    <?php echo mdate($this->config->item('dateFormatString'),strtotime($jobnote['CreatedAt']));?></div>
                                                <div class=" col-md-20"><a href="javascript:void(0)" onclick="update_edit_note(<?php echo $i ?>)" class="btn btn-info btn-xs">Edit</a>  <a id="delnote_<?php echo $i ?>" class="btn btn-danger btn-xs" href="javascript:void(0)" onclick="remove_rec_update(<?php echo $i ?>,<?php echo $jobnote['noteID'] ?>)">Delete</a>
                                                </div>
                                            </div>
                                            <?php $countnum=$i; $i++; } $countnum=$countnum+1; } ?>
                                        </div>
                                        <div class="row">
                                            <div class=" col-md-100 top-margin clearfix">
                                                <div class=" col-md-20"></div>
                                            </div>
                                            <div class=" col-md-100 clearfix">
                                                <div class=" col-md-80">
                                                    <textarea class="form-control" name="note" id="note"><?php //echo @$_POST[ 'note'] ?></textarea>
                                                </div>
                                            </div>
                                            <div class=" col-md-100 top-margin clearfix">
                                                <div class=" col-md-20">
                                                    <label class="col-md-20">&nbsp;</label>
                                                </div>
                                                <div class=" col-md-60">
                                                    <input type="hidden" name="noteID" id="noteID">
                                                    <input type="hidden" id="countnum" name="countnum" value="<?php echo isset($countnum)?$countnum:1; ?>">
                                                    <input type="button" id="submit_note" class="btn btn-action" value="Save" onclick="temp_save()">
                                                    <input type="button" id="cancel_note" class="btn btn-action" value="Cancel">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end second section-->
                    </div>
                    <hr>
                    <div class="col-md-100">
                        <p class="succeess" id="capjob_div" style="display:none;">Cap job updated successfully</div>
                    <div class="clearfix">
                        <label class="col-md-30 col-md-offset-10"></label>
                        <div class=" col-md-50">
                            <button class="btn blackbtn redbtn btn-action" type="button" onclick="updateCapjob(<?php echo $jobDetails[0]['JobBaseID'] ?>);">Cap Job</button>
                            <button class="btn smallbtn redbtn btn-action" type="submit">Save</button>
                            <button class="btn smallbtn blackbtn btn-action backScreen" type="button">Cancel</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!--Add JOb END/-->
</div>
<div class="container text-center"></div>
</div>
<script type="text/javascript">
    getInsuranceCompany('<?php echo $jobDetails[0]['InsuranceAdjusterID '];?>')
</script>
<script>
    getInsuranceCompany('<?php echo $jobDetails[0]['InsuranceAdjusterID '];?>');

    function getInsuranceCompany(AdjustorID) {
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('jobs/getAjaxInsuranceCompany/');?>/" + AdjustorID,
            data: {
                AdjustorID: AdjustorID
            },
            success: function(resp) {
                $('#ins_com').show();
                $('#insurance_company').val(resp);
            }
        });
    }
</script>
  <script type="text/javascript">
            $(document).ready(function(){                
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
            });
        </script>
<?php /*<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script>
<script type="text/javascript">
$(document).ready(function() {
$('#sales_person').multiselect({ nonSelectedText: 'Un-Assigned' });
$('#manager').multiselect({ nonSelectedText: 'Un-Assigned'});
$('#insurance').multiselect({ nonSelectedText: 'Un-Assigned' });
});
</script><?php */ ?>