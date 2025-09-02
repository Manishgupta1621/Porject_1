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
   
    <li class="active"><a href="#"><span class="number">5</span>
      <div class="step_name"><span>Step five</span>Plans & Payment</div>
      </a></li>
    <li><a href="#"><span class="number">6</span>
      <div class="step_name"><span>Step six</span>Confirmation</div>
      </a></li>
  </ul>
  <div class="keys-description-pricing-page"><h2>KEYS:</h2>
<span>Think of keys as just that – a physical key give you access into a building whereas a key in job Or give you access to a company’s location. By having access with the key you are then able to see information relative to that companies location.
</span>
</div>
<div class="location-description-pricing-page">
<h2>LOCATIONS:</h2>
<span>
Just as in brick-and-mortar, can be thought of as a
digital office building that you must have a key to access. While many companies will only have one location one company may have many locations across the United States.</span>
</div>
  <div class="price_heading">
    <h3 class="main_title">select a plan</h3>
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
      <div class="col-md-33 col-sm-33 col-xs-100 job-paid-plan">
        <div class="pricing-cost <?php echo $planSelected;?> calcPlan" data-productID="<?php echo $plan['ID'];?>" >
          <h5><?php echo $plan['Name'];?></h5>
          <h1><span><sup>$</sup><?php echo $plan['Price'];?></span></h1>
          <h6>Per user/Month</h6>
          <p>Basic sales tracking and customer management for up to 5 users</p>
          <a href="javascript:void(0)" onclick="showPlan('<?php echo  $plan['ID'];?>')">Select Plan</a> </div>
      </div>
      <?php  } } 
	   $planJson = rtrim($planJson,",");
	   $planJsonObject = rtrim($planJsonObject," ,");
		$planJson.="];";
		$planJsonObject.=" };";
	  } ?>
      <div class="col-md-33 col-sm-33 col-xs-100 custom-package-plan">
        <div class="pricing-cost <?php echo $planSelected;?>"  >
          <h5>Custom Package</h5>
          <h1><span><sup>Starting&nbsp;from&nbsp;$</sup>49.00</span></h1>
          <h6>Per user/Month</h6>
          <div class="after_select"> 
          <div class="cost_sub">Key Package: <span id="display_custom_key_package">1 Key</span></div>
          <div class="cost_sub">Location  Package: <span id="display_custom_Location_package">1 Location</span></div> <div class="clear"></div>
          </div>
          <a class="" href="javascript:void(0)" onclick="showPlan('none')">Modify</a> </div>
      </div>
      
    </div>
    <div class="features_light_box_trigger"> <a class="" href="#" data-modal-id="popup2">Click here to see detailed comparison</a> </div>
  </div> 
  <div class="pricing_additional">
    <p class="regular">No need to choose a plan now. Start your some featured with free account today. No credit card required.</p>
    <p class="regular">Talk to sales at <a href="tel:1-855-964-1010"> +1-855-964-1010</a></p>
  </div>
    <div id="custom-slider-jc-plan" style="display:none;">
 <div class="sliderHeadingContent">
<label>Sign up for Job Capper by choosing a package below</label>
<p>Use The Slider to choose the right package for you</p>
</div> 
<div class="col-md-100 text-center">

<div id="slider"></div>

<div class="col-md-100 text-center">
<div class="priceDatadisplay"><label class="currncyIcon">$</label><span class="amtCount" id="key-location-amount-jc"></span><label class="mnthDisplay">/Month</label></div>
</div>
<div class="inputOuterprice">
<div class="label-group-one">
<label> KEYS:</label>
<input class="first-left-input number_only" type="text" id="keys_jc_bx" value="">
</div>
<div class="label-group-two">
<label> LOCATIONS:</label>
<input class="second-right-input number_only" type="text" id="location_jc_bx" value="">
</div>
</div>
</div>

</div>
<div class="coupon-code-main-div">
  <div class="coupon-code-input-outer">
<p  id="promo_code_msg"></p>
Coupon Code : <input type="text" name="coupen_code" id="coupen_code" value=""> <input type="button" name="" value="Apply" onclick="check_coupon_code();" class="redbtn coupon-code-btn">
<input type="hidden" name="coupen_code_plan_id" id="coupen_code_plan_id" >
  </div>

<div id="couponcode_offer" style="display:none;" class="couponcode-offer"> 
	
	<div class="col-md-100">
			<div class="col-md-70"><p >	Total Amount : $0.00 </p>
			<p id="sub_amount"><del>Total Amount : $0.00</del></p></div>
			<div class="col-md-30"><input type="button" value="Proceed" id="coupen_code_process" name="coupen_code_process" class="redbtn coupon-code-btn" onclick="proceed_coupon_code()"></div>
	</div>
	
	

	
