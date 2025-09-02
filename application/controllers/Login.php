<?php if (!defined('BASEPATH'))
	exit('No direct script access allowed');
class Login extends MY_Controller
{
	var $data = array();
	var $error = array();
	var $template = array();
	var $middle = '';
	var $left = '';
	var $right = '';
	public function __construct()
	{
		parent::__construct();
		parent::gettheme();
		$this->load->helper('general');
		$this->load->helper('cookie');
	}
	/**
	 * Function Name - index()
	 * Function Description  -   Check User Authnication
	 */
	public function index()
	{

		//error_reporting(E_ALL);
		//ini_set('display_errors',1);

		global $phpbb_container;

		//global $phpbb_root_path, $phpEx, $user, $auth, $cache, $db, $config, $template, $table_prefix;
		global $phpbb_root_path, $phpEx, $user, $auth, $cache, $config, $db, $template, $table_prefix;
		//global $request;
		global $phpbb_dispatcher;
		global $symfony_request;
		global $phpbb_filesystem;

		define('IN_PHPBB', true);
		//$request->enable_super_globals();
		//print_r($db);
		$this->nativesession->set('company_database', DBNAME);

		$this->db = $this->load->database('default', true);

		if ($this->session->userdata('user_id') != '') {
			redirect('dashboard', 'refresh');
		}

		$this->data['title'] = 'Login';
		$this->form_validation->set_rules('username', 'username', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');
		if ($this->form_validation->run() == FALSE) {

			$this->load->view('login', $this->data);
		} else {

			/*$loginresult = $this->confirmIPAddress($_SERVER['REMOTE_ADDR']);
								  if($loginresult == 1){
										$this->session->set_flashdata('message',"You Username and Password do not match, please wait ".TIME_PERIOD." minutes and try again");
										redirect('login', 'refresh');
									 
								  } */
			$post_password = $this->input->post('password');
			$username = $this->input->post('username');
			$password = md5($this->input->post('password'));
			$result = $this->UniversalModel->testRecord(TABLE_USER, array('username' => $username, 'DeletedBy' => NULL));

			if (empty($result)) {

				$result = $this->UniversalModel->getRecord(TABLE_USER, array('UserEmail' => $username, 'DeletedBy' => NULL));
			}
			//$result = $this->UniversalModel->getRecord(TABLE_USER,array( 'username' => $username, 'password' => $password,'DeletedBy'=>NULL));
			if ($result) {


				if ($result->Status == USER_STATUS_PENDING) {
					$this->session->set_flashdata('message', 'Your account is Inactive!');
					redirect('login', 'refresh');
				}


				$loginresult = $this->confirmIPAddress($_SERVER['REMOTE_ADDR'], $result->ID);


				if ($loginresult == 1) {


					$this->session->set_flashdata('message', "You Username and Password do not match, please wait " . TIME_PERIOD . " minutes and try again");
					redirect('login', 'refresh');

				}


				if ($password != $result->Password) {
					$this->addLoginAttempt($_SERVER['REMOTE_ADDR'], $result->ID);
					$this->session->set_flashdata('message', 'The password you have entered is invalid!');
					redirect('login', 'refresh');
				} else {
					$this->addSuccessfulLogin($_SERVER['REMOTE_ADDR'], $result->ID);
				}


				//die;
				$this->session->set_userdata('user_id', $result->ID);
				$this->session->set_userdata('user_name', $result->Username);
				$this->session->set_userdata('user_email', $result->UserEmail);
				$this->session->set_userdata('UserRoleID', $result->UserRoleID);
				$this->session->set_userdata('CategoryID', $result->CategoryID);
				$this->session->set_userdata('ShowWizard', $result->ShowWizard);

				$adminRoleAccess = false;
				
				/*$companyUser = $this->UniversalModel->getRecords(TABLE_COMPANY_USER,array( 'UserID' => $result->ID, 'DeletedBy'=>NULL));	
										   
										   $this->session->set_userdata('CompanyID',$companyUser[0]['CompanyID']);
										   $this->session->set_userdata('PersonID',$companyUser[0]['PersonID']);					
										   $adminRoleAccess = false;
										   $userCompanyIds = '0,';
										   foreach($companyUser as $com){
											   $userCompanyIds.=$com['CompanyID'].",";					
										   }
										   $userCompanyIds = rtrim($userCompanyIds,",");
										   $this->session->set_userdata('UserCompaniesIds',$userCompanyIds);*/		
										   
										   if($this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR ){
												   $adminRoleAccess = true;
										   }
										   $this->session->set_userdata('adminRoleAccess',$adminRoleAccess);

				$this->setUserAccess($this->session->userdata('user_id'));

				$CompanyID = $this->session->userdata('CompanyID');
				$PersonID = $this->session->userdata('PersonID');
				$UserRoleID = $this->session->userdata('UserRoleID');
				$user_id = $this->session->userdata('user_id');
				$this->checkUserAuthorizePermission($CompanyID, $PersonID, $UserRoleID, $user_id);
				$this->clearLoginAttempts($_SERVER['REMOTE_ADDR'], $user_id);
				$visitedlastPage = get_cookie('visit_last_page');

				$rootPath = $this->config->item('root_path');
				define('FORUM_ROOT_PATH', $rootPath . 'forum/');
				$phpbb_root_path = (defined('PHPBB_ROOT_PATH')) ? PHPBB_ROOT_PATH : FORUM_ROOT_PATH;


				$phpEx = substr(strrchr(__FILE__, '.'), 1);
				$startphpbb = 1;
				if (!strstr($_SERVER['HTTP_HOST'], 'jobcapper.projectstatus.in')) {
					include($phpbb_root_path . 'common.' . $phpEx);


					//$request->enable_global_variables();
					// Start session management
					//if( isset($user) && is_object($user) ){}

					$user->session_begin();
					$auth->acl($user->data);
					$user->setup();

					$phpbbresult = $auth->login($username, $post_password);
					//pr($result);die();
					//pr($phpbbresult);die();


					//echo $this->validate_username_phpbb($result->Username);die();

					if ($phpbbresult["error_msg"] == 'LOGIN_ERROR_USERNAME') {
						if ($this->validate_username_phpbb($result->Username) != '') {
							$this->user_add_phpbb($result->UserEmail, $result->Username, $post_password, 2);
						}
					} elseif ($phpbbresult["error_msg"] == 'LOGIN_ERROR_PASSWORD') {
						$this->user_update_phpbb($result->Username, $post_password);
					}
				}
				//unset($_POST);
				//die();
				//echo $visitedlastPage[$user_id];die;
				if ($this->session->userdata['visit_last_page'][$user_id] != '' && $this->session->userdata['visit_last_page'][$user_id] != 't') {
					redirect($this->session->userdata['visit_last_page'][$user_id], 'refresh');
				} elseif ($visitedlastPage[$user_id] != "") {
					redirect($visitedlastPage[$user_id], 'refresh');

				} else {
					redirect('dashboard', 'refresh');
				}

			} else {

				$this->session->set_flashdata('message', 'The Username or Email you have entered is invalid.');
				redirect('login', 'refresh');
			}
		}


	}

	/**
	 * Function Name - password_forgot()
	 * Function Description  -   User Forgot Password
	 */
	public function password_forgot()
	{
		if ($this->session->userdata('user_id') != '') {
			redirect('dashboard', 'refresh');
		}
		$this->data['title'] = 'Forgot Password';
		$this->form_validation->set_rules('email', 'email', 'trim|email|required');
		if ($this->form_validation->run() == FALSE) {
		} else {
			$email = $this->input->post('email');
			$result = $this->UniversalModel->getRecord('user', array('UserEmail' => $email));
			if ($result) {
				$username = $result->Username;
				$userencriptionkeytosend = md5($result->ID);
				$UpdateEncryptionKey = array(
					'UserEncryptionKey' => $userencriptionkeytosend
				);
				$UpdateEncryption = $this->UniversalModel->save(TABLE_USER, $UpdateEncryptionKey, 'ID', $result->ID);
				//$Logo = base_url()."themes/default/assets/images/logo1.png";
				$email_text = '
						<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
							  <tr>
								<td style="font-family:Arial; font-size:13px; color: #787189"><img src="' . $Logo . '"  border=0/><br/><br/>' . 'Hello ' . ucfirst($username) . ' ,<br><br>We received your request to recover your Job Capper account password. <br><br>	Simply follow the instructions at the secure link below to reset your password and get back to log in. <br><br><a href=" ' . site_url() . 'reset-password?user=' . $userencriptionkeytosend . '" target="_blank">' . site_url() . 'reset-password?user=' . $userencriptionkeytosend . '</a><br/><br><br/><br><b>Thanks</b><br/><b>Job Capper</b><br/></td>

							  </tr>

							</table>';

				/*$config = array(
													   'mailtype'  => 'html', 
													   'charset'   => 'iso-8859-1'
													   );*/
				$config = smtp_mail_config();
				$this->load->library('email');
				$this->email->set_newline("\r\n");
				$this->email->initialize($config);
				$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
				$this->email->to($result->UserEmail);
				$this->email->set_mailtype("html");
				$this->email->subject('Password Reset');
				$this->email->message($email_text);
				$this->email->send();
				$this->session->set_flashdata('message_success', 'Mail has been sent successfully for reset password. please check you email ');
				redirect('lost-password', 'refresh');
			} else {
				$this->session->set_flashdata('message', 'Email is not found in database.please use correct email address');
				redirect('lost-password', 'refresh');
			}
		}
		$this->load->view('password_forgot', $this->data);
	}

	/**
	 * Function Name - resetpassword()
	 * Function Description  -   User Reset Password
	 */

	public function resetpassword()
	{

		$this->data['title'] = 'Reset Password';


		if ($_GET['user'] && $_GET['user'] != '') {

			$userencriptionkeyunique = $_GET['user'];



			$result = $this->UniversalModel->getRecord('user', array('UserEncryptionKey' => $userencriptionkeyunique));

			if ($result) {

				$this->form_validation->set_rules('reset_password', 'Password', 'required||matches[reset_password_new]');
				$this->form_validation->set_rules('reset_password_new', 'Password Confirmation', 'required');
				if ($this->form_validation->run() == FALSE) {
				} else {

					$crypted_password = md5($this->input->post('reset_password'));
					$UpdateUser = array('Password' => $crypted_password);
					$UpdateEncryption = $this->UniversalModel->save(TABLE_USER, $UpdateUser, 'ID', $result->ID);
					$Logo = base_url() . "/themes/default/assets/images/logo1.png";
					$email_text = '';
					$email_text .= '<table width="1072" border="0" style="font-family:Arial, Helvetica, sans-serif;font-size:13px;color:#4D4D4F;"><td width="486"><img src="' . $Logo . "" . '"> </td></tr>
								<tr><td width="486">&nbsp; </td></tr><tr><td width="486">Dear ' . $result->Username . ', </td></tr>
								<tr><td width="486">&nbsp; </td></tr><tr><td>Your password has been successfully changed. <br><br>';
					$email_text .= "So you're good to go. From now on, use your new password when logging in at Job Capper. <br><br>However, if you didn't make this request, please reply to this email or call us . We'll check it out.<br>";
					$email_text .= '</td></tr><tr><td><br><br>Thanks,<br>Job Capper</td></tr></table>';
					/*$config = array(
															'mailtype'  => 'html', 
															'charset'   => 'iso-8859-1'
															);*/
					$config = smtp_mail_config();
					$this->load->library('email', $config);
					$this->email->set_newline("\r\n");
					$this->email->initialize($config);
					$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
					$this->email->to($result->UserEmail);
					$this->email->subject('Password updated.');
					$this->email->message($email_text);
					$this->email->set_mailtype("html");
					@$this->email->send();
					$this->session->set_flashdata('message_success', 'Password has been updated successfully. please login');
					redirect('login', 'refresh');
				}

				$this->data['userid'] = $result->ID;
				$this->data['useremail'] = $result->UserEmail;
				$this->load->view('reset_password', $this->data);
			} else {
				$this->session->set_flashdata('message', 'invalid User');
				redirect('login', 'refresh');
			}
		} else {
			$this->session->set_flashdata('message', 'invalid User');
			redirect('login', 'refresh');
		}
	}




	/**
	 * Function Name - setpassword()
	 * Function Description  -   User Set Password for new user invitation
	 */

	public function setpassword()
	{

		$this->load->model('PeopleModel', 'PeopleModel');
		$this->load->model('SubscriptionModel', 'SubscriptionModel');

		$this->data['title'] = 'Set Password';

		if ($_GET['user'] && $_GET['user'] != '') {

			$userencriptionkeyunique = $_GET['user'];

			$result = $this->UniversalModel->getRecords(TABLE_COMPANY_KEY, array('KeySecret' => $userencriptionkeyunique, 'IssuedTo' => NULL));


			if (strtotime($result[0]["CreatedAt"] . " + 2 hours") < time()) {

				$this->session->set_flashdata('message', 'Link has expired');
				redirect('login', 'refresh');

			} //end if expire time  

			if ($result[0]) {

				$this->form_validation->set_rules('reset_password', 'Password', 'required|matches[reset_password_new]');
				$this->form_validation->set_rules('reset_password_new', 'Password Confirmation', 'required');

				if ($this->form_validation->run() == FALSE) {

				} else {

					$crypted_password = md5($this->input->post('reset_password'));
					$persondata = $this->PeopleModel->getPeoplesDetail('', $result[0]["PersonID"]);
					$PersonPhone = $this->PeopleModel->getPeoplesPhoneData('', $result[0]["PersonID"]);
					$getCompanyUserInfo = $this->UniversalModel->getRecord(TABLE_COMPANY_USER, array('ID' => $result[0]["IssuedBy"]));
					$mainuserID = $getCompanyUserInfo->UserID;
					$getexistuser = $this->UniversalModel->getRecord(TABLE_USER, array('UserEmail' => $persondata[0]['EmailAddress']));

					if ($getexistuser->ID > 0) {
						$this->session->set_flashdata('message', 'User is already exist please login');
						redirect('login', 'refresh');
						die();
					}

					$UserData = array(
						'Username' => $persondata[0]['EmailAddress'],
						'Password ' => $crypted_password,
						'UserEmail' => $persondata[0]['EmailAddress'],
						//'UserRoleID '=>'3',
						'UserRoleID ' => '7',
						// Free Professional
						'CreatedBy' => $mainuserID,
						'UpdatedBy' => $mainuserID
					);
					$User = $this->UniversalModel->save(TABLE_USER, $UserData);

					$profile_data = array(
						'FirstName' => $persondata[0]['FirstName'],
						'LastName' => $persondata[0]['LastName'],
						'UserID ' => $User
					);

					$profile = $this->UniversalModel->save(TABLE_PROFILE, $profile_data);

					// Add company User data 
					$CompanyUserData = array(
                        'CompanyID'=>$persondata[0]['CompanyID'],
                        'UserID '=> $User,
                        'PersonID' => $persondata[0]['PersonID'],
                        'CreatedBy'=> $mainuserID,
                        'UpdatedBy'=> $mainuserID
                        );
						
                    $Companyuser =  $this->UniversalModel->save(TABLE_COMPANY_USER,$CompanyUserData);

					// Get Company User ID 
					$keyquantity = 0;
					if (!empty($result)) {
						foreach ($result as $keydetail) {
							$this->updateSubscriptionAmount('key', 'add', $mainuserID);
							$IssuedToData = array('IssuedTo' => $User);
							$this->UniversalModel->save(TABLE_COMPANY_KEY, $IssuedToData, 'ID', $keydetail["ID"]);
							$keyquantity++;
						}

					} //end result

					$currentsubscription = $this->SubscriptionModel->CurrentMonthSubscription($mainuserID);

					if (isset($currentsubscription[0]["SubscriptionID"]) && $currentsubscription[0]["SubscriptionID"] != '') {
						$keyid = $this->getUserPlanKeyID($mainuserID);
						$subspack = $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PACKAGE, array('SubscriptionID' => $currentsubscription[0]["SubscriptionID"], 'SubscriptionPlanID' => $keyid));
						$subscriptionPackage = array();
						$subscriptionPackage['SubscriptionID'] = $currentsubscription[0]["SubscriptionID"];
						$subscriptionPackage['SubscriptionPlanID'] = $keyid;

						if (!empty($subspack)) {
							$subscriptionPackage['Quantity'] = ($subspack->Quantity + $keyquantity);
							$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage, 'ID', $subspack->ID);
						} else {
							$subscriptionPackage['Quantity'] = $keyquantity;
							$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);
						}

					} //SubscriptionID	

					$activity_type = ACTIVITY_TYPE_USER_ADDED;
					$activity_action = 'Added';
					$activity_object = 'User';
					$activity_object_id = $User;
					$this->saveCompanyActivity($activity_type, $activity_action, $activity_object, $activity_object_id);

					// Insert data in phone number table
					$phonenumber = $this->input->post('phonenumber_new');
					$phonetype = $this->input->post('phonetype_new');
					$areacode = $this->input->post('areacode_new');

					if (!empty($phonenumber)) {
						foreach ($phonenumber as $key => $phone) {
							$this->data = array(
								'CountryCode' => getCountryCode(),
								'AreaCode' => $areacode[$key],
								'Number' => $phone,
								'PhoneType' => $phonetype[$key],
								'CreatedBy' => $User,
								'UpdatedBy' => $User
							);
							$ph_number = $this->UniversalModel->save(TABLE_PHONE_NUMBER, $this->data);
							// Insert data in person phone table
							$this->data = array(
								'PersonID' => $PersonID,
								'PhoneID' => $ph_number,
								'CreatedBy' => $User,
								'UpdatedBy' => $User
							);
							$personphone = $this->UniversalModel->save(TABLE_PERSON_PHONE, $this->data);
						}
					} //end phone number save

					//send email 

					$Logo = base_url() . "/themes/default/assets/images/logo1.png";
					$email_text = '';
					$email_text .= '<table width="772" border="0" style="font-family:Arial, Helvetica, sans-serif;font-size:13px;color:#4D4D4F;"><td width="486"><img src="' . $Logo . "" . '"> </td></tr>
					<tr><td width="486">&nbsp; </td></tr><tr><td width="486">Dear ' . $result->Username . ', </td></tr>
					<tr><td width="486">&nbsp; </td></tr><tr><td>Your password has been successfully changed. <br><br>';
					$email_text .= "So you're good to go. From now on, use your new password when logging in at Job Capper. <br><br>However, if you didn't make this request, please reply to this email or call us . We'll check it out.<br>";
					$email_text .= '</td></tr><tr><td><br><br>Thanks,<br>Job Capper</td></tr></table>';
					$config = array(
						'mailtype' => 'html',
						'charset' => 'iso-8859-1'
					);

					$this->load->library('email', $config);
					$this->email->set_newline("\r\n");
					$this->email->initialize($config);
					$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
					$this->email->to($result->UserEmail);
					$this->email->subject('Password updated.');
					$this->email->message($email_text);
					$this->email->set_mailtype("html");
					@$this->email->send();
					$this->session->set_flashdata('message_success', 'Password has been updated successfully. please login');
					redirect('login', 'refresh');
				} //end validation check
			} //end result value check



