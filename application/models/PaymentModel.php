<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 

class PaymentModel extends CI_Model {

	/**

	* Function Name - searchData()

	* Function Description  -   Search payment Data

	*/	

	public function searchEntityData($postData = '',$offset = '0',$num = ''){

		$this->db->select("CONCAT(person.FirstName,' ', person.LastName) AS PersonName,vendor.Name as VendorName,miscellaneous.Name ,entity.ID as EntityID,CONCAT(client.FirstName, ' ', client.LastName) AS ClientName, person.EntityID as pentity, vendor.EntityID as ventity, client.EntityID as centity, person.ID as PersonID, vendor.ID as vendorID, client.ID as clientID ",false);

		$this->db->from(TABLE_ENTITY.' AS entity');		

		

		$this->db->join(TABLE_PERSON." AS person", "entity.ID = person.EntityID and person.CompanyID = '".$this->session->userdata('CompanyID')."' ", "left");

		$this->db->join(TABLE_VENDOR." AS vendor", "entity.ID = vendor.EntityID and vendor.CompanyID = '".$this->session->userdata('CompanyID')."' ", "left");

		$this->db->join(TABLE_CLIENT." AS client", "entity.ID = client.EntityID and client.CompanyID = '".$this->session->userdata('CompanyID')."' ", "left");

		$this->db->join(TABLE_MISCELLANEOUS." AS miscellaneous", "entity.ID = miscellaneous.EntityID and miscellaneous.CompanyID = '".$this->session->userdata('CompanyID')."' ", "left");

		

		$whereSearch = "entity.DeletedBy is NULL  ";

		if(isset($postData['entity_name']) && $postData['entity_name']!="") {			



			$whereSearch.= " and (person.FirstName like '%".$postData['entity_name']."%' and person.CompanyID = '".$this->session->userdata('CompanyID')."' and person.DeletedBy is NULL)";		



			$whereSearch.= " or (miscellaneous.Name like '%".$postData['entity_name']."%' and miscellaneous.CompanyID = '".$this->session->userdata('CompanyID')."' and miscellaneous.DeletedBy is NULL)";	



			$whereSearch.= " or (client.FirstName like '%".$postData['entity_name']."%' and client.CompanyID = '".$this->session->userdata('CompanyID')."') and client.DeletedBy is NULL";			

			$whereSearch.= " or (vendor.Name like '%".$postData['entity_name']."%' and vendor.CompanyID = '".$this->session->userdata('CompanyID')."' and vendor.DeletedBy is NULL)";			



		}else {

		

			$whereSearch.= " and (person.CompanyID = '".$this->session->userdata('CompanyID')."' and person.DeletedBy is NULL)";



			

			$whereSearch.= " or (miscellaneous.CompanyID = '".$this->session->userdata('CompanyID')." and miscellaneous.DeletedBy is NULL')";

			

			$whereSearch.= " or (client.CompanyID = '".$this->session->userdata('CompanyID')."' and client.DeletedBy is NULL)";

			

			$whereSearch.= " or (vendor.CompanyID = '".$this->session->userdata('CompanyID')."' and vendor.DeletedBy is NULL)";

		}

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		if($num != NULL || $offset != NULL){

			$this->db->limit($num, $offset);

		}

		

		$this->db->group_by('vendor.Name,person.FirstName,miscellaneous.Name');

		$query = $this->db->get();

		//echo $this->db->last_query().'<br><br>';die;

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	

	public function searchClientEntityData($postData = '',$offset = '0',$num = ''){

		$this->db->select("entity.ID as EntityID,CONCAT(client.FirstName, ' ', client.LastName) AS ClientName, client.EntityID as centity, client.ID as clientID ",false);

		$this->db->from(TABLE_ENTITY.' AS entity');	

		$this->db->join(TABLE_CLIENT." AS client", "entity.ID = client.EntityID and client.CompanyID = '".$this->session->userdata('CompanyID')."' ", "inner");

		$whereSearch = "entity.DeletedBy is NULL";

		

		if(isset($postData['entity_name']) && $postData['entity_name']!="") {	



			$whereSearch.= " and (client.FirstName like '%".$postData['entity_name']."%' and client.CompanyID = '".$this->session->userdata('CompanyID')."')";

		}else {

			

			$whereSearch.= " and (client.CompanyID = '".$this->session->userdata('CompanyID')."')";

		}

		

		$this->db->order_by('client.FirstName','asc');

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			//$this->db->order_by($order_by[0],$order_by[1]);

		}

		if($num != NULL || $offset != NULL){

			$this->db->limit($num, $offset);

		}

		

		$this->db->group_by('client.EntityID');

		$query = $this->db->get();

		//echo $this->db->last_query().'<br><br>';die;

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	

	

	/**

	* Function Name - searchData()

	* Function Description  -   Search payment Data

	*/	

	public function searchData($postData = '',$offset = '0',$num = ''){

		$this->db->select("person.FirstName as PeopleName,vendor.Name as VendorName,client.FirstName as ClientName",false);

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' AS jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'inner');

		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');

		$this->db->join(TABLE_PERSON.' AS person', 'payment.EntityID = person.EntityID', 'left');

		$this->db->join(TABLE_VENDOR.' AS vendor', 'payment.EntityID = vendor.EntityID', 'left');

		$this->db->join(TABLE_CLIENT.' AS client', 'payment.EntityID = client.EntityID', 'left');

		$this->db->join(TABLE_PEOPLE.' AS people', 'people.PersonID = person.ID  ', 'left');

		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'salesperson.PeopleID = people.ID', 'left');

		$this->db->join(TABLE_SUBCONTRACTOR.' AS subcontractor', 'subcontractor.PeopleID = people.ID', 'left');

		$this->db->join(TABLE_MANAGER.' AS manager', 'manager.PeopleID = people.ID', 'left');

		$this->db->join(TABLE_SCENARIO.' AS scenario', 'scenario.JobID = job.ID ', 'left');

		$whereSearch = "payment.DeletedBy is NULL and jobbase.DeletedBy is NULL and  scenario.JobID  is null ";

		if(isset($postData['recipent_name']) && $postData['recipent_name']!="") {			

			$whereSearch.= " and (person.FirstName like '%".$postData['recipent_name']."%' and person.CompanyID IN (Select CompanyID from ".TABLE_COMPANY_USER." WHERE UserID = '".$this->session->userdata('user_id')."') ) ";

			$whereSearch.= " or (client.FirstName like '%".$postData['recipent_name']."%' and client.CompanyID IN (Select CompanyID from ".TABLE_COMPANY_USER." WHERE UserID = '".$this->session->userdata('user_id')."') ) ";

			$whereSearch.= " or (vendor.Name like '%".$postData['recipent_name']."%' and vendor.CompanyID IN (Select CompanyID from ".TABLE_COMPANY_USER." WHERE UserID = '".$this->session->userdata('user_id')."'))";			

		}

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		if($num != NULL || $offset != NULL){

			$this->db->limit($num, $offset);

		}

		$this->db->group_by('person.FirstName,client.FirstName,vendor.Name');

		$query = $this->db->get();

		//echo $this->db->last_query().'<br><br>';

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	

	/**

	* Function Name - getPayments()

	* Function Description  -   Get All Payment Details

	*/

	public function getPayments($offset = '',$num = '', $order_by = '',$postData = null,$AccountID = '',$recidtype='', $page = ''){

	

		//pr($lastPageIds);

		/* 

		Old code before 6 October 

		$paymentCredit=$this->getPaymentsCreditDebit(0,$num, $order_by,$postData,$AccountID,'credit',$lastPageIds);

		$paymentDebit=$this->getPaymentsCreditDebit(0,$num, $order_by,$postData,$AccountID,'debit',$lastPageIds);

		$payments = array_merge((array)$paymentCredit, (array)$paymentDebit); */

		// Abhi's code

		$payments = $this->getPaymentsCreditDebit_comm($offset,$num, $order_by,$postData,$AccountID,$recidtype, $page);

		//echo $this->db->last_query(); 
		//die;

		$paymentss = array();

		

		if($page=='account_list'){

			

		//pr($payments);

		foreach($payments as $payment){

			

			if($payment["EntityType"]==PAYMENT_ENTITY_EXPTOTAL){
			

			//pr($payment);die();

			$paymentss[$payment['PaymentID']]["SplitPayment"] = $this->getPaymentsByExpenseParentId(null, $payment["ExpenseParentID"]);

			$paymentss[$payment['PaymentID']]["accoutNumber"] = $payment['Credit'];

			/* $paymentss[$payment['PaymentID']]["Credit"] = $payment["Credit"];

			$paymentss[$payment['PaymentID']]["Debit"] = $payment["Debit"]; */

			

			}else{

				
			$paymentss[$payment['PaymentID']]=$payment;

			//pr($paymentss);

			}

		

			//pr($payment);

			

			if(!empty($payment)){

				$paymentArray[]=$payment;

			}

		}



		

		}else{

		

			if(!empty($payments)){

				$paymentArray=array();

				

				foreach($payments as $payment){

					if(!empty($payment)){

						$paymentArray[$payment['PaymentID']]=$payment;

					}

				}

				if($paymentArray){

					foreach($paymentArray as $key=>$val){

						$paymentss[]=$val;

					}

				}

			}

		}
        
          //pr($paymentss);

		return $paymentss;

	}

	

	

	/**

	* Function Name - getSplitPayments()

	* Function Description  -   Get All Payment Details

	*/	

	public function getSplitPayments($offset = '',$num = '', $order_by = '',$postData = null,$childparent = ''){

	

		$payments = $this->getPaymentsCreditDebit_split($offset,$num, $order_by,$postData,$childparent);

		

		if(!empty($payments)){

			$paymentArray=array();

			

			foreach($payments as $payment){

				if(!empty($payment)){

					$paymentArray[$payment['PaymentID']]=$payment;

				}

			}

			if($paymentArray){

				foreach($paymentArray as $key=>$val){

					$paymentss[]=$val;

				}

			}

		}

		$paymentSlice=$paymentss;

		if($_GET['debug']==1){

			//pr($paymentss);

			echo $offset;

			echo "<br/>";

			echo "NUmber".$num;

			echo "<br/>";

		}  

		return $paymentss;

	}

	

	

	

	/**

	* Function Name - getPayments()

	* Function Description  -   Get All Payment Details

	*/	

	public function getPaymentsNew($offset = '',$num = '', $order_by = '',$postData = null,$AccountID = '',$lastPageIds = ''){

	

		

		$paymentCredit=$this->getPaymentsCreditDebit(0,$num, $order_by,$postData,$AccountID,'credit',$lastPageIds);

		$paymentDebit=$this->getPaymentsCreditDebit(0,$num, $order_by,$postData,$AccountID,'debit',$lastPageIds);

		$payments = array_merge((array)$paymentCredit, (array)$paymentDebit);

		

		if(!empty($payments)){

			$paymentArray=array();

			

			foreach($payments as $payment){

				if(!empty($payment)){

					$paymentArray[$payment['PaymentID']]=$payment;

				}

			}

			if($paymentArray){

				foreach($paymentArray as $key=>$val){

					$paymentss[]=$val;

				}

			}

		}

		$paymentSlice=$paymentss;

		if($_GET['debug']==1){

			//pr($paymentss);

			

			echo $offset;

			echo "<br/>";

			echo "NUmber".$num;

			echo "<br/>";

			

			

			

		}  

		if($offset>0 || $num>0) { 

			$paymentSlice=array_slice ($paymentss, $offset, $num); 

		}

		return $paymentss;

		

	}

	

	/**

	* Function Name:-getPaymentsCredit

	* Function Description - Get all payments in which account number is matched with either a credit or debit payment

	*/

	public function getPaymentsCreditDebit($offset = '',$num = '', $order_by = '',$postData = null,$AccountID = '',$relationType,$lastPageIds){

	$string = '';

	$lastPageIds = array_unique($lastPageIds);

	

		foreach($lastPageIds as $id){

		

			$string.= $id.",";

		}

		



		$paymentAccountType='';

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			$resultAccount=$this->UniversalModel->getRecord(TABLE_ACCOUNT,array('Number' => $AccountID));

			$paymentAccountType=$resultAccount->Type;

		}

		

		$cashBankAccountName=$this->getAccountInfoWithNameCat('Cash','Name');

		$bankCategoryAccount=$this->getAccountInfoWithNameCat('Bank','Category'); 

		

		$UserCompanyRoleList =  $this->getCompanyPersonRoleList();

		

		$selectQuery="jobbase.Name,jobbase.id as JobBaseID,payment.Id as PaymentID, payment.ExpenseParentID as ExpenseParentID, payment.JobBaseEntityID, payment.Date, payment.Amount, payment.CheckNum, payment.Note,payment.EntityID, payment.EntityType,vendor.Name as VendorName,	CONCAT(client.FirstName,space(5),".", client.LastName) AS ClientName,miscellaneous.Name as miscellaneousName,job.JobNumber,job.JobPreset,CONCAT(clientjob.FirstName,space(5),".", clientjob.LastName) AS JobClientName, CONCAT(person.FirstName, space(5),".", person.LastName) AS PeopleName, client.ID as ClientID, payment.TransactionType as transtypename, person.ID as PersonID,vendor.ID as VendorID, payment.Credit, payment.Debit, payment.PaymentTypeID,account.Name as AccountName,account.Type as AccountType,payment.ParentID,person_role.CompanyRoleID";

		$selectQuery.=", IF(".$relationType."=credit, 'creditAccountType', account.Name) paymentAccountName";

		//joins

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' as jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'left');

		$this->db->join(TABLE_JOB." AS job ", "job.JobBaseID = jobbase.ID and job.CompanyID = '".$this->session->userdata('CompanyID')."'", "left");

		$this->db->join(TABLE_CLIENT.' AS clientjob', 'job.ClientID = clientjob.ID', 'left');

		$this->db->join(TABLE_PERSON.' AS person', 'payment.EntityID = person.EntityID', 'left');

		

		(($relationType=='credit')?$this->db->join(TABLE_ACCOUNT.' AS account', 'payment.Credit = account.Number'):$this->db->join(TABLE_ACCOUNT.' AS account', 'payment.Debit = account.Number','left'));

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'left');

		$this->db->join(TABLE_VENDOR.' AS vendor', 'payment.EntityID = vendor.EntityID', 'left');

		$this->db->join(TABLE_CLIENT.' AS client', 'payment.EntityID = client.EntityID', 'left');

		$this->db->join(TABLE_MISCELLANEOUS.' AS miscellaneous', 'payment.EntityID = miscellaneous.EntityID', 'left');

		

		if($postData['payment_id']){

			$payment_id=$postData['payment_id'];

			$ParentID=$postData['ParentID'];

			if($postData['payment_id']!='' && $postData['ParentID']!=''){

				//$whereSearch= "payment.DeletedBy is NULL and payment.ID != '".$payment_id."' AND ParentID='".$ParentID."' AND Credit!='".$cashBankAccountName."' AND Debit!='".$bankCategoryAccount."'";

				$whereSearch= "payment.DeletedBy is NULL and payment.ID != '".$payment_id."' AND ParentID='".$ParentID."'";

			}else{

				$whereSearch= "payment.DeletedBy is NULL and payment.ID = '".$payment_id."'";

			}

		}else{

			if($this->input->get('clear')!=1 && $this->input->get('deposit')!=1 && $this->input->get('payout')!=1){

					$whereSearch = "payment.DeletedBy is NULL AND payment.EntityType!='PAY' ";

			}

			else if($this->input->get('deposit')==1){

				$whereSearch = "payment.DeletedBy is NULL and payment.ParentID is NULL and payment.EntityType='DEP' ";

			}

			else if($this->input->get('payout')==1){

				$whereSearch = "payment.DeletedBy is NULL and payment.EntityType='PAY' ";

			}else{

				$whereSearch = "payment.DeletedBy is NULL ";

			}

			if(isset($postData['name']) && $postData['name']!="") {	

				$whereSearch.= " and jobbase.Name like '%".cleanStr($postData['name'])."%'";

			}

			if(isset($postData['keyword']) && $postData['keyword']!="") {

				$whereSearch.= " and  client.FirstName like  '%".$postData['keyword']."%'";

			}

			

			if(isset($postData['type']) && $postData['type']!="") {	

				if($postData['type'] == COMPANY_ROLE_SALEPERSON) {

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_SALEPERSON."'";	

				}

				elseif($postData['type'] == COMPANY_ROLE_MANAGER) {

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_MANAGER."'";	

				}

				elseif($postData['type'] == COMPANY_ROLE_SUBCONTRACTOR) {					

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_SUBCONTRACTOR."'";

				}

				elseif($postData['type'] == COMPANY_ROLE_INSURANCEADJUSTER) {					

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."'";

				}

				elseif($postData['type'] == ROLE_VENDOR) {

					$whereSearch.= " and payment.EntityID = vendor.EntityID";

				}

				elseif($postData['type'] == ROLE_MISCELLANEOUS) {				

					$whereSearch.= " and payment.EntityID = miscellaneous.EntityID and  miscellaneous.CompanyID = '".$this->session->userdata('CompanyID')."'";

				}		

			}

			if(isset($postData['job_no']) && $postData['job_no']!="") {		  

				$whereSearch.= " and job.JobNumber like '%".$postData['job_no']."%'";			

			}

			if(isset($postData['jobnumber']) && $postData['jobnumber']!="") {			

				$whereSearch.= " and job.JobNumber  =  '".$postData['jobnumber']."'";			

			}

			if(isset($postData['client_job']) && $postData['client_job']!="") {			

				$whereSearch.=  " and ( (client.FirstName like '%".addslashes($postData['client_job'])."%') OR  (client.LastName like '%".addslashes($postData['client_job'])."%') OR (job.JobNumber like '%".addslashes($postData['client_job'])."%') OR (job.JobPreset like '%".addslashes($postData['client_job'])."%') OR  (CONCAT( job.JobPreset,  '-', job.JobNumber ) LIKE  '%".addslashes($postData['client_job'])."%') OR  (CONCAT( client.FirstName,' ', client.LastName ) LIKE  '%".addslashes($postData['client_job'])."%') ) and  client.DeletedBy is NULL ";



			}

			if(isset($postData['recipent_name']) && $postData['recipent_name']!="") {			

				$whereSearch.= " and person.FirstName like '%".$postData['recipent_name']."%'";

				$whereSearch.= " or client.FirstName like '%".$postData['recipent_name']."%'";

				$whereSearch.= " or vendor.Name like '%".$postData['recipent_name']."%'";			

			}

			if(isset($postData['check_no']) && $postData['check_no']!="") {		

				$whereSearch.=  " and payment.CheckNum like '%".$postData['check_no']."%'";			

			}		

			if((isset($postData['start_date']) && $postData['start_date']!="") && (isset($postData['end_date']) && $postData['end_date']!="") )   {

				$whereSearch.= " and payment.Date between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime(trim($postData['end_date'])))."'";

			}	

			if((isset($postData['amount_start']) && $postData['amount_start']!="") && (isset($postData['amount_end']) && $postData['amount_end']!="") )   {

				$whereSearch.= " and payment.Amount between  '".$postData['amount_start']."' and '".$postData['amount_end']."'";

			}

			if(isset($postData['social_sec']) && $postData['social_sec']!="") {			

				$whereSearch.= " and people.SocialSecurityNumber like '%".$postData['social_sec']."%'";			

			}

			if(isset($UserCompanyRoleList) && count($UserCompanyRoleList)>0 && is_array($UserCompanyRoleList)){

				$SearhRoleJob =  '';

				$i = 1;

				foreach($UserCompanyRoleList as $roleList){

					if($i!=1){

						$SearhRoleJob.= ' OR ';

					}						

					if($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER){

						$SearhRoleJob.= "   ( payment.LocationID = '".$roleList['CompanyID']."')";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON){

						$SearhRoleJob.= "  ( ( payment.LocationID = '".$roleList['CompanyID']."') and person.ID ='".$roleList['PersonID']."')";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER){

						$SearhRoleJob.= "  ( ( payment.LocationID = '".$roleList['CompanyID']."') and person_role.PersonID ='".$roleList['PersonID']."')";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER){

						$SearhRoleJob.= "  (( payment.LocationID = '".$roleList['CompanyID']."') and insurance_adjuster.PersonID ='".$roleList['PersonID']."')";

					}else {

						$SearhRoleJob.= "   (payment.LocationID = '".$this->session->userdata('CompanyID')."')";

										

					}

					$i++;	

				}

				if($SearhRoleJob!=""){

					$SearhRoleJob = ' and ( '.$SearhRoleJob.' )';

				}

				$whereSearch.=$SearhRoleJob;

			}

			if($postData['undeposit_payment']!=1){

				if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

					switch($paymentAccountType){

						case 'Expense':

						case 'Asset':

						$selectQuery.=", CASE ".$AccountID." WHEN payment.Credit THEN - payment.amount WHEN payment.Debit THEN payment.amount END as Amount";

						break;

						case 'Liability':

						case 'Equity':

						$selectQuery.=", CASE ".$AccountID." WHEN payment.Debit THEN - payment.amount WHEN payment.Credit THEN payment.amount END as Amount";



					}

					$whereSearch.= " and (payment.Debit = '".$AccountID."' or payment.Credit = '".$AccountID."')";

				}

			}

