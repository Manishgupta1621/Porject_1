<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Privileges extends MY_Controller {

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

				$this->load->model('PermissionModel','PermissionModel');

				$this->load->helper('general');

				if(check_privileges('privileges-page')==false){

					redirect("dashboard/nopermisson");

				}



				do_magic();	



			}



	/**

	* Function Name - index()

	* Function Description  -   Show All Privileges

	*/



	public function index(){

	    

		$system_permisssion = $this->PermissionModel->getPermission();		

		$system_permisssion_demo = $this->PermissionModel->getPermission_demo();		

		$user_role_permisssion = $this->PermissionModel->user_role_permisssion();

		$company_permisssion = $this->PermissionModel->getCompanyPermission();

		$user_role = $this->UniversalModel->getRecords(TABLE_USER_ROLE,array());

		$companiesRole = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());	

		if($_POST){

		/*	if($_SERVER['REMOTE_ADDR'] =='111.93.59.94'){
				 pr($_POST);
			}*/

        //pr($_POST); exit;


		///pr($this->input->post("permission_type_user"));die();

				if($this->input->post("privileges_type") == 'system'){	



					$this->update_user_role_permission($system_permisssion,$user_role);

					$this->update_user_role_permission_demo($system_permisssion_demo,$user_role);

					

				}elseif($this->input->post("privileges_type") == 'company'){			

					

					$this->update_company_role_permission($system_permisssion,$companiesRole);



				}elseif($this->input->post("privileges_type") == 'company-privileges'){		

                  



					$this->update_company_privileges_permission($company_permisssion,$companiesRole);



				}elseif($this->input->post("privileges_type") == 'user'){

					if($this->input->post("permission_type_user") == 'default'){

						$this->update_default_permission();

					}else {

						$this->update_permission_user();

					}

					

					

				}

		}

		$orderBy = array('ID','DESC');

		$UserRoleID = $this->session->userdata('UserRoleID');

		$userRecords = $this->UserModel->getCompanyKeyUsers('','',$orderBy);

		//pr($userRecords);die;

		$companies = $this->UserModel->getCompanies();

		$this->data['user_role'] = $user_role;

				$privileges_array = array();

				$checkdup = '';

				foreach($system_permisssion as $key => $value){

					if($value['Permission_Category_ID'] != $checkdup){

						$privileges_array[$value['Permission_Category_Name']] = array();

					}

						$privileges_array[$value['Permission_Category_Name']][] = array(

							'Name' => $value['Name'],

							'Label' => $value['Label'],

							'Description' => $value['Description'],

							'PermissionCategoryID' => $value['PermissionCategoryID'],

						);



					$checkdup = $value['Permission_Category_ID'];

				}

					

		$this->data['user_role_privileges'] = $user_role_privileges;

		$this->data['categories'] = $categories;

		$this->data['userRecords'] = $userRecords;

		$this->data['company_privileges'] = $company_privileges;		

		$this->data['companies']=$companies;

		$this->data['system_privileges'] = $privileges_array;		

		$this->data['companiesRole']=$companiesRole;

		$this->data['company_permisssion'] = $company_permisssion;

		$this->load->view('privileges/index',$this->data);



	}

	



	/**

	* Function Name - update_company_role_permission()

	* Function Description  -   update company role permission

	*/

	public  function update_company_role_permission($system_permisssion,$company_role){	

	
                            
	 

			$user_id = $this->session->userdata('user_id');

			$companyID = $this->session->userdata('CompanyID');

			if($this->input->post('privileges_type')=='company'){				

				if(isset($_POST['Permission']) && is_array($_POST['Permission'])){					

					foreach($company_role as $crole){	


							foreach($system_permisssion as $permission){	

								if(isset($_POST['Permission'][$crole['ID']][$permission['Name']]) && $_POST['Permission'][$crole['ID']][$permission['Name']]!=""  ){


									if($_POST['Permission'][$crole['ID']][$permission['Name']]=='yes'){
                                         

										$permission_role = $this->PermissionModel->company_role_permisssion_detail($crole['ID'], $permission['Name'],$companyID);

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = NULL;

											$update_permisson_role_data['DeletedAt'] = NULL; */

											$update_permisson_role_data['Access'] = 1;

											$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

										}else {

											$insert_permisson_role_data = array();

											$insert_permisson_role_data['CompanyID'] = $companyID;

											$insert_permisson_role_data['CreatedBy'] = $user_id;

											$insert_permisson_role_data['UpdatedBy'] = $user_id;

											$insert_permisson_role_data['Permission'] = $permission['Name'];

											$insert_permisson_role_data['CompanyRoleID'] = $crole['ID'];

											$insert_permisson_role_data['Access'] = 1;

											$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$insert_permisson_role_data);

										} 

									}elseif($_POST['Permission'][$crole['ID']][$permission['Name']]=='no'){

										$permission_role = $this->PermissionModel->company_role_permisssion_detail($crole['ID'], $permission['Name'],$companyID);
                                     
										//echo $crole['ID']. "#".$permission['Name']."#<br>";

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){
											$update_permisson_role_data = array();
											/* $update_permisson_role_data['DeletedBy'] = $user_id;
											$update_permisson_role_data['DeletedAt'] = date("m-d-Y"); */
											$update_permisson_role_data['Access'] = 0; 
											$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);
										}
                                        else {
											$insert_permisson_role_data = array();
											$insert_permisson_role_data['CompanyID'] = $companyID;
											$insert_permisson_role_data['CreatedBy'] = $user_id;
											$insert_permisson_role_data['UpdatedBy'] = $user_id;
											$insert_permisson_role_data['Permission'] = $permission['Name'];
											$insert_permisson_role_data['CompanyRoleID'] = $crole['ID'];
											$insert_permisson_role_data['Access'] = 0;
											$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$insert_permisson_role_data);
										} 
									}

								}

							}	

					}

				}

				

				$this->update_parent_company_role_permission();

			}

	}	

	

	/**

	* Function Name - update_user_role_permission()

	* Function Description  -   update user role permission

	*/

	public  function update_user_role_permission($system_permisssion,$user_role){

		$user_id = $this->session->userdata('user_id');

			if($this->input->post('privileges_type')=='system'){	

				

				if(isset($_POST['Permission']) && is_array($_POST['Permission'])){					

					foreach($user_role as $urole){	

					

						if($urole['ID']!=USER_ROLE_ADMINISTRATOR){	

							

							foreach($system_permisssion as $permission){	

								

									

								if(isset($_POST['Permission'][$urole['ID']][$permission['Name']]) && $_POST['Permission'][$urole['ID']][$permission['Name']]!=""  ){

									if($_POST['Permission'][$urole['ID']][$permission['Name']]=='yes'){	

																	

										$permission_role = $this->PermissionModel->user_role_permisssion_detail($urole['ID'], $permission['Name']);

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = NULL;

											$update_permisson_role_data['DeletedAt'] = NULL; */

											$update_permisson_role_data['Access'] = 1;

											$this->UniversalModel->save(TABLE_USER_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

											

										}else {

											

											$insert_permisson_role_data = array();

											$insert_permisson_role_data['CreatedBy'] = $user_id;

											$insert_permisson_role_data['UpdatedBy'] = $user_id;

											$insert_permisson_role_data['Permission'] = $permission['Name'];

											$insert_permisson_role_data['UserRoleID'] = $urole['ID'];

											$insert_permisson_role_data['Access'] = 1;

											$this->UniversalModel->save(TABLE_USER_ROLE_PERMISSION,$insert_permisson_role_data);

											

										} 

										

										

										

										

									}elseif($_POST['Permission'][$urole['ID']][$permission['Name']]=='no'){

										

										$permission_role = $this->PermissionModel->user_role_permisssion_detail($urole['ID'], $permission['Name']);

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = $user_id;

											$update_permisson_role_data['DeletedAt'] = date("m-d-Y"); */

											$update_permisson_role_data['Access'] = 0;

											$this->UniversalModel->save(TABLE_USER_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

											

										}

										

										

									}

								

									

								}

								

								

								

							}	

						}						

					}

				}

				

				$this->update_parent_user_role_permission();

			}

		

			

	}



	

	/**

	* Function Name - update_user_role_permission_demo()

	* Function Description  -   update user role permission

	*/

	public  function update_user_role_permission_demo($system_permisssion,$user_role){

		$user_id = $this->session->userdata('user_id');

			if($this->input->post('privileges_type')=='system'){	

				

				if(isset($_POST['Permission']) && is_array($_POST['Permission'])){			

							//pr($system_permisssion);die();

							/* pr($_POST['Permission'][USER_ROLE_DEMO]);pr($system_permisssion);die(); */

							foreach($system_permisssion as $permission){	

								

									

								if(isset($_POST['Permission'][USER_ROLE_DEMO][$permission['Name']]) && $_POST['Permission'][USER_ROLE_DEMO][$permission['Name']]!=""  ){

									if($_POST['Permission'][USER_ROLE_DEMO][$permission['Name']]=='yes'){	

																	

										$permission_role = $this->PermissionModel->user_role_permisssion_detail_demo(USER_ROLE_DEMO, $permission['Name']);

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = NULL;

											$update_permisson_role_data['DeletedAt'] = NULL; */

											$update_permisson_role_data['Access'] = 1;

											$this->UniversalModel->save(DBDEMO . "." .TABLE_USER_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

										

										}else {

											

											$insert_permisson_role_data = array();

											$insert_permisson_role_data['CreatedBy'] = $user_id;

											$insert_permisson_role_data['UpdatedBy'] = $user_id;

											$insert_permisson_role_data['Permission'] = $permission['Name'];

											$insert_permisson_role_data['UserRoleID'] = USER_ROLE_DEMO;

											$insert_permisson_role_data['Access'] = 1;

											$this->UniversalModel->save(DBDEMO . "." .TABLE_USER_ROLE_PERMISSION,$insert_permisson_role_data);

											

											

										} 

										

									}elseif($_POST['Permission'][USER_ROLE_DEMO][$permission['Name']]=='no'){

										

										$permission_role = $this->PermissionModel->user_role_permisssion_detail_demo(USER_ROLE_DEMO, $permission['Name']);

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = $user_id;

											$update_permisson_role_data['DeletedAt'] = date("m-d-Y"); */

											$update_permisson_role_data['Access'] = 0;

											$this->UniversalModel->save(DBDEMO . "." .TABLE_USER_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

											

										}

										

										

									}

								

									

								}

								

							}	

					}						

				

				

				$this->update_parent_user_role_permission_demo();

			}

		

			

	}

	

	/**

	* Function Name - update_company_permission()

	* Function Description  -   update company permission

	*/

	public  function update_company_permission(){

	$user_id = $this->input->post('user_id');

	}

	

	/**

	* Function Name - update_parent_user_role_permission()

	* Function Description  -   update parent role

	*/

	public  function update_parent_user_role_permission(){ 

	//pr($_POST);die;

	$user_id = $this->session->userdata('user_id');

		  if(isset($_POST['Parent_Permission']) && is_array($_POST['Parent_Permission']) && count($_POST['Parent_Permission'])>0) {

				

				foreach($_POST['Parent_Permission'] as $parent_key=>$parent_value){

					foreach($parent_value as $child_key=>$child_value){

						if(isset($_POST['Parent_Permission'][$parent_key][$child_key]) && $_POST['Parent_Permission'][$parent_key][$child_key]!=""  ){				

							if($_POST['Parent_Permission'][$parent_key][$child_key]=='yes'){	



									$permission_role = $this->PermissionModel->user_role_permisssion_detail($parent_key, $child_key);

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = NULL;

											$update_permisson_role_data['DeletedAt'] = NULL; */

											$update_permisson_role_data['Access'] = 1;

											$this->UniversalModel->save(TABLE_USER_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

																						

										}else {



											$insert_permisson_role_data = array();

											$insert_permisson_role_data['CreatedBy'] = $user_id;

											$insert_permisson_role_data['UpdatedBy'] = $user_id;

											$insert_permisson_role_data['Permission'] = $child_key;

											$insert_permisson_role_data['UserRoleID'] = $parent_key;

											$insert_permisson_role_data['Access'] = 1;

											$this->UniversalModel->save(TABLE_USER_ROLE_PERMISSION,$insert_permisson_role_data);

											

										} 

							}elseif($_POST['Parent_Permission'][$parent_key][$child_key]=='no'){

								$permission_role = $this->PermissionModel->user_role_permisssion_detail($parent_key, $child_key);

								if(isset($permission_role['ID']) && $permission_role['ID']!=""){

									$update_permisson_role_data = array();

									/* $update_permisson_role_data['DeletedBy'] = $user_id;

									$update_permisson_role_data['DeletedAt'] = date("m-d-Y"); */

									$update_permisson_role_data['Access'] = 0;

									$this->UniversalModel->save(TABLE_USER_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

									

									

									

								}

							}	





					}





				}

		}

	 }

	

  }

	

	

	

	/**

	* Function Name - update_parent_user_role_permission_demo()

	* Function Description  -   update parent role

	*/

	public  function update_parent_user_role_permission_demo(){ 

	//pr($_POST);die;

	$user_id = $this->session->userdata('user_id');

		  if(isset($_POST['Parent_Permission']) && is_array($_POST['Parent_Permission']) && count($_POST['Parent_Permission'])>0) {

				

				foreach($_POST['Parent_Permission'] as $parent_key=>$parent_value){

					foreach($parent_value as $child_key=>$child_value){

						if(isset($_POST['Parent_Permission'][$parent_key][$child_key]) && $_POST['Parent_Permission'][$parent_key][$child_key]!=""  ){				

							if($_POST['Parent_Permission'][$parent_key][$child_key]=='yes'){	



									$permission_role = $this->PermissionModel->user_role_permisssion_detail_demo($parent_key, $child_key);

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = NULL;

											$update_permisson_role_data['DeletedAt'] = NULL; */

											$update_permisson_role_data['Access'] = 1;

											

											if($parent_key==USER_ROLE_DEMO){

											//savepermission in demo database

											

											$this->UniversalModel->save(DBDEMO . "." . TABLE_USER_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

											

											}

											

										}else {



											$insert_permisson_role_data = array();

											$insert_permisson_role_data['CreatedBy'] = $user_id;

											$insert_permisson_role_data['UpdatedBy'] = $user_id;

											$insert_permisson_role_data['Permission'] = $child_key;

											$insert_permisson_role_data['UserRoleID'] = $parent_key;

											$insert_permisson_role_data['Access'] = 1;

											

											if($parent_key==USER_ROLE_DEMO){

											//savepermission in demo database

											

											$this->UniversalModel->save(DBDEMO . "." . TABLE_USER_ROLE_PERMISSION,$insert_permisson_role_data);

											

											}

											



										} 

							}elseif($_POST['Parent_Permission'][$parent_key][$child_key]=='no'){

								$permission_role = $this->PermissionModel->user_role_permisssion_detail_demo($parent_key, $child_key);

								if(isset($permission_role['ID']) && $permission_role['ID']!=""){

									$update_permisson_role_data = array();

									/* $update_permisson_role_data['DeletedBy'] = $user_id;

									$update_permisson_role_data['DeletedAt'] = date("m-d-Y"); */

									$update_permisson_role_data['Access'] = 0;

																		

									if($parent_key==USER_ROLE_DEMO){

									//savepermission in demo database

									$this->UniversalModel->save(DBDEMO . "." . TABLE_USER_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

									

									}

									

								}

							}	





					}





				}

		}

	 }

	

  }

		/**

	* Function Name - update_parent_company_role_permission()

	* Function Description  -   update parent role

	*/

	public  function update_parent_company_role_permission(){ 

	$user_id = $this->session->userdata('user_id');

	$companyID = $this->session->userdata('CompanyID');

		  if(isset($_POST['Company_Parent_Permission']) && is_array($_POST['Company_Parent_Permission']) && count($_POST['Company_Parent_Permission']) > 0) {
               
				foreach($_POST['Company_Parent_Permission'] as $parent_key=>$parent_value){

					foreach($parent_value as $child_key=>$child_value){

						if(isset($_POST['Company_Parent_Permission'][$parent_key][$child_key]) && $_POST['Company_Parent_Permission'][$parent_key][$child_key]!=""  ){				

							if($_POST['Company_Parent_Permission'][$parent_key][$child_key]=='yes'){

								$permission_role = $this->PermissionModel->company_role_permisssion_detail($parent_key, $child_key,$companyID);

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* 
											$update_permisson_role_data['DeletedBy'] = NULL;
											 $update_permisson_role_data['DeletedAt'] = NULL; 
											 */
                                            // echo $parent_key.'_'.$child_key.'-'.$companyID.'<br/>';
											$update_permisson_role_data['Access'] = 1;
                                            
											$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);



										}else {

											$insert_permisson_role_data = array();

											$insert_permisson_role_data['CompanyID'] = $companyID;

											$insert_permisson_role_data['CreatedBy'] = $user_id;

											$insert_permisson_role_data['UpdatedBy'] = $user_id;

											$insert_permisson_role_data['Permission'] = $child_key;

											$insert_permisson_role_data['CompanyRoleID'] = $parent_key;

											$insert_permisson_role_data['Access'] = 1;

											$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$insert_permisson_role_data);

										} 

									}elseif($_POST['Company_Parent_Permission'][$parent_key][$child_key]=='no'){

										$permission_role = $this->PermissionModel->company_role_permisssion_detail($parent_key, $child_key,$companyID);

										 //echo $permission_role['ID']. "#"."#<br>";

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = $user_id;

											$update_permisson_role_data['DeletedAt'] = date("m-d-Y"); */

											$update_permisson_role_data['Access'] = 0;

											$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

											//echo $this->db->last_query();

											//echo "<br>";

										}else{

											$insert_permisson_role_data = array();
											$insert_permisson_role_data['CompanyID'] = $companyID;
											$insert_permisson_role_data['CreatedBy'] = $user_id;
											$insert_permisson_role_data['UpdatedBy'] = $user_id;
											$insert_permisson_role_data['Permission'] = $child_key;
											$insert_permisson_role_data['CompanyRoleID'] = $parent_key;
											$insert_permisson_role_data['Access'] = 0;
											$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$insert_permisson_role_data);
										}

									}





					}





				}

		}

	 }

	

  }

	

	public function update_user_exclusion(){

		

		

	}

	

	

	/**

	* Function Name - update_parent_company_user_permission()

	* Function Description  -   update parent role

	*/

	public  function update_parent_company_user_permission(){ 

	

	$userid = $this->session->userdata('user_id');

		$user_id = $this->input->post('user_id');

		$CompanyUserId = $this->input->post('CompanyUserId');

		$companyID = $this->session->userdata('CompanyID');	

		

		//pr($_POST['Parent_User_Permission'][$user_id]);die;

			if(isset($_POST['Parent_User_Permission']) && is_array($_POST['Parent_User_Permission']) && $CompanyUserId!="" ){

				

				foreach($_POST['Parent_User_Permission'][$user_id] as $parent_user_key=>$parentUservalue){

					

					if($parentUservalue!=""){						

							if($parentUservalue=="yes"){	



									$permission_role = $this->PermissionModel->user_permission_detail($CompanyUserId, $parent_user_key);

									//pr($permission_role);

									if(isset($permission_role['ID']) && $permission_role['ID']!=""){

										$update_permisson_role_data = array();

										/* $update_permisson_role_data['DeletedBy'] = NULL;

										$update_permisson_role_data['DeletedAt'] = NULL; */

										$update_permisson_role_data['Access'] = 1;

										$this->UniversalModel->save(TABLE_COMPANY_USER_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

									}else {

										$insert_permisson_role_data = array();

										$insert_permisson_role_data['CompanyUserID'] = $CompanyUserId;

										$insert_permisson_role_data['CreatedBy'] = $userid;

										$insert_permisson_role_data['UpdatedBy'] = $userid;

										$insert_permisson_role_data['Permission'] = $parent_user_key;

										$insert_permisson_role_data['Access'] = 1;

										//pr($insert_permisson_role_data);	

										$this->UniversalModel->save(TABLE_COMPANY_USER_PERMISSION,$insert_permisson_role_data); 

									} 

							

								

								

							}elseif($parentUservalue=="no"){



									$permission_role = $this->PermissionModel->user_permission_detail($CompanyUserId, $parent_user_key);

										

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = $userid;

											$update_permisson_role_data['DeletedAt'] = date("m-d-Y"); */

											$update_permisson_role_data['Access'] = 0;

											$this->UniversalModel->save(TABLE_COMPANY_USER_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

										} 

								

							}

						

						

					}

					

					

				}

			}	

		

		

		  

	 

	

  }

	

	/**

	* Function Name - update_permission_user()

	* Function Description  -  update permission of user

	*/

	public  function update_permission_user(){

		//pr($_POST);die();

		$permisssion = $this->PermissionModel->getPermission();

		$user_id = $this->input->post('user_id');

		$CompanyUserId = $this->input->post('CompanyUserId');

		$companyID = $this->session->userdata('CompanyID');	

		$this->UniversalModel->save(TABLE_USER,array('DefaultUserPermission'=>'1'),'ID',$user_id);

		//pr($_POST['Parent_User_Permission'][$user_id]);

		unset($_POST['Parent_User_Permission'][$user_id]['finance-account']); 

		//pr($_POST['Parent_User_Permission'][$user_id]); die;

		if($this->input->post('privileges_type')=='user'){

			if(isset($_POST['Permission']) && is_array($_POST['Permission'])){

				

				//$this->PermissionModel->del_finance_acc_permission(TABLE_ACCOUNT_KEY,$user_id);

				

				//pr($_POST['Permission']); die;

				

				/*******save user finance account permission***/

					foreach($_POST['Permission'] as $permissionKey=>$permVal)

					{	   

					  foreach($permVal as $acckey=>$accval)

					  {

						    if(is_int($acckey) )

							  {

								if($permVal[$acckey]=='yes')

								{

								   $finance_acc[]=$acckey;

								   $acc_insert=array('KeyID'=>$user_id,'AccountID'=>$acckey);

								   $this->PermissionModel->finance_acc_permission(TABLE_ACCOUNT_KEY,$acc_insert);

								 }

								 else if($permVal[$acckey]=='no')	

								 {

								   $finance_acc[]=$acckey;

								   $acc_insert=array('KeyID'=>$user_id,'AccountID'=>$acckey);

								   $this->PermissionModel->del_finance_acc_permission(TABLE_ACCOUNT_KEY,$acc_insert);

									 

								 }			   

							  } 

					  }					

					} 

					

					

								

				   /********************************************/

				

					foreach($permisssion as $userpermission){	

						

					 if(isset($_POST['Permission'][$user_id][$userpermission['Name']]) && $_POST['Permission'][$user_id][$userpermission['Name']]!="" && $CompanyUserId!=""  ){

							if($_POST['Permission'][$user_id][$userpermission['Name']]=='yes'){

							$permission_role = $this->PermissionModel->user_permission_detail($CompanyUserId, $userpermission['Name']);

							//pr($permission_role);

							if(isset($permission_role['ID']) && $permission_role['ID']!=""){

								$update_permisson_role_data = array();

								/* $update_permisson_role_data['DeletedBy'] = NULL;

								$update_permisson_role_data['DeletedAt'] = NULL; */

								$update_permisson_role_data['Access'] = 1;

								$this->UniversalModel->save(TABLE_COMPANY_USER_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

							}else {

								$insert_permisson_role_data = array();

								$insert_permisson_role_data['CompanyUserID'] = $CompanyUserId;

								$insert_permisson_role_data['CreatedBy'] = $user_id;

								$insert_permisson_role_data['UpdatedBy'] = $user_id;

								$insert_permisson_role_data['Permission'] = $userpermission['Name'];

								$insert_permisson_role_data['Access'] = 1;

								//pr($insert_permisson_role_data);	

								$this->UniversalModel->save(TABLE_COMPANY_USER_PERMISSION,$insert_permisson_role_data); 

							} 

							

							}elseif($_POST['Permission'][$user_id][$userpermission['Name']]=='no'){

										

								$permission_role = $this->PermissionModel->user_permission_detail($CompanyUserId, $userpermission['Name']);

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = $userid;

											$update_permisson_role_data['DeletedAt'] = date("m-d-Y"); */

											$update_permisson_role_data['Access'] = 0;

											$this->UniversalModel->save(TABLE_COMPANY_USER_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

										} 

							 }

						} 

					}

					

			}

			$this->update_parent_company_user_permission();

		}

	}

	

	/**

	* Function Name - update_permission_user()

	* Function Description  -  update permission of user

	*/

	public  function update_default_permission(){

		$userid = $this->session->userdata('user_id');

		$user_id = $this->input->post('user_id');

		$CompanyUserId = $this->input->post('CompanyUserId');

		$companyID = $this->session->userdata('CompanyID');	

		if($this->input->post('privileges_type')=='user'){

			

			$company_user_permission = $this->UniversalModel->getRecords(TABLE_COMPANY_USER_PERMISSION,array('CompanyUserID'=>$CompanyUserId));

			

			if(isset($company_user_permission) && count($company_user_permission)>0 && is_array($company_user_permission)){

				$delete_permisson_company_user = array();

				/* $delete_permisson_company_user['DeletedBy'] = $user_id;

				$delete_permisson_company_user['DeletedAt'] = date("m-d-Y"); */

				$delete_permisson_company_user['Access'] = 0;

				$this->UniversalModel->save(TABLE_COMPANY_USER_PERMISSION,$delete_permisson_company_user,'CompanyUserID',$CompanyUserId);

			}

			

		}

	}



/**

	* Function Name - update_company_privileges_permission()

	* Function Description  -   update company privileges permission

	*/

	public  function update_company_privileges_permission($company_permisssion,$company_role){	

			$user_id = $this->session->userdata('user_id');

			$companyID = $this->session->userdata('CompanyID');

			if($this->input->post('privileges_type')=='company-privileges'){				

				if(isset($_POST['Permission']) && is_array($_POST['Permission'])){					

					foreach($company_role as $crole){	

							foreach($company_permisssion as $permission){



								



								if(isset($_POST['Permission'][$crole['ID']][$permission['Name']]) && $_POST['Permission'][$crole['ID']][$permission['Name']]!=""  ){



									if($_POST['Permission'][$crole['ID']][$permission['Name']]=='yes'){

									

									  $permission_role = $this->PermissionModel->company_role_permisssion_detail($crole['ID'], $permission['Name'], $companyID);

                                        

                                     



										if(isset($permission_role['ID']) && $permission_role['ID']!=""){



											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = NULL;

											$update_permisson_role_data['DeletedAt'] = NULL; */

											$update_permisson_role_data['Access'] = 1;



											$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);



										}else {

											$insert_permisson_role_data = array();

											$insert_permisson_role_data['CompanyID'] = $companyID;

											$insert_permisson_role_data['CreatedBy'] = $user_id;

											$insert_permisson_role_data['UpdatedBy'] = $user_id;

											$insert_permisson_role_data['Permission'] = $permission['Name'];

											$insert_permisson_role_data['CompanyRoleID'] = $crole['ID'];

											$insert_permisson_role_data['Access'] = 1;

											$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$insert_permisson_role_data);

										} 

									}elseif($_POST['Permission'][$crole['ID']][$permission['Name']]=='no'){

										

								        $permission_role = $this->PermissionModel->company_role_permisssion_detail($crole['ID'], $permission['Name'], $companyID);

										if(isset($permission_role['ID']) && $permission_role['ID']!=""){

											$update_permisson_role_data = array();

											/* $update_permisson_role_data['DeletedBy'] = $user_id;

											$update_permisson_role_data['DeletedAt'] = date("m-d-Y"); */

											$update_permisson_role_data['Access'] = 0;

											$this->UniversalModel->save(TABLE_COMPANY_ROLE_PERMISSION,$update_permisson_role_data,'ID',$permission_role['ID']);

										} 

									}

								}

							}	

					}

				}

			}

				

	}

	

	

	public function change_default_permission(){

		$permisssion = $this->PermissionModel->getPermission();

		$user_id = $this->input->post('user_id');

		$companyID = $this->session->userdata('CompanyID');

		

		$category_id = $this->input->post('category_id');

		$role_id = $this->input->post('role_id');

		$companyUserID = $this->PermissionModel->get_company_user_id($user_id);

		$this->data['companyUserID'] = $companyUserID;

		$userInfo = $this->UserModel->getUserDetail($user_id);

		

		$CompanyRoleID = $companyUserID['CompanyRoleID'];

		$UserRoleID = $userInfo[0]['UserRoleID'];

		$this->data['role_id'] = $role_id;

		$this->data['category_id'] = $category_id;

		$this->data['user_id'] = $user_id;

		$this->data['userInfo'] = $userInfo[0];

		$this->data['CompanyRoleID'] = $CompanyRoleID;

		$this->data['UserRoleID'] = $UserRoleID;

					

				$privileges_array = array();

				$checkdup = '';

				foreach($permisssion as $key => $value){

					if($value['Permission_Category_ID'] != $checkdup){

						$privileges_array[$value['Permission_Category_Name']] = array();

					}

						$privileges_array[$value['Permission_Category_Name']][] = array(

							'Name' => $value['Name'],

							'Label' => $value['Label'],

							'Description' => $value['Description'],

							'PermissionCategoryID' => $value['PermissionCategoryID'],

						);



					$checkdup = $value['Permission_Category_ID'];

				}

			

		$this->data['privileges'] = $privileges_array;

		

		$this->load->viewblank('privileges/change_default_permission',$this->data);

		

	}

	

	public  function changeuserpermission(){

	

	

		$permisssion = $this->PermissionModel->getPermission();	

			//pr($permisssion);die;

		$user_id = $this->input->post('user_id');

	    $companyID = $this->session->userdata('CompanyID'); 

	    $userCompnyId=$this->input->post('Company_id');

		$category_id = $this->input->post('category_id');

		$showScreen = $this->input->post('showScreen');

		$role_id = $this->input->post('role_id');

		

		

		

		$companyUserID = $this->PermissionModel->get_company_user_id($user_id);

		$getUserRecord = $this->UniversalModel->getRecords(TABLE_USER,array('ID'=>$user_id));

		

		$this->data['DefaultUserPermission']=$getUserRecord[0]['DefaultUserPermission'];

		$this->data['companyUserID'] = $companyUserID;

		$this->data['showScreen'] = $showScreen;

		$userInfo = $this->UserModel->getUserDetail($user_id);

		$selectacc='ID,Name';

		$wherecompany=array('CompanyID'=>$userCompnyId);

		$accountList=$this->UserModel->getAccountlist(TABLE_ACCOUNT,$selectacc,$wherecompany); //getting finance account list according to user company 

		$select_finance_acc='AccountID';

		$where_finance_acc=array('KeyID'=>$user_id);

		$getCheckFinanceAcc=$this->UserModel->getAccountlist(TABLE_ACCOUNT_KEY,$select_finance_acc,$where_finance_acc); // getting list of permitted finance account of a user

		

		$CompanyRoleID = $companyUserID['CompanyRoleID'];

		$UserRoleID = $userInfo[0]['UserRoleID'];

		$this->data['role_id'] = $role_id;

		$this->data['category_id'] = $category_id;

		$this->data['user_id'] = $user_id;

		$this->data['userInfo'] = $userInfo[0];

		$this->data['CompanyRoleID'] = $CompanyRoleID;

		$this->data['UserRoleID'] = $UserRoleID;

					

				$privileges_array = array();

				$checkdup = '';

				foreach($permisssion as $key => $value){

				

				 $parent_permission_name = str_replace(" ","-",strtolower($value["Name"]));

				 

					if(check_privileges($parent_permission_name)==true){

					if($value['Permission_Category_ID'] != $checkdup){

						$privileges_array[$value['Permission_Category_Name']] = array();

					}

						$privileges_array[$value['Permission_Category_Name']][] = array(

							'Name' => $value['Name'],

							'Label' => $value['Label'],

							'Description' => $value['Description'],

							'PermissionCategoryID' => $value['PermissionCategoryID'],

						);



					$checkdup = $value['Permission_Category_ID'];

					

					}

					

				}

				

				foreach($getCheckFinanceAcc as $finacekey=>$financeacc)

				{

				   

					  $finance_account[]=$getCheckFinanceAcc[$finacekey]['AccountID'];	

					

				}

				

				$pername=$this->PermissionModel->getdata(TABLE_USER,array('ID'=>$user_id));

				$compname=$this->PermissionModel->getdata(TABLE_COMPANY,array('ID'=>$userCompnyId));

		$this->data['accountList']=$accountList;

		$this->data['privileges'] = $privileges_array;

		$this->data['finance_account']=$finance_account;

		$this->data['compname']=$compname;

		$this->data['pername']=$pername;		

			

		$this->load->viewblank('privileges/user_privileges',$this->data);

	}





	public  function changecompany(){

		 $user_id = $this->input->post('user_id');

		 $company_id = $this->input->post('UserCompany');

		 $UserId = $this->session->userdata("user_id");

		 $update_company_user = array(

						'CompanyID'=>$company_id ,

						'UpdatedBy'=>$UserId

						);



		$clientupdate =  $this->UniversalModel->save(TABLE_COMPANY_USER,$update_company_user,'UserID',$user_id);

			$count =  $this->db->affected_rows() ;

			if($count > 0 ){

				echo 'true';

			}else{

				echo 'false';

			}

	}



	

	

	 public  function changeCompanyRole(){

		  $UserId = $this->session->userdata("user_id");

		  $user_id = $this->input->post('user_id');

		  $person_id = $this->input->post('person_id');

		  $CompanyKeyID = $this->input->post('CompanyKeyID');

		  $user_company_role = $this->input->post('user_company_role');

		  //$checkPersonRole = $this->PermissionModel->checkPersonRole($person_id);

		  // if(isset($checkPersonRole) && $checkPersonRole == 1){

					$update_company_user_role = array(

								/* 'CompanyRoleID'=>$user_company_role ,

								'UpdatedBy'=>$UserId */

								'CompanyPersonRole'=>$user_company_role ,

								'UpdatedBy'=>$UserId,

								'UpdatedAt'=>date($this->config->item('sitedatedbtimerev'))

				);

				//$CompanyRole =  $this->UniversalModel->save(TABLE_PERSON_ROLE,$update_company_user_role,'PersonID',$person_id);

				$CompanyRole =  $this->UniversalModel->save(TABLE_COMPANY_KEY,$update_company_user_role,'ID',$CompanyKeyID);

				

				//$Person_detail = $this->UniversalModel->getRecord(TABLE_PERSON,array('ID'=>$person_id));

				//pr($Person_detail);

				//$PaymentSettingsID = $Person_detail->PaymentSettingsID;

				

				/* if(isset($checkPersonRole) && $checkPersonRole == 1){

				$this->UniversalModel->save(TABLE_PERSON_ROLE,array('PersonID'=>$person_id,'CompanyRoleID'=>$user_company_role,'PaymentSettingsID'=>$PaymentSettingsID,'UpdatedAt'=>date('m-d-Y H:i:s'), 'UpdatedBy'=>$UserId ),'PersonID',$person_id);

				

				}else{

				$this->UniversalModel->save(TABLE_PERSON_ROLE,array('PersonID'=>$person_id,'CompanyRoleID'=>$user_company_role,'PaymentSettingID'=>$PaymentSettingsID,'CreatedAt'=>date('m-d-Y H:i:s'), 'CreatedBy'=>$UserId));

				} */

				$count =  $this->db->affected_rows() ;

				

				

				

				

			//}

			/* else{

				$insert_company_user_role = array(

								'PersonID'=>$person_id,	

								'CompanyRoleID'=>$user_company_role,

								'CreatedBy'=>$UserId,

								'UpdatedBy'=>$UserId,

								'UpdatedAt'=>time()

				);

				$CompanyRole =  $this->UniversalModel->save(TABLE_COMPANY_KEY,$insert_company_user_role);

					$count =  $this->db->affected_rows() ;

					

			}  */

				if($count > 0 ){

						echo 'true';

					}else{

						echo 'false';

					}

			

	}

	



	public  function changetype(){	

		  $user_id = $this->input->post('user_id');

		  $userrole_id = $this->input->post('UserRole');

		  $UserId = $this->session->userdata("user_id");

			$update_user_role = array(

							'UserRoleID'=>$userrole_id ,

							'UpdatedBy'=>$UserId

				);

	

		$changeUserRole =  $this->UniversalModel->save(TABLE_USER,$update_user_role,'ID',$user_id);

		$count =  $this->db->affected_rows() ;		

		if($count > 0 ){

				echo 'true';

		}else{

				echo 'false';

		}

	}

	

	public function getUserCompanyRole(){

		$user_id = $this->input->post('user_id');

		$companiesRole = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());	

		$getPersonRoleID = $this->PermissionModel->get_company_user_id($user_id);

		$this->data['companiesRole']=$companiesRole;

		$this->data['CompanyRoleID'] = $getPersonRoleID['CompanyRoleID'];

		$this->data['PersonID']=$getPersonRoleID['PersonID'];

		$this->data['UserID']=$user_id;

		$this->load->viewblank('privileges/change_company_role',$this->data);

	}

	

	/**

	* Function Name - reset_default_permission()

	* Function Description  -  update permission of user

	*/

	public  function reset_default_permission($CompanyUserId){

		$user_id = $this->session->userdata("user_id");

		

		//0 = default

		//1 = Custom

		$getUserRecord = $this->UniversalModel->getRecords(TABLE_USER,array('ID'=>$CompanyUserId));

		

		//echo $CompanyUserId.'-'.

		$defaultuserperval = $getUserRecord[0]['DefaultUserPermission']==0?1:0;

		//echo $CompanyUserId.'--'.$defaultuserperval;

		$this->UniversalModel->save(TABLE_USER,array('DefaultUserPermission'=>"$defaultuserperval"),'ID',$CompanyUserId);

		//echo $this->db->last_query();

		redirect("privileges/#user_privileges");	

	}

	

	

	

	/**

	* Function Name - change_alternate_default_and_custom_permission()

	* Function Description  -  change permission default to custom and vice versa

	*/

	public  function change_alternate_default_and_custom_permission($CompanyUserId){

		$user_id = $this->session->userdata("user_id");

		if( check_privileges('user-privileges')==true) {

			$company_user_permission = $this->UniversalModel->getRecords(TABLE_COMPANY_USER_PERMISSION,array('CompanyUserID'=>$CompanyUserId));				

			if(isset($company_user_permission) && count($company_user_permission)>0 && is_array($company_user_permission)){

			$delete_permisson_company_user = array();

				$delete_permisson_company_user['Access'] = 0;

				$this->UniversalModel->save(TABLE_COMPANY_USER_PERMISSION,$delete_permisson_company_user,'CompanyUserID',$CompanyUserId);

				

				redirect("privileges/index?usersection=yes");							

			}else {

				redirect("privileges/index?usersection=yes");	

			}

		}else {

				

			redirect("dashboard/nopermisson");

		}

	}

	

	/**

	* Function Name - change_key_permission()

	* Function Description  - Change key Persmission

	*/

	public function change_key_permission(){

	

		$this->load->model('PermissionModel','PermissionModel');

		$this->load->model('UserModel','UserModel');

		$companyList = $this->UserModel->getCompanies();

		$CompanyRoleList = $this->UniversalModel->getRecords(TABLE_COMPANY_ROLE,array());

		$this->data['companyList'] = $companyList;

		$this->data['CompanyRoleList'] = $CompanyRoleList;

		

		

		$UserId = $this->session->userdata('user_id');

		$to_user_id = $this->input->post('to_user_id');

		$CompanyKeyID = $this->input->post('CompanyKeyID');

		$CompanyKeyInfo = $this->PermissionModel->checkCompanyKeyByID($CompanyKeyID);

		$profileUserInfo = $this->UserModel->getProfileInfoByUserID($CompanyKeyInfo['IssuedTo']);

		

		$permisssion = $this->PermissionModel->getPermission();

		$privileges_array = array();

				$checkdup = '';

				foreach($permisssion as $key => $value){

					if($value['Permission_Category_ID'] != $checkdup){

						$privileges_array[$value['Permission_Category_Name']] = array();

					}

						$privileges_array[$value['Permission_Category_Name']][] = array(

							'Name' => $value['Name'],

							'Label' => $value['Label'],

							'Description' => $value['Description'],

							'PermissionCategoryID' => $value['PermissionCategoryID'],

						);

					$checkdup = $value['Permission_Category_ID'];

				}

		$this->data['privileges'] = $privileges_array;

		$this->data['CompanyKeyInfo'] = $CompanyKeyInfo;

		$this->data['profileUserInfo'] = $profileUserInfo;

		$this->data['CompanyKeyID'] = $CompanyKeyID;

		$this->load->viewblank('privileges/change-key-permission',$this->data);

		

	}

	

	

	

	

	



}



/* End of file privileges.php */



/* Location: ./application/controllers/privileges.php */

