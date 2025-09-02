<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');







class Dashboard extends MY_Controller {

	var $data = array();



        var $error = array();



        var $template = array();



        var $middle = '';



        var $left = '';



        var $right = '';



        public function __construct() {



            parent::__construct();



			$this->load->model('DashboardModel','DashboardModel');

			parent::gettheme();



			parent::validateUserLogin();



			$this->load->helper('general');



        }



	/**



	 * Function Name - checkwizard()



	 * Function Description  -  Check Wizard



	 */



	public function checkwizard(){



				$user_id = $this->session->userdata('user_id');

				$this->session->unset_userdata('iswizard');

				if($this->input->get('ShowWizard')=='true'){

						$update_user_wizard = array();

						$update_user_wizard['ShowWizard'] ='no';

						$update_user_wizard['UpdatedBy'] = $user_id;

						$this->UniversalModel->save(TABLE_USER,$update_user_wizard,'ID',$user_id);

				}



				if($this->input->get('iswizard')=='1'){

					$this->session->set_userdata('iswizard',true);

					redirect('pages/client');

				}elseif($this->input->get('iswizard')=='2'){

						redirect('dashboard');

				}



			if($this->session->userdata('ShowWizard')=='yes'){

					$this->session->userdata('iswizard');

					$this->load->view('checkwizard',$this->data);

			}else{

				redirect('dashboard');

			}



	}





	/**



	 * Function Name - index()



	 * Function Description  -   Show Dashboard page



	 */



	public function index(){



		$this->load->model('UserModel','UserModel');



		$this->load->model('TaskModel','TaskModel');



		$this->load->model('JobModel','JobModel');



		$this->load->model('CompanyActivityModel','CompanyActivityModel');



		$this->load->model('ActivityModel','Activity');



		$this->load->model('SubscriptionModel','SubscriptionModel');



		



		$user_id = $this->session->userdata('user_id');



		$UserSubscription = $this->SubscriptionModel->getUserLastSubscription($user_id);



		$this->data['UserSubscription'] = $UserSubscription;



		$CompanyID = $this->session->userdata('CompanyID');

		//pr($this->data['UserSubscription']);die;

		$companyList  = $this->DashboardModel->getCompanyListByUserID($user_id);	



		$this->data['getCompantList'] = $companyList;



		$managerList = $this->JobModel->getManager();



		 $this->data['managerList'] = $managerList;



		$company_users = $this->DashboardModel->getCompanyUsers($CompanyID);



		$TopSalesPerson = $this->DashboardModel->TopSalesPerson($CompanyID);



	

		//pr($TopSalesPerson);



		$this->data['TopSalesPerson'] = $TopSalesPerson;

		$this->data['company_users'] = $company_users;



		$ExcludedActivityType = array(ACTIVITY_TYPE_PERSON_ADDED,ACTIVITY_TYPE_PERSON_EDITED,ACTIVITY_TYPE_PERSON_DELETED,ACTIVITY_TYPE_VENDOR);

		$userdetails = $this->UserModel->getUserDetail($this->session->userdata('user_id'));

		$this->data['UserDetail'] = $userdetails;

		$company_activity_records = $this->DashboardModel->getCompanyActivity($CompanyID,0,ACTIVITY_SHOW_LIMIT,$ExcludedActivityType);

		$this->data['company_activity_records'] =$company_activity_records;

		$activity_type = $this->UniversalModel->getRecords(TABLE_COMPANY_ACTIVITY_TYPE,array());

		$this->data['activity_type'] =$activity_type;	



		/* Get User Company Role*/



		$this->data['UserCompanyRoleList'] =	$this->JobModel->getPersonRoleList();



		/* Get Assigned Leads */



		$AssignedLeads = $this->JobModel->getAssignedLead($this->data['UserCompanyRoleList'],DASHBOARD_LEAD_LIMIT,'assigned');	



		$this->data['AssignedLeads'] =$AssignedLeads;



		



		/* Get Un Assigned Leads */



		$UnAssignedLeads = $this->JobModel->getUnAssignedLead($this->data['UserCompanyRoleList'],DASHBOARD_LEAD_LIMIT,'un-assigned');	



	



		$this->data['UnAssignedLeads'] =$UnAssignedLeads;



		

		$getpendingRequestList = $this->Activity->count_get_pending_request($user_id);

		$getpendingKeyList = $this->Activity->count_pending_key_request($user_id);	

			

		$this->data['getpendingRequestList'] = $getpendingRequestList;

		$this->data['getpendingKeyList'] = $getpendingKeyList;



			$getSalespersonList = $this->DashboardModel->AssignedSalesPersonList();



			$this->data['SalesPersonList'] = $getSalespersonList;

		
		if(check_privileges('create-new-task')==true){	
		
			$AssigneList = $this->TaskModel->getAssinee();

			$taskList = $this->TaskModel->getAssineeTaskList();

			$AssignedtaskList = $this->TaskModel->getOwnTaskList();

			$this->data['AssigneList'] = $AssigneList;

			$this->data['taskList'] = $taskList;

			$this->data['AssignedtaskList'] = $AssignedtaskList;

			$countAssignedJob = 0;

			if(isset($AssignedtaskList) && is_array($AssignedtaskList) && count($AssignedtaskList)>0){

				$countAssignedJob  = count($AssignedtaskList);

			}



			$this->data['countAssignedJob'] = $countAssignedJob;	

			$this->data['title'] = 'Dashboard';	

			$this->load->view('dashboard/dashboard-pro',$this->data);

		} else {

			$AssigneList = $this->TaskModel->getAssinee();

			$taskList = $this->TaskModel->getOwnTaskList();

			$this->data['AssigneList'] = $AssigneList;

			$this->data['taskList'] = $taskList;	

			$countAssignedJob = 0;

			if(isset($taskList) && is_array($taskList) && count($taskList)>0){

				$countAssignedJob  = count($taskList);

			}	



			$this->data['countAssignedJob'] = $countAssignedJob;	



			

			$this->data['title'] = 'Dashboard';	

			$this->load->view('dashboard/dashboard-other-user',$this->data);

		}	

	}



	



