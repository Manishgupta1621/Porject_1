var formOriginalUrl=$('.pager_white form').attr('action');
var urlChange=0;
//get url param
$.urlParam = function(name,url){
	var results = new RegExp('[\?&]' + name + '=([^&#]*)').exec(url);
	return results[1] || 0;
}
var monthNames = ["January", "February", "March", "April", "May", "June",
  "July", "August", "September", "October", "November", "December"
];


/* 
	@Developer: Ahan
	@Method: from report_common.js
	@Params: dateFormat, sitedateslashjs
	@Creation Date: 10/25/2018
	@Description: set dateFormat for datepicker plugin after re-declear of config variables.
*/
$(document).ready(function(){
	//checked posted date value
	var postedDate=$('#postedDate').val();
	//datepicker
	$('.datepicker_field_input').datepicker({
		changeYear: true,
		dateFormat: sitedateslashjs,
		onSelect: function(dateText, inst) {
			/*var date = $(inst).datepicker.formatDate('yy-mm-dd', $(inst).datepicker().('getDate'));*/
			var theDate = new Date(Date.parse($(this).datepicker('getDate')));  
			
			/*var date = $(this).val();	*/
			
			date = new Date(theDate);
			var year=date.getFullYear();
			var month=monthNames[date.getMonth()];
			var dateElement='datepickerStartDate';
			if($(this).attr('name')=='report_to'){
				dateElement='datepickerEndDate';
			}
			$('#'+dateElement).text(month+' '+year);
			
		}
	});
	
	if(!postedDate){
		var currentDate=new Date();
		var newDate = new Date(currentDate.getFullYear()-1, currentDate.getMonth(), currentDate.getDate());
		$('.datepicker_field_input:first').datepicker("setDate",newDate); 
		$('.datepicker_field_input:last').datepicker("setDate",currentDate); 
	}
	//datepicker_field
	$(".datepicker_field:first").click(function(){ $('.datepicker_field_input:first').datepicker().datepicker( "show" );});
	$(".datepicker_field:last").click(function(){ $('.datepicker_field_input:last').datepicker().datepicker( "show" );});
	
	$(".datepicker_field_account").click(function(){ $(this).find('.datepicker_field_input').datepicker().datepicker( "show" );});
	
	
	$("#start_date_job,.datepicker_field1:first").click(function(){ $('#start_date_job').datepicker().datepicker( "show" );});
	$("#end_date_job,.datepicker_field1:last").click(function(){ $('#end_date_job').datepicker().datepicker( "show" );});
	
	//focused
    $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
        $(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");
		$(this).closest('.slider_content_row,.slider_content_row_2').addClass("focused");
	});
    $(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
        $(this).closest('.slider_content_row,.slider_content_row_2').removeClass("focused");
	});
	
	//form
	$('.pager_white form').attr('action',formOriginalUrl);
});


$(window).on('load', function(){

	if(window.location.search.indexOf('ASpage_name')==-1 && window.location.search.indexOf('inactiveJobs')==-1 && window.location.search.indexOf('cappedJobs')==-1){
		window.history.pushState('', '', formOriginalUrl);
	}
	
});
//Filter by salesman commission report
$(document).on("click",".commissionReportRightCheckbox",function(){
	//check job status value empty or not
	var jobStatusValue=$("select[name='jobStatus']").val();
	includeFilterFunction(jobStatusValue,this);
});

//only active and capped checkbox
$(document).on("click",".jobReportCheckbox",function(){
	$(".jobReportCheckbox").prop("checked",false);
	$(this).prop("checked",true);
});


//job status on change
$(document).on("change","select[name='jobStatus']",function(){
	var current=$(this).val();
	//includeFilterFunction(current);
});

//IncludeFilterFunction
function includeFilterFunction(jobStatusValue,th=''){
	/* if(jobStatusValue!=''){
		$(".commissionReportRightCheckbox").prop("checked",false);
		$('#includeCheckedError').text('Job status filter already  added');
	}else{
		$('#includeCheckedError').text(''); */
		var name=$(th).attr('name');
		if($(th).is(':checked')){ window.location.href=jobCapperBaseUrl+"reports/commission?"+name+"=1"; }
		
	/* } */
}


