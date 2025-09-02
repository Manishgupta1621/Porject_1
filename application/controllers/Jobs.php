<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Jobs extends MY_Controller {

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

			$this->load->model('JobModel','JobModel');

			$this->load->model('PeopleModel','PeopleModel');

			$this->load->model('PaymentModel','PaymentModel');

			$this->load->helper('general');

			$this->load->helper('payment');

			$this->load->helper('job');

			//do_magic();

			if(check_privileges('jobs-page')==false){

				redirect("dashboard/nopermisson");

			}

			$this->defaultCompanyPaymentSetting($this->session->userdata('CompanyID'));

		}

	

	/**

	* Function Name - index()

	* Function Description  -   Show Jobs Details (Search and Sort)

	*/

	public function index(){

		//$this->check_owner_subscription();

		$States = $this->UniversalModel->getRecords(TABLE_STATES,array());	

		$postData  = $_GET;

		$SearchPaging= $this->paramData($postData);

		$sortField = 'client.FirstName'; 

		$sortOrder = 'asc';

		$this->data['UserCompanyRoleList'] =	$this->JobModel->getPersonRoleList();

		if(isset($postData['sortorder']) && $postData['sortorder']!="") {



			$sortOrder = $postData['sortorder'];



		}

		

		if(isset($_GET['export'])){

		redirect(base_url('jobs/export_jobs/?'.$_SERVER["QUERY_STRING"]));die();

		}

		

		// Sorting Field Name 

			$sortOrderJob = 'asc';

			$sortOrderName = 'asc';

			$sortOrderAdjustor = 'asc';

			$sortOrderClaim = 'asc';

			$sortOrderCompany = 'asc';

			$sortOrderAmount = 'asc';

			$sortOrderPaid = 'asc';

			$sortOrderStatus = 'asc';

            $sortOrderClient = 'desc';

			$sortOrderManager = 'asc';

			$sortOrderSalePerson = 'asc';

			$sortOrderNote = 'asc';

			$showCursor = '';

			$showCursorName = '';

			$showCursorAmount = '';

			$showCursorPaid = '';

			$showCursorStatus = '';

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

				}

				elseif($postData['sortfield'] == 'paid' ) {

					$sortField = 'ClientPayment';

						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderPaid = 'desc';

								$showCursorPaid = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderPaid = 'asc';

								$showCursorPaid = 'on';

						}

				}

				elseif($postData['sortfield'] == 'status' ) {

					$sortField = 'job_status.Name';

						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderStatus = 'desc';

								$showCursorStatus = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderStatus = 'asc';

								$showCursorStatus = 'on';

						}

				}

				elseif($postData['sortfield'] == 'client' ) {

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

				}elseif($postData['sortfield'] == 'manager' ) {

					$sortField = 'person.FirstName';

						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderManager = 'desc';

								$showCursorManager = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderManager = 'asc';

								$showCursorManager = 'on';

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

				}elseif($postData['sortfield'] == 'adjustor' ) {

					$sortField = 'AdjustorPerson.FirstName';

						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderAdjustor = 'desc';

								$showCursorAdjustor = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderAdjustor = 'asc';

								$showCursorAdjustor = 'on';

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

        }else{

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

		$getSalesperson = $this->JobModel->getSalesperson();

		$manager = $this->JobModel->getManager();

        $client = $this->JobModel->getClient();

		$config['base_url']= base_url().'/jobs/index'.$SearchPaging; 

		$this->data['SearchPaging'] = $SearchPaging;

		$JobRecords = $this->JobModel->getJobs($offset,$config['per_page'],$orderBy ,$_GET,$this->data['UserCompanyRoleList']);	

		$config['total_rows'] = count($this->JobModel->getJobs('','','',$_GET,$this->data['UserCompanyRoleList']));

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

		$this->data['showCursorPaid'] = $showCursorPaid;

		$this->data['showCursorStatus'] = $showCursorStatus;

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

		$this->data['InsuranceAdjustor'] = $this->JobModel->getInsuranceAdjustor();

		$this->data['showCursorCompany'] = $showCursorCompany;

		$this->data['sortOrderName'] = $sortOrderName;

		$this->data['sortOrderAmount'] = $sortOrderAmount;

		$this->data['sortOrderPaid'] = $sortOrderPaid;

		$this->data['sortOrderStatus'] = $sortOrderStatus;

		$this->data['sortOrderManager'] = $sortOrderManager;

        $this->data['sortOrderClient'] = $sortOrderClient;

		$this->data['sortOrderSalePerson'] = $sortOrderSalePerson;

		$this->data['sortOrderNote'] = $sortOrderNote;

		$this->data['title'] = 'Jobs';

		$this->data['JobStatus'] = $this->JobModel->getJobStatus();

		// Display Pagination Records

		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);	

		$this->data['paging_result_start'] = $paging['paging_result_start'];

		$this->data['paging_result_end'] = $paging['paging_result_end'];

		$this->data['paging_result_total'] = $paging['paging_result_total'];

		$TotalLeads = $this->JobModel->getCountLeadJob($this->data['UserCompanyRoleList']);

		$TotalActives = $this->JobModel->getCountActiveJob($this->data['UserCompanyRoleList']);

		$Totalcappeds = $this->JobModel->getCountCappedJob($this->data['UserCompanyRoleList']);

		$this->data['jobMarkerAddress']=$this->getJobAddressMarker($JobRecords);

		$this->data['TotalLeads'] = $TotalLeads;

		$this->data['TotalActives'] = $TotalActives;

		$this->data['Totalcappeds'] = $Totalcappeds;

		

		$jobcount = $this->JobModel->getJobCount($this->session->userdata('CompanyID'));

		$this->data['totalcount'] = $jobcount;

		$this->data['user_role_id'] = $this->session->userdata('UserRoleID');

		$this->load->view('jobs/index',$this->data);

	}

	

	

	/**

	* Function Name - FindJobByClient()

	* Function Description  -   Show Jobs Details (Search and Sort)

	*/

	public function FindJobByClient(){

		//echo json_encode($data);

		$JobRecords = $this->JobModel->getJobs($offset,$config['per_page'],$orderBy ,$_POST,$this->data['UserCompanyRoleList']);

		//pr($JobRecords);

		$data = array();

		$data["action"] = 'prompt';

		$popupdata = '';

		

		if(count($JobRecords)==1 && $JobRecords[0]["JobBaseID"]!=''){

		$data["action"] = 'redirect';

		$data["jobbaseid"] = $JobRecords[0]["JobBaseID"];

		

		}elseif(count($JobRecords)>1){

		$data["action"] = 'popup';

		$data["jobbaseid"] = $JobRecords[0]["JobBaseID"];

		$this->data['JobRecords'] = $JobRecords;

		$data["jobcontent"] = $this->load->loadData('jobs/browse_jobs',$this->data);

				

		}

		//pr($data);die;

		//$this->load->viewblank('jobs/browse_jobs',$this->data);

		 echo json_encode($data);

		die();

	}



	/**

	* Function Name - FindInvoices()

	* Function Description  -   Show Invoices Details (Search and Sort)

	*/

	public function FindInvoices(){



		$jobID = $this->input->post('JobID');

		$CompanyID = $this->session->userdata('CompanyID');

		$InvoiceNumber = $this->input->post('InvoiceNumber');

		$Invoices = $this->JobModel->getInvoices($jobID,$CompanyID, $InvoiceNumber);

		$this->data['Invoices'] = $Invoices;

		$this->load->viewblank('jobs/search-invoices',$this->data);

		

	}

	

	/**

	* Function Name - index()

	* Function Description  -   Show Jobs Details (Search and Sort)

	*/

	public function getClientAutoComplete(){

		

		//$this->check_owner_subscription();

		$States = $this->UniversalModel->getRecords(TABLE_STATES,array());	

		$postData  = $_GET;

		$SearchPaging= $this->paramData($postData);

		$sortField = 'client.FirstName'; 

		$sortOrder = 'asc';

		$this->data['UserCompanyRoleList'] =	$this->JobModel->getPersonRoleList();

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

			$sortOrderPaid = 'asc';

			$sortOrderStatus = 'asc';

            $sortOrderClient = 'desc';

			$sortOrderManager = 'asc';

			$sortOrderSalePerson = 'asc';

			$sortOrderNote = 'asc';

			$showCursor = '';

			$showCursorName = '';

			$showCursorAmount = '';

			$showCursorPaid = '';

			$showCursorStatus = '';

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

				}

				elseif($postData['sortfield'] == 'paid' ) {

					$sortField = 'ClientPayment';

						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderPaid = 'desc';

								$showCursorPaid = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderPaid = 'asc';

								$showCursorPaid = 'on';

						}

				}

				elseif($postData['sortfield'] == 'status' ) {

					$sortField = 'job_status.Name';

						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderStatus = 'desc';

								$showCursorStatus = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderStatus = 'asc';

								$showCursorStatus = 'on';

						}

				}

				elseif($postData['sortfield'] == 'client' ) {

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

				}elseif($postData['sortfield'] == 'manager' ) {

					$sortField = 'person.FirstName';

						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderManager = 'desc';

								$showCursorManager = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderManager = 'asc';

								$showCursorManager = 'on';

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

				}elseif($postData['sortfield'] == 'adjustor' ) {

					$sortField = 'AdjustorPerson.FirstName';

						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderAdjustor = 'desc';

								$showCursorAdjustor = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderAdjustor = 'asc';

								$showCursorAdjustor = 'on';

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

        }else{

           $pagelimit = DEFAULT_PAGINATION_LIMIT;

        }

		$_GET = $_POST;

		if($this->input->post('job_client')!=''){

		$_GET["client_name"] = $this->input->post('job_client');

		$_GET["ByPassActive"] = 'yes';

		}

		

		if($this->input->post('clientname')!=''){

		$_GET["client_name"] = $this->input->post('clientname');

		$_GET["ByPassActive"] = 'yes';

		}

		

		$config['base_url']= base_url().'/jobs/index'.$SearchPaging; 

		$this->data['SearchPaging'] = $SearchPaging;

		$JobRecords = $this->JobModel->getJobs('','','', $_GET,$this->data['UserCompanyRoleList']);	

		

		//echo $current = $this->pagination->current_place();

		

		// Display Pagination Records

		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);	

		$this->data['paging_result_start'] = $paging['paging_result_start'];

		$this->data['paging_result_end'] = $paging['paging_result_end'];

		$this->data['paging_result_total'] = $paging['paging_result_total'];

				

		$jobcount = $this->JobModel->getJobCount($this->session->userdata('CompanyID'));

		$this->data['totalcount'] = $jobcount;

		$this->data['user_role_id'] = $this->session->userdata('UserRoleID');

		foreach($JobRecords as $record){

				$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);

				$data[$i]['FirstName'] = htmlspecialchars_decode($record['FirstName']);

				$data[$i]['LastName'] = htmlspecialchars_decode($record['LastName']);

				$data[$i]['Email'] = htmlspecialchars_decode($record['Email']);

				$data[$i]['ClientID'] =  htmlspecialchars_decode($record['ClientID']);

				

				$data[$i]['Rep_Name'] = htmlspecialchars_decode($record['SalePersonName']);

				

				$i++;				

			}	

			echo json_encode($data);

	}

	



	/**

	* Function Name - update_contract_amt()

	* Function Description - Update Contract Amount

	*/



	public function update_contract_amt(){

	

	$data = array();

	if($this->input->post('amount')<0){

	$data["error"] = 'Please enter contract amount more than 0.00';

	$data["msg"] = 'fail';

	}else{

	$jid=$this->UniversalModel->save(TABLE_JOB_BASE,array('ContractAmount'=>str_replace('$','',$this->input->post('amount'))),'ID',$this->input->post('jobbaseid'));

		if($jid){

			$data["msg"] = 'success';

		}else{

		$data["msg"] = 'fail';

		$data["error"] = 'Balance have not updated';

		}

	}

	

	echo json_encode($data);

	}

	

	/**

	* Function Name - add()

	* Function Description  -   Add Job Details

	*/



	public function add(){





		if(check_privileges('add-job')==false){				

			redirect("dashboard/nopermisson");

		}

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

			$DrawOnContractAmount=str_replace("$",'',trim($DrawOnContractAmount));

			$ManagementFee = '0.00';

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



				$this->data['Salesperson'] = $this->JobModel->getSalesperson();

				$this->data['manager'] = $this->JobModel->getManager();

				$this->data['InsuranceAdjustor'] = $this->JobModel->getInsuranceAdjustor();

				$this->data['JobStatus'] = $this->JobModel->getJobStatus();

                $this->data['client'] = $this->JobModel->getClient();

				$this->data['InsuranceCompanies'] = $this->UniversalModel->getRecords(TABLE_INSURANCE_COMPANY,array('DeletedBy'=>NULL));

				$CompanyUserData = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID' => $UserId));		

				$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $CompanyUserData->CompanyID));

				$PaymentSettingsID = $CompanyData->PaymentSettingsID;

				$PaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PaymentSettingsID));	

				$this->data['PaymentSettingData'] =  $PaymentSettingData;

				$this->load->view('jobs/add',$this->data);



	 }

	 /**

	 * Function Name - edit()

	 * Function Description  -   Update job Details

	 */

     public function edit($id='',$pageFrom = ''){	

		$this->checkSubscriptionUser();	 

			if(check_privileges('edit-job')==false){

				redirect("dashboard/nopermisson");

			}


			$ClientCompanyID = $this->session->userdata('CompanyID');

			$this->load->model('CompanyModel','CompanyModel');	

			$this->load->model('ClientModel','ClientModel');

			$this->data['JobPreset'] = $this->CompanyModel->getCompanyPreset($ClientCompanyID);

			$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $ClientCompanyID));	

		

			$this->data['PaymentSettingData'] = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $CompanyData->PaymentSettingsID));

			//pr($this->data['PaymentSettingData']);

			

			$UserId = $this->session->userdata('user_id');

			$this->data['jobDetails'] = $this->JobModel->getJob($id);

			//pr($this->data['jobDetails']);

			if($this->session->userdata('CompanyID')!= $this->data['jobDetails'][0]['CompanyID']){

				$this->session->set_flashdata("message", "You are not authorized to access this Job");

					redirect("jobs");

			}

			

			$jobID = $this->data['jobDetails'][0]['JOBID'];

			$getAssignedPerson = $this->JobModel->getAssignPersonByJobID($jobID);

			$this->data['getAssignedPerson'] = $getAssignedPerson;

			$ClientInfo = $this->ClientModel->getClientsDetail('',$this->data['jobDetails'][0]['ClientID']);

			$ClientAddress = '';

			$this->data['ClientInfo'] = $ClientInfo;

			$this->data['JobAddressData'] = $this->JobModel->getJobAddress($this->data['jobDetails'][0]['JobAddress']);

			$this->data['InsuranceCompanies'] = $this->UniversalModel->getRecords(TABLE_INSURANCE_COMPANY,array('DeletedBy'=>NULL));

			$jobIDDocument = $this->data['jobDetails'][0]['JOBID'];

			$jobIDNotes = $this->data['jobDetails'][0]['JOBID'];

			//$this->form_validation->set_rules("job", "Job", "trim|required|max_length[100]|xss_clean");

             //$this->form_validation->set_rules("client", "Client", "trim|required|xss_clean");

			$this->form_validation->set_rules("contract_amt", "Contract Amount", "trim|required");

			$this->form_validation->set_rules("CommissionOnProfit", "Commission on profit", "trim|required");

				$this->form_validation->set_rules("CommissionOnGross", "Commission on gross", "trim|required");

				//$this->form_validation->set_rules("ManagementFee", "Management fee", "trim|required|xss_clean");

				$this->form_validation->set_rules("OverheadCosts", "Overhead costs", "trim|required");

				$this->form_validation->set_rules("DrawOnClientPayments", "Draw on client payement", "trim|required");

				$this->form_validation->set_rules("DrawOnContractAmount", "Draw on contract amount", "trim|required");

				if ($this->form_validation->run() == FALSE) {

				}else{

					

					$JobAddress = NUll;

					$JobLabel = '';

					// Insert Address 

					

					if($this->input->post('use_client_address')=='no'){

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

									

									//lat long store functionality

									$zip=$this->getLnt($JobAddressData['Zip'],$JobAddressData['City'],$JobAddressData['State'],$JobAddressData['AddressLine1'],$JobAddressData['AddressLine2']);

									if(!empty($zip)){

										$JobAddressData['Lat']=$zip['lat'];

										$JobAddressData['Lng']=$zip['lng'];

									}else{

										$JobAddressData['Lat']='0';

										$JobAddressData['Lng']='0';

									}

									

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

									//lat long store functionality

									$zip=$this->getLnt($JobAddressData['Zip'],$JobAddressData['City'],$JobAddressData['State'],$JobAddressData['AddressLine1'],$JobAddressData['AddressLine2']);

									if(!empty($zip)){

										$JobAddressData['Lat']=$zip['lat'];

										$JobAddressData['Lng']=$zip['lng'];

									}else{

										$JobAddressData['Lat']='0';

										$JobAddressData['Lng']='0';

									}								

									$JobAddress =  $this->UniversalModel->save(TABLE_ADDRESS,$JobAddressData);

								}

								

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

				$DrawOnContractAmount=str_replace("$",'',trim($DrawOnContractAmount));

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

				

				

						$job_payment_setting_data = array(	

						'CommissionOnProfit'=>$CommissionOnProfit, 

						'CommissionOnGross '=>$CommissionOnGross,

						'ManagementFee '=>$ManagementFee,

						'OverheadCosts '=>$OverheadCosts,

						'DrawOnClientPayments '=>$DrawOnClientPayments,

						'DrawOnContractAmount '=>$DrawOnContractAmount,

						'FlatCommOnProfit'=>trim($FlatCommOnProfit), 

						'FlatCommOnGross'=>trim($FlatCommOnGross),

						'FlatDrawOnContractAmount'=>trim($FlatDrawOnContractAmount),

						'FlatOverheadCosts'=>trim($FlatOverheadCosts),

						'FlatDrawOnClientPayments'=>trim($FlatDrawOnClientPayments),

						'UpdatedBy'=>$UserId

						);

						//pr($job_payment_setting_data);die;

				$job_payment_setting_data  =  array_map('trim', $job_payment_setting_data);

				$paymentsettings =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$job_payment_setting_data,'ID',$this->input->post('paymentsetting_id'));

				// Update data in jobbase table

				$contract_amt    =   str_replace(array("$",","),array('',''),trim($this->input->post('contract_amt')));

				$fixed_lead_cost =   str_replace(array("$",","),array('',''),trim($this->input->post('fixed_lead_cost')));

				$gross_lead_cost =   str_replace(array("$",","),array('',''),trim($this->input->post('gross_lead_cost')));

				$permit_cost     =   str_replace(array("$",","),array('',''),trim($this->input->post('permit_cost')));

				/*

					@Developer: Ahan

					@Method: from jobs.php

					@Params: StartDate, databasedatejs

					@Creation Date: 10/23/2018

					@Description: change dateformat according to database.

				*/

				$this->data = array(	

						'Name'=>$this->input->post('name'), 

						'ContractAmount'=>$contract_amt,

						'UpdatedBy'=>$UserId,						

						'StartDate'=>date($this->config->item('databasedatejs'), strtotime($this->input->post('start_date')))

						);

						if($this->input->post('JobStatus_ID')=='8'){

							$this->data['CappedDate']=date($this->config->item('sitedatedbrev'),strtotime($this->input->post('capped_date')));

						}

				$jobbase =  $this->UniversalModel->save(TABLE_JOB_BASE,$this->data,'ID',$id);

			    // Update data in job table

				$jobbaseData = array(							

						'JobLabel'=>$JobLabel,

						'JobAddress'=>$JobAddress,

						'JobPreset'=>$this->input->post('JobPreset'),

						//'ClientID'=>$this->input->post('client'),

						'ClaimNumber'=>$this->input->post('ClaimNumber'),

						'JobStatus_ID'=>$this->input->post('JobStatus_ID'),

						'ClientAddress'=>(($this->input->post('use_client_address')=='yes')?1:0)

						);

				$job =  $this->UniversalModel->save(TABLE_JOB,$jobbaseData,'JobBaseID',$id);

				 // echo $this->db->last_query();die;				  

				 $noteData = $this->JobModel->getNotesDetails('',$id);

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

							// Save Company Activity

							$activity_type = ACTIVITY_TYPE_JOB_NOTES;					

							$activity_action = 'Deleted';

							$activity_object =  'job notes';

							$activity_object_id =  $note_widget;					

							$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

							// end Save Company Activity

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

							// Save Company Activity

							$activity_type = ACTIVITY_TYPE_JOB_NOTES;					

							$activity_action = 'Added';

							$activity_object =  'job notes';

							$activity_object_id =  $jobNewID;					

							$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

							// end Save Company Activity

					}

				}

				// Delete DocumentDetails

				 $delete_doc = $this->input->post('delete_doc');

				if(!empty($delete_doc)){ 

					foreach($delete_doc as $key => $doc){

						if($doc!=""){

							$docDetail = $this->JobModel->getDocumentById($doc);

							if($docDetail['ID']!=""){

								$documentdata = array(

									'DeletedBy'=>$UserId,

									'DeletedAt'=>date($this->config->item('sitedatedbtimerev'))

									);

								$job_document =  $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$documentdata,'ID',$docDetail['ID']);

								// Save Company Activity

							$activity_type = ACTIVITY_TYPE_DELETE_DOCUMENT;					

							$activity_action = 'Deleted';

							$activity_object =  'job_document';

							$activity_object_id = $docDetail['ID'];					

							$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

							// end Save Company Activity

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

						$documentOriginalName = getNameInDocument($document);

						

						$Filepath = 'assets/Jobs/'.$jobIDDocument."/".$document;

							$documentdata = array(

									'Name'=>$documentOriginalName, 

									'Filepath'=>$Filepath, 

									'DocumentTypeID '=>NULL,

									'OwnerID'=>$UserId,

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);							

							$documentID =  $this->UniversalModel->save(TABLE_DOCUMENT,$documentdata);

						

						 	$jobdocumentdata = array(

									'Name'=>$documentOriginalName, 

									'JobID '=>$jobIDDocument,

									'DocumentID '=>$documentID,

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);							

							$job_document =  $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$jobdocumentdata);

							// Save Company Activity

							$activity_type = ACTIVITY_TYPE_ADD_DOCUMENT;					

							$activity_action = 'Added';

							$activity_object =  'job_document';

							$activity_object_id = $job_document;

							$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

							// end Save Company Activity

						}

					}

				}

				  // end  Docoment Start

				$this->data['jobDetails'] = $this->JobModel->getUserJobs('',$id);

				$this->JobModel->DeleteAssignPersonByJobID($jobID);	

					// Save Data in Job Assignment :

				  /* Sale Person*/

				  if($this->input->post('sales_person') && is_array($this->input->post('sales_person')) && count($this->input->post('sales_person')) > 0) {

					  $dataforSalesPerson = array();

					  $sales_person_input = array_unique($this->input->post('sales_person'));

					  foreach($sales_person_input as $salespersonValue){

						if($salespersonValue=='unassigned'){

							if($jobID!="") {

									$this->db->delete(TABLE_JOB_ASSIGNMENT, array('JobID' => $jobID,'RoleID'=>COMPANY_ROLE_SALEPERSON)); 

							}

						

						}else {	



						  if($salespersonValue!=""){

								$dataforSalesPerson['JobID'] 	=  $jobID; 

								$dataforSalesPerson['PersonID'] =  $salespersonValue; 

								$dataforSalesPerson['RoleID'] 	= 	COMPANY_ROLE_SALEPERSON; 

								$dataforSalesPerson['PaymentSettingsID	'] 	= 	$this->input->post('paymentsetting_id'); 

								$dataforSalesPerson['AddCommission'] 	= 'default'; 

								$this->db->query("SET FOREIGN_KEY_CHECKS=0");

								

								$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$dataforSalesPerson);

								$this->db->query("SET FOREIGN_KEY_CHECKS=0");

						  }

						 } 

					  }

				  }

				  /* Insurance Adjustor*/

				  if($this->input->post('insurance') && is_array($this->input->post('insurance')) && count($this->input->post('insurance')) > 0) {

					  $dataforInsurancePerson = array();

					    $insurance_person_input = array_unique($this->input->post('insurance'));

					  foreach($insurance_person_input as $insurancePersonValue){

						  

						  if($insurancePersonValue=='unassigned'){

							if($jobID!="") {

									$this->db->delete(TABLE_JOB_ASSIGNMENT, array('JobID' => $jobID,'RoleID'=>COMPANY_ROLE_INSURANCEADJUSTER)); 

							}

						

						}else {	

						  if($insurancePersonValue!=""){

								$dataforInsurancePerson['JobID'] 	=  $jobID; 

								$dataforInsurancePerson['PersonID'] =  $insurancePersonValue; 

								$dataforInsurancePerson['RoleID'] 	= 	COMPANY_ROLE_INSURANCEADJUSTER;

								$dataforInsurancePerson['PaymentSettingsID	'] 	= 	$this->input->post('paymentsetting_id');

								$dataforInsurancePerson['AddCommission'] 	= 'default'; 

								$this->db->query("SET FOREIGN_KEY_CHECKS=0");

								$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$dataforInsurancePerson);

								$this->db->query("SET FOREIGN_KEY_CHECKS=1");

						  }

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

								$dataforManager['PaymentSettingsID	'] 	= 	$this->input->post('paymentsetting_id');

								$dataforManager['AddCommission'] 	= 'default';

								$this->db->query("SET FOREIGN_KEY_CHECKS=0");

								$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$dataforManager);

								$this->db->query("SET FOREIGN_KEY_CHECKS=0");

						  }

					  }

				  }

				// Save Company Activity

						$activity_type = ACTIVITY_TYPE_JOB_EDIT;					

						$activity_action = 'Updated';

						$activity_object =  'job';

						$activity_object_id =  $jobID;					

						$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

				// end Save Company Activity

				

				$this->session->set_flashdata('message','Job updated successfully');



				if($pageFrom!="") {

					redirect('view-job/'.$id, 'refresh');

				}else {

					

					/*

						@Developer: Ahan

						@Method: from jobs.php

						@Params: queryString

						@Creation Date: 10/23/2018

						@Description: maintain previous filters.

					*/					

					$queryString = $this->input->cookie('queryString', TRUE);

					if($queryString){

						$this->load->helper('cookie');

						delete_cookie("queryString");

						redirect(str_replace(';', '', $queryString), 'refresh');

					}else{

						redirect('jobs', 'refresh');

					}					

				}

			}	

				

				$this->data['pageFrom'] =$pageFrom;

				$this->data['title'] = 'Edit Job';

                $this->data['client'] = $this->JobModel->getClient();

				$this->data['Salesperson'] = $this->JobModel->getSalesperson();

				$this->data['manager'] = $this->JobModel->getManager();

				$this->data['InsuranceAdjustor'] = $this->JobModel->getInsuranceAdjustor();

				$this->data['notesDetails'] = $this->JobModel->getNotesDetails('',$jobIDNotes);

				$this->data['DocumentDetails'] = $this->JobModel->getDocuments($jobIDDocument);

				$CustomerData = $this->UniversalModel->getRecord(TABLE_CUSTOMER,array('ID' => getDefaultCustomerId()));		

				$DefaultPaymentSettingsID = $CustomerData->PaymentSettingsID;

				$DefaultPaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $DefaultPaymentSettingsID));	

				$this->data['JobStatus'] = $this->JobModel->getJobStatus();

				$this->data['DefaultPaymentSettingData'] =  $DefaultPaymentSettingData;

				$this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());

				$peoplecount = $this->JobModel->getPeopleCount($ClientCompanyID);

				$this->data['totalcount'] = $peoplecount;

				$this->data['user_role_id'] = $this->session->userdata('UserRoleID');

				//echo "Yhaaaaaaa"; die; //test
				// echo SITE_THEME; die();

				$this->load->view('jobs/edit',$this->data);

		}

		 /**

		 * Function Name - clientJobList()

		 * Function Description  -   Client Job List

		 */		

		public function clientJobList(){

			$ClientID = $this->input->post('clientID');

			$ClientJobs  = $this->JobModel->getjobsByClientID('',$ClientID);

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

			$SalesPersonListJob  = $this->JobModel->getJobSalesPersonList($jobID);

			//echo $this->db->last_query();die;

			$data['SalesPersonListJob'] = $SalesPersonListJob;

			$this->load->viewblank('jobs/sales-person-list-job',$data);

		}		



		/**

		 * Function Name - paymentlist()

		 * Function Description  -   Job Payment List

		 */		

		public function paymentlist(){

			$JobBaseEntityID = $this->input->post('JobBaseEntityID');

			$JobNumber = $this->input->post('JobNumber');

			$JobPreset = $this->input->post('JobPreset');

			$JobBaseId = $this->input->post('JobBaseId');

			$listpaymentJob  = $this->JobModel->jobPaymentList($JobBaseEntityID);

		

			$listpaymentJobByRole = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_CLIENT] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_VENDOR] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_SUBCONTRACTOR] = array();

		//	$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_MISCELLAENOUS] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_SALESPERSON] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_MANAGER] = array();

			

			

				if(isset($listpaymentJob) && count($listpaymentJob)>0 && is_array($listpaymentJob)){

					foreach($listpaymentJob as $payments) {

						$RoleType = $payments['EntityType'];

						if($payments['PeopleName']!=null){

							$FromToName = $record['PeopleName'];	

						}elseif($payments['VendorName']!=null){

							$FromToName = $record['VendorName'];

						}elseif($payments['ClientName']!=null){

							$FromToName = $record['ClientName'];

						}elseif($payments['miscellaneousName']!=null){

							$FromToName = $record['miscellaneousName'];

						}else{

							$FromToName = '';

						}

						$payments['FromToName']= $FromToName;

						if($RoleType==PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR){

							$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_SUBCONTRACTOR][] = $payments;

						}else {

							$listpaymentJobByRole[$RoleType][] = $payments;

						}

					}

				}

				

				//pr($listpaymentJobByRole);die;

			//echo $this->db->last_query();die;

			$data['listpaymentJob'] = $listpaymentJob;

			$data['listpaymentJobByRole'] = $listpaymentJobByRole;

			$data['JobPreset'] = $JobPreset;

			$data['JobBaseEntityID'] = $JobBaseEntityID;

			$data['JobNumber'] = $JobNumber;

			$data['JobBaseID'] = $JobBaseId;

			

			//pr($data["listpaymentJobByRole"]);

			

			$totpayment = 0;

			foreach($data["listpaymentJobByRole"] as $totrec){

			$totpayment += count($totrec);

			}

			if($totpayment==0){

			echo 'deletejob';

			}else{

			$this->load->viewblank('jobs/job-payment-list',$data);

			}

		}







		public function delete_payment(){

		

			$UserId = $this->session->userdata('user_id');

			$this->load->model('PaymentModel','PaymentModel');

			$payment_id = $this->input->post('payment_id');

			$JobBaseEntityID =  $this->input->post('job_base_entity_id');

			

			/* $paymentData['DeletedAt'] = date("m-d-Y");	

			$paymentData['DeletedBy'] = $UserId;

			if($payment_id!="" && $payment_id!="0" ){

				$payment_id = $this->UniversalModel->save(TABLE_PAYMENT,$paymentData,'ID',$payment_id);

			} */

			

			$paydata = $this->UniversalModel->getRecord(TABLE_PAYMENT,array('ID' => $payment_id)); 

			//print_r($paydata->Amount);die();

				

			$splitdatadata = $this->UniversalModel->getRecord(TABLE_PAYMENT,array('EntityType' => 'ExpTotal', 'ExpenseParentID'=>$paydata->ExpenseParentID)); 

			//print_r($splitdatadata);die();

			

			$where = array('ID'=>$payment_id);

			$this->db->where($where);

			$res = $this->db->delete(TABLE_PAYMENT);

			

			if(isset($paydata->ParentID) && $paydata->ParentID!='' && $paydata->ParentID>0){

			$where = array('ParentID'=>$paydata->ParentID);

			$this->db->where($where);

			$res = $this->db->delete(TABLE_PAYMENT);

			}

			

			if(isset($splitdatadata) && $splitdatadata!=''){

			

			$where = array('ExpenseParentID'=>$paydata->ExpenseParentID);

			$this->db->where($where);

			$res = $this->db->delete(TABLE_PAYMENT);

			

			}

			

			

			

			

			

			

			

			$listpaymentJob  = $this->JobModel->jobPaymentList($JobBaseEntityID);

		

			$listpaymentJobByRole = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_CLIENT] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_VENDOR] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_SUBCONTRACTOR] = array();

		//	$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_MISCELLAENOUS] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_SALESPERSON] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_MANAGER] = array();

			

			

				if(isset($listpaymentJob) && count($listpaymentJob)>0 && is_array($listpaymentJob)){

					foreach($listpaymentJob as $payments) {

						$RoleType = $payments['EntityType'];

						if($payments['PeopleName']!=null){

							$FromToName = $record['PeopleName'];	

						}elseif($payments['VendorName']!=null){

							$FromToName = $record['VendorName'];

						}elseif($payments['ClientName']!=null){

							$FromToName = $record['ClientName'];

						}elseif($payments['miscellaneousName']!=null){

							$FromToName = $record['miscellaneousName'];

						}else{

							$FromToName = '';

						}

						$payments['FromToName']= $FromToName;

						if($RoleType==PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR){

							$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_SUBCONTRACTOR][] = $payments;

						}else {

							$listpaymentJobByRole[$RoleType][] = $payments;

						}

					}

				}

				

				//pr($listpaymentJobByRole);die;

			//echo $this->db->last_query();die;

			$data['listpaymentJob'] = $listpaymentJob;

			$data['listpaymentJobByRole'] = $listpaymentJobByRole;

			$data['JobPreset'] = $JobPreset;

			$data['JobNumber'] = $JobNumber;

			$data['JobBaseID'] = $JobBaseId;

			$data['JobBaseEntityID'] = $JobBaseEntityID;

			$this->load->viewblank('jobs/job-payment-list-ajax',$data);



	}

	

	/**



	 * Function Name - delete_invoice()



	 * Function Description  -   Delete invoice as per id or parent id



	 */		

	public function delete_invoice($invoiceid = ''){

		

			$UserId = $this->session->userdata('user_id');

			$this->load->model('PaymentModel','PaymentModel');

			$payment_id = $this->input->post('payment_id');

			$JobBaseEntityID =  $this->input->post('job_base_entity_id');

			

			$resultArr = $this->UniversalModel->getRecords(TABLE_INVOICE,array('ID'=>$invoiceid));

			//print_r($resultArr);die();

			$postData['invoice_id'] = $invoiceID;

			$InvoiceParentID = $resultArr[0]["InvoiceParentID"];

			

			$where = array('ID'=>$invoiceid);

			$this->db->where($where);

			$res = $this->db->delete(TABLE_INVOICE);

			

			if(isset($InvoiceParentID) && $InvoiceParentID!='' && $InvoiceParentID>0){

			$where = array('InvoiceParentID'=>$InvoiceParentID);

			$this->db->where($where);

			$res = $this->db->delete(TABLE_INVOICE);

			}

			



	}

	

	

	

	public function checksplitDeposit(){

		$JobBaseID = $this->input->post('JobBaseID');

		$entity_type = $this->input->post('entity_type');

		$JobBaseEntityID =  $this->input->post('job_base_entity_id');

		

		$numbersplit = $this->PaymentModel->checkSplitDepositInModule($JobBaseEntityID, $entity_type);

		

		if($numbersplit==0){

		echo 'confirm';

		}else{

		echo 'You can not delete due to split check or deposit payment please delete one by one';

		}

		die();

	}



		public function deleteJobPaymentByRole(){

			$UserId = $this->session->userdata('user_id');

			$this->load->model('PaymentModel','PaymentModel');

			$JobBaseID = $this->input->post('JobBaseID');

				$entity_type = $this->input->post('entity_type');

			$JobBaseEntityID =  $this->input->post('job_base_entity_id');

			$paymentData['DeletedAt'] = date($this->config->item('sitedatedbrev'));	

			$paymentData['DeletedBy'] = $UserId;

			

			if($JobBaseEntityID!="" && $JobBaseEntityID!="0" && $entity_type!="" && $entity_type!="0"  ){

				$this->PaymentModel->deletePaymentByRoleID($JobBaseEntityID,$entity_type,$paymentData);

			}

			

			$listpaymentJob  = $this->JobModel->jobPaymentList($JobBaseEntityID);

		

			$listpaymentJobByRole = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_CLIENT] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_VENDOR] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_SUBCONTRACTOR] = array();

		//	$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_MISCELLAENOUS] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_SALESPERSON] = array();

			$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_MANAGER] = array();

			

			

				if(isset($listpaymentJob) && count($listpaymentJob)>0 && is_array($listpaymentJob)){

					foreach($listpaymentJob as $payments) {

						$RoleType = $payments['EntityType'];

						if($payments['PeopleName']!=null){

							$FromToName = $record['PeopleName'];	

						}elseif($payments['VendorName']!=null){

							$FromToName = $record['VendorName'];

						}elseif($payments['ClientName']!=null){

							$FromToName = $record['ClientName'];

						}elseif($payments['miscellaneousName']!=null){

							$FromToName = $record['miscellaneousName'];

						}else{

							$FromToName = '';

						}

						$payments['FromToName']= $FromToName;

						if($RoleType==PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR){

							$listpaymentJobByRole[PAYMENT_ENTITY_TYPE_SUBCONTRACTOR][] = $payments;

						}else {

							$listpaymentJobByRole[$RoleType][] = $payments;

						}

					}

				}

				

				//pr($listpaymentJobByRole);die;

			//echo $this->db->last_query();die;

			$data['listpaymentJob'] = $listpaymentJob;

			$data['listpaymentJobByRole'] = $listpaymentJobByRole;

			$data['JobPreset'] = $JobPreset;

			$data['JobNumber'] = $JobNumber;

			$data['JobBaseID'] = $JobBaseID;

			$data['JobBaseEntityID'] = $JobBaseEntityID;

			$this->load->viewblank('jobs/job-payment-list-ajax',$data);



	}	



		 /**



		 * Function Name - AddClientPayment()



		 * Function Description  -   Add Client payment



		 */		



		public function AddClientPayment(){



			



			$ClientID = $this->input->post('clientID');



			$ClientJobs  = $this->JobModel->getClientJobs('',$ClientID);



			//echo $this->db->last_query();die;



			$this->data['JobRecords'] = $ClientJobs;



			$this->load->viewblank('jobs/payments/addclientpayment',$this->data);



		}	

	/**

		* Function Name - getremainingpayment()

		* Function Description  -   Get remaining balance of job

		*/

	public function getremainingpayment($id, $type){

	$JobRecord = $this->JobModel->getJob($id);

	

	switch($type){

	case 'client':

	$Payment = $this->JobModel->getClientPayment($JobRecord[0]['EntityID']);

	break;

	case 'vendor':

	$Payment = $this->JobModel->getVendorPayment($JobRecord[0]['EntityID']);

	break;

	case 'miscellaneous':

	$Payment = $this->JobModel->getMiscellaneousPayment($JobRecord[0]['EntityID']);

	break;

	case 'subcontractor':

	$Payment = $this->JobModel->getSubContractorPayment($JobRecord[0]['EntityID']);

	break;

	case 'manager':

	$Payment = $this->JobModel->getManagerPayment($JobRecord[0]['EntityID']);

	break;

	case 'salesrep':

	$Payment = $this->JobModel->getSalesRepPayment($JobRecord[0]['EntityID']);

	break;

	case 'insuranceadjustor':

	$Payment = $this->JobModel->getSalesRepPayment($JobRecord[0]['EntityID']);

	break;

	default :

	$Payment = array();

	break;

	

	}

	

		if(isset($Payment) && $Payment!="") {

		  foreach($Payment as $record) { 

			if($record["TransactionTypeId"]==10){

			$ClientPaymentTotal-=$record['Amount'];

			}else{

			$ClientPaymentTotal+=$record['Amount'];

			}

			

			

		  }

		}

		

		

		

		$amount = str_replace('$','',$_POST["amount"]);

		$amount = $amount-$_POST["exiting_balance"];

		if($ClientPaymentTotal<$amount){

			echo $ClientPaymentTotal;

		}else{

			echo '0';

		}

	

	die();

	

	}

	

	

	public function updateJobHours( ){

	

	$table = $this->input->post('table');

	$id = $this->input->post('id');

	$val = $this->input->post('val');

	

	$jobhourData = array('JobHours'=> $val);

	$this->UniversalModel->save($table, $jobhourData, "EntityID", $id );

	

	

	}



		/**

		* Function Name - viewjob()

		* Function Description  -   View Job

		*/



 



