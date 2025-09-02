<?php include 'quickadd.php'?>
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery.maskedinput.min.js" type="text/javascript"></script>
<script type="text/javascript">
$(function(){        
$(".phone_number").mask("(999)-999-9999");        
});
$(document).ready(function(){
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
		
		
		$(this).closest('.slider_content_row').addClass("focused");
	});
	
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
		
		$(this).closest('.slider_content_row').removeClass("focused");
	});
});


</script>

<div class="slider_content_row">
	
	<div class="row_0">
	<div class="col-md-30 col-xs-47 cstm_offset2">
		<label class="control-label">Payee:<span class="text-danger">*</span> &nbsp;<i class="fa fa-plus"data-id="Vendor" data-toggle="modal" data-target="#myModal_Addvendor"></i></label>
		</div>
		<div class="col-md-70 col-xs-52">
		<div class="slider_txtfield">
		<select class="form-control" name="recipient" id="recipient_rr" data-parsley-required data-parsley-error-message="The Vendor field is required">
			<optgroup label="Vendors">
			<?php 
				if(!empty($vendor)){
					
					foreach($vendor as $key => $vendors){
					if($this->input->get('entityid')!=''){
				
						$selected = '';
										if($paymentRecord->EntityID == $vendors['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
					if($this->input->get('entityid')==$vendors['EntityID']){
					echo '<option value="'.$vendors['EntityID'].'" '.$selected.' >'.ucfirst($vendors['Name']).' [ Vendor]</option>';
					}
					
					}else{
					$selected = '';
										if($paymentRecord->EntityID == $vendors['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
					echo '<option value="'.$vendors['EntityID'].'" '.$selected.'>'.ucfirst($vendors['Name']).'  [ Vendor]</option>';
					}
					
						
					}
				}
				echo '</optgroup>';
				
				if(!empty($dataClientRecords)){
				echo '<optgroup label="Clients">';
				
											foreach($dataClientRecords as $key => $clients){	
											
										$selected = '';
										if($paymentRecord->EntityID == $clients['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="Client" value="'.$clients['EntityID'].'" '.$selected.'>'.$clients['ClientName'].'  [Client]</option>';
										}
										
										echo '</optgroup>';
										}
										
				if(!empty($salesperson)){
					echo '<optgroup label="Sales Reps">';
				
											foreach($salesperson as $key => $salespersons){	
											
										$selected = '';
										if($paymentRecord->EntityID == $salespersons['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="Salesrep" value="'.$salespersons['EntityID'].'" '.$selected.'>'.$salespersons['SalePersonName'].'  [Sales Rep]</option>';
										}
										
										echo '</optgroup>';
										}
										
				if(!empty($manager)){
					echo '<optgroup label="Sales Managers">';
				
											foreach($manager as $key => $managers){	
											
										$selected = '';
										if($paymentRecord->EntityID == $managers['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="SalesManager" value="'.$managers['EntityID'].'" '.$selected.'>'.$managers['ManagerName'].'  [Sales Manager]</option>';
										}
										
										echo '</optgroup>';	
										}
										
				if(!empty($insuranceAdjustors)){
					echo '<optgroup label="Insurance Adjusters">';
				
										foreach($insuranceAdjustors as $key => $insuranceAdjustor){	
											
										$selected = '';
										if($paymentRecord->EntityID == $insuranceAdjustor['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="InsuranceAdjuster" value="'.$insuranceAdjustor['EntityID'].'" '.$selected.'>'.$insuranceAdjustor['InsuranceAdjusterName'].'  [Insurance Adj]</option>';
										}
										
										echo '</optgroup>';
										}
										
				if(!empty($owner)){		
				
				echo '<optgroup label="Owners">';
				
										foreach($owner as $key => $owners){	
											
										$selected = '';
										if($paymentRecord->EntityID == $owners['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="Owner" value="'.$owners['EntityID'].'" '.$selected.'>'.$owners['OwnerName'].'  [Owner]</option>';
										}
										
										echo '</optgroup>';
										}	

				if(!empty($generalManager)){
					echo '<optgroup label="General Managers">';
				
											foreach($generalManager as $key => $generalManagers){	
											
										$selected = '';
										if($paymentRecord->EntityID == $generalManagers['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="GeneralManager" value="'.$generalManagers['EntityID'].'" '.$selected.'>'.$generalManagers['ManagerName'].'  [Gen Manager]</option>';
										}
										
										echo '</optgroup>';	
										}

				if(!empty($accountant)){
					echo '<optgroup label="Accountants">';
				
											foreach($accountant as $key => $accountants){	
											
										$selected = '';
										if($paymentRecord->EntityID == $accountants['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="Accountant" value="'.$accountants['EntityID'].'" '.$selected.'>'.$accountants['AccountantName'].'  [Accountant]</option>';
										}
										
										echo '</optgroup>';
										}	

				if(!empty($viewonly)){
					echo '<optgroup label="View Only">';
				
											foreach($viewonly as $key => $viewonlys){	
											
										$selected = '';
										if($paymentRecord->EntityID == $viewonlys['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="ViewOnly" value="'.$viewonlys['EntityID'].'" '.$selected.'>'.$viewonlys['ViewOnlyName'].'  [View Only]</option>';
										}
										
										echo '</optgroup>';
										}							
										
				/*echo '<optgroup label="Person">';
				if(!empty($RecList['Person'])){
											foreach($RecList['Person'] as $person){	
											
										$selected = '';
										if($paymentRecord->EntityID == $person['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										
										echo '<option data-tbl="Person" value="'.$person['EntityID'].'" '.$selected.'>'.$person['label'].'  [Person]</option>';
										}
										}
										echo '</optgroup>';
				echo '<optgroup label="Client">';
										if(!empty($RecList['Client'])){
											foreach($RecList['Client'] as $client){	
											
										$selected = '';
										if($paymentRecord->EntityID == $client['EntityID'] ){
										$selected = 'selected="selected"';					
									}	
										if($this->input->get('entityid')==$client["EntityID"]){
											$selected = 'selected="selected"';
										}	
										
										echo '<option data-tbl="Client" value="'.$client['EntityID'].'" '.$selected.'>'.$client['label'].' [Client]</option>';
										}
										}
										echo '</optgroup>';*/
				
				?>
        </select>
    </div>
</div>
</div>
</div>

<!-- Add Vendor -->
<div class="modal fade" id="myModal_Addvendor" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Add-Vendor</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="form-group col-md-50">
            <label>Vendor Name <span class="color-red">*</span> </label>
            <input type="text" class="form-control" id="VendorName" placeholder="Vendor Name" >
            <div class="help-block with-errors error" id="vendor_name_error" ></div>
          </div>
          <div class="form-group col-md-50">
            <label>Nick Name <span class="color-red">*</span> </label>
            <input type="text" class="form-control" id="NickName" placeholder="Nick Name" >
            <div class="help-block with-errors error" id="nick_name_error" ></div>
          </div>
          <div class="form-group col-md-50">
            <label>Email Address</label>
            <input type="type" class="form-control" id="EmailAddress" placeholder="Email Address" >
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group col-md-50">
            <label>Address Line 1 </label>
            <input type="text" class="form-control" id="Address1" placeholder="Address Line 1" >
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group col-md-50">
            <label>Address Line 2 </label>
            <input type="text" class="form-control" id="Address2" Name="Address2" placeholder="Address Line 2" >
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group col-md-50">
            <label>City </label>
            <input type="text" class="form-control" id="City" name="City" placeholder="City" >
            <div class="help-block with-errors"></div>
          </div>
          <div class="form-group col-md-50">
            <label>State </label>
            <select name="VendorState" id="VendorState" class="form-control">
              <?php foreach($States as $state) { ?>
              <option value="<?php echo $state['state_code'];?>"<?php if(@$_POST['VendorState'] == $state['state_code']){ echo 'selected';} ?>><?php echo $state['state_code'];?></option>
              <?php } ?>
            </select>
          </div>
          <div class="form-group col-md-50">
            <label>Zip </label>
            <input type="text" class="form-control" id="Zip" placeholder="Zip Code" >
          </div>
          <div class="form-group col-md-50">
            <label>Phone Number </label>
            <input type="text" class="form-control phone_number" id="vendor_phone_number" placeholder="Phone Number" >
          </div>
          <?php /*<div class="form-group">
              <label>Vendor Role</label>
              <select class="form-control" name="VendorRole" id="VendorRole" >
                <?php foreach($Vendorrole as $record) {   ?>
                <option value="<?php echo $record['ID'];?>"><?php echo $record['Name'];?></option>
                <?php } ?>
              </select>
              <div class="help-block with-errors"></div>
            </div>*/?>
          <input type="hidden" id="VendorRole" name="VendorRole" value="1">
        </div>
        <input type="hidden" id="addtype" name="addtype" value="">
      </div>
      <div class="modal-footer">
        <input class="btn redbtn mrg_btn_top" type="button" value="Cancel" data-dismiss="modal" style="margin-bottom: 0px;">
        <input class="btn greenbtn mrg_btn_top" type="button" value="Save" id="QuickAddVendor">
      </div>
    </div>
  </div>
</div>
<!-- ends Add Vendor Form -->
<!-- Free User Add Limit -->
<div class="modal fade" id="myModal_Add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"> </div>
<script>

  function checkuniquename(name,vendorid){
		var response = true;	
		$.ajax({
         		type: "POST",
         		url:  "<?php echo site_url('vendor/uniquename');?>",
         		data: {name : name,vendorid:vendorid},
         		async: false,
         		dataType: "json",					
         		success: function(data){
         			if(data == true){
						$("#vendor_name_error").text('The Vendor Name is already exists.');
						response = false;
					}
        		}
          	});
		return response ; 
}

$(function(){
$("input[name='expense_account_id']").val('Materials and Supplies');
$('#Account_id').val('<?php echo PAYMENT_CATEGORY_DEFAULT_MATERIALS_PAYMENT_ID;?>');
});
</script> 