/*Quick Search Client Name and Job# */
$('.job_client').autocomplete({
	source: function( request, response ) {
		$.ajax({
			url : jobCapperBaseUrl+'jobs/auto_complete_client',
			dataType: "json",
			method: 'post',
			beforeSend:function(){
				$('.client_job').val(request.term);
			},
			data: {
				job_client: request.term,
			},
			success: function( data ) {
				response( $.map( data, function( item ) {
					return {
						label: item.Name  ,
						value: item.Name ,
						data : item
					}
				}));
			}
		});
	},
 	autoFocus: true, 
  	minLength: 0,
  	select: function( event, ui ) {	
		$('.job_client').val(ui.item.data.Name);	
		$('.client_job').val(ui.item.data.Name);	
		$('.client').val(ui.item.data.ClientID);		
	},
	create: function () {
         //$(this).autocomplete(".client", '');
    },
	change: function (event, ui) {
         if (ui.item === null) {              
             
         }
       }	

 });
 
//change status functionality
function changeJobStatus(status_id, job_id){
	if (confirm("Are you sure you want to change the  job status this job?")) {
		$.ajax({
			type: "post",
			url:  jobCapperBaseUrl+'jobs/updatejobstatus',
			data: {status_id : status_id,job_id:job_id},				
			success: function(resp){}
		});
	}	
}


//common hideRightSlide
/*function hideRightSlide(){
	$('.show_right_panel div.container').remove();
	$(".right_panel").removeClass("show_right_panel");
	$("body").removeClass("push");
	hideSlideAll();
	$('#loading-jobcapper-slide').show();
}

//common hideSlideAll
function hideSlideAll(){ $('.docSectionSlideAdd').hide(); }*/
	
//CANCEL BUTTON FUNCTIONALITY
$(document).on("click","form#addpayment button.double_btn.redbtn,.right_panel_close_trigger",function(e) {
	e.preventDefault();
	hideRightSlide();		
});

/*//get vendor html content
function getEmpType(empid){
	$.ajax({
		type: "post",
		url:  jobCapperBaseUrl+"jobpayment/getRecipient/"+empid,
		data: {job_base_id : JobBaseID},
		success: function(resp){
			$('#People_div').html(resp);	
		}
	});
}

//change payment type method
function change_payment_type(payment_type_value){
	$("#payment_check_option").hide();
	$('#check').attr('data-parsley-required', 'false');
		
	if(payment_type_value == PAYMENT_TYPE_CHECK){	
		$('#check').attr('data-parsley-required', 'true');
		$("#payment_check_option").show();
	}
	if(payment_type_value == PAYMENT_TYPE_CREDIT_CARD){		
		$("input[name='expense_account_id']").val('Accounts Payable');
		$('#Account_id').val(PAYMENT_CATEGORY_ACCOUNT_PAYABLE_ID);
	}else {
		$("input[name='expense_account_id']").val('');
		$('#Account_id').val('');
	}
	$("#Account_auto_id option").show();
	if(APPENDPAYMENTELEMENT!='jobViewClientPayment'){ AccountPaymentTypeSelectionExpense(payment_type_value);}
}*/

// var selectedIndexExpense=0;
// function AccountPaymentTypeSelectionExpense(payment_type_value){
	// $('.jobcapperAccountJob').hide();
	// $("#Account_auto_id option").each(function(){
		// var currentText=$(this).text().toLowerCase();
		// switch(payment_type_value){
			// case '1':
			// case '6':
			// if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
				// $(this).show();
				// if(selectedIndexExpense==0){
					// selectedIndexExpense=$(this).val();
				// }
			// }
			// break;
			// case '2':// this contion was removed by shakti || currentText.indexOf('undeposited funds')>=0
			// if(currentText.indexOf('cash')>=0){
				// $(this).show();
				// if($(this).data('category')=='Cash'){
					// selectedIndexExpense=$(this).val();
				// }
			// }
			// break;
			// case '3':
			// /*edited on 2/2/2018 according to Robert*/
			// if(($(this).data('category')=='Credit Card') || ($(this).data('category')=='Accounts Payable' && $(this).data('type')=='Liability') || ($(this).data('type')=='Asset' && $(this).data('category')=='Bank')){
				// $(this).show();
				// if(currentText.indexOf('accounts payable')>=0){
					// selectedIndexExpense=$(this).val();
				// }
			// }
			// break;
			// case '4':
			// if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
				// $(this).show();
				// if(selectedIndexExpense==0){
					// selectedIndexExpense=$(this).val();
				// }
			// }
			// break;
			// case '5':
			// if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
				// $(this).show();
				// if(selectedIndexExpense==0){
					// selectedIndexExpense=$(this).val();
				// }
			// }
			// if(currentText.indexOf('accounts payable')>=0){
				// $(this).show();
			// }
			// if(currentText.indexOf('cash')>=0){
				// $(this).show();
			// }
			// break;
			// case '7':
			// if(($(this).data('type')=='Liability') && ($(this).data('category')=='Accounts Payable')){
				// $(this).show();
				// if(selectedIndexExpense==0){
					// selectedIndexExpense=$(this).val();
				// }
			// }
			// break;
		// }
	// });
	// $("#Account_auto_id").val(selectedIndexExpense);
	// selectedIndexExpense=0;
