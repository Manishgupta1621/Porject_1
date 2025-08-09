<?php //pr($planInfo);
$selectedPlan = '1';
  if(isset($planInfo) && $planInfo['KeyLimit']!=""){
	$selectedPlan = $planInfo['KeyLimit'];
} 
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
$paymentResponseError = '';
$showpaymentBox = false;
if(isset($authoRizedData) && $authoRizedData[3]!="") {
	$paymentResponseError = $authoRizedData[3];
	$showpaymentBox = true;
}

if(isset($PaypalResponce)){
	if($PaypalResponce['ACK']!='Success'){	
		$showpaymentBox = true;					 
		$paymentResponseError = urldecode($PaypalResponce['L_LONGMESSAGE0']);
	}
}


?>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/price.css" media="screen">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/accordion.js"> </script>
<link href='http://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800' rel='stylesheet' type='text/css'>
<section class="pricing_wraper">

<div class="container">
  <ul class="top_steps">
    <li class="done"><a href="#"><span class="number">1</span>
      <div class="step_name"><span>Step one</span>Signup</div>
      </a></li>
    <li class="done"><a href="#"> <span class="number">2</span>
      <div class="step_name"><span>Step two</span>Verify</div>
      </a></li>
    <li class="done"><a href="#"> <span class="number">3</span>
      <div class="step_name"><span>Step three</span>complete profile</div>
      </a></li>
  
    <li class="active"><a href="#"><span class="number">4</span>
      <div class="step_name"><span>Step Four</span>Plans & Payment</div>
      </a></li>
    <li><a href="#"><span class="number">5</span>
      <div class="step_name"><span>Step Five</span>Confirmation</div>
      </a></li>
  </ul>
  <h3 class="main_title">Select Plan</h3>



<div id="custom-slider-jc-plan" style="display:block;">
 <div class="sliderHeadingContent">
<label>Please select your payment method to continue.  <br><br>You will start a free trial upon confirming your account on the next page</label>
<p>Use The Slider to choose the right package for you</p>
</div> 
<div class="col-md-100 text-center">
<div id="plan-payment-free-account"><a href="<?php echo site_url('signup/free_account');?>" class="btn redbtn" onclick="return freeAccount();">Free Account</a></div>
<div id="slider"></div>

<div class="col-md-100 text-center">
<div class="priceDatadisplay"><label class="currncyIcon">$</label><span class="amtCount" id="key-location-amount-jc"></span><label class="mnthDisplay">/Month</label></div>
</div>

<div class="inputOuterprice">
<div class="label-group-one">
<p>Think of keys as just that – a physical key give you access into a building whereas a key in job Or give you access to a company’s location. By having access with the key you are then able to see information relative to that companies location.</p>
<label> KEYS:</label>
<input class="first-left-input number_only" type="text" id="keys_jc_bx" name="keys_jc_bx"  value="<?php echo $this->input->post('keys_jc_bx');?>">
<input type="hidden" name="downGradePlanID" id="downGradePlanID">
</div>
<div class="label-group-two">
<p>Just as in brick-and-mortar, can be thought of as a
digital office building that you must have a key to access. While many companies will only have one location one company may have many locations across the United States.</p>
<label> LOCATIONS:</label>
<input class="second-right-input number_only" type="text" id="location_jc_bx" name="location_jc_bx" value="" <?php echo $this->input->post('location_jc_bx');?>>
</div>
</div>
</div>
</div>
  <div class="price_heading">
       <p class="regular">After your trial ends, pick the plan that best suits your needs.</p>
  </div>
  <div class="pricing_columns">
    <div class="row">
      <?php
