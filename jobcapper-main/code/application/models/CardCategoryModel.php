<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class CardCategoryModel extends CI_Model {
	function MyModel()
	{
		parent::__construct();
	}	
	/**
	* Function Name - getCompanies()
	* Function Description  -   Get All Business card categories
	*/	

	public function getCategories($offset = '',$num = '', $order_by = '',$postData = null){	
		$this->db->select("*");
		$this->db->from('business_card_categories');
		$whereSearch = "business_card_categories.DeletedBy is NULL ";
		if(isset($postData['name']) && $postData['name']!="") {	
			$whereSearch.= " and business_card_categories.Name like '%".cleanStr($postData['name'])."'";
		}		
		if(isset($postData['search_date']) && $postData['search_date']!="") {
			$whereSearch.= " and DATE(business_card_categories.CreatedAt) like '%".date($this->config->item('sitedatedbrev'),strtotime($postData['search_date']))."'";
		}
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}		
		$this->db->group_by('business_card_categories.ID');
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

	public function getCategoryDetail($category_id = null){

		$this->db->select("business_card_categories.ID,business_card_categories.Name");
		$this->db->from('business_card_categories');
		$whereSearch = "business_card_categories.DeletedBy is NULL and business_card_categories.ID = ".$category_id;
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