public function viewjob($id=''){	

    

	 

	if(check_privileges('view-job-page')==false){

		redirect("dashboard/nopermisson");

	}

		

	$JobRecord = $this->JobModel->getJob($id);

	if($this->session->userdata('CompanyID')!= $JobRecord[0]['CompanyID']){

		$this->session->set_flashdata("message", "You are not authorized to access this Job");

		redirect("jobs");

	}

	

	$commissionType=($this->input->get('cType')=='Estimate')?'Estimate':'Actual';

	$jobID = $JobRecord[0]['JobID'];

	$getAssignedPerson = $this->JobModel->getAssignPersonByJobID($jobID);

	$this->data['getAssignedPerson'] = $getAssignedPerson;

	$ClientPayment = $this->JobModel->getClientPayment($JobRecord[0]['EntityID']);

	$VendorPayment = $this->JobModel->getVendorPayment($JobRecord[0]['EntityID']);

	$MiscellaneousPayment = $this->JobModel->getMiscellaneousPayment($JobRecord[0]['EntityID']);

	$SubContractorPayment = $this->JobModel->getSubContractorPayment($JobRecord[0]['EntityID']);

	$ManagerPayment = $this->JobModel->getManagerPayment($JobRecord[0]['EntityID']);

	$SalesRepPayment = $this->JobModel->getSalesRepPayment($JobRecord[0]['EntityID']);

	$InsuranceAdjustorPayment = $this->JobModel->getInsuranceAdjustorPayment($JobRecord[0]['EntityID']);

	$Documents = $this->JobModel->getDocuments($jobID);
  
	$Invoices = $this->JobModel->getInvoices($jobID,$JobRecord[0]['CompanyID']);

	$Estimants = $this->JobModel->getEstimants($jobID,$JobRecord[0]['CompanyID']);

	// echo "<pre>";

	// print_r($Invoices);

	// die;	

	$Notes = $this->JobModel->getNotesDetails('',$jobID);

	$JobUserList = $this->JobModel->getJobUserList($JobRecord[0]['CompanyID']);

	$ClientJobs  = $this->JobModel->getClientJobs('',$JobRecord[0]['ClientID']);

	$countClientJob = count($ClientJobs);

	$this->data['ClientPayment'] = $ClientPayment;

	$this->data['VendorPayment'] = $VendorPayment;

	$this->data['MiscellaneousPayment'] = $MiscellaneousPayment;

	$this->data['SubContractorPayment'] = $SubContractorPayment;

	$this->data['ManagerPayment'] = $ManagerPayment;

	$this->data['SalesRepPayment'] = $SalesRepPayment;

	$this->data['InsuranceAdjustorPayment'] = $InsuranceAdjustorPayment;

	$this->data['Documents'] = $Documents;

	$this->data['Invoices'] = $Invoices;

	$this->data['Estimants'] = $Estimants;

	$this->data['Notes'] = $Notes;

	$this->data['JobStatus'] = $this->JobModel->getJobStatus();

	$this->data['JobRecord'] =  $JobRecord;

	$this->data['JobUserList'] =  $JobUserList;

	if($countClientJob == '1') {				

		$countClientJob.=' Job';			

	}else  {				

		$countClientJob.=' Jobs';		

	}

	$this->data['countClientJob'] =  $countClientJob;

	/********************************************Comission section start****************/

	$this->data['SubTotalJobExpenses'] = getSubTotalJobExpenses($JobRecord,$commissionType);

	$this->data['SubTotalJobExpensesPercentage'] = getSubTotalJobExpensesPercentage($JobRecord,$commissionType);

	$this->data['VendorTotalPayment'] = getVendorPayment($JobRecord);

	$this->data['MaterialPercentage'] = getMaterialPercentage($JobRecord,$commissionType);

	$this->data['LaborPercentage'] = getLaborPercentage($JobRecord,$commissionType);

	$this->data['SubContractorTotalPayment'] = getsubcontractorPayment($JobRecord);

	$this->data['TotalJobExpenses'] = getTotalJobExpenses($JobRecord,$commissionType);

	$this->data['TotalJobExpensesPercentage'] = getTotalJobExpensesPercentage($JobRecord,$commissionType);

	$this->data['GrossJobProfitPercentage'] = $GrossJobProfitPercentage;

	$this->data['ManagementCommissionPercentage'] = getManagementCommissionPercentage($JobRecord,$commissionType);

	$this->data['TotalRepCommissionPercentage'] = $TotalRepCommissionPercentage;

	$this->data['AvailableDrawAmountnPercentage'] = $AvailableDrawAmountnPercentage;

	$this->data['CommissionBalanceDueRepPercentage'] = $CommissionBalanceDueRepPercentage;

	$this->data['SalespersonTotalPayment'] = getSalesRepPayment($JobRecord);

	$this->data['ManagerTotalPayment'] = getManagerPayment($JobRecord);

	$this->data['MiscellaneousPaymentTotal'] = getMiscellaneousPayment($JobRecord);

	$this->data['MiscellaneousPaymentPercentage'] = getMiscellaneousPaymentPercentage($JobRecord,$commissionType);

	$this->data['InsuranceAdjustorTotalPayment'] = getInsuranceAdjustorPayment($JobRecord);

	$this->data['ClientTotalPayment'] = getClientPayment($JobRecord,$commissionType);

	$this->data['officeCost'] = getOfficeCost($JobRecord,$commissionType);

	$this->data['officeCostPercentage'] = getOfficeCostPercentage($JobRecord,$commissionType);

	$this->data['ContractBalance'] = getContractBalance($JobRecord,$commissionType);

	$this->data['Collected'] = getClientPaymentPercentage($JobRecord,$commissionType);

	$this->data['GrossJobProfit'] = getGrossJobProfit($JobRecord,$commissionType);

	$this->data['GrossJobProfitPercentage'] = getGrossJobProfitPercentage($JobRecord,$commissionType);

	$this->data['CompanyOverhead'] = getCompanyOverhead($JobRecord,$commissionType);

	$this->data['CompanyOverheadPercentage'] = getCompanyOverheadPercentage($JobRecord,$commissionType);

	$this->data['TotalJobCommissions'] = getSalesRepPayment($JobRecord);

	$this->data['TotalCommissionPercentage'] = getTotalJobCommissionPercentage($JobRecord,$commissionType);

	$this->data['CompanyShareProfit'] = getCompanyShareProfit($JobRecord,$commissionType);

	$this->data['CompanyShareProfitPercentage'] = getCompanyShareProfitPercentage($JobRecord,$commissionType);

	$this->data['TotalCompanyJobProfit'] = getTotalCompanyJobProfit($JobRecord,$commissionType);

	$this->data['TotalCompanyJobProfitPercentage'] = getTotalCompanyJobProfitPercentage($JobRecord,$commissionType);

	$this->data['TotalRepCommission'] = getTotalRepCommission($JobRecord,$commissionType);

	$this->data['TotalRepCommissionPercentage'] = getRepCommissionPercentage($JobRecord,$commissionType);

	$this->data['CommissionPaid'] = getSalesRepPayment($JobRecord);

	$this->data['CommissionBalanceDueRep'] = getCommissionBalanceDueRep($JobRecord,$commissionType); 

	$this->data['CommissionBalanceDueRepPercentage'] = getCommissionBalanceDueRepPercentage($JobRecord,$commissionType);

	$this->data['AvailableDrawAmount'] = getAvailableDrawAmount($JobRecord,$commissionType);

	$this->data['AvailableDrawAmountnPercentage'] = getAvailableDrawAmountPercentage($JobRecord,$commissionType);

	$this->data['ManagementCommission'] = getManagementCommission($JobRecord,$commissionType);

	$this->data['ContractBalanceDifference'] = getContractBalancePercentage($JobRecord);

	

	

	/* if($_GET['debug']==1){

		die;

	} */

	/********************************************Comission section end****************/

	$getAssignedPersonByRole = array();

	if(isset($getAssignedPerson) && count($getAssignedPerson)>0 && is_array($getAssignedPerson)){

		foreach($getAssignedPerson as $assignPerson) {

			$companyRoleName = $assignPerson['companyRoleName'];

			$getAssignedPersonByRole[$companyRoleName][] = $assignPerson;

		}

	}

	//End Calculation

	$jobcount = $this->JobModel->getJobCount($this->session->userdata('CompanyID'));

	$this->data['totalcount'] = $jobcount;

	$this->data['user_role_id'] = $this->session->userdata('UserRoleID');

	

	$jobAddressData = array();

	$jobAddressData['AddressLine1'] = $JobRecord[0]['AddressLine1'];

	$jobAddressData['AddressLine2'] = $JobRecord[0]['AddressLine2'];

	$jobAddressData['City'] = $JobRecord[0]['City'];

	$jobAddressData['State'] = $JobRecord[0]['State'];

	$jobAddressData['Zip'] = $JobRecord[0]['Zip'];

	$this->data['JobAddressData'] =  $jobAddressData;

	if($jobAddressData['AddressLine1']!=""){

		$JobAddressString =  $jobAddressData['AddressLine1'].",";

	}

	if($jobAddressData['AddressLine2']!=""){

		$JobAddressString.=  $jobAddressData['AddressLine2'].",";

	}

	if($jobAddressData['City']!=""){

		$JobAddressString.=  $jobAddressData['City'].",";

	}

	if($jobAddressData['State']!=""){

		$JobAddressString.=  $jobAddressData['State'].",";

	}

	if($jobAddressData['Zip']!=""){

		$JobAddressString.=  $jobAddressData['Zip']."";

	}

	

	$clientData = $this->ClientModel->getAddressByClientID($JobRecord[0]['ClientID']);

	$clientPhone = $this->ClientModel->getClientsPhoneDetail(null, $JobRecord[0]['ClientID']);

	 if($JobRecord[0]['ClientAddress'] == 1) {

	 $JobAddressString = '';

		$this->load->model('ClientModel','ClientModel');

		

		

		

			if($clientData['AddressLine1']!=""){

				$JobAddressString =  $clientData['AddressLine1'].",";

			}

			if($clientData['AddressLine2']!=""){

				$JobAddressString.=  $clientData['AddressLine2'].",";

			}

			if($clientData['City']!=""){

				$JobAddressString.=  $clientData['City'].",";

			}

			if($clientData['State']!=""){

				$JobAddressString.=  $clientData['State'].",";

			}

			if($clientData['Zip']!=""){

				$JobAddressString.=  $clientData['Zip']."";

			}

		

	 }

	

	$company = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$this->session->userdata('CompanyID')));

	//pr($company);die();

	$this->data['CompanyData'] =  $company;

	$this->data['LocationCompanyData'] =  $this->CompanyModel->getCompanyAddress($company->ID);

	

	$this->data['clientData'] =  $clientData;

	$this->data['clientPhone'] =  $clientPhone;

	$this->data['JobAddress'] =  $JobAddressString;

	$this->data['JobPreset'] = $JobRecord[0]['JobPreset'];

	$this->data['JobNumber'] = $JobRecord[0]['JobNumber'];

	$this->data['ClaimNumber']=$JobRecord[0]['ClaimNumber'];				

	$this->data['ClientName'] =$JobRecord[0]['ClientName'];

	$this->data['ClientEmail'] =$JobRecord[0]['ClientEmail'];

	$this->data['CapDate'] =$JobRecord[0]['CapDate'];

	

	if($this->data['CapDate']=='' || empty($this->data['CapDate'])){

	$this->data['CapDate'] = $JobRecord[0]['CappedDate'];

	}

	

	$this->data['JobBaseID'] =$JobRecord[0]['JobBaseID'];

	$this->data['JobStatus_ID'] =$JobRecord[0]['JobStatus_ID'];

	$this->data['JobOverheadCosts'] =$JobRecord[0]['OverheadCosts'];

	$this->data['JobCommissionOnGross'] =$JobRecord[0]['CommissionOnGross'];

	$this->data['JobCommissionOnProfit'] =$JobRecord[0]['CommissionOnProfit'];

	$this->data['ContractAmount'] =$JobRecord[0]['ContractAmount'];

	$this->data['JobManagementFee'] =$JobRecord[0]['ManagementFee'];

	$this->data['JobStatusName'] =$JobRecord[0]['JobStatusName'];

	$this->data['Salesperson'] = $this->JobModel->getSalesperson();

	$this->data['ClientID'] = $JobRecord[0]['ClientID'];

	$this->load->model('PaymentModel','PaymentModel');

	$this->data['Accounts'] = $this->PaymentModel->getAccounts();

	$UndepositedID = '';

	$AccountPayableID = '';

	foreach($this->data['Accounts'] as $record){

		if($record['Name'] == 'Undeposited Funds'){

			$UndepositedID = $record['AccountID'];

		}

		if($record['Name'] == 'Account Payable'){

			$AccountPayableID = $record['AccountID'];

		}

				

	}

	$this->data['UndepositedID'] = $UndepositedID;

	$this->data['AccountPayableID'] = $AccountPayableID;

	

	//Crew section start

	$this->data['jobCrewList']='';

	$jobCrewList='';

	$this->data['PeopleList']=$this->JobModel->getPeopleList($JobRecord[0]['JobID']);

	$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

	

	

		$getAllJobPaymentInfo = 	$this->JobModel->getAllJobPayment($JobRecord[0]['EntityID'], $this->data['ClientID']);

		$this->data['getAllJobPaymentInfo'] = $getAllJobPaymentInfo;

	

	if($jobCrewList=$this->JobModel->getjobAssignedPersonList($id)){ 

		$this->data['jobCrewList']=getjobAssignedPersonListHtml($jobCrewList); }

	else{

		$this->data['jobCrewList']=getjobAssignedPersonListHtml($jobCrewList);

	}

	//Crew section end

	

	//print section

	if($this->input->get('print')=='yes' || $this->input->post('print')=='yes'){

		$this->data['title'] = 'View Job Print';

		$html = $this->load->view('jobs/viewjobprint',$this->data,true);

		//echo $html;die;

		

		$filename = time()."-job-".$jobID;				

		

		$pdfFilePath = FCPATH."downloads/reports/$filename.pdf";

		

	/* 	if (file_exists($pdfFilePath) == FALSE){

			

			ini_set('memory_limit','64M');

			$this->load->library('Jobpdf');

			

			  $pdf = new Jobpdf('P', 'mm', 'A4', true, 'UTF-8', false);

			  mb_internal_encoding('UTF-8');

			  $pdf->SetFooterData('Copyright<img height="22px" src="'.base_url().'themes/default/assets/images/small_logo.jpg" alt="">LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));

			  // set document information

				$pdf->SetCreator(PDF_CREATOR);

				$pdf->SetAuthor('');

				$pdf->SetTitle('');

				$pdf->SetSubject('');

				$pdf->SetKeywords('');



				// set default header data

				//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 006', PDF_HEADER_STRING);



				// set header and footer fonts

				$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));

				$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));



				// set default monospaced font

				//$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);



				// set margins

				//$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);

				$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);

				$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);



				// set auto page breaks

				$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);



				// set image scale factor

				$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);



				// set some language-dependent strings (optional)

				if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {

					require_once(dirname(__FILE__).'/lang/eng.php');

					$pdf->setLanguageArray($l);

				}



				// ---------------------------------------------------------



				// set font

				$pdf->SetFont('dejavusans', '', 10);



				// add a page

				$pdf->AddPage();

			

			$pdf->writeHTML($html, true, false, true, false, '');

			

			//print_r($pdf);die();

			if($this->input->get('option')=='download'){

				ob_clean();

				ob_start();

				

				$pdf->Output($filename.'.pdf', 'D');// save to file because we can

				

			}elseif($this->input->post('option')=='sendemail'){

				if (!is_dir(SITE_DOCUMENT_ROOT.'downloads/reports/')) {

					mkdir(SITE_DOCUMENT_ROOT.'downloads/reports/', 0755);

				}

				ob_clean();

				ob_start();

				$pdf->Output($pdfFilePath, 'F');

					

				$Logo = base_url()."themes/default/assets/images/logo1.png";

				$email_text='<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;"><tr><td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>Hello User,<br/><br/>Please find your attachd file.<br/><br/><br/>Thanks,<br/>JobCapper Team<br/></td></tr></table>'; 

				$config = array(

					'mailtype'  => 'html', 

					'charset'   => 'iso-8859-1'

				);

				$this->load->library('email');

				$this->email->set_newline("\r\n");

				$this->email->initialize($config);

				$this->email->from(SITE_FROM_EMAIL, SITE_NAME);

				$this->email->to($this->input->post('user_email_address'));

				$this->email->subject('View Job Report');

				$this->email->message($email_text);	

				$this->email->attach($pdfFilePath);

				$this->email->send();	

					echo "true";

			}else {

				ob_clean();

				ob_start();

				$pdf->Output($filename.'.pdf', 'I'); 

			}

		} */

		

		

		 if (file_exists($pdfFilePath) == FALSE){

			ini_set('memory_limit','64M');

			$this->load->library('pdf');

			$pdf = $this->pdf->load();

			$pdf->SetFooter('Copyright<img height="22px" src="'.base_url().'themes/default/assets/images/small_logo.jpg" alt="">LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));

			$pdf->WriteHTML($html); // write the HTML into the PDF

			//print_r($pdf);die();

			if($this->input->get('option')=='download'){

				$pdf->Output($filename.'.pdf', 'D');// save to file because we can

			}elseif($this->input->post('option')=='sendemail'){

				if (!is_dir(SITE_DOCUMENT_ROOT.'downloads/reports/')) {

					mkdir(SITE_DOCUMENT_ROOT.'downloads/reports/', 0755);

				}

				$pdf->Output($pdfFilePath, 'F');// 

				$Logo = base_url()."themes/default/assets/images/logo1.png";

				$email_text='<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;"><tr><td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>Hello User,<br/><br/>Please find your attachd file.<br/><br/><br/>Thanks,<br/>JobCapper Team<br/></td></tr></table>'; 

				/*$config = array(

					'mailtype'  => 'html', 

					'charset'   => 'iso-8859-1'

				);*/

				$config = smtp_mail_config();

				$this->load->library('email',$config);

				$this->email->set_newline("\r\n");

				$this->email->initialize($config);

				$this->email->from(SITE_FROM_EMAIL, SITE_NAME);

				$this->email->to($this->input->post('user_email_address'));

				$this->email->subject('View Job Report');

				$this->email->message($email_text);	

				$this->email->attach($pdfFilePath);

				$this->email->send();	

					echo "true";

			}else {

				$pdf->Output($filename.'.pdf', 'I'); 

			}

		} 

	}else {

		$this->data['title'] = 'View Job';

		

		if(isset($_GET["mi"])){

		$this->load->view('jobs/viewjob_govind',$this->data);

		}else{

		$this->load->view('jobs/viewjob',$this->data);

		}

		

	}

}







