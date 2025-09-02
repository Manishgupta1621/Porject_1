<!--<div class="modal-dialog modal-large">
		<div class="modal-content">
			  <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="mySmallModalLabel">Buy Key/Location</h4>
        </div>
		<div class="modal-body">-->
		
		<?php /*  Start Code*/ ?>
		            <?php
$paypal_url=PAYPAL_URL; // Test Paypal API URL
$paypal_id=PAYPAL_BUSINESS_EMAIL;
?>
		<?php //pr($_POST);
if($this->session->userdata('user_id')){
	$userID = $this->session->userdata('user_id');
	$RegisrationPage = false;

}elseif($this->session->userdata('signup_user_id')){
	$userID = $this->session->userdata('signup_user_id');
	$RegisrationPage = true;
}else {
	$userID = '';
	$RegisrationPage = true;
}
if($userID == ''){
 $urlRedirection = site_url('signup');
}elseif($RegisrationPage == true){
$urlRedirection = site_url('signup/plans');
}

?>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/price.css" media="screen">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/accordion.js"> </script>
<link href='http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800' rel='stylesheet' type='text/css'>
<section class="pricing_wraper">

<div class="container">

  <div class="price_heading">
    <h3 class="main_title">select a plan</h3>
    <p class="regular">After your trial ends, pick the plan that best suits your needs.</p>
  </div>
  
  <div id="package" class="col-md-100">
   
      <div class="col-md-50"><h3 class="main_title">Key Package</h3>
            <?php if(isset($subscriptionPlans) && is_array($subscriptionPlans) && count($subscriptionPlans)>0){ 
		foreach($subscriptionPlans as $plan){ 
			if($plan['UserRoleID']==NULL && $plan['LocationLimit']=='0'){ 
				$planSelected = '';
				if($this->input->post('planID') == $plan['ID']){
					$planSelected = 'active-plan';
				}
				?>
            <p>
              <input type="radio" id="keyLimit-<?php echo $plan['Price'];?>" name="keylimit" value="<?php echo $plan['ID'];?>" class="keylimit" >
             <label> <?php echo '$'.$plan['Price'];?> ( <?php echo $plan['KeyLimit'];?> Keys)</p> </label>
            <?php  } } } ?>			
			 <p><input type="radio" name="keylimit" id="keyLimit-custom_package_key_limit" value="0.00" class="keylimit" /> Custom Keys</p>
            <input type="text" name="custom_key_price" id="custom_key_price" class="number_only" />
          
            
            
            </div>
		<div class="col-md-45"><h3 class="main_title">Location Package</h3>
            <?php if(isset($subscriptionPlans) && is_array($subscriptionPlans) && count($subscriptionPlans)>0){ 
			foreach($subscriptionPlans as $plan){ 
			if($plan['UserRoleID']==NULL && $plan['KeyLimit']=='0'){ 
				$planSelected = '';
				if($this->input->post('planID') == $plan['ID']){
					$planSelected = 'active-plan';
				}
				?>
            <p>
              <input type="radio" id="Location-<?php echo $plan['Price'];?>" name="Locationlimit" value="<?php echo $plan['ID'];?>" class="Locationlimit" >
              <label> <?php echo '$'.$plan['Price'];?> ( <?php echo $plan['LocationLimit'];?> Locations) </label></p>
            <?php  } } } ?>
            
            <p><input type="radio" name="Locationlimit" id="Location-custom_package_location_limit" value="0.00" class="Locationlimit" /> Custom locations</p>
            <input type="text" name="custom_location_user" id="custom_location_user" class="number_only" />
            </div>
            <div class="packages_btn">
            </div>
        
     </div>

  <div class="pricing_additional">
    <p class="regular">No need to choose a plan now. Start your some featured with free account today. No credit card required.</p>
    <p class="regular">Talk to sales at +1-254-629-2550</p>
  </div>
  <div class="payed_details">
    <h3 class="main_title">Select payment mode</h3>
    <p id="PaymentInfo">Total Amount: <b>$0.00</b></p>
    <div class="accordion">
      <div class="accordion-section"> <a class="accordion-section-title" href="#accordion-1"><img src="<?php echo SITE_THEME;?>default/assets/images/paypal_logo.png" alt="" />paypal</a>
        <div id="accordion-1" class="accordion-section-content">
          <form name="frm_paypal_ipn" action="<?php echo $paypal_url;?>" method="post" id="frm_paypal_ipn">
            <input type="hidden" name="business" value="<?php echo $paypal_id;?>" />
            <input type="hidden" name="notify_url" value="<?php echo site_url('paypal/ipn/');?>" />
            <input type="hidden" name="cancel_return" value="<?php echo site_url('paypal/cancel');?>" />
            <input type="hidden" name="return" value="<?php echo site_url('paypal/success');?>" />
            <input type="hidden" name="rm" value="2" />
            <input type="hidden" name="lc" value="" />
            <input type="hidden" name="no_shipping" value="1" />
            <input type="hidden" name="no_note" value="1" />
            <input type="hidden" name="currency_code" value="USD" />
            <input type="hidden" name="page_style" value="paypal" />
            <input type="hidden" name="charset" value="utf-8" />
            <input type="hidden" name="item_name" value="Jobcapper Subscription" />
            <input type="hidden" name="item_number" value="1">
            <input type="hidden" name="custom" id="paypalCustom" value="">
            <input type="hidden" name="cmd" value="_xclick-subscriptions" />
            <input type="hidden" name="src" value="1" />
            <input type="hidden" name="srt" value="0" />
            <input type="hidden" name="a3"  id="paypalSubscriptionAmount"/>
            <input type="hidden" name="p3" value="1" />
            <input type="hidden" name="t3" value="M" />
            <div class="row">
              <div class="col-md-100 text-center padding-left-right">
                <button class="btn arrow_btn" type="submit" id="">Pay with Paypal </button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="accordion-section"> <a class="accordion-section-title" href="#accordion-2">paypal credit card</a>
        <div id="accordion-2" class="accordion-section-content">
          <form name="DoDirectPaymentForm" id="DoDirectPaymentForm" method="post" action="<?php //echo site_url('signup/checkout');?>" class="half_label">
            <div class="confirm_code_box confirm_code_box2">
              <input type="hidden" name="KeyLimitPlanID"  id="KeyLimitPlanID">
              <input type="hidden" name="LocationLimitPlanID"  id="LocationLimitPlanID">
			   <div class="row">
                <div class="col-md-100">
                  <div class="col-md-100">
                    <?php if(isset($PaypalResponce)){
					  //pr($PaypalResponce);
					 if($PaypalResponce['ACK']=='Success'){						 
						 echo "Congratulation . You have successfully done the payment . ";
					 }else {
						echo urldecode($PaypalResponce['L_LONGMESSAGE0']);
					 }
				  }
				  
				  ?>
                    <div class="pay_method_credit">
                      <div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right">
                        <div class="col-md-100"> Credit Card Number: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65">
                          <div class="col-md-100">
                            <input type="text" name="creditCardNumber" id="creditCardNumber" maxlength = "100" class="form-control" value="4012888888881881">
                          </div>
                        </div>
                      </div>
                      <div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right">
                        <div class="col-md-100"> Credit Type: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65">
                          <div class="col-md-100">
                            <select name="creditCardType" onChange="javascript:generateCC(); return false;" class="form-control">
                              <option value="Visa" selected="selected">Visa</option>
                              <option value="MasterCard">MasterCard</option>
                              <option value="Discover">Discover</option>
                              <option value="Amex">American Express</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right">
                        <div class="col-md-100"> Expiry Date: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65">
                          <div class="col-md-30 res_space">
                            <select name="expiry_month" class="form-control">
                              <?php for($i = 1;$i<=12;$i++) { ?>
                              <option value="<?php echo sprintf("%02d", $i);?>"><?php echo sprintf("%02d", $i);?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="col-md-50 res_space">
                            <select name="expiry_year" class="form-control">
                              <?php for($i = 2015;$i<=2025;$i++) { ?>
                              <option value="<?php echo $i;?>" <?php if($i=='2021'){echo 'selected="selected"';} ?>><?php echo $i;?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="col-md-20 res_space">
                            <input type="text" name="cvv" id="cvv" maxlength = "5" class="form-control" value="123">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-100 text-center padding-left-right">
                  <button class="btn arrow_btn" type="submit" id="paid-job-bussiness">Next </button>
                  <!-- <button class="btn btn-action smallbtn marleft blackbtn backScreen" type="button" cla>Cancel</button>--> 
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="accordion-section"> <a class="accordion-section-title" href="#accordion-3">banking</a>
        <div id="accordion-3" class="accordion-section-content">
          <form name="" id="" method="post" action="" class="half_label">
            <div class="confirm_code_box confirm_code_box2">
              <div class="row">
                <div class="col-md-100">
                  <div class="col-md-100">
                    <div class="pay_method_credit">
                      <div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right">
                        <div class="col-md-100">select bank: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65">
                          <div class="col-md-100">
                            <select name="" class="form-control">
                              <option></option>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-100 text-center padding-left-right">
                  <button class="btn arrow_btn" type="submit" id="paid-job-bussiness">Next </button>
                  <!-- <button class="btn btn-action smallbtn marleft blackbtn backScreen" type="button" cla>Cancel</button>--> 
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="confirm_code_box confirm_code_box2"> 
      <!--<div class="top-margin clearfix ">
          <label class="col-md-35 text-right">Your Plan: <span class="text-danger"></span></label>
          <div class=" col-md-63 text-left col-md-offset-2">
            <div class=" col-md-100 padding-12"> <?php /* echo $planInfo['Name']; */?> </div>
          </div>
        </div>-->
      <div class="top-margin clearfix ">
        <div class=" col-md-68 text-left col-md-offset-2">
          <div >
            <?php
$paypal_url=PAYPAL_URL; // Test Paypal API URL
$paypal_id=PAYPAL_BUSINESS_EMAIL;
?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>  </div>
</section>
<div id="popup2" class="modal-box">
  <div class="all_features"> <a href="#" class="js-modal-close">×</a>
    <h5 class="main_title">All Features</h5>
    <div class="pricing_table">
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Features</th>
              <th>Starter</th>
              <th>Professional</th>
              <th>Enterprise</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><a href="#">Risk Free Trial Period</a></td>
              <td class="table_item"><span>14 Days</span></td>
              <td class="table_item"><span>14 Days</span></td>
              <td class="table_item"><span>14 Days</span></td>
            </tr>
            <tr>
              <td><a href="#">Leads, Contacts, Deals and Tasks</a></td>
              <td>Unlimited</td>
              <td>Unlimited</td>
              <td>Unlimited</td>
            </tr>
            <tr>
              <td><a href="#">Document Storage</a></td>
              <td>2GB/User</td>
              <td>2GB/User</td>
              <td>2GB/User</td>
            </tr>
            <tr>
              <td><a href="#">Mobile apps</a></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/deny.png" alt="" /></td>
            </tr>
            <tr>
              <td><a href="#">Mobile apps</a></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/deny.png" alt="" /></td>
            </tr>
            <tr>
              <td><a href="#">Mobile apps</a></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/deny.png" alt="" /></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
$(function(){
var appendthis =  ("<div class='modal-overlay js-modal-close'></div>");
$('a[data-modal-id]').click(function(e) {
		e.preventDefault();
    $("body").append(appendthis);
    $(".modal-overlay").fadeTo(500, 0.7);
    //$(".js-modalbox").fadeIn(500);
		var modalBox = $(this).attr('data-modal-id');
		$('#'+modalBox).fadeIn($(this).data());
	});  
  
  $(".js-modal-close, .modal-overlay").click(function() {
    $(".modal-box, .modal-overlay").fadeOut(500, function() {
        $(".modal-overlay").remove();
    });
 
});
 
$(window).resize(function() {
    $(".modal-box").css({
        top: ($(window).height() - $(".modal-box").outerHeight()) / 2,
        left: ($(window).width() - $(".modal-box").outerWidth()) / 2
    });
});
 
$(window).resize();
 
});
</script> 
<script>
function setCustomValue(){
		var UserID = '<?php echo $this->session->userdata('signup_user_id');?>';
		var userRolePlanID = '0';
		var keyLimitPlanID = '0';
		var LocationPlanID = '0';
		userRolePlanID = $('.active-plan').attr("data-productID");
		LocationPlanValue = $("input[name=Locationlimit]:checked").val();	
		keyLimitPlanValue = $("input[name=keylimit]:checked").val();		
		
		if(LocationPlanValue!= undefined && LocationPlanValue!=""){	
		
			LocationPlanID = LocationPlanValue;
		}
		if(keyLimitPlanValue!=undefined && keyLimitPlanValue!="" ){			
			keyLimitPlanID = keyLimitPlanValue;
		}
			
		CustomPaypalField =  UserID + "|"+userRolePlanID+"|"+keyLimitPlanID+"|"+LocationPlanID;
		
		var PlanPriceText=$('.active-plan').find('h1').text();			
			keyPriceValue = getkeyPrice();
			LocationPrice = getLocationPrice();
			if(PlanPriceText == ''){			
				PlanPrice = '0';
			}else {
				PlanPrice = PlanPriceText.replace("$", "");			
			}
		var TotalPrice =  parseFloat(keyPriceValue) + parseFloat(PlanPrice) + parseFloat(LocationPrice);
		$("#paypalSubscriptionAmount").val(TotalPrice);
		$("#paypalCustom").val(CustomPaypalField);

}
function getkeyPrice(){

			var $KeySubscription = $('input[name=keylimit]:checked');		
			var KeyPriceID = $KeySubscription.attr('id');
			var KeyPrice = '0';
			
			if(KeyPriceID!= undefined){
				KeyPrice = KeyPriceID.replace("keyLimit-", "");
			}
			
			if (KeyPrice == 'custom_package_key_limit') {
				var CustomtotalKeyPrice = '0.00';
				var custom_key_price = $('#custom_key_price').val();
				if(custom_key_price!=""){
					var DEFAULT_ONE_KEY_PRICE = parseInt(<?php echo DEFAULT_ONE_KEY_PRICE;?>, 10);					
					CustomtotalKeyPrice = DEFAULT_ONE_KEY_PRICE * parseInt(custom_key_price, 10);
					
				}
				KeyPrice = CustomtotalKeyPrice;				
					// do something
			}
			return KeyPrice;
}


function getLocationPrice(){
			var $LocationSubscription = $('input[name=Locationlimit]:checked');		
			var LocationPriceID = $LocationSubscription.attr('id');
			var LocationPrice = '0';
			if(LocationPriceID!= undefined){
				LocationPrice = LocationPriceID.replace("Location-", "");
			}
		
			if (LocationPrice == 'custom_package_location_limit') {
				var CustomtotalLocationPrice = '0.00';
				var custom_location_price = $('#custom_location_user').val();
				if(custom_location_price!=""){
					var DEFAULT_ONE_LOCATION_PRICE = parseInt(<?php echo DEFAULT_ONE_LOCATION_PRICE;?>, 10);					
					CustomtotalLocationPrice = DEFAULT_ONE_LOCATION_PRICE * parseInt(custom_location_price, 10);
					
				}
				LocationPrice = CustomtotalLocationPrice;				
					// do something
			}	
			return LocationPrice;

}
$(document).ready(function(){
	$(".number_only").keypress(function (e) {
     //if the letter is not digit then display error and don't type anything
		if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {      
               return false;
		}
   });

	var keyLimit = '';
	$(function(){
    $(".keylimit").click(function() {     
         keyLimit = $("input[name=keylimit]:checked").val();		
		 $("#KeyLimitPlanID").val(keyLimit);		 
				var PlanPriceText=$('.active-plan').find('h1').text();	
				keyPriceValue = getkeyPrice();
				LocationPrice = getLocationPrice();
				if(PlanPriceText == ''){			
					PlanPrice = '0';
				}else {
					PlanPrice = PlanPriceText.replace("$", "");			
				}	
				PlanPrice = PlanPrice.replace("$", "");			
				var TotalPrice =  parseFloat(keyPriceValue) + parseFloat(PlanPrice) + parseFloat(LocationPrice);
				$("#PaymentInfo").html("Total Amount : $"+TotalPrice);
				setCustomValue();
    });	
	 $(".Locationlimit").click(function() {     
			LocationLimit = $("input[name=Locationlimit]:checked").val();		 
			$("#LocationLimitPlanID").val(LocationLimit);		 
			var PlanPriceText=$('.active-plan').find('h1').text();			
				keyPriceValue = getkeyPrice();
				LocationPrice = getLocationPrice();
			if(PlanPriceText == ''){			
				PlanPrice = '0';
			}else {
				PlanPrice = PlanPriceText.replace("$", "");			
			}				
			var TotalPrice =  parseFloat(keyPriceValue) + parseFloat(PlanPrice) + parseFloat(LocationPrice);		
			$("#PaymentInfo").html("Total Amount : $"+TotalPrice);
			setCustomValue();
	});
	
});
	var creditCardNumber = $("#creditCardNumber").val();
	$('.calcPlan').click(function(e){	
		var PlanID  = 	$(this).attr("data-productID");
		$("#ProductPlanID").val(PlanID);		
	});
	$('.job-paid-plan').click(function(e){	
	var UserID = '<?php echo $userID;?>';
	var RegisrationPage = '<?php echo $RegisrationPage;?>';

	if(UserID == ''){
		window.location.href="<?php echo $urlRedirection?>";
	}
	
	if(RegisrationPage == '1'){
		window.location.href="<?php echo $urlRedirection?>";
	}
	e.preventDefault();
				var keyPrice = '0';
				var LocationPrice = '0';
				var id=$(this).find('.pricing-cost').find('h5').text();	
				var PlanPrice=$(this).find('.pricing-cost').find('h1').text();
				keyPriceValue = getkeyPrice();
				LocationPrice = getLocationPrice();
				PlanPrice = PlanPrice.replace("$", "");	
				var TotalPrice =  parseFloat(keyPriceValue) + parseFloat(PlanPrice) + parseFloat(LocationPrice);
				$("#PaymentInfo").html("Total Amount : $"+TotalPrice);		
				
				if(id=='Free User'){
					if (confirm("Are you sure you want to join as Free user?")) {
						window.location.href="<?php echo base_url()?>signup/freeuser";
					}		
				}else{
					
					$('.job-paid-plan').find('.pricing-cost').removeClass('active-plan');
					$(this).find('.pricing-cost').addClass('active-plan');
					$('.payed_details').show();
				}	
				setCustomValue();
		
		});
		$('#job-payment-with-credit').click(function(){
			$('#DoDirectPaymentForm').show();
			$('#frm_paypal_ipn').hide();
		});
		
		$('#SelectOptionPackage').click(function(){		
			/*var CustomtotalLocationPrice = '0.00';
			var CustomtotalKeyPrice = '0.00';
			var custom_location_user = $('#custom_location_user').val();
			var custom_key_price = $('#custom_key_price').val();
			
				if(custom_location_user!=""){
				
					var DEFAULT_ONE_LOCATION_PRICE = parseInt(<?php echo DEFAULT_ONE_LOCATION_PRICE;?>, 10);					
					CustomtotalLocationPrice = DEFAULT_ONE_LOCATION_PRICE * parseInt(custom_location_user, 10);
					
				
				}
				
				if(custom_key_price!=""){
					var DEFAULT_ONE_KEY_PRICE = parseInt(<?php echo DEFAULT_ONE_KEY_PRICE;?>, 10);					
					CustomtotalKeyPrice = DEFAULT_ONE_KEY_PRICE * parseInt(custom_key_price, 10);
					
				}*/
				
				keyLimit = $("input[name=keylimit]:checked").val();		
				$("#KeyLimitPlanID").val(keyLimit);		 
				var PlanPriceText=$('.active-plan').find('h1').text();	
				keyPriceValue = getkeyPrice();
				LocationPrice = getLocationPrice();
				if(PlanPriceText == ''){			
					PlanPrice = '0';
				}else {
					PlanPrice = PlanPriceText.replace("$", "");			
				}	
				PlanPrice = PlanPrice.replace("$", "");			
				var TotalPrice =  parseFloat(keyPriceValue) + parseFloat(PlanPrice) + parseFloat(LocationPrice);
				$("#PaymentInfo").html("Total Amount : $"+TotalPrice);
				setCustomValue();
				
				if ($("#Location-custom_package_location_limit").prop("checked")) {	
					$("#display_custom_Location_package").html('$'+LocationPrice+' ('+ $("#custom_location_user").val()+' '+ ' Locations)');
				}else {
					$("#display_custom_Location_package").html($('.Locationlimit:radio:checked').next('label:first').html());
				
				}
				
				if ($("#keyLimit-custom_package_key_limit").prop("checked")) {
					$("#display_custom_key_package").html('$'+keyPriceValue+' ('+ $("#custom_key_price").val()+' '+ ' Keys)');
				}else {
					
					$("#display_custom_key_package").html($('.keylimit:radio:checked').next('label:first').html());
					
				
				}
				
				
				$(".modal-box, .modal-overlay").fadeOut(500, function() {
						$(".modal-overlay").remove();
				});
				
				
		
			
			
			//$('#frm_paypal_ipn').hide();
		});
		
		
		
		$('#job-payment-with-banking').click(function(){
			$('#DoDirectPaymentForm').hide();
			$('#frm_paypal_ipn').hide();
		});
		$('#job-payment-with-paypal').click(function(){		
			
			$('#DoDirectPaymentForm').hide();
			$('#frm_paypal_ipn').show();
		});		
		if(creditCardNumber!=""){
			//$('#DoDirectPaymentForm').show();
			$('.payed_details').show();
			 //$('#job-payment-with-credit').attr('checked', true);
			  $('#job-payment-with-paypal').attr('checked', false);
			
		}
	});	
	function generateCC(){
		var cc_number = new Array(16);
		var cc_len = 16;
		var start = 0;
		var rand_number = Math.random();
		switch(document.DoDirectPaymentForm.creditCardType.value)
        {
			case "Visa":
				cc_number[start++] = 4;
				break;
			case "Discover":
				cc_number[start++] = 6;
				cc_number[start++] = 0;
				cc_number[start++] = 1;
				cc_number[start++] = 1;
				break;
			case "MasterCard":
				cc_number[start++] = 5;
				cc_number[start++] = Math.floor(Math.random() * 5) + 1;
				break;
			case "Amex":
				cc_number[start++] = 3;
				cc_number[start++] = Math.round(Math.random()) ? 7 : 4 ;
				cc_len = 15;
				break;
        }
        for (var i = start; i < (cc_len - 1); i++) {
			cc_number[i] = Math.floor(Math.random() * 10);
        }

		var sum = 0;
		for (var j = 0; j < (cc_len - 1); j++) {
			var digit = cc_number[j];
			if ((j & 1) == (cc_len & 1)) digit *= 2;
			if (digit > 9) digit -= 9;
			sum += digit;
		}
		var check_digit = new Array(0, 9, 8, 7, 6, 5, 4, 3, 2, 1);
		cc_number[cc_len - 1] = check_digit[sum % 10];
		document.DoDirectPaymentForm.creditCardNumber.value = "";
		for (var k = 0; k < cc_len; k++) {
			document.DoDirectPaymentForm.creditCardNumber.value += cc_number[k];
		}
	}
	
</script>
		
		<?php /* end Code */ ?>
		
		
		
   <!--     </div>	
  
			
		  </div>
		 
	</div>-->
