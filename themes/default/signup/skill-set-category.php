<?php $user_profile_categories = '';
$user_profile_categories = explode(',',$user_profile_categories);
$profile_category_name = array();
foreach ($profileCategories as $cat){
	$selectedparent = '';
		if(in_array($cat['ID'],$user_profile_categories)){
		if($cat['ID']!="1"){
			$profile_category_name[]=$cat['Label'];
		}
		
		$selectedparent = 'checked="checked"';		
	} }?>

<link rel="stylesheet" href="<?php echo SITE_THEME;?>default/assets/css/skill-tab.css">
<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui-new.js"></script>
<script type="text/javascript">

function showskills_on_card(){
	$('.business-card-profile-categories-custom').html("");
	$('.maintabs li').each(function(){
		var $this = $(this);
		var currenttab=$this.find('a').attr('href');
		var currenttabtxt=$this.find('a').html();
		var found=0;
		var tabhtml='<strong>'+currenttabtxt+'</strong> : ';
		if($(currenttab+' h5').children('input').is(':checked')){
			found++;
			tabhtml+=$(currenttab+' h5').children('span').text()+', ';
		}
		$(currenttab+' li').each(function(){
			if(found<4){			
				if($(this).children('input').is(':checked')){
					found++;
					tabhtml+=$(this).children('span').text()+', ';
				}
			}			
		});
		if(found>0){
			$this.children('input').val("yes");
			//$this.css('border','2px solid red');
			tabhtml = tabhtml.slice(0, -2);
			$('.business-card-profile-categories-custom').append(tabhtml+'<br>');
		}else{
			$this.children('input').val("no");
			//$this.css('border','2px solid green');
		}
	});
}

$( document ).ready(function() {
	showskills_on_card();
$('.tab_container div div ul input').click(function(){
		showskills_on_card();
	});	
	
$('.tab_container h5 input').click(function(){	
	showskills_on_card();
/*	if($(this).is(':checked')){
		$(this).parent().siblings().find('input').attr('checked', "checked");
	}else{
		$(this).parent().siblings().find('input').attr('checked', false);
	}
*/

});
$('.tab_container h5 a').click(function(){
$(this).parent().siblings().find('input').attr('checked', false);
showskills_on_card();
});
$('#verticaltabs')
    .tabs()
    .addClass('ui-tabs-vertical ui-helper-clearfix');
	});

</script>

<input type="hidden" name="UserProfileID"  id="UserProfileID" value="<?php echo $ProfileID?>">
<div class="tab_container">
  <div id="verticaltabs">
    <ul class="maintabs">
	<?php foreach($profileCategories as $record){ 
			$selectedP = 'no';
			if(in_array($record['ID'],$user_profile_categories)){
					$selectedP = 'yes"';		
			}
	?>
      <li> <a href="#skill-<?php echo $record['ID'];?>"><?php echo $record['Label'];?></a>
		<input type="text" name="ParentCatProfile[<?php echo $record['ID'];?>]" value="<?php echo $selectedP;?>">
	  </li>
      
	  <?php } ?>
    </ul>
	<?php foreach($profileCategories as $record){
			$selectedparent = '';
			if(in_array($record['ID'],$user_profile_categories)){
				if($record['ID']!="1"){
					$profile_category_name[]=$record['Label'];
				}
			$selectedparent = 'checked="checked"';		
			}

	?>
    <div id="skill-<?php echo $record['ID'];?>">
      <h5>
	  <?php  foreach($record['ChildCategories'] as $child){
		if($child['Label']=='General') {
			$selectedChild = '';
			if(in_array($child['ID'],$user_profile_categories)){
			$profile_category_name[]=$child['Label'];
				$selectedChild = 'checked="checked"';		
			}
		?>		
		
	  <input type="checkbox"  name="profileCategories[<?php echo $child['ID'];?>]" class="childCheckBoxUser chk<?php echo $record['ID'] ?>" <?php echo $selectedChild;?>  /><span><?php echo $child['Label'];?></span>
	  <?php } } ?>
	<a href="javascript:void(0);">Uncheck all</a></h5>
       <ul class="skilss_list">
	   <?php foreach($record['ChildCategories'] as $child){
	   if($child['Label']!='General'){
		$selectedChild = '';
			if(in_array($child['ID'],$user_profile_categories)){
			$profile_category_name[]=$child['Label'];
				$selectedChild = 'checked="checked"';		
			}
	   ?>
        <li><input type="checkbox"  name="profileCategories[<?php echo $child['ID'];?>]" class="childCheckBoxUser chk<?php echo $record['ID'] ?>" <?php echo $selectedChild;?>  /><span><?php echo $child['Label'];?></span></li>
		<?php } } ?>
		</ul>
      <div class="clear"></div>
    </div>
	<?php } ?>
  </div>
  <div class="clear"></div>
</div>
