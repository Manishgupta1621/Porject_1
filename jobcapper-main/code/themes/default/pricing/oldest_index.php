<?php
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
$generateCC = '';

if(ACTIVE_PAYMENT_CREDIT_CARD_PROCESSOR == 'PAYPAL'){
	if(PAYPAL_MODE == 'Test'){
		$generateCC = 'onchange="generateCC()"';
	
	}

}elseif(ACTIVE_PAYMENT_CREDIT_CARD_PROCESSOR == 'AUTHORIZED'){
	
	if(AUTHORIZED_PAYMENT_GATEWAY_MODE == 'Test'){
		$generateCC = 'onchange="generateCC()"';
	}

}?>
<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/price.css" media="screen">
<script type="text/javascript" src="<?php echo SITE_THEME;?>default/assets/js/accordion.js"> </script>
<link href='//fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800' rel='stylesheet' type='text/css'>
<section class="pricing_wraper">

<div class="container">
  <h3 class="subtitle">Change Plan</h3>
  <?php if($this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR && $this->session->userdata('user_id')!="" ) { ?>
  <div class="activity_block">
    <div class="col-md-100">
      <h3 class="main_title">CURRENT SUBSCRIPTION</h3>
      <div class="subs_details_parent">
        <div class="subs_details">
          <div class="subs_row">
            <label>Subscription Plan:</label>
            <?php 
				if($this->session->userdata('UserRoleID')==USER_ROLE_FREE_USER){
				echo getUserRoleName($this->session->userdata('UserRoleID'));
				}else { echo $UserSubscription['Name']; };?>
          </div>
          <div class="subs_row">
            <label>Subscription Price :</label>
            $
            <?php  if($this->session->userdata('UserRoleID')==USER_ROLE_FREE_USER){ echo '0.00'; } else { echo $UserSubscription['Price']; };?>
            /Month </div>
          <?php if($this->session->userdata('UserRoleID')!=USER_ROLE_FREE_USER){ ?>
          <div class="subs_row">
            <label>Subscription End Date :</label>
            <?php echo mdate($this->config->item('dateFormatString'),strtotime($UserSubscription['EndDate']));?>
            <div class="upgrade-my-account-subscription cancel-subscription"><a   href="<?php echo site_url('profile/cancel_subscription');?>" onclick="return confirm('Are you sure you want to Cancel Subscription?');" class="btn">Cancel Plan</a></div>
          </div>
          <div class="subs_row"><a href="<?php echo site_url('dashboard/manage');?>" >Manage Keys & Locations</a></div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
  <?php } ?>
  <div id="custom-slider-jc-plan" style="display:block;">
    <div class="sliderHeadingContent">
      <?php if($userID!="") { ?>
      <label>Upgrade Account for JobCapper by choosing a package below</label>
      <?php }else { ?>
      <label>Sign up for JobCapper by choosing a package below</label>
      <?php } ?>
      <p>Use The Slider to choose the right package for you</p>
      <p>*A plan of $25 or more will remove the limit of 5 People, Vendors, Clients, and Jobs.</p>
    </div>
    <div class="col-md-100 text-center">
      <div id="slider"></div>
      <div class="col-md-100 text-center clearfix">
        <div class="priceDatadisplay">
          <label class="currncyIcon">$</label>
          <span class="amtCount" id="key-location-amount-jc"></span>
          <label class="mnthDisplay">/Month</label>
        </div>
        <?php if($userID!="") { ?>
        <div id="plan-payment-free-account"><a href="<?php echo site_url('pricing/free_account');?>" class="btn greenbtn" onclick="
        
        ">Free Account &nbsp;<i class="fa fa-chevron-right"></i></a></div>
        <?php } ?>
      </div>
      <div class="col-md-80 col-md-offset-10 col-sm-90 col-sm-offset-5 col-xs-90 col-xs-offset-5" id="keylocationBox">
        <div class="col-md-48 col-sm-48 col-xs-100 top-margin">
          <div class="slider_content_row_2">
            <label> KEYS:</label>
            <div class="slider_txtfield">
              <input class="first-left-input number_only" type="text" id="keys_jc_bx" name="keys_jc_bx"  value="<?php echo $this->input->post('keys_jc_bx');?>">
              <input type="hidden" name="downGradePlanID" id="downGradePlanID">
              <input  type="hidden" id="SubscriptionAmount" name="SubscriptionAmount" value="" >
              <div class="clear"></div>
            </div>
          </div>
          <div class="clear"></div>
          <p class="text-left">Think of keys as just that – a physical key give you access into a building whereas a key in job Or give you access to a company’s location. By having access with the key you are then able to see information relative to that companies location.</p>
        </div>
        <div class="col-md-48 col-md-offset-2 col-sm-50 col-sm-offset-2 col-xs-100 col-xs-offset-0 top-margin">
          <div class="slider_content_row_2">
            <label> LOCATIONS:</label>
            <div class="slider_txtfield">
              <input class="second-right-input number_only" type="text" id="location_jc_bx" name="location_jc_bx" value="<?php echo $this->input->post('location_jc_bx');?>" >
              <div class="clear"></div>
            </div>
          </div>
          <div class="clear"></div>
          <p class="text-left">Just as in brick-and-mortar, can be thought of as a digital office building that you must have a key to access. While many companies will only have one location one company may have many locations across the United States.</p>
        </div>
      </div>
    </div>
  </div>
  <div class="price_heading"> </div>
  <div class="scheme_boxes">
    <?php 
//pr($subscriptionPlans);
	if(isset($subscriptionPlans) && is_array($subscriptionPlans) && count($subscriptionPlans)>0){ 
	  
		foreach($subscriptionPlans as $plan){
			
			if($plan['ID'] != '5'  ){ ?>
    <div class="scheme_blocks">
      <?php
			 //echo "<pre>";print_r($plan);?>
      <div class="scheme_blocks_name">
        <?php
			if($plan['ID'] == PRICING_PLAN_FREE_ACCOUNT  ){
				echo PRICING_PLAN_FREE_ACCOUNT_TEXT;
			 }elseif($plan['ID'] == PRICING_PLAN_SINGLE_ACCOUNT){
				echo PRICING_PLAN_SINGLE_ACCOUNT_TEXT;
			 }elseif($plan['ID'] == PRICING_PLAN_SMALL_BUSINESS_ACCOUNT){
				echo PRICING_PLAN_SMALL_BUSINESS_ACCOUNT_TEXT;
			 }elseif($plan['ID'] == PRICING_PLAN_PROFESSIONALL_ACCOUNT){
				echo PRICING_PLAN_PROFESSIONALL_ACCOUNT_TEXT;
			 }else {
			 echo $plan['Name'];
			 
			 }
			 
			 
			 ?>
      </div>
      <?php if($plan['ID'] ==  1) { ?>
      <h1><strong>$0.00</strong></h1>
      <?php } else { ?>
      <h1><strong><sup>$</sup><?php echo $plan['Price'];?></strong></h1>
      <?php } ?>
      <ul>
        <li><?php echo $plan['KeyLimit'];?>
          <?php if($plan['KeyLimit']>1){
				echo 'keys';
				}else{
					echo 'key';
				}?>
        </li>
        <li><?php echo $plan['LocationLimit'];?>
          <?php if($plan['LocationLimit']>1){
					echo 'locations';
				}else{
					echo 'location';
				}?>
        </li>
        <li>
          <?php if($plan['ID'] ==  1) { echo '5';} else { echo 'Unlimited';}?>
          Jobs</li>
        <li>
          <?php if($plan['ID'] ==  1) { echo '5';} else { echo 'Unlimited';}?>
          Leads</li>
        <li>
          <?php if($plan['ID'] ==  1) { echo '5';} else { echo 'Unlimited';}?>
          clients</li>
        <li>
          <?php if($plan['ID'] ==  1) { echo '5';} else { echo 'Unlimited';}?>
          vendors</li>
        <li>
          <?php if($plan['ID'] ==  1) { echo '5';} else { echo 'Unlimited';}?>
          Payments</li>
        <!--<li><?php //if($plan['ID'] ==  1) { echo '5';} else { echo 'Unlimited';}?> Jobs</li>-->
      </ul>
      <div class="collaspe_trigger_down">More &nbsp;<i class="fa fa-chevron-down"></i></div>
      <div class="collaspe_trigger_up">Less &nbsp;<i class="fa fa-chevron-up"></i></div>
    </div>
    <?php } } } ?>
    <?php /*<div class="scheme_blocks">
      <h1><strong><sup>$</sup>50.00</strong></h1>
      <ul>
        <li>10 keys</li>
        <li>2 locations</li>
        <li>5 vendors</li>
        <li>5 clients</li>
        <li>5 Jobs</li>
        <li>10 keys</li>
        <li>2 locations</li>
        <li>5 vendors</li>
        <li>5 clients</li>
        <li>5 Jobs</li>
      </ul>
      <div class="collaspe_trigger_down">More &nbsp;<i class="fa fa-chevron-down"></i></div>
      <div class="collaspe_trigger_up">Less &nbsp;<i class="fa fa-chevron-up"></i></div>
    </div>*/?>
  </div>
  <div class="pricing_columns">
    <div class="row">
      <?php
$planJson = '[';
$planJsonObject = '{'; 
$planJsonKeyObject = '{';
$planJsonLocationObject = '{';
    $professional_user_plan_price = '200';

	  if(isset($subscriptionPlans) && is_array($subscriptionPlans) && count($subscriptionPlans)>0){ 
	  
		foreach($subscriptionPlans as $plan){
			if($plan['ID'] == 6) {
				$professional_user_plan_price = $plan['Price'];
			}
			if($plan['ID'] != '1' && $plan['ID'] != '5'  ){
				$planJson.='"'.$plan['ID'].'",';
				$planJsonObject.=$plan['ID'].': {key: '.$plan['KeyLimit'].', location: '.$plan['LocationLimit'].', price: '.$plan['Price'].' }, '; 
				$planJsonKeyObject.=$plan['KeyLimit'].': {ID: '.$plan['ID'].',key: '.$plan['KeyLimit'].', location: '.$plan['LocationLimit'].', price: '.$plan['Price'].' }, '; 
				$planJsonLocationObject.=$plan['LocationLimit'].': {ID: '.$plan['ID'].',key: '.$plan['KeyLimit'].', location: '.$plan['LocationLimit'].', price: '.$plan['Price'].' }, '; 				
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
	   $planJsonKeyObject = rtrim($planJsonKeyObject," ,");
	   $planJsonLocationObject = rtrim($planJsonLocationObject," ,");
		$planJson.="];";
		$planJsonObject.=" };";
		$planJsonKeyObject.=" };";
		$planJsonLocationObject.=" };";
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
  <?php if($userID!="") { ?>
  <div class="payed_details">
    <h3 class="main_title">Select payment mode</h3>
    <p id="PaymentInfo">Total Amount: <b>$0.00</b></p>
    <div class="accordion" id="PaymentSection"> <a class="accordion-section-title" href="#accordion-1"><img src="<?php echo SITE_THEME;?>default/assets/images/paypal_logo.png" alt="" />paypal</a>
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
          <input type="hidden" name="a3"  id="paypalSubscriptionAmount"/>
          <input type="hidden" name="p3" value="1" />
          <input type="hidden" name="t3" value="M" />
          <div class="row">
            <div class="col-md-100 text-center padding-left-right">
              <button class="btn arrow_btn_green" type="submit" id="">Pay with Paypal </button>
            </div>
          </div>
        </form>
      </div>
      <a class="accordion-section-title" href="#accordion-2" >Credit card</a>
      <div id="accordion-2" class="accordion-section-content" <?php   if(isset($paymentResponseError) && $paymentResponseError!=""){?> style="display:block;" <?php }?>>
        <form name="DoDirectPaymentForm" id="DoDirectPaymentForm" method="post" action="<?php //echo site_url('signup/checkout');?>" class="half_label" onsubmit="return checkPayment();">
          <div class="">
            <input type="hidden" name="planID"  id="ProductPlanID">
            <input type="hidden" name="KeyLimitPlanID"  id="KeyLimitPlanID">
            <input type="hidden" name="LocationLimitPlanID"  id="LocationLimitPlanID">
            <input type="hidden" name="KeyValue"  id="KeyValue">
            <input type="hidden" name="LocationValue"  id="LocationValue">
            <div class="row">
              <div class="col-md-100">
                <?php 
				  if(isset($paymentResponseError) && $paymentResponseError!=""){
					  //pr($PaypalResponce);
					 echo '<p class="text-center error">'.$paymentResponseError."</p>";
					  echo '<p class="text-center error">Your payment was unsuccessful.  Do you want to continue as a free user?</p> <p class="text-center"><a href="'.site_url('pricing/free_account').'" class="btn greenbtn" onclick="return freeAccount();">Free Account</a></p>';
				  }
				  
				  ?>
                <div class="col-md-50 col-sm-50 col-xs-100">
                  <div class="pay_method_credit">
                    <h3 class="text-center">Billing Info</h3>
                    <div class="top-margin clearfix">
                    <div class="slider_content_row_2">
                      <label class="col-md-35"> First Name: <span class="text-danger">*</span> </label>
               
                        <div class="col-md-100">
                          <div class="slider_txtfield"><input type="text" name="first_name" id="first_name" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('first_name')) { echo $this->input->post('first_name');} else { echo $userInfo[0]['FirstName'];}?>"></div>
                        </div>
                 
                    </div>
                    </div>
                    
                    
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> Last Name: <span class="text-danger">*</span> </label>
              
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" name="last_name" id="last_name" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('last_name')) { echo $this->input->post('last_name');} else { echo $userInfo[0]['LastName'];}?>"></div>
                        </div>
              
                    </div></div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> Email: <span class="text-danger">*</span> </label>
                    
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" name="email_address" id="email_address" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('email_address')) { echo $this->input->post('email_address');} else { echo $userInfo[0]['UserEmail'];}?>"></div>
                        </div>
               
                    </div></div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> Phone Number: <span class="text-danger">*</span> </label>
           
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" name="phone_number" id="phone_number" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('phone_number')) { echo $this->input->post('phone_number');} else { echo $userInfo[0]['AreaCode']."-".$userInfo[0]['Number'];}?>"></div>
                        </div>
                  
                    </div></div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> Address: <span class="text-danger">*</span> </label>
              
                        <div class="col-md-100">
                          <div class="slider_txtfield"><input type="text" name="customer_address" id="customer_address" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('customer_address')) { echo $this->input->post('customer_address');} else { echo $userInfo[0]['AddressLine1'];}?>"></div>
                        </div>
                
                    </div></div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> City: <span class="text-danger">*</span> </label>
             
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" name="customer_city" id="customer_city" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('customer_city')) { echo $this->input->post('customer_city');} else { echo $userInfo[0]['City'];}?>"></div>
                        </div>
                      </div>
                    </div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> State: <span class="text-danger">*</span> </label>
                  
                        <div class="col-md-100">
                          <div class="slider_txtfield"><select class="form-control" name="customer_state">
                            <?php foreach($States as $state) { ?>
                            <option value="<?php echo $state['state_code'];?>"<?php if($this->input->post('customer_state') == $state['state_code'] ||   $state['state_code']==$userInfo[0]['State']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>
                            <?php } ?>
                          </select></div>
                        </div>
                      </div>
                    </div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> Zip Code: <span class="text-danger">*</span> </label>
                  
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" name="customer_zip" id="customer_zip" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('customer_zip')) { echo $this->input->post('customer_zip');} else { echo $userInfo[0]['Zip'];}?>"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-50 col-sm-50 col-xs-100">
                  <div class="pay_method_credit">
                    <h3 class="text-center">Account Info</h3>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> First Name: </label>
    
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" name="shipping_first_name" id="shipping_first_name" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('shipping_first_name')) { echo $this->input->post('shipping_first_name');} else { echo $userInfo[0]['FirstName'];}?>"></div>
                        </div>
                      </div>
                    </div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> Last Name: </label>
              
                        <div class="col-md-100">
                          <div class="slider_txtfield"><input type="text" name="shipping_last_name" id="shipping_last_name" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('shipping_last_name')) { echo $this->input->post('shipping_last_name');} else { echo $userInfo[0]['LastName'];}?>"></div>
                        </div>
                      </div>
                    </div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> Address: </label>
         
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" name="shipping_address" id="shipping_address" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('shipping_address')) { echo $this->input->post('shipping_address');} else { echo $userInfo[0]['AddressLine1'];}?>"></div>
                        </div>
                      </div>
                    </div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> City: </label>
              
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" name="shipping_city" id="shipping_city" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('shipping_city')) { echo $this->input->post('shipping_city');} else { echo $userInfo[0]['City'];}?>"></div>
                        </div>
                      </div>
                    </div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> State: </label>
         
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <select class="form-control" name="shipping_state">
                            <?php foreach($States as $state) { ?>
                            <option value="<?php echo $state['state_code'];?>"<?php if($this->input->post('shipping_state') == $state['state_code']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>
                            <?php } ?>
                          </select></div>
                        </div>
                     
                      </div>
                    </div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> Zip Code: </label>
                  
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" name="shipping_zip" id="shipping_zip" maxlength = "100" class="form-control" value="<?php
							if($this->input->post('shipping_zip')) { echo $this->input->post('shipping_zip');} else { echo $userInfo[0]['Zip'];}?>"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-100 col-sm-100 col-xs-100">
                  <h3 class="text-center">Payment Info</h3>
                  <div class="confirm_code_box">
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> Credit Card Number: <span class="text-danger">*</span> </label>
    
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <input type="text" name="creditCardNumber" id="creditCardNumber" maxlength = "100" class="form-control" value="<?php echo $this->input->post('creditCardNumber');?>"></div>
                        </div>
                      </div>
                    </div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> Credit Type: <span class="text-danger">*</span> </label>
                  
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <select name="creditCardType" id="creditCardType"  class="form-control" <?php echo $generateCC;?> >
                            <option value="Visa" <?php if($this->input->post('creditCardType') == 'Visa'){ ?> selected="selected" <?php } ?>>Visa</option>
                            <option value="MasterCard" <?php if($this->input->post('creditCardType') == 'MasterCard'){ ?> selected="selected" <?php } ?> >MasterCard</option>
                            <option value="Discover" <?php if($this->input->post('creditCardType') == 'Discover'){ ?> selected="selected" <?php } ?>>Discover</option>
                            <option value="Amex" <?php if($this->input->post('creditCardType') == 'Amex'){ ?> selected="selected" <?php } ?>>American Express</option>
                          </select></div>
                        </div>
                      </div>
                    </div>
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35" > Expiry Date: <span class="text-danger">*</span> </label>
            
                        <div class="col-md-30 res_space">
                        <div class="slider_txtfield">  <select name="expiry_month" class="form-control">
                            <?php for($i = 1;$i<=12;$i++) { ?>
                            <option value="<?php echo sprintf("%02d", $i);?>"  <?php if(sprintf("%02d", $i)==$this->input->post('expiry_month')){echo 'selected="selected"';} ?>><?php echo sprintf("%02d", $i);?></option>
                            <?php } ?>
                          </select></div>
                        </div>
                        <div class="col-md-50 res_space">
                         <div class="slider_txtfield"> <select name="expiry_year" class="form-control">
                            <?php for($i = date('Y');$i<=date('Y')+15;$i++) { ?>
                            <option value="<?php echo $i;?>" <?php if($i==$this->input->post('expiry_year')){echo 'selected="selected"';} ?>><?php echo $i;?></option>
                            <?php } ?>
                          </select></div>
                        </div>
                        <div class="col-md-20 res_space">
                          <div class="slider_txtfield"><input type="text" name="cvv" id="cvv" maxlength = "5" class="form-control" value="<?php echo $this->input->post('cvv');?>"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-100 text-center padding-left-right">
                <button class="btn arrow_btn_green" type="submit" id="paid-job-bussiness" >Next </button>
                <!-- <button class="btn btn-action smallbtn marleft blackbtn backScreen" type="button" cla>Cancel</button>--> 
              </div>
            </div>
          </div>
        </form>
      </div>
      <a class="accordion-section-title" href="#accordion-3">banking</a>
      <div id="accordion-3" class="accordion-section-content">
        <form name="" id="" method="post" action="" class="half_label">
          <div class="confirm_code_box confirm_code_box2">
            <div class="row">
              <div class="col-md-100">
                <div class="col-md-100">
                  <div class="pay_method_credit">
                    <div class="top-margin clearfix"><div class="slider_content_row_2">
                      <label class="col-md-35"> select bank: <span class="text-danger">*</span> </label>
                      
                        <div class="col-md-100">
                         <div class="slider_txtfield"> <select name="" class="form-control">
                            <option></option>
                          </select></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-100 text-center padding-left-right">
                <button class="btn arrow_btn_green" type="submit" id="paid-job-bussiness">Next </button>
                <!-- <button class="btn btn-action smallbtn marleft blackbtn backScreen" type="button" cla>Cancel</button>--> 
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
    <div id="DownGradeSection">
      <div class="row">
        <div class="col-md-100 text-center padding-left-right">
          <button class="btn arrow_btn_green" type="button" id="paid-job-bussiness" onclick="DownGradePlan()">DownGrade </button>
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
          <div > </div>
        </div>
      </div>
    </div>
  </div>
  <?php } ?>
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

var planJsonKeyObject = <?php echo $planJsonKeyObject;?>

var planJsonLocationObject = <?php echo $planJsonLocationObject;?>

function DownGradePlan(){
	var PlanID = $("#downGradePlanID").val();
	
	if(PlanID == ''){
	 alert("Please select plan");
	 return false;
	}
		var userUsedKeys = '<?php echo $userUsedKeys;?>';
		var TotalKeys = '<?php echo $userTotalKeys;?>';		
		if(parseInt($("#keys_jc_bx").val()) <= parseInt(userUsedKeys)) {		
			alert("You own "+userUsedKeys+"/"+TotalKeys+" keys.  Please remove a user key from your chain to downgrade")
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
			$("#keylocationBox").hide();			
			$("#PaymentSection").show();
			$("#DownGradeSection").hide();
			$(".payed_details .main_title").show();
			$("#downGradePlanID").val('');
			var lastSubscriotionPlanPrice = '<?php echo $lastSubscriotionPlanPrice;?>';
				var currentPrice = '<?php echo $currentPrice;?>';
				var cal_days_in_month = '<?php echo $cal_days_in_month;?>';
				var numberofDaysLeft = '<?php echo $numberofDaysLeft;?>';
				if(userSubscriptionPlanprice > lastSubscriotionPlanPrice ) { 
				
					userSubscriptionPlanprice = userSubscriptionPlanprice-lastSubscriotionPlanPrice;
					//userSubscriptionPlanprice = userSubscriptionPlanprice/cal_days_in_month*numberofDaysLeft;
					userSubscriptionPlanprice = userSubscriptionPlanprice.toFixed(2);
					
				}else if(lastSubscriotionPlanPrice > userSubscriptionPlanprice ){
				
					userSubscriptionPlanprice = '0.00';
					$("#PaymentSection").hide();
					$("#DownGradeSection").show();
					$(".payed_details .main_title").hide();
					$("#downGradePlanID").val(currentplan);
				
				}else {
					//userSubscriptionPlanprice = userSubscriptionPlanprice/cal_days_in_month*numberofDaysLeft;
					userSubscriptionPlanprice = userSubscriptionPlanprice.toFixed(2);
				}
			
			
			
			
			
			//$( "#keys_jc_bx" ).val(myObj[currentplan]['key']);
			//$( "#location_jc_bx" ).val(myObj[currentplan]['location']);
			$( "#key-location-amount-jc" ).html(myObj[currentplan]['price']);
			$( "#ProductPlanID" ).val(currentplan);	
			$("#PaymentInfo").html("Total Amount : $"+userSubscriptionPlanprice);
			var UserID = '<?php echo $userID;?>';
			CustomPaypalField =  UserID + "|"+currentplan;
			$("#paypalSubscriptionAmount").val(userSubscriptionPlanprice);
			$("#SubscriptionAmount").val(userSubscriptionPlanprice);
			$("#paypalCustom").val(CustomPaypalField);
      },
		change: function( event, ui ) {
		//alert(ui.value)
			$("#keylocationBox").hide();			
			currentplan=plans[ui.value-1];
			
			if(currentplan == 4){
				$("#keylocationBox").show();			
			}
			//alert(currentplan)
			var userSubscriptionPlanprice = myObj[currentplan]['price'];
			var lastSubscriotionPlanPrice = '<?php echo $lastSubscriotionPlanPrice;?>';
			
			$("#PaymentSection").show();
			$("#DownGradeSection").hide();
			$(".payed_details .main_title").show();
			$("#downGradePlanID").val('');
				var cal_days_in_month = '<?php echo $cal_days_in_month;?>';
				var numberofDaysLeft = '<?php echo $numberofDaysLeft;?>';
				
				if(userSubscriptionPlanprice > lastSubscriotionPlanPrice ) { 
				
					userSubscriptionPlanprice = userSubscriptionPlanprice-lastSubscriotionPlanPrice;
					//userSubscriptionPlanprice = userSubscriptionPlanprice/cal_days_in_month*numberofDaysLeft;
					userSubscriptionPlanprice = userSubscriptionPlanprice.toFixed(2);
					
				}else if(lastSubscriotionPlanPrice > userSubscriptionPlanprice ){
				$("#PaymentSection").hide();
					userSubscriptionPlanprice = '0.00';
					$("#DownGradeSection").show();
					$(".payed_details .main_title").hide();
					$("#downGradePlanID").val(currentplan);
				
				}else {
					//userSubscriptionPlanprice = userSubscriptionPlanprice/cal_days_in_month*numberofDaysLeft;
					userSubscriptionPlanprice = userSubscriptionPlanprice.toFixed(2);
				}
				
				//alert(userSubscriptionPlanprice);
			
			//$( "#keys_jc_bx" ).val(myObj[currentplan]['key']);
			//$( "#location_jc_bx" ).val(myObj[currentplan]['location']);
			$( "#key-location-amount-jc" ).html(myObj[currentplan]['price']);
			$( "#ProductPlanID" ).val(currentplan);
			
			$("#PaymentInfo").html("Total Amount : $"+userSubscriptionPlanprice);
			var UserID = '<?php echo $userID;?>';
			CustomPaypalField =  UserID + "|"+currentplan;
			$("#paypalSubscriptionAmount").val(userSubscriptionPlanprice);
			$("#SubscriptionAmount").val(userSubscriptionPlanprice);
			$("#paypalCustom").val(CustomPaypalField);
	   }
    });
	
	$("#keys_jc_bx").keyup(function() {	
			var location_val = $("#location_jc_bx").val();
			var key_val = $("#keys_jc_bx").val();
			
			$("#KeyValue").val(key_val);
			$("#LocationValue").val(location_val);
			keyAmount = calculatekeyPrice(key_val);			
			LocationAmount = calculateLocationPrice(location_val);
			SubscriptionAmount = $("#SubscriptionAmount").val();			
			TotalAmount = parseFloat(keyAmount)+parseFloat(LocationAmount)+parseFloat(SubscriptionAmount);			
			TotalAmount = TotalAmount.toFixed(2);			
			$("#PaymentInfo").html("Total Amount : $"+TotalAmount);
			$("#paypalSubscriptionAmount").val(TotalAmount);
		   
	});
	
	$("#location_jc_bx").keyup(function() {
			var location_val = $("#location_jc_bx").val();
			var key_val = $("#keys_jc_bx").val();
			keyAmount = 	calculatekeyPrice(key_val);
			$("#KeyValue").val(key_val);
			$("#LocationValue").val(location_val);
			LocationAmount = calculateLocationPrice(location_val);
			SubscriptionAmount = $("#SubscriptionAmount").val();			
			TotalAmount = parseFloat(keyAmount)+parseFloat(LocationAmount)+parseFloat(SubscriptionAmount);
			TotalAmount = TotalAmount.toFixed(2);
			$("#PaymentInfo").html("Total Amount : $"+TotalAmount);
			$("#paypalSubscriptionAmount").val(TotalAmount);
			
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
		var UserID = '<?php echo $userID;?>';
			CustomPaypalField =  UserID + "|6";
			$("#paypalSubscriptionAmount").val('<?php echo $professional_user_plan_price;?>');
			$("#paypalCustom").val(CustomPaypalField);
			//$("#custom-slider-jc-plan").hide();
	}else {
		if(planJsonKeyObject[val]== undefined){
				//alert("Key is not exits");
				$( "#slider" ).slider('value', "0");
				//return false;
			}else {
				$.map(plans, function(item, key) {				
				if(item==planJsonKeyObject[val]['ID'] &&  planJsonKeyObject[val]['ID'] != undefined){
					$( "#slider" ).slider('value', key);
				}				
				});
			}		
	
		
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
					$('.payed_details .main_title').show();
				}	
				setCustomValue();
		
		});
		$('#job-payment-with-credit').click(function(){
			$('#DoDirectPaymentForm').show();
			$('#frm_paypal_ipn').hide();
		});
		
		$('#SelectOptionPackage').click(function(){	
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
			$('.payed_details .main_title').show();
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
		if(parseInt($("#keys_jc_bx").val()) <= parseInt(userUsedKeys)) {		
			alert("You own "+userUsedKeys+"/"+TotalKeys+" keys.  Please remove a user key from your chain to downgrade")
			return false;
		}
		var creditCardNumber = $("#creditCardNumber").val();
		var creditCardType = $("#creditCardType").val();
		var first_name = $("#first_name").val();
		var last_name = $("#last_name").val();
		var cvv = $("#cvv").val();	
		var last_name = $("#last_name").val();
		var customer_city = $("#customer_city").val();
		var customer_address = $("#customer_address").val();
		var customer_zip = $("#customer_zip").val();
		if(first_name == ''){			
			alert("Please enter first name ");
			return false;
		
		}
		if(customer_address == ''){			
			alert("Please enter address ");
			return false;
		
		}
		if(customer_city == ''){			
			alert("Please enter city ");
			return false;
		
		}
		if(customer_zip == ''){			
			alert("Please enter zip code ");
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
	function calculatekeyPrice(key_val){
		if(key_val!="" && key_val!="0") {
			var default_key_price = '<?php echo $default_key_price;?>';			
			var cal_days_in_month = '<?php echo $cal_days_in_month;?>';
			var numberofDaysLeft = '<?php echo $numberofDaysLeft;?>';				
			//default_key_price = default_key_price/cal_days_in_month*numberofDaysLeft;
			default_key_price = parseFloat(default_key_price).toFixed(2);	
			
			var addtional_key_price = 	default_key_price*key_val;
			addtional_key_price = addtional_key_price.toFixed(2);			
			return addtional_key_price;
		}else {
			return '0';
		}	
	
	}
	function calculateLocationPrice(location_val){
	
		if(location_val!="" && location_val!="0") {
			var default_location_price = '<?php echo $default_location_price;?>';
			var cal_days_in_month = '<?php echo $cal_days_in_month;?>';
			var numberofDaysLeft = '<?php echo $numberofDaysLeft;?>';				
			//default_location_price = default_location_price/cal_days_in_month*numberofDaysLeft;			
			default_location_price = parseFloat(default_location_price).toFixed(2);
			var addtional_location_price = 	default_location_price*location_val;
			addtional_location_price = addtional_location_price.toFixed(2);			
			return addtional_location_price;
		}else {
			return '0';
		}
		
	
	}
	
</script>