	//get ucfirst
	$.ucfirst=function(str,force){
	  str=force ? str.toLowerCase() : str;
	  return str.replace(/(\b)([a-zA-Z])/,
		function(firstLetter){
		   return   firstLetter.toUpperCase();
		});
	}

	$(document).ready(function(){
		hideSlideAll();//hide all slides
	});

	//common hideSlideAll
	function hideSlideAll(){
		$('#noteSectionSlideAdd,#noteSectionSlideEdit,#crewSectionAdd').hide();
		$('.docSectionSlideAdd').hide();
		$('#assignedSalesPersonJob').hide();
	}

	/*
	*********************************************
	* Page scroll js							*
	*********************************************
	*/

	$(window).scroll(function () {

		if ($(window).scrollTop() > 100) {



			$('.scrollup').fadeIn();

		} else {

			$('.scrollup').fadeOut();

		}
	});






	$(window).scroll(function () {
	 

		if (($(window).scrollTop()+$( window ).height()+10) > $(document).height() ) {

			$('.scrolldown').fadeOut();			 

		} else {

			 $('.scrolldown').fadeIn();         

		}		

	});

	$(document).ready(function(){
		$('.scrolldown').click(function () {

			$('html, body').animate({ scrollTop: $(document).height() }, 1500); 
			
			return false;

		});

		$('.scrollup').click(function () {

			$("html, body").animate({

				scrollTop: 0

			}, 600);

			return false;
		});
	});

