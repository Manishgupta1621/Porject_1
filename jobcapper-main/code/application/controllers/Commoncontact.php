<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class CommonContact extends MY_Controller {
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
			do_magic();
			
		}
	/**
	* Function Name - auto_complete_address()
	* Function Description  -   Auto Complete Address
	*/	
	public function auto_complete_address(){
		if($this->input->post('client_address1') || $this->input->post('client_address2') || $this->input->post('client_city') ){
			$searchData = array();
			$data = array();
			$searchData['AddressLine1'] = $this->input->post('client_address1');		
			$searchData['AddressLine2'] = $this->input->post('client_address2');		
			$searchData['City'] = $this->input->post('client_city');
			$addressRecords = $this->UniversalModel->SearchAddress($searchData,0,AUTO_COMPLETE_MAX);
			$i = 0;
			foreach($addressRecords as $record){
				$data[$i]['AddressLine1'] = htmlspecialchars_decode($record['AddressLine1']);
				$data[$i]['AddressLine2'] = htmlspecialchars_decode($record['AddressLine2']);
				$data[$i]['City'] = htmlspecialchars_decode($record['City']);
				$data[$i]['AddressID'] =  htmlspecialchars_decode($record['AddressID']);
				$i++;				
			}	
			echo json_encode($data);
		}
	}

	/**
	* Function Name - auto_complete_phone_number()
	* Function Description  -   Auto Complete Phone Number 
	*/	
	public function auto_complete_phone_number(){
		if($this->input->post('phonenumber') ){
			$searchData = array();
			$data = array();
			
			$phonenumber =  explode('-',$this->input->post('phonenumber'));
			$areacode = trim($phonenumber[0], '()');;
			
			$searchData['AreaCode'] = $areacode;
			$searchNumber='';
				if($phonenumber[1]!=''){
					$searchNumber = $phonenumber[1].'-';
				}
				if($phonenumber[2]!=''){
					$searchNumber .= $phonenumber[2];
				}
			$searchData['Number'] = $searchNumber;
			$phoneRecords = $this->UniversalModel->SearchPhoneNumber($searchData,0,AUTO_COMPLETE_MAX);
			$i = 0;
			foreach($phoneRecords as $record){
				$data[$i]['PhoneNumberID'] = htmlspecialchars_decode($record['PhoneNumberID']);
				$data[$i]['PhoneNumber'] = htmlspecialchars_decode($record['PhoneNumber']);
				$i++;				
			}	
			echo json_encode($data);
		}
	}
	

}
/* End of file commoncontact.php */
/* Location: ./application/controllers/commoncontact.php */
