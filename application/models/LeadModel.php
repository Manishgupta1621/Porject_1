<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class LeadModel extends CI_Model {
	function MyModel(){
		parent::__construct();
	}
	/**
	* Function Name - searchJob()
	* Function Description  -   search Job for Auto Complete
	*/		public function searchJob($postData = '',$offset = '0',$num = ''){
		$UserCompanyRoleList = $this->getPersonRoleList();	
			
		$this->db->select("jobbase.Name,job.JobNumber",false);
		$this->db->from(TABLE_JOB_BASE. ' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID', 'left');
		$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID  ', 'left');
		
		$whereSearch = "jobbase.DeletedBy is NULL and  scenario.JobID  is NULL  ";
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
				//pr($this->session->userdata);die;
			if($this->session->userdata('UserRoleID')==USER_ROLE_PROFESSIONAL_USER) {
				
				$whereSearch.= " and job.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
			}else {
				
				if(isset($UserCompanyRoleList) && count($UserCompanyRoleList)>0 && is_array($UserCompanyRoleList)){
					$SearhRoleJob =  '';
					$i = 1;
					foreach($UserCompanyRoleList as $roleList){
						if($i!=1){
							$SearhRoleJob.= ' OR ';
						}						
						if($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER){
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON){
							$SearhRoleJob.= "  ( job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SUBCONTRACTOR."' )";
						}else {
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
							
						}
					$i++;	
					}
					if($SearhRoleJob!=""){
						$SearhRoleJob = 'and ( '.$SearhRoleJob.' )';
					}
					
					$whereSearch.=$SearhRoleJob;	
					//pr($UserCompanyRoleList);die;
				}
			}
		}
		

		if(isset($postData['Name']) && $postData['Name']!="") {			
		$whereSearch.= " and jobbase.Name like '".cleanStr($postData['Name'])."%'";	
		}

		if(isset($postData['JobNumber']) && $postData['JobNumber']!="") {	
		$whereSearch.= " and job.JobNumber like '".$postData['JobNumber']."%'";	
		}

		$this->db->where($whereSearch);		
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}

	//	$this->db->group_by('person.ID'); 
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
	* Function Name - getJobs()
	* Function Description  -   Get All Jobs Details With Searching and Sorting
	*/
	public function getJobs($offset = '',$num = '', $order_by = '',$postData = null,$UserCompanyRoleList = null){		

		$this->db->select("job.JobPreset,jobbase.Name,(SELECT sum(Amount) FROM ".TABLE_PAYMENT."  WHERE JobBaseEntityID = jobbase.EntityID AND Direction='Received' AND  DeletedBy is NULL) As ClientPayment,(SELECT count(PersonID) FROM ".TABLE_JOB_ASSIGNMENT." as ja inner join ".TABLE_PERSON." as ja_person on ja_person.ID = ja.PersonID and ja_person.DeletedBy IS NULL  WHERE ja.JobID = job.ID AND ja.RoleID = '".COMPANY_ROLE_SALEPERSON."') As SalesPersonCount,jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.CreatedAt,				jobbase.EntityID,jobbase.Name as JobbaseName,job.JobNumber,job.ID as JoBID,job.JobBaseID,job.CompanyID,job.ClaimNumber,job.ClientID,job.JobStatus_ID,job.CapDate,scenario.JobID as scenarioJobID,scenario.JobBaseID as scenarioJobBaseID,job_note.Note,	job_assign_salesperson.ID as SalePersonID,CONCAT(job_assign_salesperson.FirstName, ' ', job_assign_salesperson.LastName) AS SalePersonName,                                CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,								GROUP_CONCAT(job_assign_salesperson.FirstName, ' ', job_assign_salesperson.LastName SEPARATOR ',') as AssignedSalePersonName",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.'', 'left');
		$this->db->join(TABLE_PERSON.' AS job_assign_salesperson', 'job_assignment.PersonID = job_assign_salesperson.ID  and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.' and job_assignment.JobID = job.ID and job_assign_salesperson.DeletedBy IS NULL ', 'left');	
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_COMPANY.' AS company', 'job.CompanyID = company.ID', 'inner');
		$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID  ', 'left');
		$this->db->join(TABLE_INSURANCE_ADJUSTER.' as insuranceadjuster', 'job.InsuranceAdjusterID = insuranceadjuster.ID', 'left');
		$this->db->join(TABLE_INSURANCE_COMPANY.' as insurancecompany', 'insuranceadjuster.InsuranceCompanyID = insurancecompany.CompanyID', 'left');
		$this->db->join(TABLE_JOB_NOTE.' AS job_note', 'job_note.JobID = job.ID and job_note.DeletedBy is NULL  ', 'left');
		$whereSearch = "jobbase.DeletedBy is NULL and  scenario.JobID  is NULL   ";
		$whereSearch.= " and job.CompanyID = '".$this->session->userdata('CompanyID')."'";
		$activeJobListStatus = $this->config->item('activeJobListStatus');
		$activeJobStatusID = '';
		foreach($activeJobListStatus as $key=>$value){
			$activeJobStatusID.=$value.',';
		}
		$activeQuery = true;
		$activeJobStatusID = rtrim($activeJobStatusID,',');
		if(isset($postData['showleads']) && $postData['showleads']=="on") {
			$whereSearch.= " and  job.JobStatus_ID = '".JOB_STATUS_LEAD."'";
			$activeQuery = false;
		}else {
			/*$whereSearch.= " and  job.JobStatus_ID !='".JOB_STATUS_LEAD."'";
			$whereSearch.= " and  job.JobStatus_ID  IN (".$activeJobStatusID.")";	*/	
		}
		if(isset($postData['search_all_jobs']) && $postData['search_all_jobs']=="on") {
			$activeQuery = false;
		}
		if(isset($postData['showalljob']) && $postData['showalljob']=="on") {
			$activeQuery = false;
		}
		if(isset($postData['showactives']) && $postData['showactives']=="on") {
			$whereSearch.= " and  job.JobStatus_ID  IN (".$activeJobStatusID.")";
		}
		if(isset($postData['CompanyID']) && $postData['CompanyID']!="") {
			$whereSearch.= " and  job.CompanyID = '".$postData['CompanyID']."'";
		}
		if(isset($postData['keyword']) && $postData['keyword']!="") {
			$whereSearch.= " and  client.FirstName like  '".$postData['keyword']."%'";
		}
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			if($this->session->userdata('UserRoleID')==USER_ROLE_PROFESSIONAL_USER) {
				$whereSearch.= " and job.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
			}else {
							
				if(isset($UserCompanyRoleList) && count($UserCompanyRoleList)>0 && is_array($UserCompanyRoleList)){
					$SearhRoleJob =  '';
					$i = 1;
					foreach($UserCompanyRoleList as $roleList){
						if($i!=1){
							$SearhRoleJob.= ' OR ';
						}						
						if($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER){
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON){
							$SearhRoleJob.= "  ( job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SUBCONTRACTOR."' )";
						}else {
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}
					$i++;	
					}
					if($SearhRoleJob!=""){
						$SearhRoleJob = 'and ( '.$SearhRoleJob.' )';
					}
					
					$whereSearch.=$SearhRoleJob;	
					//pr($UserCompanyRoleList);die;
				}			
			}


		}
		if(isset($postData['client']) && $postData['client']!="") {	
				$whereSearch.=  " and job.ClientID = '".$postData['client']."'";
				$activeQuery = false;
		}
		if(isset($postData['showcappeds']) && $postData['showcappeds']=="on") {
			$whereSearch.= " and  job.JobStatus_ID = '".JOB_STATUS_CAPPED."'";
			$activeQuery = false;	
		}
		if(isset($postData['job_status']) && $postData['job_status']!="" && $postData['job_status']!="Filter Job Status") {
			$whereSearch.= " and  job.JobStatus_ID = '".$postData['job_status']."'";
			$activeQuery = false;
		}
		if(isset($postData['job_status_advance']) && $postData['job_status_advance']!="" && $postData['job_status_advance']!="Filter Job Status") {
			$whereSearch.= " and  job.JobStatus_ID = '".$postData['job_status_advance']."'";
			$activeQuery = false;
		}

		if(isset($postData['manager']) && $postData['manager']!="") {
			$whereSearch.= " and job_assignment.PersonID = '".$postData['manager']."' and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."'";
			$activeQuery = false;	
		}

		if(isset($postData['sales_person']) && $postData['sales_person']!="") {
			/*$whereSearch.= " and jobbase.SalespersonID = '".$postData['sales_person']."'";*/			
			$whereSearch.= " and job_assignment.PersonID = '".$postData['sales_person']."' and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."'";
			$activeQuery = false;	
		}
		if(isset($postData['claim']) && $postData['claim']!="") {	
			$whereSearch.= " and job.ClaimNumber = '".$postData['claim']."'";
			$activeQuery = false;
		}
		 if(isset($postData['adjustor']) && $postData['adjustor']!="") {	
		 	/*$whereSearch.= " and job.InsuranceAdjusterID = '".$postData['adjustor']."'";*/
			$whereSearch.= " and job_assignment.PersonID = '".$postData['manager']."' and job_assignment.RoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."'";
			$activeQuery = false;	
		}
		if(isset($postData['job_no']) && $postData['job_no']!="") {	
			$whereSearch.= " and job.JobNumber like '%".$postData['job_no']."%'";
			$activeQuery = false;	
		}
		if(isset($postData['ins_company']) && $postData['ins_company']!="") {	
			$whereSearch.= " and insurancecompany.Name like '%".$postData['ins_company']."%'";
			$activeQuery = false;	
		}
		if((isset($postData['start_date']) && $postData['start_date']!="") && (isset($postData['end_date']) && $postData['end_date']!="") )   {
		//echo $postData['start_date'];
		$start_date_format = DateTime::createFromFormat('d/m/y', $postData['start_date']);
		$postData['start_date'] = $start_date_format->format($this->config->item('sitedatedbrev'));
		$end_date_format = DateTime::createFromFormat('d/m/y', $postData['end_date']);
		$postData['end_date'] = $end_date_format->format($this->config->item('sitedatedbrev'));
			//echo $your_date = date("m-d-Y", $postData['start_date']); die;
		//	$myDateTime = DateTime::createFromFormat('m-d-Y', $postData['start_date']);
			//echo $newDateString = $myDateTime->format('m/d/Y');
			$whereSearch.= " and jobbase.CreatedAt between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime($postData['end_date']))."'";
			$activeQuery = false;	
		}

		if(isset($postData['notes']) && $postData['notes']!="") {	
			$whereSearch.=  " and job_note.Note like '%".$postData['notes']."%'";
			$activeQuery = false;
		}
		if(isset($postData['client_first_name']) && $postData['client_first_name']!="") {
			$whereSearch.=  " and client.FirstName like '%".$postData['client_first_name']."%' and client.DeletedBy is NULL";
			$activeQuery = false;	
		}
		if(isset($postData['client_last_name']) && $postData['client_last_name']!="") {	
			$whereSearch.=  " and client.LastName like '%".$postData['client_last_name']."%' and  client.DeletedBy is NULL";
			$activeQuery = false;
		}
		/*if(isset($postData['client_job']) && $postData['client_job']!="") {
			if(isset($postData['client']) && $postData['client']!="") {	
				$whereSearch.=  " and job.ClientID = '".$postData['client']."'";
					$activeQuery = false;					
			}
		}*/
		if(isset($postData['client_job']) && $postData['client_job']!="") {

			$whereSearch.=  " and ( (client.FirstName like '%".$postData['client_job']."%') OR  (client.LastName like '%".$postData['client_job']."%') OR (job.JobNumber like '%".$postData['client_job']."%') OR (job.JobPreset like '%".$postData['client_job']."%') OR  (CONCAT( job.JobPreset,  '-', job.JobNumber ) LIKE  '%".$postData['client_job']."%') OR  (CONCAT( client.FirstName,' ', client.LastName ) LIKE  '%".$postData['client_job']."%') ) and  client.DeletedBy is NULL";

			$activeQuery = false;

		}		
		if(isset($postData['job_number']) && $postData['job_number']!="") {
			$whereSearch.= " and job.JobNumber like '%".$postData['job_number']."%'";
			$activeQuery = false;	 
		}
		if((isset($postData['amount_start']) && $postData['amount_start']!="" && $postData['amount_end']=="") )   {
			$whereSearch.= " and jobbase.ContractAmount >=  '".$postData['amount_start']."'";
		}
		if((isset($postData['amount_start']) && $postData['amount_start']!="") && (isset($postData['amount_end']) && $postData['amount_end']!="") )   {
			$whereSearch.= " and jobbase.ContractAmount between  '".$postData['amount_start']."' and '".$postData['amount_end']."'";
		}		
		$whereSearch.= " and  job.JobStatus_ID   = '".JOB_STATUS_LEAD."'";
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('job.ID'); 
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
	public function getJob($JobID = null){
		$this->db->select(" 	jobbase.Name,jobbase.PaymentSettingsID,jobbase.ContractAmount,
								jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,
								jobbase.Permit,job.CapDate,job.ClaimNumber,
								jobbase.EntityID,job.JobNumber,job.ID as JobID,job.JobBaseID,job.CompanyID,job.ClientID,job.InsuranceAdjusterID,CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,client.Email as ClientEmail,jobbase.SalespersonID,jobstatus.Name as  JobStatusName,job.ManagerID,job.CapDate,insurancecompany.Name as InsurancecompanyName,insurancecompany.EmailAddress as InsurancecompanyEmailAddress,paymentsettings.CommissionOnProfit, paymentsettings.CommissionOnGross,paymentsettings.ManagementFee,paymentsettings.OverheadCosts,paymentsettings.DrawOnClientPayments,paymentsettings.DrawOnContractAmount,AdjustorPerson.FirstName,AdjustorPerson.LastName,person.ID as SalePersonID,CONCAT(person.FirstName, ' ', person.LastName) AS SalePersonName,CONCAT(manager.FirstName, ' ', manager.LastName) AS ManagerName,CONCAT(AdjustorPerson.FirstName, ' ', AdjustorPerson.LastName) AS AdjustorPersonName,jobstatus.Name,AdjustorPerson.ID as AdjustorPersonID,
								AdjustorPerson.EmailAddress as AdjustorPersonEmailAddress,
								job.JobStatus_ID",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS paymentsettings', 'jobbase.PaymentSettingsID = paymentsettings.ID ', 'inner');
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_INSURANCE_ADJUSTER.' AS insuranceadjuster', 'job.InsuranceAdjusterID = insuranceadjuster.ID', 'left');
		$this->db->join(TABLE_PERSON.' AS  AdjustorPerson','insuranceadjuster.PersonID = AdjustorPerson.ID', 'left');
		$this->db->join(TABLE_INSURANCE_COMPANY.' AS insurancecompany', 'insuranceadjuster.InsuranceCompanyID = insurancecompany.ID', 'left');
		$this->db->join(TABLE_COMPANY.' AS company', 'job.CompanyID = company.ID', 'left');
		$this->db->join(TABLE_JOB_STATUS.' AS jobstatus', 'job.JobStatus_ID = jobstatus.ID', 'left');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'left');
		$this->db->join(TABLE_PERSON.' AS manager', 'job.ManagerID = manager.ID', 'left');
		$this->db->join(TABLE_PERSON.' AS person', 'salesperson.PersonID = person.ID  ', 'left');
		$whereSearch = "jobbase.DeletedBy is NULL and jobbase.ID =  '".$JobID."'";
		$this->db->where($whereSearch);
		$query = $this->db->get();
		//echo $this->db->last_query();
		//echo "<br>"; die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	/**
	* Function Name - getSalesperson()
	* Function Description  -   Get All Sales person
	*/
	public function getSalesperson($offset = '',$num = '', $order_by = '',$postData = null){
		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,person.EntityID,CONCAT(person.FirstName, ' ', person.LastName) AS SalePersonName,salesperson.ID as salespersonID",FALSE);
		$this->db->from(TABLE_PERSON.' AS person');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'salesperson.PersonID = person.ID', 'inner');
		$whereSearch = "person.DeletedBy is NULL";
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
		}
		$this->db->where($whereSearch);
		$this->db->order_by('person.FirstName','ASC');
		$this->db->group_by('person.ID');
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
	* Function Name - getManager()
	* Function Description  -   Get All Manager
	*/
		public function getManager($offset = '',$num = '', $order_by = '',$postData = null){

			$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS ManagerName,person.EntityID",FALSE);
			$this->db->from(TABLE_PERSON.' AS person');
			$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');	
			$whereSearch = "person.DeletedBy is NULL ";		
			$whereSearch.= " and  person_role.CompanyRoleID = '".COMPANY_ROLE_MANAGER."'";
			if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
				/*$whereSearch.=" and person.CompanyID IN(select CompanyID from company_user where UserID = '".$this->session->userdata("user_id")."')  ";*/
				$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
			}
			$this->db->where($whereSearch);
			$this->db->order_by('person.FirstName','ASC');
			$this->db->group_by('person.ID'); 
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
	* Function Name - getInsuranceAdjustor()
	* Function Description  -   Get All Insurance Adjustor
	*/
	public function getInsuranceAdjustor($offset = '',$num = '', $order_by = '',$postData = null){
		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,
		CONCAT(person.FirstName, ' ', person.LastName) AS Name,person.EntityID,insuranceadjuster.ID as insuranceadjusterID",FALSE);
		$this->db->from(TABLE_PERSON.' AS person');
		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');
		$this->db->join(TABLE_INSURANCE_ADJUSTER.' AS insuranceadjuster', 'insuranceadjuster.PersonID = person.ID', 'inner');	
		$whereSearch = "person.DeletedBy is NULL ";	
		$whereSearch.= " and  person_role.CompanyRoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."'";
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			/*$whereSearch.= " and person.CompanyID IN(select CompanyID from company_user where UserID = '".$this->session->userdata("user_id")."')  ";*/
			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
		}
		$this->db->where($whereSearch);
		$this->db->order_by('person.FirstName','ASC');
		$this->db->group_by('person.ID'); 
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
	* Function Name - getClient()
	* Function Description  -   Get All Clients
	*/
     public function getClient($offset = '',$num = '', $order_by = '',$postData = null){
		$this->db->select("client.ID as ClientID,CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,client.EntityID, client.Note,",FALSE);
		$this->db->from(TABLE_CLIENT.' AS client');
		$whereSearch = "client.DeletedBy is NULL ";		
		$whereSearch.= " and  client.ID IS NOT NULL ";
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			$whereSearch.= " and client.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
		}
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('client.ID'); 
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
	* Function Name - getClient()
	* Function Description  -   Get All Clients
	*/
     public function SearchClient($postData,$offset = '',$num = ''){
		$this->db->select("client.ID as ClientID,client.FirstName,client.LastName,CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,client.EntityID, client.Note",FALSE);
		$this->db->from(TABLE_CLIENT.' AS client');
		$whereSearch = "client.DeletedBy is NULL ";	
		$whereSearch.= " and  client.ID IS NOT NULL ";
		if(isset($postData['FirstName']) && $postData['FirstName']!="") {
			 $whereSearch.= " and client.FirstName like '".$postData['FirstName']."%' ";
		}
		if(isset($postData['LastName']) && $postData['LastName']!="") {
			 $whereSearch.= " and client.LastName like '".$postData['LastName']."%' ";
     	 }
		if(isset($postData['Name']) && $postData['Name']!="") {
			 $whereSearch.= " and (client.FirstName like '".$postData['Name']."%' or client.LastName like '".$postData['Name']."%') ";
		}
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			$whereSearch.= " and client.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
		}
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('client.ID'); 
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		//echo $this->db->last_query();die;
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	/**
	* Function Name - getJobStatus()
	* Function Description  -   Get All Job Status
	*/
     public function getJobStatus(){
		$this->db->select("jobstatus.ID as JobStatusID,jobstatus.Name AS JobStatusName,",FALSE);
		$this->db->from(TABLE_JOB_STATUS.' AS jobstatus');
		$whereSearch = "jobstatus.DeletedBy is NULL ";	
		$whereSearch.= " and  jobstatus.ID IS NOT NULL ";
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('jobstatus.ID');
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
	* Function Name - updaterecord()
	* Function Description  -   Update Job Details
	*/
	public function updaterecord($table,$columns,$where){
			$this->db->where($where);
			$result = $this->db->update($table, $columns);
	}
	/**
	* Function Name - updaterecord()
	* Function Description  -   Save Job Details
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
	/**
	* Function Name - getRecords()
	* Function Description  -   get Records
	*/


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
		}
		$query = $this->db->get($table); 	

		if($query->num_rows() > 0 ){ 
			return $query->result_array();
		}else{ 
			return false;
		}
	}


	/**
	* Function Name - getRecord()
	* Function Description  -   get a single record
	*/
	public function getRecord($table, $where = NULL,$order_by=NULL, $num = NULL, $offset = NULL, $search = NULL){ 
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
		
		}		
		$query = $this->db->get($table); 
		if($query->num_rows() > 0 ){ 
			return $query->row();
		}else{ 
			return false;
		}
	}
	

	/**
	* Function Name - deleteRecord()
	* Function Description  -  Delete Record
	*/
	public function deleteRecord($table, $where = array()){
		$this->db->where($where);
		$res = $this->db->delete($table); 
		if($res)
			return TRUE;
		else
			return FALSE;
	}
	/**
	* Function Name - checkUniqueIdForUpdate()
	* Function Description  -  check Unique Id For Update
	*/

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

	/**
	* Function Name - checkRecord()
	* Function Description  -  Check Records already Exists or not
	*/
	public function checkRecord($table, $where = array()){ 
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
	* Function Name - getUserJobs()
	* Function Description  -   Get user Jobs Details With Searching and Sorting
	*/
	public function getUserJobs($order_by = '',$id = null){
		    $this->db->select("jobbase.Name,job.ID as JOBID,job.JobAddress,job.JobLabel,jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,jobbase.Permit,job.ClaimNumber,paymentsettings.CommissionOnProfit,paymentsettings.CommissionOnGross,paymentsettings.ManagementFee,paymentsettings.OverheadCosts,paymentsettings.DrawOnClientPayments,paymentsettings.DrawOnContractAmount,job.JobNumber,job.JObPreset,job.JobBaseID,job.CompanyID,jobbase.SalespersonID,job.ManagerID,  job.ClientID,job.CapDate,job.InsuranceAdjusterID,	person.FirstName,person.LastName,job.JobStatus_ID,CONCAT(person.FirstName, ' ', person.LastName) AS SalePersonName,CONCAT(manager.FirstName, ' ', manager.LastName) AS ManagerName,client.FirstName AS ClientName,address.AddressLine1,address.AddressLine2,
			address.City,address.State,address.Zip",false);
		$this->db->from(TABLE_JOB_BASE .' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_COMPANY.' AS company', 'job.CompanyID = company.ID', 'inner');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'left');
		$this->db->join(TABLE_PERSON.' AS manager', 'job.ManagerID = manager.ID', 'left');
		$this->db->join(TABLE_PERSON.' AS person', 'salesperson.PersonID = person.ID  ', 'left');
		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS paymentsettings', 'paymentsettings.ID = jobbase.PaymentSettingsID', 'left');
		$this->db->join(TABLE_ADDRESS.' AS address', 'job.JobAddress = address.ID  ', 'left');
		$this->db->where( array('jobbase.ID'=>$id) );		
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$query = $this->db->get();
		//echo $this->db->last_query()."<br><br>";
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}

	}
     /**
	 * Function Name - getClientPayment()
	* Function Description  -  Get Client Payment according Job
	*/
  	public function getClientPayment($jobbaseEntityId = null){ 
		$this->db->select("payment.ID,payment.JobBaseEntityID,payment.Date,client.FirstName,payment.Quantity,payment.Each,
		payment.Amount,payment.Direction,payment.CheckNum,payment.Note,payment.EntityID,",false);
		$this->db->from(TABLE_PAYMENT.' AS payment');
		$this->db->join(TABLE_CLIENT.' AS client', 'client.EntityID = payment.EntityID', 'inner');
		$whereSearch = "payment.JobBaseEntityID =  '".$jobbaseEntityId."'";
		$whereSearch.= " and payment.DeletedBy is NULL";
		$this->db->where($whereSearch);
		$query = $this->db->get();
		//echo $this->db->last_query().'<br><br>'; die;
		if( $query->num_rows() > 0 ){
				return $query->result_array();
		}else{
				return false;
		}
	}
	/**
	* Function Name - getVendorPayment()
	* Function Description  -  Get Vendor Payment according Job
	*/
	public function getVendorPayment($jobbaseEntityId = null){ 
		$this->db->select("payment.ID,payment.JobBaseEntityID,payment.Date,vendor.Name,payment.Quantity,payment.Each,	payment.Amount,payment.Direction,payment.CheckNum,payment.Note,payment.EntityID,",false);
		$this->db->from(TABLE_PAYMENT.' AS payment');
		$this->db->join(TABLE_VENDOR.' AS vendor', 'vendor.EntityID = payment.EntityID', 'inner');
		$whereSearch = "payment.JobBaseEntityID =  '".$jobbaseEntityId."'";
		$whereSearch.= " and payment.DeletedBy is NULL";
		$this->db->where($whereSearch);
		$query = $this->db->get();
		//echo $this->db->last_query().'<br><br>';
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
	}
	/**
	* Function Name - getMiscellaneousPayment()
	* Function Description  -  Get miscellaneous Payment according Job
	*/
	public function getMiscellaneousPayment($jobbaseEntityId = null){ 
		$this->db->select("payment.ID,payment.JobBaseEntityID,payment.Date,miscellaneous.Name,payment.Quantity,payment.Each,payment.Amount,payment.Direction,payment.CheckNum,payment.Note,payment.EntityID,",false);
		$this->db->from(TABLE_PAYMENT.' AS payment');
		$this->db->join(TABLE_MISCELLANEOUS.' AS miscellaneous ', 'miscellaneous.EntityID = payment.EntityID', 'inner');
		$whereSearch = "payment.JobBaseEntityID =  '".$jobbaseEntityId."'";
		$whereSearch.= " and payment.DeletedBy is NULL";
		$this->db->where($whereSearch);
		$query = $this->db->get();
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
	}
	 /**
	* Function Name - getSubContractorPayment()
	* Function Description  -  Get SubContractor Payment according Job
	*/
	public function getSubContractorPayment($jobbaseEntityId = null){ 
		$this->db->select("payment.ID,payment.JobBaseEntityID,payment.Date,payment.Quantity,payment.Each,
		payment.Amount,payment.Direction,payment.CheckNum,payment.Note,payment.EntityID,person.FirstName,
		person.LastName,person.IsInstaller,CONCAT(person.FirstName, ' ', person.LastName) AS Name",false);
		$this->db->from(TABLE_PAYMENT.' AS payment');
		$this->db->join(TABLE_PERSON.' AS person', 'person.EntityID = payment.EntityID', 'inner');
		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');	
		$whereSearch = "person.DeletedBy is NULL ";		
		$whereSearch.= " and  person_role.CompanyRoleID = '".COMPANY_ROLE_SUBCONTRACTOR."'";
		$whereSearch.= "and payment.JobBaseEntityID = '".$jobbaseEntityId."'";
		$whereSearch.= " and payment.DeletedBy is NULL";
		$this->db->where($whereSearch);
		$query = $this->db->get();
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
	}

	/**
	* Function Name - getManagerPayment()
	* Function Description  -  Get Manager Payment according Job
	*/
	public function getManagerPayment($jobbaseEntityId = null){ 
		$this->db->select("payment.ID,payment.JobBaseEntityID,payment.Date,payment.Quantity,		payment.Each,payment.Amount,payment.Direction,payment.CheckNum,payment.Note,payment.EntityID,person.FirstName,person.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS Name,",false);
		$this->db->from(TABLE_PAYMENT.' AS payment');
		$this->db->join(TABLE_PERSON.' AS person', 'person.EntityID = payment.EntityID', 'inner');
		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');	
		$whereSearch = "person.DeletedBy is NULL ";		
		$whereSearch.= " and  person_role.CompanyRoleID = '".COMPANY_ROLE_MANAGER."'";
		$whereSearch.= " and payment.JobBaseEntityID =  '".$jobbaseEntityId."'";
		$whereSearch.= " and payment.DeletedBy is NULL";
		$this->db->where($whereSearch);
		$query = $this->db->get();
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}

	}
	/**
	* Function Name - getSalesRepPayment()
	* Function Description  -  Get Sales Rep Payment according Job
	*/
	public function getSalesRepPayment($jobbaseEntityId = null){ 
		$this->db->select("payment.ID,payment.JobBaseEntityID,payment.Date,payment.Quantity,
		payment.Each,payment.Amount,payment.Direction,payment.CheckNum,payment.Note,
		payment.EntityID,person.FirstName,person.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS Name,",false);
		$this->db->from(TABLE_PAYMENT.' AS payment');
		$this->db->join(TABLE_PERSON.' AS person', 'person.EntityID = payment.EntityID', 'inner');
		//$this->db->join(TABLE_PEOPLE.' AS people', 'people.PersonID = person.ID', 'inner');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'salesperson.PersonID = person.ID', 'inner');

		$whereSearch = "payment.JobBaseEntityID = '".$jobbaseEntityId."'";
		$whereSearch.= " and payment.DeletedBy is NULL";
		$this->db->where($whereSearch);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
				return $query->result_array();
		}else{
				return false;

		}
	}
	/**
	* Function Name - getInsuranceAdjustorPayment()
	* Function Description  -  Get InsuranceAdjustor Payment according Job
	*/
	public function getInsuranceAdjustorPayment($jobbaseEntityId = null){
		$this->db->select("payment.ID,payment.JobBaseEntityID,payment.Date,payment.Quantity,payment.Each,payment.Amount,payment.Direction,payment.CheckNum,payment.Note,payment.EntityID,person.FirstName,person.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS Name,",false);
		$this->db->from(TABLE_PAYMENT.' AS payment');
		$this->db->join(TABLE_PERSON.' AS person', 'person.EntityID = payment.EntityID', 'inner');
		$this->db->join(TABLE_INSURANCE_ADJUSTER.' AS insurance_adjustor', 'insurance_adjustor.PersonID = person.ID', 'inner');
		$whereSearch = "payment.JobBaseEntityID = '".$jobbaseEntityId."'";
		$whereSearch.= " and payment.DeletedBy is NULL";
		$this->db->where($whereSearch);
		$query = $this->db->get();
		//echo $this->db->last_query().'<br><br>';
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
	}
	/**
	* Function Name - getNotesDetails()
	* Function Description  -   Get Notes
	*/	public function getNotesDetails($order_by = '',$jobID = null){

		$this->db->select("job_note.jobID,



								job_note.ID as noteID,



								job_note.Note,



								job_note.CreatedAt,



								,user.Username



						

								");



		$this->db->from(TABLE_JOB_NOTE.' AS job_note');



			$this->db->join(TABLE_USER.' AS user', 'user.ID = job_note.CreatedBy', 'left');



		$this->db->where( array('job_note.jobID'=>$jobID,'job_note.DeletedBy'=>NULL));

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



	* Function Name - getDocuments()



	* Function Description  -   Get Documents



	*/
	public function getDocuments($JobId = null){

		$this->db->select("job_document.jobID ,job_document.ID as DocumentID,



						job_document.Name as DocumentName,



						job_document.CreatedAt,user.Username");



		$this->db->from(TABLE_JOB_DOCUMENT.' AS job_document');



		$this->db->join(TABLE_USER.' AS user', 'user.ID = job_document.CreatedBy', 'left');



		$this->db->where( array('job_document.jobID'=>$JobId,'job_document.DeletedBy'=>NULL) );



		$query = $this->db->get();



		//echo $this->db->last_query()."<br>";



		if( $query->num_rows() > 0 ){



			return $query->result_array();



		}else{



			return false;



		}



	}

	/**



	* Function Name - getDocumentById()



	* Function Description  -   Get Documents



	*/
	public function getDocumentById($documentId = null){

		$this->db->select("ID,Name");



		$this->db->from(TABLE_JOB_DOCUMENT.' AS job_document');

		$this->db->where( array('job_document.ID'=>$documentId) );



		$query = $this->db->get();





		if( $query->num_rows() > 0 ){



			return $query->first_row('array');



		}else{



			return false;



		}



	}



	/**



	* Function Name - getJobAddress()



	* Function Description  -   Get Documents



	*/
	public function getJobAddress($AddressId = null){

		$this->db->select("ID,AddressLine1");



		$this->db->from(TABLE_ADDRESS.' AS address');

		$this->db->where( array('address.ID'=>$AddressId) );



		$query = $this->db->get();





		if( $query->num_rows() > 0 ){



			return $query->first_row('array');



		}else{



			return false;



		}



	}



	/**



	* Function Name - getInsuranceCompanyById()



	* Function Description  -   Get Company Name



	*/
	public function getInsuranceCompanyById($AdjusterId = null){

		$this->db->select("insurancecompany.Name");



		$this->db->from(TABLE_INSURANCE_ADJUSTER.' AS insuranceadjuster');



		$this->db->join(TABLE_INSURANCE_COMPANY.' AS insurancecompany', 'insurancecompany.ID = insuranceadjuster.InsuranceCompanyID', 'inner');



		$this->db->where( array('insuranceadjuster.ID'=>$AdjusterId) );



		$query = $this->db->get();





		if( $query->num_rows() > 0 ){



			return $query->first_row('array');



		}else{



			return false;



		}



	}

	/**



	* Function Name - getJobUserList()



	* Function Description  -   Get User list of Job



	*/
	public function getJobUserList($companyID = ''){





		$this->db->select("user.ID,companyuser.CompanyID,companyuser.UserID,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,user.Username,user.CategoryID,user.UserRoleID,business_card_categories.Name as CategoryName");



		$this->db->from(TABLE_USER.' AS user');



		$this->db->join(TABLE_COMPANY_USER.' AS companyuser', 'companyuser.UserID = user.ID', 'inner');


		$this->db->join(TABLE_COMPANY.' AS company', 'company.ID = companyuser.CompanyID', 'inner');



		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'user_role.ID = user.UserRoleID', 'inner');



		$this->db->join(TABLE_BUSINESS_CARD_CATEGORIES.' AS business_card_categories', 'business_card_categories.ID = user.CategoryID', 'left');


		$whereSearch = "user.DeletedBy is NULL   ";



		$whereSearch.= " and company.ID = '".$companyID."'";



		$this->db->where($whereSearch);



		//$this->db->where( array('client.DeletedBy'=>NULL) );

		if( $order_by != NULL ){



			$this->db->order_by($order_by[0],$order_by[1]);



		}

		$this->db->group_by('user.ID');

		$query = $this->db->get();



		if( $query->num_rows() > 0 ){



			return $query->result_array();



		}else{



			return false;



		}



	}

	/**
	* Function Name - getAllJobDocument()
	* Function Description  -   Get All Jobs Documents With Searching and Sorting
	*/	public function getAllJobDocument($offset = '',$num = '', $order_by = '',$postData = null){


		$this->db->select("job_document.Name as document_name,job_document.id as document_id,
		job.id as JobID,
		jobbase.id as JobBaseID,
		job.JobNumber,
		jobbase.Name as JobName,
		client.FirstName as ClientName


		",false);
		$this->db->from(TABLE_JOB_DOCUMENT.' AS job_document');
		$this->db->join(TABLE_JOB.' AS job', 'job_document.JobID = job.ID', 'inner');
		$this->db->join(TABLE_JOB_BASE.' as jobbase', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'left');
		$whereSearch = "job_document.DeletedBy is NULL ";
		if(isset($postData['job_name']) && $postData['job_name']!="") {	

			$whereSearch.= " and jobbase.Name like '%".cleanStr($postData['job_name'])."%'";	

		}
		if(isset($postData['document_name']) && $postData['document_name']!="") {	

			$whereSearch.= " and job_document.Name like '%".cleanStr($postData['document_name'])."%'";	

		}
		if(isset($postData['job_number']) && $postData['job_number']!="") {
	

			$whereSearch.= " and job.JobNumber like '%".$postData['job_number']."%'";
	

		}




		if(isset($postData['search_date']) && $postData['search_date']!="") {
			$whereSearch.= " and DATE(job_document.CreatedAt) like '%".date($this->config->item('sitedatedbrev'),strtotime($postData['search_date']))."'";
		}
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		if($num != NULL || $offset != NULL)
		{
			$this->db->limit($num, $offset);
		}
	

		$query = $this->db->get();


		//echo $this->db->last_query()."<br><br>";

		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}

	/**
	* Function Name - getAllCompanyDocument()
	* Function Description  -   Get All Company Documents With Searching and Sorting
	*/	public function getAllCompanyDocument($offset = '',$num = '', $order_by = '',$postData = null){


		$this->db->select("
		CompanyDocument.Name as document_name,
		CompanyDocument.id as document_id,
		company.Name as  CompanyName
		",false);
		$this->db->from(TABLE_COMPANY_DOCUMENT.' AS CompanyDocument');
		$this->db->join(TABLE_COMPANY.' AS company', 'CompanyDocument.CompanyID = company.ID', 'left');


		$whereSearch = "CompanyDocument.DeletedBy is NULL ";
		if(isset($postData['company_name']) && $postData['company_name']!="") {	

			$whereSearch.= " and company.Name like '%".cleanStr($postData['company_name'])."%'";	

		}
		if(isset($postData['document_name']) && $postData['document_name']!="") {	

			$whereSearch.= " and CompanyDocument.Name like '%".cleanStr($postData['document_name'])."%'";	

		}



		if(isset($postData['search_date']) && $postData['search_date']!="") {
			$whereSearch.= " and DATE(CompanyDocument.CreatedAt) like '%".date($this->config->item('sitedatedbrev'),strtotime($postData['search_date']))."'";
		}
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		if($num != NULL || $offset != NULL)
		{
			$this->db->limit($num, $offset);
		}
	

		$query = $this->db->get();


		//echo $this->db->last_query()."<br><br>";

		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}

	/**
	* Function Name - getClientJobs()
	* Function Description  -   Get user Jobs Details With Searching and Sorting
	*/	public function getClientJobs($order_by = '',$ClientID = null){ 
		    $this->db->select("jobbase.Name,								job.ID as JOBID,								jobbase.PaymentSettingsID,								jobbase.ContractAmount,								jobbase.FixedLeadCost,								jobbase.GrossLeadCostPercentage,								jobbase.Permit,								job.ClaimNumber,								paymentsettings.CommissionOnProfit,								paymentsettings.CommissionOnGross,								paymentsettings.ManagementFee,								paymentsettings.OverheadCosts,								paymentsettings.DrawOnClientPayments,								paymentsettings.DrawOnContractAmount,								job.JobNumber,								job.JobBaseID,								job.CompanyID,								jobbase.SalespersonID,								job.ManagerID,job.ClientID,								job.CapDate,								job.InsuranceAdjusterID,					

								person_for_sales.FirstName,								person_for_sales.LastName,								person_for_manager.FirstName,								person_for_manager.LastName,								CONCAT(person_for_sales.FirstName, ' ', person_for_sales.LastName) AS SalePersonName,								CONCAT(person_for_manager.FirstName, ' ', person_for_manager.LastName) AS ManagerName,                                client.FirstName AS ClientName,		",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_COMPANY.' AS company', 'job.CompanyID = company.ID', 'inner');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'left');
		//$this->db->join(TABLE_MANAGER.' AS manager', 'job.ManagerID = manager.ID', 'left');
		//$this->db->join(TABLE_PEOPLE.' AS people', 'salesperson.PeopleID = people.ID  ', 'inner');
		//$this->db->join(TABLE_PEOPLE.' as e2','manager.PeopleID = e2.ID  ', 'inner');
		$this->db->join(TABLE_PERSON.' AS person_for_sales', 'jobbase.SalespersonID = person_for_sales.ID ', 'left');
		$this->db->join(TABLE_PERSON.' as person_for_manager', 'job.ManagerID = person_for_manager.ID ', 'left');
		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS paymentsettings', 'paymentsettings.ID = jobbase.PaymentSettingsID', 'left');		$this->db->where( array('job.ClientID'=>$ClientID) );		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}		$query = $this->db->get();
	
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	
	
	/**
	* Function Name - getjobsByClientID()
	* Function Description  -   Get Jobs Detail By Client ID
	*/
	public function getjobsByClientID($order_by = '',$ClientID = null){ 
	
		$this->db->select(" 	jobbase.Name,
								(SELECT sum(Amount) FROM ".TABLE_PAYMENT."  WHERE JobBaseEntityID = jobbase.EntityID AND Direction='Received' AND  DeletedBy is NULL) As ClientPayment,
								(SELECT count(PersonID) FROM ".TABLE_JOB_ASSIGNMENT."  WHERE JobID = job.ID AND RoleID = '".COMPANY_ROLE_SALEPERSON."') As SalesPersonCount,
								jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.CreatedAt,
								jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,jobbase.Permit,
								jobbase.EntityID,jobbase.Name as JobbaseName,job.JobNumber,job.ID as JoBID,
								job.JobBaseID,job.CompanyID,job.ClaimNumber,jobbase.SalespersonID,
								job.ManagerID,job.ClientID,job.JobStatus_ID,job.CapDate,
								scenario.JobID as scenarioJobID,scenario.JobBaseID as scenarioJobBaseID,
								job_note.Note,
								CONCAT(job_assign_salesperson.FirstName, ' ', job_assign_salesperson.LastName) AS SalePersonName,								
                                CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,	
jobstatus.Name as JobStatusName								
							
		",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_JOB_STATUS.' AS jobstatus', 'job.JobStatus_ID = jobstatus.ID', 'left');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID', 'left');
		$this->db->join(TABLE_PERSON.' AS job_assign_salesperson', 'job_assignment.PersonID = job_assign_salesperson.ID  and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.' and job_assignment.JobID = job.ID ', 'left');	
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_COMPANY.' AS company', 'job.CompanyID = company.ID', 'inner');		
		$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID  ', 'left');
		$this->db->join(TABLE_JOB_NOTE.' AS job_note', 'job_note.JobID = job.ID and job_note.DeletedBy is NULL  ', 'left');
		$this->db->where( array('job.ClientID'=>$ClientID,'jobbase.DeletedBy'=>NULL) );
		$this->db->group_by('job.ID'); 
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
		    
		$this->db->where( array('job.ClientID'=>$ClientID) );
	}


   /**

	* Function Name - getCountLeadJob()

	* Function Description  -   Count Lead Job Count accdoing user.

	*/
	public function getCountLeadJob($UserCompanyRoleList = null){
		$this->db->select("job.ID",false);
		$this->db->from(TABLE_JOB.' as job');
		$this->db->join(TABLE_JOB_BASE.' AS jobbase', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID', 'left');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'inner');	
		$this->db->join(TABLE_PERSON.' AS person', 'salesperson.PersonID = person.ID ', 'inner');	
		$this->db->join(TABLE_PERSON.' AS manager', 'job.ManagerID = manager.ID ', 'left');
		$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID  ', 'left');
		$this->db->join(TABLE_INSURANCE_ADJUSTER.' as insuranceadjuster', 'job.InsuranceAdjusterID = insuranceadjuster.ID', 'left');		$whereSearch = "jobbase.DeletedBy is NULL and  scenario.JobID  is NULL   ";
		$whereSearch.= " and  job.JobStatus_ID = '".JOB_STATUS_LEAD."'";
				if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			if($this->session->userdata('UserRoleID')==USER_ROLE_PROFESSIONAL_USER) {	
				$whereSearch.= " and job.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
			}else {
						
				if(isset($UserCompanyRoleList) && count($UserCompanyRoleList)>0 && is_array($UserCompanyRoleList)){
					$SearhRoleJob =  '';
					$i = 1;
					foreach($UserCompanyRoleList as $roleList){
						if($i!=1){
							$SearhRoleJob.= ' OR ';
						}						
						if($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER){
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON){
							$SearhRoleJob.= "  ( job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SUBCONTRACTOR."' )";
						}else {
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
							
						}
					$i++;	
					}
					if($SearhRoleJob!=""){
						$SearhRoleJob = 'and ( '.$SearhRoleJob.' )';
					}
					
					$whereSearch.=$SearhRoleJob;	
					//pr($UserCompanyRoleList);die;
				}			
			}
		}

        

		$this->db->where($whereSearch);

		//$this->db->where( array('vendor.DeletedBy'=>NULL) );



		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);

		}
		$query = $this->db->get();
		//echo $this->db->last_query()."<br><br>";die;

		if( $query->num_rows() > 0 ){
			return $query->num_rows();
		}else{
			return 0;
		}
	}







	/**
	* Function Name - getCountCappedJob()
	* Function Description  -   Count Capped Jobs.
	*/


	public function getCountCappedJob($UserCompanyRoleList = null){
		$this->db->select("job.ID",false);
		$this->db->from(TABLE_JOB.' as job');
		$this->db->join(TABLE_JOB_BASE.' AS jobbase', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID', 'left');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'left');	
		$this->db->join(TABLE_PERSON.' AS person', 'salesperson.PersonID = person.ID ', 'left');	
		$this->db->join(TABLE_PERSON.' AS manager', 'job.ManagerID = manager.ID ', 'left');
		$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID  ', 'left');
		$this->db->join(TABLE_INSURANCE_ADJUSTER.' as insuranceadjuster', 'job.InsuranceAdjusterID = insuranceadjuster.ID', 'left');
		$whereSearch = "jobbase.DeletedBy is NULL and  scenario.JobID  is NULL   ";
		$whereSearch.= " and  job.JobStatus_ID = '".JOB_STATUS_CAPPED."'";
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			if($this->session->userdata('UserRoleID')==USER_ROLE_PROFESSIONAL_USER) {	
				$whereSearch.= " and job.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
			}else {
						
				if(isset($UserCompanyRoleList) && count($UserCompanyRoleList)>0 && is_array($UserCompanyRoleList)){
					$SearhRoleJob =  '';
					$i = 1;
					foreach($UserCompanyRoleList as $roleList){
						if($i!=1){
							$SearhRoleJob.= ' OR ';
						}						
						if($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER){
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON){
							$SearhRoleJob.= "  ( job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SUBCONTRACTOR."' )";
						}else {
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}
					$i++;	
					}
					if($SearhRoleJob!=""){
						$SearhRoleJob = 'and ( '.$SearhRoleJob.' )';
					}
					$whereSearch.=$SearhRoleJob;	
					//pr($UserCompanyRoleList);die;
				}			
			}
		}
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->num_rows();
		}else{
			return 0;
		}
	}
	/**
	* Function Name - getCountActiveJob()
	* Function Description  -   Count Active Job List
	*/
	public function getCountActiveJob($UserCompanyRoleList = null){
		$this->db->select("job.ID",false);
		$this->db->from(TABLE_JOB.' as job');
		$this->db->join(TABLE_JOB_BASE.' AS jobbase', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'inner');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID', 'left');		
		$this->db->join(TABLE_PERSON.' AS person', 'salesperson.PersonID = person.ID ', 'inner');	
		$this->db->join(TABLE_PERSON.' AS manager', 'job.ManagerID = manager.ID ', 'left');
		$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID  ', 'left');
		$this->db->join(TABLE_INSURANCE_ADJUSTER.' as insuranceadjuster', 'job.InsuranceAdjusterID = insuranceadjuster.ID', 'left');
		$whereSearch = "jobbase.DeletedBy is NULL and  scenario.JobID  is NULL   ";
		$activeJobListStatus = $this->config->item('activeJobListStatus');
		$activeJobStatusID = '';
		foreach($activeJobListStatus as $key=>$value){
			$activeJobStatusID.=$value.',';
		}
		$activeJobStatusID = rtrim($activeJobStatusID,',');
			$whereSearch.= " and  job.JobStatus_ID  IN (".$activeJobStatusID.")";
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			if($this->session->userdata('UserRoleID')==USER_ROLE_PROFESSIONAL_USER) {
				$whereSearch.= " and job.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
			}else {
							
				if(isset($UserCompanyRoleList) && count($UserCompanyRoleList)>0 && is_array($UserCompanyRoleList)){
					$SearhRoleJob =  '';
					$i = 1;
					foreach($UserCompanyRoleList as $roleList){
						if($i!=1){
							$SearhRoleJob.= ' OR ';
						}						
						if($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER){
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON){
							$SearhRoleJob.= "  ( job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SUBCONTRACTOR."' )";
						}else {
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}
					$i++;	
					}
					if($SearhRoleJob!=""){
						$SearhRoleJob = 'and ( '.$SearhRoleJob.' )';
					}
					
					$whereSearch.=$SearhRoleJob;	
					//pr($UserCompanyRoleList);die;
				}			
			}
		}

		$this->db->where($whereSearch);
		//$this->db->where( array('vendor.DeletedBy'=>NULL) );
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$query = $this->db->get();
		//echo $this->db->last_query()."<br><br>";die;
		if( $query->num_rows() > 0 ){
			return $query->num_rows();
		}else{
			return 0;
		}
	}





	/**
	* Function Name - getJobBaseInfo()
	* Function Description  -   Get Job  Detail By JobBaseID
	*/
	public function getJobBaseInfo($JobBaseID = null){
		$this->db->select(" jobbase.Name,jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,jobbase.Permit,job.CapDate,								job.ClaimNumber,jobbase.EntityID,job.JobNumber,job.ID as JobID,job.JobBaseID,job.CompanyID,
                                job.ClientID,
								job.InsuranceAdjusterID,
								CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,
								client.Email as ClientEmail,
								jobbase.SalespersonID,job.ManagerID,								job.CapDate,					
								paymentsettings.CommissionOnProfit,
                                paymentsettings.CommissionOnGross,
								paymentsettings.ManagementFee,								paymentsettings.OverheadCosts,
								paymentsettings.DrawOnClientPayments,
								paymentsettings.DrawOnContractAmount",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS paymentsettings', 'jobbase.PaymentSettingsID = paymentsettings.ID ', 'inner');
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'left');	
		$whereSearch = "jobbase.DeletedBy is NULL and jobbase.ID =  '".$JobBaseID."'";
		$this->db->where($whereSearch);
		$query = $this->db->get();
		//echo $this->db->last_query();
		//echo "<br>"; die;
			if( $query->num_rows() > 0 ){
				return $query->result_array();
			}else{
				return false;
			}
		}
	/**
	* Function Name - autoGenerateJobNumber()
	* Function Description  -   Generate JobNumber
	*/
	public function autoGenerateJobNumber(){
		$job_query = $this->db->query("SELECT MAX(JobNumber) AS JobNumber FROM ".TABLE_JOB);
			$job_info =  $job_query->first_row('array');
		$JobNumber = $job_info['JobNumber'];
		return 	sprintf('%03d',$JobNumber+1);
	}
	
	
	public function getPersonRoleList(){
			$this->db->select("companyuser.ID,companyuser.UserID,companyuser.PersonID,companyuser.CompanyID,person_role.CompanyRoleID");
			$this->db->from(TABLE_COMPANY_USER.' AS companyuser');
			$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'companyuser.PersonID = person_role.PersonID', 'left');
			$CompanywhereSearch = "companyuser.DeletedBy is NULL and companyuser.UserID = '".$this->session->userdata('user_id')."' and companyuser.CompanyID = '".$this->session->userdata('CompanyID')."'" ;
			$this->db->where($CompanywhereSearch);
			$companyUserListquery = $this->db->get();
			$companyUserList =  $companyUserListquery->result_array();
			return $companyUserList;
	}


	


	


	public function getJobLeadNotficationOLD(){
		$UserCompanyRoleList = $this->getPersonRoleList();
		$this->db->select(" 	jobbase.Name,job.JobPreset,
								job_status.Name as JobStatusName,
								jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.CreatedAt,
								jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,jobbase.Permit,
								jobbase.EntityID,jobbase.Name as JobbaseName,job.JobNumber,job.ID as JoBID,
								job.JobBaseID,job.CompanyID,job.ClaimNumber,jobbase.SalespersonID,
								job.ManagerID,job.ClientID,job.JobStatus_ID,job.CapDate,
								scenario.JobID as scenarioJobID,scenario.JobBaseID as scenarioJobBaseID,
								person.FirstName,person.LastName,job_note.Note,
								CONCAT(person.FirstName, ' ', person.LastName) AS SalePersonName,
							CONCAT(manager.FirstName, ' ', manager.LastName) AS ManagerName,
                                CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,						
							AdjustorPerson.FirstName,AdjustorPerson.LastName,								AdjustorPerson.ID as AdjustorPersonID,AdjustorPerson.EmailAddress as AdjustorPersonEmailAddress,insurancecompany.Name as InsurancecompanyName,
                               CONCAT(AdjustorPerson.FirstName, ' ', AdjustorPerson.LastName) AS AdjustorPersonName


		",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID', 'left');
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_COMPANY.' AS company', 'job.CompanyID = company.ID', 'inner');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'inner');	
		$this->db->join(TABLE_PERSON.' AS person', 'salesperson.PersonID = person.ID ', 'inner');	
		$this->db->join(TABLE_JOB_STATUS.' AS job_status', 'job_status.ID = job.JobStatus_ID ', 'inner');	
		$this->db->join(TABLE_PERSON.' AS manager', 'job.ManagerID = manager.ID ', 'left');
		$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID  ', 'left');
		$this->db->join(TABLE_INSURANCE_ADJUSTER.' as insuranceadjuster', 'job.InsuranceAdjusterID = insuranceadjuster.ID', 'left');		
		$this->db->join(TABLE_INSURANCE_COMPANY.' as insurancecompany', 'insuranceadjuster.InsuranceCompanyID = insurancecompany.ID', 'left');
		$this->db->join(TABLE_PERSON.' as AdjustorPerson', 'insuranceadjuster.PersonID = AdjustorPerson.ID ', 'left');
		$this->db->join(TABLE_JOB_NOTE.' AS job_note', 'job_note.JobID = job.ID and job_note.DeletedBy is NULL  ', 'left');
		$whereSearch = "jobbase.DeletedBy is NULL and  scenario.JobID  is NULL   ";		
		$whereSearch.= " and  job.JobStatus_ID = '".JOB_STATUS_LEAD."'";		
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			if($this->session->userdata('UserRoleID')==USER_ROLE_PROFESSIONAL_USER) {
				$whereSearch.= " and job.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";

			}else {
				
				if(isset($UserCompanyRoleList) && count($UserCompanyRoleList)>0 && is_array($UserCompanyRoleList)){
					$SearhRoleJob =  '';
					$i = 1;
					foreach($UserCompanyRoleList as $roleList){
						if($i!=1){
							$SearhRoleJob.= ' OR ';
						}						
						if($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER){
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON){
							$SearhRoleJob.= "  ( job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SUBCONTRACTOR."' )";
						}else {
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}
					$i++;	
					}
					if($SearhRoleJob!=""){
						$SearhRoleJob = 'and ( '.$SearhRoleJob.' )';
					}
				$whereSearch.=$SearhRoleJob;	
					//pr($UserCompanyRoleList);die;
				}			
			}
		}
		$this->db->where($whereSearch);	
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('job.ID'); 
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


	public function getJobLeadNotfication(){
		$this->db->select(" 	jobbase.Name,job.JobPreset,
								(SELECT sum(Amount) FROM ".TABLE_PAYMENT."  WHERE JobBaseEntityID = jobbase.EntityID AND Direction='Received' AND  DeletedBy is NULL) As ClientPayment,
								(SELECT count(PersonID) FROM ".TABLE_JOB_ASSIGNMENT."  WHERE JobID = job.ID AND RoleID = '".COMPANY_ROLE_SALEPERSON."') As SalesPersonCount,
								jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.CreatedAt,
								jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,jobbase.Permit,
								jobbase.EntityID,jobbase.Name as JobbaseName,job.JobNumber,job.ID as JoBID,
								job.JobBaseID,job.CompanyID,job.ClaimNumber,jobbase.SalespersonID,
								job.ManagerID,job.ClientID,job.JobStatus_ID,job.CapDate,
								scenario.JobID as scenarioJobID,scenario.JobBaseID as scenarioJobBaseID,
								person.FirstName,person.LastName,job_note.Note,salesperson.PersonID as salespeopleID,
								CONCAT(job_assign_salesperson.FirstName, ' ', job_assign_salesperson.LastName) AS SalePersonName,
								CONCAT(manager.FirstName, ' ', manager.LastName) AS ManagerName,
                               CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,						
								AdjustorPerson.FirstName,AdjustorPerson.LastName,	
								AdjustorPerson.ID as AdjustorPersonID,AdjustorPerson.EmailAddress as AdjustorPersonEmailAddress,insurancecompany.Name as InsurancecompanyName,
                               CONCAT(AdjustorPerson.FirstName, ' ', AdjustorPerson.LastName) AS AdjustorPersonName,job_status.Name as JobStatusName
		",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID', 'inner');
		$this->db->join(TABLE_PERSON.' AS job_assign_salesperson', 'job_assignment.PersonID = job_assign_salesperson.ID  and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.' and job_assignment.JobID = job.ID ', 'inner');	
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_JOB_STATUS.' AS job_status', 'job_status.ID = job.JobStatus_ID ', 'inner');	
		$this->db->join(TABLE_COMPANY.' AS company', 'job.CompanyID = company.ID', 'inner');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'left');	
		$this->db->join(TABLE_PERSON.' AS person', 'salesperson.PersonID = person.ID ', 'left');	
		$this->db->join(TABLE_PERSON.' AS manager', 'job.ManagerID = manager.ID ', 'left');
		$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID  ', 'left');
		$this->db->join(TABLE_INSURANCE_ADJUSTER.' as insuranceadjuster', 'job.InsuranceAdjusterID = insuranceadjuster.ID', 'left');		
		$this->db->join(TABLE_INSURANCE_COMPANY.' as insurancecompany', 'insuranceadjuster.InsuranceCompanyID = insurancecompany.ID', 'left');
		$this->db->join(TABLE_PERSON.' as AdjustorPerson', 'insuranceadjuster.PersonID = AdjustorPerson.ID ', 'left');
		$this->db->join(TABLE_JOB_NOTE.' AS job_note', 'job_note.JobID = job.ID and job_note.DeletedBy is NULL  ', 'left');
		$whereSearch = "jobbase.DeletedBy is NULL and  scenario.JobID  is NULL   ";
		$whereSearch.= " and  job.JobStatus_ID = '".JOB_STATUS_LEAD."'";		
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			if($this->session->userdata('UserRoleID')==USER_ROLE_PROFESSIONAL_USER) {
				$whereSearch.= " and job.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
			}else {
					
				if(isset($UserCompanyRoleList) && count($UserCompanyRoleList)>0 && is_array($UserCompanyRoleList)){
					$SearhRoleJob =  '';
					$i = 1;
					foreach($UserCompanyRoleList as $roleList){
						if($i!=1){
							$SearhRoleJob.= ' OR ';
						}
						if($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER){
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON){
							$SearhRoleJob.= "  ( job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and  job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."' )";
						}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR){
							$SearhRoleJob.= "  (job.CompanyID = '".$roleList['CompanyID']."' and job_assignment.PersonID ='".$roleList['PersonID']."'  and job_assignment.RoleID = '".COMPANY_ROLE_SUBCONTRACTOR."' )";
						}else {
							$SearhRoleJob.= "   (job.CompanyID = '".$roleList['CompanyID']."')";
						}
					$i++;	
					}
					if($SearhRoleJob!=""){
						$SearhRoleJob = 'and ( '.$SearhRoleJob.' )';
					}
					$whereSearch.=$SearhRoleJob;	
					//pr($UserCompanyRoleList);die;
				}			
			}
		}
		$this->db->where($whereSearch);	
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('job.JobNumber'); 
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();
		//echo $this->db->last_query(); die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}

	/**
	* Function Name - getJobbyClientID()
	* Function Description  -   Get All Jobs By ClientID 
	*/
	public function getJobbyClientID($client_id = ''){		
		$this->db->select("jobbase.ID as JobbaseID,job.ID as JobID ",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_COMPANY.' AS company', 'job.CompanyID = company.ID', 'inner');		
		$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID  ', 'left');
		$whereSearch = "jobbase.DeletedBy is NULL and  scenario.JobID  is NULL   ";	
		$whereSearch.=  " and job.ClientID = '".$client_id."'";	
		$this->db->where($whereSearch);	
		$this->db->group_by('job.ID'); 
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
	* Function Name - getAssignPersonByJobID()
	* Function Description  -   Get Assign Jobs By JobID
	*/
	public function getAssignPersonByJobID($job_id = ''){		
		$this->db->select("job_assignment.PersonID,job_assignment.RoleID,CONCAT(person.FirstName, ' ', person.LastName) AS PersonName,person.EmailAddress as PersonEmail,insurance_adjustor.ID as InsurenceAdjustorID,insurance_company.Name as InsuranceCompanyName,insurance_company.EmailAddress as  InsuranceCompanyEmail",false);
		$this->db->from(TABLE_JOB_ASSIGNMENT.' as job_assignment');		
		$this->db->join(TABLE_PERSON.' AS person', 'person.ID = job_assignment.PersonID', 'left');
		$this->db->join(TABLE_INSURANCE_ADJUSTER.' AS insurance_adjustor', 'person.ID = insurance_adjustor.PersonID', 'left');
		$this->db->join(TABLE_INSURANCE_COMPANY.' AS insurance_company', 'insurance_adjustor.InsuranceCompanyID = insurance_company.ID', 'left');
		$whereSearch=  "job_assignment.JoBID = '".$job_id."'";	
		$this->db->where($whereSearch);	
		$this->db->group_by('job_assignment.ID'); 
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
	* Function Name - getAssignPersonByJobID()
	* Function Description  -   Get Assign Jobs By JobID
	*/
	public function getJobSalesPersonList($job_id = ''){		
		$this->db->select("job_assignment.PersonID,job_assignment.RoleID,CONCAT(person.FirstName, ' ', person.LastName) AS PersonName,person.EmailAddress as PersonEmail,phone_number.Number,phone_number.AreaCode,job.JobNumber",false);
		$this->db->from(TABLE_JOB_ASSIGNMENT.' as job_assignment');
		$this->db->join(TABLE_JOB.' AS job', 'job.ID = job_assignment.JobID', 'inner');		
		$this->db->join(TABLE_PERSON.' AS person', 'person.ID = job_assignment.PersonID', 'left');
		$this->db->join(TABLE_PERSON_PHONE.' AS person_phone', 'person.ID = person_phone.PersonID and person_phone.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_PHONE_NUMBER.' AS phone_number', 'phone_number.ID = person_phone.PhoneID  and phone_number.DeletedBy is NULL', 'left');
		/*$this->db->join(TABLE_PERSON_ADDRESS.' AS person_address', 'person.ID = person_address.PersonID and person_address.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = person_address.AddressID  and address.DeletedBy is NULL', 'left');*/
		$whereSearch=  "job_assignment.JoBID = '".$job_id."' and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."'";	
		$this->db->where($whereSearch);	
		$this->db->group_by('job_assignment.ID'); 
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
	* Function Name - DeleteAssignPersonByJobID()
	* Function Description  -   Delete Assign Person By Job

	*/
	public function DeleteAssignPersonByJobID($job_id = ''){
		if($job_id!="") {
			$this->db->delete(TABLE_JOB_ASSIGNMENT, array('JobID' => $job_id)); 
		}
	}
## End Extend 
}