	public function assigned_lead_data(){



		$this->data['UserCompanyRoleList'] =	$this->JobModel->getPersonRoleList();



		/* Get Assigned Leads */



		$SortingOrder = $this->input->post('SortingOrder');



		$AssignedLeads = $this->JobModel->getAssignedLead($this->data['UserCompanyRoleList'],DASHBOARD_LEAD_LIMIT,'assigned',$SortingOrder);



		$data['AssignedLeads'] = $AssignedLeads;



		$this->load->viewblank('dashboard/assigned_lead_data',$data);		



	



	}

	public function assigned_manager_data(){



		$managerList = $this->JobModel->getManager();



		$data['managerList'] = $managerList;



		$SortingOrder = $this->input->post('SortingOrder');



		$getSalespersonList = $this->DashboardModel->AssignedSalesPersonList($SortingOrder);



		$data['SalesPersonList'] = $getSalespersonList;



		$this->load->viewblank('dashboard/assigned_manager_data',$data);		



	



	}



	/**



	* Function Name - nopermisson()



	* Function Description  -   Check Permission



	*/	



	public function nopermisson(){



		$this->load->view('nopermisson',$this->data);



	}	



	/**



	 * Function Name - getleads()



	 * Function Description  -  Get Jobs Lead



	 */	



	public function getleads(){



		$this->load->viewblank('dashboard/lead-jobs-list',$this->data);

	}



	



	



	public function getadv_search(){



		$this->load->viewblank('dashboard/getadv_search',$this->data);



	}







