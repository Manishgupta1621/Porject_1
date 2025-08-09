<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Profile extends MY_Controller {

			var $data = array();

			var $error = array();

			var $template = array();

			var $middle = '';

			var $left = '';

			var $right = '';



			public function __construct() {

				parent::__construct();

				parent::gettheme();

				parent::validateUserLogin();

				$this->load->model('UserModel','UserModel');

				$this->load->model('CardModel','Card');

				$this->load->model('PeopleModel','PeopleModel');

				$this->load->model('Companymodel','Companymodel');

				$this->load->model('SubscriptionModel','SubscriptionModel');

				$this->load->helper('general');

				//do_magic();

				if(check_privileges('profile-page')==false){				
					redirect("dashboard/nopermisson");
				}

				//if(!$this->session->userdata('CompanyID')) {
					$this->setmainSite('profile');
				//}

			}

	/**

	* Function Name - index()

	* Function Description  -   Profile Page

	*/

	public function index(){ 

		$UserId = $this->session->userdata('user_id');

		$GetProfile = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$UserId));	

		/* Code Added BY Impinge*/

		  if($this->input->get('profileId')){

			$UserId=$this->input->get('profileId');

		 }

		 	/* end Code Added BY Impinge*/

		//echo	"<pre>";print_r($GetProfile);die;		

		$this->data['UserDetail'] = $this->UserModel->getUserDetail($UserId);

		// echo"<pre>";print_r($this->data['UserDetail']);die;

			if($_POST) {

				$this->form_validation->set_rules("first_name", "First Name", "required|trim|max_length[100]");

				$this->form_validation->set_rules("last_name", "last Name", "required|trim|max_length[100]");	

				$this->form_validation->set_rules("user_email", "Email", "required|trim|max_length[100]|edit_unique[user.UserEmail.".$UserId."]");
	
				$this->form_validation->set_rules("gender", "Gender", "required|trim|max_length[100]");

				if($this->data['UserDetail'][0]['UserEmail']!=$this->input->post('user_email')) {	

					$this->form_validation->set_rules("confirm_email", "Confirm Email", "required|trim|max_length[100]||matches[user_email]");

				}


				if ($this->form_validation->run() == FALSE){ }

				else{

					$personID = $this->input->post('personID'); 

					$ProfileID = $this->input->post('ProfileID');

					$getProfileData = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$UserId));				

					if(isset($getProfileData->ID) &&  $getProfileData->ID!=""){

						$ProfileID = $getProfileData->ID;						

					}else {

						$profileData = array(						

						'UserID '=>$UserId

						);

						$ProfileID = $this->UniversalModel->save(TABLE_PROFILE,$profileData);

					}

					

					if($personID!="") {

						/*$PersonData = array(

										'FirstName'=>$this->input->post('first_name'),

										'LastName'=>$this->input->post('last_name'),

										'EmailAddress'=>$this->input->post('user_email'),

										);

						$this->UniversalModel->save(TABLE_PERSON,$PersonData,"ID",$personID);

						*/				

						}		

						if($ProfileID!="" && $ProfileID!=NULL){

						

						$CustomLine = 	json_encode($this->input->post('CustomLine'));

								$ProfileData = array(

										

										'Website'=>$this->input->post('website'),

										'Gender'=>$this->input->post('gender'),

										'CustomLine'=>$CustomLine,

										'BusinessName'=>$this->input->post('BusinessName'),

										'FirstName'=>$this->input->post('first_name'),

										'LastName'=>$this->input->post('last_name'),

										'Biography'=>$this->input->post('Biography'),

										);		

										$this->UniversalModel->save(TABLE_PROFILE,$ProfileData,"ID",$ProfileID);

										

										}	

									$UserData = array(

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);					

						$UserData['UserEmail'] = $this->input->post('user_email');

						$User =  $this->UniversalModel->save(TABLE_USER,$UserData,'ID',$UserId);																	

					$this->checkUserInfo();	

					$this->updatePhone($personID);

					$this->updateAddress($personID);

					$this->update_profile_resume($ProfileID);

					$this->session->set_flashdata("message", "Profile Updated successfully!");

					redirect('profile');

				}

			}

		

		$UserDatacom = $this->UniversalModel->getRecord(TABLE_USER,array('ID' => $UserId));		

		$this->data['UserDatacom'] = $UserDatacom;

		//pr($this->data['UserDetail']);die;

		$personID = $this->data['UserDetail'][0]['PersonID'];

		$ProfileID = $this->data['UserDetail'][0]['ProfileID'];

		$this->data['personID'] = $personID;

		$this->data['ProfileID'] = $ProfileID;

		$this->data['UserPhoneData'] = $this->PeopleModel->getPeoplesPhoneData('',$personID);

		$PersonAddresses = $this->UserModel->getPersonAddress($personID);

		$this->data['PersonAddresses'] = $PersonAddresses;

		

		$this->load->model('CompanyModel');

		$companyRecords = $this->CompanyModel->getCompanies('','',array('company.Name','desc')); 

		

		$this->data['CompanyRecords'] = $companyRecords;

		$this->data['companyLocation'] = $companyRecords;

		//pr($this->data['companyLocation']);die;

		//echo $this->db->last_query();

		//pr($this->data['PersonAddresses']);

		$cardRecord = $this->UserModel->ProfileBusinessCard($ProfileID);

		//pr($cardRecord);

		$this->data['primaryAddressPhone']=$GetProfile->PrimaryPhone;

		//$this->data['UserProfilePics'] = $this->UserModel->UserProfilePics($UserId);

		$this->data['UserProfilePics'] = $this->UserModel->UserDefaultProfilePic($GetProfile->ProfileImage);

		

		$this->data['cardRecord'] = $cardRecord;

		$States = $this->UniversalModel->getRecords(TABLE_STATES,array());	

		$PhoneTypes = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());	

		$AddressTypes = $this->UniversalModel->getRecords(TABLE_ADDRESS_TYPE,array());

		$this->data['States'] = $States;

		$this->data['PhoneTypes'] = $PhoneTypes;

		$this->data['AddressTypes'] = $AddressTypes;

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

		

		$cardAddress = '';

		if($cardRecord['AddressLine1']!=""){

			//$cardAddress.=$cardRecord['AddressLine1'].",";

		}

		if($cardRecord['AddressLine2']!=""){

			//$cardAddress.=$cardRecord['AddressLine2'].",";

		}if($cardRecord['City']!=""){

			$cardAddress.=$cardRecord['City'].",";

		}

		if($cardRecord['State']!=""){

			$cardAddress.=$cardRecord['State'].",";

		}

		if($cardRecord['Zip']!=""){

			//$cardAddress.=$cardRecord['Zip'];

		}

		$cardAddress = rtrim($cardAddress,",");

		$this->data['cardAddress'] = $cardAddress;

		

		$this->data['profileCategories'] = $profileCategories;

		//$this->data['profileCategories'] = $profileCategoriesData;

		//echo "<pre>";print_r($this->data);die;

		//pr($this->data['profileCategories']);die;

		$this->load->view('profile/index',$this->data);

	}

	/**

	* Function Name - checkUserInfo()

	* Function Description - Update User Phone 

	*/

	

	function update_user_phone($personID = ''){

			if($personID!="") {

				$this->updatePhone($personID);

			}

			

			redirect('profile/index?phonetab=yes');

	}

	/**

	* Function Name - update_user_address()

	* Function Description  -   Update User Address

	*/

	function update_user_address($personID = ''){

			if($personID!="") {

				$this->updateAddress($personID);

			}

			

			redirect('profile/index?addresstab=yes');

	}

	

	function checkUserInfo(){    

		 $UserId = $this->session->userdata('user_id');

		//pr($this->session->userdata);

		$result= $this->UserModel->checkCompanyUser($UserId);

		if($result=='0'){			

			if($this->session->userdata('UserRoleID') == USER_ROLE_FREE_USER) {

				$companyID = FREE_USER_COMPANY;				

			}elseif($this->session->userdata('UserRoleID') == USER_ROLE_PROFESSIONAL_USER || $this->session->userdata('UserRoleID') == USER_ROLE_BUSINESS_USER){	



					$companyInfo = array(

						'Name'=>$this->session->userdata('user_name') . ' {'.rand().'}',

						'CreatedBy'=>$UserId,

						'UpdatedBy'=>$UserId



						);				

					

					$PaymentSettingData['CommissionOnProfit']=   "0.00"; 

					$PaymentSettingData['ManagementFee']=   "0.00";

					$PaymentSettingData['OverheadCosts']=   "0.00";

					$PaymentSettingData['DrawOnClientPayments']=   "0.00";

					$PaymentSettingData['DrawOnContractAmount']=   "0.00";

					$PaymentSettingData['UpdatedBy']= $UserId; 

					$PaymentSettingData['CreatedBy']= $UserId;

				    $CompanyPaymentSettings  = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);		

					$companyInfo['PaymentSettingsID'] = $CompanyPaymentSettings;

					$companyID =  $this->UniversalModel->save(TABLE_COMPANY,$companyInfo);

					// Save Person Data

					$PersonData['FirstName'] =   $this->input->post('first_name');

					$PersonData['LastName'] =   $this->input->post('last_name');				

					$PersonData['EmailAddress'] =   $this->input->post('user_email');

					$PersonData['CompanyID']= $companyID; 

					$PersonData['UpdatedBy']= $UserId; 

					$PersonData['CreatedBy']= $UserId;					

					$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);

					// Save Company User					

					$companyUserData['UserID'] =   $UserId;					

					$companyUserData['CompanyID']= $companyID; 

					$companyUserData['PersonID']= $PersonID; 

					$companyUserData['UpdatedBy']= $UserId; 

					$companyUserData['CreatedBy']= $UserId;					

					$PersonID =  $this->UniversalModel->save(TABLE_COMPANY_USER,$companyUserData);				

				

				$personID = $PersonID;

			}



			

			

		}else{

			$companyUserInfo= $this->UserModel->checkCompanyUserInfo($UserId);

			if($companyUserInfo['PersonID']=='' || $companyUserInfo['PersonID']==NULL){

					/* Save Person Data

					$PersonData['FirstName'] =   $this->input->post('first_name');

					$PersonData['LastName'] =   $this->input->post('last_name');

					$PersonData['EmailAddress'] =   $this->input->post('user_email');

					$PersonData['CompanyID']= $companyUserInfo['CompanyID']; 

					$PersonData['UpdatedBy']= $UserId; 

					$PersonData['CreatedBy']= $UserId;					

					$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);					

					// Save Company User

					$companyUserData['PersonID']= $PersonID; 

					$companyUserData['UpdatedBy']= $UserId; 

					$companyUserData['CreatedBy']= $UserId;					

					$PersonID =  $this->UniversalModel->save(TABLE_COMPANY_USER,$companyUserData,'ID',$companyUserInfo['ID']);		

					*/

			}

		}		

	}



	/**

	* Function Name - set_feature_image()

	* Function Description  -   Set Feature Image

	*/	

	public function set_feature_image(){

		$ImgID = $_REQUEST['img_id'];

		$this->UserModel->updateSelectedImage($ImgID);

		$result = $this->UserModel->getFeatureImage($ImgID);

		$html = "<img src='".base_url()."assets/UserProfiles/".$result[0]->Filepath."' class='imgmax95 zborder'>";

		echo $html;

	}

	/**

	* Function Name - reset_password()

	* Function Description  -   Reset password

	*/	

	public function reset_password(){

		$UserId = $this->session->userdata('user_id');	

		$this->data['UserDetail'] = $this->UserModel->getUserDetail($UserId);

			$this->form_validation->set_rules('old_password', 'old password', 'required|trim');

			$this->form_validation->set_rules('new_password', 'new password','required|trim|min_length[5]|matches[confirm_password]');

			$this->form_validation->set_rules('confirm_password', 'password confirmation', 'required|trim');

			if ($this->form_validation->run() == FALSE){

		        $errors = validation_errors();

				echo json_encode($errors);

			}else{ 

				$userDetails =  $this->UniversalModel->getRecord(TABLE_USER,array('ID'=>$UserId,'Password'=>md5($this->input->post('old_password'))));	

				if(!empty($userDetails)){			



					$userInfo = array(	

						'Password'=>md5($this->input->post('new_password')),

						'UpdatedBy'=>$UserId

						);

					$userUpdate =  $this->UniversalModel->save(TABLE_USER,$userInfo,'ID',$UserId);

					echo json_encode(array('success' => 'Password Updated successfully'));	

				}else{

					echo json_encode(array('error' => 'Old Password does not matches'));

				}

			}

	}	

	/**

	* Function Name - update_profile_image()

	* Function Description  -   Update Profile Image

	*/	



	public function  update_profile_image(){

		$UserId = $this->session->userdata('user_id');

		$GetProfile = $this->UniversalModel->getRecord(TABLE_PROFILE,array('UserID'=>$UserId));	

		if($_POST){

			if($_FILES['user_profile']['name'] !=''){

				$imgName = str_replace(' ', '-', $_FILES['user_profile']['name']);

				$imgName = "Jobcapper-".$imgName;

				$config['upload_path'] = './assets/UserProfiles/';

				$config['allowed_types'] = 'gif|jpg|png|jpeg';

				$config['create_thumb'] = TRUE;

				$config['maintain_ratio'] = TRUE;

				$config['width'] = 90;

				$config['height'] = 90;

				$config['file_name']  = $imgName;

				$this->load->library('upload', $config);

				$this->upload->initialize($config);		  

				$result = $this->upload->do_upload('user_profile');				

				$this->load->library('image_lib');

				$file_path = $config['upload_path'].$imgName;

				$img_cfg['image_library'] = 'gd2';

				$img_cfg['source_image'] = $file_path;

				$img_cfg['maintain_ratio'] = TRUE;

				//$img_cfg['create_thumb'] = TRUE;

				$img_cfg['new_image'] = $config['upload_path'].'thumbs/'.$imgName;

				$img_cfg['width'] = 80;

				$img_cfg['quality'] = 100;

				$img_cfg['height'] = 80;

				$this->image_lib->initialize($img_cfg);

				$this->image_lib->resize();				

				$userInfo = array(	

							'Name'=>$imgName,

							'Filepath'=>$imgName,	

							'CreatedBy'=>$UserId,

							'UpdatedBy'=>$UserId,

							'UserID'=>$UserId

							);

				$userImageID =  $this->UniversalModel->save(TABLE_USER_IMAGE,$userInfo);

				$UpdateDefaultProfile = array(

							'ProfileImage'=>$userImageID				

							);

				if(isset($GetProfile->UserID) && $GetProfile->UserID!="") {

					$this->UniversalModel->save(TABLE_PROFILE,$UpdateDefaultProfile,'UserID',$UserId);

				}else {

					$InsertDefaultProfile = array(

							'ProfileImage'=>$userImageID,

							'UserID'=>$UserId

							);

					 $this->UniversalModel->save(TABLE_PROFILE,$InsertDefaultProfile);

				}

				//echo $this->db->last_query();die;

			}

			redirect('profile','refresh');

		}

	}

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

	* Function Name - updatePhone()

	* Function Description - Update Person Phone

	*/

	function updatePhone($personID){

		$UserId = $this->session->userdata('user_id');

			 // Update data in phone number table 

			   $getPeoplePhoneDetail = $this->PeopleModel->getPeoplesPhoneData('',$personID);

			   $phone_ids = array();

			   if(!empty($getPeoplePhoneDetail)){

				   foreach($getPeoplePhoneDetail as $phoneid){

					$phone_ids[]= $phoneid['PhoneID'];

				   }

			   }

			    if($this->input->post('phoneid')){

					$phoneid = $this->input->post('phoneid');

				}else{

					$phoneid =array();

				}

			    $phonenumber = $this->input->post('phonenumber');

				$phonenumber_new = $this->input->post('phonenumber_new');

				$phonetype = $this->input->post('phonetype');

				$phonetype_new = $this->input->post('phonetype_new');

				$areacode = $this->input->post('areacode');

				$areacode_new = $this->input->post('areacode_new');

				$phone_id_size = sizeof($phone_ids);

				$phoneid_size = sizeof($phoneid);

				$phone_diff = array();

				if($phone_id_size > $phoneid_size){

				$phone_diff = array_diff($phone_ids,$phoneid);

				}else{

				$phone_diff = array_diff($phoneid,$phone_ids);

				}

				// Update data in phone number table

				if(!empty($phoneid)){

					foreach($phoneid as $key => $phone_val){

						if(in_array($phone_val,$phone_ids)){

							$this->data['PhoneNumbers'] = array(	

										'CountryCode'=>getCountryCode(), 

										'AreaCode '=>$areacode[$key],

										'Number'=>$phonenumber[$key],

										'PhoneType'=>$phonetype[$key],

										'CreatedBy'=>$UserId,

										'UpdatedBy'=>$UserId

										);

							$phoneNumberID =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data['PhoneNumbers'],'ID',$phone_val);

						}

					}

				}



				// Delete data in phone number and personphone table



				if(!empty($phone_diff)){

					$phoneData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

					$phoneData['DeletedBy']= $UserId;

						foreach($phone_diff as $ph_diff){

							$this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$ph_diff);

							$this->UniversalModel->save(TABLE_PERSON_PHONE,$phoneData,"PhoneID",$ph_diff);

						}

				}

				// Update data in phonenumber table

				if(!empty($phonenumber_new)){

					foreach($phonenumber_new as $key => $phone_new){

						$this->data['PhoneNumbers'] = array(	

									'CountryCode'=>getCountryCode(), 

									'AreaCode '=>$areacode_new[$key],

									'Number'=>$phone_new,

									'PhoneType'=>$phonetype_new[$key],

									'CreatedBy'=>$UserId,

									'UpdatedBy'=>$UserId

									);

						$ph_number =  $this->UniversalModel->save(TABLE_PHONE_NUMBER,$this->data['PhoneNumbers']);

						// Update data in person phone table

						$this->data = array(	

								'PersonID'=>$personID, 

								'PhoneID '=>$ph_number,

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId

								);

						$personphone =  $this->UniversalModel->save(TABLE_PERSON_PHONE,$this->data);

					}

				}

			  // Update data in People table

	}



	/**

	* Function Name - updateAddress()

	* Function Description - Update Person Address

	*/



	function updateAddress($PersonID = ''){

	//pr($_POST);die;

		$UserId = $this->session->userdata('user_id');

		$getPersonAddressDetail = $this->UserModel->getPersonAddress($PersonID);

							$address_ids = array();

							if(!empty($getPersonAddressDetail)){

								foreach($getPersonAddressDetail as $addressid){

									$address_ids[]= $addressid['AddressID'];

								}

							}

							if($this->input->post('address_id')){

							$address_id = $this->input->post('address_id');

							}else{

							$address_id =array();

							}

							$addressline1 = $this->input->post('addressline1');

							$addressline1_new = $this->input->post('addressline1_new');

							$cities = $this->input->post('cities');

							$cities_new = $this->input->post('cities_new');

							$states = $this->input->post('states');

							$states_new = $this->input->post('states_new');

							$zipcode = $this->input->post('zipcode');

							$zipcode_new = $this->input->post('zipcode_new');

							$addresstype = $this->input->post('addresstype');

							$addresstype_new = $this->input->post('addresstype_new');

							$address_ids_size = sizeof($address_ids);

							$addressid_size = sizeof($address_id);

							$address_diff = array();

							if($address_ids_size > $addressid_size){

								$address_diff = array_diff($address_ids,$address_id);

							}else{

								$address_diff = array_diff($address_id,$address_ids);

							} 

					      // Update data in address table

							if(!empty($address_id)){

								foreach($address_id as $key => $address_val){

									if(in_array($address_val,$address_ids)){

										$this->data['addressData'] = array(	

												'AddressLine1'=>$addressline1[$key], 

												'City '=>$cities[$key],

												'State '=>$states[$key],

												'AddressType '=>$addresstype[$key],

												'Zip '=>$zipcode[$key],

												'CreatedBy'=>$UserId,

												'UpdatedBy'=>$UserId

												);

										$address =  $this->UniversalModel->save(TABLE_ADDRESS,$this->data['addressData'],'ID',$address_val);

									}

								}

							}						



							// Delete data in address and companyaddress table

							if(!empty($address_diff)){

								$addressData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

								$addressData['DeletedBy']= $UserId;

									foreach($address_diff as $add_diff){

										$this->UniversalModel->save(TABLE_ADDRESS,$addressData,"ID",$add_diff);

										$this->UniversalModel->save(TABLE_PERSON_ADDRESS,$addressData,"AddressID",$add_diff);

									}

							}

							// Update data in address table

							if(!empty($addressline1_new)){

								foreach($addressline1_new as $key => $address_new){

									$addresDataUser = array(	

												'AddressLine1'=>$address_new, 

												'City '=>$cities_new[$key],

												'State '=>$states_new[$key],

												'AddressType '=>$addresstype_new[$key],

												'Zip '=>$zipcode_new[$key],

												'CreatedBy'=>$UserId,

												'UpdatedBy'=>$UserId

												);

									$address =  $this->UniversalModel->save(TABLE_ADDRESS,$addresDataUser);

							// Update data in PersonAddress table

									$PersonAddressdata = array(	

												'PersonID'=>$PersonID, 

												'AddressID '=>$address,

												'CreatedBy'=>$UserId,

												'UpdatedBy'=>$UserId

												);

									$comp_add =  $this->UniversalModel->save(TABLE_PERSON_ADDRESS,$PersonAddressdata);

								}

							}

	}

	

	

	/**

	* Function Name - update_profile_resume()

	* Function Description - Update Profile Resume

	*/

	

	public function  update_profile_resume($profile_id){

		$UserId = $this->session->userdata('user_id');	

		if($_FILES['user_resume']['name'] !=''){

				$imgName = str_replace(' ', '-', $_FILES['user_resume']['name']);

				$imgName = $imgName;

				$config['upload_path'] = './assets/UserProfiles/';

				$config['allowed_types'] = '*';

				//$config['width'] = 90;

				//$config['height'] = 90;

				$config['file_name']  = $imgName;

				$this->load->library('upload', $config);

				$this->upload->initialize($config);		  

				$result = $this->upload->do_upload('user_resume');	

				$profileInfo = array(	

							'Resume'=>$imgName

							);

				$userImageID =  $this->UniversalModel->save(TABLE_PROFILE,$profileInfo,'ID',$profile_id);

			}

	}

	/**

	* Function Name - save_profile_categories()

	* Function Description - Update Profile Categores

	*/

	

	public function  save_profile_categories($profile_id=''){

			$profileCatIds = '0,';

			$profile_id = $this->input->post('UserProfileID');

		    $profileCategories = $this->input->post('profileCategories');

			$ParentCatProfile = $this->input->post('ParentCatProfile');

			if(isset($ParentCatProfile) && is_array($ParentCatProfile) && count($ParentCatProfile)>0){

				foreach($ParentCatProfile as $key=>$val){					

					if($val == 'yes'){						

						 $profileCatIds.= $key.',';

					}					

				}

			}	

			/*$profileCategoriesRadioMV = $this->input->post('profileCategories_9');

			$profileCategoriesRadioSP = $this->input->post('profileCategories_25');

			$profileCategoriesRadioIns = $this->input->post('profileCategories_57');

			$profileCategoriesRadioCon = $this->input->post('profileCategories_45');

		 //pr($profileCategories);

		 $profileCatIds = '0,';

		 

		 if($profileCategoriesRadioMV!=""){

			$profileCatIds.= $profileCategoriesRadioMV.',';

		 }

		 if($profileCategoriesRadioSP!=""){

			$profileCatIds.= $profileCategoriesRadioSP.',';

		 }

		 if($profileCategoriesRadioCon!=""){

			$profileCatIds.= $profileCategoriesRadioCon.',';

		 }

		 if($profileCategoriesRadioIns!=""){

			$profileCatIds.= $profileCategoriesRadioIns.',';

		 }*/

		 if(isset($profileCategories) && is_array($profileCategories) && count($profileCategories)>0){

				foreach($profileCategories as $key=>$val){					

					if($val == 'on'){						

						 $profileCatIds.= $key.',';

					}					

				}

					$profileCatIds = rtrim($profileCatIds,",");

				

					if($profile_id!=""){					

						$profileInfo = array(	

							'ProfileCategories'=>$profileCatIds,

							'IsName'=>$this->input->post('IsName'),

							);

							if($this->input->post('business_card_first_name')){

								$profileInfo['FirstName'] = $this->input->post('business_card_first_name');

							}

							if($this->input->post('business_card_last_name')){

								$profileInfo['LastName'] = $this->input->post('business_card_last_name');

							}

							if($this->input->post('business_card_business_name')){

								$profileInfo['BusinessName'] = $this->input->post('business_card_business_name');

							}

							if($this->input->post('Software_Exp')){

								if($this->input->post('Software_Exp')=='1'){

										$profileInfo['Software_Exp'] = 'Xactimate Experience';

								}

								if($this->input->post('Software_Exp')=='2'){

									$profileInfo['Software_Exp'] = $this->input->post('custom_Software_Exp_line');

								}

								

								

								

								

							}

							if($this->input->post('business_card_custom_line')) {

									$profileInfo['CustomLine'] = json_encode($this->input->post('business_card_custom_line'));

								}

								

				}

		 }else{

			$profileCatIds = rtrim($profileCatIds,",");

				

					if($profile_id!=""){					

						$profileInfo = array(	

							'ProfileCategories'=>$profileCatIds,

							'IsName'=>$this->input->post('IsName'),

							);

							if($this->input->post('business_card_first_name')){

								$profileInfo['FirstName'] = $this->input->post('business_card_first_name');

							}

							if($this->input->post('business_card_last_name')){

								$profileInfo['LastName'] = $this->input->post('business_card_last_name');

							}

							if($this->input->post('business_card_business_name')){

								$profileInfo['BusinessName'] = $this->input->post('business_card_business_name');

							}

							if($this->input->post('Software_Exp')){

								if($this->input->post('Software_Exp')=='1'){

										$profileInfo['Software_Exp'] = 'Xactimate Experience';

								}

								if($this->input->post('Software_Exp')=='2'){

									$profileInfo['Software_Exp'] = $this->input->post('custom_Software_Exp_line');

								}

								

								

								

								

							}

							if($this->input->post('business_card_custom_line')) {

									$profileInfo['CustomLine'] = json_encode($this->input->post('business_card_custom_line'));

								}

								

				}

		 }

		$this->UniversalModel->save(TABLE_PROFILE,$profileInfo,'ID',$profile_id);

		echo $this->db->last_query();die;

	}



	/**

	* Function Name - update_social_links()

	* Function Description  -   Update Profile Social

	*/

	public function update_social_links($ProfileID){ 		

		$UserId = $this->session->userdata('user_id');

			if($_POST) {				

				if($ProfileID!="" && $ProfileID!=NULL){

					$ProfileData = array(

										'LinkedIn'=>$this->input->post('LinkedIn'),

										'Twitter'=>$this->input->post('Twitter'),

										'GooglePlus'=>$this->input->post('GooglePlus'),

										'Facebook'=>$this->input->post('Facebook')

										);		

					$this->UniversalModel->save(TABLE_PROFILE,$ProfileData,"ID",$ProfileID);

				$data['profileInfo'] = $this->UserModel->getProfileInfoByProfileID($ProfileID);

					 $this->load->viewblank('profile/social-links',$data);

				}

			}		

	}

	/**

	* Function Name - change_company_settings()

	* Function Description  -  Change Company Settings

	*/

	public function change_company_settings(){ 

		$this->load->Model('CompanyModel');

		$this->load->Model('DashboardModel');

		$company_id = $this->input->post('company_id');

		

		$UserRoleID = $this->session->userdata('UserRoleID');

		$UserId = $this->session->userdata('user_id');

		$this->session->set_userdata('CompanyID',$company_id);

		$States = $this->UniversalModel->getRecords(TABLE_STATES,array());	

		$PhoneTypes = $this->UniversalModel->getRecords(TABLE_PHONE_TYPE,array());	

		$AddressTypes = $this->UniversalModel->getRecords(TABLE_ADDRESS_TYPE,array());

		$CompanyData = $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID' => $company_id));		

		$UserData = $this->UniversalModel->getRecord(TABLE_USER,array('ID' => $UserId));		

		$data['CompanyData'] = $CompanyData;

		$data['UserData'] = $UserData;

		if($CompanyData && $CompanyData!="") {

			$PhoneNumber = $this->CompanyModel->getCompanyPhoneNumber($CompanyData->ID);	

			$CompanyAddresses = $this->CompanyModel->getCompanyAddress($CompanyData->ID);

			$CompanyPreset = $this->CompanyModel->getCompanyPreset($CompanyData->ID);

			$data['CompanyPhoneNumbers'] = $PhoneNumber;

			$data['CompanyAddresses'] = $CompanyAddresses;

			$data['CompanyPreset'] = $CompanyPreset;

		}

		$PaymentSettingsID = $CompanyData->PaymentSettingsID;

		$PaymentSettingData = $this->UniversalModel->getRecord(TABLE_PAYMENT_SETTINGS,array('ID' => $PaymentSettingsID));

		

		$Privileges = $this->CompanyModel->getPrivileges($UserRoleID);

		//$companyRecords = $this->CompanyModel->getCompanies('','',array('company.Name','asc')); 

		$companyRecords = $this->DashboardModel->getCompanyListByUserID($UserId); 

		//pr($companyRecords);

		$data['companyLocation'] = $companyRecords;

		$data['States'] = $States;

		$data['PhoneTypes'] = $PhoneTypes;

		$data['AddressTypes'] = $AddressTypes;

		$data['PaymentSettingData'] =  $PaymentSettingData;

		$data['Privileges'] =  $Privileges;

		

		$this->load->viewblank('profile/change-company-settings',$data);

	}

	

	/**

	* Function Name - add_companyphone()

	* Function Description - Add Company Phone Number

	*/

	

	public function add_companyphone(){

		$this->load->Model('CompanyModel');		

		$UserId = $this->session->userdata('user_id');

		if($_REQUEST['FORMDATA']['phone_number']!="" && $_REQUEST['FORMDATA']['phone_type'] !="" ) {



				if($_REQUEST['FORMDATA']['phoneID']!="") {

						$phoneId = 	$_REQUEST['FORMDATA']['phoneID'];

						$phoneData['Number']= $_REQUEST['FORMDATA']['phone_number'];

						$phoneData['AreaCode']= $_REQUEST['FORMDATA']['area_code'];

						$phoneData['PhoneType']= $_REQUEST['FORMDATA']['phone_type']; 

						$phoneData['UpdatedBy']= $UserId; 

						## Save page data   

						

						$this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$phoneId);

						

						$GetPhoneData = $this->CompanyModel->getPhoneNumber($phoneId);	

						echo json_encode($GetPhoneData);



					}else {

					

						$result = array("error" => "0");

						$phoneData['Number']= $_REQUEST['FORMDATA']['phone_number'];

						$phoneData['AreaCode']= $_REQUEST['FORMDATA']['area_code'];

						$phoneData['PhoneType']= $_REQUEST['FORMDATA']['phone_type']; 

						$phoneData['CreatedBy']= $UserId; 	

						$phoneData['UpdatedBy']= $UserId; 						

						$PhoneId = $this->UniversalModel->save(TABLE_PHONE_NUMBER, $phoneData);

						

						$phoneDataCompany['CompanyID']= $_REQUEST['FORMDATA']['company_id'];

						$phoneDataCompany['PhoneNumberID']= $PhoneId; 

						$phoneDataCompany['CreatedBy']= $UserId; 	

						$phoneDataCompany['UpdatedBy']= $UserId; 

						$this->UniversalModel->save(TABLE_COMPANY_PHONE_NUMBER, $phoneDataCompany);

						$GetPhoneData = $this->CompanyModel->getPhoneNumber($PhoneId);

						echo json_encode($GetPhoneData);

						

				}

		}else {

				echo 'error';



		}

	

	}

	

	/**

	* Function Name - phonedelete()

	* Function Description - Delete Company Phone Number

	*/

	public function company_phone_delete() {

		if($_REQUEST['phoneid'] ) {

			$UserId = $this->session->userdata('user_id');

			$phoneData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

			$phoneData['DeletedBy']= $UserId;

			## Save page data

			$this->UniversalModel->save(TABLE_COMPANY_PHONE_NUMBER,$phoneData,"PhoneNumberID",$_REQUEST['phoneid']);

			$this->UniversalModel->save(TABLE_PHONE_NUMBER,$phoneData,"ID",$_REQUEST['phoneid']);

			//echo $this->db->last_query();

			echo 'company_phone_'.$_REQUEST['phoneid'];

		}else {

			echo 'error';

		}

	}

		/**

	* Function Name - company_preset_delete()

	* Function Description - Company Preset Delete

	*/

	public function company_preset_delete() {

		if($_REQUEST['PresetID'] ) {

			$UserId = $this->session->userdata('user_id');

			$deleteableData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

			$deleteableData['DeletedBy']= $UserId;

			## Save page data

			$this->UniversalModel->save(TABLE_COMPANY_PRESET,$deleteableData,"ID",$_REQUEST['PresetID']);

			

			//echo $this->db->last_query();

			echo 'preset_'.$_REQUEST['PresetID'];

		}else {

			echo 'error';

		}

	}

	/**

	* Function Name - company_address()

	* Function Description - Add or Update Company Address

	*/

	public function company_address(){

	$this->load->Model('CompanyModel');		

		$UserId = $this->session->userdata('user_id');

		if($_REQUEST['FORMDATA']['address1']!="" && $_REQUEST['FORMDATA']['address1'] !="" ) {

				if($_REQUEST['FORMDATA']['addressID']!="") {

					$AddressId = 	$_REQUEST['FORMDATA']['addressID'];

					$AddressData['AddressLine1']= $_REQUEST['FORMDATA']['address1'];

					$AddressData['City']= $_REQUEST['FORMDATA']['city']; 

					$AddressData['State']= $_REQUEST['FORMDATA']['state'];

					$AddressData['AddressType']= $_REQUEST['FORMDATA']['address_type']; 

					$AddressData['Zip']=    $_REQUEST['FORMDATA']['zip'];	

					$AddressData['UpdatedBy']= $UserId;

					## Save page data   

					$this->UniversalModel->save(TABLE_ADDRESS,$AddressData,"ID",$AddressId);

					$GetAddressData = $this->CompanyModel->getAddress($AddressId);	

					echo json_encode($GetAddressData);

				}else {

					$result = array("error" => "0");

					$AddressData['AddressLine1']= $_REQUEST['FORMDATA']['address1'];

					$AddressData['City']= $_REQUEST['FORMDATA']['city']; 

					$AddressData['State']= $_REQUEST['FORMDATA']['state'];

					$AddressData['AddressType']= $_REQUEST['FORMDATA']['address_type']; 

					$AddressData['Zip']= $_REQUEST['FORMDATA']['zip'];					

					$AddressData['CreatedBy']= $UserId; 	

					$AddressData['UpdatedBy']= $UserId; 	

					$AddressId = $this->UniversalModel->save(TABLE_ADDRESS, $AddressData);

					$AddressDataCompany['CompanyID']= $_REQUEST['FORMDATA']['company_id'];

					$AddressDataCompany['AddressID']= $AddressId; 

					$AddressDataCompany['CreatedBy']= $UserId; 	

					$AddressDataCompany['UpdatedBy']= $UserId; 

					$this->UniversalModel->save(TABLE_COMPANY_ADDRESS, $AddressDataCompany);

					$GetAddressData = $this->CompanyModel->getAddress($AddressId);

					echo json_encode($GetAddressData);

					

				}

		}else {

				echo 'error';

		}

	

	}

	/**

	* Function Name - company_preset()

	* Function Description - Add Or Update Company Preset

	*/

	public function company_preset(){

	$this->load->Model('CompanyModel');		

		$UserId = $this->session->userdata('user_id');

		if($_REQUEST['FORMDATA']['preset_name']!="" && $_REQUEST['FORMDATA']['preset_name'] !="" ) {

				if($_REQUEST['FORMDATA']['presetID']!="") {

					$presetID = 	$_REQUEST['FORMDATA']['presetID'];

					$PresetData['Preset']= $_REQUEST['FORMDATA']['preset_name'];

					$PresetData['UpdatedBy']= $UserId; 

					## Save page data   

					$this->UniversalModel->save(TABLE_COMPANY_PRESET,$PresetData,"ID",$presetID);

					

					$GetPresetData = $this->CompanyModel->getCompanyPresetByID($presetID);	

					echo json_encode($GetPresetData);

				}else {

					$result = array("error" => "0");

					$PresetData['Preset']= $_REQUEST['FORMDATA']['preset_name'];

					$PresetData['CompanyID']= $_REQUEST['FORMDATA']['company_id'];				

					$PresetData['CreatedBy']= $UserId; 	

					$PresetData['UpdatedBy']= $UserId; 

					$presetID = $this->UniversalModel->save(TABLE_COMPANY_PRESET, $PresetData);

					

					$GetPresetData = $this->CompanyModel->getCompanyPresetByID($presetID);	

					echo json_encode($GetPresetData);

					

				}

		}else {

				echo 'error';

		}

	

	}

	/**

	* Function Name - company_address_delete()

	* Function Description - company_address_delete

	*/

	public function company_address_delete(){

		if($_REQUEST['AddressId'] ) { 

			date_default_timezone_set("UTC"); 

			$UserId = $this->session->userdata('user_id');

			$AddressData['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

			$AddressData['DeletedBy']= $UserId;

			## Save page data   

			$this->UniversalModel->save(TABLE_COMPANY_ADDRESS,$AddressData,"AddressID",$_REQUEST['AddressId']);

			$this->UniversalModel->save(TABLE_ADDRESS,$AddressData,"ID",$_REQUEST['AddressId']);

			echo 'company_address_'.$_REQUEST['AddressId'];

		}else {

			echo 'error';

		}

	

	}

	/**

	* Function Name - save_company_settings()

	* Function Description - save company settings

	*/

	

	public function save_company_settings(){

			$company_id = $this->input->post('company_id');

			//pr($_POST);die;

			if($company_id!="") {

				$UserId = $this->session->userdata('user_id');

				$this->load->Model('CompanyModel');		

				$PaymentSettingId = $this->input->post('PaymentSettingId');

				$PaymentSettingData['CommissionOnProfit']=   str_replace("%",'',trim($this->input->post('CommissionOnProfit'))); 

				$PaymentSettingData['CommissionOnGross']=  str_replace("%",'',trim($this->input->post('CommissionOnGross')));

				if($PaymentSettingData['CommissionOnGross']==''){

				unset($PaymentSettingData['CommissionOnGross']);

				}

				$PaymentSettingData['ManagementFee'] = '0.00';

				//$PaymentSettingData['ManagementFee']=  str_replace("%",'',trim($this->input->post('ManagementFee')));

				$PaymentSettingData['OverheadCosts']=  str_replace("%",'',trim($this->input->post('OverheadCosts')));

				$PaymentSettingData['DrawOnClientPayments']=  str_replace("%",'',trim($this->input->post('DrawOnClientPayments'))); 

				$PaymentSettingData['DrawOnContractAmount']=  str_replace("%",'',trim($this->input->post('DrawOnContractAmount')));

				$PaymentSettingData['FlatCommOnProfit']=  str_replace("$",'',trim($this->input->post('FlatCommOnProfit'))); 

				if($PaymentSettingData['FlatCommOnProfit']==''){

				unset($PaymentSettingData['FlatCommOnProfit']);

				}

				

				$PaymentSettingData['FlatCommOnGross']=  str_replace("$",'',trim($this->input->post('FlatCommOnGross'))); 

				//$PaymentSettingData['FlatManagementFee']=  str_replace("$",'',trim($this->input->post('FlatManagementFee'))); 

				$PaymentSettingData['FlatOverheadCosts']=  str_replace("$",'',trim($this->input->post('FlatOverheadCosts'))); 

				$PaymentSettingData['FlatDrawOnClientPayments']=  str_replace("$",'',trim($this->input->post('FlatDrawOnClientPayments'))); 

				$PaymentSettingData['FlatDrawOnContractAmount']=  str_replace("$",'',trim($this->input->post('FlatDrawOnContractAmount'))); 

				

				

				$PaymentSettingData=array_map('trim',$PaymentSettingData);

				

				$PaymentSettingData['UpdatedBy']= $UserId; 

				if($PaymentSettingId!="" && $PaymentSettingId!=null){

					$this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData,"ID",$PaymentSettingId);

				}else {

					$PaymentSettingId = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);

				}	

				// end Update Accounting 

				$CompanyUpdate['Name']= $this->input->post('company_name'); 

				$CompanyUpdate['PaymentSettingsID']= $PaymentSettingId; 

				$CompanyUpdate['StartingJobNumber']= $this->input->post('job_starting_number'); 

				$CompanyUpdate['UpdatedBy']= $UserId; 	

				if($company_id == ''){

					$CompanyUpdate['CreatedBy']= $UserId; 						//$company_id = $this->UniversalModel->save(TABLE_COMPANY,$CompanyUpdate);	

				}else {	

					$this->UniversalModel->save(TABLE_COMPANY,$CompanyUpdate,"ID",$company_id);	

				}

				echo 'success';

			} else {

			

				echo 'error';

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

	

		

		

		

		$personID = $this->data['UserDetail'][0]['PersonID'];

		$ProfileID = $this->data['UserDetail'][0]['ProfileID'];

		$this->data['UserPhoneData'] = $this->PeopleModel->getPeoplesPhoneData('',$personID);

		$PersonAddresses = $this->UserModel->ProfileBusinessCard($UserId);

		$this->data['PersonAddresses'] = $PersonAddresses;

		$this->data['UserProfilePics'] = $this->UserModel->UserDefaultProfilePic($GetProfile->ProfileImage);

		$this->load->view('profile/profileview',$this->data);

	}

	

	/**

	* Function Name - lead()

	* Function Description - lead View

	*/

	public function lead($UserId  = ''){

		

	$this->load->model('SubscriptionModel','SubscriptionModel');

		$GetProfile = $this->UniversalModel->getRecord(DBNAMELEAD.".leads" ,array('ID'=>$UserId));	

		//pr($GetProfile);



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

	

		$personID = $this->data['UserDetail'][0]['PersonID'];

		$ProfileID = $this->data['UserDetail'][0]['ProfileID'];

		$this->data['UserPhoneData'] = $this->PeopleModel->getPeoplesPhoneData('',$personID);

		$PersonAddresses = $this->UserModel->ProfileBusinessCard($UserId);

		$this->data['PersonAddresses'] = $PersonAddresses;

		$this->data['UserProfilePics'] = $this->UserModel->UserDefaultProfilePic($GetProfile->ProfileImage);

		$this->load->view('profile/leadview',$this->data);

	}

	

	

	

	

	

	/**

	* Function Name - company_add()

	* Function Description - Company Add

	*/

	public function company_add(){

			/* if(check_privileges('add-company')==false) {

				redirect("dashboard/nopermisson");

			} */

				$locationName = $this->input->post('locationName');

				$locationPreset   = $this->input->post('locationPreset');

				$UserId = $this->session->userdata('user_id');

				$this->form_validation->set_rules("locationName", "Location Name", "trim|required|is_unique[company.Name]|max_length[100]");				

				

				$this->form_validation->set_rules("locationPreset", "Company Preset", "trim|required");

				if($this->form_validation->run() == false){

					$errors = validation_errors();

					echo $errors;

					/* $this->load->model('CompanyModel');

					$companyRecords = $this->CompanyModel->getCompanies(); 

					$this->data['CompanyRecords'] = $companyRecords;

					$this->data['error'] = 'yes';

					$this->data['errors'] = errors;

					$this->load->viewblank('profile/ajaxcompany_management',$this->data); */

			    }else{

					$PaymentSettingData['CommissionOnProfit']=   "0.00"; 

					$PaymentSettingData['ManagementFee']=   "0.00";

					$PaymentSettingData['OverheadCosts']=   "0.00";

					$PaymentSettingData['DrawOnClientPayments']=   "0.00";

					$PaymentSettingData['DrawOnContractAmount']=   "0.00";

					$PaymentSettingData['UpdatedBy']= $UserId; 

					$PaymentSettingData['CreatedBy']= $UserId;

				    $CompanyPaymentSettings  = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);

					$CompanyData = array(

						'Name'=>$locationName,

						'Owner'=>$UserId,

						'CreatedBy'=>$UserId,

						'PaymentSettingsID'=>$CompanyPaymentSettings,

						'UpdatedBy'=>$UserId

						);

						$company =  $this->UniversalModel->save(TABLE_COMPANY,$CompanyData);

					$CompanyPresetData = array(

							'CompanyID'=>$company,

							'Preset'=>$locationPreset,

							'CreatedBy'=>$UserId,

							'UpdatedBy'=>$UserId

					);

					

					$PersonID ='';

					//$PersonID =$this->session->userdata('PersonID');

					if($PersonID == '') {

						$userInfo = $this->UserModel->getUserRowByUserID($UserId);

						$PersonData['CompanyID']= $company; 

						$PersonData['FirstName']= $userInfo['FirstName']; 

						$PersonData['LastName']=  $userInfo['LastName']; ; 

						$PersonData['EmailAddress']= $userInfo['UserEmail']; ; 

						$PersonData['DateOfHire']= date($this->config->item('sitedatedbrev')); 

						$PersonData['UpdatedBy']= $UserId; 

						$PersonData['CreatedBy']= $UserId;					

						$PersonID =  $this->UniversalModel->save(TABLE_PERSON,$PersonData);

					

					}

					

					// Save Company User					

					$companyUserData['UserID'] =   $UserId;					

					$companyUserData['CompanyID']= $company; 

					$companyUserData['PersonID']= $PersonID; 

					$companyUserData['UpdatedBy']= $UserId; 

					$companyUserData['CreatedBy']= $UserId;					

					$PersonID =  $this->UniversalModel->save(TABLE_COMPANY_USER,$companyUserData);							

							

					$companyPreset =  $this->UniversalModel->save(TABLE_COMPANY_PRESET,$CompanyPresetData);

					$userCompanyIds = $this->session->userdata('UserCompaniesIds').",".$company;

					$this->session->set_userdata('UserCompaniesIds',$userCompanyIds);

					//pr($this->session->userdata('UserCompaniesIds'));die;			

						/* $this->session->set_flashdata("message", "Company saved successfully!");

						redirect("administration/company-management",'refresh'); */

						

					/* $this->load->model('CompanyModel');

					$companyRecords = $this->CompanyModel->getCompanies(); 

					$this->data['CompanyRecords'] = $companyRecords;

					$this->data['error'] = 'no';

					$this->load->viewblank('profile/ajaxcompany_management',$this->data); */

					

					echo 'true';

					}

				

		}

	

	/**

	* Function Name - company_edit()

	* Function Description - Company Edit

	*/

	public function company_edit(){

		/* if(check_privileges('edit-company')==false) {

				redirect("dashboard/nopermisson");

			} */

				$UserId = $this->session->userdata('user_id');

				$locationName = $this->input->post('locationName');

				$locationid   = $this->input->post('locationid');

				$this->form_validation->set_rules('locationName', 'Location Name', 'required|trim|edit_unique[company.Name.'.$locationid.']');

				//$this->form_validation->set_rules('locationName', 'Location Name', 'required|trim'); //08-01-2024

				if ($this->form_validation->run() == FALSE) {

						$errors = validation_errors();

						echo $errors;

				}else{	

				$companyInfo = array(

						'Name'=>$locationName,

						'UpdatedBy'=>$UserId

						);

				$getPaymentSettings =  $this->UniversalModel->getRecord(TABLE_COMPANY,array('ID'=>$locationid));

				//pr($getPaymentSettings);die;	

				if($getPaymentSettings->PaymentSettingsID=='' && $getPaymentSettings->PaymentSettingsID==NULL){

					$PaymentSettingData['CommissionOnProfit']=   "0.00"; 

					$PaymentSettingData['ManagementFee']=   "0.00";

					$PaymentSettingData['OverheadCosts']=   "0.00";

					$PaymentSettingData['DrawOnClientPayments']=   "0.00";

					$PaymentSettingData['DrawOnContractAmount']=   "0.00";

					$PaymentSettingData['UpdatedBy']= $UserId; 

					$PaymentSettingData['CreatedBy']= $UserId;

				    $CompanyPaymentSettings  = $this->UniversalModel->save(TABLE_PAYMENT_SETTINGS,$PaymentSettingData);

					$companyInfo['PaymentSettingsID'] = $CompanyPaymentSettings;

				}

					$companyUpdate =  $this->UniversalModel->save(TABLE_COMPANY,$companyInfo,'ID',$locationid);

					echo 'true';

				}

				

	}

	

	 function company_set_default(){

	 

	 $locationid   = $this->input->post('locationid');

	

	 $this->UniversalModel->save(TABLE_USER,array('DefaultLocation'=>$locationid),"ID",$this->session->userdata('user_id'));

	 die();

	 }

	 

	 function company_preset_set_default(){

	 $compresetid   = $this->input->post('compresetid');

	

	 $this->UniversalModel->save(TABLE_USER,array('CompanyPresetID'=>$compresetid),"ID",$this->session->userdata('user_id'));

	 die();

	 }

	 

	 

	/**

	* Function Name - company_delete()

	* Function Description - Company Delete

	*/

	public function company_delete() {

			/* if(check_privileges('delete-company')==false) {			

				redirect("dashboard/nopermisson");			

			} */

				$UserId = $this->session->userdata('user_id');

				$currentsubscription = $this->SubscriptionModel->CurrentMonthSubscription($UserId);

				if(isset($currentsubscription[0]["SubscriptionID"]) && $currentsubscription[0]["SubscriptionID"]!='' ){

				

				$locationid = $this->getUserPlanLocationID();

				

				$subspack = $this->UniversalModel->getRecord(TABLE_SUBSCRIPTION_PACKAGE,array('SubscriptionID'=>$currentsubscription[0]["SubscriptionID"],'SubscriptionPlanID'=>$locationid));

				

				

				$subscriptionPackage = array();

				$subscriptionPackage['SubscriptionID'] = $currentsubscription[0]["SubscriptionID"];

				$subscriptionPackage['SubscriptionPlanID'] = $locationid;

				$this->updateSubscriptionAmount('location','delete');

				

					if(!empty($subspack)){

					$subscriptionPackage['Quantity'] = ($subspack->Quantity-1);

					$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage,'ID',$subspack->ID);

					}else{

					$subscriptionPackage['Quantity'] = 1;

					$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);

					}

				

				

			

										

				}

				

				$locationid   = $this->input->post('locationid');

				

				if($locationid ) { 

					$UserId = $this->session->userdata('user_id');

					$UpdateCompany['DeletedAt']= date($this->config->item('sitedatedbtimerev'));

					$UpdateCompany['DeletedBy']= $UserId;

					$this->UniversalModel->save(TABLE_COMPANY,$UpdateCompany,"ID",$locationid);

					$this->load->model('CompanyModel');

					$companyRecords = $this->CompanyModel->getCompanies('','',array('company.Name','asc')); 

					$this->data['CompanyRecords'] = $companyRecords;

					$this->load->viewblank('profile/ajaxcompany_management',$this->data);

					

				}

	 }

	 /**

	* Function Name - upload_location_logo()

	* Function Description - Uplaod Location Logo

	*/

	public function upload_location_logo(){

		$UserId = $this->session->userdata('user_id');
		$companyID = $this->input->post('companyID');		

		if($_POST && $companyID!=""){

			if(isset($_FILES['location_logo']['name']) && $_FILES['location_logo']['name'] != '') {
				$imgName = str_replace(' ', '-', $_FILES['location_logo']['name']);
			
				$uploadDir = './assets/Locations/'.$companyID.'/';
				$uploadPath = SITE_DOCUMENT_ROOT.$uploadDir;
			
				if (!is_dir($uploadPath)) {
					mkdir($uploadPath, 0777, true);
				}
			
				if (!is_dir($uploadPath.'thumbs/')) {
					mkdir($uploadPath.'thumbs/', 0777, true);
				}
			
				$allowedTypes = array('gif', 'jpg', 'png', 'jpeg');
				$fileExt = strtolower(pathinfo($_FILES['location_logo']['name'], PATHINFO_EXTENSION));
			
				if (in_array($fileExt, $allowedTypes)) {
					$imgName = uniqid().'.'.$fileExt; // generate a unique filename
					$uploadFile = $uploadPath . $imgName;
			
					if(move_uploaded_file($_FILES['location_logo']['tmp_name'], $uploadFile)) {
						// Image resizing
						$resizeConfig = array(
							'source_image' => $uploadFile,
							'new_image' => $uploadPath.'thumbs/'.$imgName,
							'maintain_ratio' => TRUE,
							'width' => 560,
							'height' => 500,
							'quality' => 100,
							'image_library' => 'gd2'
						);
			
						$this->load->library('image_lib');
						$this->image_lib->initialize($resizeConfig);
						$this->image_lib->resize();
			
						$companyInfo = array(
							'Logo' => $imgName
						);
			
						if(isset($companyID) && $companyID!="") {
							// Assuming you have a function saveToDB which handles database operations
							$this->UniversalModel->save(TABLE_COMPANY,$companyInfo,'ID',$companyID);
						}
			
						//echo $this->db->last_query();die;
					} else {
						echo "Error uploading file.";
					}
				} else {
					echo "Invalid file type.";
				}
			}
		}	
	}

	 public function upload_location_logo_old_working_before_rahul_update(){

		

			$UserId = $this->session->userdata('user_id');

			$companyID = $this->input->post('companyID');		

		if($_POST && $companyID!=""){

			if($_FILES['location_logo']['name'] !=''){

				$imgName = str_replace(' ', '-', $_FILES['location_logo']['name']);

				

				if (!is_dir(SITE_DOCUMENT_ROOT.'assets/Locations/')) {

							mkdir(SITE_DOCUMENT_ROOT.'assets/Locations/', 0777, true);

				}

				if (!is_dir(SITE_DOCUMENT_ROOT.'assets/Locations/'.$companyID.'/')) {

							mkdir(SITE_DOCUMENT_ROOT.'assets/Locations/'.$companyID.'/', 0777, true);

					}

				if (!is_dir(SITE_DOCUMENT_ROOT.'assets/Locations/'.$companyID.'/thumbs/')) {

							mkdir(SITE_DOCUMENT_ROOT.'assets/Locations/'.$companyID.'/thumbs/', 0777, true);

					}

				$config['upload_path'] = './assets/Locations/'.$companyID.'/';

				$config['allowed_types'] = 'gif|jpg|png|jpeg';

				$config['create_thumb'] = TRUE;

				$config['maintain_ratio'] = TRUE;

				$config['width'] = 90;

				$config['height'] = 90;

				$config['file_name']  = $imgName;

				$this->load->library('upload', $config);

				$this->upload->initialize($config);		  

				$result = $this->upload->do_upload('location_logo');				

				$this->load->library('image_lib');

				$file_path = $config['upload_path'].$imgName;

				$img_cfg['image_library'] = 'gd2';

				$img_cfg['source_image'] = $file_path;

				$img_cfg['maintain_ratio'] = TRUE;

				//$img_cfg['create_thumb'] = TRUE;

				$img_cfg['new_image'] = $config['upload_path'].'thumbs/'.$imgName;

				$img_cfg['width'] = 560;

				$img_cfg['quality'] = 100;

				$img_cfg['height'] = 500;

				$this->image_lib->initialize($img_cfg);

				$this->image_lib->resize();

				$companyInfo = array(

							'Logo'=>$imgName				

							);

				if(isset($companyID) && $companyID!="") {

					$this->UniversalModel->save(TABLE_COMPANY,$companyInfo,'ID',$companyID);

				}

				//echo $this->db->last_query();die;

			}

		}	

			

		

	 }

	 

	

	 

	 public function cancel_subscription(){	 

		$userRoleID = $this->session->userdata('UserRoleID');

		$userID = $this->session->userdata('user_id');

		

			

		if($userID != "" && $userRoleID!="" && $userRoleID!=USER_ROLE_ADMINISTRATOR &&  $userRoleID!=USER_ROLE_CONTENT_ADMIN) {

			$userSubscription = $this->SubscriptionModel->getAllUserSubscription($userID);

			

			/* Risk Free Trail*/

			if(count($userSubscription) == 1 && isset($userSubscription[0]['SubscriptionPlanID']) && $userSubscription[0]['SubscriptionPlanID']!="") {

				$planID = $userSubscription[0]['SubscriptionPlanID'];

				if($planID!="" && $userID!="") {

					$planInfo = $this->SubscriptionModel->getPlanInfo($planID);	

					$keyLimit = $planInfo['KeyLimit'];

					

					$GetUserSubscription = $this->SubscriptionModel->getLastSubscription($userID);

					$subscription_payment_data = array();

					$subscription_payment_data['Amount'] = urldecode('0.00');

					$subscription_payment_data['TransactionID'] = urldecode('');

					$subscription_payment_data['CreatedBy'] = $userID;

					$subscription_payment_data['UpdatedBy'] = $userID;

					$subscription_payment_data['Successful'] = 1;

					$subscription_payment_id = $this->UniversalModel->save(TABLE_SUBSCRIPTION_PAYMENT,$subscription_payment_data);

					$subscription = array();

					$subscription['UserID'] = $userID;

					//$subscription['SubscriptionPlanID'] = $this->input->post("planID");

					$subscription['SubscriptionPaymentID'] = $subscription_payment_id;

					if($GetUserSubscription['EndDate']!=""){

						$subscription['StartDate'] = $GetUserSubscription['EndDate'];

						$lastSubscriptionDate = $GetUserSubscription['EndDate'];

						$subscription['EndDate'] = date($this->config->item('sitedatedbtimerev'), strtotime("$lastSubscriptionDate +1 month"));				

					}else {	

						$subscription['StartDate'] = date($this->config->item('sitedatedbtimerev'));

						$subscription['EndDate'] = 	date($this->config->item('sitedatedbtimerev'), strtotime('+1 month'));

					}

				

					$subscription['CreatedBy'] = $userID;

					$subscription['UpdatedBy'] = $userID;

					$subscriptionID = $this->UniversalModel->save(TABLE_SUBSCRIPTION,$subscription);					

					// Save Subscription Package

					if($planID!=""){

							$subscriptionPackage = array();

							$subscriptionPackage['SubscriptionID'] = $subscriptionID;

							$subscriptionPackage['SubscriptionPlanID'] = $planID;

							$this->UniversalModel->save(TABLE_SUBSCRIPTION_PACKAGE,$subscriptionPackage);

					}

					$this->session->set_flashdata('subscription_message',"JobCapper is sorry to hear that you were unsatisfied with our product.  Please give JobCapper another try over the next month and give any feedback of features or issues that may concern you.  Thanks.");

					redirect('dashboard/subscription_log');

					

				}

					

				

			}else {

					$update_user_role = array();

					$update_user_role['UserRoleID'] = USER_ROLE_FREE_USER;

					$update_user_role['UpdatedBy'] = $userID;

					$this->UniversalModel->save(TABLE_USER,$update_user_role,'ID',$userID);

					$this->session->set_userdata('UserRoleID',USER_ROLE_FREE_USER);

			}

					

		}

		

		redirect('profile');

	 

	 

	 }

	 

	 public function account_status(){

	 

		$this->load->view('profile/account_status',$this->data);

	 }

	 

	 /*

		make phone as primary

	 */

	 public function makePrimaryPhone($id=''){

		$UserId = $this->session->userdata('user_id');

		$query=$this->UserModel->makePrimaryPhone($id);

		if($query){

			echo "true";

		}else{

			echo "";

		}

	 }

	 

	 

}

/* End of file profile.php */

/* Location: ./application/controllers/profile.php */

