<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Announcements extends MY_Controller {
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
			$this->load->model('AnnouncementModel','Announcement');
			$this->load->model('UserModel','UserModel');
			$this->load->helper('general');
			do_magic();
			if(check_privileges('announcement-page')==false){				
				redirect("dashboard/nopermisson");
			}

		}
	/**

	* Function Name - index()

	* Function Description  -   Show Jobs Details (Search and Sort)
	*/

	public function index(){

		$postData  = $_GET;

		$SearchPaging= $this->paramData($postData);
		$sortField = 'announcement.ID'; 
		$sortOrder = 'asc';		

		$offset = 0;

		if(isset($_GET['per_page']) && $_GET['per_page']!="") { 
				$offset = $_GET['per_page'];

		}

		if ($this->input->get('pagelimit')) {
            $pagelimit = $this->input->get('pagelimit');
			$this->session->set_userdata('pagelimit',$pagelimit);
        }
        else{
           $pagelimit = 10;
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

		$config['base_url']= base_url().'/announcements/index'.$SearchPaging; 
		$this->data['SearchPaging'] = $SearchPaging;
		$AnnouncementRecords = $this->Announcement->getAnnouncements($offset,$config['per_page'],$orderBy ,$_GET);

		$config['total_rows'] = count($this->Announcement->getAnnouncements('','','',$_GET));

		$this->pagination->initialize($config);

		$this->data['paginglinks'] = $this->pagination->create_links();

		$this->data['AnnouncementRecords'] = $AnnouncementRecords;
		// Display Pagination Records

		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);	

		$this->data['paging_result_start'] = $paging['paging_result_start'];
		$this->data['paging_result_end'] = $paging['paging_result_end'];
		$this->data['paging_result_total'] = $paging['paging_result_total'];

		$this->load->view('announcement/index',$this->data);
	}
	/**
	* Function Name - add()
	* Function Description  -   Add Announcements Details
	*/

	public function add(){

			if(check_privileges('add-announcement')==false){				
				redirect("dashboard/nopermisson");
			}
			
				$this->data['title'] = 'Add Announcement';
				$UserId = $this->session->userdata('user_id');
				$this->form_validation->set_rules("title", "Title", "trim|required|max_length[100]");
				$this->form_validation->set_rules("description", "Description", "trim|required|max_length[100]");
				$this->form_validation->set_rules("company", "Company", "trim|required|max_length[100]");
                if($this->form_validation->run() == false){
				}else{
					$announcement_data = array(

						'Title'=>$this->input->post('title'),

						'Description '=>$this->input->post('description'),
						'CompanyID '=>$this->input->post('company'),

						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId

						);

					$this->UniversalModel->save(TABLE_ANNOUCEMENTS,$announcement_data);
					$this->session->set_flashdata("message", "Announcement saved successfully!");
					redirect("administration/announcement-management",'refresh');

				}	
				$companyList = $this->UserModel->getCompanies();
				$this->data['companyList'] = $companyList;				
				$this->load->view('announcement/add',$this->data);


	 }
	 /**
	 * Function Name - edit()
	 * Function Description  -   Update Announcement Details
	 */

       public function edit($id=''){
			if(check_privileges('edit-announcement')==false){

				redirect("dashboard/nopermisson");
			}

                $UserId = $this->session->userdata('user_id');
			    $this->data['AnnouncementDetail'] = $this->Announcement->getAnnouncement($id);
				$this->form_validation->set_rules("title", "Title", "trim|required|max_length[100]");
				$this->form_validation->set_rules("description", "Description", "trim|required|max_length[100]");
				$this->form_validation->set_rules("company", "Description", "trim|required|max_length[100]");

				if ($this->form_validation->run() == FALSE){ 
				}else{
					$announcement_data = array(
						'Title'=>$this->input->post('title'),
						'Description '=>$this->input->post('description'),
						'CompanyID '=>$this->input->post('company'),
						'CreatedBy'=>$UserId,
						'UpdatedBy'=>$UserId
						);
					$this->UniversalModel->save(TABLE_ANNOUCEMENTS,$announcement_data,'ID',$id);
					$this->session->set_flashdata("message", "Announcement updated successfully!");
					redirect("administration/announcement-management",'refresh');

				}
				$companyList = $this->UserModel->getCompanies();
				$this->data['companyList'] = $companyList;
				$this->data['AnnouncementID'] = $id;
					$this->data['title'] = 'Edit Announcement';

				$this->load->view('announcement/edit',$this->data);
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
	
	/**
	* Function Name - Jobs delete()
	* Function Description - Delete Jobs details
	*/
	public function delete($announcementID = '') {
			if(check_privileges('delete-announcement')==false){
				redirect("dashboard/nopermisson");
			}			
			if($announcementID ) { 
				$UserId = $this->session->userdata('user_id');
				$announcementData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
				$announcementData['DeletedBy']= $UserId;
				$this->UniversalModel->save(TABLE_ANNOUCEMENTS,$announcementData,'ID',$announcementID);
				$this->session->set_flashdata("message", "Announcement deleted successfully!");
				redirect('administration/announcement-management', 'refresh');
			}else {
				$this->session->set_flashdata('message','Announcement not exist!');
				redirect('administration/announcement-management', 'refresh');
			}
	}	
	
			

}


/* End of file announcements.php */

/* Location: ./application/controllers/announcements.php */