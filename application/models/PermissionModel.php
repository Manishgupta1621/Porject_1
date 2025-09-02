<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
class PermissionModel extends CI_Model {
	function MyModel(){
		parent::__construct();
	}
	/**
	* Function Name - getPermission()
	* Function Description  -  get Permission
	*/	
	
	public function getPermission(){
		$this->db->select('permission_category.ID as Permission_Category_ID ,permission_category.Name as Permission_Category_Name , permission.*');
		$this->db->from(TABLE_PERMISSION_CATEGORY.' AS permission_category');
		$this->db->join(TABLE_PERMISSION.' AS permission', 'permission_category.ID = permission.PermissionCategoryID', 'left');
		$this->db->order_by('PermissionCategoryID,PermissionOrder', 'ASC');  
		$query = $this->db->get();
		
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
	}
	
	
	public function getPermission_demo(){
		$this->db->select('permission_category.ID as Permission_Category_ID ,permission_category.Name as Permission_Category_Name , permission.*');
		$this->db->from(DBDEMO.".".TABLE_PERMISSION_CATEGORY.' AS permission_category');
		$this->db->join(DBDEMO.".".TABLE_PERMISSION.' AS permission', 'permission_category.ID = permission.PermissionCategoryID', 'left');
		$this->db->order_by('PermissionCategoryID,PermissionOrder', 'ASC');  
		$query = $this->db->get();
		
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
	}
	
	
	/**
	* Function Name - user_role_permisssion()
	* Function Description  -  get user role permisssion 
	*/	
	
	public function user_role_permisssion(){
		$this->db->select('Permission,UserRoleID');
		$this->db->from(TABLE_USER_ROLE_PERMISSION.' AS user_role_permission');	
		$whereSearch = "user_role_permission.DeletedBy is NULL";
		$this->db->where($whereSearch);
		$query = $this->db->get();
		
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
	}	
	/**
	* Function Name - user_role_permisssion_detail()
	* Function Description  -  get all user role permisssion 
	*/	
	
	public function user_role_permisssion_detail($user_role_id= '', $permission = ''){
		$this->db->select('ID,Permission,UserRoleID');
		$this->db->from(TABLE_USER_ROLE_PERMISSION.' AS user_role_permission');	
		$whereSearch = 'user_role_permission.DeletedBy IS NULL ';
		$whereSearch.= "and user_role_permission.UserRoleID = '".$user_role_id."' and Permission = '".$permission."' ";
		$this->db->where($whereSearch);
		$query = $this->db->get();
		
			if( $query->num_rows() > 0 ){
				return $query->first_row('array');
			}else{
				return false;
			}
	}
	
	
	/**
	* Function Name - user_role_permisssion_detail_demo()
	* Function Description  -  get all user role permisssion 
	*/	
	
	public function user_role_permisssion_detail_demo($user_role_id= '', $permission = ''){
		$this->db->select('ID,Permission,UserRoleID');
		$this->db->from(DBDEMO.".".TABLE_USER_ROLE_PERMISSION.' AS user_role_permission');	
		$whereSearch = 'user_role_permission.DeletedBy IS NULL ';
		$whereSearch.= "and user_role_permission.UserRoleID = '".$user_role_id."' and Permission = '".$permission."' ";
		$this->db->where($whereSearch);
		$query = $this->db->get();
		
			if( $query->num_rows() > 0 ){
				return $query->first_row('array');
			}else{
				return false;
			}
	}
	/**
	* Function Name - company_role_permisssion_detail()
	* Function Description  -  get company role permisssion Detail
	*/	
	
	public function company_role_permisssion_detail($company_role_id= '', $permission = '',$companyID = ''){
		$this->db->select('ID,Permission,CompanyRoleID');
		$this->db->from(TABLE_COMPANY_ROLE_PERMISSION.' AS company_role_permission');	
		$whereSearch = 'company_role_permission.ID !=""';
		$whereSearch.= " and company_role_permission.CompanyRoleID = '".$company_role_id."' and Permission = '".$permission."' ";
		if($companyID!=""){
			$whereSearch.= " and company_role_permission.CompanyID =  ".$companyID;
		}
		
		$this->db->where($whereSearch);
		$query = $this->db->get();
			if( $query->num_rows() > 0 ){
				return $query->first_row('array');
			}else{
				return false;
			}
	}