/*
*********************************************
* These code are used in /payments/accounts *
*********************************************
*/	
	
	if(!(typeof $.urlParam === 'function')) {
		//get url param
		$.urlParam = function(name,url){
	
			var results = new RegExp('[\?&]' + name + '=([^&#]*)').exec(url);
			
			return results[1] || 0;
		}
		}
		
	
	function selectPayCategory(appendId){
	
		var selectedText="";
		var recitype = '';
		if(appendId=='materialpayment'){
		recitype = 'Vendor';
		var selectedText="Materials(COGS)";
		}
		if(appendId=='laborpayment'){
		recitype = 'Person';
		var selectedText="SubContractor Comm(COGS)";
		}
		if(appendId=='miscellaneousPayment'){
		recitype = 'misc_';
		var selectedText="Miscellaneous(COGS)";
		}
		if(appendId=='salespayment'){
		
		var selectedText="Sales Rep Comm(COGS)";
		}
		if(appendId=='managerpayment'){
		
		var selectedText="Manager Comm(COGS)";
		}
		
		if(selectedText!=''){
		$('.paymentcategory_dropdown option').map(function () {
		   if ($(this).text() == selectedText) return this;
		  }).attr('selected', 'selected');
		}
		
		return recitype;
	
	}
	
	if($(".curMask").length){
	$(".curMask").maskMoney({thousands:',', decimal:'.', allowZero:true, prefix: ' $'});
	}
	if($(".phone_number").length){
	$(".phone_number").mask("(999)-999-9999");
	}
	
	/* code used in add expense slider. */
	var selectedIndexExpense=0;
	
	var allselectedoptExpense = '';
	var allselectedopt1Expense = 1;
	
	function AccountPaymentTypeSelectionExpense(payment_type_value,fnctype=''){	
		if(allselectedopt1Expense == 1){
			allselectedopt1Expense = 0;
			allselectedoptExpense = $('#Account_auto_id').html();
		}
		$("#Account_auto_id").html(allselectedoptExpense);		
		
		$("#Account_auto_id option").each(function(){
			var currentText=$(this).text().toLowerCase();
			switch(payment_type_value){
				case '1':
				case '6':
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndexExpense==0){
						selectedIndexExpense=$(this).val();
					}
				}else{
					$(this).remove();
				}
				break;
				case '2':
				////currentText.indexOf('cash')>=0 
				if($(this).data('category')=='Cash'){
					$(this).show();
					if(currentText.indexOf('cash')>=0 ){
					//currentText.indexOf('cash')
						selectedIndexExpense=$(this).val();
					}
				}else{
					$(this).remove();
				}
				
				/* if(currentText.indexOf('undeposited funds')>=0){
					$(this).show();
					if($(this).data('category')=='Cash'){
						selectedIndexExpense=$(this).val();
					}
				} */
				
				break;
				case '3':
				/*edited on 2/2/2018 according to Robert*/
				if(($(this).data('category')=='Credit Card') || ($(this).data('category')=='Accounts Payable' && $(this).data('type')=='Liability') || ($(this).data('type')=='Asset' && $(this).data('category')=='Bank')){
					$(this).show();
					if(currentText.indexOf('accounts payable')>=0){
						selectedIndexExpense=$(this).val();
					}
				}else{
					$(this).remove();
				}
				break;
				case '4':
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndexExpense==0){
						selectedIndexExpense=$(this).val();
					}
				}else{
					$(this).remove();
				}
				break;
				case '5':
				/*edited on 2/2/2018 according to Robert*/
				if(($(this).data('type')=='Asset') && ($(this).data('category')=='Bank')){
					$(this).show();
					if(selectedIndexExpense==0){
						selectedIndexExpense=$(this).val();
					}
				}else if(currentText.indexOf('accounts payable')>=0){
					$(this).show();
				}else if(currentText.indexOf('cash')>=0){
					$(this).show();
				}else{
					$(this).remove();
				}
				break;
				case '7':
				if(($(this).data('type')=='Liability') && ($(this).data('category')=='Accounts Payable')){
					$(this).show();
					if(selectedIndexExpense==0){
						selectedIndexExpense=$(this).val();
					}
				}else{
					$(this).remove();
				}
				break;
			}
		});
		/*Added on 1/26/2018 add ( || fnctype=='') also */
		if(fnctype=='add' || typeof  fnctype==="undefined" || fnctype==''){
		//alert(selectedIndexExpense);
		$("#Account_auto_id").val(selectedIndexExpense);
		}
		
		selectedIndexExpense=0;
	}
	
	/*
		code used for sliders. 
	
		getAccountPayments

		This method is used for getting payment according to account id

	*/

	function getAccountPayments(){

		$('#accountPaymentHtml').empty();

		var payoutUrl=jobCapperBaseUrl+'payments/getAccountSplitPayments?per_page='+perPage;

		if(Ispayout){

			payoutUrl+='?payout=1';

		}

		/*table = $('.paymentListTable').DataTable({

			 "processing": true

			});

			table.destroy();*/			

			var dt = $('.paymentListTable').DataTable({

			"processing": true,	

			"destroy": true,	

			"serverSide": true,

			"pageLength":100,

			"bPaginate" : true,

			 "sDom":'lfrptip',

			"ajax":payoutUrl,

			columnDefs: [

				{
				  className: 'details-control'
				}

			  ],

			/* 

			"columns": [

				{

					"class":          "details-control",

					"orderable":      false,

					"data":           null,

					"defaultContent": ""

				},

				{ "data": "first_name" },

				{ "data": "last_name" },

				{ "data": "position" },

				{ "data": "office" }

			], */

			"order": [[1, 'asc']],

			"fnRowCallback": function( nRow, aData, iDisplayIndex ) {

				  //console.dir(aData.splt[0]);//.data().splt

				  var addarrow = '';

				  if(aData.splt[0]){

				  var addarrow = 'arrowClass';

				  }

				  nRow.className = "gradeX odd details-control "+addarrow;

				  return nRow;

			},

			"fnDrawCallback": function (oSettings, oData) {				

				  $( "select[name='vendorpagetop_length']" ).change(function(){					

						$( "select[name='vendorpagetop_length']" ).blur();	

						$(".gradeX td").addClass("details-control");

					});

				},

				

				

			});
	}
	
	//close slide section
	$(document).ready(function(){		
		$(".right_panel_close_trigger").click(function(){
			hideRightSlide();
		});
	});
		
	//common showRightSlide
	function showRightSlide(){
		hideRightSlide();
		$(".right_panel").addClass("show_right_panel");
		$("body").addClass("push");
	}
	
	//common hideRightSlide
	function hideRightSlide(){
		$("#addpayment_balance").hide();
		$('.payment_common_slide_hide').hide();
		$('.show_right_panel div.container').remove();
		$(".right_panel").removeClass("show_right_panel");
		$("body").removeClass("push");
		$('#loading-jobcapper-slide').css('display','block');
		hideSlideAll();
	}
	
	/* used when submit slider */	
	function changechecknum(){
		
		//$('#parentid option[value=""]').attr('selected','selected');
		$("#parentid").prop("selectedIndex", 0);
	}
	
	function add_account_section(formid, label){
		$('#account_data_form form :input').val("");
		$("#myModalLabel2").html(label);
		$("#account_balance_add").val();
		$( "#account_name_add").val('');
		$( "#account_type_add").val('');
		$( "#account_category_add").val('');
		$( "#accountDate_add").val('');
		$('#ajax_account_form_add').modal('show');
	}
	
	/* used for Add Account Form(Submit form). */
	$(document).on("click","#QuickJobCapperAccountAddSave",function(){
	
		var account_balance = $("#account_balance_add").val();
		var account_name = $( "#account_name_add").val();
					
		var category_type = $('#AccountTypePop :selected').attr('data-actype');
		
		var account_category = $( "#AccountTypePop").val();			
		
		var accountDate = $( "#accountDate_add").val();
		var jobCapperAddAccountError=1;
		if(account_balance == ''){
			$('#account_balance_add').css('border-color','red');
			//return false;
		}else{
			$('#account_balance_add').css('border-color','');
		}
		if(account_category == ''){
			$('#AccountTypePop').css('border-color','red');
			//return false;
		}else{
			$('#AccountTypePop').css('border-color','');
		}
		if(account_name == ''){
			$('#account_name_add').css('border-color','red');
			return false;
		}else{
			$('#account_name_add').css('border-color','');
		}
		verifyCompanyAccount(account_name);
		
    	//e.preventDefault();
	});
	
	/* used for Add Account slider */
	
	//verifyCompanyAccount
	function verifyCompanyAccount(name){
	if($(name))
		$.ajax({    
			type: "post",
			data:{accountName:name},
          	url:  jobCapperBaseUrl+"payments/verifyCompanyAccount",
          	datatype: "text/html",					
          	success: function(resp){
			if(resp==1){
				$('#jobCapperAddAccountError').text('Name already exist');
				$('#jobCapperAddAccountError').css('color','red');
				return false;
			}else{
				var category_type = $('#AccountTypePop :selected').attr('data-actype');
				var data = $("#account_data_form").serializeArray();
				data.push({name: 'account_type', value: category_type});
			$.ajax({    type: "POST",
							data: data,
							url:  jobCapperBaseUrl+"payments/save_account",
							dataType: "json",					
							success: function(resp){
								window.location.href=jobCapperBaseUrl+"payments/index?AccountID="+resp;
								console.log(resp);
							}
					});
			  
			$('#ajax_account_form_add').modal('hide');
			// hideRightSlide();
			jQuery(document).ajaxStart(function () {	  //show ajax indicator
					ajaxindicatorstart('loading data.. please wait..');
			  }).ajaxStop(function () {	  //hide ajax indicator
					ajaxindicatorstop();
			  });
			 }
			}
        });
	}
	
	function ajaxindicatorstop(){
	    jQuery('#resultLoading .bg').height('100%');
        jQuery('#resultLoading').fadeOut(300);
	    jQuery('body').css('cursor', 'default');
	}
	
	//make deposit client payment used for make deposit button on Add Money slider.
	$(document).on("click","#makeDepositClientPayment",function(){
		var slideTitle=$('.panel_title').text();
		var paymentSubmitTypes='';
		if(APPENDPAYMENTELEMENT=='jobViewClientPayment'){
			paymentSubmitTypes='ClientDeposit';
		}
		if($('#addpayment').parsley().validate()){
			
			$.ajax({
				url:$('#addpayment').attr('action'),
				type: "post",
				data:$('#addpayment').serialize()+"&paymentSubmitType="+paymentSubmitTypes,
				success: function(data,textStatus, xhr){
					if(xhr.status==200){
						getLastClientPayment(slideTitle);
						hideRightSlide();
					}
				}     
			});
		}
	});
	
	
	//get last client payment
	function getLastClientPayment(slideTitle){
		
		getClientPayments(JOBID,'client');
		getMaterialPayments(JOBID,'material');
		getLaborPayments(JOBID,'labor');
		getMiscPayments(JOBID,'misc');
		getManagerPayments(JOBID,'manager');
		getSalesPayments(JOBID,'salesrep');
		
		viewLeftJob();
	}
	
	//getClientPayments(getting all client payments)
	function getClientPayments(id,type){
		getPaymentsAjax(id,type);
	}
	
	//getMaterialPayments(getting all material payments)
	function getMaterialPayments(id,type){
		getPaymentsAjax(id,type);
	}
	
	//getLaborPayments(getting all labor payments)
	function getLaborPayments(id,type){
		getPaymentsAjax(id,type);
	}
	
	//getMiscPayments(getting all misc payments)
	function getMiscPayments(id,type){
		getPaymentsAjax(id,type);
	}
		
	//getMiscPayments(getting all misc payments)
	function getSalesPayments(id,type){
		getPaymentsAjax(id,type);
	}
		
	//getManagerPayments(getting all manager payments)
	function getManagerPayments(id,type){
		getPaymentsAjax(id,type);
	}
	
	// /* script for multiselect dropdown of sales rep in jobpayment/add/88?param=1 page */
	// $('#sales_person_popup').multiselect({
		// nonSelectedText: 'Un-Assigned'
	// });
	
	/* code used in delete button on jobpayment/add/88?param=1 */
	
	function deleteOnConfirm(th, url,Payid){
		
		$.ajax({
			url:url,
			success: function(data,textStatus, xhr)
			{
				if(xhr.status==200){
					var total=$(th).parents('table').prev('.modified_head').find('.view-job-payment-list-span').text();
					console.log(total);
					var currentTotal=$(th).parent().prev().text().replace("$", "");
					if(currentTotal.indexOf('(Refund)')>=0){
						currentTotal=currentTotal.replace('(Refund)','');
						currentTotal="-"+Math.abs(currentTotal);
					}
					console.log(currentTotal);
					if(Number(currentTotal)>Number(total)){
						var total=Number(currentTotal.replace(',',''))-Math.abs(Number(total.replace(',','')));
					}else{
						var total=Number(total.replace(',',''))-Math.abs(Number(currentTotal.replace(',','')));
					}
					$(th).parents('table').prev('.modified_head').find('.view-job-payment-list-span').text(((!isNaN(parseFloat(total)))?parseFloat(total).toFixed(2):'0.00'));
					if(th=='paymentRec'){
					$("#paymentRec"+Payid).remove();
					}else{						
					$(th).parents('div#paymentRec'+Payid).remove();
					}
					
				}
				viewLeftJob();
			}     
		});
	
	}
	
	
