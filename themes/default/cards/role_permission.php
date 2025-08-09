<?php $user_id = $this->session->userdata('user_id');?>

<div class="tabbable">
<!-- Only required for left/right tabs -->
<ul class="nav nav-tabs">
  <li class="active"><a href="#tab1" data-toggle="tab">Custom Permissions</a></li>
  <li><a href="#tab2" data-toggle="tab">Default Permissions</a></li>
</ul>
<div class="tab-content">
<div class="tab-pane active" id="tab1">
  <?php 
  
  $company_role_permisssion = get_company_role_permission($CompanyRoleID,$this->session->userdata('CompanyID'));
  
  $company_user_permission = custom_company_key_role_permission($companykeyID);
 // pr($company_user_permission);
  $get_company_user_permission = get_company_role_permission($CompanyRoleID,$this->session->userdata('CompanyID'));
  if(empty($company_user_permission) || $CurrentRole!=$CompanyRoleID){
    $company_user_permission = $get_company_user_permission;
  }
  
	$chkSP=0;
		foreach($privileges as  $ukey=>$uvalue ) {
			$hiddenValue = '';
			$parent_user_permission_name = str_replace(" ","-",strtolower($ukey));
			
			
		//	pr($parent_user_permission_name);
		//	pr($get_company_user_permission);
			if(check_privileges($parent_user_permission_name)==true){
				echo '<div class="priv_block">';
					//echo "<strong>".$ukey."</strong>";?>
  <h2>
    <div class="onoffswitch">
      <input type="checkbox"  <?php  if(array_key_exists($parent_user_permission_name,$company_user_permission) || in_array($parent_user_permission_name,$company_user_permission)) { echo "checked";$hiddenValue = 'yes';} ?> onclick="checkRolePermission(this)" data-id="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" class="parentCheckBoxUser onoffswitch-checkbox" id="customonoffswitch_<?php echo $user_id?>_<?php echo $chkSP?>" name='onoffswitch'>
      <label for="customonoffswitch_<?php echo $user_id?>_<?php echo $chkSP?>" class="onoffswitch-label"> <span class="onoffswitch-inner"></span> <span class="onoffswitch-switch"></span> </label>
      <input type="hidden" name="Parent_User_Permission[<?php echo $parent_user_permission_name;?>]"  id="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" value="<?php echo $hiddenValue;?>" class="parentHiddenCheckBoxUser" >
    </div>
    <?php echo $ukey;?> </h2>
  <div class="priv_block_content">
    <?php 									
									foreach($uvalue as $key =>$value){
										if(check_privileges($value['Name'])==true){
										if($value['Name']!="") {
										$hiddenValue = '';
										?>
    <input type="checkbox"  value='<?php echo $value['Name'];?>'  <?php  if(array_key_exists($value['Name'],$company_user_permission) || in_array($value['Name'],$company_user_permission)) { echo "checked"; $hiddenValue = 'yes';} ?> onclick="checkRolePermission(this)" data-id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" class="childCheckBoxUser">
    <?php echo $value['Label'];?><br>
    <input type="hidden" name="Permission[<?php echo $value['Name'];?>]"  id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" value="<?php echo $hiddenValue;?>" class="HiddenchildCheckBoxUser" >
    <?php } } }
										echo "</div></div>"; 
							} 
							
							$chkSP++;}
									?>
  </div>
  <div class="tab-pane" id="tab2">
    
        <?php 
		/*pr($privileges);
		pr($company_role_permisssion); die;*/
		foreach($privileges as  $ukey=>$uvalue ) {
			$hiddenValue = '';
			$parent_user_permission_name = str_replace(" ","-",strtolower($ukey));
			
			
			$userprivilegeskey = trim(str_replace("page","",strtolower($ukey)));
			//if($company_role_permisssion[$userprivilegeskey]){
			

				if(array_key_exists($parent_user_permission_name,$company_role_permisssion)){ //new 02/02/2018
				echo '<div class="priv_block">';
					//echo "<strong>".$ukey."</strong>";?>
        <h2>
          <div class="onoffswitch">
            <input id="defaultonoffswitch2_<?php echo $user_id?>_<?php echo $chkSP?>" type="checkbox"  <?php  if(array_key_exists ($parent_user_permission_name,$get_company_user_permission)) { echo "checked";$hiddenValue = 'yes';} ?> onclick="checkRolePermission(this)" data-id="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" disabled  class="onoffswitch-checkbox">
            <label for="defaultonoffswitch2_<?php echo $user_id?>_<?php echo $chkSP?>" class="onoffswitch-label"> <span class="onoffswitch-inner"></span> <span class="onoffswitch-switch"></span> </label>
          </div>
          <?php echo $ukey;?> </h2>
        <div class="priv_block_content">
          <?php 									
			foreach($uvalue as $key =>$value){
				if($value['Name']!="") {
				//echo $value['Name'];
				//pr($get_company_user_permission);
				$hiddenValue = '';
				?>
          <input type="checkbox"  value='<?php echo $value['Name'];?>'  <?php  if(array_key_exists ($value['Name'],$get_company_user_permission)) { echo "checked"; $hiddenValue = 'yes';} ?> onclick="checkRolePermission(this)" data-id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" disabled>
          <?php echo $value['Label'];?><br>
          <?php } }
				echo "</div></div>"; 
			}
			
			}
			?>
        </div>
   
  </div>
</div>

<div class="clear"></div>
<script>
 $(document).ready(
    function() {
        //Checking User 
        $(".parentCheckBoxUser").click(
            function() {
				
                $(this).parents('div:eq(0)').find('.childCheckBoxUser').prop('checked', this.checked);
				$(this).parents('.priv_block').find('.priv_block_content input.childCheckBoxUser').prop('checked', this.checked);
				var permissionValue = 'no';
				if( this.checked == true){					
					permissionValue = 'yes';
				}
				console.log(permissionValue);
				console.log($(this).parents('.priv_block').find('.priv_block_content input.HiddenchildCheckBoxUser').attr('class'));
				$(this).parents('.priv_block').find('.priv_block_content input.HiddenchildCheckBoxUser').attr('value',permissionValue);
            }
        );
		
		$('.childCheckBoxUser').click(		
            function() {        
               
                    var flag = false;
					parentpermissionValue = 'no';
                    $(this).parents('div:eq(0)').find('.childCheckBoxUser').each( 
				                function() {
	                        if (this.checked == true){
	                            flag = true;
								parentpermissionValue = 'yes';
							}
	                    }
                    );
				
                    $(this).parents('div:eq(0)').find('.parentCheckBoxUser').prop('checked', flag);
					$(this).parents('div:eq(0)').find('.parentHiddenCheckBoxUser').attr('value', parentpermissionValue);
                
            }
        );
		
    }
);
function checkRolePermission(CheckBoxArg){
	
	var TargetID = $(CheckBoxArg).attr("data-id");
	//alert(TargetID);
		 if($(CheckBoxArg).is(':checked')){
			$("#"+TargetID).val("yes");			
		 }else{
			$("#"+TargetID).val("no");
		 }  
		
}
</script>