	/**
	* Function Name - key_permisssion_detail()
	* Function Description  -  get Key  permisssion Detail
	*/	
	
	public function key_permisssion_detail($KeyID= '', $permission = ''){
		$this->db->select('ID,Permission,KeyID');
		$this->db->from(TABLE_KEY_PERMISSION.' AS key_permission');	
		$whereSearch = 'key_permission.DeletedBy IS NULL ';
		$whereSearch.= " and key_permission.KeyID = '".$KeyID."' and Permission = '".$permission."' ";
		$this->db->where($whereSearch);
		$query = $this->db->get();
			if( $query->num_rows() > 0 ){
				return $query->first_row('array');
			}else{
				return false;
			}
	}

	
	/**
	* Function Name - getUserRolePermission()
	* Function Description  -  ger User Role Permission
	*/	
	
	public function getUserRolePermission($user_role_id = ''){
		$this->db->select('Permission,Access');
		$this->db->from(TABLE_USER_ROLE_PERMISSION.' AS user_role_permission');	
		$whereSearch = '';
		$whereSearch.= "user_role_permission.UserRoleID = '".$user_role_id."' and user_role_permission.DeletedBy IS NULL ";
		//$whereSearch.= "user_role_permission.UserRoleID = '".$user_role_id."'";
		$this->db->where($whereSearch);
		$query = $this->db->get();
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
	}
	
	/**
	* Function Name - getCompanyRolePermission__old()
	* Function Description  -  ger User Role Permission
	*/	
	public function getCompanyRolePermission__old($company_id = '',$user_id = ''){
		//$company_role = $this->db->query("SELECT Permission FROM ".TABLE_COMPANY_ROLE_PERMISSION." WHERE CompanyRoleID IN (SELECT CompanyRoleID from ".TABLE_PERSON_ROLE." WHERE PersonID = (SELECT PersonID FROM ".TABLE_COMPANY_USER." WHERE CompanyID = '".$company_id."' AND UserID = '".$user_id."' AND DeletedBy IS NULL ) and DeletedBy IS NULL ) and DeletedBy IS NULL");
		$company_role = $this->db->query("SELECT Permission,Access FROM ".TABLE_COMPANY_ROLE_PERMISSION." WHERE CompanyRoleID IN (SELECT CompanyRoleID from ".TABLE_PERSON_ROLE." WHERE PersonID = (SELECT PersonID FROM ".TABLE_COMPANY_USER." WHERE CompanyID = '".$company_id."' AND UserID = '".$user_id."' AND DeletedBy IS NULL ) and DeletedBy IS NULL )");

		//echo $this->db->last_query(); die;
		if( $company_role->num_rows() > 0 ){
				return $company_role->result_array();
			}else{
				return false;
		
			}
	}
	
	/**
	* Function Name - getCompanyRolePermission()
	* Function Description  -  ger User Role Permission
	*/	
	public function getCompanyRolePermission($company_id = '',$user_id = ''){


			/*
			 old query modify by ahan kumar on 23-08-2019
			$company_role = $this->db->query("SELECT Permission,Access FROM ".TABLE_COMPANY_ROLE_PERMISSION." WHERE CompanyRoleID IN (SELECT CompanyRoleID from ".TABLE_PERSON_ROLE." WHERE PersonID = (SELECT PersonID FROM ".TABLE_COMPANY_KEY." WHERE CompanyID = '".$company_id."' AND IssuedTo = '".$user_id."' AND DeletedBy IS NULL ) and DeletedBy IS NULL )  ");
			*/

		$company_role = $this->db->query("SELECT Permission,Access FROM ".TABLE_COMPANY_ROLE_PERMISSION." WHERE CompanyRoleID IN (SELECT CompanyRoleID from ".TABLE_PERSON_ROLE." WHERE PersonID = (SELECT PersonID FROM ".TABLE_COMPANY_KEY." WHERE CompanyID = '".$company_id."' AND IssuedTo = '".$user_id."' AND DeletedBy IS NULL ) and DeletedBy IS NULL ) AND CompanyID = '".$company_id."' ");
		
		//echo $this->db->last_query(); die;
		if( $company_role->num_rows() > 0 ){
				return $company_role->result_array();
			}else{
				return false;
			}
	}
	/**
	* Function Name - getCompanyPermission()
	* Function Description  -  get Company Permission
	*/	

