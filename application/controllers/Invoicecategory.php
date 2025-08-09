<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class InvoiceCategory extends MY_Controller {
    public function __construct() {
        parent::__construct();

		parent::gettheme();
		parent::validateUserLogin();
		$this->load->model('InvoicecategoryModel','InvoicecategoryModel');
		$this->load->helper('general');
		
		if($this->session->userdata('UserRoleID')!= USER_ROLE_ADMINISTRATOR) {
			redirect("dashboard/nopermisson");
		}	
    }

	/**
	* Function Name - index()
	* Function Description  -   Show Category Details (Search and Sort)
	*/	
	public function index()
	{	
		$postData  = $_GET;
		$SearchPaging = $this->paramData($postData);
		$sortField = 'invoice_category.ID'; 
		$sortOrder = 'desc';
		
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
		$config['base_url']= base_url().'/categories'.$SearchPaging; 
		$this->data['SearchPaging'] = $SearchPaging;

		$categoryRecords = $this->InvoicecategoryModel->getCategories($offset,$config['per_page'],$orderBy ,$_GET);

		$config['total_rows'] = count($this->InvoicecategoryModel->getCategories('','','',$_GET));
		$this->pagination->initialize($config);
		$this->data['paginglinks'] = $this->pagination->create_links();		
		$this->data['categoryRecords'] = $categoryRecords;
		$this->data['title'] = ' Category Management';
		// Display Pagination Records
		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);	
		$this->data['paging_result_start'] = $paging['paging_result_start'];
		$this->data['paging_result_end'] = $paging['paging_result_end'];
		$this->data['paging_result_total'] = $paging['paging_result_total'];
		$this->data['totalcount'] =$config['total_rows'];
		$this->data['user_role_id'] = $this->session->userdata('UserRoleID');
		$this->load->view('invoice_category/index',$this->data);
	}

	function alpha_dash_space($fullname){
	    if (! preg_match('/^[a-zA-Z\s]+$/', $fullname)) {
	        $this->form_validation->set_message('alpha_dash_space', 'The %s field may only contain alpha characters & White spaces');
	        return FALSE;
	    } else {
	        return TRUE;
	    }
	}


	/**
	 * Function Name - add()
	 * Function Description  -   Add Category Details
	 */
	public function add()
	{
		$this->data['title'] = ' Add Category';
		$UserId = $this->session->userdata('user_id');
		$this->form_validation->set_rules("Name", "Name", "trim|required|callback_alpha_dash_space|max_length[100]|is_unique[invoice_category.Name]");

		if($this->form_validation->run() == false){

		}else{
			// Insert data in category table
			$categoryRecord = array(	
				'Name'=>$this->input->post('Name'),
			);

			$category =  $this->UniversalModel->save(TABLE_INVOICE_CATEGORY,$categoryRecord);
			$this->session->set_flashdata("message", '<strong>'.$this->input->post('Name')."</strong>' saved successfully!");
			redirect("categories",'refresh');
		}
		$this->load->view('invoice_category/add',$this->data);			
	  	
	}

	public function unique_name($name, $id){
        $this->db->where_not_in('id',$id);
        $this->db->where('Name',$name);
        if($this->db->count_all_results(TABLE_INVOICE_CATEGORY) > 0){
        	$this->form_validation->set_message('unique_name', 'Category with this %s already exists.');
            return false;
        }else{
            return true;
        }
    }
		
	/**
	* Function Name - edit()
	* Function Description  -   Update Category Details
	*/

    public function edit($id=''){
        $UserId = $this->session->userdata('user_id');
		$CategoryDetail = $this->InvoicecategoryModel->getCategoryDetail('',$id);
		$this->data['data'] = $CategoryDetail[0];
		$this->form_validation->set_rules("Name", "Name", "trim|required|max_length[100]|callback_alpha_dash_space|callback_unique_name[".$id."]");
		if ($this->form_validation->run() == FALSE){
			if ($_POST)
	        {
	            $this->data['data']['Name'] = $this->input->post('Name');
	        }			
		}else{
			$this->data = array(
				'Name'=>$this->input->post('Name'),
				);
			$category_record =  $this->UniversalModel->save(TABLE_INVOICE_CATEGORY,$this->data,'ID',$id);	
			$this->session->set_flashdata('message', $this->input->post('Name').' updated successfully');
			redirect('categories', 'refresh');
		}
		$this->data['title'] = ' Edit Category';            
		$this->load->view('invoice_category/edit',$this->data);
	}

	/**
	* Function Name - Category delete()
	* Function Description - Delete Category details
	*/
	public function delete($id = '') {
		if($id ) {
			$UserId = $this->session->userdata('user_id');
			$DeletedData['DeletedAt']= date("Y-m-d H:i:s");
			$DeletedData['DeletedBy']= $UserId;
			$categoryData = $this->InvoicecategoryModel->getCategoryDetail('',$id);

			$this->UniversalModel->save(TABLE_INVOICE_CATEGORY,$DeletedData,"ID",$categoryData[0]['ID']);

			$this->session->set_flashdata('message','Category deleted successfully');
			redirect('categories', 'refresh');
		}else {
			$this->session->set_flashdata('message','Category not exist!');
			redirect('categories', 'refresh');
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
}