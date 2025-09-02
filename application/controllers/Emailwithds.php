<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Emailwithds extends MY_Controller {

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
						<td style="font-family:Arial; font-size:13px; color: #787189"><br/><br/>'.'Hello,<br><br> DS Testing Email.<br><br>	
						<br/><br><br/><br><b>Thanks</b><br/><b>Job Capper Team</b><br/></td>
					  </tr>
					</table>'; 


         echo '<p>'.$email.'...............DS SMTP</p>';

				$this->email->set_newline("\r\n");
				$this->email->initialize($config);
				$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
				$this->email->to($email);
				$this->email->subject('Email Testing');
				$this->email->message($email_text);	


				if(!$this->email->send())
                    {
                    	echo "<pre>";
                          print_r($this->email->_debug_msg);
                    }

				echo  $this->email->send();
				


	}//end index
  
    /*
     @smtp_mail_gmail
   */
  function smtp_mail_gmail() {
	    $output = array();
		$output['mailtype'] = 'html';
		$output['charset'] = 'iso-8859-1';
		$output['protocol'] =	'smtp';	
		//$output['smtp_crypto'] ='tls';	
		$output['smtp_host'] =	'mail.24livehost.com';
		$output['smtp_port'] =	'25';
		$output['smtp_user'] =	'wwwsmtp@24livehost.com';	
		$output['smtp_pass'] =	"dsmtp909#";
        $output['_smtp_auth'] =	true;
		return $output;
	}
}

/* End of file Users.php */

/* Location: ./application/controllers/Users.php */