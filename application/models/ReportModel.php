<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
class ReportModel extends CI_Model {
	function MyModel()
	{
		parent::__construct();
	}
	/**
	* Function Name - getReports()
	* Function Description  -   Get Reports
	*/	
	public function getReports($offset = '',$num = '', $order_by = '',$postData = null){
		$this->db->select(" jobbase.Name,jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,jobbase.Permit,		paymentsettings.CommissionOnProfit,paymentsettings.CommissionOnGross,paymentsettings.ManagementFee,paymentsettings.OverheadCosts,		paymentsettings.DrawOnClientPayments,paymentsettings.DrawOnContractAmount,payment.Date as paymentDate,
		(SELECT sum(Amount) FROM ".TABLE_PAYMENT."  WHERE JobBaseEntityID = jobbase.EntityID AND Direction='Received' AND  DeletedBy is NULL) As ClientPayment,
		(SELECT sum(Amount) FROM ".TABLE_PAYMENT." as P,salesperson as SP,person as per ,people as emp  WHERE P.JobBaseEntityID = jobbase.EntityID   AND  P.DeletedBy is NULL    AND  Direction='paid'   and  P.EntityID = per.EntityID   and per.ID = emp.PersonID and emp.ID = SP.PeopleID  ) As SalesTotalPayment,
		(SELECT sum(Amount) FROM ".TABLE_PAYMENT." as P,manager,person as per ,people as emp   WHERE P.JobBaseEntityID = jobbase.EntityID AND  P.DeletedBy is NULL   AND P.Direction='paid' and P.EntityID = per.EntityID and per.ID = emp.PersonID and emp.ID = manager.PeopleID  ) As managerTotalPayment,
		(SELECT sum(Amount) FROM ".TABLE_PAYMENT." as P,subcontractor,person as per ,people as emp   WHERE P.JobBaseEntityID = jobbase.EntityID  AND P.Direction='paid' AND P.DeletedBy is NULL   and P.EntityID = per.EntityID and per.ID = emp.PersonID and emp.ID = subcontractor.PeopleID   ) As SubContractorTotalPayment,
		(SELECT sum(Amount) FROM ".TABLE_PAYMENT." as P,vendor  WHERE P.JobBaseEntityID = jobbase.EntityID   AND P.Direction='paid' AND  P.DeletedBy is NULL and P.EntityID = vendor.EntityID    ) As VenodrTotalPayment,
		job.JobNumber,jobbase.SalespersonID,job.ManagerID,job.CapDate,person.FirstName,person.LastName,		
		CONCAT(person.FirstName, ' ', person.LastName) AS SalePersonName,
		",false);
		$this->db->from(TABLE_JOB_BASE.' AS jobbase');	


		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS paymentsettings', 'jobbase.paymentSettingsID = paymentsettings.ID', 'left');


		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'left');


		$this->db->join(TABLE_PEOPLE.' AS people', 'salesperson.PeopleID = people.ID  ', 'left');
		$this->db->join(TABLE_PERSON.' AS person', 'people.PersonID = person.ID ', 'left');
		$this->db->join(TABLE_PAYMENT.' AS payment', 'payment.JobBaseEntityID = jobbase.EntityID ', 'left');


		//$whereSearch = "jobbase.DeletedBy is NULL ";
		$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID ', 'left');


		$whereSearch = "jobbase.DeletedBy is NULL and  scenario.JobID  is null ";
		$whereSearch.= " and job.CompanyID = '".$this->session->userdata('CompanyID')."'";	
		if(isset($postData['name']) && $postData['name']!="") {			
			$whereSearch.= " and jobbase.Name like '%".$postData['name']."%'";			
		}
		if(isset($postData['manager']) && $postData['manager']!="") {			
			$whereSearch.= " and job.ManagerID = '".$postData['manager']."'";			
		}
		if(isset($postData['job_status']) && $postData['job_status']!="") {	
			if($postData['job_status']=='Capped') {		
				$whereSearch.= " and job.CapDate IS NOT NULL";	
			}else {		
			$whereSearch.= " and job.CapDate is NULL ";	
			}
		}
		if(isset($postData['sales_person']) && $postData['sales_person']!="") {			
			$whereSearch.= " and jobbase.SalespersonID = '".$postData['sales_person']."'";			
		}		
		if((isset($postData['start_date']) && $postData['start_date']!="") && (isset($postData['end_date']) && $postData['end_date']!="") )   {
			$whereSearch.= " and payment.Date between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime($postData['end_date']))."'";
		}
		if((isset($postData['start_amount']) && $postData['start_amount']!="") && (isset($postData['end_amount']) && $postData['end_amount']!="") )   {
			$whereSearch.= " and jobbase.ContractAmount between  '".$postData['start_amount']."' and '".$postData['end_amount']."'";
		}		
		$this->db->where($whereSearch);	
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
			$this->db->group_by('payment.JobBaseEntityID');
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
	}
	
