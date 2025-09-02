<?php include('peopleJS.php'); 



?>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>

<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css"/>

<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css"/>

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>

<script type="text/javascript">

$(function(){ 



	$('#firstname').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('people/autocomplete');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   peoplefirstname: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {					



				 return {

						label: item.FirstName + ' '+item.LastName  ,

						value: item.FirstName ,

						data : item

				}

				}));

			}

  		});

  	},

  	autoFocus: true, 

  	minLength: 0,

  	select: function( event, ui ) {

		/*$('.job_client').val(ui.item.data.Name);

		$('.client').val(ui.item.data.ClientID);	*/

		//$('.client_first_name').val(ui.item.data.FirstName);

		if(event.keyCode == 13) {

			$("#lastname").val('');	

		}

		var item = ui.item.data( "item.autocomplete" );

		$("#lastname").focus();	

	}

  });

  

  $('#lastname').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('people/autocomplete');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   peoplelastname: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {					



				 return {

						label: item.LastName + ' '+item.FirstName  ,

						value: item.LastName ,

						data : item

				}

				}));

			}

  		});

  	},

  	autoFocus: true, 

  	minLength: 0,

  	select: function( event, ui ) {

		/*$('.job_client').val(ui.item.data.Name);

		$('.client').val(ui.item.data.ClientID);	*/

		//$('.client_first_name').val(ui.item.data.FirstName);

		if(event.keyCode == 13) {

			$("#lastname").val('');	

		}

		var item = ui.item.data( "item.autocomplete" );

		$("#lastname").focus();	

	}

  });

  

    $('#emailaddress').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('people/autocomplete');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   people_email: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {					



				 return {

						label: item.EmailAddress  ,

						value: item.EmailAddress ,

						data : item

				}

				}));

			}

  		});

  	},

  	autoFocus: true, 

  	minLength: 0,

  	select: function( event, ui ) {

		

		if(event.keyCode == 13) {

			$("#emailaddress").val('');	

		}

		var item = ui.item.data( "item.autocomplete" );

		$("#emailaddress").focus();	

	}

  });

  

	$('#address1').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('commoncontact/auto_complete_address');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   client_address1: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {					



				 return {

						label: item.AddressLine1  ,

						value: item.AddressLine1 ,

						data : item

				}

				}));

			}

  		});

  	},

  	autoFocus: true, 

  	minLength: 0,

  	select: function( event, ui ) {

		

		if(event.keyCode == 13) {

			$("#address1").val('');	

		}

		var item = ui.item.data( "item.autocomplete" );

		$("#address1").focus();	

	}

  });

  

  $('#address2').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('commoncontact/auto_complete_address');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   client_address2: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {					



				 return {

						label: item.AddressLine2  ,

						value: item.AddressLine2 ,

						data : item

				}

				}));

			}

  		});

  	},

  	autoFocus: true, 

  	minLength: 0,

  	select: function( event, ui ) {

		

		if(event.keyCode == 13) {

			$("#address2").val('');	

		}

		var item = ui.item.data( "item.autocomplete" );

		$("#address2").focus();	

	}

  });

  

  /* $('#city').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('commoncontact/auto_complete_address');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   client_city: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {					



				 return {

						label: item.City  ,

						value: item.City ,

						data : item

				}

				}));

			}

  		});

  	},

  	autoFocus: true, 

  	minLength: 0,

  	select: function( event, ui ) {

		

		if(event.keyCode == 13) {

			$("#city").val('');	

		}

		var item = ui.item.data( "item.autocomplete" );

		$("#city").focus();	

	}

  }); */

  

  $('#phone_number').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('commoncontact/auto_complete_phone_number');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   phonenumber: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {					



				 return {

						label: item.PhoneNumber  ,

						value: item.PhoneNumber ,

						data : item

				}

				}));

			}

  		});

  	},

  	autoFocus: true, 

  	minLength: 0,

  	select: function( event, ui ) {

		

		if(event.keyCode == 13) {

			$("#phone_number").val('');	

		}

		var item = ui.item.data( "item.autocomplete" );

		$("#phone_number").focus();	

	}

  });

  

  

 

  

   });

