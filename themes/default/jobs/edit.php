<?php include( 'jobJS.php');



$job_address_with_address = 'no';



$styleJobAddress = "";



$styleJobLabel = "";



$UseClientAddress = '';



$JobAddressID = '';







if($jobDetails[0]['JobAddress']!="" && $jobDetails[0]['JobAddress']!="0" && $jobDetails[0]['JobAddress']!=NULL && $jobDetails[0]['ClientAddress']==0){



	$styleJobAddress = '';



	$styleJobLabel = "display:none";



	$JobAddressID = $jobDetails[0]['JobAddress'];



	



}



if($jobDetails[0]['ClientAddress']!="" && $jobDetails[0]['ClientAddress']!=0 && $jobDetails[0]['ClientAddress']!=NULL){



	$styleJobAddress = '';



	$job_address_with_address = 'yes';



	$styleJobLabel = "display:none";



	$UseClientAddress = 'checked="checked"';



	



}



//pr($jobDetails);die;


?>



<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-1.10.2.js"></script>


<link href="<?php echo SITE_THEME;?>default/assets/css/uploadfilemulti.css" rel="stylesheet">



<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.fileuploadmulti.min.js"></script>



<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>


<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.js"></script>



<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css"/>



<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css"/>



<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>



<script type="text/javascript">



var READYJOBADDRESS=1;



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



