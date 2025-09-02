<?php if (!defined('BASEPATH'))
	exit('No direct script access allowed');
class Jobpayment extends MY_Controller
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
		parent::validateUserLogin();
		$this->load->model('PaymentModel', 'PaymentModel');
		$this->load->model('VendorModel', 'VendorModel');
		$this->load->helper('general');
		$this->load->helper('payment');
		do_magic();
		$this->defaultCompanyPaymentSetting($this->session->userdata('CompanyID'));
	}
	/**
	 * Function Name - add()
	 * Function Description  -   Add payment Details
	 */
	public function add($job_id = null)
	{
		$States = $this->UniversalModel->getRecords(TABLE_STATES, array());
		$this->data['States'] = $States;
		$infoJobRecord = $this->JobModel->getJob($job_id);
		//pr($this->db->last_query()); die;
		$jobID = $infoJobRecord[0]['JobID'];
		$getAssignedPerson = $this->JobModel->getAssignPersonByJobID($jobID);
		$this->data['getAssignedPerson'] = $getAssignedPerson;
		$this->data['infoJobRecord'] = $infoJobRecord;
		$pageFrom = $this->input->get('param');
		/* if($pageFrom!=9 && $pageFrom!=1 && $pageFrom!=2 ){
					$pageFrom = 8;
					} */
		if ($pageFrom == '') {
			redirect('jobs');
		}
		if ($pageFrom == COMPANY_ROLE_SALEPERSON) {
			$paymentEntityType = PAYMENT_ENTITY_TYPE_SALESPERSON;
			$title = 'Add Sales Rep Payment';


			$salesperson = $this->PaymentModel->getSalesperson('', '', array('person.FirstName', 'asc'));
			$this->data['salesperson'] = $salesperson;

			/*
						   code added by shakti 3-1-2018
						   */
			$subcontractor = $this->PaymentModel->getSubContractor('', '', array('person.FirstName', 'asc'));
			$this->data['subcontractor'] = $subcontractor;

			$dataClientRecords = $this->PaymentModel->searchClientEntityData('', 0, 100000);
			$this->data['dataClientRecords'] = $dataClientRecords;

			$manager = $this->PaymentModel->getManager('', '', array('person.FirstName', 'asc'));
			$this->data['manager'] = $manager;

			$insuranceAdjustors = $this->PaymentModel->getInsuranceAdjuster('', '', array('person.FirstName', 'asc'));
			$this->data['insuranceAdjustors'] = $insuranceAdjustors;

			$owner = $this->PaymentModel->getOwner('', '', array('person.FirstName', 'asc'));
			$this->data['owner'] = $owner;

			$generalManager = $this->PaymentModel->getGeneralManager('', '', array('person.FirstName', 'asc'));
			$this->data['generalManager'] = $generalManager;

			$accountant = $this->PaymentModel->getAccountant('', '', array('person.FirstName', 'asc'));
			$this->data['accountant'] = $accountant;

			$viewonly = $this->PaymentModel->getViewOnly('', '', array('person.FirstName', 'asc'));
			$this->data['viewonly'] = $viewonly;

			/*end*/



			if (check_privileges('add-sales-rep-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == COMPANY_ROLE_MANAGER) {
			$paymentEntityType = PAYMENT_ENTITY_TYPE_MANAGER;
			$title = 'Add Manager Payment';
			if (check_privileges('add-manager-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == ROLE_MISCELLANEOUS) {
			$paymentEntityType = PAYMENT_ENTITY_TYPE_MISCELLAENOUS;
			$title = 'Add Miscellaneous Payments';
			if (check_privileges('add-miscellaneous-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == COMPANY_ROLE_SUBCONTRACTOR) {
			$paymentEntityType = PAYMENT_ENTITY_TYPE_SUBCONTRACTOR;
			$title = 'Add Labor/Sub Payments';
			if (check_privileges('add-labor-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == ROLE_CLIENT) {
			$paymentEntityType = PAYMENT_ENTITY_TYPE_CLIENT;
			$title = 'Add Client Payment';
			$recipitent_list = $this->get_recipient_list(ROLE_CLIENT);
			$this->data['recipitent_list'] = $recipitent_list;
			$slider = $this->input->get('slider');

			if ($slider == 'income') {
				$catdrop = $this->PaymentModel->getAllTypeCategory($slider);
				$this->data['catdrop'] = $catdrop;
			}
			if (check_privileges('add-client-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == ROLE_VENDOR) {
			$paymentEntityType = PAYMENT_ENTITY_TYPE_VENDOR;
			$title = 'Add Material Payment';
			if (check_privileges('add-material-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} else {
			$paymentEntityType = PAYMENT_ENTITY_TYPE_OTHER;
			$title = 'Add Payments';
		}



		$UserId = $this->session->userdata('user_id');
		//$this->form_validation->set_rules("jobtype", "Job", "trim|required|xss_clean");
		$this->form_validation->set_rules("payment_date", "Date", "trim|required");
		//$this->form_validation->set_rules("amount[]", "Amount", "trim|required|xss_clean");
		if ($this->input->post('payment_type') == PAYMENT_TYPE_CHECK) {
			$this->form_validation->set_rules("check", "Check", "trim|required");
		}

		$this->form_validation->set_rules("payment_type", "Payment Type", "trim|required");

		if ($this->input->post('direction') == 'Paid') {
			$this->form_validation->set_rules("recipient_type", "Recipient Type", "trim|required");
			if ($pageFrom != ROLE_CLIENT) {
				$this->form_validation->set_rules("recipient", "Sale Person ", "trim|required");
			}
		}

		if ($this->form_validation->run() == false) {

		} else {

			/* error_reporting(E_ALL);
						ini_set('display_errros',1); */

			//$JobInfo = $this->UniversalModel->getRecord(TABLE_JOB,array('JobBaseID' => $JobBasedata->ID));

			if (isset($_POST["paymentsubmittype_balance"]) && $_POST["paymentsubmittype_balance"] == 'paybalance') {
				$_POST["paymentSubmitType"] = 'pay_balance';

			}

			$ExpenseParentID = null;
			//print_r($_POST["amount"]);
			if (count($_POST["amount"]) > 1) {
				$ExpenseParentIDarr = $this->UniversalModel->getRecord(TABLE_PAYMENT, null, array('ExpenseParentID', 'desc'));
				//print_r($ExpenseParentIDarr);
				$ExpenseParentID = $ExpenseParentIDarr->ExpenseParentID;
				$ExpenseParentID = $ExpenseParentID + 1;
			}

			if ($this->input->post('recipient_type') == COMPANY_ROLE_SALEPERSON || $this->input->post('recipient_type') == COMPANY_ROLE_MANAGER || $this->input->post('recipient_type') == COMPANY_ROLE_SUBCONTRACTOR || $this->input->post('recipient_type') == COMPANY_ROLE_INSURANCEADJUSTER) {
				/*$entity_data = $this->UniversalModel->getRecord(TABLE_PERSON,array('ID' => $this->input->post('recipient')));
								  
								  $entity = $entity_data->EntityID;*/

				$entity = $this->input->post('recipient');
			} elseif ($this->input->post('recipient_type') == ROLE_VENDOR) {
				/*$entity_data = $this->UniversalModel->getRecord(TABLE_VENDOR,array('ID' => $this->input->post('recipient')));
								  //pr($entity_data);
								  $entity = $entity_data->EntityID;*/
				$entity = $this->input->post('recipient');
			} elseif ($this->input->post('recipient_type') == ROLE_MISCELLANEOUS) {
				$recipitent = explode(',', $this->input->post('recipient'));

				$entityData = array(
					'CreatedBy' => $UserId,
					'UpdatedBy' => $UserId
				);
				$entityNamearr = $recipitent[0];
				$recipitentexp = explode('~', $entityNamearr);
				$entityName = $recipitentexp[0];
				$entitytbl = $recipitentexp[1];

				if (isset($recipitent[1]) && $recipitent[1] != '') {
					$entity = $recipitent[1];
				} else {
					$entity = $this->UniversalModel->save(TABLE_ENTITY, $entityData);
				}
			}

			$PaymentAmount = str_replace("$", '', trim($this->input->post('amount')));
			$PaymentAmount = str_replace(",", '', trim($PaymentAmount));
			if ($this->input->post('return_amount') && $this->input->post('return_amount') == 'on') {
				$PaymentAmount = '-' . $PaymentAmount;
			}
			// Insert data in payment table
			if ($this->input->post('recipient_type') == ROLE_VENDOR || $this->input->post('recipient_type') == ROLE_MISCELLANEOUS || $this->input->post('recipient_type') == COMPANY_ROLE_SALEPERSON || $this->input->post('recipient_type') == COMPANY_ROLE_MANAGER || $this->input->post('recipient_type') == COMPANY_ROLE_SUBCONTRACTOR) {
				$PaymentAmountCredit = $PaymentAmount;
				$PaymentAmountDebit = '0.00';
			} else {
				$PaymentAmountDebit = $PaymentAmount;
				$PaymentAmountCredit = '0.00';
			}

			if ($this->input->post('payment_type') == PAYMENT_CHARGE_AC) {
				$_POST["paymentSubmitType"] = 'charge_account';
			}

			$mainentitytype = $paymentEntityType;

			$totalamt = 0;
			$mainpaycatid = '';
			if (isset($_POST["amount"]) && !empty($_POST["amount"])) {
				foreach ($_POST["amount"] as $keys => $amtdata) {
					$paymentEntityType = $mainentitytype;
					if (is_array($amtdata)) {
						$thisamount = reset($amtdata);
						$jobbsId = key($amtdata);
					} else {
						$thisamount = $amtdata;
					}

					$PaymentAmount = str_replace("$", '', trim($thisamount));
					$PaymentAmount = str_replace(",", '', trim($PaymentAmount));

					$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE, array('ID' => $jobbsId));

					if ($this->input->post('recipient_type') == ROLE_CLIENT) {

						$JobInfo = $this->UniversalModel->getRecord(TABLE_JOB, array('JobBaseID' => $JobBasedata->ID));
						$entity_data = $this->UniversalModel->getRecord(TABLE_CLIENT, array('ID' => $JobInfo->ClientID));
						//print_r($entity_data);
						$entity = $entity_data->EntityID;

						if ($this->input->post('slider') == 'income') {
							$recipitent = explode(',', $this->input->post('recipient'));

							$entityData = array(
								'CreatedBy' => $UserId,
								'UpdatedBy' => $UserId
							);
							$entityNamearr = $recipitent[0];
							$recipitentexp = explode('~', $entityNamearr);
							$entityName = $recipitentexp[0];
							$entitytbl = $recipitentexp[1];

							if (isset($recipitent[1]) && $recipitent[1] != '') {
								$entity = $recipitent[1];
							} else {
								$entity = $this->UniversalModel->save(TABLE_ENTITY, $entityData);
							}

						}



					}
					$paymentcat = $this->input->post('Account_id');

					$paycatnum = explode('_', $paymentcat[$keys][$jobbsId]);
					if (isset($paycatnum[1]) && $paycatnum[1] != '') {
						$payment_category_number = $paycatnum[1];
						$paymentEntityType = $paycatnum[0];
					} elseif (isset($paycatnum[0]) && ($paycatnum[0] == '50001.000001' || $paycatnum[0] == '60010.000001')) {
						$paymentEntityType = PAYMENT_ENTITY_TYPE_VENDOR;
						$payment_category_number = $paycatnum[0];
					} else {
						$payment_category_number = $paycatnum[0];
					}
					//pr($paycatnum);
					$paymentDataInsert = array(
						'LocationID' => $this->session->userdata('CompanyID'),
						'JobBaseEntityID' => $JobBasedata->EntityID,
						'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date'))),
						'Amount' => $PaymentAmount,
						'EntityType' => $paymentEntityType,
						'CheckNum' => $this->input->post('check'),
						'PaymentTypeID' => $this->input->post('payment_type'),
						'Note' => $this->input->post('note'),
						'EntityID' => $entity,
						'payment_category' => $payment_category_number,
						'CreatedBy' => $UserId,
						'UpdatedBy' => $UserId,
						'ExpenseParentID' => $ExpenseParentID,
						'Credit' => $this->input->post('Account_auto_id'),
					);


					/*  
										  @Developer: Ahan
										  @Method: from jobpayment.php
										  @Params: 
										  @Creation Date: 1/31/2019
										  @Description: save invoice number and balance in payment table
									  */
					if (!empty($this->input->post('invoiceId'))) {
						$paymentDataInsert['InvoiceID'] = $this->input->post('invoiceId');
					}

					if (!empty($this->input->post('invoiceBalance'))) {
						$paymentDataInsert['Balance'] = $this->input->post('invoiceBalance');
					}

					if ($mainpaycatid == '') {
						$mainpaycatid = $paymentDataInsert["payment_category"];
					}

					//pr($paymentDataInsert);die();
					//save 10 for refund
					if (isset($_POST["refund"][$keys][$jobbsId]) && $_POST["refund"][$keys][$jobbsId] == 1) {
						$paymentDataInsert["TransactionType"] = 10;
						$totalamt -= $PaymentAmount;
					} else {
						$totalamt += $PaymentAmount;
					}

					$lastpaymentid = $this->PaymentModel->savePayment(TABLE_PAYMENT, $paymentDataInsert);
					//pr($paymentDataInsert); die();
				}

			}

			// Save Company Activity
			if (count($_POST["amount"]) > 1) {


				/* $this->db->from(TABLE_PAYMENT);
							   $this->db->order_by("SplitCheckParentID", "DESC");
							   $this->db->limit(1);
							   $query = $this->db->get(); 
							   $parentsplit =  $query->result();
							   $parentsplitid = $parentsplit[0]->SplitCheckParentID;
							   if($parentsplitid>0){
							   $parentsplitid++;
							   }else{
							   $parentsplitid = 1;
							   } */


				$paymentSplitDataInsert = array(
					'LocationID' => $this->session->userdata('CompanyID'),
					'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date'))),
					'Amount' => $totalamt,
					'EntityType' => 'ExpTotal',
					'CheckNum' => $this->input->post('check'),
					'PaymentTypeID' => $this->input->post('payment_type'),
					'Note' => $this->input->post('note'),
					'EntityID' => $entity,
					'payment_category' => $mainpaycatid,
					'CreatedBy' => $UserId,
					'UpdatedBy' => $UserId,
					'ExpenseParentID' => $ExpenseParentID
				);


				$lastpaymentid = $this->PaymentModel->savePayment(TABLE_PAYMENT, $paymentSplitDataInsert);

			}

			//$activity_action = 'sent';
			$activity_action = 'Added';
			if ($this->input->post('recipient_type') == COMPANY_ROLE_SALEPERSON) {
				$activity_object = 'Sales payments';
				$activity_type = ACTIVITY_TYPE_SALES_PAYMENT;
			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_MANAGER) {
				$activity_object = 'Manager payments';
				$activity_type = ACTIVITY_TYPE_MANAGER_PAYMENT;
			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_SUBCONTRACTOR) {
				$activity_object = 'Labor/sub payments';
				$activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;
			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_INSURANCEADJUSTER) {
				$activity_object = 'Labor/sub payments';
				$activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;
			} elseif ($this->input->post('recipient_type') == ROLE_VENDOR) {
				$activity_object = 'Material payments';
				$activity_type = ACTIVITY_TYPE_MATERIAL_PAYMENT;
			} elseif ($this->input->post('recipient_type') == ROLE_MISCELLANEOUS) {
				$activity_object = 'Micellaneous payments';
				$activity_type = ACTIVITY_TYPE_MISCELLANEOUS_PAYMENT;
			} else {
				$activity_object = 'Client payments';
				//$activity_action = 'received';
				$activity_type = ACTIVITY_TYPE_CLIENTS_PAYMENT;
			}
			$activity_object_id = $payment;
			$this->saveCompanyActivity($activity_type, $activity_action, $activity_object, $activity_object_id);
			// end Save Company Activity
			$this->session->set_flashdata("message", "Payment saved successfully!");


			$dataPayment = array();
			$dataPayment['payment_id'] = $lastpaymentid;

			echo json_encode($dataPayment);
			die;

			/* if($job_id!="") {
							   redirect("view-job/".$job_id,'refresh');
						   }else {
							   redirect("jobs",'refresh');	
						   } */


		}
		$this->data['job_id'] = $job_id;

		$order = "'Check','Cash','Credit Card','Debit Card','Charge','Wire Transfer','Other'";
		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom, $order);
		//$this->data['Accountautocomplete'] = $this->PaymentModel->getPaymentAccountAuto();
		$this->data['Accountautocomplete'] = $this->PaymentModel->accountInfoView();

		//pr($this->data['Accountautocomplete']);
		$this->data['title'] = $title;
		$this->data['job'] = $this->PaymentModel->getJobs();
		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());
		//$pageFrom = $this->input->get('param');

		/* $wagesCogsNumber = (array)$this->UniversalModel->getRecord(TABLE_ACCOUNT,array( 'Name'=>'Wages(COGS)', 'CompanyID'=>$this->session->userdata('CompanyID') ));
				 $contLabCongnumber = (array)$this->UniversalModel->getRecord(TABLE_ACCOUNT,array( 'Name'=>'Contract Labor(COGS)', 'CompanyID'=>$this->session->userdata('CompanyID') ));
				 $wagesNumber = (array)$this->UniversalModel->getRecord(TABLE_ACCOUNT,array( 'Name'=>'Wages', 'CompanyID'=>$this->session->userdata('CompanyID') ));
				 $ContLabNumber = (array)$this->UniversalModel->getRecord(TABLE_ACCOUNT,array( 'Name'=>'Contract Labor', 'CompanyID'=>$this->session->userdata('CompanyID') ));
				 $AcNumbers["Wages(COGS)"] = $wagesCogsNumber["Number"];
				 $AcNumbers["Contract Labor(COGS)"] = $contLabCongnumber["Number"];
				 $AcNumbers["Wages"] = $wagesNumber["Number"];
				 $AcNumbers["Contract Labor"] = $ContLabNumber["Number"];
				 $this->data['AcNumbers']= $AcNumbers; */

		$this->data['IsSalesRep'] = 0;
		if ($pageFrom != "" && $job_id != "") {
			if ($pageFrom == COMPANY_ROLE_SALEPERSON) {

				$payment_type = COMPANY_ROLE_SALEPERSON;
				$this->check_withdraw_amount($job_id);
				//$role_sales = COMPANY_ROLE_SALEPERSON;
				$peoplecount = $this->JobModel->getPeopleCount($this->session->userdata('CompanyID'));
				$this->data['totalcount'] = $peoplecount;
				$this->data['user_role_id'] = $this->session->userdata('UserRoleID');

				$this->data['expense_cat'] = $this->getExpenseCatlist($payment_type);
				//echo "<pre>"; print_r($this->data);
				$this->data['IsSalesRep'] = 1;
				$recipitent_list = $this->get_recipient_list();
				$RecList = array();
				foreach ($recipitent_list as $v) {
					if ($v['TableName'] == 'Person') {
						$RecList['Person'][] = $v;

					} elseif ($v['TableName'] == 'Client') {
						$RecList['Client'][] = $v;
					} elseif ($v['TableName'] == 'Vendor') {
						$RecList['Vendor'][] = $v;
					} else {
					}
				}
				//$this->load->view('jobpayment/addFromJobViewSaleRep',$this->data);
			} else {

				if ($pageFrom == COMPANY_ROLE_SUBCONTRACTOR) {
					$payment_type = COMPANY_ROLE_SUBCONTRACTOR;
					$expenseCatlist = $this->getExpenseCatlist($payment_type);
				} else if ($pageFrom == ROLE_VENDOR) {
					$payment_type = ROLE_VENDOR;
					$expenseCatlist = $this->getExpenseCatlist($payment_type);
					$recipitent_list = $this->get_recipient_list();
					$RecList = array();
					foreach ($this->data['recipitent_list'] as $v) {
						if ($v['TableName'] == 'Person') {
							$RecList['Person'][] = $v;

						} elseif ($v['TableName'] == 'Client') {
							$RecList['Client'][] = $v;
						} else {
						}
					}
				} else if ($pageFrom == COMPANY_ROLE_MANAGER) {
					$payment_type = COMPANY_ROLE_MANAGER;
					$expenseCatlist = $this->getExpenseCatlist($payment_type);
				} else if ($pageFrom == ROLE_MISCELLANEOUS) {

					$payment_type = ROLE_MISCELLANEOUS;
					$expenseCatlist = $this->getExpenseCatlist($payment_type);





					$recipitent_list = $this->get_recipient_list(ROLE_MISCELLANEOUS);

				}




				$this->data['expense_cat'] = $expenseCatlist;
				$this->data['recipitent_list'] = $recipitent_list;


			}


			//pr($RecList);die;
			$this->data['RecList'] = $RecList;

			$this->load->view('jobpayment/addFromJobView', $this->data);


		} else {

			$this->load->view('jobpayment/add', $this->data);
		}
	}

	/********************************
	 * Function Name - load_jobs()
	 * Function Description: get jobs all
	 **********************************/
	function load_jobs($jobid = '')
	{
		$infoJobRecord = $this->JobModel->getJob($job_id);
		$this->data["infoJobRecord"] = $infoJobRecord;
		$this->load->view('jobpayment/add', $this->data);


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



	/********************************
	 * Function Name - get_expense_cat()
	 * Function Description: get listing of all expense categories
	 **********************************/

	public function getExpenseCatlist($payment_type)
	{
		$payment_type = ($payment_type) ? $payment_type : $this->input->get('param');

		/* if($payment_type==9){
					 $dataRecords = $this->PaymentModel->searchPaymentExpenseData('',$payment_type);
				 }else if($payment_type==3 || $payment_type==1 || $payment_type==2){
					 $dataRecords = $this->PaymentModel->searchPaymentExpenseDataLabor('',$payment_type);
				 }else if($payment_type==8){
					 $dataRecords = $this->PaymentModel->searchPaymentExpenseDataMisc('',$payment_type);
					 $dataRecords = $this->PaymentModel->searchPaymentExpenseDataMisc('',$payment_type);
				 }else{
					 
				 } */

		$dataRecords = $this->PaymentModel->searchPaymentExpenseDataCogs('', $payment_type);
		$i = 0;
		foreach ($dataRecords as $record) {
			if ($record['Category'] != NULL) {

				$data[$i]['label'] = htmlspecialchars_decode($record['Name'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['Name']);
				$data[$i]['EntityID'] = htmlspecialchars_decode($record['Number']);
			}
			$i++;
		}

		$returnData = $this->arrangePaymentCat($data);

		return $returnData;
	}

	/********************************
	 * Function Name: get_recipient_list
	 * Function Description: Get list of all recipitent list
	 ********************************/

	public function get_recipient_list($role = '')
	{

		$dataRecords = $this->PaymentModel->searchEntityData('', 0, 100000);
		$dataClientRecords = $this->PaymentModel->searchClientEntityData('', 0, 100000);


		$subcontractor = $this->PaymentModel->getSubContractor('', '', array('person.FirstName', 'asc'));
		$manager = $this->PaymentModel->getManager('', '', array('person.FirstName', 'asc'));
		$generalManager = $this->PaymentModel->getGeneralManager('', '', array('person.FirstName', 'asc'));
		$accountant = $this->PaymentModel->getAccountant('', '', array('person.FirstName', 'asc'));
		$viewonly = $this->PaymentModel->getViewOnly('', '', array('person.FirstName', 'asc'));

		$salesperson = $this->PaymentModel->getSalesperson('', '', array('person.FirstName', 'asc'));
		$insuranceAdjustors = $this->PaymentModel->getInsuranceAdjuster('', '', array('person.FirstName', 'asc'));
		$owner = $this->PaymentModel->getOwner('', '', array('person.FirstName', 'asc'));



		$i = 0;

		if ($role == ROLE_CLIENT) {
			foreach ($dataClientRecords as $record) {
				if ($record['ClientName'] != NULL) {
					$data[$i]['label'] = htmlspecialchars_decode($record['ClientName'] . " ");
					$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);
					$data[$i]['TableName'] = 'Client';
					$data[$i]['category'] = htmlspecialchars_decode("Clients");
					$data[$i]['EntityID'] = htmlspecialchars_decode($record['EntityID']);
					$i++;
				}

			}

			foreach ($subcontractor as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['SubcontractorName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['SubcontractorName']);
				$data[$i]['TableName'] = 'Sub Contractor';
				$data[$i]['category'] = htmlspecialchars_decode("Sub Contractors");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = 'CON';
				$i++;
			}


			foreach ($dataRecords as $record) {
				/* if($record['ClientName']!=NULL){
							   $data[$i]['label'] = htmlspecialchars_decode($record['ClientName']." ");
							   $data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);
							   $data[$i]['TableName'] = 'Client';
							   $data[$i]['category'] = htmlspecialchars_decode("Client");
							   }else if($record['PersonName']!=NULL){
							   $data[$i]['label'] = htmlspecialchars_decode($record['PersonName']." ");
							   $data[$i]['Name'] = htmlspecialchars_decode($record['PersonName']);
							   $data[$i]['TableName'] = 'Person';
							   $data[$i]['category'] = htmlspecialchars_decode("People");
							   }else*/if ($record['VendorName'] != NULL) {
					$data[$i]['label'] = htmlspecialchars_decode($record['VendorName'] . " ");
					$data[$i]['Name'] = htmlspecialchars_decode($record['VendorName']);
					$data[$i]['TableName'] = 'Vendor';
					$data[$i]['category'] = htmlspecialchars_decode("Vendors");
				} elseif ($record['Name'] != NULL) {
					$data[$i]['label'] = htmlspecialchars_decode($record['Name'] . " ");
					$data[$i]['Name'] = htmlspecialchars_decode($record['Name'] . " ");
					$data[$i]['category'] = htmlspecialchars_decode("Micellaneous");
					$data[$i]['TableName'] = 'Misc';
				} else {
					$data[$i]['Name'] = '';
				}



				$data[$i]['EntityID'] = htmlspecialchars_decode($record['EntityID']);
				$i++;

			}

			foreach ($salesperson as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['SalePersonName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['SalePersonName']);
				$data[$i]['TableName'] = 'Sales Rep';
				$data[$i]['category'] = htmlspecialchars_decode("Sales Reps");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = 'SLR';
				$i++;
			}

			foreach ($manager as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['ManagerName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['ManagerName']);
				$data[$i]['TableName'] = 'Sales Manager';
				$data[$i]['category'] = htmlspecialchars_decode("Sales Managers");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = 'MGR';
				$i++;
			}

			foreach ($insuranceAdjustors as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['InsuranceAdjusterName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['InsuranceAdjusterName']);
				$data[$i]['TableName'] = 'Insurance Adj';
				$data[$i]['category'] = htmlspecialchars_decode("Insurance Adjusters");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR;
				$i++;
			}

			foreach ($owner as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['OwnerName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['OwnerName']);
				$data[$i]['TableName'] = 'Owner';
				$data[$i]['category'] = htmlspecialchars_decode("Owners");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = PAYMENT_ENTITY_TYPE_OWNER;
				$i++;
			}

			foreach ($generalManager as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['ManagerName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['ManagerName']);
				$data[$i]['TableName'] = 'Gen Manager';
				$data[$i]['category'] = htmlspecialchars_decode("General Managers");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = PAYMENT_ENTITY_TYPE_GENERAL_MANAGER;
				$i++;
			}

			foreach ($accountant as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['AccountantName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['AccountantName']);
				$data[$i]['TableName'] = 'Accountant';
				$data[$i]['category'] = htmlspecialchars_decode("Accountants");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = PAYMENT_ENTITY_TYPE_ACCOUNTANT;
				$i++;
			}

			foreach ($viewonly as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['ViewOnlyName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['ViewOnlyName']);
				$data[$i]['TableName'] = 'View Only';
				$data[$i]['category'] = htmlspecialchars_decode("View Only");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = PAYMENT_ENTITY_TYPE_VIEW_ONLY;
				$i++;
			}




		} else {

			foreach ($subcontractor as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['SubcontractorName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['SubcontractorName']);
				$data[$i]['TableName'] = 'Sub Contractor';
				$data[$i]['category'] = htmlspecialchars_decode("Sub Contractors");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = 'CON';
				$i++;
			}

			//	echo $this->db->last_query();
			foreach ($dataRecords as $record) {
				/* if($record['ClientName']!=NULL){
							   $data[$i]['label'] = htmlspecialchars_decode($record['ClientName']." ");
							   $data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);
							   $data[$i]['TableName'] = 'Client';
							   $data[$i]['category'] = htmlspecialchars_decode("Client");
						   }else if($record['PersonName']!=NULL){
							   $data[$i]['label'] = htmlspecialchars_decode($record['PersonName']." ");
							   $data[$i]['Name'] = htmlspecialchars_decode($record['PersonName']);
							   $data[$i]['TableName'] = 'Person';
							   $data[$i]['category'] = htmlspecialchars_decode("People");
						   }else*/if ($record['VendorName'] != NULL) {
					$data[$i]['label'] = htmlspecialchars_decode($record['VendorName'] . " ");
					$data[$i]['Name'] = htmlspecialchars_decode($record['VendorName']);
					$data[$i]['TableName'] = 'Vendor';
					$data[$i]['category'] = htmlspecialchars_decode("Vendors");
				} elseif ($record['Name'] != NULL) {
					$data[$i]['label'] = htmlspecialchars_decode($record['Name'] . " ");
					$data[$i]['Name'] = htmlspecialchars_decode($record['Name'] . " ");
					$data[$i]['category'] = htmlspecialchars_decode("Micellaneous");
					$data[$i]['TableName'] = 'Misc';
				} else {
					$data[$i]['Name'] = '';
				}



				$data[$i]['EntityID'] = htmlspecialchars_decode($record['EntityID']);
				$i++;

			}



			foreach ($dataClientRecords as $record) {
				if ($record['ClientName'] != NULL) {
					$data[$i]['label'] = htmlspecialchars_decode($record['ClientName'] . " ");
					$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);
					$data[$i]['TableName'] = 'Client';
					$data[$i]['category'] = htmlspecialchars_decode("Clients");
					$data[$i]['EntityID'] = htmlspecialchars_decode($record['EntityID']);
					$i++;
				}

			}

			foreach ($salesperson as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['SalePersonName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['SalePersonName']);
				$data[$i]['TableName'] = 'Sales Rep';
				$data[$i]['category'] = htmlspecialchars_decode("Sales Reps");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = 'SLR';
				$i++;
			}

			foreach ($manager as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['ManagerName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['ManagerName']);
				$data[$i]['TableName'] = 'Sales Manager';
				$data[$i]['category'] = htmlspecialchars_decode("Sales Managers");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = 'MGR';
				$i++;
			}

			foreach ($insuranceAdjustors as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['InsuranceAdjusterName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['InsuranceAdjusterName']);
				$data[$i]['TableName'] = 'Insurance Adj';
				$data[$i]['category'] = htmlspecialchars_decode("Insurance Adjusters");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR;
				$i++;
			}

			foreach ($owner as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['OwnerName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['OwnerName']);
				$data[$i]['TableName'] = 'Owner';
				$data[$i]['category'] = htmlspecialchars_decode("Owners");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = PAYMENT_ENTITY_TYPE_OWNER;
				$i++;
			}

			foreach ($generalManager as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['ManagerName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['ManagerName']);
				$data[$i]['TableName'] = 'Gen Manager';
				$data[$i]['category'] = htmlspecialchars_decode("General Managers");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = PAYMENT_ENTITY_TYPE_GENERAL_MANAGER;
				$i++;
			}

			foreach ($accountant as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['AccountantName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['AccountantName']);
				$data[$i]['TableName'] = 'Accountant';
				$data[$i]['category'] = htmlspecialchars_decode("Accountants");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = PAYMENT_ENTITY_TYPE_ACCOUNTANT;
				$i++;
			}

			foreach ($viewonly as $record) {
				$data[$i]['label'] = htmlspecialchars_decode($record['ViewOnlyName'] . " ");
				$data[$i]['Name'] = htmlspecialchars_decode($record['ViewOnlyName']);
				$data[$i]['TableName'] = 'View Only';
				$data[$i]['category'] = htmlspecialchars_decode("View Only");
				$data[$i]['EntityID'] = $record['EntityID'];
				$data[$i]['EntityType'] = PAYMENT_ENTITY_TYPE_VIEW_ONLY;
				$i++;
			}




		}





		//	pr($data);die;

		return $data;


	}


	/**
	 * Function Name - getRecipient()
	 * Function Description  -   Get Recipient Details
	 */
	public function getRecipient($RecipientId = null, $payment_id = '')
	{

		$States = $this->UniversalModel->getRecords(TABLE_STATES, array());
		$this->data['States'] = $States;

		$this->data['paymentRecord'] = $this->UniversalModel->getRecord(TABLE_PAYMENT, array('ID' => $payment_id));
		//pr($this->data['paymentRecord']);
		//	echo $this->data['paymentRecord']->EntityID;
		//echo 'yrdy'.$this->data['payment_id'] =$payment_id;die;
		$recipitent_list = $this->get_recipient_list();
		$RecList = array();
		foreach ($recipitent_list as $v) {
			/*if($v['TableName'] == 'Person'){
								 $RecList['Person'][] = $v;

								 }elseif($v['TableName'] == 'Client'){						
								 $RecList['Client'][] = $v;
								 }else*/if ($v['TableName'] == 'Vendor') {
				$RecList['Vendor'][] = $v;
			} else {
			}
		}
		$this->data['RecList'] = $RecList;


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
			$salesperson = $this->PaymentModel->getSalesperson('', '', array('person.FirstName', 'asc'));
			$this->data['salesperson'] = $salesperson;

			$this->load->viewblank('jobpayment/payments/ajaxSalesPerson', $this->data);
		} elseif ($RecipientId == COMPANY_ROLE_MANAGER) {
			if ($job_base_id != "0" && $job_base_id != "") {
				$jobbase_detail = $this->PaymentModel->getJobBaseDetail($job_base_id);
				if (isset($jobbase_detail) && !empty($jobbase_detail['ManagerID']) && $jobbase_detail['ManagerID'] != "") {
					$JobManagerID = $jobbase_detail['ManagerID'];
				}
			}
			$this->data['JobManagerID'] = $JobManagerID;
			$manager = $this->PaymentModel->getManager('', '', array('person.FirstName', 'asc'));

			$this->data['manager'] = $manager;


			/*
						code added by shakti 3-1-2018
						*/

			$generalManager = $this->PaymentModel->getGeneralManager('', '', array('person.FirstName', 'asc'));
			$this->data['generalManager'] = $generalManager;

			$subcontractor = $this->PaymentModel->getSubContractor('', '', array('person.FirstName', 'asc'));
			$this->data['subcontractor'] = $subcontractor;

			$dataClientRecords = $this->PaymentModel->searchClientEntityData('', 0, 100000);
			$this->data['dataClientRecords'] = $dataClientRecords;

			$salesperson = $this->PaymentModel->getSalesperson('', '', array('person.FirstName', 'asc'));
			$this->data['salesperson'] = $salesperson;

			$insuranceAdjustors = $this->PaymentModel->getInsuranceAdjuster('', '', array('person.FirstName', 'asc'));
			$this->data['insuranceAdjustors'] = $insuranceAdjustors;

			$owner = $this->PaymentModel->getOwner('', '', array('person.FirstName', 'asc'));
			$this->data['owner'] = $owner;

			$accountant = $this->PaymentModel->getAccountant('', '', array('person.FirstName', 'asc'));
			$this->data['accountant'] = $accountant;

			$viewonly = $this->PaymentModel->getViewOnly('', '', array('person.FirstName', 'asc'));
			$this->data['viewonly'] = $viewonly;
			/*end*/
			$this->load->viewblank('jobpayment/payments/ajaxManager', $this->data);
		} elseif ($RecipientId == COMPANY_ROLE_SUBCONTRACTOR) {
			$subcontractor = $this->PaymentModel->getSubContractor('', '', array('person.FirstName', 'asc'));
			$this->data['subcontractor'] = $subcontractor;

			/*
						code added by shakti 3-1-2018
						*/

			$dataClientRecords = $this->PaymentModel->searchClientEntityData('', 0, 100000);
			$this->data['dataClientRecords'] = $dataClientRecords;

			$salesperson = $this->PaymentModel->getSalesperson('', '', array('person.FirstName', 'asc'));
			$this->data['salesperson'] = $salesperson;

			$manager = $this->PaymentModel->getManager('', '', array('person.FirstName', 'asc'));
			$this->data['manager'] = $manager;

			$insuranceAdjustors = $this->PaymentModel->getInsuranceAdjuster('', '', array('person.FirstName', 'asc'));
			$this->data['insuranceAdjustors'] = $insuranceAdjustors;

			$owner = $this->PaymentModel->getOwner('', '', array('person.FirstName', 'asc'));
			$this->data['owner'] = $owner;

			$generalManager = $this->PaymentModel->getGeneralManager('', '', array('person.FirstName', 'asc'));
			$this->data['generalManager'] = $generalManager;

			$accountant = $this->PaymentModel->getAccountant('', '', array('person.FirstName', 'asc'));
			$this->data['accountant'] = $accountant;

			$viewonly = $this->PaymentModel->getViewOnly('', '', array('person.FirstName', 'asc'));
			$this->data['viewonly'] = $viewonly;

			/*end*/


			$this->load->viewblank('jobpayment/payments/ajaxSubContractor', $this->data);
		} elseif ($RecipientId == COMPANY_ROLE_INSURANCEADJUSTER) {
			if ($job_base_id != "0" && $job_base_id != "") {
				$insurance_adjuster_jobbase = $this->PaymentModel->getJobBaseInsuranceAdjustor($job_base_id);
				if (isset($insurance_adjuster_jobbase) && !empty($insurance_adjuster_jobbase['InsuranceAdjusterPersonID']) && $insurance_adjuster_jobbase['InsuranceAdjusterPersonID'] != "") {
					$JobInsuranceAdjusterPersonId = $insurance_adjuster_jobbase['InsuranceAdjusterPersonID'];
				}
			}
			$this->data['JobInsuranceAdjusterPersonId'] = $JobInsuranceAdjusterPersonId;
			$insurance_adjuster = $this->PaymentModel->getInsuranceAdjuster('', '', array('person.FirstName', 'asc'));
			$this->data['insurance_adjuster'] = $insurance_adjuster;
			$this->load->viewblank('jobpayment/payments/ajaxInsuranceAdjuster', $this->data);
		} elseif ($RecipientId == COMPANY_ROLE_OWNER) {

			$Owner = $this->PaymentModel->getOwner();
			$this->data['Ownerperson'] = $Owner;
			$this->load->viewblank('jobpayment/payments/ajaxOwner', $this->data);
		} elseif ($RecipientId == ROLE_VENDOR) {
			$vendor = $this->PaymentModel->getVendors('', '', array('vendor.Name', 'asc'));
			$Vendorrole = $this->VendorModel->getVendorRole();
			$peoplecount = $this->VendorModel->getvendorCount($this->session->userdata('CompanyID'));
			$this->data['vendor'] = $vendor;
			$this->data['Vendorrole'] = $Vendorrole;
			$this->data['totalcount'] = $peoplecount;
			$this->data['user_role_id'] = $this->session->userdata('UserRoleID');

			/*
						code added by shakti 3-1-2018
						*/

			$dataClientRecords = $this->PaymentModel->searchClientEntityData('', 0, 100000);
			$this->data['dataClientRecords'] = $dataClientRecords;

			$salesperson = $this->PaymentModel->getSalesperson('', '', array('person.FirstName', 'asc'));
			$this->data['salesperson'] = $salesperson;

			$manager = $this->PaymentModel->getManager('', '', array('person.FirstName', 'asc'));
			$this->data['manager'] = $manager;

			$insuranceAdjustors = $this->PaymentModel->getInsuranceAdjuster('', '', array('person.FirstName', 'asc'));
			$this->data['insuranceAdjustors'] = $insuranceAdjustors;

			$owner = $this->PaymentModel->getOwner('', '', array('person.FirstName', 'asc'));
			$this->data['owner'] = $owner;

			$generalManager = $this->PaymentModel->getGeneralManager('', '', array('person.FirstName', 'asc'));
			$this->data['generalManager'] = $generalManager;

			$accountant = $this->PaymentModel->getAccountant('', '', array('person.FirstName', 'asc'));
			$this->data['accountant'] = $accountant;

			$viewonly = $this->PaymentModel->getViewOnly('', '', array('person.FirstName', 'asc'));
			$this->data['viewonly'] = $viewonly;

			/*end*/

			$this->load->viewblank('jobpayment/payments/ajaxVendor', $this->data);
		} elseif ($RecipientId == ROLE_MISCELLANEOUS) {
			$miscellaneous = $this->PaymentModel->getMiscellaneous();
			$this->data['miscellaneous'] = $miscellaneous;

			$this->load->viewblank('jobpayment/payments/ajaxMiscellaneous', $this->data);
		} else {
		}
	}
	/**
	 * Function Name - edit()
	 * Function Description  -   Update payment Details
	 */
	public function edit($payment_id = '')
	{
		//$this->data['splitpayment'] = $this->UniversalModel->getRecord(TABLE_PAYMENT_SPLITCHECK,array('PaymentID' => $payment_id));
		//print_r($this->data);die();
		$pageFrom = $this->input->get('param');
		$recipitent_list = $this->get_recipient_list();
		$RecList = array();
		foreach ($recipitent_list as $v) {
			if ($v['TableName'] == 'Person') {
				$RecList['Person'][] = $v;

			} elseif ($v['TableName'] == 'Client') {
				$RecList['Client'][] = $v;
			} elseif ($v['TableName'] == 'Vendor') {
				$RecList['Vendor'][] = $v;
			} else {
			}
		}
		$this->data['RecList'] = $RecList;
		$order = "'Check','Cash','Credit Card','Debit Card','Charge','Wire Transfer','Other'";
		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom, $order);
		$this->data['expense_cat'] = $this->getExpenseCatlist($payment_type);


		$this->data['recipitent_list'] = $this->get_recipient_list();
		$this->data['Accountautocomplete'] = $this->PaymentModel->accountInfoView();

		/* if($pageFrom!=9 && $pageFrom!=1 && $pageFrom!=2){
			  $pageFrom = 8;
			  } */
		$this->data['IsSalesRep'] = 0;
		if ($pageFrom == COMPANY_ROLE_SALEPERSON) {
			$title = 'Edit Sales Rep Payments';
			if (check_privileges('edit-sales-rep-payment') == false) {
				redirect("dashboard/nopermisson");
			}

			$salesperson = $this->PaymentModel->getSalesperson('', '', array('person.FirstName', 'asc'));
			$this->data['salesperson'] = $salesperson;
			$this->data['IsSalesRep'] = 1;
		} elseif ($pageFrom == COMPANY_ROLE_MANAGER) {
			$title = 'Edit Manager Payments';
			if (check_privileges('edit-manager-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == COMPANY_ROLE_INSURANCEADJUSTER) {
			$title = 'Edit Labor/Sub Payments';
		} elseif ($pageFrom == ROLE_MISCELLANEOUS) {
			$title = 'Edit Miscellaneous Payments';
			if (check_privileges('edit-miscellaneous-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == COMPANY_ROLE_SUBCONTRACTOR) {
			$title = 'Edit Labor/Sub Payments';
			if (check_privileges('edit-labor-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == ROLE_CLIENT) {
			$title = 'Edit Client Payments';
			if (check_privileges('edit-client-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == ROLE_VENDOR) {
			$title = 'Edit Material Payments';
			if (check_privileges('edit-material-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} else {
			$title = 'Edit Payments';
		}



		$UserId = $this->session->userdata('user_id');
		$this->data['paymentAllData'] = '';
		$this->data['paymentData'] = $this->PaymentModel->getPaymentsById('', $payment_id, $pageFrom);
		//pr($this->data['paymentData']);die();
		$this->data['MainPaymentData'] = $this->data['paymentData'];
		if (isset($this->data['paymentData'][0]["ExpenseParentID"]) && $this->data['paymentData'][0]["ExpenseParentID"] > 0) {

			$payarr = array();

			$allpay = $this->PaymentModel->getChildPaymentRec(" where ExpenseParentID = '" . $this->data['paymentData'][0]["ExpenseParentID"] . "' and EntityType != 'ExpTotal' and LocationID='" . $this->session->userdata('CompanyID') . "' and DeletedBy is NULL ");
			//$this->UniversalModel->getRecords(TABLE_PAYMENT,array('ExpenseParentID'=>$this->data['paymentData'][0]["ExpenseParentID"]));
			$i = 0;
			$lastpaydata = array();

			foreach ($allpay as $paydata) {
				$lastpaydata[$paydata["ID"]] = 0;
				$JobBasedataArr = $this->UniversalModel->getRecord(TABLE_JOB_BASE, array('EntityID' => $paydata['JobBaseEntityID']));
				//pr($JobBasedataArr);
				$infoJobRecord = $this->JobModel->getJob($JobBasedataArr->ID);
				$payarr[$i] = $paydata;
				$payarr[$i]["infoJobRecord"] = $infoJobRecord;
				$i++;
			}
			$this->data['paymentAllData'] = $payarr;
		}
		//pr($this->data['paymentData']);die();
		//pr($this->data['paymentData'][0]['CheckNum']);
		if (isset($this->data['paymentData'][0]['CheckNum'])) {
			$this->data['splitpaymentlist'] = $this->PaymentModel->getPaymentByCheckNum($this->data['paymentData'][0]['CheckNum']);

		}
		$checknumdata = $this->PaymentModel->getAllSplitCheckNum();

		foreach ($checknumdata as $checknum) {
			$this->data['splitCheckNumAllList'][] = $this->PaymentModel->getPaymentByCheckNum($checknum["CheckNum"], '', '', 1);
		}

		foreach ($checknumdata as $checknum) {
			$this->data['splitCheckNumAllListDROP'][] = $this->PaymentModel->getPaymentByCheckNum($checknum["CheckNum"], '', 1);
		}


		$infoJobRecord = $this->JobModel->getJob($this->data['paymentData'][0]['JobBaseID']);
		$this->data['infoJobRecord'] = $infoJobRecord;
		$jobID = $infoJobRecord[0]['JobID'];
		$getAssignedPerson = $this->JobModel->getAssignPersonByJobID($jobID);

		$this->data['getAssignedPerson'] = $getAssignedPerson;
		$this->form_validation->set_rules("payment_date", "Date", "trim|required");
		//$this->form_validation->set_rules("amount", "Amount", "trim|required|xss_clean");

		/* $organization    = $this->input->post('organization');
			  foreach($organization as $ind=>$val) {
				  $org  = $organization[$ind];
				  $this->form_validation->set_rules("organization[".$ind."]", "Organization", "trim|xss_clean|max_length[1]");
				  
			  } */

		$this->form_validation->set_rules("direction", "Direction", "trim|required");
		if ($this->input->post('payment_type') == PAYMENT_TYPE_CHECK) {
			$this->form_validation->set_rules("check", "Check", "trim|required");
		}

		$this->form_validation->set_rules("payment_type", "Payment Type", "trim|required");


		if ($this->form_validation->run() == FALSE) {

		} else {
			$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE, array('EntityID' => $this->data['paymentData'][0]['JobBaseEntityID']));
			$JobInfo = $this->UniversalModel->getRecord(TABLE_JOB, array('JobBaseID' => $JobBasedata->ID));

			if ($this->input->post('recipient_type') == COMPANY_ROLE_SALEPERSON) {
				$paymentEntityType = PAYMENT_ENTITY_TYPE_SALESPERSON;
				$entity_data = $this->UniversalModel->getRecord(TABLE_PERSON, array('ID' => $this->input->post('recipient')));
				$entity_data->EntityID = $this->input->post('recipient');
			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_MANAGER) {
				$paymentEntityType = PAYMENT_ENTITY_TYPE_MANAGER;
				$entity_data = $this->UniversalModel->getRecord(TABLE_PERSON, array('ID' => $this->input->post('recipient')));
				$entity_data->EntityID = $this->input->post('recipient');
			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_SUBCONTRACTOR) {
				$paymentEntityType = PAYMENT_ENTITY_TYPE_SUBCONTRACTOR;
				$entity_data = $this->UniversalModel->getRecord(TABLE_PERSON, array('ID' => $this->input->post('recipient')));
				$entity_data->EntityID = $this->input->post('recipient');
			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_INSURANCEADJUSTER) {
				$paymentEntityType = PAYMENT_ENTITY_TYPE_INSURENCE_ADJUSTOR;
				$entity_data = $this->UniversalModel->getRecord(TABLE_PERSON, array('ID' => $this->input->post('recipient')));
				$entity_data->EntityID = $this->input->post('recipient');
			} elseif ($this->input->post('recipient_type') == ROLE_VENDOR) {
				$paymentEntityType = PAYMENT_ENTITY_TYPE_VENDOR;
				$entity_data = $this->UniversalModel->getRecord(TABLE_VENDOR, array('ID' => $this->input->post('recipient')));
				$entity_data->EntityID = $this->input->post('recipient');
			} elseif ($this->input->post('recipient_type') == ROLE_MISCELLANEOUS) {
				$paymentEntityType = PAYMENT_ENTITY_TYPE_MISCELLAENOUS;
				// Update data in payment table	
				$recipitent = explode(',', $this->input->post('recipient'));
				$entityName = $recipitent[0];
				$entityData = array(
					'CreatedBy' => $UserId,
					'UpdatedBy' => $UserId
				);
				$entityName = $this->input->post('recipient');

				if (isset($recipitent[1]) && $recipitent[1] != '') {
					$entity = $recipitent[1];
				} else {
					$entity = $this->UniversalModel->save(TABLE_ENTITY, $entityData);
				}
				$entity_data = (object) array('EntityID' => $entity);

				//pr($entity_data);die();

				/* 
							$miscellaneousData= array(
								'Name'=>$entityName,							
								'EntityID'=>$entity,
								'CreatedBy'=>$UserId,							
								'UpdatedBy'=>$UserId
							);
							
							if($this->input->post('paymentMiscellaneousID')) {
								$this->UniversalModel->save(TABLE_MISCELLANEOUS,$miscellaneousData ,'ID',		$this->input->post('paymentMiscellaneousID'));
								$miscellaneous_id = $this->input->post('paymentMiscellaneousID');
							}else {	
								$miscellaneousData['CompanyID']= $this->session->userdata('CompanyID');
								$miscellaneous_id =	$this->UniversalModel->save(TABLE_MISCELLANEOUS,$miscellaneousData);
							}
							$entity_data = $this->UniversalModel->getRecord(TABLE_MISCELLANEOUS,array('ID' => $miscellaneous_id)); */
			} else {
				$paymentEntityType = PAYMENT_ENTITY_TYPE_CLIENT;
				$entity_data = $this->UniversalModel->getRecord(TABLE_CLIENT, array('ID' => $JobInfo->ClientID));
				//$entity_data->EntityID = $this->input->post('recipient');
			}
			// Update data in payment table
			/* $PaymentAmount = str_replace("$",'',trim($this->input->post('amount')));
					 $PaymentAmount = str_replace(",",'',trim($PaymentAmount));
					 if($this->input->post('return_amount') && $this->input->post('return_amount') == 'on'){
						 $PaymentAmount = '-'.$PaymentAmount;
					 } */

			$ExpenseParentID = null;
			//print_r($_POST["amount"]);

			if (count($_POST["amount"]) > 1) {
				$ExpenseParentIDarr = $this->UniversalModel->getRecord(TABLE_PAYMENT, array('ID' => $payment_id));
				//print_r($ExpenseParentIDarr);
				$ExpenseParentID = $ExpenseParentIDarr->ExpenseParentID;

				if ($ExpenseParentID == 0 || $ExpenseParentID == NULL) {
					$ExpenseParentIDarr = $this->UniversalModel->getRecord(TABLE_PAYMENT, null, array('ExpenseParentID', 'desc'));
					//print_r($ExpenseParentIDarr);
					$ExpenseParentID = $ExpenseParentIDarr->ExpenseParentID;
					$ExpenseParentID = $ExpenseParentID + 1;
				}
			}

			$mainentitytype = $paymentEntityType;

			$totalamt = 0;
			$mainpaycatid = '';
			if (!empty($_POST["amount"])) {
				foreach ($_POST["amount"] as $keys => $amtdata) {



					if (is_array($amtdata)) {
						$thisamount = reset($amtdata);
						$jobbsId = key($amtdata);
					} else {
						$thisamount = $amtdata;
					}

					$paymentid = $_POST["addamount"][$keys][$jobbsId];

					if ($paymentid != '' && count($_POST["amount"]) == 1) {
						$ExpenseParentIDarr_del = $this->UniversalModel->getRecord(TABLE_PAYMENT, array('ID' => $paymentid));
						//print_r($ExpenseParentIDarr);
						$ExpenseParentID_del = $ExpenseParentIDarr_del->ExpenseParentID;
						$this->UniversalModel->deleteRecord(TABLE_PAYMENT, array('ExpenseParentID' => $ExpenseParentID_del, 'EntityType' => 'ExpTotal'));
					}

					//pr($paymentid);

					$paymentcat = $this->input->post('Account_id');

					$paycatnum = explode('_', $paymentcat[$keys][$jobbsId]);

					if (isset($paycatnum[1]) && $paycatnum[1] != '') {
						$payment_category_number = $paycatnum[1];
						$paymentEntityType = $paycatnum[0];
						//pr($paycatnum);die();
					} elseif (isset($paycatnum[0]) && ($paycatnum[0] == '50001.000001' || $paycatnum[0] == '60010.000001')) {
						$paymentEntityType = PAYMENT_ENTITY_TYPE_VENDOR;
						$payment_category_number = $paycatnum[0];
					} else {
						$paymentEntityType = '';
						$payment_category_number = $paycatnum[0];
					}

					if (array_key_exists($paymentid, $lastpaydata)) {
						unset($lastpaydata[$paymentid]);
					}


					$PaymentAmount = str_replace("$", '', trim($thisamount));
					$PaymentAmount = str_replace(",", '', trim($PaymentAmount));

					$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE, array('ID' => $jobbsId));


					$this->data['PaymentUpdate'] = array(
						'LocationID' => $this->session->userdata('CompanyID'),
						'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date'))),
						'Amount' => $PaymentAmount,
						'JobBaseEntityID' => $JobBasedata->EntityID,
						'CheckNum' => $this->input->post('check'),
						'PaymentTypeID' => $this->input->post('payment_type'),
						'Note' => $this->input->post('note'),
						'payment_category' => $payment_category_number,
						'return_amount' => $this->input->post('return_amount'),

						'EntityID' => $entity_data->EntityID,
						'CreatedBy' => $UserId,
						'UpdatedBy' => $UserId,
						'ExpenseParentID' => $ExpenseParentID
					);

					if ($paymentEntityType != '') {
						$this->data['PaymentUpdate']["EntityType"] = $paymentEntityType;

					}
					//pr($this->data['PaymentUpdate']);die();


					/* if($paymentEntityType != PAYMENT_ENTITY_TYPE_CLIENT && !in_array($payment_category_number,array('50002.000001','50002.000001','60018.000001','50007.000001','60010.000001','50001.000001'))){} */
					//$this->data['PaymentUpdate']["EntityType"] = PAYMENT_ENTITY_TYPE_MISCELLAENOUS;
					//$this->data['PaymentUpdate']["EntityType"] = $paymentEntityType;


					//pr($this->data['PaymentUpdate']); die();

					if ($mainpaycatid == '') {
						$mainpaycatid = $this->data['PaymentUpdate']["payment_category"];
					}

					//save 10 for refund
					if (isset($_POST["refund"][$keys][$jobbsId]) && $_POST["refund"][$keys][$jobbsId] == 1) {
						$this->data['PaymentUpdate']["TransactionType"] = 10;
						$totalamt -= $PaymentAmount;
					} else {
						$this->data['PaymentUpdate']["TransactionType"] = NULL;
						$totalamt += $PaymentAmount;
					}


					if (!empty($entity_data->EntityID)) {
						$this->data['PaymentUpdate']['EntityID'] = $entity_data->EntityID;
					}
					$payment_account_id = $this->input->post('Account_id');
					if (empty($payment_account_id)) {
						unset($this->data['PaymentUpdate']['CategoryID']);
					}

					$curdata = $this->UniversalModel->getRecord(TABLE_PAYMENT, array('ID' => $payment_id));

					$DEPdata = $this->UniversalModel->getRecord(TABLE_PAYMENT, array('ParentID' => $curdata->ParentID, 'EntityType' => 'DEP'));

					if (isset($DEPdata->ID) && $DEPdata->ID > 0) {


						$sumamountdata = $PaymentAmount - $curdata->Amount;
						$sumamountdata = $DEPdata->Amount + $sumamountdata;

						$depPay = array('Amount' => $sumamountdata);
						$this->PaymentModel->savePayment(TABLE_PAYMENT, $depPay, 'ID', $DEPdata->ID);
					}

					//if(isset($paydata->ID) && $paydata->ID>0)
					/* if($paymentid==0 && isset($paydata->ID) && $paydata->ID>0){
							 $paymentid = $payment_id;
							 } */

					if (isset($paymentid) && $paymentid > 0) {
						$lastpaymentid = $payment = $this->PaymentModel->savePayment(TABLE_PAYMENT, $this->data['PaymentUpdate'], 'ID', $paymentid);
					} else {
						$lastpaymentid = $payment = $this->PaymentModel->savePayment(TABLE_PAYMENT, $this->data['PaymentUpdate']);
					}

				}
			}
			if (!empty($lastpaydata)) {
				foreach ($lastpaydata as $pid => $pvalue) {
					$this->UniversalModel->deleteRecord(TABLE_PAYMENT, array('ID' => $pid));
				}
			}

			if (count($_POST["amount"]) > 1) {


				/* $this->db->from(TABLE_PAYMENT);
							   $this->db->order_by("SplitCheckParentID", "DESC");
							   $this->db->limit(1);
							   $query = $this->db->get(); 
							   $parentsplit =  $query->result();
							   $parentsplitid = $parentsplit[0]->SplitCheckParentID;
							   if($parentsplitid>0){
							   $parentsplitid++;
							   }else{
							   $parentsplitid = 1;
							   } */

				$paymentSplitDataInsert = array(
					'LocationID' => $this->session->userdata('CompanyID'),
					'Date' => date($this->config->item('sitedatedbrev'), strtotime($this->input->post('payment_date'))),
					'Amount' => $totalamt,
					'EntityType' => 'ExpTotal',
					'CheckNum' => $this->input->post('check'),
					'PaymentTypeID' => $this->input->post('payment_type'),
					'Note' => $this->input->post('note'),
					'EntityID' => $entity_data->EntityID,
					'payment_category' => $mainpaycatid,
					'CreatedBy' => $UserId,
					'UpdatedBy' => $UserId,
					'ExpenseParentID' => $ExpenseParentID
				);

				$splitdata = $this->UniversalModel->getRecord(TABLE_PAYMENT, array('EntityType' => 'ExpTotal', 'ExpenseParentID' => $ExpenseParentID));

				if (isset($splitdata->ID) && $splitdata->ID != '') {

					$lastpaymentid = $this->PaymentModel->savePayment(TABLE_PAYMENT, $paymentSplitDataInsert, 'ID', $splitdata->ID);

				} else {

					$lastpaymentid = $this->PaymentModel->savePayment(TABLE_PAYMENT, $paymentSplitDataInsert);

				}

			} else {

				$this->UniversalModel->deleteRecord(TABLE_PAYMENT, array('EntityType' => 'ExpTotal', 'ExpenseParentID' => $ExpenseParentID));

			}



			$this->session->set_flashdata("message", "Payment updated successfully!");
			// Save Company Activity
			$activity_action = 'Updated';
			if ($this->input->post('recipient_type') == COMPANY_ROLE_SALEPERSON) {
				$activity_object = 'Sales payments';
				$activity_type = ACTIVITY_TYPE_SALES_PAYMENT;
			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_MANAGER) {
			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_MANAGER) {
				$activity_object = 'Manager payments';
				$activity_type = ACTIVITY_TYPE_MANAGER_PAYMENT;
			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_SUBCONTRACTOR) {
				$activity_object = 'Labor/sub payments';
				$activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;
			} elseif ($this->input->post('recipient_type') == COMPANY_ROLE_INSURANCEADJUSTER) {
				$activity_object = 'Labor/sub payments';
				$activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;
			} elseif ($this->input->post('recipient_type') == ROLE_VENDOR) {
				$activity_object = 'Material payments';
				$activity_type = ACTIVITY_TYPE_MATERIAL_PAYMENT;
			} elseif ($this->input->post('recipient_type') == ROLE_MISCELLANEOUS) {
				$activity_object = 'Micellaneous payments';
				$activity_type = ACTIVITY_TYPE_MISCELLANEOUS_PAYMENT;
			} else {
				$activity_object = 'Client payments';
				$activity_action = 'Updated';
				$activity_type = ACTIVITY_TYPE_CLIENTS_PAYMENT;
			}
			$activity_object_id = $payment_id;
			$this->saveCompanyActivity($activity_type, $activity_action, $activity_object, $activity_object_id);
			// end Save Company Activity
			$pageview = $this->input->get('from');

			$dataPayment = array();
			$dataPayment['payment_id'] = $lastpaymentid;
			echo json_encode($dataPayment);
			die;


			/* if($pageview!="") {
						 redirect('view-job/'.$JobBasedata->ID, 'refresh');
					 }else {
						 redirect('jobs', 'refresh');
					 } */
		}
		$this->data['payment_id'] = $payment_id;
		$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE, array());
		$this->data['title'] = $title;
		//$this->load->view('jobpayment/edit',$this->data);
		$this->load->view('jobpayment/addFromJobView', $this->data);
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
		$pageFrom = $this->input->get('param');
		if ($pageFrom == COMPANY_ROLE_SALEPERSON) {
			if (check_privileges('edit-sales-rep-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == COMPANY_ROLE_MANAGER) {
			if (check_privileges('edit-manager-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == ROLE_MISCELLANEOUS) {
			if (check_privileges('edit-miscellaneous-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == COMPANY_ROLE_SUBCONTRACTOR) {
			if (check_privileges('delete-labor-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == ROLE_CLIENT) {
			if (check_privileges('delete-client-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} elseif ($pageFrom == ROLE_VENDOR) {
			if (check_privileges('delete-material-payment') == false) {
				redirect("dashboard/nopermisson");
			}
		} else {
		}
		if ($payment_id) {
			$UserId = $this->session->userdata('user_id');


			$curdata = $this->UniversalModel->getRecord(TABLE_PAYMENT, array('ID' => $payment_id));
			$DEPdata = $this->UniversalModel->getRecord(TABLE_PAYMENT, array('ParentID' => $curdata->ParentID, 'EntityType' => 'DEP'));

			if (isset($DEPdata->ID) && $DEPdata->ID > 0) {
				$sumamountdata = $DEPdata->Amount - $curdata->Amount;
				$depPay = array('Amount' => $sumamountdata);
				$this->PaymentModel->savePayment(TABLE_PAYMENT, $depPay, 'ID', $DEPdata->ID);
			}


			/* $PaymentData['DeletedAt']= date("m-d-Y H:i:s");
						$PaymentData['DeletedBy']= $UserId;
						$paymentDetail = $this->PaymentModel->getPaymentsById('',$payment_id);
						$this->UniversalModel->save(TABLE_PAYMENT,$PaymentData,"ID",$payment_id); */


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

				/* $SPLITPaymentAmount = $splitdatadata->Amount-$paydata->Amount;
							   
							   $paymentSplitDataInsert = array(
								   'Amount'=>	$SPLITPaymentAmount,
							   );
							   $this->PaymentModel->savePayment(TABLE_PAYMENT,$paymentSplitDataInsert,'ID',$splitdatadata->ID); */

			}


			// Save Company Activity
			$activity_action = 'Deleted';
			if ($pageFrom == COMPANY_ROLE_SALEPERSON) {
				$activity_object = 'Sales payments';
				$activity_type = ACTIVITY_TYPE_SALES_PAYMENT;
			} elseif ($pageFrom == COMPANY_ROLE_MANAGER) {
				$activity_object = 'Manager payments';
				$activity_type = ACTIVITY_TYPE_MANAGER_PAYMENT;
			} elseif ($pageFrom == COMPANY_ROLE_SUBCONTRACTOR) {
				$activity_object = 'Labor/sub payments';
				$activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;
			} elseif ($pageFrom == COMPANY_ROLE_INSURANCEADJUSTER) {
				$activity_object = 'Labor/sub payments';
				$activity_type = ACTIVITY_TYPE_LABORSUB_PAYMENT;
			} elseif ($pageFrom == ROLE_VENDOR) {
				$activity_object = 'Material payments';
				$activity_type = ACTIVITY_TYPE_MATERIAL_PAYMENT;
			} elseif ($pageFrom == ROLE_MISCELLANEOUS) {
				$activity_object = 'Micellaneous payments';
				$activity_type = ACTIVITY_TYPE_MISCELLANEOUS_PAYMENT;
			} elseif ($pageFrom == ROLE_CLIENT) {
				$activity_object = 'Client payments';
				$activity_action = 'deleted';
				$activity_type = ACTIVITY_TYPE_CLIENTS_PAYMENT;
			}
			$activity_object_id = $payment_id;
			$this->saveCompanyActivity($activity_type, $activity_action, $activity_object, $activity_object_id);
			// end Save Company Activity
			$this->session->set_flashdata('message', 'Payment deleted successfully');
			$pageview = $this->input->get('from');
			if ($pageview != "") {
				redirect('view-job/' . $paymentDetail[0]['JobBaseID'], 'refresh');
			} else {
				redirect('jobs', 'refresh');
			}
		} else {
			$this->session->set_flashdata('message', 'Payment not exist!');
			redirect('payments', 'refresh');
		}
	}


	public function delete_spilit_payment($payment_id = '')
	{
		$where = array('PaymentID' => $payment_id);
		$this->db->where($where);
		$res = $this->db->delete('payment_splitcheck');
		//echo $this->db->last_query();

		if (isset($_GET["paymentalso"]) && $_GET["paymentalso"] == 'yes') {
			$this->delete($payment_id);
		}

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
			//pr($SearchRecords);die;
			foreach ($SearchRecords as $record) {
				if ($record['ClientName'] != "") {
					$data[$i]['Name'] = htmlspecialchars_decode($record['ClientName']);
				} elseif ($record['PeopleName'] != "") {
					$data[$i]['Name'] = htmlspecialchars_decode($record['PeopleName']);
				} elseif ($record['VendorName'] != "") {
					$data[$i]['Name'] = htmlspecialchars_decode($record['VendorName']);
				}
				//$data[$i]['JobNumber'] =  htmlspecialchars_decode($record['JobNumber']);
				$i++;
			}
			echo json_encode($data);
		}
	}
	/**
	 * Function Name -  check_withdraw_amount()
	 * Function Description - Draw Amount
	 */
	public function check_withdraw_amount($job_id)
	{
		$this->load->model('JobModel', 'JobModel');
		$SalespersonTotalPayment = 0;
		$ClientTotalPayment = 0;
		$JobRecord = $this->JobModel->getJobBaseInfo($job_id);
		$ClientPayment = $this->JobModel->getClientPayment($JobRecord[0]['EntityID']);
		$SalesRepPayment = $this->JobModel->getSalesRepPayment($JobRecord[0]['EntityID']);
		// View Job	
		$VendorPayment = $this->JobModel->getVendorPayment($JobRecord[0]['EntityID']);
		$MiscellaneousPayment = $this->JobModel->getMiscellaneousPayment($JobRecord[0]['EntityID']);
		$SubContractorPayment = $this->JobModel->getSubContractorPayment($JobRecord[0]['EntityID']);
		$ManagerPayment = $this->JobModel->getManagerPayment($JobRecord[0]['EntityID']);
		$InsuranceAdjustorPayment = $this->JobModel->getInsuranceAdjustorPayment($JobRecord[0]['EntityID']);
		$this->data['ClientPayment'] = $ClientPayment;
		$this->data['VendorPayment'] = $VendorPayment;
		$this->data['MiscellaneousPayment'] = $MiscellaneousPayment;
		$this->data['SubContractorPayment'] = $SubContractorPayment;
		$this->data['ManagerPayment'] = $ManagerPayment;
		$this->data['SalesRepPayment'] = $SalesRepPayment;
		$this->data['InsuranceAdjustorPayment'] = $InsuranceAdjustorPayment;
		// Calculation			
		$ClientTotalPayment = 0;
		$VendorTotalPayment = 0;
		$SubContractorTotalPayment = 0;
		$ManagerTotalPayment = 0;
		$SalespersonTotalPayment = 0;
		$InsuranceAdjustorTotalPayment = 0;
		$MiscellaneousPaymentTotal = 0;

		if (isset($MiscellaneousPayment) && $MiscellaneousPayment != "") {
			foreach ($MiscellaneousPayment as $payment) {
				$MiscellaneousPaymentTotal += $payment['Amount'];
			}
		}
		if (isset($ClientPayment) && $ClientPayment != "") {
			foreach ($ClientPayment as $payment) {
				$ClientTotalPayment += $payment['Amount'];
			}
		}
		if (isset($VendorPayment) && $VendorPayment != "") {
			foreach ($VendorPayment as $payment) {
				$VendorTotalPayment += $payment['Amount'];
			}
		}
		if (isset($InsuranceAdjustorPayment) && $InsuranceAdjustorPayment != "") {
			foreach ($InsuranceAdjustorPayment as $payment) {
				$InsuranceAdjustorTotalPayment += $payment['Amount'];
			}
		}
		if (isset($SubContractorPayment) && $SubContractorPayment != "") {
			foreach ($SubContractorPayment as $payment) {
				$SubContractorTotalPayment += $payment['Amount'];
			}
		}
		if (isset($ManagerPayment) && $ManagerPayment != "") {
			foreach ($ManagerPayment as $payment) {
				$ManagerTotalPayment += $payment['Amount'];
			}
		}
		if (isset($SalesRepPayment) && $SalesRepPayment != "") {
			foreach ($SalesRepPayment as $payment) {
				$SalespersonTotalPayment += $payment['Amount'];
			}
		}

		$FlatCommOnProfit = $JobRecord[0]['FlatCommOnProfit'];
		$FlatCommOnGross = $JobRecord[0]['FlatCommOnGross'];
		$FlatDrawOnClientPayments = $JobRecord[0]['FlatDrawOnClientPayments'];
		$FlatDrawOnContractAmount = $JobRecord[0]['FlatDrawOnContractAmount'];
		$FlatOverheadCosts = $JobRecord[0]['FlatOverheadCosts'];

		$MaterialPercentage = 0;
		$LaborPercentage = 0;
		$PermitPercentage = 0;
		$officeCostPercentage = 0;
		$TotalJobExpensesPercentage = 0;
		$GrossJobProfitPercentage = 0;
		$ManagementCommissionPercentage = 0;
		$TotalRepCommissionPercentage = 0;
		$AvailableDrawAmountnPercentage = 0;
		$CommissionBalanceDueRepPercentage = 0;
		$SubContractorTotalPayment = $SubContractorTotalPayment + $InsuranceAdjustorTotalPayment;
		$Collected = '0.00';
		$officeCost = '0.00';
		$officeCostPercentage = '0.00';
		$GrossJobProfit = 0;
		$GrossJobProfitPercentage = '0.00';
		$CompanyOverhead = '0';
		$LaborPercentage = '0.00';
		$MaterialPercentage = '0.00';
		$CompanyOverheadPercentage = '0.00';
		$TotalRepCommissionJob = 0;
		$TotalCommissionPercentage = '0';
		if ($ClientTotalPayment != "0") {
			$Collected = ($ClientTotalPayment / $JobRecord[0]['ContractAmount']) * 100;
		}
		$ContractBalance = ($JobRecord[0]['ContractAmount'] - $ClientTotalPayment);
		$ContractBalanceDifference = 0;
		if ($Collected != "0") {
			$ContractBalanceDifference = 100 - $Collected;
		}


		if ($ContractBalance > 0) {
			$ContractBalance = $ContractBalance;
		} else {
			$ContractBalance = '0.00';
		}

		if ($ClientTotalPayment != '0' && $SubContractorTotalPayment != "0") {
			$LaborPercentage = ($SubContractorTotalPayment / $ClientTotalPayment) * 100;
		}

		if ($ClientTotalPayment != '0' && $VendorTotalPayment != "0") {
			$MaterialPercentage = ($VendorTotalPayment / $ClientTotalPayment) * 100;
		}

		if ($ClientTotalPayment != "0") {

			$officeCost = ($ClientTotalPayment * ($JobRecord[0]['OverheadCosts']) / 100);

		}
		if ($ClientTotalPayment != '0' && $officeCost != "0") {
			$officeCostPercentage = ($officeCost / $ClientTotalPayment) * 100;
		}

		$TotalJobExpenses = $VendorTotalPayment + $SubContractorTotalPayment + $MiscellaneousPaymentTotal + $officeCost;
		if ($ClientTotalPayment != '0' && $TotalJobExpenses != "0") {
			$TotalJobExpensesPercentage = ($TotalJobExpenses / $ClientTotalPayment) * 100;
		}



		$TotalRepCommission = 0;
		if ($ClientTotalPayment != 0) {
			$GrossJobProfit = $ClientTotalPayment - $TotalJobExpenses;
			$ManagementCommissionJob = $GrossJobProfit * $JobRecord[0]['ManagementFee'] / 100;
			$GrossJobProfitPercentage = ($GrossJobProfit / $ClientTotalPayment) * 100;

			$CompanyOverhead = ($ClientTotalPayment * ($JobRecord[0]['OverheadCosts']) / 100);
			$CompanyOverhead += $FlatOverheadCosts;
			if ($CompanyOverhead != "0") {
				$CompanyOverheadPercentage = ($CompanyOverhead / $ClientTotalPayment) * 100;
			}

			/*$TotalRepCommissionJob =    ($GrossJobProfit *$JobRecord[0]['CommissionOnProfit'] + $ClientTotalPayment * $JobRecord[0]['CommissionOnGross'])/100;
						   $TotalRepCommission =   ($GrossJobProfit *$JobRecord[0]['CommissionOnProfit'] + $ClientTotalPayment * $JobRecord[0]['CommissionOnGross'])/100;
						   $TotalRepCommissionPercentage = ($TotalRepCommission/$ClientTotalPayment)*100; */
			$TotalRepCommission = (($GrossJobProfit * $JobRecord[0]['CommissionOnProfit'] + $ClientTotalPayment * $JobRecord[0]['CommissionOnGross']) / 100) + ($JobRecord[0]['FlatCommOnGross'] + $JobRecord[0]['FlatCommOnGross']);
			$TotalRepCommissionJob = $TotalRepCommission;
			$TotalJobCommissions = $TotalRepCommissionJob + $ManagementCommissionJob;
			$TotalCommissionPercentage = ($TotalJobCommissions / $ClientTotalPayment) * 100;
			$CompanyShareProfit = $GrossJobProfit - $TotalJobCommissions;
			$TotalCompanyJobProfit = $CompanyShareProfit + $CompanyOverhead;
		}
		$CommissionPaid = 0;
		if ($SalespersonTotalPayment != 0) {
			$CommissionPaid = ($SalespersonTotalPayment);
		}
		$CommissionBalanceDueRep = 0;
		if ($TotalRepCommission != '0') {
			$CommissionBalanceDueRep = $TotalRepCommission - $SalespersonTotalPayment;
			if ($CommissionBalanceDueRep > 0) {
				$CommissionBalanceDueRep = $CommissionBalanceDueRep;
			} else {
				$CommissionBalanceDueRep = '0.00';
			}
		} else {
			$CommissionBalanceDueRep = '0.00';
		}

		if ($ClientTotalPayment != '0') {
			$CommissionBalanceDueRepPercentage = ($CommissionBalanceDueRep / $ClientTotalPayment) * 100;
		}

		/*if( round($CommissionBalanceDueRep,2) <= 0 || $SalespersonTotalPayment > ((($ClientTotalPayment * $JobRecord[0]['DrawOnClientPayments']) + ($JobRecord[0]['ContractAmount'] * $JobRecord[0]['DrawOnContractAmount']))/100)) {
						
							$AvailableDrawAmount = '0.00';  
							
					}else {
							$AvailableDrawAmount = ((($ClientTotalPayment * $JobRecord[0]['DrawOnClientPayments']) + ($JobRecord[0]['ContractAmount'] * $JobRecord[0]['DrawOnContractAmount']) )/100) - $SalespersonTotalPayment;    
					} */

		$AvailableDrawAmount = ((($ClientTotalPayment * $JobRecord[0]['DrawOnClientPayments']) + ($JobRecord[0]['ContractAmount'] * $JobRecord[0]['DrawOnContractAmount'])) / 100) + ($JobRecord[0]['FlatDrawOnClientPayments'] + $JobRecord[0]['FlatDrawOnContractAmount']) - $SalespersonTotalPayment;

		if ($AvailableDrawAmount <= 0) {
			$AvailableDrawAmount = '0.00';
		}

		if ($ClientTotalPayment != '0') {
			$AvailableDrawAmountnPercentage = ($AvailableDrawAmount / $ClientTotalPayment) * 100;
		}
		$ManagementCommission = $GrossJobProfit * $JobRecord[0]['ManagementFee'] / 100;
		if ($ClientTotalPayment != '0') {
			$ManagementCommissionPercentage = ($ManagementCommission / $ClientTotalPayment) * 100;
		}


		$this->data['MaterialPercentage'] = $MaterialPercentage;

		$this->data['LaborPercentage'] = $LaborPercentage;
		$this->data['PermitPercentage'] = $PermitPercentage;
		$this->data['officeCostPercentage'] = $officeCostPercentage;
		$this->data['TotalJobExpensesPercentage'] = $TotalJobExpensesPercentage;
		$this->data['GrossJobProfitPercentage'] = $GrossJobProfitPercentage;
		$this->data['ManagementCommissionPercentage'] = $ManagementCommissionPercentage;
		$this->data['TotalRepCommissionPercentage'] = $TotalRepCommissionPercentage;
		$this->data['AvailableDrawAmountnPercentage'] = $AvailableDrawAmountnPercentage;
		$this->data['CommissionBalanceDueRepPercentage'] = $CommissionBalanceDueRepPercentage;
		$this->data['SubContractorTotalPayment'] = $SubContractorTotalPayment;
		$this->data['SalespersonTotalPayment'] = $SalespersonTotalPayment;
		$this->data['ManagerTotalPayment'] = $ManagerTotalPayment;
		$this->data['MiscellaneousPaymentTotal'] = $MiscellaneousPaymentTotal;

		$this->data['InsuranceAdjustorTotalPayment'] = $InsuranceAdjustorTotalPayment;
		$this->data['VendorTotalPayment'] = $VendorTotalPayment;
		$this->data['ClientTotalPayment'] = $ClientTotalPayment;
		$this->data['officeCost'] = $officeCost;
		$this->data['officeCostPercentage'] = $officeCostPercentage;
		$this->data['ContractBalance'] = $ContractBalance;
		$this->data['MaterialPercentage'] = $MaterialPercentage;
		$this->data['LaborPercentage'] = $LaborPercentage;
		$this->data['Collected'] = $Collected;
		$this->data['TotalJobExpenses'] = $TotalJobExpenses;
		$this->data['TotalJobExpensesPercentage'] = $TotalJobExpensesPercentage;
		$this->data['GrossJobProfit'] = $GrossJobProfit;
		$this->data['GrossJobProfitPercentage'] = $GrossJobProfitPercentage;
		$this->data['CompanyOverhead'] = $CompanyOverhead;
		$this->data['CompanyOverheadPercentage'] = $CompanyOverheadPercentage;
		$this->data['TotalJobCommissions'] = $TotalJobCommissions;
		$this->data['TotalCommissionPercentage'] = $TotalCommissionPercentage;
		$this->data['CompanyShareProfit'] = $CompanyShareProfit;
		$this->data['TotalCompanyJobProfit'] = $TotalCompanyJobProfit;
		$this->data['TotalRepCommission'] = $TotalRepCommission;
		$this->data['TotalRepCommissionPercentage'] = $TotalRepCommissionPercentage;
		$this->data['CommissionPaid'] = $CommissionPaid;
		$this->data['CommissionBalanceDueRep'] = $CommissionBalanceDueRep;
		$this->data['CommissionBalanceDueRepPercentage'] = $CommissionBalanceDueRepPercentage;
		$this->data['AvailableDrawAmount'] = $AvailableDrawAmount;
		$this->data['AvailableDrawAmountnPercentage'] = $AvailableDrawAmountnPercentage;
		$this->data['ManagementCommission'] = $ManagementCommission;
		$this->data['ManagementCommissionPercentage'] = $ManagementCommissionPercentage;

		// End JOb		
		$this->data['DefaultSalePersonDrawAmount'] = number_format($AvailableDrawAmount, 2);
	}
	/**
	 * Function Name -  sales_person_autocomplete()
	 * Function Description - Search Sales Person Auto Complete
	 */
	public function sales_person_autocomplete()
	{
		if ($this->input->post('sales_person_name')) {
			$searchData = array();
			$data = array();
			$searchData['sales_person_name'] = $this->input->post('sales_person_name');
			$SearchRecords = $this->PaymentModel->searchSalesPerson($searchData, 0, AUTO_COMPLETE_MAX);
			$i = 0;
			foreach ($SearchRecords as $record) {
				$data[$i]['PersonName'] = htmlspecialchars_decode($record['PersonName']);
				$data[$i]['PersonID'] = htmlspecialchars_decode($record['PersonID']);
				$data[$i]['PersonEntityID'] = htmlspecialchars_decode($record['EntityID']);
				$i++;
			}
			echo json_encode($data);
		}
	}

	//get html according to type of payment
	function getPaymentTypeHtml()
	{
		$this->data = array();
		$post = $this->input->post();
		$this->data['type'] = $post['type'];
		$this->data['action'] = $post['action'];
		$this->data['PaymentType'] = $this->PaymentModel->getpaymentType($pageFrom);
		$this->data['AccountOption'] = $this->PaymentModel->accountInfoView();
		$this->data['vendor'] = $this->PaymentModel->getVendors();

		$this->load->view('jobpayment/jobviewpayment', $this->data);
	}


}
/* End of file jobpayment.php */
/* Location: ./application/controllers/jobpayment.php */
