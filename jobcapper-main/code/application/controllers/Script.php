<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Script extends MY_Controller {
			var $data = array();
			var $error = array();
			var $template = array();
			var $middle = '';
			var $left = '';
			var $right = '';
			public function __construct() {
				parent::__construct();
				$this->load->helper('general');

			}
			
	public function updateJobnumber(){	
		
		$companyRecord = $this->UniversalModel->getRecords(TABLE_COMPANY,array());	
		foreach($companyRecord as $company){
			$rr=1;
			$jobRecord = $this->UniversalModel->getRecords(TABLE_JOB,array('companyID'=>$company['ID']));	
	
		if(is_array($jobRecord) && count($jobRecord)>0) {
			foreach($jobRecord as $jobrecord){
				$number = str_pad($rr,3, 0, STR_PAD_LEFT);
				$sqlUpdate = 'update job set JobNumber='.$company["CompanyJobPreset"].$number.'  where CompanyID='.$company["ID"].' and ID ='.$jobrecord["ID"];
				
				//$this->db->query($sqlUpdate);
				echo $sqlUpdate."<br><br>";
				
				
				$rr++;
			}	
		}
	
	
}
		
		
	}	

	public function permissoin_category(){
	$privililegesRecord = $this->UniversalModel->getRecords(TABLE_USER_ROLE_PRIVILEGES,array('ParentID'=>0));	
	pr($privililegesRecord);
	$sqlQuery = "INSERT INTO `permission_category` (`ID`, `Name`) VALUES ";
	$i = 1;
	foreach($privililegesRecord as $record){		
		
		$sqlQuery.="(".$i.", '".$record['Module']."'),";
		$i++;
	}
	echo $sqlQuery;
		
		

	}	
	
	
	
	function setkeyLocation(){
			//$defautConfirmationCode =  random_string('numeric', 10); 
			/*$this->load->model('ScriptModel','ScriptModel');
			$this->db->query('SET foreign_key_checks = 0;');
			$this->db->query('truncate `key_permission` ;');
			$this->db->query('truncate `company_key` ;');
			$this->db->query('truncate `subscription_package` ;');
			$this->db->query('truncate `subscription_payment` ;');
			$this->db->query('truncate `subscription` ;');
			$this->db->query('SET foreign_key_checks = 1;');
			$this->db->query("UPDATE `user` SET `UserRoleID` = '3' WHERE `user`.`UserRoleID` = 5;");*/
		$UserRecords =  $this->ScriptModel->getUsersScript('','','' ,'');	
		foreach($UserRecords as $record) {
			
			$keyLimit = $record['KeyLimit'];
			$LocationLimit = $record['LocationLimit'];
			$userID = $record['userID'];
			$planID = $record['PlanID'];
			
				// Save in subscription payment table
				$subscription_payment_data = array();
				$subscription_payment_data['Amount'] = urldecode($record['Price']);
				$subscription_payment_data['TransactionID'] = '';
				$subscription_payment_data['CreatedBy'] = $userID;
				$subscription_payment_data['UpdatedBy'] = $userID;
				$subscription_payment_data['Successful'] = 1;
				//$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$subscription_payment_data);
				// Save in subscription
				$subscription = array();
				$subscription['UserID'] = $userID;
				//$subscription['SubscriptionPlanID'] = $this->input->post("planID");
				$subscription['SubscriptionPaymentID'] = $subscription_payment_id;
				$subscription['StartDate'] = date($this->config->item('sitedatedbtimerev'));
				$subscription['EndDate'] = 	date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));
				$subscription['CreatedBy'] = $userID;
				$subscription['UpdatedBy'] = $userID;;
				//$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);
			
				// Save in subscription package
					if($planID!=""){
						$subscriptionPackage = array();
						$subscriptionPackage['SubscriptionID'] = $subscriptionID;
						$subscriptionPackage['SubscriptionPlanID'] = $planID;
						//$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);
					}
					if($keyLimit > 0 ) {
						for($companykeyLimit = 1;$companykeyLimit<=$keyLimit;$companykeyLimit++){
							$CompanyKey = array(
								'CompanyID'=>NULL,
								'KeyOwner'=>$userID,
								'IssuedBy'=>NULL,
								'IssuedTo'=>NULL,
								'CompanyPersonRole'=>NULL,
								'Status'=>NULL,
								'CreatedBy'=>$userID,
								'UpdatedBy'=>$userID
							);
							//$this->UniversalModel->save(TABLE_COMPANY_KEY,$CompanyKey);
						}
						
					
					}
			
		}		
		echo "Record insert SucussFully";
		//pr($UserRecords );	
	
	}
	
	
	public function set_account_company(){
	
		$companyRecord = $this->UniversalModel->getRecords(TABLE_COMPANY,array('DeletedBy'=>NULL));	
		
		foreach($companyRecord as $rec){
		
			
				$this->check_company_account('Cash',$rec['ID']);
				$this->check_company_account('Inventory',$rec['ID']);
				$this->check_company_account('Undeposited Funds',$rec['ID']);
				$this->check_company_account('Account Payable',$rec['ID']);
				
		
		}
	
		
	
	}
	
	public function check_company_account($accountName = '',$companyID  = ''){
	
		$accountRecord = $this->UniversalModel->getRecord(TABLE_ACCOUNT,array('Name'=>$accountName,'CompanyID'=>$companyID));	
		//echo $accountName.$this->db->last_query()."<br>";
		if($accountRecord->ID == ''){	
			
			$accountData = array(
								'CompanyID'=>$companyID,
								'Name'=>$accountName,
								'Balance'=>'0.00',
								'Reconciled'=>date($this->config->item('sitedatedbtimerev')),
								
							);
			pr($accountData);				
			$this->UniversalModel->save(TABLE_ACCOUNT,$accountData);
		
		}
	
	}
	
	public function accounts(){
	
		$accountRecords = $this->UniversalModel->getRecords(TABLE_ACCOUNT,array());
		foreach($accountRecords as $rec){
			$this->accounts_payment($rec['ID'],$rec['CompanyID']);
		}
	
	}
	
	public function accounts_payment($accountID = '',$companyID  = ''){
	
		$paymentRecord = $this->UniversalModel->getRecord(TABLE_PAYMENT,array('AccountID'=>$accountID,'DeletedBy'=>NULL));	
		echo $accountID.$this->db->last_query()."<br>";
		if($paymentRecord->ID == ''){	
			
			$paymentDataInsert = array(							
							'JobBaseEntityID'=>NULL,
							'CategoryID'=>PAYMENT_CATEGORY_ACCOUNT_RECEIVABLE_ID,
							'LocationID'=>$companyID,
							'Date'=> date($this->config->item('sitedatedbrev')),
							'Amount'=>	'0.00',
							'Direction'=>"Received",							
							'PaymentTypeID'=>PAYMENT_TYPE_CASH,							
							'EntityID'=>PAYMENT_ENTITY_ID_ACCOUNT,
							'EntityType'=>'OTHER',
							'Debit'=>'0.00',
							'Credit'=>'0.00',
							'AccountID'=>$accountID,
							'CreatedBy'=>'-1',
							'UpdatedBy'=>'-1'
							);
							pr($paymentDataInsert);
				$payment =  $this->UniversalModel->save(TABLE_PAYMENT,$paymentDataInsert);
		
		}
	
	}
	
	
	public function update_pending(){
	
		$this->db->query("UPDATE account   SET Name = REPLACE(Name, 'Pending', 'Undeposited Funds')");
	}
	
}

/* End of file script.php */
/* Location: ./application/controllers/script.php */