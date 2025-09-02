<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Emailwithsengrid extends MY_Controller {

		public function __construct() {

				parent::__construct();
				$this->load->helper('general');

			
		}




	public function index(){

    $config = $this->smtp_mail_gmail();


	$this->load->library('email', $config);
    
			$email = $_GET['email'];

 
	    $email_text='<table width="50%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
					  <tr>
						<td style="font-family:Arial; font-size:13px; color: #787189"><br/><br/>'.'Hello,<br><br> Sendgrid Testing Email.<br><br>	
						<br/><br><br/><br><b>Thanks</b><br/><b>Job Capper Team</b><br/></td>
					  </tr>
					</table>';  

    echo '<p>'.$email.'...............sendgrid</p>';

			
				$this->email->set_newline("\r\n");
				$this->email->initialize($config);
				$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
				$this->email->to($email);
				$this->email->subject('Email testing');
				$this->email->message($email_text);	
				echo $this->email->send();
				
			
	

	}//end index
  
   /*
     @smtp_mail_sendGrid
   */
 function smtp_mail_gmail() {
	    $output = array();
		$output['mailtype'] = 'html';
		$output['charset'] = 'iso-8859-1';
		$output['protocol'] =	'smtp';	
		$output['smtp_crypto'] ='tls';	
		$output['smtp_host'] =	'smtp.sendgrid.net';
		$output['smtp_port'] =	'587';
		$output['smtp_user'] =	'apikey';	
		$output['smtp_pass'] =	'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';
        $output['_smtp_auth'] =	true;
		return $output;
	}
  
  
}

/* End of file Users.php */

/* Location: ./application/controllers/Users.php */