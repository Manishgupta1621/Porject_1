<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class CompanyActivityModel extends CI_Model {
	function MyModel(){
		parent::__construct();
	}
	/**
	* Function Name - updaterecord()
	* Function Description  -   Update Company Activity
	*/	
	public function updaterecord($table,$columns,$where){
			$this->db->where($where);
			$result = $this->db->update($table, $columns);
	}
	/**
	* Function Name - save()
	* Function Description  -   Save Company Activity 
	*/
	public function save($table, $columns = array(),$where = NULL, $id = NULL){
		if($id) {
			$this->db->where($where, $id);
			$result = $this->db->update($table, $columns);
		} else{
			$result = $this->db->insert($table, $columns);
		}
		if($result) {
			if(!$id) 
				return $this->db->insert_id();
			else
				return TRUE;
		} else
			return FALSE;
	}
	// get multiple records	

	public function getRecords($table, $where = NULL,$order_by=NULL, $num = NULL, $offset = NULL, $search = NULL){
		$this->db->select('*');
		if($where != NULL ){
		 	$this->db->where($where);
		}
		if( $search != NULL ){
			$this->db->like( $search[0], $search[1]);  
 		}
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		if($order_by){
		   $this->db->order_by($order_by[0], $order_by[1]);
		}else{
		   //$this->db->order_by('Id', 'DESC');
		}
		//$this->db->order_by('title desc, name asc'); 
		$query = $this->db->get($table);
		//print_r($this->db->last_query()); die;
		if($query->num_rows() > 0 ){
			return $query->result_array();
		}else{ 
			return false;
		}
	}
// get a single record
public function getRecord($table, $where = NULL,$order_by=NULL, $num = NULL, $offset = NULL, $search = NULL){ 
		$this->db->select('*');
		if($where != NULL ){
		 	$this->db->where($where);
		}
		if( $search != NULL )	{
			$this->db->like( $search[0], $search[1]);  
 		}
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		if($order_by)	{
		   $this->db->order_by($order_by[0], $order_by[1]);
	    }
		else{
		   //$this->db->order_by('Id', 'DESC');
		}	
		$query = $this->db->get($table);
		if($query->num_rows() > 0 ){
			return $query->row();	
		}else{
			return false;
		}
	}

	public function getActivity($companyID,$offset = '',$num = ''){	
		$this->db->select("company_activity.CompanyID,company_activity.CompanyActivityType,company_activity.UserID,company_activity.Action,company_activity.Object,company_activity.ObjectID,company_activity.Datetime,activity_type.Name,user.Username,CONCAT(profile.FirstName, ' ', profile.LastName) AS ProfileName",false);
		$this->db->from(TABLE_COMPANY_ACTIVITY. ' as company_activity');
		$this->db->join(TABLE_COMPANY_ACTIVITY_TYPE.' AS activity_type', 'company_activity.CompanyActivityType = activity_type.ID', 'inner');
		$this->db->join(TABLE_USER.' AS user', 'company_activity.UserID = user.ID', 'inner');
		$this->db->join(TABLE_PROFILE.' AS profile', 'profile.UserID = user.ID', 'inner');
		$whereSearch = "company_activity.ID IS NOT NULL";
		$whereSearch.= " and company_activity.CompanyID='".$companyID."'";
		$this->db->where($whereSearch);
		$this->db->order_by('company_activity.Datetime','desc');
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();
		//echo $this->db->last_query();die;
		if( $query->num_rows() > 0 ){	
			return $query->result_array();	
		}else{
			return false;
		}
	}


	public function getActivityByType($companyID,$activityTypeIds,$offset = '',$num = ''){
		$this->db->select("company_activity.CompanyID,company_activity.CompanyActivityType,company_activity.UserID,company_activity.Action,company_activity.Object,company_activity.ObjectID,company_activity.Datetime,activity_type.Name,user.Username,CONCAT(profile.FirstName, ' ', profile.LastName) AS ProfileName",false);
		$this->db->from(TABLE_COMPANY_ACTIVITY. ' as company_activity');
		$this->db->join(TABLE_COMPANY_ACTIVITY_TYPE.' AS activity_type', 'company_activity.CompanyActivityType = activity_type.ID', 'inner');
		$this->db->join(TABLE_USER.' AS user', 'company_activity.UserID = user.ID', 'inner');
		$this->db->join(TABLE_PROFILE.' AS profile', 'profile.UserID = user.ID', 'inner');
		$whereSearch = "company_activity.ID IS NOT NULL";
		$whereSearch.= " and company_activity.CompanyID='".$companyID."'";
		if($activityTypeIds!="0" && $activityTypeIds!="") {
			$whereSearch.= " and company_activity.CompanyActivityType IN (".$activityTypeIds.")";
		}
		$this->db->where($whereSearch);
		$this->db->order_by('company_activity.Datetime','desc');
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
	
		}else{
			return false;
		}
	}
## End Extend    

}