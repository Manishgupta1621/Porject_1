<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Companymodel extends CI_Model {
	function MyModel(){
		parent::__construct();
	}
	/**
	* Function Name - getCompanies()
	* Function Description  -   Get All Companies Details
	*/	

	public function getCompanies($offset = '',$num = '', $order_by = '',$postData = null){
		$this->db->select("*");
		$this->db->from(TABLE_COMPANY.' AS company');	
		//$whereSearch = "company.ID !='' ";
		$whereSearch = "company.DeletedBy IS NULL";
		//echo $this->session->userdata('UserRoleID');
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			//$whereSearch.= " and company.ID IN(".$this->session->userdata('UserCompaniesIds').")";
			$whereSearch.= " and company.Owner = '".$this->session->userdata('user_id')."'";
		}
		//$whereSearch .= " and clientphone.DeletedBy is NULL ";
		if(isset($postData['name']) && $postData['name']!="") {
			$whereSearch.= " and company.Name like '%".cleanStr($postData['name'])."'";
		}
		if(isset($postData['search_date']) && $postData['search_date']!="") {
			$whereSearch.= " and DATE(company.CreatedAt) like '%".date($this->config->item('sitedatedbrev'),strtotime($postData['search_date']))."'";
		}
		$this->db->where($whereSearch);		
		if( $order_by != NULL ){
			//$this->db->order_by('company.Name','asc');
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('company.ID'); 	
		if($num != NULL || $offset != NULL)
		{
			$this->db->limit($num, $offset);
		}		
		$query = $this->db->get();

		//echo $this->db->last_query();die;

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}	/**	* Function Name - getCompanyPhoneNumber()
	* Function Description  -   Get All Companies Phone Numbers
	*/	

public function getCompanyPhoneNumber($companyId = '', $order_by = ''){
		$this->db->select("*");
		$this->db->from(TABLE_PHONE_NUMBER.' AS phonenumber');
		$this->db->join(TABLE_COMPANY_PHONE_NUMBER.' AS companyphonenumber', 'companyphonenumber.PhoneNumberID = phonenumber.ID', 'inner');
		$this->db->where( array('companyphonenumber.CompanyID'=>$companyId,'phonenumber.DeletedBy'=>NULL) );
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$query = $this->db->get();
		//echo $this->db->last_query();die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	/**	* Function Name - getCompanyAddress()
	* Function Description  -   Get All Companies Address
	*/	
	public function getCompanyAddress($companyId = '', $order_by = ''){
		$this->db->select("*");
		$this->db->from(TABLE_ADDRESS.' AS address');
		$this->db->join(TABLE_COMPANY_ADDRESS.' AS companyaddress', 'companyaddress.AddressID = address.ID', 'inner');
		$this->db->where( array('companyaddress.CompanyID'=>$companyId,'address.DeletedBy'=>NULL) );
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$query = $this->db->get();
		//echo $this->db->last_query();die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	/**	* Function Name - getPhoneNumber()
	* Function Description  -   Get All Phone Numers
	*/	
	public function getPhoneNumber($PhoneId = '', $order_by = ''){
		$this->db->select("*");
		$this->db->from(TABLE_PHONE_NUMBER.' AS phonenumber');
		$this->db->join(TABLE_COMPANY_PHONE_NUMBER.' AS companyphonenumber', 'companyphonenumber.PhoneNumberID = phonenumber.ID', 'inner');
		$this->db->where( array('phonenumber.ID'=>$PhoneId,'phonenumber.DeletedBy'=>NULL) );
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->first_row('array');
		}else{
			return false;
		}
	}
	/**
	* Function Name - getAddress()
	* Function Description  -   Get Address
	*/	
	public function getAddress($AddressId = '', $order_by = ''){
		$this->db->select("*");
		$this->db->from(TABLE_ADDRESS.' AS address');
		$this->db->join(TABLE_COMPANY_ADDRESS.' AS companyaddress', ' companyaddress.AddressID = address.ID', 'inner');
		$this->db->where( array('address.ID'=>$AddressId,'address.DeletedBy'=>NULL) );
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->first_row('array');
		}else{
			return false;
		}
	}
	/**
	* Function Name - getCompanyPreset()
	* Function Description  -   Get Address
	*/	
	public function getCompanyPresetByID($PresetId = ''){
		$this->db->select("*");
		$this->db->from(TABLE_COMPANY_PRESET.' AS company_preset');		
		$this->db->where( array('company_preset.ID'=>$PresetId,'company_preset.DeletedBy'=>NULL) );
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->first_row('array');
		}else{
			return false;
		}
	}	
	/**
	* Function Name - getCompanyDetail()
	* Function Description  -   Get Company Detail
	*/	
	public function getCompanyDetail($company_id = null){
		$this->db->select("company.ID,company.Name");
		$this->db->from(TABLE_COMPANY.' AS company');		
		$whereSearch = "company.DeletedBy is NULL and company.ID = '".$company_id."'";
		$this->db->where($whereSearch);	
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	
	/**
	* Function Name - getCompanyPaymentSettinInfo()
	* Function Description  -   Get Company Detail
	*/	
	public function getCompanyPaymentSettinInfo($company_id = null){
		$this->db->select("company.ID,company.Name,payment_settings.CommissionOnProfit,payment_settings.CommissionOnGross,payment_settings.ManagementFee,payment_settings.OverheadCosts,payment_settings.DrawOnClientPayments,payment_settings.DrawOnContractAmount,payment_settings.FlatCommOnProfit,payment_settings.FlatCommOnGross,payment_settings.FlatManagementFee,payment_settings.FlatOverheadCosts,payment_settings.FlatDrawOnClientPayments,payment_settings.FlatDrawOnContractAmount
		");
		$this->db->from(TABLE_COMPANY.' AS company');	
		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS payment_settings', ' company.PaymentSettingsID = payment_settings.ID and payment_settings.DeletedBy is NULL', 'inner');				
		$whereSearch = "company.DeletedBy is NULL and company.ID = '".$company_id."'";
		$this->db->where($whereSearch);	
		$query = $this->db->get();		
		if( $query->num_rows() > 0 ){
			return $query->first_row('array');
		}else{
			return false;
		}
	}

	/**
	* Function Name - searchCompany()
	* Function Description  -   Get All Company Details With Searching 
	*/	
	public function searchCompany($postData,$offset = '',$num = ''){
		$this->db->select("company.ID as CompanyID,company.Name,");
		$this->db->from(TABLE_COMPANY.' AS company');
		$whereSearch = "company.DeletedBy is NULL ";
		if(isset($postData['name']) && $postData['name']!="") {
			 $whereSearch.= " and company.Name like '".$postData['name']."%'";
		}
		$this->db->where($whereSearch);
		//$this->db->where( array('company.DeletedBy'=>NULL) );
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
	* Function Name - getPrivileges()
	* Function Description  -   Get Company Privileges according to user Role
	*/	
	public function getPrivileges($UserRoleID = '' ){
		$UserPermission = array ();
		$privileges = $this->db->query('SELECT Module FROM '.TABLE_COMPANY_PRIVILEDGE.' Where FIND_IN_SET("'.$UserRoleID.'", RoleID)');
		$count = $privileges->num_rows() ;
		if($count > 0){ 
			$privileges = $privileges->result_array();
			foreach($privileges as $privilege){
				$UserPermission[] = $privilege['Module'];
			}
		}
		return $UserPermission;	

	}
	/**
	* Function Name - getCompanyPreset()
	* Function Description  -   Get Company Preset
	*/
	public function getCompanyPreset($companyId = '', $order_by = ''){
			$this->db->select("*");
			$this->db->from(TABLE_COMPANY_PRESET.' AS preset');
			$this->db->where( array('preset.CompanyID'=>$companyId,'preset.DeletedBy'=>NULL) );
			if( $order_by != NULL ){
				$this->db->order_by($order_by[0],$order_by[1]);
			}
			$query = $this->db->get();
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
	public function getCompanyKeys($ownerID = ''){
			$this->db->select("company_key.*,user.*,profile.*,company_key.ID as KeyID,company_key.ID as CompanyKeyID,profile.UserId as BusinessCardUserID,company.Name as CompanyName");
			$this->db->from(TABLE_COMPANY_KEY.' AS company_key');
			$this->db->join(TABLE_USER.' AS user', ' user.ID = company_key.IssuedTo and company_key.DeletedBy is NULL', 'left');
            $this->db->join(TABLE_COMPANY_USER.' AS company_user', ' user.ID = company_user.UserID and company_key.DeletedBy is NULL', 'left');	
			 $this->db->join(TABLE_COMPANY.' AS company', ' company.ID = company_key.CompanyID and company_key.DeletedBy is NULL', 'left');	
			$this->db->join(TABLE_PROFILE.' AS profile', ' profile.UserID = user.id ', 'left');			
			$this->db->where( array('company_key.KeyOwner'=>$ownerID,'company_key.DeletedBy'=>NULL) );
			$this->db->group_by('company_key.ID'); 	
			$query = $this->db->get();
			//echo $this->db->last_query();die;
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
	}
	
	/**
	* Function Name - getCompanyKeyInfo()
	* Function Description  -   company key information
	*/
	public function getCompanyKeyInfo($companyID = '' , $userID = ''){



			$this->db->select("company_key.ID,company_key.KeyOwner,company_key.CompanyID,company_key.IssuedBy,company_key.IssuedTo,company_user.UserID");
			$this->db->from(TABLE_COMPANY_KEY.' AS company_key');
			$this->db->join(TABLE_COMPANY_USER.' AS company_user', ' company_user.ID = company_key.IssuedBy and company_key.DeletedBy is NULL', 'left');	
			$this->db->where( array('company_key.IssuedTo'=>$userID,'company_key.DeletedBy'=>NULL) );
			//$this->db->where_in('company_key.CompanyID',$companyID);
			$this->db->where_in('company_key.CompanyID', [$companyID]);
			$query = $this->db->get();
			//echo $this->db->last_query();die;
			if( $query->num_rows() > 0 ){
				return $query->first_row('array');
				
			}else{
				return false;
			}
	}
	

	/**
	* Function Name - getCompanyKeyInfoData()
	* Function Description  -   company key information
	*/
	public function getCompanyKeyInfoData($companyID = '' , $userID = ''){

          

			$this->db->select("company_key.ID,company_key.KeyOwner,company_key.CompanyID,company_key.IssuedBy,company_key.IssuedTo,company_user.UserID");
			$this->db->from(TABLE_COMPANY_KEY.' AS company_key');
			$this->db->join(TABLE_COMPANY_USER.' AS company_user', ' company_user.ID = company_key.IssuedBy and company_key.DeletedBy is NULL', 'left');	
			$this->db->where( array('company_key.IssuedTo'=>$userID,'company_key.DeletedBy'=>NULL) );
			$this->db->where_in('company_key.CompanyID',$companyID);
			$query = $this->db->get();
			 //echo $this->db->last_query();die;
			if( $query->num_rows() > 0 ){
				return $query->first_row('array');
				
			}else{
				return false;
			}
	}
	

	/**
	* Function Name - keyInfoByID()
	* Function Description  -   Key Information BY Key ID
	*/
	public function keyInfoByID($keyID = '' ){
			$this->db->select("company_key.ID,company_key.KeyOwner,company_key.CompanyID,company_key.IssuedBy,company_key.IssuedTo,company_user.UserID");
			$this->db->from(TABLE_COMPANY_KEY.' AS company_key');
			$this->db->join(TABLE_COMPANY_USER.' AS company_user', ' company_user.ID = company_key.IssuedBy and company_key.DeletedBy is NULL', 'left');		
			$this->db->where( array('company_key.ID'=>$keyID,'company_key.DeletedBy'=>NULL) );
			$query = $this->db->get();
			if( $query->num_rows() > 0 ){
				return $query->first_row('array');
			}else{
				return false;
			}
	}
	/**
	* Function Name - paymentSettingsInfo()
	* Function Description  -  paymentSettingsInfo
	*/
	public function paymentSettingsInfo($paymentSettingID = '' ){
			$this->db->select("*");
			$this->db->from(TABLE_PAYMENT_SETTINGS.' AS payment_settings');				
			$this->db->where( array('payment_settings.ID'=>$paymentSettingID,'payment_settings.DeletedBy'=>NULL) );
			$query = $this->db->get();
			if( $query->num_rows() > 0 ){
				return $query->first_row('array');
			}else{
				return false;
			}
	}

		
## End Extend    
}