	public function getCompanyPermission(){
		$this->db->select('permission.*');
		$this->db->from(TABLE_PERMISSION.' AS permission');
		$whereSearch = "permission.type = 'company'";
		$this->db->where($whereSearch);
		$query = $this->db->get();
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
	}
	/**
	* Function Name - user_permisssion_detail()
	* Function Description  -  get User permisssion Detail
	*/
	public function user_permission_detail($company_user_id='',$permission = ''){
		$this->db->select('ID,Permission,CompanyUserID');
		$this->db->from(TABLE_COMPANY_USER_PERMISSION.' AS company_user_permission');	
		$whereSearch = "company_user_permission.CompanyUserID = '".$company_user_id."' and Permission = '".$permission."'  and company_user_permission.DeletedBy IS NULL ";
		$this->db->where($whereSearch);
		$query = $this->db->get();
			if( $query->num_rows() > 0 ){
				return $query->first_row('array');
			}else{
				return false;
			}
	}

	/**
	* Function Name - get_company_user_id()
	* Function Description  -  get company user id
	*/
	public function get_company_user_id($user_id=''){
		$this->db->select('company_user.ID,company_user.CompanyID,company_user.UserID,company_user.PersonID,person_role.CompanyRoleID');
		$this->db->from(TABLE_COMPANY_USER.' AS company_user');	
		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'company_user.PersonID = person_role.PersonID and person_role.DeletedBy IS NULL', 'left');
		$whereSearch = "company_user.UserID = '".$user_id."' and company_user.DeletedBy IS NULL ";
		$this->db->where($whereSearch);
		$query = $this->db->get();
			if($query->num_rows() > 0 ){
				return $query->first_row('array');
			}else{
				return false;
			}
	}
	
	/**
	* Function Name - gerCompanyUserPermission__old()
	* Function Description  -  ger company user permission
	*/	
	public function getCompanyUserPermission__old($company_id = '',$user_id = ''){
		/*$company_user_permission = $this->db->query("SELECT Permission
	FROM ".TABLE_COMPANY_USER_PERMISSION." WHERE CompanyUserID = (SELECT ID FROM ".TABLE_COMPANY_USER." WHERE CompanyID = '".$company_id."' AND UserID = '".$user_id."' and DeletedBy IS NULL) and DeletedBy IS NULL ");*/
	$company_user_permission = $this->db->query("SELECT Permission,Access FROM ".TABLE_COMPANY_USER_PERMISSION." WHERE CompanyUserID = (SELECT ID FROM ".TABLE_COMPANY_USER." WHERE CompanyID = '".$company_id."' AND UserID = '".$user_id."' and DeletedBy IS NULL)");
	if( $company_user_permission->num_rows() > 0 ){
				return $company_user_permission->result_array();
			}else{
				return false;
			}
	}
	
	/**
	* Function Name - gerCompanyUserPermission()
	* Function Description  -  ger company user permission
	*/	
	public function getCompanyUserPermission($company_id = '',$user_id = ''){
	
	$company_user_permission = $this->db->query("SELECT Permission,Access FROM ".TABLE_COMPANY_USER_PERMISSION." WHERE CompanyUserID = (SELECT ID FROM ".TABLE_COMPANY_KEY." WHERE CompanyID = '".$company_id."' AND IssuedTo = '".$user_id."' and DeletedBy IS NULL)");
	if( $company_user_permission->num_rows() > 0 ){
				return $company_user_permission->result_array();
			}else{
				return false;
			}
	}
	/**
	* Function Name - gerCompanyUserPermission()
	* Function Description  -  ger company user permission
	*/	

	public function getCompanyUserExclusion($company_id = '',$user_id = ''){
		$company_user_exclusion_permission = $this->db->query("SELECT Permission
	FROM ".TABLE_COMPANY_USER_EXCLUSION." WHERE CompanyUserID = (SELECT ID FROM ".TABLE_COMPANY_USER." WHERE CompanyID = '".$company_id."' AND UserID = '".$user_id."' and DeletedBy IS NULL ) and DeletedBy IS NULL ");
			if( $company_user_exclusion_permission->num_rows() > 0 ){
				return $company_user_exclusion_permission->result_array();
			}else{
				return false;
			}
	}	
	/**
	* Function Name - checkPersonRole()
	* Function Description  -  Check Person Role By Person ID
	*/	

	public function checkPersonRole($personId=''){
			$this->db->select('person_role.ID');
			$this->db->from(TABLE_PERSON_ROLE.' AS person_role');
			$whereSearch = "person_role.PersonID = '".$personId."' and  person_role.DeletedBy IS NULL";
			$this->db->where($whereSearch);
			$query = $this->db->get();		
			if( $query->num_rows() > 0 ){
				return 1;
			}else{
				return 0;
			}
	}
	/**
	* Function Name - checkPersonRole()
	* Function Description  -  Check Person Role By Person ID
	*/	

	public function checkAssignCompanyKey($CompanyID='' ,$userID = ''){
			$this->db->select('*');
			/*$this->db->from(TABLE_COMPANY_KEY.' AS company_key');
			$whereSearch = "company_key.CompanyID = '".$CompanyID."' and  company_key.IssuedTo = '".$userID."' and DeletedBy IS NULL";*/
			$this->db->from(TABLE_COMPANY_KEY.' AS company_key');
			$whereSearch = "company_key.CompanyID = '".$CompanyID."' and  company_key.IssuedTo = '".$userID."'";
			$this->db->where($whereSearch);
			$query = $this->db->get();		
			if( $query->num_rows() > 0 ){
				return $query->first_row('array');
				
			}else{
				return false;
			}
	}
	
	public function checkAssignCompanyKeyPermission($KeyID=''){
			$this->db->select('*');
			$this->db->from(TABLE_KEY_PERMISSION.'');
			$whereSearch = "KeyID = '".$KeyID."'   ";
			$this->db->where($whereSearch);
			$query = $this->db->get();		
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
	}
	/**
	* Function Name - deletekeyPermission()
	* Function Description  -  Hard Delete Key Permission By Key ID
	*/
	
	public function deletekeyPermission($keyID = ''){
		if($keyID!="") {
			$this->db->delete(TABLE_KEY_PERMISSION, array('keyID' => $keyID)); 
		}		
	}
	
	/**
	* Function Name - deleteCompanyKey()
	* Function Description  -  Hard Delete Company Key  By Key ID
	*/
	
	public function deleteCompanyKey($keyID = ''){
		if($keyID!="") {
			$this->db->delete(TABLE_COMPANY_KEY, array('ID' => $keyID)); 
		}		
	}
	/**
	* Function Name - deleteCompanyUser()
	* Function Description  -  Hard Delete Company User  By Key ID
	*/
	public function deleteCompanyUser($UserID = '',$CompanyID = ''){
		if($UserID!="" && $CompanyID!="") {
			$this->db->delete(TABLE_COMPANY_USER, array('CompanyID' => $CompanyID,'UserID'=>$UserID)); 
		}		
	}
	/**
	* Function Name - checkCompanyKeyByID()
	* Function Description  -  Check COmpanyKey by ID
	*/
	public function checkCompanyKeyByID($keyID=''){
			$this->db->select('*');
			$this->db->from(TABLE_COMPANY_KEY.' AS company_key');
			$whereSearch = "company_key.ID = '".$keyID."' and DeletedBy  IS  NULL";
			$this->db->where($whereSearch);
			$query = $this->db->get();		
			if( $query->num_rows() > 0 ){
				return $query->first_row('array');
				
			}else{
				return false;
			}
	}
	
	/********************
	 * Function Name: finance_acc_permission
	 * Function Description: permission to user  account 
    *********************/
    
    public function finance_acc_permission($tablename,$value)
    {
		  $query=$this->db->delete($tablename,$value); 
		  $res_status=$this->db->insert($tablename,$value);
		  if($res_status=='1')
		  {
			  return true;  
		  }
		  else
		  { 
			  return false;
	      }
	}
	
	
	 public function del_finance_acc_permission($tablename,$value)
    {
		  $query=$this->db->delete($tablename,$value); 
		  if($query=='1')
		  {
			  return true;  
		  }
		  else
		  { 
			  return false;
	      }
	}
	
	public function getdata($tab,$data)
	{
	   	$query = $this->db->get_where($tab,$data);
	   	$res=$query->result_array();
	   	if(!empty($res))
	   	{
		    return $res;	
		}
		else
		{
			return true;
	    }
	}



}
