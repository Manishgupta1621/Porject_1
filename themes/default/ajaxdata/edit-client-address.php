<div class="modal-dialog">
  <div class="modal-content">
    <div class="modal-header">
      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
      <h4 id="myModalLabel" class="modal-title">Edit Address </h4>
    </div>
    <div class="modal-body">
      <form role="form" data-toggle="validator">
        <input type="hidden" name="AddressID" id="AddressID" value="<?php echo $AddressID;?>" >
        <div class="row">
          <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100">
          <div class="slider_content_row_2">
            <label class="col-md-100">Address Line 1:</label>
            <div class="col-md-100">
             <div class="slider_txtfield"> <input type="text" maxlength = "100" name="address1" id="edit_address1" class="form-control" value="<?php echo $clientAddress['AddressLine1'] ?>" ></div>
            </div></div>
          </div>
          <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100"><div class="slider_content_row_2">
            <label class="col-md-100">Address Line 2:</label>
            <div class="col-md-100">
              <div class="slider_txtfield"><input type="text" maxlength = "100" name="address2" id="edit_address2"class="form-control" value="<?php echo $clientAddress['AddressLine2'] ?>" ></div>
            </div></div>
          </div>
         <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100"><div class="slider_content_row_2">
            <label class="col-md-100">City:</label>
            <div class="col-md-100">
             <div class="slider_txtfield"> <input type="text" name="city" id="edit_city" maxlength = "100" class="form-control" value="<?php echo $clientAddress['City'] ?>" ></div>
            </div></div>
          </div>
          <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100"><div class="slider_content_row_2">
            <label class="col-md-100">State:</label>
            <div class="col-md-100">
            <div class="slider_txtfield">  <select class="form-control" name="state" id="edit_state"  data-id="administrative_area_level_1_short">
                <?php foreach($States as $state) { 
							  $jobStateSelected  = '';
									if($clientAddress['State']==$state['state_code']){
										$jobStateSelected =  'selected="selected"';
										}
							  ?>
                <option value="<?php echo $state['state_code'];?>" <?php echo $jobStateSelected;?>><?php echo $state['state_name'];?></option>
                <?php } ?>
              </select></div>
            </div></div>
          </div>
          <div class="top-margin clearfix col-md-50 col-sm-50 col-xs-100"><div class="slider_content_row_2">
            <label class="col-md-100">Zip:</label>
            <div class="col-md-100">
             <div class="slider_txtfield"> <input type="text" class="form-control" name="zip" id="edit_zip" maxlength = "5" value="<?php echo $clientAddress['Zip'] ?>"   ></div>
            </div></div>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <input class="btn redbtn" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
      <input class="btn greenbtn" type="button" value="Save" id="QuickAddSave">
    </div>
  </div>
</div>
<script>
 
	$('#QuickAddSave').click( function() {
			
			var AddressID = $("#AddressID").val();
			var AddressLine1 = $("#edit_address1").val();
			var AddressLine2 = $("#edit_address2").val();
			var City = $("#edit_city").val();
			var State = $("#edit_state").val();
			var Zip = $("#edit_zip").val();
			$('#edit_address1').css('border-color','');
			$('#edit_city').css('border-color','');
			$('#edit_state').css('border-color','');
			$('#edit_zip').css('border-color','');
			
			var errorcounter = 0;
			if(AddressLine1 == ''){
				$('#edit_address1').css('border-color','red');
					errorcounter++;
				
			}
			if(City == ''){
				$('#edit_city').css('border-color','red');
					errorcounter++;
			}
			if(State == ''){
				$('#edit_state').css('border-color','red');
					errorcounter++;
			}
			if(Zip == ''){
				$('#edit_zip').css('border-color','red');
					errorcounter++;
			}
			
			if(errorcounter > 0){
				return false;
			}
			
			
						
      		$.ajax({    type: "POST",
          				url:  "<?php echo site_url('ajaxdata/save_client_address');?>",
          				data: {AddressID:AddressID,AddressLine1:AddressLine1,AddressLine2:AddressLine2,City:City,State:State,Zip:Zip},
          				
          				success: function(resp){
						
								$("#client_address_display").html(resp);
						}
          		});			  
			$('#myModal_edit_client_address').modal('hide');			
      		//e.preventDefault();
		});
</script> 
