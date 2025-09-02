<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class InsuranceCompany extends MY_Controller {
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
			$this->load->model('InsurancecompanyModel','InsurancecompanyModel');
			$this->load->helper('general');
			do_magic();
			if(check_privileges('insurance-company-page')==false){
				redirect("dashboard/nopermisson");
			}
        }
	/**
	* Function Name - index()
	* Function Description  -   Show Insurance Company Details (Search and Sort)
	*/	
	public function index(){  
		
		$States = $this->UniversalModel->getRecords(TABLE_STATES,array());	
		$postData  = $_GET;
		$SearchPaging = $this->paramData($postData);
		$sortField = 'insurence_company.Name'; 
		$sortOrder = 'asc';
		$sortOrderName = 'desc';			
		$sortOrderEmailAddress = 'asc';
		$sortOrderAddress = 'asc';		
		$sortOrderType = 'asc';			
		$sortOrderCity = 'asc';				
		$sortOrderState = 'asc';		
		$sortOrderZip = 'asc';			
		$sortOrderNumber = 'asc';		
		$sortOrderNotes = 'asc';
		$showCursorName = '';
		$showCursorEmailAddress = '';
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
					$sortField = 'insurence_company.Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
			                    $sortOrder = 'asc';
								$sortOrderName = 'desc';		
								$showCursorName = 'on';
						}else {							
								$sortOrder = 'desc';
								$sortOrderName = 'asc';	
								$showCursorName = 'on';								
						}
				}elseif($postData['sortfield'] == 'emailaddress' ) {					
					$sortField = 'insurence_company.EmailAddress';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			
								$sortOrder = 'asc';
								$sortOrderEmailAddress = 'desc';
								$showCursorEmailAddress = 'on';
						}else {							
								$sortOrder = 'desc';
								$sortOrderEmailAddress = 'asc';
								$showCursorEmailAddress = 'on';
						}
				}elseif($postData['sortfield'] == 'address' ) {					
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
				}else {					
					$sortField = 'insurence_company.Name';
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
        }		if($this->session->userdata('pagelimit')){			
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
		$config['base_url']= base_url().'/insurance-company-management'.$SearchPaging; 
		$this->data['SearchPaging'] = $SearchPaging;		
		$InsuranceRecords = $this->InsurancecompanyModel->getInsuranceCompanies($offset,$config['per_page'],$orderBy ,$_GET);
		$config['total_rows'] = count($this->InsurancecompanyModel->getInsuranceCompanies('','','',$_GET));
		$this->pagination->initialize($config);
		$this->data['paginglinks'] = $this->pagination->create_links();		
		$this->data['States'] = $States;
		$this->data['InsuranceRecords'] = $InsuranceRecords;
		$this->data['sortOrderName'] = $sortOrderName;
		$this->data['sortOrderType'] = $sortOrderType;
		$this->data['sortOrderEmailAddress'] = $sortOrderEmailAddress;
		$this->data['sortOrderAddress'] = $sortOrderAddress;
		$this->data['sortOrderCity'] = $sortOrderCity;
		$this->data['sortOrderState'] = $sortOrderState;
		$this->data['sortOrderZip'] = $sortOrderZip;
		$this->data['sortOrderNumber'] = $sortOrderNumber;
		$this->data['sortOrderNotes'] = $sortOrderNotes;
		$this->data['showCursorName'] = $showCursorName;
		$this->data['showCursorEmailAddress'] = $showCursorEmailAddress;
		$this->data['showCursorAddress'] = $showCursorAddress;
		$this->data['showCursorCity'] = $showCursorCity;	
		$this->data['showCursorState'] = $showCursorState;
		$this->data['showCursorZip'] = $showCursorZip;
		$this->data['showCursorNumber'] = $showCursorNumber;
		
		
		$this->data['title'] = ' Insurance Company Management';
		
		// Display Pagination Records
				
		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);		
		$this->data['paging_result_start'] = $paging['paging_result_start'];
		$this->data['paging_result_end'] = $paging['paging_result_end'];
		$this->data['paging_result_total'] = $paging['paging_result_total'];
		$this->load->view('insurance_company/index',$this->data);
	}
	
	
		/**
 * Function Name - add()
 * Function Description  -   Add People Details
 */
	public function add()
	{
		if(check_privileges('add-people')==false){				
					redirect("dashboard/nopermisson");
		}
			$this->data['title'] = ' Add Insurance Company';
		     $UserId = $this->session->userdata('user_id');
				
				$this->form_validation->set_rules("name", "Name", "trim|required|max_length[100]");
			
				$this->form_validation->set_rules("emailaddress", "Email Address", "trim|valid_email|max_length[100]");
				
				$this->form_validation->set_rules("address1", "Address1", "trim|max_length[100]");
				$this->form_validation->set_rules("address2", "Address2", "trim|max_length[100]");
				$this->form_validation->set_rules("city", "City", "trim|max_length[100]");
				$this->form_validation->set_rules("zipcode", "Zipcode", "trim|max_length[5]|numeric");
		        if($this->form_validation->run() == false){
			    }else{
					$company = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId));
				$dateofhire = date($this->config->item('sitedatedbrev'));	
				//echo '<pre>';print_r($_POST);die;
				// Insert data in entity table
				$this->data = array(	
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
				$entity = $this->UniversalModel->save(TABLE_ENTITY,$this->data);
				
			
				
				// Insert data in Insurance Company table
				$InsCompanyRecord = array(	
						'Name'=>$this->input->post('name'),                       
                        'EmailAddress'=>$this->input->post('emailaddress'),	
						'CompanyID'=>$this->session->userdata('CompanyID'),	
						'EntityID '=>$entity,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
			   $InsCompanyID =  $this->UniversalModel->save(TABLE_INSURANCE_COMPANY,$InsCompanyRecord);
			   // Insert data in address table
			   $addressData = array(	
						'AddressLine1'=>$this->input->post('address1'), 
						'AddressLine2 '=>$this->input->post('address2'),
						'City '=>$this->input->post('city'),
						'State '=>$this->input->post('state'),
						'AddressType '=>$this->input->post('address2'),
						'Zip '=>$this->input->post('zipcode'),
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
			   $address =  $this->UniversalModel->save(TABLE_ADDRESS,$addressData);
			// Insert data in Insurance Company address table
			   $address_company = array(	
						'InsuranceCompanyID'=>$InsCompanyID, 
						'AddressID '=>$address,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
				$company_adddress_id =  $this->UniversalModel->save(TABLE_INSURANCE_COMPANY_ADDRESS,$address_company);
			   // Insert data in phone number table
				$phonenumber = $this->input->post('phonenumber_new');
				$phonetype = $this->input->post('phonetype_new');
				$areacode = $this->input->post('areacode_new');
				if(!empty($phonenumber)){
				foreach($phonenumber as $key => $phone){
				$this->data = array(	
							'CountryCode'=>getCountryCode(), 
							'AreaCode '=>$areacode[$key],
							'Number'=>$phone,
							'PhoneType'=>$phonetype[$key],
							'CreatedBy'=>$UserId,
							'UpdatedBy'=>$UserId
							);
				$ph_number =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data);
				// Insert data in Insurance Company phone table
					$company_phone = array(	
						'InsuranceCompanyID'=>$InsCompanyID, 
						'PhoneID '=>$ph_number,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
						
						$ins_company_phone =  $this->UniversalModel->save(TABLE_INSURANCE_COMPANY_PHONE_NUMBER,$company_phone);
			   }
			  	}
			
			
			    $this->session->set_flashdata("message", "Insurance Company saved successfully!");
				redirect("insurance-company-management",'refresh');
			}
			$this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());
			$this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());
			
			
			
		    $this->load->view('insurance_company/add',$this->data);
	        }
	
	 /**
 * Function Name - edit()
 * Function Description  -   Update Insurance Company Details
 */
 
       public function edit($id=''){
		   $this->checkSubscriptionUser();
		   if(check_privileges('edit-insurance-company')==false){
				
					redirect("dashboard/nopermisson");
			}
		    
	            $UserId = $this->session->userdata('user_id');
				$this->data['InsCompanyDetail'] = $this->InsurancecompanyModel->getInsCompanyDetail('',$id);
				
				//pr($this->data['InsCompanyDetail']);die;
				//die();
				$this->data['InsCompanyPhoneData'] = $this->InsurancecompanyModel->getInsCompanyPhoneData('',$id);
				$this->form_validation->set_rules("name", "Name", "trim|required|max_length[100]");
				
				$this->form_validation->set_rules("address1", "Address1", "trim|max_length[100]");
				$this->form_validation->set_rules("address2", "Address2", "trim|max_length[100]");
				$this->form_validation->set_rules("city", "City", "trim|max_length[100]");
				$this->form_validation->set_rules("zipcode", "Zipcode", "trim|max_length[5]|numeric");
     			
				if ($this->form_validation->run() == FALSE) 
	     		{ 
				}
				else
				{
				
			
				// Update data in Insurance Company  table
				$this->data = array(	
						'Name'=>$this->input->post('name'),                      
                        'EmailAddress'=>$this->input->post('emailaddress'),						
						'UpdatedBy'=>$UserId
						);
				$insCOmpanyID =  $this->UniversalModel->save(TABLE_INSURANCE_COMPANY,$this->data,'ID',$id);
				// Update data in address table
				
				//pr($_POST);die;
				
				if($this->input->post('addressID')) {
				
						$ins_company_address_data = array(	
						'AddressLine1'=>$this->input->post('address1'), 
						'AddressLine2 '=>$this->input->post('address2'),
						'City '=>$this->input->post('city'),
						'State '=>$this->input->post('state'),
						'AddressType '=>$this->input->post('address2'),
						'Zip '=>$this->input->post('zipcode'),
						'UpdatedBy'=>$UserId
						);
					
						$address =  $this->UniversalModel->save(TABLE_ADDRESS,$ins_company_address_data,'ID',$this->input->post('addressID'));
						
						$ins_company_addressdata = array(	
						'InsuranceCompanyID'=>$id, 
						'AddressID '=>$this->input->post('addressID'),
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
						$ins_company_address =  $this->UniversalModel->save(TABLE_INSURANCE_COMPANY_ADDRESS,$ins_company_addressdata,'InsuranceCompanyID',$id);
				
				}else{
					
					$ins_company_address_data = array(	
						'AddressLine1'=>$this->input->post('address1'), 
						'AddressLine2 '=>$this->input->post('address2'),
						'City '=>$this->input->post('city'),
						'State '=>$this->input->post('state'),
						'AddressType '=>$this->input->post('address2'),
						'Zip '=>$this->input->post('zipcode'),
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
					$address =  $this->UniversalModel->save(TABLE_ADDRESS,$ins_company_address_data);
					
						$ins_company_addressdata = array(	
						'InsuranceCompanyID'=>$id, 
						'AddressID '=>$address,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
						$ins_company_address =  $this->UniversalModel->save(TABLE_INSURANCE_COMPANY_ADDRESS,$ins_company_addressdata);
					
				
				}		
				
			   
			   // Update data in phone number table 
			   $getInsCompanyPhoneDetail = $this->InsurancecompanyModel->getInsCompanyPhoneData('',$id);
			   $phone_ids = array();
			   if(!empty($getInsCompanyPhoneDetail)){
			  
				   foreach($getInsCompanyPhoneDetail as $phoneid){
					$phone_ids[]= $phoneid['PhoneID'];
				   }
			   }
			    if($this->input->post('phoneid')){
					$phoneid = $this->input->post('phoneid');
				}else{
					$phoneid =array();
				}
			  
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
				// Update data in phone number table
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
				// Delete data in phone number and insurance company phone table 
				if(!empty($phone_diff)){
					$phoneData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
					$phoneData['DeletedBy']= $UserId;
						foreach($phone_diff as $ph_diff){
							$this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$ph_diff);
							if($ph_diff!=""){
							$this->UniversalModel->save(TABLE_INSURANCE_COMPANY_PHONE_NUMBER,$phoneData,"PhoneID",$ph_diff);
							}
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
						// Update data in insurance company phone table
						$this->data = array(	
								'InsuranceCompanyID'=>$id, 
								'PhoneID '=>$ph_number,
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
						$ins_company_phone =  $this->UniversalModel->save(TABLE_INSURANCE_COMPANY_PHONE_NUMBER,$this->data);
					}
				}
			  			//}
			$this->session->set_flashdata('message','Insurance Company updated successfully');
			redirect('insurance-company-management', 'refresh');
			}
			
			$this->data['InsCompanyDetail'] = $this->InsurancecompanyModel->getInsCompanyDetail('',$id);//die();
			$this->data['title'] = ' Edit Insurance Company';
            $this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());
			$this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());
			
			
			$this->load->view('insurance_company/edit',$this->data);
	        }
 
	/**
	* Function Name -  delete()
	* Function Description - Delete Insurance Company details
	*/
	 
	public function delete($insurance_company_id = '') {
			$this->checkSubscriptionUser();	
			 if(check_privileges('delete-insurence-company')==false){				
					redirect("dashboard/nopermisson");
			 }
		    
		    if($insurance_company_id ) { 
			$UserId = $this->session->userdata('user_id');
			$DeletedData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
			$DeletedData['DeletedBy']= $UserId;
            $insCompanyData = $this->InsurancecompanyModel->getInsCompanyDetail('',$insurance_company_id);
			$this->UniversalModel->save(TABLE_INSURANCE_COMPANY,$DeletedData,"ID",$insCompanyData[0]['InsCompanyID']);
			$this->UniversalModel->save(TABLE_ADDRESS,$DeletedData,"ID",$insCompanyData[0]['addressID']);
			$this->UniversalModel->save(TABLE_INSURANCE_COMPANY_ADDRESS,$DeletedData,"InsuranceCompanyID",$insurance_company_id);
			
			$insCompanyPhoneData = $this->InsurancecompanyModel->getPhoneDataByCompanyID($insurance_company_id);
			
			if(!empty($insCompanyPhoneData) && count($insCompanyPhoneData) >0 && is_array($insCompanyPhoneData)){			
				foreach($insCompanyPhoneData as $record){
					$deletePhoneData = $this->UniversalModel->save(TABLE_PHONE_NUMBER,$DeletedData,"ID",$record['PhoneNumberID']);	
				}
				
			}
			$deleteInsurancePhoneData = $this->UniversalModel->save(TABLE_INSURANCE_COMPANY_PHONE_NUMBER,$DeletedData,"InsuranceCompanyID",$insurance_company_id);
			
		
				$this->session->set_flashdata('message','Insurence Company deleted successfully');
				redirect('insurance-company-management', 'refresh');
			}else {
				$this->session->set_flashdata('message','People not exist!');
				redirect('insurance-company-management', 'refresh');
		    }
		}
		public function paramData($postData = ''){
		
			$paramdataString = '?page=true';
			foreach($postData as $key=>$value) {
				$paramdataString.= "&".$key."=".$value;
			}
			return $paramdataString;
		
		}
					
  }
/* End of file insurancecompany.php */
/* Location: ./application/controllers/insurancecompany.php */