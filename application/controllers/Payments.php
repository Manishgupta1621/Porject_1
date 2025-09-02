<?php if (!defined('BASEPATH'))
	exit('No direct script access allowed');



class Payments extends MY_Controller
{



	var $data = array();



	var $error = array();



	var $template = array();



	var $middle = '';



	var $left = '';



	var $right = '';



	var $paymentInfo = array();



	var $depositParentID = '';



	public function __construct()
	{

		

		parent::__construct();



		parent::gettheme();



		parent::validateUserLogin();



		//$this->load->model('JobModel','JobModel');







		$this->load->model('PaymentModel', 'PaymentModel');



		$this->load->model('VendorModel', 'VendorModel');



		$this->load->model('ClientModel', 'ClientModel');



		$this->load->model('CompanyModel');



		$this->load->model('PeopleModel', 'PeopleModel');



		$this->load->helper(array('general', 'payment'));



		$rote_mtd = array('viewexpenses', 'viewpaybalance', 'viewprintjobs');

		

		if (!in_array($this->uri->segment(2), $rote_mtd)) {


			$this->defaultCompanyPaymentSetting($this->session->userdata('CompanyID'));
			//$this->load->controller('Jobpayment');



		}



		do_magic();



		if (check_privileges('payments-page') == false) {



			redirect("dashboard/nopermisson");



		}



	}











	/********************************
	 * Function Name: get_recipitent_list
	 * Function Description: Get list of all recipitent list
	 ********************************/


	public function get_recipitent_list()
	{

		//$data = array();

		//$searchData['entity_name'] = $this->input->post('entity_name');

		$dataRecords = $this->PaymentModel->searchEntityData('', 0, 10000);

		$i = 0;

		//	echo $this->db->last_query();

		foreach ($dataRecords as $record) {



			if ($record['ClientName'] != NULL) {



				$data[$i]['label'] = htmlspecialchars_decode($record['ClientName'] . " ");



				$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);



				$data[$i]['category'] = htmlspecialchars_decode("Client");



			} elseif ($record['PersonName'] != NULL) {



				$data[$i]['label'] = htmlspecialchars_decode($record['PersonName'] . " ");



				$data[$i]['Name'] = htmlspecialchars_decode($record['PersonName']);



				$data[$i]['category'] = htmlspecialchars_decode("People");



			} elseif ($record['VendorName'] != NULL) {



				$data[$i]['label'] = htmlspecialchars_decode($record['VendorName'] . " ");



				$data[$i]['Name'] = htmlspecialchars_decode($record['VendorName']);



				$data[$i]['category'] = htmlspecialchars_decode("Vendor");



			} elseif ($record['Name'] != NULL) {



				$data[$i]['label'] = htmlspecialchars_decode($record['Name'] . " ");



				$data[$i]['Name'] = htmlspecialchars_decode($record['Name'] . " ");



				$data[$i]['category'] = htmlspecialchars_decode("Micellaneous");







			} else {



				$data[$i]['Name'] = '';



			}















			$data[$i]['EntityID'] = htmlspecialchars_decode($record['EntityID']);



			$i++;







		}