/*
*********************************************
* View Job page script						*
*********************************************
*/


$(document).on("click","#jobCapperJobPrintOption",function(){
	$("#myModal_Print_Option").modal('show');
});

//add document click
function new_note(id){
	$('#noteSectionSlideEdit').hide();
	showRightSlide();
	$('.show_right_panel h1.panel_title').text('Add Note');
	$('.show_right_panel div.container').remove();
	$('#noteSectionSlideAdd').show();
	$('#loading-jobcapper-slide').fadeOut(1000);
}

//add custom item
function new_custom_item() {
	clearForm();
	openCustomItemModal('add');
}

//edit custom item
function editCustomItem(item) {
	openCustomItemModal('edit',item);
}

//clear custom item formdata
function clearForm() {
	$("#customItemForm")[0].reset(); // Reset the form using plain DOM access
	$(".error").text(""); // Clear all error texts
}

$('#customItemModal').on('hidden.bs.modal', function () {
	$(".error").html('');
});

//delete custom item
function deleteCustomItem(itemId, deleteUrl) {
	if (confirm("Are you sure you want to delete this item?")) {
		$.ajax({
			type: "POST",
			url: deleteUrl,
			data: { id: itemId },
			dataType: "json",
			success: function (response) {
				if (response.status === "success") {
					$('#custom_item_msg').html(
						`<p class="succeess"><strong>${response.message}</strong></p>`
					);
					
					// Optionally remove the row without reload
					$(`#row_${itemId}`).remove();
				} else {
					$('#custom_item_msg').html(
						`<p class="error"><strong>${response.message}</strong></p>`
					);
				}
			},
			error: function () {
				$('#custom_item_msg').html(
					`<p class="error">Server error. Please try again later.</p>`
				);
			}
		});
	}
}


