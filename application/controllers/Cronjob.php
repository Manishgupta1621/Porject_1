<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Cronjob extends MY_Controller {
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
        }		
		/**
		 * Function Name - verifyuser()
		 * Function Description  -   Delete Users if they are not verified 
		 */		
		public function verifyuser(){
		
		
		}	

}
/* End of file cronjob.php */
/* Location: ./application/controllers/cronjob.php */