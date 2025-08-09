<script>
	//nested-tabs js
$(document).ready(function() {
	
 $('.nav-tabs a:first').tab('show');
	$("ul.nav-tabs a").click(function (e) {
      e.preventDefault();
     $(this).tab('show');

        var companypri = $(this).attr('href')+'_companypri';

         $('.companypri').removeClass('active');
          $(companypri).addClass('active');
            
			if(companypri.trim() == '#company_roles_companypri'){
                $('#Sales_Person_companypri').addClass('active');
			}
        


});
	//parentCheckBox click
	$(".parentCheckBox").click( function() {
		var disabled=true;
		if($(this).is(':checked')){ disabled=false; }
		$(this).parents('.priv_block').find('.priv_block_content input.childCheckBox').prop('disabled', disabled);
		$(this).parents('.priv_block').find('.priv_block_content input.childCheckBox').prop('checked', this.checked);
		var permissionValue = 'no';
		if($(this).is(':checked') == true){ permissionValue = 'yes'; }
		$(this).parents('.priv_block').find('.HiddenchildCheckBox').attr('value', permissionValue);
	});
	
	//childCheckBox click
	$('.childCheckBox').click( function() {
		var flag = false;
		parentpermissionValue = 'no';
		$(this).parents('div:eq(0)').find('.childCheckBox').each(function() {
			if (this.checked == true){ 
				flag = true;
				parentpermissionValue = 'yes';
			}	
		});
		$(this).parents('div:eq(0)').find('.parentCheckBox').attr('checked', flag);
		$(this).parents('div:eq(0)').find('.parentHiddenCheckBox').attr('value', parentpermissionValue);
	});
	// parentCheckBoxCompanyRole 
	$(".parentCheckBoxCompanyRole").click(function() {
		var disabled=true;
		if($(this).is(':checked')){ disabled=false; }
		$(this).parents('.priv_block').find('.priv_block_content input.childCheckBoxCompanyRole').prop('disabled', disabled);
		$(this).parents('.priv_block').find('.priv_block_content input.childCheckBoxCompanyRole').prop('checked', this.checked);
		var permissionValue = 'no';
		if($(this).is(':checked') == true){ permissionValue = 'yes'; }
		$(this).parents('.priv_block').find('.HiddenchildCheckBoxCompanyRole').attr('value', permissionValue);
	});
	
	//childCheckBoxCompanyRole click
	$('.childCheckBoxCompanyRole').click(function() {
		var disabled=true;
		if($(this).is(':checked')){ disabled=false; }
		$(this).parents('.priv_block').find('.priv_block_content input.childCheckBox').prop('disabled', disabled);
		var flag = false;
		parentpermissionValue = 'no';
		$(this).parents('div:eq(0)').find('.childCheckBoxCompanyRole').each( function() {
			if (this.checked == true){
				flag = true;
				parentpermissionValue = 'yes';
			}	
		});
		$(this).parents('div:eq(0)').find('.parentCheckBoxCompanyRole').attr('checked', flag);
		$(this).parents('div:eq(0)').find('.parentHiddenCheckBoxCompanyRole').attr('value', parentpermissionValue);
	});
	
	//datatables
	$('#vendorpagetopDatatables').DataTable({
		"pageLength": dataTablePaginateLimit,
		"bLengthChange": false,
		"bFilter": false,
		"bInfo": false,
		"bAutoWidth": false,
		"language": { "paginate": { "previous": "Prev" } },
		"fnDrawCallback": function(oSettings) {
			if ($('#vendorpagetopDatatables tr').length < dataTablePaginateLimit) { $('#vendorpagetopDatatables_paginate').hide();}
		}
	});	
});

//checkRolePermission
function checkRolePermission(CheckBoxArg){
	var TargetID = $(CheckBoxArg).attr("data-id");
	if($(CheckBoxArg).is(':checked')){
		$("#"+TargetID).val("yes");			
	}else{
		$("#"+TargetID).val("no");
	}  
}

