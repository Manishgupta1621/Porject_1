<script>
function checkRolePermission(CheckBoxArg){
	var TargetID = $(CheckBoxArg).attr("data-id");
	if($(CheckBoxArg).is(':checked')){
		$("#"+TargetID).val("yes");			
	}else{
		$("#"+TargetID).val("no");
	}  
}
$(function(){
	$('div#userprivileges div.priv_block').each(function(){
		console.log($(this).find('.priv_block_content input.childCheckBoxUser').is(':checked'));
		var childCheckbox=$(this).find('.priv_block_content input.childCheckBoxUser').is(':checked');
		if(childCheckbox==true){
			$(this).find('.priv_block_content').prev('h2').find('div.onoffswitch input.parentCheckBoxUser').prop('checked',true);
		}
	});
});
	
$(document).ready(function() {
    //Checking User 
    $(".parentCheckBoxUser").click(function() {
        var disabled=true;
		if($(this).is(':checked')){ disabled=false; }
		$(this).parents('.priv_block').find('.priv_block_content input.childCheckBoxUser').prop('disabled', disabled);
		$(this).parents('.priv_block').find('.priv_block_content input.childCheckBoxUser').prop('checked', this.checked);
		var permissionValue = 'no';
		if($(this).is(':checked') == true){ permissionValue = 'yes'; }
		$(this).parents('.priv_block').find('.HiddenchildCheckBoxUser').attr('value', permissionValue);
    });
		
	$('.childCheckBoxUser').click(function() {
         var flag = false;
		parentpermissionValue = 'no';
        $(this).parents('div:eq(0)').find('.childCheckBoxUser').each(function() {
	        if (this.checked == true){
	            flag = true;
				parentpermissionValue = 'yes';
			}	
								
	    });
		
		
		$(this).parents('div:eq(0)').find('.parentCheckBoxUser').prop('checked', flag);
		$(this).parents('div:eq(0)').find('.parentHiddenCheckBoxUser').attr('value', parentpermissionValue);
	});
});

function setPermission(val){
	$("#permission_type_user").val(val)
}
</script>
<div class="modal-dialog">
<form name="myform" action="" method="post">
<input type="hidden" name="privileges_type" value="user">

