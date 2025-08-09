<?php /* pr($CompanyRoleID);
	pr($companiesRole);
	die; */
 ?>

<div class="modal-dialog">
  <div class="modal-content">
    <div class="modal-header">
      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
      <h4 id="myModalLabel" class="modal-title">Change - Company Role</h4>
    </div>
    <div class="modal-body">
      <form role="form" data-toggle="validator">
        <div class="row">
          <div class="form-group" id="Modal_Company">
            <label>Company Role<span class="color-red">*</span></label>
            <select class="form-control" name="ChangeUserCompanyRole" id="ChangeUserCompanyRole" >
              <option value="0" >Select Company Role</option>
              <?php
									
								foreach($companiesRole as $record) {
									$selected ='';
										if($record['ID'] == $CompanyRoleID){
											$selected ="selected='selected'";
										}
									
                                    ?>
              <option value="<?php echo $record['ID'];?>" <?php echo $selected ; ?> ><?php echo $record['Label'];?> </option>
              <?php } ?>
            </select>
            <div class="help-block with-errors"></div>
          </div>
        </div>
        <input type="hidden" id="company_role_user_id" name="company_role_user_id" value="<?php echo $UserID; ?>">
        <input type="hidden" id="company_role_person_id" name="company_role_person_id" value="<?php echo $PersonID; ?>">
      </form>
    </div>
    <div class="modal-footer">
      <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
      <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="ChangeCompanyRole">
    </div>
  </div>
</div>
<script type="text/javascript">
$(document).ready(function ()
{
	$('#ChangeCompanyRole').click( function() { 
			var ChangeUserCompanyRole = $("#ChangeUserCompanyRole").val();
			var company_role_user_id = $("#company_role_user_id").val();
			var company_role_person_id = $("#company_role_person_id").val();
			var UserCompanyRoleName =  $("#ChangeUserCompanyRole option:selected").text();
			
			if(ChangeUserCompanyRole == 0){
				$('#ChangeUserCompanyRole').css('border-color','red');
				return false;
			}else{
				$('#ChangeUserCompanyRole').css('border-color','');
			}			
      		 $.ajax({
       				type: "POST",
          				url:  "<?php echo site_url('privileges/changeCompanyRole');?>",
          				data: {person_id : company_role_person_id,user_id : company_role_user_id,user_company_role:ChangeUserCompanyRole},
          				dataType: "json",					
          				success: function(data){ 
							if(data == true){
								var resp = UserCompanyRoleName+"<br><span><a href='#' id='row_modal_5' class='open-AddDialog' data-id='changeCompanyRole' data-toggle='modal' data-target='#myModal_5' onclick='changeCompanyRole("+company_role_user_id+")'>Change Company Role</a><span>"; 
							$("#companyrole"+company_role_user_id).html(resp);
							} 
          				}
          		});
			$('#myModal_5').modal('hide');
      		//e.preventDefault();
		});

});		
</script>