<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Ajaxdata extends MY_Controller {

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
				$this->load->model('UserModel','UserModel');
				$this->load->model('JobModel','JobModel');
				$this->load->helper('general');
				do_magic();
			}
	/**
	 * Function Name - getsaleperson()
	 * Function Description  -   get sales person 
	 */	 
	 public function getSaleperson(){ 
		$data = $this->JobModel->getSalesperson(); 
		$jsonData = array();
		$i = 0;
		if(isset($data) && is_array($data) && count($data)>0){
			
			foreach($data as $record){
				$jsonData[$i]['key'] = $record['PersonID'];
				$jsonData[$i]['value'] = $record['SalePersonName'];
				$i++;
			}
		}
		
		echo json_encode($jsonData);
	 }
	 
	 /**
	 * Function Name - getManager()
	 * Function Description  -   get manager
	 */	 
	 public function getManager(){ 
		$data = $this->JobModel->getManager(); 
		$jsonData = array();
		$i = 0;
		if(isset($data) && is_array($data) && count($data)>0){
			
			foreach($data as $record){
				$jsonData[$i]['key'] = $record['PersonID'];
				$jsonData[$i]['value'] = $record['ManagerName'];
				$i++;
			}
		}
		
		echo json_encode($jsonData);
	 }
	  /**
	 * Function Name - get_profile_categories()
	 * Function Description  -   get Profile Categories
	 */	 
	 public function get_profile_categories(){ 
		$this->load->model('UserModel','UserModel');
		$ProfileID = $this->input->post('ProfileID');
		$profileData =  $this->UniversalModel->getRecord(TABLE_PROFILE,array('ID'=>$ProfileID));	
		$userProfileCategories = $profileData->ProfileCategories;
		
		$profileCategoriesData = $this->UserModel->getProfileCategories();
		
		$profileCategories = array();
		foreach($profileCategoriesData as $cat){
			if($cat['Parent'] && array_key_exists($cat['Parent'], $profileCategories)){
				$profileCategories[$cat['Parent']]['ChildCategories'][] = $cat;
			}
			else{
				$profileCategories[$cat['ID']] = $cat;
			}
		}
		$data['profileCategories'] = $profileCategoriesData; 
		$data['userProfileCategories'] =$userProfileCategories; 
		$data['ProfileID'] =$ProfileID; 
		 $this->load->viewblank('profile/profile-categories',$data);
		
	 }
	 
	 
	 
	 /**
	 * Function Name - getInsuranceAdjustor()
	 * Function Description  -   get Insurance Adjustor
	 */	 
	 public function getInsuranceAdjustor(){ 
		$data = $this->JobModel->getInsuranceAdjustor(); 
		$jsonData = array();
		$i = 0;
		if(isset($data) && is_array($data) && count($data)>0){
			
			foreach($data as $record){
				$jsonData[$i]['key'] = $record['PersonID'];
				$jsonData[$i]['value'] = $record['Name'];
				$i++;
			}
		}
		
		echo json_encode($jsonData);
	 }
	 /**
	 * Function Name - update_card_info()
	 * Function Description  -   Update Card infomartion
	 */		 
	 public function update_card_info(){
		 
		 $data = array();
		 if($this->input->post('first_name')){
			 $data['FirstName'] = $this->input->post('first_name');
			 $showString =   $data['FirstName'];
		 }
			if($this->input->post('custom_line')){
			$custom_line_data = array();
			$custom_line_data[] = $this->input->post('custom_line');
			 $data['CustomLine'] = json_encode($custom_line_data);
			 $showString =    $this->input->post('custom_line');;
		 }
		 if($this->input->post('last_name')){
			 $data['LastName'] = $this->input->post('last_name');
			 $showString =   $data['LastName'];
		 }
		  if($this->input->post('company_name')){
			 $data['CompanyName'] = $this->input->post('company_name');
			  $showString =   $data['CompanyName'];
		 }
		 
		if($this->input->post('id')){			
			 $this->UniversalModel->save(TABLE_PROFILE,$data,'ID',$this->input->post('id'));
			echo  $showString;
		}
	 }
	 /**
	 * Function Name - assign_person()
	 * Function Description  -   Assign Person 
	 */	
	 public function assign_person(){
		 $data =array();		
		 $data['JobID'] = $this->input->post('JobID');
		  $data['JobPreset'] = $this->input->post('JobPreset');
		   $data['JobNumber'] = $this->input->post('JobNumber');
		 $this->load->viewblank('activity/assign-person',$data);
	 }
	 /**
	 * Function Name - edit_client_address()
	 * Function Description  -   Edit Client Address
	 */	
	 public function edit_client_address(){
		 $data =array();		
		 $data['AddressID'] = $this->input->post('AddressID');	
			if( $data['AddressID']!=""){
			
				$clientAddress = $this->UniversalModel->getAddressByID($data['AddressID']);
			$data['clientAddress'] = $clientAddress;
			}
			$data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());
		 $this->load->viewblank('ajaxdata/edit-client-address',$data);
	 }
	 
	 /**
	 * Function Name - edit_client_address()
	 * Function Description  -   Edit Client Address
	 */	
	 public function edit_profile_image(){
		 $data =array();
		$UserId = $this->session->userdata('user_id');	
		$GetProfile = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$UserId));
		$data['UserProfilePics'] = $this->UserModel->UserDefaultProfilePic($GetProfile->ProfileImage);	
		$data['ProfileID'] = 	$GetProfile->ID;
		$this->load->viewblank('ajaxdata/edit-profile-image',$data);
	 }
	 
	 /**
	 * Function Name - edit_client_address()
	 * Function Description  -   Edit Client Address
	 */	
	 public function save_profile_image(){
		$UserId = $this->session->userdata('user_id');
		$GetProfile = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$UserId));	
		if($_POST){
			if($_FILES['user_profile_image']['name'] !=''){
				$imgName = str_replace(' ', '-', $_FILES['user_profile_image']['name']);
				$imgName = "Jobcapper-".$imgName;
				$config['upload_path'] = './assets/UserProfiles/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$config['create_thumb'] = TRUE;
				$config['maintain_ratio'] = TRUE;
				$config['width'] = 90;
				$config['height'] = 90;
				$config['file_name']  = $imgName;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);		  
				$result = $this->upload->do_upload('user_profile_image');				
				$this->load->library('image_lib');
				$file_path = $config['upload_path'].$imgName;
				$img_cfg['image_library'] = 'gd2';
				$img_cfg['source_image'] = $file_path;
				$img_cfg['maintain_ratio'] = TRUE;
				//$img_cfg['create_thumb'] = TRUE;
				$img_cfg['new_image'] = $config['upload_path'].'thumbs/'.$imgName;
				$img_cfg['width'] = 80;
				$img_cfg['quality'] = 100;
				$img_cfg['height'] = 80;
				$this->image_lib->initialize($img_cfg);
				$this->image_lib->resize();				
				$userInfo = array(	
							'Name'=>$imgName,
							'Filepath'=>$imgName,	
							'CreatedBy'=>$UserId,
							'UpdatedBy'=>$UserId,
							'UserID'=>$UserId
							);
				$userImageID =  $this->UniversalModel->save(TABLE_USER_IMAGE,$userInfo);
				$UpdateDefaultProfile = array(
							'ProfileImage'=>$userImageID				
							);
				if(isset($GetProfile->UserID) && $GetProfile->UserID!="") {
					$this->UniversalModel->save(TABLE_PROFILE,$UpdateDefaultProfile,'UserID',$UserId);
				}else {
					$InsertDefaultProfile = array(
							'ProfileImage'=>$userImageID,
							'UserID'=>$UserId
							);
					 $this->UniversalModel->save(TABLE_PROFILE,$InsertDefaultProfile);
				}
				echo '1';
			}else {
				echo '0';
			}
			
		}
	 }
	 
	 
	 /**
	 * Function Name - save_client_address()
	 * Function Description  -   Save Client Address
	 */	
	 public function save_client_address(){
		 $data =array();		
			$data['AddressID'] = $this->input->post('AddressID');	
			if($data['AddressID']!=""){
			
				$client_address_data = array();
				$client_address_data['AddressLine1'] = $this->input->post('AddressLine1');
				$client_address_data['AddressLine2'] = $this->input->post('AddressLine2');
				$client_address_data['City'] 		 = $this->input->post('City');
				$client_address_data['State']		 = $this->input->post('State');
				$client_address_data['Zip']			 = $this->input->post('Zip');	
					
				$this->UniversalModel->save(TABLE_ADDRESS,$client_address_data,'ID',$data['AddressID']);
				$clientAddress = $this->UniversalModel->getAddressByID($data['AddressID']);
				$data['clientAddress'] = $clientAddress;
				
			}
		 $this->load->viewblank('ajaxdata/display-client-address',$data);
	 }
	 /**
	 * Function Name - assign_person()
	 * Function Description  -   Assign Person 
	 */	
	 public function change_sales_person(){
	 $this->load->model('PaymentModel','PaymentModel');
		 $data =array();		
		 $data['JobID'] = $this->input->post('JobID');
		 $data['JobPreset'] = $this->input->post('JobPreset');
		 $data['JobNumber'] = $this->input->post('JobNumber');
		 $data['JobAssigmentID'] = $this->input->post('JobAssigmentID');
		 $data['PersonID'] = $this->input->post('PersonID');
		 
		 $salesperson = $this->PaymentModel->getSalesperson();
		 $data['salesperson'] = $salesperson;
		 $this->load->viewblank('ajaxdata/change-sales-person',$data);
	 }
	 /**
	 * Function Name - assign_manager()
	 * Function Description  -   Assign ManagerName 
	 */	
	 public function assign_manager(){
		 $data =array();		
		 $data['PersonID'] = $this->input->post('PersonID');
		 $managerList = $this->JobModel->getManager();
		 $data['managerList'] = $managerList;
		  $this->load->viewblank('dashboard/assign-manager',$data);
	 }
	 /**
	 * Function Name - card_phone_number()
	 * Function Description  -   Show Phone List on Business Card
	 */	
	  public function card_phone_number(){
		  $this->load->model('UserModel','UserModel');
		   $this->load->model('CompanyModel','CompanyModel');
		  $company_id = $this->session->userdata('CompanyID');
		  
		 $data =array();
		 $PersonID = $this->input->post('PersonID');
		 $ProfileID = $this->input->post('ProfileID');
		 $data['ProfileID'] = $ProfileID;
		 $data['PersonID'] = $PersonID;
		 $data['PersonPhoneData'] = $this->UserModel->getPersonPhoneData($PersonID);
		 $data['CompanyPhoneData'] = $this->CompanyModel->getCompanyPhoneNumber($company_id);
		 $this->load->viewblank('profile/card-phone-number',$data);
	 }
	 
	 /**
	 * Function Name - save_assign_manager()
	 * Function Description  -   Assign Manager on Sales Person
	 */		 
	 function save_assign_manager(){
			$UserId = $this->session->userdata('user_id');
			$SalePersonID = $this->input->post('SalePersonID');
			$ManagerID = $this->input->post('ManagerID');			
			if($ManagerID!="" && $SalePersonID!="") {
				$checkAssingedManager = $this->UserModel->checkAssignManager($SalePersonID,$ManagerID);
				if($checkAssingedManager == 0 ) {
					$AssignManagerData = array();
					$AssignManagerData['EmployeeID'] = $SalePersonID;
					$AssignManagerData['ManagerID'] = $ManagerID;
					$AssignManagerData['RoleID'] = COMPANY_ROLE_SALEPERSON;
					$AssignManagerData['CreatedBy'] = $UserId;	
					$AssignManagerData['UpdatedBy'] = $UserId;
					$this->UniversalModel->save(TABLE_MANAGER_RELATIONSHIP,$AssignManagerData);
				}

				
			}
			$managerList = $this->JobModel->getManager();
		    $data['managerList'] = $managerList;
			$this->load->model('DashboardModel','DashboardModel');
			$getSalespersonList = $this->DashboardModel->AssignedSalesPersonList();
			$data['SalesPersonList'] = $getSalespersonList;
			$this->load->viewblank('ajaxdata/assign-manager',$data);
			
			
			
	 }
	  
	  /**
	 * Function Name - card_address()
	 * Function Description  -   Address List on Business Card
	 */	
	  public function card_address(){
		  $this->load->model('UserModel','UserModel');
		   $this->load->model('CompanyModel','CompanyModel');
		  $company_id = $this->session->userdata('CompanyID');
		  
		 $data =array();
		 $PersonID = $this->input->post('PersonID');
		 $ProfileID = $this->input->post('ProfileID');
		 $data['ProfileID'] = $ProfileID;
		 $data['PersonID'] = $PersonID;
		 $data['PersonAddress'] = $this->UserModel->getPersonAddress($PersonID);		 
		 $data['CompanyAddress'] = $this->CompanyModel->getCompanyAddress($company_id);
		 $data['AddressList'] = array_merge( $data['PersonAddress'], $data['CompanyAddress']);
		 $this->load->viewblank('profile/card-address-list',$data);
	 }
	 
	 /**
	 * Function Name - save_profile_address()
	 * Function Description  -   Save Address on Profile
	 */	
	 
	public function  save_profile_address(){		
		$profile_id = $this->input->post('profile_id');
		$address_id = $this->input->post('address_id');		
		 $data = array();		
		if($address_id!="" && $profile_id!=""){	
			$data['PrimaryAddress'] = $address_id;		
			 $this->UniversalModel->save(TABLE_PROFILE,$data,'ID',$profile_id);
			 echo '1';
		}		
	}
	/**
	 * Function Name - save_profile_address()
	 * Function Description  -   Save Address on Profile
	 */	
	 
	public function  assign_manager_saleperson(){		
		$SalePersonID = $this->input->post('SalePersonID');
		$ManagerID = $this->input->post('ManagerID');	
		
			$data = array();	
			$UserID = $this->session->userdata('user_id');
		if($SalePersonID!=""){
				
			if($ManagerID!=''){
				
			 $checkEmployeRecord = $this->UniversalModel->getRecord(TABLE_MANAGER_RELATIONSHIP,array('EmployeeID'=>$SalePersonID));
				
			 if(!empty($checkEmployeRecord) && $checkEmployeRecord->ID !="") {
				 
				 $data['ManagerID'] = $ManagerID;
				 $data['UpdatedBy'] = $UserID;	
				 $data['DeletedAt'] = NUll;
				 $data['DeletedBy'] = Null;		
				
					$this->UniversalModel->save(TABLE_MANAGER_RELATIONSHIP,$data,'EmployeeID',$SalePersonID);
				 
				//echo $this->db->last_query();
			 
			 }else {
			 
				$data['EmployeeID'] = $SalePersonID;
				$data['ManagerID'] = $ManagerID;
				$data['CreatedBy'] = $UserID;
				$data['UpdatedBy'] = $UserID;
				$data['RoleID'] = 1;				
				$this->UniversalModel->save(TABLE_MANAGER_RELATIONSHIP,$data);
				 
				//echo $this->db->last_query();
			 }
		
			}else{
					
					$data['EmployeeID'] = $SalePersonID;
					$this->UniversalModel->deleteRecord(TABLE_MANAGER_RELATIONSHIP,$data);
					
			}
			
			$managerList = $this->JobModel->getManager();
		    $data['managerList'] = $managerList;
			$this->load->model('DashboardModel','DashboardModel');
			$getSalespersonList = $this->DashboardModel->AssignedSalesPersonList();
			$data['SalesPersonList'] = $getSalespersonList;
			$this->load->viewblank('ajaxdata/assigned_manager_data',$data); 
		}
			
	die();		
	}
	 /**
	 * Function Name - save_profile_address()
	 * Function Description  -   Save Address on Profile
	 */	
	 
	public function  save_profile_category(){	
$this->load->model('UserModel','UserModel');
		 $ProfileID = $this->input->post('profile_id');
			$profileCategories = $this->input->post('profileCategories');
			$profileCatIds = '0,';		
		 if(isset($profileCategories) && is_array($profileCategories) && count($profileCategories)>0){
		
				foreach($profileCategories as $key=>$val){					
					if($val == 'on'){						
						 $profileCatIds.= $key.',';
					}					
				}
				$profileCatIds = rtrim($profileCatIds,",");
				 //echo $profileCatIds;
					if($ProfileID!=""){					
						$profileInfo = array(	
							'ProfileCategories'=>$profileCatIds
							);
					$this->UniversalModel->save(TABLE_PROFILE,$profileInfo,'ID',$ProfileID);
				}
		 }
		 
		//echo $this->db->last_query();die;
		$profileData =  $this->UniversalModel->getRecord(TABLE_PROFILE,array('ID'=>$ProfileID));	
		 $userProfileCategories = $profileData->ProfileCategories;
		$userProfileCategories = explode(',',$userProfileCategories);
		$profileCategoriesData = $this->UserModel->getProfileCategories();	
		$profileCategories = array();
		foreach($profileCategoriesData as $cat){			
				$profileCategories[$cat['ID']] = $cat;
		}
		
		$profile_category_name = array();
		foreach ($profileCategories as $cat){
			if(in_array($cat['ID'],$userProfileCategories)){
					if($cat['ID']!="1"){
						$profile_category_name[]=$cat['Label'];
					}
			}
		}
		$profilecategoryname = array();
		foreach($profile_category_name as $key=>$value){
			if($key<=4){
				$profilecategoryname[]['Name']= $value;
			}
		}
		
		echo json_encode($profilecategoryname);
		
	}
	
	 /**
	 * Function Name - save_profile_address()
	 * Function Description  -   Save Profile Address
	 */
	public function  save_profile_phone(){		
		$profile_id = $this->input->post('profile_id');
		$phone_id = $this->input->post('phone_id');		
		 $data = array();		
		if($phone_id!="" && $profile_id!=""){	
			$data['PrimaryPhone'] = $phone_id;		
			 $this->UniversalModel->save(TABLE_PROFILE,$data,'ID',$profile_id);
			 echo '1';
		}		
	}
	/**
	 * Function Name - change_jobassignment()
	 * Function Description  -   Save Assign Lead
	 */		 
	 public function change_jobassignment(){		 
		 $job_assignment_data = array();
		 $this->input->post('job_assignment_id');
		 
		 $job_assignment_data['PersonID'] = $this->input->post('salepersonid');
		 if($this->input->post('job_assignment_id') && $this->input->post('salepersonid') ) {			 
			 $this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$job_assignment_data,'ID',$this->input->post('job_assignment_id'));
		 }		 
		 echo 1;
	 }
	 /**
	 * Function Name - save_assign_lead()
	 * Function Description  -   Save Assign Lead
	 */		 
	 public function save_assign_lead(){		 
		 $job_assignment_data = array();
		 $job_assignment_data['JobID'] = $this->input->post('job_id');
		 $job_assignment_data['RoleID'] =$this->input->post('role_id');
		 $job_assignment_data['PersonID'] = $this->input->post('recipient');
		 if($this->input->post('job_id') && $this->input->post('role_id') && $this->input->post('recipient')) {			 
			 $this->UniversalModel->save(TABLE_JOB_ASSIGNMENT,$job_assignment_data);
		 }		 
		 echo 1;
	 }
	 /**
	 * Function Name - TopSalesPersonList()
	 * Function Description  -   Top Sales Person List
	 */		 
	 public function TopSalesPersonList(){		 
		$timeDuration = $this->input->post('timeDuration');
		$this->load->model('DashboardModel','DashboardModel');
		$CompanyID = $this->session->userdata('CompanyID');
		$user_id = $this->session->userdata('user_id');		
		$TopSalesPerson = $this->DashboardModel->TopSalesPerson($CompanyID,$timeDuration);	
		echo json_encode($TopSalesPerson);
	 }
	 
	 

}

/* End of file ajaxdata.php */
/* Location: ./application/controllers/ajaxdata.php */