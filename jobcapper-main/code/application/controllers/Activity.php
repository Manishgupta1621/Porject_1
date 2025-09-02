<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Activity extends MY_Controller {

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

					$this->load->helper('general');	

					$this->load->helper('date');	

					$this->load->model('TaskModel','TaskModel'); 

					$this->load->model('ActivityModel','Activity');

			}

			//load helpers

	/**

	* Function Name - request()

	* Function Description  -   Show Pending Request

	*/	

	public function index(){
		
		$this->load->model('JobModel','JobModel');

		$user_id = $this->session->userdata('user_id');

		$CompanyID = $this->session->userdata('CompanyID');

		$activity_type = $this->UniversalModel->getRecords(TABLE_COMPANY_ACTIVITY_TYPE,array());
		$this->data['activity_type'] =$activity_type;		
		$company_activity_records = $this->CompanyActivityModel->getActivity($CompanyID);
		$this->data['company_activity_records'] =$company_activity_records;

		$getCompanyKeyList = $this->Activity->getKeyRequestList($user_id);	

		

		$pendingHandshakeRequest = $this->Activity->get_pending_request($user_id);	

			//echo $this->db->last_query();die;

		$this->data['pendingHandshakeRequest'] =$pendingHandshakeRequest;

		$this->data['getCompanyKeyList'] =$getCompanyKeyList;	

		$this->data['UserCompanyRoleList'] =	$this->JobModel->getPersonRoleList();

		$AssignedLeads = $this->JobModel->getAssignedLead($this->data['UserCompanyRoleList']);	

		$this->data['AssignedLeads'] =$AssignedLeads;

		/* Get Un Assigned Leads */

		$UnAssignedLeads = $this->JobModel->getAssignedLead($this->data['UserCompanyRoleList'],'','un-assigned');	

	

		$this->data['UnAssignedLeads'] =$UnAssignedLeads;

		

			/*$AssignedtaskList = $this->TaskModel->getOwnTaskList();

			$countAssignedJob = 0;

			if(isset($AssignedtaskList) && is_array($AssignedtaskList) && count($AssignedtaskList)>0){
				$countAssignedJob  = count($AssignedtaskList);
			}

			$this->data['countAssignedJob'] = $countAssignedJob;
			$getpendingRequestList = $this->Activity->count_get_pending_request($user_id);		
			$this->data['getpendingRequestList'] = $getpendingRequestList;
			//$this->data['getpendingRequestList'] = $getpendingRequestList;*/

			

			$user_id = $this->session->userdata('user_id');

		$this->load->model('CompanyModel','CompanyModel');

		$getCompanyKeys = $this->CompanyModel->getCompanyKeys($user_id);

		$this->data['getCompanyKeys'] = $getCompanyKeys;
			$this->load->view('activity/activity-list',$this->data);


	}

	/**

	* Function Name - request()
	* Function Description  -   Show Pending Request
	*/	

	public function request(){

		redirect('activity/index');
		$user_id = $this->session->userdata('user_id');

		//$getpendingRequestList = $this->Activity->get_pending_request($user_id);

		$getpendingRequestList = $this->Activity->count_get_pending_request($user_id);	

		$this->data['getpendingRequestList'] = $getpendingRequestList;
		//$this->data['getpendingRequestList'] = $getpendingRequestList;

		$this->load->view('activity/activity-list',$this->data);


	}


	/**
	* Function Name - approve()

	* Function Description  -   approve Request

	*/

	public function approve(){
			$friend_id = $this->input->post('friend_id'); 
			$requeststatus = $this->input->post('requeststatus'); 
			$user_id = $this->session->userdata('user_id');
			$friendData = array();
			$friendData['Status'] = '1';
			$friendData['UpdatedBy'] = $user_id;
			$changefriendstatus = $this->UniversalModel->save(TABLE_FRIENDS,$friendData,'ID',$friend_id);
			$getpendingRequestList = $this->Activity->get_pending_request($user_id);
			print json_encode($getpendingRequestList);
	}


	/**
	* Function Name - change_key_status()
	* Function Description  -   change key status
	*/
	public function change_key_status(){
			$company_key_id = $this->input->post('company_key_id'); 
			$requeststatus = $this->input->post('requeststatus'); 
			$user_id = $this->session->userdata('user_id');
			$KeyData = array();
			if($requeststatus=='approve'){
				$KeyData['Status'] = '1';
			}elseif($requeststatus=='reject'){
				$KeyData['CompanyID'] = NULL;

				$KeyData['CompanyPersonRole'] = NULL;

				$KeyData['IssuedBy'] = NULL;

				$KeyData['IssuedTo'] = NULL;

				$KeyData['KeySecret'] = NULL;

				$KeyData['Status'] = NULL;
			}else {
				$KeyData['Status'] = '0';
			}			
			$KeyData['UpdatedBy'] = $user_id;
			$this->UniversalModel->save(TABLE_COMPANY_KEY,$KeyData,'ID',$company_key_id);

			$getCompanyKeyInformation = $this->Activity->getKeyDetailById($company_key_id);

			//pr($getCompanyKeyInformation);

			$result= $this->Activity->checkCompanyUser($getCompanyKeyInformation['IssuedTo'],$getCompanyKeyInformation['CompanyID']);

			//echo $this->db->last_query();die;

			//pr($result);die;

			if($result=='0' && $KeyData['Status']=='1'){					

					// Save Person Data

					$PersonData['FirstName'] =   $getCompanyKeyInformation['FirstName'];

					$PersonData['LastName'] =   $getCompanyKeyInformation['LastName'];

					$PersonData['EmailAddress'] =   $getCompanyKeyInformation['UserEmail'];

					$PersonData['CompanyID']= $getCompanyKeyInformation['CompanyID'];

					$PersonData['UpdatedBy']= $user_id; 

					$PersonData['CreatedBy']= $user_id;					

					$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);

					// Save Company User					

					/* $companyUserData['UserID'] =   $getCompanyKeyInformation['IssuedTo'];

					$companyUserData['CompanyID']= $getCompanyKeyInformation['CompanyID'];; 

					$companyUserData['PersonID']= $PersonID; 

					$companyUserData['UpdatedBy']= $user_id; 

					$companyUserData['CreatedBy']= $user_id;					

					$PersonID =  $this->UniversalModel->save(TABLE_COMPANY_USER,$companyUserData); */	

					

			

			}
			$getpendingRequestList = $this->Activity->getKeyRequestList($user_id);	
			//pr($getpendingRequestList);die;		
			print json_encode($getpendingRequestList);
	}

	

	/**

	* Function Name - change_friend_request_status()

	* Function Description  -   change Friend Request Status

	*/

	public function change_friend_request_status(){

			$friend_id = $this->input->post('friend_id'); 

			$requeststatus = $this->input->post('requeststatus'); 

			$user_id = $this->session->userdata('user_id');

			$FriendData = array();

			if($requeststatus=='approve'){

				$FriendData['Status'] = '1';

			}elseif($requeststatus=='reject'){

				$FriendData['Status'] = '2';

			}else {

				$FriendData['Status'] = '0';

			}			

			$FriendData['UpdatedBy'] = $user_id;

			$this->UniversalModel->save(TABLE_FRIENDS,$FriendData,'ID',$friend_id);

			

			$getpendingRequestList = $this->Activity->get_pending_request($user_id);	

			//pr($getpendingRequestList);die;		

			print json_encode($getpendingRequestList);

	}


	/**

	* Function Name - reject()
	* Function Description  -   reject Request
	*/	

	public function reject(){

			$friend_id = $this->input->post('friend_id'); 
			$requeststatus = $this->input->post('requeststatus'); 
			$user_id = $this->session->userdata('user_id');
			$friendData = array();
			$friendData['Status'] = '2';
			$friendData['UpdatedBy'] = $user_id;
			$changefriendstatus = $this->UniversalModel->save(TABLE_FRIENDS,$friendData,'ID',$friend_id);
			$getpendingRequestList = $this->Activity->get_pending_request($user_id);
			print json_encode($getpendingRequestList);
	}

	/**

	* Function Name - getactivityList()
	* Function Description  -   get activity list
	*/

	public function getactivityList(){

		$listValue = $this->input->post('ActivityIds');

		$limit = $this->input->post('Limit');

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

	  $ActivityIds = rtrim($ActivityIds,",");
	  $companyID = $this->session->userdata('CompanyID');	  
	 $company_activity_records = $this->CompanyActivityModel->getActivityByType($companyID, $ActivityIds,$startLimit,$EndLimit);

	// echo $this->db->last_query();die;
	 $this->data['company_activity_records'] =$company_activity_records;	
	$this->load->viewblank('activity/get-activity-list',$this->data);
	}

}


/* End of file activity.php */

/* Location: ./application/controllers/activity.php */