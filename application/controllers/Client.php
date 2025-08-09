<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Client extends MY_Controller {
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
				$this->load->model('ClientModel','ClientModel');
				$this->load->helper('general');
				do_magic();
				if(check_privileges('clients')==false){	
					redirect("dashboard/nopermisson");
				}
				$this->defaultCompanyPaymentSetting($this->session->userdata('CompanyID'));
		}
	/**
	* Function Name - index()
	* Function Description  -   Show All Clients Details(Search and Sort)
	*/
     public function index()	{	
		/*	
			@Developer: Ahan
			@Method: from client.php(controller)
			@Params: $_GET['export']
			@Creation Date: 10/19/2018
			@Description: only checks about $_GET['export'].
		*/
		if(isset($_GET['export'])){
		redirect(base_url('client/export_client/?'.$_SERVER["QUERY_STRING"]));die();
		}
		
		$this->load->model('JobModel','JobModel');		
		$States = $this->UniversalModel->getRecords(TABLE_STATES,array());	
		$postData  = $_GET;	
		$SearchPaging = $this->paramData($postData);
		$sortField = 'client.FirstName'; 
		$UserCompanyRoleList = $this->JobModel->getPersonRoleList();
		$this->data['UserCompanyRoleList'] =	$UserCompanyRoleList;
		$sortOrder = 'asc';
		$showCursor = '';
		$sortOrderEmail = 'asc';
		$sortOrderjobs = 'asc';
		$sortOrderName = 'desc';
		$sortOrderAddress = 'asc';	
		$sortOrderCity = 'asc';
		$sortOrderState = 'asc';
		$sortOrderZip = 'asc';
		$sortOrderNumber = 'asc';
		$sortOrderNotes = 'asc';
		$showCursorName = '';
		$showCursorEmail = '';
		$showCursorjobs = '';
		$showCursorAddress = '';
		$showCursorCity = '';
		$showCursorState = '';
		$showCursorZip = '';
		$showCursorNumber = '';
		$showCursorNotes = '';
			
			if(isset($postData['sortorder']) && $postData['sortorder']!="") {
					$sortOrder = $postData['sortorder'];
			}
			
			if(isset($postData['sortfield']) && $postData['sortfield']!="") {	
				if($postData['sortfield'] == 'name' ) {					
						$sortField = "CONCAT( client.FirstName,client.LastName )";
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			
								$sortOrder = 'asc';
								$sortOrderName = 'desc';
								$showCursorName = 'on';
						}else {							
								$sortOrder = 'desc';
								$sortOrderName = 'asc';	
								$showCursorName = 'on';
							
						}
				}elseif($postData['sortfield'] == 'email' ) {					
						$sortField = 'client.Email';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			
								$sortOrder = 'asc';
								$sortOrderEmail = 'desc';
								$showCursorEmail = 'on';
						}else {							
								$sortOrder = 'desc';
								$sortOrderEmail = 'asc';	
								$showCursorEmail = 'on';
							
						}
				}
				elseif($postData['sortfield'] == 'jobs' ) {					
						$sortField = 'TotalJob';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			
								$sortOrder = 'asc';
								$sortOrderjobs = 'desc';
								$showCursorjobs = 'on';
						}else {							
								$sortOrder = 'desc';
								$sortOrderjobs = 'asc';	
								$showCursorjobs = 'on';
							
						}
				}
				elseif($postData['sortfield'] == 'address' ) {		
						$sortField = 'address.AddressLine1';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			
								$sortOrder = 'asc';
								$sortOrderAddress = 'desc';
								$showCursorAddress = 'on';								
						}else {							
								$sortOrder = 'desc';
								$sortOrderAddress = 'asc';
								$showCursorAddress = 'on';
						}
				}elseif($postData['sortfield'] == 'city' ) {
					$sortField = 'address.City';
					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderCity = 'desc';
								$showCursorCity = 'on';
							}else {
								$sortOrder = 'desc';
								$sortOrderCity = 'asc';
								$showCursorCity = 'on';
							}
				}elseif($postData['sortfield'] == 'state' ) {
					    $sortField = 'address.State';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
			
								$sortOrder = 'asc';
								$sortOrderState = 'desc';
								$showCursorState = 'on';
			
						}else {
								$sortOrder = 'desc';
								$sortOrderState = 'asc';
								$showCursorState = 'on';								
						}
				}elseif($postData['sortfield'] == 'zip' ) {
						$sortField = 'address.zip';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderZip = 'desc';
								$showCursorZip = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderZip = 'asc';
								$showCursorZip = 'on';
						}
				}elseif($postData['sortfield'] == 'phone' ) {
					$sortField = 'phonenumber.Number';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderNumber = 'desc';
								$showCursorNumber = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderNumber = 'asc';
								$showCursorNumber = 'on';
						}
				}elseif($postData['sortfield'] == 'notes' ) {
				 $sortField = 'client.Note';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderNotes = 'desc';
								$showCursorNotes = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderNotes = 'asc';
								$showCursorNotes = 'on';
						}
				      }else {
					$sortField = "CONCAT( client.FirstName,client.LastName )";
			    }
			}
		 // Sorting Field Name
			 
		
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
		
		$config['base_url']= base_url().'/client-management'.$SearchPaging; 
		$this->data['SearchPaging'] = $SearchPaging;
		$clientRecords = $this->ClientModel->getClients($offset,$config['per_page'],$orderBy ,$_GET,$UserCompanyRoleList);
		//echo $this->db->last_query();die;
		$config['total_rows'] = count($this->ClientModel->getClients('','','',$_GET,$UserCompanyRoleList));
		$this->pagination->initialize($config);
		$this->data['paginglinks'] = $this->pagination->create_links();
		
		$this->data['States'] = $States;
		$this->data['clientRecords'] = $clientRecords;
		$this->data['sortOrderName'] = $sortOrderName;
		$this->data['sortOrderEmail'] = $sortOrderEmail;
		$this->data['sortOrderjobs'] = $sortOrderjobs;
		$this->data['sortOrderAddress'] = $sortOrderAddress;
		$this->data['sortOrderCity'] = $sortOrderCity;
		$this->data['sortOrderState'] = $sortOrderState;
		$this->data['sortOrderZip'] = $sortOrderZip;
		$this->data['sortOrderNumber'] = $sortOrderNumber;
		$this->data['sortOrderNotes'] = $sortOrderNotes;
		$this->data['title'] = " Client Management";
		$this->data['showCursorName'] = $showCursorName;
		$this->data['showCursorEmail'] = $showCursorEmail;
		$this->data['showCursorjobs'] = $showCursorjobs;
		$this->data['showCursorAddress'] = $showCursorAddress;
		$this->data['showCursorCity'] = $showCursorCity;	
		$this->data['showCursorState'] = $showCursorState;
		$this->data['showCursorZip'] = $showCursorZip;
		$this->data['showCursorNumber'] = $showCursorNumber;
		$this->data['showCursorNotes'] = $showCursorNotes;
		// Display Pagination Records
		// Display Pagination Records
				
		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);		
		$this->data['paging_result_start'] = $paging['paging_result_start'];
		$this->data['paging_result_end'] = $paging['paging_result_end'];
		$this->data['paging_result_total'] = $paging['paging_result_total'];
		$this->data['totalcount'] =$config['total_rows'];
		$this->data['user_role_id'] = $this->session->userdata('UserRoleID');
		$this->load->view('client/index',$this->data);
	}
	
	
	/**
	 * Function Name - add()
	 * Function Description  -   Add client Details
	 */

	public function add(){

		$this->checkSubscriptionUser();
		$this->defaultCompanyPaymentSetting($this->session->userdata('CompanyID'));
		$ClientCompanyID = $this->session->userdata('CompanyID');
		if(check_privileges('add-client')==false){
			redirect("dashboard/nopermisson");
		}
		$this->data['title'] = ' Add Client';
		$UserId = $this->session->userdata('user_id');
		$this->form_validation->set_rules("first_name", "Name", "trim|required|max_length[100]");
		$this->form_validation->set_rules("email", "Email", "trim|max_length[100]");
		$this->form_validation->set_rules("address1", "Address1", "trim|max_length[100]");
		$this->form_validation->set_rules("address2", "Address2", "trim|max_length[100]");
		$this->form_validation->set_rules("city", "City", "trim|max_length[100]");
		$this->form_validation->set_rules("zipcode", "Zipcode", "trim|max_length[5]|numeric");

		if($this->form_validation->run() == false){
			
			
		}else{
			$EntityData = array(
				'CreatedBy'=>$UserId,
				'UpdatedBy'=>$UserId
			);
			
			$entity = $this->UniversalModel->save(TABLE_ENTITY,$EntityData);
			// Insert data in client table
			
			$ClientData = array(	
				'FirstName'=>$this->input->post('first_name'),
				'LastName'=>$this->input->post('last_name'),
				'Email'=>$this->input->post('email'),
                'Note'=>$this->input->post('note'),
				'CompanyID'=>$ClientCompanyID,
				'EntityID '=>$entity,
				'CreatedBy'=>$UserId,
				'UpdatedBy'=>$UserId
			);
			
				$client =  $this->UniversalModel->save(TABLE_CLIENT,$ClientData);
			    // Insert data in address table
			    $ClientAddress = array(
						'AddressLine1'=>$this->input->post('address1'), 
						'AddressLine2 '=>$this->input->post('address2'),
						'City '=>$this->input->post('city'),
						'State '=>$this->input->post('state'),
						'AddressType '=>'Mailing',
						'Zip '=>$this->input->post('zipcode'),
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);

			    $address =  $this->UniversalModel->save(TABLE_ADDRESS,$ClientAddress);
			    // Insert data in client address table
			    $this->data['ClientAddress'] = array(
						'ClientID'=>$client, 
						'AddressID '=>$address,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
			    $clientaddress =  $this->UniversalModel->save(TABLE_CLIENT_ADDRESS,$this->data['ClientAddress']);
			    // Insert data in phone number table
				$phonenumber = $this->input->post('phonenumber_new');
				$phonetype = $this->input->post('phonetype_new');
				$areacode = $this->input->post('areacode_new');
				
				if(!empty($phonenumber)){
					foreach($phonenumber as $key => $phone){
					$PhoneNumberClient = array(	
								'CountryCode'=>getCountryCode(), 
								'AreaCode '=>$areacode[$key],
								'Number'=>$phone,
								'PhoneType'=>$phonetype[$key],
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
					$ph_number =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$PhoneNumberClient);
					
					// Insert data in client phone table
					$clientPhone = array(	
								'ClientID'=>$client, 
								'PhoneNumberID '=>$ph_number,
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
						$clientphone =  $this->UniversalModel->save(TABLE_CLIENT_PHONE,$clientPhone);
						
					}	
				}
				$this->session->set_userdata('JobClientId',$client);	
				$this->session->set_userdata('ClientId',$client);
				
					// Save client In Company Activity	
					$activity_type = ACTIVITY_TYPE_CLIENT_ADDED;					
					$activity_action = 'Added';
					$activity_object =  'Client';
					$activity_object_id =  $client;					
					$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);	
					// end company activity data
				
					if($this->input->post('JobStatus_ID') == ''){
						$this->defaultjobAdd($client,JOB_STATUS_LEAD);
					}elseif($this->input->post('JobStatus_ID') == JOB_STATUS_NO_JOB  ){
						$this->session->set_flashdata("message", "Client saved successfully!");
						redirect("client-management");
					}elseif($this->input->post('JobStatus_ID')){
						$this->defaultjobAdd($client,$this->input->post('JobStatus_ID'));
					}else {
						redirect("client-management");
					}
					
					
				}
					
				$this->data['JobStatus'] = $this->JobModel->getJobStatus();
				$this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());
				$this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());
				$this->load->view('client/add',$this->data);
	}

	/**
	* Function Name - addjob()
	* Function Description  -   Add Job Details
	*/

	public function addjob(){

		$this->checkSubscriptionUser();	
		$ClientCompanyID = $this->session->userdata('CompanyID');
		$this->defaultCompanyPaymentSetting($ClientCompanyID);
		//pr($this->data['companyPaymentSettings']);
		$this->load->model('JobModel','JobModel');
		$this->load->model('CompanyModel','CompanyModel');
		$autoGenerateJobNumber = $this->JobModel->autoGenerateJobNumber();
		 $this->data['autoJobNumber'] = $autoGenerateJobNumber;
		$this->data['JobPreset'] = $this->CompanyModel->getCompanyPreset($ClientCompanyID);
		
		$UserId = $this->session->userdata('user_id');
		$UserData = $this->UniversalModel->getRecord(TABLE_USER,array('ID' => $UserId));	
		$this->data['UserData'] = $UserData;
		
		if(check_privileges('add-job')==false){	
					redirect("dashboard/nopermisson");
		}				
				$this->data['title'] = 'Add Job';
		        $UserId = $this->session->userdata('user_id');
				$this->form_validation->set_rules("job", "Job", "trim|required|max_length[100]");
				/* $this->form_validation->set_rules("name", "Name", "trim|required|max_length[100]"); */
                $this->form_validation->set_rules("client", "Client", "trim|required");
				//$this->form_validation->set_rules("sales_person", "Salesperson", "trim|required");
				$this->form_validation->set_rules("contract_amt", "Contract Amount", "trim|required");
				//$this->form_validation->set_rules("manager", "Manager", "trim|required");
				$this->form_validation->set_rules("CommissionOnProfit", "Commission on profit", "trim|required");
				$this->form_validation->set_rules("CommissionOnGross", "Commission on gross", "trim|required");
				/* $this->form_validation->set_rules("fixed_lead_cost", "Fixed Lead Cost", "trim|required");				$this->form_validation->set_rules("gross_lead_cost", "Gross Lead Cost", "trim|required"); */
				//$this->form_validation->set_rules("ManagementFee", "Management fee", "trim|required");
				$this->form_validation->set_rules("OverheadCosts", "Overhead costs", "trim|required");
				$this->form_validation->set_rules("DrawOnClientPayments", "Draw on client payement", "trim|required");
				$this->form_validation->set_rules("DrawOnContractAmount", "Draw on contract amount", "trim|required");
                if($this->form_validation->run() == false){

				}else{	
				
					
				
			    $company = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId));
				$entityDataJob = array(
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);

				$entity = $this->UniversalModel->save(TABLE_ENTITY,$entityDataJob);
			    // Insert data in paymentsettins table
				$CommissionOnProfit    =   str_replace("%",'',trim($this->input->post('CommissionOnProfit')));
				$CommissionOnGross =   str_replace("%",'',trim($this->input->post('CommissionOnGross')));
				$ManagementFee =   str_replace("%",'',trim($this->input->post('ManagementFee')));
				$OverheadCosts     =   str_replace("%",'',trim($this->input->post('OverheadCosts')));
				$DrawOnClientPayments     =   str_replace("%",'',trim($this->input->post('DrawOnClientPayments')));
				$DrawOnContractAmount     =   str_replace("%",'',trim($this->input->post('DrawOnContractAmount')));
				$ManagementFee = '0.00';
				
				// Flat Commission
				$FlatCommOnProfit    =   str_replace("$",'',trim($this->input->post('FlatCommOnProfit')));
				$FlatCommOnGross =   str_replace("$",'',trim($this->input->post('FlatCommOnGross')));
				$FlatOverheadCosts =   str_replace("$",'',trim($this->input->post('FlatOverheadCosts')));			
				$FlatDrawOnClientPayments     =   str_replace("$",'',trim($this->input->post('FlatDrawOnClientPayments')));
				$FlatDrawOnContractAmount     =   str_replace("$",'',trim($this->input->post('FlatDrawOnContractAmount')));				
				$FlatCommOnProfit =  default_var_value($FlatCommOnProfit,'0.00');
				$FlatCommOnGross =  default_var_value($FlatCommOnGross,'0.00');
				$FlatDrawOnClientPayments =  default_var_value($FlatDrawOnClientPayments,'0.00');
				$FlatDrawOnContractAmount =  default_var_value($FlatDrawOnContractAmount,'0.00');
				$FlatOverheadCosts =  default_var_value($FlatOverheadCosts,'0.00');
				
				
						$JobPaymentSettingsData = array(
						'CommissionOnProfit'=>$CommissionOnProfit,
						'CommissionOnGross '=>str_replace("$","",$CommissionOnGross),
						'ManagementFee '=>$ManagementFee,
						'OverheadCosts '=>$OverheadCosts,
						'DrawOnClientPayments '=>$DrawOnClientPayments,
						'DrawOnContractAmount '=>$DrawOnContractAmount,
						'FlatCommOnProfit'=>trim($FlatCommOnProfit), 
						'FlatCommOnGross'=>trim($FlatCommOnGross),
						'FlatDrawOnContractAmount'=>trim($FlatDrawOnContractAmount),
						'FlatOverheadCosts'=>trim($FlatOverheadCosts),
						'FlatDrawOnClientPayments'=>trim($FlatDrawOnClientPayments),
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
				$JobPaymentSettingsData  =  array_map('trim', $JobPaymentSettingsData);
				$paymentsettings =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$JobPaymentSettingsData);
				// Insert data in jobbase table
				$contract_amt    =   str_replace("$",'',trim($this->input->post('contract_amt')));	
						$JobBaseData = array(	
						'Name'=>$this->input->post('name'), 		'PaymentSettingsID'=>$paymentsettings,
						'EntityID'=>$entity,
						'ContractAmount'=>$contract_amt,
						/*'SalespersonID'=>$this->input->post('sales_person'),*/
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId,		
						'StartDate'=>date($this->config->item('sitedatedbrev'),strtotime($this->input->post('start_date')))
						);
				$JobBaseData  =  array_map('trim', $JobBaseData);
				$jobbase =  $this->UniversalModel->save(TABLE_JOB_BASE,$JobBaseData);
				// Insert Address 
				 $JobAddress = NULL;
				if($this->input->post('use_client_address')=="yes" && $this->input->post('Jobaddress1')) { 

					$JobAddressData = array(

							'AddressLine1'=>$this->input->post('Jobaddress1'),
							'AddressLine2'=>$this->input->post('Jobaddress2'),
							'City'=>$this->input->post('Jobcity'),
							'State'=>$this->input->post('Jobstate'),						
							'Zip'=>$this->input->post('Jobzip'),
							'CreatedBy'=>$UserId,
							'UpdatedBy'=>$UserId
							);
								//lat long store functionality
								$zip=$this->getLnt($JobAddressData['Zip'],$JobAddressData['City'],$JobAddressData['State'],$JobAddressData['AddressLine1'],$JobAddressData['AddressLine2']);
								if(!empty($zip)){
									$JobAddressData['Lat']=$zip['lat'];
									$JobAddressData['Lng']=$zip['lng'];
								}else{
									$JobAddressData['Lat']=NULL;
									$JobAddressData['Lng']=NULL;
								}
					$JobAddress =  $this->UniversalModel->save(TABLE_ADDRESS,$JobAddressData);
				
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
								//lat long store functionality
								$zip=$this->getLnt($JobAddressData['Zip'],$JobAddressData['City'],$JobAddressData['State'],$JobAddressData['AddressLine1'],$JobAddressData['AddressLine2']);
								if(!empty($zip)){
									$JobAddressData['Lat']=$zip['lat'];
									$JobAddressData['Lng']=$zip['lng'];
								}else{
									$JobAddressData['Lat']='';
									$JobAddressData['Lng']='';
								}								
								$JobAddress =  $this->UniversalModel->save(TABLE_ADDRESS,$JobAddressData);
							}
						}		
				/* // Insert data in job table */
				$JobLabel = '';				
				if($this->input->post('JobLabel')!="" && $this->input->post('use_client_address')=="no" ) {
					$JobLabel = $this->input->post('JobLabel');
				}
								$JobData = array(	

						'JobBaseID'=>$jobbase, 
						'JobNumber'=>$this->input->post('job'),
						'JobLabel'=>$JobLabel,
						'JobAddress'=>$JobAddress,
						'ClientID'=>$this->input->post('client'),
						'JobPreset'=>$this->input->post('JobPreset'),
						//'CompanyID'=>$company->CompanyID,
						'CompanyID'=>$this->session->userdata('CompanyID'),
						/*'ManagerID'=>$this->input->post('manager'),
						'InsuranceAdjusterID'=>$this->input->post('insurance'),*/
						'ClaimNumber'=>$this->input->post('ClaimNumber'),
						'JobStatus_ID'=>$this->input->post('JobStatus_ID'),
						'ClientAddress'=>(($this->input->post('use_client_address')=='yes')?1:0)
						);
				$job =  $this->UniversalModel->save(TABLE_JOB,$JobData);
				$note = $this->input->post('note_new');
				if(!empty($note)){
					foreach($note as $key => $notes){
						$JobNote = array(	
									'Note'=>$notes, 
									'JobID '=>$job,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
				$job_note =  $this->UniversalModel->save(TABLE_JOB_NOTE,$JobNote);
				// Save Company Activity
				$activity_type = ACTIVITY_TYPE_JOB_NOTES;					
				$activity_action = 'Added';
				$activity_object =  'job notes';
				$activity_object_id =  $job_note;					
				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
				// end Save Company Activity
						$nt_last_id ++;					}			  	}
					$document = $this->input->post('move_document');
					if (!is_dir(SITE_DOCUMENT_ROOT.'assets/Jobs/'.$job.'/')) {
							mkdir(SITE_DOCUMENT_ROOT.'assets/Jobs/'.$job.'/', 0777, true);
					}
					if(!empty($document)){
					foreach($document as $key => $document){
						if(file_exists(SITE_DOCUMENT_ROOT.'assets/jobstemp/'.$document)){
							rename(SITE_DOCUMENT_ROOT.'assets/jobstemp/'.$document,SITE_DOCUMENT_ROOT.'assets/Jobs/'.$job.'/'.$document);
						$documentOriginalName = getNameInDocument($document);						
						$Filepath = 'assets/Jobs/'.$job."/".$document;
							$documentdata = array(
									'Name'=>$documentOriginalName, 
									'Filepath'=>$Filepath, 
									'DocumentTypeID '=>NULL,
									'OwnerID'=>$UserId,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);							
							$documentID =  $this->UniversalModel->save(TABLE_DOCUMENT,$documentdata);
							
							
							
						 	$documentdata = array(
									'Name'=>$documentOriginalName,
									'JobID '=>$job,
									'DocumentID '=>$documentID,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
					$job_document =  $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$documentdata);
				// Save Company Activity
				$activity_type = ACTIVITY_TYPE_ADD_DOCUMENT;					
				$activity_action = 'Added';
				$activity_object =  'job_document';
				$activity_object_id =  $job_document;					
				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
				// end Save Company Activity
				}
					}
				}			
				
				// Save Data in Job Assignment :
				  /* Sale Person*/
				  if($this->input->post('sales_person') && is_array($this->input->post('sales_person')) && count($this->input->post('sales_person')) > 0) {
					  $dataforSalesPerson = array();					 
					  foreach($this->input->post('sales_person') as $salespersonValue){
						  if($salespersonValue!=""){
							$dataforSalesPerson['JobID'] 	=  $job; 
							$dataforSalesPerson['PersonID'] =  $salespersonValue; 
							$dataforSalesPerson['RoleID'] 	= 	COMPANY_ROLE_SALEPERSON; 
							$dataforSalesPerson['PaymentSettingsID'] 	= 	$paymentsettings; 
							$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$dataforSalesPerson);
								
						  }
					  }
					  
				  }
				  
				  /* Insurance Adjustor*/
				  if($this->input->post('insurance') && is_array($this->input->post('insurance')) && count($this->input->post('insurance')) > 0) {
					  $dataforInsurancePerson = array();
					  foreach($this->input->post('insurance') as $insurancePersonValue){
						  
						  if($insurancePersonValue!=""){
								$dataforInsurancePerson['JobID'] 	=  $job; 
								$dataforInsurancePerson['PersonID'] =  $insurancePersonValue; 
								$dataforInsurancePerson['RoleID'] 	= 	COMPANY_ROLE_INSURANCEADJUSTER;
								$dataforInsurancePerson['PaymentSettingsID'] 	= 	$paymentsettings;							$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$dataforInsurancePerson);
								
						  }
					  }
					  
				  }
				  /* Manager*/
				  if($this->input->post('manager') && is_array($this->input->post('manager')) && count($this->input->post('manager')) > 0) {
					  $dataforManager = array();
					  foreach($this->input->post('manager') as $managerpersonValue){
						  
						  if($managerpersonValue!=""){
								$dataforManager['JobID'] 	=  $job; 
								$dataforManager['PersonID'] =  $managerpersonValue; 
								$dataforManager['RoleID'] 	= 	COMPANY_ROLE_MANAGER;
								$dataforManager['PaymentSettingsID'] 	= 	$paymentsettings;
								$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$dataforManager);
								
						  }
					  }
					  
				  }
				  
				
				
				//end 
				// Save Company Activity
				$activity_type = ACTIVITY_TYPE_LEAD;					
				$activity_action = 'Added';
				$activity_object =  'jobs';
				$activity_object_id =  $job;					
				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
				// end Save Company Activity

				$this->session->unset_userdata('JobClientId');  $this->session->unset_userdata('ClientId');

					$this->session->set_flashdata("message", "Job saved successfully!");

					redirect("client-management",'refresh');
				}
				if($this->input->get('client')){	
					$ClientID = $this->session->set_userdata('JobClientId',$this->input->get('client'));
				}
				 $ClientID = $this->session->userdata('JobClientId');

				$ClientInfo = $this->ClientModel->getClientsDetail('',$ClientID);			
				$ClientAddress = '';

				$this->data['ClientInfo'] = $ClientInfo; 	

				if(isset($ClientInfo[0]['AddressLine1']) &&  $ClientInfo[0]['AddressLine1']!="") {

					$ClientAddress.= $ClientInfo[0]['AddressLine1'].',';

				}

				if(isset($ClientInfo[0]['AddressLine2']) &&  $ClientInfo[0]['AddressLine2']!="") {	

					$ClientAddress.= $ClientInfo[0]['AddressLine2'].',';

				}			
				if(isset($ClientInfo[0]['City']) &&  $ClientInfo[0]['City']!="") {	

					$ClientAddress.= $ClientInfo[0]['City'].',';	

				}		

				if(isset($ClientInfo[0]['State']) &&  $ClientInfo[0]['State']!="") {

					$ClientAddress.= $ClientInfo[0]['State'].',';

				}		

				if(isset($ClientInfo[0]['Zip']) &&  $ClientInfo[0]['Zip']!="") {

					$ClientAddress.= $ClientInfo[0]['Zip'].',';	

				}

				$ClientAddress = rtrim($ClientAddress,',');	
				$this->data['ClientAddress'] = $ClientAddress;
				$this->data['Salesperson'] = $this->JobModel->getSalesperson(); 

				$this->data['manager'] = $this->JobModel->getManager();

				$this->data['InsuranceAdjustor'] = $this->JobModel->getInsuranceAdjustor();
				$this->data['JobStatus'] = $this->JobModel->getJobStatus();

               // $this->data['client'] = $this->JobModel->getClient();

				$this->data['InsuranceCompanies'] = $this->UniversalModel->getRecords(TABLE_INSURANCE_COMPANY,array('DeletedBy'=>NULL));

				$CompanyUserData = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID' => $UserId));

				$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $CompanyUserData->CompanyID));

				$PaymentSettingsID = $CompanyData->PaymentSettingsID;

				$PaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PaymentSettingsID));

				$this->data['PaymentSettingData'] =  $PaymentSettingData;
				$this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());
				$peoplecount = $this->JobModel->getPeopleCount($ClientCompanyID);
				$this->data['totalcount'] = $peoplecount;
				$this->data['user_role_id'] = $this->session->userdata('UserRoleID');
				$this->load->view('client/addjob',$this->data);
	 }
	 
	 
	 
	 /**
	* Function Name - defaultjobAdd()
	* Function Description  -   Add Job Details
	*/
	public function defaultjobAdd($ClientID = '',$JobStatus_ID = ''){

		if($ClientID!="" && $ClientID!="0" && $JobStatus_ID!="0" && $JobStatus_ID!="" ) {
				$ClientCompanyID = $this->session->userdata('CompanyID');
				$this->load->model('JobModel','JobModel');
				$this->load->model('CompanyModel','CompanyModel');
				 $autoGenerateJobNumber = $this->JobModel->autoGenerateJobNumber();
				
				$JobPresetData = $this->CompanyModel->getCompanyPreset($ClientCompanyID);
		        $UserId = $this->session->userdata('user_id');	
				$JobPreset = 	$JobPresetData[0]['Preset'];
				$JobNumber =  $autoGenerateJobNumber;				
				$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $ClientCompanyID));
				$CompanyPaymentSettingsID = $CompanyData->PaymentSettingsID;
				$DefaultJobPaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $CompanyPaymentSettingsID));
			
					$entityDataJob = array(
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
					);
				$entity = $this->UniversalModel->save(TABLE_ENTITY,$entityDataJob);
			 
				 // Insert data in paymentsettins table
				$CommissionOnProfit    =   $DefaultJobPaymentSettingData->CommissionOnProfit;
				$CommissionOnGross =  $DefaultJobPaymentSettingData->CommissionOnGross;
				$ManagementFee =   $DefaultJobPaymentSettingData->ManagementFee;
				$OverheadCosts     =   $DefaultJobPaymentSettingData->OverheadCosts;
				$DrawOnClientPayments  =  $DefaultJobPaymentSettingData->DrawOnClientPayments;
				$DrawOnContractAmount  =  $DefaultJobPaymentSettingData->DrawOnContractAmount;
					$JobPaymentSettingsData = array(
						'CommissionOnProfit'=>$CommissionOnProfit,
						'CommissionOnGross '=>$CommissionOnGross,
						'ManagementFee '=>$ManagementFee,
						'OverheadCosts '=>$OverheadCosts,
						'DrawOnClientPayments '=>$DrawOnClientPayments,
						'DrawOnContractAmount '=>$DrawOnContractAmount,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
					);
				$JobPaymentSettingsData  =  array_map('trim', $JobPaymentSettingsData);
				
				$paymentsettings =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$JobPaymentSettingsData);
				
					$JobBaseData = array(	
						'Name'=>NULL, 
						'PaymentSettingsID'=>$paymentsettings,
						'EntityID'=>$entity,
						'ContractAmount'=>'0.00',
						'CreatedBy'=>$UserId,
						'StartDate'=>date($this->config->item('sitedatedbrev')),
						'UpdatedBy'=>$UserId
					);

				$JobBaseData  =  array_map('trim', $JobBaseData);
				$jobbase =  $this->UniversalModel->save(TABLE_JOB_BASE,$JobBaseData);
				// Insert Address 
				 $JobAddress = NULL;
			    /* // Insert data in job table */
				$JobLabel = '';	
				$JobData = array(	
						'JobBaseID'=>$jobbase, 
						'JobNumber'=>$JobNumber,
						'JobLabel'=>$JobLabel,
						'JobAddress'=>$JobAddress,
						'ClientID'=>$ClientID,
						'JobPreset'=>$JobPreset,
						'CompanyID'=>$ClientCompanyID,					
						'JobStatus_ID'=>$JobStatus_ID,
						
				);
				$job =  $this->UniversalModel->save(TABLE_JOB,$JobData);
			
				// Save Company Activity
				$activity_type = ACTIVITY_TYPE_LEAD;					
				$activity_action = 'Added';
				$activity_object =  'jobs';
				$activity_object_id =  $job;					
				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
				
				redirect("edit-job/".$jobbase);
		}	
				
	 }

		 /**
		 * Function Name - edit()
		 * Function Description  -   Update client Details
		 */

      public function edit($id=''){

			$this->checkSubscriptionUser();

			   if(check_privileges('edit-client')==false){
					redirect("dashboard/nopermisson");
				}

				$UserId = $this->session->userdata('user_id');

				$this->data['clientDetails'] = $this->ClientModel->getClientsDetail('',$id);
				// pr($this->data['clientDetails']); die;
				//echo $this->data['clientDetails'][0]['CompanyID'];die;
				if($this->session->userdata('CompanyID')!= $this->data['clientDetails'][0]['CompanyID']){
					$this->session->set_flashdata("message", "You are not authorized to access this client");
					redirect("client-management");
				}
				$this->data['clientPhoneDetails'] = $this->ClientModel->getClientsPhoneDetail('',$id);

				$this->form_validation->set_rules("first_name", "First Name", "trim|required|max_length[100]");

				$this->form_validation->set_rules("last_name", "Last Name", "trim|required|max_length[100]");

				$this->form_validation->set_rules("email", "Email", "trim|max_length[100]");

				$this->form_validation->set_rules("address1", "Address1", "trim|max_length[100]");

				$this->form_validation->set_rules("address2", "Address2", "trim|max_length[100]");

				$this->form_validation->set_rules("city", "City", "trim|max_length[100]");

				$this->form_validation->set_rules("zipcode", "Zipcode", "trim|max_length[5]|numeric");

				if ($this->form_validation->run() == FALSE){ 
					
				}else{

				//echo '<pre>';print_r($_POST);die;

				// Update data in client table

					$this->data = array(

						'FirstName'=>$this->input->post('first_name'),

						'LastName'=>$this->input->post('last_name'),

						'Email'=>$this->input->post('email'),

						'Note'=>$this->input->post('note'),

						'UpdatedBy'=>$UserId

						);

					$clientupdate =  $this->UniversalModel->save(TABLE_CLIENT,$this->data,'ID',$id);

				// Update data in address table

					$this->data = array(

						'AddressLine1'=>$this->input->post('address1'), 

						'AddressLine2 '=>$this->input->post('address2'),

						'City '=>$this->input->post('city'),

						'State '=>$this->input->post('state'),

						'AddressType '=>'Mailing',

						'Zip '=>$this->input->post('zipcode'),

						'UpdatedBy'=>$UserId,

						'CreatedBy'=>$UserId,

						);
				if($this->input->post('addressID')) {

					$AddressID = $this->input->post('addressID');

					$address =  $this->UniversalModel->save('address',$this->data,'ID',$this->input->post('addressID'));

					 $this->data['ClientAddress'] = array(

							'ClientID'=>$id, 

							'AddressID '=>$AddressID,

							'CreatedBy'=>$UserId,

							'UpdatedBy'=>$UserId

							);

					$clientaddress =  $this->UniversalModel->save(TABLE_CLIENT_ADDRESS,$this->data['ClientAddress'],'ClientID',$id);				}else {	

					$address =  $this->UniversalModel->save('address',$this->data);

					$AddressID = $address;	

					$this->data['ClientAddress'] = array(

							'ClientID'=>$id,

							'AddressID '=>$AddressID,

							'CreatedBy'=>$UserId,

							'UpdatedBy'=>$UserId

							);

					$clientaddress =  $this->UniversalModel->save(TABLE_CLIENT_ADDRESS,$this->data['ClientAddress']);

				}

			    // Update data in phone number table 

			    $getClientPhoneDetail = $this->ClientModel->getClientsPhoneData('',$id);

				$phone_ids = array();

				if(!empty($getClientPhoneDetail)){

					foreach($getClientPhoneDetail as $phoneid){

						if(!empty($phoneid['PhoneNumberID'])){

							$phone_ids[]= $phoneid['PhoneNumberID'];

						}

					}

				}

				if($this->input->post('phoneid')){

					$phoneid = $phoneid = $this->input->post('phoneid');

				}else{

					$phoneid =array();

				}

				$areacode = $this->input->post('areacode');

				$areacode_new = $this->input->post('areacode_new');

				$phonenumber = $this->input->post('phonenumber');

				$phonenumber_new = $this->input->post('phonenumber_new');

				$phonetype = $this->input->post('phonetype');

				$phonetype_new = $this->input->post('phonetype_new');

				$phone_id_size = sizeof($phone_ids);

				$phoneid_size = sizeof($phoneid);

				$phone_diff = array();

				if($phone_id_size > $phoneid_size){

					$phone_diff = array_diff($phone_ids,$phoneid);

				}else{

					$phone_diff = array_diff($phoneid,$phone_ids);

				}

				// Update data in phone number table

				if(!empty($phoneid)){

					foreach($phoneid as $key => $phone_val){

						if(in_array($phone_val,$phone_ids)){

								$this->data['PhoneNumbers'] = array(

									'AreaCode '=>$areacode[$key],

									'Number'=>$phonenumber[$key],

									'PhoneType'=>$phonetype[$key],

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);

							$phoneNumberID =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data['PhoneNumbers'],'ID',$phone_val);

						}

					}

				}				if(!empty($phone_diff)){

					$phoneData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

					$phoneData['DeletedBy']= $UserId;

					foreach($phone_diff as $ph_diff){

						$this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$ph_diff);

						$this->UniversalModel->save(TABLE_CLIENT_PHONE,$phoneData,"PhoneNumberID",$ph_diff);

					}

				}

				if(!empty($phonenumber_new)){

					foreach($phonenumber_new as $key => $phone_new){

						$this->data['PhoneNumbers'] = array(

									'AreaCode '=>$areacode_new[$key],

									'Number'=>$phone_new,

									'PhoneType'=>$phonetype_new[$key],

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);

						$phoneNumberNewID =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data['PhoneNumbers']);

						// Update data in client phone table

						$this->data = array(

								'ClientID'=>$id,

								'PhoneNumberID '=>$phoneNumberNewID,

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId

								);

						$clientphone =  $this->UniversalModel->save(TABLE_CLIENT_PHONE,$this->data);

					}
				}

				   //}

				//}	

				$this->data['clientDetails'] = $this->ClientModel->getClientsDetail('',$id);
				
				// Save client In Company Activity
					$activity_type = ACTIVITY_TYPE_CLIENT_EDITED;					
					$activity_action = 'Updated';
					$activity_object =  'Client';
					$activity_object_id =  $id;					
					$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
				// end company activity data

				$this->session->set_flashdata('message','Client updated successfully'); 
				
					/*
						@Developer: Ahan
						@Method: from client.php
						@Params: queryString
						@Creation Date: 10/23/2018
						@Description: maintain previous filters.
					*/					
					$queryString = $this->input->cookie('queryString', TRUE);
					if(!empty(trim($queryString))){
						$this->load->helper('cookie');
						delete_cookie("queryString");
						redirect(str_replace('amp', '', str_replace(';', '', $queryString)), 'refresh');
					}else{
						redirect('client-management', 'refresh');
					}

				

				}

				$this->data['title'] = ' Edit Client';

				$this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());

				$this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());
				$this->load->view('client/edit',$this->data);
	 }
	/**
	* Function Name - view()
	* Function Description  -   View client Details
	*/

	public function view($id=''){				
				$UserId = $this->session->userdata('user_id');
				$this->data['clientDetails'] = $this->ClientModel->getClientsDetail('',$id);
				$this->data['clientPhoneDetails'] = $this->ClientModel->getClientsPhoneDetail('',$id);
				$this->data['title'] = ' View Client';
				
				$this->load->view('client/view',$this->data);
	}

	

	/**
	* Function Name - Client delete()
	* Function Description - Delete Client details
	*/	
	public function delete($clientid = '') {
		$this->checkSubscriptionUser();
		if($clientid == ''){
			$this->session->set_flashdata('message','Client does not exist!');
			redirect('client-management', 'refresh');
			
		}
		$this->load->model('JobModel','JobModel');
		$this->load->model('PaymentModel','PaymentModel');	
		if(check_privileges('delete-client')==false){	
		redirect("dashboard/nopermisson");	
		}	
		if($clientid ) { 	
		$clientData = array();	
					$UserId = $this->session->userdata('user_id');
					$DeletedData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
					$DeletedData['DeletedBy']= $UserId;
					$clientData = $this->ClientModel->getClientsDetail('',$clientid);
					$ClientEntityID =$clientData[0]['ClientEntityID'];					
					// delete client jobs
					$clientJobs = $this->JobModel->getJobbyClientID($clientid);	
					if(!empty($clientJobs) && count($clientJobs) >0 && is_array($clientJobs) ){						
						foreach($clientJobs as $jobrecord){							
							if($jobrecord['JobbaseID']!=""){
								$deleteJob = $this->UniversalModel->save(TABLE_JOB_BASE,$DeletedData,"ID",$jobrecord['JobbaseID']);	
							}
						}						
					}						
					// delete client payment
					$clientPayments = $this->PaymentModel->getPaymentByClientEntityID($ClientEntityID);					
					if(!empty($clientPayments) && count($clientPayments) >0 && is_array($clientPayments) ){						
						foreach($clientPayments as $paymentRecord){							
							if($paymentRecord['PaymentID']!=""){
								$deletePayment = $this->UniversalModel->save(TABLE_PAYMENT,$DeletedData,"ID",$paymentRecord['PaymentID']);	
							}
						}						
					}	
					// delete client address										$this->UniversalModel->save(TABLE_ADDRESS,$DeletedData,"ID",$clientData[0]['addressID']);

					$this->UniversalModel->save(TABLE_CLIENT_ADDRESS,$DeletedData,"ClientID",$clientid);
					$ClientPhoneData = $this->ClientModel->getPhoneDataByClientID($clientid);				
								
					// Save client In Company Activity
						$activity_type = ACTIVITY_TYPE_CLIENT_DELETED;					
						$activity_action = 'Deleted';
						$activity_object =  'Client';
						$activity_object_id =  $clientid;					
						$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
					// end company activity data
			
					// delete client phone date			
					if(!empty($ClientPhoneData) && count($ClientPhoneData) >0 && is_array($ClientPhoneData)){			
						foreach($insCompanyPhoneData as $record){
							$deletePhoneData = $this->UniversalModel->save(TABLE_PHONE_NUMBER,$DeletedData,"ID",$record['PhoneNumberID']);	
						}
						
					}
					$deleteClientPhoneData = $this->UniversalModel->save(TABLE_CLIENT_PHONE,$DeletedData,"ClientID",$clientid);
					// delete client 
					$this->UniversalModel->save(TABLE_CLIENT,$DeletedData,"ID",$clientData[0]['ClientID']);

					$this->session->set_flashdata('message','Client deleted successfully');
					redirect('client-management', 'refresh');

				}else {

					$this->session->set_flashdata('message','Client does not exist!');

					redirect('client-management', 'refresh');

			    }

	 }
	/**
	* Function Name - paramData()
	* Function Description - param data in array and convert ro string
	*/	
	public function paramData($postData = ''){
			$paramdataString = '?page=true';
			foreach($postData as $key=>$value) {
				$paramdataString.= "&".$key."=".$value;
			}

			return $paramdataString;
	}
	/**
	* Function Name - uniquename()
	* Function Description  -   Check Client Name is unique or not
	*/
	public function uniquename(){
			$this->ClientModel->isClientUnique();
	}	
	/**
	* Function Name - autocomplete()
	* Function Description  -   Show Client Name accroding request
	*/	
	public function autocomplete(){
		if($this->input->post('clientname') || $this->input->post('client_first_name') || $this->input->post('client_last_name')){

			$searchData = array();

			$data = array();

			$searchData['name'] = $this->input->post('clientname');	

			$searchData['FirstName'] = $this->input->post('client_first_name');	

			$searchData['LastName'] = $this->input->post('client_last_name');
			$clientRecords = $this->ClientModel->searchClient($searchData,0,AUTO_COMPLETE_MAX);	
			$i = 0;
			foreach($clientRecords as $record){
				$data[$i]['Name'] = htmlspecialchars_decode($record['FirstName'].' '. $record['LastName'] );
				$data[$i]['FirstName'] = htmlspecialchars_decode($record['FirstName']);
				$data[$i]['LastName'] = htmlspecialchars_decode($record['LastName'] );
				$data[$i]['ClientID'] = $record['ClientID'];

				$i++;
			}
			echo json_encode($data);
		}	
	}

	/**
	* Function Name - client_option()
	* Function Description  -   Choose User Add Client or Add Job For CLient
	*/
	public function client_option(){	
		
		if(isset($_GET["action"]) && $_GET["action"]=='addjob' && check_privileges('add-job')==false){				
		redirect("dashboard/nopermisson");
		}
		
		$this->load->model('JobModel','JobModel');
		$UserCompanyRoleList = $this->JobModel->getPersonRoleList();
		$total_rows = count($this->ClientModel->getClients('','','','',$UserCompanyRoleList));
		$this->data['client'] = $this->JobModel->getClient();
		$this->data['totalcount'] = $total_rows;
		$this->data['user_role_id'] = $this->session->userdata('UserRoleID');
		$this->load->view('client/client_option',$this->data);
	}	
		/**
	* Function Name - getLnt()
	* Function Description  -   get lat long with zip
	*/	
	function getLnt($zip,$city,$state,$add1,$add2){
		$address="";
		if(!empty($add1)){
			$address[]=$add1;
		}
		if(!empty($add2)){
			$address[]=$add2;
		}
		if(!empty($city)){
			$address[]=$city;
		}
		if(!empty($state)){
			$address[]=$state;
		}
		if(!empty($zip)){
			$address[]=$zip;
		}
		
		if(!empty($address)){
			$address=urlencode(implode(",",$address));
			$result=$this->getGoogleLocation($address);
			if(!$result){
				$result=$this->getGoogleLocation(urlencode($zip));
			}else{ return $result; }
			if(!$result){
				$result=$this->getGoogleLocation(urlencode($city.','.$state));
			}else{ return $result; }
		}else{ return false; 
		}
	}
	
	/**
	* Function Name - getGoogleLocation()
	* Function Description  -   get google location information based on url encoded string
	*/
	function getGoogleLocation($address){
		$url = "http://maps.googleapis.com/maps/api/geocode/json?address=".$address."&sensor=false";
		$result_string = file_get_contents($url);
		$result = json_decode($result_string, true);
		if(!empty($result['results'])){
			$addressInfo[]=$result['results'][0];
			if($addressInfo[0]['geometry']['location']){
				$addressLocation[]=$addressInfo[0]['geometry']['location'];
				return $addressLocation[0];
			}else{ return false; }
		}else{ return false;	
		}
	}
	
	
	/**
	* Function Name - auto_complete_phone_number()
	* Function Description  -   Auto Complete Phone Number 
	*/	
	public function auto_complete_phone_number(){
		$this->load->model('JobModel','JobModel');
	$UserCompanyRoleList = $this->JobModel->getPersonRoleList();
		if($this->input->post('phonenumber') ){
			$searchData = array();
			$data = array();
			
			$phonenumber =  explode('-',$this->input->post('phonenumber'));
			$areacode = trim($phonenumber[0], '()');;
			
			$searchData['AreaCode'] = $areacode;
			$searchNumber='';
				if($phonenumber[1]!=''){
					$searchNumber = $phonenumber[1].'-';
				}
				if($phonenumber[2]!=''){
					$searchNumber .= $phonenumber[2];
				}
			$searchData['Number'] = $searchNumber;
			$searchData['Number'] = preg_replace('/[^\d-]+/','',$searchData['Number']); 
			$phoneRecords = $this->ClientModel->client_auto_complete($searchData,$UserCompanyRoleList);
			//echo $this->db->last_query();die;
			$i = 0;
			foreach($phoneRecords as $record){
				$data[$i]['PhoneNumberID'] = htmlspecialchars_decode($record['PhoneNumberID']);
				$data[$i]['PhoneNumber'] = htmlspecialchars_decode($record['PhoneNumber']);
				$i++;				
			}	
			echo json_encode($data);
		}
	}
	
	/**
	* Function Name - auto_complete_address()
	* Function Description  -   Auto Complete Address
	*/	
	public function auto_complete_address(){
		if($this->input->post('client_address1') || $this->input->post('client_address2') || $this->input->post('client_city') ){
			$searchData = array();
			$data = array();
			$searchData['AddressLine1'] = $this->input->post('client_address1');		
			$searchData['AddressLine2'] = $this->input->post('client_address2');		
			$searchData['City'] = $this->input->post('client_city');
			$addressRecords = $this->ClientModel->client_auto_complete($searchData,0,AUTO_COMPLETE_MAX);
			$i = 0;
			foreach($addressRecords as $record){
				$data[$i]['AddressLine1'] = htmlspecialchars_decode($record['AddressLine1']);
				$data[$i]['AddressLine2'] = htmlspecialchars_decode($record['AddressLine2']);
				$data[$i]['City'] = htmlspecialchars_decode($record['City']);
				$data[$i]['AddressID'] =  htmlspecialchars_decode($record['AddressID']);
				$i++;				
			}	
			echo json_encode($data);
		}
	}
	
	
	/***************************
	 * Function Name: export_client()
     * Function Description: Get user payments listing
    **************************/
    function export_client($acc_id=''){
		/* error_reporting(E_ALL);
		ini_set('display_errors',1); */
		$postData  = $_GET;	
		$SearchPaging = $this->paramData($postData);
		$sortField = 'client.FirstName'; 
		$UserCompanyRoleList = $this->JobModel->getPersonRoleList();
		$this->data['UserCompanyRoleList'] =	$UserCompanyRoleList;
		$sortOrder = 'asc';
		$showCursor = '';
		$sortOrderEmail = 'asc';
		$sortOrderjobs = 'asc';
		$sortOrderName = 'desc';
		$sortOrderAddress = 'asc';	
		$sortOrderCity = 'asc';
		$sortOrderState = 'asc';
		$sortOrderZip = 'asc';
		$sortOrderNumber = 'asc';
		$sortOrderNotes = 'asc';
		$showCursorName = '';
		$showCursorEmail = '';
		$showCursorjobs = '';
		$showCursorAddress = '';
		$showCursorCity = '';
		$showCursorState = '';
		$showCursorZip = '';
		$showCursorNumber = '';
		$showCursorNotes = '';
			
			if(isset($postData['sortorder']) && $postData['sortorder']!="") {
					$sortOrder = $postData['sortorder'];
			}
			
			if(isset($postData['sortfield']) && $postData['sortfield']!="") {	
				if($postData['sortfield'] == 'name' ) {					
						$sortField = "CONCAT( client.FirstName,client.LastName )";
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			
								$sortOrder = 'asc';
								$sortOrderName = 'desc';
								$showCursorName = 'on';
						}else {							
								$sortOrder = 'desc';
								$sortOrderName = 'asc';	
								$showCursorName = 'on';
							
						}
				}elseif($postData['sortfield'] == 'email' ) {					
						$sortField = 'client.Email';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			
								$sortOrder = 'asc';
								$sortOrderEmail = 'desc';
								$showCursorEmail = 'on';
						}else {							
								$sortOrder = 'desc';
								$sortOrderEmail = 'asc';	
								$showCursorEmail = 'on';
							
						}
				}
				elseif($postData['sortfield'] == 'jobs' ) {					
						$sortField = 'TotalJob';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			
								$sortOrder = 'asc';
								$sortOrderjobs = 'desc';
								$showCursorjobs = 'on';
						}else {							
								$sortOrder = 'desc';
								$sortOrderjobs = 'asc';	
								$showCursorjobs = 'on';
							
						}
				}
				elseif($postData['sortfield'] == 'address' ) {		
						$sortField = 'address.AddressLine1';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			
								$sortOrder = 'asc';
								$sortOrderAddress = 'desc';
								$showCursorAddress = 'on';								
						}else {							
								$sortOrder = 'desc';
								$sortOrderAddress = 'asc';
								$showCursorAddress = 'on';
						}
				}elseif($postData['sortfield'] == 'city' ) {
					$sortField = 'address.City';
					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderCity = 'desc';
								$showCursorCity = 'on';
							}else {
								$sortOrder = 'desc';
								$sortOrderCity = 'asc';
								$showCursorCity = 'on';
							}
				}elseif($postData['sortfield'] == 'state' ) {
					    $sortField = 'address.State';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
			
								$sortOrder = 'asc';
								$sortOrderState = 'desc';
								$showCursorState = 'on';
			
						}else {
								$sortOrder = 'desc';
								$sortOrderState = 'asc';
								$showCursorState = 'on';								
						}
				}elseif($postData['sortfield'] == 'zip' ) {
						$sortField = 'address.zip';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderZip = 'desc';
								$showCursorZip = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderZip = 'asc';
								$showCursorZip = 'on';
						}
				}elseif($postData['sortfield'] == 'phone' ) {
					$sortField = 'phonenumber.Number';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderNumber = 'desc';
								$showCursorNumber = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderNumber = 'asc';
								$showCursorNumber = 'on';
						}
				}elseif($postData['sortfield'] == 'notes' ) {
				 $sortField = 'client.Note';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderNotes = 'desc';
								$showCursorNotes = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderNotes = 'asc';
								$showCursorNotes = 'on';
						}
				      }else {
					$sortField = "CONCAT( client.FirstName,client.LastName )";
			    }
			}
		$orderBy = array($sortField,$sortOrder);
		$filterText = '';
		$textSep = '';
		/* if(isset($_GET["SSstart_date"]) && isset($_GET["SSend_date"])){
		$filterText .= $_GET["SSstart_date"].' to '.$_GET["SSend_date"];
		$textSep = ' / ';
		} */
		$UserCompanyRoleList = $this->JobModel->getPersonRoleList();
		$ExpRecords = $this->ClientModel->getClients('','',$orderBy ,$_GET,$UserCompanyRoleList);
		
		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')));
		
										
		foreach ($ExpRecords as $id => $RecExp){
		
			//pr($RecExp);die();
			
			/* 
				@Developer: Ahan
				@Method: client.php
				@Params: 
				@Creation Date: 11/15/2018
				@Description: correct profit and loss report city data
			*/
			
			$paymentFormat = array(
				"Name" => $RecExp["FirstName"].' '.$RecExp["LastName"],
				"Email" => $RecExp['Email'],
				"Jobs" => $RecExp['TotalJob'].(($RecExp['TotalJob']>1)?' jobs':' job'),
				"Address" => $RecExp["AddressLine1"].' '.$RecExp["AddressLine2"],
				"City" => $RecExp['City'],
				"State" => $RecExp["State"],
				"Zip" => $RecExp["Zip"],
				"Phone #" => $RecExp["AreaCode"].' '.$RecExp["Number"],
				"Note" => $RecExp["Note"],
				
			);
			
			///pr( $paymentFormat );
			$paymentRecords[$id] = $paymentFormat;
			
	 
		   } 
		
		$array=array($paymentRecords);

	    $headerlines=$paymentRecords[0];
	    $header=array();
	    $output="";

