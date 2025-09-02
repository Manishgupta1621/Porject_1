<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * itemcustomlist.php
 * @author 	: Nishit
 * @date 	: 03-04-2025
 * @desc 	: Item Custom List Controller
 * @version : 1.0
 * @desc 	: This controller is used to manage the item custom list.
 */

class Itemcustomlist extends MY_Controller
{

	public function __construct()
	{

		parent::__construct();
		parent::gettheme();
		parent::validateUserLogin();
		$this->load->model('ItemlistCustomModel', 'ItemlistCustomModel');
		$this->load->helper('general');

		if (check_privileges('item-page') == false) {
			redirect("dashboard/nopermisson");
		}
	}

	/**
	 * Function Name - index()
	 * Function Description  -   Show Item Details (Search and Sort)
	 */

	public function index()
	{
		$postData  = $_GET;
		$SearchPaging = $this->paramData($postData);
		$sortField = 'item_custom_list.ID';
		$sortOrder = 'desc';

		$offset = 0;
		if (isset($_GET['per_page']) && $_GET['per_page'] != "") {
			$offset = $_GET['per_page'];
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
		$GetRequestData   = $_REQUEST;
		$config['base_url'] = base_url() . '/items' . $SearchPaging;
		$this->data['SearchPaging'] = $SearchPaging;

		$ItemRecords = $this->ItemlistCustomModel->getItems($offset, $config['per_page'], $orderBy, $_GET);
		$config['total_rows'] = count($this->ItemlistCustomModel->getItems('', '', '', $_GET));

		$this->pagination->initialize($config);
		$this->data['paginglinks'] = $this->pagination->create_links();
		$this->data['itemRecords'] = $ItemRecords;
		$this->data['title'] = ' Items Management';

		// Display Pagination Records
		$paging = pagingDisplay($config['total_rows'], $this->pagination->cur_page, $this->pagination->per_page);
		$this->data['paging_result_start'] = $paging['paging_result_start'];
		$this->data['paging_result_end'] = $paging['paging_result_end'];
		$this->data['paging_result_total'] = $paging['paging_result_total'];
		$this->data['totalcount'] = $config['total_rows'];
		$this->data['user_role_id'] = $this->session->userdata('UserRoleID');
		//echo "<pre>"; print_r($this->session->userdata); die;
		$this->load->view('item_custom_list/index', $this->data);
	}



	/**
	 * validation for valid characters
	 * @param mixed $fullname
	 * @return bool
	 */
	function alpha_dash_space($fullname)
	{
		if (! preg_match('/^[a-zA-Z\s]+$/', $fullname)) {
			$this->form_validation->set_message('alpha_dash_space', 'The %s field may only contain alpha characters & White spaces');
			return FALSE;
		} else {
			return TRUE;
		}
	}

	/**
	 * Function Name - add()
	 * Function Description  -   Add Item Details
	 */

	public function add(){
	
		if (check_privileges('add-item') == false) {
			redirect("dashboard/nopermisson");
		}

		$Categories = $this->UniversalModel->getRecords(TABLE_INVOICE_CATEGORY, array('DeletedBy' => NULL));

		$this->data['title'] = ' Add Item';
		$this->data['Categories'] = $Categories;

		$UserId = $this->session->userdata('user_id');

		$this->form_validation->set_rules("Code", "Code", "trim|required|max_length[100]");
		$this->form_validation->set_rules("Description", "Description", "trim|required");
		$this->form_validation->set_rules("Price", "Price", "trim|required");
		$this->form_validation->set_rules("CategoryID", "Category ID", "trim|required");

		$user_id = $this->session->userdata("user_id");
		$company_id = $this->session->userdata("CompanyID");

		if ($this->form_validation->run() == false) {
			//pr($this->form_validation); die;
		} else {

			$itemRecord = array(
				'Code' => $this->input->post('Code'),
				'Description' => $this->input->post('Description'),
				'Price' => $this->input->post('Price'),
				'CategoryID' => $this->input->post('CategoryID'),
				//'CompanyID' => $company_id,
				'CompanyID' => NULL,
				'CreatedBy' => $user_id,
				'UserId' => $user_id
			);

			$item =  $this->UniversalModel->save(TABLE_CUSTOM_ITEM_LIST, $itemRecord);
			$this->session->set_flashdata("message", '<strong>' . $this->input->post('Code') . "</strong> saved successfully!");
			redirect("custom-items", 'refresh');
		}
		$this->load->view('item_custom_list/add', $this->data);
	}

	/**
	 * Add or update custom items using ajax method for popup
	 * @return never
	 */
	public function addajax() {
		if (check_privileges('add-item') == false) {
			redirect("dashboard/nopermisson");
		}
	
		$Categories = $this->UniversalModel->getRecords(TABLE_INVOICE_CATEGORY, array('DeletedBy' => NULL));
		$this->data['title'] = 'Add Item';
		$this->data['Categories'] = $Categories;
	
		$user_id = $this->session->userdata("user_id");
		$company_id = $this->session->userdata("CompanyID");
	
		// Get post data
		$item_id = $this->input->post('ID'); // If present => edit mode
	
		// Conditional Validation
		if (!empty($item_id)) {
			// Edit mode: only Description and Price are editable
			$this->form_validation->set_rules("Description", "Description", "trim|required");
			$this->form_validation->set_rules("Price", "Price", "trim|required");
		} else {
			// Add mode: all fields required
			$this->form_validation->set_rules("CategoryID", "Category", "trim|required");
			$this->form_validation->set_rules("Per", "Per", "trim|required");
			$this->form_validation->set_rules("Code", "Item name", "trim|required|max_length[100]|callback_is_code_unique");
			$this->form_validation->set_rules("Description", "Description", "trim|required");
			$this->form_validation->set_rules("Price", "Price", "trim|required");
		}
	
		if ($this->form_validation->run() == false) {
			echo json_encode(['status' => "error", 'errors' => $this->form_validation->error_array()]);
			exit;
		}
	
		if (!empty($item_id)) {
			$existingItem = $this->UniversalModel->getRecord(TABLE_CUSTOM_ITEM_LIST, ['ID' => $item_id]);
			$code = $existingItem ? $existingItem->Code : 'Item';

			$itemRecord = array(
				'Description' => $this->input->post('Description'),
				'Price' => $this->input->post('Price'),
				'UpdatedBy' => $user_id,
				'UpdatedAt' => date('Y-m-d H:i:s'),
			);
	
			$this->UniversalModel->updaterecord(TABLE_CUSTOM_ITEM_LIST, $itemRecord, ['ID' => $item_id]);
	
			$this->session->set_flashdata("message", '<strong>' . $code . "</strong> updated successfully!");
			$response = ['status' => "success", 'action' => 'updated', 'details' => $itemRecord,'message' => '<strong>' . $code . '</strong> updated successfully!' ];
		} else {
			$itemRecord = array(
				'Code' => $this->input->post('Code'),
				'Description' => $this->input->post('Description'),
				'Price' => $this->input->post('Price'),
				'CategoryID' => $this->input->post('CategoryID'),
				'Multiplier' => $this->input->post('Per'),
				'CreatedBy' => $user_id,
				'UserId' => $user_id
			);
	
			$item_id = $this->UniversalModel->save(TABLE_CUSTOM_ITEM_LIST, $itemRecord);
	
			$this->session->set_flashdata("message", '<strong>' . $this->input->post('Code') . "</strong> saved successfully!");
			$response = ['status' => "success", 'action' => 'inserted', 'details' => $itemRecord, 'message' => '<strong>' . $this->input->post('Code') . '</strong> saved successfully!',];
		}
	
		echo json_encode($response);
		exit;
	}
	
	/**
	 * Callback function to validate if the given Code is unique.
	 *
	 * @param string $code The Code entered in the form.
	 * @return bool Returns true if the Code is unique, false otherwise.
	*/
	public function is_code_unique($code)
	{
		$user_id = $this->session->userdata("user_id"); 

		$this->db->where('Code', $code);
		$this->db->where('UserId', $user_id); 
		$this->db->where('DeletedBy', NULL); 
		$exists = $this->db->get(TABLE_CUSTOM_ITEM_LIST)->num_rows();

		if ($exists > 0) {
			$this->form_validation->set_message('is_code_unique', 'The %s you entered already exists in your item list.');
			return false;
		}

		return true;
	}



	/**
	 * check the name is exist or not
	 * @param mixed $name
	 * @param mixed $id
	 * @return bool
	 */
	public function unique_name($name, $id)
	{

		if (!empty($id)) {
			$this->db->where_not_in('id', $id);
		}
		//$this->db->where('Code',$name);

		$this->db->like('Code', $name);
		$this->db->count_all_results(TABLE_CUSTOM_ITEM_LIST);

		//echo $this->db->last_query(); die;
		if ($this->db->count_all_results(TABLE_CUSTOM_ITEM_LIST) > 0) {
			$this->form_validation->set_message('unique_name', 'Item with this %s already exists.');
			return false;
		} else {
			return true;
		}
	}



	/**
	 * Function Name - edit()
	 * Function Description  -   Update Item Details
	 */
	public function edit($id = '')
	{
		if (check_privileges('edit-item') == false) {
			redirect("dashboard/nopermisson");
		}

		$UserId = $this->session->userdata('user_id');
		$ItemDetail = $this->ItemlistCustomModel->getItemDetail('', $id);

		$Categories = $this->UniversalModel->getRecords(TABLE_INVOICE_CATEGORY, array('DeletedBy' => NULL));

		$this->data['data'] = $ItemDetail[0];
		$this->data['Categories']  = $Categories;

		$this->form_validation->set_rules("Code", "Code", "trim|required|max_length[100]");
		$this->form_validation->set_rules("Description", "Description", "trim|required");
		$this->form_validation->set_rules("Price", "Price", "trim|required|numeric");
		$this->form_validation->set_rules("CategoryID", "Category ID", "trim|required");

		if ($this->form_validation->run() == FALSE) {
			if ($_POST) {
				$this->data['data']['Code'] = $this->input->post('Code');
			}
		} else {
			$user_id = $this->session->userdata("user_id");
			$company_id = $this->session->userdata("CompanyID");
			$this->data = array(
				'Code' => $this->input->post('Code'),
				'Description' => $this->input->post('Description'),
				'Price' => $this->input->post('Price'),
				'CategoryID' => $this->input->post('CategoryID'),
				//'CompanyID' => $company_id,
				'CompanyID' => NULL,
				'UpdatedBy' => $user_id,
				'UpdatedAt' => date('Y-m-d h:i:s')
			);

			$item_record =  $this->UniversalModel->save(TABLE_CUSTOM_ITEM_LIST, $this->data, 'ID', $id);
			$this->session->set_flashdata('message', '<strong>' . $this->input->post('Code') . '</strong> updated successfully');
			redirect('itemcustomlist', 'refresh');
		}
		$this->data['title'] = ' Edit Item';
		$this->load->view('item_custom_list/edit', $this->data);
	}



	/**
	 * Function Name - Item delete()
	 * Function Description - Delete Item details
	 */

	public function delete($id = '')
	{

		/*
		 @added by Nishit
		  
		 @Discription: check Privileges
		 */
		if (check_privileges('delete-item') == false) {
			redirect("dashboard/nopermisson");
		}

		if ($id) {
			$UserId = $this->session->userdata('user_id');
			$DeletedData['DeletedAt'] = date("Y-m-d H:i:s");
			$DeletedData['DeletedBy'] = $UserId;
			$itemData = $this->ItemlistCustomModel->getItemDetail('', $id);

			$this->UniversalModel->save(TABLE_CUSTOM_ITEM_LIST, $DeletedData, "ID", $itemData[0]['ID']);

			$this->session->set_flashdata('message', 'Item deleted successfully');
			redirect('itemcustomlist', 'refresh');
		} else {
			$this->session->set_flashdata('message', 'Item not exist!');
			redirect('itemcustomlist', 'refresh');
		}
	}



	/**
	 * Function Name - paramData()
	 * Function Description  -   paramData
	 */

	public function paramData($postData = '')
	{
		$paramdataString = '?page=true';
		foreach ($postData as $key => $value) {
			$paramdataString .= "&" . $key . "=" . $value;
		}

		return $paramdataString;
	}

	/**
	 * Function Name - deleteAjax()
	 * Function Description  -   deleteAjax
	 */
	public function deleteAjax()
	{
		/*
		 @added by Varsha 
		 @Discription: delete using ajax
		 */

		if ($this->input->post('id')) {
			$id = $this->input->post('id');

			// Get all invoice records where CustomItemId = $id
			$invoiceItems = $this->UniversalModel->getRecords(TABLE_INVOICE, ['CustomItemId' => $id]);

			$usedInInvoice = false;

			if ($invoiceItems && is_array($invoiceItems)) {
				foreach ($invoiceItems as $item) {
					if (!empty($item['InvoiceParentID'])) {
						// Check in invoice table if this parent invoice exists and is not deleted
						$parentInvoice = $this->UniversalModel->getRecord(TABLE_INVOICE, [
							'ID' => $item['InvoiceParentID'],
							'DeletedAt' => NULL
						]);

						if ($parentInvoice) {
							$usedInInvoice = true;
							break;
						}
					}
				}
			}

			if ($usedInInvoice) {
				$response = [
					'status' => 'error',
					'message' => 'Cannot delete. This item is already used in one or more active invoices.'
				];
			} else {
				$existingItem = $this->UniversalModel->getRecord(TABLE_CUSTOM_ITEM_LIST, ['ID' => $id]);
				$code = $existingItem ? $existingItem->Code : 'Item';

				$deleted = $this->UniversalModel->deleteRecord(TABLE_CUSTOM_ITEM_LIST, ['ID' => $id]);

				if ($deleted) {
					$response = [
						'status' => 'success',
						'message' => '<strong>' . $code . '</strong> deleted successfully!',
						'id' => $id
					];
				} else {
					$response = [
						'status' => 'error',
						'message' => 'Failed to delete custom item <strong>' . $code . '</strong>.'
					];
				}
			}
		} else {
			$response = [
				'status' => 'error',
				'message' => 'Invalid request. Item ID missing.'
			];
		}

		echo json_encode($response);
	}
}
