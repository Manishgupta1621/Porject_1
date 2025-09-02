<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class bulkemail extends MY_Controller {

		public function __construct() {

				parent::__construct();
				$this->load->helper('general');

			
		}




	public function index(){



	//$config = $this->smtp_mail_sendGrid();
    $config = $this->smtp_mail_jobcapper();
    //$config = $this->smtp_mail_gmail();

	$this->load->library('email', $config);
    
		$bulkemail = array(
		"phpdev400@gmail.com"
		);
 	$email_text='<p>Hello this is bulk email testing JC SMTP</p>'; 

	foreach($bulkemail as $email) {

    /* for($i = 1; $i<=100; $i++) {*/

            //$email = "dstest00".$i."@mailinator.com";

            echo '<p>'.$email.'...............JC SMTP</p>';

			
				$this->email->set_newline("\r\n");
				$this->email->initialize($config);
				$this->email->from(SITE_FROM_EMAIL, SITE_NAME);
				$this->email->to($email);
				$this->email->subject('Bulk Email');
				$this->email->message($email_text);	
				 $this->email->send();
				echo "<p>Mail has sent</p>";
			
			


	  }//end loop here

	}//end index
  
   /*
     @smtp_mail_sendGrid
   */
  function smtp_mail_sendGrid() {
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

    /*
     @smtp_mail_gmail
   */
  function smtp_mail_gmail() {
	    $output = array();
		$output['mailtype'] = 'html';
		$output['charset'] = 'iso-8859-1';
		$output['protocol'] =	'smtp';	
		$output['smtp_crypto'] ='tls';	
		$output['smtp_host'] =	'smtp-relay.gmail.com';
		$output['smtp_port'] =	'25';
		$output['smtp_user'] =	'supportjc@jobcapper.com';	
		$output['smtp_pass'] =	'Admin123!*';
        $output['_smtp_auth'] =	true;
		return $output;
	}
}

/* End of file Users.php */

/* Location: ./application/controllers/Users.php */