/* foreach ($paymentRecords as $key => $dat){
   $paymentRecords[$key] = explode(",", $dat);
   unset($dat[2]);
   } */


//pr($paymentRecords); die;
		header("Content-Type:text/csv");
		/*	
			@Developer: Ahan
			@Method: client.php(controller)
			@Params: filename
			@Creation Date: 10/19/2018
			@Description: change to clients.csv
		*/
        header('Content-disposition:attachment;filename=clients.csv');
		header("Content-Type: application/octet-stream");		
		header("Content-Transfer-Encoding: binary");
		
	    foreach($headerlines as $headkey=>$headerline){
			array_push($header, $headkey);
	    }
		
		
		
	    $fp = fopen("php://output", "w");
		fputcsv ($fp, array($CompanyData->Name), ",");
		fputcsv ($fp, array("Client Report - ".$filterText), ",");
		fputcsv ($fp, array(""), ",");
		fputcsv ($fp, $header, ",");
	    foreach($paymentRecords as $payment){	
                       // $paymentRecords[$payment] = explode(",", $dat);
                        unset($payment[2]);	 
			fputcsv($fp, $payment, ","); 
		}
	    fclose($fp);
	}
	
	
	
	/**
	* Function Name - editClientAjax()
	* Function Description  -   update client info with ajax
	*/	
	function editClientAjax($id=''){
		$this->checkSubscriptionUser();
		if(check_privileges('edit-client')==false){
			echo "nopermission";die;
		}
		$UserId = $this->session->userdata('user_id');
		$this->data['clientDetails'] = $this->ClientModel->getClientsDetail('',$id);
		if($this->session->userdata('CompanyID')!= $this->data['clientDetails'][0]['CompanyID']){
			echo "You are not authorized to access this client";die;
		}
		$this->data['clientPhoneDetails'] = $this->ClientModel->getClientsPhoneDetail('',$id);
		$this->data = array(
			'FirstName'=>$this->input->post('first_name'),
			'LastName'=>$this->input->post('last_name'),
			'Email'=>$this->input->post('email'),
			'Note'=>$this->input->post('note'),
			'UpdatedBy'=>$UserId
		);
		$clientupdate =  $this->UniversalModel->save(TABLE_CLIENT,$this->data,'ID',$id);
		// Update data in address table
		$this->data = array(
			'AddressLine1'=>$this->input->post('address1'), 
			'AddressLine2 '=>$this->input->post('address2'),
			'City '=>$this->input->post('city'),
			'State '=>$this->input->post('state'),
			'AddressType '=>'Mailing',
			'Zip '=>$this->input->post('zipcode'),
			'UpdatedBy'=>$UserId,
			'CreatedBy'=>$UserId
		);
		if($this->input->post('addressID')) {
			$AddressID = $this->input->post('addressID');
			$address =  $this->UniversalModel->save('address',$this->data,'ID',$this->input->post('addressID'));
			$this->data['ClientAddress'] = array(
				'ClientID'=>$id, 
				'AddressID '=>$AddressID,
				'CreatedBy'=>$UserId,
				'UpdatedBy'=>$UserId
			);
			$clientaddress =  $this->UniversalModel->save(TABLE_CLIENT_ADDRESS,$this->data['ClientAddress'],'ClientID',$id);				
		}else {	
			$address =  $this->UniversalModel->save('address',$this->data);
			$AddressID = $address;	
			$this->data['ClientAddress'] = array(
				'ClientID'=>$id,
				'AddressID '=>$AddressID,
				'CreatedBy'=>$UserId,
				'UpdatedBy'=>$UserId
			);
			$clientaddress =  $this->UniversalModel->save(TABLE_CLIENT_ADDRESS,$this->data['ClientAddress']);
		}
		// Update data in phone number table 
		$getClientPhoneDetail = $this->ClientModel->getClientsPhoneData('',$id);
		$phone_ids = array();
		if(!empty($getClientPhoneDetail)){
			foreach($getClientPhoneDetail as $phoneid){
				if(!empty($phoneid['PhoneNumberID'])){
					$phone_ids[]= $phoneid['PhoneNumberID'];
				}
			}
		}
		if($this->input->post('phoneid')){
			$phoneid = $phoneid = $this->input->post('phoneid');
		}else{
			$phoneid =array();
		}
		$areacode = $this->input->post('areacode');
		$areacode_new = $this->input->post('areacode_new');
		$phonenumber = $this->input->post('phonenumber');
		$phonenumber_new = $this->input->post('phonenumber_new');
		$phonetype = $this->input->post('phonetype');
		$phonetype_new = $this->input->post('phonetype_new');
		$phone_id_size = sizeof($phone_ids);
		$phoneid_size = sizeof($phoneid);
		$phone_diff = array();
		if($phone_id_size > $phoneid_size){
			$phone_diff = array_diff($phone_ids,$phoneid);	
		}else{
			$phone_diff = array_diff($phoneid,$phone_ids);
		}
		
		// Update data in phone number table
		if(!empty($phoneid)){
			foreach($phoneid as $key => $phone_val){
				if(in_array($phone_val,$phone_ids)){
					$this->data['PhoneNumbers'] = array(
						'AreaCode '=>$areacode[$key],
						'Number'=>$phonenumber[$key],
						'PhoneType'=>$phonetype[$key],
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
					);
					$phoneNumberID =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data['PhoneNumbers'],'ID',$phone_val);
				}
			}
		}				
		if(!empty($phone_diff)){
			$phoneData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
			$phoneData['DeletedBy']= $UserId;
			foreach($phone_diff as $ph_diff){
				$this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$ph_diff);
				$this->UniversalModel->save(TABLE_CLIENT_PHONE,$phoneData,"PhoneNumberID",$ph_diff);
			}
		}
		if(!empty($phonenumber_new)){
			foreach($phonenumber_new as $key => $phone_new){
				$this->data['PhoneNumbers'] = array(
					'AreaCode '=>$areacode_new[$key],
					'Number'=>$phone_new,
					'PhoneType'=>$phonetype_new[$key],
					'CreatedBy'=>$UserId,
					'UpdatedBy'=>$UserId
				);
				$phoneNumberNewID =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data['PhoneNumbers']);
				
				// Update data in client phone table
				$this->data = array(
					'ClientID'=>$id,
					'PhoneNumberID '=>$phoneNumberNewID,
					'CreatedBy'=>$UserId,
					'UpdatedBy'=>$UserId
				);
				$clientphone =  $this->UniversalModel->save(TABLE_CLIENT_PHONE,$this->data);

			}
		}
		$this->data['clientDetails'] = $this->ClientModel->getClientsDetail('',$id);
		
		// Save client In Company Activity
		$activity_type = ACTIVITY_TYPE_CLIENT_EDITED;					
		$activity_action = 'Updated';
		$activity_object =  'Client';
		$activity_object_id =  $id;					
		$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
		// end company activity data
		echo "updated";die;
	}
}
/* End of file client.php */
/* Location: ./application/controllers/client.php */