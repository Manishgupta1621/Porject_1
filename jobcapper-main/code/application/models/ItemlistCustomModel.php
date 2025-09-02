<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class ItemlistCustomModel extends CI_Model {
	
	function MyModel(){
		
		parent::__construct();
	}
	
	/**
	* Function Name - getItems()
	* Function Description  -   Get All Items from the item_custom table
	* @param $offset - offset for pagination
	* @param $num - number of records to be fetched
	* @param $order_by - order by clause
	* @param $postData - post data for search
	* @param $get_reps_by_comp_ids - get reps by company ids
	* @return array - returns array of items
	*/		

	public function getItems($offset = '',$num = '', $order_by = '',$postData = null,$get_reps_by_comp_ids=''){
		
		$this->db->select("item_custom_list.*,invoice_category.Name as CategoryName",false);
		$this->db->from(TABLE_CUSTOM_ITEM_LIST);
		$this->db->join(TABLE_INVOICE_CATEGORY ,'invoice_category.ID = item_custom_list.CategoryID','LEFT');
		$whereSearch = "item_custom_list.ID is not NULL ";		
		
		$company_id = $this->session->userdata("CompanyID"); 

		if(isset($postData['keyword']) && $postData['keyword']!="") {
			$whereSearch.= " and  item_custom_list.Code like  '%".$postData['keyword']."%'";
		}

		//$whereSearch.= " and item_custom_list.DeletedBy is NULL and item_custom_list.CompanyID=".$company_id;
		$whereSearch.= " and item_custom_list.DeletedBy is NULL";

		$this->db->where($whereSearch);
		
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('item_custom_list.ID'); 
		if($num != NULL || $offset != NULL)
		{
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();
		
		if( $query->num_rows() > 0 ){
			$invoiceResult=$query->result_array();
			$finalitemResult=$invoiceResult;
			if(!empty($finalitemResult)){
				foreach($finalPeople as $finalitemResult){
					$data['ID']=$finalPeople['ID'];
					$data['Code']=$finalPeople['Code'];
					$data['CreatedAt']=$finalPeople['CreatedAt'];
					$data['UpdatedAt']=$finalPeople['UpdatedAt'];
					$finalitemResult[]=$data;
				}
			}
			return $finalitemResult;
		}else{
			return false;
		}
	}

	/**
	* Function Name - getItemDetail()
	* Function Description  -   Get Item Details for the given item id
	* @param $order_by - order by clause
	* @param $id - item id
	* @return array - returns array of item details
	*/	

	public function getItemDetail($order_by = '',$id = null){
		$this->db->select("*");
		$this->db->from(TABLE_CUSTOM_ITEM_LIST);
		$this->db->where( array('item_custom_list.ID'=>$id) );
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}

	/*  
		@Developer: Nishit
		@Method: from itemlistmodel.php
		@Params: $UserId,$where,$like,$offset,$limit
		@Return: array of items
		@Creation Date: 12/8/2018
		@Description: Get All Items from the item_custom table by user id
	*/
	function getItemsByUserId($UserId,$where=[],$like = [], $offset = null, $limit = 100)
	{
		$this->db->select('item_custom_list.ID,item_custom_list.Code,item_custom_list.Price,item_custom_list.Description,item_custom_list.CategoryID,item_custom_list.Multiplier,invoice_category.Name as CategoryName');
		$this->db->from(TABLE_CUSTOM_ITEM_LIST);
		$this->db->join(TABLE_INVOICE_CATEGORY ,'invoice_category.ID = item_custom_list.CategoryID','LEFT');
		
		$this->db->where(array('item_custom_list.UserId'=>$UserId,'item_custom_list.CompanyID'=>Null,'item_custom_list.DeletedBy'=>NULL));
		
		if(!empty($where)){
			$this->db->where($where);	
		}
		if(!empty($like)){
			$like_search = '(';
			$i = 0;
			foreach ($like as $kl => $vl) {
				
				if ($i == 0){
					$like_search .= $kl." LIKE '%$vl%'";
				}else{
					$like_search .= " OR ".$kl." LIKE '%$vl%'";
				}
				$i++;
			}

			$like_search .= ' )';
			//echo $like_search; die;
			$this->db->where($like_search);	
		}
		
		if(!empty($offset) && !empty($limit)){
			$this->db->limit($limit, $offset);
		}else{
			$this->db->limit($limit);
		}
		
		
		$query = $this->db->get();
		//echo $this->db->last_query(); die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}

	/**
	* Function Name - SearchItems()
	* Function Description  -   Get All Items from the item_custom table by search term
	* @param $term - search term
	* @param $companyId - company id
	* @param $invoice_category_id - invoice category id
	* @return array - returns array of item count
	*/

	function SearchItems($term,$companyId,$invoice_category_id){
		$this->db->select('item_custom_list.ID,item_custom_list.Code');
		$this->db->from(TABLE_CUSTOM_ITEM_LIST);
		$this->db->join(TABLE_INVOICE_CATEGORY ,'invoice_category.ID = item_custom_list.CategoryID','LEFT');
		//$this->db->where(array('item_custom_list.CompanyID'=>$companyId,'item_custom_list.DeletedBy'=>NULL));
		$this->db->where(array('item_custom_list.DeletedBy'=>NULL));
		if($invoice_category_id != ''){
			$this->db->where(array('invoice_category.ID'=>$invoice_category_id));
		}	
		$this->db->like('item_custom_list.Code',$term);
		$query = $this->db->get();
		//echo $this->db->last_query(); die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
}