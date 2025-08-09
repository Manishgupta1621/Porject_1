<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class CardCategories extends MY_Controller {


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


			$this->load->model('CardCategoryModel','CardCategory'); 


			$this->load->model('UserModel');  


			$this->load->helper('general');


				if(check_privileges('business-categories')==false){				


					redirect("dashboard/nopermisson");


				}


        }


		/**


		* Function Name - index()


		* Function Description  -   Show Business Card Categories


		*/	
		public function index(){


			


			


			$postData  = $_GET;


			$SearchPaging = $this->paramData($postData);


			$sortField = 'business_card_categories.Name'; 


			$sortOrder = 'asc';


			$showCursor = '';		


			$sortOrderName = 'desc';		


			$sortOrderDate = 'asc';		


			$showCursorName = '';		


			$showCursorDate = '';
			if(isset($postData['sortorder']) && $postData['sortorder']!="") {


					$sortOrder = $postData['sortorder'];


			}


			


			if(isset($postData['sortfield']) && $postData['sortfield']!="") {	


				if($postData['sortfield'] == 'name' ) {					


						$sortField = 'business_card_categories.Name';


						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {			


								$sortOrder = 'asc';


								$sortOrderName = 'desc';


								$showCursorName = 'on';


						}else {							


								$sortOrder = 'desc';


								$sortOrderName = 'asc';	


								$showCursorName = 'on';


							


						}


				}elseif($postData['sortfield'] == 'date' ) {		


						$sortField = 'business_card_categories.CreatedAt';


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


					$sortField = 'business_card_categories.ID';


			          }


			}


		 // Sorting Field Name


			 
			$offset = 0;


			if(isset($_GET['per_page']) && $_GET['per_page']!="") { 


				$offset = $_GET['per_page'];


			}
			$orderBy = array($sortField,$sortOrder);


			$this->load->library('pagination');  


			$config['per_page']= 10;


			$config['uri_segment'] = 3;


			$config['next_link'] = 'Next';


			$config['prev_link'] = 'Prev';


			$this->data['page'] = $offset;


			$config['page_query_string'] = TRUE;


			$GetRequestData   = $_REQUEST;		


			$config['base_url']= base_url().'/business-card-categories'.$SearchPaging; 


			$this->data['SearchPaging'] = $SearchPaging;


			$categoryRecords = $this->CardCategory->getCategories($offset,$config['per_page'],$orderBy ,$_GET);


			$config['total_rows'] = count($this->CardCategory->getCategories('','','',$_GET));


			$this->pagination->initialize($config);


			$this->data['paginglinks'] = $this->pagination->create_links();		


			$this->data['categoryRecords'] = $categoryRecords;		


			$this->data['sortOrderName'] = $sortOrderName;	


			$this->data['sortOrderDate'] = $sortOrderDate;		


			$this->data['title'] = " Business Card Categories Management";		


			$this->data['showCursorName'] = $showCursorName;		


			$this->data['showCursorDate'] = $showCursorDate;


			$this->load->view('card-categories/index',$this->data);



		}
		


	 /**


 * Function Name - add()


 * Function Description  -   Add Category


 */


	public function add(){ 


	


				if(check_privileges('add-business-card-categories')==false){				


					redirect("dashboard/nopermisson");


				}


	


				$this->data['title'] = ' Add Category';


				$UserId = $this->session->userdata('user_id');


				$this->form_validation->set_rules("name", "Category Name", "trim|required|is_unique[business_card_categories.Name]|max_length[100]");


				


				if($this->form_validation->run() == false){


			    }else{				


					$categoriesData = array(	


						'Name'=>$this->input->post('name'),					


						'CreatedBy'=>$UserId,


						'UpdatedBy'=>$UserId


						);


					$category =  $this->UniversalModel->save('business_card_categories',$categoriesData);


					


					$this->session->set_flashdata("message", "Category saved successfully!");


					redirect("business-card-categories",'refresh');


				}


						$this->load->view('card-categories/add',$this->data);


		}
	


		 /**

		 * Function Name - edit()

		 * Function Description  -   Update Category

		 */

       public function edit($id=''){

				if(check_privileges('add-business-card-categories')==false){				
					redirect("dashboard/nopermisson");
				}

				$UserId = $this->session->userdata('user_id');
				$this->data['categoryDetail'] = $this->CardCategory->getCategoryDetail($id);
				$this->form_validation->set_rules('name', 'Category Name', 'required|trim|edit_unique[business_card_categories.Name.'.$id.']');

				if ($this->form_validation->run() == FALSE){ }
				else{				
					$categoriesData = array(	
						'Name'=>$this->input->post('name'),	
						'UpdatedBy'=>$UserId
						);
					$categoryUpdate =  $this->UniversalModel->save('business_card_categories',$categoriesData,'ID',$id);
					$this->session->set_flashdata('message','category updated successfully'); 
					redirect("business-card-categories",'refresh');
				}
				$this->data['title'] = ' Edit Category';			
				$this->load->view('card-categories/edit',$this->data);
	 }
	/**
	* Function Name - Company delete()
	* Function Description - Delete Company details
	*/

	public function delete($category_id = '') {
				if(check_privileges('delete-business-card-categories')==false){				
					redirect("dashboard/nopermisson");
				}
				if($category_id ) { 
					$UserId = $this->session->userdata('user_id');
					$UpdateCategory['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
					$UpdateCategory['DeletedBy']= $UserId;
					$this->UniversalModel->save('business_card_categories',$UpdateCategory,"ID",$category_id);
					$this->session->set_flashdata('message','Category deleted successfully');
					redirect("business-card-categories",'refresh');
				}else {

					$this->session->set_flashdata('message','Category not exist!');
					redirect("business-card-categories",'refresh');
			    }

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


	


}
/* End of file cardcategories.php */

/* Location: ./application/controllers/cardcategories.php */