	public function getBrowseJobs(){



			

			//echo $_POST['type'];die;

			



			$this->load->model('JobModel','JobModel');



			$this->load->model('PeopleModel','PeopleModel');



			$this->load->helper('general');



			$this->load->helper('payment');



			$this->load->helper('job');



		



		//$this->check_owner_subscription();



		$States = $this->UniversalModel->getRecords(TABLE_STATES,array());	



		$postData  = $_GET;



		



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



		



		$offset = 0;



		if(isset($_GET['per_page']) && $_GET['per_page']!="") { 



				$offset = $_GET['per_page'];



		}



		



	



		



		$orderBy = array($sortField,$sortOrder);



		$this->load->library('pagination');  



		$config['per_page']= $pagelimit;



		$config['uri_segment'] = 3;



		$config['next_link'] = 'Next';



		$config['prev_link'] = 'Prev';



		$this->data['page'] = $offset;



		$this->data['payid'] = $_POST['payid'];



		$config['page_query_string'] = TRUE;



		$GetRequestData   = $_REQUEST;



	



		/* $JobRecords = $this->JobModel->getJobs('','','',$_GET,$this->data['UserCompanyRoleList']); */



		



		$selectClientId = '';



		



		if(isset($_POST['search_job_status']) && !empty($_POST['search_job_status']) && $_POST['search_job_status']>0){



			$postData['search_job_status'] = $_POST['search_job_status'];



			$this->data['selectJobStatus'] = $_POST['search_job_status'];



		}



		



		if(isset($_POST['search_client_id']) && !empty($_POST['search_client_id'])){



			$postData['client'] = $_POST['search_client_id'];



			$selectClientId = $_POST['search_client_id'];



		}



		



		$JobRecords = $this->JobModel->getJobs('','','',$postData,$this->data['UserCompanyRoleList']);



		



		$this->data['JobRecords'] = $JobRecords;



		$this->data['JobStatus'] = $this->JobModel->getJobStatus();



		



		$this->data['selectClientId'] = $selectClientId;

		

		

		/* 

			@Developer: Ahan

			@Method: from dashboard.php

			@Params: type

			@Creation Date: 2/1/2018

			@Description: add condition for invoice and estimant.

		*/

		if(isset($_POST['type']) && ($_POST['type'] == $this->config->item("invoice") || $_POST['type'] == $this->config->item("estimant"))){

			$this->data['form_type'] = $_POST['type'];

			$this->load->viewblank('dashboard/browse_jobs_by_invoice_estimant',$this->data);

		}else{

			$this->load->viewblank('dashboard/browse_jobs',$this->data);

		}

	}	





	/**

	 * Function Name - get_key_request()

	 * Function Description  -  get key request

	 */	

	public function get_key_request(){

		$user_id = $this->session->userdata('user_id');

		$this->load->model('ActivityModel','Activity');

		$getKeyList = $this->Activity->getKeyRequestList($user_id);			

		$this->data['getKeyList'] =$getKeyList;

		$this->load->viewblank('dashboard/key-request-list',$this->data);

	}



	/**



	 * Function Name - get_friend_request()



	 * Function Description  -  get Friend request



	 */	



	public function get_friend_request(){



		$user_id = $this->session->userdata('user_id');



		$this->load->model('ActivityModel','Activity');



		$getFriendList = $this->Activity->get_pending_request($user_id);			



		$this->data['getFriendList'] =$getFriendList;



		$this->load->viewblank('dashboard/friend-request-list',$this->data);



	}





	/**



	* Function Name - get_assignee_list()

	* Function Description  -   get assignee list

	*/



	public function get_assignee_list(){



		$this->load->model('TaskModel','TaskModel');



		if($this->input->post('assign_user')){



			$searchData = array();



			$data = array();



			$searchData['assign_user'] = $this->input->post('assign_user');					

			$jobRecords = $this->TaskModel->get_assignee_list($searchData,0,AUTO_COMPLETE_MAX);	



			$i = 0;



			foreach($jobRecords as $record){



				$data[$i]['Username'] = htmlspecialchars_decode($record['Username']);

				$data[$i]['UserEmail'] =  htmlspecialchars_decode($record['UserEmail']);

				$data[$i]['ID'] =  htmlspecialchars_decode($record['ID']);

				$i++;



			}	



			echo json_encode($data);



		}



	}



		



	/**



	* Function Name - savetask()



	* Function Description  -  Save Task 



	*/