<input type="hidden" name="user_id" value="<?php echo $user_id;?>"> 
<input type="hidden" name="CompanyUserId" value="<?php echo $companyUserID['ID']?>">
		<div class="modal-content">
			<!-- <div class="modal-header">
			<button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h3>Permissions</h3>
        
        </div>-->
       <div class="modal-header">
       <button type="button" class="close close_custom" data-dismiss="modal" aria-hidden="true">×</button>
        <h3> Permissions</h3>
        <div class="col-md-100 small_row_release">
          <div class="row">
            <div class="col-md-50 col-sm-50 col-xs-100 text-left top-margin">
            
            <img class="key_img" src="https://jobcapper.com/beta/themes/default/assets/img/give-key.png">
            
              <p class="regular_font privilege_com" id='user_privi_compname'><strong>Company Name:</strong><<?php echo $compname[0]['Name']; ?></p>
              <p class="regular_font privilege_com" id='user_privi_personename'><strong>Person Name:</strong><?php echo $pername[0]['Username']; ?></p>
              <input type="hidden" id="company_id" value="3" name="company_id">
             </div>
          </div>
          <!--<div class="col-md-30 business-card-give-key-symbol"></div>--> 
        </div>
        <div class="clear"></div>
      </div>
        
        <?php  //pr($finance_account); ?>
    <div class="modal-body">
        <div class="tabbable"> <!-- Only required for left/right tabs -->
        <ul class="nav nav-tabs">
        <li <?php if($showScreen=='custom') { ?>class="active" <?php } ?>><a href="#tab1" data-toggle="tab" onclick="setPermission('custom');">Custom Permissions</a></li>
        <li <?php if($showScreen=='default') { ?>class="active" <?php } ?> ><a href="#tab2" data-toggle="tab" onclick="setPermission('default');">Default Permissions</a></li>
        </ul>
        <div class="tab-content">
        <div class="tab-pane <?php if($showScreen=='custom') { ?> active <?php } ?>" id="tab1">
			
            <div class="">
				<div class="col-md-100 col-md-offset-0 col-sm-offset-2" id='userprivileges'>
					
					
						<?php
						$ick=0;
						//pr($privileges); die();
						$UserRoleID = $this->session->userdata('UserRoleID');
						$userrolepermission = get_user_role_permission($UserRoleID);
						$company_role_permisssion = get_company_role_permission($CompanyRoleID,$this->session->userdata('CompanyID'));
		
							foreach($privileges as  $ukey=>$uvalue ) {							
								$hiddenValue = '';
								$checked='';
								$childCheckboxDisabled='';
								/* if($DefaultUserPermission==0){
									$parent_user_permission_name = str_replace(" ","-",strtolower($ukey));
									$get_company_user_permission = get_default_permission_user($CompanyRoleID,$UserRoleID);
								}else{ */
									
									$parent_user_permission_name = str_replace(" ","-",strtolower($ukey));
									$get_company_user_permission = get_company_user_permission($companyUserID['ID'],$CompanyRoleID,$UserRoleID);
									
									//pr($get_company_user_permission);
									if($_GET['debugp']==1){ 
									//pr($get_company_user_permission);die; 
									}
								/* } */
								
								
								//$userprivilegeskey = trim(str_replace("page","",strtolower($ukey)));
								$userprivilegeskey = strtolower($ukey);
								/*  pr($ukey);
								pr($parent_user_permission_name);
								
								die();  */
								
								

								if(array_key_exists($parent_user_permission_name,$get_company_user_permission) ){
									$checked=($get_company_user_permission[$parent_user_permission_name])?'checked':'';
									$hiddenValue=($get_company_user_permission[$parent_user_permission_name])?'yes':'no';
									$childCheckboxDisabled=($checked!='checked')?'disabled':'';
									//echo $parent_user_permission_name.$checked;
														///for User type privileges
																		
									//$checked=($get_company_user_permission[$userprivilegeskey])?'checked':'';
									//$hiddenValue=($get_company_user_permission[$userprivilegeskey])?'yes':'no';
									//$childCheckboxDisabled=($checked!='checked')?'disabled':'';
									//echo $parent_user_permission_name . "#".$get_company_user_permission[$parent_user_permission_name]."<br>";
									
								}
								
								//pr($uvalue); //die();
								
								if(check_privileges($uvalue[0]['Name'])==true){
								
								//if(check_privileges($parent_user_permission_name)==true && $userrolepermission[$userprivilegeskey] ){
									echo '<div class="priv_block">';
										echo '<h2><div class="onoffswitch">';?>
										<input id="check_<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" type="checkbox"   onclick="checkRolePermission(this)" data-id="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" class="parentCheckBoxUser onoffswitch-checkbox" name='onoffswitch' <?php echo $checked; ?>>
										 <label class="onoffswitch-label" for="check_<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>"> <span class="onoffswitch-inner"></span> <span class="onoffswitch-switch"></span> </label>										
										<input type="hidden" name="Parent_User_Permission[<?php echo $user_id;?>][<?php echo $parent_user_permission_name;?>]"  id="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" value="<?php echo $hiddenValue; ?>" class="parentHiddenCheckBoxUser" >
										<?php echo '</div>'.$ukey.'</h2>';?>
										<div class='priv_block_content'>								
									<?php 									
									foreach($uvalue as $key =>$value){
										
										if($value['Name']!="") {
										$hiddenValue = '';
										$checkedchild='';
										if(array_key_exists($parent_user_permission_name,$get_company_user_permission)){
											$checkedchild=($get_company_user_permission[$value['Name']] && $childCheckboxDisabled=='')?'checked':'';
											$checkedchildValue=($get_company_user_permission[$value['Name']])?'yes':'no';
										}
										?>
									
										<input type="checkbox"  value='<?php echo $value['Name'];?>'  <?php echo $checkedchild;?> onclick="checkRolePermission(this)" data-id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" class="childCheckBoxUser" <?php echo $childCheckboxDisabled?>> <?php echo $value['Label'];?><br>
										
										<input type="hidden" name="Permission[<?php echo $user_id;?>][<?php echo $value['Name'];?>]"  id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" value="<?php echo $checkedchildValue;?>" class="HiddenchildCheckBoxUser" >
										
										<?php } }  ?>
										</div>	
										<?php echo "</div>";
											
											
										
										}
							//} 
							$ick++;
							}
									?>
			                 <!-------- For finance account-->		               
			               <div class="priv_block">
										<h2><div class="onoffswitch">									
										<input id='finance_acc_id_<?php echo $user_id ?>' type="checkbox" <?php if(!empty($finance_account)){ echo "checked"; }  ?> onclick="checkRolePermission(this)" data-id="finance-account--<?php echo $user_id;?>" class="parentCheckBoxUser onoffswitch-checkbox">
										 <label class="onoffswitch-label" for="finance_acc_id_<?php echo $user_id ?>"> <span class="onoffswitch-inner"></span> <span class="onoffswitch-switch"></span> </label>										
										<input type="hidden" name="Parent_User_Permission[<?php echo $user_id;?>][<?php echo "finance-account" ?>]"  id="finance-account--<?php echo $user_id;?>" value="" class="parentHiddenCheckBoxUser" >
										</div>	
								         Finance Accounts</h2>	
								         <div class='priv_block_content'>	
									<?php  foreach($accountList as $acckey=>$acclist){ 
											$hiddenValue = '';
										
										 ?>
									
										<input type="checkbox"  value='<?php echo $acclist['ID'] ?>' <?php if(!empty($finance_account)){ if(in_array($acclist['ID'],$finance_account)) { echo 'checked' ;} }  ?>  onclick="checkRolePermission(this)" data-id="companyuser-<?php echo $acclist['ID'];?>--<?php echo $user_id;?>" class="childCheckBoxUser">
										<?php echo $acclist['Name']; ?>
										<br>										
										<input type="hidden" name="Permission[<?php echo $user_id;?>][<?php echo $acclist['ID'];?>]"  id="companyuser-<?php echo $acclist['ID'];?>--<?php echo $user_id;?>" value="<?php if(!empty($finance_account)){ if(in_array($acclist['ID'],$finance_account)) { echo 'yes' ;} }  ?> " class="HiddenchildCheckBoxUser">
									<?php } ?>
									</div>
										</div>
			               <!----->
							</div>	
							
			</div>
            <div class="clear"></div>
			<div class="modal-footer">
			
			<a href="<?php echo site_url('privileges/reset_default_permission/'.$companyUserID['ID']);?>" class="btn blackbtn" >Reset to Default Permissions</a>
			
				<input class="btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">				
				<input class="btn greenbtn" type="submit" value="Save" id="QuickAddSave">
			</div>
        </div>
        <div class="tab-pane <?php if($showScreen=='default') { ?> active <?php } ?>" id="tab2">
		<input type="hidden" id ="permission_type_user" name="permission_type_user" value="<?php echo $showScreen;?>">
        	<div class="">
				<div class="col-md-100 col-md-offset-0 col-sm-offset-2">
						<?php 
						
							foreach($privileges as  $ukey=>$uvalue ) {
								$hiddenValue = '';
								$parent_user_permission_name = str_replace(" ","-",strtolower($ukey));
								$userprivilegeskey = trim(str_replace("page","",strtolower($ukey)));
								//$company_role_permisssion[$userprivilegeskey]
								if($company_role_permisssion[$parent_user_permission_name]){
								$get_company_user_permission = get_default_permission_user($CompanyRoleID,$UserRoleID);
								//in_array($parent_user_permission_name,$get_company_user_permission)
								//if(1) {
								$checked1 = 'checked';
								if(in_array($parent_user_permission_name,$get_company_user_permission)) { $checked1 = "checked";
								$hiddenValue = 'yes';
								} 
									echo '<div class="priv_block">';
										echo '<h2><div class="onoffswitch">'; ?> 
										<input id='<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>' type="checkbox" <?php echo $checked1;  ?> onclick="checkRolePermission(this)" data-id="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" class='onoffswitch-checkbox' name='onoffswitch' disabled >
										 <label class="onoffswitch-label" for="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>"> <span class="onoffswitch-inner"></span> <span class="onoffswitch-switch"></span> </label>
										<?php echo '</div>'.$ukey.'</h2>';?>
										<div class='priv_block_content'>	
									<?php 									
									foreach($uvalue as $key =>$value)
									{
										if($value['Name']!="") {
										$hiddenValue = '';
										?>
									
										<input type="checkbox"  value='<?php echo $value['Name'];?>'  <?php  if(in_array($value['Name'],$get_company_user_permission)) { echo "checked"; $hiddenValue = 'yes';} ?> onclick="checkRolePermission(this)" data-id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" disabled> <?php echo $value['Label'];?><br>
										
										<?php } }
										
										echo "</div></div>"; 
									//}
									
									}
									}
									
									?>			
					    <div class="col-md-100 col-md-offset-0 col-sm-offset-2">
									<div class="priv_block">
										<h2><div class="onoffswitch">
											<input id='finance_acc_id_<?php echo $user_id ?>' type="checkbox" <?php if(!empty($finance_account)){ echo "checked";} ?> onclick="checkRolePermission(this)" data-id="finance-account--<?php echo $user_id;?>"  class='onoffswitch-checkbox' name='onoffswitch' disabled >
										<label class="onoffswitch-label" for="finance_acc_id_<?php echo $user_id ?>"> <span class="onoffswitch-inner"></span> <span class="onoffswitch-switch"></span> </label>
										</div>Finance Accounts</h2>									
									
									<div class='priv_block_content'>						
									<?php  foreach($accountList as $acckey=>$acclist){  ?>
										<input type="checkbox"  value='<?php echo $acclist['ID'] ?>' <?php if(!empty($finance_account)){ if(in_array($acclist['ID'],$finance_account)) { echo 'checked' ;} }  ?>   onclick="checkRolePermission(this)" data-id="companyuser-<?php echo $acclist['ID'];?>--<?php echo $user_id;?>" disabled><?php echo $acclist['Name']; ?><br>
										<?php } ?>
										</div>
										</div>
							</div>
			</div>
            
             <div class="clear"></div>
				<div class="modal-footer">
			
			<a href="<?php echo site_url('privileges/reset_default_permission/'.$companyUserID['ID']);?>" class="btn blackbtn">Reset to Default Permissions</a>
			
				<input class="btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">				
				<input class="btn greenbtn" type="submit" value="Save" id="QuickAddSave">
			</div>
        </div>
        </div>
        </div>
   </div>
			
		  </div>
		  </form>
	</div>
