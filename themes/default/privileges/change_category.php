<div class="modal fade" id="myModal_4" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Change - Category</h4>
      </div>
      <div class="modal-body">
        <form role="form" data-toggle="validator">
          <div class="row">
            <div class="form-group" id="Modal_Company">
              <label>Category<span class="color-red">*</span></label>
              <select class="form-control" name="ChangeUserCategory" id="ChangeUserCategory" >
                <option value="0" >Select Category</option>
                <?php 
								foreach($categories as $record) {
                                   ?>
                <option value="<?php echo $record['ID'];?>" ><?php echo $record['Name'];?></option>
                <?php } ?>
              </select>
              <div class="help-block with-errors"></div>
            </div>
          </div>
          <input type="hidden" id="category_user_id" name="category_user_id" value="">
        </form>
      </div>
      <div class="modal-footer">
        <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="ChangeCategory">
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
$(document).ready(function ()
{
	$('#ChangeCategory').click( function() { 
			var ChangeUserCategory = $("#ChangeUserCategory").val();
			var category_user_id = $("#category_user_id").val();
			var categoryName =  $("#ChangeUserCategory option:selected").text();
			if(ChangeUserCategory == 0){
				$('#ChangeUserCategory').css('border-color','red');
				return false;
			}else{
				$('#ChangeUserCategory').css('border-color','');
			}			
      		 $.ajax({
          				type: "POST",
          				url:  "<?php echo site_url('privileges/changecategory');?>",
          				data: {UserCategory : ChangeUserCategory,user_id : category_user_id},
          				dataType: "json",					
          				success: function(data){ 
							if(data == true){
								var resp = categoryName+"<br><span><a href='#' id='row_modal_4' class='open-AddDialog' data-id='ChangeCategory' data-toggle='modal' data-target='#myModal_4' onclick='ChangeCategory("+category_user_id+","+ChangeUserCategory+")'>Change Category</a><span>"; 
							$("#category"+category_user_id).html(resp);
							}
          				}
         		});
			$('#myModal_4').modal('hide');
      		e.preventDefault();
		});




});		
</script>