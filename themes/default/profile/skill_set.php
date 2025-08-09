<?php  $CI =& get_instance();
$user_profile_categories=array();
if($CI->uri->segment(1)!=' home' && $CI->uri->segment(2)!='free_account'){
	$user_profile_categories = $UserDetail[0]['ProfileCategories'];
	$user_profile_categories = explode(',',$user_profile_categories);
}
$profile_category_name = array();


foreach ($profileCategories as $cat){
	$selectedparent = '';
		if(in_array($cat['ID'],$user_profile_categories)){
		if($cat['ID']!="1"){
			$profile_category_name[]=$cat['Label'];
		}		
		$selectedparent = 'checked="checked"';		
	} }
	//echo $selectedparent;
	
	
	?>

<script src="<?php echo SITE_THEME;?>default/assets/js/jquery-ui-new.js"></script>
<script type="text/javascript">
var skillName=[];
function showskills_on_card(){
	//$('.business-card-profile-categories-custom').html("");
	$('.maintabs li').each(function(){
		var $this = $(this);
		var currenttab=$this.find('a').attr('href');
	if(!$this.hasClass('vendor-sales-icons'))
	{
	  var currenttabtxt=$this.find('a').html();		
	 	
		var found=0;
		var tabhtml='<strong>'+currenttabtxt+'</strong>';
		if($(currenttab+' h5').children('input').is(':checked')){
			found++;
			tabhtml+="<i>"+$(currenttab+' h5').children('span').text();+"</i>";
		}
		$(currenttab+' li').each(function(){
			if(found<5){			
				if($(this).children('input').is(':checked')){
					found++;
					//alert($(this).children('span').text());
					//tabhtml+=$(this).children('span').text()+', ';
					tabhtml+="<span title='' data-toggle='tooltip' data-original-title='"+$(this).children('span').text()+"'><img height='30' width='30' src='<?php echo base_url()?>themes/default/assets/images/tradeimages/"+$(this).children('b').text()+"'/></span>";
				}
				
			}			
		});
		if(found>0){
			$this.children('input').val("yes");
			//$this.css('border','2px solid red');
			tabhtml = tabhtml.slice(0, -2);
			$('.BusinessCardIconCommon-Manager').html(tabhtml);
		}else{
			$this.children('input').val("no");
			//$this.css('border','2px solid green');
		}
	}
	});
	 $('[data-toggle="tooltip"]').tooltip();
}

$( document ).ready(function() {

	var $tabs = $('#verticaltabs').tabs({
		activate: function (event, ui) {
			$('#verticaltabs').tabs('option', 'active',2);
		}
	}).addClass('ui-tabs-vertical ui-helper-clearfix');
		$('.skill_set_tab').click(function (event) {
			event.preventDefault();
			$('#ui-id-1').click();
	});
	


	showskills_on_card();
	
	
$('.tab_container div div ul input').click(function(){
		var th='li.vendor-sales-icons input';
		showskills_on_card();
		showskills_Vendors_card(th,'children','');
	});	
	
$('.tab_container h5 input').click(function(){
	if($(this).is(':checked')){
		$(this).parent().siblings().find('input').attr('disabled', true);
	}else{
		$(this).parent().siblings().find('input').attr('disabled', false);
	}
	
	showskills_on_card();
	

});

$('.tab_container div#skill-2 h5 input').click(function(){
	if($(this).is(':checked')){
		$(this).parent().siblings().find('input').attr('disabled', true);
	}else{
		$(this).parent().siblings().find('input').attr('disabled', false);
	}
	var th='li.vendor-sales-icons input';
	
	showskills_Vendors_card(th,'','general');


});

<!---- Jquery for Vendor Salesperson and Controller icons--->

$('li.vendor-sales-icons input').click(function(){
	
	
	var th=$(this);
	 
	 
	 
	showskills_Vendors_card(th,'','');
});


<!----------------------------------------------------------->

$('.tab_container h5 a').click(function(){
	

	if($('.tab_container h5 input').is(':checked')){
		
		
		return false;
	}
	if($(this).hasClass('skillSetCheckedAll')){
		$(this).parent().siblings().find('input').attr('checked', true);
	}else{
		$(this).parent().siblings().find('input').attr('checked', false);
	}

/*if(!($('.tab_container ul.maintabs li').hasClass('vendor-sales-icons'))
{	
showskills_on_card();
}*/

showskills_on_card();
});

	
	
});
	
	
	
	

</script>

