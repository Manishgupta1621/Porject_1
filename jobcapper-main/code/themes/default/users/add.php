<?php //pr($_POST);?>
<?php include('peopleJS.php'); ?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.css"/>
<link rel="stylesheet" type="text/css" href="<?php echo SITE_THEME;?>default/assets/css/jquery-ui.min.css"/>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui.min.js"></script>
<script type="text/javascript">

$(function(){ 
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
});


</script>

<script>
function GiveKey(to_user_id){
			
				$.ajax({
					type: "POST",
					url:  "<?php echo site_url('cards/givekeypermission');?>",
					data: {from_user_id : <?php echo $this->session->userdata('user_id');?>,to_user_id:to_user_id},	
					success: function(resp){
					
						$('#myModal_1').html(resp).modal();	
						$('.modal-dialog').css('width', '1000px');
					}	
				});
				$('.iconcard_give_key').show();

	}
	
</script>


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


<div id="add_venderpage" class="heavy_space_small_device">
  <div class="container">
    <div class="col-md-48 col-sm-48 col-xs-100 top-margin">
      <h3 class="subtitle">Invite user to your company</h3>
      <div class="white_sec">
        <form name="addPeople" id="addPeople" method="post"  class="small_row_release">
          <div class="row">
            
			
			<div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">First Name: <span class="text-danger">*</span></label>
              <div class="slider_txtfield">
                <input type="text" name="first_name" id="first_name" maxlength = "100" class="form-control" value="<?php if($this->input->post('first_name')) { echo  $this->input->post('first_name'); }else { echo $userFirstName; } ?>">
                <?php echo form_error('first_name','<p class="error">','</p>');?></div>
                </div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">Last Name: <span class="text-danger">*</span></label>
              <div class="slider_txtfield">
                <input type="text" name="last_name" id="last_name" maxlength = "100" class="form-control" value="<?php if($this->input->post('last_name')) { echo  $this->input->post('last_name'); }else { echo $userLastName; } ?>">
                <?php echo form_error('last_name','<p class="error">','</p>');?></div>
                </div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">Username: <span class="text-danger">*</span></label>
              <div class="slider_txtfield">
                <input type="text" name="username" id="username" maxlength = "100" class="form-control" value="<?php echo @$_POST['username'] ?>">
                <?php echo form_error('username','<p class="error">','</p>');?></div>
                </div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">Email Address: <span class="text-danger">*</span></label>
              <div class="slider_txtfield">
                <input type="text" name="useremail" id="useremail" maxlength = "100" class="form-control" value="<?php echo @$_POST['useremail'] ?>">
                <?php echo form_error('useremail','<p class="error">','</p>');?></div>
                </div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">Password: <span class="text-danger">*</span></label>
              <div class="slider_txtfield">
                <input type="password" name="password" id="password" maxlength = "100" class="form-control" >
                <?php echo form_error('password','<p class="error">','</p>');?></div>
                </div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">Company: <span class="text-danger">*</span></label>
              <div class="slider_txtfield">
                <select class="form-control" name="CompanyID">
                  <?php foreach($companyList as $list) {


										$selectedList = '';


										if(($this->input->post('company') && $this->input->post('company')==$list['ID']) || $getCompanyUser[0]['CompanyID']==$list['ID']) {


											$selectedList = 'selected="selected"';


										}


										?>
                  <option value="<?php echo $list['ID'];?>" <?php echo $selectedList;?>><?php echo $list['Name'];?></option>
                  <?php } ?>
                </select>
              </div>
              </div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">Companty Role:<span class="text-danger">*</span></label>
              <div class="slider_txtfield text-left"><?php //echo getCompanyRoleName($companyRoleID);
			 // echo $companyRoleID;
			 //getCompanyRolePermission
			  ?>
			  
				<select class="form-control" name="CompanyRoleID"  id="CompanyRoleID" onchange="GiveKey(this.value)" >
                <!--<option value="">Select Company Role</option>-->
                <?php foreach($CompanyRoleList as $cmrole) {
                              $selectedCat = '';
                              if($companyRoleID==$cmrole['ID']) {	
								$selectedCat = 'selected';
                              }
                              ?>
                <option value="<?php echo $cmrole['ID'];?>" <?php echo $selectedCat;?>><?php echo $cmrole['Label'];?></option>
                <?php } ?>
              </select>
			  
              </div>
              </div>
            </div>
            <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">User Role: <span class="text-danger">*</span></label>
              <div class="slider_txtfield">FREE ACCOUNT
			  
			  <input type="hidden" name="user_role_id" id="user_role_id" value="3">
               <?php /* <select class="form-control" name="user_role_id">
                  <?php 
				  foreach($user_role as $role) {
					if($role['ID']!=USER_ROLE_ADMINISTRATOR && $role['ID']!=USER_ROLE_CONTENT_ADMIN ) {
						$selectedRole = '';
						if(($this->input->post('user_role_id') && $this->input->post('user_role_id')==$role['ID']) || $UserDetail[0]['UserRoleID']==$role['ID']) {
						$selectedRole = 'selected="selected"';
					}
					?>
                  <option value="<?php echo $role['ID'];?>" <?php echo $selectedRole;?>><?php echo $role['Name'];?></option>
                  <?php } } ?>
                </select> */?>
                <?php echo form_error('user_role_id','<p class="error">','</p>');?> </div>
                </div>
            </div>
			
			<div class="col-md-100 col-sm-100 col-xs-100"> 
              <!--start phone-->
              <div class="clearfix">
                <div class="greybg">                 

                  <div class="">

                    <div id="err_ph" style="display:none;">Please enter Phone number</div>

                    <div class="form-group col-md-33 col-sm-50 col-xs-100">

                      <div class="slider_content_row_2">

                        <label class="full_label">Phone:</label>

                        <div class="slider_txtfield">

                          <input type="text" id="phone_number" name="phone_number" class="form-control" />

                        </div>

                      </div>

                    </div>

                    <div class="form-group col-md-33 col-sm-50 col-xs-100">

                      <div class="slider_content_row_2">

                        <label class="full_label">Type:</label>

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

                    <div class="form-group col-md-25 col-sm-100 col-xs-100 call-btns">

                      <input type="hidden" name="phoneID" id="phoneID">

                      <input type="button" id="submit_phone" class="btn btn-action greenbtn" value="Save Phone" onclick="temp_save()" >

                      <input type="button" id="cancel_phone" class="btn btn-action redbtn" value="Clear" >

                    </div>

                  </div>

                </div>
                <div id="msg"></div>
              </div>

              <!--end phone-->

              

              
             

              

            </div>
			
			
			
			
            
            <div class="clear"></div>
            <div class="col-md-100 top-margin text-right">
              <input type="button" value="Cancel" class="btn redbtn" />
              <input type="submit" value="Save" class="btn greenbtn"  >
            </div>
          </div>
        </form>
        
        <div class="clear"></div>
      </div>
    </div>
    <div class="col-md-48 col-md-offset-2 col-sm-48 col-sm-offset-2 col-xs-100 col-xs-offset-0 top-margin">
      <h3 class="subtitle">Invite Contacts to Job Capper</h3>
      <div class="white_sec">
        <form class="small_row_release" method="post">
          <div class="row">
          <div class="col-md-100"><p class="regular_font text-left">You can add multiple email ID by using "comma" after email ID</p></div>
            <div class="col-md-100 top-margin">
              <label class="full_label">Email IDs: <span class="text-danger"></span></label>
              <div>
                <textarea id="hero-demo" name="hero-demo"></textarea>
              </div>
            </div>
            <div class="clear"></div>
            <div class="col-md-100 top-margin text-right">
              <input type="submit" value="Cancel" class="btn redbtn" />
              <input type="submit" value="Save" class="btn greenbtn" />
            </div>
          </div>
        </form>
        <div class="clear"></div>
      </div>
    </div>
  </div>
</div>
<!--div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>-->