		return $data;











	}







	public function getAccountsList()
	{







		$category = $this->input->post('category');



		$type = $this->input->post('Actype');



		$selectedAccount = $this->input->post('selectedAccount');



		$selectedEntyityId = $this->input->post('selectedEntyityId');



		$selectedEntyity = $this->input->post('selectedEntyity');







		/* $alldata = array('bank'=>array('',''),'cash'=>array(),'Liability'=>array() );



			  $accounts = $this->PaymentModel->getAccountsByCat( 'account', $category, $type ); */



		//pr($this->data["AccountRecords"]);



		//echo getAccountByCatHtml($accounts);







		$acArr = array();







		//pr($this->data["AccountRecords"]["Category"]["Cash"]);



		if ($category == 'bank_cash') {



			$acArr = array_merge($this->data["AccountRecords"]["Category"]["Bank"], $this->data["AccountRecords"]["Category"]["Cash"]);



			echo getAccountByCatHtml($acArr, $selectedAccount);



		} elseif ($type == 'Liability') {



			$acArr = $this->data["AccountRecords"]["Type"]["Liability"];



			echo getAccountByCatHtml($acArr, $selectedAccount);



		} elseif ($type == 'Expense Accounts') {



			$acArr = $this->data["AccountRecords"]["Type"][$category];



			echo getAccountByCatHtml($acArr, $selectedAccount);



		} elseif ($type == 'Charge Accounts') {

			//array('Vendors'=>'Vendors','Sales Reps'=>'Sales Reps','Sales Managers'=>'Sales Managers','Sub Contractors'=>'Sub Contractors','Insurance Adjustors'=>'Insurance Adjustors','Owners'=>'Owners','General Managers'=>'General Managers','Accountants'=>'Accountants','Clients'=>'Clients'); 


			if ($category == "Vendors") {

				$vendorRecords = $this->VendorModel->getVendors($offset, $config['per_page'], $orderBy, $_GET);

				//pr($vendorRecords);

				echo chargeAccountHtml($vendorRecords, "Vendors", $selectedEntyityId);

			} elseif ($category == "Sales Reps") {

				$salespdata = $this->PeopleModel->getPeoples($offset, $config['per_page'], $orderBy, array('people_type_hidden_salesperson' => 'on', 'people_type_hidden_manager' => 0, 'people_type_hidden_subcontractor' => 0, 'people_type_hidden_owner' => 0, 'people_type_hidden_insuranceadjuster' => 0));

				echo chargeAccountHtml($salespdata, "Sales Reps", $selectedEntyityId);

			} elseif ($category == "Sales Managers") {

				$managerdata = $this->PeopleModel->getPeoples($offset, $config['per_page'], $orderBy, array('people_type_hidden_salesperson' => 0, 'people_type_hidden_manager' => 'on', 'people_type_hidden_subcontractor' => 0, 'people_type_hidden_owner' => 0, 'people_type_hidden_insuranceadjuster' => 0));

				//pr($managerdata);

				echo chargeAccountHtml($managerdata, "Sales Managers", $selectedEntyityId);

			} elseif ($category == "Sub Contractors") {

				$subcontractdata = $this->PeopleModel->getPeoples($offset, $config['per_page'], $orderBy, array('people_type_hidden_salesperson' => 0, 'people_type_hidden_manager' => 0, 'people_type_hidden_subcontractor' => 'on', 'people_type_hidden_owner' => 0, 'people_type_hidden_insuranceadjuster' => 0));

				//pr($subcontractdata);

				echo chargeAccountHtml($subcontractdata, "Sub Contractors", $selectedEntyityId);

			} elseif ($category == "Insurance Adjustors") {

				$insurancedata = $this->PeopleModel->getPeoples($offset, $config['per_page'], $orderBy, array('people_type_hidden_salesperson' => 0, 'people_type_hidden_manager' => 0, 'people_type_hidden_subcontractor' => 0, 'people_type_hidden_owner' => 0, 'people_type_hidden_insuranceadjuster' => 'on'));

				echo chargeAccountHtml($insurancedata, "Insurance Adjustors", $selectedEntyityId);

			} elseif ($category == "Owners") {

				$ownerdata = $this->PeopleModel->getPeoples($offset, $config['per_page'], $orderBy, array('people_type_hidden_salesperson' => 0, 'people_type_hidden_manager' => 0, 'people_type_hidden_subcontractor' => 0, 'people_type_hidden_owner' => 'on', 'people_type_hidden_insuranceadjuster' => 0));

				//pr($ownerdata);

				echo chargeAccountHtml($ownerdata, "Owners", $selectedEntyityId);

			} elseif ($category == "General Managers") {


			} elseif ($category == "Accountants") {


			} elseif ($category == "Clients") {


				$UserCompanyRoleList = $this->JobModel->getPersonRoleList();

				$clientRecords = $this->ClientModel->getClients($offset, $config['per_page'], $orderBy, $_GET, $UserCompanyRoleList);

				//pr($clientRecords);

				echo chargeAccountHtml($clientRecords, "Clients", $selectedEntyityId);

			}

			//$acArr = $this->data["AccountRecords"]["Type"][$category];

		} else {

			$acArr = $this->data["AccountRecords"]["Category"][$category];

			//pr($this->data["AccountRecords"]);

			echo getAccountByCatHtml($acArr, $selectedAccount);

		}

	}

	/**
	 * edited by Shakti on 05 Dec. 2017
	 * Function Name - accounts()
	 * Function Description  -   Show ALL accounts
	 */

	public function accounts($tab = false)
	{
		//echo "here";exit;
		$offset = 0;

		if (isset($_GET['per_page']) && $_GET['per_page'] != "" && $tab != 'tab2') {

			$offset = $_GET['per_page'];

		}

		/*******Code by Anant 12 dec2016*********/
		/*
				 $accountType=$this->checkTypeAccount($this->input->post('account_id'));
				 $this->data['get_recipitent_list']=$this->jobpayment->get_recipitent_list();			
				 $this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom);			
				 $this->data['PaymentCategories'] = $this->PaymentModel->searchPaymentExpenseFinance();			
				 $this->data['AccountOption'] = $this->PaymentModel->getAccounts();
				 */
		/*******Code by Anant 12 dec2016*********/

		$this->data['get_recipitent_list'] = $this->get_recipitent_list();

		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom);

		$this->data['PaymentCategories'] = $this->PaymentModel->accountInfoView(); //$this->PaymentModel->searchPaymentExpenseFinance();

		$this->data['PaymentCategories_expense'] = $this->PaymentModel->searchPaymentExpenseFinance();

		$payment_type = ROLE_MISCELLANEOUS;

		$this->data['expense_cat'] = $this->getExpenseCatlist($payment_type);

		$this->data['recipient_list'] = $this->get_recipitent_list();

		//pr($this->data['recipient_list']);

		$this->data['AccountOption'] = $this->PaymentModel->getAccounts();

		$this->data['CompanyAddresses'] = $this->CompanyModel->getCompanyAddress($this->session->userdata('CompanyID'));

		$this->data['CompanyName'] = $this->UniversalModel->getRecords(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')));

		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());

		$UserCompanyRoleList = $this->JobModel->getPersonRoleList();

		$clientRecords = $this->ClientModel->getClients($offset, $config['per_page'], $orderBy, $_GET, $UserCompanyRoleList);

		$tr = 0;

		foreach ($clientRecords as $ulist) {

			$currentPaymentRecords = $this->PaymentModel->getPayments($_GET['start'], count($totalRecords), array('payment.Date', 'desc'), $_GET, $ulist["EntityID"], 'entity');

			//print_r($currentPaymentRecords);

			$currentBalanceAmount = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);

			$clientRecords[$tr]["accountbalcnce"] = $currentBalanceAmount;

			$tr++;

		}











		//pr($clientRecords);



		$this->data['clientRecords'] = $clientRecords;







		$vendorRecords = $this->VendorModel->getVendors($offset, $config['per_page'], $orderBy, $_GET);







		$tr = 0;



		foreach ($vendorRecords as $ulist) {







			$currentPaymentRecords = $this->PaymentModel->getPayments($_GET['start'], count($totalRecords), array('payment.Date', 'desc'), $_GET, $ulist["EntityID"], 'entity');







			$currentBalanceAmount = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);



			$vendorRecords[$tr]["accountbalcnce"] = $currentBalanceAmount;



			$tr++;



		}







		$this->data['vendorRecords'] = $vendorRecords;



		//people_type_hidden_salesperson=0&people_type_hidden_manager=0&people_type_hidden_subcontractor=0&people_type_hidden_insuranceadjuster=0&people_type_hidden_owner=0



		$salespdata = $this->data['salespersonREC'] = $this->PeopleModel->getPeoples($offset, $config['per_page'], $orderBy, array('people_type_hidden_salesperson' => 'on', 'people_type_hidden_manager' => 0, 'people_type_hidden_subcontractor' => 0, 'people_type_hidden_owner' => 0, 'people_type_hidden_insuranceadjuster' => 0));



		$tr = 0;



		foreach ($salespdata as $ulist) {







			$currentPaymentRecords = $this->PaymentModel->getPayments($_GET['start'], count($totalRecords), array('payment.Date', 'desc'), $_GET, $ulist["EntityID"], 'entity');



			//print_r($currentPaymentRecords);



			$currentBalanceAmount = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);



			$salespdata[$tr]["accountbalcnce"] = $currentBalanceAmount;



			$tr++;



		}







		$this->data['salespersonREC'] = $salespdata;











		$managerdata = $this->PeopleModel->getPeoples($offset, $config['per_page'], $orderBy, array('people_type_hidden_salesperson' => 0, 'people_type_hidden_manager' => 'on', 'people_type_hidden_subcontractor' => 0, 'people_type_hidden_owner' => 0, 'people_type_hidden_insuranceadjuster' => 0));







		$tr = 0;



		foreach ($managerdata as $ulist) {







			$currentPaymentRecords = $this->PaymentModel->getPayments($_GET['start'], count($totalRecords), array('payment.Date', 'desc'), $_GET, $ulist["EntityID"], 'entity');



			//print_r($currentPaymentRecords);



			$currentBalanceAmount = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);



			$managerdata[$tr]["accountbalcnce"] = $currentBalanceAmount;



			$tr++;



		}



		$this->data['managerREC'] = $managerdata;











		$subcontractdata = $this->PeopleModel->getPeoples($offset, $config['per_page'], $orderBy, array('people_type_hidden_salesperson' => 0, 'people_type_hidden_manager' => 0, 'people_type_hidden_subcontractor' => 'on', 'people_type_hidden_owner' => 0, 'people_type_hidden_insuranceadjuster' => 0));



		$tr = 0;



		foreach ($subcontractdata as $ulist) {







			$currentPaymentRecords = $this->PaymentModel->getPayments($_GET['start'], count($totalRecords), array('payment.Date', 'desc'), $_GET, $ulist["EntityID"], 'entity');



			//print_r($currentPaymentRecords);



			$currentBalanceAmount = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);



			$subcontractdata[$tr]["accountbalcnce"] = $currentBalanceAmount;



			$tr++;



		}



		$this->data['subcontractorREC'] = $subcontractdata;











		$insurancedata = $this->PeopleModel->getPeoples($offset, $config['per_page'], $orderBy, array('people_type_hidden_salesperson' => 0, 'people_type_hidden_manager' => 0, 'people_type_hidden_subcontractor' => 0, 'people_type_hidden_owner' => 0, 'people_type_hidden_insuranceadjuster' => 'on'));







		$tr = 0;



		foreach ($insurancedata as $ulist) {







			$currentPaymentRecords = $this->PaymentModel->getPayments($_GET['start'], count($totalRecords), array('payment.Date', 'desc'), $_GET, $ulist["EntityID"], 'entity');



			//print_r($currentPaymentRecords);



			$currentBalanceAmount = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);



			$insurancedata[$tr]["accountbalcnce"] = $currentBalanceAmount;



			$tr++;



		}



		$this->data['insuranceadjusterREC'] = $insurancedata;







		$ownerdata = $this->PeopleModel->getPeoples($offset, $config['per_page'], $orderBy, array('people_type_hidden_salesperson' => 0, 'people_type_hidden_manager' => 0, 'people_type_hidden_subcontractor' => 0, 'people_type_hidden_owner' => 'on', 'people_type_hidden_insuranceadjuster' => 0));











		$tr = 0;



		foreach ($ownerdata as $ulist) {







			$currentPaymentRecords = $this->PaymentModel->getPayments($_GET['start'], count($totalRecords), array('payment.Date', 'desc'), $_GET, $ulist["EntityID"], 'entity');



			//print_r($currentPaymentRecords);



			$currentBalanceAmount = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);



			$ownerdata[$tr]["accountbalcnce"] = $currentBalanceAmount;



			$tr++;



		}



		$this->data['ownerREC'] = $ownerdata;















		$peopledata = $this->PeopleModel->getPeoples($offset, $config['per_page'], $orderBy);







		//pr($peopledata);







		$tr = 0;



		foreach ($peopledata as $ulist) {







			$currentPaymentRecords = $this->PaymentModel->getPayments($_GET['start'], count($totalRecords), array('payment.Date', 'desc'), $_GET, $ulist["EntityID"], 'entity');



			//print_r($currentPaymentRecords);



			$currentBalanceAmount = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);



			$peopledata[$tr]["accountbalcnce"] = $currentBalanceAmount;



			$tr++;



		}



		$this->data['peopleREC'] = $peopledata;











		/////////////////////////////////////////////////////////



		/////////////////////////////////////////////////////////



		/////////////////////////////////////////////////////////







		if ($this->input->get('pagelimit')) {



			$pagelimit = $this->input->get('pagelimit');



		} else {



			$pagelimit = DEFAULT_PAGINATION_LIMIT;



		}











		$this->load->library('pagination');



		$config['per_page'] = $pagelimit;



		$config['uri_segment'] = 3;



		$config['next_link'] = 'Next';



		$config['prev_link'] = 'Prev';



		$config['page_query_string'] = TRUE;















		/*if dates are not posted*/







		$this->data['accountRecords'] = $this->PaymentModel->getAccounts('accountList');





		//pr($this->data['accountRecords']);





		/* general ledger*******************************



				 *



				 *Searching as per date	for general ledger



				 */







		$currentDate = new DateTime('now');



		$prevmonthDate = $currentDate->modify('-1 month')->format('m/d/Y');







		if (!$_GET['report_from'] && !$_GET['report_to']) {



			$this->data['report_from'] = $prevmonthDate;



			$this->data['report_to'] = date('m/d/Y');



		} else {



			$this->data['report_from'] = $_GET['report_from'];



			$this->data['report_to'] = $_GET['report_to'];



		}







		$where = array('start_date' => date($this->config->item('sitedatedbrev'), strtotime($this->data['report_from'])), 'end_date' => date($this->config->item('sitedatedbrev'), strtotime($this->data['report_to'])));







		$ledgerdata = array();



		$ii = 0;



		if (!empty($this->data['accountRecords'])) {

			//pr($this->data['accountRecords']); die;





			foreach ($this->data['accountRecords'] as $accountRec) {



				if (in_array($accountRec["Type"], array("Liability", "Asset", "Capital", "Invoices"))) {



					$ledgerdata[$ii] = $accountRec;

					/*Added by Shakti on 07 Dec. 2017*/

					if ($tab == 'tab4') {

						$ledgerdata[$ii]["Account"] = $this->PaymentModel->getPayments('', '', array('payment.Date', 'Desc'), $where, $accountRec["AccountID"], '', '');

					} else {

						$ledgerdata[$ii]["Account"] = $this->PaymentModel->getPayments(0, 10, array('payment.Date', 'Desc'), $where, $accountRec["AccountID"], '', '');

					}



					$totalamount = $this->PaymentModel->getPayments('', '', array('payment.Date', 'Desc'), $where, $accountRec["AccountID"]);



					$ledgerdata[$ii]["Balance"] = $this->PaymentModel->getPaymentAmount($totalamount);







					$totalamount_native = $this->PaymentModel->getPayments('', '', array('payment.Date', 'Desc'), null, $accountRec["AccountID"]);



					$ledgerdata[$ii]["native_balance"] = $this->PaymentModel->getPaymentAmount($totalamount_native);







					$ii++;



				}



			}



		}



		//pr($ledgerdata); die();







		$this->data['ledgerdata'] = $ledgerdata;





		/* general journal*******************************



				 *



				 *Searching as per date	for general journal



				 */







		$postData = $_GET;



		$postData["tab"] = 'journal';



		$SearchPaging = $this->paramData($postData);







		$config['base_url'] = base_url() . '/payments/accounts' . $SearchPaging;



		$this->data['SearchPaging'] = $SearchPaging;







		$where = array('start_date' => date($this->config->item('sitedatedbrev'), strtotime($this->data['report_from'])), 'end_date' => date($this->config->item('sitedatedbrev'), strtotime($this->data['report_to'])));







		$config['total_rows'] = $this->PaymentModel->getPaymentsCreditDebit_comm('', '', array('payment.Date', 'Desc'), $where, 'All', '', 'account_list', true);



		$this->pagination->initialize($config);







		$paging = pagingDisplay($config['total_rows'], $this->pagination->cur_page, $this->pagination->per_page);



		$this->data['paging_result_start_journal'] = $paging['paging_result_start'];



		$this->data['paging_result_end_journal'] = $paging['paging_result_end'];



		$this->data['paging_result_total_journal'] = $paging['paging_result_total'];







		$this->data['page'] = $offset;



		$this->data['paginglinks_journal'] = $this->pagination->create_links();







		/*Added by Shakti on 07 Dec. 2017*/



		if ($tab == 'tab5') {

			$accounts_data = $this->PaymentModel->getPayments('', '', array('payment.Date', 'Desc'), $where, 'All', '', 'account_list');



		} else {



			$accounts_data = $this->PaymentModel->getPayments($offset, $config['per_page'], array('payment.Date', 'Desc'), $where, 'All', '', 'account_list');



		}







		$this->data['accounts_data'] = $accounts_data;







		//$this->data['paginglinks_journal'] = $this->pagination->create_links();











		/*END Searching as per date	



				 *



				 */



		/*Added by Shakti on 05 Dec. 2017*/



		if ($tab == 'tab2') {

			$datas = array();



			$company_name = $this->UniversalModel->getRecord(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')))->Name;



			$headers = array('');

			$headers = array(' ', 'Name', 'Nick Name', 'Email Address', 'Type', 'Balance', 'Phone Number');



			if (isset($vendorRecords) && $vendorRecords != "") {

				array_push($datas, array('Vendor'));

				foreach ($vendorRecords as $record) {



					if ($record["accountbalcnce"] > 0) {

						$area_code = '';

						if ($record['AreaCode'] != "") {

							$area_code = '(' . $record['AreaCode'] . ')-';

						}



						array_push($datas, array(' ', $record['Name'], $record['NickName'], $record['EmailAddress'], '', '$' . number_format($record["accountbalcnce"], 2), $area_code . $record['Number']));

					}

				}

			}



			if (isset($salespdata) && $salespdata != "") {

				array_push($datas, array('Sales Person'));

				foreach ($salespdata as $record) {



					if ($record["accountbalcnce"] > 0) {

						$area_code = '';

						if ($record['AreaCode'] != "") {

							$area_code = '(' . $record['AreaCode'] . ')-';

						}

						array_push($datas, array(' ', $record['FirstName'] . ' ' . $record['LastName'], ' ', $record['EmailAddress'], $record['company_role'], '$' . number_format($record["accountbalcnce"], 2), $area_code . $record['Number']));

					}

				}

			}



			if (isset($managerdata) && $managerdata != "") {

				array_push($datas, array('Sales Manager'));

				foreach ($managerdata as $record) {



					if ($record["accountbalcnce"] > 0) {

						$area_code = '';

						if ($record['AreaCode'] != "") {

							$area_code = '(' . $record['AreaCode'] . ')-';

						}

						array_push($datas, array(' ', $record['FirstName'] . ' ' . $record['LastName'], ' ', $record['EmailAddress'], $record['company_role'], '$' . number_format($record["accountbalcnce"], 2), $area_code . $record['Number']));

					}

				}

			}



			if (isset($subcontractdata) && $subcontractdata != "") {

				array_push($datas, array('Sub Contractor'));

				foreach ($subcontractdata as $record) {



					if ($record["accountbalcnce"] > 0) {

						$area_code = '';

						if ($record['AreaCode'] != "") {

							$area_code = '(' . $record['AreaCode'] . ')-';

						}

						array_push($datas, array(' ', $record['FirstName'] . ' ' . $record['LastName'], ' ', $record['EmailAddress'], $record['company_role'], '$' . number_format($record["accountbalcnce"], 2), $area_code . $record['Number']));

					}

				}

			}



			if (isset($insurancedata) && $insurancedata != "") {

				array_push($datas, array('Insurance Adjuster'));

				foreach ($insurancedata as $record) {



					if ($record["accountbalcnce"] > 0) {

						$area_code = '';

						if ($record['AreaCode'] != "") {

							$area_code = '(' . $record['AreaCode'] . ')-';

						}

						array_push($datas, array(' ', $record['FirstName'] . ' ' . $record['LastName'], ' ', $record['EmailAddress'], $record['company_role'], '$' . number_format($record["accountbalcnce"], 2), $area_code . $record['Number']));

					}

				}

			}



			if (isset($ownerdata) && $ownerdata != "") {

				array_push($datas, array('Owner'));

				foreach ($ownerdata as $record) {



					if ($record["accountbalcnce"] > 0) {

						$area_code = '';

						if ($record['AreaCode'] != "") {

							$area_code = '(' . $record['AreaCode'] . ')-';

						}

						array_push($datas, array(' ', $record['FirstName'] . ' ' . $record['LastName'], ' ', $record['EmailAddress'], $record['company_role'], '$' . number_format($record["accountbalcnce"], 2), $area_code . $record['Number']));

					}

				}

			}



			if (isset($clientRecords) && $clientRecords != "") {

				array_push($datas, array('Client'));

				foreach ($clientRecords as $record) {



					if ($record["accountbalcnce"] > 0) {

						$area_code = '';

						if ($record['AreaCode'] != "") {

							$area_code = '(' . $record['AreaCode'] . ')-';

						}

						array_push($datas, array(' ', $record['FirstName'] . ' ' . $record['LastName'], ' ', $record['EmailAddress'], ' ', '$' . number_format($record["accountbalcnce"], 2), $area_code . $record['Number']));

					}

				}

			}



			if (isset($peopledata) && $peopledata != "") {

				array_push($datas, array('People'));

				foreach ($peopledata as $record) {



					if ($record["accountbalcnce"] > 0) {

						$area_code = '';

						if ($record['AreaCode'] != "") {

							$area_code = '(' . $record['AreaCode'] . ')-';

						}

						array_push($datas, array(' ', $record['FirstName'] . ' ' . $record['LastName'], ' ', $record['EmailAddress'], $record['company_role'], '$' . number_format($record["accountbalcnce"], 2), $area_code . $record['Number']));

					}

				}

			}



			generateCSV($datas, $headers, 'charge_account.csv', $company_name);

			die;



		}



		// /*Added by Shakti on 06 Dec. 2017*/



		if ($tab == 'tab4') {

			$datas = array();

			$company_name = $this->UniversalModel->getRecord(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')))->Name;



			$headers = array('');

			$headers = array(' ', 'Date', 'Account', 'Debit', 'Credit', 'Amount', 'Balance');

			if (isset($ledgerdata) && $ledgerdata != "") {

				foreach ($ledgerdata as $records) {

					if (!empty($records["Account"]) && !empty($records['Balance'])) {



						$amount_balance = $records["Balance"];

						$native_balance = $records["native_balance"];

						array_push($datas, array($records["Name"], ' ', ' ', ' ', ' ', ' ', '$' . number_format($native_balance, 2, ".", ",")));

						foreach ($records["Account"] as $record) {

							$Debit = null;

							$Credit = null;

							if ($record["Amount"] < 0) {

								$Credit = '$' . number_format(abs($record["Amount"]), 2, ".", ",");

							} else {

								$Debit = '$' . number_format(abs($record["Amount"]), 2, ".", ",");

							}

							array_push($datas, array(' ', date("m/d/Y", strtotime($record["Date"])), $record['Debitname'], $Debit, $Credit, '$' . number_format($record["Amount"], 2, ".", ","), '$' . number_format($amount_balance, 2, ".", ",")));



							$amount_balance = $amount_balance - $record["Amount"];

						}

					}

				}

			}

			generateCSV($datas, $headers, 'general_ledger.csv', $company_name);

			die;

		}



		// /*Added by Shakti on 06 Dec. 2017*/



		if ($tab == 'tab5') {

			$datas = array();

			$company_name = $this->UniversalModel->getRecord(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')))->Name;

			$headers = array('');

			$headers = array('Date', 'Account', 'Debit', 'Credit');

			if (isset($accounts_data) && $accounts_data != "") {

				foreach ($accounts_data as $accountid => $journal) {



					if (isset($journal["SplitPayment"]) && !empty($journal["SplitPayment"])) {

						foreach ($journal["SplitPayment"] as $journalsplit) {

							$Debit = ' ';

							$Credit = ' ';

							if ($journalsplit["ptype"] == 'Credit') {

								$Credit = '$' . number_format($journalsplit["sumAmount"], 2, ".", ",");

							} else {

								$Debit = '$' . number_format($journalsplit["sumAmount"], 2, ".", ",");

							}

							array_push($datas, array(date("m/d/Y", strtotime($journalsplit["Date"])), $journalsplit["AccountName"], $Debit, $Credit));

							array_push($datas, array(' '));

						}

					} else {

						array_push($datas, array(date("m/d/Y", strtotime($journal["Date"])), $journal["Debitname"], '$' . $journal["Amount"], ' '));

						array_push($datas, array(date("m/d/Y", strtotime($journal["Date"])), $journal["AccountName"], ' ', '$' . $journal["Amount"]));

						array_push($datas, array(' '));

					}

				}

			}

			generateCSV($datas, $headers, 'general_journal.csv', $company_name);

			die;

		}



		/*  

					 @Developer: Ahan

					 @Method: from Payments.php

					 @Params: 

					 @Creation Date: 1/31/2019

					 @Description: get all invoices and estimants

				 */



		/*  

					 @Developer: Ahan

					 @Method: from payments.php

					 @Params: 

					 @Creation Date: 2/1/2019

					 @Description: worked on invoice/estimant report date filters conditions.

				 */



		/*------- condition for invoice report ------------*/

		// $currentDateInvEst = new DateTime('now');



		// if(isset($_GET["invoice_report_from"]) && $_GET["invoice_report_from"]!='' ){



		// $invoice_report_from = $this->data['invoice_report_from'] = date($this->config->item('sitedatedbrev'),strtotime($_GET["invoice_report_from"]));



		// }



		// if(!$invoice_report_from){



		// $prevYearDate = $currentDateInvEst->modify('-1 year')->format($this->config->item('sitedatedbrev'));

		// $this->data['invoice_report_from'] = $invoice_report_from = $prevYearDate;



		// }



		// if(isset($_GET["invoice_report_to"]) && $_GET["invoice_report_to"]!='' ){



		// $invoice_report_to = $this->data['invoice_report_to'] = date($this->config->item('sitedatedbrev'),strtotime($_GET["invoice_report_to"]));



		// }



		// if(!$invoice_report_to){



		// $this->data['invoice_report_to'] = $invoice_report_to = date($this->config->item('sitedatedbrev'));



		// }



		/*--------------------------------------------------*/



		/*------- condition for estimant report ------------*/

		// if(isset($_GET["estimant_report_from"]) && $_GET["estimant_report_from"]!='' ){



		// $estimant_report_from = $this->data['estimant_report_from'] = date($this->config->item('sitedatedbrev'),strtotime($_GET["estimant_report_from"]));



		// }



		// if(!$estimant_report_from){



		// $prevYearDate = $currentDateInvEst->modify('-1 year')->format($this->config->item('sitedatedbrev'));



		// $this->data['estimant_report_from'] = $estimant_report_from = $prevYearDate;



		// }



		// if(isset($_GET["estimant_report_to"]) && $_GET["estimant_report_to"]!='' ){



		// $estimant_report_to = $this->data['estimant_report_to'] = date($this->config->item('sitedatedbrev'),strtotime($_GET["estimant_report_to"]));



		// }	



		// if(!$estimant_report_to){



		// $this->data['estimant_report_to'] = $estimant_report_to = date($this->config->item('sitedatedbrev'));



		// }	

		/*--------------------------------------------------*/





		$this->data['all_invoices'] = $this->JobModel->getInvoices(NULL, $this->session->userdata('CompanyID'), NULL, $this->data['report_from'], $this->data['report_to']);

		//echo $this->db->last_query();die();

		// echo "<pre>";

		// print_r($this->data['all_invoices']);

		// die;	



		$this->data['all_estimants'] = $this->JobModel->getEstimants(NULL, $this->session->userdata('CompanyID'), NULL, $this->data['report_from'], $this->data['report_to']);



		/*

				 *--------------------------------------------------------------------------------------------------------------

				 */

		if (isset($_GET["test"])) {



			$this->load->view('payments/account_list_html', $this->data);



		} else {



			$this->load->view('payments/account_list', $this->data);



		}











	}







	/********************************



		   * Function Name - get_expense_cat()



		   * Function Description: get listing of all expense categories



		  **********************************/







	public function getExpenseCatlist($payment_type)
	{



		$payment_type = ($payment_type) ? $payment_type : $this->input->get('param');







		if ($payment_type == 9) {



			$dataRecords = $this->PaymentModel->searchPaymentExpenseData('', $payment_type);



		} else if ($payment_type == 3 || $payment_type == 1 || $payment_type == 2) {



			$dataRecords = $this->PaymentModel->searchPaymentExpenseDataLabor('', $payment_type);



		} else if ($payment_type == 8) {



			$dataRecords = $this->PaymentModel->searchPaymentExpenseDataMisc('', $payment_type);



		} else {



			$dataRecords = $this->PaymentModel->searchPaymentExpenseDataCogs('', $payment_type);



		}



		$i = 0;



		foreach ($dataRecords as $record) {



			if ($record['Category'] != NULL) {



				$data[$i]['label'] = htmlspecialchars_decode($record['Name'] . " ");



				$data[$i]['Name'] = htmlspecialchars_decode($record['Name']);



				$data[$i]['EntityID'] = htmlspecialchars_decode($record['Number']);



			}



			$i++;



		}







		return $data;



	}











	/**



		  * Function Name - index()



		  * Function Description  -   Show ALL Payments



		  */



	public function index()
	{



		//echo $this->input->get('export'); die();



		if (isset($_GET['export'])) {

			redirect(base_url('payments/export_payments/' . $_GET['AccountID'] . '?' . $_SERVER["QUERY_STRING"]));
			die();

		}



		$this->data['get_recipitent_list'] = $this->get_recipitent_list();



		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom);



		$this->data['PaymentCategories_expense'] = $this->PaymentModel->searchPaymentExpenseFinance();







		$this->data['PaymentCategories'] = $this->PaymentModel->accountInfoView();



		$this->data['AccountOption'] = $this->PaymentModel->getAccounts();



		$this->data['CompanyAddresses'] = $this->CompanyModel->getCompanyAddress($this->session->userdata('CompanyID'));



		$this->data['CompanyName'] = $this->UniversalModel->getRecords(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')));



		if ($this->input->get('AccountID')) {


			$AccountID = $this->input->get('AccountID');


		} elseif ($this->input->post('AccountID')) {

			$AccountID = $this->input->post('AccountID');

		} else {

			$AccountID = '';



		}



		//echo '<pre>'; print_r($this->data); die;



		$offset = 0;



		if (isset($_GET['per_page']) && $_GET['per_page'] != "") {



			$offset = $_GET['per_page'];



		}



		$requestData = $_GET;



		$postData = $requestData;



		$PagingParam = $this->paramData($requestData);



		$sortField = 'payment.Date';



		$sortOrder = 'desc';



		$showCursor = '';



		// Sorting Field Name



		$sortOrderDate = 'desc';



		$sortOrderDirection = 'desc';



		$sortOrderCheckNum = 'asc';



		$sortOrderNote = 'asc';



		$sortOrderAmount = 'asc';



		$sortOrderName = 'desc';



		$sortOrderFromName = 'asc';



		$sortOrderClientName = 'desc';



		$showCursorClientName = '';



		$showCursorDirection = '';



		$showCursorCheckNum = '';



		$showCursorNote = '';



		$showCursorAmount = '';



		$showCursorName = '';



		$showCursorFromName = '';



		if (isset($postData['sortfield']) && $postData['sortfield'] != "") {



			if ($postData['sortfield'] == 'date') {



				$sortField = 'payment.Date';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderDate = 'desc';



					$showCursor = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderDate = 'asc';



					$showCursor = 'on';



				}



			} elseif ($postData['sortfield'] == 'ClientName') {



				$sortField = 'clientjob.FirstName';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderClientName = 'desc';



					$showCursorClientName = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderClientName = 'asc';



					$showCursorClientName = 'on';



				}



			} elseif ($postData['sortfield'] == 'direction') {



				$sortField = 'payment.Direction';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderDirection = 'desc';



					$showCursorDirection = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderDirection = 'asc';



					$showCursorDirection = 'on';



				}



			} elseif ($postData['sortfield'] == 'checknum') {



				$sortField = 'payment.CheckNum';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderCheckNum = 'desc';



					$showCursorCheckNum = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderCheckNum = 'asc';



					$showCursorCheckNum = 'on';



				}



			} elseif ($postData['sortfield'] == 'note') {



				$sortField = 'payment.Note';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderNote = 'desc';



					$showCursorNote = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderNote = 'asc';



					$showCursorNote = 'on';



				}



			} elseif ($postData['sortfield'] == 'amount') {



				$sortField = 'payment.Amount';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderAmount = 'desc';



					$showCursorAmount = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderAmount = 'asc';



					$showCursorAmount = 'on';



				}



			} elseif ($postData['sortfield'] == 'job') {



				$sortField = 'job.JobNumber';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderName = 'desc';



					$showCursorName = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderName = 'asc';



					$showCursorName = 'on';



				}



			} elseif ($postData['sortfield'] == 'fromto') {



				$sortField = 'person.FirstName';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderFromName = 'desc';



					$showCursorFromName = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderFromName = 'asc';



					$showCursorFromName = 'on';



				}



			} else {



				$sortField = 'payment.Date';



				$sortOrder = 'desc';



			}



		}







		$this->data["allAccounts"] = $this->PaymentModel->getAccountsByType();



		//pr($this->data["allAccounts"]); die();



		//pr($this->data["assetsAccounts"]);







		if ($this->input->get('pagelimit')) {



			$pagelimit = $this->input->get('pagelimit');



			$this->session->set_userdata('pagelimit', $pagelimit);



		} else {



			$pagelimit = DEFAULT_PAGINATION_LIMIT;



		}



		if ($this->session->userdata('pagelimit')) {



			$pagelimit = $this->session->userdata('pagelimit');



		}



		$this->data['pagelimit'] = $pagelimit;



		$orderBy = array($sortField, $sortOrder);



		$this->load->library('pagination');



		$config['per_page'] = $pagelimit;



		$config['uri_segment'] = 3;



		$config['next_link'] = 'Next';







		$config['prev_link'] = 'Prev';



		$this->data['page'] = $offset;



		$config['page_query_string'] = TRUE;



		$GetRequestData = $_REQUEST;



		$config['base_url'] = base_url() . '/payments' . $PagingParam;



		$this->data['PagingParam'] = $PagingParam;







		//commented 15/02/2017



		//$totalPaymentRecords = $this->PaymentModel->getPayments('','','',$_GET,$AccountID);











		//commented 15/02/2017



		/* 



				 $duetotalPaymentRecords = $this->PaymentModel->getPayments($_GET['start'],count($totalPaymentRecords),array('payment.Date','desc'),$_GET,$this->input->get('entityid'),'entity' );



				 //pr($duetotalPaymentRecords);



				 



				 $dueBalanceAmount = $this->PaymentModel->getPaymentAmount($duetotalPaymentRecords);



				 $this->data['dueBalanceAmount'] = $dueBalanceAmount; */







		$totalBalanceAmount = 0;



		if (isset($totalPaymentRecords) && count($totalPaymentRecords) > 0 && is_array($totalPaymentRecords)) {



			$nextPage = $offset + 1;



			$currentPaymentRecords = $this->PaymentModel->getPayments($offset, '', '', $_GET, $AccountID);



			$this->data['currentBalanceAmount'] = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);



		}







		$config['total_rows'] = count($totalPaymentRecords);



		$this->data['totalBalanceAmount'] = $totalBalanceAmount;







		////get the except id



		$companyID = $this->session->userdata('CompanyID');



		$accountInfo = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('Number' => $AccountID, 'CompanyID' => $companyID))[0];







		if ($accountInfo["DeletedBy"] > 0) {



			$this->session->set_flashdata("message", "This is deleted account!");



			redirect("payments/accounts");
			die();



		}















		/* 



				 //commented 16/02/2017



				 $firstPaymentAccountId=$this->PaymentModel->getFirstPaymentAccount($companyID,$AccountID,$accountInfo['Type']);



				 $exceptid = $firstPaymentAccountId->ID;



				 $totalPaymentRecordsfordelete = $this->PaymentModel->getPaymentsCreditDebit_except_beginning_balance('','','','',$AccountID,$exceptid);



				 $this->data['total_account_balance_for_delete'] = $this->PaymentModel->getPaymentAmount($totalPaymentRecordsfordelete); */



		//print_r($this->data['total_account_balance_for_delete']);







		$this->pagination->initialize($config);



		$this->data['paginglinks'] = $this->pagination->create_links();







		//commented 15/02/2017



		//$paymentRecords = $this->PaymentModel->getPayments($offset,$config['per_page'],$orderBy ,$_GET,$AccountID);















		$lastPage = $this->pagination->cur_page - 1;



		if ($lastPage != "0" && $lastPage != "" && $lastPage > 0) {







			$limitRec = $config['per_page'] * $lastPage;



			//commented 15/02/2017



			//$getRecords = $this->PaymentModel->getPayments(0,$limitRec,$orderBy ,$_GET,$AccountID);







			if (isset($getRecords) && count($getRecords) > 0 && is_array($getRecords)) {



				foreach ($getRecords as $record) {







					if ($record['Credit'] != "0.00" && $record['Credit'] != "" && $record['Credit'] != NULL) {



						$BalanceAmount = $BalanceAmount - $record['Credit'];



					} else {



						$BalanceAmount = $BalanceAmount + $record['Debit'];



					}



				}



			}







		}



		$_GET['undeposit_payment'] = 1;



		$this->data['getRecordsUndeposit'] = $this->PaymentModel->getPaymentsUndeposit(0, $limitRec, $orderBy, $_GET, $AccountID);







		$this->data['getRecordsDeposited'] = $this->PaymentModel->getPaymentsDeposited(0, $limitRec, $orderBy, $_GET, $AccountID);



		$query5 = $this->db->get_where(TABLE_ACCOUNT, array('Name' => 'Undeposited Funds', 'CompanyID' => $this->session->userdata('CompanyID')));



		$this->data['UndepositedAccountName'] = $query5->row()->Number;



		$_GET['payout_payment'] = 1;



		$this->data['getRecordsPayout'] = $this->PaymentModel->getPaymentsPayouts(0, $limitRec, $orderBy, $_GET, $AccountID);







		$cashBackpayment = $this->PaymentModel->getCashBackPayments('', '', '', '', $AccountID);



		$depositCashPayment = $this->PaymentModel->getDepositCashPayments('', '', '', '', $AccountID);



		$sumDepositCashpayment = $this->sumCashBackPayments($depositCashPayment); //internal method



		$sumCashBackpayment = $this->sumCashBackPayments($cashBackpayment); //internal method



		//pr($paymentRecords);die;







		$payment_type = ROLE_MISCELLANEOUS;



		if ($this->input->get('entity') == 'vendor') {



			$payment_type = ROLE_VENDOR;



		}







		if ($this->input->get('entity') == 'sales') {



			$payment_type = COMPANY_ROLE_SALEPERSON;



		}



		if ($this->input->get('entity') == 'manager') {



			$payment_type = COMPANY_ROLE_MANAGER;



		}



		if ($this->input->get('entity') == 'subcontract') {



			$payment_type = COMPANY_ROLE_SUBCONTRACTOR;



		}



		if ($this->input->get('entity') == 'insurance') {



			$payment_type = COMPANY_ROLE_SUBCONTRACTOR;



		}



		if ($this->input->get('entity') == 'owner') {



			$payment_type = COMPANY_ROLE_SUBCONTRACTOR;



		}



		$this->data['expense_cat'] = $this->getExpenseCatlist($payment_type);







		$this->data['sumCashBackpayment'] = $sumCashBackpayment;



		$this->data['sumDepositCashpayment'] = $sumDepositCashpayment;



		$this->data['BalanceAmount'] = $BalanceAmount;



		$this->data['paymentRecords'] = $paymentRecords;



		$this->data['sortOrderDate'] = $sortOrderDate;



		$this->data['sortOrderDirection'] = $sortOrderDirection;



		$this->data['sortOrderCheckNum'] = $sortOrderCheckNum;



		$this->data['sortOrderNote'] = $sortOrderNote;



		$this->data['sortOrderAmount'] = $sortOrderAmount;



		$this->data['sortOrderName'] = $sortOrderName;



		$this->data['sortOrderFromName'] = $sortOrderFromName;



		$this->data['title'] = 'Payments';



		$this->data['accountInfo'] = $accountInfo;



		$this->data['sortOrderClientName'] = $sortOrderClientName;



		$this->data['showCursorClientName'] = $showCursorClientName;



		$this->data['showCursor'] = $showCursor;



		$this->data['showCursorDirection'] = $showCursorDirection;



		$this->data['showCursorCheckNum'] = $showCursorCheckNum;



		$this->data['showCursorNote'] = $showCursorNote;



		$this->data['showCursorAmount'] = $showCursorAmount;



		$this->data['showCursorName'] = $showCursorName;



		$this->data['showCursorFromName'] = $showCursorFromName;



		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());



		// Display Pagination Records			







		$paging = pagingDisplay($config['total_rows'], $this->pagination->cur_page, $this->pagination->per_page);



		$this->data['paging_result_start'] = $paging['paging_result_start'];



		$this->data['paging_result_end'] = $paging['paging_result_end'];



		$this->data['paging_result_total'] = $paging['paging_result_total'];







		// Un Deposited IDs







		$UndepositedID = '';



		$AccountPayableID = '';



		foreach ($this->data['AccountOption'] as $record) {



			if ($record['Name'] == 'Undeposited Funds') {



				$UndepositedID = $record['AccountID'];



			}



			if ($record['Name'] == 'Account Payable') {



				$AccountPayableID = $record['AccountID'];



			}



		}



		$this->data['UndepositedID'] = $UndepositedID;



		$this->data['AccountPayableID'] = $AccountPayableID;





		if ($this->input->post('pagetype') == 'ajax') {



			$this->load->viewblank('payments/jobbaseList', $this->data);



		} else {



			if (!empty($this->PaymentModel->getAccountInfo($AccountID)['Name']) && $this->PaymentModel->getAccountInfo($AccountID)['Name'] == 'Undeposited Funds') {



				$this->load->view('payments/deposit_slip', $this->data);



			} else {



				$this->load->view('payments/index', $this->data);



			}



		}



	}











	/**



		  * Function Name - splitcheck()



		  * Function Description  -   Show ALL Payments



		  */



	public function splitcheck()
	{ // splitpaymentlist



		$this->data['get_recipitent_list'] = $this->get_recipitent_list();



		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom);



		$this->data['PaymentCategories'] = $this->PaymentModel->searchPaymentExpenseFinance();



		$this->data['AccountOption'] = $this->PaymentModel->getAccounts();



		$this->data['CompanyAddresses'] = $this->CompanyModel->getCompanyAddress($this->session->userdata('CompanyID'));



		$this->data['CompanyName'] = $this->UniversalModel->getRecords(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')));



		if ($this->input->get('AccountID')) {



			$AccountID = $this->input->get('AccountID');



		} elseif ($this->input->post('AccountID')) {



			$AccountID = $this->input->post('AccountID');



		} else {



			$AccountID = '';



		}







		$offset = 0;



		if (isset($_GET['per_page']) && $_GET['per_page'] != "") {



			$offset = $_GET['per_page'];



		}



		$requestData = $_GET;



		$postData = $requestData;



		$PagingParam = $this->paramData($requestData);



		$sortField = 'payment.Date';



		$sortOrder = 'desc';



		$showCursor = '';



		// Sorting Field Name



		$sortOrderDate = 'desc';



		$sortOrderDirection = 'desc';



		$sortOrderCheckNum = 'asc';



		$sortOrderNote = 'asc';



		$sortOrderAmount = 'asc';



		$sortOrderName = 'desc';



		$sortOrderFromName = 'asc';



		$sortOrderClientName = 'desc';



		$showCursorClientName = '';



		$showCursorDirection = '';



		$showCursorCheckNum = '';



		$showCursorNote = '';



		$showCursorAmount = '';



		$showCursorName = '';



		$showCursorFromName = '';



		if (isset($postData['sortfield']) && $postData['sortfield'] != "") {



			if ($postData['sortfield'] == 'date') {



				$sortField = 'payment.Date';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderDate = 'desc';



					$showCursor = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderDate = 'asc';



					$showCursor = 'on';



				}



			} elseif ($postData['sortfield'] == 'ClientName') {



				$sortField = 'clientjob.FirstName';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderClientName = 'desc';



					$showCursorClientName = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderClientName = 'asc';



					$showCursorClientName = 'on';



				}



			} elseif ($postData['sortfield'] == 'direction') {



				$sortField = 'payment.Direction';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderDirection = 'desc';



					$showCursorDirection = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderDirection = 'asc';



					$showCursorDirection = 'on';



				}



			} elseif ($postData['sortfield'] == 'checknum') {



				$sortField = 'payment.CheckNum';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderCheckNum = 'desc';



					$showCursorCheckNum = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderCheckNum = 'asc';



					$showCursorCheckNum = 'on';



				}



			} elseif ($postData['sortfield'] == 'note') {



				$sortField = 'payment.Note';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderNote = 'desc';



					$showCursorNote = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderNote = 'asc';



					$showCursorNote = 'on';



				}



			} elseif ($postData['sortfield'] == 'amount') {



				$sortField = 'payment.Amount';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderAmount = 'desc';



					$showCursorAmount = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderAmount = 'asc';



					$showCursorAmount = 'on';



				}



			} elseif ($postData['sortfield'] == 'job') {



				$sortField = 'job.JobNumber';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderName = 'desc';



					$showCursorName = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderName = 'asc';



					$showCursorName = 'on';



				}



			} elseif ($postData['sortfield'] == 'fromto') {



				$sortField = 'person.FirstName';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderFromName = 'desc';



					$showCursorFromName = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderFromName = 'asc';



					$showCursorFromName = 'on';



				}



			} else {



				$sortField = 'payment.Date';



				$sortOrder = 'desc';



			}



		}



		if ($this->input->get('pagelimit')) {



			$pagelimit = $this->input->get('pagelimit');



			$this->session->set_userdata('pagelimit', $pagelimit);



		} else {



			$pagelimit = DEFAULT_PAGINATION_LIMIT;



		}



		if ($this->session->userdata('pagelimit')) {



			$pagelimit = $this->session->userdata('pagelimit');



		}



		$this->data['pagelimit'] = $pagelimit;



		$orderBy = array($sortField, $sortOrder);



		$this->load->library('pagination');



		$config['per_page'] = $pagelimit;



		$config['uri_segment'] = 3;



		$config['next_link'] = 'Next';







		$config['prev_link'] = 'Prev';



		$this->data['page'] = $offset;



		$config['page_query_string'] = TRUE;



		$GetRequestData = $_REQUEST;



		$config['base_url'] = base_url() . '/payments' . $PagingParam;



		$this->data['PagingParam'] = $PagingParam;



		$totalPaymentRecords = $this->PaymentModel->getPayments('', '', '', $_GET, $AccountID);







		$totalBalanceAmount = 0;



		if (isset($totalPaymentRecords) && count($totalPaymentRecords) > 0 && is_array($totalPaymentRecords)) {



			$nextPage = $offset + 1;



			$currentPaymentRecords = $this->PaymentModel->getPayments($offset, '', '', $_GET, $AccountID);



			$this->data['currentBalanceAmount'] = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);



		}







		$config['total_rows'] = count($totalPaymentRecords);



		$this->data['totalBalanceAmount'] = $totalBalanceAmount;







		////get the except id



		$companyID = $this->session->userdata('CompanyID');







		$this->pagination->initialize($config);



		$this->data['paginglinks'] = $this->pagination->create_links();











		$paymentRecords = $this->PaymentModel->getPayments($offset, $config['per_page'], $orderBy, $_GET, $AccountID);











		$lastPage = $this->pagination->cur_page - 1;



		if ($lastPage != "0" && $lastPage != "" && $lastPage > 0) {







			$limitRec = $config['per_page'] * $lastPage;







			$getRecords = $this->PaymentModel->getPayments(0, $limitRec, $orderBy, $_GET, $AccountID);







			if (isset($getRecords) && count($getRecords) > 0 && is_array($getRecords)) {



				foreach ($getRecords as $record) {







					if ($record['Credit'] != "0.00" && $record['Credit'] != "" && $record['Credit'] != NULL) {



						$BalanceAmount = $BalanceAmount - $record['Credit'];



					} else {



						$BalanceAmount = $BalanceAmount + $record['Debit'];



					}



				}



			}







		}



		$_GET['undeposit_payment'] = 1;



		$this->data['getRecordsUndeposit'] = $this->PaymentModel->getPaymentsUndeposit(0, $limitRec, $orderBy, $_GET, $AccountID);







		$this->data['getRecordsDeposited'] = $this->PaymentModel->getPaymentsDeposited(0, $limitRec, $orderBy, $_GET, $AccountID);



		$query5 = $this->db->get_where(TABLE_ACCOUNT, array('Name' => 'Undeposited Funds', 'CompanyID' => $this->session->userdata('CompanyID')));



		$this->data['UndepositedAccountName'] = $query5->row()->Number;



		$_GET['payout_payment'] = 1;



		$this->data['getRecordsPayout'] = $this->PaymentModel->getPaymentsPayouts(0, $limitRec, $orderBy, $_GET, $AccountID);







		$cashBackpayment = $this->PaymentModel->getCashBackPayments('', '', '', '', $AccountID);



		$depositCashPayment = $this->PaymentModel->getDepositCashPayments('', '', '', '', $AccountID);



		$sumDepositCashpayment = $this->sumCashBackPayments($depositCashPayment); //internal method



		$sumCashBackpayment = $this->sumCashBackPayments($cashBackpayment); //internal method



		//pr($paymentRecords);die;



		$this->data['sumCashBackpayment'] = $sumCashBackpayment;



		$this->data['sumDepositCashpayment'] = $sumDepositCashpayment;



		$this->data['BalanceAmount'] = $BalanceAmount;



		$this->data['paymentRecords'] = $paymentRecords;



		$this->data['sortOrderDate'] = $sortOrderDate;



		$this->data['sortOrderDirection'] = $sortOrderDirection;



		$this->data['sortOrderCheckNum'] = $sortOrderCheckNum;



		$this->data['sortOrderNote'] = $sortOrderNote;



		$this->data['sortOrderAmount'] = $sortOrderAmount;



		$this->data['sortOrderName'] = $sortOrderName;



		$this->data['sortOrderFromName'] = $sortOrderFromName;



		$this->data['title'] = 'Payments';



		$this->data['sortOrderClientName'] = $sortOrderClientName;



		$this->data['showCursorClientName'] = $showCursorClientName;



		$this->data['showCursor'] = $showCursor;



		$this->data['showCursorDirection'] = $showCursorDirection;



		$this->data['showCursorCheckNum'] = $showCursorCheckNum;



		$this->data['showCursorNote'] = $showCursorNote;



		$this->data['showCursorAmount'] = $showCursorAmount;



		$this->data['showCursorName'] = $showCursorName;



		$this->data['showCursorFromName'] = $showCursorFromName;



		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());



		// Display Pagination Records			







		$paging = pagingDisplay($config['total_rows'], $this->pagination->cur_page, $this->pagination->per_page);



		$this->data['paging_result_start'] = $paging['paging_result_start'];



		$this->data['paging_result_end'] = $paging['paging_result_end'];



		$this->data['paging_result_total'] = $paging['paging_result_total'];







		// Un Deposited IDs







		$UndepositedID = '';



		$AccountPayableID = '';



		foreach ($this->data['AccountOption'] as $record) {



			if ($record['Name'] == 'Undeposited Funds') {



				$UndepositedID = $record['AccountID'];



			}



			if ($record['Name'] == 'Account Payable') {



				$AccountPayableID = $record['AccountID'];



			}



		}



		$this->data['UndepositedID'] = $UndepositedID;



		$this->data['AccountPayableID'] = $AccountPayableID;







		//$this->load->view('payments/splitpaymentlist.php',$this->data);







		if ($this->input->post('pagetype') == 'ajax') {



			$this->load->viewblank('payments/splitpaymentlist', $this->data);



		} else {







			$this->load->view('payments/index_split_payment', $this->data);







		}



	}











	/**



		  * Function Name - listing()



		  * Function Description  -   Show ALL Payments



		  */



	public function listing()
	{



		$this->data['get_recipitent_list'] = $this->get_recipitent_list();



		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom);



		$this->data['PaymentCategories'] = $this->PaymentModel->searchPaymentExpenseFinance();



		$this->data['AccountOption'] = $this->PaymentModel->getAccounts();



		$this->data['CompanyAddresses'] = $this->CompanyModel->getCompanyAddress($this->session->userdata('CompanyID'));



		$this->data['CompanyName'] = $this->UniversalModel->getRecords(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')));



		if ($this->input->get('AccountID')) {



			$AccountID = $this->input->get('AccountID');



		} elseif ($this->input->post('AccountID')) {



			$AccountID = $this->input->post('AccountID');



		} else {



			$AccountID = '';



		}







		$offset = 0;



		if (isset($_GET['per_page']) && $_GET['per_page'] != "") {



			$offset = $_GET['per_page'];



		}



		$requestData = $_GET;



		$postData = $requestData;



		$PagingParam = $this->paramData($requestData);



		$sortField = 'payment.Date';



		$sortOrder = 'desc';



		$showCursor = '';



		// Sorting Field Name



		$sortOrderDate = 'desc';



		$sortOrderDirection = 'desc';



		$sortOrderCheckNum = 'asc';



		$sortOrderNote = 'asc';



		$sortOrderAmount = 'asc';



		$sortOrderName = 'desc';



		$sortOrderFromName = 'asc';



		$sortOrderClientName = 'desc';



		$showCursorClientName = '';



		$showCursorDirection = '';



		$showCursorCheckNum = '';



		$showCursorNote = '';



		$showCursorAmount = '';



		$showCursorName = '';



		$showCursorFromName = '';



		if (isset($postData['sortfield']) && $postData['sortfield'] != "") {



			if ($postData['sortfield'] == 'date') {



				$sortField = 'payment.Date';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderDate = 'desc';



					$showCursor = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderDate = 'asc';



					$showCursor = 'on';



				}



			} elseif ($postData['sortfield'] == 'ClientName') {



				$sortField = 'clientjob.FirstName';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderClientName = 'desc';



					$showCursorClientName = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderClientName = 'asc';



					$showCursorClientName = 'on';



				}



			} elseif ($postData['sortfield'] == 'direction') {



				$sortField = 'payment.Direction';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderDirection = 'desc';



					$showCursorDirection = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderDirection = 'asc';



					$showCursorDirection = 'on';



				}



			} elseif ($postData['sortfield'] == 'checknum') {



				$sortField = 'payment.CheckNum';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderCheckNum = 'desc';



					$showCursorCheckNum = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderCheckNum = 'asc';



					$showCursorCheckNum = 'on';



				}



			} elseif ($postData['sortfield'] == 'note') {



				$sortField = 'payment.Note';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderNote = 'desc';



					$showCursorNote = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderNote = 'asc';



					$showCursorNote = 'on';



				}



			} elseif ($postData['sortfield'] == 'amount') {



				$sortField = 'payment.Amount';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderAmount = 'desc';



					$showCursorAmount = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderAmount = 'asc';



					$showCursorAmount = 'on';



				}



			} elseif ($postData['sortfield'] == 'job') {



				$sortField = 'job.JobNumber';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderName = 'desc';



					$showCursorName = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderName = 'asc';



					$showCursorName = 'on';



				}



			} elseif ($postData['sortfield'] == 'fromto') {



				$sortField = 'person.FirstName';



				if (isset($postData['sortorder']) && $postData['sortorder'] == "asc") {



					$sortOrder = 'asc';



					$sortOrderFromName = 'desc';



					$showCursorFromName = 'on';



				} else {



					$sortOrder = 'desc';



					$sortOrderFromName = 'asc';



					$showCursorFromName = 'on';



				}



			} else {



				$sortField = 'payment.Date';



				$sortOrder = 'desc';



			}



		}



		if ($this->input->get('pagelimit')) {



			$pagelimit = $this->input->get('pagelimit');



			$this->session->set_userdata('pagelimit', $pagelimit);



		} else {



			$pagelimit = DEFAULT_PAGINATION_LIMIT;



		}



		if ($this->session->userdata('pagelimit')) {



			$pagelimit = $this->session->userdata('pagelimit');



		}



		$this->data['pagelimit'] = $pagelimit;



		$orderBy = array($sortField, $sortOrder);



		$this->load->library('pagination');



		$config['per_page'] = $pagelimit;



		$config['uri_segment'] = 3;



		$config['next_link'] = 'Next';







		$config['prev_link'] = 'Prev';



		$this->data['page'] = $offset;



		$config['page_query_string'] = TRUE;



		$GetRequestData = $_REQUEST;



		$config['base_url'] = base_url() . '/payments' . $PagingParam;



		$this->data['PagingParam'] = $PagingParam;



		$totalPaymentRecords = $this->PaymentModel->getPayments('', '', '', $_GET, $AccountID);







		$totalBalanceAmount = 0;



		if (isset($totalPaymentRecords) && count($totalPaymentRecords) > 0 && is_array($totalPaymentRecords)) {



			$nextPage = $offset + 1;



			$currentPaymentRecords = $this->PaymentModel->getPayments($offset, '', '', $_GET, $AccountID);



			$this->data['currentBalanceAmount'] = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);



		}







		$config['total_rows'] = count($totalPaymentRecords);



		$this->data['totalBalanceAmount'] = $totalBalanceAmount;







		////get the except id



		$companyID = $this->session->userdata('CompanyID');







		$this->pagination->initialize($config);



		$this->data['paginglinks'] = $this->pagination->create_links();











		$paymentRecords = $this->PaymentModel->getPayments($offset, $config['per_page'], $orderBy, $_GET, $AccountID);



















		$lastPage = $this->pagination->cur_page - 1;



		if ($lastPage != "0" && $lastPage != "" && $lastPage > 0) {







			$limitRec = $config['per_page'] * $lastPage;







			$getRecords = $this->PaymentModel->getPayments(0, $limitRec, $orderBy, $_GET, $AccountID);







			if (isset($getRecords) && count($getRecords) > 0 && is_array($getRecords)) {



				foreach ($getRecords as $record) {







					if ($record['Credit'] != "0.00" && $record['Credit'] != "" && $record['Credit'] != NULL) {



						$BalanceAmount = $BalanceAmount - $record['Credit'];



					} else {



						$BalanceAmount = $BalanceAmount + $record['Debit'];



					}



				}



			}







		}



		$_GET['undeposit_payment'] = 1;



		$this->data['getRecordsUndeposit'] = $this->PaymentModel->getPaymentsUndeposit(0, $limitRec, $orderBy, $_GET, $AccountID);







		$this->data['getRecordsDeposited'] = $this->PaymentModel->getPaymentsDeposited(0, $limitRec, $orderBy, $_GET, $AccountID);



		$query5 = $this->db->get_where(TABLE_ACCOUNT, array('Name' => 'Undeposited Funds', 'CompanyID' => $this->session->userdata('CompanyID')));



		$this->data['UndepositedAccountName'] = $query5->row()->Number;



		$_GET['payout_payment'] = 1;



		$this->data['getRecordsPayout'] = $this->PaymentModel->getPaymentsPayouts(0, $limitRec, $orderBy, $_GET, $AccountID);







		$cashBackpayment = $this->PaymentModel->getCashBackPayments('', '', '', '', $AccountID);



		$depositCashPayment = $this->PaymentModel->getDepositCashPayments('', '', '', '', $AccountID);



		$sumDepositCashpayment = $this->sumCashBackPayments($depositCashPayment); //internal method



		$sumCashBackpayment = $this->sumCashBackPayments($cashBackpayment); //internal method



		//pr($paymentRecords);die;



		$this->data['sumCashBackpayment'] = $sumCashBackpayment;



		$this->data['sumDepositCashpayment'] = $sumDepositCashpayment;



		$this->data['BalanceAmount'] = $BalanceAmount;



		$this->data['paymentRecords'] = $paymentRecords;



		$this->data['sortOrderDate'] = $sortOrderDate;



		$this->data['sortOrderDirection'] = $sortOrderDirection;



		$this->data['sortOrderCheckNum'] = $sortOrderCheckNum;



		$this->data['sortOrderNote'] = $sortOrderNote;



		$this->data['sortOrderAmount'] = $sortOrderAmount;



		$this->data['sortOrderName'] = $sortOrderName;



		$this->data['sortOrderFromName'] = $sortOrderFromName;



		$this->data['title'] = 'Payments';



		$this->data['sortOrderClientName'] = $sortOrderClientName;



		$this->data['showCursorClientName'] = $showCursorClientName;



		$this->data['showCursor'] = $showCursor;



		$this->data['showCursorDirection'] = $showCursorDirection;



		$this->data['showCursorCheckNum'] = $showCursorCheckNum;



		$this->data['showCursorNote'] = $showCursorNote;



		$this->data['showCursorAmount'] = $showCursorAmount;



		$this->data['showCursorName'] = $showCursorName;



		$this->data['showCursorFromName'] = $showCursorFromName;



		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());



		// Display Pagination Records			







		$paging = pagingDisplay($config['total_rows'], $this->pagination->cur_page, $this->pagination->per_page);



		$this->data['paging_result_start'] = $paging['paging_result_start'];



		$this->data['paging_result_end'] = $paging['paging_result_end'];



		$this->data['paging_result_total'] = $paging['paging_result_total'];







		// Un Deposited IDs







		$UndepositedID = '';



		$AccountPayableID = '';



		foreach ($this->data['AccountOption'] as $record) {



			if ($record['Name'] == 'Undeposited Funds') {



				$UndepositedID = $record['AccountID'];



			}



			if ($record['Name'] == 'Account Payable') {



				$AccountPayableID = $record['AccountID'];



			}



		}



		$this->data['UndepositedID'] = $UndepositedID;



		$this->data['AccountPayableID'] = $AccountPayableID;







		//$this->load->view('payments/splitpaymentlist.php',$this->data);







		if ($this->input->post('pagetype') == 'ajax') {



			$this->load->viewblank('payments/jobbaseList', $this->data);



		} else {







			$this->load->view('payments/index', $this->data);







		}



	}















	/**



		  * Function Name - getUndepositedRecords



		  * Function Description - this method is used for getting undeposited records in json



		  */



	function getUndepositedRecords()
	{



		$undepositRecords = $this->PaymentModel->getPaymentsUndeposit(0, '', array('payment.Date', 'Desc'), $_POST, $this->input->post('AccountID'));



		if ($undepositRecords) {
			echo json_encode($undepositRecords);
		}
		die;



	}







	/**



		  * Function Name - getPaymentRec



		  * Function Description - this method is used for getting payment records in json



		  */



	function getPaymentRec()
	{



		$undepositRecords = $this->PaymentModel->getPaymentsUndeposit(0, '', array('payment.Date', 'Desc'), $_POST, $this->input->post('AccountID'));



		if ($undepositRecords) {
			echo json_encode($undepositRecords);
		}
		die;



	}







	/*



		  **sumCashBackPayments()



		  **This method is used for calculate sum of payments array



		  */



	public function sumCashBackPayments($payments)
	{



		if ($payments) {



			$total = 0;



			foreach ($payments as $cash) {



				$total += $cash['Amount'];



			}



			return $total;



		} else {



			return 0;



		}



	}







	public function getTotalBalanceAmount($totalPaymentRecords)
	{



		foreach ($totalPaymentRecords as $record) {



			//$prevBalanceAmount = $totalBalanceAmount;



			//echo $totalBalanceAmount;die;



			if ($record['Credit'] != "0.00" && $record['Credit'] != "" && $record['Credit'] != NULL) {



				$totalBalanceAmount = $totalBalanceAmount - $record['Credit'];



				//echo "Credit : ". $prevBalanceAmount ." - ". $record['Credit'] ." = ".$totalBalanceAmount ."<br>";



			} else {



				$totalBalanceAmount = $totalBalanceAmount + $record['Debit'];



				//echo "Debit : ". $prevBalanceAmount ." - ". $record['Debit'] ." = ".$totalBalanceAmount ."<br>";



			}



		}



		return $totalBalanceAmount;



	}



	public function account_base()
	{



		redirect("payments/index");



		$offset = 0;



		if (isset($_GET['per_page']) && $_GET['per_page'] != "") {



			$offset = $_GET['per_page'];



		}



		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom);



		$this->data['PaymentCategories'] = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('Type' => 'Expenses', 'CompanyID' => $this->session->userdata('CompanyID')));



		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());



		$this->data['AccountOption'] = $this->PaymentModel->getAccountOption($this->session->userdata('CompanyID'));



		$companyID = $this->session->userdata('CompanyID');



		$orderBy = array('payment.Date', 'desc');



		$payment_type = $this->input->get('payment_type');



		/*if($this->input->get('payment_type')) {



					 $payment_type =$this->input->get('payment_type');



				 }else {



					 $payment_type  = 1;



				 }*/



		$AccountID = $this->input->post('AccountID');







		$getAccountBalance = $this->PaymentModel->getAccountBalance($companyID, $AccountID);



		$balanceAvailable = '0.00';



		foreach ($getAccountBalance as $record) {



			$balanceAvailable += $record['Balance'];



		}



		$this->data['balanceAvailable'] = $balanceAvailable;



		if ($this->input->get('pagelimit')) {



			$pagelimit = $this->input->get('pagelimit');



			$this->session->set_userdata('pagelimit', $pagelimit);



		} else {



			$pagelimit = DEFAULT_PAGINATION_LIMIT;



		}



		if ($this->session->userdata('pagelimit')) {



			$pagelimit = $this->session->userdata('pagelimit');



		}







		$this->load->library('pagination');



		$config['per_page'] = $pagelimit;



		$config['uri_segment'] = 3;



		$config['next_link'] = 'Next';



		$config['prev_link'] = 'Prev';



		$this->data['page'] = $offset;



		$config['page_query_string'] = TRUE;



		$GetRequestData = $_REQUEST;



		$config['base_url'] = base_url() . '/payments/account_base' . $PagingParam;



		$this->data['PagingParam'] = $PagingParam;



		$paymentRecords = $this->PaymentModel->getAccountBasePayments($offset, $config['per_page'], $orderBy, $_GET, $AccountID);







		$config['total_rows'] = $this->PaymentModel->getAccountBasePayments('', '', $orderBy, $_GET, $AccountID);



		$this->pagination->initialize($config);



		$paging = pagingDisplay($config['total_rows'], $this->pagination->cur_page, $this->pagination->per_page);



		$this->data['paging_result_start'] = $paging['paging_result_start'];



		$this->data['paging_result_end'] = $paging['paging_result_end'];



		$this->data['paging_result_total'] = $paging['paging_result_total'];











		$this->data['paymentRecords'] = $paymentRecords;



		if ($this->input->post('pagetype') == 'ajax') {







			if ($this->input->post('AccountID')) {



				$this->load->viewblank('payments/payment_type_base_list', $this->data);



			} else {



				//echo "dsds";



				$this->load->viewblank('payments/account_base_list', $this->data);



			}







		} else {



			$this->load->view('payments/account_base', $this->data);



		}







	}















	/**



		  * Function Name - add()



		  * Function Description  -   Add payment Details



		  */







	public function add($job_id = null)
	{



		if (check_privileges('add-payment') == false) {



			redirect("dashboard/nopermisson");



		}



		$UserId = $this->session->userdata('user_id');



		//$this->form_validation->set_rules("jobtype", "Job", "trim|required|xss_clean");



		$this->form_validation->set_rules("payment_category", "Payment Category", "trim|required");



		$this->form_validation->set_rules("payment_date", "Date", "trim|required");



		$this->form_validation->set_rules("amount", "Amount", "trim|required");



		if ($this->input->post('payment_type') == PAYMENT_TYPE_CHECK) {



			$this->form_validation->set_rules("check", "Check", "trim|required");



		}



		$this->form_validation->set_rules("direction", "Direction", "trim|required");



		$this->form_validation->set_rules("payment_type", "Payment Type", "trim|required");



		if ($this->input->post('direction') == 'Paid') {



			//$this->form_validation->set_rules("recipient_type", "Recipient Type", "trim|required|xss_clean");



			//$this->form_validation->set_rules("recipient", "Recipient", "trim|required|xss_clean");



		}



		if ($this->form_validation->run() == false) {



		} else {



			//$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE,array('ID' => $this->input->post('jobtype')));



			//$JobInfo = $this->UniversalModel->getRecord(TABLE_JOB,array('JobBaseID' => $JobBasedata->ID));







			/* if($this->input->post('recipient_type') == COMPANY_ROLE_SALEPERSON || $this->input->post('recipient_type') == COMPANY_ROLE_MANAGER || $this->input->post('recipient_type') == COMPANY_ROLE_SUBCONTRACTOR || $this->input->post('recipient_type') == COMPANY_ROLE_INSURANCEADJUSTER){



							   $entity_data = $this->UniversalModel->getRecord(TABLE_PERSON,array('ID' => $this->input->post('recipient')));



						   }elseif($this->input->post('recipient_type') == ROLE_VENDOR){



							   $entity_data = $this->UniversalModel->getRecord(TABLE_VENDOR,array('ID' => $this->input->post('recipient')));



						   }elseif($this->input->post('recipient_type') == ROLE_MISCELLANEOUS){



							   $entity_data = $this->UniversalModel->getRecord(TABLE_MISCELLANEOUS,array('ID' => $this->input->post('recipient')));







						   }else {	



							   $entity_data = $this->UniversalModel->getRecord(TABLE_CLIENT,array('ID' => $JobInfo->ClientID)); 



						   }*/











			$activity_action = 'Added';



			/*if($this->input->post('recipient_type') == COMPANY_ROLE_SALEPERSON){



							   $paymentEntityType = PAYMENT_ENTITY_TYPE_SALESPERSON;



							   $activity_object =  'Sales payment';



							   $activity_type = ACTIVITY_TYPE_SALES_PAYMENT;



						   }elseif($this->input->post('recipient_type') == COMPANY_ROLE_MANAGER){



							   $paymentEntityType = PAYMENT_ENTITY_TYPE_MANAGER;



							   $activity_object =  'Manager payment';



							   $activity_type = ACTIVITY_TYPE_MANAGER_PAYMENT;



						   }elseif($this->input->post('recipient_type') == COMPANY_ROLE_SUBCONTRACTOR){



								   $paymentEntityType = PAYMENT_ENTITY_TYPE_SUBCONTRACTOR;



							   $activity_object =  'Labor/sub payment';



							   $activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;



						   }elseif($this->input->post('recipient_type') == COMPANY_ROLE_INSURANCEADJUSTER){



								   $paymentEntityType = PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR;



							   $activity_object =  'Labor/sub payment';



							   $activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;



						   }elseif($this->input->post('recipient_type') == ROLE_VENDOR){



								   $paymentEntityType = PAYMENT_ENTITY_TYPE_VENDOR;



							   $activity_object =  'Material payments';						



							   $activity_type = ACTIVITY_TYPE_MATERIAL_PAYMENT;



						   }elseif($this->input->post('recipient_type') == ROLE_MISCELLANEOUS){



								   $paymentEntityType = PAYMENT_ENTITY_TYPE_MISCELLAENOUS;



							   $activity_object =  'Micellaneous payment';			



							   $activity_type = ACTIVITY_TYPE_MISCELLANEOUS_PAYMENT;



						   }else {



							   $activity_object =  'Client payment';			



							   $activity_action = 'Added';



							   $activity_type = ACTIVITY_TYPE_CLIENTS_PAYMENT;



							   $paymentEntityType = PAYMENT_ENTITY_TYPE_CLIENT;







						   }*/



			$entity_data = $this->UniversalModel->getRecord(TABLE_MISCELLANEOUS, array('ID' => 1));



			$activity_object = 'Micellaneous payment';



			$activity_action = 'Added';



			$activity_type = ACTIVITY_TYPE_MISCELLANEOUS_PAYMENT;



			$paymentEntityType = PAYMENT_ENTITY_TYPE_OVERHEAD;











			// Insert data in payment table



			$PaymentAmount = str_replace("$", '', trim($this->input->post('amount')));



			$PaymentAmount = str_replace(",", '', trim($PaymentAmount));



			if ($this->input->post('return_amount') && $this->input->post('return_amount') == 'on') {



				$PaymentAmount = '-' . $PaymentAmount;



			}



			$paymentDataInsert = array(



				//'JobBaseEntityID'=>$JobBasedata->EntityID,



				'JobBaseEntityID' => NULL,



				'CategoryID' => $this->input->post('payment_category'),



				'LocationID' => $this->session->userdata('CompanyID'),



				'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date'))),



				'Amount' => $PaymentAmount,



				'Direction' => $this->input->post('direction'),



				'CheckNum' => $this->input->post('check'),



				'PaymentTypeID' => $this->input->post('payment_type'),



				'Note' => $this->input->post('note'),



				'EntityID' => $entity_data->EntityID,



				'EntityType' => $paymentEntityType,



				'CreatedBy' => $UserId,



				'UpdatedBy' => $UserId



			);



			$payment = $this->UniversalModel->save(TABLE_PAYMENT, $paymentDataInsert);



			// Save Company Activity



			$activity_object_id = $payment;







			$this->saveCompanyActivity($activity_type, $activity_action, $activity_object, $activity_object_id);







			// end Save Company Activity



			$this->session->set_flashdata("message", "Payment saved successfully!");



			if ($job_id != "") {



				redirect("view-job/" . $job_id, 'refresh');



			} else {



				redirect("payments/account_base", 'refresh');



			}



		}



		$this->data['job_id'] = $job_id;



		$pageFrom = $this->input->get('param');



		if ($pageFrom == COMPANY_ROLE_SALEPERSON) {



			$title = 'Add Sales Rep Payments';



		} elseif ($pageFrom == COMPANY_ROLE_MANAGER) {



			$title = 'Add Manager Payments';



		} elseif ($pageFrom == COMPANY_ROLE_SUBCONTRACTOR) {



			$title = 'Add Labor/Sub Payments';



		} elseif ($pageFrom == ROLE_MISCELLANEOUS) {



			$title = 'Add Miscellaneous Payments';



		} elseif ($pageFrom == COMPANY_ROLE_SUBCONTRACTOR) {



			$title = 'Add Labor/Sub Payments';



		} elseif ($pageFrom == ROLE_CLIENT) {



			$title = 'Add Client Payments';



		} elseif ($pageFrom == ROLE_VENDOR) {



			$title = 'Add Material Payments';



		} else {



			$title = 'Add Payments';



		}



		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom);



		$this->data['title'] = $title;



		$this->data['job'] = $this->PaymentModel->getJobs();



		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());



		$this->data['PaymentCategories'] = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('Type' => 'Expenses', 'CompanyID' => $this->session->userdata('CompanyID')));



		$pageFrom = $this->input->get('param');



		if ($pageFrom != "" && $job_id != "") {



			if ($pageFrom == COMPANY_ROLE_SALEPERSON) {



				$this->check_withdraw_amount($job_id);



			}



			$this->load->view('payments/addFromJobView', $this->data);



		} else {



			$this->load->view('payments/add', $this->data);



		}



	}











	/**



		  * Function Name - addBackup()



		  * Function Description  -   Add payment Details( Back up by Pran 24/02/2016)



		  */







	public function addBackup($job_id = null)
	{



		if (check_privileges('add-payment') == false) {



			redirect("dashboard/nopermisson");



		}



		$UserId = $this->session->userdata('user_id');



		$this->form_validation->set_rules("jobtype", "Job", "trim|required");



		$this->form_validation->set_rules("payment_date", "Date", "trim|required");



		$this->form_validation->set_rules("amount", "Amount", "trim|required");



		if ($this->input->post('payment_type') == PAYMENT_TYPE_CHECK) {



			$this->form_validation->set_rules("check", "Check", "trim|required");



		}



		$this->form_validation->set_rules("direction", "Direction", "trim|required");



		$this->form_validation->set_rules("payment_type", "Payment Type", "trim|required");



		if ($this->input->post('direction') == 'Paid') {



			$this->form_validation->set_rules("recipient_type", "Recipient Type", "trim|required");



			$this->form_validation->set_rules("recipient", "Recipient", "trim|required");



		}



		if ($this->form_validation->run() == false) {



		} else {



			$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE, array('ID' => $this->input->post('jobtype')));



			$JobInfo = $this->UniversalModel->getRecord(TABLE_JOB, array('JobBaseID' => $JobBasedata->ID));



			if ($this->input->post('recipient_type') == COMPANY_ROLE_SALEPERSON || $this->input->post('recipient_type') == COMPANY_ROLE_MANAGER || $this->input->post('recipient_type') == COMPANY_ROLE_SUBCONTRACTOR || $this->input->post('recipient_type') == COMPANY_ROLE_INSURANCEADJUSTER) {



				$entity_data = $this->UniversalModel->getRecord(TABLE_PERSON, array('ID' => $this->input->post('recipient')));



			} elseif ($this->input->post('recipient_type') == ROLE_VENDOR) {



				$entity_data = $this->UniversalModel->getRecord(TABLE_VENDOR, array('ID' => $this->input->post('recipient')));



			} elseif ($this->input->post('recipient_type') == ROLE_MISCELLANEOUS) {



				$entity_data = $this->UniversalModel->getRecord(TABLE_MISCELLANEOUS, array('ID' => $this->input->post('recipient')));







			} else {



				$entity_data = $this->UniversalModel->getRecord(TABLE_CLIENT, array('ID' => $JobInfo->ClientID));



			}



			$PaymentAmount = str_replace("$", '', trim($this->input->post('amount')));



			$PaymentAmount = str_replace(",", '', trim($PaymentAmount));



			if ($this->input->post('return_amount') && $this->input->post('return_amount') == 'on') {



				$PaymentAmount = '-' . $PaymentAmount;



			}







			$activity_action = 'Added';



			if ($this->input->post('recipient_type') == COMPANY_ROLE_SALEPERSON) {



				$paymentEntityType = PAYMENT_ENTITY_TYPE_SALESPERSON;



				$activity_object = 'Sales payment';



				$activity_type = ACTIVITY_TYPE_SALES_PAYMENT;



			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_MANAGER) {



				$paymentEntityType = PAYMENT_ENTITY_TYPE_MANAGER;



				$activity_object = 'Manager payment';



				$activity_type = ACTIVITY_TYPE_MANAGER_PAYMENT;



			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_SUBCONTRACTOR) {



				$paymentEntityType = PAYMENT_ENTITY_TYPE_SUBCONTRACTOR;



				$activity_object = 'Labor/sub payment';



				$activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;



			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_INSURANCEADJUSTER) {



				$paymentEntityType = PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR;



				$activity_object = 'Labor/sub payment';



				$activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;



			} elseif ($this->input->post('recipient_type') == ROLE_VENDOR) {



				$paymentEntityType = PAYMENT_ENTITY_TYPE_VENDOR;



				$activity_object = 'Material payments';



				$activity_type = ACTIVITY_TYPE_MATERIAL_PAYMENT;



			} elseif ($this->input->post('recipient_type') == ROLE_MISCELLANEOUS) {



				$paymentEntityType = PAYMENT_ENTITY_TYPE_MISCELLAENOUS;



				$activity_object = 'Micellaneous payment';



				$activity_type = ACTIVITY_TYPE_MISCELLANEOUS_PAYMENT;



			} else {



				$activity_object = 'Client payment';



				$activity_action = 'Added';



				$activity_type = ACTIVITY_TYPE_CLIENTS_PAYMENT;



				$paymentEntityType = PAYMENT_ENTITY_TYPE_CLIENT;







			}















			// Insert data in payment table



			$paymentDataInsert = array(



				'JobBaseEntityID' => $JobBasedata->EntityID,



				'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date'))),



				'Amount' => $PaymentAmount,



				'Direction' => $this->input->post('direction'),



				'CheckNum' => $this->input->post('check'),



				'PaymentTypeID' => $this->input->post('payment_type'),



				'Note' => $this->input->post('note'),



				'EntityID' => $entity_data->EntityID,



				'EntityType' => $paymentEntityType,



				'CreatedBy' => $UserId,



				'UpdatedBy' => $UserId



			);



			$payment = $this->UniversalModel->save(TABLE_PAYMENT, $paymentDataInsert);



			// Save Company Activity



			$activity_object_id = $payment;







			$this->saveCompanyActivity($activity_type, $activity_action, $activity_object, $activity_object_id);







			// end Save Company Activity



			$this->session->set_flashdata("message", "Payment saved successfully!");



			if ($job_id != "") {



				redirect("view-job/" . $job_id, 'refresh');



			} else {



				redirect("payments", 'refresh');



			}



		}



		$this->data['job_id'] = $job_id;



		$pageFrom = $this->input->get('param');



		if ($pageFrom == COMPANY_ROLE_SALEPERSON) {



			$title = 'Add Sales Rep Payments';



		} elseif ($pageFrom == COMPANY_ROLE_MANAGER) {



			$title = 'Add Manager Payments';



		} elseif ($pageFrom == COMPANY_ROLE_SUBCONTRACTOR) {



			$title = 'Add Labor/Sub Payments';



		} elseif ($pageFrom == ROLE_MISCELLANEOUS) {



			$title = 'Add Miscellaneous Payments';



		} elseif ($pageFrom == COMPANY_ROLE_SUBCONTRACTOR) {



			$title = 'Add Labor/Sub Payments';



		} elseif ($pageFrom == ROLE_CLIENT) {



			$title = 'Add Client Payments';



		} elseif ($pageFrom == ROLE_VENDOR) {



			$title = 'Add Material Payments';



		} else {



			$title = 'Add Payments';



		}



		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom);



		$this->data['title'] = $title;



		$this->data['job'] = $this->PaymentModel->getJobs();



		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());



		$this->data['PaymentCategories'] = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('Type' => 'Expenses', 'CompanyID' => $this->session->userdata('CompanyID')));



		$pageFrom = $this->input->get('param');



		if ($pageFrom != "" && $job_id != "") {



			if ($pageFrom == COMPANY_ROLE_SALEPERSON) {



				$this->check_withdraw_amount($job_id);



			}



			$this->load->view('payments/addFromJobView', $this->data);



		} else {



			$this->load->view('payments/add', $this->data);



		}



	}











	/**



		  * Function Name - getRecipient()



		  * Function Description  -   Get Recipient Details



		  */



	public function getRecipient($RecipientId = null)
	{



		$this->data['PaymentType'] = $this->UniversalModel->getRecords(TABLE_PAYMENT_TYPE, array());



		$job_base_id = '';



		$JobSalesPersonId = '';



		$job_base_detail = array();



		$JobManagerID = '';



		$JobVendorID = '';



		$JobInsuranceAdjusterPersonId = '';



		if (isset($_POST['job_base_id']) && $_POST['job_base_id'] != "") {



			$job_base_id = $_POST['job_base_id'];



		}



		//pr($job_base_detail);die;



		if ($RecipientId == COMPANY_ROLE_SALEPERSON) {



			if (isset($_POST['job_base_id']) && $_POST['job_base_id'] != "") {



				$job_base_id = $_POST['job_base_id'];



				if ($job_base_id != "0" && $job_base_id != "") {



					$sale_person_jobbase = $this->PaymentModel->getJobBaseSalesDetail($job_base_id);



					if (isset($sale_person_jobbase) && !empty($sale_person_jobbase['SalePersonID']) && $sale_person_jobbase['SalePersonID'] != "") {



						$JobSalesPersonId = $sale_person_jobbase['SalePersonID'];



					}



				}



			}



			$this->data['JobSalesPersonId'] = $JobSalesPersonId;



			$salesperson = $this->PaymentModel->getSalesperson();



			$this->data['salesperson'] = $salesperson;



			$this->load->viewblank('payments/ajaxSalesPerson', $this->data);



		} elseif ($RecipientId == COMPANY_ROLE_MANAGER) {



			if ($job_base_id != "0" && $job_base_id != "") {



				$jobbase_detail = $this->PaymentModel->getJobBaseDetail($job_base_id);



				if (isset($jobbase_detail) && !empty($jobbase_detail['ManagerID']) && $jobbase_detail['ManagerID'] != "") {



					$JobManagerID = $jobbase_detail['ManagerID'];



				}



			}



			$this->data['JobManagerID'] = $JobManagerID;



			$manager = $this->PaymentModel->getManager();



			$this->data['manager'] = $manager;



			$this->load->viewblank('payments/ajaxManager', $this->data);



		} elseif ($RecipientId == COMPANY_ROLE_SUBCONTRACTOR) {



			$subcontractor = $this->PaymentModel->getSubContractor();



			$this->data['subcontractor'] = $subcontractor;



			$this->load->viewblank('payments/ajaxSubContractor', $this->data);



		} elseif ($RecipientId == COMPANY_ROLE_INSURANCEADJUSTER) {



			if ($job_base_id != "0" && $job_base_id != "") {



				$insurance_adjuster_jobbase = $this->PaymentModel->getJobBaseInsuranceAdjustor($job_base_id);



				if (isset($insurance_adjuster_jobbase) && !empty($insurance_adjuster_jobbase['InsuranceAdjusterPersonID']) && $insurance_adjuster_jobbase['InsuranceAdjusterPersonID'] != "") {



					$JobInsuranceAdjusterPersonId = $insurance_adjuster_jobbase['InsuranceAdjusterPersonID'];



				}



			}



			$this->data['JobInsuranceAdjusterPersonId'] = $JobInsuranceAdjusterPersonId;



			$insurance_adjuster = $this->PaymentModel->getInsuranceAdjuster();



			$this->data['insurance_adjuster'] = $insurance_adjuster;



			$this->load->viewblank('payments/ajaxInsuranceAdjuster', $this->data);



		} elseif ($RecipientId == COMPANY_ROLE_OWNER) {



			$Owner = $this->PaymentModel->getOwner();



			$this->data['Ownerperson'] = $Owner;



			$this->load->viewblank('payments/ajaxOwner', $this->data);



		} elseif ($RecipientId == ROLE_VENDOR) {



			$vendor = $this->PaymentModel->getVendors();



			$this->data['vendor'] = $vendor;



			$this->load->viewblank('payments/ajaxVendor', $this->data);



		} elseif ($RecipientId == ROLE_MISCELLANEOUS) {



			$miscellaneous = $this->PaymentModel->getMiscellaneous();



			$this->data['miscellaneous'] = $miscellaneous;



			$this->load->viewblank('payments/ajaxMiscellaneous', $this->data);



		} else {



		}



	}



	/**



	   * Function Name - edit()



	   * Function Description  -   Update payment Details



	   */



	public function edit($payment_id = '')
	{



		if (check_privileges('edit-payment') == false) {



			redirect("dashboard/nopermisson");



		}



		$UserId = $this->session->userdata('user_id');



		//$this->form_validation->set_rules("jobtype", "Job", "trim|required|xss_clean");



		$this->form_validation->set_rules("payment_date", "Date", "trim|required");



		$this->form_validation->set_rules("amount", "Amount", "trim|required");



		$this->form_validation->set_rules("payment_type", "Payment Type", "trim|required");



		if ($this->input->post('payment_type') == PAYMENT_TYPE_CHECK) {



			$this->form_validation->set_rules("check", "Check", "trim|required");



		}



		$this->form_validation->set_rules("direction", "Direction", "trim|required");



		if ($this->input->post('direction') == 'Paid') {



			if ($this->input->post('jobtype')) {



				$this->form_validation->set_rules("recipient_type", "Recipient Type", "trim|required");



				$this->form_validation->set_rules("recipient", "Recipient", "trim|required");



			}



		}



		if ($this->form_validation->run() == FALSE) {



		} else {



			$activity_action = 'Updated';



			$activity_type = ACTIVITY_TYPE_MISCELLANEOUS_PAYMENT;



			$activity_object = 'Micellaneous payment';



			if ($this->input->post('jobtype')) {



				$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE, array('EntityID' => $this->input->post('jobtype')));



				$JobInfo = $this->UniversalModel->getRecord(TABLE_JOB, array('JobBaseID' => $JobBasedata->ID));



				if ($this->input->post('recipient_type') == COMPANY_ROLE_SALEPERSON || $this->input->post('recipient_type') == COMPANY_ROLE_MANAGER || $this->input->post('recipient_type') == COMPANY_ROLE_SUBCONTRACTOR || $this->input->post('recipient_type') == COMPANY_ROLE_INSURANCEADJUSTER) {



					$entity_data = $this->UniversalModel->getRecord(TABLE_PERSON, array('ID' => $this->input->post('recipient')));



				} elseif ($this->input->post('recipient_type') == ROLE_VENDOR) {



					$entity_data = $this->UniversalModel->getRecord(TABLE_VENDOR, array('ID' => $this->input->post('recipient')));



				} elseif ($this->input->post('recipient_type') == ROLE_MISCELLANEOUS) {



					$entity_data = $this->UniversalModel->getRecord(TABLE_MISCELLANEOUS, array('ID' => $this->input->post('recipient')));



				} else {



					if (isset($JobInfo->ClientID) && $JobInfo->ClientID != "") {



						$entity_data = $this->UniversalModel->getRecord(TABLE_CLIENT, array('ID' => $JobInfo->ClientID));



					} else {



						$entity_data = '';



					}







				}







				$activity_action = 'Updated';







				if ($this->input->post('recipient_type') == COMPANY_ROLE_SALEPERSON) {



					$paymentEntityType = PAYMENT_ENTITY_TYPE_SALESPERSON;



					$activity_object = 'Sales payment';



					$activity_type = ACTIVITY_TYPE_SALES_PAYMENT;



				} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_MANAGER) {



					$paymentEntityType = PAYMENT_ENTITY_TYPE_MANAGER;



					$activity_object = 'Manager payment';



					$activity_type = ACTIVITY_TYPE_MANAGER_PAYMENT;



				} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_SUBCONTRACTOR) {



					$paymentEntityType = PAYMENT_ENTITY_TYPE_SUBCONTRACTOR;



					$activity_object = 'Labor/sub payment';



					$activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;



				} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_INSURANCEADJUSTER) {



					$paymentEntityType = PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR;



					$activity_object = 'Labor/sub payment';



					$activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;



				} elseif ($this->input->post('recipient_type') == ROLE_VENDOR) {



					$paymentEntityType = PAYMENT_ENTITY_TYPE_VENDOR;



					$activity_object = 'Material payment';



					$activity_type = ACTIVITY_TYPE_MATERIAL_PAYMENT;



				} elseif ($this->input->post('recipient_type') == ROLE_MISCELLANEOUS) {



					$paymentEntityType = PAYMENT_ENTITY_TYPE_MISCELLAENOUS;



					$activity_object = 'Micellaneous payment';



					$activity_type = ACTIVITY_TYPE_MISCELLANEOUS_PAYMENT;



				} else {



					$activity_object = 'Client payment';



					$activity_type = ACTIVITY_TYPE_CLIENTS_PAYMENT;



					$paymentEntityType = PAYMENT_ENTITY_TYPE_CLIENT;







				}



			}



			$PaymentAmount = str_replace("$", '', trim($this->input->post('amount')));



			$PaymentAmount = str_replace(",", '', trim($PaymentAmount));



			$PaymentAmount = str_replace("-", '', trim($PaymentAmount));



			if ($this->input->post('return_amount') && $this->input->post('return_amount') == 'on') {



				$PaymentAmount = '-' . $PaymentAmount;



			}











			//echo $PaymentAmount;die;



			// Update data in payment table						



			$this->data['PaymentUpdate'] = array(



				'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date'))),



				'Amount' => $PaymentAmount,



				'Direction' => $this->input->post('direction'),



				'CheckNum' => $this->input->post('check'),



				'Note' => $this->input->post('note'),



				'CategoryID' => $this->input->post('payment_category'),



				'CreatedBy' => $UserId,



				'UpdatedBy' => $UserId



			);



			if (isset($JobBasedata->EntityID) && $JobBasedata->EntityID != '') {



				$this->data['PaymentUpdate']['JobBaseEntityID'] = $JobBasedata->EntityID;



			} else {



				$this->data['PaymentUpdate']['JobBaseEntityID'] = NULL;







			}







			if ($paymentEntityType != "") {



				$this->data['PaymentUpdate']['EntityType'] = $paymentEntityType;







			}







			if (isset($entity_data->EntityID) && $entity_data->EntityID != '') {



				$this->data['PaymentUpdate']['EntityID'] = $entity_data->EntityID;



			}







			$payment = $this->UniversalModel->save(TABLE_PAYMENT, $this->data['PaymentUpdate'], 'ID', $payment_id);



			$this->session->set_flashdata("message", "Payment updated successfully!");



			$pagefrom = $this->input->get('from');



			// Save Company Activity







			$activity_object_id = $payment_id;



			$this->saveCompanyActivity($activity_type, $activity_action, $activity_object, $activity_object_id);



			// end Save Company Activity



			if ($pagefrom != "") {



				redirect('view-job/' . $JobBasedata->ID, 'refresh');



			} else {



				if ($this->input->post('jobtype')) {



					redirect('payments', 'refresh');



				} else {



					redirect('payments/account_base', 'refresh');



				}







			}



		}







		$this->data['jobs'] = $this->PaymentModel->getJobs();







		$role_type = $this->input->get('type');



		$this->data['paymentData'] = $this->PaymentModel->getPaymentsById('', $payment_id, $role_type);



		//pr($this->data['paymentData']);



		if ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON) {



			$salesperson = $this->PaymentModel->getSalesperson();



			$this->data['salesperson'] = $salesperson;



		} elseif ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_MANAGER) {



			$manager = $this->PaymentModel->getManager();



			$this->data['manager'] = $manager;



		} elseif ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR) {



			$subcontractor = $this->PaymentModel->getSubContractor();



			$this->data['subcontractor'] = $subcontractor;



		} elseif ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER) {



			$insurenceadjuster = $this->PaymentModel->getInsuranceAdjuster();



			$this->data['insurenceadjuster'] = $insurenceadjuster;



		} elseif ($this->data['paymentData'][0]['paymentVendorID'] != null) {



			$vendor = $this->PaymentModel->getVendors();



			$this->data['vendor'] = $vendor;



		} elseif ($this->data['paymentData'][0]['paymentMiscellaneousID'] != null) {
			$miscellaneous = $this->PaymentModel->getMiscellaneous();



			$this->data['miscellaneous'] = $miscellaneous;



		}







		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom);



		$this->data['payment_id'] = $payment_id;



		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());



		$this->data['title'] = 'Edit Payment';



		$this->data['PaymentCategories'] = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('Type' => 'Expenses', 'CompanyID' => $this->session->userdata('CompanyID')));



		$this->load->view('payments/edit', $this->data);







	}



	/**



	   * Function Name - view()



	   * Function Description  -   View Payment Details



	   */



	public function view($payment_id = '')
	{



		$UserId = $this->session->userdata('user_id');



		$this->data['jobs'] = $this->PaymentModel->getJobs();



		$role_type = $this->input->get('type');



		$paymentData = $this->PaymentModel->getPaymentsById('', $payment_id, $role_type);



		$this->data['paymentData'] = $paymentData;







		if ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON) {



			$salesperson = $this->PaymentModel->getSalesperson();



			$this->data['salesperson'] = $salesperson;



			$recipent_type = "Sales Rep";



			$selectedValue = '';



			foreach ($salesperson as $key => $value) {







				if ($value['PersonID'] == $paymentData[0]['paymentPersonID'] && $paymentData[0]['paymentSalePersonID']) {







					$selectedValue = $value['SalePersonName'];



				}



			}







			$recipent_type_name = $selectedValue;



		} elseif ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_MANAGER) {



			$manager = $this->PaymentModel->getManager();



			$this->data['manager'] = $manager;



			$recipent_type = "Manager";



			$selectedValue = '';



			foreach ($manager as $key => $value) {







				if ($value['PersonID'] == $paymentData[0]['paymentPersonID']) {



					$selectedValue = $value['ManagerName'];



				}



			}



			$recipent_type_name = $selectedValue;



		} elseif ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR) {



			$subcontractor = $this->PaymentModel->getSubContractor();



			$this->data['subcontractor'] = $subcontractor;



			$recipent_type = "subcontractor";



			$selectedValue = '';



			foreach ($subcontractor as $key => $value) {







				if ($value['PersonID'] == $paymentData[0]['paymentPersonID']) {



					$selectedValue = $value['SubcontractorName'];



				}



			}



			$recipent_type_name = $selectedValue;



		} elseif ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER) {



			$insurenceadjuster = $this->PaymentModel->getInsuranceAdjuster();



			$this->data['insurenceadjuster'] = $insurenceadjuster;



			$recipent_type = "Insurence Adjuster";



			$selectedValue = '';



			foreach ($insurenceadjuster as $key => $value) {







				if ($value['PersonID'] == $paymentData[0]['paymentPersonID']) {



					$selectedValue = $value['InsuranceAdjusterName'];



				}



			}



			$recipent_type_name = $selectedValue;



		} elseif ($this->data['paymentData'][0]['paymentVendorID'] != null) {



			$vendor = $this->PaymentModel->getVendors();



			$this->data['vendor'] = $vendor;



			$recipent_type = "Vendor";



			$selectedValue = '';



			foreach ($vendor as $key => $value) {







				if ($value['PersonID'] == $paymentData[0]['paymentVendorID']) {



					$selectedValue = $value['Name'];



				}



			}



			$recipent_type_name = $selectedValue;



		} elseif ($this->data['paymentData'][0]['paymentMiscellaneousID'] != null) {
			$miscellaneous = $this->PaymentModel->getMiscellaneous();



			$this->data['miscellaneous'] = $miscellaneous;



			$recipent_type = "Miscellaneous";



			$recipent_type_name = "Miscellaneous";



		} else {



			$recipent_type = "Client";



			$recipent_type_name = "Client";



		}



		$this->data['payment_id'] = $payment_id;



		$this->data['recipent_type'] = $recipent_type;



		$this->data['recipent_type_name'] = $recipent_type_name;



		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());



		$this->data['title'] = 'View Payment';



		$this->load->view('payments/view', $this->data);







	}















	/**



	   * Function Name - refund()



	   * Function Description  -   Refund payment Details



	   */



	public function refund($payment_id = '')
	{



		$UserId = $this->session->userdata('user_id');



		$paymentData = $this->PaymentModel->getPaymentInfoById($payment_id);



		$Amount = str_replace("-", '', $paymentData['Amount']);



		$jobBaseId = $paymentData['jobabaseID'];







		$updatepaymantData = array(



			'Amount' => '-' . $Amount,



			'UpdatedBy' => $UserId



		);







		$payment = $this->UniversalModel->save(TABLE_PAYMENT, $updatepaymantData, 'ID', $payment_id);



		$this->session->set_flashdata("message", "Payment refund successfully!");



		$pagefrom = $this->input->get('from');



		if ($pagefrom != "") {



			redirect('view-job/' . $jobBaseId, 'refresh');



		} else {



			redirect('payments', 'refresh');



		}



	}



	/**



	   * Function Name - paramData()



	   * Function Description - param data in array and convert to string



	   */



	public function paramData($postData = '')
	{



		$paramdataString = '?page=true';



		unset($postData['per_page']);



		foreach ($postData as $key => $value) {



			unset($postData['per_page']);



			$paramdataString .= "&" . $key . "=" . $value;



		}



		return $paramdataString;



	}







	/**



	   * Function Name -  delete()



	   * Function Description - Delete payment details



	   */



	public function delete($payment_id = '')
	{



		if (check_privileges('delete-payment') == false) {



			redirect("dashboard/nopermisson");



		}



		if ($payment_id) {



			$UserId = $this->session->userdata('user_id');











			$paydata = $this->UniversalModel->getRecord(TABLE_PAYMENT, array('ID' => $payment_id));



			//print_r($paydata->Amount);die();







			$splitdatadata = $this->UniversalModel->getRecord(TABLE_PAYMENT, array('EntityType' => 'ExpTotal', 'ExpenseParentID' => $paydata->ExpenseParentID));



			//print_r($splitdatadata);die();







			$where = array('ID' => $payment_id);



			$this->db->where($where);



			$res = $this->db->delete(TABLE_PAYMENT);







			if (isset($paydata->ParentID) && $paydata->ParentID != '' && $paydata->ParentID > 0) {



				$where = array('ParentID' => $paydata->ParentID);



				$this->db->where($where);



				$res = $this->db->delete(TABLE_PAYMENT);







			}







			if (isset($splitdatadata) && $splitdatadata != '') {







				$where = array('ExpenseParentID' => $paydata->ExpenseParentID);



				$this->db->where($where);



				$res = $this->db->delete(TABLE_PAYMENT);







			}







			/* $PaymentData['DeletedAt']= date("m-d-Y H:i:s");



						$PaymentData['DeletedBy']= $UserId;



						$paymentDetail = $this->PaymentModel->getPaymentsById('',$payment_id);



						$this->UniversalModel->save(TABLE_PAYMENT,$PaymentData,"ID",$payment_id); */





			/*updated on 1-30-2018 remove comment from below line.*/

			echo "deleted";



			$this->session->set_flashdata('message', 'Payment deleted successfully');



			$pagefrom = $this->input->get('from');



			if ($pagefrom != "") {











				redirect('view-job/' . $paymentDetail[0]['JobBaseID'], 'refresh');



			} else {







				if ($paymentDetail[0]['JobBaseID'] != "" && $paymentDetail[0]['JobBaseID'] != NULL) {







					redirect('payments', 'refresh');



				} else {







					redirect('payments/account_base', 'refresh');



				}







			}



		} else {



			$this->session->set_flashdata('message', 'Payment not exist!');



			redirect('payments', 'refresh');



		}



	}







	/**



	   * Function Name -  deleteSelectedPayment()



	   * Function Description - Delete payment details



	   */



	public function deleteSelectedPayment()
	{







		if (check_privileges('delete-payment') == false) {



			redirect("dashboard/nopermisson");



		}



		$UserId = $this->session->userdata('user_id');



		if ($this->input->post('recordIds')) {



			foreach ($this->input->post('recordIds') as $key => $value) {



				$paymentID = $value;



				if ($paymentID != "") {



					$PaymentData['DeletedAt'] = date($this->config->item('sitedatedbtimerev'));



					$PaymentData['DeletedBy'] = $UserId;



					$this->UniversalModel->save(TABLE_PAYMENT, $PaymentData, "ID", $paymentID);



				}







			}



			echo '1';



			$this->session->set_flashdata('message', 'Payment(s) deleted successfully');



		}







		//$PaymentData['DeletedAt']= date("m-d-Y H:i:s");



		//$PaymentData['DeletedBy']= $UserId;				



		//$this->session->set_flashdata('message','Payment deleted successfully');



	}



	/**



	   * Function Name -  autocomplete()



	   * Function Description - Search Auto Complete



	   */



	public function autocomplete()
	{



		if ($this->input->post('recipent_name')) {



			$searchData = array();



			$data = array();



			$searchData['recipent_name'] = $this->input->post('recipent_name');



			$SearchRecords = $this->PaymentModel->searchData($searchData, 0, AUTO_COMPLETE_MAX);



			$i = 0;



			foreach ($SearchRecords as $record) {



				if ($record['ClientName'] != "") {



					$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);



				} elseif ($record['PeopleName'] != "") {



					$data[$i]['Name'] = htmlspecialchars_decode($record['PeopleName']);



				} elseif ($record['VendorName'] != "") {



					$data[$i]['Name'] = htmlspecialchars_decode($record['VendorName']);



				}



				$i++;



			}



			echo json_encode($data);



		}



	}



	/**



	   * Function Name -  autocomplete_job()



	   * Function Description - Search Auto Complete



	   */



	public function autocomplete_job()
	{



		$this->load->model('JobModel', 'JobModel');



		if ($this->input->post('job_no') || $this->input->post('job_no')) {



			$searchData = array();



			$data = array();



			$searchData['JobNumber'] = $this->input->post('job_no');



			$jobRecords = $this->JobModel->searchJob($searchData, 0, AUTO_COMPLETE_MAX);



			$i = 0;



			foreach ($jobRecords as $record) {



				$data[$i]['Name'] = htmlspecialchars_decode($record['Name']);



				$data[$i]['JobNumber'] = htmlspecialchars_decode($record['JobNumber']);



				$i++;



			}



			echo json_encode($data);



		}



	}



	/**



	   * Function Name -  autocomplete()



	   * Function Description - Search Auto Complete



	   */



	public function check_withdraw_amount($job_id)
	{



		$this->load->model('JobModel', 'JobModel');



		$SalespersonTotalPayment = 0;



		$ClientTotalPayment = 0;



		$JobRecord = $this->JobModel->getJobBaseInfo($job_id);



		$ClientPayment = $this->JobModel->getClientPayment($JobRecord[0]['EntityID']);



		$SalesRepPayment = $this->JobModel->getSalesRepPayment($JobRecord[0]['EntityID']);



		if (isset($ClientPayment) && $ClientPayment != "") {



			foreach ($ClientPayment as $payment) {



				$ClientTotalPayment += $payment['Amount'];



			}



		}



		if (isset($SalesRepPayment) && $SalesRepPayment != "") {



			foreach ($SalesRepPayment as $payment) {



				$SalespersonTotalPayment += $payment['Amount'];



			}



		}



		if ($SalespersonTotalPayment > ((($ClientTotalPayment * $JobRecord[0]['DrawOnClientPayments']) + ($JobRecord[0]['ContractAmount'] * $JobRecord[0]['DrawOnContractAmount'])) / 100)) {



			$AvailableDrawAmount = '0.00';



		} else {



			$AvailableDrawAmount = number_format(((($ClientTotalPayment * $JobRecord[0]['DrawOnClientPayments']) + ($JobRecord[0]['ContractAmount'] * $JobRecord[0]['DrawOnContractAmount'])) / 100) - $SalespersonTotalPayment, 2);



		}



		$this->data['DefaultSalePersonDrawAmount'] = $AvailableDrawAmount;



	}



	/**



	   * Function Name -  ajax_payment_form()



	   * Function Description - Ajax Pop up Payment Add/Edit



	   */



	public function ajax_payment_form()
	{



		$UserId = $this->session->userdata('user_id');



		$payment_id = $this->input->post('objectID');



		$this->data['jobs'] = $this->PaymentModel->getJobs();



		$role_type = $this->input->get('type');



		if ($payment_id != "" && $payment_id != "0") {



			$this->data['paymentData'] = $this->PaymentModel->getPaymentsById('', $payment_id, $role_type);



			if ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON) {



				$salesperson = $this->PaymentModel->getSalesperson();



				$this->data['salesperson'] = $salesperson;



			} elseif ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_MANAGER) {



				$manager = $this->PaymentModel->getManager();



				$this->data['manager'] = $manager;



			} elseif ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR) {



				$subcontractor = $this->PaymentModel->getSubContractor();



				$this->data['subcontractor'] = $subcontractor;



			} elseif ($this->data['paymentData'][0]['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER) {



				$insurenceadjuster = $this->PaymentModel->getInsuranceAdjuster();



				$this->data['insurenceadjuster'] = $insurenceadjuster;



			} elseif ($this->data['paymentData'][0]['paymentVendorID'] != null) {



				$vendor = $this->PaymentModel->getVendors();



				$this->data['vendor'] = $vendor;



			} elseif ($this->data['paymentData'][0]['paymentMiscellaneousID'] != null) {
				$miscellaneous = $this->PaymentModel->getMiscellaneous();



				$this->data['miscellaneous'] = $miscellaneous;



			}



		}



		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom);



		$this->data['payment_id'] = $payment_id;



		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());



		$this->data['title'] = 'Add Payment';



		$this->data['PaymentCategories'] = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('Type' => 'Expenses', 'CompanyID' => $this->session->userdata('CompanyID')));



		$this->load->viewblank('payments/ajax_payment_form', $this->data);







	}



	/**



	   * Function Name -  ajax_payment_form()



	   * Function Description - Ajax Pop up Payment Add/Edit



	   */



	public function save_payment()
	{



		$UserId = $this->session->userdata('user_id');



		if ($this->input->post('actionType') == 'add') {



			$this->ajax_add();



			echo '1';



		} elseif ($this->input->post('actionType') == 'edit') {



			$this->ajax_edit();



			echo '1';



		}



	}







	/**



	   * Function Name -  payment_info()



	   * Function Description - View Payment Information



	   */



	public function payment_info()
	{



		$payment_id = $this->input->post('payment_id');



		$_GET['payment_id'] = $this->input->post('payment_id');



		$paymentData = $this->PaymentModel->getPayments('', '', '', $_GET, '');



		$paymentData[0]['splitpaymentlist'] = array();



		if ($paymentData[0]["CheckNum"] != '') {



			$paymentData[0]['splitpaymentlist'] = $this->PaymentModel->getPaymentByCheckNum($paymentData[0]["CheckNum"]);



		}



		if ($paymentData[0]['Amount']) {



			$paymentData[0]['AmountWord'] = trim(convert_number_to_words($paymentData[0]['Amount']));



		} else {



			$paymentData[0]['AmountWord'] = '';



		}



		$paymentData[0]['Date'] = date("m/d/Y", strtotime($paymentData[0]['Date']));



		/*-----------FROM----------------*/



		if ($paymentData[0]['PeopleName'] != null) {



			$FromName = $paymentData[0]['PeopleName'];



		} elseif ($paymentData[0]['VendorName'] != null) {



			$FromName = $paymentData[0]['VendorName'];



		} elseif ($paymentData[0]['ClientName'] != null) {



			$FromName = $paymentData[0]['ClientName'];



		} elseif ($paymentData[0]['miscellaneousName'] != null) {



			$FromName = $paymentData[0]['miscellaneousName'];



		} else {



			$FromName = '';



		}







		$paymentData[0]['FromName'] = $FromName;



		$paymentData[0]['JobNumber'] = $paymentData[0]['JobPreset'] . '-' . $paymentData[0]['JobNumber'];



		print json_encode($paymentData);



	}







	/**



	   * Function Name -  depositPaymentsChild()



	   * Function Description - View child payments of main Deposit Payment 



	   */



	public function depositPaymentsChild()
	{



		$_GET['payment_id'] = $this->input->post('payment_id');



		$ParentID = $this->input->post('payment_id');







		$cashBankAccountName = $this->PaymentModel->getAccountInfoWithNameCat('Cash', 'Name');



		$UndepositedAccountName = $this->PaymentModel->getAccountInfoWithNameCat('Undeposited Funds', 'Name');



		$bankCategoryAccount = $this->PaymentModel->getAccountInfoWithNameCat('Bank', 'Category');







		if ($ParentID) {



			$paymentCash = $this->UniversalModel->getRecords(TABLE_PAYMENT, array('ParentID' => $ParentID, 'ID !=' => $_GET['payment_id'], 'Credit' => $cashBankAccountName, 'Debit' => $bankCategoryAccount, 'LocationID' => $this->session->userdata('CompanyID')));











			$paymentLessCash = $this->UniversalModel->getRecords(TABLE_PAYMENT, array('ParentID' => $ParentID, 'ID !=' => $_GET['payment_id'], 'Credit' => $UndepositedAccountName, 'Debit' => $cashBankAccountName, 'LocationID' => $this->session->userdata('CompanyID')));







			$_GET['ParentID'] = $ParentID;



			$paymentDataChild = $this->PaymentModel->getPayments('', '', '', $_GET, '');



		}



		echo depositChildPaymentHtml($paymentCash, $paymentLessCash, $paymentDataChild);
		die;



	}







	/**



	   * Function Name -  getDefaultDepositPayments()



	   * Function Description -get default deposit payments



	   */



	public function getDefaultDepositPayments()
	{



		$AccountID = $this->input->get('AccountID');



		if ($AccountID) {



			$getRecordsUndeposit = $this->PaymentModel->getPaymentsUndeposit('', '', '', $_GET, $AccountID);



			echo depositDefaultPayments($getRecordsUndeposit);
			die;



		}



	}











	/********************************



			* Function Name - getnextparentidforsplitcheck()



			* Function Description: get next value for parent id



		   **********************************/



	function getnextparentidforsplitcheck()
	{







		$detail = $this->PaymentModel->getSplitCheckNumParentID();







		return ($detail[0]["ParentID"] + 1);







	}







	/**



	   * Function Name -  ajax_add()



	   * Function Description - Save Payment Form



	   */



	public function ajax_add($job_id = null)
	{



		if (check_privileges('add-payment') == false) {



			redirect("dashboard/nopermisson");



		}







		$UserId = $this->session->userdata('user_id');



		$this->form_validation->set_rules("payment_category", "Payment Category", "trim|required");



		$this->form_validation->set_rules("amount", "Amount", "trim|required");



		if ($this->input->post('payment_type') == PAYMENT_TYPE_CHECK) {



			$this->form_validation->set_rules("check", "Check", "trim|required");



		}



		$this->form_validation->set_rules("payment_type", "Payment Type", "trim|required");



		if ($this->input->post('direction') == 'Paid') {
		}



		if ($this->form_validation->run() == false) {



		} else {



			$companyID = $this->session->userdata('CompanyID');



			$activity_action = 'Added';



			$entityData = array(



				'CreatedBy' => $UserId,



				'UpdatedBy' => $UserId



			);



			$entityName = $this->input->post('entity_name');



			if ($this->input->post('entity_id')) {



				$entity = $this->input->post('entity_id');



			} else {



				$entity = $this->UniversalModel->save(TABLE_ENTITY, $entityData);



			}







			if ($this->input->post('paymentSubmitType') == 'pay_balance') {







				$saveentityid = $this->input->post('recipient');



				if ($this->input->post('recipient_balance') != '') {



					$saveentityid = $this->input->post('recipient_balance');



				}











			} else {



				$misData = array(



					'Name' => $entityName,



					'CompanyID' => $this->session->userdata('CompanyID'),



					'EntityID' => $entity,



					'CreatedBy' => $UserId,



					'CreatedBy' => $UserId,



					'UpdatedBy' => $UserId



				);



				$miscellaneous_id = $this->UniversalModel->save(TABLE_MISCELLANEOUS, $misData);



				$entity_data = $this->UniversalModel->getRecord(TABLE_MISCELLANEOUS, array('ID' => $miscellaneous_id));



				$saveentityid = $entity_data->EntityID;



			}















			$activity_object = 'Micellaneous payment';



			$activity_action = 'Added';



			$activity_type = ACTIVITY_TYPE_MISCELLANEOUS_PAYMENT;



			$paymentEntityType = PAYMENT_ENTITY_TYPE_OVERHEAD;







			// Insert data in payment table



			$PaymentAmount = str_replace("$", '', trim($this->input->post('amount')));



			$PaymentAmount = str_replace(",", '', trim($PaymentAmount));



			if ($this->input->post('return_amount') && $this->input->post('return_amount') == 'on') {



				$PaymentAmount = '-' . $PaymentAmount;



			}



			$payment_category_data = $this->UniversalModel->getRecord(TABLE_PAYMENT_CATEGORY, array('ID' => $this->input->post('payment_category')));



			$paymentDataInsert = array(



				'JobBaseEntityID' => NULL,



				'LocationID' => $this->session->userdata('CompanyID'),



				'Date' => $this->input->post('payment_date') != '' ? date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date'))) : date($this->config->item('sitedatedbrev')),



				'Amount' => $PaymentAmount,



				'CheckNum' => $this->input->post('check'),



				'PaymentTypeID' => $this->input->post('payment_type'),



				'Note' => $this->input->post('note'),



				'EntityID' => $saveentityid,



				'EntityType' => $paymentEntityType,



				'payment_category' => $this->input->post('payment_category'),



				'CreatedAt' => date($this->config->item('sitedatedbtimerev')),



				'UpdatedAt' => date($this->config->item('sitedatedbtimerev')),



				'Debit' => $this->input->post('payment_category'),



				'Credit' => $this->input->post('account_payment_id'),



				'CreatedBy' => $UserId,



				'UpdatedBy' => $UserId



			);







			if ($this->input->post('payment_type') == PAYMENT_CHARGE_AC) {



				$_POST["paymentSubmitType"] = 'charge_account';



			}







			//print_r($paymentDataInsert);die();



			$payment = $this->PaymentModel->savePayment(TABLE_PAYMENT, $paymentDataInsert);



			//print_r($payment);die();







			if ($this->input->post('splitcheck') == 1) {







				$splitcheckdata = array('PaymentID' => $payment, 'PaymentCheckNum' => $this->input->post('check'), 'CompanyID' => $this->session->userdata('CompanyID'));







				$splitcheckdata['ParentID'] = $this->input->post('parentid') != '' ? $this->input->post('parentid') : $this->getnextparentidforsplitcheck();



				$this->UniversalModel->save(TABLE_PAYMENT, array('SplitCheckParentID' => $splitcheckdata['ParentID']), 'ID', $payment);



				$miscellaneous_id = $this->UniversalModel->save(TABLE_PAYMENT_SPLITCHECK, $splitcheckdata);







			}







			$this->paymentInfo['PaymentID'] = $payment;







			// Save Company Activity



			$activity_object_id = $payment;



			$this->saveCompanyActivity($activity_type, $activity_action, $activity_object, $activity_object_id);



		}



		$_GET['payment_id'] = $payment;



		$paymentRecords = $this->PaymentModel->getPayments('', '', '', $_GET, '');



		if ($paymentRecords) {



			$this->generatePaymentHtml($paymentRecords);



		}



	}







	/**



	  * Function Name -  generatePaymentHtml()



	  * Function Description - generate table row for single payment add and edit



	  */



	public function generatePaymentHtml($record = '', $action = '')
	{



		if (isset($record) && $record != "") {



			$record = $record[0];



			$BalanceAmount = $BalanceAmount - $record['Amount'];







			if ($record['PeopleName'] != null) {



				$FromNameLink = site_url('people/view') . "/" . $record['PersonID'];



				$FromName = $record['PeopleName'];



			} elseif ($record['VendorName'] != null) {



				$FromNameLink = site_url('vendor/view') . "/" . $record['VendorID'];



				$FromName = $record['VendorName'];



			} elseif ($record['ClientName'] != null) {



				$FromNameLink = site_url('client/view') . "/" . $record['ClientID'];



				$FromName = $record['ClientName'];



			} elseif ($record['miscellaneousName'] != null) {



				$FromNameLink = '';



				$FromName = $record['miscellaneousName'];



			} else {



				$FromNameLink = '';



				$FromName = '';



			}



			if ($record['EntityType'] == PAYMENT_ENTITY_TYPE_SALESPERSON) {



				$CompanyRole = COMPANY_ROLE_SALEPERSON;



			} elseif ($record['EntityType'] == PAYMENT_ENTITY_TYPE_SALESPERSON) {



				$CompanyRole = COMPANY_ROLE_MANAGER;



			} elseif ($record['EntityType'] == PAYMENT_ENTITY_TYPE_SUBCONTRACTOR) {



				$CompanyRole = COMPANY_ROLE_SUBCONTRACTOR;



			} elseif ($record['EntityType'] == PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR) {



				$CompanyRole = COMPANY_ROLE_INSURANCEADJUSTER;



			} elseif ($record['EntityType'] == PAYMENT_ENTITY_TYPE_VENDOR) {



				$CompanyRole = ROLE_VENDOR;



			} elseif ($record['EntityType'] == PAYMENT_ENTITY_TYPE_MISCELLAENOUS) {



				$CompanyRole = ROLE_MISCELLANEOUS;



			} elseif ($record['EntityType'] == PAYMENT_ENTITY_TYPE_CLIENT) {



				$CompanyRole = ROLE_CLIENT;



			} else {



				$CompanyRole = '';



			}



		}



		$data = '';



		if ($action == '') {



			$data = '<tr class="selected">';



		}



		$PaymentID = "'" . $record['PaymentID'] . "'";



		$AccountName = $record['AccountName'];



		$PaymentCategoryName = $record['PaymentCategoryName'];



		$date = mdate($this->config->item('dateFormatString'), strtotime($record['Date']));



		$deleteUrl = base_url() . 'payments/delete/' . $record['PaymentID'];



		$credit = number_format($record['Amount'], 2);



		$debit = number_format($record['Amount'], 2);



		$JobBaseID = $record['JobBaseID'];



		$JobBaseIDUrl = base_url() . 'view-job/' . $JobBaseID;



		$JobPreset = $record['JobPreset'];



		$JobNumber = $record['JobNumber'];



		$data .= '<td class="text-success" onclick="selectRow(' . $PaymentID . ')" id=' . $PaymentID . '><input type="checkbox" name="payment_data[]" class="checkboxInner" value="' . $PaymentID . '"></td>';



		$data .= '<td class="text-success" onclick="selectRow(' . $PaymentID . ')" id=' . $PaymentID . '>' . $date . '</td><td scope="row" onclick="selectRow(' . $PaymentID . ')" id=' . $PaymentID . '>' . $PaymentCategoryName . '</td><td scope="row" onclick="selectRow(' . $PaymentID . ')" id=' . $PaymentID . '>' . $FromName . '</td>';



		$data .= '<td class="text-success" onclick="selectRow(' . $PaymentID . ')" id=' . $PaymentID . '>' . $record['CheckNum'] . '</td>';



		$data .= '<td class="text-success" >';







		if ($record['JobBaseID'] != "" && $record['JobBaseID'] != NULL) {



			$data .= '<a href="' . $JobBaseIDUrl . '" target="_blank"> ' . $JobPreset . '-' . $JobNumber . '</a>';



		}



		$data .= '</td><td>' . $record['JobClientName'] . '</td>';



		$data .= '<td scope="row" class="text_align_right" onclick="selectRow(' . $PaymentID . ')" id=' . $PaymentID . '>';







		if ($record['Credit'] != "0.00" && $record['Credit'] != "" && $record['Credit'] != NULL) {



			$data .= '<font">$ ' . $credit . '</font>';



		} else {



			$data .= '$ ' . $debit;



		}



		$data .= '</td><td scope="row"  class="text_align_right" onclick="selectRow(' . $PaymentID . ')" id=' . $PaymentID . '>$ ' . number_format($BalanceAmount, 2) . '</td><td style="vertical-align: middle;text-align:right;" class="text-muted force_right">';



		if ($record['JobBaseID'] != "" && $record['JobBaseID'] != NULL) {



			$data .= '<a href="' . $JobBaseIDUrl . '" class="" title="view job"><i class="table_ico fa fa-search green_ico" title="view job"></i></a>';



		}



		if (check_privileges('edit-payment') == true) {



			$data .= '<a  href="#"  onclick="edit_payment_section(' . $PaymentID . ')" id="row_modal_1"  class="open-AddDialog " data-id=' . $PaymentID . ' data-toggle="modal" data-target="#ajax_payment_form" title="Edit Payment">



			 <i class="fa fa-edit table_ico yellow_ico" title="Edit"></i> </a>';



		}



		if (check_privileges('delete-payment') == true) {



			$data .= '<a href=' . $deleteUrl . ' onclick="return deletePayment();"><i class="fa fa-close table_ico red_ico"  title="Delete"></i></a>';



		}



		$data .= '</td>';



		if ($action == '') {



			$data .= '</tr>';



		}



		$dataPayment = array();



		$dataPayment['payment_id'] = str_replace("'", "", $PaymentID);



		$dataPayment['data'] = $data;



		echo json_encode($dataPayment);
		die;



		echo $data;
		die;



	}



















	/**



	   * Function Name -  ajax_edit()



	   * Function Description - Update Payment Form



	   */



	public function ajax_edit($job_id = null)
	{



		$payment_id = $this->input->post('payment_id');



		$UserId = $this->session->userdata('user_id');



		$this->form_validation->set_rules("payment_date", "Date", "trim|required");



		$this->form_validation->set_rules("amount", "Amount", "trim|required");



		$this->form_validation->set_rules("payment_type", "Payment Type", "trim|required");



		if ($this->input->post('payment_type') == PAYMENT_TYPE_CHECK) {



			$this->form_validation->set_rules("check", "Check", "trim|required");



		}



		if ($this->input->post('direction') == 'Paid') {



			if ($this->input->post('jobtype')) {



				$this->form_validation->set_rules("recipient_type", "Recipient Type", "trim|required");



				$this->form_validation->set_rules("recipient", "Recipient", "trim|required");



			}



		}



		if ($this->form_validation->run() == FALSE) {



		} else {



			$activity_action = 'Updated';



			$activity_type = ACTIVITY_TYPE_MISCELLANEOUS_PAYMENT;



			$activity_object = 'Micellaneous payment';



			$PaymentAmount = str_replace("$", '', trim($this->input->post('amount')));



			$PaymentAmount = str_replace(",", '', trim($PaymentAmount));



			$PaymentAmount = str_replace("-", '', trim($PaymentAmount));



			if ($this->input->post('return_amount') && $this->input->post('return_amount') == 'on') {



				$PaymentAmount = $PaymentAmount;



			}



			$payment_category_data = $this->UniversalModel->getRecord(TABLE_PAYMENT_CATEGORY, array('ID' => $this->input->post('payment_category')));



			$this->data['PaymentUpdate'] = array(



				'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date'))),



				'Amount' => $PaymentAmount,



				'CheckNum' => $this->input->post('check'),



				'Note' => $this->input->post('note'),



				'return_amount' => $this->input->post('return_amount'),



				'CreatedBy' => $UserId,



				'UpdatedBy' => $UserId



			);



			$entityData = array(



				'CreatedBy' => $UserId,



				'UpdatedBy' => $UserId



			);



			$entityName = $this->input->post('entity_name');



			if ($this->input->post('entity_id')) {



				$entity = $this->input->post('entity_id');



			} else {



				$entity = $this->UniversalModel->save(TABLE_ENTITY, $entityData);



			}



			if ($this->input->post('jobbase_entity_id') && $this->input->post('jobbase_entity_id') != NULL && $this->input->post('jobbase_entity_id') != "null") {



				if ($this->input->post('entity_id')) {



					$this->data['PaymentUpdate']['EntityID'] = $entity;



				}



			} else {



				$entityName = htmlspecialchars_decode($entityName);



				$misData = array(



					'Name' => $entityName,



					'EntityID' => $entity,



					'CreatedBy' => $UserId,



					'UpdatedBy' => $UserId



				);



				if ($this->input->post('paymentMiscellaneousID')) {



					$this->UniversalModel->save(TABLE_MISCELLANEOUS, $misData, 'ID', $this->input->post('paymentMiscellaneousID'));



					$miscellaneous_id = $this->input->post('paymentMiscellaneousID');



				} else {



					$misData['CompanyID'] = $this->session->userdata('CompanyID');



					$miscellaneous_id = $this->UniversalModel->save(TABLE_MISCELLANEOUS, $misData);



				}



				$entity_data = $this->UniversalModel->getRecord(TABLE_MISCELLANEOUS, array('ID' => $miscellaneous_id));



				if ($paymentEntityType != "") {



					$this->data['PaymentUpdate']['EntityType'] = $paymentEntityType;



				}



				if (isset($entity_data->EntityID) && $entity_data->EntityID != '') {



					$this->data['PaymentUpdate']['EntityID'] = $entity_data->EntityID;



				}







			}



			$payment = $this->PaymentModel->savePayment(TABLE_PAYMENT, $this->data['PaymentUpdate'], 'ID', $payment_id);



			$pagefrom = $this->input->get('from');



			// Save Company Activity					



			$activity_object_id = $payment_id;



			$this->saveCompanyActivity($activity_type, $activity_action, $activity_object, $activity_object_id);



			$this->paymentInfo['PaymentID'] = $payment_id;



		}



		$_GET['payment_id'] = $payment_id;



		$paymentRecords = $this->PaymentModel->getPayments('', '', '', $_GET, '');



		if ($paymentRecords) {



			$this->generatePaymentHtml($paymentRecords, 'edit');



		}



	}







	/**



	   * Function Name -  entity_autocomplete()



	   * Function Description - autocomplete by vendor,person,miscellaneous



	   */



	public function entity_autocomplete()
	{







		if ($this->input->post('entity_name') || $this->input->post('entity_name')) {



			$searchData = array();



			$data = array();



			$searchData['entity_name'] = $this->input->post('entity_name');



			$dataRecords = $this->PaymentModel->searchEntityData($searchData, 0, 100);



			$i = 0;



			//	echo $this->db->last_query();



			foreach ($dataRecords as $record) {



				if ($record['ClientName'] != NULL) {



					$data[$i]['label'] = htmlspecialchars_decode($record['ClientName'] . " ");



					$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);



					$data[$i]['category'] = htmlspecialchars_decode("Client");



				} elseif ($record['PersonName'] != NULL) {



					$data[$i]['label'] = htmlspecialchars_decode($record['PersonName'] . " ");



					$data[$i]['Name'] = htmlspecialchars_decode($record['PersonName']);



					$data[$i]['category'] = htmlspecialchars_decode("People");



				} elseif ($record['VendorName'] != NULL) {



					$data[$i]['label'] = htmlspecialchars_decode($record['VendorName'] . " ");



					$data[$i]['Name'] = htmlspecialchars_decode($record['VendorName']);



					$data[$i]['category'] = htmlspecialchars_decode("Vendor");



				} elseif ($record['Name'] != NULL) {



					$data[$i]['label'] = htmlspecialchars_decode($record['Name'] . " ");



					$data[$i]['Name'] = htmlspecialchars_decode($record['Name'] . " ");



					$data[$i]['category'] = htmlspecialchars_decode("Micellaneous");







				} else {



					$data[$i]['Name'] = '';



				}















				$data[$i]['EntityID'] = htmlspecialchars_decode($record['EntityID']);



				$i++;



			}



			echo json_encode($data);



		} else {







			$searchData = array();



			//$data = array();



			//$searchData['entity_name'] = $this->input->post('entity_name');



			$dataRecords = $this->PaymentModel->searchEntityData($searchData, 0, 100);



			$i = 0;



			//	echo $this->db->last_query();



			foreach ($dataRecords as $record) {



				if ($record['ClientName'] != NULL) {



					$data[$i]['label'] = htmlspecialchars_decode($record['ClientName'] . " ");



					$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);



					$data[$i]['category'] = htmlspecialchars_decode("Client");



				} elseif ($record['PersonName'] != NULL) {



					$data[$i]['label'] = htmlspecialchars_decode($record['PersonName'] . " ");



					$data[$i]['Name'] = htmlspecialchars_decode($record['PersonName']);



					$data[$i]['category'] = htmlspecialchars_decode("People");



				} elseif ($record['VendorName'] != NULL) {



					$data[$i]['label'] = htmlspecialchars_decode($record['VendorName'] . " ");



					$data[$i]['Name'] = htmlspecialchars_decode($record['VendorName']);



					$data[$i]['category'] = htmlspecialchars_decode("Vendor");



				} elseif ($record['Name'] != NULL) {



					$data[$i]['label'] = htmlspecialchars_decode($record['Name'] . " ");



					$data[$i]['Name'] = htmlspecialchars_decode($record['Name'] . " ");



					$data[$i]['category'] = htmlspecialchars_decode("Micellaneous");







				} else {



					$data[$i]['Name'] = '';



				}















				$data[$i]['EntityID'] = htmlspecialchars_decode($record['EntityID']);



				$i++;



			}



			echo json_encode($data);











		}







	}







	/**



		   * Function Name -  expense_autocomplete()



		   * Function Description - autocomplete by expense account payment category table



	   */



	public function expense_autocomplete()
	{



		if ($this->input->get('entity_name') && $this->input->get('entity_name') != '') {



			$dataRecords = $this->PaymentModel->searchExpenseData($this->input->get('entity_name'), $this->input->get('paramType'));



			$i = 0;



			foreach ($dataRecords as $record) {



				if ($record['Category'] != NULL) {



					$data[$i]['label'] = htmlspecialchars_decode($record['Category'] . " ");



					$data[$i]['Name'] = htmlspecialchars_decode($record['Category']);



					$data[$i]['EntityID'] = htmlspecialchars_decode($record['ID']);



				}







				$i++;



			}



		} else {



			$dataRecords = $this->PaymentModel->searchExpenseData($this->input->get('entity_name'), $this->input->get('paramType'));



			$i = 0;



			foreach ($dataRecords as $record) {



				if ($record['Category'] != NULL) {



					$data[$i]['label'] = htmlspecialchars_decode($record['Category'] . " ");



					$data[$i]['Name'] = htmlspecialchars_decode($record['Category']);



					$data[$i]['EntityID'] = htmlspecialchars_decode($record['ID']);



				}







				$i++;



			}



		}



		echo json_encode($data);



	}







	/**



	   * Function Name -  accounts_autocomplete()



	   * Function Description - autocomplete for account account table



	   */



	public function accounts_autocomplete()
	{



		$dataRecords = $this->PaymentModel->searchExpenseData();



		$i = 0;



		foreach ($dataRecords as $record) {



			if ($record['Category'] != NULL) {



				$data[$i]['label'] = htmlspecialchars_decode($record['Category'] . " ");



				$data[$i]['Name'] = htmlspecialchars_decode($record['Category']);



				$data[$i]['EntityID'] = htmlspecialchars_decode($record['ID']);



			}







			$i++;



		}



		echo json_encode($data);



	}







	/**



	   * Function Name - save_account()



	   * Function Description  -  Save Account Form



	   */



	public function save_account()
	{



		$UserId = $this->session->userdata('user_id');



		$account_id = $this->input->post('accountID');



		$account_name = $this->input->post('account_name');



		$account_balance = $this->input->post('account_balance');



		$account_category = $this->input->post('account_category');



		$account_type = $this->input->post('account_type');



		$CompanyID = $this->session->userdata('CompanyID');







		//New account number section



		$accountStartNumber = $this->getStartAccountNumber($account_category); //internal method



		$LastLargestNumber = $this->PaymentModel->getLastBankAccount(TABLE_ACCOUNT, $account_type, $account_category, $CompanyID);



		if (!empty($accountStartNumber) && !empty($LastLargestNumber)) {

			$accountLastPart = explode(".", $LastLargestNumber);
			$totalZeroLength = 7;
			$accountLastPartInc = $accountLastPart[1] + 1;
			$totalLeadingZero = $totalZeroLength - strlen($accountLastPartInc);
			$accountLastPartInc = str_pad($accountLastPartInc, 6, "0", STR_PAD_LEFT);
			$accountNumber = $accountStartNumber . '.' . $accountLastPartInc;



		}



		//balance section



		if (!empty($account_balance)) {



			$account_balance = str_replace("$", '', trim($account_balance));



			$account_balance = str_replace(",", '', trim($account_balance));



		} else {



			$account_balance = '0.00';



		}







		//account save section



		$account_form_data = array();



		$account_form_data['Type'] = $account_type;



		$account_form_data['Category'] = $account_category;



		$account_form_data['CompanyID'] = $this->session->userdata('CompanyID');



		$account_form_data['Number'] = $accountNumber;



		if ($account_id != "" && $account_id != "0") {



			$this->UniversalModel->save(TABLE_ACCOUNT, $account_form_data, 'ID', $account_id);



		} else {



			$account_form_data['Name'] = $account_name;



			$account_form_data['CompanyID'] = $this->session->userdata('CompanyID');



			$account_form_data['CreatedBy'] = $UserId;



			$account_form_data['UpdatedBy'] = $UserId;



			$account_form_data['UpdatedAt'] = date($this->config->item('sitedatedbtimerev'));



			$account_form_data['Permanent'] = 'FALSE';



			$account_id = $this->UniversalModel->save(TABLE_ACCOUNT, $account_form_data);



			$query = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('ID' => $account_id));



			$account_number = $query[0]['Number'];



		}



		//debit and credit balance settings



		$debitAccount = $account_number;



		$creditAccount = '30001.000001';



		if ($account_type == 'Liability') {



			$debitAccount = '30001.000001';



			$creditAccount = $account_number;



		}







		/*account audit insertion*/



		$accountAuditData = array(



			'AccountID' => $account_id,



			'Balance' => $account_balance,



			'Type' => 'BeginBalance',



			'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('date'))),



			'CreatedAt' => date($this->config->item('sitedatedbtimerev')),



			'CreatedBy' => $UserId,



			'UpdatedAt' => date($this->config->item('sitedatedbtimerev')),



			'UpdatedBy' => $UserId,



		);



		$accountAuditId = $this->UniversalModel->save(TABLE_ACCOUNT_AUDIT, $accountAuditData);



		/*account audit insertion*/



		/* insert data in Entity Table updated on 20 Nov, 2017*/

		$entitydata = array(

			'CreatedAt' => date($this->config->item('sitedatedbtimerev')),

			'CreatedBy' => $UserId,

			'UpdatedAt' => date($this->config->item('sitedatedbtimerev')),

			'UpdatedBy' => '0'

		);



		$entity = $this->UniversalModel->save(TABLE_ENTITY, $entitydata);

		/* insert data in Entity Table updated on 20 Nov, 2017*/



		//payment save section



		$paymentDataInsert = array(



			'JobBaseEntityID' => NULL,



			'LocationID' => $this->session->userdata('CompanyID'),



			'Date' => $this->input->post('date') != '' ? date($this->config->item('sitedatedbrev'), strtotime($this->input->post('date'))) : date($this->config->item('sitedatedbrev')),



			'Amount' => $account_balance,



			'PaymentTypeID' => PAYMENT_TYPE_CASH,



			'EntityID' => $entity,



			'EntityType' => PAYMENT_ENTITY_TYPE_BEG,



			'Debit' => $debitAccount,



			'Credit' => $creditAccount,



			'CreatedBy' => $UserId,



			'UpdatedBy' => $UserId



		);



		$payment = $this->UniversalModel->save(TABLE_PAYMENT, $paymentDataInsert);



		$accountDetail = $this->UniversalModel->getRecord(TABLE_ACCOUNT, array('ID' => $account_id));



		print($accountDetail) ? $accountDetail->Number : '';



	}







	/**



	   * Function Name - getStartAccountNumber()



	   * Function Description  - This will get start number for that account name



	   */



	function getStartAccountNumber($accountCategory)
	{



		if ($accountStartNumber = $this->PaymentModel->getStartAccountNumber($accountCategory)) {



			return $accountStartNumber;



		}



	}







	/**



	   * Function Name - verifyCompanyAccount()



	   * Function Description  -  verify that name exist for current company



	   */



	function verifyCompanyAccount()
	{



		if ($this->UniversalModel->getRecords(TABLE_ACCOUNT, array('Name' => $this->input->post('accountName'), 'CompanyID' => $this->session->userdata('CompanyID')))) {



			echo "1";



		} else {



			echo "0";



		}
		die;



	}



	/**



	   * Function Name - delete_account()



	   * Function Description  -  Save Account Form



	   */



	public function delete_account()
	{







		$account_id = $this->input->post('account_id');



		$UserId = $this->session->userdata('user_id');



		$companyID = $this->session->userdata('CompanyID');



		if ($account_id != "") {







			$accountInfo = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('Number' => $account_id, 'CompanyID' => $companyID))[0];







			if ($accountInfo["Permanent"] == 'FALSE') {







				$PaymentData['DeletedAt'] = date($this->config->item('sitedatedbrev'));



				$PaymentData['DeletedBy'] = $UserId;



				$this->UniversalModel->save(TABLE_PAYMENT, $PaymentData, "Debit", $account_id);



				$this->UniversalModel->save(TABLE_PAYMENT, $PaymentData, "Credit", $account_id);



				$AccountData['DeletedAt'] = date($this->config->item('sitedatedbtimerev'));



				$AccountData['DeletedBy'] = $UserId;



				$this->UniversalModel->save(TABLE_ACCOUNT, $AccountData, 'Number', $account_id);



				//$this->db->delete(TABLE_ACCOUNT, array('ID' => $account_id));







				echo json_encode(array('status' => 'success'));



			} else {



				echo json_encode(array('status' => 'permanent'));



			}



			die();



		}



	}











	/**



	   * Function Name - account_info()



	   * Function Description  -  Account Information



	   */



	public function account_info()
	{



		$accountID = $this->input->post('account_id');



		$companyID = $this->session->userdata('CompanyID');



		$accountInfo = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('Number' => $accountID, 'CompanyID' => $companyID))[0];



		$accountBalance = $this->PaymentModel->getAccountBalance($companyID, $accountID, $accountInfo['Type']);



		$firstPaymentAccount = $this->PaymentModel->getFirstPaymentAccount($companyID, $accountID, $accountInfo['Type']);



		$accountInfoArray = array();



		$accountInfoArray['account_balance'] = $firstPaymentAccount->Amount;



		$accountInfoArray['account_name'] = $accountInfo['Name'];



		$accountInfoArray['account_number'] = $accountInfo['Number'];



		$accountInfoArray['accountID'] = $accountInfo['ID'];



		$accountInfoArray['accountIsPermanent'] = $accountInfo['Permanent'];



		$accountInfoArray['accountPaymentID'] = $firstPaymentAccount->ID;



		$accountInfoArray['Date'] = date('m/d/Y', strtotime($firstPaymentAccount->Date));



		print json_encode($accountInfoArray);



	}







	/**



	   * Function Name - editAccountSave()



	   * Function Description  -  Account Information update method



	   */



	public function editAccountSave()
	{



		if ($this->input->post()) {







			//update account table



			$pdata = $this->input->post();



			//print_r($pdata);die();urlaccountid



			$UserId = $this->session->userdata('user_id');



			$accountData = array();



			$AccountAuditData = array();



			$paymentData = array();



			$AccountAuditData['AccountID'] = $this->input->post('accountID');



			$AccountAuditData['Balance'] = str_replace('$', '', $this->input->post('account_balance'));

			$AccountAuditData['Balance'] = empty($AccountAuditData['Balance']) ? '0.00' : $AccountAuditData['Balance'];



			$AccountAuditData['Type'] = 'BeginBalance';



			$AccountAuditData['Date'] = $this->input->post('date') != '' ? date($this->config->item('sitedatedbrev'), strtotime($this->input->post('date'))) : date($this->config->item('sitedatedbrev'));



			$AccountAuditData['CreatedAt'] = date($this->config->item('sitedatedbtimerev'));



			$AccountAuditData['CreatedBy'] = $UserId;



			$AccountAuditData['UpdatedAt'] = date($this->config->item('sitedatedbtimerev'));



			$AccountAuditData['UpdatedBy'] = $UserId;



			//$getAccountDate=$this->db->get_where(TABLE_ACCOUNT,array('ID'=>$AccountAuditData['AccountID']));



			//$AccountDate=$getAccountDate->row()->CreatedAt;



			//print_r($AccountDate); print_r($AccountAuditData); die();



			//$AccountAuditData['Date']=date('m-d-Y', strtotime($AccountDate));







			$this->UniversalModel->save(TABLE_ACCOUNT_AUDIT, $AccountAuditData, '', '');







			$accountInfo = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('ID' => $this->input->post('accountID')))[0];







			//pr($accountInfo);







			if ($accountInfo["Permanent"] == 'FALSE') {



				$accountData['Name'] = $this->input->post('account_name');







				$this->UniversalModel->save(TABLE_ACCOUNT, $accountData, "ID", $this->input->post('accountID'));



			}







			$paymentInfoEntity = $this->UniversalModel->getRecords(TABLE_PAYMENT, array('ID' => $this->input->post('accountPaymentID')))[0];

			if (!empty($paymentInfoEntity) && $paymentInfoEntity['EntityID'] == '1') {

				/* insert data in Entity Table */

				$entitydata = array(

					'CreatedAt' => date($this->config->item('sitedatedbtimerev')),

					'CreatedBy' => $UserId,

					'UpdatedAt' => date($this->config->item('sitedatedbtimerev')),

					'UpdatedBy' => '0'

				);

				$entity = $this->UniversalModel->save(TABLE_ENTITY, $entitydata);

				$paymentData['EntityID'] = $entity;

			}











			$paymentData['Amount'] = str_replace("$", '', $this->input->post('account_balance'));

			$paymentData['Amount'] = empty($paymentData['Amount']) ? '0.00' : $paymentData['Amount'];



			$paymentData['Date'] = $this->input->post('date') != '' ? date($this->config->item('sitedatedbrev'), strtotime($this->input->post('date'))) : date($this->config->item('sitedatedbrev'));



			$paymentData['CreatedAt'] = date($this->config->item('sitedatedbtimerev'));



			$paymentData['CreatedBy'] = $UserId;



			$paymentData['UpdatedAt'] = date($this->config->item('sitedatedbtimerev'));



			$paymentData['UpdatedBy'] = $UserId;







			$this->UniversalModel->save(TABLE_PAYMENT, $paymentData, "ID", $this->input->post('accountPaymentID'));



			echo "success";







		}



	}











	/**



	   * Function Name - authpayment()



	   * Function Description  -  Account Information update method for authentication



	   */



	public function authpayment()
	{



		$paystatus = $this->input->get('action');



		if ($paystatus == 'open') {



			$accountInfo1 = $this->UniversalModel->getRecords(TABLE_PAYMENT, array('OpenSplitCheck' => $paystatus, 'LocationID' => $this->session->userdata('CompanyID')));



			$accountInfo2 = $this->UniversalModel->getRecords(TABLE_PAYMENT, array('OpenSplitCheck' => 'no', 'LocationID' => $this->session->userdata('CompanyID')));







			if (count($accountInfo1) > 0 || count($accountInfo2) > 0) {



				echo 'Cannot make another unauthenticate payment due to you have already one';



				die();



			}







		}







		$paymentData['OpenSplitCheck'] = $paystatus;



		$this->UniversalModel->save(TABLE_PAYMENT, $paymentData, "ID", $this->input->get('payid'));



		echo 'changed';



		//redirect("payments/index?AccountID=".$this->input->get('accountid'));



	}











	/**



	   * Function Name - authpayment_split()



	   * Function Description  -  Account Information update method for authentication



	   */



	public function authpayment_split()
	{



		$paystatus = $this->input->get('action');











		$paymentData['OpenSplitCheck'] = $paystatus;



		$this->UniversalModel->save(TABLE_PAYMENT_SPLIT, $paymentData, "ID", $this->input->get('payid'));







		$undepositRecords = $this->UniversalModel->getRecords(TABLE_PAYMENT_SPLIT, array('ID' => $this->input->get('payid')))[0];



		$undepositRecords['status'] = 'changed';











		if ($undepositRecords) {
			echo json_encode($undepositRecords);
		}
		die;







		//redirect("payments/index?AccountID=".$this->input->get('accountid'));



	}







	/**



	   * Function Name - authpayment_split_parent()



	   * Function Description  -  Account Information update method for authentication



	   */



	public function authpayment_split_parent()
	{























		$paystatus = $this->input->get('action');



		$this->db->query("INSERT INTO " . TABLE_PAYMENT . " (`LocationID`, `ParentID`, `JobBaseEntityID`, `Job#`, `Date`, `Amount`, `CheckNum`, `Note`, `EntityID`, `EntityType`, `TransactionType`, `CreatedAt`, `CreatedBy`, `UpdatedAt`, `UpdatedBy`, `DeletedAt`, `DeletedBy`, `PaymentTypeID`, `Credit`, `Debit`, `InvoiceID`, `OpenSplitCheck`, `SplitCheckParentID`)



SELECT `LocationID`, `ParentID`, `JobBaseEntityID`, `Job#`, `Date`, `Amount`, '" . $this->input->get('checknum') . "', `Note`, `EntityID`, `EntityType`, `TransactionType`, `CreatedAt`, `CreatedBy`, `UpdatedAt`, `UpdatedBy`, `DeletedAt`, `DeletedBy`, `PaymentTypeID`, `Credit`, `Debit`, `InvoiceID`, `OpenSplitCheck`, `SplitCheckParentID` FROM " . TABLE_PAYMENT_SPLIT . "



WHERE LocationID='" . $this->session->userdata('CompanyID') . "'", false);











		//$paymentData['OpenSplitCheck']=$paystatus;



		//$this->UniversalModel->save(TABLE_PAYMENT_SPLIT,$paymentData,"ID",$this->input->get('payid'));



		echo 'changed';



		//redirect("payments/index?AccountID=".$this->input->get('accountid'));



	}



	/**



	   * Function Name - fund_trasfer()



	   * Function Description  -  Save Fund Transfer



	   */







	public function fund_transfer()
	{



		$balance_account = str_replace("$", '', trim($this->input->post('balance_account')));



		$balance_account = str_replace(",", '', trim($balance_account));



		$from_account = $this->input->post('from_account');



		$to_account = $this->input->post('to_account');



		$this->payment_entry($balance_account, $from_account, $to_account);



		echo '1';



	}







	/**



	   * Function Name - payment_entry()



	   * Function Description  -  Payment Entry



	   */



	public function payment_entry($account_balance = '0.00', $from_account = '00000.000000', $to_account = '00000.000000')
	{



		$UserId = $this->session->userdata('user_id');



		if ($from_account != "" && $to_account != '') {



			$paymentEntryDate = array(



				'JobBaseEntityID' => NULL,



				'LocationID' => $this->session->userdata('CompanyID'),



				'Date' => date($this->config->item('sitedatedbrev')),



				'Amount' => $account_balance,



				'PaymentTypeID' => PAYMENT_TYPE_CASH,



				'EntityID' => PAYMENT_ENTITY_ID_ACCOUNT,



				'EntityType' => 'OTHER',



				'Debit' => $to_account,



				'Credit' => $from_account,



				'CreatedBy' => $UserId,



				'UpdatedBy' => $UserId



			);



			$this->UniversalModel->save(TABLE_PAYMENT, $paymentEntryDate);



		}



	}







	/**



	   * Function Name -  transfer_payment_account()



	   * Function Description - Transfer Payment Between Account 



	   */



	public function transfer_payment_account()
	{







		$UserId = $this->session->userdata('user_id');



		if ($this->input->post('recordIds') && $this->input->post('trasfer_payment_account_id')) {



			foreach ($this->input->post('recordIds') as $key => $value) {



				$paymentID = $value;



				if ($paymentID != "") {



					$PaymentData['AccountID'] = $this->input->post('trasfer_payment_account_id');



					$this->UniversalModel->save(TABLE_PAYMENT, $PaymentData, "ID", $paymentID);



				}







			}



			echo '1';







		}







		//$PaymentData['DeletedAt']= date("m-d-Y H:i:s");



		//$PaymentData['DeletedBy']= $UserId;				



		//$this->session->set_flashdata('message','Payment deleted successfully');



	}







	/**



	   * Function Name -  depositSelectedPayment()



	   * Function Description - deposit selected payments 



	   */



	public function depositSelectedPayment()
	{



		if ($this->input->post('recordIds')) {







			foreach ($this->input->post('recordIds') as $key => $value) {



				$paymentID = $value;



				if ($paymentID != "") {



					$PaymentData['Status'] = 'deposit-pending';



					$this->UniversalModel->save(TABLE_PAYMENT, $PaymentData, "ID", $paymentID);



				}







			}



			echo '1';
			die;



		}



	}







	/**



	   * Function Name -  payoutSelectedPayment()



	   * Function Description - payout selected payments 



	   */



	public function payoutSelectedPayment()
	{



		if ($this->input->post('recordIds')) {







			foreach ($this->input->post('recordIds') as $key => $value) {



				$paymentID = $value;



				if ($paymentID != "") {



					$PaymentData['Status'] = 'payout-pending';



					$this->UniversalModel->save(TABLE_PAYMENT, $PaymentData, "ID", $paymentID);



				}







			}



			echo '1';
			die;



		}



	}















	/**



	   * Function Name -  depositSelectedPayment()



	   * Function Description - deposit selected payments 



	   */



	function undepositPaymentSubmission()
	{


		//pr($_POST);die();

		if ($this->input->post('ParentID')) {

			$depositParentID = $this->input->post('ParentID');

		} else {

			$depositParentID = $this->blankDeposit();

		}

		$paymentSubmitTypeMake = 'deposit_cash';

		/* if($this->input->post('depositSlipLessCash')!='$0.00'){

				 $this->save_payment_cash($depositParentID, $this->input->post('depositSlipCash') - $this->input->post('depositSlipLessCash'), $paymentSubmitTypeMake);

				 }else{

				 $this->save_payment_cash($depositParentID, $this->input->post('depositSlipCash'), $paymentSubmitTypeMake);
				 }*/

		$this->save_payment_cash($depositParentID, $this->input->post('depositSlipCash'), $paymentSubmitTypeMake);
		$paymentSubmitTypeMake = 'get_cash';
		$this->save_payment_cash($depositParentID, $this->input->post('depositSlipLessCash'), $paymentSubmitTypeMake);


		$UndepositedAccountName = $this->PaymentModel->getAccountInfoWithNameCat('Undeposited Funds', 'Name');


		$paymentTotalAmount = str_replace("$", "", str_replace(",", "", $this->input->post('amount')));

		$paymentTotalAmount = $paymentTotalAmount - $this->input->post('depositSlipCash');



		$paymentEntryMain = array(

			'ParentID' => $depositParentID,

			'EntityType' => 'DEP',

			'Debit' => $this->input->post('account_id'),

			'Credit' => $UndepositedAccountName,

			'Amount' => str_replace("$", "", str_replace(",", "", $this->input->post('amount'))),

		);

		$this->PaymentModel->UpdatePaymentBlank(TABLE_PAYMENT, $paymentEntryMain, NULL, $depositParentID);

		//pr($_POST);

		$_POST['paymentSubmitType'] = 'Deposit';

		$accountType = $this->checkTypeAccount($this->input->post('account_id'));  //call internal method

		$setPaymentIDs = $this->input->post('hiddenPaymentIds');




		if ($setPaymentIDs) {

			$commasetPaymentIDs = implode("','", $setPaymentIDs);

			$UserId = $this->session->userdata('user_id');
			$_POST['account_payment_id'] = $this->input->post('account_id');


			$paymentEntryData = array(

				'JobBaseEntityID' => NULL,

				'ParentID' => $depositParentID,

				'LocationID' => $this->session->userdata('CompanyID'),

				'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date_edit'))),

				//'Amount'=>	str_replace(",","",$this->input->post('amount')),

				'Amount' => str_replace("$", "", str_replace(",", "", $this->input->post('amount'))),

				'PaymentTypeID' => 5,

				'EntityType' => 'DEP',

				'CreatedBy' => $UserId,

				'UpdatedBy' => $UserId

			);



			// pr($_POST);



			/* echo $this->input->post('payment_date_edit');

					 pr($paymentEntryDate);die; */

			//get undeposit account name

			$getUndepositedAccountName = $this->db->get_where(TABLE_ACCOUNT, array('Name' => 'Undeposited Funds', 'CompanyID' => $this->session->userdata('CompanyID')));

			$UndepositedAccountName = $getUndepositedAccountName->row()->Number;

			if ($insertedId = $this->PaymentModel->savePayment(TABLE_PAYMENT, $paymentEntryData, 'ID', $depositParentID)) {

				$PaymentDatas['ParentID'] = $depositParentID;

				$depositUpdatePaymentQuery = "UPDATE `payment` SET `ParentID` = " . $depositParentID . " WHERE `ParentID` IS NULL AND `Debit` =  '" . $UndepositedAccountName . "' AND `DeletedBy` IS NULL AND `LocationID`='" . $this->session->userdata('CompanyID') . "'";

				if ($setPaymentIDs) {
					$depositUpdatePaymentQuery .= " AND ID IN(" . $setPaymentIDs . ")";
				}



				$this->db->query($depositUpdatePaymentQuery);



				echo $this->db->last_query();
				die;



			}



		}



	}







	//blank deposit method



	function blankDeposit()
	{



		$UserId = $this->session->userdata('user_id');



		$paymentEntryDate = array(



			'LocationID' => $this->session->userdata('CompanyID'),



			'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date_edit'))),



			'CreatedBy' => $UserId,



			'UpdatedBy' => $UserId



		);



		$depositParentID = $this->PaymentModel->savePaymentBlank(TABLE_PAYMENT, $paymentEntryDate);



		return $depositParentID;



	}







	/**



	   * Function Name -  save_payment_cash()



	   * Function Description - This method is for deposit cash and get cash back



	   */



	function save_payment_cash($depositParentID = '', $amount = '', $depositType = '')
	{



		if ($this->input->post()) {
			$UserId = $this->session->userdata('user_id');
			$paymentEntryDate = array(

				'JobBaseEntityID' => NULL,

				'ParentID' => $depositParentID,

				'LocationID' => $this->session->userdata('CompanyID'),

				'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date_edit'))),

				'Amount' => str_replace("$", "", str_replace(",", "", $amount)),

				'PaymentTypeID' => 5,

				'CreatedBy' => $UserId,

				'UpdatedBy' => $UserId
			);



			$_POST['paymentSubmitType'] = $depositType;

			$this->PaymentModel->savePayment(TABLE_PAYMENT, $paymentEntryDate);

		}
	}







	/**



	   * Function Name -  checkTypeAccount()



	   * Function Description - This method is check type of account is assets or liabilities



	   */



	function checkTypeAccount($id = '')
	{



		$result = $this->PaymentModel->getAccountInfo($id);



		return $result['Type'];



	}







	/**



	   * Function Name -  depositSelectedPayment()



	   * Function Description - deposit selected payments 



	   */



	function payoutPaymentSubmission()
	{



		if ($this->input->post()) {



			$UserId = $this->session->userdata('user_id');



			$paymentEntryDate = array(



				'JobBaseEntityID' => NULL,



				'LocationID' => $this->session->userdata('CompanyID'),



				'Date' => date($this->config->item('sitedatedbrev')),



				'Amount' => str_replace(",", "", $this->input->post('amount')),



				'PaymentTypeID' => 5,



				'EntityID' => Null,



				'EntityType' => 'PAY',



				'Credit' => $this->input->post('credit'),



				'Debit' => $this->input->post('debit'),



				'CreatedBy' => $UserId,



				'UpdatedBy' => $UserId,



			);



			if ($insertedId = $this->PaymentModel->savePayment(TABLE_PAYMENT, $paymentEntryDate)) {



				$PaymentDatas['parentID'] = $insertedId;



				$this->UniversalModel->save(TABLE_PAYMENT, $PaymentDatas, 'ID', $insertedId);



				echo "1";
				die;







			}



		}



	}







	/**



	   * Function Name -  deleteMakeDepositPayment()



	   * Function Description - delete softly make deposit payment



	   */



	function deleteMakeDepositPayment($id = '')
	{



		if (!empty($id)) {



			$PaymentDatas['Status'] = NULL;



			$this->UniversalModel->save(TABLE_PAYMENT, $PaymentDatas, 'ID', $id);



			echo "1";
			die;



		}



	}







	/**



	   * Function Name -  depositPaymentEdit()



	   * Function Description - deposited payment Edit method



	   */



	function depositPaymentEdit()
	{







		//print_r($this->input->post());die();



		$paydata = $this->input->post();







		/* if(str_replace(array('$',','),array('',''),trim($paydata["depositSlipCash"]))==0){



		   echo 'Cash value is not correct';



		   die();



		   }



			



		   if(str_replace(array('$',','),array('',''),trim($paydata["depositSlipLessCash"]))==0){



		   echo 'Less Cash value is not correct';



		   die();



		   }  */











		if ($this->input->post()) {



			$UserId = $this->session->userdata('user_id');



			$_POST['account_payment_id'] = $this->input->post('account_id');



			$newPaymentIds = rtrim($this->input->post('newPaymentIds'), ",");



			$commaNewPaymentIds = implode("','", $newPaymentIds);



			list($month, $day, $year) = explode('/', $this->input->post('payment_date_edit'));



			$paymentEntryData = array(



				'Date' => date($this->config->item('sitedatedbrev'), mktime(0, 0, 0, $month, $day, $year)),



				'Amount' => str_replace("$", "", str_replace(",", "", $this->input->post('amount'))),



				'UpdatedBy' => $UserId,



				'UpdatedAt' => date($this->config->item('sitedatedbtimerev'))



			);



			$paymentCashData = array(



				'Date' => date($this->config->item('sitedatedbrev')),



				'Amount' => str_replace("$", "", str_replace(",", "", $this->input->post('depositSlipCash'))),



				'UpdatedBy' => $UserId,



				'UpdatedAt' => date($this->config->item('sitedatedbtimerev'))



			);



			$paymentLessData = array(



				'Date' => date($this->config->item('sitedatedbrev')),



				'Amount' => str_replace("$", "", str_replace(",", "", $this->input->post('depositSlipLessCash'))),



				'UpdatedBy' => $UserId,



				'UpdatedAt' => date($this->config->item('sitedatedbtimerev'))



			);







			if ($this->PaymentModel->savePayment(TABLE_PAYMENT, $paymentEntryData, 'ID', $this->input->post('id'))) {







				if ($this->input->post('depositCashId') != 'undefined' && $this->input->post('depositSlipCash') != 'undefined') {



					$this->UniversalModel->save(TABLE_PAYMENT, $paymentCashData, 'ID', $this->input->post('depositCashId'));



				}



				if ($this->input->post('LessCashId') != 'undefined' && $this->input->post('depositSlipLessCash') != 'undefined') {



					$this->UniversalModel->save(TABLE_PAYMENT, $paymentLessData, 'ID', $this->input->post('LessCashId'));



				}



				$this->db->query("UPDATE `payment` set ParentID=Null WHERE ParentID='" . $this->input->post('id') . "' AND EntityType='CLT'");



				$this->db->query("UPDATE `payment` set ParentID='" . $this->input->post('id') . "' WHERE ID IN(" . $newPaymentIds . ")");











				//echo $this->db->last_query();die;







			}



			echo "success";



		}



	}







	/**



	   * Function Name -  pastDepositListing()



	   * Function Description - get past deposit listing



	   */



	function pastDepositListing()
	{



		$records = $this->data['getRecordsDeposited'] = $this->PaymentModel->getPaymentsDeposited('', '', '', $_GET, $this->input->get('AccountID'));


		foreach ($records as $index => $record) {
			$records[$index]['Date'] = date('m/d/Y', strtotime($record['Date']));
			$childPayments = $this->getChildPayments($record['PaymentID'], '');
			$records[$index]['child'] = $childPayments;
			//$record['PaymentID'];//$depositPayments;
		}

		if ($records) {
			echo json_encode($records);
			die;
		}

		$this->load->viewblank('payments/past_deposit_listing', $this->data);



	}







	/**



	   * Function Name -  getChildPayments()



	   * Function Description - get child payment for main deposited id



	   */


	function getChildPayments($depositedId, $type = 'json')
	{

		$childPayments = array();

		$data['payment_id'] = $depositedId;

		$data['ParentID'] = $depositedId;

		$childPayments = $this->PaymentModel->getPayments('', '', '', $data, '');

		if ($childPayments && $type == '') {
			return $childPayments;
		} else {

			echo json_encode($childPayments);
			die;

		}



	}















	/**



	   * Function Name -  deleteDepositedPayment()



	   * Function Description - This method is used for deleted deposited payment,



								and set child payment ParentID to blank



	   */



	function deleteDepositedPayment()
	{



		$data = array(



			'ParentID' => NULL



		);



		/* if($this->input->post()){



				  $this->db->where_in('EntityType',array('DEP','OTHER'));



				  $this->db->delete(TABLE_PAYMENT, array('ParentID'=>$this->input->post('paymentId'),'JobBaseEntityID'=>null,'LocationID'=>$this->session->userdata('CompanyID')));



				  $this->UniversalModel->save(TABLE_PAYMENT,$data,'ParentID',$this->input->post('paymentId'));



				  $this->db->delete(TABLE_PAYMENT, array('ID' => $this->input->post('paymentId')));



				  echo "deleted";die;



			  } */











		if ($this->input->post()) {



			$this->db->where_in('EntityType', array('DEP', 'OTHER'));



			$this->db->delete(TABLE_PAYMENT, array('ParentID' => $this->input->post('paymentId'), 'JobBaseEntityID' => null, 'LocationID' => $this->session->userdata('CompanyID')));



			$this->UniversalModel->save(TABLE_PAYMENT, $data, 'ParentID', $this->input->post('paymentId'));



			$this->db->delete(TABLE_PAYMENT, array('ID' => $this->input->post('paymentId')));



			echo "deleted";
			die;



		}











	}







	/**



	   * Function Name -  deleteMakeDepositPayment()



	   * Function Description - delete softly make deposit payment



	   */



	function getAccountPayments($AccountID = '')
	{


		$getdata = $this->input->get();

		$fieldnum = $getdata["order"][0]["column"];

		$fielddir = $getdata["order"][0]["dir"];

		$allfields = array('0' => '', '1' => 'payment.Date', '2' => 'paymentCategory', '3' => ' PeopleName , VendorName, ClientName, miscellaneousName ', '4' => 'CheckNum', '5' => 'JobNumber', '6' => 'JobClientName', '7' => 'Amount', '8' => '', '9' => '');


		if (isset($allfields[$fieldnum]) && $allfields[$fieldnum] != '' && isset($fielddir) && $fielddir != '') {

			$orderarr = array($allfields[$fieldnum], $fielddir);

		} else {

			$orderarr = array('payment.Date', 'desc');

		}

		$totalPaymentRecords = $this->PaymentModel->getPayments($this->input->get('start'), $this->input->get('length'), $orderarr, $_GET, $AccountID);

		$totalRecords = $this->PaymentModel->getPayments('', '', '', $_GET, $AccountID);

		$totalBalanceAmount = 0;

		if (isset($totalPaymentRecords) && count($totalPaymentRecords) > 0 && is_array($totalPaymentRecords)) {

			$currentPaymentRecords = $this->PaymentModel->getPayments($_GET['start'], count($totalRecords), $orderarr, $_GET, $AccountID);

			$currentBalanceAmount = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);

		}

		$paymentRecords = $totalPaymentRecords;

		$paymentRecord = array();

		$BalanceAmount = $currentBalanceAmount;

		$TotalAccountBalance = 0.00;

		$payments = array();

		$thisInst = $this;

		$actions = $this->load->viewMultiple("payments/actions-link", null, true);

		$checkbox = $this->load->viewMultiple("payments/checkbox", array(), true);

		$authlink1 = $this->load->viewMultiple("payments/actions-authentication", array(), true);

		$i = 1;

		$nxtar = 0;

		foreach ($paymentRecords as $payment) {

			$authlink = $authlink1;

			if ($this->input->get('ptype') == 'entity') {

				$splitcheck = array();

			} else {

				$splitcheck = (array) $this->PaymentModel->getPaymentByCheckNum($payment['CheckNum'], '', 1, 0, 1, $AccountID);

			}


			$paymenttyped = ROLE_MISCELLANEOUS;

			switch ($payment["EntityType"]) {

				case PAYMENT_ENTITY_TYPE_CLIENT:

					$paymenttyped = ROLE_CLIENT;

					break;

				case PAYMENT_ENTITY_TYPE_SALESPERSON:

					$paymenttyped = COMPANY_ROLE_SALEPERSON;

					break;

				case PAYMENT_ENTITY_TYPE_SAL:

					$paymenttyped = COMPANY_ROLE_SALEPERSON;

					break;

				case PAYMENT_ENTITY_TYPE_MANAGER:

					$paymenttyped = COMPANY_ROLE_MANAGER;

					break;

				case PAYMENT_ENTITY_TYPE_MAN:

					$paymenttyped = COMPANY_ROLE_MANAGER;

					break;

				case PAYMENT_ENTITY_TYPE_SUBCONTRACTOR:

					$paymenttyped = COMPANY_ROLE_SUBCONTRACTOR;

					break;

				case PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR:

					$paymenttyped = COMPANY_ROLE_INSURANCEADJUSTER;

					break;

				case PAYMENT_ENTITY_TYPE_MISCELLAENOUS:

					$paymenttyped = ROLE_MISCELLANEOUS;

					break;

				case PAYMENT_ENTITY_TYPE_VENDOR:

					$paymenttyped = ROLE_VENDOR;

					break;


			}

			if (empty($splitcheck[0])) {

				$authlink = '';

			}


			if ($payment['PeopleName'] != null) {

				$FromNameLink = site_url('people/view') . "/" . $payment['PersonID'];

				$FromName = $payment['PeopleName'];

			} elseif ($payment['VendorName'] != null) {

				$FromNameLink = site_url('vendor/view') . "/" . $payment['VendorID'];

				$FromName = $payment['VendorName'];

			} elseif ($payment['ClientName'] != null) {

				$FromNameLink = site_url('client/view') . "/" . $payment['ClientID'];

				$FromName = $payment['ClientName'];

			} elseif ($payment['miscellaneousName'] != null) {

				$FromNameLink = '';

				$FromName = $payment['miscellaneousName'];

			} else {

				$FromNameLink = '';

				$FromName = '';

			}

			$entityType = ($payment['EntityType'] == 'DEP' || $payment['ParentID'] != '') ? 'Deposit' : (($FromName) ? $FromName : '');

			$jobId = ($payment['JobBaseID'] != "" && $payment['JobBaseID'] != NULL) ? $payment['JobPreset'] . "-" . $payment['JobNumber'] : '';

			$delHref = $editHref = $viewLink = 'javascript:void(0)';

			$display = 'none';

			$opacity = "0";

			$checkId = "Checkbox-" . $payment['PaymentID'];

			$miscvar = 'Misc';

			if ($payment['EntityType'] == PAYMENT_ENTITY_TYPE_PAY_BAL) {

				$miscmiscl = 'paybalance';


			} else {

				$miscmiscl = 'miscellaneousPayment';

			}


			$dataAttribute = "data-target='#ajax_payment_form' data-toggle='modal'";

			$editOnclick = 'onclick="editClientPayment(\'' . site_url('Jobpayment/edit/' . $payment['PaymentID'] . '?from=viewjob&param=' . $paymenttyped) . '\',\'' . $miscvar . '\',\'' . $miscmiscl . '\', \'' . $payment['PaymentID'] . '\',this)"';


			$peopleName = ($payment['EntityType'] == 'DEP' || $payment['ParentID'] != '') ? 'Deposit' : (($FromName) ? $FromName : '');

			$dataAttributes = 'data-target="#ajax_payment_form" data-toggle="modal"';

			$companyID = $this->session->userdata('CompanyID');

			$accountInfo = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('Number' => $AccountID, 'CompanyID' => $companyID))[0];

			$firstPaymentAccount = $this->PaymentModel->getFirstPaymentAccount($companyID, $AccountID, $accountInfo['Type']);

			$deleteLink = '';

			$delonclick = "onclick='return alert(`Please click on the edit account button to delete the account.`)'";

			$ptype = '';

			if ($payment['ExpenseParentID'] != '') {

				$ptype = 'split_check';

			}



			if ($payment['ParentID'] != '') {

				$ptype = 'deposit';

			}

			if ($payment['ExpenseParentID'] != '' && $payment['ParentID'] != '') {

				$ptype = 'split_deposit';

			}



			if ($firstPaymentAccount->ID !== $payment['PaymentID']) {

				$deleteLink = base_url() . "payments/delete/" . $payment['PaymentID'];

				$delonclick = "onclick='return deletePayment(`" . $deleteLink . "`,`" . $payment['PaymentID'] . "` ,`" . $payment['Amount'] . "`,`" . $ptype . "`)'";

			}

			$CheckimgLink = '';

			if ($payment['JobBaseID'] != "" && $payment['JobBaseID'] != null) {

				$viewLink = base_url() . "view-job/" . $payment['JobBaseID'];

				$display = 'blank';

				$opacity = "1";

			} elseif ($payment['EntityType'] == PAYMENT_ENTITY_EXPTOTAL) {

				$CheckimgLink = '<img alt="" src="' . SITE_THEME . 'default/assets/images/checkbook-icon.jpg" height="25px">';


			}

			if ($peopleName == 'Deposit') {

				if ($payment['EntityType'] == 'DEP' || $payment['ParentID'] != '') {

					$ParentPaymentID = $payment['ParentID'];

					if ($payment['EntityType'] == 'DEP') {
						$ParentPaymentID = $payment['PaymentID'];
					}

					$editOnclick = "";

					$editHref = base_url() . "payments/index?AccountID=10004.000001&deposit=1&pid=" . $ParentPaymentID;

					$delHref = 'javascript:void(0)';

					$dataAttributes = "";

				}



			}

			//print_r($splitcheck);


			$parentstatus = 'Authenticate';

			if (!empty($splitcheck)) {

				foreach ($splitcheck as $checkstatus) {

					if ($checkstatus['OpenSplitCheck'] == 'open' || $checkstatus['OpenSplitCheck'] == 'no') {

						$parentstatus = 'Open';

					}

				}
			}

			if ($payment['OpenSplitCheck'] == 'close') {

				$authtext = '&nbsp;&nbsp;Close&nbsp;&nbsp;&nbsp;';

				$classname = 'btn GreenAuthBtn smallbtn btn-action';

				$authHref = base_url() . "payments/authpayment?payid=" . $payment['PaymentID'] . "&action=open&accountid=" . $AccountID;

				$authonlick = "onclick='return AuthenticatePayment(`" . $authHref . "`)'";

			} else {

				$authtext = 'Unauthenticate';

				$classname = 'btn yellowbtn smallbtn btn-action';

				$authHref = base_url() . "payments/authpayment?payid=" . $payment['PaymentID'] . "&action=close&accountid=" . $AccountID;

				$authonlick = "onclick='return AuthenticatePayment(`" . $authHref . "`)'";

			}

			if ($parentstatus == 'Open') {



				$authtext = 'Open';



				$classname = 'btn blackAuthBtn smallbtn btn-action';



				$authHref = base_url() . "payments/authpayment?payid=" . $payment['PaymentID'] . "&action=close&accountid=" . $AccountID;



				$authonlick = "";







			}







			$authHref = 'javascript:void(0)';



			$checkquenumdata = $payment['CheckNum'];







			if ($payment['payTypeName'] != PAYMENT_TYPE_CHECK_NAME) {



				$checkquenumdata = $payment['payTypeName'];



			}







			if ($fieldnum != 1 && $fieldnum != 0) {



				$BalanceAmount = '';



			} else {



				//$BalanceAmount = number_format($BalanceAmount,2);



				$BalanceAmount = $BalanceAmount;



			}







			if ($this->input->get('ASpage_name') != '') {



				$BalanceAmount = '';



			}



			$payments[$nxtar] = array(



				str_replace(array("{value}", "{checkId}"), array($payment['PaymentID'], $checkId), $checkbox),



				mdate($this->config->item('dateFormatString'), strtotime($payment['Date'])),



				$payment['paymentCategory'], //.'-'.$payment['AccountName'],//$payment['AccountName'],//$payment['paymentAccountName']



				$entityType,



				$checkquenumdata,



				$jobId,



				$payment['JobClientName'],



				"$" . number_format($payment['Amount'], 2),



				number_format($BalanceAmount, 2),







				str_replace(array("{authHref}", "{authtext}", "{classname}", "{authonclick}"), array($authHref, $authtext, $classname, $authonlick), $authlink),



				($CheckimgLink) .



				str_replace(array("{ref}", "{onclick}", "{display}", "{opacity}", "{editOnclick}", "{editHref}", "{data-id}", "{data-attributes}", "{delOnclick}", "{delHref}"), array($viewLink, "alert('hi')", $display, $opacity, $editOnclick, $editHref, $payment['PaymentID'], $dataAttributes, $delonclick, $delHref), $actions),







				'jobid' => $payment['JobBaseID'],



				'jc_payment_id' => $payment['PaymentID'],



			);



			$payments[$nxtar]['splt'] = '';



			if (!empty($splitcheck)) {



				$payments[$nxtar]['splt'] = $splitcheck;



			}



			if ($fieldnum == 1 || $fieldnum == 0) {



				$BalanceAmount = $BalanceAmount - $payment['Amount'];



			}







			$i++;



			$nxtar++;



		}



		$output['data'] = $payments;
		$output['recordsTotal'] = count($totalRecords);
		$output['recordsFiltered'] = count($totalRecords);
		$output['draw'] = $_GET['draw'];
		$output['start'] = $_GET['start'];
		$output['length'] = $_GET['length'];

		echo json_encode($output);
		die;



	}











	/**



	   * Function Name -  getAccountSplitPayments()



	   * Function Description - Get getAccount Split Payments



	   */



	function getAccountSplitPayments()
	{



		//pr($_POST);



		//pr($_GET);







		$AccountID = '';



		$totalPaymentRecords = $this->PaymentModel->getSplitPayments($this->input->get('start'), $this->input->get('length'), array('payment.Date', 'desc'), $_GET, 'parent');







		$totalRecords = $this->PaymentModel->getSplitPayments('', '', '', $_GET, 'parent');



		//echo count($totalRecords);die;



		$totalBalanceAmount = 0;



		if (isset($totalPaymentRecords) && count($totalPaymentRecords) > 0 && is_array($totalPaymentRecords)) {







			$currentPaymentRecords = $this->PaymentModel->getSplitPayments($_GET['start'], count($totalRecords), array('payment.Date', 'desc'), $_GET, 'parent');



			//print_r($currentPaymentRecords);



			$currentBalanceAmount = $this->PaymentModel->getPaymentAmount($currentPaymentRecords);











		}



















		$paymentRecords = $totalPaymentRecords;



		if (!empty($paymentRecords)) {



			$paymentRecord = array();



			$BalanceAmount = $currentBalanceAmount;



			$TotalAccountBalance = 0.00;



			$payments = array();



			$thisInst = $this;



			$actions = $this->load->viewMultiple("payments/actions-link", null, true);



			$checkbox = $this->load->viewMultiple("payments/checkbox", array(), true);







			$authlink1 = $this->load->viewMultiple("payments/actions-authentication", array(), true);







			$i = 1;



			$nxtar = 0;



			foreach ($paymentRecords as $payment) {



				$authlink = $authlink1;



				///$splitcheck = (array)$this->PaymentModel->getSplitPayments($payment['CheckNum'],'',1,0,1,'child');



				$splitcheck = (array) $this->PaymentModel->getSplitPayments('', '', '', $_GET, 'child');



				//echo $payment['CheckNum'];print_r($splitcheck);



				if (empty($splitcheck[0])) {



					$authlink = '';



				}







				if ($payment['PeopleName'] != null) {



					$FromNameLink = site_url('people/view') . "/" . $payment['PersonID'];



					$FromName = $payment['PeopleName'];



				} elseif ($payment['VendorName'] != null) {



					$FromNameLink = site_url('vendor/view') . "/" . $payment['VendorID'];



					$FromName = $payment['VendorName'];



				} elseif ($payment['ClientName'] != null) {



					$FromNameLink = site_url('client/view') . "/" . $payment['ClientID'];



					$FromName = $payment['ClientName'];



				} elseif ($payment['miscellaneousName'] != null) {



					$FromNameLink = '';



					$FromName = $payment['miscellaneousName'];



				} else {



					$FromNameLink = '';



					$FromName = '';



				}















				$entityType = ($payment['EntityType'] == 'DEP' || $payment['ParentID'] != '') ? 'Deposit' : (($FromName) ? $FromName : '');



				$jobId = ($payment['JobBaseID'] != "" && $payment['JobBaseID'] != NULL) ? $payment['JobPreset'] . "-" . $payment['JobNumber'] : '';



				$delHref = $editHref = $viewLink = 'javascript:void(0)';



				$display = 'none';



				$opacity = "0";



				$checkId = "Checkbox-" . $payment['PaymentID'];



				$dataAttribute = "data-target='#ajax_payment_form' data-toggle='modal'";



				$editOnclick = "onclick='edit_payment_section(`" . $payment['PaymentID'] . "`)'";



				$peopleName = ($payment['EntityType'] == 'DEP' || $payment['ParentID'] != '') ? 'Deposit' : (($FromName) ? $FromName : '');



				$dataAttributes = 'data-target="#ajax_payment_form" data-toggle="modal"';











				$companyID = $this->session->userdata('CompanyID');



				$accountInfo = $this->UniversalModel->getRecords(TABLE_ACCOUNT, array('Number' => $AccountID, 'CompanyID' => $companyID))[0];



				$firstPaymentAccount = $this->PaymentModel->getFirstPaymentAccount($companyID, $AccountID, $accountInfo['Type']);







				$deleteLink = '';



				$delonclick = "onclick='return alert(`Please click on the edit account button to delete the account.`)'";



				if ($firstPaymentAccount->ID !== $payment['PaymentID']) {



					$deleteLink = base_url() . "payments/delete/" . $payment['PaymentID'];



					$delonclick = "onclick='return deletePayment(`" . $deleteLink . "`)'";



				}



				if ($payment['JobBaseID'] != "" && $payment['JobBaseID'] != null) {



					$viewLink = base_url() . "view-job/" . $payment['JobBaseID'];



					$display = 'blank';



					$opacity = "1";



				}



				if ($peopleName == 'Deposit') {



					if ($payment['EntityType'] == 'DEP' || $payment['ParentID'] != '') {



						$ParentPaymentID = $payment['ParentID'];



						if ($payment['EntityType'] == 'DEP') {
							$ParentPaymentID = $payment['PaymentID'];
						}



						$editOnclick = "";



						$delonclick = "onclick=\"deleteDepositedPayment(this,'" . $payment['PaymentID'] . "')\"";



						$editHref = base_url() . "payments/index?AccountID=10004.000001&deposit=1&pid=" . $ParentPaymentID;







						$delHref = 'javascript:void(0)'; //base_url()."payments/index?AccountID=10004.000001&ddelete=1&pid=".$payment['PaymentID'];



						$dataAttributes = "";



					}



				}



				//print_r($splitcheck);



				$parentstatus = 'Authenticate';



				if (!empty($splitcheck)) {



					foreach ($splitcheck as $checkstatus) {



						if ($checkstatus['OpenSplitCheck'] == 'open' || $checkstatus['OpenSplitCheck'] == 'no') {



							$parentstatus = 'Open';







						}



					}



				}







				if ($payment['OpenSplitCheck'] == 'close') {



					$authtext = '&nbsp;&nbsp;Close&nbsp;&nbsp;&nbsp;';



					$classname = 'btn GreenAuthBtn smallbtn btn-action';



					$authHref = base_url() . "payments/authpayment_split_parent?payid=" . $payment['PaymentID'] . "&action=open&accountid=" . $AccountID;



					$authonlick = "onclick='return MoveAuthenticatePayment(`" . $authHref . "`)'";



				} else {



					$authtext = 'Authenticate';



					$classname = 'btn yellowbtn smallbtn btn-action';



					$authHref = base_url() . "payments/authpayment_split_parent?payid=" . $payment['PaymentID'] . "&action=close&accountid=" . $AccountID;



					$authonlick = "onclick='return MoveAuthenticatePayment(`" . $authHref . "`)'";



				}







				if ($parentstatus == 'Open') {



					$authtext = 'Open';



					$classname = 'btn blackAuthBtn smallbtn btn-action';



					$authHref = base_url() . "payments/authpayment_split_parent?payid=" . $payment['PaymentID'] . "&action=close&accountid=" . $AccountID;



					$authonlick = "";







				}







				$authHref = 'javascript:void(0)';







				$payments[$nxtar] = array(



					str_replace(array("{value}", "{checkId}"), array($payment['PaymentID'], $checkId), $checkbox),



					mdate($this->config->item('dateFormatString'), strtotime($payment['Date'])),



					$payment['AccountName'], //$payment['paymentAccountName']



					$entityType,



					$payment['CheckNum'],



					$jobId,



					$payment['JobClientName'],



					"$" . number_format($payment['Amount'], 2),



					number_format($BalanceAmount, 2),







					'<input type="text" name="CheckNum" id="CheckNumVal" value="" style="width:70px; height:26px" placeholder="CheckNum">&nbsp;' . str_replace(array("{authHref}", "{authtext}", "{classname}", "{authonclick}"), array($authHref, $authtext, $classname, $authonlick), $authlink),







					str_replace(array("{ref}", "{onclick}", "{display}", "{opacity}", "{editOnclick}", "{editHref}", "{data-id}", "{data-attributes}", "{delOnclick}", "{delHref}"), array('' /* $viewLink */, "alert('hi')", $display, $opacity, '' /* $editOnclick */, '', $payment['PaymentID'], $dataAttributes, $delonclick, $delHref), $actions), //$editHref







					'jobid' => $payment['JobBaseID'],



				);



				$payments[$nxtar]['splt'] = '';



				if (!empty($splitcheck)) {



					$payments[$nxtar]['splt'] = $splitcheck;



				}







				$BalanceAmount = $BalanceAmount - $payment['Amount'];



				$i++;



				$nxtar++;



			}



			$output['data'] = $payments;



			$output['recordsTotal'] = count($totalRecords);



			$output['recordsFiltered'] = count($totalRecords);



			$output['draw'] = $_GET['draw'];



			echo json_encode($output);
			die;



		} else {



			echo "null";
			die;



		}



	}











	/***************************



		* Function Name: isexistchecknum()



		* Function Description: Get checknum if exist



	   **************************/



	function isexistchecknum()
	{







		if ($this->input->post('checknum')) {



			$accountchecknum = $this->UniversalModel->getRecords(TABLE_PAYMENT, array('CheckNum' => $this->input->post('checknum'), 'LocationID' => $this->session->userdata('CompanyID')));







			if (count($accountchecknum) > 0) {



				echo 'This checknum already exist do you want to save it anyway';



			}



		} else {



			echo 'Please enter CheckNum ';



		}







	}











	/***************************



		* Function Name: export_payments()



		* Function Description: Get user payments listing



	   **************************/



	function export_payments($acc_id = '')
	{



		/* error_reporting(E_ALL);



			  ini_set('display_errors',1); */



		$ptype = '';



		if (isset($_GET["AccountID"]) && $_GET["AccountID"] != '') {



			$acc_id = $_GET["AccountID"];







			$accountname = $this->UniversalModel->getRecord(TABLE_ACCOUNT, array('CompanyID' => $this->session->userdata('CompanyID'), 'Number' => $acc_id));



			$displayAccountName = $accountname->Name;



			//pr($accountname);die();







		} elseif ($acc_id == '' && isset($_GET["entityid"]) && $_GET["entityid"] != '') {



			$acc_id = $_GET["entityid"];



			$ptype = 'entity';



			switch ($_GET["entity"]) {



				case 'vendor':



					$accountname = $this->UniversalModel->getRecord(TABLE_VENDOR, array('EntityID' => $_GET["entityid"]));



					$displayAccountName = 'Vendor : ' . $accountname->Name;



					break;



				case 'sales':



					$accountname = $this->UniversalModel->getRecord(TABLE_PERSON, array('EntityID' => $_GET["entityid"]));



					$displayAccountName = 'SalesPerson : ' . $accountname->FirstName . ' ' . $accountname->LastName;



					break;



				case 'subcontract':



					$accountname = $this->UniversalModel->getRecord(TABLE_PERSON, array('EntityID' => $_GET["entityid"]));



					$displayAccountName = 'Subcontractor : ' . $accountname->FirstName . ' ' . $accountname->LastName;



					break;



				case 'insurance':



					$accountname = $this->UniversalModel->getRecord(TABLE_PERSON, array('EntityID' => $_GET["entityid"]));



					$displayAccountName = 'InsuranceAdjuster : ' . $accountname->FirstName . ' ' . $accountname->LastName;



					break;



				case 'owner':



					$accountname = $this->UniversalModel->getRecord(TABLE_PERSON, array('EntityID' => $_GET["entityid"]));



					$displayAccountName = 'Owner : ' . $accountname->FirstName . ' ' . $accountname->LastName;



					break;



				case 'sales_manager':



					$accountname = $this->UniversalModel->getRecord(TABLE_PERSON, array('EntityID' => $_GET["entityid"]));



					$displayAccountName = 'Sales Manager : ' . $accountname->FirstName . ' ' . $accountname->LastName;



					break;







				case 'client':



					$accountname = $this->UniversalModel->getRecord(TABLE_CLIENT, array('EntityID' => $_GET["entityid"]));



					$displayAccountName = 'Client : ' . $accountname->FirstName . ' ' . $accountname->LastName;



					break;











				default:



					$displayAccountName = '';



					break;











			}







		}







		$filterText = '';



		$textSep = '';



		if (isset($_GET["SS_finance_start_date"]) && isset($_GET["SS_finance_end_date"])) {



			$filterText .= $_GET["SS_finance_start_date"] . ' to ' . $_GET["SS_finance_end_date"];



			$textSep = ' / ';



		}



		if (isset($_GET["SS_finance_payee"]) && $_GET["SS_finance_payee"] != '') {



			$filterText .= $textSep . $_GET["SS_finance_payee"];



			$textSep = ' / ';



		}



		/* if(isset($_GET["SS_finance_payee"]) && $_GET["SS_finance_payee"]!=''){



			  $filterText .= $textSep.$_GET["SS_finance_payee"];



			  $textSep = ' / ';



			  }	 */











		$getdata = $this->input->get();



		$fieldnum = $getdata["order"][0]["column"];



		$fielddir = $getdata["order"][0]["dir"];



		$allfields = array('0' => '', '1' => 'payment.Date', '2' => 'paymentCategory', '3' => ' PeopleName , VendorName, ClientName, miscellaneousName ', '4' => 'CheckNum', '5' => 'JobNumber', '6' => 'JobClientName', '7' => 'Amount', '8' => '', '9' => '');



		//'4'=>'payTypeName',



		//PeopleName,VendorName,ClientName,miscellaneousName



		if (isset($allfields[$fieldnum]) && $allfields[$fieldnum] != '' && isset($fielddir) && $fielddir != '') {



			$orderarr = array($allfields[$fieldnum], $fielddir);



		} else {



			$orderarr = array('payment.Date', 'desc');



		}



		//$paymentRecords = $this->PaymentModel->getPayments('','',array('payment.Date','desc'),'',$acc_id);



		$paymentRecords = $this->PaymentModel->getPayments('', '', $orderarr, $_GET, $acc_id, $ptype);







		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')));







		//pr($CompanyData->Name);die();



		//$this->PaymentModel->getPayments($this->input->get('start'),$this->input->get('length'),$orderarr,$_GET,$AccountID);



		//pr($paymentRecords); die();



		$currentBalanceAmount = $this->PaymentModel->getPaymentAmount($paymentRecords);



		foreach ($paymentRecords as $id => $payment) {















			if ($payment['PeopleName'] != null) {



				$FromNameLink = site_url('people/view') . "/" . $payment['PersonID'];



				$FromName = $payment['PeopleName'];



			} elseif ($payment['VendorName'] != null) {



				$FromNameLink = site_url('vendor/view') . "/" . $payment['VendorID'];



				$FromName = $payment['VendorName'];



			} elseif ($payment['ClientName'] != null) {



				$FromNameLink = site_url('client/view') . "/" . $payment['ClientID'];



				$FromName = $payment['ClientName'];



			} elseif ($payment['miscellaneousName'] != null) {



				$FromNameLink = '';



				$FromName = $payment['miscellaneousName'];



			} else {



				$FromNameLink = '';



				$FromName = '';



			}















			$entityType = ($payment['EntityType'] == 'DEP' || $payment['ParentID'] != '') ? 'Deposit' : (($FromName) ? $FromName : '');



			$jobId = ($payment['JobBaseID'] != "" && $payment['JobBaseID'] != NULL) ? $payment['JobPreset'] . "-" . $payment['JobNumber'] : '';















			/*



					   unset($paymentRecords[$id]['Name']);



					   unset($paymentRecords[$id]['PaymentID']);



					   unset($paymentRecords[$id]['JobBaseEntityID']);



					   unset($paymentRecords[$id]['EntityID']);



					   unset($paymentRecords[$id]['EntityType']);



					   unset($paymentRecords[$id]['JobNumber']);



					   unset($paymentRecords[$id]['JobPreset']);



					   unset($paymentRecords[$id]['JobClientName']);



					   unset($paymentRecords[$id]['ClientID']);



					   unset($paymentRecords[$id]['PersonID	']);



					   unset($paymentRecords[$id]['VendorID']);



					   unset($paymentRecords[$id]['PaymentTypeID']);



					   unset($paymentRecords[$id]['AccountType']);



					   unset($paymentRecords[$id]['ParentID']);



					   unset($paymentRecords[$id]['CompanyRoleID']);



					   unset($paymentRecords[$id]['paymentAccountName']);



					   unset($paymentRecords[$id]['JobBaseID']);



						  */







			$paymentFormat = array(



				"Date" => $payment["Date"],



				//"Category" => $payment['acCategory'],



				"Payee" => $entityType,



				"CheckNum" => $payment["CheckNum"],



				"Job" => $jobId,



				"Client Name" => $payment["JobClientName"],



				"Amount" => "$" . number_format($payment['Amount'], 2),



				"Balance" => "$" . number_format($currentBalanceAmount, 2),



				"Note" => $payment["Note"],



				//"Account Name" => $payment['AccountName'],



			);



			if (isset($_GET["ASpage_name"]) && $_GET["ASpage_name"] != '') {



				$paymentFormat["Balance"] = '';



			}



			$currentBalanceAmount = $currentBalanceAmount - $payment['Amount'];



			///pr( $paymentFormat );



			$paymentRecords[$id] = $paymentFormat;











		}







		$array = array($paymentRecords);







		$headerlines = $paymentRecords[0];



		$header = array();



		$output = "";







		/* foreach ($paymentRecords as $key => $dat){



		   $paymentRecords[$key] = explode(",", $dat);



		   unset($dat[2]);



		   } */











		//pr($paymentRecords); die;



		header("Content-Type:text/csv");



		header('Content-disposition:attachment;filename=finance.csv');



		header("Content-Type: application/octet-stream");



		header("Content-Transfer-Encoding: binary");







		foreach ($headerlines as $headkey => $headerline) {



			array_push($header, $headkey);



		}















		$fp = fopen("php://output", "w");



		fputcsv($fp, array($CompanyData->Name), ",");



		fputcsv($fp, array("Account Report - " . $displayAccountName . " - " . $filterText), ",");



		fputcsv($fp, array(""), ",");



		fputcsv($fp, $header, ",");



		foreach ($paymentRecords as $payment) {



			// $paymentRecords[$payment] = explode(",", $dat);



			unset($payment[2]);



			fputcsv($fp, $payment, ",");



		}



		fclose($fp);



	}





	/***************************

		* Added by Shakti on 05 Dec. 2017

		

		* Function Name: export_balance_sheet()



		* Function Description: It exports balance sheet



	   **************************/



	function export_balance_sheet()
	{



		header("Content-Type:text/csv");

		header('Content-disposition:attachment;filename=balance_sheet.csv');

		header("Content-Type: application/octet-stream");

		header("Content-Transfer-Encoding: binary");



		$fp = fopen("php://output", "w");

		fputcsv($fp, array($this->UniversalModel->getRecord(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')))->Name), ",");

		fputcsv($fp, array("Balance Sheet Report"), ",");

		fputcsv($fp, array(""), ",");

		fputcsv($fp, array(' ', 'Account', 'Balance'), ",");

		fputcsv($fp, array(""), ",");



		$accountRecords = $this->PaymentModel->getAccounts('accountList');



		$liabilities_equity = 0;

		if (!empty($accountRecords)) {

			foreach ($accountRecords as $account) {

				if ($account["Type"] == "Liability" or $account["Type"] == "Capital") {

					$liabilities_equity += $account["Balance"];

				}

			}

		}

		$fp = $this->getCSVByAccountType($accountRecords, $fp, 'Asset', 'Total Assets:');

		$fp = $this->getCSVByAccountType($accountRecords, $fp, 'Liability', 'Total Liabilites:');

		$fp = $this->getCSVByAccountType($accountRecords, $fp, 'Capital', 'Total Equity:');

		fputcsv($fp, array(" ", 'Total Liabilities and Equity:', '$' . number_format($liabilities_equity + profitLossAmount('account_list'), 2, ".", ",")), ",");

		fclose($fp);

	}





	/**

	   * Added by Shakti on 05 Dec. 2017

	   

	   * Function Name -  getAccountType()



	   * Function Description - get account type by calling model method



	   */



	function getCSVByAccountType($accountRecords, $fp, $type, $totaltext)
	{

		$accountRecords = $accountRecords;

		$accountRecordsList = array();

		$maintotal = 0;

		if (!empty($accountRecords)) {

			foreach ($accountRecords as $accountRecord) {

				if ($type == $accountRecord['Type']) {

					$category = $accountRecord['Category'];

					if ($type == 'Liability') {

						$category = ($accountRecord['Category'] == 'Long Term Liability') ? 'Long Term Liability' : 'Short Term Liability';

					}

					$accountRecordsList[$category]['Balance'] += $accountRecord['Balance'];

					$accountRecordsList[$category][] = $accountRecord;

				}

			}

		}



		if ($type == 'Capital') {

			fputcsv($fp, array('Equity :-'), ",");

		} else {

			fputcsv($fp, array($type . ':-'), ",");



		}





		foreach ($accountRecordsList as $key => $records) {

			fputcsv($fp, array($key), ",");

			foreach ($records as $key => $record) {

				if (is_array($record)) {

					fputcsv($fp, array(' ', $record['Name'], '$' . $record['Balance']), ",");

					if ($type == 'Capital' && $record['Category'] == 'Capital') {

						fputcsv($fp, array('Retained Earnings'), ",");

						fputcsv($fp, array(' ', 'Retained Earnings', '$' . number_format(profitLossAmount('account_list'), 2, ".", ",")), ",");

					}

				} else {

					$maintotal += $record;

					if ($type == 'Capital') {

						$maintotal += profitLossAmount('account_list');

					}

				}

			}

		}

		fputcsv($fp, array(" ", $totaltext, '$' . $maintotal), ",");

		fputcsv($fp, array(""), ",");

		fputcsv($fp, array(""), ",");

		return $fp;

	}









	/**



	   * Function Name -  getAccountType()



	   * Function Description - get account type by calling model method



	   */



	function getAccountType($AccountID)
	{



		if ($AccountID) {



			if ($AccountType = $this->PaymentModel->getAccounts($AccountID)) {



				foreach ($AccountType as $account) {



					if ($AccountID == $account['AccountID']) {



						echo $account['Type'];
						die;



					}



				}



			}



		}



	}







	/**



	   * Function Name -  viewexpenses()



	   * Function Description - download the add expenses content



	   */



	public function viewexpenses()
	{







		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')));







		if ($CompanyData->Logo != "" && $CompanyData->Logo != NULL && file_exists(SITE_DOCUMENT_ROOT . "assets/Locations/" . $CompanyData->ID . "/" . $CompanyData->Logo)) {







			$companyLogoPath = base_url() . 'assets/Locations/' . $CompanyData->ID . "/" . $CompanyData->Logo;







		} else {







			$companyLogoPath = base_url() . 'assets/default-logo.jpg';







		}







		$check_repeat_image = base_url() . 'assets/check3.jpg';







		$CompanyAddresses = $this->CompanyModel->getCompanyAddress($CompanyData->ID);







		$address = '';



		if (!empty($CompanyAddresses)) {



			foreach ($CompanyAddresses as $comp_add) {



				$address = $comp_add['AddressLine1'] . ' ' . $comp_add['AddressLine2'] . ' ' . $comp_add['State'] . ' ' . $comp_add['Zip'];



			}



		}











		$entity_name = '';



		$account_payment_id = '';



		$payment_category = '';



		$payment_date_edit = '';



		$amount = '';



		$return_amount = '';



		$payment_type = '';



		$splitcheck = '';



		$check = '';



		$note = '';



		$amount_in_words = '';



		$amount_str = '';



		if (isset($_POST['entity_name']) && $_POST['entity_name'] != '') {



			$entity_name = $_POST['entity_name'];



		}



		if (isset($_POST['account_payment_id']) && $_POST['account_payment_id'] != '') {



			$account_payment_id = $_POST['account_payment_id'];



		}



		if (isset($_POST['payment_category']) && $_POST['payment_category'] != '') {



			$payment_category = $_POST['payment_category'];



		}



		if (isset($_POST['payment_date_edit']) && $_POST['payment_date_edit'] != '') {



			$payment_date_edit = $_POST['payment_date_edit'];



		}



		if (isset($_POST['amount']) && $_POST['amount'] != '') {



			$amount = $_POST['amount'];







			$amount_str = str_replace('$', '', $amount);







			$amount_in_words = convert_number_to_words($amount_str);







		}



		if (isset($_POST['return_amount']) && $_POST['return_amount'] != '') {



			$return_amount = $_POST['return_amount'];



		}



		if (isset($_POST['payment_type']) && $_POST['payment_type'] != '') {



			$payment_type = $_POST['payment_type'];



		}



		if (isset($_POST['splitcheck']) && $_POST['splitcheck'] != '') {



			$splitcheck = $_POST['splitcheck'];



		}



		if (isset($_POST['check']) && $_POST['check'] != '') {



			$check = $_POST['check'];



		}



		if (isset($_POST['note']) && $_POST['note'] != '') {



			$note = $_POST['note'];



		}







		$html .= '<div class="check-main" style="font-size:12px">



<table width="100%" style="padding:28px 0; margin:0">



<tbody>



<tr>



<td height="30">&nbsp;</td>



<td style="font-family:arial; float:right; padding:10px 0 0 20px; text-align:right"><b>' . $payment_date_edit . '</b></td>



</tr>



<tr>



<td height="15"></td>



<td></td>



</tr>



<tr>



<td width="71%" style="font-family:arial; padding:0 0 0 60px;">' . $entity_name . '</td>



<td width="29%" style="font-family:arial; float:right; text-align:right; padding:8px 0 0 75px">***' . $amount_str . '</td>



</tr>



<tr>



<td width="88%" height="60px" style="padding:5px 0 0 11px; font-family:arial;">' . $amount_in_words . '**************</td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td style="padding:32px 0 0 40px; font-family:arial" height="40">' . $note . '</td>



<td></td>



</tr>



</tbody>



</table></div>';







		$html .= '<div class="check-main" style="font-size:12px">



<table width="100%" style="padding:122px 0; margin:0">



<tbody>



<tr>



<td height="30">&nbsp;</td>



<td style="font-family:arial; float:right; padding:10px 0 0 20px; text-align:right"><b>' . $payment_date_edit . '</b></td>



</tr>



<tr>



<td height="15"></td>



<td></td>



</tr>



<tr>



<td width="71%" style="font-family:arial; padding:0 0 0 60px;">' . $entity_name . '</td>



<td width="29%" style="font-family:arial; float:right; text-align:right; padding:8px 0 0 75px">***' . $amount_str . '</td>



</tr>



<tr>



<td width="88%" height="60px" style="padding:5px 0 0 11px; font-family:arial;">' . $amount_in_words . '**************</td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td style="padding:32px 0 0 40px; font-family:arial" height="40">' . $note . '</td>



<td></td>



</tr>



</tbody>



</table></div>';







		$html .= '<div class="check-main" style="font-size:12px">



<table width="100%" style="padding:40px 0; margin:0">



<tbody>



<tr>



<td height="30">&nbsp;</td>



<td style="font-family:arial; float:right; padding:10px 0 0 20px; text-align:right"><b>' . $payment_date_edit . '</b></td>



</tr>



<tr>



<td height="15"></td>



<td></td>



</tr>



<tr>



<td width="71%" style="font-family:arial; padding:0 0 0 60px;">' . $entity_name . '</td>



<td width="29%" style="font-family:arial; float:right; text-align:right; padding:8px 0 0 75px">***' . $amount_str . '</td>



</tr>



<tr>



<td width="88%" height="60px" style="padding:5px 0 0 11px; font-family:arial;">' . $amount_in_words . '**************</td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td style="padding:32px 0 0 40px; font-family:arial" height="40">' . $note . '</td>



<td></td>



</tr>



</tbody>



</table></div>';











		//echo $html;



		//die;		











		$filename = time() . "d-printcheck-";



		$pdfFilePath = FCPATH . "downloads/reports/$filename.pdf";



		$reUrl = base_url() . "downloads/reports/$filename.pdf";



		if (file_exists($pdfFilePath) == FALSE) {



			ini_set('memory_limit', '128M');



			$this->load->library('pdf');



			//print_r($this->pdf);die();



			$pdf = $this->pdf->load();







			//$pdf->SetFooter('Copyright <img height="22px" src="'.base_url().'themes/default/assets/images/small_logo.jpg" alt=""> LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));



			$pdf->WriteHTML($html); // write the HTML into the PDF



			//print_r($pdf);die();







			$pdf->Output($pdfFilePath, 'F'); // save to file because we can



			//$pdf->Output($filename.'.pdf', 'I'); 



		}



		echo $reUrl;







		//}



		die;















	}















	/**



	   * Function Name -  viewpaybalance()



	   * Function Description - print Paybalance pdf



	   */



	public function viewpaybalance()
	{







		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')));







		if ($CompanyData->Logo != "" && $CompanyData->Logo != NULL && file_exists(SITE_DOCUMENT_ROOT . "assets/Locations/" . $CompanyData->ID . "/" . $CompanyData->Logo)) {







			$companyLogoPath = base_url() . 'assets/Locations/' . $CompanyData->ID . "/" . $CompanyData->Logo;







		} else {







			$companyLogoPath = base_url() . 'assets/default-logo.jpg';







		}







		$check_repeat_image = base_url() . 'assets/check3.jpg';







		$CompanyAddresses = $this->CompanyModel->getCompanyAddress($CompanyData->ID);







		$address = '';



		if (!empty($CompanyAddresses)) {



			foreach ($CompanyAddresses as $comp_add) {



				$address = $comp_add['AddressLine1'] . ' ' . $comp_add['AddressLine2'] . ' ' . $comp_add['State'] . ' ' . $comp_add['Zip'];



			}



		}











		$payee = '';



		$payment_date_add = '';



		$amount = '';



		$check = '';



		$note = '';



		$amount_in_words = '';



		$amount_str = '';



		if (isset($_POST['recipient_balance']) && $_POST['recipient_balance'] != '') {



			$payee = $_POST['recipient_balance'];



		}



		if (isset($_POST['payment_date_add']) && $_POST['payment_date_add'] != '') {



			$payment_date_add = $_POST['payment_date_add'];



		}



		if (isset($_POST['amount']) && $_POST['amount'] != '') {



			$amount = $_POST['amount'];







			$amount_str = str_replace('$', '', $amount);







			$amount_in_words = convert_number_to_words($amount_str);







		}



		if (isset($_POST['check']) && $_POST['check'] != '') {



			$check = $_POST['check'];



		}



		if (isset($_POST['note']) && $_POST['note'] != '') {



			$note = $_POST['note'];



		}







		$html .= '<div class="check-main" style="font-size:12px">



<table width="100%" style="padding:28px 0; margin:0">



<tbody>



<tr>



<td height="30">&nbsp;</td>



<td style="font-family:arial; float:right; padding:10px 0 0 20px; text-align:right"><b>' . $payment_date_add . '</b></td>



</tr>



<tr>



<td height="15"></td>



<td></td>



</tr>



<tr>



<td width="71%" style="font-family:arial; padding:0 0 0 60px;">' . $payee . '</td>



<td width="29%" style="font-family:arial; float:right; text-align:right; padding:8px 0 0 75px">***' . $amount_str . '</td>



</tr>



<tr>



<td width="88%" height="60px" style="padding:5px 0 0 11px; font-family:arial;">' . $amount_in_words . '**************</td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td style="padding:32px 0 0 40px; font-family:arial" height="40">' . $note . '</td>



<td></td>



</tr>



</tbody>



</table></div>';







		$html .= '<div class="check-main" style="font-size:12px">



<table width="100%" style="padding:122px 0; margin:0">



<tbody>



<tr>



<td height="30">&nbsp;</td>



<td style="font-family:arial; float:right; padding:10px 0 0 20px; text-align:right"><b>' . $payment_date_add . '</b></td>



</tr>



<tr>



<td height="15"></td>



<td></td>



</tr>



<tr>



<td width="71%" style="font-family:arial; padding:0 0 0 60px;">' . $payee . '</td>



<td width="29%" style="font-family:arial; float:right; text-align:right; padding:8px 0 0 75px">***' . $amount_str . '</td>



</tr>



<tr>



<td width="88%" height="60px" style="padding:5px 0 0 11px; font-family:arial;">' . $amount_in_words . '**************</td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td style="padding:32px 0 0 40px; font-family:arial" height="40">' . $note . '</td>



<td></td>



</tr>



</tbody>



</table></div>';







		$html .= '<div class="check-main" style="font-size:12px">



<table width="100%" style="padding:40px 0; margin:0">



<tbody>



<tr>



<td height="30">&nbsp;</td>



<td style="font-family:arial; float:right; padding:10px 0 0 20px; text-align:right"><b>' . $payment_date_add . '</b></td>



</tr>



<tr>



<td height="15"></td>



<td></td>



</tr>



<tr>



<td width="71%" style="font-family:arial; padding:0 0 0 60px;">' . $payee . '</td>



<td width="29%" style="font-family:arial; float:right; text-align:right; padding:8px 0 0 75px">***' . $amount_str . '</td>



</tr>



<tr>



<td width="88%" height="60px" style="padding:5px 0 0 11px; font-family:arial;">' . $amount_in_words . '**************</td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td style="padding:32px 0 0 40px; font-family:arial" height="40">' . $note . '</td>



<td></td>



</tr>



</tbody>



</table></div>';











		//echo $html;



		//die;		











		$filename = time() . "d-printcheck-pay-balance";



		$pdfFilePath = FCPATH . "downloads/paybalance/$filename.pdf";



		$reUrl = base_url() . "downloads/paybalance/$filename.pdf";



		if (file_exists($pdfFilePath) == FALSE) {



			ini_set('memory_limit', '128M');



			$this->load->library('pdf');



			//print_r($this->pdf);die();



			$pdf = $this->pdf->load();







			//$pdf->SetFooter('Copyright <img height="22px" src="'.base_url().'themes/default/assets/images/small_logo.jpg" alt=""> LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));



			$pdf->WriteHTML($html); // write the HTML into the PDF



			//print_r($pdf);die();







			$pdf->Output($pdfFilePath, 'F'); // save to file because we can



			//$pdf->Output($filename.'.pdf', 'I'); 



		}



		echo $reUrl;







		//}



		die;















	}











	/**



	   * Function Name -  viewprintjobs()



	   * Function Description - print Jobs pdf



	   */



	public function viewprintjobs()
	{







		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY, array('ID' => $this->session->userdata('CompanyID')));







		if ($CompanyData->Logo != "" && $CompanyData->Logo != NULL && file_exists(SITE_DOCUMENT_ROOT . "assets/Locations/" . $CompanyData->ID . "/" . $CompanyData->Logo)) {







			$companyLogoPath = base_url() . 'assets/Locations/' . $CompanyData->ID . "/" . $CompanyData->Logo;







		} else {







			$companyLogoPath = base_url() . 'assets/default-logo.jpg';







		}







		$check_repeat_image = base_url() . 'assets/check3.jpg';







		$CompanyAddresses = $this->CompanyModel->getCompanyAddress($CompanyData->ID);







		$address = '';



		if (!empty($CompanyAddresses)) {



			foreach ($CompanyAddresses as $comp_add) {



				$address = $comp_add['AddressLine1'] . ' ' . $comp_add['AddressLine2'] . ' ' . $comp_add['State'] . ' ' . $comp_add['Zip'];



			}



		}











		$recipient = '';



		$payment_date_add = '';



		$amount = '';



		$check = '';



		$note = '';



		$paramvalue = '';



		$amount_in_words = '';



		$amount_str = '';



		$sales_person = '';







		if (isset($_POST['recipient']) && $_POST['recipient'] != '') {



			$recipient = $_POST['recipient'];



		}



		if (isset($_POST['payment_date_add']) && $_POST['payment_date_add'] != '') {



			$payment_date_add = $_POST['payment_date_add'];



		}



		if (isset($_POST['amount']) && $_POST['amount'] != '') {



			$amount = $_POST['amount'];







			$amount_str = str_replace('$', '', $amount);







			$amount_in_words = convert_number_to_words($amount_str);







		}



		if (isset($_POST['check']) && $_POST['check'] != '') {



			$check = $_POST['check'];



		}



		if (isset($_POST['note']) && $_POST['note'] != '') {



			$note = $_POST['note'];



		}







		if (isset($_POST['paramvalue']) && $_POST['paramvalue'] != '') {



			$paramvalue = $_POST['paramvalue'];



		}



		if (isset($_POST['sales_person']) && $_POST['sales_person'] != '') {



			$sales_person = $_POST['sales_person'];



		}







		if ($paramvalue == ROLE_CLIENT) {



			$recipient = $CompanyData->Name;







		}



		if ($paramvalue == COMPANY_ROLE_SALEPERSON) {



			$recipient = $sales_person;







		}















		$html .= '<div class="check-main" style="font-size:12px">



<table width="100%" style="padding:28px 0; margin:0">



<tbody>



<tr>



<td height="30">&nbsp;</td>



<td style="font-family:arial; float:right; padding:10px 0 0 20px; text-align:right"><b>' . $payment_date_add . '</b></td>



</tr>



<tr>



<td height="15"></td>



<td></td>



</tr>



<tr>



<td width="71%" style="font-family:arial; padding:0 0 0 60px;">' . $recipient . '</td>



<td width="29%" style="font-family:arial; float:right; text-align:right; padding:8px 0 0 75px">***' . $amount_str . '</td>



</tr>



<tr>



<td width="88%" height="60px" style="padding:5px 0 0 11px; font-family:arial;">' . $amount_in_words . '**************</td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td style="padding:32px 0 0 40px; font-family:arial" height="40">' . $note . '</td>



<td></td>



</tr>



</tbody>



</table></div>';







		$html .= '<div class="check-main" style="font-size:12px">



<table width="100%" style="padding:122px 0; margin:0">



<tbody>



<tr>



<td height="30">&nbsp;</td>



<td style="font-family:arial; float:right; padding:10px 0 0 20px; text-align:right"><b>' . $payment_date_add . '</b></td>



</tr>



<tr>



<td height="15"></td>



<td></td>



</tr>



<tr>



<td width="71%" style="font-family:arial; padding:0 0 0 60px;">' . $recipient . '</td>



<td width="29%" style="font-family:arial; float:right; text-align:right; padding:8px 0 0 75px">***' . $amount_str . '</td>



</tr>



<tr>



<td width="88%" height="60px" style="padding:5px 0 0 11px; font-family:arial;">' . $amount_in_words . '**************</td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td style="padding:32px 0 0 40px; font-family:arial" height="40">' . $note . '</td>



<td></td>



</tr>



</tbody>



</table></div>';







		$html .= '<div class="check-main" style="font-size:12px">



<table width="100%" style="padding:40px 0; margin:0">



<tbody>



<tr>



<td height="30">&nbsp;</td>



<td style="font-family:arial; float:right; padding:10px 0 0 20px; text-align:right"><b>' . $payment_date_add . '</b></td>



</tr>



<tr>



<td height="15"></td>



<td></td>



</tr>



<tr>



<td width="71%" style="font-family:arial; padding:0 0 0 60px;">' . $recipient . '</td>



<td width="29%" style="font-family:arial; float:right; text-align:right; padding:8px 0 0 75px">***' . $amount_str . '</td>



</tr>



<tr>



<td width="88%" height="60px" style="padding:5px 0 0 11px; font-family:arial;">' . $amount_in_words . '**************</td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td></td>



<td></td>



</tr>



<tr>



<td style="padding:32px 0 0 40px; font-family:arial" height="40">' . $note . '</td>



<td></td>



</tr>



</tbody>



</table></div>';











		//echo $html;



		//die;		











		$filename = time() . "d-printcheck-print-jobs";



		$pdfFilePath = FCPATH . "downloads/printjobs/$filename.pdf";



		$reUrl = base_url() . "downloads/printjobs/$filename.pdf";



		if (file_exists($pdfFilePath) == FALSE) {



			ini_set('memory_limit', '128M');



			$this->load->library('pdf');



			//print_r($this->pdf);die();



			$pdf = $this->pdf->load();







			//$pdf->SetFooter('Copyright <img height="22px" src="'.base_url().'themes/default/assets/images/small_logo.jpg" alt=""> LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));



			$pdf->WriteHTML($html); // write the HTML into the PDF



			//print_r($pdf);die();







			$pdf->Output($pdfFilePath, 'F'); // save to file because we can



			//$pdf->Output($filename.'.pdf', 'I'); 



			//die;



		}



		echo $reUrl;







		//}



		die;















	}



	/**

	   * Added by Shakti on 13 Dec. 2017.

	   

	   * Function Name -  show_more_record()



	   * Function Description - It retrieves 30 more data and send back to ajax function.



	   */



	public function show_more_record()
	{



		$data = array();



		/*Retrieve the parameters*/



		$account_id = $_POST['account_id'];



		$payment_id = $_POST['payment_id'];



		$offset = $_POST['offset'];



		$limit = $_POST['limit'];



		$amount_balance = $_POST['amount_balance'];



		$data['account_id'] = $account_id;

		$data['payment_id'] = $payment_id;

		$data['offset'] = $offset;

		$data['limit'] = $limit;

		$data['amount_balance'] = $amount_balance;





		/*Initialise dates*/

		$currentDate = new DateTime('now');



		$report_from = $currentDate->modify('-1 month')->format('m/d/Y');



		$report_to = date('m/d/Y');





		if ($_POST['start_date'] && $_POST['end_date']) {



			$report_from = $_POST['start_date'];



			$report_to = $_POST['end_date'];



		}



		$data['report_from'] = $report_from;

		$data['report_to'] = $report_to;





		/*Retrieving data*/



		$where = array('start_date' => date($this->config->item('sitedatedbrev'), strtotime($report_from)), 'end_date' => date($this->config->item('sitedatedbrev'), strtotime($report_to)));



		$ledgerdata = array();



		$ledgerdata["Account"] = $this->PaymentModel->getPayments($offset, $limit, array('payment.Date', 'Desc'), $where, $account_id, '', '');





		$totalamount = $this->PaymentModel->getPayments('', '', array('payment.Date', 'Desc'), $where, $account_id);



		$ledgerdata["Balance"] = $this->PaymentModel->getPaymentAmount($totalamount);







		$totalamount_native = $this->PaymentModel->getPayments('', '', array('payment.Date', 'Desc'), null, $account_id);



		$ledgerdata["native_balance"] = $this->PaymentModel->getPaymentAmount($totalamount_native);



		$updated_at = $this->PaymentModel->getPayments(0, 1, array('payment.UpdatedAt', 'Desc'), $where, $account_id, '', '');



		$deleted_at = $this->PaymentModel->getPayments(0, 1, array('payment.DeletedAt', 'Desc'), $where, $account_id, '', '');



		if ($ledgerdata["Account"][0]["PaymentID"] > $payment_id && strtotime($ledgerdata["Account"][0]["Date"]) == strtotime($report_to) || (strtotime($updated_at[0]["UpdatedAt"]) > strtotime($report_to . date(' H:i:s'))) || (strtotime($deleted_at[0]["DeletedAt"]) > strtotime($report_to . date(' H:i:s')))) {

			echo 1;
			die();

		}



		// if($ledgerdata["Account"][0]["PaymentID"] >= $payment_id ){

		// echo 1;die();

		// }









		$data['ledgerdata'] = $ledgerdata;



		echo $this->load->viewblank('payments/ajax_show_ladger_data', $data, true);

		die;







	}



}



/* End of file payments.php */



/* Location: ./application/controllers/payments.php */


