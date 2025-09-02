<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Invoices extends MY_Controller

{	

    public function __construct() {

        parent::__construct();



		parent::gettheme();

		parent::validateUserLogin();

		$this->load->model('ItemlistModel','ItemlistModel');
		$this->load->model('ItemlistCustomModel','ItemlistCustomModel');

		$this->load->model('CompanyModel','CompanyModel');

		$this->load->model('JobModel','JobModel');

		$this->load->model('PeopleModel','PeopleModel');

		$this->load->model('VendorModel','VendorModel');

		$this->load->model('ClientModel','ClientModel');

		$this->load->model('UserModel','UserModel');

		$this->load->model('InvoicecategoryModel','InvoicecategoryModel');

		$this->load->model('CustomStatementModel','CustomStatementModel');

		$this->load->helper('general');

		

		/*if($this->session->userdata('UserRoleID')!= USER_ROLE_ADMINISTRATOR) {

			redirect("dashboard/nopermisson");

		}*/
       

         /*
		 @added by ahan kumar
		 @Discription: check Privileges
		 */

        if(check_privileges('invoices-page')==false && check_privileges('estimates-page')==false ){

			redirect("dashboard/nopermisson");

		 }
    }



	public function valid_subtotal($subtotal){



		$subtotal = str_replace("$",'',trim($subtotal));

		$subtotal = str_replace(",",'',trim($subtotal));

        if($subtotal <= 0){

        	$this->form_validation->set_message('valid_subtotal', 'Subtotal should be greater than $0.00, Please add items.');

            return false;

        }else{

            return true;

        }

    }



	public function valid_invoiceNum($invoicenum){

        if(empty($invoicenum)){

        	$this->form_validation->set_message('valid_invoiceNum', 'Please generate Invoice Number first, by clicking "Save Invoice" button.');

            return false;

        }else{

            return true;

        }

    }



  public function valid_estimanteNum($invoicenum){

        if(empty($invoicenum)){

        	$this->form_validation->set_message('valid_estimanteNum', 'Please generate Estimate Number first, by clicking "Save Estimate" button.');

            return false;

        }else{

            return true;

        }

    }

	/*  

		@Developer: Ahan

		@Method: from jobmodel.php

		@Params: 

		@Creation Date: 12/8/2018

		@Description: add conditions related to estimates

	*/

	public function createInvoice($id=NULL, $invoice_id='')

	{
         /*
		 @added by ahan kumar
		 @Discription: check Privileges
		 */
		if($_GET['type'] == 'estimant'){
				if(check_privileges('add-estimate')==false){
					redirect("dashboard/nopermisson");
				}
		}else {
			if(check_privileges('add-invoice')==false){
					redirect("dashboard/nopermisson");
			}
		}
       

		$company_id = $this->session->userdata('CompanyID');

		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $company_id));

		$PhoneNumber = $this->CompanyModel->getCompanyPhoneNumber($CompanyData->ID);

		$this->data['CompanyPhoneNumbers'] = $PhoneNumber;

		$this->data['CompanyData'] = $CompanyData;

		$this->data['job_id'] = $id;

		$this->data['title'] = 'Invoice';

		//$this->data['recipitent_list'] = $this->UserModel->getCompanyKeyWithUsers($offset = '', $num = '',  $order_by = '', $postData = null, $company_id );

		//$JobRecord = $this->JobModel->getJob($id);

		//$jobID = isset($JobRecord[0]['JobID'])?$JobRecord[0]['JobID']:NULL;

		//$this->data['recipitent_list'] = $this->JobModel->getAssignPersonByJobID($jobID);

		

		#$this->data['action'] = 'add';

		$UserId = $this->session->userdata("user_id"); 

		$ItemRecords = $this->ItemlistModel->getItemsByUserId($UserId);

		$CompanyAddresses = $this->CompanyModel->getCompanyAddress($CompanyData->ID);

		$this->data['item_lists'] = $ItemRecords;

		$this->data['CompanyAddresses'] = $CompanyAddresses;

		if(!empty($id)){

			$infoJobRecord = $this->JobModel->getJob($id);

			$this->data['ClientsDetail'] = $this->ClientModel->getClientsDetail('',$infoJobRecord[0]['ClientID']);

			$this->data['infoJobRecord'] = $infoJobRecord?$infoJobRecord:NULL; 

			$this->data['recipitent_list'] = $this->JobModel->getAssignPersonByJobID($infoJobRecord[0]['JobID']);

		}else{

			$infoJobRecord = [];

			$this->data['ClientsDetail']=[];

			$this->data['infoJobRecord']=[];

			$this->data['recipitent_list'] = [];

		}

		//$this->form_validation->set_rules("billedto", "Billed To", "trim|required");

		
        $this->form_validation->set_rules("subtotal", "Subtotal", "trim|required");



		$recipitent_phone = '';

		$billedto = '';

		$date = '';

		$invoicenum = '';

		$recipitent_entity = '';

		$item = array();

		$amount = array();

		$code=array();

		$description=array();

		$qty=array();

		$per=array();

		$price=array();

		$note=$this->config->item('custom_statement_note');

		$tax=0.00;

		$discount ='';

		$previous_paid =0.00;

		$subtotal =0.00;



        if(!empty($invoice_id)){

			$invoiceData = $this->JobModel->getFullInvocieDataById($invoice_id);



        	if(!empty($invoiceData)){

	        	$recipitent_phone = $this->getPhoneNumber($invoiceData[0]['PersonID'],$call_type='function');

				$billedto = $invoiceData[0]['PersonID'];

				$date = mdate($this->config->item('dateFormatString'), strtotime($invoiceData[0]['Date']));

				$recipitent_entity = $invoiceData[0]['EntityID'];

				$item = array();

				$amount = array();

				$code=array();

				$description=array();

				$qty=array();

				$per=array();

				$price=array();

				$itemId = array();

				if(!empty($invoiceData)){

					foreach ($invoiceData as $ik => $iv) {

						$item[] = $ik+1;

						$amount[] = $iv['Amount'];

						$code[] = $iv['Code'];

						$description[] = $iv['Desc'];

						$qty[] = $iv['Qty'];

						$per[] = $iv['Per'];

						$price[] = $iv['Price'];

						if (!empty($iv['DefaultItemID'])) {
							$itemId[] = 'default_item_' . $iv['DefaultItemID'];
						} elseif (!empty($iv['CustomItemId'])) {
							$itemId[] = 'custom_item_' . $iv['CustomItemId'];
						} else {
							$itemId[] = null; // fallback if both are missing
						}

					}

				}

				$note=$invoiceData[0]['Note'];

				$tax=$invoiceData[0]['Tax'];

				$discount =$invoiceData[0]['Discount'];

				$previous_paid =$invoiceData[0]['Previous_Paid'];

				$subtotal =$invoiceData[0]['subtotal'];

        	}

        }

      	
		if ($_POST)

        {
        	$billedto = $this->input->post('billedto');

        	$recipitent_phone = $this->getPhoneNumber($billedto,$call_type='function');

            $person_details = $this->PeopleModel->getRecord(TABLE_PERSON,array('ID'=>$billedto));

            if(!empty($person_details->EntityID)){

            	$recipitent_entity =$person_details->EntityID;

            }else{

            	$recipitent_entity = '';

            }

			

            $code=$this->input->post('code');

            $date=$this->input->post('payment_date');

			$description=$this->input->post('description');

			$qty=$this->input->post('qty');

			$per=$this->input->post('per');			

			$note=$this->input->post('note');

			$tax=$this->input->post('tax');

			$amount=$this->input->post('amount');

			$discount =$this->input->post('discount');

			$previous_paid =$this->input->post('previous_paid');

			$subtotal =$this->input->post('subtotal');

			$item =$this->input->post('item');

			$price =$this->input->post('price');

			$invoicenum =$this->input->post('invoiceNum');

			$itemIdWithType = $this->input->post('itemIdWithType');

			$tax = str_replace("$",'',trim($tax));

			$tax = str_replace(",",'',trim($tax));

			$discount = str_replace("$",'',trim($discount));

			$discount = str_replace(",",'',trim($discount));

			$previous_paid = str_replace("$",'',trim($previous_paid));

			$previous_paid = str_replace(",",'',trim($previous_paid));

			$subtotal = str_replace("$",'',trim($subtotal));

			$subtotal = str_replace(",",'',trim($subtotal));



        }



        $this->data['recipitent_phone'] = $recipitent_phone;

        $this->data['recipitent_entity'] = $recipitent_entity;

        $this->data['date'] = $date;

        $this->data['item'] = $item;		

        $this->data['code'] = $code;

        $this->data['description'] = $description;

        $this->data['qty'] = $qty;

        $this->data['per'] = $per;

        $this->data['amount'] = $amount;

		$this->data['price'] = $price;

        $this->data['invoiceNum'] = $invoicenum;

        $this->data['billedto'] = $billedto;

        $this->data['subtotal'] = $subtotal;

        $this->data['discount'] = $discount;

        $this->data['tax'] = $tax;

        $this->data['previous_paid'] = $previous_paid;

        $this->data['note'] = $note;

		$this->data['itemId'] = $itemId;
		//Moved from jobs controller to save invoice

		if($this->form_validation->run() == false){



		}else{

			$InvoiceParentID=0;

            $InvoiceNumber =$this->input->post('invoiceNum');
            $InvoiceID =$this->input->post('invoiceID');
            

			if(isset($_GET['type']) && !empty($_GET['type']) && $_GET['type'] == 'estimant'){

			if($_POST['invoiceNum'] == ""){
			  $invoiceNum  = true;
			  $res = $this->generateInvoiceNumber($id,$invoiceNum,$_GET['type']);
			  $InvoiceID = $res['data'];
			  $InvoiceNumber  = $res['InvoiceNumber'];

			}

			}else{
			 if($_POST['invoiceNum'] == ""){
			     $invoiceNum  = true;
			     $res = $this->generateInvoiceNumber($id,$invoiceNum,$_GET['type']);
			     $InvoiceID = $res['data'];
			     $InvoiceNumber  = $res['InvoiceNumber'];
			  }
			}

		 

            

			

			$PaymentAmount = str_replace("$",'',trim($this->input->post('amount')));

			$PaymentAmount = str_replace(",",'',trim($PaymentAmount));

			

			$_price = str_replace("$",'',trim($price[0]));

			$_price = str_replace(",",'',trim($_price));



			$ii = 0;

			$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE,array('ID'=>$id));

			

			// Save Company Activity


         
			if(count($_POST["amount"]) > 0){

				
				$paymentSplitDataInsert = array(

					'LocationID'=>$this->session->userdata('CompanyID'),

					'JobBaseEntityID'=>$JobBasedata->EntityID,

					'Email'=>"",

					'Code'=>$code[0],

					'JobID'=>isset($infoJobRecord[0]['JOBID'])?$infoJobRecord[0]['JOBID']:NULL,

					'Date'=> date('Y-m-d',strtotime($this->input->post('payment_date'))),

					'Desc'=>$description[0],

					'Qty'=>	$qty[0],

					'Per'=>	$per[0],

					'Price'=>	$_price,

					'Amount'=>	$subtotal,

					'Note'=>	$note,

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId,

					'Tax'=>$tax,

					'Discount'=>$discount,

					'Previous_Paid'=>$previous_paid,

					'EntityID'=>!empty($recipitent_entity) ? $recipitent_entity : null,

					'EntityType'=>'InvoiceTotal',

					'InvoiceNumber'=>$InvoiceNumber,

					'InvoiceParentID'=>$InvoiceParentID

				);

				

				/*  

					@Developer: Ahan

					@Method: from invoices.php

					@Params: 

					@Creation Date: 1/31/2019

					@Description: condition for estimants

				*/					

				$type = isset($_GET['type']) ? $_GET['type'] : NULL;

				$lastinvoiceid = $this->JobModel->saveInvoice(TABLE_INVOICE,$paymentSplitDataInsert,'ID',$InvoiceID,$type);
			}



			if(isset($_POST["amount"]) && !empty($_POST["amount"]) ){

				foreach($_POST["amount"] as $keys => $amtdata){
					$PaymentAmount = str_replace("$",'',trim($amtdata));
					$PaymentAmount = str_replace(",",'',trim($PaymentAmount));
					$perr = str_replace("$",'',trim($per[$ii]));
					$perr = str_replace(",",'',trim($perr));
					$pricee = str_replace("$",'',trim($price[$ii]));
					$pricee = str_replace(",",'',trim($pricee));

					$default_item_id = null;
					$custom_item_id = null;
					if (!empty($itemIdWithType[$ii])) {
						$parts = explode('_', $itemIdWithType[$ii]);
						if (count($parts) === 3) {
							$typePrefix = $parts[0] . '_' . $parts[1]; // default_item or custom_item
							$itemId = intval($parts[2]);
							if ($typePrefix === 'default_item') {
								$default_item_id = $itemId;
							} else if ($typePrefix === 'custom_item') {
								$custom_item_id = $itemId;
							}
						}
					}

					$invoiceDataInsert = array(	

					'LocationID'=>$this->session->userdata('CompanyID'),

					'JobBaseEntityID'=>$JobBasedata->EntityID,

					'Email'=>"",

					'Code'=>$code[$ii],

					'JobID'=>isset($infoJobRecord[0]['JOBID'])?$infoJobRecord[0]['JOBID']:NULL,

					'Date'=> date('Y-m-d',strtotime($this->input->post('payment_date'))),

					'Desc'=>$description[$ii],

					'Qty'=>	$qty[$ii],

					'Per'=>	$perr,

					'Price'=>	$pricee,

					'Amount'=>	$PaymentAmount,

					'Note'=>	$note,

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId,

					'Tax'=>$tax,

					'Discount'=>$discount,

					'Previous_Paid'=>$previous_paid,

					'EntityID'=>!empty($recipitent_entity) ? $recipitent_entity : null,

					'EntityType'=>'Invoice',

					'InvoiceNumber'=>$InvoiceNumber,

					'InvoiceParentID'=>$lastinvoiceid,

					'DefaultItemID' => $default_item_id,

                    'CustomItemId' => $custom_item_id

					);

					

					/*  

						@Developer: Ahan

						@Method: from invoices.php

						@Params: 

						@Creation Date: 1/31/2019

						@Description: condition for estimants

					*/	

					$type = isset($_GET['type']) ? $_GET['type'] : NULL;

					$lastinvoiceid2 =  $this->JobModel->saveInvoice(TABLE_INVOICE,$invoiceDataInsert,NULL,NULL,$type);

					$ii++;						

				}	

			}

			$_POST["option"] = 'sendemail';

			#$this->printinvoice($lastinvoiceid);

			//$this->emailInvoice();

			

			// end Save Company Activity

			$this->session->set_flashdata("message", "Invoice saved successfully!");



			 //added condiction for active tabs on job view page  ahan 11-07-2019

			if($_POST['submit_btn'] == 'save_n_close' && !empty($id)){

			

			    if($_GET['type'] =='estimant'){

                   redirect("view-job/".$id."?tab=estimantesjob",'refresh');

				}else{

                  redirect("view-job/".$id."?tab=invoicejob",'refresh');

			    }

			 }

            



           /*

            @added by ahan kumar

             @added on  22-07-2019

             @Description: added condiction for check save_n_print button click check

			 @save_n_print

			 */

            if($_POST['submit_btn'] == 'save_n_print' && !empty($id)){

             if($_GET['type'] =='estimant'){

                    redirect("invoices/print_pdf?invoice_id=".$lastinvoiceid."&job_id=".$id."&type=estimant",'refresh');

				}else{
                    redirect("invoices/print_pdf?invoice_id=".$lastinvoiceid."&job_id=".$id,'refresh');

			    }

            }





			 //added condiction for save estimate and Invoice  ahan 11-07-2019

            if(!empty($id)){

				if($_GET['type'] =='estimant'){

				  redirect("edit-invoice/".$id."/".$lastinvoiceid."/?type=estimant",'refresh');

				}else{

				  redirect("edit-invoice/".$id."/".$lastinvoiceid,'refresh');

				}

			}else if($_POST['submit_btn'] == 'save_n_close' && empty($id)){



				 redirect("payments/accounts","refresh");



			}else{
				redirect("create-invoice/".$id,'refresh');
			}

		}

		

		

		

		$user_id = $this->session->userdata("user_id"); 

		$conditionWhere = [];

		$conditionLike = [];		

		$this->data['CategoryRecords'] = $this->InvoicecategoryModel->getCategoriesById(array());

		
		$this->data['ItemRecords'] = $this->ItemlistModel->getItemsByUserId($user_id,$conditionWhere,$conditionLike);

		$this->data['UniqueMultiplier'] = $this->ItemlistModel->getUniqueMultipliersByUserId($user_id,$conditionWhere,$conditionLike);

		//add new tab for custom item list
		$this->data['ItemCustomRecords'] = $this->ItemlistCustomModel->getItemsByUserId($user_id,$conditionWhere,$conditionLike);
		
		//Showing category option while create custom category list
		$this->data['Categories'] = $this->UniversalModel->getRecords(TABLE_INVOICE_CATEGORY,array('DeletedBy' => NULL));

		$where_condition = array('company_id' => $company_id);

		$this->data['CustomStatements'] = $this->CustomStatementModel->getCustomStatements('custom_statements', $where_condition);

		

		// echo "<pre>";

		// print_r($this->data['CustomStatements']);

		// die;

		

		//$this->data['custom_statements'] = $this->load->view('invoices/custom-statements', '', true);		

		//echo '<pre>';print_r($this->data);die;

		

		/*  

			@Developer: Ahan

			@Method: from invoices.php

			@Params: 

			@Creation Date: 1/31/2019

			@Description: condition for estimants

		*/	

		if(isset($_GET['type']) && !empty($_GET['type']) && $_GET['type'] == 'estimant'){



			$this->data['title'] = 'Estimate';

			$this->data['formType'] = 'estimant';

			$this->load->view('invoices/create-estimant',$this->data);

		}else{

			$this->data['title'] = 'Invoice';

			$this->load->view('invoices/create-invoice',$this->data);

		}

		

	}
	 

	 
	

	

	public function getCustomStatements() {

		$company_id = $this->session->userdata('CompanyID');

		$where = array('company_id' => $company_id);

		$CustomStatements = $this->CustomStatementModel->getCustomStatements('custom_statements', $where);

		

		echo json_encode($CustomStatements);		

	}

	

	public function loadCustomStatements(){

		$user_id 		= $this->session->userdata("user_id"); 

		$title 			= $this->input->post('title');

		$message 		= $this->input->post('message');

		$id 			= !empty($this->input->post('id')) ? $this->input->post('id') : null;

		$company_id 	= $this->session->userdata('CompanyID');	

		$where 			= null;

		

		if($id){

			$data = array('title' => $title, 'message' => $message, 'updatedAt' => date('Y-m-d h:i:s'), 'updatedBy' => $user_id);

			$where = 'id';

		}else{

			$data = array('title' => $title, 'message' => $message, 'company_id' => $company_id, 'createdBy' => $user_id);

		}

		$checkMessageWhereCondition['message']=$message;

		$checkMessageWhereCondition['title']=$title;

		$checkMessageWhereCondition['company_id']=$company_id;

		

		if($this->CustomStatementModel->check('custom_statements', $checkMessageWhereCondition)){	

			if($this->CustomStatementModel->save('custom_statements', $data, $where, $id)){

				echo "Custom statement saved successfully.";

			}else{

				echo "Error Occurred. Try again later.";

			}

		}else{

			echo "Custom statement already exists.";

			die;

		}

		

	}	



	public function deleteCustomStatements(){

		$user_id 		= $this->session->userdata("user_id"); 	

		$id 			= $this->input->post('id');

		$company_id 	= $this->session->userdata('CompanyID');

		

		$data = array('deletedAt' => date('Y-m-d h:i:s'), 'deletedBy' => $user_id);



		$result = $this->CustomStatementModel->deleteCustomStatements('custom_statements', $id, $company_id, $data);



		if($result){

			echo "Custom statement deleted successfully.";

		}else{

			echo "Error Occurred. Try again later.";

		}	

	}	

	

	public function getItemsByCategory(){

		

		$conditionWhere = [];

		$conditionLike = [];



		$user_id = $this->session->userdata("user_id"); 		

		$_invoice_category_id = $this->input->post('invoice_category_id');

		$offset = $this->input->post('offset');

		

		// if(!empty(trim($this->input->post('invoice_item_search')))){

			// $conditionLike['item_list.Code'] = strip_tags($this->input->post('invoice_item_search'));

			// $conditionLike['item_list.Description'] = strip_tags($this->input->post('invoice_item_search'));

		// }	

		

		if(empty($offset)){

			$offset = null;

		}	

		

		if(!empty($_invoice_category_id)){

			$conditionWhere['item_list.CategoryID'] = $_invoice_category_id;

		}

				

		$this->data['ItemRecords'] = $this->ItemlistModel->getItemsByUserId($user_id,$conditionWhere,$conditionLike, $offset);



		if(!empty($this->data['ItemRecords'])){

			$this->load->viewblank('invoices/get-items-by-category',$this->data);

		}else{

			echo null;

		}	

	}


	/**
	 * @Developer: Nishit
	 * Summary of getCustomItemsByCategory
	 * @Creation Date: 01/04/2025
	 * @Description: Applied category filter on custom items tab in create estimates.
	 * @Method: getCustomItemsByCategory
	 * @Params: null
	 * @Return: null
	 */
	public function getCustomItemsByCategory(){
		$conditionWhere = [];
		$conditionLike = [];

		$user_id = $this->session->userdata("user_id"); 		
		$_invoice_category_id = $this->input->post('invoice_category_id');
		$offset = $this->input->post('offset');
		
		if(empty($offset)){
			$offset = null;
		}	
		if(!empty($_invoice_category_id)){
			// Added condition for custom items category filter
			$conditionWhere['item_custom_list.CategoryID'] = $_invoice_category_id;

		}

		$this->data['ItemRecords'] = $this->ItemlistCustomModel->getItemsByUserId($user_id,$conditionWhere,$conditionLike, $offset);

		if(!empty($this->data['ItemRecords'])){
			$this->load->viewblank('invoices/get-custom-items-by-category',$this->data);
		}else{
			echo null;
		}	
	}

	

	public function getItemsByDescription(){

		

		$conditionWhere = [];

		$conditionLike = [];



		$user_id = $this->session->userdata("user_id"); 		

		//$_invoice_category_id = $this->input->post('invoice_category_id');

		$offset = $this->input->post('offset');

		

		if(!empty(trim($this->input->post('invoice_item_search')))){

			$conditionLike['item_list.Code'] = strip_tags($this->input->post('invoice_item_search'));

			$conditionLike['item_list.Description'] = strip_tags($this->input->post('invoice_item_search'));

		}	

		

		if(empty($offset)){

			$offset = null;

		}	

		

		// if(!empty($_invoice_category_id)){

			// $conditionWhere['item_list.CategoryID'] = $_invoice_category_id;

		// }

				

		$this->data['ItemRecords'] = $this->ItemlistModel->getItemsByUserId($user_id,$conditionWhere,$conditionLike, $offset);



		if(!empty($this->data['ItemRecords'])){

			$this->load->viewblank('invoices/get-items-by-category',$this->data);

		}else{

			echo null;

		}	

	}

	/**
	 * @Developer: Nishit
	 * Summary of getCustomItemsByDescription
	 * @Creation Date: 01/04/2025
	 * @Description: Applied search filter on custom items tab in create estimates.
	 * @Method: getCustomItemsByDescription
	 * @Params: null
	 * @Return: html view
	 */

	public function getCustomItemsByDescription(){
		$conditionWhere = [];
		$conditionLike = [];

		$user_id = $this->session->userdata("user_id"); 		
		$offset = $this->input->post('offset');

		if(!empty(trim($this->input->post('invoice_item_search')))){
			$conditionLike['item_custom_list.Code'] = strip_tags($this->input->post('invoice_item_search'));
			$conditionLike['item_custom_list.Description'] = strip_tags($this->input->post('invoice_item_search'));
		}

		if(empty($offset)){
			$offset = null;
		}	

		$this->data['ItemRecords'] = $this->ItemlistCustomModel->getItemsByUserId($user_id,$conditionWhere,$conditionLike, $offset);

		if(!empty($this->data['ItemRecords'])){
			$this->load->viewblank('invoices/get-custom-items-by-category',$this->data);
		}else{
			echo null;
		}
	}



	

	

	/**

	@Developer: Ahan

	@Method: from invoice.php

	@Params: 

	@Creation Date: 12/8/2018

	@Description: add delete function

	

	* Function Name - deleteInvoice()

	* Function Description - Update payment Details

	*/

	
	public function deleteInvoice($id='', $invoice_id=''){

		if(!empty($id) && !empty($invoice_id)){			

			$result = $this->JobModel->deleteInvoice(TABLE_INVOICE,$invoice_id, $this->session->userdata("user_id"));

			if($result){

				

				/*  

					@Developer: Ahan

					@Method: from invoices.php

					@Params: 

					@Creation Date: 1/31/2019

					@Description: condition for estimants

				*/	

				if(isset($_GET['type']) && !empty($_GET['type']) && $_GET['type'] == 'estimant'){

					$this->session->set_flashdata("message", "Estimant deleted successfully.");		

				}else{

					$this->session->set_flashdata("message", "Invoice deleted successfully.");		

				}

						

			}else{

				$this->session->set_flashdata("message", "Error occurred.");

			}

			redirect("view-job/".$id,'refresh');

		}else{

			$this->session->set_flashdata("message", "Invalid request");

			redirect("view-job/".$id,'refresh');

		}

		

	}



	/*  

		@Developer: Ahan kumar
		@Method: from jobmodel.php
		@Function Name - edit()
	    @Function Description - Update payment Details
		@Params: job_id,invoice_id or estimate_id
		@Creation Date: 12/8/2018
		@Description: add conditions related to estimates

	*/

    public function editInvoice($id='', $invoice_id=''){

    
         /*
		 @added by ahan kumar
		 @Discription: check Privileges
		 */

        if(check_privileges('edit-estimate')==false && $_GET['type'] == 'estimant'){

			redirect("dashboard/nopermisson");

		 }else if(check_privileges('edit-invoice')==false){

		 	redirect("dashboard/nopermisson");

		 }

    	$UserId = $this->session->userdata("user_id"); 

		$company_id = $this->session->userdata('CompanyID');

		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $company_id));

		$PhoneNumber = $this->CompanyModel->getCompanyPhoneNumber($CompanyData->ID);

		$this->data['CompanyPhoneNumbers'] = $PhoneNumber;

		$this->data['CompanyData'] = $CompanyData;



		$this->data['invoice_id'] = $invoice_id;

		//$this->data['title'] = 'Invoice';

		

		/*  

			@Developer: Ahan

			@Method: from invoices.php

			@Params: recipitent_list

			@Creation Date: 12/10/2018

			@Description: fix issue related to contact person

		*/

		//$this->data['recipitent_list'] = $this->UserModel->getCompanyKeyWithUsers($offset = '', $num = '',  $order_by = '', $postData = null, $company_id );

		

		$JobRecord = $this->JobModel->getJob($id);

		$jobID = $JobRecord[0]['JobID'];

		$this->data['recipitent_list'] = $this->JobModel->getAssignPersonByJobID($jobID);

		

		$this->data['job_id'] = $id;

		$infoJobRecord = $this->JobModel->getJob($id);



		$this->data['ClientsDetail'] = $this->ClientModel->getClientsDetail('',$infoJobRecord[0]['ClientID']);

		$this->data['infoJobRecord'] = $infoJobRecord; 



		$invoiceData = $this->JobModel->getFullInvocieDataById($invoice_id);
		
		// echo "<pre>";
		
		// print_r($invoiceData);

		// die;
		
		#$this->data['invoiceData'] = $invoiceData;
		
		
		
		//$this->form_validation->set_rules("billedto", "Billed To", "trim|required");		
		
		
		
		/*  
		
		@Developer: Ahan
		
		@Method: from invoices.php
		
		@Params: 
		
		@Creation Date: 1/31/2019
		
		@Description: condition for estimants
		
		*/	
		
		if(isset($_GET['type']) && !empty($_GET['type']) && $_GET['type'] == 'estimant'){
			
			$this->form_validation->set_rules("invoiceNum", "Estimant Number", "trim|callback_valid_invoiceNum");
			
		}else{
			
			$this->form_validation->set_rules("invoiceNum", "Invoice Number", "trim|callback_valid_invoiceNum");
			
		}
		
        $this->form_validation->set_rules("subtotal", "Subtotal", "trim|required");
		
		
		
		$recipitent_phone = $this->getPhoneNumber($invoiceData[0]['PersonID'],$call_type='function');
		
		$billedto = $invoiceData[0]['PersonID'];
		
		$invoicenum = $invoiceData[0]['InvoiceNumber'];
		
		$date = mdate($this->config->item('dateFormatString'), strtotime($invoiceData[0]['Date']));
		
		$recipitent_entity = $invoiceData[0]['EntityID'];
		
		$item = array();
		
		$amount = array();
		
		$code=array();
		
		$description=array();
		
		$qty=array();
		
		$per=array();
		
		$price=array();
		
		$itemId = array();
		
		
		
		if(!empty($invoiceData)){
			
			foreach ($invoiceData as $ik => $iv) {
								
				$item[] = $ik+1;

				$amount[] = $iv['Amount'];

				$code[] = $iv['Code'];

				$description[] = $iv['Desc'];

				$qty[] = $iv['Qty'];

				$per[] = $iv['Per'];

				$price[] = $iv['Price'];

				if (!empty($iv['DefaultItemID'])) {
					$itemId[] = 'default_item_' . $iv['DefaultItemID'];
				} elseif (!empty($iv['CustomItemId'])) {
					$itemId[] = 'custom_item_' . $iv['CustomItemId'];
				} else {
					$itemId[] = null; // fallback if both are missing
				}
			}
		}

		$note=$invoiceData[0]['Note'];

		$tax=$invoiceData[0]['Tax'];

		$discount =$invoiceData[0]['Discount'];

		$previous_paid =$invoiceData[0]['Previous_Paid'];

		$subtotal =$invoiceData[0]['subtotal'];



		if ($_POST)

        {

        	$billedto = $this->input->post('billedto');

        	$recipitent_phone = $this->getPhoneNumber($billedto,$call_type='function');

            $person_details = $this->PeopleModel->getRecord(TABLE_PERSON,array('ID'=>$billedto));

            if(!empty($person_details->EntityID)){

            	$recipitent_entity =$person_details->EntityID;

            }else{

            	$recipitent_entity = '';

            }

            $code=$this->input->post('code');

			$description=$this->input->post('description');

			$date=$this->input->post('payment_date');

			$qty=$this->input->post('qty');

			$per=$this->input->post('per');			

			$note=$this->input->post('note');

			$tax=$this->input->post('tax');

			$amount=$this->input->post('amount');

			$discount =$this->input->post('discount');

			$previous_paid =$this->input->post('previous_paid');

			$subtotal =$this->input->post('subtotal');

			$item =$this->input->post('item');

			$price =$this->input->post('price');	

			$invoicenum =$this->input->post('invoiceNum');

			$itemIdWithType = $this->input->post('itemIdWithType');

			$tax = str_replace("$",'',trim($tax));

			$tax = str_replace(",",'',trim($tax));

			$discount = str_replace("$",'',trim($discount));

			$discount = str_replace(",",'',trim($discount));

			$previous_paid = str_replace("$",'',trim($previous_paid));

			$previous_paid = str_replace(",",'',trim($previous_paid));

			$subtotal = str_replace("$",'',trim($subtotal));

			$subtotal = str_replace(",",'',trim($subtotal));



        }



        $this->data['recipitent_phone'] = $recipitent_phone;

        $this->data['recipitent_entity'] = $recipitent_entity;

        $this->data['date'] = $date;

        $this->data['code'] = $code;

        $this->data['description'] = $description;

        $this->data['qty'] = $qty;

        $this->data['per'] = $per;

        $this->data['item'] = $item;

        $this->data['amount'] = $amount;

        $this->data['invoiceNum'] = $invoicenum;

        $this->data['billedto'] = $billedto;

        $this->data['subtotal'] = $subtotal;

        $this->data['discount'] = $discount;

        $this->data['tax'] = $tax;

        $this->data['previous_paid'] = $previous_paid;

        $this->data['note'] = $note;

		$this->data['price'] = $price;

		$this->data['itemId'] = $itemId;



		//Moved from jobs controller to save invoice

		if($this->form_validation->run() == false){



		}else{

			$InvoiceParentID=0;

			$InvoiceNumber =$this->input->post('invoiceNum');

			$InvoiceID =$this->input->post('invoiceID');

			$PaymentAmount = str_replace("$",'',trim($this->input->post('amount')));

			$PaymentAmount = str_replace(",",'',trim($PaymentAmount));

			

			$_price = str_replace("$",'',trim($price[0]));

			$_price = str_replace(",",'',trim($_price));



			$ii = 0;

			$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE,array('ID'=>$id));

			// Save Company Activity

			if(count($_POST["amount"]) > 0 && isset($_POST["amount"]) && !empty($_POST["amount"]) ){				

				$paymentSplitDataInsert = array(

					'LocationID'=>$this->session->userdata('CompanyID'),

					'JobBaseEntityID'=>$JobBasedata->EntityID,

					//'Email'=>"",

					'Code'=>$code[0],

					'JobID'=>$infoJobRecord[0]['JOBID'],

					'Date'=> date('Y-m-d',strtotime($this->input->post('payment_date'))),

					'Desc'=>$description[0],

					'Qty'=>	$qty[0],

					'Per'=>	$per[0],
					'Price'=>	$_price,
					'Amount'=>	$subtotal,
					'Note'=>	$note,

					//'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId,
					'Tax'=>$tax,
					'Discount'=>$discount,
					'Previous_Paid'=>$previous_paid,
					'EntityID'=>!empty($recipitent_entity) ? $recipitent_entity : null,
					'EntityType'=>'InvoiceTotal',
					'InvoiceNumber'=>$InvoiceNumber,
					'InvoiceParentID'=>$InvoiceParentID

				);		

				//pr($paymentSplitDataInsert); die;	

				

				/*  

					@Developer: Ahan

					@Method: from invoices.php

					@Params: 

					@Creation Date: 1/31/2019

					@Description: condition for estimants

				*/		

				$type = isset($_GET['type']) ? $_GET['type'] : NULL;				
				$lastinvoiceid = $this->JobModel->saveInvoice(TABLE_INVOICE,$paymentSplitDataInsert,'ID',$InvoiceID,$type);

			}



			if(isset($_POST["amount"]) && !empty($_POST["amount"]) ){



				$this->JobModel->deleteChildInvoices($invoice_id);



				foreach($_POST["amount"] as $keys => $amtdata){

					$PaymentAmount = str_replace("$",'',trim($amtdata));
					$PaymentAmount = str_replace(",",'',trim($PaymentAmount));
					$perr = str_replace("$",'',trim($per[$ii]));
					$perr = str_replace(",",'',trim($perr));
					$pricee = str_replace("$",'',trim($price[$ii]));
					$pricee = str_replace(",",'',trim($pricee));

					$default_item_id = null;
					$custom_item_id = null;
					if (!empty($itemIdWithType[$ii])) {
						$parts = explode('_', $itemIdWithType[$ii]);
						if (count($parts) === 3) {
							$typePrefix = $parts[0] . '_' . $parts[1]; // default_item or custom_item
							$itemId = intval($parts[2]);
							if ($typePrefix === 'default_item') {
								$default_item_id = $itemId;
							} else if ($typePrefix === 'custom_item') {
								$custom_item_id = $itemId;
							}
						}
					}

					$invoiceDataInsert = array(	

					'LocationID'=>$this->session->userdata('CompanyID'),

					'JobBaseEntityID'=>$JobBasedata->EntityID,

					'Email'=>"",

					'Code'=>$code[$ii],

					'JobID'=>$infoJobRecord[0]['JOBID'],

					'Date'=> date('Y-m-d',strtotime($this->input->post('payment_date'))),

					'Desc'=>$description[$ii],

					'Qty'=>	$qty[$ii],

					'Per'=>	$perr,

					'Price'=>	$pricee,

					'Amount'=>	$PaymentAmount,

					'Note'=>	$note,

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId,

					'Tax'=>$tax,

					'Discount'=>$discount,

					'Previous_Paid'=>$previous_paid,

					'EntityID'=>!empty($recipitent_entity) ? $recipitent_entity : null,

					'EntityType'=>'Invoice',

					'InvoiceNumber'=>$InvoiceNumber,

					'InvoiceParentID'=>$InvoiceID,

					'DefaultItemID' => $default_item_id,

                    'CustomItemId' => $custom_item_id

					);

					

					/*  

						@Developer: Ahan

						@Method: from invoices.php

						@Params: 

						@Creation Date: 1/31/2019

						@Description: condition for estimants

					*/	

					$type = isset($_GET['type']) ? $_GET['type'] : NULL;



					$lastinvoiceid2 = $this->JobModel->saveInvoice(TABLE_INVOICE,$invoiceDataInsert, NULL, NULL, $type);

					

					$ii++;						

				}				

			}

			

			

			

			$_POST["option"] = 'sendemail';

			#$this->printinvoice($lastinvoiceid);

			//$this->emailInvoice();

			

			// end Save Company Activity

			/*  

				@Developer: Ahan

				@Method: from invoices.php

				@Params: 

				@Creation Date: 1/31/2019

				@Description: condition for estimants

			*/	

			$this->session->set_flashdata("message", "Estimant updated successfully!");



			 //added condiction for active tabs on job view page  ahan 11-07-2019

			if($_POST['submit_btn'] == 'save_n_close' && !empty($id)){

			

			    if($_GET['type'] =='estimant'){

                   redirect("view-job/".$id."?tab=estimantesjob",'refresh');

				}else{

                  redirect("view-job/".$id."?tab=invoicejob",'refresh');

			    }

			 }





			//redirect("view-job/".$id,'refresh');













		}

		

		$user_id = $this->session->userdata("user_id"); 

		$conditionWhere = [];

		$conditionLike = [];		

		$this->data['CategoryRecords'] = $this->InvoicecategoryModel->getCategoriesById(array());

		$this->data['ItemRecords'] = $this->ItemlistModel->getItemsByUserId($user_id,$conditionWhere,$conditionLike);

		$this->data['UniqueMultiplier'] = $this->ItemlistModel->getUniqueMultipliersByUserId($user_id,$conditionWhere,$conditionLike);

		//Showing category option while create custom category list
		$this->data['Categories'] = $this->UniversalModel->getRecords(TABLE_INVOICE_CATEGORY,array('DeletedBy' => NULL));

		$where_condition = array('company_id' => $company_id);

		$this->data['CustomStatements'] = $this->CustomStatementModel->getCustomStatements('custom_statements', $where_condition);

		//add new tab for custom item list
		$this->data['ItemCustomRecords'] = $this->ItemlistCustomModel->getItemsByUserId($user_id,$conditionWhere,$conditionLike);
		

		//$this->load->view('invoices/edit-invoice',$this->data);

		

		

		/*  

			@Developer: Ahan

			@Method: from invoices.php

			@Params: 

			@Creation Date: 1/31/2019

			@Description: condition for estimantes

		*/	

		if(isset($_GET['type']) && !empty($_GET['type']) && $_GET['type'] == 'estimant'){

			$this->data['title'] = 'Estimate';

			$this->data['formType'] = 'estimant';

			$this->load->view('invoices/edit-estimant',$this->data);

		}else{

			$this->data['title'] = 'Invoice';

			$this->load->view('invoices/edit-invoice',$this->data);

		}	

	}

	

	

	public function generateInvoiceNumber($id = '',$invoiceNum='',$invoicetype=''){

		//if(!empty($id)){

			$autoGenerateInvoiceNumber = $this->JobModel->autoGenerateInvoiceNumber();

			

			$UserId = $this->session->userdata("user_id"); 

			$invoiceDataInsert = array(

				'LocationID'=>$this->session->userdata('CompanyID'),

				'JobBaseEntityID'=>NULL,

				'Email'=>"",

				'Code'=>NULL,

				'JobID'=>NULL,

				'Date'=> Date('Y-m-d'),

				'Desc'=>NULL,

				'Qty'=>	0,

				'Per'=>	0,

				'Amount'=>	0,

				'Note'=>	NULL,

				'CreatedBy'=>$UserId,

				'UpdatedBy'=>$UserId,

				'Tax'=>0,

				'Discount'=>0,

				'Previous_Paid'=>0,

				'EntityID'=>NULL,

				'EntityType'=>'InvoiceTotal',

				'InvoiceNumber'=>$autoGenerateInvoiceNumber,

				'InvoiceParentID'=>NULL

			);		

			

			/*  

				@Developer: Ahan

				@Method: from jobmodel.php

				@Params: 

				@Creation Date: 12/8/2018

				@Description: add conditions related to estimates

			*/



				if($invoiceNum==true){



					$type = isset($invoicetype) ? $invoicetype : NULL;	



				}else{

                   $type = isset($_GET['type']) ? $_GET['type'] : NULL;	

				}

			



			

			$lastinvoiceid = $this->JobModel->saveInvoice(TABLE_INVOICE,$invoiceDataInsert,NULL,NULL,$type);

			$response['error'] = 0;

			$response['data'] = $lastinvoiceid;

			$response['InvoiceNumber'] = $autoGenerateInvoiceNumber;

		//}else{

			//$response['error'] = 1;

			//$response['data'] = 'Not a valid request';

		//}

        

        if($invoiceNum==true){

          	   return $response;

          }else{

          	 echo json_encode($response); die;

          }  

		

	}



	public function sendInvoicebyEmail(){

		$invoice_id = $this->input->post('invoice_id');

		$Email = $this->input->post('Email');

		$job_id = $this->input->post('job_id');



		$UserId = $this->session->userdata("user_id");

		$userdata = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$this->session->userdata('user_id')));

		$company_id = $this->session->userdata('CompanyID');

		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $company_id));

		$PhoneNumber = $this->CompanyModel->getCompanyPhoneNumber($CompanyData->ID);

		$this->data['CompanyPhoneNumbers'] = $PhoneNumber;

		$this->data['CompanyData'] = $CompanyData;

		$this->data['invoice_id'] = $invoice_id;

		$this->data['title'] = 'Invoice';

		$this->data['recipitent_list'] = $this->UserModel->getCompanyKeyWithUsers($offset = '', $num = '',  $order_by = '', $postData = null, $company_id );

		$infoJobRecord = $this->JobModel->getJob($job_id);

		$this->data['ClientsDetail'] = $this->ClientModel->getClientsDetail('',$infoJobRecord[0]['ClientID']);

		$this->data['infoJobRecord'] = $infoJobRecord;

		$invoiceData = $this->JobModel->getFullInvocieDataById($invoice_id);

		$this->data['recipitent_phone'] = $this->getPhoneNumber($invoiceData[0]['PersonID'],$call_type='function');

		$this->data['billedto'] = $invoiceData[0]['PersonID'];

		$this->data['invoiceNum'] = $invoiceData[0]['InvoiceNumber'];

		$this->data['date'] = mdate($this->config->item('dateFormatString'), strtotime($invoiceData[0]['Date']));

		$this->data['recipitent_entity'] = $invoiceData[0]['EntityID'];

		$item = array();

		$amount = array();

		$code=array();

		$description=array();

		$qty=array();

		$per=array();

		if(!empty($invoiceData)){

			foreach ($invoiceData as $ik => $iv) {

				$item[] = $ik+1;

				$amount[] = $iv['Amount'];

				$code[] = $iv['Code'];

				$description[] = $iv['Desc'];

				$qty[] = $iv['Qty'];

				$per[] = $iv['Per'];

			}

		}

		$this->data['code'] = $code;

        $this->data['description'] = $description;

        $this->data['qty'] = $qty;

        $this->data['per'] = $per;

        $this->data['item'] = $item;

        $this->data['amount'] = $amount;

		$this->data['note']=$invoiceData[0]['Note'];

		$this->data['tax']=$invoiceData[0]['Tax'];

		$this->data['discount'] =$invoiceData[0]['Discount'];

		$this->data['previous_paid'] =$invoiceData[0]['Previous_Paid'];

		$this->data['subtotal'] =$invoiceData[0]['subtotal'];



		$this->data['title'] = 'Invoice';

		$html = $this->load->viewblank('invoices/print-invoice',$this->data,true);

		$filename = time()."-invoice-".$job_id;	

		if (!is_dir(SITE_DOCUMENT_ROOT.'downloads/reports/')) {

			mkdir(SITE_DOCUMENT_ROOT.'downloads/reports/', 0755);

		}

		$pdfFilePath = FCPATH."downloads/reports/$filename.pdf";

		ini_set('memory_limit','64M');

		$this->load->library('pdf');

		$pdf = $this->pdf->load();

		

		$pdf->SetFooter('|{PAGENO} of {nb}|');

		$pdf->WriteHTML($html);

		$pdf->Output($pdfFilePath, 'F');

		$Logo = base_url()."themes/default/assets/images/logo1.png";

		$email_text='<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;"><tr><td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>Hello ,<br/><br/>You have been sent an invoice. Please review the attached document.<br/><br/><br/>Thanks,<br/><br/>'.$CompanyData->Name.' <br/>'.$userdata->FirstName . ' ' .$userdata->LastName . '<br/></td></tr></table>'; 

		$config = smtp_mail_config();

		$this->load->library('email',$config);

		$this->email->set_newline("\r\n");

		$this->email->initialize($config);

		$this->email->from(SITE_FROM_EMAIL, SITE_NAME);

		$this->email->to($Email);

		$this->email->subject('Jobcapper Invoice - #'.$invoiceData[0]['InvoiceNumber']);

		$this->email->message($email_text);	

		$this->email->attach($pdfFilePath);

		if($this->email->send()){

			$paymentSplitDataInsert = array(

				'Email'=>$Email,

			);

			

			$lastinvoiceid = $this->JobModel->saveInvoice(TABLE_INVOICE,$paymentSplitDataInsert,'ID',$invoice_id);



			echo 'success'; die;

		}else{

			echo 'error'; die;

		}

	}





	public function print_pdf(){


		  /*
		 @added by ahan kumar
		 @Discription: check Privileges
		 */

        if(check_privileges('view-estimate')==false && $_GET['type'] == 'estimant'){

			redirect("dashboard/nopermisson");

		 }else if(check_privileges('view-invoice')==false){

		 	redirect("dashboard/nopermisson");

		 }


		$invoice_id = $this->input->get('invoice_id');

		$job_id = $this->input->get('job_id');

		$UserId = $this->session->userdata("user_id");

		$userdata = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$this->session->userdata('user_id')));

		$company_id = $this->session->userdata('CompanyID');

		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $company_id));

		$PhoneNumber = $this->CompanyModel->getCompanyPhoneNumber($CompanyData->ID);

		$this->data['CompanyPhoneNumbers'] = $PhoneNumber;

		$this->data['CompanyData'] = $CompanyData;

		$this->data['invoice_id'] = $invoice_id;

        

		/*  

		@Developer: Ahan

		@Creation Date: 10/07/2019

		@Description: add conditions related to estimates and invoice

		*/

        if($this->input->get('type')=='estimant'){



             $this->data['title'] = 'Estimate';

        }else{

            $this->data['title'] = 'Invoice';

        }

		



		//$this->data['recipitent_list'] = $this->UserModel->getCompanyKeyWithUsers($offset = '', $num = '',  $order_by = '', $postData = null, $company_id );

		$JobRecord = $this->JobModel->getJob($job_id);



		$jobID = $JobRecord[0]['JobID'];

		$this->data['recipitent_list'] = $this->JobModel->getAssignPersonByJobID($jobID);

		

		$infoJobRecord = $this->JobModel->getJob($job_id);

		$this->data['ClientsDetail'] = $this->ClientModel->getClientsDetail('',$infoJobRecord[0]['ClientID']);

		$this->data['infoJobRecord'] = $infoJobRecord;

		$invoiceData = $this->JobModel->getFullInvocieDataById($invoice_id);		

		$this->data['recipitent_phone'] = $this->getPhoneNumber($invoiceData[0]['PersonID'],$call_type='function');

		$this->data['billedto'] = $invoiceData[0]['PersonID'];

		$this->data['invoiceNum'] = $invoiceData[0]['InvoiceNumber'];

		$this->data['date'] = mdate($this->config->item('dateFormatString'), strtotime($invoiceData[0]['Date']));

		$this->data['recipitent_entity'] = $invoiceData[0]['EntityID'];

		$item = array();

		$amount = array();

		$code=array();

		$description=array();

		$qty=array();

		$per=array();

		$price=array();

		if(!empty($invoiceData)){

			foreach ($invoiceData as $ik => $iv) {

				$item[] = $ik+1;

				$amount[] = $iv['Amount'];

				$code[] = $iv['Code'];

				$description[] = $iv['Desc'];

				$qty[] = $iv['Qty'];

				$per[] = $iv['Per'];

				$price[] = $iv['Price'];

			}

		}

		$this->data['code'] = $code;

        $this->data['description'] = $description;

        $this->data['qty'] = $qty;

        $this->data['per'] = $per;

        $this->data['item'] = $item;

        $this->data['amount'] = $amount;

		$this->data['note']=$invoiceData[0]['Note'];

		$this->data['tax']=$invoiceData[0]['Tax'];

		$this->data['discount'] =$invoiceData[0]['Discount'];

		$this->data['previous_paid'] =$invoiceData[0]['Previous_Paid'];

		$this->data['subtotal'] =$invoiceData[0]['subtotal'];

		$this->data['price'] = $price;

		

		//$this->data['title'] = 'Invoice';

		$html = $this->load->viewblank('invoices/print-invoice',$this->data,true);

		$filename = time()."-invoice-".$job_id;	

		if (!is_dir(SITE_DOCUMENT_ROOT.'downloads/reports/')) {

			mkdir(SITE_DOCUMENT_ROOT.'downloads/reports/', 0755);

		}

		$pdfFilePath = FCPATH."downloads/reports/$filename.pdf";

		ini_set('memory_limit','64M');

		$this->load->library('pdf');

		$pdf = $this->pdf->load();

		$pdf->SetFooter('|{PAGENO} of {nb}|');

		$pdf->WriteHTML($html);

		$pdf->Output($pdfFilePath, 'I');

	}



	public function generate_pdf(){

		

		$html = file_get_contents(SITE_DOCUMENT_ROOT.'/themes/default/invoices/print.html');

		

		$filename = time()."-invoice";	

		if (!is_dir(SITE_DOCUMENT_ROOT.'downloads/reports/')) {

			mkdir(SITE_DOCUMENT_ROOT.'downloads/reports/', 0755);

		}

		$pdfFilePath = FCPATH."downloads/reports/$filename.pdf";

		ini_set('memory_limit','64M');

		$this->load->library('pdf');

		$pdf = $this->pdf->load();

		

		$pdf->SetFooter('|{PAGENO} of {nb}|');

		$pdf->WriteHTML($html);

		#$pdf->Output($pdfFilePath, 'F');

		$pdf->Output($filename.'.pdf', 'D');

		die;

		//echo '<a href="">'base_url()."downloads/reports/".$filename.'.pdf'; die;

	}



	public function printinvoice($id=''){

		if(check_privileges('view-job-page')==false){

			redirect("dashboard/nopermisson");

		}

		$fromwhere = '';



		if( $this->input->post('print_action')=='print_data' ){

			if(isset($_POST["invoiceNum"]) && $_POST["invoiceNum"]!='') {

				$InvoiceNumber = $_POST["invoiceNum"];

			}else{

				$Parentinvoicearr = (array)$this->UniversalModel->getRecord(TABLE_INVOICE,null,array('InvoiceNumber','desc'));

				$InvoiceNumber=$Parentinvoicearr['InvoiceNumber'];

				$InvoiceNumber = $InvoiceNumber<1?'1001':$InvoiceNumber+1;

			}



			$getjobdata = 

			$recipitent=explode(',',$this->input->post('billedto'));

			$entityData= array(	

				'CreatedBy'=>$UserId,

				'UpdatedBy'=>$UserId

				);

			$entityNamearr = $recipitent[0];

			$recipitentexp=explode('~',$entityNamearr);

			$entityName = $recipitentexp[0];

			$entitytbl = $recipitentexp[1];

			$entityid = $recipitent[1];

			

			$fromwhere = 'save_form';

			

		}elseif($id==''){

		redirect("jobs"); die();

		}

		

		$JobRecord = $this->JobModel->getJob($id);

		/* if($this->session->userdata('CompanyID')!= $JobRecord[0]['CompanyID']){

			$this->session->set_flashdata("message", "You are not authorized to access this Job");

			redirect("jobs");

		} */

		

		if($countClientJob == '1') {				

			$countClientJob.=' Job';			

		}else  {				

			$countClientJob.=' Jobs';		

		}

		$this->data['countClientJob'] =  $countClientJob;

		

		

		$jobcount = $this->JobModel->getJobCount($this->session->userdata('CompanyID'));

		$this->data['totalcount'] = $jobcount;

		$this->data['user_role_id'] = $this->session->userdata('UserRoleID');

		

		

		$company = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$this->session->userdata('CompanyID')));

		

		$resultArr = $this->UniversalModel->getRecord(TABLE_INVOICE,array('ID'=>$id));

		

		

		$postData['invoice_id'] = $id;

		$postData['ParentID'] = $resultArr->InvoiceParentID;

		

		 

		if($fromwhere == 'save_form'){

		$entity_id = $entityid;

		

			$code=$this->input->post('code');

			$descriptions=$this->input->post('description');

			$qty=$this->input->post('qty');

			$per=$this->input->post('per');

			

			$note=$this->input->post('note');

			$tax=$this->input->post('tax');

			$tax = str_replace("$",'',trim($tax));

			$tax = str_replace(",",'',trim($tax));

			$discount =$this->input->post('discount');

			$discount = str_replace("$",'',trim($discount));

			$discount = str_replace(",",'',trim($discount));

			$previous_paid =$this->input->post('previous_paid');

			$previous_paid = str_replace("$",'',trim($previous_paid));

			$previous_paid = str_replace(",",'',trim($previous_paid));

			

			$totalper = 0;

			$mainpaycatid = '';

			$ii = 0;

			

				if(isset($_POST["amount"]) && !empty($_POST["amount"]) ){

				foreach($_POST["amount"] as $keys => $amtdata){

				

					$paymentEntityType = $mainentitytype;					

					if(is_array($amtdata)){

						$thisamount = reset($amtdata);

						$jobbsId = key($amtdata);

						}else{

						$thisamount = $amtdata;

						}

					

					$PaymentAmount = str_replace("$",'',trim($thisamount));

					$PaymentAmount = str_replace(",",'',trim($PaymentAmount));

					//echo $PaymentAmount.'<br />';

					//echo $per[1];

					$perAmount = str_replace("$",'',trim($per[$ii]));

					$perAmount = str_replace(",",'',trim($perAmount));

					

					$JobBasedata = $this->UniversalModel->getRecord(TABLE_JOB_BASE,array('ID'=>$jobbsId));

					

					

					//pr(array_keys($AmtValue)[0]);die();

					/* $jobid = array_keys($AmtValue)[0];

					$infoJobRecord = $this->JobModel->getJob($jobid); */

						

					$invoiceDataInsert[$ii] = array(

					'JobNumber'=>$getjobdata[0]["JobNumber"],

					'JobPreset'=>$getjobdata[0]["JobPreset"],

					'ClientID'=>$getjobdata[0]["ClientID"],

					'JobClientName'=>$getjobdata[0]["ClientName"],

					'ClientEmail'=>$getjobdata[0]["ClientEmail"],

					'LocationID'=>$this->session->userdata('CompanyID'),

					'JobBaseEntityID'=>$JobBasedata->EntityID,

					'Email'=>$this->input->post('email'),

					'Code'=>$code[$ii],

					'JobID'=>$infoJobRecord[0]['JOBID'],

					'Date'=> date('Y-m-d',strtotime($this->input->post('payment_date'))),

					'Desc'=>$descriptions[$ii],

					'Qty'=>	$qty[$ii],

					'Per'=>	$perAmount,

					'Amount'=>	$PaymentAmount,

					'Note'=>	$note,

					'CreatedBy'=>$UserId,

					'UpdatedBy'=>$UserId,

					'Tax'=>$tax,

					'Discount'=>$discount,

					'Previous_Paid'=>$previous_paid,

					'EntityID'=>$entity,

					'EntityType'=>'Invoice',

					'InvoiceNumber'=>$InvoiceNumber,

					'InvoiceParentID'=>$InvoiceParentID,

					

					);

					

				$ii++;	

				}

			}

			

			//pr($invoiceDataInsert);die();

			

		 $results = $invoiceDataInsert;

		 }else{

		 $results=$this->JobModel->getInvoiceCreditDebit($offset,$num, $order_by,$postData,$AccountCredit,'credit');

		 $entity_id=$results['0']['EntityID'];

		 

		 }

		 

		 

		 //print_r($results);die();

		 

		 $NameEmails=$this->JobModel->getUserNameEmail($offset,$num, $order_by,$entity_id);

		//pr($NameEmails);die();

		$this->data['CompanyData'] =  $company;

		$this->data['Results'] =  $results;

		$this->data['NameEmails'] =  $NameEmails;

		$this->data['LocationCompanyData'] =  $this->CompanyModel->getCompanyAddress($company->ID);

		

		

		$name	= '';

		$email	= '';

		$phone	= '';

		foreach($NameEmails as $NameEmail){

			if(!empty($NameEmail['ClientName'])){

			$name=$NameEmail['ClientName'];

			$email=$NameEmail['ClientEmail'];

			$phone=$NameEmail['ClientPhoneAreaCode'].'-'.$NameEmail['ClientPhoneNumber'] .'('.$NameEmail['ClientPhoneType'].')';

			}elseif(!empty($NameEmail['PeopleName'])){

			$name=$NameEmail['PeopleName'];

			$email=$NameEmail['PeopleEmail'];

			$phone=$NameEmail['PersonPhoneAreaCode'].'-'.$NameEmail['PersonPhoneNumber'] .'('.$NameEmail['PersonPhoneType'].')';

			}

			elseif(!empty($NameEmail['VenderName'])){

			$name=$NameEmail['VenderName'];

			$email=$NameEmail['VenderEmail'];

			$phone=$NameEmail['VendorPhoneAreaCode'].'-'.$NameEmail['VendorPhoneNumber'] .'('.$NameEmail['VendorPhoneType'].')';

			}

		}

		

		

			//Crew section end

			//print section

			

			

			$companydata = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$this->session->userdata('CompanyID')) );

			$userdata = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$this->session->userdata('user_id')));

			

			//$this->input->get('print')=='yes' || $this->input->post('print')=='yes'

			if(1){

			

			$this->data['title'] = 'View Job Print';

			$html = $this->load->view('jobs/printinvoice',$this->data,true);

			

			//echo $html;die;

			//$html = $this->load->view('jobs/viewjobprint',$this->data,true);

			 $filename = time()."-job-".$jobID;				

			$pdfFilePath = FCPATH."downloads/reports/$filename.pdf";

			  if (file_exists($pdfFilePath) == FALSE){

				ini_set('memory_limit','64M');

				$this->load->library('pdf');

				 

				if($this->input->get('option')=='download'){

					$pdf = $this->pdf->load();

					 $pdf->SetFooter('Copyright<img height="22px" src="'.base_url().'themes/default/assets/images/small_logo.jpg" alt="">LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));

					 $pdf->WriteHTML($html); // write the HTML into the PDF

					$pdf->Output($filename.'.pdf', 'D');// save to file because we can

				}elseif($this->input->post('option')=='sendemail'){

					if (!is_dir(SITE_DOCUMENT_ROOT.'downloads/reports/')) {

						mkdir(SITE_DOCUMENT_ROOT.'downloads/reports/', 0755);

					}

					// $pdf->Output($pdfFilePath, 'F');// 

					$Logo = base_url()."themes/default/assets/images/logo1.png";

					$email_text='<table width="100%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;"><tr><td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>Hello '.$name.',<br/><br/>You have been sent an invoice. Please review the attached document.<br/><br/><br/>Thanks,<br/><br/>'.$companydata->Name.' <br/>'.$userdata->FirstName . ' ' .$userdata->LastName . '<br/></td></tr></table>'; 

					



					/*$config = array(

						'mailtype'  => 'html', 

						'charset'   => 'iso-8859-1'

					);*/

					$config = smtp_mail_config();

					$this->load->library('email',$config);

					$this->email->set_newline("\r\n");

					$this->email->initialize($config);

					$this->email->from(SITE_FROM_EMAIL, SITE_NAME);

					$this->email->to($this->input->post('email'));

					$this->email->cc($this->input->post('ccmail'));

					$this->email->subject('View Job Report');

					$this->email->message($email_text);	

					// $this->email->attach($pdfFilePath);

					$this->email->send();	

					//pr($this->email);

					//	echo "true";

						

						

				}else {

					$pdf = $this->pdf->load();

					$pdf->SetFooter('Copyright<img height="22px" src="'.base_url().'themes/default/assets/images/small_logo.jpg" alt="">LLC'.'|{PAGENO} of {nb}|'.date("m/d/Y"));

					$pdf->WriteHTML($html); // write the HTML into the PDF

					$pdf->Output($filename.'.pdf', 'I'); 

				}

				

				}

			}  

			

		

	}

	





	public function getPhoneNumber($id = '', $call_type='ajax'){

		if($id){		

			$phone_numbers = $this->PeopleModel->getPeoplesPhoneData('',$id);

			if(!empty($phone_numbers) ){

				if(!empty($phone_numbers[0]['Number'])){

					if($call_type == 'ajax'){

						echo $phone_numbers[0]['AreaCode'].' - '.$phone_numbers[0]['Number'];

						die();

					}else{

						return $phone_numbers[0]['AreaCode'].' - '.$phone_numbers[0]['Number'];

					}

				}else{

					if($call_type == 'ajax'){

						echo '-';

						die();

					}else{

						return '-';

					}

				}

			}else{

				if($call_type == 'ajax'){

					echo '-';

					die();

				}else{

					return '-';

				}

			}

		}else{

			if($call_type == 'ajax'){

				echo '-';

				die();

			}else{

				return '-';

			}

		}



		

	}





	public function browseInvoiceItems(){

		$user_id = $this->session->userdata("user_id"); 

		#$_invoice_item_id = $this->input->post('invoice_item_id');

		#$_invoice_item_search = $this->input->post('invoice_item_search');

		$_invoice_category_id = $this->input->post('invoice_category_id');

		$this->form_validation->set_rules("invoice_item_search", "Billed To", "trim|strip_tags");

		$conditionWhere = [];

		$conditionLike = [];

		if($this->form_validation->run() == false){



		}else{

			if(!empty($this->input->post('invoice_item_search'))){

				$conditionLike['item_list.Code'] = strip_tags($this->input->post('invoice_item_search'));

				$conditionLike['item_list.Description'] = strip_tags($this->input->post('invoice_item_search'));

			}

		}

		

		if(!empty($_invoice_category_id)){

			$conditionWhere['item_list.CategoryID'] = $_invoice_category_id;

		}



		

		//echo "<pre>"; print_r($conditionWhere); die;

		$ItemRecords = $this->ItemlistModel->getItemsByUserId($user_id,$conditionWhere,$conditionLike);

		$CategoryRecords = $this->InvoicecategoryModel->getCategoriesById(array());

		$this->data['ItemRecords'] = $ItemRecords;

		$this->data['CategoryRecords'] = $CategoryRecords;

		$this->data['_invoice_item_search'] = strip_tags($this->input->post('invoice_item_search'));

		$this->data['_invoice_category_id'] = $_invoice_category_id;

		//echo "<pre>"; print_r($this->data); die;

		$this->load->viewblank('invoices/browse-invoice-items',$this->data);

	}



	public function browseInvoiceCategories(){

		#$user_id = $this->session->userdata("user_id"); 

		$_invoice_category_id = $this->input->post('invoice_category_id');

		$conditionWhere = [];

		if(!empty($_invoice_category_id)){

			$conditionWhere['invoice_category.ID'] = $_invoice_category_id;

		}

		//echo "<pre>"; print_r($conditionWhere); die;

		$CategoryRecords = $this->InvoicecategoryModel->getCategoriesById($conditionWhere);

		$this->data['CategoryRecords'] = $CategoryRecords;

		$this->data['_invoice_category_id'] = $_invoice_category_id;

		//echo "<pre>"; print_r($this->data['CategoryRecords']); 

		$this->load->viewblank('invoices/browse-invoice-categories',$this->data);

	}



	public function auto_complete_items(){



		$searchTerms = $this->input->post('search_terms');

		$invoice_category_id = $this->input->post('invoice_category_id');

		if(!empty($searchTerms)){

			$user_id = $this->session->userdata("user_id"); 

			$itemsList = $this->ItemlistModel->SearchItems($searchTerms,$user_id,$invoice_category_id);



			$i = 0;

			foreach($itemsList as $item){

				$data[$i]['ID'] = htmlspecialchars_decode($item['ID']);

				$data[$i]['Code'] =  htmlspecialchars_decode($item['Code']);

				$i++;

			}

			echo json_encode($data);

		}

	}



	public function auto_complete_categories(){



		$searchTerms = $this->input->post('search_terms');

		if(!empty($searchTerms)){

			$categoriesList = $this->InvoicecategoryModel->SearchItems($searchTerms);



			$i = 0;

			foreach($categoriesList as $category){

				$data[$i]['ID'] = htmlspecialchars_decode($category['ID']);

				$data[$i]['Name'] =  htmlspecialchars_decode($category['Name']);

				$i++;

			}

			echo json_encode($data);

		}

	

	}

}