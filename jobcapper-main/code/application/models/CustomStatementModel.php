<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class CustomStatementModel extends CI_Model {
	
	function MyModel(){
		
		parent::__construct();
	}	

	/**
	* Function Name - save()
	* Function Description  -   Save Custom Statements Details
	*/
    public function save($table, $columns = array(),$where = NULL, $id = NULL){
		if($id) {
			$this->db->where($where, $id);
			$result = $this->db->update($table, $columns);
		} else{
			$result = $this->db->insert($table, $columns);
		}
		if($result) {
			if(!$id) 
				return $this->db->insert_id();
			else
				return TRUE;
		} else
			return FALSE;
	}
	
	/**
	* Function Name - deleteCustomStatements()
	* Function Description  -   Delete Custom Statements Details
	*/
	public function deleteCustomStatements($table, $id, $company_id, $columns = array()){		
		$this->db->where('id', $id);
		$this->db->where('company_id', $company_id);		

		return $this->db->update($table, $columns);
	}
	
	/*  
		@Developer: Deepa
		@Method: from invoices.php
		@Params: 
		@Creation Date: 4/15/2019
		@Description: condition for checking Custom Statements
	*/	
	/**
	* Function Name - check()
	* Function Description  -   Check Custom Statements 
	*/
	public function check($table, $where = NULL){	
		$this->db->select('count(*)');	
		if($where != NULL ){
		 	$this->db->where($where);
		}
		$this->db->where('deletedBy', null);
		
		$query = $this->db->get($table); 
		if($query->num_rows() > 0 ){ 

			return $query->result_array();	
			//return $query->result_array();	

		}else{

			return false;

		}
	}
	/**
	* Function Name - getCustomStatements()
	* Function Description  -   get Records
	*/
	public function getCustomStatements($table, $where = NULL,$order_by=NULL, $num = NULL, $offset = NULL, $search = NULL){ 
		$this->db->select('*');
		if($where != NULL ){
		 	$this->db->where($where);

		}
		$this->db->where('deletedBy', null);

		if( $search != NULL ){

			$this->db->like( $search[0], $search[1]);  

 		}

		if($num != NULL || $offset != NULL){

			$this->db->limit($num, $offset);

		}

		if($order_by){

		   $this->db->order_by($order_by[0], $order_by[1]);

		}else{

		   //$this->db->order_by('Id', 'DESC');

		}

		$query = $this->db->get($table); 

		if($query->num_rows() > 0 ){ 

			return $query->result_array();	

		}else{

			return false;

		}

	}
}