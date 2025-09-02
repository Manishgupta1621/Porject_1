<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class SlamModel extends CI_Model {
	
	/**
	* Function Name - getJObs()
	* Function Description  -   get all jobs
	*/
	public function getJObs($jobname){
		$this->db->select('ID as value,JobLabel as label');
		$this->db->like('JobLabel',$jobname);
		$this->db->or_like('JobBaseID',$jobname);
		$query=$this->db->get('job');
		//echo $this->db->last_query();die;
		if($query->num_rows()>0){
			return $query->result_object();
		}
	}
	
	/**
	* Function Name - getEstimatedDetail()
	* Function Description  -   get estimate detail for main  page
	*/
	function getEstimatedDetail(){
		$this->db->select('sl.Estimate as Estimate,sl.JobID,SUM(s.Cost) AS Expenses,ja.PersonID,ja.RoleID,p.FirstName,p.LastName,sp.PaymentSettingsID,ps.CommissionOnProfit,sp.DeletedBy');
		$this->db->from('scope as s');
		$this->db->join('slam as sl','s.SlamID=sl.ID');
		$this->db->join('job_assignment as ja','sl.JobID=ja.JobID','left');
		$this->db->join('person as p','ja.PersonID=p.ID','left');
		$this->db->join('salesperson as sp','sp.PersonID=p.ID','left');
		$this->db->join('payment_settings as ps','ps.ID=sp.PaymentSettingsID','left');
		$this->db->where(array('sp.DeletedBy'=>NULL,'ja.RoleID'=>'1'));
		$this->db->group_by('s.SlamID');
		
		$query=$this->db->get();
		if($query->num_rows()>0){
			//echo "<pre>";print_r($query->result_object());die;
			return $query->result_object();
		}
	}
	/**
	* Function Name - checkJobExistSlam()
	* Function Description  -   check job exist in slam
	*/
	function checkJobExistSlam($id){
		$query=$this->db->get_where('slam',array('JobID'=>$id));
		if($query->num_rows()>0){
			$result=$query->row();
			return $result->ID;
		}
	}
	
	/**
	* Function Name - addSlam()
	* Function Description  -   add or update slam information db
	*/
	public function addSlam($data){
		if($id=$this->checkJobExistSlam($data['jobID'])){
			if($id){
				$this->db->where('ID',$id);
				$query=$this->db->update('slam',$data);
				if($query){
					return $id;
				}else{
					return false;
				}
			}
		}else{
			$this->db->insert('slam',$data);
			if($this->db->insert_id()>0){
				return $this->db->insert_id();
			}else{
				return false;
			}
		}
		
		
	}
	
	
	/**
	* Function Name - addLabour()
	* Function Description  -   add labour information db
	*/
	public function addLabour($data){
		$this->db->insert('slam',$data);
		if($this->db->insert_id()>0){
			return $this->db->insert_id();
		}else{
			return false;
		}
	}
	/**
	* Function Name - addLabourMaterial()
	* Function Description  -   addLabourMaterial information db
	*/
	public function addLabourMaterial($data){
		//echo "<pre>";print_r($data);die;
		//$this->removeBlank($data['Type'],$data['TradeID']);
		$this->db->insert('scope',$data);
		if($this->db->insert_id()>0){
			return $this->db->insert_id();
		}else{
			return false;
		}
	}
	
	/**
	* Function Name - getLastSlamAdded()
	* Function Description  -   get last slamId on scope table
	*/
	public function getLastSlamAdded($lastSlamId){
		$this->db->select('t.name,s.*');
		$this->db->from('scope as s');
		$this->db->join('trade as t','s.TradeID=t.ID');
		$query=$this->db->where(array('SlamID'=>$lastSlamId));
		$query=$this->db->get();
		if($query->num_rows()>0){
			return $query->result_object();
		}
		
	}
	/*
	* Function Name - removeBlank()
	*/
	public function removeBlank($type,$tradeId){
		$this->db->query("DELETE FROM `scope` WHERE `Type` = '".$type."' AND `TradeID` = '".$tradeId."' AND Details=''");
	}
	/**
	* Function Name - getAllScopeData()
	* Function Description  -   get all scope data with trade detail
	*/
	public function getAllScopeData($tradeId){
		$this->db->select('t.name,s.*');
		$this->db->from('scope as s');
		$this->db->join('trade as t','s.TradeID=t.ID');
		$query=$this->db->where(array('Type'=>'M','TradeID'=>$tradeId));
		$query=$this->db->get();
		if($query->num_rows()>0){
			return $query->result_array();
		}
		
	}
	
	/**
	* Function Name - getAllScopeLabur()
	* Function Description  -   get all scope labour data with trade detail
	*/
	public function getAllScopeLabur($tradeId){
		$this->db->select('t.name,s.*');
		$this->db->from('scope as s');
		$this->db->join('trade as t','s.TradeID=t.ID');
		$query=$this->db->where(array('Type'=>'L','TradeID'=>$tradeId));
		$query=$this->db->get();
		if($query->num_rows()>0){
			return $query->result_array();
		}
		
	}
	
	/**
	* Function Name - getLastInsertedRecord()
	* Function Description  -   get last inserted record
	*/
	public function getLastInsertedRecord($id){
		$this->db->select('t.name,s.*');
		$this->db->from('scope as s');
		$this->db->join('trade as t','s.TradeID=t.ID');
		$query=$this->db->where(array('s.ID'=>$id));
		$query=$this->db->get();
		if($query->num_rows()>0){
			return $query->result_array();
		}
		
	}
	
	/**
	* Function Name - delete()
	* Function Description  -   delete scope id detail
	*/
	function delete($id=''){
		$this->db->where('ID',$id);
		$query=$this->db->delete('scope');
		if($query){
			
			return true;
		}
	}
	
	/**
	* Function Name - editScopeM()
	* Function Description  -   edit scope  table of type m
	*/
	function editScopeM($id){
		$this->db->where('ID',$id);
		$data=$this->input->post();
		$data['subtotal']=$data['Cost'];
		$datas['Cost']=$data['Cost']*(1+($data['waste']/100))*(1+($data['tax']/100));
		unset($data['ID'],$data['Cost']);
		$datas['details']=json_encode($data);
		if($this->db->update('scope',$datas)){
			return true;
		}
	}
	
	/**
	* Function Name - getTrades()
	* Function Description  -   get all trades from  db(trade table)
	*/
	function getTrades(){
		$query=$this->db->get('trade');
		if($query->num_rows()>0){
			return $query->result_object();
		}
	}
	
	/**
	* Function Name - getTradesScope()
	* Function Description  -   get trade ids from  scope acc to type
	*/
	function getTradesScope($type,$jobId){
		if(!empty($type) && !empty($jobId)){
			$this->db->distinct('s.TradeID');
			$this->db->select('s.TradeID');
			$this->db->from('scope as s');
			$this->db->join('slam as sl','s.SlamID=sl.ID');
			$this->db->where(array('s.Type'=>$type,'sl.JobID'=>$jobId));
			$query=$this->db->get();
			//echo $this->db->last_query();die;
			if($query->num_rows()>0){
				//converted result to 1d
				foreach ($query->result_array() as $value1){
					foreach ($value1 as $value){
						$newString[]=$value;
					}
				}
				return $string=implode(", ", $newString);
			}
			
		}
	}
	
	/**
	* Function Name - deleteTrade()
	* Function Description  -   delete trade information from scope
	*/
	function deleteTrade($id,$type){
		$this->db->where(array('TradeID'=>$id,'Type'=>$type));
		$this->db->delete('scope');
		//echo $this->db->last_query();die;
	}
	
	/**
	* Function Name - updateEstimate()
	* Function Description  -   update estimate into db
	*/
	function updateEstimate(){
		
		$SlamID=$this->input->post('slamId');
		$data['Estimate']=$this->input->post('estimate');
		$this->db->where('ID',$SlamID);
		if($this->db->update('slam',$data)){
			return $data['Estimate'];
		}
	}
	
	/**
	* Function Name - getJobDetail()
	* Function Description  -   get job detail with slam id
	*/
	function getJobDetail($id){
		$this->db->select('s.JobID,j.*');
		$this->db->from('slam as s');
		$this->db->join('job as j','s.JobID=j.ID');
		$this->db->where(array('s.ID'=>$id));
		$query=$this->db->get();
		//echo $this->db->last_query();die;
		if($query->num_rows()>0){
			return $query->row();
		}
	}
	function getPhoneDetail($cid='',$type=''){
		$this->db->select('cp.PhoneNumberID,p.CountryCode,p.AreaCode,p.PhoneType,p.Number');
		$this->db->from('company_phone_number as cp');
		$this->db->join('phone_number as p','p.ID=cp.PhoneNumberID');
		//$this->db->join('company_location as cl','cl.CompanyID=c.ID','left');
		//$this->db->join('address as a','a.ID=cl.AddressID','left');*/
		$this->db->where(array('cp.CompanyID'=>$cid,'cp.DeletedBy'=>NULL,'p.DeletedBy'=>Null,'p.PhoneType'=>$type));
		$query=$this->db->get();
		//echo $this->db->last_query();die;
		if($query->num_rows()>0){
			$data=$query->row_array();
			return $data;
		}
	}
	/**
	* Function Name - getLocationDetail()
	* Function Description  - get location detail with job id
	*/
	function getLocationDetail($id){
		$this->db->select('c.Name as company_name,c.Logo,c.ID as company_id,a.*,cl.AddressID');
		$this->db->from('job as j');
		$this->db->join('company as c','j.CompanyID=c.ID');
		$this->db->join('company_location as cl','cl.CompanyID=c.ID','left');
		$this->db->join('address as a','a.ID=cl.AddressID','left');
		$this->db->where(array('j.ID'=>$id,'a.DeletedBy'=>NULL));
		$query=$this->db->get();
		//echo $this->db->last_query();die;
		if($query->num_rows()>0){
			$data=$query->row_array();
			$data['phoneFax']=$this->getPhoneDetail($data['company_id'],'fax');//internal method
			$data['phoneOffice']=$this->getPhoneDetail($data['company_id'],'office');//internal method
			//echo "<pre>";print_r($data);
			return $data;
		}
	}
}