// }

//quick add sales
$(document).on('click','#QuickAddSales',function() {
	var formId=$(this).parents('form').attr('id');
	var filter = /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
	$("#addtype").val('Salesperson');
	$("#PeopleType").val('Salesperson');
	$("#Person-Commission-Option").hide();
	var AddPeopleType = $("#addtype").val();
	if(AddPeopleType=='Salesperson'){ 
		$("#Person-Commission-Option").show();
	}
	var EmailAddress = $("form#"+formId+" input#EmailAddress").val();
	var LastName = $("form#"+formId+" input#LastName").val();
	var FirstName = $("form#"+formId+" input#FirstName").val();
	if(FirstName == ''){
		$("form#"+formId+" input#FirstName").css('border-color','red');
		return false;
	}else{
		$("form#"+formId+" input#FirstName").css('border-color','');
	}
	if(LastName == ''){
		$("form#"+formId+" input#LastName").css('border-color','red');
		return false;
	}else{
		$("form#"+formId+" input#LastName").css('border-color','');
	}
	if (EmailAddress!='' && !filter.test(EmailAddress)) {
		$("form#"+formId+" input#EmailAddress").css('border-color','red');
		$("form#"+formId+" input#EmailAddress").focus();
		return false;
	}else{
      	$("form#"+formId+" input#EmailAddress").css('border-color','');
    }
			
	//ajax function
    $.ajax({    
		type: "post",
        url:  jobCapperBaseUrl+'jobs/addpeople',
		data: {FirstName : FirstName,LastName : LastName,EmailAddress : EmailAddress, PeopleType : AddPeopleType},
        dataType: "json",					
        success: function(data){ 
			if(AddPeopleType == 'Salesperson'){
				$('#sales_person_popup').append($('<option>', {
					value: data,
					text: FirstName+' '+LastName, 
				}));
				$('#recipient').val(data);
				$('#sales_person').val(FirstName+' '+LastName);
			} 
        }
    });
	$('#myModal_AddSalesRep').modal('hide');
});

//MODAL POP SHOWN	
$(document).on("click","#row_modal_1",function(){
	$('form#addpayment div#myModal_1').modal('show');
	$('form#editpayment div#myModal_1').modal('show');
});	

//quick add save
$(document).on('click','#QuickAddSave',function() {
	var selectedSalesPersonText = $( "#sales_person_popup option:selected" ).text();
	var selectedSalesPersonValue = $( "#sales_person_popup option:selected" ).val();
	$("#sales_person").val(selectedSalesPersonText);
	$("#recipient").val(selectedSalesPersonValue);
	$('form#addpayment div#myModal_1').modal('hide');
});


