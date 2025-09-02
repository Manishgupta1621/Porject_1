<script type="text/javascript">
 $(document).ready(

    function() {
	   $('#password').tooltip({show:true,'trigger':'focus',title: '<div id="pswd_info"><h4>Password must meet the following requirements:</h4><ul><li id="letter" class="invalid">At least <strong>one lowercase letter</strong><i id="letterIc" class="fa fa-times fa-cross-tick"></i></li><li id="number" class="invalid">At least <strong>one special symbol</strong><i id="numberIc"  class="fa fa-times fa-cross-tick"></i></li><li id="numberOne" class="invalid">At least <strong>one number</strong><i id="numberOneIc" class="fa fa-times fa-cross-tick"></i></li><li id="length" class="invalid">Be at least <strong>8 characters</strong><i id="lengthIc" class="fa fa-times fa-cross-tick"></i></li> </ul></div>', html: true, placement: "bottom",container:false}); 
	   
	   $('#confirm_password').tooltip({show:true,'trigger':'focus',title: '<div id="pswd_info"><h4>Confirm Password must meet the following requirements:</h4><ul><li id="password-match" class="invalid">Confirm password should be match with password <i id="password-matchIc" class="fa fa-times fa-cross-tick"></i></li></ul></div>', html: true, placement: "bottom",container:false}); 
	   
   
        //Checking User 
		

 }
);
  
  function password_check(password_val){	
    
		$("#letter").show();
   $("#capital").show();
		$("#number").show();
		$("#length").show();
		$("#numberOne").show();
		var errorPass = 0;
		re = /^\w+$/;       
		   
			  chkNumber = /[^a-zA-Z\d]/;			  
				if(password_val.length > 7){
						//$("#length").hide();	
						$("#lengthIc").removeClass('fa fa-times fa-cross-tick');	
						$("#lengthIc").addClass('fa fa-check fa-green-tick');	
				}else {
					$("#lengthIc").removeClass('fa fa-check fa-green-tick');	
					$("#lengthIc").addClass('fa fa-times fa-cross-tick');	
					errorPass = errorPass+1;
				}	
			
				if(/\d/.test(password_val)){
					//$("#numberOne").hide();
					$("#numberOneIc").removeClass('fa fa-times fa-cross-tick');	
					$("#numberOneIc").addClass('fa fa-check fa-green-tick');	
				
				}else {
						$("#numberOneIc").removeClass('fa fa-check fa-green-tick');	
						$("#numberOneIc").addClass('fa fa-times fa-cross-tick');
						errorPass = errorPass+1;
				}
			if(/[a-z]/.test(password_val)){
					//$("#letter").hide();	
						$("#letterIc").removeClass('fa fa-times fa-cross-tick');	
						$("#letterIc").addClass('fa fa-check fa-green-tick');					
			}else {	
					$("#letterIc").removeClass('fa fa-check fa-green-tick');	
					$("#letterIc").addClass('fa fa-times fa-cross-tick');
					errorPass = errorPass+1;
			}		
			
			/* if(/[A-Z]/.test(password_val)){
					//$("#capital").hide();
					$("#capitalIc").removeClass('fa fa-times fa-cross-tick');	
					$("#capitalIc").addClass('fa fa-check fa-green-tick');	
					
			}else {
					$("#capitalIc").removeClass('fa fa-check fa-green-tick');	
					$("#capitalIc").addClass('fa fa-times fa-cross-tick');
					errorPass = errorPass+1;
			} */
			
			// !"#$%&'()*+,-./:;<=> ?@[\]^_`{|}~

			 //var regExp = /[_\-!\"@#$%;,.:]/;
			 var regExp = /[\'.,:;*?~`!@#$%^&+=\\\-_)(<>{}]|\]|\[|\/|\\\|\"|\|/;
			 //var regExp = /!\"\/:;<=>?#$%&\'()*+,-.@[\]^_`{|}~/;
			 if(regExp.test(password_val)){
					//$("#number").hide();
						$("#numberIc").removeClass('fa fa-times fa-cross-tick');	
						$("#numberIc").addClass('fa fa-check fa-green-tick');	
					
			 }else {
					$("#numberIc").removeClass('fa fa-check fa-green-tick');	
					$("#numberIc").addClass('fa fa-times fa-cross-tick');	
					errorPass = errorPass+1;
				}
	
		//alert(errorPass)
		
			if(errorPass == 0){
				//$('#password').tooltip('hide');
			}
			
		if(errorPass == 0){
			return true;
		}else{
			
			return false;
		}
		
	}
	
	function confirm_password_check(password_val){	
			$("#capital").show();
			error =  true;
			if(password_val == $("#password").val()){
				//$("#password-match").hide();
					$("#password-matchIc").removeClass('fa fa-times fa-cross-tick');	
						$("#password-matchIc").addClass('fa fa-check fa-green-tick');	
				
				error = false;
			}
			if(error == false){
				//$('#confirm_password').tooltip('hide');
			}
	}
	
	function showHidePassword(targetID ,PasswordID){

	//$('#'+PasswordID).tooltip('show');
	//password_check($('#'+PasswordID).val());
	if($("#"+targetID).html() == '<i class="fa fa-eye"></i>'){
		$("#"+targetID).html('<i class="fa fa-eye-slash"></i>')
		$('#'+PasswordID).get(0).setAttribute('type', 'text');
	}else {
		$("#"+targetID).html('<i class="fa fa-eye"></i>')
		$('#'+PasswordID).get(0).setAttribute('type', 'password');
	}
	
	}

function checkcorrectPass(){
		var passval = $("#password").val();
		
		var passvalconfirm = $("#confirm_password").val();
		if(passval!=passvalconfirm){
		alert('Password and Confirm Password Should be same');
		return false;
		}
		/*if(!password_check(passval)){
		
		$("#password").focus();
		password_check(passval);
		return false;
		}*/
		else{
		  return true;
		}
		
	}


$(function(){
  $(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
   $("#phone_number").mask("(999)-999-9999");
});
</script>

<div class="container">
  <div class="row table-responsive">
    <article class="col-xs-100 maincontent">
    
      <div class="col-md-100 col-md-offset-0 col-sm-100 col-sm-offset-0">
        <div class="panel panel-default login_box">
          <div class="panel-body">
           <h3 class="thin text-center title">Set Password</h3>
            <?php
 echo validation_errors('<p class="error">');
 echo '<p class="error">' .$this->session->flashdata('message').'</p>';
  ?>
            <div><?php echo '<p class="succeess">' .$this->session->flashdata('message_success').'</p>'; ?></div>

            <form action="" method="post"  data-parsley-validate onsubmit="return checkcorrectPass()">

				
              <div class="top-margin clearfix"><div class="slider_content_row_2">
                <label class="col-md-100">Password <span class="text-danger">*</span></label>
                <div class="col-md-100 set-details-password">
                 <div class="slider_txtfield">
                  <input type="password" name="reset_password" id="password" maxlength = "100" class="form-control jc_customToolTip"  onkeyup="password_check(this.value)" onblur="password_check(this.value)" onclick="password_check(this.value)"  data-parsley-required data-parsley-error-message="The password field is required">
              </div>
				 <span id="show-password" onclick="showHidePassword('show-password','password');"><i class="fa fa-eye" ></i></span>
                </div>
              </div>
          </div>


              <div class="top-margin clearfix">
              	<div class="slider_content_row_2">
                <label class="col-md-100">Confirm Password <span class="text-danger">*</span></label>
                <div class="col-md-100 set-details-password">
                  <div class="slider_txtfield">
                      <input type="password" name="reset_password_new" id="confirm_password" maxlength = "100" class="form-control jc_customToolTip"   onkeyup="confirm_password_check(this.value)" data-parsley-required data-parsley-error-message="The confirm password field is required and should match with password" data-parsley-equalto="#password">

                  </div>
				  <span id="show-password-confirm" onclick="showHidePassword('show-password-confirm','confirm_password')"><i class="fa fa-eye" ></i></span> 
                </div>
              </div>
          </div>
         
	            <!--Phone number--->
	          <div class="top-margin clearfix">
	              	<div class="slider_content_row_2">
	                <label class="col-md-100">Phone</label>
	                  <div class="slider_txtfield">
	                     <input type="text" id="phone_number" name="phone_number" class="form-control" value="" />

	                </div>
	            </div>
	        </div>
	
     
             
          <div class="top-margin clearfix">
          <div class="col-md-40 col-md-offset-60 text-right">
                  <button class="btn btn-action" type="submit">Continue</button></div></div>
               
            </form>
          </div>
        </div>
      </div>
    </article>
    
    <!-- /Article --> 
    
  </div>
</div>
<!-- /container --> 