//changePermission
function changePermission(user_id,role_id,category_id,showScreen,compid){	
	$.ajax({
		type: "POST",
		url:  "<?php echo site_url('privileges/changeuserpermission');?>",
		data: {user_id : user_id,role_id:role_id,category_id:category_id,showScreen:showScreen,Company_id:compid},	
		success: function(resp){
			$('#myModal_1').html(resp).modal();	
			$('.modal-dialog').css('width', '1000px');
		}	
	});
}
function changeKeyPermission(CompanyKeyID,from_user_id,to_user_id,role_id){	
console.log(CompanyKeyID);
console.log(from_user_id);
console.log(to_user_id);
console.log(role_id);
	$.ajax({
		type: "POST",
		url:  "<?php echo site_url('cards/change_key_permission');?>",
		data: {CompanyKeyID : CompanyKeyID,from_user_id:from_user_id,to_user_id:to_user_id,role_id:role_id},	
		success: function(resp){
			//console.log(resp);
			$('#loading-jobcapper').fadeOut();
			$('#myModal_1').html(resp).modal('show');	
			//$('.modal-dialog').css('width', '1000px');
			
			$('#ChangePermissionAddSave,#ChangePermissionAddSave_foot').click( function() {
			
		
      		$.ajax({   	type: "POST",
          				url:  "<?php echo site_url('cards/save_change_key_permission');?>",
          				data: $("#change_key_permission_form").serialize(),
          				dataType: "json",					
          				success: function(data){  
							console.log(data);	
          					  
          				}
          		});
			//$('#myModal_1').modal('hide');
      		
			});
			
		},
    fail: function(xhr, textStatus, errorThrown){
       alert(errorThrown);
    }	
	});
}
function changePermission_old_old(user_id,role_id,category_id,showScreen,compid){	
	$.ajax({
		type: "POST",
		url:  "<?php echo site_url('cards/role_permission');?>",
		data: {user_id : user_id,role_id:role_id,category_id:category_id,showScreen:showScreen,Company_id:compid},	
		success: function(resp){
			$('#myModal_1').html(resp).modal();	
			$('.modal-dialog').css('width', '1000px');
		}	
	});
}
//changePermission for default custom and vise versa
function changeitdefault(recid,companyid,userid){

	$.ajax({
		type: "POST",
		url:  "<?php echo site_url('privileges/reset_default_permission/');?>/"+recid+"?companyid="+companyid+"&userid="+userid,
		data: {},	
		success: function(resp){
			
		}	
	});
										
}

//changeDefaultPermission
function changeDefaultPermission(user_id,role_id,category_id,DefaultButton, PermissionButton){
	$.ajax({
		type: "POST",
		url:  "<?php echo site_url('privileges/change_default_permission');?>",
		data: {user_id : user_id,role_id:role_id,category_id:category_id},	
		success: function(resp){
			$('#myModal_1').html(resp).modal();	
			$('.modal-dialog').css('width', '1000px');
		}	
	});
}

//changeCompany
function changeCompany(user_id,company_id){
	$('#ChangeUserCompany').css('border-color','');	
	$('#Company_user_id').val(user_id);	
	$('#ChangeUserCompany').find("option").filter(function(){	
		return ( ($(this).val() == company_id) )
	}).prop('selected', true);
}

//changeCategory
function changeCategory(user_id,category_id){	
	$('#ChangeUserCategory').css('border-color','');
	$('#category_user_id').val(user_id);
	$('#ChangeUserCategory').find("option").filter(function(){	
	return ( ($(this).val() == category_id) )		}).prop('selected', true);
}

//changeCompanyRole
function changeCompanyRole(user_id){
	$.ajax({
		type: "POST",
		url:  "<?php echo site_url('privileges/getUserCompanyRole');?>",
		data: {user_id : user_id},	
		success: function(resp){
			$('#myModal_5').html(resp).modal();	
		}	
	});
}

//changetype
function changetype(user_id,UserRole_id){
	$('#ChangeUserRole').css('border-color','');
	$('#type_user_id').val(user_id);
	$('#ChangeUserRole').find("option").filter(function(){		
		return ( ($(this).val() == UserRole_id) );		
	}).prop('selected', true);
}


