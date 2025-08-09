<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Subscriptions extends MY_Controller {
		var $data = array();
        var $error = array();
        var $template = array();
        var $middle = '';
        var $left = '';
        var $right = '';
        public function __construct() {
            parent::__construct();
			parent::gettheme();
			parent::validateUserLogin();
			$this->load->model('SubscriptionModel','SubscriptionModel');
			$this->load->helper('general');
			do_magic();
        }	
	/**
	* Function Name -  index()
	* Function Description - Show Subscriptions Plan
	*/	
	function index(){
		$subscriptionPlans = $this->SubscriptionModel->getSubscriptionPlan();
		$this->data['subscriptionPlans'] = $subscriptionPlans;
		/*$user_role_privileges = $this->UniversalModel->getRecords('user_role',array());	
		$this->data['user_role'] = $user_role_privileges;*/
		$this->load->view('subscriptions/index',$this->data);
	}
	/**
	* Function Name -  index()
	* Function Description - Show Subscriptions Plan
	*/	
	function paymethod($planID = ''){
		if($planID==""){
			redirect('subscriptions');
		}	
		$planInfo = $this->SubscriptionModel->getPlanInfo($planID);
		$this->data['planInfo'] = $planInfo;
		$this->load->view('subscriptions/paymethod',$this->data);
	}
	/**
	* Function Name -  checkout()
	* Function Description - Checkout Subscriptions Plan
	*/	
	function checkout($planID = ''){
			$planInfo = $this->SubscriptionModel->getPlanInfo($planID);
			$this->data['planInfo'] = $planInfo;
		if($_POST){
			$planID = $this->input->post('PlanID');
		}
		if($this->input->post('payoption')=='paypal'){			
			$this->load->view('subscriptions/paypal-pay',$this->data);		
		}else {
			if($this->input->post('creditCardNumber')){			
				$this->payment();			
			}		
			$this->load->view('subscriptions/credit-card-payment',$this->data);
		}
	}
	/**
	* Function Name -  success()
	* Function Description - success from paypal
	*/
	function success(){
		//error_reporting(E_ALL);
		//ini_set("display_errors",true);
		$paramdataString = '';
		$response = $_REQUEST['payer_status'];
		foreach($_REQUEST as $key=>$value) {
			$paramdataString.= "&".$key."=".$value;
		}
		$email_text = $paramdataString;	
							$config = smtp_mail_config();		
							$this->load->library('email', $config);
							$this->email->set_newline("\r\n");
							$this->email->initialize($config);
							$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
							$this->email->to('dspran55@gmail.com'); 							
							$this->email->subject('paypal Ipn.');
							$this->email->message($email_text);	
							echo $this->email->send();
			$fp = fopen('paypal_ipn.txt', 'a');
			fwrite($fp, print_r($_REQUEST, TRUE));
			fclose($fp);
			$userID = $this->session->userdata('user_id');
			$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);
			if (strcmp ($response, "verified") == 0) {
				$subscription_payment_data = array();
				$subscription_payment_data['Amount'] 		= urldecode($_REQUEST['amount3']);
				$subscription_payment_data['TransactionID'] = urldecode($_REQUEST['subscr_id']);
				$subscription_payment_data['CreatedBy'] 	= $this->session->userdata('user_id');
				$subscription_payment_data['UpdatedBy']    = $this->session->userdata('user_id');			
				$subscription_payment_data['Successful'] = 1;				
				$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$subscription_payment_data);
			
				$subscription = array();
				$subscription['UserID'] = $this->session->userdata('user_id');
				//$subscription['SubscriptionPlanID'] = $this->input->post("planID");
				$subscription['SubscriptionPlanID'] = urldecode($_REQUEST['custom']);
				$subscription['SubscriptionPaymentID'] = $subscription_payment_id;
				if($GetUserSubscription['EndDate']!=""){
				$subscription['StartDate'] = $GetUserSubscription['EndDate'];
				$lastSubscriptionDate = $GetUserSubscription['EndDate'];
				$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime("$lastSubscriptionDate +1 month"));
				$subscription['EndDate'] = 	date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));	
				}else {
					$subscription['StartDate'] = date($this->config->item('sitedatedbtimerev'));
					$subscription['EndDate'] = 	date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));
				}
				$subscription['CreatedBy'] = $this->session->userdata('user_id');
				$subscription['UpdatedBy'] = $this->session->userdata('user_id');	
				$this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);
				$this->companyCheckUser($this->session->userdata('user_id'),$subscription['SubscriptionPlanID']);
				$this->setUserAccess($this->session->userdata('user_id'));		
				/*echo '<pre>';
				print_r($subscription_payment_data);
				print_r($subscription);
				
				die; */			
			}elseif(strcmp ($response, "INVALID") == 0){
						
			}
		$this->load->view('subscriptions/success',$this->data);

	}
	/**
	* Function Name -  cancel()
	* Function Description - cancel from paypal
	*/
	function cancel(){
		$this->load->view('subscriptions/cancel',$this->data);
	}
	
	/**
	* Function Name -  ipn()
	* Function Description - Paypal Ipn
	*/
	function ipn(){
		$paramdataString = '';
			foreach($_REQUEST as $key=>$value) {
				$paramdataString.= "&".$key."=".$value;
			}
					$email_text = $paramdataString;
							$config = smtp_mail_config();		
							$this->load->library('email', $config);
							$this->email->set_newline("\r\n");
							$this->email->initialize($config);
							$this->email->from('robert@jobcapper.com', 'JobCapper');
							$this->email->to('dspran55@gmail.com');
							$this->email->subject('paypal Ipn.');
							$this->email->message($email_text);	
							echo $this->email->send();
			$fp = fopen('paypal_ipn.txt', 'a');
			fwrite($fp, print_r($_REQUEST, TRUE));
			fclose($fp);
	}
	/**
	* Function Name -  payment()
	* Function Description - Paypal Process
	*/
	function payment(){
		$planID = $this->input->post("planID");
		$planInfo = $this->SubscriptionModel->getPlanInfo($planID);
		$userID = $this->session->userdata('user_id');
		$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);
			$paypal_username 	= PAYPAL_API_USERNAME;
			$paypal_password 	= PAYPAL_API_PASSWORD;
			$paypal_signature 	= PAYPAL_API_SIGNATURE;
			$this->load->library('Paypal');
			$firstName 			= urlencode($this->input->post('first_name'));
			$lastName			= urlencode($this->input->post('last_number'));
			$creditCardType 	= urlencode($this->input->post('creditCardType'));
			$creditCardNumber 	= urlencode($this->input->post('creditCardNumber'));
			$expDateMonth 		= urlencode($this->input->post('expiry_month'));
			$padDateMonth 		= str_pad($expDateMonth, 2, '0', STR_PAD_LEFT);
			$expDateYear 		= urlencode($this->input->post('expiry_year'));
			$cvv2Number 		= urlencode($this->input->post('cvv'));
			$address1 			= '';
			$address2 			= '';
			$city 				= '';
			$state 				= '';
			$zip 				= '';
			$amount 			= urlencode($this->input->post('amount'));
			$currencyCode		= urlencode("USD");
			$paymentAction 		= urlencode("Sale");
			$methodToCall 		= 'DoDirectPayment';		
			//CreateRecurringPaymentsProfile 
			 $nvpstr='&PAYMENTACTION='.$paymentAction.'&AMT='.$amount.'&CREDITCARDTYPE='.$creditCardType.'&ACCT='.$creditCardNumber.'&EXPDATE='.$padDateMonth.$expDateYear.'&CVV2='.$cvv2Number.'&FIRSTNAME='.$firstName.'&LASTNAME='.$lastName.'&STREET='.$address1.'&CITY='.$city.'&STATE='.$state.'&ZIP='.$zip.'&COUNTRYCODE=US&CURRENCYCODE='.$currencyCode;				
			$environment = PAYPAL_ENVIROMENT; // or 'beta-sandbox' or live
			$paypalPro	= new Paypal($paypal_username, $paypal_password, $paypal_signature, $environment);
			$resArray 	= $paypalPro->PPHttpPost('DoDirectPayment', $nvpstr);
			$ack 	= strtoupper($resArray["ACK"]);
			if(stristr($ack, 'SUCCESS') || stristr($ack, 'SUCCESSWITHWARNING')){
				$this->data['PaypalResponce'] = $resArray;
				$subscription_payment_data = array();
				$subscription_payment_data['Amount'] = urldecode($resArray['AMT']);
				$subscription_payment_data['TransactionID'] = urldecode($resArray['TRANSACTIONID']);
				$subscription_payment_data['CreatedBy'] = $this->session->userdata('user_id');
				$subscription_payment_data['UpdatedBy'] = $this->session->userdata('user_id');
				$subscription_payment_data['Successful'] = 1;
				$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$subscription_payment_data);
				$subscription = array();
				$subscription['UserID'] = $this->session->userdata('user_id');
				$subscription['SubscriptionPlanID'] = $this->input->post("planID");
				$subscription['SubscriptionPaymentID'] = $subscription_payment_id;
				if($GetUserSubscription['EndDate']!=""){
					$subscription['StartDate'] = $GetUserSubscription['EndDate'];
					$lastSubscriptionDate = $GetUserSubscription['EndDate'];
					$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime("$lastSubscriptionDate +1 month"));				
				}else {	
					$subscription['StartDate'] = date($this->config->item('sitedatedbtimerev'));
					$subscription['EndDate'] = 	date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));
				}
				$subscription['CreatedBy'] = $this->session->userdata('user_id');
				$subscription['UpdatedBy'] = $this->session->userdata('user_id');
				$this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);
				$update_user_role = array();
				$update_user_role['UserRoleID'] = $planInfo['UserRoleID'];
				$update_user_role['UpdatedBy'] = $this->session->userdata('user_id');
				$this->UniversalModel->save(TABLE_USER,$update_user_role,'ID',$this->session->userdata('user_id'));
				$this->session->set_userdata('UserRoleID',$update_user_role['UserRoleID']);	
				$this->companyCheckUser($this->session->userdata('user_id'),$subscription['SubscriptionPlanID']);
				$this->setUserAccess($this->session->userdata('user_id'));		
			}
			else{				
				$this->data['PaypalResponce'] = $resArray;				
			}
	}
	
	function  design(){		
		$this->load->view('subscriptions/design',$this->data);
	}
	/**
	* Function Name -  companyCheckUser()
	* Function Description - Check Company User
	*/
	function companyCheckUser($userID = '',$PlanID = ''){
		$companyUserRecord = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array( 'UserID' => $userID, 'CompanyID' => FREE_USER_COMPANY,'DeletedBy'=>NULL));
		if(isset($companyUserRecord->ID) && $companyUserRecord->ID!="" && $PlanID!=SUBSCRIPTION_FREE_USER_PLAN){
			$userInfo = $this->UniversalModel->getRecord(TABLE_USER,array( 'ID' => $userID,'DeletedBy'=>NULL));
			// Save Company
					$companyInfo = array(
						'Name'=>$userInfo->Username . ' {'.rand().'}',
						'Owner'=>$userID,
						'CreatedBy'=>$userID,
						'UpdatedBy'=>$userID
						);				
					$PaymentSettingData = array();
					$PaymentSettingData['CommissionOnProfit']=   "0.00"; 
					$PaymentSettingData['ManagementFee']=   "0.00";
					$PaymentSettingData['OverheadCosts']=   "0.00";
					$PaymentSettingData['DrawOnClientPayments']=   "0.00";
					$PaymentSettingData['DrawOnContractAmount']=   "0.00";
					$PaymentSettingData['UpdatedBy']= $userID; 
					$PaymentSettingData['CreatedBy']= $userID;
				    $CompanyPaymentSettings  = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);		
					$companyInfo['PaymentSettingsID'] = $CompanyPaymentSettings;
					$companyID =  $this->UniversalModel->save(TABLE_COMPANY,$companyInfo);
					// Save Company					
					$CompanyUserUpdateData = array(
						'CompanyID'=>$companyID,
						'UpdatedBy'=>$User
						);
					$this->UniversalModel->save(TABLE_COMPANY_USER,$CompanyUserUpdateData,"ID",$companyUserRecord->ID);
					$PersonID = 	$this->session->userdata('PersonID');
					// // Person Role 					
					/*$PersonRole = array(
						'PersonID '=>$PersonID,
						'CompanyRoleID '=>COMPANY_ROLE_OWNER,	
						'CreatedBy'=>$User,
						'UpdatedBy'=>$User
					);
					$this->UniversalModel->save(TABLE_PERSON_ROLE,$PersonRole);*/
						$CompanyID = 	$companyID;						
						$UserRoleID = 	$this->session->userdata('UserRoleID');
						$user_id = $this->session->userdata('user_id');
						$this->checkUserAuthorizePermission($CompanyID,$PersonID,$UserRoleID,$user_id );
		}
	}
}
/* End of file subscriptions.php */
/* Location: ./application/controllers/subscriptions.php */