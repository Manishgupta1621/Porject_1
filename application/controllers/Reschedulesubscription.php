<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class RescheduleSubscription extends MY_Controller {
		var $data = array();
        var $error = array();
        var $template = array();
        var $middle = '';
        var $left = '';
        var $right = '';     
		var $globalPayment = array();
		public function __construct() {
		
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
		
	public function updateSubscription($subsData, $successful, $paymentResponse){
	
		$subscription = array();
		$subscription['UserID'] = $subsData["UserID"];
		//$subscription['SubscriptionPlanID'] = $this->input->post("planID");
		// First day of the month.
		//echo date('m-d-Y-01', strtotime($query_date));

		// Last day of the month.
		//echo date('m-d-Y-t', strtotime($query_date));
		
		$subscription_payment_data = array();
		
		$subscription_payment_data['Successful'] 	= $successful;
		$this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$subscription_payment_data,"SubscriptionID",$subsData["SubscriptionID"]);
		
	}
	
	public function getAll()
	{
		$this->load->model('SubscriptionModel','SubscriptionModel');
		$Subscriptions = $this->SubscriptionModel->CurrentMonthPendingSubscriptions();
		//echo $this->db->last_query();
//pr($Subscriptions); die('hkhkhkhk');
		$this->load->library('AuthorizeDotnet');
		$authObj = new AuthorizeDotnet();
		foreach ($Subscriptions as $subsData) {
			
			$total = $this->getSubscriptionRecord($subsData["UserID"]);
				//subscription will continue after completing TOTALFREE_RECORDS subscription records becasue plan has changed  and amount will be charged in end of the month
				if ($total < TOTALFREE_RECORDS) {

				} elseif ($total >= TOTALFREE_RECORDS) {
			$Userdetail = (array)$this->UniversalModel->getRecord(TABLE_USER,array('ID'=>$subsData["UserID"] ));
			$paymentResponse = $authObj->chargeCustomerProfile( $subsData["ProfileId"], $subsData["PaymentProfileId"], $subsData["Amount"] );
			$successful = 0;
			if ($paymentResponse["ResponseCode"]=='1') {
				$successful = 1;
				$this->updateSubscription($subsData, $successful, $paymentResponse);
			// pr($paymentResponse);

			} else {
				$update_user_role['UserRoleID'] = USER_ROLE_FREE_USER;
				$successful = 0;
				$this->updateSubscription($subsData, $successful, $paymentResponse);
				$this->UniversalModel->save(TABLE_USER, $update_user_role, 'ID', $subsData["UserID"] );
				$authObj->deleteCustomerProfile( $subsData["ProfileId"] );
				$Logo = base_url()."themes/default/assets/images/logo1.png";
				$email_text = '<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
				  <tr>
					<td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>'.'Hello,<br><br>Your payment is due for jobcapper subscription. <br><br> If you have paid for subscription, please ignore the email.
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
			}
		 }
		}
		//
	}
	
}

/* End of file cronprice.php */
/* Location: ./application/controllers/cronprice.php */