$planJson = '[';
$planJsonObject = '{'; 
    $professional_user_plan_price = '200';

	  if(isset($subscriptionPlans) && is_array($subscriptionPlans) && count($subscriptionPlans)>0){ 
	  
		foreach($subscriptionPlans as $plan){
			if($plan['ID'] == 6) {
				$professional_user_plan_price = $plan['Price'];
			}
			if($plan['ID'] != '1'  ){
				$planJson.='"'.$plan['ID'].'",';
				$planJsonObject.=$plan['ID'].': {key: '.$plan['KeyLimit'].', locaion: '.$plan['LocationLimit'].', price: '.$plan['Price'].' }, ';  
			}
			//if($plan['UserRoleID']!=NULL ){ 
			if($plan['ID'] == '1' || $plan['ID'] == '6' && $plan['UserRoleID'] != $this->session->userdata('UserRoleID')){
				$planSelected = '';
				if($this->input->post('planID') == $plan['ID']){
					$planSelected = 'active-plan';
				}
				?>
      <?php /*<div class="col-md-33 col-sm-33 col-xs-100 job-paid-plan">
        <div class="pricing-cost <?php echo $planSelected;?> calcPlan" data-productID="<?php echo $plan['ID'];?>" >
          <h5><?php echo $plan['Name'];?></h5>
          <h1><span><sup>$</sup><?php echo $plan['Price'];?></span></h1>
          <h6>Per user/Month</h6>
          <p>Basic sales tracking and customer management for up to 5 users</p>
          <a href="javascript:void(0)" onclick="showPlan('<?php echo  $plan['ID'];?>')">Change Plan</a> </div>
      </div>*/?>
      <?php  } }
	  $planJson = rtrim($planJson,",");
	   $planJsonObject = rtrim($planJsonObject," ,");
		$planJson.="];";
		$planJsonObject.=" };";
	  }
