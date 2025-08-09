<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class ItemlistModel extends CI_Model {
	
	function MyModel(){
		
		parent::__construct();
	}
	
	/**
	* Function Name - getItems()
	* Function Description  -   Get All Items 
	*/		

	public function getItems($offset = '',$num = '', $order_by = '',$postData = null,$get_reps_by_comp_ids=''){
		
		$this->db->select("item_list.*,invoice_category.Name as CategoryName",false);
		$this->db->from(TABLE_ITEM_LIST);
		$this->db->join(TABLE_INVOICE_CATEGORY ,'invoice_category.ID = item_list.CategoryID','LEFT');
		$whereSearch = "item_list.ID is not NULL ";		
		
		$company_id = $this->session->userdata("CompanyID"); 

		if(isset($postData['keyword']) && $postData['keyword']!="") {
			$whereSearch.= " and  item_list.Code like  '%".$postData['keyword']."%'";
		}

		//$whereSearch.= " and item_list.DeletedBy is NULL and item_list.CompanyID=".$company_id;
		$whereSearch.= " and item_list.DeletedBy is NULL";

		$this->db->where($whereSearch);
		
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('item_list.ID'); 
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
	* Function Description  -   Get Item Details
	*/	

	public function getItemDetail($order_by = '',$id = null){
		$this->db->select("*");
		$this->db->from(TABLE_ITEM_LIST);
		$this->db->where( array('item_list.ID'=>$id) );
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

	function getItemsByUserId($CompanyID,$where=[],$like = [], $offset = null, $limit = 100)
	{
		/*  
			@Developer: Ahan
			@Method: from itemlistmodel.php
			@Params: 
			@Creation Date: 12/8/2018
			@Description: add Multiplier fiels in query as per
		*/
		$this->db->select('item_list.ID,item_list.Code,item_list.Price,item_list.Description,item_list.CategoryID,item_list.Multiplier,invoice_category.Name as CategoryName');
		$this->db->from(TABLE_ITEM_LIST);
		$this->db->join(TABLE_INVOICE_CATEGORY ,'invoice_category.ID = item_list.CategoryID','LEFT');
		
		//$this->db->where(array('item_list.CompanyID'=>$CompanyID,'item_list.CompanyID'=>Null,'item_list.DeletedBy'=>NULL));
		$this->db->where(array('item_list.CompanyID'=>Null,'item_list.DeletedBy'=>NULL));
		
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

	function SearchItems($term,$companyId,$invoice_category_id){
		$this->db->select('item_list.ID,item_list.Code');
		$this->db->from(TABLE_ITEM_LIST);
		$this->db->join(TABLE_INVOICE_CATEGORY ,'invoice_category.ID = item_list.CategoryID','LEFT');
		//$this->db->where(array('item_list.CompanyID'=>$companyId,'item_list.DeletedBy'=>NULL));
		$this->db->where(array('item_list.DeletedBy'=>NULL));
		if($invoice_category_id != ''){
			$this->db->where(array('invoice_category.ID'=>$invoice_category_id));
		}	
		$this->db->like('item_list.Code',$term);
		$query = $this->db->get();
		//echo $this->db->last_query(); die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}

	function getUniqueMultipliersByUserId($CompanyID, $where = [], $like = [])
	{
		$this->db->distinct();
		$this->db->select('item_list.Multiplier');
		$this->db->from(TABLE_ITEM_LIST);

		// $this->db->where('item_list.CompanyID', $CompanyID); // Uncomment if you need it
		$this->db->where('item_list.DeletedBy', NULL);
		$this->db->where('item_list.Multiplier IS NOT NULL', null, false);

		if (!empty($where)) {
			$this->db->where($where);
		}

		if (!empty($like)) {
			$like_search = '(';
			$i = 0;
			foreach ($like as $kl => $vl) {
				$like_search .= ($i == 0 ? '' : ' OR ') . "$kl LIKE '%$vl%'";
				$i++;
			}
			$like_search .= ')';
			$this->db->where($like_search);
		}

		// ORDER BY clause to sort results in ascending order
		$this->db->order_by('item_list.Multiplier', 'ASC');

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			$result = $query->result_array();
			return array_column($result, 'Multiplier'); 
		} else {
			return [];
		}
	}
}