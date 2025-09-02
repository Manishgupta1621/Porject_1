<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class InsurancecompanyModel extends CI_Model {


	function MyModel(){


		parent::__construct();


	}


	


	/**


	* Function Name - getInsuranceCompanies()


	* Function Description  -   getInsuranceCompanies


	*/		





	public function getInsuranceCompanies($offset = '',$num = '', $order_by = '',$postData = null){

		$this->db->select("insurence_company.ID as InsCompanyID,insurence_company.Name,insurence_company.EmailAddress,


		address.AddressLine1,address.AddressLine2,address.City,address.State,address.Zip,


		address.Zip,


							address.AddressType,


							phonenumber.Number,


							phonenumber.AreaCode


		");


		$this->db->from(TABLE_INSURANCE_COMPANY.' AS insurence_company');		


		$this->db->join(TABLE_INSURANCE_COMPANY_ADDRESS .' as  insurence_company_address', 'insurence_company_address.InsuranceCompanyID = insurence_company.ID', 'left');


		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = insurence_company_address.AddressID', 'left');		


		$this->db->join(TABLE_INSURANCE_COMPANY_PHONE_NUMBER.' as insurence_company_phone', 'insurence_company_phone.InsuranceCompanyID = insurence_company.ID and insurence_company_phone.DeletedBy is NULL', 'left');


		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = insurence_company_phone.PhoneID and phonenumber.DeletedBy is NULL', 'left');





		


		$whereSearch = "insurence_company.DeletedBy is NULL ";


		


		if(isset($postData['name']) && $postData['name']!="") {


			$whereSearch.= " and insurence_company.Name like '%".$postData['name']."%'";





		}


		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){


			if($this->session->userdata('UserCompaniesIds')!=""){


				$whereSearch.= " and insurence_company.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";


			}


		}


		if(isset($postData['state']) && $postData['state']!="") {


			$whereSearch.=  " and address.State like '%".$postData['state']."%'";


		}


		if(isset($postData['city']) && $postData['city']!="") {


			$whereSearch.= " and address.City like '%".$postData['city']."%'";


		}


		if(isset($postData['zip']) && $postData['zip']!="") {


			$whereSearch.=  " and address.Zip like '%".$postData['zip']."%'";





		}	


		if(isset($postData['address']) && $postData['address']!="") {


			$whereSearch.=  " and address.AddressLine1 like '%".$postData['address']."%'";





		}





		$this->db->where($whereSearch);


		


		if( $order_by != NULL ){


			$this->db->order_by($order_by[0],$order_by[1]);


		}


		$this->db->group_by('insurence_company.ID'); 


		if($num != NULL || $offset != NULL)


		{


			$this->db->limit($num, $offset);


		}


		$query = $this->db->get();


		//echo $this->db->last_query()."<br><br>";die;


		if( $query->num_rows() > 0 ){


			return $query->result_array();


		}else{


			return false;


		}


	}


	


	/**


	* Function Name - getPeoplesDetail()


	* Function Description  -   Get Insurance Company Details


	*/	





	public function getInsCompanyDetail($order_by = '',$userid = null){


		


		$this->db->select("insurence_company.ID as InsCompanyID,insurence_company.Name,insurence_company.EmailAddress,


		address.AddressLine1,address.AddressLine2,address.City,address.State,address.Zip,


		address.Zip,


							address.AddressType,
address.AddressType,
address.ID as addressID,

							phonenumber.Number,


							phonenumber.AreaCode");





		$this->db->from(TABLE_INSURANCE_COMPANY.' AS insurence_company');		


		$this->db->join(TABLE_INSURANCE_COMPANY_ADDRESS .' as  insurence_company_address', 'insurence_company_address.InsuranceCompanyID = insurence_company.ID', 'left');


		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = insurence_company_address.AddressID', 'left');		


		$this->db->join(TABLE_INSURANCE_COMPANY_PHONE_NUMBER.' as insurence_company_phone', 'insurence_company_phone.InsuranceCompanyID = insurence_company.ID and insurence_company_phone.DeletedBy is NULL', 'left');


		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = insurence_company_phone.PhoneID and phonenumber.DeletedBy is NULL', 'left');


		


        $this->db->where( array('insurence_company.ID'=>$userid) );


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


	* Function Name - getInsCompanyPhoneData()


	* Function Description  -   Get Insurance Company Phone data


	*/	





	public function getInsCompanyPhoneData($order_by = '',$userid = null){


		$this->db->select("insurence_company.ID as InsCompanyID,


							


							phonenumber.ID as phoneID,


							phonenumber.Number,


							phonenumber.CountryCode,


							phonenumber.AreaCode,


							phonenumber.PhoneType,


							insurence_company_phone.PhoneID,


							");





		$this->db->from(TABLE_INSURANCE_COMPANY.' AS insurence_company');		


		$this->db->join(TABLE_INSURANCE_COMPANY_PHONE_NUMBER.' as insurence_company_phone', 'insurence_company_phone.InsuranceCompanyID = insurence_company.ID and insurence_company_phone.DeletedBy is NULL', 'left');


		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = insurence_company_phone.PhoneID and phonenumber.DeletedBy is NULL', 'left');


		


		$whereSearch = "phonenumber.DeletedAt is NULL ";


		$this->db->where($whereSearch);


		$this->db->where( array('insurence_company.ID'=>$userid) );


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


	* Function Name - getPhoneDataByCompanyID()


	* Function Description  -   Get Insurance Company Phone data


	*/	





	public function getPhoneDataByCompanyID($company_id = null){


		$this->db->select("


							


							phonenumber.ID as phoneID,


							phonenumber.ID as PhoneNumberID,


							phonenumber.Number,


							phonenumber.CountryCode,


							phonenumber.AreaCode,


							phonenumber.PhoneType,


							insurence_company_phone.PhoneID,


							");


		$this->db->from(TABLE_INSURANCE_COMPANY_PHONE_NUMBER.' AS insurence_company_phone');	


	


		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = insurence_company_phone.PhoneID and phonenumber.DeletedBy is NULL', 'left');


		


		$whereSearch = "phonenumber.DeletedAt is NULL ";


		$this->db->where($whereSearch);


		$this->db->where( array('insurence_company_phone.InsuranceCompanyID'=>$company_id) );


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








	


## End Extend    





}