//open add custom item model
function openCustomItemModal(mode = 'add', itemData = {}) {
	$('#customItemForm')[0].reset();
	$('.error').html(''); 

	const modalTitle = mode === 'edit' ? 'Edit Custom Item' : 'Add Custom Item';
	$('#customItemLabel').text(modalTitle);

	if (mode === 'edit') {
		$('#ItemID').val(itemData.ID);
		$('#CategoryID').val(itemData.CategoryID);
		$('#Code').val(itemData.Code);
		$('#Description').val(itemData.Description);
		$('#Per').val(itemData.Per);
		$('#Price').val(itemData.Price);
	} else {
		$('#ItemID').val('');
	}

	const isEdit = mode === 'edit';
	$('#CategoryID').prop('disabled', isEdit);
	$('#Code').prop('disabled', isEdit);
	$('#Per').prop('disabled', isEdit);

	$('#customItemModal').modal('show');
}

$('#addCustomItemBtn').on('click', function () {
	openCustomItemModal('add');
});


//add document click
function new_document(id){
	showRightSlide();
	$('.show_right_panel div.container').remove();
	$('.show_right_panel h1.panel_title').text('Add Document');
	$('.docSectionSlideAdd').show();
	$('#loading-jobcapper-slide').fadeOut(1000);
}

//add crew click
function new_crew(id){
	showRightSlide();
	$('.show_right_panel div.container').remove();
	$('#btnSubmitCrew').val('Add');
	$('#JobCrewID').val('');
	$('#crewCommissionSalesForm')[0].reset();
	$('#crewAssignmentDropdown').prop('selectedIndex',0);
	$('#crewPeopleDropdown').prop('selectedIndex',0);
	$('.show_right_panel h1.panel_title').text('Add Crew');
	$('.docSectionSlideAdd').hide();
	$('#crewSectionAdd').show();
	$('#loading-jobcapper-slide').fadeOut(1000);
}

//delete_crew
function delete_crew(id){
	if (confirm("Are you sure you want to delete?")) {
		$.ajax({
			url:jobCapperBaseUrl+'jobs/deleteCrewMember/'+id,
			datatype:'text/html',
			success:function(response){
				if(response){
					hideRightSlide();
					$('#SuccessDeleteCrew').text(response).fadeOut(2000);
					getCrewListHtml();
				}
			}
		});
	}
}


function edit_crew(id){
	if (id) { getDetailCrew(id);}
}

//getDetailCrew
function getDetailCrew(id){
	if (id) {
		$('#crewCommissionSalesForm')[0].reset();
		$.ajax({
			url:jobCapperBaseUrl+'jobs/getCrewMember/'+id,
			datatype:'json',
			success:function(crewDetail){
				if(crewDetail!='' || crewDetail!=null){
					var crewDetail=$.parseJSON(crewDetail);
					$('#btnSubmitCrew').val('Edit');
					
					$.each(crewDetail,function(index,value){
						$("#"+index).val(value);
						if(index=='crewPeopleDropdown'){
							$("#JobCrewPeopleHidden").val(value);
						}
						if(index=='crewCommissionType'){
						(value=='custom')?$('#crewCommissionSales').show():$('#crewCommissionSales').hide();
							$('#crewCommissionType').val(value);
						}
						
					});
					showRightSlide();
					$('.show_right_panel div.container').remove();
					$('.show_right_panel h1.panel_title').text('Edit Crew');
					$('#crewSectionAdd').show();
					$('#loading-jobcapper-slide').fadeOut(1000);
				}
			}
		});
	}
}

