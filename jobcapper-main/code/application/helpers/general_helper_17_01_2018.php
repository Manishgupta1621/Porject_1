<?php 
	/**
	* Function Name - do_magic_quotes_gpc()
	* Function Description  - check magic quotes
	*/	
	function do_magic_quotes_gpc(&$ar) {
			$ci = get_instance();
			if (!is_array($ar)) return false;
			while (list($key, $value) = each($ar)) {
				if (is_array($value)) {
					do_magic_quotes_gpc($value);
				} else {
					if (!get_magic_quotes_gpc()) {
						$ar[$key] =  htmlentities($ci->db->escape_str( stripslashes($value)));
					}else {
						$ar[$key] =  htmlentities($ci->db->escape_str($value));
					}
				}
			}		
		}
	/**
	* Function Name - do_magic()
	* Function Description  - check magic quotes
	*/	
  function do_magic() {
    if (!get_magic_quotes_gpc()) {
 		do_magic_quotes_gpc($_GET);
		do_magic_quotes_gpc($_POST);
		do_magic_quotes_gpc($_COOKIE);
	}	
  }
	/**
	* Function Name - getClientId()
	* Function Description  - Get Client Id
	*/

	  function getClientId() {
		return '1';
	  }
	/**
	* Function Name - getDefaultCustomerId()
	* Function Description  - Get Customer Id
	*/
	  function getDefaultCustomerId() {
		return '1';
	  }
    /**
	* Function Name - getInsuranceCompanyID()
	* Function Description  - Get Insurece Compnay Id
	*/		
	  function getInsuranceCompanyID() {
		return '1';
	  }
	/**
	* Function Name - getCountryCode()
	* Function Description  - Get Country Code
	*/	
	function getCountryCode() {
		return '01';
	  }
	  
	/**
	* Function Name - checkFriendList()
	* Function Description  - Check Friend List
	*/	
	  
   function checkFriendList($ToUserId = '0' ,$FromUserId = '0' ){
		$ci = get_instance();  
		$checkFriendSql = "SELECT * FROM ".TABLE_FRIENDS." WHERE (FromUserId='".$FromUserId."' OR ToUserId='".$FromUserId."') AND (FromUserId='".$ToUserId."' OR ToUserId='".$ToUserId."') and DeletedBy is NULL";
		$checkFriend =  $ci->db->query($checkFriendSql);
		//echo $ci->db->last_query();
		return	$checkFriend->first_row('array');
		//$client_query->first_row('array')
	}
	
	/**
	* Function Name - getjobinfoByJobBaseID()
	* Function Description  - get job info By JobBaseID
	*/	
	  
   function getjobinfoByJobBaseID($JobBaseID = '' ){
		$ci = get_instance();  
		$checkJobBase = "SELECT * FROM ".TABLE_JOB." WHERE JobBaseID = '".$JobBaseID."'";
		$checkJobBaseInfo =  $ci->db->query($checkJobBase);
		
		return	$checkJobBaseInfo->first_row('array');
		
	}
	
	
	
	/**
	* Function Name - getjobinfoByJobBaseID()
	* Function Description  - get job info By JobBaseID
	*/	
	  
   function getjobinfoByJoID($JobID = '' ){
		$ci = get_instance();  
		$checkJob = "SELECT * FROM ".TABLE_JOB." WHERE ID = '".$JobID."'";
		$checkJobInfo =  $ci->db->query($checkJob);
		return	$checkJobInfo->first_row('array');
		
	}
	
	/**
	* Function Name - getJobInformation()
	* Function Description  - get job info By job id
	*/	
	  
   function getJobInformation($JobID = '' ){
		$ci = get_instance();  
		$checkJob = "SELECT job.JobNumber,job.JobPreset,job.ClientID, job.JobBaseID,
		CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,job_status.Name as JobStatusName
		FROM ".TABLE_JOB." as job
		inner join ".TABLE_CLIENT."  as  client on job.ClientID = client.ID
		inner join ".TABLE_JOB_BASE."  as  job_base on job_base.ID = job.JobBaseID
		inner join ".TABLE_JOB_STATUS."  as  job_status on job.JobStatus_ID = job_status.ID			
		WHERE job.ID = '".$JobID."'";
		$checkJobInfo =  $ci->db->query($checkJob);
		return	$checkJobInfo->first_row('array');
		
	}
	
	/**
	* Function Name - getJobNoteInformation()
	* Function Description  - get job notes By notes id
	*/	
	  
   function getJobNoteInformation($note_id = '' ){
		$ci = get_instance();  
		$checkJob = "SELECT job.JobNumber,job.JobPreset,job.ClientID, job.JobBaseID,
		CONCAT(client.FirstName, ' ', client.LastName) AS ClientName
		FROM ".TABLE_JOB_NOTE." as job_note
		inner join ".TABLE_JOB."  as  job on job.ID = job_note.JobID
		inner join ".TABLE_CLIENT."  as  client on job.ClientID = client.ID
		inner join ".TABLE_JOB_BASE."  as  job_base on job_base.ID = job.JobBaseID		
		WHERE job_note.ID = '".$note_id."'";
		$checkJobInfo =  $ci->db->query($checkJob);
		//echo  $ci->db->last_query();
		return	$checkJobInfo->first_row('array');
		
	}
	/**
	* Function Name - getJobDocumentInformation()
	* Function Description  - get job documents By notes id
	*/	
	  
   function getJobDocumentInformation($document_id = '' ){
		$ci = get_instance();  
		$checkJob = "SELECT job.JobNumber,job.JobPreset,job.ClientID, job.JobBaseID,
		CONCAT(client.FirstName, ' ', client.LastName) AS ClientName
		FROM ".TABLE_JOB_DOCUMENT." as job_document
		inner join ".TABLE_JOB."  as  job on job.ID = job_document.JobID
		inner join ".TABLE_CLIENT."  as  client on job.ClientID = client.ID
		inner join ".TABLE_JOB_BASE."  as  job_base on job_base.ID = job.JobBaseID		
		WHERE job_document.ID = '".$document_id."'";
		$checkJobInfo =  $ci->db->query($checkJob);
		//echo  $ci->db->last_query();
		return	$checkJobInfo->first_row('array');
		
	}
	/**
	* Function Name - getJobInformation()
	* Function Description  - get job info By job id
	*/	
	  
   function getAssignPersonJob($JobID = '' ){
		$ci = get_instance();  
		$checkJobAssign = "SELECT count(ID) as TotalAssign
		FROM ".TABLE_JOB_ASSIGNMENT." as job_assignment
		WHERE job_assignment.JobID = '".$JobID."'";
		$checkJobAssignInfo =  $ci->db->query($checkJobAssign);
		return	$checkJobAssignInfo->first_row('array');
		
	}
	
	/**
	* Function Name - getJobInformation()
	* Function Description  - get job info By job id
	*/	
	  
   function getAssignSalesPersonJob($JobID = '' ){
		$ci = get_instance();  
		$checkJobAssign = "SELECT count(ID) as TotalAssign
		FROM ".TABLE_JOB_ASSIGNMENT." as job_assignment
		WHERE job_assignment.JobID = '".$JobID."' and RoleID = '".COMPANY_ROLE_SALEPERSON."'";
		$checkJobAssignInfo =  $ci->db->query($checkJobAssign);
		return	$checkJobAssignInfo->first_row('array');
		
	}
	
	/**
	* Function Name - getClientPaymentInformation()
	* Function Description  - get payment info By payment id
	*/	
	  
   function getClientPaymentInformation($payment_id = '' ){
		$ci = get_instance();  
		
		 $checkpayment = "SELECT job.JobNumber,job.JobPreset,job.ClientID, job.JobBaseID,
		CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,CONCAT('$', '', payment.Amount) as Amount
		FROM ".TABLE_PAYMENT." as payment
		inner join ".TABLE_CLIENT."  as  client on client.EntityID = payment.EntityID
		inner join ".TABLE_JOB_BASE."  as  job_base on job_base.EntityID = payment.JobBaseEntityID	
		inner join ".TABLE_JOB."  as  job on job.JobBaseID = job_base.ID	
		WHERE payment.ID = '".$payment_id."'";
		$checkPaymentInfo =  $ci->db->query($checkpayment);
		//echo $ci->db->last_query();
		return	$checkPaymentInfo->first_row('array');		
	}
	
	/**
	* Function Name - getUserInformation()
	* Function Description  - get user information by user id 
	*/	

	function getUserInformation($user_id = ''){
		$ci = get_instance();
		$checkuser = "SELECT user.Username FROM ".TABLE_USER." as user WHERE user.ID = '".$user_id."'";
		$checkUserInfo =  $ci->db->query($checkuser);
		return	$checkUserInfo->first_row('array');	
	}	
	/**
	* Function Name - getPaymentInformation()
	* Function Description  - get payment info By payment id
	*/	
	  
   function getPaymentInformation($payment_id = '' ){
		$ci = get_instance(); 
		 $checkpayment = "SELECT job.JobNumber,job.JobPreset,job.ClientID, job.JobBaseID,
		CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,CONCAT('$', '', payment.Amount) as Amount
		FROM ".TABLE_PAYMENT." as payment
		inner join ".TABLE_JOB_BASE."  as  job_base on job_base.EntityID = payment.JobBaseEntityID	
		inner join ".TABLE_JOB."  as  job on job.JobBaseID = job_base.ID	
		inner join ".TABLE_CLIENT."  as  client on client.ID = job.ClientID
		WHERE payment.ID = '".$payment_id."'";
		$checkPaymentInfo =  $ci->db->query($checkpayment);
		//echo $ci->db->last_query();
		return	$checkPaymentInfo->first_row('array');		
	}

	/**
	* Function Name - getPaymentInformation()
	* Function Description  - get payment info By payment id
	*/	
	  
   function getMaterialPaymentInformation($payment_id = '' ){
		$ci = get_instance(); 
		 $checkpayment = "SELECT job.JobNumber,job.JobPreset,job.ClientID, job.JobBaseID,
		CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,vendor.Name,vendor.ID as VendorID,CONCAT('$', '', payment.Amount) as Amount
		FROM ".TABLE_PAYMENT." as payment
		inner join ".TABLE_JOB_BASE."  as  job_base on job_base.EntityID = payment.JobBaseEntityID	
		inner join ".TABLE_JOB."  as  job on job.JobBaseID = job_base.ID	
		inner join ".TABLE_CLIENT."  as  client on client.ID = job.ClientID
		inner join ".TABLE_VENDOR."  as  vendor on vendor.EntityID = payment.EntityID
		WHERE payment.ID = '".$payment_id."'";
		$checkPaymentInfo =  $ci->db->query($checkpayment);
		//echo $ci->db->last_query();
		return	$checkPaymentInfo->first_row('array');		
	}
	
	/**
	* Function Name - getPaymentInformation()
	* Function Description  - get payment info By payment id
	*/	
	  
   function getPersonPaymentInformation($payment_id = '' ){
		$ci = get_instance(); 
		 $checkpayment = "SELECT job.JobNumber,job.JobPreset,job.ClientID, job.JobBaseID,
		CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,CONCAT(person.FirstName, ' ', person.LastName) AS PersonName,person.ID as PersonID,CONCAT('$', '', payment.Amount) as Amount
		FROM ".TABLE_PAYMENT." as payment
		inner join ".TABLE_JOB_BASE."  as  job_base on job_base.EntityID = payment.JobBaseEntityID	
		inner join ".TABLE_JOB."  as  job on job.JobBaseID = job_base.ID	
		inner join ".TABLE_CLIENT."  as  client on client.ID = job.ClientID
		inner join ".TABLE_PERSON."  as  person on person.EntityID = payment.EntityID
		WHERE payment.ID = '".$payment_id."'";
		$checkPaymentInfo =  $ci->db->query($checkpayment);
		//echo $ci->db->last_query();
		return	$checkPaymentInfo->first_row('array');		
	}
	
	
	/**
	* Function Name - getVendorInformation()
	* Function Description  - get Vendor Information
	*/	
	  
   function getVendorInformation($vendor_id = '' ){
		$ci = get_instance();  
		
		 $checkvendor = "SELECT 
		vendor.Name AS VendorName,
		vendor.ID as VendorID
		FROM ".TABLE_VENDOR." as vendor
	
		
		WHERE vendor.ID = '".$vendor_id."'";
		$checkvendorInfo =  $ci->db->query($checkvendor);
		//echo $ci->db->last_query();
		return	$checkvendorInfo->first_row('array');		
	}
	/**
	* Function Name - getClientInformation()
	* Function Description  - get Client Information
	*/	
	  
   function getClientInformation($client_id = '' ){
		$ci = get_instance();  
		
		 $checkClient = "SELECT 
			CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,
		client.ID as ClientID
		FROM ".TABLE_CLIENT." as client
		WHERE client.ID = '".$client_id."'";
		$checkClientInfo =  $ci->db->query($checkClient);
		//echo $ci->db->last_query();
		return	$checkClientInfo->first_row('array');		
	}
	/**
	* Function Name - getPersonInformation()
	* Function Description  - get Person Information
	*/	
	  
   function getPersonInformation($person_id = '' ){
		$ci = get_instance();
		 $checkPerson = "SELECT 
			CONCAT(person.FirstName, ' ', person.LastName) AS PersonName,
		person.ID as PersonID
		FROM ".TABLE_PERSON." as person
		WHERE person.ID = '".$person_id."'";
		$checkPersonInfo =  $ci->db->query($checkPerson);
		//echo $ci->db->last_query();
		return	$checkPersonInfo->first_row('array');		
	}
	/**
	* Function Name - getUserProfileInfo()
	* Function Description  - getUserProfileInfo
	*/	
	  
   function getUserProfileInfo($userID = '' ){
		$ci = get_instance();  
		$checkUserquery = "select profile.FirstName,user.UserEmail,profile.LastName,user.Username,user_image.Filepath from ".DBNAME . "." . TABLE_USER." as user 
left join ".DBNAME . "." . TABLE_PROFILE." as profile on profile.UserID = user.ID 
left join ".DBNAME . "." . TABLE_USER_IMAGE."  AS user_image on profile.ProfileImage = user_image.ID 
where user.ID = '".$userID."' and user.DeletedBy IS NULL";
		$checkUserInfo =  $ci->db->query($checkUserquery);
	
		return	$checkUserInfo->first_row('array');
		
	}
	
	/**
	* Function Name - getUserProfileInfo()
	* Function Description  - getUserProfileInfo
	*/	
	  
   function getNotficationList($userID = '' ){
		$ci = get_instance();  
		 $checkFriendQuery = "SELECT *
                   FROM ".DBNAME . "." . TABLE_FRIENDS." AS friend 
				   left join ".DBNAME . "." . TABLE_USER." AS user  on user.ID = friend.FromUserID
				   where friend.ToUserID = '".$userID."'   and friend.DeletedBy is NULL and friend.Status = '0'"; 
	$pendingFriendList =  $ci->db->query($checkFriendQuery);

		return	$pendingFriendList->result_array();
		
	}
	
	
	
	/**
	* Function Name - LeadState()
	* Function Description  - LeadState
	*/
	
	function LeadState(){
		$ci = get_instance();  
		 $checkFriendQuery = "SELECT ID,State_Name,State_Code
                   FROM ".DBNAMELEAD.".leads_states"; 
	$pendingFriendList =  $ci->db->query($checkFriendQuery);

	$states =	$pendingFriendList->result_array();
	$statehtml = '';
	$selected = '';
	$selected_id = 0;
	$default_selected_id = 0;
	//$defaultstate = file_get_contents('http://freegeoip.net/json/');
	
	$defaultstate = file_get_contents('http://api.ipinfodb.com/v3/ip-city/?key=92ea252a0b28da0fcf2529f4de0c43df08c836e33ebe5557daa962b75cabc352&ip='.$_SERVER["REMOTE_ADDR"]);
	$statearr = explode(';',$defaultstate);
	
	/* echo $_SERVER["REMOTE_ADDR"];
	die(); */
	
	$defaultstatecode = 'TX';
	//pr($statedata); die();
	foreach($states as $state){
		if($state["State_Name"]==$statearr[5]){
			$defaultstatecode = $state["State_Code"];
			
		}
	}
	
	if(isset($_GET['state']) && $_GET['state']!=''){
		$defaultstatecode = $_GET['state'];
	}
	
	foreach($states as $state){
		$selected = '';
		/* if($selected_id > 0 && $state["ID"] == $selected_id){
			$selected = 'selected="selected"';	
		} */ 
		 if($defaultstatecode == $state["State_Code"]){
			$selected = 'selected="selected"';	
		}
		$statehtml .= '<option '.$selected.' value="'.$state["State_Code"].'" data-state_code="'.$state["State_Code"].'"> '.$state["State_Code"] . '</option>';
		
	}
	
	echo $statehtml;	
		
}
	
  function AllTrades(){
				$ci = get_instance();  
				$sql = "select * from (SELECT `pc`.`Parent`, `t`.`Label` as Label, `t`.`Name` FROM (".DBNAME.'.'.TABLE_PROFILE_CATEGORIES ." AS pc) INNER JOIN ".DBNAME.".trade AS t ON `pc`.`Trade_ID` = `t`.`ID` WHERE `pc`.`Parent` != 0 UNION SELECT '100' as Parent, `tt`.`Label` as Label, `tt`.`Name` FROM (".DBNAMELEAD.".trade AS tt) ) as unionTable";
				$query = $ci->db->query($sql);
				
				$profileCategoriesData = $query->result_array();
				$trade='';
				$profileCategoriesDataNew=array();
					foreach ($profileCategoriesData as $val) {
						
						$profileCategoriesDataNew[$val['Label']] = $val; 
						
					}
					foreach ($profileCategoriesDataNew as $val) {
						$selected='';
						 if ($_GET['profile_skill']==$val['Name']){
							 
							$selected = 'selected="selected"';
							 
						 }
						 
						$trade.='<option value="'.$val['Name'].'"  '.$selected.' >'.$val['Name'].'</option>';
						
						
					}
				return $trade;
				
				
				
				//print_r($profileCategoriesData);
				
		
	
}
	
	
/* 	function Leadcity(){
		$cityhtml = '';
			$ci = get_instance();  
			$checkFriendQuery = "SELECT ID,City_Name,City_State_Code,City_Zip
			FROM ".DBNAMELEAD.".leads_cities where City_State_Code ='TX'"; 
			$pendingFriendList =  $ci->db->query($checkFriendQuery);

			$cities =	$pendingFriendList->result_array();
			

			foreach($cities as $city){

			$selected='';
			if($_GET['city']==$city['City_Name']){
				
				$selected = 'selected="selected"';
			}
			$cityhtml .= '<option '.$selected.' value="'.$city["City_Name"].'"> '.$city["City_Name"] . '</option>';

			}

			echo $cityhtml;	

	} */
	
	
  	/**
	* Function Name - getRecentActivity()
	* Function Description  - check magic quotes
	*/	
  function getRecentActivity($jobBaseEntityId = null) {
	   $ci = get_instance();  
		$payment_query = $ci->db->query("select client.FirstName as ClientName, vendor.Name as VendorName,
										person.FirstName as PersonName,payment.Amount,payment.Direction,
										person.EntityID as PersonEntity,client.EntityID as ClientEntiryID,
										vendor.EntityID as VendorEntityID from ".TABLE_PAYMENT." as payment
										LEFT JOIN ".TABLE_PERSON." AS person  ON person.EntityID = payment.EntityID
										LEFT JOIN ".TABLE_VENDOR." AS vendor  ON vendor.EntityID = payment.EntityID
										LEFT JOIN ".TABLE_CLIENT." AS client  ON client.EntityID = payment.EntityID
		where JobBaseEntityID = '".$jobBaseEntityId."' and payment.DeletedBy is null");
		$payment = $payment_query->result_array();
		$recentReceivedAmount = '';
		$recentPaidAmount = '';
		$activity = '0';
		if(isset($payment) && $payment!="" ) {			
			foreach($payment as $record) {				
				if($record['Direction'] == 'Received'){
						$activity  = $record['Direction'] ." ". $record['ClientName'];
				}else {
						if($record['PersonName']!=""){
							$activity   = $record['Direction'] . " ". $record['PersonName'];
						}elseif($record['VendorName']!=""){
							$activity   = $record['Direction'] . " ". $record['VendorName'];
						}
				}
			}
		} 
		return $activity; 
  }
	/**
	* Function Name - getClientJobID()
	* Function Description  - check magic quotes
	*/	
	function getClientJobID($job_id = null) {
	   $ci = get_instance();   
		$client_query = $ci->db->query("select CONCAT(client.FirstName, ' ', client.LastName) AS ClientName from ".TABLE_JOB_BASE." as job_base
		LEFT JOIN ".TABLE_JOB." AS job  ON job.JobBaseID = job_base.ID
										LEFT JOIN ".TABLE_CLIENT." AS client  ON client.ID = job.ClientID
		where job_base.ID = '".$job_id."' and client.DeletedBy is null");
		$client = $client_query->first_row('array');
		
		//echo $ci->db->last_query();die;
		$name = '';
		if(isset($client) && $client!="" ) {
			$name = $client['ClientName'];	
		} 
		return $name; 
	}
  
  /**
	* Function Name - cleanStr()
	* Function Description  - Clean Input Box
	*/	
	function cleanStr($str){
		$ci = get_instance();
	  if($str!=""){
		  $str = $ci->db->escape_str($str);
	  }
	  return $str;
	}
	/**
	* Function Name - pr()
	* Function Description  - Print Array
	*/	
	function pr($array){
		echo "<pre>";
		print_r($array);
		echo "</pre>";
	}
	/**
	* Function Name - check_privileges()
	* Function Description  -check privileges
	*/	
	
	function check_privileges($permission) {
		$permission = strtolower($permission);
		$ci = get_instance();    
		$return_value = false;
		$ci->session->userdata('UserRoleID');   
		if($ci->session->userdata('UserRoleID') != USER_ROLE_ADMINISTRATOR && $ci->session->userdata('UserRoleID') !=USER_ROLE_CONTENT_ADMIN ) {
	
			/* if(array_key_exists($permission,$ci->session->userdata('user_authorize_permission'))){
				//echo '('.$permission.')';
				if(in_array(1, $ci->session->userdata('user_authorize_permission') ) ){
					
					$return_value = true;
				}
			} */
			if(array_key_exists($permission,$ci->session->userdata('user_authorize_permission'))){
			 $permdata = $ci->session->userdata('user_authorize_permission');
				if($permdata[$permission]){
					$return_value = true;
				}else{
					$return_value = false;
				}
				
			}
		} else {
			$return_value = true;
		}
		return $return_value;
	}



	
	/*function check_privileges($filename) {
		
	   $ci = get_instance(); 
	   //pr($ci->session->userdata);
		 $ci->session->userdata('UserRoleID');   
	  if ( $ci->session->userdata('UserRoleID') != 1 ) {
		$dbquery = $ci->db->query("select ID from  user_role_privileges where ( FIND_IN_SET( '" .$ci->session->userdata('UserRoleID') . "', RoleID) OR FIND_IN_SET( '" .$ci->session->userdata('CategoryID') . "', CategoryRoleID) OR FIND_IN_SET( '" .$ci->session->userdata('user_id') . "', UserID) )  and Module = '" . $filename . "'");
		$return_value = false;
		if ($dbquery->num_rows()>0) {
		  $return_value = true;
		}
	  } else {
		$return_value = true;
	  }
	  return $return_value;
	}
	*/
	/**
	* Function Name - get_privileges()
	* Function Description  -Get privileges
	*/	
	function get_privileges($UserRoleID) {
	   $ci = get_instance();
		$dbquery = $ci->db->query("select Module from  user_role_privileges where FIND_IN_SET( '" .$UserRoleID . "', RoleID)  ");
		$return_value = array();

		if ($dbquery->num_rows()>0) {

		  $return_val = $dbquery->result_array();
		  foreach($return_val as $val){
			  $return_value[] = $val['Module'];
		  }
		}

		return $return_value;
	}


	/**
	* Function Name - get_user_role_permission()
	* Function Description  - Get user Role Permisssion
	*/
	function get_user_role_permission($UserRoleID = '1') {
		$ci = get_instance();
		//$dbquery = $ci->db->query("select Permission from  ".TABLE_USER_ROLE_PERMISSION." where UserRoleID = '".$UserRoleID."' and  DeletedBy IS NULL");
		$dbquery = $ci->db->query("select Permission,Access from  ".TABLE_USER_ROLE_PERMISSION." where UserRoleID = '".$UserRoleID."'");
		$return_value = array();
		if ($dbquery->num_rows()>0) {
			$return_val = $dbquery->result_array();
			foreach($return_val as $key=>$label){
			  $return_value[$label['Permission']] = $label['Access'];
			}
		}
		return $return_value;
	}
	/**
	* Function Name - get_user_key_permission()
	* Function Description  -Get key Permission By Company Key
	*/
	function get_user_key_permission($KeyID = '0') {
		$ci = get_instance();
		$dbquery = $ci->db->query("select Permission from  ".TABLE_KEY_PERMISSION." where KeyID = '".$KeyID."' and  DeletedBy IS NULL");
		$return_value = array();
		if ($dbquery->num_rows()>0) {
		  $return_val = $dbquery->result_array();
		  foreach($return_val as $val){
			  $return_value[] = $val['Permission'];
		  }
		}
		return $return_value;
	}

	/**
	* Function Name - get_company_role_permission()
	* Function Description  -Get Company Role Permission By Role ID
	*/
	function get_company_role_permission($CompanyRoleID = '1',$company_id = '') {
		$ci = get_instance();
		//$dbquery = $ci->db->query("select Permission from  ".TABLE_COMPANY_ROLE_PERMISSION." where CompanyRoleID = '".$CompanyRoleID."' and  DeletedBy IS NULL");
		if($company_id!=""){
			$sqlAnd = 'and CompanyID = '.$company_id;
		}
		
		$dbquery = $ci->db->query("select Permission,Access from  ".TABLE_COMPANY_ROLE_PERMISSION." where CompanyRoleID = '".$CompanyRoleID."' and Access = 1 ".$sqlAnd );
		$return_value = array();
		if ($dbquery->num_rows()>0) {
		  $return_val = $dbquery->result_array();
		  foreach($return_val as $key=>$label){
			  $return_value[$label['Permission']] = $label['Access'];
		  }
		}
		return $return_value;
	}

	/**
	* Function Name - get_company_user_permission()
	* Function Description  -Get Company User Permission 
	*/
	function get_company_user_permission($CompanyUserID = '',$companyRole = '', $userRole = '') {
		$return_value = array();
		
		$ci = get_instance();
		$dbquery = $ci->db->query("select Permission,Access from  ".TABLE_COMPANY_USER_PERMISSION." where CompanyUserID = '".$CompanyUserID."'");
		
		if ($dbquery->num_rows()>0) {
		  $return_val = $dbquery->result_array();
		  foreach($return_val as $key=>$label){
			  $return_value[$label['Permission']] = $label['Access'];
		  }
		  
		}else {
			
			$return_value = array();
			$return_value_company_role = get_company_role_permission($companyRole);
			
			foreach($return_value_company_role as $key=>$label){
			  //$return_value[$key] = $label;
			  
		  }
			//$return_value = array_values($return_value_company_role);
			
		}
	//	echo $ci->db->last_query()."<br>";
		return $return_value;
	}

	/**
	* Function Name - get_default_permission_user()
	* Function Description  -Get default_permission
	*/
	function get_default_permission_user($companyRole = '', $userRole = '') {
			$return_value = array();
			$return_value_user_role = array();
			$return_value_company_role = get_company_role_permission($companyRole);
			//$return_value_user_role = get_user_role_permission($userRole);
			$return_value = array_merge($return_value_company_role,$return_value_user_role);
			$return_value = array_unique($return_value);
			$return_value = array_values($return_value);
		return $return_value;
	}

	/**
	* Function Name - get_company_user_exclude_permission()
	* Function Description  -get company user exclude permission privileges
	*/
	function get_company_user_exclude_permission($CompanyUserID = '') {
		$return_value = array();
		
		$ci = get_instance();
		$dbquery = $ci->db->query("select Permission from  ".TABLE_COMPANY_USER_EXCLUSION." where CompanyUserID = '".$CompanyUserID."' and  DeletedBy IS NULL");
		
		if ($dbquery->num_rows()>0) {
		  $return_val = $dbquery->result_array();
		  foreach($return_val as $val){
			  $return_value[] = $val['Permission'];
		  }
		}
		return $return_value;
	}

	/**
	* Function Name - category_privileges()
	* Function Description  -Get Category privileges
	*/
	function category_privileges($CategoryRoleID) {
	   $ci = get_instance();  
		$dbquery = $ci->db->query("select Module from  user_role_privileges where FIND_IN_SET( '" .$CategoryRoleID . "', CategoryRoleID)  ");
		$return_value = array();
		if ($dbquery->num_rows()>0) {
		  $return_val = $dbquery->result_array();
		  foreach($return_val as $val){
			  $return_value[] = $val['Module'];
		  }
		}
		return $return_value;
	}


	/**
	* Function Name - category_privileges()
	* Function Description  -Get Category privileges
	*/
	function getUserRoleName($UserRoleID = '') {
	   $ci = get_instance();  
		$dbquery = $ci->db->query("select Name from  ".TABLE_USER_ROLE." where ID = '".$UserRoleID."'  ");
	   
		$role_name = '';
		if ($dbquery->num_rows()>0) {
		  $role_name = $dbquery->first_row('array');
		  $role_name = $role_name['Name'];
		  
		}
		return $role_name;
	}

	/**
	* Function Name - user_privileges()
	* Function Description  -Get User privileges
	*/
	function user_privileges($UserID = '' ,$RoleID = '',$CategoryID = '') {	  
		$ci = get_instance();  
		if($RoleID==USER_ROLE_FREE_USER || $RoleID==USER_ROLE_PROFESSIONAL_USER  || $RoleID==USER_ROLE_INFORMATIONAL_USER || $RoleID==USER_ROLE_CONTENT_ADMIN || $RoleID==USER_ROLE_ADMINISTRATOR){
			$dbquery = $ci->db->query("select Module from  user_role_privileges where FIND_IN_SET( '" .$UserID . "', UserID) or  FIND_IN_SET( '" .$RoleID . "', RoleID) ");		
		}elseif($RoleID==USER_ROLE_BUSINESS_USER){
			
			if($CategoryID!="0" && $CategoryID!=""){
				$dbquery = $ci->db->query("select Module from  user_role_privileges where FIND_IN_SET( '" .$UserID . "', UserID) or  FIND_IN_SET( '" .$RoleID . "', RoleID) or FIND_IN_SET( '" .$CategoryID . "', CategoryRoleID)  ");
				
			}else{
				$dbquery = $ci->db->query("select Module from  user_role_privileges where FIND_IN_SET( '" .$UserID . "', UserID) or  FIND_IN_SET( '" .$RoleID . "', RoleID)  ");
			}
					
		}else{		
			$dbquery = $ci->db->query("select Module from  user_role_privileges where FIND_IN_SET( '" .$UserID . "', UserID)  ");
		}
		
		$return_value = array();
		if ($dbquery->num_rows()>0) {
		  $return_val = $dbquery->result_array();
		 // echo $ci->db->last_query();die;
		  foreach($return_val as $val){
			  $return_value[] = $val['Module'];
		  }
		}
		return $return_value;
	}
	
	/*** Function Name - category_privileges()
	** Function Description  -Get Category privileges
	*/
	function company_privileges($CompanyRoleID) {
		$ci = get_instance();  
		$dbquery = $ci->db->query("select Module from  company_privileges where FIND_IN_SET( '" .$CompanyRoleID . "', RoleID)  "); 
		$return_value = array(); 
		if ($dbquery->num_rows()>0) {
			$return_val = $dbquery->result_array();	
			foreach($return_val as $val){	
				$return_value[] = $val['Module'];	
			}  
		}
		return $return_value;
	}
	/**
	* Function Name - getClientAddress()
	* Function Description  -Get Client Addresses
	*/	
	function getClientAddress($clientId =null){
		$ci = get_instance();  
		 $Addressquery = $ci->db->query("select address.AddressLine1,address.AddressLine2,
		 address.AddressType,address.City,address.State,address.Zip from  ".TABLE_CLIENT_ADDRESS."
		 left join ".TABLE_ADDRESS." AS address on ".TABLE_CLIENT_ADDRESS.".AddressID = address.ID  where ClientID ='".$clientId."'");
		  $address_value = '';
		if ($Addressquery->num_rows()>0) {
		  $Address = $Addressquery->result_array();
		  $address_value = '';
		  foreach($Address as $val){
			  if($val['AddressLine1']!=""){
				   $address_value.= $val['AddressLine1'].",";
			  }
			  if($val['AddressLine2']!=""){
				   $address_value.= $val['AddressLine2'].",";
			  }
			  if($val['City']!=""){
				   $address_value.= $val['City'].",";
			  }
			  if($val['State']!=""){
				   $address_value.= $val['State'].",";
			  }
			  if($val['Zip']!=""){
				   $address_value.= $val['Zip'].",";
			  }
			 $address_value= rtrim($address_value,",")."<br>";
		  }
		}
		return $address_value;
	}
	/**
	* Function Name - getClientPhones()
	* Function Description  - Get Client Phones Number
	*/
	function getClientPhones($clientId =null){
		$ci = get_instance();  
		 $Phonequery = $ci->db->query("select phonenumber.Name,phonenumber.CountryCode,
		 phonenumber.AreaCode,phonenumber.PhoneType,phonenumber.Number from  ".TABLE_CLIENT_PHONE."
		 left join ".TABLE_PHONE_NUMBER." AS phonenumber on ".TABLE_CLIENT_PHONE.".PhoneNumberID = phonenumber.ID  where ClientID ='".$clientId."'");	  $phone_value = '';
		if ($Phonequery->num_rows()>0) {
		  $Phones = $Phonequery->result_array();
		  $phone_value = '';
		  foreach($Phones as $val){
			  if($val['Number']!=""){
				   $phone_value.= "(".$val['AreaCode'].")-".$val['Number'].",";
			  }	  
			 $phone_value= rtrim($phone_value,",")."<br>";
		  }
		}
		return $phone_value;
	}

	/**
	* Function Name - getClientAllPhoneNumbers()
	* Function Description  - Get Client Phones Number
	*/

	function getClientAllPhoneNumbers($clientId =null){
		$ci = get_instance();  
		 $Phonequery = $ci->db->query("select phonenumber.Name,phonenumber.CountryCode,
		 phonenumber.AreaCode,phonenumber.PhoneType,phonenumber.Number from  ".TABLE_CLIENT_PHONE."
		 left join ".TABLE_PHONE_NUMBER." AS phonenumber on ".TABLE_CLIENT_PHONE.".PhoneNumberID = phonenumber.ID  where ClientID ='".$clientId."'");
		  $Phones = array();
		if ($Phonequery->num_rows()>0) {
		  $Phones = $Phonequery->result_array();
		  
		}
		return $Phones;
	}
	/**
	* Function Name - getPersonPhoneNumbers()
	* Function Description  - Get Person Phone Number
	*/

	function getPersonPhoneNumbers($SalePersonID =null){
		$ci = get_instance();  
		 $Phonequery = $ci->db->query("select phonenumber.Name,phonenumber.CountryCode,
		 phonenumber.AreaCode,phonenumber.PhoneType,phonenumber.Number from  ".TABLE_PERSON_PHONE."
		 left join ".TABLE_PHONE_NUMBER." AS  phonenumber on ".TABLE_PERSON_PHONE.".PhoneID = phonenumber.ID  where PersonID ='".$SalePersonID."' and ".TABLE_PERSON_PHONE.".DeletedBy is NULL");
		  $Phones = array();
		if ($Phonequery->num_rows()>0) {
		  $Phones = $Phonequery->result_array();
		  
		}
		return $Phones;
	}
	
	
	/**
	* Function Name - getPersonAddress()
	* Function Description  - Get Person Address : 
	* get_instance : this is the universal function Any class that you instantiate within your controller functions can access Code Igniter's native resources simply by using the get_instance() function. This function returns the main Code Igniter object. however, only works within your controllers, your models, or your views. If you would like to use Code Igniter's classes from within your own custom classes you can do so as follows
	* $ci : this is the object for call the query
	* In this function getting the full addresss table fields behalf og personid with joining person 
	* address on person_address.AddressID = address.ID 
	* if getting num rows by num_rows function then returning the array of address data
	*/
	function getPersonAddress($SalePersonID =null){
		$ci = get_instance();  
		 $Addressquery = $ci->db->query("select address.* from  ".TABLE_PERSON_ADDRESS."
		 left join ".TABLE_ADDRESS." AS  address on ".TABLE_PERSON_ADDRESS.".AddressID = address.ID  where PersonID ='".$SalePersonID."' and ".TABLE_PERSON_ADDRESS.".DeletedBy is NULL");
		  $Address = array();
		  
		if ($Addressquery->num_rows()>0) {
		  $Address = $Addressquery->result_array();
		  
		}
		return $Address;
	}
	

	/**
	* Function Name - getInsuranceCompanyPhoneNumbers()
	* Function Description  - Get Insurance Company Phone Number
	* get_instance : this is the universal function Any class that you instantiate within your controller functions can access Code Igniter's native resources simply by using the get_instance() function. This function returns the main Code Igniter object. however, only works within your controllers, your models, or your views. If you would like to use Code Igniter's classes from within your own custom classes you can do so as follows
	* $ci : this is the object for call the query
	* In this function getting the full addresss table fields behalf of insurance adjustor id with joining insurance company phone number table behalf of 
	* address on person_address.AddressID = address.ID 
	* if getting num rows by num_rows function then returning the array of address data
	* 
	*/

	function getInsuranceCompanyPhoneNumbers($insurance_adjustor_id =null){
		$ci = get_instance();  
		 $Phonequery = $ci->db->query("SELECT phonenumber.Name,phonenumber.PhoneType,phonenumber.CountryCode,
		 phonenumber.AreaCode,phonenumber.PhoneType,phonenumber.Number from  ".TABLE_INSURANCE_ADJUSTER." as adjustor
		  inner join ".TABLE_INSURANCE_COMPANY_PHONE_NUMBER." AS  insurance_compamy_phone_number on insurance_compamy_phone_number.InsuranceCompanyID = adjustor.InsuranceCompanyID
		 left join ".TABLE_PHONE_NUMBER." AS  phonenumber on insurance_compamy_phone_number.PhoneID = phonenumber.ID  where adjustor.ID ='".$insurance_adjustor_id."' and insurance_compamy_phone_number.DeletedBy is NULL");

		  $Phones = array();
		if ($Phonequery->num_rows()>0) {
		  $Phones = $Phonequery->result_array();
		  
		}
		return $Phones;
	}
	
	



	/**
	* Function Name - getInsuranceAdjustorPhone()
	* Function Description  -get Insurance Adjustor Phone No
	*/	
	function getInsuranceAdjustorPhone($AdjustorID =null){
		$ci = get_instance();  
		$Phonequery = $ci->db->query("select phonenumber.Name,phonenumber.CountryCode,
		phonenumber.AreaCode,phonenumber.PhoneType,phonenumber.Number
								from  ".TABLE_INSURANCE_ADJUSTER." as insuranceadjuster
								left join ".TABLE_PEOPLE." AS  people on ".TABLE_INSURANCE_ADJUSTER.".PeopleID = people.ID 
								left join ".TABLE_PERSON_PHONE." AS personphone on personphone.PersonID = people.PersonID
								left join ".TABLE_PHONE_NUMBER." AS phonenumber on personphone.PhoneID = phonenumber.ID
		where insuranceadjuster.ID ='".$AdjustorID."'");
		$phone_value = '';
		if ($Phonequery->num_rows()>0) {
			$Phones = $Phonequery->result_array();
			$phone_value = '';
				foreach($Phones as $val){
				if($val['Number']!=""){
					$phone_value.="(".$val['AreaCode'].")-".$val['Number'].",";
				}
				$phone_value = rtrim($phone_value,",")."<br>";
				}
		}
		if(trim($phone_value)=='<br>' || empty($phone_value)){
			$phone_value = 'NA';
		}
		return $phone_value;
	}

	/**
	* Function Name - ismobile()
	* Function Description  -check Browser in mobile/web
	*/	
	function ismobile() {
		$is_mobile = '0';

		if(preg_match('/(android|up.browser|up.link|mmp|symbian|smartphone|midp|wap|phone)/i', strtolower($_SERVER['HTTP_USER_AGENT']))) {
			$is_mobile=1;
		}

		if((strpos(strtolower($_SERVER['HTTP_ACCEPT']),'application/vnd.wap.xhtml+xml')>0) or ((isset($_SERVER['HTTP_X_WAP_PROFILE']) or isset($_SERVER['HTTP_PROFILE'])))) {
			$is_mobile=1;
		}

		$mobile_ua = strtolower(substr($_SERVER['HTTP_USER_AGENT'],0,4));
		$mobile_agents = array('w3c ','acs-','alav','alca','amoi','andr','audi','avan','benq','bird','blac','blaz','brew','cell','cldc','cmd-','dang','doco','eric','hipt','inno','ipaq','java','jigs','kddi','keji','leno','lg-c','lg-d','lg-g','lge-','maui','maxo','midp','mits','mmef','mobi','mot-','moto','mwbp','nec-','newt','noki','oper','palm','pana','pant','phil','play','port','prox','qwap','sage','sams','sany','sch-','sec-','send','seri','sgh-','shar','sie-','siem','smal','smar','sony','sph-','symb','t-mo','teli','tim-','tosh','tsm-','upg1','upsi','vk-v','voda','wap-','wapa','wapi','wapp','wapr','webc','winw','winw','xda','xda-');

		if(in_array($mobile_ua,$mobile_agents)) {
			$is_mobile=1;
		}

		if (isset($_SERVER['ALL_HTTP'])) {
			if (strpos(strtolower($_SERVER['ALL_HTTP']),'OperaMini')>0) {
				$is_mobile=1;
			}
		}

		if (strpos(strtolower($_SERVER['HTTP_USER_AGENT']),'windows')>0) {
			$is_mobile=0;
		}

		return $is_mobile;
	}
	/**
	* Function Name - pagingDisplay()
	* Function Description  - display paging number and total 
	*/
	function pagingDisplay($total_rows = '0',$currentpage = '0',$pagingperpage = '0'){	
			$ci = get_instance();
			$paging_result_start = ($currentpage - 1) * $pagingperpage + 1;
			if ($currentpage == 0) { 
				$paging_result_start= 1;
			}
			$paging_result_end = $paging_result_start+$pagingperpage-1;
			if ($paging_result_end < $pagingperpage){
				$paging_result_end = $pagingperpage;  
			}elseif ($paging_result_end > $total_rows){ 
				$paging_result_end = $total_rows;
			}else {
				
			}
			if($paging_result_end == 0) {
				$paging_result_start= 0;
			}				
			$paging = array();
			$paging['paging_result_start'] = $paging_result_start;
			$paging['paging_result_end'] = $paging_result_end;
			$paging['paging_result_total'] = $total_rows;
			//pr($paging);die;
			return $paging;
	
	}
	
	/**
	* Function Name - getBusinessCategoryName()
	* Function Description  - check magic quotes
	*/	

  function getBusinessCategoryName($cat_id = null) {
		$ci = get_instance();   

		$cat_query = $ci->db->query("select Name from ".TABLE_BUSINESS_CARD_CATEGORIES."
		where ID = '".$cat_id."' and DeletedBy is null");
		$category = $cat_query->first_row('array');
		$name = '';
		if(isset($category) && $category!="" ) {
			$name = $category['Name'];	
		} 
		return $name; 
  }	
  
  /**
	* Function Name - getBusinessCategoryName()
	* Function Description  - check magic quotes
	*/	

  function getCustomLines($busines_card_id = null) {
	   $ci = get_instance();   
		$custom_line_query = $ci->db->query("select ID,Note,LineOrder from ".TABLE_BUSINESS_CARD_LINE."
		where BusinessCardID = '".$busines_card_id."' and DeletedBy is null order by LineOrder");
		$CustomLines = $custom_line_query->result_array();		
		return $CustomLines; 
  }

	function getCompanyJobPreset($companyID = 1) {
	    $ci = get_instance();
		$job_number_query = $ci->db->query("select company.CompanyJobPreset,job.JobNumber from ".TABLE_JOB." as job
		inner join ".TABLE_COMPANY." AS company on company.ID = job.CompanyID
		where CompanyID = '".$companyID."'  order by JobNumber desc ");
		$JobNumberWithPreset = $job_number_query->first_row('array');
		$presetLength = strlen($JobNumberWithPreset['CompanyJobPreset']);
		$JobNumber = substr($JobNumberWithPreset['JobNumber'],$presetLength,10);
		$JobNumber = sprintf('%03d',$JobNumber);
		return $JobNumberWithPreset['CompanyJobPreset'] .''. 		$JobNumber+1;
    }  
  
	/**
	* Function Name - paginationDropdown()
	* Function Description  - paging dropdown
	*/	

  function paginationDropdown( $tab = '', $per_page = '') {
 
	  $ci = get_instance();   
	  $hiddenField = '';
	  $paginationLimit = $ci->config->item('paginationLimit');
	  if(!empty($_GET)){
		foreach($_GET AS $k => $v)
		{
			if($k == 'pagelimit'){ continue;}
			$hiddenField.='<input type="hidden" name="'.$k.'" value="'.$v.'">';
		}
	 }
		$pagingdropdown = '  
	   <form action="'.$action.'" >
	   '.$hiddenField.'
			  <div class="slider_content_row_2">
              <div class="slider_txtfield"><select id="pagelimit" name="pagelimit" class="form-control" onchange="this.form.submit()"><option value=""></option>';
		foreach($paginationLimit as $record){	
			$selectedPage = '';
			if($ci->input->get('pagelimit') && $ci->input->get('pagelimit')== $record){
				$selectedPage  =  'selected="selected"';			
			}elseif($ci->session->userdata('pagelimit')== DEFAULT_PAGINATION_LIMIT){
				$selectedPage  =  'selected="selected"';				
			}elseif($record == DEFAULT_PAGINATION_LIMIT && $ci->input->get('pagelimit')==''){
				$selectedPage  =  'selected="selected"';				
			}elseif($ci->session->userdata('pagelimit')== $record){
				$selectedPage  =  'selected="selected"';
			}
				
			$pagingdropdown.='<option value="'.$record.'" '.$selectedPage.'>'.$record.'</option>';
		}		
		$pagingdropdown.='</select>
		<input type="hidden" name="tab" id="tab" value="'.$tab.'" />
		<input type="hidden" name="per_page" id="per_page" value="'.$per_page.'" />
		</div></div></form>';
		
		return $pagingdropdown;
	   
  }
   /**
	* Function Name - getSystemMessage()
	* Function Description  -  Show System Message
	*/	
  function getSystemMessage(){
		$ci = get_instance();   
		$tip_query = $ci->db->query("select Message from ".TABLE_SYSTEM_TIP."
		where DeletedBy is null ORDER BY RAND() LIMIT 1");
		$SystemMessage = $tip_query->first_row('array');
		$message = '';
		if(isset($SystemMessage) && $SystemMessage!="" && isset($SystemMessage['Message']) ) {
			$message = $SystemMessage['Message'];	
		} 
		return $message;
  }
  /**
	* Function Name - getQuoteMessage()
	* Function Description  -  Show Quote Message
	*/	
  
   function getQuoteMessage(){
		$ci = get_instance();   
		$tip_query = $ci->db->query("select Message from ".TABLE_QUOTES."
		where DeletedBy is null ORDER BY RAND() LIMIT 1");
		$QuoteMessage = $tip_query->first_row('array');
		$message = '';
		if(isset($QuoteMessage) && $QuoteMessage!="" && isset($QuoteMessage['Message'])) {
			$message = $QuoteMessage['Message'];	
		} 
		return $message;
  }
  
  /**
	* Function Name - gerCompanyUserPermission()
	* Function Description  -  ger company user permission
	*/
	 function getCompanyUserPermission($company_id = '',$user_id = ''){
		$ci = get_instance();   
		$company_user_permission = $ci->db->query("SELECT Permission
	FROM ".TABLE_COMPANY_USER_PERMISSION." WHERE CompanyUserID = (SELECT ID FROM ".TABLE_COMPANY_USER." WHERE CompanyID = '".$company_id."' AND UserID = '".$user_id."' and DeletedBy IS NULL ) and DeletedBy IS NULL and Access = 1");
		 
		if( $company_user_permission->num_rows > 0 ){
				return $company_user_permission->num_rows();
			}else{
				return false;
			}
	}
	
	
	/**
	* Function Name - gerDefaultUserPermission()
	* Function Description  -  ger company user permission
	*/
	 function gerDefaultUserPermission($CompanyUserId){
		
		$ci = get_instance();   
		$company_user_permission = $ci->db->query("SELECT ID,DefaultUserPermission FROM ".TABLE_USER." WHERE ID = '".$CompanyUserId."' ");
		$permissiondata = $company_user_permission->first_row('array');
		
		//$defaultuserperval = $getUserRecord[0]['DefaultUserPermission']==0?1:0;	
			
		return $permissiondata["DefaultUserPermission"];	
			
	}
	

	
	/**
	* Function Name - getCompanyRoleName()
	* Function Description  -  ger Company Role Name
	*/	
	function getCompanyRoleName($company_role_id = ''){
		$ci = get_instance();   
		$company_role = $ci->db->query("SELECT Name from ".TABLE_COMPANY_ROLE." WHERE ID = '".$company_role_id."' ");
		 
		if( $company_role->num_rows > 0 ){
				$company_role = $company_role->first_row('array');
				return $company_role['Name'];
			}else{
				return '';
			}
	}	
	/**
	* Function Name - getCompanyName()
	* Function Description  -  ger Company Name
	*/	
	function getCompanyName($company_id = ''){
		$ci = get_instance();   
		$company = $ci->db->query("SELECT Name from ".TABLE_COMPANY." WHERE ID = '".$company_id."' ");
		 
		if( $company->num_rows > 0 ){
				$company_info = $company->first_row('array');
				return $company_info['Name'];
			}else{
				return '';
			}
	}
	/**
	* Function Name - create_tree()
	* Function Description  -  create_tree for Profile Categories
	*/
	
	function create_tree($links){
		$link_array = array();
		// build a multidimensional array of parent > children
		foreach ($links AS $row)
		{
			if (array_key_exists($row['Parent'], $links))
			{
				// add this link to the children array of the parent link
				$links[$row['Parent']]['children'][] =& $links[$row['ID']];
			}
			if ( ! isset($links[$row['ID']]['children']))
			{
				$links[$row['ID']]['children'] = array();
			}
			// this is a root link
			if ($row['Parent'] == 0)
			{
				$link_array[] =& $links[$row['ID']];
			}
		}
		return $link_array;
	}
	
	/**
	* Function Name - tree_builder()
	* Function Description  -  Show Profile Categories
	*/
	function tree_builder($items, $html)
	{
		$output = '';
		if( is_array($items) )
		{
			foreach ($items as $item)
			{
				if (isset($item['children']) and ! empty($item['children']))
				{
					
					// if there are children we build their html and set it up to be parsed as {{ children }}
					$item['children'] = '<ul>'.tree_builder($item['children'], $html).'</ul>';
				}
				else
				{
					$item['children'] = null;
				}
				// now that the children html is sorted we parse the html that they passed
				$search=array('|{id}|','|{title}|','|{children}|','|{sel}|');
				$replace=array($item['ID'],$item['Label'],$item['children'],$item['selected']);
				$output .=preg_replace($search,$replace,$html);
				//$output .= ci()->parser->parse_string($html, $item, true);				
			}
			return $output;
		}
	}
	
	/**
	* Function Name - encode()
	* Function Description  -  Encode String
	*/

	 function encode_str($str)
	 {
		return urlencode(base64_encode(urlencode(base64_encode($str))));
	 } 
	 
	/**
	* Function Name - decode()
	* Function Description  -  Decode String
	*/
	 function decode_str($str)
	 {
		return urldecode(base64_decode(urldecode(base64_decode($str))));
	 } 
	
	/**
	* Function Name - displayPayment()
	* Function Description  -  Display Payment In View Job Print
	*/
	function displayPayment($paymentType, $paymentObject){
		$col1 = '25';
		$col2 = '25';
		$col3 = '25';
		$col4 = '24';
		$col3display = '';
		switch ($paymentType){
			case "Client":
				$col2 = '50';
				$col3display = "display:none;";
			break;
		}
		if(isset($paymentObject) && $paymentObject!="") {
			echo '<div style="width:960px">';
			echo '<h4 class="subtitle red">'.$paymentType.' Payments</h4>';
			echo '<div class="" style="float:left;width:'.$col1.'%">Date</div>';
			echo '<div class="" style="float:left;width:'.$col2.'%">Check</div>';
			echo '<div class="" style="float:left;width:'.$col3.'%;'.$col3display.'" >' . ($paymentType == "Miscellaneous" ? 'Note' : 'Paid to') . '</div>';
			echo '<div class="" style="float:left;width:'.$col4.'%;text-align:right;">Amount</div>';
			echo '<hr style="clear:both;margin:2px 0;">';
			$PaymentTotal =0;
			foreach($paymentObject as $record) { 
				//$PaymentTotal+=$record['Amount'];
				if($record["TransactionTypeId"]==10){
				$PaymentTotal-=$record['Amount'];
				}else{
				$PaymentTotal+=$record['Amount'];
				}
				echo '<div class="data-element" style="float:left;width:'.$col1.'%">' . gmdate("m/d/Y", strtotime($record["Date"])) . '</div>';
				echo '<div class="data-element" style="float:left;width:'.$col2.'%">&nbsp;' . $record["CheckNum"] . '</div>';
				echo '<div class="data-element" style="float:left;width:'.$col3.'%'.$col3display.'" >' . ($paymentType == "Client" ? '' : $record['Name']) . '</div>';
				$paymentamt = '$ '.number_format(str_replace('-','',$record['Amount']),2,'.',',');
				if(isset($record["transtypename"]) && $record["transtypename"]!=''){
				$paymentamt = '<span style="color:red">$ ('.number_format(str_replace('-','',$record['Amount']),2,'.',',').') '.$record["transtypename"].'</span>';
				}
				echo '<div class="data-element" style="float:right;width:'.$col4.'%;text-align:right" >' .  $paymentamt . '</div>';
				echo '<hr style="clear:both;margin:0;" />';
			} 
			echo '<div style="float:left;width:25%;"><span class="bold">Total:</span></div>';
			echo '<div class="total" style="width:25%;float:right;text-align:right;padding-right:5px">$' . number_format($PaymentTotal,2). '</div></div>';
			echo '<div style="clear:both" />';
		} else { 
			// echo '<div>No '. $paymentType .' Payments Found</div>';
		}
	}
	
	/**
	* Function Name - userNumberOfKeys()
	* Function Description  -  User Keys
	*/
	function userNumberOfKeys($userID){
	$ci = get_instance(); 
		$companyKeys = $ci->db->query("SELECT ID,IssuedBy,IssuedTo from ".TABLE_COMPANY_KEY." WHERE KeyOwner = '".$userID."' and DeletedBy IS NULL");
		//echo "SELECT ID,IssuedBy,IssuedBy from ".TABLE_COMPANY_KEY." WHERE KeyOwner = '".$userID."' and DeletedBy IS NULL";
		
			if( $companyKeys->num_rows > 0 ){
				//$TotalKeys = $companyKeys->num_rows();
				$companyKeys_info = $companyKeys->result_array();
				$usedKeys = 0;
				//pr($companyKeys_info);die;
				foreach($companyKeys_info as $data){
					if($data['IssuedBy']!=NULL && $data['IssuedBy']!=""){
						$usedKeys++;
					}
				}
				return $usedKeys;
			}
	}
	
	/**
	* Function Name - userKeys()
	* Function Description  -  User Keys
	*/
	function userKeys($userID,$reporttype=''){
	
			$ci = get_instance(); 
			//echo $ci->session->userdata('UserRoleID');die;
			if($ci->session->userdata('UserRoleID') == USER_ROLE_FREE_USER){
					$TotalKeys = default_free_user_keys();
					//jashere
					//$TotalKeys = userTotalKeyBySubscription($userID);
				}else{
					$TotalKeys = userTotalKeyBySubscription($userID);
					
				}
				
			if($reporttype=='SubsRep'){
			$companyKeys = $ci->db->query("SELECT ID,IssuedBy,IssuedBy from ".TABLE_COMPANY_KEY." WHERE KeyOwner = '".$userID."'");
			}else{
			$companyKeys = $ci->db->query("SELECT ID,IssuedBy,IssuedBy from ".TABLE_COMPANY_KEY." WHERE KeyOwner = '".$userID."' and DeletedBy IS NULL");
			}
			
			if( $companyKeys->num_rows > 0 ){
				//$TotalKeys = $companyKeys->num_rows();
				$companyKeys_info = $companyKeys->result_array();
				$usedKeys = 0;
				//pr($companyKeys_info);die;
				foreach($companyKeys_info as $data){
					if($data['IssuedBy']!=NULL && $data['IssuedBy']!=""){
						$usedKeys++;
					}
				}
				
									
				return $usedKeys.'/'.$TotalKeys.' <i class="fa fa-key" title="Keys"></i> ';
			}else{
				return '0/'.$TotalKeys.' <i class="fa fa-key" title="Keys"></i> ';
			}
	
	
	}
	
	
	/**
	* Function Name - userUsedKeys()
	* Function Description  -  User Keys
	*/
	function userUsedKeys($userID){
	
			$ci = get_instance();   
			$companyKeys = $ci->db->query("SELECT ID,IssuedBy,IssuedBy from ".TABLE_COMPANY_KEY." WHERE KeyOwner = '".$userID."' and DeletedBy IS NULL ");
			if( $companyKeys->num_rows > 0 ){
				$TotalKeys = $companyKeys->num_rows();
				$companyKeys_info = $companyKeys->result_array();
				$usedKeys = 0;
				//pr($companyKeys_info);die;
				foreach($companyKeys_info as $data){
					if($data['IssuedBy']!=NULL && $data['IssuedBy']!=""){
						$usedKeys++;
					}
				}
				return $usedKeys;
			}else{
				return '0';
			}
	
	
	}
	
	
	function userSubscriptionPrice($userID){
		if (!empty($userID)){
			$ci = get_instance();   
			$query = $ci->db->query("SELECT SUM( Price ) AS  `price` FROM  `subscription` sub JOIN  `subscription_package` package ON sub.ID = package.SubscriptionID JOIN  `subscription_plan` plan ON package.SubscriptionPlanID = plan.ID WHERE NOW() > StartDate AND NOW() < EndDate AND UserID =" . $userID);
			$subPrice = $query->result_array();
			return $subPrice[0]['price'];
		}
	}
	
	function userSubscriptionIsValid($userID){
		if (!empty($userID)){
			$ci = get_instance();   
			$query = $ci->db->query("SELECT ID as SubsId FROM `subscription` WHERE date_format(subscription.StartDate,'%Y-%m-%d %h:%i:%s')<'".date('Y-m-d h:i:s')."' AND date_format(subscription.EndDate,'%Y-%m-%d %h:%i:%s')>'".date('Y-m-d h:i:s')."' AND UserID =" . $userID);
			$subPrice = $query->result_array();
			return $subPrice[0]['SubsId'];
		}
	}
	
	function userSubscriptionExist($userID){
		if (!empty($userID)){
			$ci = get_instance();   
			$query = $ci->db->query("SELECT sub.ID as SubsId FROM  `subscription` sub WHERE sub.UserID =" . $userID);
			$subPrice = $query->result_array();
			return (isset($subPrice[0]['SubsId']) && $subPrice[0]['SubsId']!='')?$subPrice[0]['SubsId']:0;
		}
	}
	
	
	function userSubscriptionPlanNumber($userID){
		if (!empty($userID)){		
			$ci = get_instance();   
			$query = $ci->db->query("SELECT UserRoleID AS  `role` FROM  `subscription_plan` plan JOIN  `subscription_package` package ON package.SubscriptionPlanID = plan.ID JOIN `subscription` sub ON sub.ID = package.SubscriptionID WHERE NOW() > StartDate AND NOW() < EndDate AND UserID =" . $userID);
			$userRoles = $query->result_array();
	
			$bestRole = 0;
			foreach ($userRoles as $userRole){
				if ($bestRole < $userRole['role']) { $bestRole = $userRole['role']; }
			}
		return $bestRole;
		}
	}
	
	function userKeyCount($userID){
		if (!empty($userID)){
			$ci = get_instance();   
			$query = $ci->db->query("SELECT SUM( keyLimit ) AS  `keys` FROM  `subscription` sub JOIN  `subscription_package` package ON sub.ID = package.SubscriptionID JOIN  `subscription_plan` plan ON package.SubscriptionPlanID = plan.ID WHERE NOW() > StartDate AND NOW() < EndDate AND UserID =" . $userID);
			
			$keyCount = $query->result_array();
			return $keyCount[0]['keys'];
		}
			//return $keyCount;
	}
	
		function userLocationCount($userID){
		if (!empty($userID)){
			$ci = get_instance();   
			$query = $ci->db->query("SELECT SUM( LocationLimit ) AS  `locations` FROM  `subscription` sub JOIN  `subscription_package` package ON sub.ID = package.SubscriptionID JOIN  `subscription_plan` plan ON package.SubscriptionPlanID = plan.ID WHERE NOW() > StartDate AND NOW() < EndDate AND UserID =" . $userID);
			$keyCount = $query->result_array();
			return $keyCount[0]['locations'];
			//return $keyCount;
		}
	}
	


	function userKeyCountPlan($userID){
		if (!empty($userID)){
			$ci = get_instance();
			$query = $ci->db->query("SELECT Quantity, SubscriptionPlanID FROM  `subscription` sub JOIN  `subscription_package` package ON sub.ID = package.SubscriptionID JOIN  `subscription_plan` plan ON package.SubscriptionPlanID = plan.ID WHERE date_format(`sub`.`EndDate`, '%Y-%m-%d %h:%i:%s')>'".date('Y-m-d h:i:s')."' AND  LocationLimit = 0 AND UserID =" . $userID);
			
			// $query = $ci->db->query("SELECT SUM( keyLimit ) AS  `keys` FROM  `subscription` sub JOIN  `subscription_package` package ON sub.ID = package.SubscriptionID JOIN  `subscription_plan` plan ON package.SubscriptionPlanID = plan.ID WHERE NOW() > StartDate AND NOW() < EndDate AND UserID =" . $userID);
			
			$keyCount = $query->result_array();
			// return $keyCount[0]['keys'];
			return $keyCount[0]['Quantity'];
		}
			//return $keyCount;
	}
	
		function userLocationCountPlan($userID){
			// SELECT Quantity,SubscriptionPlanID FROM  `subscription` sub JOIN  `subscription_package` package ON sub.ID = package.SubscriptionID JOIN  `subscription_plan` plan ON package.SubscriptionPlanID = plan.ID WHERE NOW() > StartDate AND NOW() < EndDate AND UserID = 407 AND LocationLimit =0
		if (!empty($userID)){
			$ci = get_instance();
			$query = $ci->db->query("SELECT Quantity, SubscriptionPlanID FROM  `subscription` sub JOIN  `subscription_package` package ON sub.ID = package.SubscriptionID JOIN  `subscription_plan` plan ON package.SubscriptionPlanID = plan.ID WHERE  date_format(`sub`.`EndDate`,'%Y-%m-%d %h:%i:%s')>'".date('Y-m-d h:i:s')."' AND  LocationLimit > 0 AND UserID =" . $userID);
			// $query = $ci->db->query("SELECT `Quantity`, `SubscriptionPlanID` FROM  `subscription` sub JOIN  `subscription_package` package ON sub.ID = package.SubscriptionID JOIN  `subscription_plan` plan ON package.SubscriptionPlanID = plan.ID WHERE NOW() > StartDate AND NOW() < EndDate AND LocationLimit > 0 AND UserID =" . $userID);
			$keyCount = $query->result_array();
			// return $keyCount[0]['locations'];
			return $keyCount[0]['Quantity'];
			//return $keyCount;
		}
	}
	/**
	* Function Name - userTotalCompanyKeys()
	* Function Description  -  User Keys
	*/
	function userTotalCompanyKeys($userID){
		if (!empty($userID)){	
			$ci = get_instance();   
				$companyKeys = $ci->db->query("SELECT ID,IssuedBy from ".TABLE_COMPANY_KEY." WHERE KeyOwner = '".$userID."' AND IssuedTo IS NOT NULL AND DeletedBy IS NULL ");
			
			if( $companyKeys->num_rows > 0 ){
				$TotalKeys = $companyKeys->num_rows();
				$companyKeys_info = $companyKeys->result_array();
				$usedKeys = 0;
				//pr($companyKeys_info);die;
				foreach($companyKeys_info as $data){
					if($data['IssuedBy']!=NULL && $data['IssuedBy']!=""){
						$usedKeys++;
					}
				}
				return $TotalKeys;
			}else{
				return '0';
			}
		}
	}
	
	/**
	* Function Name - userLocations()
	* Function Description  -  Total Number of User Locations
	*/
	function usercompanyLocation($userID = ''){
			$ci = get_instance();   
			$companyLocation = $ci->db->query("SELECT ID from ".TABLE_COMPANY." WHERE Owner = '".$userID."' ");
			if( $companyLocation->num_rows > 0 ){
				$usedLocation = $companyLocation->num_rows();
				return $usedLocation;
			}else{
				return '0';
			}
	}
	
	/**
	* Function Name - userLocations()
	* Function Description  -  User Location according subscription
	*/
	function userTotalLocation($userID = '')
	{
			$ci = get_instance(); 
			if($ci->session->userdata('UserRoleID') == USER_ROLE_FREE_USER){
					return default_free_user_location();
				}else{
					$ci->db->select("subscription_plan.LocationLimit,subscription_package.Quantity",false);
					$ci->db->from(TABLE_SUBSCRIPTION.' as subscription');
					$ci->db->join(TABLE_SUBSCRIPTION_PACKAGE.' AS subscription_package', 'subscription_package.SubscriptionID = subscription.ID', 'inner');
					$ci->db->join(TABLE_SUBSCRIPTION_PLAN.' AS subscription_plan', 'subscription_package.SubscriptionPlanID = subscription_plan.ID', 'inner');
					$whereSearch = "subscription.UserID =  '".$userID."' and date_format(subscription.EndDate,'%Y-%m-%d')>='".date('Y-m-d')."' ";
					$ci->db->where($whereSearch);
					$ci->db->order_by('subscription_package.ID','desc');
					$query = $ci->db->get();
						//echo $ci->db->last_query();die;
					if( $query->num_rows > 0 ){
					$totalLocation = '0';
					//$record = $query->first_row('array');
					//$totalLocation+=$record['LocationLimit'];
					$record = $query->result_array();
				
					$totalLocation = 0;
					foreach($record as $data ){
							$totalLocation+=$data['LocationLimit']*$data['Quantity'];
					}

					return $totalLocation;
					}else{
					return 0;
					}
				}
			
	}
	
	
	
	
	
	/**
	* Function Name - userLocations()
	* Function Description  -  User Location according subscription
	*/
	function userTotalKeyBySubscription($userID = ''){
			$ci = get_instance(); 
			$ci->db->select("subscription_plan.LocationLimit,subscription_plan.KeyLimit,
			subscription_package.Quantity,subscription_package.SubscriptionPlanID",false);
			$ci->db->from(TABLE_SUBSCRIPTION.' as subscription');
			$ci->db->join(TABLE_SUBSCRIPTION_PACKAGE.' AS subscription_package', 'subscription_package.SubscriptionID = subscription.ID', 'inner');
			$ci->db->join(TABLE_SUBSCRIPTION_PLAN.' AS subscription_plan', 'subscription_package.SubscriptionPlanID = subscription_plan.ID', 'inner');
			$whereSearch = "subscription.UserID =  '".$userID."' and date_format(subscription.EndDate,'%Y-%m-%d')>='".date('Y-m-d')."' ";
			$ci->db->where($whereSearch);
			$ci->db->order_by('subscription_package.ID','desc');
			$query = $ci->db->get();
				 
			if( $query->num_rows > 0 ){			
				//$record = $query->first_row('array');
				$record = $query->result_array();
				
				$keyLimit = 0;
				foreach($record as $data ){
						$keyLimit+=$data['KeyLimit']*$data['Quantity'];
				}
				
				
				//$keyLimit =$record['KeyLimit'];				
				return $keyLimit;
			}else{
				return 0;
			}
	}
	
	/**
	* Function Name - userLocations()
	* Function Description  -  User Location according subscription
	*/
	function userTotalSubscriptions($userID = ''){
			$ci = get_instance(); 
			$ci->db->select("subscription_plan.LocationLimit,subscription_plan.KeyLimit,
			subscription_package.Quantity,subscription_package.SubscriptionPlanID, subscription.EndDate, subscription.ID ",false);
			$ci->db->from(TABLE_SUBSCRIPTION.' as subscription');
			$ci->db->join(TABLE_SUBSCRIPTION_PACKAGE.' AS subscription_package', 'subscription_package.SubscriptionID = subscription.ID', 'inner');
			$ci->db->join(TABLE_SUBSCRIPTION_PLAN.' AS subscription_plan', 'subscription_package.SubscriptionPlanID = subscription_plan.ID', 'inner');
			$whereSearch = "subscription.UserID =  '".$userID."'  ";
			$ci->db->where($whereSearch);
			$ci->db->order_by('subscription.EndDate','desc');
			$query = $ci->db->get();
				 
			if( $query->num_rows > 0 ){			
				//$record = $query->first_row('array');
				$record = $query->result_array();
			}else{
				return 0;
			}
			
			return $record;
			
	}
	
	/**
	* Function Name - userLocations()
	* Function Description  -  User Location according subscription
	*/
	function userLastSubscription($userID = ''){
			$ci = get_instance(); 
			$ci->db->select("subscription_plan.LocationLimit,subscription_plan.KeyLimit,
			subscription_package.Quantity,subscription_package.SubscriptionPlanID, subscription.EndDate ",false);
			$ci->db->from(TABLE_SUBSCRIPTION.' as subscription');
			$ci->db->join(TABLE_SUBSCRIPTION_PACKAGE.' AS subscription_package', 'subscription_package.SubscriptionID = subscription.ID', 'inner');
			$ci->db->join(TABLE_SUBSCRIPTION_PLAN.' AS subscription_plan', 'subscription_package.SubscriptionPlanID = subscription_plan.ID', 'inner');
			$whereSearch = "subscription.UserID =  '".$userID."'  ";
			$ci->db->where($whereSearch);
			$ci->db->order_by('subscription.EndDate','desc');
			$ci->db->limit(1, 0);
			$query = $ci->db->get();
				 
			if( $query->num_rows > 0 ){			
				//$record = $query->first_row('array');
				$record = $query->result_array();
			}else{
				return 0;
			}
			
			return $record;
			
	}
	
	
	
	/**
	* Function Name - encodeURI()
	* Function Description  -  encodeURI
	*/
	function encodeURI($url) {
    /* http://php.net/manual/en/function.rawurlencode.php
    // https://developer.mozilla.org/en/JavaScript/Reference/Global_Objects/encodeURI*/
    $unescaped = array(
        '%2D'=>'-','%5F'=>'_','%2E'=>'.','%21'=>'!', '%7E'=>'~',
        '%2A'=>'*', '%27'=>"'", '%28'=>'(', '%29'=>')'
    );
    $reserved = array(
        '%3B'=>';','%2C'=>',','%2F'=>'/','%3F'=>'?','%3A'=>':',
        '%40'=>'@','%26'=>'&','%3D'=>'=','%2B'=>'+','%24'=>'$'
    );
    $score = array(
        '%23'=>'#'
    );
    return strtr(rawurlencode($url), array_merge($reserved,$unescaped,$score));

}
	/**
	* Function Name - getNameInDocument()
	* Function Description  -  encodeURI
	*/
function getNameInDocument($string  = ''){
		if($string  != ''){
			$Stringdata = explode("-",$string);			
			$sringCheck = end($Stringdata);
			$sringCheckExplode=explode(".",$sringCheck);
			array_pop($Stringdata);
			foreach($Stringdata as $char) {
				$stringC.=$char. "";			
			}
			return $stringC.".".$sringCheckExplode[1];
			}
}
/**
* Function Name - default Value()
* Function Description  -  encodeURI
*/

function default_var_value(&$var, $default) {
    if (empty($var) || $var == '') {
        $var = $default;
    }
	return $var;
}

/**
* Function Name - default_free_user_keys_location()
* Function Description  -  encodeURI
*/

function default_free_user_keys() {
			$ci = get_instance(); 
			
			$ci->db->select("subscription_plan.LocationLimit,subscription_plan.KeyLimit",false);
			$ci->db->from(TABLE_SUBSCRIPTION_PLAN.' as subscription_plan');			
			$whereSearch = "subscription_plan.UserRoleID =  '".USER_ROLE_FREE_USER."'";
			$ci->db->where($whereSearch);
			$query = $ci->db->get();		
			if( $query->num_rows > 0 ){			
				$record = $query->first_row('array');
				$keyLimit =$record['KeyLimit'];				
				return $keyLimit;
			}else{
				return 0;
			}
}

/**
* Function Name - default_free_user_keys_location()
* Function Description  -  encodeURI
*/

function default_free_user_location() {
			$ci = get_instance(); 	
			$df_user_location = $ci->db->query("SELECT subscription_plan.LocationLimit,subscription_plan.KeyLimit from ".TABLE_SUBSCRIPTION_PLAN." as subscription_plan WHERE subscription_plan.UserRoleID =  '".USER_ROLE_FREE_USER."'");
			if( $df_user_location->num_rows > 0 ){			
				$record = $df_user_location->first_row('array');
				$LocationLimit =$record['LocationLimit'];				
				return $LocationLimit;
			}else{
				return 0;
			}
			/*$ci = get_instance(); 	
			
			$ci->db->select("subscription_plan.LocationLimit,subscription_plan.KeyLimit",true);
			$ci->db->from(TABLE_SUBSCRIPTION_PLAN.' as subscription_plan');			
			$searchWhere = "subscription_plan.UserRoleID =  '".USER_ROLE_FREE_USER."'";
			$ci->db->where($searchWhere);
			$ci->db->group_by('subscription_plan.ID');
			$query = $ci->db->get();
		
			if( $query->num_rows > 0 ){			
				$record = $query->first_row('array');
				$LocationLimit =$record['LocationLimit'];				
				return $LocationLimit;
			}else{
				return 0;
			}*/
}

/**
* Function Name - PriceAddtionalKey()
* Function Description  - get job info By JobBaseID
*/	  
function PriceAdditionalPlan($planID = ADDITIONAL_KEY_ID ){
	$ci = get_instance();  
	$planInfo = "SELECT * FROM ".TABLE_SUBSCRIPTION_PLAN." WHERE ID = '".$planID."'";
	$planInfoQuery =  $ci->db->query($planInfo);
	
	$planInfoRow  = $planInfoQuery->first_row('array');
	return $planInfoRow['Price'];
	
}
 
/***
 *Function Name:- Custom company role permission 
 *Function Description: Get all the company key permission on the basis of companykeyID
*/

function custom_company_key_role_permission($companyKeyID)
{
	   
        $ci = get_instance();
		$dbquery = $ci->db->query("SELECT * FROM ".TABLE_KEY_PERMISSION." WHERE KeyID = '".$companyKeyID."' and Access = 1");
		$return_value = array();
		if ($dbquery->num_rows()>0) {
		  $return_val = $dbquery->result_array();
		  foreach($return_val as $val){
			  $return_value[] = $val['Permission'];
		  }
		}
		
		
		return $return_value;
 	
}

/*
saveKeysLocation
this is for adding keys and location to db
*/
function saveKeysLocation($subscriptionID,$keyQuantity,$locQuantity){
	$locationSaved=0;
	$keysSaved=0;
	$ci=get_instance();
	$ci->load->model('universalmodel','UniversalModel');
	if($keyQuantity!=""){
		$subscriptionPackage = array();
		$subscriptionPackage['SubscriptionID'] = $subscriptionID;
		$subscriptionPackage['SubscriptionPlanID'] = ADDITIONAL_KEY_ID;
		$subscriptionPackage['Quantity'] =$keyQuantity;
		if($ci->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage)){
			$keysSaved=1;
		}
	}	
	if($locQuantity!=""){
		$subscriptionPackage = array();
		$subscriptionPackage['SubscriptionID'] = $subscriptionID;
		$subscriptionPackage['SubscriptionPlanID'] = ADDITIONAL_LOCATION_ID;
		$subscriptionPackage['Quantity'] = $locQuantity;
		if($ci->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage)){
			$locationSaved=1;
		}
	}
	if($keysSaved && $locationSaved){
		
	}
}


function getAccountType(){
$ci=get_instance();
$ci->load->model('universalmodel','UniversalModel');
	
if(isset($_GET["AccountID"]) && $_GET["AccountID"]!='' ){
$Acdata = $ci->UniversalModel->getRecord(TABLE_ACCOUNT,array('CompanyID' => $ci->session->userdata('CompanyID'),'Number'=>$_GET["AccountID"]));
//pr($Acdata);die();
$Category = $Acdata->Category;
	if($Category=='Bank' || $Category=='Cash'){
	$Actypename = 'bank_cash';
	}else{
	$Actypename = $Acdata->Category;
	}
}

if(isset($_GET["entityid"]) && $_GET["entityid"]!='' ){

switch($_GET["entity"]){
		case 'vendor':
		$Actypename = 'Vendors';
		break;
		case 'sales':
		$Actypename = 'Sales Reps';
		break;
		case 'subcontract':
		$Actypename = 'Sub Contractors';
		break;
		case 'insurance':
		$Actypename = 'Insurance Adjustors';
		break;
		case 'owner':
		$Actypename = 'Owners';
		break;
		case 'sales_manager':
		$Actypename = 'Sales Managers';
		break;
		case 'general_manager':
		$Actypename = 'General Managers';
		break;
		case 'client':
		$Actypename = 'Clients';
		break;
		default:
		$Actypename = '';
		break;
		
		
		}

/* $Acdata = $this->UniversalModel->getRecord(TABLE_ACCOUNT,array('CompanyID' => $this->session->userdata('CompanyID'),'Number'=>$_GET["AccountID"]));
//pr($Acdata);die();
$Category = $Acdata->Category;
	if($Category=='Bank' || $Category=='Cash'){
	$Actypename = 'bank_cash';
	}else{
	$Actypename = $Acdata->Category;
	} */
}
return $Actypename;

}

function getAccountByCatHtml($Accountdata, $accountid = '' ){


$AccountTypeHtml='<div id="AccountByCathtml" class=" dynamic_common_advance_filter SScommen_search" name="SS_Account"><div class=" col-md-20 side_srch" ><label class="col-md-40">Account :</label> <div class="sidesrch_select"><select name="AccountID" class="finalaccountnumber form-control select_dropdown paymentaccount_dropdown parsley-error" onchange="select_search_area(\'FinanceAcc\')"  data-parsley-error-message=""><option value="" selected>Select Account</option>';
//<option value="">Chart of Accounts</option>

	foreach($Accountdata as $acCat=>$accountList){ 
	$selectedtext =  "";
	if($accountList["AccountID"]==$accountid){
	 $selectedtext = "selected" ;
	}
	$AccountTypeHtml.='<option datacat="'.$accountList["Name"].'" dataType="'.$accountList["Type"].'" dataCategory="'.$accountList["Category"].'" dataAccountID="'.$accountList["AccountID"].'" datacat="'.$accountList["AccountUID"].'"   value="'.$accountList["AccountID"].'" '.$selectedtext.'>'.$accountList["Name"].'</option>';
	} 
	
	$AccountTypeHtml.='</select></div></div></div>';
	return $AccountTypeHtml;
}


function chargeAccountHtml($Accountdata, $uType, $entityid = ''){
$entitytype = '';
switch($uType){
case 'Sales Reps':
$entitytype = 'sales';
break;
case 'Sub Contractors':
$entitytype = 'subcontract';
break;
case 'Insurance Adjustors':
$entitytype = 'insurance';
break;
case 'Owners':
$entitytype = 'owner';
break;
case 'Clients':
$entitytype = 'client';
break;
case 'Sales Managers':
$entitytype = 'sales_manager';
break;
case 'Vendors':
$entitytype = 'vendor';
break;
default:
$entitytype = '';
break;

}


$AccountTypeHtml='<div id="AccountByCathtml2" class="dynamic_common_advance_filter SScommen_search" name="SS_Account"><div class=" col-md-20 side_srch" ><label class="col-md-40">Account :</label> <div class="sidesrch_select"><input type="hidden" name="entity" id="entity" value="'.$entitytype.'"/><select name="entityid" class="finalaccountnumber form-control select_dropdown paymentaccount_dropdown parsley-error" onchange="select_search_area(\'FinanceAcc\')" data-parsley-error-message=""><option value="" selected="selected">Select Account</option>';
//<option value="">Chart of Accounts</option>

	foreach($Accountdata as $acCat=>$accountList){ 
	$selectedtext =  "";
	if($entityid==$accountList["EntityID"]){
	 $selectedtext = "selected" ;
	}
	
	if($uType=="Sales Reps" || $uType=="Sub Contractors" || $uType=="Insurance Adjustors" || $uType=="Owners" || $uType=="Clients" || $uType=="Sales Managers" ){
	$uName = $accountList["FirstName"]." ".$accountList["LastName"];
	}elseif($uType=="Vendors"){
	$uName = $accountList["Name"];
	}
	//echo $accountList["Name"];die();
	
	$AccountTypeHtml.='<option datacat="'.$accountList["Name"].'" dataType="'.$accountList["Type"].'" dataCategory="'.$accountList["Category"].'" dataAccountID="'.$accountList["AccountID"].'" datacat="'.$accountList["AccountUID"].'"   value="'.$accountList["EntityID"].'" '.$selectedtext.'>'.$uName.'</option>';
	} 
	
	$AccountTypeHtml.='</select></div></div></div>';
	return $AccountTypeHtml;
}


function initials($str) {
    $ret = '';
    foreach (explode(' ', $str) as $word)
        $ret .= strtoupper($word[0]);
    return ucwords($ret);
}

if(!function_exists('getBreadcrumb')){
function getBreadcrumb(){

$ci = &get_instance();
  
  $param1 = $ci->uri->segment(1);
  $param2 = $ci->uri->segment(2);
  
  //pr($uri);
  
  
    switch ($param1) { 
		case ($param1 == 'administration' and $param2 == 'subscription-report'):
			$subtitle = 'Subscription';
		break;
		case 'jobs': 
		case 'vendor-management': 
		case 'client-management': 
		case 'people-management': 
		case 'administration': 
		case 'profile': 
		case 'pricing': 
		case 'slam': 
		case 'systemtip': 
		case 'admin-tools': 
		case 'insurance-company-management': 
			$subtitle = '';
		break; 
		case ($param1 == 'payments' and $param2 == 'accounts'):
			$subtitle = '';
		break; 
		case ($param1 == 'vendor' and $param2 == 'view'):
			$subtitle = 'View';
		break; 
		case ($param1 == 'cards' and $param2 == 'my_business_cards'):
			$subtitle = '';
		break;
		case ($param1 == 'client' and ($param2 == 'client_option' || $param2 == 'addjob') ):
			$subtitle = 'Add Job';
		break;
		case ($param1 == 'reports' and $param2 == 'commission'):
			$subtitle = 'Commission';
		break;
		case ($param1 == 'reports' and $param2 == 'jobs'):
			$subtitle = 'Jobs';
		break;
		case ($param1 == 'reports' and $param2 == 'profitLoss'):
			$subtitle = 'Profit Loss';
		break;
		case ($param1 == 'people' and $param2 == 'adduser'):
			$subtitle = 'Convert User';
		break;
		/* case 'view-job': 
			$subtitle = 'View Job';
		break;  */
		
		
		default: 
			$subtitle = ucwords(str_replace(array('-','_'),array(' ',' '),$param1));
		break; 
	} 
	
	if($param1 == 'cards' and $param2 == 'my_business_cards' && isset($_GET["tabs"]) && $_GET["tabs"]==3){
	$subtitle = 'My Favorites';
	}elseif($param1 == 'cards' and $param2 == 'my_business_cards' && isset($_GET["tabs"]) && $_GET["tabs"]==2){
	$subtitle = 'My Cards';
	}elseif($param1 == 'cards' and $param2 == 'my_business_cards'){
	$subtitle = 'All Business Cards';
	}
	
	
	
  return $subtitle;

}

}

if(!function_exists('generateBreadcrumb')){
function generateBreadcrumb(){
  $ci = &get_instance();
  $i=1;
  
  
  $uri = $ci->uri->segment($i);
  
  pr($uri);
  
  $link = '
  <div class="pageheader">
      <h2><i class="fa fa-edit"></i>'.$ci->uri->segment($i).'</h2>
      <div class="breadcrumb-wrapper">

  <ol class="breadcrumb">';

  while($uri != ''){
    $prep_link = '';
  for($j=1; $j<=$i;$j++){
    $prep_link .= $ci->uri->segment($j).'/';
  }

  if($ci->uri->segment($i+1) == ''){
    $link.='<li class="active"><a href="'.site_url($prep_link).'">';
    $link.=$ci->uri->segment($i).'</a></li> ';
  }else{
    $link.='<li><a href="'.site_url($prep_link).'">';
    $link.=$ci->uri->segment($i).'</a><span class="divider"></span></li> ';
  }

  $i++;
  $uri = $ci->uri->segment($i);
  }
    $link .= '</ol></div></div>';
    return $link;
  }
}

/***************************
	 * Added by Shakti on 05 Dec. 2017
	 
	 * Function Name: generateCSV()

     * Function Description: It generates csv. It takes four parameters:-
	 1. datas (It is a formatted array which is passed to this function.)
	 2. header (It is an array containing headers.)
	 3. name of report
	 4. name of company
	 

    **************************/

function generateCSV($datas, $headers, $report_name, $company_name){
	header("Content-Type:text/csv");
    header('Content-disposition:attachment;filename='.$report_name);
	header("Content-Type: application/octet-stream");		
	header("Content-Transfer-Encoding: binary");	
		
	$fp = fopen("php://output", "w");
	fputcsv ($fp, array($company_name), ",");
	fputcsv ($fp, array(ucfirst(str_replace('-',' ',rtrim($report_name, '.csv')))), ",");
	fputcsv ($fp, array(""), ",");
	fputcsv ($fp, $headers, ",");
	foreach($datas as $data){
		fputcsv($fp, $data, ","); 
	}
	fclose($fp);
}



if(!function_exists('getSubscriptionRecord')){
 function getSubscriptionRecord($userid){
	 $ci = &get_instance();
			$ci->load->model('UserModel','UserModel');
			$ci->load->model('PeopleModel','PeopleModel');
			$ci->load->model('VendorModel','VendorModel');
			$ci->load->model('ClientModel','ClientModel');
			$ci->load->model('DashboardModel','DashboardModel');
			
			//$this->load->helper('general');
				
			$compids = $ci->UserModel->getUserCompanies($userid);
			
			$value = $compids[0];
		
			
			$key 		= 0;
			$clients 	= 0;
			$vendors 	= 0;
			$reps 		= 0;
			$payment 	= 0;
			$persons 	= 0;
			$job_count 	= 0;
			
			if($value['compIds'] !=''){
				$job_count = $ci->UserModel->getJobByCompanyID($value['compIds']);	
				$client_return =  $ci->ClientModel->getClients('','','','','',$value['compIds']);
				if(is_array($client_return)){
					$client_return = count($client_return);
				}
				
				$clients = ($client_return =='') ? 0 : $client_return; 
				$vendor_return = $ci->VendorModel->getVendors('','','','',$value['compIds']);
				
				if(is_array($vendor_return)){
					$vendor_return = count($vendor_return);
				}
				
				$vendors = ($vendor_return =='') ? 0 : $vendor_return; 
				
				$returnCnt = $ci->PeopleModel->getPeoples('','','', array('people_type_hidden_salesperson'=>'on','people_type_hidden_manager'=>0,'people_type_hidden_subcontractor'=>0,'people_type_hidden_owner'=>0,'people_type_hidden_insuranceadjuster'=>0),$value['compIds']);
				
				$reps = (empty($returnCnt)) ? 0 : count($returnCnt); 
				$payment = $ci->UserModel->getPaymentByLocationID($value['compIds']);
				$persons = $ci->UserModel->getPersonByCompanyID($value['compIds']);
				
			}
			
			$keys = userKeys($value['UserID']);
			$locations = $ci->DashboardModel->getCompanyListByUserID($value['UserID'],$user_location='show');
			$location = (empty($locations)) ? 0 : count($locations); 
			$keys = explode('/',$keys);
			//$reps = $record['reps'];
			$total = $job_count + $clients + $vendors + $payment + $location + $persons +$keys[0];	
			return $total;
	
	}
}

if(!function_exists('sendMailTotalRecordsByUser')){

	function sendMailTotalRecordsByUser($userid){
	 $ci = &get_instance();
		if($userid!="") {
			// echo $userid=19;die;
			$ci->load->model('UniversalModel','UniversalModel');
			$user_information_query = $ci->db->query("SELECT ID,SubscriptionRecord, UserEmail from ".TABLE_USER." WHERE ID = '".$userid."'");
			if( $user_information_query->num_rows > 0 ){			
				$user_information = $user_information_query->first_row('array');
				$total = getSubscriptionRecord($userid);
				//$total = 75;
				$sendMail = false;
				$update_user_info = array();
// echo $user_information['UserEmail']; die;
				if ($total  >= 4 && $total < 6 && $user_information['SubscriptionRecord'] < 4 ) {
					$sendMail = true;
					$update_user_info['SubscriptionRecord'] = 4;
					$ci->UniversalModel->save(TABLE_USER, $update_user_info, 'ID', $userid );
				} elseif ($total  >= 6 && $total < 8 && $user_information['SubscriptionRecord'] >= 4 && $user_information['SubscriptionRecord'] < 6 ) {
					$sendMail = true;
					$update_user_info['SubscriptionRecord'] = 6;
					$ci->UniversalModel->save(TABLE_USER, $update_user_info, 'ID', $userid );
				} elseif ($total  >= 8 && $user_information['SubscriptionRecord'] == 6 ) {
				// }elseif($total  == 100 && $user_information['SubscriptionRecord'] < 100 ){
					$sendMail = true;
					$update_user_info['SubscriptionRecord'] = 8;
					$ci->UniversalModel->save(TABLE_USER, $update_user_info, 'ID', $userid );
				}else {
				}
				// if ($total  >= 75 && $total < 90 && $user_information['SubscriptionRecord'] < 75 ) {
				// 	$sendMail = true;
				// 	$update_user_info['SubscriptionRecord'] = 75;
				// 	$ci->UniversalModel->save(TABLE_USER, $update_user_info, 'ID', $userid );
				// } elseif ($total  >= 90 && $total < 100 && $user_information['SubscriptionRecord'] >= 75 && $user_information['SubscriptionRecord'] < 90 ) {
				// 	$sendMail = true;
				// 	$update_user_info['SubscriptionRecord'] = 90;
				// 	$ci->UniversalModel->save(TABLE_USER, $update_user_info, 'ID', $userid );
				// } elseif ($total  >= 100 && $user_information['SubscriptionRecord'] == 90 ) {
				// // }elseif($total  == 100 && $user_information['SubscriptionRecord'] < 100 ){
				// 	$sendMail = true;
				// 	$update_user_info['SubscriptionRecord'] = 100;
				// 	$ci->UniversalModel->save(TABLE_USER, $update_user_info, 'ID', $userid );
				// }else {
				// }
				// if($total  == 75 && $user_information['SubscriptionRecord']!=75 ){
				// 	$sendMail = true;
				// }elseif($total  == 90 && $user_information['SubscriptionRecord']!=90 ){
				// 	$sendMail = true;
				// }elseif($total  == 100 && $user_information['SubscriptionRecord']!=100 ){
				// 	$sendMail = true;
				// }else {
				// }
				if($sendMail == true) {
					$keysCount = userKeyCountPlan($userid);
					$locationsCount = userLocationCountPlan($userid);
					$keys = !empty($keysCount) ? $keysCount : 0;
					$locations = !empty($locationsCount) ? $locationsCount : 0;
					$totalAmount = $keys*10 + $locations*25;
					// echo $totalAmount; die;
					$Logo = base_url()."themes/default/assets/images/logo1.png";
					$email_text = '<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
					  <tr>
						<td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>'.'Hello,<br><br>You have reached '.$total.' record count.  You will not be billed until you reach '.TOTALFREE_RECORDS.' records.  You are currently using '.$keys.' Keys($10 each) and '.$locations.' Locations($25 each).  Your current plan is set to: $'.number_format($totalAmount, 2).'  You can review your plan or update your payment info on the pricing page
						<br/><br><br/><br>
						<b>Thanks</b><br/><b>Job Capper</b><br/></td>
					  </tr></table>';
					$config = array(
						'mailtype'  => 'html', 
						'charset'   => 'iso-8859-1'
					);
					$config = array(
						'mailtype'  => 'html', 
						'charset'   => 'iso-8859-1'
						);
								
					// The mail sending protocol.
					$config['protocol'] = 'smtp';
					$config['smtp_crypto'] = 'tls';
					// SMTP Server Address for Gmail.
					$config['smtp_host'] = 'ssl://smtp.googlemail.com';
					// SMTP Port - the port that you is required
					$config['smtp_port'] = '465';
					// SMTP Username like. (abc@gmail.com)
					$config['smtp_user'] = 'admin@jobcapper.com';
					// SMTP Password like (abc***##)
					$config['smtp_pass'] = 'Admin123!*';

					$ci->load->library('email', $config);
					$ci->email->set_newline("\r\n");
					$ci->email->initialize($config);
					$ci->email->from(SITE_FROM_EMAIL, SITE_NAME);
					$ci->email->to($user_information['UserEmail']);
					$ci->email->subject('Jobcapper - Subscription Payment Alert');
					$ci->email->message($email_text);
					$ci->email->send();



						// Load email library and passing configured values to email library
						// $this->load->library('email', $config);
						// $this->email->set_newline("\r\n");
						// $this->email->initialize($config);
					
						/* $this->load->library('email');
						$this->email->set_newline("\r\n");
						$this->email->initialize($config); */
						
						// $this->email->from(SITE_FROM_EMAIL, SITE_NAME);
						// $this->email->to($this->input->post('useremail'));
						// $this->email->subject('Verify your email');
						// $this->email->message($email_text);	
						// $this->email->send();
				
				}
				// $update_user_info['SubscriptionRecord'] = $total;
				// $ci->UniversalModel->save(TABLE_USER, $update_user_info, 'ID', $userid );
			}
		}		
	
	}

}











	
	
?>
