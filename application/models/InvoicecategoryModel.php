<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class InvoicecategoryModel extends CI_Model {
	function MyModel(){
		parent::__construct();
	}
	
	/**
	* Function Name - getCategories()
	* Function Description  -   Get All Categories 
	*/		

	public function getCategories($offset = '',$num = '', $order_by = '',$postData = null,$get_reps_by_comp_ids=''){
		$this->db->select("invoice_category.ID,
							invoice_category.Name,
							invoice_category.CreatedAt,
							invoice_category.UpdatedAt",false);
		$this->db->from(TABLE_INVOICE_CATEGORY);

		$whereSearch = "invoice_category.ID is not NULL ";		
		
		if(isset($postData['keyword']) && $postData['keyword']!="") {
			$whereSearch.= " and  invoice_category.Name like  '%".$postData['keyword']."%'";
		}

		$whereSearch.= " and invoice_category.DeletedBy is NULL";

		$this->db->where($whereSearch);
		
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('invoice_category.ID'); 
		if($num != NULL || $offset != NULL)
		{
			$this->db->limit($num, $offset);
		}
		$query = $this->db->get();
		
		if( $query->num_rows() > 0 ){
			$invoiceResult=$query->result_array();
			$finalinvoiceResult=$invoiceResult;
			if(!empty($finalinvoiceResult)){
				foreach($finalPeople as $finalinvoiceResult){
					$data['ID']=$finalPeople['ID'];
					$data['Name']=$finalPeople['Name'];
					$data['CreatedAt']=$finalPeople['CreatedAt'];
					$data['UpdatedAt']=$finalPeople['UpdatedAt'];
					$finalinvoiceResult[]=$data;
				}
			}
			return $finalinvoiceResult;
		}else{
			return false;
		}
	}

	/**
	* Function Name - getCategoryDetail()
	* Function Description  -   Get Category Details
	*/	

	public function getCategoryDetail($order_by = '',$id = null){
		$this->db->select("invoice_category.ID,
							invoice_category.Name
							");
		$this->db->from(TABLE_INVOICE_CATEGORY);
		$this->db->where( array('invoice_category.ID'=>$id) );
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

	/**
	* Function Name - getCategoriesById()
	* Function Description  -   Get Categories
	*/	
	function getCategoriesById($where=[])
	{

		$this->db->select('invoice_category.ID,invoice_category.Name,invoice_category.CatDesc');
		$this->db->from(TABLE_INVOICE_CATEGORY);
		$this->db->where(array('invoice_category.DeletedBy'=>NULL));
		if(!empty($where)){
			$this->db->where($where);	
		}
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}

	/**
	* Function Name - SearchItems()
	* Function Description  -   Search Categories
	*/
	function SearchItems($term){	
		$this->db->select('invoice_category.ID,invoice_category.Name');
		$this->db->from(TABLE_INVOICE_CATEGORY);
		$this->db->where(array('invoice_category.DeletedBy'=>NULL));		
		$this->db->like('invoice_category.Name',$term);
		$query = $this->db->get();
		//echo $this->db->last_query(); die;
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
}