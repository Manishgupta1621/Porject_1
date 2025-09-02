<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
class VendorModel extends CI_Model {
	function MyModel(){
		parent::__construct();
	}
	/**
	* Function Name - getVendors()
	* Function Description  -   Get All Vendors Details
	*/	
	public function getVendors($offset = '',$num = '', $order_by = '',$postData = null, $by_company_id=null){

		//print_r($this->session->userdata('UserCompaniesIds')); die;

		$this->db->select("vendor.ID as VendorID,
								vendor_role.Name as VendorRoleName,
								vendor.Name,vendor.EmailAddress,vendor.Note,vendor.EntityID,address.AddressLine1,
								address.AddressLine2,vendor.NickName,
								address.City,
								address.State,
								address.AddressType,
								address.Zip,
								phonenumber.CountryCode,
								phonenumber.AreaCode,
								phonenumber.Number,
								phonenumber.PhoneType
								");

		$this->db->from(TABLE_VENDOR.' AS vendor');
		$this->db->join(TABLE_VENDOR_ADDRESS.' AS vendoraddress', 'vendoraddress.VendorID = vendor.ID', 'left');
		$this->db->join(TABLE_VENDOR_ROLE.' AS vendor_role', 'vendor_role.ID = vendor.VendorRoleID', 'left');
		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = vendoraddress.AddressID', 'left');
		$this->db->join(TABLE_VENDOR_PHONE.' AS vendorphone', 'vendorphone.VendorID = vendor.ID and vendorphone.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = vendorphone.PhoneNumberID and phonenumber.DeletedBy is NULL', 'left');	
		
		if($by_company_id !=''&& $this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR)
		{
			
			
		$whereSearch.= "vendor.CompanyID IN (".$by_company_id.")";	
		}
		elseif($by_company_id !=''){
		$whereSearch.= "vendor.CompanyID IN (".$by_company_id.")";	
		}else
		{
			$whereSearch.= "vendor.DeletedBy is NULL and vendor.CompanyID = '".$this->session->userdata('CompanyID')."'";	
		}

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true && $by_company_id =='' ){
			$whereSearch.= " and vendor.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
			/*$whereSearch.= " and vendor.CompanyID IN(select CompanyID from ".TABLE_COMPANY_USER." where UserID ='".$this->session->userdata('user_id')."')";*/
		}	

		if(isset($postData['vendorname']) && $postData['vendorname']!="") {	
			$postData['name'] =  $postData['vendorname'];
		}
		
		if(isset($postData['name']) && $postData['name']!="") {	
			$whereSearch.= " and vendor.Name like '%".cleanStr($postData['name'])."%'";
		}elseif(isset($postData['vendor_name']) && $postData['vendor_name']!="") {	
			$whereSearch.= " and vendor.Name like '%".cleanStr($postData['vendor_name'])."%'";
		}
		if(isset($postData['keyword']) && $postData['keyword']!="") {
			$whereSearch.= " and  vendor.Name like  '%".$postData['keyword']."%'";
		}
		if(isset($postData['nickname']) && $postData['nickname']!="") {	
			$whereSearch.= " and vendor.NickName like '%".cleanStr($postData['nickname'])."%'";
		}elseif(isset($postData['vendor_nick_name']) && $postData['vendor_nick_name']!="") {	
			$whereSearch.= " and vendor.NickName like '%".cleanStr($postData['vendor_nick_name'])."%'";
		}
		if(isset($postData['vendor_email']) && $postData['vendor_email']!="") {
			 $whereSearch.= " and vendor.EmailAddress like '".$postData['vendor_email']."%'";
		}
		
		if(isset($postData['address']) && $postData['address']!="") {
			$whereSearch.=  " and address.AddressLine1 like '%".$postData['address']."%'";
		}elseif(isset($postData['vendor_address']) && $postData['vendor_address']!="") {
			$whereSearch.=  " and address.AddressLine1 like '%".$postData['vendor_address']."%'";
		}
		if(isset($postData['area_code']) && $postData['area_code']!="") {	
			$whereSearch.= " and phonenumber.AreaCode like '%".$postData['area_code']."'";	
		}
		if(isset($postData['phone_number']) && $postData['phone_number']!="") {
			$whereSearch.=  " and phonenumber.Number like '%".$postData['phone_number']."'";	
		}elseif(isset($postData['vendor_phone_number']) && $postData['vendor_phone_number']!="") {
			$whereSearch.=  " and CONCAT(phonenumber.AreaCode,'-',phonenumber.Number) like '%".str_replace(array('(',')'),array('',''),$postData['vendor_phone_number'])."'";	
		}
		if(isset($postData['state']) && $postData['state']!="") {	
			$whereSearch.=  " and address.State like '%".$postData['state']."%'";		
		}elseif(isset($postData['vendor_state']) && $postData['vendor_state']!="") {	
			$whereSearch.=  " and address.State like '%".$postData['vendor_state']."%'";		
		}
		if(isset($postData['city']) && $postData['city']!="") {
			$whereSearch.= " and address.city like '%".$postData['city']."%'";	
		}elseif(isset($postData['vendor_city']) && $postData['vendor_city']!="") {
			$whereSearch.= " and address.city like '%".$postData['vendor_city']."%'";	
		}
		if(isset($postData['zip']) && $postData['zip']!="") {
			$whereSearch.=  " and address.zip like '%".$postData['zip']."%'";		
		}elseif(isset($postData['vendor_zipcode']) && $postData['vendor_zipcode']!="") {
			$whereSearch.=  " and address.zip like '%".$postData['vendor_zipcode']."%'";		
		}
		if(isset($postData['notes']) && $postData['notes']!="") {
			$whereSearch.=  " and vendor.Note like '%".$postData['notes']."%'";
		}
		if(isset($postData['vendor_role_id']) && $postData['vendor_role_id']!="") {
			$whereSearch.=  " and vendor.VendorRoleID = '".$postData['vendor_role_id']."'";
		}
		if(isset($postData['vendor']) && $postData['vendor']!="") {
			$whereSearch.= " and vendor.ID = '".cleanStr($postData['vendor'])."'";	
		}
		$this->db->where($whereSearch);		
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}	

