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
				
                    $(this).parents('div:eq(0)').find('.parentCheckBoxUser').attr('checked', flag);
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
  <?php 	$user_id = $this->session->userdata('user_id');?>
  <form name="give_key_permission_form" action="" method="post" id="give_key_permission_form" >
    <input type="hidden" name="privileges_type" value="user">
    <input type="hidden" name="user_id" value="<?php echo $user_id;?>">
    <input type="hidden" name="to_user_id"  id= "to_user_id" value="<?php echo $to_user_id;?>">
    <input type="hidden" name="CompanyUserId" value="<?php echo $companyUserID['ID']?>">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h3>Key Permissions</h3>
        <div class="col-md-100 small_row_release">
          <div class="row">

            <div class="col-md-50 col-sm-50 col-xs-100 text-left top-margin"> <img src="<?php echo SITE_THEME;?>default/assets/img/give-key.png" class="key_img" />
              <p class="regular_font"><strong>Company Name:</strong> <?php echo getCompanyName($this->session->userdata('CompanyID'));?></p>
              <input type="hidden" name="company_id" value="<?php echo $this->session->userdata('CompanyID');?>" id="company_id">
              <!--<input type="hidden" name="company_id" value="<?php //echo $CompanyKeyInfo['CompanyID'];?>" id="company_id">-->
			  <div class="col-md-100">
      <h3 class="main_title">CURRENT SUBSCRIPTION</h3>
	 
      <div class="subs_details_parent">
        <div class="subs_details">
          <div class="subs_row"> <p>Keys are billed at $25 per key per month.</p>
            <label>Subscription Plan:</label>
            <?php 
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
                              if($this->input->post('company_role') && $this->input->post('company_role')==$cmrole['ID']) {	
								$selectedCat = 'selected="selected"';
                              }
                              ?>
                <option value="<?php echo $cmrole['ID'];?>" <?php echo $selectedCat;?>><?php echo $cmrole['Label'];?></option>
                <?php } ?>
              </select>
            </div>
          </div>
          <!--<div class="col-md-30 business-card-give-key-symbol"></div>--> 
        </div>
        
        <div class="modal-footer">
        <input class="btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn" type="button" value="Save" id="GivePermissionAddSave">
      </div>
	  
        <div class="clear"></div>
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
      <div class="modal-footer">
        <input class="btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn" type="button" value="Save" id="GivePermissionAddSave_foot">
      </div>
    </div>
  </form>
</div>
<script type="text/javascript">


function savegivepermission(){



			if($("#company_id").val() == ''){
				alert("Please select company ID");
				return false;
			}
		
      		$.ajax({   	type: "POST",
          				url:  "<?php echo site_url('cards/save_key_permission');?>",
          				data: $("#give_key_permission_form").serialize(),
          				dataType: "json",					
          				success: function(data){  
							var to_user_id = $("#to_user_id").val();
						var CardFunction = "ShowWaitingMessage('"+to_user_id+"','key-request');";	
					
						var CardFunctionID = to_user_id+"-key_permission";	
						$("#"+to_user_id+"-key_permission").attr("onclick", CardFunction).attr("data-target", CardFunction).attr("id", CardFunctionID).html("Key Awaiting");
						$("#"+to_user_id+"-key_permission").removeClass("bg3");
						$("#"+to_user_id+"-key_permission").addClass("key-awaiting");		
          					  window.location.reload();
          				}
          		});
			$('#myModal_1').modal('hide');
			
      		
		

}


$(document).ready(function (){
	
	$('#GivePermissionAddSave,#GivePermissionAddSave_foot').click( function() {
	console.log('G');
		savegivepermission();
		e.preventDefault();
	});
	
  });
  
	function getCompanyRolePermission(role_id){
				$.ajax({   
						type: "POST",
          				url:  "<?php echo site_url('cards/role_permission');?>",
          				data: {role_id:role_id},
          						
          				success: function(data){ 
							$('#change-default-custom-permission-role').html(data);
          					  
						}
          		});
	  
	  
  }
	</script>