			$this->load->view('set_password', $this->data);
		} //end if get user value 
		else {
			$this->session->set_flashdata('message', 'invalid User');
			redirect('login', 'refresh');
		}
	}





	/**
	 * Function Name - confirmIPAddress()
	 * Function Description  -   confirm IP Address
	 */
	function confirmIPAddress($value, $UserID = '')
	{
		$q = "SELECT Attempts, (CASE when Lastlogin is not NULL and DATE_ADD(Lastlogin, INTERVAL " . TIME_PERIOD . " MINUTE)>NOW() then 1 else 0 end) as Denied " .
			" FROM " . TABLE_LOGIN_ATTEMPTS . " WHERE IP = '$value' and UserID='" . $UserID . "'";
		$result = $this->db->query($q);
		$data = $result->first_row('array');
		//Verify that at least one login attempt is in database
		if (!$data) {
			return 0;
		}
		if ($data["Attempts"] >= ATTEMPTS_NUMBER) {
			if ($data["Denied"] == 1) {
				return 1;
			} else {
				$this->clearLoginAttempts($value);
				return 0;
			}
		}
		return 0;
	}
	/**
	 * Function Name - addSuccessfulLogin()
	 * Function Description  -   add SuccessfulLogin time by user id
	 */
	function addSuccessfulLogin($value, $UserID = '')
	{

		$q = "INSERT INTO " . TABLE_LOGIN_ATTEMPTS . " (Attempts,IP,Lastlogin,Lastsuccessfullogin,UserID) values (0, '$value', NOW(), NOW(),'" . $UserID . "')";
		$result = $this->db->query($q);

	}


	/**
	 * Function Name - addLoginAttempt()
	 * Function Description  -   add Login Attempt
	 */
	function addLoginAttempt($value, $UserID = '')
	{
		// increase number of attempts
		// set last login attempt time if required    
		$q = "SELECT * FROM " . TABLE_LOGIN_ATTEMPTS . " WHERE IP = '$value' and UserID = '" . $UserID . "'";
		$result = $this->db->query($q);
		$data = $result->first_row('array');
		if ($data) {
			$attempts = $data["Attempts"] + 1;
			if ($attempts == 3) {
				$q = "UPDATE " . TABLE_LOGIN_ATTEMPTS . " SET Attempts=" . $attempts . ", Lastlogin=NOW() WHERE ip = '$value' and UserID = '" . $UserID . "'";
				$result = $this->db->query($q);
			} else {
				$q = "UPDATE " . TABLE_LOGIN_ATTEMPTS . " SET Attempts=" . $attempts . " WHERE IP = '$value' and UserID = '" . $UserID . "'";
				$result = $this->db->query($q);
			}
		} else {
			$q = "INSERT INTO " . TABLE_LOGIN_ATTEMPTS . " (Attempts,IP,Lastlogin,UserID) values (1, '$value', NOW(),'" . $UserID . "')";
			$result = $this->db->query($q);
		}
	}




	/**
	 * Function Name - clearLoginAttempts()
	 * Function Description  -   clear Login Attempts
	 */
	function clearLoginAttempts($value, $UserID = '')
	{
		$q = "UPDATE " . TABLE_LOGIN_ATTEMPTS . " SET Attempts = 0 WHERE IP = '$value' and UserID = '" . $UserID . "'";
		return $this->db->query($q);
	}


	/**
	 * Function Name - accessDocument()
	 * Function Description  -  Access Docuemnt For User
	 */


	public function accessDocument()
	{


		if ($this->session->userdata('user_id')) {
			$jobID = $this->uri->segment('3');
			$this->load->model('JobModel', 'JobModel');
			$searchData['JoBID'] = $jobID;
			$jobRecord = $this->JobModel->searchJob($searchData, 0, AUTO_COMPLETE_MAX);

			if (isset($jobRecord[0]['JOBID']) && $jobRecord[0]['JOBID'] != NULL && $jobRecord[0]['JOBID'] != "") {
				$fullPath = SITE_DOCUMENT_ROOT . $this->uri->uri_string() . "";
				$this->downloadFile($fullPath);

			} else {
				$this->session->set_flashdata("message", "you have not access to see this document ");
				redirect('jobs/index');

			}
		} else {

			redirect('login');

		}





	}
	/**
	 * Function Name - downloadFile()
	 * Function Description  -   Downlaod and View File
	 */
	public function downloadFile($fullPath = '')
	{

		$ext = pathinfo($fullPath, PATHINFO_EXTENSION);
		if (file_exists($fullPath)) {
			if ($fd = fopen($fullPath, "r")) {
				$fsize = filesize($fullPath);
				$path_parts = pathinfo($fullPath);
				//$ext = '';

				if ($ext == 'xlsx' || $ext == 'docx' || $ext == 'doc' || $ext == 'xls' || $ext == 'pdf' || $ext == 'csv') {

					header("Cache-Control: public");
					header("Content-Description: File Transfer");
					header("Content-type: application/octet-stream");
					header("Content-Disposition:inline; filename=\"" . $path_parts["basename"] . "\"");
					header("Content-length: $fsize");
					header("Cache-control: public"); //use this to open files directly
					//header('Content-Type: image/jpeg');
					header("Content-Transfer-Encoding: binary");

				} else {
					header("Cache-Control: public");
					header("Content-Description: File Transfer");
					//header("Content-type: application/octet-stream");
					header("Content-Disposition:inline; filename=\"" . $path_parts["basename"] . "\"");
					header("Content-length: $fsize");
					header("Cache-control: public"); //use this to open files directly
					header('Content-Type: image/jpeg');
					header("Content-Transfer-Encoding: binary");

				}


				while (!feof($fd)) {
					$buffer = fread($fd, 2048);
					echo $buffer;
				}
			}
			fclose($fd);
			exit;
		} else {

			redirect('404');
		}

	}


	/****** testing email**********/

	function test_mail()
	{
		/*  $headers = 'From: sadhnar@impingeonline.com' . "\r\n" .
							  'Reply-To: sadhnar@impingeonline.com' . "\r\n" .
							  'X-Mailer: PHP/' . phpversion();
					mail('isha.impinge@gmail.com','test','testing emails', $headers); */
		$email_text = '
						<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
							  <tr>
								<td>Hello</td>
								<td>Sanaa</td>
								<td><img src="https://jobcapper.com/beta/themes/default/assets/images/logo1.png"></td>
							  </tr>

							</table>';
		$config = smtp_mail_config();
		$this->load->library('email', $config);
		$this->email->initialize($config);
		$this->email->from('sadhnar@impingeonline.com', 'sana');
		$this->email->to('isha.impinge@gmail.com');
		$this->email->subject('testing');
		$this->email->set_mailtype("html");
		$this->email->message($email_text);
		$this->email->send();


	}


}
/* End of file login.php */
/* Location: ./application/controllers/login.php */