function selectRow(checkboxId){
	 var checkBox = $("#checkboxId-"+checkboxId);
	checkBox.trigger('click');
}

/* used in view job page for cap now button. */
function updatejobCapbyView(jobid){ 

	$("#cap_create_date").datepicker();

	$("#cap_create_date" ).datepicker( "option", "dateFormat", "m/d/y" );

	$("#cap_create_date").datepicker('setDate', new Date());

	jQuery("#jobid_forcap").val(jobid);

	$('#ajax_cap_date_form').modal('show');		

}

function removethisrow(trs){

	if($(".cstm_tbl2 .payment_slide_row").length<3){
		alert("Can not delete last record of table");
		return true;
	}

	$(trs).closest(".payment_slide_row").remove();
	calulateamount('null');
}
function removethisinvoicerow(trs){

	if($(".cstm_tbl2 tr").length<3){
		alert("Can not delete last record of table");
		return true;
	}

	$(trs).closest("tr").remove();
	calulateInvoiceAmount('null');
}

function reArrangeSNo(){
	count = 1;
	$(".invoiceItemSlider tr").each(function() {
		if($(this).find(".serial_no").length >0){
        	$(this).find(".serial_no").html(count);
        	count = count+1;
		}
    });
}


function remove_invoice_table_row(trs){

	if(!$('table#slider_table tbody').hasScrollBar()){
		if($('table#slider_table').hasClass('fixed_header_scrollbar')){
			$('table#slider_table').removeClass('fixed_header_scrollbar');
		}		
	}	


	if($(".invoiceItemSlider tr").length<3){
		//alert("Can not delete last record of table");
		 
		alert("Need to keep at least one record, please add another before delete this one.");
		return true;
	}

	$(trs).closest("tr").remove();
	reArrangeSNo();
	calulateInvoiceAmount('null');
}

/* used for EDIT EDIT MATERIAL PAYMENT EXPENSE slider print button.  */

function print_jb()
{
	$("#PrintJobsShow").modal('show');	
}

//edit job note click icon
function edit_job_note(id){
	
	$('#noteSectionSlideAdd').hide();
	
	var noteV = $("#NoteValue_"+id).val();
	showRightSlide();
	$('.show_right_panel h1.panel_title').text('Edit Note');
	$('#noteSectionSlideEdit').show();
	$('#loading-jobcapper-slide').fadeOut(1000);
	$("#JobNote").val(noteV);
	$("#JobNoteID").val(id);
}

//getPeopleList(this will get people according to current value)
function getPeopleList(th){
	var currentVal=$(th).val();
	$('#crewPeopleDropdown option').hide();
	$('#crewPeopleDropdown option:first').show();
	$('#crewPeopleDropdown').find('option[data-value="' + currentVal + '"]').show();
}

//submit crew button functionality
$(document).on("click","#btnSubmitCrew",function(){
	
	var fd=new FormData();
	var peopleElement='crewPeopleDropdown';
	var assignElement='crewAssignmentDropdown';
	var jobId=$('#JobCrewJobID').val();
	var id=$('#JobCrewID').val();
	$('#'+peopleElement+'Error').text(' ');
	$('#'+assignElement+'Error').text(' ');
	if($('#'+assignElement).val()=='Role'){
		$('#'+assignElement+'Error').text('Please select role');
		return false;
	}
	if($('#'+peopleElement).val()=='Select Person'){
		$('#'+peopleElement+'Error').text('Please select person');
		return false;
	}
	var crewCommissionType=$('#crewCommissionType').find(":selected").val();
	if(crewCommissionType==''){
		$('#crewComissionDropdownError').text('Checked one option');
		return false;
	}
	if(crewCommissionType){ fd.append('crewCommissionType',crewCommissionType); }
	fd.append('RoleID',$('#'+assignElement).val());
	fd.append('JobID',jobId);
	fd.append('PersonID',$('#'+peopleElement).val());
	fd.append('ID',id);
	fd.append('FlatDrawOnContractAmount',$('#FlatDrawOnContractAmount').val());
	fd.append('DrawOnContractAmount',$('#DrawOnContractAmount').val());
	fd.append('FlatDrawOnClientPayments',$('#FlatDrawOnClientPayments').val());
	fd.append('DrawOnClientPayments',$('#DrawOnClientPayments').val());
	fd.append('FlatOverheadCosts',$('#FlatOverheadCosts').val());
	fd.append('OverheadCosts',$('#OverheadCosts').val());
	fd.append('FlatCommOnGross',$('#FlatCommOnGross').val());
	fd.append('CommissionOnGross',$('#CommissionOnGross').val());
	fd.append('FlatCommOnProfit',$('#FlatCommOnProfit').val());
	fd.append('CommissionOnProfit',$('#CommissionOnProfit').val());
	fd.append('paymentSettingsID',$('#paymentSettingsID').val());
	addCrewMember(fd);
});