//ChangeUserCompanyRole
function ChangeUserCompanyRole(person_id, company_role_user_id,companyroleid, CompanyKeyID){
$.ajax({
		type: "POST",
			url:  "<?php echo site_url('privileges/changeCompanyRole');?>",
			data: {person_id : person_id,user_id : company_role_user_id,user_company_role:companyroleid,CompanyKeyID:CompanyKeyID},
			dataType: "json",					
			success: function(data){ 
				if(data == true){
					return true;
				} 
			}
	});
				
}

//ajaxindicatorstart
function ajaxindicatorstart(text)	{	
	if(jQuery('body').find('#resultLoading').attr('id') != 'resultLoading'){
		jQuery('body').append('<div id="resultLoading" style="display:none"><div><img src="<?php echo SITE_THEME;?>default/assets/img/ajax-loader.gif"><div>'+text+'</div></div><div class="bg"></div></div>');		
	}		
	jQuery('#resultLoading').css({'width':'100%','height':'100%','position':'fixed','z-index':'10000000','top':'0','left':'0','right':'0','bottom':'0','margin':'auto'});					
	jQuery('#resultLoading .bg').css({'background':'#000000','opacity':'0.7','width':'100%','height':'100%','position':'absolute','top':'0'});
	jQuery('#resultLoading>div:first').css({'width': '250px','height':'75px','text-align': 'center','position': 'fixed','top':'0','left':'0','right':'0','bottom':'0','margin':'auto','font-size':'16px','z-index':'10','color':'#ffffff'});	 
	jQuery('#resultLoading .bg').height('100%');
	jQuery('#resultLoading').fadeIn(300);	    
	jQuery('body').css('cursor', 'wait');	
}

//ajaxindicatorstart
function ajaxindicatorstop(){	
	jQuery('#resultLoading .bg').height('100%');
	jQuery('#resultLoading').fadeOut(300);	
	jQuery('body').css('cursor', 'default');
}  
jQuery(document).ajaxStart(function () { 
	ajaxindicatorstart('loading data.. please wait..');  
}).ajaxStop(function () {
	ajaxindicatorstop(); 
}); 
</script>

<?php 	
$checksystem   = false;	
$checkcategory = false;	
$checkcompany  = false;	
$checkuser     = false;
$checkcompanyprivileges = false;
$PrivilegesSystem   = check_privileges('system-privileges');
$PrivilegesCategory = check_privileges('category-privileges');
$PrivilegesCompany  = check_privileges('company-privileges');
$PrivilegesUser     = check_privileges('user-privileges');	

