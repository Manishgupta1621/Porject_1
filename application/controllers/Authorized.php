<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Authorized extends MY_Controller {
		var $data = array();
        var $error = array();
        var $template = array();
        var $middle = '';
        var $left = '';
        var $right = '';
        public function __construct() {
            parent::__construct();
			parent::gettheme();
			if($this->session->userdata('user_id')!=""){			
				parent::validateUserLogin();
			}		
			$this->load->model('SubscriptionModel','SubscriptionModel');
			$this->load->model('UserModel','UserModel');
			$this->load->helper('general');
			
        }

	/**
	* Function Name -  postBackData()
	* Function Description - Post back data
	*/
	function postBackData(){
		echo "Post Back URL";
			$fp = fopen('authorized_post_back_data.txt', 'a');
			fwrite($fp, print_r($_REQUEST, TRUE));
			fclose($fp);
			$fp = fopen('authorized_post_back_data.txt', 'a');
			fwrite($fp, print_r($_POST, TRUE));
			fclose($fp);
		
	
	}	
	
	
	
	
	
}
/* End of file Authorized.php */
/* Location: ./application/controllers/Authorized.php */