		$this->db->group_by('vendor.ID');
		if($num != NULL || $offset != NULL)
		{
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();

		// echo $this->db->last_query().'<br>';die; //test
		
		if($by_company_id !='')
		{
			return count($query->result_array());
		}
		else
		{
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;

			}
		}
	}
	/**
	* Function Name - getVendorsDetail()
	* Function Description  -   Get All Vendors Details
	*/	
	public function getVendorsDetail($order_by = '',$userid = null){
		$this->db->select("vendor.ID as VendorID,
								vendor.Name,vendor.EmailAddress,vendor.Note,address.ID as addressID,
								address.AddressLine1,address.AddressLine2,vendor.VendorRoleID,address.City,
								address.State,vendor.NickName,address.AddressType,address.Zip,phonenumber.ID as phoneID,
								phonenumber.CountryCode,phonenumber.AreaCode,phonenumber.Number,phonenumber.PhoneType");
		$this->db->from(TABLE_VENDOR.' AS vendor');
		$this->db->join(TABLE_VENDOR_ADDRESS.' AS vendoraddress', 'vendoraddress.VendorID = vendor.ID', 'left');
		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = vendoraddress.AddressID', 'left');
		$this->db->join(TABLE_VENDOR_PHONE.' AS vendorphone', 'vendorphone.VendorID = vendor.ID', 'left');
		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = vendorphone.PhoneNumberID', 'left');		
		$this->db->where( array('vendor.ID'=>$userid) );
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
	* Function Name - getVendorsPhoneDetail()
	* Function Description  -   Get All Vendors Phone Details
	*/	
	public function getVendorsPhoneDetail($order_by = '',$userid = null){
		$this->db->select("vendor.ID as VendorID,phonenumber.ID as phoneID,phonenumber.CountryCode,
								phonenumber.AreaCode,
								phonenumber.Name,
								phonenumber.Number,
								phonenumber.PhoneType");

		$this->db->from(TABLE_VENDOR.' AS vendor');
		$this->db->join(TABLE_VENDOR_PHONE.' AS vendorphone', 'vendorphone.VendorID = vendor.ID', 'left');
		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = vendorphone.PhoneNumberID', 'left');
		$whereSearch = "phonenumber.DeletedAt is NULL AND vendor.ID = '".$userid."' ";
		$this->db->where($whereSearch);
		//$this->db->where( array('vendor.ID'=>$userid) );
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

	 public function checkUniqueIdForUpdate($table, $where = array()){
		 $this->db->select('*');
		 $this->db->where($where);
		 $query = $this->db->get($table); 
		 if($query->num_rows() > 0 ){ 
			 return true;
		 }else{
			 return false;
		 }

	}    

	##Check Records already Exists or not
	public function checkRecord($table, $where = array())
	{ 
		$this->db->select('*');	
		$this->db->where($where);
		$query = $this->db->get($table);
		if($query->num_rows() > 0 ){ 
			return TRUE ;
		}else{ 
			return FALSE ;
		}
	}	

	/**
	* Function Name - getVendorsPhoneData()
	* Function Description  -   Get All Vendors Phone data
	*/	

	public function getVendorsPhoneData($order_by = '',$userid = null){
		$this->db->select("vendor.ID as VendorID,phonenumber.*,vendorphone.PhoneNumberID");
		$this->db->from(TABLE_VENDOR.' AS vendor');
		$this->db->join(TABLE_VENDOR_PHONE.' AS vendorphone', 'vendorphone.VendorID = vendor.ID', 'left');
		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = vendorphone.PhoneNumberID ', 'left');
		$whereSearch = "phonenumber.DeletedAt is NULL AND vendor.ID = '".$userid."' ";
		$this->db->where($whereSearch);
		//$this->db->where( array('vendor.ID'=>$userid) );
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
	* Function Name - getVendorRole()
	* Function Description  -   Get All Vendor Role
	*/	
	public function getVendorRole(){
		$this->db->select("*");
		$this->db->from(TABLE_VENDOR_ROLE.' AS vendor_role');
		$this->db->order_by('ID','asc');
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}

	}
	/**
	* Function Name - searchVendor()
	* Function Description  -   Get All Vendor Details With Searching 
	*/	
	public function searchVendor($postData,$offset = '',$num = ''){
		$this->db->select("vendor.ID as VendorID,vendor.Name,vendor.NickName,vendor.EmailAddress");
		$this->db->from(TABLE_VENDOR.' AS vendor');
		$whereSearch = "vendor.DeletedBy is NULL ";			
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			$whereSearch.= " and vendor.CompanyID = '".$this->session->userdata('CompanyID')."'";
		}
		if(isset($postData['name']) && $postData['name']!="") {
			 $whereSearch.= " and vendor.Name like '".$postData['name']."%'";
		}
		if(isset($postData['NickName']) && $postData['NickName']!="") {
			 $whereSearch.= " and vendor.NickName like '".$postData['NickName']."%'";
		}
		if(isset($postData['NickName']) && $postData['NickName']!="") {
			 $whereSearch.= " and vendor.NickName like '".$postData['NickName']."%'";
		}
		if(isset($postData['EmailAddress']) && $postData['EmailAddress']!="") {
			 $whereSearch.= " and vendor.EmailAddress like '".$postData['EmailAddress']."%'";
		}
		$this->db->where($whereSearch);
		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}
		$this->db->group_by('vendor.ID'); 
		if($num != NULL || $offset != NULL)
		{
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}
	
	public function isVendorUnique(){
			$name 	  = 	$this->input->post('name');
			$vendorid = $this->input->post('vendorid');
			if($vendorid !=''){
				$where = "name = '".$name."' AND id not in ($vendorid) and CompanyID = '".$this->session->userdata('CompanyID')."'";
			}else{
				$where = "`name` = '".$name."' and CompanyID = '".$this->session->userdata('CompanyID')."'";
			}		
			$this->db->select('*');
			$this->db->where($where); 
			$query = $this->db->get(TABLE_VENDOR);		
		if($query->num_rows() > 0 )		{ 
			echo  'true' ;			
		}else{ 		
			echo  'false' ;
		}		
	}
	
	public function isVendorUniqueByCompany($name = '', $id = ''){
			if($id != '') {
				$where = "`Name` = '".$name."' and CompanyID = '".$this->session->userdata('CompanyID')."' and ID != ".$id;
			} else {
				$where = "`Name` = '".$name."' and CompanyID = '".$this->session->userdata('CompanyID')."'";
			}
			$this->db->select('*');
			$this->db->where($where); 
			$query = $this->db->get(TABLE_VENDOR);	
  	
			if($query->num_rows() > 0 )		{ 
				return true ;			
			}else{ 		
				return false  ;
			}		
	}
	
	
	/**
	* Function Name - getPhoneDataByClientID()
	* Function Description  -   Get CLient Phone data
	*/	

	public function getPhoneDataByVendorID($vednor_id = null){
		$this->db->select("
							
							phonenumber.ID as phoneID,
							phonenumber.ID as PhoneNumberID,
							phonenumber.Number,
							phonenumber.CountryCode,
							phonenumber.AreaCode,
							phonenumber.PhoneType,
							vendor_phone.PhoneNumberID,
							");
		$this->db->from(TABLE_VENDOR_PHONE.' AS vendor_phone');	
	
		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = vendor_phone.PhoneNumberID and phonenumber.DeletedBy is NULL', 'left');
		
		$whereSearch = "vendor_phone.DeletedAt is NULL ";
		$this->db->where($whereSearch);
		$this->db->where( array('vendor_phone.VendorID'=>$vednor_id) );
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
	* Function Name - getvendorCount()
	* Function Description  -   Get Total Vendor Count according to CompanyID
	*/
	public function getvendorCount($CompanyID=''){
		$this->db->select("*",FALSE);
		$this->db->from(TABLE_VENDOR.' AS vendor');
		$whereSearch = "vendor.DeletedBy is NULL";
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			$whereSearch.= " and vendor.CompanyID = '".$CompanyID."'";
		}
		$this->db->where($whereSearch);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->num_rows();
		}else{
			return false;
		}
	}

## End Extend    

}