<input type="hidden" name="UserProfileID"  id="UserProfileID" value="<?php echo $ProfileID?>">
<div class="tab_container">
  <div id="verticaltabs">
    <ul class="maintabs">		

	 <li   class='vendor-sales-icons'> 
		 	<?php  
			$skillSetTab=2;
			foreach($profileCategories as $record)
	       { 
			  if($record['Label']=="Materials Vendor" || $record['Label']=="Sales Person" || $record['Label']=="Contractor" || $record['Label']=="Installer")
			  { 
					$selectedP = 'no';
					$check_disabled='';
					
			
					if(in_array($record['ID'],$user_profile_categories))
					{
							$selectedP = 'yes"';		
					}		     
	?>   
		 
		 <div class="checkgroup">
			 
			 
		 <input  <?php if(in_array($record['ID'],$user_profile_categories)){echo "checked";}   ?> onclick=setValskill(this) type='checkbox' class='sales_vendor_icons' name="ParentCatProfile[<?php echo $record['ID'];?>]" value="<?php echo $selectedP;?>" id='show_icons_<?php echo str_replace(' ','-',$record['Label']); ?>'><a href="#skill-<?php echo $skillSetTab;?> " class="skill_set_tab"><span><?php echo $record['Label'];?></span></a>
		 
		 
		 
	
		 </div>
		 
		     
	  <?php  } 
		$skillSetTab++;
	  } ?>
	  </li> 
	  
	  
	  
		
	<?php foreach($profileCategories as $record)
	       { 
			  if($record['ID']!="2" && $record['ID']!="1" && $record['ID']!="3" && $record['ID']!="5" && $record['ID']!="6")
			  { 
					$selectedP = 'no';
					if(in_array($record['ID'],$user_profile_categories))
					{
							$selectedP = 'yes"';		
					}
		     
	?>
	<input type="hidden" name="ParentCatProfile[<?php echo $record['ID'];?>]" value="<?php echo $selectedP;?>">
      <li > <a href="#skill-<?php echo $record['ID'];?>"><?php echo $record['Label'];?></a>
		
	  </li>
      
	  <?php  } } ?>
    </ul>
    
    
    <!-------- Show sales person,contractor,installer ---------->
     

    
    
    
    <!------------------------------>
    
    
	<?php foreach($profileCategories as $record){
			$selectedparent = '';
			
		if($record['ID']!="1"  && $record['ID']!="3" && $record['ID']!="5"&& $record['ID']!="6"){
			if(in_array($record['ID'],$user_profile_categories)){
			
					$profile_category_name[]=$record['Label'];
				
				$selectedparent = 'checked="checked"';		
			}

	?>
    <div id="skill-<?php echo $record['ID'];?>" class="ui-tabs-panel ui-widget-content ui-corner-bottom" aria-labelledby="ui-id-2" role="tabpanel" aria-expanded="false" aria-hidden="true">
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
	  <?php }  } ?>
	  <?php /* ?><input type="checkbox" name="profileCategories[<?php echo $record['ID'];?>]" class="parentCheckBoxUser" <?php echo $selectedparent;?> onclick="checkskilset()" /><span>General</span><?php */ ?><a class="skillSetCheckedAll" href="javascript:void(0);">Check all</a><a href="javascript:void(0);">Uncheck all</a></h5>
       <ul class="skilss_list">
	   <?php 
	   //echo "<pre>";print_r($record['ChildCategories']);die;
	   foreach($record['ChildCategories'] as $child){
	   if($child['Label']!='General'){
		$selectedChild = '';
			if(in_array($child['ID'],$user_profile_categories)){
			$profile_category_name[]=$child['Label'];
				$selectedChild = 'checked="checked"';		
			}
			if($record['Label']=='Manager'){
				$icon_skillset="ico_".str_replace(" ","_",$child['Label']).".png";
			}else{
				$icon_skillset=$child['business_icon'];
			}	
	   ?>
        <li><input type="checkbox" name="profileCategories[<?php echo $child['ID'];?>]" class="childCheckBoxUser chk<?php echo $record['ID'] ?>" <?php echo $selectedChild;?>  />
		<img width="30" height="30" src="<?php echo base_url()?>themes/default/assets/images/tradeimages/<?php echo $icon_skillset?>">
		<span><?php echo $child['Label'];?></span><b style="display:none;"><?php echo $icon_skillset?></b></li>
		<?php } } ?>
		</ul>
      <div class="clear"></div>
    </div>
	<?php } } ?>
	
	<!--- FOr material------>

	
	<!--end-->
	
  </div>
  <div class="clear"></div>