public function printinvoice($id=''){	

	

	

	

	if(check_privileges('view-job-page')==false){

		redirect("dashboard/nopermisson");

	}

	

	

	$fromwhere = '';

	

	//pr($_POST);die();

	

	

	

	/* pr($getjobdata);

	die(); */

	//echo $this->input->post('print_action'); die();

	if( $this->input->post('print_action')=='print_data' ){

	//die('sddsfdf');

	

	if(isset($_POST["invoiceNum"]) && $_POST["invoiceNum"]!='') {

	$InvoiceNumber = $_POST["invoiceNum"];

	}else{

	$Parentinvoicearr = (array)$this->UniversalModel->getRecord(TABLE_INVOICE,null,array('InvoiceNumber','desc'));

	$InvoiceNumber=$Parentinvoicearr['InvoiceNumber'];

	$InvoiceNumber = $InvoiceNumber<1?'1001':$InvoiceNumber+1;

	}

	

	$getjobdata = $this->JobModel->getJob($this->input->post('jobtype'));

	$recipitent=explode(',',$this->input->post('billedto'));

		//print_r($recipitent);

		$entityData= array(	

			'CreatedBy'=>$UserId,

			'UpdatedBy'=>$UserId

			);

		$entityNamearr = $recipitent[0];

		$recipitentexp=explode('~',$entityNamearr);

		$entityName = $recipitentexp[0];

		$entitytbl = $recipitentexp[1];

		$entityid = $recipitent[1];

		

		$fromwhere = 'save_form';

		

	}elseif($id==''){

	redirect("jobs"); die();

	}

	

	$JobRecord = $this->JobModel->getJob($id);

	/* if($this->session->userdata('CompanyID')!= $JobRecord[0]['CompanyID']){

		$this->session->set_flashdata("message", "You are not authorized to access this Job");

		redirect("jobs");

	} */

	

	if($countClientJob == '1') {				

		$countClientJob.=' Job';			

	}else  {				

		$countClientJob.=' Jobs';		

	}

	$this->data['countClientJob'] =  $countClientJob;

	

	

	$jobcount = $this->JobModel->getJobCount($this->session->userdata('CompanyID'));

	$this->data['totalcount'] = $jobcount;

	$this->data['user_role_id'] = $this->session->userdata('UserRoleID');

	

	

	$company = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$this->session->userdata('CompanyID')));

	

	$resultArr = $this->UniversalModel->getRecord(TABLE_INVOICE,array('ID'=>$id));

	

	

	$postData['invoice_id'] = $id;

	$postData['ParentID'] = $resultArr->InvoiceParentID;

	

	 

	if($fromwhere == 'save_form'){

	$entity_id = $entityid;

	

		$code=$this->input->post('code');

		$descriptions=$this->input->post('description');

		$qty=$this->input->post('qty');

		$per=$this->input->post('per');

		

		$note=$this->input->post('note');

		$tax=$this->input->post('tax');

		$tax = str_replace("$",'',trim($tax));

		$tax = str_replace(",",'',trim($tax));

		$discount =$this->input->post('discount');

		$discount = str_replace("$",'',trim($discount));

		$discount = str_replace(",",'',trim($discount));

		$previous_paid =$this->input->post('previous_paid');

		$previous_paid = str_replace("$",'',trim($previous_paid));

		$previous_paid = str_replace(",",'',trim($previous_paid));

		

		$totalper = 0;

		$mainpaycatid = '';

		$ii = 0;

		

			if(isset($_POST["amount"]) && !empty($_POST["amount"]) ){

			foreach($_POST["amount"] as $keys => $amtdata){

			

				$paymentEntityType = $mainentitytype;					

				if(is_array($amtdata)){

					$thisamount = reset($amtdata);

					$jobbsId = key($amtdata);

					}else{

					$thisamount = $amtdata;

					}

				

				$PaymentAmount = str_replace("$",'',trim($thisamount));

				$PaymentAmount = str_replace(",",'',trim($PaymentAmount));

				//echo $PaymentAmount.'<br />';

				//echo $per[1];

				$perAmount = str_replace("$",'',trim($per[$ii]));

				$perAmount = str_replace(",",'',trim($perAmount));

				

				$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE,array('ID'=>$jobbsId));

				

				

				//pr(array_keys($AmtValue)[0]);die();

				/* $jobid = array_keys($AmtValue)[0];

				$infoJobRecord = $this->JobModel->getJob($jobid); */

					

				$invoiceDataInsert[$ii] = array(

				'JobNumber'=>$getjobdata[0]["JobNumber"],

				'JobPreset'=>$getjobdata[0]["JobPreset"],

				'ClientID'=>$getjobdata[0]["ClientID"],

				'JobClientName'=>$getjobdata[0]["ClientName"],

				'ClientEmail'=>$getjobdata[0]["ClientEmail"],

				'LocationID'=>$this->session->userdata('CompanyID'),

				'JobBaseEntityID'=>$JobBasedata->EntityID,

				'Email'=>$this->input->post('email'),

				'Code'=>$code[$ii],

				'JobID'=>$infoJobRecord[0]['JOBID'],

				'Date'=> date($this->config->item('sitedatedbrev'),strtotime($this->input->post('payment_date'))),

				'Desc'=>$descriptions[$ii],

				'Qty'=>	$qty[$ii],

				'Per'=>	$perAmount,

				'Amount'=>	$PaymentAmount,

				'Note'=>	$note,

				'CreatedBy'=>$UserId,

				'UpdatedBy'=>$UserId,

				'Tax'=>$tax,

				'Discount'=>$discount,

				'Previous_Paid'=>$previous_paid,

				'EntityID'=>$entity,

				'EntityType'=>'Invoice',

				'InvoiceNumber'=>$InvoiceNumber,

				'InvoiceParentID'=>$InvoiceParentID,

				

				);

				

			$ii++;	

			}

		}

		

		//pr($invoiceDataInsert);die();

		

	 $results = $invoiceDataInsert;

	 }else{

	 $results=$this->JobModel->getInvoiceCreditDebit($offset,$num, $order_by,$postData,$AccountCredit,'credit');

	 $entity_id=$results['0']['EntityID'];

	 

	 }

	 

	 

	 //print_r($results);die();

	 

	 $NameEmails=$this->JobModel->getUserNameEmail($offset,$num, $order_by,$entity_id);

	//pr($NameEmails);die();

	$this->data['CompanyData'] =  $company;

	$this->data['Results'] =  $results;

	$this->data['NameEmails'] =  $NameEmails;

	$this->data['LocationCompanyData'] =  $this->CompanyModel->getCompanyAddress($company->ID);

	

	

	$name	= '';

	$email	= '';

	$phone	= '';

	foreach($NameEmails as $NameEmail){

		if(!empty($NameEmail['ClientName'])){

		$name=$NameEmail['ClientName'];

		$email=$NameEmail['ClientEmail'];

		$phone=$NameEmail['ClientPhoneAreaCode'].'-'.$NameEmail['ClientPhoneNumber'] .'('.$NameEmail['ClientPhoneType'].')';

		}elseif(!empty($NameEmail['PeopleName'])){

		$name=$NameEmail['PeopleName'];

		$email=$NameEmail['PeopleEmail'];

		$phone=$NameEmail['PersonPhoneAreaCode'].'-'.$NameEmail['PersonPhoneNumber'] .'('.$NameEmail['PersonPhoneType'].')';

		}

		elseif(!empty($NameEmail['VenderName'])){

		$name=$NameEmail['VenderName'];

		$email=$NameEmail['VenderEmail'];

		$phone=$NameEmail['VendorPhoneAreaCode'].'-'.$NameEmail['VendorPhoneNumber'] .'('.$NameEmail['VendorPhoneType'].')';

		}

	}

	

	

		//Crew section end

		//print section

		

		

		$companydata = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$this->session->userdata('CompanyID')) );

		$userdata = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$this->session->userdata('user_id')));

		

		//$this->input->get('print')=='yes' || $this->input->post('print')=='yes'

		if(1){

		

		$this->data['title'] = 'View Job Print';

		$html = $this->load->view('jobs/printinvoice',$this->data,true);

		

		//echo $html;die;

		//$html = $this->load->view('jobs/viewjobprint',$this->data,true);

		 $filename = time()."-job-".$jobID;				

		$pdfFilePath = FCPATH."downloads/reports/$filename.pdf";

		  if (file_exists($pdfFilePath) == FALSE){

			ini_set('memory_limit','64M');

			$this->load->library('pdf');

			 

			if($this->input->get('option')=='download'){

				$pdf = $this->pdf->load();

				 $pdf->SetFooter('Copyright<img height="22px" src="'.base_url().'themes/default/assets/images/small_logo.jpg" alt="">LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));

				 $pdf->WriteHTML($html); // write the HTML into the PDF

				$pdf->Output($filename.'.pdf', 'D');// save to file because we can

			}elseif($this->input->post('option')=='sendemail'){

				if (!is_dir(SITE_DOCUMENT_ROOT.'downloads/reports/')) {

					mkdir(SITE_DOCUMENT_ROOT.'downloads/reports/', 0755);

				}

				// $pdf->Output($pdfFilePath, 'F');// 

				$Logo = base_url()."themes/default/assets/images/logo1.png";

				$email_text='<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;"><tr><td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>Hello '.$name.',<br/><br/>You have been sent an invoice. Please review the attached document.<br/><br/><br/>Thanks,<br/><br/>'.$companydata->Name.' <br/>'.$userdata->FirstName . ' ' .$userdata->LastName . '<br/></td></tr></table>'; 

				



				/*$config = array(

					'mailtype'  => 'html', 

					'charset'   => 'iso-8859-1'

				);*/

				$config = smtp_mail_config();

				$this->load->library('email',$config);

				$this->email->set_newline("\r\n");

				$this->email->initialize($config);

				$this->email->from(SITE_FROM_EMAIL, SITE_NAME);

				$this->email->to($this->input->post('email'));

				$this->email->cc($this->input->post('ccmail'));

				$this->email->subject('View Job Report');

				$this->email->message($email_text);	

				// $this->email->attach($pdfFilePath);

				$this->email->send();	

				//pr($this->email);

				//	echo "true";

					

					

			}else {

				$pdf = $this->pdf->load();

				 $pdf->SetFooter('Copyright<img height="22px" src="'.base_url().'themes/default/assets/images/small_logo.jpg" alt="">LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));

				 $pdf->WriteHTML($html); // write the HTML into the PDF

				$pdf->Output($filename.'.pdf', 'I'); 

			}

			

			}

		}  

		

	

}







//add crew member to db

function addCrewMember(){

	//job assign data

	$jobAssignmentData=array(

		'RoleID'=>$this->input->post('RoleID'),

		'JobID'=>$this->input->post('JobID'),

		'PersonID'=>$this->input->post('PersonID'),

		'PaymentSettingsID'=>Null,

		'AddCommission'=>$this->input->post('crewCommissionType')

	);

	

	$jobAssignId=$_POST['ID'];

	$paymentSettingsID=$_POST['paymentSettingsID'];

	$crewCommissionType=$_POST['crewCommissionType'];

	

	//unset section

	unset($_POST['ID'],$_POST['RoleID'],$_POST['JobID'],$_POST['PersonID'],$_POST['paymentSettingsID'],$_POST['crewCommissionType']);

	

	$defaultPaymentSettingID=1;

	$jobPaymentSettingsID=$this->getJobSettingpaymentID($jobAssignmentData);

	

	if($this->input->post() && empty($jobAssignId)){

		switch($crewCommissionType){

			case 'no':

			$paymentSettingId=$defaultPaymentSettingID;

			break;

			case 'default':

			$paymentSettingId=$jobPaymentSettingsID;

			break;

			default:

			$paymentSettingId=$this->saveCrewSalesPayment($_POST);

			break;

		}

		$personPaymentArray['PaymentSettingsID']=$paymentSettingId;

		

		if($assignedInsertID=$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$jobAssignmentData)){ 

			$this->db->query("SET FOREIGN_KEY_CHECKS=0");

			$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$personPaymentArray,'ID',$assignedInsertID);

			$this->db->query("SET FOREIGN_KEY_CHECKS=1");

			echo "Crew added successfully";die;

				

		}

	}else{

		$checkExistingIsCustom=$this->UniversalModel->getRecords(TABLE_JOB_ASSIGNMENT,array('ID'=>$jobAssignId))[0]['AddCommission'];

			switch($crewCommissionType){

				case 'no':

				$paymentSettingId=$defaultPaymentSettingID;

				break;

				case 'default':

				$paymentSettingId=$jobPaymentSettingsID;

				break;

				default:

				if($checkExistingIsCustom=='custom'){ 

					$this->saveCrewSalesPayment($_POST,$paymentSettingsID); 

					unset($jobAssignmentData['PaymentSettingsID']);

				}

				else{

					echo $paymentSettingId=$this->saveCrewSalesPayment($_POST);

					unset($jobAssignmentData['PaymentSettingsID']);

				}

				break;

			}

		$jobAssignmentData['PaymentSettingsID']=$paymentSettingId;

		$this->db->query("SET FOREIGN_KEY_CHECKS=0");

		if($this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$jobAssignmentData,'ID',$jobAssignId)){ echo "Crew updated successfully";die; 

			$this->db->query("SET FOREIGN_KEY_CHECKS=1");

		}

		

	}

}



