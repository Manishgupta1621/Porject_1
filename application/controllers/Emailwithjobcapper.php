<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Emailwithjobcapper extends MY_Controller {

		public function __construct() {

				parent::__construct();
				$this->load->helper('general');

			
		}




	public function index(){

    $config = $this->smtp_mail_jobcapper();
	$this->load->library('email', $config);
	$email = $_GET['email'];



		//ini_set('display_errors', 1);
		//ini_set('display_startup_errors', 1);
		//error_reporting(E_ALL);


 	
			$email_text='<table width="50%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
			<tr>
			<td style="font-family:Arial; font-size:13px; color: #787189">Hello <br><br>We need to make sure you are human. Please verify your email and get started using your JobCapper account. <br><br>
			<br><br><br/><br><br/><br><b>Thanks</b><br/><b>Job Capper Team</b><br/></td>

			</tr>
			</table>';

            echo '<p>'.$email.'...............JC SMTP</p>';			
				$this->email->set_newline("\r\n");
				$this->email->initialize($config);
				$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
				$this->email->to($email);
				$this->email->subject('Email Testing');
				$this->email->message($email_text);	
			   echo  $this->email->send();
				
			
			



	}//end index
  
  
       /*
     @smtp_mail_jobcapper
   */
  function smtp_mail_jobcapper() {
	    $output = array();
		$output['mailtype'] = 'html';
		$output['charset'] = 'iso-8859-1';
		$output['protocol'] =	'smtp';	
		$output['smtp_crypto'] ='tls';	
		$output['smtp_host'] =	'mail.jobcapper.com';
		$output['smtp_port'] =	'25';
		$output['smtp_user'] =	'supportjc@jobcapper.com';	
		$output['smtp_pass'] =	'support123$';
        $output['_smtp_auth'] =	true;
		return $output;
	}

}

/* End of file Users.php */

/* Location: ./application/controllers/Users.php */