if($this->input->post('privileges_type')=='system'){ $checksystem = true;	}
elseif($this->input->post('privileges_type')=='category'){ $checkcategory = true; }	
elseif($this->input->post('privileges_type')=='company'){ $checkcompany  = true; }
elseif($this->input->post('privileges_type')=='user'){ $checkuser = true; }
elseif($this->input->get('usersection')=='yes'){ $checkuser = true; }
elseif($this->input->post('privileges_type')=='company-privileges'){ $checkcompanyprivileges = true; }
else {
	if($PrivilegesSystem==true){ $checksystem = true; }
	elseif($PrivilegesCategory==true){	$checkcategory = true; }
	elseif($PrivilegesCompany==true){	$checkcompany = true; }
	else{ $checkuser = true; }
}
?>
<div id="vendorpage">
	<div class="container text-center" id="rtabs">
		<ul class="nav nav-tabs"><?php 
			if($PrivilegesSystem==true) { ?>
				<li class="nav-item active"><a href="#system_privileges_tab">System Privileges </a></li><?php 
			} 					
			if($PrivilegesCategory==true) { ?>
				<li class="nav-item"><a href="#company_roles">Company Roles</a></li><?php 
			}
							 
			if($PrivilegesUser==true) { ?>
				<li class="nav-item"><a href="#user_privileges">User Privileges</a></li><?php 
			} ?>
		</ul>

		<div class="panel-container tab-content"><?php 
			if($PrivilegesSystem==true) { ?>
				<div id="system_privileges_tab" role="tabpanel" class="tab-pane active">
					<div class="fiels">
						<form name="myform" id="sysPrev" action="" method="post" >
							<input type="hidden" name="privileges_type" value="system">
							<h1 class="sub_heading_priv">System Privileges</h1>
							<!--system privileges tabs-->
							<ul id="tabs1" class="nav nav-tabs"><?php 
							    $tab1 = 0;
								foreach($user_role as  $role ) {
									if($role['ID']!=USER_ROLE_ADMINISTRATOR){
										$get_user_role_permission = get_user_role_permission($role['ID']);?>
										<li class="nav-item <?php if($tab1 == 1){ echo 'active';}?>"><a href="#<?php echo str_replace(" ","_",$role['Name']);?>"><?php echo $role['Name'];?></a></li><?php 
									}  
							$tab1++;	} ?>
							</ul>
							<?php
							
							if(isset($_GET["debug"]) && $_GET["debug"]=='yes' ){
								echo "DEBUG ";
							echo '<pre>';
							echo '<strong>User Role</strong><br />';
							print_r($user_role);
							echo '<strong>User Role Privileges</strong><br />';
							print_r($user_role_privileges);
							echo '<strong>Categories</strong><br />';
							print_r($categories);
							
							echo '<strong>System Privileges</strong><br />';
							print_r($system_privileges);
							echo '<strong>Companies Role</strong><br />';
							print_r($companiesRole);
							echo '<strong>Company Permisssion</strong><br />';
							print_r($company_permisssion);
							
							echo '</pre>';
							}
							echo $_GET["debug"];
							?>
							
							<!--system privileges tabs end -->
							<?php 
							###################### System privileges content ################################# ?>
							<div class="panel-container inner-panel-container tab-content"><?php 
							      $tab1 = 0;
								foreach($user_role as  $role ) {
									if($role['ID']!=USER_ROLE_ADMINISTRATOR){  
										$get_user_role_permission = get_user_role_permission($role['ID']);?>
										<div id="<?php echo str_replace(" ","_",$role['Name']);?>"  role="tabpanel" class="tab-pane <?php if($tab1 == 1){ echo 'active';}?>">
											<div class="row"><?php
												$chkSP=0;
												
												
												foreach($system_privileges as  $skey=>$svalue ) {
													$parent_permission_name = str_replace(" ","-",strtolower($skey));
													if(check_privileges($parent_permission_name)==true){ ?>
														<div class="priv_block">
															<h2><?php 
																if(array_key_exists($parent_permission_name,$get_user_role_permission)){
																	if($_GET['debugp']==1){
																		pr($get_user_role_permission);
																	}
																	$checked=($get_user_role_permission[$parent_permission_name])?'checked':'';
																	$checkedValue=($get_user_role_permission[$parent_permission_name])?'yes':'no';
																	$childCheckboxDisabled=($checked!='checked')?'disabled':'';
																	
																}?>
																<div class="onoffswitch">
																	<input id="systemonoffswitch_<?php echo $role['ID']?>_<?php echo $chkSP?>" type="checkbox" <?php echo $checked ?> onclick="checkRolePermission(this)" data-id="system-<?php echo $parent_permission_name;?>--<?php echo $role['ID'];?>" class="parentCheckBox onoffswitch-checkbox" name="onoffswitch">
																	<label for="systemonoffswitch_<?php echo $role['ID']?>_<?php echo $chkSP?>" class="onoffswitch-label"> <span class="onoffswitch-inner"></span> <span class="onoffswitch-switch"></span> </label>
																	<input type="hidden" name="Parent_Permission[<?php echo $role['ID'];?>][<?php echo $parent_permission_name;?>]"  id="system-<?php echo $parent_permission_name;?>--<?php echo $role['ID'];?>" class="parentHiddenCheckBox" value="<?php echo $checkedValue?>">
																</div><?php echo $skey;?>
															</h2>
															<div class="priv_block_content"><?php 
																foreach($svalue as $key =>$value){
																	if(check_privileges($value['Name'])==true){
																		if(array_key_exists($value['Name'],$get_user_role_permission)){
																			$checkedchild=($get_user_role_permission[$value['Name']] && $childCheckboxDisabled=='')?'checked':'';
																			$checkedchildValue=($get_user_role_permission[$value['Name']])?'yes':'no';
																		}
																		if($value['Name']!="") { ?>
																			<input type="checkbox" class="childCheckBox" value='<?php echo $value['Name'];?>' <?php  echo $checkedchild;?> onclick="checkRolePermission(this)" data-id="<?php echo $value['Name'];?>--<?php echo $role['ID'];?>" <?php echo $childCheckboxDisabled?>><?php 
																			echo $value['Label'];?><br>
																			<input type="hidden" name="Permission[<?php echo $role['ID'];?>][<?php echo $value['Name'];?>]"  id="<?php echo $value['Name'];?>--<?php echo $role['ID'];?>" class="HiddenchildCheckBox" value="<?php echo $checkedchildValue?>"><?php 
																		} 
																	} 
																}?>
															</div>
														</div><?php 
													} $chkSP++; 
												} ?>
											</div>
										</div><?php 
									} 
								$tab1++; } ?>
							</div><?php 
							###################### System privileges content end ################################# ?>
							<div class="add_deletestep col-md-100 advance-search" style="clear:both;">
								<input type="submit" name="submit" value="Update" class="btn btn-action greenbtn">
							</div>
						</form>
					</div>
				</div><?php 
			} 
			if($PrivilegesCategory==true) { 
			$UserRoleID = $this->session->userdata('UserRoleID');
			$userrolepermission = get_user_role_permission($UserRoleID);
			
			?>
				<div id="company_roles" role="tabpanel" class="tab-pane">
					<div class="fiels">
						<form name="myform" action="" method="post" >
							<input type="hidden" name="privileges_type" value="company">
							<h1 class="sub_heading_priv">Company Roles</h1>
							<!--Company Roles tabs-->
							<ul id="tabs2" class="nav nav-tabs">
								<?php 
								foreach($companiesRole as  $Key=>$company_role ) {
									$get_company_role_permission = get_company_role_permission($company_role['ID']);?>
									<li class="nav-item <?php if($Key == 0){ echo 'active';}?> "><a href="#<?php echo str_replace(" ","_",$company_role['Name']);?>"><?php echo $company_role['Name'];?></a></li><?php   
								 } ?>
							</ul><!--Company Roles tabs end --> 
							<!--Company Roles tabs content-->
							<div class="panel-container inner-panel-container tab-content">
								<?php  $tab2 = 1; foreach($companiesRole as  $company_role ) {
									$get_company_role_permission = get_company_role_permission($company_role['ID'],$this->session->userdata('CompanyID'));
									if(empty($get_company_role_permission)){
										$get_company_role_permission= get_company_role_permission($company_role['ID'],1);
									}
									//pr($get_company_role_permission);
									?>
									<div id="<?php echo str_replace(" ","_",$company_role['Name']);?>"   role="tabpanel" class="tab-pane  <?php if($tab2 == 1){ echo 'active';}?> ">
										<div class="row"><?php $chkCR=0;
										//pr($system_privileges);
										
											foreach($system_privileges as  $skey=>$svalue ) {
												$company_parent_permission_name = str_replace(" ","-",strtolower($skey));
												$checked = '';
												$checkedValue = 'no';
												//$userrolepermission[str_replace('_page','',$company_parent_permission_name)] &&  || $UserRoleID == USER_ROLE_ADMINISTRATOR 
												
												if(check_privileges($company_parent_permission_name)==true){ ?>
													<div class="priv_block">
														<h2><?php 
															if(array_key_exists($company_parent_permission_name,$get_company_role_permission)){
																if($_GET['debugp']==1){
																	pr($get_company_role_permission);
																}
																
																
																$checked=($get_company_role_permission[$company_parent_permission_name])?'checked':'';
																$checkedValue=($get_company_role_permission[$company_parent_permission_name])?'yes':'no';
																$childCheckboxDisabled=($checked!='checked')?'disabled':'';
															}?>
															<div class="onoffswitch">
															<?php //echo $get_company_role_permission[$company_parent_permission_name];?>
																<input  id="companiesRoleonoffswitch_<?php echo $company_role['ID'];?>_<?php echo $chkCR?>" type="checkbox" <?php  echo $checked; ?> onclick="checkRolePermission(this)" data-id="companyrole-<?php echo $company_parent_permission_name;?>--<?php echo $company_role['ID'];?>" class="parentCheckBoxCompanyRole onoffswitch-checkbox" name="onoffswitch">
																<label for="companiesRoleonoffswitch_<?php echo $company_role['ID'];?>_<?php echo $chkCR?>" class="onoffswitch-label"> <span class="onoffswitch-inner"></span> <span class="onoffswitch-switch"></span> </label>
																<input type="hidden" name="Company_Parent_Permission[<?php echo $company_role['ID'];?>][<?php echo $company_parent_permission_name;?>]"  id="companyrole-<?php echo $company_parent_permission_name;?>--<?php echo $company_role['ID'];?>" class="parentHiddenCheckBoxCompanyRole" value="<?php echo $checkedValue?>">
															</div>

															 <?php 
                                                               if($skey=='Company Settings Page'){
                                                                  echo 'Company Privileges';
                                                               }else{
                                                               	echo $skey;
                                                               }
															
															//echo $get_company_role_permission[$company_parent_permission_name];
															?>
															
														</h2>
														<div class="priv_block_content"><?php 
															foreach($svalue as $key =>$value){
															$checkedchild = '';
															$checkedchildValue = 'no';
																if(check_privileges($value['Name'])==true){

																	if(array_key_exists($value['Name'],$get_company_role_permission)){

																		$checkedchild=($get_company_role_permission[$value['Name']] && $childCheckboxDisabled=='')?'checked':'';

																		$checkedchildValue=($get_company_role_permission[$value['Name']])?'yes':'no';
																	}
																	if($value['Name']!="") { ?>
																		<input type="checkbox"  value='<?php echo $value['Name'];?>' <?php echo $checkedchild?> onclick="checkRolePermission(this)" data-id="companyrole-<?php echo $value['Name'];?>--<?php echo $company_role['ID'];?>" class="childCheckBoxCompanyRole" <?php echo $childCheckboxDisabled?>><?php 
																		echo $value['Label'];?><br>
																		<input type="hidden" name="Permission[<?php echo $company_role['ID'];?>][<?php echo $value['Name'];?>]"  id="companyrole-<?php echo $value['Name'];?>--<?php echo $company_role['ID'];?>" class="HiddenchildCheckBoxCompanyRole" value="<?php echo $checkedchildValue?>"><?php 
																	} 
																} 
															}?>
														</div>
													</div><?php 
												} 
												$chkCR++; 
											} ?>
										</div>
									</div><?php  
								$tab2++; } ?>
							</div>
							<!--Company Roles tabs content end-->
							<div class="add_deletestep col-md-100 advance-search" style="clear:both;">
								<input type="submit" name="submit" value="Update" class="btn btn-action greenbtn">
							</div>
						</form>
					</div>
				
     

     

				</div>
                


				<?php 
			} 
			
			if($PrivilegesUser==true) { ?>
				<div id="user_privileges" role="tabpanel" class="tab-pane">
					<div class="tab-pane  <?php if( ($this->input->post('privileges_type')=='user') || $checkuser == true) { ?> active <?php } ?>">
						<div class="fiels" style="width:90%">
							<h1 class="sub_heading_priv">User Privileges</h1><?php 
							###################### Start Users Records ################################# ?>
							<div class="">
								<div class="table-responsive" style="width:100%">
									<div>
										<?php echo '<p class="succeess" style="padding-top:0;">' .$this->session->flashdata('message').'</p>'; ?>
									</div>
									<!---MOdible table start-------->
									<div class="mobile_only_table mobile_accordian" id="vendorpagetop">
										<div class="table_head_parent">
											<div class="table_row txtalighright">
												<div class="table_head">Email</div>
												<div class="table_head">First Name</div>
												<div class="table_head">Last Name</div>
												<div class="table_head">Company</div>
												<div class="table_head">Type</div>
												<div class="table_head">Company Role</div>
												<div class="table_head">Date Added</div>
												<div class="table_head">Action</div>
											</div>
										</div>
										<div class="table_data_parent">
											<div class="accordion"><?php
									
												if(isset($userRecords) && $userRecords!="") {	
													foreach($userRecords as $record){ ?>
														<h3><span><?php echo $record['Username'];?></span></h3>
															<div class="table_row">
																<div class="table_data" scope="row"><?php echo $record['Username'];?></div>
																	<div class="table_data" scope="row"><?php echo $record['Username'];?></div>
																		<div class="table_data" scope="row"><?php echo $record['Username'];?></div>
																<div class="table_data" scope="row" id="company<?=$record['ID']?>"><?php echo $record['CompanyName'];?> <a href="#" onclick="changeCompany('<?php echo $record['ID'];?>','<?php echo $record['CompanyID'];?>')" id="row_modal_2" class="open-AddDialog" data-id="ChangeCompany" data-toggle="modal" data-target="#myModal_2">Change Company</a></div>
																<div class="table_data" scope="row" id="usertype<?=$record['ID']?>"><?php echo $record['UserRole'];?> <a href="#" onclick="changetype('<?php echo $record['ID'];?>','<?php echo $record['UserRoleID'];?>')" id="row_modal_3"  class="open-AddDialog" data-id="changetype" data-toggle="modal" data-target="#myModal_3">Change Type</a></div>
																<div class="table_data" scope="row" id="companyrole<?=$record['UserID']?>"><?php echo $record['companyUserRoleName'];?> <a href="#" onclick="changeCompanyRole('<?php echo $record['UserID'];?>')" id="row_modal_5" class="open-AddDialog" data-id="changeCompanyRole" data-toggle="modal" data-target="#myModal_5">Change Company Role</a></div>
																<div class="table_data"><?php echo mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?></div>
																<div class="table_data"><?php   $selectedCustomPrivialges = '';
																	$customPrivilages = getCompanyUserPermission($record['CompanyID'],$record['UserID']);
																	$showScreen = "default";
																	if($customPrivilages!="0" && $customPrivilages!=""){				  $selectedCustomPrivialges = 'checked="checked"';
																		$showScreen = "custom";
																	} ?>
																	<a href="#" onclick="changePermission('<?php echo $record['ID'];?>','<?php echo $record['UserRoleID'];?>','<?php echo $record['CategoryID'];?>','<?php echo $showScreen;?>','<?php echo $record['CompanyID'];  ?>')" id="row_modal_1"  class="open-AddDialog permissionbtn" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Permissions </a> &nbsp;
																	<div class="material-switch pull-left">
																		<input type="checkbox" name="someSwitchOption001<?php echo $record['ID'];?>" id="someSwitchOptionInfo<?php echo $record['ID'];?>"  <?php echo $selectedCustomPrivialges;?>>
																		<label class="label-info" for="someSwitchOptionInfo<?php echo $record['ID'];?>" ></label>
																	</div>
																	<div class="clear"></div>
																</div>
															</div><?php 
														} 
													}else { ?>
														<h3>No data found</h3>
														<div class="no_data_found table_row">
															<div class="table_data">No Records found in database </div>
														</div><?php 
													} ?>
											</div>
										</div>
									</div>
									<!---MOdible table end-------->
									<table class="priv_table desktop_table" id="vendorpagetopDatatables">
										<thead>
											<tr class="txtalighright">
												
												<th>First Name</th>
												<th>Last Name</th>
												<th>Email</th>
												<th>Company</th>
												<th>Type</th>
												<!--<th>Category</th>-->
												<th>Company Role</th>
												<th>Date Added</th>
												<th>Action</th>
											</tr>
										</thead><tbody><?php
										//pr($userRecords);
										if(isset($userRecords) && $userRecords!="") {
											foreach($userRecords as $record){ //$record['ID'].
											
											?>
												<tr>
													
													<td scope="row"><?php echo $record['FirstName'];?></td>
													<td scope="row"><?php echo $record['LastName'];?></td>
													<td scope="row"><?php echo $record['Username'];?></td>
													<td scope="row" id="company<?=$record['ID']?>"><?php echo $record['CompanyName'];?><br>
														<?php /* <a href="#" onclick="changeCompany('<?php echo $record['ID'];?>','<?php echo $record['CompanyID'];?>')" id="row_modal_2" class="open-AddDialog" data-id="ChangeCompany" data-toggle="modal" data-target="#myModal_2">Change Company</a> */ ?>
													</td>
													<td scope="row" id="usertype<?=$record['ID']?>"><?php echo $record['UserRole'];?> <br>
														<?php /* <a href="#" onclick="changetype('<?php echo $record['ID'];?>','<?php echo $record['UserRoleID'];?>')" id="row_modal_3"  class="open-AddDialog" data-id="changetype" data-toggle="modal" data-target="#myModal_3">Change Type</a>  */ ?>
													</td>
													<td scope="row" id="companyrole<?=$record['UserID']?>"><?php //echo $record['companyUserRoleName'];?> <br>
														 <?php /* <a href="#" onclick="changeCompanyRole('<?php echo $record['UserID'];?>')" id="row_modal_5" class="open-AddDialog" data-id="changeCompanyRole" data-toggle="modal" data-target="#myModal_5">Change Company Role</a> 
														
				person_id	
659
user_id	
292
user_company_role	
2										 */ 

//pr($record);
?>


			<select class="form-control" name="UserCompanyRoleID" id="UserCompanyRoleID" onchange="ChangeUserCompanyRole('<?php echo $record['PersonID'];?>', '<?php echo $record['CompanyPersonRole']?>', this.value,'<?php echo $record['CompanyKeyID']?>')" >
              <option value="" >Select Company Role</option>
              <?php
									
			foreach($companiesRole as $record1) {
				$selected ='';
					if($record1['ID'] == $record['CompanyPersonRole']){
						$selected ="selected='selected'";
					}
									
                ?>
              <option value="<?php echo $record1['ID'];?>" <?php echo $selected ; ?> ><?php echo $record1['Label'];?> </option>
              <?php } ?>
            </select>
														
														
													</td>
													<td class="text-success"><?php echo mdate($this->config->item('dateFormatString'),strtotime($record['CreatedAt']));?>
													</td>
													<td style="vertical-align: middle;" class="text-muted"><?php   						  	$selectedCustomPrivialges = '';
														//$customPrivilages = getCompanyUserPermission($record['CompanyID'],$record['UserID']);
														$customPrivilages = gerDefaultUserPermission($record['ID']);
														$showScreen = "default";
														if($customPrivilages!="0" && $customPrivilages!=""){			
															$selectedCustomPrivialges = 'checked="checked"';
															$showScreen = "custom";
														} 
														
														
														?>
														
														<?php /*<a href="#" onclick="changePermission('<?php echo $record['ID'];?>','<?php echo $record['UserRoleID'];?>','<?php echo $record['CategoryID'];?>','<?php echo $showScreen;?>','<?php echo $record['CompanyID'];  ?>')" id="row_modal_1"  class="open-AddDialog permissionbtn" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Permissions </a> &nbsp;*/?>
														<a href="#" onclick="changeKeyPermission('<?php echo $record['CompanyKeyID'];?>','<?php echo $this->session->userdata("user_id");?>','<?php echo $record['IssuedTo'];?>','<?php echo $record['CompanyPersonRole'];?>')" id="row_modal_1"  class="open-AddDialog permissionbtn" data-id="InsuranceAdjustor" data-toggle="modal" data-target="#myModal_1">Permissions </a> &nbsp;
														
														
														<div class="material-switch pull-left">
														
														
														
															<input onclick="changeitdefault('<?php echo $record['ID'];?>','<?php echo $record['CompanyID'];?>', '<?php echo $record['UserID'];?>')" type="checkbox" name="someSwitchOption001<?php echo $record['ID'];?>" id="someSwitchOptionInfo<?php echo $record['ID'];?>"  <?php echo $selectedCustomPrivialges;?>>
															<label class="label-info" for="someSwitchOptionInfo<?php echo $record['ID'];?>" ></label>
														</div>
													</td>
												</tr><?php 
											} 
										} ?>
									</tbody>
								</table>
								<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
								<div class="modal fade" id="myModal_5" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div><?php 
								include 'change_company.php';
								include 'change_type.php' ?>
							  </div>
							</div><?php 
							###################### End Users Records ################################# ?>
						</div>
					</div><?php 
			} ?>
		</div>
	 </div>
	</div>
</div>
