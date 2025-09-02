<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Upcomingpayment extends MY_Controller {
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
	
	public function getAll()
	{
		$this->load->model('SubscriptionModel','SubscriptionModel');
		// $Subscriptions = $this->SubscriptionModel->AllSubsOfTodayEnddate();
		// pr($Subscriptions);
		/*** Now cron will be run on the 1st of the month */
		$Subscriptions = $this->SubscriptionModel->AllSubsNotificationbefore();
		// echo '<pre>'; pr($Subscriptions); die;
		$this->load->library('AuthorizeDotnet');
		$authObj = new AuthorizeDotnet();
		foreach ($Subscriptions as $subsData) {
			$value = $subsData;
			$subsData = (array)$subsData;
			// $subsData['ID'] is the id of subscription_payment
			$Comdetail = (array)$this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PAYMENT,array('SubscriptionID'=>$subsData["ID"] ));
			$Userdetail = (array)$this->UniversalModel->getRecord(TABLE_USER,array('ID'=>$subsData["UserID"] ));
			if ($Userdetail["UserRoleID"] == USER_ROLE_FREE_PROFESSIONAL) {
				$KeyComdetail = (array)$this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PACKAGE,array('SubscriptionPlanID' => 7, 'SubscriptionID'=>$subsData["ID"] ));
				$LocComdetail = (array)$this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PACKAGE,array('SubscriptionPlanID' => 6, 'SubscriptionID'=>$subsData["ID"] ));
				$keys = !empty($KeyComdetail['Quantity']) ? $KeyComdetail['Quantity'] : 0;
				$locations = !empty($LocComdetail['Quantity']) ? $LocComdetail['Quantity'] : 0;
				$total = $this->getSubscriptionRecord($subsData["UserID"]);
				//Checking subscription record
				if ($total >= TOTALFREE_RECORDS) {
					$totalAmount = $this->getSubscriptionAmountProfession($subsData["ID"]);
					$dataUser['UserRecordCount'] = 1;
					$this->UniversalModel->save(TABLE_USER, $dataUser, "ID", $subsData["UserID"]);
					$Logo = base_url()."themes/default/assets/images/logo1.png";
					$email_text = '<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
					  <tr>
						<td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>'.'Hello,<br><br>You have reached '.$total.' record count.  You will not be billed until you reach '.TOTALFREE_RECORDS.' records.  You are currently using '.$keys.' Keys($10 each) and '.$locations.' Locations($25 each).  Your current plan is set to: $'.number_format($totalAmount, 2).'  You can review your plan or update your payment info on the pricing page
						<br/><br><br/><br>
						<b>Thanks</b><br/><b>Job Capper</b><br/></td>
					  </tr></table>';
					$config = smtp_mail_config();		
					$this->load->library('email', $config);
					$this->email->set_newline("\r\n");
					$this->email->initialize($config);
		    		$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
		    		$this->email->to($Userdetail['UserEmail']);
		    		$this->email->subject('Jobcapper - Subscription Payment Alert');
		    		$this->email->message($email_text);
		    		$this->email->send();
				}
				
			}
			
		}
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
}

/* End of file cronprice.php */
/* Location: ./application/controllers/cronprice.php */