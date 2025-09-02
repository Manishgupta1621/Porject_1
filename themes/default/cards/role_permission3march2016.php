<?php $user_id = $this->session->userdata('user_id');?>
<div class="tabbable"> <!-- Only required for left/right tabs -->
        <ul class="nav nav-tabs">
        <li class="active"><a href="#tab1" data-toggle="tab">Custom Permissions</a></li>
        <li><a href="#tab2" data-toggle="tab">Default Permissions</a></li>
        </ul>
        <div class="tab-content">
        <div class="tab-pane active" id="tab1">
            <div class="">
				<div class="col-md-100 col-md-offset-0 col-sm-offset-2">
						<?php 
							foreach($privileges as  $ukey=>$uvalue ) {
								$hiddenValue = '';
								$parent_user_permission_name = str_replace(" ","-",strtolower($ukey));
								$get_company_user_permission = get_company_role_permission($CompanyRoleID);
								if(check_privileges($parent_user_permission_name)==true){
									echo '<div class="col-md-32 col-md-offset-0 col-sm-offset-2 privileges-sep ">';
										echo "<strong>".$ukey."</strong>";?>
										
										<input type="checkbox"  <?php  if(in_array($parent_user_permission_name,$get_company_user_permission)) { echo "checked";$hiddenValue = 'yes';} ?> onclick="checkRolePermission(this)" data-id="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" class="parentCheckBoxUser"><br>
										<input type="hidden" name="Parent_User_Permission[<?php echo $parent_user_permission_name;?>]"  id="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" value="<?php echo $hiddenValue;?>" class="parentHiddenCheckBoxUser" >
									
									
									<br>
									<?php 									
									foreach($uvalue as $key =>$value){
										if(check_privileges($value['Name'])==true){
										if($value['Name']!="") {
										$hiddenValue = '';
										?>
									
										<input type="checkbox"  value='<?php echo $value['Name'];?>'  <?php  if(in_array($value['Name'],$get_company_user_permission)) { echo "checked"; $hiddenValue = 'yes';} ?> onclick="checkRolePermission(this)" data-id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" class="childCheckBoxUser"> <?php echo $value['Label'];?><br>
										
										<input type="hidden" name="Permission[<?php echo $value['Name'];?>]"  id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" value="<?php echo $hiddenValue;?>" class="HiddenchildCheckBoxUser" >
										
										<?php } } }
										echo "</div>"; 
							} 
							
							}
									?>
							</div>	
			</div>
			
        </div>
        <div class="tab-pane" id="tab2">
        	<div class="">
				<div class="col-md-100 col-md-offset-0 col-sm-offset-2">
						<?php 
							foreach($privileges as  $ukey=>$uvalue ) {
								$hiddenValue = '';
								$parent_user_permission_name = str_replace(" ","-",strtolower($ukey));
								$get_company_user_permission = get_company_role_permission($CompanyRoleID);
								
									echo '<div class="col-md-32 col-md-offset-0 col-sm-offset-2 privileges-sep ">';
										echo "<strong>".$ukey."</strong>";?>
										
										<input type="checkbox"  <?php  if(in_array($parent_user_permission_name,$get_company_user_permission)) { echo "checked";$hiddenValue = 'yes';} ?> onclick="checkRolePermission(this)" data-id="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" disabled ><br>
										
									
									
									<br>
									<?php 									
									foreach($uvalue as $key =>$value){
										if($value['Name']!="") {
										$hiddenValue = '';
										?>
									
										<input type="checkbox"  value='<?php echo $value['Name'];?>'  <?php  if(in_array($value['Name'],$get_company_user_permission)) { echo "checked"; $hiddenValue = 'yes';} ?> onclick="checkRolePermission(this)" data-id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" disabled> <?php echo $value['Label'];?><br>
										
										
										
										<?php } }
										echo "</div>"; 
									}
									?>
				
				
						
							</div>	
			</div>
				
        </div>
        </div>
        </div>
		<script>
 $(document).ready(
    function() {
        //Checking User 
        $(".parentCheckBoxUser").click(
            function() {
				
                $(this).parents('div:eq(0)').find('.childCheckBoxUser').prop('checked', this.checked);
				var permissionValue = 'no';
				if( this.checked == true){					
					permissionValue = 'yes';
				}
				
				$(this).parents('div:eq(0)').find('.HiddenchildCheckBoxUser').attr('value', permissionValue);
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