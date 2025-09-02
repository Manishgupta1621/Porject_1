<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class PeopleModel extends CI_Model {

	function MyModel(){

		parent::__construct();

	}

	/**

	* Function Name - searchPeople()

	* Function Description  -   Get All People Details With Searching 

	*/	

	

	public function searchPeople($postData,$offset = '',$num = ''){

		$this->db->select("person.ID as PersonID,

							person.FirstName,

							person.LastName,

							person.EmailAddress

							");

		$this->db->from(TABLE_PERSON.' AS person');

		$whereSearch = "person.DeletedBy is NULL ";	

		if(isset($postData['first_name']) && $postData['first_name']!="") {

			 $whereSearch.= " and person.FirstName like '%".$postData['first_name']."%'";

		}

		if(isset($postData['last_name']) && $postData['last_name']!="") {

			$whereSearch.= " and person.LastName like '%".$postData['last_name']."%'";

		}

		if(isset($postData['email']) && $postData['email']!="") {

			$whereSearch.= " and person.EmailAddress like '%".$postData['email']."%'";

		}

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){

			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";

		}

		$this->db->where($whereSearch);	

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('person.ID');

		if($num != NULL || $offset != NULL){

			$this->db->limit($num, $offset);		}

		$query = $this->db->get();

		

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

/**

	* Function Name - getPeoples()

	* Function Description  -   Get All People Details With Searching and Sorting

	*/		



	public function getPeoples($offset = '',$num = '', $order_by = '',$postData = null,$get_reps_by_comp_ids=''){

		

		$this->db->select("person.ID as PersonID,

							person.FirstName,

							person.LastName,

							person.EmailAddress,

							person.EntityID,

							person.DateOfHire,

							person.PaymentSettingsID,

							person.Note,

							person.IsInstaller,

							person.SocialSecurityNumber,

							

							insuranceadjuster.ID as insuranceadjusterID,

							company_role.Name as company_role,	

							salesperson.ID as salespersonID,														

							paymentsettings.CommissionOnProfit,

							paymentsettings.CommissionOnGross,

							paymentsettings.ManagementFee,

							paymentsettings.OverheadCosts,

							paymentsettings.DrawOnClientPayments,

							paymentsettings.DrawOnContractAmount,

							address.AddressLine1,

							address.State,

							address.City,

							address.Zip,

							address.AddressType,							

							phonenumber.AreaCode,

							phonenumber.Number,

							person.Note,

							company_user.PersonID as CompanyUserPersonID,

							GROUP_CONCAT(DISTINCT company_role.Label SEPARATOR ',') as AssignedCompanyRole,

							manager_relationship.ManagerID,

							company_key.ID as CompanyKeyID,

							company_key.IssuedTo as IssuedTo,

							address.ID as addressid,

							phonenumber.ID as phonenumberid

							",false);

		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID and person_role.DeletedBy IS NULL', 'left');

		$this->db->join(TABLE_COMPANY_ROLE.' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');		

		$this->db->join(TABLE_COMPANY_USER.' AS company_user', 'company_user.PersonID = person.ID ', 'left');

		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'salesperson.PersonID = person.ID', 'left');	

		$this->db->join(TABLE_MANAGER_RELATIONSHIP.' AS manager_relationship', 'manager_relationship.EmployeeID = salesperson.PersonID', 'left');

		$this->db->join(TABLE_PERSON.' AS manager_person', 'manager_person.ID = manager_relationship.ManagerID', 'left');

		$this->db->join(TABLE_PAYMENT_SETTINGS.' as paymentsettings', 'salesperson.PaymentSettingsID = paymentsettings.ID', 'left');

		$this->db->join(TABLE_PERSON_ADDRESS .' as  personaddress', 'personaddress.PersonID = person.ID', 'left');

		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = personaddress.AddressID', 'left');

		$this->db->join(TABLE_INSURANCE_ADJUSTER.' as insuranceadjuster', 'insuranceadjuster.PersonID = person.ID and insuranceadjuster.DeletedBy is NULL', 'left');

		$this->db->join(TABLE_PERSON_PHONE.' as personphone', 'personphone.PersonID = person.ID and personphone.DeletedBy is NULL', 'left');

		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = personphone.PhoneID and phonenumber.DeletedBy is NULL', 'left');

		$this->db->join(TABLE_COMPANY_KEY.' AS company_key', 'company_key.PersonID = person.ID', 'left');

		/* $this->db->from(TABLE_PERSON.' AS person1');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role1', "person_role1.PersonID = person1.ID and  person_role.CompanyRoleID !='".COMPANY_ROLE_MANAGER."'", 'left'); */

		

		$whereSearch = "person.ID is not NULL ";	

		

		

		

		if(isset($postData['people_type_hidden_salesperson']) && $postData['people_type_hidden_salesperson']=="0") {

			//$whereSearch.= " and salesperson.ID IS  NULL ";

			$whereSearch.= " and person_role.CompanyRoleID !='".COMPANY_ROLE_SALEPERSON."'";	

		}

		if(isset($postData['keyword']) && $postData['keyword']!="") {



			$whereSearch.= " and  person.FirstName like  '%".$postData['keyword']."%'";



		}

		if(isset($postData['people_type_hidden_salesmanager']) && $postData['people_type_hidden_salesmanager']=="0") {

			$whereSearch.= " and person_role.CompanyRoleID !='".COMPANY_ROLE_MANAGER."'";	

		}



		if(isset($postData['people_type_hidden_subcontractor']) && $postData['people_type_hidden_subcontractor']=="0") {

			//$whereSearch.= " and subcontractor.ID IS  NULL ";	

			$whereSearch.= " and person_role.CompanyRoleID !='".COMPANY_ROLE_SUBCONTRACTOR."'";	

		}

		if(isset($postData['people_type_hidden_generalmanager']) && $postData['people_type_hidden_generalmanager']=="0") {

			//$whereSearch.= " and subcontractor.ID IS  NULL ";	

			$whereSearch.= " and person_role.CompanyRoleID !='".COMPANY_ROLE_GENERAL_MANAGER."'";	

		}

		if(isset($postData['people_type_hidden_accountant']) && $postData['people_type_hidden_accountant']=="0") {

			//$whereSearch.= " and subcontractor.ID IS  NULL ";	

			$whereSearch.= " and person_role.CompanyRoleID !='".COMPANY_ROLE_ACCOUNTANT."'";	

		}

		if(isset($postData['people_type_hidden_insuranceadjuster']) && $postData['people_type_hidden_insuranceadjuster']=="0") {

			//$whereSearch.= " and subcontractor.ID IS  NULL ";	

			$whereSearch.= " and person_role.CompanyRoleID !='".COMPANY_ROLE_INSURANCEADJUSTER."'";	

		}

		if(isset($postData['people_type_hidden_owner']) && $postData['people_type_hidden_owner']=="0") {

			//$whereSearch.= " and subcontractor.ID IS  NULL ";	

			$whereSearch.= " and person_role.CompanyRoleID !='".COMPANY_ROLE_OWNER."'";	

		}

		



		if(isset($postData['first_name']) && $postData['first_name']!="") {

			$whereSearch.= " and person.FirstName like '%".$postData['first_name']."%'";



		}





		if(isset($postData['people_type']) && $postData['people_type']!="") {

				if($postData['people_type'] == COMPANY_ROLE_SALEPERSON) {

						$whereSearch.= " and person_role.CompanyRoleID ='".COMPANY_ROLE_SALEPERSON."'";	

				}

				if($postData['people_type'] == COMPANY_ROLE_MANAGER) {

							$whereSearch.= " and person_role.CompanyRoleID ='".COMPANY_ROLE_MANAGER."'";	

				}

				if($postData['people_type'] == COMPANY_ROLE_SUBCONTRACTOR) {

						$whereSearch.= " and person_role.CompanyRoleID !='".COMPANY_ROLE_SUBCONTRACTOR."'";	

				}

		}

		if(isset($postData['insurance_adjuster']) && $postData['insurance_adjuster']!=""&& $postData['insurance_adjuster']=="on") {

			$whereSearch.= " and person_role.CompanyRoleID ='".COMPANY_ROLE_INSURANCEADJUSTER."'";			



		}

		if(isset($postData['last_name']) && $postData['last_name']!="") {

			$whereSearch.= " and person.LastName like '%".$postData['last_name']."%'";

		}



		if(isset($postData['address']) && $postData['address']!="") {

			$whereSearch.=  " and address.AddressLine1 like '%".$postData['address']."%'";



		}

		if(isset($postData['driver_lic']) && $postData['driver_lic']!="") {

			$whereSearch.= " and person.DriverLicenseNumber like '%".$postData['driver_lic']."%'";



		}

		if(isset($postData['social_sec']) && $postData['social_sec']!="") {

			$whereSearch.= " and person.SocialSecurityNumber like '%".$postData['social_sec']."%'";

		}

		if(isset($postData['phone_number']) && $postData['phone_number']!="") {



			$whereSearch.=  " and phonenumber.Number like '%".$postData['phone_number']."%'";



		}



		if(isset($postData['state']) && $postData['state']!="") {

			$whereSearch.=  " and address.State like '%".$postData['state']."%'";

		}

		if(isset($postData['city']) && $postData['city']!="") {

			$whereSearch.= " and address.City like '%".$postData['city']."%'";

		}

		if(isset($postData['zip']) && $postData['zip']!="") {

			$whereSearch.=  " and address.Zip like '%".$postData['zip']."%'";



		}	

		if(isset($postData['notes']) && $postData['notes']!="") {

			$whereSearch.=  " and person.Note like '%".$postData['notes']."%'";		



		}

		

		if(isset($postData['SSpeople_name']) && $postData['SSpeople_name']!="") {

			$whereSearch.= " and concat(person.FirstName,' ',person.LastName) like '%".$postData['SSpeople_name']."%'";



		}

		if(isset($postData['SSpeople_email']) && $postData['SSpeople_email']!="") {

			$whereSearch.= " and person.EmailAddress = '".$postData['SSpeople_email']."'";



		}

		

		if(isset($postData['SSpeople_phone_number']) && $postData['SSpeople_phone_number']!="") {

			$whereSearch.=  "and concat('(',phonenumber.AreaCode,')','-',phonenumber.Number)  like '%".$postData['SSpeople_phone_number']."%'";

		}

		//pr($postData['SSpeople_type']);

		$peopletype_search = '';

		$peopletype_couse = '';

		if(isset($postData['SSpeople_type']) && !empty($postData['SSpeople_type'])) {

			

			foreach($postData['SSpeople_type'] as $peopleTypeId){

				$peopletype_search.= $peopletype_couse." person_role.CompanyRoleID ='".$peopleTypeId."'";

				$peopletype_couse = ' or ';	

			

			}

			

		}

		

		if(!empty($peopletype_search) && $peopletype_search!=''){

		$whereSearch.= " and ( $peopletype_search ) ";

		}

		

		//echo $whereSearch;die();

		

		if($get_reps_by_comp_ids !='')

		{

			$whereSearch.= " and person.CompanyID IN (".$get_reps_by_comp_ids.")";

		}

		else

		{

	

			if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){

			

				 //$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";

				 $whereSearch.= " and person.DeletedBy is NULL and person.CompanyID = '".$this->session->userdata('CompanyID')."'";

				 

			}

		}

		

		$this->db->where($whereSearch);

		

		// if( $order_by != NULL ){

			// $this->db->order_by($order_by[0],$order_by[1]);

		// }

		$this->db->group_by('person.ID'); 

		if($num != NULL || $offset != NULL)

		{

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		

		//echo $this->db->last_query().'<br>';//die;

		

		if( $query->num_rows() > 0 ){

				$handshakePeople=$this->getHanshakePeople($get_reps_by_comp_ids);

				$peopleResult=$query->result_array();

				$finalPeopleResult=$peopleResult;

				if(!empty($handshakePeople)){

					foreach($handshakePeople as $handshake){

						$data['PersonID']=$handshake['PersonID'];

						$data['FirstName']=$handshake['FirstName'];

						$data['LastName']=$handshake['LastName'];

						$data['EmailAddress']=$handshake['EmailAddress'];

						$data['EntityID']=$handshake['EntityID'];

						$data['insuranceadjusterID']='';

						$data['company_role']=$handshake['company_role'];

						$data['salespersonID']='';

						$data['CommissionOnProfit']='';

						$data['CommissionOnGross']='';

						$data['ManagementFee']='';

						$data['OverheadCosts']='';

						$data['DrawOnClientPayments']='';

						$data['DrawOnContractAmount']='';

						$data['AddressLine1']=$data['AddressLine1'];

						$data['State']=$data['State'];

						$data['City']=$data['City'];

						$data['Zip']=$data['Zip'];

						$data['AddressType']=$data['AddressType'];

						$data['AreaCode']=$data['AreaCode'];

						$data['Number']=$data['Number'];

						$data['Note']=$data['Note'];

						$data['CompanyUserPersonID']='';

						$data['AssignedCompanyRole']='';

						$data['ManagerID']='';

						$finalPeopleResult[]=$data;

					}

				}

					

						return $finalPeopleResult;

					

			}else{

				return false;

			}

		

		

		

	}

	

	//getHanshakePeople

	function getHanshakePeople($get_reps_by_comp_ids=''){

	

		if($get_reps_by_comp_ids!=''){

		$companysql = " AND person.CompanyID IN (".$get_reps_by_comp_ids.") ";

		}else{

		$companysql = " AND person.CompanyID = '".$this->session->userdata('CompanyID')."' ";

		}

		

		$query =$this->db->query("SELECT `person`.`FirstName`, `person`.`LastName`,`person`.`EmailAddress`,`person`.`EntityID`,`person`.`Note`,`user`.`UserEmail`, `friend`.`ID` as FriendID,company_user.PersonID,company_role.Name as company_role,address.AddressLine1, address.State, address.City, address.Zip, address.AddressType,phonenumber.AreaCode, phonenumber.Number FROM (`friends` as friend) INNER JOIN `user` AS user ON `user`.`ID` = `friend`.`ToUserID` INNER JOIN `profile` AS profile ON `profile`.`UserID` = `user`.`ID` INNER JOIN `company_user` AS company_user ON `company_user`.`UserID` = `profile`.`UserID` INNER JOIN `company_role` AS company_role ON `company_role`.`ID` = `user`.`UserRoleID` INNER JOIN `person` AS person ON `person`.`ID` = `company_user`.`PersonID` LEFT JOIN `person_address` as personaddress ON `personaddress`.`PersonID` = `person`.`ID` LEFT JOIN `address` AS address ON `address`.`ID` = `personaddress`.`AddressID` LEFT JOIN `person_phone` as personphone ON `personphone`.`PersonID` = `person`.`ID` and personphone.DeletedBy is NULL LEFT JOIN `phone_number` AS phonenumber ON `phonenumber`.`ID` = `personphone`.`PhoneID` and phonenumber.DeletedBy is NULL WHERE `friend`.`DeletedBy` is NULL and user.DeletedBy is NULL and friend.Status = '1' and (friend.ToUserID = '255' or friend.FromUserID = '255') ".$companysql);

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	/**



	* Function Name - updaterecord()

	* Function Description  -   Update Vendor Details

	*/	



public function updaterecord($table,$columns,$where)

	{

			$this->db->where($where);

			$result = $this->db->update($table, $columns);

	}		







	/**

	* Function Name - updaterecord()

	* Function Description  -   Save Vendor Details

	*/		







public function save($table, $columns = array(),$where = NULL, $id = NULL)

	{		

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



public function getRecords($table, $where = NULL,$order_by=NULL, $num = NULL, $offset = NULL, $search = NULL)



	{ 

		$this->db->select('*');

		if($where != NULL )

		{

		 	$this->db->where($where);

		}

		if( $search != NULL )

		{

			$this->db->like( $search[0], $search[1]);  

 		}



		if($num != NULL || $offset != NULL)

		{

			$this->db->limit($num, $offset);

		}



		if($order_by)

		{

		   $this->db->order_by($order_by[0], $order_by[1]);

		}	

		else

		{

		   //$this->db->order_by('Id', 'DESC');

		}

		



		$query = $this->db->get($table); 

		//print_r($this->db->last_query()); die;	



		if($query->num_rows() > 0 )

		{ 

			return $query->result_array();

		}else{ 

			return false;

		}



	}



	

// get a single record



public function getRecord($table, $where = NULL,$order_by=NULL, $num = NULL, $offset = NULL, $search = NULL)



	{ 

		$this->db->select('*');

		if($where != NULL )

		{

		 	$this->db->where($where);

		}

		if( $search != NULL )

		{

			$this->db->like( $search[0], $search[1]);  

 		}

		if($num != NULL || $offset != NULL)

		{

			$this->db->limit($num, $offset);

		}



		if($order_by)

		{

		   $this->db->order_by($order_by[0], $order_by[1]);

		}

		else

		{

		   //$this->db->order_by('Id', 'DESC');

		}

		

		$query = $this->db->get($table); 

		

		if($query->num_rows() > 0 )

		{ 

			return $query->row();

		}else{ 



			return false;



		}

	}



	// Delete Records



	public function deleteRecord($table, $where = array())



	{

		$this->db->where($where);

		$res = $this->db->delete($table);



		if($res)

			return TRUE;

		else

			return FALSE;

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

		if($query->num_rows() > 0 )

		{ 

			return TRUE ;

		}else{

			return FALSE ;

		}



	}	 



	/**

	* Function Name - getPeoplesDetail()

	* Function Description  -   Get People Details

	*/	



	public function getPeoplesDetail($order_by = '',$userid = null){

		

		$this->db->select("person.ID as PersonID,

							person.FirstName,

							person.LastName,

							person.CompanyID,

							person.EmailAddress,						

							person.EntityID,

							person.DateOfHire,

							person.PaymentSettingsID,

							person.Note,

							person.IsInstaller,

							person.SocialSecurityNumber,							

							person.DriverLicenseNumber,

							paymentsettings.CommissionOnProfit,

							paymentsettings.CommissionOnGross,

							paymentsettings.ManagementFee,

							paymentsettings.OverheadCosts,

							paymentsettings.DrawOnClientPayments,	

							paymentsettings.DrawOnContractAmount,

							address.ID as addressID,

							address.AddressLine1,

							address.AddressLine2,

							address.State,

							address.City,

							address.Zip,

							address.AddressType,

							person_role.CompanyRoleID,

							phonenumber.ID as phoneID,

							phonenumber.Number,

							phonenumber.CountryCode,

							phonenumber.AreaCode,

							phonenumber.PhoneType,

							person.Note,

							insuranceadjuster.ID as insuranceadjusterID,

							insuranceadjuster.InsuranceCompanyID,

							company_key.ID as CompanyKeyID

							");



		$this->db->from(TABLE_PERSON.' as person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'left');

		$this->db->join(TABLE_COMPANY_ROLE.' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');		

		

		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'salesperson.PersonID = person.ID', 'left');

		

		$this->db->join(TABLE_INSURANCE_ADJUSTER.' as insuranceadjuster', 'insuranceadjuster.PersonID = person.ID and insuranceadjuster.DeletedBy is NULL', 'left');

		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS paymentsettings', 'salesperson.PaymentSettingsID = paymentsettings.ID or person.PaymentSettingsID = paymentsettings.ID ', 'left');

		

		$this->db->join(TABLE_PERSON_ADDRESS. ' AS personaddress', 'personaddress.PersonID = person.ID', 'left');

		$this->db->join(TABLE_ADDRESS.' AS address','address.ID = personaddress.AddressID', 'left');

		$this->db->join(TABLE_PERSON_PHONE.' AS personphone', 'personphone.PersonID = person.ID', 'left');

		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = personphone.PhoneID', 'left');

		$this->db->join(TABLE_COMPANY_KEY.' AS company_key', 'company_key.PersonID = person.ID', 'left');

		

        $this->db->where( array('person.ID'=>$userid) );

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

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

	* Function Name - getPaymentSettingData()

	* Function Description  -   Get getPaymentSettingData Details of People

	*/	



	public function getPaymentSettingData($order_by = '',$personID = null){



		$this->db->select("	paymentsettings.ID");

		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'salesperson.PersonID = person.ID', 'left');

		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS paymentsettings', 'salesperson.PaymentSettingsID = paymentsettings.ID or person.PaymentSettingsID = paymentsettings.ID ', 'left');

        $this->db->where( array('person.ID'=>$personID) );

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

	* Function Name - getSalePersonPaymentSetting()

	* Function Description  -   Get getPaymentSettingData Details of People



	*/	



	public function getSalePersonPaymentSetting($salesPersonId = null){



		$this->db->select("	paymentsettings.ID,

							person.FirstName,

							person.LastName,

							CONCAT(person.FirstName, ' ', person.LastName) AS SalePersonName,

							paymentsettings.CommissionOnProfit,

							paymentsettings.CommissionOnGross,

							paymentsettings.ManagementFee,

							paymentsettings.OverheadCosts,

							paymentsettings.DrawOnClientPayments,

							paymentsettings.DrawOnContractAmount,							paymentsettings.FlatCommOnProfit,paymentsettings.FlatCommOnGross,paymentsettings.FlatManagementFee,paymentsettings.FlatOverheadCosts,paymentsettings.FlatDrawOnClientPayments,paymentsettings.FlatDrawOnContractAmount

							

							",false);



		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID and CompanyRoleID = 1', 'left');

		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS paymentsettings', 'person_role.PaymentSettingID = paymentsettings.ID', 'left');

        $this->db->where( array('person.ID'=>$salesPersonId) );

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getSalePersonPaymentSetting()

	* Function Description  -   Get getPaymentSettingData Details of People



	*/	



	public function getassignManager($salesPersonId = null){



		$this->db->select("CONCAT(person.FirstName, ' ', person.LastName) AS PersonName",false);



		$this->db->from(TABLE_MANAGER_RELATIONSHIP.' AS manager_reletionship');

		$this->db->join(TABLE_PERSON.' AS person', 'manager_reletionship.ManagerID = person.ID and RoleID = '.COMPANY_ROLE_SALEPERSON.'', 'inner');

        $this->db->where( array('manager_reletionship.EmployeeID'=>$salesPersonId) );

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	}



	/**

	* Function Name - getSubContractor()

	* Function Description  -   Get All SubContractor

	*/	



	public function getSubContractor(){

		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,person.EntityID ");

		$this->db->from(TABLE_PERSON.' AS person');

		

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'left');		

		$whereSearch = "person.DeletedBy is NULL ";

		$whereSearch.= " and person_role.PersonID = '".COMPANY_ROLE_SUBCONTRACTOR."' ";

		$this->db->where($whereSearch);

		$this->db->order_by('person.FirstName','asc');

		$this->db->group_by('person.ID'); 

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}



	/**

	* Function Name - getAllPeople()

	* Function Description  -   Get All SubContractor

	*/	



	public function getAllPeople(){



		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,person.EntityID ");

		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');

		//$this->db->join('subcontractor', 'subcontractor.PeopleID = People.ID', 'left');

		$whereSearch = "person.DeletedBy is NULL and person.FirstName!='' and person.LastName!='' ";

		//$whereSearch.= " and subcontractor.ID IS NOT NULL ";

		$this->db->where($whereSearch);

		$this->db->order_by('person.FirstName','asc');

		$this->db->group_by('person.ID'); 

		$query = $this->db->get();		

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}



	}



	



	/**

	* Function Name - getClients()

	* Function Description  -   Get All Clients

	*/	



	public function getClients(){

		$this->db->select("client.ID as ClientID,client.FirstName,client.EntityID ");

		$this->db->from(TABLE_CLIENT.' AS client');

		$whereSearch = "client.DeletedBy is NULL ";

		$this->db->where($whereSearch);	

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->result_array();



		}else{

			return false;



		}



	}



	

	/**

	* Function Name - getAllVendorList()

	* Function Description  -   Get All SubContractor

	*/	



	public function getAllSalePersonList(){

		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,person.EntityID ");

		$this->db->from(TABLE_PERSON.' AS person');

		

		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'salesperson.PersonID = person.ID', 'inner');

		$whereSearch = "person.DeletedBy is NULL ";	

		//$whereSearch.= " and subcontractor.ID IS NOT NULL ";



		$this->db->where($whereSearch);

		$this->db->order_by('person.FirstName','asc');	

		$this->db->group_by('person.ID'); 

		$query = $this->db->get();	



		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;



		}



	}





	/**

	* Function Name - getPeoplesPhoneData()

	* Function Description  -   Get People Phone data

	*/	



	public function getPeoplesPhoneData($order_by = '',$userid = null){

		$this->db->select("person.ID as PersonID,

							

							phonenumber.ID as phoneID,

							phonenumber.Number,

							phonenumber.CountryCode,

							phonenumber.AreaCode,

							phonenumber.PhoneType,

							personphone.PhoneID,

							");



		$this->db->from(TABLE_PERSON.' AS person');		

		$this->db->join(TABLE_PERSON_PHONE.' AS personphone', 'personphone.PersonID = person.ID', 'left');

		$this->db->join(TABLE_PHONE_NUMBER.' as phonenumber', 'phonenumber.ID = personphone.PhoneID', 'inner');

		$whereSearch = "phonenumber.DeletedAt is NULL ";

		$this->db->where($whereSearch);

		$this->db->where( array('person.ID'=>$userid) );

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);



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

	* Function Name - getPhoneDataByPersonID()

	* Function Description  -   Get Person Phone data

	*/	



	public function getPhoneDataByPersonID($person_id = null){

		$this->db->select("

							

							phonenumber.ID as phoneID,

							phonenumber.ID as PhoneNumberID,

							phonenumber.Number,

							phonenumber.CountryCode,

							phonenumber.AreaCode,

							phonenumber.PhoneType,

							person_phone.PhoneID,

							");

		$this->db->from(TABLE_PERSON_PHONE.' AS person_phone');	

	

		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = person_phone.PhoneID and phonenumber.DeletedBy is NULL', 'left');

		

		$whereSearch = "phonenumber.DeletedAt is NULL ";

		$this->db->where($whereSearch);

		$this->db->where( array('person_phone.PersonID'=>$person_id) );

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

	* Function Name - getPersonRole()

	* Function Description  -   Get Person Role By Person ID

	*/

	

	public function getPersonRole($person_id = ''){

		$this->db->select("payment_settings.CommissionOnProfit,payment_settings.CommissionOnGross,payment_settings.ManagementFee,payment_settings.OverheadCosts,payment_settings.DrawOnClientPayments,payment_settings.DrawOnContractAmount,person_role.CompanyRoleID,person_role.PaymentSettingID,

		company_role.Label as CompanyRoleLabel,payment_settings.FlatCommOnProfit,payment_settings.FlatCommOnGross,payment_settings.FlatManagementFee,payment_settings.FlatOverheadCosts,payment_settings.FlatDrawOnClientPayments,payment_settings.FlatDrawOnContractAmount");

		$this->db->from(TABLE_PERSON_ROLE.' AS person_role');	

		$this->db->join(TABLE_COMPANY_ROLE.' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');

		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS payment_settings', 'payment_settings.ID = person_role.PaymentSettingID and payment_settings.DeletedBy is NULL', 'left');

		$this->db->where( array('person_role.PersonID'=>$person_id,'person_role.DeletedBy'=>NULL) );

		$this->db->order_by('person_role.CompanyRoleID','asc');

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->result_array();



		}else{

			return false;



		}

		

		

	}

	

	/**

	* Function Name - getCompanyRole()

	* Function Description  -   Get Person Role By Person ID

	*/

	

	public function getCompanyRole($person_id = '',$company_role_id = ''){

		

		$this->db->select("payment_settings.CommissionOnProfit,payment_settings.CommissionOnGross,payment_settings.ManagementFee,payment_settings.OverheadCosts,payment_settings.DrawOnClientPayments,payment_settings.DrawOnContractAmount,person_role.CompanyRoleID,person_role.PaymentSettingID,company_role.Label as CompanyRoleLabel");

		$this->db->from(TABLE_PERSON_ROLE.' AS person_role');	

		$this->db->join(TABLE_COMPANY_ROLE.' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');

		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS payment_settings', 'payment_settings.ID = person_role.PaymentSettingID and payment_settings.DeletedBy is NULL', 'left');

		$this->db->where( array('person_role.PersonID'=>$person_id,'person_role.CompanyRoleID'=>$company_role_id) );

		$query = $this->db->get();
	    //echo $this->db->last_query();
		if( $query->num_rows() > 0 ){

			return $query->first_row('array');



		}else{

			return false;



		}

		

		

	}

	

	/**

	* Function Name - getSalePesonByPersonId()

	* Function Description  -   Get Sale Person By Person ID

	*/

	

	public function getSalePesonByPersonId($person_id = ''){

		

		$this->db->select("ID,PersonID");

		$this->db->from(TABLE_SALESPERSON.' AS sales_person');

		$this->db->where( array('sales_person.PersonID'=>$person_id) );

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');



		}else{

			return false;



		}

		

		

	}

	

	/**

	* Function Name - getInsAdjustorByPersonId()

	* Function Description  -   Get Insurance Adjustor By Person ID

	*/

	

	public function getInsAdjustorByPersonId($person_id = ''){

		

		$this->db->select("ID,PersonID");

		$this->db->from(TABLE_INSURANCE_ADJUSTER.' AS insurance_adjustor');

		$this->db->where( array('insurance_adjustor.PersonID'=>$person_id) );

		$query = $this->db->get();
         
		if( $query->num_rows() > 0 ){

			return $query->first_row('array');



		}else{

			return false;



		}

		

		

	}

	

	public function update_person_role($table,$columns,$where){

		

		$this->db->where($where);

		$result = $this->db->update($table, $columns);

		

	}



## End Extend    



}