			if(!isset($postData['payment_id'])){	

				$whereSearch.= " and (payment.LocationID = '".$this->session->userdata('CompanyID')."' OR job.CompanyID = '".$this->session->userdata('CompanyID')."')";

				

			}

		}

		$string = rtrim($string,",");

		if($string!=""){

		$whereSearch.=" and payment.ID NOT IN ($string)";

		}

		

		//echo $whereSearch;

		$this->db->select($selectQuery, false);

		

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('payment.ID');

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

	* Function Name:-getExpTotal

	* Function Description - get ids of child split payment

	* Author : Abhi

	*/

	function getChildPaymentRec($where){

	$selectQuery = " * from `".TABLE_PAYMENT."` ".$where." ";

	$this->db->select($selectQuery, false);

	$query = $this->db->get();

	// $this->db->last_query();

		

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	

	

	}

	

	

	

	

	/**

	* Function Name:-getExpTotal

	* Function Description - get ids of child split payment

	* Author : Abhi

	*/

	function getExpTotal(){

	

	$sqlQ = "select GROUP_CONCAT(id order by ID desc) as PIDS from ".TABLE_PAYMENT." where `ExpenseParentID` IS NOT NULL and `EntityType` != 'ExpTotal' and LocationID = '".$this->session->userdata('CompanyID')."' ";

	

	

	$query = $this->db->query($sqlQ);

	// $this->db->last_query();

		if( $query->num_rows() > 0 ){

			$d = $query->first_row('array');

			return rtrim(trim($d['PIDS']),',');

			

		}else{

			return false;

		}

	

	}

	

	

	/**

	* Function Name:-getPaymentsCreditDebit_comm

	* Function Description - Get all payments in which account number is matched with either a credit or debit payment

	* Author : Abhi

	*/

	

	public function getPaymentsCreditDebit_comm($offset = '',$num = '', $order_by = '',$postData = null,$AccountID = '',$recidtype='', $page = '', $countrow=false ){

		

		/* pr($postData);

		die; */

		$pids =  $this->getExpTotal();

		$paymentAccountType='';

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			$resultAccount = $this->UniversalModel->getRecord(TABLE_ACCOUNT,array('Number' => $AccountID));

			$paymentAccountType=$resultAccount->Type;

		}

		

		$cashBankAccountName=$this->getAccountInfoWithNameCat('Cash','Name');

		$bankCategoryAccount=$this->getAccountInfoWithNameCat('Bank','Category'); 

		

		$UserCompanyRoleList =  $this->getCompanyPersonRoleList();

		

		$selectQuery="jobbase.Name,jobbase.id as JobBaseID,payment.Id as PaymentID,payment.JobBaseEntityID,payment.Date,payment.Amount,payment.CheckNum,payment.Note,payment.EntityID,payment.EntityType,vendor.Name as VendorName,	CONCAT(client.FirstName,space(5),".", client.LastName) AS ClientName,miscellaneous.Name as miscellaneousName,job.JobNumber,job.JobPreset,CONCAT(clientjob.FirstName,space(5),".", clientjob.LastName) AS JobClientName,CONCAT(person.FirstName,space(5),".", person.LastName) AS PeopleName,client.ID as ClientID,person.ID as PersonID,vendor.ID as VendorID,payment.Credit,payment.Debit,payment.PaymentTypeID,account.Category as acCategory, account.Name as AccountName, account.Type as AccountType, account1.Name as Debitname, payment.ParentID, payment.OpenSplitCheck, payment.SplitCheckParentID, payment.ExpenseParentID, person_role.CompanyRoleID , if(payment.EntityType='CLT',account.Name,account1.Name) as paymentCategory, payment.PaymentTypeID, payType.Name as payTypeName ";

		//$selectQuery.=", IF(".$relationType."=credit, 'creditAccountType', account.Name) paymentAccountName";

		//joins

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' as jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'left');

		$this->db->join(TABLE_JOB." AS job ", "job.JobBaseID = jobbase.ID and job.CompanyID = '".$this->session->userdata('CompanyID')."'", "left");

		$this->db->join(TABLE_CLIENT.' AS clientjob', 'job.ClientID = clientjob.ID', 'left');

		$this->db->join(TABLE_PERSON.' AS person', 'payment.EntityID = person.EntityID', 'left');

		$this->db->join(TABLE_ACCOUNT.' AS account', "payment.Credit = account.Number and account.CompanyID = '".$this->session->userdata('CompanyID')."'");

		$this->db->join(TABLE_ACCOUNT.' AS account1', "payment.Debit = account1.Number and account1.CompanyID = '".$this->session->userdata('CompanyID')."'");

			

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'left');

		$this->db->join(TABLE_VENDOR.' AS vendor', 'payment.EntityID = vendor.EntityID', 'left');

		$this->db->join(TABLE_CLIENT.' AS client', 'payment.EntityID = client.EntityID', 'left');

		$this->db->join(TABLE_MISCELLANEOUS.' AS miscellaneous', 'payment.EntityID = miscellaneous.EntityID', 'left');

		//$this->db->join(TABLE_PAYMENT_SPLITCHECK.' AS split', 'split.PaymentCheckNum = payment.CheckNum', 'left');

		$this->db->join(TABLE_PAYMENT_TYPE.' AS payType', 'payType.ID = payment.PaymentTypeID', 'left');

		

		if($postData['payment_id']){

			$payment_id=$postData['payment_id'];

			$ParentID=$postData['ParentID'];

			if($postData['payment_id']!='' && $postData['ParentID']!=''){



				//$whereSearch= "payment.DeletedBy is NULL and payment.ID != '".$payment_id."' AND ParentID='".$ParentID."' AND Credit!='".$cashBankAccountName."' AND Debit!='".$bankCategoryAccount."'";

				$whereSearch= "payment.DeletedBy is NULL and payment.ID != '".$payment_id."' AND ParentID='".$ParentID."'";

			}else{

				$whereSearch= "payment.DeletedBy is NULL and payment.ID = '".$payment_id."'";

			}

		}else{

			if($this->input->get('clear')!=1 && $this->input->get('deposit')!=1 && $this->input->get('payout')!=1){

					$whereSearch = "payment.DeletedBy is NULL AND payment.EntityType!='PAY' ";

			}

			else if($this->input->get('deposit')==1){

				$whereSearch = "payment.DeletedBy is NULL and payment.ParentID is NULL and payment.EntityType='DEP' ";

			}

			else if($this->input->get('payout')==1){

				$whereSearch = "payment.DeletedBy is NULL and payment.EntityType='PAY' ";

			}else{

				$whereSearch = "payment.DeletedBy is NULL ";

			}

			if(isset($postData['name']) && $postData['name']!="") {	

				$whereSearch.= " and jobbase.Name like '%".cleanStr($postData['name'])."%'";

			}

			if(isset($postData['keyword']) && $postData['keyword']!="") {

				$whereSearch.= " and  client.FirstName like  '%".$postData['keyword']."%'";

			}

			

			if(isset($postData['type']) && $postData['type']!="") {	

				if($postData['type'] == COMPANY_ROLE_SALEPERSON) {

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_SALEPERSON."'";	

				}

				elseif($postData['type'] == COMPANY_ROLE_MANAGER) {

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_MANAGER."'";	

				}

				elseif($postData['type'] == COMPANY_ROLE_SUBCONTRACTOR) {					

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_SUBCONTRACTOR."'";

				}

				elseif($postData['type'] == COMPANY_ROLE_INSURANCEADJUSTER) {					

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."'";

				}

				elseif($postData['type'] == ROLE_VENDOR) {

					$whereSearch.= " and payment.EntityID = vendor.EntityID";

				}

				elseif($postData['type'] == ROLE_MISCELLANEOUS) {				

					$whereSearch.= " and payment.EntityID = miscellaneous.EntityID and  miscellaneous.CompanyID = '".$this->session->userdata('CompanyID')."'";

				}		

			}

			if(isset($postData['job_no']) && $postData['job_no']!="") {		  

				$whereSearch.= " and job.JobNumber like '%".$postData['job_no']."%'";			

			}elseif(isset($postData['SS_finance_job']) && $postData['SS_finance_job']!="") {		  

				$whereSearch.= " and job.JobNumber like '%".$postData['SS_finance_job']."%'";			

			}

			

			if(isset($postData['jobnumber']) && $postData['jobnumber']!="") {			

				$whereSearch.= " and job.JobNumber  =  '".$postData['jobnumber']."'";			

			}

			if(isset($postData['client_job']) && $postData['client_job']!="") {			

				$whereSearch.=  " and ( (client.FirstName like '%".addslashes($postData['client_job'])."%') OR  (client.LastName like '%".addslashes($postData['client_job'])."%') OR (job.JobNumber like '%".addslashes($postData['client_job'])."%') OR (job.JobPreset like '%".addslashes($postData['client_job'])."%') OR  (CONCAT( job.JobPreset,  '-', job.JobNumber ) LIKE  '%".addslashes($postData['client_job'])."%') OR  (CONCAT( client.FirstName,' ', client.LastName ) LIKE  '%".addslashes($postData['client_job'])."%') ) and  client.DeletedBy is NULL ";



			}

			if(isset($postData['recipent_name']) && $postData['recipent_name']!="") {			

				$whereSearch.= " and person.FirstName like '%".$postData['recipent_name']."%'";

				$whereSearch.= " or client.FirstName like '%".$postData['recipent_name']."%'";

				$whereSearch.= " or vendor.Name like '%".$postData['recipent_name']."%'";			

			}elseif(isset($postData['SS_finance_payee']) && $postData['SS_finance_payee']!="") {			

				$whereSearch.= " and CONCAT(person.FirstName,' ',person.LastName) like '%".trim($postData['SS_finance_payee'])."%'";

				$whereSearch.= " or CONCAT(client.FirstName,' ',client.LastName) like '%".trim($postData['SS_finance_payee'])."%'";

				$whereSearch.= " or vendor.Name like '%".$postData['SS_finance_payee']."%'";			

			}

			

			if(isset($postData['check_no']) && $postData['check_no']!="") {		

				$whereSearch.=  " and payment.CheckNum like '%".$postData['check_no']."%'";			

			}elseif(isset($postData['SS_finance_check_min']) && $postData['SS_finance_check_min']!="" && isset($postData['SS_finance_check_max']) && $postData['SS_finance_check_max']!="" ) {

				$whereSearch.=  " and payment.CheckNum*1 between '".$postData['SS_finance_check_min']."' and '".$postData['SS_finance_check_max']."'";			

			}

			

			$whereSearch.=  " and payment.Amount != '0.00'  ";			

			// and payment.EntityType = 'SPLIT'

			

			if((isset($postData['start_date']) && $postData['start_date']!="") && (isset($postData['end_date']) && $postData['end_date']!="") )   {

				$whereSearch.= " and payment.Date between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime(trim($postData['end_date'])))."'";

			}elseif((isset($postData['SS_finance_start_date']) && $postData['SS_finance_start_date']!="") && (isset($postData['SS_finance_end_date']) && $postData['SS_finance_end_date']!="") )   {

				$whereSearch.= " and payment.Date between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['SS_finance_start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime(trim($postData['SS_finance_end_date'])))."'";

			}	

			

			if((isset($postData['SS_finance_payment_category']) && $postData['SS_finance_payment_category']!="")  )   {

			

			if($postData['SS_finance_payment_category']=='Deposits'){

			$whereSearch.= " and (payment.ParentID > 0 ) ";

			}else{

			   $whereSearch.= " and (payment.Debit = '".$postData['SS_finance_payment_category']."' or payment.Credit = '".$postData['SS_finance_payment_category']."') ";

			}

				

			}

			

			if((isset($postData['amount_start']) && $postData['amount_start']!="") && (isset($postData['amount_end']) && $postData['amount_end']!="") )   {

				$whereSearch.= " and payment.Amount between  '".$postData['amount_start']."' and '".$postData['amount_end']."'";

			}elseif((isset($postData['SS_finance_amount_min']) && $postData['SS_finance_amount_min']!="") && (isset($postData['SS_finance_amount_max']) && $postData['SS_finance_amount_max']!="") )   {

				$whereSearch.= " and payment.Amount between  '".$postData['SS_finance_amount_min']."' and '".$postData['SS_finance_amount_max']."'";

			}

			

			if(isset($postData['social_sec']) && $postData['social_sec']!="") {			

				$whereSearch.= " and people.SocialSecurityNumber like '%".$postData['social_sec']."%'";			

			}

			if(isset($UserCompanyRoleList) && count($UserCompanyRoleList)>0 && is_array($UserCompanyRoleList)){

				$SearhRoleJob =  '';

				$i = 1;

				foreach($UserCompanyRoleList as $roleList){

					if($i!=1){

						$SearhRoleJob.= ' OR ';

					}						

					if($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER){

						$SearhRoleJob.= "   ( payment.LocationID = '".$roleList['CompanyID']."')";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON){

						$SearhRoleJob.= "  ( ( payment.LocationID = '".$roleList['CompanyID']."') and (person_role.PersonID ='".$roleList['PersonID']."' or payment.CreatedBy = '".$this->session->userdata('user_id')."') )";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER){

						$SearhRoleJob.= "  ( ( payment.LocationID = '".$roleList['CompanyID']."') and (person_role.PersonID ='".$roleList['PersonID']."' or payment.CreatedBy = '".$this->session->userdata('user_id')."') )";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER){

						$SearhRoleJob.= "  (( payment.LocationID = '".$roleList['CompanyID']."') and (person_role.PersonID ='".$roleList['PersonID']."' or payment.CreatedBy = '".$this->session->userdata('user_id')."') )";

					}else {

						$SearhRoleJob.= "   (payment.LocationID = '".$this->session->userdata('CompanyID')."')";

										

					}

					$i++;	

				}

				if($SearhRoleJob!=""){

					$SearhRoleJob = ' and ( '.$SearhRoleJob.' )';

				}

				//$whereSearch.=$SearhRoleJob;

			}

			

			if($postData['undeposit_payment']!=1){

				if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

					

					// and (payment.EntityType = 'SPLIT' or payment.EntityType = 'DEP'  ) // or (payment.ParentID is NULL and payment.EntityType != 'SPLIT' )

					

					if($this->input->get('ptype')=='entity' || $recidtype=='entity'){

					

					$whereSearch.= " and payment.EntityID = '".$AccountID."' and ( payment.PaymentTypeID = '7' or payment.EntityType = '".PAYMENT_ENTITY_TYPE_PAY_BAL."' ) ";

					if($pids!=''){

					//$whereSearch.= " and payment.ID NOT IN ( $pids ) ";

					$whereSearch.= " and payment.ID NOT IN ( select id from ".TABLE_PAYMENT." where `ExpenseParentID` IS NOT NULL and `EntityType` != 'ExpTotal' and LocationID = '".$this->session->userdata('CompanyID')."' ) ";

					}

					

					$selectQuery.=", CASE '".PAYMENT_ENTITY_TYPE_PAY_BAL."' WHEN payment.EntityType THEN - payment.amount ELSE payment.amount END as Amount ";

					

					}else{

					

					/* if(($paymentAccountType == 'Asset' && $paymentAccountCategory=='Undeposited Funds' &&  $AccountNumberBeforeDecimal == '10004') || $postData['payment_id']!=''){

					

					

					

					}else{

						

					switch($paymentAccountType){

							case 'Expense':

							case 'Asset':

							$selectQuery.=", SUM(CASE ".$AccountID." WHEN payment.Credit THEN - payment.amount WHEN payment.Debit THEN payment.amount END)

							as Amount";

							break;

							case 'Liability':

							case 'Equity':

							$selectQuery.=", SUM(CASE ".$AccountID." WHEN payment.Debit THEN - payment.amount WHEN payment.Credit THEN payment.amount END)

							as Amount";

						}

					

					} */

					switch($paymentAccountType){

						case 'Expense':

						case 'Asset':

						$selectQuery.=", CASE ".$AccountID." WHEN payment.Credit THEN - payment.amount WHEN payment.Debit THEN payment.amount END as Amount";

						break;

						case 'Liability':

						case 'Equity':

						$selectQuery.=", CASE ".$AccountID." WHEN payment.Debit THEN - payment.amount WHEN payment.Credit THEN payment.amount END as Amount";

					 }

					 $whereSearch.= " and (payment.Debit = '".$AccountID."' or payment.Credit = '".$AccountID."') and account.CompanyID = '".$this->session->userdata('CompanyID')."' ";

                     // $whereSearch.= " and payment.Credit!='".$cashBankAccountName."' ";

				     // $whereSearch.= "and  (payment.Debit!='".$AccountID."' or payment.Credit!='".$cashBankAccountName."') ";

					 	
					 


					//&& $page!='balance_sheet'

					if($pids!='' ){

					//$whereSearch.= " and payment.ID NOT IN ( $pids ) ";

					$whereSearch.= " and payment.ID NOT IN ( select id from ".TABLE_PAYMENT." where `ExpenseParentID` IS NOT NULL and `EntityType` != 'ExpTotal' and LocationID = '".$this->session->userdata('CompanyID')."' ) ";

					

					}

				

					//select GROUP_CONCAT(id) as pids from ".TABLE_PAYMENT." where payment.`ExpenseParentID` IS NOT NULL and payment.`EntityType` != 'ExpTotal' 

					//$whereSearch.= " and (payment.Debit = '".$AccountID."' or payment.Credit = '".$AccountID."') and account.CompanyID = '".$this->session->userdata('CompanyID')."'  or  (payment.Debit = '".$AccountID."' or payment.Credit = '".$AccountID."') and account.CompanyID = '".$this->session->userdata('CompanyID')."' and payment.EntityType = 'ExpTotal'  )  ";

					

					//and payment.ID NOT IN (select GROUP_CONCAT(id) as pids from ".TABLE_PAYMENT." where payment.`ExpenseParentID` IS NOT NULL and payment.`EntityType` != 'ExpTotal' )

					

					

					}

					

				}elseif($page=='account_list'){

				

				$whereSearch.= " and payment.ID NOT IN ( select id from ".TABLE_PAYMENT." where `ExpenseParentID` IS NOT NULL and `EntityType` != 'ExpTotal' and LocationID = '".$this->session->userdata('CompanyID')."' ) ";

				

				}

				

			}

			

			

			if(!isset($postData['payment_id'])){	

				$whereSearch.= " and (payment.LocationID = '".$this->session->userdata('CompanyID')."' OR job.CompanyID = '".$this->session->userdata('CompanyID')."')";

				

			}

		}

		

		if(isset($postData['SS_finance_client']) && $postData['SS_finance_client']!="") {

			$whereSearch.= " and concat(client.FirstName,' ',client.LastName) like '%".$postData['SS_finance_client']."%'";



		}

		

		//echo $whereSearch;

		$this->db->select($selectQuery, false);

		

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		

		if(($paymentAccountType == 'Asset' && $paymentAccountCategory=='Undeposited Funds' &&  $AccountNumberBeforeDecimal == '10004') || $postData['payment_id']!=''){

		//$this->db->group_by('payment.ID');

		}else{

		//$this->db->group_by("IF(payment.ParentID IS NULL,payment.ID, payment.PARENTID )");

		}

		

		$this->db->group_by('payment.ID');

		//$this->db->group_by('payment.ID');

		

		if($num != NULL || $offset != NULL)

		{	

			//echo $num.', '.$offset.'';

			$this->db->limit($num, $offset);

			

		}

		

		$query = $this->db->get(); 

		

		/* if($page=='account_list'){

		echo "$AccountID";

		echo $this->db->last_query();die;

		} */

		

		if($countrow==true){

		return $query->num_rows();

		}

		

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	

	/**

	* Function Name:-getPaymentsCreditDebit_split

	* Function Description - Get all payments in which account number is matched with either a credit or debit payment

	* Author : Abhi

	*/

	

	public function getPaymentsCreditDebit_split($offset = '',$num = '', $order_by = '',$postData = null,$parentchild = ''){



		$paymentAccountType='';

		/* if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			$resultAccount=$this->UniversalModel->getRecord(TABLE_ACCOUNT,array('Number' => $AccountID));

			$paymentAccountType=$resultAccount->Type;

		} */

		

		$cashBankAccountName=$this->getAccountInfoWithNameCat('Cash','Name');

		$bankCategoryAccount=$this->getAccountInfoWithNameCat('Bank','Category'); 

		

		$UserCompanyRoleList =  $this->getCompanyPersonRoleList();

		

		$selectQuery="jobbase.Name,jobbase.id as JobBaseID,payment.Id as PaymentID,payment.JobBaseEntityID,payment.Date,payment.Amount,payment.CheckNum,payment.Note,payment.EntityID,payment.EntityType,vendor.Name as VendorName,	CONCAT(client.FirstName,space(5),".", client.LastName) AS ClientName,miscellaneous.Name as miscellaneousName,job.JobNumber,job.JobPreset,CONCAT(clientjob.FirstName,space(5),".", clientjob.LastName) AS JobClientName,CONCAT(person.FirstName,space(5),".", person.LastName) AS PeopleName,client.ID as ClientID,person.ID as PersonID,vendor.ID as VendorID,payment.Credit,payment.Debit,payment.PaymentTypeID,account.Category as acCategory, account.Name as AccountName,account.Type as AccountType,payment.ParentID, payment.OpenSplitCheck, payment.SplitCheckParentID,  person_role.CompanyRoleID";

		//$selectQuery.=", IF(".$relationType."=credit, 'creditAccountType', account.Name) paymentAccountName";

		//joins

		$this->db->from(TABLE_PAYMENT_SPLIT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' as jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'left');

		$this->db->join(TABLE_JOB." AS job ", "job.JobBaseID = jobbase.ID and job.CompanyID = '".$this->session->userdata('CompanyID')."'", "left");

		$this->db->join(TABLE_CLIENT.' AS clientjob', 'job.ClientID = clientjob.ID', 'left');

		$this->db->join(TABLE_PERSON.' AS person', 'payment.EntityID = person.EntityID', 'left');

		$this->db->join(TABLE_ACCOUNT.' AS account', 'payment.Credit = account.Number');

		$this->db->join(TABLE_ACCOUNT.' AS account1', 'payment.Debit = account1.Number');

		

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'left');

		$this->db->join(TABLE_VENDOR.' AS vendor', 'payment.EntityID = vendor.EntityID', 'left');

		$this->db->join(TABLE_CLIENT.' AS client', 'payment.EntityID = client.EntityID', 'left');

		$this->db->join(TABLE_MISCELLANEOUS.' AS miscellaneous', 'payment.EntityID = miscellaneous.EntityID', 'left');

		//$this->db->join(TABLE_PAYMENT_SPLITCHECK.' AS split', 'split.PaymentCheckNum = payment.CheckNum', 'left');split

		

		

		if($postData['payment_id']){

			$payment_id=$postData['payment_id'];

			$ParentID=$postData['ParentID'];

			if($postData['payment_id']!='' && $postData['ParentID']!=''){

				//$whereSearch= "payment.DeletedBy is NULL and payment.ID != '".$payment_id."' AND ParentID='".$ParentID."' AND Credit!='".$cashBankAccountName."' AND Debit!='".$bankCategoryAccount."'";

				$whereSearch= "payment.DeletedBy is NULL and payment.ID != '".$payment_id."' AND ParentID='".$ParentID."'";

			}else{

				$whereSearch= "payment.DeletedBy is NULL and payment.ID = '".$payment_id."'";

			}

		}else{

			if($this->input->get('clear')!=1 && $this->input->get('deposit')!=1 && $this->input->get('payout')!=1){

					$whereSearch = "payment.DeletedBy is NULL ";

			}

			else if($this->input->get('deposit')==1){

				$whereSearch = "payment.DeletedBy is NULL and payment.ParentID is NULL";

			}

			else if($this->input->get('payout')==1){

				//$whereSearch = "payment.DeletedBy is NULL and payment.EntityType='PAY' ";

			}else{

				$whereSearch = "payment.DeletedBy is NULL ";

			}

			if(isset($postData['name']) && $postData['name']!="") {	

				$whereSearch.= " and jobbase.Name like '%".cleanStr($postData['name'])."%'";

			}

			if(isset($postData['keyword']) && $postData['keyword']!="") {

				$whereSearch.= " and  client.FirstName like  '%".$postData['keyword']."%'";

			}

			

			if(isset($postData['type']) && $postData['type']!="") {	

				if($postData['type'] == COMPANY_ROLE_SALEPERSON) {

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_SALEPERSON."'";	

				}

				elseif($postData['type'] == COMPANY_ROLE_MANAGER) {

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_MANAGER."'";	

				}

				elseif($postData['type'] == COMPANY_ROLE_SUBCONTRACTOR) {					

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_SUBCONTRACTOR."'";

				}

				elseif($postData['type'] == COMPANY_ROLE_INSURANCEADJUSTER) {					

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."'";

				}

				elseif($postData['type'] == ROLE_VENDOR) {

					$whereSearch.= " and payment.EntityID = vendor.EntityID";

				}

				elseif($postData['type'] == ROLE_MISCELLANEOUS) {				

					$whereSearch.= " and payment.EntityID = miscellaneous.EntityID and  miscellaneous.CompanyID = '".$this->session->userdata('CompanyID')."'";

				}		

			}

			if(isset($postData['job_no']) && $postData['job_no']!="") {		  

				$whereSearch.= " and job.JobNumber like '%".$postData['job_no']."%'";			

			}

			if(isset($postData['jobnumber']) && $postData['jobnumber']!="") {			

				$whereSearch.= " and job.JobNumber  =  '".$postData['jobnumber']."'";			

			}

			if(isset($postData['client_job']) && $postData['client_job']!="") {			

				$whereSearch.=  " and ( (client.FirstName like '%".addslashes($postData['client_job'])."%') OR  (client.LastName like '%".addslashes($postData['client_job'])."%') OR (job.JobNumber like '%".addslashes($postData['client_job'])."%') OR (job.JobPreset like '%".addslashes($postData['client_job'])."%') OR  (CONCAT( job.JobPreset,  '-', job.JobNumber ) LIKE  '%".addslashes($postData['client_job'])."%') OR  (CONCAT( client.FirstName,' ', client.LastName ) LIKE  '%".addslashes($postData['client_job'])."%') ) and  client.DeletedBy is NULL ";



			}

			if(isset($postData['recipent_name']) && $postData['recipent_name']!="") {			

				$whereSearch.= " and person.FirstName like '%".$postData['recipent_name']."%'";

				$whereSearch.= " or client.FirstName like '%".$postData['recipent_name']."%'";

				$whereSearch.= " or vendor.Name like '%".$postData['recipent_name']."%'";			

			}

			if(isset($postData['check_no']) && $postData['check_no']!="") {		

				$whereSearch.=  " and payment.CheckNum like '%".$postData['check_no']."%'";			

			}

			

			$whereSearch.=  " and payment.Amount != '0.00'  ";			

			// and payment.EntityType = 'SPLIT'

			

			if((isset($postData['start_date']) && $postData['start_date']!="") && (isset($postData['end_date']) && $postData['end_date']!="") )   {

				$whereSearch.= " and payment.Date between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime(trim($postData['end_date'])))."'";

			}	

			if((isset($postData['amount_start']) && $postData['amount_start']!="") && (isset($postData['amount_end']) && $postData['amount_end']!="") )   {

				$whereSearch.= " and payment.Amount between  '".$postData['amount_start']."' and '".$postData['amount_end']."'";

			}

			if(isset($postData['social_sec']) && $postData['social_sec']!="") {			

				$whereSearch.= " and people.SocialSecurityNumber like '%".$postData['social_sec']."%'";			

			}

			if(isset($UserCompanyRoleList) && count($UserCompanyRoleList)>0 && is_array($UserCompanyRoleList)){

				$SearhRoleJob =  '';

				$i = 1;

				foreach($UserCompanyRoleList as $roleList){

					if($i!=1){

						$SearhRoleJob.= ' OR ';

					}						

					if($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER){

						$SearhRoleJob.= "   ( payment.LocationID = '".$roleList['CompanyID']."')";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON){

						$SearhRoleJob.= "  ( ( payment.LocationID = '".$roleList['CompanyID']."') and (person_role.PersonID ='".$roleList['PersonID']."' or payment.CreatedBy = '".$this->session->userdata('user_id')."') )";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER){

						$SearhRoleJob.= "  ( ( payment.LocationID = '".$roleList['CompanyID']."') and (person_role.PersonID ='".$roleList['PersonID']."' or payment.CreatedBy = '".$this->session->userdata('user_id')."') )";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER){

						$SearhRoleJob.= "  (( payment.LocationID = '".$roleList['CompanyID']."') and (person_role.PersonID ='".$roleList['PersonID']."' or payment.CreatedBy = '".$this->session->userdata('user_id')."') )";

					}else {

						$SearhRoleJob.= "   (payment.LocationID = '".$this->session->userdata('CompanyID')."')";

										

					}

					$i++;	

				}

				if($SearhRoleJob!=""){

					$SearhRoleJob = ' and ( '.$SearhRoleJob.' )';

				}

				//$whereSearch.=$SearhRoleJob;

			}

			if($postData['undeposit_payment']!=1){

				if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

					switch($paymentAccountType){

						case 'Expense':

						case 'Asset':

						$selectQuery.=", CASE ".$AccountID." WHEN payment.Credit THEN payment.amount WHEN payment.Debit THEN - payment.amount END as Amount";

						break;

						case 'Liability':

						case 'Equity':

						$selectQuery.=", CASE ".$AccountID." WHEN payment.Debit THEN payment.amount WHEN payment.Credit THEN - payment.amount END as Amount";



					}

					// and (payment.EntityType = 'SPLIT' or payment.EntityType = 'DEP'  ) // or (payment.ParentID is NULL and payment.EntityType != 'SPLIT' )

					

					

				}

				

				if($parentchild=='parent'){

						$rectype = 'payment.EntityType = "SPLITPARENT" and';

					}else{

						$rectype = 'payment.EntityType != "SPLITPARENT" and';

					}

					$whereSearch.= " and ( ".$rectype." payment.LocationID = '".$this->session->userdata('CompanyID')."' and payment.InvoiceParentId = '0' )";

			}

			if(!isset($postData['payment_id'])){	

				$whereSearch.= " and (payment.LocationID = '".$this->session->userdata('CompanyID')."' OR job.CompanyID = '".$this->session->userdata('CompanyID')."')";

				

			}

		}

	

		

		//echo $whereSearch;

		$this->db->select($selectQuery, false);

		

		$this->db->where($whereSearch);

		

		$this->db->group_by('payment.ID');

		if($num != NULL || $offset != NULL)

		{	

			//echo $num.', '.$offset.'';

			$this->db->limit($num, $offset);

			

		}

		

		$query = $this->db->get();//echo $this->db->last_query();die;

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	

	

	/**

	* Function Name:-getPaymentsCreditDebit_except_beginning_balance

	* Function Description - Get all payments in which account number is matched with either a credit or debit payment

	* Author : Abhi

	*/

	

	public function getPaymentsCreditDebit_except_beginning_balance($offset = '',$num = '', $order_by = '',$postData = null,$AccountID = '',$exceptid=''){



		$paymentAccountType='';

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			$resultAccount=$this->UniversalModel->getRecord(TABLE_ACCOUNT,array('Number' => $AccountID));

			$paymentAccountType=$resultAccount->Type;

		}

		

		$cashBankAccountName=$this->getAccountInfoWithNameCat('Cash','Name');

		$bankCategoryAccount=$this->getAccountInfoWithNameCat('Bank','Category'); 

		

		$UserCompanyRoleList =  $this->getCompanyPersonRoleList();

		

		$selectQuery="jobbase.Name,jobbase.id as JobBaseID,payment.Id as PaymentID,payment.JobBaseEntityID,payment.Date,payment.Amount,payment.CheckNum,payment.Note,payment.EntityID,payment.EntityType,vendor.Name as VendorName,	CONCAT(client.FirstName,space(5),".", client.LastName) AS ClientName,miscellaneous.Name as miscellaneousName,job.JobNumber,job.JobPreset,CONCAT(clientjob.FirstName,space(5),".", clientjob.LastName) AS JobClientName,CONCAT(person.FirstName,space(5),".", person.LastName) AS PeopleName,client.ID as ClientID,person.ID as PersonID,vendor.ID as VendorID,payment.Credit,payment.Debit,payment.PaymentTypeID,account.Name as AccountName,account.Type as AccountType,payment.ParentID,person_role.CompanyRoleID";

		//$selectQuery.=", IF(".$relationType."=credit, 'creditAccountType', account.Name) paymentAccountName";

		//joins

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' as jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'left');

		$this->db->join(TABLE_JOB." AS job ", "job.JobBaseID = jobbase.ID and job.CompanyID = '".$this->session->userdata('CompanyID')."'", "left");

		$this->db->join(TABLE_CLIENT.' AS clientjob', 'job.ClientID = clientjob.ID', 'left');

		$this->db->join(TABLE_PERSON.' AS person', 'payment.EntityID = person.EntityID', 'left');

		$this->db->join(TABLE_ACCOUNT.' AS account', 'payment.Credit = account.Number');

		$this->db->join(TABLE_ACCOUNT.' AS account1', 'payment.Debit = account1.Number');

		

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'left');

		$this->db->join(TABLE_VENDOR.' AS vendor', 'payment.EntityID = vendor.EntityID', 'left');

		$this->db->join(TABLE_CLIENT.' AS client', 'payment.EntityID = client.EntityID', 'left');

		$this->db->join(TABLE_MISCELLANEOUS.' AS miscellaneous', 'payment.EntityID = miscellaneous.EntityID', 'left');

		

		if($postData['payment_id']){

			$payment_id=$postData['payment_id'];

			$ParentID=$postData['ParentID'];

			if($postData['payment_id']!='' && $postData['ParentID']!=''){

				//$whereSearch= "payment.DeletedBy is NULL and payment.ID != '".$payment_id."' AND ParentID='".$ParentID."' AND Credit!='".$cashBankAccountName."' AND Debit!='".$bankCategoryAccount."'";

				$whereSearch= "payment.DeletedBy is NULL and payment.ID != '".$payment_id."' AND ParentID='".$ParentID."'";

			}else{

				$whereSearch= "payment.DeletedBy is NULL and payment.ID = '".$payment_id."'";

			}

		}else{

			if($this->input->get('clear')!=1 && $this->input->get('deposit')!=1 && $this->input->get('payout')!=1){

					$whereSearch = "payment.DeletedBy is NULL AND payment.EntityType!='PAY' ";

			}

			else if($this->input->get('deposit')==1){

				$whereSearch = "payment.DeletedBy is NULL and payment.ParentID is NULL and payment.EntityType='DEP' ";

			}

			else if($this->input->get('payout')==1){

				$whereSearch = "payment.DeletedBy is NULL and payment.EntityType='PAY' ";

			}else{

				$whereSearch = "payment.DeletedBy is NULL ";

			}

			if(isset($postData['name']) && $postData['name']!="") {	

				$whereSearch.= " and jobbase.Name like '%".cleanStr($postData['name'])."%'";

			}

			if(isset($postData['keyword']) && $postData['keyword']!="") {

				$whereSearch.= " and  client.FirstName like  '%".$postData['keyword']."%'";

			}

			

			if(isset($postData['type']) && $postData['type']!="") {	

				if($postData['type'] == COMPANY_ROLE_SALEPERSON) {

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_SALEPERSON."'";	

				}

				elseif($postData['type'] == COMPANY_ROLE_MANAGER) {

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_MANAGER."'";	

				}

				elseif($postData['type'] == COMPANY_ROLE_SUBCONTRACTOR) {					

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_SUBCONTRACTOR."'";

				}

				elseif($postData['type'] == COMPANY_ROLE_INSURANCEADJUSTER) {					

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."'";

				}

				elseif($postData['type'] == ROLE_VENDOR) {

					$whereSearch.= " and payment.EntityID = vendor.EntityID";

				}

				elseif($postData['type'] == ROLE_MISCELLANEOUS) {				

					$whereSearch.= " and payment.EntityID = miscellaneous.EntityID and  miscellaneous.CompanyID = '".$this->session->userdata('CompanyID')."'";

				}		

			}

			if(isset($postData['job_no']) && $postData['job_no']!="") {		  

				$whereSearch.= " and job.JobNumber like '%".$postData['job_no']."%'";			

			}

			if(isset($postData['jobnumber']) && $postData['jobnumber']!="") {			

				$whereSearch.= " and job.JobNumber  =  '".$postData['jobnumber']."'";			

			}

			if(isset($postData['client_job']) && $postData['client_job']!="") {			

				$whereSearch.=  " and ( (client.FirstName like '%".addslashes($postData['client_job'])."%') OR  (client.LastName like '%".addslashes($postData['client_job'])."%') OR (job.JobNumber like '%".addslashes($postData['client_job'])."%') OR (job.JobPreset like '%".addslashes($postData['client_job'])."%') OR  (CONCAT( job.JobPreset,  '-', job.JobNumber ) LIKE  '%".addslashes($postData['client_job'])."%') OR  (CONCAT( client.FirstName,' ', client.LastName ) LIKE  '%".addslashes($postData['client_job'])."%') ) and  client.DeletedBy is NULL ";



			}

			if(isset($postData['recipent_name']) && $postData['recipent_name']!="") {			

				$whereSearch.= " and person.FirstName like '%".$postData['recipent_name']."%'";

				$whereSearch.= " or client.FirstName like '%".$postData['recipent_name']."%'";

				$whereSearch.= " or vendor.Name like '%".$postData['recipent_name']."%'";			

			}

			if(isset($postData['check_no']) && $postData['check_no']!="") {		

				$whereSearch.=  " and payment.CheckNum like '%".$postData['check_no']."%'";			

			}

			

			$whereSearch.=  " and payment.Amount != '0.00' ";			

			

			

			if((isset($postData['start_date']) && $postData['start_date']!="") && (isset($postData['end_date']) && $postData['end_date']!="") )   {

				$whereSearch.= " and payment.Date between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime(trim($postData['end_date'])))."'";

			}	

			if((isset($postData['amount_start']) && $postData['amount_start']!="") && (isset($postData['amount_end']) && $postData['amount_end']!="") )   {

				$whereSearch.= " and payment.Amount between  '".$postData['amount_start']."' and '".$postData['amount_end']."'";

			}

			if(isset($postData['social_sec']) && $postData['social_sec']!="") {			

				$whereSearch.= " and people.SocialSecurityNumber like '%".$postData['social_sec']."%'";			

			}

			if(isset($UserCompanyRoleList) && count($UserCompanyRoleList)>0 && is_array($UserCompanyRoleList)){

				$SearhRoleJob =  '';

				$i = 1;

				foreach($UserCompanyRoleList as $roleList){

					if($i!=1){

						$SearhRoleJob.= ' OR ';

					}						

					if($roleList['CompanyRoleID'] == COMPANY_ROLE_OWNER){

						$SearhRoleJob.= "   ( payment.LocationID = '".$roleList['CompanyID']."')";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_SALEPERSON){

						$SearhRoleJob.= "  ( ( payment.LocationID = '".$roleList['CompanyID']."') and person_role.PersonID ='".$roleList['PersonID']."')";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_MANAGER){

						$SearhRoleJob.= "  ( ( payment.LocationID = '".$roleList['CompanyID']."') and person_role.PersonID ='".$roleList['PersonID']."')";

					}elseif($roleList['CompanyRoleID'] == COMPANY_ROLE_INSURANCEADJUSTER){

						$SearhRoleJob.= "  (( payment.LocationID = '".$roleList['CompanyID']."') and insurance_adjuster.PersonID ='".$roleList['PersonID']."')";

					}else {

						$SearhRoleJob.= "   (payment.LocationID = '".$this->session->userdata('CompanyID')."')";

										

					}

					$i++;	

				}

				if($SearhRoleJob!=""){

					$SearhRoleJob = ' and ( '.$SearhRoleJob.' )';

				}

				$whereSearch.=$SearhRoleJob;

			}

			if($postData['undeposit_payment']!=1){

				if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

					switch($paymentAccountType){

						case 'Expense':

						case 'Asset':

						$selectQuery.=", CASE ".$AccountID." WHEN payment.Credit THEN - payment.amount WHEN payment.Debit THEN payment.amount END as Amount";

						break;

						case 'Liability':

						case 'Equity':

						$selectQuery.=", CASE ".$AccountID." WHEN payment.Debit THEN - payment.amount WHEN payment.Credit THEN payment.amount END as Amount";



					}

					$whereSearch.= " and (payment.Debit = '".$AccountID."' or payment.Credit = '".$AccountID."')";

				}

			}

			if(!isset($postData['payment_id'])){	

				$whereSearch.= " and (payment.LocationID = '".$this->session->userdata('CompanyID')."' OR job.CompanyID = '".$this->session->userdata('CompanyID')."')";

				

			}

		}

	

		if($exceptid!=""){

		$whereSearch.=" and payment.ID != $exceptid ";

		}

		

		//echo $whereSearch;

		$this->db->select($selectQuery, false);

		

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('payment.ID');

		if($num != NULL || $offset != NULL)

		{	

			//echo $num.', '.$offset.'';

			$this->db->limit($num, $offset);

			

		}

		//echo $this->db->last_query();

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

				

			return $payments = $query->result_array();

			

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getPaymentsUndeposit()

	* Function Description  -   Get All Payment Details which are undeposit

	*/	

	public function getPaymentsUndeposit($offset = '',$num = '', $order_by = '',$postData = null,$AccountID = ''){

		$paymentAccountType='';

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			$resultAccount=$this->UniversalModel->getRecord(TABLE_ACCOUNT,array('Number' => $AccountID));

			$paymentAccountType=$resultAccount->Type;

		}

		$UserCompanyRoleList =  $this->getCompanyPersonRoleList();

		$selectQuery="jobbase.Name,jobbase.id as JobBaseID,payment.Id as PaymentID,payment.JobBaseEntityID,payment.Date,payment.Amount,payment.CheckNum,payment.Note,payment.EntityID,payment.EntityType,vendor.Name as VendorName,	CONCAT(client.FirstName,space(5),client.LastName) AS ClientName,miscellaneous.Name as miscellaneousName,job.JobNumber,job.JobPreset,CONCAT(clientjob.FirstName,space(5), clientjob.LastName) AS JobClientName,CONCAT(person.FirstName,space(5), person.LastName) AS PeopleName,client.ID as ClientID,person.ID as PersonID,vendor.ID as VendorID,payment.Credit,payment.Debit,payment.PaymentTypeID,account.Name as AccountName,account.Type as AccountType,payment.ParentID,person_role.CompanyRoleID";

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' as jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'left');

		$this->db->join(TABLE_JOB." AS job ", "job.JobBaseID = jobbase.ID and job.CompanyID = '".$this->session->userdata('CompanyID')."'", "left");

		$this->db->join(TABLE_CLIENT.' AS clientjob', 'job.ClientID = clientjob.ID', 'left');

		$this->db->join(TABLE_PERSON.' AS person', 'payment.EntityID = person.EntityID', 'left');

		$this->db->join(TABLE_ACCOUNT.' AS account', 'payment.Debit = account.Number', 'left');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'left');

		$this->db->join(TABLE_VENDOR.' AS vendor', 'payment.EntityID = vendor.EntityID', 'left');

		$this->db->join(TABLE_CLIENT.' AS client', 'payment.EntityID = client.EntityID', 'left');

		$this->db->join(TABLE_MISCELLANEOUS.' AS miscellaneous', 'payment.EntityID = miscellaneous.EntityID', 'left');		

		$whereSearch = "payment.DeletedBy is NULL AND payment.Debit='".$AccountID."' AND payment.Credit!='' AND payment.ParentID IS NULL AND payment.LocationID='".$this->session->userdata('CompanyID')."'";

		if($postData['undeposit_payment']!=1){

			if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

				switch($paymentAccountType){

					case 'Expense':

					case 'Asset':

						$selectQuery.=", CASE ".$AccountID." WHEN payment.Credit THEN - payment.amount WHEN payment.Debit THEN payment.amount END as Amount";

					break;

					case 'Liability':

					case 'Equity':

					$selectQuery.=", CASE ".$AccountID." WHEN payment.Debit THEN - payment.amount WHEN payment.Credit THEN payment.amount END as Amount";

				}

				$whereSearch.= " and (payment.Debit = '".$AccountID."' or payment.Credit = '".$AccountID."')";

			}

		}

		$this->db->select($selectQuery, false);

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('payment.ID');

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

	* Function Name - getPaymentsPayouts()

	* Function Description  -   Get All Payment Details which are undeposit for payout

	*/	

	public function getPaymentsPayouts($offset = '',$num = '', $order_by = '',$postData = null,$AccountID = ''){

		$paymentAccountType='';

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			$resultAccount=$this->UniversalModel->getRecord(TABLE_ACCOUNT,array('Number' => $AccountID));

			$paymentAccountType=$resultAccount->Type;

		}

		$UserCompanyRoleList =  $this->getCompanyPersonRoleList();

		$selectQuery="jobbase.Name,jobbase.id as JobBaseID,payment.Id as PaymentID,payment.JobBaseEntityID,payment.Date,payment.Amount,payment.CheckNum,payment.Note,payment.EntityID,payment.EntityType,vendor.Name as VendorName,	CONCAT(client.FirstName, client.LastName) AS ClientName,miscellaneous.Name as miscellaneousName,job.JobNumber,job.JobPreset,CONCAT(clientjob.FirstName, ' ', clientjob.LastName) AS JobClientName,CONCAT(person.FirstName, ' ', person.LastName) AS PeopleName,client.ID as ClientID,person.ID as PersonID,vendor.ID as VendorID,payment.Credit,payment.Debit,payment.PaymentTypeID,account.Name as AccountName,account.Type as AccountType,payment.ParentID,person_role.CompanyRoleID";

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' as jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'left');

		$this->db->join(TABLE_JOB." AS job ", "job.JobBaseID = jobbase.ID and job.CompanyID = '".$this->session->userdata('CompanyID')."'", "left");

		$this->db->join(TABLE_CLIENT.' AS clientjob', 'job.ClientID = clientjob.ID', 'left');

		$this->db->join(TABLE_PERSON.' AS person', 'payment.EntityID = person.EntityID', 'left');

		$this->db->join(TABLE_ACCOUNT.' AS account', 'payment.Credit = account.Number', 'left');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'left');

		$this->db->join(TABLE_VENDOR.' AS vendor', 'payment.EntityID = vendor.EntityID', 'left');

		$this->db->join(TABLE_CLIENT.' AS client', 'payment.EntityID = client.EntityID', 'left');

		$this->db->join(TABLE_MISCELLANEOUS.' AS miscellaneous', 'payment.EntityID = miscellaneous.EntityID', 'left');		

		$whereSearch = "payment.DeletedBy is NULL AND payment.Credit='".$AccountID."' AND payment.ParentID IS NULL AND account.Type='Liability'";

		if($postData['undeposit_payment']!=1){

			if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

				switch($paymentAccountType){

					case 'Expense':

					case 'Asset':

						$selectQuery.=", CASE ".$AccountID." WHEN payment.Credit THEN - payment.amount WHEN payment.Debit THEN payment.amount END as Amount";

					break;

					case 'Liability':

					case 'Equity':

					$selectQuery.=", CASE ".$AccountID." WHEN payment.Debit THEN - payment.amount WHEN payment.Credit THEN payment.amount END as Amount";

				}

				$whereSearch.= " and (payment.Debit = '".$AccountID."' or payment.Credit = '".$AccountID."')";

			}

		}

		$this->db->select($selectQuery, false);

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('payment.ID');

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

	* Function Name - getPaymentsDeposited()

	* Function Description  -   Get All Payment Details which are main parent of deposited

	*/	

	public function getPaymentsDeposited($offset = '',$num = '', $order_by = '',$postData = null,$AccountID = ''){

		$paymentAccountType='';

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			$resultAccount=$this->UniversalModel->getRecord(TABLE_ACCOUNT,array('Number' => $AccountID));

			$paymentAccountType=$resultAccount->Type;

		}

		$query2=$this->db->get_where(TABLE_ACCOUNT,array('Name'=>'Cash','CompanyID'=>$this->session->userdata('CompanyID')));

		$cashBankAccountName=$query2->row()->ID;

		$selectQuery="payment.Id as PaymentID,payment.JobBaseEntityID,payment.Date,payment.Amount,payment.CheckNum,payment.Note,payment.EntityID,payment.EntityType,job.JobNumber,payment.Credit,payment.Debit,payment.PaymentTypeID,payment.ParentID";

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' as jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'left');

		$this->db->join(TABLE_JOB." AS job ", "job.JobBaseID = jobbase.ID and job.CompanyID = '".$this->session->userdata('CompanyID')."'", "left");

		$whereSearch = "payment.DeletedBy is NULL AND payment.EntityType='DEP' AND payment.LocationID='".$this->session->userdata('CompanyID')."'";

		

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			switch($paymentAccountType){

				case 'Expense':

				case 'Asset':

					$selectQuery.=", CASE ".$AccountID." WHEN payment.Credit THEN - payment.amount WHEN payment.Debit THEN payment.amount END as Amount";

				break;

				case 'Liability':

				case 'Equity':

					$selectQuery.=", CASE ".$AccountID." WHEN payment.Debit THEN - payment.amount WHEN payment.Credit THEN payment.amount END as Amount";

			}

			

		}

		$this->db->select($selectQuery, false);

		$this->db->where($whereSearch);

		$this->db->order_by('payment.Date','desc');

		$this->db->group_by('payment.ID');

		$query = $this->db->get();

		

		//echo $this->db->last_query(); die();

		

		if( $query->num_rows() > 0 ){

			$depositRecords = $query->result_array();

			return $depositRecords;

		}else{

			return false;

		}

	}

	

	

	

	public function getPaymentsByParentID($paymentID){

		/*

		$selectQuery="jobbase.Name,

		jobbase.id as JobBaseID,

		payment.Id as PaymentID, 

		payment.JobBaseEntityID, 

		payment.Date, 

		payment.Amount, 

		payment.CheckNum,

		payment.Note, 

		payment.EntityID, 

		payment.EntityType, 

		CONCAT(client.FirstName,space(5),client.LastName) AS ClientName,

		job.JobNumber,

		job.JobPreset,

		CONCAT(clientjob.FirstName,space(5), clientjob.LastName) AS JobClientName,

		CONCAT(person.FirstName,space(5), person.LastName) AS PeopleName, 

		client.ID as ClientID,

		payment.ParentID";

		*/

		

		$selectQuery="

		payment.Id as PaymentID, 

		payment.Date, 

		payment.Amount, 

		payment.CheckNum,

		payment.Note, 

		payment.EntityID, 

		payment.EntityType, 

		CONCAT(client.FirstName,space(5),client.LastName) AS ClientName,

		job.JobNumber,

		job.JobPreset,

		CONCAT(person.FirstName,space(5), person.LastName) AS PeopleName, 

		client.ID as ClientID,

		payment.ParentID";

		

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' as jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'left');

		$this->db->join(TABLE_JOB." AS job ", "job.JobBaseID = jobbase.ID and job.CompanyID = '".$this->session->userdata('CompanyID')."'", "left");

		$this->db->join(TABLE_PERSON.' AS person', 'payment.EntityID = person.EntityID', 'left');

		$this->db->join(TABLE_ACCOUNT.' AS account', 'payment.Debit = account.Number', 'left');

		$this->db->join(TABLE_CLIENT.' AS client', 'payment.EntityID = client.EntityID', 'left');

		$whereSearch = "payment.DeletedBy is NULL AND payment.ParentID = '".$paymentID."'";

		/*

				switch($paymentAccountType){

					case 'Expense':

					case 'Asset':

						$selectQuery.=", CASE ".$AccountID." WHEN payment.Credit THEN - payment.amount WHEN payment.Debit THEN payment.amount END as Amount";

					break;

					case 'Liability':

					case 'Equity':

					$selectQuery.=", CASE ".$AccountID." WHEN payment.Debit THEN - payment.amount WHEN payment.Credit THEN payment.amount END as Amount";

				}

				$whereSearch.= " and (payment.Debit = '".$AccountID."' or payment.Credit = '".$AccountID."')";

		*/

		$this->db->select($selectQuery, false);

		$this->db->where($whereSearch);

		

		$this->db->group_by('payment.ID');

		

		$query = $this->db->get();

		//	return $query->result_array();

		//	return $paymentID; 

			return $this->db->last_query();



				

	}

	

	/**

	* Function Name - getCashBackPayments()

	* Function Description  -   Get Cash back payments which are not currently deposited

	*/	

	public function getCashBackPayments($offset = '',$num = '', $order_by = '',$postData = null,$AccountID = ''){

		$paymentAccountType='';

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			$resultAccount=$this->UniversalModel->getRecord(TABLE_ACCOUNT,array('Number' => $AccountID));

			$paymentAccountType=$resultAccount->Type;

		}

		$query2=$this->db->get_where(TABLE_ACCOUNT,array('Name'=>'Cash','CompanyID'=>$this->session->userdata('CompanyID')));

		$cashBankAccountName=$query2->row()->ID;

		$selectQuery="payment.Id as PaymentID,payment.JobBaseEntityID,payment.Date,payment.Amount,payment.CheckNum,payment.Note,payment.EntityID,payment.EntityType,payment.Credit,payment.Debit,payment.PaymentTypeID,payment.ParentID";

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$whereSearch = "payment.DeletedBy is NULL AND payment.Debit='".$cashBankAccountName."' AND payment.ParentID IS NULL";

		

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			switch($paymentAccountType){

				case 'Expense':

				case 'Asset':

					$selectQuery.=", CASE ".$AccountID." WHEN payment.Credit THEN - payment.amount WHEN payment.Debit THEN payment.amount END as Amount";

				break;

				case 'Liability':

				case 'Equity':

					$selectQuery.=", CASE ".$AccountID." WHEN payment.Debit THEN - payment.amount WHEN payment.Credit THEN payment.amount END as Amount";

			}

			

		}

		$this->db->select($selectQuery, false);

		$this->db->where($whereSearch);

		$this->db->group_by('payment.ID');

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getDepositCashPayments()

	* Function Description  -   Get deposit cash payments which are not currently deposited

	*/	

	public function getDepositCashPayments($offset = '',$num = '', $order_by = '',$postData = null,$AccountID = ''){

		$paymentAccountType='';

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			$resultAccount=$this->UniversalModel->getRecord(TABLE_ACCOUNT,array('Number' => $AccountID));

			$paymentAccountType=$resultAccount->Type;

		}

		$query2=$this->db->get_where(TABLE_ACCOUNT,array('Name'=>'Cash','CompanyID'=>$this->session->userdata('CompanyID')));

		$cashBankAccountName=$query2->row()->ID;

		$selectQuery="payment.Id as PaymentID,payment.JobBaseEntityID,payment.Date,payment.Amount,payment.CheckNum,payment.Note,payment.EntityID,payment.EntityType,payment.Credit,payment.Debit,payment.PaymentTypeID,payment.ParentID";

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$whereSearch = "payment.DeletedBy is NULL AND payment.Credit='".$cashBankAccountName."' AND payment.ParentID IS NULL";

		

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			switch($paymentAccountType){

				case 'Expense':

				case 'Asset':

					$selectQuery.=", CASE ".$AccountID." WHEN payment.Credit THEN - payment.amount WHEN payment.Debit THEN payment.amount END as Amount";

				break;

				case 'Liability':

				case 'Equity':

					$selectQuery.=", CASE ".$AccountID." WHEN payment.Debit THEN - payment.amount WHEN payment.Credit THEN payment.amount END as Amount";

			}

			

		}

		$this->db->select($selectQuery, false);

		$this->db->where($whereSearch);

		$this->db->group_by('payment.ID');

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getAccountBasePayments()

	* Function Description  -   Get Account Base Payment

	*/	

	public function getAccountBasePayments($offset = '',$num = '', $order_by = '',$postData = null,$AccountID = ''){

		$UserCompanyRoleList =  $this->getCompanyPersonRoleList();	

		$this->db->select("jobbase.Name,jobbase.id as JobBaseID,payment.Id as PaymentID,payment.JobBaseEntityID,payment.Date,payment.Amount,payment.CheckNum,payment.Note,payment.EntityID,payment.EntityType,vendor.Name as VendorName,	CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,miscellaneous.Name as miscellaneousName,job.JobNumber,job.JobPreset,CONCAT(clientjob.FirstName, ' ', clientjob.LastName) AS JobClientName,CONCAT(person.FirstName, ' ', person.LastName) AS PeopleName,client.ID as ClientID,person.ID as PersonID,vendor.ID as VendorID,account.Balance",false);

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' as jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'left');

		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'left');

		$this->db->join(TABLE_CLIENT.' AS clientjob', 'job.ClientID = clientjob.ID', 'left');

		//$this->db->join(TABLE_ACCOUNT.' AS account', 'payment.AccountID = account.ID', 'left');

		$this->db->join(TABLE_PERSON.' AS person', 'payment.EntityID = person.EntityID', 'left');		

		$this->db->join(TABLE_VENDOR.' AS vendor', 'payment.EntityID = vendor.EntityID', 'left');

		$this->db->join(TABLE_CLIENT.' AS client', 'payment.EntityID = client.EntityID', 'left');

		$this->db->join(TABLE_MISCELLANEOUS.' AS miscellaneous', 'payment.EntityID = miscellaneous.EntityID', 'left');

		

		$whereSearch = "payment.DeletedBy is NULL and jobbase.DeletedBy is NULL   ";

	

		if(isset($postData['name']) && $postData['name']!="") {	

			$whereSearch.= " and jobbase.Name like '%".cleanStr($postData['name'])."%'";

		}

		if(isset($postData['keyword']) && $postData['keyword']!="") {

			$whereSearch.= " and  client.FirstName like  '%".$postData['keyword']."%'";

		}

		

		if(isset($postData['type']) && $postData['type']!="") {	

				if($postData['type'] == COMPANY_ROLE_SALEPERSON) {

						$whereSearch.= " and salesperson.ID IS NOT NULL ";

				}elseif($postData['type'] == COMPANY_ROLE_MANAGER) {

					$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_MANAGER."'";	

				}elseif($postData['type'] == COMPANY_ROLE_SUBCONTRACTOR) {					

						$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_SUBCONTRACTOR."'";

				}elseif($postData['type'] == COMPANY_ROLE_INSURANCEADJUSTER) {					

						$whereSearch.= " and person_role.CompanyRoleID = '".COMPANY_ROLE_INSURANCEADJUSTER."'";

				}elseif($postData['type'] == ROLE_VENDOR) {

				

						$whereSearch.= " and payment.EntityID = vendor.EntityID";

				}elseif($postData['type'] == ROLE_MISCELLANEOUS) {				

						$whereSearch.= " and payment.EntityID = miscellaneous.EntityID";

				}		

		}

		if(isset($postData['job_no']) && $postData['job_no']!="") {		  $whereSearch.= " and job.JobNumber like '%".$postData['job_no']."%'";			

		}

		if(isset($postData['jobnumber']) && $postData['jobnumber']!="") {			

			$whereSearch.= " and job.JobNumber  =  '".$postData['jobnumber']."'";			

		}

		if(isset($postData['client']) && $postData['client']!="") {		

			$whereSearch.= " and job.ClientID like '%".$postData['client']."%'";			

		}

		if(isset($postData['recipent_name']) && $postData['recipent_name']!="") {

			$whereSearch.= " and person.FirstName like '%".$postData['recipent_name']."%'";

			$whereSearch.= " or client.FirstName like '%".$postData['recipent_name']."%'";

			$whereSearch.= " or vendor.Name like '%".$postData['recipent_name']."%'";			

		}



		if(isset($postData['check_no']) && $postData['check_no']!="") {		

			$whereSearch.=  " and payment.CheckNum like '%".$postData['check_no']."%'";			

		}		

		if((isset($postData['start_date']) && $postData['start_date']!="") && (isset($postData['end_date']) && $postData['end_date']!="") )   {

			$whereSearch.= " and payment.Date between  '".date($this->config->item('sitedatedbrev'),strtotime($postData['start_date']))."' and '".date($this->config->item('sitedatedbrev'),strtotime(trim($postData['end_date'])))."'";



		}	

		if((isset($postData['amount_start']) && $postData['amount_start']!="") && (isset($postData['amount_end']) && $postData['amount_end']!="") )   {

			$whereSearch.= " and payment.Amount between  '".$postData['amount_start']."' and '".$postData['amount_end']."'";

		}		

		

		if(isset($postData['social_sec']) && $postData['social_sec']!="") {			

			$whereSearch.= " and people.SocialSecurityNumber like '%".$postData['social_sec']."%'";			

		}

		if(isset($AccountID) && $AccountID!="" && $AccountID!="All") {

			if($AccountID == 'pending') {

				//$whereSearch.= " and payment.AccountID IS NULL ";

				$whereSearch.= " and payment.PaymentTypeID = '".PAYMENT_TYPE_BANK_TRANSFER."'";	

				

			}elseif($AccountID == 'cash') {

				$whereSearch.= " and payment.PaymentTypeID = '".PAYMENT_TYPE_CASH."'";

							

			}else {

				//$whereSearch.= " and payment.AccountID = '".$AccountID."'";	

				

			}

					

		}else {

				

			

		

		}

			$whereSearch.= " and (payment.LocationID = '".$this->session->userdata('CompanyID')."' OR job.CompanyID = '".$this->session->userdata('CompanyID')."')";	

		

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('payment.ID');

		if($num != NULL || $offset != NULL)

		{

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		//echo $this->db->last_query().'<br><br>';// die;

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getJobs()

	* Function Description  -   Get All Jobs Details

	*/	

	public function getJobs($offset = '',$num = '', $order_by = '',$postData = null){

		$this->db->select("jobbase.Name,jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,jobbase.Permit,jobbase.EntityID,job.JobNumber,job.ID as JobID,job.JobBaseID,job.CompanyID,jobbase.SalespersonID,job.ManagerID,job.CapDate",false);

		$this->db->from(TABLE_JOB_BASE.' AS jobbase');

		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');

		$this->db->join(TABLE_SCENARIO.' as scenario', 'scenario.JobID = job.ID  ', 'left');

		$whereSearch = "jobbase.DeletedBy is NULL and  scenario.JobID  is NULL  ";

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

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

	* Function Name - getSalesperson()

	* Function Description  -   Get All Sales person

	*/	

	public function getSalesperson($offset = '',$num = '', $order_by = '',$postData = null){

		$this->db->select("person.ID as  PersonID,person.FirstName,person.LastName,person.EntityID,CONCAT(person.FirstName, ' ', person.LastName) AS SalePersonName,salesperson.ID as salespersonID,",FALSE);

		$this->db->from(TABLE_PERSON.' AS person');

	//	$this->db->join(TABLE_PEOPLE.' AS people', 'people.PersonID = person.ID', 'inner');

		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'salesperson.PersonID = person.ID', 'left');

		$whereSearch = "person.DeletedBy is NULL ";		

		$whereSearch.= " and salesperson.ID IS NOT NULL ";

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true && $this->session->userdata('CompanyID')!=''){

			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('CompanyID').")";

		}

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('person.ID'); 

		if($num != NULL || $offset != NULL)

		{

			$this->db->limit($num, $offset);

		}

		

		$query = $this->db->get();

		//echo $this->db->last_query(); //die();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	/**

	* Function Name - getManager()

	* Function Description  -   Get All Manager

	*/

	public function getManager($offset = '',$num = '', $order_by = '',$postData = null){

		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS ManagerName,person.EntityID",FALSE);

		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');

		$whereSearch = "person.DeletedBy is NULL ";

		$whereSearch.= " and person_role.CompanyRoleID ='".COMPANY_ROLE_MANAGER."'";

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){

			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('CompanyID').")";

		}

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('person.ID'); 

		if($num != NULL || $offset != NULL){

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		if($_GET['debug']==1){

			echo $this->db->last_query();die;

		}	

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getGeneralManager()

	* Function Description  -   Get All General Manager

	* Shakti 2-1-2018

	*/

	public function getGeneralManager($offset = '',$num = '', $order_by = '',$postData = null){

		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS ManagerName,person.EntityID",FALSE);

		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');

		$whereSearch = "person.DeletedBy is NULL ";

		$whereSearch.= " and person_role.CompanyRoleID ='".COMPANY_ROLE_GENERAL_MANAGER."'";

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){

			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('CompanyID').")";

		}

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('person.ID'); 

		if($num != NULL || $offset != NULL){

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		if($_GET['debug']==1){

			echo $this->db->last_query();die;

		}	

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getAccountant()

	* Function Description  -   Get All Accountant

	* Shakti 2-1-2018

	*/

	public function getAccountant($offset = '',$num = '', $order_by = '',$postData = null){

		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS AccountantName,person.EntityID",FALSE);

		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');

		$whereSearch = "person.DeletedBy is NULL ";

		$whereSearch.= " and person_role.CompanyRoleID ='".COMPANY_ROLE_ACCOUNTANT."'";

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){

			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('CompanyID').")";

		}

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('person.ID'); 

		if($num != NULL || $offset != NULL){

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		if($_GET['debug']==1){

			echo $this->db->last_query();die;

		}	

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getViewOnly()

	* Function Description  -   Get All View Only

	* Shakti 2-1-2018

	*/

	public function getViewOnly($offset = '',$num = '', $order_by = '',$postData = null){

		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS ViewOnlyName,person.EntityID",FALSE);

		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');

		$whereSearch = "person.DeletedBy is NULL ";

		$whereSearch.= " and person_role.CompanyRoleID ='".COMPANY_ROLE_VIEW_ONLY."'";

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){

			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('CompanyID').")";

		}

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('person.ID'); 

		if($num != NULL || $offset != NULL){

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		if($_GET['debug']==1){

			echo $this->db->last_query();die;

		}	

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	/**

	* Function Name - getOwner()

	* Function Description  -   Get Owner

	*/	

	public function getOwner($offset = '',$num = '', $order_by = '',$postData = null){	

		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS OwnerName,person.EntityID",FALSE);

		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');

		$whereSearch = "person.DeletedBy is NULL ";	

		$whereSearch.= " and person_role.CompanyRoleID ='".COMPANY_ROLE_OWNER."'";

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){

			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('CompanyID').")";

		}	

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('person.ID'); 

		if($num != NULL || $offset != NULL){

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

	* Function Name - getSubContractor()

	* Function Description  -   Get All SubContractor

	*/	

		public function getSubContractor($offset = '',$num = '', $order_by = '',$postData = null){

		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS SubcontractorName,person.EntityID",FALSE);

		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');

		//$this->db->join(TABLE_PEOPLE.' AS people', 'people.PersonID = person.ID', 'inner');		

		//$this->db->join(TABLE_SUBCONTRACTOR.' AS subcontractor', 'subcontractor.PeopleID = people.ID', 'left');		

		$whereSearch = "person.DeletedBy is NULL ";

		$whereSearch.= " and person_role.CompanyRoleID ='".COMPANY_ROLE_SUBCONTRACTOR."'";

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){

			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('CompanyID').")";

		}

		//$whereSearch.= " and  subcontractor.ID IS NOT NULL ";

		$this->db->where($whereSearch);

		//$this->db->where( array('vendor.DeletedBy'=>NULL) );

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('person.ID'); 

		if($num != NULL || $offset != NULL){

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

	* Function Name - getMiscellaneous()

	* Function Description  -   Get All Miscellaneous

	*/	

	public function getMiscellaneous(){

		$this->db->select("miscellaneous.ID as MiscellaneousID,miscellaneous.Name,miscellaneous.EntityID",FALSE);

		$this->db->from(TABLE_MISCELLANEOUS.' AS miscellaneous');		

		$whereSearch = "miscellaneous.DeletedBy is NULL ";	

		$whereSearch.= " and miscellaneous.CompanyID = '".$this->session->userdata('CompanyID')."' ";	

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('miscellaneous.ID'); 

		if($num != NULL || $offset != NULL){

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

	* Function Name - getInsuranceAdjuster()

	* Function Description  -   Get All InsuranceAdjuster

	*/	

	public function getInsuranceAdjuster(){

		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS InsuranceAdjusterName,person.EntityID",FALSE);

		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'inner');

		$whereSearch = "person.DeletedBy is NULL ";

		$whereSearch.= " and person_role.CompanyRoleID ='".COMPANY_ROLE_INSURANCEADJUSTER."'";

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){

			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('CompanyID').")";

		}

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('person.ID'); 

		if($num != NULL || $offset != NULL){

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

	* Function Name - getVendors()

	* Function Description  -   Get All Vendors Details

	*/	

	public function getVendors($offset = '',$num = '', $order_by = '',$postData = null){

		$this->db->select("vendor.ID as VendorID, vendor.EntityID as EntityID,  vendor.Name,vendor.Note,address.AddressLine1,address.AddressLine2,address.City,address.State,address.AddressType,address.Zip,phonenumber.CountryCode,phonenumber.AreaCode,phonenumber.Number,phonenumber.PhoneType");

		$this->db->from(TABLE_VENDOR.' AS vendor');

		$this->db->join(TABLE_VENDOR_ADDRESS.' AS vendoraddress', 'vendoraddress.VendorID = vendor.ID', 'left');

		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = vendoraddress.AddressID', 'left');

		$this->db->join(TABLE_VENDOR_PHONE.' AS vendorphone', 'vendorphone.VendorID = vendor.ID', 'left');

		$this->db->join(TABLE_PHONE_NUMBER.' AS phonenumber', 'phonenumber.ID = vendorphone.PhoneNumberID', 'left');

		$whereSearch = "vendor.DeletedBy is NULL ";

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){

			$whereSearch.= " and vendor.CompanyID IN(".$this->session->userdata('CompanyID').")";

		}

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$this->db->group_by('vendor.ID'); 

		if($num != NULL || $offset != NULL){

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

	// Delete Records

	public function deleteRecord($table, $where = array()){

		$this->db->where($where);

		$res = $this->db->delete($table); 

		if($res)

			return TRUE;

		else

			return FALSE;

	}

   /**

	* Function Name - getUserJobs()

	* Function Description  -   Get user Jobs Details With Searching and Sorting

	*/	

	public function getUserJobs($order_by = '',$userid = null){

		 $this->db->select("jobbase.Name,jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,jobbase.Permit,paymentsettings.CommissionOnProfit,paymentsettings.CommissionOnGross,paymentsettings.ManagementFee,paymentsettings.OverheadCosts,paymentsettings.DrawOnClientPayments,paymentsettings.DrawOnContractAmount,job.JobNumber,job.JobBaseID,job.CompanyID,jobbase.SalespersonID,job.ManagerID,job.CapDate,job.Note,person.FirstName,person.LastName,p2.FirstName,p2.LastName,CONCAT(person.FirstName, ' ', person.LastName) AS SalePersonName,CONCAT(p2.FirstName, ' ', p2.LastName) AS ManagerName,",false);

		$this->db->from(TABLE_JOBBASE.' AS jobbase');

		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');

		$this->db->join(TABLE_CLIENT.' AS client', 'job.ClientID = client.ID', 'inner');

		$this->db->join(TABLE_COMPANY.' AS company', 'job.CompanyID = company.ID', 'inner');

		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'inner');

		$this->db->join(TABLE_MANAGER.' AS manager', 'job.ManagerID = manager.ID', 'inner');		

		$this->db->join(TABLE_PEOPLE.' AS people', 'salesperson.PeopleID = people.ID  ', 'inner');

		$this->db->join(TABLE_PEOPLE.'as e2','manager.PeopleID = e2.ID  ', 'inner');

		$this->db->join(TABLE_PERSON.' AS person', 'people.PersonID = person.ID ', 'inner');

		$this->db->join(TABLE_PERSON.' as p2', 'e2.PersonID = p2.ID ', 'inner');

		$this->db->join(TABLE_PAYMENT_SETTINGS.' AS paymentsettings', 'paymentsettings.ID = jobbase.PaymentSettingsID', 'inner');

		$this->db->where( array('jobbase.ID'=>$userid) );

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

	* Function Name - getPaymentsById()

	* Function Description  -   Get single Payment Details

	*/	

	public function getPaymentsById($order_by = '',$paymentID = null,$paymentFrom = ''){

		$postData['payment_id'] = $paymentID;

		$postData['paymentFrom']=$paymentFrom;

		

		//get credit and debit account

		$this->db->select('Credit,Debit');

		$query=$this->db->get_Where('payment',array('ID'=>$paymentID));

		$AccountCredit=$query->row()->Credit;

		$AccountDebit=$query->row()->Debit;

		//return $this->getPayments('','','' ,$data,'',$AccountID);

		$paymentCredit=$this->getPaymentsCreditDebit($offset,$num, $order_by,$postData,$AccountCredit,'credit', '');

		$paymentDebit=$this->getPaymentsCreditDebit($offset,$num, $order_by,$postData,$AccountDebit,'debit', '');

		$payments = array_unique(array_merge($paymentCredit, $paymentDebit));

		return $payments; 

		

		

	}

	

	

	/**

	* Function Name - getPaymentsByExpenseParentId()

	* Function Description  -   Get single Payment Details

	*/	

	public function getPaymentsByExpenseParentId($order_by = '', $ExpensepaymentID = null, $paymentFrom = ''){

		$postData['payment_id'] = $paymentID;

		$postData['paymentFrom']=$paymentFrom;

		

		//get credit and debit account payment

		$this->db->select('SUM(payment.Amount) sumAmount, account.Name AccountName, account.Number AccountNumber, payment.ID as paymentID, Date');

		$this->db->select("'Debit' as ptype",false);

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_ACCOUNT.' AS account', "payment.Debit = account.Number and account.CompanyID = '".$this->session->userdata('CompanyID')."'");

		$this->db->group_by('payment.Debit');

		

		$this->db->Where(array('payment.ExpenseParentID'=>$ExpensepaymentID, 'EntityType !='=>PAYMENT_ENTITY_EXPTOTAL));

		$query=$this->db->get();

		//pr($query);

		//$AccountCredit=$query->row()->Credit;

		$AccountDebit=$query->result_array();

		

		

		

		$this->db->select('SUM(payment.Amount) sumAmount, account.Name AccountName, \'Credit\' as ptype, Date',false);

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_ACCOUNT.' AS account', "payment.Credit = account.Number and account.CompanyID = '".$this->session->userdata('CompanyID')."'");

		$this->db->Where(array('payment.ExpenseParentID'=>$ExpensepaymentID, 'EntityType !='=>PAYMENT_ENTITY_EXPTOTAL));

		$this->db->group_by('payment.Credit');

		$query=$this->db->get();

		$AccountCredit=$query->result_array();

		//return $this->getPayments('','','' ,$data,'',$AccountID);

		

		/*echo $ExpensepaymentID;

		print_r($AccountDebit);

		print_r($AccountCredit);

		 die(); */

		

		

		$payments = (array_merge($AccountDebit, $AccountCredit));

		//pr($payments);

		return $payments; 

		

		

	}

	

	/**

	* Function Name - getJobBaseDetail()

	* Function Description  -   Get All Jobs Details

	*/	

	public function getJobBaseDetail($job_base_id = ''){

		$this->db->select("jobbase.Name,jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,jobbase.Permit,jobbase.EntityID,job.JobNumber,job.ID as JobID,job.JobBaseID,job.CompanyID,jobbase.SalespersonID,job.ManagerID,job.CapDate",false);

		$this->db->from(TABLE_JOB_BASE.' AS jobbase');

		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');

		$whereSearch = "jobbase.DeletedBy is NULL and  job.JobBaseID  = '".$job_base_id."'  ";

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		if($num != NULL || $offset != NULL)

		{

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	}

	/**

	* Function Name - getJobBaseSalesDetail()

	* Function Description  -   Get All Jobs Details

	*/	

	public function getJobBaseSalesDetail($job_base_id = ''){

		$this->db->select("jobbase.Name,jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,jobbase.Permit,jobbase.EntityID,job.JobNumber,job.ID as JobID,job.JobBaseID,job.CompanyID,jobbase.SalespersonID,salesperson.PersonID as SalePersonID,job.ManagerID,job.CapDate",false);

		$this->db->from(TABLE_JOB_BASE.' AS jobbase');

		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');

		$this->db->join(TABLE_SALESPERSON.' AS salesperson', 'jobbase.SalespersonID = salesperson.ID', 'inner');

		$whereSearch = "jobbase.DeletedBy is NULL and  job.JobBaseID  = '".$job_base_id."'  ";

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		if($num != NULL || $offset != NULL){

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	}

	/**

	* Function Name - getJobBaseInsuranceAdjustor()

	* Function Description  -   Get All Jobs Details

	*/	

	public function getJobBaseInsuranceAdjustor($job_base_id = ''){

		$this->db->select("jobbase.Name,jobbase.PaymentSettingsID,jobbase.ContractAmount,jobbase.FixedLeadCost,jobbase.GrossLeadCostPercentage,jobbase.Permit,jobbase.EntityID,job.JobNumber,job.ID as JobID,job.JobBaseID,job.CompanyID,jobbase.SalespersonID,insuranceadjuster.PersonID as InsuranceAdjusterPersonID,job.ManagerID,job.CapDate",false);

		$this->db->from(TABLE_JOB_BASE.' AS jobbase');

		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'inner');

		$this->db->join(TABLE_INSURANCE_ADJUSTER.' AS insuranceadjuster', 'job.InsuranceAdjusterID = insuranceadjuster.ID', 'inner');

		$whereSearch = "jobbase.DeletedBy is NULL and  job.JobBaseID  = '".$job_base_id."'  ";

		$this->db->where($whereSearch);

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		if($num != NULL || $offset != NULL)

		{

			$this->db->limit($num, $offset);

		}

		$query = $this->db->get(); 

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	}





	

	/**

	* Function Name - getPaymentInfoById()

	* Function Description  -   Get single Payment Details

	*/	

	public function getPaymentInfoById($paymentID = null){

		$this->db->select("	payment.Id as PaymentID,

		payment.JobBaseEntityID,	

		payment.Date,	

		payment.Amount,	

		payment.CheckNum,

		payment.Note,	

		payment.EntityID,

		jobbase.ID as jobabaseID",false);

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' AS jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'inner');

		$whereSearch = "payment.DeletedBy is NULL ";

		$whereSearch .= " and payment.ID = ".$paymentID."";

		$this->db->where($whereSearch);	

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$query = $this->db->get();	

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getPaymentInfoById()

	* Function Description  -   Get single Payment Details

	*/	

	public function getUnAuthPayment($payment_id){

		$this->db->select("	payment.Id as PaymentID,

		payment.JobBaseEntityID,	

		payment.Date,	

		payment.Amount,	

		payment.CheckNum,

		payment.Note,	

		payment.EntityID,

		

		",false);

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$whereSearch = "";

		$whereSearch .= "payment.DeletedBy is NULL and (payment.OpenSplitCheck = 'no' or payment.OpenSplitCheck = 'open') and payment.LocationID = '".$this->session->userdata('CompanyID')."' and payment.Id !='".$payment_id."' ";

		$this->db->where($whereSearch);	

		if( $order_by != NULL ){

			$this->db->order_by($order_by[0],$order_by[1]);

		}

		$query = $this->db->get();	

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	}

	

	

	/**

	* Function Name - getCompanyPersonRoleList()

	* Function Description  -   Get Company Person Role List

	*/

	public function getCompanyPersonRoleList(){

		

			$this->db->select("companyuser.ID,companyuser.UserID,companyuser.PersonID,companyuser.CompanyID,person_role.CompanyRoleID");

			$this->db->from(TABLE_COMPANY_USER.' AS companyuser');

			$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'companyuser.PersonID = person_role.PersonID', 'left');

			$CompanywhereSearch = "companyuser.DeletedBy is NULL and companyuser.UserID = '".$this->session->userdata('user_id')."' and  companyuser.CompanyID = '".$this->session->userdata('CompanyID')."'";

			$this->db->where($CompanywhereSearch);

			$companyUserListquery = $this->db->get();

			

			$companyUserList =  $companyUserListquery->result_array();

			return $companyUserList;

	}	

	/**

	* Function Name - getpaymentType()

	* Function Description  -   Get Payment Type

	*/

	public function getpaymentType($role = '',$order=''){ 

			//$this->db->select("ID,Name");

			//$this->db->from(TABLE_PAYMENT_TYPE.' AS payment_type');	

			$whereSearch = " where payment_type.ID IS NOT NULL ";

			if($role==COMPANY_ROLE_SALEPERSON){	

						$whereSearch.= 'and payment_type.ID!="'.PAYMENT_TYPE_CREDIT_CARD.'" and payment_type.ID!="'.PAYMENT_TYPE_BANK_TRANSFER.'" ';

			}elseif($role==COMPANY_ROLE_MANAGER){	

					$whereSearch.= '  and payment_type.ID!="'.PAYMENT_TYPE_CREDIT_CARD.'" and  payment_type.ID!="'.PAYMENT_TYPE_BANK_TRANSFER.'" ';

			}elseif($role==COMPANY_ROLE_SUBCONTRACTOR){	

					$whereSearch.= 'and payment_type.ID!="'.PAYMENT_TYPE_CREDIT_CARD.'" and payment_type.ID!="'.PAYMENT_TYPE_BANK_TRANSFER.'" ';

			}elseif($role==ROLE_MISCELLANEOUS){	

					$whereSearch.= '  and payment_type.ID!="'.PAYMENT_TYPE_BANK_TRANSFER.'"  ';

			}elseif($role==COMPANY_ROLE_SUBCONTRACTOR){	

					$whereSearch.= '  and payment_type.ID!="'.PAYMENT_TYPE_CREDIT_CARD.'" and payment_type.ID!="'.PAYMENT_TYPE_BANK_TRANSFER.'" ';

			}elseif($role==ROLE_CLIENT){	

					//remove charge type from client payment - 23 March 2017

					$whereSearch.= ' and payment_type.ID!="'.PAYMENT_CHARGE_AC.'" ';

			}elseif($role==ROLE_VENDOR){	

					$whereSearch.= '  and payment_type.ID!="'.PAYMENT_TYPE_BANK_TRANSFER.'"  ';

			}else {

			}

			$SqlQuery = "Select ID,Name FROM ".TABLE_PAYMENT_TYPE." AS payment_type ".$whereSearch;

			



			//$this->db->where($whereSearch);

			if($order!=''){

			$SqlQuery .=" Order by  FIELD(Name, ".$order.") asc"; 

			//$this->db->order_by('asc');

			}

			

			$query = $this->db->query($SqlQuery);

			//echo $this->db->last_query();die;

			//$payment_type = $this->db->get(); 

			$payment_type_list =  $query->result_array();

			return $payment_type_list;

	}

	

	/**

	* Function Name - getpaymentType()

	* Function Description  -   Get Payment Type

	*/

	public function getAccountOption($companyID = ''){ 

			$this->db->select("CompanyID,ID,Name,Type,Balance,Reconciled");

			$this->db->from(TABLE_ACCOUNT.' AS account');	

			$whereSearch = "account.ID IS NOT NULL AND account.Number IS NOT NULL ";			

			$whereSearch.= '  and account.CompanyID="'.$companyID.'"  ';			

			$this->db->where($whereSearch);

			$this->db->order_by('account.Name','asc');

			$account = $this->db->get();

			$account_list =  $account->result_array();

			return $account_list;



	}

	

	/**

	* Function Name - getPaymentByClientEntityID()

	* Function Description  -   get Payment By ClientEntityID

	*/	

	public function getPaymentByCheckNum($checknum,$type = 9, $onlyforparent=0,$simple=0,$onlysplitcheck=0,$accountid = ''){

	//$this->db->_reset_select();

	$this->db->flush_cache();

	//$this->db->reset_query();

	/* $CI =& get_instance();

    $this->db  =   $CI->db; */

	$type = $_GET['param'];

		if($type == ROLE_CLIENT) {

			$conditions = " and payment.EntityType = 'CLT' ";

			$fieldsEntity = " CONCAT(client.FirstName,' ',client.LastName) as Ename , ";

		}

		if($type == COMPANY_ROLE_SALEPERSON) {

			$conditions = " and payment.EntityType = 'SLR' ";

			$fieldsEntity = " CONCAT(person.FirstName,' ',person.LastName) as Ename, ";

		}

		if($type == COMPANY_ROLE_MANAGER) {

			$conditions = " and payment.EntityType = 'MGR' ";

			$fieldsEntity = " CONCAT(person.FirstName,' ',person.LastName) as Ename, ";

		}

		if($type == COMPANY_ROLE_SUBCONTRACTOR) {

			$conditions = " and payment.EntityType = 'CON' ";

			$fieldsEntity = " CONCAT(person.FirstName,' ',person.LastName) as Ename , ";

		}

		if($type == ROLE_MISCELLANEOUS) {

			$conditions = " and payment.EntityType = 'MIS' ";

			$fieldsEntity = " CONCAT(miscellaneous.Name) as Ename, ";

		}

		

		if($type == ROLE_VENDOR) {

			$conditions = " and payment.EntityType = 'VDR' ";

			$fieldsEntity = " CONCAT(vendor.Name) as Ename, ";

		}

		

		if($simple){

		$conditions='';

		}

	

		$this->db->select("split.PaymentID as PaymentID,

		payment.JobBaseEntityID,	

		payment.Date,	

		payment.Amount,	

		payment.CheckNum,

		payment.CheckNum,

		".$fieldsEntity."

		payment.Note,	

		payment.EntityID, 

		payment.EntityType, 

		payment.OpenSplitCheck, 

		split.ID as SPLITID, 

		split.ParentID as ParentID, 

		",false);

		$this->db->from(TABLE_PAYMENT.' AS payment');	

		if($onlysplitcheck){

		 $this->db->join(TABLE_PAYMENT_SPLITCHECK.' AS split', 'split.PaymentCheckNum = payment.CheckNum and split.PaymentID = payment.ID', 'inner');

		}else{

		 $this->db->join(TABLE_PAYMENT_SPLITCHECK.' AS split', 'split.PaymentCheckNum = payment.CheckNum', 'inner');

		}

		

				

		$this->db->join(TABLE_CLIENT.' AS client', 'client.EntityID = payment.EntityID', 'left');

		$this->db->join(TABLE_PERSON.' AS person', 'person.EntityID = payment.EntityID', 'left');

		$this->db->join(TABLE_VENDOR.' AS vendor', 'vendor.EntityID = payment.EntityID', 'left');

		$this->db->join(TABLE_MISCELLANEOUS.' AS miscellaneous', 'miscellaneous.EntityID = payment.EntityID', 'left');

		$whereSearch = "payment.CheckNum = '".$checknum."' and split.PaymentCheckNum = '".$checknum."' and split.CompanyID = '".$this->session->userdata('CompanyID')."' ".$conditions;//echo $checknum;

		

		if($accountid!=''){

			$whereSearch.= " and (payment.Debit = '".$accountid."' or payment.Credit = '".$accountid."')";

		}

		

		if($onlyforparent){

		$this->db->group_by('split.ID');

		$whereSearch.= " and payment.OpenSplitCheck != 'close' and payment.LocationID = '".$this->session->userdata('CompanyID')."' ";

		}

		$this->db->order_by('payment.ID', 'desc');

		$this->db->where($whereSearch);

		$query = $this->db->get();

		//echo $this->db->last_query();die;

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	

	/**

	* Function Name - getAllSplitCheckNum()

	* Function Description  -   get Payment By ClientEntityID

	*/	

	public function getSplitCheckNumParentID(){

	

		$this->db->select("split.ParentID as ParentID",false);

		$this->db->from(TABLE_PAYMENT_SPLITCHECK.' AS split');		

		//echo $checknum;

		$this->db->order_by('split.ParentID','desc'); 

		$this->db->limit(1);

		$query = $this->db->get();

		//echo $this->db->last_query();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getAllSplitCheckNum()

	* Function Description  -   get Payment By ClientEntityID

	*/	

	public function getAllSplitCheckNum(){

	

		$this->db->select("payment.Id as PaymentID,

		payment.JobBaseEntityID,	

		payment.Date,	

		payment.Amount,	

		payment.CheckNum,

		payment.Note,	

		payment.EntityID",false);

		$this->db->from(TABLE_PAYMENT.' AS payment');		

		$this->db->join(TABLE_PAYMENT_SPLITCHECK.' AS split', 'split.PaymentCheckNum = payment.CheckNum', 'inner');

		

		$whereSearch = "split.CompanyID = '".$this->session->userdata('CompanyID')."' ";//echo $checknum;

		$this->db->where($whereSearch);

		$this->db->group_by('split.PaymentCheckNum'); 

		$query = $this->db->get();

		//echo $this->db->last_query();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	

	

	/**

	* Function Name - getPaymentByClientEntityID()

	* Function Description  -   get Payment By ClientEntityID

	*/	

	public function getPaymentByClientEntityID($ClientEntityID){

		$this->db->select("payment.ID as PaymentID",false);

		$this->db->from(TABLE_PAYMENT.' AS payment');		

		$whereSearch = "payment.DeletedBy is NULL ";

		$whereSearch.= "and payment.EntityID= '".$ClientEntityID."'";

		$this->db->where($whereSearch);

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->result_array();

		}else{

			return false;

		}

	}

	/**

	* Function Name - searchSalesPerson()

	* Function Description  -   Search Sale Person

	*/	

	public function searchSalesPerson($postData = '',$offset = '0',$num = ''){

		$this->db->select("person.ID as PersonID,person.FirstName,person.LastName,person.EntityID,CONCAT(person.FirstName, ' ', person.LastName) AS PersonName",FALSE);

		$this->db->from(TABLE_PERSON.' AS person');

		$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'left');

		$whereSearch = "person.DeletedBy is NULL ";		

		$whereSearch.= " and person_role.CompanyRoleID  = '".COMPANY_ROLE_SALEPERSON."' ";

		//$whereSearch.= " and person.CompanyID  = '".$this->session->userdata('CompanyID')."' ";

		if(isset($postData['sales_person_name']) && $postData['sales_person_name']!="") {			

			$whereSearch.= " and (person.FirstName like '%".$postData['sales_person_name']."%' ) ";

		}

		if($this->session->userdata('UserRoleID') && $this->session->userdata('adminRoleAccess')!=true ){

			$whereSearch.= " and person.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";

		}

		$this->db->where($whereSearch);

		$this->db->group_by('person.ID'); 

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

	

	public function checkSplitDepositInModule( $job_base_entity_id, $payment_entity_type  ){

	

		$this->db->select("payment.Id as PaymentID, payment.JobBaseEntityID, payment.Date, payment.Amount, payment.CheckNum",false);

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$whereSearch = "payment.DeletedBy is NULL and payment.JobBaseEntityID = '".$job_base_entity_id."' and payment.EntityType = '".$payment_entity_type."' ";

		$whereSearch.= " and (payment.ParentID >0 or ExpenseParentID>0 )";		

		$this->db->where($whereSearch);

		$this->db->group_by('payment.ID');

		$query = $this->db->get();

		//	echo $this->db->last_query().'<br><br>'; die;

		return $query->num_rows();

	

	}

	

	/**

	* Function Name - deletePaymentByRoleID()

	* Function Description  -   Delete Job Payment By Role ID

	*/

	public function deletePaymentByRoleID($job_base_entity_id = '', $payment_entity_type = '',$columns){

		if($job_base_entity_id!="" && $payment_entity_type!="") {			

			$this->db->where(array('JobBaseEntityID'=>$job_base_entity_id,'EntityType'=>$payment_entity_type));

			$this->db->delete(TABLE_PAYMENT); 

			//$result = $this->db->update(TABLE_PAYMENT, $columns);

			//echo $this->db->last_query();die;

			

		}

	}

	

	/**

	* Function Name - getPaymentInfo()

	* Function Description  -   getPaymentInfo 

	*/	

	public function getPaymentInfo($paymentID = ''){		

		$this->db->select("jobbase.Name,jobbase.id as JobBaseID,payment.Id as PaymentID,payment.JobBaseEntityID,payment.Date,payment.Amount,payment.CheckNum,payment.Note,payment.EntityID,payment.EntityType,vendor.Name as VendorName,	CONCAT(client.FirstName, ' ', client.LastName) AS ClientName,miscellaneous.Name as miscellaneousName,job.JobNumber,job.JobPreset,CONCAT(clientjob.FirstName, ' ', clientjob.LastName) AS JobClientName,CONCAT(person.FirstName, ' ', person.LastName) AS PeopleName,client.ID as ClientID,person.ID as PersonID,vendor.ID as VendorID",false);

		$this->db->from(TABLE_PAYMENT.' AS payment');

		$this->db->join(TABLE_JOB_BASE.' as jobbase', 'jobbase.EntityID = payment.JobBaseEntityID', 'left');

		$this->db->join(TABLE_JOB.' AS job', 'job.JobBaseID = jobbase.ID', 'left');

		$this->db->join(TABLE_CLIENT.' AS clientjob', 'job.ClientID = clientjob.ID', 'left');

		$this->db->join(TABLE_PERSON.' AS person', 'payment.EntityID = person.EntityID', 'left');

		//$this->db->join(TABLE_PERSON_ROLE.' AS person_role', 'person_role.PersonID = person.ID', 'left');

		$this->db->join(TABLE_VENDOR.' AS vendor', 'payment.EntityID = vendor.EntityID', 'left');

		$this->db->join(TABLE_CLIENT.' AS client', 'payment.EntityID = client.EntityID', 'left');

		$this->db->join(TABLE_MISCELLANEOUS.' AS miscellaneous', 'payment.EntityID = miscellaneous.EntityID', 'left');		

		$whereSearch = "payment.DeletedBy is NULL and jobbase.DeletedBy is NULL ";

		$whereSearch.= " and payment.ID  = '".$paymentID."'";		

		$this->db->where($whereSearch);

		$this->db->group_by('payment.ID');

		$query = $this->db->get();

		//	echo $this->db->last_query().'<br><br>'; die;

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	}

	

	public function getCompanyBalance($companyID = '',$payment_type  = ''){	

		$this->db->select("account.BalanceID as Balance",false);

		$this->db->from(TABLE_ACCOUNT.' AS account');		

		$whereSearch = "account.Type = '".$payment_type."'  and account.CompanyID = '".$companyID."'";

	

		$this->db->where($whereSearch);		

		$this->db->order_by('account.ID','desc');		

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	

	}

	public function getAccountInfo($account_id = ''){	

		$this->db->select("*,account.Number as ID",false);

		$this->db->from(TABLE_ACCOUNT.' AS account');		

		$whereSearch = "account.Number = '".$account_id."' ";	

		$this->db->where($whereSearch);		

		$this->db->order_by('account.Number','desc');		

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			return $query->first_row('array');

		}else{

			return false;

		}

	

	}

	

	/**

	 * Function Name - searchExpenseData()

	 * Function Description  -   Search expense account data from payment category table

	 */ 

	public function searchExpenseData($like='',$paramType = ''){

		$whereSearch = "Type = '".PAYMENT_CATEGORY_EXPENSE."'";

		if($like){

			$whereSearch.= " and (Category like '%".$like."%')";

		}

		switch($paramType){

			case ROLE_VENDOR:

			$whereSearch.= " and  ID in(".PAYMENT_CATEGORY_MATERIALS_PAYMENTS_IDS.")";

			break;

			case COMPANY_ROLE_SALEPERSON:

			$whereSearch.= " and  ID in(".PAYMENT_CATEGORY_SALEPERSON_IDS.")";

			break;

			case COMPANY_ROLE_SUBCONTRACTOR:

			$whereSearch.= " and  ID in(".PAYMENT_CATEGORY_SUBCONTROCTOR_IDS.")";

			break;

			case COMPANY_ROLE_MANAGER:

			$whereSearch.= " and  ID in(".PAYMENT_CATEGORY_MANAGER_IDS.")";

			break;

		} 

		$this->db->select('ID,Category');

		$this->db->where($whereSearch);

		$query=$this->db->get('payment_category');

		if( $query->num_rows() > 0 ){

		   return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	 * Function Name - searchPaymentExpenseData()

	 * Function Description  -   Search expense account data from account table

	 */ 

	public function searchPaymentExpenseData(){

		$whereSearch = "Type = 'Expenses' AND CompanyID='".$this->session->userdata('CompanyID')."'";

		$this->db->select('*');

		$this->db->where($whereSearch);

		$query=$this->db->get('account');

		if( $query->num_rows() > 0 ){

		   return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	 * Function Name - searchPaymentExpenseData()

	 * Function Description  -   Search expense account data from account table

	 */ 

	public function searchPaymentExpenseDataMisc(){

		$whereSearch = "(Type = 'COGS' OR  Type = 'Expenses') AND CompanyID='".$this->session->userdata('CompanyID')."'";

		$this->db->select('*');

		$this->db->where($whereSearch);

		$query=$this->db->get('account');

		if( $query->num_rows() > 0 ){

		   return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	 * Function Name - searchPaymentExpenseFinance()

	 * Function Description  -   Search expense account data from account table

	 */ 

	public function searchPaymentExpenseFinance(){

		$whereSearch = "(Type = 'COGS' OR  Type = 'Expenses' OR Type= 'Income') AND CompanyID='".$this->session->userdata('CompanyID')."'";

		$this->db->select('*');

		$this->db->where($whereSearch);

		$query=$this->db->get('account');

		if( $query->num_rows() > 0 ){

		   return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	 * Function Name - searchPaymentExpenseDataCogs()

	 * Function Description  -   Search expense account data from account table for cogs and material

	 */ 

	function searchPaymentExpenseDataCogs($siteSearch=false){

	    //AND Name= 'Materials(COGS)' AND 

		if($siteSearch==true){

		$whereSearch = "CompanyID ='".$this->session->userdata('CompanyID')."' and (Type = 'COGS' || Type = 'Expenses' || Type = 'Income' || Type = 'Capital' ) ";

		}else{

		$whereSearch = "CompanyID ='".$this->session->userdata('CompanyID')."' and (Type = 'COGS' || Type = 'Expenses') ";

		}

		

		$this->db->select('*');

		$this->db->where($whereSearch);

		$query=$this->db->get('account');

		if( $query->num_rows() > 0 ){

		   return $query->result_array();

		}else{

			return false;

		}

	}

	

	/**

	 * Function Name - searchPaymentExpenseDataCogs()

	 * Function Description  -   Search expense account data from account table for cogs and Sub Payments

	 */ 

	function searchPaymentExpenseDataLabor(){

		$whereSearch = "Type = 'COGS' AND (Name= 'Contract Labor(COGS)' || Name='Wages(COGS)') AND CompanyID='".$this->session->userdata('CompanyID')."'";

		$this->db->select('*');

		$this->db->where($whereSearch);

		$query=$this->db->get('account');

		if( $query->num_rows() > 0 ){

		   return $query->result_array();

		}else{

			return false;

		}

	}

	/**

	* Function Name - getPaymentAccountAuto()

	* Function Description  -   get all acounts from acount table 

	*/	

	public function getPaymentAccountAuto(){		

		$this->db->select("*");

		$this->db->from(TABLE_ACCOUNT.' AS account');	

		$whereSearch = "account.ID IS NOT NULL AND account.Number IS NOT NULL";			

		$whereSearch.= " and account.CompanyID IN(".$this->session->userdata('UserCompaniesIds').")";			

		$this->db->where($whereSearch);

		$this->db->order_by('account.Name','asc');

		$account = $this->db->get();

		$account_list =  $account->result_array();

		return $account_list;

	}

	

	/**

	* Function Name - accountInfoView()

	* Function Description  -   account Information from View

	*/	

	public function accountInfoView(){		

		$this->db->select("account.Name ,account.Type,account.Category,account.ID as AccountUID,account.Number as AccountID,account.CompanyID",false);

		$this->db->from(TABLE_ACCOUNT.' AS account');

		$this->db->join(TABLE_PAYMENT.' AS payment', 'payment.credit = account.Number', 'left');	

		$where = "account.DeletedBy IS NULL and account.Type !='Expense' and account.CompanyID = '".$this->session->userdata('CompanyID')."'";

		$this->db->where($where);

		$this->db->order_by('account.Name','asc');

		$this->db->group_by('account.ID');		

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			if($query->result_array()){

				

				foreach($query->result_array() as $result){

				    $id = $result['AccountID'];

					$type = $result['Type'];

					$result['Balance'] = 0;

					if($accountBalance=$this->getAccountBalance('', $id, $type)){

						 $result['Balance']=$accountBalance;

					}

					//pr($result);

					$accounts[]=$result;

				}

			}

			//pr($accounts);

			return $accounts;



		}else{

			return false;

		}

		

	}

	

	/**

	* Function Name - getAllAccounts()

	* Function Description  -   Get All Account

	*/	

	public function getAllAccounts($id = ''){

		$this->db->select("account.Name ,account.Type,account.Category,account.Number as AccountID ,account.ID as AccountUID, account.CompanyID",false);

		$this->db->from(TABLE_ACCOUNT.' AS account');

		$condition = array('Asset', 'Liability','Expenses','COGS','Capital','Income');

		$this->db->where_in('account.Type',$condition);

		$this->db->where(array('account.CompanyID'=>$this->session->userdata('CompanyID')));

		$this->db->order_by('account.Name','asc');

		$query = $this->db->get();

		//pr($this->db->last_query()); die;

		if( $query->num_rows() > 0 ){

			return $query->result_array();



		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getAllTypeCategory()

	* Function Description  -   Get All Account with Type and Category on the basis of Number field

	* Shakti 21-12-2017

	*/	

	public function getAllTypeCategory($slider=''){

		$and_condition = 'account_category.categoryName != "Charge Account" AND account_category.categoryName != "Undeposited Funds" ';

		if($slider == 'income' && $slider !='')

		{

		$and_condition = 'account.Type = "Income" OR account.Type = "Capital" ';

		}

		$this->db->select("account.Name ,account.Type,account.Category,account.Number as AccountID ,account.ID as AccountUID, account.CompanyID",false);

		$this->db->from(TABLE_ACCOUNT.' AS account');

		//$this->db->join("account_category"." AS account_category", "account_category.categoryNumber = FLOOR(account.Number) AND  ".$and_condition , 'inner' );

		//$this->db->group_by('account.Name');	

		$query = $this->db->get();
        
        
		

		if( $query->num_rows() > 0 ){

			

			return $query->result_array();



		}else{

			

			return false;

		}

	}

	

	

	



	

	/**

	* Function Name - getAccountsByCat()

	* Function Description  -   Get All Account

	*/	

	public function getAccountsByCat($id = ''){

		$this->db->select("account.Name ,account.Type,account.Category,account.Number as AccountID ,account.ID as AccountUID, account.CompanyID",false);

		$this->db->from(TABLE_ACCOUNT.' AS account');

		

		$condition = array('Asset', 'Liability','Expenses','COGS','Capital','Income');

		$this->db->where_in('account.Type',$condition);

		$where = "account.CompanyID ='".$this->session->userdata('CompanyID')."' and account.DeletedBy IS NULL  ";

		

		$this->db->where($where);

		if($id=='accountList'){

			$this->db->order_by('account.Category','asc');

		}else{

			$this->db->order_by('account.Name','asc');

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

	* Function Name - getAccountsByType()

	* Function Description  -   Get All Accounts by type

	*/	

	public function getAccountsByType($type = '', $category = '',  $name=''){

		

		if(!empty($type)){

			$this->db->where_in('Type',$type);

		}	

		

		

		$where = array('CompanyID'=>$this->session->userdata('CompanyID'),'DeletedBy'=>NULL);

		if($category != ''){

		$where['Category']=$category;

		}

		

		$this->db->where($where);

		$query=$this->db->get(TABLE_ACCOUNT);

		

		$accountArr = array();

		$ii=0;

		if($query->num_rows()>0){

			$accounts=$query->result_array();

			//print_r($accounts);

			foreach($accounts as $account){

			$accountArr[$ii] = $account;

			$totalRecords = $this->getPayments('','','', null, $account["Number"],null,$name);

			$Balance = $this->getPaymentAmount($totalRecords);

			

			$accountArr[$ii]["balance"] = $Balance;

			

			$ii++;

			}

			

			return $accountArr;

		}else{

			return false;

		}

	

	}

	

	

	

	

	/**

	* Function Name - getAccounts()

	* Function Description  -   Get All Account

	*/	

	public function getAccounts($id = ''){

		$this->db->select("account.Name ,account.Type,account.Category,account.Number as AccountID ,account.ID as AccountUID, account.CompanyID",false);

		$this->db->from(TABLE_ACCOUNT.' AS account');

		$condition = array('Asset', 'Liability','Expenses','COGS','Capital','Income');

		$this->db->where_in('account.Type',$condition);

		$where = "account.CompanyID ='".$this->session->userdata('CompanyID')."' and account.DeletedBy IS NULL ";

		$this->db->where($where);

		if($id=='accountList'){

			$this->db->order_by('account.Category','asc');

		}else{

			$this->db->order_by('account.Name','asc');

		}

		$query = $this->db->get();

		if( $query->num_rows() > 0 ){

			if($query->result_array()){

				

			foreach($query->result_array() as $result){

				$id = $result['AccountID'];

				$type = $result['Type'];

					
			   $totalRecords = $this->getPayments('','','',$_GET,$id,'','balance_sheet');

			  // pr($totalRecords);


			    $Balance = $this->getPaymentAmount($totalRecords);

			    //pr($Balance);


			   //$Balance=$this->getAccountBalance('', $id, $type);

					

					

					$result['Balance']=$Balance;

					if(abs($Balance)==0){

						$result['Balance']='0.00';

					}

					$accounts[]=$result;

				}

			}

			return $accounts;



		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getAccountsBalance()

	* Function Description  -   get all accounts balances

	*/

	function getAccountBalance($companyID = '', $accountID = '',$type,$dateCondition=''){

		if($accountID){

			

				if(!empty($dateCondition)){

					$creditBalance=$this->getAccountCreditDebit('Credit',$accountID,$dateCondition);

					$debitBalance=$this->getAccountCreditDebit('Debit',$accountID,$dateCondition);

				}else{

					$creditBalance=$this->getAccountCreditDebit('Credit',$accountID,'accountList');

					$debitBalance=$this->getAccountCreditDebit('Debit',$accountID,'accountList');

				}

			if($accountID=='10005.000013'){

			// $accountID.'=='.$creditBalance.'--'.$debitBalance.'<br/>';

			}

			//echo $accountID.'=='.$creditBalance.'--'.$debitBalance.'<br/>';

			

			switch($type){

				case 'Expenses':

				case 'Asset':

				case 'COGS':

					

					if(!empty($debitBalance) && !empty($creditBalance)){

						return $debitBalance-abs($creditBalance);

					}else if(!empty($debitBalance) && empty($creditBalance)){

						return $debitBalance;

					}else{

						return "-".abs($creditBalance);

					}

				break;

				default:

					if(!empty($debitBalance) && !empty($creditBalance)){

						return $creditBalance-$debitBalance;

					}else if(!empty($debitBalance) && empty($creditBalance)){

						return "-".abs($debitBalance);

					}else{

						return $creditBalance;

					}

				break;

				

			}

		}

	}

	

	/**

	* Function Name - getAccountCreditDebit()

	* Function Description  -   get sum for accountID in payments

	*/

	function getAccountCreditDebit($type,$id,$dateCondition=''){

		$accountNameQuery=$this->db->get_where(TABLE_ACCOUNT,array('Number' => $id,'CompanyID'=>$this->session->userdata('CompanyID')));

		$this->db->select_sum('Amount');

		//pr($dateCondition);

		if($dateCondition!='accountList'){

			//if(!empty($dateCondition['report_from']) && !empty($dateCondition['report_to'])){

				$dateFrom=($dateCondition['report_from']!='')?date($this->config->item('sitedatedbrev'),strtotime($dateCondition['report_from'])):date($this->config->item('sitedatedbrev'));

				$dateTo=($dateCondition['report_to'])?date($this->config->item('sitedatedbrev'),strtotime($dateCondition['report_to'])):date($this->config->item('sitedatedbrev'));

				

				$this->db->where('Date >=', $dateFrom);

				$this->db->where('Date <=', $dateTo);

			

				///$this->db->where('Date >=', date("m-d-Y"));

				///$this->db->where('Date <=', date("m-d-Y"));

			

		}

		if($accountNameQuery->row()->Name=='Undeposited Funds'){

			

			$query=$this->db->get_where('payment',array($type=>$id,'DeletedBy'=>NULL,'LocationID'=>$this->session->userdata('CompanyID'),'ParentID'=>NULL));

		}else{

			$query=$this->db->get_where('payment',array($type=>$id,'DeletedBy'=>NULL,'LocationID'=>$this->session->userdata('CompanyID')));

			

		}

		

		$result=$query->row_array();

		//echo $this->db->last_query(); echo '<br />'; //die();

		if($result['Amount']!=NULL){

		//echo $result['Amount'];echo '<br />';

			return $result['Amount'];

			

		}else{

			return false;

		}

	}

	

	/**

	* Function Name - getPaymentAmount()

	* Function Description  -   get total payments amount for array result

	*/

	function getPaymentAmount($paymentArray){

		$totalAmount=0;

		if(!empty($paymentArray)){

			foreach($paymentArray as $payment){

				$totalAmount+=$payment['Amount'];

			}

		}

		return $totalAmount;

	}

	/**

	* Function Name - getAccountInfoWithNameCat()

	* Function Description  -   get account info with name condition

	*/

	function getAccountInfoWithNameCat($value='',$type=''){

		

		if($type=='Name'){

		  $query=$this->db->get_where(TABLE_ACCOUNT,array('Name'=>$value,'CompanyID'=>$this->session->userdata('CompanyID')));

			

		}else{

			$query=$this->db->get_where(TABLE_ACCOUNT,array('Category'=>$value,'CompanyID'=>$this->session->userdata('CompanyID')));

		}

		if($query->num_rows()>0){	

			return $query->row()->Number;

		} 

	}

	

	/**

	* Function Name - getAccountById()

	* Function Description  -   get account info with id condition

	*/

	function getAccountById($id){

		

		$query=$this->db->get_where(TABLE_ACCOUNT,array('Number'=>$id,'CompanyID'=>$this->session->userdata('CompanyID')));

		

		if($query->num_rows()>0){

			return $query->row();

		} 

	}

	

	/**

	* Function Name - savePayment()

	* Function Description  -   saveing payment data in db

	*/	

	function savePayment($table, $columns = array(),$where = NULL, $id = NULL){

		$post=$this->input->post();

		

		//get accounts

		$IncomeAccount=$this->getAccountInfoWithNameCat('Customer Payment','Name');

		//$IncomeAccount= $this->getAccountInfoWithNameCat('Accounts Receivable','Name');

		$cashBankAccountName=$this->getAccountInfoWithNameCat('Cash','Name');

		//$AccountPayableAccountName=$this->getAccountInfoWithNameCat('Account Payable','Name');

		$AccountPayableAccountName=$this->getAccountInfoWithNameCat('Accounts Payable','Name');

		$UndepositedAccountName=$this->getAccountInfoWithNameCat('Undeposited Funds','Name');

		$bankCategoryAccount=$this->getAccountInfoWithNameCat('Bank','Category'); 

		

		if($columns['return_amount']=='on'){

			$columns['Amount'] = (-1) * abs($columns['Amount']);

		}else{

			$columns['Amount'] = abs($columns['Amount']);

		}

		unset($columns['return_amount']);

		//pr($columns);die;

		//pr($post);die;

		

		if($post['paymentSubmitType']){

			switch($post['paymentSubmitType']){

				case 'Expense':

				case 'Liability':

				$columns['Credit'] =((isset($post['Account_auto_id']))?$post['Account_auto_id']:$post['account_payment_id']);//selected account

				//$columns['Debit'] = ((isset($post['payment_category']))?$post['payment_category']:$columns['payment_category']);

				$columns['Debit'] = $columns['payment_category'];

				break;

				case 'Income':

				//pr($columns);die;

				$columns['Debit'] =((isset($post['Account_auto_id']))?$post['Account_auto_id']:$post['account_payment_id']);//selected account

				//$columns['Credit'] = ((isset($post['payment_category']))?$post['payment_category']:$columns['payment_category']);

				$columns['Credit'] = $columns['payment_category'];

				

				break;

				case 'Deposit':

				$columns['Debit'] =((isset($post['Account_auto_id']))?$post['Account_auto_id']:$post['account_payment_id']);

				$columns['Credit'] = $post['mainAccountId'];

				break;

				case 'ClientDeposit':

				$columns['Credit'] =$IncomeAccount;

				$columns['Debit'] = ((isset($post['Account_auto_id']))?$post['Account_auto_id']:$post['account_payment_id']);//selected account

				$columns['EntityType']='DEP';

				unset($columns['payment_category'],$columns['EntityID']);

				break;

				case 'Payout':

				$columns['Credit'] =((isset($post['Account_auto_id']))?$post['Account_auto_id']:$post['account_payment_id']);//selected account

				$columns['Debit'] = $post['mainAccountId'];

				break;

				case 'Client':

				

					/*Code added by shakti*/

					if($post['slider']=='income')

					{

					$columns['Credit'] = $columns['payment_category'];

					}else{

					$columns['Credit'] =$IncomeAccount;

					}

					

				$columns['Debit'] = ((isset($post['Account_auto_id']))?$post['Account_auto_id']:$post['account_payment_id']);//selected account

				break;

				case 'get_cash':

				$columns['Credit'] =$UndepositedAccountName;//selected account

				$columns['Debit'] = $cashBankAccountName;

				break;

				case 'deposit_cash':

				$columns['Credit'] =$cashBankAccountName;  //selected account
				$columns['Debit'] = $UndepositedAccountName;
				//$columns['Debit'] = $bankCategoryAccount;

				break;

				case 'charge_account':

				$columns['Credit'] =$AccountPayableAccountName;//selected account

				$columns['Debit'] = $columns['payment_category'];

				break;

				case 'pay_balance':

				//$columns['Credit'] =//selected account

				$columns['Debit'] = $AccountPayableAccountName;

				$columns['EntityType'] = PAYMENT_ENTITY_TYPE_PAY_BAL;

				

				break;

				

			}

		}

		

		unset($columns['payment_category']);

		/* pr($post);*/

		//pr($columns);die(); 

		if($id) {

			$this->db->where($where, $id);

			$result = $this->db->update($table, $columns);



		} else{

			$result = $this->db->insert($table, $columns);

			

		}

		//pr($columns);die();

		if($result) {

			if(!$id){

				if($post['paymentSubmitType']=='ClientDeposit'){

					$this->db->where('ID', $this->db->insert_id());

					$this->db->update($table, array('ParentID'=>$this->db->insert_id()));

				}

				//echo $this->db->last_query().'<br><br>';die();

				return $this->db->insert_id();

				

			}else{

				return $id;

			}



		} else

			return FALSE;

			

	}

	

	/**

	* Function Name - savePaymentBlank()

	* Function Description  -   method saving balnk payment

	*/	

	function savePaymentBlank($table, $columns = array(),$where = NULL, $id = NULL){

			$result = $this->db->insert($table, $columns);

			if($result) 

				return $this->db->insert_id();

			else

				return FALSE;

	}

	

	/**

	* Function Name - savePaymentBlank()

	* Function Description  -   method saving balnk payment

	*/	

	function UpdatePaymentBlank($table, $columns = array(),$where = NULL, $id = NULL){

			

			$this->db->update($table, $columns, array('ID' => $id)  );

	}

	

	/**

	* Function Name - updatePaymentMultipleCondition()

	* Function Description  -   update method common with multiple

	*/	

	function updatePaymentMultipleCondition($table, $columns = array(),$where = NULL){

			$this->db->where($where);

			$result = $this->db->update($table, $columns);

			

	}

	

	

	/**

	* Function Name - getLastBankAccount()

	* Function Description - Get Last Account number for current company id.

	*/	

	function getLastBankAccount($table, $type,$category,$company){

			$this->db->where(array('Type'=>$type,'Category'=>$category,'CompanyID'=>$company));

			$this->db->order_by('ID','desc');

			$this->db->limit(1);

			$result = $this->db->get($table);

			return $result->row()->Number;

			

	}

	

	/**

	* Function Name - getStartAccountNumber()

	* Function Description  - This will get start number for that account name

	*/

	function getStartAccountNumber($accountCategory){

		if($accountCategory){

			$query=$this->db->get_where(TABLE_ACCOUNT_CATEGORY,array('CategoryName'=>$accountCategory));

			if($query->num_rows()>0){

				return $query->row()->categoryNumber;

			}

		}

	}

	

	/**

	* Function Name - TotalAccountsForCategory()

	* Function Description - Get Last Account number for current company id.

	*/	

	function TotalAccountsCategory($table, $type,$category,$company){

		$this->db->where(array('Type'=>$type,'Category'=>$category,'CompanyID'=>$company));

		$this->db->order_by('ID','desc');

		$result = $this->db->get($table);

		return $result->num_rows();

	}

	

	/**

	* Function Name - getFirstPaymentAccount()

	* Function Description - Get first payment of accountID

	*/	

	function getFirstPaymentAccount($companyID,$accountID,$type){

		

		switch($type){

			case 'Asset':

			$this->db->select('*');

			$this->db->from(TABLE_PAYMENT);

			$this->db->where(array('Debit'=>$accountID,'LocationID'=>$companyID));

			$this->db->order_by('ID');

			$this->db->limit(1);

			$query=$this->db->get();

			

			break;

			case 'Liability':

			$this->db->select('*');

			$this->db->from(TABLE_PAYMENT);

			$this->db->where(array('Credit'=>$accountID,'LocationID'=>$companyID));

			$this->db->order_by('ID');

			$this->db->limit(1);

			$query=$this->db->get();

			break;

		}

		if($query){

		return $query->row();

		}

	}

	

	/**

	*Functionn Name - getSumBusinnessIncome()

	*Function Description - get total of businness income account for current company

	*/

	function getSumBusinnessIncome($condition){

		$businessIncomeNumber=$this->getAccountInfoWithNameCat('Customer Payment','Name');

		$this->db->select_sum('Amount');

				

		if(!empty($condition['report_from']) && !empty($condition['report_to'])){

			

			/* 

				@Developer: Ahan

				@Method: paymentmodel/getSumBusinnessIncome()

				@Params: databasedatejs

				@Creation Date: 10/18/2018

				@Description: Change date formats according to database dateformat

			*/

			

		    $dateFrom=date($this->config->item('databasedatejs'),strtotime($condition['report_from']));

		  	$dateTo=date($this->config->item('databasedatejs'),strtotime($condition['report_to']));

			

			$this->db->where('Date >=', $dateFrom);

			$this->db->where('Date <=', $dateTo);

			

		 // $this->session->userdata('CompanyID');

		   

		}

		 $query=$this->db->get_where(TABLE_PAYMENT,array('LocationID'=>$this->session->userdata('CompanyID'),'Credit'=>$businessIncomeNumber,'DeletedBy'=>NULL));

		//echo $query->row()->Amount;

		//echo $this->db->last_query();die();

		if($query->num_rows()>0){

			return $query->row()->Amount;

		}	

	}



	/**

	*Functionn Name - getSumOtherIncome()

	*Function Description - get total of businness income account for current company

	*/

	function getSumOtherIncome($condition){

		$otherIncomeNumber=$this->getAccountInfoWithNameCat('Other Income','Name');

		$this->db->select_sum('Amount');

		

		if(!empty($condition['report_from']) && !empty($condition['report_to'])){

			/* 

				@Developer: Ahan

				@Method: paymentmodel/getSumOtherIncome()

				@Params: databasedatejs

				@Creation Date: 10/18/2018

				@Description: Change date formats according to database dateformat

			*/

			$dateFrom=date($this->config->item('databasedatejs'),strtotime($condition['report_from']));

			$dateTo=date($this->config->item('databasedatejs'),strtotime($condition['report_to']));

			$this->db->where('Date >=', $dateFrom);

			$this->db->where('Date <=', $dateTo);

		}

		

		$query=$this->db->get_where(TABLE_PAYMENT,array('LocationID'=>$this->session->userdata('CompanyID'),'Credit'=>$otherIncomeNumber,'DeletedBy'=>NULL));

		if($query->num_rows()>0){

			return $query->row()->Amount;

		}	

	}

	

	/**

	*Functionn Name - getAccountAuditBalance()

	*Function Description - get account audit balance from audit table

	*/

	function getAccountAuditBalance($accountID,$companyID){

		if($accountID){

			$this->db->select('account.ID as accountId,account_audit.*');

			$this->db->from(TABLE_ACCOUNT.' As account');

			$this->db->join(TABLE_ACCOUNT_AUDIT.' As account_audit','account_audit.AccountID=account.ID','left');

			$this->db->where(array('account.Number'=>$accountID,'account_audit.DeletedBy'=>null,'account.CompanyID'=>$companyID));

			$query=$this->db->get();

			if($query->num_rows()>0){

				return $query->result_object();

			}

		}

	}

	

	function convert_number_to_words($number) {



    $hyphen      = '-';

    $conjunction = ' and ';

    $separator   = ', ';

    $negative    = 'negative ';

    $decimal     = ' point ';

    $dictionary  = array(

        0                   => 'zero',

        1                   => 'one',

        2                   => 'two',

        3                   => 'three',

        4                   => 'four',

        5                   => 'five',

        6                   => 'six',

        7                   => 'seven',

        8                   => 'eight',

        9                   => 'nine',

        10                  => 'ten',

        11                  => 'eleven',

        12                  => 'twelve',

        13                  => 'thirteen',

        14                  => 'fourteen',

        15                  => 'fifteen',

        16                  => 'sixteen',

        17                  => 'seventeen',

        18                  => 'eighteen',

        19                  => 'nineteen',

        20                  => 'twenty',

        30                  => 'thirty',

        40                  => 'fourty',

        50                  => 'fifty',

        60                  => 'sixty',

        70                  => 'seventy',

        80                  => 'eighty',

        90                  => 'ninety',

        100                 => 'hundred',

        1000                => 'thousand',

        1000000             => 'million',

        1000000000          => 'billion',

        1000000000000       => 'trillion',

        1000000000000000    => 'quadrillion',

        1000000000000000000 => 'quintillion'

    );



    if (!is_numeric($number)) {

        return false;

    }



    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {

        // overflow

        trigger_error(

            'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,

            E_USER_WARNING

        );

        return false;

    }



    if ($number < 0) {

        return $negative . convert_number_to_words(abs($number));

    }



    $string = $fraction = null;



    if (strpos($number, '.') !== false) {

        list($number, $fraction) = explode('.', $number);

    }



    switch (true) {

        case $number < 21:

            $string = $dictionary[$number];

            break;

        case $number < 100:

            $tens   = ((int) ($number / 10)) * 10;

            $units  = $number % 10;

            $string = $dictionary[$tens];

            if ($units) {

                $string .= $hyphen . $dictionary[$units];

            }

            break;

        case $number < 1000:

            $hundreds  = $number / 100;

            $remainder = $number % 100;

            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];

            if ($remainder) {

                $string .= $conjunction . convert_number_to_words($remainder);

            }

            break;

        default:

            $baseUnit = pow(1000, floor(log($number, 1000)));

            $numBaseUnits = (int) ($number / $baseUnit);

            $remainder = $number % $baseUnit;

            $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];

            if ($remainder) {

                $string .= $remainder < 100 ? $conjunction : $separator;

                $string .= convert_number_to_words($remainder);

            }

            break;

    }



    if (null !== $fraction && is_numeric($fraction)) {

        $string .= $decimal;

        $words = array();

        foreach (str_split((string) $fraction) as $number) {

            $words[] = $dictionary[$number];

        }

        $string .= implode(' ', $words);

    }



    return $string;

}

	

## End Extend   

}