function IsNumeric(control)
{
    var rgexp = new RegExp("^[0-9]*\.[0-9]{2}$");
    var input = control;

    if (input.match(rgexp) || $.isNumeric( control )){
		return true;
	}  
    else{
	   return false;
	}
}


function calculateperinvoice(item){
	selected_tr = jQuery(item).closest('tr');		
	var data = $(selected_tr).attr('id');
	var arr = data.split('_');
	

	qty = $("#qty"+arr[1]).val();
	per_price = $("#per"+arr[1]).val();
	var per_p = per_price.replace("$",'');
	per_p=Number(per_p.replace(/,/g, ""));

	if($.isNumeric( qty ) && $.isNumeric( per_p )){
		$("#amount"+arr[1]).val('$'+parseFloat(qty*per_p).toFixed(2));
		$("#tot_amt"+arr[1]).html('$'+parseFloat(qty*per_p).toFixed(2));		
	}


}

	
function calulateInvoiceAmount(th, type){
	
	jQuery(th).closest('tr').find('.amount_text').val();

	
	var invoicetotalamount = sumjq('.totalamountinvoice');
	console.log(invoicetotalamount);
	
	$("#subtotal").val(invoicetotalamount);
	$("#totalamount").html(invoicetotalamount);
	
	//alert(invoicetotalamount);
	
	var taxval =  $("#tax").val().replace('$','');
	taxval=Number(taxval.replace(/,/g, ""));
	console.log(taxval);
	var discountval =  $("#discount").val().replace('$','');
	discountval=Number(discountval.replace(/,/g, ""));
	console.log(discountval);
	var previous_paidval =  $("#previous_paid").val().replace('$','');
	previous_paidval=Number(previous_paidval.replace(/,/g, ""));
	console.log(previous_paidval);
	
	var invoicetotalamount =  invoicetotalamount.replace('$','');
	invoicetotalamount=Number(invoicetotalamount.replace(/,/g, ""));
	/*var due_amount_div_amt = (invoicetotalamount-taxval-discountval-previous_paidval);*/
	var due_amount_div_amt = ((invoicetotalamount+taxval)-discountval);
	/*alert(due_amount_div_amt);*/
	console.log(due_amount_div_amt);
	$(".due_amount_div").html( curformat(due_amount_div_amt) );
}

	function submitaddinvoiceform(){
		
		var slideTitle=$('.panel_title').text();
		var paymentSubmitType='';
		
		if($("#save_payment_type").val()=='edit'){
		var url = $('#addInvoice').attr('action').replace('add','edit');
		}else{
		var url = $('#addInvoice').attr('action');
		} 
		var url = url+'/'+$("#maininvoice_id").val();
		//alert(url);return false;
		
		//alert($('#addInvoice').parsley().validate());
		if($('#addInvoice').parsley().validate()){
		
			if(save_invoice == 0){
			return false;
			}
			save_invoice = 0;
		
			$.ajax({
				url:url,
				type: "post",
				dataType: "json",
				data:$('#addInvoice').serialize()+"&paymentSubmitType="+paymentSubmitType,
				success: function(data,textStatus, xhr){
					/* if(data!=''){
					alert(data);
					}else */
					if(xhr.status==200){
						
						//getInvoices(data.payment_id);
						//getClientPayments(JOBID,'invoice');
						getPaymentsAjax(JOBID,'invoice');
						if(saveagain == 1){
							hideRightSlide();
						}
					}
				}     
			}); 
		} 
	
	}

// function calulateInvoiceAmount(th, type){
	// //CANCEL BUTTON FUNCTIONALITY
	// $(document).on("click","form#addpayment button.double_btn.redbtn,form#addInvoice button.double_btn.redbtn,form#editpayment button.double_btn.redbtn",function(e) {
		
		// e.preventDefault();
		// hideRightSlide();		
	// });
	
	// jQuery(th).closest('tr').find('.amount_text').val();
	
	// var invoicetotalamount = sumjq('.totalamountinvoice');
	
	// $("#jobamount").html(invoicetotalamount);
	// $("#totalamount").html(invoicetotalamount);
	
	// var taxval =  Number($("#tax").val().replace('$',''));
	// var discountval =  Number($("#discount").val().replace('$',''));
	// var previous_paidval =  Number($("#previous_paid").val().replace('$',''));
	
	// var invoicetotalamount =  Number(invoicetotalamount.replace('$',''));
	
	// var due_amount_div_amt = (invoicetotalamount+taxval-discountval-previous_paidval);
	
	// $(".due_amount_div").html( curformat(due_amount_div_amt) );
// }

