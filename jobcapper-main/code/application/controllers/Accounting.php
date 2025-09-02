<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');class Accounting extends MY_Controller {
		var $data = array();
        var $error = array();
        var $template = array();
        var $middle = '';
        var $left = ''; 
        var $right = '';
        public function __construct() {
            parent::__construct();
			parent::gettheme();
			parent::validateUserLogin();			$this->load->helper('general');
        }
	/**
	* Function Name - index()
	* Function Description  -   Get Payment Setting Details	*/		
	public function index(){
			$this->data['title'] = 'Administration > Accounting Defaults';			$UserId = $this->session->userdata('user_id');
			if($_POST) {
				$this->form_validation->set_rules("CommissionOnProfit", "Commission On Profit", "trim|required");				$this->form_validation->set_rules("CommissionOnGross", "Commission On Gross", "trim|required");
				$this->form_validation->set_rules("ManagementFee", "Management Fee", "trim|required");
				$this->form_validation->set_rules("OverheadCosts", "Overhead Costs", "trim|required");
				$this->form_validation->set_rules("DrawOnClientPayments", "Draw On ClientPayments", "trim|required");				$this->form_validation->set_rules("DrawOnContractAmount", "Draw On ContractAmount", "trim|required");				if($this->form_validation->run() == FALSE){ }else {
						$PaymentSettingId = $this->input->post('PaymentSettingId');
						$PaymentSettingData['CommissionOnProfit']=   str_replace("%",'',trim($this->input->post('CommissionOnProfit'))); 						$PaymentSettingData['CommissionOnGross']=  str_replace("%",'',trim($this->input->post('CommissionOnGross')));
						$PaymentSettingData['ManagementFee']=  str_replace("%",'',trim($this->input->post('ManagementFee')));
						$PaymentSettingData['OverheadCosts']=  str_replace("%",'',trim($this->input->post('OverheadCosts')));
						$PaymentSettingData['DrawOnClientPayments']=  str_replace("%",'',trim($this->input->post('DrawOnClientPayments'))); 
						$PaymentSettingData['DrawOnContractAmount']=  str_replace("%",'',trim($this->input->post('DrawOnContractAmount'))); 
						$PaymentSettingData['UpdatedBy']= $UserId;
						$this->UniversalModel->save('paymentsettings',$PaymentSettingData,"ID",$PaymentSettingId);
						$this->session->set_flashdata("success_msg", "Accounting setting updated successfully!");						redirect("accounting-defaults",'refresh');
			}		}
			$CustomerData = $this->UniversalModel->getRecord('customer',array('ID' => $UserId));	
			$PaymentSettingsID = $CustomerData->PaymentSettingsID;
			$PaymentSettingData = $this->UniversalModel->getRecord('paymentsettings',array('ID' => $PaymentSettingsID));
			$this->data['PaymentSettingData'] =  $PaymentSettingData;		$this->load->view('accounting/index',$this->data);
	}}/* End of file accounting.php */
/* Location: ./application/controllers/accounting.php */