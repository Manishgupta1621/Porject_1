<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Vendor extends MY_Controller {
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
				$this->load->model('VendorModel','VendorModel');
				$this->load->helper('general');
				do_magic();
				if(check_privileges('vendors-page')==false){
					redirect("dashboard/nopermisson");
				}
			}		
	/**
	 * Function Name - index()
	 * Function Description  -   Show All Vendors Details(Search and Sort)
	 */
	public function index(){
		
		if(isset($_GET['export'])){
		redirect(base_url('vendor/export_vendor/?'.$_SERVER["QUERY_STRING"]));die();
		}
		
	    $this->load->model('VendorModel','VendorModel');
		$this->load->helper('general');
		$States = $this->UniversalModel->getRecords('states',array());
		$postData  = $_GET;
			$SearchPaging = $this->paramData($postData);
			$sortField = 'vendor.Name'; 
			$sortOrder = 'asc';
			$showCursor = '';
			$sortOrderName = 'desc';
			$sortOrderNickName = 'asc';
			$sortOrderEmailAddress = 'asc';
     		$sortOrderVendorRole = 'asc';
			$sortOrderAddress = 'asc';	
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
			$showCursorNickName = '';
			$showCursorVendorRole = '';
			if(isset($postData['sortorder']) && $postData['sortorder']!="") {
					$sortOrder = $postData['sortorder'];
			}
			if(isset($postData['sortfield']) && $postData['sortfield']!="") {
				if($postData['sortfield'] == 'name' ) {					
						$sortField = 'Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {	
								$sortOrder = 'asc';
								$sortOrderName = 'desc';
								$showCursorName = 'on';
						}else {							
								$sortOrder = 'desc';
								$sortOrderName = 'asc';	
								$showCursorName = 'on';
						}
				}elseif($postData['sortfield'] == 'category' ) {					
						$sortField = 'vendor_role.Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			
								$sortOrder = 'asc';
								$sortOrderVendorRole = 'desc';
								$showCursorVendorRole = 'on';
						}else {				
								$sortOrder = 'desc';
								$sortOrderVendorRole = 'asc';	
								$showCursorVendorRole = 'on';

						}
				}elseif($postData['sortfield'] == 'nickname' ) {					
						$sortField = 'NickName';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {		
								$sortOrder = 'asc';
								$sortOrderNickName = 'desc';
								$showCursorNickName = 'on';
						}else {					
								$sortOrder = 'desc';
								$sortOrderNickName = 'asc';	
								$showCursorNickName = 'on';
						}
				}elseif($postData['sortfield'] == 'emailaddress' ) {					
						$sortField = 'EmailAddress';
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
				}elseif($postData['sortfield'] == 'notes' ) {
				 $sortField = 'vendor.Note';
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
					$sortField = 'vendor.Name';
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
		$config['base_url']= base_url().'/vendor-management'.$SearchPaging; 
		$this->data['SearchPaging'] = $SearchPaging;
		$vendorRecords = $this->VendorModel->getVendors($offset,$config['per_page'],$orderBy ,$_GET);
		$config['total_rows'] = count($this->VendorModel->getVendors('','','',$_GET));
		$this->pagination->initialize($config);
		$this->data['paginglinks'] = $this->pagination->create_links();
		$vendorRole = $this->VendorModel->getVendorRole();
		$this->data['vendorRole'] = $vendorRole;
		$this->data['States'] = $States;
		$this->data['vendorRecords'] = $vendorRecords;
		$this->data['sortOrderName'] = $sortOrderName;
		$this->data['sortOrderAddress'] = $sortOrderAddress;
		$this->data['sortOrderEmailAddress'] = $sortOrderEmailAddress;
		$this->data['sortOrderCity'] = $sortOrderCity;
		$this->data['sortOrderState'] = $sortOrderState;
		$this->data['sortOrderZip'] = $sortOrderZip;
		$this->data['sortOrderNumber'] = $sortOrderNumber;
		$this->data['sortOrderNotes'] = $sortOrderNotes;
		$this->data['title'] = " Vendor Management";
		$this->data['showCursorName'] = $showCursorName;
		$this->data['showCursorAddress'] = $showCursorAddress;
		$this->data['showCursorEmailAddress'] = $showCursorEmailAddress;
		$this->data['showCursorCity'] = $showCursorCity;	
		$this->data['showCursorState'] = $showCursorState;
		$this->data['showCursorZip'] = $showCursorZip;
		$this->data['showCursorNumber'] = $showCursorNumber;
		$this->data['showCursorNotes'] = $showCursorNotes;
		$this->data['sortOrderNickName'] = $sortOrderNickName;
		$this->data['showCursorNickName'] = $showCursorNickName;
		$this->data['sortOrderVendorRole'] = $sortOrderVendorRole;
		$this->data['showCursorVendorRole'] = $showCursorVendorRole;
		// Display Pagination Records
		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);	
		$this->data['paging_result_start'] = $paging['paging_result_start'];
		$this->data['paging_result_end'] = $paging['paging_result_end'];
		$this->data['paging_result_total'] = $paging['paging_result_total'];
		$this->data['totalcount'] =$config['total_rows'];
		$this->data['user_role_id'] = $this->session->userdata('UserRoleID');
		
		/* $this->data["title"] = '<h2>Vendor <strong>Management</strong></h2>';
		$this->data["add_priv"] = 'add-vendor';
		$this->data["add_btn_text"] = 'Add Vendor';
		
		
		if(isset($_GET["tmp"])){
		$this->load->view('commen_listing',$this->data);
		}else{
		
		} */
		$this->load->view('vendor/index',$this->data);
		
	}
	/**
	 * Function Name - add()
	 * Function Description  -   Add vendor Details
	 */
	 public function add(){
	 $this->checkSubscriptionUser();	 
		$VendorCompanyID = $this->session->userdata('CompanyID');
		if(check_privileges('add-vendor')==false){
				
				redirect("dashboard/nopermisson");
			}
				$this->data['title'] = ' Add Vendor';
				$UserId = $this->session->userdata('user_id');
				//$this->form_validation->set_rules("name", "Vendor Name", "trim|required|max_length[100]");
				$this->form_validation->set_rules("name", "Vendor Name", "trim|required|max_length[100]");
	
				$this->form_validation->set_rules("address1", "Address1", "trim|max_length[100]");
				$this->form_validation->set_rules("address2", "Address2", "trim|max_length[100]");
				$this->form_validation->set_rules("city", "City", "trim|max_length[100]");
				$this->form_validation->set_rules("zipcode", "Zipcode", "trim|max_length[5]|numeric");
				if($this->form_validation->run() == false){
			    }else{
				//echo '<pre>';print_r($_POST);die;
				// Insert data in entity table
				$this->data = array(	
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
				$entity = $this->UniversalModel->save(TABLE_ENTITY,$this->data);
				// Insert data in vendor table
				$this->data = array(
						'Name'=>$this->input->post('name'),
						'NickName'=>$this->input->post('nickname'),
						'EmailAddress'=>$this->input->post('emailaddress'),
						'VendorRoleID'=>$this->input->post('vendor_role_id'),
                        'Note'=>$this->input->post('note'),
						'CompanyID'=>$VendorCompanyID,
						'EntityID'=>$entity,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
				$vendor =  $this->UniversalModel->save(TABLE_VENDOR,$this->data);
			    // Insert data in address table
			    $this->data = array(	
						'AddressLine1'=>$this->input->post('address1'), 
						'AddressLine2'=>$this->input->post('address2'),
						'City'=>$this->input->post('city'),
						'State'=>$this->input->post('state'),
						'AddressType'=>'Mailing',
						'Zip'=>$this->input->post('zipcode'),
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
			    $address =  $this->UniversalModel->save(TABLE_ADDRESS,$this->data);
			    // Insert data in vendor address table
			    $this->data['VenderAddress'] = array(	
						'VendorID'=>$vendor, 
						'AddressID'=>$address,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
			   $vendoraddress =  $this->UniversalModel->save(TABLE_VENDOR_ADDRESS,$this->data['VenderAddress']);
			    // Insert data in phone number table
				$phonenumber = $this->input->post('phonenumber_new');
				$phonetype = $this->input->post('phonetype_new');
				$areacode = $this->input->post('areacode_new');
				$vender_name = $this->input->post('vendername_new');
				//echo '<pre>';print_r($_REQUEST);die;
				if(!empty($phonenumber)){
				$ph_last_id = array();
				$phone_last_id = 0;
				$order_by = array('ID','DESC');
				$where = array('ID !='=> 0);
				$ph_last_id = $this->UniversalModel->getRecords(TABLE_PHONE_NUMBER,array(),$order_by,1);
				//echo '<pre>';print_r($ph_last_id);die;
				$phone_last_id = $ph_last_id[0]['ID'] + 1;
					foreach($phonenumber as $key => $phone){
					$this->data = array(
								'ID'=>$phone_last_id,
								'CountryCode'=>getCountryCode(),
								'AreaCode'=>$areacode[$key],
								'Name'=>$vender_name[$key],
								'Number'=>$phone,
								'PhoneType'=>$phonetype[$key],
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
					$ph_number =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data);
					// Insert data in vendor phone table
					$this->data = array(
								'VendorID'=>$vendor,
								'PhoneNumberID'=>$phone_last_id,
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
					$vendorphone =  $this->UniversalModel->save(TABLE_VENDOR_PHONE,$this->data);
					$phone_last_id ++;
					}
			  	}

			  	// Handle single phone number if Save Phone was not clicked
			  	if($this->input->post('phone_number') && empty($phonenumber)){
			  		$phone_str = $this->input->post('phone_number');
			  		$phone_clean = str_replace(array('(', ')', '-'), '', $phone_str);
			  		if(strlen($phone_clean) >= 10){
			  			$area_code = substr($phone_clean, 0, 3);
			  			$number = substr($phone_clean, 3);
			  			$vender_name_single = $this->input->post('vender_name') ? $this->input->post('vender_name') : 'n/a';
			  			$phone_type_single = $this->input->post('phone_type');
			  			$ph_last_id = $this->UniversalModel->getRecords(TABLE_PHONE_NUMBER, array(), array('ID','DESC'), 1);
			  			$phone_last_id = $ph_last_id[0]['ID'] + 1;
			  			$this->data = array(
			  				'ID' => $phone_last_id,
			  				'CountryCode' => getCountryCode(),
			  				'AreaCode' => $area_code,
			  				'Name' => $vender_name_single,
			  				'Number' => $number,
			  				'PhoneType' => $phone_type_single,
			  				'CreatedBy' => $UserId,
			  				'UpdatedBy' => $UserId
			  			);
			  			$ph_number = $this->UniversalModel->save(TABLE_PHONE_NUMBER, $this->data);
			  			$this->data = array(
			  				'VendorID' => $vendor,
			  				'PhoneNumberID' => $phone_last_id,
			  				'CreatedBy' => $UserId,
			  				'UpdatedBy' => $UserId
			  			);
			  			$vendorphone = $this->UniversalModel->save(TABLE_VENDOR_PHONE, $this->data);
			  		}
			  	}
				
				// Save client In Company Activity
						$activity_type = ACTIVITY_TYPE_VENDOR;					
						$activity_action = 'Added';
						$activity_object =  'Vendor';
						$activity_object_id =  $vendor;					
						$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
					// end company activity data
			    $this->session->set_flashdata("message", "Vendor saved successfully!");
				redirect("vendor-management",'refresh');
				}
				$this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());
				$this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());

				$vendorRole = $this->VendorModel->getVendorRole();
				$this->data['vendorRole'] = $vendorRole;				
				$this->load->view('vendor/add',$this->data);
		}

	 /**
	 * Function Name - edit()
	 * Function Description  -   Update vendor Details
	 */     
	 public function edit($id=''){	
		$this->checkSubscriptionUser();	 
		if(check_privileges('edit-vendor')==false){
			redirect("dashboard/nopermisson");	
	 }
				$UserId = $this->session->userdata('user_id');
				$this->data['vendorDetails'] = $this->VendorModel->getVendorsDetail('',$id);
				$this->data['vendorPhoneDetails'] = $this->VendorModel->getVendorsPhoneDetail('',$id);
				// echo '<pre>';print_r($_REQUEST);
				// $this->data['vendorPhoneDetails'] = $this->VendorModel->getVendorsPhoneData('',$id);

				$this->form_validation->set_rules('name', 'Vendor Name', "trim|required|max_length[100]|callback_IsUniqueVendorbyCompany[$id]");
				//$this->form_validation->set_rules('name', 'Vendor Name', 'required|trim');

				//$this->form_validation->set_rules("name", "Name", "trim|required|max_length[100]");


				$this->form_validation->set_rules("address1", "Address1", "trim|max_length[100]");


				$this->form_validation->set_rules("address2", "Address2", "trim|max_length[100]");


				$this->form_validation->set_rules("city", "City", "trim|max_length[100]");


				$this->form_validation->set_rules("zipcode", "Zipcode", "trim|max_length[5]|numeric");


				if ($this->form_validation->run() == FALSE){ 
					// echo '<pre>';print_r($_REQUEST);die;
					// echo 'f';
				}else{
				// Update data in vendor table
					$this->data = array(
						'Name'=>$this->input->post('name'),
						'NickName'=>$this->input->post('nickname'),
						'EmailAddress'=>$this->input->post('emailaddress'),
						'VendorRoleID'=>$this->input->post('vendor_role_id'),
						'Note'=>$this->input->post('note'),
						'UpdatedBy'=>$UserId
						);
					$vendorupdate =  $this->UniversalModel->save(TABLE_VENDOR,$this->data,'ID',$id);
				// Update data in address table
				$this->data = array(
						'AddressLine1'=>$this->input->post('address1'),
						'AddressLine2'=>$this->input->post('address2'),
						'City'=>$this->input->post('city'),
						'State'=>$this->input->post('state'),
						'AddressType'=>'Mailing',
						'Zip'=>$this->input->post('zipcode'),
						'UpdatedBy'=>$UserId,
						'CreatedBy'=>$UserId
						);

				if($this->input->post('addressID')) {	
				$AddressID = $this->input->post('addressID');


					$address =  $this->UniversalModel->save('address',$this->data,'ID',$this->input->post('addressID'));
					 $this->data['VenderAddress'] = array(	


							'VendorID'=>$id, 


							'AddressID'=>$AddressID,


							'CreatedBy'=>$UserId,


							'UpdatedBy'=>$UserId


							);


					$vendoraddress =  $this->UniversalModel->save(TABLE_VENDOR_ADDRESS,$this->data['VenderAddress'],'VendorID',$id);	



				}else {			



					$address =  $this->UniversalModel->save(TABLE_ADDRESS,$this->data);


					$AddressID = $address;		


					$this->data['VenderAddress'] = array(


							'VendorID'=>$id, 


							'AddressID'=>$AddressID,


							'CreatedBy'=>$UserId,


							'UpdatedBy'=>$UserId


							);


					$vendoraddress =  $this->UniversalModel->save(TABLE_VENDOR_ADDRESS,$this->data['VenderAddress']);


				}



			    // Update data in phone number table 



			    //$getVndorsPhoneDetail = $this->UniversalModel->getRecords('vendorphone',array('VendorID'=>$id));



			    $getVndorsPhoneDetail = $this->VendorModel->getVendorsPhoneData('',$id);



				//echo '<pre>';print_r($getVndorsPhoneDetail);



				$phone_ids = array();



				if(!empty($getVndorsPhoneDetail)){



					foreach($getVndorsPhoneDetail as $phoneid){



					//echo '<pre>';print_r($phoneid);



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



				$vendername = $this->input->post('vendername');



				$vendername_new = $this->input->post('vendername_new');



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



				//echo '<pre>';print_r($_REQUEST);



				//echo '<pre>wel';print_r($phoneid);die;



				// Update data in phone number table



				if(!empty($phoneid)){



					foreach($phoneid as $key => $phone_val){



						if(in_array($phone_val,$phone_ids)){



								$this->data['PhoneNumbers'] = array(



									'AreaCode'=>$areacode[$key],



									'Name'=>$vendername[$key],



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



						$this->UniversalModel->save(TABLE_VENDOR_PHONE,$phoneData,"PhoneNumberID",$ph_diff);



					}



				}



				



				if(!empty($phonenumber_new)){
				$ph_last_id = array();
				$phone_last_id = 0;
				$order_by = array('ID','DESC');
				$where = array('ID !='=> 0);
				$ph_last_id = $this->UniversalModel->getRecords(TABLE_PHONE_NUMBER,array(),$order_by,1);
				//echo '<pre>';print_r($ph_last_id);die;
				$phone_last_id = $ph_last_id[0]['ID'] + 1;
					foreach($phonenumber_new as $key => $phone_new){
						$this->data['PhoneNumbers'] = array(
									'ID'=>$phone_last_id,
									'AreaCode'=>$areacode_new[$key],
									'Name'=>$vendername_new[$key],
									'Number'=>$phone_new,
									'PhoneType'=>$phonetype_new[$key],
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
						$phoneNumberNewID =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data['PhoneNumbers']);
						// Update data in vendor phone table
						$this->data = array(
								'VendorID'=>$id,
								//'PhoneNumberID '=>$phoneNumberNewID,
								'PhoneNumberID'=>$phone_last_id,
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
						$vendorphone =  $this->UniversalModel->save(TABLE_VENDOR_PHONE,$this->data);
					}
				}

				// Handle single phone number if Save Phone was not clicked
				if($this->input->post('phone_number') && empty($phonenumber_new)){
					$phone_str = $this->input->post('phone_number');
					$phone_clean = str_replace(array('(', ')', '-'), '', $phone_str);
					if(strlen($phone_clean) >= 10){
						$area_code = substr($phone_clean, 0, 3);
						$number = substr($phone_clean, 3);
						$vender_name_single = $this->input->post('vender_name') ? $this->input->post('vender_name') : 'n/a';
						$phone_type_single = $this->input->post('phone_type');
						$ph_last_id = $this->UniversalModel->getRecords(TABLE_PHONE_NUMBER, array(), array('ID','DESC'), 1);
						$phone_last_id = $ph_last_id[0]['ID'] + 1;
						$this->data = array(
							'ID' => $phone_last_id,
							'CountryCode' => getCountryCode(),
							'AreaCode' => $area_code,
							'Name' => $vender_name_single,
							'Number' => $number,
							'PhoneType' => $phone_type_single,
							'CreatedBy' => $UserId,
							'UpdatedBy' => $UserId
						);
						$ph_number = $this->UniversalModel->save(TABLE_PHONE_NUMBER, $this->data);
						$this->data = array(
							'VendorID' => $id,
							'PhoneNumberID' => $phone_last_id,
							'CreatedBy' => $UserId,
							'UpdatedBy' => $UserId
						);
						$vendorphone = $this->UniversalModel->save(TABLE_VENDOR_PHONE, $this->data);
					}
				}


				   //}



				//}		


				$this->data['vendorDetails'] = $this->VendorModel->getVendorsDetail('',$id);				
				// Save client In Company Activity
						$activity_type = ACTIVITY_TYPE_VENDOR;					
						$activity_action = 'Updated';
						$activity_object =  'Vendor';
						$activity_object_id =  $id;					
						$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
					// end company activity data


					$this->session->set_flashdata('message','Vendor updated successfully'); 


					
					/*
						@Developer: Ahan
						@Method: from vendor.php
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
						redirect('vendor-management', 'refresh');
					}

				}



				$this->data['title'] = ' Edit Vendor';


				$this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());


				$this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());

				// echo '<pre>';print_r($this->data['vendorDetails']);die;

				$vendorRole = $this->VendorModel->getVendorRole();


				$this->data['vendorRole'] = $vendorRole;


				$this->load->view('vendor/edit',$this->data);



	 }



		
		/**
		 * Function Name - view()
		 * Function Description  -   view vendor Details
		 */
       public function view($id=''){	   

				$UserId = $this->session->userdata('user_id');
				$this->data['vendorDetails'] = $this->VendorModel->getVendorsDetail('',$id);
				$this->data['vendorPhoneDetails'] = $this->VendorModel->getVendorsPhoneDetail('',$id);
				$this->data['title'] = ' View Vendor';
				$this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());
				$this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());
				$vendorRole = $this->VendorModel->getVendorRole();
				$this->data['vendorRole'] = $vendorRole;
				$this->load->view('vendor/view',$this->data);

	 }

	/**
	* Function Name - Vendor delete()
	* Function Description - Delete Vendor details
	*/
	public function delete($venderid = '') {
		$this->checkSubscriptionUser();
			if(check_privileges('delete-vendor')==false){
				redirect("dashboard/nopermisson");
			}
				if($venderid ) { 
					$vendorData = array();	
					$UserId = $this->session->userdata('user_id');
					$DeletedData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
					$DeletedData['DeletedBy']= $UserId;
					$vendorData = $this->VendorModel->getVendorsDetail('',$venderid);
					$VendorPhoneData = $this->VendorModel->getPhoneDataByVendorID($venderid);			
					if(!empty($VendorPhoneData) && count($VendorPhoneData) >0 && is_array($VendorPhoneData)){		
						foreach($VendorPhoneData as $record){
							$deletePhoneData = $this->UniversalModel->save(TABLE_PHONE_NUMBER,$DeletedData,"ID",$record['PhoneNumberID']);	
						}
						
					}
					$deleteVendorPhoneData = $this->UniversalModel->save(TABLE_VENDOR_PHONE,$DeletedData,"VendorID",$venderid);
					$this->UniversalModel->save(TABLE_VENDOR,$DeletedData,"ID",$vendorData[0]['VendorID']);
					$this->UniversalModel->save(TABLE_ADDRESS,$DeletedData,"ID",$vendorData[0]['addressID']);
					$this->UniversalModel->save(TABLE_VENDOR_ADDRESS,$DeletedData,"VendorID",$venderid);
					// Save client In Company Activity
						$activity_type = ACTIVITY_TYPE_VENDOR;					
						$activity_action = 'Deleted';
						$activity_object =  'Vendor';
						$activity_object_id =  $venderid;					
						$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
					// end company activity data
					$this->session->set_flashdata('message','Vendor deleted successfully');
					redirect('vendor-management', 'refresh');
				}else {
					$this->session->set_flashdata('message','Vendor not exist!');
					redirect('vendor-management', 'refresh');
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
	 * Function Description  -   Check Vendor Name is unique or not
	 */

	public function uniquename(){
			$this->VendorModel->isVendorUnique();
	}
	
	 /**
	 * Function Name - uniquename()
	 * Function Description  -   Check Vendor Name is unique or not
	 */

	function IsUniqueVendorbyCompany($str, $id = ''){
		$field_value = $str; 
	   if($this->VendorModel->isVendorUniqueByCompany($field_value, $id))
	   {
	   $this->form_validation->set_message('IsUniqueVendorbyCompany','Vendor name is already exist!');
				return false;
	   }
	   else
	   {
	   		
		 return true;
	   }
	}
	
	
	/***************************
	 * Function Name: export_vendor()
     * Function Description: Get user payments listing
    **************************/
    function export_vendor($acc_id=''){
		/* error_reporting(E_ALL);
		ini_set('display_errors',1); */
		$postData  = $_GET;
			$SearchPaging = $this->paramData($postData);
			$sortField = 'vendor.Name'; 
			$sortOrder = 'asc';
			$showCursor = '';
			$sortOrderName = 'desc';
			$sortOrderNickName = 'asc';
			$sortOrderEmailAddress = 'asc';
     		$sortOrderVendorRole = 'asc';
			$sortOrderAddress = 'asc';	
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
			$showCursorNickName = '';
			$showCursorVendorRole = '';
			if(isset($postData['sortorder']) && $postData['sortorder']!="") {
					$sortOrder = $postData['sortorder'];
			}
			if(isset($postData['sortfield']) && $postData['sortfield']!="") {
				if($postData['sortfield'] == 'name' ) {					
						$sortField = 'Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {	
								$sortOrder = 'asc';
								$sortOrderName = 'desc';
								$showCursorName = 'on';
						}else {							
								$sortOrder = 'desc';
								$sortOrderName = 'asc';	
								$showCursorName = 'on';
						}
				}elseif($postData['sortfield'] == 'category' ) {					
						$sortField = 'vendor_role.Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			
								$sortOrder = 'asc';
								$sortOrderVendorRole = 'desc';
								$showCursorVendorRole = 'on';
						}else {				
								$sortOrder = 'desc';
								$sortOrderVendorRole = 'asc';	
								$showCursorVendorRole = 'on';

						}
				}elseif($postData['sortfield'] == 'nickname' ) {					
						$sortField = 'NickName';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {		
								$sortOrder = 'asc';
								$sortOrderNickName = 'desc';
								$showCursorNickName = 'on';
						}else {					
								$sortOrder = 'desc';
								$sortOrderNickName = 'asc';	
								$showCursorNickName = 'on';
						}
				}elseif($postData['sortfield'] == 'emailaddress' ) {					
						$sortField = 'EmailAddress';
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
				}elseif($postData['sortfield'] == 'notes' ) {
				 $sortField = 'vendor.Note';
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
					$sortField = 'vendor.Name';
			          }
			}
		$orderBy = array($sortField,$sortOrder);
		
		$filterText = '';
		$textSep = '';
		/* if(isset($_GET["SSstart_date"]) && isset($_GET["SSend_date"])){
		$filterText .= $_GET["SSstart_date"].' to '.$_GET["SSend_date"];
		$textSep = ' / ';
		} */
		
		$ExpRecords = $this->VendorModel->getVendors('','',$orderBy,$_GET);	
		
		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')));
		
		//pr($CompanyData->Name);die();
		
		//pr($paymentRecords); die();
										
		foreach ($ExpRecords as $id => $RecExp){
		
			//pr($RecExp);die();
			
			$paymentFormat = array(
				"Name" => $RecExp["Name"],
				"Nick Name" => $RecExp['NickName'],
				"Email Address" => $RecExp['EmailAddress'],
				"Address" => $RecExp["AddressLine1"].' '.$RecExp["AddressLine2"],
				"City" => $record['City'],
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
			@Method: vendor.php(controller)
			@Params: filename
			@Creation Date: 10/19/2018
			@Description: change to vendors.csv
		*/
        header('Content-disposition:attachment;filename=vendors.csv');
		header("Content-Type: application/octet-stream");		
		header("Content-Transfer-Encoding: binary");
		
	    foreach($headerlines as $headkey=>$headerline){
			array_push($header, $headkey);
	    }
		
		
		
	    $fp = fopen("php://output", "w");
		fputcsv ($fp, array($CompanyData->Name), ",");
		fputcsv ($fp, array("Vendor Report - ".$filterText), ",");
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
	* Function Name - autocomplete()
	* Function Description  -   Show Vendor Name accroding request
	*/	
	public function autocomplete(){
		//if($this->input->post('vendorname') || $this->input->post('vendornickname') || $this->input->post('vendor_email_address')  ){
			$searchData = array();
			$data = array();
			$searchData['name'] = $this->input->post('vendorname');	
			$searchData['NickName'] = $this->input->post('vendornickname');	
			$searchData['EmailAddress'] = $this->input->post('vendor_email_address');//,AUTO_COMPLETE_MAX
			$vendorRecords = $this->VendorModel->searchVendor($searchData,0);	
			$i = 0;
			foreach($vendorRecords as $record){				
				$data[$i]['Name'] = htmlspecialchars_decode($record['Name']);
				$data[$i]['NickName'] = htmlspecialchars_decode($record['NickName']);
				$data[$i]['EmailAddress'] = htmlspecialchars_decode($record['EmailAddress']);
				$data[$i]['VendorID'] = $record['VendorID'];
				$i++;
			}		
			echo json_encode($data);
		//}
	}

}
/* End of file vendor.php */
/* Location: ./application/controllers/vendor.php */
