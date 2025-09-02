<?php if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class UserModel extends CI_Model
{

	function MyModel()
	{

		parent::__construct();

	}

	/**

								  * Function Name - getUsers()

								  * Function Description  -   Get All User Details

								  */

	public function getUsers($offset = '', $num = '', $order_by = '', $postData = null, $skip_groupby_user_id = '')
	{



		$this->db->select("user.ID,companyuser.CompanyID, GROUP_CONCAT(companyuser.CompanyID) as compIds,companyuser.IssuedTo as UserID,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,user.Username,user.CategoryID,user.UserRoleID,business_card_categories.Name as CategoryName,company_role.Name as companyUserRoleName,profile.FirstName,profile.LastName,user.UserEmail, user.SalesRepID ");

		$this->db->from(TABLE_USER . ' AS user');

		//$this->db->join(TABLE_COMPANY_USER.' AS companyuser', 'companyuser.UserID = user.ID', 'left');	

		$this->db->join(TABLE_COMPANY_KEY . ' AS companyuser', 'companyuser.IssuedTo = user.ID', 'left');

		$this->db->join(TABLE_COMPANY . ' AS company', 'company.ID = companyuser.CompanyID', 'left');

		$this->db->join(TABLE_USER_ROLE . ' AS user_role', 'user_role.ID = user.UserRoleID', 'left');

		$this->db->join(TABLE_BUSINESS_CARD_CATEGORIES . ' AS business_card_categories', 'business_card_categories.ID = user.CategoryID', 'left');

		$this->db->join(TABLE_PERSON_ROLE . ' AS person_role', 'companyuser.PersonID = person_role.PersonID and person_role.DeletedBy IS NULL', 'left');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$this->db->join(TABLE_COMPANY_ROLE . ' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');



		if ($skip_groupby_user_id == true) {

			if ($this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR) {

				$whereSearch = "user.ID !='" . $this->session->userdata('user_id') . "'  ";

			} elseif ($this->session->userdata('UserRoleID') == USER_ROLE_JOBCAPPER_SALES_REP) {



				$whereSearch = "( user.ID ='" . $this->session->userdata('user_id') . "' || user.SalesRepID = '" . $this->session->userdata('user_id') . "' ) ";

			} else {

				$whereSearch = "user.ID ='" . $this->session->userdata('user_id') . "'";

			}



		} else {

			$whereSearch = "user.DeletedBy is NULL and user.ID !='" . $this->session->userdata('user_id') . "'  ";

		}





		//$whereSearch.= " and company.ID = '".$this->session->userdata('CompanyID')."'";	

		if ($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess') != true) {



			//$whereSearch.= " and company.ID IN(select CompanyID from ".TABLE_COMPANY_USER." where UserID ='".$this->session->userdata('user_id')."')";



			if ($this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR || $this->session->userdata('CompanyID') == 3) {



			} elseif ($this->session->userdata('UserRoleID') != USER_ROLE_JOBCAPPER_SALES_REP && $skip_groupby_user_id != true) {

				$whereSearch .= " and company.ID = '" . $this->session->userdata('CompanyID') . "'";

			}



		}

		if (isset($postData['username']) && $postData['username'] != "") {

			$whereSearch .= " and user.username like '%" . cleanStr($postData['username']) . "%'";

		}

		if (isset($postData['company']) && $postData['company'] != "") {

			$whereSearch .= " and company.Name like '%" . cleanStr($postData['company']) . "%'";

		}

		if (isset($postData['keyword']) && $postData['keyword'] != "") {

			$whereSearch .= " and  user.Username like  '" . $postData['keyword'] . "%'";

		}

		if (isset($postData['type']) && $postData['type'] != "") {

			$whereSearch .= " and user.UserRoleID = '" . $postData['type'] . "'";

		}

		if (isset($postData['search_date']) && $postData['search_date'] != "") {

			$whereSearch .= " and DATE(user.CreatedAt) like '%" . date($this->config->item('sitedatedbrev'), strtotime($postData['search_date'])) . "'";

		}

		$this->db->where($whereSearch);

		if ($order_by != NULL) {

			$this->db->order_by($order_by[0], $order_by[1]);

		}

		/* if($skip_groupby_user_id!=true)

																	{

																	

																	} */

		$this->db->group_by('user.ID');

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		//echo $this->db->last_query().'<br>'; //die;

		if ($query->num_rows() > 0) {

			return $query->result_array();



		} else {

			return false;

		}

	}





	/**

								  * Function Name - getUsers()

								  * Function Description  -   Get All User Details

								  */

	public function getUsersWithCompanyUser($offset = '', $num = '', $order_by = '', $postData = null, $skip_groupby_user_id = '')
	{



		$this->db->select("user.ID,companyuser.CompanyID, GROUP_CONCAT(companyuser.CompanyID) as compIds,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,user.Username,user.CategoryID,user.UserRoleID,business_card_categories.Name as CategoryName,company_role.Name as companyUserRoleName,profile.FirstName,profile.LastName,user.UserEmail, user.SalesRepID ");

		$this->db->from(TABLE_USER . ' AS user');

		$this->db->join(TABLE_COMPANY_USER . ' AS companyuser', 'companyuser.UserID = user.ID', 'left');

		$this->db->join(TABLE_COMPANY . ' AS company', 'company.ID = companyuser.CompanyID', 'left');

		$this->db->join(TABLE_USER_ROLE . ' AS user_role', 'user_role.ID = user.UserRoleID', 'left');

		$this->db->join(TABLE_BUSINESS_CARD_CATEGORIES . ' AS business_card_categories', 'business_card_categories.ID = user.CategoryID', 'left');

		$this->db->join(TABLE_PERSON_ROLE . ' AS person_role', 'companyuser.PersonID = person_role.PersonID and person_role.DeletedBy IS NULL', 'left');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$this->db->join(TABLE_COMPANY_ROLE . ' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');



		if ($skip_groupby_user_id == true) {

			if ($this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR) {

				$whereSearch = "user.ID !='" . $this->session->userdata('user_id') . "'  ";

			} elseif ($this->session->userdata('UserRoleID') == USER_ROLE_JOBCAPPER_SALES_REP) {



				$whereSearch = "( user.ID ='" . $this->session->userdata('user_id') . "' || user.SalesRepID = '" . $this->session->userdata('user_id') . "' ) ";

			} else {

				$whereSearch = "user.ID ='" . $this->session->userdata('user_id') . "'";

			}



		} else {

			$whereSearch = "user.DeletedBy is NULL and user.ID !='" . $this->session->userdata('user_id') . "'  ";

		}





		//$whereSearch.= " and company.ID = '".$this->session->userdata('CompanyID')."'";	

		if ($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess') != true) {



			//$whereSearch.= " and company.ID IN(select CompanyID from ".TABLE_COMPANY_USER." where UserID ='".$this->session->userdata('user_id')."')";



			if ($this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR || $this->session->userdata('CompanyID') == 3) {



			} elseif ($this->session->userdata('UserRoleID') != USER_ROLE_JOBCAPPER_SALES_REP && $skip_groupby_user_id != true) {

				$whereSearch .= " and company.ID = '" . $this->session->userdata('CompanyID') . "'";

			}



		}

		if (isset($postData['username']) && $postData['username'] != "") {

			$whereSearch .= " and user.username like '%" . cleanStr($postData['username']) . "%'";

		}

		if (isset($postData['company']) && $postData['company'] != "") {

			$whereSearch .= " and company.Name like '%" . cleanStr($postData['company']) . "%'";

		}

		if (isset($postData['keyword']) && $postData['keyword'] != "") {

			$whereSearch .= " and  user.Username like  '" . $postData['keyword'] . "%'";

		}

		if (isset($postData['type']) && $postData['type'] != "") {

			$whereSearch .= " and user.UserRoleID = '" . $postData['type'] . "'";

		}

		if (isset($postData['search_date']) && $postData['search_date'] != "") {

			$whereSearch .= " and DATE(user.CreatedAt) like '%" . date($this->config->item('sitedatedbrev'), strtotime($postData['search_date'])) . "'";

		}

		$this->db->where($whereSearch);

		if ($order_by != NULL) {

			$this->db->order_by($order_by[0], $order_by[1]);

		}

		/* if($skip_groupby_user_id!=true)

																	{

																	

																	} */

		$this->db->group_by('user.ID');

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		//echo $this->db->last_query().'<br>'; //die;

		if ($query->num_rows() > 0) {

			return $query->result_array();



		} else {

			return false;

		}

	}





	public function getCompanyKeyUsers_old($offset = '', $num = '', $order_by = '', $postData = null)
	{

		$this->db->select("user.ID,companyuser.CompanyID,companyuser.UserID,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,user.Username,user.CategoryID,user.UserRoleID,business_card_categories.Name as CategoryName,company_role.Name as companyUserRoleName,profile.FirstName,profile.LastName,user.UserEmail, person_role.CompanyRoleID as CompanyRoleID, companyuser.PersonID as PersonID,company_key.IssuedTo ,company_key.IssuedBy,company_key.ID as CompanyKeyID,user.ID as LoggedUserID,company_key.CompanyPersonRole  ");

		$this->db->from(TABLE_USER . ' AS user');

		$this->db->join(TABLE_COMPANY_USER . ' AS companyuser', 'companyuser.UserID = user.ID', 'left');

		$this->db->join(TABLE_COMPANY . ' AS company', 'company.ID = companyuser.CompanyID', 'left');

		$this->db->join(TABLE_USER_ROLE . ' AS user_role', 'user_role.ID = user.UserRoleID', 'left');

		$this->db->join(TABLE_COMPANY_KEY . ' AS company_key', 'company_key.IssuedTo = user.ID', 'inner');

		$this->db->join(TABLE_PERSON_ROLE . ' AS person_role', 'companyuser.PersonID = person_role.PersonID and person_role.DeletedBy IS NULL', 'left');

		$this->db->join(TABLE_BUSINESS_CARD_CATEGORIES . ' AS business_card_categories', 'business_card_categories.ID = user.CategoryID', 'left');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$this->db->join(TABLE_COMPANY_ROLE . ' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');

		$whereSearch = "user.DeletedBy is NULL and user.ID !='" . $this->session->userdata('user_id') . "'  ";

		//$whereSearch.= " and company.ID = '".$this->session->userdata('CompanyID')."'";	

		if ($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess') != true) {



			//$whereSearch.= " and company.ID IN(select CompanyID from ".TABLE_COMPANY_USER." where UserID ='".$this->session->userdata('user_id')."')";



			if ($this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR || $this->session->userdata('CompanyID') == 3) {



			} else {

				$whereSearch .= " and company.ID = '" . $this->session->userdata('CompanyID') . "'";

			}



		}

		if (isset($postData['username']) && $postData['username'] != "") {

			$whereSearch .= " and user.username like '%" . cleanStr($postData['username']) . "%'";

		}

		if (isset($postData['company']) && $postData['company'] != "") {

			$whereSearch .= " and company.Name like '%" . cleanStr($postData['company']) . "%'";

		}

		if (isset($postData['keyword']) && $postData['keyword'] != "") {

			$whereSearch .= " and  user.Username like  '%" . $postData['keyword'] . "%'";

		}

		if (isset($postData['type']) && $postData['type'] != "") {

			$whereSearch .= " and user.UserRoleID = '" . $postData['type'] . "'";

		}

		if (isset($postData['search_date']) && $postData['search_date'] != "") {

			$whereSearch .= " and DATE(user.CreatedAt) like '%" . date($this->config->item('sitedatedbrev'), strtotime($postData['search_date'])) . "'";

		}

		$this->db->where($whereSearch);

		if ($order_by != NULL) {

			$this->db->order_by($order_by[0], $order_by[1]);

		}

		$this->db->group_by('user.ID');

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		//echo $this->db->last_query(); die;

		if ($query->num_rows() > 0) {

			return $query->result_array();



		} else {

			return false;

		}

	}





	public function getCompanyKeyUsers($offset = '', $num = '', $order_by = '', $postData = null, $companyid = '')
	{

		$this->db->select("user.ID,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,user.Username,user.CategoryID,user.UserRoleID,business_card_categories.Name as CategoryName,company_role.Name as companyUserRoleName,profile.FirstName,profile.LastName,user.UserEmail, person_role.CompanyRoleID as CompanyRoleID, company_key.IssuedTo,company_key.PersonID as PersonID ,company_key.IssuedBy,company_key.ID as CompanyKeyID,user.ID as LoggedUserID,company_key.CompanyPersonRole  ");

		$this->db->from(TABLE_USER . ' AS user');

		$this->db->join(TABLE_COMPANY_KEY . ' AS company_key', 'company_key.IssuedTo = user.ID', 'inner');

		$this->db->join(TABLE_COMPANY . ' AS company', 'company.ID = company_key.CompanyID', 'left');

		$this->db->join(TABLE_USER_ROLE . ' AS user_role', 'user_role.ID = user.UserRoleID', 'left');

		$this->db->join(TABLE_PERSON_ROLE . ' AS person_role', 'company_key.PersonID = person_role.PersonID and person_role.DeletedBy IS NULL', 'left');

		$this->db->join(TABLE_BUSINESS_CARD_CATEGORIES . ' AS business_card_categories', 'business_card_categories.ID = user.CategoryID', 'left');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$this->db->join(TABLE_COMPANY_ROLE . ' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');

		$whereSearch = "user.DeletedBy is NULL and user.ID !='" . $this->session->userdata('user_id') . "'  ";

		if ($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess') != true) {

			if (isset($companyid) && $companyid != '') {

				$whereSearch .= " and company.ID = '" . $companyid . "'";

			} elseif ($this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR || $this->session->userdata('CompanyID') == 3) {



			} else {

				$whereSearch .= " and company.ID = '" . $this->session->userdata('CompanyID') . "'";

			}



		}

		if (isset($postData['username']) && $postData['username'] != "") {

			$whereSearch .= " and user.username like '%" . cleanStr($postData['username']) . "%'";

		}

		if (isset($postData['company']) && $postData['company'] != "") {

			$whereSearch .= " and company.Name like '%" . cleanStr($postData['company']) . "%'";

		}

		if (isset($postData['keyword']) && $postData['keyword'] != "") {

			$whereSearch .= " and  user.Username like  '%" . $postData['keyword'] . "%'";

		}

		if (isset($postData['type']) && $postData['type'] != "") {

			$whereSearch .= " and user.UserRoleID = '" . $postData['type'] . "'";

		}

		if (isset($postData['search_date']) && $postData['search_date'] != "") {

			$whereSearch .= " and DATE(user.CreatedAt) like '%" . date($this->config->item('sitedatedbrev'), strtotime($postData['search_date'])) . "'";

		}

		$this->db->where($whereSearch);

		if ($order_by != NULL) {

			$this->db->order_by($order_by[0], $order_by[1]);

		}

		$this->db->group_by('user.ID');

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		//echo $this->db->last_query(); //die;

		if ($query->num_rows() > 0) {

			return $query->result_array();



		} else {

			return false;

		}

	}



	/**

								  * Function Name - getCompanyKeyWithUsers()

								  * Function Description  -   Get All User Details

								  */

	public function getCompanyKeyWithUsers($offset = '', $num = '', $order_by = '', $postData = null, $companyid = '')
	{

		$this->db->select("user.ID,user_role.Name as UserRole,company_key.CreatedAt,user.Username,user.CategoryID,user.UserRoleID,company_role.Name as companyUserRoleName,profile.FirstName,profile.LastName,user.UserEmail, person_role.CompanyRoleID as CompanyRoleID, company_key.status,company_key.Access,company_key.IssuedTo,company_key.PersonID as PersonID , company_key.CompanyID as CompanyID ,company_key.IssuedBy,company_key.ID as CompanyKeyID,user.ID as LoggedUserID,company_key.CompanyPersonRole  ");

		$this->db->from(TABLE_COMPANY_KEY . ' AS company_key');

		$this->db->join(TABLE_USER . ' AS user', 'company_key.IssuedTo = user.ID', 'left');

		$this->db->join(TABLE_USER_ROLE . ' AS user_role', 'user_role.ID = user.UserRoleID', 'left');

		$this->db->join(TABLE_PERSON_ROLE . ' AS person_role', 'company_key.PersonID = person_role.PersonID', 'left');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$this->db->join(TABLE_COMPANY_ROLE . ' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');



		$whereSearch = "company_key.KeyOwner = '" . $this->session->userdata('user_id') . "' ";



		if ($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess') != true) {

			if (isset($companyid) && $companyid != '') {

				$whereSearch .= " and company_key.CompanyID = '" . $companyid . "'";

			} elseif ($this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR || $this->session->userdata('CompanyID') == 3) {



			} else {

				$whereSearch .= " and company_key.CompanyID = '" . $this->session->userdata('CompanyID') . "'";

			}



		}

		if (isset($postData['username']) && $postData['username'] != "") {

			$whereSearch .= " and user.username like '%" . cleanStr($postData['username']) . "%'";

		}

		if (isset($postData['company']) && $postData['company'] != "") {

			$whereSearch .= " and company.Name like '%" . cleanStr($postData['company']) . "%'";

		}

		if (isset($postData['keyword']) && $postData['keyword'] != "") {

			$whereSearch .= " and  user.Username like  '%" . $postData['keyword'] . "%'";

		}

		if (isset($postData['type']) && $postData['type'] != "") {

			$whereSearch .= " and user.UserRoleID = '" . $postData['type'] . "'";

		}

		if (isset($postData['search_date']) && $postData['search_date'] != "") {

			$whereSearch .= " and DATE(user.CreatedAt) like '%" . date($this->config->item('sitedatedbrev'), strtotime($postData['search_date'])) . "'";

		}



		//$whereSearch.=  " and company_key.Status = '1' ";





		$this->db->where($whereSearch);

		if ($order_by != NULL) {

			$this->db->order_by($order_by[0], $order_by[1]);

		}

		$this->db->group_by('company_key.IssuedTo');

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		//echo $this->db->last_query(); //die;

		if ($query->num_rows() > 0) {

			return $query->result_array();



		} else {

			return false;

		}

	}









	/**

								  * Function Name - getMyKeys()

								  * Function Description  -   Get All User Details

								  */

	public function getMyKeys($offset = '', $num = '', $order_by = '', $postData = null, $userid = '')
	{

		$this->db->select("user.ID,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,user.Username,user.CategoryID,user.UserRoleID,business_card_categories.Name as CategoryName,company_role.Name as companyUserRoleName,profile.FirstName,profile.LastName,user.UserEmail, person_role.CompanyRoleID as CompanyRoleID, company_key.IssuedTo,company_key.PersonID as PersonID ,company_key.IssuedBy,company_key.ID as CompanyKeyID,user.ID as LoggedUserID,company_key.CompanyPersonRole  ");

		$this->db->from(TABLE_USER . ' AS user');

		$this->db->join(TABLE_COMPANY_KEY . ' AS company_key', 'company_key.IssuedTo = user.ID', 'inner');

		//$this->db->join(TABLE_COMPANY_USER.' AS companyuser', 'companyuser.UserID = user.ID', 'left');	

		$this->db->join(TABLE_COMPANY . ' AS company', 'company.ID = company_key.CompanyID', 'left');

		$this->db->join(TABLE_USER_ROLE . ' AS user_role', 'user_role.ID = user.UserRoleID', 'left');



		$this->db->join(TABLE_PERSON_ROLE . ' AS person_role', 'company_key.PersonID = person_role.PersonID and person_role.DeletedBy IS NULL', 'left');

		$this->db->join(TABLE_BUSINESS_CARD_CATEGORIES . ' AS business_card_categories', 'business_card_categories.ID = user.CategoryID', 'left');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$this->db->join(TABLE_COMPANY_ROLE . ' AS company_role', 'company_role.ID = company_key.CompanyPersonRole', 'left');

		$whereSearch = "user.DeletedBy is NULL ";

		//$whereSearch.= " and company.ID = '".$this->session->userdata('CompanyID')."'";	

		if (isset($userid) && $userid != '') {

			$whereSearch .= " and company_key.IssuedTo = '" . $userid . "'";

		}

		if (isset($postData['username']) && $postData['username'] != "") {

			$whereSearch .= " and user.username like '%" . cleanStr($postData['username']) . "%'";

		}

		if (isset($postData['company']) && $postData['company'] != "") {

			$whereSearch .= " and company.Name like '%" . cleanStr($postData['company']) . "%'";

		}

		if (isset($postData['keyword']) && $postData['keyword'] != "") {

			$whereSearch .= " and  user.Username like  '%" . $postData['keyword'] . "%'";

		}

		if (isset($postData['type']) && $postData['type'] != "") {

			$whereSearch .= " and user.UserRoleID = '" . $postData['type'] . "'";

		}

		if (isset($postData['search_date']) && $postData['search_date'] != "") {

			$whereSearch .= " and DATE(user.CreatedAt) like '%" . date($this->config->item('sitedatedbrev'), strtotime($postData['search_date'])) . "'";

		}

		$this->db->where($whereSearch);

		if ($order_by != NULL) {

			$this->db->order_by($order_by[0], $order_by[1]);

		}

		$this->db->group_by('user.ID');

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		//echo $this->db->last_query(); die;

		if ($query->num_rows() > 0) {

			return $query->result_array();



		} else {

			return false;

		}

	}





	/**

								  * Function Name - getCompanies()

								  * Function Description  -   get company details

								  */

	public function getCompanies()
	{

		// if ($this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID') == USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID') == USER_ROLE_PROFESSIONAL_USER) {
		// 	$adminRoleAccess = true;
		// 	$this->session->set_userdata('adminRoleAccess', $adminRoleAccess);
		// }
		
		$this->db->select("company.ID,company.Name");

		$this->db->from(TABLE_COMPANY . ' AS company');

		$this->db->join(TABLE_COMPANY_USER . ' AS companyuser', 'companyuser.CompanyID = company.ID', 'left');

		$whereSearch = "company.DeletedBy is NULL   ";

		if ($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess') != true) {

			//$whereSearch.= " and company.ID IN(".$this->session->userdata('CompanyID').") ";

			$whereSearch .= " and company.Owner = '" . $this->session->userdata('user_id') . "'";

		}

		$this->db->where($whereSearch);

		if ($order_by != NULL) {

			$this->db->order_by($order_by[0], $order_by[1]);

		}

		$this->db->group_by('company.ID');

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}

	/**

								  * Function Name - updaterecord()

								  * Function Description  -   Update User Details

								  */

	public function updaterecord($table, $columns, $where)
	{

		$this->db->where($where);

		$result = $this->db->update($table, $columns);

	}

	/**

								  * Function Name - save()

								  * Function Description  -   Save User Details

								  */

	public function save($table, $columns = array(), $where = NULL, $id = NULL)
	{

		if ($id) {

			$this->db->where($where, $id);

			$result = $this->db->update($table, $columns);

		} else {

			$result = $this->db->insert($table, $columns);

		}

		if ($result) {

			if (!$id)

				return $this->db->insert_id();
			else

				return TRUE;

		} else

			return FALSE;

	}

	// get multiple records	

	public function getRecords($table, $where = NULL, $order_by = NULL, $num = NULL, $offset = NULL, $search = NULL)
	{

		$this->db->select('*');

		if ($where != NULL) {

			$this->db->where($where);

		}

		if ($search != NULL) {

			$this->db->like($search[0], $search[1]);

		}

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		if ($order_by) {

			$this->db->order_by($order_by[0], $order_by[1]);

		} else {

		}

		$query = $this->db->get($table);

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}



	/********************

								   * Get Account List according to company of a user

								  *********************/



	function getAccountlist($tablename, $select, $where)
	{

		$this->db->select($select);

		$this->db->from($tablename);

		$this->db->where($where);

		$query = $this->db->get();

		$accountList = $query->result_array();

		//  echo $this->db->last_query(); die;

		if (!empty($accountList)) {

			return $accountList;

		} else {

			return false;

		}

	}

	// get a single record



	public function getRecord($table, $where = NULL, $order_by = NULL, $num = NULL, $offset = NULL, $search = NULL)
	{

		$this->db->select('*');

		if ($where != NULL) {

			$this->db->where($where);

		}

		if ($search != NULL) {

			$this->db->like($search[0], $search[1]);

		}

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		if ($order_by) {

			$this->db->order_by($order_by[0], $order_by[1]);

		} else {

		}

		$query = $this->db->get($table);

		if ($query->num_rows() > 0) {

			return $query->row();

		} else {

			return false;

		}

	}

	// Delete Records

	public function deleteRecord($table, $where = array())
	{

		$this->db->where($where);

		$res = $this->db->delete($table);

		if ($res)

			return TRUE;
		else

			return FALSE;

	}



	public function checkUniqueIdForUpdate($table, $where = array())
	{

		$this->db->select('*');

		$this->db->where($where);

		$query = $this->db->get($table);

		if ($query->num_rows() > 0) {

			return true;

		} else {

			return false;

		}

	}

	##Check Records already Exists or not

	public function checkRecord($table, $where = array())
	{

		$this->db->select('*');

		$this->db->where($where);

		$query = $this->db->get($table);

		if ($query->num_rows() > 0) {

			return TRUE;

		} else {

			return FALSE;

		}

	}

	/**

								  * Function Name - getUserDetail()

								  * Function Description  -   Get User Detail

								  */

	public function getUserDetail($userid = null)
	{

		$this->db->select("profile.ID as ProfileID,profile.CustomLine,profile.ProfileImage ,user.ID, user.CategoryID,profile.ProfileImage,user.UserRoleID, user.Status as UserStatus, user.Password, user.CreatedBy, user.UpdatedBy  ,user.UserEmail,companyuser.CompanyID,companyuser.UserID,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,person.ID as PersonID,person_role.CompanyRoleID, user.Username,	profile.Facebook,profile.GooglePlus,profile.ProfileCategories,profile.ProfileCategoriesCustom,profile.Twitter,profile.LinkedIn,profile.DriverLicenseState,profile.Website,profile.Gender,profile.Resume,profile.Biography,profile.Status,profile.Address,profile.FirstName,profile.LastName,person.EmailAddress,profile.BusinessName,profile.IsName,profile.Software_Exp,user.ID as userID,profile.PublicProfile");

		$this->db->from(TABLE_USER . ' AS user');

		$this->db->join(TABLE_COMPANY_USER . ' AS companyuser', 'companyuser.UserID = user.ID', 'left');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$this->db->join(TABLE_PERSON . ' AS person', 'companyuser.PersonID = person.ID', 'left');
		$this->db->join(TABLE_COMPANY . ' AS company', 'company.ID = companyuser.CompanyID', 'left');

		$this->db->join(TABLE_USER_ROLE . ' AS user_role', 'user_role.ID = user.UserRoleID', 'left');

		$this->db->join(TABLE_PERSON_ROLE . ' AS person_role', 'person_role.PersonID = companyuser.PersonID', 'left');

		//$whereSearch = "user.DeletedBy is NULL ";

		if ($this->input->get('profileId')) {

			//$whereSearch = "profile.ID = ".$userid;

			$whereSearch = "user.DeletedBy is NULL and profile.ID = " . $userid;

		} else {

			$whereSearch = "user.DeletedBy is NULL and user.ID = " . $userid;

		}

		$this->db->where($whereSearch);

		$this->db->group_by('user.ID');

		$query = $this->db->get();

		//echo $this->db->last_query();die;

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}





	/**

								  * Function Name - getSalesRep()

								  * Function Description  -   Get User Detail

								  */

	public function getSalesRep()
	{

		$this->db->select("user.ID,user.CategoryID,user.UserRoleID,user.UserEmail,user.CreatedAt,user.Username,user.ID as salesrepid");



		//$this->db->from(TABLE_SALES_REP_JOBCAPPER.' AS salesrep');

		//$this->db->join(TABLE_USER.' AS user', 'user.ID = salesrep.UserID', 'left');

		$this->db->from(TABLE_USER . ' AS user');

		//$whereSearch = "user.DeletedBy is NULL ";



		$whereSearch = "user.DeletedBy is NULL and user.UserRoleID =  '" . USER_ROLE_JOBCAPPER_SALES_REP . "' ";



		$this->db->where($whereSearch);

		//$this->db->group_by('user.ID'); 

		$query = $this->db->get();

		//echo $this->db->last_query();die;

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}





	/**

								  * Function Name - getUserInformation()

								  * Function Description  -   Get User getUserInformation

								  */



	public function getUserInformationByUserID($userid = null)
	{

		$this->db->select("profile.ID as ProfileID,user.ID,profile.ProfileImage,user.UserRoleID,user.UserEmail,user.CreatedAt,user.Username,profile.FirstName,profile.LastName");

		$this->db->from(TABLE_USER . ' AS user');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$whereSearch = "user.DeletedBy is NULL and user.ID = " . $userid;

		$this->db->where($whereSearch);

		$query = $this->db->get();

		//echo $this->db->last_query()."<br>";

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}



	/**

								  * Function Name - getUserRowByUserID()

								  * Function Description  -   Get User getUserInformation

								  */



	public function getUserRowByUserID($userid = null)
	{

		$this->db->select("profile.ID as ProfileID,user.ID,profile.ProfileImage,user.UserRoleID,user.UserEmail,user.CreatedAt,user.Username,profile.FirstName,profile.LastName");

		$this->db->from(TABLE_USER . ' AS user');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$whereSearch = "user.DeletedBy is NULL and user.ID = '" . $userid . "'";

		$this->db->where($whereSearch);

		$query = $this->db->get();

		//echo $this->db->last_query() . "<br>";


		//if ($query->num_rows() > 0) {
		if ($query->num_rows() > 0) {

			return $query->first_row('array');

		} else {

			return false;

		}

	}



	/**

								  * Function Name - getUserRowByUserID()

								  * Function Description  -   Get User getUserInformation

								  */



	public function getUserPersonInfoByUserID($userid = null)
	{

		$this->db->select("profile.ID as ProfileID,user.ID,profile.ProfileImage,user.UserRoleID,user.UserEmail,user.CreatedAt,user.Username,profile.FirstName,profile.LastName,person.ID as PersonID");

		$this->db->from(TABLE_USER . ' AS user');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$this->db->join(TABLE_COMPANY_USER . ' AS companyuser', 'companyuser.UserID = user.ID', 'left');

		$this->db->join(TABLE_PERSON . ' AS person', 'companyuser.PersonID = person.ID', 'left');

		$whereSearch = "user.DeletedBy is NULL and user.ID = '" . $userid . "'";

		if ($companyId != "") {

			$whereSearch .= " and (person.DeletedBy is NULL and person.COmpanyID = '" . $companyId . "'";

		}



		$this->db->where($whereSearch);

		$query = $this->db->get();

		//echo $this->db->last_query();die;

		if ($query->num_rows() > 0) {

			return $query->first_row('array');

		} else {

			return false;

		}

	}



	/**

								  * Function Name - UserProfilePics()

								  * Function Description  -   Get User Profile Pics

								  */



	public function UserProfilePics($userid = null)
	{

		$this->db->select("user_image.ID,user_image.Name,user_image.Filepath");

		$this->db->from(TABLE_USER_IMAGE . ' AS user_image');

		$whereSearch = "user_image.DeletedBy is NULL and  user_image.UserID = " . $userid;

		$this->db->where($whereSearch);

		$query = $this->db->get();

		//echo $this->db->last_query()."<br>";

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}



	/**

								  * Function Name - UserDefaultProfilePic()

								  * Function Description  -   Get User Profile Pics

								  */



	public function UserDefaultProfilePic($profileImageID = '')
	{

		$this->db->select("user_image.ID,user_image.Name,user_image.Filepath");

		$this->db->from(TABLE_USER_IMAGE . ' AS user_image');

		$whereSearch = "user_image.DeletedBy is NULL and  user_image.ID = '" . $profileImageID . "'";

		$this->db->where($whereSearch);

		$query = $this->db->get();

		//echo $this->db->last_query()."<br>";

		if ($query->num_rows() > 0) {

			return $query->first_row('array');

		} else {

			return false;

		}

	}

	/**

								  * Function Name - getFeatureImage()

								  * Function Description  -   Get Pics Path

								  */

	public function getFeatureImage($id = null)
	{

		$this->db->select("user_image.ID,user_image.Name,user_image.Filepath");

		$this->db->from(TABLE_USER_IMAGE . ' AS user_image');

		$whereSearch = "user_image.DeletedBy is NULL and  user_image.ID = " . $id;

		$this->db->where($whereSearch);

		$query = $this->db->get();

		if ($query->num_rows() > 0) {

			return $query->result();

		} else {

			return false;

		}

	}

	/**

								  * Function Name - addUserPermission()

								  * Function Description  -   Get User Detail

								  */

	public function updateSelectedImage($id = null)
	{

		$UserId = $this->session->userdata('user_id');

		if ($id != NULL && $id != '') {

			$this->db->query("update profile  set `ProfileImage` = '" . $id . "' WHERE UserID = '" . $UserId . "'");

			return true;

		}

	}



	/**

								  * Function Name - getCompanyUser()

								  * Function Description  -   Get User Detail

								  */

	public function getCompanyUser($userid = null, $company_id = '')
	{

		$this->db->select("companyuser.ID,companyuser.UserID,companyuser.CompanyID");

		$this->db->from(TABLE_COMPANY_USER . ' AS companyuser');

		$whereSearch = "companyuser.UserID = " . $userid;



		$this->db->where($whereSearch);

		$query = $this->db->get();

		//echo $this->db->last_query()."<br>";

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}



	/**

								  * Function Name - getUserCompanies()

								  * Function Description  -   Get User Detail

								  */

	public function getUserCompanies($userid = null, $company_id = '')
	{

		$this->db->select("companyuser.ID,companyuser.UserID,GROUP_CONCAT(companyuser.CompanyID) as compIds");

		$this->db->from(TABLE_COMPANY_USER . ' AS companyuser');

		$whereSearch = "companyuser.UserID = " . $userid;



		$this->db->where($whereSearch);

		$query = $this->db->get();

		//echo $this->db->last_query()."<br>";

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}





	/**

								  * Function Name - checkPermission()

								  * Function Description  -   Get User Detail

								  */

	public function checkPermission()
	{

		if ($this->session->userdata('UserRoleID') != 1) {

			redirect("dashboard/nopermisson");

		}

	}

	/**

								  * Function Name - addUserPermission()

								  * Function Description  -   Get User Detail

								  */

	public function addUserPermission($user_id = null, $module = '')
	{

		if ($user_id != NULL && $user_id != '' && $module != '') {

			$this->db->query("update user_role_privileges  set `UserID` = concat(UserID,',','" . $user_id . "') where Not  find_in_set('" . $user_id . "', UserID) and Module = '" . $module . "'");

		}

	}

	/**

								  * Function Name - removeUserPermission()

								  * Function Description  -   Get User Detail

								  */



	public function removeUserPermission($user_id = null, $module = '')
	{

		if ($user_id != NULL && $user_id != '' && $module != '') {

			$this->db->query("update user_role_privileges

						SET UserID=TRIM(BOTH ',' from (select replace(CONCAT(',',UserID,','), '," . $user_id . ",', ',')))

  where find_in_set('" . $user_id . "', UserID) and Module = '" . $module . "'");

		}



	}

	/**

								  * Function Name - searchUser()

								  * Function Description  -   Get All User Details With Searching 

								  */



	public function searchUser($postData, $offset = '', $num = '')
	{

		$this->db->select("user.ID as UserID,user.Username,");

		$this->db->from(TABLE_USER . ' AS user');

		$whereSearch = "user.DeletedBy is NULL ";

		if ($this->session->userdata('UserRoleID') != USER_ROLE_ADMINISTRATOR) {

			$whereSearch .= " and company.ID IN(select CompanyID from " . TABLE_COMPANY_USER . " where UserID ='" . $this->session->userdata('user_id') . "')";

		}

		if (isset($postData['name']) && $postData['name'] != "") {

			$whereSearch .= " and user.Username like '" . $postData['name'] . "%'";

		}



		$this->db->where($whereSearch);

		//$this->db->where( array('user.DeletedBy'=>NULL) );

		if ($order_by != NULL) {

			$this->db->order_by($order_by[0], $order_by[1]);

		}

		$this->db->group_by('user.ID');

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}

	/**

								  * Function Name - getPrivilegesPermission()

								  * Function Description  -   Get Privileges Permission according to user Role

								  */

	public function getPrivilegesPermission($UserRoleID = '')
	{

		$UserPermission = array();

		$privileges = $this->db->query("SELECT id FROM `user_role_privileges` Where Module ='Privileges'");

		$count = $privileges->num_rows();

		if ($count > 0) {

			$privileges = $privileges->result_array();

			foreach ($privileges as $privilege) {

				$UserPermission[] = $privilege['Module'];

			}

		}

		return $UserPermission;

	}

	/**

								  * Function Name - getPersonAddress()

								  * Function Description  -   Get All Companies Address

								  */

	public function getPersonAddress($PersonID = '', $order_by = '')
	{

		$this->db->select("*");

		$this->db->from(TABLE_ADDRESS . ' AS address');

		$this->db->join(TABLE_PERSON_ADDRESS . ' AS person_address', 'person_address.AddressID = address.ID', 'inner');

		$this->db->where(array('person_address.PersonID' => $PersonID, 'address.DeletedBy' => NULL));

		if ($order_by != NULL) {

			$this->db->order_by($order_by[0], $order_by[1]);

		}

		$query = $this->db->get();

		//echo $this->db->last_query();die;

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}



	/**

								  * Function Name - checkCompanyUser()	

								  *Function Description - Check user data exist or not

								  */

	public function checkCompanyUser($uID = '')
	{

		$this->db->select("*");

		$this->db->from(TABLE_COMPANY_USER . ' AS company_user');

		$whereSearch = "company_user.UserID = '" . $uID . "'";

		$this->db->where($whereSearch);

		$query = $this->db->get();

		return $query->num_rows();

	}





	/**	* Function Name - checkCompanyUserInfo()

								  *Function Description - Check Company User Information

								  */

	public function checkCompanyUserInfo($uID = '')
	{

		$this->db->select("ID,PersonID, CompanyID,UserID");

		$this->db->from(TABLE_COMPANY_USER . ' AS company_user');

		$whereSearch = "company_user.UserID = '" . $uID . "'";

		$this->db->where($whereSearch);

		$query = $this->db->get();

		return $query->first_row('array');

	}





	/**

								  * Function Name - isUserUniqueByUsername()

								  * Function Description  -   check unique username

								  */

	public function isUserUniqueByUsername()
	{

		$username = $this->input->post('username');

		$userid = $this->input->post('user_id');

		if ($userid != '') {

			$where = "Username = '" . $username . "' AND ID not in ($userid)";

		} else {

			$where = "`Username` = '" . $username . "'";

		}

		$this->db->select('*');

		$this->db->where($where);

		$query = $this->db->get(TABLE_USER);

		if ($query->num_rows() > 0) {

			echo 'true';

		} else {

			echo 'false';

		}

	}

	/**

								  * Function Name - isUserUniqueByUserEmail()

								  * Function Description  -   check unique email address

								  */

	public function isUserUniqueByUserEmail()
	{

		$emailaddress = $this->input->post('emailaddress');

		$userid = $this->input->post('user_id');

		if ($userid != '') {

			$where = "UserEmail = '" . $emailaddress . "' AND ID not in ($userid)";

		} else {

			$where = "`UserEmail` = '" . $emailaddress . "'";

		}

		$this->db->select('*');

		$this->db->where($where);

		$query = $this->db->get(TABLE_USER);

		if ($query->num_rows() > 0) {

			echo 'true';

		} else {

			echo 'false';

		}

	}



	/**

								   * Function Name - getUsersScript()

								   * Function Description  -   getUsersScript

								   */

	public function getUsersScript($offset = '', $num = '', $order_by = '', $postData = null)
	{

		$this->db->select("user.ID,companyuser.CompanyID,companyuser.UserID,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,user.Username,user.CategoryID,user.UserRoleID,business_card_categories.Name as CategoryName,profile.FirstName, profile.LastName,company_role.Name as companyUserRoleName,

		CONCAT(profile.FirstName, ' ', profile.LastName) AS ProfileName,company_location.ID as CompanyLocationID,phone_number.AreaCode,phone_number.Number,person_role.CompanyRoleID

		", false);

		$this->db->from(TABLE_USER . ' AS user');

		$this->db->join(TABLE_COMPANY_USER . ' AS companyuser', 'companyuser.UserID = user.ID', 'left');

		$this->db->join(TABLE_PERSON . ' AS person', 'companyuser.PersonID = person.ID', 'left');



		$this->db->join(TABLE_PERSON_PHONE . ' AS person_phone', 'person_phone.PersonID = person.ID', 'left');

		$this->db->join(TABLE_PHONE_NUMBER . ' AS phone_number', 'person_phone.PhoneID = phone_number.ID', 'left');

		$this->db->join(TABLE_COMPANY . ' AS company', 'company.ID = companyuser.CompanyID', 'left');

		$this->db->join(TABLE_COMPANY_ADDRESS . ' AS company_location', 'company.ID = company_location.CompanyID', 'left');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$this->db->join(TABLE_USER_ROLE . ' AS user_role', 'user_role.ID = user.UserRoleID', 'left');

		$this->db->join(TABLE_BUSINESS_CARD_CATEGORIES . ' AS business_card_categories', 'business_card_categories.ID = user.CategoryID', 'left');

		$this->db->join(TABLE_PERSON_ROLE . ' AS person_role', 'companyuser.PersonID = person_role.PersonID and person_role.DeletedBy IS NULL', 'left');

		$this->db->join(TABLE_COMPANY_ROLE . ' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');

		$whereSearch = "user.DeletedBy is NULL ";

		$this->db->where($whereSearch);

		if ($order_by != NULL) {

			$this->db->order_by($order_by[0], $order_by[1]);

		}

		$this->db->group_by('user.ID');

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}



	/**

								  * Function Name - getUsersScript()

								  * Function Description  -   getUsersScript

								  */

	public function UserDetailForBusinessCard($user_id = '')
	{

		$this->db->select("user.ID,companyuser.CompanyID,companyuser.UserID,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,user.Username,user.CategoryID,user.UserRoleID,business_card_categories.Name as CategoryName,profile.FirstName, profile.LastName,company_role.Name as companyUserRoleName,

		CONCAT(profile.FirstName, ' ', profile.LastName) AS ProfileName,company_location.ID as CompanyLocationID,phone_number.AreaCode,phone_number.Number,person_role.CompanyRoleID

		", false);

		$this->db->from(TABLE_USER . ' AS user');

		$this->db->join(TABLE_COMPANY_USER . ' AS companyuser', 'companyuser.UserID = user.ID', 'left');

		$this->db->join(TABLE_PERSON . ' AS person', 'companyuser.PersonID = person.ID', 'left');



		$this->db->join(TABLE_PERSON_PHONE . ' AS person_phone', 'person_phone.PersonID = person.ID', 'left');

		$this->db->join(TABLE_PHONE_NUMBER . ' AS phone_number', 'person_phone.PhoneID = phone_number.ID', 'left');

		$this->db->join(TABLE_COMPANY . ' AS company', 'company.ID = companyuser.CompanyID', 'left');

		$this->db->join(TABLE_COMPANY_ADDRESS . ' AS company_location', 'company.ID = company_location.CompanyID', 'left');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');

		$this->db->join(TABLE_USER_ROLE . ' AS user_role', 'user_role.ID = user.UserRoleID', 'left');

		$this->db->join(TABLE_BUSINESS_CARD_CATEGORIES . ' AS business_card_categories', 'business_card_categories.ID = user.CategoryID', 'left');

		$this->db->join(TABLE_PERSON_ROLE . ' AS person_role', 'companyuser.PersonID = person_role.PersonID and person_role.DeletedBy IS NULL', 'left');

		$this->db->join(TABLE_COMPANY_ROLE . ' AS company_role', 'company_role.ID = person_role.CompanyRoleID', 'left');

		$whereSearch = "user.DeletedBy is NULL and user.ID = '" . $user_id . "' ";

		$this->db->where($whereSearch);

		if ($order_by != NULL) {

			$this->db->order_by($order_by[0], $order_by[1]);

		}

		$this->db->group_by('user.ID');

		if ($num != NULL || $offset != NULL) {

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		if ($query->num_rows() > 0) {

			return $query->first_row('array');

		} else {

			return false;

		}

	}



	/**

								  * Function Name - getProfileCategories()

								  * Function Description  -   Show Default Profile Categories

								  */

	public function getProfileCategories()
	{

		$this->db->select("pc.*,t.Label as business_icon");

		$this->db->from(TABLE_PROFILE_CATEGORIES . ' AS pc');

		$this->db->join('trade AS t', 'pc.Trade_ID = t.ID', 'left');

		$this->db->order_by('Parent', 'asc');

		$query = $this->db->get();

		//echo $this->db->last_query();

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}



	}



	/**

								  * Function Name - getProfileCategories()

								  * Function Description  -   Show Default Profile Categories

								  */

	public function getProfileSubCategories()
	{





		$sql = "select * from (SELECT `pc`.`Parent`, `t`.`Label` as Label, `t`.`Name` FROM (" . DBNAME . '.' . TABLE_PROFILE_CATEGORIES . " AS pc) INNER JOIN " . DBNAME . ".trade AS t ON `pc`.`Trade_ID` = `t`.`ID` WHERE `pc`.`Parent` != 0 UNION SELECT '100' as Parent, `tt`.`Label` as Label, `tt`.`Name` FROM (" . DBNAMELEAD . ".trade AS tt) ) as unionTable";



		$query = $this->db->query($sql);



		//echo $this->db->last_query();

		if ($query->num_rows() > 0) {



			return $query->result_array();

		} else {

			return false;

		}



	}



	/**

								  * Function Name - ProfileBusinessCard()

								  * Function Description  -   Show Default Profile Categories

								  */

	public function ProfileBusinessCard($profileID = '')
	{

		$this->db->select("profile.ID as ProfileID,profile.FirstName, profile.LastName,

		phonenumber.AreaCode,phonenumber.Number,address.AddressLine1,address.AddressLine2,address.AddressType,address.City,address.State,address.Zip,profile.CompanyName", false);

		$this->db->from(TABLE_PROFILE . " as profile");

		$this->db->join(TABLE_USER . ' AS user', 'profile.UserID = user.ID', 'inner');

		$this->db->join(TABLE_BUSINESS_CARD_NETWORK . ' AS bcn', 'bcn.ProfileID = profile.ID', 'left');

		$this->db->join(TABLE_PHONE_NUMBER . ' AS phonenumber', 'phonenumber.ID = profile.PrimaryPhone and phonenumber.DeletedBy IS NULL', 'left');

		$this->db->join(TABLE_ADDRESS . ' AS address', 'address.ID = profile.PrimaryAddress and address.DeletedBy IS NULL', 'left');

		$whereSearch = "user.DeletedBy is NULL and profile.ID = '" . $profileID . "' ";

		$this->db->where($whereSearch);

		$query = $this->db->get();

		//echo $this->db->last_query();die;

		if ($query->num_rows() > 0) {

			return $query->first_row('array');

		} else {

			return false;

		}



	}

	/**

								  * Function Name - getPersonPhoneData()

								  * Function Description  -   Get Person Phone data

								  */

	public function getPersonPhoneData($personID = '')
	{

		$this->db->select("					

							phonenumber.ID as phoneID,

							phonenumber.Number,

							phonenumber.CountryCode,

							phonenumber.AreaCode,

							phonenumber.PhoneType,

							personphone.PhoneID,

							");



		$this->db->from(TABLE_PERSON_PHONE . ' AS personphone');

		$this->db->join(TABLE_PHONE_NUMBER . ' as phonenumber', 'phonenumber.ID = personphone.PhoneID', 'left');

		$whereSearch = "phonenumber.DeletedAt is NULL ";

		//$this->db->where($whereSearch);

		$this->db->where(array('personphone.PersonID' => $personID));

		$query = $this->db->get();

		if ($query->num_rows() > 0) {

			return $query->result_array();



		} else {

			return false;



		}

	}



	/**

								  * Function Name - getPersonPhoneData()

								  * Function Description  -   Get Person Phone data

								  */

	public function checkAssignManager($salePersonID = '', $managerID = '')
	{

		$this->db->select("ID");

		$this->db->from(TABLE_MANAGER_RELATIONSHIP);

		$this->db->where(array('EmployeeID' => $salePersonID, 'ManagerID' => $salePersonID));

		$query = $this->db->get();

		return $query->num_rows();





	}



	/**

								  * Function Name - getPersonPhoneData()

								  * Function Description  -   Get Person Phone data

								  */

	public function getProfileImageByUserID($user_id = '')
	{

		$this->db->select("image.Filepath");

		$this->db->from(TABLE_PROFILE . ' as profile');

		$this->db->join(TABLE_USER_IMAGE . ' as image', 'image.ID = profile.ProfileImage', 'inner');

		$this->db->where(array('profile.UserID' => $user_id));

		$query = $this->db->get();

		return $query->first_row('array');





	}

	/**

								  * Function Name - getProfileInfoByProfileID()

								  * Function Description  -   Get Profile Information

								  */

	public function getProfileInfoByProfileID($profile_id = '')
	{

		$this->db->select("*");

		$this->db->from(TABLE_PROFILE . ' as profile');



		$this->db->where(array('profile.ID' => $profile_id));

		$query = $this->db->get();

		return $query->first_row('array');





	}

	/**

								  * Function Name - getProfileInfoByProfileID()

								  * Function Description  -   Get Profile Information

								  */

	public function getProfileInfoByUserID($UserID = '')
	{

		$this->db->select("*");

		$this->db->from(TABLE_PROFILE . ' as profile');

		$this->db->where(array('profile.UserID' => $UserID));

		$query = $this->db->get();

		return $query->first_row('array');

	}



	public function checkRefNumber($refNumber = '')
	{

		$where = "ID = '" . $refNumber . "'";

		$this->db->select('*');

		$this->db->where($where);

		$query = $this->db->get(TABLE_USER);

		if ($query->num_rows() > 0) {

			return false;

		} else {

			return true;

		}

	}



	function getprofileAjaxData($id = '')
	{

		$query = $this->db->get_Where('profile', array('ID' => $id));

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}



	/**

								  * Function Name - makePrimaryAddress()

								  * Function Description  -  make primary address

								  */

	public function makePrimaryPhone($id = null)
	{

		$UserId = $this->session->userdata('user_id');

		if ($id != NULL && $id != '') {

			$this->db->query("SET foreign_key_checks = 0");

			$this->db->query("UPDATE `profile` SET `PrimaryPhone` = '" . $id . "' WHERE `UserID` = '" . $UserId . "'");

			$this->db->query("SET foreign_key_checks = 1");

			return true;

		}

	}



	/**

								  * Function Name - getUserDetail()

								  * Function Description  -   Get User Detail

								  */

	public function getUserInfoPayment($userid = null)
	{

		$this->db->select("profile.ID as ProfileID,profile.CustomLine,profile.ProfileImage ,user.ID,user.CategoryID,profile.ProfileImage,user.UserRoleID,user.UserEmail,companyuser.CompanyID,companyuser.UserID,user_role.Name as UserRole,user.CreatedAt, user.Username,	profile.Facebook,profile.GooglePlus,profile.ProfileCategories,profile.ProfileCategoriesCustom,profile.Twitter,profile.LinkedIn,profile.DriverLicenseState,profile.Website,profile.Gender,profile.Resume,profile.Biography,profile.Status,profile.Address,profile.FirstName,profile.LastName,profile.BusinessName,profile.IsName,profile.Software_Exp,user.ID as userID,profile.PublicProfile,

		phone_number.AreaCode,phone_number.Number,

		address.AddressLine1,address.AddressLine2,address.City,address.State,address.Zip

		");

		$this->db->from(TABLE_USER . ' AS user');

		$this->db->join(TABLE_COMPANY_USER . ' AS companyuser', 'companyuser.UserID = user.ID', 'left');

		$this->db->join(TABLE_PROFILE . ' AS profile', 'profile.UserID = user.ID', 'left');



		$this->db->join(TABLE_USER_ROLE . ' AS user_role', 'user_role.ID = user.UserRoleID', 'left');

		$this->db->join(TABLE_ADDRESS . ' AS address', 'address.ID = profile.PrimaryAddress', 'left');

		$this->db->join(TABLE_PHONE_NUMBER . ' AS phone_number', 'phone_number.ID = profile.PrimaryPhone', 'left');

		//$whereSearch = "user.DeletedBy is NULL ";

		if ($this->input->get('profileId')) {

			//$whereSearch = "profile.ID = ".$userid;

			$whereSearch = "user.DeletedBy is NULL and profile.ID = " . $userid;

		} else {

			$whereSearch = "user.DeletedBy is NULL and user.ID = " . $userid;

		}

		$this->db->where($whereSearch);

		$this->db->group_by('user.ID');

		$query = $this->db->get();

		//echo $this->db->last_query();die;

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}



	}



	/****************************************

								   * Function getCompanyUsers

								   * Function Description: Get listing of users of a company

								   * 

								  *****************************************/

	/*public function getCompanyUsers($offset = '',$num = '', $order_by = '',$postData = null){

									  $this->db->select("user.ID,companyuser.CompanyID,companyuser.UserID,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,user.Username,user.CategoryID,user.UserRoleID,business_card_categories.Name as CategoryName,company_role.Name as companyUserRoleName");

									  $this->db->from(' AS user');

									  $this->db->from(TABLE_COMPANY_USER.' AS companyuser');	

									  $this->db->join(TABLE_USER.' AS user', 'user.ID = companyuser.UserID', 'left');	

									  $this->db->join(TABLE_COMPANY.' AS company', 'company.ID = companyuser.CompanyID', 'left');

									  $this->db->join(TABLE_USER_ROLE.' AS user_role', 'user_role.ID = user.UserRoleID', 'left');

									  $this->db->join(TABLE_BUSINESS_CARD_CATEGORIES.' AS business_card_categories', 'business_card_categories.ID = user.CategoryID', 'left');

									  $this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'companyuser.PersonID = person_role.PersonID and person_role.DeletedBy IS NULL', 'left');

									  $this->db->join(TABLE_COMPANY_ROLE.' AS company_role', 'company_role.ID = person_role.CompanyRoleID' , 'left');			

									  $whereSearch.= " and companyuser.CompanyID = '".$this->session->userdata('CompanyID')."' AND user.ID !='".$this->session->userdata('user_id')."'";		

									  $query = $this->db->get();		

									  if( $query->num_rows() > 0 ){

										  return $query->result_array();

									  }else{

										  return false;

									  }

								  }*/





	function getUserid($query)
	{

		$result = $this->db->query($query);

		$userdata = $result->result_array();

		if (!empty($userdata)) {

			return $userdata;

		} else {

			return false;

		}



	}



	/*function to get the job counts according to company ID*/

	function getJobByCompanyID($companyID)
	{



		$this->db->select('ID');

		$this->db->from('job');

		$this->db->where_in('CompanyID', explode(',', $companyID));

		$query = $this->db->get();

		//echo $this->db->last_query();//die;

		return $query->num_rows();



	}



	function getLastLoginByUserID($UserID)
	{



		$this->db->select('Lastsuccessfullogin');

		$this->db->from('login_attempts');

		$this->db->where('UserID', $UserID);

		//$this->db->group_by('UserID'); 

		$this->db->order_by('Lastsuccessfullogin', 'desc');





		$query = $this->db->get();

		//echo $this->db->last_query();//die;

		$d = $query->first_row('array');



		return $d['Lastsuccessfullogin'];

	}





	function getPaymentByLocationID($locationID)
	{

		$this->db->select('ID');

		$this->db->from('payment');

		//$this->db->where(array('DeletedBy' => NULL));

		$this->db->where_in('LocationID', explode(',', $locationID));

		$query = $this->db->get();

		//echo $this->db->last_query();//die;

		return $query->num_rows();

	}



	function getPersonByCompanyID($CompanyID)
	{

		$this->db->select('ID');

		$this->db->from('person');

		//$this->db->where(array('DeletedBy' => NULL));

		$this->db->where_in('CompanyID', explode(',', $CompanyID));

		$query = $this->db->get();

		//echo $this->db->last_query().'<br>';//die;

		return $query->num_rows();

	}



	/**

								  Edited by Shakti

								  * Function Name - getSalesRepById()

								  * Function Description  -   Get User Detail By Id

								  */

	public function getSalesRepById($id)
	{

		$this->db->select("user.UserEmail as salesrepemail, user.SalesRepID as salesrepid");



		//$this->db->from(TABLE_SALES_REP_JOBCAPPER.' AS salesrep');

		//$this->db->join(TABLE_USER.' AS user', 'user.ID = salesrep.UserID', 'left');

		$this->db->from(TABLE_USER . ' AS user');

		//$whereSearch = "user.DeletedBy is NULL ";



		$whereSearch = "user.DeletedBy is NULL and user.ID =  '" . $id . "' ";



		$this->db->where($whereSearch);

		//$this->db->group_by('user.ID'); 

		$query = $this->db->get();

		//echo $this->db->last_query();die;

		if ($query->num_rows() > 0) {

			return $query->result_array();

		} else {

			return false;

		}

	}



	/**

								  *Added by Ahan

								  * Function Name - getUserDataByEmailID()

								  * Function Description  -  get User data by user email ID

								  */

	public function getUserDataByEmailID($emailID)
	{



		$this->db->select("user.ID,user.Username,user.UserEmail");

		$this->db->from(TABLE_USER . ' AS user');

		$whereSearch = "user.UserEmail = '" . $emailID . "' ";

		$this->db->where($whereSearch);



		$query = $this->db->get();



		if ($query->num_rows() > 0) {

			return $query->row();

		} else {

			return false;

		}



	}





	/*

								 *Added by Ahan

								* Function Name - getPersonDataByCompanyID()

								* Function Description  -  get Person data by company ID and User ID

								*/

	public function getComppanyKeyByUserID($companyID, $userID)
	{





		$array = implode(',', array_map('intval', $companyID));







		$this->db->select("company.*,company_key.*");

		$this->db->from(TABLE_COMPANY_KEY . ' AS company_key');

		$this->db->join(TABLE_COMPANY . ' AS company', 'company.ID = company_key.CompanyID', 'left');



		$whereSearch = "company_key.DeletedBy is NULL and company_key.CompanyID  IN (" . $array . ") and company_key.IssuedTo='" . $userID . "' ";



		$this->db->where($whereSearch);



		$query = $this->db->get();

		//echo $this->db->last_query();die;

		if ($query->num_rows() > 0) {

			return $query->row();

		} else {

			return false;

		}



	}

	## End Extend

}

