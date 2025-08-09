<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Leads extends MY_Controller {
		var $data = array();
		var $error = array();
		var $template = array();
		var $middle = '';
		var $left = '';
		var $right = '';
		public function __construct() {
		parent::__construct();
		parent::gettheme();
		parent::validateUserLogin();					
			$this->load->model('LeadModel','LeadModel');
			$this->load->helper('general');
			do_magic();
			if(check_privileges('jobs-page')==false){
				redirect("dashboard/nopermisson");
			}
		}
	/**
	* Function Name - index()
	* Function Description  -   Show Jobs Details (Search and Sort)
	*/
	public function index()
	{
		//die("dd");
		$States = $this->UniversalModel->getRecords(TABLE_STATES,array());	
		$postData  = $_GET;
		$SearchPaging= $this->paramData($postData);
		$sortField = 'client.FirstName'; 
		$sortOrder = 'asc';
		$this->data['UserCompanyRoleList'] =	$this->LeadModel->getPersonRoleList();
		if(isset($postData['sortorder']) && $postData['sortorder']!="") {
			$sortOrder = $postData['sortorder'];
		}
		 // Sorting Field Name		 
			$sortOrderJob = 'asc';
			$sortOrderName = 'asc';
			$sortOrderAdjustor = 'asc';
			$sortOrderClaim = 'asc';
			$sortOrderCompany = 'asc';
			$sortOrderAmount = 'asc';
            $sortOrderClient = 'desc';
			$sortOrderManager = 'asc';
			$sortOrderSalePerson = 'asc';
			$sortOrderNote = 'asc';
			$showCursor = '';
			$showCursorName = '';
			$showCursorAmount = '';
			$showCursorManager = '';
            $showCursorClient = '';
			$showCursorSalePerson = '';
			$showCursorNote = '';
			$showCursorAdjustor = '';
			$showCursorClaim = '';
			$showCursorCompany = '';
		
		if(isset($postData['sortfield']) && $postData['sortfield']!="") {
				if($postData['sortfield'] == 'job' ) {
					$sortField = 'job.JobNumber';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderJob = 'desc';
								$showCursor = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderJob = 'asc';
								$showCursor = 'on';
						}
				}elseif($postData['sortfield'] == 'name' ) {
					$sortField = 'jobbase.Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderName = 'desc';
								$showCursorName = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderJob = 'asc';
								$showCursorName = 'on';
						}
				}elseif($postData['sortfield'] == 'amount' ) {
					$sortField = 'jobbase.ContractAmount';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderAmount = 'desc';
								$showCursorAmount = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderAmount = 'asc';
								$showCursorAmount = 'on';
						}
				}elseif($postData['sortfield'] == 'client' ) {
					$sortField = 'client.FirstName';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderClient = 'desc';
								$showCursorClient = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderClient = 'asc';
								$showCursorClient = 'on';
						}
				}elseif($postData['sortfield'] == 'salesperson' ) {
					$sortField = 'job_assign_salesperson.FirstName';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderSalePerson = 'desc';
								$showCursorSalePerson = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderSalePerson = 'asc';
								$showCursorSalePerson = 'on';
						}
				}elseif($postData['sortfield'] == 'company' ) {
					$sortField = 'insurancecompany.Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderCompany = 'desc';
								$showCursorCompany = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderCompany = 'asc';
								$showCursorCompany = 'on';
						}
				}elseif($postData['sortfield'] == 'claim' ) {
					$sortField = 'job.ClaimNumber';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderClaim = 'desc';
								$showCursorClaim = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderClaim = 'asc';
								$showCursorClaim = 'on';
						}
				}elseif($postData['sortfield'] == 'notes' ) {
					$sortField = 'job_note.Note';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderNote = 'desc';
								$showCursorNote = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderNote = 'asc';
								$showCursorNote = 'on';
						}
				}else {
					
					
				}
				
			}
		$offset = 0;
		if(isset($_GET['per_page']) && $_GET['per_page']!="") { 
				$offset = $_GET['per_page'];
		}
		
		
		if ($this->input->get('pagelimit')) {
            $pagelimit = $this->input->get('pagelimit');
			$this->session->set_userdata('pagelimit',$pagelimit);
        }
        else{
           $pagelimit = DEFAULT_PAGINATION_LIMIT;
        }
		
		if($this->session->userdata('pagelimit')){			
			$pagelimit = $this->session->userdata('pagelimit');
		}
		
		$this->data['pagelimit'] = $pagelimit;
		$orderBy = array($sortField,$sortOrder);
		$this->load->library('pagination');  
		$config['per_page']= $pagelimit;
		$config['uri_segment'] = 3;
		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$this->data['page'] = $offset;
		$config['page_query_string'] = TRUE;
		$GetRequestData   = $_REQUEST;
		$getSalesperson = $this->LeadModel->getSalesperson();
		$manager = $this->LeadModel->getManager();
        $client = $this->LeadModel->getClient();
		$config['base_url']= base_url().'/jobs/index'.$SearchPaging; 
		$this->data['SearchPaging'] = $SearchPaging;
		$JobRecords = $this->LeadModel->getJobs($offset,$config['per_page'],$orderBy ,$_GET,$this->data['UserCompanyRoleList']);	
