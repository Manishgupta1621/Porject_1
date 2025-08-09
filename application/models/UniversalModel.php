<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');
class UniversalModel extends CI_Model
{
	function MyModel()
	{
		parent::__construct();
	}
	/**
	 * Function Name - updaterecord()
	 * Function Description  -   Update Record
	 */
	public function updaterecord($table, $columns, $where)
	{
		// Perform update with automatic reconnect on MySQL gone away (2006/2013)
		$orig_debug = $this->db->db_debug;
		$this->db->db_debug = FALSE;
		$this->db->where($where);
		$result = $this->db->update($table, $columns);
		if ($result === false) {
			$dbError = $this->db->error();
			if (isset($dbError['code']) && in_array((int)$dbError['code'], array(2006, 2013), true)) {
				$this->db->close();
				$this->db->reconnect();
				$this->db->where($where);
				$result = $this->db->update($table, $columns);
			}
		}
		$this->db->db_debug = $orig_debug;

	}
	/**
	 * Function Name - save()
	 * Function Description  -   Save Record
	 */
	public function save($table, $columns = array(), $where = NULL, $id = NULL)
	{
		$orig_debug = $this->db->db_debug;
		$this->db->db_debug = FALSE;
		if ($id) {
			// Update with reconnect retry
			$this->db->where($where, $id);
			$result = $this->db->update($table, $columns);
			if ($result === false) {
				$dbError = $this->db->error();
				if (isset($dbError['code']) && in_array((int)$dbError['code'], array(2006, 2013), true)) {
					$this->db->close();
					$this->db->reconnect();
					$this->db->where($where, $id);
					$result = $this->db->update($table, $columns);
				}
			}

		} else {

			// Insert with reconnect retry
			$this->db->query('SET FOREIGN_KEY_CHECKS=0');
			$result = $this->db->insert($table, $columns);
			if ($result === false) {
				$dbError = $this->db->error();
				if (isset($dbError['code']) && in_array((int)$dbError['code'], array(2006, 2013), true)) {
					$this->db->close();
					$this->db->reconnect();
					// Connection reset: re-apply FK setting and retry
					$this->db->query('SET FOREIGN_KEY_CHECKS=0');
					$result = $this->db->insert($table, $columns);
				}
			}

			//echo $this->db->last_query(); die;
		}
		$this->db->db_debug = $orig_debug;
		if ($result) {
			if (!$id)
				return $this->db->insert_id();
			else
				return TRUE;

		} else
			return FALSE;
	}

	/**
	 * Function Name - getRecords()
	 * Function Description  -   Get Multiple Records
	 */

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
			//$this->db->order_by('Id', 'DESC');

		}

		//$this->db->order_by('title desc, name asc');
		$query = $this->db->get($table);
		//print_r($this->db->last_query()); die;
		if ($query->num_rows() > 0) {
			return $query->result_array();

		} else {
			return false;
		}
	}
	/**
	 * Function Name - getRecord()
	 * Function Description  -   Get Single Records
	 */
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
			//$this->db->order_by('Id', 'DESC');

		}
		//$this->db->order_by('title desc, name asc');
		$query = $this->db->get($table);
		//print_r($this->db->last_query()); die;	
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}


	public function testRecord($table, $where = NULL, $order_by = NULL, $num = NULL, $offset = NULL, $search = NULL)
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
			//$this->db->order_by('Id', 'DESC');

		}
		//$this->db->order_by('title desc, name asc');
		$query = $this->db->get($table);
		//print_r($this->db->last_query()); die;	
		if ($query->num_rows() > 0) {
			return $query->row();
		} else {
			return false;
		}
	}
	/**
	 * Function Name - deleteRecord()
	 * Function Description  -  Delete Records
	 */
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
	/**
	 * Function Name - checkUniqueIdForUpdate()
	 * Function Description  -  check Unique Id For Update Record
	 */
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
	/**

				   * Function Name - checkRecord()
				   * Function Description  -  Check Records already Exists or not
				   */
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
	 * Function Name - SearchAddress()
	 * Function Description  -   Search Address According Post Values
	 */
	public function SearchAddress($postData, $offset = '', $num = '')
	{
		$this->db->select("address.ID as AddressID,address.AddressLine1,address.AddressLine2,address.City", FALSE);
		$this->db->from(TABLE_ADDRESS . ' AS address');
		$whereSearch = "address.DeletedBy is NULL ";
		$whereSearch .= " and  address.ID IS NOT NULL ";
		if (isset($postData['AddressLine1']) && $postData['AddressLine1'] != "") {
			$whereSearch .= " and address.AddressLine1 like '" . $postData['AddressLine1'] . "%' ";
		}
		if (isset($postData['AddressLine2']) && $postData['AddressLine2'] != "") {
			$whereSearch .= " and address.AddressLine2 like '" . $postData['AddressLine2'] . "%' ";
		}
		if (isset($postData['City']) && $postData['City'] != "") {
			$whereSearch .= " and address.City like '" . $postData['City'] . "%' ";
		}
		$this->db->where($whereSearch);
		if ($order_by != NULL) {
			$this->db->order_by($order_by[0], $order_by[1]);
		}
		$this->db->group_by('address.ID');
		if ($num != NULL || $offset != NULL) {
			$this->db->limit($num, $offset);
		}
		//echo $this->db->last_query();die;
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return false;
		}
	}


	/**
	 * Function Name - SearchAddress()
	 * Function Description  -   Search Phone Numbers According Post Values
	 */
	public function SearchPhoneNumber($postData, $offset = '', $num = '')
	{
		$this->db->select("phonenumber.ID as PhoneNumberID,phonenumber.AreaCode,phonenumber.Number,CONCAT(phonenumber.AreaCode,'-', phonenumber.Number) AS PhoneNumber", FALSE);
		$this->db->from(TABLE_PHONE_NUMBER . ' AS phonenumber');
		$whereSearch = "phonenumber.DeletedBy is NULL ";
		$whereSearch .= " and  phonenumber.ID IS NOT NULL ";

		if (isset($postData['AreaCode']) && $postData['AreaCode'] != "") {
			$whereSearch .= " and phonenumber.AreaCode like '" . $postData['AreaCode'] . "%' ";
		}
		if (isset($postData['Number']) && $postData['Number'] != "") {
			$whereSearch .= " and phonenumber.Number like '" . $postData['Number'] . "%' ";
		}
		$this->db->where($whereSearch);
		if ($order_by != NULL) {
			$this->db->order_by($order_by[0], $order_by[1]);
		}
		$this->db->group_by('phonenumber.ID');
		if ($num != NULL || $offset != NULL) {
			$this->db->limit($num, $offset);
		}
		//echo $this->db->last_query();die;
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->result_array();
		} else {
			return false;
		}
	}

	/**
	 * Function Name - getAddressByID()
	 * Function Description  -   Search Address According Post Values
	 */
	public function getAddressByID($AddressID = '')
	{
		$this->db->select("*", FALSE);
		$this->db->from(TABLE_ADDRESS . ' AS address');
		$whereSearch = "address.DeletedBy is NULL ";
		$whereSearch .= " and  address.ID  = '" . $AddressID . "'";
		$this->db->where($whereSearch);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			return $query->first_row('array');
		} else {
			return false;
		}
	}



	## End Extend 




}
