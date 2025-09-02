<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class UserSubscriptions extends MY_Controller {
		var $data = array();
        var $error = array();
        var $template = array();
        var $middle = '';
        var $left = '';
        var $right = '';
        public function __construct() {
            parent::__construct();
			parent::gettheme();
			$this->load->model('SubscriptionModel','SubscriptionModel');
			$this->load->helper('general');
			do_magic();
        }	
	/**
	* Function Name -  paymethod()
	* Function Description - Show Subscriptions Plan
	*/	
	function paymethod($planID = ''){

		if($planID==""){

			rediret('signup');

		}	

		$planInfo = $this->SubscriptionModel->getPlanInfo($planID);
		$this->data['planInfo'] = $planInfo;
		$this->load->view('user-subscriptions/paymethod',$this->data);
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
			$this->load->view('user-subscriptions/paypal-pay',$this->data);		
		}else {
			if($this->input->post('creditCardNumber')){			
				$this->payment();			
			}	
			$this->load->view('user-subscriptions/credit-card-payment',$this->data);
		}
	}
	/**
	* Function Name -  success()
	* Function Description - success from paypal
	*/
	function success(){ 
		//error_reporting(E_ALL);
		//ini_set("display_errors",true);
		$UserInformationData = $this->session->userdata('userinformationdata');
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
			if (strcmp ($response, "verified") == 0) {
					
					$UserData = array(	
						'Username'=> $UserInformationData['username'], 
						'Password '=> md5($UserInformationData['password']),
						'UserEmail'=> $UserInformationData['useremail'],
						'UserRoleID '=>$UserInformationData['UserRoleID'],
						'CreatedBy'=>SYSTEM_CREATED_BY,
						'UpdatedBy'=>SYSTEM_UPDATED_BY
						);
					$User =  $this->UniversalModel->save(TABLE_USER,$UserData);
					// Save person Info 
					$this->savePersonInfo($User);
					$profileData = array(	
						'UserID '=>$User,
						'FirstName'=>$UserInformationData['first_name'], 
						'LastName '=>$UserInformationData['last_name']
						);	
					$profile = $this->UniversalModel->save(TABLE_PROFILE,$profileData);	
					$this->move_update_profile_image($User);
						$username = 	$UserInformationData['username'];
						$password = md5($UserInformationData['password']);
						$result = $this->UniversalModel->getRecord(TABLE_USER,array( 'username' => $username, 'password' => $password));
					if($result){
						$this->session->set_userdata('user_id',$User);
						$this->session->set_userdata('user_name',$result->Username);
						$this->session->set_userdata('UserRoleID',$result->UserRoleID);
			
			
						$subscription_payment_data = array();
						$subscription_payment_data['Amount'] 		= urldecode($_REQUEST['amount3']);$subscription_payment_data['TransactionID'] = urldecode($_REQUEST['subscr_id']);
						$subscription_payment_data['CreatedBy'] 	= $this->session->userdata('user_id');
						$subscription_payment_data['UpdatedBy']    = $this->session->userdata('user_id');			
						$subscription_payment_data['Successful'] = 1;				
						$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$subscription_payment_data);
					
						$subscription = array();
						$subscription['UserID'] = $this->session->userdata('user_id');
						$subscription['SubscriptionPlanID'] = urldecode($_REQUEST['custom']);
						$subscription['SubscriptionPaymentID'] = $subscription_payment_id;
						
						$subscription['StartDate'] = date($this->config->item('sitedatedbtimerev'));
						$subscription['EndDate'] = 	date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));
						
						$subscription['CreatedBy'] = $this->session->userdata('user_id');
						$subscription['UpdatedBy'] = $this->session->userdata('user_id');
						$this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);
				
						$CompanyID = 	$this->session->userdata('CompanyID');
						$PersonID = 	$this->session->userdata('PersonID');
						$UserRoleID = 	$this->session->userdata('UserRoleID');
						$user_id = $this->session->userdata('user_id');
						$this->checkUserAuthorizePermission($CompanyID,$PersonID,$UserRoleID,$user_id );
						$this->setUserAccess($this->session->userdata('user_id'));	
				$this->load->view('user-subscriptions/success',$this->data);
				}else{
						$this->session->set_flashdata('message_success','Invalid Sign Details.');
						redirect('signup', 'refresh');
				}	
			}elseif(strcmp ($response, "INVALID") == 0){
					$this->session->set_flashdata('message_success','Ooops..Payment have been cancelled .');
					redirect('signup', 'refresh');
			}
		
	}
	/**
	* Function Name -  cancel()
	* Function Description - cancel from paypal
	*/
	function cancel(){
		//redirect('signup', 'refresh');
		$this->session->set_flashdata('message_success','Ooops..Payment have been cancelled .');
		redirect('signup', 'refresh');
	}
	function ipn(){	
	error_reporting(E_ALL);
	ini_set("display_errors",true);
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
			$UserInformationData = $this->session->userdata('userinformationdata');
			
			// $userID = $this->session->userdata('user_id');
		   //  $GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);
				
			$paypal_username 	= PAYPAL_API_USERNAME;
			$paypal_password 	= PAYPAL_API_PASSWORD;
			$paypal_signature 	= PAYPAL_API_SIGNATURE;
			$this->load->library('Paypal');
			$firstName 			= urlencode($UserInformationData['first_name']);
			$lastName			= urlencode($UserInformationData['last_name']);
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
					$UserData = array(	
						'Username'=> $UserInformationData['username'], 
						'Password '=> md5($UserInformationData['password']),
						'UserEmail'=> $UserInformationData['useremail'],
						'UserRoleID '=>$UserInformationData['UserRoleID'],
						'CreatedBy'=>SYSTEM_CREATED_BY,
						'UpdatedBy'=>SYSTEM_UPDATED_BY
						);
					$User =  $this->UniversalModel->save(TABLE_USER,$UserData);
					// Save person Info 
					$this->savePersonInfo($User);
					$profileData = array(	
						'UserID '=>$User,
						'FirstName'=>$UserInformationData['first_name'], 
						'LastName '=>$UserInformationData['last_name']
						);	
					$profile = $this->UniversalModel->save(TABLE_PROFILE,$profileData);	
					$this->move_update_profile_image($User);
						$username = 	$UserInformationData['username'];
						$password = md5($UserInformationData['password']);
						$result = $this->UniversalModel->getRecord(TABLE_USER,array( 'username' => $username, 'password' => $password));
					if($result){
						$this->session->set_userdata('user_id',$User);
						$this->session->set_userdata('user_name',$result->Username);
						$this->session->set_userdata('UserRoleID',$result->UserRoleID);
					
					$this->data['PaypalResponce'] = $resArray;
					$subscription_payment_data = array();
					$subscription_payment_data['Amount'] = urldecode($resArray['AMT']);$subscription_payment_data['TransactionID'] = urldecode($resArray['TRANSACTIONID']);
					$subscription_payment_data['CreatedBy'] = $this->session->userdata('user_id');
					$subscription_payment_data['UpdatedBy'] = $this->session->userdata('user_id');				
					$subscription_payment_data['Successful'] = 1;				
					$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$subscription_payment_data);
					$subscription = array();
					$subscription['UserID'] = $this->session->userdata('user_id');
					$subscription['SubscriptionPlanID'] = $this->input->post("planID");
					$subscription['SubscriptionPaymentID'] = $subscription_payment_id;
									
						$subscription['StartDate'] = date($this->config->item('sitedatedbtimerev'));
						$subscription['EndDate'] = 	date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));
					
						$subscription['CreatedBy'] = $this->session->userdata('user_id');
						$subscription['UpdatedBy'] = $this->session->userdata('user_id');	
						$this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);
						$update_user_role = array();
						$update_user_role['UserRoleID'] = $planInfo['UserRoleID'];
						$update_user_role['UpdatedBy'] = $this->session->userdata('user_id');
						$this->UniversalModel->save(TABLE_USER,$update_user_role,'ID',$this->session->userdata('user_id'));
						$this->session->set_userdata('UserRoleID',$update_user_role['UserRoleID']);
						
						$CompanyID = 	$this->session->userdata('CompanyID');
						$PersonID = 	$this->session->userdata('PersonID');
						$UserRoleID = 	$this->session->userdata('UserRoleID');
						$user_id = $this->session->userdata('user_id');
						$this->checkUserAuthorizePermission($CompanyID,$PersonID,$UserRoleID,$user_id );
						$this->setUserAccess($this->session->userdata('user_id'));	
						//$this->load->view('user-subscriptions/success',$this->data);
						redirect('profile', 'refresh');
					}else{
						$this->session->set_flashdata('message_success','Invalid Sign Details.');
						redirect('signup', 'refresh');
					}						
					}else{				
						//$this->data['PaypalResponce'] = $resArray;
						$this->session->set_flashdata('message_success','Ooops..Payment have been cancelled .');
						redirect('signup', 'refresh');						
				}
			
	}
	 public function savePersonInfo($User){
				$UserInformationData = $this->session->userdata('userinformationdata');
					// Save Entity for Person
					$entityData = array(	
						'CreatedBy'=>SYSTEM_CREATED_BY,
						'UpdatedBy'=>SYSTEM_UPDATED_BY
						);
					$personEntity =  $this->UniversalModel->save(TABLE_ENTITY,$entityData);
					// Save  Person Date
					// Save Company
					$companyInfo = array(
						'Name'=>$UserInformationData['username'] . ' {'.rand().'}',
						'Owner'=>$User,
						'CreatedBy'=>$User,
						'UpdatedBy'=>$User
						);				
					
					$PaymentSettingData['CommissionOnProfit']=   "0.00"; 
					$PaymentSettingData['ManagementFee']=   "0.00";
					$PaymentSettingData['OverheadCosts']=   "0.00";
					$PaymentSettingData['DrawOnClientPayments']=   "0.00";
					$PaymentSettingData['DrawOnContractAmount']=   "0.00";
					$PaymentSettingData['UpdatedBy']= $User; 
					$PaymentSettingData['CreatedBy']= $User;
				    $CompanyPaymentSettings  = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);		
					$companyInfo['PaymentSettingsID'] = $CompanyPaymentSettings;
					$companyID =  $this->UniversalModel->save(TABLE_COMPANY,$companyInfo);
					// Save Company
					
					$PersonData = array(
						'FirstName'=>$UserInformationData['first_name'], 
						'LastName '=>$UserInformationData['last_name'],
						'CompanyID'=>$companyID,
						'EmailAddress'=>$UserInformationData['useremail'],
						'DateOfHire'=>date($this->config->item('sitedatedbrev')),
						'EntityID'=>$personEntity,
						'CreatedBy'=>SYSTEM_CREATED_BY,
						'UpdatedBy'=>SYSTEM_UPDATED_BY
						);
					$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);
					// Save Company user					
					$CompanyUser = array(
						'CompanyID'=>$companyID, 
						'UserID '=>$User,
						'PersonID '=>$PersonID,	
						'CreatedBy'=>$User,
						'UpdatedBy'=>$User
						);
					$this->UniversalModel->save(TABLE_COMPANY_USER,$CompanyUser);
					
					// Person Role 					
					$PersonRole = array(
						'PersonID '=>$PersonID,
						'CompanyRoleID '=>COMPANY_ROLE_OWNER,	
						'CreatedBy'=>$User,
						'UpdatedBy'=>$User
					);
					$this->UniversalModel->save(TABLE_PERSON_ROLE,$PersonRole);					
					$companyUser = $this->UniversalModel->getRecords(TABLE_COMPANY_USER,array( 'UserID' => $User, 'DeletedBy'=>NULL));					
					$this->session->set_userdata('CompanyID',$companyUser[0]['CompanyID']);
					$this->session->set_userdata('PersonID',$companyUser[0]['PersonID']);
					
					$adminRoleAccess = false;
					$userCompanyIds = '0,';
					foreach($companyUser as $com){
						$userCompanyIds.=$com['CompanyID'].",";					
					}
					$userCompanyIds = rtrim($userCompanyIds,",");
					$this->session->set_userdata('UserCompaniesIds',$userCompanyIds);		
					
					if($this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR ){
							$adminRoleAccess = true;
					}
					$this->session->set_userdata('adminRoleAccess',$adminRoleAccess);
					
	} 
	 public function  move_update_profile_image($UserId = ''){
			$UserInformationData = $this->session->userdata('userinformationdata');
			$userInformationImage = $this->session->userdata('userinformationimage');
				 $file=$userInformationImage['name'];
				 $source = $userInformationImage['Filepath'];
				 $destination = "./assets/UserProfiles/";
				 $destination_thumbs = "./assets/UserProfiles/thumbs/";
				 $source_thumbs = $source.'/thumbs/';
				 copy($source.$file, $destination.$file); 
				 copy($source_thumbs.$file, $destination_thumbs.$file);
					unlink($source.$file);
					unlink($source_thumbs.$file);
					 $userImageInfo = array(	
							'Name'=>$file,	
							'Filepath'=>$file,
							'CreatedBy'=>$UserId,
							'UpdatedBy'=>$UserId,
							'UserID'=>$UserId	
						);	
						$userImageID =  $this->UniversalModel->save(TABLE_USER_IMAGE,$userImageInfo);
						$UpdateDefaultProfile = array(
							'ProfileImage'=>$userImageID
							);
						$this->UniversalModel->save(TABLE_PROFILE,$UpdateDefaultProfile,'UserID',$UserId);  
			
		} 
}
/* End of file usersubscriptions.php */
/* Location: ./application/controllers/usersubscriptions.php */