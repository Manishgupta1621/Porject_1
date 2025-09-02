<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Tools extends MY_Controller {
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
				$this->load->helper('general');
				if(check_privileges('access-admin-tools')==false){
					redirect("dashboard/nopermisson");
				}
			}
			
		/**
		* Function Name - index()
		* Function Description  -   Show Admin Tools
		*/		
			
		public function index(){
			$this->load->view('tools/index');
		}
		
		/**
		* Function Name - business_card()
		* Function Description  -   Create Business card which user have no business card.
		*/	
		public function business_card(){
		$this->load->model('UserModel','UserModel');
		$UserRecords =  $this->UserModel->getUsersScript('','','' ,'');	
		
		foreach($UserRecords as $record){
			$business_card = $this->UniversalModel->getRecord(TABLE_BUSINESS_CARDS,array('UserID'=>$record['ID']));
			
			if($business_card->ID == ''){
				
				$business_card_data = array();
				if($record['ProfileName']==''){
					$record['ProfileName'] = $record['Username'];
				}
				$business_card_data['NickName'] = $record['ProfileName'];
				$business_card_data['CompanyName'] = $record['CompanyName'];
				$business_card_data['UserID'] = $record['ID'];
				$business_card_data['CompanyLocationID'] = $record['CompanyLocationID'];
				$business_card_data['CreatedBy'] = 1;
				$business_card_data['UpdatedBy'] = 1;
				
				$business_card_id = $this->UniversalModel->save(TABLE_BUSINESS_CARDS,$business_card_data);
				//Phone Number
				if($record['AreaCode']!='' && $record['Number']!=''){
					
				
				$phone_data = array();
				$phone_data['CreatedBy'] = 1;
				$phone_data['UpdatedBy'] = 1;
				$phone_data['CountryCode'] = '01';
				$phone_data['AreaCode'] = $record['AreaCode'];
				$phone_data['PhoneType'] = 'Cell';
				$phone_data['Number'] = $record['Number'];
				$phone_id = $this->UniversalModel->save(TABLE_PHONE_NUMBER,$phone_data);
				// Business Card Phone
				$business_card_phone_data = array();
				$business_card_phone_data['CreatedBy'] = 1;
				$business_card_phone_data['UpdatedBy'] = 1;
				$business_card_phone_data['BusinessCardID'] = $business_card_id;
				$business_card_phone_data['PhoneNumberID'] = $phone_id;		
				 $this->UniversalModel->save(TABLE_BUSINESS_CARD_PHONE,$business_card_phone_data);
				}
				
				
				// Save Business Card Role
				$business_card_role_data = array();
					if($record['CompanyRoleID']!="") {
						$business_card_role_data['PersonRoleID'] = $record['CompanyRoleID'];
						$business_card_role_data['BusinessCardID'] =  $business_card_id;
						$business_card_role_data['CreatedBy'] = 1;	
						$business_card_role_data['UpdatedBy'] = 1;						
						$this->UniversalModel->save(TABLE_BUSINESS_CARDS_ROLE,$business_card_role_data);	
					}
				
				//  Save Business Card Line
				
				for($i=1;$i<=3;$i++){
					$business_card_line_data = array();
					
					$business_card_line_data['Note'] = "Advertisement,Advertisement,Advertisement";
					$business_card_line_data['BusinessCardID'] =  $business_card_id;	
					$business_card_line_data['LineOrder'] = $i;
					$business_card_line_data['CreatedBy'] = 1;	
					$business_card_line_data['UpdatedBy'] = 1;						
					$this->UniversalModel->save(TABLE_BUSINESS_CARD_LINE,$business_card_line_data);	
				}
				
			}
			
			
		}
		$this->session->set_flashdata("message", "Business card created successfully!");
		redirect("admin-tools");
		
		//echo "SucussFully Insert the data in business card table";
	}
			
}

/* End of file tools.php */
/* Location: ./application/controllers/tools.php */