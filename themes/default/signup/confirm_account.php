<?php
	$userID = $this->session->userdata('user_id');
	
?>

<script type = "text/javascript" >
    history.pushState(null, null, 'confirm_account');
	window.addEventListener('popstate', function(event) {
		history.pushState(null, null, 'confirm_account');
	});
</script>

<div class="container signupContainer">
	<div class="row table-responsive">
		<article class="col-xs-100 maincontent">
			<div class="col-md-100 col-md-offset-0 col-sm-100 col-sm-offset-0 signup_area">
				<div class="panel panel-default">
					<div class="panel-body stepFourPanel">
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
								<div class="step_name"><span>Step Four</span>Confirmation</div>
							</a></li>
							<?php /*<li class="done"><a href="#"><span class="number">4</span>
								<div class="step_name"><span>Step Four</span>Plans & Payment</div>
								</a></li>
								<li class="active"><a href="#"><span class="number">5</span>
								<div class="step_name"><span>Step Five</span>Confirmation</div>
							</a></li>*/?><?php //echo ucfirst($this->session->userdata('UserFirstName'))?>
							
							<?php //echo site_url('pricing');?>
						</ul>
						<h3 class="thin text-center main_title">Account Confirmation</h3>
						<div class="col-md-60 col-xs-100">
							<div class="last_img profileImageSam"> <img src="<?php echo SITE_THEME;?>default/assets/img/owner-jobcapper.png" class="img-responsive" />
								<p class="regular">Sam Williams<br>
								President & CEO </p>
							</div>
							<div class=" descriptionTextOnly">
								<p class="regular"> Welcome to JobCapper Bill! I want to personally congratulate you for making the smart choice
									
									to join the JobCapper family. Your registration for a free Pro Access account is complete. I am
									
									confident that JobCapper’s networking features will bring more exposure to your business and
									
									our proprietary single-sheet Job View will increase your profitability by providing detailed real
									
									time financial information for any job, from any device, in the office or in the field.
								</p>
								
								
								   
								   
								
								<p class="regular">
									Complete your free JobCapper Profile & Business Card
                                    To Fully Access JobCapper's powerful custom accounting & Job management features.</a></p>
							</div>
						</div>
						<div class="col-md-40 col-xs-100">
							<div class="signUpFourTopPrice">
											<h2></h2>
											<div id="pricing" class="pricing_four_step">
												<div class="plan-box plan-5">
												
														
													</ul>
													<div class="plan-button">
														<a class="btn-plan" href="<?php echo site_url('profile');?>"  >Continue to Profile</a>
													</div>
													
												</div>
											</div>
											
										</div>
						</div>
						
					</div>
					
					<!-- Pro Access User -->
					<div class="col-md-40 col-xs-100">
							<div class="signUpFourTopPrice">
											<h2></h2>
											<div id="pricing" class="pricing_four_step">
												<div class="plan-box plan-5">
													<h2>PRO ACCESS</h2>
													<div class="pricing">
														
														<div class="annually">
															<p><span class="price">$0.00</span>/ per month</p>
														</div>
													</div>
													<ul class="features">
														<li>Receive Keys*</li>
														<li>Free JobCapper Profile</li>
														<li>Free Business Card</li>
														<li>Free Pro Account Trial (100
														records**)</li>
														<li>Limited Business Card
														Searches***</li>
														<li>Limited Saves &amp;
														Handshakes***</li>
														
													</ul>
													<div class="plan-button">
														<a class="btn-plan" href="<?php echo site_url('profile');?>"  >Continue to Profile</a>
													</div>
													
												</div>
											</div>
											
										</div>
						</div>
					
					<!-- Pro Plus User -->
									<div class=" col-md-50">
										<h2 class="text-center"></h2>
										<div class="" id="pricing">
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
														<li>Additional Locations - $25 per month</li>
														<li>Additional Keys - $10 per month*</li>
														<li>Print and Export Job &amp; Financial Reports</li>
														<li>Print Checks</li>
														<li>Upload Job Documents &amp; Photos</li>
														<li>Unlimited Jobs</li>
														<li>Unlimited Vendors</li>
														<li>Unlimited Clients</li>
														<li>Unlimited Financial Accounts</li>
														<li>Unlimited Reports</li>
														<li>Unlimited Business Card Searches</li>
														<li>Unlimited Saved Business Cards</li>
														<li>Unlimited Handshakes</li>
													</ul>
													<div class="col-md-100 text-center padding-left-right">
														<div class="plan-button">
														<a class="btn-plan" href="<?php echo site_url('profile');?>"  >Continue to Profile</a>
													</div>
													
												</div>  
											</div>
										</div>
										
										
					
					
					<?php /**
					<form name="DoDirectPaymentForm" id="DoDirectPaymentForm" method="post" action="<?php echo site_url('pricing');?>" class="half_label" onsubmit="return checkPayment();"> 
						<div id="accordion" >
							
							<h3 class="modified_head"><span>Add Subscription</span></h3>
							<?php if($userID!="") { ?>
								<div class="col-md-100" id="pro_plus_detail" >
									<div class="col-md-50 ">
										
										<div class="col-md-100 ">
											<div class="clearfix custom_line_for">
												<div class="slider_content_row">
													<label class="col-md-100 text-left company_font">Company Name</label>
													<div class="col-md-100">
														<div class="slider_txtfield">
															<input type="text" name="company" id="company" maxlength = "100" class="form-control "  value="<?php echo $this->input->post('company');?>" data-parsley-required data-parsley-error-message="The company name field is required" >
														</div>
													<?php echo form_error('company','<p class="error">','</p>');?> </div>
												</div>
											</div>
										</div>
										
										<!-- <p id="grandTotal">Due Today: <b>$0.00</b></p> -->
										<div id="BillingSection">
											<!--<div class="profuserplan" <?php   //if(isset($paymentResponseError) && $paymentResponseError!=""){?> style="display:block;" <?php //}?>>-->
											
											<div class="">
												<input type="hidden" name="planID"  id="ProductPlanID" value="<?php echo PRICING_PLAN_PROFESSIONALL_ACCOUNT;?>" />
												<input type="hidden" name="KeyLimitPlanID"  id="KeyLimitPlanID">
												<input type="hidden" name="LocationLimitPlanID"  id="LocationLimitPlanID">
												<input type="hidden" name="KeyValue" value="0"  id="KeyValue">
												<input type="hidden" name="LocationValue"  id="LocationValue">
												<input type="hidden" name="plansId" value="<?php echo PRICING_PLAN_PROFESSIONALL_ACCOUNT;?>" id="plansId">
												<input type="hidden" name="hiddenTotalAmount" id="hiddenTotalAmount" value="0.00" />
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
																		<label class="col-md-35"> Address: <span class="text-danger">*</span> </label>
																		<div class="col-md-100">
																			<div class="slider_txtfield"><input type="text" name="customer_address" id="customer_address" maxlength = "100" class="form-control" value="<?php
																			if($this->input->post('customer_address')) { echo $this->input->post('customer_address');} else { echo $userInfo[0]['AddressLine1'];}?>"></div>
																		</div>
																		
																	</div>
																</div>
																<div class="top-margin clearfix">
																	<div class="col-md-33 col-sm-33 col-xs-33">
																		<div class="slider_content_row_2">
																			<label class="col-md-35"> City: <span class="text-danger">*</span> </label>
																			<div class="col-md-100">
																				<div class="slider_txtfield"> <input type="text" name="customer_city" id="customer_city" maxlength = "100" class="form-control" value="<?php
																				if($this->input->post('customer_city')) { echo $this->input->post('customer_city');} else { echo $userInfo[0]['City'];}?>">
																				</div>
																			</div>
																		</div>
																	</div>
																	
																	<div class="col-md-33 col-sm-33 col-xs-33">
																		<div class="slider_content_row_2">
																			<label class="col-md-35"> State: <span class="text-danger">*</span> </label>
																			<div class="col-md-100">
																				<div class="slider_txtfield">
																					<select class="form-control" name="customer_state">
																						<?php foreach($States as $state) { ?>
																							<option value="<?php echo $state['state_code'];?>"<?php if($this->input->post('customer_state') == $state['state_code'] ||   $state['state_code']==$userInfo[0]['State']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>
																						<?php } ?>
																					</select>
																				</div>
																			</div>
																		</div>
																	</div>
																	
																	<div class="col-md-33 col-sm-33 col-xs-33">
																		<div class="slider_content_row_2">
																			<label class="col-md-35"> Zip Code: <span class="text-danger">*</span> </label>
																			<div class="col-md-100">
																				<div class="slider_txtfield"> 
																					<input type="text" name="customer_zip" id="customer_zip" maxlength = "100" class="form-control" value="<?php
																					if($this->input->post('customer_zip')) { echo $this->input->post('customer_zip');} else { echo $userInfo[0]['Zip'];}?>">
																				</div>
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
																		<label class="col-md-35"> Credit Card Number: <span class="text-danger">*</span> </label>
																		<div class="col-md-100">
																			<div class="slider_txtfield"> <input type="text" name="creditCardNumber" id="creditCardNumber" maxlength = "100" class="form-control" value="<?php echo $this->input->post('creditCardNumber');?>"></div>
																		</div>
																	</div>
																</div>
																<div class="top-margin clearfix">
																	<div class="slider_content_row_2">
																		<label class="col-md-35"> Credit Type: <span class="text-danger">*</span> </label>
																		<div class="col-md-100">
																			<div class="slider_txtfield"> 
																				<select name="creditCardType" id="creditCardType"  class="form-control" <?php echo $generateCC;?> >
																					<option value="Visa" <?php if($this->input->post('creditCardType') == 'Visa'){ ?> selected="selected" <?php } ?>>Visa</option>
																					<option value="MasterCard" <?php if($this->input->post('creditCardType') == 'MasterCard'){ ?> selected="selected" <?php } ?> >MasterCard</option>
																					<option value="Discover" <?php if($this->input->post('creditCardType') == 'Discover'){ ?> selected="selected" <?php } ?>>Discover</option>
																					<option value="Amex" <?php if($this->input->post('creditCardType') == 'Amex'){ ?> selected="selected" <?php } ?>>American Express</option>
																				</select>
																			</div>
																		</div>
																	</div>
																</div>
																
																
																
																<div class="top-margin clearfix">
																	<div class="slider_content_row_2">
																		<div class="col-md-66 res_space col-xs-100">
																			<label  > Expiration Date: <span class="text-danger">*</span> </label>
																			<div class="slider_txtfield col-md-50 col-xs-100">  
																					<select name="expiry_month" class="form-control">
																						<?php for($i = 1;$i<=12;$i++) { ?>
																							<option value="<?php echo sprintf("%02d", $i);?>"  <?php if(sprintf("%02d", $i)==$this->input->post('expiry_month')){echo 'selected="selected"';} ?>><?php echo sprintf("%02d", $i);?></option>
																						<?php } ?>
																					</select>
																				</div>
																				<div class="slider_txtfield col-md-50 col-xs-100"> <select name="expiry_year" class="form-control">
																					<?php for($i = date('Y');$i<=date('Y')+15;$i++) { ?>
																						<option value="<?php echo $i;?>" <?php if($i==$this->input->post('expiry_year')){echo 'selected="selected"';} ?>><?php echo $i;?></option>
																					<?php } ?>
																				</select>
																				</div>
																				
																				
																		</div>
																		<div class="col-md-33 res_space col-xs-100">									
																			<label >CVV: <span class="text-danger">*</span> </label>
																			<div class="slider_txtfield"><input type="text" name="cvv" id="cvv" maxlength = "5" class="form-control" value="<?php echo $this->input->post('cvv');?>"></div>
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
											
											<div class="top-margin clearfix ">
												<div class=" col-md-68 text-left col-md-offset-2">
													<div > </div>
												</div>
											</div>
										</div>
									</div>
									<div class=" col-md-50">
										<h2 class="text-center"></h2>
										<div class="" id="pricing">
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
														<li>Additional Locations - $25 per month</li>
														<li>Additional Keys - $10 per month*</li>
														<li>Print and Export Job &amp; Financial Reports</li>
														<li>Print Checks</li>
														<li>Upload Job Documents &amp; Photos</li>
														<li>Unlimited Jobs</li>
														<li>Unlimited Vendors</li>
														<li>Unlimited Clients</li>
														<li>Unlimited Financial Accounts</li>
														<li>Unlimited Reports</li>
														<li>Unlimited Business Card Searches</li>
														<li>Unlimited Saved Business Cards</li>
														<li>Unlimited Handshakes</li>
													</ul>
													<div class="col-md-100 text-center padding-left-right">
														<button class="btn arrow_btn_green" type="submit" >Next </button>
														<!-- <button class="btn btn-action smallbtn marleft blackbtn backScreen" type="button" cla>Cancel</button>-->
													</div>
													
												</div>  
											</div>
										</div>
										
										
										
										
										
										
									</div>
								</div>
							<?php } ?>
							
						</div>
						
					</form>
					*/ ?>
					
				</div> 
			</article>
			
			
			
			
		</div>
												<!-- Pricing page signed out info -->
										<p class="middle_para"> Simply put: JobCapper bills on the 1<sup>st</sup>
