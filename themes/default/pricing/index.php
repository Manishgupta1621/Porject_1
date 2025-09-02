<?php

$userID = $this->session->userdata('user_id');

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

<section class="pricing_wraper_new">

    <div class="container">

        <?php if($this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR && $this->session->userdata('user_id')!="" ) { ?>
        <div class="activity_block">
            <div class="col-md-100">
                <div class="col-md-50 pull-right">
                    <div class="pricing_additional" style="font-size:larger;margin-top:40px;font-weight:bold;">
                        <p class="regular">Have a question or need help training your team?</p>
                        <p class="regular">Talk to a sales rep today at <a href="tel:(254)629-2550"> (254)629-2550</a>
                        </p>
                    </div>
                </div>
                <div class="col-md-50">

                </div>
            </div>
        </div>
        <?php }

		?>
        <div class="sliderHeadingContent">
            <?php if($userID!="") { ?>
            <label>Upgrade Account for JobCapper by choosing a package below</label>
            <?php }else { ?>
            <label>Sign up for JobCapper by choosing a package below</label>
            <?php } ?>
        </div>


        <?php 
			if($this->session->userdata('user_id')){
				?>
        <h2 class="monthlyTextLabel">MONTHLY BILLING DETAILS</h2>
        <div class="row">

            <div class="col-md-70 billingBtnLeft">

                <?php 
						if($this->session->userdata('UserRoleID') != USER_ROLE_FREE_USER) {
							?>
                <div class="col-md-30">
                    <a class="hidden-lg hidden-md hidden-sm cancelMonthDetails"
                        href="<?php echo site_url('profile/cancel_subscription');?>"
                        onclick="return confirm('Are you sure you want to Cancel Subscription?');" class="btn">Cancel
                        Plan</a> &nbsp; <a href="<?php echo site_url('company/company_add');?>"
                        class="double_btn greenbtn btn "> Add Location</a> &nbsp;<a
                        href="<?php echo site_url('cards/my_business_cards');?>" class="double_btn greenbtn btn "> Add Key</a> &nbsp;
                </div>
                <div class="col-md-30 hidden-xs">
                    <div class="upgrade-my-account-subscription cancel-subscription"><a
                            href="<?php echo site_url('profile/cancel_subscription');?>"
                            onclick="return confirm('Are you sure you want to Cancel Subscription?');"
                            class="btn">Cancel Plan</a></div>
                </div>
                <?php } ?>
            </div>
            <div class="col-md-30 billingBtnRight">
                <?php if($UserSubscription['EndDate']!='' && $this->session->userdata('UserRoleID')!= USER_ROLE_FREE_USER ){ ?>
                <label class="subsend_date">Subscription End Date :</label>
                <span
                    id="subs_date"><strong><?php echo mdate($this->config->item('dateFormatString'),strtotime($UserSubscription['EndDate']));?></strong></span>
                <?php 
						}
						?>
            </div>
        </div>

        <div class="row margin10 hidden-xs"></div>

        <div class="row">
            <div class="col-md-100 tbleMontlyPaymnet">
                <div class="billing_row_thead">
                    <div class="col-md-24 col-xs-37 mob-xs-label">Locations <span
                            class="hidden-lg hidden-md hidden-sm colorKeyHolder">Key Holders</span></div>
                    <div class="col-md-26 col-xs-20 hidden-xs">Key Holders</div>
                    <div class="col-md-22 col-xs-37 label_mob_only">Monthly Cost</div>
                    <div class="col-md-15 col-xs-20 hidden-xs">Added</div>
                    <div class="col-md-13 col-xs-26 actionLabelFinance label_mob_only">Action</div>
                </div>

                <?php
						if(userSubscriptionIsValid($userID)==''){

						}
							//userSubscriptionIsValid($userID);
						$totamt = "0.00";
							//userSubscriptionIsValid($userID);
							//&& $totalnumberofSubsRecord>=TOTALFREE_RECORDS  
						if( $this->session->userdata('UserRoleID') == USER_ROLE_FREE_USER || $this->session->userdata('UserRoleID') == USER_ROLE_FREE_PROFESSIONAL ){

							if( userSubscriptionIsValid($userID) > 0   ){
								$subscription_planforkey->Price = '0.00';
								$subscription_planforcom->Price = '0.00';
							}
						}
						if(!empty($CompanyRecords)){							 
							foreach($CompanyRecords as $comrec){
								if($this->session->userdata('UserRoleID') != USER_ROLE_FREE_USER || userSubscriptionExist($userID)!=0){
									
									//$comrec['CompanyKeyID'];
						?>


                <div class="billing_row_tbody">
                    <div class="mob_billing_row_tbody">
                        <div class="col-md-24 col-xs-38"> <strong
                                class="com_header"><?php echo $comrec["Name"]; ?></strong> </div>
                        <div class="col-md-26 col-xs-20 hidden-xs"></div>
                        <div class="col-md-22 col-xs-32"><span class="amtBill headAmt"
                                style="padding:0px; position: relative;top: 2px;">$<?php echo $amt = $subscription_planforcom->Price;?></span>
                        </div>
                        <div class="col-md-15 col-xs-20 hidden-xs"></div>
                        <div class="col-md-13 col-xs-30 actionFinancePage">
                            <div class="table_data" style="vertical-align: middle;">
                                <?php  
													if(check_privileges('business-card-change-key')==true){ ?>
                                <a href="javascript:void(0)"
                                    onclick="ChangeKey('<?php echo $comrec['ID']?>','<?php echo $companymydata[0]['CompanyKeyID']?>')"
                                    id="<?php echo $comrec['ID']?>-key_permission" class="" data-id="InsuranceAdjustor"
                                    data-toggle="modal" data-target="#myModal_1"><i
                                        class="fa fa-edit table_ico yellow_ico" title="Edit"></i></a>
                                <?php }
													if(check_privileges('business-card-change-key')==true){  ?>
                                <a style="display:none;" href="javascript:void(0);"
                                    onclick="deleteKey('<?php echo $comrec['CompanyKeyID']?>');"><i
                                        class="fa fa-close table_ico red_ico" title="Delete"></i></a>
                                <?php } ?>
                                <div class="clear"></div>
                            </div>
                        </div>
                    </div>
                </div>


                <?php
									$totamt+=$amt;

									foreach($companyuserdata[$comrec["ID"]] as $comrec){
											// pr($comrec);
										?>

                <div class="billing_row_tbody">
                    <div class="col-md-24 col-xs-20 hidden-xs"></div>
                    <div class="col-md-26 col-xs-38"><span
                            class="frstLstName"><?php echo ($comrec["FirstName"]!='')?$comrec["FirstName"].' '.$comrec["LastName"]:'-------------------'; ?></span>
                    </div>
                    <div class="col-md-22 col-xs-32"><span class="amtBill"
                            style="padding:0px; position: relative;top: 2px;">$<?php echo $amt=($comrec["FirstName"]!='')?$subscription_planforkey->Price:"0.00";?></span>
                    </div>
                    <div class="col-md-15 col-xs-20 hidden-xs">
                        <?php echo date('m/d/Y',strtotime($comrec["CreatedAt"])); ?></div>
                    <div class="col-md-13 col-xs-30 actionFinancePage">
                        <div class="table_data" style="vertical-align: middle;">
                            <?php  
													if(check_privileges('business-card-change-key')==true){ ?>

                            <a href="javascript:void(0)"
                                onclick="ChangeKey('<?php echo $comrec['ID']?>','<?php echo $comrec['CompanyKeyID']?>')"
                                id="<?php echo $comrec['ID']?>-key_permission" class="" data-id="InsuranceAdjustor"
                                data-toggle="modal" data-target="#myModal_1"><i class="fa fa-edit table_ico yellow_ico"
                                    title="Edit"></i></a>
                            <?php }
													if(check_privileges('business-card-change-key')==true){  ?>
                            <a href="javascript:void(0);"
                                onclick="deleteKey('<?php echo $comrec['CompanyKeyID']?>');"><i
                                    class="fa fa-close table_ico red_ico" title="Delete"></i></a>
                            <?php } ?>
                            <div class="clear"></div>
                        </div>
                    </div>
                </div>
                <?php
										$totamt+=$amt;
									}
								}else{
									echo '<tr><td colspan="4">No Location</td></tr>';
								}


							}} ?>
                <div class="billing_row_tbody">
                    <div class="mob_grand_total_border">
                        <div class="col-md-24 col-xs-20 hidden-xs"></div>
                        <div class="col-md-26 col-xs-46"><strong class="tatol_price_amt">Total Per Month:</strong></div>
                        <div class="col-md-22 col-xs-54"><strong
                                class="grndAmt">$<?php echo number_format($totamt,2,'.','0'); ?></strong></div>
                        <div class="col-md-15 col-xs-20 hidden-xs"></div>
                        <div class="col-md-13 col-xs-20"></div>
                    </div>
                </div>
                <!--<div class="billing_row_tbody">
											<div class="col-md-24 col-xs-20"></div>
											<div class="col-md-26 col-xs-20"></div>
											<div class="col-md-22 col-xs-20"></div>
											<div class="col-md-15 col-xs-20"></div>
											<div class="col-md-13 col-xs-20"></div>
										</div>
										<div class="billing_row_tbody">
											<div class="col-md-24 col-xs-20"></div>
											<div class="col-md-26 col-xs-20"></div>
											<div class="col-md-22 col-xs-20"></div>
											<div class="col-md-15 col-xs-20"></div>
											<div class="col-md-13 col-xs-20"></div>
										</div>-->
            </div>
            <div class="col-md-100 tbleTwoRow">
                <div class="billing_row_thead">
                    <div class="col-md-24 col-xs-20">My Keys</div>
                    <div class="col-md-26 col-xs-20">Type</div>
                    <div class="col-md-22 col-xs-20"></div>
                    <div class="col-md-15 col-xs-20 hidden-xs"></div>
                    <div class="col-md-13 col-xs-20"></div>
                </div>
                <div class="billing_row_tbody">
                    <?php 
					//pr($companymydata);
											if(!empty($companymydata)){
												foreach($companymydata as $comrec){
													?>
                    <div class="col-md-24 col-xs-20"><strong><?php echo $comrec["CompanyName"]; ?></strong></div>
                    <div class="col-md-26 col-xs-20">
                        <?php echo $comrec["companyUserRoleName"]; //$comrec["FirstName"].' '.$comrec["LastName"]; ?>
                    </div>
                    <div class="col-md-22 col-xs-20">NA</div>
                    <div class="col-md-15 col-xs-20 hidden-xs">
                        <?php echo date('m/d/Y',strtotime($comrec["CreatedAt"])); ?></div>
                    <div class="col-md-13 col-xs-20"></div>
                    <?php
												}
											}
											?>
                </div>


            </div>
           
            
            <?php } ?>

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

            </div>
        </div>


        <div class="errormsg"><?php echo $this->session->flashdata('displayError');
											$this->session->flashdata('displayError','');
											?> </div>
        <?php if($userID!="") { ?>
        <form name="DoDirectPaymentForm" id="DoDirectPaymentForm" method="post"
            action="<?php //echo site_url('signup/checkout');?>" class="half_label" onsubmit="return checkPayment();">
            <div id="accordion">

                <h3 class="modified_head"><span>Add Subscription</span></h3>

                <div class=" col-md-100" id="pro_plus_detail">
                    <div class="col-md-50 ">
                        <?php
														if(userSubscriptionExist($userID)=="0"){
															?>
                        <div class="col-md-100 ">
                            <div class="clearfix custom_line_for">
                                <div class="slider_content_row">
                                    <label class="col-md-100 text-left company_font">Company Name</label>
                                    <div class="col-md-100">
                                        <div class="slider_txtfield">
                                            <input type="text" name="company" id="company" maxlength="100"
                                                class="form-control "
                                                value="<?php echo $this->input->post('company');?>"
                                                data-parsley-required
                                                data-parsley-error-message="The company name field is required">
                                        </div>
                                        <?php echo form_error('company','<p class="error">','</p>');?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php 
															}
															?>
                        <!-- <p id="grandTotal">Due Today: <b>$0.00</b></p> -->
                        <div id="BillingSection">
                            <!--<div class="profuserplan" <?php   //if(isset($paymentResponseError) && $paymentResponseError!=""){?> style="display:block;" <?php //}?>>-->

                            <div class="">
                                <input type="hidden" name="planID" id="ProductPlanID"
                                    value="<?php echo PRICING_PLAN_PROFESSIONALL_ACCOUNT;?>" />
                                <input type="hidden" name="KeyLimitPlanID" id="KeyLimitPlanID">
                                <input type="hidden" name="LocationLimitPlanID" id="LocationLimitPlanID">
                                <input type="hidden" name="KeyValue" value="1" id="KeyValue">
                                <input type="hidden" name="LocationValue" id="LocationValue">
                                <input type="hidden" name="plansId"
                                    value="<?php echo PRICING_PLAN_PROFESSIONALL_ACCOUNT;?>" id="plansId">
                                <input type="hidden" name="hiddenTotalAmount" id="hiddenTotalAmount"
                                    value="<?php echo number_format($totamt,2,'.','0');?>" />
                                <div class="row">




                                    <div class="col-md-100"><?php
																			if(isset($paymentResponseError) && $paymentResponseError!=""){
																				echo '<p class="text-center error">'.$paymentResponseError."</p>";
																				echo '<p class="text-center error">Your payment was unsuccessful.  Do you want to continue as a free user?</p> <p class="text-center"><a href="'.site_url('pricing/free_account').'" class="btn greenbtn" onclick="return freeAccount();">Free Account</a></p>';
																			}?>
                                        <div class="col-md-100 col-sm-100 col-xs-100">
                                            <div class="pay_method_credit">
                                                <h3 class="text-center">Billing Info</h3>
                                                <div class="top-margin clearfix">
                                                    <div class="slider_content_row_2">
                                                        <label class="col-md-35"> Address: <span
                                                                class="text-danger">*</span> </label>
                                                        <div class="col-md-100">
                                                            <div class="slider_txtfield"><input type="text"
                                                                    name="customer_address" id="customer_address"
                                                                    maxlength="100" class="form-control"
                                                                    value="<?php
																									if($this->input->post('customer_address')) { echo $this->input->post('customer_address');} else { echo $userInfo[0]['AddressLine1'];}?>">
                                                            </div>
                                                                <?php echo form_error('customer_address','<p class="error">','</p>');?>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="top-margin clearfix">
                                                    <div class="col-md-33 col-sm-33 col-xs-33">
                                                        <div class="slider_content_row_2">
                                                            <label class="col-md-35"> City: <span
                                                                    class="text-danger">*</span> </label>
                                                            <div class="col-md-100">
                                                                <div class="slider_txtfield"> <input type="text"
                                                                        name="customer_city" id="customer_city"
                                                                        maxlength="100" class="form-control"
                                                                        value="<?php
																											if($this->input->post('customer_city')) { echo $this->input->post('customer_city');} else { echo $userInfo[0]['City'];}?>">
                                                                </div>
                                                                <?php echo form_error('customer_city','<p class="error">','</p>');?>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-33 col-sm-33 col-xs-33">
                                                        <div class="slider_content_row_2">
                                                            <label class="col-md-35"> State: <span
                                                                    class="text-danger">*</span> </label>
                                                            <div class="col-md-100">
                                                                <div class="slider_txtfield">
                                                                    <select class="form-control" name="customer_state">
                                                                        <?php foreach($States as $state) { ?>
                                                                        <option
                                                                            value="<?php echo $state['state_code'];?>"
                                                                            <?php if($this->input->post('customer_state') == $state['state_code'] ||   $state['state_code']==$userInfo[0]['State']){ echo 'selected';} ?>>
                                                                            <?php echo $state['state_code'];?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <?php echo form_error('customer_state','<p class="error">','</p>');?>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-33 col-sm-33 col-xs-33">
                                                        <div class="slider_content_row_2">
                                                            <label class="col-md-35"> Zip Code: <span
                                                                    class="text-danger">*</span> </label>
                                                            <div class="col-md-100">
                                                                <div class="slider_txtfield">
                                                                    <input type="text" name="customer_zip"
                                                                        id="customer_zip" maxlength="100"
                                                                        class="form-control"
                                                                        value="<?php
																											if($this->input->post('customer_zip')) { echo $this->input->post('customer_zip');} else { echo $userInfo[0]['Zip'];}?>">
                                                                </div>
                                                                <?php echo form_error('customer_zip','<p class="error">','</p>');?>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>


                                            </div>
                                        </div>
                                        <div class="col-md-100 col-sm-100 col-xs-100">
                                            <h3 class="text-center">Payment Info</h3>
                                            <div class="confirm_code_box">
                                                <div class="top-margin clearfix">
                                                    <div class="slider_content_row_2">
                                                        <label class="col-md-35"> Credit Card Number: <span
                                                                class="text-danger">*</span> </label>
                                                        <div class="col-md-100">
                                                            <div class="slider_txtfield"> <input type="text"
                                                                    name="creditCardNumber" id="creditCardNumber"
                                                                    maxlength="100" class="form-control"
                                                                    value="<?php echo $this->input->post('creditCardNumber');?>"
                                                                    data-parsley-required
                                                                    data-parsley-error-message="The Credit Card Number is required">
                                                            </div>
                                                            <?php echo form_error('creditCardNumber','<p class="error">','</p>');?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="top-margin clearfix">
                                                    <div class="slider_content_row_2">
                                                        <label class="col-md-35"> Credit Type: <span
                                                                class="text-danger">*</span> </label>
                                                        <div class="col-md-100">
                                                            <div class="slider_txtfield">
                                                                <select name="creditCardType" id="creditCardType"
                                                                    class="form-control" <?php echo $generateCC;?>>
                                                                    <option value="Visa"
                                                                        <?php if($this->input->post('creditCardType') == 'Visa'){ ?>
                                                                        selected="selected" <?php } ?>>Visa</option>
                                                                    <option value="MasterCard"
                                                                        <?php if($this->input->post('creditCardType') == 'MasterCard'){ ?>
                                                                        selected="selected" <?php } ?>>MasterCard
                                                                    </option>
                                                                    <option value="Discover"
                                                                        <?php if($this->input->post('creditCardType') == 'Discover'){ ?>
                                                                        selected="selected" <?php } ?>>Discover</option>
                                                                    <option value="Amex"
                                                                        <?php if($this->input->post('creditCardType') == 'Amex'){ ?>
                                                                        selected="selected" <?php } ?>>American Express
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>



                                                <div class="top-margin clearfix">
                                                    <div class="slider_content_row_2">
                                                        <div class="col-md-66 res_space">
                                                            <label> Exp Date: <span class="text-danger">*</span>
                                                            </label>
                                                        </div>
                                                        <div class="col-md-33 res_space">
                                                            <label>CVV: <span class="text-danger">*</span> </label>
                                                        </div>
                                                        <div class="col-md-100 res_space">
                                                            <div class="col-md-33 res_space">
                                                                <div class="slider_txtfield">
                                                                    <select name="expiry_month" class="form-control">
                                                                        <?php for($i = 1;$i<=12;$i++) { ?>
                                                                        <option
                                                                            value="<?php echo sprintf("%02d", $i);?>"
                                                                            <?php if(sprintf("%02d", $i)==$this->input->post('expiry_month')){echo 'selected="selected"';} ?>>
                                                                            <?php echo sprintf("%02d", $i);?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-33 res_space">
                                                                <div class="slider_txtfield"> <select name="expiry_year"
                                                                        class="form-control" data-parsley-required
                                                                        data-parsley-error-message="Expiry Date is required">
                                                                        <?php for($i = date('Y');$i<=date('Y')+15;$i++) { ?>
                                                                        <option value="<?php echo $i;?>"
                                                                            <?php if($i==$this->input->post('expiry_year')){echo 'selected="selected"';} ?>>
                                                                            <?php echo $i;?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <?php echo form_error('expiry_year','<p class="error">','</p>');?>
                                                            </div>

                                                            <div class="col-md-33 res_space">

                                                                <div class="slider_txtfield"><input type="text"
                                                                        name="cvv" id="cvv" maxlength="5"
                                                                        class="form-control"
                                                                        value="<?php echo $this->input->post('cvv');?>"
                                                                        data-parsley-required
                                                                        data-parsley-error-message="CVV is required">
                                                                </div>
                                                                <?php echo form_error('cvv','<p class="error">','</p>');?>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!--</div>-->
                        </div>

                        <!--<div id="DownGradeSection">
														<div class="row">
														<div class="col-md-100 text-center padding-left-right">
														<button class="btn arrow_btn_green" type="button" id="paid-job-bussiness" onclick="DownGradePlan()">DownGrade </button>
														</div>
														</div>
													</div>-->

                        <div class="confirm_code_box confirm_code_box2">
                            <button class="btn arrow_btn" type="submit" id="paid-job-bussiness">Next </button>
                            <div class="top-margin clearfix ">
                                <div class=" col-md-68 text-left col-md-offset-2">
                                    <div> </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class=" col-md-50" id="pricing">
                        <div class="pricingCentreTable">
                            <div class="plan-box plan-5">
                                <h2>PRO PLUS</h2>
                                <div class="pricing">
                                    <div class="annually">
                                        <p><span class="price">$25.00</span>/ per month</p>
                                    </div>
                                </div>
                                <ul class="features">
                                    <li>Includes Pro Access Features +</li>
                                    <li>1 Location and 1 Master Key Included</li>
                                    <li>Additional Locations - $0 per month</li>
                                    <li>Additional Keys - $25 per month*</li>
                                    <li>Print and Export Job & Financial Reports</li>
                                    <li>Print Checks</li>
                                    <li>Upload Job Documents & Photos</li>
                                    <li>Unlimited Jobs</li>
                                    <li>Unlimited Vendors</li>
                                    <li>Unlimited Clients</li>
                                    <li>Unlimited Financial Accounts</li>
                                    <li>Unlimited Reports</li>
                                    <li>Unlimited Business Card Searches</li>
                                    <li>Unlimited Saved Business Cards</li>
                                    <li>Unlimited Handshakes</li>
                                </ul>
                                <div class="plan-button">
                                    <a href="<?php echo site_url('signup');?>" class="btn-plan">SIGN UP NOW</a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>



            </div>

        </form>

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
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
</div>
<script type="text/javascript">
$(function() {

    $("#accordion").accordion({
        collapsible: true,
        autoHeight: false,
        heightStyle: "content",

    });

    $(".pro_plus_button").click(function() {
        $("#pro_plus_detail").slideToggle('slow');
    });

});

function deleteItem() {
    if (confirm("Are you sure you want to delete this user?")) {
        return true;
    }
    return false;
}


function ChangeKey(to_user_id, CompanyKeyID) {
    $.ajax({
        type: "POST",
        url: "<?php echo site_url('cards/change_key_permission');?>",
        data: {
            from_user_id: <?php echo $this->session->userdata('user_id');?>,
            to_user_id: to_user_id,
            CompanyKeyID: CompanyKeyID
        },
        success: function(resp) {

            //	alert("ddd");
            $('#myModal_1').html(resp).modal();
            $('.modal-dialog').css('width', '1000px');


            $('#ChangePermissionAddSave,#ChangePermissionAddSave_foot').click(function() {
                ///console.log($("#change_key_permission_form").serialize()); 
                $.ajax({
                    type: "POST",
                    url: "<?php echo site_url('cards/save_change_key_permission');?>",
                    data: $("#change_key_permission_form").serialize(),
                    dataType: "json",
                    success: function(data) {
                        console.log(data);
                    }
                });
                $('#myModal_1').modal('hide');
            });



        }
    });
    $('.iconcard_give_key').hide();

}

function deleteKey(company_key_id) {
    if (confirm("Are you sure you want to delete this company key?")) {
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('cards/delete_company_key');?>",
            data: {
                company_key_id: company_key_id
            },
            success: function(resp) {
                window.location.reload(true);
            }
        });
    }
    return false;
}



var getBaseUrl = "<?php echo site_url(); ?>";
var userUsedKeys = "<?php echo $userUsedKeys; ?>";
var userTotalKeys = "<?php echo $userTotalKeys; ?>";
var lastSubscriotionPlanPrice = "<?php echo $lastSubscriotionPlanPrice; ?>";
var currentPrice = "<?php echo $currentPrice; ?>";
var cal_days_in_month = "<?php echo $cal_days_in_month; ?>";
var numberofDaysLeft = "<?php echo $numberofDaysLeft; ?>";
var userID = "<?php echo $userID; ?>";
var professional_user_plan_price = "<?php echo $professional_user_plan_price; ?>";
var DEFAULT_ONE_KEY_PRICE = "<?php echo DEFAULT_ONE_KEY_PRICE; ?>";
var DEFAULT_ONE_LOCATION_PRICE = "<?php echo DEFAULT_ONE_LOCATION_PRICE; ?>";
var selectedPlan = "<?php echo $selectedPlan; ?>";
var RegisrationPage = "<?php echo $RegisrationPage; ?>";
var urlRedirection = "<?php echo $urlRedirection; ?>";
var urlRedirection = "<?php echo $urlRedirection; ?>";
var userUsedKeys = "<?php echo $userUsedKeys; ?>";
var default_key_price = "<?php echo $default_key_price; ?>";
var cal_days_in_month = "<?php echo $cal_days_in_month; ?>";
var numberofDaysLeft = "<?php echo $numberofDaysLeft; ?>";
var default_location_price = "<?php echo $default_location_price; ?>";


var plans = <?php echo $planJson;?>;
var myObj = <?php echo $planJsonObject;?>;
var planJsonKeyObject = <?php echo $planJsonKeyObject;?>;
var planJsonLocationObject = <?php echo $planJsonLocationObject;?>;
var priceKey = <?php echo PRICEKEY; ?>;
var priceLocation = <?php echo PRICELOCATION; ?>;
var basePrice = <?php echo BASEPRICE; ?>;
var defaultKeys = <?php echo DEFAULTKEYS; ?>;
var defaultLocations = <?php echo DEFAULTLOCATION; ?>;
var location_val = 0;
var key_val = 0;
var keys = 0;
var locations = 0;
var upgradeSubscriptionPrice = 0;
var upgradekeyCount = 0;
var upgradeLocationCount = 0;
var userSubscriptionPrice = "<?php  echo ( userSubscriptionPrice($userID) ) ?>";
var userSubscriptionPlanNumber = "<?php echo userSubscriptionPlanNumber($userID) ?>";
var userkeyCount = "<?php echo userkeyCount($userID); ?>";
var userLocationCount = "<?php echo userLocationCount($userID); ?>";
var daysLeftCurrentMonth = parseInt($('#days_left').html()) % 30;
</script>