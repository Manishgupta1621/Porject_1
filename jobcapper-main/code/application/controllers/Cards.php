<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Cards extends MY_Controller {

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

			$this->load->model('CardModel','Card'); 

			$this->load->model('UserModel');

			$this->load->model('CompanyModel');

			$this->load->model('CardCategoryModel','CardCategory');

			$this->load->model(array('SlamModel'));

			$this->load->model('PeopleModel','PeopleModel');

			$this->load->helper('general');
			

			if(check_privileges('business-cards-page')==false){

					redirect("dashboard/nopermisson");

			}

			//$this->setmainSite('cards/my_business_cards');

        }

		/**

		* Function Name - index()

		* Function Description  -   Show Business Cards

		*/	

		public function index(){

			

			

		

			$CompanyRoleList = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

			$this->data['CompanyRoleList'] = $CompanyRoleList;

			$offset = 0;

			if(isset($_GET['per_page']) && $_GET['per_page']!="") { 

					$offset = $_GET['per_page'];

			}

			$postData  = $_GET;

			$SearchPaging = $this->paramData($postData);

			$sortField = 'profile.ID'; 

			$sortOrder = 'desc';

			$orderBy = array($sortField,$sortOrder);

			$this->load->library('pagination');  

			$config['per_page']= 10;

			$config['uri_segment'] = 3;

			$config['next_link'] = 'Next';

			$config['prev_link'] = 'Prev';

			$this->data['page'] = $offset;

			$config['page_query_string'] = TRUE;

			$GetRequestData   = $_REQUEST;

			$config['base_url']= base_url().'/cards'.$SearchPaging; 

			$this->data['SearchPaging'] = $SearchPaging;

			$cardRecords = $this->Card->getCards($offset,$config['per_page'],$orderBy ,$_GET);

			$config['total_rows'] = count($this->Card->getCards('','','',$_GET));

			$this->pagination->initialize($config);

			

			$this->data['paginglinks'] = $this->pagination->create_links();		

			$this->data['cardRecords'] = $cardRecords;	

			//	echo $this->db->last_query();

			$this->data['title'] = " Business Card  Management";		

			$user_role = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array('ID !='=>1));

			$this->data['user_role'] = $user_role;		

			$this->load->view('cards/index',$this->data);

		}

		

		/**

		* Function Name - list_business_cards()

		* Function Description  -   Show Business Cards

		*/	

		public function list_business_cards(){ 

			$CompanyRoleList = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

			$this->data['CompanyRoleList'] = $CompanyRoleList;

			$offset = 0;

			if(isset($_GET['per_page']) && $_GET['per_page']!="") { 

					$offset = $_GET['per_page'];

			}

			$postData  = $_GET;

			$SearchPaging = $this->paramData($postData);

			$sortField = 'profile.ID'; 

			$sortOrder = 'desc';

			$orderBy = array($sortField,$sortOrder);

			$this->load->library('pagination');  

			$config['per_page']= 10;

			$config['uri_segment'] = 3;

			$config['next_link'] = 'Next';

			$config['prev_link'] = 'Prev';

			$this->data['page'] = $offset;

			$config['page_query_string'] = TRUE;

			$GetRequestData   = $_REQUEST;

			$config['base_url']= base_url().'/list-business-cards'.$SearchPaging; 

			$this->data['SearchPaging'] = $SearchPaging;

			$cardRecords = $this->Card->getCards($offset,$config['per_page'],$orderBy ,$_GET);

			$config['total_rows'] = count($this->Card->getCards('','','',$_GET));

			$this->pagination->initialize($config);

			

			$this->data['paginglinks'] = $this->pagination->create_links();		

			$this->data['cardRecords'] = $cardRecords;	

			//	echo $this->db->last_query();

			$this->data['title'] = " Business Card  Management";		

			$user_role = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array('ID !='=>1));

			$this->data['user_role'] = $user_role;	

			$profileCategoriesData = $this->UserModel->getProfileCategories();

			$this->data['profileCategoriesData'] = $profileCategoriesData;	

			// Display Pagination Records

		$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);	

		$this->data['paging_result_start'] = $paging['paging_result_start'];

		$this->data['paging_result_end'] = $paging['paging_result_end'];

		$this->data['paging_result_total'] = $paging['paging_result_total'];

		$user_id = $this->session->userdata('user_id');

			$getAvailableKeys = $this->Card->getAvailableKeys($user_id);

			$AvailableKey =  $getAvailableKeys['ID'];

				$this->data['AvailableKey'] = $AvailableKey;

			$this->load->view('cards/list-business_cards',$this->data);

			//pr($cardRecords);die;

	}

	

		/**

		* Function Name - my_business_cards()

		* Function Description  -   Show Business Cards

		*/

	function my_business_cards(){

				

				/* 	

				$state=$this->Card->getstate();

				

				echo "<pre>";print_r($state); */

				/* error_reporting(E_ALL);

				ini_set('display_errors',1); */

				

				$this->data['trades']=$this->SlamModel->getTrades();//call model method

				$this->load->model('UserModel','UserModel');

				$companyList = $this->UserModel->getCompanies();

				$companyIds = array();

				foreach($companyList as $rec) {

					$companyIds[] = $rec['ID'];

				}

				

				$this->data['companyIds'] = $companyIds;

				

				

				$CompanyRoleList = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

				$this->data['CompanyRoleList'] = $CompanyRoleList;

				$offset = 0;

				if(isset($_GET['per_page']) && $_GET['per_page']!="" && ($this->input->get('tabs')=='' or $this->input->get('tabs')=='1') ) { 

						$offset = $this->input->get('per_page');

				}

				$offset2 = 0;

				if(isset($_GET['per_page']) && $_GET['per_page']!="" && $this->input->get('tabs')=='2') { 

						$offset2 = $this->input->get('per_page');

				}

				$offset3 = 0;

				if(isset($_GET['per_page']) && $_GET['per_page']!="" && $this->input->get('tabs')=='3') { 

						$offset3 = $this->input->get('per_page');

				}

				

				$postData  = $_GET;

				//$postData['tabs']=all;

				

				$SearchPaging = $this->paramData($postData);

				$sortField = 'profile.ID'; 

				$sortOrder = 'desc';

				$orderBy = array($sortField,$sortOrder);

				$this->load->library('pagination');  

				$config['per_page']= 20;

				$config1['per_page']= 20;

				$config2['per_page']= 20;

				//$config['uri_segment'] = 3;

				//$config1['uri_segment'] = 3;

				$config['next_link'] = 'Next';

				$config['prev_link'] = 'Prev';

				$config1['next_link'] = 'Next';

				$config1['prev_link'] = 'Prev';

				$this->data['page'] = $offset;

				$config['page_query_string'] = TRUE;

				$config1['page_query_string'] = TRUE;

				$GetRequestData   = $_REQUEST;

				if(!empty($this->input->get('filter'))){

					$postData['filterTrade']=$this->input->get('filter');

				}

				$config['base_url']= base_url().'/cards/my_business_cards?tabs=1'; 

				$config1['base_url']= base_url().'/cards/my_business_cards?tabs=2'; 

				$config2['base_url']= base_url().'/cards/my_business_cards?tabs=3'; 

				$this->data['SearchPaging'] = $SearchPaging;

				

				

				//echo $offset.'===='.$config['per_page']; die();

				$config1['total_rows'] = count($this->Card->getCards(null,null,$orderBy ,$postData));

				$cardRecords = $this->Card->getCards($offset2,$config['per_page'],$orderBy ,$postData);

				

				

				

				//echo pr($cardRecords);die;

				

				//echo $config['total_rows'] = count($this->Card->getCards('','','',$_GET));die();

				$postData['myFavCards']='1';

				$cardRecordsFavurite = $this->Card->getCards($offset3,$config2['per_page'],$orderBy ,$postData);

				$config2['total_rows'] = $this->Card->getCards(null,null,$orderBy ,$postData,1);

				$postSkill=array();

				if($this->input->get('hidden_material_vendor')==0 && $this->input->get('hidden_material_vendor')!=''){

					

					array_push($postSkill,2);

				}

				if($this->input->get('hidden_sales_person')=='0' && $this->input->get('hidden_sales_person')!=''){

					array_push($postSkill,3);

				}

				if($this->input->get('hidden_manager')=='0' && $this->input->get('hidden_manager')!=''){

					array_push($postSkill,4);

				}

				if($this->input->get('hidden_contractor')=='0' && $this->input->get('hidden_contractor')!=''){

					array_push($postSkill,5);

				}

				if($this->input->get('hidden_installer')=='0' && $this->input->get('hidden_installer')!=''){

					array_push($postSkill,6);

				}

				

				if(!empty($postSkill)){

					//echo $$postSkill;die;

					$postData['skillCategory']=implode(",",$postSkill);

				}

				

				$postData['all']='1';

				$postData['myFavCards']='';

				

				

				$this->data['total_rows'] = $config['total_rows'] = count($this->Card->getCards(null,null,$orderBy ,$postData));

				

				if(!isset($_GET["tabs"]) || $_GET["tabs"]=='1' || $_GET["tabs"]==''){

				$this->data['cardRecordsAll'] = $this->Card->getCards($offset,$config['per_page'],$orderBy ,$postData);

				

				}

				

				$profileCategoriesData = $this->UserModel->getProfileCategories();	

				

				/* pr($profileCategoriesData);

				die(); */

				

				$profileCategories = array();

				foreach($profileCategoriesData as $cat){

					if($cat['Parent'] && array_key_exists($cat['Parent'], $profileCategories)){

						$profileCategories[$cat['Parent']]['ChildCategories'][] = $cat;

					}

					else{

						$profileCategories[$cat['ID']] = $cat;

					}

				}



				$this->data['profileCategories'] = $profileCategories;  

				//echo "<pre>";print_r($this->data['profileCategories'] );die;

				

				

				//echo $this->db->last_query()."<br>";die;

				$postData['myFavCards']='';

				$perpageitem = $_GET["per_page"];

				

				/*First Tab*/

				$_GET["per_page"] = "";

				if(!isset($_GET["tabs"]) || $_GET["tabs"]=='1'){

					$_GET["per_page"] = $perpageitem;

				}

				 $this->pagination->initialize($config);	

				// echo "<pre>";print_r($this->pagination);die;

				 /* $this->pagination->base_url=base_url().'/cards/my_business_cards'.$SearchPaging.'&tabs=1'; */

				 $this->data['paginglinks_all'] = $this->pagination->create_links();

				 /**/

				 

			   /*Second Tab*/

				 

				$_GET["per_page"] = "";

				if($_GET["tabs"]=='2'){

					$_GET["per_page"] = $perpageitem;

				}

				$this->pagination->initialize($config1);

				/* $this->pagination->base_url=base_url().'/cards/my_business_cards'.$SearchPaging.'&tabs=2'; */

				

				$this->data['paginglinks'] = $this->pagination->create_links();

				

				/**/

				

				 /*Third Tab*/

				 

				//$config3 = $config;

				$_GET["per_page"] = "";

				if($_GET["tabs"]=='3'){

					$_GET["per_page"] = $perpageitem;

				}

				$this->pagination->initialize($config2);

				/* $this->pagination->base_url=base_url().'/cards/my_business_cards'.$SearchPaging.'&tabs=2'; */

				$this->data['paginglinks_favorite'] = $this->pagination->create_links();

				/**/

				

				if($_GET["tabs"] !='' && $_GET["tabs"]=='2'){

				$this->data['cardRecords'] = $cardRecords;

				}

				if($_GET["tabs"] !='' && $_GET["tabs"]=='3'){

				$this->data['cardRecordsFavurite'] = $cardRecordsFavurite;

				}

				//echo "<pre>";print_r($cardRecords);die;

				$this->data['title'] = "Business Card  Management";		

				$user_role = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array('ID !='=>1));

				$this->data['user_role'] = $user_role;	

				$profileCategoriesData = $this->UserModel->getProfileSubCategories();

				//pr($profileCategoriesData);

				foreach ($profileCategoriesData as $val) {

						$profileCategoriesDataNew[$val['Label']] = $val;    

					}

				$this->data['profileCategoriesData'] = $profileCategoriesDataNew;	

				//pr($this->data['profileCategoriesData']);

				

				

				$profileCategoryMain = $this->UniversalModel->getRecords(TABLE_PROFILE_CATEGORIES,array('Parent'=>0));//get main profile category

				$this->data['profileCategoryMain'] = $profileCategoryMain;	

				// Display Pagination Records

				$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);

				$paging1 = pagingDisplay($config1['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);

				$this->data['paging_result_start'] = $paging['paging_result_start'];

				$this->data['paging_result_end'] = $paging['paging_result_end'];

				$this->data['paging_result_total'] = $paging['paging_result_total'];

				$user_id = $this->session->userdata('user_id');

				$getAvailableKeys = $this->Card->getAvailableKeys($user_id);

				$AvailableKey =  $getAvailableKeys['ID'];

				if($this->session->userdata('UserRoleID') == USER_ROLE_FREE_USER){

					$this->data['AvailableKey'] = '';

					//$this->data['AvailableKey'] = $AvailableKey;

					//jashere

				}else{

					$this->data['AvailableKey'] = $AvailableKey;

				}

				$this->data['CompanyRole'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

				

				$this->load->view('cards/my-business_cards',$this->data);

				

	}

	

		

		/**

		* Function Name - my_business_cards()

		* Function Description  -   Show Business Cards

		*/

		function my_business_cards_test(){

	

				$this->data['trades']=$this->SlamModel->getTrades();//call model method

				$this->load->model('UserModel','UserModel');

				$companyList = $this->UserModel->getCompanies();

				$companyIds = array();

				foreach($companyList as $rec) {

					$companyIds[] = $rec['ID'];

				}

				

				$this->data['companyIds'] = $companyIds;

				

				

				$CompanyRoleList = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

				$this->data['CompanyRoleList'] = $CompanyRoleList;

				$offset = 0;

				if(isset($_GET['per_page']) && $_GET['per_page']!="") { 

						$offset = $this->input->get('per_page');

				}

				$postData  = $_GET;

				$SearchPaging = $this->paramData($postData);

				$sortField = 'profile.ID'; 

				$sortOrder = 'desc';

				$orderBy = array($sortField,$sortOrder);

				$this->load->library('pagination');  

				$config['per_page']= 100;

				$config1['per_page']= 100;

				$config['uri_segment'] = 3;

				$config1['uri_segment'] = 3;

				$config['next_link'] = 'Next';

				$config['prev_link'] = 'Prev';

				$config1['next_link'] = 'Next';

				$config1['prev_link'] = 'Prev';

				$this->data['page'] = $offset;

				$config['page_query_string'] = TRUE;

				$config1['page_query_string'] = TRUE;

				$GetRequestData   = $_REQUEST;

				if(!empty($this->input->get('filter'))){

					$postData['filterTrade']=$this->input->get('filter');

				}

				$config['base_url']= base_url().'/cards/my_business_cards'.$SearchPaging; 

				$config1['base_url']= base_url().'/cards/my_business_cards'.$SearchPaging; 

				$this->data['SearchPaging'] = $SearchPaging;

				$cardRecords = $this->Card->getCards__bkp($offset,$config['per_page'],$orderBy ,$postData);

				//echo pr($cardRecords);die;

				$config['total_rows'] = count($this->Card->getCards__bkp('','','',$postData));

				

				$postData['myFavCards']='1';

				$cardRecordsFavurite = $this->Card->getCards__bkp($offset,$config1['per_page'],$orderBy ,$postData);

				$postSkill=array();

				if($this->input->get('hidden_material_vendor')==0 && $this->input->get('hidden_material_vendor')!=''){

					

					array_push($postSkill,2);

				}

				if($this->input->get('hidden_sales_person')=='0' && $this->input->get('hidden_sales_person')!=''){

					array_push($postSkill,3);

				}

				if($this->input->get('hidden_manager')=='0' && $this->input->get('hidden_manager')!=''){

					array_push($postSkill,4);

				}

				if($this->input->get('hidden_contractor')=='0' && $this->input->get('hidden_contractor')!=''){

					array_push($postSkill,5);

				}

				if($this->input->get('hidden_installer')=='0' && $this->input->get('hidden_installer')!=''){

					array_push($postSkill,6);

				}

				

				if(!empty($postSkill)){

					//echo $$postSkill;die;

					$postData['skillCategory']=implode(",",$postSkill);

				}

				

				$postData['all']='1';

				$this->data['cardRecordsAll'] = $this->Card->getCards__bkp($offset,$config['per_page'],$orderBy ,$postData);

				$config1['total_rows'] = count($this->Card->getCards__bkp('','','',$postData));

				$this->pagination->initialize($config);

				$this->pagination->initialize($config1);

				$this->data['paginglinks'] = $this->pagination->create_links();		

				$this->data['cardRecords'] = $cardRecords;

				$this->data['cardRecordsFavurite'] = $cardRecordsFavurite;

				//echo "<pre>";print_r($cardRecords);die;

				$this->data['title'] = "Business Card  Management";		

				$user_role = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array('ID !='=>1));

				$this->data['user_role'] = $user_role;	

				$profileCategoriesData = $this->UserModel->getProfileSubCategories();

				foreach ($profileCategoriesData as $val) {

						$profileCategoriesDataNew[$val['Label']] = $val;    

					}

					

					

				$this->data['profileCategoriesData'] = $profileCategoriesDataNew;	

				$profileCategoryMain = $this->UniversalModel->getRecords(TABLE_PROFILE_CATEGORIES,array('Parent'=>0));//get main profile category

				$this->data['profileCategoryMain'] = $profileCategoryMain;	

				// Display Pagination Records

				$paging = pagingDisplay($config['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);

				$paging1 = pagingDisplay($config1['total_rows'],$this->pagination->cur_page,$this->pagination->per_page);

				$this->data['paging_result_start'] = $paging['paging_result_start'];

				$this->data['paging_result_end'] = $paging['paging_result_end'];

				$this->data['paging_result_total'] = $paging['paging_result_total'];

				$user_id = $this->session->userdata('user_id');

				$getAvailableKeys = $this->Card->getAvailableKeys($user_id);

				

				$AvailableKey =  $getAvailableKeys['ID'];

				if($this->session->userdata('UserRoleID') == USER_ROLE_FREE_USER){

					$this->data['AvailableKey'] = '';

					//$this->data['AvailableKey'] = $AvailableKey;

					//jashere

				}else{

					$this->data['AvailableKey'] = $AvailableKey;

				}

				

				

				$this->load->view('cards/my-business_cards_18_04_2017',$this->data);

		}

		

		

		

	

	

		/**

		* Function Name - view()

		* Function Description  -   Show Business Cards

		*/

		public function view(){

			$postData  = $_GET;

			$this->data['SearchPaging'] = $SearchPaging;

			$FavoriteCard = $this->Card->FavoriteCard($postData);

			$CompanyCards = $this->Card->CompanyCards($postData);

			$ExternalCards = $this->Card->ExternalCards($postData);		

			//$this->data['categories'] = $this->CardCategory->getCategories('','','','');

			$this->data['FavoriteCard'] = $FavoriteCard;	

			$this->data['CompanyCards'] = $CompanyCards;	

			$this->data['ExternalCards'] = $ExternalCards;	

			//pr($this->data['ExternalCards']);die;

			$this->load->view('cards/view',$this->data);

		}

		/**

		* Function Name - update_business_card()

		* Function Description  -   Update Business Cards

		*/

		public function update_business_card(){

			$UserId = $this->session->userdata('user_id');

			if($this->input->post('CardID') && $this->input->post('ProfileData')) {		$checkCard = array();

					$i =1;

					foreach($this->input->post('ProfileData') as $key=>$value){

						$checkCard[$i] = $key;

						$i++;

					}

					$checkFavorite = array();

					$count =1;

					foreach($this->input->post('Favorite') as $key=>$value){

						$checkFavorite[$count] = $key;

						$count++;

					}

					// Check Business Card

					foreach($this->input->post('CardID') as $key=>$val){

							if(in_array($key,$checkCard)){

								$is_favorite = 0;

								if(in_array($key,$checkFavorite)){ 

								 $is_favorite = 1;

								}

								$business_card_network	= $this->input->post('CardType')[$key];

								$this->addCard($UserId,$key,$business_card_network,$is_favorite);

							}else{

								$business_card_network	= $this->input->post('CardType')[$key];

								$this->removeCard($UserId,$key);

							}

					}

					// Check Favorite Card

					/*foreach($this->input->post('CardID') as $key=>$val){

							if(in_array($key,$checkFavorite)){

									$this->addFavorite($UserId,$key);

							}else{

								$this->removeFavorite($UserId,$key);

							}

					}*/

			}

			redirect("cards/view",'refresh');

		}

		/**

		* Function Name - add()

		* Function Description  -   Create Business Cards

		*/	

		public function add(){ 

				$UserId = $this->session->userdata('user_id');

				$CompanyId = $this->session->userdata('CompanyID');

				$PersonID = $this->session->userdata('PersonID');

				$this->form_validation->set_rules("nick_name", "Nick Name", "trim|required|max_length[100]");

				$this->form_validation->set_rules("company_name", "Company ", "trim|required");

				$this->form_validation->set_rules("phone_number", "Phone Number", "trim|required|max_length[500]");

				$this->form_validation->set_rules("address", "Address ", "trim|required");

				$this->form_validation->set_rules("role_id[]", "User Role", "trim|required|max_length[500]");

				if($this->form_validation->run() == false){

				}else{

												

					//End for Custom Lines

					 $this->session->set_flashdata("message", "Cards saved successfully!");

				redirect("cards",'refresh');

			}	

			$this->data['user_role'] = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array('ID !='=>USER_ROLE_ADMINISTRATOR));

			

			//$this->data['company_address'] = $this->CompanyModel->getCompanyAddress($CompanyId,'');

			//$this->data['company_roles'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());	

			//$this->data['company_details']=$this->CompanyModel->getCompanyDetail($CompanyId);

			$this->load->view('cards/add',$this->data);

		}

		/**

		* Function Name - edit()

		* Function Description  -   Edit Business Cards

		*/	

		public function edit($id){ 

				$UserId = $this->session->userdata('user_id');

				$CompanyId = $this->session->userdata('CompanyID');

				$this->form_validation->set_rules("nick_name", "Nick Name", "trim|required|max_length[100]");

				$this->form_validation->set_rules("company_name", "Company ", "trim|required");

				$this->form_validation->set_rules("phone_number", "Phone Number", "trim|required|max_length[100]");

				$this->form_validation->set_rules("address", "Address ", "trim|required");

				$this->form_validation->set_rules("role_id[]", "User Role", "trim|required|max_length[500]");

				if($this->form_validation->run() == false){

			    }else{

					foreach($this->input->post('custom-line') as $linekey=>$linevalue){	

						if($linekey!="" && $linevalue!=""){	

							$CustomLineData = array(	

								'Note'=>$linevalue,	

								'UpdatedBy'=>$UserId

								);

							$where = array('BusinessCardID' => $id, 'LineOrder' => $linekey);

							$this->db->where($where);

							$this->db->update(TABLE_BUSINESS_CARD_LINE, $CustomLineData);

						}	

					}

				$this->addBusinessCardLine($id);

				$UserCardData = array(	

							'NickName'=> $this->input->post('nick_name'),

							'CompanyName'=>$this->input->post('company_name'),

							'UserID'=>$UserId,

							'CreatedBy'=>$UserId,

							'UpdatedBy'=>$UserId

							);



						if($this->input->post('address')){

							$UserCardData['CompanyLocationID'] = $this->input->post('address');

						}	

				$business_cards =  $this->UniversalModel->save(TABLE_BUSINESS_CARDS,$UserCardData,'ID',$id);

					$PhoneID = $this->input->post('PhoneTableID');

					$phone_data = array(	

									'CountryCode'=>getCountryCode(), 

									'AreaCode '=>'',

									'Number'=>$this->input->post('phone_number'),

									'UpdatedBy'=>$UserId

									);

					$ph_number =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$phone_data,'ID',$PhoneID);				



						$NewUserRole = $this->input->post('role_id');

						$oldUserRole =  explode(',',$this->input->post('BusinessCardRoleID'));	

						$NewRole = array_diff($NewUserRole, $oldUserRole);

					   $oldRole = array_diff($oldUserRole, $NewUserRole);

					   // Add Card Role	

					foreach($NewRole as $key=>$value){

						$this->db->select("*");

						$this->db->from(TABLE_BUSINESS_CARDS_ROLE.' AS business_cards_role');	

						$whereSearch = "business_cards_role.BusinessCardID = '".$id."' and business_cards_role.PersonRoleID = '".$value."' ";

						$this->db->where($whereSearch);	

						$query = $this->db->get();

						$rowcount = $query->num_rows();

						if($rowcount > 0) {

							$query_result= $query->row();

							 $business_card_role = array(	

								'BusinessCardID'=>$id, 

								'PersonRoleID '=>$value,

								'DeletedAt'=>Null,

								'DeletedBy'=>Null,

								'UpdatedAt'=>date($this->config->item('sitedatedbtimerev')),

								'UpdatedBy'=>$UserId

							);

						$this->UniversalModel->save(TABLE_BUSINESS_CARDS_ROLE,$business_card_role,'ID',$query_result->ID);

							}else{

							 $business_card_role = array(	

								'BusinessCardID'=>$id, 

								'PersonRoleID '=>$value,

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId

							);

							$personrole =  $this->UniversalModel->save(TABLE_BUSINESS_CARDS_ROLE,$business_card_role);

						}

					 }

					 //Remove Card Role

						$oldRole = array_diff($oldUserRole, $NewUserRole);

						foreach($oldRole as $key=>$value){

								$DeleteCardRole = array(

										'DeletedBy'=>$UserId,

										'DeletedAt'=>date($this->config->item('sitedatedbtimerev'))

								);

							$where = array('BusinessCardID' => $id, 'PersonRoleID' => $value);

							$this->db->where($where);

							$this->db->update(TABLE_BUSINESS_CARDS_ROLE, $DeleteCardRole);

						 }

				$this->session->set_flashdata("message", "Cards saved successfully!");

				redirect("cards",'refresh');

			}	

				$this->data['user_role'] = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array('ID !='=>USER_ROLE_ADMINISTRATOR));

				$this->data['categories'] = $this->CardCategory->getCategories('','','','');

				$this->data['CardDetails'] = $this->Card->getCardDetail($id);				

				$this->data['cardId'] = $id;

				$this->data['CardRoleDetails'] = $this->Card->getCardRole($id);

				$this->data['company_address'] = $this->CompanyModel->getCompanyAddress($CompanyId,'');

				$this->data['company_roles'] = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());	

				$this->load->view('cards/edit',$this->data);

		}



	/**

	* Function Name -  delete()

	* Function Description - Delete Card details

	*/

	public function delete($cardID = '') {

		    if($cardID ) { 

			$UserId = $this->session->userdata('user_id');

			$phoneData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

			$phoneData['DeletedBy']= $UserId;

            $CardData = $this->Card->getCardDetail('',$cardID);

			$deletePhoneData = $this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$CardData['PhoneTableID']);	

			$deletePersonPhoneData = $this->UniversalModel->save(TABLE_BUSINESS_CARD_PHONE,$phoneData,"PhoneNumberID",$CardData['PhoneTableID']);

			$deleteAddress = $this->UniversalModel->save(TABLE_ADDRESS,$phoneData,"ID",$CardData['AddressTableID']);

			$deleteAddressBusiness = $this->UniversalModel->save(TABLE_BUSINESS_CARD_ADDRESS,$phoneData,"AddressID",$CardData['AddressTableID']);

			$deleteAddressBusiness = $this->UniversalModel->save(TABLE_BUSINESS_CARDS,$phoneData,"ID",$cardID);

			$this->session->set_flashdata('message','Card deleted successfully');

				redirect('cards', 'refresh');



			}else {

				$this->session->set_flashdata('message','People not exist!');

				redirect('cards', 'refresh');

		    }

		}	

		

	public function show_waiting_message(){

		$to_user_id = $this->input->post('to_user_id');

		$type = $this->input->post('type');

		$userInfo =  $this->UserModel->getUserRowByUserID($this->input->post('to_user_id'));

		if($type=='handshake'){

			$msgTitle = "Handshake Sent";

			$msgContent = "Please wait for ".$userInfo['FirstName']." ".$userInfo['LastName']." to accept your Handshake request.";

		}elseif($type=='key-request'){

			$msgTitle = "Key Awating";

			$msgContent = "Please wait for ".$userInfo['FirstName']." ".$userInfo['LastName']." to accpet your Key Request..";

			

		}else {

			$msgTitle = "";

			$msgContent = "";

		}

		$this->data['BusinessCardUserName'] = $userInfo['FirstName']." ".$userInfo['LastName'];

		$this->data['msgTitle'] = $msgTitle;

		$this->data['msgContent'] = $msgContent;

		$this->data['type'] = $type;

		$this->data['to_user_id'] = $to_user_id;

		

		$this->load->viewblank('cards/show-message',$this->data);

	}



	public function nokeys(){

		$to_user_id = $this->input->post('to_user_id');

		$type = $this->input->post('type');

		$userInfo =  $this->UserModel->getUserRowByUserID($this->input->post('to_user_id'));

		

			$msgTitle = "No Keys Available";

			$msgContent = "No Keys available in your account.You need to purchase key";

			

		

		$this->data['msgTitle'] = $msgTitle;

		$this->data['msgContent'] = $msgContent;

		

		$this->load->viewblank('cards/show-message',$this->data);

	}	

	/**

	* Function Name - keepcard()

	* Function Description  -   Add business Cards in company/external network

	*/

	public function keepcard(){



	//print_r($_POST);die;

		$UserId = $this->session->userdata('user_id');

		//$business_card_id = $this->input->post('business_card_id');

		$card_profile_id = $this->input->post('card_profile_id'); 

		$business_card_network = $this->input->post('business_card_network');

		$business_card_favorite_value = $this->input->post('business_card_favorite_value');

		$CardType=$_POST['cardtype']; 

		//echo $CardType;

		if(!empty($card_profile_id) && $card_profile_id != '' && $card_profile_id!="" ) {

			

		

			if($CardType=='user'){

			$checkBusinessCard = $this->UniversalModel->getRecord(TABLE_BUSINESS_CARD_NETWORK,array('ProfileID'=>$card_profile_id,'UserID'=>$UserId));

			

			//print_r($checkBusinessCard);die;

			$cardData = array();

			if($checkBusinessCard->ID){

			

				$cardData['ProfileID'] = $card_profile_id;

				$cardData['UserID'] = $UserId;

				$cardData['NetworkType'] = $business_card_network;

				$cardData['isFavorite'] = $business_card_favorite_value;

				$cardData['UpdatedBy'] = $UserId;

				$cardData['DeletedBy'] = NULL;

				$this->UniversalModel->save(TABLE_BUSINESS_CARD_NETWORK,$cardData,"ID",$checkBusinessCard->ID);

			}else {	

			//	$cardData['BusinessCardID'] = $business_card_id;

				$cardData['ProfileID'] = $card_profile_id;

				$cardData['UserID'] = $UserId;

				$cardData['NetworkType'] = $business_card_network;	

				$cardData['isFavorite'] = $business_card_favorite_value;

				$cardData['CreatedBy'] = $UserId;

				$cardData['UpdatedBy'] = $UserId;

				$this->UniversalModel->save(TABLE_BUSINESS_CARD_NETWORK,$cardData);

			}

			echo '1';

		}

		else {

		

			$checkBusinessCard = $this->UniversalModel->getRecord(DBNAMELEAD.'.leads_network',array('LeadID'=>$card_profile_id,'UserID'=>$UserId));

			

			//print_r($checkBusinessCard);die;

			$cardData = array();

			if($checkBusinessCard->ID){

			

				$cardData['LeadID'] = $card_profile_id;

				$cardData['UserID'] = $UserId;

				$cardData['NetworkType'] = $business_card_network;

				$cardData['isFavorite'] = $business_card_favorite_value;

				$cardData['UpdatedBy'] = $UserId;

				$cardData['DeletedBy'] = NULL;

				$this->UniversalModel->save(DBNAMELEAD.'.leads_network',$cardData,"ID",$checkBusinessCard->ID);

			}else {	

			//	$cardData['BusinessCardID'] = $business_card_id;

				$cardData['LeadID'] = $card_profile_id;

				$cardData['UserID'] = $UserId;

				$cardData['NetworkType'] = $business_card_network;	

				$cardData['isFavorite'] = $business_card_favorite_value;

				$cardData['CreatedBy'] = $UserId;

				$cardData['UpdatedBy'] = $UserId;

				$this->UniversalModel->save(DBNAMELEAD.'.leads_network',$cardData);

			}

			echo '1';

			

			

		}

		}

		else {

			echo '0';

		}

	}

	

	



	/**

	* Function Name - discard()

	* Function Description  - Remove business Cards in company/external network

	*/

	public function discard(){

		



		//print_r($_POST);die;

		$UserId = $this->session->userdata('user_id');

		//$business_card_id = $this->input->post('business_card_id');

		$card_profile_id = $this->input->post('card_profile_id'); 

		$CardType=$_POST['cardtype']; 



		if(!empty($card_profile_id) && $card_profile_id != '' && $card_profile_id!="" ) {

			

			

			if($CardType=='user'){

			

			$checkBusinessCard = $this->UniversalModel->getRecord(TABLE_BUSINESS_CARD_NETWORK,array('ProfileID'=>$card_profile_id,'UserID'=>$UserId));

			

			$cardData = array();

			if($checkBusinessCard->ID){	

				$cardData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

				$cardData['DeletedBy'] = $UserId;

				$this->UniversalModel->save(TABLE_BUSINESS_CARD_NETWORK,$cardData,"ID",$checkBusinessCard->ID);

			}

			echo '1';

			} 

			else {

				

				$checkBusinessCard = $this->UniversalModel->getRecord(DBNAMELEAD.'.leads_network',array('LeadID'=>$card_profile_id,'UserID'=>$UserId));

			

			$cardData = array();

			if($checkBusinessCard->ID){	

				$cardData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

				$cardData['DeletedBy'] = $UserId;

				$this->UniversalModel->save(DBNAMELEAD.'.leads_network',$cardData,"ID",$checkBusinessCard->ID);

			}

			echo '1';	

				

				

			}

		}

		

		

		else {

			echo '0';

		}

	}

	

	/**

	* Function Name - state()

	*/

	public function getCity(){

		$ci = get_instance();  

		$state_code=$_POST['state_code'];

		$cityhtml = '';

		$checkFriendQuery = "SELECT ID,City_Name,City_State_Code

			FROM ".DBNAMELEAD.".leads_cities where City_State_Code = '".$state_code."'"; 

			$pendingFriendList =  $ci->db->query($checkFriendQuery);

			

			$cities =	$pendingFriendList->result_array();

			$cityhtml .= '<option> Select City</option>';

			foreach($cities as $city){

			$selected='';

			

			if($_POST['city_name']==$city['City_Name']){

				

				$selected = 'selected="selected"';

			}

			

			 $cityhtml .= '<option '.$selected.' value="'.$city["City_Name"].'"> '.$city["City_Name"] . '</option>'; 



			}

			

			echo $cityhtml;	



			

		

	}

	/**

	* Function Name - sendHandshake()

	* Function Description  -   Add User on SCIP System 

	*/

	public function sendhandshake(){

		$FromUserId = $this->session->userdata('user_id');

		$ToUserId = $this->input->post('to_user_id');

		$UserId = $this->session->userdata('user_id');

		if(!empty($ToUserId) && $ToUserId != '' && $FromUserId!="" ) {

			$checkFriend = $this->Card->checkFriend($ToUserId,$FromUserId);		

			$FriendData = array();

			if($checkFriend->ID){

				$FriendData['FromUserId'] = $FromUserId;

				$FriendData['ToUserId'] = $ToUserId;

				$FriendData['UpdatedBy'] = $UserId;

				$FriendData['Status'] = FRIENDSHIP_PENDING;

				$FriendData['DeletedBy'] = NULL;

				$FriendData['DeletedAt'] = NULL;

				$this->UniversalModel->save(TABLE_FRIENDS,$FriendData,"ID",$checkFriend->ID);

			}else {		

				$FriendData['FromUserId'] = $FromUserId;

				$FriendData['ToUserId'] = $ToUserId;

				$FriendData['UpdatedBy'] = $UserId;

				$FriendData['CreatedBy'] = $UserId;

				$this->UniversalModel->save(TABLE_FRIENDS,$FriendData);



			}

			echo '1';

		}else {

			echo '0';

		}

	}

	/**

	* Function Name - breakhandshake()

	* Function Description  - Remove User on SCIP System 

	*/

	public function breakhandshake(){

		$FromUserId = $this->session->userdata('user_id');

		$ToUserId = $this->input->post('to_user_id');

		$UserId = $this->session->userdata('user_id');

		if(!empty($ToUserId) && $ToUserId != '' && $FromUserId!="" ) {

			$checkFriend = $this->Card->checkFriend($ToUserId,$FromUserId);	

			$FriendData = array();

			if($checkFriend->ID){

				$FriendData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

				$FriendData['DeletedBy'] = $UserId;

				$this->UniversalModel->save(TABLE_FRIENDS,$FriendData,"ID",$checkFriend->ID);

				echo '1';

			}	

		}else {

			echo '0';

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

	/**

	* Function Name - AddCard()

	* Function Description - Add card

	*/

	public function addCard($UserId = '0',$ProfileID = '0',$business_card_network = '0',$is_favorite = '0'){

		if(!empty($ProfileID) && $ProfileID != '' && $UserId!="" ) {		

			$checkBusinessCard = $this->UniversalModel->getRecord(TABLE_BUSINESS_CARD_NETWORK,array('ProfileID'=>$ProfileID,'UserID'=>$UserId));

			$cardData = array();

			if($checkBusinessCard->ID){	

				$cardData['ProfileID'] = $ProfileID;

				$cardData['UserID'] = $UserId;

				$cardData['NetworkType'] = $business_card_network;

				$cardData['isFavorite'] = $is_favorite;

				$cardData['UpdatedBy'] = $UserId;

				$cardData['DeletedBy'] = NULL;

				$this->UniversalModel->save(TABLE_BUSINESS_CARD_NETWORK,$cardData,"ID",$checkBusinessCard->ID);

			}else {		

				$cardData['ProfileID'] = $ProfileID;

				$cardData['UserID'] = $UserId;

				$cardData['NetworkType'] = $business_card_network;

				$cardData['isFavorite'] = $is_favorite;	

				$cardData['CreatedBy'] = $UserId;

				$cardData['UpdatedBy'] = $UserId;

				$this->UniversalModel->save(TABLE_BUSINESS_CARD_NETWORK,$cardData);

			}

		}else {

		}

	}	



	/**

	* Function Name - removecard()

	* Function Description  - Remove business Cards in company/external network

	*/

	public function removeCard($UserId = '0',$ProfileID = ''){			

		if(!empty($ProfileID) && $ProfileID != '' && $UserId!="" ) {

			$checkBusinessCard = $this->UniversalModel->getRecord(TABLE_BUSINESS_CARD_NETWORK,array('ProfileID'=>$ProfileID,'UserID'=>$UserId));

			$cardData = array();

			if($checkBusinessCard->ID){

				$cardData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

				$cardData['DeletedBy'] = $UserId;

				$this->UniversalModel->save(TABLE_BUSINESS_CARD_NETWORK,$cardData,"ID",$checkBusinessCard->ID);

			}

		}else {

		}

	}

	/**

	* Function Name - save_favorite()

	* Function Description  - add favorite

	*/

	public function save_favorite(){

		$UserId = $this->session->userdata('user_id');

		$profile_id = $this->input->post('profile_id');

		$CardType=$_POST['cardtype']; 

		if(!empty($profile_id) && $profile_id != '' && $profile_id!="" ) {

			

			if($CardType=='user'){

			$checkFavorite = $this->Card->checkFavorite($UserId,$profile_id);	

		//print_r($checkFavorite);die;			

			$FavoriteData = array();

			if($checkFavorite->ID){

				$FavoriteData['ProfileID'] = $profile_id;

				$FavoriteData['UserID'] = $UserId;

				

				$FavoriteData['isFavorite'] = BUSINESS_CARD_FAVORITE;

				$FavoriteData['UpdatedBy'] = $UserId;				

				$FavoriteData['DeletedBy'] = NULL;

				$FavoriteData['DeletedAt'] = NULL;

				$this->UniversalModel->save(TABLE_BUSINESS_CARD_NETWORK,$FavoriteData,"ID",$checkFavorite->ID);

			}else {		

				$FavoriteData['ProfileID'] = $profile_id;

				$FavoriteData['UserID'] = $UserId;

				$FavoriteData['NetworkType'] = 0;

				$FavoriteData['isFavorite'] = BUSINESS_CARD_FAVORITE;

				$FavoriteData['UpdatedBy'] = $UserId;

				$FavoriteData['CreatedBy'] = $UserId;

				$this->UniversalModel->save(TABLE_BUSINESS_CARD_NETWORK,$FavoriteData);



			}

			echo '1';

		}else{

			

			$checkFavorite = $this->Card->checkFavorite_business($UserId,$profile_id);

			//print_r($checkFavorite);die;

			

			$FavoriteData = array();

			if($checkFavorite->ID){

				$FavoriteData['LeadID'] = $profile_id;

				$FavoriteData['UserID'] = $UserId;

				

				$FavoriteData['isFavorite'] = BUSINESS_CARD_FAVORITE;

				$FavoriteData['UpdatedBy'] = $UserId;				

				$FavoriteData['DeletedBy'] = NULL;

				$FavoriteData['DeletedAt'] = NULL;

				$this->UniversalModel->save(DBNAMELEAD.'.leads_network',$FavoriteData,"ID",$checkFavorite->ID);

			}else {		

				$FavoriteData['LeadID'] = $profile_id;

				$FavoriteData['UserID'] = $UserId;

				$FavoriteData['NetworkType'] = 0;

				$FavoriteData['isFavorite'] = BUSINESS_CARD_FAVORITE;

				$FavoriteData['UpdatedBy'] = $UserId;

				$FavoriteData['CreatedBy'] = $UserId;

				$this->UniversalModel->save(DBNAMELEAD.'.leads_network',$FavoriteData);



			}

			echo '1';

			

			

		}

		

		}

		

		else {

			echo '0';

		}

		

	}

	

	/**

	* Function Name - unfavorite()

	* Function Description  - add favorite

	*/

	public function unfavorite(){

		$UserId = $this->session->userdata('user_id');

		//$BusinessCardID = $this->input->post('business_card_id');

		$profile_id = $this->input->post('profile_id');

		$CardType=$_POST['cardtype']; 

		if(!empty($profile_id) && $profile_id != '' && $profile_id!="" ) {

			

			if($CardType=='user'){

			$checkFavorite = $this->Card->checkFavorite($UserId,$profile_id);		

			$FavoriteData = array();

			if($checkFavorite->ID){

				$FavoriteData['ProfileID'] = $profile_id;

				$FavoriteData['UserID'] = $UserId;

				$FavoriteData['isFavorite'] = BUSINESS_CARD_UNFAVORITE;

				$FavoriteData['UpdatedBy'] = $UserId;				

				$FavoriteData['DeletedBy'] = NULL;

				$FavoriteData['DeletedAt'] = NULL;

				$this->UniversalModel->save(TABLE_BUSINESS_CARD_NETWORK,$FavoriteData,"ID",$checkFavorite->ID);

			}

			echo '1';

		} else {

			

		$checkFavorite = $this->Card->checkFavorite_business($UserId,$profile_id);		

			$FavoriteData = array();

			if($checkFavorite->ID){

				$FavoriteData['LeadID'] = $profile_id;

				$FavoriteData['UserID'] = $UserId;

				$FavoriteData['isFavorite'] = BUSINESS_CARD_UNFAVORITE;

				$FavoriteData['UpdatedBy'] = $UserId;				

				$FavoriteData['DeletedBy'] = NULL;

				$FavoriteData['DeletedAt'] = NULL;

				$this->UniversalModel->save(DBNAMELEAD.'.leads_network',$FavoriteData,"ID",$checkFavorite->ID);

			}

			echo '1';	

			

		}

		

		}

		

		

		else {

			echo '0';

		}

		

	}

	/**

	* Function Name - addBusinessCardLine()

	* Function Description  - Add Business Card Line

	*/

	function addBusinessCardLine($business_card_id = ''){

		$UserId = $this->session->userdata('user_id');

					if($this->input->post('custom-line-one')) {

							$business_card_customLine = array(	

									'BusinessCardID'=>$business_card_id, 

									'Note '=>$this->input->post('custom-line-one'),

									'LineOrder'=>'1',

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);

							$customlineOne =  $this->UniversalModel->save(TABLE_BUSINESS_CARD_LINE,$business_card_customLine);



					}

						// Custom Line 2 

						if($this->input->post('custom-line-two')) {

							$business_card_customLine_two = array(	

									'BusinessCardID'=>$business_card_id,

									'Note '=>$this->input->post('custom-line-two'),

									'LineOrder'=>'2',

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);	

							$customlineTwo =  $this->UniversalModel->save(TABLE_BUSINESS_CARD_LINE,$business_card_customLine_two);



						}

						// Custom Line 3 

						if($this->input->post('custom-line-three')) {

							$business_card_customLine_three = array(

									'BusinessCardID'=>$business_card_id, 

									'Note '=>$this->input->post('custom-line-three'),

									'LineOrder'=>'3',

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);

							$customlineThree =  $this->UniversalModel->save(TABLE_BUSINESS_CARD_LINE,$business_card_customLine_three);

						}

	}

	/**

	* Function Name - save_key_permission()

	* Function Description  - Save Key Permission

	*/

	

	public function save_key_permission(){

	

		

		if(check_privileges('business-cards-page')==false){

			redirect("dashboard/nopermisson");

		}

	

		$this->load->model('SubscriptionModel','SubscriptionModel');

		

		 $user_id = $this->session->userdata('user_id');

		//$CompanyID = $this->session->userdata('CompanyID'); 

		 $CompanyID = $this->input->post('company_id');

		//pr($_POST); die();

	

		// getting the valid subscription for company owner

		$companyOwnerArr = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$CompanyID));

		$companyOwner = $companyOwnerArr->Owner;

		$currentsubscription = $this->SubscriptionModel->CurrentMonthSubscription($companyOwner);

		

		//pr($currentsubscription); die('asdsf');



		//Checking the validation 

		if(isset($currentsubscription[0]["SubscriptionID"]) && $currentsubscription[0]["SubscriptionID"]!='' ){

		

				 $keyid = $this->getUserPlanKeyID($companyOwner);

                //$keyid = 4;

              



				$subspack = $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PACKAGE,array('SubscriptionID'=>$currentsubscription[0]["SubscriptionID"],'SubscriptionPlanID'=>$keyid));

				

				$subscriptionPackage = array();

				$subscriptionPackage['SubscriptionID'] = $currentsubscription[0]["SubscriptionID"];

				$subscriptionPackage['SubscriptionPlanID'] = $keyid;

				

				//pr($subspack); die('asdsf');



					if(!empty($subspack)){

						$subscriptionPackage['Quantity'] = ($subspack->Quantity+1);

						$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage,'ID',$subspack->ID);

					}else{



						//pr($subscriptionPackage); die('asdsf');

						$subscriptionPackage['Quantity'] = 1;

						$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);

					}



				$this->updateSubscriptionAmount('key','add');

				

				//pr($this->session->userdata);die;

				

				$CompanyID = $this->session->userdata('CompanyID'); 

				//$CompanyID = $this->input->post('company_id');		

				$getCompanyUserInfo = $this->UniversalModel->getRecord(TABLE_COMPANY_USER,array('UserID'=>$user_id,'CompanyID'=>$CompanyID,'DeletedBy'=>NULL));

				$companyuserID = $getCompanyUserInfo->ID;

				//echo $this->db->last_query();

				//pr($getCompanyUserInfo);die;

				

					if($this->input->post('to_user_id')!="")  {



							$CompanyDetail = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$CompanyID));

							$PersonDetail = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$this->input->post('to_user_id')));

							$UserDetail = $this->UniversalModel->getRecord(TABLE_USER,array('ID'=>$this->input->post('to_user_id')));

							

							//pr($PersonDetail);



							$PaymentSettingsID = $CompanyDetail->PaymentSettingsID;

							

							

							$entitydata = array(	

										'CreatedAt'=>date($this->config->item('sitedatedbtimerev')),

										'CreatedBy'=>$user_id,

										'UpdatedAt'=>date($this->config->item('sitedatedbtimerev')),

										'UpdatedBy'=>'0'

										);



							$entity = $this->UniversalModel->save(TABLE_ENTITY,$entitydata);

							

							$person_data = array();

							$person_data['CompanyID'] = $CompanyID;

							$person_data['PaymentSettingsID'] = NULL;//$PaymentSettingsID;

							$person_data['FirstName'] = $PersonDetail->FirstName;

							$person_data['LastName'] = $PersonDetail->LastName;				

							$person_data['EmailAddress'] = $UserDetail->UserEmail;				

							//$person_data['DateOfHire'] = $parent_user_key;				

							//$person_data['Note'] = $parent_user_key;				

							//$person_data['IsInstaller'] = $parent_user_key;				

							//$person_data['DriverLicenseNumber'] = $parent_user_key;				

							//$person_data['SocialSecurityNumber'] = $parent_user_key;				

							$person_data['EntityID'] = $entity;				

							$person_data['CreatedAt'] = date($this->config->item('sitedatedbrev'));				

							$person_data['CreatedBy'] = $user_id;				

							$person_data['UpdatedAt'] = date($this->config->item('sitedatedbtimerev'));				

							$person_data['UpdatedBy'] = 0;				

						

						$PersonID = $this->UniversalModel->save(TABLE_PERSON,$person_data);

					

				}	

				

				

				

				$companyKeyData = array();

				$companyKeyData['IssuedBy'] = $companyuserID;

				$companyKeyData['KeyOwner'] = $user_id;

				$companyKeyData['CompanyID'] = $CompanyID;

				$companyKeyData['PersonID'] = $PersonID;

				$companyKeyData['CompanyPersonRole'] = $this->input->post('company_role');

				$companyKeyData['IssuedTo'] = $this->input->post('to_user_id');

				$companyKeyData['KeySecret'] = $this->generateRandomString(20);

				$companyKeyData['Status'] = KEY_STATUS_PENDING;

				$companyKeyData['CreatedBy'] = $user_id;

				//$companyKeyData['UpdatedBy'] = $user_id;		

				

				$companyKeyData['Status'] = KEY_STATUS_APPROVE;

				//$this->UniversalModel->save(TABLE_COMPANY_KEY,$companyKeyData,'ID',$companyKeyID);

				$companyKeyID = $this->UniversalModel->save(TABLE_COMPANY_KEY,$companyKeyData);

				

				//echo $companyKeyID; die();

				

				$this->autoKeepCard($companyKeyData['IssuedTo']);

				$this->autoSendHandshake($companyKeyData['IssuedTo']);		



				

				if(isset($_POST['Parent_User_Permission']) && is_array($_POST['Parent_User_Permission']) && $companyKeyID!="")  {

						foreach($_POST['Parent_User_Permission'] as $parent_user_key=>$parentUservalue){

						

							if($parentUservalue=='yes'){		

								$key_permission_data = array();

								$key_permission_data['CreatedBy'] = $user_id;

								$key_permission_data['KeyID'] = $companyKeyID;

								$key_permission_data['UpdatedBy'] = $user_id;

								$key_permission_data['Permission'] = $parent_user_key;				

								$this->UniversalModel->save(TABLE_KEY_PERMISSION,$key_permission_data);

							

							}

	

						}

				}

				if(isset($_POST['Permission']) && is_array($_POST['Permission']) && $companyKeyID!=""  ){

						foreach($_POST['Permission'] as $permission_key=>$permission_value){

							if($permission_value=='yes'){		

								$key_permission_data = array();

								$key_permission_data['CreatedBy'] = $user_id;

								$key_permission_data['KeyID'] = $companyKeyID;

								$key_permission_data['UpdatedBy'] = $user_id;

								$key_permission_data['Permission'] = $permission_key;				

								$this->UniversalModel->save(TABLE_KEY_PERMISSION,$key_permission_data);

							

							}

							

						}



				}

		

		

		

		}else{

				$this->session->set_flashdata('message','You have not valid subscription.');

				redirect('cards', 'refresh');



		

		}

		

		echo 1;

	}

	

	

	

	

	

	/**

	* Function Name - save_change_key_permission()

	* Function Description  - Save Key Permission

	*/

	public function save_change_key_permission(){

		

		$this->load->model('PermissionModel','PermissionModel');

		$user_id = $this->session->userdata('user_id');

		//$CompanyID = $this->session->userdata('CompanyID');

		$CompanyfID = $this->input->post('CompanyKeyID');

	    $CompanyKeyID =  $this->input->post('CompanyKeyID'); 

	    $CompanyID = $this->input->post('company_id');  

			

		$companyKeyData = array();		

		$companyKeyData['CompanyID'] = $this->input->post('company_id');

	    $companyKeyData['CompanyPersonRole'] = $this->input->post('company_role');					

		$CompanyKeyInfo = $this->PermissionModel->checkCompanyKeyByID($CompanyKeyID);



		if($CompanyKeyInfo['CompanyID']!=$CompanyID){	

			if($CompanyKeyInfo['CompanyID']!="" && $CompanyKeyInfo['IssuedTo']!="") {

				$this->PermissionModel->deleteCompanyUser($CompanyKeyInfo['IssuedTo'],$CompanyKeyInfo['CompanyID']);

				

			}

		}

		if($CompanyKeyID!="") {

			$companyKeyData['Status'] = KEY_STATUS_APPROVE;

			$this->UniversalModel->save(TABLE_COMPANY_KEY,$companyKeyData,'ID',$CompanyKeyID);		

			///$this->keyapprove($CompanyKeyID);

		}	

		

		

		//pr($_POST['Parent_User_Permission']); die;

			//pr($_POST['Parent_User_Permission']);

		if(isset($_POST['Parent_User_Permission']) && is_array($_POST['Parent_User_Permission'])  ){

				foreach($_POST['Parent_User_Permission'] as $parent_user_key=>$parentUservalue){	 				

					$this->save_permission($parent_user_key,$parentUservalue,$user_id,$CompanyfID);					

				}



        }



		if(isset($_POST['Permission']) && is_array($_POST['Permission'])  ){

				foreach($_POST['Permission'] as $permission_key=>$permission_value){				

					$this->save_permission($permission_key,$permission_value,$user_id,$CompanyfID);				

				}

        }

		echo 1;

	}

	

	/**

	* Function Name - generateRandomString()

	* Function Description  - Random Key Generation

	*/

	function generateRandomString($length = 10) {

    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';

    $charactersLength = strlen($characters);

    $randomString = '';

    for ($i = 0; $i < $length; $i++) {

        $randomString .= $characters[rand(0, $charactersLength - 1)];

    }

		return $randomString;

	}

	

	public function save_permission($permission_key,$permission_value,$user_id,$companyKeyID){

		

		$user_id = $this->session->userdata('user_id');

		$CompanyID = $this->session->userdata('CompanyID');

		$this->load->model('PermissionModel','PermissionModel');

		

		

		if($permission_value=='yes'){

						$permissin_role = $this->PermissionModel->key_permisssion_detail($companyKeyID, $permission_key);

						

						

										if(isset($permissin_role['ID']) && $permissin_role['ID']!=""){

											$update_key_permission_data = array();

											$update_key_permission_data['DeletedBy'] = NULL;

											$update_key_permission_data['DeletedAt'] = NULL;

											$update_key_permission_data['Access'] = 1;

											$this->UniversalModel->save(TABLE_KEY_PERMISSION,$update_key_permission_data,'ID',$permissin_role['ID']);

										}else {

											$insert_key_permission_data = array();

											

											$insert_key_permission_data['CreatedBy'] = $user_id;

											$insert_key_permission_data['UpdatedBy'] = $user_id;

											$insert_key_permission_data['Permission'] = $permission_key;

											$insert_key_permission_data['KeyID'] = $companyKeyID;

											$this->UniversalModel->save(TABLE_KEY_PERMISSION,$insert_key_permission_data);

										} 						

						

					}elseif($permission_value=='no' || $permission_value=='') {

						

										$permissin_role = $this->PermissionModel->key_permisssion_detail($companyKeyID, $permission_key);

										if(isset($permissin_role['ID']) && $permissin_role['ID']!=""){

											$update_key_permission_data = array();

											//$update_key_permission_data['DeletedBy'] = $user_id;

											//$update_key_permission_data['DeletedAt'] = date("m-d-Y");

											$update_key_permission_data['Access'] = 0;

											$this->UniversalModel->save(TABLE_KEY_PERMISSION,$update_key_permission_data,'ID',$permissin_role['ID']);

										} 						

					}

		

		

	}

	/**

	* Function Name - givekeypermission()

	* Function Description  - Give key Persmission

	*/



	public function givekeypermission(){

	

		if(check_privileges('business-cards-page')==false){

			redirect("dashboard/nopermisson");

		}

		

		$companyList = $this->UserModel->getCompanies();

		$CompanyRoleList = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

		$this->data['companyList'] = $companyList;

		$this->data['CompanyRoleList'] = $CompanyRoleList;

		//pr($_POST);

		$UserId = $this->session->userdata('user_id');

		$this->data['user_id'] =$UserId;

		$this->load->model('PermissionModel','PermissionModel');

		$this->load->model('UserModel','UserModel');

		$permisssion = $this->PermissionModel->getPermission();

		$companyID = $this->session->userdata('CompanyID');

		$to_user_id = $this->input->post('to_user_id');

		$companyUserID = $this->PermissionModel->get_company_user_id($to_user_id);

		$userInfo = $this->UserModel->getUserInformationByUserID($to_user_id);

		$CompanyRoleID = $companyUserID['CompanyRoleID'];

		$UserRoleID = $userInfo[0]['UserRoleID'];

		$this->data['user_id'] = $user_id;

		$this->data['userInfo'] = $userInfo[0];

		$this->data['CompanyRoleID'] = $CompanyRoleID;

		$this->data['UserRoleID'] = $UserRoleID;

			$privileges_array = array();

				$checkdup = '';

				foreach($permisssion as $key => $value){

					if($value['Permission_Category_ID'] != $checkdup){

						$privileges_array[$value['Permission_Category_Name']] = array();

					}

						$privileges_array[$value['Permission_Category_Name']][] = array(

							'Name' => $value['Name'],

							'Label' => $value['Label'],

							'Description' => $value['Description'],

							'PermissionCategoryID' => $value['PermissionCategoryID'],

						);

					$checkdup = $value['Permission_Category_ID'];

				}

				

		$this->data['privileges'] = $privileges_array;

		$this->data['to_user_id'] = $to_user_id;



		



		$this->load->viewblank('cards/give-key-permission',$this->data);

	}

	/**

	* Function Name - change_key_permission()

	* Function Description  - Change key Persmission

	*/

	public function change_key_permission(){

		

		$this->load->model('PermissionModel','PermissionModel');

		$this->load->model('UserModel','UserModel');

		$companyList = $this->UserModel->getCompanies();

		$CompanyRoleList = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

		$this->data['companyList'] = $companyList;

		$this->data['CompanyRoleList'] = $CompanyRoleList;

		

		$UserId = $this->session->userdata('user_id');

		

		if($this->input->get('action')=='change_key'){

			$to_user_id = $this->input->get('to_user_id');

			$CompanyKeyID = $this->input->get('CompanyKeyID');

		

		}else{

			$to_user_id = $this->input->post('to_user_id');

			$CompanyKeyID = $this->input->post('CompanyKeyID');

		

		}

		

		$CompanyKeyInfo = $this->PermissionModel->checkCompanyKeyByID($CompanyKeyID);

		$profileUserInfo = $this->UserModel->getProfileInfoByUserID($CompanyKeyInfo['IssuedTo']);

		

		$CompanyId = $this->session->userdata('CompanyID');

		if(($CompanyKeyInfo["CompanyID"]<1 || $CompanyKeyInfo["CompanyID"]!=$CompanyId) && !$this->input->is_ajax_request()){



			$this->session->set_flashdata('message','Not authorized for change this key privileges.');

			redirect("people-management");

	

		}



		$permisssion = $this->PermissionModel->getPermission();

		$privileges_array = array();

				$checkdup = '';

				foreach($permisssion as $key => $value){

					if($value['Permission_Category_ID'] != $checkdup){

						$privileges_array[$value['Permission_Category_Name']] = array();

					}

						$privileges_array[$value['Permission_Category_Name']][] = array(

							'Name' => $value['Name'],

							'Label' => $value['Label'],

							'Description' => $value['Description'],

							'PermissionCategoryID' => $value['PermissionCategoryID'],

						);

					$checkdup = $value['Permission_Category_ID'];

				}

		$this->data['privileges'] = $privileges_array;

		$this->data['CompanyKeyInfo'] = $CompanyKeyInfo;

		$this->data['profileUserInfo'] = $profileUserInfo;

		$this->data['CompanyKeyID'] = $CompanyKeyID;

		

		

		if($this->input->get('action')=='change_key'){

			$this->load->view('cards/change-key-permission_page',$this->data);

		}else{

			$this->load->viewblank('cards/change-key-permission',$this->data);

		}

		

		

		

		

		

	}

	

	/**

	* Function Name - delete_company_key()

	* Function Description  -   Delete Company Key

	*/

	function delete_company_key(){

	

		$this->load->model('PermissionModel','PermissionModel');

		

		$this->load->model('SubscriptionModel','SubscriptionModel');

		$user_id = $this->session->userdata('user_id');

		

		

		$currentsubscription = $this->SubscriptionModel->CurrentMonthSubscription($user_id);

		if(isset($currentsubscription[0]["SubscriptionID"]) && $currentsubscription[0]["SubscriptionID"]!='' ){

		

		$keyid = $this->getUserPlanKeyID();

		

		$subspack = $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PACKAGE,array('SubscriptionID'=>$currentsubscription[0]["SubscriptionID"],'SubscriptionPlanID'=>$keyid));

		

		$subscriptionPackage = array();

		$subscriptionPackage['SubscriptionID'] = $currentsubscription[0]["SubscriptionID"];

		$subscriptionPackage['SubscriptionPlanID'] = $keyid;

		

		if(!empty($subspack)){

		$subscriptionPackage['Quantity'] = ($subspack->Quantity-1);

		$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage,'ID',$subspack->ID);

		}

		$this->updateSubscriptionAmount('key','delete');

		

		

		$keyID = $this->input->post('company_key_id');

		$getCompanyKeyInformation = $this->Activity->getKeyDetailById($keyID);

		$issueCompany = $getCompanyKeyInformation['CompanyID'];

		$IssuedTo = $getCompanyKeyInformation['IssuedTo'];

		

		

		if($keyID!=""){

			$delete_permission = $this->PermissionModel->deletekeyPermission($keyID);

			$delete_company_key = $this->PermissionModel->deleteCompanyKey($keyID);

			$delete_company_user = $this->PermissionModel->deleteCompanyUser($IssuedTo,$issueCompany);

			echo '1';

		}else {

			echo '0';

		}

		

		

		}

		

	}

	/**

	* Function Name - change_key_permission()

	* Function Description  - Change key Persmission

	*/

	public function role_permission(){

		$this->load->model('PermissionModel','PermissionModel');

		$this->load->model('UserModel','UserModel');

		$permisssion = $this->PermissionModel->getPermission();

		$privileges_array = array();

				$checkdup = '';

				foreach($permisssion as $key => $value){

					if($value['Permission_Category_ID'] != $checkdup){

						$privileges_array[$value['Permission_Category_Name']] = array();

					}

						$privileges_array[$value['Permission_Category_Name']][] = array(

							'Name' => $value['Name'],

							'Label' => $value['Label'],

							'Description' => $value['Description'],

							'PermissionCategoryID' => $value['PermissionCategoryID'],

						);

					$checkdup = $value['Permission_Category_ID'];

				}

		

if($this->input->post('companykeyID')!=''){

$Issuedrec = $this->UniversalModel->getRecord(TABLE_COMPANY_KEY,array('ID'=>$this->input->post('companykeyID')));

$this->data['CurrentRole'] = $Issuedrec->CompanyPersonRole;

}		

		

		

		$this->data['privileges'] = $privileges_array;

		$this->data['CompanyRoleID'] = $this->input->post('role_id');

		$this->data['companykeyID']=$this->input->post('companykeyID');

		$this->load->viewblank('cards/role_permission',$this->data);

		

	}	

	

	

	/**

	* Function Name - keyapprove()

	* Function Description  -   change key status

	*/

	public function keyapprove($company_key_id){		

			$user_id = $this->session->userdata('user_id');

			$KeyData = array();

			$getCompanyKeyInformation = $this->Activity->getKeyDetailById($company_key_id);

			//pr($getCompanyKeyInformation);

			$result= $this->Activity->checkCompanyUser($getCompanyKeyInformation['IssuedTo'],$getCompanyKeyInformation['CompanyID']);

			//echo $this->db->last_query();die;

			//pr($result);die;

			if($result=='0'){					

					// Save Person Data

				$dateofhire = date($this->config->item('sitedatedbtimerev'));

				$entityData = array(	

						'CreatedBy'=>$user_id,

						'UpdatedBy'=>$user_id

						);

				$entity = $this->UniversalModel->save(TABLE_ENTITY,$entityData);

					$PersonData['FirstName'] =   $getCompanyKeyInformation['FirstName'];

					$PersonData['LastName'] =   $getCompanyKeyInformation['LastName'];

					$PersonData['EmailAddress'] =   $getCompanyKeyInformation['UserEmail'];$PersonData['DateOfHire'] =   $dateofhire;

					$PersonData['EntityID'] =   $entity;

					$PersonData['CompanyID']= $getCompanyKeyInformation['CompanyID'];

					$PersonData['UpdatedBy']= $user_id; 

					$PersonData['CreatedBy']= $user_id;					

					$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);

					// Save Company User					

					/* $companyUserData['UserID'] =   $getCompanyKeyInformation['IssuedTo'];

					$companyUserData['CompanyID']= $getCompanyKeyInformation['CompanyID'];; 

					$companyUserData['PersonID']= $PersonID; 

					$companyUserData['UpdatedBy']= $user_id; 

					$companyUserData['CreatedBy']= $user_id;					

					$this->UniversalModel->save(TABLE_COMPANY_USER,$companyUserData); */	

					

			

			}

			

	}

	

	/**

	* Function Name - autoKeepCard()

	* Function Description  -   Keep Card

	*/

	public function autoKeepCard($toUserID = ''){		

		if($toUserID!="" && $toUserID!="0" && $toUserID!=NULL){

			$userInfo = $this->UserModel->getProfileInfoByUserID($toUserID);

			$UserId = $this->session->userdata('user_id');			

			$card_profile_id = $userInfo['ID']; 

			

			if(!empty($card_profile_id) && $card_profile_id != '' && $card_profile_id!="" ) {

				$checkBusinessCard = $this->UniversalModel->getRecord(TABLE_BUSINESS_CARD_NETWORK,array('ProfileID'=>$card_profile_id,'UserID'=>$UserId));

				$cardData = array();

				if($checkBusinessCard->ID){						//pr($checkBusinessCard);

					$cardData['DeletedBy'] = NULL;

					$cardData['DeletedAt'] = NULL;

					$this->UniversalModel->save(TABLE_BUSINESS_CARD_NETWORK,$cardData,"ID",$checkBusinessCard->ID);

					

				}else {	

				//	$cardData['BusinessCardID'] = $business_card_id;

					$cardData['ProfileID'] = $card_profile_id;

					$cardData['UserID'] = $UserId;

					$cardData['NetworkType'] = 1;	

					$cardData['isFavorite'] = 0;

					$cardData['CreatedBy'] = $UserId;

					$cardData['UpdatedBy'] = $UserId;

					$this->UniversalModel->save(TABLE_BUSINESS_CARD_NETWORK,$cardData);

				}

			

			}

		}

	}

	

	/**

	* Function Name - autoSendHandshake()

	* Function Description  -   auto Send Handshake 

	*/

	public function autoSendHandshake($ToUserId = ''){



		$FromUserId = $this->session->userdata('user_id');		

		$UserId = $this->session->userdata('user_id');

		if(!empty($ToUserId) && $ToUserId != '' && $FromUserId!="" ) {

			$checkFriend = $this->Card->checkFriend($ToUserId,$FromUserId);		

			$FriendData = array();

			if($checkFriend->ID){

				$FriendData['FromUserId'] = $FromUserId;

				$FriendData['ToUserId'] = $ToUserId;

				$FriendData['UpdatedBy'] = $UserId;

				$FriendData['Status'] = FRIENDSHIP_PENDING;

				$FriendData['DeletedBy'] = NULL;

				$FriendData['DeletedAt'] = NULL;

				$this->UniversalModel->save(TABLE_FRIENDS,$FriendData,"ID",$checkFriend->ID);

			}else {		

				$FriendData['FromUserId'] = $FromUserId;

				$FriendData['ToUserId'] = $ToUserId;

				$FriendData['UpdatedBy'] = $UserId;

				$FriendData['CreatedBy'] = $UserId;

				$this->UniversalModel->save(TABLE_FRIENDS,$FriendData);



			}

			echo '1';

		}else {

			echo '0';

		}

	

	}

	

	

	/***************************

	 * Function Name: getUserBusinessCard()

	 * Function Description: To get details of user's business card

	 ***************************/

	 

	 function getUserBusinessCard()

	 {

		

		      $profileid=$this->input->post('profileid');

		      $query='SELECT profile.*,user_image.Filepath as filename FROM profile INNER JOIN user_image on user_image.ID=profile.ProfileImage WHERE profile.ID="'.$profileid.'"';		

		      $userdata=$this->UserModel->getUserid($query);			      	

		     

		      

		      //get card details

		      		      

		        $cardRecord = $this->UserModel->ProfileBusinessCard($userdata[0]['ID']);

		      		

				$cardAddress = '';

				if($cardRecord['City']!=""){

					$cardAddress.=$cardRecord['City'].",";

				}

				if($cardRecord['State']!=""){

					$cardAddress.=$cardRecord['State'].",";

				}

			   $cardAddress = rtrim($cardAddress,",");

			   

			  // getuserprofilecategories

			  

			    $profileCategoriesData = $this->UserModel->getProfileCategories();	

				$profileCategories = array();

				foreach($profileCategoriesData as $cat){

					if($cat['Parent'] && array_key_exists($cat['Parent'], $profileCategories)){

						$profileCategories[$cat['Parent']]['ChildCategories'][] = $cat;

					}

					else{

						$profileCategories[$cat['ID']] = $cat;

					}

				}

			   

			  $this->data['userdatalist']=$userdata; 

			  $this->data['cardRecord'] = $cardRecord; 

		      $this->data['cardAddress'] = $cardAddress;

		      $this->data['profileid']=$this->input->post('profileid');

		      $this->data['profileCategories'] = $profileCategories;  		      

		      $this->data['user_profile_categories']=explode(',',$userdata[0]['ProfileCategories']);  

	          $this->load->viewblank('cards/user-business-card',$this->data);

		 

     }

	

	

	

}

/* End of file cards.php */

/* Location: ./application/controllers/cards.php */