	/**
	* Function Name - getequityReports()
	* Function Description  -   Get Equity Reports
	*/
	public function getequityReports($offset = '',$num = '', $order_by = '',$postData = null,$UserCompanyRoleList = null){
		/*CONCAT(job_assign_salesperson.FirstName, ' ', job_assign_salesperson.LastName) AS SalePersonName,job_assign_salesperson.ID as SalePersonID,,(SELECT count(PersonID) FROM ".TABLE_JOB_ASSIGNMENT." as ja inner join ".TABLE_PERSON." as ja_person on ja_person.ID = ja.PersonID and ja_person.DeletedBy IS NULL  WHERE ja.JobID = job.ID AND ja.RoleID = '".COMPANY_ROLE_SALEPERSON."') As SalesPersonCount*/
		$this->db->select("job.JobPreset,payment.Direction,jobbase.Name,
		 payment_settings.OverheadCosts,  jobbase.PaymentSettingsID, 
 jobbase.ContractAmount,jobbase.CreatedAt,jobbase.EntityID,jobbase.Name as JobbaseName, 
 job.JobNumber,job.ID as JoBID,job.JobBaseID,job.CompanyID,job.ClientID, job.JobStatus_ID, 
 job.CapDate,job_status.Name as JobStatusName, CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,
 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_SALESPERSON."' THEN Amount ELSE 0 END) AS SalespersonPayments,
 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_VENDOR."' THEN Amount ELSE 0 END) AS VendorPayments,
 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_MANAGER."' THEN Amount ELSE 0 END) AS ManagerPayments,
 SUM(CASE WHEN payment.Direction = 'Received' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_CLIENT."' THEN Amount ELSE 0 END) AS ClientPayments,
 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_SUBCONTRACTOR."' THEN Amount ELSE 0 END) AS ContractorPayments,
 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR."' THEN Amount ELSE 0 END) AS InsuranceAdjusterPayments,
 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_MISCELLAENOUS."' THEN Amount ELSE 0 END) AS MiscPayments",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_JOB_STATUS.' AS job_status', 'job.JobStatus_ID = job_status.ID', 'left');
		//$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.'', 'left');
		//$this->db->join(TABLE_PERSON.' AS job_assign_salesperson', 'job_assignment.PersonID = job_assign_salesperson.ID  and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.' and job_assignment.JobID = job.ID and job_assign_salesperson.DeletedBy IS NULL ', 'left');	
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_PAYMENT.' AS payment', 'payment.JobBaseEntityID = jobbase.EntityID', 'inner');
		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS payment_settings', 'payment_settings.ID = jobbase.PaymentSettingsID', 'inner');		
		$whereSearch = "jobbase.DeletedBy is NULL ";
		$whereSearch.= " and job.CompanyID = '".$this->session->userdata('CompanyID')."'";	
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

		if(isset($postData['job_status_advance']) && $postData['job_status_advance']!="" && $postData['job_status_advance']!="Filter Job Status") {
			$whereSearch.= " and  job.JobStatus_ID = '".$postData['job_status_advance']."'";
		}
		if(isset($postData['manager']) && $postData['manager']!="") {
			$whereSearch.= " and job_assignment.PersonID = '".$postData['manager']."' and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."'";
			$activeQuery = false;	
	
		}

		if(isset($postData['sales_person']) && $postData['sales_person']!="") {		
			$whereSearch.= " and job_assignment.PersonID = '".$postData['sales_person']."' and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."'";

			$activeQuery = false;	
	
		}
		if(isset($postData['job_no']) && $postData['job_no']!="") {	
			$whereSearch.= " and job.JobNumber  = '".$postData['job_no']."'";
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
		
		if((isset($postData['amount_start']) && $postData['amount_start']!="") && (isset($postData['amount_end']) && $postData['amount_end']!="") ){
			
			
			$whereSearch.= " and jobbase.ContractAmount between  '".str_replace("$",'',trim($postData['amount_start']))."' and '".str_replace("$",'',trim($postData['amount_end']))."'";
		}


	
		if((isset($postData['start_date']) && $postData['start_date']!="") && (isset($postData['end_date']) && $postData['end_date']!="") )   {

		
		$start_date_format = DateTime::createFromFormat($this->config->item('sitedatedbslash'), $postData['start_date']);
		$postData['start_date'] = $start_date_format->format($this->config->item('sitedatedbrev'));
		$end_date_format = DateTime::createFromFormat($this->config->item('sitedatedbslash'), $postData['end_date']);
		$postData['end_date'] = $end_date_format->format($this->config->item('sitedatedbrev'));

		
		
			$whereSearch.= " and jobbase.CreatedAt between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime($postData['end_date']))."'";
			
	
		}
		$activeJobListStatus = $this->config->item('activeJobListStatus');

		$activeJobStatusID = '0';
		foreach($activeJobListStatus as $key=>$value){
			$activeJobStatusID.=$value.',';
		}
		$activeJobStatusID = rtrim($activeJobStatusID,",");
		$whereSearch.= " and  job.JobStatus_ID  IN (".$activeJobStatusID.")";
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('job.ID'); 
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();
		//echo $this->db->last_query()."<br><br>####<br>";die;
		if( $query->num_rows() > 0 ){
			//pr($query->result_array());die;
			return $query->result_array();
		}else{
			return false;
		}

	}
	
	/**
	* Function Name - getequityReportsOld() Backup 6-11-2015
	* Function Description  -   Get Equity Reports
	*/
	public function getequityReportsOld($offset = '',$num = '', $order_by = '',$postData = null,$UserCompanyRoleList = null){
		$this->db->select("
		job.JobPreset,
		jobbase.Name,
		payment_settings.OverheadCosts,	
								(SELECT sum(Amount) FROM ".TABLE_PAYMENT."  WHERE JobBaseEntityID = jobbase.EntityID AND Direction='Received' AND  DeletedBy is NULL) As ClientPayment,
								(SELECT sum(Amount) FROM ".TABLE_PAYMENT." as P,".TABLE_PERSON." as s_person,".TABLE_PERSON_ROLE." as person_role WHERE P.JobBaseEntityID = jobbase.EntityID   AND  P.DeletedBy is NULL    AND  Direction='paid'   and  P.EntityID = s_person.EntityID   and s_person.ID = person_role.PersonID and person_role.CompanyRoleID = ".COMPANY_ROLE_SALEPERSON."  ) As JobSalesPersonPayment,
								(SELECT sum(Amount) FROM ".TABLE_PAYMENT." as P,".TABLE_PERSON." as sc_person,".TABLE_PERSON_ROLE." as person_role WHERE P.JobBaseEntityID = jobbase.EntityID   AND  P.DeletedBy is NULL    AND  Direction='paid'   and  P.EntityID = sc_person.EntityID   and sc_person.ID = person_role.PersonID and person_role.CompanyRoleID = ".COMPANY_ROLE_SUBCONTRACTOR."  ) As JobSubContractorPayment,
								(SELECT sum(Amount) FROM ".TABLE_PAYMENT." as P,".TABLE_PERSON." as ia_person,".TABLE_PERSON_ROLE." as person_role WHERE P.JobBaseEntityID = jobbase.EntityID   AND  P.DeletedBy is NULL    AND  Direction='paid'   and  P.EntityID = ia_person.EntityID   and ia_person.ID = person_role.PersonID and person_role.CompanyRoleID = ".COMPANY_ROLE_INSURANCEADJUSTER."  ) As JobInsuranceAdjustorPayment,
								(SELECT sum(Amount) FROM ".TABLE_PAYMENT." as P,".TABLE_VENDOR." AS vendor  WHERE P.JobBaseEntityID = jobbase.EntityID   AND P.Direction='paid' AND  P.DeletedBy is NULL and P.EntityID = vendor.EntityID    ) As JobVendorPayment,
								(SELECT sum(Amount) FROM ".TABLE_PAYMENT." as P,".TABLE_MISCELLANEOUS." AS miscellaneous  WHERE P.JobBaseEntityID = jobbase.EntityID   AND P.Direction='paid' AND  P.DeletedBy is NULL and P.EntityID = miscellaneous.EntityID    ) As JobMiscellaneousPayment,
								(SELECT count(PersonID) FROM ".TABLE_JOB_ASSIGNMENT." as ja inner join ".TABLE_PERSON." as ja_person on ja_person.ID = ja.PersonID and ja_person.DeletedBy IS NULL  WHERE ja.JobID = job.ID AND ja.RoleID = '".COMPANY_ROLE_SALEPERSON."') As SalesPersonCount,
								jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.CreatedAt,
								jobbase.EntityID,jobbase.Name as JobbaseName,job.JobNumber,job.ID as JoBID,
								job.JobBaseID,job.CompanyID,job.ClientID,job.JobStatus_ID,job.CapDate,
								CONCAT(job_assign_salesperson.FirstName, ' ', job_assign_salesperson.LastName) AS SalePersonName,
								job_assign_salesperson.ID as SalePersonID,
								job_status.Name as  JobStatusName,
                                CONCAT(client.FirstName, ' ', client.LastName) AS ClientName	
								
								
		",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_JOB_STATUS.' AS job_status', 'job.JobStatus_ID = job_status.ID', 'left');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.'', 'left');
		$this->db->join(TABLE_PERSON.' AS job_assign_salesperson', 'job_assignment.PersonID = job_assign_salesperson.ID  and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.' and job_assignment.JobID = job.ID and job_assign_salesperson.DeletedBy IS NULL ', 'left');	
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS payment_settings', 'payment_settings.ID = jobbase.PaymentSettingsID', 'inner');		
		$whereSearch = "jobbase.DeletedBy is NULL ";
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

		if(isset($postData['job_status_advance']) && $postData['job_status_advance']!="" && $postData['job_status_advance']!="Filter Job Status") {
			$whereSearch.= " and  job.JobStatus_ID = '".$postData['job_status_advance']."'";
		}
		if(isset($postData['manager']) && $postData['manager']!="") {
			$whereSearch.= " and job_assignment.PersonID = '".$postData['manager']."' and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."'";
			$activeQuery = false;	
	
		}

		if(isset($postData['sales_person']) && $postData['sales_person']!="") {		
			$whereSearch.= " and job_assignment.PersonID = '".$postData['sales_person']."' and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."'";

			$activeQuery = false;	
	
		}
		if(isset($postData['job_no']) && $postData['job_no']!="") {	
			$whereSearch.= " and job.JobNumber  = '".$postData['job_no']."'";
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
		
		if((isset($postData['amount_start']) && $postData['amount_start']!="") && (isset($postData['amount_end']) && $postData['amount_end']!="") ){
			
			
			$whereSearch.= " and jobbase.ContractAmount between  '".str_replace("$",'',trim($postData['amount_start']))."' and '".str_replace("$",'',trim($postData['amount_end']))."'";
		}


	
		if((isset($postData['start_date']) && $postData['start_date']!="") && (isset($postData['end_date']) && $postData['end_date']!="") )   {
		$start_date_format = DateTime::createFromFormat($this->config->item('sitedatedbslash'), $postData['start_date']);
		$postData['start_date'] = $start_date_format->format($this->config->item('sitedatedbrev'));
		$end_date_format = DateTime::createFromFormat($this->config->item('sitedatedbslash'), $postData['end_date']);
		$postData['end_date'] = $end_date_format->format($this->config->item('sitedatedbrev'));		
			$whereSearch.= " and jobbase.CreatedAt between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime($postData['end_date']))."'";
			
	
		}
		$activeJobListStatus = $this->config->item('activeJobListStatus');

		$activeJobStatusID = '0';
		foreach($activeJobListStatus as $key=>$value){
			$activeJobStatusID.=$value.',';
		}
		$activeJobStatusID = rtrim($activeJobStatusID,",");
		$whereSearch.= " and  job.JobStatus_ID  IN (".$activeJobStatusID.")";
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('job.ID'); 
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();
		//echo $this->db->last_query()."<br><br>####<br>";die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}

	}
	
	
	/**
	* Function Name - getcappedReports()
	* Function Description  -   Get Capped Job Reports
	*/
	public function getcappedReports($offset = '',$num = '', $order_by = '',$postData = null,$UserCompanyRoleList = null){
	$this->db->select("job.JobPreset,payment_settings.OverheadCosts,(SELECT count(PersonID) FROM ".TABLE_JOB_ASSIGNMENT." as ja inner join ".TABLE_PERSON." as ja_person on ja_person.ID = ja.PersonID and ja_person.DeletedBy IS NULL  WHERE ja.JobID = job.ID AND ja.RoleID = '".COMPANY_ROLE_SALEPERSON."') As SalesPersonCount,	jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.CreatedAt,jobbase.EntityID,jobbase.Name as JobbaseName,job.JobNumber,job.ID as JoBID,job.JobBaseID,job.CompanyID,job.ClientID,job.JobStatus_ID,job.CapDate,job_assign_salesperson.ID as SalePersonID,CONCAT(job_assign_salesperson.FirstName, ' ', job_assign_salesperson.LastName) AS SalePersonName,job_status.Name as  JobStatusName,CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,
	 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_SALESPERSON."' THEN Amount ELSE 0 END) AS SalespersonPayments,
 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_VENDOR."' THEN Amount ELSE 0 END) AS VendorPayments,
 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_MANAGER."' THEN Amount ELSE 0 END) AS ManagerPayments,
 SUM(CASE WHEN payment.Direction = 'Received' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_CLIENT."' THEN Amount ELSE 0 END) AS ClientPayments,
 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_SUBCONTRACTOR."' THEN Amount ELSE 0 END) AS ContractorPayments,
 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR."' THEN Amount ELSE 0 END) AS InsuranceAdjusterPayments,
 SUM(CASE WHEN payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_MISCELLAENOUS."' THEN Amount ELSE 0 END) AS MiscPayments",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_JOB_STATUS.' AS job_status', 'job.JobStatus_ID = job_status.ID', 'left');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.'', 'left');
		$this->db->join(TABLE_PERSON.' AS job_assign_salesperson', 'job_assignment.PersonID = job_assign_salesperson.ID  and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.' and job_assignment.JobID = job.ID and job_assign_salesperson.DeletedBy IS NULL ', 'left');	
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS payment_settings', 'payment_settings.ID = jobbase.PaymentSettingsID', 'inner');
		$this->db->join(TABLE_PAYMENT.' AS payment', 'payment.JobBaseEntityID = jobbase.EntityID', 'inner');
		/*$this->db->join(TABLE_COMPANY.' AS company', 'job.CompanyID = company.ID', 'inner');
		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'left');	
		$this->db->join(TABLE_PERSON.' AS person', 'salesperson.PersonID = person.ID ', 'left');*/
		//$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID  ', 'left');
		//$whereSearch = "jobbase.DeletedBy is NULL and  scenario.JobID  is NULL   ";
		$whereSearch = "jobbase.DeletedBy is NULL ";
		$whereSearch.= " and job.CompanyID = '".$this->session->userdata('CompanyID')."'";	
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

		if(isset($postData['job_status_advance']) && $postData['job_status_advance']!="" && $postData['job_status_advance']!="Filter Job Status") {
			$whereSearch.= " and  job.JobStatus_ID = '".$postData['job_status_advance']."'";
		}
		if(isset($postData['manager']) && $postData['manager']!="") {
			$whereSearch.= " and job_assignment.PersonID = '".$postData['manager']."' and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."'";
			$activeQuery = false;	
	
		}

		if(isset($postData['sales_person']) && $postData['sales_person']!="") {		
			$whereSearch.= " and job_assignment.PersonID = '".$postData['sales_person']."' and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."'";

			$activeQuery = false;	
	
		}
		if(isset($postData['job_no']) && $postData['job_no']!="") {	
			$whereSearch.= " and job.JobNumber  = '".$postData['job_no']."'";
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
		
		if((isset($postData['amount_start']) && $postData['amount_start']!="") && (isset($postData['amount_end']) && $postData['amount_end']!="") ){
			
			
			$whereSearch.= " and jobbase.ContractAmount between  '".str_replace("$",'',trim($postData['amount_start']))."' and '".str_replace("$",'',trim($postData['amount_end']))."'";
		}


	
		if((isset($postData['start_date']) && $postData['start_date']!="") && (isset($postData['end_date']) && $postData['end_date']!="") )   {

		
		$start_date_format = DateTime::createFromFormat($this->config->item('sitedatedbslash'), $postData['start_date']);
		$postData['start_date'] = $start_date_format->format($this->config->item('sitedatedbrev'));
		$end_date_format = DateTime::createFromFormat($this->config->item('sitedatedbslash'), $postData['end_date']);
		$postData['end_date'] = $end_date_format->format($this->config->item('sitedatedbrev'));

		
		
			$whereSearch.= " and jobbase.CreatedAt between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime($postData['end_date']))."'";
			
	
		}
		
		$whereSearch.= " and  job.JobStatus_ID  IN (".JOB_STATUS_CAPPED.")";
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('job.ID'); 
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();
		//echo $this->db->last_query()."<br><br>####<br>";die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}

	}
	
	
	/**
	* Function Name - getCommissionReports()
	* Function Description  -   Get Capped Job Reports
	*/
	public function getCommissionReports($offset = '',$num = '', $order_by = '',$postData = null,$UserCompanyRoleList = null){
		$this->db->select(" job.JobPreset,payment_settings.CommissionOnProfit,
		payment_settings.CommissionOnGross,payment_settings.ManagementFee,
		payment_settings.OverheadCosts,payment_settings.DrawOnClientPayments,
		payment_settings.DrawOnContractAmount,(SELECT count(PersonID) FROM ".TABLE_JOB_ASSIGNMENT." as ja inner join ".TABLE_PERSON." as ja_person on ja_person.ID = ja.PersonID and ja_person.DeletedBy IS NULL  WHERE ja.JobID = job.ID AND ja.RoleID = '".COMPANY_ROLE_SALEPERSON."') As SalesPersonCount,
		jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.CreatedAt,
		jobbase.EntityID,jobbase.Name as JobbaseName,job.JobNumber,job.ID as JoBID,
		job.JobBaseID,job.CompanyID,job.ClientID,job.JobStatus_ID,job.CapDate,
		job_assign_salesperson.ID as SalePersonID,CONCAT(job_assign_salesperson.FirstName, ' ', job_assign_salesperson.LastName) AS SalePersonName,job_status.Name as  JobStatusName,CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,
		SUM(CASE WHEN payment.DeletedBy IS NULL and   payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_SALESPERSON."' THEN Amount ELSE 0 END) AS SalespersonPayments,
 SUM(CASE WHEN payment.DeletedBy IS NULL and payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_VENDOR."' THEN Amount ELSE 0 END) AS VendorPayments,
 SUM(CASE WHEN payment.DeletedBy IS NULL and payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_MANAGER."' THEN Amount ELSE 0 END) AS ManagerPayments,
 SUM(CASE WHEN payment.DeletedBy IS NULL and payment.Direction = 'Received' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_CLIENT."' THEN Amount ELSE 0 END) AS ClientPayments,
 SUM(CASE WHEN payment.DeletedBy IS NULL and payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_SUBCONTRACTOR."' THEN Amount ELSE 0 END) AS ContractorPayments,
 SUM(CASE WHEN payment.DeletedBy IS NULL and payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR."' THEN Amount ELSE 0 END) AS InsuranceAdjusterPayments,
 SUM(CASE WHEN payment.DeletedBy IS NULL and payment.Direction = 'Paid' AND payment.`EntityType` = '".PAYMENT_ENTITY_TYPE_MISCELLAENOUS."' THEN Amount ELSE 0 END) AS MiscPayments",false);
		$this->db->from(TABLE_JOB_BASE.' as jobbase');
		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');
		$this->db->join(TABLE_JOB_STATUS.' AS job_status', 'job.JobStatus_ID = job_status.ID', 'left');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.'', 'left');
		$this->db->join(TABLE_PERSON.' AS job_assign_salesperson', 'job_assignment.PersonID = job_assign_salesperson.ID  and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.' and job_assignment.JobID = job.ID and job_assign_salesperson.DeletedBy IS NULL ', 'left');	
		$this->db->join(TABLE_PAYMENT.' AS payment', 'payment.JobBaseEntityID = jobbase.EntityID', 'inner');
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS payment_settings', 'payment_settings.ID = jobbase.PaymentSettingsID', 'inner');		
		$whereSearch = "jobbase.DeletedBy is NULL ";
		$whereSearch.= " and job.CompanyID = '".$this->session->userdata('CompanyID')."'";	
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

		if(isset($postData['job_status_advance']) && $postData['job_status_advance']!="" && $postData['job_status_advance']!="Filter Job Status") {
			$whereSearch.= " and  job.JobStatus_ID = '".$postData['job_status_advance']."'";
		}
		if(isset($postData['manager']) && $postData['manager']!="") {
			$whereSearch.= " and job_assignment.PersonID = '".$postData['manager']."' and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."'";
			$activeQuery = false;	
	
		}

		if(isset($postData['sales_person']) && $postData['sales_person']!="") {		
			$whereSearch.= " and job_assignment.PersonID = '".$postData['sales_person']."' and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."' and job_assign_salesperson.EntityID = payment.EntityID ";
			$activeQuery = false;	
	
		}
		if(isset($postData['job_no']) && $postData['job_no']!="") {	
			$whereSearch.= " and job.JobNumber  = '".$postData['job_no']."'";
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
		
		if((isset($postData['amount_start']) && $postData['amount_start']!="") && (isset($postData['amount_end']) && $postData['amount_end']!="") ){
			
			
			$whereSearch.= " and jobbase.ContractAmount between  '".str_replace("$",'',trim($postData['amount_start']))."' and '".str_replace("$",'',trim($postData['amount_end']))."'";
		}


	
		if((isset($postData['start_date']) && $postData['start_date']!="") && (isset($postData['end_date']) && $postData['end_date']!="") )   {

		
		$start_date_format = DateTime::createFromFormat($this->config->item('sitedatedbslash'), $postData['start_date']);
		$postData['start_date'] = $start_date_format->format($this->config->item('sitedatedbrev'));
		$end_date_format = DateTime::createFromFormat($this->config->item('sitedatedbslash'), $postData['end_date']);
		$postData['end_date'] = $end_date_format->format($this->config->item('sitedatedbrev'));

		
		
			$whereSearch.= " and jobbase.CreatedAt between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime($postData['end_date']))."'";
			
	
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
		//echo $this->db->last_query()."<br><br>####<br>";//die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}

	}
	
	/**
	* Function Name - getJobStatus()
	* Function Description  -   Get all information of job status
	*/
	function getJobStatus(){
		$this->db->select('ID,Name');
		$query=$this->db->get(TABLE_JOB_STATUS);
		if($query->num_rows()>0){
			return $query->result_object();
		}
	}
	
	/**
	* Function Name - getSalespersonList()
	* Function Description - This method is used for getting all people for current company
	*/
	// function getSalespersonList(){
	// 	$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,person.EmailAddress,person.EntityID,person.CompanyID,person_role.CompanyRoleID",false);
	// 	$this->db->from(TABLE_PERSON.' AS person');
	// 	$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID and person_role.DeletedBy IS NULL', 'left');
	// 	$this->db->join(TABLE_COMPANY_ROLE.' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');
	// 	$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'person.ID = job_assignment.PersonID', 'left');
	// 	$whereSearch = "person.DeletedBy is NULL AND person.CompanyID='".$this->session->userdata('CompanyID')."' AND person_role.CompanyRoleID IN(".COMPANY_ROLE_SALEPERSON.") GROUP BY PersonID";	
	// 	$this->db->where($whereSearch);
	// 	$query = $this->db->get();
	// 	if($query->num_rows() > 0 ){ return $query->result_object(); }else{
	// 		return false;
	// 	}
	// }

	function getSalespersonList() {
		$this->db->select("person.ID as PersonID, person.FirstName, person.LastName, person.EmailAddress, person.EntityID, person.CompanyID, person_role.CompanyRoleID", false);
		$this->db->from(TABLE_PERSON . ' AS person');
		$this->db->join(TABLE_PERSON_ROLE . ' AS person_role', 'person_role.PersonID = person.ID and person_role.DeletedBy IS NULL', 'left');
		$this->db->join(TABLE_COMPANY_ROLE . ' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');
		$this->db->join(TABLE_JOB_ASSIGNMENT . ' AS job_assignment', 'person.ID = job_assignment.PersonID', 'left');
		
		$whereSearch = "person.DeletedBy is NULL AND person.CompanyID = '" . $this->session->userdata('CompanyID') . "' AND person_role.CompanyRoleID IN (" . COMPANY_ROLE_SALEPERSON . ")";
		$this->db->where($whereSearch);
		$this->db->group_by('PersonID');
	
		$query = $this->db->get();
	
		if ($query->num_rows() > 0) {
			return $query->result_object();
		} else {
			return false;
		}
	}
	
	
	/**
	* Function Name - getCommissionReportData()
	* Function Description - This method is used for getting all commission Report
	*/
	function getCommissionReportData($condition){
	
		$this->db->select('job.*,job_status.Name as jobStatusName,CONCAT(client.FirstName,space(5),'.', client.LastName) AS ClientName,CONCAT(job_assign_salesperson.FirstName,space(5),'.', job_assign_salesperson.LastName) AS SalePersonName,job_assignment.PersonID,job_assignment.JobID',FALSE);
		$this->db->from(TABLE_JOB.' as job');
		$this->db->join(TABLE_JOB_BASE.' AS job_base', 'job_base.ID = job.JobBaseID', 'inner');
		$this->db->join(TABLE_PAYMENT.' AS payment', 'payment.JobBaseEntityID = job_base.EntityID', 'inner');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.'', 'inner');
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_JOB_STATUS.' AS job_status', 'job_status.ID = job.JobStatus_ID', 'inner');
		$this->db->join(TABLE_PERSON.' AS job_assign_salesperson', 'job_assignment.PersonID = job_assign_salesperson.ID  and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.' and job_assignment.JobID = job.ID and job_assign_salesperson.DeletedBy IS NULL ', 'inner');
		$notInCodition="'Capped', 'No Job','Lead','Legal','Appraisal','Payment Plan','Canceled','Dead'";
		$inactiveCodition="'Legal','Appraisal','Payment Plan','Canceled','Dead'";
		$notInCodition=($condition['capped_job']==1)?"'No Job','Lead','Legal','Appraisal','Payment Plan','Canceled','Dead'":$notInCodition;
		
		$notInCodition=($condition['Inactive_job']==1 && $condition['capped_job']==1)?"":$notInCodition;
		$notInCodition=($condition['Inactive_job']==1)?"'Capped'":$notInCodition;
		$conditionArray="`job`.`CompanyID` = '".$this->session->userdata('CompanyID')."' AND `job_base`.`DeletedBy` IS NULL";
		
		/******Where condition section******/
		if($condition['job_status_modal']=='all_status'){
		
		}else
		if($condition['job_status_modal']=='inactive'){
			$conditionArray.=" AND `job_status`.`Name` IN (".$inactiveCodition.")";
		}elseif(!empty($condition['job_status_modal'])){
			$conditionArray.=" AND `JobStatus_ID`='".$condition['job_status_modal']."'";
		}else{
			$conditionArray.=" AND `job_status`.`Name` NOT IN (".$notInCodition.")";
		}
		
		if(!empty($condition['client_job'])){
			$conditionArray.=" and ( (client.FirstName like '%".addslashes($condition['client_job'])."%') OR  (client.LastName like '%".addslashes($condition['client_job'])."%') OR (job.JobNumber like '%".addslashes($condition['client_job'])."%') OR (job.JobPreset like '%".addslashes($condition['client_job'])."%') OR  (CONCAT( job.JobPreset,  '-', job.JobNumber ) LIKE  '%".addslashes($condition['client_job'])."%') OR  (CONCAT( client.FirstName,' ', client.LastName ) LIKE  '%".addslashes($condition['client_job'])."%') ) and  client.DeletedBy is NULL";
		}
		
		if($condition['Inactive_job']!='1'){
			if($condition['capped_job']!='1'){
				if(!empty($condition['report_from']) && !empty($condition['report_to'])){
					$report_from=date($this->config->item('sitedatedbrev'),strtotime($condition['report_from']));
					$report_to=date($this->config->item('sitedatedbrev'),strtotime($condition['report_to']));
					$conditionArray.=" and payment.Date BETWEEN '".$report_from."' AND '".$report_to."'";
				}
			}
		}
		$postData = $condition;
		//job_status_modal=&report_status_modal=reports_commission&SSstart_date=05%2F01%2F17&SSend_date=05%2F15%2F17&job_number=&client_name=&repname=&contract_amt_min=21&contract_amt_max=3333&submit2=Search&advance_site_filter=&sortfield=&sortorder=
		
		/* if(isset($postData['manager']) && $postData['manager']!="") {
			$conditionArray.= " and job_assignment.PersonID = '".$postData['manager']."' and job_assignment.RoleID = '".COMPANY_ROLE_MANAGER."'";
			$activeQuery = false;	
	
		} */

		if(isset($postData['report_repname']) && $postData['report_repname']!="") {		
			$conditionArray.= " and CONCAT(job_assign_salesperson.FirstName, ' ', job_assign_salesperson.LastName) like '%".$postData['report_repname']."%' ";
			$activeQuery = false;	
		}
		
	/* 	if(isset($postData['job_number']) && $postData['job_number']!="") {	
			$conditionArray.= " and job.JobNumber  = '".$postData['job_number']."'";
			$activeQuery = false;	
	
		}
		if(isset($postData['client_name']) && $postData['client_name']!="") {
			$conditionArray.=  " and CONCAT(client.FirstName,' ',client.LastName) like '%".$postData['client_name']."%' and client.DeletedBy is NULL";
			$activeQuery = false;	
	
		} */
		
		/* if((isset($postData['contract_amt_min']) && $postData['contract_amt_min']!="") && (isset($postData['contract_amt_max']) && $postData['contract_amt_max']!="") ){
			$conditionArray.= " and job_base.ContractAmount between  '".str_replace("$",'',trim($postData['contract_amt_min']))."' and '".str_replace("$",'',trim($postData['contract_amt_max']))."'";
		} */
		
		//echo $conditionArray;
		
		/******Where condition section*******/
		$this->db->where($conditionArray);
		/*  
			@Developer: Ahan
			@Method: from reportmodel.php
			@Params: 
			@Creation Date: 10/29/2018
			@Description: order by job.JobNumber.
		*/
		$this->db->order_by('job.JobNumber','desc');
		$this->db->group_by('job.JobBaseID');
		
		$query=$this->db->get();
		//echo $this->db->last_query();die;
		
		if($query->num_rows()>0){
			//echo "<pre>";
			//print_r($query->result_object());
			return $query->result_object();
		}
	}
	
	/**
	* Function Name - getJobReportData()
	* Function Description - This method is used for getting all commission Report
	*/
	function getJobReportData($condition){
		$this->load->model('paymentmodel', 'PaymentModel');
		$IncomeAccount=$this->PaymentModel->getAccountInfoWithNameCat('Customer Payment','Name');
		$this->db->select("job.*,job_status.Name as jobStatusName,CONCAT(client.FirstName,space(5),".", client.LastName) AS ClientName,CONCAT(job_assign_salesperson.FirstName,space(5),".", job_assign_salesperson.LastName) AS SalePersonName,job_assignment.PersonID,job_assignment.JobID,job_base.ContractAmount,(SELECT sum(Amount) FROM ".TABLE_PAYMENT." as p RIGHT JOIN job_base as j ON p.JobBaseEntityID=j.EntityID WHERE p.DeletedBy is NULL AND job.JobBaseID=j.ID AND p.Credit='".$IncomeAccount."' AND p.EntityType='CLT' ) As ClientPayment",FALSE);
		$this->db->from(TABLE_JOB.' as job');
		$this->db->join(TABLE_JOB_BASE.' AS job_base', 'job_base.ID = job.JobBaseID', 'inner');
		$this->db->join(TABLE_PAYMENT.' AS payment', 'payment.JobBaseEntityID = job_base.EntityID', 'inner');
		$this->db->join(TABLE_JOB_ASSIGNMENT.' AS job_assignment', 'job.ID = job_assignment.JobID ', 'inner');//and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.'
		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');
		$this->db->join(TABLE_JOB_STATUS.' AS job_status', 'job_status.ID = job.JobStatus_ID', 'inner');
		$this->db->join(TABLE_PERSON.' AS job_assign_salesperson', 'job_assignment.PersonID = job_assign_salesperson.ID and job_assignment.JobID = job.ID and job_assign_salesperson.DeletedBy IS NULL ', 'inner');// and job_assignment.RoleID = '.COMPANY_ROLE_SALEPERSON.' 
		$conditionArray="`job`.`CompanyID` = '".$this->session->userdata('CompanyID')."' AND `job_base`.`DeletedBy` IS NULL";
		
		$notInCodition="'Capped', 'No Job','Lead','Legal','Appraisal','Payment Plan','Canceled','Dead'";
		$inactiveCodition="'Legal','Appraisal','Payment Plan','Canceled','Dead'";
		$notInCodition=($condition['capped_job']==1)?"'No Job','Lead','Legal','Appraisal','Payment Plan','Canceled','Dead'":$notInCodition;
		
		if($condition['job_status_modal']=='all_status'){
		
		}else
		if($condition['job_status_modal']=='inactive'){
			$conditionArray.=" AND `job_status`.`Name` IN (".$inactiveCodition.")";
		}elseif(!empty($condition['job_status_modal'])){
			$conditionArray.=" AND `JobStatus_ID`='".$condition['job_status_modal']."'";
		}else{
			$conditionArray.=" AND `job_status`.`Name` NOT IN (".$notInCodition.")";
		}
		
		if(isset($condition['report_repname']) && $condition['report_repname']!="") {		
			$conditionArray.= " and CONCAT(job_assign_salesperson.FirstName, ' ', job_assign_salesperson.LastName) like '".$condition['report_repname']."' ";
			$activeQuery = false;	
		}
		
		//pr($condition);
		//echo $conditionArray;die();
		if($condition['capped_job']==1){
			$InCodition="'Capped'";
			$conditionArray.=" and `job_status`.`Name` IN (".$InCodition.")";
		}else if($condition['active_job']==1){
			$InCodition="'Sub 2','Job Contract','Supplementing','In Production','Final Invoiced','Capping'";
			$conditionArray.=" and `job_status`.`Name` IN (".$InCodition.")";
		}else{
			if(!empty($condition['client_job'])){
				$conditionArray.=" and ( (client.FirstName like '%".addslashes($condition['client_job'])."%') OR  (client.LastName like '%".addslashes($condition['client_job'])."%') OR (job.JobNumber like '%".addslashes($condition['client_job'])."%') OR (job.JobPreset like '%".addslashes($condition['client_job'])."%') OR  (CONCAT( job.JobPreset,  '-', job.JobNumber ) LIKE  '%".addslashes($condition['client_job'])."%') OR  (CONCAT( client.FirstName,' ', client.LastName ) LIKE  '%".addslashes($condition['client_job'])."%') ) and  client.DeletedBy is NULL";
			}
			if(!empty($condition['sales_person'])){
				$conditionArray.=" and job_assignment.PersonID IN (".$condition['sales_person'].") and job_assignment.RoleID = '".COMPANY_ROLE_SALEPERSON."'";
			}
			if(!empty($condition['report_from']) && !empty($condition['report_to'])){
				$report_from=date($this->config->item('sitedatedbrev'),strtotime($condition['report_from']));
				$report_to=date($this->config->item('sitedatedbrev'),strtotime($condition['report_to']));
				$conditionArray.=" and payment.Date BETWEEN '".$report_from."' AND '".$report_to."'";
			}
		}
		
		
		
		$this->db->where($conditionArray);
		$this->db->order_by('job_assign_salesperson.FirstName','desc');
		$this->db->group_by('job.JobBaseID');
		$query=$this->db->get();
		//echo $this->db->last_query();die;
		
		
		//echo $query->num_rows();die();
		
		if($query->num_rows()>0){
			return $query->result_object();
		}
	}

## End Extend    
}
