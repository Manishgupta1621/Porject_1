<div class="modal fade" id="myModal_2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Change - Company</h4>
      </div>
      <div class="modal-body">
        <form role="form" data-toggle="validator">
          <div class="row">
            <div class="form-group" id="Modal_Company">
              <label>Company<span class="color-red">*</span></label>
              <select class="form-control" name="ChangeUserCompany" id="ChangeUserCompany" >
                <option value="0" >Select Company</option>
                <?php 
								foreach($companies as $record) {
                                    ?>
                <option value="<?php echo $record['ID'];?>" <?php echo $selectedInsuranceCompanies ;?> ><?php echo $record['Name'];?></option>
                <?php } ?>
              </select>
              <div class="help-block with-errors"></div>
            </div>
          </div>
          <input type="hidden" id="Company_user_id" name="Company_user_id" value="">
        </form>
      </div>
      <div class="modal-footer">
        <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="ChangeCompany">
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
$(document).ready(function ()
{




	$('#ChangeCompany').click( function() { 
			var ChangeUserCompany = $("#ChangeUserCompany").val();
			var Company_user_id = $("#Company_user_id").val();
			var companyName =  $("#ChangeUserCompany option:selected").text();
			if(ChangeUserCompany == 0){
				$('#ChangeUserCompany').css('border-color','red');
				return false;
			}else{
				$('#ChangeUserCompany').css('border-color','');
			}			
      		 $.ajax({
          				type: "POST",
          				url:  "<?php echo site_url('privileges/changecompany');?>",
          				data: {UserCompany : ChangeUserCompany,user_id : Company_user_id},
         				dataType: "json",					
          				success: function(data){ 
							if(data == true){




								var resp = companyName+"<br><span><a href='#' id='row_modal_2' class='open-AddDialog' data-id='ChangeCompany' data-toggle='modal' data-target='#myModal_2' onclick='changeCompany("+Company_user_id+","+ChangeUserCompany+")'>Change Company</a><span>"; 
							$("#company"+Company_user_id).html(resp);
							}
          				}
          		});




			$('#myModal_2').modal('hide');
      		e.preventDefault();
		});
});		




</script>