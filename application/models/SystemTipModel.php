<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class SystemTipModel extends CI_Model {
	function MyModel()
	{
		parent::__construct();
	}	
	/**
	* Function Name - getSystemTips()
	* Function Description  -   Get All system tips
	*/	

	public function getSystemTips($offset = '',$num = '', $order_by = '',$postData = null){	
		$this->db->select("*");
		$this->db->from(TABLE_SYSTEM_TIP.' AS system_tip');
		$whereSearch = "system_tip.DeletedBy is NULL ";		
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}		
		$this->db->group_by('system_tip.ID');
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
	* Function Name - getCategoryDetail()
	* Function Description  -   Get Category Detail
	*/	

	public function getTipDetail($tip_id = null){

		$this->db->select("ID,Message");
		$this->db->from(TABLE_SYSTEM_TIP." AS system_tip");
		$whereSearch = "system_tip.DeletedBy is NULL and system_tip.ID = ".$tip_id;
		$this->db->where($whereSearch);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;

		}
	}
	
## End Extend    

}

?>