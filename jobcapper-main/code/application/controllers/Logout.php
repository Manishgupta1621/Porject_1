<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Logout extends CI_Controller {
	var $data      = array();
	var $error     = array();	
	var $template  = array();
	var $middle   =''; 
	var $left     ='';
	var $right    = '';	 
	public function __construct() {
		parent::__construct();
		$this->session->unset_userdata('user_id');
		$this->session->unset_userdata('user_name');
		$this->session->unset_userdata('CompanyID');
		$this->session->unset_userdata('PersonID');
		$this->session->unset_userdata('user_email');
		$this->session->unset_userdata('UserRoleID');
		$this->session->unset_userdata('CategoryID');
		$this->session->unset_userdata('UserCompaniesIds');
		$this->session->unset_userdata('adminRoleAccess');
		$this->session->unset_userdata('user_authorize_permission');
		$this->session->unset_userdata('signup_user_id');
		$this->session->unset_userdata('beta_sign_code');
		$this->session->set_flashdata('message','You are logged out successfully !'); 
		$this->load->library( 'nativesession' );
    }
	
	
	
	public function logout_phpbb(){
				
		global $phpbb_container;
		
		global $phpbb_root_path, $phpEx, $user, $auth, $cache, $db, $config, $template, $table_prefix;
		//global $request;
		global $phpbb_dispatcher;
		global $symfony_request;
		global $phpbb_filesystem;
		
		define('IN_PHPBB', true);
		//$phpbb_root_path = $_SERVER['DOCUMENT_ROOT'].'/jobcapper/forum/';
		
		$phpbb_root_path = (defined('PHPBB_ROOT_PATH')) ? PHPBB_ROOT_PATH : '';
		$phpEx = substr(strrchr(__FILE__, '.'), 1);	
		$startphpbb = 1;
		
		/* echo $_SERVER["DOCUMENT_ROOT"];
		echo $phpbb_root_path;die(); */
		/* echo $_SERVER["DOCUMENT_ROOT"].'test';
		echo $phpbb_root_path . 'common.' . $phpEx;*/
		
		/* if(file_exists($phpbb_root_path . 'common.' . $phpEx)){
		echo 'djs fkljdskfl';
		}
		die();  */
		
		include_once($phpbb_root_path . 'common.' . $phpEx); 
		
		include_once($phpbb_root_path . 'includes/functions_user.' . $phpEx);

		include_once($phpbb_root_path . 'includes/functions_display.' . $phpEx);

		include_once($phpbb_root_path . 'includes/functions_privmsgs.' . $phpEx);

		include_once($phpbb_root_path . 'includes/functions_posting.' . $phpEx);
		
		$user->session_kill();
		//$this->_user->session_kill();

		//$this->_user->session_begin();

		return;
		
	}
	
	
	public function index(){
		
		$this->nativesession->delete( 'company_database' );
		
		if(!strstr($_SERVER['HTTP_HOST'],'jobcapper.projectstatus.in')){
		  $this->logout_phpbb();
		  
		}
		
          redirect('login', 'refresh');
	}	

}
/* End of file logout.php */
/* Location: ./application/controllers/logout.php */