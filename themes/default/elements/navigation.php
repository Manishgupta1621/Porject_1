<?php
	if( $this->session->userdata('user_name')!="") {
		$getnotificationList = getNotficationList($this->session->userdata('user_id'));
		$tolalNotification = $CountJobLeadNotification + count($getnotificationList);
		$loggedUserInfomation = getUserProfileInfo($this->session->userdata('user_id'));
		$totalnotification = $CountJobLeadNotification+ $getpendingRequestList+$getpendingKeyList;
		//pr($loggedUserInfomation);
	}
	$dateEndFilter = date('m/d/y');
	$dateStartFilter = date('m/d/y', strtotime('-30 days', strtotime($dateEndFilter)));
	
	/* pr($SS_Account_list);
	die; */
	/* error_reporting(E_ALL);
	ini_set('display_errors',1); */
	
	$SSAccountlist_group_arr = array();
	$SSAccountlist_group = array();
	if(!empty($SS_Account_list)){
		foreach($SS_Account_list as $SSAccountlist){
			$SSAccountlist_group_arr[$SSAccountlist['Type']][$SSAccountlist['Category']][]= $SSAccountlist;
		}
	}
	
	//pr($SSAccountlist_group_arr);//die();
	
	$SSAccountlist_group["Asset"] = array('bank_cash'=>'Bank & Cash','Fixed Asset'=>'Fixed Assets','Inventory'=>'Inventory','Other'=>'Other','Undeposited Funds'=>'Undeposited Funds'); 
	
	//$SSAccountlist_group_arr["Asset"];
	
	$SSAccountlist_group["Liability"] = array('Short Term Liabilities'=>'Short Term Liabilities'); //$SSAccountlist_group_arr["Liability"];
	$SSAccountlist_group["Equity"] = array('Capital'=>'Capital');
	$SSAccountlist_group["Charge Accounts"] = array('Vendors'=>'Vendors','Sales Reps'=>'Sales Reps','Sales Managers'=>'Sales Managers','Sub Contractors'=>'Sub Contractors','Insurance Adjustors'=>'Insurance Adjustors','Owners'=>'Owners','General Managers'=>'General Managers','Accountants'=>'Accountants','Clients'=>'Clients'); //$SSAccountlist_group_arr["Liability"];
	$SSAccountlist_group["Expense Accounts"] = array('Expenses'=>'Expenses','COGS'=>'COGS');
	
	//array_merge($SSAccountlist_group_arr["Expenses"],$SSAccountlist_group_arr["COGS"]);
	//pr($SSAccountlist_group);die();
	//$SSAccountlist_group = $SSAccountlist_group_arr;
?>



