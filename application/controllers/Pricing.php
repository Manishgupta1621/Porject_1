<?php if (!defined('BASEPATH'))
	exit('No direct script access allowed');
class Pricing extends MY_Controller
{
	var $data = array();
	var $error = array();
	var $template = array();
	var $middle = '';
	var $left = '';
	var $right = '';
	var $globalPayment = array();

	public function __construct()
	{	
		//error_reporting(E_ALL ^ E_WARNING ^ E_NOTICE);	//ini_set('display_errors',1);
		global $planID;
		parent::__construct();
		parent::gettheme();
		if ($this->session->userdata('user_id') != "") {
			parent::validateUserLogin();
		}

		$this->load->helper('general');
		$this->load->model('SubscriptionModel', 'SubscriptionModel');
		$this->load->model('UserModel', 'UserModel');
		
		$this->setmainSite('pricing');

	}


	/**
	 * Function Name - index()
	 * Function Description - Sign Up
	 */

	public function index()
	{
		$UserId = $user_id = $this->session->userdata('user_id');


		//$latestSubscription = $this->SubscriptionModel->getLastSubscription($UserId);
		//$latestSubscription = $this->SubscriptionModel->getUserLastSubscription($UserId);
		//pr($latestSubscription); die();


		$States = $this->UniversalModel->getRecords(TABLE_STATES, array());
		$this->data['States'] = $States;
		$this->proRating();
		$user_id = $this->session->userdata('user_id');
		if ($user_id != "") {
			$userInfo = $this->UserModel->getUserInfoPayment($user_id);
			$this->data['userInfo'] = $userInfo;
		}


		///profile process

		if ($UserId != '') {

			$UserDatacom = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $UserId));
			$this->data['UserDatacom'] = $UserDatacom;
			$this->data['totalnumberofSubsRecord'] = $this->getSubscriptionRecord($UserId);
			$getcountCompanyKeys = $this->SubscriptionModel->getcountCompanyKeys($UserId);
			$totalAvailableKeys = 0;
			if ($getcountCompanyKeys['TotalAvaibaleKeys'] != "") {
				$totalAvailableKeys = $getcountCompanyKeys['TotalAvaibaleKeys'];
			}
			$this->data['totalAvailableKeys'] = $totalAvailableKeys;
			//pr($this->data['UserDetail']);die;
			/* $personID = $this->data['UserDetail'][0]['PersonID'];
			$ProfileID = $this->data['UserDetail'][0]['ProfileID'];
			$this->data['personID'] = $personID;
			$this->data['ProfileID'] = $ProfileID;
			$this->data['UserPhoneData'] = $this->PeopleModel->getPeoplesPhoneData('',$personID);
			$PersonAddresses = $this->UserModel->getPersonAddress($personID);
			$this->data['PersonAddresses'] = $PersonAddresses; */

			$this->load->model('CompanyModel');
			$companyRecords = $this->CompanyModel->getCompanies('', '', array('company.Name', 'asc'));
			//pr($companyRecords);

