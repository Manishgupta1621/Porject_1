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

<div class="modal-dialog">
  <?php $user_id = $this->session->userdata('user_id');?>
  <form name="give_key_permission_form" action="" method="post" id="change_key_permission_form" >
    <input type="hidden" name="privileges_type" value="user">
    <input type="hidden" name="CompanyKeyID"  id="CompanyKeyID" value="<?php echo $CompanyKeyID;?>">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h3>Change Key Permissions</h3>
        <div class="col-md-100 small_row_release">
          <div class="row">
            <div class="col-md-50 col-sm-50 col-xs-100 text-left top-margin">
            
            <img src="<?php echo SITE_THEME;?>default/assets/img/give-key.png" class="key_img" />
            
              <p class="regular_font"><strong>Company Name:</strong> <?php echo getCompanyName($CompanyKeyInfo['CompanyID']);?></p>
              <p class="regular_font"><strong>Person Name:</strong> <?php echo $profileUserInfo['FirstName']." ".$profileUserInfo['LastName'];?></p>
              <input type="hidden" name="company_id" value="<?php echo $CompanyKeyInfo['CompanyID'];?>" id="company_id">
			  
			  
	<div class="col-md-100">
      <h3 class="main_title">CURRENT SUBSCRIPTION</h3>
	  
      <div class="subs_details_parent">
        <div class="subs_details">
          <div class="subs_row"><p>Keys are billed at $25 per key per month.</p>
            <label>Subscription Plan:</label>
            <?php 
			$userID = $this->session->userdata('user_id');
			echo getUserRoleName(userSubscriptionPlanNumber($userID)); ?>
          </div>
          <div class="subs_row">
            <label>Subscription Price :</label>
            $<span id="subs_price"><?php  echo ( userSubscriptionPrice($userID) ) ?></span>/Month 
          </div>
          <?php if(userSubscriptionPlanNumber($userID)!=USER_ROLE_FREE_USER){ ?>
          <div class="subs_row">
          <label>Keys : </label><?php echo userkeyCount($userID); ?>
          <label>Locations: </label><?php echo userLocationCount($userID); ?><br/>
          <label>Subscription End Date :</label>
            <span id="subs_date"><?php echo mdate($this->config->item('dateFormatString'),strtotime($UserSubscription['EndDate']));?></span>
            <br/>
            
     <?php        
            $now = time(); // or your date as well
     		$your_date = strtotime($UserSubscription['EndDate']);
     		$datediff = $your_date - $now;
     ?> 
         
          </div>
          <div class="subs_row"><a href="<?php echo site_url('dashboard/manage');?>" >Manage Keys & Locations</a></div>
          <?php } ?>
        </div>
      </div>
      </div>
	  
              <?php /*<select class="form-control" name="company_id" id="company_id">
			<option value="">Select Company </option>
                           <?php foreach($companyList as $list) {
                              $selectedCompany = '';
                              if($this->input->post('company') && $this->input->post('company')==$list['ID']) {
                              $selectedCompany = 'selected="selected"';
                              }
							  if($list['ID']==$CompanyKeyInfo['CompanyID']) {	
								
								$selectedCompany = 'selected="selected"';
                              }
                              ?>
                           <option value="<?php echo $list['ID'];?>" <?php echo $selectedCompany;?>><?php echo $list['Name'];?></option>
                           <?php } ?>
        </select>*/?>
            </div>
            <div class="col-md-50 col-sm-50 col-xs-100 text-right top-margin">
              <select class="form-control" name="company_role"  id="company_role" onchange="getCompanyRolePermission(this.value)" >
                <option value="">Select Company Role</option>
                <?php foreach($CompanyRoleList as $cmrole) {
                              $selectedCat = '';
                              if($this->input->post('company_role') && $this->input->post('company_role')==$cmrole['ID'] ) {	
								
								$selectedCat = 'selected="selected"';
                              }
							  if($cmrole['ID']==$CompanyKeyInfo['CompanyPersonRole']) {	
								
								$selectedCat = 'selected="selected"';
                              }
                              ?>
                <option value="<?php echo $cmrole['ID'];?>" <?php echo $selectedCat;?>><?php echo $cmrole['Label'];?></option>
                <?php } ?>
              </select>
              <br />
              <a href="javascript:void(0)" class="btn redbtn"  onclick="deleteKey('<?php echo $CompanyKeyID;?>');"  >Delete Key</a> </div>
          </div>
          <!--<div class="col-md-30 business-card-give-key-symbol"></div>--> 
        </div>
        <div class="clear"></div>
		 <div class="modal-footer">
        <input class="btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn" type="button" value="Save" id="ChangePermissionAddSave">
      </div>
      </div>
      <div class="modal-body" id="change-default-custom-permission-role">
        <?php /*
				<div class="col-md-100 col-md-offset-0 col-sm-offset-2" id="key-content-permission">
						<?php 
							foreach($privileges as  $ukey=>$uvalue ) {
								$hiddenValue = '';
								$parent_user_permission_name = str_replace(" ","-",strtolower($ukey));
								$get_company_user_permission = get_company_user_permission($companyUserID['ID'],$CompanyRoleID,$UserRoleID);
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
				
				
						
							</div>	*/?>
        <div class="clear"></div>
      </div>
      <div class="clear"></div>
      <div class="modal-footer">
        <input class="btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn" type="button" value="Save" id="ChangePermissionAddSave_foot">
      </div>
    </div>
  </form>
</div>
<script type="text/javascript">
	var companykeyId='<?php echo $CompanyKeyID  ?>';
	
	getCompanyRolePermission(<?php echo $CompanyKeyInfo['CompanyPersonRole'];?>);

  function deleteKey(company_key_id){
	if (confirm("Are you sure you want to delete this company key?")) {
			$.ajax({
					type: "POST",
					url:  "<?php echo site_url('cards/delete_company_key');?>",
					data: {company_key_id : company_key_id},
					success: function(resp){
						window.location.reload(true);
					}
				});
		}
		return false;
}
function getCompanyRolePermission(role_id){
	  $.ajax({   
						type: "POST",
          				url:  "<?php echo site_url('cards/role_permission');?>",
          				data: {role_id:role_id,companykeyID:companykeyId},
          						
          				success: function(data){ 
							$('#change-default-custom-permission-role').html(data);
          					  
						}
          		});
	  
	  
  }
	</script>
