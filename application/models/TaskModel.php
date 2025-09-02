<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Taskmodel extends CI_Model {
	function MyModel()
	{
		parent::__construct();
	}	
	/**
	* Function Name - getAssineeTaskList()
	* Function Description  -   Get Assing Task List
	*/	

	public function getAssineeTaskList(){	
		$this->db->select("task.Name,task.ID as TaskID,task.Description,task.AssignedBy,task.AssignedTo,user.Username as AssignToName,task.StartDate,task.DueDate,task.CompletedDate");
		$this->db->from(TABLE_TASKS.' AS task');
		$this->db->join(TABLE_USER.' AS user', 'user.ID = task.AssignedTo', 'left');
		$whereSearch = "task.DeletedBy is NULL and  task.AssignedBy = '".$this->session->userdata("user_id")."'";		
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by('task.ID','DESC');
		}		
		$this->db->group_by('task.ID');
		if($num != NULL || $offset != NULL)
		{
			$this->db->limit($num, $offset);
		}			

		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	/**
	* Function Name - gettaskNotesByTaskID()
	* Function Description  -   Get Assing Task List
	*/	
	public function gettaskNotesByTaskID($task_id = '', $order_by = null, $num = null, $offset = null)
	{
		$this->db->select("task_note.Note, DATE_FORMAT(task_note.CreatedAt, '" . $this->config->item('sitedatedbformat') . "') AS CreatedAt, user.Username, user.UserEmail");
		$this->db->from(TABLE_TASK_NOTE . ' AS task_note');
		$this->db->join(TABLE_USER . ' AS user', 'user.ID = task_note.CreatedBy', 'left');
		$whereSearch = "task_note.Note != '' and task_note.DeletedBy is NULL and task_note.TaskID = $task_id";
		$this->db->where($whereSearch);
		$this->db->where('task_note.TaskID', $task_id); // Use this line for parameter binding
	
		if ($order_by != NULL) {
			$this->db->order_by('task_note.CreatedAt', $order_by);
		}
	
		$this->db->group_by('task_note.ID');
	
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

	// public function gettaskNotesByTaskID($task_id = ''){	
	// 	$this->db->select("task_note.Note,DATE_FORMAT(task_note.CreatedAt,($this->config->item('sitedatedbformat'))) AS CreatedAt,user.Username,user.UserEmail");
	// 	$this->db->from(TABLE_TASK_NOTE.' AS task_note');
	// 	$this->db->join(TABLE_USER.' AS user', 'user.ID = task_note.CreatedBy', 'left');
	// 	$whereSearch = "task_note.Note != '' and task_note.DeletedBy is NULL and  task_note.TaskID = '".$task_id."'";		
	// 	$this->db->where($whereSearch);
	// 	if( $order_by != NULL ){
	// 		$this->db->order_by('task_note.CreatedAt','DESC');
	// 	}		
	// 	$this->db->group_by('task_note.ID');
	// 	if($num != NULL || $offset != NULL)
	// 	{
	// 		$this->db->limit($num, $offset);
	// 	}			

	// 	$query = $this->db->get();
	// 	if( $query->num_rows() > 0 ){
	// 		return $query->result_array();
	// 	}else{
	// 		return false;
	// 	}
	// }


	/**
	* Function Name - getSystemTips()
	* Function Description  -   Get Assing Task List
	*/	
	public function gettaskDetail($task_id = null, $order_by = null, $num = null, $offset = null)
	{
		$this->db->select("task.ID as TaskID, task.Name, task.Description, task.AssignedBy, task.AssignedTo, user.Username as AssignToName, DATE_FORMAT(task.StartDate, '" . $this->config->item('sitedatedbformat') . "') AS StartDate, DATE_FORMAT(task.DueDate, '" . $this->config->item('sitedatedbformat') . "') AS DueDate, task.CompletedDate", false);
		$this->db->from(TABLE_TASKS . ' AS task');
		$this->db->join(TABLE_USER . ' AS user', 'user.ID = task.AssignedTo', 'left');
		$whereSearch = "task.DeletedBy is NULL and task.ID = '" . $task_id . "'";
		$this->db->where($whereSearch);

		if ($order_by != NULL) {
			$this->db->order_by('task.ID', $order_by);
		}

		$this->db->group_by('task.ID');

		if ($num != NULL || $offset != NULL) {
			$this->db->limit($num, $offset);
		}

		$query = $this->db->get();

		// Uncomment the following line to see the generated SQL query
		//echo $this->db->last_query(); die;

		if ($query->num_rows() > 0) {
			return $query->first_row('array');
		} else {
			return false;
		}
	}

	// public function gettaskDetail($task_id= null){	
	// 	$this->db->select("task.ID as TaskID,task.Name,task.Description,task.AssignedBy,task.AssignedTo,user.Username as AssignToName,DATE_FORMAT(task.StartDate,($this->config->item('sitedatedbformat'))) AS StartDate,DATE_FORMAT(task.DueDate,($this->config->item('sitedatedbformat'))) AS DueDate,task.CompletedDate",true);
	// 	$this->db->from(TABLE_TASKS.' AS task');
	// 	$this->db->join(TABLE_USER.' AS user', 'user.ID = task.AssignedTo', 'left');
	// 	$whereSearch = "task.DeletedBy is NULL and  task.ID = '".$task_id."'";		
	// 	$this->db->where($whereSearch);
	// 	if( $order_by != NULL ){
	// 		$this->db->order_by('task.ID','DESC');
	// 	}		
	// 	$this->db->group_by('task.ID');
	// 	if($num != NULL || $offset != NULL)
	// 	{
	// 		$this->db->limit($num, $offset);
	// 	}			

	// 	$query = $this->db->get();
	// 	//echo $this->db->last_query();
	// 	if( $query->num_rows() > 0 ){
	// 		return $query->first_row('array');
	// 	}else{
	// 		return false;
	// 	}
	// }
	
	
	/**
	* Function Name - get_assignee_list()
	* Function Description  -   Get Assing Task List
	*/	

	public function get_assignee_list($postData = '',$offset = '0',$num = ''){	
		$this->db->select("user.ID,companyuser.CompanyID,companyuser.UserID,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,user.Username,user.UserEmail,user.CategoryID,user.UserRoleID");
		$this->db->from(TABLE_USER.' AS user');
		$this->db->join(TABLE_COMPANY_USER.' AS companyuser', 'companyuser.UserID = user.ID', 'left');	
		$this->db->join(TABLE_COMPANY.' AS company', 'company.ID = companyuser.CompanyID', 'left');
		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'user_role.ID = user.UserRoleID', 'left');		
		
		
		$whereSearch = "user.DeletedBy is NULL   ";
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			$whereSearch.= " and company.ID IN(select CompanyID from ".TABLE_COMPANY_USER." where UserID ='".$this->session->userdata('user_id')."')";
		}
		$whereSearch.=" and user.ID != '".$this->session->userdata("user_id")."'";
		
		if(isset($postData['assign_user']) && $postData['assign_user']!="") {	
			$whereSearch.= " and (user.Username like '".cleanStr($postData['assign_user'])."%' or user.UserEmail like '".cleanStr($postData['assign_user'])."%' )";	
		}
		
		$this->db->where($whereSearch);
		
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		
		$this->db->group_by('user.ID'); 		
	
		if($num != NULL || $offset != NULL)
		{
			$this->db->limit($num, $offset);
		}
			
		$query = $this->db->get();
		
		//echo $this->db->last_query();

		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	/**
	* Function Name - getOwnTaskList()
	* Function Description  -   Get Own task list
	*/	

	public function getOwnTaskList(){	
		$this->db->select("task.ID as TaskID,task.Name,task.Description,task.AssignedBy,task.AssignedTo,user.Username as AssignByName,task.StartDate,task.DueDate,task.CompletedDate");
		$this->db->from(TABLE_TASKS.' AS task');
		$this->db->join(TABLE_USER.' AS user', 'user.ID = task.AssignedBy', 'left');
		$whereSearch = "task.DeletedBy is NULL and  task.AssignedTo = '".$this->session->userdata("user_id")."'";		
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by('task.ID','DESC');
		}		
		$this->db->group_by('task.ID');
		if($num != NULL || $offset != NULL)
		{
			$this->db->limit($num, $offset);
		}			

		$query = $this->db->get();
		//echo $this->db->last_query();die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	
	/**
	* Function Name - getCategoryDetail()
	* Function Description  -   Get Category Detail
	*/	

	public function getAssinee(){

		$this->db->select("user.ID,companyuser.CompanyID,companyuser.UserID,company.Name  as CompanyName,user_role.Name as UserRole,user.CreatedAt,user.Username,user.CategoryID,user.UserRoleID");
		$this->db->from(TABLE_USER.' AS user');
		$this->db->join(TABLE_COMPANY_USER.' AS companyuser', 'companyuser.UserID = user.ID', 'left');	
		$this->db->join(TABLE_COMPANY.' AS company', 'company.ID = companyuser.CompanyID', 'left');
		$this->db->join(TABLE_USER_ROLE.' AS user_role', 'user_role.ID = user.UserRoleID', 'left');		
		
		
		$whereSearch = "user.DeletedBy is NULL   ";
		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){
			$whereSearch.= " and company.ID IN(select CompanyID from ".TABLE_COMPANY_USER." where UserID ='".$this->session->userdata('user_id')."')";
		}
		$whereSearch.="and user.ID != '".$this->session->userdata("user_id")."'";
		
		$this->db->where($whereSearch);
		
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		
		$this->db->group_by('user.ID'); 		
	
		if($num != NULL || $offset != NULL)
		{
			$this->db->limit($num, $offset);
		}
			
		$query = $this->db->get();
		
		//echo $this->db->last_query();

		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	
## End Extend    

}

?>
