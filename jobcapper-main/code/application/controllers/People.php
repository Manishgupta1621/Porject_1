<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class People extends MY_Controller {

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

			$this->load->model('PeopleModel','PeopleModel');

			$this->load->helper('general');

			//do_magic();

			if(check_privileges('people-page')==false){

				redirect("dashboard/nopermisson");

			}

			//$this->setmainSite('people-management');
        }



	/**

	* Function Name - index()

	* Function Description  -   Show People Details (Search and Sort)

	*/	

	public function index()

	{		
			if(isset($_GET['export'])){

			redirect(base_url('people/export_people/?'.$_SERVER["QUERY_STRING"]));die();

			}

			

			$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

			$States = $this->UniversalModel->getRecords(TABLE_STATES,array());

			$postData  = $_GET;

			$SearchPaging = $this->paramData($postData);

			$sortField = 'person.FirstName'; 

			$sortOrder = 'asc';

			$sortOrderName = 'desc';	

			$sortOrderEmailAddress = 'asc';

			$sortOrderAddress = 'asc';		

			$sortOrderType = 'asc';		

			$sortOrderSalesManager = 'asc';		

			$sortOrderCity = 'asc';	

			$sortOrderState = 'asc';

			$sortOrderZip = 'asc';	

			$sortOrderNumber = 'asc';

			$sortOrderNotes = 'asc';

			$showCursorName = '';

			$showCursorEmailAddress = '';

			$showCursorType = '';

			$showCursorSalesManager = '';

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

					$sortField = 'person.FirstName';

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

					$sortField = 'person.EmailAddress';

					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderEmailAddress = 'desc';

								$showCursorEmailAddress = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderEmailAddress = 'asc';

								$showCursorEmailAddress = 'on';

						}

				}

				elseif($postData['sortfield'] == 'typed' ) {					

					$sortField = 'company_role.Name';

					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderType = 'desc';

								$showCursorType = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderType = 'asc';

								$showCursorType = 'on';

						}

				}

				elseif($postData['sortfield'] == 'sales_manager' ) {					

					$sortField = 'CONCAT( manager_person.FirstName, manager_person.LastName ) ';

					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderSalesManager = 'desc';

								$showCursorSalesManager = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderSalesManager = 'asc';

								$showCursorSalesManager = 'on';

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

						$sortField = 'person.Note';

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

					$sortField = 'person.FirstName';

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

		$config['base_url']= base_url().'/people-management'.$SearchPaging; 

		$this->data['SearchPaging'] = $SearchPaging;

		

		

		$peopleRecords = $this->PeopleModel->getPeoples($offset,$config['per_page'],$orderBy ,$_GET);

		

		/* pr($peopleRecords);

		die; */

		 

		$config['total_rows'] = count($this->PeopleModel->getPeoples('','','',$_GET));

		$this->pagination->initialize($config);

		$this->data['paginglinks'] = $this->pagination->create_links();		

		$this->data['States'] = $States;

		$this->data['peopleRecords'] = $peopleRecords;

		$this->data['sortOrderName'] = $sortOrderName;

		$this->data['sortOrderType'] = $sortOrderType;

		$this->data['sortOrderSalesManager'] = $sortOrderSalesManager;

		$this->data['sortOrderEmailAddress'] = $sortOrderEmailAddress;

		$this->data['sortOrderAddress'] = $sortOrderAddress;

		$this->data['sortOrderCity'] = $sortOrderCity;

		$this->data['sortOrderState'] = $sortOrderState;

		$this->data['sortOrderZip'] = $sortOrderZip;

		$this->data['sortOrderNumber'] = $sortOrderNumber;

		$this->data['sortOrderNotes'] = $sortOrderNotes;

		$this->data['showCursorName'] = $showCursorName;

		$this->data['showCursorEmailAddress'] = $showCursorEmailAddress;

		$this->data['showCursorType'] = $showCursorType;

		$this->data['showCursorSalesManager'] = $showCursorSalesManager;

		$this->data['showCursorAddress'] = $showCursorAddress;

		$this->data['showCursorCity'] = $showCursorCity;

		$this->data['showCursorState'] = $showCursorState;

		$this->data['showCursorZip'] = $showCursorZip;

		$this->data['showCursorNumber'] = $showCursorNumber;

		$this->data['showCursorNotes'] = $showCursorNotes;

		$managerList = $this->JobModel->getManager();

		$this->data['managerList'] = $managerList;



		$this->data['title'] = ' People Management';

		// Display Pagination Records

		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);	

		$this->data['paging_result_start'] = $paging['paging_result_start'];

		$this->data['paging_result_end'] = $paging['paging_result_end'];

		$this->data['paging_result_total'] = $paging['paging_result_total'];

		$this->data['totalcount'] =$config['total_rows'];

		$this->data['user_role_id'] = $this->session->userdata('UserRoleID');

		

		$this->load->view('people/index',$this->data);

	}

	/**

	 * Function Name - add()

	 * Function Description  -   Add People Details

	 */

	public function add()

	{

	    $this->checkSubscriptionUser();	 

		if(check_privileges('add-people')==false){	

					redirect("dashboard/nopermisson");

		}

		

		$this->data['title'] = ' Add People';

		$UserId = $this->session->userdata('user_id');

		$this->form_validation->set_rules("firstname", "First Name", "trim|required|max_length[100]");

		$this->form_validation->set_rules("lastname", "Last Name", "trim|required|max_length[100]");

		$this->form_validation->set_rules("driver_license_num", "Driver’s License Number", "trim|max_length[20]");

		$this->form_validation->set_rules("address1", "Address1", "trim|max_length[100]");

		$this->form_validation->set_rules("address2", "Address2", "trim|max_length[100]");

		$this->form_validation->set_rules("city", "City", "trim|max_length[100]");

		$this->form_validation->set_rules("zipcode", "Zipcode", "trim|max_length[5]|numeric");

		if($this->form_validation->run() == false){ }else{

		$CommissionOnProfit = $this->input->post("CommissionOnProfit");

		$CommissionOnGross = $this->input->post("CommissionOnGross");

		$ManagementFee = $this->input->post("ManagementFee");

		$DrawOnClientPayments = $this->input->post("DrawOnClientPayments");

		$DrawOnContractAmount = $this->input->post("DrawOnContractAmount");

		$OverheadCosts = $this->input->post("OverheadCosts");

		$company = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId));

		$dateofhire = date($this->config->item('sitedatedbrev'));

		$this->data = array(	

			'CreatedBy'=>$UserId,

			'UpdatedBy'=>$UserId

		);

		$entity = $this->UniversalModel->save(TABLE_ENTITY,$this->data);

		

		// Insert data in person table

		$personRecord = array(	

			'FirstName'=>$this->input->post('firstname'),

            'LastName'=>$this->input->post('lastname'),

			'SocialSecurityNumber '=>$this->input->post('social_security_num'),

			'DriverLicenseNumber '=>$this->input->post('driver_license_num'),

			'CompanyID'=>$this->session->userdata('CompanyID'),	

			'Note '=>$this->input->post('note'),

			'IsInstaller '=>$this->input->post('installer'),

			'DateOfHire'=> $dateofhire,

            'EmailAddress'=>$this->input->post('emailaddress'),

			'EntityID '=>$entity,

			'CreatedBy'=>$UserId,

			'UpdatedBy'=>$UserId

		);

		$person =  $this->UniversalModel->save(TABLE_PERSON,$personRecord);

		

		// Insert data in address table

		$this->data = array(	

			'AddressLine1'=>$this->input->post('address1'), 

						'AddressLine2 '=>$this->input->post('address2'),

						'City '=>$this->input->post('city'),

						'State '=>$this->input->post('state'),

						'AddressType '=>$this->input->post('address2'),

						'Zip '=>$this->input->post('zipcode'),

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

			   $address =  $this->UniversalModel->save(TABLE_ADDRESS,$this->data);

			// Insert data in person address table

			   $this->data = array(	

						'PersonID'=>$person, 

						'AddressID '=>$address,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

				$personaddress =  $this->UniversalModel->save(TABLE_PERSON_ADDRESS,$this->data);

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

			// Insert data in person phone table

			$this->data = array(	

						'PersonID'=>$person, 

						'PhoneID '=>$ph_number,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);						

			$personphone =  $this->UniversalModel->save(TABLE_PERSON_PHONE,$this->data);

			   }

			  	}

		

			if($this->input->post('people_type') && is_array($this->input->post('people_type')) && count($this->input->post('people_type'))>0){

				foreach($this->input->post('people_type') as $people_type_value){

					 if($people_type_value!="" && $people_type_value!="0"){

						 $CommissionOnProfit    =   str_replace("%",'',trim($_POST['CommissionOnProfit'][$people_type_value]));

						 $CommissionOnGross    =   str_replace("%",'',trim($_POST['CommissionOnGross'][$people_type_value]));

						 $ManagementFee    =   str_replace("%",'',trim($_POST['ManagementFee'][$people_type_value]));

						 $DrawOnClientPayments    =   str_replace("%",'',trim($_POST['DrawOnClientPayments'][$people_type_value]));

						 $DrawOnContractAmount    =   str_replace("%",'',trim($_POST['DrawOnContractAmount'][$people_type_value]));

						 $OverheadCosts    =   str_replace("%",'',trim($_POST['OverheadCosts'][$people_type_value]));



							if($CommissionOnProfit=='') {

							 $CommissionOnProfit = '0.00';

							}

							if($CommissionOnGross=='') {

							 $CommissionOnGross = '0.00';

							}

							if($DrawOnClientPayments=='') {

							 $DrawOnClientPayments = '0.00';

							}

							if($DrawOnContractAmount=='') {

							 $DrawOnContractAmount = '0.00';

							}

							if($OverheadCosts=='') {

							 $OverheadCosts = '0.00';

							}

							if($CommissionOnProfit=='') {

							 $CommissionOnProfit = '0.00';

							}

							 $ManagementFee = '0.00';

							 

							 // Flat Commission

							 

							 // FLat Commission

						$FlatCommOnProfit    =   str_replace("$",'',trim($_POST['FlatCommOnProfit'][$people_type_value]));

						$FlatCommOnGross    =   str_replace("$",'',trim($_POST['FlatCommOnGross'][$people_type_value]));

						//$FlatManagementFee    =   str_replace("$",'',trim($_POST['FlatManagementFee'][$people_type_value]));

						$FlatDrawOnClientPayments    =   str_replace("$",'',trim($_POST['FlatDrawOnClientPayments'][$people_type_value]));

						$FlatDrawOnContractAmount    =   str_replace("$",'',trim($_POST['FlatDrawOnContractAmount'][$people_type_value]));

						$FlatOverheadCosts    =   str_replace("$",'',trim($_POST['FlatOverheadCosts'][$people_type_value]));						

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

					$PersonRolepaymentsetting =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$payment_commission_data);

                     /*Insert PaymentSettingsID into person table */

					$this->UniversalModel->save(TABLE_PERSON, array('PaymentSettingsID '=>$PersonRolepaymentsetting), 'ID',$person); 

						// Insert data in insurance adjustor table	

				if($people_type_value == COMPANY_ROLE_INSURANCEADJUSTER){

					$AdjusterData = array(

							'InsuranceCompanyID'=>$this->input->post('insurance_company'),

							'PersonID'=>$person,

							'CreatedBy'=>$UserId,

							'UpdatedBy'=>$UserId

							);

					$insuranceadjuster =  $this->UniversalModel->save(TABLE_INSURANCE_ADJUSTER,$AdjusterData);



				}

				

				// Insert data in sales person table	

			 if($people_type_value == COMPANY_ROLE_SALEPERSON){

				$this->data = array(

						'PersonID'=>$person, 

						'PaymentSettingsID '=>$PersonRolepaymentsetting,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

				$salesperson =  $this->UniversalModel->save(TABLE_SALESPERSON,$this->data);

             }

						// Insert data in Person Role  table	

					

					$Person_Role = array(

						'CompanyRoleID '=>$people_type_value,

						'PersonId'=>$person,

						'PaymentSettingID'=>$PersonRolepaymentsetting,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

					$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);

					 }

				}

			}

			// Save Company Activity

				$activity_type = ACTIVITY_TYPE_PERSON_ADDED;

				$activity_action = 'Added';

				$activity_object =  'Person';

				$activity_object_id =  $person;				

				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

			// end Save Company Activity

			    $this->session->set_flashdata("message", $this->input->post('firstname'). ' ' . $this->input->post('lastname') ." saved successfully!");

				redirect("people-management",'refresh');

			}

			$this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());

			$this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());

			$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')));	

			$PaymentSettingsID = $CompanyData->PaymentSettingsID;

			$PaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PaymentSettingsID));	

			$this->data['PaymentSettingData'] =  $PaymentSettingData;

			$this->data['InsuranceCompanies'] = $this->UniversalModel->getRecords(TABLE_INSURANCE_COMPANY,array('DeletedBy'=>NULL));

			$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

			

		   $this->load->view('people/add',$this->data);

			

	  }

		

	 /**

	 * Function Name - edit()

	 * Function Description  -   Update People Details

	 */



       public function edit($id=''){

		

			$this->checkSubscriptionUser();

		   if(check_privileges('edit-people')==false){

					redirect("dashboard/nopermisson");

		   }

		    $system_company_role = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

		         $UserId = $this->session->userdata('user_id');

				$this->data['PeopleDetails'] = $this->PeopleModel->getPeoplesDetail('',$id);

				//pr($this->data['PeopleDetails']);die;

				//die();

				

				/*if($this->session->userdata('CompanyID')!= $this->data['PeopleDetails'][0]['CompanyID']){

					$this->session->set_flashdata("message", "You are not authorized to access this People");

					redirect("people-management");

				}*/ 

				$get_person_role = $this->PeopleModel->getPersonRole($id);

				$this->data['get_person_role'] = $get_person_role;

				$this->data['PeoplePhoneData'] = $this->PeopleModel->getPeoplesPhoneData('',$id);

				$this->form_validation->set_rules("firstname", "First Name", "trim|required|max_length[100]");

				$this->form_validation->set_rules("lastname", "Last Name", "trim|required|max_length[100]");				

				$this->form_validation->set_rules("driver_license_num", "Driver’s License Number", "trim|max_length[20]");

				$this->form_validation->set_rules("address1", "Address1", "trim|max_length[100]");

				$this->form_validation->set_rules("address2", "Address2", "trim|max_length[100]");

				$this->form_validation->set_rules("city", "City", "trim|max_length[100]");

				$this->form_validation->set_rules("zipcode", "Zipcode", "trim|max_length[5]|numeric");

				if ($this->form_validation->run() == FALSE){ 

				}else{

				

				//pr($_POST);die();

				// Update data in person table

				$this->data = array(

						'FirstName'=>$this->input->post('firstname'),

                        'LastName'=>$this->input->post('lastname'),

                        'EmailAddress'=>$this->input->post('emailaddress'),

						'SocialSecurityNumber '=>$this->input->post('social_security_num'),

						'DriverLicenseNumber '=>$this->input->post('driver_license_num'),

						'Note '=>$this->input->post('note'),

						'IsInstaller '=>$this->input->post('installer'),

						'UpdatedBy'=>$UserId

						);

				$person =  $this->UniversalModel->save(TABLE_PERSON,$this->data,'ID',$id);

				// Update data in address table

				$this->data = array(

						'AddressLine1'=>$this->input->post('address1'),

						'AddressLine2 '=>$this->input->post('address2'),

						'City '=>$this->input->post('city'),

						'State '=>$this->input->post('state'),

						'AddressType '=>$this->input->post('address2'),

						'Zip '=>$this->input->post('zipcode'),

						'UpdatedBy'=>$UserId

						);

				if($this->input->post('addressID')) {

						$address =  $this->UniversalModel->save(TABLE_ADDRESS,$this->data,'ID',$this->input->post('addressID'));

						$personaddressdata = array(	

						'PersonID'=>$id, 

						'AddressID '=>$this->input->post('addressID'),

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);



						$personaddress =  $this->UniversalModel->save(TABLE_PERSON_ADDRESS,$personaddressdata,'PersonID',$id);



				}else{

					$address =  $this->UniversalModel->save(TABLE_ADDRESS,$this->data);

						$personaddressdata = array(	

						'PersonID'=>$id, 

						'AddressID '=>$address,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

						$personaddress =  $this->UniversalModel->save(TABLE_PERSON_ADDRESS,$personaddressdata);

				}



			   // Update data in phone number table 

			   $getPeoplePhoneDetail = $this->PeopleModel->getPeoplesPhoneData('',$id);

			   $phone_ids = array();

			   if(!empty($getPeoplePhoneDetail)){

				   foreach($getPeoplePhoneDetail as $phoneid){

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

				// Delete data in phone number and personphone table

				if(!empty($phone_diff)){

					$phoneData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

					$phoneData['DeletedBy']= $UserId;

						foreach($phone_diff as $ph_diff){

							$this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$ph_diff);

							$this->UniversalModel->save(TABLE_PERSON_PHONE,$phoneData,"PhoneID",$ph_diff);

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

						// Update data in person phone table

						$this->data = array(	

								'PersonID'=>$id, 

								'PhoneID '=>$ph_number,

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId

								);

						$personphone =  $this->UniversalModel->save(TABLE_PERSON_PHONE,$this->data);

					}

				}elseif($this->input->post('phone_number')!==''){

						$this->data['PhoneNumbers'] = array(

								'CountryCode'=>getCountryCode(),

								'Number'=> $this->input->post('phone_number'),

								'PhoneType'=>$this->input->post('phone_type'),

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId

								);

						$ph_number =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data['PhoneNumbers']);

						$this->data = array(	

								'PersonID'=>$id, 

								'PhoneID '=>$ph_number,

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId

								);

						$personphone =  $this->UniversalModel->save(TABLE_PERSON_PHONE,$this->data);

				}

	 



			 // Update Person Role



					$people_default_role = array();

					foreach($system_company_role as $role){

						$people_default_role[] = $role['ID'];

					}					

					$PersonRoleDelete = array();

					foreach($people_default_role as $people){

						if (!in_array($people, $this->input->post('people_type'))) {

							$PersonRoleDelete[] = $people;

						}

					}

					$this->update_person_role($id,$PersonRoleDelete);

			 // End Person Role



			// Save Company Activity

				$activity_type = ACTIVITY_TYPE_PERSON_EDITED;

				$activity_action = 'Updated';

				$activity_object =  'Person';

				$activity_object_id =  $id;

				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

			// end Save Company Activity

			$this->session->set_flashdata('message', $this->input->post('firstname'). ' ' . $this->input->post('lastname') .' updated successfully');

			

			

			/*

				@Developer: Ahan

				@Method: from people.php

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

				redirect('people-management', 'refresh');

			}

			

			

			

			}

		$this->data['CompanyRole'] =   $system_company_role;

			$this->data['title'] = ' Edit People';

            $this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());

			$this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());

			 $this->data['PeopleAdjustor'] = $this->PeopleModel->getRecord(TABLE_INSURANCE_ADJUSTER,array('PeopleID' => $this->data['PeopleDetails'][0]['PeopleID'],'DeletedBy'=>NULL));			

			$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')));	

			$PaymentSettingsID = $CompanyData->PaymentSettingsID;

			$PeoplePaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PaymentSettingsID));

			$this->data['PeoplePaymentSettingData'] =  $PeoplePaymentSettingData;

			$this->data['InsuranceCompanies'] = $this->UniversalModel->getRecords(TABLE_INSURANCE_COMPANY,array('DeletedBy'=>NULL));

			$this->load->view('people/edit',$this->data);



	     }





		/**

		* Function Name - view()

		* Function Description  -   Update People Details

		*/



		public function view($id=''){

				$UserId = $this->session->userdata('user_id');

				$this->data['PeopleDetails'] = $this->PeopleModel->getPeoplesDetail('',$id);//die();

				$this->data['PeoplePhoneData'] = $this->PeopleModel->getPeoplesPhoneData('',$id);

				$this->data['title'] = ' View People';

				 $this->data['PeopleAdjustor'] = $this->PeopleModel->getRecord(TABLE_INSURANCE_ADJUSTER,array('PeopleID' => $this->data['PeopleDetails'][0]['PeopleID'],'DeletedBy'=>NULL));

			// echo $this->db->last_query();die;

				$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')));	

				$PaymentSettingsID = $CompanyData->PaymentSettingsID;

				$PeoplePaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PaymentSettingsID));

				$this->data['PeoplePaymentSettingData'] =  $PeoplePaymentSettingData;

				$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

				$this->load->view('people/view',$this->data);



	        }



	/**

	* Function Name - People delete()

	* Function Description - Delete People details

	*/

	public function delete($personid = '') {

			$this->checkSubscriptionUser();

			 if(check_privileges('delete-people')==false){

					redirect("dashboard/nopermisson");

			}

		    if($personid ) { 

				$UserId = $this->session->userdata('user_id');

				$DeletedData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

				$DeletedData['DeletedBy']= $UserId;

				$personData = $this->PeopleModel->getPeoplesDetail('',$personid);

			if($personData[0]['addressID']!="") {

			$this->UniversalModel->save(TABLE_ADDRESS,$DeletedData,"ID",$personData[0]['addressID']);

			}	

			

			$this->UniversalModel->save(TABLE_PERSON_ADDRESS,$DeletedData,"PersonID",$personid);

			$personPhoneData = $this->PeopleModel->getPhoneDataByPersonID($personid);

			if(!empty($personPhoneData) && count($personPhoneData) >0 && is_array($personPhoneData)){

				foreach($personPhoneData as $record){

					$deletePhoneData = $this->UniversalModel->save(TABLE_PHONE_NUMBER,$DeletedData,"ID",$record['PhoneNumberID']);	

				}

			}

			$deletePersonPhoneData = $this->UniversalModel->save(TABLE_PERSON_PHONE,$DeletedData,"PersonID",$personid);

			if(isset($personData[0]['salespersonID']) && $personData[0]['salespersonID'] != ''){

				$paymentsettingdata = $this->PeopleModel->getPaymentSettingData('',$personid);

				if(!empty($paymentsettingdata[0]['ID'])){

					$this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$DeletedData,'ID', $paymentsettingdata[0]['ID']);

				}

				if( $personData[0]['PaymentSettingsID']!=""){

					$this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$DeletedData,'ID', $personData[0]['PaymentSettingsID']);

				}

			}

				$this->UniversalModel->save(TABLE_SALESPERSON,$DeletedData,"PersonID",$personid);

				$this->UniversalModel->save(TABLE_INSURANCE_ADJUSTER,$DeletedData,"PersonID",$personid);

				$this->UniversalModel->save(TABLE_PERSON,$DeletedData,"ID",$personData[0]['PersonID']);

				// Save Company Activity

				$activity_type = ACTIVITY_TYPE_PERSON_DELETED;

				$activity_action = 'Deleted';

				$activity_object =  'Person';

				$activity_object_id =  $personid;

				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

				// end Save Company Activity

				$this->session->set_flashdata('message','People deleted successfully');

				redirect('people-management', 'refresh');

			}else {

				$this->session->set_flashdata('message','People not exist!');

				redirect('people-management', 'refresh');

		    }



		}



	/**

	 * Function Name - paramData()

	 * Function Description  -   paramData

	 */

	public function paramData($postData = ''){	

		$paramdataString = '?page=true';

		foreach($postData as $key=>$value) {

			$paramdataString.= "&".$key."=".$value;

		}

		return $paramdataString;

	}

	/**

	 * Function Name - addinsurancecompany()

	 * Function Description  -   add insurance company

	 */

	public function addinsurancecompany(){

			$UserId = $this->session->userdata('user_id');

			$CompanyID = $this->session->userdata('CompanyID');

			if($this->input->post('ins_company_name') !="" && $this->input->post('ins_company_email_address')!="") {

				// Create Entity 

				$entity_data = array(	

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

				$entity = $this->UniversalModel->save(TABLE_ENTITY,$entity_data);

			// Create Insurence Company 

				$ins_company_data = array(	

						'Name'=>$this->input->post('ins_company_name'),

						'EmailAddress'=>$this->input->post('ins_company_email_address'),

                        'EntityID'=>$entity,

						'CompanyID'=>$CompanyID,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

					);

				$insuranceCompany =  $this->UniversalModel->save(TABLE_INSURANCE_COMPANY,$ins_company_data);

			if($this->input->post('area_code_val') !="" && $this->input->post('ins_company_phone_number')!="") {

				   // Create Insurance Company Phone Number

				   $phone_number = array(

									'CountryCode'=>getCountryCode(), 

									'AreaCode '=>$this->input->post('area_code_val'),

									'Number'=>$this->input->post('ins_company_phone_number'),

									'PhoneType'=>'Office',

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);

					$ph_number =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$phone_number);

					// Insert data in person phone table

					$ins_company_phone = array(	

								'InsuranceCompanyID'=>$insuranceCompany	, 

								'PhoneID '=>$ph_number,

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId

								);

					$ins_company_phone_id =  $this->UniversalModel->save(TABLE_INSURANCE_COMPANY_PHONE_NUMBER,$ins_company_phone);	   

			}

		   // Create Insureance Company Address	

		    // Insert data in address table

			   $address_data = array(	

						'AddressLine1'=>$this->input->post('ins_company_address_line1'), 

						'AddressLine2 '=>$this->input->post('ins_company_address_line2'),

						'City '=>$this->input->post('ins_company_city'),

						'State '=>$this->input->post('ins_company_state'),

						'AddressType '=>'Corporate',

						'Zip '=>$this->input->post('ins_company_zip'),

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

			   $address =  $this->UniversalModel->save(TABLE_ADDRESS,$address_data);

			// Insert data in person address table

			   $ins_company_address_data = array(	

						'InsuranceCompanyID'=>$insuranceCompany	, 

						'AddressID '=>$address,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

				$ins_company_address_id =  $this->UniversalModel->save(TABLE_INSURANCE_COMPANY_ADDRESS,$ins_company_address_data);

				echo $insuranceCompany;

			}	

		}

	

	function check_company_selection($post_string)

	{

	  if(!empty($_POST["CompanyID"])){

	  return true;

	  }else{

	   $this->form_validation->set_message('check_company_selection', 'You need to select a least one company');

        return false;

	  }

	  

	}





	/**

	 * Function Name - adduser()

	 * Function Description  -   Add User 

	 */

	public function adduser($person_id){


	        $this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());
			$UserId = $this->session->userdata('user_id');
			$CompanyID = $this->session->userdata('CompanyID');
			$this->load->model('CardModel','Card');

		
			$getAvailableKeys = $this->Card->getAvailableKeys($UserId);
				$companyKeyID =  $getAvailableKeys['ID']; 

			if($companyKeyID=="") {

			 $this->session->set_flashdata('message','You do not have enough keys.  Please go to <a href="https://jobcapper.com/pricing">https://jobcapper.com/pricing</a> to add keys');
			 redirect("pricing");

			} 
					

			$this->load->model('UserModel','UserModel');

			$PDetail = $this->data['PersonDetails'] = $this->PeopleModel->getPeoplesDetail('',$person_id);

			$this->data['PersonPhone'] = $this->PeopleModel->getPeoplesPhoneData('',$person_id);

			//pr($this->data['PersonDetails'][0]); die();

		
			if($this->data['PersonDetails'][0]['CompanyKeyID'] > 0) {

			$this->session->set_flashdata('message_success','User has converted already.');

			   redirect('people-management'); die();

			}

			
			//pr($this->data['PersonPhone']); die();

			$companyRoleID = $this->data['PersonDetails'][0]['CompanyRoleID'];

			$userFirstName = $this->data['PersonDetails'][0]['FirstName'];

			$userLastName = $this->data['PersonDetails'][0]['LastName'];

			$userPhone = $this->data['PersonPhone'][0]['Number']!=''?$this->data['PersonPhone'][0]['Number']:'';

			$userPhonecode = $this->data['PersonPhone'][0]['AreaCode'];

			$userPhoneType = $this->data['PersonPhone'][0]['PhoneType'];

			$this->data['companyRoleID'] = $companyRoleID;

			$this->data['userFirstName'] = $userFirstName;

			$this->data['userLastName'] = $userLastName;

			$this->data['PersonID'] = $person_id;

			$this->data['userPhone'] = (($userPhonecode!='')?'('.$userPhonecode.')-':'').$userPhone;

			$this->data['userPhoneType'] = $userPhoneType;

			$this->data['userEmailAddress'] = $this->data['PersonDetails'][0]['EmailAddress'];

			$CompanyRoleList = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

			$this->data['CompanyRoleList'] = $CompanyRoleList;

		

		

			if($person_id == '' && $companyRoleID ==''){

				redirect('people/index');

			}

			if(check_privileges('add-user')==false) {

				redirect("dashboard/nopermisson");

			}		

				$this->data['title'] = ' Add User';

				$UserId = $this->session->userdata('user_id');

				$this->form_validation->set_rules("first_name", "First Name", "trim|required|max_length[100]");

				$this->form_validation->set_rules("last_name", "Last Name", "trim|required|max_length[100]");

				$this->form_validation->set_rules("useremail", "Email Address", "trim|required|custom_is_unique[user.UserEmail]|max_length[100]");

                //$this->form_validation->set_rules("useremail", "Email Address", "trim|required|valid_email|max_length[100]");
				
				$this->form_validation->set_rules("phone_number", "Phone Number", "trim|required|max_length[100]");

				$this->form_validation->set_rules("CompanyID[]", "Company ", "trim|callback_check_company_selection");

				

				$this->form_validation->set_rules("user_role_id", "User Role", "trim|max_length[100]");

				$this->form_validation->set_rules("CompanyRoleID", "Company Role", "trim|max_length[100]");

				

				if($this->form_validation->run() == false){



			    }else{

					$userdata = $this->UserModel->getUserDataByEmailID($this->input->post('useremail'));
					$userkey = $this->UserModel->getComppanyKeyByUserID( $this->input->post('CompanyID') , $userdata->ID);

					if(!empty($userkey) ){
					   $this->session->set_flashdata('message','User has already key of the selected company!');
					   redirect('people/adduser/'.$person_id, 'refresh');

					}  

                  	if($userdata->UserEmail == $this->input->post('useremail') || $userdata->Username == $this->input->post('useremail') ){

                    $User = $userdata->ID;
                    $PersonID  =  $person_id;
                    //person
                    $personemail = $this->input->post('useremail');
					$personinfo = array();
					$personinfo["FirstName"] = $this->input->post('first_name');
					$personinfo["LastName"] = $this->input->post('last_name');
					$personinfo["EmailAddress"] = $personemail;
					$this->UniversalModel->save(TABLE_PERSON,$personinfo,'ID',$person_id);

                    //personEntity
                      $entityData = array(
				        'CreatedBy'=>$UserId,
				        'UpdatedBy'=>$UserId
			         );

			    $personEntity =  $this->UniversalModel->save(TABLE_ENTITY,$entityData);
                $keysecret =  $this->generateRandomString(20); 

                foreach ($this->input->post('CompanyID') as  $CompanyID){
	                    $PersonData = array(	
						    'FirstName'=>$this->input->post('first_name'), 
						     'LastName'=>$this->input->post('last_name'),
						     'CompanyID'=>$CompanyID,
						     'EmailAddress'=>$this->input->post('useremail'),
						     'DateOfHire'=>date($this->config->item('sitedatedbrev')),
						     'EntityID'=>$personEntity,
						     'CreatedBy'=>$UserId,
						     'UpdatedBy'=>$UserId
				 );
                // Save Company Activity
				$activity_type = ACTIVITY_TYPE_PERSON_ADDED;
				$activity_action = 'Added';
				$activity_object =  'Person';
				$activity_object_id =  $PersonID;
				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
				$activity_type = ACTIVITY_TYPE_USER_ADDED;
				$activity_action = 'Added';
				$activity_object =  'User';
				$activity_object_id =  $User;
				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);					

                // Assign COmpany Key
				$getCompanyUserInfo = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId,'CompanyID'=>$CompanyID,'DeletedBy'=>NULL));
				$companyuserID = $getCompanyUserInfo->ID;	
				
				//get company owner id
				$companyOwnerArr = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$CompanyID));
				$companyOwner = $companyOwnerArr->Owner;
				$companyKeyData = array();
				$companyKeyData['IssuedBy'] = $companyuserID;					
				$companyKeyData['CompanyID'] = $CompanyID;
				$companyKeyData['CompanyPersonRole'] = $this->input->post('CompanyRoleID');
				$companyKeyData['IssuedTo'] = $User;
				$companyKeyData['PersonID'] = $PersonID;
				$companyKeyData['KeySecret'] = $keysecret;
				$companyKeyData['KeyOwner'] = $companyOwner;
				$companyKeyData['Status'] = KEY_STATUS_APPROVE;
				$this->UniversalModel->save(TABLE_COMPANY_KEY,$companyKeyData);
               
               //TABLE_PERSON_ROLE
                $Person_Role = array(
				'CompanyRoleID '=> $this->input->post('CompanyRoleID'),
				'PersonId'=>$PersonID,
				'CreatedBy'=>$User,
				'UpdatedBy'=>$User
				);
				$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);
       
                }//end foreach
                
                if($this->input->post('CompanyRoleID')){

                $people_type_value   = $this->input->post('CompanyRoleID');
			    $PaymentSettingData = array();
				$PaymentSettingData['CommissionOnProfit'] =   "0.00"; 
				$PaymentSettingData['ManagementFee'] =   "0.00";
				$PaymentSettingData['OverheadCosts'] =   "0.00";
				$PaymentSettingData['DrawOnClientPayments'] =   "0.00";
				$PaymentSettingData['DrawOnContractAmount'] =   "0.00";
				$PaymentSettingData['UpdatedBy']= $UserId; 
				$PaymentSettingData['CreatedBy']= $UserId;
				$PersonRolepaymentsetting  = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);	

            	  // Insert data in insurance adjustor table	
						if($people_type_value == COMPANY_ROLE_INSURANCEADJUSTER){
							$AdjusterData = array(
									'InsuranceCompanyID'=>$this->input->post('insurance_company'),
									'PersonID'=>$PersonID,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
							$insuranceadjuster =  $this->UniversalModel->save(TABLE_INSURANCE_ADJUSTER,$AdjusterData);

						}
						
					// Insert data in sales person table	
					 if($people_type_value == COMPANY_ROLE_SALEPERSON){
						$this->data = array(
								'PersonID'=>$PersonID, 
								'PaymentSettingsID '=>$PersonRolepaymentsetting,
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);
						  $salesperson =  $this->UniversalModel->save(TABLE_SALESPERSON,$this->data);
		                }
                   }//end if
					$this->save_company_role_permission();
                    $email_text='
					<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
					<tr><td style="font-family:Arial; font-size:13px; color: #787189">'.'Hello '.ucfirst($this->input->post('first_name')).' ,<br><br>You have been invited to join JobCapper as a user.  Please click the link below to proceed. <br><br><a href="'.site_url('/login').'" target="_blank">'.site_url('/login').'</a><br/><br> If you have received this email in error, please ignore the email.
					<br/><br><br/><br>
					<b>Thanks</b><br/><b>Job Capper</b><br/></td>
					</tr>
					</table>'; 
					$config = smtp_mail_config();		
					$this->load->library('email', $config);
					$this->email->set_newline("\r\n");
					$this->email->initialize($config);
					$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
					$this->email->to($this->input->post('useremail'));
					$this->email->subject('Account Details');
					$this->email->message($email_text);	
					$this->email->send();

				    $this->session->set_flashdata('message_success','User has created and Mail has been sent successfully.');
					redirect("people-management",'refresh');

                  	}else{
                  	
                  	$personemail = $this->input->post('useremail');
					$personinfo = array();
					$personinfo["FirstName"] = $this->input->post('first_name');
					$personinfo["LastName"] = $this->input->post('last_name');
					$personinfo["EmailAddress"] = $personemail;
					$this->UniversalModel->save(TABLE_PERSON,$personinfo,'ID',$person_id);
					$companykeyid = '';
					$keyquantity = 0;
					$keysecret = '';
					$companies = $this->input->post('CompanyID');

					$keysecretsame = $this->generateRandomString(20);
					if(!empty($companies)){
						foreach($companies as $comids){
						$person__id = '';
						if( $comids != $PDetail[0]['CompanyID'] ){
							$this->data = array(	
							'CreatedBy'=>$UserId,
							'UpdatedBy'=>$UserId
							);

							$entity = $this->UniversalModel->save(TABLE_ENTITY,$this->data);
							$personinfo = array();
							$personinfo["FirstName"] = $this->input->post('first_name');
							$personinfo["LastName"] = $this->input->post('last_name');
							$personinfo["EmailAddress"] = $personemail;
							$personinfo["CompanyID"] = $comids;
							$personinfo["PaymentSettingsID"] = $PDetail[0]['PaymentSettingsID'];

							if(isset($PDetail[0]['DateOfHire']) && $PDetail[0]['DateOfHire']!=''){

							    $personinfo["DateOfHire"] = $PDetail[0]['DateOfHire'];

							}else{

							   $personinfo["DateOfHire"] = date($this->config->item('sitedatedbtimerev'));

							}

							$personinfo["Note"] = $PDetail[0]['Note']!=''?$PDetail[0]['Note']:'NULL';
							$personinfo["IsInstaller"] = $PDetail[0]['IsInstaller'];
							$personinfo["DriverLicenseNumber"] = $PDetail[0]['DriverLicenseNumber']!=''?$PDetail[0]['DriverLicenseNumber']:'NULL';
							$personinfo["SocialSecurityNumber"] = $PDetail[0]['SocialSecurityNumber']!=''?$PDetail[0]['SocialSecurityNumber']:'';
							$personinfo["EntityID"] = $entity;
							$personinfo["CreatedAt"] = date($this->config->item('sitedatedbtimerev'));
							$personinfo["CreatedBy"] = $UserId;
                            $personinfo["UpdatedBy"] = $UserId;
							/* echo $PDetail[0]['IsInstaller'];

							pr($personinfo); die(); */

							$person__id = $this->UniversalModel->save(TABLE_PERSON,$personinfo);
							if( isset($PDetail[0]['addressid']) && $PDetail[0]['addressid']!='' ){

							// Insert data in person address table
							$this->data = array(	
							'PersonID'=>$person__id, 
							'AddressID '=>$PDetail[0]['addressid'],
							'CreatedBy'=>$UserId,
							'UpdatedBy'=>$UserId
							);

							$personaddress =  $this->UniversalModel->save(TABLE_PERSON_ADDRESS,$this->data);
							}

							

							if( isset($PDetail[0]['phonenumberid']) && $PDetail[0]['phonenumberid']!='' ){
							// Insert data in person phone table
							$this->data = array(	
								'PersonID'=>$person__id, 
								'PhoneID '=>$PDetail[0]['phonenumberid'],
								'CreatedBy'=>$UserId,
								'UpdatedBy'=>$UserId
								);						
							$personphone =  $this->UniversalModel->save(TABLE_PERSON_PHONE,$this->data);
							}
						}

						

						if($person__id==''){
						    $person__id = $person_id;
						}

						$getCompanyUserInfo = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId,'CompanyID'=>$comids,'DeletedBy'=>NULL));
						$companyuserID = $getCompanyUserInfo->ID;
						$companyOwnerArr = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$comids));
						$companyOwner = $companyOwnerArr->Owner;
						// Create Company Key					
						$companyKeyData = array();
						$companyKeyData['IssuedBy'] = $companyuserID;					
						$companyKeyData['CreatedBy'] = $companyuserID;					
						$companyKeyData['CompanyID'] = $comids;
						$companyKeyData['CompanyPersonRole'] = $this->input->post('CompanyRoleID');
						$companyKeyData['PersonID'] = $person__id;
						$companyKeyData['KeyOwner'] = $companyOwner;
						$keysecret = $companyKeyData['KeySecret'] = $keysecretsame;
						$companyKeyData['Status'] = KEY_STATUS_APPROVE;
						//pr($companyKeyData); die();
						$companykeyid = $this->UniversalModel->save(TABLE_COMPANY_KEY,$companyKeyData);

						//$this->keyapprove($companyKeyID);
						$keyquantity++;
						}
					}
				// Insert data in phone number table

				$phone_number = $this->input->post('phone_number');
				if($phone_number!='' && $userPhone==''){
				$phone_type = $this->input->post('phone_type');
				$phone_number_replace = str_replace("(","",$phone_number);
				$phone_number_explode = explode(")-",$phone_number_replace);
				$areaCode = '';
				$phoneNumber = '';
				if($phone_number_explode[0]!=""){
					$areaCode = $phone_number_explode[0];
				}
				if($phone_number_explode[1]!=""){						
					$phoneNumber = $phone_number_explode[1];
				}

				$this->data = array(	
						'CountryCode'=>getCountryCode(), 
						'AreaCode '=>$areaCode,
						'Number'=>$phoneNumber,
						'PhoneType'=>$phone_type,
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);

				$ph_number =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data);

			// Insert data in person phone table

				$this->data = array(	
					'PersonID'=>$person_id, 
					'PhoneID '=>$ph_number,
					'CreatedBy'=>$UserId,
					'UpdatedBy'=>$UserId
					);						

				    $personphone =  $this->UniversalModel->save(TABLE_PERSON_PHONE,$this->data);
				}


				//$Logo = base_url()."themes/default/assets/images/logo1.png";
					//24 Jan 2018 removed logo code <img src="'.$Logo.'"  border=0/><br/><br/>


				    	/*$email_text='
						<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
							  <tr>
								<td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>Hello '.ucfirst($this->input->post('first_name')).' ,<br><br>You have been invited to join JobCapper as a user.  Please click the link below to proceed. <br><br><a href=" '.site_url().'set-password?user='.$keysecret.'" target="_blank">'.site_url().'set-password?user='.$keysecret.'</a><br/><br> If you have received this email in error, please ignore the email.

								<br/><br><br/><br>
								<b>Thanks</b><br/><b>Job Capper</b><br/></td>
							  </tr>
							</table>'; */
                
				/*
				@save company default company roles.
				*/
				$this->save_company_role_permission();

				 $email_text='
					<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
					<tr><td style="font-family:Arial; font-size:13px; color: #787189">'.'Hello '.ucfirst($this->input->post('first_name')).' ,<br><br>You have been invited to join JobCapper as a user.  Please click the link below to proceed. <br><br><a href="'.site_url().'set-password?user='.$keysecret.'&amp;convertuser=true target="_blank">'.site_url().'set-password?user='.$keysecret.'&amp;convertuser=true</a><br/><br> If you have received this email in error, please ignore the email. 
					<br/><br><br/><br>
					<b>Thanks</b><br/><b>Job Capper</b><br/></td>
					</tr>
					</table>'; 
					$config = smtp_mail_config();
					$this->load->library('email',$config);
					$this->email->set_newline("\r\n");
					$this->email->initialize($config);
					$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
					$this->email->to($personemail); 
					$this->email->set_mailtype("html");
					$this->email->subject('Set The Password');
					$this->email->message($email_text);	
					$this->email->send();
					$this->session->set_flashdata('message_success','User has created and Mail has been sent successfully for set password.');
					//redirect("cards/change_key_permission?action=change_key&to_user_id=&CompanyKeyID=".$companykeyid,'refresh');
					redirect("people-management",'refresh');

                  	}//end else
				}

				$this->data['people_id'] = $people_id;
				$user_role = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array());		
				$companyList = $this->UserModel->getCompanies();
				$this->data['companyList'] = $companyList;
				$this->data['user_role'] = $user_role;
			    $this->data['categories'] = $this->UniversalModel->getRecords('business_card_categories',array(),array('ID','DESC'));
				$this->load->view('people/adduser',$this->data);



	}





	/**

	 * Function Name - edituser()

	 * Function Description  -   Update user information

	 */

	public function edituser($id=''){

				if(check_privileges('edit-user')==false) {

					redirect("dashboard/nopermisson");

				}

				$UserId = $this->session->userdata('user_id');

				$this->load->model('UserModel','UserModel');

				$this->data['UserDetail'] = $this->UserModel->getUserDetail($id);	

				$getCompanyUser = $this->UserModel->getCompanyUser($id);

				$this->data['getCompanyUser'] = $getCompanyUser;

				$this->form_validation->set_rules('username', 'User Name', 'required|trim|edit_unique[user.Username.'.$id.']');

				$this->form_validation->set_rules('useremail', 'Email Address', 'required|trim|edit_unique[user.UserEmail.'.$id.']');

				$this->form_validation->set_rules("category_id", "Category ", "trim|max_length[100]");

				$this->form_validation->set_rules("company", "Address2", "trim|max_length[100]");

				$this->form_validation->set_rules("user_role_id", "User Type", "trim|max_length[100]");

				if ($this->form_validation->run() == FALSE){					

				}else{

					$userInfo = array(	

						'Username'=>$this->input->post('username'),

						'UserEmail'=>$this->input->post('useremail'),

						'UserRoleID'=>$this->input->post('user_role_id'),

						'CategoryID '=>$this->input->post('category_id'),

						'UpdatedBy'=>$UserId

						);

					$userUpdate =  $this->UniversalModel->save(TABLE_USER,$userInfo,'ID',$id);

					if(isset($getCompanyUser) && $getCompanyUser[0]['UserID']!=""){

						$CompanyuserInfo = array(	

						'CompanyID'=>$this->input->post('company'),

						'UpdatedBy'=>$UserId

						);

					$userUpdate =  $this->UniversalModel->save(TABLE_COMPANY_USER,$CompanyuserInfo,'UserID',$id);



					}else{						

							$CompanyUser = array(

							'CompanyID'=>$this->input->post('company'), 

							'UserID '=>$id,

							'CreatedBy'=>$UserId,

							'UpdatedBy'=>$UserId

							);

						$Companyuser =  $this->UniversalModel->save(TABLE_COMPANY_USER,$CompanyUser);						

					}

					$this->session->set_flashdata('message','User updated successfully'); 

					redirect('people-management', 'refresh');

				}

				$user_role = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array());

				$companyList = $this->UniversalModel->getRecords(TABLE_COMPANY,array('DeletedBy'=>NULL));

				$this->data['companyList'] = $companyList;

				$this->data['user_role'] = $user_role;

				$this->data['title'] = ' Edit User';	

				$this->data['categories'] = $this->UniversalModel->getRecords(TABLE_BUSINESS_CARD_CATEGORIES,array(),array('ID','DESC'));

				$this->load->view('people/edituser',$this->data);

	 }





	/**

	* Function Name - autocomplete()

	* Function Description  -   Show People Name accroding request

	*/	

	public function autocomplete(){

		/* if($this->input->post('peoplefirstname') || $this->input->post('peoplelastname') ||  $this->input->post('people_email') ){ */

			$searchData = array();

			$data = array();

			$searchData['first_name'] = $this->input->post('peoplefirstname');	

			$searchData['last_name'] = $this->input->post('peoplelastname');

			$searchData['email'] = $this->input->post('people_email');

			$peopleRecords = $this->PeopleModel->searchPeople($searchData,0,AUTO_COMPLETE_MAX);

			$i = 0;

			foreach($peopleRecords as $record){	

				$data[$i]['FirstName'] = htmlspecialchars_decode($record['FirstName']);

				$data[$i]['LastName'] =  htmlspecialchars_decode($record['LastName']);

				$data[$i]['EmailAddress'] =  htmlspecialchars_decode($record['EmailAddress']);

				$data[$i]['Name'] = htmlspecialchars_decode($record['FirstName']).' '.htmlspecialchars_decode($record['LastName']);

				$i++;

			}

			echo json_encode($data);

		/* } */



	}

	

	/**

	* Function Name - assign_person_role_commission()

	* Function Description  -   commission assing person role

	*/

	

	public function assign_person_role_commission(){

		$this->load->model('CompanyModel','CompanyModel');

			$SelectedPersonRole = $this->input->post('PersonRole');	
			$SelectedPersonRoleID = $this->input->post('PersonRoleID');			

			/*$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')));	

			$PaymentSettingsID = $CompanyData->PaymentSettingsID;

			$PaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PaymentSettingsID));	

			$this->data['PaymentSettingData'] =  $PaymentSettingData;*/
            
            $CompanyID = $this->session->userdata('CompanyID');

            /*Get person Commission and show on edit people form */
           
			$PaymentSettingData = $this->CompanyModel->getCompanyPaymentSettinInfo($CompanyID);
         
	/*	$PersonData = $this->UniversalModel->getRecord(TABLE_PERSON, array('ID' => $this->input->post('person_id')));	
			$PersonPaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PersonData->PaymentSettingsID));	*/
		
           $get_person_company_role = $this->PeopleModel->getCompanyRole($this->input->post('person_id'),$SelectedPersonRoleID[1]);
         
           $PersonPaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $get_person_company_role['PaymentSettingID']));	

			if($PersonPaymentSettingData){

				$PaymentSettingData['CommissionOnProfit'] = $PersonPaymentSettingData->CommissionOnProfit;
				$PaymentSettingData['CommissionOnGross'] = $PersonPaymentSettingData->CommissionOnGross;
				$PaymentSettingData['ManagementFee'] = $PersonPaymentSettingData->ManagementFee;
				$PaymentSettingData['OverheadCosts'] = $PersonPaymentSettingData->OverheadCosts;
				$PaymentSettingData['DrawOnClientPayments'] = $PersonPaymentSettingData->DrawOnClientPayments;
				$PaymentSettingData['DrawOnContractAmount'] = $PersonPaymentSettingData->DrawOnContractAmount;
				$PaymentSettingData['FlatCommOnProfit'] = $PersonPaymentSettingData->FlatCommOnProfit;
				$PaymentSettingData['FlatCommOnGross'] = $PersonPaymentSettingData->FlatCommOnGross;
				$PaymentSettingData['FlatManagementFee'] = $PersonPaymentSettingData->FlatManagementFee;
				$PaymentSettingData['FlatOverheadCosts'] = $PersonPaymentSettingData->FlatOverheadCosts;
				$PaymentSettingData['FlatDrawOnClientPayments'] = $PersonPaymentSettingData->FlatDrawOnClientPayments;
				$PaymentSettingData['FlatDrawOnContractAmount'] = $PersonPaymentSettingData->FlatDrawOnContractAmount;
				$this->data['PaymentSettingData'] =  $PaymentSettingData;
				$this->data['SelectedPersonRole'] =  $SelectedPersonRole;

			
			}else{

                 $this->data['PaymentSettingData'] =  $PaymentSettingData;
				 $this->data['SelectedPersonRole'] =  $SelectedPersonRole;
			}
			

			/**/

			

			



			//pr($this->data['SelectedPersonRole']);

			$this->load->viewblank('people/assign_person_role_commission',$this->data);

	}

	

	

	/**

	* Function Name - person_role_edit()

	* Function Description  -   commission assing person role

	*/

	public function person_role_edit(){

		$this->load->model('CompanyModel','CompanyModel');

		$SelectedPersonRole = $this->input->post('PersonRole');

		$PersonID = $this->input->post('PersonID');

		$get_person_role = $this->PeopleModel->getPersonRole($PersonID);

		$CompanyID = $this->session->userdata('CompanyID');

		$PaymentSettingData = $this->CompanyModel->getCompanyPaymentSettinInfo($CompanyID);

		$this->data['PaymentSettingData'] =  $PaymentSettingData;

		$this->data['get_person_role'] =  $get_person_role;

		$this->data['SelectedPersonRole'] =  $SelectedPersonRole;

		$this->load->viewblank('people/assign_person_role_commission',$this->data);

	}



	/**

	* Function Name - update_person_role()

	* Function Description  -   update person role

	*/

	public function update_person_role($person_id = '',$PersonRoleDelete = ''){

		  $UserId = $this->session->userdata('user_id');

		  $dataInfoDelete = array();

		  if(isset($PersonRoleDelete) && is_array($PersonRoleDelete) && count($PersonRoleDelete)>0){

			  foreach($PersonRoleDelete as $precord){

				  $dataInfoDelete['DeletedAt'] = date($this->config->item('sitedatedbtimerev'));

				  $dataInfoDelete['DeletedBy'] = $UserId;

				 $person_company_role = $this->PeopleModel->getCompanyRole($person_id,$precord);

				 if(isset($person_company_role['PaymentSettingID']) && $person_company_role['PaymentSettingID']!="" ){

					 $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$dataInfoDelete,'ID',$person_company_role['PaymentSettingID']);

				 }

			   $this->PeopleModel->update_person_role(TABLE_PERSON_ROLE,$dataInfoDelete,array('PersonID'=>$person_id,'CompanyRoleID'=>$precord));

				  	if($precord == COMPANY_ROLE_INSURANCEADJUSTER){						

						 $this->UniversalModel->save(TABLE_INSURANCE_ADJUSTER,$dataInfoDelete,'PersonID',$person_id);

					}

					if($precord == COMPANY_ROLE_SALEPERSON){

						  $this->UniversalModel->save(TABLE_SALESPERSON,$dataInfoDelete,'PersonID',$person_id);

					}

			  }

		  }

		  //pr($_POST);die;

		if($this->input->post('people_type') && is_array($this->input->post('people_type')) && count($this->input->post('people_type'))>0){

			foreach($this->input->post('people_type') as $people_type_value){

				 if($people_type_value!="" && $people_type_value!="0"){

						$CommissionOnProfit    =   str_replace("%",'',trim($_POST['CommissionOnProfit'][$people_type_value]));

						$CommissionOnGross    =   str_replace("%",'',trim($_POST['CommissionOnGross'][$people_type_value]));

						$ManagementFee    =   str_replace("%",'',trim($_POST['ManagementFee'][$people_type_value]));

						$DrawOnClientPayments    =   str_replace("%",'',trim($_POST['DrawOnClientPayments'][$people_type_value]));

						$DrawOnContractAmount    =   str_replace("%",'',trim($_POST['DrawOnContractAmount'][$people_type_value]));

						$OverheadCosts    =   str_replace("%",'',trim($_POST['OverheadCosts'][$people_type_value]));

						

						// FLat Commission

						$FlatCommOnProfit    =   str_replace("$",'',trim($_POST['FlatCommOnProfit'][$people_type_value]));

						$FlatCommOnGross    =   str_replace("$",'',trim($_POST['FlatCommOnGross'][$people_type_value]));

						//$FlatManagementFee    =   str_replace("$",'',trim($_POST['FlatManagementFee'][$people_type_value]));

						$FlatDrawOnClientPayments    =   str_replace("$",'',trim($_POST['FlatDrawOnClientPayments'][$people_type_value]));

						$FlatDrawOnContractAmount    =   str_replace("$",'',trim($_POST['FlatDrawOnContractAmount'][$people_type_value]));

						$FlatOverheadCosts    =   str_replace("$",'',trim($_POST['FlatOverheadCosts'][$people_type_value]));

						

						$CommissionOnProfit =  default_var_value($CommissionOnProfit,'0.00');

						$CommissionOnGross =  default_var_value($CommissionOnGross,'0.00');

						$DrawOnClientPayments =  default_var_value($DrawOnClientPayments,'0.00');

						$DrawOnContractAmount =  default_var_value($DrawOnContractAmount,'0.00');

						$OverheadCosts =  default_var_value($OverheadCosts,'0.00');

						

						$FlatCommOnProfit =  default_var_value($FlatCommOnProfit,'0.00');

						$FlatCommOnGross =  default_var_value($FlatCommOnGross,'0.00');

						$FlatDrawOnClientPayments =  default_var_value($FlatDrawOnClientPayments,'0.00');

						$FlatDrawOnContractAmount =  default_var_value($FlatDrawOnContractAmount,'0.00');

						$FlatOverheadCosts =  default_var_value($FlatOverheadCosts,'0.00');

						

						



						

						 

						 /*if($CommissionOnProfit=='') {

							 $CommissionOnProfit = '0.00';

						 }

						if($CommissionOnGross=='') {

							 $CommissionOnGross = '0.00';

						}

							if($DrawOnClientPayments=='') {

							 $DrawOnClientPayments = '0.00';

							}

							if($DrawOnContractAmount=='') {

							 $DrawOnContractAmount = '0.00';

							}

							if($OverheadCosts=='') {

							 $OverheadCosts = '0.00';

							}*/

							





							 $ManagementFee = '0.00';

							$FlatManagementFee = '0.00';	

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

								'FlatDrawOnClientPayments'=>trim($FlatDrawOnClientPayments)

						);

						
                  

				$get_person_company_role = $this->PeopleModel->getCompanyRole($person_id,$people_type_value);


              

				if($get_person_company_role['CompanyRoleID']!="" && $get_person_company_role['CompanyRoleID']!=NULL){



						  $payment_commission_data['UpdatedBy'] = $UserId;

						  $payment_commission_data['CreatedBy'] = $UserId;

						  $payment_commission_data  =  array_map('trim', $payment_commission_data);

				//	echo $get_person_company_role['CompanyRoleID'];

                  
				if($get_person_company_role['PaymentSettingID']!=NULL && $get_person_company_role['PaymentSettingID']!="") {

					$PersonRolepaymentsetting =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$payment_commission_data,'ID',$get_person_company_role['PaymentSettingID']);					//echo $this->db->last_query()."<br>";

					$PersonRolepaymentsetting = $get_person_company_role['PaymentSettingID'];

				}else {



					$PersonRolepaymentsetting =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$payment_commission_data);

				}

					$update_data_person_role['UpdatedBy'] = $UserId;

					$update_data_person_role['DeletedAt'] = NULL;

					$update_data_person_role['DeletedBy'] = NULL;

					$update_data_person_role['PaymentSettingID'] = $PersonRolepaymentsetting;

					$this->PeopleModel->update_person_role(TABLE_PERSON_ROLE,$update_data_person_role,array('PersonID'=>$person_id,'CompanyRoleID'=>$get_person_company_role['CompanyRoleID']));



				}else {

					$payment_commission_data['CreatedBy'] = $UserId;

					$payment_commission_data['UpdatedBy'] = $UserId;

					$payment_commission_data  =  array_map('trim', $payment_commission_data);

					$PersonRolepaymentsetting =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$payment_commission_data);

					$Person_Role = array(

						'CompanyRoleID '=>$people_type_value,

						'PersonID'=>$person_id,

						'PaymentSettingID'=>$PersonRolepaymentsetting,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

					$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);

				}	

			if($people_type_value == COMPANY_ROLE_INSURANCEADJUSTER){

				$get_ins_adjustor_data =   $this->PeopleModel->getInsAdjustorByPersonId($person_id);

				if($get_ins_adjustor_data['PersonID']!="" && $get_ins_adjustor_data['PersonID']!=NULL ){

					$update_ins_adjustor_person = array(

						'PersonID'=>$person_id, 

						'UpdatedBy'=>$UserId,

						'DeletedBy'=>NULL,

						'DeletedAT'=>NULL

						);



				$insurance_adjuster =  $this->UniversalModel->save(TABLE_INSURANCE_ADJUSTER,$update_ins_adjustor_person,'ID',$get_ins_adjustor_data['ID']);

				}else {

		



					$create_ins_adjustor_person = array(

						'PersonID'=>$person, 	

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

				$insurance_adjuster =  $this->UniversalModel->save(TABLE_INSURANCE_ADJUSTER,$create_ins_adjustor_person,'ID',$get_ins_adjustor_data['ID']);

				}

	



             }	

				// Insert data in sales person table	



			 if($people_type_value == COMPANY_ROLE_SALEPERSON){

				$get_sale_person_data =   $this->PeopleModel->getSalePesonByPersonId($person_id);

				if($get_sale_person_data['PersonID']!="" && $get_sale_person_data['PersonID']!=NULL ){

					$update_sale_person = array(

						'PersonID'=>$person_id, 

						'PaymentSettingsID '=>$PersonRolepaymentsetting,

						'UpdatedBy'=>$UserId,

						'DeletedBy'=>NULL,

						'DeletedAT'=>NULL

						);

				$salesperson =  $this->UniversalModel->save(TABLE_SALESPERSON,$update_sale_person,'ID',$get_sale_person_data['ID']);

				}else {

					$create_sale_person = array(

						'PersonID'=>$person, 

						'PaymentSettingsID '=>$PersonRolepaymentsetting,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

					$salesperson =  $this->UniversalModel->save(TABLE_SALESPERSON,$create_sale_person);



				}

             }

					 }

				}

			}

			//die;

	}

	

	 /**

	 * Function Name - add()

	 * Function Description  -   Add function backup (26 oct 2015 ) By Pran

	 */

	public function addbackup(){

		if(check_privileges('add-people')==false){	

					redirect("dashboard/nopermisson");

		}

			    $this->data['title'] = ' Add People';

		        $UserId = $this->session->userdata('user_id');

				$this->form_validation->set_rules("firstname", "First Name", "trim|required|max_length[100]");

				$this->form_validation->set_rules("lastname", "Last Name", "trim|required|max_length[100]");

				//$this->form_validation->set_rules("emailaddress", "Email Address", "trim|valid_email|max_length[100]");

				$this->form_validation->set_rules("people_type", "Type", "trim|required");

				//$this->form_validation->set_rules("social_security_num", "Social Security Number", "trim|required|max_length[12]");

				$this->form_validation->set_rules("driver_license_num", "Driver’s License Number", "trim|max_length[20]");

				$this->form_validation->set_rules("address1", "Address1", "trim|max_length[100]");

				$this->form_validation->set_rules("address2", "Address2", "trim|max_length[100]");

				$this->form_validation->set_rules("city", "City", "trim|max_length[100]");

				$this->form_validation->set_rules("zipcode", "Zipcode", "trim|max_length[5]|numeric");

		        if($this->form_validation->run() == false){

			    }else{

					$company = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId));

				$dateofhire = date($this->config->item('sitedatedbrev'));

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



            			$this->data = array(

						'CommissionOnProfit'=>trim($CommissionOnProfit), 

						'CommissionOnGross'=>trim($CommissionOnGross),

						'ManagementFee'=>trim($ManagementFee),

						'OverheadCosts'=>trim($OverheadCosts),

						'DrawOnClientPayments'=>trim($DrawOnClientPayments),

						'DrawOnContractAmount'=>trim($DrawOnContractAmount),

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);



						$this->data  =  array_map('trim', $this->data);

			$paymentsettings =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$this->data);

				// Insert data in person table

				$personRecord = array(	

						'FirstName'=>$this->input->post('firstname'),

                        'LastName'=>$this->input->post('lastname'),

						'PaymentSettingsID '=>$paymentsettings,

						'SocialSecurityNumber '=>$this->input->post('social_security_num'),

						'DriverLicenseNumber '=>$this->input->post('driver_license_num'),

						'CompanyID'=>$company->CompanyID,	

						'Note '=>$this->input->post('note'),

						'IsInstaller '=>$this->input->post('installer'),

						'DateOfHire'=> $dateofhire,

                        'EmailAddress'=>$this->input->post('emailaddress'),

						'EntityID '=>$entity,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId



						);

			   $person =  $this->UniversalModel->save(TABLE_PERSON,$personRecord);

			   // Insert data in address table

			   $this->data = array(	

						'AddressLine1'=>$this->input->post('address1'), 

						'AddressLine2 '=>$this->input->post('address2'),

						'City '=>$this->input->post('city'),

						'State '=>$this->input->post('state'),

						'AddressType '=>$this->input->post('address2'),

						'Zip '=>$this->input->post('zipcode'),

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);



			   $address =  $this->UniversalModel->save(TABLE_ADDRESS,$this->data);

			// Insert data in person address table

			   $this->data = array(	

						'PersonID'=>$person, 

						'AddressID '=>$address,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

				$personaddress =  $this->UniversalModel->save(TABLE_PERSON_ADDRESS,$this->data);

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

			// Insert data in person phone table

			$this->data = array(	

						'PersonID'=>$person, 

						'PhoneID '=>$ph_number,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);						



			$personphone =  $this->UniversalModel->save(TABLE_PERSON_PHONE,$this->data);



			   }



			  	}



			// Insert data in sales person table	

			 if($this->input->post('people_type') == COMPANY_ROLE_SALEPERSON){

				$this->data = array(

						'PersonID'=>$person, 

						'PaymentSettingsID '=>$paymentsettings,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

				$salesperson =  $this->UniversalModel->save(TABLE_SALESPERSON,$this->data);

             }

			



			// Insert data in insuranceadjuster table

			if($this->input->post('people_type') == COMPANY_ROLE_INSURANCEADJUSTER){

				$AdjusterData = array(

							'InsuranceCompanyID'=>$this->input->post('insurance_company'),

							'PersonID'=>$person,

							'CreatedBy'=>$UserId,

							'UpdatedBy'=>$UserId

							);

				$insuranceadjuster =  $this->UniversalModel->save(TABLE_INSURANCE_ADJUSTER,$AdjusterData);



			}

			$Person_Role = array(

						'CompanyRoleID '=>$this->input->post('people_type'),

						'PersonId'=>$person,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

			$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);

			// Save Company Activity

				$activity_type = ACTIVITY_TYPE_PERSON_ADDED;

				$activity_action = 'Added';

				$activity_object =  'Person';

				$activity_object_id =  $person;				



				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

			// end Save Company Activity

			    $this->session->set_flashdata("message", "People saved successfully!");

				redirect("people-management",'refresh');

			}

			$this->data['States'] = $this->UniversalModel->getRecords(TABLE_STATES,array());

			$this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());

			$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')));	

			$PaymentSettingsID = $CompanyData->PaymentSettingsID;

			$PaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PaymentSettingsID));	

			$this->data['PaymentSettingData'] =  $PaymentSettingData;

			$this->data['InsuranceCompanies'] = $this->UniversalModel->getRecords(TABLE_INSURANCE_COMPANY,array('DeletedBy'=>NULL));

			$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

		    $this->load->view('people/add',$this->data);

	   }

	   

	   

	   /***************************

	    * Function Name: export_people_data()

	    * Function Description: Export all data of people

	    ***************************/

	    

	    function export_people_data()

	    {

			    header("Content-Type: text/csv");

                header('Content-disposition: attachment;filename=peoplelist.csv');

				$people_data_list=$this->PeopleModel->getPeoples('','','','');

				$csvfieldheaderarray=$people_data_list[0];

				$count=count($people_data_list);				

				$output = "";

				$header=array();

				

				

				unset($csvfieldheaderarray['CommissionOnProfit'],$csvfieldheaderarray['CommissionOnGross'],$csvfieldheaderarray['ManagementFee'],$csvfieldheaderarray['OverheadCosts'],$csvfieldheaderarray['DrawOnClientPayments'],$csvfieldheaderarray['DrawOnContractAmount'],$csvfieldheaderarray['CompanyUserPersonID'],$csvfieldheaderarray['AssignedCompanyRole'],$csvfieldheaderarray['ManagerID'],$csvfieldheaderarray['EntityID'],$csvfieldheaderarray['insuranceadjusterID'],$csvfieldheaderarray['salespersonID']);

				

				foreach($csvfieldheaderarray as $headerkey=>$peoplehead)

				{

					$heading=$headerkey;

					array_push($header,$heading);

				}

				

			   $fp = fopen("php://output", "w");

			   fputcsv ($fp, $header, ",");

			   

			   foreach($people_data_list as $row){

				   

				   unset($row['CommissionOnProfit'],$row['CommissionOnGross'],$row['ManagementFee'],$row['OverheadCosts'],$row['DrawOnClientPayments'],$row['DrawOnContractAmount'],$row['CompanyUserPersonID'],$row['AssignedCompanyRole'],$row['ManagerID'],$row['EntityID'],$row['insuranceadjusterID'],$row['salespersonID']);				   

					fputcsv($fp, $row, ",");

			   }

			   

			   fclose($fp);

			    

		   

		}

		

		

	  /*****************************

	   * Function Name: Import_people()

	   * Function description: Import all data related to people

	   ******************************/

	   

	   function Import_people()

	   {  

		   if($_FILES['import_csv']['name']!='')

		   {

			     $import_file=rand(30000,99999999).$_FILES['import_csv']['name'];

			     $file_tmp_path = $_FILES['import_csv']['tmp_name'];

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

		   $this->data['import_people_list']=$import_list;		   

		   $this->load->viewblank('people/import_list',$this->data);

		     

	    }

	    

	    /**********************

	     * function Name: add_import_data

	     * Function Description: adding import list

	     **********************/

	    

	    function add_import_data()

	    { 

		

			

				   $data_listing= json_decode($this->input->post('import_data'));					   

				   $UserId = $this->session->userdata('user_id');

				   $company = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId));

							

						/******GET ENTITY ID*****/

						

						

							$this->data = array(	

										'CreatedBy'=>$UserId,

										'UpdatedBy'=>$UserId

										);

							$entity = $this->UniversalModel->save(TABLE_ENTITY,$this->data);

							

					  /***************************/

					  

							$dateofhire = date($this->config->item('sitedatedbrev'));

				  

				  foreach($data_listing as $data_list)

				  {

							

					 /*********ADD PERSON RECORD ****************/	

					 

					

						

							$personRecord = array(	

										'FirstName'=>$data_list[0],

										'LastName'=>$data_list[1],

										'Note '=>$data_list[11],						

										'DateOfHire'=> $dateofhire,

										'CompanyID'=>$company->CompanyID,

										'EmailAddress'=>$data_list[2],

										'EntityID '=>$entity,

										'CreatedBy'=>$UserId,

										'UpdatedBy'=>$UserId

										);

							   $person =  $this->UniversalModel->save(TABLE_PERSON,$personRecord);  //get person id

							   

					 /******INSERT DATA IN ADDRESS TABL********/	

					 

							$this->data = array(	

										'AddressLine1'=>$data_list[4],						

										'City '=>$data_list[6],

										'State '=>$data_list[5],

										'AddressType '=>$data_list[8],

										'Zip '=>$data_list[7],

										'CreatedBy'=>$UserId,

										'UpdatedBy'=>$UserId

										);

							$address =  $this->UniversalModel->save(TABLE_ADDRESS,$this->data);

							

					 // Insert data in person address table

							   $this->data = array(	

										'PersonID'=>$person, 

										'AddressID '=>$address,

										'CreatedBy'=>$UserId,

										'UpdatedBy'=>$UserId

										);

										

								$personaddress =  $this->UniversalModel->save(TABLE_PERSON_ADDRESS,$this->data);	

						 // Insert data in phone number table

								$phonenumber = $data_list[10];			

								$areacode = $data_list[9];				

								

								$this->data = array(	

											'CountryCode'=>getCountryCode(), 

											'AreaCode '=>$areacode,

											'Number'=>$phonenumber,

											'PhoneType'=>'Home',							

											'CreatedBy'=>$UserId,

											'UpdatedBy'=>$UserId

											);

							$ph_number =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data);

							// Insert data in person phone table

							$this->data = array(	

										'PersonID'=>$person, 

										'PhoneID '=>$ph_number,

										'CreatedBy'=>$UserId,

										'UpdatedBy'=>$UserId

										);						

							$personphone =  $this->UniversalModel->save(TABLE_PERSON_PHONE,$this->data);

							

								$Person_Role = array(

										'CompanyRoleID '=>$data_list[3],

										'PersonId'=>$person,						

										'CreatedBy'=>$UserId,

										'UpdatedBy'=>$UserId

										);

									$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);

							 // Save Company Activity

								$activity_type = ACTIVITY_TYPE_PERSON_ADDED;

								$activity_action = 'Added';

								$activity_object =  'Person';

								$activity_object_id =  $person;				

								$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

								$this->session->set_flashdata("message", "People saved successfully!");	

									

						}

				

						echo "1"; die;

							// end Save Company Activity

								

							

	 }

	function generateRandomString($length = 10) {

		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

		$charactersLength = strlen($characters);

		$randomString = '';

		for ($i = 0; $i < $length; $i++) {

			$randomString .= $characters[rand(0, $charactersLength - 1)];

		}

			return $randomString;

	}

	

	/**

	 * Function Name - createCompany()

	 * Function Description  -   Create Company 

	 */

	public function createCompany($userID = '',$profileID = ''){

					$userInfo = $this->UserModel->getUserRowByUserID($userID);

					$companyInfo = array(

						'Name'=>$userInfo['FirstName']." ".$userInfo['LastName'],

						'Owner'=>$userID,

						'CreatedBy'=>$userID,

						'UpdatedBy'=>$userID

						);				

					$PaymentSettingData = array();

					$PaymentSettingData['CommissionOnProfit']=   "0.00"; 

					$PaymentSettingData['ManagementFee']=   "0.00";

					$PaymentSettingData['OverheadCosts']=   "0.00";

					$PaymentSettingData['DrawOnClientPayments']=   "0.00";

					$PaymentSettingData['DrawOnContractAmount']=   "0.00";

					$PaymentSettingData['UpdatedBy']= $userID; 

					$PaymentSettingData['CreatedBy']= $userID;

				    $CompanyPaymentSettings  = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);		

					$companyInfo['PaymentSettingsID'] = $CompanyPaymentSettings;

					$companyID =  $this->UniversalModel->save(TABLE_COMPANY,$companyInfo);

				

					/**************** save account information************/	

					

					/* Company Preset Data Default */

					$companyPresetData = array();

					$companyPresetData['CompanyID']=   $companyID; 

					$companyPresetData['Preset']=   date('Y');					

					$companyPresetData['UpdatedBy']= $userID; 

					$companyPresetData['CreatedBy']= $userID;					

					$this->UniversalModel->save(TABLE_COMPANY_PRESET,$companyPresetData);

					/* Save Company Id and Create Person*/

					$this->createPerson($userID,$userInfo,$companyID,$profileID);

	 }

	 

	 /**

	 * Function Name - createPerson()

	 * Function Description  -   createPerson

	 */

	public function createPerson($userID,$userInfo,$companyID,$profile_id = ''){

	

				if($userID!="") {

					$entityData = array(

						'CreatedBy'=>$userID,

						'UpdatedBy'=>$userID

						);

					$personEntity =  $this->UniversalModel->save(TABLE_ENTITY,$entityData);

					

					$PersonData = array(	

						'FirstName'=>$userInfo['FirstName'], 

						'LastName '=>$userInfo['LastName'],

						//'PaymentSettingsID'=>$PaymentSettingsID,

						'CompanyID'=>$companyID,

						'EmailAddress'=>$userInfo['UserEmail'],

						'DateOfHire'=>date($this->config->item('sitedatedbrev')),

						'EntityID'=>$personEntity,

						'CreatedBy'=>$userID,

						'UpdatedBy'=>$userID

					);					

					$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);

					$phone_number = $this->input->post('phone_number');

					if($PersonID!="" && $phone_number!=""){						

						

						$this->CreatePhoneNumber($PersonID,$phone_number,$userID,$profile_id);

					}

					

						

					

					$this->createCompanyUser($companyID,$userID,$PersonID);

				}

	}

	

	

	/***************************

	 * Function Name: export_people()

     * Function Description: Get user payments listing

    **************************/

    function export_people(){

		/* error_reporting(E_ALL);

		ini_set('display_errors',1); */

		$postData  = $_GET;

			$SearchPaging = $this->paramData($postData);

			$sortField = 'person.FirstName'; 

			$sortOrder = 'asc';

			$sortOrderName = 'desc';	

			$sortOrderEmailAddress = 'asc';

			$sortOrderAddress = 'asc';		

			$sortOrderType = 'asc';		

			$sortOrderSalesManager = 'asc';		

			$sortOrderCity = 'asc';	

			$sortOrderState = 'asc';

			$sortOrderZip = 'asc';	

			$sortOrderNumber = 'asc';

			$sortOrderNotes = 'asc';

			$showCursorName = '';

			$showCursorEmailAddress = '';

			$showCursorType = '';

			$showCursorSalesManager = '';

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

					$sortField = 'CONCAT( person.FirstName,person.LastName )';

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

					$sortField = 'person.EmailAddress';

					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderEmailAddress = 'desc';

								$showCursorEmailAddress = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderEmailAddress = 'asc';

								$showCursorEmailAddress = 'on';

						}

				}

				elseif($postData['sortfield'] == 'typed' ) {					

					$sortField = 'company_role.Name';

					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderType = 'desc';

								$showCursorType = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderType = 'asc';

								$showCursorType = 'on';

						}

				}

				elseif($postData['sortfield'] == 'sales_manager' ) {					

					$sortField = 'CONCAT( manager_person.FirstName, manager_person.LastName ) ';

					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderSalesManager = 'desc';

								$showCursorSalesManager = 'on';

						}else {

								$sortOrder = 'desc';

								$sortOrderSalesManager = 'asc';

								$showCursorSalesManager = 'on';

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

						$sortField = 'person.Note';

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

					$sortField = 'person.FirstName';

				}

		}

		$orderBy = array($sortField,$sortOrder);

		$filterText = '';

		$textSep = '';

		/* if(isset($_GET["SSstart_date"]) && isset($_GET["SSend_date"])){

		$filterText .= $_GET["SSstart_date"].' to '.$_GET["SSend_date"];

		$textSep = ' / ';

		} */

		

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

				"Name" => $RecExp["FirstName"].' '.$RecExp["LastName"],

				"Email Address" => $RecExp['EmailAddress'],

				"Type" => $RecExp['company_role'],

				"Phone #" => $RecExp["AreaCode"].' '.$RecExp["Number"],

				"Note" => $RecExp["Note"],

				"Sales Manager" => $managerArr[$RecExp["ManagerID"]],

				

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

			@Method: people.php(controller)

			@Params: filename

			@Creation Date: 10/19/2018

			@Description: change to people.csv

		*/

        header('Content-disposition:attachment;filename=people.csv');

		header("Content-Type: application/octet-stream");		

		header("Content-Transfer-Encoding: binary");

		

	    foreach($headerlines as $headkey=>$headerline){

			array_push($header, $headkey);

	    }

		

		

		

	    $fp = fopen("php://output", "w");

		fputcsv ($fp, array($CompanyData->Name), ",");

		fputcsv ($fp, array("People Report - ".$filterText), ",");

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

	 * Function Name - createCompanyUser()

	 * Function Description  -   create Company User

	 */

	

	function createCompanyUser($companyID,$userID,$PersonID){	

	

		if($companyID!="" && $userID!="" && $PersonID!="" ) {

				$CompanyUserUpdateData = array(

						'CompanyID'=>$companyID,

						'PersonID'=>$PersonID,

						'UserID'=>$userID,

						'CreatedBy'=>$userID,

						'UpdatedBy'=>$userID

						);

				$this->UniversalModel->save(TABLE_COMPANY_USER,$CompanyUserUpdateData);

				

		}	

	}

	

	/**

	 * Function Name - CreatePhoneNumber()

	 * Function Description  -   create Phone Number

	 */

	function CreatePhoneNumber($PersonID = '', $phone_number = '',$userID = '',$profile_id = ''){

				if($PersonID!="" && $phone_number!="" &&  $userID!="" &&  $profile_id!=""){		

						$phone_number_replace = str_replace("(","",$phone_number);

						$phone_number_explode = explode(")-",$phone_number_replace);

						$areaCode = '';

						$phoneNumber = '';

						if($phone_number_explode[0]!=""){

							$areaCode = $phone_number_explode[0];

						}

						if($phone_number_explode[1]!=""){						

							$phoneNumber = $phone_number_explode[1];

						}

						$phone_number_id = '';

						if($PersonID!="" && $areaCode!="" && $phoneNumber!="" && $userID!="") {

							$phone_number_data = array(	

									'CountryCode'=>getCountryCode(), 

									'AreaCode '=>$areaCode,

									'Number'=>$phoneNumber,

									'PhoneType '=>'Office',									

									'CreatedBy'=>$userID,

									'UpdatedBy'=>$userID

									);

							$phone_number_id =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$phone_number_data);

						}

						if($PersonID!="" && $phone_number_id!="" && $userID!="") {

							$personPhoneData = array(	

								'PersonID'=>$PersonID, 

								'PhoneID '=>$phone_number_id,

								'CreatedBy'=>$userID,

								'UpdatedBy'=>$userID

								);

							$personphone =  $this->UniversalModel->save(TABLE_PERSON_PHONE,$personPhoneData);

						}

						

						if($phone_number_id!="" && $profile_id!="") {

							$data['PrimaryPhone'] = $phone_number_id;		

							$this->UniversalModel->save(TABLE_PROFILE,$data,'ID',$profile_id);

						}

						

				}		

	

	}

	/**

	 * Function Name - resendKeyEmail()

	 * Function Description  -   resendKeyEmail

	 */

	function resendKeyEmail($personID = ''){

	//echo date('m-d-Y H:i:s'); die();

		$personInfomation =  $this->UniversalModel->getRecord(TABLE_PERSON,array('ID' => $personID));

		

		$person_name = $personInfomation->FirstName;

		$keys_infomation =  $this->UniversalModel->getRecord(TABLE_COMPANY_KEY,array('PersonID' => $personID));

		

		

		$companies_keys_infomation =  $this->UniversalModel->getRecords(TABLE_COMPANY_KEY,array('KeySecret' => $keys_infomation->KeySecret));

		

		//pr($companies_keys_infomation);

		foreach($companies_keys_infomation as $key){

			

			$company_key_data = array('CreatedAt'=>date($this->config->item('sitedatedbtimerev')) );

			$this->UniversalModel->save(TABLE_COMPANY_KEY,$company_key_data,'ID',$key['ID']);

			

		}

	
			/*
			$Logo = base_url()."themes/default/assets/images/logo1.png";
			$email_text='
			<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
			<tr>
			<td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>'.'Hello '.ucfirst($person_name).' ,<br><br>You have been invited to join JobCapper as a user.  Please click the link below to proceed. <br><br><a href=" '.site_url().'set-password?user='.$keys_infomation->KeySecret.'" target="_blank">'.site_url().'set-password?user='.$keys_infomation->KeySecret.'</a><br/><br> If you have received this email in error, please ignore the email.

			<br/><br><br/><br>
			<b>Thanks</b><br/><b>Job Capper</b><br/></td>
			</tr>
			</table>'; 	
            */

			$email_text='
			<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
			<tr><td style="font-family:Arial; font-size:13px; color: #787189">'.'Hello '.ucfirst($this->input->post('first_name')).' ,<br><br>You have been invited to join JobCapper as a user.  Please click the link below to proceed. <br><br><a href="'.site_url().'set-password?user='.$keys_infomation->KeySecret.'&amp;giveakey=true target="_blank">'.site_url().'set-password?user='.$keysecret.'&amp;giveakey=true</a><br/><br> If you have received this email in error, please ignore the email.
			<br/><br><br/><br>
			<b>Thanks</b><br/><b>Job Capper</b><br/></td>
			</tr>
			</table>'; 					

					$config = smtp_mail_config();

					$this->load->library('email',$config);

					$this->email->set_newline("\r\n");

					$this->email->initialize($config);

					$this->email->from(SITE_FROM_EMAIL, SITE_NAME);

					$this->email->to($personInfomation->EmailAddress); 

					$this->email->set_mailtype("html");

					$this->email->subject('Set The Password');

					$this->email->message($email_text);	

					$this->email->send();

					$this->session->set_flashdata('message_success','Resend Email.');

					

					

					

					redirect("people-management",'refresh');

	

	

	}

	/**

	 * Function Name - deleteCompanyKey()

	 * Function Description  -   delete company key by perosn id

	 */

	function deleteCompanyKey($personID = ''){

	

			$deletePersonConditions = array('PersonID'=>$personID );

			$this->UniversalModel->deleteRecord(TABLE_COMPANY_KEY,$deletePersonConditions);

		    $this->session->set_flashdata('message_success','Deleted Successfully.');

		   redirect("people-management",'refresh');

	}
   
   	/**

	 * Function Name - changeKeyAccess()

	 * Function Description  -   enable or disable company key access by perosn id

	 */
	function changeKeyAccess($keyId=''){

		 $companykey = $this->UniversalModel->getRecord(TABLE_COMPANY_KEY,array('ID'=>$keyId));
         $keydata = array();
         
         if($companykey->Access == 1){

            $keydata['Access'] = 0;

         }else{
         	
            $keydata['Access'] = 1;
        }
         $this->UniversalModel->save(TABLE_COMPANY_KEY,$keydata,'ID',$keyId);


          redirect("pricing",'refresh');
	}
   /*
	 @Added by ahan kumar
	 @Added on 21-08-2019
	*/
	 function save_company_role_permission(){

        $this->load->model('PermissionModel','PermissionModel');
       	$user_id = $this->session->userdata('user_id');  
        $companyID = $this->session->userdata('CompanyID');
       	$company_role = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());	
        //set company roles wise permission   
		foreach($company_role as $crole){

		  $system_permisssion  = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE_PERMISSION , array('CompanyRoleID' => $crole['ID'], 'CompanyID' => 1 ));

		  foreach($system_permisssion as $permission){

		  	if(isset($permission['Permission']) && $permission['Permission']!=""){

             $permission_role = $this->PermissionModel->company_role_permisssion_detail($crole['ID'], $permission['Permission'],$companyID);

			if(isset($permission_role['ID']) && $permission_role['ID']!=""){

				$update_permisson_role_data = array();
				$update_permisson_role_data['Access'] = 1;
				$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

			}else{
				$insert_permisson_role_data = array();
				$insert_permisson_role_data['CompanyID'] = $companyID;
				$insert_permisson_role_data['CreatedBy'] = $user_id;
				$insert_permisson_role_data['UpdatedBy'] = $user_id;
				$insert_permisson_role_data['Permission'] = $permission['Permission'];
				$insert_permisson_role_data['CompanyRoleID'] = $crole['ID'];
				$insert_permisson_role_data['Access'] = 1;
				$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$insert_permisson_role_data);
			}
		   }
		  }
	   }		
		return true;
	 }
  }

/* End of file People.php */

/* Location: ./application/controllers/People.php */