//echo $planJson;
//echo $planJsonObject;
	  ?>
     <?php /* <div class="col-md-33 col-sm-33 col-xs-100 custom-package-plan">
        <div class="pricing-cost <?php echo $planSelected;?>"  >
          <h5>Custom Package</h5>
          <h1><span><sup>Starting&nbsp;from&nbsp;$</sup>49.00</span></h1>
          <h6>Per user/Month</h6>
          <div class="after_select"> 
          <div class="cost_sub">Key Package: <span id="display_custom_key_package"> 1 Key</span></div>
          <div class="cost_sub">Location  Package: <span id="display_custom_Location_package"> 1 Location</span></div> <div class="clear"></div>
          </div>
         <a class="" href="javascript:void(0)" onclick="showPlan('none')">Modify</a> </div>
      </div>*/?>
      
    </div>
    
  </div>

  <div class="pricing_additional">
    <p class="regular">Have a question or need help training your team?</p>
    <p class="regular">Talk to a sales rep today at <a href="tel:(254) 853-5070"> (254) 853-5070</a></p>
  </div>
  
 
  <div class="payed_details">
    <h3 class="main_title">Select payment mode</h3>
    <p id="PaymentInfo">Total Amount: <b>$0.00</b></p>
    <div class="accordion" id="PaymentSection">
      <div class="accordion-section"> <a class="accordion-section-title" href="#accordion-1"><img src="<?php echo SITE_THEME;?>default/assets/images/paypal_logo.png" alt="" />paypal</a>
        <div id="accordion-1" class="accordion-section-content">
          <form name="frm_paypal_ipn" action="<?php echo PAYPAL_URL;?>" method="post" id="frm_paypal_ipn" onsubmit="return checkPay();">
            <input type="hidden" name="business" value="<?php echo PAYPAL_BUSINESS_EMAIL;?>" />
            <input type="hidden" name="notify_url" value="<?php echo site_url('paypal/ipn');?>" />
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
            <?php /*<input type="hidden" name="a3"  id="paypalSubscriptionAmount"/>
            <input type="hidden" name="p3" value="1" />
            <input type="hidden" name="t3" value="M" />*/?>
			<input type="hidden" name="a1" value="0">
			<input type="hidden" name="p1" value="1">
			<input type="hidden" name="t1" value="M">

				<!-- Set the terms of the 2nd trial period. -->
				<input type="hidden" name="a3" value="" id="paypalSubscriptionAmount">
				<input type="hidden" name="p3" value="1">
				<input type="hidden" name="t3" value="M">
			
			
            <div class="row">
              <div class="col-md-100 text-center padding-left-right">
                <button class="btn arrow_btn" type="submit" id="">Pay with Paypal </button>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="accordion-section"> <a class="accordion-section-title" href="#accordion-2" >Credit card</a>
        <div id="accordion-2" class="accordion-section-content" <?php   if(isset($paymentResponseError) && $paymentResponseError!=""){?> style="display:block;" <?php }?>>
          <form name="DoDirectPaymentForm" id="DoDirectPaymentForm" method="post" action="<?php //echo site_url('signup/checkout');?>" class="half_label" onsubmit="return checkPayment();">
            <div class="confirm_code_box confirm_code_box2">
              <input type="hidden" name="planID"  id="ProductPlanID">
              <input type="hidden" name="KeyLimitPlanID"  id="KeyLimitPlanID">
              <input type="hidden" name="LocationLimitPlanID"  id="LocationLimitPlanID">
              <div class="row">
                <div class="col-md-100">
                  <div class="col-md-100">
                    <?php 
				  if(isset($paymentResponseError) && $paymentResponseError!=""){
					  //pr($PaypalResponce);
					 echo '<p class="error">'.$paymentResponseError."</p>";
					  echo '<p class="error">Your payment was unsuccessful.  Do you want to continue as a free user?</p> <a href="'.site_url('signup/free_account').'" class="btn redbtn" onclick="return freeAccount();">Free Account</a>';
					 
				  }
				  
				  ?>
                    <div class="pay_method_credit">
					<div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right">
                        <div class="col-md-100"> First Name: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65">
                          <div class="col-md-100">
                            <input type="text" name="first_name" id="first_name" maxlength = "100" class="form-control" value="<?php echo $this->input->post('first_name');?>">
         
		   </div>
                        </div>
                      </div>
					  <div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right">
                        <div class="col-md-100"> Last Name: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65">
                          <div class="col-md-100">
                            <input type="text" name="last_name" id="last_name" maxlength = "100" class="form-control" value="<?php echo $this->input->post('last_name');?>">
         
		   </div>
                        </div>
                      </div>
                      <div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right">
                        <div class="col-md-100"> Credit Card Number: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65">
                          <div class="col-md-100">
                            <input type="text" name="creditCardNumber" id="creditCardNumber" maxlength = "100" class="form-control" value="<?php echo $this->input->post('creditCardNumber');?>">
         
		   </div>
                        </div>
                      </div>
                      <div class="top-margin clearfix">
                        <label class="col-md-35" class="text-right">
                        <div class="col-md-100"> Credit Type: <span class="text-danger">*</span></div>
                        </label>
                        <div class="col-md-65">
                          <div class="col-md-100">
                            <select name="creditCardType" id="creditCardType"  class="form-control" onchange="generateCC()" >
                              <option value="Visa" <?php if($this->input->post('creditCardType') == 'Visa'){ ?> selected="selected" <?php } ?>>Visa</option>
                              <option value="MasterCard" <?php if($this->input->post('creditCardType') == 'MasterCard'){ ?> selected="selected" <?php } ?> >MasterCard</option>
                              <option value="Discover" <?php if($this->input->post('creditCardType') == 'Discover'){ ?> selected="selected" <?php } ?>>Discover</option>
                              <option value="Amex" <?php if($this->input->post('creditCardType') == 'Amex'){ ?> selected="selected" <?php } ?>>American Express</option>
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
                              <option value="<?php echo sprintf("%02d", $i);?>"  <?php if(sprintf("%02d", $i)==$this->input->post('expiry_month')){echo 'selected="selected"';} ?>><?php echo sprintf("%02d", $i);?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="col-md-50 res_space">
                            <select name="expiry_year" class="form-control">
                              <?php for($i = date('Y');$i<=date('Y')+15;$i++) { ?>
                              <option value="<?php echo $i;?>" <?php if($i==$this->input->post('expiry_year')){echo 'selected="selected"';} ?>><?php echo $i;?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="col-md-20 res_space">
                            <input type="text" name="cvv" id="cvv" maxlength = "5" class="form-control" value="<?php echo $this->input->post('cvv');?>">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-100 text-center padding-left-right">
                  <button class="btn arrow_btn" type="submit" id="paid-job-bussiness" >Next </button>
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
        
          </div>
        </div>
      </div>
    </div>
  </div>



 
</div>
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
              
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><a href="#">Risk Free Trial Period</a></td>
              <td class="table_item"><span>14 Days</span></td>
              <td class="table_item"><span>14 Days</span></td>
             
            </tr>
            <tr>
              <td><a href="#">Leads, Contacts, Deals and Tasks</a></td>
              <td>Unlimited</td>
              <td>Unlimited</td>
              
            </tr>
            <tr>
              <td><a href="#">Document Storage</a></td>
              <td>2GB/User</td>
              <td>2GB/User</td>
            
            </tr>
            <tr>
              <td><a href="#">Mobile apps</a></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
              
			  
            </tr>
            <tr>
              <td><a href="#">Mobile apps</a></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
              
            </tr>
            <tr>
              <td><a href="#">Mobile apps</a></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
              <td><img src="<?php echo SITE_THEME;?>default/assets/images/mark.png" alt="" /></td>
         
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
 var plans = <?php echo $planJson;?>
var myObj = <?php echo $planJsonObject;?>

function DownGradePlan(){
	var PlanID = $("#downGradePlanID").val();
	
	if(PlanID == ''){
	 alert("Please select plan");
	 return false;
	}

	if (confirm("Are you sure you want to downgrade Plan ?")) {
		$.ajax({	
			type: "POST",
			url:  "<?php echo site_url('pricing/downgrade');?>",	
			data: {PlanID:PlanID},
			dataType: "json",	
			success: function(resp){
				if(resp == '1') {
				
					window.location.href = '<?php echo site_url("pricing/paymentconfirmation")?>';
				}
					
			}
		});
		
	}
	

}


  $(function() {
    $( "#slider" ).slider({
      range: "min",
      min:1,
	  step: 1,
	  value:1,
      max:plans.length,      
      slide: function( event, ui ) {
		currentplan=plans[ui.value-1];
			var userSubscriptionPlanprice = myObj[currentplan]['price'];
			$( "#keys_jc_bx" ).val(myObj[currentplan]['key']);
			$( "#location_jc_bx" ).val(myObj[currentplan]['locaion']);
			$( "#key-location-amount-jc" ).html(myObj[currentplan]['price']);
			$( "#ProductPlanID" ).val(currentplan);	
			$("#PaymentInfo").html("Total Amount : $"+userSubscriptionPlanprice);
			var UserID = '<?php echo $userID;?>';
			CustomPaypalField =  UserID + "|"+currentplan;
			$("#paypalSubscriptionAmount").val(userSubscriptionPlanprice);
			$("#paypalCustom").val(CustomPaypalField);
      },
		change: function( event, ui ) {
			currentplan=plans[ui.value-1];
			var userSubscriptionPlanprice = myObj[currentplan]['price'];
			
			$("#PaymentSection").show();
			$("#DownGradeSection").hide();
			$("#downGradePlanID").val('');
			
				
				
				//alert(userSubscriptionPlanprice);
			
			$( "#keys_jc_bx" ).val(myObj[currentplan]['key']);
			$( "#location_jc_bx" ).val(myObj[currentplan]['locaion']);
			$( "#key-location-amount-jc" ).html(myObj[currentplan]['price']);
			$( "#ProductPlanID" ).val(currentplan);
			
			$("#PaymentInfo").html("Total Amount : $"+userSubscriptionPlanprice);
			var UserID = '<?php echo $userID;?>';
			CustomPaypalField =  UserID + "|"+currentplan;
			$("#paypalSubscriptionAmount").val(userSubscriptionPlanprice);
			$("#paypalCustom").val(CustomPaypalField);
	   }
    });
	
	$("#keys_jc_bx").blur(function() {
		   if($(this).val()>40){
			alert('Please contact to Site Admin for more then 40 keys');
			$( "#slider" ).slider('value','1');
		   }else{   
			$( "#slider" ).slider('value', $(this).val());
		   }
	});
	$("#location_jc_bx").blur(function() {    
		   if($(this).val()>8){
				alert('Please contact to Site Admin for more then 8 Location');
				$( "#slider" ).slider('value','1');
		   }else{   
				//$( "#slider" ).slider('value', $(this).val());
				 for (var i=0;i<plans.length;i++) {
					currentplan=plans[i];
					if($("#location_jc_bx").val()==myObj[currentplan]['locaion']){					
					//	$("#keys_jc_bx").val(myObj[currentplan]['key'])
						$( "#slider" ).slider('value', myObj[currentplan]['key']);
					
					}
	
				}
		   }
	});
		
  });
  </script>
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



function showPlan(val){
	if(val == '6'){
		$("#custom-slider-jc-plan").slideUp('slow');
		var UserID = '<?php echo $userID;?>';
			CustomPaypalField =  UserID + "|6";
			$("#paypalSubscriptionAmount").val('<?php echo $professional_user_plan_price;?>');
			$("#paypalCustom").val(CustomPaypalField);
		//$("#custom-slider-jc-plan").hide();
	}else {
	
		
	
		$('.job-paid-plan').find('.pricing-cost').removeClass('active-plan');
		//$("#custom-slider-jc-plan").show();
		$("#custom-slider-jc-plan").slideDown('slow');
		//alert(val);
		currentplan=plans[0];
		 for (var i=0;i<plans.length;i++) {
					currentplanC=plans[i];
					if(val==myObj[currentplanC]['key']){
						currentplan=plans[i];
					}
		}			
		$( "#slider" ).slider('value', myObj[currentplan]['key']);
		//	$( "#slider" ).slider('value', '5');
		//currentplan=plans[0];
		/*$( "#keys_jc_bx" ).val(myObj[currentplan]['key']);
		$( "#location_jc_bx" ).val(myObj[currentplan]['locaion']);
		$( "#key-location-amount-jc" ).html(myObj[currentplan]['price']);    
		$( "#ProductPlanID" ).val(currentplan);
		$("#PaymentInfo").html("Total Amount : $"+myObj[currentplan]['price']);
		var UserID = '<?php echo $userID;?>';
		
			CustomPaypalField =  UserID + "|"+currentplan;
			$("#paypalSubscriptionAmount").val(myObj[currentplan]['price']);
			$("#paypalCustom").val(CustomPaypalField);*/
	}
}
function setCustomValue(){
		var UserID = '<?php echo $userID;?>';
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
showPlan(<?php echo $selectedPlan;?>);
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
				
				if(id=='LIGHT USER' || id=='Light User' || id=='LITE USER' || id=='Lite User' ){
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
	
	function checkPayment(){
	
		var userUsedKeys = '<?php echo $userUsedKeys;?>';
		var TotalKeys = '<?php echo $userTotalKeys;?>';
		var creditCardNumber = $("#creditCardNumber").val();
		var creditCardType = $("#creditCardType").val();
		var first_name = $("#first_name").val();
		var last_name = $("#last_name").val();
		var cvv = $("#cvv").val();	
		
		if(first_name == ''){			
			alert("Please enter first name ");
			return false;
		
		}
		if(last_name == ''){			
			alert("Please enter last name");
			return false;
		
		}
		if(creditCardNumber == ''){			
			alert("Please enter credit card number");
			return false;
		
		}
		if(creditCardType == ''){
			alert("Please select credit card type");
			return false;
		
		}
		 if(cvv == ''){
			alert("Please enter cvv value");
			return false;
		
		} 
		
		if($("#keys_jc_bx").val() <= userUsedKeys) {		
			alert("You own "+userUsedKeys+"/"+TotalKeys+" keys.  Please remove a user key from your chain to downgrade")
			return false;
		}
		
		if($("#ProductPlanID").val()==''){	
			alert("Please select Plan");
			return false;
		}
		return true;
	
	}
	function checkPay(){
	
		if($("#paypalCustom").val()==''){	
			alert("Please select Plan");
			return false;
		}
		return true;
	
	}
	function freeAccount() {
		if (confirm("Are you sure you want to continue with free account ?")) {
		return true;
		}
		return false;
	}
	
</script>