	public function savetask(){



			$this->load->model('TaskModel','TaskModel');



			$UserId = $this->session->userdata('user_id');



			$task_name = $this->input->post('task_name');



			$task_description = $this->input->post('task_description');



			$task_start_date = $this->input->post('task_start_date');



			$task_due_date = $this->input->post('task_due_date');



			$task_comment = $this->input->post('task_comment');



			$assign_to = $this->input->post('assign_to');



			$task_id = $this->input->post('task_id');



			$assign_by = $UserId;



			$start_date_format = DateTime::createFromFormat('m/d/y', $task_start_date);

			$task_start_date = $start_date_format->format($this->config->item('sitedatedbrev'));

			$end_date_format = DateTime::createFromFormat('m/d/y', $task_due_date);

			$task_due_date = $end_date_format->format($this->config->item('sitedatedbrev'));

			if($task_id!="" && $task_id!="0" ){

				$assignTaskData = array();

				$assignTaskData['Name'] = $task_name;

				$assignTaskData['Description'] = $task_description;

				$assignTaskData['StartDate'] = $task_start_date;

				$assignTaskData['DueDate'] = $task_due_date;

				$assignTaskData['AssignedTo'] = $assign_to;	

				$assignTaskData['UpdatedBy'] = $UserId;

				$TaskID = $this->UniversalModel->save(TABLE_TASKS,$assignTaskData,'ID',$task_id);

			}else {

				$assignTaskData = array();

				$assignTaskData['Name'] = $task_name;

				$assignTaskData['Description'] = $task_description;

				$assignTaskData['StartDate'] = $task_start_date;

				$assignTaskData['DueDate'] = $task_due_date;

				$assignTaskData['AssignedBy'] = $UserId;

				$assignTaskData['AssignedTo'] = $assign_to;			

				$assignTaskData['CreatedBy'] = $UserId;

				$assignTaskData['UpdatedBy'] = $UserId;

				$TaskID = $this->UniversalModel->save(TABLE_TASKS,$assignTaskData);

				$assignTaskNoteData = array();

				$assignTaskNoteData['TaskID'] = $TaskID;

				$assignTaskNoteData['Note'] = $task_comment;

				$assignTaskNoteData['CreatedBy'] = $UserId;

				$assignTaskNoteData['CreatedAt'] = date($this->config->item('sitedatedbtimerev'));

				$assignTaskNoteData['UpdatedBy'] = $UserId;

				$this->UniversalModel->save(TABLE_TASK_NOTE,$assignTaskNoteData);





			}



		$taskList = $this->TaskModel->getAssineeTaskList();;

			print json_encode($taskList);

 	}	

	/**



	* Function Name - edit_task()



	* Function Description  -  Edit Task 



	*/



	public function edit_task(){



			$this->load->model('TaskModel','TaskModel');

			$task_id = $this->input->post('task_id');

			$taskDetail = $this->TaskModel->gettaskDetail($task_id);

			//echo $this->db->last_query();



			print json_encode($taskDetail);



	}



	/**



	* Function Name - delete_task()



	* Function Description  -  Delete Task 



	*/	



	public function delete_task(){



			$UserId = $this->session->userdata('user_id');

			$this->load->model('TaskModel','TaskModel');

			$task_id = $this->input->post('task_id');

			$assignTaskData['DeletedAt'] = date($this->config->item('sitedatedbrev'));	

			$assignTaskData['DeletedBy'] = $UserId;

			if($task_id!="" && $task_id!="0" ){

				$TaskID = $this->UniversalModel->save(TABLE_TASKS,$assignTaskData,'ID',$task_id);

			}

			if($task_id!="" && $task_id!="0" ){

				$assignTaskNoteData['DeletedAt'] = date($this->config->item('sitedatedbrev'));	

				$assignTaskNoteData['DeletedBy'] = $UserId;

				$this->UniversalModel->save(TABLE_TASK_NOTE,$assignTaskNoteData,'TaskID',$task_id);

			}



			//echo $this->db->last_query();

			$taskList = $this->TaskModel->getAssineeTaskList();;

			print json_encode($taskList);



	}	





	/**



	* Function Name - comment()



	* Function Description  -  Task Comment 



	*/	



	public function comment($task_id = ''){

			$UserId = $this->session->userdata('user_id');

			$this->load->model('TaskModel','TaskModel');

		if($task_id == ''){

			redirect('dashboard');

		}



		$taskDetail = $this->TaskModel->gettaskDetail($task_id);

		$taskNoteDetail = $this->TaskModel->gettaskNotesByTaskID($task_id);

		$this->data['taskNoteDetail'] = $taskNoteDetail;

		$this->data['taskDetail'] = $taskDetail;

		$this->data['task_id'] = $task_id;

		$this->load->model('TaskModel','TaskModel');

		$this->load->view('comment-list',$this->data);

	}



	/**



	* Function Name - save_comment()



	* Function Description  -  Save Comment 



	*/



