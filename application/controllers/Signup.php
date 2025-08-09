<?php if (!defined('BASEPATH'))
	exit('No direct script access allowed');



class Signup extends MY_Controller
{

	var $data = array();

	var $error = array();

	var $template = array();

	var $middle = '';

	var $left = '';

	var $right = '';

	public function __construct()
	{

		/* error_reporting(E_ALL);

                                         // ini_set('display_errors',1);

										  */

		parent::__construct();

		parent::gettheme();

		$this->load->helper('general');

		$this->load->model('SubscriptionModel', 'SubscriptionModel');

		$this->load->model('UserModel', 'UserModel');

	}

	/**

					  * Added by ahan kumar

					  * Function Name - beta()

					  * Function Description - beta Code Check

					  */

	public function beta()
	{

		redirect('signup/index');

		$this->form_validation->set_rules('beta_code', 'beta_code', 'callback_beta_code_check');



		if ($this->form_validation->run() == FALSE) {

			$this->load->view('beta_signup_login', $this->data);

		} else {

			$loginresult = $this->confirmIPAddress($_SERVER['REMOTE_ADDR']);

			if ($loginresult == 1) {

				$this->session->set_flashdata('message', " Please wait " . TIME_PERIOD . " minutes to login again");

				redirect('signup/beta', 'refresh');



			}



			if ($this->input->post('beta_code') == BETA_SIGNUP_PASSWORD) {

				$this->clearLoginAttempts($_SERVER['REMOTE_ADDR']);

				$this->session->set_userdata('beta_sign_code', BETA_SIGNUP_PASSWORD);

				redirect('signup');

			} else {

				$this->addLoginAttempt($_SERVER['REMOTE_ADDR']);

				$this->session->set_flashdata('message', 'Please enter in a valid beta code.');

				redirect('signup/beta');

			}



		}





	}



	/**

					   * Added by ahan kumar

					   * Function Name - CreateNewSubscription()

					   * Function Description  -   Show All Users Details(Search and Sort)

					   */



	public function CreateNewSubscription()
	{

		$this->load->model('SubscriptionModel', 'SubscriptionModel');



		$subsdetail = $this->SubscriptionModel->AllSubsOfTodayEnddate();







		if (!empty($subsdetail)) {

			foreach ($subsdetail as $detailofsubscription) {



				$TotalKeys = userTotalKeyBySubscription($detailofsubscription["UserID"]);

				$Totallocation = usercompanyLocation($detailofsubscription["UserID"]);



				$keyamount = $TotalKeys * 10;

				$locationamount = $Totallocation * 25;

				$totalamount = $TotalKeys + Totallocation + 25;











				//$detailofsubscription["AuthNetSubscriptionID"];



				$this->data['authoRizedData'] = $paymentResponse;

				$subscription_payment_data = array();

				$subscription_payment_data['Amount'] = '10.00';

				$subscription_payment_data['TransactionID'] = '';

				$subscription_payment_data['CreatedBy'] = $detailofsubscription["UserID"];

				$subscription_payment_data['UpdatedBy'] = $detailofsubscription["UserID"];

				$subscription_payment_data['Successful'] = 1;

				$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data);

				$subscription = array();

				$subscription['UserID'] = $userID;

				//$subscription['SubscriptionPlanID'] = $this->input->post("planID");

				$subscription['SubscriptionPaymentID'] = $subscription_payment_id;

				$subscription['StartDate'] = $this->globalPayment['ProRateSubscriptionStartDate'];

				$subscription['EndDate'] = $this->globalPayment['ProRateSubscriptionEndDate'];



				$subscription['CreatedBy'] = $userID;

				$subscription['UpdatedBy'] = $userID;
				;



				$getSubscriptionID = $this->SubscriptionModel->getSubscriptionID($userID);





				if (isset($getSubscriptionID) && $getSubscriptionID['ID'] != "") {



					$this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription, 'ID', $getSubscriptionID['ID']);

					$subscriptionID = $getSubscriptionID['ID'];

				} else {

					$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription);

				}



				$update_user_role = array();

				$update_user_role['UserRoleID'] = $this->globalPayment['planInfo']['UserRoleID'];

				$update_user_role['UpdatedBy'] = $userID;

				// Save Subscription Package

				if ($subscriptionID != "") {

					//	$this->db->delete(TABLE_SUBSCRIPTION_PACKAGE, array('SubscriptionID' => $subscriptionID)); 

				}





				/*if($this->globalPayment['AdditionalKey']!=""){

																					$subscriptionPackage = array();

																					$subscriptionPackage['SubscriptionID'] = $subscriptionID;

																					$subscriptionPackage['SubscriptionPlanID'] = ADDITIONAL_KEY_ID;

																					$subscriptionPackage['Quantity'] =$this->globalPayment['AdditionalKey'];

																					$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);

																			}	

																			if($this->globalPayment['AdditionalLocation']!=""){

																					$subscriptionPackage = array();

																					$subscriptionPackage['SubscriptionID'] = $subscriptionID;

																					$subscriptionPackage['SubscriptionPlanID'] = ADDITIONAL_LOCATION_ID;

																					$subscriptionPackage['Quantity'] = $this->globalPayment['AdditionalLocation'];

																					$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);

																			}

																			*/

				if ($this->globalPayment['AdditionalKey'] != "" || $this->globalPayment['AdditionalLocation'] != "") {

					saveKeysLocation($subscriptionID, $this->globalPayment['AdditionalKey'], $this->globalPayment['AdditionalLocation']);

				}

