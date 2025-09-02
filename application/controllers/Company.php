<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Company extends MY_Controller {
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
			$this->load->model('CompanyModel'); 
			$this->load->model('SubscriptionModel'); 
			$this->load->model('UserModel');  
			$this->load->helper('general');
        }
	/**
	* Function Name - index()
	* Function Description  -   Show Company Details and Edit Company Details
	*/	
	public function index()
	{
			
		$authorized  = false;
		/*check_privileges('company-settings')==true ||*/
		if(check_privileges('company-settings-page')==true || $this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID')==USER_ROLE_PROFESSIONAL_USER) { 		
		 $authorized = true;
		}		
		if($authorized == false){
			redirect("dashboard/nopermisson");
		}
		//pr($this->session->userdata); 		
		$this->data['title'] = 'Administration > Company Settings';
		$UserId = $this->session->userdata('user_id');
		$UserRoleID = $this->session->userdata('UserRoleID');
			if($_POST) {
					$company_id = $this->input->post('company_id');	
					$this->form_validation->set_rules("company_name", "Company Name", "trim|required");
				if($this->form_validation->run() == FALSE){
				}else{
					//Update Accounting 
						$PaymentSettingId = $this->input->post('PaymentSettingId');
						$PaymentSettingData['CommissionOnProfit']=   str_replace("%",'',trim($this->input->post('CommissionOnProfit'))); 
						$PaymentSettingData['CommissionOnGross']=  str_replace("%",'',trim($this->input->post('CommissionOnGross')));
						$PaymentSettingData['ManagementFee']=  str_replace("%",'',trim($this->input->post('ManagementFee')));
						$PaymentSettingData['OverheadCosts']=  str_replace("%",'',trim($this->input->post('OverheadCosts')));
						$PaymentSettingData['DrawOnClientPayments']=  str_replace("%",'',trim($this->input->post('DrawOnClientPayments'))); 
						$PaymentSettingData['DrawOnContractAmount']=  str_replace("%",'',trim($this->input->post('DrawOnContractAmount'))); 
						$PaymentSettingData['UpdatedBy']= $UserId; 
						if($PaymentSettingId!="" && $PaymentSettingId!=null){
							$this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData,"ID",$PaymentSettingId);
						}else {
							$PaymentSettingId = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);
						}	
						// end Update Accounting 
						$CompanyUpdate['Name']= $this->input->post('company_name'); 
						$CompanyUpdate['PaymentSettingsID']= $PaymentSettingId; 
						$CompanyUpdate['UpdatedBy']= $UserId; 	
						if($company_id == ''){
							$CompanyUpdate['CreatedBy']= $UserId; 							$company_id = $this->UniversalModel->save(TABLE_COMPANY,$CompanyUpdate);	
						}else {	
						$this->UniversalModel->save(TABLE_COMPANY,$CompanyUpdate,"ID",$company_id);	
						}
						$getCompanyPhoneDetail = $this->CompanyModel->getCompanyPhoneNumber($company_id);
						$phone_ids = array();
						if(!empty($getCompanyPhoneDetail)){
							foreach($getCompanyPhoneDetail as $phoneid){
								$phone_ids[]= $phoneid['PhoneNumberID'];
							}
						}
						// Insert data in phone number table
						if($this->input->post('phoneid')){
							$phoneid = $phoneid = $this->input->post('phoneid');
						}else{
							$phoneid =array();
						}
						$phonenumber = $this->input->post('phonenumber');
						$phonetype = $this->input->post('phonetype');
						$areacode = $this->input->post('areacode');
						$phonenumber = $this->input->post('phonenumber');
						$phonenumber_new = $this->input->post('phonenumber_new');
						$phonetype = $this->input->post('phonetype');
						$phonetype_new = $this->input->post('phonetype_new');
						$areacode = $this->input->post('areacode');
						$areacode_new = $this->input->post('areacode_new');
						$phone_id_size = sizeof($phone_ids);
						$phoneid_size = sizeof($phoneid);
						$phone_diff = array();
							if($phone_id_size > $phoneid_size){
								$phone_diff = array_diff($phone_ids,$phoneid);
							}else{
								$phone_diff = array_diff($phoneid,$phone_ids);
							}
						if(!empty($phoneid)){
							foreach($phoneid as $key => $phone_val){
								if(in_array($phone_val,$phone_ids)){
									$this->data['PhoneNumbers'] = array(
											'CountryCode'=>getCountryCode(), 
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
						// Delete data in phone number and personphone table
						if(!empty($phone_diff)){
							$phoneData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
							$phoneData['DeletedBy']= $UserId;
								foreach($phone_diff as $ph_diff){
									$this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$ph_diff);
									$this->UniversalModel->save(TABLE_COMPANY_PHONE_NUMBER,$phoneData,"PhoneNumberID",$ph_diff);
								}
						}
						// Update data in phonenumber table
						if(!empty($phonenumber_new)){
							foreach($phonenumber_new as $key => $phone_new){
								$this->data['PhoneNumbers'] = array(	
											'CountryCode'=>getCountryCode(),
											'AreaCode '=>$areacode_new[$key],
											'Number'=>$phone_new,
											'PhoneType'=>$phonetype_new[$key],
											'CreatedBy'=>$UserId,
											'UpdatedBy'=>$UserId
										);
								$ph_number =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data['PhoneNumbers']);
								// Update data in company phone number table
								$this->data = array(	
										'CompanyID'=>$company_id, 
										'PhoneNumberID '=>$ph_number,
										'CreatedBy'=>$UserId,
										'UpdatedBy'=>$UserId
										);
								$companyphone =  $this->UniversalModel->save(TABLE_COMPANY_PHONE_NUMBER,$this->data);
							}
						}					
							$getCompanyAddressDetail = $this->CompanyModel->getCompanyAddress($company_id);
							$address_ids = array();
							if(!empty($getCompanyAddressDetail)){
								foreach($getCompanyAddressDetail as $addressid){
									$address_ids[]= $addressid['AddressID'];
								}
							}
							if($this->input->post('address_id')){
								$address_id = $this->input->post('address_id');
							}else{
								$address_id =array();
							}
							$addressline1 = $this->input->post('addressline1');
							$addressline1_new = $this->input->post('addressline1_new');
							$cities = $this->input->post('cities');
							$cities_new = $this->input->post('cities_new');
							$states = $this->input->post('states');
							$states_new = $this->input->post('states_new');
							$zipcode = $this->input->post('zipcode');
							$zipcode_new = $this->input->post('zipcode_new');
							$addresstype = $this->input->post('addresstype');
							$addresstype_new = $this->input->post('addresstype_new');
							$address_ids_size = sizeof($address_ids);
							$addressid_size = sizeof($address_id);
							$address_diff = array();
							if($address_ids_size > $addressid_size){
							$address_diff = array_diff($address_ids,$address_id);
							}else{
							$address_diff = array_diff($address_id,$address_ids);
							} 
							//echo '<pre>';print_r($address_diff);die;	
							//echo '<pre>';print_r($_POST);	
					      // Update data in address table
							if(!empty($address_id)){
								foreach($address_id as $key => $address_val){
									if(in_array($address_val,$address_ids)){
									$this->data['addressData'] = array(	
									'AddressLine1'=>$addressline1[$key], 
									'City '=>$cities[$key],
									'State '=>$states[$key],
									'AddressType '=>$addresstype[$key],
									'Zip '=>$zipcode[$key],
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
								);

								$address =  $this->UniversalModel->save(TABLE_ADDRESS,$this->data['addressData'],'ID',$address_val);
									}
								}
							}
							// Delete data in address and companyaddress table
							if(!empty($address_diff)){
								$addressData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
								$addressData['DeletedBy']= $UserId;
									foreach($address_diff as $add_diff){
										$this->UniversalModel->save(TABLE_ADDRESS,$addressData,"ID",$add_diff);
										$this->UniversalModel->save(TABLE_COMPANY_ADDRESS,$addressData,"AddressID",$add_diff);
									}
							}
						// Update data in address table
							if(!empty($addressline1_new)){
								foreach($addressline1_new as $key => $address_new){
									$this->data['addresData'] = array(	
												'AddressLine1'=>$address_new, 
												'City '=>$cities_new[$key],
												'State '=>$states_new[$key],
												'AddressType '=>$addresstype_new[$key],
												'Zip '=>$zipcode_new[$key],
												'CreatedBy'=>$UserId,
												'UpdatedBy'=>$UserId
												);
									$address =  $this->UniversalModel->save(TABLE_ADDRESS,$this->data['addresData']);
								// Update data in companyaddress table
									$this->data = array(	
									'CompanyID'=>$company_id, 
									'AddressID '=>$address,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);

								$comp_add =  $this->UniversalModel->save(TABLE_COMPANY_ADDRESS,$this->data);
								}
							}
							$this->checkCompanyUser($company_id);
							$this->updateCompanyPreset($company_id);
					$this->session->set_flashdata("success_msg", "Company setting updated successfully!");
					redirect("company-settings",'refresh');
				}


		}
		$States = $this->UniversalModel->getRecords(TABLE_STATES,array());	
		$PhoneTypes = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());	
		$AddressTypes = $this->UniversalModel->getRecords(TABLE_ADDRESS_TYPE,array());	
		$CompanyUserData = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID' => $UserId));

		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $CompanyUserData->CompanyID));		
		$this->data['CompanyData'] = $CompanyData;
		if($CompanyData && $CompanyData!="") {
			$PhoneNumber = $this->CompanyModel->getCompanyPhoneNumber($CompanyData->ID);	
			$CompanyAddresses = $this->CompanyModel->getCompanyAddress($CompanyData->ID);

			$CompanyPreset = $this->CompanyModel->getCompanyPreset($CompanyData->ID);
			$this->data['CompanyPhoneNumbers'] = $PhoneNumber;
			$this->data['CompanyAddresses'] = $CompanyAddresses;
			$this->data['CompanyPreset'] = $CompanyPreset;
		}

		//$CustomerData = $this->UniversalModel->getRecord(TABLE_CUSTOMER,array('ID' => getDefaultCustomerId()));
		$PaymentSettingsID = $CompanyData->PaymentSettingsID;
		$PaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PaymentSettingsID));
		$Privileges = $this->CompanyModel->getPrivileges($UserRoleID);
		$this->data['States'] = $States;
		$this->data['PhoneTypes'] = $PhoneTypes;
		$this->data['AddressTypes'] = $AddressTypes;
		$this->data['PaymentSettingData'] =  $PaymentSettingData;
		$this->data['Privileges'] =  $Privileges;
		$this->load->view('company/index',$this->data);
	}

	/**
	* Function Name - addphone()
	* Function Description  -    Add Company Phone Number
	*/
	public function addphone($company_id = ''){
		$UserId = $this->session->userdata('user_id');
		if($_REQUEST['FORMDATA']['phone_number']!="" && $_REQUEST['FORMDATA']['phone_type'] !="" ) {

				if($_REQUEST['FORMDATA']['phoneID']!="") {
						$phoneId = 	$_REQUEST['FORMDATA']['phoneID'];
						$phoneData['Number']= $_REQUEST['FORMDATA']['phone_number'];
						$phoneData['PhoneType']= $_REQUEST['FORMDATA']['phone_type']; 
						$phoneData['UpdatedBy']= $UserId; 
						## Save page data   
						$this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$phoneId);
						$GetPhoneData = $this->CompanyModel->getPhoneNumber($phoneId);	
						echo json_encode($GetPhoneData);

					}else {
						$result = array("error" => "0");
						$phoneData['Number']= $_REQUEST['FORMDATA']['phone_number'];
						$phoneData['PhoneType']= $_REQUEST['FORMDATA']['phone_type']; 
						
						$phoneData['CreatedBy']= $UserId; 	
						$phoneData['UpdatedBy']= $UserId; 						
						$PhoneId = $this->UniversalModel->save(TABLE_PHONE_NUMBER, $phoneData);
						$phoneDataCompany['CompanyID']= $CustomerID;
						$phoneDataCompany['PhoneNumberID']= $PhoneId; 
						$phoneDataCompany['CreatedBy']= $UserId; 	
						$phoneDataCompany['UpdatedBy']= $UserId; 
						$this->UniversalModel->save(TABLE_COMPANY_PHONE_NUMBER, $phoneDataCompany);
						$GetPhoneData = $this->CompanyModel->getPhoneNumber($PhoneId);
						$this->data['GetPhoneData'] = $GetPhoneData;
						$this->load->viewblank('company/ajaxphone',$this->data);
				}
		}else {
				echo 'error';

		}
	}
	/**
	* Function Name - phonedelete()
	* Function Description - Delete Company Phone Number
	*/
	public function phonedelete() {
		if($_REQUEST['phoneid'] ) {
			$UserId = $this->session->userdata('user_id');
			$phoneData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
			$phoneData['DeletedBy']= $UserId;
			## Save page data
			$this->UniversalModel->save(TABLE_COMPANY_PHONE_NUMBER,$phoneData,"PhoneNumberID",$_REQUEST['phoneid']);
			$this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$_REQUEST['phoneid']);
			//echo $this->db->last_query();
			echo 'phone_'.$_REQUEST['phoneid'];
		}else {
			echo 'error';
		}
	}
	/**
	* Function Name -  phoneedit()
	* Function Description - Edit Company Phone Number
	*/
	public function phoneedit() {
		if($_REQUEST['phoneid'] ) {
			$UserId = $this->session->userdata('user_id');
			$GetPhoneData = $this->CompanyModel->getPhoneNumber($_REQUEST['phoneid']);
			echo json_encode($GetPhoneData);
		}else {
			echo 'error';
		}
	}
	/**
	* Function Name -  phoneedit()
	* Function Description - Edit Company Phone Number
	*/
	public function editPreset() {
		if($_REQUEST['PresetId'] ) {
			$UserId = $this->session->userdata('user_id');
			$GetPresetData = $this->CompanyModel->getCompanyPresetByID($_REQUEST['PresetId']);
			echo json_encode($GetPresetData);
		}else {
			echo 'error';
		}
	}
	/**
	* Function Name -  addaddress()
	* Function Description - Add Company Address
	*/
	public function addaddress($CustomerID = ''){
		$UserId = $this->session->userdata('user_id');
		if($_REQUEST['FORMDATA']['address1']!="" && $_REQUEST['FORMDATA']['address1'] !="" ) {
				if($_REQUEST['FORMDATA']['addressID']!="") {
					$AddressId = 	$_REQUEST['FORMDATA']['addressID'];
					$AddressData['AddressLine1']= $_REQUEST['FORMDATA']['address1'];
					$AddressData['City']= $_REQUEST['FORMDATA']['city']; 
					$AddressData['State']= $_REQUEST['FORMDATA']['state'];
					$AddressData['AddressType']= $_REQUEST['FORMDATA']['address_type']; 
					$AddressData['Zip']=    $_REQUEST['FORMDATA']['zip'];	
					$AddressData['UpdatedBy']= $UserId;
					## Save page data   
					$this->UniversalModel->save(TABLE_ADDRESS,$AddressData,"ID",$AddressId);
					$GetPhoneData = $this->CompanyModel->getAddress($AddressId);	
					echo json_encode($GetPhoneData);
				}else {
					$result = array("error" => "0");
					$AddressData['AddressLine1']= $_REQUEST['FORMDATA']['address1'];
					$AddressData['City']= $_REQUEST['FORMDATA']['city']; 
					$AddressData['State']= $_REQUEST['FORMDATA']['state'];
					$AddressData['AddressType']= $_REQUEST['FORMDATA']['address_type']; 
					$AddressData['Zip']= $_REQUEST['FORMDATA']['zip'];					
					$AddressData['CreatedBy']= $UserId; 	
					$AddressData['UpdatedBy']= $UserId; 	
					$AddressId = $this->UniversalModel->save(TABLE_ADDRESS, $AddressData);
					$AddressDataCompany['CompanyID']= $CustomerID;
					$AddressDataCompany['AddressID']= $AddressId; 
					$AddressDataCompany['CreatedBy']= $UserId; 	
					$AddressDataCompany['UpdatedBy']= $UserId; 
					$this->UniversalModel->save(TABLE_COMPANY_ADDRESS, $AddressDataCompany);
					$GetAddressData = $this->CompanyModel->getAddress($AddressId);
					$this->data['GetAddressData'] = $GetAddressData;	
					$this->load->viewblank('company/ajaxaddress',$this->data);
				}
		}else {
				echo 'error';
		}
	}
	/**
	*  Function Name -  addressedit()
	*  Function Description -  Edit Company Address
	*/
	public function addressedit() {
		if($_REQUEST['addressId'] ) {
			$UserId = $this->session->userdata('user_id');
			$GetAddressData = $this->CompanyModel->getAddress($_REQUEST['addressId']);	
			echo json_encode($GetAddressData);
		}else {
			echo 'error';
		}
	}
	/**
	* Function Name  -  addressdelete()
	* Function Description -   delete Company Address
	*/
	public function addressdelete() {
		if($_REQUEST['AddressId'] ) { 
		date_default_timezone_set("UTC"); 
			$UserId = $this->session->userdata('user_id');
			$AddressData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
			$AddressData['DeletedBy']= $UserId;
			## Save page data   
			$this->UniversalModel->save(TABLE_COMPANY_ADDRESS,$AddressData,"AddressID",$_REQUEST['AddressId']);
			$this->UniversalModel->save(TABLE_ADDRESS,$AddressData,"ID",$_REQUEST['AddressId']);
			echo 'address_show_'.$_REQUEST['AddressId'];
		}else {
			echo 'error';
		}
	}
	/**
	* Function Name - company_management()
	* Function Description  -   Show Company Details 
	*/
	public function company_management(){
		if(check_privileges('company-page')==false) {	
			redirect("dashboard/nopermisson");		
		}
		$postData  = $_GET;
		$SearchPaging = $this->paramData($postData);
		$sortField = 'company.Name';
		$sortOrder = 'asc';
		$showCursor = '';	
		$sortOrderCompany = 'desc';	
		$sortOrderDate = 'asc';	
		$showCursorCompany = '';
		$showCursorDate = '';
		if(isset($postData['sortorder']) && $postData['sortorder']!="") {
					$sortOrder = $postData['sortorder'];
		}
		if(isset($postData['sortfield']) && $postData['sortfield']!="") {
				if($postData['sortfield'] == 'name' ) {	
						$sortField = 'company.Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderCompany = 'desc';
								$showCursorCompany = 'on';
						}else {	
								$sortOrder = 'desc';
								$sortOrderCompany = 'asc';	
								$showCursorCompany = 'on';
						}
				}elseif($postData['sortfield'] == 'date' ) {		
						$sortField = 'company.CreatedAt';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {		$sortOrder = 'asc';
								$sortOrderDate = 'desc';
								$showCursorDate = 'on';							
						}else {
								$sortOrder = 'desc';
								$sortOrderDate = 'asc';
								$showCursorDate = 'on';
						}
				}else {
					$sortField = 'company.ID';
			    }
			}
		 // Sorting Field Name
		$offset = 0;
			if(isset($_GET['per_page']) && $_GET['per_page']!="") { 
				$offset = $_GET['per_page'];
			}
		if ($this->input->get('pagelimit')) {
				$pagelimit = $this->input->get('pagelimit');
		}
		else{
			$pagelimit = 10;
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
		$config['base_url']= base_url().'/administration/company-management'.$SearchPaging; 
		$this->data['SearchPaging'] = $SearchPaging;
		$companyRecords = $this->CompanyModel->getCompanies($offset,$config['per_page'],$orderBy ,$_GET); 
		//echo $this->db->last_query();die;
		$config['total_rows'] = count($this->CompanyModel->getCompanies('','','',$_GET));
		$this->pagination->initialize($config);
		$this->data['paginglinks'] = $this->pagination->create_links();
		$this->data['companyRecords'] = $companyRecords;		
		$this->data['sortOrderCompany'] = $sortOrderCompany;	
		$this->data['sortOrderDate'] = $sortOrderDate;
		$this->data['title'] = " Company Management";
		$this->data['showCursorCompany'] = $showCursorCompany;		
		$this->data['showCursorDate'] = $showCursorDate;
		// Display Pagination Records
		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);		
		$this->data['paging_result_start'] = $paging['paging_result_start'];
		$this->data['paging_result_end'] = $paging['paging_result_end'];
		$this->data['paging_result_total'] = $paging['paging_result_total'];
		$this->load->view('company/company_management',$this->data);
	}
 /**
 * Function Name - company_add()
 * Function Description  -   Add Company Details
 */

	public function company_add(){
		if ($this->session->userdata('UserRoleID') == '3') {
			redirect("dashboard/nopermisson");
		}
		if(check_privileges('add-company')==false) {
			redirect("dashboard/nopermisson");
		}
		
		$userLocation =         usercompanyLocation($this->session->userdata('user_id'));
		$assigntotalLocation = userTotalLocation($this->session->userdata('user_id'));
		//$userLocation='2';
		//pr($userLocation); pr($assigntotalLocation); die;
		if($userLocation>=$assigntotalLocation){
				//	redirect('company/overlimit');
				//redirect('pricing');
				
		}
		$UserId = $this->session->userdata('user_id');
		$currentsubscription = $this->SubscriptionModel->CurrentMonthSubscription($UserId);
		if(isset($currentsubscription[0]["SubscriptionID"]) && $currentsubscription[0]["SubscriptionID"]!='' ){
               
				$this->data['title'] = ' Add Location';
			
				$this->form_validation->set_rules("name", "Company Name", "trim|required|is_unique[company.Name]|max_length[100]");				
				$this->form_validation->set_rules("preset_name", "Company Prefix", "trim|required");
				if($this->form_validation->run() == false){

			    }else{					
				
					$PaymentSettingData['CommissionOnProfit']=   "0.00"; 
					$PaymentSettingData['ManagementFee']=   "0.00";
					$PaymentSettingData['OverheadCosts']=   "0.00";
					$PaymentSettingData['DrawOnClientPayments']=   "0.00";
					$PaymentSettingData['DrawOnContractAmount']=   "0.00";
					$PaymentSettingData['UpdatedBy']= $UserId; 
					$PaymentSettingData['CreatedBy']= $UserId;
				    $CompanyPaymentSettings  = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);
					$CompanyData = array(
						'Name'=>$this->input->post('name'),
						'Owner'=>$UserId,
						'CreatedBy'=>$UserId,
						'PaymentSettingsID'=>$CompanyPaymentSettings,
						'UpdatedBy'=>$UserId
						);
					$company =  $this->UniversalModel->save(TABLE_COMPANY,$CompanyData);
					$this->createPaymentAccount($company,'Cash','0.00',$UserId);
					$this->createPaymentAccount($company,'Inventory','0.00',$UserId);
					$this->createPaymentAccount($company,'Undeposited Funds','0.00',$UserId);
					$this->createPaymentAccount($company,'Account Payable','0.00',$UserId);
					$CompanyPresetData = array(
							'CompanyID'=>$company,
							'Preset'=>$this->input->post('preset_name'),
							'CreatedBy'=>$UserId,
							'UpdatedBy'=>$UserId
					);
					
					$PersonID ='';
					//$PersonID =$this->session->userdata('PersonID');
					if($PersonID == '') {
						$userInfo = $this->UserModel->getUserRowByUserID($UserId);
						$PersonData['CompanyID']= $company; 
						$PersonData['FirstName']= $userInfo['FirstName']; 
						$PersonData['LastName']=  $userInfo['LastName']; ; 
						$PersonData['EmailAddress']= $userInfo['UserEmail']; ; 
						$PersonData['DateOfHire']= date($this->config->item('sitedatedbrev')); 
						$PersonData['UpdatedBy']= $UserId; 
						$PersonData['CreatedBy']= $UserId;					
						$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);
					
					}
					
		///Update subscription
		$locationid = $this->getUserPlanLocationID();
		$subspack = $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PACKAGE,array('SubscriptionID'=>$currentsubscription[0]["SubscriptionID"],'SubscriptionPlanID'=>$locationid));
		
		$subscriptionPackage = array();
		$subscriptionPackage['SubscriptionID'] = $currentsubscription[0]["SubscriptionID"];
		$subscriptionPackage['SubscriptionPlanID'] = $locationid;
		
		if(!empty($subspack)){
		$subscriptionPackage['Quantity'] = ($subspack->Quantity+1);
		$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage,'ID',$subspack->ID);
		}else{
		$subscriptionPackage['Quantity'] = 1;
		$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);
		}
		$this->updateSubscriptionAmount('location','add');
					
					
					// Save Company User					
					$companyUserData['UserID'] =   $UserId;					
					$companyUserData['CompanyID']= $company; 
					$companyUserData['PersonID']= $PersonID; 
					$companyUserData['UpdatedBy']= $UserId; 
					$companyUserData['CreatedBy']= $UserId;					
					$PersonID =  $this->UniversalModel->save(TABLE_COMPANY_USER,$companyUserData);							
							
					$companyPreset =  $this->UniversalModel->save(TABLE_COMPANY_PRESET,$CompanyPresetData);
					$userCompanyIds = $this->session->userdata('UserCompaniesIds').",".$company;
					$this->session->set_userdata('UserCompaniesIds',$userCompanyIds);
					//pr($this->session->userdata('UserCompaniesIds'));die;			
					$this->session->set_flashdata("message", "Company saved successfully!");
					//redirect("administration/company-management",'refresh');
					redirect("profile?pagename=locationmanagement",'refresh');
					}
				$this->load->view('company/company_add',$this->data);
			}else{	
			$this->session->set_userdata('displayError','Subscription is not active');
			//redirect("profile?pagename=locationmanagement",'refresh');
			redirect("profile",'refresh');
			}
		}
		
		public function overlimit(){
		
			$this->load->view('company/overlimit',$this->data);
		}
		/**
		* Function Name - edit()
		* Function Description  -   Update Company Details
		*/
       public function company_edit($id=''){ 
			if(check_privileges('edit-company')==false) {
				redirect("dashboard/nopermisson");
			}
				$UserId = $this->session->userdata('user_id');
				$this->data['CompanyDetail'] 	  = $this->CompanyModel->getCompanyDetail($id);
				$this->form_validation->set_rules('name', 'Company Name', 'required|trim|edit_unique[company.Name.'.$id.']');	
				//$this->form_validation->set_rules('name', 'Company Name', 'required|trim');	//08-01-2023
				if ($this->form_validation->run() == FALSE) { 
				}else{	
				$companyInfo = array(
						'Name'=>$this->input->post('name'),
						'UpdatedBy'=>$UserId
						);
				$getPaymentSettings =  $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$id));
				//pr($getPaymentSettings);die;	
				if($getPaymentSettings->PaymentSettingsID=='' && $getPaymentSettings->PaymentSettingsID==NULL){
					$PaymentSettingData['CommissionOnProfit']=   "0.00"; 
					$PaymentSettingData['ManagementFee']=   "0.00";
					$PaymentSettingData['OverheadCosts']=   "0.00";
					$PaymentSettingData['DrawOnClientPayments']=   "0.00";
					$PaymentSettingData['DrawOnContractAmount']=   "0.00";
					$PaymentSettingData['UpdatedBy']= $UserId; 
					$PaymentSettingData['CreatedBy']= $UserId;
				    $CompanyPaymentSettings  = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);
					$companyInfo['PaymentSettingsID'] = $CompanyPaymentSettings;
				}
					$companyUpdate =  $this->UniversalModel->save(TABLE_COMPANY,$companyInfo,'ID',$id);
					$this->session->set_flashdata('message','Company updated successfully'); 
					redirect('administration/company-management', 'refresh');
				}
				$this->data['title'] = ' Edit Location';
				$this->load->view('company/company_edit',$this->data);
	 }
	  
	/**
	* Function Name - Company delete()
	* Function Description - Delete Company details
	*/
	public function company_delete($company_id = '') {
			if(check_privileges('delete-company')==false) {			
				redirect("dashboard/nopermisson");			
			}
				if($company_id ) { 
					$UserId = $this->session->userdata('user_id');
					$UpdateCompany['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
					$UpdateCompany['DeletedBy']= $UserId;
					$this->UniversalModel->save(TABLE_COMPANY,$UpdateCompany,"ID",$company_id);
					$this->session->set_flashdata('message','Company deleted successfully');
					redirect('administration/company-management', 'refresh');
				}else {
					$this->session->set_flashdata('message','Company not exist!');
					redirect('administration/company-management', 'refresh');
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
	* Function Name - autocomplete()
	* Function Description  -   Show Company Name accroding request
	*/
	public function autocomplete(){
		if($this->input->post('companyname')){
			$searchData = array();
			$data = array();
			$searchData['name'] = $this->input->post('companyname');	
			$companyRecords = $this->CompanyModel->searchCompany($searchData,0,AUTO_COMPLETE_MAX);	
			$i = 0;
			foreach($companyRecords as $record){				
				$data[$i]['Name'] = htmlspecialchars_decode($record['Name']);
				$i++;				
			}
			echo json_encode($data);
		}
	}
	/**
	* Function Name - checkCompanyUser()
	* Function Description  -   Check Company User and Person and Add company and Company User
	*/	
	function checkCompanyUser($companyID = ''){		
		 $UserId = $this->session->userdata('user_id');
		//pr($this->session->userdata);
		$result= $this->UserModel->checkCompanyUser($UserId);
		if($result=='0'){			
			if($this->session->userdata('UserRoleID') == USER_ROLE_FREE_USER) {
				$companyID = FREE_USER_COMPANY;		
				
			}			
					$PersonData['CompanyID']= $companyID; 
					$PersonData['UpdatedBy']= $UserId; 
					$PersonData['CreatedBy']= $UserId;					
					$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);
					// Save Company User					
					$companyUserData['UserID'] =   $UserId;					
					$companyUserData['CompanyID']= $companyID; 
					$companyUserData['PersonID']= $PersonID; 
					$companyUserData['UpdatedBy']= $UserId; 
					$companyUserData['CreatedBy']= $UserId;					
					$PersonID =  $this->UniversalModel->save(TABLE_COMPANY_USER,$companyUserData);
		}
	}
	/**
	* Function Name - updateCompanyPreset()
	* Function Description  -   Update Company Preset
	*/	
	public function updateCompanyPreset($company_id){
		 $UserId = $this->session->userdata('user_id');
		 $getCompanyPresetDetail = $this->CompanyModel->getCompanyPreset($company_id);
						$preset_ids = array();
						if(!empty($getCompanyPresetDetail)){
							foreach($getCompanyPresetDetail as $presetid){
								$preset_ids[]= $presetid['ID'];
							}
						} 	
						//pr($preset_ids);
						// Insert data in Company Preset table
						if($this->input->post('presetid')){
							$presetID = $presetID = $this->input->post('presetid');
						}else{
							$presetID =array();
						}
						$preset = $this->input->post('preset');
						$preset_new = $this->input->post('preset_new');
						 $preset_id_size = sizeof($preset_ids);
						 $presetid_size = sizeof($presetID);
						$preset_diff = array();
							if($preset_id_size > $presetid_size){
								$preset_diff = array_diff($preset_ids,$presetID);
							}else{
								$preset_diff = array_diff($presetID,$preset_ids);
							}
						 if(!empty($presetID)){
							foreach($presetID as $key => $preset_val){
								if(in_array($preset_val,$preset_ids)){
									 $companyPreset = array(
											'Preset'=>$preset[$key],
											'CreatedBy'=>$UserId,
											'UpdatedBy'=>$UserId
											);
									$phoneNumberID =  $this->UniversalModel->save(TABLE_COMPANY_PRESET,$companyPreset,'ID',$preset_val); 
								}
							}
						} 
						// Delete data in Company Preset table
						 if(!empty($preset_diff)){
							$presetData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
							$presetData['DeletedBy']= $UserId;
								foreach($preset_diff as $key=>$value){
										$this->UniversalModel->save(TABLE_COMPANY_PRESET,$presetData,"ID",$value);
								}
						} 
					// Update data in Company Preset table
						if(!empty($preset_new)){
							foreach($preset_new as $key => $presetnew){
								//Update data in company preset table
								$companyPresetData = array(	
										'CompanyID'=>$company_id, 
										'Preset '=>$presetnew,
										'CreatedBy'=>$UserId,
										'UpdatedBy'=>$UserId
										);
								$companypreset =  $this->UniversalModel->save(TABLE_COMPANY_PRESET,$companyPresetData);
							}
						}

}
}
/* End of file company.php */
/* Location: ./application/controllers/company.php */
