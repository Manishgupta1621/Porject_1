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

  

  $('#city').autocomplete({

		source: function( request, response ) {

  		$.ajax({

  			url : '<?php echo site_url('client/auto_complete_address');?>',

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

  });

  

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



<div id="add_clientpage">

  <div class="editVndrCstm">

    <div class="container"> 

      <!--Search Client-->

      <div class="col-md-100 col-md-offset-0 col-sm-offset-2">

        <hr>

        <?php

echo validation_errors('<p class="error">');

echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';

?>

        <form class="clientEditUserForm" name="form1" method="post" action="<?php echo base_url();?>edit-client/<?php echo $clientDetails[0]['ClientID'] ?>">
		<div class="form_inner_client">
          <input type="hidden" name="addressID" value="<?php echo $clientDetails[0]['addressID'] ?>">

          <input type="hidden" id="ClientID" name="ClientID" value="<?php echo $clientDetails[0]['ClientID'] ?>">

          <h3 class="title"><?php echo $title; ?></h3>

          <p class="error help-hd">* Be carful not to enter in the same Client twice.  Use the dropdown list to avoid duplicates.</p>

          <div class="form-container">

            <div class="col-md-50 col-xs-100"> 

              <!--first col-->

              

              <div class="form-group col-md-33 col-xs-50">

                <div class="slider_content_row_2">

                  <label class="control-label">First Name: <span class="required">*</span></label>

                  <div class="slider_txtfield">

                    <input type="text" name="first_name" id="first_name" class="form-control" value="<?php echo $clientDetails[0]['FirstName'] ?>">

                  </div>

                  <div class="error" id="first_name_error" style="display:none"></div>

                </div>

              </div>

              <div class="form-group col-md-33 col-xs-50">

                <div class="slider_content_row_2">

                  <label class="control-label">Last Name: <span class="required">*</span></label>

                  <div class="slider_txtfield">

                    <input type="text" name="last_name" id="last_name" class="form-control" value="<?php echo $clientDetails[0]['LastName'] ?>">

                  </div>

                  <div class="error" id="last_name_error" style="display:none"></div>

                </div>

              </div>

              <div class="form-group col-md-33 col-xs-50">

                <div class="slider_content_row_2">

                  <label class="control-label">Email: <span class="text-danger"></span></label>

                  <div class="slider_txtfield">

                    <input type="text" name="email" id="email" class="form-control" value="<?php echo $clientDetails[0]['Email'] ?>">

                  </div>

                </div>

              </div>

              <div class="form-group col-md-33 col-xs-50">

                <div class="slider_content_row_2">

                  <label class="control-label">Address Line 1:</label>

                  <div class="slider_txtfield">

                    <input type="text" name="address1" id="address1" maxlength = "100" class="form-control" value="<?php echo $clientDetails[0]['AddressLine1'] ?>">

                  </div>

                </div>

              </div>

              <div class="form-group col-md-33 col-xs-50">

                <div class="slider_content_row_2">

                  <label class="control-label">Address Line 2:</label>

                  <div class="slider_txtfield">

                    <input type="text" name="address2" id="address2" maxlength = "100" class="form-control" value= "<?php echo $clientDetails[0]['AddressLine2'] ?>">

                  </div>

                </div>

              </div>

              <div class="form-group col-md-33 col-xs-50">

                <div class="slider_content_row_2">

                  <label class="control-label">City:</label>

                  <div class="slider_txtfield">

                    <input type="text" name="city" class="form-control" maxlength = "100" value="<?php echo $clientDetails[0]['City'] ?>">

                  </div>

                </div>

              </div>

              <div class="form-group col-md-33 col-xs-50">

                <div class="slider_content_row_2">

                  <label class="control-label">State:</label>

                  <div class="slider_txtfield">

                    <select class="form-control" name="state">

                      <?php foreach($States as $state) { ?>

                      <!--<option>Texas</option>-->

                      <option value="<?php echo $state['state_code'];?>"<?php if($state['state_code'] == $clientDetails[0]['State'] ){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>

                      <?php } ?>

                    </select>

                  </div>

                </div>

              </div>

              <div class="form-group col-md-33 col-xs-50">

                <div class="slider_content_row_2">

                  <label class="control-label">Zip:</label>

                  <div class="slider_txtfield">

                    <input type="text" maxlength = "5" class="form-control" id="zipcode" value="<?php echo $clientDetails[0]['Zip'] ?>" name="zipcode">

                  </div>

                </div>

              </div>

            </div>

            <!--End first col--> 

            <!--End second col-->

            <div class="col-md-50 col-xs-100"> 

              

              <!--start phone number-->

              <div class="form-group col-md-100">

                <div class="greybg">

                  <div class="clearfix">

                    <input type= "hidden" name="isdeleted" value="" id='is_deleted'>

                    <div class="form-group col-md-33 col-xs-100 clearfix">

                      <div class="slider_content_row_2">

                        <label class="control-label">Phone:</label>

                        <div class="slider_txtfield">

                          <input type="text" id="phone_number" name="phone_number" class="form-control">

                        </div>

                      </div>

                    </div>

                    <div class="form-group col-md-33 col-xs-50 clearfix">

                      <div class="slider_content_row_2">

                        <label class="control-label">Type:</label>

                        <div class="slider_txtfield">

                          <select name="phone_type" id="phone_type" class="form-control">

                            <?php foreach($PhoneTypes as $type) { ?>

                            <option value="<?php echo $type['Name'];?>"><?php echo $type['Name'];?></option>

                            <?php } ?>

                          </select>

                        </div>

                        <input type="hidden" id="countnum" name="countnum" value="<?php echo isset($countnum)?$countnum:1; ?>">

                      </div>

                    </div>

                    <div class="form-group col-md-33 call-btns"> 

                        <input type="hidden" name="phoneID" id="phoneID">

                        <input type="button" id="submit_phone" class="btn btn-action greenbtn" value="Save Phone" onclick="temp_save()" >

                        <input type="button" id="cancel_phone" class="btn btn-action redbtn" value="Cancel" >

                    </div>

                  </div>

                </div>
                <div id="msg">

                      <?php

if(!empty($clientPhoneDetails[0]['phoneID'])){

$i=1;

$countnum='';

 foreach($clientPhoneDetails as $phone_num){



// echo '<pre>';print_r($phone_num);

?>

                      <div id="phone_<?php echo $i ?>" class="clas_colrmd col-md-100 PhoneNumberOuter ">

                        <input type="hidden" id="phoneid<?php echo $i ?>" name="phoneid[<?php echo $i ?>]" value="<?php echo $phone_num['phoneID'] ?>">

                        <div class=" col-md-50 PhoneNumber">

                          <input type="hidden" id="areacode<?php echo $i ?>" name="areacode[<?php echo $i ?>]" value="<?php echo $phone_num['AreaCode'] ?>">

                          (<?php echo $phone_num['AreaCode'] ?>)-

                          <input type="hidden" id="phonenumber<?php echo $i ?>" name="phonenumber[<?php echo $i ?>]" value="<?php echo $phone_num['Number'] ?>">

                          <?php echo $phone_num['Number'] ?></div>

                        <div class="col-md-30 PhoneNumber">

                          <input type="hidden" id="phonetype<?php echo $i ?>" name="phonetype[<?php echo $i ?>]" value="<?php echo $phone_num['PhoneType'] ?>">

                          <?php echo $phone_num['PhoneType'] ?></div>

                        <div class=" col-md-20 PhoneNumber text-right"><a class="fa fa-edit table_ico yellow_ico" href="javascript:void(0)" onclick="edit_phone(<?php echo $i ?>)"></a> <a id="delphone_<?php echo $i ?>" class="fa fa-close table_ico red_ico" href="javascript:void(0)" onclick="remove_rec(<?php echo $i ?>)"></a></div>

                      </div>

                      <?php 

$countnum = $i; 

$i++; } $countnum = $countnum+1; }                  

?>

                    </div>

           

                <div class="col-md-100 col-xs-100">

                  <div class="slider_content_row_2">

                    <label class="control-label">Note:</label>

                    <div class="slider_txtfield">

                      <textarea class="form-control resizeNone" name="note"><?php echo $clientDetails[0]['Note'] ?></textarea>

                    </div>

                  </div>

                </div>

              </div>

            </div>

            <!-- End second col--> 

          </div>
</div>
         
        
          <div class="col-lg-100 text-center col-xs-100">

            <button class="btn btn-action smallbtn greenbtn" type="submit"  onclick="return checkvalid();">Save Client</button>

            <button class="btn btn-action smallbtn redbtn" type="button" onclick="window.location.href='<?php echo base_url();?>client/index'">Cancel</button>

          </div>

        </form>

      </div>

    </div>

    <!--Search Client END/-->

    <div class="container text-center">&nbsp;</div>

  </div>

</div>

