<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskMoney.js" type="text/javascript"></script>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){
$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
$(".curMask").maskMoney({thousands:'', decimal:'.', allowZero:true, prefix: '$'});
});

</script>

<div id="add_venderpage">
  <div class="container">
    <div class="col-md-100">
    <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
	<div id="company_role_error_message"></div>
    <?php echo validation_errors('<p class="error">');
  echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>'; ?>
    <form name="form1" method="post" action="<?php echo base_url();?>administration/edit-user/<?php echo $UserDetail[0]['ID'] ?>" class="edit_user">
      <input type="hidden" name="PersonID" value="<?php echo $UserDetail[0]['PersonID'] ?>">
      <input type="hidden" name="User_ID" id="User_ID" value="<?php echo $UserDetail[0]['ID'] ?>">
      <div class="row">
        <h3 class="title">User Management - <?php echo $title; ?></h3>
        <div class="col-md-100">
          <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">First Name: <span class="text-danger">*</span></label>
              <div class="">
                <div class="slider_txtfield">
                  <input type="text" name="first_name" id="first_name" class="form-control"
									value="<?php echo $UserDetail[0]['FirstName'] ?>">
                </div>
              </div>
            </div>
          </div>
          <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">Last Name: <span class="text-danger">*</span></label>
              <div class="">
                <div class="slider_txtfield">
                  <input type="text" name="last_name" id="last_name" class="form-control" value="<?php echo $UserDetail[0]['LastName'] ?>">
                </div>
              </div>
            </div>
          </div>
          <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">User Name: <span class="text-danger">*</span></label>
              <div class="">
                <div class="slider_txtfield">
                  <input type="text" name="username" id="username" class="form-control" value="<?php echo $UserDetail[0]['Username'] ?>">
                </div>
              </div>
            </div>
          </div>
          <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">Email Address: <span class="text-danger">*</span></label>
              <div class="">
                <div class="slider_txtfield">
                  <input type="text" name="useremail" id="useremail" class="form-control" value="<?php echo $UserDetail[0]['UserEmail'] ?>">
                </div>
              </div>
            </div>
          </div>
          <?php /*<div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">Location: <span class="text-danger">*</span></label>
              <div class="">
                <div class="slider_txtfield">
                  <select class="form-control" name="company">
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
          </div>*/?>
		   <input type="hidden"  name="company" value="<?php echo $this->session->userdata('CompanyID');?>">
		  <?php 
		  if($this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID')==USER_ROLE_CONTENT_ADMIN ){
		  ?>
          <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label">User Type: <span class="text-danger">*</span></label>
              <div class="">
                <div class="slider_txtfield">
                  <select class="form-control" name="user_role_id">
                    <?php 
					foreach($user_role as $role) {
					$selectedRole = '';
					 if($role['ID']!=USER_ROLE_ADMINISTRATOR && $role['ID']!=USER_ROLE_CONTENT_ADMIN) {

						if(($this->input->post('user_role_id') && $this->input->post('user_role_id')==$role['ID']) || $UserDetail[0]['UserRoleID']==$role['ID']) {
							$selectedRole = 'selected="selected"';

						}

										?>
                    <option value="<?php echo $role['ID'];?>" <?php echo $selectedRole;?>><?php echo $role['Name'];?></option>
                    <?php } } ?>
                  </select>
                </div>
              </div>
            </div>
          </div>
		  <?php
		  }
		  ?>
          <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
            <div class="slider_content_row_2">
              <label class="full_label"> Company Role: <span class="text-danger">*</span> </label>
              <div class="full_btn_grps">
                <div class="slider_txtfield">
                  <select class="form-control" name="company_role[]" id="company_role" multiple>
                    <?php 
									foreach($CompanyRoleList as $cmrole) {
										$selectedPeopleType = '';
foreach($get_person_role as $AssignPersonRole){	
	if($cmrole['ID']==$AssignPersonRole['CompanyRoleID']){
		$selectedPeopleType = 'selected="selected"';
	}

}
											?>
                    <option value="<?php echo $cmrole['ID'];?>" <?php echo $selectedPeopleType;?>><?php echo $cmrole['Name'];?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-100"></div>
      </div>
      <div class="row" id="commission_div" >
        <?php 
	if(isset($get_person_role) && is_array($get_person_role) && count($get_person_role)>0) { 
		if(isset($get_person_role['0']) && $get_person_role['0']['CompanyRoleID']==1 ){
?>
        <div class="col-md-40 zsecondsection margin-top-40">
          <h3 class="title">Commission Options</h3>
          <div class="assignRoleMain clearfix">
            <div class="col-md-100 col-sm-100 col-xs-100 assignMrgnTop">
              <?php 
		//pr($SelectedPersonRole);
		if(isset($get_person_role) && is_array($get_person_role) && count($get_person_role)>0) { 
		foreach($get_person_role as $person_role){
			if($person_role['CompanyRoleID']!="") {
				$person_role_key = $person_role['CompanyRoleID'];
				if($person_role_key==1){
		?>
              <h3><?php echo $person_role['CompanyRoleLabel'];?></h3>
              <div class="assignOuter">
                <label class="labelCommsion fleft"> Commission on Profit </label>
                <div class="dataCommsion fleft small_row_release">
                  <div class="row">
                    <div class="col-md-50 col-sm-50 col-xs-49">
                      <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                      <input type="text" name="CommissionOnProfit[<?php echo $person_role_key;?>]" value="<?php if($person_role['CommissionOnProfit']!=""){ echo $person_role['CommissionOnProfit'];} else { echo $PeoplePaymentSettingData['CommissionOnProfit']; } ?> %"  class="perMask form-control" />
                    </div>
                    <div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0">
                      <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                      <input type="text" name="FlatCommOnProfit[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatCommOnProfit']!=""){ echo $person_role['FlatCommOnProfit'];} else { echo $PeoplePaymentSettingData['FlatCommOnProfit']; } ?>"  class="form-control curMask" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="assignOuter">
                <label class="labelCommsion fleft"> Commission on Gross </label>
                <div class="dataCommsion fleft small_row_release">
                  <div class="row">
                    <div class="col-md-50 col-sm-50 col-xs-49">
                      <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                      <input type="text" name="CommissionOnGross[<?php echo $person_role_key;?>]"value="<?php if($person_role['CommissionOnGross']!=""){ echo $person_role['CommissionOnGross'];} else { echo $PeoplePaymentSettingData['CommissionOnGross']; } ?> %"  class="perMask form-control" />
                      <input type="hidden" name="ManagementFee[<?php echo $person_role_key;?>]"value="0.00"  class="perMask">
                    </div>
                    <div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0">
                      <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                      <input type="text" name="FlatCommOnGross[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatCommOnGross']!=""){ echo $person_role['FlatCommOnGross'];} else { echo $PeoplePaymentSettingData['FlatCommOnGross']; } ?>"  class="form-control curMask" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="assignOuter">
                <label class="labelCommsion fleft"> Company Overhead </label>
                <div class="dataCommsion fleft small_row_release">
                  <div class="row">
                    <div class="col-md-50 col-sm-50 col-xs-49">
                      <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                      <input type="text" name="OverheadCosts[<?php echo $person_role_key;?>]"value="<?php if($person_role['OverheadCosts']!=""){ echo $person_role['OverheadCosts'];} else { echo $PeoplePaymentSettingData['OverheadCosts']; } ?> %"  class="perMask form-control">
                    </div>
                    <div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0">
                      <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                      <input type="text" name="FlatOverheadCosts[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatOverheadCosts']!=""){ echo $person_role['FlatOverheadCosts'];} else { echo $PeoplePaymentSettingData['FlatOverheadCosts']; } ?>"  class="form-control curMask" />
                    </div>
                  </div>
                </div>
              </div>
              <?php /*<div class="inputInner">
				<input type="text" name="ManagementFee[<?php echo $person_role_key;?>]"value="<?php if($person_role['ManagementFee']!=""){ echo $person_role['ManagementFee'];} else { echo $PeoplePaymentSettingData['ManagementFee']; } ?> %"  class="perMask">
			</div>*/ ?>
              <div class="assignOuter">
                <label class="labelCommsion fleft"> Draw On Client Payments </label>
                <div class="dataCommsion fleft small_row_release">
                  <div class="row">
                    <div class="col-md-50 col-sm-50 col-xs-49">
                      <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                      <input type="text" name="DrawOnClientPayments[<?php echo $person_role_key;?>]" value="<?php if($person_role['DrawOnClientPayments']!=""){ echo $person_role['DrawOnClientPayments'];} else { echo $PeoplePaymentSettingData['DrawOnClientPayments']; } ?> %"  class="perMask form-control">
                    </div>
                    <div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-00">
                      <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                      <input type="text" name="FlatDrawOnClientPayments[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatDrawOnClientPayments']!=""){ echo $person_role['FlatDrawOnClientPayments'];} else { echo $PeoplePaymentSettingData['FlatDrawOnClientPayments']; } ?>"  class="form-control curMask" />
                    </div>
                  </div>
                </div>
              </div>
              <div class="assignOuter">
                <label class="labelCommsion fleft"> Draw On ContractAmount </label>
                <div class="dataCommsion fleft small_row_release">
                  <div class="row">
                    <div class="col-md-50 col-sm-50 col-xs-49">
                      <label class="fleft col-md-100 small_label"><strong>Percentage: </strong></label>
                      <input type="text" name="DrawOnContractAmount[<?php echo $person_role_key;?>]" value="<?php if($person_role['DrawOnContractAmount']!=""){ echo $person_role['DrawOnContractAmount'];} else { echo $PeoplePaymentSettingData['DrawOnContractAmount']; } ?> %"  class="perMask form-control">
                    </div>
                    <div class="col-md-50 col-sm-50 col-xs-49 col-xs-offset-2 col-sm-offset-0">
                      <label class="fleft col-md-100 small_label"><strong>Flat: </strong></label>
                      <input type="text" name="FlatDrawOnContractAmount[<?php echo $person_role_key;?>]" value="$<?php if($person_role['FlatDrawOnContractAmount']!=""){ echo $person_role['FlatDrawOnContractAmount'];} else { echo $PeoplePaymentSettingData['FlatDrawOnContractAmount']; } ?>"  class="form-control curMask" />
                    </div>
                  </div>
                </div>
              </div>
              <?php }  } } } ?>
            </div>
          </div>
        </div>
      </div>
      <?php } } ?>
      </div>
      <hr>
      <div class="row">
        <div class="col-md-100">
          <button class="btn btn-action greenbtn" type="submit"  onclick="return checkvalid();">Save</button>
          <button class="btn btn-action redbtn" type="button" onclick="window.location.href='<?php echo base_url();?>administration/user-management'">Cancel</button>
          &nbsp;&nbsp;
          <button class="btn btn-action blackbtn" type="button" onclick="window.location.href='<?php echo base_url();?>administration/user-management/reset-password/<?php echo $UserDetail[0]['ID'];?>'">Reset Password</button>
        </div>
      </div>
    </form>
  </div>
</div>
<div class="container text-center"> </div>
</div>
<?php /*<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/jquery-2.1.3.min.js"></script>*/?>
<!-- <script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script> -->
<!-- <link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css"> -->
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/dist/js/bootstrap-multiselect.js"></script> 
<script type="text/javascript">
   $(document).ready(function() {
    $('#company_role').multiselect({
		onChange: function(element, checked) {
			if( $('#company_role :selected').length > 0){
			//build an array of selected values
			var selectedPersonRole = [];
			$('#company_role :selected').each(function(i, selected) {
				selectedPersonRole[$(selected).val()] = $(selected).text();
			});
			//Loader End
			//post data to handler script. note the JSON.stringify call
			$.ajax({
				url: '<?php echo site_url('people/assign_person_role_commission');?>',
				data: {'PersonRole':selectedPersonRole},
				type: 'POST',
			success: function(data) {
				
					$("#commission_div").html(data);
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
				}
			});
		}
      }
    });
  });

  function checkvalid(){
var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
var first_name = $('#first_name').val();
var last_name = $('#last_name').val();
var username = $('#username').val();
var emailaddress = $('#useremail').val();
var User_ID = $('#User_ID').val();
	if (typeof User_ID === "undefined") {
    	 User_ID = '';
	}
error = false;
if(first_name == ''){
	$('#first_name').css('border-color','red');
	error = true;
}
if(last_name == ''){
	$('#last_name').css('border-color','red');
	error = true;
}
if(username == ''){
	$('#username').css('border-color','red');
	error = true;
}
if(emailaddress == ''){
$('#useremail').css('border-color','red');
error = true;
}else {
var checkUserEmail = checkEmailAddress(emailaddress,User_ID);

if(checkUserEmail == false){
				error = false;
			}else{
				$('#useremail').css('border-color','');
			}
}
var company_role_error = true;
$('#company_role :selected').each(function(i, selected) {
		if($(selected).val()!=""){
			company_role_error = false;
		}
	
});
if(company_role_error == true){ 
$('#company_role_error_message').html('please select at least one company role');
$( "#company_role" ).focus();
error = true;
return false;
}else{
$('#company_role').css('border-color','');
}
	if(username == ''){
		 $('#username').css('border-color','red');
		 $( "#username" ).focus();
		error = true;
	}else{
			var check = checkUsername(username,User_ID);
			if(check == false){
				error = true;
			}else{
				$('#username').css('border-color','');
			}
	}
	if (emailaddress!='' && !filter.test(emailaddress)) {
       $('#useremail').css('border-color','red');
	   alert('please enter E-mail');
      error = true;
    }

if(error==true){
	return false;


	}

}

function checkUsername(username,user_id){
		var response = true;	
		$.ajax({
         		type: "POST",
         		url:  "<?php echo site_url('users/uniqueUsername');?>",
         		data: {username : username,user_id:user_id},
         		async: false,
         		dataType: "json",					
         		success: function(data){
         			if(data == true){
         				$('#username').css('border-color','red');
						$( "#username" ).focus();
						$("#user_name_error").text('The Username field must contain a unique value.');
						$("#user_name_error").show();
						response = false;
					}
        		}
          	});


		return response ; 
}
function checkEmailAddress(emailaddress,user_id){
		var response = true;	
		$.ajax({
         		type: "POST",
         		url:  "<?php echo site_url('users/uniqueUserEmail');?>",
         		data: {emailaddress : emailaddress,user_id:user_id},
         		async: false,
         		dataType: "json",					
         		success: function(data){
         			if(data == true){
         				$('#useremail').css('border-color','red');
						$( "#useremail" ).focus();
						$("#user_email_error").text('Email Address is already exists.');
						$("#user_email_error").show();
						response = false;
					}
        		}
          	});
		return response ; 
}
</script>