//getJobSettingpaymentID

function getJobSettingpaymentID($jobAssignmentData){

	$JobBaseID=$this->UniversalModel->getRecords(TABLE_JOB,array('ID'=>$jobAssignmentData['JobID']))[0]['JobBaseID'];

	return $paymentSettingId=$this->UniversalModel->getRecords(TABLE_JOB_BASE,array('ID'=>$JobBaseID))[0]['PaymentSettingsID'];

}	

			

//delete crew member from db

function deleteCrewMember($id){

	if($this->UniversalModel->deleteRecord(TABLE_JOB_ASSIGNMENT,array('ID'=>$id))){

		echo "Crew deleted successfully";die;

	}

}



//getAllJobAssignment(get all assigned jobs)

function getAllJobAssignment($id){

	if($id){

		$jobCrewList=$this->JobModel->getjobAssignedPersonList($id);

		echo getjobAssignedPersonListHtml($jobCrewList);die;

	}

}



function getCrewMember($id){

	if($id){

		$jobCrewList=$this->JobModel->getSelectedJobAssignment($id);

		if($jobCrewList){

			$paymentDetail=$this->JobModel->getSalesRepPaymentSettings($id);

			$paymentDetail->crewAssignmentDropdown=$jobCrewList->crewAssignmentDropdown;

			$paymentDetail->crewPeopleDropdown=$jobCrewList->crewPeopleDropdown;

			$paymentDetail->JobCrewID=$jobCrewList->JobCrewID;

			$paymentDetail->crewCommissionType=$jobCrewList->crewCommissionType;

			

			echo json_encode($paymentDetail);die;

		}

		echo json_encode($jobCrewList);die;

		

	}

}



function saveCrewSalesPayment($CommissionData,$paymentSettingsID=''){

	$UserId =$this->session->userdata('user_id');

	if($CommissionData){			

		$FlatCommOnProfit    =   str_replace("$",'',trim($CommissionData['FlatCommOnProfit']));

		$FlatCommOnGross    =   str_replace("$",'',trim($CommissionData['FlatCommOnGross']));			

		$FlatDrawOnClientPayments    =   str_replace("$",'',trim($CommissionData['FlatDrawOnClientPayments']));

		$FlatDrawOnContractAmount    =   str_replace("$",'',trim($CommissionData['FlatDrawOnContractAmount']));

		$FlatOverheadCosts    =   str_replace("$",'',trim($CommissionData['FlatOverheadCosts']));

		$CommissionOnProfit    =   str_replace("%",'',trim($CommissionData['CommissionOnProfit']));

		$CommissionOnGross    =   str_replace("$",'',(str_replace("%",'',trim($CommissionData['CommissionOnGross']))));

		$ManagementFee    =   str_replace("%",'',trim($CommissionData['ManagementFee']));

		$DrawOnClientPayments    =   str_replace("%",'',trim($CommissionData['DrawOnClientPayments']));

		$DrawOnContractAmount    =   str_replace("%",'',trim($CommissionData['DrawOnContractAmount']));

		$OverheadCosts    =   str_replace("%",'',trim($CommissionData['OverheadCosts']));

		$CommissionOnProfit =  default_var_value($CommissionOnProfit,'0.00');

		$CommissionOnGross =  default_var_value($CommissionOnGross,'0.00');

		$ManagementFee =  default_var_value($ManagementFee,'0.00');

		$DrawOnClientPayments =  default_var_value($DrawOnClientPayments,'0.00');

		$DrawOnContractAmount =  default_var_value($DrawOnContractAmount,'0.00');

		$OverheadCosts =  default_var_value($OverheadCosts,'0.00');			

		$FlatCommOnProfit =  default_var_value($FlatCommOnProfit,'0.00');

		$FlatCommOnGross =  default_var_value($FlatCommOnGross,'0.00');

		$FlatDrawOnClientPayments =  default_var_value($FlatDrawOnClientPayments,'0.00');

		$FlatDrawOnContractAmount =  default_var_value($FlatDrawOnContractAmount,'0.00');

		$FlatOverheadCosts =  default_var_value($FlatOverheadCosts,'0.00');

		$payment_commission_data = array(

			'CommissionOnProfit'=>trim($CommissionOnProfit), 

			'CommissionOnGross'=>trim($CommissionOnGross),

			'ManagementFee'=>trim($ManagementFee),

			'OverheadCosts'=>trim($OverheadCosts),

			'DrawOnClientPayments'=>trim($DrawOnClientPayments),

			'DrawOnContractAmount'=>trim($DrawOnContractAmount),

			'FlatCommOnProfit'=>trim($FlatCommOnProfit), 

			'FlatCommOnGross'=>trim($FlatCommOnGross),

			'FlatDrawOnContractAmount'=>trim($FlatDrawOnContractAmount),

			'FlatOverheadCosts'=>trim($FlatOverheadCosts),

			'FlatDrawOnClientPayments'=>trim($FlatDrawOnClientPayments),

			'CreatedBy'=>$UserId,

			'UpdatedBy'=>$UserId

		);

		$payment_commission_data  =  array_map('trim', $payment_commission_data);

		if($paymentSettingsID){

			$PaymentSettingID =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$payment_commission_data,'ID',$paymentSettingsID);

		}else{

			$PaymentSettingID =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$payment_commission_data);

		}

		

		return $PaymentSettingID;

	}

}





