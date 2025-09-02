<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class sendgridbulkemail extends MY_Controller {

		public function __construct() {

				parent::__construct();
				$this->load->helper('general');

			
		}




	public function index(){



	$config = $this->smtp_mail_sendGrid();
    //$config = $this->smtp_mail_jobcapper();
   // $config = $this->smtp_mail_gmail();

	$this->load->library('email', $config);

		/*$bulkemail = array(
			"test1@jobcapper.com",
			"test2@jobcapper.com",
			"test3@jobcapper.com",
			"kankenten32@gmail.com",
			"bobsmaq45@gmail.com"
		);*/

		$bulkemail = array(
			"phpdev400@gmail.com"
		);

// $email_text='<p>Hello this is bulk email testing sendgrid </p>';  
 foreach($bulkemail as $email) {

    /*for($i = 1; $i<=100; $i++) {*/

           //$email = "dstest00".$i."@mailinator.com";
      
    	$email_text='
					<table width="50%" border="0" bordercolor="#dddddd" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">

						  <tr>

							<td style="font-family:Arial; font-size:13px; color: #787189"><img src="'.$Logo.'"  border=0/><br/><br/>'.'Hello '.ucfirst($this->input->post('first_name')).' ,<br><br> We need to make sure you are human. Please verify your email and get started using your JobCapper account. <br><br>	

							

							Email Confirmation Code  :  '.$defautConfirmationCode.'<br><br>

							Or Please click on below link to verify your email

							

							 <br><br><a href=" '.site_url().'signup/confirmation?confirmation_code='.$defautConfirmationCode.'" target="_blank">Verify Your Account</a><br/><br><br/><br><b>Thanks</b><br/><b>Job Capper Team</b><br/></td>



						  </tr>



						</table>'; 

            echo '<p>'.$email.'...............sendgrid</p>';

			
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