<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Scenarios extends MY_Controller {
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
					$this->load->model('ScenarioModel','ScenarioModel');
					$this->load->model('JobModel','JobModel');
					$this->load->model('PeopleModel','PeopleModel');
					$this->load->model('PaymentModel','PaymentModel');
					$this->load->model('VendorModel','VendorModel');
				$this->load->helper('general');
				do_magic();
				if(check_privileges('scenarios')==false){
				
					redirect("dashboard/nopermisson");
				}
			}
			//load helpers
		
		
	
	/**
	* Function Name - index()
	* Function Description  -   Show Scenario Details (Search and Sort)
	*/		
	
	public function index()
	{
			$this->data['title'] = 'Scenarios';
		
		$postData  = $_GET;
		$SearchPaging = '?page=true';
		if(isset($postData['name']) && $postData['name']!="") {
			$SearchPaging.= "&name=".$postData['name']."'";
		}
			$showCursor = '';
		$sortField = 'jobbase.Name'; 
		$sortOrder = 'asc';
		if(isset($postData['sortorder']) && $postData['sortorder']!="") {
			$sortOrder = $postData['sortorder'];
		}
		 // Sorting Field Name		 
		 $sortOrderJob = 'asc';
		 $sortOrderJobNumber = 'desc';
		 $sortOrderEstimateAmount = 'asc';
		 $showCursorJobNumber = '';
		 $showCursorEstimateAmount = '';
		if(isset($postData['sortfield']) && $postData['sortfield']!="") {
				if($postData['sortfield'] == 'job' ) {
					$sortField = 'jobbase.Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderJob = 'desc';
								$showCursor = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderJob = 'asc';
								$showCursor = 'on';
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
				}elseif($postData['sortfield'] == 'estimateamt' ) {
					$sortField = 'jobbase.ContractAmount';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderEstimateAmount = 'desc';
								$showCursorEstimateAmount = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderEstimateAmount = 'asc';
								$showCursorEstimateAmount = 'on';
						}
				}
			}
		
		
		$offset = 0;
			if(isset($_REQUEST['per_page']) && $_REQUEST['per_page']!="") { 
				$offset = $_REQUEST['per_page'];
		}
		if ($this->input->get('pagelimit')) {
            $pagelimit = $this->input->get('pagelimit');
			$this->session->set_userdata('pagelimit',$pagelimit);
        }
        else{
           $pagelimit = 10;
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
		
		$config['base_url']= base_url().'/jobs/index'.$SearchPaging; 
		$this->data['SearchPaging'] = $SearchPaging;
		$ScenarioRecords = $this->ScenarioModel->getScenario($offset,$config['per_page'],$orderBy ,$_GET);	
		//pr($ScenarioRecords);
		if(isset($ScenarioRecords) && is_array($ScenarioRecords) && $ScenarioRecords[0]['scenarioID'] ){ 
			$config['total_rows'] = count($this->ScenarioModel->getScenario('','','',$_GET));
		}else {
			$config['total_rows'] = 0;
		}
		
		$this->pagination->initialize($config);
		$this->data['paginglinks'] = $this->pagination->create_links();		
		$this->data['ScenarioRecords'] = $ScenarioRecords;	
		$this->data['sortOrderJob'] = $sortOrderJob;
		$this->data['sortOrderJobNumber'] = $sortOrderJobNumber;
		$this->data['sortOrderEstimateAmount'] = $sortOrderEstimateAmount;
		$this->data['showCursor'] = $showCursor;		
		$this->data['showCursorJobNumber'] = $showCursorJobNumber;		
		$this->data['showCursorEstimateAmount'] = $showCursorEstimateAmount;

		// Display Pagination Records
			//pr($this->ScenarioModel->getScenario('','','',$_GET)); die;	
		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);		
		$this->data['paging_result_start'] = $paging['paging_result_start'];
		$this->data['paging_result_end'] = $paging['paging_result_end'];
		$this->data['paging_result_total'] = $paging['paging_result_total'];		
		$this->load->view('scenario/index',$this->data);
	}
	
	
	
	public function view()
	{
	
		$this->load->view('scenario/viewscanario');
	}
	
	
	   /**
	* Function Name - Scenario delete()
	* Function Description - Delete Jobs details
	*/
	 
	public function delete($jobid = '') {
		
		if(check_privileges('delete-scenario')==false){				
					redirect("dashboard/nopermisson");
				}
	
			if($jobid ) { 
				$UserId = $this->session->userdata('user_id');
				$jobData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
				$jobData['DeletedBy']= $UserId;
				$jobDetail = $this->JobModel->getUserJobs('',$jobid);
				$this->UniversalModel->save('paymentsettings',$jobData,"ID",$jobDetail[0]['PaymentSettingsID']);
				$this->UniversalModel->save('jobbase',$jobData,"ID",$jobid);					
				$scnarioWhere = array('JobID'=>$jobDetail[0]['JOBID']);
				$this->UniversalModel->deleteRecord('scenario',$scnarioWhere);
				$this->session->set_flashdata('message','Scenario deleted successfully');
				redirect('scenarios', 'refresh');				
				
				
			}else {
				$this->session->set_flashdata('message','Scenario not exist!');
				redirect('scenarios', 'refresh');
			}
	}
	
	/**
	* Function Name - add()
	* Function Description  -   Add Scenario Details
	*/
	public function add($job_base_id = null){	

			if(check_privileges('add-scenario')==false){				
					redirect("dashboard/nopermisson");
				}

				
//pr($_POST);die;
				$this->data['title'] = 'Add Scenario';
				$UserId = $this->session->userdata('user_id');				
				$company = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId));
				$this->form_validation->set_rules("job_id", "job ", "trim|required|max_length[100]");
				$this->form_validation->set_rules("JobNumber", "Job Number ", "trim|required|max_length[100]");				
				$this->form_validation->set_rules("commission_on_profit", "Commission on profit", "trim|required|max_length[100]");
				$this->form_validation->set_rules("commission_on_gross", "Commission on Gross", "trim|required|max_length[100]");
				$this->form_validation->set_rules("sales_person", "Sales person", "trim|required");
				$this->form_validation->set_rules("management_fee", "Manager Fee", "trim|required");
				$this->form_validation->set_rules("over_head_costs", "Over Head Cost", "trim|required");
			
                if($this->form_validation->run() == false){
				}else{	
				//pr($_POST);die;
					if($_POST) {
							$Entity = array(	
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
								
							$jobbaseRecord = $this->UniversalModel->getRecord(TABLE_JOB,array('JobBaseID'=>$this->input->post('job_id')));	
							$JobIDScenario = 	$jobbaseRecord->ID;
							$JobBaseIDScenario = 	$jobbaseRecord->JobBaseID;					
							$ValidateScenario = $this->UniversalModel->getRecord(TABLE_SCENARIO,array('JobBaseID'=>$JobBaseIDScenario));
						
							if($JobBaseIDScenario=='') {
								$this->session->set_flashdata("message", "Job Not Exits!");
								redirect('add-scenario/'.$ValidateScenario->JobBaseID);
							}
							if(isset($ValidateScenario) && $ValidateScenario) {
								$this->session->set_flashdata("message", "Scenario already exits for this Job!");
								redirect('add-scenario/'.$ValidateScenario->JobBaseID);
							}
						
						$entity = $this->UniversalModel->save(TABLE_ENTITY,$Entity);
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
						$paymentsettings =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$paymentSettingData);
						// Insert data in jobbase table
						$contract_amt    =   str_replace("$",'',trim($this->input->post('contract_amount')));
						$fixed_lead_cost =   str_replace("$",'',trim($this->input->post('fixed_lead_cost')));
						$gross_lead_cost =   str_replace("$",'',trim($this->input->post('gross_lead_cost')));
						$permit_cost     =   str_replace("$",'',trim($this->input->post('permit')));
								$JobBaseData = array(	
								'Name'=>$this->input->post('JoBName'), 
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
						$jobbase =  $this->UniversalModel->save(TABLE_JOB_BASE,$JobBaseData);
						// Insert data in job table
								$JobData = array(	
								'JobBaseID'=>$jobbase, 
								'JobNumber'=>$this->input->post('JobNumber'),
								'ClientID'=>$this->input->post('JobClientID'),
								'CompanyID'=>$company->CompanyID,						
								'ManagerID'=>$this->input->post('ManagerID'),
								'InsuranceAdjusterID'=>1
								);
						$job =  $this->UniversalModel->save(TABLE_JOB,$JobData);
						// End Save Job Data				
						// Insert data in payment table
						
						$countData = count($this->input->post('PaymentDate'));
						
						
						for($i = 1 ; $i<=$countData;$i++) {	
							if(isset($_POST['PaymentAmount'][$i]) && $_POST['PaymentAmount'][$i]!="") {
							if($_POST['PaymentDirection'][$i]=='Received') {								
								$entityPaymentId = $this->UniversalModel->getRecord(TABLE_CLIENT,array('ID' => $this->input->post('JobClientID')));
								$entityPaymentId = $entityPaymentId->EntityID;
							}else{								
								$entityPaymentId = $_POST['PaymentPeople'][$i];
							}							
							$entity_data = $this->UniversalModel->getRecord(TABLE_CLIENT,array('ID' => $this->input->post('JobClientID')));
								$PaymentData = array(	
								'JobBaseEntityID'=>$entity,
								'Date'=> date($this->config->item('sitedatedbrev'),strtotime($_POST['PaymentDate'][$i])),						
								'Amount'=>$_POST['PaymentAmount'][$i],
								'Direction'=>$_POST['PaymentDirection'][$i],
								'CheckNum'=>$_POST['PaymentChecknum'][$i],
								'Note'=>$_POST['PaymentNote'][$i],
								'EntityID'=>$entityPaymentId,
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
							$payment =  $this->UniversalModel->save(TABLE_PAYMENT,$PaymentData); 	
							}							
						}				
						//echo $this->db->last_query();
						$countVendorData = count($this->input->post('VendorPaymentDate'));						
						for($i = 1 ; $i<=$countVendorData;$i++) {
							$each = '0';
							$quantity = '0';
							
							if(isset($_POST['VendorJobAmount'][$i]) && $_POST['VendorJobAmount'][$i]!="") {
								if($_POST['each'][$i]!=null && $_POST['each'][$i]!='null'){
									
									$each = 	$_POST['each'][$i];
								}
								if($_POST['quantity'][$i]!=null && $_POST['quantity'][$i]!='null'){
									
									$quantity = 	$_POST['each'][$i];
								}	
								$PaymentData = array(	
								'JobBaseEntityID'=>$entity,
								'Date'=> date($this->config->item('sitedatedbrev'),strtotime($_POST['VendorPaymentDate'][$i])),						
								'Amount'=>$_POST['VendorJobAmount'][$i],
								'Direction'=>'Paid',
								'Quantity'=>$quantity,
								'Each'=>$each,
								'CheckNum'=>$_POST['VendorCheckNum'][$i],
								'Note'=>$_POST['VendorNote'][$i],
								'EntityID'=>$_POST['VendorEntityID'][$i],
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
							$payment =  $this->UniversalModel->save(TABLE_PAYMENT,$PaymentData); 
							}							
						}						
						$scenario = array(
								'JobBaseID'=>$JobBaseIDScenario,
								'JobID'=>$job
						);
						
						
					$scenario =  $this->UniversalModel->save(TABLE_SCENARIO,$scenario); 
						// End Save Payment Data
					$this->session->set_flashdata("message", "Scenario saved successfully!");
					redirect("scenarios",'refresh');
					}
				}				
				$Jobs = $this->ScenarioModel->getJobs();
				$AllPeople = $this->PeopleModel->getAllPeople();
				$Clients = $this->PeopleModel->getClients();
				$AllVendor   = $this->VendorModel->getVendors();
				$this->data['Jobs'] = $Jobs;
				$getSalesperson = $this->JobModel->getSalesperson();
				$this->data['getSalesperson'] = $getSalesperson;
				$this->data['AllPeople'] = $AllPeople;
				$this->data['Clients'] = $Clients;
				
				//print_r($Clients);
				$this->data['AllVendor'] = $AllVendor;
				$this->data['job_base_id'] = $job_base_id;				
				$this->load->view('scenario/add',$this->data);
	}
	
	
	/**
	* Function Name - Edit()
	* Function Description  -   Edit Scenario Details
	*/
	public function edit($scenarioid = ''){		
				if(check_privileges('edit-scenario')==false){				
					redirect("dashboard/nopermisson");
				}
				
				$this->data['title'] = 'Edit Scenario';
				$UserId = $this->session->userdata('user_id');
				
				$this->form_validation->set_rules("JobNumber", "Job Number ", "trim|required|max_length[100]");				
				$this->form_validation->set_rules("commission_on_profit", "Commission on profit", "trim|required|max_length[100]");
				$this->form_validation->set_rules("commission_on_gross", "Commission on Gross", "trim|required|max_length[100]");
				$this->form_validation->set_rules("sales_person", "Sales person", "trim|required");
				$this->form_validation->set_rules("management_fee", "Manager Fee", "trim|required");
				$this->form_validation->set_rules("over_head_costs", "Over Head Cost", "trim|required");
				
                if($this->form_validation->run() == false){
				}else{
					
					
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
								'UpdatedBy'=>$UserId
								);
						$paymentSettingData  =  array_map('trim', $paymentSettingData);
						$paymentsettings =  $this->UniversalModel->save('paymentsettings',$paymentSettingData,'ID',$this->input->post('PaymentsettingID'));
						// Insert data in jobbase table
						$contract_amt    =   str_replace("$",'',trim($this->input->post('contract_amount')));
						$fixed_lead_cost =   str_replace("$",'',trim($this->input->post('fixed_lead_cost')));
						$gross_lead_cost =   str_replace("$",'',trim($this->input->post('gross_lead_cost')));
						$permit_cost     =   str_replace("$",'',trim($this->input->post('permit')));
								$JobBaseData = array(	
								'ContractAmount'=>$contract_amt,
								'FixedLeadCost'=>$fixed_lead_cost,
								'GrossLeadCostPercentage'=>$gross_lead_cost,
								'Permit'=>$permit_cost,
								'UpdatedBy'=>$UserId
								);
						$JobBaseData  =  array_map('trim', $JobBaseData);
						$jobbase =  $this->UniversalModel->save(TABLE_JOB_BASE,$JobBaseData,'ID',$this->input->post('JobBaseID'));
						// Insert data in job table
								$JobData = array(	
								'JobNumber'=>$this->input->post('JobNumber')
								);
						$job =  $this->UniversalModel->save(TABLE_JOB,$JobData,'JobBaseID',$this->input->post('JobBaseID'));
					
						// Update data in payment table
						$PaymentDate = $this->input->post('PaymentDate');
						if(!empty($PaymentDate)){
						$countData = count($this->input->post('PaymentDate'));
							for($i = 1 ; $i<=$countData;$i++) {							
								if(isset($_POST['PaymentPeople'][$i]) && $_POST['PaymentPeople'][$i]!="" && isset($_POST['PaymentID'][$i]) && $_POST['PaymentID'][$i]!="" && isset($_POST['PaymentAmount'][$i]) && $_POST['PaymentAmount'][$i]!="" ) {
									$PaymentData = array(	
										'EntityID'=>$_POST['PaymentPeople'][$i],
										'UpdatedBy'=>$UserId,
										'Amount'=>$_POST['PaymentAmount'][$i]
										);
									$payment =  $this->UniversalModel->save(TABLE_PAYMENT,$PaymentData,'ID',$_POST['PaymentID'][$i]); 
								}
							
							}
						}
						
						
					    $PaymentDate_new = $this->input->post('PaymentDate_new');
						if(!empty($PaymentDate_new)){
						$countData = count($this->input->post('PaymentDate_new'));
							for($i = 1 ; $i<=$countData;$i++) {
								if($_POST['PaymentDirection_new'][$i]=='Received') {
									$entityPaymentId = $this->UniversalModel->getRecord('client',array('ID' => getClientId()));
									$entityPaymentId = $entityPaymentId->EntityID;
								}else {
									
									$entityPaymentId = $_POST['PaymentPeople_new'][$i];
								}
							
								if(isset($_POST['PaymentAmount_new'][$i]) && $_POST['PaymentAmount_new'][$i] !="" && $_POST['EntityID']!=""  && $_POST['PaymentDate_new'][$i] !="" && $entityPaymentId!="") {
									$PaymentData = array(	
									'JobBaseEntityID'=>$_POST['EntityID'],
									'Date'=> date($this->config->item('sitedatedbrev'),strtotime($_POST['PaymentDate_new'][$i])),						
									'Amount'=>$_POST['PaymentAmount_new'][$i],
									'Direction'=>$_POST['PaymentDirection_new'][$i],
									'CheckNum'=>$_POST['PaymentChecknum_new'][$i],
									'Note'=>$_POST['PaymentNote_new'][$i],
									'EntityID'=>$entityPaymentId,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
									$payment =  $this->UniversalModel->save(TABLE_PAYMENT,$PaymentData); 
								}
							}
						}
						
						$VendorPaymentDate_new = $this->input->post('VendorPaymentDate_new');
						if(!empty($VendorPaymentDate_new)){
						$countVendorData = count($this->input->post('VendorPaymentDate_new'));
						
						for($i = 1 ; $i<=$countVendorData;$i++) {
						
							if(isset($_POST['VendorJobAmount_new'][$i]) && $_POST['VendorJobAmount_new'][$i] !="" && $_POST['EntityID']!=""  && $_POST['VendorPaymentDate_new'][$i] !="" && $_POST['VendorEntityID_new'][$i]!="") {
								$PaymentData = array(	
									'JobBaseEntityID'=>$_POST['EntityID'],
									'Date'=> date($this->config->item('sitedatedbrev'),strtotime($_POST['VendorPaymentDate_new'][$i])),						
									'Amount'=>$_POST['VendorJobAmount_new'][$i],
									'Direction'=>'Paid',
									'Quantity'=>$_POST['quantity_new'][$i],
									'Each'=>$_POST['each_new'][$i],
									'CheckNum'=>$_POST['VendorCheckNum_new'][$i],
									'Note'=>$_POST['VendorNote_new'][$i],
									'EntityID'=>$_POST['VendorEntityID_new'][$i],
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
								$payment =  $this->UniversalModel->save(TABLE_PAYMENT,$PaymentData); 
							}	
							}
						}
						
						// End Save Payment Data
					$this->session->set_flashdata("message", "Scenario updated successfully!");
				   redirect("scenarios",'refresh');
						
				}
				$company = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId));
				$ScenarioRecords = $this->UniversalModel->getRecord(TABLE_SCENARIO,array('ID' => $scenarioid));
				$ScenarioRecords = $this->UniversalModel->getRecord(TABLE_JOB,array('ID' => $ScenarioRecords->JobID));
				$Jobdata = $this->ScenarioModel->getJobDetail($ScenarioRecords->JobBaseID);	
				$Jobs = $this->ScenarioModel->getJobs();			
				$AllPeople = $this->PeopleModel->getAllPeople();
				$AllVendor   = $this->VendorModel->getVendors();
				$PaymentSettingsData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $Jobdata[0]['PaymentSettingsID']));
				
				$this->data['PaymentSettingsData'] = $PaymentSettingsData;
				$this->data['Jobs'] = $Jobs;
				$this->data['Jobdata'] = $Jobdata;
				$getSalesperson = $this->JobModel->getSalesperson();
				$this->data['getSalesperson'] = $getSalesperson;
				$this->data['AllPeople'] = $AllPeople;
				$this->data['AllVendor'] = $AllVendor;
				$this->data['scenarioid'] = $scenarioid;
				$Clients = $this->PeopleModel->getClients();
				$this->data['Clients'] = $Clients;
				//echo '<pre>';print_r($Jobdata);echo '</pre>';
				$this->load->view('scenario/edit',$this->data);
	}
	
	
	/**
	* Function Name - createjob()
	* Function Description  -   Add Scenario Details
	*/
	public function createjob($job_base_id = null){	


				$this->data['title'] = 'Add Job';
				$UserId = $this->session->userdata('user_id');				
				$company = $this->UniversalModel->getRecord('companyuser',array('UserID'=>$UserId));
				$this->form_validation->set_rules("job_id", "job ", "trim|required|max_length[100]");
				$this->form_validation->set_rules("JobNumber", "Job Number ", "trim|required|max_length[100]");				
				$this->form_validation->set_rules("commission_on_profit", "Commission on profit", "trim|required|max_length[100]");
				$this->form_validation->set_rules("commission_on_gross", "Commission on Gross", "trim|required|max_length[100]");
				$this->form_validation->set_rules("sales_person", "Sales person", "trim|required");
				$this->form_validation->set_rules("management_fee", "Manager Fee", "trim|required");
				$this->form_validation->set_rules("over_head_costs", "Over Head Cost", "trim|required");
			
                if($this->form_validation->run() == false){
				}else{	
					if($_POST) {
							$Entity = array(	
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
						$entity = $this->UniversalModel->save('entity',$Entity);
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
						$paymentsettings =  $this->UniversalModel->save('paymentsettings',$paymentSettingData);
						// Insert data in jobbase table
						$contract_amt    =   str_replace("$",'',trim($this->input->post('contract_amount')));
						$fixed_lead_cost =   str_replace("$",'',trim($this->input->post('fixed_lead_cost')));
						$gross_lead_cost =   str_replace("$",'',trim($this->input->post('gross_lead_cost')));
						$permit_cost     =   str_replace("$",'',trim($this->input->post('permit')));
								$JobBaseData = array(	
								'Name'=>$this->input->post('JoBName'), 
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
						$jobbase =  $this->UniversalModel->save('jobbase',$JobBaseData);
						// Insert data in job table
								$JobData = array(	
								'JobBaseID'=>$jobbase, 
								'JobNumber'=>$this->input->post('JobNumber'),
								'ClientID'=>getClientId(),
								'CompanyID'=>$company->CompanyID,						
								'ManagerID'=>1,
								'Note'=>$this->input->post('Note')
								);
						$job =  $this->UniversalModel->save('job',$JobData);
						// End Save Job Data				
						// Insert data in payment table
						
						$countData = count($this->input->post('PaymentDate'));
						for($i = 1 ; $i<=$countData;$i++) {	
							if(isset($_POST['PaymentAmount'][$i]) && $_POST['PaymentAmount'][$i]!="") {
							if($_POST['PaymentDirection'][$i]=='Received') {								
								$entityPaymentId = $this->UniversalModel->getRecord('client',array('ID' => getClientId()));
								$entityPaymentId = $entityPaymentId->EntityID;
							}else{								
								$entityPaymentId = $_POST['PaymentPeople'][$i];
							}							
							$entity_data = $this->UniversalModel->getRecord('client',array('ID' => getClientId()));
								$PaymentData = array(	
								'JobBaseEntityID'=>$entity,
								'Date'=> date($this->config->item('sitedatedbrev'),strtotime($_POST['PaymentDate'][$i])),						
								'Amount'=>$_POST['PaymentAmount'][$i],
								'Direction'=>$_POST['PaymentDirection'][$i],
								'CheckNum'=>$_POST['PaymentChecknum'][$i],
								'Note'=>$_POST['PaymentNote'][$i],
								'EntityID'=>$entityPaymentId,
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
							$payment =  $this->UniversalModel->save('payment',$PaymentData); 	
							}							
						}				
						
						$countVendorData = count($this->input->post('VendorPaymentDate'));						
						for($i = 1 ; $i<=$countVendorData;$i++) {
							$each = '';
							$quantity = '';
							
							if(isset($_POST['VendorJobAmount'][$i]) && $_POST['VendorJobAmount'][$i]!="") {
								if($_POST['each'][$i]!=null && $_POST['each'][$i]!='null'){
									
									$each = 	$_POST['each'][$i];
								}
								if($_POST['quantity'][$i]!=null && $_POST['quantity'][$i]!='null'){
									
									$quantity = 	$_POST['each'][$i];
								}	
								$PaymentData = array(	
								'JobBaseEntityID'=>$entity,
								'Date'=> date($this->config->item('sitedatedbrev'),strtotime($_POST['VendorPaymentDate'][$i])),						
								'Amount'=>$_POST['VendorJobAmount'][$i],
								'Direction'=>'Paid',
								'Quantity'=>$quantity,
								'Each'=>$each,
								'CheckNum'=>$_POST['VendorCheckNum'][$i],
								'Note'=>$_POST['VendorNote'][$i],
								'EntityID'=>$_POST['VendorEntityID'][$i],
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
							$payment =  $this->UniversalModel->save('payment',$PaymentData); 
							}							
						}						
						
						// End Save Payment Data
					$this->session->set_flashdata("message", "jobs saved successfully!");
					redirect("jobs",'refresh');
					}
				}				
				$Jobs = $this->ScenarioModel->getJobs();
				$AllPeople = $this->PeopleModel->getAllPeople();
				$AllVendor   = $this->VendorModel->getVendors();
				$this->data['Jobs'] = $Jobs;
				$getSalesperson = $this->JobModel->getSalesperson();
				$this->data['getSalesperson'] = $getSalesperson;
				$this->data['AllPeople'] = $AllPeople;
				$this->data['AllVendor'] = $AllVendor;
				$this->data['job_base_id'] = $job_base_id;				
				$this->load->view('scenario/createjob',$this->data);
	}
	
	/**
	* Function Name - getSalePaymentSetting()
	* Function Description  -   Add Scenario Details
	*/
	public function getSalePaymentSetting(){
				$sales_rep_id = $_REQUEST['SaleRepId'];
				$job_id = $_REQUEST['job_id'];
				$this->load->model('PeopleModel','PeopleModel');
				$SalePerson = $this->PeopleModel->getSalePersonPaymentSetting($sales_rep_id);
				$JobDetail = $this->ScenarioModel->getJobDetail($job_id);		
				$this->data['SalePerson'] = 	$SalePerson;		
				$this->data['JobDetail'] = 	$JobDetail;
				$output = array('SalePerson'=>$SalePerson);
					echo json_encode($output);
				//$this->load->viewblank('scenario/salepaymentsetting',$this->data);
	}

	/**
	* Function Name - Jobdetail()
	* Function Description  -   Job Detail
	*/
	public function Jobdetail( $job_id = null){
		
		
			$JobRecord = $this->JobModel->getJob($job_id);
			$ClientPayment = $this->JobModel->getClientPayment($JobRecord[0]['EntityID']);
			$VendorPayment = $this->JobModel->getVendorPayment($JobRecord[0]['EntityID']);
			$SubContractorPayment = $this->JobModel->getSubContractorPayment($JobRecord[0]['EntityID']);
			$ManagerPayment = $this->JobModel->getManagerPayment($JobRecord[0]['EntityID']);
			$SalesRepPayment = $this->JobModel->getSalesRepPayment($JobRecord[0]['EntityID']);
			$AllPeople = $this->PeopleModel->getAllPeople();
			
			
			$output = array('ClientPayment'=>$ClientPayment,
								'VendorPayment'=>$VendorPayment,
								'SubContractorPayment'=>$SubContractorPayment,
								'ManagerPayment'=>$ManagerPayment,
								'SalesRepPayment'=>$SalesRepPayment,
								'JobDetails'=>$JobRecord,
								'AllPeople'=>$AllPeople
								);
								
			echo json_encode($output);
		
		

	}

	/**
		* Function Name - getRecipient()
		* Function Description  -   Get Recipient Details
		*/
		public function getRecipient($empid = null){
			if($empid == 1){
				$salesperson = $this->PaymentModel->getSalesperson();
				$this->data['salesperson'] = $salesperson;
				$this->load->viewblank('scenario/ajaxSalesPerson',$this->data);
			}elseif($empid == 2){
				$manager = $this->PaymentModel->getManager();
				$this->data['manager'] = $manager;
				$this->load->viewblank('scenario/ajaxManager',$this->data);
			}elseif($empid == 3){
				$subcontractor = $this->PaymentModel->getSubContractor();
				$this->data['subcontractor'] = $subcontractor;			
				$this->load->viewblank('scenario/ajaxSubContractor',$this->data);			
			}elseif($empid == 4){
				$vendor = $this->PaymentModel->getVendors();
				$this->data['vendor'] = $vendor;			
				$this->load->viewblank('scenario/ajaxVendor',$this->data);	
			}else{
			     }
				}

}

/* End of file vendor.php */
/* Location: ./application/controllers/vendor.php */