//addSalesRepPayment
var APPENDPAYMENTELEMENT='';
function addSalesRepPayment(urls,title,appendId,recipient,recipient_name){
	if(IsSubscriptionOver == 'yes') {
		$('#subscriptionOverMessage').modal('show');       
		return false;
	}
	showRightSlide();
	/*  
		@Developer: Ahan
		@Method: from report_common.js
		@Params: 
		@Creation Date: 11/14/2018
		@Description: remove anchor
	*/
	$(".right_panel").unwrap();
	$('.show_right_panel h1.panel_title').text(title);
	APPENDPAYMENTELEMENT=appendId;
	
	//ajax
	$.ajax({
		url:urls ,
		type: "get",
		async: false,
		success: function(data){		
			if(data==''){
				window.location.href=jobCapperBaseUrl+"login";
				return false;
			}
			var result=$.parseHTML(data);
			var html=$(result).find('#add_venderpage').html();
			$('#loading-jobcapper-slide').fadeOut(1000);
			$('.show_right_panel div.container').remove();
			if($('.empty_row_payment').length>0){
				$('.empty_row_payment').remove();
			}
			$('.panel_title').after(html);
			$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").focus(function() {
				$(this).closest('.slider_content_row').addClass("focused");
			});
			$(".slider_txtfield input,.slider_txtfield select,.slider_txtfield textarea").blur(function() {
				$(this).closest('.slider_content_row').removeClass("focused");
			});
			$(".accordion").accordion({
				collapsible: true, 
				autoHeight: false, 
				animated: 'swing',
				changestart: function(event, ui) {
					child.accordion("activate", false); 
				},
				activate: function(event, ui) {
					var scrollTop = $(".accordion").scrollTop();
					if(!ui.newHeader.length) return;
					var top = $(ui.newHeader).offset().top;
					$("html,body").animate({
						scrollTop: scrollTop + top - 35
					}, "fast");
				}
			});
			$('.mobile_only_table .table_head_parent .table_row .table_head').each(function(){
				var currentThIndex=$(this).index();
				var currentThText=$(this).text();
				var elemnt=parseInt(currentThIndex)+1;
				$(".mobile_only_table .table_data_parent .table_row .table_data:nth-child("+elemnt+")").append("<span class='responsive_headings'>"+currentThText+"</span>");
			});
			if(appendId=='jobViewClientPayment'){				 
				if($("#payment_type").val() == PAYMENT_TYPE_CHECK){
					$("#Account_auto_id").val(UndepositedID);
				}				 
			}
			getEmpType($.urlParam('param',urls));//get vendor,subbcontractor and manager dropdown
				
			//datepicker
			$("#payment_date_add").datepicker();
			$( "#payment_date_add" ).datepicker( "option", "dateFormat", "m/d/y" );
			$("#payment_date_edit").datepicker();
			$( "#payment_date_edit" ).datepicker( "option", "dateFormat", "m/d/y" );
			$("#payment_date_add").datepicker('setDate', new Date());
			$('.viewJobTopHeader').find('.heading-type-main').remove();
			$('.mrgnnHeadtitle').remove();
			$('form#addpayment a#row_modal_1').attr('data-target','myModal_1_sales');
			$('#Account_auto_id').parents('.slider_content_row').prev().show();
			$('#Account_auto_id').parents('.slider_content_row').prev().prev().show();
			$("input[name='expense_account_id']").val('Contract Labor');
			$('#Account_id').val('<?php echo PAYMENT_CATEGORY_DEFAULT_SUBCONTROCTOR_PAYMENT_ID;?>');
			$(".perMask").maskMoney({thousands:'', decimal:'.', allowZero:true, suffix: ' %'});
			$(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
			$(".phone_number").mask("(999)-999-9999");
			
			//payment type section
			change_payment_type('1');
			$('#sales_person').autocomplete({
				source: function( request, response ) {
					$.ajax({
						url : jobCapperBaseUrl+'jobpayment/sales_person_autocomplete',
						dataType: "json",
						method: 'post',
						data: {
							sales_person_name: request.term,
						},
						success: function( data ) {
							response( $.map( data, function( item ) {
								return {
									label: item.PersonName  ,
									value: item.PersonName ,
									data : item
								}
							}));
						}
					});
				},
				autoFocus: true, 
				minLength: 0,
				select: function( event, ui ) {	
					$('#recipient').val(ui.item.data.PersonID);		
				}	
			});
			$('form#addpayment input#recipient').val(recipient);
			$('form#addpayment input#sales_person').val(recipient_name);
		}     
	});
}

//keypress event bind to search
$(document).on("keypress",function(e){
	if(e.keyCode==13){
		$("#submitReport").click();
	}
});

$('.datepicker_field_input').keydown(function(e) {
	if(e.keyCode==13){
		$("#submitReport").click();
	}
});

//print button click
$(document).on("click",".printReport",function(){
	$('.pager_white form').attr('action',formOriginalUrl+'?print=yes');
	$('.pager_white form').submit();
});
