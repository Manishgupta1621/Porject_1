<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**

 * 

 */

class ItemList extends MY_Controller {

    public function __construct() {

        parent::__construct();



		parent::gettheme();

		parent::validateUserLogin();

		$this->load->model('ItemlistModel','ItemlistModel');

		$this->load->helper('general');
         /*
		 @added by ahan kumar
		 @Discription: check Privileges
		 */

        if(check_privileges('item-page')==false){

			redirect("dashboard/nopermisson");

		 }
		

		/*if($this->session->userdata('UserRoleID')!= USER_ROLE_ADMINISTRATOR) {

			redirect("dashboard/nopermisson");

		}*/

    }



	/**

	* Function Name - index()

	* Function Description  -   Show Item Details (Search and Sort)

	*/	

	public function index()

	{	
		$postData  = $_GET;

		$SearchPaging = $this->paramData($postData);

		$sortField = 'item_list.ID'; 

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

		$config['base_url']= base_url().'/items'.$SearchPaging; 

		$this->data['SearchPaging'] = $SearchPaging;



		$ItemRecords = $this->ItemlistModel->getItems($offset,$config['per_page'],$orderBy ,$_GET);



		$config['total_rows'] = count($this->ItemlistModel->getItems('','','',$_GET));

		$this->pagination->initialize($config);

		$this->data['paginglinks'] = $this->pagination->create_links();		

		$this->data['itemRecords'] = $ItemRecords;

		$this->data['title'] = ' Items Management';

		// Display Pagination Records

		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);	

		$this->data['paging_result_start'] = $paging['paging_result_start'];

		$this->data['paging_result_end'] = $paging['paging_result_end'];

		$this->data['paging_result_total'] = $paging['paging_result_total'];

		$this->data['totalcount'] =$config['total_rows'];

		$this->data['user_role_id'] = $this->session->userdata('UserRoleID');

		//echo "<pre>"; print_r($this->session->userdata); die;

		$this->load->view('item_list/index',$this->data);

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

	 * Function Description  -   Add Item Details

	 */

	public function add()

	{


       /*
		 @added by ahan kumar
		 @Discription: check Privileges
		 */

        if(check_privileges('add-item')==false){

			redirect("dashboard/nopermisson");

		 }


		$Categories = $this->UniversalModel->getRecords(TABLE_INVOICE_CATEGORY,array('DeletedBy' => NULL));



		$this->data['title'] = ' Add Item';

		$this->data['Categories'] = $Categories;

		$UserId = $this->session->userdata('user_id');

		$this->form_validation->set_rules("Code", "Code", "trim|required|max_length[100]");

		$this->form_validation->set_rules("Description", "Description", "trim|required");

		$this->form_validation->set_rules("Price", "Price", "trim|required");

		$this->form_validation->set_rules("CategoryID", "Category ID", "trim|required");



		$user_id = $this->session->userdata("user_id");

		$company_id = $this->session->userdata("CompanyID"); 	



		if($this->form_validation->run() == false){

			//pr($this->form_validation); die;



		}else{

			// Insert data in item_list table

			$itemRecord = array(

				'Code'=>$this->input->post('Code'),

				'Description'=>$this->input->post('Description'),

				'Price'=>$this->input->post('Price'),

				'CategoryID'=>$this->input->post('CategoryID'),

				//'CompanyID' => $company_id,

				'CompanyID' => NULL,

				'CreatedBy' => $user_id

			);

 

			$item =  $this->UniversalModel->save(TABLE_ITEM_LIST,$itemRecord);

			$this->session->set_flashdata("message", '<strong>'.$this->input->post('Code')."</strong> saved successfully!");

			redirect("items",'refresh');

		}

		$this->load->view('item_list/add',$this->data);			

	  	

	}





	public function unique_name($name, $id){

		if(!empty($id)){

			$this->db->where_not_in('id',$id);	

		}        

		//$this->db->where('Code',$name);

		$this->db->like('Code', $name);

		$this->db->count_all_results(TABLE_ITEM_LIST);

		//echo $this->db->last_query(); die;

        if($this->db->count_all_results(TABLE_ITEM_LIST) > 0){

        	$this->form_validation->set_message('unique_name', 'Item with this %s already exists.');

            return false;

        }else{

            return true;

        }

    }

		

	/**

	* Function Name - edit()

	* Function Description  -   Update Item Details

	*/



    public function edit($id=''){

        /*
		 @added by ahan kumar
		 @Discription: check Privileges
		 */
    	if(check_privileges('edit-item')==false){

			redirect("dashboard/nopermisson");

		 }

        $UserId = $this->session->userdata('user_id');

		$ItemDetail = $this->ItemlistModel->getItemDetail('',$id);

		// pr($ItemDetail); //test

		$Categories = $this->UniversalModel->getRecords(TABLE_INVOICE_CATEGORY,array('DeletedBy' => NULL));



		$this->data['data'] = $ItemDetail[0];

		$this->data['Categories']  = $Categories;

		$this->form_validation->set_rules("Code", "Code", "trim|required|max_length[100]");

		$this->form_validation->set_rules("Description", "Description", "trim|required");

		$this->form_validation->set_rules("Price", "Price", "trim|required|numeric");

		$this->form_validation->set_rules("CategoryID", "Category ID", "trim|required");



		if ($this->form_validation->run() == FALSE){

			if ($_POST)

	        {

	            $this->data['data']['Code'] = $this->input->post('Code');

	        }			

		}else{

			$user_id = $this->session->userdata("user_id");  

			$company_id = $this->session->userdata("CompanyID"); 				

			$this->data = array(

				'Code'=>$this->input->post('Code'),

				'Description'=>$this->input->post('Description'),

				'Price'=>$this->input->post('Price'),

				'CategoryID'=>$this->input->post('CategoryID'),

				//'CompanyID' => $company_id,

				'CompanyID' => NULL,

				'UpdatedBy' => $user_id,

				'UpdatedAt' => date('Y-m-d h:i:s')

			);





			$item_record =  $this->UniversalModel->save(TABLE_ITEM_LIST,$this->data,'ID',$id);	

			$this->session->set_flashdata('message', '<strong>'.$this->input->post('Code').'</strong> updated successfully');

			redirect('items', 'refresh');

		}

		$this->data['title'] = ' Edit Item';



		$this->load->view('item_list/edit',$this->data);

	}



	/**

	* Function Name - Item delete()

	* Function Description - Delete Item details

	*/

	public function delete($id = '') {

		 /*
		 @added by ahan kumar
		 @Discription: check Privileges
		 */
		if(check_privileges('delete-item')==false){

			redirect("dashboard/nopermisson");

		 }

		if($id ) {

			$UserId = $this->session->userdata('user_id');

			$DeletedData['DeletedAt']= date("Y-m-d H:i:s");

			$DeletedData['DeletedBy']= $UserId;

			$itemData = $this->ItemlistModel->getItemDetail('',$id);



			$this->UniversalModel->save(TABLE_ITEM_LIST,$DeletedData,"ID",$itemData[0]['ID']);



			$this->session->set_flashdata('message','Item deleted successfully');

			redirect('items', 'refresh');

		}else {

			$this->session->set_flashdata('message','Item not exist!');

			redirect('items', 'refresh');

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