	public function save_comment(){



			$this->load->model('TaskModel','TaskModel');

			$UserId = $this->session->userdata('user_id');

			$task_id = $this->input->post('task_id');

			$task_comment = $this->input->post('task_comment');			

			if($task_id!="" && $task_id!="0"  && $task_comment!=""){

				$assignTaskNoteData = array();

				$assignTaskNoteData['TaskID'] = $task_id;

				$assignTaskNoteData['Note'] = $task_comment;

				$assignTaskNoteData['CreatedBy'] = $UserId;

				$assignTaskNoteData['CreatedAt'] = date($this->config->item('sitedatedbtimerev'));

				$assignTaskNoteData['UpdatedBy'] = $UserId;

				$this->UniversalModel->save(TABLE_TASK_NOTE,$assignTaskNoteData);

			}



			$taskNoteList = $this->TaskModel->gettaskNotesByTaskID($task_id);

			print json_encode($taskNoteList);

 	}



	/**



	* Function Name - splash_screen()



	* Function Description  -  splash screen



	*/



	public function splash_screen(){



	redirect('dashboard/index');



		$UserId = $this->session->userdata('user_id');



		$companyList  = $this->DashboardModel->getCompanyListByUserID($UserId);		

		$currentMonth = date("F");

		$LastMonth = date("F",strtotime("-1 Months"));	

		$getCompanyList = array();

		foreach($companyList as $company){



			$payment = array();



			$getCompanyList[$company['CompanyID']]['CompanyID'] = $company['CompanyID'];

			$getCompanyList[$company['CompanyID']]['CompanyName'] = $company['CompanyName'];

			$paymentRecord = 	$this->DashboardModel->getJobsByCompanyID($company['CompanyID']);



			$clientPayment = 0;



			foreach($paymentRecord as $record){

				$jobLastMonthSubcontractorTotal = 0;



				$jobLastMonthClientTotal = 0;



				$jobLastMonthVendorTotal = 0;



				$jobLastMonthMiscellaneousTotal = 0;



				$jobCurrentMonthSubcontractorTotal = 0;



				$jobCurrentMonthClientTotal = 0;



				$jobCurrentMonthVendorTotal = 0;



				$jobCurrentMonthMiscellaneousTotal = 0;	



				if($record['C']!="" && $record['C']!=NULL){

					$payment[$record['JobBaseEntityID']]['Client'][$record['PaymentMonth']][] = $record['Amount'];



				}



				if($record['S']!="" && $record['S']!=NULL){

					$payment[$record['JobBaseEntityID']]['SubContractor'][$record['PaymentMonth']][] = $record['Amount'];

				}



				if($record['M']!="" && $record['M']!=NULL){

					$payment[$record['JobBaseEntityID']]['Miscellaneous'][$record['PaymentMonth']][] = $record['Amount'];



				}



				if($record['V']!="" && $record['V']!=NULL){

					$payment[$record['JobBaseEntityID']]['Vendor'][$record['PaymentMonth']][] = $record['Amount'];

				}



				$payment[$record['JobBaseEntityID']]['OverheadCosts'] = $record['OverheadCosts'];

			}



			$totalProfitLastMonth = 0;

			$totalProfitCurrentMonth = 0;

			$revenue= 0;



			$expense= 0;

			$expenseoffice = 0;



			$currentVendorTotal = 0;



			$currentSubContractTotal = 0;



			foreach($payment as $key=>$value){



				$jobLastMonthSubcontractorTotal = 0;



				$jobLastMonthClientTotal = 0;



				$jobLastMonthVendorTotal = 0;



				$jobLastMonthMiscellaneousTotal = 0;



				$jobCurrentMonthSubcontractorTotal = 0;



				$jobCurrentMonthClientTotal = 0;



				$jobCurrentMonthVendorTotal = 0;



				$jobCurrentMonthMiscellaneousTotal = 0;



				foreach($value as $roleKey=>$roleValue){



					if($roleKey=='SubContractor'){



							foreach($roleValue[$LastMonth] as $lastmonthvalue){

								$jobLastMonthSubcontractorTotal+=$lastmonthvalue;

							}



							foreach($roleValue[$currentMonth] as $currmonthValue){

								$jobCurrentMonthSubcontractorTotal+=$currmonthValue;	

							}



					}





					if($roleKey=='Client'){



							foreach($roleValue[$LastMonth] as $lastmonthclientvalue){

									$jobLastMonthClientTotal+=$lastmonthclientvalue;

							}



							foreach($roleValue[$currentMonth] as $currmonthClient){

								$jobCurrentMonthClientTotal+=$currmonthClient;	

							}



					}



					if($roleKey=='Vendor'){



							foreach($roleValue[$LastMonth] as $lastmonthVendorvalue){

									$jobLastMonthVendorTotal+=$lastmonthVendorvalue;

							}



							foreach($roleValue[$currentMonth] as $currmonthVendor){

								$jobCurrentMonthVendorTotal+=$currmonthVendor;	

							}



					}



					if($roleKey=='Miscellaneous'){



							foreach($roleValue[$LastMonth] as $lastmonthMiscellaneous){

									$jobLastMonthMiscellaneousTotal+=$lastmonthMiscellaneous;

							}



							foreach($roleValue[$currentMonth] as $currmonthMiscellaneous){

								$jobCurrentMonthMiscellaneousTotal+=$currmonthMiscellaneous;	

							}



					}



				}



					$officeCostLastMonthJob = ($jobLastMonthClientTotal * ($value['OverheadCosts'])/100);



					 $officeCostCurrentMonthJob = ($jobCurrentMonthClientTotal * ($value['OverheadCosts'])/100);



					$LastmonthTotalJobExpensesJob =  $jobLastMonthVendorTotal + $jobLastMonthSubcontractorTotal +  $jobLastMonthMiscellaneousTotal + $officeCostLastMonthJob;



					$CurrentmonthTotalJobExpensesJob =  $jobCurrentMonthVendorTotal + $jobCurrentMonthSubcontractorTotal +  $jobCurrentMonthMiscellaneousTotal + $officeCostCurrentMonthJob;



					$GrossJobProfitLastMonthJob =  $jobLastMonthClientTotal-$LastmonthTotalJobExpensesJob;



					$GrossJobProfitCurrentMonthJob =  $jobCurrentMonthClientTotal-$CurrentmonthTotalJobExpensesJob;



					$totalProfitLastMonth+= $GrossJobProfitLastMonthJob;

				 	$totalProfitCurrentMonth+=$GrossJobProfitCurrentMonthJob;





			}





			$getCompanyList[$company['CompanyID']]['totalProfitLastMonth'] = $totalProfitLastMonth;



			$getCompanyList[$company['CompanyID']]['totalProfitCurrentMonth'] = $totalProfitCurrentMonth;



		} 



		$this->data['currentMonth']	 = $currentMonth;	

		$this->data['LastMonth']	 = $LastMonth;	

		$this->data['getCompantList'] = $getCompanyList;

		$this->load->view('splash_screen',$this->data);

	}