function getassignManager(SaleRepId){

   

		$.ajax({



			type: "POST",



		    url:  "<?php echo site_url('jobs/getassignManager');?>",



			data: {SaleRepId : SaleRepId},



			dataType: "json",



			success: function(resp){



			$("#display_sales_manager").html("Unassinged")



			$("#display_sales_manager").val("Unassinged");



			$.each(resp.SalePerson, function(d, v){



				if(resp.SalePerson.PersonName !="") {



					$("#display_sales_manager").html(resp.SalePerson.PersonName);



						$("#display_sales_manager").val(resp.SalePerson.PersonName);



				}



		   });



		}



		});



   }



 $(function() {



		$('#jobCapperJobPhone').mask("(999)-999-9999");



		$('#JobPresetPop').change( function() {



			//alert($(this).val());



			var job_preset_value = $("#JobPresetPop").val();

			var job_preset_jobnumber = $("#JobNumber").val();

			//$("#JobPresetModel").html(job_preset_value+'-'+job_preset_jobnumber);

			$("#JobPreset").val(job_preset_value);

			$('#myModal_JobPreset').modal('hide');



      		//e.preventDefault();



		});

		$('#QuickJobPresetSave').click( function() {



			//alert("dd");



			var job_preset_value = $("#JobPresetPop").val();



			var job_preset_jobnumber = $("#JobNumber").val();



			$("#JobPresetModel").html(job_preset_value+'-'+job_preset_jobnumber);



			$("#JobPreset").val(job_preset_value);



			$('#myModal_JobPreset').modal('hide');



      		//e.preventDefault();



		});



		useAddressCheck('#copy_address');//common method



         $('#copy_address').change(function () {



			 READYJOBADDRESS=0;



			 useAddressCheck(this);//common method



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



		var hiddenCappedDate=$("#hiddenCappedDate").val();



        $("#statustxt").val('');



		$( "#start_date" ).datepicker({changeYear: true});



		$( "#start_date" ).datepicker( "option", "dateFormat", "m/d/y" );



		$( "#capped_date" ).datepicker({changeYear: true});



		$( "#capped_date" ).datepicker( "option", "dateFormat", "m/d/y" );



		



		if(!hiddenCappedDate){ 

			//$( "#capped_date" ).datepicker('setDate', new Date());

		}



		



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



				if(READYJOBADDRESS==0){



					$('.jobcapperReadOnly').attr('disabled',false);



					$('#Jobstate').attr("disabled", false);



					$("#JobLabel").show();



					$("#use_client_address").val('no');



					$("#job_address_with_address").show();



					$('#Jobaddress1').val('');



					$('#Jobaddress2').val('');



					$('#Jobcity').val('');



					//$('#Jobstate').val('');



					$('#Jobzip').val('');



					$('#JobLabel').val('');



				}







			}



	}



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



	getassignManager(SaleRepId)



        $.ajax({



            type: "POST",



            url: "<?php echo site_url('jobs/getSalesPayment');?>",



            data: {



                SaleRepId: SaleRepId



            },



            dataType: "json",



            success: function(resp) {



                $.each(resp.SalePerson, function(d, v) {



				



				if(v.CommissionOnProfit != null){	



				$("#CommissionOnProfit").val(v.CommissionOnProfit+' %');



				}else{



				$("#CommissionOnProfit").val('<?php echo $DefaultPaymentSettingData->CommissionOnProfit?>'+' %');	



				}



				



				if(v.CommissionOnGross != null){	



				$("#CommissionOnGross").val(v.CommissionOnGross+' %');



				}else{



				$("#CommissionOnGross").val('<?php echo $DefaultPaymentSettingData->CommissionOnGross?>'+' %');	



				}



				



				if(v.ManagementFee != null){	



				$("#ManagementFee").val(v.ManagementFee+' %');



				}else{



				$("#ManagementFee").val('<?php echo $DefaultPaymentSettingData->ManagementFee?>'+' %');	



				}



				



				if(v.OverheadCosts != null){	



				$("#OverheadCosts").val(v.OverheadCosts+' %');



				}else{



				$("#OverheadCosts").val('<?php echo $DefaultPaymentSettingData->OverheadCosts?>'+' %');	



				}



				



				if(v.DrawOnClientPayments != null){	



				$("#DrawOnClientPayments").val(v.DrawOnClientPayments+' %');



				}else{



				$("#DrawOnClientPayments").val('<?php echo $DefaultPaymentSettingData->DrawOnClientPayments?>'+' %');	



				}



				



				if(v.DrawOnContractAmount != null){	



				$("#DrawOnContractAmount").val('$'+v.DrawOnContractAmount+' %');



				}else{



				$("#DrawOnContractAmount").val('<?php echo $DefaultPaymentSettingData->DrawOnContractAmount?>'+' %');	



				}



				



				// Flat Commission				



				if(v.FlatCommOnProfit != null && v.FlatCommOnProfit != ''){	



					$("#FlatCommOnProfit").val('$'+v.FlatCommOnProfit);



				}else{



					$("#FlatCommOnProfit").val('$<?php echo $DefaultPaymentSettingData->FlatCommOnProfit?>');	



				}



				



				if(v.FlatCommOnGross != null && v.FlatCommOnGross != ''){	



					$("#FlatCommOnGross").val('$'+v.FlatCommOnGross);



				}else{



					$("#FlatCommOnGross").val('$<?php echo $DefaultPaymentSettingData->FlatCommOnGross?>');	



				}



				



				if(v.FlatOverheadCosts != null && v.FlatOverheadCosts != ''){	



					$("#FlatOverheadCosts").val('$'+v.FlatOverheadCosts);



				}else{



					$("#FlatOverheadCosts").val('$<?php echo $DefaultPaymentSettingData->FlatOverheadCosts?>');	



				}



				



				if(v.FlatDrawOnClientPayments != null && v.FlatDrawOnClientPayments != ''){	



					$("#FlatDrawOnClientPayments").val('$'+v.FlatDrawOnClientPayments);



				}else{



					$("#FlatDrawOnClientPayments").val('$<?php echo $DefaultPaymentSettingData->FlatDrawOnClientPayments?>');	



				}



				



				if(v.FlatDrawOnContractAmount != null && v.FlatDrawOnContractAmount != ''){	



					$("#FlatDrawOnContractAmount").val('$'+v.FlatDrawOnContractAmount);



				}else{



					$("#FlatDrawOnContractAmount").val('$<?php echo $DefaultPaymentSettingData->FlatDrawOnContractAmount?>');	



				}



				



				



                    /* $("#CommissionOnProfit").val(v.CommissionOnProfit);



                    $("#CommissionOnGross").val(v.CommissionOnGross);



                    $("#ManagementFee").val(v.ManagementFee);



                    $("#OverheadCosts").val(v.OverheadCosts);



                    $("#DrawOnClientPayments").val(v.DrawOnClientPayments);



                    $("#DrawOnContractAmount").val(v.DrawOnContractAmount); */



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







<div class="container">



  <div class="responsive_space">



    <div id="add_venderpage">



      <div class="table-responsive small_row_release">



        <div class="row">



          <form name="editjob" id="editjob" method="post" action="<?php echo site_url('edit-job/'.$jobDetails[0]['JobBaseID'].'/'.$pageFrom); ?>"  class="small_fields">

          	<input type="hidden" name="name" value="<?php echo $ClientInfo[0]['FirstName'].' '.  $ClientInfo[0]['LastName'];?>">

            <input type="hidden" name="paymentsetting_id" value="<?php echo $jobDetails[0]['PaymentSettingsID']; ?>">



            <input type="hidden" name="jobID" id="jobID" value="<?php echo $jobDetails[0]['JOBID']; ?>">



            <input type="hidden" name="JobAddressID" id="JobAddressID" value="<?php echo $JobAddressID; ?>">



            <input type="hidden" name="JobPreset" id="JobPreset" value="<?php echo $jobDetails[0]['JobPreset']; ?>">



            <div class="">



            <div class="col-md-100 zfirstsection top-margin">



              <div class="col-md-49 top-margin">



                <h3 class="subtitleleft"><span>Edit Job</span>

				

                  <div class="col-md-89 title_controls">&nbsp; 

				  

				    <div class="col-md-40 title_controls">

				  <select class="form-control" name="JobPresetPop" id="JobPresetPop" >



                <?php      foreach($JobPreset as $preset) {    

						$selectedpreset = '';



								 if($jobDetails[0]['JobPreset']==$preset['Preset']) {



									 $selectedpreset = 'selected="selected"';  



									 } 



								 /*if($this->input->post('JobPreset') && $this->input->post('JobPreset')==$preset['Preset']) {



									 $selectedpreset = 'selected="selected"';  



									 } */  ?>



                <option value="<?php echo $preset['Preset'];?>" <?php echo $selectedpreset;?>><?php echo $preset['Preset'];?>-<?php echo $jobDetails[0]['JobNumber'] ?> </option>



                <?php } ?>



              </select>

			  </div>

				  

				 <?php /* <a href="javascript:void(0)" data-id="JobPersetModel" data-toggle="modal" data-target="#myModal_JobPreset" id="JobPresetModel"> <?php echo $jobDetails[0]['JobPreset'];?>-<?php echo $jobDetails[0]['JobNumber'] ?></a> */ ?>

				  

				  <a class="fright" href="javascript:void(0)" data-id="ClientModel" data-toggle="modal" data-target="#myModal_Client" id="ClientModel"><?php echo $ClientInfo[0]['FirstName'].' '.  $ClientInfo[0]['LastName'] ?></a> </div>



                  <?php /* Code Commented By Pran 31 dec 2015



					<div class="col-md-30 title_controls">



                      <select name="JobPreset" class="form-control " >



                        <?php      foreach($JobPreset as $preset) {    $selectedpreset = '';



								 if($jobDetails[0]['JobPreset']==$preset['Preset']) {



									 $selectedpreset = 'selected="selected"';  



									 } 



								 if($this->input->post('JobPreset') && $this->input->post('JobPreset')==$preset['Preset']) {



									 $selectedpreset = 'selected="selected"';  



									 }   ?>



                        <option value="<?php echo $preset['Preset'];?>" <?php echo $selectedpreset;?>><?php echo $preset['Preset'];?> </option>



                        <?php } ?>



                      </select>



                    </div>



                    <div class="col-md-20 title_controls">



                      <input type="text" name="job" id="job" maxlength="10" class="form-control" value="<?php echo $jobDetails[0]['JobNumber'] ?>" readonly>



                      <?php echo form_error( 'job', '<p class="error">', '</p>');?>



					 </div>*/ ?>



                  <div class="clear"></div>



                </h3>



                <div class="col-md-33 top-margin">



                  <div class="slider_content_row_2">



                    <label class="col-md-100">Contract Amount:</label>



                    <div class=" col-md-100">



                      <div class="slider_txtfield">



                        <input type="text" name="contract_amt" id="contract_amt" maxlength="100" class="form-control curMask" value="$<?php echo number_format($jobDetails[0]['ContractAmount'],2,'.',','); ?>">



                      </div>



                      <?php echo form_error( 'contract_amt', '<p class="error">', '</p>');?> </div>



                  </div>



                </div>



                <div class="col-md-33 top-margin">



                  <div class="slider_content_row_2">



                    <label class="col-md-100">Status:</label>



                    <div class=" col-md-100" >



                      <div class="slider_txtfield">



                        <select class="form-control" name="JobStatus_ID" id="JobStatus_ID" onchange="displayCapDate(this.value)">



                          <?php foreach($JobStatus as $status) { $selectedJobStatus='' ; if($this->input->post('JobStatus_ID') && $this->input->post('JobStatus_ID')==$status['JobStatusID']) { $selectedJobStatus = 'selected="selected"'; } if($jobDetails[0]['JobStatus_ID']==$status['JobStatusID']) { $selectedJobStatus



                                            = 'selected="selected"'; } ?>



                          <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>> <?php echo $status[ 'JobStatusName'];?> </option>



                          <?php } ?>



                        </select>



                      </div>



                      <?php echo form_error( 'JobStatus_ID', '<p class="error">', '</p>');?> </div>



                  </div>



                </div>



                <div class="col-md-33 top-margin">



                  <div class="slider_content_row_2">



                    <label class="col-md-100">Claim Number:</label>



                    <div class=" col-md-100" >



                      <div class="slider_txtfield">



                        <input type="text" name="ClaimNumber" id="ClaimNumber" maxlength="100" class="form-control" value="<?php echo $jobDetails[0]['ClaimNumber'];?>">



                      </div>



                    </div>



                  </div>



                </div>



				<div class="col-md-33 top-margin">



                <div class="slider_content_row_2">



                  <label class="col-md-100">Start Date:</label>



                  <div class=" col-md-100 ">



                    <div class="slider_txtfield">

					



                      <input type="text"  name="start_date" id="start_date" class="form-control" value="<?php echo date('m/d/Y',strtotime($jobDetails[0]['StartDate']));?>"/>



                    </div>



                     </div>



                </div>



              </div>



			  <div class="col-md-33 top-margin">

			  <?php

			  $CappedDate = date('m/d/Y');

			  $hiddenCappedDate = '';

						if($this->input->post('JobStatus_ID') && $this->input->post('JobStatus_ID')==8) {

							$CappedDate = date('m/d/Y',strtotime($jobDetails[0]['CappedDate']));

							$hiddenCappedDate = $jobDetails[0]['CappedDate'];

						} 

						if($jobDetails[0]['JobStatus_ID']==8) {

							$CappedDate = date('m/d/Y',strtotime($jobDetails[0]['CappedDate']));

							$hiddenCappedDate = $jobDetails[0]['CappedDate'];

						}



					?>



                <div class="slider_content_row_2 capdatediv" <?php if($jobDetails[0]['JobStatus_ID']!=8){?> style="display:none" <?php } ?> >



                  <label class="col-md-100">Capped Date:</label>



                  <div class=" col-md-100 ">



                    <div class="slider_txtfield">

					

					  

                      <input type="text" <?php if($jobDetails[0]['JobStatus_ID']!=8){?> style="display:none" <?php } ?>  name="capped_date" id="capped_date" class="form-control" value="<?php echo $CappedDate;?>"/>



					  <input type="hidden" id="hiddenCappedDate" value="<?php echo $hiddenCappedDate?>"/> 



                    </div>



                     </div>



                </div>



              </div>



               <div class="clear"></div>



                <div class="min-Height-job small_row_release">



                  <div class="row">



                    <div class="col-md-30 top-margin">



                      <div class="greybg">



                        <h3 class="subtitleleft">Client Address</h3>



                        <div>



                          <div class="top-margin clearfix">



                          



                          



                  <label class="col-md-100"><b>phone number:</b></label>

                  <div class=" col-md-100 ">

                    <div class="slider_txtfield">

					  <!--

                      <input type="text" placeholder="" id="jobCapperJobPhone" maxlength="10" onkeypress="return isNumber(event)" value=""/>-->

					  <label class="" id="client_address_display">

                            <?php 

							//print_r($ClientInfo);

							if($ClientInfo[0]['AreaCode'] && $ClientInfo[0]['Number']) { ?>

                            <p > <?php echo "(".$ClientInfo[0]['AreaCode'].")-".$ClientInfo[0]['Number'];?></p>

                            <?php }?> </label>

                    </div>

                     </div>



               <label class="col-md-100"><b>Email:</b></label>

                  <div class=" col-md-100 ">

                    <div class="slider_txtfield">

					  <!--

                      <input type="text" placeholder="" id="jobCapperJobPhone" maxlength="10" onkeypress="return isNumber(event)" value=""/>-->

					  <label class="" id="client_address_display">

                            <?php 

							if($ClientInfo[0]['Email']) { ?>

                            <p > <?php echo $ClientInfo[0]['Email'];?></p>

                            <?php }?> </label>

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



                            <?php /*<p> <a href="javascript:void(0)" onclick="edit_client_address(<?php echo $ClientInfo[0]['addressID'];?>)"> Edit Address</a> </p>*/?>

					<p> <a href="<?php echo site_url('edit-client/'.$jobDetails[0]['ClientID']);?>" > Edit Address</a> </p>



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



                            <input type="checkbox" name="copy_address" id="copy_address" <?php echo $UseClientAddress;?>>



                            Use Client Address</p>



                        </h3>



                        <div id="job_address_with_address" style="<?php echo $styleJobAddress;?>" >



                          <div class="col-md-100 top-margin">



                            <div class="col-md-100">



                              <div class="slider_content_row_2">



                                <div class="slider_txtfield">



                                  <input type="text" maxlength = "100" name="Jobaddress1" id="Jobaddress1" class="form-control jobcapperReadOnly" value ="<?php echo $jobDetails[0]['AddressLine1'];?>" placeholder="Address Line 1" >



                                </div>



                              </div>



                            </div>



                          </div>



                          <div class="col-md-100 top-margin">



                            <div class="col-md-100">



                              <div class="slider_content_row_2">



                                <div class="slider_txtfield">



                                  <input type="text" placeholder="Address Line 2" data-id="format_address" maxlength = "100" name="Jobaddress2" id="Jobaddress2" class="form-control jobcapperReadOnly" value ="<?php echo $jobDetails[0]['AddressLine2'];?>">



                                </div>



                              </div>



                            </div>



                          </div>



                          <div class="col-md-36 top-margin">



                            <div class="col-md-100">



                              <div class="slider_content_row_2">



                                <div class="slider_txtfield">



                                  <input type="text" placeholder="City" name="Jobcity" id="Jobcity" maxlength = "100" class="form-control jobcapperReadOnly" value="<?php echo $jobDetails[0]['City'];?>">



                                </div>



                              </div>



                            </div>



                          </div>



                          <div class="col-md-38 top-margin">



                            <div class="col-md-100">



                              <div class="slider_content_row_2">



                                <div class="slider_txtfield">



                                  <select class="form-control jobcapperReadOnly" placeholder="State" name="Jobstate" id="Jobstate"  data-id="administrative_area_level_1_short">



                                    <?php foreach($States as $state) { 



							  $jobStateSelected  = '';



									if($jobDetails[0]['State']==$state['state_code']){



										$jobStateSelected =  'selected="selected"';



										}



							  ?>



                                    <option value="<?php echo $state['state_code'];?>" <?php echo $jobStateSelected;?>><?php echo $state['state_name'];?></option>



                                    <?php } ?>



                                  </select>



                                </div>



                              </div>



                            </div>



                          </div>



                          <div class="col-md-26 top-margin">



                            <div class="col-md-100">



                              <div class="slider_content_row_2">



                                <div class="slider_txtfield">



                                  <input type="text" class="form-control jobcapperReadOnly" data-id="postal_code" name="Jobzip" id="Jobzip" maxlength = "5"  value ="<?php echo $jobDetails[0]['Zip'];?>"/>



                                </div>



                                <p>



                                  <input type="hidden" placeholder="Zip" name="use_client_address" id="use_client_address" value="<?php echo $job_address_with_address;?>"/>



                                </p>



                                </p>



                              </div>



                            </div>



                          </div>



                        </div>



                      </div>



                    </div>



                  </div>



                  <div class="top-margin small_row_release">



                    <div class="row">



                      <h3 class="subtitle">Notes</h3>



                      <div class=" col-md-100 small_row_release">



                        <div class="row small_row_release">



                          <div class="top-margin">



                            <div id="msgNote">



                              <?php if(!empty($notesDetails[0][ 'noteID'])){ $i=1; $countnum='' ; foreach($notesDetails as $jobnote){?>



                              <input type="hidden" name="delete_notes[]" id="delete_notes<?php echo $jobnote['noteID'];?>" value="">



                              <div id="note_<?php echo $i ?>" class="clas_colrmd text-left PhoneNumberOuter NotesOuter">



                                <input type="hidden" id="jobnoteid<?php echo $i ?>" name="jobnoteid[<?php echo $i ?>]" value="<?php echo $jobnote['noteID'] ?>">



                                <div class="col-md-80 col-sm-80 col-xs-80 PhoneNumber small_row_release">



                                  <input type="hidden" id="notes<?php echo $i ?>" name="notes[<?php echo $i ?>]" value="<?php echo $jobnote['Note'] ?>">



                                  <input type="hidden" id="jobnote<?php echo $i ?>" name="jobnote[<?php echo $i ?>]" value="<?php echo $jobnote['Note'] ?>">



                                  <div class="row">



                                    <div class="col-xs-60 col-sm-60"> <?php echo $jobnote[ 'Note']; ?> </div>



                                    <div class="col-xs-38 col-sm-40 text-right"> <?php echo $jobnote['Username'].'<br /> '.mdate($this->config->item('dateFormatString'),strtotime($jobnote['CreatedAt'])).' '.mdate('%g:%i %A',strtotime($jobnote['CreatedAt'])) ?> </div>



                                  </div>



                                </div>



                                <?php /*  <div class=" col-md-50 PhoneNumber">



                              <input type="hidden" id="notes<?php echo $i ?>" name="notes[<?php echo $i ?>]" value="<?php echo $jobnote['Note'] ?>">



                              <?php echo $jobnote[ 'Note'] ?> </div>



                            <div class=" col-md-30 PhoneNumber">



                              <input type="hidden" id="jobnote<?php echo $i ?>" name="jobnote[<?php echo $i ?>]" value="<?php echo $jobnote['Note'] ?>">



                              <?php echo mdate($this->config->item('dateFormatString'),strtotime($jobnote['CreatedAt']));?></div> */?>



                                <div class="col-md-20 col-sm-20 col-xs-20 PhoneNumber text-right"><a href="javascript:void(0)" onclick="update_edit_note(<?php echo $i ?>)" class="fa fa-edit table_ico yellow_ico" data-id="NotesModel" data-toggle="modal" data-target="#myModal_Notes" title="Edit"></a> <a id="delnote_<?php echo $i ?>" class="fa fa-close table_ico red_ico" href="javascript:void(0)" onclick="remove_rec_update(<?php echo $i ?>,<?php echo $jobnote['noteID'] ?>)" title="Delete"></a> </div>



                              </div>



                              <?php $countnum=$i; $i++; } $countnum=$countnum+1; } ?>



                            </div>



                            <div class="clear"></div>



                          </div>



                          <div class="row">



                            <div class=" col-md-100 top-margin clearfix">



                              <div class=" col-md-20"></div>



                            </div>



                            <div class="col-md-100 clearfix">



                              <div class="text-right">



                                <?php /*<textarea class="form-control col-md-100 min-high" name="note" id="note"> //echo @$_POST[ 'note']



</textarea> */?>



                                <a id="NotesModel" href="javascript:void(0)" class="jobs_add_btn text-center" data-id="NotesModel" data-toggle="modal" data-target="#myModal_Notes">Add Notes</a>



                                <div class="clear"></div>



                              </div>



                            </div>



                            <?php /* <div class=" col-md-100 top-margin clearfix text-right">



                            <input type="hidden" name="noteID" id="noteID">



                            <input type="hidden" id="countnum" name="countnum" value="<?php echo isset($countnum)?$countnum:1; ?>">



                            <input type="button" id="submit_note" class="btn btn-action custom_btn" value="Save" onclick="temp_save()">



                            <input type="button" id="cancel_note" class="btn btn-action custom_btn blackbtn" value="Cancel">



                          </div> */?>



                          </div>



                        </div>



                      </div>



                    </div>



                  </div>



                </div>



              </div>



              <div class="col-md-49 col-md-offset-2 small_row_release top-margin right_section_spacing">



                <div class="row min-Height-Insurance">



                  <div class="col-md-100">



                    <h3 class="subtitle">Insurance Company</h3>



                  </div>



                  <div class="col-md-49 top-margin">



                    <div class="slider_content_row_2">



                      <label class="col-md-100">Insurance Adjustor:</label>



                      <div class=" col-md-80" >



                        <div class="slider_txtfield">



                          <select class="form-control" name="insurance[]" id="insurance" onchange="getInsuranceCompany(this.value)" >



                            <option value="unassigned">Unassigned</option>



                            <?php foreach($InsuranceAdjustor as $record) { $selectedAdjustor='' ; 



													$ClassAdjustor='';



													foreach($getAssignedPerson as $assign) {



														if($assign['PersonID'] == $record['PersonID'] && $assign['RoleID']== COMPANY_ROLE_INSURANCEADJUSTER ) {



																$selectedAdjustor='selected="selected"';



																$ClassAdjustor='selected';															

$insurancecompany = $record['PersonID'];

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



                  <div class="col-md-49 col-md-offset-2 small_row_release  top-margin">



                    <div class="slider_content_row_2">



                      <label class="col-md-100">Insurance Company: </label>



                      <div class=" col-md-100">



                        <div class="slider_txtfield">



                          <input type="text" class="form-control" name="insurance_company" readonly='readonly' value="Insurance Company">



                        </div>



                        <?php /*?><span id="insurance_company" class="text-left"></span> <?php */?>



                      </div>



                    </div>



                    <?php /*?><div class="col-md-20"> <a id="row_modal_1" href="#" class="jobs_add_btn" data-id="InsuranceCompanyModel" data-toggle="modal" data-target="#myModal_ins_company">Add </a></div><?php */?>



                  </div>



                </div>



                <div class="full top-margin"></div>



                <div class="row">



                  <div class="col-md-100">



                    <h3 class="subtitle">



                    Commission Options - Default Company Commissions in Parenthesis</div>



                  </h3>



                  <div class="col-md-100 res_remove">



                    <div class="col-md-49 top-margin">



                      <div class="slider_content_row_2">



                        <label class="col-md-100">Sales Rep: </label>



                        <div class=" col-md-80" >



                          <div class="slider_txtfield">



                            <select class="form-control" name="sales_person[]" id="sales_person" onchange="changeOverRideSettings(this.value)"  >



                              <option value="unassigned">Unassigned</option>



                              <?php foreach($Salesperson as $record) {



												$selectedperson='' ;



												$Classperson = '';



												$selectedSalesPersonID  = '';



													foreach($getAssignedPerson as $assign) {



														if($assign['PersonID'] == $record['PersonID'] && $assign['RoleID']== COMPANY_ROLE_SALEPERSON ) {



														$selectedperson='selected="selected"';	



														$selectedSalesPersonID = $record['PersonID'];



															$Classperson='selected';



														}			



														}



													 ?>



                              <option value="<?php echo $record['PersonID'];?>" <?php echo $selectedperson;?> class="<?php echo $Classperson;?>"><?php echo $record[ 'SalePersonName'];?></option>



                              <?php } ?>



                            </select>



                          </div>



                          <?php echo form_error( 'sales_person', '<p class="error">', '</p>');?> </div>



                        <div class="col-md-20" style="display:none;" id="displaySaleRepBrowse"> <a id="row_modal_1" href="#" class="open-AddDialog btn bluebtn btn-primary btn-xs pull-left" data-id="Salesperson" data-toggle="modal" data-target="#myModal_browse_salesman"> Browse </a> </div>



                        <div class="col-md-20">



                          <?php if($user_role_id == USER_ROLE_FREE_USER && $totalcount >= FREE_USER_ADD_LIMIT ){ ?>



                          <a id="row_modal_1" href="#" onclick="ShowFreeUserLimitMessage('Salesperson')" class="jobs_add_btn open-AddDialog" data-id="Add" data-toggle="modal" data-target="#myModal_Add">Add </a>



                          <?php }else{ ?>



                          <a id="row_modal_1" href="#" class="jobs_add_btn open-AddDialog" data-id="Salesperson" data-toggle="modal" data-target="#myModal_1"> Add </a>



                          <?php } ?>



                        </div>



                      </div>



                    </div>



                    <div class="col-md-49 top-margin col-md-offset-2">



                      <div class="slider_content_row_2">



                        <label class="col-md-100">Sales Manager:</label>



                        <div class=" col-md-100" >



                          <div class="slider_txtfield">



                            <input type="text" name="display_sales_manager" id="display_sales_manager" class="form-control" readonly />



                          </div>



                        </div>



                      </div>



                    </div>

                    

                     <div class="clearfix"></div>

                <div class="flate_sep"></div>



                  </div>



                </div>



                <div class="row">



                    <div class="col-md-47 top-margin">



                      <label class="fleft col-md-100 small_label full_label">Commission on Profit: </label>



                      <div class="col-md-100 small_row_release plus_sign">



                        <div class="row">



                          <div class="col-md-100 col-sm-100 col-xs-49">



                            <div class="slider_content_row_2">



                              <label class="fleft small_label"><strong>Percentage: </strong></label>



                              <div class="slider_txtfield mainCommRow">

                                <span > <input type="text" class="form-control perMask" name="CommissionOnProfit" value="<?php echo $jobDetails[0]['CommissionOnProfit'];?>%" id="CommissionOnProfit"></span> <span class="Addvals"> (<?php echo $PaymentSettingData->CommissionOnProfit;?>%)</span>



                              </div>



                            </div>



                          </div>



                          <div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0" style="display:none">



                            <div class="slider_content_row_2">



                              <label class="fleft small_label">Flat: </label>



                              <div class="slider_txtfield mainCommRow">

                                <span class="inputCommCell"><input type="text" class="form-control curMask" name="FlatCommOnProfit"  value="$<?php echo $jobDetails[0]['FlatCommOnProfit'];?>" id="FlatCommOnProfit"></span> <span  class="Addvals">($<?php echo $PaymentSettingData->FlatCommOnProfit;?>)</span>



                              </div>



                            </div>



                          </div>



                        </div>



                      </div>



                      <?php echo form_error( 'CommissionOnProfit', '<p class="error">', '</p>');?> </div>

                     <div class="col-md-6"></div>



                    <div class="col-md-47 top-margin">



                      <input type="hidden" class="form-control perMask" name="ManagementFee" id="ManagementFee"  value="<?php echo $jobDetails[0]['ManagementFee'];?>">



                      <label class="fleft col-md-100 small_label full_label">Commission on Gross:</label>



                      <div class="col-md-100 small_row_release">



                        <div class="row">



                          <div class="col-md-100 col-sm-100 col-xs-100">



                            <div class="slider_content_row_2">



                              <label class="fleft small_label"><strong>Percentage: </strong></label>



                              <div class="slider_txtfield mainCommRow">

                                <span > <input type="text" class="form-control perMask" name="CommissionOnGross"  value="<?php echo $jobDetails[0]['CommissionOnGross'];?> %" id="CommissionOnGross"></span> <span  class="Addvals">(<?php echo $PaymentSettingData->CommissionOnGross;?>%)</span>



                              </div>



                            </div>



                          </div>



                          <?php echo form_error('CommissionOnGross','<p class="error">','</p>');?> </div>



                      </div>



                    </div>



                </div>

                

                <div class="row">

                

                <div class="col-md-100 col-sm-100 col-xs-100 col-xs-offset-2 col-sm-offset-0 cstm_offset1">



                            <div class="slider_content_row_2 flate_sep">



                              <label class="fleft small_label"><strong>Flat: </strong></label>



                              <div class="slider_txtfield mainCommRow">

                                <span class="inputCommCell"><input type="text" class="form-control curMask" name="FlatCommOnGross"  value="$<?php echo $jobDetails[0]['FlatCommOnGross'];?>" id="FlatCommOnGross"></span> <span  class="Addvals">($<?php echo $PaymentSettingData->FlatCommOnGross;?>)</span>



                              </div>

                              <p class="flate_txt">Flat amount added to base Comm.</p>



                            </div>



                          </div>

                

                </div>



                <div class="row">



                    <div class="col-md-47 top-margin">



                      <input type="hidden" class="form-control perMask" name="ManagementFee" id="ManagementFee"  value="<?php echo $jobDetails[0]['ManagementFee'];?>">



                      <label class="fleft col-md-100 small_label full_label">Draw on Client Payments:</label>



                      <div class="col-md-100 small_row_release plus_sign">



                        <div class="row">



                          <div class="col-md-100 col-sm-100 col-xs-49">



                            <div class="slider_content_row_2">



                              <label class="fleft small_label"><strong>Percentage: </strong></label>



                              <div class="slider_txtfield mainCommRow">

                                <span><input type="text" class="form-control perMask" name="DrawOnClientPayments" id="DrawOnClientPayments"    value="<?php echo $jobDetails[0]['DrawOnClientPayments'];?> %"></span> <span  class="Addvals">(<?php echo $PaymentSettingData->DrawOnClientPayments;?>%)</span>



                              </div>



                            </div>



                          </div>



                          <div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0" style="display:none">



                            <div class="slider_content_row_2">



                              <label class="fleft small_label"><strong>Flat: </strong></label>



                              <div class="slider_txtfield mainCommRow">

                                <span class="inputCommCell"><input type="text" class="form-control curMask" name="FlatDrawOnClientPayments"  value="$<?php echo $jobDetails[0]['FlatDrawOnClientPayments'];?>" id="FlatDrawOnClientPayments">

								</span> <span  class="Addvals">($<?php echo $PaymentSettingData->FlatDrawOnClientPayments;?>)</span>



                              </div>



                            </div>



                          </div>



                          <?php echo form_error('DrawOnClientPayments','<p class="error">','</p>');?> </div>



                      </div>



                    </div>

                    

                    <div class="col-md-6"></div>



                    <div class="col-md-47 top-margin">



                      <label class="fleft col-md-100 small_label full_label">Draw on Contract Amount:</label>



                      <div class="col-md-100 small_row_release">



                        <div class="row">



                          <div class="col-md-100 col-sm-100 col-xs-100">



                            <div class="slider_content_row_2">



                              <label class="fleft small_label"><strong>Percentage: </strong></label>



                              <div class="slider_txtfield mainCommRow">

                                <span ><input type="text" class="form-control perMask" name="DrawOnContractAmount" id="DrawOnContractAmount" value="<?php echo $jobDetails[0]['DrawOnContractAmount'];?> %"></span> <span  class="Addvals">(<?php echo $PaymentSettingData->DrawOnContractAmount;?>%)</span>



                              </div>



                            </div>



                          </div>



                          <?php echo form_error('DrawOnContractAmount','<p class="error">','</p>');?> </div>



                      </div>



                    </div>



                </div>

                

                <div class="row">

                

                <div class="col-md-100 col-sm-100 col-xs-100 col-xs-offset-2 col-sm-offset-0 cstm_offset1">



                            <div class="slider_content_row_2 flate_sep">



                              <label class="fleft small_label"><strong>Flat: </strong></label>



                              <div class="slider_txtfield mainCommRow">

                                <span class="inputCommCell"><input type="text" class="form-control curMask" name="FlatDrawOnContractAmount"  value="$<?php echo $jobDetails[0]['FlatDrawOnContractAmount'];?>" id="FlatDrawOnContractAmount"></span> <span  class="Addvals">($<?php echo $PaymentSettingData->FlatDrawOnContractAmount;?>)</span>



                              </div>

                               <p class="flate_txt">Flat amount added to base Draw.</p>



                            </div>



                          </div>

                

                </div>

                

                <div class="row">

                

                <div class="col-md-100 top-margin">



                      <label class="fleft col-md-100 small_label full_label">Company Overhead: </label>



                      <div class="col-md-100 small_row_release">



                        <div class="row">



                          <div class="col-md-100 col-sm-100 col-xs-100">



                            <div class="slider_content_row_2">



                              <label class="fleft small_label"><strong>Percentage: </strong></label>



                              <div class="slider_txtfield mainCommRow">

                                <span class="inputCommCell"><input type="text" class="form-control perMask" name="OverheadCosts" id="OverheadCosts"   value="<?php echo $jobDetails[0]['OverheadCosts'];?> %"></span> <span  class="Addvals">(<?php echo $PaymentSettingData->OverheadCosts;?>%)</span>



                              </div>



                            </div>



                          </div>



                          <div class="col-md-100 col-sm-100 col-xs-100 col-xs-offset-2 col-sm-offset-0">



                            <div class="slider_content_row_2 flate_sep">



                              <label class="fleft small_label"><strong>Flat: </strong></label>



                              <div class="slider_txtfield mainCommRow">



                                <span class="inputCommCell"><input type="text" class="form-control curMask" name="FlatOverheadCosts"  value="$<?php echo $jobDetails[0]['FlatOverheadCosts'];?>" id="FlatOverheadCosts"></span> <span  class="Addvals">($<?php echo $PaymentSettingData->FlatOverheadCosts;?>)</span>



                              </div>

                              <p class="flate_txt">Flat amount added to base Overhead.</p>



                            </div>



                          </div>



                          <?php echo form_error('OverheadCosts','<p class="error">','</p>');?> </div>



                      </div>



                    </div>

                

                </div>



                <!-- Comment out add File

                <h3 class="subtitle">File Attachments</h3>



                <div class="row">



                  <div class="col-md-100 top-margin">



                    <div class=" col-md-100">



                      <?php	



								



									foreach($DocumentDetails as $data){ ?>



                      <input type="hidden" name="delete_doc[]" id="delete_doc_<?php echo $data['DocumentID'];?>" value="">



                      <div id="upload">



                        <div class="upload-statusbar clas_colrmd text-right" id="delete_document_show_<?php echo $data['DocumentID'];?>" style="width: 100%;">



                          <div class="" style="float:left;"> <a href="<?php echo base_url()."/".$data['Filepath'];?>" target="blank"> <?php echo $data['DocumentName'];?></a> </div>



                          <a class="fa fa-close table_ico red_ico" onclick="delete_doc(<?php echo $data['DocumentID'];?>)" href="javascript:void(0)"></a> </div>



                      </div>



                      <?php }	?>



                      <div class=" col-md-100">



                        <div id="mulitplefileuploader">Upload</div>



                        <div id="status"></div>



                        <div id="statusHidden"></div>



                      </div>



                    </div>



                  </div>



                </div>



              </div>

            End File hide comment-->

              <!--end first section--> 



            </div>



            <div class="row" id="commission_div">



              <div class="col-md-100 zsecondsection margin-top-20">



                <div class="col-md-49"> </div>



                



                <!-- end second section--> 



              </div>



              <hr>



              <div class="col-md-100">



                <p class="succeess" id="capjob_div" style="display:none;">Cap job updated successfully 



              </div>



              <div class="bottom_btn col-md-100">



                <?php /*<button class="btn blackbtn redbtn btn-action" type="button" onclick="updateCapjob(<?php echo $jobDetails[0]['JobBaseID'] ?>);">Cap Job</button>*/ ?>



                <button class="btn smallbtn greenbtn btn-action" type="submit">Save</button>



                <button class="btn smallbtn redbtn btn-action backScreen" type="button">Cancel</button>



              </div>



            </div>



          </form>



        </div>



      </div>



    </div>



    <!--Add JOb END/--> 



  </div>



</div>



<!---- Quick Add ------>



<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">



  <div class="modal-dialog">



    <div class="modal-content">



      <div class="modal-header">



        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>


        <!--Add form for Add Sales Rep and Insurance Adjustor popup(Need to ass conditional here for Sales Rep vs Insurance Adjustor) - Used to say Add Client - May change an add client form-->
        <h4 id="myModalLabel" class="modal-title">Add - Person</h4>



      </div>



      <?php //SITE_DOCUMENT_THEME_PATH/jobs/

	  include('quick_add_person.php');?>



      <div class="modal-footer">



        <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">



        <input class="btn greenbtn mrg_btn_top QuickPeopleAddSave" type="button" value="Save"/>



      </div>



    </div>



  </div>



</div>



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



              <label>Functionality Comming Soon. </label>



            </div>



          </div>



        </form>



      </div>



    </div>



  </div>



</div>



<div class="container text-center"></div>



</div>



<?php include 'quickadd.php' ?>



<script>



    getInsuranceCompany('<?php echo $insurancecompany;//$jobDetails[0]['InsuranceAdjusterID '];?>');



	getassignManager('<?php echo $selectedSalesPersonID;?>');



    function getInsuranceCompany(AdjustorID) {



	



		if(AdjustorID == 'unassigned') {



		$("input[name='insurance_company'").val("");



			$('#insurance_company').val('');



		}else if(AdjustorID == '') {



		$("input[name='insurance_company'").val("");



			$('#insurance_company').val('');



		}else {



		 $.ajax({



            type: "POST",



            url: "<?php echo site_url('jobs/getAjaxInsuranceCompany/');?>/" + AdjustorID,



            data: {



                AdjustorID: AdjustorID



            },



            success: function(resp) {



			



                $('#ins_com').show();



                $('#insurance_company').html(resp);



				$('#insurance_company').val(resp);



				$("input[name='insurance_company'").val(resp);



            }



        });



		}



       



		



    }



</script> 



<script type="text/javascript">



function displayCapDate(stid){

	

	if(stid==8){

	$("#capped_date").show();

	$(".capdatediv").show();

	}else{

	$("#capped_date").hide();

	$(".capdatediv").hide();

	}





}



            $(document).ready(function(){  

				

				//$("#capped_date" ).datepicker( "option", "dateFormat", "m/d/y" );

				$( "#capped_date" ).datepicker('setDate', new Date());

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



						$("#sales_person").prop("multiple", 'manager');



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



						$("#manager").prop("multiple", 'manager');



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



						$("#insurance").prop("multiple", 'multiple');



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



<?php include 'browse-role.php';?>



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



        types: ["geocode", "establishment"],



	}).bind("geocode:result", function(event, result){	



			



		$('#Jobaddress1').val(result.name);



		$('#copy_address').attr('checked', false);



	});



	



	});



	</script>



<div class="modal fade" id="myModal_edit_client_address" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>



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



            <input type='hidden' name='JobNumber' id='JobNumber' value='<?php echo $jobDetails[0]['JobNumber'];?>'/>



            <div class="form-group" >



              <label>JobPreset:</label>



              <select class="form-control" name="JobPresetPop" id="JobPresetPop1" >



                <?php      foreach($JobPreset as $preset) {    $selectedpreset = '';



								 if($jobDetails[0]['JobPreset']==$preset['Preset']) {



									 $selectedpreset = 'selected="selected"';  



									 } 



								 if($this->input->post('JobPreset') && $this->input->post('JobPreset')==$preset['Preset']) {



									 $selectedpreset = 'selected="selected"';  



									 }   ?>



                <option value="<?php echo $preset['Preset'];?>" <?php echo $selectedpreset;?>><?php echo $preset['Preset'];?> </option>



                <?php } ?>



              </select>



              <div class="help-block with-errors"></div>



            </div>



          </div>



        </form>



      </div>



      <div class="modal-footer">



        <input class="btn btn-success mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">



        <input class="btn btn-success mrg_btn_top" type="button" value="Save" id="QuickJobPresetSave">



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



                  <textarea class="form-control col-md-100 min-high" name="note" id="note"></textarea>



                </div>



                <div class="help-block with-errors"></div>



              </div>



            </div>



          </div>



          <input type="hidden" name="noteID" id="noteID">



          <input type="hidden" id="countnum" name="countnum" value="<?php echo isset($countnum)?$countnum:1; ?>">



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

<script>
/*
	@Developer: Ahan
	@Method: from edit.php
	@Params: queryString
	@Creation Date: 10/23/2018
	@Description: maintain previous filters.
*/
// $('document').ready(function(){ 
	// $('.smallbtn.redbtn.btn-action.backScreen').click(function(e) {

		// e.stopPropagation();
		// var queryString = $.cookie("queryString");
			
		// if(queryString != undefined && queryString.trim() != ''){
			// $.removeCookie("queryString");
			// window.location.href = queryString;
		// } else {
			// window.location.href = $.cookie("fullUrl");
		// }

		// return false;

	// });
// });
</script>

<!-- Free User Add Limit -->



<div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>



