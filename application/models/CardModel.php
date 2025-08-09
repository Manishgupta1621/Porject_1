<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class CardModel extends CI_Model {
	function MyModel(){
		parent::__construct();
	}
	/**
	* Function Name - getCardDetail()
	* Function Description  -   Get  Business card Details
	*/	
	public function getCardDetail($id){	
		$this->db->select("business_cards.CategoryID as CategoryID,phonenumber.ID  as PhoneTableID,address.ID  as AddressTableID,business_card_role.ID as BusinessCardRoleTableID,business_cards.ID as BusinessCardID,business_cards.UserId as  BusinessCardUserID,business_cards.JobTitle,business_cards.Industry,			business_cards.NickName,business_cards.CompanyName,business_cards.CompanyLocationID,business_cards.Background,phonenumber.Name as PhonePersonName,phonenumber.Number,address.AddressLine1,address.AddressLine2,GROUP_CONCAT(business_card_line.Note SEPARATOR '||@') as businessCustomLines,address.AddressType,address.City,address.State,address.Zip, ,business_card_role.PersonRoleID");
			$this->db->from(TABLE_BUSINESS_CARDS.' AS business_cards');	
			$this->db->join(TABLE_BUSINESS_CARD_LINE.' AS business_card_line', 'business_card_line.BusinessCardID = business_cards.ID', 'left');
			$this->db->join(TABLE_BUSINESS_CARD_ADDRESS.' AS business_card_address', 'business_card_address.BusinessCardID = business_cards.ID', 'left');
			$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = business_card_address.AddressID', 'left');
		
			$this->db->join(TABLE_BUSINESS_CARD_PHONE.' AS business_card_phone', 'business_card_phone.BusinessCardID = business_cards.ID and business_card_phone.DeletedBy is NULL', 'left');
			$this->db->join(TABLE_PHONE_NUMBER.' as phonenumber', 'phonenumber.ID = business_card_phone.PhoneNumberID and phonenumber.DeletedBy is NULL', 'left');
			$this->db->join(TABLE_BUSINESS_CARDS_ROLE.' as business_card_role', 'business_card_role.BusinessCardID = business_cards.ID and business_card_role.DeletedBy is NULL', 'left');
			$whereSearch = "business_cards.DeletedBy is NULL  and business_cards.ID = '".$id."'";
			$this->db->where($whereSearch);
			$query = $this->db->get();	
			if($query->num_rows() > 0 ){
				return $query->first_row('array');
			}else{
				return false;
			}
	}
	/**
	* Function Name - getUserCards()
	* Function Description  -   Get User cards
	*/
	public function getUserCards($userID = ''){
		$this->db->select("business_cards.ID as BusinessCardID,BusinessCardNetwork.ID as BusinessCardNetworkID,business_cards.UserId as  BusinessCardUserID,BusinessCardNetwork.NetworkType as  BusinessCardNetworkType,business_cards.JobTitle,business_cards.Industry,business_cards.NickName,business_cards.CompanyName,business_cards.Background,phonenumber.Name as PhonePersonName,phonenumber.Number,user.Username,							address.AddressLine1,address.AddressLine2,address.AddressType,address.City,address.State,address.Zip,GROUP_CONCAT(business_card_line.Note ORDER BY business_card_line.LineOrder ASC SEPARATOR '||@') as businessCustomLines,business_card_line.Note");
		$this->db->from(TABLE_BUSINESS_CARDS.' AS business_cards');
		$this->db->join(TABLE_BUSINESS_CARD_LINE.' AS business_card_line', 'business_card_line.BusinessCardID = business_cards.ID', 'left');
		$this->db->join(TABLE_COMPANY_ADDRESS.' AS business_card_address', 'business_card_address.ID = business_cards.CompanyLocationID', 'left');
		$this->db->join(TABLE_USER.' AS user', 'user.ID = business_cards.UserID', 'left');
		$this->db->join(TABLE_BUSINESS_CARD_NETWORK." AS BusinessCardNetwork", "BusinessCardNetwork.BusinessCardID = business_cards.ID and BusinessCardNetwork.DeletedBy is NULL and BusinessCardNetwork.UserID = '".$this->session->userdata('user_id')."'", "left");
		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = business_card_address.AddressID', 'left');
	
		$this->db->join(TABLE_BUSINESS_CARD_PHONE.' AS business_card_phone', 'business_card_phone.BusinessCardID = business_cards.ID and business_card_phone.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_PHONE_NUMBER.' AS  phonenumber', 'phonenumber.ID = business_card_phone.PhoneNumberID and phonenumber.DeletedBy is NULL', 'left');
                $whereSearch = "user.DeletedBy IS NULL";
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}
		$this->db->group_by('business_cards.ID');
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}

	}
	
	/**
	* Function Name - getCards()
	* Function Description  -   Get All Business card  
	*/
	public function getCards($offset = '',$num = '', $order_by = '',$postData = null, $totalcount=0){
		
		
		$leadwherecouse = ' where ';
		
		$leadwhere = '';
		
		//SELECT profile.ID as ProfileID, profile.FirstName, profile.LastName, profile.ProfileCategories, company.Name as CompanyName, phonenumber.Number, phonenumber.AreaCode, user.Username, address.AddressLine1, address.AddressLine2, address.AddressType, address.City, address.State, address.Zip, company_key.Status as KeyStatus, company_key.ID as CompanyKeyID, BusinessCardNetwork.ID as BusinessCardNetworkID, profile.UserId as BusinessCardUserID, BusinessCardNetwork.NetworkType as BusinessCardNetworkType, BusinessCardNetwork.isFavorite, GROUP_CONCAT(prc.Label ORDER BY prc.Trade_ID DESC) SkillName, GROUP_CONCAT(prc.Parent ORDER BY prc.ID) SkillParentName, GROUP_CONCAT(t.Label ORDER BY prc.Trade_ID DESC) BusinessIcon, GROUP_CONCAT(prc.ID ORDER BY prc.Trade_ID DESC) prcID, prc.Trade_ID as business_icon, GROUP_CONCAT(prc.Trade_ID) SkillID, user.Username, user.UserEmail, user.ID as UserID FROM (`profile` AS profile) INNER JOIN `user` AS user ON `user`.`ID` = `profile`.`UserID` and user.DeletedBy IS NULL LEFT JOIN `company` AS company ON `company`.`Owner` = `user`.`ID` LEFT JOIN `company_key` AS company_key ON `company_key`.`IssuedTo` = `profile`.`UserID` and company_key.CompanyID = 1 LEFT JOIN profile_categories prc ON FIND_IN_SET(prc.ID, profile.ProfileCategories) > 0 LEFT JOIN trade as t ON prc.Trade_ID=t.ID LEFT JOIN `business_card_network` AS BusinessCardNetwork ON `BusinessCardNetwork`.`ProfileID` = `profile`.`ID` and BusinessCardNetwork.DeletedBy is NULL and BusinessCardNetwork.UserID = '19' LEFT JOIN `address` AS address ON `address`.`ID` = `profile`.`PrimaryAddress` LEFT JOIN `phone_number` AS phonenumber ON `phonenumber`.`ID` = `profile`.`PrimaryPhone` and phonenumber.DeletedBy is NULL WHERE `BusinessCardNetwork`.`DeletedBy` is NULL and BusinessCardNetwork.UserID = '19' GROUP BY `profile`.`ID` ORDER BY `profile`.`ID` desc LIMIT 100
		$uriLastSegment=$this->uri->segment(2);
		
		if($uriLastSegment=='my_business_cards' && $postData['all']!='1'){
			//$whereSearch = "user.DeletedBy is NULL and profile.UserID = '".$this->session->userdata('user_id')."'	  and  user.DeletedBy IS NULL ";
			$whereSearch = "where BusinessCardNetwork.DeletedBy is NULL and BusinessCardNetwork.UserID = '".$this->session->userdata('user_id')."' and user.ID IS NOT NULL ";
			
			if($_GET['tabs'] !='' && $_GET['tabs']=='2' || $_GET['tabs']=='3'){
			 $leadwhere .=$leadwherecouse." ln.DeletedBy is NULL and ln.UserID = '".$this->session->userdata('user_id')."' "; 
			}
		 
			$leadwherecouse = " and ";
			if($postData['myFavCards'] ){
				$whereSearch.=" and BusinessCardNetwork.isFavorite='1'";
				$leadwhere .=$leadwherecouse." ln.isFavorite='1'";
				$leadwherecouse = " and ";
			}
			
		}else{
			$whereSearch = "where user.DeletedBy is NULL and profile.UserID != '".$this->session->userdata('user_id')."' and  user.DeletedBy IS NULL and user.ID IS NOT NULL ";
			if($postData['skillCategory']){
				$postDataCategory=$postData['skillCategory'];
				$whereSearch.=" and prc.ID NOT IN(".$postDataCategory.")";
			}
			
		}
		if($postFilterTrade){
			
			//$whereSearch.=" and FIND_IN_SET(".$postFilterTrade.", prc.ProfileCategories)";
		}
		
		if(isset($postData['first_name']) && $postData['first_name']!="") {
			$whereSearch.= " and profile.FirstName like '%".cleanStr($postData['first_name'])."%'";
			$leadwhere .= $leadwherecouse." leads.ExecutiveFirstName like '%".cleanStr($postData['first_name'])."%' ";
			$leadwherecouse = " and ";
			
		}
		if(isset($postData['last_name']) && $postData['last_name']!="") {
			$whereSearch.= " and profile.LastName like '%".cleanStr($postData['last_name'])."'";
			$leadwhere .= $leadwherecouse." leads.ExecutiveLastName like '%".cleanStr($postData['last_name'])."%'";
			$leadwherecouse = " and ";
		}
		
		if(isset($postData['zipcode']) && $postData['zipcode']!="") {
			$whereSearch.= " and address.Zip='".$postData['zipcode']."'";
			$leadwhere .= $leadwherecouse." leads.ZipCode= '".$postData['zipcode']."'";
			$leadwherecouse = " and ";
		}
		if(isset($postData['state']) && $postData['state']!="") {
			$whereSearch.= " and address.State='".$postData['state']."'";
			$leadwhere .= $leadwherecouse." leads.State= '".$postData['state']."'";
			$leadwherecouse = " and ";
		}
		 if(isset($postData['city']) && $postData['city']!="") {
			$whereSearch.= " and address.City='".$postData['city']."'";
			$leadwhere .= $leadwherecouse." leads.City= '".$postData['city']."'";
			$leadwherecouse = " and ";
		} 
		
		
		if(isset($postData['company']) && $postData['company']!="") {
			$whereSearch.= " and company.Name like '%".cleanStr($postData['company'])."%'";
			$leadwhere .= $leadwherecouse." leads.CompanyName like '%".cleanStr($postData['company'])."%'";
			$leadwherecouse = " and ";
		}
		$havingcouse = '';
		if(isset($postData['profile_skill']) && $postData['profile_skill']!="") {
		
		//$whereSearch.= " and t.Name like '%".cleanStr($postData['profile_skill'])."%'";
		$havingcouse.= " having FIND_IN_SET('".$postData['profile_skill']."', BusinessTradeName)";
		
		$leadwhere.= $leadwherecouse." leadt.Name like '%".cleanStr($postData['profile_skill'])."%'";
		
		$leadwherecouse = " and ";
		
			//$whereSearch.=" and FIND_IN_SET(".$postData['filterTrade'].", prc.ProfileCategories)";
		
		}
		if(isset($postData['role']) && $postData['role']!="") {
			//$whereSearch.= " and user.UserRoleID ='".$postData['role']."'";
			/* $leadwhere .= $leadwherecouse." leads.CompanyName like '%".cleanStr($postData['role'])."'"; $leadwherecouse = " and ";*/
			
		}
		
		if(isset($postData['user_type']) && $postData['user_type']!="") {
			
			$whereSearch.= " and user.UserRoleID = '".cleanStr($postData['user_type'])."'";
		}
		if(isset($postData['search_date']) && $postData['search_date']!="") {
			$whereSearch.= " and DATE(user.CreatedAt) like '%".date($this->config->item('sitedatedbrev'),strtotime($postData['search_date']))."'";
		}
		$trade_id=false;
		
		
	
		/* if( $order_by != NULL ){
			$query->order_by($order_by[0],$order_by[1]);
		}	
		$query->group_by('profile.ID');
		if($num != NULL || $offset != NULL){
			$query->limit($num, $offset);
		}*/
		 
		//INNER JOIN `user` AS user ON `user`.`ID` = `profile`.`UserID` and user.DeletedBy IS NULL LEFT JOIN `company` AS company ON `company`.`Owner` = `user`.`ID` LEFT JOIN `company_key` AS company_key ON `company_key`.`IssuedTo` = `profile`.`UserID` and company_key.CompanyID = 1 LEFT JOIN profile_categories prc ON FIND_IN_SET(prc.ID, profile.ProfileCategories) > 0 LEFT JOIN trade as t ON prc.Trade_ID=t.ID LEFT JOIN `business_card_network` AS BusinessCardNetwork ON `BusinessCardNetwork`.`ProfileID` = `profile`.`ID` and BusinessCardNetwork.DeletedBy is NULL and BusinessCardNetwork.UserID = '19' LEFT JOIN `address` AS address ON `address`.`ID` = `profile`.`PrimaryAddress` LEFT JOIN `phone_number` AS phonenumber ON `phonenumber`.`ID` = `profile`.`PrimaryPhone` and phonenumber.DeletedBy is NULL ".$whereSearch."
		
		//echo $whereSearch.'<br />';
		
		$limit = '';
		if($num != NULL || $offset != NULL){
			$limit = ' limit '.$offset.','.$num;
		}
		
		$userquery = "SELECT profile.ID as ProfileID, profile.FirstName as FirstName, profile.LastName as LastName, profile.ProfileCategories, company.Name as CompanyName, phonenumber.Number as Number, phonenumber.AreaCode, user.Username, address.AddressLine1 as AddressLine1, address.AddressLine2, address.AddressType, address.City, address.State, address.Zip as ZIP, company_key.Status as KeyStatus, company_key.ID as CompanyKeyID, BusinessCardNetwork.ID as BusinessCardNetworkID, profile.UserId as BusinessCardUserID, BusinessCardNetwork.NetworkType as BusinessCardNetworkType, BusinessCardNetwork.isFavorite, GROUP_CONCAT(prc.Label ORDER BY prc.Trade_ID DESC) SkillName, GROUP_CONCAT(prc.Parent ORDER BY prc.ID) SkillParentName, GROUP_CONCAT(t.Label ORDER BY prc.Trade_ID DESC) BusinessIcon, GROUP_CONCAT(prc.ID ORDER BY prc.Trade_ID DESC) prcID, prc.Trade_ID as business_icon, GROUP_CONCAT(prc.Trade_ID) SkillID, user.Username, user.UserEmail, user.ID as UserID,
		profile.Facebook as Facebook, profile.Twitter as Twitter, profile.LinkedIn as LinkedIn, profile.GooglePlus as GooglePlus, profile.Website as Website, user_image.Filepath as filename,  GROUP_CONCAT(t.Name ORDER BY prc.Trade_ID DESC) BusinessTradeName, 'user' as cardtype 
		
		FROM ".DBNAME.".`".TABLE_PROFILE."` AS profile INNER JOIN ".DBNAME.".`".TABLE_USER."` AS user ON `user`.`ID` = `profile`.`UserID` and user.DeletedBy IS NULL 
		LEFT JOIN ".DBNAME.".`".TABLE_COMPANY."` AS company ON `company`.`Owner` = `user`.`ID` 
		LEFT JOIN ".DBNAME.".".TABLE_PROFILE_CATEGORIES." prc ON FIND_IN_SET(prc.ID, profile.ProfileCategories) > 0 
		LEFT JOIN ".DBNAME.".trade as t ON prc.Trade_ID=t.ID 
				
		LEFT JOIN ".DBNAME.".`".TABLE_BUSINESS_CARD_NETWORK."` AS BusinessCardNetwork ON `BusinessCardNetwork`.`ProfileID` = `profile`.`ID` and BusinessCardNetwork.DeletedBy is NULL and BusinessCardNetwork.UserID = '".$this->session->userdata('user_id')."' LEFT JOIN ".DBNAME.".`address` AS address ON `address`.`ID` = `profile`.`PrimaryAddress` 
		LEFT JOIN ".DBNAME.".`phone_number` AS phonenumber ON `phonenumber`.`ID` = `profile`.`PrimaryPhone` and phonenumber.DeletedBy is NULL 
		LEFT JOIN user_image on user_image.ID=profile.ProfileImage 
		LEFT JOIN ".DBNAME.".`".TABLE_COMPANY_KEY."` AS company_key ON `company_key`.`IssuedTo` = `profile`.`UserID` and company_key.CompanyID = '".$this->session->userdata('CompanyID')."' 
		".$whereSearch." group by profile.ID $havingcouse ";
		
		$businessquery = "SELECT leads.ID as ProfileID,leads.ExecutiveFirstName as FirstName,leads.ExecutiveLastName as LastName,'', leads.CompanyName as CompanyName, leads.PhoneNumberCombined as Number, '','', leads.Address as AddressLine1, '','', leads.City , leads.State, leads.ZipCode as Zip,'','',ln.ID as BusinessCardNetworkID,leads.ID as BusinessCardUserID,'',ln.isFavorite,'','',GROUP_CONCAT(leadt.Label ORDER BY sc.TradeID DESC) BusinessIcon ,'','','','','','',
		leads.Facebook as Facebook, leads.Twitter as Twitter, leads.LinkedIn as LinkedIn, leads.GooglePlus as GooglePlus, leads.Website as Website, '', '', 'business' as cardtype from ".DBNAMELEAD.".leads 
		LEFT JOIN ".DBNAMELEAD.".leads_network  as ln ON ln.LeadID=leads.ID LEFT JOIN ".DBNAMELEAD.".sic_code sc ON leads.PrimarySICCode = sc.SICCode LEFT JOIN ".DBNAMELEAD.".trade leadt ON leadt.ID = sc.TradeID 
		$leadwhere  group by leads.ID " ;
		
		/* LEFT JOIN ".DBNAME.".".TABLE_USER_ROLE." as ur ON ur.ID=user.UserRoleID 
			LEFT JOIN lead_network as ln ON ln.LeadID= leads.ID 
		
		*/
	
		
		//user.Username as Username, user.Username as Username, user.UserEmail, user.ID as UserID
		if($_GET['search_type']=='user' || $_GET['first_name'] !='' || $_GET['last_name'] !=''){
			$finalquery = $userquery." ".$limit;
		}
		else if ($_GET['search_type']=='business'){
			$finalquery = $businessquery." ".$limit;
		}
		else {
			$finalquery = $userquery." UNION ".$businessquery." ".$limit;
		}
		
		//echo $finalquery; die();
		
		 $query = $this->db->query($finalquery);
		//Company Name	Executive First Name	Executive Last Name	Address	City	State	ZIP Code	Phone Number Combined	Website	Company Description	Primary SIC Code	Primary SIC Description	Twitter	Linked-In	Facebook	Google Plus

		//echo $query->last_query();
	
			
			
				if($totalcount==1){
				return $query->num_rows();
				}else{
				
					if($this->input->get('role') && $this->input->get('role')!=''){
							
						$result2=$query->result_array();
						foreach($result2 as $results){
						$string2=$results['prcID'];
						
						if($this->input->get('role')==5 && $results["cardtype"]=='business'){
							$data[]=$results;
						}else{
						$what_to_find2 = $this->input->get('role');
						if (preg_match('/\b' . $what_to_find2 . '\b/', $string2)) {  
						$data[]=$results;
						}
						}
						}
						//pr($data);die;
						return $data;
						
					}else{
						return $query->result_array();
						}
					
			}
				
	}
	
	
	public function gettradeIcon($profilecategory){
		$profilecategory = trim(trim($profilecategory,','));
		if( $profilecategory != '' ){
		$trades = "SELECT  GROUP_CONCAT(td.Label  ORDER BY tpc.Trade_ID DESC) as business , GROUP_CONCAT(td.ID  ) as businesstradeID ,GROUP_CONCAT(td.Name) as businessSkillName FROM ".DBNAME.".trade
		td LEFT JOIN ".DBNAME.".".TABLE_PROFILE_CATEGORIES."  tpc
		 ON tpc.Trade_ID = td.ID where tpc.ID IN (".$profilecategory.") ";
		 
		 
		$query = $this->db->query($trades);
		
		
		
		return $query->result_array();
		}
		return array();
	}
	
	
	public function getInsAdjustorByPersonId($person_id = ''){
		
		$this->db->select("ID,PersonID");
		$this->db->from(TABLE_INSURANCE_ADJUSTER.' AS insurance_adjustor');
		$this->db->where( array('insurance_adjustor.PersonID'=>$person_id) );
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->first_row('array');

		}else{
			return false;

		}
		
		
	}	
	
	/**
	* Function Name - getCards()
	* Function Description  -   Get All Business card  
	*/
	public function getCards__bkp($offset = '',$num = '', $order_by = '',$postData = null){
		$uriLastSegment=$this->uri->segment(2);
		
		$this->db->select("profile.ID as ProfileID,profile.FirstName,profile.LastName,profile.ProfileCategories,company.Name as CompanyName,phonenumber.Number,phonenumber.AreaCode,user.Username,address.AddressLine1,address.AddressLine2,address.AddressType,address.City,address.State,address.Zip,company_key.Status as KeyStatus,company_key.ID as CompanyKeyID,BusinessCardNetwork.ID as BusinessCardNetworkID,profile.UserId as BusinessCardUserID,BusinessCardNetwork.NetworkType as BusinessCardNetworkType,BusinessCardNetwork.isFavorite,GROUP_CONCAT(prc.Label ORDER BY prc.Trade_ID DESC) SkillName,GROUP_CONCAT(prc.Parent ORDER BY prc.ID) SkillParentName,GROUP_CONCAT(t.Label ORDER BY prc.Trade_ID DESC) BusinessIcon,GROUP_CONCAT(prc.ID ORDER BY prc.Trade_ID DESC) prcID,
		prc.Trade_ID as business_icon,GROUP_CONCAT(prc.Trade_ID) SkillID,user.Username,user.UserEmail,user.ID as UserID",false);
		$this->db->from(TABLE_PROFILE.' AS profile');
			
		$this->db->join(TABLE_USER.' AS user', 'user.ID = profile.UserID and user.DeletedBy IS NULL', 'inner');
		$this->db->join(TABLE_COMPANY.' AS company', 'company.Owner = user.ID', 'left');
		
		$this->db->join(TABLE_COMPANY_KEY.' AS company_key', 'company_key.IssuedTo = profile.UserID and company_key.CompanyID = '.$this->session->userdata('CompanyID').'', 'left');	
		$this->db->_protect_identifiers=false;
		$this->db->join(TABLE_PROFILE_CATEGORIES.'  prc', "FIND_IN_SET(prc.ID, profile.ProfileCategories) > 0 ", 'left',false);
		$this->db->join('trade as t', "prc.Trade_ID=t.ID", 'left',false);
		$this->db->_protect_identifiers=true;		
		$this->db->join(TABLE_BUSINESS_CARD_NETWORK." AS BusinessCardNetwork", "BusinessCardNetwork.ProfileID = profile.ID and BusinessCardNetwork.DeletedBy is NULL and BusinessCardNetwork.UserID = '".$this->session->userdata('user_id')."'", "left");
		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = profile.PrimaryAddress', 'left');		
		$this->db->join(TABLE_PHONE_NUMBER.' AS  phonenumber', 'phonenumber.ID = profile.PrimaryPhone and phonenumber.DeletedBy is NULL', 'left');
		$postFilterTrade=$postData['filterTrade'];
		if($uriLastSegment=='my_business_cards' && $postData['all']!='1'){
			//$whereSearch = "user.DeletedBy is NULL and profile.UserID = '".$this->session->userdata('user_id')."'	  and  user.DeletedBy IS NULL ";
			$whereSearch = "BusinessCardNetwork.DeletedBy is NULL and BusinessCardNetwork.UserID = '".$this->session->userdata('user_id')."' ";
			if($postData['myFavCards']){
				$whereSearch.=" and BusinessCardNetwork.isFavorite='1'";
			}
			
		}else{
			$whereSearch = "user.DeletedBy is NULL and profile.UserID != '".$this->session->userdata('user_id')."'	  and  user.DeletedBy IS NULL ";
			if($postData['skillCategory']){
				$postDataCategory=$postData['skillCategory'];
				$whereSearch.=" and prc.ID NOT IN(".$postDataCategory.")";
			}
			
		}
		if($postFilterTrade){
			
			//$whereSearch.=" and FIND_IN_SET(".$postFilterTrade.", prc.ProfileCategories)";
		}
		
		
		if(isset($postData['first_name']) && $postData['first_name']!="") {
			$whereSearch.= " and profile.FirstName like '%".cleanStr($postData['first_name'])."'";
		}
		if(isset($postData['last_name']) && $postData['last_name']!="") {
			$whereSearch.= " and profile.LastName like '%".cleanStr($postData['last_name'])."'";
		}
		
		if(isset($postData['user_type']) && $postData['user_type']!="") {
			
			$whereSearch.= " and user.UserRoleID = '".cleanStr($postData['user_type'])."'";
		}
		if(isset($postData['search_date']) && $postData['search_date']!="") {
			$whereSearch.= " and DATE(user.CreatedAt) like '%".date($this->config->item('sitedatedbrev'),strtotime($postData['search_date']))."'";
		}
		
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}	
		$this->db->group_by('profile.ID');
		if($num != NULL || $offset != NULL){
			$this->db->limit($num, $offset);
		}
		
		$query = $this->db->get();
		//echo $this->db->last_query();
		
		if( $query->num_rows() > 0 ){
			
			if($this->input->get('filter')){
				$result=$query->result_array();
				
				foreach($result as $results){
					$string=$results['SkillID'];
					$what_to_find = $this->input->get('filter');
					if (preg_match('/\b' . $what_to_find . '\b/', $string)) {  
						$data[]=$results;
					}
				}
				return $data;
				
			}else if($this->input->get('profile_skill')){
				
				$result1=$query->result_array();
				
				foreach($result1 as $results){
					$string1=$results['SkillID'];
					$what_to_find1 = $this->input->get('profile_skill');
					if (preg_match('/\b' . $what_to_find1 . '\b/', $string1)) {  
						$data[]=$results;
					}
				}
				return $data;
				
			}else if($this->input->get('profile_skill_main')){
				$result2=$query->result_array();
				foreach($result2 as $results){
					$string2=$results['prcID'];
					$what_to_find2 = $this->input->get('profile_skill_main');
					if (preg_match('/\b' . $what_to_find2 . '\b/', $string2)) {  
						$data[]=$results;
					}
				}
				//pr($data);die;
				return $data;
			}else{
				//pr($query->result_array());die;
				return $query->result_array();
			}
			
			
		}else{
			return false;
		}
	}
	
	
	
	
	
	/**
	* Function Name - getCards()
	* Function Description  -   Get All Business card  (BackUp 26Nov2015)
	*/
	public function getCardsBackUp($offset = '',$num = '', $order_by = '',$postData = null){
		$this->db->select("profile.FirstName,profile.LastName,business_cards.ID as BusinessCardID,BusinessCardNetwork.ID as BusinessCardNetworkID,business_cards.UserId as  BusinessCardUserID,BusinessCardNetwork.NetworkType as  BusinessCardNetworkType,BusinessCardNetwork.isFavorite,business_cards.JobTitle,business_cards.Industry,business_cards.NickName,business_cards.CompanyName,business_cards.Background,phonenumber.Name as PhonePersonName,phonenumber.Number,phonenumber.AreaCode,user.Username,							address.AddressLine1,address.AddressLine2,address.AddressType,address.City,address.State,address.Zip,
		company_key.Status as KeyStatus,
		company_key.ID as CompanyKeyID,
		GROUP_CONCAT( DISTINCT (business_card_line.Note) ORDER BY business_card_line.LineOrder ASC SEPARATOR '||@') as businessCustomLines,business_card_line.Note,
		GROUP_CONCAT(DISTINCT (company_role.Name)  SEPARATOR '||@') as CompanyRoleName,
		business_card_favorite.ID as cardFavoriteID
		
		");
		$this->db->from(TABLE_BUSINESS_CARDS.' AS business_cards');
		$this->db->join(TABLE_BUSINESS_CARD_LINE.' AS business_card_line', 'business_card_line.BusinessCardID = business_cards.ID', 'left');
		$this->db->join(TABLE_COMPANY_ADDRESS.' AS business_card_address', 'business_card_address.ID = business_cards.CompanyLocationID', 'left');
		$this->db->join(TABLE_USER.' AS user', 'user.ID = business_cards.UserID', 'inner');
		$this->db->join(TABLE_COMPANY_KEY.' AS company_key', 'company_key.IssuedTo = business_cards.UserID', 'left');
		$this->db->join(TABLE_PROFILE.' AS profile', 'profile.UserId = user.ID', 'inner');
		$this->db->join(TABLE_BUSINESS_CARD_NETWORK." AS BusinessCardNetwork", "BusinessCardNetwork.BusinessCardID = business_cards.ID and BusinessCardNetwork.DeletedBy is NULL and BusinessCardNetwork.UserID = '".$this->session->userdata('user_id')."'", "left");
		$this->db->join(TABLE_BUSINESS_CARD_FAVORITE." AS business_card_favorite", "business_card_favorite.BusinessCardID = business_cards.ID and business_card_favorite.DeletedBy is NULL and business_card_favorite.UserID = '".$this->session->userdata('user_id')."'", "left");
		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = business_card_address.AddressID', 'left');
		
		$this->db->join(TABLE_BUSINESS_CARD_PHONE.' AS business_card_phone', 'business_card_phone.BusinessCardID = business_cards.ID and business_card_phone.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_PHONE_NUMBER.' AS  phonenumber', 'phonenumber.ID = business_card_phone.PhoneNumberID and phonenumber.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_BUSINESS_CARDS_ROLE.' as business_card_role', 'business_card_role.BusinessCardID = business_cards.ID and business_card_role.DeletedBy is NULL', 'left');
		$this->db->join(TABLE_COMPANY_ROLE.' as company_role', 'company_role.ID = business_card_role.PersonRoleID', 'left');		
		$whereSearch = "business_cards.DeletedBy is NULL and business_cards.UserID != '".$this->session->userdata('user_id')."'  and  user.DeletedBy IS NULL ";	
		if(isset($postData['name']) && $postData['name']!="") {
			$whereSearch.= " and business_cards.NickName like '%".cleanStr($postData['name'])."'";
		}
		if(isset($postData['first_name']) && $postData['first_name']!="") {
			$whereSearch.= " and profile.FirstName like '%".cleanStr($postData['first_name'])."'";
		}
		if(isset($postData['last_name']) && $postData['last_name']!="") {
			$whereSearch.= " and profile.LastName like '%".cleanStr($postData['last_name'])."'";
		}
		if(isset($postData['company_role']) && $postData['company_role']!="") {
			$whereSearch.= " and business_card_role.PersonRoleID = '".cleanStr($postData['company_role'])."'";
		}
		if(isset($postData['user_type']) && $postData['user_type']!="") {
			$whereSearch.= " and user.UserRoleID = '".cleanStr($postData['user_type'])."'";
		}
		if(isset($postData['search_date']) && $postData['search_date']!="") {
			$whereSearch.= " and DATE(business_cards.CreatedAt) like '%".date($this->config->item('sitedatedbrev'),strtotime($postData['search_date']))."'";
		}
		if(isset($postData['search_date']) && $postData['search_date']!="") {
			$whereSearch.= " and DATE(business_cards.CreatedAt) like '%".date($this->config->item('sitedatedbrev'),strtotime($postData['search_date']))."'";
		}
		$this->db->where($whereSearch);
		if( $order_by != NULL ){
			$this->db->order_by($order_by[0],$order_by[1]);
		}	
		$this->db->group_by('business_cards.ID');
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
	* Function Name - FavoriteCard()
	* Function Description  -   Get All Favorite Card
	*/
	public function FavoriteCard($postData = null){
		$this->db->select("profile.ID as ProfileID,profile.FirstName,profile.LastName,profile.CompanyName,phonenumber.Number,phonenumber.AreaCode,user.Username,address.AddressLine1,address.AddressLine2,address.AddressType,address.City,address.State,address.Zip,company_key.Status as KeyStatus,company_key.ID as CompanyKeyID,BusinessCardNetwork.ID as BusinessCardNetworkID,profile.UserId as BusinessCardUserID,BusinessCardNetwork.NetworkType as BusinessCardNetworkType,BusinessCardNetwork.isFavorite,GROUP_CONCAT(prc.Label ORDER BY prc.ID) SkillName,BusinessCardNetwork.NetworkType
		",false);
		$this->db->from(TABLE_PROFILE.' AS profile');		
		$this->db->join(TABLE_USER.' AS user', 'user.ID = profile.UserID', 'inner');
		$this->db->join(TABLE_COMPANY_KEY.' AS company_key', 'company_key.IssuedTo = profile.UserID', 'left');	
		$this->db->_protect_identifiers=false;
		$this->db->join(TABLE_PROFILE_CATEGORIES.'  prc', "FIND_IN_SET(prc.ID, profile.ProfileCategories) > 0", 'left',false);
		$this->db->_protect_identifiers=true;		
		$this->db->join(TABLE_BUSINESS_CARD_NETWORK." AS BusinessCardNetwork", "BusinessCardNetwork.ProfileID = profile.ID and BusinessCardNetwork.DeletedBy is NULL and BusinessCardNetwork.UserID = '".$this->session->userdata('user_id')."'", "left");
		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = profile.PrimaryAddress', 'left');		
		$this->db->join(TABLE_PHONE_NUMBER.' AS  phonenumber', 'phonenumber.ID = profile.PrimaryPhone and phonenumber.DeletedBy is NULL', 'left');
		
		$whereSearch = "user.DeletedBy is NULL AND BusinessCardNetwork.isFavorite = '1'  ";			
		$this->db->where($whereSearch);
		$this->db->group_by('profile.ID');
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	/**
	* Function Name - CompanyCards()
	* Function Description  -   Get All Company Cards
	*/	
	public function CompanyCards($postData = null){	
		$this->db->select("profile.ID as ProfileID,profile.FirstName,profile.LastName,profile.CompanyName,phonenumber.Number,phonenumber.AreaCode,user.Username,address.AddressLine1,address.AddressLine2,address.AddressType,address.City,address.State,address.Zip,company_key.Status as KeyStatus,company_key.ID as CompanyKeyID,BusinessCardNetwork.ID as BusinessCardNetworkID,profile.UserId as BusinessCardUserID,BusinessCardNetwork.NetworkType as BusinessCardNetworkType,BusinessCardNetwork.NetworkType,BusinessCardNetwork.isFavorite,GROUP_CONCAT(prc.Label ORDER BY prc.ID) SkillName",false);
		$this->db->from(TABLE_PROFILE.' AS profile');
		
		$this->db->join(TABLE_USER.' AS user', 'user.ID = profile.UserID', 'inner');
		$this->db->join(TABLE_COMPANY_KEY.' AS company_key', 'company_key.IssuedTo = profile.UserID', 'left');	
		$this->db->_protect_identifiers=false;
		$this->db->join(TABLE_PROFILE_CATEGORIES.'  prc', "FIND_IN_SET(prc.ID, profile.ProfileCategories) > 0", 'left',false);
		$this->db->_protect_identifiers=true;		
		$this->db->join(TABLE_BUSINESS_CARD_NETWORK." AS BusinessCardNetwork", "BusinessCardNetwork.ProfileID = profile.ID and BusinessCardNetwork.DeletedBy is NULL and BusinessCardNetwork.UserID = '".$this->session->userdata('user_id')."'", "left");
		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = profile.PrimaryAddress', 'left');		
		$this->db->join(TABLE_PHONE_NUMBER.' AS  phonenumber', 'phonenumber.ID = profile.PrimaryPhone and phonenumber.DeletedBy is NULL', 'left');
		
		$whereSearch = "user.DeletedBy is NULL AND BusinessCardNetwork.NetworkType = '0'  ";
		
		if(isset($postData['co_name']) && $postData['co_name']!="") {		
			$whereSearch.= " and profile.FirstName like '%".cleanStr($postData['co_name'])."'";
		}
		if(isset($postData['search_date']) && $postData['search_date']!="") {
			$whereSearch.= " and DATE(user.CreatedAt) like '%".date($this->config->item('sitedatedbrev'),strtotime($postData['search_date']))."'";
		}
		$this->db->where($whereSearch);
		$this->db->group_by('profile.ID');
		$query = $this->db->get();
		//echo $this->db->last_query();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}
	/**
	* Function Name - ExternalCards()
	* Function Description  -   Get All Business External Cards 
	*/	
	public function ExternalCards($postData = null){
		$this->db->select("profile.ID as ProfileID,profile.FirstName,profile.LastName,profile.CompanyName,phonenumber.Number,phonenumber.AreaCode,user.Username,address.AddressLine1,address.AddressLine2,address.AddressType,address.City,address.State,address.Zip,company_key.Status as KeyStatus,company_key.ID as CompanyKeyID,BusinessCardNetwork.ID as BusinessCardNetworkID,profile.UserId as BusinessCardUserID,BusinessCardNetwork.NetworkType as BusinessCardNetworkType,BusinessCardNetwork.isFavorite,GROUP_CONCAT(prc.Label ORDER BY prc.ID) SkillName,BusinessCardNetwork.NetworkType,",false);
		$this->db->from(TABLE_PROFILE.' AS profile');
		
		$this->db->join(TABLE_USER.' AS user', 'user.ID = profile.UserID', 'inner');
		$this->db->join(TABLE_COMPANY_KEY.' AS company_key', 'company_key.IssuedTo = profile.UserID', 'left');	
		$this->db->_protect_identifiers=false;
		$this->db->join(TABLE_PROFILE_CATEGORIES.'  prc', "FIND_IN_SET(prc.ID, profile.ProfileCategories) > 0", 'left',false);
		$this->db->_protect_identifiers=true;		
		$this->db->join(TABLE_BUSINESS_CARD_NETWORK." AS BusinessCardNetwork", "BusinessCardNetwork.ProfileID = profile.ID and BusinessCardNetwork.DeletedBy is NULL and BusinessCardNetwork.UserID = '".$this->session->userdata('user_id')."'", "left");
		$this->db->join(TABLE_ADDRESS.' AS address', 'address.ID = profile.PrimaryAddress', 'left');		
		$this->db->join(TABLE_PHONE_NUMBER.' AS  phonenumber', 'phonenumber.ID = profile.PrimaryPhone and phonenumber.DeletedBy is NULL', 'left');
		
		$whereSearch = "user.DeletedBy is NULL AND BusinessCardNetwork.NetworkType = '1'  ";
			
		if(isset($postData['ex_name']) && $postData['ex_name']!="") {
			$whereSearch.= " and profile.FirstName like '%".cleanStr($postData['ex_name'])."'";
		}
		$this->db->where($whereSearch);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ){
			return $query->result_array();
		}else{
			return false;
		}
	}

	
	/**
	* Function Name - checkFriend()
	* Function Description  -   Check Friend
	*/
	public function checkFriend($ToUserId = '0' ,$FromUserId = '0' ){
		$checkFriendSql = "SELECT * FROM ".TABLE_FRIENDS." WHERE (FromUserId='".$FromUserId."' OR ToUserId='".$FromUserId."') AND (FromUserId='".$ToUserId."' OR ToUserId='".$ToUserId."')";
		$checkFriend =  $this->db->query($checkFriendSql);
		return	$checkFriend->row();
	}
	/**
	* Function Name - checkFavorite()
	* Function Description  -   Check Business Card Favorite
	*/
	public function checkFavorite($UserId = '0' ,$ProfileID = '0' ){
		$checkFavoriteCardSql = "SELECT * FROM ".TABLE_BUSINESS_CARD_NETWORK." WHERE UserID = '".$UserId."' and ProfileID = '".$ProfileID."'";
		$checkFavoriteCard=  $this->db->query($checkFavoriteCardSql);
		return	$checkFavoriteCard->row();
	}

	public function checkFavorite_business($UserId = '0' ,$ProfileID = '0' ){
		$checkFavoriteCardSql = "SELECT * FROM ".DBNAMELEAD.".leads_network WHERE UserID = '".$UserId."' and LeadID = '".$ProfileID."'";
		$checkFavoriteCard=  $this->db->query($checkFavoriteCardSql);
		return	$checkFavoriteCard->row();
	}
	/**
	* Function Name - getCardRole()
	* Function Description  -   Get Business Card Role 
	*/
	public function getCardRole($id){
		$getcardSql = "SELECT ID as BusinessCardRoleTableID,PersonRoleID FROM ".TABLE_BUSINESS_CARDS_ROLE." WHERE BusinessCardID = '".$id."' and DeletedBy is Null";
		$getcard =  $this->db->query($getcardSql);
		return	$getcard->result_array();

	}
	public function getAvailableKeys($user_id){
		$getkeySql = "SELECT ID from ".TABLE_COMPANY_KEY." WHERE KeyOwner = ".$user_id." and IssuedTo IS NULL ";
	   $getKey=  $this->db->query($getkeySql);
	   return	$getKey->first_row('array');

   }
	
	
## End Extend    
}
?>