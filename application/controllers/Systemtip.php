<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class SystemTip extends MY_Controller {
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
			$this->load->model('SystemTipModel','SystemTip'); 
			$this->load->model('UserModel');  
			$this->load->helper('general');
				if(check_privileges('system-tip')==false){				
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
			$sortField = 'system_tip.ID'; 
			$sortOrder = 'asc';
			$showCursor = '';		
			$sortOrderName = 'desc';		
			$sortOrderDate = 'asc';		
			$showCursorName = '';		
			$showCursorDate = '';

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
			$config['base_url']= base_url().'/systemtip/index'.$SearchPaging; 
			$this->data['SearchPaging'] = $SearchPaging;
			$tipRecords = $this->SystemTip->getSystemTips($offset,$config['per_page'],$orderBy ,$_GET);
			$config['total_rows'] = count($this->SystemTip->getSystemTips('','','',$_GET));
			$this->pagination->initialize($config);
			$this->data['paginglinks'] = $this->pagination->create_links();		
			$this->data['tipRecords'] = $tipRecords;	
			$this->load->view('system-tips/index',$this->data);
		}


	 /**
	 * Function Name - add()
	 * Function Description  -   Add System Tip
	 */
	public function add(){ 

				if(check_privileges('add-system-tip')==false){				
					redirect("dashboard/nopermisson");
				}

				$this->data['title'] = ' Add System Tip';
				$UserId = $this->session->userdata('user_id');
				$this->form_validation->set_rules("message", "Message", "trim|required");
				if($this->form_validation->run() == false){
			    }else{				
					$tipData = array(	
						'Message'=>$this->input->post('message'),					
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
					$system_message =  $this->UniversalModel->save(TABLE_SYSTEM_TIP,$tipData);
					$this->session->set_flashdata("message", "Tip saved successfully!");
					redirect("systemtip",'refresh');
				}
				$this->load->view('system-tips/add',$this->data);


		}
	 /**

	 * Function Name - edit()
	 * Function Description  -   Update Category
	 */

       public function edit($id=''){ 
				if(check_privileges('edit-system-tip')==false){				
					redirect("dashboard/nopermisson");
				}
				$UserId = $this->session->userdata('user_id');
				$this->data['SystemTipDetail'] = $this->SystemTip->getTipDetail($id);
				$this->form_validation->set_rules('message', 'Message', 'required|trim');
				if ($this->form_validation->run() == FALSE) 

				{ 

				}else{	
				$tipData = array(	
						'Message'=>$this->input->post('message'),					
						'UpdatedBy'=>$UserId
						);
					$system_message =  $this->UniversalModel->save(TABLE_SYSTEM_TIP,$tipData,'ID',$id);
					$this->session->set_flashdata('message','Tip updated successfully'); 
					redirect("systemtip",'refresh');
				}
				$this->load->view('system-tips/edit',$this->data);


	 }


	/**

	* Function Name - Company delete()
	* Function Description - Delete Company details
	*/

	public function delete($system_tip_id = '') {
				if(check_privileges('delete-system-tip')==false){				
					redirect("dashboard/nopermisson");
				}
				if($system_tip_id ) { 
					$UserId = $this->session->userdata('user_id');
					$deletedData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
					$deletedData['DeletedBy']= $UserId;
					$this->UniversalModel->save(TABLE_SYSTEM_TIP,$deletedData,"ID",$system_tip_id);
					$this->session->set_flashdata('message','System Tip deleted successfully');
					redirect("systemtip",'refresh');
				}else {
					$this->session->set_flashdata('message','System tip not exist!');
					redirect("systemtip",'refresh');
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
/* End of file systemtip.php */

/* Location: ./application/controllers/systemtip.php */