$(document).ready(function(){
	//CANCEL BUTTON FUNCTIONALITY
	$(document).on("click","form#addpayment button.double_btn.redbtn,form#addInvoice button.double_btn.redbtn,form#editpayment button.double_btn.redbtn",function(e) {
		
		e.preventDefault();
		hideRightSlide();		
	});


	$(document).on("click","form#addInvoice button.redbtn.invoice_delete",function(e) {
		
		e.preventDefault();	
		
		var invoiceid = $("#maininvoice_id").val();
		if(invoiceid!=''){
		deleteInvoicePayment(invoiceid);
		hideRightSlide();
		}else{
		alert('This invoice does not exist in database');
		}
		
	});
	
	$(".trigger").click(function(){
 		$("body").toggleClass("slip");
  	});
	$(".closser_slide").click(function(){
  		$("body").removeClass("slip");
 	});
});

$(document).ready(function(){
	if($(document).width()>768){

		$('#table-container .row').each(function(){

		console.log($(document).width());

			$(this).find('.action_height').css("height",$(this).height());



		});
	}	

	


});

function deletePayment(url='',id, amt, type ) {	

		$('#delContentDiv').empty();

		$('#delContentModal').modal('hide');

		if(IsSubscriptionOver == 'yes') {

			$('#subscriptionOverMessage').modal('show');       

			return false;

		}

		var message = "Are you sure you want to delete this payment?";

		if(type!=''){

			$.ajax({

				type:'get',

				url:jobCapperBaseUrl+'jobs/split_dep_payment_finance/'+id+'/'+type,
			

				success:function(response){


					$('#alert_msg').html(response.message);

					$('#delContentDiv').html(response.content);

					//$('#delContentModal').modal('show');

					$('#delContentModal').modal({

					  backdrop: 'static',

					  keyboard: false

					})

					.one('click', '#delete', function(e) {

					 deletePaymentOnSuccess(url);

					});

				},

				dataType:'json',

			});


		}else{

			if(confirm(message)){

				deletePaymentOnSuccess(url);

			}
		}

	return false;
}

function deletePaymentOnSuccess(url){

		$.ajax({

			url:url,

			datatype:'text/html',

			success:function(response){

				if(response=='deleted'){

					getAccountPayments();

				}

			}

		});
	}
	
	
	/*

	getAccountPayments

	This method is used for getting payment according to account id

*/

