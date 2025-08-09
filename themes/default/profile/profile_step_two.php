<div id="add_venderpage" class="zprofile2">
  <div class="table-responsive">
    <div><?php echo '<p class="succeess">' .$this->session->flashdata('message').'</p>'; ?></div>
    <?php
        echo validation_errors('<p class="error">');
        echo '<p class="succeess">' .$this->session->flashdata('success_msg').'</p>';
        ?>
    <h1 class="main_title">section below will populate the business card</h1>
    <form name="profile_categories_form" id="profile_categories_form" action="post" class="top-margin">
      <input type="hidden" name="UserProfileID"  id="UserProfileID" value="<?php echo $ProfileID?>">
      <?php 
$defaultProfileCat=array();
//pr($profileCategories);
$user_profile_categories = $UserDetail[0]['ProfileCategories'];
$user_profile_categories = explode(',',$user_profile_categories);
asort($profileCategories);
foreach($profileCategories as $record)
{
	if(in_array($record['ID'],$user_profile_categories)){
		$record['selected']=$selectedparent = 'checked="checked"';	
			
	}
	$defaultProfileCat[$record['ID']]=$record;
	}
$menuProfileCat = create_tree($defaultProfileCat);

//pr($d);die;
echo '<div class="multilive"><ul>';
echo tree_builder($menuProfileCat, '<li id="page_{id}"><label><input type="checkbox" name="profileCategories[{id}]" id="profile_cat_{id}" class="childCheckBoxUser" ><span>{title}</span></label>{children}</li>'); 
echo '</ul></div>';
$xactimate = false;
$profile_category_name = array();
foreach ($profileCategories as $cat){
	$selectedparent = '';
		if(in_array($cat['ID'],$user_profile_categories)){
			if($cat['ID']!="1"){
				$profile_category_name[]=$cat['Label'];
			}else {
				$xactimate = true;
			}
		
		$selectedparent = 'checked="checked"';		
	}
?>
      <?php } ?>
      <input type ="button" value="Update Profile Categories" class="btn greenbtn" onclick="update_profile_categories();">
    </form>
  </div>
</div>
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
		$( ".childRadioButtonUser:not(:checked)").parent().siblings('ul').css('display','none');
		//$('.multilive li: li ul').css('display','none');
		
		$(".childRadioButtonUser").click(
		function() { 
			$(this).parent().parent().siblings('li').children('ul').css('display','none');
		
			$(this).parent().siblings('ul').css('display','block');
		}
);
        //Checking User 
		$(".childCheckBoxUser").click(
function() {
	if(this.checked==false){
		$(this).parent().next('ul').hide();
	}else{
		$(this).parent().next('ul').show();	
	}
	
	
$(this).parent().siblings('ul').find("input[type='checkbox']").prop('checked', this.checked);

				var that = $(this);
                var parentUL = that.parent().parent();
				var parentChk = parentUL.parent().find("input:first:not('#profile_cat_1')");
				 var oneChecked = false;				 
					parentUL.find("input").each(function(e){
						
							oneChecked = oneChecked || this.checked;						
					}
					
	);				
                //console.log(oneChecked);
				//var childlength = $(this).siblings('ul').find("input[type='checkbox']").length;
if($(this).attr('id')== 'profile_cat_1') {
					$("#Xactimate_lable").html("");
					if ($(this).prop('checked')==true){ 
						$("#Xactimate_lable").html("Xactimate");
					}				 
				}else {
					parentChk.attr("checked", oneChecked);
				}
				checkCategory();
			}
			
		);
		$(".childRadioButtonUserds").click(
			function() {
				$(this).siblings('ul').find("input[type='checkbox']").prop('checked', this.checked);
				var that = $(this);
                var parentUL = that.parent().parent();
				var parentChk = parentUL.parent().find("input:first:not('#profile_cat_1')");
				 var oneChecked = false;				 
					parentUL.find("input").each(function(e){
							oneChecked = oneChecked || this.checked;						
					}
);	
				parentChk.attr("checked", oneChecked);

			}
		);
    }
);
</script>