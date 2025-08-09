var firstNames=firstName=lastName=trade=role=0;
	//html section 
	var profileCategoriesData=$('#tradeCategoryOptionHtml').html();
	var MainCategoryOptionHtml=$('#MainCategoryOptionHtml').html();
	var firstNameHtml='<div class="dynamic_common_advance_filter"><div class="top-margin clearfix col-md-25 col-sm-50 col-xs-100" id="firstNameAdvanceFilter"><label class="text-right col-md-100 col-xs-100">First Name:</label><div class="col-md-85 col-sm-85 col-xs-85"><div class="slider_content_row"><div class="slider_txtfield"><input type="text" class="form-control" data-id="firstNameAdvanceFilter" name="first_name" id="first_name"  value=""></div></div></div><div class="col-md-15 col-sm-15 col-xs-15 text-right"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedHtml(this);"><i class="fa fa-minus"></i></a></div></div></div>';
	
	var lastNameHtml='<div class="dynamic_common_advance_filter"><div class="top-margin clearfix col-md-25 col-sm-50 col-xs-100" id="lastNameAdvanceFilter"><label class="text-right col-md-100 col-xs-100">Last Name:</label><div class="col-md-85 col-sm-85 col-xs-85"><div class="slider_content_row"><div class="slider_txtfield"><input type="text" data-id="lastNameAdvanceFilter" class="form-control" name="last_name" id="last_name"  value=""></div></div></div><div class="col-md-15 col-sm-15 col-xs-15 text-right"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedHtml(this);"><i class="fa fa-minus"></i></a></div></div></div>';
	
	var tradeHtml='<div class="dynamic_common_advance_filter"><div class="top-margin clearfix col-md-25 col-sm-50 col-xs-100"><label class="text-right col-md-100 col-xs-100">Trade: </label><div class="col-md-85 col-sm-85 col-xs-85"><div class="slider_content_row"><div class="slider_txtfield"><select class="form-control" id="profile_skill" name="profile_skill" data-id="tradeAdvanceFilter"><option value=""></option>'+profileCategoriesData+'</select></div></div></div><div class="col-md-15 col-sm-15 col-xs-15 text-right"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedHtml(this);"><i class="fa fa-minus"></i></a></div></div></div>';
	
	var roleHtml='<div class="dynamic_common_advance_filter"><div class="top-margin clearfix col-md-25 col-sm-50 col-xs-100"><label class="text-right col-md-100 col-xs-100">Role: </label><div class="col-md-85 col-sm-85 col-xs-85"><div class="slider_content_row"><div class="slider_txtfield"><select class="form-control" id="profile_skill_main" name="profile_skill_main" data-id="roleAdvanceFilter"><option value=""></option>'+MainCategoryOptionHtml+'</select></div></div></div><div class="col-md-15 col-sm-15 col-xs-15 text-right"><a href="javascript:void(0);" class="btn redbtn" onclick="removeAppendedHtml(this);"><i class="fa fa-minus"></i></a></div></div></div>';
$(document).ready(function(){
	
	
	
	//html section 
	$('.advanceFilterHide').hide();
	
	//plus icon click function
	$('#plusAdvanceFilter').click(function(){
		var currentElement=$('#advance_filter_card').val();
		
		//switch section for appending html
		$('#advance_filter_card option[value="'+currentElement+'"]').fadeOut();
		$("#advance_filter_card").val($("#advance_filter_card option:first").val());
		switch (currentElement) {
			case 'firstNameAdvanceFilter':
				if(firstName==0){
					$('#advanceFilterAppendArea').append(firstNameHtml);
					firstName=1;
				}
				break;
			case 'lastNameAdvanceFilter':
				if(lastName==0){
					$('#advanceFilterAppendArea').append(lastNameHtml);
					lastName=1;
				}
				
				break;
			case 'tradeAdvanceFilter':
				if(trade==0){
					$('#advanceFilterAppendArea').append(tradeHtml);
					trade=1;
				}
				
				break;
			case 'roleAdvanceFilter':
				if(role==0){
					$('#advanceFilterAppendArea').append(roleHtml);
					role=1;
				}
				
				break;
		}
		$('.advanceFilterHideButtons').fadeIn();
		$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
		
		$(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");
	});
	
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
		
		$(this).closest('.slider_content_row,.slider_content_row_2').removeClass("focused");
	});
	});
});

//advanceFilterCards dropdown method
$(document).on("change","#advance_filter_card",function(){
	if($(this).val()!=''){
		var currentElement=$(this).val();
		//switch section for appending html
		$('#advance_filter_card option[value="'+currentElement+'"]').fadeOut();
		$("#advance_filter_card").val($("#advance_filter_card option:first").val());
		switch (currentElement) {
			case 'firstNameAdvanceFilter':
				if(firstName==0){
					$('#advanceFilterAppendArea').append(firstNameHtml);
					firstName=1;
				}
				break;
			case 'lastNameAdvanceFilter':
				if(lastName==0){
					$('#advanceFilterAppendArea').append(lastNameHtml);
					lastName=1;
				}
				
				break;
			case 'tradeAdvanceFilter':
				if(trade==0){
					$('#advanceFilterAppendArea').append(tradeHtml);
					trade=1;
				}
				
				break;
			case 'roleAdvanceFilter':
				if(role==0){
					$('#advanceFilterAppendArea').append(roleHtml);
					role=1;
				}
				
				break;
		}
		$('.advanceFilterHideButtons').fadeIn();
		
		$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
		
		$(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");
	});
	
	$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
		
		$(this).closest('.slider_content_row,.slider_content_row_2').removeClass("focused");
	});
	}
});

//removeAppendedHtml
function removeAppendedHtml(th){
	$(th).parents('.dynamic_common_advance_filter').remove();
	var dynamicElementRemoved=$(th).parents('.dynamic_common_advance_filter').find('.form-control').attr('name');
	var currentElement=$(th).parents('.dynamic_common_advance_filter').find('.form-control').attr('data-id');
	$('#advance_filter_card option[value="'+currentElement+'"]').fadeIn();
	switch (dynamicElementRemoved) {
			case 'last_name':
				if(lastName==1){
					lastName=0;
				}
				
				break;
			case 'profile_skill':
				if(trade==1){
					trade=0;
				}
				
				break;
			case 'profile_skill_main':
				if(role==1){
					role=0;
				}
			break;
			default:
				firstName=0;
				
			break;
		}
	if($('.dynamic_common_advance_filter').length==0){
		$('.advanceFilterHideButtons').fadeOut();
	}
}
