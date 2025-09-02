<link href="<?php echo SITE_THEME;?>default/assets/lightbox/dist/ekko-lightbox.min.css" rel="stylesheet">
<div class="ProfileInnerWrapper">
  <div id="add_venderpage"> 
    <!--end row--> 
    <!-- Start Profile Category  Area-->
    <div  class="zprofile2">
      <div class="table-responsive">
        <hr>
        <div class="form_userprofile">
          <div class="JabcrapperAccountSettingTabs">
            <div class="AccountSettingNavTabs">
              <div id='tabs'>
                <ul class="nav nav-tabs ProfileNavTabs">
                  <li class="active"><a href="#acc_settings" data-toggle="tab">account settings</a></li>
                  <li class=""><a href="#emp_category" data-toggle="tab">skill set</a></li>
                </ul>
              </div>
            </div>
            <div class="tab-content">
              <div class="tab-pane active" id="acc_settings">
                <div class="JabCrapperTabcontents">
                  <div class="col-md-50 JobCrapperLeftSide"> </div>
                  <div class="col-md-50 JobCrapperRightSide">
                    <div class="JobCrapperContactDetail"> </div>
                    <div class="JobCrapperAddressDetail"> </div>
                  </div>
                </div>
              </div>
              <div id="emp_category" class="tab-pane">
                <?php include 'profile_step_two.php';?>
              </div>
            </div>
          </div>
          <!--start first col--> 
          <!--end first col--> 
        </div>
      </div>
    </div>
    <!-- End Profile Category   Area--> 
  </div>
</div>
<script src="<?php echo SITE_THEME;?>default/assets/lightbox/dist/ekko-lightbox.min.js"></script> 
<script type="text/javascript">
$(document).ready(function ($) {
// delegate calls to data-toggle="lightbox"
$(document).delegate('*[data-toggle="lightbox"]:not([data-gallery="navigateTo"])', 'click', function(event) {
event.preventDefault();
return $(this).ekkoLightbox({
onShown: function() {
if (window.console) {
return console.log('Checking our the events huh?');
}
},
onNavigate: function(direction, itemIndex) {
if (window.console) {
return console.log('Navigating '+direction+'. Current item: '+itemIndex);
}
}
});
});
});
$(document).ready(
    function() {
        //Checking User 
		$(".childCheckBoxUser").click(
			function() {
			$(this).siblings('ul').find("input[type='checkbox']").prop('checked', this.checked);
				var that = $(this);
				
				
                var parentUL = that.parent().parent();
				var parentChk = parentUL.parent().find("input:first:not('#profile_cat_1')");
				
                var oneChecked = false;
					parentUL.find("input").each(function(e){
							oneChecked = oneChecked || this.checked;}
);
  //console.log(oneChecked);
				//var childlength = $(this).siblings('ul').find("input[type='checkbox']").length;
				if($(this).attr('id')== 'profile_cat_1') {
					$("#Xactimate_lable").html("");
					if ($(this).prop('checked')==true){ 
						$("#Xactimate_lable").html("<img src='<?php echo SITE_THEME;?>default/assets/images/xactimate_ico.png'/>Xactimates");
					}
				 
				}else {
					parentChk.attr("checked", oneChecked);
				}
				checkCategory();
}
);
 }
);
function update_profile_categories(){
	  jQuery(document).ajaxStart(function () {	  //show ajax indicator
		ajaxindicatorstart('loading data.. please wait..');
  }).ajaxStop(function () {	  //hide ajax indicator
		ajaxindicatorstop();
  });
					$.ajax({   	type: "POST",
          				url:  "<?php echo site_url('profile/save_profile_categories');?>",
          				data: $("#profile_categories_form").serialize(),
          				dataType: "json",					
          				success: function(data){  						
}
});
	}

</script>
<div class="modal fade" id="myModal_1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
