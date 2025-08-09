<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Jcmail extends MY_Controller {
			var $data = array();
			var $error = array();
			var $template = array();
			var $middle = '';
			var $left = '';
			var $right = '';
			public function __construct() {
				parent::__construct();
				$this->load->helper('general');

			}		
	
	
		public function index(){
						$config = smtp_mail_config();
						$this->load->library('email');
						$this->email->set_newline("\r\n");
						$this->email->initialize($config);
						$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
						$this->email->to($this->input->post('useremail')); 
						$this->email->cc('dspran55@gmail.com'); 
						$this->email->subject('Verify your email');
						$this->email->message($email_text);	
						$this->email->send();
		
		}
}

/* End of file Jcmail.php */
/* Location: ./application/controllers/Jcmail.php */