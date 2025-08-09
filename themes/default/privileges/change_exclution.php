<div class="modal-dialog">
  <form name="myform" action="" method="post">
    <input type="hidden" name="privileges_type" value="user">
    <input type="hidden" name="user_exclustion" value="yes">
    <input type="hidden" name="user_id" value="<?php echo $user_id;?>">
    <input type="hidden" name="CompanyUserId" value="<?php echo $companyUserID['ID']?>">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Exclude User Permission - <?php echo $userInfo['Username'];?></h4>
      </div>
      <div class="">
        <div class="col-md-100 col-md-offset-0 col-sm-offset-2">
          <?php 
							foreach($privileges as  $ukey=>$uvalue ) {
								$get_company_user_exclude_permission = get_company_user_exclude_permission($companyUserID['ID']);
								
									echo '<div class="col-md-32 col-md-offset-0 col-sm-offset-2 privileges-sep ">';
									echo $ukey;?>
          <br>
          <?php 									
									foreach($uvalue as $key =>$value){?>
          <input type="checkbox"  value='<?php echo $value['Name'];?>'  <?php  if(in_array($value['Name'],$get_company_user_exclude_permission)) { echo "checked";} ?> onclick="checkRolePermission(this)" data-id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>">
          <?php echo $value['Label'];?><br>
          <input type="hidden" name="Permission[<?php echo $user_id;?>][<?php echo $value['Name'];?>]"  id="companyuser-<?php echo $value['Name'];?>--<?php echo $user_id;?>" >
          <?php }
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
