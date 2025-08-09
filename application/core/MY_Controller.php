<?php

class MY_Controller extends CI_Controller
{

	/*set the class variable for layout*/

	var $data = array();

	var $error = array();

	var $template = array();

	var $middle = '';

	var $left = '';

	var $right = '';

	var $globalInfo = array();


	public function __construct()
	{

		parent::__construct();

		$this->load->library('nativesession');

		$this->load->helper('general');

		//$this->router->fetch_class();
		//echo $this->router->fetch_method().'---'.$this->router->fetch_class();


		if (strstr($_SERVER['HTTP_HOST'], '130')) {

			date_default_timezone_set("Asia/Kolkata");

		} else {

			date_default_timezone_set("America/New_York");

		}

		$this->load->model('PaymentModel', 'PaymentModel');

		$UserId = $this->session->userdata('user_id');


		/*check company access for login user start here*/
		$this->load->model('DashboardModel', 'DashboardModel');
		$companyList = $this->DashboardModel->getCompanyListByUserID($UserId);

		$comlist = array();

		foreach ($companyList as $record) {
			$comlist[] = $record['CompanyID'];
		}

		/*  $comlist= array();
					  if(empty($comlist)){
						  $locationdetail = array("LocationID"=> 0,'UserID'=>$UserId,'DatabaseName'=>DBNAME);	
						  $this->UniversalModel->save(DBNAME . ".default_location" , $locationdetail,"UserID",$UserId);
						  redirect('dashboard','refresh');
					  }*/

		if (!empty($comlist)) {

			if ($UserId != '' && !in_array($this->session->userdata('CompanyID'), $comlist)) {
				$locationdetail = array("LocationID" => $comlist[0], 'UserID' => $UserId, 'DatabaseName' => DBNAME);
				$this->UniversalModel->save(DBNAME . ".default_location", $locationdetail, "UserID", $UserId);
				$this->session->sess_destroy();

				redirect('login', 'refresh');
			}
		}



		/*check company access for login user end here*/

		if ($UserId != '') {

			$query = $this->db->query("select * from " . DBNAME . ".default_location where UserID = $UserId ");

			$locationdefault = $query->result_array();

			if (isset($locationdefault[0]['LocationID']) && $locationdefault[0]['LocationID'] != '') {
				//pr($locationdefault);
				//echo $locationdefault[0]['LocationID'];
				$this->session->set_userdata('CompanyID', $locationdefault[0]['LocationID']);

			}
		}

		//echo $this->session->userdata('CompanyID');die('test');

		if ($this->nativesession->get('company_database') == '') {

			$this->nativesession->set('company_database', DBNAME);

		}



		//$this->setmainSite();



		/* echo $this->nativesession->get( 'company_database' );

					   echo $this->session->userdata( 'CompanyID' ); */



		//$this->load->database('demodb', true);

		//echo $this->session->userdata('CompanyID'); echo $this->session->userdata('company_database1'); die();



		if ($this->nativesession->get('company_database') == DBDEMO) {

			$this->db = $this->load->database('demodb', true);

		} else {

			$this->db = $this->load->database('default', true);

		}





		$SSdataRecords = $this->PaymentModel->searchPaymentExpenseDataCogs(true, 8);

		$AccountRecords = $this->PaymentModel->getAccountsByCat();

		$AccountMultiArr = array();



		foreach ($AccountRecords as $ActypeElements) {

			$AccountMultiArr["Type"][$ActypeElements["Type"]][] = $ActypeElements;

		}



		foreach ($AccountRecords as $ActypeElements) {

			$AccountMultiArr["Category"][$ActypeElements["Category"]][] = $ActypeElements;

		}



		$this->data["AccountRecords"] = $AccountMultiArr;



		//pr($SSdataRecords);die();

		$i = 0;

		foreach ($SSdataRecords as $SSrecord) {

			if ($SSrecord['Category'] != NULL) {



				$SSdata[$i]['Type'] = htmlspecialchars_decode($SSrecord['Type'] . " ");

				$SSdata[$i]['label'] = htmlspecialchars_decode($SSrecord['Name'] . " ");

				$SSdata[$i]['Name'] = htmlspecialchars_decode($SSrecord['Name']);

				$SSdata[$i]['EntityID'] = htmlspecialchars_decode($SSrecord['Number']);

				$SSdata[$i]['AccountID'] = htmlspecialchars_decode($SSrecord['AccountID']);

			}

			$i++;

		}



		$this->data["PaymentExpenseRecords"] = $this->arrangePaymentCat($SSdata, true);

		//pr($SSdata);



		$this->data['SS_Account_list'] = $this->PaymentModel->accountInfoView();



		/* Used by: shakti 21-12-2017 

						  description: get all account type according to the session CompanyID 

						  function name: getAllTypeCategory() 

						  used in file: default/payments/account_form.php */





		$this->data['All_Accounts'] = $this->PaymentModel->getAllTypeCategory();







		$this->load->model('SubscriptionModel', 'SubscriptionModel');

		if ($this->session->userdata('UserRoleID') != USER_ROLE_ADMINISTRATOR) {

			$getPaymentStatus = $this->SubscriptionModel->getLastSubscription($this->session->userdata('user_id'));

			// pr($getPaymentStatus);

			$makePaymentMessage = '';

			if (!empty($getPaymentStatus)) {

				$makePaymentMessage = ($getPaymentStatus['Successful'] == 0) ? 'Make the payment' : '';



				//Added by priyanka 13 feb,2018 to avoid showing popup when amount is zero

				if ($getPaymentStatus['Amount'] > 0) {



					$this->session->set_userdata('makePaymentMessage', $makePaymentMessage);

					$this->session->set_userdata('makePaymentAmount', $getPaymentStatus['Amount']);

				}

			}

			$getUserEmail = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $UserId));

			$this->session->set_userdata('useremail', $getUserEmail->Username);

			// $this->session->set_userdata('UserRecordCount', $getUserEmail->UserRecordCount);

			if (!empty($UserId)) {

				$totalNoOfRec = $this->getSubscriptionRecord($UserId);

				$this->session->set_userdata('totalRecords', $totalNoOfRec);

				// echo '<pre>'; print_r($getUserEmail); die;



				if ($getUserEmail->UserRoleID == USER_ROLE_FREE_PROFESSIONAL && $totalNoOfRec >= TOTALFREE_RECORDS && $getUserEmail->UserRecordCount == 1) {

					// $makePaymentMessage = ($getPaymentStatus['Successful'] == 0) ? 'Make the payment' : '';

					//Added by priyanka 13 feb,2018 to avoid showing popup when amount is zero

					if ($getPaymentStatus['Amount'] > 0) {

						$this->session->set_userdata('makePaymentMessage', '7days');

						$this->session->set_userdata('makePaymentAmount', $getPaymentStatus['Amount']);

					}

				}

			}



