<div class="modal-dialog">
  <form name="myform" action="" method="post">
    <input type="hidden" name="privileges_type" value="user">
    <input type="hidden" name="permission_type_user" value="default">
    <input type="hidden" name="user_id" value="<?php echo $user_id;?>">
    <input type="hidden" name="CompanyUserId" value="<?php echo $companyUserID['ID']?>">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">User Permission - <?php echo $userInfo['Username'];?> (Default Permission)</h4>
      </div>
      <div class="">
        <div class="col-md-100 col-md-offset-0 col-sm-offset-2">
          <?php 
							foreach($privileges as  $ukey=>$uvalue ) {
								$hiddenValue = '';
								$parent_user_permission_name = str_replace(" ","-",strtolower($ukey));
								$get_company_user_permission = get_default_permission_user($CompanyRoleID,$UserRoleID);
								
									echo '<div class="col-md-32 col-md-offset-0 col-sm-offset-2 privileges-sep ">';
										echo "<strong>".$ukey."</strong>";?>
          <input type="checkbox"  <?php  if(in_array($parent_user_permission_name,$get_company_user_permission)) { echo "checked";$hiddenValue = 'yes';} ?> onclick="checkRolePermission(this)" data-id="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" disabled >
          <br>
          <input type="hidden" name="Parent_User_Permission[<?php echo $user_id;?>][<?php echo $parent_user_permission_name;?>]"  id="<?php echo $parent_user_permission_name;?>--<?php echo $user_id;?>" value="<?php echo $hiddenValue;?>" >
          <br>
          <?php 									
									foreach($uvalue as $key =>$value){
										if($value['Name']!="") {
										$hiddenValue = '';
										?>
          <input type="checkbox"  value='<?php echo $value['Name'];?>'  <?php  if(in_array($value['Name'],$get_company_user_permission)) { echo "checked"; $hiddenValue = 'yes';} ?> onclick="checkRolePermission(this)" data-id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" disabled>
          <?php echo $value['Label'];?><br>
          <input type="hidden" name="Permission[<?php echo $user_id;?>][<?php echo $value['Name'];?>]"  id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" value="<?php echo $hiddenValue;?>" >
          <?php } }
										echo "</div>"; 
									}
									?>
        </div>
      </div>
      <div class="modal-footer">
        <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn mrg_btn_top" type="submit" value="Save" id="QuickAddSave">
      </div>
    </div>
  </form>
</div>
