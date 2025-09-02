public function index(){
   $States = $this->UniversalModel->getRecords(TABLE_STATES,array());
   $this->data['States'] = $States;
   $this->proRating();
   $user_id = $this->session->userdata('user_id');
   if($user_id!="") {
    $userInfo = $this->UserModel->getUserInfoPayment($user_id);
    $this->data['userInfo'] = $userInfo;
   }
   
   
   ///profile process
   $UserId= $user_id = $this->session->userdata('user_id');
   if($UserId!=''){
   
   $UserDatacom = $this->UniversalModel->getRecord(TABLE_USER,array('ID' => $UserId));  
   $this->data['UserDatacom'] = $UserDatacom;
   //pr($this->data['UserDetail']);die;
   /* $personID = $this->data['UserDetail'][0]['PersonID'];
   $ProfileID = $this->data['UserDetail'][0]['ProfileID'];
   $this->data['personID'] = $personID;
   $this->data['ProfileID'] = $ProfileID;
   $this->data['UserPhoneData'] = $this->PeopleModel->getPeoplesPhoneData('',$personID);
   $PersonAddresses = $this->UserModel->getPersonAddress($personID);
   $this->data['PersonAddresses'] = $PersonAddresses; */
  
   $this->load->model('CompanyModel');
   $companyRecords = $this->CompanyModel->getCompanies('','',array('company.Name','asc')); 
   //pr($companyRecords);
   
   $subscription_planforcom= $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PLAN,array('ID'=> 4));
   $subscription_planforkey= $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PLAN,array('ID'=> 5));
   $this->data['subscription_planforcom'] = $subscription_planforcom;
   $this->data['subscription_planforkey'] = $subscription_planforkey;

--------------------
profile.php

/**
 * Function Name - upgrade()
 * Function Description  -   Upgrade Subscription
 */
 public function upgrade()
 {

  $UserId = $this->session->userdata('user_id');
  if($this->input->post('user_role_id')){
   $this->db->query("update ".TABLE_USER." set UserRoleID = '".$this->input->post('user_role_id')."' where ID='".$UserId."'");
   $this->session->set_flashdata("message", "User Role Changed successfully!");
   redirect("profile",'refresh');
  }
  $this->data['UserDetail'] = $this->UserModel->getUserDetail($UserId); 
  $user_role_privileges = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array()); 
  $this->data['user_role'] = $user_role_privileges;
  $this->load->view('profile/upgrade',$this->data);
 } 
 /**
 * Function Name - Cards carddelete()
 * Function Description - Delete Card details
 */
 public function carddelete($cardID = '') {
      if($cardID ) { 
   $UserId = $this->session->userdata('user_id');
   $phoneData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));
   $phoneData['DeletedBy']= $UserId;
            $CardData = $this->Card->getCardDetail('',$cardID);   
   $deletePhoneData = $this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$CardData['PhoneTableID']);  
   $deletePersonPhoneData = $this->UniversalModel->save(TABLE_BUSINESS_CARD_PHONE,$phoneData,"PhoneNumberID",$CardData['PhoneTableID']);
   $deleteAddress = $this->UniversalModel->save(TABLE_ADDRESS,$phoneData,"ID",$CardData['AddressTableID']);  
   $deleteAddressBusiness = $this->UniversalModel->save(TABLE_BUSINESS_CARD_ADDRESS,$phoneData,"AddressID",$CardData['AddressTableID']);
   $deleteAddressBusiness = $this->UniversalModel->save(TABLE_BUSINESS_CARDS,$phoneData,"ID",$cardID);
   $this->session->set_flashdata('message','Card deleted successfully');
   redirect('profile', 'refresh');
   }else {
    $this->session->set_flashdata('message','People not exist!');
    redirect('profile', 'refresh');
      }
  } 


/**
 * Function Name - view()
 * Function Description - Profile View
 */
 public function view($UserId  = ''){
 $this->load->model('SubscriptionModel','SubscriptionModel');
  $GetProfile = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$UserId)); 
  if($GetProfile->ID=="") {
    redirect("dashboard"); 
  }
  $profileCategoriesData = $this->UserModel->getProfileCategories(); 
  $profileCategories = array();
  foreach($profileCategoriesData as $cat){
   if($cat['Parent'] && array_key_exists($cat['Parent'], $profileCategories)){
    $profileCategories[$cat['Parent']]['ChildCategories'][] = $cat;
   }
   else{
    $profileCategories[$cat['ID']] = $cat;
   }
  }
  $cardRecord = $this->UserModel->ProfileBusinessCard($GetProfile->ID);  
  $this->data['cardRecord'] = $cardRecord;  
  $cardAddress = '';
  if($cardRecord['City']!=""){
   $cardAddress.=$cardRecord['City'].",";
  }
  if($cardRecord['State']!=""){
   $cardAddress.=$cardRecord['State'].",";
  }
  $cardAddress = rtrim($cardAddress,",");
  $this->data['cardAddress'] = $cardAddress;
  
  $this->data['profileCategories'] = $profileCategories;
  $this->data['UserDetail'] = $this->UserModel->getUserDetail($UserId);
  $this->data['loogedUserDetail'] = $this->UserModel->getUserDetail($this->session->userdata('user_id'));
  $PublicProfile = $this->data['loogedUserDetail'][0]['PublicProfile'];
  
  $this->UserModel->updaterecord(TABLE_PROFILE,array('PublicProfile'=>$PublicProfile+1),array('UserID'=>$this->session->userdata('user_id')));  
  $userSubscription = $this->SubscriptionModel->getLoggedUserSubscription($this->session->userdata('user_id'));
  
  if(isset($userSubscription['TransactionID']) &&  $userSubscription['TransactionID'] == 'FreeTrail' || $userSubscription['Successful'] == '0' || $this->session->userdata('UserRoleID') == USER_ROLE_FREE_USER ) {
  
    if($PublicProfile > FREE_TRIAL_PROFILE_VIEW_LIMIT){
     
     //redirect('profile/account_status');
    
    }
  
  
  }