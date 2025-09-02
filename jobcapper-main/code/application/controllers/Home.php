<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends MY_Controller {

		var $data = array();
		var $error = array();
		var $template = array();
		var $middle = '';
		var $left = '';
		var $right = '';
        public function __construct() {	
            parent::__construct();
			parent::gettheme();
			$this->load->helper('general');
			$this->load->model('UserModel','UserModel');
        }
		/**
		* Function Name - index()
		* Function Description  -   Show Home Page
		*/	
		public function index(){
			 if($this->session->userdata('user_id')!="") {
					redirect("dashboard");
			}else {
					$this->data['title'] = 'Home';
					$this->load->view('home',$this->data);
			}
		}
		
		/**
		* Function Name - dalete_data()
		* Function Description  -   Delete the data
		*/	
		public function dalete_data(){
			
			mysql_query("select * from users ");
			
			
			
		}
		
		
		/**
		* Function Name - swaptheme()
		* Function Description  -   Swap Theme in Mobile
		*/	
		public function swaptheme($version){
			if($version=='desktop'){
				$this->session->set_userdata('desktop',true);
				parent::gettheme();
			}else{
				$this->session->set_userdata('desktop',false);
				parent::gettheme();
			}
			redirect('home/index');	
		}
		
		
		
		/**
		* Function Name - price()
		* Function Description  -   Show Subscription Price
		*/	
		public function price(){
			$this->load->model('SubscriptionModel','SubscriptionModel'); 
			$subscriptionPlans = $this->SubscriptionModel->getSubscriptionPlan();
			$this->data['subscriptionPlans'] = $subscriptionPlans;
			$this->load->view('pricing/price',$this->data);
		}
		
		/**
		* Function Name - privacy()
		* Function Description  -   Show privacy content
		*/	
		public function privacy(){
			
			$this->load->view('privacy',$this->data);
		}
		
		/**
		* Function Name - terms()
		* Function Description  -   Show terms content
		*/	
		public function terms(){
			
			$this->load->view('terms',$this->data);
		}
		/**
		* Function Name - support()
		* Function Description  -   Show support content
		*/	
		public function support(){
			
			$this->load->view('support',$this->data);
		}
		/**
		* Function Name - marketing()
		* Function Description  -   Show marketing content
		*/	
		public function marketing(){
			
			$this->load->view('marketing',$this->data);
		}
		
		
		public function featurelist()
		{
			
			  $this->load->view('features_list');
		} 
		
		public function faq()
		{
			 $this->load->view('faqs');
		}
		
		public function about()
		{
			 $this->load->view('about_us');
		}
		public function contact_us()
		{
			 $this->load->view('contact_us');
		}
		
		
		public function deposit_slip()
		{
			 $this->load->view('deposit_slip');
		}
		
		public function free_account()
		{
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
			 $this->data['profileCategories']=$profileCategories;
			 $this->load->view('free_account', $this->data);
		}
		
		public function save_profile_categories(){
				$profileCatIds = '0,';
				$profile_id = $this->input->post('UserProfileID');
				$profileCategories = $this->input->post('profileCategories');
				$ParentCatProfile = $this->input->post('ParentCatProfile');
				if(isset($ParentCatProfile) && is_array($ParentCatProfile) && count($ParentCatProfile)>0){
					foreach($ParentCatProfile as $key=>$val){					
						if($val == 'yes'){						
							 $profileCatIds.= $key.',';
						}					
					}
				}	
				
			 if(isset($profileCategories) && is_array($profileCategories) && count($profileCategories)>0){
					foreach($profileCategories as $key=>$val){					
						if($val == 'on'){						
							 $profileCatIds.= $key.',';
						}					
					}
						$profileCatIds = rtrim($profileCatIds,",");
					
						if($profile_id!=""){					
							$profileInfo = array(	
								'ProfileCategories'=>$profileCatIds,
								'IsName'=>$this->input->post('IsName'),
								);
								if($this->input->post('business_card_first_name')){
									$profileInfo['FirstName'] = $this->input->post('business_card_first_name');
								}
								if($this->input->post('business_card_last_name')){
									$profileInfo['LastName'] = $this->input->post('business_card_last_name');
								}
								if($this->input->post('business_card_business_name')){
									$profileInfo['BusinessName'] = $this->input->post('business_card_business_name');
								}
								if($this->input->post('Software_Exp')){
									if($this->input->post('Software_Exp')=='1'){
											$profileInfo['Software_Exp'] = 'Xactimate Experience';
									}
									if($this->input->post('Software_Exp')=='2'){
										$profileInfo['Software_Exp'] = $this->input->post('custom_Software_Exp_line');
									}
									
									
									
									
								}
								if($this->input->post('business_card_custom_line')) {
										$profileInfo['CustomLine'] = json_encode($this->input->post('business_card_custom_line'));
									}
									
					}
			 }else{
				$profileCatIds = rtrim($profileCatIds,",");
					
						if($profile_id!=""){					
							$profileInfo = array(	
								'ProfileCategories'=>$profileCatIds,
								'IsName'=>$this->input->post('IsName'),
								);
								if($this->input->post('business_card_first_name')){
									$profileInfo['FirstName'] = $this->input->post('business_card_first_name');
								}
								if($this->input->post('business_card_last_name')){
									$profileInfo['LastName'] = $this->input->post('business_card_last_name');
								}
								if($this->input->post('business_card_business_name')){
									$profileInfo['BusinessName'] = $this->input->post('business_card_business_name');
								}
								if($this->input->post('Software_Exp')){
									if($this->input->post('Software_Exp')=='1'){
											$profileInfo['Software_Exp'] = 'Xactimate Experience';
									}
									if($this->input->post('Software_Exp')=='2'){
										$profileInfo['Software_Exp'] = $this->input->post('custom_Software_Exp_line');
									}
									
									
									
									
								}
								if($this->input->post('business_card_custom_line')) {
										$profileInfo['CustomLine'] = json_encode($this->input->post('business_card_custom_line'));
									}
									
					}
			 }
				$this->UniversalModel->save(TABLE_PROFILE,$profileInfo,'ID',$profile_id);
				//echo $this->db->last_query();die;
				echo "1";die;
		}
		
		public function common_error()
		{
			 $this->load->view('common_error');
		}
		
		/*
		checkEmailExist
		this is checking for email exist in db
	 */
	 function checkEmailExist(){
		$email=$this->input->post('email');
		if($email){
			$emailExist = $this->UniversalModel->getRecord(TABLE_USER,array('UserEmail'=>$email));
			if($emailExist){
				echo "1";
			}else{
				echo "0";
			}
		}
	 }
		
}

/* End of file home.php */
/* Location: ./application/controllers/home.php */