$(function(){

	$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});

	$("#phone_number").mask("(999)-999-9999");

	$("#ins_company_phone_number").mask("(999)-999-9999");

	$("#InsuranceCompany").hide();

	$("#Installer").hide();  

});

function checkAdjuster(){

	if($("#adjuster").is(':checked')){

		$("#insurance_company").val('Insurance Company 1');

		$("#InsuranceCompany").show();

	} else {

		$("#insurance_company").val('');

		$("#InsuranceCompany").hide();

	}

}

</script>

<?php 

$adjusterChecked ='';

if(isset($_POST['adjuster']) && $_POST['adjuster']=='on'){

$adjusterChecked = 'checked="checked"';

?>

<script type="text/javascript">

$(function(){

	$("#InsuranceCompany").show();

});

</script>

<?php } ?>

<div id="add_venderpage">

  <div class="container"> 

    <!--Add People-->

    <div class="col-md-100">

      <hr>

      <?php
		// echo validation_errors('<p class="error">');
		// echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';
		?>

      <form name="addPeople" id="addPeople" method="post" action="<?php echo site_url('add-people')?>" class="small_row_release">

        <div class="row">

          <h3 class="title"><?php echo $title; ?></h3>

          <p class="error help-hd">"* Be carful not to enter in the same People twice.  Use the dropdown list to avoid duplicates."</p>

          <div class="form-container"> 

            <!--first col-->

            

            <div class="col-md-50">

              <div class="form-group col-md-33">

                <div class="slider_content_row_2">

                  <label class="control-label">First Name: <span class="required">*</span></label>

                  <div class="slider_txtfield">

                    <input type="text" name="firstname" id="firstname" maxlength = "100" class="form-control" value="<?php echo @$_POST['firstname'] ?>">

                  </div>

                  <?php echo form_error('firstname','<p class="error">','</p>');?> </div>

              </div>

              <div class="form-group col-md-33">

                <div class="slider_content_row_2">

                  <label class="control-label">Last Name: <span class="required">*</span></label>

                  <div class="slider_txtfield">

                    <input type="text" name="lastname" id="lastname" maxlength = "100" class="form-control" value="<?php echo @$_POST['lastname'] ?>">

                  </div>

                  <?php echo form_error('lastname','<p class="error">','</p>');?> </div>

              </div>

              <div class="form-group col-md-33">

                <div class="slider_content_row_2">

                  <label class="control-label">Email Address: </label>

                  <div class="slider_txtfield">

                    <input type="text" name="emailaddress" id="emailaddress" maxlength = "100" class="form-control" value="<?php echo @$_POST['emailaddress'] ?>">

                  </div>

                  <?php echo form_error('emailaddress','<p class="error">','</p>');?> </div>

              </div>

              <div class="col-md-100 small_row_release">

                <div class="row">

                  <div class="form-group col-md-50">

                    <div class="slider_content_row_2">

                      <label class="control-label">Address Line 1:</label>

                      <div class="slider_txtfield">

                        <input type="text" maxlength = "100" id="address1" name="address1" class="form-control" value="<?php echo @$_POST['address1'] ?>">

                      </div>

                      <?php echo form_error('address1','<p class="error">','</p>');?> </div>

                  </div>

                  <div class="form-group col-md-49">

                    <div class="slider_content_row_2">

                      <label class="control-label">Address Line 2:</label>

                      <div class="slider_txtfield">

                        <input type="text" maxlength = "100" name="address2" id="address2" class="form-control" value= "<?php echo @$_POST['address2'] ?>">

                      </div>

                      <?php echo form_error('address2','<p class="error">','</p>');?> </div>

                  </div>

                </div>

              </div>

              <div class="form-group col-md-33">

                <div class="slider_content_row_2">

                  <label class="control-label">City:</label>

                  <div class="slider_txtfield">

                    <input type="text" name="city" id="city" maxlength = "100" class="form-control" value="<?php echo @$_POST['city'] ?>">

                  </div>

                  <?php echo form_error('city','<p class="error">','</p>');?> </div>

              </div>

              <div class="form-group col-md-33">

                <div class="slider_content_row_2">

                  <label class="control-label">State:</label>

                  <div class="slider_txtfield">

                    <select class="form-control" name="state">

                      <?php foreach($States as $state) { ?>

                      <option value="<?php echo $state['state_code'];?>"<?php if(@$_POST['state'] == $state['state_code']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>

                      <?php } ?>

                    </select>

                  </div>

                </div>

              </div>

              <div class="form-group col-md-33">

                <div class="slider_content_row_2">

                  <label class="control-label">Zip:</label>

                  <div class="slider_txtfield">

                    <input type="text" class="form-control" name="zipcode" id="zipcode"  maxlength = "5" value="<?php echo @$_POST['zipcode'] ?>" >

                  </div>

                  <?php echo form_error('zipcode','<p class="error">','</p>');?> </div>

              </div>

              <div class="form-group col-md-33 cstmSelctgroup">

                <div class="slider_content_row_2">

                  <label class="control-label">Type:<span class="required">*</span></label>

                  <div class="slider_txtfield">

                    <select class="form-control" name="people_type[]" id="people_type" onchange="show_commission(this.value);" multiple>

                      <?php 

foreach($CompanyRole as $companyRole) { 

if($companyRole['ID']!=COMPANY_ROLE_OWNER) {

$selectedPeopleType = '';

if(isset($_POST['people_type']) && $_POST['people_type']!="" && $_POST['people_type']==$companyRole['ID']) {

$selectedPeopleType = 'selected="selected"';

}

echo '<option value="'.$companyRole['ID'].'" '.$selectedPeopleType.'>'.$companyRole['Name'].'</option>';

}

}

?>

                    </select>

                  </div>

                  <p style="margin:0;" class="error" id="people_type_error_message"></p>

                </div>

              </div>

              <div class="form-group col-md-33" id="InsuranceCompany" style="display:none;">

                <div class="slider_content_row_2">

                  <label class="control-label">Insurance Company: </label>

                  <div class="slider_txtfield">

                    <select id="insurance_company" name="insurance_company" class="form-control">

                      <?php 

foreach($InsuranceCompanies as $company){

echo '<option value="'.$company["ID"].'" >'.$company["Name"].'</option>';

} ?>

                    </select>

                  </div>

                  <div class="cstmAddPeople"> <a id="row_modal_1" href="#" class="open-AddDialog btn jobs_add_btn btn-primary btn-xs" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Add</a> </div>

                  <?php /*<a class='btn btn-action redbtn nomar' href="javascript:void(0)" onclick="new_company();"> Add Company</a>*/ ?>

                </div>

              </div>

              <div class="form-group col-md-33" id="Installer">

                <label class="control-label">Installer: </label>

                <div class=" col-md-100 text-left">

                  <input class='radio-margin' type='radio' name='installer' value='yes'>

                  Yes

                  <input class='radio-margin' type='radio' name='installer'  checked value='No'>

                  No </div>

              </div>

            </div>

            <!--end first col--> 

            <!--second col-->

            <div class="col-md-50"> 

              

              <!--start phone-->

              <div class="clearfix">

                <div class="greybg">

                  

                  <div class="">

                    <div id="err_ph" style="display:none;">Please enter Phone number</div>

                    <div class="form-group col-md-33">

                      <div class="slider_content_row_2">

                        <label class="control-label">Phone:</label>

                        <div class="slider_txtfield">

                          <input type="text" id="phone_number" name="phone_number" class="form-control" />

                        </div>

                      </div>

                    </div>

                    <div class="form-group col-md-33">

                      <div class="slider_content_row_2">

                        <label class="control-label">Type:</label>

                        <div class="slider_txtfield">

                          <select name="phone_type" id="phone_type" class="form-control">

                            <?php foreach($PhoneTypes as $type) { ?>

                            <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>

                            <?php } ?>

                          </select>

                          <input type="hidden" id="countnum" name="countnum" value="1">

                        </div>

                      </div>

                    </div>

                    <div class="form-group col-md-25 call-btns">

                      <input type="hidden" name="phoneID" id="phoneID">

                      <input type="button" id="submit_phone" class="btn btn-action greenbtn" value="Save Phone" onclick="temp_save()" >

                      <input type="button" id="cancel_phone" class="btn btn-action redbtn" value="Clear" >

                    </div>

                  </div>

                </div>
                <div id="msg"></div>
              </div>

              <!--end phone-->

              <div class="form-group col-md-33">

                <div class="slider_content_row_2">

                  <label class="control-label">Social Security Number: </label>

                  <div class="slider_txtfield">

                    <input type="text" name="social_security_num" id="social_security_num" class="form-control" value="<?php echo @$_POST['social_security_num'] ?>">

                  </div>

                  <?php echo form_error('social_security_num','<p class="error">','</p>');?> </div>

              </div>

              <div class="form-group col-md-33">

                <div class="slider_content_row_2">

                  <label class="control-label">Driver’s License Number: </label>

                  <div class="slider_txtfield">

                    <input type="text" name="driver_license_num" id="driver_license_num" maxlength = "20" class="form-control" value="<?php echo @$_POST['driver_license_num'] ?>">

                  </div>

                  <?php echo form_error('driver_license_num','<p class="error">','</p>');?> </div>

              </div>

              <div class="form-group col-md-100">

                <div class="slider_content_row_2">

                  <label class="control-label">Note:</label>

                  <div class="slider_txtfield">

                    <textarea class="form-control resizeNone" name="note"><?php echo @$_POST['note'] ?></textarea>

                  </div>

                </div>

              </div>

              

            </div>

            <!--end second col--> 
            <div class="row" id="commission_div"> </div>

          </div>

        </div>

        <hr>

        <div class="clearfix rowsep">&nbsp;</div>

        <div class="row">

        <div class="col-lg-100 text-center">

          <button class="btn smallbtn greenbtn btn-action" type="submit" onclick="return checkvalid();">Save</button>

          <button class="btn smallbtn redbtn btn-action" type="button" onclick="window.location.href='<?php echo base_url();?>people-management'">Cancel</button>

        </div>

      </form>

    </div>

  </div>

</div>

<!--Add People END/-->

<?php include 'company.php';?>

</div>

<div class="container text-center"> </div>

</div>

<?php /* ?>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/jquery-2.1.3.min.js"></script>


<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script> 
<?php */ ?>

<!-- <script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script> -->
<script type="text/javascript">

   $(document).ready(function() {

	   changesetting();

	   function  changesetting(){

		    if( $('#people_type :selected').length > 0){

			//build an array of selected values

			var selectedPersonRole = [];

			$('#people_type :selected').each(function(i, selected) {

				selectedPersonRole[$(selected).val()] = $(selected).text();

			});

			jQuery(document).ajaxStart(function () {

			//show ajax indicator

				ajaxindicatorstart('loading data.. please wait..');

			}).ajaxStop(function () {

			//hide ajax indicator

				ajaxindicatorstop();

			});

			//Loader End

			//post data to handler script. note the JSON.stringify call

			$.ajax({

				url: '<?php echo site_url('people/assign_person_role_commission');?>',

				data: {'PersonRole':selectedPersonRole},

				type: 'POST',

				success: function(data) {

					$("#commission_div").html(data);
					
					$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
					$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: '$'});

				}

			});

		}else {

			var nonselected = [];

				nonselected[0] = "0";

			$.ajax({

				url: '<?php echo site_url('people/assign_person_role_commission');?>',

				data: {'PersonRole':nonselected},

				type: 'POST',

				success: function(data) {
					
					$("#commission_div").html(data);
					$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
					$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: '$'});
					
				}

			});

		}

	   }

	   

    $('#people_type').multiselect({

		

		buttonText: function(options) {

    

		if (options.length == 0) {

          return 'None selected ';

        }

        else if (options.length > 1) {

          return options.length + ' selected ';

        }

        else {

          var selected = '';

          options.each(function() {

            selected += $(this).text() + ', ';

          });

          return selected.substr(0, selected.length -2) + ' ';

        }

      },	

	

		onChange: function(element, checked) {

			changesetting();

      }

    });
	
	$('#people_type option').each(function(element) {
		$(this).removeAttr('selected').prop('selected', false);
	});

$('#people_type').trigger('change');

  });



</script> 