	/**



	* Function Name - getactivityList()



	* Function Description  -   get activity list



	*/



	public function getCompanyactivityList(){

		$listValue = $this->input->post('ActivityIds');

		$limit = $this->input->post('Limit');

		$SearchWithUserID = $this->input->post('SearchWithUserID');

		$ListUserIds = $this->input->post('UserIds');

		$startLimit = '';

		$EndLimit = '';

			if($this->input->post('Limit')=='Yes'){

				$startLimit = '0';

				$EndLimit = ACTIVITY_SHOW_LIMIT;

			}



		$ActivityIds = '0,';		

		foreach($listValue as $key=>$value){

			if($value!=""){

				$ActivityIds.=$value.",";

			}	

		}



		$UserIds = '0,';	

		foreach($ListUserIds as $keyUser=>$valueUser){

			if($valueUser!=""){

				$UserIds.=$valueUser.",";

			}	



		}



	  $ActivityIds = rtrim($ActivityIds,",");

	  $UserIds = rtrim($UserIds,",");

	  $companyID = $this->session->userdata('CompanyID');	  

	 $company_activity_records = $this->DashboardModel->getCompanyActivityByType($companyID, $ActivityIds,$startLimit,$EndLimit,$SearchWithUserID,$UserIds);

	// echo $this->db->last_query();die;

	 $this->data['company_activity_records'] =$company_activity_records;	

	$this->load->viewblank('activity/get-activity-list',$this->data);

	}



	/**



	* Function Name - location()



	* Function Description  -   Change Location



	*/



	function location(){	



		$UserId = $this->session->userdata('user_id');



		$UserRoleID = $this->session->userdata('UserRoleID');



		$CompanyID = $this->input->post('company_location');



		$PersonID = $this->input->post('PersonID');



		if($this->input->post('company_location')=='add-new-location'){		



		



			redirect('company/company_add');



		}



		



		if($this->input->post('company_location')){



			$this->setCompanyAccess($this->input->post('company_location'),$UserId);



			//redirect('dashboard');



		}	



		



		$this->checkUserAuthorizePermission($CompanyID ,$PersonID,$UserRoleID,$UserId);



		



				if($this->session->userdata['visit_last_page'][$UserId] != '' && $this->session->userdata['visit_last_page'][$UserId] != 't'){	



				redirect('dashboard');						



					}else {						



						redirect('dashboard');



					}		



		redirect('dashboard');



		die();



	}



