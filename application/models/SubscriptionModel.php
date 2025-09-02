<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class SubscriptionModel extends CI_Model {

	function MyModel()

	{

	parent::__construct();

	}	

	/**

	* Function Name - getSubscriptionPlan()

	* Function Description  -   Get All Subscription Plan

	*/	

	public function getSubscriptionPlan(){

		$this->db->select("user_role.Name,subscription_plan.Price,subscription_plan.KeyLimit,subscription_plan.UserRoleID,subscription_plan.ID,subscription_plan.LocationLimit,subscription_plan.Renewable,subscription_plan.Active");

		$this->db->from(TABLE_SUBSCRIPTION_PLAN.' as subscription_plan');

		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'subscription_plan.UserRoleID = user_role.ID', 'left');





		$this->db->order_by('subscription_plan.KeyLimit','asc');

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

		return $query->result_array();

		}else{

			return false;

		}

	}	

	

	/**

	* Function Name - getPlanInfo()

	* Function Description  -   Get  Subscription Plan Information

	*/	



	public function getPlanInfo($planID = ''){

		$this->db->select("user_role.Name,subscription_plan.Price,subscription_plan.UserRoleID,subscription_plan.KeyLimit,subscription_plan.ID,subscription_plan.LocationLimit,subscription_plan.Renewable,subscription_plan.Active");

		$this->db->from(TABLE_SUBSCRIPTION_PLAN.' as subscription_plan');

		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'subscription_plan.UserRoleID = user_role.ID', 'left');		

		$this->db->order_by('subscription_plan.Price','asc');

		$this->db->where('subscription_plan.ID',$planID);

			

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getPlanInfo()

	* Function Description  -   Get  Subscription Plan Information

	*/	



	public function getLastSubscription($UserId = ''){

		$this->db->select("subscription.*, subscription_payment.Successful, subscription_payment.Amount, u.UserRoleID");

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');

		$this->db->join('user AS u', 'subscription.UserID = u.ID', 'left');	

		$this->db->join(TABLE_SUBSCRIPTION_PAYMENT.' AS subscription_payment', 'subscription.ID = subscription_payment.SubscriptionID', 'left');	

		$whereSearch = "subscription.DeletedBy is NULL ";	

		$whereSearch.= "and subscription.UserID = '".$UserId."'";

		// $whereSearch.= "and subscription.ProfileId IS NOT NULL";

		$this->db->where($whereSearch);

		$this->db->order_by('subscription.ID','desc');

		$query = $this->db->get();

		//echo $this->db->last_query();

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	}	

	

	

	/**

	* Function Name - getPlanInfo()

	* Function Description  -   Get  Subscription Plan Information

	*/	



	public function AllSubsOfTodayEnddate(){

		$this->db->select("subscription_payment.* ,subscription.*, subscription_payment.ID as PAYMENT_ID");

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');

		$this->db->join(TABLE_SUBSCRIPTION_PAYMENT.' AS subscription_payment', 'subscription.ID = subscription_payment.SubscriptionID', 'left');		

		$whereSearch = "subscription.DeletedBy is NULL and subscription_payment.Successful = '1' ";	

		$whereSearch.= "and date_format(subscription.EndDate,'%m-%d-%Y') = '".date($this->config->item('sitedatedbrev'))."'";

		// $whereSearch.= "and date_format(subscription.EndDate,'%m-%d-%Y') = '10-31-2017'";

		$this->db->where($whereSearch);

		$this->db->order_by('subscription.ID','desc');

		$query = $this->db->get();

		$recDetail = $query->result_array();

		

		//pr($recDetail);

		

		if( $query->num_rows() > 0 ){

			return $recDetail;

		}else{

			return false;

		}

	}	

	

	

	public function CheckDuplicateTrasction($txt_id = ''){

		$this->db->select("*",true);

		$this->db->from(TABLE_SUBSCRIPTION_PAYMENT);		

		$this->db->where(array('TransactionID'=>$txt_id));

		

		$this->db->order_by('ID','desc');

		$query = $this->db->get();		

		return $query->num_rows(); 

		

	}

	

	public function CheckFreeTrail($txt_id = '',$userID = ''){

		$this->db->select("*",true);

		$this->db->from(TABLE_SUBSCRIPTION_PAYMENT." as subscription_payment");	

		$this->db->join(TABLE_SUBSCRIPTION.' AS subscription', 'subscription.ID = subscription_payment.SubscriptionID', 'inner');		

		$this->db->where(array('subscription_payment.TransactionID'=>$txt_id,'subscription.UserID'=>$userID));

		$this->db->order_by('subscription_payment.ID','desc');

		$query = $this->db->get();		

		return $query->num_rows(); 

		

	}

	

	public function getUserSubscription($subscription_id){

	$this->db->select("subscription_plan.Price,subscription_plan.KeyLimit,subscription_plan.LocationLimit,subscription_plan.Renewable,subscription_plan.Active,subscription_plan.UserRoleID,user_role.Name as PlanName");

		

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');		

		$this->db->join(TABLE_SUBSCRIPTION_PACKAGE.' AS subscription_package', 'subscription.ID = subscription_package.SubscriptionID', 'inner');	

		$this->db->join(TABLE_SUBSCRIPTION_PLAN.' AS subscription_plan', 'subscription_plan.ID = subscription_package.SubscriptionPlanID', 'inner');	

		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'user_role.ID = subscription_plan.UserRoleID', 'left');			

		$this->db->order_by('subscription_plan.UserRoleID','desc');

		$this->db->where('subscription.ID',$subscription_id);

			

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	

	}

	

	

	

	public function getPackagePlan($subscription_id){

	$this->db->select("subscription_plan.ID as PlanID, subscription_plan.Price as Price, subscription_plan.KeyLimit as KeyLimit, subscription_plan.LocationLimit as LocationLimit, subscription_plan.Renewable,subscription_plan.Active,subscription_plan.UserRoleID,subs_package.Quantity as Quantity, subs_package.ID as PackageID ");

		

		$this->db->from(TABLE_SUBSCRIPTION_PACKAGE.' as subs_package');		

		$this->db->join(TABLE_SUBSCRIPTION_PLAN.' AS subscription_plan', 'subscription_plan.ID = subs_package.SubscriptionPlanID', 'inner');	

					

		$this->db->order_by('subscription_plan.UserRoleID','desc');

		$this->db->where('subs_package.SubscriptionID',$subscription_id);

			

		$query = $this->db->get();

		// echo $this->db->last_query();die;



		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	

	}

	

	public function getUserTransaction($TransactionID){

	$this->db->select("subscription_plan.Price,subscription_plan.KeyLimit,subscription_plan.LocationLimit,subscription_plan.Renewable,subscription_plan.Active,subscription_plan.UserRoleID,user_role.Name as PlanName");

		

		$this->db->from(TABLE_SUBSCRIPTION_PAYMENT.' as subscription_payment');

		$this->db->join(TABLE_SUBSCRIPTION.' AS subscription', 'subscription_payment.ID = subscription.SubscriptionPaymentID', 'inner');		

		$this->db->join(TABLE_SUBSCRIPTION_PACKAGE.' AS subscription_package', 'subscription.ID = subscription_package.SubscriptionID', 'inner');	

		$this->db->join(TABLE_SUBSCRIPTION_PLAN.' AS subscription_plan', 'subscription_plan.ID = subscription_package.SubscriptionPlanID', 'inner');	

		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'user_role.ID = subscription_plan.UserRoleID', 'left');			

		$this->db->order_by('subscription_plan.UserRoleID','desc');

		$this->db->where('subscription_payment.TransactionID',$TransactionID);

			

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	

	}

	

	public function getUserLastSubscription($UserId = ''){

	

		$this->db->select("*");

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');

		$this->db->join(TABLE_SUBSCRIPTION_PACKAGE.' AS subscription_package', 'subscription.ID = subscription_package.SubscriptionID', 'inner');	

		$this->db->join(TABLE_SUBSCRIPTION_PLAN.' AS subscription_plan', 'subscription_plan.ID = subscription_package.SubscriptionPlanID', 'left');	

		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'user_role.ID = subscription_plan.UserRoleID', 'left');

		$whereSearch = "subscription.DeletedBy is NULL ";	

		$whereSearch.= "and subscription.UserID = '".$UserId."'";	

		$this->db->where($whereSearch);

		//$this->db->order_by('subscription_package.ID','desc');
		// this is added by previous developer to get the last subscription but issue occure //
		//$this->db->order_by('subscription.ID','desc');

		$this->db->order_by('subscription.EndDate','desc');

		$query = $this->db->get();

		//echo $this->db->last_query();

		if( $query->num_rows() > 0 ){

			$data = $query->first_row('array');

			return $data;

		}else{

			return false;

		}

	}

	

	public function getAllSubscriptionByUserID($UserId = ''){

	

		$this->db->select("*");

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');

		$this->db->join(TABLE_SUBSCRIPTION_PACKAGE.' AS subscription_package', 'subscription.ID = subscription_package.SubscriptionID', 'inner');	

		$this->db->join(TABLE_SUBSCRIPTION_PLAN.' AS subscription_plan', 'subscription_plan.ID = subscription_package.SubscriptionPlanID', 'inner');	

		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'user_role.ID = subscription_plan.UserRoleID', 'left');

		$whereSearch = "subscription.DeletedBy is NULL ";	

		$whereSearch.= "and subscription.UserID = '".$UserId."'";	

		$this->db->where($whereSearch);

		$this->db->order_by('subscription_package.ID','desc');

		$query = $this->db->get();

		//echo $this->db->last_query();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getCompanyPreset()

	* Function Description  -   Get Company Preset

	*/

	public function getcountCompanyKeys($ownerID = ''){

			$this->db->select("count(company_key.ID) as TotalAvaibaleKeys");

			$this->db->from(TABLE_COMPANY_KEY.' AS company_key');				

			$this->db->where( array('company_key.KeyOwner'=>$ownerID,'company_key.DeletedBy'=>NULL) );

			$query = $this->db->get();

			if( $query->num_rows() > 0 ){

				return $query->first_row('array');

			}else{

				return false;

			}

	}

	

	public function CurrentMonthSubscription($userID = ''){

		

		$this->db->select("subscription_payment.Amount,subscription.ID as SubscriptionID");

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');		

		$this->db->join(TABLE_SUBSCRIPTION_PAYMENT.' AS subscription_payment', 'subscription.ID = subscription_payment.SubscriptionID', 'left');	

		

		//subscription_payment.Amount !='0.00' and  

		$whereSearch = "subscription.DeletedBy is NULL ";	



		$whereSearch.= "and subscription.UserID = '".$userID."' and  DATE_FORMAT(subscription.`StartDate`,'%Y-%m-%d') <= '".date($this->config->item('sitedatedbrev'))."' 

         AND DATE_FORMAT(subscription.`EndDate`,'%Y-%m-%d') >= '".date($this->config->item('sitedatedbrev'))."' ";	



		$this->db->where($whereSearch);

		$this->db->order_by('subscription.EndDate','desc');

		$query = $this->db->get();

		//echo $this->db->last_query(); die;

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	

	}

	

	public function CurrentMonthPendingSubscriptions(){

		

		$this->db->select("subscription_payment.Amount as Amount,  subscription.ID as SubscriptionID, subscription.UserID as UserID, subscription.ProfileId as ProfileId, subscription.PaymentProfileId as PaymentProfileId ");

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');

		$this->db->join(TABLE_SUBSCRIPTION_PAYMENT.' AS subscription_payment', 'subscription.ID = subscription_payment.SubscriptionID', 'left');

		

		//subscription_payment.Amount !='0.00' and  

		$whereSearch = "subscription.DeletedBy is NULL ";

		$whereSearch.= "and  DATE(subscription.`StartDate`) <= '".date($this->config->item('sitedatedbrev'))."' AND DATE(subscription.`EndDate`) >= '".date($this->config->item('sitedatedbrev'))."' and (subscription_payment.Successful !='1' OR subscription.SubscriptionStatus = 1 )";

		$this->db->where($whereSearch);

		$this->db->order_by('subscription.ID','desc');

		

		$query = $this->db->get();

		//echo $this->db->last_query(); die;

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}



	public function getSubscriptionID($userID = ''){		

		$this->db->select("subscription.ID");

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');		

		$whereSearch = "subscription.DeletedBy is NULL ";	

		$whereSearch.= "and subscription.UserID = '".$userID."' and   subscription.StartDate < NOW() 

		AND subscription.EndDate > NOW()  ";	

		$this->db->where($whereSearch);

		$this->db->order_by('subscription.EndDate','desc');

		$query = $this->db->get();

		//echo $this->db->last_query(); die;

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	

	}

	public function getLoggedUserSubscription($UserId = ''){

		$this->db->select("*");

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');

		$this->db->join(TABLE_SUBSCRIPTION_PAYMENT.' AS subscription_payment', 'subscription.ID = subscription_payment.SubscriptionID', 'inner');	

		$whereSearch = "subscription.DeletedBy is NULL ";	

		$whereSearch.= "and subscription.UserID = '".$UserId."'";	

		$this->db->where($whereSearch);

		$this->db->order_by('subscription.ID','desc');

		$query = $this->db->get();

	

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	}

	

	public function getAllUserSubscription($UserId = ''){

		$this->db->select("*");

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');

		$this->db->join(TABLE_SUBSCRIPTION_PACKAGE.' AS subscription_package', 'subscription.ID = subscription_package.SubscriptionID', 'inner');	

		$this->db->join(TABLE_SUBSCRIPTION_PLAN.' AS subscription_plan', 'subscription_plan.ID = subscription_package.SubscriptionPlanID', 'inner');	

		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'user_role.ID = subscription_plan.UserRoleID', 'left');

		$whereSearch = "subscription.DeletedBy is NULL ";	

		$whereSearch.= "and subscription.UserID = '".$UserId."'";	

		$this->db->where($whereSearch);

		$this->db->order_by('subscription_package.ID','desc');

		$query = $this->db->get();

		//echo $this->db->last_query();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - AllSubsEndedLastDate()

	* Function Description  -   Get  Users for Subscription

	*/	



	public function AllSubsEndedLastDate()

	{

		$dateToday = date($this->config->item('sitedatedbrev'));

		// $dateToday = '2017-11-01';

		$yesterdayDate = date($this->config->item('sitedatedbrev'), strtotime('-1 days', strtotime($dateToday)));

		$this->db->select("subscription_payment.* ,subscription.*, subscription_payment.ID as PAYMENT_ID");

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');

		$this->db->join(TABLE_SUBSCRIPTION_PAYMENT.' AS subscription_payment', 'subscription.ID = subscription_payment.SubscriptionID', 'left');		

		$whereSearch = "subscription.DeletedBy is NULL and subscription_payment.Successful = '1' ";	

		$whereSearch.= "and DATE(subscription.EndDate) = '".$yesterdayDate."'";

		// $whereSearch.= "and date_format(subscription.EndDate,'%m-%d-%Y') = '10-31-2017'";

		$this->db->where($whereSearch);

		$this->db->order_by('subscription.ID','desc');

		$query = $this->db->get();

		// echo $this->db->last_query();die;

		$recDetail = $query->result_array();

		

		//pr($recDetail);

		

		if( $query->num_rows() > 0 ){

			return $recDetail;

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - AllSubsEndedLastDate()

	* Function Description  -   Get  Users for Subscription

	*/	



	public function AllSubsNotificationbefore()

	{

		$dateToday = date($this->config->item('sitedatedbrev'));

		// $dateToday = '2017-11-01';

		$notifDate = date($this->config->item('sitedatedbrev'), strtotime('+7 days', strtotime($dateToday)));

		// $notifDate = '2018-01-09';

		$this->db->select("subscription_payment.* ,subscription.*, subscription_payment.ID as PAYMENT_ID");

		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');

		$this->db->join(TABLE_SUBSCRIPTION_PAYMENT.' AS subscription_payment', 'subscription.ID = subscription_payment.SubscriptionID', 'left');		

		$whereSearch = "subscription.DeletedBy is NULL and subscription_payment.Successful = '1' ";	

		$whereSearch.= "and date_format(subscription.EndDate, $this->config->item('sitedatedbformatyearrev')) = '".$notifDate."'";

		// $whereSearch.= "and date_format(subscription.EndDate,'%m-%d-%Y') = '01-30-2018'";

		$this->db->where($whereSearch);

		$this->db->order_by('subscription.ID','desc');

		$query = $this->db->get();

		// echo $this->db->last_query();die;

		$recDetail = $query->result_array();

		

		//pr($recDetail);

		

		if( $query->num_rows() > 0 ){

			return $recDetail;

		}else{

			return false;

		}

	}

	

	

## End Extend  

}

