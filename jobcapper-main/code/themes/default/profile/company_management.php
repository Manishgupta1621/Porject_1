<div class="JobCrapperContactDetail">
  <h3 class="subtitle">Location Management
 <a class="open-AddLocation fright margin-right-15"  href="javascript:void(0)" data-id="AddLOcation"  data-toggle="modal" data-target="#myModal_AddCompany" ><i class='glyphicon glyphicon-plus'></i></a> </h3>
  <div class="greybg JobCrapperPhoneDetails ">
    <div class="clearfix__0">
      <div class="col-md-100 col-xs-100">
        <div id="address_msg">
          <?php
		
            if(!empty($CompanyRecords)){
            foreach($CompanyRecords as $CompanyRecords){
                                 //echo '<pre>';print_r($person_add);?>
          <div class="clas_colrmd col-md-100 PhoneNumberOuter">
           
            <div class="col-md-40 PhoneNumber"> <?php echo $CompanyRecords['Name'] ?></div>
			 <div class="col-md-40 PhoneNumber"> <?php echo mdate($this->config->item('dateFormatString'),strtotime($CompanyRecords['CreatedAt']));?> </div>
			<div class="col-md-20 AddressListButtons PhoneNumber">
			<a class="open-EditLocation fa fa-edit table_ico yellow_ico"  href="javascript:void(0)"  id="edit_<?php echo $j ?>"  data-id="<?php echo $CompanyRecords['ID'] ?>" data-lname="<?php echo $CompanyRecords['Name'] ?>" data-toggle="modal" data-target="#myModal_EditCompany" ></a> 
			<a  class="fa fa-close table_ico red_ico" id="delcompany_<?php echo $j ?>" href="javascript:void(0)"  onclick="return deleteItem('<?php echo $CompanyRecords['ID'] ?>');" ></a>
			
			<span class="rating">
				<input type="radio" value="<?php echo $CompanyRecords['ID'] ?>" class="rating-input" id="rating-input-1-5" name="rating-input-1">
				<label id="location_star_set_<?php echo $CompanyRecords['ID'] ?>" for="rating-input-1-5" class="rating-star <?php if($CompanyRecords['ID']==$UserDatacom->DefaultLocation){echo 'rating-star-selected';}?>" onclick="select_default_company_set('<?php echo $CompanyRecords['ID'] ?>')"></label>
			</span>

			</div>
            
          </div>
          <?php     } }     ?>
        </div>
      </div>
    </div>
    
  </div>
</div>
<script>

function select_default_company_set(companyid){
	
	
	
 	if (confirm("Are you sure you want to make this company default?")) {

		$(".rating-star").removeClass('rating-star-selected');
		$("#location_star_set_"+companyid).addClass('rating-star-selected');
			 $.ajax({    
						type: "POST",
          				url:  "<?php echo site_url('profile/company_set_default');?>",
          				data: {locationid:companyid},
          				success: function(data){ 
							
          				}
          		}); 
		
   	}
		return false;


}

function deleteItem(id) {
   	if (confirm("Are you sure you want to delete this company?")) {
			 $.ajax({    
						type: "POST",
          				url:  "<?php echo site_url('profile/company_delete');?>",
          				data: {locationid:id},
          				success: function(data){ 
							$("#location_managment").html(data);
							$('#myModal_AddCompany').modal('hide')
          				}
          		}); 
		
   	}
		return false;
   }
</script>

<!--Edit Company-->
<div class="modal fade" id="myModal_EditCompany" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Edit Location</h4>
      </div>
      <div class="modal-body">
      
          <div class="row">
		    <div class="form-group error"></div>
            <div class="form-group"><div class="slider_content_row_2">
              <label>Location Name <span class="color-red">*</span> </label>
             <div class="slider_txtfield"> <input type="text" class="form-control" id="locationName" placeholder="Location Name" value='' ></div>
              <div class="help-block with-errors"></div>
            </div></div>
           </div>
          <input type="hidden" id="locationid" name="locationid" value="">
			
      </div>
      <div class="modal-footer">
        <input class="btn btn-success mrg_btn_top" type="button" value="Update" id="QuickEditLocation">
      </div>
    </div>
  </div>
</div>

<!--Add Company-->
<div class="modal fade" id="myModal_AddCompany" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button aria-hidden="true" data-dismiss="modal" class="close close_custom" type="button">×</button>
        <h4 id="myModalLabel" class="modal-title">Add Location</h4>
      </div>
      <div class="modal-body">
      
          <div class="row">
		              <div class="form-group error"></div>
            <div class="form-group"><div class="slider_content_row_2">
              <label>Location Name <span class="color-red">*</span> </label>
             <div class="slider_txtfield"> <input type="text" class="form-control" name='name' id="location_Name" placeholder="Location Name" value='' ></div>
              <div class="help-block with-errors"></div>
            </div></div>
			<div class="form-group"><div class="slider_content_row_2">
              <label>Location Preset<span class="color-red">*</span> </label>
              <div class="slider_txtfield"><input type="text" class="form-control" name='preset_name' id="location_Preset" placeholder="Location Preset" value='' ></div>
              <div class="help-block with-errors"></div>
            </div></div>
           </div>
          
			
      </div>
      <div class="modal-footer">
        <input class="btn btn-success mrg_btn_top" type="button" value="Save" id="QuickAddLocation">
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
$(document).ready(function (){
  		$(document).on("click", ".open-EditLocation", function () {
			
			var locationName = $(this).data('lname');
			var locationid = $(this).data('id');
			$("#myModal_EditCompany .modal-body #locationName").val(locationName);
			$("#myModal_EditCompany .modal-body #locationid").val(locationid);
     	 
		});
		$('#QuickEditLocation').click( function() {
		
			 var locationName = $("#locationName").val();
			  var locationid = $("#locationid").val();
			if(locationName == ''){
				$('#locationName').css('border-color','red');
				return false;
			}else{
				$('#locationName').css('border-color','');
			}
				
			$.ajax({    
						type: "POST",
          				url:  "<?php echo site_url('profile/company_edit');?>",
          				data: {locationName:locationName,locationid:locationid},
          				success: function(data){ 
						if(data=='true'){
						//alert('Location Update successfully!');
						window.location.href = '<?php echo site_url("profile?pagename=locationmanagement")?>';
						}else{
						$('.error').html(data);
						}
          				}
          		}); 
			//$('#myModal_AddSalesRep').modal('hide');
      		
		});

$('.open-AddLocation').click( function() {
	$('#location_Name').val('');
	$('#location_Preset').val('');
});
$('#QuickAddLocation').click( function() {
var locationName = $("#location_Name").val();
var locationPreset = $("#location_Preset").val();
if(locationName == ''){
$('#location_Name').css('border-color','red');
return false;
}else{
$('#location_Name').css('border-color','');
}
if(locationPreset == ''){
$('#location_Preset').css('border-color','red');
return false;
}else{
$('#location_Preset').css('border-color','');
}

$.ajax({    
type: "POST",
url:  "<?php echo site_url('profile/company_add');?>",
data: {locationName:locationName,locationPreset:locationPreset},

success: function(data){ 
if(data=='true'){
//alert('Location Saved successfully!');
window.location.href = '<?php echo site_url("profile?pagename=locationmanagement")?>';
}else{
	$('.error').html(data);
}
}
}); 
//$('#myModal_AddSalesRep').modal('hide');

});

});
	</script>	