			$subscription_planforcom = $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PLAN, array('ID' => 4));
			$subscription_planforkey = $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PLAN, array('ID' => 5));
			$this->data['subscription_planforcom'] = $subscription_planforcom;
			$this->data['subscription_planforkey'] = $subscription_planforkey;

			if (!empty($companyRecords)) {
				foreach ($companyRecords as $comdet) {

					$companyuserdata[$comdet["ID"]] = $this->UserModel->getCompanyKeyWithUsers($offset = '', $num = '', $order_by = '', $postData = null, $comdet["ID"]);


				}
			}
			$companymydata = $this->UserModel->getMyKeys($offset = '', $num = '', $order_by = '', $postData = null, $user_id);

			//pr($companyuserdata);
			$this->data['companyuserdata'] = $companyuserdata;
			$this->data['CompanyRecords'] = $companyRecords;
			$this->data['companyLocation'] = $companyRecords;
			$this->data['companymydata'] = $companymydata;
			//pr($companymydata);
		}
		///end profile process

		$this->load->model('SubscriptionModel', 'SubscriptionModel');

		$userUsedKeys = '0';
		$TotalKeys = '0';

		if ($user_id != "") {

			$userUsedKeys = userUsedKeys($user_id);
			$userTotalKeys = userTotalCompanyKeys($user_id);
		}

		$this->data['userUsedKeys'] = $userUsedKeys;
		$this->data['userTotalKeys'] = $userTotalKeys;


		$subscriptionPlans = $this->SubscriptionModel->getSubscriptionPlan();
		$this->data['subscriptionPlans'] = $subscriptionPlans;


		$this->data['UserSubscription'] = $this->globalPayment['UserSubscription'];
		$this->data['dayLeft'] = $this->globalPayment['dayLeft'];
		$this->data['PerDayPrice'] = $this->globalPayment['PerDayPrice'];
		$this->data['subTractDaysPrice'] = $this->globalPayment['subTractDaysPrice'];
		$this->data['currentPrice'] = $this->globalPayment['currentPrice'];
		$this->data['lastSubscriotionPlanPrice'] = $this->globalPayment['lastSubscriotionPlanPrice'];
		if (userSubscriptionExist($userID) == "0") {
			$this->form_validation->set_rules('company', 'Company', 'required|trim');

		}
		$this->form_validation->set_rules('hiddenTotalAmount', 'Amount', 'required|trim');

		/** Validate card details starts*/

		$expDateMonth = urlencode($this->input->post('expiry_month'));
		$padDateMonth = str_pad($expDateMonth, 2, '0', STR_PAD_LEFT);
		$expDateYear = urlencode($this->input->post('expiry_year'));
		$dateToday = strtotime(date('d-m-Y'));
		$expMonthYear = strtotime(date("01-" . $expDateMonth . "-" . $expDateYear));

		$this->form_validation->set_rules('expiry_year', 'Expiry Year', "required|callback_year_check[$dateToday, $expMonthYear]");

		$this->form_validation->set_rules('creditCardNumber', 'Credit Card Number', 'required|numeric|min_length[12]|max_length[20]');
		$this->form_validation->set_rules('cvv', 'CVV', 'required|numeric|min_length[3]|max_length[4]');
		$this->form_validation->set_rules('customer_address', 'Address', 'required');
		$this->form_validation->set_rules('customer_city', 'City', 'required');
		$this->form_validation->set_rules('customer_state', 'State', 'required');
		$this->form_validation->set_rules('customer_zip', 'Zip Code', 'required');
		/** Validate card details ends*/
		if ($this->form_validation->run() == FALSE) {
			// echo validation_errors(); die;
			if ('' != $this->session->userdata('user_id')) {
				$this->load->view('pricing/index', $this->data);
			} else {
				$this->load->view('pricing/index_content', $this->data);
			}
		} else {
			//error_reporting(E_ALL^E_WARNING^E_NOTICE);

			//if($this->input->post('planID')) {	

			$userID = $this->session->userdata('user_id');
			if ($userID == '') {
				redirect("pricing");
				die();
			}
			$planID = $this->input->post('planID');
			$planInfo = $this->SubscriptionModel->getPlanInfo($planID);

			$PlanPrice = $planInfo['Price'];



			if (ACTIVE_PAYMENT_CREDIT_CARD_PROCESSOR == 'PAYPAL') {

				$this->payment();



			} elseif (ACTIVE_PAYMENT_CREDIT_CARD_PROCESSOR == 'AUTHORIZED') {

				$this->authorized_payment();

			} else {
				redirect('index');
			}


			$this->data['planInfo'] = $planInfo;


		}

	}

	public function year_check($data, $dataStr)
	{
		$dataArr = explode(',', $dataStr);
		/** $dataArr[1] => date_entered by user & $dataArr[1] => todayDate*/
		if ($dataArr[1] < $dataArr[0]) {
			$this->form_validation->set_message('year_check', 'Date should be greater than today');
			return FALSE;
		} else {
			return TRUE;
		}
	}
	/**
	 * Function Name - buykeylocation()
	 * Function Description - Sign Up
	 */

	public function buykeylocation()
	{
		parent::validateUserLogin();
		$this->load->model('SubscriptionModel', 'SubscriptionModel');
		$subscriptionPlans = $this->SubscriptionModel->getSubscriptionPlan();
		$this->data['subscriptionPlans'] = $subscriptionPlans;
		if ($this->input->post()) {
			$KeyLimitPlanID = $this->input->post('KeyLimitPlanID');
			$LocationLimitPlanID = $this->input->post('LocationLimitPlanID');
			$this->keylocationpayment();
		}
		$this->load->view('pricing/buykeylocation', $this->data);

	}



	/**
	 * Function Name -  payment()
	 * Function Description - Paypal Payment 
	 */
	public function payment()
	{

		$this->proRating();
		$userID = $this->session->userdata('user_id');

		//	pr($this->globalPayment);die;
		//echo $subscriptionPlanPrice;die;
		$paypal_username = PAYPAL_API_USERNAME;
		$paypal_password = PAYPAL_API_PASSWORD;
		$paypal_signature = PAYPAL_API_SIGNATURE;
		$this->load->library('Paypal');
		$firstName = urlencode($this->input->post('first_name'));
		$lastName = urlencode($this->input->post('last_number'));
		$creditCardType = urlencode($this->input->post('creditCardType'));
		$creditCardNumber = urlencode($this->input->post('creditCardNumber'));
		$expDateMonth = urlencode($this->input->post('expiry_month'));
		$padDateMonth = str_pad($expDateMonth, 2, '0', STR_PAD_LEFT);
		$expDateYear = urlencode($this->input->post('expiry_year'));
		$cvv2Number = urlencode($this->input->post('cvv'));
		$address1 = '';
		$address2 = '';
		$city = '';
		$state = '';
		$zip = '';
		$amount = urlencode($this->globalPayment['subscriptionPlanPrice']);
		$currencyCode = urlencode("USD");
		$paymentAction = urlencode("Sale");
		$methodToCall = 'DoDirectPayment';


		$nvpstr = '&PAYMENTACTION=' . $paymentAction . '&AMT=' . $amount . '&CREDITCARDTYPE=' . $creditCardType . '&ACCT=' . $creditCardNumber . '&EXPDATE=' . $padDateMonth . $expDateYear . '&CVV2=' . $cvv2Number . '&FIRSTNAME=' . $firstName . '&LASTNAME=' . $lastName . '&STREET=' . $address1 . '&CITY=' . $city . '&STATE=' . $state . '&ZIP=' . $zip . '&COUNTRYCODE=US&CURRENCYCODE=' . $currencyCode;
		$environment = PAYPAL_ENVIROMENT; // or 'beta-sandbox' or live
		$paypalPro = new Paypal($paypal_username, $paypal_password, $paypal_signature, $environment);
		$resArray = $paypalPro->PPHttpPost('DoDirectPayment', $nvpstr);
		$ack = strtoupper($resArray["ACK"]);

		if (stristr($ack, 'SUCCESS') || stristr($ack, 'SUCCESSWITHWARNING')) {

			$this->data['PaypalResponce'] = $resArray;
			$subscription_payment_data = array();
			$subscription_payment_data['Amount'] = urldecode($resArray['AMT']);
			$subscription_payment_data['TransactionID'] = urldecode($resArray['TRANSACTIONID']);
			$subscription_payment_data['CreatedBy'] = $userID;
			$subscription_payment_data['UpdatedBy'] = $userID;
			$subscription_payment_data['Successful'] = 1;
			$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data);
			$subscription = array();
			$subscription['UserID'] = $userID;
			//$subscription['SubscriptionPlanID'] = $this->input->post("planID");
			$subscription['SubscriptionPaymentID'] = $subscription_payment_id;
			$subscription['StartDate'] = $this->globalPayment['ProRateSubscriptionStartDate'];
			$subscription['EndDate'] = $this->globalPayment['ProRateSubscriptionEndDate'];

			/*if($this->globalPayment['GetUserSubscription']['EndDate']!=""){
																															   if($this->globalPayment['subscriptionPlanPrice'] > $this->globalPayment['currentPrice']) {
																																   $subscription['StartDate'] = date("m-d-Y h:i:s");
																																   $subscription['EndDate'] = 	date('m-d-Y h:i:s', strtotime('+1 month'));
																																   
																															   }else {
																																   $subscription['StartDate'] = $this->globalPayment['GetUserSubscription']['EndDate'];
																																   $lastSubscriptionDate = $this->globalPayment['GetUserSubscription']['EndDate'];
																																   $subscription['EndDate'] = date("m-d-Y h:i:s", strtotime("$lastSubscriptionDate +1 month"));
																															   }
																														   
																															   
																																			   
																														   }else {	
																															   $subscription['StartDate'] = date("m-d-Y h:i:s");
																															   $subscription['EndDate'] = 	date('m-d-Y h:i:s', strtotime('+1 month'));
																														   }*/

			$subscription['CreatedBy'] = $userID;
			$subscription['UpdatedBy'] = $userID;
			$getSubscriptionID = $this->SubscriptionModel->getSubscriptionID($userID);

			if (isset($getSubscriptionID) && $getSubscriptionID['ID'] != "") {

				$this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription, 'ID', $getSubscriptionID['ID']);
				$subscriptionID = $getSubscriptionID['ID'];
			} else {
				$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription);
			}

			$update_user_role = array();
			$update_user_role['UserRoleID'] = $this->globalPayment['planInfo']['UserRoleID'];
			$update_user_role['UpdatedBy'] = $userID;
			// Save Subscription Package
			if ($this->globalPayment['AdditionalKey'] != "") {
				$subscriptionPackage = array();
				$subscriptionPackage['SubscriptionID'] = $subscriptionID;
				$subscriptionPackage['SubscriptionPlanID'] = ADDITIONAL_KEY_ID;
				$subscriptionPackage['Quantity'] = $this->globalPayment['AdditionalKey'];
				$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);
			}
			if ($this->globalPayment['AdditionalLocation'] != "") {
				$subscriptionPackage = array();
				$subscriptionPackage['SubscriptionID'] = $subscriptionID;
				$subscriptionPackage['SubscriptionPlanID'] = ADDITIONAL_LOCATION_ID;
				$subscriptionPackage['Quantity'] = $this->globalPayment['AdditionalLocation'];
				$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);
			}

			if ($this->globalPayment['planID'] != "") {
				$subscriptionPackage = array();
				$subscriptionPackage['SubscriptionID'] = $subscriptionID;
				$subscriptionPackage['SubscriptionPlanID'] = $this->globalPayment['planID'];
				$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);
			}



			if ($subscription_payment_id != "" && $subscription_payment_id != NULL && $subscription_payment_id != "0") {
				$update_subscription_payment_data = array();
				$update_subscription_payment_data['SubscriptionID'] = $subscriptionID;
				$update_subscription_payment_data['UpdatedBy'] = $userID;
				$this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $update_subscription_payment_data, 'ID', $subscription_payment_id);
			}

			$this->UniversalModel->save(TABLE_USER, $update_user_role, 'ID', $userID);

			$this->session->set_userdata('UserRoleID', $update_user_role['UserRoleID']);
			$this->session->set_userdata('user_id', $userID);
			$this->session->set_userdata('subscription_plan_id', $this->input->post("planID"));
			$this->session->set_userdata('UserSubscriptionID', $subscriptionID);
			$this->session->set_userdata('KeyPlanID', $this->input->post("KeyLimitPlanID"));

			$keyLimit = $this->globalPayment['keyLimit'] + $this->globalPayment['AdditionalKey'];
			//$totalAvailableKeys = $this->globalPayment['totalAvailableKeys'];	
			$getcountCompanyKeys = $this->SubscriptionModel->getcountCompanyKeys($userID);
			$totalAvailableKeys = 0;
			if ($getcountCompanyKeys['TotalAvaibaleKeys'] != "") {
				$totalAvailableKeys = $getcountCompanyKeys['TotalAvaibaleKeys'];
			}
			if ($keyLimit > $totalAvailableKeys && $keyLimit > 0) {
				$keyLimit = $keyLimit - $totalAvailableKeys;
				if ($keyLimit > 0) {
					for ($companykeyLimit = 1; $companykeyLimit <= $keyLimit; $companykeyLimit++) {
						$CompanyKey = array(
							'CompanyID' => NULL,
							'KeyOwner' => $userID,
							'IssuedBy' => NULL,
							'IssuedTo' => NULL,
							'CompanyPersonRole' => NULL,
							'Status' => NULL,
							'CreatedBy' => $userID,
							'UpdatedBy' => $userID
						);
						$this->UniversalModel->save(TABLE_COMPANY_KEY, $CompanyKey);
					}
				}


			}
			$this->setUserAccess($this->session->userdata('user_id'));
			redirect("pricing/paymentconfirmation");
		} else {
			$this->data['PaypalResponce'] = $resArray;					//redirect("signup/plans");	
		}
	}


	function updateUserProfileOnPayment()
	{

		$userID = $this->session->userdata('user_id');

		if (userSubscriptionIsValid($userID) == '' && userSubscriptionExist($userID) > 0) {

			if ($this->session->userdata('UserRoleID') != USER_ROLE_ADMINISTRATOR) {
				$this->UniversalModel->save(TABLE_USER, array('UserRoleID' => USER_ROLE_PROFESSIONAL_USER), "ID", $userID);
				$this->session->set_userdata('UserRoleID', USER_ROLE_PROFESSIONAL_USER);
			}

		} elseif ($this->session->userdata('UserRoleID') != USER_ROLE_PROFESSIONAL_USER) {

			$Comdetail = $this->UniversalModel->getRecord(TABLE_COMPANY, array('Owner' => $userID));

			$this->UniversalModel->save(TABLE_COMPANY, array('Name' => $this->input->post('company')), "ID", $Comdetail->ID);

			if ($this->session->userdata('UserRoleID') != USER_ROLE_ADMINISTRATOR) {
				$this->UniversalModel->save(TABLE_USER, array('UserRoleID' => USER_ROLE_FREE_PROFESSIONAL), "ID", $userID);
				$this->session->set_userdata('UserRoleID', USER_ROLE_FREE_PROFESSIONAL);
			}

		}

	}

	public function UpdateSubscriptionDate($subsData, $successful)
	{

		$subscription = array();
		$subscription['UserID'] = $subsData["UserID"];
		//$subscription['SubscriptionPlanID'] = $this->input->post("planID");

		$subscription['StartDate'] = date($this->config->item('sitedatedbrev'), strtotime("first day of this month"));
		$subscription['EndDate'] = date($this->config->item('sitedatedbrev'), strtotime($subscription['StartDate']));

		$latestsubscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription, "ID", $subsData["ID"]);

	}

	/**
	 * Function Name -  authorized_payment()
	 * Function Description - Authorized.net Payment 
	 */
	function authorized_payment()
	{
		//error_reporting(E_ALL);	ini_set('display_errors',1);

		$this->proRating();

		$userID = $this->session->userdata('user_id'); //current logged user id
		/********get and set userdetail************/
		$UserDetail = $this->UserModel->getUserDetail($userID)[0];
		$firstName = $UserDetail['FirstName'];
		$lastName = $UserDetail['LastName'];
		$email_address = $UserDetail['EmailAddress'];
		$shipping_first_name = $UserDetail['FirstName'];
		$shipping_last_name = $UserDetail['LastName'];
		$UserDetailPhone = $this->UserModel->getPersonPhoneData($UserDetail['PersonID'])[0];
		$phone_number = '';
		if (!empty($UserDetailPhone)) {
			$phone_number = $UserDetailPhone['CountryCode'] . "-" . $UserDetailPhone['AreaCode'] . "-" . $UserDetailPhone['Number'];
		}
		$UserDetailAddress = $this->UserModel->getPersonAddress($UserDetail['PersonID'])[0];
		$shipping_address = '';
		$shipping_city = '';
		$shipping_state = '';
		$shipping_zip = '';
		if (!empty($UserDetailAddress)) {
			$shipping_address = $UserDetailAddress['AddressLine1'];
			$shipping_city = $UserDetailAddress['City'];
			$shipping_state = $UserDetailAddress['State'];
			$shipping_zip = $UserDetailAddress['Zip'];
		}
		/********get and set userdetail end************/

		//billing form section
		$customerAddress = urlencode($this->input->post('customer_address'));
		$customerCity = urlencode($this->input->post('customer_city'));
		$customerState = urlencode($this->input->post('customer_state'));
		$customerZip = urlencode($this->input->post('customer_zip'));
		$creditCardType = urlencode($this->input->post('creditCardType'));
		$creditCardNumber = urlencode($this->input->post('creditCardNumber'));
		$expDateMonth = urlencode($this->input->post('expiry_month'));
		$padDateMonth = str_pad($expDateMonth, 2, '0', STR_PAD_LEFT);
		$expDateYear = urlencode($this->input->post('expiry_year'));
		$cvv2Number = urlencode($this->input->post('cvv'));
		$amount = $this->input->post('hiddenTotalAmount');
		$currencyCode = urlencode("USD");
		$expDateYear = urlencode($this->input->post('expiry_year'));
		$cvv2Number = urlencode($this->input->post('cvv'));
		$expirationDate = $expDateYear . "-" . $padDateMonth;

		$amountTotalAuth = $amount;
		$description = "Plan Price : " . $this->globalPayment['planInfo']['Price'] . ", " . $this->globalPayment['AdditionalKeyPaymentDescription'] . "  " . $this->globalPayment['AdditionalLocationPaymentDescription'];
		/* error_reporting(E_ALL);
																				ini_set('display_errors',1); */

		$this->load->library('AuthorizeDotnet');
		$authObj = new AuthorizeDotnet();
		$companyName = $this->input->post('company');
		$country = 'USA';
		$description = 'Subscription profile for charge amount';
		//$authObj->createCustomerProfile($cardnumber, $expiredate,  $email, $firstname, $lastname, $company, $address, $city, $state, $zip, $country, $description);

		$latestSubscription = $this->SubscriptionModel->getLastSubscription($userID);
		// echo '<pre>'; print_r($latestSubscription); die;
		/*if(isset($CurrentMonthSubscription) && count($CurrentMonthSubscription) > 0) {
																					foreach($CurrentMonthSubscription as $record){
																						$lastSubscriotionPlanPriceTotal+=$record['Amount'];
																					}
																				} */
		//echo userSubscriptionIsValid($userID);

		/** create subscription for new user */
		if ($latestSubscription["ID"] < 1) {
			
			
			//create profile and subscription in Auth.net
			$paymentResponse = $this->createProfile($creditCardNumber, $expirationDate, $email_address, $firstName, $lastName, $companyName, $customerAddress, $customerCity, $customerState, $customerZip, $country, $description);

			//create entry in db tables - (subscription date to the next month)Subscription, subscription_payment, subscription_package
			$latestsubscriptionID = $this->createSubscription($paymentResponse);

			$subscriptionPackage = array();
			$subscriptionPackage['SubscriptionID'] = $latestsubscriptionID;
			$subscriptionPackage['SubscriptionPlanID'] = FREE_PROFESSIONAL_LOCATION_ID;
			$subscriptionPackage['Quantity'] = '1';
			$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);

			$this->createSubscriptionPayment($amount, $latestsubscriptionID, null, 1);

			//change UserRoleID to 7(Free Professional)
			if ($this->session->userdata('UserRoleID') != USER_ROLE_ADMINISTRATOR) {

				$this->UniversalModel->save(TABLE_USER, array('UserRoleID' => USER_ROLE_FREE_PROFESSIONAL), "ID", $userID);
				$this->session->set_userdata('UserRoleID', USER_ROLE_FREE_PROFESSIONAL);
			}

			$this->session->set_flashdata('message_success', 'Payment successfull completed');
			redirect("pricing/paymentconfirmation");
			/** change credit card details for new user */
		} elseif ($latestSubscription["Successful"] == 1 && userSubscriptionIsValid($userID) > 0) {
			//update customer profile in Auth.Net
			
			$profileResponse = $authObj->updateCustomerPaymentProfile($latestSubscription['ProfileId'], $latestSubscription['PaymentProfileId'], $creditCardNumber, $expirationDate, $email_address, $firstName, $lastName, $companyName, $customerAddress, $customerCity, $customerState, $customerZip, $country, $description);
			
			if ($profileResponse['errorCode'] == 'E00003' || $profileResponse == '' ) {
				
				$profileResponse = $this->createProfile($creditCardNumber, $expirationDate, $email_address, $firstName, $lastName, $companyName, $customerAddress, $customerCity, $customerState, $customerZip, $country, $description);
			}
			
			$this->session->set_userdata('profileUpdated', '1');
			// echo '<pre>'; print_r($profileResponse); die;
			/**check error if user does not exist error then need to create the user on Auth Profile*/

			//update profileId and paymentProfileId in Subscription Table (if changes in case of updation of profile)
			$subscription['ProfileId'] = $paymentResponse["ProfileId"];
			$subscription['PaymentProfileId'] = $paymentResponse["PaymentProfileId"];
			$this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription, 'ID',$latestSubscription["ID"]);


			//$this->UpdateProfileIdSubscription($profileResponse, $latestSubscription["ID"]);
			$this->session->set_flashdata('message_success', 'Profile updated successfully');
			redirect("/pricing/paymentconfirmation");
			/** payment declined when cron executed */
		} elseif ($latestSubscription["Successful"] == 0 && userSubscriptionIsValid($userID) == "" && (($latestSubscription['UserRoleID'] == USER_ROLE_FREE_PROFESSIONAL) || ($latestSubscription['UserRoleID'] == USER_ROLE_PROFESSIONAL_USER))) {
			// echo 'dsf'; die;
			
			$merchantCustId = "M_" . substr($email_address, 0, 18);
			$profileResponse = $authObj->updateCustomerPaymentProfile($latestSubscription['ProfileId'], $latestSubscription['PaymentProfileId'], $creditCardNumber, $expirationDate, $email_address, $firstName, $lastName, $companyName, $customerAddress, $customerCity, $customerState, $customerZip, $country, $description);
			if ($profileResponse['errorCode'] == 'E00003') {
				$profileResponse = $this->createProfile($creditCardNumber, $expirationDate, $email_address, $firstName, $lastName, $companyName, $customerAddress, $customerCity, $customerState, $customerZip, $country, $description);
			}
			if ($latestSubscription["Amount"] <= 0) {
				$latestSubscription["Amount"] = $this->getSubscriptionAmountProfession($latestSubscription["ID"]);
			}
			
			$latestSubscription["Amount"] = $this->globalPayment['subscriptionPlanPrice'];
			if ($latestSubscription["Amount"] > 0) {
				//update customer profile in Auth.Net
				/**check error if user does not exist error then need to create the user on Auth Profile*/

				//update profileId and paymentProfileId (if changes in case of updation of profile), start_date and last_date in Subscription Table, save date in subscription_payment
				// $this->UpdateProfileIdSubscription($profileResponse, $latestSubscription["ID"]);
				if ($profileResponse["ProfileId"] > 1 && $profileResponse["PaymentProfileId"] > 1) {
					//charge customer on Auth.net

					$paymentResponse = $authObj->chargeCustomerProfile($profileResponse["ProfileId"], $profileResponse["PaymentProfileId"], $latestSubscription["Amount"]);

					//*****************************amount transaction for testing is 0.01 USD
					// $paymentResponse = $authObj->chargeCustomerProfile( $profileResponse["ProfileId"], $profileResponse["PaymentProfileId"], 0.01 );
					//*****************************amount transaction for testing is 0.01 USD

					// pr($paymentResponse); die;
					if ($paymentResponse["ResponseCode"] == '1') {

						$this->UniversalModel->save(TABLE_USER, array('UserRoleID' => USER_ROLE_PROFESSIONAL_USER), "ID", $userID);
						$this->session->set_userdata('UserRoleID', USER_ROLE_PROFESSIONAL_USER);



						$getSubscriptionID = $this->SubscriptionModel->getSubscriptionID($userID);
						// pr($getSubscriptionID); die;
						$latestsubscriptionID = $getSubscriptionID['ID'];

						if (isset($getSubscriptionID) && $getSubscriptionID['ID'] != "") {
							$this->UpdateProfileIdSubscription($profileResponse, $latestsubscriptionID);
							$subscription_payment_data = array();
							$subscription_payment_data['Successful'] = 1;
							$this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data, "SubscriptionID", $latestsubscriptionID);
						} else {
							$subscriptionid = $this->createSubscription($profileResponse);
							$this->createSubscriptionPayment($latestSubscription["Amount"], $subscriptionid, null, 1);
							$subscriptionPackage = array();
							$subscriptionPackage['SubscriptionID'] = $subscriptionid;
							// update the subscription plan id in subscription package table after enroll in the professional plan
							$subscriptionPackage['SubscriptionPlanID'] = PROFESSIONAL_LOCATION_ID;
							$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage, "SubscriptionID", $latestSubscription["ID"]);

						}
						$keyLimit = $this->globalPayment['keyLimit'] + $this->globalPayment['AdditionalKey'];
						//$totalAvailableKeys = $this->globalPayment['totalAvailableKeys'];	
						$getcountCompanyKeys = $this->SubscriptionModel->getcountCompanyKeys($userID);
						// pr($getcountCompanyKeys);
						// die;	
						$totalAvailableKeys = 0;
						if ($getcountCompanyKeys['TotalAvaibaleKeys'] != "") {
							$totalAvailableKeys = $getcountCompanyKeys['TotalAvaibaleKeys'];
						}
						if ($keyLimit > $totalAvailableKeys && $keyLimit > 0) {
							$keyLimit = $keyLimit - $totalAvailableKeys;
							if ($keyLimit > 0) {
								for ($companykeyLimit = 1; $companykeyLimit <= $keyLimit; $companykeyLimit++) {
									$CompanyKey = array(
										'CompanyID' => NULL,
										'KeyOwner' => $userID,
										'IssuedBy' => NULL,
										'IssuedTo' => NULL,
										'CompanyPersonRole' => NULL,
										'Status' => NULL,
										'CreatedBy' => $userID,
										'UpdatedBy' => $userID
									);
									
									$this->UniversalModel->save(TABLE_COMPANY_KEY, $CompanyKey);
								}
							}


						}
						
						$this->session->set_flashdata('message_success', 'Payment successfull completed');
						redirect("pricing/paymentconfirmation");

					} else {
						$this->session->set_flashdata('displayError', 'Payment is not successfull');
						redirect("pricing");
					}

				} else {
					$this->session->set_flashdata('displayError', 'Profile have not created on payment gateway');
					redirect("pricing");
				}

			} else {
				$this->session->set_flashdata('displayError', 'Subscription amount is 0.00');
				redirect("pricing");
			}

			/** downgraded user */
		} else {
			
			//create customer profile in Auth.Net
			$paymentResponse = $this->createProfile($creditCardNumber, $expirationDate, $email_address, $firstName, $lastName, $companyName, $customerAddress, $customerCity, $customerState, $customerZip, $country, $description);
			//update Profile Id and Payment Profile Id for the Customer Profile created on Auth.Net
			// $this->UpdateProfileIdSubscription($paymentResponse, $latestSubscription["ID"]);
			//pr($paymentResponse);
			//total no of records
			$total = $this->getSubscriptionRecord($userID);
		
			$amountcharge = $latestSubscription["Amount"];
			
			// if ($total < TOTALFREE_RECORDS) {
				
			// 	$successful = 1;
			// 	$userID = $this->session->userdata('user_id');

			// 	$subscription = array();
			// 	$subscription['ProfileId'] = $paymentResponse["ProfileId"];
			// 	$subscription['PaymentProfileId'] = $paymentResponse["PaymentProfileId"];
			// 	$this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription, 'ID', $latestSubscription["ID"]);

			// 	$userID = $this->session->userdata('user_id');
			// 	//update profileId and paymentProfileId in Subscription Table, save date in subscription_payment, subscription_package
			// 	//$this->UpdateProfileIdSubscription($paymentResponse, $latestSubscription["ID"]);
			// 	//$this->UpdateSubscriptionDate($latestSubscription, $successful);
			// 	//change UserRoleID to 4(professional User)
			// 	if (isset($latestSubscription["ProfileID"]) && $latestSubscription["ProfileID"] != '') {
			// 		$this->UniversalModel->save(TABLE_USER, array('UserRoleID' => USER_ROLE_FREE_PROFESSIONAL), "ID", $latestSubscription["UserID"]);
			// 		$this->session->set_userdata('UserRoleID', USER_ROLE_FREE_PROFESSIONAL);
			// 	}
			// 	$this->session->set_flashdata('message_success', 'Payment successfull completed');
			// 		redirect("pricing/paymentconfirmation", 'refresh');
			// 		die();
				
			// } elseif ($total >= TOTALFREE_RECORDS) {
				$amountcharge = $this->globalPayment['subscriptionPlanPrice'];
				if ($amountcharge < 1) {
					$amountcharge = $this->getSubscriptionAmountProfession($latestSubscription["ID"]);
				}

				//charge customer on Auth.net
				// $paymentResponse = $authObj->chargeCustomerProfile( $latestSubscription["ProfileId"], $latestSubscription["PaymentProfileId"], $amountcharge );
				$chargeResponse = $authObj->chargeCustomerProfile($paymentResponse['ProfileId'], $paymentResponse['PaymentProfileId'], $amountcharge);
				$successful = 0;
				if ($chargeResponse["ResponseCode"] == 1) {
					$successful = 1;
					
					//update profileId and paymentProfileId in Subscription Table, save date in subscription_payment, subscription_package
					$subsid = $this->createSubscription($latestSubscription, $successful);
					$this->UpdateProfileIdSubscription($paymentResponse, $subsid);
					$this->createSubscriptionPayment($amountcharge, $subsid, null, 1);
					//change UserRoleID to 4(professional User)
					if (isset($latestSubscription["ProfileID"]) && $latestSubscription["ProfileID"] != '') {
						$this->UniversalModel->save(TABLE_USER, array('UserRoleID' => USER_ROLE_PROFESSIONAL_USER), "ID", $latestSubscription["UserID"]);
						$this->session->set_userdata('UserRoleID', USER_ROLE_PROFESSIONAL_USER);
					}
					$subscriptionPackage = array();
					$subscriptionPackage['SubscriptionID'] = $subsid;
					// update the subscription plan id in subscription package table after enroll in the professional plan
					$subscriptionPackage['SubscriptionPlanID'] = PROFESSIONAL_LOCATION_ID;
					// echo'<pre>';print_r($subscriptionPackage);exit();
					$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage, "SubscriptionID", $latestSubscription["ID"]);
					$keyLimit = $this->globalPayment['keyLimit'] + $this->globalPayment['AdditionalKey'];
						//$totalAvailableKeys = $this->globalPayment['totalAvailableKeys'];	
					$getcountCompanyKeys = $this->SubscriptionModel->getcountCompanyKeys($userID);
					// pr($getcountCompanyKeys);
					// die;	
					$totalAvailableKeys = 0;
					if ($getcountCompanyKeys['TotalAvaibaleKeys'] != "") {
						$totalAvailableKeys = $getcountCompanyKeys['TotalAvaibaleKeys'];
					}
					if ($keyLimit > $totalAvailableKeys && $keyLimit > 0) {
						$keyLimit = $keyLimit - $totalAvailableKeys;
						if ($keyLimit > 0) {
							for ($companykeyLimit = 1; $companykeyLimit <= $keyLimit; $companykeyLimit++) {
								$CompanyKey = array(
									'CompanyID' => NULL,
									'KeyOwner' => $userID,
									'IssuedBy' => NULL,
									'IssuedTo' => NULL,
									'CompanyPersonRole' => NULL,
									'Status' => NULL,
									'CreatedBy' => $userID,
									'UpdatedBy' => $userID
								);
								
								$this->UniversalModel->save(TABLE_COMPANY_KEY, $CompanyKey);
							}
						}
					}
						
					$this->session->set_flashdata('message_success', 'Payment successfull completed');
					redirect("pricing/paymentconfirmation", 'refresh');
					die();
				} else {
					$this->session->set_flashdata('displayError', 'Card Details are Invalid');
					redirect("pricing");
				}
			//}
		}
	}


	public function createProfile($creditCardNumber, $expirationDate, $email_address, $firstName, $lastName, $companyName, $customerAddress, $customerCity, $customerState, $customerZip, $country, $description)
	{
		$this->load->library('AuthorizeDotnet');
		$authObj = new AuthorizeDotnet();
		$merchantCustId = "M_" . substr($email_address, 0, 18);
		$paymentResponse = $authObj->createCustomerProfile($creditCardNumber, $expirationDate, $email_address, $firstName, $lastName, $companyName, $customerAddress, $customerCity, $customerState, $customerZip, $country, $description, $merchantCustId);
		if (!empty($paymentResponse['errorCode'])) {
			if ($paymentResponse['errorCode'] == 'E00039') {
				$intnum = filter_var($paymentResponse["errorText"], FILTER_SANITIZE_NUMBER_INT);
				$authObj->deleteCustomerProfile($intnum);
				$paymentResponse = $authObj->createCustomerProfile($creditCardNumber, $expirationDate, $email_address, $firstName, $lastName, $companyName, $customerAddress, $customerCity, $customerState, $customerZip, $country, $description, $merchantCustId);
				return $paymentResponse;
			} else {
				if (strpos($paymentResponse['errorText'], '-') !== false) {
					$paymentResponse['errorText'] = explode('-', $paymentResponse['errorText']);
					$paymentResponse['errorText'] = end($paymentResponse['errorText']);
				}
				$this->session->set_flashdata('displayError', $paymentResponse['errorText']);
				redirect("pricing");
			}
		}
		return $paymentResponse;
	}


	public function getSubscriptionAmountProfession($latestsubscriptionID)
	{

		$subsPackages = $this->SubscriptionModel->getPackagePlan($latestsubscriptionID);

		//pr($subsPackages);
		$plansarr = $this->plansArr();
		//pr($plansarr);

		$totalAmount = 0;
		foreach ($subsPackages as $packages) {
			//pr($packages["PlanID"]);die();
			//Using static value  
			if ($packages["KeyLimit"] > 0) {
				$totalAmount += ($this->globalPayment['subscriptionPlanPrice'] * $packages["Quantity"]);
			}

			if ($packages["LocationLimit"] > 0) {
				$totalAmount += (1 * $packages["Quantity"]);
			}

		}
		//echo $totalAmount; die();
		return $totalAmount;
	}



	function createSubscriptionPayment($amount, $latestsubscriptionID, $transactionID, $successfull = 1)
	{
		$userID = $this->session->userdata('user_id');
		$subscription_payment_data = array();
		$subscription_payment_data['Amount'] = urldecode($amount);
		$subscription_payment_data['SubscriptionID'] = $latestsubscriptionID;
		$subscription_payment_data['TransactionID'] = $transactionID;
		$subscription_payment_data['CreatedBy'] = $userID;
		$subscription_payment_data['UpdatedBy'] = $userID;
		$subscription_payment_data['Successful'] = $successfull;
		$this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data);
	}

	function UpdateProfileIdSubscription($paymentResponse, $subscription_id)
	{
		// echo '<pre>'; print_r($paymentResponse); die;
		$userID = $this->session->userdata('user_id');

		$subscription = array();
		$subscription['ProfileId'] = $paymentResponse["ProfileId"];
		$subscription['PaymentProfileId'] = $paymentResponse["PaymentProfileId"];
		$this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription, 'ID', $subscription_id);

		$userID = $this->session->userdata('user_id');
		$this->UniversalModel->save(TABLE_USER, array('UserRoleID' => USER_ROLE_PROFESSIONAL_USER), "ID", $userID);
		$this->session->set_userdata('UserRoleID', USER_ROLE_PROFESSIONAL_USER);
		//die('dsdsfdsfdf');

	}

	function createSubscription($paymentResponse, $subscription_payment_id = null)
	{
		$userID = $this->session->userdata('user_id');

		$subscription = array();
		$subscription['UserID'] = $userID;
		$subscription['StartDate'] = $this->globalPayment['ProRateSubscriptionStartDate'];
		$subscription['EndDate'] = $this->globalPayment['ProRateSubscriptionEndDate'];
		$subscription['ProfileId'] = $paymentResponse["ProfileId"];
		$subscription['PaymentProfileId'] = $paymentResponse["PaymentProfileId"];
		$subscription['CreatedBy'] = $userID;
		$subscription['UpdatedBy'] = $userID;

		$latestsubscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription);

		return $latestsubscriptionID;

	}

	//elseif($paymentResponse["errorCode"]=='E00039' && userSubscriptionIsValid($userID)!=''){}

	/**
	 * Function Name -  paymentconfirmation()
	 * Function Description - Payment Confirmation 
	 */
	function paymentconfirmation()
	{
		/***$userID = $this->session->userdata('user_id');
																				$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);
																				$this->session->set_userdata('UserSubscriptionID',$GetUserSubscription['ID']);
																				$UserSubscriptionInfo = $this->SubscriptionModel->getUserSubscription($this->session->userdata('UserSubscriptionID'));
																				
																				// $this->session->set_userdata('profileUpdated', '1');
																				// echo '<pre>'; print_r($this->session->userdata);die;
																				$this->data['UserSubscriptionInfo'] = $UserSubscriptionInfo;
																				$userplanName = '';
																				$userPlanPrice = 0;
																				$KeyAvaible = '0';
																				$KeyAvaiblePrice = '0.00';
																				$LocationAvaible = '0';
																				$LocationLimitPrice = '0.00';
																				foreach($UserSubscriptionInfo as $record){
																					$userPlanPrice = $record['Price'];
																					if($record['UserRoleID']!=NULL && $record['UserRoleID']!=""){				
																						$userplanName = $record['PlanName'];
																						$userPlanPrice = $record['Price'];
																						$KeyAvaible+= $record['KeyLimit'];
																						$LocationAvaible+= $record['LocationLimit'];
																					}
																					if($record['KeyLimit']!=NULL && $record['LocationLimit']=="0" && $record['UserRoleID']==NULL ){
																						$KeyAvaible+= $record['KeyLimit'];
																						$KeyAvaiblePrice = $record['Price'];
																						
																						
																					}
																					if($record['LocationLimit']!=NULL && $record['LocationLimit']!="0"){
																						
																						$LocationAvaible+= $record['LocationLimit'];
																						$LocationLimitPrice = $record['Price'];
																						
																					}
																				}
																				// $this->session->set_userdata('profileUpdated', '0');
																				$profileUpdated = $this->session->userdata('profileUpdated');
																				// echo 'dsf'.$profileUpdated
																				if (!empty($profileUpdated)) {
																					$userPlanPrice = 0;
																					$this->session->set_userdata('profileUpdated', '0');
																				}
																				// if (isset($this->session->userdata('profileUpdated')) && !empty($this->session->userdata('profileUpdated'))) {
																				// 	$userPlanPrice = 0;
																				// 	$this->session->set_userdata('profileUpdated', '0');
																					
																				// }
																				$information_data = array();	
																				$userID = $this->session->userdata('user_id');
																				$information_data['totalnumberofSubsRecord'] = $this->getSubscriptionRecord($userID);
																					
																				$information_data['userplanName'] = $userplanName;
																				$information_data['userPlanPrice'] = $userPlanPrice;
																				$information_data['KeyAvaible'] = $KeyAvaible;
																				$information_data['KeyAvaiblePrice'] = $KeyAvaiblePrice;
																				$information_data['LocationAvaible'] = $LocationAvaible;
																				$information_data['LocationLimitPrice'] = $LocationLimitPrice;
																				$information_data['TotalPrice'] = $LocationLimitPrice+$KeyAvaiblePrice+$userPlanPrice;
																				$this->load->view('pricing/confirmation',$information_data);**/

		$userID = $this->session->userdata('user_id');
		$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);
		$this->session->set_userdata('UserSubscriptionID', $GetUserSubscription['ID']);
		$UserSubscriptionInfo = $this->SubscriptionModel->getUserSubscription($this->session->userdata('UserSubscriptionID'));

		// $this->session->set_userdata('profileUpdated', '1');
		// echo '<pre>'; print_r($this->session->userdata);die;
		$this->data['UserSubscriptionInfo'] = $UserSubscriptionInfo;
		$userplanName = '';
		$userPlanPrice = 0;
		$KeyAvaible = '0';
		$KeyAvaiblePrice = '0.00';
		$LocationAvaible = '0';
		$LocationLimitPrice = '0.00';
		foreach ($UserSubscriptionInfo as $record) {
			$userPlanPrice = $record['Price'];
			/*if($record['UserRoleID']!=NULL && $record['UserRoleID']!=""){				
																															$userplanName = $record['PlanName'];
																															$userPlanPrice = $record['Price'];
																															$KeyAvaible+= $record['KeyLimit'];
																															$LocationAvaible+= $record['LocationLimit'];
																														}
																														if($record['KeyLimit']!=NULL && $record['LocationLimit']=="0" && $record['UserRoleID']==NULL ){
																															$KeyAvaible+= $record['KeyLimit'];
																															$KeyAvaiblePrice = $record['Price'];
																															
																															
																														}
																														if($record['LocationLimit']!=NULL && $record['LocationLimit']!="0"){
																															
																															$LocationAvaible+= $record['LocationLimit'];
																															$LocationLimitPrice = $record['Price'];
																															
																														}*/
		}
		// $this->session->set_userdata('profileUpdated', '0');
		$profileUpdated = $this->session->userdata('profileUpdated');
		// echo 'dsf'.$profileUpdated
		if (!empty($profileUpdated)) {
			$userPlanPrice = 0;
			$this->session->set_userdata('profileUpdated', '0');
		}
		// if (isset($this->session->userdata('profileUpdated')) && !empty($this->session->userdata('profileUpdated'))) {
		// 	$userPlanPrice = 0;
		// 	$this->session->set_userdata('profileUpdated', '0');

		// }
		$information_data = array();
		$userID = $this->session->userdata('user_id');
		$information_data['totalnumberofSubsRecord'] = $this->getSubscriptionRecord($userID);

		$information_data['userplanName'] = $userplanName;
		$information_data['userPlanPrice'] = $userPlanPrice;
		$information_data['KeyAvaible'] = $KeyAvaible;
		$information_data['KeyAvaiblePrice'] = $KeyAvaiblePrice;
		$information_data['LocationAvaible'] = $LocationAvaible;
		$information_data['LocationLimitPrice'] = $LocationLimitPrice;
		$information_data['TotalPrice'] = $LocationLimitPrice + $KeyAvaiblePrice + $userPlanPrice;
		$this->load->view('pricing/confirmation', $information_data);
	}

	/**
	 * Function Name -  keylocationpayment()
	 * Function Description - Key Location Payment Paypal Process 
	 */
	function keylocationpayment()
	{

		$keyAmount = '0';
		$LocationPlanAmount = '0';
		$KeyLimitPlanID = $this->input->post("KeyLimitPlanID");
		$LocationLimitPlanID = $this->input->post("LocationLimitPlanID");
		$keyLimit = 0;
		$LocationLimit = 0;
		if ($KeyLimitPlanID != "") {
			$keyPlanInfo = $this->SubscriptionModel->getPlanInfo($KeyLimitPlanID);
			$keyAmount = $keyPlanInfo['Price'];
			$keyLimit += $keyPlanInfo['KeyLimit'];
		}
		if ($LocationLimitPlanID != "") {
			$LocationPlanInfo = $this->SubscriptionModel->getPlanInfo($LocationLimitPlanID);
			$LocationPlanAmount = $LocationPlanInfo['Price'];
			$LocationLimit += $LocationPlanInfo['LocationLimit'];
		}
		if ($this->session->userdata('user_id')) {
			$userID = $this->session->userdata('user_id');
			$RegisrationPage = false;

		} elseif ($this->session->userdata('signup_user_id')) {
			$userID = $this->session->userdata('signup_user_id');
			$RegisrationPage = true;
		}
		$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);
		$paypal_username = PAYPAL_API_USERNAME;
		$paypal_password = PAYPAL_API_PASSWORD;
		$paypal_signature = PAYPAL_API_SIGNATURE;
		$this->load->library('Paypal');
		$firstName = urlencode($this->input->post('first_name'));
		$lastName = urlencode($this->input->post('last_number'));
		$creditCardType = urlencode($this->input->post('creditCardType'));
		$creditCardNumber = urlencode($this->input->post('creditCardNumber'));
		$expDateMonth = urlencode($this->input->post('expiry_month'));
		$padDateMonth = str_pad($expDateMonth, 2, '0', STR_PAD_LEFT);
		$expDateYear = urlencode($this->input->post('expiry_year'));
		$cvv2Number = urlencode($this->input->post('cvv'));
		$address1 = '';
		$address2 = '';
		$city = '';
		$state = '';
		$zip = '';
		$amount = urlencode($keyAmount + $LocationPlanAmount);
		$currencyCode = urlencode("USD");
		$paymentAction = urlencode("Sale");
		$methodToCall = 'DoDirectPayment';

		//CreateRecurringPaymentsProfile 
		$nvpstr = '&PAYMENTACTION=' . $paymentAction . '&AMT=' . $amount . '&CREDITCARDTYPE=' . $creditCardType . '&ACCT=' . $creditCardNumber . '&EXPDATE=' . $padDateMonth . $expDateYear . '&CVV2=' . $cvv2Number . '&FIRSTNAME=' . $firstName . '&LASTNAME=' . $lastName . '&STREET=' . $address1 . '&CITY=' . $city . '&STATE=' . $state . '&ZIP=' . $zip . '&COUNTRYCODE=US&CURRENCYCODE=' . $currencyCode;
		$environment = PAYPAL_ENVIROMENT; // or 'beta-sandbox' or live
		$paypalPro = new Paypal($paypal_username, $paypal_password, $paypal_signature, $environment);
		$resArray = $paypalPro->PPHttpPost('DoDirectPayment', $nvpstr);
		$ack = strtoupper($resArray["ACK"]);

		if (stristr($ack, 'SUCCESS') || stristr($ack, 'SUCCESSWITHWARNING')) {
			$this->data['PaypalResponce'] = $resArray;
			$subscription_payment_data = array();
			$subscription_payment_data['Amount'] = urldecode($resArray['AMT']);
			$subscription_payment_data['TransactionID'] = urldecode($resArray['TRANSACTIONID']);
			$subscription_payment_data['CreatedBy'] = $userID;
			$subscription_payment_data['UpdatedBy'] = $userID;
			$subscription_payment_data['Successful'] = 1;
			$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data);
			$subscription = array();
			$subscription['UserID'] = $userID;
			//$subscription['SubscriptionPlanID'] = $this->input->post("planID");
			$subscription['SubscriptionPaymentID'] = $subscription_payment_id;
			if ($GetUserSubscription['EndDate'] != "") {
				$subscription['StartDate'] = $GetUserSubscription['EndDate'];
				$lastSubscriptionDate = $GetUserSubscription['EndDate'];
				$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime("$lastSubscriptionDate +1 month"));
			} else {
				$subscription['StartDate'] = date($this->config->item('sitedatedbtimerev'));
				$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));
			}

			$subscription['CreatedBy'] = $userID;
			$subscription['UpdatedBy'] = $userID;
			;
			$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription);

			// Save Subscription Package

			if ($KeyLimitPlanID != "") {
				$subscriptionPackage = array();
				$subscriptionPackage['SubscriptionID'] = $subscriptionID;
				$subscriptionPackage['SubscriptionPlanID'] = $KeyLimitPlanID;
				$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);
			}
			if ($LocationLimitPlanID != "") {
				$subscriptionPackage = array();
				$subscriptionPackage['SubscriptionID'] = $subscriptionID;
				$subscriptionPackage['SubscriptionPlanID'] = $LocationLimitPlanID;
				$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);
			}


			$this->session->set_userdata('user_id', $userID);
			$this->session->set_userdata('UserSubscriptionID', $subscriptionID);
			$this->session->set_userdata('KeyPlanID', $this->input->post("KeyLimitPlanID"));
			if ($keyLimit > 0) {
				for ($companykeyLimit = 1; $companykeyLimit <= $keyLimit; $companykeyLimit++) {
					$CompanyKey = array(
						'CompanyID' => NULL,
						'KeyOwner' => $userID,
						'IssuedBy' => NULL,
						'IssuedTo' => NULL,
						'CompanyPersonRole' => NULL,
						'Status' => NULL,
						'CreatedBy' => $userID,
						'UpdatedBy' => $userID
					);
					$this->UniversalModel->save(TABLE_COMPANY_KEY, $CompanyKey);
				}


			}
			$this->setUserAccess($this->session->userdata('user_id'));
			redirect("pricing/keyreceipt");
		} else {
			$this->data['PaypalResponce'] = $resArray;					//redirect("signup/plans");	
		}
	}
	/**
	 * Function Name -  payconfirm()
	 * Function Description - Payment Confirmation 
	 */
	function keyreceipt()
	{
		$UserSubscriptionInfo = $this->SubscriptionModel->getUserSubscription($this->session->userdata('UserSubscriptionID'));

		$this->data['UserSubscriptionInfo'] = $UserSubscriptionInfo;
		$userplanName = '';
		$userPlanPrice = '';
		$KeyAvaible = '0';
		$KeyAvaiblePrice = '0.00';
		$LocationAvaible = '0';
		$LocationLimitPrice = '0.00';
		foreach ($UserSubscriptionInfo as $record) {
			if ($record['KeyLimit'] != NULL && $record['LocationLimit'] == "0" && $record['UserRoleID'] == NULL) {
				$KeyAvaible += $record['KeyLimit'];
				$KeyAvaiblePrice = $record['Price'];
			}
			if ($record['LocationLimit'] != NULL && $record['LocationLimit'] != "0") {
				$LocationAvaible += $record['LocationLimit'];
				$LocationLimitPrice = $record['Price'];
			}
		}
		$information_data = array();

		$information_data['KeyAvaible'] = $KeyAvaible;
		$information_data['KeyAvaiblePrice'] = $KeyAvaiblePrice;
		$information_data['LocationAvaible'] = $LocationAvaible;
		$information_data['LocationLimitPrice'] = $LocationLimitPrice;
		$information_data['TotalPrice'] = $LocationLimitPrice + $KeyAvaiblePrice;
		$this->load->view('pricing/confirm', $information_data);
	}

	/**
	 * Function Name -  downgrade()
	 * Function Description - Down Grade
	 */
	function downgrade()
	{

		$currentMonth = date('m');
		$currentYear = date('Y');
		$cal_days_in_month = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
		$numberofDaysLeft = $cal_days_in_month - date('d');
		$billingDays = $numberofDaysLeft;
		$nextBillingDate = date($this->config->item('sitedatedbtimerev'), strtotime('+' . $billingDays . ' days'));

		if ($this->session->userdata('user_id') == '') {
			redirect('pricing/index');
		}
		$userID = $this->session->userdata('user_id');
		$planID = $this->input->post("PlanID");

		if ($planID == '') {
			redirect('pricing/index');
		}
		$planInfo = $this->SubscriptionModel->getPlanInfo($planID);
		$keyLimit = $planInfo['KeyLimit'];
		$totalAvaibleKeys = '0';
		$getcountCompanyKeys = $this->SubscriptionModel->getcountCompanyKeys($userID);
		if ($getcountCompanyKeys['TotalAvaibaleKeys'] != "") {
			$totalAvailableKeys = $getcountCompanyKeys['TotalAvaibaleKeys'];
		}
		$subscription = array();
		$subscription['UserID'] = $userID;
		if ($subscription_payment_id != "" && $subscription_payment_id != "0") {
			$subscription['SubscriptionPaymentID'] = $subscription_payment_id;
		}

		$subscription['StartDate'] = date($this->config->item('sitedatedbrev'));
		$subscription['EndDate'] = $nextBillingDate;

		$subscription['CreatedBy'] = $userID;
		$subscription['UpdatedBy'] = $userID;

		$getSubscriptionID = $this->SubscriptionModel->getSubscriptionID($userID);
		if (isset($getSubscriptionID) && $getSubscriptionID['ID'] != "") {
			$this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription, 'ID', $getSubscriptionID['ID']);
			$subscriptionID = $getSubscriptionID['ID'];
		} else {
			$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription);
			$subscription_payment_data = array();
			$subscription_payment_data['Amount'] = urldecode($planInfo['Price']);
			$subscription_payment_data['TransactionID'] = '';
			$subscription_payment_data['SubscriptionID'] = $subscriptionID;
			$subscription_payment_data['CreatedBy'] = $userID;
			$subscription_payment_data['UpdatedBy'] = $userID;
			$subscription_payment_data['Successful'] = 1;
			$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data);
		}





		$getSubscriptionID = $this->SubscriptionModel->getSubscriptionID($userID);
		//pr($getSubscriptionID);die();
		if (isset($getSubscriptionID) && $getSubscriptionID['ID'] != "") {

			$this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription, 'ID', $getSubscriptionID['ID']);
			$subscriptionID = $getSubscriptionID['ID'];
		} else {
			$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription);
		}


		$update_user_role = array();
		$update_user_role['UserRoleID'] = $planInfo['UserRoleID'];
		$update_user_role['UpdatedBy'] = $userID;
		// Save Subscription Package					
		if ($planID != "") {
			$subscriptionPackage = array();
			$subscriptionPackage['SubscriptionID'] = $subscriptionID;
			$subscriptionPackage['SubscriptionPlanID'] = $planID;
			$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);
		}
		if ($keyLimit > $totalAvailableKeys && $keyLimit > 0) {
			$keyLimit = $keyLimit - $totalAvailableKeys;
			if ($keyLimit > 0) {
				for ($companykeyLimit = 1; $companykeyLimit <= $keyLimit; $companykeyLimit++) {
					$CompanyKey = array(
						'CompanyID' => NULL,
						'KeyOwner' => $userID,
						'IssuedBy' => NULL,
						'IssuedTo' => NULL,
						'CompanyPersonRole' => NULL,
						'Status' => NULL,
						'CreatedBy' => $userID,
						'UpdatedBy' => $userID
					);
					$this->UniversalModel->save(TABLE_COMPANY_KEY, $CompanyKey);
				}
			}


		}
		echo 1;

	}

	public function proRating()
	{


		$default_key_price = PriceAdditionalPlan(ADDITIONAL_KEY_ID);
		$default_location_price = PriceAdditionalPlan(ADDITIONAL_LOCATION_ID);
		$this->globalPayment['ProRateDefaultKeyPrice'] = $default_key_price;
		$this->globalPayment['ProRateDefaultLocationPrice'] = $default_location_price;


		$currentMonth = date('m');
		$currentYear = date('Y');
		$cal_days_in_month = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
		$numberofDaysLeft = $cal_days_in_month - date('d');
		$billingDays = $numberofDaysLeft;
		$nextBillingDate = date($this->config->item('sitedatedbtimerev'), strtotime('+' . $billingDays . ' days'));
		$userID = $this->session->userdata('user_id');
		$this->data['cal_days_in_month'] = $cal_days_in_month;
		$this->data['numberofDaysLeft'] = $numberofDaysLeft;
		$this->data['default_key_price'] = $default_key_price;
		$this->data['default_location_price'] = $default_location_price;
		$this->globalPayment['ProRateSubscriptionStartDate'] = date($this->config->item('sitedatedbtimerev'));
		$this->globalPayment['ProRateSubscriptionEndDate'] = $nextBillingDate;
		$this->globalPayment['planID'] = $this->input->post("planID");
		$this->globalPayment['keyAmount'] = '0';
		$this->globalPayment['LocationPlanAmount'] = '0';
		$this->globalPayment['KeyLimitPlanID'] = $this->input->post("KeyLimitPlanID");
		$this->globalPayment['LocationLimitPlanID'] = $this->input->post("LocationLimitPlanID");
		$this->globalPayment['keyLimit'] = 0;
		$this->globalPayment['planInfo'] = $this->SubscriptionModel->getPlanInfo($this->globalPayment['planID']);
		$this->globalPayment['keyLimit'] = $this->globalPayment['planInfo']['KeyLimit'];
		$this->globalPayment['GetUserSubscription'] = $this->SubscriptionModel->getLastSubscription($userID);
		$this->globalPayment['totalAvaibleKeys'] = 0;
		$this->globalPayment['getcountCompanyKeys'] = $this->SubscriptionModel->getcountCompanyKeys($userID);

		if ($this->globalPayment['getcountCompanyKeys']['TotalAvaibaleKeys'] != "") {
			$this->globalPayment['totalAvaibleKeys'] = $this->globalPayment['getcountCompanyKeys']['TotalAvaibaleKeys'];
		}

		// PRO Rating
		$UserSubscription = $this->SubscriptionModel->getUserLastSubscription($userID);

		$this->globalPayment['UserSubscription'] = $UserSubscription;
		$lastSubscriotionPlanPriceTotal = '0';
		$CurrentMonthSubscription = $this->SubscriptionModel->CurrentMonthSubscription($userID);

		if (isset($CurrentMonthSubscription) && !empty($CurrentMonthSubscription) > 0) {
			foreach ($CurrentMonthSubscription as $record) {
				$lastSubscriotionPlanPriceTotal += $record['Amount'];
			}
		}
		if ($this->session->userdata('UserRoleID') == USER_ROLE_FREE_USER) {
			$lastSubscriotionPlanPriceTotal = 0;
		}
		//echo $lastSubscriotionPlanPriceTotal;die;

		$dayLeft = 0;
		$PerDayPrice = 0;
		$subTractDaysPrice = 0;
		$currentPrice = 0;
		$lastSubscriotionPlanPrice = 0;
		$subscriptionPlanPrice = $this->globalPayment['planInfo']['Price'];
		//Removed pro rating from subscription price - Robert
		$lastSubscriotionPlanPrice = $lastSubscriotionPlanPriceTotal;
		if ($subscriptionPlanPrice > $lastSubscriotionPlanPriceTotal) {
			$subscriptionPlanPrice = $subscriptionPlanPrice - $lastSubscriotionPlanPriceTotal;
			//$subscriptionPlanPrice = $subscriptionPlanPrice/$cal_days_in_month*$numberofDaysLeft;
		} else {

			//$subscriptionPlanPrice = $subscriptionPlanPrice/$cal_days_in_month*$numberofDaysLeft;
		}

		//echo $subscriptionPlanPrice."<br>";
		$this->globalPayment['AdditionalKey'] = '';
		$this->globalPayment['AdditionalLocation'] = '';
		$this->globalPayment['AdditionalKeyPaymentDescription'] = '';
		$this->globalPayment['AdditionalLocationPaymentDescription'] = '';

		if ($this->input->post('KeyValue') && $this->input->post('KeyValue') != "0" && $this->input->post('KeyValue') != NULL) {

			//$keyPrice = $default_key_price/$cal_days_in_month*$numberofDaysLeft;	
			$keyPrice = $default_key_price;
			$this->globalPayment['AdditionalKey'] = $this->input->post('KeyValue');
			$this->globalPayment['ProRatePerAddtionalKeyPrice'] = $keyPrice;
			$this->globalPayment['ProRateTotalAddtionalKeyPrice'] = $keyPrice * $this->input->post('KeyValue');
			$subscriptionPlanPrice += $this->globalPayment['ProRateTotalAddtionalKeyPrice'];

			$this->globalPayment['AdditionalKeyPaymentDescription'] = 'Additional Keys = ' . $this->input->post('KeyValue') . ' (' . $default_key_price . '*' . $this->input->post('KeyValue') . ')';

			$this->globalPayment['ProRateTotalAddtionalKeyPrice'] . "<br>";
		}
		//pr($_POST);die;
		if ($this->input->post('LocationValue') && $this->input->post('LocationValue') != "0" && $this->input->post('LocationValue') != NULL) {

			//$locationPrice = $default_location_price/$cal_days_in_month*$numberofDaysLeft;		
			$locationPrice = $default_location_price;
			$this->globalPayment['AdditionalLocation'] = $this->input->post('LocationValue');
			$this->globalPayment['ProRatePerLocationPrice'] = $locationPrice;
			$this->globalPayment['ProRateTotalLocationPrice'] = $locationPrice * $this->input->post('LocationValue');
			$subscriptionPlanPrice += $this->globalPayment['ProRateTotalLocationPrice'];

			$this->globalPayment['AdditionalLocationPaymentDescription'] = 'Additional Location = ' . $this->input->post('LocationValue') . ' (' . $default_location_price . '*' . $this->input->post('LocationValue') . ')';

			$this->globalPayment['ProRateTotalLocationPrice'] . "<br>";
		}





		//echo $subscriptionPlanPrice;


		// PRO Rating
		/*if($UserSubscription['StartDate']!="" && $UserSubscription['Price']!="" && $this->session->userdata('UserRoleID')!=USER_ROLE_FREE_USER) {			
																					   $now = time(); // or your date as well
																					   $planEndDate = strtotime($UserSubscription['EndDate']);
																					   $datediff = $planEndDate-$now ;
																					   $dayLeft =  floor($datediff/(60*60*24));
																					   $PerDayPrice = round($UserSubscription['Price']/30,2);
																					   if($dayLeft > 0) {
																						   $subTractDaysPrice = round($dayLeft*$PerDayPrice,2);
																						   $subscriptionPlanPrice = $subscriptionPlanPrice-$subTractDaysPrice; 
																						   
																						   if($subscriptionPlanPrice > 0 ) {
																							   $subscriptionPlanPrice = $subscriptionPlanPrice;
																						   }else {
																							   $subscriptionPlanPrice = 0;
																						   }
																					   }
																					   $lastSubscriotionPlanPrice = $UserSubscription['Price'];
																					   
																					   
																				   }*/
		$this->globalPayment['dayLeft'] = $dayLeft;
		$this->globalPayment['PerDayPrice'] = $PerDayPrice;
		$this->globalPayment['subTractDaysPrice'] = $subTractDaysPrice;
		$this->globalPayment['currentPrice'] = $currentPrice;
		$this->globalPayment['lastSubscriotionPlanPrice'] = $lastSubscriotionPlanPrice;
		$this->globalPayment['subscriptionPlanPrice'] = round($subscriptionPlanPrice, 2);

		//pr($this->globalPayment);
	}

	/**
	 * Function Name - free_account()
	 * Function Description  -   Free Account
	 */
	function free_account()
	{

		$userID = $this->session->userdata('user_id');
		if ($userID == '') {
			redirect('signup/index');
		}
		$planID = 1;
		$this->freePlan($userID, $planID, 'pricing');
		redirect('dashboard');
	}

	public function recurring_authorized($data_recurring)
	{
		$SubscriptionID = $data_recurring['SubscriptionID'];
		$AuthNetSubscriptionID = '';
		if ($SubscriptionID != "") {
			$subscriptionInfo = $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION, array('ID' => $SubscriptionID));

			$AuthNetSubscriptionID = $subscriptionInfo->AuthNetSubscriptionID;
		}
		//echo $AuthNetSubscriptionID;die;
		$userID = $this->session->userdata('user_id');
		require(APPPATH . '/libraries/AuthnetARB.class.php');
		if (AUTHORIZED_PAYMENT_GATEWAY_MODE == 'Test') {
			$production = '1';
		} else {
			$production = '0';
		}
		$subscription = new AuthnetARB(AUTHORIZED_API_LOGIN_KEY, AUTHORIZED_API_TRANS_KEY, $production);
		//$subscription->setParameter('subscrId', '3089492');
		//$subscription->deleteAccount();		
		//pr($data_recurring);die();
		$dateCurrent = new DateTime(date($this->config->item('sitedatedbtimerev')));
		//$dateCurrent->modify('first day of next month' );
		$nextSubscriptionDate = $dateCurrent->format($this->config->item('sitedatedbrev'));
		$subscription->setParameter('amount', $data_recurring['amount']);
		$subscription->setParameter('cardNumber', $data_recurring['creditCardNumber']);
		$subscription->setParameter('expirationDate', $data_recurring['expirationDate']);
		$subscription->setParameter('firstName', $data_recurring['FirstName']);
		$subscription->setParameter('lastName', $data_recurring['LastName']);
		$subscription->setParameter('interval_unit', 'months');
		$subscription->setParameter('interval_length', 1);
		$subscription->setParameter('startDate', $nextSubscriptionDate);
		$subscription->setParameter('trialOccurrences', '0');
		$subscription->setParameter('customerEmail', $data_recurring['EmailAddress']);
		$subscription->setParameter('customerPhoneNumber', $data_recurring['PhoneNumber']);


		$subscription->setParameter('orderDescription', $data_recurring['description']);


		$subscription->setParameter('trialAmount', '0.00');
		$subscription->setParameter('subscrName', 'Jobcapper Subscription');
		$subscription->setParameter('refID', time() . "||" . $data_post_authorized['RefID']);
		$subscription->setParameter('address', $data_recurring['Address']);
		$subscription->setParameter('city', $data_recurring['City']);
		$subscription->setParameter('state', $data_recurring['State']);
		$subscription->setParameter('zip', $data_recurring['Zip']);
		$subscription->setParameter('customerId', $userID);
		//pr($data_recurring);

		if ($AuthNetSubscriptionID == '') {
			// Create Subscription
			$subscription->createAccount();
		} else {
			// Update Subscription

			$subscription->setParameter('subscrId', $AuthNetSubscriptionID);
			$subscription->updateAccount();
		}


		if ($subscription->isSuccessful()) {

			$subscriptionData = array();

			// Get the subscription ID
			if ($AuthNetSubscriptionID == '') {
				$subscription_id = $subscription->getSubscriberID();
			} else {
				$subscription_id = $AuthNetSubscriptionID;
			}

			$subscriptionData['AuthNetSubscriptionID'] = $subscription_id;
			if (isset($data_recurring['SubscriptionID']) && $data_recurring['SubscriptionID'] != "") {
				$this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscriptionData, 'ID', $data_recurring['SubscriptionID']);
			}

			$this->session->set_userdata('AuthoRizedsubscriptionId', $subscription_id);
		} else {
			// echo $subscription->getResponse();
			//echo "already";
			// The subscription was not created!
		}

	}

	/**
	 * Function Name -  refund_auth_payment()
	 * Function Description - Authorized.net Payment 
	 */
	function refund_auth_payment()
	{



		$currencyCode = urlencode("USD");

		$post_url = AUTHORIZED_API_POST_URL;
		$post_values = array(
			// the API Login ID and Transaction Key must be replaced with valid values
			"x_login" => AUTHORIZED_API_LOGIN_KEY,
			"x_tran_key" => AUTHORIZED_API_TRANS_KEY,
			"x_trans_id" => '2253434021',
			"x_version" => "3.1",
			"x_delim_data" => "TRUE",
			"x_delim_char" => "|",
			"x_relay_response" => "FALSE",
			"x_test_request" => 'TRUE',
			"x_type" => "VOID",

		);
		//CREDIT, PRIOR_AUTH_CAPTURE, VOID

		$post_string = "";
		foreach ($post_values as $key => $value) {
			$post_string .= "$key=" . urlencode($value) . "&";
		}


		$post_string = rtrim($post_string, "& ");
		$request = curl_init($post_url);
		curl_setopt($request, CURLOPT_HEADER, 0);
		curl_setopt($request, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($request, CURLOPT_POSTFIELDS, $post_string); // use HTTP POST to send form data
		curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE);
		$post_response = curl_exec($request);
		curl_close($request); // close curl object

		// This line takes the response and breaks it into an array using the specified delimiting character
		$paymentResponse = explode($post_values["x_delim_char"], $post_response);
		pr($paymentResponse);
		die;


	}


}

/* End of file pricing.php */
/* Location: ./application/controllers/pricing.php */