<div id="loading-jobcapper"></div>
<div class="JobCrapperTopHeader">
	<div class="container"> <a class="navbar-brand" href="<?php echo site_url('jobs');?>"><img src="<?php echo SITE_THEME;?>default/assets/images/logo1.png" ></a>
		<?php  if($this->session->userdata('user_id')!=''){ ?>
			
			<?php }else { ?>
			<div class="contact_details"> <a class="contact_part" href="tel:(254)629-2550;"><span><i aria-hidden="true" class="fa fa-phone"></i></span>(254)629-2550</a> <a class="contact_part" href="mailto:Info@jobcapper.com;"><span><i aria-hidden="true" class="fa fa-envelope"></i></span>Info@jobcapper.com</a> <a class="contact_part fb_ic" href="https://www.facebook.com/jobcapper" target="https://www.facebook.com/jobcapper"><span><i aria-hidden="true" class="fa fa-facebook"></i></span>Like us</a> 
				
				<span class="hidden-md hidden-lg" style="display: inline-block; vertical-align: top;"><a style="font-size: 12px; padding: 11px;" href="<?php echo site_url('login');?>">Login</a> </span> <span class="hidden-md hidden-lg" style="display: inline-block;"> <a href="<?php echo site_url('signup');?>" style="font-size: 12px; padding: 11px;">Signup</a> </span>
				
				
			</div>
		<?php } ?>
		<div class="JobCrapperTopHeaderRight">
			
			<?php if($this->session->userdata('user_id')!=''){ ?>
				<div class=" wizard_btn feedback padding-0"><a href="<?php echo base_url('forum');?>" target="_blank">
				<span class="key-span-header">Forum </span>       </a></div>
				
				<!--<div class="enable_chat hidden-lg hidden-md hidden-sm mobChatIconShow"></div> //hiding chat icon on mobile-->
				<div class="pull-left loctionDivision hidden-md hidden-lg hidden-sm mobLocationHeader">
					<div class="wizard_btn feedback padding-0"> <a href="<?php echo site_url('pricing');?>">
					    
						<?php 
							echo '<span  class="key-span-header">'.userKeys($this->session->userdata('user_id')).'</span>';
							echo '<span class="">'. usercompanyLocation($this->session->userdata('user_id')).'/';
							echo userTotalLocation($this->session->userdata('user_id')) . ' <i class="fa fa-map-marker" title="Locations"></i> </span>';
							
							
						?>
						
					</a></div>
				</div>
				<div class="notofication_bx mob_bell_notification hidden-md- hidden-lg hidden-sm">
					<!--<div class="notofication_icon"><a href="#notofication-other" class="toggleNotification noNotification fa fa-bell  fa-cstm-size"> <span class="countNoti"><span class="countInner"><?php echo $totalnotification;?></span></span> -->
					<!--<i class="fa fa-exclamation"></i>--><!--</a></div> //Hiding the bell icon pt 1/3-->
					<div class="user_detail hidden" id="notofication-other">
						<div class="notofication_list">
							<p class="text-center">you have <a href="javascript:void(0)" onclick="getleads()"><?php echo $CountJobLeadNotification;?> </a>new leads.
								<p class="text-center">you have <a href="javascript:void(0)" onclick="getHandshakeRequest()"><?php echo $getpendingRequestList;?></a> handshake(s) pending.</p>
								<p class="text-center"> you have <a href="javascript:void(0)" onclick="getKeyRequest()"><?php echo $getpendingKeyList;?> </a> key(s) pending</p>
							</div>
							<?php 
								if($tolalNotification > 0) {
									if(isset($getnotificationList) && count($getnotificationList)>0 && is_array($getnotificationList)){
										
										foreach($getnotificationList as $request){ ?>
										<div class="notofication_list">
											<p><?php echo $this->session->userdata('user_name');?> u have a request from <?php echo $request['Username'];?>.</p>
										</div>
										<?php } 
									} 
									
									if(isset($KeyRequest) && count($KeyRequest)>0 && is_array($KeyRequest)){
										foreach($KeyRequest as $keyrequest){ ?>
										<div class="notofication_list"> 
											<!--<i class="fa fa-bell"></i>-->
											<p><?php echo $this->session->userdata('user_name');?> u have a key request from <?php echo $keyrequest['IssuedByName'];?>.</p>
										</div>
									<?php } ?>
								<?php } ?>
								<div class="notofication_list">
									<p class="text-center"><a href="<?php echo site_url('activity/request');?>">View all </a></p>
								</div>
								<?php } else { ?>
								<div class="notofication_list">
									<p class="text-center">No new notification now.</p>
								</div>
							<?php } ?>
						</div>
					</div>
					
					
					
					<div class="mobile_second_status_bar hidden-lg hidden-md hidden-sm">
						<div class="new_header_right">
							<div class="jc-view-document-top-navigation"> 
								
								<?php if($this->session->userdata('user_id')!=''){ ?>
									<div class="notofication_bx">
										<div class="search-icon-topheader"><a href="#search-icon-top-header-mobile" class="toggleSearchIcon fa fa-search fa-cstm-size-only-search"></a></div>
										<div class="user_detail hidden" id="search-icon-top-header-mobile">
											<form method="get" id="form-top-navigation-search-box" name="form-top-navigation-search-box" action="<?php echo site_url('jobs');?>">
												<div class="input-group stylish-input-group input-append">
													<input type="text" class="form-control"  placeholder="Search" name="search-keyword" value="<?php echo $this->input->get('search-keyword');?>">
													<span class="input-group-addon">
														<button type="submit"> <span class="glyphicon glyphicon-search"></span> </button>
													</span> </div>
											</form>
										</div>
									</div>
									<?php
										if(check_privileges('documents-page')==true){ ?>
										<div class="notofication_bx">
											<!--<div class="search-icon-topheader-one"><a href="#add-document-icon-top-header" class="toggleAddDocument fa fa-file-text fa-cstm-size-only-search"></a></div> //This is hiding doc search on mobile -->
											<div class="user_detail hidden" id="add-document-icon-top-header">
												<form name="" action="<?php echo site_url('documents/upload_document/');?>" method="post" enctype="multipart/form-data">
													<h4  class="modal-title">Add Document</h4>
													<div class="row">
														<div class="form-group" >
															<label>Job </label>
															<select class="form-control" name="job_id" id="job_id" >
																<?php 
																	if(isset($companyjobsList) && is_array($companyjobsList) && count($companyjobsList)>0){
																		foreach($companyjobsList as $record){ ?>
																		<option value="<?php echo $record['JobID'];?>"><?php echo $record['JobPreset']."-".	$record['JobNumber'];?></option>
																		<?php }
																	} ?>
															</select>
															<div class="help-block with-errors"></div>
														</div>
													</div>
													<div class="row">
														<div class="form-group" >
															<label>Upload Document </label>
															<input type="file" name="Jobdocument" id="Jobdocument">
															<div class="help-block with-errors"></div>
														</div>
													</div>
													<div class="row">
														<input class="btn btn-success mrg_btn_top" type="submit" value="Save" id="QuickDocumentSave">
													</div>
												</form>
											</div>
										</div>
									<?php } ?>
									<div class="notofication_bx hidden-xs">
										<!--<div class="notofication_icon"><a href="#notofication-mobile" class="toggleNotification noNotification fa fa-bell  fa-cstm-size"> <span class="countNoti"><span class="countInner"><?php echo $totalnotification;?></span></span>--> 
										<!--<i class="fa fa-exclamation"></i>--><!--</a></div> //Hiding the bell icon pt 2/3-->
										<div class="user_detail hidden" id="notofication-mobile">
											<div class="notofication_list">
												<p class="text-center">you have <a href="javascript:void(0)" onclick="getleads()"><?php echo $CountJobLeadNotification;?> </a>new leads.
													<p class="text-center">you have <a href="javascript:void(0)" onclick="getHandshakeRequest()"><?php echo $getpendingRequestList;?></a> handshake(s) pending.</p>
													<p class="text-center"> you have <a href="javascript:void(0)" onclick="getKeyRequest()"><?php echo $getpendingKeyList;?> </a> key(s) pending</p>
												</div>
												<?php 
													if($tolalNotification > 0) {
														if(isset($getnotificationList) && count($getnotificationList)>0 && is_array($getnotificationList)){
															
															foreach($getnotificationList as $request){ ?>
															<div class="notofication_list">
																<p><?php echo $this->session->userdata('user_name');?> u have a request from <?php echo $request['Username'];?>.</p>
															</div>
															<?php } 
														} 
														
														if(isset($KeyRequest) && count($KeyRequest)>0 && is_array($KeyRequest)){
															foreach($KeyRequest as $keyrequest){ ?>
															<div class="notofication_list"> 
																<!--<i class="fa fa-bell"></i>-->
																<p><?php echo $this->session->userdata('user_name');?> u have a key request from <?php echo $keyrequest['IssuedByName'];?>.</p>
															</div>
														<?php } ?>
													<?php } ?>
													<div class="notofication_list">
														<p class="text-center"><a href="<?php echo site_url('activity/request');?>">View all </a></p>
													</div>
													<?php } else { ?>
													<div class="notofication_list">
														<p class="text-center">No new notification now.</p>
													</div>
												<?php } ?>
											</div>
										</div>
									<?php } ?>
								</div>
								<div class="pull-left loctionDivision hidden-xs">
                                    
									<div class="wizard_btn feedback padding-0">

										<a href="<?php echo site_url('pricing');?>">
										<?php 
											echo '<span  class="key-span-header">'.userKeys($this->session->userdata('user_id')).'</span>';
											echo '<span class="">'. usercompanyLocation($this->session->userdata('user_id')).'/';
											echo userTotalLocation($this->session->userdata('user_id')) . ' <i class="fa fa-map-marker" title="Locations"></i> </span>';
											
											
										?>
									</a></div>
								</div>
								
							</div>
						
						<div class="loctionDivision hidden-lg hidden-md hidden-sm">
						<?php if($IsSubscriptionOver=='yes'){ ?>
							<span>You can view items only</span>
						<?php } ?>
						<label class="label-header-country"> <i  class="fa fa-map-marker"></i> &nbsp;Location:</label>
						<div class="notofication_bx">
						
							<div class="location-display-top-header"> 
							<a href="#location-select-top-header_mobile" class="toggleCompanyLocation">
								<?php
									
									$selectCompany = '';
									foreach($getMyCompanyList as $record) {
										if($this->session->userdata('UserRoleID')== USER_ROLE_FREE_USER && in_array($record['CompanyID'], $OwnCompany) ) {
											continue;
										}
										
										$selectedCompanyLocation = '';
										if($this->session->userdata('CompanyID')==$record['CompanyID'] && $this->nativesession->get( 'company_database' )==$record['dbname']){
											$selectCompany = $record['CompanyName'];
										} 
										
									}
									if($selectCompany!=''){
										echo $selectCompany;
									}else{echo 'No Record found';}
									//echo $this->session->userdata('CompanyID'); 
								?>
							<i class="fa fa-caret-down"></i> </a> </div>
							
							
							<div class="user_detail hidden" id="location-select-top-header_mobile">
								<form class="pull-left" name="company_location_form" id="company_location_form" method="post" 	action="<?php echo site_url('dashboard/location');?>">
									<!--  <select class="form-control" id="company_location" name="company_location" multiple>-->
									<input type='hidden' name='company_location' value='<?php echo $this->session->userdata('CompanyID')?>' id='company_id'>
									<input type='hidden' name='company_database' value='<?php echo $this->session->userdata('company_database')?>' id='company_database'>
									
									
									<ul id='company_location'>
										<li id="add-new-location">Add New Location</li>
										
										<?php 
											
											if(isset($getMyCompanyList) && is_array($getMyCompanyList) && count($getMyCompanyList)) { 
												foreach($getMyCompanyList as $record) {
													$selectedCompanyLocation = '';
													if($this->session->userdata('UserRoleID')== USER_ROLE_FREE_USER && in_array($record['CompanyID'], $OwnCompany)) { 
														continue;
													}
													if($this->session->userdata('CompanyID')==$record['CompanyID']){
														$selectedCompanyLocation = 'class="active_location"';
													}
												?>
												<li data-db='<?php echo $record['dbname'];?>' id='<?php echo $record['CompanyID'];?>' <?php echo $selectedCompanyLocation; ?> >
													<?php 
														if($record['CompanyOwner'] == $this->session->userdata('user_id')){
															echo '* ';
															}else {
															echo '-> ';
														}
														echo $record['CompanyName'];
														
													?>
												</li>
												
												<?php } 
											}
										?>
										<li id="try_trial_account"><a href="<?php echo site_url('signup/trail_account');?>">Try a Trial Account</a></li>
									</ul>
									
								</form>
							</div>
						</div>
					</div>
							
						
						</div>
						
						<div class="user_bx mobLogOutCircle">
						
						
								<?php  if(file_exists(FCPATH.'/assets/UserProfiles/'.$loggedUserInfomation['Filepath']) && $loggedUserInfomation['Filepath']!=""){ 
									$userProfileImage=base_url().'assets/UserProfiles/'.$loggedUserInfomation['Filepath'];
								?><div class="user_icon"> <a class="toggleProfile" href="#userProfilebox">
								<!--<img src="<?php //echo base_url().'assets/UserProfiles/'.$loggedUserInfomation['Filepath'];?>" >-->
								<div id="SetFeatureImage" style="background:url(<?php echo $userProfileImage?>) center center no-repeat;"></div>
								</a> </div>
								<?php }else { ?>
								<div class="user_icon"> <a class="toggleProfile" href="#userProfilebox">
								<!--<img src="<?php //echo base_url();?>/themes/default/assets/images/user_img.jpg" >-->
								<div id="SetFeatureImage" style="background:url(<?php echo SITE_THEME ?>/default/assets/images/user_img.jpg) center center no-repeat;"></div></div>
						<?php } ?>
						
						<div id="userProfilebox" class="user_detail hidden">
							<div class="user_detail_top">
								<div class="user_detail_pic">
									<?php  if(file_exists(FCPATH.'/assets/UserProfiles/'.$loggedUserInfomation['Filepath']) && $loggedUserInfomation['Filepath']!=""){ ?>
									<img src="<?php echo base_url().'assets/UserProfiles/'.$loggedUserInfomation['Filepath'];?>" ></div>
									<?php }else { ?>
								<img src="<?php echo base_url();?>/themes/default/assets/images/user_img.jpg" ></div>
							<?php } ?>
							<div class="user_details">
								<h5 id="navigationWelcomeUserName">Welcome
									<?php $loggedUserInfomation['FirstName']=$loggedUserInfomation['FirstName'];
										echo $loggedUserInfomation['FirstName'];
									?>
								</h5>
								<p><?php echo $loggedUserInfomation['UserEmail'];?></p>
							</div>
						</div>
						<div class="user_detail_btm"> <a class="pull-left button1" href="<?php echo site_url('profile');?>">My Account</a> <a class="pull-right button1" href="<?php echo site_url('logout');?>">Log out</a> </div>
					</div>
				</div>
				<!--<div class="enable_chat hidden-xs"></div> //This is hiding chat search icon-->
				<div class="new_header_right hidden-xs">
					<div class="jc-view-document-top-navigation"> 
						
						<?php if($this->session->userdata('user_id')!=''){ ?>
							<div class="notofication_bx">
								<div class="search-icon-topheader"><a href="#search-icon-top-header" class="toggleSearchIcon fa fa-search fa-cstm-size-only-search"></a></div>
								<div class="user_detail hidden" id="search-icon-top-header">
									<form method="get" id="form-top-navigation-search-box" name="form-top-navigation-search-box" action="<?php echo site_url('jobs');?>">
										<div class="input-group stylish-input-group input-append">
											<input type="text" class="form-control"  placeholder="Search" name="search-keyword" value="<?php echo $this->input->get('search-keyword');?>">
											<span class="input-group-addon">
												<button type="submit"> <span class="glyphicon glyphicon-search"></span> </button>
											</span> </div>
									</form>
								</div>
							</div>
							<?php
								if(check_privileges('documents-page')==true){ ?>
								<div class="notofication_bx">
									<!--<div class="search-icon-topheader-one"><a href="#add-document-icon-top-header" class="toggleAddDocument fa fa-file-text fa-cstm-size-only-search"></a></div> //This is hiding doc search -->
									<div class="user_detail hidden" id="add-document-icon-top-header">
										<form name="" action="<?php echo site_url('documents/upload_document/');?>" method="post" enctype="multipart/form-data">
											<h4  class="modal-title">Add Document</h4>
											<div class="row">
												<div class="form-group" >
													<label>Job </label>
													<select class="form-control" name="job_id" id="job_id" >
														<?php 
															if(isset($companyjobsList) && is_array($companyjobsList) && count($companyjobsList)>0){
																foreach($companyjobsList as $record){ ?>
																<option value="<?php echo $record['JobID'];?>"><?php echo $record['JobPreset']."-".	$record['JobNumber'];?></option>
																<?php }
															} ?>
													</select>
													<div class="help-block with-errors"></div>
												</div>
											</div>
											<div class="row">
												<div class="form-group" >
													<label>Upload Document </label>
													<input type="file" name="Jobdocument" id="Jobdocument">
													<div class="help-block with-errors"></div>
												</div>
											</div>
											<div class="row">
												<input class="btn btn-success mrg_btn_top" type="submit" value="Save" id="QuickDocumentSave">
											</div>
										</form>
									</div>
								</div>
							<?php } ?>
							<div class="notofication_bx hidden-xs">
								<!--<div class="notofication_icon"><a href="#notofication" class="toggleNotification noNotification fa fa-bell  fa-cstm-size"> <span class="countNoti"><span class="countInner"><?php echo $totalnotification;?></span></span> -->
								<!--<i class="fa fa-exclamation"></i>--><!--</a></div> //Hiding the bell icon pt 3/3-->
								<div class="user_detail hidden" id="notofication">
									<div class="notofication_list">
										<p class="text-center">you have <a href="javascript:void(0)" onclick="getleads()"><?php echo $CountJobLeadNotification;?> </a>new leads.
											<p class="text-center">you have <a href="javascript:void(0)" onclick="getHandshakeRequest()"><?php echo $getpendingRequestList;?></a> handshake(s) pending.</p>
											<p class="text-center"> you have <a href="javascript:void(0)" onclick="getKeyRequest()"><?php echo $getpendingKeyList;?> </a> key(s) pending</p>
										</div>
										<?php 
											if($tolalNotification > 0) {
												if(isset($getnotificationList) && count($getnotificationList)>0 && is_array($getnotificationList)){
													
													foreach($getnotificationList as $request){ ?>
													<div class="notofication_list">
														<p><?php echo $this->session->userdata('user_name');?> u have a request from <?php echo $request['Username'];?>.</p>
													</div>
													<?php } 
												} 
												
												if(isset($KeyRequest) && count($KeyRequest)>0 && is_array($KeyRequest)){
													foreach($KeyRequest as $keyrequest){ ?>
													<div class="notofication_list"> 
														<!--<i class="fa fa-bell"></i>-->
														<p><?php echo $this->session->userdata('user_name');?> u have a key request from <?php echo $keyrequest['IssuedByName'];?>.</p>
													</div>
												<?php } ?>
											<?php } ?>
											<div class="notofication_list">
												<p class="text-center"><a href="<?php echo site_url('activity/request');?>">View all </a></p>
											</div>
											<?php } else { ?>
											<div class="notofication_list">
												<p class="text-center">No new notification now.</p>
											</div>
										<?php } ?>
									</div>
								</div>
							<?php } ?>
						</div>


						<div class="pull-left loctionDivision hidden-xs">
                             <!--giveakey menu-->
                             <?php if(check_privileges('add-user')==true){ ?>
                             <div class="wizard_btn feedback padding-0">
                             	<a href="<?php echo site_url('administration/add-user?giveakey=true');?>"  title="Give a key">
                             		<span  class="key-span-header"><i class="fa fa-key" title="Keys"></i><i class="fa fa-key" title="Keys"></i></span>
                                </a>
                             	</div>
                             	 <!--giveakey menu-->
                                <?php }?>
							<div class="wizard_btn feedback padding-0">
								<a href="<?php echo site_url('pricing');?>">
								<?php 
									echo '<span  class="key-span-header">'.userKeys($this->session->userdata('user_id')).'</span>';
									echo '<span class="">'. usercompanyLocation($this->session->userdata('user_id')).'/';
									echo userTotalLocation($this->session->userdata('user_id')) . ' <i class="fa fa-map-marker" title="Locations"></i> </span>';
									
									
								?>
							  </a>
						 </div>
						</div>
						
					</div>
					<div class="loctionDivision hidden-xs">
						<?php if($IsSubscriptionOver=='yes'){ ?>
							<span>You can view items only</span>
						<?php } ?>
						<label class="label-header-country"> <i  class="fa fa-map-marker"></i> &nbsp;Location:</label>
						<div class="notofication_bx">
							<div class="location-display-top-header"> <a href="#location-select-top-header" class="toggleCompanyLocation">
								<?php
									
									$selectCompany = '';
									foreach($getMyCompanyList as $record) {
										if($this->session->userdata('UserRoleID')== USER_ROLE_FREE_USER && in_array($record['CompanyID'], $OwnCompany) ) {
											continue;
										}
										
										$selectedCompanyLocation = '';
										if($this->session->userdata('CompanyID')==$record['CompanyID'] && $this->nativesession->get( 'company_database' )==$record['dbname']){
											$selectCompany = $record['CompanyName'];
										} 
										
									}
									if($selectCompany!=''){
										echo $selectCompany;
									}else{echo 'No Record found';}
									//echo $this->session->userdata('CompanyID'); 
								?>
							<i class="fa fa-caret-down"></i> </a> </div>
							
							
							<div class="user_detail hidden" id="location-select-top-header">
								<form class="pull-left" name="company_location_form" id="company_location_form" method="post" 	action="<?php echo site_url('dashboard/location');?>">
									<!--  <select class="form-control" id="company_location" name="company_location" multiple>-->
									<input type='hidden' name='company_location' value='<?php echo $this->session->userdata('CompanyID')?>' id='company_id'>
									<input type='hidden' name='company_database' value='<?php echo $this->session->userdata('company_database')?>' id='company_database'>
									
									
									<ul id='company_location'>
										<li id="add-new-location">Add New Location</li>
										
										<?php 
											
											if(isset($getMyCompanyList) && is_array($getMyCompanyList) && count($getMyCompanyList)) { 
												foreach($getMyCompanyList as $record) {
													$selectedCompanyLocation = '';
													if($this->session->userdata('UserRoleID')== USER_ROLE_FREE_USER && in_array($record['CompanyID'], $OwnCompany)) { 
														continue;
													}
													if($this->session->userdata('CompanyID')==$record['CompanyID']){
														$selectedCompanyLocation = 'class="active_location"';
													}
												?>
												<li data-db='<?php echo $record['dbname'];?>' id='<?php echo $record['CompanyID'];?>' <?php echo $selectedCompanyLocation; ?> >
													<?php 
														if($record['CompanyOwner'] == $this->session->userdata('user_id')){
															echo '* ';
															}else {
															echo '-> ';
														}
														echo $record['CompanyName'];
														
													?>
												</li>
												
												<?php } 
											}
										?>
										<li id="try_trial_account"><a href="<?php echo site_url('signup/trail_account');?>">Try a Trial Account</a></li>
									</ul>
									
									<!--<select class="form-control" id="company_location" name="company_location">
									<option value="add-new-location">Add New Location</option>-->
									<?php /*if(isset($getMyCompanyList) && is_array($getMyCompanyList) && count($getMyCompanyList)) { 
										foreach($getMyCompanyList as $record) {
										$selectedCompanyLocation = '';
										if($this->session->userdata('CompanyID')==$record['CompanyID']){
										$selectedCompanyLocation = 'selected="selected"';
										}
										?>
										<option value="<?php echo $record['CompanyID'];?>" <?php echo $selectedCompanyLocation;?>>
										<?php 
										if($record['CompanyOwner'] == $this->session->userdata('user_id')){
										echo '* ';
										}else {
										echo '-> ';
										}
										echo $record['CompanyName'];
										
										?>
										</option>
									<?php } } */ ?>
									<!--  </select>-->
									
								</form>
							</div>
						</div>
					</div>
				<?php } ?>
				<?php if($this->session->userdata('user_id')!=''){
					
				?>
				<?php /* <div class="wizard_btn"><a href="<?php echo site_url('dashboard/checkwizard?iswizard=1');?>">Wizard</a></div>*/?>
				<?php /*<div class="jc-add-document-top-navigation"><a  href="javascript:void(0)" data-id="browse_Salesperson" data-toggle="modal" data-target="#mymodel_top_header_add_document" id="row_modal_1"><img src="<?php echo SITE_THEME;?>default/assets/images/AddDocument.png" ></a></div>*/?>
				<?php } ?>
			</div>
		</div>
	</div>
	<div class="navbar navbar-inverse navbar-fixed-top JobCrapperNavigation" >
		<div class="container">
			<?php if( $this->session->userdata('user_name')=="") { ?>
				<div class="main_menus">
					<div class="trigger"><span></span><span></span><span></span></div>
					<div class="closser_slide"></div>
					<ul>
						<li><a href="<?php echo site_url('home') ?>">Home</a></li>
						<li><a href="<?php echo site_url('home/featurelist') ?>">Features</a></li>
						<li>
							<?php if($this->session->userdata('user_id')!=''){ ?>
								<?php }else { ?>
								<a href="<?php echo site_url('pricing');?>">Pricing</a>
							<?php } ?>
						</li>
						<li><a href="<?php echo site_url('home/about') ?>">About Us</a></li>
						<li><a href="<?php echo site_url('forum/viewforum.php?f=2') ?> "target="_blank">FAQ</a></li>        
						<!--<li><a href="<?php echo site_url('home/free_account') ?>">Free Account</a></li>-->
						<li><a  href="<?php echo site_url('contact-us');?>">Contact Us </a></li>
						<li><a  href="<?php echo site_url('signup');?>">Signup </a></li>
						<li><a  href="<?php echo site_url('login');?>"> <font size="4"><b>Login</b></font> </a></li>
					</ul>
				</div>
			<?php } ?>
			<?php if($this->session->userdata('user_id')!=''){ ?>
				<div class="main_menus" id="navigationman">
					<div class="trigger"><span></span><span></span><span></span></div>
					<div class="closser_slide"></div>
					<ul>
						<li <?php echo $HomeActiveclass;?> class="home-top-menu"><a class="btn"><i class="fa fa-plus"></i>&nbsp;Add New</a>
							<ol id="Administration" class="breadcrumb">
								<!-- <li><a class="btn" target="_blank" href="//jobcapper.com/client/client_option?action=addjob">Add Job</a></li> -->
								<!--<li><a class="btn" href="//jobcapper.com/slam/add">Add Slam</a></li>-->
								<!-- <li><a class="btn" target="_blank" href="//jobcapper.com/add-vendor">Add Vendor</a></li> -->
								<!-- <li><a class="btn" target="_blank" href="//jobcapper.com/add-client">Add Client</a></li> -->
								<!-- <li><a class="btn" target="_blank" href="//jobcapper.com/add-people">Add People</a></li> -->
								<?php if(check_privileges('add-job')==true) { ?>
								<li><a class="btn" target="_blank" href="<?php echo site_url('client/client_option?action=addjob');?>">Add Job</a></li>
								<?php } if(check_privileges('add-vendor')==true) { ?>
									<li><a class="btn" target="_blank" href="<?php echo site_url('add-vendor');?>">Add Vendor</a></li>
								<?php } if(check_privileges('add-client')==true) { ?>
									<li><a class="btn" target="_blank" href="<?php echo site_url('add-client');?>">Add Client</a></li>
								<?php } if(check_privileges('add-people')==true) { ?>
									<li><a class="btn" target="_blank" href="<?php echo site_url('add-people');?>">Add People</a></li>
								<?php } ?>

							</ol>
						</li>
						<?php $UserRoleID = $this->session->userdata('UserRoleID'); if($UserRoleID == USER_ROLE_ADMINISTRATOR){ ?>
							<li <?php echo $invoiceActiveclass?>> <a class="dropdown-toggle btn">Invoices<b class="caret"></b></a>
								<ol class="breadcrumb" id="Administration">
									<li><a href="<?php echo site_url('items');?>" class="btn">Invoice Items</a></li>
								</ol>
							</li>
						<?php } ?>
						
						<?php if(check_privileges('jobs-page')==true) { ?>
							<li <?php echo $JobActiveclass;?>><a href="<?php echo site_url('jobs');?>" class="btn" id="jobs-top-menu">Jobs</a></li>
						<?php } ?>
						<?php //if(check_privileges('jobs-page')==true) { ?>
						<!--<li <?php //echo $LeadActiveclass;?>><a href="<?php //echo site_url('leads');?>" class="btn" id="jobs-top-menu">Leads</a></li>-->
						<?php //} ?>
						<?php if(check_privileges('slam-page')==true) { ?>
							<li <?php echo $ScenariosActiveclass;?>><a href="<?php echo site_url('slam');?>" class="dropdown-toggle btn" >Slam <b class="caret"></b></a>
                            <ol class="breadcrumb" id="Administration">
									<li><a class="btn" href="<?php echo site_url('slam/add');?>">Add Slam</a></li>
								</ol>
							</li>
						<?php } ?>
						<?php if(check_privileges('vendors-page')==true) { ?>
							<li <?php echo $VendorSelectedclass;?> class="home-top-menu"><a href="<?php echo site_url('vendor-management');?>" class="btn" >Vendors</a></li>
						<?php } ?>
						<?php if(check_privileges('clients-page')==true) { ?>
							<li <?php echo $ClientSelectedclass;?> class="home-top-menu"><a href="<?php echo site_url('client-management');?>" class="btn">Clients</a></li>
						<?php } ?>
						<?php if(check_privileges('payments-page')==true) { ?>
							<li <?php echo $PaymentActiveclass?> class="dropdown " id=""> <a href="<?php echo site_url('payments/accounts');?>" class="dropdown-toggle btn">Finance</a>
								<ol class="breadcrumb" id="">
									<?php if(check_privileges('Add-Payment')==true) { ?>
										<?php /*<li><a href="<?php echo site_url('add-payment');?>" class="btn">Add Payment</a></li>*/?>
									<?php } ?>
								</ol>
							</li>
						<?php } ?>
						<?php if(check_privileges('reports-page')==true) { ?>
							<li class="dropdown <?php echo $reportActiveclass?>" id=""> <a class="dropdown-toggle btn">Reports<b class="caret"></b></a>
								<ol class="breadcrumb" id="Administration">
									
									<?php if(check_privileges('commission-reports')==true) { ?>
										<li><a href="<?php echo site_url('reports/commission');?>" class="btn">Commission Report</a></li>
									<?php } ?>
									<?php if(check_privileges('capped-reports')==true) { ?>
										<li><a href="<?php echo site_url('reports/jobs');?>" class="btn">Jobs Report</a></li>
									<?php } ?>
									<?php if(check_privileges('equity-reports')==true) { ?>
										<li><a href="<?php echo site_url('reports/profitLoss');?>" class="btn">Profit Loss Report</a></li>
									<?php } ?>
									<?php if(check_privileges('commission-salesman-reports')==true) { ?>
									<li><a href="<?php echo site_url('administration/subscription-report');?>" class="btn">Subscription Report</a></li>
									<?php } ?>
									
								</ol>
							</li>
						<?php } ?>
						<?php if(check_privileges('people-page')==true) { ?>
							<li class="dropdown <?php echo $PeopleSelectedclass;?>"> <a class="dropdown-toggle " href="<?php echo site_url('people-management');?>">People</a>
								<ol class="breadcrumb" id="">
									<?php /*if(check_privileges('insurance-company-page')==true) { ?>
										<?php <li <?php echo $insurance_company_selected_class;?>><a href="<?php echo site_url('insurance-company-management');?>" class="btn">Insurance Company</a></li>
										<li <?php echo $insurance_company_selected_class;?>><a href="<?php echo site_url('people-management');?>" class="btn">People Management</a></li>
									<?php } ?>*/?>
								</ol>
							</li>
						<?php } ?>
						<?php if(check_privileges('administration-page')==true) { ?>
							<li class="dropdown <?php echo $adminActiveclass;?>" id="AdministrationList" > <a class="dropdown-toggle btn" >Administration<b class="caret"></b></a>
							<?php } ?>
							<ol class="breadcrumb" <?php echo $showDroddownMenu ;?> id="Administration">
								<?php /*if(check_privileges('company-settings-page')==true ||  $this->session->userdata('UserRoleID')==USER_ROLE_ADMINISTRATOR || $this->session->userdata('UserRoleID')==USER_ROLE_PROFESSIONAL_USER) { ?>
									<li <?php echo $CompanySelectedclass;?>><a href="<?php echo site_url('company-settings');?>" class="btn">Company Settings</a></li>
									<?php } ?>
									<?php if(check_privileges('clients-page')==true) { ?>
									<li <?php echo $ClientSelectedclass;?>><a href="<?php echo site_url('client-management');?>" class="btn">Clients Management</a></li>
									<?php } ?>
									<?php if(check_privileges('vendors-page')==true) { ?>
									<li <?php echo $VendorSelectedclass;?>><a href="<?php echo site_url('vendor-management');?>" class="btn">Vendors Management </a></li>
									<?php } ?>
									
									<?php if(check_privileges('company-page')==true) { ?>
									<li <?php echo $CompanyManageSelectedclass;?>><a href="<?php echo site_url('administration/company-management');?>" class="btn">Company Management</a></li>
								<?php } */?>
								<?php if(check_privileges('users-page')==true) { ?>
									<li <?php echo $UserSelectedclass;?>><a href="<?php echo site_url('administration/user-management');?>" class="btn">User Management</a></li>
								<?php } ?>
								<?php if(check_privileges('privileges-page')==true) { ?>
									<li <?php echo $PrivilegesSelectedclass;?>><a href="<?php echo site_url('administration/privileges');?>" class="btn">Privileges Management</a></li>
								<?php } ?>
								<?php if(check_privileges('system-tips')==true) { ?>
									<li <?php echo $systemTipSelectedclass;?>><a href="<?php echo site_url('systemtip');?>" class="btn">System tips</a></li>
								<?php } ?>
								<?php if(check_privileges('access-admin-tools')==true) { ?>
									<li <?php echo $adminToolSelectedClass;?>><a href="<?php echo site_url('admin-tools');?>" class="btn">Admin Tools</a></li>
								<?php } ?>
								<?php if(check_privileges('announcement-page')==true) { ?>
									<li <?php echo $adminToolSelectedClass;?>><a href="<?php echo site_url('administration/announcement-management');?>" class="btn">Announcements</a></li>
								<?php } ?>
								<?php if(check_privileges('insurance-company-page')==true) { ?>
									<li <?php echo $insurance_company_selected_class;?>><a href="<?php echo site_url('insurance-company-management');?>" class="btn">Insurance Company</a></li>
								<?php } ?>
							</ol>
						</li>
						<?php if(check_privileges('business-cards-page')==true ) { ?>
							<li class="dropdown <?php echo $BusinessActiveclass;?>"  id="businessCard"  >
								<?php if(check_privileges('business-cards-page')==true ) { 
									
									if(check_privileges('business-categories')==true) { ?>
									<a class="dropdown-toggle btn" href="<?php echo site_url('cards/my_business_cards');?>">Business Cards</a>
									<?php }elseif(check_privileges('business-cards')==true) { ?>
									<a class="dropdown-toggle btn" href="<?php echo site_url('cards/my_business_cards');?>">Business Cards</a>
								<?php } ?>
								<?php } ?>
								<ol class="breadcrumb" <?php echo $showDroddownMenuCard ;?> id="businessCardList" >
									<?php if(check_privileges('business-cards')==true) { ?>
										<!--<li <?php //echo $listCardSelected;?> ><a href="<?php //echo site_url('list-business-cards');?>" class="btn">Business Card List</a></li>
										<li <?php //echo $listCardSelected;?> ><a href="<?php echo site_url('cards/my_business_cards');?>" class="btn">My Business Card</a></li>-->
										
									<?php } ?>
									<?php /* if(check_privileges('business-cards')==true) { ?>
										<li <?php echo $cardSelectedclass;?> ><a href="<?php echo site_url('cards');?>" class="btn">Add Business Card</a></li>
										<?php } ?>
										<?php if(check_privileges('business-cards')==true) { ?>
										<li <?php echo $cardViewSelectedclass;?> ><a href="<?php echo site_url('cards/view');?>" class="btn">View Business Card</a></li>
										<?php
									} */?>
								</ol>
							</li>
							<?php }
							if(check_privileges('documents-page')==true){
							?>
							<?php /*<li <?php echo $documentSelectedclass;?> ><a class="btn last" href="<?php echo site_url('documents');?>" >Documents</a></li>*/?>
						<?php } ?>
					</ul>
				</div>
			<?php } ?>
			<?php /* if($this->session->userdata('user_id')!=''){ ?>
				<div class='header_mid JobCrapperHeaderContent'>
				<?php 
				$message = getSystemMessage();
				if(strlen($message)>310){ ?>
				<p><?php echo substr($message,0,310);?></p>
				<?php }else{
				echo $message;
				}
				?>
				</div>
				<?php }else { ?>
				<?php /*<div class='header_mid JobCrapperHeaderContent'>
				<p >Release date of February 1st</p>
				</div>?>
			<?php } */?>
		</div>
		<!--end_container--> 
		
	</div>
	<div class="paymentMessage">
	<?php
		if ($this->session->userdata('UserRoleID') == USER_ROLE_FREE_USER) { ?>
			<a href="<?php echo site_url('pricing');?>" class="">Reactivate Subscription</a>
	<?php }	?>
	</div>
	<?php
		if($this->session->userdata('user_id')!='' && (check_privileges('jobs-page')==true || check_privileges('vendors-page')==true || check_privileges('payments-page')==true || check_privileges('clients-page')==true || check_privileges('people-page')==true  )  && ($this->uri->segment(2)!='confirm_account' && $this->uri->segment(2)!='set_details' ) ){
		?>
		<div class="container navigation_srch">
			<div class="row">
				<div class="col-md-100 top-margin siteSearch">
					<!--<input type="button" name="search" id="advanced_search" class="toggleAdvancedSearch" value="Site Search" />-->
					
					<?php 
					if($currentClass != 'invoicecategory' && $currentClass != 'itemlist' && $currentClass != 'invoices'){ 
						include('advanced_search_forms.php'); 
					}
					?>
					<div class="advanced_search_detail hidden" id="search-select-top-header">
						<div id='filters' class='sections'>
							
						</div>
					</div>
				</div>
				 
				<div class="col-md-40 top-margin siteSearch">
					<div id="selected_filters">
						
					</div>
				</div>
			</div>
		</div>
		<?php 
		}
	?>
	
	
	<div class="modal fade" id="myModal_2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
		
	
	
	
	<?php //include 'top-add-document.php';?>
	<div id="subscriptionOverMessage" class="modal fade" role="dialog">
		<div class="modal-dialog"> 
			
			<!-- Modal content-->
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title">Notification</h4>
				</div>
				<div class="modal-body">
					<p><?php echo $subscriptionOverMessage;?></p>
					<div>
						<p class="succeess" id='key_status_succeess_msg-top'></p>
					</div>
					<table class="table table-striped">
						<table class="table table-striped custab">
							<thead>
								<tr>
									<th>S.no</th>
									<th>Issued To</th>
									<th >Action </th>
								</tr>
							</thead>
							<tbody id="key_available_list-top">
								<?php
									//pr($getCompanyKeys);die;
									if(isset($getCompanyKeys) && count($getCompanyKeys)>0 && is_array($getCompanyKeys)){
										$i = 1;
										foreach($getCompanyKeys as $record){ ?>
										<tr>
											<td><?php echo $i;?></td>
											<td><?php if($record['Username'] == ''){ echo 'Not assigned';} else { echo $record['Username']; } ?></td>
											<td ><a href="javascript:void(0)" onclick="deleteCKey(<?php echo $record['KeyID'];?>)">Delete Key</a></td>
										</tr>
									<?php $i++; } }else { ?>
									<tr>
										<td colspan="3">No Keys available.</td>
									</tr>
								<?php } ?>
							</tbody>
						</table>
					</table>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
	<?php

	if (!empty($this->session->userdata('user_id'))) {
		// echo $this->session->userdata('totalRecords'); die;
		//Commented out record count below nav menu - Robert JobCapper - 11.25.2018
		echo '<div class="total_records"><div class="container">Total No. Of Records '. $this->session->userdata('totalRecords') . '</div></div>';
	}
?>
	<!---subscription over pop up company location-->
	<div id="subscriptionOverMessageCompany" class="modal fade" role="dialog">
		<div class="modal-dialog"> 
			
			<!-- Modal content-->
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal">&times;</button>
					<h4 class="modal-title">Notification</h4>
				</div>
				<div class="modal-body">
					<p>You can only view items</p>
					<div> 
						<p class="succeess" id='key_status_succeess_msg-top'></p>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>
		</div>
	</div>
<a class="scrolldown pagescrolldn" href="#" style="display: inline;"><i class="fa fa-long-arrow-down"></i></a>
