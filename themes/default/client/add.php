<?php include('clientJS.php');?>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>

<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css"/>

<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css"/>

<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>

<script type="text/javascript">

$(function(){        

$("#phone_number").mask("(999)-999-9999");        

});

$(function(){ 

$('#first_name').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('jobs/auto_complete_client');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   client_first_name: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {

					return {

						label: item.Name  ,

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

		if(event.keyCode == 13) {

			$("#first_name").val('');	

		}

		

		var item = ui.item.data( "item.autocomplete" );

		$("#first_name").focus();	

	}	

  });

  

  $('#last_name').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('jobs/auto_complete_client');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   client_last_name: request.term,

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

			$("#last_name").val('');	

		}

		var item = ui.item.data( "item.autocomplete" );

		$("#last_name").focus();	

	}

  });

  

    $('#email').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('jobs/auto_complete_client');?>',

  			dataType: "json",

  			method: 'post',

			data: {

			   client_email_address: request.term,

			},

			 success: function( data ) {

				 response( $.map( data, function( item ) {					



				 return {

						label: item.Email  ,

						value: item.Email ,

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

			$("#email").val('');	

		}

		var item = ui.item.data( "item.autocomplete" );

		$("#email").focus();	

	}

  });

  

  

  $('#address1').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('client/auto_complete_address');?>',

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

  			url : '<?php echo site_url('client/auto_complete_address');?>',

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

  

 /*  $('#city').autocomplete({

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

  			url : '<?php echo site_url('client/auto_complete_phone_number');?>',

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



</script>

<div id="add_clientpage" class="">

  <div class="container"> 

    <!--<div class="maintopbg vendorbg1">

<div class="zspacer mobile"></div>

<div class="ztitlesep bgblue col-md-31">

<h2>Client Management - <?php //echo $title; ?></h2>

</div>

<div class="clear invis"></div>

</div>-->

    <div class=""> 

      <!--Search Client-->

      <div class="col-md-100 col-md-offset-0 col-sm-offset-2">

        <hr>

        <?php

// echo validation_errors('<p class="error">');

// echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';

?>

        <form class="clientAddUserForm" name="addclient" id="addclient" method="post" action="<?php echo site_url('add-client');?>">

          <div class="">

            <h3 class="title">Client Details</h3>

            <p class="error help-hd">* Be carful not to enter in the same Client twice.  Use the dropdown list to avoid duplicates.</p>

            <div class="form-container">

              <div class="col-md-50 col-xs-100"> 

                <!--first col-->

                

                <div class="form-group col-md-33 col-xs-50">

                <div class="slider_content_row_2">

                  <label class="control-label">First Name: <span class="required">*</span></label>

                  <div class="slider_txtfield"><input type="text" name="first_name" id="first_name" maxlength = "100" class="form-control" value="<?php echo @$_POST['first_name'] ?>"></div>

                  <?php echo form_error('first_name','<p class="error">','</p>');?>

                  <div class="error" id="first_name_error" style="display:none"></div>

                  </div>

                </div>

                <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                  <label class="control-label">Last Name: <span class="required">*</span></label>

                  <div class="slider_txtfield"><input type="text" name="last_name" id="last_name" maxlength = "100" class="form-control" value="<?php echo @$_POST['last_name'] ?>"></div>

                  <?php echo form_error('last_name','<p class="error">','</p>');?>

                  <div class="error" id="last_name_error" style="display:none"></div>

                </div></div>

                <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                  <label class="control-label">Email: <span class="text-danger"></span></label>

                 <div class="slider_txtfield"> <input type="text" name="email" id="email" maxlength = "100" class="form-control" value="<?php echo @$_POST['email'] ?>"></div>

                  <?php echo form_error('email','<p class="error">','</p>');?> </div></div>

                <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                  <label class="control-label">Address Line 1:</label>

                 <div class="slider_txtfield"> <input type="text" maxlength = "100" id="address1" name="address1" class="form-control" value="<?php echo @$_POST['address1'] ?>"></div>

                  <?php echo form_error('address1','<p class="error">','</p>');?> </div></div>

                <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                  <label class="control-label">Address Line 2:</label>

                  <div class="slider_txtfield"><input type="text" maxlength = "100" id="address2" name="address2" class="form-control" value= "<?php echo @$_POST['address2'] ?>"></div>

                  <?php echo form_error('address2','<p class="error">','</p>');?> </div></div>

                <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                  <label class="control-label">City:</label>

                 <div class="slider_txtfield"> <input type="text" id="city" name="city" maxlength = "100" class="form-control" value="<?php echo @$_POST['city'] ?>"></div>

                  <?php echo form_error('city','<p class="error">','</p>');?> </div></div>

                <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                  <label class="control-label">State:</label>

                 <div class="slider_txtfield"> <select class="form-control" name="state">

                    <?php foreach($States as $state) { ?>

                    <option value="<?php echo $state['state_code'];?>"<?php if(@$_POST['state'] == $state['state_code']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>

                    <?php } ?>

                  </select></div>

                </div></div>

                <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                  <label class="control-label">Zip:</label>

                 <div class="slider_txtfield"> <input type="text" class="form-control" name="zipcode" id="zipcode" maxlength = "5" value="<?php echo @$_POST['zipcode'] ?>"  ></div>

                  <?php echo form_error('zipcode','<p class="error">','</p>');?> </div></div>

                <?php

					 if(check_privileges('create-client-job-status')==true){ ?>

                <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                  <label class="control-label">Job:</label>

                <div class="slider_txtfield">  <select class="form-control" name="JobStatus_ID" id="JobStatus_ID" >

                    <?php  foreach($JobStatus as $status) {

								 $selectedJobStatus = '';       

									if($this->input->post('JobStatus_ID') && $this->input->post('JobStatus_ID')==$status['JobStatusID']) 

									{

									$selectedJobStatus = 'selected="selected"';  

									}

								 ?>

                    <option value="<?php echo $status['JobStatusID'];?>" <?php echo $selectedJobStatus;?>><?php echo $status['JobStatusName'];?> </option>

                    <?php } ?>

                  </select></div>

                </div></div>

                <?php } ?>

              </div>

              <!--end-first-col-->

              <div class="col-md-50 col-xs-100"> 

                <!--second col--> 

                

                <!--start phone number-->

                <div class="">

                  <div class="greybg">

                    

                    <div class="">

                      <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                        <label class="control-label">Phone:</label>

                       <div class="slider_txtfield"> <input type="text" id="phone_number" name="phone_number" maxlength="15" class="form-control"></div>

                      </div></div>

                      <div class="form-group col-md-33 col-xs-50"><div class="slider_content_row_2">

                        <label class="control-label">Type:</label>

                        <div class="slider_txtfield"><select name="phone_type" id="phone_type" class="form-control">

                          <?php foreach($PhoneTypes as $type) { ?>

                          <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>

                          <?php } ?>

                        </select></div>

                        <input type="hidden" id="countnum" name="countnum" value="1">

                      </div></div>

                      <div class="form-group col-md-33 call-btns"><div class="slider_content_row_2">

                          <input type="hidden" name="phoneID" id="phoneID">

                          <input type="button" id="submit_phone" class="btn btn-action greenbtn" value="Save Phone" onclick="temp_save()" >

                          <input type="button" id="cancel_phone" class="btn btn-action redbtn" value="Clear" >

                      </div></div>

                      

                      <!--<div class="clas_colrmd col-md-100 PhoneNumberOuter text-left" id="phone_1"><div class="col-md-50 noteDetailsDisplay"><span>Posted by: Sam, 09/09/2015, 4:35 AM564-6456</span> <p>Lorem ipsum dolor sit amet</p></div><div class="col-md-30"></div><div class="col-md-20 PhoneNumber"><a class="btn btn-info btn-xs" onclick="edit_phone(1)" href="javascript:void(0)" id="edit_1">Edit</a> <a onclick="remove_rec(1)" href="javascript:void(0)" class="btn btn-danger btn-xs" id="delphone_1">Delete</a></div></div> 

							

							<div class="clas_colrmd col-md-100 PhoneNumberOuter text-left" id="phone_1"><div class="col-md-50 noteDetailsDisplay"><span>Posted by: Sam, 09/09/2015, 4:35 AM564-6456</span> <p>Lorem ipsum dolor sit amet</p></div><div class="col-md-30"></div><div class="col-md-20 PhoneNumber"><a class="btn btn-info btn-xs" onclick="edit_phone(1)" href="javascript:void(0)" id="edit_1">Edit</a> <a onclick="remove_rec(1)" href="javascript:void(0)" class="btn btn-danger btn-xs" id="delphone_1">Delete</a></div></div> --> 

                      

                    </div>

                  </div>
                  <div id="msg"></div>
                  <div class="form-group col-md-100 text-field-height"><div class="slider_content_row_2">

                        <label class="control-label">Note:</label>

                       <div class="slider_txtfield"> <textarea class="form-control resizeNone" name="note"><?php echo @$_POST['note'] ?></textarea></div>

                      </div></div>
                </div>

                <!--end phone number--> 

                

              </div>

              <!--end second col--> 

            </div>

          </div>
          <!--<div class="clear rowsep"></div>-->
          <div class="row">

          <div class="col-lg-100 text-center col-xs-100">

              <button class="btn btn-action smallbtn greenbtn" type="submit" onclick="return checkvalid();">Save Client</button>

              <button class="btn btn-action smallbtn redbtn" type="button" onclick="window.location.href='<?php echo base_url();?>client/index'">Cancel</button>

            </div>

            <div class="top-margin">

                <div class="clear"></div>

            </div>

            

          </div>

        </form>

      </div>

      <!--Search Client END/--> 

    </div>

    <div class="container text-center"> </div>

  </div>

</div>