//echo $this->db->last_query();	die;	

		$config['total_rows'] = count($this->LeadModel->getJobs('','','',$_GET,$this->data['UserCompanyRoleList']));
		
		$this->pagination->initialize($config);
		$this->data['paginglinks'] = $this->pagination->create_links();
		//echo $current = $this->pagination->current_place();
		
		$this->data['States'] = $States;
		$this->data['JobRecords'] = $JobRecords;
        $this->data['client'] = $client;
		$this->data['manager'] = $manager;
		$this->data['Salesperson'] = $getSalesperson;			
		$this->data['showCursor'] = $showCursor;
		$this->data['showCursorName'] = $showCursorName;
		$this->data['showCursorAmount'] = $showCursorAmount;
                $this->data['showCursorClient'] = $showCursorClient;
		$this->data['showCursorManager'] = $showCursorManager;
		$this->data['showCursorSalePerson'] = $showCursorSalePerson;
		$this->data['showCursorNote'] = $showCursorNote;
		$this->data['sortOrderJob'] = $sortOrderJob;
		$this->data['sortOrderAdjustor'] = $sortOrderAdjustor;
		$this->data['showCursorAdjustor'] = $showCursorAdjustor;
		$this->data['sortOrderClaim'] = $sortOrderClaim;
		$this->data['showCursorClaim'] = $showCursorClaim;
		
		$this->data['sortOrderCompany'] = $sortOrderCompany;
		$this->data['InsuranceAdjustor'] = $this->LeadModel->getInsuranceAdjustor();
		$this->data['showCursorCompany'] = $showCursorCompany;
		
		$this->data['sortOrderName'] = $sortOrderName;
		$this->data['sortOrderAmount'] = $sortOrderAmount;
		$this->data['sortOrderManager'] = $sortOrderManager;
        $this->data['sortOrderClient'] = $sortOrderClient;
		$this->data['sortOrderSalePerson'] = $sortOrderSalePerson;
		$this->data['sortOrderNote'] = $sortOrderNote;
		$this->data['title'] = 'Jobs';
		$this->data['JobStatus'] = $this->LeadModel->getJobStatus();
		
		// Display Pagination Records
				
		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);		
		$this->data['paging_result_start'] = $paging['paging_result_start'];
		$this->data['paging_result_end'] = $paging['paging_result_end'];
		$this->data['paging_result_total'] = $paging['paging_result_total'];
		
		$TotalLeads = $this->LeadModel->getCountLeadJob($this->data['UserCompanyRoleList']);
		$TotalActives = $this->LeadModel->getCountActiveJob($this->data['UserCompanyRoleList']);
		$Totalcappeds = $this->LeadModel->getCountCappedJob($this->data['UserCompanyRoleList']);
		$this->data['TotalLeads'] = $TotalLeads;
		$this->data['TotalActives'] = $TotalActives;
		$this->data['Totalcappeds'] = $Totalcappeds;
	
		
		
		$this->load->view('leads/index',$this->data);
	}
	

	/**
	* Function Name - add()
	* Function Description  -   Add Job Details
	*/
	public function add(){
		
			if(check_privileges('add-job')==false){				
				redirect("dashboard/nopermisson");
			}
		
		//pr($_POST);
		$this->data['title'] = 'Add Job';
		        $UserId = $this->session->userdata('user_id');
				$this->form_validation->set_rules("job", "Job", "trim|required|max_length[100]");
				$this->form_validation->set_rules("name", "Name", "trim|required|max_length[100]");
                $this->form_validation->set_rules("client", "Client", "trim|required");
				//$this->form_validation->set_rules("sales_person", "Salesperson", "trim|required|xss_clean");
				$this->form_validation->set_rules("contract_amt", "Contract Amount", "trim|required");
				//$this->form_validation->set_rules("manager", "Manager", "trim|required|xss_clean");
				$this->form_validation->set_rules("CommissionOnProfit", "Commission on profit", "trim|required");
				$this->form_validation->set_rules("CommissionOnGross", "Commission on gross", "trim|required");
				//$this->form_validation->set_rules("fixed_lead_cost", "Fixed Lead Cost", "trim|required|xss_clean");
				//$this->form_validation->set_rules("gross_lead_cost", "Gross Lead Cost", "trim|required|xss_clean");
				$this->form_validation->set_rules("ManagementFee", "Management fee", "trim|required");
				$this->form_validation->set_rules("OverheadCosts", "Overhead costs", "trim|required");
				$this->form_validation->set_rules("DrawOnClientPayments", "Draw on client payement", "trim|required");
				$this->form_validation->set_rules("DrawOnContractAmount", "Draw on contract amount", "trim|required");
                if($this->form_validation->run() == false){
				}else{
					
			    $company = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId));
				
				$this->data = array(	
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
				$entity = $this->UniversalModel->save(TABLE_ENTITY,$this->data);
			    // Insert data in paymentsettins table
				$CommissionOnProfit    =   str_replace("%",'',trim($this->input->post('CommissionOnProfit')));
				$CommissionOnGross =   str_replace("%",'',trim($this->input->post('CommissionOnGross')));
				$ManagementFee =   str_replace("%",'',trim($this->input->post('ManagementFee')));
				$OverheadCosts     =   str_replace("%",'',trim($this->input->post('OverheadCosts')));
				$DrawOnClientPayments     =   str_replace("%",'',trim($this->input->post('DrawOnClientPayments')));
				$DrawOnContractAmount     =   str_replace("%",'',trim($this->input->post('DrawOnContractAmount')));
						$this->data = array(	
						'CommissionOnProfit'=>$CommissionOnProfit, 
						'CommissionOnGross '=>$CommissionOnGross,
						'ManagementFee '=>$ManagementFee,
						'OverheadCosts '=>$OverheadCosts,
						'DrawOnClientPayments '=>$DrawOnClientPayments,
						'DrawOnContractAmount '=>$DrawOnContractAmount,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
				$this->data  =  array_map('trim', $this->data);
				$paymentsettings =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$this->data);
				// Insert data in jobbase table
				$contract_amt    =   str_replace("$",'',trim($this->input->post('contract_amt')));
				$fixed_lead_cost =   str_replace("$",'',trim($this->input->post('fixed_lead_cost')));
				$gross_lead_cost =   str_replace("$",'',trim($this->input->post('gross_lead_cost')));
				$permit_cost     =   str_replace("$",'',trim($this->input->post('permit_cost')));
				
				if($permit_cost!="") {
					
					$permit_cost = $permit_cost;
				}else {
					$permit_cost = '0.00';
					
				}
						$this->data = array(	
						'Name'=>$this->input->post('name'), 
						'PaymentSettingsID'=>$paymentsettings,
						'EntityID'=>$entity,
						'ContractAmount'=>$contract_amt,
						'FixedLeadCost'=>$fixed_lead_cost,
						'GrossLeadCostPercentage'=>$gross_lead_cost,
						'SalespersonID'=>$this->input->post('sales_person'),
						'Permit'=>$permit_cost,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
				$this->data  =  array_map('trim', $this->data);
				$jobbase =  $this->UniversalModel->save(TABLE_JOB_BASE,$this->data);
				
				

				// Insert Address 
				$JobAddressData = array(	
						'AddressLine1'=>$this->input->post('JobAddress'), 						
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
				
				$JobAddress =  $this->UniversalModel->save(TABLE_ADDRESS,$JobAddressData);
				
			    // Insert data in job table
				
						$this->data = array(	
						'JobBaseID'=>$jobbase, 
						'JobNumber'=>$this->input->post('job'),
						'JobLabel'=>$this->input->post('JobLabel'),
						'JobAddress'=>$JobAddress,
						'ClientID'=>$this->input->post('client'),
						'CompanyID'=>$company->CompanyID,						
						'ManagerID'=>$this->input->post('manager'),
						'InsuranceAdjusterID'=>$this->input->post('insurance'),
						'ClaimNumber'=>$this->input->post('ClaimNumber'),
						'JobStatus_ID'=>$this->input->post('JobStatus_ID'),
						);
				$job =  $this->UniversalModel->save(TABLE_JOB,$this->data);
				
				
				$note = $this->input->post('note_new');			
				if(!empty($note)){				
					foreach($note as $key => $notes){
						$this->data = array(	
									'Note'=>$notes, 
									'JobID '=>$job,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
						$job_note =  $this->UniversalModel->save(TABLE_JOB_NOTE,$this->data);
						$nt_last_id ++;
					}
			  	}
				
				$document = $this->input->post('move_document');					
					if (!is_dir(SITE_DOCUMENT_ROOT.'assets/Jobs/'.$job.'/')) {
							mkdir(SITE_DOCUMENT_ROOT.'assets/Jobs/'.$job.'/', 0777, true);
					}
					if(!empty($document)){ 
					foreach($document as $key => $document){
						if(file_exists(SITE_DOCUMENT_ROOT.'assets/jobstemp/'.$document)){
							rename(SITE_DOCUMENT_ROOT.'assets/jobstemp/'.$document,SITE_DOCUMENT_ROOT.'assets/Jobs/'.$job.'/'.$document);
						 	$documentdata = array(
									'Name'=>$document, 
									'JobID '=>$job,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
							$job_document =  $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$documentdata);
						}
					}
				
				}
				
					$this->session->set_flashdata("message", "Job saved successfully!");
					redirect("jobs",'refresh');
				}
				$this->data['Salesperson'] = $this->LeadModel->getSalesperson();
				$this->data['manager'] = $this->LeadModel->getManager();
				$this->data['InsuranceAdjustor'] = $this->LeadModel->getInsuranceAdjustor();
				$this->data['JobStatus'] = $this->LeadModel->getJobStatus();
                $this->data['client'] = $this->LeadModel->getClient();
				$this->data['InsuranceCompanies'] = $this->UniversalModel->getRecords(TABLE_INSURANCE_COMPANY,array('DeletedBy'=>NULL));
				//$CustomerData = $this->UniversalModel->getRecord(TABLE_CUSTOMER,array('ID' => getDefaultCustomerId()));
				//$PaymentSettingsID = $CustomerData->PaymentSettingsID;
				
				$CompanyUserData = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID' => $UserId));		
				$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $CompanyUserData->CompanyID));	
				
				$PaymentSettingsID = $CompanyData->PaymentSettingsID;
				$PaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PaymentSettingsID));	
				$this->data['PaymentSettingData'] =  $PaymentSettingData;
				$this->load->view('leads/add',$this->data);
	 }
	
	
	 /**
 * Function Name - edit()
 * Function Description  -   Update job Details
 */
 
       public function edit($id='',$pageFrom = ''){
		   
			
			if(check_privileges('edit-job')==false){
				
				redirect("dashboard/nopermisson");
			}
		
				$ClientCompanyID = $this->session->userdata('CompanyID');		
					$this->load->model('CompanyModel','CompanyModel');	
					$this->load->model('ClientModel','ClientModel');
					$this->data['JobPreset'] = $this->CompanyModel->getCompanyPreset($ClientCompanyID);
		
		// echo '<pre>';print_r($this->data['notesDetails']);die;
                $UserId = $this->session->userdata('user_id');
                $this->data['jobDetails'] = $this->LeadModel->getUserJobs('',$id);
				$jobID = $this->data['jobDetails'][0]['JOBID'];
				$getAssignedPerson = $this->LeadModel->getAssignPersonByJobID($jobID); 
				$this->data['getAssignedPerson'] = $getAssignedPerson;
				//pr($this->data['getAssignedPerson']);die;
				
				//pr( $this->data['jobDetails']);die;
				$ClientInfo = $this->ClientModel->getClientsDetail('',$this->data['jobDetails'][0]['ClientID']);
				
				$ClientAddress = '';
				$this->data['ClientInfo'] = $ClientInfo;
				 $this->data['JobAddressData'] = $this->LeadModel->getJobAddress($this->data['jobDetails'][0]['JobAddress']);
				
				$jobIDDocument = $this->data['jobDetails'][0]['JOBID'];
				$jobIDNotes = $this->data['jobDetails'][0]['JOBID'];
				$this->form_validation->set_rules("job", "Job", "trim|required|max_length[100]");
				//$this->form_validation->set_rules("name", "Name", "trim|required|max_length[100]|xss_clean");
                 $this->form_validation->set_rules("client", "Client", "trim|required|xss_clean");
				//$this->form_validation->set_rules("sales_person", "Salesperson", "trim|required|xss_clean");
				$this->form_validation->set_rules("contract_amt", "Contract Amount", "trim|required");
				//$this->form_validation->set_rules("manager", "Manager", "trim|required|xss_clean");
				$this->form_validation->set_rules("CommissionOnProfit", "Commission on profit", "trim|required");
				$this->form_validation->set_rules("CommissionOnGross", "Commission on gross", "trim|required");
				//$this->form_validation->set_rules("fixed_lead_cost", "Fixed Lead Cost", "trim|required|xss_clean");
				//$this->form_validation->set_rules("gross_lead_cost", "Gross Lead Cost", "trim|required|xss_clean");
				$this->form_validation->set_rules("ManagementFee", "Management fee", "trim|required");
				$this->form_validation->set_rules("OverheadCosts", "Overhead costs", "trim|required");
				//$this->form_validation->set_rules("permit_cost", "Permit ", "trim|required|xss_clean");
				$this->form_validation->set_rules("DrawOnClientPayments", "Draw on client payement", "trim|required");
				$this->form_validation->set_rules("DrawOnContractAmount", "Draw on contract amount", "trim|required");
				
				if ($this->form_validation->run() == FALSE) 
				{ 
				}
				else
				{
				
				$JobAddress = NUll;
				$JobLabel = '';
					// Insert Address 
					if($this->input->post('use_client_address')=="yes") {	
						if($this->input->post('JobAddressID') && $this->input->post('JobAddressID')!='0' ) {				
							$JobAddressData = array(	
							'AddressLine1'=>$this->input->post('Jobaddress1'),
									'AddressLine2'=>$this->input->post('Jobaddress2'),
									'City'=>$this->input->post('Jobcity'),
									'State'=>$this->input->post('Jobstate'),							
									'Zip'=>$this->input->post('Jobzip'),
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);				
							$JobAddressUpdate =  $this->UniversalModel->save(TABLE_ADDRESS,$JobAddressData,'ID',$this->input->post('JobAddressID'));
							$JobAddress = $this->input->post('JobAddressID');
							
						
						}else {
						
							if($this->input->post('Jobaddress1')){
							
								$JobAddressData = array(	
									'AddressLine1'=>$this->input->post('Jobaddress1'),
									'AddressLine2'=>$this->input->post('Jobaddress2'),
									'City'=>$this->input->post('Jobcity'),
									'State'=>$this->input->post('Jobstate'),							
									'Zip'=>$this->input->post('Jobzip'),
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
								);				
								$JobAddress =  $this->UniversalModel->save(TABLE_ADDRESS,$JobAddressData);
							}
							
						}		
					}elseif($this->input->post('use_client_address')=="no"){
						
						if($this->input->post('JobLabel')){
							
							$JobLabel = $this->input->post('JobLabel');
						}
						
						
					}
					
					//pr($_POST);die;
				// Update data in paymentsettins table
				$CommissionOnProfit    =   str_replace("%",'',trim($this->input->post('CommissionOnProfit')));
				$CommissionOnGross =   str_replace("%",'',trim($this->input->post('CommissionOnGross')));
				$ManagementFee =   str_replace("%",'',trim($this->input->post('ManagementFee')));
				$OverheadCosts     =   str_replace("%",'',trim($this->input->post('OverheadCosts')));
				$DrawOnClientPayments     =   str_replace("%",'',trim($this->input->post('DrawOnClientPayments')));
				$DrawOnContractAmount     =   str_replace("%",'',trim($this->input->post('DrawOnContractAmount')));
						$this->data = array(	
						'CommissionOnProfit'=>$CommissionOnProfit, 
						'CommissionOnGross '=>$CommissionOnGross,
						'ManagementFee '=>$ManagementFee,
						'OverheadCosts '=>$OverheadCosts,
						'DrawOnClientPayments '=>$DrawOnClientPayments,
						'DrawOnContractAmount '=>$DrawOnContractAmount,
						'UpdatedBy'=>$UserId
						);
				$this->data  =  array_map('trim', $this->data);
				$paymentsettings =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$this->data,'ID',$this->input->post('paymentsetting_id'));
				// Update data in jobbase table
				$contract_amt    =   str_replace("$",'',trim($this->input->post('contract_amt')));
				$fixed_lead_cost =   str_replace("$",'',trim($this->input->post('fixed_lead_cost')));
				$gross_lead_cost =   str_replace("$",'',trim($this->input->post('gross_lead_cost')));
				$permit_cost     =   str_replace("$",'',trim($this->input->post('permit_cost')));
				$this->data = array(	
						'Name'=>$this->input->post('name'), 
						'ContractAmount'=>$contract_amt,						
						/*'SalespersonID'=>$this->input->post('sales_person'),	*/					
						'UpdatedBy'=>$UserId
						);
				$jobbase =  $this->UniversalModel->save(TABLE_JOB_BASE,$this->data,'ID',$id);
			    // Update data in job table
				$jobbaseData = array(							
						'JobLabel'=>$JobLabel,
						'JobAddress'=>$JobAddress,
						'ClientID'=>$this->input->post('client'),
						/*'ManagerID'=>$this->input->post('manager'),
						'InsuranceAdjusterID'=>$this->input->post('insurance'),*/
						'ClaimNumber'=>$this->input->post('ClaimNumber'),
						'JobStatus_ID'=>$this->input->post('JobStatus_ID'),
						
						);
				
				$job =  $this->UniversalModel->save(TABLE_JOB,$jobbaseData,'JobBaseID',$id);
				 // echo $this->db->last_query();die;				  
				 $noteData = $this->LeadModel->getNotesDetails('',$id);
				
				$note_ids = array();
				if(!empty($noteData)){
					foreach($noteData as $noteid){
					//echo '<pre>';print_r($phoneid);
						if(!empty($noteid['noteID'])){
							$note_ids[]= $noteid['noteID'];
						}
					}
				} 
				if($this->input->post('jobnoteid')){
					$noteid = $this->input->post('jobnoteid');
				}else{
					$noteid =array();
				}
				$note = $this->input->post('notes');
				$note_new = $this->input->post('note_new');
			
				// Update data in job note table
				if(!empty($noteid)){
					foreach($noteid as $key => $note_val){
								$this->data['notes'] = array(
									'Note'=>$note[$key],
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
							$noteID =  $this->UniversalModel->save(TABLE_JOB_NOTE,$this->data['notes'],'ID',$note_val);
						
					}
				}
			
				// Delete DocumentDetails
				
				 $delete_notes = $this->input->post('delete_notes');
				if(!empty($delete_notes)){ 
					foreach($delete_notes as $key => $note_widget){
						if($note_widget!=""){
								$noteDataDel['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
								$noteDataDel['DeletedBy']= $UserId;
								$this->UniversalModel->save(TABLE_JOB_NOTE,$noteDataDel,"ID",$note_widget);
								
						}	
					
					}
				
				}	
				
				
				
				if(!empty($note_new)){				
					foreach($note_new as $key => $notes_new){
						$this->data['newnotes'] = array(	
									'Note '=>$note_new[$key],
									'JobID'=>$jobIDNotes,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
						$jobNewID =  $this->UniversalModel->save(TABLE_JOB_NOTE,$this->data['newnotes']);					
						
					}
				}
			
			
				// Delete DocumentDetails
				
				 $delete_doc = $this->input->post('delete_doc');
				if(!empty($delete_doc)){ 
					foreach($delete_doc as $key => $doc){
						if($doc!=""){
							$docDetail = $this->LeadModel->getDocumentById($doc);
							if($docDetail['ID']!=""){
								
								$documentdata = array(
									'DeletedBy'=>$UserId,
									'DeletedAt'=>date($this->config->item('sitedatedbtimerev'))
								
									);
								$job_document =  $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$documentdata,'ID',$docDetail['ID']);
								
									//unlink(SITE_DOCUMENT_ROOT.'assets/Jobs/'.$docDetail['JobID'].'/'.$docDetail['Name']);
							}
							
						}	
					
					}
				
				}				
					
				
				// End Unlink
				 
				 // Upload Docoment Start
				 $document = $this->input->post('move_document');
					
					if (!is_dir(SITE_DOCUMENT_ROOT.'assets/Jobs/'.$jobIDDocument.'/')) {
							mkdir(SITE_DOCUMENT_ROOT.'assets/Jobs/'.$jobIDDocument.'/', 0777, true);
					}
					if(!empty($document)){ 
					foreach($document as $key => $document){
						if(file_exists(SITE_DOCUMENT_ROOT.'assets/jobstemp/'.$document)){
							rename(SITE_DOCUMENT_ROOT.'assets/jobstemp/'.$document,SITE_DOCUMENT_ROOT.'assets/Jobs/'.$jobIDDocument.'/'.$document);
						 	$documentdata = array(
									'Name'=>$document, 
									'JobID '=>$jobIDDocument,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
							$job_document =  $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$documentdata);
						}
					}
				
				}
				  // end  Docoment Start
				 
				$this->data['jobDetails'] = $this->LeadModel->getUserJobs('',$id);
				
				$this->LeadModel->DeleteAssignPersonByJobID($jobID);	
				
					// Save Data in Job Assignment :
				  /* Sale Person*/
				  if($this->input->post('sales_person') && is_array($this->input->post('sales_person')) && count($this->input->post('sales_person')) > 0) {
					  $dataforSalesPerson = array();
					  $sales_person_input = array_unique($this->input->post('sales_person'));
					  foreach($sales_person_input as $salespersonValue){
						  
						  if($salespersonValue!=""){
								$dataforSalesPerson['JobID'] 	=  $jobID; 
								$dataforSalesPerson['PersonID'] =  $salespersonValue; 
								$dataforSalesPerson['RoleID'] 	= 	COMPANY_ROLE_SALEPERSON; 
								$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$dataforSalesPerson);
								
						  }
					  }
					  
				  }
				  
				  /* Insurance Adjustor*/
				  if($this->input->post('insurance') && is_array($this->input->post('insurance')) && count($this->input->post('insurance')) > 0) {
					  $dataforInsurancePerson = array();
					    $insurance_person_input = array_unique($this->input->post('insurance'));
					  foreach($insurance_person_input as $insurancePersonValue){
						  
						  if($insurancePersonValue!=""){
								$dataforInsurancePerson['JobID'] 	=  $jobID; 
								$dataforInsurancePerson['PersonID'] =  $insurancePersonValue; 
								$dataforInsurancePerson['RoleID'] 	= 	COMPANY_ROLE_INSURANCEADJUSTER; 
								$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$dataforInsurancePerson);
								
						  }
					  }
					  
				  }
				  /* Manager*/
				  if($this->input->post('manager') && is_array($this->input->post('manager')) && count($this->input->post('manager')) > 0) {
					  $dataforManager = array();
					   $manager_person_input = array_unique($this->input->post('manager'));
					  foreach($manager_person_input as $managerpersonValue){
						  
						  if($managerpersonValue!=""){
								$dataforManager['JobID'] 	=  $jobID; 
								$dataforManager['PersonID'] =  $managerpersonValue; 
								$dataforManager['RoleID'] 	= 	COMPANY_ROLE_MANAGER; 
								$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$dataforManager);
								
						  }
					  }
					  
				  }
				  
				
				// Save Company Activity
						$activity_type = ACTIVITY_TYPE_JOB_EDIT;					
						$activity_action = 'Updated';
						$activity_object =  'Job';
						$activity_object_id =  $jobID;					
						$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
				// end Save Company Activity
				//end 
				
				
				$this->session->set_flashdata('message','Job updated successfully');
				
				
				if($pageFrom!="") {
					
					redirect('view-job/'.$id, 'refresh');
				}else {
					redirect('leads', 'refresh');
				}
				
				}
				$this->data['pageFrom'] =$pageFrom;
				$this->data['title'] = 'Edit Job';
                                $this->data['client'] = $this->LeadModel->getClient();
				$this->data['Salesperson'] = $this->LeadModel->getSalesperson();
				$this->data['manager'] = $this->LeadModel->getManager();
					$this->data['InsuranceAdjustor'] = $this->LeadModel->getInsuranceAdjustor();
				$this->data['notesDetails'] = $this->LeadModel->getNotesDetails('',$jobIDNotes);
				$this->data['DocumentDetails'] = $this->LeadModel->getDocuments($jobIDDocument);
				$CustomerData = $this->UniversalModel->getRecord(TABLE_CUSTOMER,array('ID' => getDefaultCustomerId()));		
				$DefaultPaymentSettingsID = $CustomerData->PaymentSettingsID;
				$DefaultPaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $DefaultPaymentSettingsID));	
					$this->data['JobStatus'] = $this->LeadModel->getJobStatus();
				$this->data['DefaultPaymentSettingData'] =  $DefaultPaymentSettingData;
				$this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());
				$this->load->view('leads/edit',$this->data);
				}
				
		 /**
		 * Function Name - clientJobList()
		 * Function Description  -   Client Job List
		 */		
		public function clientJobList(){
			
			$ClientID = $this->input->post('clientID');
			$ClientJobs  = $this->LeadModel->getjobsByClientID('',$ClientID);
			//echo $this->db->last_query();die;
			$this->data['JobRecords'] = $ClientJobs;
			$this->load->viewblank('jobs/client-jobs-list',$this->data);
		}

		/**
		 * Function Name - jobSalePersonList()
		 * Function Description  -   job Sale Person List
		 */		
		public function jobSalePersonList(){
			
			$jobID = $this->input->post('jobID');
			$SalesPersonListJob  = $this->LeadModel->getJobSalesPersonList($jobID);
			//echo $this->db->last_query();die;
			$data['SalesPersonListJob'] = $SalesPersonListJob;
			$this->load->viewblank('jobs/sales-person-list-job',$data);
		}		
			
		 /**
		 * Function Name - AddClientPayment()
		 * Function Description  -   Add Client payment
		 */		
		public function AddClientPayment(){
			
			$ClientID = $this->input->post('clientID');
			$ClientJobs  = $this->LeadModel->getClientJobs('',$ClientID);
			//echo $this->db->last_query();die;
			$this->data['JobRecords'] = $ClientJobs;
			$this->load->viewblank('jobs/payments/addclientpayment',$this->data);
		}	
		
		/**
		* Function Name - viewjob()
		* Function Description  -   View Job
		*/
 
       public function viewjob($id=''){	
	  
			if(check_privileges('view-job-page')==false){
				
				redirect("dashboard/nopermisson");
			}
	   
			$JobRecord = $this->LeadModel->getJob($id);
			
			$jobID = $JobRecord[0]['JobID'];
			$getAssignedPerson = $this->LeadModel->getAssignPersonByJobID($jobID); 
			$this->data['getAssignedPerson'] = $getAssignedPerson;
			$ClientPayment = $this->LeadModel->getClientPayment($JobRecord[0]['EntityID']);
			
			//echo $this->db->last_query();die;
			$VendorPayment = $this->LeadModel->getVendorPayment($JobRecord[0]['EntityID']);
			$MiscellaneousPayment = $this->LeadModel->getMiscellaneousPayment($JobRecord[0]['EntityID']);
			$SubContractorPayment = $this->LeadModel->getSubContractorPayment($JobRecord[0]['EntityID']);
			$ManagerPayment = $this->LeadModel->getManagerPayment($JobRecord[0]['EntityID']);
			$SalesRepPayment = $this->LeadModel->getSalesRepPayment($JobRecord[0]['EntityID']);
			$InsuranceAdjustorPayment = $this->LeadModel->getInsuranceAdjustorPayment($JobRecord[0]['EntityID']);
			$Documents = $this->LeadModel->getDocuments($jobID);
			$Notes = $this->LeadModel->getNotesDetails('',$jobID);
			$JobUserList = $this->LeadModel->getJobUserList($JobRecord[0]['CompanyID']);
			$ClientJobs  = $this->LeadModel->getClientJobs('',$JobRecord[0]['ClientID']);

			$countClientJob = count($ClientJobs);
			//pr($countClientJob);
			$this->data['ClientPayment'] = $ClientPayment;
			$this->data['VendorPayment'] = $VendorPayment;
			$this->data['MiscellaneousPayment'] = $MiscellaneousPayment;
			$this->data['SubContractorPayment'] = $SubContractorPayment;
			$this->data['ManagerPayment'] = $ManagerPayment;
			$this->data['SalesRepPayment'] = $SalesRepPayment;
			$this->data['InsuranceAdjustorPayment'] = $InsuranceAdjustorPayment;
			$this->data['Documents'] = $Documents;
			$this->data['Notes'] = $Notes;
			$this->data['JobStatus'] = $this->LeadModel->getJobStatus();
			$this->data['JobRecord'] =  $JobRecord;
			$this->data['JobUserList'] =  $JobUserList;
			if($countClientJob == '1') {				
				$countClientJob.=' Job';			
			}else  {				
				$countClientJob.=' Jobs';		
			}
			$this->data['countClientJob'] =  $countClientJob;
			
			// Calculation
			
				$ClientTotalPayment = 0;   
				$VendorTotalPayment = 0;  
				$SubContractorTotalPayment = 0;  
				$ManagerTotalPayment = 0;
				$SalespersonTotalPayment = 0;
				$InsuranceAdjustorTotalPayment = 0;
				$MiscellaneousPaymentTotal = 0;
				
				if(isset($MiscellaneousPayment) && $MiscellaneousPayment!="") {  
				foreach($MiscellaneousPayment as $payment) {   
					$MiscellaneousPaymentTotal+=$payment['Amount'];  
				}   }
				
				
				if(isset($ClientPayment) && $ClientPayment!="") {  
				foreach($ClientPayment as $payment) {   
					$ClientTotalPayment+=$payment['Amount'];  
				}   }
				if(isset($VendorPayment) && $VendorPayment!="") {   
				foreach($VendorPayment as $payment) {   
					$VendorTotalPayment+=$payment['Amount'];   
				}
				}  
				if(isset($InsuranceAdjustorPayment) && $InsuranceAdjustorPayment!="") {
				foreach($InsuranceAdjustorPayment as $payment) {   
					$InsuranceAdjustorTotalPayment+=$payment['Amount'];   
				}
				} 
				if(isset($SubContractorPayment) && $SubContractorPayment!="") {
				foreach($SubContractorPayment as $payment) {
					$SubContractorTotalPayment+=$payment['Amount'];   
				}   
				}  

				if(isset($ManagerPayment) && $ManagerPayment!="") {   
				foreach($ManagerPayment as $payment) {   
						$ManagerTotalPayment+=$payment['Amount'];   
				}   
				}

				if(isset($SalesRepPayment) && $SalesRepPayment!="") {   
				foreach($SalesRepPayment as $payment) {   
					$SalespersonTotalPayment+=$payment['Amount'];
				}   
				}  
				
				
				$MaterialPercentage = 0;   
				$LaborPercentage = 0;   
				$PermitPercentage = 0;   
				$officeCostPercentage = 0;   
				$TotalJobExpensesPercentage = 0;   
				$GrossJobProfitPercentage = 0;   
				$ManagementCommissionPercentage = 0;   
				$TotalRepCommissionPercentage = 0;   
				$AvailableDrawAmountnPercentage = 0;   
				$CommissionBalanceDueRepPercentage = 0;
				$SubContractorTotalPayment = $SubContractorTotalPayment+ $InsuranceAdjustorTotalPayment;				
				$Collected = '0.00';
				$officeCost = '0.00'; 
				$officeCostPercentage = '0.00';
				$GrossJobProfit = 0;
				$GrossJobProfitPercentage = '0.00';
				$CompanyOverhead  = '0';
				$LaborPercentage = '0.00';
				$MaterialPercentage = '0.00';
				$CompanyOverheadPercentage = '0.00';
				$TotalRepCommissionJob = 0;
				$TotalCommissionPercentage = '0';
				if($ClientTotalPayment!="0") {
						$Collected = ($ClientTotalPayment/$JobRecord[0]['ContractAmount'])*100;
				}
				$ContractBalance = ($JobRecord[0]['ContractAmount'] - $ClientTotalPayment);
				$ContractBalanceDifference = 0;
					if($Collected!="0") { 
						$ContractBalanceDifference = 100-$Collected;
					}
				
				
				if($ContractBalance>0){
					$ContractBalance = $ContractBalance;
				} else {
					$ContractBalance =  '0.00';

				}
				
				if($ClientTotalPayment!='0' && $SubContractorTotalPayment!="0") {
					$LaborPercentage = ($SubContractorTotalPayment/$ClientTotalPayment)*100; 
				}
				
				if($ClientTotalPayment!='0' && $VendorTotalPayment!="0") { 
					$MaterialPercentage = ($VendorTotalPayment/$ClientTotalPayment)*100;
				}
				
				if($ClientTotalPayment!="0") {
					/*$officeCost = ($ClientTotalPayment * ($JobRecord[0]['OverheadCosts'] + $JobRecord[0]['GrossLeadCostPercentage'])/100) + $JobRecord[0]['FixedLeadCost'];*/
					$officeCost = ($ClientTotalPayment * ($JobRecord[0]['OverheadCosts'])/100);
					

				}
				if($ClientTotalPayment!='0' && $officeCost!="0") { 
						$officeCostPercentage = ($officeCost/$ClientTotalPayment)*100;
				}
				//$TotalJobExpenses =  $VendorTotalPayment + $SubContractorTotalPayment + $JobRecord[0]['Permit'] + $officeCost;
				$TotalJobExpenses =  $VendorTotalPayment + $SubContractorTotalPayment +  $MiscellaneousPaymentTotal + $officeCost;
				if($ClientTotalPayment!='0' && $TotalJobExpenses!="0") {  
					$TotalJobExpensesPercentage = ($TotalJobExpenses/$ClientTotalPayment)*100; 
				}
				
                
				
				$TotalRepCommission = 0;
				if($ClientTotalPayment!=0) {
					 $GrossJobProfit =  $ClientTotalPayment-$TotalJobExpenses;
					 	$ManagementCommissionJob =  $GrossJobProfit * $JobRecord[0]['ManagementFee']/100;
					$GrossJobProfitPercentage = ($GrossJobProfit/$ClientTotalPayment)*100;
					/*$CompanyOverhead = ($ClientTotalPayment * ($JobRecord[0]['OverheadCosts'] + $JobRecord[0]['GrossLeadCostPercentage'])/100) + $JobRecord[0]['FixedLeadCost'];*/
					
					$CompanyOverhead = ($ClientTotalPayment * ($JobRecord[0]['OverheadCosts'])/100);
					
					if($CompanyOverhead!="0") {
							$CompanyOverheadPercentage = ($CompanyOverhead/$ClientTotalPayment)*100;
					}
			
					$TotalRepCommissionJob =    ($GrossJobProfit *$JobRecord[0]['CommissionOnProfit'] + $ClientTotalPayment * $JobRecord[0]['CommissionOnGross'])/100;
					
					

					$TotalRepCommission =   ($GrossJobProfit *$JobRecord[0]['CommissionOnProfit'] + $ClientTotalPayment * $JobRecord[0]['CommissionOnGross'])/100;
					$TotalRepCommissionPercentage = ($TotalRepCommission/$ClientTotalPayment)*100; 
					
					$TotalJobCommissions = $TotalRepCommissionJob + $ManagementCommissionJob;
					$TotalCommissionPercentage = ($TotalJobCommissions/$ClientTotalPayment)*100;
					 $CompanyShareProfit = $GrossJobProfit - $TotalJobCommissions; 
					$TotalCompanyJobProfit = $CompanyShareProfit + $CompanyOverhead;
				}
				
					
				
				$CommissionPaid = 0;
				if($SalespersonTotalPayment!=0) {
						$CommissionPaid =   ($SalespersonTotalPayment);
				}
				$CommissionBalanceDueRep = 0;
     
				if($TotalRepCommission!='0') {     
							$CommissionBalanceDueRep =  $TotalRepCommission-$SalespersonTotalPayment;	  
							if( $CommissionBalanceDueRep > 0) {     
									$CommissionBalanceDueRep =  $CommissionBalanceDueRep;
							}else {							  
							  $CommissionBalanceDueRep =   '0.00';
						  }     
				 }else {				 
				  $CommissionBalanceDueRep =  '0.00';				 
				 }
				
				  if($ClientTotalPayment!='0') { 
						$CommissionBalanceDueRepPercentage = ($CommissionBalanceDueRep/$ClientTotalPayment)*100; 
				  }
				  
				if( round($CommissionBalanceDueRep,2) <= 0 || $SalespersonTotalPayment > ((($ClientTotalPayment * $JobRecord[0]['DrawOnClientPayments']) + ($JobRecord[0]['ContractAmount'] * $JobRecord[0]['DrawOnContractAmount']))/100)) {
						$AvailableDrawAmount = '0.00';  
				}else {


						$AvailableDrawAmount = ((($ClientTotalPayment * $JobRecord[0]['DrawOnClientPayments']) + ($JobRecord[0]['ContractAmount'] * $JobRecord[0]['DrawOnContractAmount']) )/100) - $SalespersonTotalPayment;    

				} 
				
				if($ClientTotalPayment!='0') {  
					$AvailableDrawAmountnPercentage = ($AvailableDrawAmount/$ClientTotalPayment)*100;
				}
				$ManagementCommission =   $GrossJobProfit * $JobRecord[0]['ManagementFee']/100;
				 if($ClientTotalPayment!='0') {  $ManagementCommissionPercentage = ($ManagementCommission/$ClientTotalPayment)*100; }
				
				
				$this->data['MaterialPercentage'] = $MaterialPercentage;
				
				$this->data['LaborPercentage'] = $LaborPercentage;
				$this->data['PermitPercentage'] = $PermitPercentage;
				$this->data['officeCostPercentage'] = $officeCostPercentage;
				$this->data['TotalJobExpensesPercentage'] = $TotalJobExpensesPercentage;
				$this->data['GrossJobProfitPercentage'] = $GrossJobProfitPercentage;
				$this->data['ManagementCommissionPercentage'] = $ManagementCommissionPercentage;
				$this->data['TotalRepCommissionPercentage'] = $TotalRepCommissionPercentage;
				$this->data['AvailableDrawAmountnPercentage'] = $AvailableDrawAmountnPercentage;
				$this->data['CommissionBalanceDueRepPercentage'] = $CommissionBalanceDueRepPercentage;
				$this->data['SubContractorTotalPayment'] = $SubContractorTotalPayment;
				$this->data['SalespersonTotalPayment'] = $SalespersonTotalPayment;
				$this->data['ManagerTotalPayment'] = $ManagerTotalPayment;
				$this->data['MiscellaneousPaymentTotal'] = $MiscellaneousPaymentTotal;
				
				$this->data['InsuranceAdjustorTotalPayment'] = $InsuranceAdjustorTotalPayment;
				$this->data['VendorTotalPayment'] = $VendorTotalPayment;
				$this->data['ClientTotalPayment'] = $ClientTotalPayment;
				$this->data['officeCost'] = $officeCost;
				$this->data['officeCostPercentage'] = $officeCostPercentage;
				$this->data['ContractBalance'] = $ContractBalance;
				$this->data['MaterialPercentage'] = $MaterialPercentage;
				$this->data['LaborPercentage'] = $LaborPercentage;
			    $this->data['Collected'] = $Collected;
				$this->data['TotalJobExpenses'] = $TotalJobExpenses;
				$this->data['TotalJobExpensesPercentage'] = $TotalJobExpensesPercentage;
				$this->data['GrossJobProfit'] = $GrossJobProfit;
				$this->data['$GrossJobProfitPercentage'] = $$GrossJobProfitPercentage;
				$this->data['CompanyOverhead'] = $CompanyOverhead;
				$this->data['CompanyOverheadPercentage'] = $CompanyOverheadPercentage;
				$this->data['TotalJobCommissions'] = $TotalJobCommissions;
				$this->data['TotalCommissionPercentage'] = $TotalCommissionPercentage;
				$this->data['CompanyShareProfit'] = $CompanyShareProfit;
				$this->data['TotalCompanyJobProfit'] = $TotalCompanyJobProfit;
				$this->data['TotalRepCommission'] = $TotalRepCommission;
				$this->data['TotalRepCommissionPercentage'] = $TotalRepCommissionPercentage;
				$this->data['CommissionPaid'] = $CommissionPaid;
				 $this->data['CommissionBalanceDueRep'] = $CommissionBalanceDueRep; 
				$this->data['CommissionBalanceDueRepPercentage'] = $CommissionBalanceDueRepPercentage;
				$this->data['AvailableDrawAmount'] = $AvailableDrawAmount;
				$this->data['AvailableDrawAmountnPercentage'] = $AvailableDrawAmountnPercentage;
				$this->data['ManagementCommission'] = $ManagementCommission;
				$this->data['ManagementCommissionPercentage'] = $ManagementCommissionPercentage;
			//End Calculation
			if($this->input->get('print')=='yes'){
				$this->data['title'] = 'View Job Print';
			$this->load->view('leads/viewjobprint',$this->data);
				
			}else {
				$this->data['title'] = 'View Job';
			$this->load->view('leads/viewjob',$this->data);
				
			}
			
	   }
	   
	   /*public function viewjobprint($id=''){   
	   
			if(check_privileges('view-job-page')==false){
				
				redirect("dashboard/nopermisson");
			}
	   
			$JobRecord = $this->LeadModel->getJob($id);
			
			$jobID = $JobRecord[0]['JobID'];
			$ClientPayment = $this->LeadModel->getClientPayment($JobRecord[0]['EntityID']);
			
			//echo $this->db->last_query();die;
			$VendorPayment = $this->LeadModel->getVendorPayment($JobRecord[0]['EntityID']);
			$MiscellaneousPayment = $this->LeadModel->getMiscellaneousPayment($JobRecord[0]['EntityID']);
			$SubContractorPayment = $this->LeadModel->getSubContractorPayment($JobRecord[0]['EntityID']);
			$ManagerPayment = $this->LeadModel->getManagerPayment($JobRecord[0]['EntityID']);
			$SalesRepPayment = $this->LeadModel->getSalesRepPayment($JobRecord[0]['EntityID']);
			$InsuranceAdjustorPayment = $this->LeadModel->getInsuranceAdjustorPayment($JobRecord[0]['EntityID']);
			$Documents = $this->LeadModel->getDocuments($jobID);
			$Notes = $this->LeadModel->getNotesDetails('',$jobID);
			$JobUserList = $this->LeadModel->getJobUserList($JobRecord[0]['CompanyID']);
			$ClientJobs  = $this->LeadModel->getClientJobs('',$JobRecord[0]['ClientID']);
			$countClientJob = count($ClientJobs);
			//pr($countClientJob);
			$this->data['ClientPayment'] = $ClientPayment;
			$this->data['VendorPayment'] = $VendorPayment;
			$this->data['MiscellaneousPayment'] = $MiscellaneousPayment;
			$this->data['SubContractorPayment'] = $SubContractorPayment;
			$this->data['ManagerPayment'] = $ManagerPayment;
			$this->data['SalesRepPayment'] = $SalesRepPayment;
			$this->data['InsuranceAdjustorPayment'] = $InsuranceAdjustorPayment;
			$this->data['Documents'] = $Documents;
			$this->data['Notes'] = $Notes;
			$this->data['JobStatus'] = $this->LeadModel->getJobStatus();
			$this->data['JobRecord'] =  $JobRecord;
			$this->data['JobUserList'] =  $JobUserList;
			if($countClientJob == '1') {				
				$countClientJob.=' Job';			
			}else  {				
				$countClientJob.=' Jobs';		
			}
			$this->data['countClientJob'] =  $countClientJob;
			
			$this->data['title'] = 'View Job Print';
			$this->load->view('leads/viewjobprint',$this->data);
	   }*/
	   
	 
   /**
	* Function Name - updatenote()
	* Function Description - Update Notes 
	*/
	 
	 public function updatenote() {
		  $UserId = $this->session->userdata('user_id');	
		 $job_note = $this->input->post('JobNoteVal');
		 $job_note_id = $this->input->post('job_note_id');
		$notes = array(
									'Note'=>$job_note,
									'UpdatedBy'=>$UserId
									);
		$noteID =  $this->UniversalModel->save(TABLE_JOB_NOTE,$notes,'ID',$job_note_id);
		
		// Save Company Activity
				$activity_type = ACTIVITY_TYPE_JOB_NOTES;					
				$activity_action = 'Updated';
				$activity_object =  'Job note';
				$activity_object_id =  $noteID;					
				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
				// end Save Company Activity
		echo '1';
		
	} 
	
	  /**
	* Function Name - addnote()
	* Function Description - Add Notes 
	*/
	 
	 public function addnote() {
			$UserId = $this->session->userdata('user_id');	
			
			$job_note = $this->input->post('JobNoteVal');
			$JoBID = $this->input->post('JobNoteJobID');
			$notes =array(	
									'Note'=>$job_note, 
									'JobID '=>$JoBID,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
		$noteID =  $this->UniversalModel->save(TABLE_JOB_NOTE,$notes);
		
				// Save Company Activity
				$activity_type = ACTIVITY_TYPE_JOB_NOTES;					
				$activity_action = 'Added';
				$activity_object =  'Job note';
				$activity_object_id =  $noteID;					
				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
				// end Save Company Activity
		//echo $this->db->last_query();
		echo $noteID;
		
	}
	
	   /**
	* Function Name - deletenote()
	* Function Description - Delete Notes 
	*/
	 
	 public function deletenote() {
		  $UserId = $this->session->userdata('user_id');
		 $job_note_id = $this->input->post('job_note_id');
			$notes = array(
									'DeletedAt'=>date($this->config->item('sitedatedbtimerev')),
									'DeletedBy'=> $UserId
									);
									
		$noteID =  $this->UniversalModel->save(TABLE_JOB_NOTE,$notes,'ID',$job_note_id);
		
		// Save Company Activity
		$activity_type = ACTIVITY_TYPE_JOB_NOTES;					
		$activity_action = 'Deleted';
		$activity_object =  'job note';
		$activity_object_id =  $noteID;					
		$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
		// end Save Company Activity
		echo '1';
		
	} 

	/**
	* Function Name - deletedocument()
	* Function Description - Update Notes 
	*/
	 
	 public function deletedocument() {
		  $UserId = $this->session->userdata('user_id');
		  $document_id = $this->input->post('document_id');
		  $document = array(
									'DeletedAt'=>date($this->config->item('sitedatedbtimerev')),
									'DeletedBy'=> $UserId
									);
									
			// Save Company Activity
						$activity_type = ACTIVITY_TYPE_DELETE_DOCUMENT;					
						$activity_action = 'Deleted';
						$activity_object =  'Job document';
						$activity_object_id =  $document_id;					
						$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
						// end Save Company Activity						
									
		$noteID =  $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$document,'ID',$document_id);
		echo '1';
		
	} 
	
	/**
	* Function Name - deletejobdocument()
	* Function Description - delete job document
	*/
	 
	 public function deletejobdocument($document_id) {
		$UserId = $this->session->userdata('user_id'); 
		 if($document_id ) { 
		    $document = array(
									'DeletedAt'=>date($this->config->item('sitedatedbtimerev')),
									'DeletedBy'=> $UserId
									);
									
		 $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$document,'ID',$document_id);
						// Save Company Activity
						$activity_type = ACTIVITY_TYPE_DELETE_DOCUMENT;	
						$activity_action = 'Deleted';
						$activity_object =  'Job document';
						$activity_object_id =  $document_id;					
						$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
						// end Save Company Activity
			$this->session->set_flashdata('message','Document deleted successfully');
			redirect('jobs/documents', 'refresh');
		}else {
			$this->session->set_flashdata('message','Job not exist!');
			redirect('jobs/documents', 'refresh');
		}
		  
		
	} 

	/**
	* Function Name - Capjob update()
	* Function Description - Update Capjob 
	*/
	 
	public function updateCapjob() {	
	        $job_id = $_POST['JobBaseID'];
			if(!empty($job_id) && $job_id != '' ) { 
			$UserId = $this->session->userdata('user_id');
			$jobData['CapDate']= date($this->config->item('sitedatedbtimerev'));
			$GetData = $this->UniversalModel->save(TABLE_JOB,$jobData,"JobBaseID",$job_id);	
				echo '1';
				
				
		   }else {
			echo '0';
		 }
	}
	
	
	/**
	* Function Name - Capjob update()
	* Function Description - Update Capjob 
	*/
	 
	public function updateCapjobView() {	
	        $JobBaseID = $_POST['JobBaseID'];
			$job_info = getjobinfoByJobBaseID($JobBaseID);
			$job_id = $job_info['ID'];
			
			if(!empty($job_id) && $job_id != '' ) { 
			$UserId = $this->session->userdata('user_id');
			$jobData['CapDate']= date($this->config->item('sitedatedbtimerev'));
			$jobData['JobStatus_ID']= JOB_STATUS_CAPPED;
			
			// Save Company Activity
			$activity_type = ACTIVITY_TYPE_CAPPED_JOB;					
			$activity_action = 'Updated';
			$activity_object =  'job';
			$activity_object_id =  $job_id;					
			$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
			// end Save Company Activity
			
			
			$GetData = $this->UniversalModel->save(TABLE_JOB,$jobData,"ID",$job_id);	
				echo '1';
		   }else {
			echo '0';
		 }
	}
									
									
									
	    /**
	* Function Name - Capjob update()
	* Function Description - Update Capjob 
	*/
	 
	public function updatejobstatus() {
	
	        $job_id = $_POST['job_id'];
			 $status_id = $_POST['status_id'];
			if(!empty($job_id) && $job_id != '' && $status_id!="" ) { 
				$UserId = $this->session->userdata('user_id');
				if( $status_id == JOB_STATUS_CAPPED){
					$jobData['CapDate']= date($this->config->item('sitedatedbtimerev'));
				}
				$jobData['JobStatus_ID']= $status_id;				
				$GetData = $this->UniversalModel->save(TABLE_JOB,$jobData,"ID",$job_id);	
				// Save Company Activity
				$activity_type = ACTIVITY_TYPE_JOB_STATUS;					
				$activity_action = 'Updated';
				$activity_object =  'Job';
				$activity_object_id =  $job_id;					
				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
			// end Save Company Activity
				
				echo '1';
		   }else {
				echo '0';
		 }
	}
									
									
	   
	   /**
	* Function Name - Jobs delete()
	* Function Description - Delete Jobs details
	*/
	
	 
	public function delete($jobid = '') {
		
		
			if(check_privileges('delete-job')==false){
				
				redirect("dashboard/nopermisson");
			}
			$job_info = getjobinfoByJobBaseID($jobid);
	
			if($jobid ) { 
		    $UserId = $this->session->userdata('user_id');
			$jobData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
			$jobData['DeletedBy']= $UserId;
			$jobDetail = $this->LeadModel->getUserJobs('',$jobid);
			$this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$jobData,"ID",$jobDetail[0]['PaymentSettingsID']);
			$this->UniversalModel->save(TABLE_JOB_BASE,$jobData,"ID",$jobid);
			$this->session->set_flashdata('message','Job deleted successfully');
			
			// Save Company Activity
				$activity_type = ACTIVITY_TYPE_JOB_DELETE;					
				$activity_action = 'Deleted';
				$activity_object =  'job';
				$activity_object_id =  $job_info['ID'];					
				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
			// end Save Company Activity
			redirect('leads', 'refresh');
			}else {
			$this->session->set_flashdata('message','Job not exist!');
			redirect('leads', 'refresh');
			}
	}	
	
	 /**
	* Function Name - updatejobCapbyView()
	* Function Description - Update Capjob 
	*/
	 
	public function updatejobCapbyView() {
	
	        $job_id = $_POST['JobBaseID'];
			if(!empty($job_id) && $job_id != '' ) { 
				$UserId = $this->session->userdata('user_id');
				$jobData['CapDate']= date($this->config->item('sitedatedbtimerev'));
				$GetData = $this->UniversalModel->save(TABLE_JOB,$jobData,"JobBaseID",$job_id);	
				$JobRecord = $this->LeadModel->getJob($job_id);
				
				echo mdate($this->config->item('dateFormatString'),strtotime($JobRecord[0]['CapDate']));
			
				//echo $JobRecord[0]['CapDate'];
		   }else {
				echo 'Not Capped';
	}
	}
	
	/**
	* Function Name - paramData()
	* Function Description - param data in array and convert ro string
	*/
									
	public function paramData($postData = ''){
		unset($postData['per_page_company']);		
		$paramdataString = '?page=true';
		foreach($postData as $key=>$value) {					
			$paramdataString.= "&".$key."=".$value;
		}
		return $paramdataString;
	}
	
	/**
	* Function Name - paramData()
	* Function Description - param data in array and convert ro string
	*/
									
	public function paramDataCompany($postData = ''){
		unset($postData['per_page']);		
		$paramdataString = '?page=true&';
		foreach($postData as $key=>$value) {					
			$paramdataString.= "&".$key."=".$value;
		}
		return $paramdataString;
	}
	
	
	
	/**
	* Function Name - add()
	* Function Description  -   Add Scenario Details
	*/
	public function createscenario($JobBaseID = null){
		 $UserId = $this->session->userdata('user_id');
	
		
			$this->load->model('ScenarioModel','ScenarioModel');
				
					$this->load->model('PeopleModel','PeopleModel');
				$this->data['title'] = 'Add Scenario';
				$UserId = $this->session->userdata('user_id');
				
				if($this->form_validation->run() == false){
			    }else{
						// Save Job Data Start
							$this->data = array(	
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
					//	$entity = $this->UniversalModel->save('entity',$this->data);
						$CommissionOnProfit    =   str_replace("%",'',trim($this->input->post('commission_on_profit')));
						$CommissionOnGross =   str_replace("%",'',trim($this->input->post('commission_on_gross')));
						$ManagementFee =   str_replace("%",'',trim($this->input->post('management_fee')));
						$OverheadCosts     =   str_replace("%",'',trim($this->input->post('over_head_costs')));
						$DrawOnClientPayments     =   '0.00';
						$DrawOnContractAmount     =   '0.00';
								$paymentSettingData = array(	
								'CommissionOnProfit'=>$CommissionOnProfit, 
								'CommissionOnGross '=>$CommissionOnGross,
								'ManagementFee '=>$ManagementFee,
								'OverheadCosts '=>$OverheadCosts,
								'DrawOnClientPayments '=>$DrawOnClientPayments,
								'DrawOnContractAmount '=>$DrawOnContractAmount,
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
						$paymentSettingData  =  array_map('trim', $paymentSettingData);
						//$paymentsettings =  $this->UniversalModel->save('paymentsettings',$paymentSettingData);
						// Insert data in jobbase table
						$contract_amt    =   str_replace("$",'',trim($this->input->post('contract_amount')));
						$fixed_lead_cost =   str_replace("$",'',trim($this->input->post('fixed_lead_cost')));
						$gross_lead_cost =   str_replace("$",'',trim($this->input->post('gross_lead_cost')));
						$permit_cost     =   str_replace("$",'',trim($this->input->post('permit')));
								$JobBaseData = array(	
								'Name'=>$this->input->post('name'), 
								'PaymentSettingsID'=>$paymentsettings,
								'EntityID'=>$entity,
								'ContractAmount'=>$contract_amt,
								'FixedLeadCost'=>$fixed_lead_cost,
								'GrossLeadCostPercentage'=>$gross_lead_cost,
								'SalespersonID'=>$this->input->post('sales_person'),
								'Permit'=>$permit_cost,
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
						$JobBaseData  =  array_map('trim', $JobBaseData);
						//$jobbase =  $this->UniversalModel->save('jobbase',$JobBaseData);
						// Insert data in job table
								$JobData = array(	
								'JobBaseID'=>$jobbase, 
								'JobNumber'=>$this->input->post('JobNumber'),
								'ClientID'=>getClientId(),
								'CompanyID'=>$company->CompanyID,						
								'ManagerID'=>1,
								'Note'=>$this->input->post('Note')
								);
						//$job =  $this->UniversalModel->save('job',$JobData);
						
						// End Save Job Data
						
						// Save Payment Data 
						
						/* if($this->input->post('recipient_type') == 1 || $this->input->post('recipient_type') == 2 || $this->input->post('recipient_type') == 3){
							$entity_data = $this->UniversalModel->getRecord('person',array('ID' => $this->input->post('recipient')));
						}elseif($this->input->post('recipient_type') == 4){
							$entity_data = $this->UniversalModel->getRecord('vendor',array('ID' => $this->input->post('recipient')));
						}else {						
							$entity_data = $this->UniversalModel->getRecord('client',array('ID' => getClientId()));
						}
						$JobBasedata = $this->UniversalModel->getRecord('jobbase',array('ID' => $this->input->post('jobtype')));
						// Insert data in payment table
						$PaymentData = array(	
						'JobBaseEntityID'=>$JobBasedata->EntityID,
						'Date'=> date('m-d-Y',strtotime($this->input->post('job_date'))),						
						'Amount'=>$this->input->post('amount'),
						'Direction'=>$this->input->post('direction'),
						'CheckNum'=>$this->input->post('check'),
						'Note'=>$this->input->post('note'),
						'EntityID'=>$entity_data->EntityID,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
						$payment =  $this->UniversalModel->save('payment',$PaymentData); */

						// End Save Payment Data
					
					
					
				}				
				$Jobs = $this->ScenarioModel->getJobs();				
				$SubContractor = $this->PeopleModel->getSubContractor();
				
				//print_r($SubContractor);
				$this->data['Jobs'] = $Jobs;
				$getSalesperson = $this->LeadModel->getSalesperson();
				
				//echo $this->db->last_query();die;
				$this->data['getSalesperson'] = $getSalesperson;
				$this->data['SubContractor'] = $SubContractor;
				$this->data['JobBaseID'] = $JobBaseID;
				//echo "<pre>";print_r($this->data['Jobs']);echo "</pre>";
				$this->load->view('leads/createscenario',$this->data);
	}
	
	
	function document_upload(){
		//ini_set("display_errors",1);
		if(isset($_POST))
		{
			$Destination = 'assets/jobstemp';
			if(!isset($_FILES['ImageFile']) || !is_uploaded_file($_FILES['ImageFile']['tmp_name']))
			{
				die('error');
			}
			
			$ImageName      = str_replace(' ','-',$_FILES['ImageFile']['name']);
			$ImageType      = $_FILES['ImageFile']['type']; //"image/png", image/jpeg etc.
			$ImageExt = substr($ImageName, strrpos($ImageName, '.'));
			$ImageExt = str_replace('.','',$ImageExt);
			$ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
			//Create new image name (with random number added).
			$NewImageName = $ImageName.'-'.$RandomNum.'.'.$ImageExt;
			move_uploaded_file($_FILES['ImageFile']['tmp_name'], "$Destination/$NewImageName");
			ECHO $NewImageName;
		}
	}
	
	function upload_document(){		
            $UserId = $this->session->userdata('user_id');	
			     $job_id = $this->input->post('JobDocumentJobID');  
			if (!is_dir(SITE_DOCUMENT_ROOT.'assets/Jobs/'.$job_id.'/')) {
							mkdir(SITE_DOCUMENT_ROOT.'assets/Jobs/'.$job_id.'/', 0777, true);
			}		
			if(isset($_FILES["userImage"])){
                            $ret = array();
                            $error =$_FILES["userImage"]["error"];
                            $job_id = $this->input->post('JobDocumentJobID');
                                if(!empty($_FILES["userImage"]['name'])) //single file
                                {
                                    $RandomNum   = time();
                                    $ImageName      = str_replace(' ','-',$_FILES['userImage']['name']);
                                    $ImageType      = $_FILES['userImage']['type']; //"image/png", image/jpeg etc.
                                    $ImageExt = substr($ImageName, strrpos($ImageName, '.'));
                                    $ImageExt       = str_replace('.','',$ImageExt);
                                    $ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
                                    $currentTime  = time();
                                    $NewImageName = $ImageName."-".$currentTime.'.'.$ImageExt;
                                    $output_dir = 'assets/Jobs/'.$job_id.'/';
                                    move_uploaded_file($_FILES["userImage"]["tmp_name"],$output_dir. $NewImageName);
			 
                                    $ret['file']= $NewImageName;
                                }		
                        
                        //Save in database
                        $job_id = $this->input->post('JobDocumentJobID');
                        $JobDocumentData = array(	
                                    'Name'=>$ret['file'], 
                                    'JobID'=>$this->input->post('JobDocumentJobID'),
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId      									
                                    );
									
									
						$SaveRecordID =  $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$JobDocumentData);
						
						
						// Save Company Activity
						$activity_type = ACTIVITY_TYPE_ADD_DOCUMENT;					
						$activity_action = 'Added';
						$activity_object =  'Job document';
						$activity_object_id =  $SaveRecordID;					
						$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
						// end Save Company Activity
                        $Document = $this->UniversalModel->getRecords(TABLE_JOB_DOCUMENT,array('ID' => $SaveRecordID));
                        $record = $Document[0];
                        $JobRecord = $this->UniversalModel->getRecords(TABLE_JOB,array('ID' => $job_id));
                        $data_show  = '<tr id="Document_TR_'.$record['ID'].'">';
                        $data_show .= '<td width="35%">';
                        $data_show .='<a target="blank" href="'.base_url().'assets/Jobs/'.$JobRecord[0]['JobBaseID'].'/'.$record['Name'].'">';
                        $data_show .= $record['Name'];
                        $data_show .= '</a>';
                        $data_show .= '</td>';
                        $data_show .= '<td width="15%">';
                        $data_show .= mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));;
                        $data_show .= '</td>';
						 $data_show .= '<td width="15%">';
                        $data_show .= mdate('%g:%i %A',strtotime($record['CreatedAt']));;
                        $data_show .= '</td>';
						 $data_show .= '<td width="15%">';
                        $data_show .= $this->session->userdata('user_name');
                        $data_show .= '</td>';
                        $data_show .= '<td width="20%" >';
                        $data_show .= '<a onclick="return delete_job_document('.$record['ID'].');"  href="javascript:void(0)">';
                        $data_show .= '<span class="glyphicon glyphicon-trash glyphiconTrashCstm"></span>';
                        $data_show .= '</a></td></tr>';
                        
                        echo $data_show;
                        }
                  
	}
	
	
	function document_multiple($currentTime = 'doctime'){
		
			$output_dir = "assets/jobstemp/";

			if(isset($_FILES["myfile"]))
			{
			$ret = array();

			$error =$_FILES["myfile"]["error"];
			{

			if(!is_array($_FILES["myfile"]['name'])) //single file
			{
			$RandomNum   = time();

			$ImageName      = str_replace(' ','-',$_FILES['myfile']['name']);
			$ImageType      = $_FILES['myfile']['type']; //"image/png", image/jpeg etc.

			$ImageExt = substr($ImageName, strrpos($ImageName, '.'));
			$ImageExt       = str_replace('.','',$ImageExt);
			$ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
			$NewImageName = $ImageName."-".$currentTime.'.'.$ImageExt;

			move_uploaded_file($_FILES["myfile"]["tmp_name"],$output_dir. $NewImageName);
			 //echo "<br> Error: ".$_FILES["myfile"]["error"];
			 
				 $ret['file']= $NewImageName;
			}
			else
			{
			$fileCount = count($_FILES["myfile"]['name']);
			for($i=0; $i < $fileCount; $i++)
			{
				$RandomNum   = time();

				$ImageName      = str_replace(' ','-',$_FILES['myfile']['name'][$i]);
				$ImageType      = $_FILES['myfile']['type'][$i]; //"image/png", image/jpeg etc.
			 
				$ImageExt = substr($ImageName, strrpos($ImageName, '.'));
				$ImageExt       = str_replace('.','',$ImageExt);
				$ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
				$NewImageName = $ImageName.'.'.$ImageExt;
				
				$ret['file'] = $NewImageName;
				move_uploaded_file($_FILES["myfile"]["tmp_name"][$i],$output_dir.$NewImageName );
			}
			}
			}
			echo json_encode($ret);

			}
	}
	
	function remove_temp_document(){
		
		if(file_exists(SITE_DOCUMENT_ROOT.'assets/jobstemp/'.$_REQUEST['document_name'])){		
		
			unlink(SITE_DOCUMENT_ROOT.'assets/jobstemp/'.$_REQUEST['document_name']);
		}
		
		
	}
	
	/**
	* Function Name - getAjaxInsuranceCompany()
	* Function Description  -   Get Insurance Company Name
	*/
	public function getAjaxInsuranceCompany($AdjustorID = null){
			$CompanyName = $this->LeadModel->getInsuranceCompanyById($AdjustorID );
			echo $CompanyName['Name'];
		
    }
	
	 /**
	* Function Name - getSalePaymentSetting()
	* Function Description  -   Add Scenario Details
	*/
	public function getSalesPayment(){
				$sales_rep_id = $_REQUEST['SaleRepId'];				
				$this->load->model('PeopleModel','PeopleModel');
				$SalePerson = $this->PeopleModel->getSalePersonPaymentSetting($sales_rep_id);
				$output = array('SalePerson'=>$SalePerson);
					echo json_encode($output);
				
	}
	
	 /**
	* Function Name - getSalePaymentSetting()
	* Function Description  -   Add Scenario Details
	*/
	public function getClientInfo(){
				$ClientID = $_REQUEST['ClientID'];				
				$this->load->model('ClientModel','ClientModel');
				$ClientInfo = $this->ClientModel->getClientsDetail('',$ClientID);
				$output = array('ClientInfo'=>$ClientInfo);
					echo json_encode($output);
				
	}

	/**
	* Function Name - addpeople()
	* Function Description  -   Quick Add People
	*/
	public function addpeople()
		{
			
			$UserId = $this->session->userdata('user_id');
 				$this->data = array(	
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
			$entity = $this->UniversalModel->save(TABLE_ENTITY,$this->data);
			
			$company = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId));
				
				if($this->input->post('PeopleType')=='Client'){
						$this->data = array(	
						'FirstName'=>$this->input->post('FirstName'),
						'LastName'=>$this->input->post('LastName'),
						'Email'=>$this->input->post('EmailAddress'),
                        'EntityID '=>$entity,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
					$insertpeopleid =  $this->UniversalModel->save(TABLE_CLIENT,$this->data);

				}else if($this->input->post('PeopleType')=='Salesperson' || $this->input->post('PeopleType')=='Manager' || $this->input->post('PeopleType')=='InsuranceAdjustor' )
				{
				
						$dateofhire = date($this->config->item('sitedatedbrev'));
						$personData = array(	
							'FirstName'=>$this->input->post('FirstName'),
	                        'LastName'=>$this->input->post('LastName'),
							'CompanyID'=>$company->CompanyID,
	                        'EmailAddress'=>$this->input->post('EmailAddress'),	
							'DateOfHire'=> $dateofhire,							
							'EntityID '=>$entity,
							'CreatedBy'=>$UserId,
							'UpdatedBy'=>$UserId
						);
			   			$person =  $this->UniversalModel->save(TABLE_PERSON,$personData);
						
						$this->data = array(	
							'PeopleID'=>$people,
							'CreatedBy'=>$UserId,
							'UpdatedBy'=>$UserId
						);
						
						if($this->input->post('PeopleType')=='Salesperson'){
							
							$CustomerData = $this->UniversalModel->getRecord(TABLE_CUSTOMER,array('ID' => getDefaultCustomerId()));	
							$PaymentSettingsID = $CustomerData->PaymentSettingsID;
							$PaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PaymentSettingsID));
							$companyDefaultData = array(	
								'CommissionOnProfit'=>trim($PaymentSettingData->CommissionOnProfit), 
								'CommissionOnGross'=>trim($PaymentSettingData->CommissionOnGross),
								'ManagementFee'=>trim($PaymentSettingData->ManagementFee),
								'OverheadCosts'=>trim($PaymentSettingData->OverheadCosts),
								'DrawOnClientPayments'=>trim($PaymentSettingData->DrawOnClientPayments),
								'DrawOnContractAmount'=>trim($PaymentSettingData->DrawOnContractAmount),
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
							);
							
						
						$paymentsettings =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$companyDefaultData);						
						$salesPersonData = array(	
								'PersonID'=>$person,
								'PaymentSettingsID '=>$paymentsettings,
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
						);
							
							
							$insertpeopleid =  $this->UniversalModel->save(TABLE_SALESPERSON,$salesPersonData);
							
							$Person_Role = array(
								'CompanyRoleID '=>COMPANY_ROLE_SALEPERSON,
								'PersonId'=>$person,			
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
							$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);
							
						}
						if($this->input->post('PeopleType')=='Manager'){
							//$insertpeopleid =  $this->UniversalModel->save(TABLE_MANAGER,$this->data);
							
								$Person_Role = array(
								'CompanyRoleID '=>COMPANY_ROLE_MANAGER,
								'PersonId'=>$person,			
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
							$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);
							$insertpeopleid = $person;
						}
						if($this->input->post('PeopleType')=='InsuranceAdjustor'){
							$this->data = array(	
							'PersonID'=>$person,
							'InsuranceCompanyID'=>$this->input->post('InsuranceCompany'), 
							'CreatedBy'=>$UserId,
							'UpdatedBy'=>$UserId
							);
							$insertpeopleid =  $this->UniversalModel->save(TABLE_INSURANCE_ADJUSTER,$this->data);
							
							
							$Person_Role = array(
								'CompanyRoleID '=>COMPANY_ROLE_INSURANCEADJUSTER,
								'PersonId'=>$person,			
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
							$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);
						}	

				}
				
				echo $insertpeopleid;
				
		}
	public function autocomplete()
	{
		if($this->input->post('assign_user') || $this->input->post('assign_user') ){
			//echo "fdfd";
			$searchData = array();
			$data = array();
			$searchData['Name'] = $this->input->post('job_name');	
			$searchData['JobNumber'] = $this->input->post('job_no');			
			$jobRecords = $this->LeadModel->searchJob($searchData,0,AUTO_COMPLETE_MAX);			
			$i = 0;
			
			foreach($jobRecords as $record){				
				$data[$i]['Name'] = htmlspecialchars_decode($record['Name']);
				$data[$i]['JobNumber'] =  htmlspecialchars_decode($record['JobNumber']);
				$i++;				
			}	

				//echo $this->db->last_query();
			echo json_encode($data);
			
		}
		
	}
	
	
	
	public function auto_complete_client()
	{
		if($this->input->post('job_client') || $this->input->post('client_first_name') ||  $this->input->post('client_last_name') ){
			$searchData = array();
			$data = array();
			$searchData['Name'] = $this->input->post('job_client');			$searchData['FirstName'] = $this->input->post('client_first_name');			$searchData['LastName'] = $this->input->post('client_last_name');
			$jobRecords = $this->LeadModel->SearchClient($searchData,0,AUTO_COMPLETE_MAX);	
			$i = 0;
			
			foreach($jobRecords as $record){				
				$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);
				$data[$i]['FirstName'] = htmlspecialchars_decode($record['FirstName']);
				$data[$i]['LastName'] = htmlspecialchars_decode($record['LastName']);
				$data[$i]['ClientID'] =  htmlspecialchars_decode($record['ClientID']);
				$i++;				
			}	

			echo json_encode($data);
			
		}
		
	}
	
 
	/**
	* Function Name - index()
	* Function Description  -   Show All Jobs Documents (Search and Sort)
	*/		
	
	public function documents()
	{
		
		//pr($_GET);
		$postData  = $_GET;
		$SearchPaging= $this->paramData($postData);
		$SearchPagingCompany= $this->paramDataCompany($postData);
		
		$sortField = 'job.ID'; 
		$sortOrder = 'desc';		
		if(isset($postData['sortorder']) && $postData['sortorder']!="") {
			$sortOrder = $postData['sortorder'];
		}
		 // Sorting Field Name		 
			$sortOrderDocumentName = 'asc';
			$sortOrderJobName = 'asc';
			$sortOrderJobNumber = 'asc';
			$sortOrderDateAdded = 'asc';
			
			
			$showCursorDocumentName = '';
			$showCursorJobName = '';
			$showCursorJobNumber = '';
			$showCursorDateAdded = '';
            
		
		if(isset($postData['sortfield']) && $postData['sortfield']!="") {
				if($postData['sortfield'] == 'document_name' ) {
					$sortField = 'job_document.name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderDocumentName = 'desc';
								$showCursorDocumentName = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderDocumentName = 'asc';
								$showCursorDocumentName = 'on';
						}
				}elseif($postData['sortfield'] == 'jobname' ) {
					$sortField = 'jobbase.Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderJobName = 'desc';
								$showCursorJobName = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderJobName = 'asc';
								$showCursorJobName = 'on';
						}
				}elseif($postData['sortfield'] == 'jobnumber' ) {
					$sortField = 'job.JobNumber';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderJobNumber = 'desc';
								$showCursorJobNumber = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderJobNumber = 'asc';
								$showCursorJobNumber = 'on';
						}
				}elseif($postData['sortfield'] == 'date' ) {
					$sortField = 'client.Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderDateAdded = 'desc';
								$showCursorDateAdded  = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderDateAdded  = 'asc';
								$showCursorDateAdded  = 'on';
						}
				}else {
					
					
				}
				
			}
		$offset = 0;
		$offsetcompany = 0;
		if(isset($_GET['per_page_company']) && $_GET['per_page_company']!="" && isset($_GET['pagingtype']) && $_GET['pagingtype']=="company"  ) { 
				$offsetcompany = $_GET['per_page_company'];
				$offset = 0;
		}
		
		if(isset($_GET['per_page']) && $_GET['per_page']!="" && isset($_GET['pagingtype']) && $_GET['pagingtype']=="individual"  ) { 
				$offsetcompany = 0;
				$offset = $_GET['per_page'];
		}
		$orderBy = array($sortField,$sortOrder);
		$this->load->library('pagination');  
		$config['per_page']= 10;
		
		$config['uri_segment'] = 3;
		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$this->data['page'] = $offset;
		$config['page_query_string'] = TRUE;
		$GetRequestData   = $_REQUEST;
		$config['base_url']= base_url().'/jobs/documents'.$SearchPaging."&pagingtype=individual"; ; 
		$this->data['SearchPaging'] = $SearchPaging;
		// Job Documents paging Records
		$DocumentRecords = $this->LeadModel->getAllJobDocument($offset,$config['per_page'],$orderBy ,$_GET);
		$config['total_rows'] = count($this->LeadModel->getAllJobDocument('','','',$_GET));	
		$totalRowsDocument = $config['total_rows'];
		$this->pagination->initialize($config);
		$this->data['paginglinks'] = $this->pagination->create_links();
		// Company Documents paging Records
		
		$this->load->library('cpagination');  
		$config['per_page_company']= 10;
		$config['uri_segment'] = 3;
		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$this->data['page'] = $offsetcompany;
		$config['page_query_string'] = TRUE;		
		$orderBy = array('CompanyDocument.ID','desc');
		
		$CompanyDocumentRecords = $this->LeadModel->getAllCompanyDocument($offsetcompany,$config['per_page'],$orderBy ,$_GET);
		$config['base_url']= base_url().'/jobs/documents'.$SearchPagingCompany."&pagingtype=company"; 
		$config['total_rows'] = count($this->LeadModel->getAllCompanyDocument('','','',$_GET));	
		$totalRowsCompanyDocument = $config['total_rows'];
		$this->cpagination->initialize($config);
		$this->data['paginglinksCompany'] = $this->cpagination->create_links();
		
		
		$this->data['sortOrderDocumentName'] = $sortOrderDocumentName;
		$this->data['sortOrderJobName'] = $sortOrderJobName;
		$this->data['sortOrderJobNumber'] = $sortOrderJobNumber;
		$this->data['sortOrderDateAdded'] = $sortOrderDateAdded;
		$this->data['showCursorDocumentName'] = $showCursorDocumentName;
		$this->data['showCursorJobName'] = $showCursorJobName;
		$this->data['showCursorJobNumber'] = $showCursorJobNumber;
		$this->data['showCursorDateAdded'] = $showCursorDateAdded;
		$this->data['DocumentRecords'] = $DocumentRecords;  
		$this->data['CompanyDocumentRecords'] = $CompanyDocumentRecords;       		
		$this->data['title'] = 'Documents';
		
		// Display Pagination Records
		
				
		$paging = pagingDisplay($totalRowsDocument,$this->pagination->cur_page,$this->pagination->per_page);	
		$this->data['paging_result_start'] = $paging['paging_result_start'];
		$this->data['paging_result_end'] = $paging['paging_result_end'];
		$this->data['paging_result_total'] = $paging['paging_result_total'];
		
		$pagingCompany = pagingDisplay($totalRowsCompanyDocument,$this->cpagination->cur_page_company,$this->cpagination->per_page_company);	
		$this->data['paging_result_start_company'] = $pagingCompany['paging_result_start'];
		$this->data['paging_result_end_company'] = $pagingCompany['paging_result_end'];
		$this->data['paging_result_total_company'] = $pagingCompany['paging_result_total'];
		
		
		$this->load->view('leads/documents/index',$this->data);
	}
	
	/**
	* Function Name - index()
	* Function Description  -   Show All Jobs Documents (Search and Sort)
	*/	
	public function uniqueJobNumber()
	{
			$jobnumber 	  = 	$this->input->post('jobnumber');		
			
			$jobid = $this->input->post('jobid');
			if($jobid !=''){
				$where = "JobNumber = '".$jobnumber."' AND ID not in ($jobid)";
			}else{
				$where = "`JobNumber` = '".$jobnumber."'";
			}		
			$this->db->select('*');
			$this->db->where($where); 
			$query = $this->db->get(TABLE_JOB);
		
		if($query->num_rows > 0 )
		{ 
			echo  'true' ;			
		}else{ 		
			echo  'false' ;
		}
	}
	
	
	
	
	
}

/* End of file leads.php */
/* Location: ./application/controllers/leads.php */