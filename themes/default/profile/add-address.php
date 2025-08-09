
<div class="modal-dialog">
  <form name="add_address_form" action="" method="post" id="add_address_form" >
    <input type="hidden" name="profile_id" id="profile_id" value="<?php echo $ProfileID;?>">
    <input type="hidden" name="PersonID" id="PersonID" value="<?php echo $PersonID;?>">
    <input type="hidden" name="address_id" id="address_id" value="<?php echo $AddressID;?>">
    <div class="modal-content">
    <div class="modal-header">
      <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
      <h4 id="myModalLabel" class="modal-title"> Add Address</h4>
    </div>
    <div class="modal-body">
    <div class="row">
      <div class="top-margin clearfix">
        <div class="col-md-100">
          <label class="col-md-30 col-md-offset-10">Address Line 1:<span class="text-danger">*</span></label>
          <div class=" col-md-40">
            <input type="text" id="address_line1" name="address_line1" class="form-control" value="<?php echo $Addressline1;?>">
          </div>
        </div>
      </div>
      <div class="top-margin clearfix">
        <div class="col-md-100">
          <label class="col-md-30 col-md-offset-10">Address Line 2:</label>
          <div class=" col-md-40">
            <input type="text" id="address_line2" name="address_line2" class="form-control" value="<?php echo $Addressline2;?>">
          </div>
        </div>
      </div>
      <div class="top-margin clearfix">
        <div class="col-md-100">
          <label class="col-md-30 col-md-offset-10">City:<span class="text-danger">*</span></label>
          <div class=" col-md-40">
            <input type="text" id="city" name="city" class="form-control" value="<?php echo $City;?>">
          </div>
        </div>
      </div>
      <div class="top-margin clearfix">
        <div class="col-md-100">
          <label class="col-md-30 col-md-offset-10">State:<span class="text-danger">*</span></label>
          <div class=" col-md-40">
            <select name="state" id="state" class="form-control">
              <?php foreach($States as $rec) {
									$selectedState = '';
								if($rec['state_code']== $State) {
									$selectedState = 'selected="selected"';
								}
							  ?>
              <option value="<?php echo $rec['state_code'];?>" <?php echo  $selectedState;?>><?php echo $rec['state_code'];?></option>
              <?php } ?>
            </select>
          </div>
        </div>
      </div>
      <div class="top-margin clearfix">
        <div class="col-md-100">
          <label class="col-md-30 col-md-offset-10">Zip:<span class="text-danger">*</span></label>
          <div class=" col-md-40">
            <input type="text" id="zip" name="zip" class="form-control" value="<?php echo $Zip;?>">
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
<div class="modal-footer">
  <input class="btn btn-success mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
  <input class="btn btn-success mrg_btn_top" type="button" value="Save" id="QuickAddSave">
</div>
</div>
</form>
</div>
<script>
 
	$('#QuickAddSave').click( function() {	
		if($("#address_line1").val() == ''){
				alert("Please enter address");
				return false;
			}
			if($("#city").val() == ''){
				alert("Please enter city");
				return false;
			}
			if($("#state").val() == ''){
				alert("Please enter state");
				return false;
			}
			if($("#zip").val() == ''){
				alert("Please enter zip");
				return false;
			}
			var address_id = $("#address_id").val();
				$.ajax({   
					type: "POST",
          				url:  "<?php echo site_url('signup/save_card_address');?>",
          				data: $("#add_address_form").serialize(),
          				dataType: "json",					
          				success: function(resp){	

							var AddressSelected = '';
							AddressSelected+=$("#city").val()+','+$("#state").val();
							
							$("#user_business_card_address").html(AddressSelected);									
						}
          		});
			  
			$('#myModal_1').modal('hide');
			jQuery(document).ajaxStart(function () {	  //show ajax indicator
					ajaxindicatorstart('loading data.. please wait..');
			  }).ajaxStop(function () {	  //hide ajax indicator
					ajaxindicatorstop();
			  });
      		//e.preventDefault();
		});
</script> 
