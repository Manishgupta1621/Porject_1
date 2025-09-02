<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Paypal extends MY_Controller {
		var $data = array();
        var $error = array();
        var $template = array();
        var $middle = '';
        var $left = '';
        var $right = '';
        public function __construct() {
            parent::__construct();
			parent::gettheme();
			if($this->session->userdata('user_id')!=""){			
				parent::validateUserLogin();
			}		
			$this->load->model('SubscriptionModel','SubscriptionModel');
			$this->load->model('UserModel','UserModel');
			$this->load->helper('general');
			
			
			//do_magic();
			//error_reporting(E_ALL);
			//ini_set("display_errors",true);
        }	
	
	
	
	/**
	* Function Name -  success()
	* Function Description - success from paypal
	*/
	function success(){
	
			$paypal_data = $_POST;
			/*$paypal_data['custom'] = '159|19';
			$paypal_data['payment_status'] = "Completed";
			$paypal_data['txn_type'] = "subscr_signup";*/
			
			if($paypal_data['custom']!="") {				
				$custom_inforation = $paypal_data['custom'];
					$custom_inforation_explode = explode("|",$custom_inforation);
					
					$payPaluserID = $custom_inforation_explode[0];
					$user_role_plan_id = $custom_inforation_explode[1];
					if($payPaluserID!="" && $user_role_plan_id!="" ) {
						
						$planInfo = $this->SubscriptionModel->getPlanInfo($user_role_plan_id);
						$this->session->set_userdata('user_id',$payPaluserID);						
						$userID = $this->session->userdata('user_id');
						$this->setUserAccess($this->session->userdata('user_id'));
						$userInfo = $this->UserModel->getUserRowByUserID($userID);
						$this->session->set_userdata('user_name',$userInfo['Username']);
						$CompanyID = 	$this->session->userdata('CompanyID');
						$PersonID = 	$this->session->userdata('PersonID');
						$UserRoleID = 	$planInfo['UserRoleID'];
						$this->session->set_userdata('UserRoleID',$UserRoleID);
						$user_id = $this->session->userdata('user_id');						
						$this->checkUserAuthorizePermission($CompanyID,$PersonID,$UserRoleID,$user_id );
					}
			}			
			
			if (isset($paypal_data['payment_status']) && $paypal_data['payment_status'] == "Completed") {
			
			
				if($paypal_data['custom']!="") {
				
					 $custom_inforation = $paypal_data['custom'];
					$custom_inforation_explode = explode("|",$custom_inforation);
					$userID = $custom_inforation_explode[0];
					$user_role_plan_id = $custom_inforation_explode[1];
					$key_package_plan_id = $custom_inforation_explode[2];
					$location_package_plan_id = $custom_inforation_explode[3];					
					if($userID!="" && $user_role_plan_id!="") {					
						$this->paypal_subscription($userID,$user_role_plan_id,$key_package_plan_id,$location_package_plan_id,$paypal_data);
					}	
				}				
				
			}
			
		
		$txnID = $paypal_data['txn_id'];		
		if($txnID == '') {		
		//	redirect('login');
		}			
		$UserSubscriptionInfo = $this->SubscriptionModel->getUserTransaction($txnID);
		$this->data['UserSubscriptionInfo'] = $UserSubscriptionInfo;
		$userplanName = '';
		$userPlanPrice = '';
		$KeyAvaible = '0';
		$KeyAvaiblePrice = '0.00';
		$LocationAvaible = '0';
		$LocationLimitPrice = '0.00';
		foreach($UserSubscriptionInfo as $record){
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
			if($record['LocationLimit']!=NULL && $record['LocationLimit']!=""){
				
				$LocationAvaible+= $record['LocationLimit'];
				$LocationLimitPrice = $record['Price'];
				
			}
		}
		$information_data = array();		
		$information_data = $this->data;
		$information_data['userplanName'] = $userplanName;
		$information_data['userPlanPrice'] = $userPlanPrice;
		$information_data['KeyAvaible'] = $KeyAvaible;
		$information_data['KeyAvaiblePrice'] = $KeyAvaiblePrice;
		$information_data['LocationAvaible'] = $LocationAvaible;
		$information_data['LocationLimitPrice'] = $LocationLimitPrice;
		$information_data['TotalPrice'] = $LocationLimitPrice+$KeyAvaiblePrice+$userPlanPrice;
		//$this->load->view('signup/payment_confirmation',$information_data);
		
		$this->load->view('paypal/success',$information_data);

	}
	/**
	* Function Name -  cancel()
	* Function Description - cancel from paypal
	*/
	function cancel(){
		$this->load->view('paypal/cancel',$this->data);
	}
	
	/**
	* Function Name -  ipn()
	* Function Description - Paypal Ipn
	*/
	function ipn(){
	
		$paypal_data = $_POST;
			if ((isset($paypal_data['payment_status']) && $paypal_data['payment_status'] == "Completed" ) || $paypal_data['txn_type'] == 'subscr_signup' ) {
		
				if($paypal_data['custom']!="") {
					$custom_inforation = $paypal_data['custom'];
					$custom_inforation_explode = explode("|",$custom_inforation);
					$userID = $custom_inforation_explode[0];
					$user_role_plan_id = $custom_inforation_explode[1];
					$key_package_plan_id = $custom_inforation_explode[2];
					$location_package_plan_id = $custom_inforation_explode[3];					
					if($userID!="" && $user_role_plan_id!="") {	
				
						$this->paypal_subscription($userID,$user_role_plan_id,$key_package_plan_id,$location_package_plan_id,$paypal_data);
					}	
				}				
				
			}
	
			$fp = fopen('paypal_ipn.txt', 'a');
			fwrite($fp, print_r($_REQUEST, TRUE));
			fclose($fp);
			$fp = fopen('paypal_ipn.txt', 'a');
			fwrite($fp, print_r($_POST, TRUE));
			fclose($fp);
		
	
	}
	
	/**
	* Function Name -  companyCheckUser()
	* Function Description - Check Company User
	*/
	function companyCheckUser($userID = '',$PlanID = '',$keyLimit = '0'){
	
		$companyUserRecord = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array( 'UserID' => $userID, 'CompanyID' => FREE_USER_COMPANY,'DeletedBy'=>NULL));
		if(isset($companyUserRecord->ID) && $companyUserRecord->ID!="" ){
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
					
						
						
					$userInfo = $this->UserModel->getUserRowByUserID($userID);
					$entityData = array(
						'CreatedBy'=>$userID,
						'UpdatedBy'=>$userID
						);
					$personEntity =  $this->UniversalModel->save(TABLE_ENTITY,$entityData);
					$PersonData = array(	
						'FirstName'=>$userInfo['FirstName'], 
						'LastName '=>$userInfo['LastName'],
						//'PaymentSettingsID'=>$PaymentSettingsID,
						'CompanyID'=>$companyID,
						'EmailAddress'=>$userInfo['UserEmail'],
						'DateOfHire'=>date($this->config->item('sitedatedbrev')),
						'EntityID'=>$personEntity,
						'CreatedBy'=>$userID,
						'UpdatedBy'=>$userID
					);	
						$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);
						
					// Update Company User
						$CompanyUserUpdateData = array(
							'PersonID'=>$PersonID,
							'CompanyID'=>$companyID,
							'UpdatedBy'=>$userID
							);
						$this->UniversalModel->save(TABLE_COMPANY_USER,$CompanyUserUpdateData,"ID",$companyUserRecord->ID);

					// Update User Role 
					$subscription_plan= $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PLAN,array( 'ID' => $PlanID));
					if($subscription_plan->UserRoleID!= '' && $subscription_plan->UserRoleID!=NULL ){
						$update_user_data= array(	
							'UserRoleID'=>$subscription_plan->UserRoleID, 					
							'UpdatedBy'=>$userID
						);	
						 $this->UniversalModel->save(TABLE_USER,$update_user_data,"ID",$userID);					
					}	
					
					
					// Save Company key 
					
						//$PersonID = 	$this->session->userdata('PersonID');
				
						//$CompanyID = 	$companyID;						
						//$UserRoleID = 	$this->session->userdata('UserRoleID');
						//$user_id = $this->session->userdata('user_id');
						//$this->checkUserAuthorizePermission($CompanyID,$PersonID,$UserRoleID,$user_id );
		}
				if($keyLimit > 0 ) {
						for($companykeyLimit = 1;$companykeyLimit<=$keyLimit;$companykeyLimit++){
							$CompanyKey = array(
								'CompanyID'=>NULL,
								'KeyOwner'=>$userID,
								'IssuedBy'=>NULL,
								'IssuedTo'=>NULL,
								'CompanyPersonRole'=>NULL,
								'Status'=>NULL,
								'CreatedBy'=>$userID,
								'UpdatedBy'=>$userID
							);
							$this->UniversalModel->save(TABLE_COMPANY_KEY,$CompanyKey);
						}
						
					
		}
	}
	
	/**
	* Function Name -  paypal_subscription()
	* Function Description - Save subscription data
	*/	
	public function paypal_subscription($userID,$user_role_plan_id,$key_package_plan_id,$location_package_plan_id,$postData){
	
			
		
			$txn_id = $postData['txn_id'];
			$checkDuplicateTrascation = $this->SubscriptionModel->CheckDuplicateTrasction($txn_id);		
			$totalAvaibleKeys = '0';			
			$getcountCompanyKeys = $this->SubscriptionModel->getcountCompanyKeys($userID);
			if($getcountCompanyKeys['TotalAvaibaleKeys']!="") {
				$totalAvailableKeys = $getcountCompanyKeys['TotalAvaibaleKeys'];
			}
			if($postData['txn_type'] == 'subscr_signup') {
			
				$this->FreeTrail($userID,$user_role_plan_id,$postData);
			
			}else {
			
				if($checkDuplicateTrascation == 0){	
					$keyLimit = 0;			
					$planInfo = $this->SubscriptionModel->getPlanInfo($user_role_plan_id);	
					$keyLimit = $planInfo['KeyLimit'];
				
					$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);
					$subscription_payment_data = array();
					$subscription_payment_data['Amount'] 		= urldecode($postData['payment_gross']);
					$subscription_payment_data['TransactionID'] = urldecode($postData['txn_id']);
					$subscription_payment_data['CreatedBy'] 	= $userID;
					$subscription_payment_data['UpdatedBy']    = $userID;
					$subscription_payment_data['Successful'] = 1;				
					$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$subscription_payment_data);			
					$subscription = array();
					$subscription['UserID'] = $userID;				
					//$subscription['SubscriptionPlanID'] = urldecode($planID);
					$subscription['SubscriptionPaymentID'] = $subscription_payment_id;
				
					$currentMonth = date('m');
					$currentYear = date('Y');		
					$cal_days_in_month = cal_days_in_month(CAL_GREGORIAN,$currentMonth,$currentYear);
					$numberofDaysLeft = $cal_days_in_month-date('d');
					$billingDays  = $numberofDaysLeft;			
					$nextBillingDate  = date($this->config->item('sitedatedbtimerev'), strtotime('+'.$billingDays.' days')); 			
					$userID = $this->session->userdata('user_id');				
					$this->data['cal_days_in_month'] = $cal_days_in_month;
					$this->data['numberofDaysLeft'] = $numberofDaysLeft;			
					$ProRateSubscriptionStartDate = date($this->config->item('sitedatedbtimerev'));
					$ProRateSubscriptionEndDate = $nextBillingDate;
				
				
				
				$subscription['StartDate'] = $ProRateSubscriptionStartDate;
				$subscription['EndDate']   = $ProRateSubscriptionEndDate;
				$subscription['CreatedBy'] = $userID;
				$subscription['UpdatedBy'] = $userID;	
				$getSubscriptionID = $this->SubscriptionModel->getSubscriptionID($userID);
				
				if(isset($getSubscriptionID) && $getSubscriptionID['ID']!=""){
					
					 $this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription,'ID',$getSubscriptionID['ID']);
					 $subscriptionID = $getSubscriptionID['ID'];
				}else {
					$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);
				}
				
				
				// Save User Role Package (Professional User ) 
				if($user_role_plan_id!="" && $user_role_plan_id!="0"){
						$subscriptionPackage = array();
						$subscriptionPackage['SubscriptionID'] = $subscriptionID;
						$subscriptionPackage['SubscriptionPlanID'] = $user_role_plan_id;
						$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);
				}
				
				$update_subscription_payment_data =array();				
				$update_subscription_payment_data['SubscriptionID'] = $subscriptionID;
				if($subscription_payment_id!="" && $subscription_payment_id!=NULL &&  $subscription_payment_id!="0" ) {
					$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$update_subscription_payment_data,'ID',$subscription_payment_id);	
				
				}				
				$update_user_role = array();
				$update_user_role['UserRoleID'] = $planInfo['UserRoleID'];
				$update_user_role['UpdatedBy'] = $userID;
				$this->UniversalModel->save(TABLE_USER,$update_user_role,'ID',$userID);
				$this->session->set_userdata('UserRoleID',$update_user_role['UserRoleID']);	
				$this->session->set_userdata('user_id',$userID);	
				$this->session->set_userdata('subscription_plan_id',$this->input->post("planID"));
				$this->session->set_userdata('UserSubscriptionID',$subscriptionID);	
				$this->session->set_userdata('KeyPlanID',$this->input->post("KeyLimitPlanID"));
				if($keyLimit > $totalAvailableKeys && $keyLimit > 0 ) {
						$keyLimit = $keyLimit-$totalAvailableKeys;
				if($keyLimit > 0 ) {
						for($companykeyLimit = 1;$companykeyLimit<=$keyLimit;$companykeyLimit++){
							$CompanyKey = array(
								'CompanyID'=>NULL,
								'KeyOwner'=>$userID,
								'IssuedBy'=>NULL,
								'IssuedTo'=>NULL,
								'CompanyPersonRole'=>NULL,
								'Status'=>NULL,
								'CreatedBy'=>$userID,
								'UpdatedBy'=>$userID
							);
							$this->UniversalModel->save(TABLE_COMPANY_KEY,$CompanyKey);
						}
						
					
					}	
				}		
				$this->setUserAccess($userID);	
			}
			
			}
			
				
	
	} 
	function sendEmailC($emailText){
						$config = smtp_mail_config();
						$this->load->library('email',$config);
						$this->email->set_newline("\r\n");
						$this->email->initialize($config);
						$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
						$this->email->to('dspran55@gmail.com'); 								
						$this->email->subject('check Paypal');
						$this->email->message($emailText);	
						$this->email->send();
	}

	public function FreeTrail($userID,$user_role_plan_id,$postData){
	
				$checkDuplicateTrascation = $this->SubscriptionModel->CheckFreeTrail('FreeTrial',$userID);
			if($checkDuplicateTrascation == 0){	
	
				$keyLimit = 0;			
				$planInfo = $this->SubscriptionModel->getPlanInfo($user_role_plan_id);	
				$keyLimit = $planInfo['KeyLimit'];			
				$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);
				$subscription_payment_data = array();
				$subscription_payment_data['Amount'] 		= urldecode('0.00');
				$subscription_payment_data['TransactionID'] = 'FreeTrial';
				$subscription_payment_data['CreatedBy'] 	= $userID;
				$subscription_payment_data['UpdatedBy']    = $userID;
				$subscription_payment_data['Successful'] = 0;				
				$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$subscription_payment_data);
			
				$subscription = array();
				$subscription['UserID'] = $userID;				
				//$subscription['SubscriptionPlanID'] = urldecode($planID);
				$subscription['SubscriptionPaymentID'] = $subscription_payment_id;
				
					
				$nextBillingDate  = date($this->config->item('sitedatedbtimerev'), strtotime('+ 1 Month ')); 			
			
				$ProRateSubscriptionStartDate = date($this->config->item('sitedatedbtimerev'));
				$ProRateSubscriptionEndDate = $nextBillingDate;				
				$subscription['StartDate'] = $ProRateSubscriptionStartDate;
				$subscription['EndDate']   = $ProRateSubscriptionEndDate;
				$subscription['CreatedBy'] = $userID;
				$subscription['UpdatedBy'] = $userID;	
				$getSubscriptionID = $this->SubscriptionModel->getSubscriptionID($userID);
				
				if(isset($getSubscriptionID) && $getSubscriptionID['ID']!=""){
					
					 $this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription,'ID',$getSubscriptionID['ID']);
					 $subscriptionID = $getSubscriptionID['ID'];
				}else {
					$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);
				}
				
				
				// Save User Role Package (Professional User ) 
				if($user_role_plan_id!="" && $user_role_plan_id!="0"){
						$subscriptionPackage = array();
						$subscriptionPackage['SubscriptionID'] = $subscriptionID;
						$subscriptionPackage['SubscriptionPlanID'] = $user_role_plan_id;
						$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);
				}
				
				$update_subscription_payment_data =array();				
				$update_subscription_payment_data['SubscriptionID'] = $subscriptionID;
				if($subscription_payment_id!="" && $subscription_payment_id!=NULL &&  $subscription_payment_id!="0" ) {
					$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$update_subscription_payment_data,'ID',$subscription_payment_id);	
				
				}				
				$update_user_role = array();
				$update_user_role['UserRoleID'] = $planInfo['UserRoleID'];
				$update_user_role['UpdatedBy'] = $userID;
				$this->UniversalModel->save(TABLE_USER,$update_user_role,'ID',$userID);
				$this->session->set_userdata('UserRoleID',$update_user_role['UserRoleID']);	
				$this->session->set_userdata('user_id',$userID);	
				$this->session->set_userdata('subscription_plan_id',$this->input->post("planID"));
				$this->session->set_userdata('UserSubscriptionID',$subscriptionID);	
				$this->session->set_userdata('KeyPlanID',$this->input->post("KeyLimitPlanID"));
				if($keyLimit > $totalAvailableKeys && $keyLimit > 0 ) {
						$keyLimit = $keyLimit-$totalAvailableKeys;
				if($keyLimit > 0 ) {
						for($companykeyLimit = 1;$companykeyLimit<=$keyLimit;$companykeyLimit++){
							$CompanyKey = array(
								'CompanyID'=>NULL,
								'KeyOwner'=>$userID,
								'IssuedBy'=>NULL,
								'IssuedTo'=>NULL,
								'CompanyPersonRole'=>NULL,
								'Status'=>NULL,
								'CreatedBy'=>$userID,
								'UpdatedBy'=>$userID
							);
							$this->UniversalModel->save(TABLE_COMPANY_KEY,$CompanyKey);
						}
						
					
					}	
				}		
				$this->setUserAccess($userID);	
			}
	
	
	}	
}
/* End of file paypal.php */
/* Location: ./application/controllers/paypal.php */