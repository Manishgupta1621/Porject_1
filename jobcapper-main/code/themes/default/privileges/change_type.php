<div class="modal fade" id="myModal_3" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Change - User Role</h4>
      </div>
      <div class="modal-body">
        <form role="form" data-toggle="validator">
          <div class="row">
            <div class="form-group" id="Modal_UserRole">
              <label>User Role<span class="color-red">*</span></label>
              <select class="form-control" name="ChangeUserRole" id="ChangeUserRole" >
                <option value="0" >Select User Role</option>
                <?php 








								foreach($user_role as $record) {








									if($record['ID']!="1" && $record['ID']!="2" ) {








                                     ?>
                <option value="<?php echo $record['ID'];?>" ><?php echo $record['Name'];?></option>
                <?php } } ?>
              </select>
              <div class="help-block with-errors"></div>
            </div>
          </div>
          <input type="hidden" id="type_user_id" name="type_user_id" value="">
          <input type="hidden" id="privileges_type" name="privileges_type" value="user">
        </form>
      </div>
      <div class="modal-footer">
        <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="ChangeUserRoleBtn">
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">








$(document).ready(function ()








{








	$('#ChangeUserRoleBtn').click( function() { 








			var ChangeUserRole = $("#ChangeUserRole").val();








			var type_user_id = $("#type_user_id").val();








			var TypeName =  $("#ChangeUserRole option:selected").text();








			if(ChangeUserRole == 0){








				$('#ChangeUserRole').css('border-color','red');








				return false;








			}else{








				$('#ChangeUserRole').css('border-color','');








			}








			








      		 $.ajax({








          				type: "POST",








          				url:  "<?php echo site_url('privileges/changetype');?>",








          				data: {UserRole: ChangeUserRole,user_id : type_user_id},








          				dataType: "json",					








          				success: function(data){ 








						








						if(data == true){








							var resp = TypeName+"<br><span><a href='#' id='row_modal_3' class='open-AddDialog' data-id='changetype' data-toggle='modal' data-target='#myModal_3' onclick='changetype("+type_user_id+","+ChangeUserRole+")'>Change Type</a><span>"; 








							$("#usertype"+type_user_id).html(resp);						








          				}








          				}








          		});








			$('#myModal_3').modal('hide');








      		e.preventDefault();








		});








});		








</script>