of each month, for services you actually want and use between the 6<sup>th</sup>
and the end of the previous month, with no prorating, no cancellation
fees, and no tricks!</p>






<p STYLE="margin-bottom: -0.20in"><BR><BR>
</p>
<p STYLE="margin-bottom: 0.11in"><FONT SIZE=2 STYLE="font-size: 9pt"><I>*Keys
are explained on the </I></FONT><FONT COLOR="#0070c0"><FONT SIZE=2 STYLE="font-size: 9pt"><I><U><a href="<?php echo site_url('home/featurelist');?>">features</a></U></I></FONT></FONT><FONT SIZE=2 STYLE="font-size: 9pt"><I>
page.  Keys may only be issued to registered and verified users of
JobCapper.  The minimum user level for JobCapper is the Pro Access
account, which is available to anyone at no cost.  Key fees are
billed to the Pro Plus Account that issues the key.  Keys to multiple
locations may be issued to a single user and each key is billed per
location.</I></FONT></p>
<p STYLE="margin-bottom: 0.11in"><FONT SIZE=2 STYLE="font-size: 9pt"><I>**Pro
Access accounts have full access to all job management and accounting
features, up to 100 records.  After 100 records, account must be
updated to a Pro Account or be restricted from entering more records until upgrading to pro plus. 
All other Pro Access features will continue at no charge.</I></FONT></p>
<p STYLE="margin-bottom: 0.11in"><FONT SIZE=2 STYLE="font-size: 9pt"><I>***Business
Card searches are when a user searches the JobCapper database to find
service providers’ cards.  JobCapper may limit number of searches
per month, for Pro Access users.  JobCapper may also limit the total
number of saved business cards or the number of saves per month, as
well as the number of Handshakes that may be sent by Pro Access
users. These limits may be updated or changed by JobCapper, at any
time, with or without notice.  </I></FONT>
</p>
	</div>
	
	
	
	
	<script>
		$( function() {
			$( "#accordion" ).accordion({
				collapsible: true,
				autoHeight: false,
				heightStyle: "content",
				
			});
			
			$(".pro_plus_button").click(function(){
				$("#pro_plus_detail").slideToggle('slow');
			});
			
		} );
		
	</script>
	
	
	
	<script>
		var getBaseUrl = "<?php echo site_url(); ?>";
		var userUsedKeys = "<?php echo $userUsedKeys; ?>";
		var userTotalKeys = "2";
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
		var upgradeSubscriptionPrice=0;
		var upgradekeyCount=0;
		var upgradeLocationCount=0;
		var userSubscriptionPrice="<?php  echo ( userSubscriptionPrice($userID) ) ?>";
		var userSubscriptionPlanNumber="<?php echo userSubscriptionPlanNumber($userID) ?>";
		var userkeyCount="<?php echo userkeyCount($userID); ?>";
		var userLocationCount="<?php echo userLocationCount($userID); ?>";
		var daysLeftCurrentMonth=parseInt($('#days_left').html()) % 30;
	</script>
