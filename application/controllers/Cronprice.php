<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Cronprice extends MY_Controller {
	var $data = array();
	var $error = array();
	var $template = array();
	var $middle = '';
	var $left = '';
	var $right = '';     
	var $globalPayment = array();
	
	public function __construct() {
		
		/* error_reporting(E_ALL);
		ini_set('display_errors',1); */
		
		global $planID;
		parent::__construct();
		parent::gettheme();
		if($this->session->userdata('user_id')!=""){
			parent::validateUserLogin();
		}
		$this->load->helper('general');
		$this->load->model('SubscriptionModel','SubscriptionModel');
		$this->load->model('UserModel','UserModel');
	}
	
	
	public function getSubscriptionAmountProfession($latestsubscriptionID){
		
		$subsPackages = $this->SubscriptionModel->getPackagePlan($latestsubscriptionID);
		
		//pr($subsPackages);
		$plansarr = $this->plansArr();
		//pr($plansarr);
		
		$totalAmount = 0;
		foreach ($subsPackages as $packages) {
			//pr($packages["PlanID"]);die();
			//Using static value  
			if($packages["KeyLimit"]>0){
				$totalAmount += (10*$packages["Quantity"]);
			}
			
			if($packages["LocationLimit"]>0){
				$totalAmount += (25*$packages["Quantity"]);
			}
			
		}
		//echo $totalAmount; die();
		return $totalAmount;
	}
	
	public function UpdateSubscriptionPackage($latestsubscriptionID, $lastsubId = null){
		
		$subsPackages = $this->SubscriptionModel->getPackagePlan($lastsubId);
		
		$plansarr = $this->plansArr();
		//pr($plansarr);
		$totalAmount = 0;
		foreach($subsPackages as $packages){
			
			//updating package records
			$subscriptionPackage = array();
			$subscriptionPackage['SubscriptionID'] = $latestsubscriptionID;
			$subscriptionPackage['SubscriptionPlanID'] = $plansarr[$packages["PlanID"]];
			$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage,"ID",$packages["PackageID"]);

		}
		
	}
	
	
	
	public function createSubscription($subsData, $successful){

		$subscription = array();
		$subscription['UserID'] = $subsData["UserID"];
		//$subscription['SubscriptionPlanID'] = $this->input->post("planID");
		
		// First day of the month.
		//echo date('Y-m-01', strtotime($query_date));

		// Last day of the month.
		//echo date('Y-m-t', strtotime($query_date));
		
		$subscription['StartDate'] 	= date($this->config->item('sitedatedbrev'), strtotime("first day of this month"));
		// $subscription['EndDate'] 	= date("m-d-Y", strtotime("last day of next month"));
		$subscription['EndDate'] 	= date("Y-m-t", strtotime($subscription['StartDate']));
		$subscription['ProfileId'] 	= $subsData["ProfileId"];
		$subscription['PaymentProfileId'] = 	$subsData["PaymentProfileId"];
		$subscription['CreatedBy'] = $subsData["UserID"];
		$subscription['UpdatedBy'] = $subsData["UserID"];			
		
		$totalAmount = $this->getSubscriptionAmountProfession($subsData["ID"]);
		//pr($totalAmount); die();
		
		$latestsubscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);
		
		
		
		$this->UpdateSubscriptionPackage($latestsubscriptionID, $subsData["ID"]);
		
		$subscription_payment_data = array();
		$subscription_payment_data['Amount'] 		= $totalAmount;
		$subscription_payment_data['SubscriptionID']= $latestsubscriptionID;
		$subscription_payment_data['TransactionID'] = isset($subsData["TransId"])?$subsData["TransId"]:null;
		$subscription_payment_data['CreatedBy'] 	= $subsData["UserID"];
		$subscription_payment_data['UpdatedBy'] 	= $subsData["UserID"];
		$subscription_payment_data['Successful'] 	= $successful;
		
		if ($successful==0) {
			$subscription_payment_data['SubscriptionStatus'] 		= $paymentResponse["ErrorCode"];
			$subscription_payment_data['SubscriptionError']			= $paymentResponse["ErrorText"];
			$subscription_payment_data['SubscriptionErrorDesc'] 	= $paymentResponse["ErrorText"];
			$subscription_payment_data['SubscriptionErrorDate'] 	= date($this->config->item('sitedatedbrev'));
		}
		
		$this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$subscription_payment_data);

	}
	
	public function UpdateSubscriptionDate($subsData, $successful){

		$subscription = array();
		$subscription['UserID'] = $subsData["UserID"];
		//$subscription['SubscriptionPlanID'] = $this->input->post("planID");
		
		$subscription['StartDate'] 	= date($this->config->item('sitedatedbrev'), strtotime("first day of this month"));
		$subscription['EndDate'] 	= date($this->config->item('sitedatedbrev'), strtotime($subscription['StartDate']));
		$subscription['IsConsider'] = 1;
		
		$latestsubscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription, "ID", $subsData["ID"]);
		
	}
	
	public function getAll()
	{
		$this->load->model('SubscriptionModel','SubscriptionModel');
		// $Subscriptions = $this->SubscriptionModel->AllSubsOfTodayEnddate();
		// pr($Subscriptions);
		/*** Now cron will be run on the 1st of the month */
		$Subscriptions = $this->SubscriptionModel->AllSubsEndedLastDate();
		
		$this->load->library('AuthorizeDotnet');
		$authObj = new AuthorizeDotnet();
      
  



		foreach ($Subscriptions as $subsData) {
			$value = $subsData;
			$subsData = (array)$subsData;

			
			// $subsData['ID'] is the id of subscription_payment
			// $Comdetail = (array)$this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PAYMENT,array('ID'=>$subsData["ID"] ));
			$Comdetail = (array)$this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PAYMENT,array('SubscriptionID'=>$subsData["ID"] ));
			$Userdetail = (array)$this->UniversalModel->getRecord(TABLE_USER,array('ID'=>$subsData["UserID"] ));

			$dataUser['UserRecordCount'] = 0;
			$this->UniversalModel->save(TABLE_USER, $dataUser, "ID", $subsData["UserID"]);


			if ($Userdetail["UserRoleID"] == USER_ROLE_FREE_PROFESSIONAL) {
				$total = $this->getSubscriptionRecord($subsData["UserID"]);


				//subscription will continue after completing TOTALFREE_RECORDS subscription records becasue plan has changed  and amount will be charged in end of the month
				if ($total < TOTALFREE_RECORDS) {

					//$this->createSubscription($subsData, $successful);
					$this->UpdateSubscriptionDate($subsData, $successful);

				} elseif ($total >= TOTALFREE_RECORDS) {

					$totalAmount = $this->getSubscriptionAmountProfession($subsData["ID"]);

					if ($totalAmount > 0) {
						  
						$paymentResponse = $authObj->chargeCustomerProfile($subsData["ProfileId"], $subsData["PaymentProfileId"], $totalAmount );

						print_r($subsData); exit;

						$successful = 0;

						if ($paymentResponse["ResponseCode"] == 1) {
							$subsData['TransId'] = $paymentResponse['TransId'];
							//$this->UpdateSubscriptionPackage($subsData["ID"]);
							$successful = 1;
							$this->createSubscription($subsData, $successful);
							$update_user_role['UserRoleID'] = USER_ROLE_PROFESSIONAL_USER;
							$this->UniversalModel->save(TABLE_USER, $update_user_role, 'ID', $subsData["UserID"] );
						} else {
							 
							$Logo = base_url()."themes/default/assets/images/logo1.png";
							$email_text = '<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
							  <tr>
								<td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>'.'Hello,<br><br>
								
								You have an outstanding balance of $'.$totalAmount.' due as of the 1st. Please verify your payment method and make payment soon or your service may be interupted.
								<br/><br/>
								Please check and update your payment details on the <a href = "'.site_url("pricing").'">pricing page</a>.
								
								<br/><br><br/><br>
								<b>Thanks</b><br/><b>Job Capper</b><br/></td>
							  </tr></table>';
							/*$config = array(
			    				'mailtype'  => 'html', 
			    				'charset'   => 'iso-8859-1'
			    			);*/
			    			$config = smtp_mail_config();
							$this->load->library('email', $config);
				    		$this->email->set_newline("\r\n");
				    		$this->email->initialize($config);
				    		$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
				    		$this->email->to($Userdetail['UserEmail']);
				    		$this->email->subject('Jobcapper - Subscription Payment Alert');
				    		$this->email->message($email_text);
				    		$this->email->send();
							$this->createSubscription($subsData, $successful);
						}
					}
				}
				
			} elseif (isset($Comdetail["Amount"]) && $Comdetail["Amount"]>0 && $Userdetail["UserRoleID"] == USER_ROLE_PROFESSIONAL_USER) {
				//subscription check and update for professional user 


				$paymentResponse = $authObj->chargeCustomerProfile( $subsData["ProfileId"], $subsData["PaymentProfileId"], $Comdetail["Amount"] );
				$successful = 0;
				if ($paymentResponse["ResponseCode"] == '1') {
					$subsData['TransId'] = $paymentResponse['TransId'];
					$successful = 1;
					$this->createSubscription($subsData, $successful);
				} else {
					$this->createSubscription($subsData, $successful);
					$Logo = base_url()."themes/default/assets/images/logo1.png";
					$email_text = '<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
					  <tr>
						<td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>'.'Hello,<br><br>
						
						You have an outstanding balance of $'.$Comdetail["Amount"].' due as of the 1st. Please verify your payment method and make payment soon or your service may be interupted.
						<br/><br/>
						Please check and update your payment details on the <a href = "'.site_url("pricing").'">pricing page</a>.
						
						<br/><br><br/><br>
						<b>Thanks</b><br/><b>Job Capper</b><br/></td>
					  </tr></table>';
					/*$config = array(
	    				'mailtype'  => 'html', 
	    				'charset'   => 'iso-8859-1'
	    			);*/
	    			$config = smtp_mail_config();
					$this->load->library('email',$config);
		    		$this->email->set_newline("\r\n");
		    		$this->email->initialize($config);
		    		$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
		    		$this->email->to($Userdetail['UserEmail']);
		    		$this->email->subject('Jobcapper - Subscription Payment Alert');
		    		$this->email->message($email_text);
		    		$this->email->send();
					/* $subscription_payment_data = array();
					$subscription_payment_data['SubscriptionStatus'] 		= $paymentResponse["ErrorCode"];
					$subscription_payment_data['SubscriptionError']			= $paymentResponse["ErrorText"];
					$subscription_payment_data['SubscriptionErrorDesc'] 	= $paymentResponse["ErrorText"];
					$subscription_payment_data['SubscriptionErrorDate'] 	= date('m-d-Y');
					$this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$subscription_payment_data,"ID",$Comdetail["ID"]); */
				}
			}
		}
	}

}

/* End of file cronprice.php */
/* Location: ./application/controllers/cronprice.php */