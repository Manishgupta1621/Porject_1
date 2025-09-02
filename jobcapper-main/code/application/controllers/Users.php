<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Users extends MY_Controller {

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

				$this->load->model('UserModel','UserModel');

				$this->load->model('PeopleModel','PeopleModel');

				$this->load->model('VendorModel','VendorModel');

				$this->load->model('ClientModel','ClientModel');

				$this->load->helper('general');

				do_magic();

				if(check_privileges('users-page')==false){

					redirect("dashboard/nopermisson");

				}

			}

	/**

	 * Function Name - index()

	 * Function Description  -   Show All Users Details(Search and Sort)

	 */

	public function index(){
		
		$user_role = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array());	

		$postData  = $_GET;

		$SearchPaging = $this->paramData($postData);

		$sortField = 'user.Username'; 

		$sortOrder = 'asc';

		$showCursor = '';

		$sortOrderUserName = 'desc';

		$sortOrderCompany = 'asc';

		$sortOrderType = 'asc';

		$sortOrderDate = 'asc';

		$showCursorUserName = '';

		$showCursorCompany = '';

		$showCursorType = '';

		$showCursorDate = '';

			if(isset($postData['sortorder']) && $postData['sortorder']!="") {

					$sortOrder = $postData['sortorder'];

			}

			if(isset($postData['sortfield']) && $postData['sortfield']!="") {	

				if($postData['sortfield'] == 'username' ) {					

						$sortField = 'user.Username';

					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			$sortOrder = 'asc';

								$sortOrderUserName = 'desc';

								$showCursorUserName = 'on';

						}else {							

								$sortOrder = 'desc';

								$sortOrderUserName = 'asc';	

								$showCursorUserName = 'on';

						}

				}elseif($postData['sortfield'] == 'type' ) {					

						$sortField = 'user.UserRoleID';

						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			

								$sortOrder = 'asc';

								$sortOrderType = 'desc';

								$showCursorType = 'on';

						}else {							

								$sortOrder = 'desc';

								$sortOrderType = 'asc';	

								$showCursorType = 'on';

						}

				}elseif($postData['sortfield'] == 'company' ) {					

						$sortField = 'user.Username';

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

						$sortField = 'user.CreatedAt';

					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderDate = 'desc';

								$showCursorDate = 'on';

						}else {	

								$sortOrder = 'desc';

								$sortOrderDate = 'asc';

								$showCursorDate = 'on';

						}

				}else {

					$sortField = 'user.ID';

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

        }else{

           $pagelimit = DEFAULT_PAGINATION_LIMIT;

        }

		if($this->session->userdata('pagelimit')){			

			$pagelimit = $this->session->userdata('pagelimit');

		}

		$orderBy = array($sortField,$sortOrder);

		$this->load->library('pagination');  

		$config['per_page']= $pagelimit;

		$config['uri_segment'] = 3;

		$config['next_link'] = 'Next';

		$config['prev_link'] = 'Prev';

		$this->data['page'] = $offset;

		$config['page_query_string'] = TRUE;

		$GetRequestData   = $_REQUEST;		

		$config['base_url']= base_url().'/administration/user-management'.$SearchPaging; 

		$this->data['SearchPaging'] = $SearchPaging;

		$userRecords = $this->UserModel->getUsers($offset,$config['per_page'],$orderBy ,$_GET);

		$config['total_rows'] = count($this->UserModel->getUsers('','','',$_GET));

		$this->pagination->initialize($config);

		$this->data['paginglinks'] = $this->pagination->create_links();

		$this->data['user_role'] = $user_role;

		$this->data['userRecords'] = $userRecords;

		$this->data['sortOrderUserName'] = $sortOrderUserName;

		$this->data['sortOrderCompany'] = $sortOrderCompany;

		$this->data['sortOrderType'] = $sortOrderType;

		$this->data['sortOrderDate'] = $sortOrderDate;

		$this->data['title'] = " User Management";

		$this->data['showCursorUserName'] = $showCursorUserName;

		$this->data['showCursorCompany'] = $showCursorCompany;

		$this->data['showCursorType'] = $showCursorType;	

		$this->data['showCursorDate'] = $showCursorDate;

		// Display Pagination Records

		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);		

		$this->data['paging_result_start'] = $paging['paging_result_start'];

		$this->data['paging_result_end'] = $paging['paging_result_end'];

		$this->data['paging_result_total'] = $paging['paging_result_total'];

		$this->load->view('users/index',$this->data);

	}

	 /**

	 * Function Name - add()

	 * Function Description  -   Add User Details

	 */

	public function add(){
		$user_role = $this->session->userdata('UserRoleID');

		
		$UserId = $this->session->userdata('user_id');
		$this->load->model('CardModel','Card');

		
		$total = $this->getSubscriptionRecord($UserId);
		
		if (!($this->session->userdata('UserRoleID') == USER_ROLE_FREE_PROFESSIONAL && 	$total < TOTALFREE_RECORDS &&  userSubscriptionIsValid($UserId) > 0)) {
    
			$getAvailableKeys = $this->Card->getAvailableKeys($UserId);
			$companyKeyID = $getAvailableKeys['ID'] ?? null; // Avoid undefined index error

			if (empty($companyKeyID)) {
				$this->session->set_flashdata('message', 'You do not have enough keys. Please go to <a href="https://jobcapper.com/pricing">https://jobcapper.com/pricing</a> to add keys');
				redirect("pricing");
			}
		}


		if(check_privileges('add-user')==false) {	 		

		    redirect("dashboard/nopermisson");			

		}

				

			

	    if($this->input->get('giveakey')==true){

                   
			//check give a key form required filed validation.

			$this->form_validation->set_rules("first_name", "First Name", "trim|required|max_length[100]");

			$this->form_validation->set_rules("last_name", "Last Name", "trim|required|max_length[100]");

			$this->form_validation->set_rules("useremail", "Email Address", "trim|required|valid_email|max_length[100]");

			$this->form_validation->set_rules("CompanyID[]", "Company ", "trim|callback_check_company_selection");

			$this->form_validation->set_rules("CompanyRoleID", "CompanyRoleID", "required|callback_check_default");


		}else{

			//check add user form required filed validation.

			$this->form_validation->set_rules("first_name", "First Name", "trim|required|max_length[100]");

			$this->form_validation->set_rules("last_name", "Last Name", "trim|required|max_length[100]");

			$this->form_validation->set_rules("username", "User Name", "trim|required|custom_is_unique[user.username]|max_length[100]");

			$this->form_validation->set_rules("useremail", "Email Address", "trim|required|custom_is_unique[user.UserEmail]|max_length[100]");

			//$this->form_validation->set_rules("username", "User Name", "trim|required|max_length[100]");

			//$this->form_validation->set_rules("useremail", "Email Address", "trim|required|max_length[100]");

			$this->form_validation->set_rules('password', 'password','required|trim|min_length[5]');	

			//$this->form_validation->set_rules('confirm_password', 'password confirmation', 'required|trim');

			$this->form_validation->set_rules("CompanyID", "Company", "required|is_natural");

			$this->form_validation->set_rules("user_role_id", "User Type", "trim|max_length[100]");



		}



		if($this->form_validation->run() == false){



			    

		}else{



        if($this->input->get('giveakey')==true){

	           $userdata = $this->UserModel->getUserDataByEmailID($this->input->post('useremail'));
	           $userkey = $this->UserModel->getComppanyKeyByUserID( $this->input->post('CompanyID') , $userdata->ID);

		        if(!empty($userkey) ){

		               $this->session->set_flashdata('message','User has already key of the selected company!');
				       redirect('administration/add-user?giveakey=true', 'refresh');

		         }

        if($userdata->UserEmail == $this->input->post('useremail') || $userdata->Username == $this->input->post('useremail') ){

			  //for already exist user we skip  user table data insertion 

        	  $alreadyexist = true;
              $User = $userdata->ID;
            // Save Entity for Person

				$entityData = array(
				'CreatedBy'=>$UserId,
				'UpdatedBy'=>$UserId

			 );

			 $personEntity =  $this->UniversalModel->save(TABLE_ENTITY,$entityData);

             // Save Payment Settings ID For User

				//End

			// Save  Person Date

          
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

				$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);

				$profileData = array(	
				'FirstName'=>$this->input->post('first_name'), 
				'LastName'=>$this->input->post('last_name'),					
				'UserID'=>$User
				);



				$profile = $this->UniversalModel->save(TABLE_PROFILE,$profileData);

				$this->add_person_role($PersonID);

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

				// end Save Company Activity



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



				$Person_Role = array(

				'CompanyRoleID '=> $this->input->post('CompanyRoleID'),

				'PersonId'=>$PersonID,

				'CreatedBy'=>$User,

				'UpdatedBy'=>$User

				);

				$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);
				//$this->keyapprove($companyKeyID);
				}
         


			 //end foreach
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
                }
           
					/*
					@save company default company roles.
					*/
					$this->save_company_role_permission();

					$email_text='
					<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
					<tr><td style="font-family:Arial; font-size:13px; color: #787189">'.'Hello '.ucfirst($this->input->post('first_name')).' ,<br><br>You have been invited to join JobCapper as a user.  Please click the link below to proceed. <br><br><a href="'.site_url('/login').'" target="_blank">Login here</a><br/><br> If you have received this email in error, please ignore the email.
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
					$this->session->set_flashdata("message", "User saved successfully!");
					redirect("administration/user-management",'refresh');



         }else{

	       	 //for new user.
             // Save Entity for Person

				$entityData = array(
				'CreatedBy'=>$UserId,
				'UpdatedBy'=>$UserId
			 );

			 $personEntity =  $this->UniversalModel->save(TABLE_ENTITY,$entityData);

             // Save Payment Settings ID For User

             $keysecret =  $this->generateRandomString(20);

			 foreach ($this->input->post('CompanyID') as  $CompanyID){

                // Save  Person Date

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

				$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);
				$this->add_person_role($PersonID);



				// Save Company Activity

				$activity_type = ACTIVITY_TYPE_PERSON_ADDED;
				$activity_action = 'Added';
				$activity_object =  'Person';

				$activity_object_id =  $PersonID;

				$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

                

                //Assign COmpany Key

				$getCompanyUserInfo = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId,'CompanyID'=>$CompanyID,'DeletedBy'=>NULL));

				$companyuserID = $getCompanyUserInfo->ID;

                //get company owner id

				$companyOwnerArr = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$CompanyID));

				$companyOwner = $companyOwnerArr->Owner;



				$companyKeyData = array();

				

				$companyKeyData['IssuedBy'] = $companyuserID;					

				$companyKeyData['CompanyID'] = $CompanyID;

				$companyKeyData['CompanyPersonRole'] = $this->input->post('CompanyRoleID');

				//$companyKeyData['IssuedTo'] = $User;

				$companyKeyData['PersonID'] = $PersonID;

				$companyKeyData['KeySecret'] = $keysecret;					

                $companyKeyData['KeyOwner'] = $companyOwner;

				



				$companyKeyData['Status'] = KEY_STATUS_APPROVE;

				$this->UniversalModel->save(TABLE_COMPANY_KEY, $companyKeyData);





				    

			    $Person_Role = array(

						'CompanyRoleID '=> $this->input->post('CompanyRoleID'),

						'PersonId'=>$PersonID,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

					);

			  $this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);



				//$this->keyapprove($companyKeyID);

				

                	

             }//end foreach

		/*	 $Logo = base_url()."themes/default/assets/images/logo1.png";
print_r($Logo); die();*/
					$email_text='
						<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
							  <tr><td style="font-family:Arial; font-size:13px; color: #787189">'.'Hello '.ucfirst($this->input->post('first_name')).' ,<br><br>You have been invited to join JobCapper as a user.  Please click the link below to proceed. <br><br><a href="'.site_url().'set-password?user='.$keysecret.'&amp;giveakey=true target="_blank">Click here</a><br/><br> If you have received this email in error, please ignore the email.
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

			/*
                 @save company default company roles.
             */
			   	$this->save_company_role_permission();	

        	    $this->session->set_flashdata("message", "User saved successfully!");

				redirect("administration/user-management",'refresh');





	       	// echo "Email is not exit."; exit;

         }

         

         }else{

				// Save  User

				 $UserData = array(	

					'Username'=>$this->input->post('username'), 
					
					'Password'=>md5($this->input->post('password')),

					'UserEmail'=>$this->input->post('useremail'),						

					'UserRoleID'=>$this->input->post('user_role_id'),

					'Status'=>USER_STATUS_APPROVE,

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId

					);

				  $User =  $this->UniversalModel->save(TABLE_USER,$UserData);

         	  





			// Save Entity for Person

				$entityData = array(

				'CreatedBy'=>$UserId,

				'UpdatedBy'=>$UserId

			 );

			$personEntity =  $this->UniversalModel->save(TABLE_ENTITY,$entityData);

            

      



				// Save Payment Settings ID For User

				//End

				// Save  Person Date

			$PersonData = array(	

					'FirstName'=>$this->input->post('first_name'), 

					'LastName'=>$this->input->post('last_name'),

					//'PaymentSettingsID'=>$PaymentSettingsID,

					'CompanyID'=>$this->input->post('CompanyID'),

					'EmailAddress'=>$this->input->post('useremail'),

					'DateOfHire'=>date($this->config->item('sitedatedbrev')),

					'EntityID'=>$personEntity,

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId

			);

				$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);

				$profileData = array(	

					'FirstName'=>$this->input->post('first_name'), 

					'LastName'=>$this->input->post('last_name'),					

					'UserID'=>$User

				);



				$profile = $this->UniversalModel->save(TABLE_PROFILE,$profileData);

				//add new company

				// Insert data in phone number table

				$phonenumber = $this->input->post('phonenumber_new');

				$phonetype = $this->input->post('phonetype_new');

				$areacode = $this->input->post('areacode_new');



				if(!empty($phonenumber)){

				foreach($phonenumber as $key => $phone){

				$this->data = array(	

					'CountryCode'=>getCountryCode(), 

					'AreaCode'=>$areacode[$key],

					'Number'=>$phone,

					'PhoneType'=>$phonetype[$key],

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId

				);

				$ph_number =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data);

				// Insert data in person phone table

				$this->data = array(	

					'PersonID'=>$PersonID, 

					'PhoneID'=>$ph_number,

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId

				);						

				$personphone =  $this->UniversalModel->save(TABLE_PERSON_PHONE,$this->data);

				  }

				}





				$this->add_person_role($PersonID);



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

				// end Save Company Activity



				// Assign COmpany Key

				$getCompanyUserInfo = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$UserId,'CompanyID'=>$this->input->post('CompanyID'),'DeletedBy'=>NULL));

				$companyuserID = $getCompanyUserInfo->ID;	

				$companyKeyData = array();

				$companyKeyData['IssuedBy'] = $companyuserID;					

				$companyKeyData['CompanyID'] = $this->input->post('CompanyID');

				$companyKeyData['CompanyPersonRole'] = $this->input->post('CompanyRoleID');

				$companyKeyData['IssuedTo'] = $User;

				$companyKeyData['PersonID'] = $PersonID;

				$companyKeyData['KeySecret'] = $this->generateRandomString(20);					

				$getAvailableKeys = $this->Card->getAvailableKeys($UserId);

				$companyKeyID =  $getAvailableKeys['ID']; 



				if($companyKeyID!="") {

				   $companyKeyData['Status'] = KEY_STATUS_APPROVE;

				   $this->UniversalModel->save(TABLE_COMPANY_KEY,$companyKeyData,'ID',$companyKeyID);

				//$this->keyapprove($companyKeyID);

				}



				// Create Company For User

				$this->createCompany($User,$profile);



				$this->session->set_flashdata("message", "User saved successfully!");

				redirect("administration/user-management",'refresh');



				}

              }//end else



				$user_role = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array());

				$companyList = $this->UserModel->getCompanies();

				$CompanyRoleList = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

				$this->data['CompanyRoleList'] = $CompanyRoleList;

				$this->data['companyList'] = $companyList;

				$this->data['user_role'] = $user_role;

               	$this->data['PhoneTypes'] = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());

				//load give a key form view	

				if($this->input->get('giveakey')==true)	{



					 $this->load->view('users/giveakey',$this->data);



				}else{

                

                   $this->load->view('users/add',$this->data);

				}		

				

		}





		 /**

		 * Function Name - edit()

		 * Function Description  -   Update User Details

		 */

       public function edit($id=''){ 

			if(check_privileges('edit-user')==false) {			

				redirect("dashboard/nopermisson");			

			}

				$CompanyRoleList = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

				$UserId = $this->session->userdata('user_id');

				$this->data['UserDetail'] = $this->UserModel->getUserDetail($id);	

				$getCompanyUser = $this->UserModel->getCompanyUser($id,$this->session->userdata('CompanyID'));				

				$personInfoCompany = $this->UserModel->getUserPersonInfoByUserID($id,$this->session->userdata('CompanyID'));

				

				//$person_id = $this->data['UserDetail'][0]['PersonID'];

				$person_id = $personInfoCompany['PersonID'];

				$get_person_role = $this->PeopleModel->getPersonRole($person_id);

				//pr($get_person_role);die;

				$this->data['get_person_role'] = $get_person_role;

				$this->data['getCompanyUser'] = $getCompanyUser;

				//$this->form_validation->set_rules('username', 'User Name', 'required|trim|edit_unique[user.Username.'.$id.']');

				//$this->form_validation->set_rules('useremail', 'Email Address', 'required|trim|edit_unique[user.UserEmail.'.$id.']');

				$this->form_validation->set_rules('username', 'User Name', 'required|trim|callback_edit_unique['.$id.']');
				$this->form_validation->set_rules('useremail', 'Email Address', 'required|trim|valid_email|callback_edit_unique['.$id.']');

				$this->form_validation->set_rules("category_id", "Category ", "trim|max_length[100]");

				$this->form_validation->set_rules("company", "Address2", "trim|max_length[100]");

				$this->form_validation->set_rules("user_role_id", "User Type", "trim|max_length[100]");

				if ($this->form_validation->run() == FALSE) {

				}else{

					$PersonID = $this->input->post('PersonID');

					$UserId = $this->session->userdata('user_id');

					if($PersonID!="") {	

						// Save  Person Data

							$PersonData = array(

								'FirstName'=>$this->input->post('first_name'),

								'LastName '=>$this->input->post('last_name'),

								'CompanyID'=>$this->input->post('company'),

								'EmailAddress'=>$this->input->post('useremail'),

								'UpdatedBy'=>$UserId

								);

							 $this->UniversalModel->save(TABLE_PERSON,$PersonData,'ID',$PersonID);

					}else {

						if($this->input->post('company_role')) {						

							$entityData = array(										

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId

								);

							$personEntity =  $this->UniversalModel->save(TABLE_ENTITY,$entityData);

							// Save  Person Date

							$PersonData = array(	

								'FirstName'=>$this->input->post('first_name'),

								'LastName '=>$this->input->post('last_name'),

								'CompanyID'=>$this->input->post('company'),

								'EmailAddress'=>$this->input->post('useremail'),

								'DateOfHire'=>date($this->config->item('sitedatedbrev')),

								'EntityID'=>$personEntity,

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId

								);

							$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);							

							// Save Person Role	for multiple roles
							foreach($this->input->post('company_role') as $role_id){

								$PersonRole = array(	
	
									'PersonID'=>$PersonID, 						
	
									'CompanyRoleID'=>$role_id,
	
									'CreatedBy'=>$UserId,
	
									'UpdatedBy'=>$UserId
	
									);
	
								$PersonRole =  $this->UniversalModel->save(TABLE_PERSON_ROLE,$PersonRole);						
							}						


						}



					}

					

					$userInfo = array(	

						'Username'=>$this->input->post('username'),

						'UserEmail'=>$this->input->post('useremail'),

						'UpdatedBy'=>$UserId

						);

						

					if($this->input->post('user_role_id')!=''){

					

					$userInfo["UserRoleID"]=$this->input->post('user_role_id');

					}	

						

						

					$userUpdate =  $this->UniversalModel->save(TABLE_USER,$userInfo,'ID',$id);

					if(isset($getCompanyUser) && $getCompanyUser[0]['UserID']!=""){	

						$CompanyuserInfo = array(	

											'CompanyID'=>$this->input->post('company'),

											'UpdatedBy'=>$UserId

											);

						if($PersonID!="") {

							$CompanyuserInfo['PersonID'] = $PersonID;



						}						

					$userUpdate =  $this->UniversalModel->save(TABLE_COMPANY_USER,$CompanyuserInfo,array('UserID'=>$id,'CompanyID'=>$this->input->post('company')),$id);

						/*$where = array('UserID'=>$id,'CompanyID'=>$this->input->post('company'));

						$this->db->where($where, $id);

						$result = $this->db->update(TABLE_COMPANY_USER, $CompanyuserInfo);	*/

						//echo $this->db->last_query();die;



					}else{						

						$CompanyUser = array(	

						'CompanyID'=>$this->input->post('company'), 

						'UserID '=>$id,											

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

						if($PersonID!="") {

							$CompanyUser['PersonID'] = $PersonID;

						}	

							$Companyuser =  $this->UniversalModel->save(TABLE_COMPANY_USER,$CompanyUser);						

					}

				// Check Profile 

					$checkProfile = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$id));

					$profileData = array(

								'FirstName'=>$this->input->post('first_name'),

								'LastName '=>$this->input->post('last_name')

								);

					if(isset($checkProfile->ID)){

						$profileData = array(	

								'FirstName'=>$this->input->post('first_name'),

								'LastName '=>$this->input->post('last_name')

								);



						$Profile =  $this->UniversalModel->save(TABLE_PROFILE,$profileData,'ID',$checkProfile->ID);

					}else {

						$profileData['UserID'] = $id;

						$Profile =  $this->UniversalModel->save(TABLE_PROFILE,$profileData);

					}

					

					// Update Person Role

					$people_default_role = array();

					foreach($CompanyRoleList as $role){

						$people_default_role[] = $role['ID'];

					}					

					$PersonRoleDelete = array();

					foreach($people_default_role as $people){

						if (!in_array($people, $this->input->post('company_role'))) {

							$PersonRoleDelete[] = $people;

						}

					}

					

					$this->update_person_role($PersonID,$PersonRoleDelete);

			 // End Person Role

				 // Save Company Activity

					$activity_type = ACTIVITY_TYPE_PERSON_EDITED;

					$activity_action = 'Updated';

					$activity_object =  'Person';

					$activity_object_id =  $PersonID;				

					$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

					$activity_type = ACTIVITY_TYPE_USER_ADDED;

					$activity_action = 'Updated';

					$activity_object =  'User';

					$activity_object_id =  $id;

					$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);

					// end Save Company Activity

					$this->session->set_flashdata('message','User updated successfully'); 

					redirect('administration/user-management', 'refresh');

				}

				$user_role = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array());$companyList = $this->UserModel->getCompanies();

				$this->data['companyList'] = $companyList;

				$this->data['user_role'] = $user_role;

				$this->data['title'] = ' Edit User';	

				$CompanyID = $this->session->userdata('CompanyID');

				$this->load->model('CompanyModel','CompanyModel');

				$PaymentSettingData = $this->CompanyModel->getCompanyPaymentSettinInfo($CompanyID);		

				$this->data['PeoplePaymentSettingData'] =  $PaymentSettingData;		

				$this->data['CompanyRoleList'] = $CompanyRoleList;

				// pr($this->data['CompanyRoleList']); die;

				$this->load->view('users/edit',$this->data);



	 }

	/**

	* Function Name - User delete()

	* Function Description - Delete user details

	*/

	public function delete($user_id = '') {

			if(check_privileges('delete-user')==false) {			

				redirect("dashboard/nopermisson");			

			}

		$UserId = $this->session->userdata('user_id');

		/* if($this->session->userdata('UserRoleID')== USER_ROLE_ADMINISTRATOR){

			$where = array('KeyOwner'=>$user_id);
			$this->db->where($where);
			$res = $this->db->delete(TABLE_COMPANY_KEY);

			$where = array('UserID'=>$user_id);

			$this->db->where($where);

			$res = $this->db->delete(TABLE_USER);

		}else{}	 */

		

			if($user_id ) { 

				$UserId = $this->session->userdata('user_id');

				$UpdateUserData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

				$UpdateUserData['DeletedBy']= $UserId;

				$this->UniversalModel->save(TABLE_COMPANY_USER,$UpdateUserData,"UserID",$user_id);

				$this->UniversalModel->save(TABLE_USER,$UpdateUserData,"ID",$user_id);

				$this->session->set_flashdata('message','User deleted successfully');

				redirect('administration/user-management', 'refresh');

			}else {

				$this->session->set_flashdata('message','User not exist!');

				redirect('administration/user-management', 'refresh');

			}

				

			

	 }



	 /**

	* Function Name - resetpassword()

	* Function Description - Change Password of user

	*/	

	public function resetpassword($user_id = ''){

		$this->data['UserDetail'] = $this->UserModel->getUserDetail($user_id);

			$this->form_validation->set_rules('password', 'password','required|trim|min_length[5]|matches[confirm_password]');

			$this->form_validation->set_rules('confirm_password', 'password confirmation', 'required|trim');

			if ($this->form_validation->run() == FALSE){					

			}else{ 

				$userInfo = array(	

						'Password'=>md5($this->input->post('password')),

						'UpdatedBy'=>$UserId

						);

					$userUpdate =  $this->UniversalModel->save(TABLE_USER,$userInfo,'ID',$user_id);

					$this->session->set_flashdata('message','Password Updated successfully');

					redirect('administration/edit-user/'.$user_id, 'refresh');

			}

		$this->data['title'] = ' Reset password';		

		$this->load->view('users/resetpassword',$this->data);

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

	* Function Description  -   Show User Name accroding request

	*/

	public function autocomplete(){		

		if($this->input->post('username')){

			$searchData = array();

			$data = array();

			$searchData['name'] = $this->input->post('username');	

			$userRecords = $this->UserModel->searchUser($searchData,0,AUTO_COMPLETE_MAX);	

			$i = 0;

			foreach($userRecords as $record){				

				$data[$i]['Username'] = htmlspecialchars_decode($record['Username']);

				$i++;				

			}			

			echo json_encode($data);

		}

	}

	

	/**

	* Function Name - add_person_role()

	* Function Description  -   add person role

	*/

	public function add_person_role($person_id = ''){

		$UserId = $this->session->userdata('user_id');

		if($this->input->post('company_role') && is_array($this->input->post('company_role')) && count($this->input->post('company_role'))>0){

				foreach($this->input->post('company_role') as $people_type_value){

					

					 if($people_type_value!="" && $people_type_value!="0"){

						 

						 $CommissionOnProfit    =   str_replace("%",'',trim($_POST['CommissionOnProfit'][$people_type_value]));

						 $CommissionOnGross    =   str_replace("%",'',trim($_POST['CommissionOnGross'][$people_type_value]));

						 $ManagementFee    =   str_replace("%",'',trim($_POST['ManagementFee'][$people_type_value]));

						 $DrawOnClientPayments    =   str_replace("%",'',trim($_POST['DrawOnClientPayments'][$people_type_value]));

						 $DrawOnContractAmount    =   str_replace("%",'',trim($_POST['DrawOnContractAmount'][$people_type_value]));

						 

						 $OverheadCosts    =   str_replace("%",'',trim($_POST['OverheadCosts'][$people_type_value]));

						 //$OverheadCosts    =   str_replace("%",'',trim($OverheadCosts[$people_type_value]));				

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

						$ManagementFee = '0.00';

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

						// Insert data in insurance adjustor table	

				if($people_type_value == COMPANY_ROLE_INSURANCEADJUSTER){

					$AdjusterData = array(

							'InsuranceCompanyID'=>$this->input->post('insurance_company'),

							'PersonID'=>$person_id,

							'CreatedBy'=>$UserId,

							'UpdatedBy'=>$UserId

							);

					$insuranceadjuster =  $this->UniversalModel->save(TABLE_INSURANCE_ADJUSTER,$AdjusterData);



				}

				

				// Insert data in sales person table	

			 if($people_type_value == COMPANY_ROLE_SALEPERSON){

				$this->data = array(

						'PersonID'=>$person_id, 

						'PaymentSettingsID '=>$PersonRolepaymentsetting,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

				$salesperson =  $this->UniversalModel->save(TABLE_SALESPERSON,$this->data);

             }

						// Insert data in Person Role  table	

					

					$Person_Role = array(

						'CompanyRoleID '=>$people_type_value,

						'PersonId'=>$person_id,

						'PaymentSettingID'=>$PersonRolepaymentsetting,

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId

						);

					$this->UniversalModel->save(TABLE_PERSON_ROLE,$Person_Role);

					

					 }

					

				}

			}

		

	}

	

	/**

	* Function Name - update_person_role()

	* Function Description  -   update person role

	*/

	

	public function update_person_role($person_id = '',$PersonRoleDelete = ''){

		//pr($_POST);die;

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

		if($this->input->post('company_role') && is_array($this->input->post('company_role')) && count($this->input->post('company_role'))>0){

				foreach($this->input->post('company_role') as $people_type_value){

					 if($people_type_value!="" && $people_type_value!="0"){

						 

						  $CommissionOnProfit    =   str_replace("%",'',trim($_POST['CommissionOnProfit'][$people_type_value]));

						 $CommissionOnGross    =   str_replace("%",'',trim($_POST['CommissionOnGross'][$people_type_value]));

						 $ManagementFee    =   str_replace("%",'',trim($_POST['ManagementFee'][$people_type_value]));

						 $DrawOnClientPayments    =   str_replace("%",'',trim($_POST['DrawOnClientPayments'][$people_type_value]));

						 $DrawOnContractAmount    =   str_replace("%",'',trim($_POST['DrawOnContractAmount'][$people_type_value]));

						  $OverheadCosts    =   str_replace("%",'',trim($_POST['OverheadCosts'][$people_type_value]));

						 $ManagementFee = '0.00';

							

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

						  $payment_commission_data  =  array_map('trim', $payment_commission_data);

					

				if($get_person_company_role['PaymentSettingID']!=NULL && $get_person_company_role['PaymentSettingID']!="") {					

					$PersonRolepaymentsetting =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$payment_commission_data,'ID',$get_person_company_role['PaymentSettingID']);

					//echo $this->db->last_query()."<br>";					

					$PersonRolepaymentsetting = $get_person_company_role['PaymentSettingID'];

				}else {					

					$PersonRolepaymentsetting =  $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$payment_commission_data);	

					

				}

				$update_data_person_role['PaymentSettingID'] = $PersonRolepaymentsetting;

					$update_data_person_role['UpdatedBy'] = $UserId;

					$update_data_person_role['DeletedAt'] = NULL;

					$update_data_person_role['DeletedBy'] = NULL;					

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

	public function edit_unique($value, $id) {
			// you're checking for uniqueness in a database table named 'user' with columns 'Username' and 'UserEmail'
			$this->db->where('ID !=', $id);
			$this->db->where('Username', $value);
			$result_username = $this->db->get('user')->row();

			$this->db->where('ID !=', $id);
			$this->db->where('UserEmail', $value);
			$result_email = $this->db->get('user')->row();

			if ($result_username) {
				$this->form_validation->set_message('edit_unique', 'The %s is already taken.');
				return false;
			} elseif ($result_email) {
				$this->form_validation->set_message('edit_unique', 'The %s is already taken.');
				return false;
			} else {
				return true;
			}
		}

	

	/**

	 * Function Name - uniqueUsername()

	 * Function Description  -   Check Username is unique or not

	 */

	public function uniqueUsername(){

			$this->UserModel->isUserUniqueByUsername();

			//echo $this->db->last_query();

	}



	/**

	 * Function Name - uniqueUsername()

	 * Function Description  -   Check Username is unique or not

	 */

	public function uniqueUserEmail(){

			$this->UserModel->isUserUniqueByUserEmail();

			//echo $this->db->last_query();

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

	

	function generateRandomString($length = 10) {

		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

		$charactersLength = strlen($characters);

		$randomString = '';

		for ($i = 0; $i < $length; $i++) {

			$randomString .= $characters[rand(0, $charactersLength - 1)];

		}

			return $randomString;

	}

	

	

	function assignsalesrep($salesrep, $userid){

		

		$Data['SalesRepID'] = $salesrep;

		echo	$this->UniversalModel->save(TABLE_USER,$Data,'ID',$userid);

			//$this->keyapprove($companyKeyID);

		

	}

					

	

	

	/**

	 * Function Name - subscription_report()

	 * Function Description  -   Show All Users,Jobs etc 

	 */

	public function subscription_report(){

		

		if($this->session->userdata('UserRoleID')!= USER_ROLE_ADMINISTRATOR)

		{

		

			//redirect('jobs/');

		}

		

		

		$user_role = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array());	

		$postData  = $_GET;

		$SearchPaging = $this->paramData($postData);

		$sortField = 'user.Username'; 

		$sortOrder = 'asc';

		$showCursor = '';

		$sortOrderUserName = 'desc';

		$sortOrderCompany = 'asc';

		$sortOrderType = 'asc';

		$sortOrderDate = 'asc';

		$showCursorUserName = '';

		$showCursorCompany = '';

		$showCursorType = '';

		$showCursorDate = '';

			if(isset($postData['sortorder']) && $postData['sortorder']!="") {

					$sortOrder = $postData['sortorder'];

			}

			if(isset($postData['sortfield']) && $postData['sortfield']!="") {	

				if($postData['sortfield'] == 'username' ) {					

						$sortField = 'user.Username';

					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			$sortOrder = 'asc';

								$sortOrderUserName = 'desc';

								$showCursorUserName = 'on';

						}else {							

								$sortOrder = 'desc';

								$sortOrderUserName = 'asc';	

								$showCursorUserName = 'on';

						}

				}elseif($postData['sortfield'] == 'type' ) {					

						$sortField = 'user.UserRoleID';

						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			

								$sortOrder = 'asc';

								$sortOrderType = 'desc';

								$showCursorType = 'on';

						}else {							

								$sortOrder = 'desc';

								$sortOrderType = 'asc';	

								$showCursorType = 'on';

						}

				}elseif($postData['sortfield'] == 'company' ) {					

						$sortField = 'user.Username';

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

						$sortField = 'user.CreatedAt';

					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

								$sortOrder = 'asc';

								$sortOrderDate = 'desc';

								$showCursorDate = 'on';

						}else {	

								$sortOrder = 'desc';

								$sortOrderDate = 'asc';

								$showCursorDate = 'on';

						}

				}else {

					$sortField = 'user.ID';

			      }



			}

			

			

		$this->data["salesrep"] = $this->UserModel->getSalesRep();

		//pr($this->data["salesrep"]);

		

		// Sorting Field Name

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

		$orderBy = array($sortField,$sortOrder);

		$this->load->library('pagination');  

		$config['per_page']= $pagelimit;

		$config['uri_segment'] = 3;

		$config['next_link'] = 'Next';

		$config['prev_link'] = 'Prev';

		$this->data['page'] = $offset;

		$config['page_query_string'] = TRUE;

		$GetRequestData   = $_REQUEST;		

		$config['base_url']= base_url().'/administration/subscription-report'.$SearchPaging; 

		$this->data['SearchPaging'] = $SearchPaging;

		$userRecords = $this->UserModel->getUsers($offset,$config['per_page'],$orderBy ,$_GET, $skip_groupby_user_id=true);

		

		//pr($userRecords);

		

		foreach($userRecords as $key=>$value)

		{

			/*if($this->session->userdata('UserRoleID')!= USER_ROLE_ADMINISTRATOR){

				//redirect('jobs/');

			} */

			$userRecords[$key]['last_login'] = $this->UserModel->getLastLoginByUserID($value['ID']);

		

			$compids = $this->UserModel->getUserCompanies($value['ID']);

			

			$value['compIds'] = $compids[0]["compIds"];

			

			//pr($value['compIds']);

			$userRecords[$key]['clients'] = 0;

			$userRecords[$key]['vendors'] = 0;

			$userRecords[$key]['reps'] = 0;

			$userRecords[$key]['payment'] = 0;

			$userRecords[$key]['persons'] = 0;

			$userRecords[$key]['job_count'] = 0;

			

			if($value['compIds'] !='')

			{

				$userRecords[$key]['job_count'] = $this->UserModel->getJobByCompanyID($value['compIds']);	

					

				$client_return =  $this->ClientModel->getClients('','','','','',$value['compIds']);

				

				if(is_array($client_return))

				{

					$client_return = count($client_return);

				}

				

				$userRecords[$key]['clients'] = ($client_return =='') ? 0 : $client_return; 

				

				//pr($value['compIds']);

				$vendor_return = $this->VendorModel->getVendors('','','','',$value['compIds']);

				

				if(is_array($vendor_return))

				{

					$vendor_return = count($vendor_return);

				}

				

				$userRecords[$key]['vendors'] = ($vendor_return =='') ? 0 : $vendor_return; 

				

				$returnCnt = $this->PeopleModel->getPeoples('','','', array('people_type_hidden_salesperson'=>'on','people_type_hidden_manager'=>0,'people_type_hidden_subcontractor'=>0,'people_type_hidden_owner'=>0,'people_type_hidden_insuranceadjuster'=>0),$value['compIds']);

				

				$userRecords[$key]['reps'] = (empty($returnCnt)) ? 0 : count($returnCnt); 

				

				

				$userRecords[$key]['payment'] = $this->UserModel->getPaymentByLocationID($value['compIds']);

				

				$userRecords[$key]['persons'] = $this->UserModel->getPersonByCompanyID($value['compIds']);

				

			}

			$userRecords[$key]['keys'] = userKeys($value['ID'],'SubsRep');

			$userRecords[$key]['subscription'] = userLastSubscription($value['ID']);

			$locations = $this->DashboardModel->getCompanyListByUserID($value['ID'],$user_location='show');

			

			$userRecords[$key]['location'] = (empty($locations)) ? 0 : count($locations); 

			

			

			

			

		}

		

		// echo "<pre>";

		// pr($userRecords); die;

		 

		if(isset($_GET['export'])){

			redirect(base_url('users/export_subscription_report/?'.$_SERVER["QUERY_STRING"]));die();

		}

		

		$config['total_rows'] = count($this->UserModel->getUsers('','','',$_GET, $skip_groupby_user_id=true));

		$this->pagination->initialize($config);

		$this->data['paginglinks'] = $this->pagination->create_links();

		$this->data['user_role'] = $user_role;

		$this->data['userRecords'] = $userRecords;

		$this->data['sortOrderUserName'] = $sortOrderUserName;

		$this->data['sortOrderCompany'] = $sortOrderCompany;

		$this->data['sortOrderType'] = $sortOrderType;

		$this->data['sortOrderDate'] = $sortOrderDate;

		$this->data['title'] = " User Management";

		$this->data['showCursorUserName'] = $showCursorUserName;

		$this->data['showCursorCompany'] = $showCursorCompany;

		$this->data['showCursorType'] = $showCursorType;	

		$this->data['showCursorDate'] = $showCursorDate;

		// Display Pagination Records

		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);		

		$this->data['paging_result_start'] = $paging['paging_result_start'];

		$this->data['paging_result_end'] = $paging['paging_result_end'];

		$this->data['paging_result_total'] = $paging['paging_result_total'];

		$this->load->view('users/subscription_report',$this->data);

	}

	

	

	

	

	

	function add_subscription_for_user(){

		

		$this->load->model('SubscriptionModel','SubscriptionModel');

		

		

		$userID = $_POST["userid"];	

		if(isset($userID) && $userID!=''){

		$subscription = array();

		$subscription['UserID'] = $userID;

		

		$subsrec = userTotalSubscriptions($userID);

		

		if(!empty($subsrec)){

			foreach($subsrec as $subsid){

			

				$where = array('SubscriptionID'=>$subsid["ID"]);

				$this->db->where($where);

				$res = $this->db->delete(TABLE_SUBSCRIPTION_PACKAGE);

			

			}

		}

		

		//$subscription['SubscriptionPlanID'] = $this->input->post("planID");

		$subscription['SubscriptionPaymentID'] = $subscription_payment_id;

		$subscription['StartDate'] = date($this->config->item('sitedatedbrev'));

		$subscription['EndDate'] = 	date($this->config->item('sitedatedbrev'), strtotime($this->input->post('enddate')) );

		/* $subscription['StartDate'] = $this->globalPayment['ProRateSubscriptionStartDate'];

		$subscription['EndDate'] = 	$this->globalPayment['ProRateSubscriptionEndDate']; */			

		$subscription['CreatedBy'] = $userID;

		$subscription['UpdatedBy'] = $userID;;

		$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);

		

		

		// Save Subscription Package

		if($this->input->post('keys')!=""){

			$subscriptionPackage = array();

			$subscriptionPackage['SubscriptionID'] = $subscriptionID;

			$subscriptionPackage['SubscriptionPlanID'] = ADDITIONAL_KEY_ID;

			$subscriptionPackage['Quantity'] =$this->input->post('keys');

			$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);

		}

		

		if($this->input->post('location')!=""){

			$subscriptionPackage = array();

			$subscriptionPackage['SubscriptionID'] = $subscriptionID;

			$subscriptionPackage['SubscriptionPlanID'] = ADDITIONAL_LOCATION_ID;

			$subscriptionPackage['Quantity'] = $this->input->post('location');

			$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);

		}

		

		

		

		/* if($this->globalPayment['planID']!=""){

			$subscriptionPackage = array();

			$subscriptionPackage['SubscriptionID'] = $subscriptionID;

			$subscriptionPackage['SubscriptionPlanID'] = $this->globalPayment['planID'];

			$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);

		} */

		

		$update_user_role = array();

		$update_user_role['UserRoleID'] = USER_ROLE_FREE_PROFESSIONAL;

		$update_user_role['UpdatedBy'] = $userID;

		$this->UniversalModel->save(TABLE_USER,$update_user_role,'ID',$userID);

				

		//$this->globalPayment['keyLimit'] + 

		$keyLimit = $this->input->post('keys');

		//$totalAvailableKeys = $this->globalPayment['totalAvailableKeys'];	

		$getcountCompanyKeys = $this->SubscriptionModel->getcountCompanyKeys($userID);

		$totalAvailableKeys = 0;

		if($getcountCompanyKeys['TotalAvaibaleKeys']!="") {

			$totalAvailableKeys = $getcountCompanyKeys['TotalAvaibaleKeys'];

		}				

		

		//echo $keyLimit.'=='. $totalAvailableKeys;

			if($keyLimit > $totalAvailableKeys && $keyLimit > 0 ) {

				$keyLimit = $keyLimit-$totalAvailableKeys;

				if($keyLimit > 0){

				

					for($companykeyLimit = 1;$companykeyLimit<=$keyLimit;$companykeyLimit++){

						$CompanyKey = array(

							'CompanyID'=>NULL,

							'KeyOwner'=>$userID,

							'IssuedBy'=>NULL,

							'IssuedTo'=>NULL,

							'CompanyPersonRole'=>NULL,

							'Status'=>NULL,

							'CreatedBy'=>$userID,

							'UpdatedBy'=>$userID

						);

						$this->UniversalModel->save(TABLE_COMPANY_KEY,$CompanyKey);

					}

				}	

				

			}

				

		/* $getSubscriptionID = $this->SubscriptionModel->getSubscriptionID($userID);

		if(isset($getSubscriptionID) && $getSubscriptionID['ID']!=""){

		$this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription,'ID',$getSubscriptionID['ID']);

			 $subscriptionID = $getSubscriptionID['ID'];

		}else {

			$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);

		} */

		

		$data = array();

		$data["msg"] = 'success';

		echo json_encode($data);

		}

	}

	

	function subscription_for_user_form($userid){

		$userid  = $userid!=''?$userid:$this->input->post("userid");

		$this->data['userTotalKey'] = userTotalKeyBySubscription($userid);

		$this->data['userTotalLocation'] = userTotalLocation($userid);

		$this->data['userLastSubscription'] = userLastSubscription($userid);

		

		$this->data['userid'] = $userid;

		//pr($this->data);

		

		$this->load->viewblank('users/subscription_for_user_form',$this->data);

		

	}

	

	/***************************

	Edited by Shakti

	 * Function Name: export_subscription_report()

     * Function Description: Exporting subscription report

    **************************/

    function export_subscription_report(){

		

		$postData  = $_GET;

		$sortField = 'user.Username'; 

		$sortOrder = 'asc';

		$showCursor = '';

		$sortOrderUserName = 'desc';

		$sortOrderCompany = 'asc';

		$sortOrderType = 'asc';

		$sortOrderDate = 'asc';

		$showCursorUserName = '';

		$showCursorCompany = '';

		$showCursorType = '';

		$showCursorDate = '';

		if(isset($postData['sortorder']) && $postData['sortorder']!="") {

				$sortOrder = $postData['sortorder'];

		}

		if(isset($postData['sortfield']) && $postData['sortfield']!="") {	

			if($postData['sortfield'] == 'username' ) {					

					$sortField = 'user.Username';

				if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			$sortOrder = 'asc';

							$sortOrderUserName = 'desc';

							$showCursorUserName = 'on';

					}else {							

							$sortOrder = 'desc';

							$sortOrderUserName = 'asc';	

							$showCursorUserName = 'on';

					}

			}elseif($postData['sortfield'] == 'type' ) {					

					$sortField = 'user.UserRoleID';

					if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			

							$sortOrder = 'asc';

							$sortOrderType = 'desc';

							$showCursorType = 'on';

					}else {							

							$sortOrder = 'desc';

							$sortOrderType = 'asc';	

							$showCursorType = 'on';

					}

			}elseif($postData['sortfield'] == 'company' ) {					

					$sortField = 'user.Username';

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

					$sortField = 'user.CreatedAt';

				if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {

							$sortOrder = 'asc';

							$sortOrderDate = 'desc';

							$showCursorDate = 'on';

					}else {	

							$sortOrder = 'desc';

							$sortOrderDate = 'asc';

							$showCursorDate = 'on';

					}

			}else {

				$sortField = 'user.ID';

		      }



		}

			

			

		$this->data["salesrep"] = $this->UserModel->getSalesRep();

		//pr($this->data["salesrep"]);

		

		// Sorting Field Name

		

		$orderBy = array($sortField,$sortOrder);

		

		$userRecords = $this->UserModel->getUsers(0,10000,$orderBy ,$_GET, $skip_groupby_user_id=true);

		

		//pr($userRecords);

		

		foreach($userRecords as $key=>$value)

		{

			/*if($this->session->userdata('UserRoleID')!= USER_ROLE_ADMINISTRATOR){

				//redirect('jobs/');

			} */

			$userRecords[$key]['last_login'] = $this->UserModel->getLastLoginByUserID($value['ID']);

		

			$compids = $this->UserModel->getUserCompanies($value['ID']);

			

			$value['compIds'] = $compids[0]["compIds"];

			

			//pr($value['compIds']);

			$userRecords[$key]['clients'] = 0;

			$userRecords[$key]['vendors'] = 0;

			$userRecords[$key]['reps'] = 0;

			$userRecords[$key]['payment'] = 0;

			$userRecords[$key]['persons'] = 0;

			$userRecords[$key]['job_count'] = 0;

			

			if($value['compIds'] !='')

			{

				$userRecords[$key]['job_count'] = $this->UserModel->getJobByCompanyID($value['compIds']);	

					

				$client_return =  $this->ClientModel->getClients('','','','','',$value['compIds']);

				

				if(is_array($client_return))

				{

					$client_return = count($client_return);

				}

				

				$userRecords[$key]['clients'] = ($client_return =='') ? 0 : $client_return; 

				

				//pr($value['compIds']);

				$vendor_return = $this->VendorModel->getVendors('','','','',$value['compIds']);

				

				if(is_array($vendor_return))

				{

					$vendor_return = count($vendor_return);

				}

				

				$userRecords[$key]['vendors'] = ($vendor_return =='') ? 0 : $vendor_return; 

				

				$returnCnt = $this->PeopleModel->getPeoples('','','', array('people_type_hidden_salesperson'=>'on','people_type_hidden_manager'=>0,'people_type_hidden_subcontractor'=>0,'people_type_hidden_owner'=>0,'people_type_hidden_insuranceadjuster'=>0),$value['compIds']);

				

				$userRecords[$key]['reps'] = (empty($returnCnt)) ? 0 : count($returnCnt); 

				

				

				$userRecords[$key]['payment'] = $this->UserModel->getPaymentByLocationID($value['compIds']);

				

				$userRecords[$key]['persons'] = $this->UserModel->getPersonByCompanyID($value['compIds']);

				

			}

			$userRecords[$key]['keys'] = userKeys($value['ID'],'SubsRep');

			$userRecords[$key]['subscription'] = userLastSubscription($value['ID']);

			$locations = $this->DashboardModel->getCompanyListByUserID($value['ID'],$user_location='show');

			

			$userRecords[$key]['location'] = (empty($locations)) ? 0 : count($locations); 

			

			

			

			

		}

		

		

		

		

		$report_name = "subscription-report.csv"; 

			$company_name = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $this->session->userdata('CompanyID')))->Name;

			$headers = array('First Last Name (Email ID)', 'Jobs', 'Clients', 'Vendors', 'Payments', 'Keys', 'Reps', 'Location', 'People', 'Total Records', 'Last Login', 'Jobcapper Sales Rep', 'Subcription End Date'); 

			

			$datas = array();

			if(isset($userRecords) && $userRecords!="") { 

				foreach($userRecords as $record){

					

					$fdf = $this->UserModel->getSalesRepById($record['ID']);

					$ee = '';

					if($fdf[0]['salesrepid'] == 1)

					{						

					//$ee = $fdf[0]['salesrepemail'];	

					$ee ='';	

					}

					$jobsTotal += $jobs = $record['job_count']; 

					$clientsTotal += $clients = $record['clients'];

					$vendorsTotal += $vendors = $record['vendors'];

					$paymentsTotal += $payments = $record['payment'];

					$locationsTotal += $locations = $record['location'];

					$personsTotal += $persons = $record['persons'];

					$keys = $record['keys'];

					$keys = explode('/',$keys);

					$keysTotal += $keys[0];

					$repsTotal += $reps = $record['reps'];

					$SumTotal += $total = $jobs + $clients + $vendors + $payments + $locations + $persons +$keys[0];

					

					$subscription_end_date = (isset($record["subscription"][0]["EndDate"]) && $record["subscription"][0]["EndDate"]!='')?date('m/d/Y',strtotime($record["subscription"][0]["EndDate"])):'';

					array_push($datas, array($record['FirstName'].' '.$record['LastName'].' ('.$record['UserEmail'].')', 

					$record['job_count'], $record['clients'], $record['vendors'], $record['payment'], str_replace('/','|',str_replace('<i class="fa fa-key" title="Keys"></i> ',' ',$record['keys'])), 

					$record['reps'], $record['location'], $record['persons'], $total, $record['last_login'], $ee, $subscription_end_date));

					

					

				}

			}

			        array_push($datas, array('Total Records',$jobsTotal, $clientsTotal, $vendorsTotal, $paymentsTotal,$keysTotal, $repsTotal,$locationsTotal, $personsTotal, $SumTotal, '', '', ''));

			//pr($datas);

			//die();

			generateCSV($datas, $headers, $report_name, $company_name);

		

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



	function check_default($post_string)

	{

	  if($post_string == 0){



	  	$this->form_validation->set_message('check_default', 'You need to select at least one option');

	     return false;

	  }else{

	   

        return true;

	  }

	  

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

		foreach($company_role as $crole){

         $default_company_permisssion  = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE_PERMISSION ,
          array('CompanyRoleID' => $crole['ID'], 'CompanyID' => $companyID ));
        
         if(count(array_filter($default_company_permisssion)) == 0){

		  $system_permisssion  = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE_PERMISSION , 
		  	array('CompanyRoleID' => $crole['ID'], 'CompanyID' => 1 ));

		  foreach($system_permisssion as $permission){

		  	if(isset($permission['Permission']) && $permission['Permission']!=""){

             $permission_role = $this->PermissionModel->company_role_permisssion_detail($crole['ID'], $permission['Permission'],$companyID);

			if(isset($permission_role['ID']) && $permission_role['ID']!=""){

				$update_permisson_role_data = array();
				$update_permisson_role_data['Access'] = 1;
				$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,
					$update_permisson_role_data,'ID',$permission_role['ID']);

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

	   }		
		return true;
	 }

}

/* End of file Users.php */

/* Location: ./application/controllers/Users.php */