function viewjob_left($id=''){

	if(check_privileges('view-job-page')==false){

		redirect("dashboard/nopermisson");

	}

	$JobRecord = $this->JobModel->getJob($id);

	if($this->session->userdata('CompanyID')!= $JobRecord[0]['CompanyID']){

		$this->session->set_flashdata("message", "You are not authorized to access this Job");

		redirect("jobs");

	}

	$commissionType=($this->input->get('cType')=='Estimate')?'Estimate':'Actual';

	$jobID = $JobRecord[0]['JobID'];

	$getAssignedPerson = $this->JobModel->getAssignPersonByJobID($jobID);

	$this->data['getAssignedPerson'] = $getAssignedPerson;

	$ClientPayment = $this->JobModel->getClientPayment($JobRecord[0]['EntityID']);

	$VendorPayment = $this->JobModel->getVendorPayment($JobRecord[0]['EntityID']);

	$MiscellaneousPayment = $this->JobModel->getMiscellaneousPayment($JobRecord[0]['EntityID']);

	$SubContractorPayment = $this->JobModel->getSubContractorPayment($JobRecord[0]['EntityID']);

	$ManagerPayment = $this->JobModel->getManagerPayment($JobRecord[0]['EntityID']);

	$SalesRepPayment = $this->JobModel->getSalesRepPayment($JobRecord[0]['EntityID']);

	$InsuranceAdjustorPayment = $this->JobModel->getInsuranceAdjustorPayment($JobRecord[0]['EntityID']);

	$Documents = $this->JobModel->getDocuments($jobID);

	$Notes = $this->JobModel->getNotesDetails('',$jobID);

	$JobUserList = $this->JobModel->getJobUserList($JobRecord[0]['CompanyID']);

	$ClientJobs  = $this->JobModel->getClientJobs('',$JobRecord[0]['ClientID']);

	$countClientJob = count($ClientJobs);

	$this->data['ClientPayment'] = $ClientPayment;

	$this->data['VendorPayment'] = $VendorPayment;

	$this->data['MiscellaneousPayment'] = $MiscellaneousPayment;

	$this->data['SubContractorPayment'] = $SubContractorPayment;

	$this->data['ManagerPayment'] = $ManagerPayment;

	$this->data['SalesRepPayment'] = $SalesRepPayment;

	$this->data['InsuranceAdjustorPayment'] = $InsuranceAdjustorPayment;

	$this->data['Documents'] = $Documents;

	$this->data['Notes'] = $Notes;

	$this->data['JobStatus'] = $this->JobModel->getJobStatus();

	$this->data['JobRecord'] =  $JobRecord;

	$this->data['JobUserList'] =  $JobUserList;

	if($countClientJob == '1') {				

		$countClientJob.=' Job';			

	}else  {				

		$countClientJob.=' Jobs';		

	}

	$this->data['countClientJob'] =  $countClientJob;

	

	/********************************************Comission section start****************/

	$this->data['SubTotalJobExpenses'] = getSubTotalJobExpenses($JobRecord,$commissionType);

	$this->data['SubTotalJobExpensesPercentage'] = getSubTotalJobExpensesPercentage($JobRecord,$commissionType);

	$this->data['VendorTotalPayment'] = getVendorPayment($JobRecord);

	$this->data['MaterialPercentage'] = getMaterialPercentage($JobRecord,$commissionType);

	$this->data['LaborPercentage'] = getLaborPercentage($JobRecord,$commissionType);

	$this->data['SubContractorTotalPayment'] = getsubcontractorPayment($JobRecord);

	$this->data['TotalJobExpenses'] = getTotalJobExpenses($JobRecord,$commissionType);

	$this->data['TotalJobExpensesPercentage'] = getTotalJobExpensesPercentage($JobRecord,$commissionType);

	$this->data['GrossJobProfitPercentage'] = $GrossJobProfitPercentage;

	$this->data['ManagementCommissionPercentage'] = getManagementCommissionPercentage($JobRecord,$commissionType);

	$this->data['TotalRepCommissionPercentage'] = $TotalRepCommissionPercentage;

	$this->data['AvailableDrawAmountnPercentage'] = $AvailableDrawAmountnPercentage;

	$this->data['CommissionBalanceDueRepPercentage'] = $CommissionBalanceDueRepPercentage;

	$this->data['SalespersonTotalPayment'] = getSalesRepPayment($JobRecord);

	$this->data['ManagerTotalPayment'] = getManagerPayment($JobRecord);

	$this->data['MiscellaneousPaymentTotal'] = getMiscellaneousPayment($JobRecord);

	$this->data['MiscellaneousPaymentPercentage'] = getMiscellaneousPaymentPercentage($JobRecord,$commissionType);

	$this->data['InsuranceAdjustorTotalPayment'] = getInsuranceAdjustorPayment($JobRecord);

	$this->data['ClientTotalPayment'] = getClientPayment($JobRecord,$commissionType);

	$this->data['officeCost'] = getOfficeCost($JobRecord,$commissionType);

	$this->data['officeCostPercentage'] = getOfficeCostPercentage($JobRecord,$commissionType);

	$this->data['ContractBalance'] = getContractBalance($JobRecord,$commissionType);

	$this->data['Collected'] = getClientPaymentPercentage($JobRecord,$commissionType);

	$this->data['GrossJobProfit'] = getGrossJobProfit($JobRecord,$commissionType);

	$this->data['GrossJobProfitPercentage'] = getGrossJobProfitPercentage($JobRecord,$commissionType);

	$this->data['CompanyOverhead'] = getCompanyOverhead($JobRecord,$commissionType);

	$this->data['CompanyOverheadPercentage'] = getCompanyOverheadPercentage($JobRecord,$commissionType);

	$this->data['TotalJobCommissions'] = getSalesRepPayment($JobRecord);

	$this->data['TotalCommissionPercentage'] = getTotalJobCommissionPercentage($JobRecord,$commissionType);

	$this->data['CompanyShareProfit'] = getCompanyShareProfit($JobRecord,$commissionType);

	$this->data['CompanyShareProfitPercentage'] = getCompanyShareProfitPercentage($JobRecord,$commissionType);

	$this->data['TotalCompanyJobProfit'] = getTotalCompanyJobProfit($JobRecord,$commissionType);

	$this->data['TotalCompanyJobProfitPercentage'] = getTotalCompanyJobProfitPercentage($JobRecord,$commissionType);

	$this->data['TotalRepCommission'] = getTotalRepCommission($JobRecord,$commissionType);

	$this->data['TotalRepCommissionPercentage'] = getRepCommissionPercentage($JobRecord,$commissionType);

	$this->data['CommissionPaid'] = getSalesRepPayment($JobRecord);

	$this->data['CommissionBalanceDueRep'] = getCommissionBalanceDueRep($JobRecord,$commissionType); 

	$this->data['CommissionBalanceDueRepPercentage'] = getCommissionBalanceDueRepPercentage($JobRecord,$commissionType);

	$this->data['AvailableDrawAmount'] = getAvailableDrawAmount($JobRecord,$commissionType);

	$this->data['AvailableDrawAmountnPercentage'] = getAvailableDrawAmountPercentage($JobRecord,$commissionType);

	$this->data['ManagementCommission'] = getManagementCommission($JobRecord,$commissionType);

	$this->data['ContractBalanceDifference'] = getContractBalancePercentage($JobRecord);

	/********************************************Comission section end****************/

	$getAssignedPersonByRole = array();

	if(isset($getAssignedPerson) && count($getAssignedPerson)>0 && is_array($getAssignedPerson)){

		foreach($getAssignedPerson as $assignPerson) {

			$companyRoleName = $assignPerson['companyRoleName'];

			$getAssignedPersonByRole[$companyRoleName][] = $assignPerson;

		}

	}

	//End Calculation

	$jobcount = $this->JobModel->getJobCount($this->session->userdata('CompanyID'));

	$this->data['totalcount'] = $jobcount;

	$this->data['user_role_id'] = $this->session->userdata('UserRoleID');

	

	$jobAddressData = array();

	$jobAddressData['AddressLine1'] = $JobRecord[0]['AddressLine1'];

	$jobAddressData['AddressLine2'] = $JobRecord[0]['AddressLine2'];

	$jobAddressData['City'] = $JobRecord[0]['City'];

	$jobAddressData['State'] = $JobRecord[0]['State'];

	$jobAddressData['Zip'] = $JobRecord[0]['Zip'];

	$this->data['JobAddressData'] =  $jobAddressData;

	if($jobAddressData['AddressLine1']!=""){

		$JobAddressString =  $jobAddressData['AddressLine1'].",";

	}

	if($jobAddressData['AddressLine2']!=""){

		$JobAddressString.=  $jobAddressData['AddressLine2'].",";

	}

	if($jobAddressData['City']!=""){

		$JobAddressString.=  $jobAddressData['City'].",";

	}

	if($jobAddressData['State']!=""){

		$JobAddressString.=  $jobAddressData['State'].",";

	}

	if($jobAddressData['Zip']!=""){

		$JobAddressString.=  $jobAddressData['Zip']."";

	}

	$this->data['JobAddress'] =  $JobAddressString;

	$this->data['JobPreset'] = $JobRecord[0]['JobPreset'];

	$this->data['JobNumber'] = $JobRecord[0]['JobNumber'];

	$this->data['ClaimNumber']=$JobRecord[0]['ClaimNumber'];				

	$this->data['ClientName'] =$JobRecord[0]['ClientName'];

	$this->data['ClientEmail'] =$JobRecord[0]['ClientEmail'];

	$this->data['CapDate'] =$JobRecord[0]['CapDate'];

	$this->data['JobBaseID'] =$JobRecord[0]['JobBaseID'];

	$this->data['JobStatus_ID'] =$JobRecord[0]['JobStatus_ID'];

	$this->data['JobOverheadCosts'] =$JobRecord[0]['OverheadCosts'];

	$this->data['JobCommissionOnGross'] =$JobRecord[0]['CommissionOnGross'];

	$this->data['JobCommissionOnProfit'] =$JobRecord[0]['CommissionOnProfit'];

	$this->data['ContractAmount'] =$JobRecord[0]['ContractAmount'];

	$this->data['JobManagementFee'] =$JobRecord[0]['ManagementFee'];

	$this->data['JobStatusName'] =$JobRecord[0]['JobStatusName'];

	$this->data['Salesperson'] = $this->JobModel->getSalesperson();

	$this->data['ClientID'] = $JobRecord[0]['ClientID'];

	$this->load->model('PaymentModel','PaymentModel');

	$this->data['Accounts'] = $this->PaymentModel->getAccounts();

	$UndepositedID = '';

	$AccountPayableID = '';

	foreach($this->data['Accounts'] as $record){

		if($record['Name'] == 'Undeposited Funds'){

			$UndepositedID = $record['AccountID'];

		}

		if($record['Name'] == 'Account Payable'){

			$AccountPayableID = $record['AccountID'];

		}

				

	}

	$this->data['UndepositedID'] = $UndepositedID;

	$this->data['AccountPayableID'] = $AccountPayableID;

	$this->data['title'] = 'View Job';

	$this->load->viewblank('jobs/viewjob_left',$this->data);	

}



   /**

	* Function Name - updatenote()

	* Function Description - Update Notes 

	*/

	 public function updatenote() {

		$UserId = $this->session->userdata('user_id');	

		$job_note = $this->input->post('JobNoteVal');

		$job_note_id = $this->input->post('job_note_id');

		$notes = array('Note'=>$job_note,'UpdatedBy'=>$UserId);

		$noteID =  $this->UniversalModel->save(TABLE_JOB_NOTE,$notes,'ID',$job_note_id);

		// Save Company Activity

		$activity_type = ACTIVITY_TYPE_JOB_NOTES;

		$activity_action = 'Updated';

		$activity_object =  'job notes';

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

			$notes =array('Note'=>$job_note,'JobID '=>$JoBID,'CreatedBy'=>$UserId,'UpdatedBy'=>$UserId);

			$noteID =  $this->UniversalModel->save(TABLE_JOB_NOTE,$notes);

			// Save Company Activity

			$activity_type = ACTIVITY_TYPE_JOB_NOTES;

			$activity_action = 'Added';

			$activity_object =  'job notes';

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

		$notes = array('DeletedAt'=>date($this->config->item('sitedatedbtimerev')),'DeletedBy'=> $UserId);

		$noteID =  $this->UniversalModel->save(TABLE_JOB_NOTE,$notes,'ID',$job_note_id);

		// Save Company Activity

		$activity_type = ACTIVITY_TYPE_JOB_NOTES;

		$activity_action = 'Deleted';

		$activity_object =  'job notes';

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

		$activity_object =  'job_document';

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

		$activity_action = 'deleted';

		$activity_object =  'job_document';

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

				$jobData['CapDate']= date($this->config->item('sitedatedbrev'), strtotime($this->input->post('date') ) );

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

				$activity_action = 'updated';

				$activity_object =  'job';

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

				$jobDetail = $this->JobModel->getUserJobs('',$jobid);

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

				redirect('jobs', 'refresh');

			}else {

				$this->session->set_flashdata('message','Job not exist!');

				redirect('jobs', 'refresh');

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

				$JobRecord = $this->JobModel->getJob($job_id);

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



				$getSalesperson = $this->JobModel->getSalesperson();



				



				//echo $this->db->last_query();die;



				$this->data['getSalesperson'] = $getSalesperson;



				$this->data['SubContractor'] = $SubContractor;



				$this->data['JobBaseID'] = $JobBaseID;



				//echo "<pre>";print_r($this->data['Jobs']);echo "</pre>";



				$this->load->view('jobs/createscenario',$this->data);



	}



	



	



	function document_upload(){

		//ini_set("display_errors",1);

		if(isset($_POST)){

			$Destination = 'assets/jobstemp';

			if(!isset($_FILES['ImageFile']) || !is_uploaded_file($_FILES['ImageFile']['tmp_name'])){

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

                             if(!empty($_FILES["userImage"]['name'])) {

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

						$documentOrigionalName = getNameInDocument($ret['file']);

						

					$Filepath = 'assets/Jobs/'.$this->input->post('JobDocumentJobID')."/".$ret['file'];

					$documentdata = array(

									'Name'=>$documentOrigionalName, 

									'Filepath'=>$Filepath, 

									'DocumentTypeID '=>NULL,

									'OwnerID'=>$UserId,

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);							

							$documentID =  $this->UniversalModel->save(TABLE_DOCUMENT,$documentdata);

						

                        $JobDocumentData = array(	

                                    'Name'=>$documentOrigionalName, 

                                    'JobID'=>$this->input->post('JobDocumentJobID'),

									'DocumentID'=>$documentID,

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

                                    );

						$SaveRecordID =  $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$JobDocumentData);

						// Save Company Activity

						$activity_type = ACTIVITY_TYPE_ADD_DOCUMENT;					

						$activity_action = 'Added';

						$activity_object =  'job_document';

						$activity_object_id =  $SaveRecordID;					

						$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

						// end Save Company Activity

                        $Document = $this->UniversalModel->getRecords(TABLE_JOB_DOCUMENT,array('ID' => $SaveRecordID));

                        $record = $Document[0];

                        $JobRecord = $this->UniversalModel->getRecords(TABLE_JOB,array('ID' => $job_id));

                        $data_show  = '<tr id="Document_TR_'.$record['ID'].'">';

                        $data_show .= '<td width="35%">';

                        $data_show .='<a target="blank" href="'.base_url().''.$Filepath.'">';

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

                        $data_show .= '<span class="fa fa-close table_ico red_ico"></span>';

                        $data_show .= '</a></td></tr>';

                        echo $data_show;

                        }

	}



	function document_multiple($currentTime = 'doctime'){

			$output_dir = "assets/jobstemp/";

			if (!is_dir(SITE_DOCUMENT_ROOT.'assets/jobstemp/')) {

							mkdir(SITE_DOCUMENT_ROOT.'assets/jobstemp/', 0777, true);

			}	

			if(isset($_FILES["myfile"])){

				$ret = array();

				$error =$_FILES["myfile"]["error"];



				if(!is_array($_FILES["myfile"]['name'])){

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

				}else{

					$fileCount = count($_FILES["myfile"]['name']);

					for($i=0; $i < $fileCount; $i++){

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

			$CompanyName = $this->JobModel->getInsuranceCompanyById($AdjustorID );

			//echo $this->db->last_query();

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

				

			//	echo $this->db->last_query();

				$output = array('SalePerson'=>$SalePerson);

					echo json_encode($output);

	}

	/**

	* Function Name - getassignManager()

	* Function Description  -   Add Scenario Details

	*/

	public function getassignManager(){

				$sales_rep_id = $_REQUEST['SaleRepId'];				

				$this->load->model('PeopleModel','PeopleModel');

				$SalePerson = $this->PeopleModel->getassignManager($sales_rep_id);

			//	echo $this->db->last_query();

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

	public function addpeople(){

	

			$UserId = $this->session->userdata('user_id');

 				$this->data = array(	

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

			$entity = $this->UniversalModel->save(TABLE_ENTITY,$this->data);

			//$company = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId));

			$company = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$this->session->userdata('CompanyID')));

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



			}else if($this->input->post('PeopleType')=='Vendor'){

						$vendorData = array(	

						'Name'=>$this->input->post('VendorName'),

						'NickName'=>$this->input->post('NickName'),

						'EmailAddress'=>$this->input->post('EmailAddress'),

						'VendorRoleID'=>3,

						'CompanyID'=>$this->session->userdata('CompanyID'),

                        'EntityID '=>$entity,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

						

					$insertpeopleid =  $this->UniversalModel->save(TABLE_VENDOR,$vendorData);

					$vendor = $insertpeopleid ;

					// Add address data in address table

			    $addressData = array(	

						'AddressLine1'=>$this->input->post('AddressLine1'), 

						'AddressLine2 '=>$this->input->post('AddressLine2'),

						'City '=>$this->input->post('City'),

						'State '=>$this->input->post('VendorState'),

						'AddressType '=>'Mailing',

						'Zip '=>$this->input->post('Zip'),

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

			    $address =  $this->UniversalModel->save(TABLE_ADDRESS,$addressData);

			    // Add Address in vendor address table

			    $VenderAddress = array(	

						'VendorID'=>$vendor, 

						'AddressID '=>$address,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

			   $vendoraddress =  $this->UniversalModel->save(TABLE_VENDOR_ADDRESS,$VenderAddress);

			   

			   // Add Phone Number

			   $phone_number = str_replace("(","",$this->input->post('phone_number'));

				$phone_number = str_replace(")","",$phone_number);

				$phone_number_array = explode("-",$phone_number);

				$areacode = $phone_number_array[0];		

				$vendor_phone_number = $phone_number_array[1]."-". $phone_number_array[2];

		

				if( $phone_number_array[1]!="" &&  $phone_number_array[2] !="") {

						$phone_number_data = array(									

									'CountryCode'=>getCountryCode(), 

									'AreaCode '=>$areacode,

									'Name '=>'',

									'Number'=>$vendor_phone_number,

									'PhoneType'=>'Office',

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);

						$phone_number_id =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$phone_number_data);

						// Insert data in vendor phone table

						$vendor_phone_number = array(	

									'VendorID'=>$vendor, 

									'PhoneNumberID '=>$phone_number_id,

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);

						$vendorphone =  $this->UniversalModel->save(TABLE_VENDOR_PHONE,$vendor_phone_number);

					}



		}else if($this->input->post('PeopleType')=='Salesperson' || $this->input->post('PeopleType')=='SubContractor' || $this->input->post('PeopleType')=='Manager' || $this->input->post('PeopleType')=='InsuranceAdjustor' ){

						$dateofhire = date($this->config->item('sitedatedbrev'));

						$personData = array(	

							'FirstName'=>$this->input->post('FirstName'),

	                        'LastName'=>$this->input->post('LastName'),

							'CompanyID'=>$company->ID,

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

						$personAddressData = array();

						$personPhoneData = array();

						$personPhoneData['PhoneNumber'] = $this->input->post('person_phone_number');

						

						$personAddressData['AddressLine1'] = $this->input->post('Address1');

						$personAddressData['AddressLine2'] = $this->input->post('Address2');

						$personAddressData['City'] = $this->input->post('City');

						$personAddressData['State'] = $this->input->post('State');

						$personAddressData['Zip'] = $this->input->post('Zip');

						$personAddressData['AddressType'] = 'Mailing';

						$this->savePersonAddress($person,$personAddressData);

						$this->savePersonPhone($person,$personPhoneData);

				if($this->input->post('PeopleType')=='Salesperson'){				

						$personCommissionData = array();

						$personCommissionData['CommissionOnProfit'] = $this->input->post('CommissionOnProfit');

						$personCommissionData['CommissionOnGross'] = $this->input->post('CommissionOnGross');	

						$personCommissionData['ManagementFee'] = $this->input->post('ManagementFee');	

						$personCommissionData['OverheadCosts'] = $this->input->post('OverheadCosts');	

						$personCommissionData['DrawOnClientPayments'] = $this->input->post('DrawOnClientPayments');	

						$personCommissionData['DrawOnContractAmount'] = $this->input->post('DrawOnContractAmount');	

						$personCommissionData['FlatCommOnProfit'] = $this->input->post('FlatCommOnProfit');	

						$personCommissionData['FlatCommOnGross'] = $this->input->post('FlatCommOnGross');	

						$personCommissionData['FlatDrawOnContractAmount'] = $this->input->post('FlatDrawOnContractAmount');	

						$personCommissionData['FlatOverheadCosts'] = $this->input->post('FlatOverheadCosts');

						$personCommissionData['FlatDrawOnClientPayments'] = $this->input->post('FlatDrawOnClientPayments');

						$this->savePersonCommission($person,$personCommissionData,COMPANY_ROLE_SALEPERSON);

							$insertpeopleid = $person;

				}elseif($this->input->post('PeopleType')=='SubContractor'){

							//$insertpeopleid =  $this->UniversalModel->save(TABLE_MANAGER,$this->data);

								$Person_Role = array(

								'CompanyRoleID '=>COMPANY_ROLE_SUBCONTRACTOR,

								'PersonId'=>$person,			

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId

								);

							$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);

							$insertpeopleid = $person;

						}elseif($this->input->post('PeopleType')=='Manager'){

								$Person_Role = array(

								'CompanyRoleID '=>COMPANY_ROLE_MANAGER,

								'PersonId'=>$person,			

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId

								);

							$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);

							$insertpeopleid = $person;

						}elseif($this->input->post('PeopleType')=='InsuranceAdjustor'){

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

								$insertpeopleid = $person;

							$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);

						}	

				}

				

				echo $insertpeopleid;

				

	}

	/**

	* Function Name - autocomplete()

	* Function Description  -   Auto Complete Jobs

	*/	

	public function autocomplete(){

		if($this->input->post('assign_user') || $this->input->post('assign_user') || $this->input->post('job_no') ){

			//echo "fdfd";

			$searchData = array();

			$data = array();

			$searchData['Name'] = $this->input->post('job_name');	

			$searchData['JobNumber'] = $this->input->post('job_no');			

			$jobRecords = $this->JobModel->searchJob($searchData,0,AUTO_COMPLETE_MAX);	



			$i = 0;

			foreach($jobRecords as $record){				

				$data[$i]['Name'] = htmlspecialchars_decode($record['Name']);

				$data[$i]['JobNumber'] =  htmlspecialchars_decode($record['JobNumber']);

				$i++;				

			}	

			echo json_encode($data);

		}

	}

	

	

	

	

	

	/**

	* Function Name - auto_complete_client()

	* Function Description  -   Auto Complete Client 

	*/	

	public function auto_complete_client(){

		//if($this->input->post('job_client') || $this->input->post('client_first_name') ||  $this->input->post('client_last_name') ||   $this->input->post('client_email_address') ){

			$searchData = array();

			$data = array();

			$searchData['Name'] = $this->input->post('job_client');		

			$searchData['FirstName'] = $this->input->post('client_first_name');			

			$searchData['LastName'] = $this->input->post('client_last_name');

			$searchData['Email'] = $this->input->post('client_email_address');

			if($this->input->post('activejobclient')=='yes'){

			$searchData['activejobclient'] = $this->input->post('activejobclient');

			}

			

			$jobRecords = $this->JobModel->SearchClient($searchData,0);

			$i = 0;

			foreach($jobRecords as $record){

				$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);

				$data[$i]['FirstName'] = htmlspecialchars_decode($record['FirstName']);

				$data[$i]['LastName'] = htmlspecialchars_decode($record['LastName']);

				$data[$i]['Email'] = htmlspecialchars_decode($record['Email']);

				$data[$i]['ClientID'] =  htmlspecialchars_decode($record['ClientID']);

				$i++;				

			}	

			echo json_encode($data);

		//}

	}



	/**

	* Function Name - auto_complete_job

	* Function Description  -   Auto Complete Jobs 

	*/	

	public function auto_complete_job()

	{

		// echo 'df';

		//if($this->input->post('job_client') || $this->input->post('client_first_name') ||  $this->input->post('client_last_name') ||   $this->input->post('client_email_address') ){

		// echo '<pre>'; print_r($this->session->userdata['CompanyID']); die;

			// $searchData = array();

			// $UserId =$this->session();

			$data = array();

			$companyID = $this->session->userdata['CompanyID'];

			$searchData = $this->input->post('job_client');

			// if($this->input->post('activejobclient')=='yes'){

			// 	$searchData['activejobclient'] = $this->input->post('activejobclient');

			// }

			$jobRecords = $this->JobModel->getFinanceJobRecords($searchData, $companyID);

			// echo '<pre>'; print_r($jobRecords); die;

			$i = 0;

			foreach($jobRecords as $record){

				// $data[$i]['Name'] = htmlspecialchars_decode($record['JobPreset']).'-'.htmlspecialchars_decode($record['JobNumber']);

				$data[$i]['Name'] = htmlspecialchars_decode($record['JobNumber']);

				$data[$i]['ClientID'] =  htmlspecialchars_decode($record['ClientID']);

				$i++;

			}

			echo json_encode($data);

		//}

	}





	/**

	* Function Name - auto_complete_sales_rep()

	* Function Description  -   Auto Complete Client 

	*/	

	public function auto_complete_sales_rep(){

		//if($this->input->post('job_client') || $this->input->post('client_first_name') ||  $this->input->post('client_last_name') ||   $this->input->post('client_email_address') ){

			$searchData = array();

			$data = array();

			$searchData['Name'] = $this->input->post('repname');	

			

			if($searchData['Name'] == '' && $this->input->post('job_client')!=''){

			$searchData['Name'] = $this->input->post('job_client');

			}

			

			$jobRecords = $this->data['Salesperson'] = $this->JobModel->getSalesperson($offset = '',$num = '', $order_by = '',$searchData);

			$i = 0;

			foreach($jobRecords as $record){

				$data[$i]['Name'] = htmlspecialchars_decode($record['SalePersonName']);

				$data[$i]['FirstName'] = htmlspecialchars_decode($record['FirstName']);

				$data[$i]['LastName'] = htmlspecialchars_decode($record['LastName']);

				$data[$i]['RepID'] =  htmlspecialchars_decode($record['PersonID']);

				$i++;				

			}	

			echo json_encode($data);

		//}

	}

	

	/**

	* Function Name - documents()

	* Function Description  -   Show All Jobs Documents (Search and Sort)

	*/	

	public function documents(){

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

		$config['base_url']= base_url().'/jobs/documents'.$SearchPaging."&pagingtype=individual";

		$this->data['SearchPaging'] = $SearchPaging;

		// Job Documents paging Records

		$DocumentRecords = $this->JobModel->getAllJobDocument($offset,$config['per_page'],$orderBy ,$_GET);

		$config['total_rows'] = count($this->JobModel->getAllJobDocument('','','',$_GET));	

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

		$CompanyDocumentRecords = $this->JobModel->getAllCompanyDocument($offsetcompany,$config['per_page'],$orderBy ,$_GET);

		$config['base_url']= base_url().'/jobs/documents'.$SearchPagingCompany."&pagingtype=company"; 

		$config['total_rows'] = count($this->JobModel->getAllCompanyDocument('','','',$_GET));	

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

		$this->load->view('jobs/documents/index',$this->data);



	}

	/**

	* Function Name - index()

	* Function Description  -   Show All Jobs Documents (Search and Sort)

	*/	

	public function uniqueJobNumber(){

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

		if($query->num_rows() > 0 ){ 

			echo  'true' ;	

		}else{

			echo  'false' ;

		}

	}

	

	/**

	* Function Name - getJobAddressMarker()

	* Function Description  -   get all address of jobs

	*/	

	function getJobAddressMarker($data){

		if(!empty($data)){

			$i=0;

			foreach($data as $job){

					if($job['Lat'] != "" && $job['Lng'] !="" ){

						//print_r($LntLng);

						$datas['lat']=$job['Lat'];

						$datas['lon']=$job['Lng'];

						$datas['title']=addslashes($job['ClientName']);

						if($job['ClientPayment']) {$ClientPayment=$job['ClientPayment']; } else { $ClientPayment='0.00';}

						//job status

						$JobStatus = $this->JobModel->getJobStatus();

						if(!empty($JobStatus)) {

							foreach($JobStatus as $status) { 

								if( $job['JobStatus_ID']==$status['JobStatusID']){

									$JobStatusTitle=$status['JobStatusName'];

								}

							}

						}

						if($job['City']){

							$jobCity=$job['City'];

						}else{

							//$jobCity='';

						}

						if($job['Zip']){

							$jobZip=$job['Zip'];

						}else{

							//$jobZip='';

						}

						if($job['State']){

							$jobState=$job['State'];

						}else{

							//$jobState='';

						}

						if($job['AddressLine1']){

							$AddressLine1=$job['AddressLine1'];

						}else{

							//$AddressLine1='';

						}

						if($job['AddressLine2']){

							$AddressLine2=$job['AddressLine2'];

						}else{

							//$AddressLine2='';

						}

						

						$datas['html']="";

						if($job['ClientName'] !="")

						$datas['html']="<label><b>Client:</b>".$job['ClientName']."</label>";

						

						if($job['SalePersonName'] !="")

						$datas['html'].="<label><b>Sales Rep:</b>". $job['SalePersonName']."</label>";

						

						if($job['ContractAmount'] !="")

						$datas['html'].="<label><b>Contract:</b>$". $job['ContractAmount']."</label>";

						

						if($ClientPayment !="")

						$datas['html'].="<label><b>Paid:</b>$". $ClientPayment."</label>";

						

						if($JobStatusTitle !="")

						$datas['html'].="<label><b>Status:</b>". $JobStatusTitle."</label>";

						

						$datas['html'].="<label><b>Address:</b>";

						

						if($AddressLine2 !="")

						$datas['html'].= $AddressLine2.",";

						

						if($AddressLine1 !="")

						$datas['html'].=$AddressLine1.",";

						

						if($jobCity !="")

						$datas['html'].=$jobCity.",";

						

						if($jobState !="")

						$datas['html'].=$jobState." ";

						

						if($jobZip !="")

						$datas['html'].=$jobZip;

						

						$datas['html'].="</label>";

						

						//print_r($job['ID']);	

						$datas['html'].="<label><a href='/view-job/".$job['ID']."' >View Job</a></label>";

						

						$datas['show_infowindow']=true;

						$final[$i]=$datas;

						

					}else{

						$datas['lat']='';

						$datas['lon']='';

						$datas['title']='';

						$datas['html']='';

						$datas['show_infowindow']=false;

						$final[$i]=$datas;

					}

					$i++;

				}

				if($this->input->get('routeJObId')){

					if(!empty($final)){

						echo json_encode($final);die;

					}else{

						echo "false";die;

					}

				}else{

					return json_encode($final,JSON_HEX_APOS);

				}

		}

			

	}

	

	/**

	* Function Name - getLnt()

	* Function Description  -   get lat long with zip

	*/	

	function getLnt($zip,$city,$state,$add1,$add2){

		$address="";

		if(!empty($add1)){

			//$address[]=urlencode($add1);

			$address[]=$add1;

		}

		if(!empty($add2)){

			//$address[]=urlencode($add2);

			$address[]=$add2;

		}

		if(!empty($city)){

			//$address[]=urlencode($city);

			$address[]=$city;

		}

		if(!empty($state)){

			//$address[]=urlencode($state);

			$address[]=$state;

		}

		if(!empty($zip)){

			//$address[]=urlencode($zip);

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

	

public function show_free_user_message(){

		$type = $this->input->post('type');

		if($type=='Job'){

			$msgTitle = "Add Job";

		}elseif($type=='Vendor'){

			$msgTitle = "Add Vendor";

		}elseif($type=='Client'){

			$msgTitle = "Add Client";

		}elseif($type=='Salesperson'){

			$msgTitle = "Add SalesPerson";

		}elseif($type=='People'){

			$msgTitle = "Add People";

		}elseif($type=='Insurance'){

			$msgTitle = "Add INSURANCE ADJUSTOR";

		}else {

			$msgTitle = "";

		}

		

		$msgContent = "Please Upgrade Your Plan.";

		$this->data['msgTitle'] = $msgTitle;

		$this->data['msgContent'] = $msgContent;

		

		$this->load->viewblank('jobs/free-user-message',$this->data);

	}

	

	/*get notes according to jobID

					getJobNotes()

				*/

	public function getJobNotes($id=''){

					$Notes = $this->JobModel->getNotesDetails('',$id);//get job model

					$data='';

					if(isset($Notes) && $Notes!="") {

						

						foreach($Notes as $record) {

							$data.='<tr>

			                <td width="25%"><div>'.$record['Note'].'</div></td>

			                <td width="16%">'.mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt'])).'</td>

			                <td width="16%">'.mdate('%g:%i %A',strtotime($record['CreatedAt'])).'</td>

			                <td width="17%">'.$record['FirstName']. " ".$record['LastName'].'</td>

			              </tr>';

						}

						echo $data;die;

					}

				

	}

	public function getPaymentNote($id=''){

					$Notes = $this->JobModel->getPaymentNotesDetails($id);

					

					$data='';

					if(isset($Notes) && $Notes!="") {

						

						foreach($Notes as $record) {

						if($record['Note']!="") {

						

						$data.='<tr>

			                <td width="25%"><div>'.$record['Note'].'</div></td>

			                <td width="16%">'.mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt'])).'</td>

			                <td width="16%">'.mdate('%g:%i %A',strtotime($record['CreatedAt'])).'</td>

			                <td width="17%">'.$record['Username'].'</td>

			              </tr>';

						}

							

						}

						echo $data;die;

					}

				

	}

	

		

		/*get last client paymentt

		  getLastClientPayment()

		*/

		function getLastClientPayment($id=''){

			$payment = $this->JobModel->getLastClientPayment($id);//get job model

			if($payment){

				//echo "<pre>";print_r($payment);die;

				$date=mdate($this->config->item('dateFormatString'),strtotime($payment['Date']));

				$CheckNum=$payment['CheckNum'];

				$Amount=$payment['Amount'];

				$ID=$payment['ID'];

				$editUrl="'".base_url()."Jobpayment/edit/".$ID."?from=viewjob&amp;param=9"."'";

				$deleteUrl="'".base_url()."Jobpayment/delete/".$ID."?from=viewjob&amp;param=9"."'";

				$paymentId="'".$payment['ID']."'";

				$htmlNote = '';

				$tdClass = 'emptyNotesTd';

				 if(!empty($payment['Note']) && $payment['Note']!=""){

					$tdClass = 'notesHtmlClone';

					 $htmlNote = '<a class="nocolor" onclick="getPaymentNote('.$payment['ID'].')" href="javascript:void(0);" data-toggle="tooltip"><span class="counter_note"><label>1</label><img src="'.SITE_THEME.'default/assets/images/note_icon_job.png" width="30" height="30"/></span></a>';

				  }

			

				echo '<tr>

					<td>'.$date.'</td>

					<td>'.$CheckNum.'</td>

					<td class="col-md-25" style="text-align:right;">$'.$Amount.'</td>

					<td class="'.$tdClass.'">'.$htmlNote.'</td>

					<td><a href="javascript:void(0);" onclick="editClientPayment('.$editUrl.',`Edit Client Payment`,`jobViewClientPayment`,'.$paymentId.',this);" class="editAction"><span class="fa fa-edit table_ico yellow_ico"></span></a><a href="javascript:void(0);" class="deleteAction" onclick="deleteSlidePayment(this,'.$deleteUrl.');"><span class="fa fa-close table_ico red_ico"></span></a>

					</td>

				</tr>';

				

					echo '<input type="hidden" id="checknum_jobViewClientPayment_'.$payment['ID'].'" value="'.$payment['PaymentTypeID'].'"/>';

				

				echo '<input type="hidden" id="account_type_jobViewClientPayment_'.$payment['ID'].'" value="'.$payment['AccountID'].'"/>';

				

				die;

			}

		}

		

		/*get last material payment

		  getLastClientPayment()

		*/

		function getLastMaterialPayment($id=''){

			

			$payment = $this->JobModel->getLastMaterialPayment($id);//get job model

			//echo "<pre>";print_r($payment);die;

			if($payment){

				//echo "<pre>";print_r($payment);die;

				$date=mdate($this->config->item('dateFormatString'),strtotime($payment['Date']));

				$CheckNum=$payment['CheckNum'];

				$Amount=$payment['Amount'];

				$Name=$payment['Name'];

				$ID=$payment['ID'];

				$editUrl="'".base_url()."Jobpayment/edit/".$ID."?from=viewjob&amp;param=7"."'";

				$deleteUrl="'".base_url()."Jobpayment/delete/".$ID."?from=viewjob&amp;param=7"."'";

				$paymentId="'".$payment['ID']."'";

				echo '<tr>

					<td>'.$date.'</td>

					<td>'.$CheckNum.'</td>

					<td class="col-md-25">'.$Name.'</td>

					<td class="col-md-25" style="text-align:right;">$'.$Amount.'</td>

					<td>        

						<a href="javascript:void(0);" onclick="editClientPayment('.$editUrl.',`Edit Material Payment`,`materialpayment`,'.$paymentId.',this);" class="editAction"><span class="fa fa-edit table_ico yellow_ico"></span></a>

						<a href="javascript:void(0);" class="deleteAction" onclick="deleteSlidePayment(this,'.$deleteUrl.');"><span class="fa fa-close table_ico red_ico"></span></a>

					</td>

				</tr>';

				if($payment['CheckNum']){ 

					echo '<input type="hidden" id="checknum_materialpayment_'.$payment['ID'].'" value="1"/>';

				}else{

					echo '<input type="hidden" id="checknum_materialpayment_'.$payment['ID'].'" value="0"/>';

				}

				echo '<input type="hidden" id="paidto_materialpayment_'.$payment['ID'].'" value="'.$payment['Name'].'"/>';

				echo '<input type="hidden" id="account_materialpayment_'.$payment['ID'].'" value="'.$payment['account_name'].'"/>';

				echo '<input type="hidden" id="account_type_materialpayment_'.$payment['ID'].'" value="'.$payment['AccountID'].'"/>';die;

				

			}

		}

		

		/*get last contractor payment

		  getLastContractorPayment()

		*/

		function getLastContractorPayment($id=''){

			

			$payment = $this->JobModel->getLastContractorPayment($id);//get job model

			//echo "<pre>";print_r($payment);die;

			if($payment){

				//echo "<pre>";print_r($payment);die;

				$date=mdate($this->config->item('dateFormatString'),strtotime($payment['Date']));

				$CheckNum=$payment['CheckNum'];

				$Amount=$payment['Amount'];

				$Name=$payment['Name'];

				$ID=$payment['ID'];

				$editUrl="'".base_url()."Jobpayment/edit/".$ID."?from=viewjob&amp;param=3"."'";

				$deleteUrl="'".base_url()."Jobpayment/delete/".$ID."?from=viewjob&amp;param=3"."'";

				$paymentId="'".$payment['ID']."'";

				echo '<tr>

					<td>'.$date.'</td>

					<td>'.$CheckNum.'</td>

					<td class="col-md-25">'.$Name.'</td>

					<td class="col-md-25" style="text-align:right;">$'.$Amount.'</td>

					<td>        

						<a href="javascript:void(0);" onclick="editClientPayment('.$editUrl.',`Edit Labor Payment`,`laborpayment`,'.$paymentId.',this);" class="editAction"><span class="fa fa-edit table_ico yellow_ico"></span></a>

						<a href="javascript:void(0);" class="deleteAction" onclick="deleteSlidePayment(this,'.$deleteUrl.');"><span class="fa fa-close table_ico red_ico"></span></a>

					</td>

				</tr>';

				if($payment['CheckNum']){ 

					echo '<input type="hidden" id="checknum_laborpayment_'.$payment['ID'].'" value="1"/>';

				}else{

					echo '<input type="hidden" id="checknum_laborpayment_'.$payment['ID'].'" value="0"/>';

				}

				echo '<input type="hidden" id="paidto_laborpayment_'.$payment['ID'].'" value="'.$payment['Name'].'"/>';

				echo '<input type="hidden" id="account_laborpayment_'.$payment['ID'].'" value="'.$payment['account_name'].'"/>';

				echo '<input type="hidden" id="account_type_laborpayment_'.$payment['ID'].'" value="'.$payment['AccountID'].'"/>';die;

			}

		}

		

		/*get last Miscellaneous payment

		  getLastMiscellaneousPayment()

		*/

		function getLastMiscellaneousPayment($id=''){

			

			$payment = $this->JobModel->getLastMiscellaneousPayment($id);//get job model

			//echo "<pre>";print_r($payment);die;

			if($payment){

				//echo "<pre>";print_r($payment);die;

				$date=mdate($this->config->item('dateFormatString'),strtotime($payment['Date']));

				$CheckNum=$payment['CheckNum'];

				$Amount=$payment['Amount'];

				$Name=$payment['Name'];

				$ID=$payment['ID'];

				$editUrl="'".base_url()."Jobpayment/edit/".$ID."?from=viewjob&amp;param=8"."'";

				$deleteUrl="'".base_url()."Jobpayment/delete/".$ID."?from=viewjob&amp;param=8"."'";

				$paymentId="'".$payment['ID']."'";

				echo '<tr>

					<td>'.$date.'</td>

					<td>'.$CheckNum.'</td>

					<td class="col-md-25">'.$Name.'</td>

					<td class="col-md-25" style="text-align:right;">$'.$Amount.'</td>

					<td>        

						<a href="javascript:void(0);" onclick="editClientPayment('.$editUrl.',`Edit Miscellaneous Payment`,`miscellaneousPayment`,'.$paymentId.',this);" class="editAction"><span class="fa fa-edit table_ico yellow_ico"></span></a>

						<a href="javascript:void(0);" class="deleteAction" onclick="deleteSlidePayment(this,'.$deleteUrl.');"><span class="fa fa-close table_ico red_ico"></span></a>

					</td>

				</tr>';

				if($payment['CheckNum']){ 

					echo '<input type="hidden" id="checknum_miscellaneousPayment_'.$payment['ID'].'" value="1"/>';

				}else{

					echo '<input type="hidden" id="checknum_miscellaneousPayment_'.$payment['ID'].'" value="0"/>';

				}

				echo '<input type="hidden" id="paidto_miscellaneousPayment_'.$payment['ID'].'" value="'.$payment['Name'].'"/>';

				echo '<input type="hidden" id="account_miscellaneousPayment_'.$payment['ID'].'" value="'.$payment['account_name'].'"/>';

				echo '<input type="hidden" id="account_type_miscellaneousPayment_'.$payment['ID'].'" value="'.$payment['AccountID'].'"/>';die;

			}

		}

		

		

		/*get last Sales Rep payment

		  getLastSalesRepPayment()

		*/

		function getLastSalesRepPayment($id=''){

			

			$payment = $this->JobModel->getLastSalesRepPayment($id);//get job model

			//echo "<pre>";print_r($payment);die;

			if($payment){

				//echo "<pre>";print_r($payment);die;

				$date=mdate($this->config->item('dateFormatString'),strtotime($payment['Date']));

				$CheckNum=$payment['CheckNum'];

				$Amount=$payment['Amount'];

				$Name=$payment['Name'];

				$ID=$payment['ID'];

				$editUrl="'".base_url()."Jobpayment/edit/".$ID."?from=viewjob&amp;param=1"."'";

				$deleteUrl="'".base_url()."Jobpayment/delete/".$ID."?from=viewjob&amp;param=1"."'";

				$paymentId="'".$payment['ID']."'";

				echo '<tr>

					<td>'.$date.'</td>

					<td>'.$CheckNum.'</td>

					<td class="col-md-25">'.$Name.'</td>

					<td class="col-md-25" style="text-align:right;">$'.$Amount.'</td>

					<td>        

						<a href="javascript:void(0);" onclick="editClientPayment('.$editUrl.',`Edit Rep Payment`,`salespayment`,'.$paymentId.',this);" class="editAction"><span class="fa fa-edit table_ico yellow_ico"></span></a>

						<a href="javascript:void(0);" class="deleteAction" onclick="deleteSlidePayment(this,'.$deleteUrl.');"><span class="fa fa-close table_ico red_ico"></span></a>

					</td>

				</tr>';

				if($payment['CheckNum']){ 

					echo '<input type="hidden" id="checknum_salespayment_'.$payment['ID'].'" value="1"/>';

				}else{

					echo '<input type="hidden" id="checknum_salespayment_'.$payment['ID'].'" value="0"/>';

				}

				echo '<input type="hidden" id="paidto_salespayment_'.$payment['ID'].'" value="'.$payment['Name'].'"/>';

				echo '<input type="hidden" id="account_salespayment_'.$payment['ID'].'" value="'.$payment['account_name'].'"/>';

				echo '<input type="hidden" id="account_type_salespayment_'.$payment['ID'].'" value="'.$payment['AccountID'].'"/>';die;

			}

		}

		

		

		/*get last Sales Rep payment

		  getLastManager()

		*/

		function getLastManager($id=''){

			

			$payment = $this->JobModel->getLastManager($id);//get job model

			//echo "<pre>";print_r($payment);die;

			if($payment){

				//echo "<pre>";print_r($payment);die;

				$date=mdate($this->config->item('dateFormatString'),strtotime($payment['Date']));

				$CheckNum=$payment['CheckNum'];

				$Amount=$payment['Amount'];

				$Name=$payment['Name'];

				$ID=$payment['ID'];

				$editUrl="'".base_url()."Jobpayment/edit/".$ID."?from=viewjob&amp;param=2"."'";

				$deleteUrl="'".base_url()."Jobpayment/delete/".$ID."?from=viewjob&amp;param=2"."'";

				$paymentId="'".$payment['ID']."'";

				echo '<tr>

					<td>'.$date.'</td>

					<td>'.$CheckNum.'</td>

					<td class="col-md-25">'.$Name.'</td>

					<td class="col-md-25" style="text-align:right;">$'.$Amount.'</td>

					<td>        

						<a href="javascript:void(0);" onclick="editClientPayment('.$editUrl.',`Edit Manager Payment`,`managerpayment`,'.$paymentId.',this);" class="editAction"><span class="fa fa-edit table_ico yellow_ico"></span></a>

						<a href="javascript:void(0);" class="deleteAction" onclick="deleteSlidePayment(this,'.$deleteUrl.');"><span class="fa fa-close table_ico red_ico"></span></a>

					</td>

				</tr>';

				if($payment['CheckNum']){ 

					echo '<input type="hidden" id="checknum_managerpayment_'.$payment['ID'].'" value="1"/>';

				}else{

					echo '<input type="hidden" id="checknum_managerpayment_'.$payment['ID'].'" value="0"/>';

				}

				echo '<input type="hidden" id="paidto_managerpayment_'.$payment['ID'].'" value="'.$payment['Name'].'"/>';

				echo '<input type="hidden" id="account_managerpayment_'.$payment['ID'].'" value="'.$payment['account_name'].'"/>';

				echo '<input type="hidden" id="account_type_managerpayment_'.$payment['ID'].'" value="'.$payment['AccountID'].'"/>';die;

			}

		}

		

		//get last edited record 

		function getEditedClientPayment($id='',$title=''){

			$title = urldecode($title);

			switch($title){

				case'Edit Client Payment':

				$this->getLastClientPayment($id);//get job model

				break;

				case'Edit Material Payment':

				$this->getLastMaterialPayment($id);//get job model

				break;

				case'Edit Manager Payment':

				$this->getLastManager($id);//get job model

				break;

				case'Edit Rep Payment':

				$this->getLastSalesRepPayment($id);//get job model

				break;

				case'Edit Miscellaneous Payment':

				$this->getLastMiscellaneousPayment($id);//get job model

				break;

				case'Edit Labor Payment':

				$this->getLastContractorPayment($id);//get job model

				break;

			}

		}

		

		/*

			assignedSalesPerson();

			This method assign sales person for that job id

		*/

		function assignedSalesPerson($id=''){

			$this->db->query('SET FOREIGN_KEY_CHECKS=0');

			if($this->input->post('sales_person') && is_array($this->input->post('sales_person')) && count($this->input->post('sales_person')) > 0) {

				$dataforSalesPerson = array();

				$sales_person_input = array_unique($this->input->post('sales_person'));

				foreach($sales_person_input as $salespersonValue){

					if($salespersonValue=='unassigned'){

						if($id!="") {

							$this->db->delete(TABLE_JOB_ASSIGNMENT, array('JobID' => $id,'RoleID'=>COMPANY_ROLE_SALEPERSON)); 

						}

					}else {	

					

						if($salespersonValue!=""){

							$dataforSalesPerson['JobID'] 	=  $id; 

							$dataforSalesPerson['PersonID'] =  $salespersonValue; 

							$dataforSalesPerson['RoleID'] 	= 	COMPANY_ROLE_SALEPERSON; 

							$this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$dataforSalesPerson);

						}

					} 

				}

				echo "saved";die;

			}

		}

		/**

		* Function Name - savePersonAddress()

		* Function Description - Save Person Address

		*/

		function savePersonAddress($person_id,$personData){	

			$UserId =$this->session->userdata('user_id');

				// Add address data in address table

				

			if($person_id!="") {

			    $addressData = array(	

						'AddressLine1'=>$personData['AddressLine1'], 

						'AddressLine2 '=>$personData['AddressLine2'],

						'City '=>$personData['City'],

						'State '=>$personData['State'],

						'AddressType '=>$personData['AddressType'],

						'Zip '=>$personData['Zip'],

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

			    $address =  $this->UniversalModel->save(TABLE_ADDRESS,$addressData);

			    // Add Address in vendor address table

			    $personAddress = array(	

						'PersonID'=>$person_id, 

						'AddressID '=>$address,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

			    $this->UniversalModel->save(TABLE_PERSON_ADDRESS,$personAddress);

			}	

		}



		/**

		* Function Name - savePersonPhone()

		* Function Description - Save Person Commission

		*/	

		function savePersonPhone($person_id,$phoneData){	

			$UserId =$this->session->userdata('user_id');

				// Add address data in address table

				

			if($person_id!="") {

			

				$phone_number = str_replace("(","",$phoneData['PhoneNumber']);

				$phone_number = str_replace(")","",$phone_number);

				$phone_number_array = explode("-",$phone_number);

				$areacode = $phone_number_array[0];		

				$person_phone_number = $phone_number_array[1]."-". $phone_number_array[2];

		

				if( $phone_number_array[1]!="" &&  $phone_number_array[2] !="") {

						$phone_number_data = array(									

									'CountryCode'=>getCountryCode(), 

									'AreaCode '=>$areacode,

									'Name '=>'',

									'Number'=>$person_phone_number,

									'PhoneType'=>'Office',

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);

						$phone_number_id =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$phone_number_data);

						// Insert data in vendor phone table

						$person_phone_number = array(	

									'PersonID'=>$person_id, 

									'PhoneID '=>$phone_number_id,

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);

						$this->UniversalModel->save(TABLE_PERSON_PHONE,$person_phone_number);

				}

			   

			}	

		}

		

	/**

	* Function Name - savePersonCommission()

	* Function Description - Save Person Commission

	*/	

	function savePersonCommission($person_id,$CommissionData,$person_type){	

			$UserId =$this->session->userdata('user_id');

			if($person_id!="" && $person_type!=""){			

				$FlatCommOnProfit    =   str_replace("$",'',trim($CommissionData['FlatCommOnProfit']));

				$FlatCommOnGross    =   str_replace("$",'',trim($CommissionData['FlatCommOnGross']));			

				$FlatDrawOnClientPayments    =   str_replace("$",'',trim($CommissionData['FlatDrawOnClientPayments']));

				$FlatDrawOnContractAmount    =   str_replace("$",'',trim($CommissionData['FlatDrawOnContractAmount']));

				$FlatOverheadCosts    =   str_replace("$",'',trim($CommissionData['FlatOverheadCosts']));

				$CommissionOnProfit    =   str_replace("%",'',trim($CommissionData['CommissionOnProfit']));

				$CommissionOnGross    =   str_replace("%",'',trim($CommissionData['CommissionOnGross']));

				$ManagementFee    =   str_replace("%",'',trim($CommissionData['ManagementFee']));

				$DrawOnClientPayments    =   str_replace("%",'',trim($CommissionData['DrawOnClientPayments']));

				$DrawOnContractAmount    =   str_replace("%",'',trim($CommissionData['DrawOnContractAmount']));

				$OverheadCosts    =   str_replace("%",'',trim($CommissionData['OverheadCosts']));

				

				$CommissionOnProfit =  default_var_value($CommissionOnProfit,'0.00');

				$CommissionOnGross =  default_var_value($CommissionOnGross,'0.00');

				$ManagementFee =  default_var_value($ManagementFee,'0.00');

				$DrawOnClientPayments =  default_var_value($DrawOnClientPayments,'0.00');

				$DrawOnContractAmount =  default_var_value($DrawOnContractAmount,'0.00');

				$OverheadCosts =  default_var_value($OverheadCosts,'0.00');			

				$FlatCommOnProfit =  default_var_value($FlatCommOnProfit,'0.00');

				$FlatCommOnGross =  default_var_value($FlatCommOnGross,'0.00');

				$FlatDrawOnClientPayments =  default_var_value($FlatDrawOnClientPayments,'0.00');

				$FlatDrawOnContractAmount =  default_var_value($FlatDrawOnContractAmount,'0.00');

				$FlatOverheadCosts =  default_var_value($FlatOverheadCosts,'0.00');

				$payment_commission_data = array(

									'CommissionOnProfit'=>trim($CommissionOnProfit), 

									'CommissionOnGross'=>trim($CommissionOnGross),

									'ManagementFee'=>trim($ManagementFee),

									'OverheadCosts'=>trim($OverheadCosts),

									'DrawOnClientPayments'=>trim($DrawOnClientPayments),

									'DrawOnContractAmount'=>trim($DrawOnContractAmount),

									'FlatCommOnProfit'=>trim($FlatCommOnProfit), 

									'FlatCommOnGross'=>trim($FlatCommOnGross),

									'FlatDrawOnContractAmount'=>trim($FlatDrawOnContractAmount),

									'FlatOverheadCosts'=>trim($FlatOverheadCosts),

									'FlatDrawOnClientPayments'=>trim($FlatDrawOnClientPayments),

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

							);

									

							

							

					$payment_commission_data  =  array_map('trim', $payment_commission_data);

					$PaymentSettingID =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$payment_commission_data);

				

				

				

				// Insert data in sales person table	

				 if($person_type == COMPANY_ROLE_SALEPERSON){

					$sale_person_data = array(

							'PersonID'=>$person_id, 

							'PaymentSettingsID '=>$PaymentSettingID,

							'CreatedBy'=>$UserId,

							'UpdatedBy'=>$UserId

							);

					$salesperson =  $this->UniversalModel->save(TABLE_SALESPERSON,$sale_person_data);

				 }

					$personRole = array(

							'CompanyRoleID '=>$person_type,

							'PersonId'=>$person_id,

							'PaymentSettingID'=>$PaymentSettingID,

							'CreatedBy'=>$UserId,

							'UpdatedBy'=>$UserId

							);

					$this->UniversalModel->save(TABLE_PERSON_ROLE,$personRole);

					return $PaymentSettingID;

		}	

				

	}

	

	/********************************

	 * function name: client_export_payment()

	 * function description: client export functionality

	********************************/

	

	function client_export_payment($jobentityid)

	{

		 header("Content-Type: text/csv");

         header('Content-disposition: attachment;filename=clientPayment.csv');

	     $clientPayment=$this->JobModel->getClientPayment($jobentityid);

	     $headerlines=$clientPayment[0];

	     $header=array();

	     $output="";

	     foreach($headerlines as $headkey=>$headerline)

	     {

			 

			  array_push($header,$headkey);

	     }

	     

	     $fp = fopen("php://output", "w");

		 fputcsv ($fp, $header, ",");

	    

	     foreach($clientPayment as $payment)

	     {			 

			 fputcsv($fp, $payment, ","); 

			 

		 }

	     

	      close($fp);

		

		

	}

	

	/********************************

	 * function name: material_export_payment()

	 * function description: vendor export functionality

	********************************/

	

	function material_export_payment($jobentityid)

	{

		

		 header("Content-Type: text/csv");

         header('Content-disposition: attachment;filename=vendorPayment.csv');

	     $vandorPayment=$this->JobModel->getVendorPayment($jobentityid);

	     

	     $headerlines=$vandorPayment[0];

	     $header=array();

	     $output="";

	     foreach($headerlines as $headkey=>$headerline)

	     {

			 

			  array_push($header,$headkey);

	     }

	     

	     $fp = fopen("php://output", "w");

		 fputcsv ($fp, $header, ",");

	    

	     foreach($vandorPayment as $payment)

	     {			 

			 fputcsv($fp, $payment, ","); 

			 

		 }

	     

	      close($fp);

		

    }	

    

   

	/********************************

	 * function name: labor_export_payment()

	 * function description: vendor export functionality

	********************************/

	

	function labor_export_payment($jobentityid)

	{

		

		 header("Content-Type: text/csv");

         header('Content-disposition: attachment;filename=laborPayment.csv');

	     $laborPayment= $this->JobModel->getSubContractorPayment($jobentityid);

	     

	     $headerlines=$laborPayment[0];

	     $header=array();

	     $output="";

	     foreach($headerlines as $headkey=>$headerline)

	     {

			 

			  array_push($header,$headkey);

	     }

	     

	     $fp = fopen("php://output", "w");

		 fputcsv ($fp, $header, ",");

	    

	     foreach($laborPayment as $payment)

	     {			 

			 fputcsv($fp, $payment, ","); 

			 

		 }

	     

	      close($fp);

		

    }

    

    

	/********************************

	 * function name: miscellaneous_export_payment()

	 * function description: vendor export functionality

	********************************/

	

	function miscellaneous_export_payment($jobentityid)

	{

		

		 header("Content-Type: text/csv");

         header('Content-disposition: attachment;filename=miscellaneousPayment.csv');

	     $MiscellaneousPayment = $this->JobModel->getMiscellaneousPayment($jobentityid);

	     

	     $headerlines=$MiscellaneousPayment[0];

	     $header=array();

	     $output="";

	     foreach($headerlines as $headkey=>$headerline)

	     {

			 

			  array_push($header,$headkey);

	     }

	     

	     $fp = fopen("php://output", "w");

		 fputcsv ($fp, $header, ",");

	    

	     foreach($MiscellaneousPayment as $payment)

	     {			 

			 fputcsv($fp, $payment, ","); 

			 

		 }

	     

	      close($fp);

		

    }	

    

    /********************************

	 * function name: salesrep_export_payment()

	 * function description: vendor export functionality

	********************************/

	

	function salesrep_export_payment($jobentityid)

	{

		

		 header("Content-Type: text/csv");

         header('Content-disposition: attachment;filename=salesPayment.csv');

	     $SalesRepPayment = $this->JobModel->getSalesRepPayment($jobentityid);	     

	     $headerlines=$SalesRepPayment[0];

	     $header=array();

	     $output="";

	     foreach($headerlines as $headkey=>$headerline)

	     {

			 

			  array_push($header,$headkey);

	     }

	     

	     $fp = fopen("php://output", "w");

		 fputcsv ($fp, $header, ",");

	    

	     foreach($SalesRepPayment as $payment)

	     {			 

			 fputcsv($fp, $payment, ","); 

			 

		 }

	     

	      close($fp);

		

    }		

		

	

	 

    /********************************

	 * function name: manager_export_payment()

	 * function description: vendor export functionality

	********************************/

	

	function manager_export_payment($jobentityid)

	{

		

		 header("Content-Type: text/csv");

         header('Content-disposition: attachment;filename=salesPayment.csv');

	     $ManagerPayment = $this->JobModel->getManagerPayment($jobentityid);	     

	     $headerlines=$ManagerPayment[0];

	     $header=array();

	     $output="";

	     foreach($headerlines as $headkey=>$headerline)

	     {

			 

			  array_push($header,$headkey);

	     }

	     

	     $fp = fopen("php://output", "w");

		 fputcsv ($fp, $header, ",");

	    

	     foreach($ManagerPayment as $payment)

	     {			 

			 fputcsv($fp, $payment, ","); 

			 

		 }

	     

	      close($fp);

		

    }	

    

    

    /**********************

     * Function Name: import_payments()

     * Function Description: To  import payments via csv

     ************************/

     

     function import_payments($jobaseid)

     {

		 if($_FILES['import_payment_csv']['name']!='')

		   {

			     $import_file=rand(30000,99999999).$_FILES['import_payment_csv']['name'];

			     $file_tmp_path = $_FILES['import_payment_csv']['tmp_name'];

			     $upload_path   = 'import_csv/'.$import_file; 

                 move_uploaded_file($file_tmp_path, $upload_path);

                 

                               

                 define('CSV_PATH','import_csv/');

                $csv_file = CSV_PATH .$import_file;  

                if (($handle = fopen($csv_file, "r")) !== FALSE) 

                {

					

				   fgetcsv($handle);   

				   while (($data = fgetcsv($handle, 1000, ",")) !== FALSE)

				    {

						$num = count($data);						

						for ($c=0; $c < $num; $c++) {

						  $col[$c] = $data[$c];

						}						

						$import_list[]=$col;

					}				

				}

		   }

		   //pr($import_list); die;

		   $this->data['import_csv_list']=$import_list;	

		   $this->data['jobaseid']=$jobaseid;	   

		   $this->load->viewblank('jobs/import_payments/client_payments',$this->data); 

		 

     }

     

     

     /*************************

      * Function Name: add_import_clientPays()

      * Function Description: Importing data via csv

     **************************/

     

     function add_import_clientPays($jobaseid)

     {

		  

		   $data_list = json_decode($this->input->post('import_data'));

		   $UserId = $this->session->userdata('user_id');

		   $JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE,array('ID'=>$jobaseid));  // get job details

		   $JobInfo = $this->UniversalModel->getRecord(TABLE_JOB,array('JobBaseID'=>$JobBasedata->ID));

		   $entity_data = $this->UniversalModel->getRecord(TABLE_CLIENT,array('ID'=>$JobInfo->ClientID));

		   $paymentEntityType = PAYMENT_ENTITY_TYPE_CLIENT;

		   

		 foreach($data_list as $data_listing)

		 {

			   $PaymentAmountDebit=$data_listing['1'];

			   $paymentDataInsert = array(

			            'LocationID'=>$this->session->userdata('CompanyID'),

						'JobBaseEntityID'=>$JobBasedata->EntityID,

						'Date'=>date($this->config->item('sitedatedbrev'),strtotime($data_listing['0'])),

						'Amount'=>$data_listing['1'],

						'Credit'=>$PaymentAmountCredit,

						'Debit'=>$PaymentAmountDebit,

						'Direction'=>'Received',					

						'Note'=>$data_listing['2'],	

						'EntityID'=>$entity_data->EntityID,

						'EntityType'=>$paymentEntityType,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

					);

					

			$this->db->query('SET FOREIGN_KEY_CHECKS=0');

			$payment =  $this->UniversalModel->save(TABLE_PAYMENT,$paymentDataInsert);	

			$activity_action = 'Added';

			$activity_object =  'Client payments';						

			$activity_type = ACTIVITY_TYPE_CLIENTS_PAYMENT;	

			$activity_object_id =  $payment;

			$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);					

		    $this->session->set_flashdata("message", "Payment saved successfully!");

				

		 }

		  	

	}

	

	

	/***************************

	 * Function Name: export_jobs()

     * Function Description: Get user payments listing

    **************************/

    function export_jobs($acc_id=''){

		/* error_reporting(E_ALL);

		ini_set('display_errors',1); */

		$ptype = '';

		$JobStatus = $this->JobModel->getJobStatus();

		$JobStatusArr = array();

		foreach($JobStatus as $status) { 

			$JobStatusArr[$status['JobStatusID']] = $status['JobStatusName'];

			}

					  

		$filterText = '';

		$textSep = '';

		if(isset($_GET["SSstart_date"]) && isset($_GET["SSend_date"])){

		$filterText .= $_GET["SSstart_date"].' to '.$_GET["SSend_date"];

		$textSep = ' / ';

		}

		/* if(isset($_GET["SS_finance_payee"]) && $_GET["SS_finance_payee"]!=''){

		$filterText .= $textSep.$_GET["SS_finance_payee"];

		$textSep = ' / ';

		}	 */	

		/* if(isset($_GET["SS_finance_payee"]) && $_GET["SS_finance_payee"]!=''){

		$filterText .= $textSep.$_GET["SS_finance_payee"];

		$textSep = ' / ';

		}	 */

		

		

		$getdata = $this->input->get();

		$fieldnum = $getdata["order"][0]["column"];

		$fielddir = $getdata["order"][0]["dir"];

		$allfields = array('0'=>'','1'=>'payment.Date','2'=>'paymentCategory', '3'=>' PeopleName , VendorName, ClientName, miscellaneousName ', '4'=>'CheckNum', '5'=>'JobNumber', '6'=>'JobClientName','7'=>'Amount', '8'=>'','9'=>'' );

		//'4'=>'payTypeName',

		//PeopleName,VendorName,ClientName,miscellaneousName

		if(isset($allfields[$fieldnum]) && $allfields[$fieldnum]!='' && isset($fielddir) && $fielddir!='' ){

		$orderarr = array($allfields[$fieldnum],$fielddir);

		}else{

		$orderarr = array('payment.Date','desc');

		}

		//$paymentRecords = $this->PaymentModel->getPayments('','',array('payment.Date','desc'),'',$acc_id);

	

		$UserCompanyRoleList = $this->JobModel->getPersonRoleList();

		$ExpRecords = $this->JobModel->getJobs($offset,$config['per_page'],$orderBy ,$_GET,$UserCompanyRoleList);	

		

		

		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')));

		

		//pr($CompanyData->Name);die();

		//$this->PaymentModel->getPayments($this->input->get('start'),$this->input->get('length'),$orderarr,$_GET,$AccountID);

		//pr($paymentRecords); die();

		

		foreach ($ExpRecords as $id => $payment){

		

		//pr($payment);die(); 

			$paymentFormat = array(

				"Job #" => $payment["JobPreset"].'-'.$payment["JobNumber"],

				"Client Name" => $payment['ClientName'],

				"Sales Rep" => $payment['SalePersonName'],

				"Contract $" => $payment["ContractAmount"],

				"Paid" => ($record['ClientPayment']!='')?number_format($record['ClientPayment'],2,'.',','):'0.00',

				"Job Status" => $JobStatusArr[$payment["JobStatus_ID"]],

				

			);

			

			$currentBalanceAmount = $currentBalanceAmount-$payment['Amount'];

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

			@Method: jobs.php(controller)

			@Params: filename

			@Creation Date: 10/19/2018

			@Description: change to jobs.csv

		*/

        header('Content-disposition:attachment;filename=jobs.csv');

		header("Content-Type: application/octet-stream");		

		header("Content-Transfer-Encoding: binary");

		

	    foreach($headerlines as $headkey=>$headerline){

			array_push($header, $headkey);

	    }

		

		

		

	    $fp = fopen("php://output", "w");

		fputcsv ($fp, array($CompanyData->Name), ",");

		fputcsv ($fp, array("Job Report - ".$filterText), ",");

		fputcsv ($fp, array(""), ",");

		fputcsv ($fp, $header, ",");

	    foreach($paymentRecords as $payment){	

                       // $paymentRecords[$payment] = explode(",", $dat);

                        unset($payment[2]);	 

			fputcsv($fp, $payment, ","); 

		}

	    fclose($fp);

	}

	

	

	function split_dep_payment($paymentId, $type){

		$this->load->model('PaymentModel','PaymentModel');

		

		if($type=='split_check'){

		

		$paymentsRec = $this->PaymentModel->getPaymentsById('',$paymentId);

		$payments = $this->PaymentModel->getChildPaymentRec(" where ExpenseParentID = '".$paymentsRec[0]["ExpenseParentID"]."' and LocationID='".$this->session->userdata('CompanyID')."' and DeletedBy is NULL ");

		//$payments = $this->JobModel->getSplitPayment($entityId);and EntityType != 'ExpTotal' 

		

		}elseif($type=='deposit'){

		

		$paymentsRec = $this->PaymentModel->getPaymentsById('',$paymentId);

		$payments = $this->UniversalModel->getRecords(TABLE_PAYMENT,array('ParentID'=>$paymentsRec[0]["ParentID"],'LocationID'=>$this->session->userdata('CompanyID')));

		

		}

		//pr($payments);

	echo notifyPayments($payments);

	

	}

	

	

	function split_dep_payment_finance($paymentId, $type){

		$this->load->model('PaymentModel','PaymentModel');

		

		if($type=='split_check'){

		

		$paymentsRec = $this->PaymentModel->getPaymentsById('',$paymentId);

		$payments = $this->PaymentModel->getChildPaymentRec(" where ExpenseParentID = '".$paymentsRec[0]["ExpenseParentID"]."' and LocationID='".$this->session->userdata('CompanyID')."' and DeletedBy is NULL ");

		//$payments = $this->JobModel->getSplitPayment($entityId);and EntityType != 'ExpTotal' 

		

		}elseif($type=='deposit'){

		

		$paymentsRec = $this->PaymentModel->getPaymentsById('',$paymentId);

		$payments = $this->UniversalModel->getRecords(TABLE_PAYMENT,array('ParentID'=>$paymentsRec[0]["ParentID"],'LocationID'=>$this->session->userdata('CompanyID')));

		

		}

		

		//pr($payments);

		$data = array();

		

		$content = notifyPayments($payments);

	

		$data["content"] = $content;

		$totalamount = sumPayments($payments);

		

		$message = "Deleting $".$paymentsRec[0]["Amount"]." payment will result in the removal of related payments included in $".$totalamount." ".$type.".";

		

		if($type=='split_check'){

		$message = "Deleting $".$paymentsRec[0]["Amount"]." payment will result in the removal of related payments included in $".$totalamount." split check.";

		}

			

		$data["message"] = $message;

		//print_r($content);

		echo json_encode($data);die();

	}

	

	

	/*

		getPayments

		This is common method for getting all job types payments

	*/

	function getPayments($jobId='',$paymentType=''){

		//die('jbbhjb');

		$JobRecord = $this->JobModel->getJob($jobId);

		$entityId=$JobRecord[0]['EntityID'];

		$notesShown=1;

		//echo $paymentType; die;

		switch($paymentType){

			case 'client':

			$payments = $this->JobModel->getClientPayment($entityId);

			$role=ROLE_CLIENT;

			$notesShown=1;

			break;

			case 'material':

			$payments = $this->JobModel->getVendorPayment($entityId);

			$role=ROLE_VENDOR;

			break;

			case 'labor':

			$payments = $this->JobModel->getSubContractorPayment($entityId);

			$role=COMPANY_ROLE_SUBCONTRACTOR;

			break;

			case 'misc':

			$payments = $this->JobModel->getMiscellaneousPayment($entityId);

			$role=ROLE_MISCELLANEOUS;

			break;

			case 'salesrep':

			$payments = $this->JobModel->getSalesRepPayment($entityId);

			$role=COMPANY_ROLE_SALEPERSON;

			break;

			case 'manager':

			$payments = $this->JobModel->getManagerPayment($entityId);

			$role=COMPANY_ROLE_MANAGER;

			break;

			case 'invoice':

			$payments = $this->JobModel->getInvoicePayment($entityId);

			$role=COMPANY_ROLE_MANAGER;

			break;

			

		}

		

		

		if($paymentType == 'invoice' ){

		getJobViewInvoices($payments, $notesShown, $paymentType, $role, $jobId);

		}else{

		getJobViewPayments($payments, $notesShown, $paymentType, $role);

		}

		

	}

	

		public function getPayeeList(){

			/* error_reporting(E_ALL);

			ini_set('display_errors',1); */

			$this->load->model('PaymentModel','PaymentModel');

			$postData = array();

			if(isset($_GET["term"]) && $_GET["term"]!=''){

			$postData['entity_name'] = $_GET["term"];

			}

			//$data = array();

			//$searchData['entity_name'] = $this->input->post('entity_name');

			$dataRecords = $this->PaymentModel->searchEntityData($postData,0,100000);

			$dataClientRecords = $this->PaymentModel->searchClientEntityData($postData,0,100000);

			//pr($dataRecords);die;

			//die("tet");

			

			

			$i = 0;

		//	echo $this->db->last_query();

			foreach($dataRecords as $record){			

				 /* if($record['ClientName']!=NULL){

					$data[$i]['label'] = htmlspecialchars_decode($record['ClientName']." ");

					$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);

					$data[$i]['TableName'] = 'Client';

					$data[$i]['category'] = htmlspecialchars_decode("Client");

				}else */if($record['PersonName']!=NULL){

					$data[$i]['label'] = htmlspecialchars_decode($record['PersonName']." ");

					$data[$i]['Name'] = htmlspecialchars_decode($record['PersonName']);

					$data[$i]['TableName'] = 'Person';

					$data[$i]['category'] = htmlspecialchars_decode("People");

					$data[$i]['EntityID'] =  htmlspecialchars_decode($record['EntityID']);

				$i++;

				}elseif($record['VendorName']!=NULL){

					$data[$i]['label'] = htmlspecialchars_decode($record['VendorName']." ");

					$data[$i]['Name'] = htmlspecialchars_decode($record['VendorName']);

					$data[$i]['TableName'] = 'Vendor';

					$data[$i]['category'] = htmlspecialchars_decode("Vendor");

					$data[$i]['EntityID'] =  htmlspecialchars_decode($record['EntityID']);

				$i++;

				}else {

					//$data[$i]['Name'] = '';

				}

				

				

				

					

		

			}

			

			 foreach($dataClientRecords as $record){

				if($record['ClientName']!=NULL){

					$data[$i]['label'] = htmlspecialchars_decode($record['ClientName']." ");

					$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);

					$data[$i]['TableName'] = 'Client';

					$data[$i]['category'] = htmlspecialchars_decode("Client");

					$data[$i]['EntityID'] =  htmlspecialchars_decode($record['EntityID']);

					$i++;	

				}

				

			} 

			//pr($data);die;

		

			echo json_encode($data);

		die();

	

	}

	

	

	

	/***************************

	 * Function Name: addInvoice()

     * Function Description: Get user payments listing

    **************************/

	

	function addinvoice($job_id = ''){

	$this->load->library('../controllers/Jobpayment');

	

	$UserId = $this->session->userdata('user_id');

	

		$code=$this->input->post('code');

		$descriptions=$this->input->post('description');

		$qty=$this->input->post('qty');

		$per=$this->input->post('per');

		

		$note=$this->input->post('note');

		$tax=$this->input->post('tax');

		$tax = str_replace("$",'',trim($tax));

		$tax = str_replace(",",'',trim($tax));

		$discount =$this->input->post('discount');

		$discount = str_replace("$",'',trim($discount));

		$discount = str_replace(",",'',trim($discount));

		$previous_paid =$this->input->post('previous_paid');

		$previous_paid = str_replace("$",'',trim($previous_paid));

		$previous_paid = str_replace(",",'',trim($previous_paid));

		

		$infoJobRecord = $this->JobModel->getJob($job_id);

		

		

		

		$jobID = $infoJobRecord[0]['JobID'];

		$getAssignedPerson = $this->JobModel->getAssignPersonByJobID($jobID); 

		$this->data['getAssignedPerson'] = $getAssignedPerson;

		$this->data['infoJobRecord'] = $infoJobRecord; 

		$this->data['action'] = 'add'; 

		

		//pr($this->data['infoJobRecord']);die();

		

		$this->data['recipitent_list'] = $this->jobpayment->get_recipient_list();

		$this->data['job_id'] = $job_id;

		

		

		$this->form_validation->set_rules("billedto", "Billed To", "trim|required"); 

		

		//echo validation_errors();die();

		

			if($this->form_validation->run() == false){

				 //echo validation_errors();	

				 

			}else{

				

				//pr($_POST); die();

				

				$InvoiceParentID=null;

				//print_r($_POST["amount"]);

				if(count($_POST["amount"])>1){

				$ParentIDarr=$this->UniversalModel->getRecord(TABLE_INVOICE,null,array('InvoiceParentID','desc'));

				//print_r($ExpenseParentIDarr);

				$InvoiceParentID=$ParentIDarr->InvoiceParentID;

				$InvoiceParentID = $InvoiceParentID+1;

				}

				

				$Parentinvoicearr = (array)$this->UniversalModel->getRecord(TABLE_INVOICE,null,array('InvoiceNumber','desc'));

				$InvoiceNumber=$Parentinvoicearr['InvoiceNumber'];

				$InvoiceNumber = $InvoiceNumber<1?'1001':$InvoiceNumber+1;

				

				

				$recipitent=explode(',',$this->input->post('billedto'));

				//print_r($recipitent);

				$entityData= array(	

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId

					);

				$entityNamearr = $recipitent[0];

				$recipitentexp=explode('~',$entityNamearr);

				$entityName = $recipitentexp[0];

				$entitytbl = $recipitentexp[1];

				

					if(isset($recipitent[1]) && $recipitent[1]!='') {

						$entity = $recipitent[1];

					}else {						

						$entity = $this->UniversalModel->save(TABLE_ENTITY,$entityData);

					}

					

				$PaymentAmount = str_replace("$",'',trim($this->input->post('amount')));

				$PaymentAmount = str_replace(",",'',trim($PaymentAmount));

				

				$mainentitytype = $paymentEntityType;

				

				$totalamt = 0;

				$totalper = 0;

				$mainpaycatid = '';

				$ii = 0;

				if(isset($_POST["amount"]) && !empty($_POST["amount"]) ){

					foreach($_POST["amount"] as $keys => $amtdata){

						$paymentEntityType = $mainentitytype;					

						if(is_array($amtdata)){

							$thisamount = reset($amtdata);

							$jobbsId = key($amtdata);

						}else{

							$thisamount = $amtdata;

						}

					

						$PaymentAmount = str_replace("$",'',trim($thisamount));

						$PaymentAmount = str_replace(",",'',trim($PaymentAmount));



						$perr = str_replace("$",'',trim($per[$ii]));

						$perr = str_replace(",",'',trim($perr));



						$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE,array('ID'=>$jobbsId));

						

						$invoiceDataInsert = array(	

						'LocationID'=>$this->session->userdata('CompanyID'),

						'JobBaseEntityID'=>$JobBasedata->EntityID,

						'Email'=>$this->input->post('email'),

						'Code'=>$code[$ii],

						'JobID'=>$infoJobRecord[0]['JOBID'],

						'Date'=> date($this->config->item('sitedatedbrev'),strtotime($this->input->post('payment_date'))),

						'Desc'=>$descriptions[$ii],

						'Qty'=>	$qty[$ii],

						'Per'=>	$perr,

						'Amount'=>	$PaymentAmount,

						'Note'=>	$note,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId,

						'Tax'=>$tax,

						'Discount'=>$discount,

						'Previous_Paid'=>$previous_paid,

						'EntityID'=>$entity,

						'EntityType'=>'Invoice',

						'InvoiceNumber'=>$InvoiceNumber,

						'InvoiceParentID'=>$InvoiceParentID,

						

						);

						$totalamt+=$PaymentAmount;

						$totalper+=$perr;

							

						$lastinvoiceid =  $this->JobModel->saveInvoice(TABLE_INVOICE,$invoiceDataInsert);

						

						$ii++;						

					}				

				}

				

				// Save Company Activity

				if(count($_POST["amount"])>1){

					

					$paymentSplitDataInsert = array(	

						'LocationID'=>$this->session->userdata('CompanyID'),

						'JobBaseEntityID'=>$JobBasedata->EntityID,

						'Email'=>$this->input->post('email'),

						'Code'=>$code[0],

						'JobID'=>$infoJobRecord[0]['JOBID'],

						'Date'=> date($this->config->item('sitedatedbrev'),strtotime($this->input->post('payment_date'))),

						'Desc'=>$descriptions[0],

						'Qty'=>	$qty[0],

						'Per'=>	$totalper,

						'Amount'=>	$totalamt,

						'Note'=>	$note,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId,

						'Tax'=>$tax,

						'Discount'=>$discount,

						'Previous_Paid'=>$previous_paid,

						'EntityID'=>$entity,

						'EntityType'=>'InvoiceTotal',

						'InvoiceNumber'=>$InvoiceNumber,

						'InvoiceParentID'=>$InvoiceParentID					

					);

					

					$lastinvoiceid = $this->JobModel->saveInvoice(TABLE_INVOICE,$paymentSplitDataInsert);

					

				}

				

				$_POST["option"] = 'sendemail';

				$this->printinvoice($lastinvoiceid);

				//$this->emailInvoice();

				

				// end Save Company Activity

				$this->session->set_flashdata("message", "Invoice saved successfully!");

				

				$dataPayment = array();

				$dataPayment['invoice_id'] = $lastinvoiceid;

				

				echo json_encode($dataPayment);die;			

				

		}

				

	$this->load->view('jobs/addinvoice',$this->data);

	//$this->load->viewblank('jobs/addinvoice',$this->data);

	

	}

	

	

	

	

	/**

	* Function Name - edit()

	* Function Description  -   Update payment Details

	*/

    public function editinvoice($invoice_id=''){

		$this->load->library('../controllers/Jobpayment');

		$this->data['recipitent_list']=$this->jobpayment->get_recipient_list();

		$this->data['method']='editinvoice';

		

		$title = 'Edit Invoice';

		

		$jobintityid = $this->input->get('jobbaseentityid');

		

		$UserId = $this->session->userdata('user_id');

		$this->data['paymentAllData'] = '';

		$this->data['invoiceData'] = $this->JobModel->getInvocieById('',$invoice_id, $jobintityid,$pageFrom);

		$this->data['MainPaymentData'] = $this->data['invoiceData'];

		$this->data['maininvoice_id'] = $invoice_id;

		

		$infoJobRecord = $this->JobModel->getJob($this->data['invoiceData'][0]['JobBaseID']);

		$this->data['infoJobRecord'] = $infoJobRecord;

		$jobID = $infoJobRecord[0]['JobID'];

		$getAssignedPerson = $this->JobModel->getAssignPersonByJobID($jobID); 

		

		$this->data['getAssignedPerson'] = $getAssignedPerson;

		/*$this->form_validation->set_rules("payment_date", "Date", "trim|required|xss_clean")*/;

		$this->form_validation->set_rules("billedto", "Billed To", "trim|required");

		

		

		if ($this->form_validation->run() == FALSE){

	

		}else{

		

			

		$code=$this->input->post('code');

		$descriptions=$this->input->post('description');

		$qty=$this->input->post('qty');

		

		$per=$this->input->post('per');

		/*$per = str_replace("$",'',$per);

		$per = str_replace(",",'',$per);*/

		

		$note=$this->input->post('note');

		$tax=$this->input->post('tax');

		$tax = str_replace("$",'',trim($tax));

		$tax = str_replace(",",'',trim($tax));

		$discount =$this->input->post('discount');

		$discount = str_replace("$",'',trim($discount));

		$discount = str_replace(",",'',trim($discount));

		$previous_paid =$this->input->post('previous_paid');

		$previous_paid = str_replace("$",'',trim($previous_paid));

		$previous_paid = str_replace(",",'',trim($previous_paid));

		

		

			$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE,array('EntityID' => $this->data['paymentData'][0]['JobBaseEntityID']));

			$JobInfo = $this->UniversalModel->getRecord(TABLE_JOB,array('JobBaseID' => $JobBasedata->ID));

			

				$recipitent=explode(',',$this->input->post('billedto'));

				$entityName = $recipitent[0];

				$entityData= array(	

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId

					);

				$entityName = $this->input->post('recipient');

				

				if(isset($recipitent[1]) && $recipitent[1]!='') {

					$entity = $recipitent[1];

				}else {						

					$entity = $this->UniversalModel->save(TABLE_ENTITY,$entityData);

				}

				$entity_data = (object)array('EntityID'=>$entity);

			

			

			// Update data in payment table

			/* $PaymentAmount = str_replace("$",'',trim($this->input->post('amount')));

			$PaymentAmount = str_replace(",",'',trim($PaymentAmount));

			if($this->input->post('return_amount') && $this->input->post('return_amount') == 'on'){

				$PaymentAmount = '-'.$PaymentAmount;

			} */

			

			//$InvoiceParentID=null;



			/*$allpay = $this->PaymentModel->getChildPaymentRec(" where ExpenseParentID = '".$this->data['paymentData'][0]["ExpenseParentID"]."' and EntityType != 'ExpTotal' and LocationID='".$this->session->userdata('CompanyID')."' and DeletedBy is NULL ");*/

			$ExpenseParentIDarr=$this->UniversalModel->getRecord(TABLE_INVOICE,array('ID'=>$invoice_id));

			$InvoiceParentID=$ExpenseParentIDarr->InvoiceParentID;

			$InvoiceNumber=$ExpenseParentIDarr->InvoiceNumber;



			$lastpaydata = array();

			if(!empty($InvoiceParentID)){

				$allpay=$this->UniversalModel->getRecords(TABLE_INVOICE,array('InvoiceParentID'=>$InvoiceParentID, 'EntityType !=' => 'InvoiceTotal' ));

				foreach ($allpay as $k1 => $paydata) {

					$lastpaydata[$paydata["ID"]] = 0;

				}

			}			

				

			if(count($_POST["amount"])>1){				

				if($InvoiceParentID==0 || $InvoiceParentID==NULL){

					$ExpenseParentIDarr=$this->UniversalModel->getRecord(TABLE_INVOICE,null,array('InvoiceParentID','desc'));

					$InvoiceParentID=$ExpenseParentIDarr->InvoiceParentID;

					$InvoiceParentID = $InvoiceParentID+1;

				}

			}

			

			$ii = 0;

			$totalamt = 0;

			$mainpaycatid = '';

			if(!empty($_POST["amount"])){

			foreach($_POST["amount"] as $keys => $amtdata){





			

				if(is_array($amtdata)){

				$thisamount = reset($amtdata);

				$jobbsId = key($amtdata);

				}else{

				$thisamount = $amtdata;

				}

				

				$paymentid = $_POST["addamount"][$keys][$jobbsId];

				

				if($paymentid!='' && count($_POST["amount"])==1){

					$ExpenseParentIDarr_del=$this->UniversalModel->getRecord(TABLE_INVOICE,array('ID'=>$paymentid));

					//print_r($ExpenseParentIDarr);

					$ExpenseParentID_del=$ExpenseParentIDarr_del->InvoiceParentID;

					$this->UniversalModel->deleteRecord( TABLE_INVOICE,array( 'InvoiceParentID' => $ExpenseParentID_del, 'EntityType'=>'InvoiceTotal' ) );

				}



				if(array_key_exists($paymentid,$lastpaydata)){

				unset($lastpaydata[$paymentid]);

				}

				

				$PaymentAmount = str_replace("$",'',trim($thisamount));

				$PaymentAmount = str_replace(",",'',trim($PaymentAmount));

			

				$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE,array('ID'=>$jobbsId));

			

				$perr = str_replace("$",'',trim($per[$ii]));

				$perr = str_replace(",",'',trim($perr));



				$this->data['PaymentUpdate'] = array(

					'LocationID'=>$this->session->userdata('CompanyID'),

					'JobBaseEntityID'=>$JobBasedata->EntityID,

					'Email'=>$this->input->post('email'),

					'Code'=>$code[$ii],

					'JobID'=>$infoJobRecord[0]['JOBID'],

					'Date'=> date($this->config->item('sitedatedbrev'),strtotime($this->input->post('payment_date'))),

					'Desc'=>$descriptions[$ii],

					'Qty'=>	$qty[$ii],

					'Per'=>	$perr,

					'Amount'=>	$PaymentAmount,

					'Note'=>	$note,

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId,

					'Tax'=>$tax,

					'Discount'=>$discount,

					'Previous_Paid'=>$previous_paid,

					'EntityID'=>$entity_data->EntityID,

					'EntityType'=>'Invoice',

					'InvoiceNumber'=>$InvoiceNumber,

					'InvoiceParentID'=>$InvoiceParentID,

					

				);

			

				$totalamt+=$PaymentAmount;

				$totalper+=$perr;

			

				$curdata = $this->UniversalModel->getRecord(TABLE_INVOICE,array('ID' => $invoice_id));

			

				if(isset($paymentid) && $paymentid>0)

				{

					$lastpaymentid = $payment =  $this->PaymentModel->savePayment(TABLE_INVOICE,$this->data['PaymentUpdate'],'ID',$paymentid);

				}else{

					$lastpaymentid = $payment =  $this->PaymentModel->savePayment(TABLE_INVOICE,$this->data['PaymentUpdate']);

				}

			$ii++;

			}

			}

			if(!empty($lastpaydata)){

				foreach($lastpaydata as $pid=>$pvalue){

				$this->UniversalModel->deleteRecord( TABLE_INVOICE,array( 'ID' => $pid ) );

				}			

			}			

			

			if(count($_POST["amount"])>1){

				

					$invoiceDataInsert = array(	

					'LocationID'=>$this->session->userdata('CompanyID'),

					'JobBaseEntityID'=>$JobBasedata->EntityID,

					'Email'=>$this->input->post('email'),

					'Code'=>$code[0],

					'JobID'=>$infoJobRecord[0]['JOBID'],

					'Date'=> date($this->config->item('sitedatedbrev'),strtotime($this->input->post('payment_date'))),

					'Desc'=>$descriptions[0],

					'Qty'=>	$qty[0],

					'Per'=>	$totalper,

					'Amount'=>	$totalamt,

					'Note'=>	$note,

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId,

					'Tax'=>$tax,

					'Discount'=>$discount,

					'Previous_Paid'=>$previous_paid,

					'EntityID'=>$entity_data->EntityID,

					'EntityType'=>'InvoiceTotal',

					'InvoiceNumber'=>$InvoiceNumber,

					'InvoiceParentID'=>$InvoiceParentID,

					);

					

					$splitdata = $this->UniversalModel->getRecord( TABLE_INVOICE , array('EntityType'=>'InvoiceTotal', 'InvoiceParentID'=>$InvoiceParentID ) );

					

					if(isset($splitdata->ID) && $splitdata->ID!='' ){

					

					$lastinvoiceid = $this->PaymentModel->savePayment(TABLE_INVOICE,$invoiceDataInsert,'ID',$splitdata->ID);

					

					}else{

					

					$lastinvoiceid = $this->PaymentModel->savePayment(TABLE_INVOICE,$invoiceDataInsert);

					

					}

					

			}else{

			

				$this->UniversalModel->deleteRecord(TABLE_INVOICE,array('EntityType'=>'InvoiceTotal', 'InvoiceParentID'=>$InvoiceParentID ));

			

			}

			

			$this->session->set_flashdata("message", "Invoice updated successfully!");

			

			

			/* $_POST["option"] = 'sendemail';

			$this->printinvoice($lastinvoiceid); */

			

			$dataPayment = array();

			$dataPayment['invoice_id'] = $lastinvoiceid;

			echo json_encode($dataPayment);die;		

			

		}

		$this->data['invoice_id'] = $invoice_id;

		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

		$this->data['title'] = $title ;

		//$this->load->view('jobpayment/edit',$this->data);

		$this->load->view('jobs/addinvoice',$this->data);

		

	}

	

	

	

	

	

	

	

	

	}

	

	

	

/* End of file jobs.php */

/* Location: ./application/controllers/jobs.php */

