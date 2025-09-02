<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Reports extends MY_Controller {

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



			$this->load->model('ReportModel','ReportModel');



			$this->load->model('JobModel','JobModel');



			$this->load->model('paymentmodel','PaymentModel');



			$this->load->helper('general');



			$this->load->helper('report');



			$this->load->helper('job');



			do_magic();

			if(check_privileges('reports-page')==false){

					redirect("dashboard/nopermisson");



			}

        }	





	/**





	* Function Name - index()

	* Function Description  -   Show Reports of Jobs





	*/





	public function index(){





		$postData  = $_GET;	





		$SearchPaging= $this->paramData($postData);





		$sortField = 'person.FirstName'; 





		$sortOrder = 'asc';





		$getSalesperson = $this->JobModel->getSalesperson();





		$manager = $this->JobModel->getManager();





		if(isset($postData['sortorder']) && $postData['sortorder']!="") {





			$sortOrder = $postData['sortorder'];





		}

		$showCursor = '';







		 // Sorting Field Name	







		 $sortOrderJob = 'asc';







		if(isset($postData['sortfield']) && $postData['sortfield']!="") {







				if($postData['sortfield'] == 'jobstatus' ) {







					$sortField = 'job.CapDate';







						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {







								$sortOrder = 'asc';







								$sortOrderJob = 'desc';







								$showCursor = 'on';







						}else {







								$sortOrder = 'desc';







								$sortOrderJob = 'asc';







								$showCursor = 'on';







						}







				}







		}







		$offset = 0;







		if(isset($_GET['per_page']) && $_GET['per_page']!="") { 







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







		$config['base_url']= base_url().'/reports/index'.$SearchPaging; 







		$this->data['SearchPaging'] = $SearchPaging;







		$ReportRecords = $this->ReportModel->getReports($offset,$config['per_page'],$orderBy ,$_GET);







		$config['total_rows'] = count($this->ReportModel->getReports('','','',$_GET));







		$this->pagination->initialize($config);

		$this->data['paginglinks'] = $this->pagination->create_links();

		$this->data['manager'] = $manager;

		$this->data['Salesperson'] = $getSalesperson;	







		$this->data['ReportRecords'] = $ReportRecords;		







		$this->data['sortOrderJob'] = $sortOrderJob;







		$this->data['title'] = 'Reports';	







$this->data['showCursor'] = $showCursor;







		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);	







		$this->data['paging_result_start'] = $paging['paging_result_start'];







		$this->data['paging_result_end'] = $paging['paging_result_end'];







		$this->data['paging_result_total'] = $paging['paging_result_total'];







		$this->load->view('reports/index',$this->data);







	}







	







	/**





	* Function Name - equity()





	* Function Description  -   Show equity reports of Jobs





	*/

	public function equity(){





		if(check_privileges('equity-reports')==false){





					redirect("dashboard/nopermisson");





		}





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





			$sortOrderJobStatus = 'asc';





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





			$showCursorJobStatus = '';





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





				}elseif($postData['sortfield'] == 'job_status' ) {





					$sortField = 'job_status.Name';





						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';





								$sortOrderJobStatus = 'desc';





								$showCursorJobStatus = 'on';





						}else {





								$sortOrder = 'desc';





								$sortOrderJobStatus = 'asc';





								$showCursorJobStatus = 'on';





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





		$getSalesperson = $this->JobModel->getSalesperson();





		$manager = $this->JobModel->getManager();   





		$config['base_url']= base_url().'/reports/equity'.$SearchPaging; 





		$this->data['SearchPaging'] = $SearchPaging;





		//$ReportRecords = $this->ReportModel->getequityReports($offset,$config['per_page'],$orderBy ,$_GET,$this->data['UserCompanyRoleList']);

		$ReportRecords = $this->ReportModel->getequityReports('','','' ,$_GET,$this->data['UserCompanyRoleList']);





		$equityReports = array();





		$totalContractAmount = 0;





		$totalClientAmount = 0;





		$totalOutstandingAmount = 0;





		if(isset($ReportRecords) && is_array($ReportRecords) && count($ReportRecords)>0 )	{





			foreach($ReportRecords as $record){





					$record['Outstanding'] = ($record['ContractAmount']-$record['ClientPayments']);





					/*$officeCost = ($record['ClientPayment'] * ($record['OverheadCosts'])/100);







					$TotalJobExpenses = $record['JobVendorPayment'] + $record['JobSubContractorPayment'] + $record['JobInsuranceAdjustorPayment'] +  $record['JobMiscellaneousPayment'] + $officeCost;







					$record['TotalJobExpenses'] = $TotalJobExpenses;*/







					$equityReports[] = $record;

			}

		}





		//pr($equityReports); die;







		//$allReports = $this->ReportModel->getequityReports('','','',$_GET,$this->data['UserCompanyRoleList']);

		$allReports = $ReportRecords;



		if(isset($allReports) && is_array($allReports) && count($allReports)>0 )	{

			foreach($allReports as $rec){

					$rec['Outstanding'] = ($rec['ContractAmount']-$rec['ClientPayments']);

					$totalContractAmount+=$rec['ContractAmount'];

					$totalClientAmount+=$rec['ClientPayments'];

					$totalOutstandingAmount+=$rec['Outstanding'];

		}





		}





		$this->data['totalContractAmount'] = $totalContractAmount;

		$this->data['totalClientAmount'] = $totalClientAmount;

		$this->data['totalOutstandingAmount'] = $totalOutstandingAmount;

		$config['total_rows'] = count($allReports);

		//$this->pagination->initialize($config);

		//$this->data['paginglinks'] = $this->pagination->create_links();

		//echo $current = $this->pagination->current_place();







		







		







		$this->data['equityReports'] = $equityReports;







       







		$this->data['manager'] = $manager;







		$this->data['Salesperson'] = $getSalesperson;			







		$this->data['showCursor'] = $showCursor;







		$this->data['showCursorJobStatus'] = $showCursorJobStatus;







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







		$this->data['sortOrderJobStatus'] = $sortOrderJobStatus;







		$this->data['InsuranceAdjustor'] = $this->JobModel->getInsuranceAdjustor();







		$this->data['showCursorCompany'] = $showCursorCompany;







		







		$this->data['sortOrderName'] = $sortOrderName;







		$this->data['sortOrderAmount'] = $sortOrderAmount;







		$this->data['sortOrderManager'] = $sortOrderManager;







        $this->data['sortOrderClient'] = $sortOrderClient;







		$this->data['sortOrderSalePerson'] = $sortOrderSalePerson;







		$this->data['sortOrderNote'] = $sortOrderNote;







		$this->data['title'] = 'Equity Reports';







		$this->data['JobStatus'] = $this->JobModel->getJobStatus();







		







		// Display Pagination Records







				







		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,count($allReports));		







		$this->data['paging_result_start'] = $paging['paging_result_start'];







		$this->data['paging_result_end'] = $paging['paging_result_end'];







		$this->data['paging_result_total'] = $paging['paging_result_total'];







		







		$this->load->view('reports/equity',$this->data);







	}





	/**





	* Function Name - capped()





	* Function Description  -   Show Capped reports of Jobs





	*/





	public function capped(){





		if(check_privileges('capped-reports')==false){





					redirect("dashboard/nopermisson");





		}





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

								$sortOrder = 'asc';								$sortOrderAmount = 'desc';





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





		$getSalesperson = $this->JobModel->getSalesperson();

		$manager = $this->JobModel->getManager();





		$config['base_url']= base_url().'/reports/capped'.$SearchPaging; 

		$this->data['SearchPaging'] = $SearchPaging;





		$ReportRecords = $this->ReportModel->getcappedReports($offset,$config['per_page'],$orderBy ,$_GET,$this->data['UserCompanyRoleList']);

		$cappedReports = array();





		$totalContractAmount = 0;





		$totalClientAmount = 0;





		$totalOutstandingAmount = 0;

		if(isset($ReportRecords) && is_array($ReportRecords) && count($ReportRecords)>0){

			foreach($ReportRecords as $record){





					$record['Outstanding'] = ($record['ContractAmount']-$record['ClientPayments']);





					/*$totalContractAmount+=$record['ContractAmount'];

					$totalClientAmount+=$record['ClientPayment'];

					$totalOutstandingAmount+=$record['Outstanding'];*/

					/*$officeCost = ($record['ClientPayment'] * ($record['OverheadCosts'])/100);

					$TotalJobExpenses = $record['JobVendorPayment'] + $record['JobSubContractorPayment'] + $record['JobInsuranceAdjustorPayment'] +  $record['JobMiscellaneousPayment'] + $officeCost;

					$record['TotalJobExpenses'] = $TotalJobExpenses;*/

					$cappedReports[] = $record;





			}





		}





		$allReports =$this->ReportModel->getcappedReports('','','',$_GET,$this->data['UserCompanyRoleList']);





		$config['total_rows'] = count($allReports);





		if(isset($allReports) && is_array($allReports) && count($allReports)>0 )	{

			foreach($allReports as $rec){





					$rec['Outstanding'] = ($rec['ContractAmount']-$rec['ClientPayments']);

					$totalContractAmount+=$rec['ContractAmount'];

					$totalClientAmount+=$rec['ClientPayments'];

					$totalOutstandingAmount+=$rec['Outstanding'];

			}

		}





		$this->data['totalContractAmount'] = $totalContractAmount;

		$this->data['totalClientAmount'] = $totalClientAmount;

		$this->data['totalOutstandingAmount'] = $totalOutstandingAmount;

		$this->pagination->initialize($config);

		$this->data['paginglinks'] = $this->pagination->create_links();

		$this->data['cappedReports'] = $cappedReports;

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

		$this->data['InsuranceAdjustor'] = $this->JobModel->getInsuranceAdjustor();

		$this->data['showCursorCompany'] = $showCursorCompany;

		$this->data['sortOrderName'] = $sortOrderName;

		$this->data['sortOrderAmount'] = $sortOrderAmount;

		$this->data['sortOrderManager'] = $sortOrderManager;

        $this->data['sortOrderClient'] = $sortOrderClient;

		$this->data['sortOrderSalePerson'] = $sortOrderSalePerson;

		$this->data['sortOrderNote'] = $sortOrderNote;

		$this->data['title'] = 'Equity Reports';

		$this->data['JobStatus'] = $this->JobModel->getJobStatus();

		// Display Pagination Records

		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);		

		$this->data['paging_result_start'] = $paging['paging_result_start'];

		$this->data['paging_result_end'] = $paging['paging_result_end'];

		$this->data['paging_result_total'] = $paging['paging_result_total'];

		$this->load->view('reports/capped-jobs-report/index',$this->data);

	}





	/**



	* Function Name - commission()



	* Function Description  -   Show Capped reports of Jobs

	*/



	public function commission($export=''){



		//check permission



		if(check_privileges('commission-reports')==false){

					redirect("dashboard/nopermisson");



		}

        /*
		if( isset($_GET['export']) && $export==''){

			redirect(base_url('reports/export_commission_report/?'.$_SERVER["QUERY_STRING"]));die();

		}
		*/

		$jobStatus=$this->data['jobStatus']=$this->ReportModel->getJobStatus();//get all job status

		$condition = $_GET;

		if(isset($_GET["report_from"]) && $_GET["report_from"]!='' ){

		$_POST['report_from']=$_GET["report_from"];

		$condition['report_from']=$this->data['report_from']=date($this->config->item('sitedatedbrev'),strtotime($_GET["report_from"]));

		}

		if(isset($_GET["report_to"]) && $_GET["report_to"]!='' ){

		$_POST['report_to']=$_GET["report_to"];

		$condition['report_to']=$this->data['report_to']=date($this->config->item('sitedatedbrev'),strtotime($_GET["report_to"]));

		}

		$this->data['company']=$this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' =>$this->session->userdata('CompanyID')));

		/*$condition array data*/

		//pr($this->data['report_to']);die();

		//pr($this->data);die();


		$condition['jobStatus']=$this->input->post('jobStatus');

		$condition['client_job']=$this->input->post('client_job');

		$condition['capped_job']=(!empty($this->input->post('cappedJobs')))?$this->input->post('cappedJobs'):$this->input->get('cappedJobs');

		$condition['Inactive_job']=(!empty($this->input->post('inactiveJobs')))?$this->input->post('inactiveJobs'):$this->input->get('inactiveJobs');

		//$condition['report_to']=$this->input->post('report_to');

		//pr($condition);

		/*if dates are not posted*/

		$currentDate = new DateTime('now');

		if($this->input->post('report_from')!=''){

		$this->data['report_from']=$condition['report_from']=date($this->config->item('sitedatedbrev'),strtotime($this->input->post('report_from')));

		}else if(!$condition['report_from']){


			$prevYearDate = $currentDate->modify('-1 year')->format($this->config->item('sitedatedbrev'));

			$this->data['report_from']=$condition['report_from']=$prevYearDate;

		}

		if($this->input->post('report_to')!=''){

		$this->data['report_to']=$condition['report_to']=date($this->config->item('sitedatedbrev'),strtotime($this->input->post('report_to')));

		}elseif(!$condition['report_to']){

			$this->data['report_to']=$condition['report_to']=date($this->config->item('sitedatedbrev'));

		}

		//$this->data['report_from']='';

		/*$condition array data*/

		$commissionReportData=$this->ReportModel->getCommissionReportData($condition);

		$fullReportHtml='';

		if(empty($commissionReportData)){ $fullReportHtml='<h5><b>No record found</b></h5>'; }



		else{



		foreach($commissionReportData as $report){

		$report->totalJobCommissionEarned=(calculateTotalCommissionSalesRep($report->JobBaseID,'Actual'))?calculateTotalCommissionSalesRep($report->JobBaseID,'Actual'):0;

		$report->jobCommissionPaid=(getsalesRepPayment($report->JobBaseID))?getsalesRepPayment($report->JobBaseID):0;
    
		$report->jobAvailableDrawAmount=(getAvailableDrawAmount($report->JobBaseID,'Actual'))?getAvailableDrawAmount($report->JobBaseID,'Actual'):0;

		$finalcommissionReportData[$report->PersonID][]=$report;

		$finalcommissionPrintData[]=$report;
				
		$finalcommissionReportJob[$report->JobID][]=$report;

		}

		if($export==1){

			if($filterType=='sales' || $filterType=='') { 

				return $finalcommissionReportData;

			}else{

				return $finalcommissionReportJob;

			}

		}

		//set method according to filter

		$filterType=$this->input->post('filterBy');

			if($filterType=='sales' || $filterType=='') { $fullReportHtml=generateReportSalesHtml($finalcommissionReportData,$jobStatus); }else{

				$fullReportHtml=generateReportJobsHtml($finalcommissionReportJob,$jobStatus);

			}
		}


       /*export data into CSV section start here */

		if( isset($_GET['export']) && $export==''){

			$totalCommissionEarned= 0;
			
			$totalCommissionPaid= 0;
			
			$totalCommissionOwed= 0;
			
			$totlaDrawAvailable= 0;			
			
			$datas = array();	
			
			$company_name = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')))->Name;
			
			$headers = array(''); 
			
			$headers = array("Job #","Client Name" ,"Rep Commission Earned","Job Commission Paid","Commission Owed","Draw Available","Job Status");
			
			if(isset($finalcommissionReportJob) && $finalcommissionReportJob!="") {					
				

				foreach($finalcommissionReportJob as $reportArray){

				              
                 foreach($reportArray as $reportData){

                    $jobID = $reportData->JobPreset.'-'.$reportData->JobNumber;

					$totalCommissionEarned+=$reportData->totalJobCommissionEarned;
					$totalCommissionPaid+=$reportData->jobCommissionPaid;

					$totalCommissionOwed+= round($reportData->totalJobCommissionEarned,2) - round($reportData->jobCommissionPaid,2);

					$totlaDrawAvailable	+= $reportData->jobAvailableDrawAmount;

					 array_push($datas,
					    array($jobID,
						 	$reportData->ClientName,
						 	numberFormat(round($reportData->totalJobCommissionEarned ,2)),
						 	numberFormat(round($reportData->jobCommissionPaid ,2)),
						 	numberFormat(round($reportData->totalJobCommissionEarned,2) - round($reportData->jobCommissionPaid,2)),
						 	numberFormat(round($reportData->jobAvailableDrawAmount ,2)),
						 	$reportData->jobStatusName
					 	)
					);

                    }
				}

				array_push($datas, array('Total',' ',numberFormat($totalCommissionEarned), numberFormat($totalCommissionPaid), numberFormat($totalCommissionOwed),  numberFormat($totlaDrawAvailable)));


			}
			generateCSV($datas, $headers, 'commission-report.csv', $company_name);
			die;
		}
		



		/*print section start*/



		if($this->input->get('print')=='yes'){



			$this->data['title'] = 'Commission Report Print';



			if($filterType=='sales' || $filterType=='') {



				$this->data['commissionPrintData']=$finalcommissionReportData;



				$html = $this->load->view('reports/commission_report_print',$this->data,true);



				$filename = time()."-commission-sales";				



				$pdfFilePath = FCPATH."downloads/reports/$filename.pdf";



			}else{



				$this->data['commissionPrintData']=$finalcommissionReportJob;



				$html = $this->load->view('reports/commission_report_job_print',$this->data,true);



				$filename = time()."-commission-jobs";				



				$pdfFilePath = FCPATH."downloads/reports/$filename.pdf";



			}



			if (file_exists($pdfFilePath) == FALSE){



				ini_set('memory_limit','64M');



				$this->load->library('pdf');



				$pdf = $this->pdf->load();



				$pdf->SetFooter('Copyright JobCapper LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));



				$pdf->WriteHTML($html); // write the HTML into the PDF



				$pdf->Output($filename.'.pdf', 'I');



			}



		}/*print section start*/ else{



			$this->data['fullReportHtml']=$fullReportHtml;



			$this->data['company']=$this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')));



			



			$this->load->view('reports/commission_report',$this->data);



		}

	}



	



	public function export_commission_report($export=''){		



		$jobStatus=$this->data['jobStatus']=$this->ReportModel->getJobStatus();//get all job status



		$condition = $_GET;



		if(isset($_GET["report_from"]) && $_GET["report_from"]!='' ){



		$_POST['report_from']=$_GET["report_from"];



		$condition['report_from']=$this->data['report_from']=date($this->config->item('sitedatedbrev'),strtotime($_GET["report_from"]));



		}



		if(isset($_GET["report_to"]) && $_GET["report_to"]!='' ){



		$_POST['report_to']=$_GET["report_to"];



		$condition['report_to']=$this->data['report_to']=date($this->config->item('sitedatedbrev'),strtotime($_GET["report_to"]));



		}		



		$this->data['company']=$this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' =>$this->session->userdata('CompanyID')));

	

		$condition['jobStatus']=$this->input->post('jobStatus');



		$condition['client_job']=$this->input->post('client_job');



		$condition['capped_job']=(!empty($this->input->post('cappedJobs')))?$this->input->post('cappedJobs'):$this->input->get('cappedJobs');



		$condition['Inactive_job']=(!empty($this->input->post('inactiveJobs')))?$this->input->post('inactiveJobs'):$this->input->get('inactiveJobs');



		/*if dates are not posted*/



		$currentDate = new DateTime('now');



		if($this->input->post('report_from')!=''){



		$this->data['report_from']=$condition['report_from']=date($this->config->item('sitedatedbrev'),strtotime($this->input->post('report_from')));



		}else



		if(!$condition['report_from']){



			$prevYearDate = $currentDate->modify('-1 year')->format($this->config->item('sitedatedbrev'));



			$this->data['report_from']=$condition['report_from']=$prevYearDate;



		}



		if($this->input->post('report_to')!=''){



		$this->data['report_to']=$condition['report_to']=date($this->config->item('sitedatedbrev'),strtotime($this->input->post('report_to')));



		}else



		if(!$condition['report_to']){

			

			$this->data['report_to']=$condition['report_to']=date($this->config->item('sitedatedbrev'));

		}



		/*$condition array data*/



		$commissionReportData=$this->ReportModel->getCommissionReportData($condition);		



		$fullReportHtml='';



		if(empty($commissionReportData)){ $fullReportHtml='<h5><b>No record found</b></h5>'; }



		else{



			foreach($commissionReportData as $report){



				$report->totalJobCommissionEarned=(calculateTotalCommissionSalesRep($report->JobBaseID,'Actual'))?calculateTotalCommissionSalesRep($report->JobBaseID,'Actual'):0;



				$report->jobCommissionPaid=(getsalesRepPayment($report->JobBaseID))?getsalesRepPayment($report->JobBaseID):0;



				$report->jobAvailableDrawAmount=(getAvailableDrawAmount($report->JobBaseID,'Actual'))?getAvailableDrawAmount($report->JobBaseID,'Actual'):0;



				$finalcommissionReportData[$report->PersonID][]=$report;



				$finalcommissionPrintData[]=$report;

				

				$finalcommissionReportJob[$report->JobID][]=$report;



			}



			if($export==1){



				if($filterType=='sales' || $filterType=='') {

					return $finalcommissionReportData;



				}else{

					return $finalcommissionReportJob;

				}

			}



			$filterType=$this->input->post('filterBy');



			if($filterType=='sales' || $filterType=='') { $fullReportHtml=generateReportSalesHtml($finalcommissionReportData,$jobStatus); }else{

				$fullReportHtml=generateReportJobsHtml($finalcommissionReportJob,$jobStatus);

			}

		}

	}



	



	/***************************



	 * Function Name: export_commission_report()



     * Function Description: Export commission report 



    **************************/



    function _export_commission_report(){



		/* error_reporting(E_ALL);



		ini_set('display_errors',1); */



		/*  

			@Developer: Ahan

			@Method: from reports.php

			@Params: 

			@Creation Date: 10/22/2018

			@Description: comment below statements

		*/

		//$reportdata = $this->commission(1);



		//pr($reportdata);die();



		



		$orderBy = array($sortField,$sortOrder);



		$filterText = '';



		$textSep = '';



		 if(isset($_GET["SSstart_date"]) && isset($_GET["SSend_date"])){



		$filterText .= $_GET["SSstart_date"].' to '.$_GET["SSend_date"];



		$textSep = ' / ';



		} 



		$this->load->model('PeopleModel','PeopleModel');



		$ExpRecords = $this->PeopleModel->getPeoples('','',$orderBy ,$_GET);		

		

		$managerList = $this->JobModel->getManager();



		//pr($managerList);



		$managerArr = array();



		if(!empty($managerList)){



			foreach($managerList as $managerdata){



			$managerArr[$managerdata["PersonID"]] = $managerdata["FirstName"].' '.$managerdata["LastName"];



			}



		}



		



		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')));



						



		foreach ($ExpRecords as $id => $RecExp){



		



			//pr($RecExp);die();



									



			$paymentFormat = array(



				"Job #" => $RecExp["FirstName"].' '.$RecExp["LastName"],



				"Client Name" => $RecExp['EmailAddress'],



				"Rep Commission Earned" => $RecExp['company_role'],



				"Job Commission Paid" => $RecExp["AreaCode"].' '.$RecExp["Number"],



				"Commission Owed" => $RecExp["Note"],



				"Draw Available" => $managerArr[$RecExp["ManagerID"]],



				"Job Status" => $managerArr[$RecExp["ManagerID"]],



				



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



        header('Content-disposition:attachment;filename=commission_report.csv');



		header("Content-Type: application/octet-stream");		



		header("Content-Transfer-Encoding: binary");



		



	    foreach($headerlines as $headkey=>$headerline){



			array_push($header, $headkey);



	    }



		



		



		



	    $fp = fopen("php://output", "w");



		fputcsv ($fp, array($CompanyData->Name), ",");



		fputcsv ($fp, array("Commision Report - ".$filterText), ",");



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



	* Function Name - jobs()



	* Function Description  -   Show Capped reports of Jobs



	*/



	public function jobs($export = null){



		ini_set('memory_limit','256M');



		



		if(check_privileges('commission-reports')==false){



					redirect("dashboard/nopermisson");



		}



		$jobStatus=$this->ReportModel->getJobStatus();//get all job status



		$this->data['company']=$this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')));



		$this->data['salesPersonList']=$this->ReportModel->getSalespersonList();



		



		



		$condition = $_GET;



		



		if(isset($_GET["report_from"]) && $_GET["report_from"]!='' ){



		$_POST['report_from']=$_GET["report_from"];



		$condition['report_from']=$this->data['report_from']=date($this->config->item('sitedatedbrev'),strtotime($_GET["report_from"]));



		}



		if(isset($_GET["report_to"]) && $_GET["report_to"]!='' ){



		$_POST['report_to']=$_GET["report_to"];



		$condition['report_to']=$this->data['report_to']=date($this->config->item('sitedatedbrev'),strtotime($_GET["report_to"]));



		}



		



		



		



		/* condition section*/



		$condition['client_job']=$this->input->post('client_job');



		$condition['capped_job']=$this->input->post('cappedJobs');



		$condition['active_job']=$this->input->post('activeJobs');



		/* $condition['report_from']=$this->input->post('report_from');



		$condition['report_to']=$this->input->post('report_to'); */



		$condition['sales_person']=$this->input->post('sales_person');



		/* $this->data['report_from']=date('m-d-Y',strtotime($condition['report_from']));



		$this->data['report_to']=date('m-d-Y',strtotime($condition['report_to'])); */



		



		$currentDate = new DateTime('now');



		if($this->input->post('report_from')!=''){



		$this->data['report_from']=$condition['report_from']=date($this->config->item('sitedatedbrev'),strtotime($this->input->post('report_from')));



		}else



		if(!$condition['report_from']){



			$prevYearDate = $currentDate->modify('-1 year')->format($this->config->item('sitedatedbrev'));



			$this->data['report_from']=$condition['report_from']=$prevYearDate;



		}



		



		if($this->input->post('report_to')!=''){



		$this->data['report_to']=$condition['report_to']=date($this->config->item('sitedatedbrev'),strtotime($this->input->post('report_to')));



		}else



		if(!$condition['report_to']){



			$this->data['report_to']=$condition['report_to']=date($this->config->item('sitedatedbrev'));



		}



		



		



		



		/*if dates are not posted*/



		if(!$condition['report_from'] && !$condition['report_to']){



			$currentDate = new DateTime('now');



			$prevYearDate = $currentDate->modify('-1 year')->format($this->config->item('sitedatedbrev'));



			$condition['report_from']=$prevYearDate;



			$condition['report_to']=date($this->config->item('sitedatedbrev'));



			$this->data['report_from']=$condition['report_from'];



			$this->data['report_to']=$condition['report_to'];



		}



		/* condition section*/



		



		



		



		



		$commissionReportData=$this->ReportModel->getJobReportData($condition);

		

		



		$fullReportHtml='';



		if(empty($commissionReportData)){ $fullReportHtml='<h5><b>No record found</b></h5>'; }



		else{



			foreach($commissionReportData as $report){


				 //$report->Expenses = getOnlyJobExpenses($report->JobBaseID);

                  $report->Expenses = getSubTotalJobExpenses($report->JobBaseID);


				$finalJobReportData[]=$report;



			}

          

			$fullReportHtml=generateJobsReportHtml($finalJobReportData,$jobStatus);



		}

		

		/*Added by Shakti on 07 Dec. 2017*/

		if(isset($export) && $export = 'export'){

			

			$totalContract=0;

			

			$totalClientPayments=0;

			

			$totalExpenses=0;

			

			$jobreportBodyhtml='';			

			

			$datas = array();	

			

			$company_name = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')))->Name;

			

			$headers = array(''); 

			

			$headers = array('Job #','Client Name', 'Sales Rep','Contract $','Client Payments','Expenses','Job Status'); 

			if(isset($finalJobReportData) && $finalJobReportData!="") {					

				foreach($finalJobReportData as $reportData){

					

					$totalContract+=$reportData->ContractAmount;

					$totalClientPayments+=$reportData->ClientPayment;

					$totalExpenses+=$reportData->Expenses;

					

					array_push($datas, array($reportData->JobPreset.'-'.$reportData->JobNumber,$reportData->ClientName,$reportData->SalePersonName,numberFormat($reportData->ContractAmount), numberFormat($reportData->ClientPayment), numberFormat($reportData->Expenses), $reportData->jobStatusName));

				}

				array_push($datas, array('Total',' ',' ',numberFormat($totalContract), numberFormat($totalClientPayments), numberFormat($totalExpenses)));

			}

			generateCSV($datas, $headers, 'jobs-report.csv', $company_name);

			die;

		}



		/*print section start*/



		if($this->input->get('print')=='yes'){



			$this->data['title'] = 'Job Report Print';



			$this->data['jobPrintData']=$finalJobReportData;



			$html = $this->load->view('reports/job_report_print',$this->data,true);



			$filename = time()."-jobsreports";				



			$pdfFilePath = FCPATH."downloads/reports/$filename.pdf";



			



			if (file_exists($pdfFilePath) == FALSE){



				ini_set('memory_limit','64M');



				$this->load->library('pdf');



				$pdf = $this->pdf->load();



				$pdf->SetFooter('Copyright JobCapper LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));



				$pdf->WriteHTML($html); // write the HTML into the PDF



				$pdf->Output($filename.'.pdf', 'I');



			}



		}else{



			$this->data['fullReportHtml']=$fullReportHtml;



			$this->load->view('reports/jobs_report',$this->data);



		}



	}



	



	/**



	* Function Name - profitLoss()



	* Function Description  -   Show report for profit and loss



	*/



	public function profitLoss($export = null){



		if(check_privileges('commission-reports')==false){



					redirect("dashboard/nopermisson");



		}



		/* 

			@Developer: Ahan

			@Method: reports/profitLoss()

			@Params: 

			@Creation Date: 10/18/2018

			@Description: Change date formats according to database dateformat

		*/



		$condition['report_from'] = $this->input->post('report_from');

		$res = explode("/", $condition['report_from']);

		$condition['report_from'] = $res[2]."-".$res[0]."-".$res[1];

		

		$condition['report_to'] = $this->input->post('report_to');

		$rss = explode("/", $condition['report_to']);

		$condition['report_to'] = $rss[2]."-".$rss[0]."-".$rss[1];



		



		if(isset($_GET["report_from"])){



		$condition['report_from']=$_GET["report_from"];

		$res = explode("/", $condition['report_from']);

		$condition['report_from'] = $res[2]."-".$res[0]."-".$res[1];



		}



		if(isset($_GET["report_to"])){



		$condition['report_to']=$_GET["report_to"];

		$rss = explode("/", $condition['report_to']);

		$condition['report_to'] = $rss[2]."-".$rss[0]."-".$rss[1];



		}



		



		$accounts=$this->PaymentModel->getAllAccounts();



		



		/*if dates are not posted*/



		if($condition['report_from']=='--'){

			$condition['report_from']='';

		}else{

			$this->data['report_from']=$condition['report_from'];

		}

		if($condition['report_to']=='--'){

			$condition['report_to']='';

		}else{

			$this->data['report_to']=$condition['report_to'];

		}



		if(!$condition['report_from'] && !$condition['report_to']){



			$currentDate = new DateTime('now');

			

			/* 

				@Developer: Ahan

				@Method: paymentmodel/getSumBusinnessIncome()

				@Params: databasedatejs

				@Creation Date: 10/18/2018

				@Description: Change date formats according to database dateformat

			*/



			$prevYearDate = $currentDate->modify('-1 year')->format($this->config->item('databasedatejs'));



			$condition['report_from']=$prevYearDate;



			$condition['report_to']=date($this->config->item('databasedatejs'));



			$this->data['report_from']=$prevYearDate;



			$this->data['report_to']=date($this->config->item('databasedatejs'));



		}



		



		$accountCat=array();



		if(!empty($accounts)){



			foreach($accounts as $account){



				if($account['Type']=='Expenses' || $account['Type']=='COGS'){



					$id = $account['AccountID'];



					$type = $account['Type'];

					

					

					/*  

						@Developer: Ahan

						@Method: from reports.php

						@Params: 

						@Creation Date: 10/25/2018

						@Description: comment below statements and uncomment getAccountBalance statement

					*/



					$Balance=$this->PaymentModel->getAccountBalance('', $id, $type,$condition);					



					//$totalRecords = $this->PaymentModel->getPayments('','','', null, $id);



					//$Balance = $this->PaymentModel->getPaymentAmount($totalRecords);



			



					if($_GET['debug']==1){ echo $this->db->last_query(); die; } 



					$account['Balance']=$Balance;



					if(abs($Balance)==0){



						$account['Balance']='0.00';



					}



					$accountCat[$account['Type']][]=$account;



				}



			}



		}



		//pr($accountCat);

		



		$businessIncomeData=$this->PaymentModel->getSumBusinnessIncome($condition);



		$otherIncomeData=$this->PaymentModel->getSumOtherIncome($condition);



		$accountCat['BusinessIncome']=(!empty($businessIncomeData))?$businessIncomeData:0;



		$accountCat['OtherIncome']=(!empty($otherIncomeData))?$otherIncomeData:0;







		$this->data['fullReportHtml']=generateProfitLossReportHtml($accountCat);

		

		

		

		/*Added by Shakti on 07 Dec. 2017*/

		if(isset($export) && $export = 'export'){

			

			$datas = array();	

			

			$company_name = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')))->Name;

			

			$headers = array(''); 

			

			if(isset($accountCat) && $accountCat!="") {	

				$businessIncome=0;

				$otherIncome=0;

				$grossProfit=0;

				$netIncome=0;

			

				if($accountCat['BusinessIncome']){ $businessIncome=$accountCat['BusinessIncome']; }

				if($accountCat['OtherIncome']){ $otherIncome=$accountCat['OtherIncome']; }

				$totalIncome=$businessIncome+$otherIncome;

				

				array_push($datas, array('Income / Sales',' '));

				array_push($datas, array('Business Income',numberFormat($businessIncome)));

				array_push($datas, array('Other Income',numberFormat($otherIncome)));

				array_push($datas, array('Total Income',numberFormat($totalIncome)));

				array_push($datas, array(' ',));

				foreach($accountCat as $key=>$reportDatas){

					if($key == 'COGS'){

						array_push($datas, array('COGS',' '));

						$totalCogsAmount=0;

						if($reportDatas){

							foreach($reportDatas as $reportData){

								array_push($datas, array($reportData['Name'],numberFormat($reportData['Balance'])));



								$totalCogsAmount+=$reportData['Balance'];

							}

						}

						$grossProfit=$totalIncome-$totalCogsAmount;

						array_push($datas, array('Total COGS',numberFormat($totalCogsAmount)));

						array_push($datas, array('Gross Profit',numberFormat($grossProfit)));

						array_push($datas, array(' ',));

						

					}else if($key == 'Expenses'){

						array_push($datas, array('Expenses',' '));

						$totalExpenseAmount=0;

						if($reportDatas){

							foreach($reportDatas as $reportData){

								array_push($datas, array($reportData['Name'],numberFormat($reportData['Balance'])));



								$totalExpenseAmount+=$reportData['Balance'];

							}

						}

						$netIncome=$grossProfit-$totalExpenseAmount;

						array_push($datas, array('Total Expenses',numberFormat($totalExpenseAmount)));

						array_push($datas, array('Net Income',numberFormat($netIncome)));

						array_push($datas, array(' ',));

						

					}			

					

				}

			}

			

			/*	

				@Developer: Ahan

				@Method: reports.php(controller)

				@Params: filename

				@Creation Date: 10/19/2018

				@Description: name change to profitLoss.csv

			*/

			

			generateCSV($datas, $headers, 'profitLoss.csv', $company_name);

			die;

		}

		



		$this->load->view('reports/profitLoss',$this->data);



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

}





/* End of file reports.php */





/* Location: ./application/controllers/reports.php */