function getAccountPayments(payment_id = ''){

	$('#accountPaymentHtml').empty();

	$('.scrollup').click();

	if(GLOBALACCOUNTID=='' && GLOBALENTITYID==''){

		window.location.href=jobCapperBaseUrl+'payments/accounts';

		return false;

	}

	

	if(GLOBALENTITYID!=''){

	var payoutUrl=jobCapperBaseUrl+'payments/getAccountPayments/'+GLOBALENTITYID+'?ptype=entity&per_page='+perPage;

	}else{

	var payoutUrl=jobCapperBaseUrl+'payments/getAccountPayments/'+GLOBALACCOUNTID+'?ptype=account&per_page='+perPage;

	}

	

	if(Ispayout){

		payoutUrl+='?payout=1';

	}

	var searchparam = '';

	if($.urlParam('ASpage_name')!=''){

	searchparam = '&ASpage_name='+$.urlParam('ASpage_name');

	}

	

	payoutUrl+='&jc_payment_id='+payment_id+'name='+$.urlParam('name')+'&start_date='+$.urlParam('start_date')+'&end_date='+$.urlParam('end_date')+'&job_no='+$.urlParam('job_no')+'&check_no='+$.urlParam('check_no')+'&amount_start='+$.urlParam('amount_start')+'&amount_end='+$.urlParam('amount_end')+'&direction='+$.urlParam('direction')+'&type='+$.urlParam('type')+'&recipent_name='+$.urlParam('recipent_name')+'&SS_finance_payment_category='+$.urlParam('SS_finance_payment_category')+'&SS_finance_start_date='+$.urlParam('SS_finance_start_date')+'&SS_finance_end_date='+$.urlParam('SS_finance_end_date')+'&SS_finance_check_min='+$.urlParam('SS_finance_check_min')+'&SS_finance_check_max='+$.urlParam('SS_finance_check_max')+'&SS_finance_payee='+$.urlParam('SS_finance_payee')+'&SS_finance_job='+$.urlParam('SS_finance_job')+'&SS_finance_client='+$.urlParam('SS_finance_client')+'&SS_finance_amount_min='+$.urlParam('SS_finance_amount_min')+'&SS_finance_amount_max='+$.urlParam('SS_finance_amount_max')+searchparam;

	

	/* &job_status_modal=&AccountID=10005.000004&SS_finance_payment_category=50002.000001&SS_finance_start_date=&SS_finance_end_date=&SS_finance_check_min=&SS_finance_check_max=&SS_finance_payee=&SS_finance_job=&SS_finance_client=&SS_finance_amount_min=&SS_finance_amount_max=&job_status_modal=&submit2=Search */

	

	/*table = $('.paymentListTable').DataTable({

         "processing": true

        });

		table.destroy();*/

		if(datatable_start>0){

		startpageload = datatable_start;

		}else{

		startpageload = 0

		}

		

		if(datatable_length>0){

		lengthpageload = datatable_length;

		}else{

		lengthpageload = 100

		}

		

		

	//	console.log(startpageload);

		

	//	console.log(lengthpageload);

		

		var dt = $('.paymentListTable').DataTable({

        "processing": true,	

		"destroy": true,	

        "serverSide": true,

		"pageLength":lengthpageload,

		"displayStart": startpageload,

		"bPaginate" : true,

		//responsive: true,

		"sDom":'<"dropdown_arrow"l>rptip',//lfrptip

		"ajax":payoutUrl,

		"initComplete": function(settings, json) {

			

			datatable_start = json.start;

			datatable_length = json.length;

			

			/* alert(json.start);

			alert(json.length); */

			

			

		  },

		"fnInfoCallback": function( oSettings, iStart, iEnd, iMax, iTotal, sPre ) {

			

			/* alert(iStart);

			alert(iEnd);

			alert(iMax); */

			datatable_start = iStart-1;

			datatable_length = oSettings._iDisplayLength;

			//datatable_length = json.length;

			//console.dir(oSettings._iDisplayLength);

			//return iStart +" to "+ iEnd;

		  },

		/* columnDefs: [

			{

			 

			  className: 'details-control'

			}

		  ], */

		  

		  /* "columns": [

            { "data": "0" },

            { "data": "1" },

            { "data": "2" },

            { "data": "3" },

            { "data": "4" },

            { "data": "5" },

            { "data": "6" },

            { "data": "7" },

            { "data": "8" },

            { "data": "9" },

            { "data": "10" }

        ], */

		/* 

        "columns": [

            {

                "class":          "details-control",

                "orderable":      false,

                "data":           null,

                "defaultContent": ""

            },

            { "data": "first_name" },

            { "data": "last_name" },

            { "data": "position" },

            { "data": "office" }

        ], */

		

       /*  "order": [[1, 'desc']], */

		

		 "fnRowCallback": function( nRow, aData, iDisplayIndex ) {

			 //console.dir(aData);//.data().splt

			  var addarrow = '';

			  if(aData.splt[0]){

			  var addarrow = 'arrowClass';

			  

			  

			  }

			  if(payment_id == aData['jc_payment_id']){

			   nRow.className = "selected_row_list gradeX odd details-control "+addarrow;

			  }else {

			   nRow.className = "gradeX odd details-control "+addarrow;

			  }

			  

			  //nRow.className = "gradeX odd details-control "+addarrow;

			  return nRow;

		}, 

			

		 "fnDrawCallback": function (oSettings, oData) {

			//console.dir(oData);

			  $( "select[name='vendorpagetop_length']" ).change(function(){					

					$( "select[name='vendorpagetop_length']" ).blur();	

					$(".gradeX td").addClass("details-control");

				});

				

				$('.paginate_button').click(function(){

					$('.scrollup i').click();

				});

	

	

			}, 

			

			

        });

		

		// Array to track the ids of the details displayed rows

    var detailRows = [];

 

    $('.paymentListTable tbody').on( 'click', 'tr.details-control', function () {

        var tr = $(this).closest('tr');

        var row = dt.row( tr );

        var idx = $.inArray( tr.attr('id'), detailRows );

 

        if ( row.child.isShown() ) {

            tr.removeClass( 'details' );

            row.child.hide();

 

            // Remove from the 'open' array

            detailRows.splice( idx, 1 );

        }

        else {

            tr.addClass( 'details' );

            row.child( format( row.data() ) ).show();

 

            // Add to the 'open' array

            if ( idx === -1 ) {

                detailRows.push( tr.attr('id') );

            }

        }

    } );

 

    // On each draw, loop over the `detailRows` array and show any child rows

    /* dt.on( 'draw', function () {

	

        $.each( detailRows, function ( i, id ) {

			//alert('tes');

			//var row1 = dt.row( tr );

			//var setarr = this.data();

			//console.dir(setarr.splt);

			

            $('#'+id+'.details-control').trigger( 'click' );

        } );

    } ); */

		

		

		

		

		

	/* $.ajax({

		type:'post',

		url:payoutUrl,

		datatype:'json',

		success:function(response){

			

			

			if($.trim(response)!='empty'){

				var paymentHtml='';

				setTimeout(function(){

				var jsonPayment=$.parseJSON(response);

				$('#accountPaymentHtml').empty();

				//$('#jobCapperDynamicPaymentLink').html(jsonPayment[0].paginglinks);

				$("#pagelimit").val(PageLimit);

				console.log(jsonPayment);

				$.each(jsonPayment,function(index,payments){

					var PaymentID=jsonPayment[index].PaymentID;

					var JobBaseID=jsonPayment[index].JobBaseID;

					var EntityType=jsonPayment[index].EntityType;

					paymentHtml+=getPaymentHtml(jsonPayment[index]);

				});

				

					$('#accountPaymentHtml').append(paymentHtml);

						$('.paymentListTable').DataTable();

				},500);

			}

		}	

	}); */

}