</div>

</div>


<?php /*<div >
<p id="promo_code_msg"></p>
Coupon Code : <input type="text" name="coupen_code" id="coupen_code" value=""> <input type="button" name="" value="Apply" onclick="check_coupon_code();">
<div id="couponcode_offer" style="display:none;"> 
Total Amount : $0.00 <input type="button" name="coupen_code_process" id="coupen_code_process" value="Proceed">
</div>

</div>*/?>
  <div class="payed_details" id="without_couponcode">
    <h3 class="main_title">Select payment mode</h3>
    <p id="PaymentInfo">Total Amount: <b>$0.00</b></p>
    <div class="accordion">
      <div class="accordion-section"> <a class="accordion-section-title" href="#accordion-1"><img src="<?php echo SITE_THEME;?>default/assets/images/paypal_logo.png" alt="" />paypal</a>
        <div id="accordion-1" class="accordion-section-content">
          <form name="frm_paypal_ipn" action="<?php echo PAYPAL_URL;?>" method="post" id="frm_paypal_ipn">
            <input type="hidden" name="business" value="<?php echo PAYPAL_BUSINESS_EMAIL;?>" />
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
      <div class="accordion-section"> <a class="accordion-section-title" href="#accordion-2">Credit card</a>
        <div id="accordion-2" class="accordion-section-content">
          <form name="DoDirectPaymentForm" id="DoDirectPaymentForm" method="post" action="<?php //echo site_url('signup/checkout');?>" class="half_label">
            <div class="confirm_code_box confirm_code_box2">
              <input type="hidden" name="planID"  id="ProductPlanID">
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


  $(function() {
    $( "#slider" ).slider({
      range: "min",
      min:1,
	  step: 1,
	  value:1,
      max:plans.length,      
      slide: function( event, ui ) {
		currentplan=plans[ui.value-1];
		$( "#keys_jc_bx" ).val(myObj[currentplan]['key']);
		$( "#location_jc_bx" ).val(myObj[currentplan]['locaion']);
		$( "#key-location-amount-jc" ).html(myObj[currentplan]['price']);
		$( "#ProductPlanID" ).val(currentplan);	
		$("#PaymentInfo").html("Total Amount : $"+myObj[currentplan]['price']);
			var UserID = '<?php echo $this->session->userdata('signup_user_id');?>';
			CustomPaypalField =  UserID + "|"+currentplan;
			$("#paypalSubscriptionAmount").val(myObj[currentplan]['price']);
			$("#paypalCustom").val(CustomPaypalField);
			coupon_code_hide();
			$("#coupen_code_plan_id").val(currentplan);
      },
		change: function( event, ui ) {
	   currentplan=plans[ui.value-1];
			$( "#keys_jc_bx" ).val(myObj[currentplan]['key']);
			$( "#location_jc_bx" ).val(myObj[currentplan]['locaion']);
			$( "#key-location-amount-jc" ).html(myObj[currentplan]['price']);
			$( "#ProductPlanID" ).val(currentplan);
			$("#PaymentInfo").html("Total Amount : $"+myObj[currentplan]['price']);
			var UserID = '<?php echo $this->session->userdata('signup_user_id');?>';
			CustomPaypalField =  UserID + "|"+currentplan;
			$("#paypalSubscriptionAmount").val(myObj[currentplan]['price']);
			$("#paypalCustom").val(CustomPaypalField);
			coupon_code_hide();
			$("#coupen_code_plan_id").val(currentplan);
	   }
    });
	
	$("#keys_jc_bx").keyup(function() {
		   if($(this).val()>40){
			alert('Please contact to Site Admin for more then 40 keys');
		   }else{   
			$( "#slider" ).slider('value', $(this).val());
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
</script> 
<script>
function showPlan(val){
	
	if(val == '6'){
	$("#custom-slider-jc-plan").slideUp('slow');
	//	$("#custom-slider-jc-plan").hide();
			var UserID = '<?php echo $userID;?>';
			CustomPaypalField =  UserID + "|6";
			$("#paypalSubscriptionAmount").val('<?php echo $professional_user_plan_price;?>');
			$("#paypalCustom").val(CustomPaypalField);
			$("#coupen_code_plan_id").val('6');
		
	}else {
	$('.job-paid-plan').find('.pricing-cost').removeClass('active-plan');
		//$("#custom-slider-jc-plan").show();
		$("#custom-slider-jc-plan").slideDown('slow');
		currentplan=plans[0];
		$( "#keys_jc_bx" ).val(myObj[currentplan]['key']);
		$( "#location_jc_bx" ).val(myObj[currentplan]['locaion']);
		$( "#key-location-amount-jc" ).html(myObj[currentplan]['price']);    
		$( "#ProductPlanID" ).val(currentplan);
		$("#PaymentInfo").html("Total Amount : $"+myObj[currentplan]['price']);
			var UserID = '<?php echo $this->session->userdata('signup_user_id');?>';
			CustomPaypalField =  UserID + "|"+currentplan;
			$("#paypalSubscriptionAmount").val(myObj[currentplan]['price']);
			$("#paypalCustom").val(CustomPaypalField);
			coupon_code_hide();
			$("#coupen_code_plan_id").val(currentplan);
	}
}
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
					if (confirm("Are you sure you want to join as Lite user?")) {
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
	
	function coupon_code_hide(){
		$("#promo_code_msg").html('');
		$("#couponcode_offer").slideUp('slow');
		$("#coupen_code").val('');
		$("#without_couponcode").slideDown('slow');
	}
	function check_coupon_code() {
		if($("#coupen_code_plan_id").val() == ''){
			alert("Please select plan");
			return false;
		}
		jQuery(document).ajaxStart(function () {   		
			ajaxindicatorstart('loading data.. please wait..');
		}).ajaxStop(function () {		
			ajaxindicatorstop();
		});
		$.ajax({
			url: "<?php echo site_url('signup/check_coupon_code');?>",
			type: "POST",
			data: {coupen_code: $("#coupen_code").val()},
			success: function(response) {
				if (response == 'TRUE') {
					$("#promo_code_msg").removeClass('error');
					$("#promo_code_msg").addClass('succeess');
					$("#promo_code_msg").html('Coupon Code applied Successfully');
					$("#without_couponcode").slideUp('slow');
					$("#couponcode_offer").slideDown('slow');
					$(".coupon-code-main-div").addClass('marginBottom30');
					$("#sub_amount").html("<del>"+$("#PaymentInfo").html()+"</del>")
					
				}else {
					$("#promo_code_msg").html('Please enter a valid Coupon Code');
					$("#promo_code_msg").addClass('error');
					//$("#without_couponcode").show();
					$("#without_couponcode").slideDown('slow');
					$("#couponcode_offer").slideUp('slow');
					$(".coupon-code-main-div").removeClass('marginBottom30');
					
				
				}			
		    }
	   });
    }

	function proceed_coupon_code() {
		if($("#coupen_code_plan_id").val() == ''){
			alert("Please select plan");
			return false;
		}	
		jQuery(document).ajaxStart(function () {   		
			ajaxindicatorstart('loading data.. please wait..');
		}).ajaxStop(function () {		
			ajaxindicatorstop();
		});
		$.ajax({
			url: "<?php echo site_url('signup/proceed_coupon_code');?>",
			type: "POST",
			data: {coupen_code: $("#coupen_code").val(),planID:$("#coupen_code_plan_id").val()},
			success: function(response) {
				if (response == 'TRUE') {					
					window.location.href = '<?php echo site_url('profile');?>';					
				}else {
					alert("Waiting...");
				}			
		    }
	   });
    }

	function ajaxindicatorstart(text){
	if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){
		jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');
		}
		jQuery('#resultLoading').css({
			'width':'100%',
			'height':'100%',
			'position':'fixed',
			'z-index':'10000000',
			'top':'0',
			'left':'0',
			'right':'0',
			'bottom':'0',
			'margin':'auto'
		});			
		jQuery('#resultLoading .bg').css({
			'background':'#000000',
			'opacity':'0.7',
			'width':'100%',
			'height':'100%',
			'position':'absolute',
			'top':'0'
		});		
		jQuery('#resultLoading>div:first').css({
			'width': '250px',
			'height':'75px',
			'text-align': 'center',
			'position': 'fixed',
			'top':'0',
			'left':'0',
			'right':'0',
			'bottom':'0',
			'margin':'auto',
			'font-size':'16px',
			'z-index':'10',
			'color':'#ffffff'
		});
	    jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeIn(300);
	    jQuery('body').css('cursor', 'wait');
	}
	function ajaxindicatorstop(){
	    jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeOut(300);
	    jQuery('body').css('cursor', 'default');
	}	
	
	
</script>