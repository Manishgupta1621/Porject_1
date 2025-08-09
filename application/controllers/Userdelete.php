<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Userdelete extends MY_Controller {
		var $data = array();
        var $error = array();
        var $template = array();
        var $middle = '';
        var $left = '';
        var $right = '';     
		var $globalPayment = array();
	
	public function __construct() {

		//error_reporting(E_ALL);ini_set('display_errors',1);
		
		global $planID;
        parent::__construct();
		parent::gettheme();
		if($this->session->userdata('user_id')!=""){
				parent::validateUserLogin();
			}
			$this->load->helper('general');
			$this->load->model('SubscriptionModel','SubscriptionModel');
			$this->load->model('UserModel','UserModel');
        }
		

	
	public function getphpbbuser($username){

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
		
		include_once($phpbb_root_path . 'common.' . $phpEx); 
		
		include_once($phpbb_root_path . 'includes/functions_user.' . $phpEx);

		include_once($phpbb_root_path . 'includes/functions_display.' . $phpEx);

		include_once($phpbb_root_path . 'includes/functions_privmsgs.' . $phpEx);

		include_once($phpbb_root_path . 'includes/functions_posting.' . $phpEx);
	
	//echo USERS_TABLE;die('sad');
	$sql = 'SELECT * FROM ' . USERS_TABLE . ' WHERE username_clean = \'' . $db->sql_escape(utf8_clean_string($username)) . '\'';
	//echo $sql;
	$result = $db->sql_query($sql);
	$user_row = $db->sql_fetchrow($result);
	
	$db->sql_freeresult($result);
	
	return $user_row;
	
	} 
	
	public function UpdateUserIdPhpbbuser($id){
		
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
		
		include_once($phpbb_root_path . 'common.' . $phpEx); 
		
		include_once($phpbb_root_path . 'includes/functions_user.' . $phpEx);

		include_once($phpbb_root_path . 'includes/functions_display.' . $phpEx);

		include_once($phpbb_root_path . 'includes/functions_privmsgs.' . $phpEx);

		include_once($phpbb_root_path . 'includes/functions_posting.' . $phpEx);
		
		//echo $table_prefix; die();
		
		$phpbbtable = array('bookmarks','bots','drafts','forums_access','forums_track','forums_watch','log','login_attempts','moderator_cache','notifications','oauth_accounts','oauth_states','oauth_tokens','privmsgs_folder','privmsgs_rules','privmsgs_to','profile_fields_data','reports','sessions_keys','topics_posted','topics_track','topics_watch','user_notifications');
			
			
			foreach($phpbbtable as $tblName){
			//echo USERS_TABLE;die('test');
			$sql = 'UPDATE ' . $table_prefix . $tblName . ' set user_id = 1 WHERE user_id = '.$id.'';
			//echo $sql.' <br/>';
			$result = $db->sql_query($sql);

			$db->sql_freeresult($result);
			
			}
		
		$sql = 'DELETE from ' . $table_prefix . 'users WHERE user_id = '.$id.'';
		//echo $sql;
		$result = $db->sql_query($sql);
			
		$sql = 'DELETE from ' . $table_prefix . 'user_group WHERE user_id = '.$id.'';
		//echo $sql;
		$result = $db->sql_query($sql);
		
	return 1;
	
	} 
	
	
	
	public function index($userid = ''){

		/* $query = $this->db->query("show processlist");
		$dataArr = $query->result();
		pr($dataArr);
		
		$query = $this->db->query("kill ".$dataArr[0]->Id);
		die(); */
		
		if($this->session->userdata('UserRoleID')!=USER_ROLE_ADMINISTRATOR && $this->input->get('account')!='demo' ){
		redirect("dashboard/nopermisson");die();
		}
		
		
		if($this->input->get('account')=='demo'){
		
			$this->db = $this->load->database('demodb', true);
			
			
			if(strstr($_SERVER['HTTP_HOST'],'130')){
			date_default_timezone_set("Asia/Kolkata");
			}else{
			date_default_timezone_set("America/New_York");
			}
			
			
			//$demodb = 
			//$this->db->db_select(DBDEMO);
			/* $user = "SELECT * FROM ".TABLE_USER." WHERE ID = '".$userid."' ";
			$query = $this->db->query($user);
			$dataArr = $query->result();
			
			pr($dataArr);
			die();  */
			
			//echo $demodb->database; die();
			
			//echo date('m-d-Y H:i:s');die();
			//echo date("m-d-Y H:i:s",strtotime(date('m-d-Y H:i:s') . "-30 minutes"));die();
			
			$user = "SELECT ID FROM ".TABLE_USER." WHERE CreatedAt <= '".date($this->config->item('sitedatedbtimerev'),strtotime(date($this->config->item('sitedatedbtimerev')) . "-3 hours"))."'";
			$query = $this->db->query($user);
			$dataArr = $query->result();
			
			//pr($dataArr);
			
			if(!empty($dataArr)){
				foreach($dataArr as $uid){
					if(isset($uid->ID) && $uid->ID!=''){
					//echo $uid->ID.'<br />';
					 $this->hardDeleteUser($uid->ID);
					
					}
				}
			}
			
			
			
		}else{

			 $this->hardDeleteUser($userid);


		}
		
		redirect("administration/user-management");die();
		
	}
	
	function hardDeleteUser($userid=''){

		if($userid!=''){
		
			$user = "SELECT Username FROM ".TABLE_USER." WHERE ID='".$userid."'";
			$query = $this->db->query($user);
			$dataArr = $query->result();
			//pr($dataArr);	die();
			$User_name = $dataArr[0]->Username;
			
	
			 //USER = > ( USER_IMAGE & USER_CODE ) PROFILE  = > COMPANY = > ACCOUNT => ACCOUNT_AUDIT
			 //COMPANY_PRESET 
			
			 // job , job_base , job note, job_document,  payment , address, address type,  profile,
			
			 //account_key , announcements , business_card_network , company_activity, company_document, company_key, company_location, company_preset, company_role_permission company_user, company_user_exclusion, company_user_permission, customer, document , insurance_adjuster, insurance_company, insurance_company_address, insurance_company_phone_number
			 
			 // key_permission , login_attempts, manager, manager_relationship
			 
			 //company related tables 
			 //miscellaneous, 
			 
			 //friends , frei_banned_users
			
			 //$this->db->delete(, array('id' => $id));
			
			 /* $r1 = $db->where(TABLE_ACCOUNT_AUDIT, $object_type)
				->join($object_type, "$object_type.id = object1_id", "LEFT")
				->where("$object_type.id IS NULL", null, false)
				->delete("knots"); */
			
			
			 /* $sql = "DELETE FROM "" t1
				  JOIN ".TABLE_ACCOUNT_AUDIT." t2 ON t1.thing_id = t2.id
				  WHERE t2.otherthing_id = ?";
				$this->db->query($sql, array($id)); */
				
				
			//Deleting profile based upon UserID
			$deleteaccount_company = "DELETE profile, profilecat_custom FROM ".TABLE_PROFILE." profile LEFT JOIN ".TABLE_PROFILE_CATEGORIES_CUSTOM." profilecat_custom ON profilecat_custom.ProfileID = profile.ID WHERE profile.UserID='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			
			
			$deleteaccount_company = "DELETE friend FROM ".TABLE_FRIENDS." friend WHERE friend.FromUserID='".$userid."' or friend.ToUserID='".$userid."' ";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE fribann FROM ".TABLE_FREI_BANNED_USERS." fribann WHERE fribann.user_id='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE buscardnet FROM ".TABLE_BUSINESS_CARD_NETWORK." buscardnet WHERE buscardnet.UserID='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE comkey FROM ".TABLE_COMPANY_KEY." comkey WHERE comkey.KeyOwner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE  jobdoc FROM ".TABLE_DOCUMENT." document
			LEFT JOIN ".TABLE_JOB_DOCUMENT." jobdoc ON jobdoc.DocumentID = document.ID
			WHERE document.OwnerID='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE  document FROM ".TABLE_DOCUMENT." document
			LEFT JOIN ".TABLE_JOB_DOCUMENT." jobdoc ON jobdoc.DocumentID = document.ID
			WHERE document.OwnerID='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE logattemp FROM ".TABLE_LOGIN_ATTEMPTS." logattemp WHERE logattemp.UserID='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE salesrepjob FROM ".TABLE_SALES_REP_JOBCAPPER." salesrepjob WHERE salesrepjob.UserID='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE subscription, subspack, subspay FROM ".TABLE_SUBSCRIPTION." subscription 
			LEFT JOIN ".TABLE_SUBSCRIPTION_PACKAGE." subspack ON subspack.SubscriptionID = subscription.ID 
			LEFT JOIN ".TABLE_SUBSCRIPTION_PAYMENT." subspay ON subspay.SubscriptionID = subscription.ID 
			
			WHERE subscription.UserID='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			
			
			/* $deleteaccount_company = "DELETE profile FROM ".TABLE_PROFILE." profile LEFT JOIN ".TABLE_USER." user ON profile.UserID = user.ID WHERE user.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			 */
			
			$deleteaccount_company = "DELETE  aa FROM ".TABLE_ACCOUNT_AUDIT." aa left join ".TABLE_ACCOUNT." a ON aa.AccountID = a.ID LEFT JOIN ".TABLE_COMPANY." AS c ON a.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE sp FROM payment_splitcheck sp left join ".TABLE_PAYMENT." p ON sp.PaymentID = p.ID left join ".TABLE_ACCOUNT." a ON (p.`Credit` = a.Number OR p.Debit = a.Number) LEFT JOIN ".TABLE_COMPANY." c ON a.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			$deleteaccount_company = "DELETE sp FROM ".TABLE_PAYMENT_SPLIT." sp LEFT JOIN ".TABLE_COMPANY." c ON sp.LocationID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			$deleteaccount_company = "DELETE sp, entity FROM ".TABLE_COMPANY." c 
			LEFT JOIN ".TABLE_JOB." job ON job.CompanyID = c.ID
			LEFT JOIN ".TABLE_JOB_BASE." jobbase ON job.JobBaseID = jobbase.ID
			LEFT JOIN ".TABLE_PAYMENT_SPLIT." sp ON sp.JobBaseEntityID = jobbase.EntityID
			LEFT JOIN ".TABLE_ENTITY." entity ON entity.ID = sp.EntityID
			
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);

			//LEFT JOIN ".TABLE_PAYMENT_SPLIT." sp1 ON sp1.Job# = job.ID
			
						
			
			/* $deleteaccount_company = "DELETE job, ja, jobdoc, doc, jobnote, misc, pay, slam, scope, scopemat, scope_note FROM ".TABLE_ENTITY." e 
			left join ".TABLE_PAYMENT." p ON e.ID = p.EntityID 
			left join ".TABLE_ACCOUNT." a ON (p.`Credit` = a.Number OR p.Debit = a.Number)
			LEFT JOIN ".TABLE_COMPANY." c ON a.CompanyID = c.ID 
			LEFT JOIN ".TABLE_CLIENT." cli ON cli.EntityID = e.ID 
			LEFT JOIN ".TABLE_JOB." job ON job.ClientID = cli.ID
			LEFT JOIN ".TABLE_JOB_ASSIGNMENT." ja ON ja.JobID = job.ID
			LEFT JOIN ".TABLE_JOB_DOCUMENT." jobdoc ON jobdoc.JobID = job.ID
			LEFT JOIN ".TABLE_DOCUMENT." doc ON jobdoc.DocumentID = doc.ID
			LEFT JOIN ".TABLE_JOB_NOTE." jobnote ON jobnote.JobID = job.ID
			LEFT JOIN ".TABLE_MISCELLANEOUS." misc ON misc.EntityID = e.ID 
			LEFT JOIN ".TABLE_PAYMENT." pay ON pay.EntityID = e.ID 
			LEFT JOIN ".TABLE_SLAM." slam ON slam.JobID = job.ID
			LEFT JOIN scope ON scope.SlamID = slam.ID
			LEFT JOIN scope_material scopemat ON scopemat.ScopeID = scope.ID
			LEFT JOIN scope_note ON scope_note.ScopeID = scope.ID
			
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
			
			//die('222');
			
			/* $deleteaccount_company = "DELETE job, expense, scenario, scenario1, jobbase, sp FROM ".TABLE_ENTITY." e 
			left join ".TABLE_PAYMENT." p ON e.ID = p.EntityID 
			left join ".TABLE_ACCOUNT." a ON (p.`Credit` = a.Number OR p.Debit = a.Number)
			left join ".TABLE_PAYMENT_SPLIT." sp ON (sp.`Credit` = a.Number OR sp.Debit = a.Number) 
			LEFT JOIN ".TABLE_COMPANY." c ON a.CompanyID = c.ID 
			LEFT JOIN ".TABLE_CLIENT." cli ON cli.EntityID = e.ID 
			LEFT JOIN ".TABLE_JOB." job ON job.ClientID = cli.ID
			LEFT JOIN ".TABLE_JOB_BASE." jobbase ON job.JobBaseID = jobbase.ID
			left join expense ON expense.JobBaseEntityID = jobbase.EntityID
			LEFT JOIN scenario scenario ON scenario.JobBaseID = jobbase.ID
			LEFT JOIN scenario scenario1 ON scenario1.JobID = job.ID
						
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
			
			
		
			
			
			/* $deleteaccount_company = "DELETE e, cli FROM ".TABLE_ENTITY." e 
			left join ".TABLE_PAYMENT." p ON e.ID = p.EntityID 
			left join ".TABLE_PAYMENT_SPLITCHECK." payslitcheck ON p.ID = payslitcheck.PaymentID 
			left join ".TABLE_ACCOUNT." a ON (p.`Credit` = a.Number OR p.Debit = a.Number) 
			LEFT JOIN ".TABLE_COMPANY." c ON a.CompanyID = c.ID 
			LEFT JOIN ".TABLE_CLIENT." cli ON cli.EntityID = e.ID 
			LEFT JOIN ".TABLE_JOB." job ON job.ClientID = cli.ID
			LEFT JOIN ".TABLE_JOB_ASSIGNMENT." ja ON ja.JobID = job.ID
			LEFT JOIN ".TABLE_JOB_DOCUMENT." jobdoc ON jobdoc.JobID = job.ID
			LEFT JOIN ".TABLE_DOCUMENT." doc ON jobdoc.DocumentID = doc.ID
			LEFT JOIN ".TABLE_JOB_NOTE." jobnote ON jobnote.JobID = job.ID
			
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
			
			
			//
			
			
			$deleteaccount_company = "DELETE p FROM ".TABLE_PAYMENT." p left join ".TABLE_ACCOUNT." a ON (p.`Credit` = a.Number OR p.Debit = a.Number) LEFT JOIN ".TABLE_COMPANY." c ON a.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			$deleteaccount_company = "DELETE p FROM ".TABLE_PAYMENT." p left join ".TABLE_COMPANY." c ON p.LocationID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
						
						
			$deleteaccount_company = "DELETE akey, a FROM ".TABLE_ACCOUNT_KEY." akey LEFT JOIN ".TABLE_ACCOUNT." a on akey.AccountID = a.ID LEFT JOIN ".TABLE_COMPANY." AS c ON a.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			////
			
			/* $deleteaccount_company = "DELETE profile FROM ".TABLE_PROFILE." profile LEFT JOIN   ".TABLE_ADDRESS." address ON address.ID=profile.PrimaryAddress LEFT JOIN ".TABLE_PERSON_ADDRESS." person_address ON person_address.AddressID = address.ID LEFT JOIN ".TABLE_PERSON." person on person_address.PersonID = person.ID LEFT JOIN ".TABLE_COMPANY." AS c ON person.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
			
			
			$deleteaccount_company = "DELETE address, person_address FROM ".TABLE_ADDRESS." address LEFT JOIN ".TABLE_PERSON_ADDRESS." person_address ON person_address.AddressID = address.ID LEFT JOIN ".TABLE_PERSON." person on person_address.PersonID = person.ID LEFT JOIN ".TABLE_COMPANY." AS c ON person.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			/* $deleteaccount_company = "DELETE person_address FROM ".TABLE_PERSON_ADDRESS." person_address LEFT JOIN ".TABLE_PERSON." person on person_address.PersonID = person.ID LEFT JOIN ".TABLE_COMPANY." AS c ON person.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
			
			/* $deleteaccount_company = "DELETE profile FROM ".TABLE_PROFILE." profile LEFT JOIN   ".TABLE_PHONE_NUMBER." phone_number ON phone_number.ID=profile.PrimaryPhone LEFT JOIN ".TABLE_PERSON_PHONE." person_phone ON person_phone.PhoneID = phone_number.ID LEFT JOIN ".TABLE_PERSON." person on person_phone.PersonID = person.ID LEFT JOIN ".TABLE_COMPANY." AS c ON person.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
						
			
			$deleteaccount_company = "DELETE phone_number, person_phone FROM ".TABLE_PHONE_NUMBER." phone_number LEFT JOIN ".TABLE_PERSON_PHONE." person_phone ON person_phone.PhoneID = phone_number.ID LEFT JOIN ".TABLE_PERSON." person on person_phone.PersonID = person.ID LEFT JOIN ".TABLE_COMPANY." AS c ON person.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			
			////deleting person as per company of particular user
			/* $deleteaccount_company = "DELETE person FROM 
			".TABLE_PERSON." AS person 
			LEFT JOIN ".TABLE_MANAGER_RELATIONSHIP." AS managerrelation ON managerrelation.EmployeeID = person.ID 
			LEFT JOIN ".TABLE_MANAGER." AS manager ON manager.PeopleID = people.ID 
			managerrelation.ManagerID = manager.ID 
			
			LEFT JOIN ".TABLE_SALESPERSON." AS salesperson ON salesperson.PersonID = person.ID 
			LEFT JOIN ".TABLE_SALESPERSON." AS salesperson1 ON salesperson1.PeopleID = people.ID 
			LEFT JOIN ".TABLE_SUBCONTRACTOR." AS subcontract ON subcontract.PeopleID = people.ID 
			
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
			
			
			
			
			
			
			
			
			
			/* $deleteaccount_company = "DELETE phone_number, person_phone FROM ".TABLE_PHONE_NUMBER." phone_number LEFT JOIN ".TABLE_PERSON_PHONE." person_phone ON person_phone.PhoneID = phone_number.ID LEFT JOIN ".TABLE_CLIENT." client on person_phone.PersonID = client.ID LEFT JOIN ".TABLE_COMPANY." AS c ON client.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */

			
			//delete client phone with profile
			$deleteaccount_company = "DELETE profile, phone_number, client_phone FROM ".TABLE_PROFILE." profile LEFT JOIN   ".TABLE_PHONE_NUMBER." phone_number ON phone_number.ID=profile.PrimaryPhone LEFT JOIN ".TABLE_CLIENT_PHONE." client_phone ON client_phone.PhoneNumberID = phone_number.ID LEFT JOIN ".TABLE_CLIENT." client on client_phone.ClientID = client.ID LEFT JOIN ".TABLE_COMPANY." AS c ON client.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			//delete client address with profile
			/* $deleteaccount_company = "DELETE profile, address, client_address, client FROM ".TABLE_PROFILE." profile 
			LEFT JOIN ".TABLE_ADDRESS." address ON address.ID=profile.PrimaryAddress 
			LEFT JOIN ".TABLE_CLIENT_ADDRESS." client_address ON client_address.AddressID = address.ID 
			LEFT JOIN ".TABLE_CLIENT." client on client_address.ClientID = client.ID LEFT JOIN ".TABLE_COMPANY." AS c ON client.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
			
			
			$deleteaccount_company = "DELETE profile, address, client_address, client FROM ".TABLE_PROFILE." profile 
			LEFT JOIN ".TABLE_ADDRESS." address ON address.ID=profile.PrimaryAddress 
			LEFT JOIN ".TABLE_CLIENT_ADDRESS." client_address ON client_address.AddressID = address.ID 
			LEFT JOIN ".TABLE_CLIENT." client on client_address.ClientID = client.ID LEFT JOIN ".TABLE_COMPANY." AS c ON client.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			//delete vendor phone with profile
			$deleteaccount_company = "DELETE profile, phone_number, vendor_phone FROM ".TABLE_PROFILE." profile LEFT JOIN   ".TABLE_PHONE_NUMBER." phone_number ON phone_number.ID=profile.PrimaryPhone LEFT JOIN ".TABLE_VENDOR_PHONE." vendor_phone ON vendor_phone.PhoneNumberID = phone_number.ID LEFT JOIN ".TABLE_VENDOR." vendor on vendor_phone.VendorID = vendor.ID LEFT JOIN ".TABLE_COMPANY." AS c ON vendor.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			//delete vendor address with profile
			$deleteaccount_company = "DELETE profile, address, vendor_address, vendor FROM ".TABLE_PROFILE." profile LEFT JOIN   ".TABLE_ADDRESS." address ON address.ID=profile.PrimaryAddress LEFT JOIN ".TABLE_VENDOR_ADDRESS." vendor_address ON vendor_address.AddressID = address.ID LEFT JOIN ".TABLE_VENDOR." vendor on vendor_address.VendorID = vendor.ID LEFT JOIN ".TABLE_COMPANY." AS c ON vendor.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			
			/* $deleteaccount_company = "DELETE person FROM ".TABLE_PERSON." person LEFT JOIN ".TABLE_COMPANY." AS c ON person.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			*/
			$deleteaccount_company = "DELETE scope_note, scopemat, scope FROM ".TABLE_JOB." job 
			LEFT JOIN ".TABLE_SLAM." slam ON slam.JobID = job.ID
			LEFT JOIN scope ON scope.SlamID = slam.ID
			LEFT JOIN scope_material scopemat ON scopemat.ScopeID = scope.ID
			LEFT JOIN scope_note ON scope_note.ScopeID = scope.ID
			
			LEFT JOIN ".TABLE_COMPANY." AS c ON job.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE slam FROM ".TABLE_JOB." job 
			LEFT JOIN ".TABLE_SLAM." slam ON slam.JobID = job.ID
			LEFT JOIN scope ON scope.SlamID = slam.ID
			LEFT JOIN scope_material scopemat ON scopemat.ScopeID = scope.ID
			LEFT JOIN scope_note ON scope_note.ScopeID = scope.ID
			
			LEFT JOIN ".TABLE_COMPANY." AS c ON job.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			/* $deleteaccount_company = "DELETE job, jobbase, expense, e  FROM ".TABLE_COMPANY." AS c 
			LEFT JOIN ".TABLE_PERSON." person ON c.ID = person.CompanyID  
			LEFT JOIN ".TABLE_SALESPERSON." AS salesperson ON salesperson.PersonID = person.ID 
			left join ".TABLE_JOB_BASE." jobbase ON salesperson.ID = jobbase.SalespersonID
			
			LEFT JOIN ".TABLE_ENTITY." e ON jobbase.EntityID = e.ID
			LEFT JOIN ".TABLE_JOB." job ON jobbase.ID = job.JobBaseID
			LEFT JOIN ".TABLE_JOB_ASSIGNMENT." ja ON ja.JobID = job.ID
			LEFT JOIN ".TABLE_JOB_DOCUMENT." jobdoc ON jobdoc.JobID = job.ID
			LEFT JOIN ".TABLE_DOCUMENT." doc ON jobdoc.DocumentID = doc.ID
			LEFT JOIN ".TABLE_JOB_NOTE." jobnote ON jobnote.JobID = job.ID
			LEFT JOIN ".TABLE_SLAM." slam ON slam.JobID = job.ID
			LEFT JOIN scope ON scope.SlamID = slam.ID
			LEFT JOIN scope_material scopemat ON scopemat.ScopeID = scope.ID
			LEFT JOIN scope_note ON scope_note.ScopeID = scope.ID
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
			
			/* echo "SELECT GROUP_CONCAT(c.ID) as cids FROM ".TABLE_COMPANY." AS c where c.Owner='".$userid."' ";
			die(); */
			
			$query = $this->db->query("SELECT GROUP_CONCAT(c.ID) as cids FROM ".TABLE_COMPANY." AS c where c.Owner='".$userid."' ");
			$compidsarr = $query->result();
			
			$compids = $compidsarr[0]->cids;
			
			if($compids!='' && $compids!=NULL){
			$query = $this->db->query("SELECT GROUP_CONCAT(j.ID) as jids, GROUP_CONCAT(j.JobBaseID) as jbids  FROM ".TABLE_JOB." AS j where j.CompanyID IN (".$compids.") ");
			$jobidsarr = $query->result();
			}
			
			$jobsids = $jobidsarr[0]->jids;
			$jobbasesids = $jobidsarr[0]->jbids;
			
			
			$deleteaccount_company = "DELETE  jobbase, expense, scenario, scenario1, jobdoc, jobnote, job, e, ja, doc FROM ".TABLE_COMPANY." AS c 
			LEFT JOIN ".TABLE_PERSON." person ON c.ID = person.CompanyID  
			LEFT JOIN ".TABLE_SALESPERSON." AS salesperson ON salesperson.PersonID = person.ID 
			left join ".TABLE_JOB_BASE." jobbase ON salesperson.ID = jobbase.SalespersonID
			left join expense ON expense.JobBaseEntityID = jobbase.EntityID
			LEFT JOIN scenario scenario ON scenario.JobBaseID = jobbase.ID
			
			LEFT JOIN ".TABLE_ENTITY." e ON jobbase.EntityID = e.ID
			LEFT JOIN ".TABLE_JOB." job ON jobbase.ID = job.JobBaseID
			LEFT JOIN scenario scenario1 ON scenario1.JobID = job.ID
			LEFT JOIN ".TABLE_JOB_ASSIGNMENT." ja ON ja.JobID = job.ID
			LEFT JOIN ".TABLE_JOB_DOCUMENT." jobdoc ON jobdoc.JobID = job.ID
			LEFT JOIN ".TABLE_DOCUMENT." doc ON jobdoc.DocumentID = doc.ID
			LEFT JOIN ".TABLE_JOB_NOTE." jobnote ON jobnote.JobID = job.ID
			LEFT JOIN ".TABLE_SLAM." slam ON slam.JobID = job.ID
			LEFT JOIN scope ON scope.SlamID = slam.ID
			LEFT JOIN scope_material scopemat ON scopemat.ScopeID = scope.ID
			LEFT JOIN scope_note ON scope_note.ScopeID = scope.ID
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
		
			////deleting person as per company of particular user
			$deleteaccount_company = "DELETE managerrelation FROM ".TABLE_ENTITY." e 
			LEFT JOIN ".TABLE_PERSON." person ON e.ID = person.EntityID 
			LEFT JOIN ".TABLE_COMPANY." AS c ON person.CompanyID = c.ID 
			LEFT JOIN ".TABLE_MANAGER_RELATIONSHIP." AS managerrelation ON managerrelation.EmployeeID = person.ID 
		
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			////deleting person as per company of particular user
			$deleteaccount_company = "DELETE misc FROM ".TABLE_PERSON." person  
			LEFT JOIN ".TABLE_ENTITY." e ON e.ID = person.EntityID
			LEFT JOIN ".TABLE_MISCELLANEOUS." misc ON misc.EntityID = e.ID 
			LEFT JOIN ".TABLE_COMPANY." AS c ON person.CompanyID = c.ID 
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			////deleting person as per company of particular user
			$deleteaccount_company = "DELETE person, e, people, adjuster, manager, salesperson, salesperson1, subcontract FROM ".TABLE_PERSON." person  
			LEFT JOIN ".TABLE_ENTITY." e ON e.ID = person.EntityID
			LEFT JOIN ".TABLE_COMPANY." AS c ON person.CompanyID = c.ID 
			LEFT JOIN ".TABLE_PEOPLE." AS people ON people.PersonID = person.ID 
			LEFT JOIN ".TABLE_INSURANCE_ADJUSTER." AS adjuster ON adjuster.PersonID = person.ID 
			LEFT JOIN ".TABLE_MANAGER." AS manager ON manager.PeopleID = people.ID 
			LEFT JOIN ".TABLE_SALESPERSON." AS salesperson ON salesperson.PersonID = person.ID 
			LEFT JOIN ".TABLE_SALESPERSON." AS salesperson1 ON salesperson1.PeopleID = people.ID 
			LEFT JOIN ".TABLE_SUBCONTRACTOR." AS subcontract ON subcontract.PeopleID = people.ID 
			
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			
			
			$deleteaccount_company = "DELETE  jobdoc, scenario, jobnote, job, expense, ja, doc, scope, scopemat, scope_note FROM ".TABLE_ENTITY." e 
			left join ".TABLE_JOB_BASE." jobbase ON e.ID = jobbase.EntityID 
			left join expense ON expense.JobBaseEntityID = jobbase.EntityID
			LEFT JOIN scenario ON scenario.JobBaseID = jobbase.ID
			LEFT JOIN ".TABLE_JOB." job ON jobbase.ID = job.JobBaseID
			LEFT JOIN ".TABLE_JOB_ASSIGNMENT." ja ON ja.JobID = job.ID
			LEFT JOIN ".TABLE_JOB_DOCUMENT." jobdoc ON jobdoc.JobID = job.ID
			LEFT JOIN ".TABLE_DOCUMENT." doc ON jobdoc.DocumentID = doc.ID
			LEFT JOIN ".TABLE_JOB_NOTE." jobnote ON jobnote.JobID = job.ID
			LEFT JOIN ".TABLE_SLAM." slam ON slam.JobID = job.ID
			LEFT JOIN scope ON scope.SlamID = slam.ID
			LEFT JOIN scope_material scopemat ON scopemat.ScopeID = scope.ID
			LEFT JOIN scope_note ON scope_note.ScopeID = scope.ID
			
			LEFT JOIN ".TABLE_COMPANY." AS c ON job.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			if($jobbasesids!=''){
			$deleteaccount_company = "DELETE  e, jobbase FROM ".TABLE_ENTITY." e 
			left join ".TABLE_JOB_BASE." jobbase ON e.ID = jobbase.EntityID 
			WHERE jobbase.ID  IN (".$jobbasesids.") ";
			$this->db->query($deleteaccount_company);
			}
			
			/* $deleteaccount_company = "DELETE job, jobbase FROM ".TABLE_JOB." job LEFT JOIN ".TABLE_JOB_BASE." jobbase ON jobbase.ID = job.JobBaseID LEFT JOIN ".TABLE_COMPANY." AS c ON job.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			
			$this->db->query($deleteaccount_company); */
			/* $jobsBaseId  =  $this->UniversalModel->getRecord(TABLE_JOB,array('Com'=>$this->input->get('confirmation_code')));	
			JobBaseID
			
			///job records
			$deleteaccount_company = "DELETE j FROM ".TABLE_JOB." AS c WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
			
			//$deleteaccount_company = "DELETE c FROM ".TABLE_COMPANY." AS c WHERE c.Owner='".$userid."'";
			//$this->db->query($deleteaccount_company);
			
			
			
			/* $deleteaccount_company = "DELETE address, person_address FROM ".TABLE_ADDRESS." address LEFT JOIN ".TABLE_PERSON_ADDRESS." person_address ON person_address.AddressID = address.ID LEFT JOIN ".TABLE_PERSON." person on person_address.PersonID = person.ID LEFT JOIN ".TABLE_COMPANY." AS c ON person.CompanyID = c.ID WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
			
			
			
			/* $deleteaccount_company = "DELETE  paysetting,  from ".TABLE_PAYMENT_SETTINGS." paysetting LEFT JOIN  ".TABLE_COMPANY." AS c  ON paysetting.ID = c.PaymentSettingsID LEFT JOIN ".TABLE_MISCELLANEOUS." misc ON misc.CompanyID = c.ID  WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company); */
			
			
			
			
			
			if($compids !='' ){
			
			//LEFT JOIN  ".TABLE_COMPANY_USER_EXCLUSION." AS comuserexclu  ON comuserexclu.CompanyUserID = comUser.ID 
			//LEFT JOIN  ".TABLE_COMPANY_ROLE_PERMISSION." AS comroleper  ON comroleper.CompanyID = comUser.CompanyID 
			
			
			
			$deleteaccount_company = "DELETE scope,scenario, scenario1 from ".TABLE_COMPANY_USER." AS comUser 
			LEFT JOIN  ".TABLE_COMPANY_USER_PERMISSION." AS comuserperm  ON comuserperm.CompanyUserID = comUser.ID 
			LEFT JOIN  ".TABLE_INSURANCE_COMPANY." AS insurancecom ON insurancecom.CompanyID = comUser.CompanyID 
			LEFT JOIN ".TABLE_INSURANCE_ADJUSTER." AS adjust ON adjust.InsuranceCompanyID = insurancecom.ID 
			LEFT JOIN ".TABLE_JOB." job ON adjust.ID = job.InsuranceAdjusterID
			left join ".TABLE_JOB_BASE." jobbase ON job.JobBaseID = jobbase.ID 
			LEFT JOIN scenario ON scenario.JobBaseID = jobbase.ID
			LEFT JOIN scenario scenario1 ON scenario1.JobID = job.ID
			left join ".TABLE_ENTITY." e ON e.ID = jobbase.EntityID 
			LEFT JOIN ".TABLE_JOB_ASSIGNMENT." ja ON ja.JobID = job.ID
			LEFT JOIN ".TABLE_JOB_DOCUMENT." jobdoc ON jobdoc.JobID = job.ID
			LEFT JOIN ".TABLE_DOCUMENT." doc ON jobdoc.DocumentID = doc.ID
			LEFT JOIN ".TABLE_JOB_NOTE." jobnote ON jobnote.JobID = job.ID
			LEFT JOIN ".TABLE_SLAM." slam ON slam.JobID = job.ID
			LEFT JOIN scope ON scope.SlamID = slam.ID
			LEFT JOIN scope_material scopemat ON scopemat.ScopeID = scope.ID
			LEFT JOIN scope_note ON scope_note.ScopeID = scope.ID
			
			WHERE comUser.CompanyID IN (".$compids.") ";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE jobdoc, scenario, scenario1, jobnote, job, jobbase, expense, e , ja, doc, scope, scopemat, scope_note, slam from ".TABLE_COMPANY_USER." AS comUser 
			LEFT JOIN  ".TABLE_COMPANY_USER_PERMISSION." AS comuserperm  ON comuserperm.CompanyUserID = comUser.ID 
			LEFT JOIN  ".TABLE_INSURANCE_COMPANY." AS insurancecom ON insurancecom.CompanyID = comUser.CompanyID 
			LEFT JOIN ".TABLE_INSURANCE_ADJUSTER." AS adjust ON adjust.InsuranceCompanyID = insurancecom.ID 
			LEFT JOIN ".TABLE_JOB." job ON adjust.ID = job.InsuranceAdjusterID
			left join ".TABLE_JOB_BASE." jobbase ON job.JobBaseID = jobbase.ID 
			left join expense ON expense.JobBaseEntityID = jobbase.EntityID
			LEFT JOIN scenario ON scenario.JobBaseID = jobbase.ID
			LEFT JOIN scenario scenario1 ON scenario1.JobID = job.ID
			left join ".TABLE_ENTITY." e ON e.ID = jobbase.EntityID 
			LEFT JOIN ".TABLE_JOB_ASSIGNMENT." ja ON ja.JobID = job.ID
			LEFT JOIN ".TABLE_JOB_DOCUMENT." jobdoc ON jobdoc.JobID = job.ID
			LEFT JOIN ".TABLE_DOCUMENT." doc ON jobdoc.DocumentID = doc.ID
			LEFT JOIN ".TABLE_JOB_NOTE." jobnote ON jobnote.JobID = job.ID
			LEFT JOIN ".TABLE_SLAM." slam ON slam.JobID = job.ID
			LEFT JOIN scope ON scope.SlamID = slam.ID
			LEFT JOIN scope_material scopemat ON scopemat.ScopeID = scope.ID
			LEFT JOIN scope_note ON scope_note.ScopeID = scope.ID
			
			WHERE comUser.CompanyID IN (".$compids.") ";
			$this->db->query($deleteaccount_company);
			
			
			$deleteaccount_company = "DELETE adjust from ".TABLE_COMPANY_USER." AS comUser 
			LEFT JOIN  ".TABLE_COMPANY_USER_PERMISSION." AS comuserperm  ON comuserperm.CompanyUserID = comUser.ID 
			LEFT JOIN  ".TABLE_INSURANCE_COMPANY." AS insurancecom ON insurancecom.CompanyID = comUser.CompanyID 
			LEFT JOIN  ".TABLE_INSURANCE_ADJUSTER." AS adjust ON adjust.InsuranceCompanyID = insurancecom.ID 
			WHERE comUser.CompanyID IN (".$compids.") ";
			$this->db->query($deleteaccount_company);
			
			
			
			$query1 = $this->db->query("SELECT GROUP_CONCAT(address.ID) as addids, GROUP_CONCAT(phone.ID) as phids FROM ".TABLE_COMPANY_USER." AS comUser 
			LEFT JOIN  ".TABLE_INSURANCE_COMPANY." AS insurancecom ON insurancecom.CompanyID = comUser.CompanyID 
			LEFT JOIN  ".TABLE_INSURANCE_COMPANY_ADDRESS." AS insurancecomaddress ON insurancecomaddress.InsuranceCompanyID = insurancecom.ID 
			LEFT JOIN  ".TABLE_ADDRESS." AS address ON insurancecomaddress.AddressID = address.ID 
			LEFT JOIN  ".TABLE_INSURANCE_COMPANY_PHONE_NUMBER." AS insurancecomphone ON insurancecomphone.InsuranceCompanyID = insurancecom.ID
			LEFT JOIN  ".TABLE_PHONE_NUMBER." AS phone ON insurancecomphone.PhoneID = phone.ID 
			WHERE comUser.CompanyID IN (".$compids.") ");
			$addPhonearr = $query1->result();
			//pr($addPhonearr); die();
			
			$insuPhoneids = $addPhonearr[0]->phids;
			$insuAddids = $addPhonearr[0]->addids;
			
			$deleteaccount_company = "DELETE  insurancecomaddress, insurancecomphone  from ".TABLE_COMPANY_USER." AS comUser 
			LEFT JOIN  ".TABLE_INSURANCE_COMPANY." AS insurancecom ON insurancecom.CompanyID = comUser.CompanyID 
			LEFT JOIN  ".TABLE_INSURANCE_COMPANY_ADDRESS." AS insurancecomaddress ON insurancecomaddress.InsuranceCompanyID = insurancecom.ID 
			LEFT JOIN  ".TABLE_INSURANCE_COMPANY_PHONE_NUMBER." AS insurancecomphone ON insurancecomphone.InsuranceCompanyID = insurancecom.ID
			WHERE comUser.CompanyID IN (".$compids.") ";
			$this->db->query($deleteaccount_company);
			
			
			
			if($insuAddids!=''){
			$deleteaccount_company = "DELETE FROM ".TABLE_ADDRESS." where ID IN (".$insuAddids.") ";
			$this->db->query($deleteaccount_company);
			
			}
			
			if($insuAddids!=''){
			$deleteaccount_company = "DELETE FROM ".TABLE_PHONE_NUMBER." where ID IN (".$insuPhoneids.") ";
			$this->db->query($deleteaccount_company);
			
			}
			
			
			$deleteaccount_company = "DELETE comuserperm, insurancecom from ".TABLE_COMPANY_USER." AS comUser 
			LEFT JOIN  ".TABLE_COMPANY_USER_PERMISSION." AS comuserperm  ON comuserperm.CompanyUserID = comUser.ID 
			LEFT JOIN  ".TABLE_INSURANCE_COMPANY." AS insurancecom ON insurancecom.CompanyID = comUser.CompanyID 
			LEFT JOIN  ".TABLE_COMPANY_USER_EXCLUSION." AS comuserexclu  ON comuserexclu.CompanyUserID = comUser.ID 
			LEFT JOIN  ".TABLE_COMPANY_ROLE_PERMISSION." AS comroleper  ON comroleper.CompanyID = comUser.CompanyID 
			
			
			WHERE comUser.CompanyID IN (".$compids.") ";
			$this->db->query($deleteaccount_company);
			
			
			//DELETE comroleper, comuserexclu, comuserperm, insurancecom, insurancecomaddress, address, insurancecomphone, phone from company_user AS comUser LEFT JOIN company_role_permission AS comroleper ON comroleper.CompanyID = comUser.CompanyID LEFT JOIN company_user_exclusion AS comuserexclu ON comuserexclu.CompanyUserID = comUser.ID LEFT JOIN company_user_permission AS comuserperm ON comuserperm.CompanyUserID = comUser.ID LEFT JOIN insurance_company AS insurancecom ON insurancecom.CompanyID = comUser.CompanyID LEFT JOIN insurance_company_address AS insurancecomaddress ON insurancecomaddress.InsuranceCompanyID = insurancecom.ID LEFT JOIN address AS address ON insurancecomaddress.AddressID = address.ID LEFT JOIN insurance_company_phone_number AS insurancecomphone ON insurancecomphone.InsuranceCompanyID = insurancecom.ID LEFT JOIN phone_number AS phone ON insurancecomphone.PhoneID = phone.ID WHERE comUser.CompanyID IN (1,38,278,279,280,281,282)
			
			
			$deleteaccount_company = "DELETE from ".TABLE_COMPANY_USER." WHERE CompanyID IN ( " . $compids . " ) ";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE from ".TABLE_COMPANY_ACTIVITY." WHERE CompanyID IN (".$compids.") ";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE from ".TABLE_COMPANY_DOCUMENT." WHERE CompanyID IN (".$compids.") ";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE from ".TABLE_COMPANY_ADDRESS." WHERE CompanyID IN (".$compids.")";
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE from ".TABLE_COMPANY_PRESET." WHERE CompanyID IN (".$compids.")";
			$this->db->query($deleteaccount_company);
			
			
			}
			
			
			
			
			
			
			///delete jobs as per client id
			
			$deleteaccount_company = "DELETE jobdoc, jobnote, scenario, scenario1, job, jobbase, expense, e , ja, doc, scope, scopemat, scope_note, slam from ".TABLE_CLIENT." AS cli 
			LEFT JOIN  ".TABLE_COMPANY." AS c  ON cli.CompanyID = c.ID 
			LEFT JOIN ".TABLE_JOB." job ON cli.ID = job.ClientID
			left join ".TABLE_JOB_BASE." jobbase ON job.JobBaseID = jobbase.ID 
			left join expense ON expense.JobBaseEntityID = jobbase.EntityID
			LEFT JOIN scenario ON scenario.JobBaseID = jobbase.ID
			LEFT JOIN scenario scenario1 ON scenario1.JobID = job.ID
			
			left join ".TABLE_ENTITY." e ON e.ID = jobbase.EntityID 
			LEFT JOIN ".TABLE_JOB_ASSIGNMENT." ja ON ja.JobID = job.ID
			LEFT JOIN ".TABLE_JOB_DOCUMENT." jobdoc ON jobdoc.JobID = job.ID
			LEFT JOIN ".TABLE_DOCUMENT." doc ON jobdoc.DocumentID = doc.ID
			LEFT JOIN ".TABLE_JOB_NOTE." jobnote ON jobnote.JobID = job.ID
			LEFT JOIN ".TABLE_SLAM." slam ON slam.JobID = job.ID
			LEFT JOIN scope ON scope.SlamID = slam.ID
			LEFT JOIN scope_material scopemat ON scopemat.ScopeID = scope.ID
			LEFT JOIN scope_note ON scope_note.ScopeID = scope.ID
			
			WHERE c.Owner='".$userid."' ";
			$this->db->query($deleteaccount_company);
			
			///Delete client as per company 
			$deleteaccount_company = "DELETE client, address, client_address FROM ".TABLE_COMPANY." c 
			LEFT JOIN ".TABLE_CLIENT." client on c.ID = client.CompanyID
			LEFT JOIN ".TABLE_CLIENT_ADDRESS." client_address ON client_address.ClientID = client.ID
			LEFT JOIN ".TABLE_ADDRESS." address ON address.ID=client_address.AddressID 
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			
			$deleteaccount_company = "DELETE announce from ".TABLE_COMPANY." c 
			LEFT JOIN ".TABLE_ANNOUCEMENTS." AS announce  ON announce.CompanyID = c.ID 
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			//Deleted job_base.PaymentSettingsID
			$deleteaccount_company = "DELETE jobdoc, jobnote, scenario, scenario1, job, jobbase, expense, e , ja, doc, scope, scopemat, scope_note, slam from ".TABLE_COMPANY." c 
			left join ".TABLE_JOB_BASE." jobbase ON c.PaymentSettingsID = jobbase.PaymentSettingsID
			left join expense ON expense.JobBaseEntityID = jobbase.EntityID
			LEFT JOIN scenario scenario ON scenario.JobBaseID = jobbase.ID
			
			LEFT JOIN ".TABLE_ENTITY." e ON jobbase.EntityID = e.ID
			LEFT JOIN ".TABLE_JOB." job ON jobbase.ID = job.JobBaseID
			LEFT JOIN scenario scenario1 ON scenario1.JobID = job.ID
			LEFT JOIN ".TABLE_JOB_ASSIGNMENT." ja ON ja.JobID = job.ID
			
			LEFT JOIN ".TABLE_JOB_DOCUMENT." jobdoc ON jobdoc.JobID = job.ID
			LEFT JOIN ".TABLE_DOCUMENT." doc ON jobdoc.DocumentID = doc.ID
			LEFT JOIN ".TABLE_JOB_NOTE." jobnote ON jobnote.JobID = job.ID
			LEFT JOIN ".TABLE_SLAM." slam ON slam.JobID = job.ID
			LEFT JOIN scope ON scope.SlamID = slam.ID
			LEFT JOIN scope_material scopemat ON scopemat.ScopeID = scope.ID
			LEFT JOIN scope_note ON scope_note.ScopeID = scope.ID
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
		
			
			$deleteaccount_company = "DELETE invoice from ".TABLE_COMPANY." AS c  
			LEFT JOIN ".TABLE_INVOICE." invoice ON invoice.LocationID = c.ID 
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
		
			
			$deleteaccount_company = "DELETE invoice from ".TABLE_COMPANY." AS c  
			LEFT JOIN ".TABLE_ACCOUNT." a ON a.CompanyID = c.ID 
			LEFT JOIN ".TABLE_INVOICE." invoice ON invoice.Credit = a.Number or invoice.Debit = a.Number
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			

			//, customer 
			$deleteaccount_company = "DELETE misc, customer, paysetting, Comphone_number, phone_number, person_phone, address, person_address, person, phone_number1, c, job_assignment, person_role, person_role1, salesperson, payslitcheck from ".TABLE_PAYMENT_SETTINGS." paysetting 
			LEFT JOIN ".TABLE_COMPANY." AS c  ON paysetting.ID = c.PaymentSettingsID 
			LEFT JOIN ".TABLE_COMPANY_PHONE_NUMBER." Comphone_number ON Comphone_number.CompanyID = c.ID 
			LEFT JOIN ".TABLE_PHONE_NUMBER." phone_number ON phone_number.ID = Comphone_number.PhoneNumberID 
			LEFT JOIN ".TABLE_MISCELLANEOUS." misc ON misc.CompanyID = c.ID 
			LEFT JOIN ".TABLE_CUSTOMER." customer ON paysetting.ID = customer.PaymentSettingsID
			LEFT JOIN ".TABLE_JOB_ASSIGNMENT." job_assignment ON paysetting.ID = job_assignment.PaymentSettingsID
			
			LEFT JOIN ".TABLE_PERSON." person ON paysetting.ID = person.PaymentSettingsID
			LEFT JOIN ".TABLE_PERSON_ADDRESS." person_address ON person_address.PersonID = person.ID
			LEFT JOIN ".TABLE_ADDRESS." address ON address.ID = person_address.AddressID 
			LEFT JOIN ".TABLE_PERSON_PHONE." person_phone ON person_phone.PersonID = person.ID
			LEFT JOIN ".TABLE_PHONE_NUMBER." phone_number1 ON phone_number1.ID=person_phone.PhoneID 
			LEFT JOIN ".TABLE_PERSON_ROLE." person_role ON paysetting.ID=person_role.PaymentSettingID 
			LEFT JOIN ".TABLE_SALESPERSON." salesperson ON paysetting.ID=salesperson.PaymentSettingsID 
			left join ".TABLE_PAYMENT_SPLITCHECK." payslitcheck ON c.ID = payslitcheck.CompanyID 
			LEFT JOIN ".TABLE_PERSON_ROLE." person_role1 ON person.ID=person_role1.PersonID
			WHERE c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			//die();
			
			
			//finally delete user
			$deleteaccount_company = "DELETE uimage, ucode, tasks, task, comact, sales_rep FROM ".TABLE_USER." u 
			LEFT JOIN  ".TABLE_COMPANY_ACTIVITY." AS comact  ON comact.UserID = u.ID 
			LEFT JOIN tasks ON tasks.AssignTo = u.ID 
			LEFT JOIN task ON task.AssignedTo = u.ID 
			LEFT JOIN sales_rep ON sales_rep.UserID = u.ID 
			LEFT JOIN ".TABLE_USER_IMAGE." uimage ON uimage.UserID = u.ID 
			LEFT JOIN ".TABLE_USER_CODE." ucode ON ucode.UserID = u.ID 
			WHERE u.ID='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			// delete user from blog and transfer contect to administrator
			//$phpbbuser = $this->getphpbbuser($User_name);
						
			//$phpbbuserid = $phpbbuser["user_id"];
			
			//if($phpbbuserid !=''){
			   //$this->UpdateUserIdPhpbbuser($phpbbuserid);
			//}	
			
			
			
			
			//finally delete user
			$deleteaccount_company = "DELETE   u FROM ".TABLE_USER." u 
			
			WHERE u.ID='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			
			
			
			
		
			//die();
			
			//$deleteaccount_company = "DELETE c FROM ".TABLE_COMPANY." AS c WHERE c.Owner='".$userid."'";
			//$this->db->query($deleteaccount_company);
			
			
			/* $deleteaccount_company = "DELETE  aa FROM ".TABLE_ACCOUNT." AS a, ".TABLE_ACCOUNT_AUDIT." AS aa, ".TABLE_COMPANY." AS c WHERE aa.AccountID = a.ID AND a.CompanyID = c.ID AND c.Owner='".$userid."'";
			$this->db->query($deleteaccount_company);
			
			
			$deleteaccount_company = "DELETE  a FROM ".TABLE_ACCOUNT." AS a, ".TABLE_ACCOUNT_AUDIT." AS aa, ".TABLE_COMPANY." AS c WHERE aa.AccountID = a.ID AND a.CompanyID = c.ID AND c.Owner='".$userid."'";
   
			$this->db->query($deleteaccount_company);
			
			$deleteaccount_company = "DELETE  c FROM ".TABLE_ACCOUNT." AS a, ".TABLE_ACCOUNT_AUDIT." AS aa, ".TABLE_COMPANY." AS c WHERE aa.AccountID = a.ID AND a.CompanyID = c.ID AND c.Owner='".$userid."'";
   
			$this->db->query($deleteaccount_company); */
			
			
			
			/* $this->db->select('*');
			$this->db->from(TABLE_ACCOUNT);
			$this->db->join(TABLE_ACCOUNT_AUDIT,TABLE_ACCOUNT_AUDIT.'.AccountID = '.TABLE_ACCOUNT.'.ID');
			$this->db->join(TABLE_COMPANY,TABLE_COMPANY.'.ID = '.TABLE_ACCOUNT.'.CompanyID');
			$this->db->where(TABLE_COMPANY.'.Owner',$userid);
			$this->db->delete(array(TABLE_ACCOUNT, TABLE_ACCOUNT_AUDIT, TABLE_COMPANY)); */
			
			
			
			
		}
	
	
	
	
	}
	
	
}

/* End of file cronprice.php */
/* Location: ./application/controllers/cronprice.php */