<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Documents extends MY_Controller {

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


		$this->load->model('JobModel','JobModel');

			$this->load->helper('general');


			do_magic();


			if(check_privileges('documents-page')==false){


				redirect("dashboard/nopermisson");


			}


		}


		


		


		


		/**


	* Function Name - paramData()


	* Function Description - param data in array and convert ro string


	*/


									


	public function paramData($postData = ''){


		unset($postData['per_page_company']);		


		$paramdataString = '?page=true';


		foreach($postData as $key=>$value) {					


			$paramdataString.= "&".$key."=".$value;


		}


		return $paramdataString;


	}


	


	/**
	* Function Name - index()
	* Function Description  -   Show All Jobs Documents (Search and Sort)
	*/		


	


	public function index(){
		$this->data['UserCompanyRoleList'] =	$this->JobModel->getPersonRoleList();

		$this->data['jobsList'] = $this->JobModel->jobsByCompany($this->data['UserCompanyRoleList']);
		$postData  = $_GET;

		$SearchPaging= $this->paramData($postData);

		$SearchPagingCompany= $this->paramDataCompany($postData);
		$sortField = 'job.ID'; 
		$sortOrder = 'desc';		
		if(isset($postData['sortorder']) && $postData['sortorder']!="") {
			$sortOrder = $postData['sortorder'];
		}
		 // Sorting Field Name		 
			$sortOrderDocumentName = 'asc';
			$sortOrderJobName = 'asc';
			$sortOrderJobNumber = 'asc';
			$sortOrderDateAdded = 'asc';

			$showCursorDocumentName = '';
			$showCursorJobName = '';
			$showCursorJobNumber = '';
			$showCursorDateAdded = '';
		if(isset($postData['sortfield']) && $postData['sortfield']!="") {
				if($postData['sortfield'] == 'document_name' ) {
					$sortField = 'job_document.name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderDocumentName = 'desc';
								$showCursorDocumentName = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderDocumentName = 'asc';
								$showCursorDocumentName = 'on';
						}
				}elseif($postData['sortfield'] == 'jobname' ) {
					$sortField = 'jobbase.Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderJobName = 'desc';
								$showCursorJobName = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderJobName = 'asc';
								$showCursorJobName = 'on';
						}
				}elseif($postData['sortfield'] == 'jobnumber' ) {
					$sortField = 'job.JobNumber';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderJobNumber = 'desc';
								$showCursorJobNumber = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderJobNumber = 'asc';
								$showCursorJobNumber = 'on';
						}
				}elseif($postData['sortfield'] == 'date' ) {
					$sortField = 'client.Name';
						if(isset($postData['sortorder']) && $postData['sortorder']=="asc") {
								$sortOrder = 'asc';
								$sortOrderDateAdded = 'desc';
								$showCursorDateAdded  = 'on';
						}else {
								$sortOrder = 'desc';
								$sortOrderDateAdded  = 'asc';
								$showCursorDateAdded  = 'on';
						}
				}else {
				}
			}
		$offset = 0;
		$offsetcompany = 0;
		if(isset($_GET['per_page_company']) && $_GET['per_page_company']!="" && isset($_GET['pagingtype']) && $_GET['pagingtype']=="company"  ) { 
				$offsetcompany = $_GET['per_page_company'];
				$offset = 0;
		}
		if(isset($_GET['per_page']) && $_GET['per_page']!="" && isset($_GET['pagingtype']) && $_GET['pagingtype']=="individual"  ) { 
				$offsetcompany = 0;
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

		$config['base_url']= base_url().'/documents'.$SearchPaging."&pagingtype=individual"; 

		$this->data['SearchPaging'] = $SearchPaging;

		// Job Documents paging Records
		$DocumentRecords = $this->JobModel->getAllJobDocument($offset,$config['per_page'],$orderBy ,$_GET);
		$config['total_rows'] = count($this->JobModel->getAllJobDocument('','','',$_GET));	
		$totalRowsDocument = $config['total_rows'];
		$this->pagination->initialize($config);
		$this->data['paginglinks'] = $this->pagination->create_links();
		// Company Documents paging Records

		$this->load->library('cpagination');

		$config['per_page_company']= 10;

		$config['uri_segment'] = 3;

		$config['next_link'] = 'Next';

		$config['prev_link'] = 'Prev';

		$this->data['page'] = $offsetcompany;

		$config['page_query_string'] = TRUE;

		$orderBy = array('CompanyDocument.ID','desc');

		$CompanyDocumentRecords = $this->JobModel->getAllCompanyDocument($offsetcompany,$config['per_page'],$orderBy ,$_GET);
		$config['base_url']= base_url().'/documents'.$SearchPagingCompany."&pagingtype=company"; 
		$config['total_rows'] = count($this->JobModel->getAllCompanyDocument('','','',$_GET));	
		$totalRowsCompanyDocument = $config['total_rows'];
		$this->cpagination->initialize($config);
		$this->data['paginglinksCompany'] = $this->cpagination->create_links();

		$this->data['sortOrderDocumentName'] = $sortOrderDocumentName;
		$this->data['sortOrderJobName'] = $sortOrderJobName;
		$this->data['sortOrderJobNumber'] = $sortOrderJobNumber;
		$this->data['sortOrderDateAdded'] = $sortOrderDateAdded;
		$this->data['showCursorDocumentName'] = $showCursorDocumentName;
		$this->data['showCursorJobName'] = $showCursorJobName;
		$this->data['showCursorJobNumber'] = $showCursorJobNumber;
		$this->data['showCursorDateAdded'] = $showCursorDateAdded;
		$this->data['DocumentRecords'] = $DocumentRecords;  
		$this->data['CompanyDocumentRecords'] = $CompanyDocumentRecords;

		$this->data['title'] = 'Documents';

		// Display Pagination Records
		$paging = pagingDisplay($totalRowsDocument,$this->pagination->cur_page,$this->pagination->per_page);	
		$this->data['paging_result_start'] = $paging['paging_result_start'];
		$this->data['paging_result_end'] = $paging['paging_result_end'];
		$this->data['paging_result_total'] = $paging['paging_result_total'];
		$pagingCompany = pagingDisplay($totalRowsCompanyDocument,$this->cpagination->cur_page_company,$this->cpagination->per_page_company);	
		$this->data['paging_result_start_company'] = $pagingCompany['paging_result_start'];
		$this->data['paging_result_end_company'] = $pagingCompany['paging_result_end'];
		$this->data['paging_result_total_company'] = $pagingCompany['paging_result_total'];

		$this->load->view('documents/index',$this->data);

	}


	/**

	* Function Name - paramData()
	* Function Description - param data in array and convert ro string
	*/							


	public function paramDataCompany($postData = ''){
		unset($postData['per_page']);		
		$paramdataString = '?page=true&';
		foreach($postData as $key=>$value) {					
			$paramdataString.= "&".$key."=".$value;
		}
		return $paramdataString;
	}
	/* 
	* Function Name - deletejobdocument()
	* Function Description - delete job document
	*/

	 public function deletejobdocument($document_id) {

		 if(check_privileges('delete-document')==false){

				redirect("dashboard/nopermisson");

		}

		$UserId = $this->session->userdata('user_id'); 

		 if($document_id ) { 

		    $document = array(

									'DeletedAt'=>date($this->config->item('sitedatedbtimerev')),

									'DeletedBy'=> $UserId

									);
		 $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$document,'ID',$document_id);
			$this->session->set_flashdata('message','Document deleted successfully');
			redirect('documents', 'refresh');
		}else {

			$this->session->set_flashdata('message','Job not exist!');
			redirect('documents', 'refresh');
		}
	} 
	function upload_document(){
		      $UserId = $this->session->userdata('user_id');	
			$job_id = $this->input->post('job_id'); 
			if (!is_dir(SITE_DOCUMENT_ROOT.'assets/Jobs/'.$job_id.'/')) {
					mkdir(SITE_DOCUMENT_ROOT.'assets/Jobs/'.$job_id.'/', 0777, true);
			}
			if(isset($_FILES["Jobdocument"])){
                            $ret = array();
                            $error =$_FILES["Jobdocument"]["error"]; 
                                if(!empty($_FILES["Jobdocument"]['name']))  {
                                    $RandomNum   = time();
                                    $ImageName      = str_replace(' ','-',$_FILES['Jobdocument']['name']);
                                    $ImageType      = $_FILES['Jobdocument']['type']; //"image/png", image/jpeg etc.
                                    $ImageExt = substr($ImageName, strrpos($ImageName, '.'));
                                    $ImageExt       = str_replace('.','',$ImageExt);
                                    $ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
                                    $currentTime  = time();
                                    $NewImageName = $ImageName."-".$currentTime.'.'.$ImageExt;
                                    $output_dir = 'assets/Jobs/'.$job_id.'/';
                                    move_uploaded_file($_FILES["Jobdocument"]["tmp_name"],$output_dir. $NewImageName);
                                    $ret['file']= $NewImageName;
                                }
                        //Save in database 
						if($ret['file']!=""){
						
							$documentOrigionalName = getNameInDocument($ret['file']);
						
							$Filepath = 'assets/Jobs/'.$job_id."/".$ret['file'];
							$documentdata = array(
									'Name'=>$documentOrigionalName, 
									'Filepath'=>$Filepath, 
									'DocumentTypeID '=>NULL,
									'OwnerID'=>$UserId,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);							
							$documentID =  $this->UniversalModel->save(TABLE_DOCUMENT,$documentdata);

						
                        $JobDocumentData = array(
                                    'Name'=>$documentOrigionalName, 
                                    'JobID'=>$job_id,
									'DocumentID'=>$documentID,
									'CreatedBy'=>$UserId,
									'UpdatedBy'=>$UserId
									);
						$SaveRecordID =  $this->UniversalModel->save(TABLE_JOB_DOCUMENT,$JobDocumentData);
						// Save Company Activity
						$activity_type = ACTIVITY_TYPE_ADD_DOCUMENT;
						$activity_action = 'Added';
						$activity_object =  'job_document';
						$activity_object_id =  $SaveRecordID;
						$this->saveCompanyActivity($activity_type,$activity_action,$activity_object,$activity_object_id);
						$this->session->set_flashdata("message", "Document saved successfully!");
						}
						
						// end Save Company Activity
        }
		redirect("documents",'refresh');
	}

}


/* End of file documents.php */
/* Location: ./application/controllers/documents.php */