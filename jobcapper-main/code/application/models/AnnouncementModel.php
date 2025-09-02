<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
class AnnouncementModel extends CI_Model {
	function MyModel(){
		parent::__construct();
	}
	/**
	* Function Name - getUsers()
	* Function Description  -   Get All User Details
	*/
	public function getAnnouncements($offset = '',$num = '', $order_by = '',$postData = null){
		$this->db->select("announcement.ID,announcement.Title,announcement.Description,announcement.CompanyID,company.Name as CompanyName");
		$this->db->from(TABLE_ANNOUCEMENTS.' AS announcement');
		$this->db->join(TABLE_COMPANY.' AS company', 'company.ID = announcement.CompanyID', 'left');
		$whereSearch = "announcement.DeletedBy is NULL  ";
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			$whereSearch.= " and announcement.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
		}
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('announcement.ID'); 
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();
		//echo $this->db->last_query();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	/**
	* Function Name - getCompanies()
	* Function Description  -   get company details
	*/	
	public function getCompanies(){
		$this->db->select("company.ID,company.Name");
		$this->db->from(TABLE_COMPANY.' AS company');
		$this->db->join(TABLE_COMPANY_USER.' AS companyuser', 'companyuser.CompanyID = company.ID', 'left');
		$whereSearch = "company.DeletedBy is NULL   ";
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			$whereSearch.= " and company.ID IN(".$this->session->userdata('UserCompaniesIds').")";
		}
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}		
		$this->db->group_by('company.ID'); 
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
	
	/**
	* Function Name - getJob()
	* Function Description  -   Get Job  Detail By JobBaseID
	*/
	public function getAnnouncement($AnnouncementID = null){
		$this->db->select("announcement.ID,announcement.Title,announcement.Description,announcement.CompanyID");
		$this->db->from(TABLE_ANNOUCEMENTS.' AS announcement');
		$whereSearch = "announcement.DeletedBy is NULL and announcement.ID = '".$AnnouncementID."'";
		$this->db->where($whereSearch);
		$query = $this->db->get();	
		if( $query->num_rows() > 0 ){
			return $query->first_row('array');
		}else{
			return false;
		}
	}
	
	
## End Extend
}