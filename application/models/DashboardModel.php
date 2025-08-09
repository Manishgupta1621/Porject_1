<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
class DashboardModel extends CI_Model {
	function MyModel(){
		parent::__construct();
	}

	/**
	* Function Name - getCompanyListByUserID()
	* Function Description  -   Get Company List by Company User
	*/	
	
	public function getCompanyListByUserID($userID = '', $user_location=''){	
						
		$query = $this->db->query("select Username from ".DBNAME.".`".TABLE_USER."` as user where user.ID = '".$userID."' ");
		$userdata = $query->result_array();
		
		//$query = $this->db->query("select ID from ".DBDEMO.".`".TABLE_USER."` as user where user.Username = '".$userdata[0]["Username"]."' ");
		//$demouserdata = $query->result_array();
		
		
		
		// company_user.DeletedBy is NULL and 
		// $whereSearch = "company.ID !=''";	
		$whereSearch = "where company.ID is not NULL";	
		//$whereSearch1 = "where company1.ID is not NULL";	

		//pr($this->session->userdata);
		if($this->session->userdata('UserRoleID') != USER_ROLE_ADMINISTRATOR && $this->session->userdata('UserRoleID') != USER_ROLE_CONTENT_ADMIN) {
			$whereSearch.= " and (company_user.UserID = '".$userID."' or company_key.IssuedTo = '".$userID."' ) ";
			//$whereSearch1.= " and (company_user1.UserID = '".$demouserdata[0]["ID"]."' or company_key1.IssuedTo = '".$demouserdata[0]["ID"]."' )  ";
           
             $whereSearch.= " and (company.Owner = '".$userID."' or company_key.access = '1' ) ";

		}
		
		if($user_location=='show' ){
			$whereSearch.= " and company_user.UserID = '".$userID."' ";
			//$whereSearch1.= " and company_user1.UserID = '".$demouserdata[0]["ID"]."' ";
		}else{
			$whereSearch.= " and company.DeletedBy is NULL";
			//$whereSearch1.= " and company1.DeletedBy is NULL ";
		}
		
		$limit = '';
		if($num != NULL || $offset != NULL){
			$limit = ' limit '.$offset.','.$num;
		}
		
       	$finalquery = "SELECT company.ID as CompanyID, company.Name as CompanyName, company.Owner as CompanyOwner, company.CreatedAt as CreatedAt,company_key.Access as access, '".DBNAME."' as dbname FROM (".DBNAME.".`".TABLE_COMPANY."` AS company) LEFT JOIN ".DBNAME.".`company_user` as company_user ON `company_user`.`CompanyID` = `company`.`ID` LEFT JOIN ".DBNAME.".`company_key` AS company_key ON `company_key`.`CompanyID` = `company`.`ID` ".$whereSearch."  ".$limit;


			/*
				$finalquery = "SELECT company.ID as CompanyID, company.Name as CompanyName, company.Owner as CompanyOwner, company.CreatedAt as CreatedAt, '".DBNAME."' as dbname FROM (".DBNAME.".`".TABLE_COMPANY."` AS company) LEFT JOIN ".DBNAME.".`company_user` as company_user ON `company_user`.`CompanyID` = `company`.`ID` LEFT JOIN ".DBNAME.".`company_key` AS company_key ON `company_key`.`CompanyID` = `company`.`ID` ".$whereSearch." GROUP BY `company`.`ID` 
				UNION SELECT company1.ID as CompanyID, company1.Name as CompanyName, company1.Owner as CompanyOwner, company1.CreatedAt as CreatedAt, '".DBDEMO."' as dbname FROM (".DBDEMO.".`".TABLE_COMPANY."` AS company1) LEFT JOIN ".DBDEMO.".`company_user` as company_user1 ON `company_user1`.`CompanyID` = `company1`.`ID` LEFT JOIN ".DBDEMO.".`company_key` AS company_key1 ON `company_key1`.`CompanyID` = `company1`.`ID` ".$whereSearch1." GROUP BY `company1`.`ID` ".$limit;
			*/
		
		
		//order by company1.Name desc  
		
		$query = $this->db->query($finalquery);
		
		//$query = $this->db->get();
		//echo $this->db->last_query(); exit;
		 //pr($query->result_array()); die();

		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	/**
	* Function Name - getCompanyUsers()
	* Function Description  -   Get Company Users  by Company Wise
	*/	
	
	public function getCompanyUsers($companyID = ''){		
		$this->db->select("user.ID,user.Username,CONCAT(profile.FirstName, ' ', profile.LastName) AS ProfileName,company_user.ID as  CompanyUserID",false);
		$this->db->from(TABLE_COMPANY_USER.' as company_user');
		$this->db->join(TABLE_USER.' AS user', 'company_user.UserID = user.ID and user.DeletedBy is NULL', 'inner');
		$this->db->join(TABLE_PROFILE.' AS profile', 'profile.UserID = user.ID', 'inner');
		$whereSearch = "company_user.DeletedBy is NULL   ";
		$whereSearch.= " and company_user.CompanyID = '".$companyID."' ";
		
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by('user.Username','asc');
		}
		$this->db->group_by('company_user.UserID'); 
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
	/**
	* Function Name - getCompanyActivity()
	* Function Description  -   Get Company Activity List by Company 
	*/	
	
	public function getCompanyActivity($companyID,$offset = '',$num = '',$ExcludedActivityType = ''){
		//pr($this->session->userdata);
		$excludeIds = '0,';
		if(is_array($ExcludedActivityType) && count($ExcludedActivityType)){			
			foreach($ExcludedActivityType as $val){				
				$excludeIds.=$val.",";
			}	
		}
		$excludeIds = rtrim($excludeIds,",");
		$this->db->select("company_activity.CompanyID,company_activity.CompanyActivityType,company_activity.UserID,company_activity.Action,company_activity.Object,company_activity.ObjectID,company_activity.Datetime,
		activity_type.Name,user.Username,CONCAT(profile.FirstName, ' ', profile.LastName) AS ProfileName
		",false);
		$this->db->from(TABLE_COMPANY_ACTIVITY. ' as company_activity');
		$this->db->join(TABLE_COMPANY_ACTIVITY_TYPE.' AS activity_type', 'company_activity.CompanyActivityType = activity_type.ID', 'inner');
		$this->db->join(TABLE_USER.' AS user', 'company_activity.UserID = user.ID', 'inner');
		$this->db->join(TABLE_PROFILE.' AS profile', 'profile.UserID = user.ID', 'inner');
		$whereSearch = "company_activity.ID IS NOT NULL";
		$whereSearch.= " and company_activity.Datetime >= ( CURDATE() - INTERVAL 10 DAY )";
		$whereSearch.= " and company_activity.CompanyID='".$companyID."'";
		//$whereSearch.= " and company_activity.CompanyActivityType NOT IN(".$excludeIds.")";
		//$whereSearch.= " and company_activity.UserID!='".$this->session->userdata('user_id')."'";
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
	
	/**
	* Function Name - getJobsByCompanyID()
	* Function Description  -   Get Company List by Company User
	*/
	public function getJobsByCompanyID($companyID = ''){
		 $currentMonthRec = date("F");	
		 $LastMonthRec = date("F",strtotime("-1 Months"));
		 
		if($currentMonthRec=='January') {			
			$condition = " and (MONTHNAME(payment.Date) = '".$currentMonthRec."'  and 
			YEAR(payment.Date)=".date("Y").") OR  (MONTHNAME(payment.Date) = '".$LastMonthRec."'  and 
			YEAR(payment.Date)=".date("Y",strtotime("-1 Year")).")";
		}else {			
			$condition = " and MONTHNAME(payment.Date) IN ('".$LastMonthRec."','".$currentMonthRec."') and 
			YEAR(payment.Date)=".date("Y");
		}
		$sql = "select payment.Amount,payment.Date, MONTHNAME(payment.Date) as PaymentMonth,job.ID,payment.EntityID,payment.Direction,client.EntityID as C,vendor.EntityID as V,person_subcontractor.EntityID as S,miscellaneous.EntityID as M,payment.JobBaseEntityID,payment_settings.OverheadCosts from 
		".TABLE_JOB." as job
left join  ".TABLE_JOB_BASE." AS job_base on job_base.ID  = job.JobBaseID
left join  ".TABLE_PAYMENT_SETTINGS." as payment_settings on payment_settings.ID  = job_base.PaymentSettingsID
left join  ".TABLE_PAYMENT." as  payment on payment.JobBaseEntityID  = job_base.EntityID and payment.DeletedBy IS NULL
left join  ".TABLE_CLIENT."   as client on payment.EntityID  = client.EntityID
left join  ".TABLE_VENDOR." as vendor on payment.EntityID  = vendor.EntityID
left join 
(
    select person_subcontractor.EntityID
    from ".TABLE_PERSON." as person_subcontractor
    inner join ".TABLE_PERSON_ROLE." as person_role on person_role.PersonID = person_subcontractor.ID and person_role.CompanyRoleID = '".COMPANY_ROLE_SUBCONTRACTOR."'
    group by  person_subcontractor.ID
) as person_subcontractor on payment.EntityID  = person_subcontractor.EntityID 
left join  ".TABLE_MISCELLANEOUS." on payment.EntityID  = miscellaneous.EntityID
where job.CompanyID = '".$companyID."' ".$condition;
		$query = $this->db->query($sql);
		return  $query->result_array();
		
	}
	
	/**
	* Function Name - getCompanyActivityByType()
	* Function Description  -   get Company Activity By Type
	*/
	public function getCompanyActivityByType($companyID,$activityTypeIds,$offset = '',$num = '',$SearchWithUserID = 'No',$UserIds = ''){		
		$this->db->select("company_activity.CompanyID,company_activity.CompanyActivityType,company_activity.UserID,company_activity.Action,company_activity.Object,company_activity.ObjectID,company_activity.Datetime,
		activity_type.Name,user.Username,CONCAT(profile.FirstName, ' ', profile.LastName) AS ProfileName
		",false);
		$this->db->from(TABLE_COMPANY_ACTIVITY. ' as company_activity');
		$this->db->join(TABLE_COMPANY_ACTIVITY_TYPE.' AS activity_type', 'company_activity.CompanyActivityType = activity_type.ID', 'inner');
		$this->db->join(TABLE_USER.' AS user', 'company_activity.UserID = user.ID', 'inner');
		$this->db->join(TABLE_PROFILE.' AS profile', 'profile.UserID = user.ID', 'inner');
		$whereSearch = "company_activity.ID IS NOT NULL";
		$whereSearch.= " and company_activity.CompanyID='".$companyID."'";
		if($activityTypeIds!="0" && $activityTypeIds!="") {
			$whereSearch.= " and company_activity.CompanyActivityType IN (".$activityTypeIds.")";
		}		
		if($UserIds!="0" && $UserIds!="") {
			$whereSearch.= " and company_activity.UserID IN (".$UserIds.")";
		}
		if($SearchWithUserID=='No'){
			$whereSearch.= " and company_activity.UserID!='".$this->session->userdata('user_id')."'";
		}		
		$this->db->where($whereSearch);		
		$this->db->order_by('company_activity.Datetime','desc');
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
	* Function Name - TopSalesPerson()
	* Function Description  -   Top Sales Person
	*/
	
	public function TopSalesPerson($companyID = '',$timeDuration = ''){		
		if($timeDuration=='day'){
			$conditionforTime = 'and payment.Date > DATE_SUB(NOW(), INTERVAL 1 DAY)';
		}elseif($timeDuration=='week'){
			$conditionforTime = 'and payment.Date > DATE_SUB(NOW(), INTERVAL 1 Week)';
		}elseif($timeDuration=='month'){
			$conditionforTime = 'and payment.Date > DATE_SUB(NOW(), INTERVAL 1 Month)';
		}elseif($timeDuration=='year'){
			$conditionforTime = 'and payment.Date > DATE_SUB(NOW(), INTERVAL 1 YEAR)';
		}else {
			$conditionforTime = '';
		}	
		/*$sql = "SELECT 
				person.FirstName,
				person.LastName,
				company.Name as CompanyName,
				SUM(payment.Amount) as TotalSales FROM person 
				INNER JOIN payment as payment ON payment.EntityID = person.EntityID 
				INNER JOIN company as company ON company.ID = person.CompanyID 
				INNER JOIN job_base as job_base ON job_base.EntityID = payment.JobBaseEntityID
				INNER JOIN job as job ON job.JobBaseID = job_base.ID 
				where payment.EntityType = 'SLR' and payment.DeletedBy IS NULL ".$conditionforTime." 
			GROUP BY person.ID ORDER BY SUM(payment.Amount) DESC LIMIT 0,10";*/
			//$query = $this->db->query($sql);
			//echo $this->db->last_query();die;
			//return  $query->result_array();
		$this->db->select("person.FirstName,
				person.LastName,
				company.Name as CompanyName,
				SUM(payment.Amount) as TotalSales",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_PAYMENT.' AS payment', 'payment.JobBaseEntityID = jobbase.EntityID', 'inner');			
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.'', 'left');
		$this->db->join(TABLE_PERSON.' AS person', 'job_assignment.PersonID = person.ID  and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.' and job_assignment.JobID = job.ID and person.EntityID = payment.EntityID  ', 'left');
		$this->db->join(TABLE_COMPANY.' AS company', 'person.CompanyID = company.ID', 'inner');	
		$whereSearch = "jobbase.DeletedBy is NULL and payment.DeletedBy is NULL and payment.EntityType = 'SLR' ".$conditionforTime;				
			
		$whereSearch.= " and person.CompanyID = '".$this->session->userdata('CompanyID')."'";
			
		
		$this->db->where($whereSearch);		
		$this->db->order_by('SUM(payment.Amount)','DESC');
		$this->db->group_by('person.ID'); 
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();
		//echo $this->db->last_query()."<br><br>####<br>";//die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}		
	}
	
	/**
	* Function Name - TopSalesPersonBackup()
	* Function Description  -   Top Sales Person Backup 
	*/
	function TopSalesPersonBackup(){		
		/*$sql = "SELECT 
				person.FirstName,
				person.LastName,
				company.Name as CompanyName,
				SUM(payment.Amount) as TotalSales FROM person 
				INNER JOIN payment as payment ON payment.EntityID = person.EntityID 
				INNER JOIN company as company ON company.ID = person.CompanyID 
				INNER JOIN job_base as job_base ON job_base.EntityID = payment.JobBaseEntityID
				INNER JOIN job as job ON job.JobBaseID = job_base.ID
				where payment.EntityType = 'SLR' and payment.DeletedBy IS NULL ".$conditionforTime." 
			GROUP BY person.ID ORDER BY SUM(payment.Amount) DESC LIMIT 0,10";*/
			//$query = $this->db->query($sql);
			//echo $this->db->last_query();die;
			//return  $query->result_array();
	}
	
	
	
	/**
	* Function Name - getSalesperson()
	* Function Description  -   Get All Sales person
	*/
	public function AssignedSalesPersonList($SortingOrder = 'asc'){
		$this->db->select("person.ID as PersonID,						
							person.FirstName,
							person.LastName,
							person.EntityID,
							CONCAT(person.FirstName, ' ', person.LastName) AS SalePersonName,
							salesperson.ID as salespersonID,manager_relationship.EmployeeID,
							CONCAT(manager.FirstName, ' ', manager.LastName) AS ManagerName,
							manager_relationship.ManagerID",FALSE);
		$this->db->from(TABLE_PERSON.' AS person');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'salesperson.PersonID = person.ID', 'inner');
		$this->db->join(TABLE_MANAGER_RELATIONSHIP.' AS manager_relationship', 'manager_relationship.EmployeeID = salesperson.PersonID', 'left');
		$this->db->join(TABLE_PERSON.' AS manager', 'manager_relationship.ManagerID = manager.ID', 'left');
		$whereSearch = "person.DeletedBy is NULL";
		$whereSearch.= " and person.CompanyID = '".$this->session->userdata('CompanyID')."'";
			
		
		$this->db->where($whereSearch);
		$this->db->order_by('person.FirstName',$SortingOrder);
		$this->db->group_by('person.ID');
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}	
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
		//pr($query->result_array());die;
			return $query->result_array();
		}else{
			return false;
		}
	}
	
	
## End Extend   

}