</div>
<div class="UpdateBusinessCardBtn"><input type ="button" value="Update Business Card" class="btn greenbtn" onclick="update_profile_categories();"></div>

<script>
function update_profile_categories(){
	  jQuery(document).ajaxStart(function () {	  //show ajax indicator
		ajaxindicatorstart('loading data.. please wait..');
		}).ajaxStop(function () {	  //hide ajax indicator
		ajaxindicatorstop();
		});
					
					$.ajax({ 
						type: "POST",
          				url:  "<?php echo site_url('profile/save_profile_categories');?>",
          				data: $("#profile_categories_form_user").serialize(),
          				dataType: "json",								
          				success: function(data){  						
								
          					  
          				}
          		});
	
}

$(document).on("click","ul.skilss_list li",function(){
	
	var $radioButtons = $('.skilss_list li input[type="checkbox"]');
    $radioButtons.click(function() {
        $radioButtons.each(function() {
            $(this).parent().toggleClass('active', this.checked);
        });
    });
	
	if($('.tab_container h5 input').is(':checked')){
		return false;
	}
	$(this).find('.childCheckBoxUser').attr('disabled',false);
});

/*
function checkVendorClass(th)
{
	if($(th).hasClass('ui-tabs-active'))
	{		
	   $('input.sales_vendor_icons').removeAttr('disabled');	
	}
	
}

function disabledVenodr(th)
{   	
 	 $('input.sales_vendor_icons').prop('disabled',true);
}*/
/*
function check_icons(id,th)
{
	
	 $('input.sales_vendor_icons').removeAttr('disabled');
	//$('div#skill-4').hide();
	/*if($(th).is(':checked'))
	{
		//$('div#skill-'+id).show();
   	   $('input.sales_vendor_icons').removeAttr('disabled');
   	}
   	else
   	{
		
		 $(th).parents('li').find('.sales_vendor_icons').not(':eq(0)').prop('disabled',true);
		  $(th).parents('li').find('.sales_vendor_icons').not(':eq(0)').prop('checked',false);
	]
	
	
	
}*/

function setValskill(th)
{
 if($(th).is(':checked'))
  {
    $(th).val('yes');
  }	
  else
  {
	   $(th).val('no');
   }
}
function showskills_Vendors_card(th,type,listname)
{
	  $('.BusinessCard-Vendorskill').empty()
	  
	 var currentSkilltab = $(th).find('a').attr('href');
	 var vendorHtml='';
	 
	 if(type!='children')
	 {
		 if(!$(th).is(':checked'))
		 {
			var removeSkill= $(th).parent().find('a span').text();
			console.log(removeSkill); 
			removeSkill=skillName.indexOf(removeSkill);
			if(removeSkill!=-1)
			{
				skillName.splice(removeSkill,1);
				
			}
		
		 }else{
			 
			 if(listname !='general')
                 {
		           skillName.push($(th).parent().find('a span').text());
		         }
		         else
		         {
				    skillName;
			     }	 
		}
		 
	}
	//console.log(skillName.length);
	
	 if (skillName.length === 0) {
       $('.BusinessCard-Vendorskill').empty();
       return true;
     }
     
    
    
      vendorHtml='<strong>'+skillName+'</strong>';
	 var currenttab=$(th).parent().find('a').attr('href');
	 var found=0;
	
	 if($(currenttab+' h5').children('input').is(':checked')){
			found++;
			vendorHtml+="<i>"+$(currenttab+' h5').children('span').text()+"</i>";
	}
	
	$(currenttab+' li').each(function(){
		if(found<5){			
			if($(this).children('input').is(':checked')){
				found++;
				vendorHtml+="<span title='' data-toggle='tooltip' data-original-title='"+$(this).children('span').text()+"'><img height='30' width='30' src='<?php echo base_url()?>themes/default/assets/images/tradeimages/"+$(this).children('b').text()+"'/></span>";
			}
				
		}			
	});
	 

	 $('.BusinessCard-Vendorskill').html(vendorHtml);

}

$(document).ready(function(){
	//$('.tab_container div div ul input').click();
	//showskills_Vendors_card('li.vendor-sales-icons input','children');
	$('li.vendor-sales-icons input').each(function(){
		if($(this).is(':checked')){
			
			var th=$(this);
			showskills_Vendors_card(th,'','');
		}
	});
	
	
	
		
	
});

</script>

<style>
.show_main_categories {
  left: 4%;
  position: absolute;
  top: 33%;
  z-index: 2147483647;
}
</style>