			if (empty($makePaymentMessage)) {

				$this->session->unset_userdata('makePaymentMessage');

			}

		}







		// echo '<pre>'; print_r($getPaymentStatus); die;

		//foreach($dataRecords as $record){



		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());



		if ($this->session->userdata('user_id') != "") {

			$this->getAdvanceSeachInfo();

			$this->load->helper('url');

			$this->ajaxcheckSubscriptionUser();

			//if($_GET['debug']==1) { 

			$userLoggedDetail = $this->getUserLoggedDetail($this->session->userdata('user_id'));

			extract($userLoggedDetail);

			//echo $companyId.','.$personId.','.$userRoleId.','.$userId;

			$this->checkUserAuthorizePermission($companyId, $personId, $userRoleId, $userId);

			//}  

			if (!$this->input->is_ajax_request() && $this->uri->segment(2) != "location") {

				//$this->session->set_userdata('visit_last_page', current_url());	

				$visit_last_page = array();

				$currentUrl = current_url();

				$queryString = http_build_query($_GET);

				if (!empty($queryString)) {

					$currentUrl .= "?" . $queryString;

				}
				
				$visit_last_page[$this->session->userdata('user_id')] = $currentUrl;

				$this->session->set_userdata('visit_last_page', $visit_last_page);

				$this->setCookieVisitedPage($currentUrl, $this->session->userdata('user_id'));



			}



		}

		$this->session->set_userdata('jobCapperDebug', 1);

	}



	public function switchDB($dbname)
	{

		if ($dbname == DBDEMO) {

			$this->db = $this->load->database('demodb', true);

		} else {

			$this->db = $this->load->database('default', true);

		}

	}



	public function setmainSite($redirect = '')
	{	
		//echo $redirect;exit;
		if ($this->nativesession->get('company_database') == DBDEMO) {
			
			$UserId = $this->session->userdata('user_id');
			$this->nativesession->set('company_database', DBNAME);
			$this->switchDB(DBNAME);
			
			//echo $this->db->database;
			$getMainCom = $this->UniversalModel->getRecord(TABLE_COMPANY, array('Owner' => $UserId));
			$this->session->set_userdata('CompanyID', $getMainCom->ID);
			
			$UserId = $this->session->userdata('user_id');
			$locationdetail = array("LocationID" => $getMainCom->ID, 'UserID' => $UserId, 'DatabaseName' => DBNAME);

			if ($UserId != '') {
				
				$query = $this->db->query("select * from " . DBNAME . ".default_location where UserID = $UserId ");
				$locationdefault = $query->result_array();

				if ($locationdefault[0]["UserID"] != '') {
					$this->UniversalModel->save(DBNAME . ".default_location", $locationdetail, "UserID", $UserId);
				} else {
					$this->UniversalModel->save(DBNAME . ".default_location", $locationdetail);
				}
			}

		
			//echo $getMainCom->ID;die();
			//pr($getMainCom);die();
			if ($redirect != '') {
				return true;
				//redirect($redirect, 'refresh');
			}
		}
	}



	public function getUserPlanLocationID()
	{



		switch ($this->session->userdata('UserRoleID')) {

			case USER_ROLE_FREE_PROFESSIONAL:

				$locationid = FREE_PROFESSIONAL_LOCATION_ID;

				break;

			case USER_ROLE_PROFESSIONAL_USER:

				$locationid = PROFESSIONAL_LOCATION_ID;

				break;

			case USER_ROLE_CONTENT_ADMIN:

				$locationid = CONTENT_ADMIN_LOCATION_ID;

				break;

			case USER_ROLE_BUSINESS_USER:

				$locationid = BUSINESS_USER_LOCATION_ID;

				break;

			case USER_ROLE_INFORMATIONAL_USER:

				$locationid = INFORMATIONAL_USER_LOCATION_ID;

				break;

			case USER_ROLE_JOBCAPPER_SALES_REP:

				$locationid = SALES_REP_LOCATION_ID;

				break;

			default:

				$locationid = '';

				break;







		}



		return $locationid;





	}







	public function getUserPlanKeyID($mainuserId = '')
	{



		if ($mainuserId != '') {

			$user = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $mainuserId));

			$userroleID = $user->UserRoleID;

		} else {

			$userroleID = $this->session->userdata('UserRoleID');

		}



		switch ($userroleID) {

			case USER_ROLE_FREE_PROFESSIONAL:

				$keyid = FREE_PROFESSIONAL_KEY_ID;

				break;

			case USER_ROLE_PROFESSIONAL_USER:

				$keyid = PROFESSIONAL_KEY_ID;

				break;

			case USER_ROLE_CONTENT_ADMIN:

				$keyid = CONTENT_ADMIN_KEY_ID;

				break;

			case USER_ROLE_BUSINESS_USER:

				$keyid = BUSINESS_USER_KEY_ID;

				break;

			case USER_ROLE_INFORMATIONAL_USER:

				$keyid = INFORMATIONAL_USER_KEY_ID;

				break;

			case USER_ROLE_JOBCAPPER_SALES_REP:

				$keyid = SALES_REP_KEY_ID;

				break;





			default:

				$keyid = '';

				break;







		}

		return $keyid;

	}





	/**

		  * Function : updateSubscriptionAmount

		  */





	public function updateSubscriptionAmount($product, $action = 'add', $mainuserid = '')
	{

		$this->load->model('SubscriptionModel', 'SubscriptionModel');

		if ($product != '') {



			if ($mainuserid == '') {

				$UserId = $this->session->userdata('user_id');

			} else {

				$UserId = $mainuserid;

			}



			$currentsubscription = $this->SubscriptionModel->CurrentMonthSubscription($UserId);

			$subscription_payment_data = array();

			if (isset($currentsubscription[0]["SubscriptionID"]) && $currentsubscription[0]["SubscriptionID"] != '') {





				$CurSubsPAY = (array) $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PAYMENT, array('SubscriptionID' => $currentsubscription[0]["SubscriptionID"]), array('ID', 'DESC'));

				//pr($CurSubsPAY);die();



				$currntAmt = isset($CurSubsPAY["Amount"]) ? $CurSubsPAY["Amount"] : '0.00';



				if ($product == 'key') {

					$keyid = $this->getUserPlanKeyID($mainuserid);

					$SubsPAYAmt = (array) $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PLAN, array('ID' => $keyid));



					/* pr($currntAmt);

											pr($SubsPAYAmt); */



					if ($action == 'add') {

						$subscription_payment_data['Amount'] = floatval($currntAmt) + floatval($SubsPAYAmt["Price"]);

					} elseif ($action == 'delete' && date($this->config->item('sitedatedbrev')) <= DISCOUNTDATE) {

						$subscription_payment_data['Amount'] = floatval($currntAmt) - floatval($SubsPAYAmt["Price"]);

					}



				}



				if ($product == 'location') {



					$locationid = $this->getUserPlanLocationID();

					$SubsPAYAmt = (array) $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PLAN, array('ID' => $locationid));

					if ($action == 'add') {

						$subscription_payment_data['Amount'] = floatval($currntAmt) + floatval($SubsPAYAmt["Price"]);

					} elseif ($action == 'delete' && date($this->config->item('sitedatedbrev')) <= DISCOUNTDATE) {

						$subscription_payment_data['Amount'] = floatval($currntAmt) - floatval($SubsPAYAmt["Price"]);

					}



				}







				if (isset($subscription_payment_data['Amount']) && $subscription_payment_data['Amount'] < 0) {

					$subscription_payment_data['Amount'] = "0.00";

				}



				$subscription_payment_data['SubscriptionID'] = $currentsubscription[0]["SubscriptionID"];

				$subscription_payment_data['SubscriptionPaymentType'] = NULL;

				$subscription_payment_data['TransactionID'] = NULL;

				$subscription_payment_data['CreatedBy'] = $UserId;

				$subscription_payment_data['UpdatedBy'] = $UserId;

				$subscription_payment_data['Successful'] = 1;

				/*  pr($subscription_payment_data);

								  die();  */

				if (isset($CurSubsPAY["ID"]) && $CurSubsPAY["ID"] != '') {

					$this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data, 'ID', $CurSubsPAY["ID"]);

				} else {

					$this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT, $subscription_payment_data);

				}





			}





		}



	}





	/*

		  arrangePaymentCat

		  this is for rearrange as per type

		  */

	public function arrangePaymentCat($expense_cat, $issiteSearch = false)
	{







		$wagesCogsNumber = (array) $this->UniversalModel->getRecord(TABLE_ACCOUNT, array('Name' => 'Wages(COGS)', 'CompanyID' => $this->session->userdata('CompanyID')));

		$contLabCongnumber = (array) $this->UniversalModel->getRecord(TABLE_ACCOUNT, array('Name' => 'Contract Labor(COGS)', 'CompanyID' => $this->session->userdata('CompanyID')));

		$wagesNumber = (array) $this->UniversalModel->getRecord(TABLE_ACCOUNT, array('Name' => 'Wages', 'CompanyID' => $this->session->userdata('CompanyID')));

		$ContLabNumber = (array) $this->UniversalModel->getRecord(TABLE_ACCOUNT, array('Name' => 'Contract Labor', 'CompanyID' => $this->session->userdata('CompanyID')));

		$AcNumbers["Wages(COGS)"] = $wagesCogsNumber["Number"];

		$AcNumbers["Contract Labor(COGS)"] = $contLabCongnumber["Number"];

		$AcNumbers["Wages"] = $wagesNumber["Number"];

		$AcNumbers["Contract Labor"] = $ContLabNumber["Number"];

		//$this->data['AcNumbers']= $AcNumbers;	





		$expense_cat[] = array('EntityID' => 'CON_' . $AcNumbers["Contract Labor(COGS)"], 'Name' => 'SubContractor Comm(COGS)');

		$expense_cat[] = array('EntityID' => 'CON_' . $AcNumbers["Contract Labor"], 'Name' => 'SubContractor Comm');

		$expense_cat[] = array('EntityID' => 'CON_' . $AcNumbers["Wages(COGS)"], 'Name' => 'Employee Wages(COGS)');

		$expense_cat[] = array('EntityID' => 'CON_' . $AcNumbers["Wages"], 'Name' => 'Employee Wages');



		$expense_cat[] = array('EntityID' => 'SAL_' . $AcNumbers["Contract Labor(COGS)"], 'Name' => 'Sales Rep Comm(COGS)');

		$expense_cat[] = array('EntityID' => 'SAL_' . $AcNumbers["Contract Labor"], 'Name' => 'Sales Rep Comm');

		$expense_cat[] = array('EntityID' => 'SAL_' . $AcNumbers["Wages(COGS)"], 'Name' => 'Sales Rep Wages(COGS)');

		$expense_cat[] = array('EntityID' => 'SAL_' . $AcNumbers["Wages"], 'Name' => 'Sales Rep Wages');





		$expense_cat[] = array('EntityID' => 'MAN_' . $AcNumbers["Contract Labor(COGS)"], 'Name' => 'Manager Comm(COGS)');

		$expense_cat[] = array('EntityID' => 'MAN_' . $AcNumbers["Contract Labor"], 'Name' => 'Manager Comm');

		$expense_cat[] = array('EntityID' => 'MAN_' . $AcNumbers["Wages(COGS)"], 'Name' => 'Manager Wages(COGS)');

		$expense_cat[] = array('EntityID' => 'MAN_' . $AcNumbers["Wages"], 'Name' => 'Manager Wages');



		if ($issiteSearch == true) {

			$expense_cat[] = array('EntityID' => 'Deposits', 'Name' => 'Deposits');

		}





		$SSAccountCat_group = array();

		$SSAccountCat_group[4]["Other Expenses"] = array();

		if (!empty($expense_cat)) {

			foreach ($expense_cat as $SSAccountCat) {



				if (in_array($SSAccountCat['Name'], array('Contract Labor', 'Contract Labor(COGS)', 'Wages', 'Wages(COGS)'))) {

					continue;

				}



				if ($issiteSearch == true && in_array($SSAccountCat["Name"], array('Deposits'))) {

					$SSAccountCat_group[0]["Deposits"][] = $SSAccountCat;

				} else

					if ($issiteSearch == true && isset($SSAccountCat["Type"]) && in_array(trim($SSAccountCat["Type"]), array('Income'))) {

						$SSAccountCat_group[1]["Income"][] = $SSAccountCat;

					} elseif (in_array($SSAccountCat["Name"], array('Materials(COGS)', 'Materials and Supplies'))) {

						$SSAccountCat_group[2]["Material Expenses"][] = $SSAccountCat;

					} elseif (in_array($SSAccountCat["Name"], array('SubContractor Comm(COGS)', 'SubContractor Comm', 'Employee Wages(COGS)', 'Employee Wages'))) {

						$SSAccountCat_group[3]["Labor Expenses"][] = $SSAccountCat;

					} elseif (in_array($SSAccountCat["Name"], array('Sales Rep Comm(COGS)', 'Sales Rep Comm', 'Sales Rep Wages(COGS)', 'Sales Rep Wages'))) {

						$SSAccountCat_group[5]["Sales Rep Expenses"][] = $SSAccountCat;

					} elseif (in_array($SSAccountCat["Name"], array('Manager Comm(COGS)', 'Manager Comm', 'Manager Wages(COGS)', 'Manager Wages'))) {

						$SSAccountCat_group[6]["Manager Expenses"][] = $SSAccountCat;

					} else {



						if ($SSAccountCat["EntityID"] == "50005.000001" || $SSAccountCat["EntityID"] == "60022.000001") {

							array_unshift($SSAccountCat_group[4]["Other Expenses"], $SSAccountCat);

						} else {

							array_push($SSAccountCat_group[4]["Other Expenses"], $SSAccountCat);

						}

						//$SSAccountCat_group[2]["Other Expenses"][]= $SSAccountCat;

					}

			}



		}



		ksort($SSAccountCat_group);







		/* foreach($SSAccountCat_group as $AccountGroupkey => $AccountGroupValue){

						echo key($AccountGroupValue).'<br />';

					}die; */

		//pr($SSAccountCat_group );die; 



		return $SSAccountCat_group;

	}





	public function user_add_phpbb($email, $username, $password, $grp,$SignUpUserID)
	{

		global $phpbb_container;

		global $phpbb_root_path, $phpEx, $user, $auth, $cache, $db, $config, $template, $table_prefix;

		//global $request;

		global $phpbb_dispatcher;

		global $symfony_request;

		global $phpbb_filesystem;



		// PHP 8 removed mbstring.func_overload and related MB_OVERLOAD_* constants.
		// Define both global and namespaced constants to keep older vendor libs working.
		if (!defined('MB_OVERLOAD_MAIL')) { define('MB_OVERLOAD_MAIL', 1); }
		if (!defined('MB_OVERLOAD_STRING')) { define('MB_OVERLOAD_STRING', 2); }
		if (!defined('MB_OVERLOAD_REGEX')) { define('MB_OVERLOAD_REGEX', 4); }
		if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_MAIL')) { define('Patchwork\\Utf8\\MB_OVERLOAD_MAIL', 1); }
		if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_STRING')) { define('Patchwork\\Utf8\\MB_OVERLOAD_STRING', 2); }
		if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_REGEX')) { define('Patchwork\\Utf8\\MB_OVERLOAD_REGEX', 4); }

		define('IN_PHPBB', true);

		//$phpbb_root_path = $_SERVER['DOCUMENT_ROOT'].'/jobcapper/forum/';


		
		$phpbb_root_path = (defined('PHPBB_ROOT_PATH')) ? PHPBB_ROOT_PATH : '';

		$phpEx = substr(strrchr(__FILE__, '.'), 1);

		$startphpbb = 1;

		include_once($phpbb_root_path . 'common.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_user.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_display.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_privmsgs.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_posting.' . $phpEx);

		// Save user data into $_user variable



		$this->_user = $user;
		//$this->load->library('bridge');

		$user_row = array(



			'username' => $username,



			'user_password' => phpbb_hash($password),



			'user_email' => $email,



			'group_id' => $grp, // by default, the REGISTERED user group is id 2



			'user_timezone' => (float) date('T'),

			'user_lang' => 'bg',



			'user_type' => USER_NORMAL,

			//'user_ip' => '192.168.5.131',

			'user_regdate' => time(),
			'website_user_id' => $SignUpUserID
		);

		//pr($user_row);die;



		/* $sql = 'SELECT username

					 FROM ' . USERS_TABLE . "

					 WHERE username_clean = '" . $db->sql_escape($clean_username) . "'";

				 $result = $db->sql_query($sql);

				 $row = $db->sql_fetchrow($result);

				 $db->sql_freeresult($result); */



		$valuser = $this->validate_username_phpbb($username);

		//pr($valuser);die();

		if ($valuser != 'USERNAME_TAKEN') {

			$userId = user_add($user_row, false);

		}





		$user->session_begin();

		$auth->acl($user->data);

		$user->setup();

		$result = $auth->login($username, $password);

		if(isset($userId) && !empty($userId)){
			return $userId;
		}else{
			return null;
		}



	}





	/**



		  * @param $username



		  * @param $password



		  * @return bool



		  */



	public function user_update_phpbb($username, $password)
	{



		global $phpbb_container;



		global $phpbb_root_path, $phpEx, $user, $auth, $cache, $db, $config, $template, $table_prefix;

		//global $request;

		global $phpbb_dispatcher;

		global $symfony_request;

		global $phpbb_filesystem;



		// PHP 8 compatibility for vendor libs expecting MB_OVERLOAD_* constants
		if (!defined('MB_OVERLOAD_MAIL')) { define('MB_OVERLOAD_MAIL', 1); }
		if (!defined('MB_OVERLOAD_STRING')) { define('MB_OVERLOAD_STRING', 2); }
		if (!defined('MB_OVERLOAD_REGEX')) { define('MB_OVERLOAD_REGEX', 4); }
		if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_MAIL')) { define('Patchwork\\Utf8\\MB_OVERLOAD_MAIL', 1); }
		if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_STRING')) { define('Patchwork\\Utf8\\MB_OVERLOAD_STRING', 2); }
		if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_REGEX')) { define('Patchwork\\Utf8\\MB_OVERLOAD_REGEX', 4); }

		define('IN_PHPBB', true);

		//$phpbb_root_path = $_SERVER['DOCUMENT_ROOT'].'/jobcapper/forum/';



		$phpbb_root_path = (defined('PHPBB_ROOT_PATH')) ? PHPBB_ROOT_PATH : '';

		$phpEx = substr(strrchr(__FILE__, '.'), 1);

		$startphpbb = 1;



		include_once($phpbb_root_path . 'common.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_user.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_display.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_privmsgs.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_posting.' . $phpEx);



		//user_edit($username, $password);

		$user->session_begin();

		$auth->acl($user->data);

		$user->setup();

		$result = $auth->login($username, $password);

	}



	/**



			  * @param $username



			  * @param $password



			  * @return bool



			  */



	public function validate_username_phpbb($username)
	{



		global $phpbb_container;



		global $phpbb_root_path, $phpEx, $user, $auth, $cache, $db, $config, $template, $table_prefix;

		//global $request;

		global $phpbb_dispatcher;

		global $symfony_request;

		global $phpbb_filesystem;



		// PHP 8 compatibility for vendor libs expecting MB_OVERLOAD_* constants
		if (!defined('MB_OVERLOAD_MAIL')) { define('MB_OVERLOAD_MAIL', 1); }
		if (!defined('MB_OVERLOAD_STRING')) { define('MB_OVERLOAD_STRING', 2); }
		if (!defined('MB_OVERLOAD_REGEX')) { define('MB_OVERLOAD_REGEX', 4); }
		if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_MAIL')) { define('Patchwork\\Utf8\\MB_OVERLOAD_MAIL', 1); }
		if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_STRING')) { define('Patchwork\\Utf8\\MB_OVERLOAD_STRING', 2); }
		if (!defined('Patchwork\\Utf8\\MB_OVERLOAD_REGEX')) { define('Patchwork\\Utf8\\MB_OVERLOAD_REGEX', 4); }

		define('IN_PHPBB', true);

		//$phpbb_root_path = $_SERVER['DOCUMENT_ROOT'].'/jobcapper/forum/';



		$phpbb_root_path = (defined('PHPBB_ROOT_PATH')) ? PHPBB_ROOT_PATH : '';

		$phpEx = substr(strrchr(__FILE__, '.'), 1);

		$startphpbb = 1;



		include_once($phpbb_root_path . 'common.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_user.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_display.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_privmsgs.' . $phpEx);



		include_once($phpbb_root_path . 'includes/functions_posting.' . $phpEx);



		return validate_username($username, true);



	}

	/* This function set the Admin layout for each view*/





	public function admintemplate()
	{

		$template['header'] = $this->load->view(ADMIN_FOLDER . '/layout/head', $this->data, true);

		$template['left'] = $this->load->view(ADMIN_FOLDER . '/layout/left', $this->data, true);

		$template['middle'] = $this->load->view($this->middle, $this->data, true);

		$template['footer'] = $this->load->view(ADMIN_FOLDER . '/layout/footer', $this->data, true);

		$this->load->view('admin/template', $template);

	}





	public function gettheme()
	{

		$this->load->helper('url');

		$this->load->theme('default');

	}





	/**

		  * Function Name - checkPermissionRole()

		  * Function Description  -   check Permission Role of user 

		  */



	public function checkUserAuthorizePermission($CompanyID = '', $PersonID = '', $UserRoleID = '', $user_id = '')
	{

		$this->load->model('PermissionModel', 'PermissionModel');



		/* Check User Role*/

		// Added this condition as per Robert requested on 12 jun 2017 11:48

		// if ($this->nativesession->get('company_database') == DBDEMO) {

		// 	$UserRoleID = USER_ROLE_DEMO;

		// }



		/* else{

					   $this->db = $this->load->database('default', true);

					   } */



		$newPermissionArray = array();

		$CompanyRolePermission = $this->PermissionModel->getCompanyRolePermission($CompanyID, $user_id);

		$CompanyUserPermission = $this->PermissionModel->getCompanyUserPermission($CompanyID, $user_id);

		$UserRolePermission = $this->PermissionModel->getUserRolePermission($UserRoleID);


		//pr($CompanyRolePermission); die();



		//pr($UserRolePermission);

		if (!empty($UserRolePermission)) {

			foreach ($UserRolePermission as $permission) {

				$newPermissionArray[$permission['Permission']] = $permission['Access'];

			}

		}

		//pr($CompanyRolePermission);

		if (!empty($CompanyRolePermission)) {

			foreach ($CompanyRolePermission as $permission) {

				$newPermissionArray[$permission['Permission']] = $permission['Access'];

			}

		}







		/* if(!empty($CompanyUserPermission) && !empty($CompanyRolePermission)){

						   foreach($CompanyUserPermission as $permission){

							   if($permission['Access']==1){ 

								   $newPermissionArray[$permission['Permission']]=$permission['Access'];

							   }

						   }

					   } */



		$user = $this->UniversalModel->getRecord(TABLE_USER, array('ID' => $user_id));

		//pr($user);

		//die();

		//echo $user->DefaultUserPermission;

		if ($user->DefaultUserPermission) { //die('asd');

			$checkAssignCompanyKey = $this->PermissionModel->checkAssignCompanyKey($CompanyID, $user_id);

			if (isset($checkAssignCompanyKey) && count($checkAssignCompanyKey) > 0) {

				if ($checkAssignCompanyKey['ID'] != "") {

					$CompanyKeyPermission = $this->PermissionModel->checkAssignCompanyKeyPermission($checkAssignCompanyKey['ID']);

					if (isset($CompanyKeyPermission) && count($CompanyKeyPermission) > 0 && is_array($CompanyKeyPermission)) {

						foreach ($CompanyKeyPermission as $keypermission) {

							$newPermissionArray[$keypermission['Permission']] = $keypermission['Access'];

						}

					}

				}

			}
		}

		/*
			   @added by ahan kumar
			   @added on 29-08-2019
			   @Description: Overright access of keyholder if super admin changes user role permission
			 */
		if (!empty($UserRolePermission) && !empty($CompanyRolePermission)) {
			foreach ($UserRolePermission as $permission) {
				if ($permission['Access'] == 0) {
					$newPermissionArray[$permission['Permission']] = $permission['Access'];
				}
			}
		}
		//pr($newPermissionArray);die();

		//pr($newPermissionArray);

		$this->session->set_userdata('user_authorize_permission', $newPermissionArray);



	}



	public function plansArr()
	{

		//just return the plan id of profession user		

		return array('4' => '4', '5' => '5', '6' => '4', '7' => '5', '8' => '4', '9' => '5', '10' => '4', '11' => '5', '12' => '4', '13' => '5', '14' => '4', '15' => '5');



	}



	public function getSubscriptionRecord($userid)
	{



		$this->load->model('UserModel', 'UserModel');

		$this->load->model('PeopleModel', 'PeopleModel');

		$this->load->model('VendorModel', 'VendorModel');

		$this->load->model('ClientModel', 'ClientModel');

		$this->load->model('DashboardModel', 'DashboardModel');



		//$this->load->helper('general');



		$compids = $this->UserModel->getUserCompanies($userid);



		$value = $compids[0];

		//$userRecords = $this->UserModel->getUsersWithCompanyUser($offset,$config['per_page'],$orderBy ,$_GET,true);

		//pr($userRecords);die();



		$key = 0;

		$clients = 0;

		$vendors = 0;

		$reps = 0;

		$payment = 0;

		$persons = 0;

		$job_count = 0;



		if ($value['compIds'] != '') {

			$job_count = $this->UserModel->getJobByCompanyID($value['compIds']);

			$client_return = $this->ClientModel->getClients('', '', '', '', '', $value['compIds']);

			if (is_array($client_return)) {

				$client_return = count($client_return);

			}



			$clients = ($client_return == '') ? 0 : $client_return;

			$vendor_return = $this->VendorModel->getVendors('', '', '', '', $value['compIds']);



			if (is_array($vendor_return)) {

				$vendor_return = count($vendor_return);

			}



			$vendors = ($vendor_return == '') ? 0 : $vendor_return;



			$returnCnt = $this->PeopleModel->getPeoples('', '', '', array('people_type_hidden_salesperson' => 'on', 'people_type_hidden_manager' => 0, 'people_type_hidden_subcontractor' => 0, 'people_type_hidden_owner' => 0, 'people_type_hidden_insuranceadjuster' => 0), $value['compIds']);



			$reps = (empty($returnCnt)) ? 0 : count($returnCnt);

			$payment = $this->UserModel->getPaymentByLocationID($value['compIds']);

			$persons = $this->UserModel->getPersonByCompanyID($value['compIds']);



		}



		$keys = userKeys($value['UserID']);

		$locations = $this->DashboardModel->getCompanyListByUserID($value['UserID'], $user_location = 'show');

		$location = (empty($locations)) ? 0 : count($locations);

		$keys = explode('/', $keys);

		//$reps = $record['reps'];

		$total = $job_count + $clients + $vendors + $payment + $location + $persons + $keys[0];

		return $total;



	}



	public function validateUserLogin()
	{

		if (isset($this->session->userdata) && $this->session->userdata("user_id") != '') {

			$user_id = $this->session->userdata("user_id");

			$this->auto_craete_business_card($user_id);

			$this->load->model('JobModel', 'JobModel');

			$this->load->model('ActivityModel', 'Activity');

			$this->load->model('DashboardModel', 'DashboardModel');

			$this->load->model('CompanyModel', 'CompanyModel');

			$UserCompanyRoleList = $this->JobModel->getPersonRoleList();

			$KeyRequest = $this->Activity->getKeyRequestList($user_id);

			$getpendingRequestList = $this->Activity->count_get_pending_request($user_id);

			$getpendingKeyList = $this->Activity->count_pending_key_request($user_id);

			$this->data['getpendingRequestList'] = $getpendingRequestList;

			$this->data['getpendingKeyList'] = $getpendingKeyList;

			$this->data['JobLeadNotification'] = $this->JobModel->getJobLeadNotfication($UserCompanyRoleList);

			$this->data['CountJobLeadNotification'] = 0;

			if (isset($this->data['JobLeadNotification']) && is_array($this->data['JobLeadNotification']) && count($this->data['JobLeadNotification']) > 0) {

				$this->data['CountJobLeadNotification'] = count($this->data['JobLeadNotification']);

			}

			$this->data['companyjobsList'] = $this->JobModel->jobsByCompany($UserCompanyRoleList);



			$getMyCompanyList = $this->DashboardModel->getCompanyListByUserID($user_id);

			$this->data['getMyCompanyList'] = $getMyCompanyList;


			$companyRecords = $this->CompanyModel->getCompanies('', '', array('company.Name', 'asc'));

			$ownComIds = array();

			foreach ($companyRecords as $comRecord) {

				$ownComIds[] = $comRecord["ID"];

			}



			$this->data['OwnCompany'] = $ownComIds;

			/* pr($getMyCompanyList);

							  pr($companyRecords);die();

							   */

			return true;

		} else {

			redirect('login', 'refresh');

		}







	}







	/**

		  * Function Name - setUserAccess()

		  * Function Description  -   set User Access of user 

		  */



	public function setUserAccess($userID = '')
	{

		$companyUserList = $this->UniversalModel->getRecords(TABLE_COMPANY_USER, array('UserID' => $userID, 'DeletedBy' => NULL));



		$company = $this->UniversalModel->getRecords(TABLE_USER, array('ID' => $userID));

		if ($company[0]['DefaultLocation'] > 0) {

			$this->session->set_userdata('CompanyID', $company[0]['DefaultLocation']);

		} else {

			$this->session->set_userdata('CompanyID', $companyUserList[0]['CompanyID']);

		}

		$this->session->set_userdata('PersonID', $companyUserList[0]['PersonID']);



		$adminRoleAccess = false;

		$userCompanyIds = '0,';

		if (!empty($companyUserList)) {

			foreach ($companyUserList as $com) {

				$userCompanyIds .= $com['CompanyID'] . ",";

			}

		}

		$userCompanyIds = rtrim($userCompanyIds, ",");

		$this->session->set_userdata('UserCompaniesIds', $userCompanyIds);



		if ($this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID') == USER_ROLE_CONTENT_ADMIN) {

			$adminRoleAccess = true;

		}

		$this->session->set_userdata('adminRoleAccess', $adminRoleAccess);

	}



	public function saveCompanyId($LocationID, $DatabaseName)
	{



		$UserId = $this->session->userdata('user_id');

		$locationdetail = array("LocationID" => $LocationID, 'UserID' => $UserId, 'DatabaseName' => $DatabaseName);

		//pr($locationdetail); die();

		if ($UserId != '') {

			$query = $this->db->query("select * from " . DBNAME . ".default_location where UserID = $UserId ");

			$locationdefault = $query->result_array();



			if ($locationdefault[0]["UserID"] != '') {

				$this->UniversalModel->save(DBNAME . ".default_location", $locationdetail, "UserID", $UserId);

			} else {

				$this->UniversalModel->save(DBNAME . ".default_location", $locationdetail);

			}



		}





	}





	/**

		  * Function Name - setCompanyAccess()

		  * Function Description  -   set Company Access

		  */

	public function setCompanyAccess($CompanyID = '', $userID = '')
	{



		//$this->session->set_userdata('CompanyID',$CompanyID);

		$companyUserList = $this->DashboardModel->getCompanyListByUserID($userID);

		//$companyUserList = $this->UniversalModel->getRecords(TABLE_COMPANY_USER,array( 'UserID' => $userID,'CompanyID' => $CompanyID,  'DeletedBy'=>NULL));



		$this->nativesession->set('company_database', $this->input->post('company_database'));



		/* $query = $this->db->query("select * from ".DBNAME.".".TABLE_USER." where Username = $UserId ");

					   $locationdefault = $query->result_array();

					   $locationdefault[0]['LocationID'] */





		foreach ($companyUserList as $comlist) {



			if ($comlist['CompanyID'] == $CompanyID) {



				$this->saveCompanyId($comlist['CompanyID'], $this->input->post('company_database'));

				$this->session->set_userdata('CompanyID', $comlist['CompanyID']);



				//echo $comlist['CompanyID']; die();



			}

		}





		//$this->session->set_userdata('company_database1',$this->input->post('company_database'));

		//echo $this->session->userdata('company_database1'); die();



		/* if($companyUserList[0]['CompanyID']!="" && $companyUserList[0]['CompanyID']!=NULL){

					   $this->session->set_userdata('CompanyID',$companyUserList[0]['CompanyID']);

					   } */



		if ($companyUserList[0]['PersonID'] != "" && $companyUserList[0]['PersonID'] != NULL) {

			$this->session->set_userdata('PersonID', $companyUserList[0]['PersonID']);

		}



		$adminRoleAccess = false;

		$userCompanyIds = '0,';

		foreach ($companyUserList as $com) {

			$userCompanyIds .= $com['CompanyID'] . ",";

		}

		$userCompanyIds = rtrim($userCompanyIds, ",");

		$this->session->set_userdata('UserCompaniesIds', $userCompanyIds);

		if ($this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID') == USER_ROLE_CONTENT_ADMIN) {

			//$adminRoleAccess = true;

			$this->session->set_userdata('CompanyID', $CompanyID);

		}

		$this->session->set_userdata('adminRoleAccess', $adminRoleAccess);

	}



	/**

		  * Function Name - saveCompanyActivity()

		  * Function Description  -   Save Company Activity

		  */





	function saveCompanyActivity($activity_type = '', $activity_action = '', $activity_object = '', $activity_object_id = '')
	{

		// Save client In Company Activity		

		$UserId = $this->session->userdata('user_id');

		if ($activity_type != "" && $activity_action != "" && $activity_object != "" && $activity_object_id != "" && $this->session->userdata('CompanyID') != "" && $UserId != "") {

			$company_activity_data = array();

			$company_activity_data['CompanyActivityType'] = $activity_type;

			$company_activity_data['Action'] = $activity_action;

			$company_activity_data['Object'] = $activity_object;

			$company_activity_data['ObjectID'] = $activity_object_id;

			$company_activity_data['CompanyID'] = $this->session->userdata('CompanyID');

			$company_activity_data['UserID'] = $UserId;

			$this->CompanyActivityModel->save(TABLE_COMPANY_ACTIVITY, $company_activity_data);

		}





	}



	/**

			 * Function Name - auto_craete_business_card()

			 * Function Description  -   Create Business card which user have no business card.

			 */

	public function auto_craete_business_card($user_id)
	{

		$this->load->model('UserModel', 'UserModel');

		$UserRecord = $this->UserModel->UserDetailForBusinessCard($user_id);

		$business_card = $this->UniversalModel->getRecord(TABLE_BUSINESS_CARDS, array('UserID' => $user_id));

		if ($business_card->ID == '') {



			$business_card_data = array();

			if ($UserRecord['ProfileName'] == '') {

				$UserRecord['ProfileName'] = $UserRecord['Username'];

			}





			$business_card_data['NickName'] = $UserRecord['ProfileName'];

			$business_card_data['CompanyName'] = $UserRecord['CompanyName'];

			$business_card_data['UserID'] = $UserRecord['ID'];

			if ($UserRecord['CompanyLocationID'] != NULL && $UserRecord['CompanyLocationID'] != "") {

				$business_card_data['CompanyLocationID'] = $UserRecord['CompanyLocationID'];



			}



			$business_card_data['CreatedBy'] = 1;

			$business_card_data['UpdatedBy'] = 1;



			$business_card_id = $this->UniversalModel->save(TABLE_BUSINESS_CARDS, $business_card_data);



			//Phone Number

			if ($UserRecord['AreaCode'] != '' && $UserRecord['Number'] != '') {





				$phone_data = array();

				$phone_data['CreatedBy'] = 1;

				$phone_data['UpdatedBy'] = 1;

				$phone_data['CountryCode'] = '01';

				$phone_data['AreaCode'] = $UserRecord['AreaCode'];

				$phone_data['PhoneType'] = 'Cell';

				$phone_data['Number'] = $UserRecord['Number'];

				$phone_id = $this->UniversalModel->save(TABLE_PHONE_NUMBER, $phone_data);

				// Business Card Phone

				$business_card_phone_data = array();

				$business_card_phone_data['CreatedBy'] = 1;

				$business_card_phone_data['UpdatedBy'] = 1;

				$business_card_phone_data['BusinessCardID'] = $business_card_id;

				$business_card_phone_data['PhoneNumberID'] = $phone_id;

				$this->UniversalModel->save(TABLE_BUSINESS_CARD_PHONE, $business_card_phone_data);

			}





			// Save Business Card Role

			$business_card_role_data = array();

			if ($UserRecord['CompanyRoleID'] != "") {

				$business_card_role_data['PersonRoleID'] = $UserRecord['CompanyRoleID'];

				$business_card_role_data['BusinessCardID'] = $business_card_id;

				$business_card_role_data['CreatedBy'] = 1;

				$business_card_role_data['UpdatedBy'] = 1;

				$this->UniversalModel->save(TABLE_BUSINESS_CARDS_ROLE, $business_card_role_data);

			}



			//  Save Business Card Line



			for ($i = 1; $i <= 3; $i++) {

				$business_card_line_data = array();



				$business_card_line_data['Note'] = "Advertisement,Advertisement,Advertisement";

				$business_card_line_data['BusinessCardID'] = $business_card_id;

				$business_card_line_data['LineOrder'] = $i;

				$business_card_line_data['CreatedBy'] = 1;

				$business_card_line_data['UpdatedBy'] = 1;

				$this->UniversalModel->save(TABLE_BUSINESS_CARD_LINE, $business_card_line_data);

			}



		}

	}



	/**

		  * Function Name - checkSubscriptionUser()

		  * Function Description  -   check subscription User

		  */



	public function checkSubscriptionUser()
	{



		if ($this->session->userdata('UserRoleID') != USER_ROLE_ADMINISTRATOR && $this->session->userdata('UserRoleID') != USER_ROLE_CONTENT_ADMIN) {

			$this->subscriptionOwner();



			if ($this->session->userdata('UserRoleID') != USER_ROLE_ADMINISTRATOR && $this->session->userdata('UserRoleID') != USER_ROLE_CONTENT_ADMIN && $this->session->userdata('UserRoleID') != USER_ROLE_FREE_USER) {

				$this->subscriptionUser();

			}

		}

	}

	/**

		  * Function Name - CookievisitedPage()

		  * Function Description  -   Set and Delete Cookie Last Visited page

		  */



	public function setCookieVisitedPage($visit_last_page)
	{

		$userID = $this->session->userdata('user_id');

		$this->load->helper('cookie');

		delete_cookie('visit_last_page[' . $userID . ']');

		set_cookie('visit_last_page[' . $userID . ']', $visit_last_page, time() + 0000026500);

	}



	public function subscriptionOwner()
	{

		$this->load->model('CompanyModel', 'CompanyModel');

		$this->load->model('SubscriptionModel', 'SubscriptionModel');

		$userID = $this->session->userdata('user_id');

		$companyID = $this->session->userdata('CompanyID');



		if ($companyID != "" && $userID != "") {



			$checkOnwerInfo = $this->CompanyModel->getCompanyKeyInfo($companyID, $userID);



			$ownerID = $checkOnwerInfo['KeyOwner'];



			if ($ownerID != "") {



				$ownerSubscription = $this->SubscriptionModel->getUserLastSubscription($ownerID);

				//echo $ownerSubscription['EndDate'];die;	

				if ($ownerSubscription['EndDate'] < date($this->config->item('sitedatedbrev'))) {

					//echo "dd";die;

					$this->session->set_flashdata("notification_msg", "you only have read only access until the Account(Key) owner renews their subscription!");

					redirect('dashboard/notification');

				}



			}

		}

	}



	/**

			 * Function Name - subscriptionUser()

			 * Function Description  -   checkOwnerSubscription

			 */

	public function subscriptionUser()
	{

		$this->load->model('CompanyModel', 'CompanyModel');

		$this->load->model('SubscriptionModel', 'SubscriptionModel');

		$userID = $this->session->userdata('user_id');

		$companyID = $this->session->userdata('CompanyID');



		$ownerSubscription = $this->SubscriptionModel->getUserLastSubscription($userID);

		//echo $ownerSubscription['EndDate'];die;	

		if ($ownerSubscription['EndDate'] < date($this->config->item('sitedatedbrev'))) {

			//echo "dd";die;

			$this->session->set_flashdata("notification_msg", "You only have read only access until the renew your subscription");

			redirect('dashboard/notification');

			//redirect('notification');

		}

	}



	/**

			 * Function Name - createPaymentAccount()

			 * Function Description  -   create Payment account

			 */

	public function createPaymentAccount($companyID = '', $accountName = '', $initialBalance = '0.00', $UserId = '', $account_type = NULL, $account_category = NULL, $acc_num = 0)
	{



		if ($companyID != "" && $accountName != "" && $UserId != "") {

			$accountData = array();

			$accountData['Name'] = $accountName;

			$accountData['CompanyID'] = $companyID;

			$accountData['Number'] = $acc_num;

			$accountData['Permanent'] = 'TRUE';

			$accountData['Active'] = 'TRUE';

			$accountData['CreatedAt'] = date($this->config->item('sitedatedbtimerev'));

			$accountData['CreatedBy'] = $UserId;

			$accountData['UpdatedBy'] = $UserId;

			$accountData['Type'] = $account_type;

			$accountData['Category'] = $account_category;

			$accountId = $this->UniversalModel->save(TABLE_ACCOUNT, $accountData);



			/*account audit insertion*/

			$accountAuditData = array(

				'AccountID' => $accountId,

				'Balance' => 0.00,

				'Type' => 'BeginBalance',

				'Date' => date($this->config->item('sitedatedbrev')),

				'CreatedAt' => date($this->config->item('sitedatedbtimerev')),

				'CreatedBy' => $UserId,

				'UpdatedAt' => date($this->config->item('sitedatedbtimerev')),

				'UpdatedBy' => $UserId,

			);

			$accountAuditId = $this->UniversalModel->save(TABLE_ACCOUNT_AUDIT, $accountAuditData);

			/*account audit insertion*/

			/*$paymentData = array(							

									 'JobBaseEntityID'=>NULL,

									 'LocationID'=>$companyID,

									 'Date'=> date('m-d-Y'),

									 'Amount'=>	$initialBalance,						

									 'PaymentTypeID'=>PAYMENT_TYPE_CASH,

									 'EntityID'=>PAYMENT_ENTITY_ID_ACCOUNT,

									 'EntityType'=>'OTHER',

									 'Debit'=>'0',

									 'Credit'=>'0',

									 'AccountID'=>$account_id,

									 'CreatedBy'=>$UserId,

									 'UpdatedBy'=>$UserId

								 );

								 $this->UniversalModel->save(TABLE_PAYMENT,$paymentData);*/

		}

	}



	/**

			 * Function Name - freePlan()

			 * Function Description  -   free Plan

			 */

	function freePlan($userID = '', $planID = 1, $from = 'singup')
	{

		if ($planID != "" && $userID != "") {



			$keyLimit = 0;

			$planInfo = $this->SubscriptionModel->getPlanInfo($planID);

			$keyLimit = $planInfo['KeyLimit'];

			$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);

			$subscription_payment_data = array();

			$subscription_payment_data['Amount'] = urldecode('0.00');

			$subscription_payment_data['TransactionID'] = urldecode('');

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

			$this->UniversalModel->save(TABLE_USER, $update_user_role, 'ID', $userID);

			if ($from == 'pricing') {

				$this->session->set_userdata('UserRoleID', $update_user_role['UserRoleID']);

				$this->session->set_userdata('user_id', $userID);

				$this->session->set_userdata('subscription_plan_id', $planID);

				$this->session->set_userdata('UserSubscriptionID', $subscriptionID);

				$this->checkUserAuthorizePermission($this->session->userdata('CompanyID'), '', $update_user_role['UserRoleID'], $userID);

				//$this->companyCheckUser($userID,$subscription['SubscriptionPlanID'],$keyLimit,$this->session->userdata('CompanyID'));

				$this->setUserAccess($userID);

				$userInfo = $this->UserModel->getUserRowByUserID($userID);

			}



			//$this->session->set_userdata('user_name',$userInfo['Username']);*/



		}



	}





	public function ajaxsubscriptionOwner()
	{

		$this->load->model('CompanyModel', 'CompanyModel');

		$this->load->model('SubscriptionModel', 'SubscriptionModel');

		$userID = $this->session->userdata('user_id');

		$companyID = $this->session->userdata('CompanyID');

		$subscriptionOver = 0;

		if ($companyID != "" && $userID != "") {

			$checkOnwerInfo = $this->CompanyModel->getCompanyKeyInfo($companyID, $userID);

			$ownerID = $checkOnwerInfo['KeyOwner'];

			if ($ownerID != "") {



				$ownerSubscription = $this->SubscriptionModel->getUserLastSubscription($ownerID);



				if ($ownerSubscription['EndDate'] < date($this->config->item('sitedatedbrev'))) {



					$this->globalInfo['IsSubscriptionOver'] = 'yes';

					$this->globalInfo['subscriptionOverMessage'] = "you only have read only access until the Account(Key) owner renews their subscription!";



				}



			}

		}



		return $subscriptionOver;

	}



	/**

			 * Function Name - subscriptionUser()

			 * Function Description  -   checkOwnerSubscription

			 */

	public function ajaxsubscriptionUser()
	{



		$this->load->model('CompanyModel', 'CompanyModel');

		$this->load->model('SubscriptionModel', 'SubscriptionModel');

		$userID = $this->session->userdata('user_id');

		$companyID = $this->session->userdata('CompanyID');

		$subscriptionOver = 0;

		$ownerSubscription = $this->SubscriptionModel->getUserLastSubscription($userID);



		if ($this->session->userdata('UserRoleID') == USER_ROLE_FREE_PROFESSIONAL) {

			$this->load->model('UserModel', 'UserModel');

			$this->load->model('PeopleModel', 'PeopleModel');

			$this->load->model('VendorModel', 'VendorModel');

			$this->load->model('ClientModel', 'ClientModel');

			$this->load->model('DashboardModel', 'DashboardModel');

			//$this->load->helper('general');



			/* $userRecords = $this->UserModel->getUsersWithCompanyUser($offset,$config['per_page'],$orderBy ,$_GET,true);

							  //pr($userRecords);die();

							  $value = $userRecords[0];

							  $key 		= 0;

							  $clients 	= 0;

							  $vendors 	= 0;

							  $reps 		= 0;

							  $payment 	= 0;

							  $persons 	= 0;

							  $job_count 	= 0;

							  

							  if($value['compIds'] !=''){

								  $job_count = $this->UserModel->getJobByCompanyID($value['compIds']);	

								  $client_return =  $this->ClientModel->getClients('','','','','',$value['compIds']);

								  if(is_array($client_return)){

									  $client_return = count($client_return);

								  }

								  

								  $clients = ($client_return =='') ? 0 : $client_return; 

								  $vendor_return = $this->VendorModel->getVendors('','','','',$value['compIds']);

								  

								  if(is_array($vendor_return)){

									  $vendor_return = count($vendor_return);

								  }

								  

								  $vendors = ($vendor_return =='') ? 0 : $vendor_return; 

								  

								  $returnCnt = $this->PeopleModel->getPeoples('','','', array('people_type_hidden_salesperson'=>'on','people_type_hidden_manager'=>0,'people_type_hidden_subcontractor'=>0,'people_type_hidden_owner'=>0,'people_type_hidden_insuranceadjuster'=>0),$value['compIds']);

								  

								  $reps = (empty($returnCnt)) ? 0 : count($returnCnt); 

								  $payment = $this->UserModel->getPaymentByLocationID($value['compIds']);

								  $persons = $this->UserModel->getPersonByCompanyID($value['compIds']);

								  

								  

							  }

							  $keys = userKeys($value['UserID']);

							  $locations = $this->DashboardModel->getCompanyListByUserID($value['UserID'],$user_location='show');

							  $location = (empty($locations)) ? 0 : count($locations); 

							  $keys = explode('/',$keys); */

			//$reps = $record['reps'];

			//$total = $job_count + $clients + $vendors + $payment + $location + $persons +$keys[0];	





			//subscription will be continue after completed TOTALFREE_RECORDS subscription record becasue plan has changed  and amount will be charge end of month

			/* if($total>TOTALFREE_RECORDS){

									 $update_user_role['UserRoleID'] = USER_ROLE_FREE_USER;

									 $this->UniversalModel->save(TABLE_USER,$update_user_role,'ID',$userID);

									 $this->checkUserAuthorizePermission($this->session->userdata('CompanyID'),'',$update_user_role['UserRoleID'],$userID );

									 $this->setUserAccess($userID);

									 $this->session->set_userdata('UserRoleID',USER_ROLE_FREE_USER);

								 } */



		}











		//echo $ownerSubscription['EndDate'];die;

		//Currently user has downgraded automatically if not valid subscription

		/* if($ownerSubscription['EndDate'] < date('m-d-Y')) {

					   

							   $getAllSubscriptionByUserID = $this->SubscriptionModel->getAllSubscriptionByUserID($userID);

							   foreach($getAllSubscriptionByUserID as $data){



							   $this->db->where(array('SubscriptionID'=>$data['SubscriptionID']));

							   $res = $this->db->delete('subscription_package');

							   }

							   $this->globalInfo['IsSubscriptionOver'] = 'yes';

							   $this->globalInfo['subscriptionOverMessage'] = "You have been downgraded to a free user and have entered view only mode.  To edit any information, please delete all current keys or renew your subscription.";

							   

							   if($this->session->userdata('UserRoleID') != USER_ROLE_FREE_USER ){

							   //die("dd");

								   $update_user_role['UserRoleID'] = USER_ROLE_FREE_USER;

								   $this->UniversalModel->save(TABLE_USER,$update_user_role,'ID',$userID);

								   $this->checkUserAuthorizePermission($this->session->userdata('CompanyID'),'',$update_user_role['UserRoleID'],$userID );

								   $this->setUserAccess($userID);

								   $this->session->set_userdata('UserRoleID',USER_ROLE_FREE_USER);

							   }

							   

					   } */



		if ($this->session->userdata('UserRoleID') == USER_ROLE_FREE_USER) {

			$user_id = $this->session->userdata('user_id');

			$this->load->model('CompanyModel', 'CompanyModel');

			$getCompanyKeys = $this->CompanyModel->getCompanyKeys($user_id);

			$this->data['getCompanyKeys'] = $getCompanyKeys;

			if (count($getCompanyKeys) > 0 && is_array($getCompanyKeys)) {

				if (count($getCompanyKeys) > default_free_user_keys()) {

					$this->globalInfo['IsSubscriptionOver'] = 'yes';

				}

			} else {

				$this->globalInfo['IsSubscriptionOver'] = 'no';

			}





		}





	}



	public function ajaxcheckSubscriptionUser()
	{

		$this->globalInfo['IsSubscriptionOver'] = 'no';

		$this->globalInfo['subscriptionOverMessage'] = "";

		if ($this->session->userdata('UserRoleID') != USER_ROLE_ADMINISTRATOR && $this->session->userdata('UserRoleID') != USER_ROLE_CONTENT_ADMIN) {

			$subscriptionOver = $this->ajaxsubscriptionOwner();

			$subscriptionOver = $this->ajaxsubscriptionUser();

			/* 	if($this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR && $this->session->userdata('UserRoleID')!=USER_ROLE_CONTENT_ADMIN ){
								 } */

		}

		$this->data['IsSubscriptionOver'] = $this->globalInfo['IsSubscriptionOver'];

		$this->data['subscriptionOverMessage'] = $this->globalInfo['subscriptionOverMessage'];



	}





	public function defaultCompanyPaymentSetting($companyID = '')
	{

		if ($companyID != "") {

			$companyinfo = $this->UniversalModel->getRecord(TABLE_COMPANY, array('ID' => $companyID));

			$this->load->model('CompanyModel', 'CompanyModel');

			$companyPaymentSettings = $this->CompanyModel->paymentSettingsInfo($companyinfo->PaymentSettingsID);

			$this->data['companyPaymentSettings'] = $companyPaymentSettings;
		}
	}



	/*
				 @getUserLoggedDetail
				 This is getting all user detail according to logged user id

			 */

	public function getUserLoggedDetail($userid)
	{

		$data = array();

		$data['companyId'] = $this->session->userdata('CompanyID');

		$data['userRoleId'] = $this->session->userdata('UserRoleID');

		$data['personId'] = $this->session->userdata('PersonID');

		$data['userId'] = $userid;

		return $data;

	}



	public function getAdvanceSeachInfo()
	{

		$this->load->model('JobModel', 'JobModel');

		$this->load->model('PaymentModel', 'PaymentModel');

		$this->load->model('ClientModel', 'ClientModel');

		$this->data['ASJobStatus'] = $this->JobModel->getJobStatus();

		$salesperson = $this->PaymentModel->getSalesperson('', '', array('person.FirstName', 'asc'));

		$this->data['ASsalesperson'] = $salesperson;

		$this->data['ASjob'] = $this->PaymentModel->getJobs();

		$this->data['ASClients'] = $this->ClientModel->getClients();

		//pr($this->data['ASjob']);

		//pr($this->data['ASClients']);



	}

	/*
		   @Added by: Ahan kumar
		   @added on 07-10-2019
		   @Methid: createDefaultCompanyAccount
		   @Description:Read account from csv and create account
		  */
	public function createDefaultCompanyAccount($companyID, $userID)
	{

		define('ACCOUNT_CSV_PATH', 'assets/accountsCsv/account.csv');

		$payment_cat = array();

		if (($handle = fopen(ACCOUNT_CSV_PATH, "r")) !== FALSE) {

			while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {

				$num = count($data);

				for ($c = 0; $c < $num; $c++) {

					$payment_cat[] = $data[$c];

				}
			}
			fclose($handle);

		}

		$pi = 0;

		foreach ($payment_cat as $acc_pay) {

			if ($pi > 0) {

				list($accountType, $accountCategory, $accountName, $accNumber) = explode(";", $acc_pay);

				$this->createPaymentAccount($companyID, $accountName, '0', $userID, $accountType, $accountCategory, $accNumber);

			}

			$pi++;
		}
	}

} //end class