<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');
class ClientModel extends CI_Model
{
	function MyModel()
	{
		parent::__construct();
	}
	/**
	 * Function Name - getClients()
	 * Function Description  -   Get All Clients Details
	 */
	public function getClients($offset = '', $num = '', $order_by = '', $postData = null, $UserCompanyRoleList = '', $comp_ids = '')
	{
		$this->db->select("client.ID as ClientID,								client.FirstName,client.LastName,client.Email,client.Note,client.EntityID,address.AddressLine1,
								address.AddressLine2,
								address.City,
								address.State,
								address.AddressType,
								address.Zip,
								phonenumber.CountryCode,
								phonenumber.AreaCode,
								phonenumber.Number,
								phonenumber.PhoneType,	
									
								(SELECT count(cl_payment.ID) FROM " . TABLE_PAYMENT . " as cl_payment WHERE  cl_payment.EntityID=client.EntityID AND  cl_payment.DeletedBy is NULL) As TotalPayment,
																(SELECT count(tjobbase.ID) FROM " . TABLE_JOB . " AS tjob left join " . TABLE_JOB_BASE . " AS tjobbase on tjob.JobBaseID =tjobbase.ID   WHERE  tjob.ClientID=client.ID AND  tjobbase.DeletedBy is NULL) As TotalJob,
								(SELECT DISTINCT tjobbase.ID FROM " . TABLE_JOB . " AS tjob left join " . TABLE_JOB_BASE . " AS tjobbase on tjob.JobBaseID =tjobbase.ID   WHERE  tjob.ClientID=client.ID AND  tjobbase.DeletedBy is NULL limit 1) As JobBaseID
								
								");
		$this->db->from(TABLE_CLIENT . ' AS client');
		$this->db->join(TABLE_CLIENT_ADDRESS . ' AS clientaddress', 'clientaddress.ClientID = client.ID and clientaddress.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_ADDRESS . ' AS address ', 'address.ID = clientaddress.AddressID and address.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_CLIENT_PHONE . ' AS clientphone', 'clientphone.ClientID = client.ID and clientphone.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_JOB . ' AS job', 'job.ClientID = client.ID ', 'left');
		$this->db->join(TABLE_JOB_ASSIGNMENT . ' AS job_assignment', 'job.ID = job_assignment.JobID', 'left');

		$this->db->join(TABLE_PHONE_NUMBER . ' AS phonenumber', 'phonenumber.ID = clientphone.PhoneNumberID and phonenumber.DeletedBy is NULL', 'left');



		if ($comp_ids != '') {
			$whereSearch .= "client.CompanyID IN(" . $comp_ids . ")";
		} else {
			$whereSearch .= "client.DeletedBy is NULL and client.CompanyID = '" . $this->session->userdata('CompanyID') . "'";
			/* 
						 @Developer: Ahan
						 @Method: clientmodel.php
						 @Params: 
						 @Creation Date: 11/15/2018
						 @Description: comment the below code
					 */
			// if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			// $whereSearch.= " and client.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";
			// }
		}

		if (isset($postData['first_name']) && $postData['first_name'] != "") {
			$whereSearch .= " and client.FirstName like '%" . cleanStr($postData['first_name']) . "'";
		} elseif (isset($postData['SSclient_name']) && $postData['SSclient_name'] != "") {
			$whereSearch .= " and CONCAT( client.FirstName, ' ', client.LastName ) like '%" . cleanStr($postData['SSclient_name']) . "'";
		}
		if (isset($postData['keyword']) && $postData['keyword'] != "") {
			$whereSearch .= " and  client.FirstName like  '%" . $postData['keyword'] . "%'";
		}
		if (isset($postData['last_name']) && $postData['last_name'] != "") {
			$whereSearch .= " and client.LastName like '%" . cleanStr($postData['last_name']) . "'";
		}
		if (isset($postData['client']) && $postData['client'] != "") {
			$whereSearch .= " and client.ID = '" . cleanStr($postData['client']) . "'";
		}
		// // //ASpage_name=Client&job_status_modal=&SSclient_name=Don+Bradshaw&SSclient_email=donbcpa%40eastland.net&SSclient_address=1002&SSclient_city=Eastland&SSclient_state=TX&SSclient_zipcode=7644812&SSclient_phone_number=631-830&job_status_modal=&submit2=Search

		if (isset($postData['email']) && $postData['email'] != "") {
			$whereSearch .= " and client.Email like '%" . cleanStr($postData['email']) . "%'";
		} elseif (isset($postData['SSclient_email']) && $postData['SSclient_email'] != "") {
			$whereSearch .= " and client.Email like '%" . cleanStr($postData['SSclient_email']) . "%'";
		}
		if (isset($postData['address']) && $postData['address'] != "") {
			$whereSearch .= " and address.AddressLine1 like '%" . $postData['address'] . "%'";
		} elseif (isset($postData['SSclient_address']) && $postData['SSclient_address'] != "") {
			$whereSearch .= " and address.AddressLine1 like '%" . $postData['SSclient_address'] . "%'";
		}
		if (isset($postData['area_code']) && $postData['area_code'] != "") {
			$whereSearch .= " and phonenumber.AreaCode like '%" . $postData['area_code'] . "%'";
		}
		if (isset($postData['phone_number']) && $postData['phone_number'] != "") {
			$whereSearch .= " and phonenumber.Number like '%" . $postData['phone_number'] . "%'";
		} elseif (isset($postData['SSclient_phone_number']) && $postData['SSclient_phone_number'] != "") {
			$whereSearch .= " and CONCAT(phonenumber.AreaCode,'-',phonenumber.Number) like '%" . str_replace(array('(', ')'), array('', ''), $postData['SSclient_phone_number']) . "'";

		}

		if (isset($postData['state']) && $postData['state'] != "") {
			$whereSearch .= " and address.State like '%" . $postData['state'] . "%'";
		} elseif (isset($postData['SSclient_state']) && $postData['SSclient_state'] != "") {
			$whereSearch .= " and address.State like '%" . $postData['SSclient_state'] . "%'";
		}

		if (isset($postData['city']) && $postData['city'] != "") {
			$whereSearch .= " and address.city like '%" . $postData['city'] . "%'";
		} elseif (isset($postData['SSclient_city']) && $postData['SSclient_city'] != "") {
			$whereSearch .= " and address.city like '%" . $postData['SSclient_city'] . "%'";
		}

		if (isset($postData['zip']) && $postData['zip'] != "") {
			$whereSearch .= " and address.zip like '%" . $postData['zip'] . "%'";
		} elseif (isset($postData['SSclient_zipcode']) && $postData['SSclient_zipcode'] != "") {
			$whereSearch .= " and address.zip like '%" . $postData['SSclient_zipcode'] . "%'";
		}

		if (isset($postData['notes']) && $postData['notes'] != "") {
			$whereSearch .= " and client.Note like '%" . $postData['notes'] . "%'";
		}

		/* Search For Associated Jobs*/
		if ($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess') != true) {

			if ($this->session->userdata('UserRoleID') == USER_ROLE_PROFESSIONAL_USER) {
				$whereSearch .= " and client.CompanyID IN(" . $this->session->userdata('UserCompaniesIds') . ")";
			} else {
				if (is_array($UserCompanyRoleList) && !empty($UserCompanyRoleList) && (!isset($postData['showallclient']) || $postData['showallclient'] != "on")) {
					$SearhRoleJob = '';
					$i = 1;
					foreach ($UserCompanyRoleList as $roleList) {
						if ($i != 1) {
							$SearhRoleJob .= ' OR ';

						}
						if ($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER) {
							$SearhRoleJob .= "   (job.CompanyID = '" . $roleList['CompanyID'] . "')";
						} elseif ($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON) {
							$SearhRoleJob .= "  ( job.CompanyID = '" . $roleList['CompanyID'] . "' and job_assignment.PersonID ='" . $roleList['PersonID'] . "'  and job_assignment.RoleID = '" . COMPANY_ROLE_SALEPERSON . "' )";
						} elseif ($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER) {
							$SearhRoleJob .= "  (job.CompanyID = '" . $roleList['CompanyID'] . "' and  job_assignment.PersonID ='" . $roleList['PersonID'] . "'  and job_assignment.RoleID = '" . COMPANY_ROLE_MANAGER . "' )";
						} elseif ($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER) {
							$SearhRoleJob .= "  (job.CompanyID = '" . $roleList['CompanyID'] . "' and  job_assignment.PersonID ='" . $roleList['PersonID'] . "'  and job_assignment.RoleID = '" . COMPANY_ROLE_INSURANCEADJUSTER . "' )";
						} elseif ($roleList['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR) {
							$SearhRoleJob .= "  (job.CompanyID = '" . $roleList['CompanyID'] . "' and job_assignment.PersonID ='" . $roleList['PersonID'] . "'  and job_assignment.RoleID = '" . COMPANY_ROLE_SUBCONTRACTOR . "' )";
						} else {

							$SearhRoleJob .= "   (job.CompanyID = '" . $roleList['CompanyID'] . "')";

						}
						$i++;
					}
					if ($SearhRoleJob != "") {
						$SearhRoleJob = 'and ( ' . $SearhRoleJob . ' )';
					}
					$whereSearch .= $SearhRoleJob;

				} else {
					if ($comp_ids == '') {
						$whereSearch .= " and client.CompanyID =  '" . $this->session->userdata('CompanyID') . "'";
					}


				}
			}
		}
		/* end Search For Associated Jobs*/
		$this->db->where($whereSearch);
		if ($order_by != NULL) {
			$this->db->order_by($order_by[0], $order_by[1]);
		}
		$this->db->group_by('client.ID');
		if ($num != NULL || $offset != NULL) {
			$this->db->limit($num, $offset);
		}

		$query = $this->db->get();
		//echo $this->db->last_query().'<br>';//die;

		if ($comp_ids != '') {
			return count($query->result_array());
		} else {
			if ($query->num_rows() > 0) {
				return $query->result_array();
			} else {
				return false;
			}
		}
	}

	/**
	 * Function Name - getClientsDetail()
	 * Function Description  -   Get All Clients Details
	 */
	public function getClientsDetail($order_by = '', $userid = null)
	{

		$this->db->select("client.ID as ClientID,
								client.EntityID as ClientEntityID,client.CompanyID,client.FirstName,client.LastName,client.Email,client.Note,address.ID as addressID,address.AddressLine1,
								address.AddressLine2,
								address.City,
								address.State,
								address.AddressType,
								address.Zip,
								phonenumber.ID as phoneID,
								phonenumber.CountryCode,
								phonenumber.AreaCode,
								phonenumber.Number,
								phonenumber.PhoneType
								");
		$this->db->from(TABLE_CLIENT . ' AS client');
		$this->db->join(TABLE_CLIENT_ADDRESS . ' AS clientaddress', 'clientaddress.ClientID = client.ID', 'left');
		$this->db->join(TABLE_ADDRESS . ' AS address', 'address.ID = clientaddress.AddressID', 'left');
		$this->db->join(TABLE_CLIENT_PHONE . ' AS clientphone', 'clientphone.ClientID = client.ID', 'left');
		$this->db->join(TABLE_PHONE_NUMBER . ' AS phonenumber', 'phonenumber.ID = clientphone.PhoneNumberID', 'left');

		$this->db->where(array('client.ID' => $userid));
		if ($order_by != NULL) {
			$this->db->order_by($order_by[0], $order_by[1]);
		}
		$query = $this->db->get();


		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return false;
		}
	}

	/**
	 * Function Name - getClientsDetail()
	 * Function Description  -   Get All Clients Details
	 */
	public function getAddressByClientID($clientID = null)
	{

		$this->db->select("client.ID as ClientID,
								client.EntityID as ClientEntityID,client.CompanyID,client.FirstName,client.LastName,client.Email,client.Note,address.ID as addressID,address.AddressLine1,
								address.AddressLine2,
								address.City,
								address.State,
								address.AddressType,
								address.Zip
								");
		$this->db->from(TABLE_CLIENT . ' AS client');
		$this->db->join(TABLE_CLIENT_ADDRESS . ' AS clientaddress', 'clientaddress.ClientID = client.ID', 'left');
		$this->db->join(TABLE_ADDRESS . ' AS address', 'address.ID = clientaddress.AddressID', 'left');

		$this->db->where(array('client.ID' => $clientID));
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->first_row('array');
		} else {
			return false;
		}
	}

	/**
	 * Function Name - getClientsPhoneDetail()
	 * Function Description  -   Get All Clients Phone Details
	 */
	public function getClientsPhoneDetail($order_by = '', $userid = null)
	{
		$this->db->select("client.ID as ClientID,
								
								phonenumber.ID as phoneID,
								phonenumber.CountryCode,
								phonenumber.AreaCode,
								phonenumber.Number,
								phonenumber.PhoneType
								");
		$this->db->from(TABLE_CLIENT . ' AS client');
		$this->db->join(TABLE_CLIENT_PHONE . ' AS clientphone', 'clientphone.ClientID = client.ID', 'left');
		$this->db->join(TABLE_PHONE_NUMBER . ' AS phonenumber', 'phonenumber.ID = clientphone.PhoneNumberID', 'left');

		$whereSearch = "phonenumber.DeletedBy is NULL ";
		$this->db->where($whereSearch);
		$this->db->where(array('client.ID' => $userid));

		if ($order_by != NULL) {
			$this->db->order_by($order_by[0], $order_by[1]);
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
	 * Function Description  -   Update Client Details
	 */
	public function updaterecord($table, $columns, $where)
	{
		$this->db->where($where);
		$result = $this->db->update($table, $columns);
	}

	/**
	 * Function Name - updaterecord()
	 * Function Description  -   Save Client Details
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


	/* get multiple records	*/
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
			/*$this->db->order_by('Id', 'DESC');*/
		}



		$query = $this->db->get($table);



		if ($query->num_rows() > 0) {
			return $query->result_array();

		} else {

			return false;
		}

	}


	/* get a single record*/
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
	/* Delete Records*/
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
	 * Function Name - getClientsPhoneData()
	 * Function Description  -   Get All Clients Phone data
	 */
	public function getClientsPhoneData($order_by = '', $userid = null)
	{
		$this->db->select("client.ID as ClientID,
								
								phonenumber.*,clientphone.PhoneNumberID
								");
		$this->db->from(TABLE_CLIENT . ' AS client');
		$this->db->join(TABLE_CLIENT_PHONE . ' AS clientphone', 'clientphone.ClientID = client.ID', 'left');
		$this->db->join(TABLE_PHONE_NUMBER . ' AS phonenumber', 'phonenumber.ID = clientphone.PhoneNumberID', 'left');

		$whereSearch = "phonenumber.DeletedAt is NULL ";
		$this->db->where($whereSearch);
		$this->db->where(array('client.ID' => $userid));

		if ($order_by != NULL) {
			$this->db->order_by($order_by[0], $order_by[1]);
		}
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return false;
		}
	}

	/**
	 * Function Name - searchClient()
	 * Function Description  -   Get All Client Details With Searching 
	 */
	public function searchClient($postData, $offset = '', $num = '')
	{

		$this->db->select("client.ID as ClientID,
							client.FirstName,client.LastName
							");
		$this->db->from(TABLE_CLIENT . ' AS client');
		$whereSearch = "client.DeletedBy is NULL ";

		if (isset($postData['name']) && $postData['name'] != "") {
			$whereSearch .= " and (client.FirstName like '%" . $postData['name'] . "%' or client.LastName like '%" . $postData['name'] . "%')";
		}

		if (isset($postData['FirstName']) && $postData['FirstName'] != "") {
			$whereSearch .= " and client.FirstName like '%" . $postData['FirstName'] . "%'";
		}
		if (isset($postData['LastName']) && $postData['LastName'] != "") {
			$whereSearch .= " and  client.LastName like '%" . $postData['LastName'] . "%'";
		}
		$this->db->where($whereSearch);

		if ($order_by != NULL) {
			$this->db->order_by($order_by[0], $order_by[1]);
		}
		$this->db->group_by('client.ID');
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
	public function isClientUnique()
	{
		$name = $this->input->post('name');
		$clientid = $this->input->post('clientid');
		if ($clientid != '') {
			$where = "Name = '" . $name . "' AND ID not in ($clientid)";
		} else {
			$where = "`Name` = '" . $name . "'";
		}
		$this->db->select('*');
		$this->db->where($where);
		$query = $this->db->get('client');

		if ($query->num_rows() > 0) {
			echo 'true';

		} else {

			echo 'false';
		}

	}

	/**
	 * Function Name - getPhoneDataByClientID()
	 * Function Description  -   Get CLient Phone data
	 */

	public function getPhoneDataByClientID($client_id = null)
	{
		$this->db->select("
							
							phonenumber.ID as phoneID,
							phonenumber.ID as PhoneNumberID,
							phonenumber.Number,
							phonenumber.CountryCode,
							phonenumber.AreaCode,
							phonenumber.PhoneType,
							client_phone.PhoneNumberID,
							");
		$this->db->from(TABLE_CLIENT_PHONE . ' AS client_phone');

		$this->db->join(TABLE_PHONE_NUMBER . ' AS phonenumber', 'phonenumber.ID = client_phone.PhoneNumberID and phonenumber.DeletedBy is NULL', 'left');

		$whereSearch = "client_phone.DeletedAt is NULL ";
		$this->db->where($whereSearch);
		$this->db->where(array('client_phone.ClientID' => $client_id));
		if ($order_by != NULL) {
			$this->db->order_by($order_by[0], $order_by[1]);

		}
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result_array();

		} else {
			return false;

		}
	}


	/**
	 * Function Name - client_auto_complete()
	 * Function Description  -   Get All Clients Details
	 */
	public function client_auto_complete($postData = null, $UserCompanyRoleList = '', $limit = AUTO_COMPLETE_MAX)
	{
		$this->db->select("client.ID as ClientID,								client.FirstName,client.LastName,client.Email,client.Note,client.EntityID,address.AddressLine1,address.AddressLine2,address.City,address.State,address.AddressType,address.Zip,phonenumber.CountryCode,phonenumber.AreaCode,phonenumber.Number,phonenumber.PhoneType,phonenumber.ID as PhoneNumberID,CONCAT(phonenumber.AreaCode,'-', phonenumber.Number) AS PhoneNumber", FALSE);
		$this->db->from(TABLE_CLIENT . ' AS client');
		$this->db->join(TABLE_CLIENT_ADDRESS . ' AS clientaddress', 'clientaddress.ClientID = client.ID and clientaddress.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_ADDRESS . ' AS address ', 'address.ID = clientaddress.AddressID and address.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_CLIENT_PHONE . ' AS clientphone', 'clientphone.ClientID = client.ID and clientphone.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_JOB . ' AS job', 'job.ClientID = client.ID ', 'left');
		$this->db->join(TABLE_JOB_ASSIGNMENT . ' AS job_assignment', 'job.ID = job_assignment.JobID', 'left');
		$this->db->join(TABLE_PHONE_NUMBER . ' AS phonenumber', 'phonenumber.ID = clientphone.PhoneNumberID and phonenumber.DeletedBy is NULL', 'left');

		$whereSearch = "client.DeletedBy is NULL ";
		if ($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess') != true) {
			$whereSearch .= " and client.CompanyID IN(" . $this->session->userdata('UserCompaniesIds') . ")";
		} else {
			$whereSearch .= " and client.CompanyID  = '" . $this->session->userdata('CompanyID') . "'";
		}

		if (isset($postData['first_name']) && $postData['first_name'] != "") {
			$whereSearch .= " and client.FirstName like '%" . cleanStr($postData['first_name']) . "'";
		}

		if (isset($postData['last_name']) && $postData['last_name'] != "") {
			$whereSearch .= " and client.LastName like '%" . cleanStr($postData['last_name']) . "'";
		}
		if (isset($postData['client']) && $postData['client'] != "") {
			$whereSearch .= " and client.ID = '" . cleanStr($postData['client']) . "'";
		}


		if (isset($postData['email']) && $postData['email'] != "") {
			$whereSearch .= " and client.Email like '%" . cleanStr($postData['email']) . "'";
		}

		if (isset($postData['AreaCode']) && $postData['AreaCode'] != "") {
			$whereSearch .= " and phonenumber.AreaCode like '%" . $postData['AreaCode'] . "%' ";
		}
		if (isset($postData['Number']) && $postData['Number'] != "" && $postData['Number'] != "-") {
			$whereSearch .= " and phonenumber.Number like '%" . $postData['Number'] . "%' ";
		}

		if (isset($postData['AddressLine1']) && $postData['AddressLine1'] != "") {
			$whereSearch .= " and address.AddressLine1 like '%" . $postData['AddressLine1'] . "%' ";
		}
		if (isset($postData['AddressLine2']) && $postData['AddressLine2'] != "") {
			$whereSearch .= " and address.AddressLine2 like '%" . $postData['AddressLine2'] . "%' ";
		}
		if (isset($postData['City']) && $postData['City'] != "") {
			$whereSearch .= " and address.City like '%" . $postData['City'] . "%' ";
		}




		/* Search For Associated Jobs*/
		if ($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess') != true) {


			if (is_array($UserCompanyRoleList) && !empty($UserCompanyRoleList) && (!isset($postData['showallclient']) || $postData['showallclient'] != "on")) {
				$SearhRoleJob = '';
				$i = 1;
				foreach ($UserCompanyRoleList as $roleList) {
					if ($i != 1) {
						$SearhRoleJob .= ' OR ';

					}
					if ($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER) {
						$SearhRoleJob .= "   (job.CompanyID = '" . $roleList['CompanyID'] . "')";
					} elseif ($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON) {
						$SearhRoleJob .= "  ( job.CompanyID = '" . $roleList['CompanyID'] . "' and job_assignment.PersonID ='" . $roleList['PersonID'] . "'  and job_assignment.RoleID = '" . COMPANY_ROLE_SALEPERSON . "' )";
					} elseif ($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER) {
						$SearhRoleJob .= "  (job.CompanyID = '" . $roleList['CompanyID'] . "' and  job_assignment.PersonID ='" . $roleList['PersonID'] . "'  and job_assignment.RoleID = '" . COMPANY_ROLE_MANAGER . "' )";
					} elseif ($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER) {
						$SearhRoleJob .= "  (job.CompanyID = '" . $roleList['CompanyID'] . "' and  job_assignment.PersonID ='" . $roleList['PersonID'] . "'  and job_assignment.RoleID = '" . COMPANY_ROLE_INSURANCEADJUSTER . "' )";
					} elseif ($roleList['CompanyRoleID'] == COMPANY_ROLE_SUBCONTRACTOR) {
						$SearhRoleJob .= "  (job.CompanyID = '" . $roleList['CompanyID'] . "' and job_assignment.PersonID ='" . $roleList['PersonID'] . "'  and job_assignment.RoleID = '" . COMPANY_ROLE_SUBCONTRACTOR . "' )";
					} else {

						$SearhRoleJob .= "   (job.CompanyID = '" . $roleList['CompanyID'] . "')";

					}
					$i++;
				}
				if ($SearhRoleJob != "") {
					$SearhRoleJob = 'and ( ' . $SearhRoleJob . ' )';
				}
				$whereSearch .= $SearhRoleJob;

			} else {
				$whereSearch .= " and client.CompanyID =  '" . $this->session->userdata('CompanyID') . "'";
			}

		}
		/* end Search For Associated Jobs*/
		$this->db->where($whereSearch);
		if ($order_by != NULL) {
			$this->db->order_by($order_by[0], $order_by[1]);
		}
		$this->db->group_by('client.ID');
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



	## End Extend    
}