				if ($this->globalPayment['planID'] != "") {

					$subscriptionPackage = array();

					$subscriptionPackage['SubscriptionID'] = $subscriptionID;

					$subscriptionPackage['SubscriptionPlanID'] = $this->globalPayment['planID'];

					$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);

				}







				$update_subscription_payment_data = array();

				$update_subscription_payment_data['SubscriptionID'] = $subscriptionID;

				if ($subscription_payment_id != "" && $subscription_payment_id != NULL && $subscription_payment_id != "0") {

					$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $update_subscription_payment_data, 'ID', $subscription_payment_id);



				}







			}

		}

		pr($subsdetail);







	}



	/**

				   * Function Name - beta_code_check()

				   * Function Description - beta Code Check Validation

				   */

	public function beta_code_check($str)
	{

		if ($str == '') {

			$this->form_validation->set_message('beta_code_check', 'Please enter in your beta code.');

			return FALSE;

		} else {

			return TRUE;

		}

	}



	/**

					   * Function Name - beta_code_check()

					   * Function Description - beta Code Check Validation

					   */

	function numcheck($in)
	{

		if (intval($in) > 200) {

			$this->form_validation->set_message('numcheck', 'Should not larger than 200');

			return FALSE;

		} else {

			return TRUE;

		}

	}



	/**

				   * Function Name - index()

				   * Function Description - Singup

				   */



	public function index()
	{
		/*if($this->session->userdata('beta_sign_code') == ''){
			redirect('signup/beta');
		}*/

		//pr($_POST);die;

		$this->load->library('facebook'); // Automatically picks appId and secret from config

		$user = $this->facebook->getUser();

		if ($user) {

			try {

				$this->data['user_profile'] = $this->facebook->api('/me', array('fields' => 'id,name,picture,email'));
				$user = $this->facebook->getUser();

				// pr($this->data['user_profile']);

				if ($this->data['user_profile']['email'] != "") {
					$this->session->set_userdata("FacebookID", $this->data['user_profile']['id']);
				}

				$facebook_info = explode(" ", $this->data['user_profile']['name']);
				$_POST['first_name'] = $facebook_info[0];
				$_POST['last_name'] = $facebook_info[1];
				$_POST['username'] = $this->data['user_profile']['email'];
				$_POST['useremail'] = $this->data['user_profile']['email'];

				//$_POST['conform-email'] = $this->data['user_profile']['email'];

			} catch (FacebookApiException $e) {

				$user = null;
			}

		} else {
			// Solves first time login issue. (Issue: #10)
			//$this->facebook->destroySession();
		}

		if ($user) {
			$this->data['logout_url'] = site_url('signup/fb_logout'); // Logs off application
		} else {
			$this->session->unset_userdata("FacebookID");
			$this->data['login_url'] = $this->facebook->getLoginUrl(array(
				'redirect_uri' => site_url('signup/index'),
				'scope' => array("email") // permissions here

			));

		}

		$this->load->helper('string');

		if ($this->session->userdata('user_id') != '') {
			redirect('dashboard', 'refresh');
		}

		$this->data['title'] = 'Sign Up';
		$this->form_validation->set_rules("first_name", "First Name", "trim|required|max_length[100]");
		$this->form_validation->set_rules("terms_conditions", "Terms & Condition", "trim|required|max_length[100]");
		$this->form_validation->set_rules("last_name", "Last Name", "trim|required|max_length[100]");
		//$this->form_validation->set_rules("username", "User Name", "trim|required|is_unique[user.username]|max_length[100]");	
		$this->form_validation->set_rules("useremail", "Email", "trim|required|valid_email|is_unique[user.UserEmail]|matches_str_ci[conform-email]|max_length[100]");
		$this->form_validation->set_rules('conform-email', 'Email confirmation', 'required|trim');
		$this->form_validation->set_rules("phone_number", "Phone Number", "trim|required|max_length[100]");

		$recaptchaResponse = $this->input->post('g-recaptcha-response');
		if(isset($recaptchaResponse)){
			
			$this->form_validation->set_rules("g-recaptcha-response", "g-captcha-error", "required");
			$this->data['error_message'] = 'Please complete the reCAPTCHA challenge.';
		}

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('signup/index', $this->data);

		} else {
			
			//================ added new-google captcha============================

			$recaptchaResponse = $this->input->post('g-recaptcha-response');
			// $recaptchaResult = $this->checkReCaptcha($recaptchaResponse);
			
			$ip = $_SERVER['REMOTE_ADDR']; 

			$url = "https://www.google.com/recaptcha/api/siteverify?secret=6LfBDYcpAAAAANwXcKc1OpUeBrcz4kbwnq3O81ZE&response=$recaptchaResponse&remoteip=$ip";
			$verifyResponse = file_get_contents($url, false, $context);
			$recaptchaResult = json_decode($verifyResponse, true);

			if ($recaptchaResult['success'] == false) 
			{
				$this->data['error_message'] = 'Please complete the reCAPTCHA challenge.';
				$this->load->view('signup/index', $this->data);
			}
			//================== added new-google captcha=========================
		

			//pr($phone_number_explode);
			//USER_STATUS_APPROVE

			if ($this->input->post('useremail') && $this->input->post('useremail')) {

				if ($this->session->userdata("FacebookID")) {
					$status = USER_STATUS_APPROVE;
					$urlRedirect = 'set_details';

				} else {
					$status = USER_STATUS_PENDING;
					$urlRedirect = 'confirmation';
				}

				$UserData = array(

					'Username' => strtolower($this->input->post('useremail')),
					'UserEmail' => strtolower($this->input->post('useremail')),
					'Status' => USER_STATUS_PENDING,
					//'UserRoleID'=>USER_ROLE_FREE_USER,
					'UserRoleID' => USER_ROLE_FREE_PROFESSIONAL,
					'CreatedBy' => SYSTEM_CREATED_BY,
					'CreatedAt' => date($this->config->item('sitedatedbtimerev')),
					'UpdatedBy' => SYSTEM_UPDATED_BY
				);

				//pr($UserData); die;
				$User = $this->UniversalModel->save(TABLE_USER, $UserData); // Save person Info 
				//$this->savePersonInfo($User);
				$first_name = $this->input->post('first_name');
				$last_name = $this->input->post('last_name');

				// Save profile					
				$profileData = array(

					'UserID ' => $User,
					'FirstName' => $first_name,
					'LastName ' => $last_name
				);

				$this->db->query('SET FOREIGN_KEY_CHECKS=0');
				$profile = $this->UniversalModel->save(TABLE_PROFILE, $profileData);
				$this->db->query('SET FOREIGN_KEY_CHECKS=1');
				$this->createCompany($User, $profile);
				$this->session->set_userdata('signup_user_id', $User);
				$this->session->set_userdata('UserFirstName', $first_name);
				$this->session->set_userdata('UserLastName', $last_name);

				// Save Code Confirmation

				// Save Facebook Profile Image

				$FacebookProfileImage = $this->data['user_profile']['picture']['data']['url'];

				if ($FacebookProfileImage != "") {

					$userInfo = array(

						'Name' => $FacebookProfileImage,
						'Filepath' => $FacebookProfileImage,
						'CreatedBy' => $User,
						'UpdatedBy' => $User,
						'UserID' => $User
					);

					$userImageID = $this->UniversalModel->save(TABLE_USER_IMAGE, $userInfo);

					$UpdateDefaultProfile = array(
						'ProfileImage' => $userImageID
					);

					$this->UniversalModel->save(TABLE_PROFILE, $UpdateDefaultProfile, 'ID', $profile);
				}

				if ($urlRedirect == "confirmation") {

					// $defautConfirmationCode = '571V7TS8'; //random_string('alnumCap', 8);

					$defautConfirmationCode = strtoupper(random_string('alnum', 8));

					$CodeConfirmation = array(

						'UserID ' => $User,

						'Code' => $defautConfirmationCode,

						'CreatedAt' => date($this->config->item('sitedatedbtimerev'))

					);

					$CodeConfirmationID = $this->UniversalModel->save(TABLE_USER_CODE, $CodeConfirmation);

					//24 Jan 2018 removed logo  <img src="'.$Logo.'"  border=0/><br/><br/>'.'

					//$Logo = base_url()."themes/default/assets/images/logo1.png";

					$Logo = "https://jobcapper.com/themes/default/assets/images/logo1.png";
	
					$email_text = ' <img src='.$Logo.' alt="Logo" border="0" style="display: block; max-width: 100%;" /><br></br>
						<table width="50%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
							  <tr>
								<td style="font-family:Arial; font-size:13px; color: #787189">Hello ' . ucfirst($this->input->post('first_name')) . ' ,<br><br>We need to make sure you are human. Please verify your email and get started using your JobCapper account. <br><br>	
								Email Confirmation Code  :  ' . $defautConfirmationCode . '<br><br>

								 <br><br><a href="' . site_url() . 'signup/confirmation?confirmation_code=' . $defautConfirmationCode . '" target="_blank">Verify Your Account</a><br/><br><br/><br><b>Thanks</b><br/><b>Job Capper Team</b><br/></td>

							  </tr>
							</table>';



					/*$config = array(
						'mailtype'  => 'html', 
						'charset'   => 'iso-8859-1'
					);*/


// echo "if"; die;
                    // Try Gmail API first using service-account.json. Fallback to SMTP.
                        $targetEmail = $this->input->post('useremail');
                        $send_ok = false;
                        $this->load->library('GmailApiMailer');
                        if (class_exists('GmailApiMailer')) {
                            try {
                                $send_ok = $this->gmailapimailer->send(
                                    $targetEmail,
                                    'Verify your email',
                                    $email_text,
                                    SITE_FROM_EMAIL,
                                    defined('SITE_NAME') ? SITE_NAME : 'JobCapper',
                                    SITE_FROM_EMAIL
                                );
                            } catch (Exception $e) {
                                log_message('error', 'GmailApiMailer exception: ' . $e->getMessage());
                                $send_ok = false;
                            }
                        }

                        if (!$send_ok) {
                            $config = smtp_mail_config();
                            $this->load->library('email');
                            $this->email->set_newline("\r\n");
                            $this->email->initialize($config);
                            $this->email->from(SITE_FROM_EMAIL, defined('SITE_NAME') ? SITE_NAME : 'JobCapper');
                            $this->email->to($targetEmail);
                            $this->email->subject('Verify your email');
                            $this->email->message($email_text);
                            $send_ok = $this->email->send();
                            if (!$send_ok) {
                                log_message('error', 'Signup SMTP email send failed: ' . print_r($this->email->print_debugger(array('headers','subject')), true));
                            }
                        }

						// // Send the email
						// if ($this->email->send()) {
						// 	echo 'Email sent successfully.';
						// } else {
						// 	echo 'Error sending email: ' . $this->email->print_debugger();
						// }

					// die("=======================================");

					// $config = smtp_mail_config();

					// $this->load->library('email', $config);
					// $this->email->set_newline("\r\n");
					// $this->email->initialize($config);

					// /* $this->load->library('email');
					// $this->email->set_newline("\r\n");
					// $this->email->initialize($config); */

					// $this->email->from(SITE_FROM_EMAIL, SITE_NAME);
					// $this->email->to($this->input->post('useremail'));
					// $this->email->subject('Verify your email');
					// $this->email->message($email_text);
					// // $this->email->send();
					// // Send the email
					// if ($this->email->send()) {
					// 	echo 'Email sent successfully.';
					// } else {
					// 	echo 'Error sending email: ' . $this->email->print_debugger();
					// }

					//$this->session->set_flashdata('message_success','Your information was received.  JobCapper needs to authenticate your email address. You should receive an email containing a confirmation code within a few minutes.  Click the link contained in the email or enter the confirmation code below');

					if ($_POST['signup_type'] == 'free') {

						//pr($this->session->all_userdata());
						if ($_GET['debug'] == 1) {
							echo $profile;
							die;
						}

					}

					/*Bye pass confirmation code

					$confirmation_code_data = $this->UniversalModel->getRecord(TABLE_USER_CODE,array('Code'=>$defautConfirmationCode));
					$userID = $confirmation_code_data->UserID;
					$UserData = array(								
						'Status'=>USER_STATUS_APPROVE
					);

					$this->UniversalModel->save(TABLE_USER,$UserData,'ID',$userID);
					$this->session->set_userdata('signup_user_id',$userID);						
					$userInfo = $this->UserModel->getUserRowByUserID($userID);
					$this->session->set_userdata('UserFirstName',$userInfo['FirstName']);
					$this->session->set_userdata('UserLastName',$userInfo['LastName']);
					$this->session->set_userdata('UserLastName',$userInfo['LastName']);
					$this->db->where(array('UserID'=>$userID));
					$this->db->delete(TABLE_USER_CODE); 		
					redirect('set-details');

					Bye pass confirmation code*/
					redirect('confirmation', 'refresh');
					//redirect('set-details','refresh');

				} else {
// echo "else"; die;
					redirect('set-details', 'refresh');
				}
			}
		}
	}


	/**
	* Function Name - fb_logout()
	* Function Description - Facebook Logout
	*/

	public function fb_logout()
	{
		$this->load->library('facebook');



		// Logs off session from website

		$this->facebook->destroySession();

		// Make sure you destory website session as well.



		redirect('signup/index');

	}

	/**

				   * Function Name - update_profile_image()

				   * Function Description - Update Profile image

				   */



	public function confirmation()
	{

		$userID = $this->session->userdata('signup_user_id');

		$usergetdetail = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $userID));

		$code_data = $this->UniversalModel->getRecord(TABLE_USER_CODE, array(), array('ID', 'DESC'));

		// pr($code_data);die;



		if ($this->session->userdata('user_id')) {

			redirect('dashboard');

		}

		$this->data['title'] = 'Confirmation';

		/*pr($this->input->get);

										 pr($this->input->post); die;*/

		if ($this->input->post('confirmation_code')) {

			$confirmation_code_data = $this->UniversalModel->getRecord(TABLE_USER_CODE, array('Code' => $this->input->post('confirmation_code')), array('ID', 'DESC'));
			//echo $this->db->last_query();exit;

			$user_detail = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $confirmation_code_data->UserID));

			if (!empty($user_detail) && ($user_detail->Status == USER_STATUS_APPROVE)) {
				if ($user_detail->Password == '') {

					$userID = $confirmation_code_data->UserID;

					$this->session->set_userdata('signup_user_id', $userID);

					$userInfo = $this->UserModel->getUserRowByUserID($userID);

					$this->session->set_userdata('UserFirstName', $userInfo['FirstName']);

					$this->session->set_userdata('UserLastName', $userInfo['LastName']);

					$this->session->set_userdata('UserLastName', $userInfo['LastName']);

					redirect('set-details');

				} else {
					$this->session->set_flashdata('message', 'You are already registered. please login');

					redirect('login', 'refresh');
				}

			} elseif ($confirmation_code_data->ID == '') {

				$this->session->set_flashdata('error_confirmation_code', 'Invalid Confirmation Code!');

				redirect('confirmation');

			} else {



				$userID = $confirmation_code_data->UserID;

				$UserData = array(

					'Status' => USER_STATUS_APPROVE

				);



				$this->UniversalModel->save(TABLE_USER, $UserData, 'ID', $userID);

				$this->session->set_userdata('signup_user_id', $userID);

				$userInfo = $this->UserModel->getUserRowByUserID($userID);

				$this->session->set_userdata('UserFirstName', $userInfo['FirstName']);

				$this->session->set_userdata('UserLastName', $userInfo['LastName']);

				$this->session->set_userdata('UserLastName', $userInfo['LastName']);



				/*$this->db->where(array('UserID'=>$userID));

																			   $this->db->delete(TABLE_USER_CODE); */



				redirect('set-details');



			}

		} else {

			$this->form_validation->set_rules("confirmation_code", "Confirmation Code", "trim|required|callback_check_confirmationcode");

			if ($this->form_validation->run() == FALSE) {

				// echo 'sdf';			pr($this->data); die;

				$this->load->view('signup/confirmaton-code', $this->data);

			} else {

				$confirmation_code_data = $this->UniversalModel->getRecord(TABLE_USER_CODE, array('Code' => $this->input->post('confirmation_code'), 'UserID' => $code_data->UserID));

				// pr($confirmation_code_data); die;



				if ($confirmation_code_data->ID == '') {

					$this->session->set_flashdata('error_confirmation_code', 'Invalid Confirmation Code! Please enter valid confirmation code');

					redirect('confirmation');

				} else {

					$userID = $confirmation_code_data->UserID;

					$UserData = array(

						'Status' => USER_STATUS_APPROVE

					);

					$this->UniversalModel->save(TABLE_USER, $UserData, 'ID', $userID);

					$this->session->set_userdata('signup_user_id', $userID);

					$userInfo = $this->UserModel->getUserRowByUserID($userID);

					$this->session->set_userdata('UserFirstName', $userInfo['FirstName']);

					$this->session->set_userdata('UserLastName', $userInfo['LastName']);

					$this->db->where(array('UserID' => $userID));

					$this->db->delete(TABLE_USER_CODE);

					redirect('set-details');

					//$this->session->set_userdata('signup_user_id',$userID);

				}



			}





		}





	}



	/**

				   * Function Name - check_confirmationcode()

				   * Function Description - Check Confirmation Code

				   */

	public function check_confirmationcode()
	{

		if ($this->session->userdata('user_id')) {

			redirect('dashboard');

		}

		$confirmation_code = $this->input->get('confirmation_code');

		if ($confirmation_code != "") {

			$confirmation_code_data = $this->UniversalModel->getRecord(TABLE_USER_CODE, array('Code' => $confirmation_code));

			if ($confirmation_code_data->ID == '') {

				$this->form_validation->set_message('check_confirmationcode', 'Invalid Confirmation Code!');

				return false;

			}

		}



	}













	/**

				   * Function Name - set_details()

				   * Function Description - set Password and User Role

				   */







	public function set_details()
	{

// echo "setdteials"; die;

		if ($this->session->userdata('signup_user_id') == '') {

			$this->session->set_flashdata('message', 'Your session has expired.  Please log in.');

			redirect('login');

		}

		if ($this->session->userdata('user_id')) {

			redirect('dashboard');

		}

		// pr($this->session->userdata); die;

		$this->data['title'] = 'Set Details';

		$profileCategoriesData = $this->UserModel->getProfileCategories();

		$this->data['profileCategories'] = $profileCategoriesData;

		$profileInfo = $this->UserModel->getUserPersonInfoByUserID($this->session->userdata('signup_user_id'));



		$this->data['profileInfo'] = $profileInfo;

		$cardRecord = $this->UserModel->ProfileBusinessCard($profileInfo['ProfileID']);

		$this->data['cardRecord'] = $cardRecord;

		$cardAddress = '';

		if ($cardRecord['AddressLine1'] != "") {

			//$cardAddress.=$cardRecord['AddressLine1'].",";

		}

		if ($cardRecord['AddressLine2'] != "") {

			//$cardAddress.=$cardRecord['AddressLine2'].",";

		}
		if ($cardRecord['City'] != "") {

			$cardAddress .= $cardRecord['City'] . ",";

		}

		if ($cardRecord['State'] != "") {

			$cardAddress .= $cardRecord['State'] . ",";

		}

		if ($cardRecord['Zip'] != "") {

			//$cardAddress.=$cardRecord['Zip'];

		}

		$cardAddress = rtrim($cardAddress, ",");

		$this->data['cardAddress'] = $cardAddress;

		// pr($profileInfo);die;

		$this->form_validation->set_rules('password', 'password', 'required|trim|min_length[8]|matches[confirm_password]|password_check[1,1,1]');

		$this->form_validation->set_rules('confirm_password', 'password confirmation', 'required|trim');

		//$this->form_validation->set_rules('num_keys', 'Keys', 'required|callback_numcheck');

		//$this->form_validation->set_rules('num_location', 'Location', 'required|callback_numcheck');

		//$this->form_validation->set_rules('company', 'Comapny', 'required');

		if ($this->input->post('ref_number')) {

			$this->form_validation->set_rules('ref_number', 'Reference Number', 'trim|callback_checkRefenceNumber');

		}



		//$this->form_validation->set_rules('gender', 'Gender', 'required|trim');

		//$this->form_validation->set_rules("user_role", "User Role", "trim|required|max_length[100]");



		if ($this->form_validation->run() == FALSE) {



			$this->load->view('signup/set-details', $this->data);

		} else {







			$salesrep = $this->UniversalModel->getRecord(TABLE_SALES_REP_JOBCAPPER, array('promo_code' => $this->input->post('promo_code_number')), array('rand()'), 1);

			//pr($salesrep);die();

			$userpass = $this->input->post('password');

			//pr($salesrep);die();

			$SignUpUserID = $this->session->userdata('signup_user_id');

			$UserData = array(

				'Password ' => md5($userpass),

				'SalesRepID ' => isset($salesrep->ID) ? $salesrep->ID : '0',

				'sales_rep_jobcapper_promo_code' => $this->input->post('promo_code_number')

			);



			if ($this->input->post('ref_number')) {

				$UserData['ConRefNum'] = $this->input->post('ref_number');

			}



			$userdetail = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $SignUpUserID));





			$User = $this->UniversalModel->save(TABLE_USER, $UserData, 'ID', $SignUpUserID);

			$Logo = base_url() . "themes/default/assets/images/logo1.png";

			$email_text = '

				<table width="50%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">

					  <tr>

						<td style="font-family:Arial; font-size:13px; color: #787189"><img src="' . $Logo . '"  border=0/><br/><br/>' . 'Hello ' . ucfirst($profileInfo['FirstName']) . ' ,<br><br> These are your Login credential details you have set. <br><br>	

						

						Email Id  :  ' . $profileInfo['UserEmail'] . '<br><br>

						Password  :  ' . $userpass . '<br><br>

						<br><br/><br><b>Thanks</b><br/><b>Job Capper Team</b><br/></td>

					  </tr>

					</table>';



			/*$config = array(

																	'mailtype'  => 'html', 

																	'charset'   => 'iso-8859-1'

																	//'charset'   => 'utf-8'

																	);

															// The mail sending protocol.

															$config['protocol'] = 'smtp';

															$config['smtp_crypto'] = 'tls';

															// SMTP Server Address for Gmail.

															$config['smtp_host'] = 'ssl://smtp.googlemail.com';

															// SMTP Port - the port that you is required

															$config['smtp_port'] = '465';

															// SMTP Username like. (abc@gmail.com)

															$config['smtp_user'] = 'supportjc@jobcapper.com';

															// SMTP Password like (abc***##)

															$config['smtp_pass'] = 'Admin123!*';*/

			// Load email library and passing configured values to email library

			$config = smtp_mail_config();

			$this->load->library('email', $config);

			$this->email->set_newline("\r\n");

			$this->email->initialize($config);



			//$this->email->set_header('MIME-Version', '1.0; charset=utf-8');

			//$this->email->set_header('Content-type', 'text/html');

			/* $this->load->library('email');

															$this->email->set_newline("\r\n");

															$this->email->initialize($config); */

			$this->email->from(SITE_FROM_EMAIL, SITE_NAME);

			$this->email->to($profileInfo['UserEmail']);

			$this->email->subject('Jobcapper Login Credentials');

			$this->email->message($email_text);

			$this->email->send();



			if ($_SERVER['REMOTE_ADDR'] != '111.93.59.94') {
				$PhpBBUSerId = $this->user_add_phpbb($userdetail->UserEmail, $userdetail->Username, $userpass, 2,$SignUpUserID);
				if(isset($PhpBBUSerId) && !empty($PhpBBUSerId)){
					$PhpBBUSerData = [
						'phpbbUserId'=>$PhpBBUSerId
					];
					$this->UniversalModel->save(TABLE_USER, $PhpBBUSerData, 'ID', $SignUpUserID);
				}

			}











			if ($profileInfo['ProfileID'] != "" && $profileInfo['ProfileID'] != NULL) {

				$profileCategories = $this->input->post('profileCategories');

				$profileCatIds = '0,';

				if (isset($profileCategories) && is_array($profileCategories) && count($profileCategories) > 0) {

					foreach ($profileCategories as $key => $val) {

						if ($val == 'on') {

							$profileCatIds .= $key . ',';

						}

					}

					$profileCatIds = rtrim($profileCatIds, ",");

				}

				$CustomLine = json_encode($this->input->post('CustomLine'));				/*$ProfileData = array(

'LinkedIn'=>$this->input->post('LinkedIn'),

'Twitter'=>$this->input->post('Twitter'),

'Facebook'=>$this->input->post('Facebook'),

'Website'=>$this->input->post('website'),

'Gender'=>$this->input->post('gender'),

'CustomLine'=>$CustomLine,

'ProfileCategories'=>$profileCatIds,

'Biography'=>$this->input->post('Biography'),

);	*/

				$ProfileData = array(

					'CustomLine' => $CustomLine,

					'ProfileCategories' => $profileCatIds

				);

				$this->UniversalModel->save(TABLE_PROFILE, $ProfileData, "ID", $profileInfo['ProfileID']);



				//redirect('signup/plans', 'refresh');



				$signupUserData = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $SignUpUserID));



				$signupRiskExpire = date($this->config->item('sitedatedbrev'), strtotime($signupUserData->CreatedAt) + (24 * 3600 * 30));

				$this->setRiskFreeTrial($signupRiskExpire, $SignUpUserID);



				//internal method for set risk trial

				//$this->UniversalModel->save(TABLE_USER,array("UserRoleID"=>USER_ROLE_FREE_PROFESSIONAL),"ID",$SignUpUserID);

				// $subscription = array();

				// $curDateTime=date('m-d-Y h:i:s');

				// $subscription['UserID'] = $SignUpUserID;

				// $subscription['SubscriptionPaymentID'] = Null;

				// $subscription['StartDate'] = $curDateTime;

				// $subscription['EndDate'] = date('m-d-Y', strtotime('+1 months'));

				// $subscription['CreatedBy'] = $SignUpUserID;

				// $subscription['UpdatedBy'] = $SignUpUserID;

				/* $subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);

																			   saveKeysLocation($subscriptionID,$this->input->post('num_keys'),$this->input->post('num_location')); */

				//create entry in db tables - (subscription date to the next month)Subscription, subscription_payment, subscription_package



				$latestsubscriptionID = $this->createSubscription($SignUpUserID);

				$subscriptionPackage = array();

				$subscriptionPackage['SubscriptionID'] = $latestsubscriptionID;

				$subscriptionPackage['SubscriptionPlanID'] = FREE_PROFESSIONAL_LOCATION_ID;

				$subscriptionPackage['Quantity'] = '1';

				$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);

				// When user signs up for the first time then while creating the subscription payment use success status as 0 as user haven't paid yet.
				$this->createSubscriptionPayment($SignUpUserID, $latestsubscriptionID, 0);

				//change UserRoleID to 7(Free Professional)

				$this->UniversalModel->save(TABLE_USER, array('UserRoleID' => USER_ROLE_FREE_PROFESSIONAL), "ID", $SignUpUserID);

				$this->session->set_userdata('UserRoleID', USER_ROLE_FREE_PROFESSIONAL);



				// if ($this->session->userdata('UserRoleID') != USER_ROLE_ADMINISTRATOR ) {

				// 	$this->UniversalModel->save(TABLE_USER, array('UserRoleID' => USER_ROLE_FREE_PROFESSIONAL ), "ID", $userID);

				// 	$this->session->set_userdata('UserRoleID', USER_ROLE_FREE_PROFESSIONAL);

				// }


				redirect('signup/confirm_account', 'refresh');

			} else {



				redirect('set-details', 'refresh');

			}

		}



	}



	/*

					   @developer:-jasmaninder

					   @date:-21-April-2016

					   @method:-setRiskFreeTrial

					   @Description:-For setting risk free trial expiration

					   @params:-($expireDate(expiration date),$id(user id))

				   */

	function setRiskFreeTrial($expireDate, $id)
	{

		$UserData['RiskTrailExpire'] = $expireDate;

		$expireDateSetted = $this->UniversalModel->save(TABLE_USER, $UserData, 'ID', $id);

		if ($expireDateSetted) {

			return true;

		}

	}









	public function plans()
	{



		$this->load->model('SubscriptionModel', 'SubscriptionModel');

		$subscriptionPlans = $this->SubscriptionModel->getSubscriptionPlan();

		$this->data['subscriptionPlans'] = $subscriptionPlans;

		if ($this->input->post('planID')) {



			$planID = $this->input->post('planID');

			$planInfo = $this->SubscriptionModel->getPlanInfo($planID);

			$PlanPrice = $planInfo['Price'];



			if (ACTIVE_PAYMENT_CREDIT_CARD_PROCESSOR == 'PAYPAL') {



				$this->payment();



			} elseif (ACTIVE_PAYMENT_CREDIT_CARD_PROCESSOR == 'AUTHORIZED') {



				$this->authorized_payment();

			} else {

				redirect('index');

			}

			//$this->payment();	

			//$this->authorized_payment();	

			$this->data['planInfo'] = $planInfo;

		}



		$this->load->view('signup/plans', $this->data);

	}



	public function skills_set()
	{





		$profileCategoriesData = $this->UserModel->getProfileCategories();



		$profileCategories = array();

		foreach ($profileCategoriesData as $cat) {

			if ($cat['Parent'] && array_key_exists($cat['Parent'], $profileCategories)) {

				$profileCategories[$cat['Parent']]['ChildCategories'][] = $cat;

			} else {

				$profileCategories[$cat['ID']] = $cat;

			}

		}

		$this->data['profileCategories'] = $profileCategories;

		//$this->data['profileCategories'] = $profileCategoriesData;

		$profileInfo = $this->UserModel->getUserPersonInfoByUserID($this->session->userdata('signup_user_id'));

		$ProfileImage = $this->UserModel->getProfileImageByUserID($this->session->userdata('signup_user_id'));

		$this->data['ProfileImage'] = $ProfileImage;



		$this->form_validation->set_rules('first_name', 'first name', 'required|trim');



		if ($this->form_validation->run() == FALSE) {

			$this->load->view('signup/skills_set', $this->data);

		} else {

			//pr($_POST);die;

			if ($profileInfo['ProfileID'] != "" && $profileInfo['ProfileID'] != NULL) {

				$profileCategories = $this->input->post('profileCategories');

				$profileCatIds = '0,';

				$ParentCatProfile = $this->input->post('ParentCatProfile');

				if (isset($ParentCatProfile) && is_array($ParentCatProfile) && count($ParentCatProfile) > 0) {

					foreach ($ParentCatProfile as $key => $val) {

						if ($val == 'yes') {

							$profileCatIds .= $key . ',';

						}

					}

				}

				if (isset($profileCategories) && is_array($profileCategories) && count($profileCategories) > 0) {

					foreach ($profileCategories as $key => $val) {

						if ($val == 'on') {

							$profileCatIds .= $key . ',';

						}

					}

					$profileCatIds = rtrim($profileCatIds, ",");

				}

				$CustomLine = json_encode($this->input->post('CustomLine'));

				$ProfileData = array(

					'CustomLine' => $CustomLine,

					'ProfileCategories' => $profileCatIds

				);

				$this->UniversalModel->save(TABLE_PROFILE, $ProfileData, "ID", $profileInfo['ProfileID']);

				redirect('signup/plans', 'refresh');

			} else {



				redirect('signup/skills_set', 'refresh');

			}



		}



	}

	function paymethod($planID = '')
	{

		if ($this->session->userdata('user_id')) {

			redirect('dashboard');

		}



		if ($planID == "") {

			redirect('subscriptions');

		}

		if ($planID == SUBSCRIPTION_FREE_USER_PLAN) {

			$SignUpUserID = $this->session->userdata('signup_user_id');

			$result = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $SignUpUserID));

			if ($result) {

				$this->session->set_userdata('user_id', $SignUpUserID);

				$this->session->set_userdata('user_name', $result->Username);

				$this->session->set_userdata('UserRoleID', $result->UserRoleID);

				$this->session->set_userdata('CompanyID', FREE_USER_COMPANY);

				$CompanyID = $this->session->userdata('CompanyID');

				$PersonID = $this->session->userdata('PersonID');

				$UserRoleID = $this->session->userdata('UserRoleID');

				$user_id = $this->session->userdata('user_id');

				$this->checkUserAuthorizePermission($CompanyID, $PersonID, $UserRoleID, $user_id);

				$this->setUserAccess($this->session->userdata('signup_user_id'));

				//$this->session->unset_userdata('signup_user_id');

				redirect('profile', 'refresh');

			}

		}

		$planInfo = $this->SubscriptionModel->getPlanInfo($planID);

		$this->data['planInfo'] = $planInfo;

		$this->load->view('signup/plan_info', $this->data);

	}



	/**

				   * Function Name -  FreeUser()

				   * Function Description -FreeUser Plan

				   */



	function freeuser()
	{



		if ($this->session->userdata('user_id')) {

			redirect('profile');

		}

		$freePlanInfo = $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PLAN, array('UserRoleID' => USER_ROLE_FREE_USER));

		$userID = $this->session->userdata('signup_user_id');

		$keyLimit = $freePlanInfo->KeyLimit;

		$PlanID = $freePlanInfo->ID;

		$this->session->set_userdata('UserRoleID', USER_ROLE_FREE_USER);

		$this->session->set_userdata('user_id', $userID);

		$this->companyCheckUser($userID, $PlanID, $keyLimit, $this->session->userdata('CompanyID'));

		$this->setUserAccess($userID);

		$userInfo = $this->UserModel->getUserRowByUserID($userID);

		$this->session->set_userdata('user_name', $userInfo['Username']);

		redirect('profile', 'refresh');



	}







	/**

				   * Function Name -  checkout()

				   * Function Description - Checkout Subscriptions Plan

				   */

	function checkout($planID = '')
	{

		/*if($_POST){

										  $planID = $this->input->post('planID');

									  }

									  

									  $planInfo = $this->SubscriptionModel->getPlanInfo($planID);

									  $PlanPrice = $planInfo['Price'];	

									  $this->payment();	

									  $this->data['planInfo'] = $planInfo;

									  /*if($this->input->post('payoption')=='paypal'){			

										  $this->load->view('signup/paypal-pay',$this->data);		

									  }else {

										  if($this->input->post('creditCardNumber')){			

											  $this->payment();			

										  }		

										  $this->load->view('signup/credit-card-payment',$this->data);

									  }*/

	}

	/**

				   * Function Name - password_check()

				   * Function Description - password_check

				   */

	public function password_check($str)
	{

		if (preg_match('#[0-9]#', $str) && preg_match('#[a-zA-Z]#', $str)) {

			return TRUE;

		}

		return FALSE;

	}

	/**

				   * Function Name - update_profile_image()

				   * Function Description - Update Profile image

				   */

	public function update_profile_image($UserId = '')
	{

		if ($_POST) {

			if ($_FILES['user_profile']['name'] != '' && $UserId != "") {

				$imgName = str_replace(' ', '-', $_FILES['user_profile']['name']);

				$imgName = "Jobcapper-" . time() . $imgName;

				$config['upload_path'] = './assets/UserProfiles/';

				$config['allowed_types'] = 'gif|jpg|png|jpeg';

				$config['create_thumb'] = TRUE;

				$config['maintain_ratio'] = TRUE;

				$config['width'] = 90;

				$config['height'] = 90;

				$config['file_name'] = $imgName;

				$this->load->library('upload', $config);

				$this->upload->initialize($config);

				$result = $this->upload->do_upload('user_profile');

				$this->load->library('image_lib');

				$file_path = $config['upload_path'] . $imgName;

				$img_cfg['image_library'] = 'gd2';

				$img_cfg['source_image'] = $file_path;

				$img_cfg['maintain_ratio'] = TRUE;

				$img_cfg['new_image'] = $config['upload_path'] . 'thumbs/' . $imgName;

				$img_cfg['width'] = 80;

				$img_cfg['quality'] = 100;

				$img_cfg['height'] = 80;

				$this->image_lib->initialize($img_cfg);

				$this->image_lib->resize();

				$userInfo = array(

					'Name' => $imgName,

					'Filepath' => $imgName,

					'CreatedBy' => $UserId,

					'UpdatedBy' => $UserId,

					'UserID' => $UserId

				);

				$userImageID = $this->UniversalModel->save(TABLE_USER_IMAGE, $userInfo);

				$UpdateDefaultProfile = array(

					'ProfileImage' => $userImageID

				);

				$this->UniversalModel->save(TABLE_PROFILE, $UpdateDefaultProfile, 'UserID', $UserId);

			}

		}

	}





	/**

				   * Function Name - savePersonInfo()

				   * Function Description - Save person Information

				   */





	public function savePersonInfo($User)
	{

		// Save Entity for Person

		$entityData = array(

			'CreatedBy' => SYSTEM_CREATED_BY,

			'UpdatedBy' => SYSTEM_UPDATED_BY

		);

		$personEntity = $this->UniversalModel->save(TABLE_ENTITY, $entityData);

		// Save  Person Date

		$PersonData = array(

			'FirstName' => $this->input->post('first_name'),

			'LastName ' => $this->input->post('last_name'),

			'CompanyID' => FREE_USER_COMPANY,

			'EmailAddress' => $this->input->post('useremail'),

			'DateOfHire' => date($this->config->item('sitedatedbrev')),

			'EntityID' => $personEntity,

			'CreatedBy' => SYSTEM_CREATED_BY,

			'UpdatedBy' => SYSTEM_UPDATED_BY

		);

		$PersonID = $this->UniversalModel->save(TABLE_PERSON, $PersonData);



		$this->session->set_userdata('PersonID', $PersonID);





		// Save Company user

		$CompanyUser = array(

			'CompanyID' => FREE_USER_COMPANY,

			'UserID ' => $User,

			'PersonID ' => $PersonID,

			'CreatedBy' => $User,

			'UpdatedBy' => $User

		);

		$this->UniversalModel->save(TABLE_COMPANY_USER, $CompanyUser);

	}

	/**

				   * Function Name - update_profile_image_temp()

				   * Function Description - Update Profile Temp Image

				   */

	public function update_profile_image_temp()
	{

		if ($_POST) {

			if ($_FILES['user_profile']['name'] != '') {

				$imgName = str_replace(' ', '-', $_FILES['user_profile']['name']);

				$imgName = "Jobcapper-" . time() . $imgName;

				$config['upload_path'] = './assets/jobstemp/';

				$config['allowed_types'] = 'gif|jpg|png|jpeg';

				$config['create_thumb'] = TRUE;

				$config['maintain_ratio'] = TRUE;

				$config['width'] = 90;

				$config['height'] = 90;

				$config['file_name'] = $imgName;

				$this->load->library('upload', $config);

				$this->upload->initialize($config);

				$result = $this->upload->do_upload('user_profile');

				$this->load->library('image_lib');

				$file_path = $config['upload_path'] . $imgName;

				$img_cfg['image_library'] = 'gd2';

				$img_cfg['source_image'] = $file_path;

				$img_cfg['maintain_ratio'] = TRUE;

				$img_cfg['new_image'] = $config['upload_path'] . 'thumbs/' . $imgName;

				$img_cfg['width'] = 80;

				$img_cfg['quality'] = 100;

				$img_cfg['height'] = 80;

				$this->image_lib->initialize($img_cfg);

				$this->image_lib->resize();

				$userInformationImageData = array(

					'name' => $imgName,

					'Filepath' => $config['upload_path'],

				);

				$this->session->set_userdata('userinformationimage', $userInformationImageData);

				/* $userInfo = array(	

																					  'Name'=>$imgName,

																					  'Filepath'=>$imgName,

																					  'CreatedBy'=>$UserId,

																					  'UpdatedBy'=>$UserId,

																					  'UserID'=>$UserId

																				  );	

																				  $userImageID =  $this->UniversalModel->save(TABLE_USER_IMAGE,$userInfo);

																				  $UpdateDefaultProfile = array(

																					  'ProfileImage'=>$userImageID

																					  );						$this->UniversalModel->save(TABLE_PROFILE,$UpdateDefaultProfile,'UserID',$UserId); */

			}

		}

	}



	/**

				   * Function Name - update_card_info()

				   * Function Description  -   Update Card infomartion

				   */

	public function update_card_info()
	{



		$data = array();

		if ($this->input->post('first_name')) {

			$data['FirstName'] = $this->input->post('first_name');

			$showString = $data['FirstName'];

		}

		if ($this->input->post('custom_line')) {

			$custom_line_data = array();

			$custom_line_data[] = $this->input->post('custom_line');

			$data['CustomLine'] = json_encode($custom_line_data);

			$showString = $this->input->post('custom_line');
			;

		}

		if ($this->input->post('last_name')) {

			$data['LastName'] = $this->input->post('last_name');

			$showString = $data['LastName'];

		}

		if ($this->input->post('company_name')) {

			$data['CompanyName'] = $this->input->post('company_name');

			$showString = $data['CompanyName'];

		}



		if ($this->input->post('id')) {

			$this->UniversalModel->save(TABLE_PROFILE, $data, 'ID', $this->input->post('id'));

			echo $showString;

		}

	}

	/**

				  * Function Name -  authorized_payment()

				  * Function Description - Authorized.net Payment 

				  */

	function authorized_payment()
	{



		$planID = $this->input->post("planID");

		$keyAmount = '0';

		$LocationPlanAmount = '0';

		$KeyLimitPlanID = $this->input->post("KeyLimitPlanID");

		$LocationLimitPlanID = $this->input->post("LocationLimitPlanID");

		$keyLimit = 0;

		$planInfo = $this->SubscriptionModel->getPlanInfo($planID);

		$keyLimit = $planInfo['KeyLimit'];





		if ($this->session->userdata('user_id')) {

			$userID = $this->session->userdata('user_id');

			$RegisrationPage = false;



		} elseif ($this->session->userdata('signup_user_id')) {

			$userID = $this->session->userdata('signup_user_id');

			$RegisrationPage = true;

		}



		//$this->free_trail_authorized($planID);

		//die;



		$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);



		$firstName = urlencode($this->input->post('first_name'));

		$lastName = urlencode($this->input->post('last_number'));

		$creditCardType = urlencode($this->input->post('creditCardType'));

		$creditCardNumber = urlencode($this->input->post('creditCardNumber'));

		$expDateMonth = urlencode($this->input->post('expiry_month'));

		$padDateMonth = str_pad($expDateMonth, 2, '0', STR_PAD_LEFT);

		$expDateYear = urlencode($this->input->post('expiry_year'));

		$cvv2Number = urlencode($this->input->post('cvv'));

		$address1 = '';

		$address2 = '';

		$city = '';

		$state = '';

		$zip = '';

		$amount = urlencode($planInfo['Price']);

		$currencyCode = urlencode("USD");

		$myorder["ip"] = $_SERVER['REMOTE_ADDR'];

		$myorder["chargetotal"] = $amount;

		$myorder["cardnumber"] = $creditCardNumber;

		$cc_expires = $padDateMonth . $expDateYear;

		$myorder["cardexpmonth"] = $padDateMonth;

		$myorder["cardexpyear"] = $expDateYear;

		$myorder["cvmindicator"] = "provided";

		$myorder["cvmvalue"] = $cvv2Number;

		$myorder["name"] = '';

		$myorder["company"] = '';

		$myorder["address1"] = '';

		$myorder["address2"] = '';

		$myorder["city"] = '';

		$myorder["state"] = '';

		$myorder["country"] = '';

		$myorder["phone"] = '';

		$myorder["email"] = "";

		$myorder["addrnum"] = '';

		$myorder["zip"] = '';

		$post_url = AUTHORIZED_API_POST_URL;

		$post_values = array(

			// the API Login ID and Transaction Key must be replaced with valid values

			"x_login" => AUTHORIZED_API_LOGIN_KEY,

			"x_tran_key" => AUTHORIZED_API_TRANS_KEY,

			"x_version" => "3.1",

			"x_delim_data" => "TRUE",

			"x_delim_char" => "|",

			"x_relay_response" => "FALSE",

			"x_test_request" => 'TRUE',

			"x_type" => "AUTH_CAPTURE",

			"x_method" => "CC",

			"x_card_num" => $myorder["cardnumber"],

			"x_exp_date" => $cc_expires,

			"x_amount" => $myorder['chargetotal'],

			"x_description" => "Jobcaper Subscription",

			"x_first_name" => $firstName,

			"x_last_name" => $lastName,

			"x_company" => 'Jobcapper',

			"x_address" => '',

			"x_state" => '',

			"x_city" => '',

			"x_zip" => '',

			"x_country" => '',

			"x_phone" => '',

			"x_email" => '',

			"x_cust_id" => '',

		);



		$post_string = "";

		foreach ($post_values as $key => $value) {

			$post_string .= "$key=" . urlencode($value) . "&";

		}

		$post_string = rtrim($post_string, "& ");

		$request = curl_init($post_url);

		curl_setopt($request, CURLOPT_HEADER, 0);

		curl_setopt($request, CURLOPT_RETURNTRANSFER, 1);

		curl_setopt($request, CURLOPT_POSTFIELDS, $post_string); // use HTTP POST to send form data

		curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE);

		$post_response = curl_exec($request);

		curl_close($request); // close curl object



		// This line takes the response and breaks it into an array using the specified delimiting character

		$paymentResponse = explode($post_values["x_delim_char"], $post_response);



		if ($paymentResponse[0] == 1 && $paymentResponse[1] == 1 && $paymentResponse[2] == 1) {

			$this->data['authoRizedData'] = $paymentResponse;

			$subscription_payment_data = array();

			$subscription_payment_data['Amount'] = urldecode($myorder["chargetotal"]);

			//$subscription_payment_data['TransactionID'] = urldecode($response_array[6]);

			$subscription_payment_data['TransactionID'] = urldecode($response_array[6]);

			$subscription_payment_data['CreatedBy'] = $userID;

			$subscription_payment_data['UpdatedBy'] = $userID;

			$subscription_payment_data['Successful'] = 0;

			$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data);

			$subscription = array();

			$subscription['UserID'] = $userID;

			//$subscription['SubscriptionPlanID'] = $this->input->post("planID");

			$subscription['SubscriptionPaymentID'] = $subscription_payment_id;

			if ($GetUserSubscription['EndDate'] != "") {

				$subscription['StartDate'] = $GetUserSubscription['EndDate'];

				$lastSubscriptionDate = $GetUserSubscription['EndDate'];

				$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime("$lastSubscriptionDate +1 month"));

			} else {

				$subscription['StartDate'] = date($this->config->item('sitedatedbtimerev'));

				$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));

			}



			$subscription['CreatedBy'] = $userID;

			$subscription['UpdatedBy'] = $userID;
			;

			$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription);

			$update_user_role = array();

			$update_user_role['UserRoleID'] = $planInfo['UserRoleID'];

			$update_user_role['UpdatedBy'] = $userID;

			// Save Subscription Package





			if ($planID != "") {

				$subscriptionPackage = array();

				$subscriptionPackage['SubscriptionID'] = $subscriptionID;

				$subscriptionPackage['SubscriptionPlanID'] = $planID;

				$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);

			}



			$update_subscription_payment_data = array();

			$update_subscription_payment_data['SubscriptionID'] = $subscriptionID;

			if ($subscription_payment_id != "" && $subscription_payment_id != NULL && $subscription_payment_id != "0") {

				$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $update_subscription_payment_data, 'ID', $subscription_payment_id);



			}

			// 

			$this->UniversalModel->save(TABLE_USER, $update_user_role, 'ID', $userID);

			$this->session->set_userdata('UserRoleID', $update_user_role['UserRoleID']);

			$this->session->set_userdata('user_id', $userID);

			$this->session->set_userdata('subscription_plan_id', $this->input->post("planID"));

			$this->session->set_userdata('UserSubscriptionID', $subscriptionID);

			$this->session->set_userdata('KeyPlanID', $this->input->post("KeyLimitPlanID"));

			$this->companyCheckUser($userID, $subscription['SubscriptionPlanID'], $keyLimit, $this->session->userdata('CompanyID'));

			$this->setUserAccess($this->session->userdata('signup_user_id'));

			$userInfo = $this->UserModel->getUserRowByUserID($userID);

			$this->session->set_userdata('user_name', $userInfo['Username']);

			redirect("signup/confirm_account");

		} else {

			$this->data['authoRizedData'] = $paymentResponse[3];



			//redirect("signup/plans");	

		}

	}

	/**

				   * Function Name -  payment()

				   * Function Description - Paypal Process 

				   */

	function payment()
	{

		//pr($_POST);die;

		if ($this->session->userdata('signup_user_id') == '') {

			redirect('signup');

		}

		$planID = $this->input->post("planID");

		$keyAmount = '0';

		$LocationPlanAmount = '0';

		$KeyLimitPlanID = $this->input->post("KeyLimitPlanID");

		$LocationLimitPlanID = $this->input->post("LocationLimitPlanID");

		$keyLimit = 0;

		$planInfo = $this->SubscriptionModel->getPlanInfo($planID);

		$keyLimit = $planInfo['KeyLimit'];

		if ($KeyLimitPlanID != "") {

			$keyPlanInfo = $this->SubscriptionModel->getPlanInfo($KeyLimitPlanID);

			$keyAmount = $keyPlanInfo['Price'];

			$keyLimit += $keyPlanInfo['KeyLimit'];

		}



		if ($LocationLimitPlanID != "") {

			$LocationPlanInfo = $this->SubscriptionModel->getPlanInfo($LocationLimitPlanID);

			$LocationPlanAmount = $LocationPlanInfo['Price'];



		}

		$userID = $this->session->userdata('signup_user_id');

		$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);

		$paypal_username = PAYPAL_API_USERNAME;

		$paypal_password = PAYPAL_API_PASSWORD;

		$paypal_signature = PAYPAL_API_SIGNATURE;

		$this->load->library('Paypal');

		$firstName = urlencode($this->input->post('first_name'));

		$lastName = urlencode($this->input->post('last_number'));

		$creditCardType = urlencode($this->input->post('creditCardType'));

		$creditCardNumber = urlencode($this->input->post('creditCardNumber'));

		$expDateMonth = urlencode($this->input->post('expiry_month'));

		$padDateMonth = str_pad($expDateMonth, 2, '0', STR_PAD_LEFT);

		$expDateYear = urlencode($this->input->post('expiry_year'));

		$cvv2Number = urlencode($this->input->post('cvv'));

		$address1 = '';

		$address2 = '';

		$city = '';

		$state = '';

		$zip = '';

		$amount = urlencode($planInfo['Price'] + $keyAmount + $LocationPlanAmount);

		$currencyCode = urlencode("USD");

		$paymentAction = urlencode("Sale");

		//$methodToCall 		= 'CreateRecurringPaymentsProfile';	

		$methodToCall = 'DoDirectPayment';

		//CreateRecurringPaymentsProfile 

		$nvpstr = '&PAYMENTACTION=' . $paymentAction . '&AMT=' . $amount . '&CREDITCARDTYPE=' . $creditCardType . '&ACCT=' . $creditCardNumber . '&EXPDATE=' . $padDateMonth . $expDateYear . '&CVV2=' . $cvv2Number . '&FIRSTNAME=' . $firstName . '&LASTNAME=' . $lastName . '&STREET=' . $address1 . '&CITY=' . $city . '&STATE=' . $state . '&ZIP=' . $zip . '&COUNTRYCODE=US&CURRENCYCODE=' . $currencyCode;

		$profileStartDate = date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));

		//$nvpstr.='&PROFILESTARTDATE='.$profileStartDate.'&BILLINGPERIOD=Month&BILLINGFREQUENCY=1&DESC=FitnessMembership';



		$environment = PAYPAL_ENVIROMENT; // or 'beta-sandbox' or live

		$paypalPro = new Paypal($paypal_username, $paypal_password, $paypal_signature, $environment);

		//$resArray 	= $paypalPro->PPHttpPost('CreateRecurringPaymentsProfile', $nvpstr);

		$resArray = $paypalPro->PPHttpPost('DoDirectPayment', $nvpstr);

		$ack = strtoupper($resArray["ACK"]);



		if (stristr($ack, 'SUCCESS') || stristr($ack, 'SUCCESSWITHWARNING')) {

			$amount = '0.00';

			if ($resArray['AMT'] != "") {

				$amount = $resArray['AMT'];

			}



			$this->data['PaypalResponce'] = $resArray;

			$subscription_payment_data = array();

			$subscription_payment_data['Amount'] = urldecode($amount);

			//$subscription_payment_data['TransactionID'] = 'FreeTrial';

			$subscription_payment_data['TransactionID'] = urldecode($resArray['TRANSACTIONID']);

			$subscription_payment_data['CreatedBy'] = $userID;

			$subscription_payment_data['UpdatedBy'] = $userID;

			//$subscription_payment_data['Successful'] = 0;

			$subscription_payment_data['Successful'] = 1;

			$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data);

			$subscription = array();

			$subscription['UserID'] = $userID;

			//$subscription['SubscriptionPlanID'] = $this->input->post("planID");

			$subscription['SubscriptionPaymentID'] = $subscription_payment_id;

			if ($GetUserSubscription['EndDate'] != "") {

				$subscription['StartDate'] = $GetUserSubscription['EndDate'];

				$lastSubscriptionDate = $GetUserSubscription['EndDate'];

				$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime("$lastSubscriptionDate +1 month"));

			} else {

				$subscription['StartDate'] = date($this->config->item('sitedatedbtimerev'));

				$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));

			}



			$subscription['CreatedBy'] = $userID;

			$subscription['UpdatedBy'] = $userID;

			$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription);

			$update_user_role = array();

			$update_user_role['UserRoleID'] = $planInfo['UserRoleID'];

			$update_user_role['UpdatedBy'] = $userID;

			// Save Subscription Package





			if ($planID != "") {

				$subscriptionPackage = array();

				$subscriptionPackage['SubscriptionID'] = $subscriptionID;

				$subscriptionPackage['SubscriptionPlanID'] = $planID;

				$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);

			}



			$update_subscription_payment_data = array();

			$update_subscription_payment_data['SubscriptionID'] = $subscriptionID;

			if ($subscription_payment_id != "" && $subscription_payment_id != NULL && $subscription_payment_id != "0") {

				$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $update_subscription_payment_data, 'ID', $subscription_payment_id);



			}



			$this->UniversalModel->save(TABLE_USER, $update_user_role, 'ID', $this->session->userdata('signup_user_id'));

			$this->session->set_userdata('UserRoleID', $update_user_role['UserRoleID']);

			$this->session->set_userdata('user_id', $this->session->userdata('signup_user_id'));

			$this->session->set_userdata('subscription_plan_id', $this->input->post("planID"));

			$this->session->set_userdata('UserSubscriptionID', $subscriptionID);

			$this->session->set_userdata('KeyPlanID', $this->input->post("KeyLimitPlanID"));

			$this->companyCheckUser($this->session->userdata('signup_user_id'), $subscription['SubscriptionPlanID'], $keyLimit, $this->session->userdata('CompanyID'));

			$this->setUserAccess($this->session->userdata('signup_user_id'));



			$userInfo = $this->UserModel->getUserRowByUserID($userID);

			$this->session->set_userdata('user_name', $userInfo['Username']);

			redirect("signup/confirm_account");

		} else {

			$this->data['PaypalResponce'] = $resArray;					//redirect("signup/plans");	

		}

	}

	/**

				   * Function Name -  paymentconfirmation()

				   * Function Description - Payment Confirmation 

				   */

	function paymentconfirmation()
	{

		$UserSubscriptionInfo = $this->SubscriptionModel->getUserSubscription($this->session->userdata('UserSubscriptionID'));

		$this->data['UserSubscriptionInfo'] = $UserSubscriptionInfo;

		$userplanName = '';

		$userPlanPrice = '';

		$KeyAvaible = '0';

		$KeyAvaiblePrice = '0.00';

		$LocationAvaible = '0';

		$LocationLimitPrice = '0.00';

		foreach ($UserSubscriptionInfo as $record) {

			$userPlanPrice = $record['Price'];

			$KeyAvaible += $record['KeyLimit'];

			/*if($record['UserRoleID']!=NULL && $record['UserRoleID']!=""){				

															 $userplanName = $record['PlanName'];

															 $userPlanPrice = $record['Price'];

															 $KeyAvaible+= $record['KeyLimit'];

															 $LocationAvaible+= $record['LocationLimit'];

														 }

														 if($record['KeyLimit']!=NULL && $record['LocationLimit']=="0" && $record['UserRoleID']==NULL ){

															 $KeyAvaible+= $record['KeyLimit'];

															 $KeyAvaiblePrice = $record['Price'];

															 

															 

														 }

														 if($record['LocationLimit']!=NULL && $record['LocationLimit']!=""){

															 

															 $LocationAvaible+= $record['LocationLimit'];

															 $LocationLimitPrice = $record['Price'];

															 

														 }*/

		}

		$information_data = array();



		$information_data['userplanName'] = $userplanName;

		$information_data['userPlanPrice'] = $userPlanPrice;

		$information_data['KeyAvaible'] = $KeyAvaible;

		$information_data['KeyAvaiblePrice'] = $KeyAvaiblePrice;

		$information_data['LocationAvaible'] = $LocationAvaible;

		$information_data['LocationLimitPrice'] = $LocationLimitPrice;

		$information_data['TotalPrice'] = $LocationLimitPrice + $KeyAvaiblePrice + $userPlanPrice;

		$this->load->view('signup/payment_confirmation', $information_data);

	}



	/**

				   * Function Name -  companyCheckUser()

				   * Function Description - Check Company User

				   */

	function companyCheckUser($userID = '', $PlanID = '', $keyLimit = '0', $companyID = '')
	{

		$companyUserRecord = $this->UniversalModel->getRecord(TABLE_COMPANY_USER, array('UserID' => $userID, 'CompanyID' => $companyID, 'DeletedBy' => NULL));

		if (isset($companyUserRecord->ID) && $companyUserRecord->ID != "") {

			$userInfo = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $userID, 'DeletedBy' => NULL));

			// Save Company

			// $companyInfo = array(

			// 													   'Name'=>$userInfo->Username . ' {'.rand().'}',

			// 													   'Owner'=>$userID,

			// 													   'CreatedBy'=>$userID,

			// 													   'UpdatedBy'=>$userID

			// 													   );				

			// 												   $PaymentSettingData = array();

			// 												   $PaymentSettingData['CommissionOnProfit']=   "0.00"; 

			// 												   $PaymentSettingData['ManagementFee']=   "0.00";

			// 												   $PaymentSettingData['OverheadCosts']=   "0.00";

			// 												   $PaymentSettingData['DrawOnClientPayments']=   "0.00";

			// 												   $PaymentSettingData['DrawOnContractAmount']=   "0.00";

			// 												   $PaymentSettingData['UpdatedBy']= $userID; 

			// 												   $PaymentSettingData['CreatedBy']= $userID;

			// 												   $CompanyPaymentSettings  = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);		

			// 												   $companyInfo['PaymentSettingsID'] = $CompanyPaymentSettings;

			// 												   $companyID =  $this->UniversalModel->save(TABLE_COMPANY,$companyInfo);

															   

			// 												   //$PersonID = 	$this->session->userdata('PersonID');					

			// 												   $userInfo = $this->UserModel->getUserRowByUserID($userID);

			// 												   $entityData = array(

			// 													   'CreatedBy'=>$userID,

			// 													   'UpdatedBy'=>$userID

			// 													   );

			// 												   $personEntity =  $this->UniversalModel->save(TABLE_ENTITY,$entityData);

			// 												   $PersonData = array(	

			// 													   'FirstName'=>$userInfo['FirstName'], 

			// 													   'LastName '=>$userInfo['LastName'],

			// 													   //'PaymentSettingsID'=>$PaymentSettingsID,

			// 													   'CompanyID'=>$companyID,

			// 													   'EmailAddress'=>$userInfo['UserEmail'],

			// 													   'DateOfHire'=> date($this->config->item('sitedatedbrev')),

			// 													   'EntityID'=>$personEntity,

			// 													   'CreatedBy'=>$userID,

			// 													   'UpdatedBy'=>$userID

			// 												   );					

			// 												   $PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);

															   

			// 												   // Save Company					

			// 												   $CompanyUserUpdateData = array(

			// 													   'CompanyID'=>$companyID,

			// 													   'PersonID'=>$PersonID,

			// 													   'UpdatedBy'=>$userID

			// 													   );

			// 												   $this->UniversalModel->save(TABLE_COMPANY_USER,$CompanyUserUpdateData,"ID",$companyUserRecord->ID); 



			// Save Company key 

			if ($keyLimit > 0) {

				for ($companykeyLimit = 1; $companykeyLimit <= $keyLimit; $companykeyLimit++) {

					$CompanyKey = array(

						'CompanyID' => $companyID,

						'KeyOwner' => $userID,

						'IssuedBy' => $userID,

						'IssuedTo' => $userID,

						'CompanyPersonRole' => $this->session->userdata('UserRoleID'),

						'Status' => USER_STATUS_APPROVE,

						'CreatedBy' => $userID,

						'UpdatedBy' => $userID

					);

					$this->UniversalModel->save(TABLE_COMPANY_KEY, $CompanyKey);

				}





			}











			/*$PersonRole = array(

																   'PersonID '=>$PersonID,

																   'CompanyRoleID '=>COMPANY_ROLE_OWNER,	

																   'CreatedBy'=>$User,

																   'UpdatedBy'=>$User

															   );

															   $this->UniversalModel->save(TABLE_PERSON_ROLE,$PersonRole);*/

			$CompanyID = $companyID;

			$UserRoleID = $this->session->userdata('UserRoleID');

			$user_id = $this->session->userdata('user_id');

			$this->checkUserAuthorizePermission($CompanyID, $PersonID, $UserRoleID, $user_id);

		}

	}





	/**

					* Function Name - generateRandomString()

					* Function Description  -   Create Random String 

					*/

	function generateRandomString($length = 10)
	{

		return substr(str_shuffle(str_repeat($x = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length / strlen($x)))), 1, $length);

	}



	/**

					* Function Name - createCompany()

					* Function Description  -   Create Company 

					*/

	public function createCompany($userID = '', $profileID = '', $democompany = false)
	{

		$userInfo = $this->UserModel->getUserRowByUserID($userID);

		$companyInfo = array(

			'Name' => $userInfo['FirstName'] . " " . $userInfo['LastName'],

			'Owner' => $userID,

			'CreatedBy' => $userID,

			'UpdatedBy' => $userID

		);



		if ($democompany == 1) {

			$companyInfo["Name"] = $this->generateRandomString();



		}



		$PaymentSettingData = array();

		$PaymentSettingData['CommissionOnProfit'] = "0.00";

		$PaymentSettingData['ManagementFee'] = "0.00";

		$PaymentSettingData['OverheadCosts'] = "0.00";

		$PaymentSettingData['DrawOnClientPayments'] = "0.00";

		$PaymentSettingData['DrawOnContractAmount'] = "0.00";

		$PaymentSettingData['UpdatedBy'] = $userID;

		$PaymentSettingData['CreatedBy'] = $userID;

		$CompanyPaymentSettings = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS, $PaymentSettingData);

		$companyInfo['PaymentSettingsID'] = $CompanyPaymentSettings;

		$companyID = $this->UniversalModel->save(TABLE_COMPANY, $companyInfo);

		/**************** save account information************/

		$this->createDefaultCompanyAccount($companyID, $userID);

		/**************** save account information************/


		/* Company Preset Data Default */

		$companyPresetData = array();

		$companyPresetData['CompanyID'] = $companyID;

		$companyPresetData['Preset'] = date('Y');

		$companyPresetData['UpdatedBy'] = $userID;

		$companyPresetData['CreatedBy'] = $userID;

		$this->UniversalModel->save(TABLE_COMPANY_PRESET, $companyPresetData);

		/* Save Company Id and Create Person*/

		$this->session->set_userdata('CompanyID', $companyID);

		$this->createPerson($userID, $userInfo, $companyID, $profileID);



		return $companyID;



	}



	/**

					* Function Name - createPerson()

					* Function Description  -   createPerson

					*/

	public function createPerson($userID, $userInfo, $companyID, $profile_id = '')
	{



		if ($userID != "") {

			$entityData = array(

				'CreatedBy' => $userID,

				'UpdatedBy' => $userID

			);

			$personEntity = $this->UniversalModel->save(TABLE_ENTITY, $entityData);



			$PersonData = array(

				'FirstName' => $userInfo['FirstName'],

				'LastName ' => $userInfo['LastName'],

				//'PaymentSettingsID'=>$PaymentSettingsID,

				'CompanyID' => $companyID,

				'EmailAddress' => $userInfo['UserEmail'],

				'DateOfHire' => date($this->config->item('sitedatedbrev')),

				'EntityID' => $personEntity,

				'CreatedBy' => $userID,

				'UpdatedBy' => $userID

			);

			$PersonID = $this->UniversalModel->save(TABLE_PERSON, $PersonData);

			$phone_number = $this->input->post('phone_number');

			if ($PersonID != "" && $phone_number != "") {



				$this->CreatePhoneNumber($PersonID, $phone_number, $userID, $profile_id);

			}







			$this->createCompanyUser($companyID, $userID, $PersonID);

		}

	}

	/**

					* Function Name - CreatePhoneNumber()

					* Function Description  -   create Phone Number

					*/

	function CreatePhoneNumber($PersonID = '', $phone_number = '', $userID = '', $profile_id = '')
	{

		if ($PersonID != "" && $phone_number != "" && $userID != "" && $profile_id != "") {

			$phone_number_replace = str_replace("(", "", $phone_number);

			$phone_number_explode = explode(")-", $phone_number_replace);

			$areaCode = '';

			$phoneNumber = '';

			if ($phone_number_explode[0] != "") {

				$areaCode = $phone_number_explode[0];

			}

			if ($phone_number_explode[1] != "") {

				$phoneNumber = $phone_number_explode[1];

			}

			$phone_number_id = '';

			if ($PersonID != "" && $areaCode != "" && $phoneNumber != "" && $userID != "") {

				$phone_number_data = array(

					'CountryCode' => getCountryCode(),

					'AreaCode ' => $areaCode,

					'Number' => $phoneNumber,

					'PhoneType ' => 'Office',

					'CreatedBy' => $userID,

					'UpdatedBy' => $userID

				);

				$phone_number_id = $this->UniversalModel->save(TABLE_PHONE_NUMBER, $phone_number_data);

			}

			if ($PersonID != "" && $phone_number_id != "" && $userID != "") {

				$personPhoneData = array(

					'PersonID' => $PersonID,

					'PhoneID ' => $phone_number_id,

					'CreatedBy' => $userID,

					'UpdatedBy' => $userID

				);

				$personphone = $this->UniversalModel->save(TABLE_PERSON_PHONE, $personPhoneData);

			}



			if ($phone_number_id != "" && $profile_id != "") {

				$data['PrimaryPhone'] = $phone_number_id;

				$this->UniversalModel->save(TABLE_PROFILE, $data, 'ID', $profile_id);

			}



		}



	}



	/**

					* Function Name - createCompanyUser()

					* Function Description  -   create Company User

					*/



	function createCompanyUser($companyID, $userID, $PersonID)
	{



		if ($companyID != "" && $userID != "" && $PersonID != "") {

			$CompanyUserUpdateData = array(

				'CompanyID' => $companyID,

				'PersonID' => $PersonID,

				'UserID' => $userID,

				'CreatedBy' => $userID,

				'UpdatedBy' => $userID

			);

			$this->UniversalModel->save(TABLE_COMPANY_USER, $CompanyUserUpdateData);



		}

	}









	/**

					* Function Name - add_phone_number()

					* Function Description  -   Show Phone List on Business Card

					*/

	public function add_phone_number()
	{

		//pr($_POST);die;

		$this->load->model('UserModel', 'UserModel');

		$this->load->model('CompanyModel', 'CompanyModel');

		//$company_id = $this->session->userdata('CompanyID');



		$data = array();

		$PersonID = $this->input->post('PersonID');

		$ProfileID = $this->input->post('ProfileID');

		$data['ProfileID'] = $ProfileID;

		$data['PersonID'] = $PersonID;

		$data['PersonPhoneData'] = $this->UserModel->getPersonPhoneData($PersonID);

		$data['PhoneNumber'] = $data['PersonPhoneData'][0]['Number'];

		$data['Areacode'] = $data['PersonPhoneData'][0]['AreaCode'];

		$data['CardPhoneNumber'] = "(" . $data['PersonPhoneData'][0]['AreaCode'] . ")-" . $data['PersonPhoneData'][0]['Number'];



		$data['phoneID'] = $data['PersonPhoneData'][0]['phoneID'];

		//$data['CompanyPhoneData'] = $this->CompanyModel->getCompanyPhoneNumber($company_id);

		$this->load->viewblank('profile/add-phone-number', $data);

	}



	/**

				  * Function Name - card_address()

				  * Function Description  -   Address List on Business Card

				  */

	public function add_card_address()
	{

		$this->load->model('UserModel', 'UserModel');

		$data = array();

		$PersonID = $this->input->post('PersonID');

		$ProfileID = $this->input->post('ProfileID');

		$data['ProfileID'] = $ProfileID;

		$data['PersonID'] = $PersonID;

		$data['AddressList'] = $this->UserModel->getPersonAddress($PersonID);

		$data['Addressline1'] = $data['AddressList'][0]['AddressLine1'];

		$data['Addressline2'] = $data['AddressList'][0]['AddressLine2'];

		$data['City'] = $data['AddressList'][0]['City'];

		$data['State'] = $data['AddressList'][0]['State'];

		$data['Zip'] = $data['AddressList'][0]['Zip'];

		$data['AddressID'] = $data['AddressList'][0]['AddressID'];



		$States = $this->UniversalModel->getRecords(TABLE_STATES, array());

		$data['States'] = $States;

		$this->load->viewblank('profile/add-address', $data);

	}





	/**

				   * Function Name - save_profile_address()

				   * Function Description  -   Save Profile Address

				   */

	public function save_card_address()
	{

		$profile_id = $this->input->post('profile_id');

		$person_id = $this->input->post('PersonID');

		$address_id = $this->input->post('address_id');

		$address_line1 = $this->input->post('address_line1');

		$address_line2 = $this->input->post('address_line2');

		$city = $this->input->post('city');

		$state = $this->input->post('state');

		$zip = $this->input->post('zip');

		$UserId = $this->session->userdata('signup_user_id');

		$data = array();

		if ($address_id != "" && $address_id != 'NULL' && $profile_id != "") {



			$data['PrimaryAddress'] = $address_id;

			$address_data = array(

				'AddressLine1 ' => $address_line1,

				'AddressLine2 ' => $address_line2,

				'City ' => $city,

				'State ' => $state,

				'Zip ' => $zip,

				'UpdatedBy' => $UserId

			);

			$this->UniversalModel->save(TABLE_ADDRESS, $address_data, 'ID', $address_id);

			$this->UniversalModel->save(TABLE_PROFILE, $data, 'ID', $profile_id);



			echo '1';

		} else {



			if ($profile_id != "" && $person_id != "") {

				$address_data = array(

					'AddressLine1 ' => $address_line1,

					'AddressLine2 ' => $address_line1,

					'City ' => $city,

					'State ' => $state,

					'Zip ' => $zip,

					'CreatedBy' => $UserId,

					'UpdatedBy' => $UserId

				);

				$address_id = $this->UniversalModel->save(TABLE_ADDRESS, $address_data);

				// Update data in person phone table

				$person_address_data = array(

					'PersonID' => $person_id,

					'AddressID ' => $address_id,

					'CreatedBy' => $UserId,

					'UpdatedBy' => $UserId

				);

				$person_address = $this->UniversalModel->save(TABLE_PERSON_ADDRESS, $person_address_data);

				$data['PrimaryAddress'] = $address_id;

				$this->UniversalModel->save(TABLE_PROFILE, $data, 'ID', $profile_id);

			}



		}

	}

	/**

				   * Function Name - save_profile_address()

				   * Function Description  -   Save Profile Address

				   */

	public function save_profile_phone()
	{

		$profile_id = $this->input->post('profile_id');

		$person_id = $this->input->post('PersonID');

		$phone_id = $this->input->post('phone_id');

		$phone_number = $this->input->post('phone_number');

		$area_code = $this->input->post('area_code');

		$UserId = $this->session->userdata('signup_user_id');

		$data = array();

		if ($phone_id != "" && $phone_id != 'NULL' && $profile_id != "") {



			$data['PrimaryPhone'] = $phone_id;

			$phone_number_data = array(

				'AreaCode ' => $area_code,

				'Number' => $phone_number,

				'UpdatedBy' => $UserId

			);

			$phone_number_id = $this->UniversalModel->save(TABLE_PHONE_NUMBER, $phone_number_data, 'ID', $phone_id);

			$this->UniversalModel->save(TABLE_PROFILE, $data, 'ID', $profile_id);



			echo '1';

		} else {



			if ($profile_id != "" && $person_id != "") {



				$phone_number_data = array(

					'CountryCode' => getCountryCode(),

					'AreaCode ' => $area_code,

					'Number' => $phone_number,

					'PhoneType' => 'Office',

					'CreatedBy' => $UserId,

					'UpdatedBy' => $UserId

				);

				$phone_number_id = $this->UniversalModel->save(TABLE_PHONE_NUMBER, $phone_number_data);

				// Update data in person phone table

				$person_phone_data = array(

					'PersonID' => $person_id,

					'PhoneID ' => $phone_number_id,

					'CreatedBy' => $UserId,

					'UpdatedBy' => $UserId

				);

				$personphone = $this->UniversalModel->save(TABLE_PERSON_PHONE, $person_phone_data);

				$data['PrimaryPhone'] = $phone_id;

				$this->UniversalModel->save(TABLE_PROFILE, $data, 'ID', $profile_id);

			}



		}

	}



	/**

					* Function Name - get_profile_categories()

					* Function Description  -   get Profile Categories

					*/

	public function get_profile_categories()
	{

		$this->load->model('UserModel', 'UserModel');

		$ProfileID = $this->input->post('ProfileID');

		$profileData = $this->UniversalModel->getRecord(TABLE_PROFILE, array('ID' => $ProfileID));

		$userProfileCategories = $profileData->ProfileCategories;



		$profileCategoriesData = $this->UserModel->getProfileCategories();



		$profileCategories = array();

		foreach ($profileCategoriesData as $cat) {

			if ($cat['Parent'] && array_key_exists($cat['Parent'], $profileCategories)) {

				$profileCategories[$cat['Parent']]['ChildCategories'][] = $cat;

			} else {

				$profileCategories[$cat['ID']] = $cat;

			}

		}

		$data['profileCategories'] = $profileCategoriesData;

		$data['userProfileCategories'] = $userProfileCategories;

		$data['ProfileID'] = $ProfileID;

		$this->load->viewblank('signup/profile-categories', $data);



	}



	/**

				  * Function Name - save_profile_address()

				  * Function Description  -   Save Address on Profile

				  */



	public function save_profile_category()
	{

		$this->load->model('UserModel', 'UserModel');

		$ProfileID = $this->input->post('profile_id');

		$profileCategories = $this->input->post('profileCategories');

		$profileCatIds = '0,';

		if (isset($profileCategories) && is_array($profileCategories) && count($profileCategories) > 0) {

			foreach ($profileCategories as $key => $val) {

				if ($val == 'on') {

					$profileCatIds .= $key . ',';

				}

			}

			$profileCatIds = rtrim($profileCatIds, ",");

			//echo $profileCatIds;

			if ($ProfileID != "") {

				$profileInfo = array(

					'ProfileCategories' => $profileCatIds

				);

				$this->UniversalModel->save(TABLE_PROFILE, $profileInfo, 'ID', $ProfileID);

			}

		}



		//echo $this->db->last_query();die;

		$profileData = $this->UniversalModel->getRecord(TABLE_PROFILE, array('ID' => $ProfileID));

		$userProfileCategories = $profileData->ProfileCategories;

		$userProfileCategories = explode(',', $userProfileCategories);

		$profileCategoriesData = $this->UserModel->getProfileCategories();

		$profileCategories = array();

		foreach ($profileCategoriesData as $cat) {

			$profileCategories[$cat['ID']] = $cat;

		}



		$profile_category_name = array();

		foreach ($profileCategories as $cat) {

			if (in_array($cat['ID'], $userProfileCategories)) {

				if ($cat['ID'] != "1" && $cat['Label'] != "General" && $cat['Label'] != "Specialty") {

					$profile_category_name[] = $cat['Label'];

				}

			}

		}

		$profilecategoryname = array();

		foreach ($profile_category_name as $key => $value) {

			if ($key <= 4) {

				$profilecategoryname[]['Name'] = $value;

			}

		}



		echo json_encode($profilecategoryname);



	}



	/**

				   * Function Name - confirmIPAddress()

				   * Function Description  -   confirm IP Address

				   */

	function confirmIPAddress($value)
	{

		$q = "SELECT Attempts, (CASE when Lastlogin is not NULL and DATE_ADD(Lastlogin, INTERVAL " . TIME_PERIOD . " MINUTE)>NOW() then 1 else 0 end) as Denied " .

			" FROM " . TABLE_SINGUP_ATTEMPTS . " WHERE IP = '$value' ";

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

				   * Function Name - addLoginAttempt()

				   * Function Description  -   add Login Attempt

				   */

	function addLoginAttempt($value)
	{

		// increase number of attempts

		// set last login attempt time if required    

		$q = "SELECT * FROM " . TABLE_SINGUP_ATTEMPTS . " WHERE IP = '$value' ";

		$result = $this->db->query($q);

		$data = $result->first_row('array');

		if ($data) {

			$attempts = $data["Attempts"] + 1;

			if ($attempts == 3) {

				$q = "UPDATE " . TABLE_SINGUP_ATTEMPTS . " SET Attempts=" . $attempts . ", Lastlogin=NOW() WHERE ip = '$value' ";

				$result = $this->db->query($q);

			} else {

				$q = "UPDATE " . TABLE_SINGUP_ATTEMPTS . " SET Attempts=" . $attempts . " WHERE IP = '$value' ";

				$result = $this->db->query($q);

			}

		} else {

			$q = "INSERT INTO " . TABLE_SINGUP_ATTEMPTS . " (Attempts,IP,Lastlogin) values (1, '$value', NOW())";

			$result = $this->db->query($q);

		}

	}

	/**

				 * Function Name - clearLoginAttempts()

				 * Function Description  -   clear Login Attempts

				 */

	function clearLoginAttempts($value)
	{

		$q = "UPDATE " . TABLE_SINGUP_ATTEMPTS . " SET Attempts = 0 WHERE IP = '$value'";

		return $this->db->query($q);

	}



	/**

				* Function Name - check_coupon_code()

				* Function Description  -   check_coupon_code

				*/

	function check_coupon_code()
	{

		$coupenCode = $this->input->post('coupen_code');

		if ($coupenCode != "" && $coupenCode == SIGNUP_COUPON_CODE) {

			echo 'TRUE';

		} else {



			echo 'FALSE';



		}



	}

	/**

				   * Function Name - check_coupon_code()

				   * Function Description  -   check_coupon_code

				   */

	function proceed_coupon_code()
	{

		/*$coupenCode = $this->input->post('coupen_code');		

									  if($coupenCode!="" && $coupenCode == SIGNUP_COUPON_CODE){		

										  echo 'TRUE';

									  }else {

									  

										  echo 'FALSE';

									  

									  }*/

		//pr($_POST);die;



		$planID = $this->input->post("planID");

		$userID = $this->session->userdata('signup_user_id');

		$coupenCode = $this->input->post('coupen_code');

		if ($planID != "" && $userID != "" && $coupenCode != "" && $coupenCode == SIGNUP_COUPON_CODE) {

			$keyLimit = 0;

			$planInfo = $this->SubscriptionModel->getPlanInfo($planID);

			$keyLimit = $planInfo['KeyLimit'];

			$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);

			$subscription_payment_data = array();

			$subscription_payment_data['Amount'] = urldecode('0.00');

			$subscription_payment_data['TransactionID'] = urldecode('');

			$subscription_payment_data['CreatedBy'] = $userID;

			$subscription_payment_data['UpdatedBy'] = $userID;

			$subscription_payment_data['Successful'] = 1;

			$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data);

			$subscription = array();

			$subscription['UserID'] = $userID;

			//$subscription['SubscriptionPlanID'] = $this->input->post("planID");

			$subscription['SubscriptionPaymentID'] = $subscription_payment_id;

			if ($GetUserSubscription['EndDate'] != "") {

				$subscription['StartDate'] = $GetUserSubscription['EndDate'];

				$lastSubscriptionDate = $GetUserSubscription['EndDate'];

				$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime("$lastSubscriptionDate +1 month"));

			} else {

				$subscription['StartDate'] = date($this->config->item('sitedatedbtimerev'));

				$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));

			}



			$subscription['CreatedBy'] = $userID;

			$subscription['UpdatedBy'] = $userID;

			$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription);

			$update_user_role = array();

			$update_user_role['UserRoleID'] = $planInfo['UserRoleID'];

			$update_user_role['UpdatedBy'] = $userID;

			// Save Subscription Package

			if ($planID != "") {

				$subscriptionPackage = array();

				$subscriptionPackage['SubscriptionID'] = $subscriptionID;

				$subscriptionPackage['SubscriptionPlanID'] = $planID;

				$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE, $subscriptionPackage);

			}



			$this->UniversalModel->save(TABLE_USER, $update_user_role, 'ID', $this->session->userdata('signup_user_id'));

			$this->session->set_userdata('UserRoleID', $update_user_role['UserRoleID']);

			$this->session->set_userdata('user_id', $this->session->userdata('signup_user_id'));

			$this->session->set_userdata('subscription_plan_id', $this->input->post("planID"));

			$this->session->set_userdata('UserSubscriptionID', $subscriptionID);

			$this->session->set_userdata('KeyPlanID', $this->input->post("KeyLimitPlanID"));

			$this->companyCheckUser($this->session->userdata('signup_user_id'), $subscription['SubscriptionPlanID'], $keyLimit, $this->session->userdata('CompanyID'));

			$this->setUserAccess($this->session->userdata('signup_user_id'));

			$userInfo = $this->UserModel->getUserRowByUserID($userID);

			$this->session->set_userdata('user_name', $userInfo['Username']);

			echo 'TRUE';

		} else {

			echo 'FALSE';

		}





	}



	/**

				   * Function Name - confirm_account()

				   * Function Description  -   Confirm Account

				   */

	public function confirm_account()
	{

		$States = $this->UniversalModel->getRecords(TABLE_STATES, array());

		$this->data['States'] = $States;

		if ($this->session->userdata('user_id')) {

			//redirect('profile');

		}

		$userID = $this->session->userdata('signup_user_id');

		if ($userID == '') {



			redirect('login');

		}



		$usergetdetail = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $userID));

		//pr($usergetdetail);die();

		$userroleid = $usergetdetail->UserRoleID;

		// $freePlanInfo = $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PLAN,array('UserRoleID'=>$userroleid));

		//updated query for freeplanInfo on 19 Jan, 2018 to get the result where keylimit is not zero as for now it checks results for first data row where keylimit is zero and so user is not able to give key.

		$freePlanInfo = $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PLAN, array('UserRoleID' => $userroleid, 'KeyLimit !=' => 0));

		$keyLimit = $freePlanInfo->KeyLimit;

		$PlanID = $freePlanInfo->ID;

		$this->session->set_userdata('UserRoleID', $userroleid);



		$this->session->set_userdata('user_id', $userID);

		$this->companyCheckUser($userID, $PlanID, $keyLimit, $this->session->userdata('CompanyID'));

		$this->setUserAccess($userID);

		$userInfo = $this->UserModel->getUserRowByUserID($userID);

		$this->session->set_userdata('user_name', $userInfo['Username']);

		$profile = $this->UniversalModel->getRecord(TABLE_PROFILE, array('UserID' => $userID));

		$this->data['FirstName'] = $profile->FirstName;

		$this->load->view('signup/confirm_account', $this->data);



	}

	/**

				   * Function Name - checkRefenceNumber()

				   * Function Description  -   Check Reference Number

				   */

	function checkRefenceNumber($str)
	{

		$field_value = $str;

		if ($this->UserModel->checkRefNumber($field_value)) {

			$this->form_validation->set_message('checkRefenceNumber', 'Reference Number Is not Valid!');

			return false;

		} else {



			return true;

		}

	}



	/**

				   * Function Name - trail_account()

				   * Function Description  -   Free Trail Authorized.net

				   */



	public function trail_account()
	{



		$UserId = $this->session->userdata('user_id');



		$this->switchDB(DBNAME);

		$userdats = $this->UserModel->getUserDetail($UserId);

		$this->switchDB(DBDEMO);



		$userdats = $userdats[0];

		//$demodb = $this->load->database('demodb', true);





		//$userdatsdemo = $this->UserModel->getUserDetail($UserId);



		$userdatsdemo = (array) $this->UniversalModel->getRecord(TABLE_USER, array('Username' => $userdats["Username"]));



		if ($userdatsdemo["ID"] > 0) {

			$this->session->set_flashdata('message', 'User is already exist');

			redirect('dashboard');

		}





		$UserData = array(

			'ID' => $userdats["ID"],

			'Username' => $userdats["Username"],

			'UserEmail' => $userdats["UserEmail"],

			'Password' => $userdats["Password"],

			'Status' => $userdats["UserStatus"],

			'UserRoleID' => USER_ROLE_DEMO, //$userdats["UserRoleID"]

			'CreatedBy' => $userdats["CreatedBy"],

			'UpdatedBy' => $userdats["UpdatedBy"]



		);

		//pr($UserData); die();



		$User = $this->UniversalModel->save(TABLE_USER, $UserData);



		// Save person Info 

		//$this->savePersonInfo($User);





		// Save profile					

		$profileData = array(

			'UserID ' => $User,

			'FirstName' => $userdats["FirstName"],

			'LastName ' => $userdats["LastName"]

		);

		$this->db->query('SET FOREIGN_KEY_CHECKS=0');

		$profile = $this->UniversalModel->save(TABLE_PROFILE, $profileData, NULL, NULL, $demodb);



		$this->db->query('SET FOREIGN_KEY_CHECKS=1');



		$companyId = $this->createCompany($User, $profile, 1); //last params for demo company



		// Save Code Confirmation



		// Save Facebook Profile Image



		$FacebookProfileImage = $this->data['user_profile']['picture']['data']['url'];



		if ($FacebookProfileImage != "") {



			$userInfo = array(

				'Name' => $FacebookProfileImage,

				'Filepath' => $FacebookProfileImage,

				'CreatedBy' => $User,

				'UpdatedBy' => $User,

				'UserID' => $User

			);

			$userImageID = $this->UniversalModel->save(TABLE_USER_IMAGE, $userInfo);

			$UpdateDefaultProfile = array(

				'ProfileImage' => $userImageID

			);



			$this->UniversalModel->save(TABLE_PROFILE, $UpdateDefaultProfile, 'ID', $profile);



		}



		$this->saveCompanyId($companyId, DBDEMO);

		$this->nativesession->set('company_database', DBDEMO);

		$this->session->set_userdata('CompanyID', $companyId);



		$this->session->set_userdata('demoaccount', 'set');



		$this->nativesession->get('company_database');

		redirect('dashboard');

		//$this->db->reconnect();





	}









	/**

				   * Function Name - free_trail_authorized()

				   * Function Description  -   Free Trail Authorized.net

				   */



	function free_trail_authorized($planID)
	{



		$planInfo = $this->SubscriptionModel->getPlanInfo($planID);

		require(APPPATH . '/libraries/AuthnetARB.class.php');

		$firstName = urlencode($this->input->post('first_name'));

		$lastName = urlencode($this->input->post('last_number'));

		$creditCardType = urlencode($this->input->post('creditCardType'));

		$creditCardNumber = urlencode($this->input->post('creditCardNumber'));

		$expDateMonth = urlencode($this->input->post('expiry_month'));

		$padDateMonth = str_pad($expDateMonth, 2, '0', STR_PAD_LEFT);

		$expDateYear = urlencode($this->input->post('expiry_year'));

		$cvv2Number = urlencode($this->input->post('cvv'));

		$expirationDate = $expDateYear . "-" . $padDateMonth;

		$amount = urlencode($planInfo['Price']);



		$this->session->userdata('AuthoRizedsubscriptionId');



		$subscription = new AuthnetARB(AUTHORIZED_API_LOGIN_KEY, AUTHORIZED_API_TRANS_KEY, 1);

		$subscription->setParameter('subscriptionId', 3073101);

		$subscription->setParameter('amount', $amount);

		$subscription->setParameter('cardNumber', $creditCardNumber);

		$subscription->setParameter('expirationDate', $expirationDate);

		$subscription->setParameter('firstName', "sandeep");

		$subscription->setParameter('lastName', "ddd");

		//$subscription->setParameter('interval_unit', 'months');

		$subscription->setParameter('interval_length', 1);

		$subscription->setParameter('startDate', date($this->config->item('sitedatedbrev'), strtotime("+ 1 months")));

		$subscription->setParameter('trialOccurrences', 1);

		$subscription->setParameter('trialAmount', '0.00');

		// Create the subscription





		$subscription->updateAccount();



		if ($subscription->isSuccessful()) {

			// Get the subscription ID

			$subscription_id = $subscription->getSubscriberID();

			$this->session->set_userdata('AuthoRizedsubscriptionId', $subscription_id);

		} else {

			// The subscription was not created!

		}







	}



	/**

				   * Function Name - free_account()

				   * Function Description  -   Free Account

				   */

	function free_account()
	{

		$userID = $this->session->userdata('signup_user_id');

		if ($userID == '') {

			redirect('signup/index');

		}

		$planID = 1;

		$this->freePlan($userID, $planID, 'singup');

		redirect('signup/confirm_account');

	}



	/**

				   * Function Name - resend_code()

				   * Function Description  -   Resend Confirmation Code

				   */

	public function resend_code()
	{

		// echo 'dsf'; die;

		if ($this->session->userdata('user_id') != '') {

			redirect('dashboard', 'refresh');

		}



		// $this->data['title'] = 'Resend Confirmation Code';

		// $this->form_validation->set_rules('email','email','trim|email|required');

		// if ($this->form_validation->run() == FALSE) {

		// } else {

		$userID = $this->session->userdata('signup_user_id');

		if ($userID == '') {

			redirect('login');

		}

		$result = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $userID));

		$profile = $this->UniversalModel->getRecord(TABLE_PROFILE, array('UserID' => $userID));

		$timeCreated = strtotime($result->CreatedAt);

		$timeNow = strtotime('+2 hours', strtotime(date($this->config->item('sitedatedbtimerev'))));

		// echo 'sdfsd<pre>'; print_r($result); die;
		$confirmation_code_data = $this->UniversalModel->getRecord(TABLE_USER_CODE, array('UserID' => $result->ID), array('ID', 'DESC'));

		if (empty($confirmation_code_data)) {
			$this->session->set_flashdata('message', 'You are not authorize to resend the confirmation code.');
			redirect('confirmation', 'refresh');
		}


		if ($result) {

			if (empty($result->Password)) {

				$username = $result->Username;

				//$defautConfirmationCode = random_string('alnumCap', 8);
				$defautConfirmationCode = strtoupper(random_string('alnum', 8));

				$CodeConfirmation = array(

					'Code' => $defautConfirmationCode,

					'CreatedAt' => date($this->config->item('sitedatedbtimerev'))

				);

				$CodeConfirmationID = $this->UniversalModel->save(TABLE_USER_CODE, $CodeConfirmation, 'UserID', $result->ID);

				// $Logo = base_url() . "themes/default/assets/images/logo1.png";
				$Logo = "https://jobcapper.com/themes/default/assets/images/logo1.png";

				$email_text = ' <img src='.$Logo.' alt="Logo" border="0" style="display: block; max-width: 100%;" /><br></br>
						<table width="50%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
							  <tr>
								<td style="font-family:Arial; font-size:13px; color: #787189">Hello ' . ucfirst($profile->FirstName) . ' ,<br><br>We need to make sure you are human. Please verify your email and get started using your JobCapper account. <br><br>

								Email Confirmation Code  :  ' . $defautConfirmationCode . '<br><br>

								<br><br><a href="' . site_url() . 'signup/confirmation?confirmation_code=' . $defautConfirmationCode . '" target="_blank">Verify Your Account</a><br/><br><br/><br><b>Thanks</b><br/><b>Job Capper Team</b><br/></td>

							  </tr>
							</table>';


				/*$config = array(

																				   'mailtype'  => 'html', 

																				   'charset'   => 'iso-8859-1'

																				   );

																				   

																			   // The mail sending protocol.

																			   $config['protocol'] = 'smtp';

																			   $config['smtp_crypto'] = 'tls';

																			   // SMTP Server Address for Gmail.

																			   $config['smtp_host'] = 'ssl://smtp.googlemail.com';

																			   // SMTP Port - the port that you is required

																			   $config['smtp_port'] = '465';

																			   // SMTP Username like. (abc@gmail.com)

																			   $config['smtp_user'] = 'admin@jobcapper.com';

																			   // SMTP Password like (abc***##)

																			   $config['smtp_pass'] = 'Admin123!*';*/

				// Load email library and passing configured values to email library

				$config = smtp_mail_config();

				$this->load->library('email', $config);

				$this->email->set_newline("\r\n");

				$this->email->initialize($config);



				/* $this->load->library('email');

																			   $this->email->set_newline("\r\n");

																			   $this->email->initialize($config); */



				$this->email->from(SITE_FROM_EMAIL, SITE_NAME);

				$this->email->to($result->Username);

				// $this->email->to('priti.kabra@dotsquares.com');

				$this->email->subject('Re-Confirmation Code');

				$this->email->message($email_text);

				$this->email->send();

				$this->session->set_flashdata('message_success', 'Mail has been sent successfully for Confirmation code. please check your email ');

				redirect('confirmation', 'refresh');

			} else {

				$this->session->set_flashdata('message', 'Profile already created. Please login with already set Credentials.');

				redirect('confirmation', 'refresh');

			}



		} else {

			$this->session->set_flashdata('message', 'Email is not found in database.please use correct email address');

			redirect('confirmation', 'refresh');

		}

		// }

		// $this->load->view('resend_code',$this->data);

	}





	function mail_test()
	{



		/*$config = array(

										  'mailtype'  => 'html', 

										  'charset'   => 'iso-8859-1'

										  );

									  // The mail sending protocol.

									  $config['protocol'] = 'smtp';

									  $config['smtp_crypto'] = 'tls';

									  // SMTP Server Address for Gmail.

									  $config['smtp_host'] = 'smtp.gmail.com';

									  // SMTP Port - the port that you is required

									  $config['smtp_port'] = '587';

									  // SMTP Username like. (abc@gmail.com)

									  $config['smtp_user'] = 'admin@jobcapper.com';

									  // SMTP Password like (abc***##)

									  $config['smtp_pass'] = 'Admin123!*';*/

		// Load email library and passing configured values to email library

		$config = smtp_mail_config();

		$this->load->library('email', $config);

		$this->email->set_newline("\r\n");

		$this->email->initialize($config);

		$this->email->from(SITE_FROM_EMAIL, SITE_NAME);

		//$this->email->to($result->Username);

		$this->email->to($_GET["mail"]);

		$this->email->subject('Re-Confirmation Code');

		$this->email->message($email_text);

		$fr = $this->email->send();

		echo $this->email->print_debugger();

		print_r($fr);









	}



	/**

				   * function to create the subscription payment entry

				   */

	function createSubscription($userID = null)
	{

		// $userID = $this->session->userdata('user_id');

		$subscription = array();

		$subscription['UserID'] = $userID;

		$subscription['StartDate'] = date($this->config->item('sitedatedbtimerev'));

		///added by ahan on 12-08-2019 

		//$subscription['EndDate'] 	= date($this->config->item('sitedatedbtimerev'));

		$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime(date($this->config->item('sitedatedbtimerev')) . ' +30 days'));

		$subscription['CreatedBy'] = $userID;

		$subscription['UpdatedBy'] = $userID;

		$latestsubscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION, $subscription);

		return $latestsubscriptionID;

	}



	/**

				   * function to create the subscription payment entry

				   */

	function createSubscriptionPayment($userID, $latestsubscriptionID, $successfull = 1)
	{

		// $userID = $this->session->userdata('user_id');

		$subscription_payment_data = array();

		$subscription_payment_data['Amount'] = 0;

		$subscription_payment_data['SubscriptionID'] = $latestsubscriptionID;

		$subscription_payment_data['CreatedBy'] = $userID;

		$subscription_payment_data['UpdatedBy'] = $userID;

		$subscription_payment_data['Successful'] = $successfull;

		$this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data);

	}





}



/* End of file signup.php */

/* Location: ./application/controllers/signup.php */

