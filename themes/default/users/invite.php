<?php //pr($_POST);?>

<div id="add_venderpage">
  <div class="container">
    <div class="col-md-100">
      <form name="addvendor" id="addvendor" method="post" action="<?php echo site_url('administration/add-user');?>">
        <div class="row">
          <h3 class="title">User Management - <?php echo $title; ?></h3>
          <div class="col-md-100">
            <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
              <label class="full_label">First Name: <span class="text-danger">*</span></label>
              <div>
                <input type="text" name="first_name" id="first_name" maxlength = "100" class="form-control" value="<?php echo @$_POST['first_name'] ?>">
                <?php echo form_error('first_name','<p class="error">','</p>');?></div>
            </div>
            <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
              <label class="full_label">Last Name: <span class="text-danger">*</span></label>
              <div>
                <input type="text" name="last_name" id="last_name" maxlength = "100" class="form-control" value="<?php echo @$_POST['last_name'] ?>">
                <?php echo form_error('last_name','<p class="error">','</p>');?></div>
            </div>
            <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
              <label class="full_label">Username: <span class="text-danger">*</span></label>
              <div>
                <input type="text" name="username" id="username" maxlength = "100" class="form-control" value="<?php echo @$_POST['username'] ?>">
                <?php echo form_error('username','<p class="error">','</p>');?>
                <p  id="user_name_error" class="error"></p>
              </div>
            </div>
            <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
              <label class="full_label">Email Address: <span class="text-danger">*</span></label>
              <div>
                <input type="text" name="useremail" id="useremail" maxlength = "100" class="form-control" value="<?php echo @$_POST['useremail'] ?>">
                <?php echo form_error('useremail','<p class="error">','</p>');?>
                <p  id="user_email_error" class="error"></p>
              </div>
            </div>
            <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
              <label class="full_label">Company Role: <span class="text-danger">*</span></label>
              <div class="full_btn_grps">
                <select class="form-control" name="company_role[]" id="company_role" multiple>
                  <?php foreach($CompanyRoleList as $cmrole) {
                              $selectedCat = '';
                              if($this->input->post('company_role') && $this->input->post('company_role')==$cmrole['ID']) {	
								$selectedCat = 'selected="selected"';
                              }
                              ?>
                  <option value="<?php echo $cmrole['ID'];?>" <?php echo $selectedCat;?>><?php echo $cmrole['Label'];?></option>
                  <?php } ?>
                </select>
                <p id="company_role_error_message" class="error"></p>
              </div>
            </div>
            <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
              <label class="full_label">Password: <span class="text-danger">*</span></label>
              <div>
                <input type="password" name="password" id="password" maxlength = "100" class="form-control" >
                <?php echo form_error('password','<p class="error">','</p>');?>
                <p id="password_error" class="error"></p>
              </div>
            </div>
            <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
              <label class="full_label">Confirn Password: <span class="text-danger">*</span></label>
              <div>
                <input type="password" name="confirm_password" id="confirm_password" maxlength = "100" class="form-control" >
                <?php echo form_error('confirm_password','<p class="error">','</p>');?>
                <p id="confirm_password_error" class="error"></p>
              </div>
            </div>
            <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
              <label class="full_label">User Type: <span class="text-danger">*</span></label>
              <div>
                <select class="form-control" name="user_role_id">
                  <?php foreach($user_role as $role) {
                              $selectedRole = '';
                              if($role['ID']!=USER_ROLE_ADMINISTRATOR && $role['ID']!=USER_ROLE_CONTENT_ADMIN) {
                              if($this->input->post('user_role_id') && $this->input->post('user_role_id')==$role['ID']) {	
                              $selectedRole = 'selected="selected"';
                              }
                              ?>
                  <option value="<?php echo $role['ID'];?>" <?php echo $selectedRole;?>><?php echo $role['Name'];?></option>
                  <?php } } ?>
                </select>
              </div>
            </div>
            <div class="top-margin clearfix col-md-20 col-sm-50 col-xs-100">
              <label class="full_label">Location: <span class="text-danger">*</span></label>
              <div>
                <select class="form-control" name="company">
                  <?php foreach($companyList as $list) {
                              $selectedCompany = '';
                              if($this->input->post('company') && $this->input->post('company')==$list['ID']) {
                              $selectedCompany = 'selected="selected"';
                              }
                              ?>
                  <option value="<?php echo $list['ID'];?>" <?php echo $selectedCompany;?>><?php echo $list['Name'];?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="row col-md-50" id="commission_div" ></div>
        <hr>
        <div class="clear rowsep"></div>
        <div class="row">
          <div class="col-lg-100 text-center">
            <button class="btn btn-action greenbtn" type="submit" onclick="return checkvalid();">Save User</button>
            <button class="btn btn-action redbtn" type="button" onclick="window.location.href='<?php echo base_url();?>administration/user-management'">Cancel</button>
          </div>
        </div>
        <div class="row" style="min-height:150px;">
          <div class="col-lg-100 text-center">&nbsp;</div>
        </div>
      </form>
    </div>
  </div>
  <div class="container text-center"> </div>
</div>
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/jquery-2.1.3.min.js"></script> 
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/docs/js/bootstrap-3.3.2.min.js"></script>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/dist/css/bootstrap-multiselect.css" type="text/css">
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
var password = $('#password').val()
var confirm_password = $('#confirm_password').val()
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
if(password == ''){
	$('#password').css('border-color','red');
	error = true;
}
if(confirm_password == ''){
	$('#confirm_password').css('border-color','red');
	error = true;
}

if(password!=confirm_password){
	$('#confirm_password').css('border-color','red');
	$('#confirm_password_error').html('Password should be match with confirm password');
	error = true;
	
}

if(password.length < 5){
	$('#password').css('border-color','red');
	$('#password_error').html('The password field must be at least 5 characters in length.');
	error = true;
	
}
if(confirm_password.length < 5){
	$('#password').css('border-color','red');
	$('#confirm_password_error').html('The Condfirm password field must be at least 5 characters in length.');
	error = true;
	
}




if(emailaddress == ''){
	$('#useremail').css('border-color','red');
	error = true;
}else {
	
	var checkUserEmail = checkEmailAddress(emailaddress,User_ID);
			if(checkUserEmail == false){
				error = true;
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



	var User_ID = $('#User_ID').val();
	if (typeof vendorid === "undefined") {
    	 vendorid = '';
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
      error = true;
    }
	
	if(error==true){
		return false;
	}
        

}

function checkUsername(username){
		var response = true;	
		$.ajax({
         		type: "POST",
         		url:  "<?php echo site_url('users/uniqueUsername');?>",
         		data: {username : username},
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

function checkEmailAddress(emailaddress){
		var response = true;	
		$.ajax({
         		type: "POST",
         		url:  "<?php echo site_url('users/uniqueUserEmail');?>",
         		data: {emailaddress : emailaddress},
         		async: false,
         		dataType: "json",					
         		success: function(data){
         			if(data == true){
         				$('#useremail').css('border-color','red');
						$( "#useremail" ).focus();
						$("#user_email_error").text('The Email Address is already exists.');
						$("#user_email_error").show();
						response = false;
					}
        		}
          	});
		return response ; 
}

</script>