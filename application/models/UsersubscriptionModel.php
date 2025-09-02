<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Usersubscriptionmodel extends CI_Model {
	function MyModel()
	{		parent::__construct();	}		/**	* Function Name - getSubscriptionPlan()	* Function Description  -   Get All Subscription Plan	*/	
	public function getSubscriptionPlan(){		$this->db->select("user_role.Name,subscription_plan.Price,subscription_plan.UserRoleID,subscription_plan.ID");		$this->db->from(TABLE_SUBSCRIPTION_PLAN.' as subscription_plan');		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'subscription_plan.UserRoleID = user_role.ID', 'left');	$this->db->order_by('subscription_plan.Price','asc');		$query = $this->db->get();		if( $query->num_rows() > 0 ){			return $query->result_array();		}else{			return false;		}	}			/**	* Function Name - getPlanInfo()	* Function Description  -   Get  Subscription Plan Information	*/		public function getPlanInfo($planID = ''){		$this->db->select("user_role.Name,subscription_plan.Price,subscription_plan.UserRoleID,subscription_plan.ID");		$this->db->from(TABLE_SUBSCRIPTION_PLAN.' as subscription_plan');		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'subscription_plan.UserRoleID = user_role.ID', 'left');				$this->db->order_by('subscription_plan.Price','asc');		$this->db->where('subscription_plan.ID',$planID);		$query = $this->db->get();		echo $this->db->last_query();		die;		if( $query->num_rows() > 0 ){			return $query->first_row('array');		}else{			return false;		}	}
		/**
	* Function Name - getPlanInfo()
	* Function Description  -   Get  Subscription Plan Information
	*/	

	public function getLastSubscription($UserId = ''){
		$this->db->select("*");
		$this->db->from(TABLE_SUBSCRIPTION.' as subscription');
			
		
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
	}	## End Extend  
}?>