	/**



	* Function Name - manage()



	* Function Description  -   Manage keys



	*/



	public function manage(){



		$user_id = $this->session->userdata('user_id');



		$this->load->model('CompanyModel','CompanyModel');



		$getCompanyKeys = $this->CompanyModel->getCompanyKeys($user_id);



		



		$this->data['getCompanyKeys'] = $getCompanyKeys;



		$this->load->view('dashboard/manage-account',$this->data);



		



	}



	/**



	* Function Name - subscription_log()



	* Function Description  -   Subscription logs on dashboard



	*/



	public function subscription_log(){



		$user_id = $this->session->userdata('user_id');



		$this->load->model('SubscriptionModel','SubscriptionModel');



		$UserSubscriptionInfo = $this->SubscriptionModel->getAllUserSubscription($user_id);



		$this->data['UserSubscriptionInfo'] = $UserSubscriptionInfo;



		//echo $this->db->last_query();



		//pr($UserSubscriptionInfo);die;



		$this->load->view('dashboard/subscription_log',$this->data);



		



	}



	/**



	* Function Name - deletekey()



	* Function Description  -  Delete Key



	*/



	public function deletekey($keyID = ''){



	$keyID = $this->input->post('KeyID');



		$userID = $this->session->userdata('user_id');



		if($keyID == '' || $keyID == '0' || $keyID == NULL ) {



			redirect('dashboard/manage');		



		}



			$this->load->model('CompanyModel','CompanyModel');



		if($keyID != ''){



			$keyInfo = $this->CompanyModel->keyInfoByID($keyID);



			if($this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR || $keyInfo['KeyOwner'] == $userID){



			



				$keyData['DeletedAt'] = date($this->config->item('sitedatedbtimerev'));



				$keyData['DeletedBy'] = $userID;				



				$this->UniversalModel->save(TABLE_COMPANY_KEY,$keyData,'ID',$keyID);



				if($keyInfo['IssuedTo']!="" && $keyInfo['IssuedTo']!=NULL){



					$companyUserData['DeletedAt'] = date($this->config->item('sitedatedbtimerev'));



					$companyUserData['DeletedBy'] = $userID;				



					$this->UniversalModel->save(TABLE_COMPANY_USER,$companyUserData,'UserID',$keyInfo['IssuedTo'],'CompanyID',$keyInfo['CompanyID']);



				}



				



					$getCompanyKeys = $this->CompanyModel->getCompanyKeys($userID);



					$output = array('KeyRecords'=>$getCompanyKeys,'Error'=>'0');



					echo json_encode($output);



			}else {



				//$this->session->set_flas



					$getCompanyKeys = $this->CompanyModel->getCompanyKeys($userID);



					$output = array('KeyRecords'=>$getCompanyKeys,'Error'=>'1');



					echo json_encode($output);



				



			



			}



		}



	



	}



	/**



	* Function Name - notification()



	* Function Description  -  Notification Message



	*/



	public function notification(){	



		$this->load->view('dashboard/notification',$this->data);



	}



	



	/**



	* Function Name - companyLocationSubscription()



	* Function Description  -  company location subscription check



	*/



	public function companyLocationSubscription(){



	    $companyID = $this->input->post('id');

     

		$this->load->model('CompanyModel','CompanyModel');

		$this->load->model('SubscriptionModel','SubscriptionModel');

		$userID = $this->session->userdata('user_id');



		if($companyID!="" && $userID!=""){	

       

			$checkOnwerInfo = $this->CompanyModel->getCompanyKeyInfo($companyID,$userID);



            

			$ownerID = $checkOnwerInfo['KeyOwner'];



			if($ownerID!=""){



				$ownerSubscription = $this->SubscriptionModel->getUserLastSubscription($ownerID);	



				if($ownerSubscription['EndDate'] < date($this->config->item('sitedatedbrev'))) {



					echo "yes";



				}else{



					echo "no";



				}



			}



		}die;



	}



	



	



}



/* End of file dashboard.php */



/* Location: ./application/controllers/dashboard.php */