<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Pages extends MY_Controller {







		var $data = array();

        var $error = array();

        var $template = array();

        var $middle = '';

        var $left = '';

        var $right = '';



        public function __construct() {

            parent::__construct();

			$this->load->model('DashboardModel','DashboardModel');

			parent::gettheme();
			
			if($this->router->fetch_method()!='forum'){
			parent::validateUserLogin();
			}
			
			$this->load->helper('general');

        }

		

	/**

	 * Function Name - jobview()

	 * Function Description  -  jobview demo

	 */		

		

	public function jobview(){

		

		$this->load->view('pages/jobview',$this->data);

	}



	/**

	 * Function Name - client()

	 * Function Description  -  client demo

	 */		

		

	public function client(){

		$this->load->view('pages/client',$this->data);

	}

	/**
	 * Function Name - client()
	 * Function Description  -  client demo
	 */		
	public function forum(){
	
		$this->load->view('pages/forum',$this->data);

	}

	/**

	 * Function Name - vendor()

	 * Function Description  -  vendor demo

	 */		

		

	public function people(){

		

		$this->load->view('pages/people',$this->data);

	}

	

	/**

	 * Function Name - jobs()

	 * Function Description  -  vendor demo

	 */		

		

	public function jobs(){

		

		$this->load->view('pages/jobs',$this->data);

	}

	

	/**

	 * Function Name - jobs()

	 * Function Description  -  vendor demo

	 */		

		

	public function profile(){
		
		$this->load->view('pages/profile',$this->data);

	}

	

	/**

	 * Function Name - vendor()

	 * Function Description  -  vendor demo

	 */		

		

	public function vendor(){

		

		$this->load->view('pages/vendor',$this->data);

	}

	

	

	/**

	 * Function Name - commission()

	 * Function Description  -  comission demo

	 */		

		

	public function commission(){

		

		$this->load->view('pages/commission',$this->data);

	}	

	

	/**

	 * Function Name - business_cards()

	 * Function Description  -  business_cards demo

	 */		

		

	public function business_cards(){

		

		$this->load->view('pages/business_cards',$this->data);

	}	

		

}		

		